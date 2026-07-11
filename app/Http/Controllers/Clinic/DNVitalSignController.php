<?php
namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic\{DN_Appointment,DN_VitalSign};
use Illuminate\Http\Request;
use App\Http\Requests\VitalSignSaveRequest;
use Carbon\Carbon;
use App\Traits\BroadcastsUpdates;

class DNVitalSignController extends Controller
{
    use BroadcastsUpdates;
    public function vitalSigns(Request $request, $apptID)
    {
        $recs = DN_VitalSign::where('appointment_id', '=', $apptID)->orderBy('created_at', 'DESC')->get();
        return datatables()->of($recs)->addIndexColumn()->toJson();
    }

    public function saveVitalSign(VitalSignSaveRequest $request, $apptID)
    {
        try {

            $appt = DN_Appointment::find($apptID);
                if($appt->forConsultancy==1){
                    $pairs = [
                    'appointment_id' => $apptID,
                    'encoded_by' => Auth()->user()->id,
                    'expires_on' => date('Y-m-d', strtotime('+30 days')), // 2 days from today
                    'remark' => $request->remark,
                    'status' => config('dn_constants.draft_vital_sign_status'),
                    'mode' => config('dn_constants.staff_med_quest_mode'),
                ];
            } else{
                    $pairs = [
                    'appointment_id' => $apptID,
                    'blood_pressure' => $request->blood_pressure,
                    'pulse' => $request->pulse,
                    'blood_sugar_level' => $request->blood_sugar_level,
                    'random_blood_sugar' => $request->random_blood_sugar,
                    'weight' => $request->weight,
                    'temperature' => $request->temperature,
                    'encoded_by' => Auth()->user()->id,
                    'expires_on' => date('Y-m-d', strtotime('+30 days')), // 2 days from today
                    'remark' => $request->remark,
                    'status' => config('dn_constants.draft_vital_sign_status'),
                    'mode' => config('dn_constants.staff_med_quest_mode'),
                ];
            }

            // generate record ID
            if (empty($request->vitalSignID)) {

                $next = 1;
                if($appt->forConsultancy==1){
                        $count = DN_VitalSign::whereNull('remark')->count();
                        if ($count > 0) {
                            $next = $count + 1;
                        }
                        $nextNum = DN_VitalSign::formatID($next);
                        $recordID = config('dn_constants.dn_consult_sign_id_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
                        $pairs['vital_sign_id'] = $recordID;
                } else{
                        $count = DN_VitalSign::all()->count();
                        if ($count > 0) {
                            $next = $count + 1;
                        }
                        $nextNum = DN_VitalSign::formatID($next);
                        $recordID = config('dn_constants.dn_vital_sign_id_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
                        $pairs['vital_sign_id'] = $recordID;
                }
            }
            // dd($pairs);
            $record = DN_VitalSign::updateOrCreate(['id' => $request->vitalSignID], $pairs);
            if ($request->vitalSignID) {
                // update action log
                $action='Edited';
                } else {
                // save action log
                $action='Created';
            }
            $this->logAction($record->id, "vital_sign", $action, $action, '');
            // broadcast update
            $record=$record->load('appointment');
            $this->broadcastUpdate($record, $action, 'vital_sign');
            // response content
            $result['success'] = true;
            $result['data'] = $record;
            $result['status'] = "Vital Sign saved successfully";
            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }



    public function getVitalSign(Request $request, $id)
{
    // Use findOrFail to catch missing records cleanly
    $record = DN_VitalSign::findOrFail($id);

    return response()->json([
        'success'         => true, // Returning boolean or true HTTP code is standard
        'vital_sign'      => $record,
        'encoder'         => $record->encoder,
        'actions'         => $record->actions,
        'appointment' => $record->appointment,
        // Appended relationships or attributes based on your new fields
        'triage_type'     => $record->triage_type ?? 'N/A',
        'reference'       => $record->reference ?? 'N/A',
        'appointment_no'  => $record->appointment_no ?? 'N/A',
        'collection_mode' => $record->collection_mode ?? 'N/A',
        'collection_date' => $record->created_at ? $record->created_at->format('Y-m-d H:i') : 'N/A',
        'expired_on'      => $record->expires_on ? $record->expires_on->format('Y-m-d H:i') : 'N/A',
    ]);
}

    public function voidVitalSign(Request $request, $id)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_vital_sign_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $this->logAction($rec->id, "vital_sign", "Void", "Void", $request->reason);
        //process broadcast
        $this->broadcastUpdate($rec, "void", 'vital_sign');
        // response content
        $result['success'] = true;
        $result['status'] = "Vital Sign void successfully";
        return response()->json($result);
    }

    public function undoVoidVitalSign(Request $request, $id)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $this->logAction($rec->id, "vital_sign", "Undo Void", "Undo", '');
        $this->broadcastUpdate($rec, "undo void", 'vital_sign');
        // response content
        $result['success'] = true;
        $result['status'] = "VitalSign Undo void successfully";

        return response()->json($result);
    }

    public function verifyVitalSign(Request $request, $id)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->status = config('dn_constants.verified_vital_sign_status');
        $rec->save();
        // save action log
        $this->logAction($rec->id, "vital_sign", "Verified", "Verify", '');
        //process broadcast
        $this->broadcastUpdate($rec, "verified", 'vital_sign');
        // response content
        $result['success'] = true;
        $result['status'] = "Vital Sign Verified successfully";

        return response()->json($result);
    }

    public function backToDraftVitalSign(Request $request, $id,$reason)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->status = config('dn_constants.draft_vital_sign_status');
        $rec->save();
        // save action log
        $this->logAction($rec->id, "vital_sign", "Back to draft", "Back", $reason);
        //process broadcast
        $this->broadcastUpdate($rec, "back to draft", 'vital_sign');
        // response content
        $result['success'] = true;
        $result['data'] = $rec;
        $result['status'] = "Vital Sign back to draft successfully";
        return response()->json($result);
    }
    public function backToVerifiedVitalSign(Request $request, $id,$reason)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->status = config('dn_constants.verified_vital_sign_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        $this->logAction($rec->id, "vital_sign", "Back to verified", "Back", $reason);
        // response content
        $result['success'] = true;
        $result['data'] = $rec;
        $result['status'] = "Vital Sign back to verified successfully";
        return response()->json($result);
    }

    public function submitVitalSignnnnn(Request $request, $id)
    {
        $rec = DN_VitalSign::with('appointment')->find($id);
        $rec->status = config('dn_constants.submitted_vital_sign_status');
        $rec->save();
        $userid = Auth()->user()->id;
        $this->logAction($rec->id, "vital_sign", "Submitted", "Submit", '');
        //process broadcast
        $this->broadcastUpdate($rec, "submit", 'vital_sign');
        // response content
        $result['success'] = true;
        $result['status'] = "Vital Sign Submitted successfully";

        return response()->json($result);
    }

public function submitVitalSign(Request $request, $id)
{
    $rec = DN_VitalSign::with('appointment')->find($id);
    if (!$rec) {
        return response()->json([
            'success' => false,
            'status' => 'Vital Sign record not found'
        ]); // Default 200 OK
    }
    $requiredFields = [
        'blood_pressure',
        'pulse',
        'blood_sugar_level',
        'random_blood_sugar',
        'weight',
        'temperature'
    ];
    $hasData = false;
    foreach ($requiredFields as $field) {
        if (!is_null($rec->$field) && trim($rec->$field) !== '') {
            $hasData = true;
            break;
        }
    }
    if (!$hasData) {
        // Returning success: false but with a 200 status
        // so it enters the .success() block in JS
        return response()->json([
            'success' => false,
            'status' => "Cannot submit empty record. At least one vital sign (BP, Pulse, Sugar, Weight, or Temp) must be recorded."
        ]);
    }

    // Process Submission
    $rec->status = config('dn_constants.submitted_vital_sign_status');
    $rec->save();

    // Logging & Broadcasting
    $this->logAction($rec->id, "vital_sign", "Submitted", "Submit", "Completed", '');
    $this->broadcastUpdate($rec, "submit", 'vital_sign');

    return response()->json([
        'success' => true,
        'status' => "Vital Sign Submitted successfully"
    ]);
}

        public function logAction($pageid, $pagename, $action, $status, $reason = null)
{
    $user = Auth()->user();
    $userId = $user ? $user->id : 1; // Simple check
    \App\Models\actions::create([
        'user_id' => $userId,
        'pageid' => $pageid,
        'pagename' => $pagename,
        'action' => $action,
        'status' => $status,
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => $reason
    ]);

}

}
