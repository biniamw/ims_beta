<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\{Country,Regitem,City,actions,Subcity,employe,Category,customer};
use App\Models\Clinic\{DN_Patient,DN_Relative};
use Illuminate\Http\Request;
use App\Http\Requests\PatientSaveRequest;
use Carbon\Carbon;
use App\Traits\BroadcastsUpdates;
use Illuminate\Support\Facades\Cache;

class DNPatientController extends Controller
{
    use BroadcastsUpdates;
    const CACHE_KEY = 'all_patients_list';
    const CACHE_TTL = 3600; // 1 hour
    public function patients(Request $request){
        $countries = Country::all();
        // $cities = City::all();
        $cities = City::where('state_id', 1000)->get();
        $subcities = Subcity::all();
        $customers = customer::all();
        $patients = DN_Patient::whereIn('status', [
            config('dn_constants.active_patient_status'),
            config('dn_constants.hold_patient_status')
        ])->get();
        $employees = employe::where('Status', '=', config('dn_constants.active_employee_status'))->get();
        $result = [];
        if (count($patients) > 0) {
            foreach ($patients as $ptItem) {
                array_push($result, [
                    'type' => config('dn_constants.patient_relative_type'),
                    'id' => $ptItem->id,
                    'name' => $ptItem->first_name . ' ' . $ptItem->middle_name . ' ' . $ptItem->last_name,
                    'mobile' => $ptItem->phone_no1 . ', ' . $ptItem->phone_no2,
                ]);
            }
        }
        if (count($employees) > 0) {
            foreach ($employees as $empItem) {
                array_push($result, [
                    'type' => config('dn_constants.employee_relative_type'),
                    'id' => $empItem->id,
                    'name' => $empItem->Name,
                    'mobile' => $empItem->Mobile,
                ]);
            }
        }
        $result = collect($result);
        $categories = Category::with('services')->where('Name', 'LIKE', 'DN%')->where('Name', 'LIKE', 'dn%')->get();
        $todayDate = Carbon::today()->toDateString();
        $activepatients = DN_Patient::where('status', config('dn_constants.active_patient_status'))->count();
        $inactivepatients = DN_Patient::where('status', config('dn_constants.inactive_patient_status'))->count();
        $activecards= DN_Patient::where('card_status', config('dn_constants.active_card_status'))->count();
        $expiredcards = DN_Patient::where('card_status', config('dn_constants.expired_card_status'))->count();
        $draftcards =   DN_Patient::where('card_status', config('dn_constants.draft_card_status'))->count();
        $voidcards = DN_Patient::where('card_status', config('dn_constants.void_card_status'))->count();
        $nocards= DN_Patient::where('card_status', config('dn_constants.no_card_status'))->count();
        //return response()->json(['categories' => $categories]);
        // Only id/Name/Code are ever read from this in patient-list.blade.php
        // (svcItems, ~line 3394) — Regitem::with('category')->get() was
        // hydrating every column (including BarcodeImage, a longblob) for
        // the full regitems table plus its unused category relation on
        // every single page load, which is what was exhausting PHP's
        // memory limit here.
        $services = Regitem::select('id', 'Name', 'Code')->get();
        return view('dn_patient.patient-list', compact('patients','customers','countries','cities','subcities','result','categories','todayDate','services','activepatients','inactivepatients','activecards','expiredcards','draftcards','voidcards','nocards'));
    }
    public function getSubcities(Request $request, $id)
    {
        $subcities = Subcity::where('city_id', '=', $id)->get();
        return response()->json(['data' => $subcities]);
    }

public function listPatients(Request $request)
{
    \DB::enableQueryLog();

    // TEMPORARY: Clear the cached error payload once
    Cache::forget(self::CACHE_KEY);

    if (Cache::has(self::CACHE_KEY)) {
        \Log::info('Cache Status: HIT');
        return response()->json(Cache::get(self::CACHE_KEY));
    }

    \Log::info('Cache Status: MISS');

    $patients = DN_Patient::orderBy('created_at', 'DESC');

    // Removed ->addIndexColumn() completely
    $response = datatables()->of($patients)
        ->make(true)
        ->getData(true);

    // Only cache valid data responses, not error messages
    if (!isset($response['error'])) {
        Cache::put(self::CACHE_KEY, $response, self::CACHE_TTL);
    }

    \Log::info('SQL Executed:', \DB::getQueryLog());

    return response()->json($response);
}
    public function savePatient(PatientSaveRequest $request)
    {
        try {
            $pairs = [
                'is_employee' => $request->is_employee,
                'title' => $request->title,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'age' => $request->age,
                'birth_date' => $request->birth_date,
                'status' => $request->status,
                'blood_type' => $request->blood_type,
                'reg_date' => $request->reg_date,
                'nationality' => $request->nationality,
                'phone_no1' => $request->primary_phone_number,
                'phone_no2' => $request->secondary_phone_number,
                'email' => $request->email,
                'country' => $request->country,
                'region' => $request->region,
                'zone' => $request->zone,
                'kebelle' => $request->kebelle,
                'house_no' => $request->house_number,
                'street_address' => $request->street_address,
                'emergency_full_name' => $request->emergency_full_name,
                'emergency_phone_no' => $request->emergency_phone_no,
                'emergency_street_address' => $request->emergency_street_address,
                'occupation' => $request->occupation,
                'marital_status' => $request->marital_status,
                'religion' => $request->religion,
                'language' => $request->language,
                'drn_no' => $request->drn_no,
            ];

            if ($request->other_languages && count($request->other_languages) > 0) {
                $langsJson = json_encode($request->other_languages);
                $pairs['other_languages'] = $langsJson;
            }

            // // Generate patient id if create mode
            // // get count of patients today
            // if (empty($request->ptID)) {
            //     $today = $request->reg_date;
            //     $next = 1;
            //     $count = DN_Patient::where('reg_date', '=', $today)->count();
            //     if ($count > 0) {
            //         $next = $count + 1;
            //     }
            //     $patientID = config('dn_constants.patient_id_prefix') . str_replace('-', '', $request->reg_date) . '/' . $next;
            //     $pairs['patient_id'] = $patientID;
            // }

            // Generate patient id if create mode
            // get count of patients
            if (empty($request->ptID)) {
                $next = 1;
                $count = DN_Patient::all()->count();
                if ($count > 0) {
                    $next = $count + 1;
                }
                $nextNum = DN_Patient::formatID($next);
                $patientID = config('dn_constants.patient_id_prefix')
                            . $nextNum
                            . '/'
                            . config('dn_constants.curr_fiscal_year_code');
                $pairs['patient_id'] = $patientID;
            }

            if (empty($request->photo_temp)) {
                $pairs['photo'] = null;
            }

            if ($request->file('photo')) {
                // Define the upload path in the `public` folder
                $photoDestinationPath = public_path(config('dn_paths.patient_photo_path')); // 'public/'
                $photo = $request->file('photo');
                // Ensure the folder exist
                if (!file_exists($photoDestinationPath)) {
                    mkdir($photoDestinationPath, 0755, true);
                }
                // Generate a unique file name
                $photo_filename = time() . '_' . $photo->getClientOriginalName();
                // Move the file to the public folder
                $photo->move($photoDestinationPath, $photo_filename);
                $photo_path = config('dn_paths.patient_photo_path') . '/' . $photo_filename;
                // save uploaded file path
                $pairs['photo'] = $photo_path;
            }
            if (empty($request->id_scan_temp)) {
                $pairs['id_scan'] = null;
            }
            if ($request->file('id_scan')) {
                $idDestinationPath = public_path(config('dn_paths.patient_id_path')); // 'public/'
                $id_scan = $request->file('id_scan');
                if (!file_exists($idDestinationPath)) {
                    mkdir($idDestinationPath, 0755, true);
                }
                $id_scan_filename = time() . '_' . $id_scan->getClientOriginalName();
                $id_scan->move($idDestinationPath, $id_scan_filename);
                $id_scan_path = config('dn_paths.patient_id_path') . '/' . $id_scan_filename;
                // save uploaded file path
                $pairs['id_scan'] = $id_scan_path;
            }
            $newPatient = DN_Patient::updateOrCreate(['id' => $request->ptID], $pairs);
            if ($request->ptID) {
                // update action log
                $findid = $newPatient->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $newPatient->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "patient", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }
            // response content
            $action = $request->ptID ? 'update' : 'create';
            $this->broadcastUpdate($newPatient, $action, 'patient' );
            $result['success'] = true;
            $result['data'] = $newPatient;
            $result['status'] = "Patient information saved successfully";
            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    public function getPatient(Request $request, $id)
    {
        $patient = DN_Patient::find($id);

        if (!$patient) {
        return response()->json([
            'success' => false,
            'message' => 'Patient not found'
        ], 404);
    }

        // $patient->other_languages = json_decode($patient->other_languages, true);
        // $relatives = $patient->relatives();
        // $sponsors = $patient->sponsors();

         // Safely decode other_languages (handle null and invalid JSON)
    $patient->other_languages = $patient->other_languages
        ? json_decode($patient->other_languages, true) ?? []
        : [];

    $relatives = $patient->relatives();
    $sponsors = $patient->sponsors();

        $rels = [];
        if ($relatives->count() > 0) {
            foreach ($relatives as $rel) {
                $pers = DN_Relative::person($rel->relative_id, $rel->type);
                if (count($pers) > 0) {
                    $rel['person'] = $pers;
                }
                array_push($rels, $rel);
            }
        }

        $spons = [];
        if ($sponsors->count() > 0) {
            foreach ($sponsors as $spon) {
                // dd($spon);
                $pers = $spon->sponsored_customer;
                if ($pers) {
                    $spon['sponsored_customer'] = $pers;
                    $comp = $pers->sponsor_company;
                    if ($comp) {
                        $spon['sponsored_customer']['sponsor_company'] = $comp;
                    }
                }
                array_push($spons, $spon);
            }
        }

        return response()->json([
            'success' => 200,
            'patient' => $patient,
            'cards' => $patient->getcards(),
            'active_card' => $patient->active_card(),
            'first_card' => $patient->first_card(),
            'relatives' => $rels,
            'sponsors' => $spons,
            'files' => $patient->files(),
            'actions' => $patient->actions(),
        ]);
    }

public function getPatientCardsDataTable(Request $request)
{
    $patientId = $request->input('patient_id');

    // Check if patient exists
    $patient = DN_Patient::find($patientId);
    if (!$patient) {
        return $this->emptyDataTablesResponse($request);
    }

    // Get patient's cards - ensure we always have a collection
    $records = $patient->getcards() ?? collect([]);

    // Return DataTables response (automatically handles empty collections)
    return datatables()->of($records)
        ->addIndexColumn()
        ->toJson();
}

protected function emptyDataTablesResponse(Request $request)
{
    return response()->json([
        'data' => [],
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'draw' => (int) $request->input('draw', 1)
    ]);
}

}
