<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\{Regitem,actions,Category,customer};
use App\Models\Clinic\{DN_PatientCard,DN_Patient,DN_PaymentOrder,DN_PaymentOrderItem};
use Carbon\Carbon;
use Composer\Util\Http\Response;
use Illuminate\Http\Request;
use App\Http\Requests\PaymentOrderSaveRequest;
use App\Events\PaymentOrderUpdated;
use App\Traits\BroadcastsUpdates;
use Illuminate\Support\Facades\DB;

class DNPaymentOrderController extends Controller
{
    use BroadcastsUpdates;

    public function paymentOrders(Request $request)
    {
        $patients = DN_Patient::all();
        $customers = customer::all();
        $categories = Category::with('services')->where('Name', 'LIKE', 'DN%')
                                ->where('Name', 'LIKE', 'dn%')
                                ->get();

    $totalpaymenterorder =  DN_PaymentOrder::count();
    $submittedpaymentorder = DN_PaymentOrder::where('status', config('dn_constants.waiting_payment_order_status'))->count();
    $draftpaymentorder = DN_PaymentOrder::where('status', config('dn_constants.draft_payment_order_status'))->count();
    $voidpaymentorder = DN_PaymentOrder::where('status', config('dn_constants.void_payment_order_status'))->count();

        $verifyinvoice= DN_PaymentOrder::wherehas('invoice', function ($query) {
            $query->where('status', config('dn_constants.verified_invoice_status'));
        })->count();

        $confirminvoice= DN_PaymentOrder::wherehas('invoice', function ($query) {
            $query->where('status', config('dn_constants.confirmed_invoice_status'));
        })->count();

        $draftinvoice= DN_PaymentOrder::wherehas('invoice', function ($query) {
            $query->where('status', config('dn_constants.draft_invoice_status'));
        })->count();

        $pendinginvoice= DN_PaymentOrder::wherehas('invoice', function ($query) {
            $query->where('status', config('dn_constants.pending_invoice_status'));
        })->count();

        $noinvoice = DN_PaymentOrder::whereDoesntHave('invoice')->count();


        $services = Regitem::with('category')->get();
        $fiscalyr = DB::table('settings')->latest()->value('FiscalYear');
        $fiscalyears = DB::table('fiscalyear')->where('FiscalYear', '<=', $fiscalyr)
    ->orderBy('FiscalYear', 'DESC')
    ->get();

        // return response()->json([
        //     'success' => 200,
        //     'paymentorder' => $fiscalyears,
        // ]);

        return view('dn_patient.payment-order-list', compact('patients', 'customers', 'categories', 'services','fiscalyears','totalpaymenterorder','submittedpaymentorder','draftpaymentorder','voidpaymentorder','verifyinvoice','confirminvoice','draftinvoice','pendinginvoice','noinvoice'));
    }
    public function listPaymentOrders(Request $request){
        $records = DN_PaymentOrder::with('patient', 'items', 'invoice_to', 'invoice')->orderBy('created_at', 'DESC')->get();
        return datatables()->of( $records)->addIndexColumn()->toJson();
    }

    public function savePaymentOrder(PaymentOrderSaveRequest $request, $from)
{
    // Prepare payment order data
    $pairs = [
        'patient_id' => $request->patient,
        'card_id' => $request->pocardid,
        'invoice_to' => $request->invoice_to,
        'invoice_type' => $request->invoice_type,
        'pos_id' => $request->pos,
        'process_type' => $request->process_type ?? ($request->is_taxable ? config('dn_constants.with_process_type') : config('dn_constants.without_process_type')),
        'receipt_type' => $request->receipt_type,
        'mrc_no' => $request->mrc_no,
        'fs_no' => $request->fs_no,
        'doc_no' => $request->doc_no,
        'payment_type' => $request->payment_type,
        'receipt_no' => $request->receipt_no,
        'sub_total' => $request->sub_total,
        'tax' => $request->tax,
        'grand_total' => $request->grand_total,
        'withhold' => $request->withhold,
        'vat' => $request->vat,
        'net_pay' => $request->net_pay,
        'no_of_services' => $request->no_of_services,
        'payable_amount' => 0.0,
        'remaining_amount' => 0.0,
        'order_date' => date('Y-m-d'),
        'remark' => $request->remark,
        'invoice_date' => $request->invoice_date,
        'invoice_remark' => $request->invoice_remark,
        'total_discount' => $request->total_discount,
        'hold_this_payment' => $request->has('hold_this_payment'),
        'have_invoice' => $request->have_invoice,
        'credit_amount' => $request->creditpercentamount,
        'cash_amount' => $request->percentamount,
        'fyear' => config('dn_constants.curr_fiscal_year'),
        'status' => $this->determineStatus($request),
    ];

    // Generate record ID if new payment order
    if (empty($request->paymentOrderID)) {
        $count = DN_PaymentOrder::count();
        $nextNum = DN_PaymentOrder::formatID($count + 1);
        $pairs['order_id'] = config('dn_constants.dn_payment_order_id_prefix')
            . $nextNum
            . '/'
            . config('dn_constants.curr_fiscal_year_code');
    }


    // Validate if existing order can be edited
    if ($request->paymentOrderID) {
            $paymentOrder = DN_PaymentOrder::find($request->paymentOrderID);
            $allowedStatuses = [
                    config('dn_constants.draft_payment_order_status'),
                    config('dn_constants.waiting_payment_order_status'),
                    config('dn_constants.returned_from_waiting_payment_order_status'),
                ];
                if (!in_array($paymentOrder->status, $allowedStatuses)) {
            return response()->json([
                'notedit' => 403,
                'message' => 'Payment order can only be edited when in Draft or Waiting status',
                'current_status' => $paymentOrder->status,
                'allowed_statuses' => $allowedStatuses,
            ]);
        }
    }
    // Save payment order
    $record = $request->paymentOrderID
        ? DN_PaymentOrder::updateOrCreate(['id' => $request->paymentOrderID], $pairs)
        : DN_PaymentOrder::create($pairs);

    // Save order items
    $this->saveOrderItems($request, $record->id);

    // Update patient and card status
    $this->updatePatientAndCardStatus($request);

    // Log action
    $this->logPaymentOrderAction($request, $record,$from);

    // Broadcast update and return response
    $record->load(['patient', 'items', 'invoice_to']);
    $this->broadcastUpdate($record, $request->paymentOrderID ? 'update' : 'create', 'payment-order');

    return response()->json([
        'success' => 200,
        'paymentorder' => $request->paymentOrderID,
        'payment_order' => $record->load(['patient', 'items', 'invoice_to']),
    ]);
}

// Helper method to determine status
protected function determineStatus($request)
{
    if ($request->has('hold_this_payment')) {
        return config('dn_constants.hold_payment_order_status');
    }

    return empty($request->payment_order)
        ? config('dn_constants.draft_payment_order_status')
        : config('dn_constants.waiting_payment_order_status');
}

// Helper method to save order items
protected function saveOrderItems($request, $paymentOrderId)
{
    DN_PaymentOrderItem::where('payment_order_id', $paymentOrderId)->delete();

    $items = [];
    foreach ($request->service as $index => $serviceId) {
        $items[] = [
            'payment_order_id' => $paymentOrderId,
            'item_id' => $serviceId,
            'payment_reason' => "",
            'unit_price' => $request->unit_price[$index],
            'qty' => $request->qty[$index],
            'total_price' => $request->total_price[$index],
            'discount' => $request->discount[$index],
        ];
    }

    DN_PaymentOrderItem::insert($items);
}

// Helper method to update patient and card status
protected function updatePatientAndCardStatus($request)
{
    if (!$request->filled('pocardid') && !$request->filled('patient')) {
        return;
    }

    $status = $request->has('hold_this_payment')
        ? config('dn_constants.hold_card_status')
        : config('dn_constants.draft_card_status');

    $patientStatus = $request->has('hold_this_payment')
        ? config('dn_constants.hold_patient_status')
        : config('dn_constants.active_patient_status');

    if ($request->filled('pocardid')) {
        DN_PatientCard::where('id', $request->pocardid)->update(['status' => $status]);
    }

    if ($request->filled('patient')) {
        DN_Patient::where('id', $request->patient)->update([
            'card_status' => $status,
            'status' => $patientStatus
        ]);
    }
}

// Helper method to log payment order action
protected function logPaymentOrderAction($request, $record,$from)
{
    $action = $request->paymentOrderID ? 'Edited' : 'Created';
    $table = $from ==='waiting' ? 'dn_payment_order_waiting' : 'dn_payment_order';
    $this->logAction(
        $request->paymentOrderID ?: $record->id,
        $table,
        $action,
        $action,
        ''
    );
}
    // public function savePaymentOrder(PaymentOrderSaveRequest $request)
    // {
    //     $pairs = [
    //         'patient_id' => $request->patient,
    //         'card_id' => $request->pocardid,
    //         'invoice_to' => $request->invoice_to,
    //         'invoice_type' => config('dn_constants.payment_order_invoice_reference'),
    //         'pos_id' => $request->pos,
    //         'process_type' => $request->process_type,
    //         'receipt_type' => $request->receipt_type,
    //         'mrc_no' => $request->mrc_no,
    //         'fs_no' => $request->fs_no,
    //         'doc_no' => $request->doc_no,
    //         'payment_type' => $request->payment_type,
    //         'receipt_no' => $request->receipt_no,
    //         'sub_total' => $request->sub_total,
    //         'tax' => $request->tax,
    //         'grand_total' => $request->grand_total,
    //         'withhold' => $request->withhold,
    //         'vat' => $request->vat,
    //         'net_pay' => $request->net_pay,
    //         'no_of_services' => $request->no_of_services,
    //         'payable_amount' => 0.0,
    //         'remaining_amount' => 0.0,
    //         'order_date' => date('Y-m-d'),
    //         'remark' => $request->remark,
    //         'invoice_date' => $request->invoice_date,
    //         'invoice_remark' => $request->invoice_remark,
    //         'total_discount' => $request->total_discount,
    //         'hold_this_payment' => $request->has('hold_this_payment'),
    //         'have_invoice' => $request->have_invoice,
    //         'fyear' => config('dn_constants.curr_fiscal_year'),
    //     ];
    //     // generate record ID
    //     $status=-1;
    //     if (empty($request->paymentOrderID)) {
    //         $next = 1;
    //         $count = DN_PaymentOrder::all()->count();
    //         if ($count > 0) {
    //             $next = $count + 1;
    //         }
    //         $nextNum = DN_PaymentOrder::formatID($next);
    //         $recordID = config('dn_constants.dn_payment_order_id_prefix')
    //                     . $nextNum
    //                     . '/'
    //                     . config('dn_constants.curr_fiscal_year_code');
    //                     $pairs['order_id'] = $recordID;
    //     }
    //     if (empty($request->process_type)) {
    //         if ($request->is_taxable) {
    //             $pairs['process_type'] = config('dn_constants.with_process_type');
    //         }
    //         else {
    //             $pairs['process_type'] = config('dn_constants.without_process_type');
    //         }
    //     }
    //     if (!$request->paymentOrderID) {
    //         $pairs['status'] = config('dn_constants.draft_payment_order_status');
    //     }
    //     if($request->has('hold_this_payment')) {
    //         $pairs['status'] = config('dn_constants.hold_payment_order_status');
    //     }
    //     else {
    //         //we have to add later on the data is come from invoice or payment order
    //         if(empty($request->payment_order)){
    //             $pairs['status'] = config('dn_constants.draft_payment_order_status');
    //         } else{
    //             $pairs['status'] = config('dn_constants.waiting_payment_order_status');
    //         }
    //     }
    //     // save to database
    //     if ($request->paymentOrderID) {
    //         $status=DN_PaymentOrder::where('id',$request->paymentOrderID)->value('status');
    //         if($status==config('dn_constants.draft_payment_order_status')){
    //             $record = DN_PaymentOrder::updateOrCreate(['id' => $request->paymentOrderID], $pairs);
    //         } else{
    //             return response()->json([
    //                     'notedit' => 200,
    //                     'message' => 'This payment order cannot be edited because it is not in draft status.',
    //                     'status' => $status,
    //                 ]);
    //         }
    //     } else{
    //         $record = DN_PaymentOrder::create($pairs);
    //     }
    //     $record = DN_PaymentOrder::updateOrCreate(['id' => $request->paymentOrderID], $pairs);
    //     DN_PaymentOrderItem::where('payment_order_id', '=', $request->paymentOrderID)->delete();
    //     // save order items
    //     $itemCount = 0;
    //     foreach ($request->service as $item) {
    //         $subRecords = DN_PaymentOrderItem::create([
    //             'payment_order_id' => $record->id,
    //             'item_id' => $request->service[$itemCount],
    //             'payment_reason' => "",
    //             'unit_price' => $request->unit_price[$itemCount],
    //             'qty' => $request->qty[$itemCount],
    //             'total_price' => $request->total_price[$itemCount],
    //             'discount' => $request->discount[$itemCount],
    //         ]);
    //         $itemCount++;
    //     }
    //     $status = $request->has('hold_this_payment') ? config('dn_constants.hold_card_status')  : config('dn_constants.draft_card_status');
    //     $patientstatus = $request->has('hold_this_payment') ? config('dn_constants.hold_patient_status') : config('dn_constants.active_patient_status');
    //     if ($request->filled('pocardid')) {
    //         DN_PatientCard::where('id', $request->pocardid)->update(['status' => $status]);
    //     }
    //     if ($request->filled('patient')) {
    //         DN_Patient::where('id', $request->patient)->update(['card_status' => $status,'status' => $patientstatus]);
    //     }
    //     if ($request->paymentOrderID) {
    //         // update action log
    //         $findid = $record->id;
    //         $userid = Auth()->user()->id;
    //             if($record->waiting_no){
    //                 $this->logAction($request->paymentOrderID, 'dn_payment_order_waiting', 'Edited', 'Edited', '');
    //             } else {
    //                 $this->logAction($request->paymentOrderID, 'dn_payment_order', 'Edited', 'Edited', '');
    //             }
    //         }
    //     else {
    //         // save action log
    //         $findid = $record->id;
    //         $userid = Auth()->user()->id;
    //         $this->logAction($record->id, 'dn_payment_order', 'Create', 'Created', '');
    //     }
    //     $action = $request->paymentOrderID ? 'update' : 'create';
    //     $record->load(['patient', 'items', 'invoice_to']);
    //     $this->broadcastUpdate($record, $action, 'payment-order' );
    //     // Broadcast the update
    //     return response()->json([
    //         'success' => 200,
    //         'paymentorder' => $request->paymentOrderID,
    //         'payment_order' => $record,
    //     ]);
    // }
public function getPaymentOrder(Request $request, $from, $id)
{
    $record = DN_PaymentOrder::with(['patient', 'items', 'invoice_to', 'station.strmrc', 'invoice', 'patient.cards'])
        ->find($id);

    $hasVoidCards = false;
    $isLatestVoidCard = false;
    $hasothercard=false;
    $duplicateCards = [];
    if ($record && $record->patient) {
        $cardid = $record->card_id;
        $patientId = $record->patient->id;
        $voidStatus = config('dn_constants.void_card_status');
        $draftinvoice= config('dn_constants.draft_card_status');
        // Check if patient has any void cards
        $hasVoidCards = DN_PatientCard::where('id', $cardid)
            ->where('status', $voidStatus)
            ->exists();
            $checkexist = DN_PatientCard::where('patient_id', $patientId)
                    ->where('status',$voidStatus ) // void status
                    ->latest('created_at') // orders by created_at DESC
                    ->exists(); // gets the most recent one
        if ($checkexist) {
            $latestcardid = DN_PatientCard::where('patient_id', $patientId)
                ->where('status',$voidStatus ) // void status
                ->latest('created_at') // orders by created_at DESC
                ->first()->id; // gets the most recent one
                if($latestcardid== $cardid) {
                    $isLatestVoidCard = true;
                $hasothercard = DN_PatientCard::where('patient_id', $patientId)
                ->where('status',$draftinvoice) // void status
                ->exists();
                // gets the most recent one
                } else {
                    $isLatestVoidCard = false;
                }
        }
        // Check for duplicate active cards (only if not checking void cards)
        $activeCards = DN_PatientCard::where('id', $cardid)
            ->where('status', '!=', $voidStatus)
            ->get();
        $groupedCards = $activeCards->groupBy('card_type');
        foreach ($groupedCards as $cardType => $cards) {
            if ($cards->count() > 1) {
                $duplicateCards[$cardType] = $cards->count();
            }
        }
    }

    switch ($from) {
        case 'paymentorder':
            $action = $record->actions();
            break;
        default:
            $action = $record->waitningactions();
            break;
    }

    return response()->json([
        'success' => $cardid,
        'duplicate_cards' => $duplicateCards,
        'has_duplicates' => !empty($duplicateCards),
        'hasothercard' => $hasothercard,
        'isLatestVoidCard' => $isLatestVoidCard,
        'has_void_cards' => $hasVoidCards, // New flag indicating void cards exist
        'void_card_status' => config('dn_constants.void_card_status'), // For reference
        'payment_order' => $record,
        'actions' => $action,
    ]);
}
    // public function getPaymentOrder(Request $request,$from, $id)
    // {
    //     $record = DN_PaymentOrder::with('patient', 'items', 'invoice_to', 'station.strmrc', 'invoice')->find($id);

    //     switch ($from) {
    //         case 'paymentorder':
    //             $action=  $record->actions();
    //         break;
    //         default:
    //         $action=  $record->waitningactions();
    //             break;
    //     }
    //     return response()->json([
    //         'success' => 200,
    //         'payment_order' => $record,
    //         'actions' => $action,
    //     ]);
    // }

    public function invoicePaymentOrder(Request $request, $id)
    {
        $next = 1;
        $count = DN_PaymentOrder::where('waiting_no', '!=', null)->count();
        if ($count > 0) {
            $next = $count + 1;
        }
        $nextNum = DN_PaymentOrder::formatID($next);
        $recordIDwaiting = config('dn_constants.dn_payment_order_waiting_prefix')
                    . $nextNum
                    . '/'
                    . config('dn_constants.curr_fiscal_year_code');
        $dupWaitNo = true;
        while ($dupWaitNo) {
            $dupCheck = DN_PaymentOrder::where('waiting_no', '=', $recordIDwaiting)->get();
            if (count($dupCheck) > 0) {
                $next+=1;
                $nextNum = DN_PaymentOrder::formatID($next);
                $recordIDwaiting = config('dn_constants.dn_payment_order_waiting_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
            }
            else {
                $dupWaitNo = false;
            }
        }
        $rec = DN_PaymentOrder::find($id);
        $oldwaiting=$rec->waiting_no;
        $rec->waiting_no = $recordIDwaiting;
        $rec->waiting_date = date('Y-m-d');
        $rec->status = config('dn_constants.waiting_payment_order_status');
        $rec->save();
        $findid = $rec->id;
        $this->logAction($rec->id, 'dn_payment_order', 'Send to invoice', 'Send', $request->reason);
        $actionType = ($oldwaiting === null) ? 'Create(From Payment Order)' : 'Receive(From Payment Order)';
        $this->logAction( $rec->id, 'dn_payment_order_waiting',  $actionType, 'Received',  $request->reason);
        // response content
        //$this->broadcastUpdate($request, $rec,'send to invoice');
        $rec->load(['patient', 'items', 'invoice_to']);
        $this->broadcastUpdate($rec, 'send to invoice', 'payment-order' );
        $result['success'] = true;
        $result['status'] = "Payment Order Sent to Invoice successfully";
        return response()->json($result);
    }

    public function voidPaymentOrder(Request $request, $id)
    {
        $rec = DN_PaymentOrder::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_payment_order_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        //actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_payment_order", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        if($rec->waiting_no) {
            $this->logAction($rec->id, 'dn_payment_order_waiting', 'Void(from payment order)', 'Void', $request->reason);
        }
        $this->logAction($rec->id, 'dn_payment_order', 'Void', 'Void', $request->reason);
        // update patient card status
        if ($rec->card_id) {
            DN_PatientCard::where('id', $rec->card_id)->update(['status' => config('dn_constants.void_card_status')]);
            $this->logAction($rec->card_id, 'patient_card', 'Void(from payment order)', 'Void', $request->reason);
        }
        if($rec->patient_id) {
            DN_Patient::where('id', $rec->patient_id)->update(['card_status' => config('dn_constants.void_card_status')]);
        }
        //$this->broadcastUpdate($request, $rec,'void');
        $rec->load(['patient', 'items', 'invoice_to']);
        $this->broadcastUpdate($rec, 'void', 'payment-order' );
        // response content
        $result['success'] = true;
        $result['status'] = "Payment Order void successfully";
        $result['payment_order'] = $rec;
        return response()->json($result);
    }
    public function undoVoidPaymentOrder(Request $request, $id)
    {
        $rec = DN_PaymentOrder::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_payment_order", 'action' => "Undo Void", 'status' => "Undo Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        //$this->broadcastUpdate($request, $rec,'undovoid');
        // update patient card status
        if($rec->waiting_no) {
            $this->logAction($rec->id, 'dn_payment_order_waiting', 'Undo Void(from payment order)', 'Undo Void', $request->reason);
        }
        if ($rec->card_id) {
            DN_PatientCard::where('id', $rec->card_id)->update(['status' => config('dn_constants.draft_card_status')]);
            $this->logAction($rec->card_id, 'patient_card', 'undovoid(from payment order)', 'undovoid', $request->reason);
        }
        if($rec->patient_id) {
            DN_Patient::where('id', $rec->patient_id)->update(['card_status' => config('dn_constants.draft_card_status')]);
        }
        $rec->load(['patient', 'items', 'invoice_to']);
        $this->broadcastUpdate($rec, 'undovoid', 'payment-order' );
        // response content
        $result['success'] = true;
        $result['status'] = "Payment Order Undo void successfully";

        return response()->json($result);
    }

    public function undoBackToPaymentOrder(Request $request, $id)
    {
        $rec = DN_PaymentOrder::find($id);
        $rec->status = config('dn_constants.waiting_payment_order_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_payment_order_waiting", 'action' => "Undo Back to PO", 'status' => "Undo Back to PO", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        //$this->broadcastUpdate($request, $rec,'undovoid');
        $rec->load(['patient', 'items', 'invoice_to']);
        $this->broadcastUpdate($rec, 'undobackpo', 'payment-order' );
        // response content
        $result['success'] = true;
        $result['status'] = "Payment Order Undo void successfully";

        return response()->json($result);
    }


    public function backToDraftPaymentOrder(Request $request, $from,$id)
    {
        $rec = DN_PaymentOrder::find($id);
        // --
        //$rec->waiting_no = null;
        // $rec->invoice_type = null;
        $rec->pos_id = null;
        $rec->process_type = null;
        $rec->payment_type = null;
        $rec->receipt_type = null;
        $rec->receipt_no = null;
        $rec->fs_no = null;
        $rec->doc_no = null;
        $rec->mrc_no = null;
        $rec->doc_No = null;
        //$rec->waiting_date = null;
        $rec->invoice_date = null;
        // --
        $action='';
        $status='';
        switch ($from) {
            case 'paymentorder':
                $rec->status = config('dn_constants.draft_payment_order_status');
                $action = 'Back to Draft';
                $status = 'Back to Draft';
                $this->logAction($rec->id, 'dn_payment_order', 'Back to Draft', 'Back to Draft', $request->reason);
                if($rec->waiting_no) {
                    $this->logAction($rec->id, 'dn_payment_order_waiting', 'Return from Payment Order', 'Return from Payment Order', $request->reason);
                }
                break;
            default:
                $rec->status = config('dn_constants.returned_from_waiting_payment_order_status');
                $action = 'Return From Waitng';
                $status = 'Return From Waitng';
                $pagename='dn_payment_order';
                $pagewaiting= 'dn_payment_order_waiting';
                $action = 'Return to Payment Order';
                $status = 'Return to Payment Order';
                $this->logAction($rec->id, 'dn_payment_order', 'Return From Waiting', 'Return From Waiting', $request->reason);
                $this->logAction($rec->id, 'dn_payment_order_waiting', 'Return to payment order', 'return to payment order', $request->reason);
                    break;
        }
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        $rec->load(['patient', 'items', 'invoice_to']);
        $this->broadcastUpdate($rec, 'back to draft', 'payment-order');
        // response content
        $result['success'] = true;
        $result['status'] = "Payment Order Back to Draft successfully";
        return response()->json($result);
    }
            protected function logAction($pageId, $pageName, $action, $status, $reason){
                actions::create([
                    'user_id' => auth()->id(),
                    'pageid' => $pageId,
                    'pagename' => $pageName,
                    'action' => $action,
                    'status' => $status,
                    'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'reason' => $reason
                ]);
        }
}
