<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic\Prescription;
use Illuminate\Http\Request;
use App\Models\Clinic\{DN_Appointment,PrescriptionItem,DentalCase};
use App\Models\Regitem;
use DB;
use Carbon\Carbon;
use App\Traits\BroadcastsUpdates;

class PrescriptionController extends Controller
{
    /**
     * Store a newly created prescription
     */
    use BroadcastsUpdates;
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
public function syncByAppointment(Request $request, $appointmentId)
{
    return DB::transaction(function () use ($request, $appointmentId) {

        // 1. Determine if we are updating or creating
        $prescriptionId = $request->prescription_id;
        $prescription = Prescription::find($prescriptionId);

        // 2. Handle DocNo Generation
        if (!$prescription) {
            // Generate new DocNo only if the record doesn't exist yet
            $count = Prescription::count();
            $nextNum = Prescription::formatID($count + 1);

            $docNo = config('dn_constants.prescription_code_prefix')
                    . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');
        } else {
            // Keep existing DocNo if updating
            $docNo = $prescription->docno;
        }

        // 3. Create or Update using the ID (Including the new dx column)
        $prescription = Prescription::updateOrCreate(
            ['id' => $prescriptionId], // Search by Primary Key
            [
                'dn_appointment_id' => $appointmentId,
                'docno'             => $docNo,
                'dx'                => $request->dx, // Stores the diagnosis text layout
                'status'            => config('dn_constants.draft_prescription_status'),
            ]
        );

        // 4. Sync Children (Delete then Re-create)
        $prescription->items()->delete();
        if ($request->has('medications')) {
            foreach ($request->medications as $data) {
                if (!empty($data['item_id'])) {
                    $regItem = Regitem::find($data['item_id']);

                    $prescription->items()->create([
                        'regitem_id' => $data['item_id'],
                        'medication' => $regItem ? $regItem->Name : 'Unknown',
                        'dosage'     => $data['dosage'] ?? null,
                        'af'         => $data['af'] ?? null,
                        'ra'         => $data['ra'] ?? null,
                        'remarks'    => $data['remark'] ?? null,
                        'duration'   => $data['duration'] ?? null,
                    ]);
                }
            }
        }

        // Determine the action type and status message
        $isUpdate = !empty($prescriptionId);
        $actionType = $isUpdate ? 'Edited' : 'Created';
        $statusMessage = $isUpdate ? 'Edited' : 'Created';

        // Execute the log
        $this->logAction($prescription->id, 'Prescription', $actionType, $actionType, $statusMessage);
        $prescription->load('appointment');
        $this->broadcastUpdate($prescription, $actionType, 'prescription');

        return response()->json([
            'status'              => 'success',
            'message'             => 'Prescription saved successfully.',
            'prescription'        => $prescription,
            'doc_no'              => $prescription->docno,
            'prescription_id'     => $prescription->id,
            'prescription_status' => $prescription->status,
            'appointment_id'      => $prescription->dn_appointment_id,
            'action'              => $actionType,
        ]);
    });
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
    // 1. Load appointment with relationships
    $appointment = \App\Models\Clinic\DN_Appointment::with(['patient', 'doctor'])->find($appointmentId);
    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }
    // 2. Format Patient and Doctor Names
    $patientName = $appointment->patient
        ? trim(implode(' ', array_filter([
            $appointment->patient->first_name,
            $appointment->patient->middle_name,
            $appointment->patient->last_name
        ])))
        : 'N/A';
    $doctorName = $appointment->doctor->Name ?? 'N/A';
    // 3. Build the Case Map for all patient appointments
    $patientCases = DentalCase::where('dn_patient_id', $appointment->patient_id)->get();
    // This creates an array: [appointment_id => case_no]
    $caseMap = $patientCases->pluck('case_no', 'dn_appointment_id')->toArray();
    // 4. Collect target Appointment IDs (History + Current)
    $targetAppointmentIds = array_unique(array_merge(
        array_keys($caseMap),
        [(int)$appointmentId]
    ));
    // 5. Fetch Prescriptions
    $requests = Prescription::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->with(['appointment:id,appointment_no'])
        ->orderBy('created_at', 'desc')
        ->get()
        // FIX: Added $caseMap to the 'use' statement
        ->map(function($item) use ($caseMap, $patientName, $doctorName) {
            return [
                'id'             => $item->id,
                'case_no'        => $caseMap[$item->dn_appointment_id] ?? 'N/A',
                'patient_name'   => $patientName,
                'doctor_name'    => $doctorName,
                'doc_no'         => $item->docno,
                'appointment_no' => $item->appointment->appointment_no ?? 'N/A',
                'appointment_id' => $item->dn_appointment_id,
                'status'         => $item->status,
                'created_at'     => $item->created_at ? $item->created_at->format('Y-m-d H:i') : 'N/A'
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
            'duration' => $prescription->duration,
            'status' => $prescription->status,
        ]
    ]);

}

public function changeStatus(Request $request)
{
    // 1. Validate the request
    $request->validate([
        'id' => 'required|exists:prescriptions,id',
        'status' => 'required|integer'
    ]);
    return DB::transaction(function () use ($request) {
        $prescription = Prescription::with('appointment')->findOrFail($request->id);
        $action='';
        $statusText='';
        $logMessage = '';
        // 2. Map status codes to readable text for the log
        $statusLabels = [
            config('dn_constants.draft_prescription_status')    => 'Draft',
            config('dn_constants.verified_prescription_status') => 'Verified',
            config('dn_constants.cancelled_prescription_status') => 'Cancelled',
            config('dn_constants.void_prescription_status') => 'Voided',

        ];
        $oldStatus = $statusLabels[$prescription->status] ?? 'Unknown';
        $newStatus = $statusLabels[$request->status] ?? 'Unknown';
        // 3. Update the Prescription

        if($request->status == config('dn_constants.verified_prescription_status')) {
            $action = 'Verified';
            $statusText = 'Verify';
            $logMessage = 'Prescription verified successfully.';
            $assignedstatus = config('dn_constants.verified_prescription_status');
        } elseif($request->status == config('dn_constants.cancelled_prescription_status')) {
            $action = 'Cancelled';
            $statusText = 'Cancel';
            $logMessage = 'Prescription cancelled successfully.';
            $assignedstatus = config('dn_constants.cancelled_prescription_status');
        }
            else if($request->status == config('dn_constants.draft_prescription_status')) {
                $action = 'Back to draft';
                $statusText = 'Back';
                $logMessage = 'Prescription status set to Draft.';
                $assignedstatus = config('dn_constants.draft_prescription_status');
            }
            else if($request->status == config('dn_constants.void_prescription_status')) {
                $action = 'Voided';
                $statusText = 'Void';
                $logMessage = 'Prescription voided successfully.';
                $prescription->temp_status = $prescription->status;
                $assignedstatus = config('dn_constants.void_prescription_status');
            }
            else if($request->status == config('dn_constants.undo_prescription_status')) {
                $action = 'Undo Void';
                $statusText = 'Undo';
                $logMessage = 'Prescription void action undone successfully.';
                $assignedstatus = $prescription->temp_status;
                $prescription->temp_status = null;
            }
        else {
            $assignedstatus = $request->status;
            $action = 'Status Changed';
            $logMessage = "Prescription status changed to {$newStatus}.";
        }


        // 4. Log the specific action
        $logMessage = "Changed status from [{$oldStatus}] to [{$newStatus}]";

        if ($request->filled('reason')) {
            $logMessage = $request->reason;
        }
        $prescription->status = $assignedstatus;
        $prescription->save();
        $this->broadcastUpdate($prescription, $statusText, 'prescription');
        $this->logAction($prescription->id,'Prescription',$action,$statusText,$logMessage);
        return response()->json([
            'success' => true,
            'message' => "Prescription status updated to {$newStatus}.",
            'prescription' => $prescription,
        ]);
    });
}

public function getItemsByPrescription($prescriptionId)
{
    // 1. Fetch the Prescription Header and its log actions
    $prescription = Prescription::findOrFail($prescriptionId);
    $logActions = $prescription->actions(); // This is the HTML for your logs
    // 2. Fetch the Items with eager loading
    $items = PrescriptionItem::where('prescription_id', $prescriptionId)
        ->with('regitem')
        ->get()
        ->map(function($item) {
            return [
                'id'             => $item->id,
                'appointment_id' => $item->prescription->dn_appointment_id ?? null,
                'item_id'       => $item->regitem_id,
                'medication'     => $item->medication,
                'name'           => $item->regitem->Name ?? 'N/A',
                'code'           => $item->regitem->Code ?? 'N/A',
                'dosage'         => $item->dosage,
                'af'             => $item->af,
                'ra'             => $item->ra,
                'remarks'        => $item->remarks,
                'duration'       => $item->duration
            ];
        });
    // 3. Return DataTables with the Log in the "metadata" section (with)
    return datatables()->of($items)
        ->addIndexColumn()
        ->with([
            'prescription' => $prescription,
            'log_html'     => $logActions,
        ])
        ->make(true);
}

public function print($id)
{
    $prescription = Prescription::with([
        'items.regitem',
        'appointment.patient',
        'appointment.doctor',
        'appointment.dentalcases'
    ])->findOrFail($id);

    $due_date = Carbon::now()->addDays(7)->format('Y-m-d');

    // Safe fallbacks mapping
    $formattedData = [
        'patient_name' => $prescription->appointment?->patient?->name ?? 'N/A',
        'doctor_name'  => $prescription->appointment?->doctor?->name ?? 'N/A',
        // Get the case_no from the first DentalCase in the collection safely
        'case_no'      => $prescription->appointment?->dentalcases?->first()?->case_no ?? 'N/A',
    ];

    $data = [
        'prescription'  => $prescription,
        'formattedData' => $formattedData,
        'due_date'      => $due_date,
    ];

    $mpdf = new \Mpdf\Mpdf([
        'margin_left'          => 0,
        'margin_right'         => 0,
        'margin_top'           => 32,
        'margin_bottom'        => 0,
        'margin_header'        => 0,
        'margin_footer'        => 0,
        'setAutoBottomMargin'  => 'pad',
        'orientation'          => 'P',
    ]);

    $html = \View::make('dn_patient.print_prescription', $data)->render();

    $mpdf->SetTitle("Prescription - {$prescription->docno}");
    $mpdf->SetAuthor("Designed By RAK Computer Technology");
    $mpdf->SetWatermarkText('Prescription verified');
    $mpdf->showWatermarkText = true;

    $mpdf->WriteHTML($html);
    return $mpdf->Output("Prescription-{$prescription->docno}.pdf", 'I');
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
