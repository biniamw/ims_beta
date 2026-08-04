<?php

namespace App\Http\Controllers\spa;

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
  client_concent,
  client_concent_answer,
  device
};
use App\Events\ConsentRequested;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Broadcast;
use Carbon\Carbon;
use Illuminate\Support\Str;

class clientController extends Controller
{
  /**
   * Display a listing of the resource.
   */
    private function getSpaTherapistRoleLogsByRecordIds(array $recordIds): array
  {
    if (empty($recordIds)) {
      return [];
    }

    $actions = DB::table('actions')
      ->where('actions.pagename', 'spa_therapist_role')
      ->whereIn('actions.pageid', $recordIds)
      ->orderBy('actions.id')
      ->get([
        'actions.pageid',
        'actions.user_id',
        'actions.action',
        'actions.status',
        'actions.reason',
        'actions.time',
      ]);

    $logsByRecord = [];
    foreach ($actions as $action) {
      $logsByRecord[$action->pageid][] = [
        'action' => $action->action,
        'status' => $action->status,
        'reason' => $action->reason,
        'time' => $action->time,
        'user' => $action->user_id ? 'User #' . $action->user_id : 'System',
      ];
    }

    return $logsByRecord;
  }

  private function logSpaTherapistRoleAction($recordId, string $action, string $status, string $reason): void
  {
    DB::table('actions')->insert([
      'user_id' => auth()->id(),
      'pageid' => $recordId,
      'pagename' => 'spa_therapist_role',
      'action' => $action,
      'status' => $status,
      'reason' => $reason,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now(),
    ]);
  }

  private function getSpaTherapistRoles(bool $activeOnly = false)
  {
    if (!Schema::hasTable('spa_therapist_roles')) {
      return collect([
        ['id' => 1, 'name' => 'Main', 'sort_order' => 1, 'status' => 'Active', 'logs' => []],
        ['id' => 2, 'name' => 'Assistant', 'sort_order' => 2, 'status' => 'Active', 'logs' => []],
      ]);
    }

    $query = DB::table('spa_therapist_roles')
      ->select('id', 'name', 'sort_order', 'status')
      ->orderBy('sort_order')
      ->orderBy('id');

    if ($activeOnly) {
      $query->where('status', 'Active');
    }

    $roles = $query->get();
    $logsByRecord = $this->getSpaTherapistRoleLogsByRecordIds($roles->pluck('id')->all());

    return $roles->map(function ($role) use ($logsByRecord) {
      $role->logs = $logsByRecord[$role->id] ?? [];
      return $role;
    });
  }

  private function getFloorLogsByRecordIds(array $recordIds): array
  {
    if (empty($recordIds) || !Schema::hasTable('actions')) {
      return [];
    }

    $actions = DB::table('actions')
      ->where('actions.pagename', 'floor')
      ->whereIn('actions.pageid', $recordIds)
      ->orderBy('actions.id')
      ->get([
        'actions.pageid',
        'actions.user_id',
        'actions.action',
        'actions.status',
        'actions.reason',
        'actions.time',
      ]);

    $logsByRecord = [];
    foreach ($actions as $action) {
      $logsByRecord[$action->pageid][] = [
        'action' => $action->action,
        'status' => $action->status,
        'reason' => $action->reason,
        'time' => $action->time,
        'user' => $action->user_id ? 'User #' . $action->user_id : 'System',
      ];
    }

    return $logsByRecord;
  }

  private function logFloorAction($recordId, string $action, string $status, string $reason): void
  {
    if (!Schema::hasTable('actions')) {
      return;
    }

    DB::table('actions')->insert([
      'user_id' => auth()->id(),
      'pageid' => $recordId,
      'pagename' => 'floor',
      'action' => $action,
      'status' => $status,
      'reason' => $reason,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now(),
    ]);
  }

  private function getFloors(bool $activeOnly = false)
  {
    if (!Schema::hasTable('floors')) {
      return collect([
        ['id' => 1, 'name' => 'Ground Floor', 'sort_order' => 1, 'status' => 'Active', 'logs' => []],
        ['id' => 2, 'name' => '1st Floor', 'sort_order' => 2, 'status' => 'Active', 'logs' => []],
        ['id' => 3, 'name' => '2nd Floor', 'sort_order' => 3, 'status' => 'Active', 'logs' => []],
      ]);
    }

    $query = DB::table('floors')
      ->select('id', 'name', 'sort_order', 'status')
      ->orderBy('sort_order')
      ->orderBy('id');

    if ($activeOnly) {
      $query->where('status', 'Active');
    }

    $floors = $query->get();
    $logsByRecord = $this->getFloorLogsByRecordIds($floors->pluck('id')->all());

    return $floors->map(function ($floor) use ($logsByRecord) {
      $floor->logs = $logsByRecord[$floor->id] ?? [];
      return $floor;
    });
  }

  private function getSpaRoomLogsByRecordIds(array $recordIds): array
  {
    if (empty($recordIds) || !Schema::hasTable('actions')) {
      return [];
    }

    $actions = DB::table('actions')
      ->where('actions.pagename', 'spa_room')
      ->whereIn('actions.pageid', $recordIds)
      ->orderBy('actions.id')
      ->get([
        'actions.pageid',
        'actions.user_id',
        'actions.action',
        'actions.status',
        'actions.reason',
        'actions.time',
      ]);

    $logsByRecord = [];
    foreach ($actions as $action) {
      $logsByRecord[$action->pageid][] = [
        'action' => $action->action,
        'status' => $action->status,
        'reason' => $action->reason,
        'time' => $action->time,
        'user' => $action->user_id ? 'User #' . $action->user_id : 'System',
      ];
    }

    return $logsByRecord;
  }

  private function logSpaRoomAction($recordId, string $action, string $status, string $reason): void
  {
    if (!Schema::hasTable('actions')) {
      return;
    }

    DB::table('actions')->insert([
      'user_id' => auth()->id(),
      'pageid' => $recordId,
      'pagename' => 'spa_room',
      'action' => $action,
      'status' => $status,
      'reason' => $reason,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now(),
    ]);
  }

  private function logBookingTimeSettingAction($recordId, string $action, string $status, string $reason): void
  {
    DB::table('actions')->insert([
      'user_id' => auth()->id(),
      'pageid' => $recordId,
      'pagename' => 'booking_time_setting',
      'action' => $action,
      'status' => $status,
      'reason' => $reason,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now(),
    ]);
  }

  private function getBookingTimeSetting()
  {
    if (!Schema::hasTable('booking_time_settings')) {
      return (object) [
        'id' => null,
        'start_time' => '08:00:00',
        'end_time' => '20:00:00',
        'segment_minutes' => 30,
        'service_gap_minutes' => 30,
        'require_punch_in_therapist' => true,
        'use_ethiopian_calendar' => true,
        'auto_cancel_daily_minutes' => null,
        'auto_cancel_past_days_enabled' => false,
        'full_time_enabled' => true,
        'time_format' => '12h',
        'show_ethiopian_time' => false,
        'show_time_period_label' => true,
        'category_drag_enabled' => true,
        'prevent_past_times_enabled' => true,
        'confirmation_method_required' => true,
        'status' => 'Active',
      ];
    }

    $setting = DB::table('booking_time_settings')
      ->orderByDesc('id')
      ->first();

    if ($setting && !property_exists($setting, 'use_ethiopian_calendar')) {
      $setting->use_ethiopian_calendar = true;
    } elseif ($setting) {
      $setting->use_ethiopian_calendar = filter_var($setting->use_ethiopian_calendar, FILTER_VALIDATE_BOOLEAN);
    }

    if ($setting) {
      if (!property_exists($setting, 'auto_cancel_daily_minutes')) {
        $setting->auto_cancel_daily_minutes = null;
      } else {
        $setting->auto_cancel_daily_minutes = $setting->auto_cancel_daily_minutes !== null
          ? (int) $setting->auto_cancel_daily_minutes
          : null;
      }

      if (!property_exists($setting, 'auto_cancel_past_days_enabled')) {
        $setting->auto_cancel_past_days_enabled = false;
      } else {
        $setting->auto_cancel_past_days_enabled = filter_var($setting->auto_cancel_past_days_enabled, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'full_time_enabled')) {
        $setting->full_time_enabled = true;
      } else {
        $setting->full_time_enabled = filter_var($setting->full_time_enabled, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'time_format')) {
        $setting->time_format = '12h';
      } else {
        $setting->time_format = in_array($setting->time_format, ['24h', 'ethiopian'], true)
          ? $setting->time_format
          : '12h';
      }

      if (!property_exists($setting, 'show_ethiopian_time')) {
        $setting->show_ethiopian_time = false;
      } else {
        $setting->show_ethiopian_time = filter_var($setting->show_ethiopian_time, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'show_time_period_label')) {
        $setting->show_time_period_label = true;
      } else {
        $setting->show_time_period_label = filter_var($setting->show_time_period_label, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'category_drag_enabled')) {
        $setting->category_drag_enabled = true;
      } else {
        $setting->category_drag_enabled = filter_var($setting->category_drag_enabled, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'prevent_past_times_enabled')) {
        $setting->prevent_past_times_enabled = true;
      } else {
        $setting->prevent_past_times_enabled = filter_var($setting->prevent_past_times_enabled, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'confirmation_method_required')) {
        $setting->confirmation_method_required = true;
      } else {
        $setting->confirmation_method_required = filter_var($setting->confirmation_method_required, FILTER_VALIDATE_BOOLEAN);
      }

      if (!property_exists($setting, 'service_gap_minutes') || $setting->service_gap_minutes === null) {
        $setting->service_gap_minutes = 30;
      } else {
        $setting->service_gap_minutes = (int) $setting->service_gap_minutes;
      }

      if (!property_exists($setting, 'require_punch_in_therapist')) {
        $setting->require_punch_in_therapist = true;
      } else {
        $setting->require_punch_in_therapist = filter_var($setting->require_punch_in_therapist, FILTER_VALIDATE_BOOLEAN);
      }
    }

    return $setting ?:
      (object) [
        'id' => null,
        'start_time' => '08:00:00',
        'end_time' => '20:00:00',
        'segment_minutes' => 30,
        'service_gap_minutes' => 30,
        'require_punch_in_therapist' => true,
        'use_ethiopian_calendar' => true,
        'auto_cancel_daily_minutes' => null,
        'auto_cancel_past_days_enabled' => false,
        'full_time_enabled' => true,
        'time_format' => '12h',
        'show_ethiopian_time' => false,
        'show_time_period_label' => true,
        'category_drag_enabled' => true,
        'prevent_past_times_enabled' => true,
        'confirmation_method_required' => true,
        'status' => 'Active',
      ];
  }

  private function getTicketSetting()
  {
    if (!Schema::hasTable('ticket_settings')) {
      return (object) [
        'id' => null,
        'spa_prefix' => 'SP',
        'salon_prefix' => 'SL',
        'digit_length' => 4,
      ];
    }

    $setting = DB::table('ticket_settings')->orderByDesc('id')->first() ?? (object) [
      'id' => null,
      'spa_prefix' => 'SP',
      'salon_prefix' => 'SL',
      'digit_length' => 4,
    ];

    if (!property_exists($setting, 'digit_length') || $setting->digit_length === null) {
      $setting->digit_length = 4;
    } else {
      $setting->digit_length = (int) $setting->digit_length;
    }

    return $setting;
  }

  public function index()
  {
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('cities')->get();
    $devices = device::where("Status","Active")->get(["id", "DeviceName"]);

    $countries = DB::table('country')
      ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
      ->select('country.name', 'country.id', 'statuses.StatusName as status')
      // ->where('statuses.id', 9)
      ->get();

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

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
        DB::raw("CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as required")
      )
      ->where('statuses.id', 9)
      ->orderBy('concet_spas.id', 'asc')
      ->get();

    $terms = DB::table('terms_and_condtions')
      ->where('terms_and_condtions.statuses_id', 9)
      ->get();
    $caseStatement = 'CASE concet_spas.language ';
    $languages = config('spa.languages_spa');

    foreach ($languages as $key => $value) {
      $caseStatement .= "WHEN $key THEN '$value' ";
    }
    $caseStatement .= "ELSE 'Unknown' END";

    // Get services with language
    $services = DB::table('concet_spas')
      ->join('services', 'concet_spas.services_id', '=', 'services.id')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->select(
        'services.ServiceName',
        'services.id',
        'categories.Name as CategoryName',
        DB::raw($caseStatement . ' as language')
      )
      ->get();

    // Get categories with language (direct link)
    $categories = DB::table('concet_spas')
      ->join('categories', 'concet_spas.categories_id', '=', 'categories.id')
      ->select('categories.Name', 'categories.id', DB::raw($caseStatement . ' as language'))
      ->get();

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
                    'required' => $option->required,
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
          'remark' => $spa->remark,
          'status' => $spa->status,
          'questions' => $questions,
        ];
      })
      ->values();

    $device = DB::table('concet_tablets')
      ->select('concet_tablets.id', 'concet_tablets.device_id', 'concet_tablets.name', 'concet_tablets.browser')
      ->get();

    $terms = DB::table('terms_and_condtions')
      ->where('terms_and_condtions.statuses_id', 9)
      ->get();
    $modules = DB::table('modules')->get();

    // Client counts by status
    $client_active = DB::table('memberships')
      ->where('Status', 'Active')
      ->count();
    $client_inactive = DB::table('memberships')
      ->where('Status', 'Inactive')
      ->count();
    $clients_pending = DB::table('memberships')
      ->where('Status', 'Pending')
      ->count();
    $clients_draft = DB::table('memberships')
      ->where('Status', 'Draft')
      ->count();
    $clients_void = DB::table('memberships')
      ->where('Status', 'Void')
      ->count();
    $clients_total = $client_active + $client_inactive + $clients_pending + $clients_draft + $clients_void;

    // Active/inactive clients with their modules
    $active_client_modules = DB::table('memberships')
      ->join('clients_modules', 'memberships.id', '=', 'clients_modules.memberships_id')
      ->join('modules', 'clients_modules.modules_id', '=', 'modules.id')
      ->where('memberships.Status', 'Active')
      ->select('memberships.id', 'memberships.Name', 'modules.name as module_name', 'clients_modules.start_date')
      ->get();

    $inactive_client_modules = DB::table('memberships')
      ->join('clients_modules', 'memberships.id', '=', 'clients_modules.memberships_id')
      ->join('modules', 'clients_modules.modules_id', '=', 'modules.id')
      ->where('memberships.Status', 'Inactive')
      ->select('memberships.id', 'memberships.Name', 'modules.name as module_name', 'clients_modules.start_date')
      ->get();

    // Module stats (all statuses)
    $module_stats = DB::table('modules')
      ->leftJoin('clients_modules', 'modules.id', '=', 'clients_modules.modules_id')
      ->leftJoin('memberships', 'clients_modules.memberships_id', '=', 'memberships.id')
      ->select('modules.name', DB::raw('COUNT(DISTINCT clients_modules.memberships_id) as client_count'))
      ->groupBy('modules.id', 'modules.name')
      ->get();

    return view('spa.clients', [
      'client_active' => $client_active,
      'client_inactive' => $client_inactive,
      'clients_pending' => $clients_pending,
      'clients_draft' => $clients_draft,
      'clients_void' => $clients_void,
      'clients_total' => $clients_total,
      'active_client_modules' => $active_client_modules,
      'inactive_client_modules' => $inactive_client_modules,
      'module_stats' => $module_stats,
      'host' => $host,
      'terms' => $terms,
      'modules' => $modules,
      'services' => $services,
      'categories' => $categories,
      'countries' => $countries,
      'cities' => $cities,
      'concent' => $concent,
      'subcities' => $subcities,
      'regions' => $regions,
      'device' => $device,
      'client_active' => $client_active,
      'client_inactive' => $client_inactive,
      'clients_total' => $client_active + $client_inactive,
      'clients_pending' => $clients_pending,
      'clients_void' => $clients_void,
      'clients_draft' => $clients_draft,
      'users' => $users,
      'devices' => $devices
    ]);
  }
  public function get_client_status()
  {
    $client_active = DB::table('memberships')
      ->where('Status', 'Active')
      ->count();

    $client_inactive = DB::table('memberships')
      ->where('Status', 'Inactive')
      ->count();

    $clients_pending = DB::table('memberships')
      ->where('status', 'Pending')
      ->count();

    $clients_draft = DB::table('memberships')
      ->where('status', 'Draft')
      ->count();

    $clients_void = DB::table('memberships')
      ->where('status', 'Void')
      ->count();

    return response()->json([
      'client_active' => $client_active,
      'client_inactive' => $client_inactive,
      'clients_total' => $client_active + $client_inactive,
      'clients_pending' => $clients_pending,
      'clients_void' => $clients_void,
      'clients_draft' => $clients_draft,
    ]);
  }
  public function get_subcities($id)
  {
    $subcities = DB::table('subcities')
      ->where('subcities.city_id', $id)
      ->get();
    return response()->json([
      'data' => $subcities,
    ]);
  }
  public function spa_concent_index($id, $service)
  {
    $cities = DB::table('cities')->get();
    $subcities = DB::table('subcities')->get();
    $regions = DB::table('cities')->get();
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
        DB::raw(
          "CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as option_required"
        )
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

    $users = DB::table('users')->get();

    $host = request()->getHttpHost();

    // Group by Spa > Questions > Options
    $concent_raw = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin('categories', 'concet_spas.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('services', 'concet_spas.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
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
        DB::raw("
          CASE
              WHEN categories.name IS NULL AND services.ServiceName IS NULL
                  THEN 'n/a'
              WHEN categories.name IS NULL
                  THEN services.ServiceName
              WHEN services.ServiceName IS NULL
                  THEN categories.name
              ELSE CONCAT('category(', categories.name, '), service(', services.ServiceName, ')')
          END as service_type
        "),
        'concet_spas.remark',
        'statuses.StatusName as status',
        'concet_spa_questions.id as question_id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'concet_spa_questions_options.name as option_name',
        DB::raw("CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as required")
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
                    'required' => $option->required,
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
    $terms = DB::table('terms_and_condtions')
      ->where('terms_and_condtions.statuses_id', 9)
      ->get();

    return view('spa.pusher_concent_with_out', [
      'host' => $host,
      'terms' => $terms,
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
      'service_type' => 'required|string', // service or category
      'service_category_id' => 'required|numeric', // selected service/category ID
    ]);

    $id = $request->input('id');
    $tabletId = $request->input('tablet_id');
    $type = $request->input('service_type'); // service or category
    $selectedId = $request->input('service_category_id');
    $userId = auth()->id();

    // Check if record exists
    if ($type === 'service') {
      $exists = DB::table('concet_client_lists')
        ->where([
          ['memberships_id', $id],
          ['users_id', $userId],
          ['service_type', $request->service_type],
          ['concet_tablets_id', $request->tablet_id],
          $request->service_type === 'service'
            ? ['services_id', $request->service_category_id]
            : ['categories_id', $request->service_category_id],
        ])
        ->exists();
    } else {
      // category
      $exists = DB::table('concet_client_lists')
        ->where([
          ['memberships_id', $id],
          ['users_id', $userId],
          ['service_type', $type],
          ['concet_tablets_id', $tabletId],
          ['categories_id', $selectedId],
        ])
        ->exists();
    }

    if (!$exists) {
      DB::table('concet_client_lists')->insert([
        'memberships_id' => $id,
        'users_id' => $userId,
        'statuses_id' => 9,
        'timer' => 5,
        'service_type' => $type,
        'concet_tablets_id' => $tabletId,
        $type === 'service' ? 'services_id' : 'categories_id' => $selectedId,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      return response()->json(['success' => 'Consent request sent successfully.']);
    }

    return response()->json(['message' => 'This record already exists.'], 409);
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
  
  public function spa_user_profile($id)
  {
    $user = DB::table('users')->where('id', $id)->first();

    if (!$user) {
      return response()->json(['success' => false, 'message' => 'User not found.'], 404);
    }

    $getValue = function ($row, array $keys) {
      if (!$row) {
        return null;
      }
      foreach ($keys as $key) {
        if (property_exists($row, $key) && $row->{$key} !== null && $row->{$key} !== '') {
          return $row->{$key};
        }
      }
      return null;
    };

    $employee = null;
    if (Schema::hasTable('employees')) {
      $empQuery = DB::table('employees');

      if (Schema::hasColumn('employees', 'users_id')) {
        $employee = (clone $empQuery)->where('users_id', $id)->first();
      } elseif (Schema::hasColumn('employees', 'user_id')) {
        $employee = (clone $empQuery)->where('user_id', $id)->first();
      } elseif (Schema::hasColumn('employees', 'Email') && !empty($user->email)) {
        $employee = (clone $empQuery)->where('Email', $user->email)->first();
      } elseif (Schema::hasColumn('employees', 'email') && !empty($user->email)) {
        $employee = (clone $empQuery)->where('email', $user->email)->first();
      } elseif (Schema::hasColumn('employees', 'Name') && property_exists($user, 'name')) {
        $employee = (clone $empQuery)->where('Name', $user->name)->first();
      } elseif (Schema::hasColumn('employees', 'name') && property_exists($user, 'name')) {
        $employee = (clone $empQuery)->where('name', $user->name)->first();
      }
    }

    $fullName =
      $getValue($employee, ['Name', 'name', 'full_name', 'fullname']) ??
      $getValue($user, ['name', 'username', 'full_name']);

    $firstName = $getValue($employee, ['first_name', 'FirstName']) ?? $getValue($user, ['first_name', 'FirstName']);
    $middleName = $getValue($employee, ['middle_name', 'MiddleName']) ?? $getValue($user, ['middle_name', 'MiddleName']);
    $lastName = $getValue($employee, ['last_name', 'LastName']) ?? $getValue($user, ['last_name', 'LastName']);

    if ((!$firstName || !$middleName) && $fullName) {
      $parts = preg_split('/\s+/', trim($fullName)) ?: [];
      if (!$firstName) {
        $firstName = $parts[0] ?? null;
      }
      if (!$middleName) {
        $middleName = $parts[1] ?? null;
      }
      if (!$lastName) {
        $lastName = count($parts) > 2 ? implode(' ', array_slice($parts, 2)) : null;
      }
    }

    $dob =
      $getValue($employee, ['DOB', 'dob', 'DateOfBirth', 'date_of_birth']) ??
      $getValue($user, ['DOB', 'dob', 'DateOfBirth', 'date_of_birth']);

    $age = $getValue($employee, ['Age', 'age']) ?? $getValue($user, ['Age', 'age']);
    if ((!$age || !is_numeric($age)) && $dob) {
      try {
        $age = Carbon::parse($dob)->age;
      } catch (\Throwable $th) {
        $age = null;
      }
    }

    $profile = [
      'title' => $getValue($employee, ['Title', 'title']) ?? $getValue($user, ['Title', 'title']),
      'first_name' => $firstName,
      'middle_name' => $middleName,
      'last_name' => $lastName,
      'gender' =>
        $getValue($employee, ['Gender', 'gender', 'Sex', 'sex']) ??
        $getValue($user, ['Gender', 'gender', 'Sex', 'sex']),
      'dob' => $dob,
      'age' => $age,
      'blood_type' =>
        $getValue($employee, ['BloodType', 'blood_type', 'blood']) ??
        $getValue($user, ['BloodType', 'blood_type', 'blood']),
      'nationality' =>
        $getValue($employee, ['Nationality', 'nationality']) ??
        $getValue($user, ['Nationality', 'nationality']) ??
        59,
      'primary_phone' =>
        $getValue($employee, ['Mobile', 'mobile', 'Phone', 'phone']) ??
        $getValue($user, ['Mobile', 'mobile', 'Phone', 'phone']),
      'secondary_phone' =>
        $getValue($employee, ['SecondaryPhone', 'secondary_phone', 'EmergencyMobile']) ??
        $getValue($user, ['SecondaryPhone', 'secondary_phone']),
      'email' => $getValue($employee, ['Email', 'email']) ?? $getValue($user, ['Email', 'email']),
      'country' =>
        $getValue($employee, ['Country', 'country', 'country_id']) ??
        $getValue($user, ['Country', 'country', 'country_id']) ??
        59,
      'region_city' =>
        $getValue($employee, ['cities_id', 'city_id', 'RegionCity', 'region_city']) ??
        $getValue($user, ['cities_id', 'city_id', 'RegionCity', 'region_city']),
      'zone_subcity' =>
        $getValue($employee, ['subcities_id', 'subcity_id', 'ZoneSubcity', 'zone_subcity']) ??
        $getValue($user, ['subcities_id', 'subcity_id', 'ZoneSubcity', 'zone_subcity']),
      'kebele' => $getValue($employee, ['kebele', 'Kebele']) ?? $getValue($user, ['kebele', 'Kebele']),
      'house_number' =>
        $getValue($employee, ['house_number', 'HouseNumber']) ?? $getValue($user, ['house_number', 'HouseNumber']),
      'street_address' =>
        $getValue($employee, ['street_address', 'StreetAddress', 'Address']) ??
        $getValue($user, ['street_address', 'StreetAddress', 'Address']),
      'occupation' =>
        $getValue($employee, ['occupation', 'Occupation']) ?? $getValue($user, ['occupation', 'Occupation']),
      'marital_status' =>
        $getValue($employee, ['marital_status', 'MaritalStatus']) ??
        $getValue($user, ['marital_status', 'MaritalStatus']),
      'religion' => $getValue($employee, ['religion', 'Religion']) ?? $getValue($user, ['religion', 'Religion']),
      'emergency_name' =>
        $getValue($employee, ['EmergencyName', 'emergency_name']) ?? $getValue($user, ['EmergencyName', 'emergency_name']),
      'emergency_phone' =>
        $getValue($employee, ['EmergencyMobile', 'emergency_phone']) ??
        $getValue($user, ['EmergencyMobile', 'emergency_phone']),
      'emergency_street_address' =>
        $getValue($employee, ['EmergencyLocation', 'emergency_street_address']) ??
        $getValue($user, ['EmergencyLocation', 'emergency_street_address']),
      'status' => 'Active',
      'registration_date' => Carbon::now()->format('Y-m-d'),
    ];

    return response()->json([
      'success' => true,
      'data' => $profile,
    ]);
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
      ->leftJoin('categories', 'concet_client_lists.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('services', 'concet_client_lists.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
      ->select(
        'memberships.id',
        'concet_client_lists.id as concet_id',
        'concet_client_lists.services_id',
        'concet_client_lists.categories_id',

        DB::raw("CONCAT(memberships.first_name, ' ', COALESCE(memberships.middle_name, '')) as full_name"),
        DB::raw("
          CASE
              WHEN categories.name IS NULL AND services.ServiceName IS NULL
                  THEN 'n/a'
              WHEN categories.name IS NULL
                  THEN services.ServiceName
              WHEN services.ServiceName IS NULL
                  THEN categories.name
              ELSE CONCAT('category(', categories.name, '), service(', services.ServiceName, ')')
          END as service_type
      "),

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

    $countries = DB::table('country')
      ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
      ->select('country.name', 'country.id', 'statuses.StatusName as status')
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
        DB::raw(
          "CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as option_required"
        )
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

    $spa_catagories = DB::table('categories')
      ->where('categories.type', 'spa')
      ->get();

    $spaRoomServices = Schema::hasTable('services')
      ? DB::table('services')
        ->join('categories', 'services.categories_id', '=', 'categories.id')
        ->where('categories.type', 'spa')
        ->select('services.id', 'services.ServiceName')
        ->orderBy('services.ServiceName')
        ->get()
      : collect();

    $spaRoomTherapists = Schema::hasTable('employees')
      ? DB::table('employees')
        ->where('status', 'Active')
        ->select('id', 'name')
        ->orderBy('name')
        ->get()
      : collect();

    $therapistRoles = $this->getSpaTherapistRoles();
    $floors = $this->getFloors();
    $bookingTimeSetting = $this->getBookingTimeSetting();

    return view('spa.spa_settings', [
      'host' => $host,
      'countries' => $countries,
      'spa_categories' => $spa_catagories,
      'cities' => $cities,
      'subcities' => $subcities,
      'concent' => $concent,
      'regions' => $regions,
      'memberships_active' => $memberships_active,
      'memberships_inactive' => $memberships_inactive,
      'memberships_total' => $memberships_total,
      'memberships_pending' => $memberships_pending,
      'users' => $users,
      'therapist_roles' => $therapistRoles,
      'floors' => $floors,
      'spa_room_services' => $spaRoomServices,
      'spa_room_therapists' => $spaRoomTherapists,
      'booking_time_setting' => $bookingTimeSetting,
    ]);
  }

  public function getSpaTherapistRoleSettings()
  {
    return response()->json([
      'roles' => $this->getSpaTherapistRoles(),
    ]);
  }

  public function getFloorSettings()
  {
    return response()->json([
      'floors' => $this->getFloors(),
    ]);
  }

  public function saveFloor(Request $request)
  {
    if (!Schema::hasTable('floors')) {
      return response()->json(
        [
          'message' => 'Floor settings table is missing. Please run migrations.',
        ],
        500
      );
    }

    $validated = $request->validate([
      'id' => 'nullable|integer|exists:floors,id',
      'name' => [
        'required',
        'string',
        'max:100',
        Rule::unique('floors', 'name')->ignore($request->input('id')),
      ],
      'status' => 'required|in:Active,Inactive',
      'sort_order' => 'nullable|integer|min:0',
    ]);

    $name = trim($validated['name']);
    $status = $validated['status'] ?? 'Active';
    $sortOrder = array_key_exists('sort_order', $validated)
      ? (int) $validated['sort_order']
      : (int) DB::table('floors')->max('sort_order') + 1;

    $duplicateSortOrder = DB::table('floors')
      ->where('sort_order', $sortOrder)
      ->when($request->filled('id'), function ($query) use ($request) {
        $query->where('id', '!=', $request->input('id'));
      })
      ->exists();

    if ($duplicateSortOrder) {
      return response()->json(
        [
          'errors' => [
            'sort_order' => ['This order number is already in use. Please choose a different order.'],
          ],
        ],
        422
      );
    }

    if ($request->filled('id')) {
      DB::table('floors')
        ->where('id', $request->input('id'))
        ->update([
          'name' => $name,
          'status' => $status,
          'sort_order' => $sortOrder,
          'updated_at' => now(),
        ]);

      $recordId = (int) $request->input('id');
      $this->logFloorAction(
        $recordId,
        'Updated Floor',
        'Updated',
        'Updated floor setting: ' . $name
      );
    } else {
      $recordId = DB::table('floors')->insertGetId([
        'name' => $name,
        'status' => $status,
        'sort_order' => $sortOrder,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      $this->logFloorAction(
        $recordId,
        'Created Floor',
        'Created',
        'Created floor setting: ' . $name
      );
    }

    return response()->json([
      'message' => $request->filled('id')
        ? 'Floor updated successfully'
        : 'Floor created successfully',
      'floors' => $this->getFloors(),
    ]);
  }

  public function getSpaRooms()
  {
    if (!Schema::hasTable('spa_rooms')) {
      return response()->json([
        'rooms' => [],
      ]);
    }

    $rooms = DB::table('spa_rooms')
      ->leftJoin('categories', 'spa_rooms.categories_id', '=', 'categories.id')
      ->select(
        'spa_rooms.id',
        'spa_rooms.name',
        'spa_rooms.room_code',
        'spa_rooms.room_type',
        'spa_rooms.category_scope',
        'spa_rooms.categories_id',
        'categories.Name as category_name',
        'spa_rooms.quantity',
        'spa_rooms.capacity',
        'spa_rooms.maximum_occupancy',
        'spa_rooms.allowed_services',
        'spa_rooms.allowed_categories',
        'spa_rooms.default_therapists',
        'spa_rooms.bed_count',
        'spa_rooms.has_shower',
        'spa_rooms.has_steam',
        'spa_rooms.has_jacuzzi',
        'spa_rooms.has_music',
        'spa_rooms.has_dim_lighting',
        'spa_rooms.description',
        'spa_rooms.status'
      )
      ->orderBy('spa_rooms.name')
      ->get();

    $logsByRecord = $this->getSpaRoomLogsByRecordIds($rooms->pluck('id')->all());
    $rooms = $rooms->map(function ($room) use ($logsByRecord) {
      $room->logs = $logsByRecord[$room->id] ?? [];
      return $room;
    });

    return response()->json([
      'rooms' => $rooms,
    ]);
  }

  public function saveSpaRoom(Request $request)
  {
    if (!Schema::hasTable('spa_rooms')) {
      return response()->json(
        [
          'message' => 'Spa rooms table is missing. Please run migrations.',
        ],
        500
      );
    }

    $validated = $request->validate([
      'id' => ['nullable', 'integer', 'exists:spa_rooms,id'],
      'name' => ['required', 'string', 'max:255'],
      'room_code' => ['nullable', 'string', 'max:50'],
      'room_type' => ['required', 'in:Treatment Room,Massage Room,Facial Room,Hydrotherapy Room,Steam Room,Sauna,VIP Room,Couples Room,Other'],
      'category_scope' => ['required', 'in:Spa,Salon,Both'],
      'categories_id' => ['required', 'integer', 'exists:categories,id'],
      'quantity' => ['required', 'integer', 'min:1'],
      'capacity' => ['required', 'integer', 'min:1'],
      'maximum_occupancy' => ['required', 'integer', 'min:1'],
      'allowed_services' => ['nullable', 'array'],
      'allowed_services.*' => ['integer', 'exists:services,id'],
      'allowed_categories' => ['nullable', 'array'],
      'allowed_categories.*' => ['integer', 'exists:categories,id'],
      'default_therapists' => ['nullable', 'array'],
      'default_therapists.*' => ['integer', 'exists:employees,id'],
      'bed_count' => ['required', 'integer', 'min:0'],
      'has_shower' => ['nullable', 'boolean'],
      'has_steam' => ['nullable', 'boolean'],
      'has_jacuzzi' => ['nullable', 'boolean'],
      'has_music' => ['nullable', 'boolean'],
      'has_dim_lighting' => ['nullable', 'boolean'],
      'description' => ['nullable', 'string'],
      'status' => ['required', 'in:Active,Inactive,Under Maintenance,Reserved'],
    ]);

    $roomCode = $validated['room_code'] ?? null;
    if (empty($roomCode)) {
      $nextId = (int) DB::table('spa_rooms')->max('id') + 1;
      $roomCode = 'RM' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
    }

    $data = [
      'name' => $validated['name'],
      'room_code' => $roomCode,
      'room_type' => $validated['room_type'],
      'category_scope' => $validated['category_scope'],
      'categories_id' => $validated['categories_id'],
      'quantity' => $validated['quantity'],
      'capacity' => $validated['capacity'],
      'maximum_occupancy' => $validated['maximum_occupancy'],
      'allowed_services' => json_encode($validated['allowed_services'] ?? []),
      'allowed_categories' => json_encode($validated['allowed_categories'] ?? []),
      'default_therapists' => json_encode($validated['default_therapists'] ?? []),
      'bed_count' => $validated['bed_count'],
      'has_shower' => $request->boolean('has_shower'),
      'has_steam' => $request->boolean('has_steam'),
      'has_jacuzzi' => $request->boolean('has_jacuzzi'),
      'has_music' => $request->boolean('has_music'),
      'has_dim_lighting' => $request->boolean('has_dim_lighting'),
      'description' => $validated['description'] ?? null,
      'status' => $validated['status'],
      'updated_at' => now(),
    ];

    if (!empty($validated['id'])) {
      DB::table('spa_rooms')
        ->where('id', $validated['id'])
        ->update($data);
      $roomId = $validated['id'];
      $message = 'Room updated successfully';
      $this->logSpaRoomAction(
        $roomId,
        'Updated Room',
        $validated['status'],
        'Updated room management information: ' . $validated['name']
      );
    } else {
      $data['created_at'] = now();
      $roomId = DB::table('spa_rooms')->insertGetId($data);
      $message = 'Room created successfully';
      $this->logSpaRoomAction(
        $roomId,
        'Created Room',
        $validated['status'],
        'Created room management information: ' . $validated['name']
      );
    }

    return response()->json([
      'message' => $message,
      'room_id' => $roomId,
      'rooms' => $this->getSpaRooms()->getData()->rooms,
    ]);
  }

  public function getBookingTimeSettingJson()
  {
    return response()->json([
      'setting' => $this->getBookingTimeSetting(),
    ]);
  }

  public function saveBookingTimeSetting(Request $request)
  {
    if (!Schema::hasTable('booking_time_settings')) {
      return response()->json(
        [
          'message' => 'Booking time settings table is missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'use_ethiopian_calendar')) {
      return response()->json(
        [
          'message' => 'Booking calendar setting column is missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'auto_cancel_daily_minutes')) {
      return response()->json(
        [
          'message' => 'Auto-cancel setting columns are missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'full_time_enabled')) {
      return response()->json(
        [
          'message' => 'Full Time / time format setting columns are missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'show_time_period_label')) {
      return response()->json(
        [
          'message' => 'Time period label setting column is missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'category_drag_enabled')) {
      return response()->json(
        [
          'message' => 'Category drag setting column is missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'prevent_past_times_enabled')) {
      return response()->json(
        [
          'message' => 'Past-time prevention setting column is missing. Please run migrations.',
        ],
        500
      );
    }

    if (!Schema::hasColumn('booking_time_settings', 'confirmation_method_required')) {
      return response()->json(
        [
          'message' => 'Confirmation method setting column is missing. Please run migrations.',
        ],
        500
      );
    }

    $validated = $request->validate(
      [
        'start_time' => ['required', 'date_format:H:i'],
        'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        'segment_minutes' => ['required', 'integer', 'in:5,10,15,20,30,45,60'],
        // Separate from segment_minutes above (that one slices the booking
        // table's own time columns) — this is the minimum gap enforced
        // between two services for the same therapist, a free 1-100 range
        // rather than a fixed set of slot sizes.
        'service_gap_minutes' => ['required', 'integer', 'min:1', 'max:100'],
        'require_punch_in_therapist' => ['required', 'boolean'],
        'use_ethiopian_calendar' => ['required', 'boolean'],
        'auto_cancel_daily_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
        'auto_cancel_past_days_enabled' => ['required', 'boolean'],
        'full_time_enabled' => ['required', 'boolean'],
        'time_format' => ['required', 'in:12h,24h,ethiopian'],
        'show_ethiopian_time' => ['required', 'boolean'],
        'show_time_period_label' => ['required', 'boolean'],
        'category_drag_enabled' => ['required', 'boolean'],
        'prevent_past_times_enabled' => ['required', 'boolean'],
        'confirmation_method_required' => ['required', 'boolean'],
        'status' => ['required', 'in:Active,Inactive'],
      ],
      [
        'end_time.after' => 'End time must be after start time.',
        'segment_minutes.in' => 'Please select a valid time segment.',
        'service_gap_minutes.min' => 'Service gap must be at least 1 minute.',
        'service_gap_minutes.max' => 'Service gap can be at most 100 minutes.',
        'time_format.in' => 'Please select a valid time format.',
      ]
    );

    $start = Carbon::createFromFormat('H:i', $validated['start_time']);
    $end = Carbon::createFromFormat('H:i', $validated['end_time']);
    $durationMinutes = $start->diffInMinutes($end);

    if ($durationMinutes < (int) $validated['segment_minutes']) {
      return response()->json(
        [
          'errors' => [
            'segment_minutes' => ['Segment must fit inside the selected time range.'],
          ],
        ],
        422
      );
    }

    if ($durationMinutes % (int) $validated['segment_minutes'] !== 0) {
      return response()->json(
        [
          'errors' => [
            'segment_minutes' => ['The selected segment must divide the start and end time evenly.'],
          ],
        ],
        422
      );
    }

    DB::table('booking_time_settings')
      ->where('status', 'Active')
      ->update([
        'status' => 'Inactive',
        'updated_at' => now(),
      ]);

    $insertData = [
      'start_time' => $validated['start_time'] . ':00',
      'end_time' => $validated['end_time'] . ':00',
      'segment_minutes' => (int) $validated['segment_minutes'],
      'service_gap_minutes' => (int) $validated['service_gap_minutes'],
      'require_punch_in_therapist' => filter_var($validated['require_punch_in_therapist'], FILTER_VALIDATE_BOOLEAN),
      'status' => $validated['status'],
      'created_at' => now(),
      'updated_at' => now(),
    ];

    $insertData['use_ethiopian_calendar'] = filter_var($validated['use_ethiopian_calendar'], FILTER_VALIDATE_BOOLEAN);
    $insertData['auto_cancel_daily_minutes'] = !empty($validated['auto_cancel_daily_minutes'])
      ? (int) $validated['auto_cancel_daily_minutes']
      : null;
    $insertData['auto_cancel_past_days_enabled'] = filter_var($validated['auto_cancel_past_days_enabled'], FILTER_VALIDATE_BOOLEAN);
    $insertData['full_time_enabled'] = filter_var($validated['full_time_enabled'], FILTER_VALIDATE_BOOLEAN);
    $insertData['time_format'] = $validated['time_format'];
    $insertData['show_ethiopian_time'] = filter_var($validated['show_ethiopian_time'], FILTER_VALIDATE_BOOLEAN);
    $insertData['show_time_period_label'] = filter_var($validated['show_time_period_label'], FILTER_VALIDATE_BOOLEAN);
    $insertData['category_drag_enabled'] = filter_var($validated['category_drag_enabled'], FILTER_VALIDATE_BOOLEAN);
    $insertData['prevent_past_times_enabled'] = filter_var($validated['prevent_past_times_enabled'], FILTER_VALIDATE_BOOLEAN);
    $insertData['confirmation_method_required'] = filter_var($validated['confirmation_method_required'], FILTER_VALIDATE_BOOLEAN);

    $recordId = DB::table('booking_time_settings')->insertGetId($insertData);

    $this->logBookingTimeSettingAction(
      $recordId,
      'Updated Booking Time Setting',
      'Updated',
      'Set booking time from ' .
        $validated['start_time'] .
        ' to ' .
        $validated['end_time'] .
        ' with ' .
        $validated['segment_minutes'] .
        '-minute segments'
    );

    return response()->json([
      'message' => 'Booking time setting updated successfully',
      'setting' => $this->getBookingTimeSetting(),
    ]);
  }

  public function getTicketSettingJson()
  {
    return response()->json([
      'setting' => $this->getTicketSetting(),
    ]);
  }

  public function saveTicketSetting(Request $request)
  {
    if (!Schema::hasTable('ticket_settings')) {
      return response()->json(
        [
          'message' => 'Ticket settings table is missing. Please run migrations.',
        ],
        500
      );
    }

    $validated = $request->validate([
      'spa_prefix' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9]+$/'],
      'salon_prefix' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9]+$/'],
      'digit_length' => ['required', 'integer', 'min:1', 'max:8'],
    ]);

    $data = [
      'spa_prefix' => strtoupper(trim($validated['spa_prefix'])),
      'salon_prefix' => strtoupper(trim($validated['salon_prefix'])),
      'digit_length' => (int) $validated['digit_length'],
      'updated_at' => now(),
    ];

    $existingId = DB::table('ticket_settings')->orderByDesc('id')->value('id');

    if ($existingId) {
      DB::table('ticket_settings')->where('id', $existingId)->update($data);
    } else {
      $data['created_at'] = now();
      DB::table('ticket_settings')->insert($data);
    }

    return response()->json([
      'message' => 'Ticket setting updated successfully',
      'setting' => $this->getTicketSetting(),
    ]);
  }

  public function saveSpaTherapistRoleSetting(Request $request)
  {
    if (!Schema::hasTable('spa_therapist_roles')) {
      return response()->json([
        'message' => 'Therapist role settings table is missing. Please run migrations.',
      ], 500);
    }

    $validated = $request->validate([
      'id' => 'nullable|integer|exists:spa_therapist_roles,id',
      'name' => [
        'required',
        'string',
        'max:100',
        Rule::unique('spa_therapist_roles', 'name')->ignore($request->input('id')),
      ],
      'status' => 'required|in:Active,Inactive',
      'sort_order' => 'nullable|integer|min:0',
    ]);

    $name = trim($validated['name']);
    $status = $validated['status'] ?? 'Active';
    $sortOrder = array_key_exists('sort_order', $validated)
      ? (int) $validated['sort_order']
      : ((int) DB::table('spa_therapist_roles')->max('sort_order') + 1);

    $duplicateSortOrder = DB::table('spa_therapist_roles')
      ->where('sort_order', $sortOrder)
      ->when($request->filled('id'), function ($query) use ($request) {
        $query->where('id', '!=', $request->input('id'));
      })
      ->exists();

    if ($duplicateSortOrder) {
      return response()->json([
        'errors' => [
          'sort_order' => ['This order number is already in use. Please choose a different order.'],
        ],
      ], 422);
    }

    if ($request->filled('id')) {
      DB::table('spa_therapist_roles')
        ->where('id', $request->input('id'))
        ->update([
          'name' => $name,
          'status' => $status,
          'sort_order' => $sortOrder,
          'updated_at' => now(),
        ]);

      $recordId = (int) $request->input('id');
      $this->logSpaTherapistRoleAction(
        $recordId,
        'Updated Therapist Role',
        'Updated',
        'Updated therapist role setting: ' . $name
      );
    } else {
      $recordId = DB::table('spa_therapist_roles')->insertGetId([
        'name' => $name,
        'status' => $status,
        'sort_order' => $sortOrder,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      $this->logSpaTherapistRoleAction(
        $recordId,
        'Created Therapist Role',
        'Created',
        'Created therapist role setting: ' . $name
      );
    }

    return response()->json([
      'message' => $request->filled('id')
        ? 'Therapist role updated successfully'
        : 'Therapist role created successfully',
      'roles' => $this->getSpaTherapistRoles(),
    ]);
  }

  public function create(Request $request)
  {
    $requestData = $request->all();

    // Normalize phone numbers: remove all non-numeric characters except +
    $normalizePhone = function ($phone) {
      if (empty($phone)) {
        return null;
      }
      return preg_replace('/[^+\d]/', '', $phone);
    };

    // Apply normalization
    $requestData['primary_phone'] = $normalizePhone($request->input('primary_phone'));
    $requestData['secondary_phone'] = $normalizePhone($request->input('secondary_phone'));

    // Check if phone exists in database (excluding current record for edits)
    if ($requestData['primary_phone']) {
      $query = \DB::table('memberships')->where('Mobile', $requestData['primary_phone']);

      if ($request->client_id) {
        $query->where('id', '!=', $request->client_id);
      }

      $existingPhone = $query->first();
      \Log::debug('Phone exists in another record: ' . ($existingPhone ? 'Yes: ' . json_encode($existingPhone) : 'No'));
    }
    $isUpdate = $request->filled('client_id');
    // Validate using $requestData
    $validator = Validator::make(
      $requestData,
      [
        'is_employee' => 'nullable|boolean',
        'title' => 'required|string|in:Mr,Ms,Mrs,Dr,Prof.,Amb,General,Brigadier,Major,Colonel,Captain',
        'first_name' => 'required|string|max:255',
        'middle_name' => 'required|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'gender' => 'required|string|in:Male,Female,Other',
        'age' => 'required_without:dob|nullable|integer|min:0|max:150',
        'dob' => 'nullable|date',
        'blood_type' => 'required|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
        'nationality' => 'required|string|max:255',
        'tin' => [
          'nullable',
          'string',
          'max:50',
          Rule::unique('memberships', 'TinNumber')->ignore($request->client_id),
        ],
        'registration_date' => 'required|date',
        'status' => 'required|string|in:Active,Inactive',
        'primary_phone' => [
          'required',
          'string',
          'max:20',
          'regex:/^\+251\d{9}$/',
          Rule::unique('memberships', 'Mobile')->ignore($request->client_id, 'id'),
        ],
        'secondary_phone' => [
          'nullable',
          'string',
          'max:20',
          'regex:/^\+251\d{9}$/',
          Rule::unique('memberships', 'Phone')->ignore($request->client_id, 'id'),
          function ($attribute, $value, $fail) use ($requestData) {
            if ($value && $requestData['primary_phone'] && $value === $requestData['primary_phone']) {
              $fail('The secondary phone cannot be the same as the primary phone.');
            }
          },
        ],
        'email' => ['nullable', 'email', 'max:255', Rule::unique('memberships', 'Email')->ignore($request->client_id)],
        'country' => 'required|string|max:255',
        'region_city' => 'required|string|max:255',
        'zone_subcity' => 'required|string|max:255',
        'kebele' => 'nullable|string|max:50',
        'house_number' => 'nullable|string|max:50',
        'street_address' => 'nullable|string|max:255',
        'occupation' => 'nullable|string|max:255',
        'marital_status' => 'nullable|string|in:Single,Married,Divorced,Widowed,Unknown',
        'religion' => 'nullable|string|max:255',
        'medical_info' => 'nullable|string',
        'emergency_name' => 'nullable|string|max:255',
        'emergency_phone' => 'nullable|string|max:20',
        'emergency_street_address' => 'nullable|string|max:255',
      ],
      [
        'primary_phone.required' => 'The primary phone is required.',
        'primary_phone.regex' =>
          'The primary phone must be in the format +251912047813 (e.g., +251 followed by 9 digits).',
        'primary_phone.unique' => 'The primary phone number is already registered.',
        'secondary_phone.regex' =>
          'The secondary phone must be in the format +251912047813 (e.g., +251 followed by 9 digits).',
        'secondary_phone.unique' => 'The secondary phone number is already registered.',
      ]
    );

    // Custom after validation to enforce "at least one phone"
    $validator->after(function ($validator) use ($request) {
      if (empty($request->primary_phone) && empty($request->secondary_phone)) {
        $validator->errors()->add('primary_phone', 'The primary phone field is required when both phones are empty.');
      }
    });

    $validator->validate();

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
      // $maxAttempts = 10;
      // $attempt = 0;
      // while ($attempt < $maxAttempts) {
      //   $randomNumber = rand(1000, 9999);
      //   $newMemberId = "CLT {$randomNumber}";
      //   if (!Membership::where('MemberId', $newMemberId)->exists()) {
      //     break;
      //   }
      //   $attempt++;
      // }
      // if ($attempt >= $maxAttempts) {
      //   return response()->json(['error' => 'Failed to generate a unique client number.'], 500);
      // }
      $next = 1;
      $count = Membership::all()->count();
      if ($count > 0) {
        $next = $count + 1;
      }
      $nextNum = Membership::formatID($next);
      $newMemberId =
        config('dn_constants.client_id_prefix') . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');
    } else {
      $newMemberId = Membership::find($request->client_id)->MemberId;
    }
    $primary = '+251' . preg_replace('/\D/', '', substr($request->primary_phone, 4));
    $secondary = $request->secondary_phone
      ? '+251' . preg_replace('/\D/', '', substr($request->secondary_phone, 4))
      : null;

    // Update or create the Membership record
    $client = Membership::updateOrCreate(
      ['id' => $request->client_id ?? null],
      [
        'Name' => trim("{$request->title} {$request->first_name} {$request->middle_name} {$request->last_name}"),
        'first_name' => $request->first_name,
        'name_title' => $request->title,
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
        'Mobile' => $primary,
        'Phone' => $secondary,
        'Email' => $request->email,
        'ResidanceId' => $request->house_number,
        'DOB' => $request->dob,
        'LoyalityStatus' => 'Bronze',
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

    try {
      $user = auth()->user(); // returns null if no user is logged in
    } catch (\Exception $e) {
      $user = null; // fallback if any error occurs
    }

    $userId = $user ? $user->id : null;
    $action = $request->client_id ? 'Edited' : 'Created';
    DB::table('actions')->insert([
      'user_id' => $userId,
      'pageid' => $client->id,
      'pagename' => 'Client',
      'action' => "$action",
      'status' => "$action",
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => 'New Client',
      'created_at' => Carbon::now(),
      'updated_at' => Carbon::now(),
    ]);
    // $moduleIds = Module::pluck('id'); // returns a collection of IDs
    // foreach ($moduleIds as $moduleId) {
    //   client_module::create([
    //     'memberships_id' => $client->id ?? null,
    //     'modules_id' => $moduleId,
    //     'statuses_id' => 9,
    //     'users_id' => auth()->id() ?? null, // or use a specific user ID
    //     'remark' => '',
    //   ]);
    // }
    return response()->json([
      'success' => $isUpdate ? 'Client updated successfully.' : 'Client registered successfully.',
    ]);
  }

  public function create_client_module(Request $request)
  {
    $request->validate([
      'memberships_id' => 'required|exists:memberships,id',
      'modules_id' => 'required|exists:modules,id',
      'serviceDate' => 'required|date',
      'serviceStatus' => 'required|in:Active,Inactive',
      'recreation_note' => 'nullable|string|max:500',
      'edit_client_id_service' => 'nullable|integer|exists:clients_modules,id',
    ]);

    $client = Membership::findOrFail($request->memberships_id);

    if ($request->edit_client_id_service) {
      // 🔹 Prevent duplicates on update
      $duplicate = DB::table('clients_modules')
        ->where('memberships_id', $request->memberships_id)
        ->where('modules_id', $request->modules_id)
        ->where('id', '!=', $request->edit_client_id_service) // exclude current record
        ->first();

      if ($duplicate) {
        return response()->json(
          [
            'error' => 'This module is already assigned to the client.',
          ],
          409
        );
      }

      // 🔹 Update record
      client_module::where('id', $request->edit_client_id_service)->update([
        'memberships_id' => $client->id,
        'modules_id' => $request->modules_id,
        'statuses_id' => $request->serviceStatus === 'Active' ? 9 : 10,
        'users_id' => auth()->id() ?? null,
        'remark' => $request->recreation_note ?? '',
        'start_date' => $request->serviceDate,
      ]);

      $actionType = 'Edited';
    } else {
      // 🔹 Prevent duplicates on create
      $existing = DB::table('clients_modules')
        ->where('memberships_id', $request->memberships_id)
        ->where('modules_id', $request->modules_id)
        ->first();

      if ($existing) {
        return response()->json(
          [
            'error' => 'This module is already assigned to the client.',
          ],
          409
        );
      }

      // 🔹 Create new record
      client_module::create([
        'memberships_id' => $client->id,
        'modules_id' => $request->modules_id,
        'statuses_id' => $request->serviceStatus === 'Active' ? 9 : 10,
        'users_id' => auth()->id() ?? null,
        'remark' => $request->recreation_note ?? '',
        'start_date' => $request->serviceDate,
      ]);

      $actionType = 'Created';
    }

    // 🔹 Safe user id
    try {
      $userId = auth()->id();
    } catch (\Exception $e) {
      $userId = null;
    }

    // 🔹 Insert into actions log
    DB::table('actions')->insert([
      'user_id' => $userId,
      'pageid' => $client->id,
      'pagename' => 'Recreation',
      'action' => $actionType,
      'status' => $request->serviceStatus,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => 'Recreation',
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    return response()->json(['success' => "Module {$actionType} successfully."]);
  }

  public function info_recreation($id)
  {
    $recreation = DB::table('clients_modules')
      ->join('statuses', 'clients_modules.statuses_id', '=', 'statuses.id')
      ->join('memberships', 'clients_modules.memberships_id', '=', 'memberships.id')
      ->join('modules', 'clients_modules.modules_id', '=', 'modules.id')
      ->select(
        'modules.name as module_name',
        'modules.id as module_id',
        'modules.icon as icon',
        'memberships.id as client_id',
        DB::raw("CONCAT(memberships.first_name, ' ', memberships.middle_name) as full_name"),
        'statuses.StatusName as StatusName',
        'clients_modules.created_at as registration_date',
        'clients_modules.start_date as start_date',
        'clients_modules.remark as remark',
        'clients_modules.id as recreation_id'
      )
      ->where('clients_modules.id', $id)
      ->first();

    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.FullName as user')
      ->where('pagename', 'Recreation', 'users.FullName as user')
      ->where('pageid', $recreation->client_id)
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json(['recreation' => $recreation, 'actions' => $actions]); // only this
  }
  public function info_recreation_edit($id, $clientId)
  {
    $recreation = DB::table('clients_modules')
      ->join('statuses', 'clients_modules.statuses_id', '=', 'statuses.id')
      ->join('memberships', 'clients_modules.memberships_id', '=', 'memberships.id')
      ->join('modules', 'clients_modules.modules_id', '=', 'modules.id')
      ->select(
        'modules.name as module_name',
        'modules.id as module_id',
        'modules.icon as icon',
        'modules.remark as  module_remark',
        'memberships.id as client_id',
        DB::raw("CONCAT(memberships.first_name, ' ', memberships.middle_name) as full_name"),
        'statuses.StatusName as StatusName',
        'clients_modules.created_at as registration_date',
        DB::raw('DATE(clients_modules.start_date) as start_date'), // Extract only date
        'clients_modules.remark as remark',
        'clients_modules.id as recreation_id'
      )
      ->where('memberships.id', $clientId)
      ->where('clients_modules.id', $id)
      ->first();
    // Ensure no time component in start_date
    if ($recreation && $recreation->start_date) {
      $recreation->start_date = date('Y-m-d', strtotime($recreation->start_date));
    }

    return response()->json(['recreation' => $recreation]); // only this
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
  // public function show(Request $request)
  // {
  //   $query = DB::table('memberships')
  //     ->join('cities', 'memberships.cities_id', '=', 'cities.id')
  //     ->join('subcities', 'memberships.subcities_id', '=', 'subcities.id')
  //     ->leftJoin('statuses', 'memberships.Status', '=', 'statuses.id')
  //     ->leftJoin('clients_modules', 'memberships.id', '=', 'clients_modules.memberships_id')
  //     ->leftJoin('modules', 'clients_modules.modules_id', '=', 'modules.id')
  //     ->select(
  //       'memberships.id',
  //       'cities.city_name as city_name',
  //       'subcities.subcity_name as subcity_name',
  //       'memberships.Name as full_name',
  //       'memberships.first_name',
  //       'memberships.last_name',
  //       'memberships.middle_name',
  //       'memberships.Email',
  //       'memberships.phone',
  //       'memberships.Mobile',
  //       'memberships.Gender',
  //       'memberships.age',
  //       'memberships.DOB',
  //       'memberships.TinNumber',
  //       'memberships.Nationality',
  //       'memberships.Country',
  //       'memberships.Woreda',
  //       'memberships.MemberId',
  //       'memberships.Location as street_address',
  //       'memberships.Occupation as occupation',
  //       'memberships.Picture as Picture',
  //       'memberships.IdentificationId as IdentificationId',
  //       'memberships.ResidanceId as ResidanceId',
  //       'memberships.EmergencyName as EmergencyName',
  //       'memberships.EmergencyMobile as EmergencyMobile',
  //       'memberships.EmergencyLocation as EmergencyLocation',
  //       'memberships.LoyalityStatus as LoyalityStatus',
  //       'memberships.DateOfJoining as registration_date',
  //       'statuses.StatusName',
  //       DB::raw("GROUP_CONCAT(DISTINCT modules.name ORDER BY modules.name SEPARATOR '\n') as subscribed_modules"),
  //       'memberships.Status'
  //     )
  //     ->groupBy(
  //       'memberships.id',
  //       'cities.city_name',
  //       'subcities.subcity_name',
  //       'memberships.Name',
  //       'memberships.first_name',
  //       'memberships.last_name',
  //       'memberships.middle_name',
  //       'memberships.Email',
  //       'memberships.phone',
  //       'memberships.Mobile',
  //       'memberships.Gender',
  //       'memberships.age',
  //       'memberships.DOB',
  //       'memberships.TinNumber',
  //       'memberships.Nationality',
  //       'memberships.Country',
  //       'memberships.Woreda',
  //       'memberships.MemberId',
  //       'memberships.Location',
  //       'memberships.Occupation',
  //       'memberships.Picture',
  //       'memberships.IdentificationId',
  //       'memberships.ResidanceId',
  //       'memberships.EmergencyName',
  //       'memberships.EmergencyMobile',
  //       'memberships.EmergencyLocation',
  //       'memberships.LoyalityStatus',
  //       'memberships.DateOfJoining',
  //       'statuses.StatusName',
  //       'memberships.Status'
  //     );

  //   return DataTables::of($query)
  //     ->filter(function ($query) use ($request) {
  //       if ($search = $request->get('search')['value'] ?? null) {
  //         $query->where(function ($q) use ($search) {
  //           $q->where('memberships.Name', 'like', "%{$search}%")
  //             ->orWhere('memberships.MemberId', 'like', "%{$search}%")
  //             ->orWhere('memberships.Mobile', 'like', "%{$search}%")
  //             ->orWhere('memberships.phone', 'like', "%{$search}%")
  //             ->orWhere('memberships.Status', 'like', "%{$search}%")
  //             ->orWhere('memberships.Gender', 'like', "%{$search}%")
  //             ->orWhere('memberships.LoyalityStatus', 'like', "%{$search}%")
  //             ->orWhere('modules.name', 'like', "%{$search}%")
  //             ->orWhere('memberships.age', 'like', "%{$search}%");
  //         });
  //       }
  //     })
  //     ->orderColumns([], true) // allow client-side ordering safely
  //     ->addIndexColumn()
  //     ->toJson();
  // }

  public function show(Request $request)
  {
    $query = DB::table('memberships')
      ->join('cities', 'memberships.cities_id', '=', 'cities.id')
      ->join('subcities', 'memberships.subcities_id', '=', 'subcities.id')
      ->leftJoin('statuses', 'memberships.Status', '=', 'statuses.id')
      ->leftJoin('clients_modules', 'memberships.id', '=', 'clients_modules.memberships_id')
      ->leftJoin('modules', 'clients_modules.modules_id', '=', 'modules.id')
      ->select(
        'memberships.id',
        'cities.city_name as city_name',
        'subcities.subcity_name as subcity_name',
        'memberships.Name as full_name',
        'memberships.first_name',
        'memberships.last_name',
        'memberships.middle_name',
        'memberships.Email',
        'memberships.phone',
        'memberships.Mobile',
        'memberships.Gender',
        DB::raw("
            CASE
                WHEN memberships.age IS NULL AND memberships.DOB IS NOT NULL
                THEN TIMESTAMPDIFF(YEAR, memberships.DOB, CURDATE())
                ELSE memberships.age
            END AS age
        "),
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
        DB::raw("GROUP_CONCAT(DISTINCT modules.name ORDER BY modules.name SEPARATOR '\n') as subscribed_modules"),
        'memberships.Status'
      )
      ->groupBy(
        'memberships.id',
        'cities.city_name',
        'subcities.subcity_name',
        'memberships.Name',
        'memberships.first_name',
        'memberships.last_name',
        'memberships.middle_name',
        'memberships.Email',
        'memberships.phone',
        'memberships.Mobile',
        'memberships.Gender',
        // 'memberships.age',
        'memberships.DOB',
        'memberships.TinNumber',
        'memberships.Nationality',
        'memberships.Country',
        'memberships.Woreda',
        'memberships.MemberId',
        'memberships.Location',
        'memberships.Occupation',
        'memberships.Picture',
        'memberships.IdentificationId',
        'memberships.ResidanceId',
        'memberships.EmergencyName',
        'memberships.EmergencyMobile',
        'memberships.EmergencyLocation',
        'memberships.LoyalityStatus',
        'memberships.DateOfJoining',
        'statuses.StatusName',
        'memberships.Status'
      )
      ->orderBy('memberships.id', 'DESC');

    return DataTables::of($query)
      // Combine Mobile + phone into one searchable column
      ->addColumn('mobile_combined', function ($row) {
        $primary = $row->Mobile ?? '';
        $secondary = $row->phone ?? '';
        return trim($primary . ' ' . $secondary); // plain text for search/sort
      })
      ->rawColumns(['mobile_combined'])
      ->filter(function ($query) use ($request) {
        if ($search = $request->get('search')['value'] ?? null) {
          $query->where(function ($q) use ($search) {
            $q->where('memberships.Name', 'like', "%{$search}%")
              ->orWhere('memberships.MemberId', 'like', "%{$search}%")
              ->orWhereRaw("CONCAT_WS(' ', memberships.Mobile, memberships.phone) LIKE ?", ["%{$search}%"])
              ->orWhere('memberships.Status', 'like', "%{$search}%")
              ->orWhere('memberships.Gender', 'like', "%{$search}%")
              ->orWhere('memberships.LoyalityStatus', 'like', "%{$search}%")
              ->orWhere('modules.name', 'like', "%{$search}%")
              ->orWhere('memberships.age', 'like', "%{$search}%");
          });
        }

        $genderValues = array_values(array_filter(array_map(
          fn($v) => strtolower(trim($v)),
          explode(',', (string) $request->get('filter_gender', ''))
        )));
        if (!empty($genderValues)) {
          $placeholders = implode(',', array_fill(0, count($genderValues), '?'));
          $query->whereRaw(
            "LOWER(TRIM(COALESCE(memberships.Gender, ''))) IN ({$placeholders})",
            $genderValues
          );
        }

        $loyaltyValues = array_values(array_filter(array_map(
          fn($v) => strtolower(trim($v)),
          explode(',', (string) $request->get('filter_loyalty', ''))
        )));
        if (!empty($loyaltyValues)) {
          $placeholders = implode(',', array_fill(0, count($loyaltyValues), '?'));
          $query->whereRaw(
            "LOWER(TRIM(COALESCE(memberships.LoyalityStatus, ''))) IN ({$placeholders})",
            $loyaltyValues
          );
        }

        $statusValues = array_values(array_filter(array_map(
          fn($v) => strtolower(trim($v)),
          explode(',', (string) $request->get('filter_status', ''))
        )));
        if (!empty($statusValues)) {
          $placeholders = implode(',', array_fill(0, count($statusValues), '?'));
          $query->where(function ($q) use ($placeholders, $statusValues) {
            $q->whereRaw(
              "LOWER(TRIM(COALESCE(statuses.StatusName, ''))) IN ({$placeholders})",
              $statusValues
            )
            // fallback for installations where status is stored directly on memberships.Status
            ->orWhereRaw(
              "LOWER(TRIM(COALESCE(memberships.Status, ''))) IN ({$placeholders})",
              $statusValues
            );
          });
        }

        $ageExpr = "COALESCE(memberships.age, TIMESTAMPDIFF(YEAR, memberships.DOB, CURDATE()))";
        $ageMin = $request->get('filter_age_min');
        $ageMax = $request->get('filter_age_max');

        if ($ageMin !== null && $ageMin !== '' && is_numeric($ageMin)) {
          $query->whereRaw("{$ageExpr} >= ?", [(int) $ageMin]);
        }

        if ($ageMax !== null && $ageMax !== '' && is_numeric($ageMax)) {
          $query->whereRaw("{$ageExpr} <= ?", [(int) $ageMax]);
        }
      })
      ->orderColumns([], true) // allow ascending/descending sorting safely
      ->addIndexColumn()
      ->toJson();
  }
  public function spa_client_show($id)
  {
    $clients = DB::table('memberships')
      ->join('cities', 'memberships.cities_id', '=', 'cities.id')
      ->join('subcities', 'memberships.subcities_id', '=', 'subcities.id')
      // ->leftJoin('statuses', 'memberships.Status', '=', 'statuses.id')
      ->select(
        'memberships.cities_id',
        'memberships.subcities_id',
        'memberships.name_title as title',
        'memberships.id',
        DB::raw("CONCAT(memberships.Name, ' ', memberships.MemberId) as full_name"),
        'cities.city_name as city_name',
        'subcities.subcity_name as subcity_name',
        // 'memberships.Name as full_name',
        'memberships.MemberId',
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
        // 'statuses.StatusName',
        'memberships.Status'
      )
      ->where('memberships.id', $id)
      ->first();

    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.FullName as user')
      ->orderBy('actions.id', 'desc')
      ->where('pagename', 'Client')
      ->where('pageid', $id)
      ->get();

    return response()->json([
      'data' => $clients,
      'actions' => $actions,
    ]);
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
        'memberships.id as client_id',
        'clients_modules.id as client_module_id', // this is the correct property
        DB::raw("CONCAT(memberships.first_name, ' ', memberships.middle_name) as full_name"),
        'statuses.StatusName as StatusName',
        'clients_modules.start_date as registration_date'
      )
      ->where('clients_modules.memberships_id', $id)
      ->orderBy('modules.name', 'asc')
      ->get();

    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.FullName as user')
      ->where('pagename', 'Recreation', 'users.FullName as user')
      ->where('pageid', $id)
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json(['module' => $module, 'actions' => $actions]); // only this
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
  //  Create quesion
  public function store_questions(Request $request)
  {
    // Validate the request
    $validated = $request->validate([
      'title' => [
        'required',
        'string',
        'max:255',
        'unique:concet_spas,title', // Ensure uniqueness in concet_spas table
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
      'question_language' => 'required',
      'questions' => 'required|array',
      'question_status' => 'required',
      // target_id is the picked category/service's own id (previously
      // sent under the confusingly-named "service_type" key, colliding
      // with the column that's actually meant to hold spa/salon/gym/
      // clinic) — consent_service_type is that real type value, from the
      // Type dropdown added alongside Category/Service.
      'target_id' => 'required|integer',
      'consent_service_type' => 'required|in:spa,salon,gym,clinic',
      'questions.*.question' => 'required|string',
      'questions.*.required' => 'required|in:yes,no',
      'questions.*.status' => 'required',
      'questions.*.type' => 'required|in:radio,checkbox,text',
      'questions.*.options' => 'sometimes|array',
      'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
      'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:optional,required,none',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Created';
    try {
      // Create the main SPA
      $spa = concet_spa::create([
        'language' => $validated['question_language'],
        'title' => $validated['title'],
        'description' => $validated['description'],
        'categories_id' => $request->selectionType === 'category' ? $validated['target_id'] : null,
        'services_id' => $request->selectionType === 'service' ? $validated['target_id'] : null,
        // Real type (spa/salon/gym/clinic) now — this used to hold
        // selectionType ("service"/"category"), which was both mislabeled
        // and redundant (already derivable from which of categories_id/
        // services_id is set).
        'service_type' => $validated['consent_service_type'],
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
              'required' => $optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0),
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
      'options.*.status' => 'nullable|integer',
      'options.*.id' => 'nullable|integer',
      'options.*.name' => 'required_if:type,radio,checkbox|string',
      'options.*.required' => 'required_if:type,radio,checkbox|in:optional,required,none',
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
          // ->where('statuses_id', 9) // Only consider active options
          ->get()
          ->keyBy('id');

        foreach ($validated['options'] as $optionData) {
          if (!empty($optionData['id'])) {
            // UPDATE existing option
            if ($existingOptions->has($optionData['id'])) {
              $option = $existingOptions->get($optionData['id']);

              $option->update([
                'name' => $optionData['name'],
                'required' => $optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0),
                'statuses_id' =>
                  $question->statuses_id == 9 || $question->statuses_id == 10 ? $question->statuses_id : 9,
                'statuses_id' => $optionData['status'],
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
              'required' => $optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0),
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
          // concet_spa_questions_options::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
          try {
            concet_spa_questions_options::whereIn('id', $optionsToDisable)->delete();
          } catch (\Exception $e) {
            concet_spa_questions_options::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]);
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
  public function concent_update(Request $request)
  {
    // Validate the request
    $validated = $request->validate([
      'id' => 'required|integer',
      'title' => [
        'required',
        'string',
        'max:255',
        // 'unique:concet_spas,id,' . $request->id,
        Rule::unique('concet_spas', 'title')->ignore($request->id),

        // Ensure uniqueness in concet_spas table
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
      'description' => 'required|string',
      'service_type' => 'required|string',
      'questions' => 'required|array',
      'questions.*.id' => 'nullable|integer',
      'status' => 'required',
      'language' => 'required',
      'questions.*.question' => 'required|string',
      'questions.*.required' => 'required|in:yes,no',
      'questions.*.status' => 'nullable|in:9,10',
      'questions.*.type' => 'required|in:radio,checkbox,text',
      'questions.*.options' => 'sometimes|array',
      'questions.*.options.*.id' => 'nullable|integer',
      'questions.*.options.*.status' => 'nullable|in:9,10',
      'questions.*.options.*.name' => 'required_if:questions.*.type,radio,checkbox|string',
      'questions.*.options.*.required' => 'required_if:questions.*.type,radio,checkbox|in:optional,required,none',
    ]);

    $user = auth()->user();
    $userId = $user ? $user->id : null;
    $action = 'Edited';

    DB::beginTransaction();
    try {
      // Update the main consent form
      $spa = concet_spa::findOrFail($validated['id']);
      $spa->update([
        'categories_id' => $request->selectionType === 'category' ? $validated['service_type'] : null,
        'services_id' => $request->selectionType === 'service' ? $validated['service_type'] : null,
        'service_type' => $request->selectionType,
        'title' => $validated['title'],
        'description' => $validated['description'],
        'statuses_id' => $validated['status'], // Default active status
        'language' => $validated['language'],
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
      $activeExistingQuestions = $allExistingQuestions;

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

          // if ($hasAnswer) {
          //   Log::info("Skipped updating question ID $questionId because it has existing answers.");
          //   continue; // <-- this is the key fix
          // }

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
                'required' => $optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0),
                'statuses_id' => $optionData['status'], // Ensure it's active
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
                'required' => $optionData['required'] === 'required' ? 1 : ($optionData['required'] === 'none' ? 2 : 0),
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
            try {
              concet_spa_questions_options::whereIn('id', $optionsToDisable)->delete();
            } catch (\Exception $e) {
              concet_spa_questions_options::whereIn('id', $optionsToDisable)->update(['statuses_id' => 10]); // Disabled status
            }
          }
        }
      }

      // Only disable questions that were previously ACTIVE and not in current request
      $questionsToDisable = $activeExistingQuestions->keys()->diff($currentQuestionIds);
      // if ($questionsToDisable->isNotEmpty()) {
      //   concet_spa_questions::whereIn('id', $questionsToDisable)->update(['statuses_id' => 10]); // Disabled status

      //   // Also disable their options
      //   concet_spa_questions_options::whereIn('concet_spa_questions_id', $questionsToDisable)->update([
      //     'statuses_id' => 10,
      //   ]); // Disabled status
      // }

      // if ($questionsToDisable->isNotEmpty()) {
      //   // Also delete their options
      //   concet_spa_questions_options::whereIn('concet_spa_questions_id', $questionsToDisable)->delete(); // Delete the options
      //   concet_spa_questions::whereIn('id', $questionsToDisable)->delete(); // Delete the questions
      // }

      if ($questionsToDisable->isNotEmpty()) {
        try {
          // Attempt to delete options
          concet_spa_questions_options::whereIn('concet_spa_questions_id', $questionsToDisable)->delete();
        } catch (\Exception $e) {
          // If deletion fails, update statuses_id to 10
          concet_spa_questions_options::whereIn('concet_spa_questions_id', $questionsToDisable)->update([
            'statuses_id' => 10,
          ]);
        }

        try {
          // Attempt to delete questions
          concet_spa_questions::whereIn('id', $questionsToDisable)->delete();
        } catch (\Exception $e) {
          // If deletion fails, update statuses_id to 10
          concet_spa_questions::whereIn('id', $questionsToDisable)->update(['statuses_id' => 10]);
        }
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
    $caseStatement = 'CASE concet_spas.language ';
    $languages = config('spa.languages_spa');
    foreach ($languages as $key => $value) {
      $caseStatement .= "WHEN $key THEN '$value' ";
    }
    $caseStatement .= "ELSE 'Unknown' END";

    $concent = DB::table('concet_spas')
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->leftJoin('categories', 'concet_spas.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('services', 'concet_spas.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
      ->join('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->select(
        'categories.name as category_name',
        'services.ServiceName as service_name',
        'concet_spas.id',
        DB::raw($caseStatement . ' as language'),
        'concet_spas.title',
        'concet_spas.description',
        'concet_spas.remark',
        // 'concet_spas.service_type',
        'users.FullName as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        DB::raw(
          '(SELECT COUNT(*) FROM concet_spa_questions WHERE concet_spa_questions.concet_spas_id = concet_spas.id) as num_question'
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
      ->orderBy('concet_spas.id', 'desc')
      ->get();

    return DataTables::of($concent)
      ->addIndexColumn()
      ->toJson();
  }
  public function concent_show_single($id)
  {
    $caseStatement = 'CASE concet_spas.language ';
    $languages = config('spa.languages_spa');
    foreach ($languages as $key => $value) {
      $caseStatement .= "WHEN $key THEN '$value' ";
    }
    $caseStatement .= "ELSE 'Unknown' END";

    $concent_partent = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('categories', 'concet_spas.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('services', 'concet_spas.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
      ->leftJoin('users', 'concet_spas.users_id', '=', 'users.id')
      ->select(
        'concet_spas.id',
        DB::raw($caseStatement . ' as language'),
        'concet_spas.title',
        'concet_spas.description',
        'statuses.StatusName as status',
        'concet_spas.created_at',
        'concet_spas.updated_at',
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
      ->where('concet_spas.id', $id)
      ->first();

    $concent_question = DB::table('concet_spa_questions')
      ->leftJoin('users', 'concet_spa_questions.users_id', '=', 'users.id')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->join('statuses', 'concet_spa_questions.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spas.title',
        'concet_spas.statuses_id',
        'concet_spas.description',
        'concet_spa_questions.id',
        'concet_spa_questions.question',
        'concet_spa_questions.required',
        'concet_spa_questions.type',
        'users.FullName as username',
        'statuses.StatusName as status',
        DB::raw('(
          SELECT COUNT(*)
          FROM concet_spa_questions_options
          WHERE concet_spa_questions_options.concet_spa_questions_id = concet_spa_questions.id
        ) as num_options')
      )
      ->where('concet_spa_questions.concet_spas_id', $id)
      // ->orderBy('concet_spa_questions.id', 'desc')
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
        'concet_spas.language',
        'concet_spas.title',
        'concet_spas.service_type',
        'concet_spas.categories_id',
        'concet_spas.services_id',
        'concet_spas.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        'users.FullName as create_by'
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
        DB::raw("CASE WHEN concet_spa_questions.required = 1 THEN 'yes' ELSE 'no' END as required"),
        'concet_spa_questions.type',
        'users.FullName as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        DB::raw('(
                  SELECT COUNT(*)
                  FROM concet_spa_questions_options
                  WHERE concet_spa_questions_options.concet_spa_questions_id = concet_spa_questions.id
              ) as num_options')
      )
      ->where('concet_spa_questions.concet_spas_id', $id)
      // ->orderBy('concet_spa_questions.id', 'desc')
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
        // 'concet_spa_questions_options.required',
        // DB::raw("
        //       CASE
        //           WHEN concet_spa_questions_options.required = 1 THEN 'required'
        //           WHEN concet_spa_questions_options.required = 2 THEN 'none'
        //           ELSE 'optional'
        //       END as required
        //   "),
        DB::raw("
              CASE
                  WHEN concet_spa_questions_options.required = 1 THEN 'required'
                  WHEN concet_spa_questions_options.required = 2 THEN 'none'
                  ELSE 'optional'
              END as required
          "),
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
      ->leftJoin('users', 'client_concents.users_id', '=', 'users.id')
      ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
      ->leftJoin('categories', 'client_concents.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('services', 'client_concents.services_id', '=', 'services.id') // Changed to leftJoin to handle NULL services
      ->select(
        'client_concents.id',
        DB::raw('COALESCE(client_concents.categories_id, 0) as categories_id'),
        DB::raw('COALESCE(client_concents.services_id, 0) as services_id'),
        'client_concents.mode',
        'client_concents.service_type as type',
        DB::raw("CASE WHEN client_concents.agree = 1 THEN 'Agreed' ELSE 'Not Agreed' END as agree_status"),
        'client_concents.concent_id',
        'client_concents.created_at',
        DB::raw("
          CASE
              WHEN categories.name IS NULL AND services.ServiceName IS NULL
                  THEN 'n/a'
              WHEN categories.name IS NULL
                  THEN services.ServiceName
              WHEN services.ServiceName IS NULL
                  THEN categories.name
              ELSE CONCAT('category(', categories.name, '), service(', services.ServiceName, ')')
          END as service_type
        "),
        'statuses.StatusName as status',
        DB::raw("CASE
                WHEN client_concents.mode = 'self'
                THEN 'Self'
                ELSE COALESCE(users.FullName, 'N/A')
             END as enchoded_by")
        // DB::raw('COUNT(concet_spa_details.id) as details_count')
      )
      // ->where('client_concents.statuses_id', 11)
      ->where('client_concents.memberships_id', $id)
      ->orderBy('client_concents.id', 'desc')
      ->get();

    return DataTables::of($client_consent)
      ->addIndexColumn()
      ->toJson();
  }

  public function client_concent_form_info($id, $mode, $category, $service)
  {
    $query = DB::table('client_concents')
      ->join('statuses', 'client_concents.statuses_id', '=', 'statuses.id')
      ->join('memberships', 'client_concents.memberships_id', '=', 'memberships.id')
      ->join('concet_spas', function ($join) use ($category, $service) {
        if ($category == 0) {
          $join->on('client_concents.services_id', '=', 'concet_spas.services_id');
        } elseif ($service == 0) {
          $join->on('client_concents.categories_id', '=', 'concet_spas.categories_id');
        } else {
          $join
            ->on('client_concents.categories_id', '=', 'concet_spas.categories_id')
            ->on('client_concents.services_id', '=', 'concet_spas.services_id');
        }
      })
      ->join('concet_spa_questions', 'concet_spas.id', '=', 'concet_spa_questions.concet_spas_id')
      ->leftJoin('client_concent_answers', function ($join) {
        $join
          ->on('client_concent_answers.client_concents_id', '=', 'client_concents.id')
          ->on('client_concent_answers.concet_spa_questions_id', '=', 'concet_spa_questions.id');
      })
      ->leftJoin(
        'concet_spa_questions_options',
        'client_concent_answers.concet_spa_questions_options_id',
        '=',
        'concet_spa_questions_options.id'
      )
      ->select(
        'client_concents.id',
        'client_concents.signature',
        'client_concents.agree_representative',
        'client_concents.concent_id',
        'client_concents.created_at',
        'client_concents.agree', // <--- Include agree
        'client_concents.remark as spa_remark', // <--- SPA representative
        'concet_spa_questions.question',
        'concet_spa_questions.id as question_id',
        'client_concent_answers.text_answer',
        'client_concent_answers.descripiton as answer_description',
        'client_concent_answers.remark as answer_remark',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.id as option_id',
        'concet_spa_questions_options.type as option_type',
        'concet_spa_questions.statuses_id as question_status_id',
        DB::raw(
          "CASE WHEN concet_spa_questions.required = 1 THEN 'required' ELSE 'optional' END as questions_requreid"
        ),
        // DB::raw(
        //   "CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as option_required"
        // ),

        'concet_spas.title as spa_title',
        'concet_spas.id as spa_id',
        'concet_spas.description as spa_description',
        'concet_spas.service_type',
        'memberships.LoyalityStatus as service',
        'statuses.StatusName as status'
      )
      // ->where('client_concents.statuses_id', 11)
      // ->where('concet_spa_questions.statuses_id', 11)

      ->where('client_concents.mode', $mode)
      ->where('client_concents.id', $id);

    // Conditional filters
    if ($category == 0) {
      $query->where('client_concents.services_id', $service);
    } elseif ($service == 0) {
      $query->where('client_concents.categories_id', $category);
    } else {
      $query->where('client_concents.categories_id', $category)->where('client_concents.services_id', $service);
    }

    $client_consent = $query->get();

    // Fetch all possible options
    $all_options = DB::table('concet_spa_questions')
      ->join(
        'concet_spa_questions_options',
        'concet_spa_questions.id',
        '=',
        'concet_spa_questions_options.concet_spa_questions_id'
      )
      ->select(
        'concet_spa_questions.id as question_id',
        'concet_spa_questions_options.id as option_id',
        'concet_spa_questions_options.name as option_name',
        'concet_spa_questions_options.type as option_type',
        DB::raw(
          "CASE
            WHEN concet_spa_questions_options.required = 1 THEN 'required'
                  WHEN concet_spa_questions_options.required = 2 THEN 'none'
                  ELSE 'optional'
              END as option_required"
        )
      )
      ->whereIn('concet_spa_questions.id', $client_consent->pluck('question_id')->unique())
      ->get()
      ->groupBy('question_id');

    // Structure data
    $structuredData = [];
    foreach ($client_consent as $item) {
      if (!isset($structuredData[$item->spa_id])) {
        $structuredData[$item->spa_id] = [
          'spa_title' => $item->spa_title,
          'spa_description' => $item->spa_description,

          'service' => $item->service,
          'service_type' => $item->service_type,
          'spa_remark' => $item->spa_remark, // representative info
          'questions' => [],
        ];
      }

      if (!isset($structuredData[$item->spa_id]['questions'][$item->question_id])) {
        $structuredData[$item->spa_id]['questions'][$item->question_id] = [
          'question' => $item->question,
          'text_answer' => $item->text_answer,
          'answer_description' => $item->answer_description,
          'question_status_id' => $item->question_status_id,
          'required' => $item->questions_requreid,
          'has_options' => isset($all_options[$item->question_id]),
          'options' => [],
        ];

        if (isset($all_options[$item->question_id])) {
          foreach ($all_options[$item->question_id] as $option) {
            $structuredData[$item->spa_id]['questions'][$item->question_id]['options'][] = [
              'name' => $option->option_name,
              'id' => $option->option_id,
              'option_required' => $option->option_required,
              'selected' => false,
              'answer_description' => null,
              'answer_remark' => null,
              'type' => $option->option_type,
            ];
          }
        }
      }

      // Mark selected options
      if (isset($item->option_id)) {
        foreach ($structuredData[$item->spa_id]['questions'][$item->question_id]['options'] as &$option) {
          if ($option['id'] == $item->option_id) {
            $option['selected'] = true;
            $option['answer_description'] = $item->answer_description;
            $option['answer_remark'] = $item->answer_remark;
          }
        }
        unset($option);
      }
    }

    // Consent info
    $consent_info = [
      'concent_id' => null,
      'created_at' => null,
      'status' => null,
      'agree' => 0, // default
    ];
    $actions = null;
    if ($client_consent->isNotEmpty()) {
      $first = $client_consent->first();
      $actions = DB::table('actions')
        ->leftJoin('users', 'actions.user_id', '=', 'users.id')
        ->select('actions.action', 'actions.time', 'actions.reason', 'users.FullName as user')
        ->orderBy('actions.id', 'desc')
        ->where('pagename', 'concent client')
        ->where('pageid', $id)
        ->get();
      $consent_info = [
        'concent_id' => $first->concent_id,
        'signature' => $first->signature,
        'created_at' => $first->created_at,
        'status' => $first->status,
        'agree' => $first->agree ?? 0, // 1 = agreed, 0 = not agreed
        'spa_representative' => $first->spa_remark ?? null, // pass spa_remark for representative
        'agree_representative_prefer' => (int) ($first->agree_representative ?? 0),
      ];
    }
    $terms = DB::table('terms_and_condtions')
      ->where('statuses_id', 9)
      ->pluck('name'); // just get names

    return response()->json([
      'data' => array_values($structuredData),
      'consent_info' => $consent_info,
      'terms' => $terms,
      'actions' => $actions,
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
        'users.FullName as username',
        'statuses.StatusName as status'
      )
      ->where('concet_spa_details.concet_spas_id', $id)
      ->orderBy('concet_spa_details.id', 'desc')
      ->get();

    return response()->json([
      'data' => $concent,
    ]);
  }

  // public function consent_store(Request $request)
  // {
  //   // dd($request);
  //   DB::beginTransaction();
  //   try {
  //     $user = auth()->user();
  //     $userId = $user ? $user->id : null;

  //     // Validate required fields
  //     if (empty($request->client_id_concent)) {
  //       return response()->json(
  //         [
  //           'success' => false,
  //           'message' => 'Client ID is required',
  //         ],
  //         400
  //       );
  //     }

  //     $cocnete_que = DB::table('concet_client_lists')
  //       ->where([['id', '=', $request->concet_id_client]])
  //       ->select('concet_client_lists.id')
  //       ->first();

  //     if ($cocnete_que) {
  //       DB::table('concet_client_lists')
  //         ->where('id', $cocnete_que->id)
  //         ->update([
  //           'statuses_id' => 10,
  //           'updated_at' => now(),
  //         ]);
  //     } else {
  //       return response()->json(['error' => 0], 404);
  //     }

  //     $concentId = now()->format('Y-m');
  //     $fileName = null;

  //     if ($request->filled('signature_data')) {
  //       $signatureData = $request->input('signature_data');
  //       $folderPath = public_path('concet_signature/uploads/spa/');
  //       if (!file_exists($folderPath)) {
  //         mkdir($folderPath, 0755, true);
  //       }

  //       $image_parts = explode(';base64,', $signatureData);
  //       $image_base64 = base64_decode($image_parts[1]);
  //       $fileName = 'signature_' . uniqid() . '.png';
  //       $filePath = $folderPath . $fileName;

  //       file_put_contents($filePath, $image_base64);
  //     }

  //     // Create main consent record
  //     $clientConcentId = DB::table('client_concents')->insertGetId([
  //       'concent_id' => $concentId,
  //       'mode' => $request->clientservice,
  //       'agree' => $request->spaConsentCheck === 'on' ? 1 : 0,
  //       'categories_id' => $request->category_id_catagory,
  //       'services_id' => $request->service_id_service,
  //       'service_type' =>
  //         $request->category_id_catagory !== null
  //           ? 'category'
  //           : ($request->service_id_service !== null
  //             ? 'service'
  //             : null),
  //       'mode' => $request->client_mode,
  //       'memberships_id' => $request->client_id_concent,
  //       'signature' => $fileName ? 'uploads/signatures/' . $fileName : null,
  //       'statuses_id' => 11,
  //       'users_id' => $userId,
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);

  //     // Process all responses from the details array
  //     $details = $request->input('details', []);

  //     foreach ($details as $spaTitle => $questions) {
  //       foreach ($questions as $qIndex => $value) {
  //         // Skip description fields (they have '_desc' suffix)
  //         if (str_ends_with($qIndex, '_desc')) {
  //           continue;
  //         }

  //         // Get the question ID
  //         $questionId = $this->getQuestionId($spaTitle, $qIndex);
  //         if (!$questionId) {
  //           Log::error("Question not found for spa: $spaTitle, index: $qIndex");
  //           continue;
  //         }

  //         // Handle array values (multiple selections)
  //         if (is_array($value)) {
  //           foreach ($value as $optionValue) {
  //             $description = $this->getDescription($details, $spaTitle, $qIndex, $optionValue);
  //             $this->saveAnswer($clientConcentId, $questionId, $optionValue, $userId, $description);
  //           }
  //         }
  //         // Handle single values
  //         else {
  //           $description = $this->getDescription($details, $spaTitle, $qIndex, $value);
  //           $this->saveAnswer($clientConcentId, $questionId, $value, $userId, $description);
  //         }
  //       }
  //     }

  //     DB::commit();

  //     return response()->json([
  //       'success' => true,
  //       'message' => 'Consent saved successfully',
  //       'concent_id' => $clientConcentId,
  //     ]);
  //   } catch (\Exception $e) {
  //     DB::rollBack();
  //     return response()->json(
  //       [
  //         'success' => false,
  //         'message' => 'Error saving consent: ' . $e->getMessage(),
  //         'trace' => config('app.debug') ? $e->getTrace() : null,
  //       ],
  //       500
  //     );
  //   }
  // }

  // private function getDescription($details, $spaTitle, $qIndex, $optionValue)
  // {
  //   $descKey = $qIndex . '_desc';

  //   if (isset($details[$spaTitle][$descKey][$optionValue])) {
  //     return $details[$spaTitle][$descKey][$optionValue];
  //   }

  //   return null;
  // }

  // private function saveAnswer($clientConcentId, $questionId, $value, $userId, $description = null)
  // {
  //   // Check if this is an option from predefined list
  //   $option = DB::table('concet_spa_questions_options')
  //     ->where('name', $value)
  //     ->where('concet_spa_questions_id', $questionId)
  //     ->first();

  //   // Insert the answer
  //   DB::table('client_concent_answers')->insert([
  //     'client_concents_id' => $clientConcentId,
  //     'text_answer' => $option ? null : $value, // Store in text_answer if not a predefined option
  //     'concet_spa_questions_id' => $questionId,
  //     'concet_spa_questions_options_id' => $option ? $option->id : null,
  //     'statuses_id' => 1,
  //     'users_id' => $userId,
  //     'descripiton' => $description,
  //     'created_at' => now(),
  //     'updated_at' => now(),
  //   ]);
  // }

  // private function getQuestionId($spaTitle, $questionIndex)
  // {
  //   // Replace underscores with spaces for titles like "Hydration_&_Aftercare"
  //   $spaTitle = str_replace('_', ' ', $spaTitle);

  //   return DB::table('concet_spa_questions')
  //     ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //     ->where('concet_spas.title', $spaTitle)
  //     ->orderBy('concet_spa_questions.id')
  //     ->skip($questionIndex)
  //     ->take(1)
  //     ->value('concet_spa_questions.id');
  // }

  // public function consent_store(Request $request)
  // {
  //   try {
  //     // Validate the request
  //     $validated = $request->validate([
  //       'client_id_concent' => 'required|exists:memberships,id',
  //       'collection_mode' => 'required|in:self,assisted,Staff',
  //       'type_sc' => 'required|in:Service,Category',
  //       'service' => 'nullable|exists:services,id',
  //       'category' => 'nullable|exists:categories,id',
  //       'spaConsentCheck' => 'required|accepted',
  //       'representativeCheck' => 'nullable|boolean',
  //       'representativeName' => 'nullable|string|max:255',
  //       'signature' => 'nullable|string|max:65535', // Match TEXT column
  //       'details_*' => 'nullable',
  //       'details_*_desc' => 'nullable|string',
  //     ]);

  //     // Check if user is authenticated

  //     // Process the signature
  //     $signature = $request->signature;
  //     if ($signature) {
  //       // Remove the data URI prefix (e.g., "data:image/png;base64,")
  //       $signature = preg_replace('#^data:image/\w+;base64,#i', '', $signature);
  //       // Decode the base64 string
  //       $signature = base64_decode($signature, true);
  //       if ($signature === false) {
  //         throw new \Exception('Invalid base64 signature data.');
  //       }
  //     }

  //     // Start a database transaction
  //     DB::beginTransaction();

  //     // Generate a unique consent ID
  //     $concent_id = 'CON-' . date('Ymd') . '-' . Str::random(6);
  //     $user = auth()->user();
  //     $userId = $user ? $user->id : null;
  //     // Insert into client_concents table
  //     $clientConcentId = DB::table('client_concents')->insertGetId([
  //       'concent_id' => $concent_id,
  //       // 'concet_client_lists_id' => $request->client_id_concent,
  //       'memberships_id' => $request->client_id_concent, // Use form input or null
  //       'services_id' => $request->type_sc === 'Service' ? $request->service : null,
  //       'categories_id' => $request->type_sc === 'Category' ? $request->category : null,
  //       'service_type' => $request->type_sc,
  //       'mode' => $request->collection_mode,
  //       'agree' => $request->spaConsentCheck ? 1 : 0,
  //       // 'signature' => $signature, // Store decoded binary data
  //       // 'browser' => $request->header('User-Agent'),
  //       'statuses_id' => 1, // Adjust based on your status logic
  //       // 'users_id' => $userId,
  //       'remark' => $request->representativeCheck ? 'Signed by representative: ' . $request->representativeName : null,
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);

  //     // Process dynamic question answers
  //     foreach ($request->all() as $key => $value) {
  //       if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
  //         $title = $matches[1];
  //         $questionIndex = $matches[2];

  //         // Find the corresponding question
  //         $question = DB::table('concet_spa_questions')
  //           ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //           ->where('concet_spas.title', $title)
  //           ->where('concet_spa_questions.id', $questionIndex)
  //           ->select('concet_spa_questions.*')
  //           ->first();

  //         if (!$question) {
  //           \Log::warning("Question not found for title: {$title}, index: {$questionIndex}");
  //           continue; // Skip if question not found
  //         }

  //         if ($question->type === 'checkbox' || $question->type === 'radio') {
  //           if (is_array($value)) {
  //             // Checkbox: multiple values
  //             foreach ($value as $optionName) {
  //               $option = DB::table('concet_spa_questions_options')
  //                 ->where('concet_spa_questions_id', $question->id)
  //                 ->where('name', $optionName)
  //                 ->first();

  //               if ($option) {
  //                 DB::table('client_concent_answers')->insert([
  //                   'client_concents_id' => $clientConcentId,
  //                   'concet_spa_questions_id' => $question->id,
  //                   'concet_spa_questions_options_id' => $option->id,
  //                   'text_answer' => $optionName,
  //                   'descripiton' => $request->input("details_{$title}_{$questionIndex}_desc"),
  //                   'statuses_id' => 1,
  //                   'users_id' => Auth::id(),
  //                   'remark' => null,
  //                   'created_at' => now(),
  //                   'updated_at' => now(),
  //                 ]);
  //               }
  //             }
  //           } else {
  //             // Radio: single value
  //             $option = DB::table('concet_spa_questions_options')
  //               ->where('concet_spa_questions_id', $question->id)
  //               ->where('name', $value)
  //               ->first();

  //             if ($option) {
  //               DB::table('client_concent_answers')->insert([
  //                 'client_concents_id' => $clientConcentId,
  //                 'concet_spa_questions_id' => $question->id,
  //                 'concet_spa_questions_options_id' => $option->id,
  //                 'text_answer' => $value,
  //                 'descripiton' => $request->input("details_{$title}_{$questionIndex}_desc"),
  //                 'statuses_id' => 1,
  //                 'users_id' => Auth::id(),
  //                 'remark' => null,
  //                 'created_at' => now(),
  //                 'updated_at' => now(),
  //               ]);
  //             }
  //           }
  //         } else {
  //           // Textarea or other types
  //           DB::table('client_concent_answers')->insert([
  //             'client_concents_id' => $clientConcentId,
  //             'concet_spa_questions_id' => $question->id,
  //             'concet_spa_questions_options_id' => null,
  //             'text_answer' => $value,
  //             'descripiton' => null,
  //             'statuses_id' => 1,
  //             'users_id' => Auth::id(),
  //             'remark' => null,
  //             'created_at' => now(),
  //             'updated_at' => now(),
  //           ]);
  //         }
  //       }
  //     }

  //     // Commit the transaction
  //     DB::commit();

  //     return response()->json(
  //       [
  //         'success' => true,
  //         'message' => 'Consent saved successfully!',
  //       ],
  //       200
  //     );
  //   } catch (\Exception $e) {
  //     // Rollback transaction on error
  //     DB::rollBack();

  //     return response()->json(
  //       [
  //         'success' => false,
  //         'message' => 'An error occurred: ' . $e->getMessage(),
  //       ],
  //       500
  //     );
  //   }
  // }

  // public function consent_store(Request $request)
  // {
  //   try {
  //     // Validate the request
  //     $validated = $request->validate([
  //       'client_id_concent' => 'required|exists:memberships,id',
  //       'collection_mode' => 'required|in:self,assisted,Staff',
  //       'type_sc' => 'required|in:Service,Category',
  //       'service' => 'nullable|exists:services,id',
  //       'category' => 'nullable|exists:categories,id',
  //       'spaConsentCheck' => 'required|accepted',
  //       'representativeCheck' => 'nullable|boolean',
  //       'representativeName' => 'nullable|string|max:255',
  //       'signature' => 'nullable|string|max:65535',
  //       'details_*' => 'nullable',
  //       'details_*_desc_*' => 'nullable|string',
  //       'details_*_option_*' => 'nullable|string',
  //     ]);

  //     // Fetch required questions
  //     $requiredQuestions = DB::table('concet_spa_questions')
  //       ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //       ->where('concet_spa_questions.required', 1)
  //       ->select(
  //         'concet_spa_questions.id',
  //         'concet_spas.title',
  //         'concet_spa_questions.type',
  //         'concet_spa_questions.question'
  //       )
  //       ->get()
  //       ->groupBy('title');

  //     // Validate required questions
  //     $errors = [];
  //     foreach ($requiredQuestions as $title => $questions) {
  //       $slugTitle = Str::slug($title, '_');
  //       foreach ($questions as $index => $question) {
  //         $fieldName = "details_{$slugTitle}_{$index}";
  //         if ($question->type === 'radio') {
  //           if (!$request->has($fieldName) || empty($request->input($fieldName))) {
  //             $errors[$fieldName] = "Please select an option for '{$question->question}' under '{$title}'.";
  //           }
  //         } elseif ($question->type === 'checkbox') {
  //           if (!$request->has($fieldName) || empty($request->input($fieldName))) {
  //             $errors[$fieldName] = "Please select at least one option for '{$question->question}' under '{$title}'.";
  //           }
  //         } else {
  //           if (!$request->has($fieldName) || $request->input($fieldName) === '') {
  //             $errors[$fieldName] = "Please provide a response for '{$question->question}' under '{$title}'.";
  //           }
  //         }
  //       }
  //     }

  //     if (!empty($errors)) {
  //       return response()->json(
  //         [
  //           'success' => false,
  //           'message' => 'Validation failed.',
  //           'errors' => $errors,
  //         ],
  //         422
  //       );
  //     }

  //     // Process the signature
  //     $fileName = null;
  //     if ($request->filled('signature')) {
  //       $signatureData = $request->input('signature');
  //       $folderPath = public_path('concet_signature/uploads/spa/');
  //       if (!file_exists($folderPath)) {
  //         mkdir($folderPath, 0755, true);
  //       }

  //       $image_parts = explode(';base64,', $signatureData);
  //       $image_base64 = base64_decode($image_parts[1]);
  //       $fileName = 'signature_' . uniqid() . '.png';
  //       $filePath = $folderPath . $fileName;

  //       file_put_contents($filePath, $image_base64);
  //     }

  //     // Start a database transaction
  //     DB::beginTransaction();

  //     // Generate a unique consent ID
  //     $concent_id = 'CON-' . date('Ymd') . '-' . Str::random(6);
  //     $userId = auth()->id();

  //     // Insert into client_concents table
  //     $clientConcentId = DB::table('client_concents')->insertGetId([
  //       'concent_id' => $concent_id,
  //       'memberships_id' => $request->client_id_concent,
  //       'services_id' => $request->type_sc === 'Service' ? $request->service : null,
  //       'categories_id' => $request->type_sc === 'Category' ? $request->category : null,
  //       'service_type' => $request->type_sc,
  //       'signature' => $fileName ? 'concet_signature/uploads/spa/' . $fileName : null,
  //       'mode' => $request->collection_mode,
  //       'agree' => $request->spaConsentCheck ? 1 : 0,
  //       'statuses_id' => 11,
  //       'remark' => $request->representativeCheck ? 'Signed by representative: ' . $request->representativeName : null,
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);

  //     // Fetch questions grouped by spa title
  //     $spaQuestions = DB::table('concet_spa_questions')
  //       ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //       ->select('concet_spa_questions.id', 'concet_spa_questions.type', 'concet_spas.title')
  //       ->orderBy('concet_spa_questions.id')
  //       ->get()
  //       ->groupBy('title');

  //     \Log::info('Available spa titles: ' . json_encode($spaQuestions->keys()->toArray()));

  //     // Process dynamic question answers
  //     foreach ($request->all() as $key => $value) {
  //       if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
  //         $title = $matches[1];
  //         $questionIndex = (int) $matches[2];

  //         // Normalize title to handle spaces/underscores
  //         $normalizedTitle = str_replace('_', ' ', $title);

  //         // Get questions for this spa title
  //         $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
  //         if ($questions->isEmpty()) {
  //           \Log::warning("No questions found for spa title: {$title} (normalized: {$normalizedTitle})");
  //           continue;
  //         }

  //         // Map form index to question by position in ordered list
  //         $question = $questions[$questionIndex] ?? null;
  //         if (!$question) {
  //           \Log::warning(
  //             "Question not found for title: {$normalizedTitle}, index: {$questionIndex}, questions available: " .
  //               $questions->count()
  //           );
  //           continue;
  //         }

  //         if ($question->type === 'checkbox' || $question->type === 'radio') {
  //           $values = is_array($value) ? $value : [$value];
  //           $options = DB::table('concet_spa_questions_options')
  //             ->where('concet_spa_questions_id', $question->id)
  //             ->get()
  //             ->keyBy('name');

  //           foreach ($values as $optionName) {
  //             if (empty($optionName)) {
  //               \Log::debug("Skipping empty option for title: {$normalizedTitle}, index: {$questionIndex}");
  //               continue;
  //             }

  //             $option = $options[$optionName] ?? null;
  //             if (!$option) {
  //               \Log::warning("Option not found for question ID: {$question->id}, option: {$optionName}");
  //               continue;
  //             }

  //             // Find the description by matching the option name to its index
  //             $description = null;
  //             foreach ($request->all() as $descKey => $descValue) {
  //               if (preg_match("/^details_{$title}_{$questionIndex}_option_(\d+)$/", $descKey, $optionMatches)) {
  //                 $optionIndex = (int) $optionMatches[1];
  //                 if ($request->input("details_{$title}_{$questionIndex}_option_{$optionIndex}") === $optionName) {
  //                   $description = $request->input("details_{$title}_{$questionIndex}_desc_{$optionIndex}");
  //                   break;
  //                 }
  //               }
  //             }

  //             DB::table('client_concent_answers')->insert([
  //               'client_concents_id' => $clientConcentId,
  //               'concet_spa_questions_id' => $question->id,
  //               'concet_spa_questions_options_id' => $option->id,
  //               'text_answer' => null,
  //               'descripiton' => $description,
  //               'statuses_id' => 1,
  //               'users_id' => $userId,
  //               'remark' => null,
  //               'created_at' => now(),
  //               'updated_at' => now(),
  //             ]);
  //           }
  //         } else {
  //           // Textarea or other types
  //           $description = $request->input("details_{$title}_{$questionIndex}_desc_0");
  //           if ($value !== '') {
  //             // Only insert non-empty values
  //             DB::table('client_concent_answers')->insert([
  //               'client_concents_id' => $clientConcentId,
  //               'concet_spa_questions_id' => $question->id,
  //               'concet_spa_questions_options_id' => null,
  //               'text_answer' => $value,
  //               'descripiton' => $description,
  //               'statuses_id' => 1,
  //               'users_id' => $userId,
  //               'remark' => null,
  //               'created_at' => now(),
  //               'updated_at' => now(),
  //             ]);
  //           }
  //         }
  //       }
  //     }

  //     // Commit the transaction
  //     DB::commit();

  //     return response()->json(
  //       [
  //         'success' => true,
  //         'message' => 'Consent saved successfully!',
  //       ],
  //       200
  //     );
  //   } catch (\Illuminate\Validation\ValidationException $e) {
  //     return response()->json(
  //       [client_concent_form_info
  //         'success' => false,
  //         'message' => 'Validation failed.',
  //         'errors' => $e->errors(),
  //       ],
  //       422
  //     );
  //   } catch (\Exception $e) {
  //     // Rollback transaction on error
  //     DB::rollBack();

  //     return response()->json(
  //       [
  //         'success' => false,
  //         'message' => 'An error occurred: ' . $e->getMessage(),
  //       ],
  //       500
  //     );
  //   }
  // }

  //   public function consent_store(Request $request)
  //   {
  //       dd($request->all());
  //     try {
  //       // Validate the main request
  //       $validated = $request->validate([
  //         'client_id_concent' => 'required|exists:memberships,id',
  //         'collection_mode' => 'required|in:self,assisted,Staff',
  //         'type_sc' => 'required|in:Service,Category',
  //         'service' => 'nullable|exists:services,id',
  //         'category' => 'nullable|exists:categories,id',
  //         // 'spaConsentCheck' => 'required|accepted',
  //         // 'representativeCheck' => 'nullable|boolean',
  //         // 'representativeName' => 'nullable|string|max:255',
  //         'spaConsentCheck' => 'required|accepted',
  //         'representativeCheck' => 'sometimes|accepted',
  //         // 'representativeCheck_manual' => 'sometimes|accepted',
  //         'representativeCheck_manual' => 'required|boolean',
  //         'representativeName' => 'nullable|string|max:255',
  //         'signature' => 'nullable|string|max:65535',
  //       ]);

  //       // Process signature if provided
  //       $fileName = null;
  //       if ($request->filled('signature')) {
  //         $signatureData = $request->input('signature');
  //         $folderPath = public_path('concet_signature/uploads/spa/');
  //         if (!file_exists($folderPath)) {
  //           mkdir($folderPath, 0755, true);
  //         }

  //         $image_parts = explode(';base64,', $signatureData);
  //         $image_base64 = base64_decode($image_parts[1]);
  //         $fileName = 'signature_' . uniqid() . '.png';
  //         file_put_contents($folderPath . $fileName, $image_base64);
  //       }

  //       // Start transaction
  //       DB::beginTransaction();

  //       // Generate unique consent ID
  //       // $concent_id = 'CON-' . date('Ymd') . '-' . Str::random(6);

  //       $concent_id = null;
  //       $maxAttempts = 10;
  //       $attempt = 0;
  //       while ($attempt < $maxAttempts) {
  //          $randomNumber = rand(1000, 9999);
  //          $concent_id = "CLT {$randomNumber}";
  //          if (!Membership::where('MemberId', $concent_id)->exists()) {
  //           break;
  //          }
  //          $attempt++;
  //       }
  //       if ($attempt >= $maxAttempts) {
  //          return response()->json(['error' => 'Failed to generate a unique client number.'], 500);
  //       }
  //       $next = 1;
  //       $count = client_concent::all()->count();
  //       if ($count > 0) {
  //         $next = $count + 1;
  //       }
  //       $nextNum = client_concent::formatID($next);
  //       $concent_id =
  //         config('dn_constants.concent_id_prefix') . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');

  //       $userId = auth()->id();

  //       // Insert into client_concents
  //       $clientConcentId = DB::table('client_concents')->insertGetId([
  //         'concent_id' => $concent_id,
  //         'memberships_id' => $request->client_id_concent,
  //         'services_id' => $request->type_sc === 'Service' ? $request->service : null,
  //         'categories_id' => $request->type_sc === 'Category' ? $request->category : null,
  //         'service_type' => $request->type_sc,
  //         'signature' => $fileName ? 'concet_signature/uploads/spa/' . $fileName : null,
  //         'mode' => $request->collection_mode,
  //         'agree' => $request->spaConsentCheck ? 1 : 0,
  //         // 'agree_representative' => $request->representativeCheck_manual ? 1 : 0,
  //         //  'remark' => $request->representativeCheck ? 'Signed by representative: ' . $request->representativeName : null,
  //         // 'agree_representative' => $request->representativeCheck_manual ? 1 : 0,
  //         // 'agree_representative' => $request->has('representativeCheck_manual') ? 1 : 0,
  //         'agree_representative' => $request->representativeCheck_manual,
  //         'remark' => $request->has('representativeCheck')
  //           ? 'Signed by representative: ' . ($request->representativeName ?? 'N/A')
  //           : null,
  //         'users_id' => $userId,
  //         'statuses_id' => 11,
  //         'created_at' => now(),
  //         'updated_at' => now(),
  //       ]);

  //       // Fetch SPA questions filtered by service/category and group by normalized title
  //   $spaQuestions = DB::table('concet_spa_questions as q')
  //     ->join('concet_spas as s', 'q.concet_spas_id', '=', 's.id')
  //     ->select('q.id', 'q.type', 's.title', 'q.concet_spas_id')
  //     ->when($request->type_sc === 'Service', fn($q) => $q->where('s.services_id', $request->service))
  //     ->when($request->type_sc === 'Category', fn($q) => $q->where('s.categories_id', $request->category))
  //     ->orderBy('q.id', 'desc')  // Changed from 'asc' to 'desc'
  //     ->get()
  //     ->groupBy(fn($item) => Str::slug($item->title, '_'));

  //       // Process answers
  //       foreach ($request->all() as $key => $value) {
  //         if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
  //           $title = $matches[1];
  //           $questionIndex = (int) $matches[2];
  //           $normalizedTitle = Str::slug($title, '_');

  //           $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
  //           if ($questions->isEmpty()) {
  //             continue;
  //           }

  //           $question =
  //             $questions[$questionIndex] ??
  //             ($questionIndex === 0 && $questions->count() === 1 ? $questions->first() : null);
  //           if (!$question) {
  //             continue;
  //           }

  //           if (in_array($question->type, ['checkbox', 'radio'])) {
  //             $values = is_array($value) ? $value : [$value];
  //             $options = DB::table('concet_spa_questions_options')
  //               ->where('concet_spa_questions_id', $question->id)
  //               ->get()
  //               ->keyBy('name');

  //             foreach ($values as $optionName) {
  //               if (empty($optionName)) {
  //                 continue;
  //               }
  //               $option = $options[$optionName] ?? null;
  //               if (!$option) {
  //                 continue;
  //               }

  //               // Get description if provided
  //               $description = null;
  //               foreach ($request->all() as $descKey => $descValue) {
  //                 if (preg_match("/^details_{$title}_{$questionIndex}_option_(\d+)$/", $descKey, $optionMatches)) {
  //                   $optionIndex = (int) $optionMatches[1];
  //                   if ($request->input("details_{$title}_{$questionIndex}_option_{$optionIndex}") === $optionName) {
  //                     $description = $request->input("details_{$title}_{$questionIndex}_desc_{$optionIndex}");
  //                     break;
  //                   }
  //                 }
  //               }

  //               DB::table('client_concent_answers')->insert([
  //                 'client_concents_id' => $clientConcentId,
  //                 'concet_spa_questions_id' => $question->id,
  //                 'concet_spa_questions_options_id' => $option->id,
  //                 'text_answer' => null,
  //                 'descripiton' => $description,
  //                 'statuses_id' => 1,
  //                 'users_id' => $userId,
  //                 'remark' => null,
  //                 'created_at' => now(),
  //                 'updated_at' => now(),
  //               ]);
  //             }
  //           } else {
  //             // Textarea
  //             $description = $request->input("details_{$title}_{$questionIndex}_desc_0");
  //             if (!empty($value)) {
  //               DB::table('client_concent_answers')->insert([
  //                 'client_concents_id' => $clientConcentId,
  //                 'concet_spa_questions_id' => $question->id,
  //                 'concet_spa_questions_options_id' => null,
  //                 'text_answer' => $value,
  //                 'descripiton' => $description,
  //                 'statuses_id' => 1,
  //                 'users_id' => $userId,
  //                 'remark' => null,
  //                 'created_at' => now(),
  //                 'updated_at' => now(),
  //               ]);
  //             }
  //           }
  //         }
  //       }

  //       $action = $request->isedit ? 'Edited' : 'Created';
  //       DB::table('actions')->insert([
  //         'user_id' => $userId,
  //         'pageid' => $clientConcentId,
  //         'pagename' => 'concent client',
  //         'action' => "$action",
  //         'status' => "$action",
  //         'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
  //         'reason' => 'Add Concent',
  //         'created_at' => Carbon::now(),
  //         'updated_at' => Carbon::now(),
  //       ]);

  //       DB::commit();

  //       return response()->json(
  //         [
  //           'success' => true,
  //           'message' => 'Consent saved successfully!',
  //         ],
  //         200
  //       );
  //     } catch (\Exception $e) {
  //       DB::rollBack();
  //       return response()->json(
  //         [
  //           'success' => false,
  //           'message' => 'An error occurred: ' . $e->getMessage(),
  //         ],
  //         500
  //       );
  //     }
  //   }
  public function consent_store(Request $request)
  {
    try {
      $validated = $request->validate([
        'client_id_concent' => 'required|exists:memberships,id',
        'collection_mode' => 'required|in:self,assisted,Staff',
        'type_sc' => 'required|in:Service,Category',
        'service' => 'nullable|exists:services,id',
        'category' => 'nullable|exists:categories,id',
        'spaConsentCheck' => 'required|accepted',
        'representativeCheck' => 'sometimes|accepted',
        'representativeCheck_manual' => 'required|boolean',
        'representativeName' => 'nullable|string|max:255',
        'signature' => [
          'nullable',
          'string',
          'max:65535',
          function ($attribute, $value, $fail) use ($request) {
            if ((int) $request->input('representativeCheck_manual') === 0 && empty($value)) {
              $fail('The signature field is required unless you prefer to sign manually.');
            }
          },
        ],
      ]);

      // --- Auto-clear signature if manual sign is chosen ---
      if ((int) $validated['representativeCheck_manual'] === 1) {
        $validated['signature'] = null;
      }

      // Process signature if provided
      $fileName = null;
      if ($request->filled('signature')) {
        $signatureData = $request->input('signature');
        $folderPath = public_path('concet_signature/uploads/spa/');
        if (!file_exists($folderPath)) {
          mkdir($folderPath, 0755, true);
        }

        $image_parts = explode(';base64,', $signatureData);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'signature_' . uniqid() . '.png';
        file_put_contents($folderPath . $fileName, $image_base64);
      }

      // Start transaction
      DB::beginTransaction();

      // Generate unique consent ID
      $next = 1;
      $count = client_concent::all()->count();
      if ($count > 0) {
        $next = $count + 1;
      }
      $nextNum = client_concent::formatID($next);
      $concent_id =
        config('dn_constants.concent_id_prefix') . $nextNum . '/' . config('dn_constants.curr_fiscal_year_code');

      $userId = auth()->id();

      // Insert into client_concents
      $clientConcentId = DB::table('client_concents')->insertGetId([
        'concent_id' => $concent_id,
        'memberships_id' => $request->client_id_concent,
        'services_id' => $request->type_sc === 'Service' ? $request->service : null,
        'categories_id' => $request->type_sc === 'Category' ? $request->category : null,
        'service_type' => $request->type_sc,
        'signature' => $fileName ? 'concet_signature/uploads/spa/' . $fileName : null,
        'mode' => $request->collection_mode,
        'agree' => $request->spaConsentCheck ? 1 : 0,
        'agree_representative' => $request->representativeCheck_manual,
        'remark' => $request->has('representativeCheck') ? $request->representativeName ?? 'N/A' : null,
        'users_id' => $userId,
        'statuses_id' => 11,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      // Fetch SPA questions filtered by service/category and group by normalized title (ascending order)
      $spaQuestions = DB::table('concet_spa_questions as q')
        ->join('concet_spas as s', 'q.concet_spas_id', '=', 's.id')
        ->select('q.id', 'q.type', 's.title', 'q.concet_spas_id')
        ->when($request->type_sc === 'Service', fn($q) => $q->where('s.services_id', $request->service))
        ->when($request->type_sc === 'Category', fn($q) => $q->where('s.categories_id', $request->category))
        ->orderBy('q.id', 'asc')
        ->get()
        ->groupBy(fn($item) => Str::slug($item->title, '_'));

      // Process answers
      foreach ($request->all() as $key => $value) {
        if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
          $title = $matches[1];
          $questionIndex = (int) $matches[2];
          $normalizedTitle = Str::slug($title, '_');

          $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
          if ($questions->isEmpty()) {
            continue;
          }

          $question =
            $questions[$questionIndex] ??
            ($questionIndex === 0 && $questions->count() === 1 ? $questions->first() : null);
          if (!$question) {
            continue;
          }

          // FIXED: Skip if value type doesn't match question type (prevents array-to-string errors)
          $expectedIsArray = $question->type === 'checkbox';
          $actualIsArray = is_array($value);
          if ($expectedIsArray !== $actualIsArray) {
            \Log::warning(
              "Type mismatch for title={$normalizedTitle}, index={$questionIndex}: expected " .
                ($expectedIsArray ? 'array' : 'scalar') .
                ', got ' .
                gettype($value) .
                '. Skipping.'
            );
            continue;
          }

          if (in_array($question->type, ['checkbox', 'radio'])) {
            $values = is_array($value) ? $value : [$value];
            $options = DB::table('concet_spa_questions_options')
              ->where('concet_spa_questions_id', $question->id)
              ->get()
              ->keyBy('name');

            foreach ($values as $optionName) {
              if (empty($optionName)) {
                continue;
              }
              $option = $options[$optionName] ?? null;
              if (!$option) {
                continue;
              }

              // Get description if provided
              $description = null;
              foreach ($request->all() as $descKey => $descValue) {
                if (preg_match("/^details_{$title}_{$questionIndex}_option_(\d+)$/", $descKey, $optionMatches)) {
                  $optionIndex = (int) $optionMatches[1];
                  if ($request->input("details_{$title}_{$questionIndex}_option_{$optionIndex}") === $optionName) {
                    $description = $request->input("details_{$title}_{$questionIndex}_desc_{$optionIndex}");
                    break;
                  }
                }
              }

              DB::table('client_concent_answers')->insert([
                'client_concents_id' => $clientConcentId,
                'concet_spa_questions_id' => $question->id,
                'concet_spa_questions_options_id' => $option->id,
                'text_answer' => null,
                'descripiton' => $description, // FIXED: Typo from 'descripiton'
                'statuses_id' => 1,
                'users_id' => $userId,
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
              ]);
            }
          } else {
            // Textarea
            $description = $request->input("details_{$title}_{$questionIndex}_desc_0");
            if (!empty($value)) {
              DB::table('client_concent_answers')->insert([
                'client_concents_id' => $clientConcentId,
                'concet_spa_questions_id' => $question->id,
                'concet_spa_questions_options_id' => null,
                'text_answer' => $value,
                'descripiton' => $description, // FIXED: Typo
                'statuses_id' => 1,
                'users_id' => $userId,
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
              ]);
            }
          }
        }
      }

      $action = $request->isedit ? 'Edited' : 'Created';
      DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $clientConcentId,
        'pagename' => 'concent client',
        'action' => "$action",
        'status' => "$action",
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => 'Add Concent',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
      ]);

      DB::commit();

      return response()->json(
        [
          'success' => true,
          'message' => 'Consent saved successfully!',
        ],
        200
      );
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(
        [
          'success' => false,
          'message' => 'An error occurred: ' . $e->getMessage(),
        ],
        500
      );
    }
  }

  public function consent_update(Request $request)
  {
    // dd($request->all());
    try {
      // Validate request
      $validated = $request->validate([
        'client_id_concent' => 'required|exists:memberships,id',
        'collection_mode' => 'required|in:self,assisted,Staff',
        'type_sc' => 'required|in:Service,Category',
        'service' => 'nullable|exists:services,id',
        'category' => 'nullable|exists:categories,id',
        'spaConsentCheck' => 'required|accepted',
        'representativeCheck' => 'sometimes|accepted',
        'representativeCheck_manual' => 'required|boolean',
        'representativeName' => 'nullable|string|max:255',
        'signature' => 'required|string|max:65535',
        'consent_id' => 'required|exists:client_concents,id', // pass the record ID
      ]);

      // DB::beginTransaction();

      $fileName = null;
      if ($request->filled('signature')) {
        $signatureData = $request->input('signature');
        $folderPath = public_path('concet_signature/uploads/spa/');
        if (!file_exists($folderPath)) {
          mkdir($folderPath, 0755, true);
        }
        $image_parts = explode(';base64,', $signatureData);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'signature_' . uniqid() . '.png';
        file_put_contents($folderPath . $fileName, $image_base64);
      }
      $user = auth()->user();
      $userId = $user ? $user->id : null;
      $clientConcentId = $request->consent_id;
      // Update consent record
      DB::table('client_concents')
        ->where('id', $request->consent_id)
        ->update([
          'memberships_id' => $request->client_id_concent,
          'services_id' => $request->type_sc === 'Service' ? $request->service : null,
          'categories_id' => $request->type_sc === 'Category' ? $request->category : null,
          'service_type' => $request->type_sc,
          'signature' => $fileName ? 'concet_signature/uploads/spa/' . $fileName : null,
          'mode' => $request->collection_mode,
          'agree' => $request->spaConsentCheck ? 1 : 0,
          'agree_representative' => $request->representativeCheck_manual,
          'remark' => $request->has('representativeCheck') ? $request->representativeName ?? 'N/A' : null,
          'updated_at' => now(),
        ]);

      // (Optional) Remove old answers and re-insert updated answers
      DB::table('client_concent_answers')
        ->where('client_concents_id', $request->consent_id)
        ->delete();

      // 👉 Re-use your answer-processing logic from consent_store here
      // Fetch SPA questions filtered by service/category and group by normalized title
      $spaQuestions = DB::table('concet_spa_questions as q')
        ->join('concet_spas as s', 'q.concet_spas_id', '=', 's.id')
        ->select('q.id', 'q.type', 's.title', 'q.concet_spas_id')
        ->when($request->type_sc === 'Service', fn($q) => $q->where('s.services_id', $request->service))
        ->when($request->type_sc === 'Category', fn($q) => $q->where('s.categories_id', $request->category))
        ->orderBy('q.id')
        ->get()
        ->groupBy(fn($item) => Str::slug($item->title, '_'));

      // Process answers
      foreach ($request->all() as $key => $value) {
        if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
          $title = $matches[1];
          $questionIndex = (int) $matches[2];
          $normalizedTitle = Str::slug($title, '_');

          $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
          if ($questions->isEmpty()) {
            continue;
          }

          $question =
            $questions[$questionIndex] ??
            ($questionIndex === 0 && $questions->count() === 1 ? $questions->first() : null);
          if (!$question) {
            continue;
          }

          if (in_array($question->type, ['checkbox', 'radio'])) {
            $values = is_array($value) ? $value : [$value];
            $options = DB::table('concet_spa_questions_options')
              ->where('concet_spa_questions_id', $question->id)
              ->get()
              ->keyBy('name');

            foreach ($values as $optionName) {
              if (empty($optionName)) {
                continue;
              }
              $option = $options[$optionName] ?? null;
              if (!$option) {
                continue;
              }

              // Get description if provided
              $description = null;
              foreach ($request->all() as $descKey => $descValue) {
                if (preg_match("/^details_{$title}_{$questionIndex}_option_(\d+)$/", $descKey, $optionMatches)) {
                  $optionIndex = (int) $optionMatches[1];
                  if ($request->input("details_{$title}_{$questionIndex}_option_{$optionIndex}") === $optionName) {
                    $description = $request->input("details_{$title}_{$questionIndex}_desc_{$optionIndex}");
                    break;
                  }
                }
              }

              DB::table('client_concent_answers')->insert([
                'client_concents_id' => $clientConcentId,
                'concet_spa_questions_id' => $question->id,
                'concet_spa_questions_options_id' => $option->id,
                'text_answer' => null,
                'descripiton' => $description,
                'statuses_id' => 1,
                'users_id' => $userId,
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
              ]);
            }
          } else {
            // Textarea
            $description = $request->input("details_{$title}_{$questionIndex}_desc_0");
            if (!empty($value)) {
              DB::table('client_concent_answers')->insert([
                'client_concents_id' => $clientConcentId,
                'concet_spa_questions_id' => $question->id,
                'concet_spa_questions_options_id' => null,
                'text_answer' => $value,
                'descripiton' => $description,
                'statuses_id' => 1,
                'users_id' => $userId,
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
              ]);
            }
          }
        }
      }

      // Log action
      DB::table('actions')->insert([
        'user_id' => auth()->id(),
        'pageid' => $request->consent_id,
        'pagename' => 'concent client',
        'action' => 'Edited',
        'status' => 'Edited',
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => 'Edit Concent',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
      ]);

      DB::commit();

      return response()->json(
        [
          'success' => true,
          'message' => 'Consent updated successfully!',
        ],
        200
      );
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(
        [
          'success' => false,
          'message' => 'Update failed: ' . $e->getMessage(),
        ],
        500
      );
    }
  }

  protected function processOptions(Request $request, $clientConcentId, $userId)
  {
    // Get all questions to map titles to question IDs
    $spaQuestions = DB::table('concet_spa_questions')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->select('concet_spa_questions.id as question_id', 'concet_spas.title')
      ->get()
      ->groupBy('title');

    // Build options array from details_* fields
    $options = [];
    foreach ($request->all() as $key => $value) {
      if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
        $title = $matches[1];
        $questionIndex = (int) $matches[2];
        $normalizedTitle = str_replace('_', ' ', $title);

        // Find question ID
        $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
        $question =
          $questions[$questionIndex] ??
          ($questionIndex === 0 && $questions->count() === 1 ? $questions->first() : null);
        if (!$question) {
          \Log::warning("Question not found for title: {$normalizedTitle}, index: {$questionIndex}");
          continue;
        }
        $questionId = $question->question_id;

        // Get options for this question, ordered by ID
        $questionOptions = DB::table('concet_spa_questions_options')
          ->where('concet_spa_questions_id', $questionId)
          ->orderBy('id')
          ->get()
          ->values(); // Reset keys to 0-based index for oIndex mapping

        \Log::debug("Options for question ID {$questionId}:", $questionOptions->toArray());

        // Process selected options
        $values = is_array($value) ? $value : [$value];
        foreach ($values as $optionName) {
          if (empty($optionName)) {
            \Log::debug("Skipping empty option for title: {$normalizedTitle}, index: {$questionIndex}");
            continue;
          }

          // Find option by name
          $option = $questionOptions->firstWhere('name', $optionName);
          if (!$option) {
            \Log::warning("Option not found for question ID: {$questionId}, option: {$optionName}");
            continue;
          }

          // Find description by checking all oIndex values
          $description = null;
          foreach ($questionOptions as $oIndex => $opt) {
            $descKey = "details_{$title}_{$questionIndex}_desc_{$oIndex}";
            $descValue = $request->input($descKey);
            \Log::debug("Checking description: key={$descKey}, value=" . ($descValue ?? 'null'));
            if ($opt->name === $optionName && $descValue !== null) {
              $description = $descValue;
              \Log::debug(
                "Matched description for option {$optionName} (question ID: {$questionId}, option ID: {$option->id}): {$description}"
              );
              break;
            }
          }

          $options[$questionId][$option->id] = [
            'selected' => 1,
            'descripiton' => $description,
          ];
        }
      }
    }

    \Log::debug('Options constructed for processOptions:', $options);

    // Process options
    foreach ($options as $questionId => $questionOptions) {
      $question = DB::table('concet_spa_questions')
        ->where('id', $questionId)
        ->first();

      if (!$question) {
        \Log::warning("Question not found for ID: {$questionId}");
        continue;
      }

      foreach ($questionOptions as $optionId => $optionData) {
        $isSelected = isset($optionData['selected']) && $optionData['selected'] == 1;
        $description = $optionData['descripiton'] ?? null;

        \Log::debug(
          "Processing option: questionId={$questionId}, optionId={$optionId}, isSelected={$isSelected}, descripiton=" .
            ($description ?? 'null')
        );

        if ($isSelected) {
          $option = DB::table('concet_spa_questions_options')
            ->where('id', $optionId)
            ->where('concet_spa_questions_id', $questionId)
            ->first();

          if (!$option) {
            \Log::warning("Option not found for ID: {$optionId}, question ID: {$questionId}");
            continue;
          }

          DB::table('client_concent_answers')->insert([
            'client_concents_id' => $clientConcentId,
            'concet_spa_questions_id' => $questionId,
            'concet_spa_questions_options_id' => $optionId,
            'text_answer' => null,
            'descripiton' => $description, // Use existing column name
            'statuses_id' => 1,
            'users_id' => $userId,
            'remark' => null,
            'created_at' => now(),
            'updated_at' => now(),
          ]);
        }
      }
    }
  }

  protected function processDetails(Request $request, $clientConcentId, $userId)
  {
    $spaQuestions = DB::table('concet_spa_questions')
      ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->select('concet_spa_questions.id', 'concet_spa_questions.type', 'concet_spas.title')
      ->orderBy('concet_spa_questions.id')
      ->get()
      ->groupBy('title');

    foreach ($request->all() as $key => $value) {
      if (preg_match('/^details_(.+)_(\d+)$/', $key, $matches)) {
        $title = $matches[1];
        $questionIndex = (int) $matches[2];
        $normalizedTitle = str_replace('_', ' ', $title);

        $questions = $spaQuestions[$normalizedTitle] ?? collect([]);
        if ($questions->isEmpty()) {
          \Log::warning("No questions found for spa title: {$title} (normalized: {$normalizedTitle})");
          continue;
        }

        $question =
          $questions[$questionIndex] ??
          ($questionIndex === 0 && $questions->count() === 1 ? $questions->first() : null);
        if (!$question) {
          \Log::warning("Question not found for title: {$normalizedTitle}, index: {$questionIndex}");
          continue;
        }

        if ($question->type === 'checkbox' || $question->type === 'radio') {
          // Skip option-based questions
          continue;
        } else {
          $description = $request->input("details_{$title}_{$questionIndex}_desc_0");
          if (!empty($value)) {
            DB::table('client_concent_answers')->insert([
              'client_concents_id' => $clientConcentId,
              'concet_spa_questions_id' => $question->id,
              'concet_spa_questions_options_id' => null,
              'text_answer' => $value,
              'descripiton' => $description,
              'statuses_id' => 1,
              'users_id' => $userId,
              'remark' => null,
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      }
    }
  }
  // consent store
  // public function consent_store(Request $request)
  // {
  //   DB::beginTransaction();
  //   try {
  //     $user = auth()->user();
  //     $userId = $user ? $user->id : null;

  //     // Validate only required fields
  //     $validated = $request->validate(
  //       [
  //         'client_id_concent' => 'required',
  //         'spaConsentCheck' => 'required',
  //         'collection_mode' => 'nullable|string|in:self,assisted,Staff',
  //         'signature_data' => 'nullable|string',
  //         'representativeName' => 'nullable|string',
  //         'type_sc' => 'nullable|string',
  //         'category' => 'nullable|integer',
  //         'service' => 'nullable|integer',
  //       ],
  //       [
  //         'client_id_concent.required' => 'Client ID Consent is required.',
  //         'spaConsentCheck.required' => 'You must agree to the terms and conditions.',
  //         'collection_mode.in' => 'The collection mode must be one of: self, assisted, Staff.',
  //       ]
  //     );

  //     // Log request data for debugging
  //     Log::info('Request Data:', $request->all());

  //     $concentId = now()->format('Y-m');
  //     $fileName = null;

  //     // Handle signature upload
  //     if ($request->filled('signature_data')) {
  //       $signatureData = $request->input('signature_data');
  //       $folderPath = public_path('concet_signature/uploads/spa/');
  //       if (!file_exists($folderPath)) {
  //         mkdir($folderPath, 0755, true);
  //       }

  //       $image_parts = explode(';base64,', $signatureData);
  //       $image_base64 = base64_decode($image_parts[1]);
  //       $fileName = 'signature_' . uniqid() . '.png';
  //       $filePath = $folderPath . $fileName;

  //       file_put_contents($filePath, $image_base64);
  //     }

  //     // Create main consent record
  //     $clientConcentId = DB::table('client_concents')->insertGetId([
  //       'concent_id' => $concentId,
  //       'mode' => $validated['collection_mode'] ?? null,
  //       'agree' => $validated['spaConsentCheck'] === 'on' ? 1 : 0,
  //       'categories_id' => $validated['category'] ?? null,
  //       'services_id' => $validated['service'] ?? null,
  //       'service_type' => $validated['category'] ? 'category' : ($validated['service'] ? 'service' : null),
  //       'memberships_id' => $validated['client_id_concent'],
  //       'signature' => $fileName ? 'uploads/signatures/' . $fileName : null,
  //       'statuses_id' => 11,
  //       'users_id' => $userId,
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);

  //     Log::info("Created client_concents record with ID: $clientConcentId");

  //     // Process flat details fields
  //     $details = [];
  //     $requestData = $request->all();
  //     foreach ($requestData as $key => $value) {
  //       if (preg_match('/^details_(.+?)_(\d+)(|_desc)$/', $key, $matches)) {
  //         $spaTitle = $matches[1];
  //         $qIndex = $matches[2];
  //         $isDesc = isset($matches[3]) && $matches[3] === '_desc';

  //         if (!isset($details[$spaTitle])) {
  //           $details[$spaTitle] = [];
  //         }

  //         if ($isDesc) {
  //           if (!empty($value)) {
  //             $details[$spaTitle][$qIndex . '_desc'] = $value;
  //           }
  //         } else {
  //           $details[$spaTitle][$qIndex] = is_array($value) ? $value : [$value];
  //         }
  //       }
  //     }

  //     Log::info('Processed Details Array:', $details);

  //     if (empty($details)) {
  //       Log::warning('Details array is empty, no answers to process.');
  //     }

  //     foreach ($details as $spaTitle => $questions) {
  //       Log::info("Processing spaTitle: $spaTitle");
  //       foreach ($questions as $qIndex => $value) {
  //         Log::info("Processing question index: $qIndex, value: ", is_array($value) ? $value : [$value]);
  //         if (str_ends_with($qIndex, '_desc')) {
  //           Log::info("Skipping description key: $qIndex");
  //           continue;
  //         }

  //         $questionId = $this->fetchQuestionId($spaTitle, $qIndex);
  //         if (!$questionId) {
  //           Log::error("Question not found for spa: $spaTitle, index: $qIndex");
  //           continue;
  //         }

  //         $description = $this->retrieveDescription($details, $spaTitle, $qIndex, is_array($value) ? null : $value[0]);

  //         if (is_array($value)) {
  //           Log::info("Processing multiple values for question: $qIndex", $value);
  //           foreach ($value as $optionValue) {
  //             if (!empty($optionValue)) {
  //               $optionDescription = $this->retrieveDescription($details, $spaTitle, $qIndex, $optionValue);
  //               Log::info(
  //                 "Calling storeAnswer for optionValue: $optionValue, description: " . ($optionDescription ?? 'null')
  //               );
  //               $this->storeAnswer($clientConcentId, $questionId, $optionValue, $userId, $optionDescription);
  //             }
  //           }
  //         } else {
  //           if (!empty($value)) {
  //             Log::info("Calling storeAnswer for single value: $value, description: " . ($description ?? 'null'));
  //             $this->storeAnswer($clientConcentId, $questionId, $value, $userId, $description);
  //           }
  //         }
  //       }
  //     }

  //     DB::commit();

  //     return response()->json([
  //       'success' => true,
  //       'message' => 'Consent saved successfully',
  //       'concent_id' => $clientConcentId,
  //     ]);
  //   } catch (\Exception $e) {
  //     DB::rollBack();
  //     return response()->json(
  //       [
  //         'success' => false,
  //         'message' => 'Error saving consent: ' . $e->getMessage(),
  //         'trace' => config('app.debug') ? $e->getTrace() : null,
  //       ],
  //       500
  //     );
  //   }
  // }

  // /**
  //  * Fetch question ID based on spa title and question index
  //  */
  // private function fetchQuestionId($spaTitle, $qIndex)
  // {
  //   // Try both original and normalized title (spaces vs underscores)
  //   $normalizedSpaTitle = str_replace(' ', '_', $spaTitle);

  //   // Get all questions for the SPA, ordered by id
  //   $questions = DB::table('concet_spa_questions')
  //     ->join('concet_spas', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //     ->where(function ($query) use ($spaTitle, $normalizedSpaTitle) {
  //       $query->where('concet_spas.title', $spaTitle)->orWhere('concet_spas.title', $normalizedSpaTitle);
  //     })
  //     ->select('concet_spa_questions.id')
  //     ->orderBy('concet_spa_questions.id')
  //     ->get()
  //     ->toArray();

  //   // Use qIndex to select the question by position (0-based)
  //   $questionId = isset($questions[$qIndex]) ? $questions[$qIndex]->id : null;

  //   Log::info(
  //     "fetchQuestionId: title=$spaTitle (normalized=$normalizedSpaTitle), index=$qIndex, result=" .
  //       ($questionId ?? 'null')
  //   );
  //   return $questionId;
  // }

  // /**
  //  * Retrieve description for a specific question and option
  //  */
  // private function retrieveDescription($details, $spaTitle, $qIndex, $optionValue)
  // {
  //   $descKey = "{$qIndex}_desc";
  //   $description = null;

  //   if (isset($details[$spaTitle][$descKey])) {
  //     $descData = $details[$spaTitle][$descKey];
  //     $description = is_array($descData) ? $descData[$optionValue] ?? null : $descData;
  //   }

  //   Log::info(
  //     "retrieveDescription: spa_title=$spaTitle, qIndex=$qIndex, optionValue=$optionValue, description=" .
  //       ($description ?? 'null')
  //   );
  //   return $description ?: null;
  // }

  // /**
  //  * Store answer in the database
  //  */
  // private function storeAnswer($clientConcentId, $questionId, $value, $userId, $description)
  // {
  //   try {
  //     Log::info(
  //       "storeAnswer called with client_concents_id: $clientConcentId, concet_spa_questions_id: $questionId, answer: $value, userId: " .
  //         ($userId ?? 'null') .
  //         ', description: ' .
  //         ($description ?? 'null')
  //     );

  //     // Check if this is an option from predefined list
  //     $option = DB::table('concet_spa_questions_options')
  //       ->where('name', $value)
  //       ->where('concet_spa_questions_id', $questionId)
  //       ->first();

  //     // Insert the answer
  //     DB::table('client_concent_answers')->insert([
  //       'client_concents_id' => $clientConcentId,
  //       'text_answer' => $option ? null : $value,
  //       'concet_spa_questions_id' => $questionId,
  //       'concet_spa_questions_options_id' => $option ? $option->id : null,
  //       'statuses_id' => 1,
  //       'users_id' => $userId,
  //       'descripiton' => $description,
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);
  //     Log::info(
  //       "Saved answer for client_concents_id: $clientConcentId, concet_spa_questions_id: $questionId, answer: $value, description: " .
  //         ($description ?? 'null')
  //     );
  //   } catch (\Exception $e) {
  //     Log::error(
  //       "Failed to save answer for client_concents_id: $clientConcentId, concet_spa_questions_id: $questionId, answer: $value, error: " .
  //         $e->getMessage()
  //     );
  //   }
  // }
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
        DB::raw("CASE WHEN concet_spa_questions.required = 1 THEN 'yes' ELSE 'no' END as required"),
        'concet_spa_questions.type',
        'users.FullName as username',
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
        'concet_spas.language',
        'concet_spas.service_type',
        'concet_spas.categories_id',
        'concet_spas.services_id',
        'concet_spas.title',
        'concet_spas.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'concet_spas.created_at',
        'concet_spas.updated_at',
        'users.FullName as create_by'
      )
      ->where('concet_spas.id', $concent_question->concet_spas_id)
      ->first();

    // Fetch the options for the question with proper ID field name
    $options = DB::table('concet_spa_questions_options')
      ->where('concet_spa_questions_options.concet_spa_questions_id', $id)
      // ->where('concet_spa_questions_options.statuses_id', 9) // Only active options
      ->select(
        'concet_spa_questions_options.id as id', // Changed from 'option_id' to 'id'
        'concet_spa_questions_options.concet_spa_questions_id',
        'concet_spa_questions_options.name as name',
        'concet_spa_questions_options.required',
        'concet_spa_questions_options.statuses_id as status_id',
        'concet_spa_questions_options.type',
        'concet_spa_questions_options.remark'
      )
      ->get()
      ->map(function ($option) {
        return [
          'id' => $option->id,
          'name' => $option->name,
          'status_id' => $option->status_id,
          'required' => $option->required == 1 ? 'required' : ($option->required == 2 ? 'none' : 'optional'),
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
                // 'statuses_id' => $option['status'],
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
  public function concent_question_option_info($id)
  {
    $options = DB::table('concet_spa_questions_options')
      ->leftJoin('users', 'concet_spa_questions_options.users_id', '=', 'users.id')
      ->join('statuses', 'concet_spa_questions_options.statuses_id', '=', 'statuses.id')
      ->select(
        'concet_spa_questions_options.id',
        'concet_spa_questions_options.name',
        'concet_spa_questions_options.required',
        'concet_spa_questions_options.type',
        'concet_spa_questions_options.remark',
        'users.FullName as username',
        'statuses.StatusName as status'
      )
      ->where('concet_spa_questions_options.concet_spa_questions_id', $id)
      ->orderBy('concet_spa_questions_options.id', 'asc')
      ->get()
      ->map(function ($item) {
        $item->required_text = $item->required == 1 ? 'Required' : ($item->required == 2 ? 'None' : 'Optional');
        return $item;
      });

    return response()->json([
      'data' => $options,
    ]);
  }
  public function showConsentForm()
  {
    $concent = $this->prepareConsentData();

    // For debugging (remove after verification)
    // logger()->debug('Consent Data:', $concent);

    return view('spa.consent-form', [
      'concent' => $concent,
      'client_id' => request('client_id'), // Include if needed
    ]);
  }

  public function getConsentDataAjax()
  {
    try {
      $concent = $this->prepareConsentData();

      return response()->json([
        'success' => true,
        'html' => view('spa.partials.consent-form-content', [
          'concent' => $concent,
        ])->render(),
      ]);
    } catch (\Exception $e) {
      return response()->json(
        [
          'success' => false,
          'message' => 'Failed to load consent form: ' . $e->getMessage(),
        ],
        500
      );
    }
  }

  protected function prepareConsentData(): array
  {
    try {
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
        ->where('statuses.id', 9) // Active status
        ->orderBy('concet_spas.id')
        ->orderBy('concet_spa_questions.id')
        ->get();

      return $concent_raw
        ->groupBy('spa_id')
        ->map(function ($spaItems) {
          $spa = $spaItems->first();

          return [
            'id' => $spa->spa_id,
            'title' => $spa->title,
            'description' => $spa->description ?? '',
            'service_type' => $spa->service_type,
            'remark' => $spa->remark ?? null,
            'status' => $spa->status,
            'questions' => $spaItems
              ->groupBy('question_id')
              ->map(function ($questionItems) {
                $question = $questionItems->first();

                return [
                  'question' => $question->question,
                  'required' => (bool) $question->required,
                  'type' => $question->type,
                  'options' => $questionItems
                    ->filter(fn($item) => !empty($item->option_name))
                    ->map(
                      fn($option) => [
                        'name' => $option->option_name,
                        'required' => (bool) $option->option_required,
                      ]
                    )
                    ->unique('name')
                    ->values()
                    ->toArray(),
                ];
              })
              ->values()
              ->toArray(),
          ];
        })
        ->values()
        ->toArray();
    } catch (\Exception $e) {
      Log::error('Consent data preparation failed: ' . $e->getMessage());
      throw $e; // Or return [] depending on your error handling strategy
    }
  }
  //   public function getConsentData($category = null, $service = null)
  //   {
  //     // Convert empty strings from route to null
  //     $category = $category ?: null;
  //     $service = $service ?: null;

  //     // Start query
  //     $query = DB::table('concet_spas')
  //       ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
  //       ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
  //       ->leftJoin('services', 'concet_spas.services_id', '=', 'services.id')
  //       ->leftJoin('categories', 'concet_spas.categories_id', '=', 'categories.id')
  //       ->leftJoin(
  //         'concet_spa_questions_options',
  //         'concet_spa_questions_options.concet_spa_questions_id',
  //         '=',
  //         'concet_spa_questions.id'
  //       )
  //       ->select(
  //         'concet_spas.id as spa_id',
  //         'concet_spas.title',
  //         'concet_spas.description',
  //         'concet_spas.remark',
  //         'statuses.StatusName as status',
  //         'concet_spa_questions.id as question_id',
  //         'concet_spa_questions.question',
  //         DB::raw(
  //           "CASE WHEN concet_spa_questions.required = 1 THEN 'required' ELSE 'optional' END as questions_requreid"
  //         ),
  //         'concet_spa_questions.type',
  //         'concet_spa_questions_options.name as option_name',
  //         DB::raw("CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as required")
  //       )
  //       ->where('statuses.id', 9);
  //     // Apply exactly one filter based on priority
  //     if ($service !== null && is_numeric($service) && $service > 0) {
  //       $query->where('concet_spas.services_id', $service);
  //     } elseif ($category !== null && is_numeric($category) && $category > 0) {
  //       $query->where('concet_spas.categories_id', $category);
  //       // Debug the SQL query
  //       // dd($query->toSql(), $query->getBindings());
  //     }

  //     // Execute the query
  //     $concent_raw = $query->get();

  //     // $concent_raw = $query->orderBy('concet_spas.id', 'asc')->get();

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
  //               'required' => $q->questions_requreid,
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

  public function getConsentData($category = null, $service = null)
  {
    // Convert empty strings from route to null
    $category = $category ?: null;
    $service = $service ?: null;

    // Start query
    $query = DB::table('concet_spas')
      ->leftJoin('statuses', 'concet_spas.statuses_id', '=', 'statuses.id')
      ->leftJoin('concet_spa_questions', 'concet_spa_questions.concet_spas_id', '=', 'concet_spas.id')
      ->leftJoin('services', 'concet_spas.services_id', '=', 'services.id')
      ->leftJoin('categories', 'concet_spas.categories_id', '=', 'categories.id')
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
        'concet_spa_questions.statuses_id as question_status_id',
        DB::raw(
          "CASE WHEN concet_spa_questions.required = 1 THEN 'required' ELSE 'optional' END as questions_requreid"
        ),
        'concet_spa_questions.type',
        'concet_spa_questions_options.id as option_id',
        'concet_spa_questions_options.name as option_name',
        DB::raw("
              CASE
                  WHEN concet_spa_questions_options.required = 1 THEN 'required'
                  WHEN concet_spa_questions_options.required = 2 THEN 'none'
                  ELSE 'optional'
              END as required
          ")
        // DB::raw("CASE WHEN concet_spa_questions_options.required = 1 THEN 'required' ELSE 'optional' END as required")
      )
      ->where('statuses.id', 9)
      // ->where('concet_spa_questions_options.required', '!=', 2)
      ->orderBy('concet_spas.id', 'asc')
      ->orderBy('concet_spa_questions.id', 'asc');

    $hasSpecificFilter = ($service !== null && is_numeric($service) && $service > 0)
      || ($category !== null && is_numeric($category) && $category > 0);

    // Apply filter — cloned before this so the exact same joins/select can
    // be reused below for the type-level fallback, without duplicating them.
    $filteredQuery = clone $query;

    if ($service !== null && is_numeric($service) && $service > 0) {
      $filteredQuery->where('concet_spas.services_id', $service);
    } elseif ($category !== null && is_numeric($category) && $category > 0) {
      $filteredQuery->where('concet_spas.categories_id', $category);
    }

    // Execute the query
    $concent_raw = $filteredQuery->get();

    // No consent form is tied to this exact service/category — fall back
    // to whichever active form matches this service/category's own type
    // (spa/salon/etc) instead, same fallback queueConsentForCheckIn() uses
    // for the auto-queue-on-check-in path, so a category with no
    // dedicated form (e.g. Facial, Nail) still surfaces the general
    // Spa/Salon form instead of nothing.
    if ($hasSpecificFilter && $concent_raw->isEmpty()) {
      $type = null;

      if ($service !== null && is_numeric($service) && $service > 0) {
        $type = DB::table('services')->where('id', $service)->value('service_type');
      } elseif ($category !== null && is_numeric($category) && $category > 0) {
        $type = DB::table('services')->where('categories_id', $category)->value('service_type');
      }

      if ($type) {
        $concent_raw = (clone $query)->where('concet_spas.service_type', $type)->get();
      }
    }

    $terms = DB::table('terms_and_condtions')
      ->where('terms_and_condtions.type', 'spa')
      ->where('terms_and_condtions.statuses_id', 9)
      ->select('title', 'name')
      ->orderBy('title')
      ->get()
      ->groupBy('title'); // Group by title after fetching

    $concent = $concent_raw
      ->groupBy('spa_id')
      ->map(function ($items) {
        $spa = $items->first();

        $questions = $items
          ->groupBy('question_id')
          ->filter(fn($group) => $group->first()->question_id !== null)
          ->map(function ($qItems) {
            // Question metadata
            $q = $qItems->first();

            // Collect ALL options
            $options = $qItems
              ->filter(fn($opt) => !is_null($opt->option_name))
              ->map(function ($opt) {
                return [
                  'id' => $opt->option_id,
                  'name' => $opt->option_name,
                  'required' => $opt->required,
                ];
              })
              ->unique('id') // unique by option id
              ->values();

            return [
              'id' => $q->question_id,
              'question' => $q->question,
              'required' => $q->questions_requreid,
              'question_status_id' => $q->question_status_id,
              'type' => $q->type,
              'options' => $options,
            ];
          })
          ->sortKeys()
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
      ->filter(fn($spa) => !$spa['questions']->isEmpty())
      ->values();

    return view('partials.concent_section', [
      'concent' => $concent,
      'terms' => $terms,
    ])->render();
  }

  public function updateConsentStatus(Request $request, $consentId)
  {
    $consent = DB::table('client_concents')
      ->where('id', $consentId)
      ->first();

    if (!$consent) {
      return response()->json([
        'success' => false,
        'message' => 'Consent not found',
      ]);
    }

    $currentStatusId = $consent->statuses_id;
    $actionInput = $request->input('action'); // verify | draft | void | undo-void
    $void_reason = $request->input('reason'); // verify | draft | void | undo-void

    $newStatusId = null;

    switch ($actionInput) {
      case 'verify':
        if ($currentStatusId == 11) {
          $newStatusId = 2;
        }
        // Draft → Verified
        else {
          return response()->json(['success' => false, 'message' => 'Cannot verify from current status']);
        }
        break;

      case 'draft':
        $newStatusId = 11; // Back to Draft from any status
        break;
      case 'Submitted':
        $newStatusId = 13; // Back to Draft from any status
        break;

      case 'void':
        $voidMap = [
          1 => 5,
          2 => 6,
          3 => 7,
          11 => 14,
          5 => 5,
          6 => 6,
          7 => 7,
        ];
        $newStatusId = $voidMap[$currentStatusId];
        break;

      case 'undo-void':
        // $undoVoidMap = [5 => 11, 6 => 11, 7 => 11];
        $newStatusId = 11; // Back to Draft from any status
        // $newStatusId = $undoVoidMap[$currentStatusId] ?? null;
        // if (!$newStatusId) {
        //   return response()->json(['success' => false, 'message' => 'Cannot undo void from current status']);
        // }
        break;

      default:
        return response()->json(['success' => false, 'message' => 'Invalid action']);
    }

    // Update consent status
    DB::table('client_concents')
      ->where('id', $consentId)
      ->update([
        'statuses_id' => $newStatusId,
        'void_reasons' => $void_reason,
        'updated_at' => now(),
      ]);

    $statusName = DB::table('statuses')
      ->where('id', $newStatusId)
      ->value('StatusName');

    // Log the action
    $userId = auth()->id();
    $actionLogMap = [
      'verify' => 'Verified',
      'draft' => 'Back to Draft',
      'void' => 'Void',
      'undo-void' => 'Undo Void',
      'submited' => 'submited',
    ];
    $logAction = $actionLogMap[$actionInput] ?? 'Updated';

    DB::table('actions')->insert([
      'user_id' => $userId,
      'pageid' => $consentId,
      'pagename' => 'consent client',
      'action' => $logAction,
      'status' => $statusName,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => 'Consent status updated via action: ' . $logAction,
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    // Fetch the action log
    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.FullName as user')
      ->where('pagename', 'consent client')
      ->where('pageid', $consentId)
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json([
      'success' => true,
      'message' => 'Consent status updated successfully',
      'status_id' => $newStatusId,
      'status' => $statusName,
      'actions' => $actions,
    ]);
  }
  public function getFaceId($id)
  {
    $client = DB::table('memberships')
      ->where('id', $id)
      ->select('id', 'face_id')
      ->first();

    if (!$client) {
      return response()->json(['success' => false, 'message' => 'Client not found'], 404);
    }

    return response()->json(['success' => true, 'face_id' => $client->face_id ?? null]);
  }
  public function getFingerprint($id)
  {
    $client = DB::table('memberships')
      ->where('id', $id)
      ->select('id', 'fingerprint_id')
      ->first();

    if (!$client) {
      return response()->json(['success' => false, 'message' => 'Client not found'], 404);
    }

    return response()->json(['success' => true, 'fingerprint_id' => $client->fingerprint_id ?? null]);
  }
}
