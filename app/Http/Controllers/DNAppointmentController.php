<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\actions;
use App\Models\DN_Appointment;
use App\Models\DN_medical_question;
use App\Models\DN_Patient;
use App\Models\DN_patient_medical_question;
use App\Models\DN_Queue;
use App\Models\DN_VitalSign;
use App\Models\employe;
use App\Models\Country;
use App\Models\City;
use App\Models\Subcity;
use App\Models\User;
use App\Models\Regitem;
use Illuminate\Http\Request;
use App\Http\Requests\AppointmentSaveRequest;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\BroadcastsUpdates;
// use Yajra\DataTables\Facades\DataTables;

class DNAppointmentController extends Controller
{
    use BroadcastsUpdates;
    public function appointments(Request $request)
    {
        $countries = Country::all();
        $cities = City::all();
        $subcities = Subcity::all();
        $patients = DN_Patient::where('status', '=', config('dn_constants.active_patient_status'))
                                ->where('card_status', config('dn_constants.active_card_status'))
                                ->get();
        $doctors = employe::where('Status', '=', 'Active')
        ->where('Name', 'LIKE', '%dr%')
        ->get();
        $nurses = employe::where('Status', '=', 'Active')
        ->where('Name', 'LIKE', '%nr%')
        ->get();
        $id=Auth()->user()->id;
        $user = User::find($id);

    $clinicItemsWithCategoryNames = Regitem::join('categories', 'regitems.CategoryId', '=', 'categories.id')
    ->where('categories.type', 'clinic')
    ->select(
        'regitems.id',
        'regitems.Name',
        'regitems.Code',
        'regitems.CategoryId',
        'regitems.RetailerPrice',
        'regitems.WholesellerPrice',
        'regitems.Description',
        'categories.name as category_name'
    )
    ->orderBy('categories.name')
    ->orderBy('regitems.Name')
    ->get()
    ->groupBy('category_name');   // 👈 GROUP BY CATEGORY


        // Get doctors assigned to this user
        // $doctors = employe::whereHas('taskAssignments', function ($query) use ($user) {
        //         $query->where('user_id', $user->id);
        //     })
        //     ->where('Name', 'LIKE', '%dr%')
        //     ->get(['id','Name']);
        // // Get nurses assigned to this user
        // $nurses = employe::whereHas('taskAssignments', function ($query) use ($user) {
        //         $query->where('user_id', $user->id);
        //     })
        //     ->where('Name', 'LIKE', '%nr%')
        //     ->get(['id','Name']);
        // --
        $scheduledCount = DN_Appointment::where('status', '=', config('dn_constants.scheduled_appointment_status'))->count();
        $rescheduledCount = DN_Appointment::where('status', '=', config('dn_constants.rescheduled_appointment_status'))->count();
        $checkedinCount = DN_Appointment::where('status', '=', config('dn_constants.checked_in_appointment_status'))->count();
        $expiredCount = DN_Appointment::where('status', '=', config('dn_constants.expired_appointment_status'))->count();
        $incompleteCount = DN_Appointment::where('status', '=', config('dn_constants.incomplete_appointment_status'))->count();
        $completedCount = DN_Appointment::where('status', '=', config('dn_constants.completed_appointment_status'))->count();
        $summary = [
            'scheduledCount' => $scheduledCount,
            'rescheduledCount' => $rescheduledCount,
            'checkedinCount' => $checkedinCount,
            'expiredCount' => $expiredCount,
            'incompleteCount' => $incompleteCount,
            'completedCount' => $completedCount,
        ];
        // med questions
    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // $categories = DN_medical_question::select('categories.id', 'categories.Name')
    //     ->join('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
    //     ->distinct()
    //     ->get();
    // $services = DN_medical_question::select('services.id', 'services.ServiceName')
    //     ->join('services', 'dn_medical_questions.services_id', '=', 'services.id')
    //     ->distinct()
    //     ->get();

        $caseStatement = 'CASE dn_medical_questions.language ';
    $languages = config('dn_options.med_quest_language');

    foreach ($languages as $key => $value) {
    $caseStatement .= "WHEN $key THEN '$value' ";
    }
    $caseStatement .= "ELSE 'Unknown' END";

    // Get services with language
    $services = DB::table('dn_medical_questions')
    ->join('services', 'dn_medical_questions.services_id', '=', 'services.id')
    ->join('categories', 'services.categories_id', '=', 'categories.id')
    ->select(
        'dn_medical_questions.id as mq_id',
        'services.ServiceName',
        'services.id',
        'categories.Name as CategoryName',
        DB::raw($caseStatement . ' as language')
    )
    ->get();

    // Get categories with language (direct link)
    $categories = DB::table('dn_medical_questions')
    ->join('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
    ->select(
        'dn_medical_questions.id as mq_id',
        'categories.Name',
        'categories.id',
        DB::raw($caseStatement . ' as language')
        )
    ->get();


    // Group by Spa > Questions > Options
    $concent_raw = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
    ->leftJoin('services', 'dn_medical_questions.services_id', '=', 'services.id')
    ->leftJoin('dn_medical_question_entries', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->leftJoin(
        'dn_medical_question_options',
        'dn_medical_question_options.concet_spa_questions_id',
        '=',
        'dn_medical_question_entries.id'
    )
    ->select(
        'dn_medical_questions.id as spa_id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_questions.remark',
        'categories.Name as catName',
        'services.ServiceName as svcName',
        'dn_medical_questions.services_id',
        'statuses.StatusName as status',
        'dn_medical_question_entries.id as question_id',
        'dn_medical_question_entries.question',
        'dn_medical_question_entries.required',
        'dn_medical_question_entries.type',
        'dn_medical_question_options.name as option_name',
        'dn_medical_question_options.required as option_required'
    )
    ->where('statuses.id', 9)
    ->get();

    // First, update your query to include option_required in the question options mapping:
    $concent = $concent_raw
    ->groupBy('spa_id')
    ->map(function ($items) {
        $spa = $items->first();
        $questions = $items
        ->groupBy('question_id')
        ->map(function ($qItems) {
            $q = $qItems->first();
            return [
            'question' => $q->question,
            'required' => $q->required,
            'type' => $q->type,
            'options' => $qItems
                ->map(function ($option) {
                return [
                    'name' => $option->option_name,
                    'required' => $option->option_required,
                ];
                })
                ->filter(function ($option) {
                return !empty($option['name']);
                })
                ->unique('name')
                ->values(),
            ];
        })
        ->values();

        return [
        'id' => $spa->spa_id,
        'title' => $spa->title,
        'description' => $spa->description,
        'remark' => $spa->remark,
        'status' => $spa->status,
        'questions' => $questions,
        'category' => $spa->catName,
        'service' => $spa->svcName,
        ];
    })
    ->values();

    $device = DB::table('dn_medical_question_tablets')
    ->select('dn_medical_question_tablets.id', 'dn_medical_question_tablets.device_id', 'dn_medical_question_tablets.name', 'dn_medical_question_tablets.browser')
    ->get();
    //   --
// dd($concent);

        return view('dn_patient.appointments-list', compact('patients','doctors','nurses', 'countries', 'cities',
            'subcities',
            'summary',
            'host',
            'concent',
            'users',
            'categories',
            'services',
            'clinicItemsWithCategoryNames'
        ));
    }
    public function gridAppointments(Request $request){
    $searchValue = $request->search['value'];
    $dateFilter = $request->dateFilter ?? date('Y-m-d');
    $statusFilter = $request->statusFilter ?? '';
    $user = auth()->user();
    $hasfrontviewaccess = (bool) $user->front_view_access;
    $currentAssignments = $user->assignedTasks()->pluck('employe_id')->toArray();
    // for sorting
    $appointmentSortByStatus = $request->appointmentSortByStatus ?? 'appointment_time';
    $sortDirectionStatus = $request->appointmentSortDirectionStatus ?? 'asc';
    $appointmentSortByQueue = $request->appointmentSortByQueue ?? 'created_at';
    $sortDirectionQueue = $request->appointmentSortDirectionQueue ?? 'asc';
    try {
        // Common appointment query conditions
        $appointmentConditions = function ($query) use ($dateFilter, $statusFilter, $hasfrontviewaccess, $currentAssignments, $searchValue) {
            $query->whereDate('dn_appointments.appointment_date', $dateFilter);
            if (!empty($statusFilter)) {
                $query->where('dn_appointments.status', $statusFilter);
            }
            // Apply assignment filters if user doesn't have front view access
            if (!$hasfrontviewaccess) {
                $query->where(function($q) use ($currentAssignments) {
                    $q->whereIn('dn_appointments.assigned_nurse', $currentAssignments)
                    ->orWhereIn('dn_appointments.assigned_doctor', $currentAssignments)
                    ->orWhereNull('dn_appointments.patient_id'); // Include consultancy appointments
                });
            }
            // Search conditions for both regular and consultancy patients
            $query->where(function ($q) use ($searchValue) {
                $q->where('dn_appointments.id', 'like', '%'.$searchValue.'%')
                ->orWhere('dn_appointments.pateintname', 'like', '%'.$searchValue.'%')
                ->orWhere('dn_appointments.pateintphoneno', 'like', '%'.$searchValue.'%')
                ->orWhereHas('patient', function ($p) use ($searchValue) {
                    $p->where('first_name', 'like', '%'.$searchValue.'%')
                        ->orWhere('middle_name', 'like', '%'.$searchValue.'%')
                        ->orWhere('last_name', 'like', '%'.$searchValue.'%')
                        ->orWhere('phone_no1', 'like', '%'.$searchValue.'%')
                        ->orWhere('phone_no2', 'like', '%'.$searchValue.'%');
                });
            });
        };
        // Common appointment relationships and sorting
        $appointmentWithRelations = function ($query) use ($appointmentSortByStatus, $sortDirectionStatus, $appointmentSortByQueue, $sortDirectionQueue) {
            $query->with(['patient', 'queue'])
                ->orderBy('dn_appointments.status', $sortDirectionStatus)
                ->leftJoin('dn_queues', 'dn_appointments.id', '=', 'dn_queues.appointment_id')
                ->select('dn_appointments.*', 'dn_queues.queue_no as child_sort_value')
                ->orderByRaw('CASE WHEN dn_queues.queue_no IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('child_sort_value', $sortDirectionQueue);
        };
        // Nurses with appointments
        $nurses = employe::whereHas('nurseAppointments', $appointmentConditions)
            ->with(['nurseAppointments' => $appointmentWithRelations])
            ->where(function ($query) use ($searchValue) {
                $query->where('Name', 'like', '%'.$searchValue.'%')
                    ->orWhere('EmployeeId', 'like', '%'.$searchValue.'%');
            })
            ->get();
        // Doctors with appointments
        $doctors = employe::whereHas('doctorAppointments', $appointmentConditions)
            ->with(['doctorAppointments' => $appointmentWithRelations])
            ->where(function ($query) use ($searchValue) {
                $query->where('Name', 'like', '%'.$searchValue.'%')
                    ->orWhere('EmployeeId', 'like', '%'.$searchValue.'%');
            })
            ->get();
        // Merge both collections
        $employees = $nurses->merge($doctors);
        return datatables()->of($employees)->addIndexColumn()->toJson();
    } catch (\Throwable $th) {
        return response()->json(["error" => $th->getMessage()]);
    }
}

    public function ogridAppointments(Request $request) {
        $employees = employe::with([
            'nurseAppointments.patient',
            'nurseAppointments.latestQueue',
            'doctorAppointments.patient',
            'doctorAppointments.latestQueue'
        ]);

        if ($request->sortType === 'status') {
            $employees->each(function ($employee) {
                $employee->nurseAppointments = $employee->nurseAppointments->sortBy('appointment_status');
                $employee->doctorAppointments = $employee->doctorAppointments->sortBy('appointment_status');
            });
        }

        if ($request->sortType === 'queue') {
            $employees->each(function ($employee) {
                $employee->nurseAppointments = $employee->nurseAppointments->sortBy(function ($appt) {
                    return optional($appt->latestQueue)->queue_no;
                });
                $employee->doctorAppointments = $employee->doctorAppointments->sortBy(function ($appt) {
                    return optional($appt->latestQueue)->queue_no;
                });
            });
        }

        return datatables()->of($employees)
            ->filter(function ($query) use ($request) {
                if ($search = $request->input('search.value')) {
                    $query->where('Name', 'like', "%{$search}%")
                        ->orWhereHas('nurseAppointments', function ($q) use ($search) {
                            $q->where('status', 'like', "%{$search}%")
                                ->orWhereHas('patient', fn ($q2) =>
                                $q2->where('first_name', 'like', "%{$search}%")
                            );
                        })
                        ->orWhereHas('doctorAppointments', function ($q) use ($search) {
                            $q->where('status', 'like', "%{$search}%")
                                ->orWhereHas('patient', fn ($q2) =>
                                $q2->where('first_name', 'like', "%{$search}%")
                            );
                        });
                }
            })
            ->addColumn('appointments', function ($employee) {
                            return $employee->doctorAppointments;
// return view('dn_patient._appointment_grid', compact('employee'))->render();
            })
            ->rawColumns(['appointments']) // allow HTML
            ->make(true);
    }

public function oogridAppointments(Request $request)
{
    $search = $request->input('gridSearch');
    $sortType = $request->input('sortType');
    $dateFilter = $request->dateFilter ?? date('Y-m-d');
    $statusFilter = $request->statusFilter ?? '';

    // Step 1: Only include employees with matching doctorAppointments
    $employes = employe::whereHas('doctorAppointments', function ($query) use ($search, $dateFilter, $statusFilter) {
        $query->whereDate('appointment_date', '=', $dateFilter);
        if (!empty($statusFilter)) {
            $query->where('status', '=', $statusFilter);
        }
        $query->when($search, function ($q) use ($search, $dateFilter) {
            $q->where('appointment_no', 'LIKE', "%{$search}%")
            ->orWhereHas('patient', fn($q2) => $q2->where('first_name', 'like', "%{$search}%"));
        });
    })
    ->with(['doctorAppointments' => function ($q) use ($search, $sortType, $dateFilter, $statusFilter) {
        $q->with(['patient', 'latestQueue']);

        // Filter matching appointments again
        $q->whereDate('appointment_date', '=', $dateFilter);
        if (!empty($statusFilter)) {
            $q->where('status', '=', $statusFilter);
        }
        $q->when($search, function ($qq) use ($search, $dateFilter) {
            $qq->where('appointment_no', '=', "%{$search}%")
            ->orWhereHas('patient', fn($q2) => $q2->where('first_name', 'like', "%{$search}%"));
        });
        // Optional sorting
        $q->when($sortType === 'status', fn($q3) => $q3->orderBy('status'))
        ->when($sortType === 'queue', function ($q3) {
            $q3->with(['latestQueue' => fn($q4) => $q4->orderBy('queue_no')]);
        });
    }])
    ->when($search, fn($q5) =>
    $q5->orWhere('Name', 'LIKE', "%{$search}%")
    ->orWhere('EmployeeId', 'LIKE', "%{$search}%")
    );

    return dataTables()->of($employes)
        ->addColumn('appointments', function ($employe) {
            // return $employe->doctorAppointments;
            return view('dn_patient._appointment_grid', ['employee'=>$employe])->render();
        })
        ->rawColumns(['appointments'])
        ->make(true);
}

    public function NewgridAppointments(Request $request)
    {
        $hasfrontviewaccess = $user->hasPermissionTo('Appointment-Front-Desk-View');
        $currentAssignments = $user->assignedTasks()->pluck('employe_id')->toArray();
        $dateFilter = $request->dateFilter ?? date('Y-m-d');
        $statusFilter = $request->statusFilter ?? '';
        $sortType = $request->sortType ?? '';
        $sortDxn = $request->sortDirection ?? 'asc';
        $sortCol = 'dn_appointments.created_at';
        if ($sortType == 'status') {
            $sortCol = 'dn_appointments.status';
        }
        else if ($sortType == 'queue') {
            $sortCol = 'q.queue_no';
        }
        $appointments = Employe::select([
            'employes.id',
            'employes.EmployeeId',
            'employes.Name',
            'employes.Gender',
            'dn_appointments.id as appointment_id',
            DB::raw('CONCAT(
                dn_appointments.appointment_no, "|",
                dn_appointments.status, "|",
                dn_patients.first_name, " ",
                COALESCE(dn_patients.middle_name, ""), " ",
                dn_patients.last_name, "|",
                dn_patients.phone_no1, "|",
                IFNULL(q.queue_no, "N/A"), "|",
                IFNULL(q.queue_for, ""), "|",
                dn_appointments.appointment_type, "|",
                dn_appointments.id
            ) as appointment')
        ])
        ->join('dn_appointments', function($join) {
            $join->on('dn_appointments.assigned_doctor', '=', 'employes.id')
                ->orOn('dn_appointments.assigned_nurse', '=', 'employes.id');
        })
        ->leftJoin('dn_patients', 'dn_patients.id', '=', 'dn_appointments.patient_id')
        ->leftJoin(DB::raw('(SELECT
                                q1.appointment_id, q1.id, q1.queue_no, q1.queue_for
                            FROM dn_queues q1
                            INNER JOIN (
                                SELECT
                                appointment_id, MIN(queue_no) as min_queue_no
                                FROM dn_queues
                                GROUP BY appointment_id
                            ) q2 ON q1.appointment_id = q2.appointment_id AND q1.queue_no = q2.min_queue_no
                        ) as q'), 'q.appointment_id', '=', 'dn_appointments.id')
        ->whereDate('dn_appointments.appointment_date', '=', $dateFilter)
        ->when($statusFilter, fn ($qr) => $qr->where('dn_appointments.status', '=', $statusFilter))
        ->orderBy('employes.Name', 'ASC')
        ->orderBy($sortCol, $sortDxn)
        ->get();
        return datatables()->of($appointments)->addIndexColumn()->toJson();
    }

public function listAppointments(Request $request) {
    $id = Auth()->user()->id;
    $user = User::find($id);
    // Load config options
    $appointmentModes = config('dn_options.appointment_mode');
    $checkInModes = config('dn_options.checking_type');
    $hasfrontviewaccess = (bool) $user->front_view_access;
    $currentAssignments = $user->assignedTasks()->pluck('employe_id')->toArray();
    $dateFromFilter = $request->dateFromFilter ?? date('Y-m-d', strtotime(date('Y-m-d'). ' - 15 days'));
    $dateToFilter = $request->dateToFilter ?? date('Y-m-d', strtotime(date('Y-m-d'). ' + 15 days'));
    if (strtotime($dateFromFilter) > strtotime($dateToFilter)) {
        return response()->json(["error" => "Invalid date range: 'From' date cannot be later than 'To' date."]);
    }
    try {
        $query = DN_Appointment::with('patient', 'doctor', 'nurse', 'queue')
            ->whereDate('appointment_date', '>=', $dateFromFilter)
            ->whereDate('appointment_date', '<=', $dateToFilter);
        if (!$hasfrontviewaccess) {
            $query->where(function($q) use ($currentAssignments) {
                $q->whereIn('assigned_doctor', $currentAssignments)
                ->orWhereIn('assigned_nurse', $currentAssignments)
                ->orWhere(function($subQuery) {
                    $subQuery->whereNull('patient_id')
                            ->orWhereIn('forConsultancy', [0,1]);
                });
            });
        }
        $appointments = $query->orderBy('appointment_date', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($item) use ($appointmentModes,$checkInModes) {
                // Map the numeric ID to the text label from config
                $item->appointment_mode_text = $appointmentModes[$item->appointment_mode] ?? 'N/A';
                $item->chekin_mode_text = $checkInModes[$item->checking_type] ?? 'N/A';
                $phones = [];
                if (!empty($item->patient->phone_no1)) $phones[] = $item->patient->phone_no1;
                if (!empty($item->patient->phone_no2)) $phones[] = $item->patient->phone_no2;
                // Combine with a separator or default to '---' if both are empty
                $item->phone = !empty($phones) ? implode(' ', $phones) : '---';
                return $item;
            });
        return datatables()->of($appointments)->addIndexColumn()->toJson();

    } catch (\Throwable $th) {
        return response()->json(["error" => $th->getMessage()]);
    }
}
    // public function saveAppointment(AppointmentSaveRequest $request)
    // {
    //     try {
    //         $pairs = [
    //             'patient_id' => $request->patient_id,
    //             'case_type' => $request->case_type,
    //             'case_id' => $request->case_id,
    //             'chief_complaint' => $request->chief_complaint,
    //             'appointment_type' => $request->appointment_type,
    //             'appointment_date' => $request->appointment_date,
    //             'appointment_time' => $request->appointment_time,
    //             'assigned_nurse' => $request->assigned_nurse,
    //             'nurse_room_no' => $request->nurse_room_no,
    //             'assigned_doctor' => $request->assigned_doctor,
    //             'doctor_room_no' => $request->doctor_room_no,
    //             // 'remark' => $request->remark,
    //             'status' => config('dn_constants.scheduled_appointment_status'), // get draft status from constants
    //         ];
    //         // generate record ID
    //         if (empty($request->appointmentID)) {
    //             $next = 1;
    //             $count = DN_Appointment::all()->count();
    //             if ($count > 0) {
    //                 $next = $count + 1;
    //             }
    //             $nextNum = DN_Appointment::formatID($next);
    //             $recordID = config('dn_constants.dn_appointment_id_prefix')
    //                 . $nextNum
    //                 . '/'
    //                 . config('dn_constants.curr_fiscal_year_code');
    //                 $pairs['appointment_no'] = $recordID;
    //         }
    //         // dd($pairs);
    //         $record = DN_Appointment::updateOrCreate(['id' => $request->appointmentID], $pairs);
    //         if ($request->appointmentID) {
    //             // update action log
    //             $findid = $record->id;
    //             $userid = Auth()->user()->id;
    //             actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
    //         } else {
    //             // save action log
    //             $findid = $record->id;
    //             $userid = Auth()->user()->id;
    //             actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
    //         }
    //         // response content
    //         $result['success'] = true;
    //         $result['data'] = $record;
    //         $result['status'] = "Appointment saved successfully";
    //         return response()->json($result);
    //     } catch (\Throwable $th) {
    //         return response()->json(["error" => $th->getMessage()]);
    //     }
    // }
    public function saveAppointment(AppointmentSaveRequest $request)
{
    try {
        $pairs = [
            'case_type' => $request->case_type,
            'case_id' => $request->case_id,
            'chief_complaint' => $request->chief_complaint,
            'appointment_type' => $request->appointment_type,
            'appointment_mode' => $request->appointment_mode,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'assigned_nurse' => $request->assigned_nurse,
            'nurse_room_no' => $request->nurse_room_no,
            'assigned_doctor' => $request->assigned_doctor,
            'doctor_room_no' => $request->doctor_room_no,
            'status' => config('dn_constants.scheduled_appointment_status'),
        ];
        // Handle patient data based on checkbox
        if ($request->forConsultancy) {
            // For consultancy - use patient name and phone
            $pairs['pateintname'] = $request->pateintname;
            $pairs['pateintphoneno'] = $request->pateintphone;
            $pairs['forConsultancy'] = 1; // Flag as consultancy appointment
            $pairs['gender'] = $request->gender;
            $pairs['patient_id'] = null;
        } else {
            // For regular appointments - use patient_id
            $pairs['patient_id'] = $request->patient_id;
            $pairs['pateintname'] = null;
            $pairs['pateintphoneno'] = null;
            $pairs['forConsultancy'] = 0;
            $pairs['gender'] = 0;
        }
        // Auto-set appointment type and visiting type if consultancy
        if ($request->forConsultancy) {
            $pairs['appointment_type'] = $request->appointment_type;
            $pairs['visiting_type'] = $request->visiting_type;
        }
        // Generate record ID
        // Generate record ID for new appointments
        if (empty($request->appointmentID)) {

            $count = DN_Appointment::count();
                $next = $count + 1;
                $nextNum = DN_Appointment::formatID($next);
                $recordID = config('dn_constants.dn_appointment_id_prefix')
                    . $nextNum
                    . '/'
                    . config('dn_constants.curr_fiscal_year_code');
            $pairs['appointment_no'] = $recordID;
        }
        $record = DN_Appointment::updateOrCreate(['id' => $request->appointmentID], $pairs);
        // Log actions
        $action = $request->appointmentID ? "Edited" : "Created";
        $userid = Auth()->user()->id;
        actions::insert([
            'user_id' => $userid,
            'pageid' => $record->id,
            'pagename' => "appointment",
            'action' => $action,
            'status' => $action,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        $this->broadcastUpdate($record, $action, 'appointment');
        // Response content
        $result['success'] = true;
        $result['data'] = $record;
        $result['status'] = "Appointment saved successfully";
        return response()->json($result);
    } catch (\Throwable $th) {
        return response()->json(["error" => $th->getMessage()]);
    }
}
    public function getAppointment(Request $request, $id)
    {
        $medQuests='';
        $vitals='';

        $record = DN_Appointment::with('patient', 'doctor', 'nurse', 'queue', 'vital_signs','treatments','radiography')->find($id);
        $vitMed = [];
        $user = auth()->user();
        $vitalviewPemission = $user->hasPermissionTo('View-Vital-Sign');
        $medQuestionaryPermission = $user->hasPermissionTo('View-Medical-Questionary');
        if($vitalviewPemission){
            $vitals = DN_VitalSign::with('encoder')->where('appointment_id', '=', $id)->get();
            if ($vitals) {
                foreach ($vitals as $vital) {
                    // Determine type based on remark
                    $type = $vital->remark ? [3 => 'Consult'] : [1 => 'Vital Sign'];
                    array_push(
                        $vitMed,
                        [
                            'id' => $vital->id,
                            'ref_no' => $vital->vital_sign_id,
                            'collection_date' => $vital->created_at,
                            'type' => $type,
                            'encoded_by' => $vital->encoder,
                            'expires_on' => $vital->expires_on,
                            'status' => $vital->status,
                            'mode' => $vital->mode,
                            'remark' => $vital->remark,
                        ]);
                }
            }
        }
if($medQuestionaryPermission){
    $medQuests = DB::table('dn_patient_medical_questions')
    ->leftJoin('dn_medical_questions', 'dn_patient_medical_questions.medical_question_id', '=', 'dn_medical_questions.id')
    ->select(
        'dn_patient_medical_questions.*',
        'dn_medical_questions.id as med_quest_id',
        'dn_medical_questions.service_type as question_service_type',
    )
    ->where('dn_patient_medical_questions.memberships_id', $record->patient_id)
    ->where('dn_patient_medical_questions.appointment_id', $id)
    ->orderBy('dn_patient_medical_questions.id', 'desc')
    ->get();

        if ($medQuests) {
            foreach ($medQuests as $mdQuest) {
                array_push(
                $vitMed,
                [
                    'id' => $mdQuest->id,
                    'ref_no' => $mdQuest->concent_id,
                    'collection_date' => $mdQuest->created_at,
                    'type' => [2 => 'Med. Question'],
                    'encoded_by' => DN_patient_medical_question::encoder($mdQuest->users_id),
                    'expires_on' => $mdQuest->expires_on,
                    'status' => $mdQuest->status,
                    'mode' => $mdQuest->mode,
                    'concent_type' => $mdQuest->question_service_type,
                    'form_id' => $mdQuest->med_quest_id,
                ]);
            }
        }
}
        return response()->json([
            'success' => 200,
            'appointment' => $record,
            'patient' => $record->patient,
            'doctor' => $record->doctor,
            'nurse' => $record->nurse,
            'queue' => $record->queue,
            'vit_med' => $vitMed,
            'vital_signs' => $record->vital_signs,
            'actions' => $record->actions(),
        ]);
    }

    public function voidAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.cancelled_appointment_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        $this->broadcastUpdate($rec, "void", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment void successfully";
        return response()->json($result);
    }

public function checkoutTreatment(Request $request, $id)
    {

        $rec = DN_Appointment::find($id);
        $rec->status = config('dn_constants.checkout_appointment_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        $this->logAction($findid, "appointment", "Appointment is checkout", "checkout", '');
        $this->broadcastUpdate($rec, "chekout", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = " successfully";
        return response()->json($result);
    }

    public function initiateTreatment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->status = config('dn_constants.treatment_appointment_status');
        $rec->istreatment = config('dn_constants.initiate-treatment');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Treatment is initiated", 'status' => "Treatment is initiated", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $result['success'] = true;
        $result['status'] = " successfully";
        return response()->json($result);
    }

    public function undoVoidAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Undo Void", 'status' => "Undo", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $this->broadcastUpdate($rec, "undo", 'appointment');
        $result['success'] = true;
        $result['status'] = "Appointment Undo void successfully";
        return response()->json($result);
    }
    public function logAction($appointmentId, $pagename, $action, $status, $reason = null)
    {
        actions::create([
            'user_id' => Auth::id(),
            'pageid' => $appointmentId,
            'pagename' => $pagename,
            'action' => $action,
            'status' => $status,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => $reason
        ]);
    }

public function undoCloseConsultAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        $this->logAction($findid,"appointment","Undo Case Close","UndoClose",$request->reason);
        $this->broadcastUpdate($rec, "undo", 'appointment');
        $result['success'] = true;
        $result['status'] = "Appointment undo case close successfully";

        return response()->json($result);
    }

    public function undoCheckinAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);

        $rec->status = config('dn_constants.scheduled_appointment_status');
        $rec->save();
        $rec2 = DN_Queue::where('appointment_id', '=', $id)
                            ->update(['status'=>config('dn_constants.void_queue_status')]);
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        $this->logAction($findid,"appointment","Undo check-in","Undo",$request->reason);
        $this->broadcastUpdate($rec, "undo", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment undo checkin successfully";
        return response()->json($result);
    }
    // Update controller method
    public function BackToTriage(Request $request, $id)
    {
        $reason = $request->query('reason'); // Get reason from query string
        $rec = DN_Appointment::find($id);
        if (!$rec) {
            return response()->json(['success' => false, 'error' => 'Appointment not found'], 404);
        }
        $rec->istreatment = 0;
        $rec->status=config('dn_constants.triage_checked_in_appointment_status');
        $rec->save();
        DN_Queue::where('appointment_id', $id)->update(['status' => config('dn_constants.checked_in_queue_status')]);
        // save action log
        $userid = Auth()->user()->id;
        $this->logAction($id, "appointment", "Back to triage", "Back", $reason);
        $this->broadcastUpdate($rec, "backtriage", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment is back to triage successfully";
        return response()->json($result);
    }
    public function callAppointment(Request $request, $id)
    {
        $rec2 = DN_Queue::find($id);
        $appt = $rec2->appointment;
        // dd($otherQueues);
        if (!$request->skip_queue) {
            $otherQueues = DN_Queue::whereHas('appointment', function ($query) use ($appt) {
                                        $query->where('is_priority', $appt->is_priority);
                                    })
                                    ->where('id', '!=', $id)
                                    ->whereDate('created_at', '=', $appt->created_at)
                                    ->where('assigned_doctor', '=', $appt->assigned_doctor)
                                    ->whereTime('check_in_time', '<', $rec2->check_in_time)
                                    ->where('status', '=', config('dn_constants.checked_in_queue_status'))
                                    ->count();
            if ($otherQueues > 0) {
                return response()->json(['errors' => ['call_error' => "There are $otherQueues preceding patients. Are you sure to skip them?"]], 401);
            }
            $precQueues = DN_Queue::whereHas('appointment', function ($query) use ($appt) {
                                        $query->where('is_priority', $appt->is_priority);
                                    })
                                ->where('id', '!=', $id)
                                ->where('assigned_doctor', '=', $appt->assigned_doctor)
                                ->whereDate('created_at', '=', $appt->created_at)
                                ->whereTime('check_in_time', '<', $rec2->check_in_time)
                                ->where('status', '=', config('dn_constants.in_chair_queue_status'))
                                ->count();
            // dd($precQueues);
            if ($precQueues > 0) {
                return response()->json(['errors' => ['call_error' => "There are $precQueues incomplete/inchair patients. Are you sure to call the next?"]], 401);
            }
        }
        $rec2->status = config('dn_constants.called_queue_status');
        $rec2->call_time = now();
        $rec2->save();
        $queueFor = $rec2->queue_for;
        $queueForWord = config('dn_options.queue_for.'.$queueFor);
        // save action log
        $findid = $rec2->id;
        $userid = Auth()->user()->id;
        if($rec2->istreatment== config('dn_constants.send-to-treatment')){
            $queueForWord = 'treatment';
        }
        $memo='';

        $this->logAction($findid, "queue", "On call, for ".$queueForWord, "OnCall", $memo);
        // --
        $rec = DN_Appointment::with('radiography')->find($rec2->appointment_id);
        if($rec->istreatment== config('dn_constants.send-to-treatment') || $rec->istreatment== config('dn_constants.initiate-treatment')){
            $queueForWord = 'treatment';
            $queueFor=2;
        }
        $queueFor = (int) $queueFor; // Ensure integer comparison
        switch (true) {
            case (bool) $rec->forConsultancy:
                $rec->status = config('dn_constants.consult_called_appointment_status');
                break;
            case $queueFor === (int) config('dn_constants.queue_for_treatment'):
                $rec->status = config('dn_constants.called_appointment_status');
                break;
            case $queueFor === (int) config('dn_constants.queue_for_triage'):
                $rec->status = config('dn_constants.triage_called_appointment_status');
                break;
            default:
                // Keep current status
                break;
        }
        $rec->save();
        // save action log
        $this->logAction(
            $rec2->appointment_id,
            "appointment",
            "On call, for ".$queueForWord,
            "OnCall",
            $memo
        );
        $this->broadcastUpdate($rec, "Oncall", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment Called successfully";
        return response()->json($result);
    }
    public function inchairAppointment(Request $request, $id)
    {
        $rec2 = DN_Queue::find( $id);
        // $rec2 = DN_Queue::where('appointment_id', '=', $id)->first();
        $rec2->status = config('dn_constants.in_chair_queue_status');
        $rec2->in_chair_time = now();
        $rec2->save();
        $queueFor = $rec2->queue_for;
        $queueForWord = config('dn_options.queue_for.'.$queueFor);
        // save action log
        $findid = $rec2->id;
        $userid = Auth()->user()->id;
        $memo='';
        $this->logAction(
            $findid,
            "queue",
            "In-chair, for ".$queueForWord,
            "Inchair",
            $memo
            );
        // --
        $rec = DN_Appointment::with('radiography')->find($rec2->appointment_id);
        // save action log
        if($rec->istreatment== config('dn_constants.send-to-treatment') || $rec->istreatment== config('dn_constants.initiate-treatment')){
            $queueForWord = 'treatment';
            $queueFor =2;
        }

            $queueFor = (int) $queueFor; // Ensure integer comparison
        if ((bool) $rec->forConsultancy) {
            $rec->status = config('dn_constants.consult_in_chair_appointment_status');
        }
        elseif ($queueFor === (int) config('dn_constants.queue_for_treatment')) {
            $rec->status = config('dn_constants.in_chair_appointment_status');
        }
        elseif ($queueFor === (int) config('dn_constants.queue_for_triage')) {
            $rec->status = config('dn_constants.triage_in_chair_appointment_status');
        }
// If none match, $rec->status stays exactly as it was.
        $rec->save();
        $this->logAction(
            $rec2->appointment_id,
            "appointment",
            "In-chair, for ".$queueForWord,
            "In-chair, for ".$queueForWord,
            $memo
    );
    $this->broadcastUpdate($rec, "inchair", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment In-chair successfully";
        return response()->json($result);
    }

    public function absentOnCallAppointment(Request $request, $id)
    {
        $rec2 = DN_Queue::find( $id);
        // $rec2 = DN_Queue::where('appointment_id', '=', $id)->first();
        $rec2->status = config('dn_constants.absent_on_call_queue_status');
        $rec2->save();
        // save action log
        $findid = $rec2->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Absent on call", 'status' => "Absent", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // --
        $rec = DN_Appointment::find($rec2->appointment_id);
        $rec->status = config('dn_constants.absent_on_call_appointment_status');
        $rec->save();
        // save action log
        actions::insert(['user_id' => $userid, 'pageid' => $rec2->appointment_id, 'pagename' => "appointment", 'action' => "Absent on call", 'status' => "Absent", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $this->broadcastUpdate($rec, "absent", 'appointment');
        $result['success'] = true;
        $result['status'] = "Appointment Absent on Call successfully";
        return response()->json($result);
    }

    public function assignPhysicianAppointment(Request $request, $apptID)
    {
        try {
            $appt = DN_Appointment::find($apptID);
            if (!$appt) {
                return false;
            }
            // --
            $drMemo = "";
            $appt->assigned_doctor = $request->assigned_doctor;
            $appt->doctor_room_no = $request->doctor_room_no;
            $drEmp = employe::find($request->assigned_doctor);
            $drName = $drEmp ? $drEmp->Name : 'N/A';
            $drMemo .= "<br><b class='text-muted'><u>Assigned to: </u></b>" . $drName;
            $drMemo .= "<br><b class='text-muted'><u>Memo: </u></b>" . $request->remark;
            $ques = DN_Queue::where('appointment_id', '=', $apptID)->first();
            $ques->assigned_doctor = $appt->assigned_doctor;
            $ques->doctor_room_no = $appt->doctor_room_no;
            $ques->queue_for = $request->queue_for;
            $ques->status = config('dn_constants.waiting_queue_status');
            $ques->save();
            $queueFor = $request->queue_for;
            $queueForWord = config('dn_options.queue_for.'.$queueFor);
            // save action log
            $findid = $ques->id;
            $userid = Auth()->user()->id;
            // change appointment status
            $appt->status = config('dn_constants.waiting_appointment_status');
            $appt->istreatment = config('dn_constants.send-to-treatment');
            $appt->save();
            actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Send to treatment, for ".$queueForWord, 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // checkin log
            actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Send to treatment, for ".$queueForWord, 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $drMemo]);
            $this->broadcastUpdate($appt, "assign", 'appointment');
            // response content
            $result['success'] = true;
            $result['data'] = $ques;
            $result['status'] = "Assigned physician successfully";
            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    public function assignPhysicianAppointmentNext(Request $request, $apptID)
{
    try {
        $appt = DN_Appointment::find($apptID);
        if (!$appt) {
            return response()->json(['success' => false, 'error' => 'Appointment not found'], 404);
        }
        $assignmentFlag = $request->assigmentflag;
        switch ($assignmentFlag) {
            case 'transfer':
                return $this->handleTransferAssignment($request, $appt);
            case 'sendtreatment':
                return $this->handleSendToTreatment($request, $appt);
            default:
                return $this->handleFollowUpAppointment($request, $appt);
        }
    } catch (\Throwable $th) {
        \Log::error('Appointment assignment failed', [
            'appointment_id' => $apptID,
            'error' => $th->getMessage(),
            'trace' => $th->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => 'An error occurred while processing your request'
        ], 500);
    }
}

/**
 * Handle transfer assignment logic
 */
private function handleTransferAssignment(Request $request, DN_Appointment $appt) {
    // Update appointment with doctor assignment
    $this->updateAppointmentWithDoctor($appt, $request);
    // Build memo for action logs
    $memo = $this->buildAssignmentMemo($request);
    // Update queue information
    $queue = $this->updateQueueForTransfer($request, $appt->id);
    // Log actions
    $this->logTransferActions($request, $appt->id, $queue->id, $memo);
    // Update appointment status
    $appt->remark = $request->assign_remark;
    $appt->status = config('dn_constants.waiting_appointment_status');
    $appt->istreatment = config('dn_constants.send-to-treatment');
    $appt->save();
    $this->broadcastUpdate($appt, 'transfer', 'appointment');

    return response()->json([
        'success' => true,
        'data' => $queue,
        'status' => 'Assigned physician successfully'
    ]);
}

/**
 * Handle send to treatment logic
 */
private function handleSendToTreatment(Request $request, DN_Appointment $appt)
{
    // Update appointment with doctor assignment
    $this->updateAppointmentWithDoctor($appt, $request);

    // Build memo for action log
    $memo = $this->buildAssignmentMemo($request);

    // Update appointment for treatment
    $appt->remark = $request->assign_remark;
    $appt->status= config('dn_constants.waiting_appointment_status');
    $appt->istreatment = config('dn_constants.send-to-treatment');
    $appt->save();
    $this->broadcastUpdate($appt, 'send', 'appointment');
    // Log action
    $this->logAction(
        $appt->id,
        "appointment",
        "Send to treatment",
        "Send",
        $memo
    );

    return response()->json([
        'success' => true,
        'data' => $appt,
        'status' => 'Successfully sent to treatment'
    ]);
}

/**
 * Handle follow-up appointment creation
 */
private function handleFollowUpAppointment(Request $request, DN_Appointment $originalAppt)
{
    // Create new follow-up appointment
    $newAppointment = $this->createFollowUpAppointment($request, $originalAppt);

    // Log creation of follow-up appointment
    $this->logAction(
        $newAppointment->id,
        "appointment",
        "Created follow-up appointment from #" . $originalAppt->appointment_no,
        "Follow-up appointment created",
        "Scheduled for: " . $request->assign_appointment_date . " " . ($request->assign_appointment_time ?: 'No specific time')
    );

    // Update original appointment status to completed
    $originalAppt->status = config('dn_constants.checkout_appointment_status');
    $originalAppt->save();
    // Log completion of original appointment
    $this->logAction($originalAppt->id,"appointment", "Check Out (Next APPt#" . $newAppointment->appointment_no.")", "Checkout");
    $this->broadcastUpdate($newAppointment, 'Create', 'appointment');
    return response()->json([
        'success' => true,
        'data' => $newAppointment,
        'status' => 'Follow-up appointment created successfully'
    ]);
}

/**
 * Update appointment with doctor assignment details
 */
private function updateAppointmentWithDoctor(DN_Appointment $appt, Request $request)
{
    if ($request->assign_assigned_doctor) {
        $appt->assigned_doctor = $request->assign_assigned_doctor;
        $appt->doctor_room_no = $request->assign_doctor_room_no;
    }
}

/**
 * Build assignment memo for action logs
 */
private function buildAssignmentMemo(Request $request): string
{
    $memo = "";
    if ($request->assign_assigned_doctor) {
        $drEmp = employe::find($request->assign_assigned_doctor);
        $drName = $drEmp ? $drEmp->Name : 'N/A';
        $memo .= "<br><b class='text-muted'><u>Assigned to: </u></b>" . $drName;
    }
    $memo .= "<br><b class='text-muted'><u>Memo: </u></b>" . $request->assign_remark;
    return $memo;
}

/**
 * Update queue for transfer assignment
 */
private function updateQueueForTransfer(Request $request, $appointmentId)
{
    $queue = DN_Queue::where('appointment_id', $appointmentId)->first();
    if ($queue) {
        $queue->assigned_doctor = $request->assign_assigned_doctor;
        $queue->doctor_room_no = $request->assign_doctor_room_no;
        $queue->queue_for = $request->assign_queue_for;
        $queue->status = config('dn_constants.checked_in_queue_status');
        $queue->save();
    }
    return $queue;
}

/**
 * Log transfer-related actions
 */
private function logTransferActions(Request $request, $appointmentId, $queueId, $memo)
{
    $queueFor = $request->assign_queue_for;
    $queueForWord = config('dn_options.queue_for.' . $queueFor);
    $actionText = "Assign Physician, for " . $queueForWord;
    // Log queue action
    $this->logAction($queueId, "queue", $actionText, 'assign', '');
    // Log appointment action
    $this->logAction($appointmentId, "appointment", "Assign Physician For Treatment", 'assign', $memo);
}

/**
 * Create follow-up appointment
 */
private function createFollowUpAppointment(Request $request, DN_Appointment $originalAppt): DN_Appointment
{
    $count = DN_Appointment::count();
    $next = $count + 1;
    $nextNum = DN_Appointment::formatID($next);

    $recordID = config('dn_constants.dn_appointment_id_prefix')
        . $nextNum
        . '/'
        . config('dn_constants.curr_fiscal_year_code');

    return DN_Appointment::create([
        'appointment_no' => $recordID,
        'patient_id' => $originalAppt->patient_id,
        'appointment_date' => $request->assign_appointment_date,
        'appointment_time' => $request->assign_appointment_time,
        'chief_complaint' => $request->assign_chief_complaint,
        'appointment_type' => $originalAppt->appointment_type,
        'visiting_type' => $originalAppt->visiting_type,
        'case_type' => $originalAppt->case_type,
        'case_id' => $originalAppt->case_id,
        'assigned_nurse' => $originalAppt->assigned_nurse,
        'nurse_room_no' => $originalAppt->nurse_room_no,
        'assigned_doctor' => $originalAppt->assigned_doctor,
        'doctor_room_no' => $originalAppt->doctor_room_no,
        'remark' => $request->assign_remark,
        'status' => config('dn_constants.scheduled_appointment_status')
    ]);
}
    function sendtreatmentAppointment(Request $request, $apptID){
        try {
            $appt = DN_Appointment::find($apptID);
            if (!$appt) {
                return false;
            }
            $userid = Auth()->user()->id;
            //actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Assigned Physician, for ".$queueForWord, 'status' => "Assigned Physician, for ".$queueForWord, 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // checkin log
            actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Send to treatment", 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // change appointment status
            $appt->istreatment = 1;
            $appt->status = config('dn_constants.waiting_appointment_status');
            $appt->save();
            // response content
            $result['success'] = true;
            // $result['data'] = $ques;
            $result['status'] = "Assigned physician successfully";

            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    function caseCloseAppointment(Request $request, $apptID){
        try {
            $appt = DN_Appointment::find($apptID);
            if (!$appt) {
                return false;
            }
            $reason = $request->query('reason');
            $userid = Auth()->user()->id;
            $this->logAction($apptID, "appointment", "Case closed", "Closed", $reason);
            // change appointment status
            $appt->temp_status =  $appt->status;
            $appt->status = config('dn_constants.closed_appointment_status');
            $appt->save();
            // response content
            $result['success'] = true;
            // $result['data'] = $ques;
            $result['status'] = "Assigned physician successfully";
            $this->broadcastUpdate($appt, 'close', 'appointment');
            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }
    public function rescheduleAppointment(Request $request, $apptID)
    {
        try {
            $appt = DN_Appointment::find($apptID);
            if (!$appt) {
                return false;
            }
            // --
            $appt->appointment_date = $request->appointment_date;

            $userid = Auth()->user()->id;

            $ques = DN_Queue::where('appointment_id', '=', $apptID)->first();
            if ($ques) {
                $ques->status = config('dn_constants.rescheduled_queue_status');
                $ques->save();

                // save action log
                $findid = $ques->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Rescheduled", 'status' => "Rescheduled", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

            // checkin log
            actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Rescheduled", 'status' => "Rescheduled", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // change appointment status
            $appt->status = config('dn_constants.rescheduled_appointment_status');
            $appt->assigned_doctor=$request->assigned_doctor;
            $appt->save();

            $this->broadcastUpdate($appt, 'reshedule', 'appointment');
            // response content
            $result['success'] = true;
            $result['data'] = $ques;
            $result['status'] = "Appointment Rescheduled successfully";

            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    public function patientQueue(Request $request, $id)
    {
        $queue = DN_Queue::with('appointment', 'appointment.patient')->find($id);
        $appt = $queue->appointment;

        $pby = DN_Queue::whereHas('appointment', function ($query) use ($appt) {
                                    $query->where('is_priority', $appt->is_priority);
                                })
                                ->where('id', '!=', $id)
                                ->whereDate('created_at', '=', $appt->created_at)
                                ->where('assigned_doctor', '=', $appt->assigned_doctor)
                                ->whereTime('check_in_time', '<', $queue->check_in_time)
                                ->where('status', '=', config('dn_constants.checked_in_queue_status'))
                                ->count();

        return view('dn_patient.patient-queue', compact('queue', 'pby'));
    }

    public function autoExpireAppointments(Request $request)
    {
        $records = DN_Appointment::whereIn('status', [config('dn_constants.scheduled_appointment_status'), config('dn_constants.rescheduled_appointment_status')])
                        ->whereDate('appointment_date', '<', date('Y-m-d'))->get();
        if (count($records) > 0) {
            foreach ($records as $rec) {
                $rec->temp_status = $rec->status;
                $rec->status = config('dn_constants.expired_appointment_status');
                $rec->save();
                // save action log
                $findid = $rec->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Expired", 'status' => "Expired", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }
        }
        return response()->json(['status' => 'Past appointments are set expired successfully'], 200);
    }

    public function undoExpiredAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Undo Expired", 'status' => "Undo Expired", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment Undo expired successfully";
        return response()->json($result);
    }

    public function dailyServedAppointments(Request $request, $emp_id, $date)
    {
        $records = DN_Appointment::with('patient', 'doctor', 'nurse', 'queue', 'vital_signs')
        ->where(function ($query) use ($emp_id) {
            $query->where('assigned_nurse', '=', $emp_id)
                ->orWhere('assigned_doctor', '=', $emp_id);
        })
        ->whereDate('appointment_date', '=', $date)
        ->get();
        return response()->json([
            'success' => 200,
            'data' => $records,
        ]);
    }

}