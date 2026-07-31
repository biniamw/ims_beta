<?php
namespace App\Http\Controllers\Clinic;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AppointmentSaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use App\Models\Clinic\{
    DN_Appointment,
    LabRequest,
    RadiographyRequest,
    DN_Patient,
    DN_patient_medical_question,
    DN_Queue,
    DN_VitalSign,
    DentalCase,
    DN_QueueSequence,
    Prescription,
    DN_QueueSequenceHistory
};
// General Models
use App\Models\{
    Regitem,
    User,
    Subcity,
    City,
    Country,
};

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\BroadcastsUpdates;
use Log;
// use Yajra\DataTables\Facades\DataTables;

class DNAppointmentController extends Controller
{
    use BroadcastsUpdates;
public function appointments(Request $request)
{
    // 1. Fetch only required columns for dropdowns
    $countries = Country::select('id', 'Name')->get();
    $cities = City::select('id', 'city_name')->get();
    $subcities = Subcity::select('id', 'subcity_name')->get();

    // 2. Combine Employee Fetching
    $employeesCollection = \App\Models\employe::where('Status', 'Active')
        ->where(function($q) {
            $q->where('Name', 'LIKE', '%dr%')
            ->orWhere('Name', 'LIKE', '%nr%');
        })
        ->get(['id', 'Name']);

    $doctors = $employeesCollection->filter(fn($e) => stripos($e->Name, 'dr') !== false);
    $nurses = $employeesCollection->filter(fn($e) => stripos($e->Name, 'nr') !== false);

    // 3. Optimize Appointment Summary
    $summaryCounts = DN_Appointment::select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->pluck('total', 'status');

    $summary = [
        'scheduledCount'   => $summaryCounts->get(config('dn_constants.scheduled_appointment_status'), 0),
        'rescheduledCount' => $summaryCounts->get(config('dn_constants.rescheduled_appointment_status'), 0),
        'checkedinCount'   => $summaryCounts->get(config('dn_constants.checked_in_appointment_status'), 0),
        'expiredCount'     => $summaryCounts->get(config('dn_constants.expired_appointment_status'), 0),
        'incompleteCount'  => $summaryCounts->get(config('dn_constants.incomplete_appointment_status'), 0),
        'completedCount'   => $summaryCounts->get(config('dn_constants.completed_appointment_status'), 0),
    ];

    // 5. Medical Questions structures
    $langOptions = config('dn_options.med_quest_language');

    $concent_raw = DB::table('dn_medical_questions')
        ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
        ->leftJoin('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
        ->leftJoin('services', 'dn_medical_questions.services_id', '=', 'services.id')
        ->leftJoin('dn_medical_question_entries', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
        ->leftJoin('dn_medical_question_options', 'dn_medical_question_options.concet_spa_questions_id', '=', 'dn_medical_question_entries.id')
        ->select('dn_medical_questions.id as spa_id', 'dn_medical_questions.title', 'dn_medical_questions.language',
            'categories.Name as catName', 'services.ServiceName as svcName',
            'dn_medical_question_entries.id as question_id', 'dn_medical_question_entries.question',
            'dn_medical_question_entries.type', 'dn_medical_question_options.name as option_name'
        )->where('dn_medical_questions.statuses_id', 9)
        ->get();

    $concent = $concent_raw->groupBy('spa_id')->map(function ($items) use ($langOptions) {
        $first = $items->first();
        return [
            'id' => $first->spa_id,
            'title' => $first->title,
            'language' => $langOptions[$first->language] ?? 'Unknown',
            'questions' => $items->groupBy('question_id')->map(fn($q) => [
                'question' => $q->first()->question,
                'options' => $q->pluck('option_name')->filter()->unique()->values()
            ])->values(),
        ];
    })->values();

    // Helper variables to prevent duplication in RAW string building
    $languages = config('dn_options.med_quest_language');
    $caseStatement = 'CASE dn_medical_questions.language ';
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

    // Get categories with language
    $categories = DB::table('dn_medical_questions')
        ->join('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
        ->select(
            'dn_medical_questions.id as mq_id',
            'categories.Name',
            'categories.id',
            DB::raw($caseStatement . ' as language')
        )
        ->get();
    return view('dn_patient.appointments-list', compact('doctors', 'nurses', 'countries', 'cities', 'subcities', 'services', 'categories', 'summary', 'concent'));
}

public function generateCase(Request $request)
{
    $appointmentId = $request->input('appointment_id');

    if (!$appointmentId) {
        return response()->json([
            'success' => false,
            'message' => 'Missing critical parameter: appointment_id'
        ], 400);
    }

    $appt = DN_Appointment::find($appointmentId);

    if (!$appt) {
        return response()->json([
            'success' => false,
            'message' => 'Target appointment record not found.'
        ], 404);
    }

    // Check if a case already exists to prevent duplicate execution
    if ($appt->havecase == 1 || $appt->case_id) {
        return response()->json([
            'success' => false,
            'message' => 'A dental case is already attached to this appointment.'
        ], 422);
    }

    // Capture doctor ID from either request format ('doctor_id' from Swal or fallback)
    $doctorId = $request->input('doctor_id')
                ?? $request->input('assign_assigned_doctor')
                ?? $appt->assigned_doctor
                ?? auth()->id();

    DB::beginTransaction();
    try {
        $dentalCase = new DentalCase();
        $dentalCase->dn_appointment_id = $appt->id;
        $dentalCase->dn_patient_id     = $appt->patient_id;
        $dentalCase->doctor_id         = $doctorId;

        // Generate Case Number Safely
        $count = DentalCase::count();
        $nextNum = DentalCase::formatID($count + 1);
        $dentalCase->case_no = config('dn_constants.case_prefix') . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');

        $dentalCase->title      = 'Case for Appointment #' . $appt->appointment_no;
        $dentalCase->start_date = now();
        $dentalCase->status     = config('dn_constants.active_case_status');
        $dentalCase->save();

        // Attach relationship details via pivot table
        $appt->cases()->attach($dentalCase->id, [
            'title'       => 'Initial Case Opening',
            'description' => 'Automatically created from Appointment: ' . $appt->appointment_no
        ]);

        // Synchronize appointment state markers AND update assigned doctor
        $appt->havecase        = 1;
        $appt->case_id        = $dentalCase->id;
        $appt->assigned_doctor = $doctorId; // Updated doctor on appointment record
        $appt->save();

        $this->broadcastUpdate($appt, 'send', 'appointment');
        DB::commit();

        return response()->json([
            'success'   => true,
            'message'   => 'Dental case generated successfully!',
            'case_no'   => $dentalCase->case_no,
            'case_id'   => $dentalCase->id,
            'doctor_id' => $doctorId
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate case file: ' . $e->getMessage()
        ], 500);
    }
}

public function searchRegitems(Request $request) {
    $search = $request->input('q');
    $type = $request->input('type', 'clinic'); // clinic vs medication types
    $page = $request->input('page', 1);
    $perPage = 30;

    $query = Regitem::join('categories', 'regitems.CategoryId', '=', 'categories.id')
        ->where('categories.type', $type);

    if (!empty($search)) {
        $query->where(function($q) use ($search) {
            $q->where('regitems.Name', 'LIKE', "%{$search}%")
            ->orWhere('regitems.Code', 'LIKE', "%{$search}%");
        });
    }

    // Paginate data efficiently
    $paginated = $query->select('regitems.id', 'regitems.Name', 'regitems.Code', 'categories.name as category_name')
        ->orderBy('categories.name')
        ->paginate($perPage, ['*'], 'page', $page);

    // Format data specifically for Select2's unexpected structure requirements
    // Select2 needs grouped collections formatted as: [{ text: 'Category', children: [{ id: 1, text: 'Item' }] }]
    $grouped = collect($paginated->items())->groupBy('category_name');

    $results = [];
    foreach ($grouped as $categoryName => $items) {
        $children = [];
        foreach ($items as $item) {
            $children[] = [
                'id' => $item->id,
                'text' => "{$item->Code} - {$item->Name}"
            ];
        }
        $results[] = [
            'text' => $categoryName,
            'children' => $children
        ];
    }

    return response()->json([
        'results' => $results,
        'has_more' => $paginated->hasMorePages()
    ]);
}
public function searchMedications(Request $request)
{
    $search = $request->input('q');
    $page = $request->input('page', 1);
    $perPage = 20;

    $query = Regitem::join('categories', 'regitems.CategoryId', '=', 'categories.id')
        ->whereIn('categories.type', ['prescription', 'common_medication', 'medication'])
        ->when($search, function ($q) use ($search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('regitems.Name', 'LIKE', "%{$search}%")
                    ->orWhere('regitems.Code', 'LIKE', "%{$search}%");
            });
        })
        ->select(
            'regitems.id',
            'regitems.Name',
            'regitems.Code',
            'dosage_form',
            'route',
            'frequency',
            'duration',
            'categories.name as category_name',
            'categories.type as cat_type'
        )
        // Prioritize common_medication type first (0), everything else comes after (1)
        ->orderByRaw("CASE WHEN categories.type = 'common_medication' THEN 0 ELSE 1 END")
        ->orderBy('categories.name')
        ->orderBy('regitems.Name');

    // Fetch paginated results
    $paginated = $query->paginate($perPage, ['*'], 'page', $page);

    // Group current page results into optgroups preserving the priority order
    $grouped = $paginated->getCollection()->groupBy('category_name')->map(function ($group, $categoryName) {
        return [
            'text' => $categoryName,
            'children' => $group->map(function ($item) {
                return [
                    'id' => $item->id,
                    'text' => "{$item->Code}, {$item->Name}",
                    'dosage' => $item->dosage_form ?? '',
                    'frequency' => $item->frequency ?? '',
                    'route' => $item->route ?? '',
                    'duration' => $item->duration ?? ''
                ];
            })->values()
        ];
    })->values();

    return response()->json([
        'results' => $grouped,
        'pagination' => [
            'more' => $paginated->hasMorePages()
        ]
    ]);
}
public function searchAjax(Request $request)
    {
        $searchTerm = $request->input('q');

        $patients = DN_Patient::select('id', 'patient_id', 'first_name', 'middle_name', 'last_name', 'phone_no1', 'phone_no2')
            ->where('status', config('dn_constants.active_patient_status'))
            ->where('card_status', config('dn_constants.active_card_status'))
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('first_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('middle_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('patient_id', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('phone_no1', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('phone_no2', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('drn_no', 'LIKE', "%{$searchTerm}%");
                });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        $formattedResults = collect($patients->items())->map(function ($patient) {
            $label = "{$patient->patient_id} {$patient->first_name} {$patient->middle_name} {$patient->last_name}";
            if ($patient->phone_no1) $label .= "  {$patient->phone_no1}";
            if ($patient->phone_no2) $label .= " - {$patient->phone_no2}";

            return [
                'id' => $patient->id,
                'text' => $label
            ];
        });

        return response()->json([
            'results' => $formattedResults,
            'pagination' => [
                'more' => $patients->hasMorePages()
            ]
        ], 200, ['Content-Type' => 'application/json']);
    }


public function gridAppointments(Request $request)
{
    $searchValue   = $request->search ?? '';
    $fromDate      = $request->from_date ?? date('Y-m-d');
    $toDate        = $request->to_date ?? date('Y-m-d');
    $visitingTypes = $request->visitingType ?? [];
    $apptTypes     = $request->apptType ?? [];
    $statusFilters = $request->statusFilter ?? [];
    $queueFilters  = $request->queueFor ?? [];

    $user = auth()->user();
    $hasfrontviewaccess = (bool) $user->front_view_access;
    $currentAssignments = $user->assignedTasks()->pluck('employe_id')->toArray();

    // Cache configurations outside the loop to improve performance
    $caseTypes = config('dn_options.case_type', []);
    $priorityOptions = config('dn_options.radio_graphy_priority', []);
    $queueForOptions = config('dn_options.queue_for', []);
    $appointmentModes = config('dn_options.appointment_mode', []);
    $appointmentTypes = config('dn_options.appointment_type', []);

    // Queue Constants
    $qTriage = (int)config('dn_constants.queue_for_triage');
    $qTreatment = (int)config('dn_constants.queue_for_treatment');
    $qConsultation = (int)config('dn_constants.queue_for_consultation');
    $qRadiography = (int)config('dn_constants.queue_for_radiography');
    $qLaboratory = (int)config('dn_constants.queue_for_laboratory');

    try {
        $query = DN_Appointment::with([
            'patient' => function($q) {
                $q->select('id', 'first_name', 'middle_name', 'last_name', 'phone_no1', 'phone_no2');
            },
            'doctor' => function($q) {
                $q->select('id', 'name');
            },
            'nurse'  => function($q) {
                $q->select('id', 'name');
            },
            'queues' => function($q) {
                $q->select('id', 'appointment_id', 'queue_for', 'queue_no');
            },
            'cases'  => function($q) {
                $q->select('cases.id', 'cases.dn_appointment_id', 'case_no');
            }
        ])
        ->select(
            'id', 'appointment_no', 'case_type', 'appointment_mode', 'appointment_type',
            'appointment_date', 'status', 'is_priority', 'patient_id', 'assigned_doctor',
            'assigned_nurse', 'forConsultancy', 'pateintname', 'pateintphoneno', 'checking_type', 'created_at'
        )
        ->whereBetween('appointment_date', [$fromDate, $toDate])
        ->orderBy('status', 'asc'); // Database-level fallback sorting (Newest first)

        // Apply filters
        if (!empty($statusFilters) && is_array($statusFilters)) {
            $query->whereIn('status', $statusFilters);
        }
        if (!empty($visitingTypes) && is_array($visitingTypes)) {
            $query->whereIn('appointment_mode', $visitingTypes);
        }
        if (!empty($apptTypes) && is_array($apptTypes)) {
            $query->whereIn('appointment_type', $apptTypes);
        }
        if (!empty($queueFilters) && is_array($queueFilters)) {
            $query->whereHas('queues', function($q) use ($queueFilters) {
                $q->whereIn('queue_for', $queueFilters);
            });
        }

        // Apply role-based visibility restrictions
        if (!$hasfrontviewaccess) {
            $query->where(function($q) use ($currentAssignments) {
                $q->whereIn('assigned_doctor', $currentAssignments)
                ->orWhereIn('assigned_nurse', $currentAssignments)
                ->orWhere(function($subQuery) {
                    $subQuery->WhereIn('forConsultancy', [0, 1]);
                });
            });
        }

        // Apply search keyword filter
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('appointment_no', 'like', '%' . $searchValue . '%')
                ->orWhere('pateintname', 'like', '%' . $searchValue . '%')
                ->orWhereHas('patient', function ($p) use ($searchValue) {
                    $p->where('first_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('middle_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('last_name', 'like', '%' . $searchValue . '%');
                });
            });
        }

        // Load and map records
        $appointments = $query->get()->map(function ($item) use (
            $caseTypes, $priorityOptions, $queueForOptions, $appointmentModes, $appointmentTypes,
            $qTriage, $qTreatment, $qConsultation, $qRadiography, $qLaboratory
        ) {
            // Case logic mapping
            $case = $item->cases->first();
            $item->case_no = $case ? $case->case_no : 'N/A';
            $item->case_type_text = $caseTypes[$item->case_type] ?? 'N/A';

            $item->appointment_mode_text = $appointmentModes[$item->appointment_mode] ?? $item->appointment_mode ?? 'N/A';
            $item->appointment_type_text = $appointmentTypes[$item->appointment_type] ?? $item->appointment_type ?? 'N/A';

            // Queue detail resolution
            $qRecord = $item->queues->first();
            if ($qRecord) {
                $queueFor = (int)$qRecord->queue_for;
                $item->physician_name = match ($queueFor) {
                    $qTriage       => $item->nurse->name ?? 'Nurse N/A',
                    $qTreatment,
                    $qConsultation => $item->doctor->name ?? 'Doctor N/A',
                    $qRadiography  => 'Radiography Room',
                    $qLaboratory   => 'Laboratory Room',
                    default        => 'Pending Assignment',
                };
                $item->queue_no = $qRecord->queue_no;
                $item->queue_for_text = $queueForOptions[$qRecord->queue_for] ?? 'N/A';
            } else {
                $item->physician_name = 'N/A';
                $item->queue_no = null;
                $item->queue_for_text = 'N/A';
            }

            $item->priority_text = $priorityOptions[$item->is_priority] ?? 'Medium';

            // Resolve names and phone numbers
            $rawForConsultancy = $item->getRawOriginal('forConsultancy') ?? $item->forConsultancy;
            $rawPatientName    = $item->getRawOriginal('pateintname') ?? $item->pateintname;
            $rawPatientPhone   = $item->getRawOriginal('pateintphoneno') ?? $item->pateintphoneno;

            if ((int)$rawForConsultancy === 1) {
                $resolvedName = !empty(trim($rawPatientName)) ? $rawPatientName : 'Walk-in Patient';
                $phoneNo = $rawPatientPhone;
                if ($phoneNo && str_starts_with($phoneNo, '+251')) {
                    $phoneNo = substr($phoneNo, 1);
                }
                $resolvedPhone = $phoneNo ?: '—';
            } else {
                $p = $item->patient;
                $resolvedName = $p ? trim("{$p->first_name} {$p->middle_name} {$p->last_name}") : 'Walk-in Patient';
                if ($p) {
                    $phones = array_filter([trim($p->phone_no1), trim($p->phone_no2)]);
                    $resolvedPhone = !empty($phones) ? implode(' / ', $phones) : '—';
                } else {
                    $resolvedPhone = '—';
                }
            }

            $item->patientName = $resolvedName;
            $item->patient_name = $resolvedName;
            $item->phones = $resolvedPhone;
            $item->patient_phone = $resolvedPhone;

            return $item;
        });

        // Directly return mapped appointments array
        return response()->json([
            "success" => true,
            "data" => $appointments->values()->toArray()
        ]);

    } catch (\Throwable $th) {
        Log::error('Grid Execution Fault: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
        return response()->json(["success" => false, "error" => 'An internal server error occurred.'], 500);
    }
}
public function listAppointments(Request $request)
{
    $user = auth()->user();

    $appointmentModes = config('dn_options.appointment_mode');
    $checkInModes      = config('dn_options.checking_type');
    $caseTypes         = config('dn_options.case_type');
    $priority          = config('dn_options.radio_graphy_priority');
    $appointmentTypes = config('dn_options.appointment_type');
    $queueForOptions   = config('dn_options.queue_for');

    $hasfrontviewaccess = (bool) $user->front_view_access;
    $currentAssignments = $user->assignedTasks()->pluck('employe_id')->toArray();

    $today = date('Y-m-d');
    $dateFromFilter = $request->dateFromFilter ?? $today;
    $dateToFilter   = $request->dateToFilter ?? $today;

    if (strtotime($dateFromFilter) > strtotime($dateToFilter)) {
        return response()->json(["error" => "Invalid date range."]);
    }

    try {
        $query = DN_Appointment::with([
            'patient' => function($q) {
                $q->select('id', 'first_name', 'middle_name', 'last_name', 'phone_no1', 'phone_no2');
            },
            'doctor' => function($q) { $q->select('id', 'name'); },
            'nurse'  => function($q) { $q->select('id', 'name'); },
            'queues' => function($q) { $q->select('id', 'appointment_id', 'queue_for', 'queue_no'); },
            'cases'  => function($q) { $q->select('cases.id', 'cases.dn_appointment_id', 'case_no'); }
        ])
        ->select(
            'id', 'appointment_no', 'case_type', 'appointment_mode', 'appointment_type',
            'appointment_date', 'status', 'is_priority', 'patient_id', 'assigned_doctor',
            'assigned_nurse', 'forConsultancy', 'pateintname', 'pateintphoneno', 'checking_type', 'created_at'
        )
        ->whereDate('appointment_date', '>=', $dateFromFilter)
        ->whereDate('appointment_date', '<=', $dateToFilter);

        if (!$hasfrontviewaccess) {
            $query->where(function($q) use ($currentAssignments) {
                $q->whereIn('assigned_doctor', $currentAssignments)
                ->orWhereIn('assigned_nurse', $currentAssignments)
                ->orWhere(function($subQuery) {
                    $subQuery->whereNull('patient_id')
                            ->orWhereIn('forConsultancy', [0, 1]);
                });
            });
        }

        // Fetch records ordered by status ASC and newest records first within each status
        $rawCollection = $query->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Group by status & sort status groups ASC
        $appointmentsData = $rawCollection
            ->groupBy('status')
            ->sortKeys() // Ensures status keys (1, 2, 3...) are ordered ASC
            ->flatMap(function ($statusGroup) use (
                $appointmentModes, $checkInModes, $caseTypes, $priority, $appointmentTypes, $queueForOptions
            ) {
                // Sort each status group by newest created_at / id descending
                return $statusGroup->sortByDesc('id')->map(function ($item) use (
                    $appointmentModes, $checkInModes, $caseTypes, $priority, $appointmentTypes, $queueForOptions
                ) {
                    $case = $item->cases->first();
                    $item->case_no = $case ? $case->case_no : 'N/A';

                    $qRecord = $item->queues->first();
                    if ($qRecord) {
                        $queueFor = (int)$qRecord->queue_for;
                        $item->physician_name = match ($queueFor) {
                            (int)config('dn_constants.queue_for_triage')      => $item->nurse->name ?? 'Nurse N/A',
                            (int)config('dn_constants.queue_for_treatment')   => $item->doctor->name ?? 'Doctor N/A',
                            (int)config('dn_constants.queue_for_radiography') => 'Radiography Room',
                            (int)config('dn_constants.queue_for_laboratory')  => 'Laboratory Room',
                            (int)config('dn_constants.queue_for_consultation')  => $item->doctor->name ?? 'Doctor N/A',
                            default                                           => 'Pending assignment',
                        };

                        $queueNoText = $qRecord->queue_no;
                        $queueForText = $queueForOptions[$qRecord->queue_for] ?? 'N/A';

                        $item->queue_no = $queueNoText;
                        $item->queueForText = $queueForText;
                        $item->queue_combined = "{$queueForText} - {$queueNoText}";
                    } else {
                        $item->physician_name = 'N/A';
                        $item->queue_no = 'N/A';
                        $item->queueForText = 'N/A';
                        $item->queue_combined = 'N/A';
                    }

                    $item->appointment_mode_text = $appointmentModes[$item->appointment_mode] ?? 'N/A';
                    $item->chekin_mode_text      = $checkInModes[$item->checking_type] ?? 'N/A';
                    $item->case_type_text        = $caseTypes[$item->case_type] ?? 'N/A';
                    $item->priority_text         = $priority[$item->is_priority] ?? 'N/A';
                    $item->appointment_type_text = $appointmentTypes[$item->appointment_type] ?? 'N/A';

                    if ($item->forConsultancy) {
                        $item->patientName = $item->pateintname ?: 'N/A';
                        $phoneNo = $item->pateintphoneno;
                        if ($phoneNo && str_starts_with($phoneNo, '+251')) {
                            $phoneNo = substr($phoneNo, 1);
                        }
                        $item->phones = $phoneNo ?: 'N/A';
                    } else {
                        $p = $item->patient;
                        if ($p) {
                            $item->patientName = trim("{$p->first_name} {$p->middle_name} {$p->last_name}") ?: 'N/A';
                            $phoneArr = array_filter([$p->phone_no1, $p->phone_no2]);
                            $item->phones = !empty($phoneArr) ? implode(' ', $phoneArr) : 'N/A';
                        } else {
                            $item->patientName = 'N/A';
                            $item->phones = 'N/A';
                        }
                    }

                    return $item;
                });
            })
            ->values()
            ->toArray();

        return datatables()->of($appointmentsData)->addIndexColumn()->toJson();

    } catch (\Throwable $th) {
        return response()->json(["error" => $th->getMessage()], 500);
    }
}
public function saveAppointment(AppointmentSaveRequest $request)
{
    try {
        $decode = fn($val) => $val ? base64_decode($val) : null;
        $pairs = [
            'chief_complaint' => $decode($request->chief_complaint),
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
            // 1. Search for existing patient by phone number
            $patient = DN_Patient::where('phone_no1', $request->pateintphone)->first();

            if (!$patient) {
                // 2. If patient doesn't exist, parse the full name string into parts
                $nameParts = explode(' ', trim($request->pateintname));
                $firstName = $nameParts[0] ?? 'Unknown';
                $middleName = $nameParts[1] ?? '';
                $lastName = isset($nameParts[2]) ? implode(' ', array_slice($nameParts, 2)) : '';

                // 3. Generate a new custom formatted system ID for the patient
                $patientCount = \App\Models\Clinic\DN_Patient::count();
                $nextPatientNum = \App\Models\Clinic\DN_Patient::formatID($patientCount + 1);
                $formattedPatientId = config('dn_constants.dn_patient_id_prefix', 'PT') . $nextPatientNum;

                // 4. Create the new patient record
                $patient = DN_Patient::create([
                    'patient_id'   => $formattedPatientId,
                    'first_name'   => $firstName,
                    'middle_name'  => $middleName,
                    'last_name'    => $lastName,
                    'phone_no1'    => $request->pateintphone,
                    'gender'       => $request->gender,
                    'reg_date'     => now()->toDateString(),
                    'status'       => 1, // Active by default
                ]);
            }

            // 5. Use the actual matched or newly created patient ID for this appointment
            $pairs['pateintname'] = $request->pateintname;
            $pairs['pateintphoneno'] = $request->pateintphone;
            $pairs['forConsultancy'] = 1;
            $pairs['gender'] = $request->gender;
            $pairs['patient_id'] = $patient->id; // Primary key ID of the record
        } else {
            // For regular appointments - use existing patient_id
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
            $pairs['case_type'] = config('dn_constants.new_case_type');
        }

        $record = DN_Appointment::updateOrCreate(['id' => $request->appointmentID], $pairs);

        // Log actions
        $action = $request->appointmentID ? "Edited" : "Created";
        $userid = Auth()->user()->id;
        \App\Models\actions::insert([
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

public function checkDuplicateAppointment(Request $request) {
    // We only check for regular patients (not consultancy)
    if (!$request->patient_id) {
        return response()->json(['exists' => false]);
    }
    $exists = DN_Appointment::where('patient_id', $request->patient_id)
        ->where('appointment_date', $request->appointment_date)
        ->whereNotIn('status', [
            config('dn_constants.cancelled_appointment_status'),
            config('dn_constants.expired_appointment_status'),
            config('dn_constants.completed_appointment_status'),
            config('dn_constants.closed_appointment_status'),
        ])
        ->exists();
    return response()->json(['exists' => $exists]);
}
public function getAppointment(Request $request, $id)
{
    $record = DN_Appointment::with([
        // 1. Patient metadata safe selector closure
        'patient' => function($query) {
            $query->select([
                'id', 'first_name', 'middle_name', 'last_name',
                'patient_id', 'drn_no', 'phone_no1', 'phone_no2',
                'blood_type', 'gender', 'birth_date', 'card_status', 'loyalty_status', 'age'
            ]);
        },

        // 2. Load relationships cleanly
        'doctor:id,Name',
        'nurse:id,Name',

        // 3. Normal entity models
        'queue',
        'vital_signs',
        'treatments',
        'radiography',
        'cases',
        'actions',
    ])
    ->select('dn_appointments.*')
    ->find($id);

    if (!$record) {
        return response()->json(['error' => 'Appointment not found'], 404);
    }

    $vitMed = [];
    $user = auth()->user();

    // =========================================================================
    // FILTER ACTIONS: Find the latest action matching specified statuses
    // =========================================================================
    $targetStatuses = ['assign', 'Transferred', 'Send', 'CheckIn'];

    $latestAction = \App\Models\actions::where([['pageid', $id], ['pagename', 'appointment']])
        ->whereIn('status', $targetStatuses)
        ->latest('id')
        ->first();

    // =========================================================================
    // CASE PROCESSING & COUNTS OPTIMIZATION
    // =========================================================================
    $patientCases = DentalCase::where('dn_patient_id', $record->patient_id)->get();
    $caseMap = $patientCases->pluck('case_no', 'dn_appointment_id')->toArray();

    $targetAppointmentIds = $patientCases->pluck('dn_appointment_id')
        ->push((int)$id)
        ->unique()
        ->filter()
        ->values()
        ->toArray();

    // Counts Optimization Queries
    $submittedtriage = DN_VitalSign::whereIn('appointment_id', $targetAppointmentIds)
        ->where('status', config('dn_constants.submitted_med_quest_status'))->count();

    $drafttriage = DN_VitalSign::whereIn('appointment_id', $targetAppointmentIds)
        ->where('status', config('dn_constants.draft_med_quest_status'))->count();

    $excludedStatuses = [config('dn_constants.completed_radiography_status'), config('dn_constants.void_radiography_status')];
    $laboratoryexcludedStatuses = [config('dn_constants.completed_laboratory_status'), config('dn_constants.void_laboratory_status')];
    $triagexcludedStatuses = [config('dn_constants.submitted_vital_sign_status'), config('dn_constants.void_vital_sign_status'), config('dn_constants.expired_vital_sign_status')];
    $prescrptionExludeStatuses = [config('dn_constants.verified_med_quest_status'), config('dn_constants.void_prescription_status')];

    // Dynamic config checks for laboratory type & verified status
    $labTypes = config('dn_options.laboratory_type', []);
    $externalKey = array_search('External', $labTypes) !== false ? array_search('External', $labTypes) : 1;
    $internalKey = array_search('Internal', $labTypes) !== false ? array_search('Internal', $labTypes) : 0;
    $verifiedLabStatus = config('dn_constants.verified_laboratory_status');

    $unfinishedRadiography = RadiographyRequest::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->whereNotIn('status', $excludedStatuses)
        ->count();

    // 🌟 INTEGRATED: Config-driven Laboratory query for Internal vs External types
    $unfinishedLaboratory = LabRequest::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->where(function ($query) use ($laboratoryexcludedStatuses, $verifiedLabStatus, $internalKey, $externalKey) {
            $query->where(function ($q) use ($laboratoryexcludedStatuses, $internalKey) {
                // Internal lab requests: Exclude completed & void
                $q->where('laboratory_type', $internalKey)
                  ->whereNotIn('status', $laboratoryexcludedStatuses);
            })->orWhere(function ($q) use ($laboratoryexcludedStatuses, $verifiedLabStatus, $externalKey) {
                // External lab requests: Exclude completed, void, AND verified status
                $externalExcluded = array_filter(array_merge($laboratoryexcludedStatuses, [$verifiedLabStatus]));

                $q->where('laboratory_type', $externalKey)
                  ->whereNotIn('status', $externalExcluded);
            });
        })
        ->count();

    $unfinishedTriage = DN_VitalSign::whereIn('appointment_id', $targetAppointmentIds)
        ->whereNotIn('status', $triagexcludedStatuses)
        ->count();

    $unfinishedprescrption = Prescription::whereIn('dn_appointment_id', $targetAppointmentIds)
        ->whereNotIn('status', $prescrptionExludeStatuses)
        ->count();

    // =========================================================================
    // VITAL SIGNS PERMISSIONS
    // =========================================================================
    if ($user->hasPermissionTo('View-Vital-Sign')) {
        $vitals = DN_VitalSign::with('encoder')->where('appointment_id', $id)->get();
        foreach ($vitals as $vital) {
            $vitMed[] = [
                'id' => $vital->id,
                'ref_no' => $vital->vital_sign_id,
                'collection_date' => $vital->created_at,
                'type' => $vital->remark ? [3 => 'Consult'] : [1 => 'Vital Sign'],
                'encoded_by' => $vital->encoder,
                'expires_on' => $vital->expires_on,
                'status' => $vital->status,
                'mode' => $vital->mode,
                'remark' => $vital->remark,
            ];
        }
    }

    // =========================================================================
    // MEDICAL QUESTIONNAIRE PERMISSIONS
    // =========================================================================
    if ($user->hasPermissionTo('View-Medical-Questionary')) {
        $medQuests = DN_patient_medical_question::where('appointment_id', $id)
            ->where('memberships_id', $record->patient_id)
            ->with('medicalQuestion')
            ->orderBy('id', 'desc')
            ->get();

        foreach ($medQuests as $mdQuest) {
            $vitMed[] = [
                'id' => $mdQuest->id,
                'ref_no' => $mdQuest->concent_id,
                'collection_date' => $mdQuest->created_at,
                'type' => [2 => 'Med. Question'],
                'encoded_by' => DN_patient_medical_question::encoder($mdQuest->users_id),
                'expires_on' => $mdQuest->expires_on,
                'status' => $mdQuest->status,
                'mode' => $mdQuest->mode,
                'concent_type' => $mdQuest->medicalQuestion->service_type ?? null,
                'form_id' => $mdQuest->medical_question_id,
            ];
        }
    }

    $caseData = $record->cases->first();

    return response()->json([
        'success' => 200,
        'submitted_triage' => $submittedtriage,
        'draft_triage' => $drafttriage,
        'unfinishedRadiography' => $unfinishedRadiography,
        'unfinishedLaboratory' => $unfinishedLaboratory,
        'unfinishedTriage' => $unfinishedTriage,
        'unfinishedPrescription' => $unfinishedprescrption,
        'appointment' => $record,
        'vitMed' => $vitMed,

        'latest_action' => $latestAction ? [
            'id' => $latestAction->id,
            'action' => $latestAction->action,
            'status' => $latestAction->status,
            'remarks' => $latestAction->reason ?? '—',
            'created_at' => $latestAction->created_at ? $latestAction->created_at->toDateTimeString() : null,
        ] : null,

        'case_info' => $caseData ? [
            'id' => $caseData->id,
            'case_no' => $caseData->case_no,
            'pivot_title' => $caseData->pivot->title ?? '—',
            'description' => $caseData->pivot->description ?? '—',
            'status' => $caseData->status
        ] : null,
    ]);
}

public function getVitalSigns($appointment_id)
{
    // 1. Load the main appointment
    $appointment = DN_Appointment::with(['cases', 'patient'])->find($appointment_id);
    if (!$appointment) {
        return datatables()->of(collect([]))->toJson();
    }
    // Force the sanctum guard to catch the Bearer token
    $user = auth('sanctum')->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }
    // 2. Setup Patient History IDs & Maps
    $patientCases = DentalCase::where('dn_patient_id', $appointment->patient_id)->get();
    $caseMap = $patientCases->pluck('case_no', 'dn_appointment_id')->toArray();
    $targetAppointmentIds = $patientCases->pluck('dn_appointment_id')
        ->push((int)$appointment_id)
        ->unique()
        ->values()
        ->toArray();

    $appointments = DN_Appointment::whereIn('id', $targetAppointmentIds)->get();
    $appointmentMap = $appointments->pluck('appointment_no', 'id')->toArray();
    $isRequestMap = $appointments->pluck('isrequest', 'id')->toArray();

    // 3. Initialize collections
    $vitals = collect();
    $medQuests = collect();

    // 4. Permission Check: Vital Signs
    // This ensures if permission is missing, NO rows are added to the collection.
    if ($user->hasPermissionTo('View-Vital-Sign')) {
        $vitalsData = DN_VitalSign::with(['encoder', 'doctor'])
            ->whereIn('appointment_id', $targetAppointmentIds)
            ->get();
        $vitals = $vitalsData->map(fn($item) =>
            $this->transformRecord($item, $appointmentMap, $caseMap, 'vital', $isRequestMap)
        );
    }

    // 5. Permission Check: Medical Questionnaire
    if ($user->hasPermissionTo('View-Medical-Questionary')) {
        $medQuestsData = DN_patient_medical_question::with('medicalQuestion')
            ->whereIn('appointment_id', $targetAppointmentIds)
            ->where('memberships_id', $appointment->patient_id)
            ->get();

        $medQuests = $medQuestsData->map(fn($item) =>
            $this->transformRecord($item, $appointmentMap, $caseMap, 'med_quest', $isRequestMap)
        );
    }

    // 6. Final Merge
    // If user has no permissions, $vitals and $medQuests stay empty, returning 0 rows.
    $finalData = $vitals->concat($medQuests)->sortByDesc('id')->values();

    return datatables()->of($finalData)->addIndexColumn()->toJson();
}
private function transformRecord($item, $appointmentMap, $caseMap, $sourceType, $isRequestMap = [])
{
    $isMedQuest = ($sourceType === 'med_quest');

    /**
     * Determine Doctor Name:
     * 1. If it's a Vital Sign, check the direct doctor relationship first.
     * 2. Fallback to 'N/A' if it wasn't a requested triage.
     */
    $doctorName = 'N/A';
    if (!$isMedQuest) {
        // Use the relationship from the dn_vital_signs table
        if ($item->doctor) {
            $doctorName = $item->doctor->Name;
        }
        // Backward compatibility: check if the appointment itself was a request

    }

    return [
        'id'              => $item->id,
        'case_no'         => $caseMap[$item->appointment_id] ?? 'N/A',
        'appointment_no'  => $appointmentMap[$item->appointment_id] ?? 'N/A',
        'doctor_name'     => $doctorName,
        'ref_no'          => $isMedQuest ? $item->concent_id : $item->vital_sign_id,
        'collection_date' => $item->created_at->format('Y-m-d'),
        'type'            => $isMedQuest ? 'Med. Question' : ($item->remark ? 'Consult' : 'Vital Sign'),
        'encoded_by'      => $isMedQuest
                            ? (DN_patient_medical_question::encoder($item->users_id)->FullName ?? 'N/A')
                            : ($item->encoder->FullName ?? 'System'),
        'expires_on'      => $item->expires_on
                            ? \Carbon\Carbon::parse($item->expires_on)->format('Y-m-d')
                            : 'N/A',
        'status'          => $item->status,
        'mode'            => $item->mode,
        'remark'          => $isMedQuest ? null : $item->remark,
        'concent_type'    => $isMedQuest ? ($item->medicalQuestion->service_type ?? null) : null,
        'form_id'         => $isMedQuest ? $item->medical_question_id : null,
        'is_med_quest'    => $isMedQuest
    ];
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
        \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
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
        \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Treatment is initiated", 'status' => "Treatment is initiated", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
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
        \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Undo Void", 'status' => "Undo", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $this->broadcastUpdate($rec, "undo", 'appointment');
        $result['success'] = true;
        $result['status'] = "Appointment Undo void successfully";
        return response()->json($result);
    }
    public function logAction($appointmentId, $pagename, $action, $status, $reason = null)
    {
        $userid = Auth()->user()->id;
        \App\Models\actions::create([
            'user_id' => $userid, // Default to 1 if no authenticated user
            'pageid' => $appointmentId ?? 1,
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
    return DB::transaction(function () use ($request, $id) {
        // 1. Find the Appointment or Fail
        $rec = DN_Appointment::findOrFail($id);

        // 2. Revert Appointment Status and Treatment flag
        $rec->update([
            'istreatment' => 0,
            'havecase'    => 0, // Ensure we clear the case flag too
            'status'      => config('dn_constants.scheduled_appointment_status'),
            'is_priority' => 0, // Reset priority if it was set during check-in
        ]);

        // 3. PHYSICAL DELETE of the Queue Record for today
        // This ensures the next count() + 1 calculation remains clean.
        DN_Queue::where('appointment_id', $id)
            ->whereDate('created_at', today())
            ->delete();

        // 4. Log the Action for security/audit
        $this->logAction($id, "appointment", "Undo check-in: " . $request->reason, "Undo");

        // 5. Live Broadcast to the Waiting Room monitors
        $this->broadcastUpdate($rec, "undo", 'appointment');

        return response()->json([
            'success' => true,
            'status'  => "Appointment check-in deleted. Queue slot is now free."
        ]);
    });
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
        $rec->is_priority = 0; // Reset priority when moving back to triage
        $rec->save();
        // This ensures only the correct record is targeted and allows for model events to fire
        DN_Queue::where('appointment_id', $id)->each(function ($queue) {
            $queue->update([
                'status'    => config('dn_constants.checked_in_queue_status'),
                'queue_for' => config('dn_constants.queue_for_triage')
            ]);
        });

        // save action log
        $userid = Auth()->user()->id;
        $this->logAction($id, "appointment", "Undo check in", "Back", $reason);
        $this->broadcastUpdate($rec, "backtriage", 'appointment');
        // response content
        $result['success'] = true;
        $result['status'] = "Appointment is back to triage successfully";
        return response()->json($result);
    }

    public function callAppointment(Request $request, $id)
{
    // 1. Eager load appointment and relations to save DB trips
    $queueRec = DN_Queue::with(['appointment.radiography'])->find($id);
    if (!$queueRec) {
        return response()->json(['success' => false, 'status' => 'Queue record not found'], 404);
    }
    $appointment = $queueRec->appointment;
    $queueFor = (int) $queueRec->queue_for;
    $today = $queueRec->created_at->toDateString();

    // Determine the "In-Chair" status based on Triage vs. Treatment
    $isTriage = ($queueFor === (int) config('dn_constants.queue_for_triage'));
    $isConsultation = ($queueFor === (int) config('dn_constants.queue_for_consultation'));

    $inChairStatus = $isTriage
        ? config('dn_constants.triage_in_chair_appointment_status')
        : config('dn_constants.in_chair_appointment_status');

    if (!$request->skip_queue) {
        /**
         * 2. CHECK FOR PRECEDING WAITING PATIENTS
         * Logic: In Triage, check the whole room. In Treatment/Consultation, check ONLY this doctor's list.
         */
        $precedingQuery = DN_Queue::where('id', '!=', $id)
            ->where('queue_for', $queueFor)
            ->whereDate('created_at', $today)
            ->whereRaw('CAST(REGEXP_REPLACE(queue_no, "[^0-9]", "") AS UNSIGNED) < ?', [
                (int) preg_replace('/[^0-9]/', '', $queueRec->queue_no)
            ])
            ->where('status', config('dn_constants.checked_in_queue_status'))
            ->whereHas('appointment', fn($q) => $q->where('is_priority', $appointment->is_priority));

        // APPLY DOCTOR CONSTRAINT ONLY IF NOT TRIAGE
        if (!$isTriage) {
            $precedingQuery->where('assigned_doctor', $queueRec->assigned_doctor);
        }

        $precedingWaiting = $precedingQuery->with('appointment:id,appointment_no')->get();
        if ($precedingWaiting->isNotEmpty()) {
            $nos = $precedingWaiting->pluck('appointment.appointment_no')->implode(',');
            return response()->json([
                'errors' => [
                    'call_error' => "There are {$precedingWaiting->count()} patients in the queue before this patient! Are you sure you want to call this patient?",
                    'nos' => $nos,
                    'inChairStatus' => $inChairStatus,
                    'queueFor' => $queueFor
                ]
            ], 401);
        }

        /**
         * 3. CHECK FOR PATIENTS CURRENTLY "IN-CHAIR"
         */
        $inChairQuery = DN_Queue::where('id', '!=', $id)
            ->where('queue_for', $queueFor)
            ->whereDate('created_at', $today)
            ->whereHas('appointment', function ($query) use ($inChairStatus) {
                $query->where('status', $inChairStatus);
            });

        // APPLY DOCTOR CONSTRAINT ONLY IF NOT TRIAGE
        if (!$isTriage) {
            $inChairQuery->where('assigned_doctor', $queueRec->assigned_doctor);
        }

        $activeInChair = $inChairQuery->with('appointment:id,appointment_no')->get();
        if ($activeInChair->isNotEmpty()) {
            $nos = $activeInChair->pluck('appointment.appointment_no')->implode(',');
            $inChairCount = $activeInChair->count();
            $queueName = config('dn_options.queue_for.' . $queueFor);
            return response()->json([
                'errors' => [
                    'call_error' => "There are ($inChairCount) in chair for $queueName patients. Are you sure you want to call this new patient?",
                    'nos' => $nos,
                    'inChairStatus' => $inChairStatus,
                    'queueFor' => $queueFor
                ]
            ], 401);
        }
    }

    // --- 4. PROCESSING THE CALL (Atomic Update) ---
    return \DB::transaction(function () use ($queueRec, $appointment, $queueFor, $isTriage, $isConsultation) {

        // Match the correct queue log target status string
        $newQueueStatus = match ($queueFor) {
            (int) config('dn_constants.queue_for_triage')  => config('dn_constants.queue_called_for_triage_status'),
            (int) config('dn_constants.queue_for_consultation') => config('dn_constants.queue_called_for_consultation_status'),
            default                                        => config('dn_constants.queue_called_for_treatment_status'),
        };

        // Update Queue Record
        $queueRec->update([
            'status'    => $newQueueStatus,
            'call_time' => now()
        ]);

        // Determine new Appointment Status
        if ($isConsultation) {
            $newStatus = config('dn_constants.consult_called_appointment_status');
        } elseif ($isTriage) {
            $newStatus = config('dn_constants.triage_called_appointment_status');
        } else {
            $newStatus = config('dn_constants.called_appointment_status');
        }

        $appointment->update(['status' => $newStatus]);

        // Extract raw trailing sequence integer from composite alpha prefix (e.g., 'P3' -> 3)
        $rawLastNumber = (int) preg_replace('/[^0-9]/', '', $queueRec->queue_no);

        // 🌟 5. WRITE IMMUTABLE ENTRY TO HISTORY LEDGER
        DN_QueueSequenceHistory::create([
            'appointment_id' => $appointment->id,
            'date'           => now()->toDateString(),
            'doctor_id'      => $queueRec->assigned_doctor,
            'assign_to'      => $queueRec->assigned_doctor, // Self-assigned calling target
            'patient_id'     => $appointment->patient_id,
            'queue_for'      => $queueFor,
            'status'         => $newQueueStatus, // Logs the specific 'Called' status value
            'last_number'    => $rawLastNumber,  // Keeps their assigned token number constant
            'is_priority'    => (int) $appointment->is_priority,
            'action_by'      => auth()->id(),    // Identifies the doctor/user executing the call action
        ]);

        // 6. Logging & Broadcasting
        $queueName = config('dn_options.queue_for.' . $queueFor, 'Service');
        if ($queueRec->istreatment == config('dn_constants.send-to-treatment')) {
            $queueName = 'Treatment';
        }

        $this->logAction($appointment->id, "appointment", "On call, for $queueName", "OnCall", "");

        if (method_exists($this, 'broadcastUpdate')) {
            $this->broadcastUpdate($appointment, "Oncall", 'appointment');
        }

        // Return current "In-Chair" status for UI handling
        $finalInChairStatus = $isTriage
            ? config('dn_constants.triage_in_chair_appointment_status')
            : config('dn_constants.in_chair_queue_status');

        return response()->json([
            'success'       => true,
            'status'        => "Appointment Called successfully",
            'inChairStatus' => $finalInChairStatus,
            'queueFor'      => $queueFor
        ]);
    });
}

public function inchairAppointment(Request $request, $id)
{
    return DB::transaction(function () use ($id) {
        // 1. Fetch Queue Item & Appointment
        $queueItem = DN_Queue::findOrFail($id);
        $queueFor  = (int) $queueItem->queue_for;
        $appointment = DN_Appointment::with('radiography')->findOrFail($queueItem->appointment_id);
        // Check if treatment status overrides the current queue context
        if (in_array($appointment->istreatment, [
            config('dn_constants.send-to-treatment'),
            config('dn_constants.initiate-treatment')
        ])) {
            $queueFor = (int) config('dn_constants.queue_for_treatment');
        }
        // 2. Determine Dynamic Queue, Appointment, and Sequence Log Statuses
        $dynamicQueueStatus   = null;
        $lookupSequenceStatus = null;
        $logstatus            = null;
        // Check if the appointment type or queue context is explicitly Consultation
        $consultationType = (int) config('dn_constants.consultation_appointment_type');
        $isConsultancy    = ((int) $appointment->appointment_type === $consultationType)
                            || ($queueFor === (int) config('dn_constants.queue_for_consultation'));

        if ($isConsultancy) {
            $queueFor = (int) config('dn_constants.queue_for_consultation');

            // Appointment & Queue Statuses for Consultation
            $appointment->status = config('dn_constants.consult_in_chair_appointment_status');
            $dynamicQueueStatus  = config('dn_constants.in_chair_queue_for_consultation_status') ?? config('dn_constants.in_chair_queue_for_triage_status');
            // Sequence Lookup & Log Statuses for Consultation
            $lookupSequenceStatus = config('dn_constants.queue_waiting_for_consult_status') ?? config('dn_constants.queue_checkin_for_triage_status');
            $logstatus  = config('dn_constants.queue_inchair_for_consult_status') ?? config('dn_constants.queue_inchair_for_triage_status');

        } elseif ($queueFor === (int) config('dn_constants.queue_for_treatment')) {
            $appointment->status = config('dn_constants.in_chair_appointment_status');
            $dynamicQueueStatus  = config('dn_constants.in_chair_queue_for_treatment_status');

            $lookupSequenceStatus = config('dn_constants.queue_waiting_for_treatment_queue_status');
            $logstatus            = config('dn_constants.queue_inchair_for_treatment_status');

        } elseif ($queueFor === (int) config('dn_constants.queue_for_triage')) {
            $appointment->status = config('dn_constants.triage_in_chair_appointment_status');
            $dynamicQueueStatus  = config('dn_constants.in_chair_queue_for_triage_status')
                ?? config('dn_constants.in_chair_queue_status');

            $lookupSequenceStatus = config('dn_constants.queue_checkin_for_triage_status');
            $logstatus            = config('dn_constants.queue_inchair_for_triage_status');
        }

        // Fallback for queue status if constants aren't fully configured
        $dynamicQueueStatus = $dynamicQueueStatus ?? config('dn_constants.in_chair_queue_status');

        // 3. Update Queue Record
        $queueItem->status        = $dynamicQueueStatus;
        $queueItem->in_chair_time = now();
        $queueItem->save();

        // 4. Log Actions
        $queueForWord = config('dn_options.queue_for.' . $queueFor, 'Consultation');
        $memo         = '';

        $this->logAction($queueItem->id, "queue", "In-chair, for " . $queueForWord, "Inchair", $memo);

        $appointment->save();
        $this->logAction($appointment->id, "appointment", "In-chair, for " . $queueForWord, "In-chair, for " . $queueForWord, $memo);

        // 5. Sequence Audit & History Tracking
        $todayDate = now()->toDateString();

        if ($lookupSequenceStatus !== null) {
            $doctorId = $appointment->assigned_doctor
                ?? config('dn_constants.default_consult_doctor_id', 10);

            // Look up existing active sequence token
            $existingSequence = DN_QueueSequence::where('date', $todayDate)
                ->where('queue_for', $queueFor)
                ->where('status', $lookupSequenceStatus)
                ->where('patient_id', $appointment->patient_id)
                ->where('doctor_id', $doctorId)
                ->first();

            // Extract sequence token or parse numeric tail from queue_no as fallback
            $tokenNumber = $existingSequence
                ? $existingSequence->last_number
                : (int) preg_replace('/[^0-9]/', '', $queueItem->queue_no);

            // Record history step
            DN_QueueSequenceHistory::create([
                'appointment_id' => $appointment->id,
                'date'           => $todayDate,
                'patient_id'     => $appointment->patient_id,
                'queue_for'      => $queueFor,
                'doctor_id'      => $doctorId,
                'assign_to'      => $doctorId,
                'status'         => $logstatus,
                'last_number'    => $tokenNumber,
                'is_priority'    => $appointment->is_priority ?? 0,
                'action_by'      => auth()->id(),
            ]);
        }

        // 6. Global Real-time Broadcast
        $this->broadcastUpdate($appointment, "inchair", 'appointment');

        return response()->json([
            'success' => true,
            'status'  => "Appointment In-chair successfully tracked"
        ]);
    });
}
public function absentOnCallAppointment(Request $request, $id)
{
    // 1. Pre-fetch Auth and Time (Safe side)
    $user = auth()->user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    $userid = $user->id;
    $queue = DN_Queue::find($id);
    if (!$queue) {
        return response()->json(['success' => false, 'message' => 'Queue record not found'], 404);
    }
    $appointment = DN_Appointment::find($queue->appointment_id);
    if (!$appointment) {
        return response()->json(['success' => false, 'message' => 'Linked appointment not found'], 404);
    }
    // 2. Logic Determination
    $currentStatus = (int)$appointment->status;
    $newStatus = null;
    if ($currentStatus === (int)config('dn_constants.triage_called_appointment_status')) {
        $newStatus = config('dn_constants.absent_on_call_appointment_status');
    }
    elseif ($currentStatus === (int)config('dn_constants.called_appointment_status')) {
        $newStatus = config('dn_constants.absent_on_call_for_treatment_appointment_status');
    }
    if (!$newStatus) {
        return response()->json(['success' => false, 'message' => 'Patient is not in a "Called" status.'], 400);
    }
    try {
        // Execute DB changes
        \DB::transaction(function () use ($queue, $appointment, $newStatus, $userid) {
            $now = \Carbon\Carbon::now();
            $nowAddis = $now->copy()->setTimezone('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A');

            $queue->update(['status' => $newStatus]);
            $appointment->update(['status' => $newStatus]);

            // Batch Log Creation
            $logs = [
                [
                    'user_id'    => $userid,
                    'pageid'     => $queue->id,
                    'pagename'   => "queue",
                    'action'     => "Absent on call",
                    'status'     => "Absent",
                    'time'       => $nowAddis,
                    'created_at' => $now,
                    'updated_at' => $now
                ],
                [
                    'user_id'    => $userid,
                    'pageid'     => $appointment->id,
                    'pagename'   => "appointment",
                    'action'     => "Absent on call",
                    'status'     => "Absent",
                    'time'       => $nowAddis,
                    'created_at' => $now,
                    'updated_at' => $now
                ]
            ];

            \App\Models\actions::insert($logs);
        });

        // 3. Broadcast AFTER successful transaction
        $this->broadcastUpdate($appointment, "absent", 'appointment');

        return response()->json([
            'success' => true,
            'new_status' => $newStatus,
            'status' => "Appointment marked as Absent successfully"
        ]);

    } catch (\Exception $e) {
        \Log::error("Absent Status Update Failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Server Error: Unable to update status.'
        ], 500);
    }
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
            $drEmp = \App\Models\employe::find($request->assigned_doctor);
            $drName = $drEmp ? $drEmp->Name : 'N/A';
            $drMemo .= "<br><b class='text-muted'><u>Assigned to: </u></b>" . $drName;
            $drMemo .= "<br><b class='text-muted'><u>Memo: </u></b>" . $request->remark;
            $ques = DN_Queue::where('appointment_id', '=', $apptID)->first();
            $ques->assigned_doctor = $appt->assigned_doctor;
            $ques->doctor_room_no = $appt->doctor_room_no;
            $ques->queue_for = config('dn_constants.queue_for_treatment');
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
            \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Send to treatment, for ".$queueForWord, 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            // checkin log
            \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Send to treatment, for ".$queueForWord, 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $drMemo]);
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
    $queue = $this->updateQueueForTransfer($request, $appt->id, config('dn_constants.queue_assigned_treatment_queue_status'));
    // Log actions
    $this->logTransferActions($request, $appt->id, $memo);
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

private function handleSendToTreatment(Request $request, DN_Appointment $appt)
{
    DB::beginTransaction();
    try {
        // Update appointment with doctor assignment
        $this->updateAppointmentWithDoctor($appt, $request);

        // Build memo for action log
        $memo = $this->buildAssignmentMemo($request);

        $queue = $this->updateQueueForTransfer($request, $appt->id, config('dn_constants.queue_send_to_for_treatment_status'));

        $decode = fn($val) => $val ? base64_decode($val) : null;

        // Update appointment for treatment
        $appt->appointment_given_for = $decode($request->input('appointment_given_for'));
        $appt->dental_chart = $request->input('dental_chart_data');
        $appt->status = config('dn_constants.waiting_appointment_status');
        $appt->istreatment = config('dn_constants.send-to-treatment');

        // --- NEW LOGIC: Generate Dental Case if none exists ---
        if ($appt->havecase == 0) {
            $dentalCase = new DentalCase();
            $dentalCase->dn_appointment_id = $appt->id;
            $dentalCase->dn_patient_id = $appt->patient_id; // Assuming patient_id exists on DN_Appointment
            $dentalCase->doctor_id = $request->input('assign_assigned_doctor'); // From the assignment

            // Generate Case Number
            $count = DentalCase::count();
            $nextNum = DentalCase::formatID($count + 1);
            $dentalCase->case_no =  config('dn_constants.case_prefix'). $nextNum. '/'. config('dn_constants.curr_fiscal_year_code');

            $dentalCase->title = 'Case for Appointment #' . $appt->appointment_no;
            $dentalCase->start_date = now();
            $dentalCase->status = config('dn_constants.active_case_status');
            $dentalCase->save();

            $appt->cases()->attach($dentalCase->id, [
                'title' => 'Initial Case Opening',
                'description' => 'Automatically created from Appointment: ' . $appt->appointment_no
            ]);

            // Mark appointment as having a case
            $appt->havecase = 1;
            $appt->case_id = $dentalCase->id;
        }

        $appt->save();

        // Update Queue
        $ques = DN_Queue::where('appointment_id', $appt->id)->first();
        if ($ques) {
            $ques->queue_for = config('dn_constants.queue_for_treatment');
            $ques->status = config('dn_constants.waiting_queue_status');
            $ques->save();
        }

        $this->broadcastUpdate($appt, 'send', 'appointment');

        $this->logAction($appt->id, "appointment", "Send to treatment(Case# created)", "Send", $memo);

        DB::commit();

        return response()->json([
            'success' => true,
            'data' => $appt,
            'status' => 'Successfully sent to treatment and case initialized'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
/**
    * Handle follow-up appointment creation
    */
private function handleFollowUpAppointment(Request $request, DN_Appointment $originalAppt)
{
    // 1. Create new follow-up appointment
    $newAppointment = $this->createFollowUpAppointment($request, $originalAppt);

    // Log creation of follow-up appointment
    $this->logAction($newAppointment->id, "appointment", "Created follow-up appointment from #" . $originalAppt->appointment_no, "Created", "Scheduled for: " . $request->assign_appointment_date . " " . ($request->assign_appointment_time ?: 'No specific time'));

    $decode = function($val) {
        return $val ? base64_decode($val) : null;
    };

    // 2. Update status of treatments and LOG each one
    $voidStatus = config('dn_constants.void_treatment_status');
    $submitStatus = config('dn_constants.submitted_treatment_status');

    // Fetch non-void treatments
    $treatments = $originalAppt->treatments()->where('status', '!=', $voidStatus)->get();

    foreach ($treatments as $treatment) {
        $treatment->status = $submitStatus;
        $treatment->save();

        // Log individual treatment submission during follow-up creation
        $this->logAction(
            $treatment->id,
            "treatment",
            "Treatment submitted on Follow-up creation",
            "submit",
            "Linked to Follow-up Appt #" . $newAppointment->appointment_no
        );
    }

    // 3. Update original appointment status to completed
    $originalAppt->dental_chart = $request->input('dental_chart_data');
    $originalAppt->appointment_given_for = $decode($request->input('appointment_given_for'));
    $originalAppt->status = config('dn_constants.checkout_appointment_status');
    $originalAppt->save();

        $todayDate = now()->toDateString();
        $queueFor = config('dn_constants.queue_for_treatment');
    // 1. Build the base query using the dynamic $queueFor variable
        $sequenceQuery = DN_QueueSequence::where('date', $todayDate)
        ->where('patient_id', $originalAppt->patient_id)
        ->where('queue_for', $queueFor) // 🌟 FIX: Uses your actual variable instead of a hardcoded config

        // 2. Conditionally append doctor_id ONLY if the target lane is NOT triage
        // 🌟 FIX: Swapped out $appointment->queue_for for the correct $queueFor variable
        ->when($queueFor !== config('dn_constants.queue_for_triage'), function ($query) use ($originalAppt) {
            return $query->where('doctor_id', $originalAppt->assigned_doctor);
        });

    // 3. Execute a safe, targeted mass update if the query conditions find a match
    if ($sequenceQuery->exists()) {
        $sequenceQuery->update([
            'status' => config('dn_constants.queue_check_out_status'),
        ]);
    }

    // Log completion of original appointment
    $this->logAction($originalAppt->id, "appointment", "Check Out (Next APPt#" . $newAppointment->appointment_no . ")", "Checkout");

    $this->broadcastUpdate($newAppointment, 'Created', 'appointment');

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
private function buildAssignmentMemo(Request $request, $appointment = null): string
{
    $memo = "";
    $flag = strtolower($request->input('assigmentflag', '')); // 'transfer', 'send', etc.

    // 1. Resolve the appointment model with its base relationships if missing
    if (!$appointment && $request->filled('phyiscianapptointid')) {
        $appointment = \App\Models\Clinic\DN_Appointment::with(['doctor:id,Name', 'nurse:id,Name'])
            ->find($request->phyiscianapptointid);
    }

    // 2. Safely extract baseline or previously assigned names from the columns
    $currentDoctorName = 'Triage Room';
    if ($appointment) {
        if ($appointment->assigned_doctor) {
            // Find the employee matching the ID stored in the assigned_doctor column
            $oldDoc = \App\Models\employe::find($appointment->assigned_doctor);
            $currentDoctorName = $oldDoc ? $oldDoc->Name : 'Triage Room';
        } else {
            $currentDoctorName = $appointment->doctor->Name ?? 'Triage Room';
        }
    }

    // =========================================================================
    // CONDITION A: TRANSFER FLAG (Doctor to New Doctor)
    // =========================================================================
    if ($flag === 'transfer' && $request->filled('assign_assigned_doctor')) {
        $newDoctor = \App\Models\employe::find($request->assign_assigned_doctor);
        $newDoctorName = $newDoctor ? $newDoctor->Name : 'N/A';

        $memo .= "<br><b><u>Doctor Assignment (Transfer):</u></b> {$currentDoctorName} <i class='fa-solid fa-arrow-right mx-25 text-muted'></i> {$newDoctorName}";
    }

    // =========================================================================
    // CONDITION B: SEND FLAG (Assigned Nurse to Doctor)
    // =========================================================================
    elseif ($flag === 'sendtreatment' && $request->filled('assign_assigned_doctor')) {
        $newDoctor = \App\Models\employe::find($request->assign_assigned_doctor);
        $newDoctorName = $newDoctor ? $newDoctor->Name : 'N/A';

        // Lookup the nurse using the assigned_nurse column ID
        $fromNurseName = 'Triage Room';
        if ($appointment) {
            if ($appointment->assigned_nurse) {
                $oldNurse = \App\Models\employe::find($appointment->assigned_nurse);
                $fromNurseName = $oldNurse ? $oldNurse->Name : 'Triage Room';
            } else {
                $fromNurseName = $appointment->nurse->Name ?? 'Triage Room';
            }
        }

        $memo .= "<br><b><u>Assignment (Send):</u></b> {$fromNurseName} <i class='fa-solid fa-arrow-right mx-25 text-muted'></i> {$newDoctorName}";
    }

    // =========================================================================
    // DEFAULT / FALLBACK FLOW (If no flags match but assignments exist)
    // =========================================================================
    else {
        // Fallback Doctor Assignment
        if ($request->filled('assign_assigned_doctor')) {
            $newDoctor = \App\Models\employe::find($request->assign_assigned_doctor);
            $newDoctorName = $newDoctor ? $newDoctor->Name : 'N/A';
            $memo .= "<br><b><u>Doctor Assignment:</u></b> {$currentDoctorName} <i class='fa-solid fa-arrow-right mx-25 text-muted'></i> {$newDoctorName}";
        }

        // Fallback Nurse Assignment
        if ($request->filled('assign_assigned_nurse')) {
            $newNurse = \App\Models\employe::find($request->assign_assigned_nurse);
            $newNurseName = $newNurse ? $newNurse->Name : 'N/A';

            $fromNurseName = 'Triage Room';
            if ($appointment) {
                if ($appointment->assigned_nurse) {
                    $oldNurse = \App\Models\employe::find($appointment->assigned_nurse);
                    $fromNurseName = $oldNurse ? $oldNurse->Name : 'Triage Room';
                } else {
                    $fromNurseName = $appointment->nurse->Name ?? 'Triage Room';
                }
            }

            $memo .= "<br><b><u>Nurse Assignment:</u></b> {$fromNurseName} <i class='fa-solid fa-arrow-right mx-25 text-muted'></i> {$newNurseName}";
        }
    }

    // 4. Handle Memo / Appointment Data Text Processing
    $appointmentInfo = $request->appointment_given_for
        ? base64_decode($request->appointment_given_for)
        : '';

    if (trim($appointmentInfo) === '<p></p>' || empty(trim($appointmentInfo))) {
        $appointmentInfo = '—';
    }

    $memo .= "<br><b><u>Memo:</u></b> {$appointmentInfo}";

    return $memo;
}
public function updateQueueForTransfer(Request $request, $appointmentId, $queueStatus)
{
    return DB::transaction(function () use ($request, $appointmentId, $queueStatus) {
        // 1. Fetch existing Queue and Appointment records with a pessimistic lock
        $queue = DN_Queue::with('appointment')
            ->where('appointment_id', $appointmentId)
            ->whereDate('created_at', today())
            ->lockForUpdate()
            ->first();

        if (!$queue || !$queue->appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Active queue or appointment record not found for today.'
            ], 404);
        }

        $appt = $queue->appointment;
        $newDoctorId = $request->assign_assigned_doctor;
        $today = now()->toDateString();
        $currentUserId = auth()->id();
        $isPriority = (int)$request->assign_is_priority;

        // Determine target tracking conditions, explicit status metrics, and dynamic $queueFor context
        if ((int)$queueStatus === (int)config('dn_constants.queue_assigned_treatment_queue_status')) {
            $previousQueueFor = config('dn_constants.queue_for_treatment');
            $historyCalculatedStatus = config('dn_constants.queue_assigned_treatment_queue_status');
            $queueFor = config('dn_constants.queue_for_treatment');
        } elseif ((int)$queueStatus === (int)config('dn_constants.queue_assigned_consultation_queue_status')) {
            $previousQueueFor = config('dn_constants.queue_for_consultation');
            $historyCalculatedStatus = config('dn_constants.queue_assigned_consultation_queue_status');
            $queueFor = config('dn_constants.queue_for_consultation');
        } else {
            $previousQueueFor = config('dn_constants.queue_for_triage');
            $historyCalculatedStatus = config('dn_constants.queue_send_to_for_treatment_status');

            // Check if incoming appt/request is consultation
            $isConsultationAppt = ((int)$appt->appointment_type === (int)config('dn_constants.consultation_appointment_type'))
                || ((int)$queue->queue_for === (int)config('dn_constants.queue_for_consultation'));

            $queueFor = $isConsultationAppt ? config('dn_constants.queue_for_consultation') : config('dn_constants.queue_for_treatment');
        }

        // =======================================================================
        // PREPARE POOLED QUEUE TYPES
        // =======================================================================
        // Combine Consultation and Treatment into a unified domain array for sequence lookup & max calculation
        $consultationType = config('dn_constants.queue_for_consultation');
        $treatmentType    = config('dn_constants.queue_for_treatment');

        if (in_array($queueFor, [$consultationType, $treatmentType])) {
            $pooledQueueTypes = [$consultationType, $treatmentType];
        } else {
            $pooledQueueTypes = [$queueFor];
        }

        // =======================================================================
        // STEP 2: LOG PREVIOUS (DEPARTURE) STATUS TO HISTORY
        // =======================================================================
        $prevDoctorId = ((int)$previousQueueFor === (int)config('dn_constants.queue_for_triage'))
            ? 10
            : ($appt->assigned_doctor ?? 10);

        $prevActiveSequence = DN_QueueSequence::where('date', $today)
            ->where('doctor_id', $prevDoctorId)
            ->whereIn('queue_for', $pooledQueueTypes)
            ->where('patient_id', $appt->patient_id)
            ->first();

        $prevTokenNo = $prevActiveSequence
            ? $prevActiveSequence->last_number
            : (int) preg_replace('/[^0-9]/', '', $queue->queue_no);

        DN_QueueSequenceHistory::create([
            'appointment_id' => $appointmentId,
            'date'           => $today,
            'patient_id'     => $appt->patient_id,
            'queue_for'      => $previousQueueFor,
            'doctor_id'      => $prevDoctorId,
            'assign_to'      => $newDoctorId,
            'status'         => $historyCalculatedStatus,
            'last_number'    => $prevTokenNo,
            'is_priority'    => (int)$appt->is_priority,
            'action_by'      => $currentUserId,
        ]);

        // =======================================================================
        // 🔒 STEP 3: LOOKUP/LOCK OPERATIONAL SEQUENCE AND GENERATE TOKEN
        // =======================================================================

        // Look up if this specific patient already has a sequence record line under this doctor today in the pool
        $sequence = DN_QueueSequence::where('date', $today)
            ->where('doctor_id', $newDoctorId)
            ->whereIn('queue_for', $pooledQueueTypes)
            ->where('patient_id', $appt->patient_id)
            ->lockForUpdate()
            ->first();

        if ($sequence && (int)$sequence->last_number > 0) {
            $nextNo = (int)$sequence->last_number;
        } else {
            // Calculate global max counter across the combined pool
            $currentGlobalMax = DN_QueueSequence::where('date', $today)
                ->where('doctor_id', $newDoctorId)
                ->whereIn('queue_for', $pooledQueueTypes)
                ->max('last_number');

            $nextNo = ((int)$currentGlobalMax) + 1;

            if (!$sequence) {
                $sequence = new DN_QueueSequence([
                    'date'        => $today,
                    'doctor_id'   => $newDoctorId,
                    'patient_id'  => $appt->patient_id,
                    'is_priority' => $isPriority,
                    'queue_for'   => $queueFor,
                ]);
            }

            $sequence->last_number = $nextNo;
        }

        // Determine and apply transition status
        $currentSequenceStatus = $sequence->exists ? $sequence->status : 0;
        $sequence->status = match ((int)$currentSequenceStatus) {
            (int)config('dn_constants.queue_checkin_for_triage_status')
                => (int)config('dn_constants.check_out_queue_status'),

            (int)config('dn_constants.queue_transfer_treatment_queue_status')
                => (int)config('dn_constants.queue_assign_treatment_status'),

            default
                => (int)$queueStatus,
        };

        $sequence->save();

        // Determine dynamic history log status based on context
        $waitingStatus = ((int)$queueFor === (int)config('dn_constants.queue_for_consultation'))
            ? config('dn_constants.queue_waiting_for_consult_status')
            : config('dn_constants.queue_waiting_for_treatment_queue_status');

        DN_QueueSequenceHistory::create([
            'appointment_id' => $appointmentId,
            'date'           => $today,
            'patient_id'     => $appt->patient_id,
            'queue_for'      => $queueFor,
            'doctor_id'      => $newDoctorId,
            'assign_to'      => $newDoctorId,
            'status'         => $waitingStatus,
            'last_number'    => $nextNo,
            'is_priority'    => $isPriority,
            'action_by'      => $currentUserId,
        ]);

        // =======================================================================
        // STEP 4: SYNCHRONIZE MASTER ARTIFACT ROWS & GENERATE QUEUE NO PREFIX
        // =======================================================================
        $prefix = match ($isPriority) {
            (int)config('dn_constants.emergency_checking_type') => 'E',
            (int)config('dn_constants.priority_checking_type')  => 'P',
            default => ((int)$queueFor === (int)config('dn_constants.queue_for_consultation')) ? 'C' : '',
        };

        $newQueueNo = $prefix . $nextNo;

        $commonUpdateData = [
            'assigned_doctor' => $newDoctorId,
            'doctor_room_no'  => $request->assign_doctor_room_no,
            'is_priority'     => $isPriority,
        ];

        $appt->update($commonUpdateData);

        $queue->update(array_merge($commonUpdateData, [
            'queue_for' => $queueFor,
            'queue_no'  => $newQueueNo,
            'status'    => config('dn_constants.checked_in_queue_status'),
        ]));

        // 5. Action Logs & Broadcasting
        $this->logAction(
            $appointmentId,
            "appointment",
            "Transfer",
            "Transferred",
            "To Doctor ID: $newDoctorId | Queue No: $newQueueNo | Filter: $previousQueueFor | Final Queue For: $queueFor | New Status: {$sequence->status}"
        );

        $this->broadcastUpdate($appt, "transfer", 'appointment');

        return response()->json([
            'success'  => true,
            'queue'    => $queue,
            'nextNo'   => $nextNo,
            'queue_no' => $newQueueNo,
            'message'  => "Patient transferred successfully. Queue Number: {$newQueueNo}"
        ]);
    });
}
public function requestMedicalQuestionnaire(Request $request, $id)
{
    $appointment = DN_Appointment::find($id);

    if (!$appointment) {
        return response()->json(['success' => false, 'status' => 'Appointment not found'], 404);
    }

    try {
        return \DB::transaction(function () use ($appointment, $request) {

            // 1. Update Appointment Status & Flags
            $appointment->update([
                'status'      => config('dn_constants.triage_requested_appointment_status'), // Or a specific status for "Questionnaire Requested"
                'isrequest'   => 1,
                'istreatment' => 0,
            ]);

            // 2. Move Patient BACK to Triage in the Queue
            DN_Queue::where('appointment_id', $appointment->id)
                ->update([
                    'queue_for' => config('dn_constants.queue_for_triage'),

                ]);

            // 3. Generate concent_id based on Table Count
            // We use max('id') + 1 for safety, or count() if you prefer exact sequence
            $count = DN_patient_medical_question::count();
            $next = $count + 1;
            // Assuming your model has a formatID helper similar to DN_VitalSign
            // If not, you can use: str_pad($next, 5, '0', STR_PAD_LEFT)
            $nextNum = DN_patient_medical_question::formatID($next);
            $customConcentID = config('dn_constants.dn_med_quest_id_prefix', 'CON-')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
            // 4. Create NEW Record in DN_patient_medical_question
            $medQuestion = DN_patient_medical_question::create([
                'concent_id'     => $customConcentID, // The new generated ID
                'appointment_id' => $appointment->id,
                'memberships_id' => $appointment->patient_id,
                'doctor_id'      => $appointment->assigned_doctor,
                'users_id'       => auth()->id()??1,
                'status'         => config('dn_constants.draft_med_quest_status'),
            ]);
            // 5. Logging
            $reason = $request->get('reason', 'Doctor requested medical questionnaire');
            $this->logAction($appointment->id, "appointment", "Request Medical Questionnaire", "Requested", "Requested", $reason);
            $this->logAction($medQuestion->id, "medical_question", "Requested", "Pending", "Pending", $reason);
            // 6. Real-time UI Update
            $this->broadcastUpdate($appointment, "requestmedicalquestionnaire", 'appointment');
            return response()->json([
                'success' => true,
                'status'  => "Medical questionnaire requested with ID: $customConcentID"
            ]);
        });
    } catch (\Exception $e) {
        \Log::error("Medical Questionnaire Request Failed for Appt #{$id}: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'status'  => "An error occurred: " . $e->getMessage()
        ], 500);
    }
}
public function requestTriage(Request $request, $id)
{
    // 1. Validation Logic
    $validator = \Validator::make($request->all(), [
        'request_nurse' => 'required',
        'reason' => 'nullable|string|min:5',
        'is_priority' => 'required|in:0,1',
    ], [
        'request_nurse.required' => 'Please select a nurse or the Triage Room.',
        'reason.required' => 'The memo for the triage request is required.',
        'is_priority.required' => 'Please specify if this is a priority request.'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors(),
            'status' => 'Validation failed'
        ], 422);
    }

    $appointment = DN_Appointment::find($id);
    if (!$appointment) {
        return response()->json(['success' => false, 'status' => 'Appointment not found'], 404);
    }

    try {
        return \DB::transaction(function () use ($appointment, $request) {
            $today = now()->toDateString();
            $isPriority = (int)$request->is_priority;
            $assignedNurse = $request->request_nurse;
            $queueForTriage = config('dn_constants.queue_for_triage');
            $currentUserId = auth()->id() ?? 1;

            // 2. Update Appointment Status & Details
            $appointment->update([
                'status' => config('dn_constants.triage_requested_appointment_status'),
                'istreatment' => 0,
                'assigned_nurse' => $assignedNurse,
                'nurse_room_no' => $request->assign_nurse_room_no,
                'is_priority' => $isPriority,
            ]);

            // =======================================================================
            // 🔒 STEP 3: REUSE OR GENERATE QUEUE NUMBER (PESSIMISTIC LOCKING)
            // =======================================================================
            $sequence = DN_QueueSequence::where('date', $today)
                ->where('doctor_id', $assignedNurse)
                ->where('queue_for', $queueForTriage)
                ->where('patient_id', $appointment->patient_id)
                ->lockForUpdate()
                ->first();

            if ($sequence && (int)$sequence->last_number > 0) {
                // Patient already has an assigned sequence line today; reuse it
                $nextNo = (int)$sequence->last_number;
            } else {
                // Calculate the general running maximum sequence for this nurse/triage room pool
                $currentGlobalMax = DN_QueueSequence::where('date', $today)
                    ->where('doctor_id', $assignedNurse)
                    ->where('queue_for', $queueForTriage)
                    ->max('last_number');

                $nextNo = ((int)$currentGlobalMax) + 1;

                if (!$sequence) {
                    $sequence = new DN_QueueSequence([
                        'date'       => $today,
                        'doctor_id'  => $assignedNurse,
                        'patient_id' => $appointment->patient_id,
                        'queue_for'  => $queueForTriage,
                    ]);
                }

                $sequence->last_number = $nextNo;
            }

            $sequence->is_priority = $isPriority;
            $sequence->status = config('dn_constants.triage_requested_queue_status');
            $sequence->save();

            // =======================================================================
            // 🌟 STEP 4: LOG TRANSACTION ENTRY TO HISTORY LEDGER
            // =======================================================================
            DN_QueueSequenceHistory::create([
                'appointment_id' => $appointment->id,
                'date'           => $today,
                'patient_id'     => $appointment->patient_id,
                'queue_for'      => $queueForTriage,
                'doctor_id'      => $appointment->assigned_doctor,
                'assign_to'      => $assignedNurse,
                'status'         => config('dn_constants.triage_requested_queue_status'),
                'last_number'    => $nextNo,
                'is_priority'    => $isPriority,
                'action_by'      => $currentUserId,
            ]);

            // =======================================================================
            // STEP 5: UPDATE PATIENT ACTIVE QUEUE STATE
            // =======================================================================
            $prefix = match ($isPriority) {
                (int)config('dn_constants.emergency_checking_type') => 'E',
                (int)config('dn_constants.priority_checking_type')  => 'P',
                default => '',
            };
            $newQueueNo = $prefix . $nextNo;

            DN_Queue::where('appointment_id', $appointment->id)
                ->whereDate('created_at', today())
                ->update([
                    'queue_for'       => $queueForTriage,
                    'assigned_doctor' => $assignedNurse,
                    'doctor_room_no'  => $request->assign_nurse_room_no,
                    'queue_no'        => $newQueueNo,
                    'status'          => config('dn_constants.triage_requested_queue_status'),
                ]);

            // =======================================================================
            // STEP 6: CREATE VITAL SIGN RECORD CONTAINER
            // =======================================================================
            $lastVital = DN_VitalSign::latest('id')->first();
            $nextVitalId = $lastVital ? ($lastVital->id + 1) : 1;

            $customRecordID = config('dn_constants.dn_vital_sign_id_prefix')
                            . DN_VitalSign::formatID($nextVitalId) . '/'
                            . config('dn_constants.curr_fiscal_year_code');

            DN_VitalSign::create([
                'vital_sign_id'  => $customRecordID,
                'appointment_id' => $appointment->id,
                'doctor_id'      => $appointment->assigned_doctor, // Doctor requesting triage
                'encoded_by'     => $currentUserId,
                'expires_on'     => now()->addDays(30)->format('Y-m-d'),
                'status'         => config('dn_constants.draft_vital_sign_status'),
                'remark'         => $request->reason,
            ]);

            // 7. Logging & Broadcast
            $this->logAction($appointment->id, "appointment", "Request Triage", "Requested", "Requested", $request->reason);
            $this->broadcastUpdate($appointment, "requesttriage", 'appointment');

            return response()->json([
                'success' => true,
                'status'  => "Triage requested. Patient is now #" . $newQueueNo . " in the Triage queue."
            ]);
        });
    } catch (\Exception $e) {
        \Log::error("Triage Request Failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'status'  => "An error occurred: " . $e->getMessage()
        ], 500);
    }
}

private function createNewQueueForDoctor(Request $request, $appointmentId)
{
    $assignedDoctor = $request->assign_assigned_doctor;
    $today = now()->format('Y-m-d');
    // 1. Get the latest queue number for this specific doctor today
    // We use lockForUpdate() to prevent two users from getting the same number simultaneously
    $lastQueueNo = DN_Queue::where('assigned_doctor', $assignedDoctor)
        ->whereDate('created_at', $today)
        ->lockForUpdate()
        ->max('queue_no');
    $nextQueueNo = ($lastQueueNo ?? 0) + 1;
    // 2. Create the new Queue record
    $newQueue = DN_Queue::create([
        'appointment_id'  => $appointmentId,
        'assigned_doctor' => $assignedDoctor,
        'doctor_room_no'  => $request->assign_doctor_room_no,
        'queue_for'       => $request->assign_queue_for,
        'queue_no'        => $nextQueueNo,
        'status'          => config('dn_constants.checked_in_queue_status'),
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);
    return $newQueue;
}
/**
    * Log transfer-related actions
    */
private function logTransferActions(Request $request, $appointmentId,  $memo)
{
    $queueFor = $request->assign_queue_for;
    $queueForWord = config('dn_options.queue_for.' . $queueFor);
    $actionText = "Assign Physician, for " . $queueForWord;
    // Log queue action
// $this->logAction($queueId, "queue", $actionText, 'assign', '');
    // Log appointment action
    $this->logAction($appointmentId, "appointment", "Assign Physician For Treatment", 'assign', $memo);
}

/**
    * Create follow-up appointment
    */
private function createFollowUpAppointment(Request $request, DN_Appointment $originalAppt): DN_Appointment
{
    // 1. Generate new Appointment ID
    $nextNum = DN_Appointment::max('id') + 1;
    $recordID = config('dn_constants.dn_appointment_id_prefix')
        . DN_Appointment::formatID($nextNum) . '/'
        . config('dn_constants.curr_fiscal_year_code');

    $decode = fn($val) => $val ? base64_decode($val) : null;

    // 2. Create the follow-up appointment record
    $newAppt = DN_Appointment::create([
        'appointment_no'   => $recordID,
        'patient_id'       => $originalAppt->patient_id,
        'appointment_date' => $request->assign_appointment_date,
        'appointment_time' => $request->assign_appointment_time,
        'chief_complaint'  => $decode($request->appointment_given_for),
        'dental_chart'     => $request->dental_chart_data,
        'appointment_type' => config('dn_constants.treatment_appointment_type'),
        'appointment_mode' => $originalAppt->appointment_mode,
        'visiting_type'    => $originalAppt->visiting_type,
        'case_type'        => config('dn_constants.existing_case_type'),
        'assigned_nurse'   => $originalAppt->assigned_nurse,
        'nurse_room_no'    => $originalAppt->nurse_room_no,
        'assigned_doctor'  => $originalAppt->assigned_doctor,
        'doctor_room_no'   => $originalAppt->doctor_room_no,
        'is_end'           => 1,
        'havecase'         => 1,
        'status'           => config('dn_constants.scheduled_appointment_status'),
    ]);

    // // 3. Create NEW Queue Entry for the Follow-up
    // DN_Queue::create([
    //     'appointment_id'  => $newAppt->id,
    //     'patient_id'      => $newAppt->patient_id,
    //     'assigned_doctor' => $newAppt->assigned_doctor,
    //     'doctor_room_no'  => $newAppt->doctor_room_no,
    //     'queue_for'       => config('dn_constants.queue_for_treatment'),
    //     // IMPORTANT: Use 'scheduled' or 'pending' if the date is in the future
    //     'status'          => config('dn_constants.waiting_queue_status'),
    // ]);

    // 4. Handle Case Association
    if ($originalAppt->havecase) {
        $existingCase = $originalAppt->cases()->first();
        if ($existingCase) {
            $newAppt->cases()->attach($existingCase->id, [
                'title'       => 'Follow-up Appointment',
                'description' => 'Scheduled follow-up from #' . $originalAppt->appointment_no
            ]);
        }
    }

    return $newAppt;
}

/**
    * Helper to keep code clean - handles new case creation
    */
private function createNewCaseForAppointment($appt, $request)
{
    $dentalCase = new DentalCase();
    $dentalCase->dn_appointment_id = $appt->id;
    $dentalCase->dn_patient_id     = $appt->patient_id;
    $dentalCase->doctor_id         = $request->input('assign_assigned_doctor');
    $count = DentalCase::count();
    $nextNum = DentalCase::formatID($count + 1);
    $dentalCase->case_no    = config('dn_constants.case_prefix') . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');
    $dentalCase->title      = 'Case for Appointment #' . $appt->appointment_no;
    $dentalCase->start_date = now();
    $dentalCase->status     = config('dn_constants.active_case_status');
    $dentalCase->save();

    // Attach to pivot table
    $appt->cases()->attach($dentalCase->id, [
        'title'       => 'Initial Case Opening',
        'description' => 'Generated during follow-up creation flow'
    ]);

    $this->logAction($dentalCase->id, 'cases', "New Case created: {$dentalCase->case_no}", "Create");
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
            \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Send to treatment", 'status' => "Send", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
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

public function caseCloseAppointment(Request $request, $apptID)
{
    try {
        $appt = DN_Appointment::find($apptID);
        if (!$appt) {
            return response()->json(["success" => false, "message" => "Appointment not found"], 404);
        }

        $reason = $request->query('reason');
        $voidStatus = config('dn_constants.void_treatment_status');
        $submitStatus = config('dn_constants.submitted_treatment_status');

        // 1. Update Treatments and Log individually
        $treatments = $appt->treatments()->where('status', '!=', $voidStatus)->get();

        foreach ($treatments as $treatment) {
            $treatment->status = $submitStatus;
            $treatment->save();

            // Log individual treatment submission
            $this->logAction(
                $treatment->id,
                "treatment",
                "Treatment submitted on Case Close",
                "submit",
                "Case closed by user. Reason: " . ($reason ?: 'N/A')
            );
        }

        // 2. Log and Update Appointment Status
        $this->logAction($apptID, "appointment", "Case closed", "Closed", $reason);

        $appt->temp_status = $appt->status;
        $appt->status = config('dn_constants.closed_appointment_status');
        $appt->save();

        $todayDate = now()->toDateString();
        $queueFor = config('dn_constants.queue_for_treatment');
        // 1. Build the base query using the dynamic $queueFor variable
        $sequenceQuery = DN_QueueSequence::where('date', $todayDate)
            ->where('patient_id', $appt->patient_id)
            ->where('queue_for', $queueFor) // 🌟 FIX: Uses your actual variable instead of a hardcoded config

            // 2. Conditionally append doctor_id ONLY if the target lane is NOT triage
            // 🌟 FIX: Swapped out $appointment->queue_for for the correct $queueFor variable
            ->when($queueFor !== config('dn_constants.queue_for_triage'), function ($query) use ($appt) {
                return $query->where('doctor_id', $appt->assigned_doctor);
            });

        // 3. Execute a safe, targeted mass update if the query conditions find a match
        if ($sequenceQuery->exists()) {
            $sequenceQuery->update([
                'status' => config('dn_constants.queue_case_closed_status'),
            ]);
        }
        // 3. Broadcast and Return
        $this->broadcastUpdate($appt, 'close', 'appointment');

        return response()->json([
            'success' => true,
            'status' => "Case closed and treatments submitted successfully"
        ]);

    } catch (\Throwable $th) {
        return response()->json(["success" => false, "error" => $th->getMessage()], 500);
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
                \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "queue", 'action' => "Rescheduled", 'status' => "Rescheduled", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

            // checkin log
                \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $apptID, 'pagename' => "appointment", 'action' => "Rescheduled", 'status' => "Rescheduled", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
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
    $today = now()->format('Y-m-d');
    $userId = Auth()->id() ?? 0; // Fallback if run via cron/job
    $addisTime = now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A');

    // 1. Define statuses for "Expired"
    $expiredTargetStatuses = [
        config('dn_constants.scheduled_appointment_status'),
        config('dn_constants.rescheduled_appointment_status')
    ];

    // 2. Define statuses for "Incomplete"
    $incompleteTargetStatuses = [
        config('dn_constants.triage_checked_in_appointment_status'),
        config('dn_constants.called_appointment_status'),
        config('dn_constants.triage_called_appointment_status'),
        config('dn_constants.triage_in_chair_appointment_status'),
        config('dn_constants.triage_waiting_appointment_status'),
        config('dn_constants.consult_checked_in_appointment_status'),
        config('dn_constants.consult_called_appointment_status'),
        config('dn_constants.consult_in_chair_appointment_status'),
        config('dn_constants.consult_waiting_appointment_status'),
        config('dn_constants.waiting_for_radiography_status'),
        config('dn_constants.on_call_for_radiography_status'),
        config('dn_constants.in_chair_for_radiography_status'),
        config('dn_constants.submited_radiography_status'),
        config('dn_constants.lab_requested_laboratory_status'),
        config('dn_constants.on_call_for_laboratory_status'),
        config('dn_constants.in_chair_for_laboratory_status'),
        config('dn_constants.appointed_laboratory_status'),
        config('dn_constants.treatment_appointment_status'),
        config('dn_constants.in_chair_appointment_status'),
        config('dn_constants.waiting_appointment_status'),
        config('dn_constants.checked_in_appointment_status'),
        // From your original code
    ];

    // Process first set: Expired
    $expiredRecords = DN_Appointment::whereIn('status', $expiredTargetStatuses)
        ->whereDate('appointment_date', '<', $today)->get();

    $this->updateAppointmentStatus($expiredRecords, config('dn_constants.expired_appointment_status'), 'Expired', $userId, $addisTime);

    // Process second set: Incomplete
    $incompleteRecords = DN_Appointment::whereIn('status', $incompleteTargetStatuses)
        ->whereDate('appointment_date', '<', $today)->get();

    $this->updateAppointmentStatus($incompleteRecords, config('dn_constants.incompleted_appointment_status'), 'Incompleted', $userId, $addisTime);

    return response()->json(['status' => 'Past appointments processed successfully'], 200);
}

/**
    * Helper to update status and log actions
    */
private function updateAppointmentStatus($records, $newStatus, $actionLabel, $userId, $formattedTime)
{
    foreach ($records as $rec) {
        $rec->temp_status = $rec->status;
        $rec->status = $newStatus;
        $rec->save();
        \App\Models\actions::insert([
            'user_id'    => $userId,
            'pageid'     => $rec->id,
            'pagename'   => "appointment",
            'action'     => $actionLabel,
            'status'     => $actionLabel,
            'time'       => $formattedTime,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}

    public function undoExpiredAppointment(Request $request, $id)
    {
        $rec = DN_Appointment::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        \App\Models\actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "appointment", 'action' => "Undo Expired", 'status' => "Undo Expired", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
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
