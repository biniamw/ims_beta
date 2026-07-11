<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\actions;
use App\Models\DN_PatientCard;
use App\Models\DN_Patient;
use App\Http\Requests\PatientCardSaveRequest;
use Carbon\Carbon;
use App\Models\Regitem;
use Illuminate\Support\Facades\DB;
use Response;
use App\Traits\BroadcastsUpdates;

class DNPatientCardController extends Controller
{
    use BroadcastsUpdates;
    public function savePatientCard(PatientCardSaveRequest $request, $id)
    {
        $payable = 0;
        if (!$request->not_payable) {
            $payable = 1;
        }
        $patient_card = DN_PatientCard::updateOrCreate(
            ['id' => $request->patientCardID],
            [
                'patient_id' => $id,
                'card_type' => $request->card_type,
                'issued_on' => $request->issued_on,
                'expires_on' => Carbon::createFromFormat('Y-m-d', $request->issued_on)->addDays(config('dn_constants.active_card_duration')),
                'status' => config('dn_constants.draft_card_status'),
                'remark' => $request->card_remark,
                'is_payable' => $payable,
            ]
        );
        // --
        if ($request->patientCardID) {
            // update action log
            $findid = $patient_card->id;
            $userid = Auth()->user()->id;
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        } else {
            // save action log
            $findid = $patient_card->id;
            $userid = Auth()->user()->id;
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        }
        DN_Patient::where('id', '=', $patient_card->patient_id)->update(['card_status' => $patient_card->status]);
        //$cards = DN_PatientCard::where('patient_id', '=', $id)->orderBy('created_at', 'desc')->get();
        $cards=$this->listPatientCard($id);
        $patient = DN_Patient::find($patient_card->patient_id);
        $action = $request->patientCardID ? 'update' : 'create';
        $this->broadcastUpdate($patient, $action, 'card' );
        // response content
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card saved successfully";
        return response()->json($result);
    }

    public function getPatientCard(Request $request, $id)
    {
        $patientCard = DN_PatientCard::find($id);

        return response()->json([
            'success' => 200,
            'card' => $patientCard,
            'actions' => $patientCard->actions(),
        ]);
    }
    public function patientCard(Request $request, $id)
    {
        $patient = DN_Patient::find($id);
        $first_card = $patient->first_card();
        return view('dn_patient.patient-card', ['patient' => $patient, 'first_card' => $first_card]);
    }
    public function voidPatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_card_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->status]);
        //$cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();
        $patient = DN_Patient::find($rec->patient_id);
        $this->broadcastUpdate($patient, 'void', 'card' );
        $cards=$patient->getcards();

        // response content
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card void successfully";
        return response()->json($result);
    }

    public function undoVoidPatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Undo Void", 'status' => "Undo Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->temp_status]);
        $cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();
        $patient = DN_Patient::find($rec->patient_id);
        $cards=$patient->getcards();
        // response content
        $this->broadcastUpdate($patient, 'undovoid', 'card' );
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card undo void successfully";

        return response()->json($result);
    }

    public function listPatientCard($id){
        $cards=DB::table('dn_patients')->leftJoin('dn_patient_cards', 'dn_patients.id', '=', 'dn_patient_cards.patient_id')->leftJoin('dn_payment_orders', 'dn_patients.id', '=', 'dn_payment_orders.patient_id')
        ->where('dn_patients.id', $id)
        ->select([
            DB::raw('COALESCE(dn_patient_cards.id, "") as card_id'),
            DB::raw('COALESCE(dn_patient_cards.status, "") as status'),
            DB::raw('COALESCE(dn_patient_cards.card_type, "") as card_type'),
            DB::raw('COALESCE(dn_patient_cards.issued_on, "") as issued_on'),
            DB::raw('COALESCE(dn_patient_cards.expires_on, "") as expires_on'),
            DB::raw('COALESCE(dn_payment_orders.id, "N/A") as payment_id'),
            DB::raw('COALESCE(dn_payment_orders.order_id, "N/A") as order_id'),
            DB::raw('COALESCE(dn_payment_orders.status, 0) as payment_status'),
            DB::raw('COALESCE(dn_payment_orders.waiting_no, 0) as waitingno'),
            DB::raw('COALESCE(dn_patient_cards.created_at, "") as card_created_at'),
            DB::raw('COALESCE(dn_payment_orders.created_at, "") as payment_created_at')
        ])
        ->orderByRaw('COALESCE(dn_patient_cards.created_at, dn_payment_orders.created_at) DESC')
        ->get();
        return $cards;
    }
    public function confirmPatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->status = config('dn_constants.active_card_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Confirmed", 'status' => "Confirmed", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->status]);
        $cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $patient = DN_Patient::find($rec->patient_id);
        $this->broadcastUpdate($patient, 'confirm', 'card' );
        // response content
        $result['success'] = true;
        $result['card'] = $rec;
        $result['cards'] = $cards;
        $result['status'] = "Patient card confirmed successfully";
        return response()->json($result);
    }
    public function invoicePatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->status = config('dn_constants.pending_invoice_card_status');
        $rec->save();
        $cardItem = Regitem::where('Code', '=', config('dn_constants.card_item_code'))->first();
        $waitingInvoice = DNInvoiceController::saveWaitingInvoice([
            'item_id' => $cardItem->id,
            'ref_no' => $rec->id,
            'unit_price' => $cardItem->RetailerPrice,
            'item_qty' => 1,
            'total_price' => 1 * $cardItem->RetailerPrice,
        ]);
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Invoice Pending", 'status' => "Invoice Pending", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->status]);

        $cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)
            ->orderBy('created_at', 'desc')
            ->get();
        // response content
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card sent invoice successfully";
        return response()->json($result);
    }

    public function backToDraftPatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->status = config('dn_constants.draft_card_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Back to Draft", 'status' => "Back to Draft", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->status]);
        $cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();
        // response content
        $patient = DN_Patient::find($rec->patient_id);
        $this->broadcastUpdate($patient, 'back to draft', 'card' );
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card back to draft successfully";
        return response()->json($result);
    }

    public function setExpiredPatientCard(Request $request, $id)
    {
        $rec = DN_PatientCard::find($id);
        $rec->status = config('dn_constants.expired_card_status');
        $rec->save();
        // save action log
        // $findid = $rec->id;
        // $userid = Auth()->user()->id;
        // actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient_card", 'action' => "Set Expired", 'status' => "Set Expired", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        DN_Patient::where('id', '=', $rec->patient_id)->update(['card_status' => $rec->status]);
        //$cards = DN_PatientCard::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();
        $patient = DN_Patient::find($rec->patient_id);
        $cards=$patient->getcards();
        // response content
        $this->broadcastUpdate($patient, 'expired', 'card' );
        $result['success'] = true;
        $result['cards'] = $cards;
        $result['status'] = "Patient card set expired successfully";
        return response()->json($result);
    }
}
