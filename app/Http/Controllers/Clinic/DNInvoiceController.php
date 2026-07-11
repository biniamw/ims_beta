<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\{store,storemrc,actions,customer,Category,Regitem};
use App\Models\Clinic\{DN_Invoice,DN_InvoiceItem,DN_PatientCard,DN_PaymentOrder,DN_PaymentOrderItem,DN_Patient};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\InvoiceSaveRequest;
use Response;
use App\Traits\BroadcastsUpdates;

class DNInvoiceController extends Controller
{
    use BroadcastsUpdates;
    public function invoices(Request $request)
    {
        $patients = DN_Patient::all();
        $customers = customer::all();
        $categories = Category::with('services')->where('Name', 'LIKE', 'DN%')
            ->where('Name', 'LIKE', 'dn%')
            ->get();
        $services = Regitem::with('category')->get();
        $paymentOrders = DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            // ->where('status', '=', config('dn_constants.waiting_payment_order_status'))
            ->orderBy('created_at', 'DESC')
            ->get();
        $userid = Auth()->user()->id;
        $storeSrc = DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="' . $userid . '" AND storeassignments.Type=4 AND stores.ActiveStatus="Active" AND stores.type="Shop" AND stores.IsDeleted=1');
        $currentdate = Carbon::today()->toDateString();
        $fiscalyr = DB::table('settings')->latest()->value('FiscalYear');
        //$fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $fiscalyears = DB::table('fiscalyear')
            ->where('FiscalYear', '<=', $fiscalyr)
            ->orderBy('FiscalYear', 'DESC')
            ->get();

        // Use ->get() instead of DB::select for better Laravel collection handling
            // First get all Type=6 stores
            $type6Stores = DB::table('storeassignments')
            ->select('storeassignments.StoreId', 'stores.Name as StoreName')
            ->join('stores', 'storeassignments.StoreId', 'stores.id')
            ->where([
                ['storeassignments.UserId', $userid],
                ['stores.ActiveStatus', 'Active'],
                ['stores.type', 'Shop'],
                ['stores.IsDeleted', 1],
                ['storeassignments.Type', 6]
            ])
            ->get();
    // Get just the StoreIds from Type=6 results
    $type6StoreIds = $type6Stores->pluck('StoreId')->toArray();
        $storeSrc = DB::table('storeassignments')
                        ->select('storeassignments.StoreId', 'stores.Name as StoreName')
                        ->join('stores', 'storeassignments.StoreId', 'stores.id')
                        ->where([
                            ['storeassignments.UserId', $userid],
                            ['stores.ActiveStatus', 'Active'],
                            ['stores.type', 'Shop'],
                            ['stores.IsDeleted', 1],
                            ['storeassignments.Type', 4]
                        ])
                        ->when(!empty($type6StoreIds), function($query) use ($type6StoreIds) {
                            $query->whereIn('storeassignments.StoreId', $type6StoreIds);
                        })
                        ->get();
        $totalinvoice = DN_Invoice::count();
        $draftinvoice= DN_Invoice::where('status', config('dn_constants.draft_invoice_status'))->count();
        $pendinginvoice = DN_Invoice::where('status', config('dn_constants.pending_invoice_status'))->count();
        $verifyinvoice= DN_Invoice::where('status', config('dn_constants.verify_invoice_status'))->count();
        $confirminvoice= DN_Invoice::where('status', config('dn_constants.confirm_invoice_status'))->count();
        $refundinvoice= DN_Invoice::where('status', config('dn_constants.refund_invoice_status'))->count();
        $voidinvoice = DN_Invoice::where('status', config('dn_constants.void_invoice_status'))->count();
        $waitingStatuses = [
            config('dn_constants.waiting_payment_order_status'),
            config('dn_constants.returned_from_waiting_payment_order_status'),
            config('dn_constants.void_payment_order_status'),
            config('dn_constants.draft_payment_order_status'),
        ];
        $returnStatuses = [
            config('dn_constants.waiting_payment_order_status'),
            config('dn_constants.returned_from_waiting_payment_order_status'),
            config('dn_constants.void_payment_order_status'),
        ];
        $voidStatus = [
            config('dn_constants.waiting_payment_order_status'),
            config('dn_constants.returned_from_waiting_payment_order_status'),
            config('dn_constants.void_payment_order_status'),
        ];
        $totalwaiting= DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            ->orWhereDoesntHave('invoice')
            ->whereIn('status', $waitingStatuses)
            ->whereNotNull('waiting_no')->count();
            $totalreturnwaiting=DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            ->orWhereDoesntHave('invoice')
            ->whereIn('status', $returnStatuses)
            ->whereNotNull('waiting_no')->count();
            $totalvoidwaiting=DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            ->orWhereDoesntHave('invoice')
            ->where('status', config('dn_constants.void_payment_order_status'))
            ->whereNotNull('waiting_no')->count();
        return view('dn_patient.invoice-list', compact('patients', 'customers', 'categories', 'services', 'paymentOrders',
        'storeSrc','currentdate','fiscalyears','storeSrc','totalinvoice','draftinvoice','pendinginvoice','verifyinvoice','confirminvoice',
        'refundinvoice','voidinvoice', 'totalwaiting','totalreturnwaiting','totalvoidwaiting'));
    }
    public function getallpaymentorders(){
        $paymentOrders = DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            ->orderBy('created_at', 'DESC')
            ->get();
            return Response::json([
                'success' => 200,
                'message' => 'Payment Order is retrieved successfully',
                'paymentOrders' => $paymentOrders,
        ]);
    }
    public function listWaitings(Request $request)
    {
        $waitingStatuses = [
            config('dn_constants.waiting_payment_order_status'),
            config('dn_constants.returned_from_waiting_payment_order_status'),
            config('dn_constants.void_payment_order_status'),
            config('dn_constants.draft_payment_order_status'),
        ];
        $records = DN_PaymentOrder::with('patient', 'items', 'invoice_to')
            ->orWhereDoesntHave('invoice')
            ->whereIn('status', $waitingStatuses)
            ->whereNotNull('waiting_no')  // <-- Add this line
            ->orderBy('waiting_no', 'DESC')
            ->get();
        return datatables()->of($records)->addIndexColumn()->toJson();
    }
    public function listInvoices(Request $request, $other) {
        $query = DN_Invoice::with('patient', 'items', 'invoice_to', 'payment_order', 'station.strmrc');
        if ($other == 0) {
            $query->where('tax', '=', 0);
        }
        $records = $query->orderBy('id', 'DESC')->get();
        return datatables()->of($records)->addIndexColumn()->toJson();
    }
    public function splitInvoice(Request $request, $id)
    {
        $poData = DN_PaymentOrder::find($id);

        $cashamount= $poData->cash_amount;
        $creditamount= $poData->credit_amount;
                if($cashamount>0){
                    $cashsubtotal = ($poData->sub_total * $cashamount) / 100;
                    $cashgrandtotal = ($poData->grand_total * $cashamount) / 100;
                    $pairs = [
                        'payment_order_id' => $poData->id,
                        'patient_id' => $poData->patient_id,
                        'invoice_to' => $poData->invoice_to,
                        'have_invoice' => $poData->have_invoice,
                        'no_of_services' => $poData->no_of_services,
                        'process_type' => config('dn_constants.with_process_type'),
                        'invoice_type' => config('dn_constants.payment_order_invoice_reference'),
                        'payment_type' => config('dn_constants.cash_payment_type'),
                        'invoice_date' => $request->invoice_date,
                        'sub_total' => $cashsubtotal,
                        'tax' => 0,
                        'grand_total' => $cashgrandtotal,
                        'net_pay' => $cashgrandtotal,
                        'status' => config('dn_constants.draft_invoice_status'),
                    ];
                    $next = 1;
                        $count = DN_Invoice::all()->count();
                        if ($count > 0) {
                            $next = $count + 1;
                        }
                        $nextNum = DN_Invoice::formatID($next);
                        $recordID = config('dn_constants.dn_invoice_id_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
                            $pairs['invoice_id'] = $recordID;

                    $record = DN_Invoice::create($pairs);
                $items= DN_PaymentOrderItem::where('payment_order_id', '=', $id)->get();

                foreach ($items as $item) {
                    $unipriceincash= ($item->unit_price * $cashamount) / 100;
                    $totalprice = ($item->total_price * $cashamount) / 100;
                    $subRecords = DN_InvoiceItem::create([
                        'invoice_id' => $record->id,
                        'item_id' => $item->item_id,
                        'payment_reason' => "",
                        'unit_price' => $unipriceincash,
                        'qty' => $item->qty,
                        'total_price' => $totalprice,
                        'discount' => $item->discount,
                    ]);
                }
                $this->logAction($record->id, 'dn_invoice', 'Created', 'Created', '');
                }
                if($creditamount>0){
                    $creditsubtotal = ($poData->sub_total * $creditamount) / 100;
                    $creditgrandtotal = ($poData->grand_total * $creditamount) / 100;
                    $pairs = [
                        'payment_order_id' => $poData->id,
                        'patient_id' => $poData->patient_id,
                        'invoice_to' => $poData->invoice_to,
                        'have_invoice' => $poData->have_invoice,
                        'no_of_services' => $poData->no_of_services,
                        'process_type' => config('dn_constants.with_process_type'),
                        'invoice_type' => config('dn_constants.payment_order_invoice_reference'),
                        'payment_type' => config('dn_constants.credit_payment_type'),
                        'invoice_date' => $request->invoice_date,
                        'sub_total' => $creditsubtotal,
                        'tax' => 0,
                        'grand_total' => $creditgrandtotal,
                        'net_pay' => $creditgrandtotal,
                        'status' => config('dn_constants.draft_invoice_status'),
                    ];
                        $next = 1;
                        $count = DN_Invoice::all()->count();
                        if ($count > 0) {
                            $next = $count + 1;
                        }
                        $nextNum = DN_Invoice::formatID($next);
                        $recordID = config('dn_constants.dn_invoice_id_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
                            $pairs['invoice_id'] = $recordID;
                    $record = DN_Invoice::create($pairs);
                    $items= DN_PaymentOrderItem::where('payment_order_id', '=', $id)->get();
                    foreach ($items as $item) {
                        $unipriceincredit= ($item->unit_price * $creditamount) / 100;
                        $totalprice = ($item->total_price * $creditamount) / 100;
                        $subRecords = DN_InvoiceItem::create([
                            'invoice_id' => $record->id,
                            'item_id' => $item->item_id,
                            'payment_reason' => "",
                            'unit_price' => $unipriceincredit,
                            'qty' => $item->qty,
                            'total_price' => $totalprice,
                            'discount' => $item->discount,
                        ]);
                    }
                    $this->logAction($record->id, 'dn_invoice', 'Created', 'Created', '');
                }
                $action = 'create';
                $record->load(['patient', 'payment_order']);
                $this->broadcastUpdate($record, $action, 'invoice' );
        return response()->json([
            'success' => 200,
            'poData' => $poData,
            'items' => $items,
        ]);
    }
    public function saveInvoice(InvoiceSaveRequest $request)
    {
        $pairs = [
            'invoice_type' => $request->invoice_type,
            'payment_order_id' => $request->payment_order,
            'patient_id' => $request->patient,
            'invoice_to' => $request->invoice_to,
            'pos_id' => $request->pos,
            'process_type' => $request->process_type,
            'receipt_type' => $request->receipt_type,
            'mrc_no' => $request->mrc_no,
            'fs_no' => $request->fs_no,
            'doc_no' => $request->doc_no,
            'payment_type' => $request->payment_type,
            'receipt_no' => $request->receipt_no,
            'invoice_date' => $request->invoice_date,
            'remark' => $request->remark,
            'sub_total' => $request->sub_total,
            'tax' => $request->tax,
            'grand_total' => $request->grand_total,
            'withhold' => $request->withhold,
            'vat' => $request->vat,
            'net_pay' => $request->net_pay,
            'no_of_services' => $request->no_of_services,
            'payable_amount' => 0.0,
            'remaining_amount' => 0.0,
            'status' => config('dn_constants.draft_invoice_status'),
            'total_discount' => $request->total_discount,
            'have_invoice' => $request->have_invoice,
        ];
        if($request->cancelcheckboxvalue){
            $pairs['status'] = config('dn_constants.cancelled_invoice_status');
        }
        else if($request->testcheckboxvalue){
            $pairs['status'] = config('dn_constants.tested_invoice_status');
        }
        if(empty($request->tax)) {
            $pairs['mrc_no'] = null;
            $pairs['fs_no'] = null;
            $pairs['doc_no'] = null;
            $pairs['receipt_no'] = null;
        }
        // generate record ID
        if (empty($request->invoiceID)) {
            $next = 1;
            $count = DN_Invoice::all()->count();
            if ($count > 0) {
                $next = $count + 1;
            }
            $nextNum = DN_Invoice::formatID($next);
            $recordID = config('dn_constants.dn_invoice_id_prefix')
                . $nextNum
                . '/'
                . config('dn_constants.curr_fiscal_year_code');
                $pairs['invoice_id'] = $recordID;
        }
        // save to database
        if($request->invoiceID){
            $invoice= DN_Invoice::find($request->invoiceID);
                $allowedStatuses = [
                        config('dn_constants.draft_invoice_status'),
                        config('dn_constants.pending_invoice_status'),
                        config('dn_constants.verified_invoice_status')
                    ];
                    if (!in_array($invoice->status, $allowedStatuses)) {
                return response()->json([
                    'notedit' => 403,
                    'message' =>'Invoice can only be edited when in Draft, pending, or verify status',
                    'current_status' => $invoice->status,
                    'allowed_statuses' => $allowedStatuses,
                ]);
        }
        }
        $record = DN_Invoice::updateOrCreate(['id' => $request->invoiceID], $pairs);
        DN_InvoiceItem::where('invoice_id', '=', $request->invoiceID)->delete();
        // save order items
        $itemCount = 0;
        if (is_array($request->service)) {
            foreach ($request->service as $item) {
                $subRecords = DN_InvoiceItem::create([
                    'invoice_id' => $record->id,
                    'item_id' => $request->service[$itemCount],
                    'payment_reason' => "",
                    'unit_price' => $request->unit_price[$itemCount],
                    'qty' => $request->qty[$itemCount],
                    'total_price' => $request->total_price[$itemCount],
                    'discount' => $request->discount[$itemCount],
                ]);
                $itemCount++;
            }
        }
        if (empty($request->invoiceID)) {
            if($request->cancelcheckboxvalue){
                $latestID = DN_Invoice::latest('id')->value('id');
                $this->checkCancelOrVoid($request,$latestID);
            } else{
                if($request->fs_no){
                    $fsordoc=$request->fs_no;
                } else{
                    $fsordoc=$request->doc_no;
                }
                $this->autoincrementinvoice($request->receipt_type,$request->payment_type,$request->pos,$request->mrc_no,$fsordoc,$request->receipt_no);
            }
    }
        if ($request->invoiceID) {
            // update action log
            $findid = $record->id;
            $userid = Auth()->user()->id;
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        } else {
            // save action log
            $findid = $record->id;
            $userid = Auth()->user()->id;
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        }
        $action = $request->invoiceID ? 'update' : 'create';
        $record->load(['patient', 'payment_order']);
        $this->broadcastUpdate($record, $action, 'invoice' );
        return response()->json([
            'success' => 200,
            'invoice' => $record,
        ]);
    }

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

    public function checkCancelOrVoid($request, $latestID)
{
    if ($request->receipt_type == config('dn_constants.fiscal_receipt_type')) {
        return $this->handleFiscalReceipt($request, $latestID);
    }

    return $this->handleNonFiscalReceipt($request, $latestID);
}

protected function handleFiscalReceipt($request, $latestID)
{
    $storemrc = storemrc::where('store_id', $request->pos)
        ->where('mrcNumber', $request->mrc_no)
        ->latest()
        ->first();

    if ($storemrc->fiscalvoidtype == 0) {
        return Response::json(['voidtypeisnotset' => 200]);
    }

    $this->processFiscalVoid($request, $latestID, $storemrc);
}

protected function processFiscalVoid($request, $latestID, $storemrc)
{
    $fsvoid = $storemrc->fiscalvoidtype;
    $updateData = [];
    $invoiceUpdate = [];

    // Determine values based on void type
    if (in_array($fsvoid, [1, 3])) {
        $fsValue = (int)$request->fs_no;
        $updateData['fsnumber'] = $fsValue;
        $invoiceUpdate['receipt_no'] = '';
    }
    if (in_array($fsvoid, [2, 3])) {
        $invoiceValue = $this->extractInvoiceNumber($request->receipt_no);
        $column = $request->payment_type == config('dn_constants.cash_payment_type')
            ? 'fiscalcashinvoice'
            : 'fiscalcreditinvoice';
        $updateData[$column] = $invoiceValue;
        $invoiceUpdate['fs_no'] = '';
    }
    // Perform updates
    if (!empty($updateData)) {
        storemrc::where('store_id', $request->pos)
            ->where('mrcNumber', $request->mrc_no)
            ->update($updateData);
    }
    if (!empty($invoiceUpdate) && $fsvoid != 3) {
        DN_Invoice::where('id', $latestID)->update($invoiceUpdate);
    }
}

protected function handleNonFiscalReceipt($request, $latestID)
{
    $column = $request->payment_type == config('dn_constants.cash_payment_type')   ? 'manualcashinvoice'  : 'manualcreditinvoice';
    store::where('id', $request->pos)->increment('manualnumber', 1, [$column => DB::raw($column.'+1')]);
    DN_Invoice::where('id', $latestID)->update(['receipt_no' => '']);
}

public function getinvoiceandmanulnumber($store, $paymentType, $salesId)
{
    $storeMrc = store::find($store);
    if (!$storeMrc) {
        return response()->json(['success' => 0, 'message' => 'Store not found']);
    }
    // Default case when salesId is 0
    if ($salesId == 0) {
        $manualNumber = sprintf("%03d", $storeMrc->manualnumber + 1);
        return response()->json([
            'success' => 1,
            'invoice' => $manualNumber,
            'isalelast' => 0,
            'isincrement' => $storeMrc->isincrement,
        ]);
    }
    // Determine payment type conditions
    $paymentTypeCondition = $paymentType ==  config('dn_constants.cash_payment_type') ? 1 : 2;
    // Check if there are newer invoices
    $isaleLast = DN_Invoice::where('id', '>', $salesId)
        ->where('pos_id', $store)
        ->where('receipt_type', 2)
        ->where('payment_type', $paymentTypeCondition)
        ->count();

    // Get the latest previous invoice
    $latestInvoice = DN_Invoice::where('id', '<', $salesId)
        ->where('pos_id', $store)
        ->where('receipt_type', 2)
        ->where('payment_type', $paymentTypeCondition)
        ->latest()
        ->first();

    // Calculate invoice value
    $invoiceValue = $latestInvoice
        ? sprintf("%03d", (int)$latestInvoice->doc_no + 1)
        : sprintf("%03d", 1);

    return response()->json([
        'success' => 1,
        'invoice' => $invoiceValue,
        'isalelast' => $isaleLast,
        'isincrement' => $storeMrc->isincrement,
    ]);
}
protected function extractInvoiceNumber($invoiceNo)
{
    $invoiceParts = explode("-", $invoiceNo);
    return (int)end($invoiceParts);
}
    public function autoincrementinvoice($voucherType, $paymentType, $store, $CustomerMRC, $fsnumber, $invoice)
{
    // Determine the column based on voucher and payment types
    $isFiscal = $voucherType == 1; // 1 = Fiscal-Receipt, else Manual-Receipt
    $isCash = $paymentType == 1;
    $column = $isFiscal ? ($isCash ==  config('dn_constants.cash_payment_type') ? 'fiscalcashinvoice' : 'fiscalcreditinvoice') : ($isCash ==  config('dn_constants.cash_payment_type') ? 'manualcashinvoice' : 'manualcreditinvoice');
    // Process based on voucher type
    if ($isFiscal) {
        $fs_value = (int)$fsnumber;
        $invoice_value = (int)last(explode("-", $invoice));
        storemrc::where('store_id', $store)->where('mrcNumber', $CustomerMRC)->update(['fsnumber' => $fs_value,$column => $invoice_value]);
    } else {
        store::where('id', $store) ->update(['manualnumber' => (int)$fsnumber]);
    }
}
    public function getinvoiceandfsnumber($store,$mrc,$paymentype,$addoredit){
        $invoice=-1;
        $numpading=0;
        $isalelast=0;
        $before=-1;
        $after=-1;
        $invoice_value=1;
        $prefix=0;
        $exist=0;
        $count=-1;
        $status='';
        $fsnumber=1;
        $vouchernumber=-1;
        $isadd='--';
        $storemrc=storemrc::where('store_id',$store)->where('mrcNumber',$mrc)->latest()->first();
        $voidtype=$storemrc->fiscalvoidtype;
        switch($voidtype){
            case 1:
                $numpading=8;
                break;
            default:
                $numpading=7;
        }
        switch ($addoredit) {
            case 0:
                $isadd='Yes';
                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                $cash=sprintf("%0".$numpading."d", $storemrc->fiscalcashinvoice+1);
                $credit=sprintf("%0".$numpading."d", $storemrc->fiscalcreditinvoice+1);
                switch ($paymentype) {
                    case  config('dn_constants.cash_payment_type'):
                        $invoice=$cash;
                        $prefix=$storemrc->cashprefix;
                        break;
                    default:
                        $invoice=$credit;
                        $prefix=$storemrc->creditprefix;
                        break;
                }
            break;
            default:
                $isadd='No';
                $status=DN_Invoice::where('id',$addoredit)->first()->status;
                $isalelast=DN_Invoice::where([['id','>',$addoredit],['pos_id',$store],['mrc_no',$mrc]])->count();
                switch ($paymentype) {
                    case  config('dn_constants.cash_payment_type'):
                        $exist=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.cash_payment_type')]])->exists();
                        $prefix=$storemrc->cashprefix;
                        switch ($exist) {
                            case true:
                                switch ($storemrc->fiscalvoidtype) {
                                    case 1:
                                            $invoice=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.cash_payment_type')],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                                        break;
                                    default:
                                        $invoice=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.cash_payment_type')]])->latest()->first()->invoiceNo;
                                        break;
                                }
                                $invoice_value=explode("-", $invoice);
                                $count=count($invoice_value);
                                $after=$invoice_value[$count-1];
                                $invoice_value = (int) $after;
                                $invoice_value+=1;
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                                break;
                            default:
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $fsnumber+1);
                                break;
                        }
                        break;
                    default:
                        $exist=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.credit_payment_type')]])->exists();
                        $prefix=$storemrc->creditprefix;
                        switch ($exist) {
                            case true:
                                switch ($storemrc->fiscalvoidtype) {
                                    case 1:
                                            $invoice=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.cash_payment_type')],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                                        break;
                                    default:
                                        $invoice=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.cash_payment_type')]])->latest()->first()->invoiceNo;
                                        break;
                                }
                                $invoice=DN_Invoice::where([['id','<',$addoredit],['pos_id',$store],['mrc_no',$mrc],['payment_type', config('dn_constants.credit_payment_type')]])->latest()->first()->invoiceNo;
                                $invoice_value=explode("-", $invoice);
                                $count=count($invoice_value);
                                $after=$invoice_value[$count-1];
                                $invoice_value = (int) $after;
                                $invoice_value+=1;
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                                break;
                            default:
                                    $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                    $fsnumber=sprintf("%08d", $fsnumber+1);
                                break;
                        }
                        break;
                }
                break;
        }
        return Response::json([
                                    'success' => 1,
                                    'fsnumber'=>$fsnumber,
                                    'invoice'=>$invoice,
                                    'void'=>$storemrc->fiscalvoidtype,
                                    'prefix'=>$prefix,
                                    'isincrement'=>$storemrc->isincrement,
                                    'isalelast'=>$isalelast,
                                    'status'=>$status,
                                    'before'=>$before,
                                    'after'=>$after,
                                    'invoice_value'=>$invoice_value,
                                    'count'=>$count,
                                    'exist'=>$exist,
                                    'isadd'=>$isadd,
                                ]);
    }
    public function getInvoice(Request $request, $id) {
        $record = DN_Invoice::with('patient', 'items', 'invoice_to', 'payment_order', 'station.strmrc')->find($id);
        $hasVoidCards = false;
        $isLatestVoidCard = false;
        $hasothercard = false;
        $duplicateCards = [];
    if ($record && $record->patient) {
        $cardid = $record->payment_order->card_id;
        $patientId = $record->patient->id;
        $voidStatus = config('dn_constants.void_card_status');
        $draftinvoice = config('dn_constants.draft_card_status');
        $nocardStatus = config('dn_constants.no_card_status');
        // Check if patient has any void or no-card status cards
        $hasVoidOrNoCards = DN_PatientCard::where('patient_id', $patientId)
            ->whereIn('status', [$voidStatus, $nocardStatus])
            ->exists();
        // Check if the current card is void or no-card status
        $currentCardStatus = DN_PatientCard::where('id', $cardid)
            ->whereIn('status', [$voidStatus, $nocardStatus])
            ->exists();
        // Check for latest void/no-card status card
        $latestVoidOrNoCard = DN_PatientCard::where('patient_id', $patientId)
            ->whereIn('status', [$voidStatus, $nocardStatus])
            ->latest('created_at')
            ->first();
        if ($latestVoidOrNoCard) {
            if ($latestVoidOrNoCard->id == $cardid) {
                $isLatestVoidCard = true;
                $hasothercard = DN_PatientCard::where('patient_id', $patientId)
                    ->where('status', $draftinvoice)
                    ->exists();
            }
        }
        // Check for duplicate active cards (excluding void/no-card status)
        $activeCards = DN_PatientCard::where('patient_id', $patientId)
            ->whereNotIn('status', [$voidStatus, $nocardStatus])
            ->get();
        $groupedCards = $activeCards->groupBy('card_type');
        foreach ($groupedCards as $cardType => $cards) {
            if ($cards->count() > 1) {
                $duplicateCards[$cardType] = $cards->count();
            }
        }
        $hasVoidCards = $hasVoidOrNoCards; // Set the flag if any void/no-card status cards exist
    }
    return response()->json([
        'success' => 200,
        'duplicate_cards' => $duplicateCards,
        'has_duplicates' => !empty($duplicateCards),
        'hasothercard' => $hasothercard,
        'isLatestVoidCard' => $isLatestVoidCard,
        'has_void_cards' => $hasVoidCards,
        'invoice' => $record,
        'actions' => $record->actions(),
    ]);
}
    public function changeToPaidInvoice(Request $request, $id)
    {
        // return response()->json(['success'=> true, 'data'=>'done']);
        // --
        $poData = DN_PaymentOrder::find($id);
        $newRec = $poData->toArray();
        // generate record ID
        $next = 1;
        $count = DN_Invoice::all()->count();
        if ($count > 0) {
            $next = $count + 1;
        }
        $nextNum = DN_Invoice::formatID($next);
        $recordID = config('dn_constants.dn_invoice_id_prefix')
            . $nextNum
            . '/'
            . config('dn_constants.curr_fiscal_year_code');
        $newRec['invoice_id'] = $recordID;
        $newRec['payment_order_id'] = $poData->id;
        $newRec['process_type'] = 1;
        $newRec['pos_id'] = 1;
        $newRec['payment_type'] = 1;
        $newRec['status'] = config('dn_constants.draft_invoice_status');
        if ($request->fsdoc_no) {
            $newRec['fs_no'] = $request->fsdoc_no;
            $newRec['doc_no'] = $request->fsdoc_no;
        }
        if ($request->receipt_no) {
            $newRec['receipt_no'] = $request->receipt_no;
        }
        $rec = DN_Invoice::create($newRec);
        // clear
        DN_InvoiceItem::where('invoice_id', '=', $rec->id)->delete();
        // get po items
        $services = DN_PaymentOrderItem::where('payment_order_id', '=', $poData->id)->get();
        // save order items
        foreach ($services as $item) {
            $subRecords = DN_InvoiceItem::create([
                'invoice_id' => $rec->id,
                'item_id' => $item->item_id,
                'payment_reason' => "",
                'unit_price' => $item->unit_price,
                'qty' => $item->qty,
                'total_price' => $item->total_price,
                'discount' => $item->discount,
            ]);
        }
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // --
        // $poData->status = config('dn_constants.completed_payment_order_status');
        // $poData->save();
        // // --
        // $findid2 = $poData->id;
        // actions::insert(['user_id' => $userid, 'pageid' => $findid2, 'pagename' => "dn_payment_order", 'action' => "Paid", 'status' => "Paid", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->first();

        if ($cardService) {
            $patientCard = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
                ->orderBy('updated_at', 'DESC')
                ->first();
            if ($patientCard) {
                $patientCard->status = config('dn_constants.active_card_status');
                $patientCard->save();
            }
        }
        // response content

        $result['success'] = true;
        $result['status'] = "Invoice draft created successfully";
        return response()->json($result);
    }

    public function backToDraftInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->status = config('dn_constants.draft_invoice_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Back to Draft", 'status' => "Back to Draft", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'back to draft', 'invoice' );
        // response content
        $ac=$rec->actions();
        $result['success'] = true;
        $result['actions'] = $ac;
        $result['status'] = "Invoice Back to Draft successfully";
        return response()->json($result);
    }
    public function changeToPendingInvoice(Request $request, $id)
{
    $rec = DN_Invoice::find($id);

    if (!$rec) {
        return response()->json([
            'success' => false,
            'message' => 'Invoice not found'
        ], 404);
    }

    // Validation checks
    $errors = [];

    if ($rec->pos_id == 0) {
        $errors[] = 'POS ID cannot be 0';
    }

    if (empty($rec->invoice_date)) {
        $errors[] = 'Invoice date cannot be null';
    }

    if (empty($rec->fs_no) && empty($rec->doc_no)) {
        $errors[] = 'Either FS No or Doc No must be provided';
    }

    if (empty($rec->receipt_type)) {
        $errors[] = 'Receipt type cannot be null';
    }

    // If there are validation errors, return them
    if (!empty($errors)) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors
        ], 422);
    }

    // Proceed with the update if validation passes
    $rec->status = config('dn_constants.pending_invoice_status');
    $rec->save();

    // save action log
    $findid = $rec->id;
    $userid = Auth()->user()->id;
    $this->logAction($findid, 'dn_invoice', 'Pending', 'Pending', '');

    $rec->load(['patient', 'payment_order']);
    $this->broadcastUpdate($rec, 'change to pending', 'invoice');

    // response content
    $ac = $rec->actions();
    $result['success'] = true;
    $result['actions'] = $ac;
    $result['status'] = "Invoice changed to pending successfully";

    return response()->json($result);
}

    public function backToPendingInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->status = config('dn_constants.pending_invoice_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Back to Pending", 'status' => "Back to Pending", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);

        // if ($rec->payment_order_id) {
        //     $rec2 = DN_PaymentOrder::find($rec->payment_order_id);
        //     if ($rec2) {
        //         // check if there are no underlying transacts before changing status
        //         $rec2->status = config('dn_constants.waiting_payment_order_status');
        //         $rec2->save();
        //         actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_payment_order", 'action' => "Waiting", 'status' => "Waiting", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        //     }
        // }

        $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->latest()
            ->first();
        if ($cardService) {
            $patientCard = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
                ->orderBy('updated_at', 'DESC')
                ->first();
            if ($patientCard) {
                $patientCard->status = config('dn_constants.draft_card_status');
                $patientCard->save();
                $recstatus = config('dn_constants.draft_card_status');
                DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $recstatus]);
            }
        }

        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'back to pending', 'invoice' );
        // response content
        $ac=$rec->actions();
        $result['success'] = true;
        $result['actions'] = $ac;
        $result['status'] = "Invoice Back to Pending successfully";
        return response()->json($result);
    }

    public function verifyInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->status = config('dn_constants.verified_invoice_status');
        $rec->save();

        // save action log
        $findid = $rec->id;

        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "verified", 'status' => "verified", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // if ($rec->payment_order_id) {
        //     $rec2 = DN_PaymentOrder::find($rec->payment_order_id);
        //     if ($rec2) {
        //         $rec2->status = config('dn_constants.completed_payment_order_status');
        //         $rec2->save();
        //         actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_payment_order", 'action' => "Paid", 'status' => "Paid", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        //     }
        // }
        // $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
        //     ->where('item_id', '=', config('dn_constants.card_item_id'))
        //     ->first();
            $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->latest()
            ->first();
        if ($cardService) {
            $patientCard = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
                ->orderBy('updated_at', 'DESC')
                ->first();
            if ($patientCard) {
                $patientCard->status = config('dn_constants.active_card_status');
                $patientCard->save();
                $recstatus = config('dn_constants.active_card_status');
                DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $recstatus]);
            }
        }
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'verify', 'invoice' );
        // response content
        $ac=$rec->actions();
        $result['actions'] = $ac;
        $result['success'] = true;
        $result['status'] = "Invoice verified successfully";
        return response()->json($result);
    }
    public function backToVerifiedInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->status = config('dn_constants.verified_invoice_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Back to Verified", 'status' => "Back to Verified", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'back to verify', 'invoice');
        // response content
        $ac=$rec->actions();
        $result['actions'] = $ac;
        $result['success'] = true;
        $result['status'] = "Invoice Back to Verified successfully";

        return response()->json($result);
    }

    public function confirmInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->status = config('dn_constants.confirmed_invoice_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Confirmed", 'status' => "Confirmed", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        // response content
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'confirm', 'invoice');
        $ac=$rec->actions();
        $result['actions'] = $ac;
        $result['success'] = true;
        $result['status'] = "Invoice confirmed successfully";

        return response()->json($result);
    }

    public function voidInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_invoice_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);

        if ($rec->payment_order_id) {
            $rec2 = DN_PaymentOrder::find($rec->payment_order_id);
            if ($rec2) {
                $findid2 = $rec2->id;
                $rec2->status = config('dn_constants.void_payment_order_status');
                $rec2->save();
                $this->logAction($findid2, 'dn_payment_order', 'Void(from invoice)', 'Void', $request->reason);
                //actions::insert(['user_id' => $userid, 'pageid' => $findid2, 'pagename' => "dn_payment_order", 'action' => "Back to Draft", 'status' => "Back to Draft", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }
        }

        $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->latest()
            ->first();
        if ($cardService) {
            $patientCard = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
                ->orderBy('updated_at', 'DESC')
                ->first();
            if ($patientCard) {
                $patientCard->status = config('dn_constants.void_card_status');
                $patientCard->save();
                $recstatus = config('dn_constants.void_card_status');
                DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $recstatus]);
                // save action log for patient card
                $this->logAction($patientCard->id, 'patient_card', 'Void(from invoice)', 'Void', $request->reason);
            }
        }

        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'void', 'invoice');
        // response content
        $ac=$rec->actions();
        $result['success'] = true;
        $result['status'] = "Invoice void successfully";
        $result['temp_status'] = $rec->status;
        $result['actions'] = $ac;


        return response()->json($result);
    }

    public function undoVoidInvoice(Request $request, $id)
{
    //$invoice = DN_Invoice::with(['patient', 'payment_order'])->findOrFail($id);
    $invoice = DN_Invoice::findOrFail($id);

    // Restore invoice status
    $invoice->status = $invoice->temp_status;
    $invoice->save();

    // Log the undo void action
    $this->logAction($invoice->id, 'dn_invoice', 'Undo Void', 'Undo Void', '');

    // Update related payment order if exists
    if ($invoice->payment_order_id) {
        $paymentOrder = DN_PaymentOrder::find($invoice->payment_order_id);
        if ($paymentOrder) {
            $paymentOrder->status = config('dn_constants.waiting_payment_order_status');
            $paymentOrder->save();
            $this->logAction($paymentOrder->id, 'dn_payment_order', 'undo Void(from invoice)', 'Void', '');
        }
    }

    // Update patient card status if applicable
    $cardService = DN_InvoiceItem::where('invoice_id', $id)
        ->where('item_id', config('dn_constants.card_item_id'))
        ->latest()
        ->first();

    if ($cardService) {
        $targetStatus = ($invoice->temp_status == config('dn_constants.verified_invoice_status') || $invoice->temp_status == config('dn_constants.confirmed_invoice_status'))
            ? config('dn_constants.active_card_status')
            : config('dn_constants.draft_card_status');
        $patientCard = DN_PatientCard::where('patient_id', $invoice->patient_id)
            ->latest('updated_at')
            ->first();
        if ($patientCard) {
            $patientCard->status = $targetStatus;
            $patientCard->save();
            DN_Patient::where('id', $invoice->patient_id)->update(['card_status' => $targetStatus]);
            $this->logAction($patientCard->id, 'patient_card', 'Undo Void(from invoice)', 'Undo Void', '');
        }
    }

    // Broadcast update & prepare response
    $invoice->load(['patient', 'payment_order']);
    $this->broadcastUpdate($invoice, 'undovoid', 'invoice');

    return response()->json([
        'success' => true,
        'temp_status' => $invoice->temp_status,
        'status' => "Invoice undo void successfully",
        'actions' => $invoice->actions(),
    ]);
}
    public function refundInvoice(Request $request, $id)
    {
        $rec = DN_Invoice::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.refunded_invoice_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Refund", 'status' => "Refunded", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        // response content
        if ($rec->payment_order_id) {
            $rec2 = DN_PaymentOrder::find($rec->payment_order_id);
            if ($rec2) {
                $findid2 = $rec2->id;
                $rec2->status = config('dn_constants.refund_payment_order_status');
                $rec2->save();
                $this->logAction($findid2, 'dn_payment_order', 'Refund(from invoice)', 'Refund', $request->reason);
            }
        }
        $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->latest()
            ->first();
        if ($cardService) {
            $patientCard = DN_PatientCard::where('patient_id', '=', $rec->patient_id)->orderBy('updated_at', 'DESC')->first();
            if ($patientCard) {
                $patientCard->status = config('dn_constants.no_card_status');
                $patientCard->save();
                $recstatus = config('dn_constants.no_card_status');
                DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $recstatus]);
            }
            $this->logAction($patientCard->id, 'patient_card', 'Refund(from invoice)', 'Refund', '');
        }
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'refund', 'invoice');
        $ac=$rec->actions();
        $result['success'] = true;
        $result['temp_status'] = $rec->status;
        $result['status'] = "Invoice refunded successfully";
        $result['actions'] = $ac;
        return response()->json($result);
    }

    public function undoRefundInvoice(Request $request, $id){
        $rec = DN_Invoice::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "dn_invoice", 'action' => "Undo Refund", 'status' => "Undo Refund", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        if($rec->payment_order_id) {
            $rec2 = DN_PaymentOrder::find($rec->payment_order_id);
            if ($rec2) {
                $findid2 = $rec2->id;
                $rec2->status = config('dn_constants.waiting_payment_order_status');
                $rec2->save();
                $this->logAction($findid2, 'dn_payment_order', 'Undo Refund(from invoice)', 'Undo Refund', '');
            }
        }
        $cardService = DN_InvoiceItem::where('invoice_id', '=', $id)
            ->where('item_id', '=', config('dn_constants.card_item_id'))
            ->latest()
            ->first();
            if ($cardService) {
        $targetStatus = ($rec->temp_status == config('dn_constants.verified_invoice_status')|| $rec->temp_status == config('dn_constants.confirmed_invoice_status'))
            ? config('dn_constants.active_card_status')
            : config('dn_constants.draft_card_status');
        $patientCard = DN_PatientCard::where('patient_id', $rec->patient_id)
            ->latest('updated_at')
            ->first();
        if ($patientCard) {
            $patientCard->status = $targetStatus;
            $patientCard->save();
            DN_Patient::where('id', $rec->patient_id)->update(['card_status' => $targetStatus]);
            $this->logAction($patientCard->id, 'patient_card', 'Undo Void(from invoice)', 'Undo Void', '');
        }
    }
        $rec->load(['patient', 'payment_order']);
        $this->broadcastUpdate($rec, 'undorefund', 'invoice');
        $ac=$rec->actions();
        $result['actions'] = $ac;
        $result['success'] = true;
        $result['status'] = "Invoice Undo refund successfully";
        return response()->json($result);
    }
    function getStationMRC($id) {
        $mrc = DB::table('storemrcs')->where('store_id', $id)->get(['mrcNumber']);
        return Response()->json($mrc);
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
