<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DN_Appointment;
use App\Models\DN_Queue;
use App\Models\actions;
use App\Models\employe;
use Illuminate\Http\Request;
use App\Http\Requests\AppointmentCheckinRequest;
use App\Traits\BroadcastsUpdates;
use Carbon\Carbon;

class DNQueueController extends Controller
{
    use BroadcastsUpdates;
    public function saveQueue(AppointmentCheckinRequest $request, $apptID)
    {
        try {
            $appt = DN_Appointment::find($apptID);
            $appt->assigned_nurse = $request->assigned_nurse;
            $appt->nurse_room_no = $request->nurse_room_no;
            $appt->assigned_doctor = $request->assigned_doctor;
            $appt->doctor_room_no = $request->doctor_room_no;
            if ($appt->is_priority != $request->is_priority) {
                $reNumber = true;
            }
            $appt->is_priority = false;
            if ($request->is_priority) {
                $appt->is_priority = true;
            }
            $assignedPhysician = $appt->assigned_doctor ? $appt->assigned_doctor : $appt->assigned_nurse;
            $physicianRoomNo = $appt->doctor_room_no ? $appt->doctor_room_no : $appt->nurse_room_no;
            $pairs = [
                'appointment_id' => $apptID,
                'check_in_time' => now(),
                'assigned_doctor' => $assignedPhysician,
                'doctor_room_no' => $physicianRoomNo,
                'queue_for' => $request->queue_for,
                'remark' => $appt->remark,
            ];
            $nurseName = employe::find($request->assigned_nurse ?? $request->assigned_doctor)?->Name;
            $nrsMemo = "<br><b class='text-muted'><u>Assigned to: </u></b>" . ($nurseName ?? '');
            $nrsMemo .= "<br><b class='text-muted'><u>Memo: </u></b>" . $request->remark;
            $qid = 0;
            $queOld = DN_Queue::where('appointment_id', '=', $apptID)
                                ->whereDate('created_at', '=', date('Y-m-d'))
                                ->first();
            if($appt->forConsultancy && is_null($appt->patient_id)){
                // Count only consultancy appointments (where is_consultancy = 1 OR patient_id is null)
                $count = DN_Appointment::where('forConsultancy', 1)->whereNotNull('patient_id')->count();
                $next = $count + 1;
                $nextNum = DN_Appointment::formatID($next);
                $PateintID = config('dn_constants.dn_consultation_id_prefix')
                    . $nextNum
                    . '/'
                    . config('dn_constants.curr_fiscal_year_code');
                $pairs['patient_id'] = $PateintID;
                $record = DN_Appointment::updateOrCreate(['id' => $apptID ], $pairs);
            }
            // if check-in is new $reNumber
            if (empty($queOld)) {
                $pairs['status'] = config('dn_constants.checked_in_queue_status');
                // generate record ID
                $next = 1;
                $count = DN_Queue::all()->count();
                if ($count > 0) {
                    $next = $count + 1;
                }
                $nextNum = DN_Queue::formatID($next);
                $recordID = config('dn_constants.dn_queue_id_prefix');
                $recordID .= $nextNum;
                $recordID .= '/';
                $recordID .= config('dn_constants.curr_fiscal_year_code');
                $pairs['queue_id'] = $recordID;
            }
            else {
                $qid = $queOld->id;
            }

            if (empty($queOld) || isset($reNumber)) {
                // give queue no
                $queue_no = 1;
                if ($appt->is_priority) {
                    $queueCount = DN_Queue::whereHas('appointment', function($query) {
                                            $query->where('is_priority', '=', true);
                                        })
                                        ->whereDate('created_at', '=', date('Y-m-d'))
                                        ->count();
                    if ($queueCount > 0) {
                        $queue_no = $queueCount + 1;
                    }
                    $pairs['queue_no'] = 'P' . $queue_no;
                }
                else {
                    $queueCount = DN_Queue::whereHas('appointment', function($query) {
                                            $query->where('is_priority', '=', false);
                                        })
                                        ->whereDate('created_at', '=', date('Y-m-d'))
                                        ->count();
                    if ($queueCount > 0) {
                        $queue_no = $queueCount + 1;
                    }
                    $pairs['queue_no'] = $queue_no;
                }
            }
            // dd($pairs);
            $rec = DN_Queue::updateOrCreate(['id' => $qid], $pairs);
            $queueFor = $request->queue_for;
            $queueForWord = config('dn_options.queue_for.'.$queueFor);
            // save action log
            $findid = $rec->id;
            $userid = Auth()->user()->id;
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Check-In, for ".$queueForWord, 'status' => "CheckIn", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // checkin log
            actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Check-In, for ".$queueForWord, 'status' => "CheckIn", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $nrsMemo]);
            // change appointment status
            $appt->temp_status = $appt->status;
            $appt->checking_type = $request->checking_type;

            $requeueFor = (int) $request->queue_for;
            $appt->status = match (true) {
                // 1. Highest Priority: Consultancy with no registered patient
                (bool) $appt->forConsultancy => config('dn_constants.consult_checked_in_appointment_status'),
                // 2. Queue-based status mapping
                $requeueFor === (int)config('dn_constants.queue_for_triage') => config('dn_constants.triage_checked_in_appointment_status'),
                    // 3. Treatment Queue (Uses config value instead of '2')
                $requeueFor === (int)config('dn_constants.queue_for_treatment')  => config('dn_constants.checked_in_appointment_status'),
                // 3. Fallback
                default => $appt->status,
            };
            $appt->save();
            // $this->broadcastUpdate($rec, "checkin", 'queue');
            $this->broadcastUpdate($appt, "checkin", 'appointment');
            // response content
            $result['success'] = true;
            $result['data'] = $rec;
            $result['nurseName'] = $nurseName;
            $result['remark'] = $request->remark;
            $result['nrsMemo'] = $nrsMemo;
            $result['status'] = "Appointment checked-in successfully";
            return response()->json($result);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}