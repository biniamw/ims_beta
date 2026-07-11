<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
  Membership,
  Module,
  ClientModule,
  concet_spa,
  concet_spa_questions,
  concet_spa_questions_options,
  client_module,
  device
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

class clientController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('regions')->get();
    $devices = device::where("Status","Active")->where("devicetype",1)->get(["id", "DeviceName"]);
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

    $countries = DB::table('countries')
      ->join('statuses', 'countries.statuses_id', '=', 'statuses.id')
      ->select('countries.name', 'countries.id', 'statuses.StatusName as status')
      ->where('statuses.id', 9)
      ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin(
        'concet_spa_questions_options',
        'concet_spa_questions_options.concet_spa_questions_id',
        '=',
        'concet_spa_questions.id'
      )
      ->select(
        'concet_spas.id as spa_id',
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.service_type',
        'concet_spas.remark',
        'statuses.StatusName as status',
        'concet_spa_questions.id as question_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.required as option_required'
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
          'service_type' => $spa->service_type,
          'remark' => $spa->remark,
          'status' => $spa->status,
          'questions' => $questions,
        ];
      })
      ->values();

    $device = DB::table('concet_tablets')
      ->select('concet_tablets.id', 'concet_tablets.device_id', 'concet_tablets.name', 'concet_tablets.browser')
      ->get();

    return view('spa.clients', [
      'host' => $host,
      'countries' => $countries,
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
      'devices' => $devices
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

    $countries = DB::table('countries')
      ->join('statuses', 'countries.statuses_id', '=', 'statuses.id')
      ->select('countries.name', 'countries.id', 'statuses.StatusName as status')
      ->where('statuses.id', 9)
      ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin(
        'concet_spa_questions_options',
        'concet_spa_questions_options.concet_spa_questions_id',
        '=',
        'concet_spa_questions.id'
      )
      ->select(
        'concet_spas.id as spa_id',
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.remark',
        'statuses.StatusName as status',
        'concet_spa_questions.id as question_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.required as option_required'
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
      'countries' => $countries,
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

    $countries = DB::table('countries')
      ->join('statuses', 'countries.statuses_id', '=', 'statuses.id')
      ->select('countries.name', 'countries.id', 'statuses.StatusName as status')
      ->where('statuses.id', 9)
      ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin(
        'concet_spa_questions_options',
        'concet_spa_questions_options.concet_spa_questions_id',
        '=',
        'concet_spa_questions.id'
      )
      ->select(
        'concet_spas.id as spa_id',
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.service_type',
        'concet_spas.remark',
        'statuses.StatusName as status',
        'concet_spa_questions.id as question_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.required as option_required'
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
      'countries' => $countries,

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

    $exists = DB::table('concet_client_lists')
      ->where([
        ['memberships_id', '=', $id],
        ['users_id', '=', $userId],
        ['service_type', '=', $request->service_type],
        ['concet_tablets_id', '=', $request->tablet_id],
      ])
      ->exists();

    if (!$exists) {
      DB::table('concet_client_lists')->insert([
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
  //   $tab_info = DB::table('concet_tablets')
  //     ->where('device_id', $dev_id)
  //     ->first();

  //   if (!$tab_info) {
  //     return response()->json(['data' => []]);
  //   }

  //   $client_info = DB::table('concet_client_lists')
  //     ->join('memberships', 'concet_client_lists.memberships_id', '=', 'memberships.id')
  //     ->select(
  //       'memberships.id',
  //       DB::raw("CONCAT(memberships.first_name, ' ', COALESCE(memberships.middle_name, '')) as full_name"),
  //       'concet_client_lists.service_type'
  //     )
  //     ->where('concet_client_lists.concet_tablets_id', $tab_info->id)
  //     ->where('concet_client_lists.statuses_id', 9) // Only get pending clients
  //     ->get();

  //   return response()->json([
  //     'data' => $client_info,
  //   ]);
  // }

  public function checkConsent($dev_id)
  {
    $device_allow = 0;

    $tab_info = DB::table('concet_tablets')
      ->where('device_id', $dev_id)
      ->first();

    if ($device_allow == 1) {
      if (!$tab_info) {
        return response()->json(['device' => 0]);
      }
    }

    $client_info = DB::table('concet_client_lists')
      ->join('memberships', 'concet_client_lists.memberships_id', '=', 'memberships.id')
      ->select(
        'memberships.id',
        DB::raw("CONCAT(memberships.first_name, ' ', COALESCE(memberships.middle_name, '')) as full_name"),
        'concet_client_lists.service_type',
        'concet_client_lists.created_at'
      )
      ->when($device_allow == 1 && $tab_info, function ($query) use ($tab_info) {
        return $query->where('concet_client_lists.concet_tablets_id', $tab_info->id);
      })
      ->where('concet_client_lists.statuses_id', 9) // Only get pending clients
      ->orderBy('concet_client_lists.created_at', 'asc') // Show oldest first
      ->get();

    if (!$client_info) {
      return response()->json([
        'data' => [],
        'device' => 0,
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
    $existing = DB::table('concet_tablets')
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
    DB::table('concet_tablets')->insert([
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
    DB::table('consents')->insert([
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

    $countries = DB::table('countries')
      ->join('statuses', 'countries.statuses_id', '=', 'statuses.id')
      ->select('countries.name', 'countries.id', 'statuses.StatusName as status')
      ->where('statuses.id', 9)
      ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();
    // Group by Spa > Questions > Options
    $concent_raw = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin(
        'concet_spa_questions_options',
        'concet_spa_questions_options.concet_spa_questions_id',
        '=',
        'concet_spa_questions.id'
      )
      ->select(
        'concet_spas.id as spa_id',
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.remark',
        'statuses.StatusName as status',
        'concet_spa_questions.id as question_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.required as option_required'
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
    return view('spa.spa_settings', [
      'host' => $host,
      'countries' => $countries,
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
    $countries = DB::table('countries')
      ->join('statuses', 'countries.statuses_id', '=', 'statuses.id')
      ->select('countries.name', 'countries.id', 'statuses.StatusName as status')
      ->where('statuses.id', 9)
      ->get();

    return response()->json([
      'data' => $countries,
    ]);
  }
  public function store_questions(Request $request)
  {
    // Validate the request
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'description' => 'string',
      'questions' => 'required|array',
      'question_status' => 'required',
      'service_type' => 'required',
      'questions.*.question' => 'required|string',
      'questions.*.required' => 'required|in:yes,no',
      'questions.*.status' => 'required',
      'questions.*.type' => 'required|in:radio,checkbox,text',
      'questions.*.options' => 'sometimes|array',
      'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
      'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:optional,required',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Created';
    try {
      // Create the main SPA
      $spa = concet_spa::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'service_type' => $validated['service_type'],
        'users_id' => auth()->id(),
        'statuses_id' => $validated['question_status'], // Default active status
      ]);

      // Create questions
      foreach ($validated['questions'] as $questionData) {
        $question = concet_spa_questions::create([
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
            $question_option = concet_spa_questions_options::create([
              'name' => $optionData['name'],
              'required' => $optionData['required'] === 'required' ? 1 : 0,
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
      'options.*.required' => 'required_if:type,radio,checkbox|in:optional,required',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Edited';

    DB::beginTransaction();
    try {
      // Find and update the question
      $question = concet_spa_questions::findOrFail($id);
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
        $existingOptions = concet_spa_questions_options::where('concet_spa_questions_id', $question->id)
          ->where('statuses_id', 9) // Only consider active options
          ->get()
          ->keyBy('id');

        foreach ($validated['options'] as $optionData) {
          if (!empty($optionData['id'])) {
            // UPDATE existing option
            if ($existingOptions->has($optionData['id'])) {
              $option = $existingOptions->get($optionData['id']);
              $option->update([
                'name' => $optionData['name'],
                'required' => $optionData['required'] === 'required' ? 1 : 0,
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
            $newOption = concet_spa_questions_options::create([
              'name' => $optionData['name'],
              'required' => $optionData['required'] === 'required' ? 1 : 0,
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
        if ($optionsToDisable->isNotEmpty()) {
          concet_spa_questions_options::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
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
  public function concent_update(Request $request)
  {
    // Validate the request
    $validated = $request->validate([
      'id' => 'required|integer',
      'title' => 'required|string|max:255',
      'description' => 'required|string',
      'service_type' => 'required|string',
      'questions' => 'required|array',
      'questions.*.id' => 'nullable|integer',
      'status' => 'required',
      'questions.*.question' => 'required|string',
      'questions.*.required' => 'required|in:yes,no',
      'questions.*.status' => 'nullable|in:9,10',
      'questions.*.type' => 'required|in:radio,checkbox,text',
      'questions.*.options' => 'sometimes|array',
      'questions.*.options.*.id' => 'nullable|integer',
      'questions.*.options.*.status' => 'nullable|in:9,10',
      'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
      'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:optional,required',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Edited';

    DB::beginTransaction();
    try {
      // Update the main consent form
      $spa = concet_spa::findOrFail($validated['id']);
      $spa->update([
        'service_type' => $validated['service_type'],
        'title' => $validated['title'],
        'description' => $validated['description'],
        'statuses_id' => $validated['status'], // Default active status
        'updated_at' => now(),
      ]);

      DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $spa->id,
        'pagename' => 'spa_settings - question Inline Edit update ',
        'action' => "$action",
        'status' => "$action",
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => '',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
      ]);

      // Get ALL questions (both active and inactive) for this consent form
      $allExistingQuestions = concet_spa_questions::where('concet_spas_id', $validated['id'])
        ->get()
        ->keyBy('id');

      // Get only ACTIVE questions for comparison
      $activeExistingQuestions = $allExistingQuestions->where('statuses_id', 9);

      $currentQuestionIds = [];

      // Process each question from the request
      foreach ($validated['questions'] as $questionData) {
        $questionId = $questionData['id'] ?? null;

        if ($questionId && $allExistingQuestions->has($questionId)) {
          // Update existing question (regardless of current status)
          $question = $allExistingQuestions->get($questionId);
          $hasAnswer = DB::table('client_concent_answers')
            ->where('concet_spa_questions_id', $questionId)
            ->exists();

          if ($hasAnswer) {
            Log::info("Skipped updating question ID $questionId because it has existing answers.");
            continue; // <-- this is the key fix
          }

          $question->update([
            'question' => $questionData['question'],
            'required' => $questionData['required'] === 'yes' ? 1 : 0,
            'type' => $questionData['type'],
            'statuses_id' => $questionData['status'], // Ensure it's active
            'updated_at' => now(),
          ]);
          DB::table('actions')->insert([
            'user_id' => $userId,
            'pageid' => $question->id,
            'pagename' => 'spa_settings - question Master Edit update ',
            'action' => "$action",
            'status' => "$action",
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => '',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
          ]);
        } else {
          // Create new question
          $question = concet_spa_questions::create([
            'question' => $questionData['question'],
            'required' => $questionData['required'] === 'yes' ? 1 : 0,
            'type' => $questionData['type'],
            'concet_spas_id' => $validated['id'],
            'users_id' => auth()->id(),
            'statuses_id' => 9, // Active status
          ]);
          $questionId = $question->id;
          DB::table('actions')->insert([
            'user_id' => $userId,
            'pageid' => $question->id,
            'pagename' => 'spa_settings - question Master Edit Create ',
            'action' => 'Created',
            'status' => 'Created',
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => '',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
          ]);
        }

        $currentQuestionIds[] = $questionId;

        // Handle options if they exist
        if (isset($questionData['options']) && in_array($questionData['type'], ['radio', 'checkbox'])) {
          // Get ALL options for this question (both active and inactive)
          $allExistingOptions = concet_spa_questions_options::where('concet_spa_questions_id', $questionId)
            ->get()
            ->keyBy('id');

          // Get only ACTIVE options for comparison
          $activeExistingOptions = $allExistingOptions->where('statuses_id', 9);

          $currentOptionIds = [];

          foreach ($questionData['options'] as $optionData) {
            if (!empty($optionData['id']) && $allExistingOptions->has($optionData['id'])) {
              // Update existing option (regardless of current status)
              $option = $allExistingOptions->get($optionData['id']);
              $option->update([
                'name' => $optionData['name'],
                'required' => $optionData['required'] === 'required' ? 1 : 0,
                'statuses_id' => 9, // Ensure it's active
                'updated_at' => now(),
              ]);
              $currentOptionIds[] = $option->id;
              DB::table('actions')->insert([
                'user_id' => $userId,
                'pageid' => $option->id,
                'pagename' => 'spa_settings - question Master option  Edit update ',
                'action' => "$action",
                'status' => "$action",
                'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                'reason' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
              ]);
            } else {
              // Create new option
              $newOption = concet_spa_questions_options::create([
                'name' => $optionData['name'],
                'required' => $optionData['required'] === 'required' ? 1 : 0,
                'type' => $questionData['type'],
                'concet_spa_questions_id' => $questionId,
                'users_id' => auth()->id(),
                'statuses_id' => 9, // Active status
              ]);
              $currentOptionIds[] = $newOption->id;
              DB::table('actions')->insert([
                'user_id' => $userId,
                'pageid' => $newOption->id,
                'pagename' => 'spa_settings - question Master Edit Create ',
                'action' => 'Created',
                'status' => 'Created',
                'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                'reason' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
              ]);
            }
          }

          // Only disable options that were previously ACTIVE and not in current request
          $optionsToDisable = $activeExistingOptions->keys()->diff($currentOptionIds);
          if ($optionsToDisable->isNotEmpty()) {
            concet_spa_questions_options::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]); // Disabled status
          }
        }
      }

      // Only disable questions that were previously ACTIVE and not in current request
      $questionsToDisable = $activeExistingQuestions->keys()->diff($currentQuestionIds);
      if ($questionsToDisable->isNotEmpty()) {
        concet_spa_questions::whereIn('id', $questionsToDisable)->update(['statuses_id' => 10]); // Disabled status

        // Also disable their options
        concet_spa_questions_options::whereIn('concet_spa_questions_id', $questionsToDisable)->update([
          'statuses_id' => 10,
        ]); // Disabled status
      }

      DB::commit();
      return response()->json([
        'success' => true,
        'message' => 'Consent form updated successfully',
      ]);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(
        [
          'success' => false,
          'message' => 'Failed to update consent form',
          'error' => $e->getMessage(),
        ],
        500
      );
    }
  }

  public function concent_show()
  {
    $concent = DB::table('concet_spas')
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->join('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spas.id',
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.remark',
        'concet_spas.service_type',
        'users.name as username',
        'statuses.StatusName as status',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        DB::raw(
          '(SELECT COUNT(*) FROM concet_spa_questions WHERE concet_spa_questions.concet_spas_id = concet_spas.id) as num_question'
        )
      )
      ->orderBy('concet_spas.id', 'desc')
      ->get();

    return DataTables::of($concent)
      ->addIndexColumn()
      ->toJson();
  }
  public function concent_show_single($id)
  {
    $concent_partent = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->select(
        'concet_spas.id',
        'concet_spas.title',
        'concet_spas.description',
        'statuses.StatusName as status',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        'users.name as create_by'
      )
      ->where('concet_spas.id', $id)
      ->first();

    $concent_question = DB::table('concet_spa_questions')
      ->leftJoin('users', 'concet_spa_questions.users_id', '=', 'users.id')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->join('statuses', 'concet_spa_questions.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spas.title',
        'concet_spas.description',
        'concet_spa_questions.id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'users.name as username',
        'statuses.StatusName as status',
        DB::raw('(
          SELECT COUNT(*)
          FROM concet_spa_questions_options
          WHERE concet_spa_questions_options.concet_spa_questions_id = concet_spa_questions.id
        ) as num_options')
      )
      ->where('concet_spa_questions.concet_spas_id', $id)
      ->orderBy('concet_spa_questions.id', 'desc')
      ->get();

    return response()->json([
      'concet' => $concent_partent,
      'question' => $concent_question,
    ]);
  }

  public function concent_show_multipe($id)
  {
    // Get parent consent spa
    $concent_parent = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->select(
        'concet_spas.id',
        'concet_spas.title',
        'concet_spas.service_type',
        'concet_spas.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        'users.name as create_by'
      )
      ->where('concet_spas.id', $id)
      ->first(); // assuming only one

    // Get all questions under this consent spa
    $concent_questions = DB::table('concet_spa_questions')
      ->leftJoin('users', 'concet_spa_questions.users_id', '=', 'users.id')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->join('statuses', 'concet_spa_questions.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spas.title',
        'concet_spas.description',
        'concet_spa_questions.id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'users.name as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        DB::raw('(
                  SELECT COUNT(*)
                  FROM concet_spa_questions_options
                  WHERE concet_spa_questions_options.concet_spa_questions_id = concet_spa_questions.id
              ) as num_options')
      )
      ->where('concet_spa_questions.concet_spas_id', $id)
      ->orderBy('concet_spa_questions.id', 'desc')
      ->get();

    // Extract question IDs for options
    $questionIds = $concent_questions->pluck('id')->toArray();

    // Get options for all questions
    $options = DB::table('concet_spa_questions_options')
      ->leftJoin('statuses', 'concet_spa_questions_options.statuses_id', '=', 'statuses.id')
      ->whereIn('concet_spa_questions_options.concet_spa_questions_id', $questionIds)
      ->select(
        'concet_spa_questions_options.id as id',
        'concet_spa_questions_options.concet_spa_questions_id',
        'concet_spa_questions_options.name as name',
        'concet_spa_questions_options.required',
        'statuses.StatusName as status',
        'statuses.id as status_id'
      )
      ->get();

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
    $concerts = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_details', 'concet_spas.id', '=', 'concet_spa_details.concet_spas_id')
      ->select(
        'concet_spas.id',
        'concet_spas.name',
        'concet_spas.type',
        'concet_spas.catagory',
        'statuses.StatusName as status',
        DB::raw('COUNT(concet_spa_details.id) as details_count')
      )
      ->where('statuses.id', 9)
      ->groupBy('concet_spas.id', 'concet_spas.name', 'concet_spas.type', 'concet_spas.catagory', 'statuses.StatusName')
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
    $client_consent = DB::table('client_concents')
      ->join('statuses', 'client_concents.statuses_id', '=', 'statuses.id')
      ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
      ->select(
        'client_concents.id',
        'client_concents.mode',
        'client_concents.service_type as concent_type',
        DB::raw("CASE WHEN client_concents.agree = 1 THEN 'Agreed' ELSE 'Not Agreed' END as agree_status"),
        'client_concents.concent_id',
        'client_concents.created_at',
        'memberships.LoyalityStatus as service',

        'statuses.StatusName as status'
        // DB::raw('COUNT(concet_spa_details.id) as details_count')
      )
      ->where('client_concents.statuses_id', 9)
      ->where('client_concents.memberships_id', $id)
      ->orderBy('client_concents.id', 'desc')
      ->get();

    return DataTables::of($client_consent)
      ->addIndexColumn()
      ->toJson();
  }

  // public function client_concent_form_info($id, $mode, $type)
  // {
  //   $client_consent = DB::table('client_concents')
  //     ->join('statuses', 'client_concents.statuses_id', '=', 'statuses.id')
  //     ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
  //     ->leftJoin('client_concent_answers', 'client_concent_answers.client_concents_id', '=', 'client_concents.id')
  //     ->leftJoin(
  //       'concet_spa_questions',
  //       'client_concent_answers.concet_spa_questions_id',
  //       '=',
  //       'concet_spa_questions.id'
  //     )
  //     ->leftJoin(
  //       'concet_spa_questions_options',
  //       'client_concent_answers.concet_spa_questions_options_id',
  //       '=',
  //       'concet_spa_questions_options.id'
  //     )
  //     ->leftJoin('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //     ->select(
  //       'client_concents.id',
  //       'client_concents.concent_id',
  //       'client_concents.created_at',
  //       'concet_spa_questions.question',
  //       'concet_spa_questions_options.name as option_name',
  //       'concet_spas.title as spa_title',
  //       'concet_spas.description as spa_description',
  //       'memberships.LoyalityStatus as service',
  //       'statuses.StatusName as status'
  //     )
  //     ->where('client_concents.statuses_id', 9)
  //     ->where('client_concents.mode', $mode)
  //     ->where('client_concents.service_type', $type)
  //     ->where('client_concents.id', $id)
  //     ->get();

  //   return response()->json([
  //     'data' => $client_consent,
  //   ]);
  // }
  // public function client_concent_form_info($id, $mode, $type)
  // {
  //   $client_consent = DB::table('client_concents')
  //     ->join('statuses', 'client_concents.statuses_id', '=', 'statuses.id')
  //     ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
  //     ->leftJoin('client_concent_answers', 'client_concent_answers.client_concents_id', '=', 'client_concents.id')
  //     ->leftJoin(
  //       'concet_spa_questions',
  //       'client_concent_answers.concet_spa_questions_id',
  //       '=',
  //       'concet_spa_questions.id'
  //     )
  //     ->leftJoin(
  //       'concet_spa_questions_options',
  //       'client_concent_answers.concet_spa_questions_options_id',
  //       '=',
  //       'concet_spa_questions_options.id'
  //     )
  //     ->leftJoin('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //     ->select(
  //       'client_concents.id',
  //       'client_concents.concent_id',
  //       'client_concents.created_at',
  //       'concet_spa_questions.question',
  //       'concet_spa_questions.text_answer',
  //       'concet_spa_questions.id as question_id',
  //       'concet_spa_questions_options.name as option_name',
  //       'concet_spa_questions_options.id as option_id',
  //       'concet_spas.title as spa_title',
  //       'concet_spas.id as spa_id',
  //       'concet_spas.description as spa_description',
  //       'memberships.LoyalityStatus as service',
  //       'statuses.StatusName as status'
  //     )
  //     ->where('client_concents.statuses_id', 9)
  //     ->where('client_concents.mode', $mode)
  //     ->where('client_concents.service_type', $type)
  //     ->where('client_concents.id', $id)
  //     ->get();

  //   // Transform the data into a more structured format
  //   $structuredData = [];
  //   foreach ($client_consent as $item) {
  //     if (!isset($structuredData[$item->spa_id])) {
  //       $structuredData[$item->spa_id] = [
  //         'spa_title' => $item->spa_title,
  //         'spa_description' => $item->spa_description,
  //         'service' => $item->service,
  //         'questions' => [],
  //       ];
  //     }

  //     if (!isset($structuredData[$item->spa_id]['questions'][$item->question_id])) {
  //       $structuredData[$item->spa_id]['questions'][$item->question_id] = [
  //         'question' => $item->question,
  //         'options' => [],
  //       ];
  //     }

  //     if ($item->option_id) {
  //       $structuredData[$item->spa_id]['questions'][$item->question_id]['options'][] = [
  //         'name' => $item->option_name,
  //         'id' => $item->option_id,
  //         'selected' => true, // Since it's in the results, it was selected
  //       ];
  //     }
  //   }

  //   return response()->json([
  //     'data' => array_values($structuredData),
  //     'consent_info' => [
  //       'concent_id' => $client_consent->first()->concent_id,
  //       'created_at' => $client_consent->first()->created_at,
  //       'status' => $client_consent->first()->status,
  //     ],
  //   ]);
  // }
  public function client_concent_form_info($id, $mode, $type)
  {
    $client_consent = DB::table('client_concents')
      ->join('statuses', 'client_concents.statuses_id', '=', 'statuses.id')
      ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
      ->leftJoin('client_concent_answers', 'client_concent_answers.client_concents_id', '=', 'client_concents.id')
      ->leftJoin(
        'concet_spa_questions',
        'client_concent_answers.concet_spa_questions_id',
        '=',
        'concet_spa_questions.id'
      )
      ->leftJoin(
        'concet_spa_questions_options',
        'client_concent_answers.concet_spa_questions_options_id',
        '=',
        'concet_spa_questions_options.id'
      )
      ->leftJoin('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->select(
        'client_concents.id',
        'client_concents.concent_id',
        'client_concents.created_at',
        'concet_spa_questions.question',
        'concet_spa_questions.id as question_id',
        'client_concent_answers.text_answer',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.id as option_id',
        'concet_spas.title as spa_title',
        'concet_spas.id as spa_id',
        'concet_spas.description as spa_description',
        'memberships.LoyalityStatus as service',
        'statuses.StatusName as status'
      )
      ->where('client_concents.statuses_id', 9)
      ->where('client_concents.mode', $mode)
      ->where('client_concents.service_type', $type)
      ->where('client_concents.id', $id)
      ->get();

    // Transform the data into a more structured format
    $structuredData = [];
    foreach ($client_consent as $item) {
      if (!isset($structuredData[$item->spa_id])) {
        $structuredData[$item->spa_id] = [
          'spa_title' => $item->spa_title,
          'spa_description' => $item->spa_description,
          'service' => $item->service,
          'questions' => [],
        ];
      }

      if (!isset($structuredData[$item->spa_id]['questions'][$item->question_id])) {
        $structuredData[$item->spa_id]['questions'][$item->question_id] = [
          'question' => $item->question,
          'text_answer' => $item->text_answer, // This now comes from client_concent_answers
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

    return response()->json([
      'data' => array_values($structuredData),
      'consent_info' => [
        'concent_id' => $client_consent->first()->concent_id,
        'created_at' => $client_consent->first()->created_at,
        'status' => $client_consent->first()->status,
      ],
    ]);
  }

  public function get_concent_choise($id)
  {
    $concent = DB::table('concet_spa_details')
      ->leftJoin('users', 'concet_spa_details.users_id', '=', 'users.id')
      ->join('statuses', 'concet_spa_details.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spa_details.id',
        'concet_spa_details.name',
        'concet_spa_details.remark',
        'users.name as username',
        'statuses.StatusName as status'
      )
      ->where('concet_spa_details.concet_spas_id', $id)
      ->orderBy('concet_spa_details.id', 'desc')
      ->get();

    return response()->json([
      'data' => $concent,
    ]);
  }

  public function consent_store(Request $request)
  {
    DB::beginTransaction();
    try {
      $user = auth()->user();
      $userId = $user ? $user->id : null;

      // Validate required fields
      if (empty($request->client_id_concent)) {
        return response()->json(
          [
            'success' => false,
            'message' => 'Client ID is required',
          ],
          400
        );
      }

      $cocnete_que = DB::table('concet_client_lists')
        ->join('concet_tablets', 'concet_client_lists.concet_tablets_id', '=', 'concet_tablets.id')
        ->where([
          ['memberships_id', '=', $request->client_id_concent],
          ['service_type', '=', $request->clientservice],
          // ['concet_tablets.device_id', '=', $request->device_info],
        ])
        ->select('concet_client_lists.id') // Only get the ID needed for update
        ->first();

      if ($cocnete_que) {
        DB::table('concet_client_lists')
          ->where('id', $cocnete_que->id)
          ->update([
            'statuses_id' => 10,
            'updated_at' => now(),
          ]);
      } else {
        return response()->json(['error' => 0], 404);
      }

      $concentId = now()->format('Y-m');
      if ($request->filled('signature_data')) {
        $signatureData = $request->input('signature_data');

        // Optional: Save as file
        $folderPath = public_path('concet_signature/uploads/spa/');
        if (!file_exists($folderPath)) {
          mkdir($folderPath, 0755, true);
        }

        $image_parts = explode(';base64,', $signatureData);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'signature_' . uniqid() . '.png';
        $filePath = $folderPath . $fileName;

        file_put_contents($filePath, $image_base64);
      }
      // Create main consent record
      $clientConcentId = DB::table('client_concents')->insertGetId([
        'concent_id' => $concentId,
        'mode' => $request->clientservice,
        'agree' => $request->spaConsentCheck === 'on' ? 1 : 0,
        'service_type' => $request->client_mode,
        'memberships_id' => $request->client_id_concent,
        'signature' => 'uploads/signatures/' . $fileName,
        'statuses_id' => 9,
        'users_id' => $userId,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      // Process all responses
      foreach ($request->all() as $key => $value) {
        // Skip non-question fields
        if ($key === '_token' || $key === 'client_id_concent') {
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

        // Handle checkbox arrays (multiple selections)
        if (is_array($value)) {
          foreach ($value as $optionValue) {
            $this->saveAnswer($clientConcentId, $questionId, $optionValue, $userId, $request, $key);
          }
        }
        // Handle single values (radio buttons/text)
        else {
          $this->saveAnswer($clientConcentId, $questionId, $value, $userId, $request, $key);
        }
      }

      DB::commit();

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
    $option = DB::table('concet_spa_questions_options')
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
    elseif ($request->has($descKey)) {
      $description = $request->input($descKey);
    }

    // Insert the answer
    DB::table('client_concent_answers')->insert([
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

    return DB::table('concet_spa_questions')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->where('concet_spas.title', $spaTitle)
      ->orderBy('concet_spa_questions.id')
      ->skip($questionIndex)
      ->take(1)
      ->value('concet_spa_questions.id');
  }

  public function changeStatus(Request $request, $id)
  {
    $newStatusId = $request->status === 'active' ? 1 : 2; // Match with your statuses table IDs
    DB::table('concet_spas')
      ->where('id', $id)
      ->update(['statuses_id' => $newStatusId]);

    return response()->json(['message' => 'Status updated successfully.']);
  }

  public function concent_question_option_edit_data($id)
  {
    $concent_question = DB::table('concet_spa_questions')
      ->leftJoin('users', 'concet_spa_questions.users_id', '=', 'users.id')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->join('statuses', 'concet_spa_questions.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spas.title',
        'concet_spas.description',
        'concet_spa_questions.id',
        'concet_spa_questions.concet_spas_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'users.name as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        DB::raw('(
                SELECT COUNT(*)
                FROM concet_spa_questions_options
                WHERE concet_spa_questions_options.concet_spa_questions_id = concet_spa_questions.id
            ) as num_options')
      )
      ->where('concet_spa_questions.id', $id)
      ->first();

    if (!$concent_question) {
      return response()->json(['message' => 'Question not found'], 404);
    }

    $concent_parent = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->select(
        'concet_spas.id',
        'concet_spas.service_type',
        'concet_spas.title',
        'concet_spas.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        'users.name as create_by'
      )
      ->where('concet_spas.id', $concent_question->concet_spas_id)
      ->first();

    // Fetch the options for the question with proper ID field name
    $options = DB::table('concet_spa_questions_options')
      ->where('concet_spa_questions_options.concet_spa_questions_id', $id)
      ->where('concet_spa_questions_options.statuses_id', 9) // Only active options
      ->select(
        'concet_spa_questions_options.id as id', // Changed from 'option_id' to 'id'
        'concet_spa_questions_options.concet_spa_questions_id',
        'concet_spa_questions_options.name as name',
        'concet_spa_questions_options.required'
      )
      ->get()
      ->map(function ($option) {
        return [
          'id' => $option->id,
          'name' => $option->name,
          'required' => $option->required ? 'required' : 'optional',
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
      'questions.*.options.*.required' => 'required_if:questions.*.type,checkbox,radio|in:optional,required',
    ]);

    if ($id == 0) {
      // Create new parent consent
      $consent = concet_spa::create([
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
      concet_spa::findOrFail($id)->update([
        'title' => $data['title'],
        'description' => $data['description'],
        'updated_at' => now(),
      ]);
    }

    // Process each question
    foreach ($data['questions'] as $question) {
      if ($question['id'] === 0 || $question['id'] === null) {
        // Create new question
        $newQuestion = concet_spa_questions::create([
          'concet_spas_id' => $id,
          'question' => $question['question'],
          'type' => $question['type'],
          'required' => $question['required'] === 'yes' ? 1 : 0,
          'statuses_id' => $question['statuses_id'],
        ]);
        $questionId = $newQuestion->id;
      } else {
        // Update existing question
        $questionModel = concet_spa_questions::findOrFail($question['id']);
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
              concet_spa_questions_options::where('id', $option['id'])->update([
                'name' => $option['name'],
                'required' => $option['required'] === 'required' ? 1 : 0, // Map to boolean
              ]);
              $existingOptionIds[] = $option['id'];
            } else {
              // Create new option
              $newOption = concet_spa_questions_options::create([
                'concet_spa_questions_id' => $questionId,
                'name' => $option['name'],
                'required' => $option['required'] === 'required' ? 1 : 0,
              ]);
              $existingOptionIds[] = $newOption->id;
            }
          }
        }
      }

      // Delete removed options
      concet_spa_questions_options::where('concet_spa_questions_id', $questionId)
        ->whereNotIn('id', $existingOptionIds)
        ->delete();
    }

    return response()->json(['message' => 'updated', 'id' => $id]); // Return the consent ID
  }
}
