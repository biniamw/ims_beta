<?php
namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic\{DN_Appointment,DN_Queue,DentalCase,DN_QueueSequence,DN_QueueSequenceHistory};
use App\Models\{actions,employe};
use Illuminate\Http\Request;
use App\Http\Requests\AppointmentCheckinRequest;
use App\Traits\BroadcastsUpdates;
use Carbon\Carbon;
use DB;
use Yajra\DataTables\Facades\DataTables;

class DNQueueController extends Controller
{
    use BroadcastsUpdates;
/**
 * Saves a Queue record and updates Appointment status.
 * Handles Priority numbering (P1, P2) vs Standard (1, 2).
 */
public function saveQueue(AppointmentCheckinRequest $request, $apptID)
{
    DB::beginTransaction();
    try {
        $appt = DN_Appointment::findOrFail($apptID);
        $queueType = (int) $request->queue_for;
        $isPriority = (int) $request->is_priority;
        $today = now()->toDateString();
        $currentUserId = auth()->id();

        // 1. Update Appointment Attributes
        $reNumber = ($appt->is_priority != $isPriority);
        $appt->fill($request->only(['assigned_nurse', 'nurse_room_no', 'assigned_doctor', 'doctor_room_no', 'is_priority', 'checking_type']));

        // 2. Determine Physician, Room & Queue Status
        $isTriage = ($queueType === (int)config('dn_constants.queue_for_triage'));
        $isConsultation = ($queueType === (int)config('dn_constants.queue_for_consultation'));

        $assignedPhysician = $isTriage ? 10 : ($appt->assigned_doctor ?: $appt->assigned_nurse);
        $physicianRoomNo = $appt->doctor_room_no ?: $appt->nurse_room_no;

        // Map questatus conditionally based on the queue type
        $questatus = match(true) {
            $isTriage       => config('dn_constants.queue_checkin_for_triage_status'),
            $isConsultation => config('dn_constants.queue_for_consultation'),
            default         => config('dn_constants.in_chair_queue_for_treatment_status'),
        };

        // 3. Prepare Data & Logs
        $physician = employe::find($assignedPhysician);
        $nurseName = $physician?->Name ?? 'Unknown';
        $nrsMemo = "<b>Assigned:</b> $nurseName<br><b>Memo:</b> " . ($request->remark ?? 'None');

        $pairs = [
            'appointment_id'  => $apptID,
            'patient_id'      => $appt->patient_id,
            'check_in_time'   => now(),
            'assigned_doctor' => $assignedPhysician,
            'doctor_room_no'  => $physicianRoomNo,
            'queue_for'       => $queueType,
            'remark'          => $request->remark,
        ];

        // 4. Queue ID Generation
        $queOld = DN_Queue::where('appointment_id', $apptID)->first();

        if (!$queOld) {
            $pairs['status'] = $questatus;
            $pairs['queue_id'] = $this->generateFormattedId('DN_Queue', 'dn_queue_id_prefix');
        }

        // =======================================================================
        // PREPARE POOLED QUEUE TYPES FOR SEQUENCE LOOKUPS
        // =======================================================================
        $consultationType = config('dn_constants.queue_for_consultation');
        $treatmentType    = config('dn_constants.queue_for_treatment');

        if (in_array($queueType, [$consultationType, $treatmentType])) {
            $pooledQueueTypes = [$consultationType, $treatmentType];
        } else {
            $pooledQueueTypes = [$queueType];
        }

        // 5. Sequence Numbering Logic
        if (!$queOld || $reNumber) {
            // Find existing sequence record within the pool first
            $sequence = DN_QueueSequence::where('date', $today)
                ->where('doctor_id', $assignedPhysician)
                ->where('patient_id', $appt->patient_id)
                ->whereIn('queue_for', $pooledQueueTypes)
                ->first();

            if (!$sequence) {
                $sequence = DN_QueueSequence::create([
                    'date'        => $today,
                    'doctor_id'   => $assignedPhysician,
                    'patient_id'  => $appt->patient_id,
                    'is_priority' => $isPriority,
                    'queue_for'   => $queueType,
                    'last_number' => 0,
                ]);
            }

            if ($sequence->last_number == 0) {
                $max = DN_QueueSequence::where('date', $today)
                        ->whereIn('queue_for', $pooledQueueTypes)
                        ->when(!$isTriage, fn($q) => $q->where('doctor_id', $assignedPhysician))
                        ->max('last_number');

                $nextNo = ($max ?? 0) + 1;
                $sequence->update(['last_number' => $nextNo]);
            } else {
                $nextNo = $sequence->last_number;
            }

            DN_QueueSequenceHistory::create([
                'appointment_id' => $apptID,
                'date'           => $today,
                'doctor_id'      => $assignedPhysician,
                'assign_to'      => $assignedPhysician,
                'patient_id'     => $appt->patient_id,
                'queue_for'      => $queueType,
                'status'         => $questatus,
                'last_number'    => $nextNo,
                'is_priority'    => $isPriority,
                'action_by'      => $currentUserId,
            ]);

            // Determine Prefix
            $prefix = match(true) {
                $isConsultation => 'C',
                ($isPriority == (int)config('dn_constants.emergency_checking_type')) => 'E',
                ($isPriority == (int)config('dn_constants.priority_checking_type'))  => 'P',
                default => ''
            };

            $pairs['queue_no'] = $prefix . $nextNo;
        }

        $rec = DN_Queue::updateOrCreate(['id' => $queOld?->id ?? 0], $pairs);

        // 6. Action Logs
        $this->logActions($rec, $appt, $nrsMemo, $queueType);

        // 7. Case Management
        if ($queueType === (int)config('dn_constants.queue_for_treatment')) {
            $this->ensureDentalCaseExists($appt, $assignedPhysician);
        }

        // 8. Final Status Update
        $appt->status = $this->determineNewStatus($appt, $queueType);
        $appt->save();

        DB::commit();
        $this->broadcastUpdate($appt, "checkin", 'appointment');

        return response()->json([
            'success'   => true,
            'data'      => $rec,
            'nurseName' => $nurseName,
            'nrsMemo'   => $nrsMemo
        ]);

    } catch (\Throwable $th) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
    }
}
private function generateFormattedId($modelClass, $prefixConfig, $where = [])
{
    $fullClass = "App\\Models\\Clinic\\$modelClass"; // Adjust namespace as needed
    $count = $fullClass::when(!empty($where), fn($q) => $q->where($where))->count();
    return config("dn_constants.$prefixConfig") . $fullClass::formatID($count + 1) . '/' . config('dn_constants.curr_fiscal_year_code');
}
private function determineNewStatus($appt, $queueType)
{
    return match ((int)$queueType) {
        (int)config('dn_constants.queue_for_consultation') => config('dn_constants.consult_checked_in_appointment_status'),
        (int)config('dn_constants.queue_for_triage')       => config('dn_constants.triage_checked_in_appointment_status'),
        (int)config('dn_constants.queue_for_treatment')    => config('dn_constants.checked_in_appointment_status'),
        default                                            => $appt->forConsultancy
            ? config('dn_constants.consult_checked_in_appointment_status')
            : $appt->status,
    };
}
private function ensureDentalCaseExists($appt, $doctorId)
{
    $appt->istreatment = 1;
    if (!$appt->cases()->exists()) {
        $case = DentalCase::create([
            'dn_appointment_id' => $appt->id,
            'dn_patient_id' => $appt->patient_id,
            'doctor_id' => $doctorId,
            'case_no' => $this->generateFormattedId('DentalCase', 'case_prefix'),
            'title' => 'Initial Case: ' . $appt->appointment_no,
            'start_date' => now(),
            'status' => config('dn_constants.active_case_status'),
        ]);
        $appt->cases()->attach($case->id, ['title' => 'Initial Case Opening', 'description' => 'Auto-created']);
        $appt->havecase = 1;
        $appt->case_id = $case->id;
    }
}
private function logActions($rec, $appt, $nrsMemo, $queueType)
{
    $addisTime = now()->setTimezone('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A');
    $queueForWord = config('dn_options.queue_for.' . $queueType);
    //$userId = auth()->id();
    $userId = Auth()->user()->id;

    // Batch insert into actions table
    \App\Models\actions::insert([
        [
            'user_id'    => $userId,
            'pageid'     => $rec->id,
            'pagename'   => "queue",
            'action'     => "Check-In for " . $queueForWord,
            'status'     => "CheckIn",
            'time'       => $addisTime,
            'reason'     => null,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'user_id'    => $userId,
            'pageid'     => $appt->id,
            'pagename'   => "appointment",
            'action'     => "Check-In for " . $queueForWord,
            'status'     => "CheckIn",
            'time'       => $addisTime,
            'reason'     => $nrsMemo,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
}
public function getListQueueData(Request $request)
{
    $queueForOptions = config('dn_options.queue_for');
    $statusOptions = config('dn_options.queue_status');
    // 🌟 Eager load 'appointment' and its nested 'patient' relation directly
    $query = DN_Queue::with([
        'appointment:id,appointment_no,patient_id',
        'appointment.patient:id,patient_id,first_name,middle_name,last_name,phone_no1,phone_no2',
        'doctor:id,name'
    ])
    ->select([
        'dn_queues.id',
        'dn_queues.queue_id',
        'dn_queues.queue_no',
        'dn_queues.patient_id',
        'dn_queues.appointment_id',
        'dn_queues.check_in_time',
        'dn_queues.assigned_doctor',
        'dn_queues.queue_for',
        'dn_queues.status',
        'dn_queues.created_at',
        'dn_queues.updated_at'
    ])
    ->whereDate('dn_queues.created_at', \Carbon\Carbon::today()->toDateString());

    $listques = $query->orderBy('dn_queues.id', 'ASC')
        ->get()
        ->map(function ($item) use ($queueForOptions, $statusOptions) {
            // Map configuration key options definitions
            $item->queue_for_text = $queueForOptions[$item->queue_for] ?? 'N/A';
            $item->status_text = $item->status == 0 ? 'New' : ($statusOptions[$item->status] ?? 'N/A');
            $item->updated_time = $item->updated_at ? $item->updated_at->format('H:i:s A') : 'N/A';
            // 🌟 Access patient properties safely through the appointment path
            $appointment = $item->appointment;
            $p = $appointment ? $appointment->patient : null;
            if ($p) {
                $patientSystemId = $p->patient_id ?? 'N/A';
                $patientFullName = trim("{$p->first_name} {$p->middle_name} {$p->last_name}");
                $phoneArr = array_filter([$p->phone_no1, $p->phone_no2]);
                $phones = !empty($phoneArr) ? implode(' | ', $phoneArr) : 'N/A';
                $item->patient_display = "
                    <div class='text-muted d-block'>ID:{$patientSystemId}</div>
                    <small class='font-weight-bold'>{$patientFullName}</small>
                    <small class='text-secondary d-block'><i class='fas fa-phone-alt font-small-2 mr-25'></i>{$phones}</small>
                ";
                $item->phones = !empty($phoneArr) ? implode(' ', $phoneArr) : 'N/A';
            } else {
                $item->patient_system_id = 'N/A';
                $item->patientName = 'N/A';
                $item->phones = 'N/A';
                $item->patient_display = '<span class="text-danger">No Patient Profile found via Appointment</span>';
            }
            $item->doctorname = $item->doctor->name ?? 'N/A';
            return $item;
        });

    return datatables()->of($listques)
        ->addIndexColumn()
        ->rawColumns(['patient_display'])
        ->toJson();
}

public function getQueueData(Request $request)
{
    $queueForOptions = config('dn_options.queue_for');
    $priority = config('dn_options.radio_graphy_priority');
    $statusOptions = config('dn_options.sequence_status');

    // Use table name prefix to completely avoid ambiguity
    $query = DN_QueueSequence::with([
        // Added patient_id here so it's accessible inside your map closure
        'patient:id,patient_id,first_name,middle_name,last_name,phone_no1,phone_no2',
        'doctor:id,name',
        'assigned_doctor:id,name'
    ])
    ->select([
        'dn_queue_sequences.id',
        'dn_queue_sequences.date',
        'dn_queue_sequences.doctor_id',
        'dn_queue_sequences.assign_to',
        'dn_queue_sequences.patient_id',
        'dn_queue_sequences.is_priority',
        'dn_queue_sequences.queue_for',
        'dn_queue_sequences.last_number',
        'dn_queue_sequences.status',
        'dn_queue_sequences.created_at',
        'dn_queue_sequences.updated_at'
    ])
    ->where('dn_queue_sequences.date', now()->toDateString());

    $listques = $query->orderBy('id', 'ASC')
        ->get()
        ->map(function ($item) use ($priority, $queueForOptions, $statusOptions) {
            // Map Constants & Status Text Descriptions
            $item->priority_text = $priority[$item->is_priority] ?? 'N/A';
            $item->queue_for_text = $queueForOptions[$item->queue_for] ?? 'N/A';
            $item->status_text = $item->status == 0 ? 'New' : ($statusOptions[$item->status] ?? 'N/A');

            // Convert updated_at timestamp directly into an easy-to-read Time Format
            // 🌟 'H:i:s' provides 24-hour time with seconds (e.g., 15:45:23)
            $item->updated_time = $item->updated_at ? $item->updated_at->format('H:i:s') : 'N/A';

            // Concatenate Patient Name, IDs and Contact Numbers
            $p = $item->patient;
            if ($p) {
                // Safely maps the verified Patient ID attribute
                $patientSystemId = $p->patient_id ?? 'N/A';
                $patientFullName = trim("{$p->first_name} {$p->middle_name} {$p->last_name}");
                $phoneArr = array_filter([$p->phone_no1, $p->phone_no2]);
                $phones = !empty($phoneArr) ? implode(' | ', $phoneArr) : 'N/A';
                $item->patient_display = "
                    <div class='text-muted d-block'>ID:{$patientSystemId}</div>
                    <small class='font-weight-bold'> {$patientFullName}</small>
                    <small class='text-secondary d-block'><i class='fas fa-phone-alt font-small-2 mr-25'></i>{$phones}</small>
                ";

                $phoneArr = array_filter([$p->phone_no1, $p->phone_no2]);
                $item->phones = !empty($phoneArr) ? implode(' ', $phoneArr) : 'N/A';
            } else {
                $item->patient_system_id = 'N/A';
                $item->patientName = 'N/A';
                $item->phones = 'N/A';
                $item->patient_display = '<span class="text-danger">N/A</span>';
            }

            // Map Doctor Records
            $doctors = $item->doctor;
            $asigned_doctor= $item->assigned_doctor;
            $item->assigned_doctor_name = $asigned_doctor->name ?? 'N/A';
            $item->doctorname = $doctors->name ?? 'N/A';

            return $item;
        });

    return datatables()->of($listques)
    ->addIndexColumn()
    ->rawColumns(['patient_display']) // 🌟 Tells Yajra not to escape the HTML elements
    ->toJson();
}

public function getPatientQueueHistoryData(Request $request)
{
    $patientId = $request->input('patient_id');
    $appointmentId = $request->input('appointment_id');

    if (!$patientId) {
        return response()->json(['error' => 'Patient ID is required'], 400);
    }

    $queueForOptions = config('dn_options.queue_for');
    $priorityOptions = config('dn_options.radio_graphy_priority');
    $statusOptions = config('dn_options.sequence_status');
    $today = \Carbon\Carbon::today()->toDateString();

    // 1. Build Query with eager loading relationships
    $query = DN_QueueSequenceHistory::with([
        'patient:id,patient_id,first_name,middle_name,last_name,phone_no1,phone_no2',
        'doctor:id,name',
        'assigned_doctor:id,name'
    ])
    ->select([
        'dn_queue_sequence_history.id',
        'dn_queue_sequence_history.appointment_id',
        'dn_queue_sequence_history.date',
        'dn_queue_sequence_history.doctor_id',
        'dn_queue_sequence_history.assign_to',
        'dn_queue_sequence_history.patient_id',
        'dn_queue_sequence_history.is_priority',
        'dn_queue_sequence_history.queue_for',
        'dn_queue_sequence_history.last_number',
        'dn_queue_sequence_history.status',
        'dn_queue_sequence_history.created_at',
        'dn_queue_sequence_history.updated_at'
    ])
    ->where('dn_queue_sequence_history.patient_id', $patientId);

    if ($appointmentId) {
        $query->where('dn_queue_sequence_history.appointment_id', $appointmentId);
    } else {
        $query->where('dn_queue_sequence_history.date', $today);
    }

    $sequences = $query->orderBy('dn_queue_sequence_history.id', 'DESC')
        ->get()
        ->map(function ($item) use ($priorityOptions, $queueForOptions, $statusOptions) {

            // Map Text representations
            $item->priority_text = $priorityOptions[$item->is_priority] ?? 'N/A';
            $item->queue_for_text = $queueForOptions[$item->queue_for] ?? 'N/A';

            // Check if status is a config integer constant or a direct fallback string
            if (is_numeric($item->status)) {
                $baseStatus = $item->status == 0 ? 'New' : ($statusOptions[$item->status] ?? 'N/A');
            } else {
                $baseStatus = $item->status;
            }

            // Fetch Doctor names beforehand
            $item->doctorname = $item->doctor->name ?? 'Unassigned Physician';
            $item->assigned_doctor_name = $item->assigned_doctor->name ?? 'N/A';

            // 🌟 CHECK: If status matches "Triage Requested"
            $isTriageRequested = (
                strcasecmp($baseStatus, 'Triage Requested') === 0 ||
                (int)$item->status === (int)config('dn_constants.triage_requested_queue_status')
            );

            if ($isTriageRequested) {
                // 🌟 Uses the pre-loaded doctor relationship name (e.g., Dr. Emebet)
                $item->status_text = "{$baseStatus} (By. {$item->doctorname})";
            } else {
                // Robust matching logic for transfer targets
                $isTargetStatus = (
                    strcasecmp($baseStatus, 'Send To Treatment') === 0 ||
                    strcasecmp($baseStatus, 'Assigned') === 0 ||
                    (int)$item->status === (int)config('dn_constants.queue_send_to_for_treatment_status') ||
                    (int)$item->status === (int)config('dn_constants.queue_assigned_treatment_queue_status')
                );

                if ($isTargetStatus && !empty($item->assigned_doctor_name) && $item->assigned_doctor_name !== 'N/A') {
                    $item->status_text = "{$baseStatus} (To : {$item->assigned_doctor_name})";
                } else {
                    $item->status_text = $baseStatus;
                }
            }

            // Map time from created_at
            $item->updated_time = $item->created_at ? $item->created_at->format('h:i:s A') : 'N/A';

            // Patient display configuration block
            $p = $item->patient;
            if ($p) {
                $patientSystemId = $p->patient_id ?? 'N/A';
                $patientFullName = trim("{$p->first_name} {$p->middle_name} {$p->last_name}");

                $item->patient_display = "
                    <div class='text-muted d-block'>ID:{$patientSystemId}</div>
                    <small class='font-weight-bold'>{$patientFullName}</small>
                ";
            } else {
                $item->patient_display = '<span class="text-danger">N/A</span>';
            }

            return $item;
        });

    return datatables()->of($sequences)
        ->addIndexColumn()
        ->rawColumns(['patient_display'])
        ->toJson();
}


}
