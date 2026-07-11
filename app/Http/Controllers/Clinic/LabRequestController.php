<?php
namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLabRequest;
use App\Models\Clinic\{LabRequest,LabCategory,ExternalLabItem,DN_Appointment,DN_QueueSequence,DN_Queue};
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
    ];

    $submitstatus = config('dn_constants.submitted_laboratory_status');

    DB::beginTransaction();
    try {
        $isUpdate   = !empty($id);
        $statusType = $isUpdate ? 'Edited' : 'Created';

        // Eager load details and appointment data to prevent N+1 queries during data manipulation
        $labRequest = $isUpdate
            ? LabRequest::with(['appointment', 'details'])->find($id)
            : new LabRequest();

        if (!$labRequest) {
            return response()->json(['success' => false, 'message' => 'Lab Request not found'], 404);
        }

        // Generate Structured Lab Number Reference
        if (!$isUpdate) {
            $count = LabRequest::count();
            $labRequest->labno = config('dn_constants.laboratory_prefix') .
                                LabRequest::formatID($count + 1) . '/' .
                                config('dn_constants.curr_fiscal_year_code');
        }

        // Save Parent Record Context Data Fields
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

        // Handle State-Machine Submission Queue Transitions
        if ($isUpdate) {
            if (in_array($labRequest->status, $submissionStatuses)) {
                $labRequest->submission_memo  = $request->submission_memo ? base64_decode($request->submission_memo) : null;
                $labRequest->submission_chart = $request->submission_chart;
                $labRequest->status           = $submitstatus;

                if ($appointment = $labRequest->appointment) {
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
                        ->where('queue_for', config('dn_constants.queue_for_treatment'))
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
                }
            } elseif ($labRequest->status === $submitstatus) {
                $labRequest->doctor_note  = $request->filled('doctor_note') ? base64_decode($request->doctor_note) : null;
                $labRequest->doctor_chart = $request->doctor_chart;
                $labRequest->status       = config('dn_constants.finding_added_laboratory_status');
            }
        }

        $labRequest->save();

        // --- PURGE PREVIOUS SELECTIONS ON UPDATE ---
        if ($isUpdate) {
            // Drop old Internal Prosthodontics records
            $labRequest->details()->delete();

            // Unconditionally clear out old checklist assignments for clean rewrite syncs
            \App\Models\Clinic\PatientLabOrder::where('lab_request_id', $labRequest->id)->delete();
        }

        // Processing Specialized Prosthodontics Internal Sub-Details
        $categoryConfig = [
            'fixed'     => ['items' => 'fixed_rosthodontics', 'memo' => 'fixed_memo', 'chart' => 'fixed_rosthodontics_chart'],
            'removable' => ['items' => 'removable_prostodontics', 'memo' => 'removal_memo', 'chart' => 'removable_prostodontics_chart'],
            'implant'   => ['items' => 'implant_supported_prosthodontics', 'memo' => 'implant_memo', 'chart' => 'implant_supported_prosthodontics_chart'],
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

        // --- GLOBAL INVESTIGATION SYNCHRONIZER ENGINE ---
        if ($request->has('lab_items')) {
            $uniqueLabItems = array_unique($request->input('lab_items'));
            $customValues   = $request->input('custom_values', []); // Capture textual meta details (Units, Count, etc.)
            $ordersToInsert = [];

            // Protect integrity using precise Primary ID matches matching client elements
            $investigations = \App\Models\Clinic\LabInvestigation::whereIn('id', $uniqueLabItems)->get();

            foreach ($investigations as $investigation) {
                // Read custom value input text string if passed, fallback to slug
                $metaValue = isset($customValues[$investigation->id]) ? $customValues[$investigation->id] : $investigation->slug;

                $ordersToInsert[] = [
                    'lab_request_id'   => $labRequest->id,
                    'investigation_id' => $investigation->id,
                    'custom_value'     => $metaValue,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }

            if (count($ordersToInsert) > 0) {
                \App\Models\Clinic\PatientLabOrder::insert($ordersToInsert);
            }
        }

        // Handling File Attachments
        if ($request->hasFile('laboratory_file_upload')) {
            $labRequest->images = $this->handleFileUpload($request->file('laboratory_file_upload'), $labRequest->images);
            $labRequest->save();
        }

        DB::commit();

        // Fresh eager-load for stable broadcasting dependencies
        $labRequest->load('appointment');

        $this->broadcastUpdate($labRequest, $isUpdate ? 'Edited' : 'Created', 'laboratory_request');
        $this->logAction($labRequest->id, 'LabRequest', $isUpdate ? 'Edited Laboratory' : 'Created Laboratory', $statusType);

        return response()->json([
            'success' => true,
            'message' => "Lab Request saved successfully",
            'labno'   => $labRequest->labno
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("LabRequest Error Exception logged at file " . $e->getFile() . " Line: " . $e->getLine() . " -> " . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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
    $appointment = \App\Models\Clinic\DN_Appointment::find($appointmentId);
    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }
    // 1. Determine target IDs and capture Case Number
    $case = $appointment->cases()->first();
    $caseNo = $case ? $case->case_no : 'N/A'; // Fallback to N/A if no case exists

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
    $labItems = \App\Models\Clinic\PatientLabOrder::where('lab_request_id', $labRequest->id)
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
    $labRequest = LabRequest::with([
        'details',
        'appointment:id,appointment_no,patient_id,status',
        'doctor:id,name',
        'laboratorist:id,name',
        'appointment.dentalcases'

    ])->find($id);

    $labItems = \App\Models\Clinic\PatientLabOrder::where('lab_request_id', $labRequest->id)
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

    // Toggle switch for rapid HTML preview debugging (?html=1)
    if (request()->has('html')) {
        return view('dn_patient.print-laboratory', $data);
    }

    // Standard mPDF configuration
    $mpdf = new \Mpdf\Mpdf([
        'margin_left'         => 0,
        'margin_right'        => 0,
        'margin_top'          => 32,
        'margin_bottom'       => 0,
        'margin_header'       => 0,
        'margin_footer'       => 0,
        'setAutoBottomMargin' => 'pad',
        'orientation'         => 'P',
    ]);

    $html = \View::make('dn_patient.print-laboratory')->with($data)->render();

    $mpdf->SetTitle("Lab Request - {$labRequest->labno}");
    $mpdf->SetAuthor("Designed By RAK Computer Technology");
    $mpdf->SetWatermarkText('Lab Request verified');
    $mpdf->showWatermarkText = true;

    $mpdf->WriteHTML($html);
    $mpdf->Output('lab_request.pdf', 'I');
}

public function hLabprint($id)
{
    $labRequest = LabRequest::with([
        'details',
        'appointment:id,appointment_no,patient_id,status',
        'doctor:id,name',
        'laboratorist:id,name'
    ])->find($id);

    $labItems = \App\Models\Clinic\PatientLabOrder::where('lab_request_id', $labRequest->id)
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
        $today = now()->toDateString();
        $queueForLab = config('dn_constants.queue_for_laboratory');
        return \DB::transaction(function () use ($labRequest, $appointment, $today, $queueForLab, $id) {
            // 1. CHECK IF QUEUE NUMBER ALREADY EXISTS FOR THIS APPOINTMENT TODAY
            $existingQueue = DN_Queue::where('appointment_id', $appointment->id)
                ->where('queue_for', $queueForLab)
                ->whereDate('check_in_time', $today)
                ->first();
            if ($existingQueue) {
                // Reuse the existing queue number
                $formattedNo = $existingQueue->queue_no;
            } else {
                // 2. GENERATE NEW QUEUE NUMBER
                // Check if patient already has a sequence for Lab today (to keep numbering consistent)
                $sequence = DN_QueueSequence::where('date', $today)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', $queueForLab)
                    ->first();
                if ($sequence) {
                    $nextNo = $sequence->last_number;
                } else {
                    // Generate new global number for Laboratory
                    $currentMax = DN_QueueSequence::where('date', $today)
                        ->where('queue_for', $queueForLab)
                        ->max('last_number');
                    $nextNo = ($currentMax ?? 0) + 1;
                    // Create sequence record
                    DN_QueueSequence::create([
                        'date'         => $today,
                        'doctor_id'    => $labRequest->laboratory_id,
                        'patient_id'   => $appointment->patient_id,
                        'queue_for'    => $queueForLab,
                        'status'         => config('dn_constants.requested_lab_queue_status'),
                        'is_priority'  => (bool)$labRequest->priority,
                        'last_number'  => $nextNo
                    ]);
                }

                    DN_QueueSequence::where('date', $today)
                    ->where('doctor_id', $appointment->assigned_doctor)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_treatment'))
                    ->update([
                        'status' => config('dn_constants.requested_lab_queue_status'),
                    ]);

                // Apply Prefix (E for Emergency, P for Priority)
                $prefix = '';
                if ($labRequest->priority==config('dn_constants.emergency_checking_type')) {
                    $prefix = 'E';
                } elseif ($labRequest->priority==config('dn_constants.priority_checking_type')) {
                    $prefix = 'P';
                }
                $formattedNo = $prefix . $nextNo;
                // 3. CREATE THE DN_QUEUE RECORD
                DN_Queue::create([
                    'appointment_id' => $appointment->id,
                    'queue_for'      => $queueForLab,
                    'queue_no'       => $formattedNo,
                    'status'         => config('dn_constants.checked_in_queue_status'),
                    'check_in_time'  => now(),
                ]);
            }
            // 4. Update Statuses
            $appointment->update([
                'status' => config('dn_constants.lab_requested_laboratory_status')
            ]);
            $labRequest->update([
                'status' => config('dn_constants.requested_laboratory_status')
            ]);
            // 5. Logging & Broadcasting
            $this->logAction($appointment->id, "appointment", "Laboratory Requested", "Requested", "Queue #" . $formattedNo);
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
        \Log::error("Lab Request Error: " . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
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

    public function VerifyLaboratory($id){
    $reason='';
    $laboratory = LabRequest::with('appointment')->find($id);
        if (!$laboratory) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $laboratory->appointment;
        try {
                DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
                    $laboratory->update(['status' => config('dn_constants.verified_laboratory_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.in_chair_for_laboratory_status')]);
                        $this->logAction($appointment->id, "appointment", "In-chair for laboratory", "InChair", $reason);
                    }

                    $this->logAction($id, "LabRequest", "Verified laboratory", "Verified", $reason);
                    $this->broadcastUpdate($laboratory, 'Verified', 'laboratory_request');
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

     public function complaterLaboratory($id){
    $reason='';
    $laboratory = LabRequest::with('appointment')->find($id);
        if (!$laboratory) {
            return response()->json(['success' => false, 'error' => 'RadiographyRequest not found'], 404);
        }
            $appointment = $laboratory->appointment;
        try {
                DB::transaction(function () use ($laboratory, $appointment, $reason, $id) {
                    $laboratory->update(['status' => config('dn_constants.completed_laboratory_status')]);
                    if ($appointment) {
                        $appointment->update([ 'status' => config('dn_constants.in_chair_appointment_status')]);
                        $this->logAction($appointment->id, "appointment", "In chair for laboratory", "inchair", $reason);
                    }
                    $this->logAction($id, "LabRequest", "Completed laboratory", "complete", $reason);
                    $this->broadcastUpdate($laboratory, 'Complete', 'laboratory_request');
                });
                return response()->json([
                    'success' => true,
                    'status' => "Laboratory complete is successfully setted"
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
public function BackToSubmit(Request $request, $id)
{
        try {
            $labRequest = LabRequest::with('appointment')->find($id);
            // Update status to 'Draft' (0)
            $labRequest->status = config('dn_constants.submitted_laboratory_status');
            $labRequest->save();
            $reason = $request->query('reason', null);
            $appointment = $labRequest->appointment;
            if ($appointment)
                {
                    $appointment->update([ 'status' => config('dn_constants.waiting_appointment_status')]);
                    $this->logAction($appointment->id, "appointment", "Back to request laboratory", "Requested", $reason);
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
            $appointment->update([
                'status' => config('dn_constants.in_chair_appointment_status')
            ]);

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
            // 4. Update the Laboratory Status
            // We store the current status in 'tempstatus' so it can be restored if unvoided
            $labRequest->update([
                'tempstatus' => $labRequest->status,
                'status'     => config('dn_constants.void_laboratory_status')
            ]);

                    $todayDate = now()->toDateString(); // '2026-05-23'
                    DN_QueueSequence::where('date', $todayDate)
                    ->where('doctor_id', $labRequest->laboratory_id)
                    ->where('patient_id', $appointment->patient_id)
                    ->where('queue_for', config('dn_constants.queue_for_laboratory'))
                    ->update([
                        'status' => config('dn_constants.queue_void_lab_status'),
                    ]);

            // 5. Log actions for the Appointment (Audit Trail)
            if ($appointment) {
                $appointment->update([
                    'status' => config('dn_constants.in_chair_appointment_status')
                ]);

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
                            $appointment->update(['status' => config('dn_constants.waiting_appointment_status')]);
                        break;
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
            'error' => 'Failed to undo void: ' . $e->getMessage()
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
