<?php
namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLabRequest;
use App\Models\Clinic\{LabRequest,LabCategory,LabInvestigation,
PatientLabOrder,ExternalLabItem,DN_Appointment,DN_QueueSequence,DN_Queue,
DentalCase,DN_QueueSequenceHistory
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Traits\BroadcastsUpdates;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class LabRequestController extends Controller
{
    use BroadcastsUpdates;
/**
 * Store a newly created or update an existing laboratory request.
 *
 * @param  \App\Http\Requests\StoreLabRequest  $request
 * @param  int|null  $id
 * @return \Illuminate\Http\JsonResponse
 */

public function storeOrUpdate(StoreLabRequest $request, $id = null)
{
    $submissionStatuses = [
        config('dn_constants.on_appointed_laboratory_status'),
        config('dn_constants.in_chair_laboratory_status'),
        config('dn_constants.draft_laboratory_status')
    ];
        $draftstatus = config('dn_constants.draft_laboratory_status');
        $submitstatus = config('dn_constants.submitted_laboratory_status');
        $inchairStatus = config('dn_constants.in_chair_laboratory_status');
        $requestStatus = config('dn_constants.requested_laboratory_status');
        $findingaddedStatus = config('dn_constants.finding_added_laboratory_status');
        $appointedStatus = config('dn_constants.on_appointed_laboratory_status');
        DB::beginTransaction();
        try {
            $isUpdate   = !empty($id);
            $statusType = $isUpdate ? 'Edited' : 'Created';

            // 1. Fetch or Instantiate Model
            $labRequest = $isUpdate
                ? LabRequest::with(['appointment', 'details'])->find($id)
                : new LabRequest();

            if (!$labRequest) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Lab Request not found'], 404);
            }

            if (!$isUpdate) {
                $count = DB::table('lab_requests')->sharedLock()->count();

                // Direct integer matching based on config keys (0 => Internal, 1 => External)
                $typeKey = (int) $request->laboratory_type;

                $typeSegment = match ($typeKey) {
                    0       => 'INT',
                    1       => 'EXT',
                    default => '',
                };

                // Formats as: LAB-INT0001/2026 (or LAB-EXT0001/2026)
                $labRequest->labno = config('dn_constants.laboratory_prefix') .
                    ($typeSegment ? '-' . $typeSegment : '') .
                    LabRequest::formatID($count + 1) . '/' .
                    config('dn_constants.curr_fiscal_year_code');
            }
            // 0 is internal, 1 is external
            $isInternal = (int)$request->laboratory_type === 0;
            // 3. Populate Parent Fields
            $labRequest->fill([
                'dn_appointment_id'     => $request->dn_appointment_id,
                'laboratory_type'       => $request->laboratory_type,
                'laboratory_id'         => $request->laboratory_id,
                'doctor_id'             => $request->doctor_id,
                'room_number'           => $request->room_number,
                'priority'              => $request->priority,
                'result_date'           => $request->result_date,
                'cross_match_units'     => $request->input('cross_match_units'),
                'histopathology_notes'  => $request->input('histopathology_notes'),
                'microbiology_notes'    => $request->input('microbiology_notes'),
                'external_other_notes'  => $request->input('other_notes'),
            ]);

            // 4. Handle State-Machine Submission Queue Transitions
            if ($isUpdate) {
                if($labRequest->status == $draftstatus){
                    $imcompletestatus= $request->input('imcompletestatus');
                    switch ($imcompletestatus) {
                        case 'lab_submit_incomlpete':
                        $labRequest->submission_memo  = $request->submission_memo ? base64_decode($request->submission_memo) : null;
                        $labRequest->submission_chart = $request->submission_chart;
                        $labRequest->status           = $submitstatus;
                            break;
                        default:
                            $labRequest->status = $draftstatus;
                            break;
                    }
                }
                else if($labRequest->status == $inchairStatus){
                        $labRequest->submission_memo  = $request->submission_memo ? base64_decode($request->submission_memo) : null;
                        $labRequest->submission_chart = $request->submission_chart;
                        $labRequest->status           = $submitstatus;
                        $appointment = $labRequest->appointment;
                        if($appointment){
                            $inactiveStatuses = [config('dn_constants.expired_appointment_status'), config('dn_constants.incompleted_appointment_status')];
                                    if (!in_array($appointment->status, $inactiveStatuses, true)) {
                                        if ($isInternal) {
                                            $today = now()->toDateString();
                                            $treatmentQueueType = config('dn_constants.queue_for_treatment');

                                            $prevSequence = DN_QueueSequence::where('date', $today)
                                                ->where('doctor_id', $appointment->assigned_doctor)
                                                ->where('patient_id', $appointment->patient_id)
                                                ->where('queue_for', $treatmentQueueType)
                                                ->first();

                                            DN_QueueSequence::where('date', $today)
                                                ->where('doctor_id', $appointment->assigned_doctor)
                                                ->where('patient_id', $appointment->patient_id)
                                                ->where('queue_for', $treatmentQueueType)
                                                ->update(['status' => config('dn_constants.queue_waiting_for_treatment_queue_status')]);

                                            DN_QueueSequence::where('date', $today)
                                                ->where('doctor_id', $labRequest->laboratory_id)
                                                ->where('patient_id', $appointment->patient_id)
                                                ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                                                ->update(['status' => config('dn_constants.submitted_lab_queue_status')]);

                                            $originalNo = $prevSequence ? $prevSequence->last_number : 0;
                                            $formattedQueueNo = $appointment->is_priority ? 'P' . $originalNo : $originalNo;

                                            $appointment->update(['status' => config('dn_constants.waiting_appointment_status')]);

                                            DN_Queue::where('appointment_id', $appointment->id)
                                                ->whereDate('created_at', $today)
                                                ->update([
                                                    'queue_for'       => $treatmentQueueType,
                                                    'assigned_doctor' => $appointment->assigned_doctor,
                                                    'doctor_room_no'  => $appointment->doctor_room_no,
                                                    'queue_no'        => $formattedQueueNo,
                                                    'status'          => config('dn_constants.queue_waiting_for_treatment_queue_status'),
                                                ]);
                                        } else {
                                            $appointment->update([
                                                'status' => config('dn_constants.external_referred_appointment_status', $appointment->status)
                                            ]);
                                        }
                                    }
                            }
                }
                elseif ($labRequest->status === $submitstatus || $labRequest->status === $appointedStatus) {
                        $imcompletestatus = $request->input('imcompletestatus');

                        switch ($imcompletestatus) {
                            case 'edit_submit_incomlpete':
                                $labRequest->submission_memo  = $request->submission_memo ? base64_decode($request->submission_memo) : null;
                                $labRequest->submission_chart = $request->submission_chart;
                                $labRequest->status           = $submitstatus;
                                break;

                            default:
                                // Handle Appointed status explicitly when no specific incomplete action is matched
                                if ($labRequest->status === $appointedStatus) {
                                    $labRequest->submission_memo  = $request->submission_memo ? base64_decode($request->submission_memo) : null;
                                    $labRequest->submission_chart = $request->submission_chart;
                                    $labRequest->status           = $submitstatus;
                                } else {
                                    // Default path for Submitted status (Adding Doctor Note)
                                    $labRequest->doctor_note  = $request->filled('doctor_note') ? base64_decode($request->doctor_note) : null;
                                    $labRequest->doctor_chart = $request->doctor_chart;
                                    $labRequest->status       = config('dn_constants.finding_added_laboratory_status');
                                }
                                break;
                        }
                    }

                else if($labRequest->status === $findingaddedStatus){
                    $labRequest->doctor_note  = $request->filled('doctor_note') ? base64_decode($request->doctor_note) : null;
                    $labRequest->doctor_chart = $request->doctor_chart;
                    $labRequest->status       = config('dn_constants.finding_added_laboratory_status');
                }
            }

            // 5. Handling File Attachments
            if ($request->hasFile('laboratory_file_upload')) {
                $labRequest->images = $this->handleFileUpload($request->file('laboratory_file_upload'), $labRequest->images);
            }

            $labRequest->save();

            // 6. Purge and Refresh Child-detail selections
            if ($isUpdate) {
                $labRequest->details()->delete();
                PatientLabOrder::where('lab_request_id', $labRequest->id)->delete();
            }

        // 7. Specialized Prosthodontics Processing
            $categoryConfig = [
                'fixed'     => ['items' => 'fixed_rosthodontics', 'memo' => 'fixed_memo', 'chart' => 'fixed_rosthodontics_chart'],
                'removable' => ['items' => 'removable_prostodontics', 'memo' => 'removal_memo', 'chart' => 'removable_prostodontics_chart'],
                'implant'   => ['items' => 'implant_prosthodontics', 'memo' => 'implant_memo', 'chart' => 'implant_prosthodontics_chart'],
            ];

            foreach ($categoryConfig as $type => $fields) {
                if ($request->filled($fields['memo']) || $request->has($fields['items'])) {
                    $labRequest->details()->create([
                        'category_type'    => $type,
                        'selected_items'   => $request->input($fields['items']) ?? [],
                        'clinical_memo'    => $request->input($fields['memo']) ? base64_decode($request->input($fields['memo'])) : null,
                        'tooth_selections' => $request->input($fields['chart']),
                    ]);
                }
            }

            // 8. Separated Lab Investigation Syncing
        if ($request->has('lab_items')) {
                $uniqueLabItems = array_unique($request->input('lab_items'));
                $customValues   = $request->input('custom_values', []); // Capture textual meta details (Units, Count, etc.)
                $ordersToInsert = [];

                // Protect integrity using precise Primary ID matches matching client elements
                $investigations = LabInvestigation::whereIn('id', $uniqueLabItems)->get();

                foreach ($investigations as $investigation) {
                    // Read custom value input text string if passed, fallback to slug
                    $metaValue = isset($customValues[$investigation->id]) ? $customValues[$investigation->id] : $investigation->slug;
                    $ordersToInsert[] = [
                        'lab_request_id'   => $labRequest->id,
                        'investigation_id' => $investigation->id,
                        'custom_value'     => $metaValue,
                        // 'created_at'       => now(),
                        // 'updated_at'       => now(),
                    ];
                }

                if (count($ordersToInsert) > 0) {
                    PatientLabOrder::insert($ordersToInsert);
                }
            }

            DB::commit();

            $this->broadcastUpdate($labRequest, $isUpdate ? 'Edited' : 'Created', 'laboratory_request');
            $this->logAction($labRequest->id, 'LabRequest', $isUpdate ? 'Edited Laboratory' : 'Created Laboratory', $statusType);

            return response()->json([
                'success' => true,
                'message' => "Lab Request saved successfully",
                'labno'   => $labRequest->labno
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("LabRequest Exception at File: " . $e->getFile() . " Line: " . $e->getLine() . " -> " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'An unexpected database error occurred.'], 500);
        }
}
private function handleFileUpload($files, $existingImages)
{
    $images = $existingImages ? explode(',', $existingImages) : [];
    $uploadDir = public_path('laboratory_uploads');
    if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);

    foreach ($files as $file) {
        if ($file->isValid()) {
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $images[] = 'laboratory_uploads/' . $fileName;
        }
    }
    return implode(',', $images);
}

public function getByAppointment($appointmentId)
{
    $appointment = DN_Appointment::find($appointmentId);
    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }
    // 1. Determine target IDs and capture Case Number
    $case = $appointment->cases()->first();
    $caseNo = $case ? $case->case_no : 'N/A'; // Fallback to N/A if no case exists

$targetAppointmentIds = [$appointmentId];
        if ($appointment->havecase) {
            // 2. Fetch linked IDs from the Case table
            $caseAppointmentIds = DentalCase::where('dn_patient_id', $appointment->patient_id)
                ->pluck('dn_appointment_id')
                ->toArray();
            // 3. Merge both arrays and remove duplicates
            // array_merge combines them, array_unique removes duplicates, array_values resets indices
            $targetAppointmentIds = array_values(array_unique(array_merge($targetAppointmentIds, $caseAppointmentIds)));
        }
    // 2. Fetch and Map Lab Requests
    $options = [
        'fixed'     => config('dn_options.fixed_prostodentics'),
        'removable' => config('dn_options.removable_prostodentics'),
        'implant'   => config('dn_options.implant_supported_prostodentics'),
        'lab_types' => config('dn_options.laboratory_type'),
    ];
    $requests = LabRequest::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->with('appointment:id,appointment_no')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($item) use ($options, $caseNo) {
            // Map the standard lab data
            $mapped = $this->mapLabRequestData($item, $options);
            // Inject the case number into the mapped array
            $mapped['case_no'] = $caseNo;
            return $mapped;
        });
    return datatables()->of($requests)->addIndexColumn()->toJson();
}

/**
 * Private helper to handle the mapping logic once
 */
private function mapLabRequestData($item, $options)
{
    // 1. Map appointment_no
    $item->appointment_no = $item->appointment->appointment_no ?? '---';

    // 2. Map laboratory_type
    $item->laboratory_type_text = $options['lab_types'][$item->laboratory_type] ?? $item->laboratory_type ?? '---';

    // 3. Category Mapping Logic
    $categories = [
        'fixed_rosthodontics'              => ['text' => 'fixed_rosthodontics_text', 'config' => $options['fixed']],
        'removable_prostodontics'          => ['text' => 'removable_prosthodontics_text', 'config' => $options['removable']],
        'implant_supported_prosthodontics' => ['text' => 'implant_supported_text', 'config' => $options['implant']],
    ];

    foreach ($categories as $column => $meta) {
        $rawValues = json_decode($item->$column, true);
        $configData = $meta['config'];
        $property = $meta['text'];

        if (is_array($rawValues)) {
            $labels = array_map(fn($key) => $configData[$key] ?? $key, $rawValues);
            $item->$property = implode(', ', $labels);
        } else {
            $val = $item->$column;
            $item->$property = $configData[$val] ?? $val ?? '---';
        }
    }

    return $item;
}
public function getInvestigationsSchema(): JsonResponse
{
    $schema = LabCategory::with(['investigations' => function ($query) {
        $query->where('is_active', true)->orderBy('display_order', 'asc');
    }])->orderBy('display_order', 'asc')->get();

    return response()->json($schema);
}
public function getDetails($id)
{
    $labRequest = LabRequest::with([
        'details',
        'appointment:id,appointment_no,status',
        'doctor:id,name',
        'laboratorist:id,name'
    ])->find($id);

    if (!$labRequest) {
        return response()->json(['success' => false, 'message' => 'Lab Request not found'], 404);
    }

    $labRequest->laboratory_type_text = $labRequest->laboratory_type_unwrapped;

    // 1. Grab raw ordered investigation IDs for quick reference if needed
    $labItems = PatientLabOrder::where('lab_request_id', $labRequest->id)
        ->pluck('investigation_id')
        ->toArray();

    // 2. 🌟 Fetch ONLY categories and investigations that exist in this order
    // Replace '\App\Models\Category' with your actual Lab Category model namespace
    $orderedSchema = LabCategory::whereHas('investigations', function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        })
        ->with(['investigations' => function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        }])
        ->get();

    $details = $labRequest->details;
    $labRequest->makeHidden('details');
    $labRequest->unsetRelation('details');

    return response()->json([
        'success'        => true,
        'data'           => $labRequest,
        'details'        => $details,
        'lab_items'      => $labItems,     // [1, 4, 12]
        'ordered_schema' => $orderedSchema, // Pre-filtered nested structural layout data
        'actions'        => $labRequest->actions(),
    ]);
}

public function Labprint($id)
{
    // 1. Efficient Eager Loading to avoid N+1 issues in Blade
    $labRequest = LabRequest::with([
        'details',
        'appointment' => function ($query) {
            $query->select('id', 'appointment_no', 'patient_id', 'status' );
        },
        'appointment.patient' => function ($query) {
            $query->select('id', 'drn_no', 'patient_id', 'first_name', 'middle_name', 'last_name', 'age', 'gender', 'phone_no1', 'phone_no2');
        },
        'appointment.dentalcases',
        'doctor:id,name',
        'laboratorist:id,name',
    ])->findOrFail($id);

    // 2. Extract ordered investigation IDs efficiently
    $labItems = PatientLabOrder::where('lab_request_id', $labRequest->id)
        ->pluck('investigation_id')
        ->toArray();

    // 3. Fetch Category Schema filtered only to ordered investigations
    $orderedSchema = LabCategory::whereHas('investigations', function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        })
        ->with(['investigations' => function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        }])
        ->get();

    $due_date = \Carbon\Carbon::now()->addDays(7)->format('Y-m-d');

    $data = [
        'labRequest'    => $labRequest,
        'orderedSchema' => $orderedSchema,
        'due_date'      => $due_date,
    ];

    // Toggle switch for rapid HTML preview debugging (?html=1)
    if (request()->has('html')) {
        return view('dn_patient.print-laboratory', $data);
    }

    // 4. Memory & Execution Time Guards for High-Resolution PDF Rendering
    ini_set('memory_limit', '256M');
    ini_set('max_execution_time', '120');

    // 5. Initialize mPDF configured to match CSS print margins (10mm left/right, 40mm top, 20mm bottom)
    $mpdf = new \Mpdf\Mpdf([
        'mode'                => 'utf-8',
        'format'              => 'A4',
        'orientation'         => 'P',
        'margin_left'         => 10,
        'margin_right'        => 10,
        'margin_top'          => 40,
        'margin_bottom'       => 20,
        'margin_header'       => 0,
        'margin_footer'       => 0,
        'setAutoTopMargin'    => 'stretch',
        'setAutoBottomMargin' => 'pad',
        'packTableData'       => true, // Memory optimization for dense HTML tables
    ]);

    // Render Blade view
    $html = view('dn_patient.print-laboratory', $data)->render();

    // 6. Set Document Metadata & Watermark Styling
    $mpdf->SetTitle("Lab Request - {$labRequest->labno}");
    $mpdf->SetAuthor("Designed By RAK Computer Technology");
    $mpdf->SetCreator("Laravel Lab Module");

    // Light watermark config to prevent background obscuring text
    $mpdf->SetWatermarkText('Lab Request Verified');
    $mpdf->showWatermarkText = true;
    $mpdf->watermark_font = 'Helvetica';
    $mpdf->watermarkTextAlpha = 0.08;

    $mpdf->WriteHTML($html);

    // Stream inline PDF output directly to browser
    return response($mpdf->Output("Lab_Request_{$labRequest->labno}.pdf", 'I'), 200, [
        'Content-Type'        => 'application/pdf',
        'Content-Disposition' => "inline; filename=\"Lab_Request_{$labRequest->labno}.pdf\"",
    ]);
}

public function hLabprint($id)
{
    $labRequest = LabRequest::with([
        'details',
        'appointment:id,appointment_no,patient_id,status',
        'doctor:id,name',
        'laboratorist:id,name'
    ])->find($id);

    $labItems = PatientLabOrder::where('lab_request_id', $labRequest->id)
        ->pluck('investigation_id')
        ->toArray();

    $orderedSchema = LabCategory::whereHas('investigations', function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        })
        ->with(['investigations' => function ($query) use ($labItems) {
            $query->whereIn('id', $labItems);
        }])
        ->get();

    $due_date = \Carbon\Carbon::now()->addDays(7)->format('Y-m-d');

    $data = [
        'labRequest'    => $labRequest,
        'orderedSchema' => $orderedSchema,
        'due_date'      => $due_date,
    ];

    // 🌟 Directly return the rendered view to your browser window
    return view('dn_patient.print-laboratory', $data);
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

public function requestLaboratory($id)
{
    try {
        $labRequest = LabRequest::with('appointment')->findOrFail($id);
        $appointment = $labRequest->appointment;

        if (!$appointment) {
            return response()->json(['success' => false, 'message' => 'Associated appointment not found.'], 404);
        }

        $today = now()->toDateString();
        $queueForLab = config('dn_constants.queue_for_laboratory');
        $currentUserId = auth()->id();

        return \DB::transaction(function () use ($labRequest, $appointment, $today, $queueForLab, $currentUserId) {
            // Initialize default backup number in case statuses prevent a queue assignment
            $formattedNo = 'N/A';

            $inactiveStatuses = [
                config('dn_constants.expired_appointment_status'),
                config('dn_constants.incompleted_appointment_status')
            ];

            if (!in_array($appointment->status, $inactiveStatuses, true)) {

                // 1. Check for an existing queue record for today
                $existingQueue = DN_Queue::where('appointment_id', $appointment->id)
                    ->where('queue_for', $queueForLab)
                    ->whereDate('check_in_time', $today)
                    ->first();

                if ($existingQueue) {
                    $formattedNo = $existingQueue->queue_no;
                } else {
                    // 2. Generate a fresh queue sequence number
                    $sequence = DN_QueueSequence::where('date', $today)
                        ->where('patient_id', $appointment->patient_id)
                        ->where('queue_for', $queueForLab)
                        ->lockForUpdate()
                        ->first();

                    if ($sequence) {
                        $nextNo = $sequence->last_number;
                    } else {
                        // Prevent race conditions on concurrent queue number requests
                        $currentMax = DN_QueueSequence::where('date', $today)
                            ->where('queue_for', $queueForLab)
                            ->lockForUpdate()
                            ->max('last_number');

                        $nextNo = ($currentMax ?? 0) + 1;

                        $sequence = DN_QueueSequence::create([
                            'date'        => $today,
                            'doctor_id'   => $labRequest->laboratory_id,
                            'patient_id'  => $appointment->patient_id,
                            'queue_for'   => $queueForLab,
                            'status'      => config('dn_constants.requested_lab_queue_status'),
                            'is_priority' => (int)$labRequest->priority,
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
                        'queue_for'      => $queueForLab,
                        'doctor_id'      => $labRequest->laboratory_id,
                        'assign_to'      => $labRequest->laboratory_id,
                        'status'         => config('dn_constants.requested_lab_queue_status'),
                        'last_number'    => $nextNo,
                        'is_priority'    => (int)$labRequest->priority,
                        'action_by'      => $currentUserId,
                    ]);

                    // Update treatment queue status
                    DN_QueueSequence::where('date', $today)
                        ->where('doctor_id', $appointment->assigned_doctor)
                        ->where('patient_id', $appointment->patient_id)
                        ->where('queue_for', config('dn_constants.queue_for_treatment'))
                        ->update([
                            'status' => config('dn_constants.requested_lab_queue_status'),
                        ]);

                    // Apply conditional prefixes based on priority
                    $prefix = match ((int)$labRequest->priority) {
                        (int)config('dn_constants.emergency_checking_type') => 'E',
                        (int)config('dn_constants.priority_checking_type')  => 'P',
                        default                                             => '',
                    };

                    $formattedNo = $prefix . $nextNo;

                    // 3. Store the operational queue record
                    DN_Queue::create([
                        'appointment_id' => $appointment->id,
                        'assigned_doctor' => $labRequest->laboratory_id,
                        'queue_for'      => $queueForLab,
                        'queue_no'       => $formattedNo,
                        'status'         => config('dn_constants.checked_in_for_laboratory_status'),
                        'check_in_time'  => now(),
                    ]);
                }

                // 4. Update the appointment status
                $appointment->update([
                    'status' => config('dn_constants.lab_requested_laboratory_status')
                ]);

                $this->logAction($appointment->id, "appointment", "Laboratory Requested", "Requested", "Queue #" . $formattedNo);
            }

            // 5. Finalize laboratory request status and broadcast tracking changes
            $labRequest->update([
                'status' => config('dn_constants.requested_laboratory_status')
            ]);

            $this->logAction($labRequest->id, 'LabRequest', 'Laboratory Request Submitted', 'Requested');

            if (method_exists($this, 'broadcastUpdate')) {
                $this->broadcastUpdate($labRequest, 'Requested', 'laboratory_request');
            }

            return response()->json([
                'success' => true,
                'message' => "Laboratory request marked as Requested. Patient is #" . $formattedNo,
                'data'    => $labRequest
            ], 200);
        });

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['success' => false, 'message' => 'Lab Request not found'], 404);
    } catch (\Exception $e) {
        \Log::error("Lab Request Error on ID {$id}: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong processing your request',
            'error'   => $e->getMessage()
        ], 500);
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
                    $this->broadcastUpdate($laboratory, 'OnCall', 'laboratory_request');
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

    public function VerifyLaboratory($id)
{
    $reason = '';
    $laboratory = LabRequest::with('appointment')->find($id);

    if (!$laboratory) {
        return response()->json(['success' => false, 'error' => 'Laboratory request not found'], 404);
    }

    $appointment = $laboratory->appointment;

    try {
        DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
            // Update Laboratory status
            $laboratory->update(['status' => config('dn_constants.verified_laboratory_status')]);
            $this->logAction($id, "LabRequest", "Verified laboratory", "Verified", $reason);
            $this->broadcastUpdate($laboratory, 'Verified', 'laboratory_request');
        });

        return response()->json([
            'success' => true,
            'message' => 'Laboratory verified successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ], 500);
    }
}

    public function absentOncallLaboratory($id){
    $reason='';
    $laboratory = LabRequest::with('appointment')->find($id);
        if (!$laboratory) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $laboratory->appointment;
        try {
                DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
                    $laboratory->update(['status' => config('dn_constants.absent_on_call_laboratorty_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.absent_on_call_for_laboratory_appointment_status')]);
                        $this->logAction($appointment->id, "appointment", "Absent on call for laboratory", "Absent", $reason);
                    }
                    $this->logAction($id, "LabRequest", "Abnsent on call for laboratory", "Absent", $reason);
                    $this->broadcastUpdate($laboratory, 'Absent', 'laboratory_request');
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
                     $todayDate = now()->toDateString(); // '2026-05-23'
                    DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $laboratory->laboratory_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                    ->update([
                        'status' => config('dn_constants.queue_inchair_lab_status'),
                    ]);
                    $this->logAction($id, "LabRequest", "In chiar for laboratory", "inchair", $reason);
                    $this->broadcastUpdate($laboratory, 'inchair', 'laboratory_request');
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

public function completeLaboratory($id)
{
    $reason = '';

    // 1. Fetch the Lab Request with its Appointment relations
    $laboratory = LabRequest::with('appointment')->find($id);
    if (!$laboratory) {
        return response()->json(['success' => false, 'error' => 'Lab Request not found'], 404);
    }

    $appointment = $laboratory->appointment;

    try {
        DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
            // 2. Unconditionally update the Laboratory status to completed
            $laboratory->update(['status' => config('dn_constants.completed_laboratory_status')]);

            // 3. Conditional Appointment Status State Machine transition
            if ($appointment) {
                $inactiveStatuses = [
                    config('dn_constants.expired_appointment_status'),
                    config('dn_constants.incompleted_appointment_status')
                ];

                // Ensure we do not touch or alter inactive appointments
                if (!in_array($appointment->status, $inactiveStatuses, true)) {
                    $appointment->update(['status' => config('dn_constants.in_chair_appointment_status')]);
                    $this->logAction($appointment->id, "appointment", "In chair for laboratory", "inchair", $reason);
                }
            }

            // 4. Log actions and broadcast update
            $this->logAction($id, "LabRequest", "Completed laboratory", "complete", $reason);
            $this->broadcastUpdate($laboratory, 'Complete', 'laboratory_request');
        });

        return response()->json([
            'success' => true,
            'status' => "Laboratory complete status successfully set."
        ]);

    } catch (\Exception $e) {
        Log::error("Failed to complete laboratory ID: {$id}. Error: " . $e->getMessage());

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
public function BackToSubmit(Request $request, $id)
{
        try {
            $labRequest = LabRequest::with('appointment')->find($id);
            // Update status to 'Draft' (0)
            $labRequest->status = config('dn_constants.submitted_laboratory_status');
            $labRequest->save();
            $reason = $request->query('reason', null);
            $appointment = $labRequest->appointment;
            if ($appointment) {
                $inactiveStatuses = [
                    config('dn_constants.expired_appointment_status'),
                    config('dn_constants.incompleted_appointment_status'),
                ];

                // Check if appointment status is active before updating
                if (!in_array($appointment->status, array_filter($inactiveStatuses), true)) {
                    $appointment->update([
                        'status' => config('dn_constants.waiting_appointment_status')
                    ]);

                    // Log action only when status is actually updated
                    $this->logAction($appointment->id, "appointment", "Back to request laboratory", "Requested", $reason);
                }
            }
                $todayDate = now()->toDateString(); // '2026-05-23'
                    DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $labRequest->laboratory_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                    ->update([
                        'status' => config('dn_constants.submitted_lab_queue_status'),
                    ]);

            $this->logAction($labRequest->id, 'LabRequest', 'Back to submit laboratory', 'Requested', $reason);
            $this->broadcastUpdate($labRequest, 'Requested', 'laboratory_request');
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
                    $todayDate = now()->toDateString(); // '2026-05-23'
                    DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $labRequest->laboratory_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                    ->update([
                        'status' => config('dn_constants.requested_lab_queue_status'),
                    ]);

            $this->logAction($labRequest->id, 'LabRequest', 'Back to request laboratory', 'Requested', $reason);
            $this->broadcastUpdate($labRequest, 'Requested', 'laboratory_request');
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
            $inactiveStatuses = [
                config('dn_constants.expired_appointment_status'),
                config('dn_constants.incompleted_appointment_status')
            ];
            if (!in_array($appointment->status, array_filter($inactiveStatuses), true)) {
                $appointment->update([
                    'status' => config('dn_constants.in_chair_appointment_status')
                ]);
            }


            // Log the action for the Appointment
            $this->logAction($appointment->id, "appointment", "Back to draft laboratory", "Draft", $reason);
        }

        // 3. Log the action for the Lab Request
        $this->logAction($labRequest->id, 'LabRequest', 'Back to draft laboratory', 'Draft', $reason);
        $this->broadcastUpdate($labRequest, 'Draft', 'laboratory_request');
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

            // 4. Update the Laboratory Status (Always void the lab request itself)
            $labRequest->update([
                'tempstatus' => $labRequest->status,
                'status'     => config('dn_constants.void_laboratory_status')
            ]);

            // 5. Apply Inactive Status Guard for Appointment and Queue Sequences
            if ($appointment) {
                $inactiveStatuses = [
                    config('dn_constants.expired_appointment_status'),
                    config('dn_constants.incompleted_appointment_status')
                ];

                // Ensure NO updates happen to the appointment or its queues if it is inactive
                if (!in_array($appointment->status, $inactiveStatuses, true)) {

                    // Update Queue Sequence
                    $todayDate = now()->toDateString();
                    DN_QueueSequence::where('date', $todayDate)
                        ->where('doctor_id', $labRequest->laboratory_id)
                        ->where('patient_id', $appointment->patient_id)
                        ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                        ->update([
                            'status' => config('dn_constants.queue_void_lab_status'),
                        ]);

                    // Update Appointment Status
                    $appointment->update([
                        'status' => config('dn_constants.in_chair_appointment_status')
                    ]);

                    // Log actions for the Active Appointment
                    $this->logAction(
                        $appointment->id,
                        "appointment",
                        "Void Laboratory Request",
                        "Void",
                        $reason
                    );
                }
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
            $this->broadcastUpdate($labRequest, 'Void', 'laboratory_request');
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

    // 2. Prevent re-restoring: Check if tempstatus is null, 0, or empty
    if (empty($labRequest->tempstatus) || (int) $labRequest->tempstatus === 0) {
        return response()->json(['success' => false, 'error' => 'No previous status found to restore'], 422);
    }

    try {
        DB::transaction(function () use ($labRequest) {
            $appointment = $labRequest->appointment;
            $oldStatus   = $labRequest->tempstatus;

            // 3. Restore status and CLEAR tempstatus (set to 0 / null)
            $labRequest->update([
                'status'     => $oldStatus,
                'tempstatus' => 0
            ]);

            // 4. Update Appointment Status based on the restored Lab status
            if ($appointment) {
                switch ($oldStatus) {
                    case config('dn_constants.requested_laboratory_status'):
                        $appointment->update(['status' => config('dn_constants.lab_requested_laboratory_status')]);
                        break;
                    case config('dn_constants.on_call_laboratory_status'):
                        $appointment->update(['status' => config('dn_constants.on_call_for_laboratory_status')]);
                        break;
                    case config('dn_constants.absent_on_call_laboratorty_status'):
                        $appointment->update(['status' => config('dn_constants.absent_on_call_for_laboratory_appointment_status')]);
                        break;
                    case config('dn_constants.in_chair_laboratory_status'):
                        $appointment->update(['status' => config('dn_constants.in_chair_for_laboratory_status')]);
                        break;
                    case config('dn_constants.submitted_laboratory_status'):
                    case config('dn_constants.on_appointed_laboratory_status'):
                        $appointment->update(['status' => config('dn_constants.waiting_appointment_status')]);
                        break;
                    default:
                        $appointment->update(['status' => config('dn_constants.in_chair_appointment_status')]);
                        break;
                }

                $this->logAction($appointment->id, "appointment", "Undo void laboratory", "Undo", "Restored from $oldStatus");
            }

            // 5. Logging and Broadcasting
            $this->logAction($labRequest->id, "LabRequest", "Undo void laboratory", "Undo", "Status restored to $oldStatus");
            $this->broadcastUpdate($labRequest, 'UndoVoid', 'laboratory_request');
        });

        return response()->json([
            'success' => true,
            'message' => "Laboratory Request restored successfully"
        ]);
    } catch (\Exception $e) {
        \Log::error("Undo Void Lab Error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'error'   => 'Failed to undo void: ' . $e->getMessage()
        ], 500);
    }
}

public function updateSubmissionDate(Request $request, $id)
{
    $request->validate([
        'delivery_date' => 'required|date',
        'delivery_time' => 'nullable|string', // Time is usually a string from Flatpickr
        'reason'        => 'nullable|string|max:500',
    ]);
    $labRequest = LabRequest::with('appointment')->find($id);
    if (!$labRequest) {
        return response()->json(['success' => false, 'message' => 'Laboratory request not found'], 404);
    }
    try {
        // 1. Prepare the note
        $timestamp = now()->format('Y-m-d H:i');
        $reason = trim($request->reason);
        $newNote = "[$timestamp Submission Note]: " . $reason;
        $existingNotes = $labRequest->additional_notes ? $labRequest->additional_notes . "\n" : "";
        $labRequest->additional_notes = $existingNotes . $newNote;
        // --- NEW: CONCATENATE DATE AND TIME ---
        $deliveryDate = $request->delivery_date;
        $deliveryTime = $request->delivery_time;
        // If time exists, merge them with a space; otherwise, just use the date
        $fullDeliveryDateTime = !empty($deliveryTime)
            ? $deliveryDate . ' ' . $deliveryTime
            : $deliveryDate;
        $labRequest->result_delivery_date = $fullDeliveryDateTime;
        // --------------------------------------
        $labRequest->status = config('dn_constants.on_appointed_laboratory_status');
        $labRequest->save();
        // 4. Log the action
        $logDescription = "Laboratory result scheduled for " . $labRequest->result_delivery_date;
        $appointment = $labRequest->appointment;
        if ($appointment) {
            $appointment->update(['status' => config('dn_constants.waiting_appointment_status')]);
            $this->logAction($appointment->id, "appointment", $logDescription, "appointed", $reason);
        }
        $this->logAction($labRequest->id, "LabRequest", $logDescription, "appointed", $reason);
        $this->broadcastUpdate($labRequest, 'Appointed', 'laboratory_request');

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
