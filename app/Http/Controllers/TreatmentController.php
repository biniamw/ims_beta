<?php

namespace App\Http\Controllers;

use App\Models\DnTreatment;
use App\Models\DN_Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TreatmentController extends Controller
{
    /**
     * Save treatments for an appointment
     */
public function saveTreatments(Request $request): JsonResponse
{
    try {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:dn_appointments,id',
            'treatments' => 'required|array',
            'treatments.*.id' => 'nullable|exists:dn_treatments,id',
            'treatments.*.type' => 'required|in:chief_complaint,clinical_finding,diagnosis,treatment_plan,notes',
            // 'treatments.*.content' => 'nullable|string',
            // 'treatments.*.dental_chart_data' => 'nullable|string',

            // Only IDs are needed now, as we aren't saving chart data in the pivot tables
            'treatments.*.recommended_treatment_data' => 'nullable|array',
            'treatments.*.recommended_treatment_data.*.treatment_item_id' => 'required|exists:regitems,id',

            'treatments.*.agreed_treatment_data' => 'nullable|array',
            'treatments.*.agreed_treatment_data.*.treatment_item_id' => 'required|exists:regitems,id',
        ]);

        DB::beginTransaction();

        $appointmentId = $validated['appointment_id'];
        $savedTreatments = [];

        // Track IDs for deletion logic
        $existingTreatmentIds = DnTreatment::where('dn_appointment_id', $appointmentId)->pluck('id')->toArray();
        $submittedTreatmentIds = [];

        foreach ($validated['treatments'] as $treatmentData) {
            $treatmentDataToSave = [
                'dn_appointment_id' => $appointmentId,
                'type' => $treatmentData['type'],
                'content' => $treatmentData['content'] ?? null,
                'dental_chart_data' => $treatmentData['dental_chart_data'] ?? null,
            ];

            // 1. Create or Update the Treatment Record
            $treatment = DnTreatment::updateOrCreate(
                ['id' => $treatmentData['id'] ?? null, 'dn_appointment_id' => $appointmentId],
                $treatmentDataToSave
            );

            $submittedTreatmentIds[] = $treatment->id;

            // 2. Sync Relationships (Simplified ID-only Sync)
            // We pull only the 'treatment_item_id' from the submitted arrays

            $recommendedIds = collect($treatmentData['recommended_treatment_data'] ?? [])
                ->pluck('treatment_item_id')
                ->toArray();

            $agreedIds = collect($treatmentData['agreed_treatment_data'] ?? [])
                ->pluck('treatment_item_id')
                ->toArray();

            // Sync will automatically handle the dn_treatment_id and regitem_id columns
            $treatment->recommendedTreatments()->sync($recommendedIds);
            $treatment->agreedTreatments()->sync($agreedIds);

            $savedTreatments[] = $treatment->load(['recommendedTreatments', 'agreedTreatments']);
        }

        // 3. Cleanup: Delete treatments not present in the request
        $treatmentsToDelete = array_diff($existingTreatmentIds, $submittedTreatmentIds);
        if (!empty($treatmentsToDelete)) {
            // Using each() + delete() triggers the Model 'deleting' boot method
            // which we set up to detach pivot records automatically.
            DnTreatment::whereIn('id', $treatmentsToDelete)->get()->each->delete();
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Treatments saved successfully',
            'data' => [
                'appointment_id' => $appointmentId,
                'treatments' => $savedTreatments
            ]
        ]);

    } catch (ValidationException $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Treatment Save Error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

    /**
     * Get treatments for an appointment
     */
public function getTreatments($appointmentId): JsonResponse
{
    try {
        // Validate appointment exists
        $appointment = DN_Appointment::find($appointmentId);
        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }
        // 1. Eager load relationships and SPECIFICALLY INCLUDE THE PIVOT COLUMN
        $treatments = DnTreatment::where('dn_appointment_id', $appointmentId)
            ->with([
                // The 'withPivot' method is essential to fetch the pivot column data
                'recommendedTreatments' => function ($query) {
                    $query->withPivot('dental_chart_selections');
                },
                'agreedTreatments' => function ($query) {
                    $query->withPivot('dental_chart_selections');
                },
            ])
            ->orderBy('type') // Good for grouping sections visually
            ->orderBy('id')
            ->get();

        // 2. Format the retrieved data for the front-end
        $formattedTreatments = $treatments->map(function ($treatment) {

            // Map Recommended Treatments, including the chart data from the pivot table
            $recommendedTreatmentData = $treatment->recommendedTreatments->map(function ($item) {
                return [
                    'treatment_item_id' => $item->id,
                    'name' => $item->name, // Assuming the treatment name is stored in the 'name' column
                    'chart_data' => $item->pivot->dental_chart_selections, // <--- CORRECTED: ACCESS PIVOT DATA
                ];
            })->toArray();

            // Map Agreed Treatments, including the chart data from the pivot table
            $agreedTreatmentData = $treatment->agreedTreatments->map(function ($item) {
                return [
                    'treatment_item_id' => $item->id,
                    'name' => $item->name,
                    'chart_data' => $item->pivot->dental_chart_selections, // <--- CORRECTED: ACCESS PIVOT DATA
                ];
            })->toArray();

            return [
                'id' => $treatment->id,
                'dn_appointment_id' => $treatment->dn_appointment_id,
                'type' => $treatment->type,
                'content' => $treatment->content,

                // 3. Simple dental chart data for non-TP sections
                'dental_chart_data' => $treatment->dental_chart_data,

                // 4. Detailed data for Treatment Plan (TP) sections
                'recommended_treatment_data' => $recommendedTreatmentData,
                'agreed_treatment_data' => $agreedTreatmentData,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'treatments' => $formattedTreatments,
                'count' => $treatments->count()
            ]
        ]);

    } catch (\Exception $e) {
        \Log::error('Error fetching treatments: ' . $e->getMessage(), [
            'appointment_id' => $appointmentId,
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Error fetching treatments: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * Alternative method if you want to include regitem details
     */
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