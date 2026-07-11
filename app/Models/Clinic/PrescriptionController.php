<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic\Prescription;
use Illuminate\Http\Request;
use App\Models\Clinic\{LabRequest,DN_Appointment};

class PrescriptionController extends Controller
{
    /**
     * Store a newly created prescription
     */
public function store(Request $request)
{
    $request->validate([
        'prescrioptionapptointid' => 'required|exists:dn_appointments,id',
        'medications' => 'required|array|min:1',
        'medications.*.name' => 'required|string',
    ]);

    // If you want to replace existing ones on edit, you can delete first:
    // Prescription::where('dn_appointment_id', $request->prescrioptionapptointid)->delete();

    foreach ($request->medications as $med) {
        Prescription::create([
            'dn_appointment_id' => $request->prescrioptionapptointid,
            'medication'        => $med['name'],
            'dosage'            => $med['dosage'],
            'af'                => $med['af'],
            'ra'                => $med['ra'],
            'remark'            => $med['remark'] ?? '',
        ]);
    }

    return response()->json(['success' => true, 'message' => 'Prescriptions saved successfully.']);
}

public function update(Request $request, $id)
{
    // Note: Since the form uses medications[0][name], we grab the first index
    $data = $request->medications[0];

    $prescription = Prescription::findOrFail($id);
    $prescription->update([
        'medication' => $data['name'],
        'dosage'     => $data['dosage'],
        'af'         => $data['af'],
        'ra'         => $data['ra'],
        'remark'     => $data['remark'],
    ]);

    return response()->json(['success' => true]);
}

public function show($id)
{
    $prescription = Prescription::with('appointment:id,appointment_no')->find($id);

    if (!$prescription) {
        return response()->json([
            'success' => false,
            'message' => 'Prescription not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $prescription
    ]);
}

    public function getByAppointment($appointmentId)
{
    $appointment = \App\Models\Clinic\DN_Appointment::find($appointmentId);

    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }

    // 1. Determine target IDs and capture Case Number
    $case = $appointment->cases()->first();
    $caseNo = $case ? $case->case_no : 'N/A';

    // Get all appointment IDs linked to the same case, or just the current one
    $targetAppointmentIds = $case
        ? $case->dn_appointments()->pluck('dn_appointments.id')->toArray()
        : [$appointmentId];

    // 2. Fetch Prescriptions
    $requests = Prescription::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->with('appointment:id,appointment_no')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($item) use ($caseNo) {
            // Transform the item for DataTables
            return [
                'id'                => $item->id,
                'case_no'           => $caseNo,
                'appointment_no'    => $item->appointment->appointment_no ?? 'N/A',
                'medication'        => $item->medication,
                'dosage'            => $item->dosage,
                'af'                => $item->af,
                'ra'                => $item->ra,
                'remark'            => $item->remark,
                'status'            => $item->status, // Use a helper here if you need badges
                'created_at'        => $item->created_at->format('Y-m-d H:i')
            ];
        });

    return datatables()->of($requests)->addIndexColumn()->make(true);
}

function getSinglePrescription($id)
{

    $prescription = Prescription::with('appointment:id,appointment_no')->find($id);

    if (!$prescription) {
        return response()->json(['success' => false, 'message' => 'Prescription not found.'], 404);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $prescription->id,
            'case_no' => $prescription->appointment ? $prescription->appointment->case ? $prescription->appointment->case->case_no : 'N/A' : 'N/A',
            'appointment_no' => $prescription->appointment ? $prescription->appointment->appointment_no : 'N/A',
            'medication' => $prescription->medication,
            'dosage' => $prescription->dosage,
            'af' => $prescription->af,
            'ra' => $prescription->ra,
            'remark' => $prescription->remark,
            'status' => $prescription->status,
        ]
    ]);

}

public function changeStatus(Request $request)
{
    $prescription = Prescription::findOrFail($request->id);
    $prescription->status = $request->status;
    $prescription->save();

    return response()->json(['success' => true]);
}

}
