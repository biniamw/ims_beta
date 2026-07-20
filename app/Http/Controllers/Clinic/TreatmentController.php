<?php

namespace App\Http\Controllers\Clinic;
use App\Http\Controllers\Controller;
use App\Models\Clinic\{DnTreatment,DN_Appointment};
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\{actions};
use Illuminate\Validation\ValidationException;

class TreatmentController extends Controller
{
    /**
     * Save treatments for an appointment
     */
    public function storeChiefOfComplaint(Request $request)
    {
        return $this->saveChiefOfComplaint($request);
    }

    public function updateChiefOfComplaint(Request $request, $id)
    {
        return $this->saveChiefOfComplaint($request, $id);
    }

        /**
 * Save or Update Chief of Complaint and other treatment types
 */
public function saveChiefOfComplaint(Request $request, $id = null)
{
    // 1. Validation
    $validator = Validator::make($request->all(), [
        'dn_appointment_id'          => 'required|integer',
        'type'                       => 'required|string',
        'content'                    => 'required|string', // Base64 Memo
        'dental_chart_data'          => 'nullable|string',
        'history_of_present_content' => 'nullable|string', // Base64 HPI Memo
        'hp_dental_chart_data'       => 'nullable|string', // HPI Teeth
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
    }

    try {
        // 2. Map Types to Config Prefixes
        $prefixes = [
            'consultation'     => 'consultation_prefix',
            'chief_complaint'  => 'chief_of_complaint_prefix',
            'clinical_finding' => 'clinical_finding_prefix',
            'diagnosis'        => 'Dignosois_prefix',
            'ongoing'          => 'ongoing_treatment_prefix',
            'treatment'        => 'treatment_plan_prefix',
        ];
        // 3. Find existing or create new
        $treatment = $id ? DnTreatment::findOrFail($id) : new DnTreatment();
        // 4. Generate docno ONLY for new records
        if (!$id) {
            $type = $request->type;
            $prefixKey = $prefixes[$type] ?? 'chief_of_complaint_prefix';
            $prefix = config("dn_constants.$prefixKey", 'REC-');
            // Get the appointment to find the patient context
            $appointment = DN_Appointment::findOrFail($request->dn_appointment_id);
            $patientId = $appointment->patient_id;
            // Count records belonging to THIS patient AND THIS type
            $count = DnTreatment::where('type', $type)
                ->whereHas('appointment', function($query) use ($patientId) {
                    $query->where('patient_id', $patientId);
                })->count();
            // Format: PREFIX + 00000X
            $treatment->docno = $prefix . DnTreatment::formatID($count + 1);
        }
        // 5. Basic Field Mapping
        $treatment->dn_appointment_id = $request->dn_appointment_id;
        $treatment->type              = $request->type;
        $treatment->dental_chart_data = $request->dental_chart_data;
        // Decode Main Memo
        $treatment->content = base64_decode($request->content);
        // 6. Conditional Mapping for Chief Complaint (HPI)
        if ($request->type === 'chief_complaint') {
            if ($request->has('history_of_present_content')) {
                $treatment->history_of_present_content = base64_decode($request->history_of_present_content);
            }
            if ($request->has('hp_dental_chart_data')) {
                $treatment->hp_dental_chart_data = $request->hp_dental_chart_data;
            }
        }
        $treatment->save();
        // 7. Action Logging
        $actionType = $id ? 'Edited' : 'Created';
        $readableType = ucwords(str_replace('_', ' ', $treatment->type));
        if (method_exists($this, 'logAction')) {
            $this->logAction($treatment->id, 'treatment', $actionType, $actionType,   "{$readableType} record {$treatment->docno} was {$actionType}."
            );
        }
        return response()->json([
            'success' => true,
            'message' => "{$readableType} successfully " . ($id ? 'updated' : 'saved'),
            'data'    => $treatment
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Server Error: ' . $e->getMessage()
        ], 500);
    }
}

public function edit($id) {
    $treatment = DnTreatment::findOrFail($id);
    return response()->json(['success' => true, 'data' => $treatment]);
}

public function getLogInfo($id)
{
    try {
        $treatment = DnTreatment::findOrFail($id);
        // Use the helper method to get the joined data
        $logs = $treatment->getLoggedActions();
        return response()->json([
            'success' => true,
            'docno' => $treatment->docno,
            'actions' => $logs
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Record not found or error: ' . $e->getMessage()
        ], 404);
    }
}

public function editTreatmentPlan($id) {
    $treatment = DnTreatment::with('recommendedTreatments', 'agreedTreatments')->findOrFail($id);
    return response()->json([
        'success' => true,
        'data' => [
            'id' => $treatment->id,
            'type' => $treatment->type,
            'content' => $treatment->content,
            // Map the collection to include pivot data at the top level for JS
            'recommended_treatments' => $treatment->recommendedTreatments->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->Name,
                    'code' => $item->Code,
                    'dental_chart_selections' => $item->pivot->dental_chart_selections // Read pivot here
                ];
            }),
            'agreed_treatments' => $treatment->agreedTreatments->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->Name,
                    'code' => $item->Code,
                    'dental_chart_selections' => $item->pivot->dental_chart_selections
                ];
            }),
        ]
    ]);
}

public function voidRecord(Request $request, $id)
{
    // 1. Find the record or throw 404
    $treatment = DnTreatment::findOrFail($id);
    // 2. Capture the reason
    $reason = $request->input('reason', 'No reason provided');
    // 3. Get the human-readable text for the current status before changing it
    // We look into dn_options.treatment_status using the current status ID
    $statusText = config("dn_options.treatment_status.{$treatment->status}", 'Unknown');
    // 4. Perform the update
    $treatment->update([
        'temp_status' => $treatment->status,
        'status'      => config('dn_constants.void_treatment_status')
    ]);

    // 5. Log the action with the text description
    $this->logAction(
        $id,
        'treatment',
        'Void',
        'Void',
        $reason
    );

    return response()->json([
        'success'        => true,
        'appointment_id' => $treatment->dn_appointment_id,
        'message'        => 'Record voided successfully.'
    ]);
}


public function unvoidRecord($id) {
    $treatment = DnTreatment::findOrFail($id);

    // Restore the status from temp_status and clear temp_status
    $originalStatus = $treatment->temp_status;

    $treatment->update([
        'status' => $originalStatus,
        'temp_status' => 0 // Clear it out after restoration
    ]);

    $this->logAction($id, 'treatment', 'Undo Void', 'Undo', "undo void");

    return response()->json([
        'success' => true,
        'appointment_id' => $treatment->dn_appointment_id,
        'message' => 'Record restored successfully.'
    ]);
}
        public function batchStoreComplaints(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'dn_appointment_id' => 'required|integer',
            'complaints' => 'required|array',
            'complaints.*.content' => 'required|string',
            'complaints.*.dental_chart_data' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        DB::beginTransaction();
        try {
            $appointmentId = $request->dn_appointment_id;
            $results = [];
            foreach ($request->complaints as $item) {
                // Decode Content
                $decodedContent = base64_decode($item['content']);
                // Find existing if ID provided, else create new
                $treatment = (!empty($item['id']))
                    ? DnTreatment::findOrFail($item['id'])
                    : new DnTreatment();
                $treatment->dn_appointment_id = $appointmentId;
                $treatment->type = 'chief_complaint';
                $treatment->content = $decodedContent;
                $treatment->dental_chart_data = $item['dental_chart_data'] ?? null;
                $treatment->save();
                $results[] = $treatment;
            }
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => count($results) . ' complaints processed successfully!',
                'data' => $results
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Batch Error: ' . $e->getMessage()
            ], 500);
        }
    }
public function saveTreatments(Request $request): JsonResponse
{
    return DB::transaction(function () use ($request) {
        $appointmentId = $request->appointment_id;

        foreach ($request->treatments as $data) {
            $id = $data['id'] ?? null;
            $docNo = !$id ? $this->generateDocNo() : null;

            $treatment = DnTreatment::updateOrCreate(
                ['id' => $id],
                array_filter([
                    'dn_appointment_id' => $appointmentId,
                    'type'              => $data['type'],
                    'content'           => $data['content'],
                    'docno'             => $docNo,
                ])
            );
            // 2. Save Recommended Items (Pivot Logic)
            $treatment->recommendedTreatments()->detach(); // Clear existing
            foreach ($data['recommended_items'] as $item) {
                $teethString = is_array($item['teeth']) ? implode(' ', $item['teeth']) : $item['teeth'];
                // Use attach() for many-to-many pivot data
                $treatment->recommendedTreatments()->attach($item['regitem_id'], [
                    'status' => 1,
                    'dental_chart_selections' => $teethString
                ]);
            }
            // 3. Save Agreed Items (Pivot Logic)
            $treatment->agreedTreatments()->detach(); // Clear existing
            foreach ($data['agreed_items'] as $item) {
                $teethString = is_array($item['teeth']) ? implode(' ', $item['teeth']) : $item['teeth'];
                $treatment->agreedTreatments()->attach($item['regitem_id'], [
                    'status' => 1,
                    'dental_chart_selections' => $teethString
                ]);
            }
        }
            $actionType = $id ? 'Edited' : 'Created';
            if (method_exists($this, 'logAction')) {
                $this->logAction($treatment->id, 'treatment', $actionType, $actionType,   "Bulk save of treatments for appointment ID {$appointmentId} completed with status: {$actionType}."
                );
            }
        return response()->json(['success' => true, 'message' => 'Saved successfully!']);
    });
}
/**
 * Generates a unique Document Number based on the count of treatments.
 */
private function generateDocNo(): string
{
    $prefix = config("dn_constants.treatment_plan_prefix", 'REC-');
    // 2. Count only treatments where type is 'treatment_plan'
    $count = DnTreatment::where('type', 'treatment_plan')->count() + 1;
    // 3. Format: Prefix + 6-digit padded number
    return $prefix . str_pad($count, 6, '0', STR_PAD_LEFT);
}
    public function saveTreatmentsold(Request $request): JsonResponse
{
    try {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:dn_appointments,id',
            'treatments' => 'required|array',
            'treatments.*.id' => 'nullable', // We handle non-numeric 'null' strings manually below
            'treatments.*.type' => 'required|in:chief_complaint,clinical_finding,diagnosis,treatment_plan,notes',
            'treatments.*.content' => 'nullable|string',
            'treatments.*.dental_chart_data' => 'nullable|string',
            'treatments.*.recommended_treatment_data' => 'nullable|array',
            'treatments.*.recommended_treatment_data.*.treatment_item_id' => 'required|exists:regitems,id',
            'treatments.*.agreed_treatment_data' => 'nullable|array',
            'treatments.*.agreed_treatment_data.*.treatment_item_id' => 'required|exists:regitems,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $appointmentId = $validated['appointment_id'];
            $submittedIds = [];

            foreach ($validated['treatments'] as $treatmentData) {
                // Determine if we are updating an existing ID or creating new
                $id = $treatmentData['id'] ?? null;
                $searchCriteria = ['dn_appointment_id' => $appointmentId];

                // Only include ID in search if it is a valid database ID
                if (!empty($id) && is_numeric($id)) {
                    $searchCriteria['id'] = $id;
                } else {
                    // To force a NEW record creation via updateOrCreate when no ID exists,
                    // we search for an ID of 0 (which won't exist).
                    $searchCriteria['id'] = 0;
                }

                // Execute updateOrCreate
                $treatment = DnTreatment::updateOrCreate(
                    $searchCriteria,
                    [
                        'type'              => $treatmentData['type'],
                        'content'           => $treatmentData['content'] ?? null,
                        'dental_chart_data' => $treatmentData['dental_chart_data'] ?? null,
                        'status'            => 1, // Active status
                    ]
                );

                $submittedIds[] = $treatment->id;

                // 2. Sync Pivot Tables
                // Extract only the IDs from the nested array objects
                $recIds = collect($treatmentData['recommended_treatment_data'] ?? [])
                            ->pluck('treatment_item_id')->filter()->toArray();

                $agrIds = collect($treatmentData['agreed_treatment_data'] ?? [])
                            ->pluck('treatment_item_id')->filter()->toArray();

                $treatment->recommendedTreatments()->sync($recIds);
                $treatment->agreedTreatments()->sync($agrIds);
            }

            // 3. Cleanup: Delete treatments that were removed in the UI
            // This is critical for the "removeSection" functionality
            DnTreatment::where('dn_appointment_id', $appointmentId)
                ->whereNotIn('id', $submittedIds)
                ->get()
                ->each(function($t) {
                    $t->delete(); // Triggers Model 'deleting' boot to detach pivots
                });

            return response()->json([
                'success' => true,
                'message' => 'Treatment plans updated successfully'
            ]);
        });

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        Log::error('Bulk Save Error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Internal Server Error'], 500);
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
public function getTreatmentsnew($appointmentId): JsonResponse
{
    try {
        $appointment = DN_Appointment::find($appointmentId);
        if (!$appointment) {
            return response()->json(['success' => false, 'message' => 'Appointment not found'], 404);
        }
        /**
         * 1. Collect all Appointment IDs related to this patient's cases.
         * Logic: Find cases for this patient -> Find all appointments linked to those cases.
         */
        $targetAppointmentIds = \DB::table('cases')
            ->where('dn_patient_id', $appointment->patient_id)
            ->pluck('dn_appointment_id')
            ->toArray();
        // Ensure the current appointment ID is included even if not yet linked in appointment_case
        $targetAppointmentIds[] = (int) $appointmentId;
        $targetAppointmentIds = array_unique($targetAppointmentIds);
        /**
         * 2. Fetch Treatments with necessary Joins
         */
        $treatments = DnTreatment::whereIn('dn_treatments.dn_appointment_id', $targetAppointmentIds)
            ->join('dn_appointments', 'dn_treatments.dn_appointment_id', '=', 'dn_appointments.id')
            // Left join to get Case info if it exists
            ->leftJoin('appointment_case', 'dn_appointments.id', '=', 'appointment_case.dn_appointment_id')
            ->leftJoin('cases', 'appointment_case.case_id', '=', 'cases.id')
            ->select([
                'dn_treatments.*',
                'dn_appointments.appointment_no as app_no',
                'cases.case_no as case_no',
                'cases.title as case_title'
            ])
            ->with([
                'recommendedTreatments' => fn($q) => $q->withPivot('dental_chart_selections'),
                'agreedTreatments' => fn($q) => $q->withPivot('dental_chart_selections'),
            ])
            ->orderBy('cases.id', 'desc')
            ->orderBy('dn_appointments.id', 'desc')
            ->get();
        /**
         * 3. Grouping Logic
         */
        $grouped = $treatments->map(function ($treatment) {
            return [
                'id' => $treatment->id,
                'case_no' => $treatment->case_no ?? 'General/Unassigned',
                'case_title' => $treatment->case_title ?? 'No Case Title',
                'appointment_no' => $treatment->app_no,
                'docno' => $treatment->docno,
                'type' => $treatment->type,
                'content' => $treatment->content,
                'dental_chart_data' => $treatment->dental_chart_data,
                'status' => $treatment->status,
                // ... (recommended/agreed mappings as before)
            ];
        })
        ->groupBy('case_no')
        ->map(fn($group) => $group->groupBy('appointment_no'));

        return response()->json([
            'success' => true,
            'targetAppointmentIds'=>$targetAppointmentIds,
            'data' => [
                'grouped_treatments' => $grouped,
                'total_count' => $treatments->count()
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
public function getTreatments($appointmentId): JsonResponse
{
    try {
        $currentAppointment = DN_Appointment::find($appointmentId);
        if (!$currentAppointment) {
            return response()->json(['success' => false, 'message' => 'Appointment not found'], 404);
        }

        /**
         * 1. GET ALL RELEVANT APPOINTMENTS
         * We fetch every appointment ID that belongs to any case owned by this patient.
         */
        $allPatientCaseIds = \DB::table('cases')
            ->where('dn_patient_id', $currentAppointment->patient_id)
            ->pluck('id');

        $targetAppointmentIds = \DB::table('appointment_case')
            ->whereIn('case_id', $allPatientCaseIds)
            ->pluck('dn_appointment_id')
            ->toArray();

        // Include current appointment and filter uniques
        $targetAppointmentIds[] = (int) $appointmentId;
        $targetAppointmentIds = array_values(array_unique($targetAppointmentIds));

        /**
         * 2. FETCH TREATMENTS WITH HIERARCHY DATA
         * We use a leftJoin on appointment_case to ensure we don't lose
         * treatments that haven't been assigned to a case yet.
         */
        $treatments = DnTreatment::whereIn('dn_treatments.dn_appointment_id', $targetAppointmentIds)
            ->leftJoin('dn_appointments', 'dn_treatments.dn_appointment_id', '=', 'dn_appointments.id')
            ->leftJoin('appointment_case', 'dn_appointments.id', '=', 'appointment_case.dn_appointment_id')
            ->leftJoin('cases', 'appointment_case.case_id', '=', 'cases.id')
            ->select([
                'dn_treatments.*',
                'dn_appointments.appointment_no as app_no',
                'dn_appointments.status as app_status',
                'dn_appointments.created_at as app_date',
                'dn_appointments.case_type as case',
                'cases.case_no as case_no',
                'cases.title as case_title',
                'cases.id as case_id_raw'
            ])
            ->with([
                'recommendedTreatments' => fn($q) => $q->withPivot('dental_chart_selections'),
                'agreedTreatments' => fn($q) => $q->withPivot('dental_chart_selections'),
            ])
            // Sort by Case (Newest first) then Appointment (Newest first)
            ->orderBy('cases.id', 'desc')
            ->orderBy('dn_appointments.id', 'desc')
            ->orderBy('dn_treatments.id', 'desc')
            ->get();
        /**
         * 3. DATA TRANSFORMATION & DOUBLE GROUPING
         */
        $caseTypeOptions = config('dn_options.case_type');
        $transformed = $treatments->map(function ($t) use ($caseTypeOptions) {
            return [
                'id' => $t->id,
                'case_no' => $t->case_no ?? 'GENERAL',
                'case_title' => $t->case_title ?? 'General Consultations',
                'appointment_no' => $t->app_no,
                'appointment_status'=>$t->app_status,
                'case' => $caseTypeOptions[$t->case] ?? 'N/A',
                'docno' => $t->docno,
                'type' => $t->type,
                'content' => $t->content,
                'dental_chart_data' => $t->dental_chart_data,
                'history_of_present_content' => $t->history_of_present_content,
                'hp_dental_chart_data' => $t->hp_dental_chart_data,
                'status' => $t->status,
                // --- INSERTED REGISTRY ITEM DATA ---
                'recommended_treatment_data' => $t->recommendedTreatments->map(fn($item) => [
                    'regitem_id' => $item->id,
                    'code' => $item->Code, // Assuming you want to include the code as well
                    'name' => $item->Name, // Replace with your actual column name for the item name
                    'chart' => $item->pivot->dental_chart_selections, // String: "1-4 4-4 4-3"
                ]),

                'agreed_treatment_data' => $t->agreedTreatments->map(fn($item) => [
                    'regitem_id' => $item->id,
                    'code'=> $item->Code, // Assuming you want to include the code as well
                    'name' => $item->Name,
                    'chart' => $item->pivot->dental_chart_selections,
                ]),
            ];
        });
        // Group by Case Number, then group each case's treatments by Appointment Number
        $grouped = $transformed->groupBy('case_no')->map(function ($caseItems) {
            return $caseItems->groupBy('appointment_no');
        });

        return response()->json([
            'success' => true,
            'data' => [
                'grouped_treatments' => $grouped,
                'total_count' => $treatments->count(),
                'patient_id' => $currentAppointment->patient_id
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

    public function getTreatmentsWithDetails(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'appointment_id' => 'required|exists:dn_appointments,id'
            ]);
            $appointmentId = $request->appointment_id;
            $treatments = DnTreatment::where('dn_appointment_id', $appointmentId)
                ->with([
                    'recommendedTreatments:id,name,code,price', // Include specific fields you need
                    'agreedTreatments:id,name,code,price'
                ])
                ->orderBy('type')
                ->orderBy('id')
                ->get();
            // Format for frontend - simplified version
            $formattedTreatments = $treatments->map(function ($treatment) {
                return [
                    'id' => $treatment->id,
                    'type' => $treatment->type,
                    'content' => $treatment->content,
                    'dental_chart_data' => $treatment->dental_chart_data,
                    'recommended_treatment' => $treatment->recommendedTreatments->pluck('id')->toArray(),
                    'agreed_treatment' => $treatment->agreedTreatments->pluck('id')->toArray(),
                    // Include details if needed in frontend
                    'recommended_treatment_details' => $treatment->recommendedTreatments->toArray(),
                    'agreed_treatment_details' => $treatment->agreedTreatments->toArray()
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedTreatments
            ]);

        } catch (\Exception $e) {
            \Log::error('Error fetching treatments with details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching treatments'
            ], 500);
        }
    }
public function getAgreedTreatments($appointmentId): JsonResponse
{
    try {
        // Find the appointment. We don't use 'with', just get the base model.
        $appointment = DN_Appointment::with(['doctor:id,Name','nurse:id,name'])->find($appointmentId);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }
        // Simply return the appointment object
        return response()->json([
            'success' => true,
            'data' => $appointment
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
    public function deleteTreatment($treatmentId): JsonResponse
    {
        try {
            $treatment = DnTreatment::findOrFail($treatmentId);
            $treatment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Treatment deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting treatment: ' . $e->getMessage(), [
                'treatment_id' => $treatmentId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error deleting treatment: ' . $e->getMessage()
            ], 500);
        }
    }
}
