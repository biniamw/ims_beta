<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
Membership,
Module,
ClientModule,
DN_medical_question,
DN_medical_question_entry,
DN_medical_question_option,
client_module,
DN_Patient,
DN_patient_medical_question,
actions,
DN_patient_medical_question_answer,
};
use App\Events\ConsentRequested;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Broadcast;
use Carbon\Carbon;
use App\Traits\BroadcastsUpdates;

class DNMedicalQuestionController extends Controller
{
use BroadcastsUpdates;

public function index()
{
    $patients = DN_Patient::where('status', '=', config('dn_constants.active_patient_status'))
                            ->where('card_status', config('dn_constants.active_card_status'))
                            ->get();
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('regions')->get();
    $memberships_active = DB::table('memberships')
    ->where('memberships.Status', 'Active')
    ->get()
    ->count();
    $memberships_inactive = DB::table('memberships')
    ->where('memberships.Status', 'Inactive')
    ->get()
    ->count();
    $memberships_total = DB::table('memberships')
    ->get()
    ->count();
    $memberships_pending = DB::table('memberships')
    ->where('memberships.Status', 'Pending')
    ->get()
    ->count();

    $country = DB::table('country')
    ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
    ->select('country.name', 'country.id', 'statuses.StatusName as status')
    ->where('statuses.id', 9)
    ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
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
        ];
    })
    ->values();
    $device = DB::table('dn_medical_question_tablets')
    ->select('dn_medical_question_tablets.id', 'dn_medical_question_tablets.device_id', 'dn_medical_question_tablets.name', 'dn_medical_question_tablets.browser')
    ->get();

    return view('dn_patient.medical-question-list', [
    'host' => $host,
    'country' => $country,
    'cities' => $cities,
    'concent' => $concent,
    'subcities' => $subcities,
    'regions' => $regions,
    'device' => $device,
    'memberships_active' => $memberships_active,
    'memberships_inactive' => $memberships_inactive,
    'memberships_total' => $memberships_total,
    'memberships_pending' => $memberships_pending,
    'users' => $users,
    'patients' => $patients,
    ]);
}

public function spa_concent_index($id, $service)
{
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('regions')->get();
    $memberships_active = DB::table('memberships')
    ->where('memberships.Status', 'Active')
    ->get()
    ->count();
    $memberships_inactive = DB::table('memberships')
    ->where('memberships.Status', 'Inactive')
    ->get()
    ->count();
    $memberships_total = DB::table('memberships')
    ->get()
    ->count();
    $memberships_pending = DB::table('memberships')
    ->where('memberships.Status', 'Pending')
    ->get()
    ->count();

    $country = DB::table('country')
    ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
    ->select('country.name', 'country.id', 'statuses.StatusName as status')
    ->where('statuses.id', 9)
    ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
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
        ];
    })
    ->values();

    return view('spa.concent_with_out', [
    'host' => $host,
    'country' => $country,
    'client_id' => $id,
    'cities' => $cities,
    'concent' => $concent,
    'subcities' => $subcities,
    'regions' => $regions,
    'memberships_active' => $memberships_active,
    'memberships_inactive' => $memberships_inactive,
    'memberships_total' => $memberships_total,
    'memberships_pending' => $memberships_pending,
    'users' => $users,
    ]);
}

public function spa_concent_pusher_index()
{
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('regions')->get();
    $memberships_active = DB::table('memberships')
    ->where('memberships.Status', 'Active')
    ->get()
    ->count();
    $memberships_inactive = DB::table('memberships')
    ->where('memberships.Status', 'Inactive')
    ->get()
    ->count();
    $memberships_total = DB::table('memberships')
    ->get()
    ->count();
    $memberships_pending = DB::table('memberships')
    ->where('memberships.Status', 'Pending')
    ->get()
    ->count();

    $country = DB::table('country')
    ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
    ->select('country.name', 'country.id', 'statuses.StatusName as status')
    ->where('statuses.id', 9)
    ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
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
        'dn_medical_questions.service_type',
        'dn_medical_questions.remark',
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
                ->filter(fn($option) => !empty($option['name']))
                ->unique('name')
                ->values(),
            ];
        })
        ->values();

        return [
        'id' => $spa->spa_id,
        'title' => $spa->title,
        'description' => $spa->description,
        'service_type' => $spa->service_type,
        'remark' => $spa->remark,
        'status' => $spa->status,
        'questions' => $questions,
        ];
    })
    ->values();

    return view('spa.pusher_concent_with_out', [
    'host' => $host,
    'country' => $country,

    'cities' => $cities,
    'concent' => $concent,
    'subcities' => $subcities,
    'regions' => $regions,
    'memberships_active' => $memberships_active,
    'memberships_inactive' => $memberships_inactive,
    'memberships_total' => $memberships_total,
    'memberships_pending' => $memberships_pending,
    'users' => $users,
    ]);
}

public function sendConsent(Request $request)
{
    $request->validate([
    'id' => 'required|string',
    'tablet_id' => 'required|numeric',
    'service_type' => 'required|string',
    ]);

    $id = $request->input('id');
    $user = auth()->user();
    $userId = $user ? $user->id : null;

    $exists = DB::table('dn_patient_medical_questions')
    ->where([
        ['memberships_id', '=', $id],
        ['users_id', '=', $userId],
        ['service_type', '=', $request->service_type],
        ['concet_tablets_id', '=', $request->tablet_id],
    ])
    ->exists();

    if (!$exists) {
    DB::table('dn_patient_medical_questions')->insert([
        'memberships_id' => $id,
        'users_id' => $userId,
        'statuses_id' => 9,
        'timer' => 5,
        'service_type' => $request->service_type,
        'concet_tablets_id' => $request->tablet_id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Optional: clear concent_fill from others
    Membership::where('id', '!=', $id)->update(['concent_fill' => 0]);

    return response()->json(['success' => 'Consent request sent successfully.']);
    } else {
    return response()->json(['message' => 'This record already exists.'], 409);
    }
}

public function triggerConsent(Request $request)
{
    $validated = $request->validate([
    'device_id' => 'required|string|max:255',
    'form_data' => 'required|integer', // or 'string' if Solution 2
    ]);

    event(new ConsentRequested($validated['device_id'], ['client_id' => $validated['form_data']]));
    logger()->info('Event fired for device: test-device-id'); // Add this line
    return response()->json(['status' => 'success']);
}

// public function checkConsent($dev_id)
// {
//   $tab_info = DB::table('dn_medical_question_tablets')
//     ->where('device_id', $dev_id)
//     ->first();

//   if (!$tab_info) {
//     return response()->json(['data' => []]);
//   }

//   $client_info = DB::table('dn_medical_question_patient_lists')
//     ->join('memberships', 'dn_medical_question_patient_lists.memberships_id', '=', 'memberships.id')
//     ->select(
//       'memberships.id',
//       DB::raw("CONCAT(memberships.first_name, ' ', COALESCE(memberships.middle_name, '')) as full_name"),
//       'dn_medical_question_patient_lists.service_type'
//     )
//     ->where('dn_medical_question_patient_lists.concet_tablets_id', $tab_info->id)
//     ->where('dn_medical_question_patient_lists.statuses_id', 9) // Only get pending clients
//     ->get();

//   return response()->json([
//     'data' => $client_info,
//   ]);
// }

public function checkConsent($dev_id)
{
    $tab_info = DB::table('dn_medical_question_tablets')
    ->where('device_id', $dev_id)
    ->first();

    if (!$tab_info) {
    return response()->json(['device' => 0]);
    }

    $client_info = DB::table('dn_patient_medical_questions')
    ->join('memberships', 'dn_patient_medical_questions.memberships_id', '=', 'memberships.id')
    ->select(
        'memberships.id',
        DB::raw("CONCAT(memberships.first_name, ' ', COALESCE(memberships.middle_name, '')) as full_name"),
        'dn_patient_medical_questions.service_type',
        'dn_patient_medical_questions.created_at'
    )
    ->where('dn_patient_medical_questions.concet_tablets_id', $tab_info->id)
    ->where('dn_patient_medical_questions.statuses_id', 9) // Only get pending clients
    ->orderBy('dn_patient_medical_questions.created_at', 'asc') // Show oldest first
    ->get();
    if (!$client_info) {
    return response()->json([
        'data' => [],
        'device' => 1,
    ]);
    }
    return response()->json([
    'data' => $client_info,
    'device' => 1,
    ]);
}

public function register_device(Request $request)
{
    $id = $request->input('deviceId');
    $name = $request->input('deviceName');
    $browser = $request->input('browser_name');

    // Check if the device is already registered
    $existing = DB::table('dn_medical_question_tablets')
    ->where('device_id', $id)
    ->first();

    if ($existing) {
    return response()->json(
        [
        'message' => 'This device is already registered',
        'status' => 'duplicate',
        ],
        409
    ); // 409 Conflict
    }

    // Register new device
    DB::table('dn_medical_question_tablets')->insert([
    'device_id' => $id,
    'name' => $name,
    'browser' => $browser,
    'created_at' => now(),
    'updated_at' => now(),
    ]);

    return response()->json([
    'message' => 'Device registered successfully',
    'status' => 'success',
    ]);
}

public function submitConsent(Request $request)
{
    $id = $request->input('id');
    $name = $request->input('name');
    $consent = $request->input('consent');

    // Store the consent data in the database (or handle session)
    DB::table('dn_medical_questions')->insert([
    'consent_id' => $id,
    'name' => $name,
    'consent_given' => $consent,
    'created_at' => now(),
    'updated_at' => now(),
    ]);

    // Clear the session
    session()->forget('consent_id');

    return response()->json(['message' => 'Consent submitted successfully']);
}

public function spa_settings()
{
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('regions')->get();
    $memberships_active = DB::table('memberships')
    ->where('memberships.Status', 'Active')
    ->get()
    ->count();
    $memberships_inactive = DB::table('memberships')
    ->where('memberships.Status', 'Inactive')
    ->get()
    ->count();
    $memberships_total = DB::table('memberships')
    ->get()
    ->count();
    $memberships_pending = DB::table('memberships')
    ->where('memberships.Status', 'Pending')
    ->get()
    ->count();

    $country = DB::table('country')
    ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
    ->select('country.name', 'country.id', 'statuses.StatusName as status')
    ->where('statuses.id', 9)
    ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();
    // Group by Spa > Questions > Options
    $concent_raw = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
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
        ];
    })
    ->values();
    return view('dn_patient.medical_question_settings', [
    'host' => $host,
    'country' => $country,
    'cities' => $cities,
    'subcities' => $subcities,
    'concent' => $concent,
    'regions' => $regions,
    'memberships_active' => $memberships_active,
    'memberships_inactive' => $memberships_inactive,
    'memberships_total' => $memberships_total,
    'memberships_pending' => $memberships_pending,
    'users' => $users,
    ]);
}

/**
    * Show the form for creating a new resource.
    */
// public function create(Request $request)
// {
//   $request->validate([
//     'is_employee' => 'nullable|boolean',
//     'title' => 'required|string|in:Mr.,Ms.,Mrs.,Dr.',
//     'first_name' => 'required|string|max:255',
//     'middle_name' => 'required|nullable|string|max:255',
//     'last_name' => 'required|string|max:255',
//     'gender' => 'required|string|in:Male,Female,Other',
//     'dob' => 'required|date',
//     'age' => 'required|integer|min:0|max:150',
//     'blood_type' => 'required|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
//     'nationality' => 'required|string|max:255',
//     'tin' => 'nullable|string|max:50',
//     'registration_date' => 'required|date',
//     'status' => 'required|string|in:Active,Inactive',
//     'primary_phone' => 'required|string|max:20',
//     'secondary_phone' => 'nullable|string|max:20',
//     'email' => 'nullable|email|max:255',
//     'country' => 'required|string|max:255',
//     'region_city' => 'required|string|max:255',
//     'zone_subcity' => 'required|string|max:255',
//     'kebele' => 'required|string|max:50',
//     'house_number' => 'required|string|max:50',
//     'street_address' => 'required|string|max:255',
//     'occupation' => 'required|string|max:255',
//     'marital_status' => 'required|string|in:Single,Married,Divorced,Widowed',
//     'religion' => 'nullable|string|max:255',
//     'medical_info' => 'nullable|string',
//     'emergency_name' => 'nullable|string|max:255',
//     'emergency_phone' => 'nullable|string|max:20',
//     'emergency_street_address' => 'nullable|string|max:255',
//     'profile_photo' => 'required|image|max:2048', // Max 2MB
//     'identification_document' => 'required|file|max:5120', // Max 5MB
//   ]);

//   $profilePhotoPath = null;
//   if ($request->hasFile('profile_photo')) {
//     $file = $request->file('profile_photo');

//     // Generate unique filename
//     $fn = $file->getClientOriginalName();
//     $name = explode('.', $fn)[0];
//     $documentName = preg_replace('/\s+/', '-', $name);
//     $uniqueId = 'client_' . rand(1000, 9999); // Replace with MemberId or other identifier if available
//     $profilePhotoName =
//       $uniqueId . '_profile_' . $documentName . '_' . rand() . '-' . time() . '.' . $file->extension();

//     // Define storage path
//     $pathProfilePhoto = public_path('clients/photos/');

//     // Ensure directory exists
//     if (!file_exists($pathProfilePhoto)) {
//       mkdir($pathProfilePhoto, 0755, true);
//     }

//     // Move file to public/clients/photos/
//     $file->move($pathProfilePhoto, $profilePhotoName);

//     $profilePhotoPath = 'clients/photos/' . $profilePhotoName;
//   }

//   $idDocumentPath = null;
//   if ($request->hasFile('identification_document')) {
//     $file = $request->file('identification_document');

//     // Generate unique filename for ID document
//     $fn = $file->getClientOriginalName();
//     $name = explode('.', $fn)[0];
//     $documentName = preg_replace('/\s+/', '-', $name);
//     $uniqueId = 'client_' . rand(1000, 9999); // Replace with MemberId if available
//     $idDocumentName = $uniqueId . '_id_' . $documentName . '_' . rand() . '-' . time() . '.' . $file->extension();

//     // Define storage path
//     $pathIdDocument = public_path('clients/ids/');

//     // Ensure directory exists
//     if (!file_exists($pathIdDocument)) {
//       mkdir($pathIdDocument, 0755, true);
//     }

//     // Move file to public/clients/ids/
//     $file->move($pathIdDocument, $idDocumentName);

//     $idDocumentPath = 'clients/ids/' . $idDocumentName;
//   }

//   // Generate a unique MemberId in the format "CLT 1234"
//   $maxAttempts = 10; // Prevent infinite loops
//   $attempt = 0;
//   $newMemberId = null;

//   while ($attempt < $maxAttempts) {
//     $randomNumber = rand(1000, 9999);
//     $newMemberId = "CLT {$randomNumber}";

//     // Check if this MemberId already exists
//     if (!Membership::where('MemberId', $newMemberId)->exists()) {
//       break; // Unique MemberId found, exit the loop
//     }

//     $attempt++;
//   }

//   if ($attempt >= $maxAttempts) {
//     return response()->json(['error' => 'Failed to generate a unique client number.'], 500);
//   }

//   // Create the Membership record
//   Membership::updateOrCreate(
//     ['id' => $request->client_id ?? null], // Use client_id if provided, otherwise create a new record
//     [
//       'Name' => trim("{$request->title} {$request->first_name} {$request->middle_name} {$request->last_name}"),
//       'first_name' => $request->first_name,
//       'middle_name' => $request->middle_name,
//       'last_name' => $request->last_name,
//       'TinNumber' => $request->tin,
//       'Nationality' => $request->nationality,
//       'Country' => $request->country,
//       'age' => $request->age,
//       'cities_id' => $request->region_city, // Map region_city to cities_id (adjust if separate field exists)
//       'subcities_id' => $request->zone_subcity,
//       'Woreda' => $request->kebele,
//       'Location' => $request->street_address,
//       'Mobile' => $request->primary_phone,
//       'Phone' => $request->secondary_phone,
//       'Email' => $request->email,
//       'ResidanceId' => $request->house_number,
//       'DOB' => $request->dob,
//       'Occupation' => $request->occupation,
//       'Gender' => $request->gender,
//       'IdentificationId' => $idDocumentPath,
//       'HealthStatus' => $request->blood_type, // Map blood_type to HealthStatus
//       'Memo' => $request->medical_info,
//       'marital_status' => $request->marital_status,
//       'religion' => $request->religion,
//       'Picture' => $profilePhotoPath,
//       'Status' => $request->status ?? 'Active',
//       'CreatedBy' => auth()->user()->id ?? null, // Assuming authenticated user
//       'CreatedDate' => now(),
//       'LastEditedBy' => auth()->user()->id ?? null,
//       'LastEditedDate' => now(),
//       'EmergencyName' => $request->emergency_name,
//       'EmergencyMobile' => $request->emergency_phone,
//       'EmergencyLocation' => $request->emergency_street_address,
//       'DateOfJoining' => $request->registration_date,
//       // Fields not in form but in fillable (set to null or handle elsewhere)
//       'MemberId' => $newMemberId,
//       // 'PassportNo' => null,
//       // 'LoyalityStatus' => null,
//       'devices_id' => null,
//       // 'PersonUUID' => null,
//       // 'LeftThumb' => null,
//       // 'LeftIndex' => null,
//       // 'LeftMiddle' => null,
//       // 'LeftRing' => null,
//       // 'LeftPinky' => null,
//       // 'RightThumb' => null,
//       // 'RightIndex' => null,
//       // 'RightMiddle' => null,
//       // 'RightRing' => null,
//       // 'RightPinky' => null,
//     ]
//   );

//   return response()->json(['success' => 'Client registered successfully.']);
// }

public function create(Request $request)
{
    // Determine if this is an update (client_id exists) or a create

    $isUpdate = $request->filled('client_id');
    $request->validate([
    'is_employee' => 'nullable|boolean',
    'title' => 'required|string|in:Mr,Ms,Mrs,Dr,Prof.,Amb,General,Brigadier,Major,Colonel,Captain',
    'first_name' => 'required|string|max:255',
    'middle_name' => 'nullable|string|max:255',
    'last_name' => 'required|string|max:255',
    'gender' => 'required|string|in:Male,Female,Other',
    'age' => 'required_without:dob|nullable|integer|min:0|max:150',
    'dob' => 'required_without:age|nullable|date',
    'blood_type' => 'required|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
    'nationality' => 'required|string|max:255',
    'tin' => ['nullable', 'string', 'max:50', Rule::unique('memberships', 'TinNumber')->ignore($request->client_id)],
    'registration_date' => 'required|date',
    'status' => 'required|string|in:Active,Inactive',
    'primary_phone' => [
        'nullable', // allow empty if secondary_phone provided
        'string',
        'max:20',
        Rule::unique('memberships', 'Mobile')->ignore($request->client_id),
        'required_without:secondary_phone', // primary_phone required if secondary_phone empty
    ],
    'secondary_phone' => [
        'nullable',
        'string',
        'max:20',
        Rule::unique('memberships', 'Phone')->ignore($request->client_id),
        'required_without:primary_phone', // secondary_phone required if primary_phone empty
    ],
    'email' => ['nullable', 'email', 'max:255', Rule::unique('memberships', 'Email')->ignore($request->client_id)],
    'country' => 'required|string|max:255',
    'region_city' => 'required|string|max:255',
    'zone_subcity' => 'required|string|max:255',
    'kebele' => 'required|string|max:50',
    'house_number' => 'required|string|max:50',
    'street_address' => 'required|string|max:255',
    'occupation' => 'required|string|max:255',
    'marital_status' => 'required|string|in:Single,Married,Divorced,Widowed',
    'religion' => 'nullable|string|max:255',
    'medical_info' => 'nullable|string',
    'emergency_name' => 'nullable|string|max:255',
    'emergency_phone' => 'nullable|string|max:20',
    'emergency_street_address' => 'nullable|string|max:255',
    'profile_photo' => [$isUpdate ? 'nullable' : 'required', 'image', 'max:2048'],
    'identification_document' => [$isUpdate ? 'nullable' : 'required', 'file', 'max:5120'],
    ]);

    // Initialize file paths
    $profilePhotoPath = $isUpdate ? Membership::find($request->client_id)->Picture : null;
    $idDocumentPath = $isUpdate ? Membership::find($request->client_id)->IdentificationId : null;

    // Handle profile photo upload
    if ($request->hasFile('profile_photo')) {
    $file = $request->file('profile_photo');
    $fn = $file->getClientOriginalName();
    $name = explode('.', $fn)[0];
    $documentName = preg_replace('/\s+/', '-', $name);
    $uniqueId = 'client_' . rand(1000, 9999);
    $profilePhotoName =
        $uniqueId . '_profile_' . $documentName . '_' . rand() . '-' . time() . '.' . $file->extension();
    $pathProfilePhoto = public_path('clients/photos/');

    if (!file_exists($pathProfilePhoto)) {
        mkdir($pathProfilePhoto, 0755, true);
    }

    $file->move($pathProfilePhoto, $profilePhotoName);
    $profilePhotoPath = 'clients/photos/' . $profilePhotoName;

    // Delete old photo if exists
    if ($isUpdate && Membership::find($request->client_id)->Picture) {
        $oldPhoto = public_path(Membership::find($request->client_id)->Picture);
        if (file_exists($oldPhoto)) {
        unlink($oldPhoto);
        }
    }
    }

    // Handle identification document upload
    if ($request->hasFile('identification_document')) {
    $file = $request->file('identification_document');
    $fn = $file->getClientOriginalName();
    $name = explode('.', $fn)[0];
    $documentName = preg_replace('/\s+/', '-', $name);
    $uniqueId = 'client_' . rand(1000, 9999);
    $idDocumentName = $uniqueId . '_id_' . $documentName . '_' . rand() . '-' . time() . '.' . $file->extension();
    $pathIdDocument = public_path('clients/ids/');

    if (!file_exists($pathIdDocument)) {
        mkdir($pathIdDocument, 0755, true);
    }

    $file->move($pathIdDocument, $idDocumentName);
    $idDocumentPath = 'clients/ids/' . $idDocumentName;

    // Delete old document if exists
    if ($isUpdate && Membership::find($request->client_id)->IdentificationId) {
        $oldDocument = public_path(Membership::find($request->client_id)->IdentificationId);
        if (file_exists($oldDocument)) {
        unlink($oldDocument);
        }
    }
    }
    // Generate a unique MemberId for new records
    $newMemberId = null;
    if (!$isUpdate) {
    $maxAttempts = 10;
    $attempt = 0;
    while ($attempt < $maxAttempts) {
        $randomNumber = rand(1000, 9999);
        $newMemberId = "CLT {$randomNumber}";
        if (!Membership::where('MemberId', $newMemberId)->exists()) {
        break;
        }
        $attempt++;
    }
    if ($attempt >= $maxAttempts) {
        return response()->json(['error' => 'Failed to generate a unique client number.'], 500);
    }
    } else {
    $newMemberId = Membership::find($request->client_id)->MemberId;
    }

    // Update or create the Membership record
    $client = Membership::updateOrCreate(
    ['id' => $request->client_id ?? null],
    [
        'Name' => trim("{$request->title} {$request->first_name} {$request->middle_name} {$request->last_name}"),
        'first_name' => $request->first_name,
        'middle_name' => $request->middle_name,
        'last_name' => $request->last_name,
        'TinNumber' => $request->tin,
        'Nationality' => $request->nationality,
        'Country' => $request->country,
        'age' => $request->age,
        'cities_id' => $request->region_city,
        'subcities_id' => $request->zone_subcity,
        'Woreda' => $request->kebele,
        'Location' => $request->street_address,
        'Mobile' => $request->primary_phone,
        'Phone' => $request->secondary_phone,
        'Email' => $request->email,
        'ResidanceId' => $request->house_number,
        'DOB' => $request->dob,
        'Occupation' => $request->occupation,
        'Gender' => $request->gender,
        'IdentificationId' => $idDocumentPath,
        'HealthStatus' => $request->blood_type,
        'Memo' => $request->medical_info,
        'marital_status' => $request->marital_status,
        'religion' => $request->religion,
        'Picture' => $profilePhotoPath,
        'Status' => $request->status ?? 'Active',
        'CreatedBy' => $isUpdate ? Membership::find($request->client_id)->CreatedBy : auth()->user()->id ?? null,
        'CreatedDate' => $isUpdate ? Membership::find($request->client_id)->CreatedDate : now(),
        'LastEditedBy' => auth()->user()->id ?? null,
        'LastEditedDate' => now(),
        'EmergencyName' => $request->emergency_name,
        'EmergencyMobile' => $request->emergency_phone,
        'EmergencyLocation' => $request->emergency_street_address,
        'DateOfJoining' => $request->registration_date,
        'MemberId' => $newMemberId,
        'devices_id' => null,
    ]
    );

    $moduleIds = Module::pluck('id'); // returns a collection of IDs
    foreach ($moduleIds as $moduleId) {
    client_module::create([
        'memberships_id' => $client->id ?? null,
        'modules_id' => $moduleId,
        'statuses_id' => 9,
        'users_id' => auth()->id() ?? null, // or use a specific user ID
        'remark' => '',
    ]);
    }
    return response()->json([
    'success' => $isUpdate ? 'Client updated successfully.' : 'Client registered successfully.',
    ]);
}
/**
    * Store a newly created resource in storage.
    */
public function store(Request $request)
{
    //
}
/**
    * Display the specified resource.
    */
public function show()
{
    $clients = DB::table('memberships')
    ->leftJoin('cities', 'memberships.cities_id', '=', 'cities.id')
    ->leftJoin('subcities', 'memberships.subcities_id', '=', 'subcities.id')
    ->leftJoin('statuses', 'memberships.Status', '=', 'statuses.id')
    ->select(
        'memberships.id',
        'cities.city_name as city_name',
        // 'subcities.subcity_name as subcity_name',
        'memberships.Name as full_name',
        'memberships.first_name',
        'memberships.last_name',
        'memberships.middle_name',
        'memberships.Email',
        'memberships.phone',
        'memberships.Mobile',
        'memberships.Gender',
        'memberships.age',
        'memberships.DOB',
        'memberships.TinNumber',
        'memberships.Nationality',
        'memberships.Country',
        'memberships.Woreda',
        'memberships.MemberId',
        'memberships.Location as street_address',
        'memberships.Occupation as occupation',
        'memberships.Picture as Picture',
        'memberships.IdentificationId as IdentificationId',
        'memberships.ResidanceId as ResidanceId',
        'memberships.EmergencyName as EmergencyName',
        'memberships.EmergencyMobile as EmergencyMobile',
        'memberships.EmergencyLocation as EmergencyLocation',
        'memberships.LoyalityStatus as LoyalityStatus',
        'memberships.DateOfJoining as registration_date',
        'statuses.StatusName',
        'memberships.Status'
    )
    ->orderBy('memberships.id', 'desc')
    ->get();
    return DataTables::of($clients)
    ->addIndexColumn()
    ->toJson();
}

public function spa_client_show($id)
{
    $clients = DB::table('memberships')
    ->leftJoin('cities', 'memberships.cities_id', '=', 'cities.id')
    ->leftJoin('subcities', 'memberships.subcities_id', '=', 'subcities.id')
    ->leftJoin('statuses', 'memberships.Status', '=', 'statuses.id')
    ->select(
        'memberships.cities_id',
        'memberships.subcities_id',

        'memberships.id',
        'cities.city_name as city_name',
        // 'subcities.subcity_name as subcity_name',
        'memberships.Name as full_name',
        'memberships.first_name',
        'memberships.last_name',
        'memberships.middle_name',
        'memberships.Email',
        'memberships.phone',
        'memberships.Mobile',
        'memberships.Gender',
        'memberships.age',
        'memberships.DOB',
        'memberships.HealthStatus',
        'memberships.TinNumber',
        'memberships.Nationality',
        'memberships.Country',
        'memberships.Woreda',
        'memberships.MemberId',
        'memberships.marital_status',
        'memberships.religion',
        'memberships.Memo',
        'memberships.Location as street_address',
        'memberships.Occupation as occupation',
        'memberships.Picture as Picture',
        'memberships.IdentificationId as IdentificationId',
        'memberships.ResidanceId as ResidanceId',
        'memberships.EmergencyName as EmergencyName',
        'memberships.EmergencyMobile as EmergencyMobile',
        'memberships.EmergencyLocation as EmergencyLocation',
        'memberships.LoyalityStatus as LoyalityStatus',
        'memberships.DateOfJoining as registration_date',
        'statuses.StatusName',
        'memberships.Status'
    )
    ->where('memberships.id', $id)
    ->get();

    return DataTables::of($clients)
    ->addIndexColumn()
    ->toJson();
}

public function client_module_list($id)
{
    $module = DB::table('clients_modules')
    ->join('statuses', 'clients_modules.statuses_id', '=', 'statuses.id')
    ->join('memberships', 'clients_modules.memberships_id', '=', 'memberships.id')
    ->join('modules', 'clients_modules.modules_id', '=', 'modules.id')
    ->select(
        'modules.name as module_name',
        'modules.icon as icon',
        DB::raw("CONCAT(memberships.first_name, ' ', memberships.middle_name) as full_name"),
        'statuses.StatusName as StatusName',
        'clients_modules.created_at as registration_date'
    )
    ->where('clients_modules.memberships_id', $id)
    ->get();

    return response()->json($module); // 👈 Make sure it's not wrapped

    return response()->json([
    'data' => $module,
    ]);
}
public function get_country_list()
{
    $country = DB::table('country')
    ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
    ->select('country.name', 'country.id', 'statuses.StatusName as status')
    ->where('statuses.id', 9)
    ->get();

    return response()->json([
    'data' => $country,
    ]);
}
public function store_questions(Request $request)
{
    // Validate the request
    $validated = $request->validate([
    'title' => [
        'required',
        'string',
        'max:255',
        // 'unique:dn_medical_questions,title',
        Rule::unique('dn_medical_questions', 'title'),
        function ($attribute, $value, $fail) {
        // Check for multiple consecutive spaces after trimming
        $trimmedValue = trim($value);
        if (preg_match('/\s{2,}/', $trimmedValue)) {
            $fail('The title cannot contain multiple consecutive spaces.');
        }
        // Optionally, enforce no leading/trailing spaces in validation
        if ($value !== $trimmedValue) {
            $fail('The title cannot have leading or trailing spaces.');
        }
        },
    ],
    'description' => 'string',
    'questions' => 'required|array',
    'question_status' => 'required',
    'question_language' => 'required',
    'service_type' => 'required',
    'questions.*.question' => 'required|string',
    'questions.*.required' => 'required|in:yes,no',
    'questions.*.status' => 'required',
    'questions.*.type' => 'required|in:radio,checkbox,text',
    'questions.*.options' => 'sometimes|array',
    'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
    'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:none,optional,required',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Created';
    try {
    // Create the main SPA
    $spa = DN_medical_question::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'categories_id' => $request->selectionType == config('dn_constants.category_med_quest_type') ? $validated['service_type'] : null,
        'services_id' => $request->selectionType == config('dn_constants.service_med_quest_type') ? $validated['service_type'] : null,
        'service_type' => $request->selectionType,
        'users_id' => auth()->id(),
        'statuses_id' => $validated['question_status'], // Default active status
        'language' => $validated['question_language'],
    ]);

    // Create questions
    foreach ($validated['questions'] as $questionData) {
        $question = DN_medical_question_entry::create([
        'question' => $questionData['question'],
        'required' => $questionData['required'] === 'yes' ? 1 : 0,
        'type' => $questionData['type'],
        'concet_spas_id' => $spa->id,
        'users_id' => auth()->id(),
        'statuses_id' => 9, // Default active status
        ]);

        DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $question->id,
        'pagename' => 'spa_settings - question Concent',
        'action' => "$action",
        'status' => "$action",
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => '',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
        ]);

        // Create options if they exist
        if (isset($questionData['options']) && in_array($questionData['type'], ['radio', 'checkbox'])) {
        foreach ($questionData['options'] as $optionData) {
            $question_option = DN_medical_question_option::create([
            'name' => $optionData['name'],
            'required' => ($optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0)),
            'type' => $questionData['type'],
            'concet_spa_questions_id' => $question->id,
            'users_id' => auth()->id(),
            'statuses_id' => 9, // Default active status
            ]);
            DB::table('actions')->insert([
            'user_id' => $userId,
            'pageid' => $question_option->id,
            'pagename' => 'spa_settings - question Options',
            'action' => "$action",
            'status' => "$action",
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => '',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            ]);
        }
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Saved', // More descriptive
    ]);
    } catch (\Exception $e) {
    return response()->json(
        [
        'success' => false,
        'message' => 'Failed to save questions',
        'error' => $e->getMessage(),
        ],
        500
    );
    }
}

public function update_question(Request $request, $id)
{
    // Validate the request
    $validated = $request->validate([
    'question' => 'required|string',
    'required' => 'required|in:yes,no',
    'type' => 'required|in:radio,checkbox,text',
    'options' => 'sometimes|array',
    'options.*.id' => 'nullable|integer',
    'options.*.name' => 'required_if:type,radio,checkbox|string',
    'options.*.required' => 'required_if:type,radio,checkbox|in:none,optional,required',
    ]);
// dd($validated);
    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Edited';
    DB::beginTransaction();
    try {
    // Find and update the question
    $question = DN_medical_question_entry::findOrFail($id);
    $question->update([
        'question' => $validated['question'],
        'required' => $validated['required'] === 'yes' ? 1 : 0,
        'type' => $validated['type'],
        'statuses_id' => $request->status,
        'updated_at' => now(),
    ]);
    DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $question->id,
        'pagename' => 'spa_settings - question Inline Edit update ',
        'action' => "$action",
        'status' => "$action",
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => '',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ]);
    // Process options if they exist
    if (isset($validated['options'])) {
        $currentOptionIds = [];
        $existingOptions = DN_medical_question_option::where('concet_spa_questions_id', $question->id)
        //   ->where('statuses_id', 9) // Only consider active options
        ->get()
        ->keyBy('id');
        foreach ($validated['options'] as $optionData) {
        if (!empty($optionData['id'])) {
            // UPDATE existing option
            if ($existingOptions->has($optionData['id'])) {
            $option = $existingOptions->get($optionData['id']);
            $option->update([
                'name' => $optionData['name'],
                'required' => ($optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0)),
                'statuses_id' => $question->statuses_id == 9  ? $optionData['status'] : 10,
                //$question->statuses_id == 9 || $question->statuses_id == 10 ? $question->statuses_id : 9,
                //'statuses_id' => $optionData['status'],
                'updated_at' => now(),
            ]);
            $currentOptionIds[] = $option->id;
            DB::table('actions')->insert([
                'user_id' => $userId,
                'pageid' => $option->id,
                'pagename' => 'spa_settings - question Inline option  Edit update ',
                'action' => "$action",
                'status' => "$action",
                'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                'reason' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            }
        } else {
            // CREATE new option
            $newOption = DN_medical_question_option::create([
            'name' => $optionData['name'],
            'required' => ($optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0)),
            'type' => $validated['type'],
            'concet_spa_questions_id' => $question->id,
            'users_id' => auth()->id(),
            'statuses_id' => 9,
            ]);
            $currentOptionIds[] = $newOption->id;
            DB::table('actions')->insert([
            'user_id' => $userId,
            'pageid' => $newOption->id,
            'pagename' => 'spa_settings - question Inline Edit Create ',
            'action' => 'Created',
            'status' => 'Created',
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => '',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            ]);
        }
        }
        // Only disable options that were previously active and not in current request
        $optionsToDisable = $existingOptions->keys()->diff($currentOptionIds);
        // if ($optionsToDisable->isNotEmpty()) {
        //   DN_medical_question_option::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
        // }
                if ($optionsToDisable->isNotEmpty()) {
        // DN_medical_question_option::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
        try {
            DN_medical_question_option::whereIn('id', $optionsToDisable)->delete();
        } catch (\Exception $e) {
            DN_medical_question_option::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
        }
        }

    }

    DB::commit();
    return response()->json([
        'success' => true,
        'message' => 'Question and options updated successfully',
    ]);
    } catch (\Exception $e) {
    DB::rollBack();
    return response()->json(
        [
        'success' => false,
        'message' => 'Failed to update question',
        'error' => $e->getMessage(),
        ],
        500
    );
    }
}
    // public function concent_update(Request $request)
    // {
    //     // Validate the request
    //     $validated = $request->validate([
    //     'id' => 'required|integer',
    //     'title' => [
    //         'required',
    //         'string',
    //         'max:255',
    //         // 'unique:dn_medical_questions,id,'.$request->id, // Ensure uniqueness in concet_spas table
    //         Rule::unique('dn_medical_questions', 'title')->ignore($request->id),
    //         function ($attribute, $value, $fail) {
    //         // Check for multiple consecutive spaces after trimming
    //         $trimmedValue = trim($value);
    //         if (preg_match('/\s{2,}/', $trimmedValue)) {
    //             $fail('The title cannot contain multiple consecutive spaces.');
    //         }
    //         // Optionally, enforce no leading/trailing spaces in validation
    //         if ($value !== $trimmedValue) {
    //             $fail('The title cannot have leading or trailing spaces.');
    //         }
    //         },
    //     ],
    //     'description' => 'required|string',
    //     'questions' => 'required|array',
    //     'questions.*.id' => 'nullable|integer',
    //     'status' => 'required',
    //     'language' => 'required',
    //     'questions.*.question' => 'required|string',
    //     'questions.*.required' => 'required|in:yes,no',
    //     'questions.*.status' => 'nullable|in:9,10',
    //     'questions.*.type' => 'required|in:radio,checkbox,text',
    //     'questions.*.options' => 'sometimes|array',
    //     'questions.*.options.*.id' => 'nullable|integer',
    //     'questions.*.options.*.status' => 'nullable|in:9,10',
    //     'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
    //     'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:none,optional,required',
    //     ]);

    // // dd($request);
    //     $user = auth()->user();
    //     $userId = $user ? $user->id : null;
    //     $action = 'Edited';

    //     DB::beginTransaction();
    //     try {
    //     // Update the main consent form
    //     $spa = DN_medical_question::findOrFail($validated['id']);
    //     $spa->update([
    //         'categories_id' => $request->selectionType == config('dn_constants.category_med_quest_type') ? $request['service_type'] : null,
    //         'services_id' => $request->selectionType == config('dn_constants.service_med_quest_type') ? $request['service_type'] : null,
    //         'service_type' => $request->selectionType,
    //         'title' => $validated['title'],
    //         'description' => $validated['description'],
    //         'statuses_id' => $validated['status'], // Default active status
    //         'language' => $validated['language'],
    //         'updated_at' => now(),
    //     ]);

    //     DB::table('actions')->insert([
    //         'user_id' => $userId,
    //         'pageid' => $spa->id,
    //         'pagename' => 'spa_settings - question Inline Edit update ',
    //         'action' => "$action",
    //         'status' => "$action",
    //         'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
    //         'reason' => '',
    //         'created_at' => Carbon::now(),
    //         'updated_at' => Carbon::now(),
    //     ]);

    //     // Get ALL questions (both active and inactive) for this consent form
    //     $allExistingQuestions = DN_medical_question_entry::where('concet_spas_id', $validated['id'])
    //         ->get()
    //         ->keyBy('id');

    //     // Get only ACTIVE questions for comparison
    //     $activeExistingQuestions = $allExistingQuestions->where('statuses_id', 9);

    //     $currentQuestionIds = [];

    //     // Process each question from the request
    //     foreach ($validated['questions'] as $questionData) {
    //         $questionId = $questionData['id'] ?? null;

    //         if ($questionId && $allExistingQuestions->has($questionId)) {
    //         // Update existing question (regardless of current status)
    //         $question = $allExistingQuestions->get($questionId);
    //         $hasAnswer = DB::table('dn_patient_medical_question_answers')
    //             ->where('concet_spa_questions_id', $questionId)
    //             ->exists();

    //         if ($hasAnswer) {
    //             Log::info("Skipped updating question ID $questionId because it has existing answers.");
    //             continue; // <-- this is the key fix
    //         }

    //         $question->update([
    //             'question' => $questionData['question'],
    //             'required' => $questionData['required'] === 'yes' ? 1 : 0,
    //             'type' => $questionData['type'],
    //             'statuses_id' => $questionData['status'], // Ensure it's active
    //             'updated_at' => now(),
    //         ]);
    //         DB::table('actions')->insert([
    //             'user_id' => $userId,
    //             'pageid' => $question->id,
    //             'pagename' => 'spa_settings - question Master Edit update ',
    //             'action' => "$action",
    //             'status' => "$action",
    //             'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
    //             'reason' => '',
    //             'created_at' => Carbon::now(),
    //             'updated_at' => Carbon::now(),
    //         ]);
    //         } else {
    //         // Create new question
    //         $question = DN_medical_question_entry::create([
    //             'question' => $questionData['question'],
    //             'required' => $questionData['required'] === 'yes' ? 1 : 0,
    //             'type' => $questionData['type'],
    //             'concet_spas_id' => $validated['id'],
    //             'users_id' => auth()->id(),
    //             'statuses_id' => 9, // Active status
    //         ]);
    //         $questionId = $question->id;
    //         DB::table('actions')->insert([
    //             'user_id' => $userId,
    //             'pageid' => $question->id,
    //             'pagename' => 'spa_settings - question Master Edit Create ',
    //             'action' => 'Created',
    //             'status' => 'Created',
    //             'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
    //             'reason' => '',
    //             'created_at' => Carbon::now(),
    //             'updated_at' => Carbon::now(),
    //         ]);
    //         }

    //         $currentQuestionIds[] = $questionId;

    //         // Handle options if they exist
    //         if (isset($questionData['options']) && in_array($questionData['type'], ['radio', 'checkbox'])) {
    //         // Get ALL options for this question (both active and inactive)
    //         $allExistingOptions = DN_medical_question_option::where('concet_spa_questions_id', $questionId)
    //             ->get()
    //             ->keyBy('id');

    //         // Get only ACTIVE options for comparison
    //         $activeExistingOptions = $allExistingOptions->where('statuses_id', 9);

    //         $currentOptionIds = [];

    //         foreach ($questionData['options'] as $optionData) {
    //             if (!empty($optionData['id']) && $allExistingOptions->has($optionData['id'])) {
    //             // Update existing option (regardless of current status)
    //             $option = $allExistingOptions->get($optionData['id']);
    //             $option->update([
    //                 'name' => $optionData['name'],
    //                 'required' => ($optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0)),
    //                 'statuses_id' => 9, // Ensure it's active
    //                 'updated_at' => now(),
    //             ]);
    //             $currentOptionIds[] = $option->id;
    //             DB::table('actions')->insert([
    //                 'user_id' => $userId,
    //                 'pageid' => $option->id,
    //                 'pagename' => 'spa_settings - question Master option  Edit update ',
    //                 'action' => "$action",
    //                 'status' => "$action",
    //                 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
    //                 'reason' => '',
    //                 'created_at' => Carbon::now(),
    //                 'updated_at' => Carbon::now(),
    //             ]);
    //             } else {
    //             // Create new option
    //             $newOption = DN_medical_question_option::create([
    //                 'name' => $optionData['name'],
    //                 'required' => ($optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0)),
    //                 'type' => $questionData['type'],
    //                 'concet_spa_questions_id' => $questionId,
    //                 'users_id' => auth()->id(),
    //                 'statuses_id' => 9, // Active status
    //             ]);
    //             $currentOptionIds[] = $newOption->id;
    //             DB::table('actions')->insert([
    //                 'user_id' => $userId,
    //                 'pageid' => $newOption->id,
    //                 'pagename' => 'spa_settings - question Master Edit Create ',
    //                 'action' => 'Created',
    //                 'status' => 'Created',
    //                 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
    //                 'reason' => '',
    //                 'created_at' => Carbon::now(),
    //                 'updated_at' => Carbon::now(),
    //             ]);
    //             }
    //         }

    //         // Only disable options that were previously ACTIVE and not in current request
    //         $optionsToDisable = $activeExistingOptions->keys()->diff($currentOptionIds);
    //         //   if ($optionsToDisable->isNotEmpty()) {
    //         //     DN_medical_question_option::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]); // Disabled status
    //         //   }
    //         if ($optionsToDisable->isNotEmpty()) {
    //             try {
    //             DN_medical_question_option::whereIn('id', $optionsToDisable)->delete();
    //             } catch (\Exception $e) {
    //             DN_medical_question_option::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]); // Disabled status
    //             }
    //         }

    //         }
    //     }

    //     // Only disable questions that were previously ACTIVE and not in current request
    //     $questionsToDisable = $activeExistingQuestions->keys()->diff($currentQuestionIds);
    //     //   if ($questionsToDisable->isNotEmpty()) {
    //     //     DN_medical_question_entry::whereIn('id', $questionsToDisable)->update(['statuses_id' => 10]); // Disabled status

    //     //     // Also disable their options
    //     //     DN_medical_question_option::whereIn('concet_spa_questions_id', $questionsToDisable)->update([
    //     //       'statuses_id' => 10,
    //     //     ]); // Disabled status
    //     //   }

    //     if ($questionsToDisable->isNotEmpty()) {
    //         try {
    //         // Attempt to delete options
    //         DN_medical_question_option::whereIn('concet_spa_questions_id', $questionsToDisable)->delete();
    //         } catch (\Exception $e) {
    //         // If deletion fails, update statuses_id to 10
    //         DN_medical_question_option::whereIn('concet_spa_questions_id', $questionsToDisable)->update([
    //             'statuses_id' => 10,
    //         ]);
    //         }

    //         try {
    //         // Attempt to delete questions
    //         DN_medical_question_entry::whereIn('id', $questionsToDisable)->delete();
    //         } catch (\Exception $e) {
    //         // If deletion fails, update statuses_id to 10
    //         DN_medical_question_entry::whereIn('id', $questionsToDisable)->update(['statuses_id' => 10]);
    //         }
    //     }

    //     DB::commit();
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Consent form updated successfully',
    //     ]);
    //     } catch (\Exception $e) {
    //     DB::rollBack();
    //     return response()->json(
    //         [
    //         'success' => false,
    //         'message' => 'Failed to update consent form',
    //         'error' => $e->getMessage(),
    //         ],
    //         500
    //     );
    //     }
    // }
public function concent_update(Request $request)
{
        $validated = $this->validateRequest($request);
        try {
            DB::beginTransaction();
            $user = auth()->user();
            $userId = $user->id;
            $medicalQuestion = $this->updateMedicalQuestion($validated, $request);
            $this->logAction($userId, $medicalQuestion->id, 'spa_settings - question Inline Edit update', 'Edited');
            $this->syncQuestionEntries($validated, $medicalQuestion, $userId); //Sync question entries
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Medical question form updated successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Medical question form update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update medical question form',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
}

private function updateMedicalQuestion(array $validated, Request $request): DN_medical_question
{
    $medicalQuestion = DN_medical_question::findOrFail($validated['id']);
    $updateData = [
        'title' => $validated['title'],
        'description' => $validated['description'],
        'statuses_id' => $validated['status'],
        'language' => $validated['language'],
    ];
    // Handle service type logic
    if ($request->selectionType == config('dn_constants.category_med_quest_type')) {
        $updateData['categories_id'] = $request->service_type;
        $updateData['services_id'] = null;
    } elseif ($request->selectionType == config('dn_constants.service_med_quest_type')) {
        $updateData['services_id'] = $request->service_type;
        $updateData['categories_id'] = null;
    }
    $updateData['service_type'] = $request->selectionType;
    $medicalQuestion->update($updateData);
    return $medicalQuestion;
}
private function syncQuestionEntries(array $validated, DN_medical_question $medicalQuestion, ?int $userId): void
{
    $currentQuestionEntryIds = [];

    foreach ($validated['questions'] as $questionEntryData) {
        $questionEntryId = $questionEntryData['id'] ?? null;
        if ($questionEntryId && $this->questionEntryHasAnswers($questionEntryId)) {
            \Log::info("Skipped updating question entry ID {$questionEntryId} because it has existing answers.");
            $currentQuestionEntryIds[] = $questionEntryId;
            continue;
        }

        $questionEntryData['concet_spas_id'] = $medicalQuestion->id;
        $questionEntryData['users_id'] = auth()->id();
        $questionEntryData['required'] = $questionEntryData['required'] === 'yes' ? 1 : 0;
        $questionEntryData['statuses_id'] = $questionEntryData['status'] ?? 9;
        if ($questionEntryId) {
            // Update existing question entry
            $questionEntry = DN_medical_question_entry::find($questionEntryId);
            if ($questionEntry) {
                $questionEntry->update($questionEntryData);
                $this->logAction($userId, $questionEntry->id, 'spa_settings - question Entry Master Edit update', 'Edited');
                $currentQuestionEntryIds[] = $questionEntry->id;
                // Sync options for this question entry
                $this->syncOptions($questionEntry, $questionEntryData, $userId);
            }
        } else {
            // Create new question entry
            $questionEntry = DN_medical_question_entry::create($questionEntryData);
            $this->logAction($userId, $questionEntry->id, 'spa_settings - question Entry Master Edit Create', 'Created');
            $currentQuestionEntryIds[] = $questionEntry->id;

            // Sync options for this question entry
            $this->syncOptions($questionEntry, $questionEntryData, $userId);
        }
    }

    // Soft delete question entries that are no longer present
    $this->cleanupRemovedQuestionEntries($medicalQuestion->id, $currentQuestionEntryIds);
}
/**
 * Sync options for a question entry using Laravel's sync method
 */
private function syncOptions(DN_medical_question_entry $questionEntry, array $questionEntryData, ?int $userId): void
{
    if (!isset($questionEntryData['options']) || !in_array($questionEntryData['type'], ['radio', 'checkbox'])) {
        // If no options provided for radio/checkbox, delete existing options
        if (in_array($questionEntryData['type'], ['radio', 'checkbox'])) {
            $questionEntry->options()->delete();
        }
        return;
    }

    $currentOptionIds = [];

    foreach ($questionEntryData['options'] as $optionData) {
        $optionId = $optionData['id'] ?? null;

        $optionAttributes = [
            'name' => $optionData['name'],
            'required' => $this->mapRequiredValue($optionData['required']),
            'type' => $questionEntryData['type'],
            'concet_spa_questions_id' => $questionEntry->id,
            'users_id' => auth()->id(),
            'statuses_id' => 9,
        ];

        if ($optionId) {
            // Update existing option
            $option = $questionEntry->options()->updateOrCreate(
                ['id' => $optionId],
                $optionAttributes
            );
            $currentOptionIds[] = $option->id;
            $action = $option->wasRecentlyCreated ? 'Created' : 'Edited';
        } else {
            // Create new option when ID is null or not provided
            $option = $questionEntry->options()->create($optionAttributes);
            $currentOptionIds[] = $option->id;
            $action = 'Created';
        }

        $this->logAction($userId, $option->id, "spa_settings - question Entry Option {$action}", $action);
    }
    // Delete options that are no longer present
    $questionEntry->options()
        ->whereNotIn('id', $currentOptionIds)
        ->delete();
}

/**
 * Custom sync method for options with additional attributes
 */
private function syncOptionsWithCustomAttributes(DN_medical_question_entry $questionEntry, array $optionsToSync, ?int $userId): void
{
    $existingOptionIds = $questionEntry->options()->pluck('id')->toArray();
    $newOptionIds = [];

    // Process each option
    foreach ($optionsToSync as $optionId => $attributes) {
        if (is_numeric($optionId)) {
            // Update existing option
            $option = DN_medical_question_option::find($optionId);
            if ($option) {
                $option->update($attributes);
                $newOptionIds[] = $optionId;
                $this->logAction($userId, $option->id, 'spa_settings - question Entry Option Edit update', 'Edited');
            }
        } else {
            // Create new option (when key is not numeric)
            $option = $questionEntry->options()->create($attributes);
            $newOptionIds[] = $option->id;
            $this->logAction($userId, $option->id, 'spa_settings - question Entry Option Create', 'Created');
        }
    }

    // Soft delete options that are no longer present
    $optionsToDelete = array_diff($existingOptionIds, $newOptionIds);
    if (!empty($optionsToDelete)) {
        DN_medical_question_option::whereIn('id', $optionsToDelete)->delete();
        $this->logSoftDeletion($optionsToDelete, 'options');
    }
}

/**
 * Alternative simpler sync approach using manual handling
 */

/**
 * Ultra-simple sync with proper null ID handling
 */
private function syncOptionsSimplified(DN_medical_question_entry $questionEntry, array $questionEntryData, ?int $userId): void
{
    if (!isset($questionEntryData['options']) || !in_array($questionEntryData['type'], ['radio', 'checkbox'])) {
        return;
    }

    $currentOptionIds = [];

    foreach ($questionEntryData['options'] as $optionData) {
        // Prepare option data
        $optionAttributes = [
            'name' => $optionData['name'],
            'required' => $this->mapRequiredValue($optionData['required']),
            'type' => $questionEntryData['type'],
            'concet_spa_questions_id' => $questionEntry->id,
            'users_id' => auth()->id(),
            'statuses_id' => 9,
        ];

        // updateOrCreate will CREATE when ID is null or doesn't exist
        $option = $questionEntry->options()->updateOrCreate(
            ['id' => $optionData['id'] ?? null], // This allows null IDs for creation
            $optionAttributes
        );

        $currentOptionIds[] = $option->id;
        $action = $option->wasRecentlyCreated ? 'Created' : 'Edited';
        $this->logAction($userId, $option->id, "spa_settings - question Entry Option {$action}", $action);
    }

    // Clean up removed options
    $questionEntry->options()
        ->whereNotIn('id', $currentOptionIds)
        ->delete();
}

private function syncQuestionEntriesWithNullHandling(array $validated, DN_medical_question $medicalQuestion, ?int $userId): void
{
    $currentQuestionEntryIds = [];

    foreach ($validated['questions'] as $questionEntryData) {
        $questionEntryId = $questionEntryData['id'] ?? null;

        // Skip if has answers (only for existing questions)
        if ($questionEntryId && $this->questionEntryHasAnswers($questionEntryId)) {
            \Log::info("Skipped updating question entry ID {$questionEntryId} because it has existing answers.");
            $currentQuestionEntryIds[] = $questionEntryId;
            continue;
        }

        $questionEntryAttributes = [
            'question' => $questionEntryData['question'],
            'required' => $questionEntryData['required'] === 'yes' ? 1 : 0,
            'type' => $questionEntryData['type'],
            'concet_spas_id' => $medicalQuestion->id,
            'users_id' => auth()->id(),
            'statuses_id' => $questionEntryData['status'] ?? 9,
        ];

        // updateOrCreate handles both creation (when ID is null) and updates
        $questionEntry = DN_medical_question_entry::updateOrCreate(
            ['id' => $questionEntryId], // This will be null for new questions
            $questionEntryAttributes
        );
        $currentQuestionEntryIds[] = $questionEntry->id;

        $action = $questionEntry->wasRecentlyCreated ? 'Created' : 'Edited';
        $this->logAction($userId, $questionEntry->id, "spa_settings - question Entry Master Edit {$action}", $action);

        // Sync options - this will handle null option IDs properly
        $this->syncOptionsSimplified($questionEntry, $questionEntryData, $userId);
    }

    // Clean up removed question entries
    $this->cleanupRemovedQuestionEntries($medicalQuestion->id, $currentQuestionEntryIds);
}
/**
 * Cleanup removed question entries
 */
private function cleanupRemovedQuestionEntries(int $medicalQuestionId, array $currentQuestionEntryIds): void
{
    $questionEntriesToDelete = DN_medical_question_entry::where('concet_spas_id', $medicalQuestionId)
        ->whereNotIn('id', $currentQuestionEntryIds)
        ->pluck('id')
        ->toArray();

    if (!empty($questionEntriesToDelete)) {
        // Soft delete options first
        DN_medical_question_option::whereIn('concet_spa_questions_id', $questionEntriesToDelete)->delete();

        // Then soft delete question entries
        DN_medical_question_entry::whereIn('id', $questionEntriesToDelete)->delete();

        $this->logSoftDeletion($questionEntriesToDelete, 'question_entries');
    }
}

// Helper methods remain the same
private function mapRequiredValue(string $required): int
{
    switch ($required) {
        case 'required':
            return 1;
        case 'none':
            return 2;
        default:
            return 0;
    }
}

private function questionEntryHasAnswers(int $questionEntryId): bool
{
    return DB::table('dn_patient_medical_question_answers')
        ->where('concet_spa_questions_id', $questionEntryId)
        ->whereNull('deleted_at')
        ->exists();
}

private function logSoftDeletion(array $ids, string $type): void
{
    $user = auth()->user();

    \Log::info("Soft deleted $type", [
        'user_id' => $user->id,
        'deleted_ids' => $ids,
        'type' => $type,
        'timestamp' => now()->toDateTimeString()
    ]);
}
/**
 * Validate the request data
 */
private function validateRequest(Request $request): array
{
    $titleRule = [
        'required',
        'string',
        'max:255',
        Rule::unique('dn_medical_questions', 'title')->ignore($request->id),
        function ($attribute, $value, $fail) {
            $trimmedValue = trim($value);

            if (preg_match('/\s{2,}/', $trimmedValue)) {
                $fail('The title cannot contain multiple consecutive spaces.');
            }

            if ($value !== $trimmedValue) {
                $fail('The title cannot have leading or trailing spaces.');
            }
        },
    ];

    return $request->validate([
        'id' => 'required|integer',
        'title' => $titleRule,
        'description' => 'required|string',
        'status' => 'required',
        'language' => 'required',
        'questions' => 'required|array',
        'questions.*.id' => 'nullable|integer',
        'questions.*.question' => 'required|string',
        'questions.*.required' => 'required|in:yes,no',
        'questions.*.status' => 'nullable|in:9,10',
        'questions.*.type' => 'required|in:radio,checkbox,text',
        'questions.*.options' => 'sometimes|array',
        'questions.*.options.*.id' => 'nullable|integer',
        'questions.*.options.*.status' => 'nullable|in:9,10',
        'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
        'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:none,optional,required',
    ]);
}

private function logAction(?int $userId, int $pageId, string $pageName, string $action): void
{
    DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $pageId,
        'pagename' => $pageName,
        'action' => $action,
        'status' => $action,
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => '',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

public function concent_show()
{
    $concent = DB::table('dn_medical_questions')
    ->leftJoin('users', 'dn_medical_questions.users_id', '=', 'users.id')
    ->join('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('categories', 'dn_medical_questions.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
    ->leftJoin('services', 'dn_medical_questions.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
    ->select(
        'dn_medical_questions.id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_questions.remark',
        // 'dn_medical_questions.service_type',
        'users.username as username',
        'statuses.StatusName as status',
        'dn_medical_questions.created_at',
        'dn_medical_questions.updated_at',
        'dn_medical_questions.language',
        DB::raw(
                '(SELECT COUNT(*)
                FROM dn_medical_question_entries
                WHERE dn_medical_question_entries.concet_spas_id = dn_medical_questions.id
                AND dn_medical_question_entries.deleted_at IS NULL
                ) as num_question'
            ),
        DB::raw(
        "CASE
                WHEN categories.name IS NULL AND services.ServiceName IS NULL THEN 'n/a'
                WHEN categories.name IS NULL THEN CONCAT('service(', services.ServiceName, ')')
                WHEN services.ServiceName IS NULL THEN CONCAT('category(', categories.name, ')')
                ELSE CONCAT('category(', categories.name, '), service(', services.ServiceName, ')')
            END as service_type"
        )
    )
    ->orderBy('dn_medical_questions.created_at', 'desc')
    ->get();
                // Map language values to their display names
            // Map language values to their display names
    $languageMap = config('dn_options.med_quest_language', [
        1 => 'English',
        2 => 'Amharic',
        3 => 'Amharic & English',
    ]);

    // return DataTables::of($concent)
    //   ->addIndexColumn()
    //   ->toJson();
    return DataTables::of($concent)
        ->addIndexColumn()
        ->editColumn('language', function($row) use ($languageMap) {
            // Get the language value from the database
            $languageValue = $row->language;

            // Return the mapped language name or the original value if not found
            return $languageMap[$languageValue] ?? $languageValue;
        })
        ->toJson();
}
public function concent_show_single($id)
{
    $concent_partent = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('users', 'dn_medical_questions.users_id', '=', 'users.id')

    ->leftJoin('categories', 'dn_medical_questions.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
    ->leftJoin('services', 'dn_medical_questions.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
    ->select(
        'dn_medical_questions.id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'statuses.StatusName as status',
        'dn_medical_questions.created_at',
        'dn_medical_questions.updated_at',
        'dn_medical_questions.language',
        'users.FullName as create_by',
        DB::raw(
        "CASE
                WHEN categories.name IS NULL AND services.ServiceName IS NULL THEN 'n/a'
                WHEN categories.name IS NULL THEN CONCAT('service(', services.ServiceName, ')')
                WHEN services.ServiceName IS NULL THEN CONCAT('category(', categories.name, ')')
                ELSE CONCAT('category(', categories.name, '), service(', services.ServiceName, ')')
            END as service_type"
        )
    )
    ->where('dn_medical_questions.id', $id)
    ->first();

    $concent_question = DB::table('dn_medical_question_entries')
    ->leftJoin('users', 'dn_medical_question_entries.users_id', '=', 'users.id')
    ->join('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->join('statuses', 'dn_medical_question_entries.statuses_id', '=', 'statuses.id')
    ->select(
'dn_medical_questions.statuses_id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_question_entries.id',
        'dn_medical_question_entries.question',
        'dn_medical_question_entries.required',
        'dn_medical_question_entries.type',
        'users.username as username',
        'statuses.StatusName as status',
        DB::raw('(
        SELECT COUNT(*)
        FROM dn_medical_question_options
        WHERE dn_medical_question_options.concet_spa_questions_id = dn_medical_question_entries.id AND dn_medical_question_options.deleted_at IS NUll
        ) as num_options')
    )
    ->where('dn_medical_question_entries.concet_spas_id', $id)
    ->whereNull('dn_medical_question_entries.deleted_at') // ✅ exclude soft deleted entries
    ->orderBy('dn_medical_question_entries.created_at', 'asc')
    ->get();

    return response()->json([
    'concet' => $concent_partent,
    'question' => $concent_question,
    'actions' => DN_medical_question::actions($id),
    ]);
}

public function concent_show_multipe($id)
{
    // Get parent consent spa
    $concent_parent = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('users', 'dn_medical_questions.users_id', '=', 'users.id')
    ->select(
        'dn_medical_questions.id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_questions.service_type',
        'dn_medical_questions.categories_id',
        'dn_medical_questions.services_id',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'dn_medical_questions.created_at',
        'dn_medical_questions.updated_at',
        'users.FullName as create_by',
        'dn_medical_questions.language',
    )
    ->where('dn_medical_questions.id', $id)
    ->first(); // assuming only one

    // Get all questions under this consent spa
    $concent_questions = DB::table('dn_medical_question_entries')
    ->leftJoin('users', 'dn_medical_question_entries.users_id', '=', 'users.id')
    ->join('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->join('statuses', 'dn_medical_question_entries.statuses_id', '=', 'statuses.id')
    ->select(
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_question_entries.id',
        'dn_medical_question_entries.question',
        'dn_medical_question_entries.required',
        'dn_medical_question_entries.type',
        'users.FullName as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        DB::raw('(
                SELECT COUNT(*)
                FROM dn_medical_question_options
                WHERE dn_medical_question_options.concet_spa_questions_id = dn_medical_question_entries.id
            ) as num_options')
    )
    ->where('dn_medical_question_entries.concet_spas_id', $id)
    ->whereNull('dn_medical_question_entries.deleted_at') // ✅ exclude soft deleted entries
    ->orderBy('dn_medical_question_entries.created_at', 'asc')
    ->get();

    // Extract question IDs for options
    $questionIds = $concent_questions->pluck('id')->toArray();

    // Get options for all questions
    // $options = DB::table('dn_medical_question_options')
    // ->leftJoin('statuses', 'dn_medical_question_options.statuses_id', '=', 'statuses.id')
    // ->whereIn('dn_medical_question_options.concet_spa_questions_id', $questionIds)
    // ->select(
    //     'dn_medical_question_options.id as id',
    //     'dn_medical_question_options.concet_spa_questions_id',
    //     'dn_medical_question_options.name as name',
    //     'dn_medical_question_options.required',
    //     'statuses.StatusName as status',
    //     'statuses.id as status_id'
    // )
    // ->get();

$options = DB::table('dn_medical_question_options')
    ->leftJoin('statuses', 'dn_medical_question_options.statuses_id', '=', 'statuses.id')
    ->whereIn('dn_medical_question_options.concet_spa_questions_id', $questionIds)
    ->select(
        'dn_medical_question_options.id as id',
        'dn_medical_question_options.concet_spa_questions_id',
        'dn_medical_question_options.name as name',
        'dn_medical_question_options.required',
        'statuses.StatusName as status',
        'statuses.id as status_id'
    )
     ->whereNull('dn_medical_question_options.deleted_at') // ✅ exclude soft deleted entries
    ->get()
    ->map(function ($option) {
        $requiredMap = [
            2 => 'none',
            1 => 'required',
            0 => 'optional'
        ];

        $requiredStatus = isset($requiredMap[(int)$option->required])
            ? $requiredMap[(int)$option->required]
            : 'unknown';
        $option->required = $requiredStatus;
        return $option;
    });
    // spa_settings
    return response()->json([
    'concet' => $concent_parent,
    'questions' => $concent_questions,
    'options' => $options,
    ]);
}

public function parent_action()
{
    $actions = DB::table('actions')
    ->orderBy('id', 'desc')
    ->where('pagename', 'like', '%spa_settings%')
    ->get();

    return response()->json($actions); // ← Make sure it's just $actions here
}

public function get_concent_list_spa()
{
    $concerts = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('dn_medical_question_details', 'dn_medical_questions.id', '=', 'dn_medical_question_details.concet_spas_id')
    ->select(
        'dn_medical_questions.id',
        'dn_medical_questions.name',
        'dn_medical_questions.type',
        'dn_medical_questions.catagory',
        'statuses.StatusName as status',
        DB::raw('COUNT(dn_medical_question_details.id) as details_count')
    )
    ->where('statuses.id', 9)
    ->groupBy('dn_medical_questions.id', 'dn_medical_questions.name', 'dn_medical_questions.type', 'dn_medical_questions.catagory', 'statuses.StatusName')
    ->get()
    ->map(function ($concert) {
        $concert->has_details = $concert->details_count > 0;
        unset($concert->details_count);
        return $concert;
    });

    return response()->json([
    'data' => $concerts,
    ]);
}

public function client_concent($id)
{
    $client_consent = DB::table('dn_patient_medical_questions')
    ->join('statuses', 'dn_patient_medical_questions.statuses_id', '=', 'statuses.id')
    ->join('memberships', 'dn_patient_medical_questions.memberships_id', '=', 'memberships.id')
    ->select(
        'dn_patient_medical_questions.id',
        'dn_patient_medical_questions.concent_id',
        'dn_patient_medical_questions.created_at',
        'memberships.LoyalityStatus as service',

        'statuses.StatusName as status'
        // DB::raw('COUNT(dn_medical_question_details.id) as details_count')
    )
    ->where('dn_patient_medical_questions.statuses_id', 9)
    ->where('dn_patient_medical_questions.memberships_id', $id)
    ->get();

    return DataTables::of($client_consent)
    ->addIndexColumn()
    ->toJson();
}

//   public function client_concent_form_info($id)
//   {
//     $client_consent = DB::table('dn_patient_medical_questions')
//       ->join('statuses', 'dn_patient_medical_questions.statuses_id', '=', 'statuses.id')
//     //   ->join('memberships', 'dn_patient_medical_questions.memberships_id', '=', 'memberships.id')
//       ->leftJoin('dn_patient_medical_question_answers', 'dn_patient_medical_question_answers.client_concents_id', '=', 'dn_patient_medical_questions.id')
//       ->leftJoin(
//         'dn_medical_question_entries',
//         'dn_patient_medical_question_answers.concet_spa_questions_id',
//         '=',
//         'dn_medical_question_entries.id'
//       )
//       ->leftJoin(
//         'dn_medical_question_options',
//         'dn_patient_medical_question_answers.concet_spa_questions_options_id',
//         '=',
//         'dn_medical_question_options.id'
//       )
//       ->leftJoin('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
//       ->select(
//         'dn_patient_medical_questions.id',
//         'dn_patient_medical_questions.concent_id',
//         'dn_patient_medical_questions.created_at',
//         'dn_medical_question_entries.question',
//         'dn_medical_question_options.name as option_name',
//         'dn_medical_questions.title as spa_title',
//         'dn_medical_questions.description as spa_description',
//         // 'memberships.LoyalityStatus as service',
//         'statuses.StatusName as status'
//       )
//     //   ->where('dn_patient_medical_questions.statuses_id', 9)
//       ->where('dn_patient_medical_questions.id', $id)
//       ->get();

//     return response()->json([
//       'data' => $client_consent,
//     ]);
//   }
public function client_concent_form_info($id, $mode, $type)
{
    $client_consent = DB::table('dn_patient_medical_questions')
    //   ->join('memberships', 'dn_patient_medical_questions.memberships_id', '=', 'memberships.id')
    ->leftJoin(
        'dn_patient_medical_question_answers',
        'dn_patient_medical_question_answers.client_concents_id',
        '=',
        'dn_patient_medical_questions.id'
        )
    ->leftJoin(
        'dn_medical_question_entries',
        'dn_patient_medical_question_answers.concet_spa_questions_id',
        '=',
        'dn_medical_question_entries.id'
    )
    ->leftJoin(
        'dn_medical_question_options',
        'dn_patient_medical_question_answers.concet_spa_questions_options_id',
        '=',
        'dn_medical_question_options.id'
    )
    ->leftJoin('dn_medical_questions', 'dn_patient_medical_questions.medical_question_id', '=', 'dn_medical_questions.id')
    ->leftJoin('categories', 'dn_patient_medical_questions.categories_id', '=', 'categories.id')
    ->leftJoin('services', 'dn_patient_medical_questions.services_id', '=', 'services.id')
    ->select(
        'dn_patient_medical_questions.id',
        'dn_patient_medical_questions.concent_id',
        'dn_patient_medical_questions.created_at',
        'dn_patient_medical_questions.users_id',
        'dn_patient_medical_questions.expires_on',
        'dn_patient_medical_questions.service_type',
        'dn_patient_medical_questions.categories_id',
        'dn_patient_medical_questions.services_id',
        'dn_patient_medical_questions.signature',
        'dn_patient_medical_questions.manual_signature',
        'dn_patient_medical_questions.remark',
        'dn_medical_question_entries.question',
        'dn_medical_question_entries.id as question_id',
        'dn_patient_medical_question_answers.text_answer',
        'dn_medical_question_options.name as option_name',
        'dn_medical_question_options.id as option_id',
        'dn_medical_questions.title as spa_title',
        'dn_medical_questions.id as spa_id',
        'dn_medical_questions.description as spa_description',
        // 'memberships.LoyalityStatus as service',
        // 'statuses.StatusName as status',
        'dn_patient_medical_questions.status',
        'dn_patient_medical_questions.id',
        'dn_patient_medical_questions.mode',
        'dn_medical_questions.language as med_quest_language',
        'categories.Name as category_name',
        'services.ServiceName as service_name'
    )
    //   ->where('dn_patient_medical_questions.statuses_id', 9)
    ->where('dn_patient_medical_questions.mode', $mode)
    ->where('dn_patient_medical_questions.service_type', $type)
    ->where('dn_patient_medical_questions.id', $id)
    ->whereNull('dn_medical_question_entries.deleted_at') // ✅ exclude soft deleted entries
    ->whereNull('dn_medical_question_options.deleted_at')
    ->get();


    // Transform the data into a more structured format
    $structuredData = [];
    foreach ($client_consent as $item) {
    if (!isset($structuredData[$item->spa_id])) {
        $structuredData[$item->spa_id] = [
        'spa_title' => $item->spa_title,
        'spa_description' => $item->spa_description,
        //   'service' => $item->service,
        'questions' => [],
        ];
    }

    if (!isset($structuredData[$item->spa_id]['questions'][$item->question_id])) {
        $structuredData[$item->spa_id]['questions'][$item->question_id] = [
        'question' => $item->question,
        'text_answer' => $item->text_answer, // This now comes from dn_patient_medical_question_answers
        'has_options' => false,
        'options' => [],
        ];
    }

    if ($item->option_id) {
        $structuredData[$item->spa_id]['questions'][$item->question_id]['has_options'] = true;
        $structuredData[$item->spa_id]['questions'][$item->question_id]['options'][] = [
        'name' => $item->option_name,
        'id' => $item->option_id,
        'selected' => true,
        ];
    }
    }

    // dd($client_consent);
    $ptMedQuestId = ($client_consent) ? $client_consent->first()->id : 0;

    $encoder = DN_patient_medical_question::encoder($client_consent->first()->users_id);

$answers = DB::table('dn_patient_medical_question_answers')
    ->join('dn_medical_question_entries', 'dn_patient_medical_question_answers.concet_spa_questions_id', '=', 'dn_medical_question_entries.id')
    ->join('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->select(
        'dn_patient_medical_question_answers.*',
        // 'dn_patient_medical_question_answers.id as answer_id',
        // 'dn_patient_medical_question_answers.client_concents_id',
        // 'dn_patient_medical_question_answers.answer_value', // replace with your actual answer field
        'dn_medical_question_entries.id as question_id',
        'dn_medical_question_entries.type as question_type',
        'dn_medical_questions.title as question_title'
    )
    ->where('dn_patient_medical_question_answers.client_concents_id', $ptMedQuestId)
    ->get();


    $actions =  actions::where('pageid', $ptMedQuestId)
                        ->where('pagename', 'med_quest')
                        ->join('users', 'actions.user_id', '=', 'users.id')
                        ->orderBy('actions.id', 'desc')
                        ->get(['actions.*', 'users.FullName as user']);

                        // dd($structuredData);

    return response()->json([
    'data' => array_values($structuredData),
    'consent_info' => [
        'concent_id' => $client_consent->first()->concent_id,
        'created_at' => $client_consent->first()->created_at,
        'status' => $client_consent->first()->status,
        'expires_on' => $client_consent->first()->expires_on,
        'id' => $client_consent->first()->id,
        'mode' => $client_consent->first()->mode,
        'language' => $client_consent->first()->med_quest_language,
        'form_id' => $client_consent->first()->spa_id,
        'form_title' => $client_consent->first()->spa_title,
        'answers' => $answers,
        'type' => $client_consent->first()->service_type,
        'signature' => $client_consent->first()->signature,
        'category_name' => $client_consent->first()->category_name,
        'service_name' => $client_consent->first()->service_name,
        'categories_id' => $client_consent->first()->categories_id,
        'services_id' => $client_consent->first()->services_id,
        'manual_signature' => $client_consent->first()->manual_signature,
        'remark' => $client_consent->first()->remark,

    ],
    'actions' => $actions,
    'encoder' => $encoder,
    ]);
}

public function get_concent_choise($id)
{
    $concent = DB::table('dn_medical_question_details')
    ->leftJoin('users', 'dn_medical_question_details.users_id', '=', 'users.id')
    ->join('statuses', 'dn_medical_question_details.statuses_id', '=', 'statuses.id')
    ->select(
        'dn_medical_question_details.id',
        'dn_medical_question_details.name',
        'dn_medical_question_details.remark',
        'users.FullName as username',
        'statuses.StatusName as status'
    )
    ->where('dn_medical_question_details.concet_spas_id', $id)
    ->orderBy('dn_medical_question_details.id', 'desc')
    ->get();

    return response()->json([
    'data' => $concent,
    ]);
}

public function consent_store(Request $request)
{
    // dd($request->all());

    DB::beginTransaction();
    try {
    $user = auth()->user();
    $userId = $user ? $user->id : null;

    // Validate required fields
    if (empty($request->med_patientID)) {
        return response()->json(
        [
            'success' => false,
            'message' => 'Patient is required',
        ],
        400
        );
    }

    //   $cocnete_que = DB::table('dn_patient_medical_questions')
    //     // ->join('dn_medical_question_tablets', 'dn_patient_medical_questions.concet_tablets_id', '=', 'dn_medical_question_tablets.id')
    //     ->where([
    //       ['memberships_id', '=', $request->client_id_concent],
    //     //   ['service_type', '=', $request->clientservice],
    //     //   ['dn_medical_question_tablets.device_id', '=', $request->device_info],
    //     ])
    //     ->select('dn_patient_medical_questions.id') // Only get the ID needed for update
    //     ->first();

    //   if ($cocnete_que) {
    //     DB::table('dn_patient_medical_questions')
    //       ->where('id', $cocnete_que->id)
    //       ->update([
    //         'statuses_id' => 10,
    //         'updated_at' => now(),
    //       ]);
    //   } else {
    //     return response()->json(['error' => 'Consent record not found.'], 404);
    //   }

    //   $concentId = now()->format('Y-m');

    // generate record ID
    if (empty($request->pt_med_quest_id)) {
        $next = 1;
        $count = DN_patient_medical_question::all()->count();
        if ($count > 0) {
            $next = $count + 1;
        }
        $nextNum = DN_patient_medical_question::formatID($next);
        $recordID = config('dn_constants.dn_med_quest_id_prefix')
        . $nextNum
        . '/'
        . config('dn_constants.curr_fiscal_year_code');
        $concentId = $recordID;
    }
    else {
        $concentId = $request->client_id_concent;
    }

    // Process the signature
    if ($request->filled('signature')) {
        $signatureData = $request->input('signature');
        $folderPath = public_path('concet_signature/uploads/clinic/');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        $image_parts = explode(';base64,', $signatureData);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'signature_' . uniqid() . '.png';
        $filePath = $folderPath . $fileName;

        file_put_contents($filePath, $image_base64);
    }

    if (empty($request->pt_med_quest_id)) {
    // Create main consent record
    $clientConcentId = DB::table('dn_patient_medical_questions')->insertGetId([
        'concent_id' => $concentId,
        'memberships_id' => $request->med_patientID,
        'status' => config('dn_constants.draft_med_quest_status'),
        'users_id' => $userId,
        'created_at' => now(),
        'updated_at' => now(),
        'expires_on' => Carbon::createFromFormat('Y-m-d', date('Y-m-d'))->addDays(config('dn_constants.medical_question_duration')),
        'appointment_id' => $request->med_appt_id,
        'services_id' => $request->type_sc == config('dn_constants.service_med_quest_type') ? $request->service : null,
        'categories_id' => $request->type_sc == config('dn_constants.category_med_quest_type') ? $request->category : null,
        'service_type' => $request->type_sc,
        'mode' => $request->collection_mode,
        'medical_question_id' => $request->med_concent_form_id,
        'signature' => $fileName ? 'concet_signature/uploads/clinic/' . $fileName : null,
        'remark' => $request->representativeCheck ? 'Signed by representative: ' . $request->representativeName : null,
        'manual_signature' => $request->manualSignatureCheck ? 1 : 0,
    ]);
    }
    else {
        $clientConcentId = $request->pt_med_quest_id;
        // Update existing consent record
        DB::table('dn_patient_medical_questions')
            ->where('id', $clientConcentId)
            ->update([
                'mode' => $request->collection_mode,
                'signature' => $fileName ? 'concet_signature/uploads/clinic/' . $fileName : null,
                'remark' => $request->representativeCheck ? 'Signed by representative: ' . $request->representativeName : null,
                'manual_signature' => $request->manualSignatureCheck ? 1 : 0,
            ]);
    }

    $nonQuestFields = ['_token', 'client_id_concent', 'med_appt_id', 'med_patientID', 'collection_mode', 'type_sc', 'category', 'service',  'med_concent_form_id', 'pt_med_quest_id', 'representativeName', 'manualSignatureCheck', 'signature', 'representativeCheck', 'spaConsentCheck'];
    // Process all responses
    foreach ($request->all() as $key => $value) {
        // Skip non-question fields
        if (in_array($key, $nonQuestFields)) {
        continue;
        }

        // Skip description fields (we'll handle them with their parent questions)
        if (str_ends_with($key, '_desc')) {
        continue;
        }

        // Parse the question parts
        $parts = explode('_', $key);
        $spaTitle = implode('_', array_slice($parts, 1, -1)); // Handles titles with multiple underscores
        $questionIndex = end($parts);

        // Get the question ID
        $questionId = $this->getQuestionId($spaTitle, $questionIndex);
        if (!$questionId) {
        Log::error("Question not found for spa: $spaTitle, index: $questionIndex");
        continue;
        }

        // delete existing answers for this question and consent, if edit mode
        if ($request->pt_med_quest_id) {
            DB::table('dn_patient_medical_question_answers')
                ->where('client_concents_id', $clientConcentId)
                ->where('concet_spa_questions_id', $questionId)
                ->delete();
        }
        // Handle checkbox arrays (multiple selections)
        if (is_array($value)) {
        foreach ($value as $optionValue) {
            // $descField = "{$key}_desc";
            // $desc = $request->input("{$descField}.{$optionValue}") ?? null;
            // $this->saveAnswer($clientConcentId, $questionId, $optionValue, $userId, $desc);
            $this->saveAnswer($clientConcentId, $questionId, $optionValue, $userId, $request, $key);
        }
        }
        // Handle single values (radio buttons/text)
        else {
        $this->saveAnswer($clientConcentId, $questionId, $value, $userId, $request, $key);
        }
    }
    DB::commit();
    //   ACTION LOG - start
    if ($request->pt_med_quest_id) {
        $action='Edited';
        $findid = $clientConcentId;
    } else {
        // save action log
        $findid = $clientConcentId;
        $action='Created';
    }
    //   ACTION LOG - start
    $user = auth()->user();
    $userId = $user->id;
    $this->logAction($userId, $findid, 'med_quest', $action);
    $record=DN_patient_medical_question::with('appointment')->find($clientConcentId);
    $this->broadcastUpdate($record, $action, 'med_quest');

    return response()->json([
        'success' => true,
        'message' => 'Consent saved successfully',
        'concent_id' => $clientConcentId,
    ]);
    } catch (\Exception $e) {
    DB::rollBack();
    return response()->json(
        [
        'success' => false,
        'message' => 'Error saving consent: ' . $e->getMessage(),
        'trace' => config('app.debug') ? $e->getTrace() : null,
        ],
        500
    );
    }
}

private function saveAnswer($clientConcentId, $questionId, $value, $userId, $request, $originalKey)
{
    // Check if this is an option from predefined list
    $option = DB::table('dn_medical_question_options')
    ->where('name', $value)
    ->where('concet_spa_questions_id', $questionId)
    ->first();

    // Get description if exists
    $description = null;
    $descKey = $originalKey . '_desc';

    // Handle description for checkbox arrays
    if (is_array($request->input($originalKey))) {
    $description = $request->input($descKey . '.' . $value, null);
    }
    // Handle description for radio buttons
    elseif ($request->has($descKey. '.' . $value)) {
    $description = $request->input($descKey . '.' . $value, null);
    }

    // Insert the answer
    DB::table('dn_patient_medical_question_answers')->insert([
    'client_concents_id' => $clientConcentId,
    'text_answer' => $option ? null : $value, // Store in text_answer if not a predefined option
    'concet_spa_questions_id' => $questionId,
    'concet_spa_questions_options_id' => $option ? $option->id : null,
    'statuses_id' => 1,
    'users_id' => $userId,
    'descripiton' => $description,
    'created_at' => now(),
    'updated_at' => now(),
    ]);
}

private function getQuestionId($spaTitle, $questionIndex)
{
    // Replace underscores with spaces for titles like "Hydration_&_Aftercare"
    $spaTitle = str_replace('_', ' ', $spaTitle);

    return DB::table('dn_medical_question_entries')
    ->join('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->where('dn_medical_questions.title', $spaTitle)
    ->orderBy('dn_medical_question_entries.id')
    ->skip($questionIndex)
    ->take(1)
    ->value('dn_medical_question_entries.id');
}

public function changeStatus(Request $request, $id)
{
    $newStatusId = $request->status === 'active' ? 1 : 2; // Match with your statuses table IDs
    DB::table('dn_medical_questions')
    ->where('id', $id)
    ->update(['statuses_id' => $newStatusId]);

    return response()->json(['message' => 'Status updated successfully.']);
}

public function concent_question_option_edit_data($id)
{
    $concent_question = DB::table('dn_medical_question_entries')
    ->leftJoin('users', 'dn_medical_question_entries.users_id', '=', 'users.id')
    ->join('dn_medical_questions', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
    ->join('statuses', 'dn_medical_question_entries.statuses_id', '=', 'statuses.id')
    ->select(
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'dn_medical_question_entries.id',
        'dn_medical_question_entries.concet_spas_id',
        'dn_medical_question_entries.question',
        'dn_medical_question_entries.required',
        'dn_medical_question_entries.type',
        'users.FullName as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        DB::raw('(
                SELECT COUNT(*)
                FROM dn_medical_question_options
                WHERE dn_medical_question_options.concet_spa_questions_id = dn_medical_question_entries.id AND dn_medical_question_options.deleted_at IS NULL
            ) as num_options')
    )
    ->where('dn_medical_question_entries.id', $id)
    ->first();

    if (!$concent_question) {
    return response()->json(['message' => 'Question not found'], 404);
    }

    $concent_parent = DB::table('dn_medical_questions')
    ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
    ->leftJoin('users', 'dn_medical_questions.users_id', '=', 'users.id')
    ->select(
        'dn_medical_questions.id',
        'dn_medical_questions.title',
        'dn_medical_questions.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'dn_medical_questions.created_at',
        'dn_medical_questions.updated_at',
        'dn_medical_questions.service_type',
        'dn_medical_questions.categories_id',
        'dn_medical_questions.services_id',
        'dn_medical_questions.language',
        'users.FullName as create_by'
    )
    ->where('dn_medical_questions.id', $concent_question->concet_spas_id)

    ->first();

    // Fetch the options for the question with proper ID field name
    $options = DB::table('dn_medical_question_options')
    ->where('dn_medical_question_options.concet_spa_questions_id', $id)
    //   ->where('dn_medical_question_options.statuses_id', 9) // Only active options
    ->select(
        'dn_medical_question_options.id as id', // Changed from 'option_id' to 'id'
        'dn_medical_question_options.concet_spa_questions_id',
        'dn_medical_question_options.name as name',
        'dn_medical_question_options.required',
        'dn_medical_question_options.statuses_id as status_id',
        'dn_medical_question_options.type',
        'dn_medical_question_options.remark'
    )
    ->whereNull('dn_medical_question_options.deleted_at') // ✅ exclude soft deleted entries
    ->get()
    ->map(function ($option) {
        return [
        'id' => $option->id,
        'name' => $option->name,
        'status_id' => $option->status_id,
        'required' => ($option->required == 1 ? 'required' : ($option->required == 2 ? 'none' : 'optional')),
        ];
    });
    return response()->json([
    'concet' => $concent_parent,
    'question' => $concent_question,
    'options' => $options,
    ]);
}

public function concent_question_option_update(Request $request, $id)
{
    $data = $request->validate([
    'title' => 'required_if:id,0|string|max:255',
    'description' => 'required_if:id,0|string',
    'questions' => 'required|array',
    'questions.*.id' => 'nullable|integer',
    'questions.*.question' => 'required|string',
    'questions.*.type' => 'required|string',
    'questions.*.required' => 'required|in:yes,no',
    'questions.*.statuses_id' => 'required|integer',
    'questions.*.options' => 'array',
    'questions.*.options.*.id' => 'nullable|integer',
    'questions.*.options.*.name' => 'required_with:questions.*.options.*.id|string',
    'questions.*.options.*.required' => 'required_if:questions.*.type,checkbox,radio|in:none,optional,required',
    ]);

    if ($id == 0) {
    // Create new parent consent
    $consent = DN_medical_question::create([
        'title' => $data['title'],
        'description' => $data['description'],
        'statuses_id' => $data['questions'][0]['statuses_id'], // Use first question's status
        'users_id' => auth()->id(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $id = $consent->id; // Use new ID for questions
    } else {
    // Update existing parent consent
    DN_medical_question::findOrFail($id)->update([
        'title' => $data['title'],
        'description' => $data['description'],
        'updated_at' => now(),
    ]);
    }

    // Process each question
    foreach ($data['questions'] as $question) {
    if ($question['id'] === 0 || $question['id'] === null) {
        // Create new question
        $newQuestion = DN_medical_question_entry::create([
        'concet_spas_id' => $id,
        'question' => $question['question'],
        'type' => $question['type'],
        'required' => $question['required'] === 'yes' ? 1 : 0,
        'statuses_id' => $question['statuses_id'],
        ]);
        $questionId = $newQuestion->id;
    } else {
        // Update existing question
        $questionModel = DN_medical_question_entry::findOrFail($question['id']);
        $questionModel->update([
        'question' => $question['question'],
        'type' => $question['type'],
        'required' => $question['required'] === 'yes' ? 1 : 0,
        'statuses_id' => $question['statuses_id'],
        ]);
        $questionId = $question['id'];
    }
    // Handle options
    $existingOptionIds = [];
    if (!empty($question['options'])) {
        foreach ($question['options'] as $option) {
        if ($option['name']) {
            if ($option['id']) {
            // Update existing option
            DN_medical_question_option::where('id', $option['id'])->update([
                'name' => $option['name'],
                'required' => ($option['required'] === 'required' ? 1 : ($option['required'] === 'none' ? 2 : 0)), // Map to boolean
            ]);
            $existingOptionIds[] = $option['id'];
            } else {
            // Create new option
            $newOption = DN_medical_question_option::create([
                'concet_spa_questions_id' => $questionId,
                'name' => $option['name'],
                'required' => ($option['required'] === 'required' ? 1 : ($option['required'] === 'none' ? 2 : 0)),
            ]);
            $existingOptionIds[] = $newOption->id;
            }
        }
        }
    }

    // Delete removed options
    DN_medical_question_option::where('concet_spa_questions_id', $questionId)
        ->whereNotIn('id', $existingOptionIds)
        ->delete();
    }

    return response()->json(['message' => 'updated', 'id' => $id]); // Return the consent ID
}

    public function concent_question_option_info($id)
{
    $options = DB::table('dn_medical_question_options')
    ->leftJoin('users', 'dn_medical_question_options.users_id', '=', 'users.id')
    ->join('statuses', 'dn_medical_question_options.statuses_id', '=', 'statuses.id')
    ->select(
        'dn_medical_question_options.id',
        'dn_medical_question_options.name',
        'dn_medical_question_options.required',
        'dn_medical_question_options.type',
        'dn_medical_question_options.remark',
        'users.FullName as username',
        'statuses.StatusName as status'
    )
    ->where('dn_medical_question_options.concet_spa_questions_id', $id)
    ->whereNull('dn_medical_question_options.deleted_at')
    ->orderBy('dn_medical_question_options.id', 'asc')
    ->get()
    ->map(function ($item) {
        $item->required_text = $item->required == 1 ? 'Required' : ($item->required == 2 ? 'NV' : 'Optional');
        return $item;
    });

    return response()->json([
    'data' => $options,
    ]);
}

    public function voidPatientMedicalQuestionaire(Request $request, $id)
    {
        $rec = DN_patient_medical_question::with('appointment')->find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_med_quest_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);
        // response content
        $this->broadcastUpdate($rec, 'Void', 'med_quest');
        $result['success'] = true;
        $result['status'] = "Patient Medical Questionaire void successfully";

        return response()->json($result);
    }

    public function undoVoidPatientMedicalQuestionaire(Request $request, $id)
    {
        $rec = DN_patient_medical_question::with('appointment')->find($id);
        $rec->status = $rec->temp_status;
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Undo Void", 'status' => "Undo", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        // response content
        $this->broadcastUpdate($rec, 'Undo Void', 'med_quest');
        $result['success'] = true;
        $result['status'] = "VitalSign Undo void successfully";

        return response()->json($result);
    }

    public function verifyPatientMedicalQuestionaire(Request $request, $id)
    {
        $rec = DN_patient_medical_question::find($id);
        $rec->status = config('dn_constants.verified_med_quest_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Verified", 'status' => "Verified", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        // response content
        $result['success'] = true;
        $result['status'] = "Patient Medical Questionaire Verified successfully";

        return response()->json($result);
    }

    public function backToDraftPatientMedicalQuestionaire(Request $request, $id,$reason)
    {
        $rec = DN_patient_medical_question::with('appointment')->find($id);
        $rec->status = config('dn_constants.draft_med_quest_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Back to draft", 'status' => "Back", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $reason]);
        // response content
        //LOG BROADCAST
        $this->broadcastUpdate($rec, 'Back to draft', 'med_quest');
        $result['success'] = true;
        $result['data'] = $rec;
        $result['status'] = "Patient Medical Questionaire back to draft successfully";
        return response()->json($result);
    }

    public function backToVerifiedPatientMedicalQuestionaire(Request $request, $id,$reason)
    {
        $rec = DN_patient_medical_question::find($id);
        $rec->status = config('dn_constants.verified_med_quest_status');
        $rec->save();
        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Back to Verified", 'status' => "Back", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $reason]);
        // response content
        $result['success'] = true;
        $result['data'] = $rec;
        $result['status'] = "Patient Medical Questionaire back to verified successfully";
        return response()->json($result);
    }
    public function submitPatientMedicalQuestionaire(Request $request, $id)
    {
        $rec = DN_patient_medical_question::with('appointment')->find($id);
        $rec->status = config('dn_constants.submitted_med_quest_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "med_quest", 'action' => "Submitted", 'status' => "Submit", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        //LOG BROADCAST
        $this->broadcastUpdate($rec, 'Submitted', 'med_quest');
        // response content
        $result['success'] = true;
        $result['status'] = "Patient Medical Questionaire Submitted successfully";

        return response()->json($result);
    }


//   public function getConsentData()
//   {
//     $concent_raw = DB::table('dn_medical_questions')
//       ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
//       ->leftJoin('dn_medical_question_entries', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
//       ->leftJoin(
//         'dn_medical_question_options',
//         'dn_medical_question_options.concet_spa_questions_id',
//         '=',
//         'dn_medical_question_entries.id'
//       )
//       ->select(
//         'dn_medical_questions.id as spa_id',
//         'dn_medical_questions.title',
//         'dn_medical_questions.description',
//         'dn_medical_questions.remark',
//         'statuses.StatusName as status',
//         'dn_medical_question_entries.id as question_id',
//         'dn_medical_question_entries.question',
//         'dn_medical_question_entries.required',
//         'dn_medical_question_entries.type',
//         'dn_medical_question_options.name as option_name',
//         DB::raw("CASE WHEN dn_medical_question_options.required = 1 THEN 'required' ELSE 'optional' END as required")
//       )
//     //   ->where('statuses.id', 9)
//       ->where('dn_medical_question_entries.statuses_id', 9)
//       ->orderBy('dn_medical_question_entries.id', 'asc')
//       ->orderBy('dn_medical_question_options.id', 'asc')
//       ->get();
//     $terms = DB::table('terms_and_condtions')
//       ->where('terms_and_condtions.statuses_id', 9)
//       ->get();

//     $concent = $concent_raw
//       ->groupBy('spa_id')
//       ->map(function ($items) {
//         $spa = $items->first();
//         $questions = $items
//           ->groupBy('question_id')
//           ->map(function ($qItems) {
//             $q = $qItems->first();
//             return [
//               'question' => $q->question,
//               'required' => $q->required,
//               'type' => $q->type,
//               'options' => $qItems
//                 ->map(function ($option) {
//                   return [
//                     'name' => $option->option_name,
//                     'required' => $option->required,
//                   ];
//                 })
//                 ->filter(fn($option) => !empty($option['name']))
//                 ->unique('name')
//                 ->values(),
//             ];
//           })
//           ->values();

//         return [
//           'id' => $spa->spa_id,
//           'title' => $spa->title,
//           'description' => $spa->description,
//           'remark' => $spa->remark,
//           'status' => $spa->status,
//           'questions' => $questions,
//         ];
//       })
//       ->values();

//     return view('partials.concent_section', [
//       'concent' => $concent,
//       'terms' => $terms,
//     ])->render();
//   }

//     public function getConsentData($category = null, $service = null, Request $request)
//   {
//     // Convert empty strings from route to null
//     $category = $category ?: null;
//     $service = $service ?: null;

//     // Start query
//     $query = DB::table('dn_medical_questions')
//       ->leftJoin('statuses', 'dn_medical_questions.statuses_id', '=', 'statuses.id')
//       ->leftJoin('dn_medical_question_entries', 'dn_medical_question_entries.concet_spas_id', '=', 'dn_medical_questions.id')
//       ->leftJoin('services', 'dn_medical_questions.services_id', '=', 'services.id')
//       ->leftJoin('categories', 'dn_medical_questions.categories_id', '=', 'categories.id')
//       ->leftJoin(
//         'dn_medical_question_options',
//         'dn_medical_question_options.concet_spa_questions_id',
//         '=',
//         'dn_medical_question_entries.id'
//       )
//       ->select(
//         'dn_medical_questions.id as spa_id',
//         'dn_medical_questions.title',
//         'dn_medical_questions.description',
//         'dn_medical_questions.remark',
//         'statuses.StatusName as status',
//         'dn_medical_question_entries.id as question_id',
//         'dn_medical_question_entries.question',
//         'dn_medical_question_entries.required',
//         'dn_medical_question_entries.type',
//         'dn_medical_question_options.id as option_id',
//         'dn_medical_question_options.name as option_name',
//         DB::raw("CASE WHEN dn_medical_question_options.required = 1 THEN 'required' ELSE 'optional' END as required")
//       )
//       ->where('statuses.id', 9);
//     // Apply exactly one filter based on priority
//     if ($service !== null && is_numeric($service) && $service > 0) {
//       $query->where('dn_medical_questions.services_id', $service);
//     } elseif ($category !== null && is_numeric($category) && $category > 0) {
//       $query->where('dn_medical_questions.categories_id', $category);
//       // Debug the SQL query
//       // dd($query->toSql(), $query->getBindings());
//     }  elseif ($request->med_quest_id !== 'null' && is_numeric($request->med_quest_id) && $request->med_quest_id > 0) {
//       $query->where('dn_medical_questions.id', '=', $request->med_quest_id);
//     }

//     // Execute the query
//     $concent_raw = $query->orderBy('dn_medical_questions.id', 'asc')
//       ->orderBy('dn_medical_question_entries.id', 'asc')
//       ->orderBy('dn_medical_question_options.id', 'asc')
//     ->get();

//     $terms = DB::table('terms_and_condtions')
//       ->where('terms_and_condtions.statuses_id', 9)
//       ->get();

//     $concent = $concent_raw
//       ->groupBy('spa_id')
//       ->map(function ($items) {
//         $spa = $items->first();
//         $questions = $items
//           ->groupBy('question_id')
//           ->map(function ($qItems) {
//             $q = $qItems->first();
//             return [
//               'question_id' => $q->question_id,
//               'question' => $q->question,
//               'required' => $q->required,
//               'type' => $q->type,
//               'options' => $qItems
//                 ->map(function ($option) {
//                   return [
//                     'id' => $option->option_id,
//                     'name' => $option->option_name,
//                     'required' => $option->required,
//                   ];
//                 })
//                 ->filter(fn($option) => !empty($option['name']))
//                 ->unique('name')
//                 ->values(),
//             ];
//           })
//           ->values();

//         return [
//           'id' => $spa->spa_id,
//           'title' => $spa->title,
//           'description' => $spa->description,
//           'remark' => $spa->remark,
//           'status' => $spa->status,
//           'questions' => $questions,
//         ];
//       })
//       ->values();
// dd($concent);
//     return view('partials.concent_section', [
//       'concent' => $concent,
//       'terms' => $terms,
//     ])->render();
//   }

public function getConsentData($category = null, $service = null, Request $request)
{
    $query = DN_medical_question::with([
        'status',
        'service',
        'category',
        'entries.options'
    ])->whereHas('status', fn($q) => $q->where('id', 9));

    // Apply filters with priority
    if (!empty($service) && is_numeric($service)) {
        $query->where('services_id', $service);
    } elseif (!empty($category) && is_numeric($category)) {
        $query->where('categories_id', $category);
    } elseif (!empty($request->med_quest_id) && is_numeric($request->med_quest_id)) {
        $query->where('id', $request->med_quest_id);
    }
    // $concent_raw = $query->orderBy('id')->with(['entries' => function ($q) {
    //             $q->orderBy('id')->with(['options' => fn($q2) => $q2->orderBy('id')]);
    //         }])->get();
    $concent_raw = $query
    ->where('statuses_id', 9)
    ->orderBy('id')
    ->with(['entries' => function ($q) {
        $q->where('statuses_id', 9)
        ->orderBy('id')
        ->with(['options' => function ($q2) {
            $q2->where('statuses_id', 9)
                ->orderBy('id');
        }]);
    }])
    ->get();
    // Terms
    $terms = DB::table('terms_and_condtions')->where([['terms_and_condtions.statuses_id', 9],['type','Clinic']])->get();
    // Transform the data into desired structure
    $concent = $concent_raw->map(function ($spa) {
        return [
            'id' => $spa->id,
            'title' => $spa->title,
            'description' => $spa->description,
            'remark' => $spa->remark,
            'status' => optional($spa->status)->StatusName,
            'questions' => $spa->entries->map(function ($q) {
                return [
                    'question_id' => $q->id,
                    'question' => $q->question,
                    'required' => $q->required,
                    'type' => $q->type,
                    'options' => $q->options
                        ->filter(fn($opt) => !empty($opt->name))
                        ->unique('name')
                        ->values()
                        ->map(fn($opt) => [
                            'id' => $opt->id,
                            'name' => $opt->name,
                            'required' => ($opt->required == 1 ? 'required' : ($opt->required == 2 ? 'none' : 'optional')),
                        ]),
                ];
            })->values(),
        ];
    });
// dd($concent);
    return view('partials.med_quest_form', [
        'concent' => $concent,
        'terms' => $terms,
    ])->render();

}
}