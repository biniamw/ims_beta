<?php

namespace App\Http\Controllers;
use App\Models\{LabRequest,DN_Appointment,actions};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\FileService;
use App\Traits\BroadcastsUpdates;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Gemini;
use Gemini\Data\Blob;
use Gemini\Enums\MimeType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class LabRequestController extends Controller
{
    //
    use BroadcastsUpdates;
    public function storeOrUpdate(Request $request, $id = null)
{
    $isUpdate = !empty($id);
    $status = $isUpdate ? 'Edited' : 'Created';

    if ($isUpdate) {
        $labRequest = LabRequest::with('appointment')->find($id);
        if (!$labRequest) {
            return response()->json(['message' => 'Lab Request not found'], 404);
        }

    } else {
        $labRequest = new LabRequest();

        // --- Auto-generate Lab Number (Only on Creation) ---
        $count = LabRequest::where('dn_appointment_id', $request->dn_appointment_id)->count();
        $nextNum = LabRequest::formatID($count + 1);

        $labRequest->labno = config('dn_constants.laboratory_prefix')
            . $nextNum
            . '/'
            . config('dn_constants.curr_fiscal_year_code');
    }

    $decode = function($val) {
            return $val ? base64_decode($val) : null;
        };

    // --- Fill Data ---
    $labRequest->dn_appointment_id = $request->input('dn_appointment_id');
    $labRequest->laboratory_type = $request->input('laboratory_type');

    $labRequest->laboratory_id = $request->input('laboratory_id');
    $labRequest->doctor_id = $request->input('doctor_id');
    $labRequest->room_number = $request->input('room_number');
    $labRequest->priority = $request->input('priority');
    $labRequest->result_date = $request->input('result_date');

    // Using ?? [] ensures json_encode doesn't return "null" if nothing is checked
    $labRequest->fixed_rosthodontics = json_encode($request->input('fixed_rosthodontics') ?? []);
    $labRequest->fixed_rosthodontics_chart = $request->input('fixed_rosthodontics_chart');

    $labRequest->removable_prostodontics = json_encode($request->input('removable_prostodontics') ?? []);
    $labRequest->removable_prostodontics_chart = $request->input('removable_prostodontics_chart');

    $labRequest->implant_supported_prosthodontics = json_encode($request->input('implant_supported_prosthodontics') ?? []);
    $labRequest->implant_supported_prosthodontics_chart = $request->input('implant_supported_prosthodontics_chart');

    $labRequest->fixed_memo = $decode($request->input('fixed_memo'));
    $labRequest->removal_memo = $decode($request->input('removal_memo'));
    $labRequest->implant_memo = $decode($request->input('implant_memo'));

    if($isUpdate){
        if($labRequest->status==config('dn_constants.in_chair_laboratory_status') || $labRequest->status==config('dn_constants.submitted_laboratory_status') || $labRequest->status==config('dn_constants.on_appointed_laboratory_status') ) {
            $labRequest->submission_memo = $decode($request->input('submission_memo'));
            $labRequest->submission_chart = $request->input('submission_chart');
            $labRequest->status= config('dn_constants.submitted_laboratory_status');
            $appointment = $labRequest->appointment;
            if ($appointment) {
            $appointment->update([ 'status' => config('dn_constants.waiting_appointment_status')]);
            $this->logAction($appointment->id, "appointment", "Completed laboratory", "submit", '');
        }
            $existingImages = ($isUpdate && $labRequest->images) ? explode(',', $labRequest->images) : [];
        $newFilePaths = [];
            if ($request->hasFile('laboratory_file_upload')) {
                $uploadDir = public_path('laboratory_uploads');
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);
                foreach ($request->file('laboratory_file_upload') as $file) {
                    if ($file->isValid()) {
                        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                        $file->move($uploadDir, $fileName);
                        $newFilePaths[] = 'laboratory_uploads/' . $fileName;
                    }
                }
                $labRequest->images = implode(',', array_merge($existingImages, $newFilePaths)) ?: null;
            }
        }
    }
    // $labRequest->additional_notes = $request->input('additional_notes');
    // --- Save and Log ---
    if ($labRequest->save()) {
        $this->logAction(
            $labRequest->id,
            'LabRequest',
            $isUpdate ? 'Edited Laboratory' : 'Created Laboratory',
            $status
        );
        return response()->json([
            'success' => true,
            'message' => "Lab Request saved successfully as {$labRequest->labno}",
            'data' => ['request' => $labRequest]
        ], 200);
    }

    return response()->json(['success' => false, 'message' => 'Failed to save record'], 500);
}


public function getByAppointment($appointmentId)
{
    $options = [
        'fixed' => config('dn_options.fixed_prostodentics'),
        'removable' => config('dn_options.removable_prostodentics'),
        'implant' => config('dn_options.implant_supported_prostodentics'),
        'lab_types' => config('dn_options.laboratory_type'), // Added this
    ];
    $requests = LabRequest::where('dn_appointment_id', $appointmentId)
        ->with('appointment:id,appointment_no')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($item) use ($options) {
            // 1. Map appointment_no
            $item->appointment_no = $item->appointment->appointment_no ?? '---';

            // 2. Map laboratory_type (Internal/External)
            // Uses the key from DB to get the string from config
            $item->laboratory_type_text = $options['lab_types'][$item->laboratory_type] ?? $item->laboratory_type ?? '---';

            // 3. Define the mapping pairs for Prosthodontics
            $categories = [
                'fixed_rosthodontics' => ['text' => 'fixed_rosthodontics_text', 'config' => $options['fixed']],
                'removable_prostodontics' => ['text' => 'removable_prosthodontics_text', 'config' => $options['removable']],
                'implant_supported_prosthodontics' => ['text' => 'implant_supported_text', 'config' => $options['implant']],
            ];

            foreach ($categories as $column => $meta) {
                $rawValues = json_decode($item->$column, true);
                $configData = $meta['config'];
                $property = $meta['text'];

                if (is_array($rawValues)) {
                    $labels = array_map(function ($key) use ($configData) {
                        return $configData[$key] ?? $key;
                    }, $rawValues);
                    $item->$property = implode(', ', $labels);
                } else {
                    $item->$property = $configData[$item->$column] ?? $item->$column ?? '---';
                }
            }

            return $item;
        });

    return datatables()->of($requests)->addIndexColumn()->toJson();
}

public function getSingleLaboratory($id)
{
    try {
        $options = [
            'fixed' => config('dn_options.fixed_prostodentics'),
            'removable' => config('dn_options.removable_prostodentics'),
            'implant' => config('dn_options.implant_supported_prostodentics'),
            'lab_types' => config('dn_options.laboratory_type'),
        ];
        $labRequest = LabRequest::with(['appointment:id,appointment_no','doctor:id,name','laboratorist:id,name'])->findOrFail($id);
        // 1. Map appointment_no
        $labRequest->appointment_no = $labRequest->appointment->appointment_no ?? '---';
        // 2. Map laboratory_type (Internal/External)
        $labRequest->laboratory_type_text = $options['lab_types'][$labRequest->laboratory_type] ?? $labRequest->laboratory_type ?? '---';
        // 3. Define the mapping pairs
        $categories = [
            'fixed_rosthodontics' => ['text' => 'fixed_rosthodontics_text', 'config' => $options['fixed']],
            'removable_prostodontics' => ['text' => 'removable_prosthodontics_text', 'config' => $options['removable']],
            'implant_supported_prosthodontics' => ['text' => 'implant_supported_text', 'config' => $options['implant']],
        ];
        foreach ($categories as $column => $meta) {
            $rawValues = json_decode($labRequest->$column, true);
            $configData = $meta['config'];
            $property = $meta['text'];
            if (is_array($rawValues)) {
                $labels = array_map(function ($key) use ($configData) {
                    return $configData[$key] ?? $key;
                }, $rawValues);
                $labRequest->$property = implode(', ', $labels);
            } else {
                $labRequest->$property = $configData[$labRequest->$column] ?? $labRequest->$column ?? '---';
            }
        }
        return response()->json(['data' => $labRequest,
                                'actions' => $labRequest->actions(),
                                ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['message' => 'Lab Request not found'], 404);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
    }
}


    public function logAction($pageid, $pagename, $action, $status, $reason = null)
{
    $user = Auth()->user();
    $userId = $user ? $user->id : 1; // Simple check
    actions::create([
        'user_id' => $userId,
        'pageid' => $pageid,
        'pagename' => $pagename,
        'action' => $action,
        'status' => $status,
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => $reason
    ]);
}

public function requestLaboratory($id)
{
    try {
        $labRequest = LabRequest::with('appointment')->findOrFail($id);
        // Update status to 'Requested' (1)
        $appointment = $labRequest->appointment;
        if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.lab_requested_laboratory_status')]);
                        $this->logAction($appointment->id, "appointment", "Laboratory Requested", "Requested", "");
                    }
        $labRequest->status = config('dn_constants.requested_laboratory_status');
        $labRequest->save();

        $this->logAction($labRequest->id, 'LabRequest', 'Laboratory Requested', 'Requested');
        return response()->json(['message' => 'Laboratory request has been marked as Requested.',
        'success' => true,
        'data' => $labRequest],
        200);
    } catch (ModelNotFoundException $e) {
        return response()->json(['message' => 'Lab Request not found'], 404);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
    }

}
public function callLaboratory($id){
    $reason='';
    $laboratory = LabRequest::with('appointment')->find($id);
        if (!$laboratory) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $laboratory->appointment;
        try {
                DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
                    $laboratory->update(['status' => config('dn_constants.on_call_laboratory_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.on_call_for_laboratory_status')]);
                        $this->logAction($appointment->id, "appointment", "On call for laboratory", "OnCall", $reason);
                    }
                    $this->logAction($id, "LabRequest", "On call for laboratory", "OnCall", $reason);
                    //$this->broadcastUpdate($laboratory, 'on call', 'laboratory_request');
                });
                return response()->json([
                    'success' => true,
                    'status' => "Laboratory on call is successfully setted"
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => 'Database error: ' . $e->getMessage()
                ], 500);
            }
    }

    public function inChairLaboratory($id){
    $reason='';
    $laboratory = LabRequest::with('appointment')->find($id);
        if (!$laboratory) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $laboratory->appointment;
        try {
                DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
                    $laboratory->update(['status' => config('dn_constants.in_chair_laboratory_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.in_chair_for_laboratory_status')]);
                        $this->logAction($appointment->id, "appointment", "In chair for laboratory", "inchair", $reason);
                    }
                    $this->logAction($id, "LabRequest", "In chiar for laboratory", "inchair", $reason);
                    //$this->broadcastUpdate($laboratory, 'on call', 'laboratory_request');
                });
                return response()->json([
                    'success' => true,
                    'status' => "Laboratory on call is successfully setted"
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => 'Database error: ' . $e->getMessage()
                ], 500);
            }
    }


public function submitLaboratory($id)
{
    try {
        $labRequest = LabRequest::findOrFail($id);
        // Update status to 'Submitted' (2)
        $labRequest->status = 2;
        $labRequest->save();
        $this->logAction($labRequest->id, 'LabRequest', 'Submitted Laboratory', 'Submit');
        return response()->json(['message' => 'Laboratory request has been marked as Submitted.',
        'success' => true,
        'data' => $labRequest],
        200);
    } catch (ModelNotFoundException $e) {
        return response()->json(['message' => 'Lab Request not found'], 404);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
    }
}

public function BackToRequest(Request $request, $id)
{
        try {
            $labRequest = LabRequest::with('appointment')->find($id);
            // Update status to 'Draft' (0)
            $labRequest->status = config('dn_constants.requested_laboratory_status');
            $labRequest->save();
            $reason = $request->query('reason', null);
            $appointment = $labRequest->appointment;
            if ($appointment)
                {
                    $appointment->update([ 'status' => config('dn_constants.lab_requested_laboratory_status')]);
                    $this->logAction($appointment->id, "appointment", "Back to request laboratory", "Requested", $reason);
                }
            $this->logAction($labRequest->id, 'LabRequest', 'Back to request laboratory', 'Requested', $reason);
            return response()->json(['message' => 'Laboratory request has been moved back to Draft.',
            'success' => true,
            'data' => $labRequest],
            200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Lab Request not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }
    public function BackToDraft(Request $request, $id)
{
    // Use DB Transaction to ensure both status updates succeed or fail together
    \DB::beginTransaction();

    try {
        // Use findOrFail to automatically trigger ModelNotFoundException if ID is invalid
        $labRequest = LabRequest::with('appointment')->findOrFail($id);

        // 1. Update Lab Request status to 'Requested/Draft'
        $labRequest->status = config('dn_constants.draft_laboratory_status');
        $labRequest->save();

        $reason = $request->query('reason', null);
        $appointment = $labRequest->appointment;

        // 2. Update associated Appointment status
        if ($appointment) {
            $appointment->update([
                'status' => config('dn_constants.in_chair_appointment_status')
            ]);

            // Log the action for the Appointment
            $this->logAction($appointment->id, "appointment", "Back to draft laboratory", "Draft", $reason);
        }

        // 3. Log the action for the Lab Request
        $this->logAction($labRequest->id, 'LabRequest', 'Back to draft laboratory', 'Draft', $reason);

        \DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Laboratory request has been moved back to Draft.',
            'data'    => $labRequest
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        \DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Lab Request not found'], 404);
    } catch (\Exception $e) {
        \DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error'   => $e->getMessage()
        ], 500);
    }
}
public function VoidLaboratory(Request $request, $id)
{
    // 1. Capture the reason (useful for auditing medical records)
    $reason = $request->input('reason', 'No reason provided');
    // 2. Fetch the LabRequest model with its appointment relationship
    $labRequest = LabRequest::with('appointment')->find($id);
    if (!$labRequest) {
        return response()->json(['success' => false, 'error' => 'Laboratory request not found'], 404);
    }
    try {
        // 3. Use a transaction to ensure database integrity
        DB::transaction(function () use ($labRequest, $reason) {
            $appointment = $labRequest->appointment;
            // 4. Update the Laboratory Status
            // We store the current status in 'tempstatus' so it can be restored if unvoided
            $labRequest->update([
                'tempstatus' => $labRequest->status,
                'status'     => config('dn_constants.void_laboratory_status')
            ]);
            // 5. Log actions for the Appointment (Audit Trail)
            if ($appointment) {
                $this->logAction(
                    $appointment->id,
                    "appointment",
                    "Void Laboratory Request",
                    "Void",
                    $reason
                );
            }
            // 6. Log actions for the LabRequest itself
            $this->logAction(
                $labRequest->id,
                "LabRequest",
                "Voided Laboratory",
                "Void",
                $reason
            );
            // 7. Push real-time update to the UI
            //$this->broadcastUpdate($labRequest, 'Void', 'lab_request');
        });
        return response()->json([
            'success' => true,
            'message' => "Laboratory request voided successfully"
        ]);
    } catch (\Exception $e) {
        \Log::error("Void LabRequest Error (ID: $id): " . $e->getMessage());
        return response()->json([
            'success' => false,
            'error'   => 'Failed to void request: ' . $e->getMessage()
        ], 500);
    }
}

public function undoVoidLaboratory($id)
{
    // 1. Fetch using the correct model 'LabRequest'
    $labRequest = LabRequest::with('appointment')->find($id);
    if (!$labRequest) {
        return response()->json(['success' => false, 'error' => 'Laboratory Request not found'], 404);
    }

    // 2. Check if there is actually a status to restore to
    if (is_null($labRequest->tempstatus)) {
        return response()->json(['success' => false, 'error' => 'No previous status found to restore'], 422);
    }

    try {
        DB::transaction(function () use ($labRequest, $id) {
            $appointment = $labRequest->appointment;
            $oldStatus = $labRequest->tempstatus;

            // 3. Restore status and CLEAR tempstatus (to prevent re-restoring)
            $labRequest->update([
                'status' => $oldStatus,
                'tempstatus' => 0
            ]);
            // 4. Update Appointment Status based on the restored Lab status
            if ($appointment) {
                $this->logAction($appointment->id, "appointment", "Undo void laboratory", "Undo", "Restored from $oldStatus");
            }
            // 5. Logging and Broadcasting
            $this->logAction($labRequest->id, "LabRequest", "Undo void laboratory", "Undo", "Status restored to $oldStatus");
            $this->broadcastUpdate($labRequest, 'UndoVoid', 'lab_request');
        });

        return response()->json([
            'success' => true,
            'message' => "Laboratory Request restored successfully"
        ]);

    } catch (\Exception $e) {
        \Log::error("Undo Void Lab Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => 'Failed to undo void: ' . $e->getMessage()
        ], 500);
    }
}

public function updateSubmissionDate(Request $request, $id)
{
    $request->validate([
        'delivery_date' => 'required|date',
        'reason'        => 'required|string|max:500',
    ]);
    // Use findOrFail or handle the null case explicitly
    $labRequest = LabRequest::with('appointment')->find($id);
    if (!$labRequest) {
        return response()->json(['success' => false, 'message' => 'Laboratory request not found'], 404);
    }
    try {
        // 1. Prepare the note
        $timestamp = now()->format('Y-m-d H:i');
        $reason = trim($request->reason);
        $newNote = "[$timestamp Submission Note]: " . $reason;
        // 2. Append carefully (Handle null additional_notes)
        $existingNotes = $labRequest->additional_notes ? $labRequest->additional_notes . "\n" : "";
        $labRequest->additional_notes = $existingNotes . $newNote;
        // 3. Update Delivery Date
        $labRequest->result_delivery_date = $request->delivery_date;
        $labRequest->status=config('dn_constants.on_appointed_laboratory_status');
        $labRequest->save();
        // 4. Log the action (Using the clean note variable)
        $logDescription = "Appointed for " . $labRequest->result_delivery_date;
            $appointment = $labRequest->appointment;
        if ($appointment) {
                $appointment->update([ 'status' => config('dn_constants.appointed_laboratory_status')]);
                $this->logAction($appointment->id, "appointment", "Laboratory result is appointed for " . $labRequest->result_delivery_date, "appointed", $reason);
            }
        $this->logAction(
            $labRequest->id,
            "LabRequest",
            $logDescription,
            "appointed",
            $reason // Log only the new note to keep logs concise
        );
        return response()->json([
            'success' => true,
            'message' => 'Delivery date and notes updated successfully!'
        ]);

    } catch (\Exception $e) {
        \Log::error("Update Submission Date Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while saving the data.'
        ], 500);
    }
}

}