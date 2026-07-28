<?php
namespace App\Http\Controllers\Clinic;
use App\Http\Controllers\Controller;
use App\Models\Clinic\{RadiographyRequest,DN_Appointment,DN_QueueSequence,DN_Queue,DN_QueueSequenceHistory};
use App\Models\{actions};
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

class RadiographyRequestController extends Controller
{
    use BroadcastsUpdates;
    public function store(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'dn_appointment_id' => 'required|exists:dn_appointments,id',
            //'radiologist_id' => 'nullable|exists:doctors,id', // Assuming 'doctors' table
            'room_number' => 'nullable|string|max:50',
            'examination_type' => 'nullable|string|max:100',
            'request_notes' => 'nullable|string',
            'dental_chart_data' => 'nullable|string',
            'priority' => 'required',
            'examination_date' => 'required|date',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }
        try {
            DB::beginTransaction();
            $data = $request->only([
                'dn_appointment_id',
                'radiologist_id',
                'room_number',
                'examination_type',
                'request_notes',
                'dental_chart_data',
                'priority',
                'examination_date',
            ]);
            if (empty($request->radiographyid)) {
            $count = RadiographyRequest::where('dn_appointment_id',$request->dn_appointment_id)->count();
                $next = $count + 1;
                $nextNum = RadiographyRequest::formatID($next);
                $recordID = config('dn_constants.radiography_prefix')
                    . $nextNum
                    . '/'
                    . config('dn_constants.curr_fiscal_year_code');
            $data['doc_no'] = $recordID;
        }
            // NOTE: Since this is an "Add" request via modal, we assume it's always a new record.
            // If you need to support editing/updating existing requests, you'll need to modify
            // the client-side logic to pass an ID, and add an update method here.
            $radiographyRequest = RadiographyRequest::create($data);
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Radiography added successfully.',
                'data' => [
                    'request' => $radiographyRequest,
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Radiography request creation failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add radiography request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
public function storeOrUpdate(Request $request)
{
    $radiographyid = $request->input('radiographyid');
    $isUpdate = !empty($radiographyid);
    $radiographyRequest = null;
    $currentStatus = null;

    // Define status constants for cleaner code
    $draftStatus = config('dn_constants.draft_radiography_status');
    $requestedStatus = config('dn_constants.requested_radiography_status');
    $submittedStatus = config('dn_constants.submitted_radiography_status');
    $findindStatus = config('dn_constants.finding_added_radiography_status');
    $inchairStatus = config('dn_constants.in_chair_radiography_status');
    $oncallStatus = config('dn_constants.on_call_radiography_status');
    $findingoncallStatus = config('dn_constants.on_call_finding_radiography_status');
    $findinginchairStatus = config('dn_constants.in_chair_finding_radiography_status');

    if ($isUpdate) {
        $radiographyRequest = RadiographyRequest::with('appointment')->find($radiographyid);
        if (!$radiographyRequest) {
            return response()->json(['success' => false, 'message' => 'Radiography request not found.'], 404);
        }
        $currentStatus = $radiographyRequest->status;
    }

    // 1. Base Validation Rules
    $rules = [
        'dn_appointment_id' => 'required|exists:dn_appointments,id',
        'doctor_id'         => 'nullable|exists:employes,id',
        'radiologist_id'    => 'required|exists:employes,id',
        'priority'          => 'required',
        'assign_radiologist_examination_type' => 'required',
        'examination_date'  => 'required|date',
        'radiography_file_upload'   => 'nullable|array',
        'radiography_file_upload.*' => 'file|mimes:jpg,jpeg,png,pdf|max:10240',
    ];

    // 2. Conditional Rules based on Status
    if ($isUpdate) {
        if ($currentStatus == $oncallStatus || $currentStatus == $inchairStatus) {
            $rules['x_ray_memo'] = 'nullable|string|min:5';
        } elseif (in_array($currentStatus, [$findindStatus, $submittedStatus, $findingoncallStatus, $findinginchairStatus], true)) {
            $rules['radiography_finding'] = 'required|string|min:5';
        }
    }

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors'  => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $data = $request->only([
            'dn_appointment_id', 'doctor_id', 'radiologist_id', 'room_number',
            'dental_chart_data', 'priority', 'examination_date',
        ]);

        $decode = function($val) {
            return $val ? base64_decode($val) : null;
        };

        $data['request_notes'] = $decode($request->input('request_notes'));

        // FILE HANDLING
        $existingImages = ($isUpdate && $radiographyRequest->x_ray_images)
            ? explode(',', $radiographyRequest->x_ray_images) : [];

        if ($request->has('removed_xrays')) {
            $removedXrays = (array) $request->input('removed_xrays');
            $existingImages = array_filter($existingImages, fn($path) => !in_array(trim($path), $removedXrays));
            foreach ($removedXrays as $path) {
                $fullPath = public_path($path);
                if (file_exists($fullPath) && is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        $newFilePaths = [];
        if ($request->hasFile('radiography_file_upload')) {
            $uploadDir = public_path('radiography_uploads');
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            foreach ($request->file('radiography_file_upload') as $file) {
                if ($file->isValid()) {
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadDir, $fileName);
                    $newFilePaths[] = 'radiography_uploads/' . $fileName;
                }
            }
        }

        $data['x_ray_images'] = implode(',', array_merge($existingImages, $newFilePaths)) ?: null;
        $data['examination_type'] = $request->has('assign_radiologist_examination_type')
            ? json_encode($request->input('assign_radiologist_examination_type')) : null;

        // 3. Status-Specific Data Logic
        if ($isUpdate) {
            $appointment = $radiographyRequest->appointment;
            $inactiveStatuses = [config('dn_constants.expired_appointment_status'),config('dn_constants.incompleted_appointment_status')];
            if($currentStatus == $draftStatus){
                $imcompletestatus= $request->input('imcompletestatus');
                switch ($imcompletestatus) {
                    case 'submit_incomlpete':
                        $data['status'] = $submittedStatus;
                        $data['x_ray_memo'] = $decode($request->input('x_ray_memo'));
                        $data['radiography_chart'] = $request->input('radiography_chart');
                        $action = 'Radiography Submitted';
                        $message = 'Radiography request submitted successfully incomplete data.';
                        break;

                    default:
                        $data['status'] = $draftStatus;
                        $action = 'Edited';
                        $message = 'Radiography updated successfully incompleted data.';
                        break;
                }

            }
            else if($currentStatus == $submittedStatus){
                $imcompletestatus= $request->input('imcompletestatus');
                switch ($imcompletestatus) {
                    case 'edit_submit_incomlpete':
                            $data['status'] = $submittedStatus;
                            $data['x_ray_memo'] = $decode($request->input('x_ray_memo'));
                            $data['radiography_chart'] = $request->input('radiography_chart');
                            $action = 'Radiography Submitted';
                            $message = 'Radiography request submitted successfully incomplete data.';
                        break;

                    default:
                            $data['status'] = $findindStatus;
                            $data['finding_chart'] = $request->input('finding_chart');
                            $data['suggestion'] = $decode($request->input('aifindings'));
                            $data['radiography_finding'] = $decode($request->input('radiography_finding'));
                            if ($appointment) {
                                $this->logAction($appointment->id, "appointment", "Radiography finding added", "Finding", '');
                            }
                            $action = 'Finding Added';
                            $message = 'Radiography findings updated successfully.';
                        break;
                }
            }
            else if ($currentStatus == $inchairStatus) {
                $data['status'] = $submittedStatus;
                $data['x_ray_memo'] = $decode($request->input('x_ray_memo'));
                $data['radiography_chart'] = $request->input('radiography_chart');
                if ($appointment) {
                    // CRITICAL FIX: Only modify sequences and queue structures if the appointment is active!
                    if (!in_array($appointment->status, $inactiveStatuses, true)) {
                        $today = now()->toDateString();
                        $treatmentQueue = config('dn_constants.queue_for_treatment');
                        $waitingStatus = config('dn_constants.waiting_appointment_status');
                        $checkedInStatus = config('dn_constants.checked_in_queue_status');

                        // 1. Update the Treatment queue sequence status back to waiting
                        DN_QueueSequence::where('date', $today)
                            ->where('doctor_id', $appointment->assigned_doctor)
                            ->where('patient_id', $appointment->patient_id)
                            ->where('queue_for', $treatmentQueue)
                            ->update([
                                'status' => config('dn_constants.queue_waiting_for_treatment_queue_status'),
                            ]);

                        // 2. Update the Radiography queue sequence status to submitted
                        DN_QueueSequence::where('date', $today)
                            ->where('doctor_id', $radiographyRequest->radiologist_id)
                            ->where('patient_id', $appointment->patient_id)
                            ->where('queue_for', config('dn_constants.queue_for_radiography'))
                            ->update(['status' => config('dn_constants.submitted_rad_queue_status')]);

                        // 3. Fetch the original sequence number to retain queue placement
                        $prevSequence = DN_QueueSequence::where('date', $today)
                            ->where('doctor_id', $appointment->assigned_doctor)
                            ->where('patient_id', $appointment->patient_id)
                            ->where('queue_for', $treatmentQueue)
                            ->first();

                        $originalNumber = $prevSequence ? $prevSequence->last_number : 0;
                        $formattedQueueNo = $appointment->is_priority ? 'P' . $originalNumber : $originalNumber;

                        // 4. Update overall Appointment status
                        $appointment->update(['status' => $waitingStatus]);

                        // 5. Revert and push the patient back to the Doctor's Queue
                        DN_Queue::where('appointment_id', $appointment->id)
                            ->whereDate('created_at', $today)
                            ->update([
                                'queue_for'       => $treatmentQueue,
                                'assigned_doctor' => $appointment->assigned_doctor,
                                'doctor_room_no'  => $appointment->doctor_room_no,
                                'queue_no'        => $formattedQueueNo,
                                'status'          => $checkedInStatus,
                            ]);

                        $this->logAction($appointment->id, "appointment", "Radiography submitted", "Submit", '');
                    }
                }
                $action = 'Radiography Submitted';
                $message = 'Radiography request submitted successfully.';

            } else if ($currentStatus == $findinginchairStatus || $currentStatus == $findindStatus) {
                $data['status'] = $findindStatus;
                $data['finding_chart'] = $request->input('finding_chart');
                $data['suggestion'] = $decode($request->input('aifindings'));
                $data['radiography_finding'] = $decode($request->input('radiography_finding'));

                if ($appointment) {
                    $this->logAction($appointment->id, "appointment", "Radiography finding added", "Finding", '');
                }
                $action = 'Finding updated';
                $message = 'Radiography findings updated successfully.';
            } else {
                $action = 'Edited';
                $message = 'Radiography updated successfully.';
            }
            $radiographyRequest->update($data);
        } else {
            // CREATE LOGIC
            $count = RadiographyRequest::count();
            $data['doc_no'] = config('dn_constants.radiography_prefix') . RadiographyRequest::formatID($count + 1) . '/' . config('dn_constants.curr_fiscal_year_code');
            $data['status'] = config('dn_constants.draft_radiography_status');
            $radiographyRequest = RadiographyRequest::create($data);
            $action = 'Created';
            $message = 'Radiography request added successfully.';
        }

        $categoryConfig = [
            'examination' => ['items' => 'assign_radiologist_examination_type', 'memo' => 'request_notes', 'chart' => 'dental_chart_data'],
            'removable'   => ['items' => 'removable_prostodontics', 'memo' => 'removal_memo', 'chart' => 'removable_prostodontics_chart'],
            'implant'     => ['items' => 'implant_supported_prosthodontics', 'memo' => 'implant_memo', 'chart' => 'implant_supported_prosthodontics_chart'],
        ];

        if ($isUpdate) {
            $radiographyRequest->details()->delete();
        }

        foreach ($categoryConfig as $type => $fields) {
            if ($request->filled($fields['memo']) || $request->has($fields['items'])) {
                $radiographyRequest->details()->create([
                    'category_key'          => $type,
                    'selected_examinations' => $request->input($fields['items']) ?? [],
                    'clinical_memo'         => $request->input($fields['memo']) ? base64_decode($request->input($fields['memo'])) : null,
                    'dental_chart_data'     => $request->input($fields['chart']),
                ]);
            }
        }

        $this->logAction($radiographyRequest->id, 'radiography_request', $action, $action, '');
        $this->broadcastUpdate($radiographyRequest, $action, 'radiography_request');

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => ['request' => $radiographyRequest->fresh()]
        ], $isUpdate ? 200 : 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
    }
}
    public function getFilesList(Request $request)
    {
        // 1. Get and sanitize the path from the client
        $path = $request->input('path', 'radiography_uploads'); // Default or safe path
        // Use a safe directory prefix to prevent directory traversal attacks
        $safePath = 'radiography_uploads/' . basename($path);
        // 2. Check if the directory exists on the public disk
        if (!Storage::disk('public')->exists($safePath) && $path !== 'radiography_uploads') {
            // Fallback to the root if the specific subpath doesn't exist
            $safePath = 'radiography_uploads';
        }
        // 3. Get all files in the directory (non-recursive)
        $files = Storage::disk('public')->files($safePath);
        $fileList = [];
        foreach ($files as $file) {
            $fileList[] = [
                'name' => basename($file),
                // Optionally get file size and last modified date
                'size' => Storage::disk('public')->size($file),
                'last_modified' => Storage::disk('public')->lastModified($file),
            ];
        }
        return response()->json([
            'success' => true,
            'files' => $fileList,
            // Provide the base URL for the client to construct the final link
            'baseUrl' => asset('storage/' . $safePath),
        ]);
    }

public function getByAppointment($appointmentId)
{
    $appointment = \App\Models\Clinic\DN_Appointment::find($appointmentId);
    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }

    // 1. Determine the scope and get Case Number
    $case = $appointment->cases()->first();
    $caseNo = $case ? $case->case_no : 'N/A'; // Capture the case number

        $targetAppointmentIds = [$appointmentId];
        if ($appointment->havecase) {
            // 2. Fetch linked IDs from the Case table
            $caseAppointmentIds = \App\Models\Clinic\DentalCase::where('dn_patient_id', $appointment->patient_id)
                ->pluck('dn_appointment_id')
                ->toArray();
            // 3. Merge both arrays and remove duplicates
            // array_merge combines them, array_unique removes duplicates, array_values resets indices
            $targetAppointmentIds = array_values(array_unique(array_merge($targetAppointmentIds, $caseAppointmentIds)));
        }

    // 2. Fetch and Map Radiography Requests
    $examOptions = config('dn_options.radio_graphy_examiniation');

    $requests = RadiographyRequest::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->with(['radiologist:id,name', 'doctor:id,name', 'appointment:id,appointment_no'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($item) use ($examOptions, $caseNo) {
            // Map existing data
            $mapped = $this->mapRadiographyData($item, $examOptions);
            // Append the Case Number to the mapped collection
            $mapped['case_no'] = $caseNo;
            return $mapped;
        });

    return datatables()->of($requests)->addIndexColumn()->toJson();
}

/**
 * Helper to map request data and handle JSON decoding of examination types
 */
private function mapRadiographyData($item, $examOptions)
{
    $item->radiologist_name = $item->radiologist->name ?? '---';
    $item->doctor_name = $item->doctor->name ?? '---';
    $item->appointment_no = $item->appointment->appointment_no ?? '---';

    // Handle Examination Type Labels
    $typeKeys = json_decode($item->examination_type, true);

    if (is_array($typeKeys)) {
        $labels = array_map(fn($key) => $examOptions[$key] ?? $key, $typeKeys);
        $item->examination_type_text = implode(', ', $labels);
    } else {
        $item->examination_type_text = $examOptions[$item->examination_type] ?? $item->examination_type ?? '---';
    }

    return $item;
}

public function getradiogrpahy($id)
{
    // 1. Fetch the record with relationships
    $record = RadiographyRequest::with(['details',
        'radiologist:id,name',
        'doctor:id,name',
        'appointment:id,status'
    ])->find($id);
    if (!$record) {
        return response()->json([
            'success' => false,
            'message' => 'Record not found.',
        ], 404);
    }
    // 2. Load Configuration for Mapping
    $examOptions = config('dn_options.radio_graphy_examiniation');
    // 3. Transform Examination Type from JSON to Text
    $typeKeys = json_decode($record->examination_type, true);
    $examinationTypeText = '---';
    if (is_array($typeKeys)) {
        $labels = array_map(function ($key) use ($examOptions) {
            return $examOptions[$key] ?? "Unknown ($key)";
        }, $typeKeys);
        $examinationTypeText = implode(', ', $labels);
    } else {
        // Fallback for single legacy values
        $examinationTypeText = $examOptions[$record->examination_type] ?? $record->examination_type ?? '---';
    }
    // 4. Prepare Data for JSON Response
    $data = $record->toArray();
    $data['radiologist_name'] = $record->radiologist->name ?? '---';
    $data['doctor_name'] = $record->doctor->name ?? 'N/A';
    // Add the readable text version of examination types
    $data['examination_type_text'] = $examinationTypeText;
    // 1. Store details in a variable
    $details = $record->details;
    return response()->json([
        'success' => true,
        'data' => $data,
        'details' => $details,
        'actions' => $record->actions(),
    ]);
}

    public function submitRadiography(Request $request, $id){
        $radiography = RadiographyRequest::with('appointment')->find($id);

        if (!$radiography) {
            return response()->json([
                'success' => false,
                'message' => 'Radiography request not found.'
            ], 404);
        }

        $radiography->status = config('dn_constants.submitted_radiography_status');
        $radiography->save();
        $this->logAction(
            $id,
            'radiography_request',
            'Submitted Radiography',
            'Submit',
            ''
        );
        $this->broadcastUpdate($radiography, 'Submitted', 'radiography_request');
        return response()->json([
            'success' => true,
            'message' => 'Radiography request submitted successfully.',
            'data' => $radiography
        ]);
    }
    public function finishRadiography(Request $request, $id){
    $radiography = RadiographyRequest::with('appointment')->find($id);
        if (!$radiography) {
            return response()->json([
                'success' => false,
                'message' => 'Radiography request not found.'
            ], 404);
        }
        $appointment = $radiography->appointment;
        $inactiveStatuses = [
                    config('dn_constants.expired_appointment_status'),
                    config('dn_constants.incompleted_appointment_status')
                ];

        if ($appointment && !in_array($appointment->status, $inactiveStatuses, true)) {
            $appointment->update(['status' => config('dn_constants.in_chair_appointment_status')]);
            $this->logAction($appointment->id, "appointment", "Radiogrpahy completed", "complete", '');
        }
        $radiography->status = config('dn_constants.completed_radiography_status');
        $radiography->save();
        $this->logAction($id,'radiography_request','Complete Radiography','Complete',
            ''
        );
        $this->broadcastUpdate($radiography, 'Complete', 'radiography_request');
        return response()->json([
            'success' => true,
            'message' => 'Radiography request status updated to Finished.',
            'data' => $radiography
        ]);
    }

    /**
 * Request Radiography and Manage Queueing
 * * @param Request $request
 * @param int $id The RadiographyRequest ID
 * @return \Illuminate\Http\JsonResponse
 */
public function requestRadiography(Request $request, $id)
{
    // 1. Fetch the Radiography Request with Appointment relation
    $radiography = RadiographyRequest::with('appointment')->find($id);

    if (!$radiography) {
        return response()->json([
            'success' => false,
            'message' => 'Radiography request not found.'
        ], 404);
    }

    $appointment = $radiography->appointment;
    $reason = $request->input('reason') ?: $request->query('reason', 'System Request');
    $today = now()->toDateString();
    $queueForRadiography = config('dn_constants.queue_for_radiography');
    $radiologistId = $radiography->radiologist_id;
    $currentUserId = auth()->id();

    try {
        return DB::transaction(function () use ($radiography, $appointment, $reason, $id, $today, $queueForRadiography, $radiologistId, $currentUserId) {

            // 2. CHECK IF QUEUE RECORD ALREADY EXISTS FOR THIS SERVICE TODAY
            $existingQueue = DN_Queue::where('appointment_id', $appointment->id)
                ->where('queue_for', $queueForRadiography)
                ->whereDate('check_in_time', $today)
                ->first();

            if ($existingQueue) {
                // Reuse existing queue number
                $newQueueNo = $existingQueue->queue_no;
            } else {
                // 3. REUSE OR GENERATE QUEUE NUMBER
                $sequence = DN_QueueSequence::where('date', $today)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', $queueForRadiography)
                    ->lockForUpdate()
                    ->first();

                if ($sequence) {
                    $nextNo = $sequence->last_number;
                } else {
                    $currentMax = DN_QueueSequence::where('date', $today)
                        ->where('queue_for', $queueForRadiography)
                        ->max('last_number');

                    $nextNo = ($currentMax ?? 0) + 1;

                    // Create sequence record including priority status
                    $sequence = DN_QueueSequence::create([
                        'date'        => $today,
                        'doctor_id'   => $radiologistId,
                        'patient_id'  => $appointment->patient_id,
                        'queue_for'   => $queueForRadiography,
                        'status'      => config('dn_constants.requested_rad_queue_status'),
                        'is_priority' => (int) $radiography->priority,
                        'last_number' => $nextNo
                    ]);
                }

                // =======================================================================
                // RECORD QUEUE SEQUENCE HISTORY
                // =======================================================================
                DN_QueueSequenceHistory::create([
                    'appointment_id' => $appointment->id,
                    'date'           => $today,
                    'patient_id'     => $appointment->patient_id,
                    'queue_for'      => $queueForRadiography,
                    'doctor_id'      => $radiologistId,
                    'assign_to'      => $radiologistId,
                    'status'         => config('dn_constants.requested_rad_queue_status'),
                    'last_number'    => $nextNo,
                    'is_priority'    => (int) $radiography->priority,
                    'action_by'      => $currentUserId,
                ]);

                // Update operational status for treatment sequence
                DN_QueueSequence::where('date', $today)
                    ->where('doctor_id', $appointment->assigned_doctor)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_treatment'))
                    ->update([
                        'status' => config('dn_constants.requested_rad_queue_status'),
                    ]);

                // 4. APPLY PREFIX (E for Emergency, P for Priority)
                $prefix = '';
                if ($radiography->priority == config('dn_constants.emergency_checking_type')) {
                    $prefix = 'E';
                } elseif ($radiography->priority == config('dn_constants.priority_checking_type')) {
                    $prefix = 'P';
                }
                $newQueueNo = $prefix . $nextNo;

                // 5. CREATE THE DN_QUEUE RECORD
                DN_Queue::create([
                    'appointment_id'  => $appointment->id,
                    'queue_for'       => $queueForRadiography,
                    'assigned_doctor' => $radiologistId,
                    'queue_no'        => $newQueueNo,
                    'status'          => config('dn_constants.checked_in_for_radiogrpahy_status'),
                    'check_in_time'   => now(),
                ]);
            }

            // 6. Update Statuses
            $radiography->update([
                'status' => config('dn_constants.requested_radiography_status')
            ]);

            $inactiveStatuses = [
                config('dn_constants.expired_appointment_status'),
                config('dn_constants.incompleted_appointment_status')
            ];

            if (!in_array($appointment->status, $inactiveStatuses, true)) {
                $appointment->update([
                    'status' => config('dn_constants.waiting_for_radiography_status')
                ]);
            }

            // 7. Action Logging
            $this->logAction($appointment->id, "appointment", "Radiography Requested", "Requested", "Queue #$newQueueNo - $reason");
            $this->logAction($id, 'radiography_request', 'Radiography Request', 'Requested', $reason);

            // 8. Real-time Broadcast
            if (method_exists($this, 'broadcastUpdate')) {
                $this->broadcastUpdate($radiography, 'requested', 'radiography_request');
            }

            return response()->json([
                'success'  => true,
                'message'  => "Radiography request submitted. Patient is #" . $newQueueNo,
                'queue_no' => $newQueueNo,
                'data'     => $radiography
            ]);
        });
    } catch (\Exception $e) {
        \Log::error("Radiography Request Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred: ' . $e->getMessage()
        ], 500);
    }
}

        public function BackToRequest(Request $request, $id)
{
    $reason = $request->query('reason', 'No reason provided');
    $radiography = RadiographyRequest::with('appointment')->find($id);
    if (!$radiography) {
        return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
    }
    $appointment = $radiography->appointment;
    try {
        DB::transaction(function () use ($radiography, $appointment, $reason, $id) {
            $radiography->update([
                'status' => config('dn_constants.requested_radiography_status')
            ]);
            if ($appointment) {
                $appointment->update([
                    'status' => config('dn_constants.waiting_for_radiography_status')
                ]);
                $this->logAction($appointment->id, "appointment", "Back to request radiogrpahy", "Back", $reason);
            }
            $todayDate = now()->toDateString(); // '2026-05-23'
            DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $radiography->radiologist_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_radiography'))
                    ->update([
                        'status' => config('dn_constants.requested_rad_queue_status'),
                    ]);

            $this->logAction($id, "radiography_request", "Back to request", "Back", $reason);
            $this->broadcastUpdate($radiography, 'back to request', 'radiography_request');
        });
        return response()->json([
            'success' => true,
            'status' => "RadiographyRequest is back to draft successfully"
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ], 500);
    }
}

    public function backtofinding(Request $request, $id)
    {
        $reason = $request->query('reason'); // Get reason from query string
        $radiography = RadiographyRequest::with('appointment')->find($id);
        if (!$radiography) {
            return response()->json(['success' => false, 'error' => 'Radiography Request not found'], 404);
        }
        $radiography->status=config('dn_constants.finding_added_radiography_status');
        $radiography->save();
        $this->logAction($id, "radiography_request", "Back To Finding", "Back", $reason);
        $this->broadcastUpdate($radiography, 'back to finding', 'radiography_request');
        $result['success'] = true;
        $result['status'] = "RadiographyRequest is back to request successfully";
        return response()->json($result);
    }
    public function backtosubmt(Request $request, $id)
    {
        $reason = $request->query('reason'); // Get reason from query string
        $radiography = RadiographyRequest::with('appointment')->find($id);
        if (!$radiography) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
        $appointment = $radiography->appointment;

        if ($appointment) {
            $inactiveStatuses = [
                config('dn_constants.expired_appointment_status'),
                config('dn_constants.incompleted_appointment_status')
            ];
            if (!in_array($appointment->status, array_filter($inactiveStatuses), true)) {
                    $appointment->update([
                    'status' => config('dn_constants.submited_radiography_status')
                ]);
                }

            $this->logAction($appointment->id, "appointment", "Back To Submit Radiography", "Back", $reason);
        }
        $radiography->status=config('dn_constants.submitted_radiography_status');
        $radiography->save();
        $this->logAction($id, "radiography_request", "Back To Submit", "Back", $reason);
        $this->broadcastUpdate($radiography, 'back to submit', 'radiography_request');
        $result['success'] = true;
        $result['status'] = "RadiographyRequest is back to request successfully";
        return response()->json($result);
    }
    public function BackToDraft(Request $request, $id)
{
    $reason = $request->query('reason', 'No reason provided');
    $radiography = RadiographyRequest::with('appointment')->find($id);
    if (!$radiography) {
        return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
    }
    $appointment = $radiography->appointment;
    try {
        DB::transaction(function () use ($radiography, $appointment, $reason, $id) {
            $radiography->update([
                'status' => config('dn_constants.draft_radiography_status')
            ]);

        $inactiveStatuses = [
            config('dn_constants.expired_appointment_status'),
            config('dn_constants.incompleted_appointment_status')
        ];

        if ($appointment && !in_array($appointment->status, $inactiveStatuses, true)) {
            $appointment->update([
                'status' => config('dn_constants.in_chair_appointment_status')
            ]);

            $this->logAction($appointment->id, "appointment", "Back To Draft Radiography", "Back", $reason);
        }
            $this->logAction($id, "radiography_request", "Back To Draft Radiography", "Back", $reason);
            $this->broadcastUpdate($radiography, 'back to draft', 'radiography_request');
        });
        return response()->json([
            'success' => true,
            'status' => "RadiographyRequest is back to draft successfully"
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ], 500);
    }
}

public function callRadiography($id){
    $reason='';
    $radiography = RadiographyRequest::with('appointment')->find($id);
        if (!$radiography) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $radiography->appointment;
        try {
                DB::transaction(function () use ($radiography, $appointment, $reason, $id) {
                    // if($radiography->status==config('dn_constants.requested_radiography_status')){
                    //     $radiography->update(['status' => config('dn_constants.on_call_radiography_status')]);
                    // } else{
                    //     $radiography->update(['status' => config('dn_constants.on_call_finding_radiography_status')]);
                    // }
                    $radiography->update(['status' => config('dn_constants.on_call_radiography_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.on_call_for_radiography_status')]);
                        $this->logAction($appointment->id, "appointment", "On call for radiography", "OnCall", $reason);
                    }
                    $this->logAction($id, "radiography_request", "On call for radiography", "OnCall", $reason);
                    $this->broadcastUpdate($radiography, 'on call', 'radiography_request');
                });
                return response()->json([
                    'success' => true,
                    'status' => "RadiographyRequest on call is successfully setted"
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => 'Database error: ' . $e->getMessage()
                ], 500);
            }
    }

    public function absentOncallRadiography($id){
        $reason='';
        $radiography = RadiographyRequest::with('appointment')->find($id);
            if (!$radiography) {
                return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
            }
                $appointment = $radiography->appointment;
            try {
                    DB::transaction(function () use ($radiography, $appointment, $reason, $id) {
                        $radiography->update(['status' => config('dn_constants.absent_on_call_radiography_status')]);
                        if ($appointment) {
                            $appointment->update([ 'status' => config('dn_constants.absent_on_call_for_radiography_appointment_status')]);
                            $this->logAction($appointment->id, "appointment", "Absent On call for radiography", "Absent", $reason);
                        }
                        $this->logAction($id, "radiography_request", "Absent On call for radiography", "Absent", $reason);
                        $this->broadcastUpdate($radiography, 'on call', 'radiography_request');
                    });
                    return response()->json([
                        'success' => true,
                        'status' => "RadiographyRequest absent on call is successfully setted"
                    ]);
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Database error: ' . $e->getMessage()
                    ], 500);
                }
    }
    public function inChairRadiography($id){
    $reason='';
    $radiography = RadiographyRequest::with('appointment')->find($id);
        if (!$radiography) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $radiography->appointment;
        try {
                DB::transaction(function () use ($radiography, $appointment, $reason, $id) {
                    if($radiography->status==config('dn_constants.on_call_radiography_status')){
                        $radiography->update(['status' => config('dn_constants.in_chair_radiography_status')]);
                    }
                    else{
                        $radiography->update(['status' => config('dn_constants.in_chair_finding_radiography_status')]);
                    }
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.in_chair_for_radiography_status')]);
                        $this->logAction($appointment->id, "appointment", "In-chair for radiography", "inchair", $reason);
                    }
                    $this->logAction($id, "radiography_request", "In-chair for radiography", "inchair", $reason);
                    $this->broadcastUpdate($radiography, 'in chair', 'radiography_request');

                    $todayDate = now()->toDateString(); // '2026-05-23'
                    DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $radiography->radiologist_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_radiography'))
                    ->update([
                        'status' => config('dn_constants.queue_inchair_rad_status'),
                    ]);
                });
                return response()->json([
                    'success' => true,
                    'status' => "RadiographyRequest in call is successfully setted"
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => 'Database error: ' . $e->getMessage()
                ], 500);
            }
    }
public function VoidRadio(Request $request, $id) {
    // 1. Better to use input() to handle both GET and POST
    $reason = $request->input('reason', 'No reason provided');
    // 2. Load appointment to ensure it's available inside transaction
    $radiography = RadiographyRequest::with('appointment')->find($id);
    if (!$radiography) {
        return response()->json(['success' => false, 'error' => 'Radiography request not found'], 404);
    }
    try {
        // 3. Pass $radiography AND $reason AND $appointment into the closure
        DB::transaction(function () use ($radiography, $reason) {
            $appointment = $radiography->appointment;
            // Update radiography status and store old status for audit
            $radiography->update([
                'tempstatus' => $radiography->status,
                'status'     => config('dn_constants.void_radiography_status')
            ]);

            $inactiveStatuses = [
                config('dn_constants.expired_appointment_status'),
                config('dn_constants.incompleted_appointment_status')
            ];

            if ($appointment && !in_array($appointment->status, $inactiveStatuses, true)) {
                $appointment->update([
                    'status' => config('dn_constants.in_chair_appointment_status')
                ]);

                $this->logAction($appointment->id, "appointment", "Void radiography", "Void", $reason);
            }

             $todayDate = now()->toDateString(); // '2026-05-23'
                DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $radiography->radiologist_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_radiography'))
                    ->update([
                        'status' => config('dn_constants.queue_on_void_rad_status'),
                    ]);
                $this->logAction($radiography->id, "radiography_request", "Void radiography", "Void", $reason);
                $this->broadcastUpdate($radiography, 'Void', 'radiography_request');
        });
        return response()->json([
            'success' => true,
            'message' => "Radiography request voided successfully"
        ]);
    } catch (\Exception $e) {
        \Log::error("Void Radiography Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'error'   => 'Failed to void request: ' . $e->getMessage()
        ], 500);
    }
}

        public function UndoVoidRadio($id)
        {
            $radiography = RadiographyRequest::with('appointment')->find($id);
            if (!$radiography) {
                return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
            }
            if (is_null($radiography->tempstatus)) {
                return response()->json(['success' => false, 'error' => 'No previous status found to restore'], 422);
            }
            try {
                DB::transaction(function () use ($radiography, $id) {
                    $appointment = $radiography->appointment;
                    $oldStatus = $radiography->tempstatus;
                    $radiography->update(['status' => $oldStatus]);
                    if ($appointment) {
                        switch ($oldStatus) {
                            case config('dn_constants.submitted_radiography_status'):
                                $appointment->update(['status' => config('dn_constants.waiting_appointment_status')]);
                                break;
                            case config('dn_constants.on_call_radiography_status'):
                                $appointment->update(['status' => config('dn_constants.on_call_for_radiography_status')]);
                                break;
                            case config('dn_constants.requested_radiography_status'):
                                $appointment->update(['status' => config('dn_constants.waiting_for_radiography_status')]);
                            break;
                            case config('dn_constants.in_chair_radiography_status'):
                                $appointment->update(['status' => config('dn_constants.in_chair_for_radiography_status')]);
                            break;
                            case config('dn_constants.absent_on_call_radiography_status'):
                                $appointment->update(['status' => config('dn_constants.absent_on_call_for_radiography_appointment_status')]);
                            break;
                            default:
                                $appointment->update(['status' => config('dn_constants.in_chair_appointment_status')]);
                                break;
                        }
                            $this->logAction($appointment->id, "appointment", "Undo void radiography", "Undo", '');
                        }
                    $this->logAction($id, "radiography_request", "Undo void radiography", "Undo", '');
                    $this->broadcastUpdate($radiography, 'UndoVoid', 'radiography_request');
                });
                return response()->json([
                    'success' => true,
                    'status' => "RadiographyRequest restored successfully"
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to undo void: ' . $e->getMessage()
                ], 500);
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

public function analyzeImage(Request $request)
{
    // 1. Get the correct input name from your JS (image_path)
    $relativePath = $request->input('image_path');

    // Safety check: If path is empty or just a slash, stop immediately
    if (empty($relativePath) || $relativePath === '/') {
        return response()->json(['success' => false, 'message' => 'No valid image selected for analysis.']);
    }

    $fullPath = public_path($relativePath);

    // 2. Security Check: Ensure it's a file and it exists
    if (!file_exists($fullPath) || is_dir($fullPath)) {
        return response()->json(['success' => false, 'message' => 'Image file not found or path is a directory.']);
    }

    $apiKey = config('services.gemini.api_key');

    // NOTE: Gemini 2.5 does not exist yet. Use gemini-1.5-flash or gemini-2.0-flash-exp
    $model = 'gemini-2.5-flash';
    $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

    try {
        // 3. Prepare Data
        $imageData = base64_encode(file_get_contents($fullPath));
        $mimeType = File::mimeType($fullPath);
        $prompt = $request->input('prompt', 'Analyze this radiography image for clinical findings.');
        // 4. API Request
        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post($apiUrl, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageData
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'AI Error: ' . ($response->json()['error']['message'] ?? 'Unknown API Error')
            ], $response->status());
        }
        $result = $response->json();
        $aiText = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'No analysis generated.';
        return response()->json([
            'success' => true,
            'analysis' => nl2br(e($aiText)) // e() escapes HTML for safety, nl2br adds line breaks
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Processing Error: ' . $e->getMessage()
        ], 500);
    }
}

}


