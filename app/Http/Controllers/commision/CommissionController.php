<?php

namespace App\Http\Controllers\commision;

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
  ingredients_service,
  terapist_service,
  ingredients_terapist,
  range_services_details,
  Service
};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Andegna\DateTimeFactory;
use Andegna\DateTime as EthDateTime;

class CommissionController extends Controller
{
  private function getCommissionMonthDefinitions(): array
  {
    return [
      ['english' => 'Meskerem', 'amharic' => 'መስከረም'],
      ['english' => 'Tikimt', 'amharic' => 'ጥቅምት'],
      ['english' => 'Hidar', 'amharic' => 'ህዳር'],
      ['english' => 'Tahsas', 'amharic' => 'ታህሳስ'],
      ['english' => 'Tir', 'amharic' => 'ጥር'],
      ['english' => 'Yekatit', 'amharic' => 'የካቲት'],
      ['english' => 'Megabit', 'amharic' => 'መጋቢት'],
      ['english' => 'Miazia', 'amharic' => 'ሚያዝያ'],
      ['english' => 'Ginbot', 'amharic' => 'ግንቦት'],
      ['english' => 'Sene', 'amharic' => 'ሰኔ'],
      ['english' => 'Hamle', 'amharic' => 'ሐምሌ'],
      ['english' => 'Nehase', 'amharic' => 'ነሐሴ'],
      ['english' => 'Pagume', 'amharic' => 'ጳጉሜ'],
    ];
  }

  private function hasApprovedCommissionSnapshotsTable(): bool
  {
    return Schema::hasTable('approved_employee_commission_snapshots');
  }

  private function snapshotApprovedCommissionDetails(array $parentIds, ?int $userId): void
  {
    if (empty($parentIds) || !$this->hasApprovedCommissionSnapshotsTable()) {
      return;
    }

    $approvedAt = now();
    $rows = DB::table('commision_employe_details')
      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')
      ->leftJoin('employees', 'commision_employe_details.employees_id', '=', 'employees.id')
      ->leftJoin('services', 'commision_employe_details.service_id', '=', 'services.id')
      ->whereIn('commision_employe_details.commision_employes_id', $parentIds)
      ->select(
        'commision_employe_details.id as detail_id',
        'commision_employe_details.commision_employes_id',
        'commision_employe_details.employees_id',
        'employees.Name as employee_name',
        'employees.EmployeeID as employee_code',
        'commision_employe_details.service_id',
        'services.ServiceName as service_name',
        'services.commission_type as service_commission_type',
        'commision_employe_details.date',
        'commision_employes.tiket_number',
        'commision_employe_details.price',
        'commision_employe_details.commison',
        'commision_employe_details.terapist_type',
        'commision_employe_details.remark'
      )
      ->get();

    foreach ($rows as $row) {
      $commissionType = ((int) $row->service_commission_type) === 1 ? 'Range' : 'Flat';
      $price = (float) ($row->price ?? 0);
      $commission = is_numeric($row->commison) ? (float) $row->commison : null;
      $commissionAmount = null;

      if ($commission !== null) {
        $commissionAmount = $commissionType === 'Flat' ? round(($price * $commission) / 100, 2) : round($commission, 2);
      }

      DB::table('approved_employee_commission_snapshots')->updateOrInsert(
        ['commision_employe_details_id' => $row->detail_id],
        [
          'commision_employes_id' => $row->commision_employes_id,
          'employees_id' => $row->employees_id,
          'employee_name' => $row->employee_name,
          'employee_code' => $row->employee_code,
          'service_id' => $row->service_id,
          'service_name' => $row->service_name,
          'commission_type' => $commissionType,
          'date' => $row->date,
          'tiket_number' => $row->tiket_number,
          'price' => $price,
          'commison' => $commission,
          'commission_amount' => $commissionAmount,
          'terapist_type' => $row->terapist_type,
          'remark' => $row->remark,
          'statuses_id' => 15,
          'status_name' => 'Approved',
          'approved_by' => $userId,
          'approved_at' => $approvedAt,
          'updated_at' => now(),
          'created_at' => now(),
        ]
      );
    }
  }

  private function deleteApprovedCommissionSnapshots(array $parentIds): void
  {
    if (empty($parentIds) || !$this->hasApprovedCommissionSnapshotsTable()) {
      return;
    }

    DB::table('approved_employee_commission_snapshots')
      ->whereIn('commision_employes_id', $parentIds)
      ->delete();
  }

  private function updateApprovedCommissionSnapshotStatus(array $parentIds, int $statusId, string $statusName): void
  {
    if (empty($parentIds) || !$this->hasApprovedCommissionSnapshotsTable()) {
      return;
    }

    DB::table('approved_employee_commission_snapshots')
      ->whereIn('commision_employes_id', $parentIds)
      ->update([
        'statuses_id' => $statusId,
        'status_name' => $statusName,
        'updated_at' => now(),
      ]);
  }

  private function formatCommissionEthDate(int $year, int $month, int $day): string
  {
    return sprintf('%02d/%02d/%04d', $day, $month, $year);
  }

  private function shiftCommissionEthDate(int $year, int $month, int $day, int $offset)
  {
    $ethDate = DateTimeFactory::of($year, $month, $day);
    $gregorianDate = Carbon::instance($ethDate->toGregorian())->addDays($offset);

    return DateTimeFactory::fromDateTime($gregorianDate);
  }

  private function buildSeedCommissionMonthPayload(int $year): array
  {
    $months = [];

    foreach ($this->getCommissionMonthDefinitions() as $index => $monthInfo) {
      $monthNumber = $index + 1;
      $monthStart = DateTimeFactory::of($year, $monthNumber, 1);
      $daysInMonth = $monthNumber === 13 ? ($monthStart->isLeapYear() ? 6 : 5) : 30;
      $shiftedStart = $this->shiftCommissionEthDate($year, $monthNumber, 1, -5);
      $shiftedEnd = $this->shiftCommissionEthDate($year, $monthNumber, $daysInMonth, -5);

      $months[] = [
        'month_number' => $monthNumber,
        'month_name' => $monthInfo['english'],
        'month_name_amharic' => $monthInfo['amharic'],
        'start_date_eth' => $this->formatCommissionEthDate(
          $shiftedStart->getYear(),
          $shiftedStart->getMonth(),
          $shiftedStart->getDay()
        ),
        'end_date_eth' => $this->formatCommissionEthDate(
          $shiftedEnd->getYear(),
          $shiftedEnd->getMonth(),
          $shiftedEnd->getDay()
        ),
        'start_date_gc' => Carbon::instance($shiftedStart->toGregorian())->format('Y-m-d'),
        'end_date_gc' => Carbon::instance($shiftedEnd->toGregorian())->format('Y-m-d'),
        'status' => 'Active',
      ];
    }

    return [
      'year' => $year,
      'status' => 'Active',
      'description' => 'Seeded commission month periods with five-day offset',
      'months' => $months,
    ];
  }

  private function logCommissionMonthAction(
    ?int $recordId,
    string $action,
    string $status,
    string $reason,
    ?int $userId
  ): void {
    DB::table('actions')->insert([
      'user_id' => $userId,
      'pageid' => $recordId,
      'pagename' => 'commission_month',
      'action' => $action,
      'status' => $status,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => $reason,
      'created_at' => now(),
      'updated_at' => now(),
    ]);
  }

  private function ensureCommissionMonthSeedData(): void
  {
    if (!Schema::hasTable('commission_months') || !Schema::hasTable('commission_month_details')) {
      return;
    }

    if (DB::table('commission_months')->exists()) {
      return;
    }

    foreach (range(2018, 2022) as $year) {
      $payload = $this->buildSeedCommissionMonthPayload($year);
      $recordId = DB::table('commission_months')->insertGetId([
        'year' => $payload['year'],
        'status' => $payload['status'],
        'description' => $payload['description'],
        'users_id' => null,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      $detailRows = array_map(function ($month) use ($recordId) {
        return [
          'commission_month_id' => $recordId,
          'month_number' => $month['month_number'],
          'month_name' => $month['month_name'],
          'month_name_amharic' => $month['month_name_amharic'],
          'start_date_eth' => $month['start_date_eth'],
          'end_date_eth' => $month['end_date_eth'],
          'start_date_gc' => $month['start_date_gc'],
          'end_date_gc' => $month['end_date_gc'],
          'status' => $month['status'],
          'created_at' => now(),
          'updated_at' => now(),
        ];
      }, $payload['months']);

      DB::table('commission_month_details')->insert($detailRows);
      $this->logCommissionMonthAction(
        $recordId,
        'Seeded Commission Month',
        'Created',
        'Seeded commission month periods with five-day offset',
        null
      );
    }
  }

  private function getCommissionMonthLogsByRecordIds(array $recordIds): array
  {
    if (empty($recordIds)) {
      return [];
    }

    $actions = DB::table('actions')
      ->where('actions.pagename', 'commission_month')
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

  private function fetchCommissionMonthRecords(): array
  {
    if (!Schema::hasTable('commission_months') || !Schema::hasTable('commission_month_details')) {
      return [];
    }

    $this->ensureCommissionMonthSeedData();

    $masters = DB::table('commission_months')
      ->orderByDesc('year')
      ->orderByDesc('id')
      ->get();

    if ($masters->isEmpty()) {
      return [];
    }

    $details = DB::table('commission_month_details')
      ->whereIn('commission_month_id', $masters->pluck('id')->all())
      ->orderBy('month_number')
      ->get()
      ->groupBy('commission_month_id');

    $logsByRecord = $this->getCommissionMonthLogsByRecordIds($masters->pluck('id')->all());

    return $masters
      ->map(function ($master) use ($details, $logsByRecord) {
        $months = collect($details->get($master->id, []))
          ->map(function ($detail) {
            return [
              'monthNumber' => (int) $detail->month_number,
              'monthName' => $detail->month_name,
              'monthNameAmharic' => $detail->month_name_amharic,
              'startDate' => $detail->start_date_eth,
              'endDate' => $detail->end_date_eth,
              'startDateGregorian' => $detail->start_date_gc,
              'endDateGregorian' => $detail->end_date_gc,
              'status' => $detail->status,
            ];
          })
          ->values()
          ->all();

        return [
          'id' => $master->id,
          'year' => (string) $master->year,
          'status' => $master->status,
          'description' => $master->description,
          'months' => $months,
          'logs' => $logsByRecord[$master->id] ?? [],
        ];
      })
      ->values()
      ->all();
  }

  private function getCommissionMonthOptionSettings(): array
  {
    $settings = [
      'option_visible' => true,
      'use_custom' => false,
    ];

    if (!Schema::hasTable('commission_month_settings')) {
      return $settings;
    }

    $storedSettings = DB::table('commission_month_settings')
      ->whereIn('setting_key', ['option_visible', 'use_custom'])
      ->pluck('setting_value', 'setting_key');

    if ($storedSettings->has('option_visible')) {
      $settings['option_visible'] = (bool) (int) $storedSettings['option_visible'];
    }

    if ($storedSettings->has('use_custom')) {
      $settings['use_custom'] = (bool) (int) $storedSettings['use_custom'];
    }

    if (!$settings['option_visible']) {
      $settings['use_custom'] = false;
    }

    return $settings;
  }

  private function resolveCommissionReloadPeriod(string $ethiopianDateValue): array
  {
    $parsedEthDate = $this->parseCustomCommissionEthDate($ethiopianDateValue);

    if (!$parsedEthDate) {
      return [
        'month' => null,
        'year' => null,
      ];
    }

    $fallback = [
      'month' => (int) $parsedEthDate->getMonth(),
      'year' => (int) $parsedEthDate->getYear(),
    ];

    $settings = $this->getCommissionMonthOptionSettings();
    if (!$settings['option_visible'] || !$settings['use_custom']) {
      return $fallback;
    }

    $savedGregorian = Carbon::instance($parsedEthDate->toGregorian())->startOfDay();

    foreach ($this->fetchCommissionMonthRecords() as $record) {
      if (($record['status'] ?? 'Active') !== 'Active') {
        continue;
      }

      foreach ($record['months'] ?? [] as $month) {
        if (($month['status'] ?? 'Active') !== 'Active') {
          continue;
        }

        $startEth = $month['startDate'] ?? null;
        $endEth = $month['endDate'] ?? null;
        if (!$startEth || !$endEth) {
          continue;
        }

        $startParsed = $this->parseCustomCommissionEthDate($startEth);
        $endParsed = $this->parseCustomCommissionEthDate($endEth);

        if (!$startParsed || !$endParsed) {
          continue;
        }

        $startGregorian = Carbon::instance($startParsed->toGregorian())->startOfDay();
        $endGregorian = Carbon::instance($endParsed->toGregorian())->startOfDay();

        if ($savedGregorian->betweenIncluded($startGregorian, $endGregorian)) {
          return [
            'month' => (int) ($month['monthNumber'] ?? $fallback['month']),
            'year' => (int) ($record['year'] ?? $fallback['year']),
          ];
        }
      }
    }

    return $fallback;
  }

  public function getCommissionMonthSettings()
  {
    return response()->json([
      'success' => true,
      'settings' => $this->getCommissionMonthOptionSettings(),
    ]);
  }

  public function getCommissionMonthRecords()
  {
    return response()->json([
      'success' => true,
      'records' => $this->fetchCommissionMonthRecords(),
    ]);
  }

  public function saveCommissionMonthSettings(Request $request)
  {
    if (!Schema::hasTable('commission_month_settings')) {
      return response()->json(
        [
          'success' => false,
          'message' => 'Commission month settings table is missing. Please run migrations.',
        ],
        500
      );
    }

    $optionVisible = $request->boolean('option_visible');
    $useCustom = $optionVisible ? $request->boolean('use_custom') : false;

    DB::table('commission_month_settings')->updateOrInsert(
      ['setting_key' => 'option_visible'],
      ['setting_value' => $optionVisible ? '1' : '0', 'updated_at' => now(), 'created_at' => now()]
    );

    DB::table('commission_month_settings')->updateOrInsert(
      ['setting_key' => 'use_custom'],
      ['setting_value' => $useCustom ? '1' : '0', 'updated_at' => now(), 'created_at' => now()]
    );

    return response()->json([
      'success' => true,
      'settings' => [
        'option_visible' => $optionVisible,
        'use_custom' => $useCustom,
      ],
    ]);
  }

  public function saveCommissionMonth(Request $request)
  {
    if (!Schema::hasTable('commission_months') || !Schema::hasTable('commission_month_details')) {
      return response()->json(
        [
          'success' => false,
          'message' => 'Commission month tables are missing. Please run migrations.',
        ],
        500
      );
    }

    $months = $request->input('months', []);
    if (is_string($months)) {
      $months = json_decode($months, true) ?? [];
    }

    $validator = Validator::make(array_merge($request->all(), ['months' => $months]), [
      'id' => 'nullable|integer|exists:commission_months,id',
      'year' => [
        'required',
        'integer',
        'min:1',
        Rule::unique('commission_months', 'year')->ignore($request->input('id')),
      ],
      'status' => 'required|string|in:Active,Inactive',
      'description' => 'nullable|string',
      'months' => 'required|array|size:13',
      'months.*.monthNumber' => 'required|integer|min:1|max:13',
      'months.*.monthName' => 'nullable|string|max:100',
      'months.*.monthNameAmharic' => 'nullable|string|max:100',
      'months.*.startDate' => 'nullable|string|max:20',
      'months.*.endDate' => 'nullable|string|max:20',
      'months.*.status' => 'required|string|in:Active,Inactive',
    ]);

    if ($validator->fails()) {
      return response()->json(
        [
          'success' => false,
          'errors' => $validator->errors(),
        ],
        422
      );
    }

    $normalizedMonths = [];
    foreach ($months as $month) {
      $startDateEth = trim((string) ($month['startDate'] ?? ''));
      $endDateEth = trim((string) ($month['endDate'] ?? ''));

      if ($startDateEth === '' xor $endDateEth === '') {
        return response()->json(
          [
            'success' => false,
            'message' => 'Each configured month needs both Start Date and End Date.',
          ],
          422
        );
      }

      $startEth = $startDateEth !== '' ? $this->parseCustomCommissionEthDate($startDateEth) : null;
      $endEth = $endDateEth !== '' ? $this->parseCustomCommissionEthDate($endDateEth) : null;

      if (($startDateEth !== '' && !$startEth) || ($endDateEth !== '' && !$endEth)) {
        return response()->json(
          [
            'success' => false,
            'message' => 'Invalid Ethiopian date format in commission month details.',
          ],
          422
        );
      }

      $normalizedMonths[] = [
        'month_number' => (int) $month['monthNumber'],
        'month_name' => $month['monthName'] ?? '',
        'month_name_amharic' => $month['monthNameAmharic'] ?? '',
        'start_date_eth' => $startDateEth !== '' ? $startDateEth : null,
        'end_date_eth' => $endDateEth !== '' ? $endDateEth : null,
        'start_date_gc' => $startEth ? Carbon::instance($startEth->toGregorian())->format('Y-m-d') : null,
        'end_date_gc' => $endEth ? Carbon::instance($endEth->toGregorian())->format('Y-m-d') : null,
        'status' => $month['status'] ?? 'Active',
      ];
    }

    DB::beginTransaction();

    try {
      $userId = auth()->id();
      $recordId = $request->input('id');
      $isUpdate = !empty($recordId);

      if ($isUpdate) {
        DB::table('commission_months')
          ->where('id', $recordId)
          ->update([
            'year' => (int) $request->input('year'),
            'status' => $request->input('status'),
            'description' => $request->input('description'),
            'users_id' => $userId,
            'updated_at' => now(),
          ]);

        DB::table('commission_month_details')
          ->where('commission_month_id', $recordId)
          ->delete();
      } else {
        $recordId = DB::table('commission_months')->insertGetId([
          'year' => (int) $request->input('year'),
          'status' => $request->input('status'),
          'description' => $request->input('description'),
          'users_id' => $userId,
          'created_at' => now(),
          'updated_at' => now(),
        ]);
      }

      $detailRows = array_map(function ($month) use ($recordId) {
        return [
          'commission_month_id' => $recordId,
          'month_number' => $month['month_number'],
          'month_name' => $month['month_name'],
          'month_name_amharic' => $month['month_name_amharic'],
          'start_date_eth' => $month['start_date_eth'],
          'end_date_eth' => $month['end_date_eth'],
          'start_date_gc' => $month['start_date_gc'],
          'end_date_gc' => $month['end_date_gc'],
          'status' => $month['status'],
          'created_at' => now(),
          'updated_at' => now(),
        ];
      }, $normalizedMonths);

      DB::table('commission_month_details')->insert($detailRows);

      $action = $isUpdate ? 'Updated Commission Month' : 'Created Commission Month';
      $status = $isUpdate ? 'Updated' : 'Created';
      $reason = ($isUpdate ? 'Updated' : 'Created') . ' commission month for Ethiopian year ' . $request->input('year');
      $this->logCommissionMonthAction($recordId, $action, $status, $reason, $userId);

      DB::commit();

      return response()->json([
        'success' => true,
        'message' => $isUpdate ? 'Commission month updated successfully.' : 'Commission month created successfully.',
        'records' => $this->fetchCommissionMonthRecords(),
      ]);
    } catch (\Throwable $e) {
      DB::rollBack();

      return response()->json(
        [
          'success' => false,
          'message' => 'Failed to save commission month.',
          'error' => $e->getMessage(),
        ],
        500
      );
    }
  }

  private function parseCustomCommissionEthDate(?string $value)
  {
    if (!$value || !preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{3,4})$/', $value, $matches)) {
      return null;
    }

    $day = (int) $matches[1];
    $month = (int) $matches[2];
    $year = (int) $matches[3];

    if ($month < 1 || $month > 13) {
      return null;
    }

    $daysInMonth = $month === 13 ? (($year + 1) % 4 === 0 ? 6 : 5) : 30;

    if ($day < 1 || $day > $daysInMonth) {
      return null;
    }

    return DateTimeFactory::of($year, $month, $day);
  }

  private function getCommissionDateRange(Request $request, int $year, int $month): array
  {
    $ethStart = DateTimeFactory::of($year, $month, 1);
    $daysInMonth = $month == 13 ? ($ethStart->isLeapYear() ? 6 : 5) : 30;
    $ethEnd = DateTimeFactory::of($year, $month, $daysInMonth);
    $usingCustomMonth = false;

    if ((int) $request->input('use_custom_month') === 1) {
      $customStart = $this->parseCustomCommissionEthDate($request->input('custom_start_eth'));
      $customEnd = $this->parseCustomCommissionEthDate($request->input('custom_end_eth'));

      if ($customStart && $customEnd) {
        $startGregorian = Carbon::instance($customStart->toGregorian())->startOfDay();
        $endGregorian = Carbon::instance($customEnd->toGregorian())->startOfDay();

        if ($startGregorian->lte($endGregorian)) {
          $ethStart = $customStart;
          $ethEnd = $customEnd;
          $usingCustomMonth = true;
        }
      }
    }

    return [
      'ethStart' => $ethStart,
      'ethEnd' => $ethEnd,
      'startGregorian' => Carbon::instance($ethStart->toGregorian())->format('Y-m-d'),
      'endGregorian' => Carbon::instance($ethEnd->toGregorian())->format('Y-m-d'),
      'dates' => $this->buildCommissionDatesBetween($ethStart, $ethEnd),
      'usingCustomMonth' => $usingCustomMonth,
    ];
  }

  private function buildCommissionDatesBetween($ethStart, $ethEnd): array
  {
    $startGregorian = Carbon::instance($ethStart->toGregorian())->startOfDay();
    $endGregorian = Carbon::instance($ethEnd->toGregorian())->startOfDay();
    $dates = [];

    for ($date = $startGregorian->copy(); $date->lte($endGregorian); $date->addDay()) {
      $ethDate = DateTimeFactory::fromDateTime($date);

      $dates[] = [
        'day' => $ethDate->getDay(),
        'eth_month_name' => $ethDate->format('M'),
        'month' => $ethDate->format('M'),
        'gregorian_date' => $date->format('Y-m-d'),
        'full_date' => $ethDate->format('Y-m-d'),
      ];
    }

    return $dates;
  }

  private function getCommissionSummaryCounts(string $startDate, string $endDate): array
  {
    $summaryQuery = DB::table('commision_employes')->whereBetween('date', [$startDate, $endDate]);

    return [
      'approved' => (clone $summaryQuery)->where('statuses_id', 15)->count(),
      'pending' => (clone $summaryQuery)->where('statuses_id', 1)->count(),
      'verified' => (clone $summaryQuery)->where('statuses_id', 2)->count(),
      'draft' => (clone $summaryQuery)->where('statuses_id', 11)->count(),
      'total' => (clone $summaryQuery)->count(),
    ];
  }

  public function index(Request $request)
  {
    $host = env('APP_URL');

    // 1. Basic Data Fetches
    $items = DB::table('regitems')->get();
    $employees = DB::table('employees')->get();
    // dd($employees);
    $spa_catagories = DB::table('categories')
      ->where('type', 'spa')
      ->get();
    $modules = DB::table('modules')->get();

    $services = DB::table('services')
      ->join('statuses', 'services.statuses_id', '=', 'statuses.id')
      ->select('services.id', 'services.ServiceName as service_name', 'statuses.StatusName as status_name')
      ->where('services.statuses_id', '!=', 10)
      ->get();

    /*
    |--------------------------------------------------------------------------
    | Ethiopian Calendar Logic (Fixing the Undefined Variable)
    |--------------------------------------------------------------------------
    */

    // Get current Ethiopian date as reference
    $ethToday = DateTimeFactory::now();
    $year = $request->year ?? $ethToday->getYear();
    $month = $request->month ?? $ethToday->getMonth();

    // Fix: Define $active_month for the view (Converted to Gregorian Carbon instance)
    $ethBaseDate = DateTimeFactory::of($year, $month, 1);
    $active_month = Carbon::instance($ethBaseDate->toGregorian());

    // Generate Ethiopian Months (1 to 13)
    $months = [];
    for ($m = 1; $m <= 13; $m++) {
      $tempEth = DateTimeFactory::of($year, $m, 1);
      $months[] = [
        'month_name' => $tempEth->format('F'),
        'month_number' => $m,
        'full_month' => "$year-$m",
      ];
    }

    // Days in selected Ethiopian Month
    $ethDateInstance = DateTimeFactory::of($year, $month, 1);
    $daysInMonth = $month == 13 ? ($ethDateInstance->isLeapYear() ? 6 : 5) : 30;
    $dateRange = $this->getCommissionDateRange($request, $year, $month);
    $summaryCounts = $this->getCommissionSummaryCounts(
      $dateRange['ethStart']->format('Y-m-d'),
      $dateRange['ethEnd']->format('Y-m-d')
    );

    $dates = [];
    for ($day = 1; $day <= $daysInMonth; $day++) {
      $ethDate = DateTimeFactory::of($year, $month, $day);
      $dates[] = [
        'month' => $ethDate->format('M'),
        'day' => $day,
        'full_date' => $ethDate->toGregorian()->format('Y-m-d'),
      ];
    }

    // 3. Commissions & Employees
    $employees = DB::table('employees')
      ->where('status', 'Active')
      ->select('id', 'name as fullname', 'EmployeeID as employee_id')
      ->get();

    $employees_date_commision = DB::table('commision_employe_details')
      ->select('employees_id', 'date')
      ->get();

    $commissionMap = [];
    foreach ($employees_date_commision as $row) {
      $commissionMap[$row->employees_id][$row->date] = true;
    }

    $commissionSummary = DB::table('commision_employe_details')
      ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(price) as total")
      ->groupBy('month')
      ->pluck('total', 'month')
      ->toArray();

    // 4. Modules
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

    $module_stats = DB::table('modules')
      ->leftJoin('clients_modules', 'modules.id', '=', 'clients_modules.modules_id')
      ->leftJoin('memberships', 'clients_modules.memberships_id', '=', 'memberships.id')
      ->select('modules.name', DB::raw('COUNT(DISTINCT clients_modules.memberships_id) as client_count'))
      ->groupBy('modules.id', 'modules.name')
      ->get();
    $ethiopianNow = DateTimeFactory::fromDateTime(now());

    $currentEthiopianYear = $ethiopianNow->getYear();
    $currentEthiopianMonth = $ethiopianNow->getMonth();
    $currentEthiopianDay = $ethiopianNow->getDay();
    $currentEthiopianFullDate = $ethiopianNow->format('Y-m-d');
    // 5. Return View
    return view('commision.commission', [
      'months' => $months,
      'commissionMonthSettings' => $this->getCommissionMonthOptionSettings(),
      'commissionMonthRecords' => $this->fetchCommissionMonthRecords(),
      'commissionSummary' => $commissionSummary,
      'year' => $year,
      'selectedMonth' => $month,
      'currentEthiopianFullDate' => $currentEthiopianFullDate,
      'currentEthiopianYear' => $currentEthiopianYear,
      'currentEthiopianMonth' => $currentEthiopianMonth,
      'currentEthiopianDay' => $currentEthiopianDay,
      'active_month' => $active_month, // Now defined!
      'services' => $services,
      'daysInMonth' => $daysInMonth,
      'commissionMap' => $commissionMap,
      'employees_date_commision' => $employees_date_commision,
      'dates' => $dates,
      'employees' => $employees,
      'approved_commissions' => $summaryCounts['approved'],
      'pending_commissions' => $summaryCounts['pending'],
      'verified_commissions' => $summaryCounts['verified'],
      'draft_commissions' => $summaryCounts['draft'],
      'total_commissions' => $summaryCounts['total'],
      'active_client_modules' => $active_client_modules,
      'inactive_client_modules' => $inactive_client_modules,
      'module_stats' => $module_stats,
      'host' => $host,
      'modules' => $modules,
      'spa_categories' => $spa_catagories,
      'items' => $items,
      'employees' => $employees,
    ]);
  }

  public function commission_summary(Request $request)
  {
    $ethToday = DateTimeFactory::now();
    $year = (int) ($request->query('year') ?? $ethToday->getYear());
    $month = (int) ($request->query('month') ?? $ethToday->getMonth());

    $dateRange = $this->getCommissionDateRange($request, $year, $month);
    $summaryCounts = $this->getCommissionSummaryCounts(
      $dateRange['ethStart']->format('Y-m-d'),
      $dateRange['ethEnd']->format('Y-m-d')
    );

    return response()->json([
      'approved_commissions' => $summaryCounts['approved'],
      'pending_commissions' => $summaryCounts['pending'],
      'verified_commissions' => $summaryCounts['verified'],
      'draft_commissions' => $summaryCounts['draft'],
      'total_commissions' => $summaryCounts['total'],
      'start_date' => $dateRange['ethStart']->format('Y-m-d'),
      'end_date' => $dateRange['ethEnd']->format('Y-m-d'),
      'using_custom_month' => $dateRange['usingCustomMonth'],
    ]);
  }

  public function spa_employee_list()
  {
    $employees = DB::table('employees')
      ->where('employees.status', 'Active')
      ->select('employees.id', 'employees.Name as fullname', 'employees.EmployeeID as employee_id')
      ->get();

    return DataTables::of($employees)
      ->addIndexColumn()
      ->make(true);
  }
  public function autocomplete(Request $request)
  {
    $q = trim($request->q);

    if ($q === '') {
      return response()->json(['html' => '']);
    }

    $employees = DB::table('employees')
      ->where('Status', 'Active') // ✅ CORRECT column
      ->whereRaw('LOWER(Name) LIKE ?', ['%' . strtolower($q) . '%'])
      ->limit(10)
      ->get();

    return response()->json([
      'html' => view('partials.employee_autocomplete', compact('employees'))->render(),
    ]);
  }

  public function save_commission(Request $request)
  {
    // dd($request->all());
    $commission_parent = null;
    // -------------------------
    // VALIDATION (Same as yours)
    // -------------------------
    $validator = Validator::make($request->all(), [
      // 'employee_name' => 'required|exists:employees,id',
      'commision_id' => 'nullable',
      'employee_name' => 'required_without:commision_id|exists:employees,id',
      'date' => 'required',
      'tiket_number' => [
        'required',
        'string',
        'max:50',
        Rule::unique('commision_employes', 'tiket_number')->ignore($request->commision_id, 'id'),
      ],
      'employee_status' => 'required|integer',
      'services.terapist' => 'required|array|min:1',
      'price.number' => 'required|array',
      'commission.number' => 'required|array',
    ]);

    if ($validator->fails()) {
      return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
    }

    $user = Auth::user();
    $userId = $user ? $user->id : null;
    $dateForEth = Carbon::createFromFormat('d/m/Y', $request->date_eth)->format('Y-m-d');
    DB::beginTransaction();

    try {
      $dateForEth = Carbon::createFromFormat('d/m/Y', $request->date_eth)->format('Y-m-d');

      if ($request->commision_id) {
        $commission_parent = DB::table('commision_employes')
          ->where('id', $request->commision_id)
          ->first();

        $parentId = $request->commision_id;
        $actionVerb = 'Edited';

        DB::table('commision_employes')
          ->where('id', $parentId)
          ->update([
            'employees_id' => $request->employee_name,
            'date' => $dateForEth, // Keep original date for details consistency
            'tiket_number' => $request->tiket_number,
            'remark' => $request->remark_commission,
            'users_id' => $userId,
            'updated_at' => now(),
          ]);

        DB::table('commision_employe_details')
          ->where('commision_employes_id', $parentId)
          ->delete();
      } else {
        $actionVerb = 'Created';
        $parentId = DB::table('commision_employes')->insertGetId([
          'employees_id' => $request->employee_name,
          'date' => $dateForEth,
          'tiket_number' => $request->tiket_number,
          'remark' => $request->remark_commission,
          'statuses_id' => 11, // Draft
          'users_id' => $userId,
          'created_at' => now(),
          'updated_at' => now(),
        ]);

        $commission_parent = DB::table('commision_employes')
          ->where('id', $parentId)
          ->first();
      }

      // Insert details (your existing loop)
      foreach ($request->services['terapist'] as $index => $serviceId) {
        // Fetch service to check if it's a Range service
        $service = DB::table('services')
          ->where('id', $serviceId)
          ->first();

        // 1. Get the raw type from the request for this specific index
        $manualType = $request->terapist['type'][$index] ?? 'Type';

        // 2. Determine the Commission Logic
        if ($service && $service->commission_type == 1) {
          $finalType = 'Range';
        } else {
          // 3. Standard Therapist Type Logic
          switch ($manualType) {
            case 'Assistant':
              $finalType = 'Assistant';
              break;
            case 'Main':
              $finalType = 'Main';
              break;
            case 'Type':
              $finalType = 'Type';
              break;
            default:
              // Missing data falls back to Main for normal flat commissions.
              $finalType = 'Main';
              break;
          }
        }

        // Now $finalType will correctly reflect: 0 -> "Main" (from Type), 1 -> "Main", 2 -> "Main"

        DB::table('commision_employe_details')->insert([
          'commision_employes_id' => $parentId,
          'employees_id' => $request->employee_name,
          'service_id' => $serviceId,
          'terapist_type' => $finalType,
          'price' => $request->price['number'][$index] ?? 0,
          'commison' => $request->commission['number'][$index] ?? 0,
          'date' => $dateForEth,
          'tiket_number' => $commission_parent->tiket_number,
          'statuses_id' => $commission_parent->statuses_id ?? 11,
          'users_id' => $userId,
          'created_at' => now(),
          'updated_at' => now(),
        ]);
      }

      // Log action
      DB::table('actions')->insert([
        'user_id' => $userId,
        'pageid' => $parentId,
        'pagename' => 'commission_page',
        'action' => $actionVerb,
        'status' => $request->employee_status,
        'time' => Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
        'reason' => $actionVerb . ' Employee Commission Ticket #' . $request->tiket_number,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      DB::commit();

      // ==================== IMPORTANT: Return the month ====================

      $reloadPeriod = $this->resolveCommissionReloadPeriod($request->date_eth);
      $monthNumber = $reloadPeriod['month'];
      $yearNumber = $reloadPeriod['year'];

      return response()->json([
        'status' => 'success',
        'message' => "Commission $actionVerb successfully",
        'month' => $monthNumber, // ← Crucial for frontend
        'year' => $yearNumber,
      ]);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(
        [
          'status' => 'error',
          'message' => 'Failed to save commission',
          'error' => $e->getMessage(),
        ],
        500
      );
    }
  }
  public function employee_commision_show_information(Request $request, $id, $month)
  {
    $year = (int) ($request->query('year') ?? DateTimeFactory::now()->getYear());
    $dateRange = $this->getCommissionDateRange($request, $year, (int) $month);
    $useCustomMonth = $dateRange['usingCustomMonth'];
    $ethStart = $dateRange['ethStart'];
    $ethEnd = $dateRange['ethEnd'];
    $ethMonthBaseDate = DateTimeFactory::of($year, (int) $month, 1);
    $commissionMonthLabel = $ethMonthBaseDate->format('F') . ' ' . $year;
    $commissionDateRangeLabel =
      $this->formatCommissionEthDate($ethStart->getYear(), $ethStart->getMonth(), $ethStart->getDay()) .
      ' - ' .
      $this->formatCommissionEthDate($ethEnd->getYear(), $ethEnd->getMonth(), $ethEnd->getDay());
    // $employee = DB::table('employees')
    //   ->where('id', $id)
    //   ->select('id', 'Name as fullname', 'EmployeeID as employee_id')
    //   ->first();

    $employee = DB::table('commision_employes')
      ->join('employees', 'commision_employes.employees_id', '=', 'employees.id')
      ->where('commision_employes.employees_id', $id)
      ->select(
        DB::raw('CONCAT(employees.Name, "-", employees.EmployeeID) as fullname_with_id'),
        'employees.EmployeeID as employee_id',
        'employees.Name as fullname',
        'commision_employes.id',
        'commision_employes.date',
        'commision_employes.remark'
      )
      // ->whereRaw("DATE_FORMAT(commision_employes.date, '%Y-%m') = ?", [$month])
      ->when(
        $useCustomMonth,
        fn($query) => $query->whereBetween('commision_employes.date', [
          $ethStart->format('Y-m-d'),
          $ethEnd->format('Y-m-d'),
        ]),
        fn($query) => $query->whereRaw('MONTH(commision_employes.date) = ?', [$month])
      )
      ->first();
    // dd($employee);

    if (!$employee) {
      return response()->json(['status' => 'error', 'message' => 'Employee not found'], 404);
    }

    $approvedSnapshots = collect();
    $approvedSnapshotDetailIds = [];

    if ($this->hasApprovedCommissionSnapshotsTable()) {
      $approvedSnapshots = DB::table('approved_employee_commission_snapshots')
        ->where('employees_id', $id)
        ->when(
          $useCustomMonth,
          fn($query) => $query->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')]),
          fn($query) => $query->whereRaw('MONTH(date) = ?', [$month])
        )
        ->select(
          'employee_name',
          'commision_employe_details_id as commission_detail_id',
          'service_name',
          'service_id',
          'status_name',
          'status_name as com_status',
          'commission_type',
          'date',
          'tiket_number',
          'price',
          'commison',
          'commission_amount as approved_commission_amount',
          'statuses_id',
          'terapist_type',
          'remark',
          DB::raw('1 as is_snapshot')
        )
        ->orderBy('date', 'asc')
        ->get();

      $approvedSnapshotDetailIds = $approvedSnapshots
        ->pluck('commission_detail_id')
        ->filter()
        ->all();
    }

    $commision_details_flat = DB::table('commision_employe_details')

      ->join('employees', 'commision_employe_details.employees_id', '=', 'employees.id')

      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')

      // Join services (YOU MISSED THIS)
      ->join('services', 'commision_employe_details.service_id', '=', 'services.id')

      // Parent commission status
      ->join('statuses as com_status', 'commision_employes.statuses_id', '=', 'com_status.id')

      // Detail status
      ->join('statuses as detail_status', 'commision_employe_details.statuses_id', '=', 'detail_status.id')

      ->where('services.commission_type', 0)
      ->where('commision_employe_details.employees_id', $id)
      ->when(!empty($approvedSnapshotDetailIds), function ($query) use ($approvedSnapshotDetailIds) {
        $query->whereNotIn('commision_employe_details.id', $approvedSnapshotDetailIds);
      })

      // ->whereRaw("DATE_FORMAT(commision_employe_details.date, '%Y-%m') = ?", [$month])
      ->when(
        $useCustomMonth,
        fn($query) => $query->whereBetween('commision_employe_details.date', [
          $ethStart->format('Y-m-d'),
          $ethEnd->format('Y-m-d'),
        ]),
        fn($query) => $query->whereRaw('MONTH(commision_employe_details.date) = ?', [$month])
      )

      ->select(
        'employees.Name as employee_name',
        'commision_employe_details.id as commission_detail_id',
        'services.ServiceName as service_name',
        'services.id as service_id',

        'detail_status.StatusName as status_name',
        'com_status.StatusName as com_status',

        DB::raw("
            CASE
                WHEN services.commission_type = 0 THEN 'Flat'
                WHEN services.commission_type = 1 THEN 'Range'
                ELSE 'N/A'
            END AS commission_type
        "),

        'commision_employe_details.date',
        'commision_employes.tiket_number',
        'commision_employe_details.price',
        'commision_employe_details.commison',
        'commision_employe_details.statuses_id',
        'commision_employe_details.terapist_type',
        'commision_employe_details.remark',
        DB::raw('NULL as approved_commission_amount'),
        DB::raw('0 as is_snapshot')
      )
      ->orderBy('commision_employes.date', 'asc')

      ->get();

    $commision_details_range = DB::table('commision_employe_details')
      ->join('employees', 'commision_employe_details.employees_id', '=', 'employees.id')
      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')
      ->join('services', 'commision_employe_details.service_id', '=', 'services.id')

      // Parent commission status
      ->join('statuses as com_status', 'commision_employes.statuses_id', '=', 'com_status.id')

      // Detail row status
      ->join('statuses as detail_status', 'commision_employe_details.statuses_id', '=', 'detail_status.id')

      // ->whereRaw("DATE_FORMAT(commision_employe_details.date, '%Y-%m') = ?", [$month])
      ->when(
        $useCustomMonth,
        fn($query) => $query->whereBetween('commision_employe_details.date', [
          $ethStart->format('Y-m-d'),
          $ethEnd->format('Y-m-d'),
        ]),
        fn($query) => $query->whereRaw('MONTH(commision_employe_details.date) = ?', [$month])
      )
      ->where('services.commission_type', 1)
      ->where('commision_employe_details.employees_id', $id)
      ->when(!empty($approvedSnapshotDetailIds), function ($query) use ($approvedSnapshotDetailIds) {
        $query->whereNotIn('commision_employe_details.id', $approvedSnapshotDetailIds);
      })

      ->select(
        'employees.Name as employee_name',
        'commision_employe_details.id as commission_detail_id',

        'com_status.StatusName as com_status', // header status
        'detail_status.StatusName as status_name', // detail status

        'services.ServiceName as service_name',
        'services.id as service_id',

        DB::raw("
            CASE
                WHEN services.commission_type = 0 THEN 'Flat'
                WHEN services.commission_type = 1 THEN 'Range'
                ELSE 'N/A'
            END AS commission_type
        "),

        'commision_employe_details.date',
        'commision_employes.tiket_number',
        'commision_employe_details.price',
        'commision_employe_details.commison',
        'commision_employe_details.statuses_id',
        'commision_employe_details.terapist_type',
        'commision_employe_details.remark',
        DB::raw('NULL as approved_commission_amount'),
        DB::raw('0 as is_snapshot')
      )
      ->orderBy('commision_employes.date', 'asc')
      ->get();
    $commision_details_all = DB::table('commision_employe_details')
      ->join('employees', 'commision_employe_details.employees_id', '=', 'employees.id')
      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')
      ->join('services', 'commision_employe_details.service_id', '=', 'services.id')

      // Parent commission status
      ->join('statuses as com_status', 'commision_employes.statuses_id', '=', 'com_status.id')

      // Detail status
      ->join('statuses as detail_status', 'commision_employe_details.statuses_id', '=', 'detail_status.id')

      ->where('commision_employe_details.employees_id', $id)
      ->when(!empty($approvedSnapshotDetailIds), function ($query) use ($approvedSnapshotDetailIds) {
        $query->whereNotIn('commision_employe_details.id', $approvedSnapshotDetailIds);
      })

      // ->whereRaw("DATE_FORMAT(commision_employe_details.date, '%Y-%m') = ?", [$month])
      ->when(
        $useCustomMonth,
        fn($query) => $query->whereBetween('commision_employe_details.date', [
          $ethStart->format('Y-m-d'),
          $ethEnd->format('Y-m-d'),
        ]),
        fn($query) => $query->whereRaw('MONTH(commision_employe_details.date) = ?', [$month])
      )

      ->select(
        'employees.id as employee_id',
        'commision_employe_details.statuses_id',
        'employees.Name as employee_name',
        'commision_employe_details.id as commission_detail_id',
        'services.ServiceName as service_name',

        'detail_status.StatusName as status_name',
        'com_status.StatusName as com_status',

        DB::raw("
            CASE
                WHEN services.commission_type = 0 THEN 'Flat'
                WHEN services.commission_type = 1 THEN 'Range'
                ELSE 'N/A'
            END AS commission_type
        "),

        'commision_employe_details.date',
        'commision_employes.tiket_number',
        'commision_employe_details.price',
        'commision_employe_details.commison',
        'commision_employe_details.terapist_type',
        'commision_employe_details.remark',
        DB::raw('NULL as approved_commission_amount'),
        DB::raw('0 as is_snapshot')
      )
      ->orderBy('commision_employes.date', 'asc')
      ->get();

    $snapshotFlat = $approvedSnapshots->where('commission_type', 'Flat')->values();
    $snapshotRange = $approvedSnapshots->where('commission_type', 'Range')->values();

    $commision_details_flat = $commision_details_flat
      ->concat($snapshotFlat)
      ->sortBy([['date', 'asc'], ['tiket_number', 'asc']])
      ->values();

    $commision_details_range = $commision_details_range
      ->concat($snapshotRange)
      ->sortBy([['date', 'asc'], ['tiket_number', 'asc']])
      ->values();

    $commision_details_all = $commision_details_all
      ->concat($approvedSnapshots)
      ->sortBy([['date', 'asc'], ['tiket_number', 'asc']])
      ->values();
    $totalCount = $commision_details_all->count();

    $verifiedCount = $commision_details_all->where('statuses_id', 2)->count();
    $approvedCount = $commision_details_all->where('statuses_id', 15)->count();

    if ($totalCount > 0 && $approvedCount === $totalCount) {
      $generalStatus = 'Approved';
    } else {
      $generalStatus = 'Waiting';
    }
    // dd($totalCount, $verifiedCount, $approvedCount, $generalStatus);
    $commision_details_flat = $commision_details_flat->map(function ($item, $key) {
      $item->index = $key + 1; // 1-based index
      return $item;
    });

    $commision_details_range = $commision_details_range->map(function ($item, $key) {
      $item->index = $key + 1; // 1-based index
      return $item;
    });

    // --- FLAT SUMMARY BY TICKET ---
    $flat_summary = $commision_details_flat
      ->groupBy('tiket_number')
      ->map(function ($group, $ticket) {
        return [
          'tiket_number' => $ticket,
          'total_price' => $group->sum(fn($i) => floatval($i->price ?? 0)),
          'total_commission' => $group->sum(fn($i) => is_numeric($i->commison) ? floatval($i->commison) : 0),
        ];
      })
      ->values();

    // --- RANGE SUMMARY BY TICKET ---
    $range_summary = $commision_details_range
      ->groupBy('tiket_number')
      ->map(function ($group, $ticket) {
        return [
          'tiket_number' => $ticket,
          'total_price' => $group->sum(fn($i) => floatval($i->price ?? 0)),
          'total_commission' => $group->sum(fn($i) => is_numeric($i->commison) ? floatval($i->commison) : 0),
        ];
      })
      ->values();
    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.username as user')
      ->where('pagename', 'commission_page', 'users.username as user')
      ->where('pageid', $employee->id)
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json([
      'status' => 'success',
      'generalStatus' => $generalStatus,
      'commissionMonthLabel' => $commissionMonthLabel,
      'commissionDateRangeLabel' => $commissionDateRangeLabel,
      'actions' => $actions,
      'employee' => $employee,
      'commision_details_flat' => $commision_details_flat,
      'flat_summary' => $flat_summary,
      'commision_details_range' => $commision_details_range,
      'range_summary' => $range_summary,
    ]);
  }

  public function amend_commision_check($id, $month, $year, $subtotal)
  {
    $employees_commistions = DB::table('employees_commistions')
      ->where('employees_id', $id)
      ->where('month', $month)
      ->where('year', $year)
      ->select('id', 'flat_amount as flat_commision_amend', 'range_amount as range_commision_amend')
      ->first();

    $employees = DB::table('employees')
      ->where('id', $id)
      ->first();
    $employees = DB::table('employees')
      ->where('id', $id)
      ->first();
    $range = DB::table('range_services_details')
      ->where('range_services_id', $employees->range_services_id) // your parent id
      ->whereRaw('? BETWEEN `from` AND `to`', [$subtotal])
      ->orderByDesc('from') // optional but recommended
      ->first();

    // If no range found for this subtotal, fallback to employee's range_services_id
    if (!$range) {
      $range = (object) [
        'range_services_id' => $employees->range_services_id,
        // You can add other default fields if needed
      ];
    }

    return response()->json([
      'status' => 'success',
      'range' => $range,
      'employees_commistions' => $employees_commistions,
    ]);
  }
  public function commission_table(Request $request)
  {
    $ethToday = DateTimeFactory::now();

    $year = (int) ($request->query('year') ?? $ethToday->getYear());
    $month = (int) ($request->query('month') ?? $ethToday->getMonth());

    $dateRange = $this->getCommissionDateRange($request, $year, $month);
    $ethStart = $dateRange['ethStart'];
    $ethEnd = $dateRange['ethEnd'];
    $dates = $dateRange['dates'];
    $ethBaseDate = DateTimeFactory::of($year, $month, 1);
    $active_month = Carbon::instance($ethBaseDate->toGregorian());
    $ethiopianNow = DateTimeFactory::fromDateTime(now());
    $currentEthiopianYear = $ethiopianNow->getYear();
    $currentEthiopianMonth = $ethiopianNow->getMonth();
    $currentEthiopianDay = $ethiopianNow->getDay();
    $currentEthiopianFullDate = $ethiopianNow->format('Y-m-d');
    // Fetch commissions
    // $commissionMap = DB::table('commision_employes')
    //   ->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')])
    //   ->get()
    //   ->groupBy('employees_id')
    //   ->map(function ($items) {
    //     // keyBy('date') makes the date string the KEY of the array
    //     // transform(true) just gives a truthy value to each key
    //     return $items
    //       ->keyBy('date')
    //       ->map(fn($item) => true)
    //       ->toArray();
    //   })
    //   ->toArray();
    // Fetch commissions with their detail status summary
    $commissionMap = DB::table('commision_employe_details')
      ->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')])
      ->select('employees_id', 'date', 'statuses_id')
      ->get()
      ->groupBy('employees_id')
      ->map(function ($employeeDates) {
        return $employeeDates->groupBy('date')->map(function ($details) {
          $total = $details->count();
          $approvedCount = $details->where('statuses_id', 15)->count();
          $verifiedCount = $details->where('statuses_id', 2)->count();
          $voidCount = $details->whereIn('statuses_id', [12, 14, 5, 6, 7])->count();
          $draftCount = $details->where('statuses_id', 11)->count();
          $pendingCount = $details->where('statuses_id', 1)->count();

          if ($draftCount > 0) {
            return 'draft';
          }
          if ($pendingCount > 0) {
            return 'pending';
          }
          if ($total > 0 && $verifiedCount === $total) {
            return 'verified';
          }
          if ($total > 0 && $approvedCount === $total) {
            return 'approved';
          }
          if ($total > 0 && $voidCount === $total) {
            return 'void';
          }

          return 'warning';
        });
      })
      ->toArray();

    // 4. Get Today's date (Gregorian) to highlight the current day
    $todayGregorian = DateTimeFactory::now()
      ->toGregorian()
      ->format('Y-m-d');
    $employees = DB::table('employees')
      ->where('status', 'Active')
      ->select('id', 'Name as fullname', 'EmployeeID as employee_id')
      ->get();

    return view(
      'partials.commission_table',
      compact(
        'dates',
        'employees',
        'currentEthiopianFullDate',
        'active_month',
        'commissionMap',
        'year',
        'month',
        'todayGregorian'
      )
    );
  }
  public function commissionTablePartial(Request $request)
  {
    $ethToday = DateTimeFactory::now();

    $year = (int) ($request->query('year') ?? $ethToday->getYear());
    $month = (int) ($request->query('month') ?? $ethToday->getMonth());

    $dateRange = $this->getCommissionDateRange($request, $year, $month);
    $ethStart = $dateRange['ethStart'];
    $ethEnd = $dateRange['ethEnd'];
    $dates = $dateRange['dates'];
    $ethBaseDate = DateTimeFactory::of($year, $month, 1);
    $active_month = Carbon::instance($ethBaseDate->toGregorian());
    $ethiopianNow = DateTimeFactory::fromDateTime(now());
    $currentEthiopianYear = $ethiopianNow->getYear();
    $currentEthiopianMonth = $ethiopianNow->getMonth();
    $currentEthiopianDay = $ethiopianNow->getDay();
    $currentEthiopianFullDate = $ethiopianNow->format('Y-m-d');
    // Fetch commissions
    // $commissionMap = DB::table('commision_employes')
    //   ->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')])
    //   ->get()
    //   ->groupBy('employees_id')
    //   ->map(function ($items) {
    //     // keyBy('date') makes the date string the KEY of the array
    //     // transform(true) just gives a truthy value to each key
    //     return $items
    //       ->keyBy('date')
    //       ->map(fn($item) => true)
    //       ->toArray();
    //   })
    //   ->toArray();
    $commissionMap = DB::table('commision_employe_details')
      ->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')])
      ->select('employees_id', 'date', 'statuses_id')
      ->get()
      ->groupBy('employees_id')
      ->map(function ($employeeDates) {
        return $employeeDates->groupBy('date')->map(function ($details) {
          $total = $details->count();
          $approvedCount = $details->where('statuses_id', 15)->count();
          $verifiedCount = $details->where('statuses_id', 2)->count();
          $voidCount = $details->whereIn('statuses_id', [12, 14, 5, 6, 7])->count();
          $draftCount = $details->where('statuses_id', 11)->count();
          $pendingCount = $details->where('statuses_id', 1)->count();

          if ($draftCount > 0) {
            return 'draft';
          }
          if ($pendingCount > 0) {
            return 'pending';
          }
          if ($total > 0 && $verifiedCount === $total) {
            return 'verified';
          }
          if ($total > 0 && $approvedCount === $total) {
            return 'approved';
          }
          if ($total > 0 && $voidCount === $total) {
            return 'void';
          }

          return 'warning';
        });
      })
      ->toArray();

    // 4. Get Today's date (Gregorian) to highlight the current day
    $todayGregorian = DateTimeFactory::now()
      ->toGregorian()
      ->format('Y-m-d');
    $employees = DB::table('employees')
      ->where('status', 'Active')
      ->select('id', 'Name as fullname', 'EmployeeID as employee_id')
      ->get();

    return view(
      'partials.commission_table',
      compact(
        'dates',
        'employees',
        'currentEthiopianFullDate',
        'active_month',
        'commissionMap',
        'year',
        'month',
        'todayGregorian'
      )
    );
  }

  // Controller
  public function commissionByEmployee($month, $employeeId)
  {
    // $month = '2026-02'
    $commissions = DB::table('commision_employe_details')
      ->join('employees', 'commision_employe_details.employees_id', '=', 'employees.id')
      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')
      ->join('services', 'commision_employe_details.service_id', '=', 'services.id')
      ->whereRaw("DATE_FORMAT(commision_employe_details.date, '%Y-%m') = ?", [$month])
      ->select(
        'employees.Name as employee_name',
        'commision_employe_details.id as commission_detail_id',
        'services.name as service_name',
        DB::raw("
            CASE
                WHEN services.commission_type = 0 THEN 'Flat'
                WHEN services.commission_type = 1 THEN 'Range'
                ELSE 'N/A'
            END AS commission_type
        "),
        'commision_employe_details.date',
        'services.ServiceName as service_name',
        'commision_employe_details.price',
        'commision_employe_details.statuses_id',
        'commision_employe_details.remark'
      )
      ->get();

    return response()->json($commissions);
  }

  public function getMonthData($month)
  {
    $yearMonth = explode('-', $month);
    $year = $yearMonth[0];
    $month = $yearMonth[1];

    // Dates of the month
    $activeMonth = Carbon::createFromDate($year, $month, 1);
    $dates = [];
    for ($day = 1; $day <= $activeMonth->daysInMonth; $day++) {
      $date = $activeMonth->copy()->day($day);
      $dates[] = [
        'day' => $date->day,
        'month' => $date->format('M'),
        'full_date' => $date->format('Y-m-d'),
      ];
    }
    $ethStart = DateTimeFactory::of($year, $month, 1);
    $ethEnd = DateTimeFactory::of($year, $month, 30);

    // Employees
    $employees = DB::table('employees')
      ->where('status', 'Active')
      ->select('id', 'Name as fullname', 'EmployeeID as employee_id')
      ->get();

    // Commission Map
    $commissionMap = DB::table('commision_employes')
      ->whereBetween('date', [$ethStart->format('Y-m-d'), $ethEnd->format('Y-m-d')])
      ->get()
      ->groupBy('employees_id')
      ->map(function ($items) {
        // keyBy('date') makes the date string the KEY of the array
        // transform(true) just gives a truthy value to each key
        return $items
          ->keyBy('date')
          ->map(fn($item) => true)
          ->toArray();
      })
      ->toArray();
    return response()->json([
      'dates' => $dates,
      'employees' => $employees,
      'commissionMap' => $commissionMap,
    ]);
  }

  // public function get_commission(Request $request)
  // {
  //   $serviceId = $request->service_id;

  //   if (!$serviceId) {
  //     return response()->json([
  //       'commission' => 0,
  //     ]);
  //   }

  //   $service = DB::table('services')
  //     ->where('id', $serviceId)
  //     ->first();

  //   if (!$service) {
  //     return response()->json([
  //       'commission' => 0,
  //     ]);
  //   }

  //   $commissionValue = $service->commission_type == 1 ? 'Range' : 6;

  //   return response()->json([
  //     'commission' => $commissionValue,
  //   ]);
  // }
  public function get_commission(Request $request)
  {
    $serviceId = $request->service_id;
    $therapistTypes = $request->therapist_type; // array
    if (!$serviceId) {
      return response()->json(['commission' => 0]);
    }

    $service = DB::table('services')
      ->where('id', $serviceId)
      ->first();

    if (!$service) {
      return response()->json(['commission' => 0]);
    }

    $active_resource = DB::table('ingredients_terapists')
      ->where('statuses_id', 9)
      ->where('services_id', $serviceId)
      ->first();

    $therapist_commission = 0;
    $ingredient_cost = 0;
    $commmision_detail = null;
    $therapistRoles = [];
    if ($active_resource) {
      $therapistRoles = DB::table('terapist_services')
        ->where('ingredients_terapists_id', $active_resource->id)
        ->where('range_exist', 0)
        ->whereIn('statuses_id', [9, 'active'])
        ->whereNotNull('terapist')
        ->where('terapist', '!=', '')
        ->distinct()
        ->orderBy('terapist')
        ->pluck('terapist')
        ->values()
        ->all();

      if ($active_resource->is_range == 1) {
        // ✅ RANGE
        $range = DB::table('terapist_services')
          ->where('ingredients_terapists_id', $active_resource->id)
          ->where('range_exist', 1)
          // ->where('qty', '<=', $quantity)
          // ->where('to', '>=', $quantity)
          ->first();

        if ($range) {
          $therapist_commission = $range->commission;
        }
      } else {
        $therapistTypes = $request->therapist_type;
        if ($therapistTypes === 'Type') {
          $commmision_detail = DB::table('commision_employe_details')
            ->where('id', $request->details_id)
            ->first();
        } else {
          if (!is_array($therapistTypes)) {
            $therapistTypes = [$therapistTypes];
          }
          $therapistTypes = array_values(
            array_filter($therapistTypes, function ($value) {
              return $value !== null && $value !== '';
            })
          );

          $ingredient_cost = DB::table('ingredients_services')
            ->when(optional($active_resource)->id, function ($query) use ($active_resource) {
              $query->where('ingredients_terapists_id', $active_resource->id);
            })
            ->sum('total_cost');

          $therapistCommissionQuery = DB::table('terapist_services')
            ->where('ingredients_terapists_id', $active_resource->id)
            ->where('range_exist', 0);

          if (!empty($therapistTypes)) {
            $therapistCommissionQuery->whereIn('terapist', $therapistTypes);
          }

          $therapist_commission = $therapistCommissionQuery->sum('commission');
        }
      }
    }
    if ($commmision_detail != null) {
      $therapist_commission = $commmision_detail->commison;
      return response()->json([
        'commission' => $therapist_commission,
        'service_price' => $commmision_detail->price,
        'therapist_roles' => $therapistRoles,
      ]);
    } else {
      $commission_percentage = $service->price - $ingredient_cost;
      $commission_percentage = $commission_percentage * $therapist_commission;
      $commission_percentage = $commission_percentage / 100;

      $flat_price = $service->price - $ingredient_cost;

      $commissionValue = $service->commission_type == 1 ? 'Range' : $therapist_commission;

      return response()->json([
        'commission' => $commissionValue,

        'commission_percentage' => $service->commission_type == 1 ? 'Range' : $commission_percentage,
        'service_price' => $service->commission_type == 1 ? $service->price : $flat_price,
        'therapist_roles' => $therapistRoles,
      ]);
    }
  }

  public function get_commission_range(Request $request)
  {
    $serviceId = $request->service_id;

    $therapistTypes = $request->therapist_type; // array
    $quantity = $request->range_sum;
    if (!$serviceId) {
      return response()->json(['commission' => 0]);
    }

    $service = DB::table('services')
      ->where('id', $serviceId)
      ->first();

    if (!$service) {
      return response()->json(['commission' => 0]);
    }

    $active_resource = DB::table('ingredients_terapists')
      ->where('statuses_id', 9)
      ->where('services_id', $serviceId)
      ->first();

    $therapist_commission = 0;

    if ($active_resource) {
      if ($active_resource->is_range == 1) {
        // ✅ RANGE
        $range = DB::table('range_services_details')
          ->where('range_services_id', $service->range_services_id) // your parent id
          ->whereRaw('? BETWEEN `from` AND `to`', [$quantity])
          ->orderByDesc('from') // optional but recommended
          ->first();

        $commission = $range->commission ?? 0;

        $therapist_commission = $range->commission ?? 0;

        if ($range) {
          $therapist_commission = ($commission * $quantity) / 100;
        }
      } else {
        $therapistTypes = $request->therapist_type;

        if (!is_array($therapistTypes)) {
          $therapistTypes = [$therapistTypes];
        }
        $therapistTypes = array_values(
          array_filter($therapistTypes, function ($value) {
            return $value !== null && $value !== '';
          })
        );

        $therapistCommissionQuery = DB::table('terapist_services')
          ->where('ingredients_terapists_id', $active_resource->id)
          ->where('range_exist', 0);

        if (!empty($therapistTypes)) {
          $therapistCommissionQuery->whereIn('terapist', $therapistTypes);
        }

        $therapist_commission = $therapistCommissionQuery->sum('total_commission');
      }
    }

    $commissionValue = $service->commission_type == 1 ? $therapist_commission : $therapist_commission;

    return response()->json([
      'commission' => $commissionValue,
      'service_price' => $service->price,
    ]);
  }

  public function edit_range_flat($emp_id, $tiket, $date)
  {
    // dd($emp_id, $tiket, $date);
    $employee = DB::table('commision_employes')
      ->join('employees', 'commision_employes.employees_id', '=', 'employees.id')
      ->join('statuses', 'commision_employes.statuses_id', '=', 'statuses.id')
      ->where('commision_employes.employees_id', $emp_id)
      ->where('commision_employes.tiket_number', $tiket)
      ->whereDate('commision_employes.date', $date)
      ->select(
        'statuses.StatusName as status',
        'employees.Name as fullname',
        'employees.id as emp_id',
        'commision_employes.date',
        'commision_employes.remark',
        'commision_employes.id as commision_id'
      )
      ->first();

    $details = DB::table('commision_employe_details')
      ->join('commision_employes', 'commision_employe_details.commision_employes_id', '=', 'commision_employes.id')
      ->join('services', 'commision_employe_details.service_id', '=', 'services.id')
      ->where('commision_employe_details.employees_id', $emp_id)
      ->where('commision_employes.tiket_number', $tiket)
      ->whereDate('commision_employe_details.date', $date)
      ->select(
        'commision_employe_details.id',
        'services.ServiceName',
        'services.commission_type',
        'services.id as services_id',
        'commision_employe_details.terapist_type as terapist_type',
        'commision_employe_details.price',
        'commision_employe_details.commison',
        'commision_employe_details.remark'
      )
      ->get();

    return response()->json([
      'status' => 'success',
      'employee' => $employee,
      'details' => $details,
    ]);
  }
  public function updateStatus(Request $request)
  {
    // dd($request->all());
    $actionType = $request->input('action');
    $tickets = $request->input('tickets');
    $reason = $request->input('reason', 'Status updated via bulk authorization');
    $user = Auth::user();

    if (is_null($tickets) || !is_array($tickets)) {
      return response()->json(['error' => 'No tickets selected.'], 400);
    }

    try {
      DB::beginTransaction();

      foreach ($tickets as $item) {
        $tNum = $item['ticket'] ?? null;
        $tDate = $item['date'] ?? null;

        if (!$tNum || !$tDate) {
          continue;
        }

        // === KEY CHANGE: Check if we already processed this ticket ===
        $uniqueKey = $tNum; // Use ticket number as unique key
        // If you also want to consider date: $uniqueKey = $tNum . '-' . $tDate;

        if (isset($processedTickets[$uniqueKey])) {
          continue; // ← Skip if this ticket was already updated
        }

        // Mark this ticket as processed
        $processedTickets[$uniqueKey] = true;

        // Find the commission record
        $commissionRecord = DB::table('commision_employes')
          ->where('tiket_number', $tNum)
          ->whereDate('date', $tDate)
          ->first();

        if (!$commissionRecord) {
          continue;
        }

        $currentStatus = $commissionRecord->statuses_id;
        $newStatus = null;

        // ====================== STATUS TRANSITION LOGIC ======================
        if ($currentStatus == 1 && $actionType == 'void') {
          $newStatus = 5;
        } elseif ($currentStatus == 1 && $actionType == 'draft') {
          $newStatus = 11;
        } elseif ($currentStatus == 1 && $actionType == 'verify') {
          $newStatus = 2;
        } elseif ($currentStatus == 2 && $actionType == 'void') {
          $newStatus = 6;
        } elseif ($currentStatus == 15 && $actionType == 'void') {
          $newStatus = 7;
        } elseif ($currentStatus == 2 && $actionType == 'draft') {
          $newStatus = 1;
        } elseif ($currentStatus == 6 && $actionType == 'draft') {
          $newStatus = 2;
        } elseif ($currentStatus == 11 && $actionType == 'pending') {
          $newStatus = 1;
        } elseif ($currentStatus == 11 && $actionType == 'void') {
          $newStatus = 14;
        } elseif ($currentStatus == 5 && in_array($actionType, ['draft', 'undo_void'])) {
          $newStatus = 1;
        } elseif ($currentStatus == 6 && in_array($actionType, ['undo_void', 'verify'])) {
          $newStatus = 2;
        } elseif ($currentStatus == 14 && in_array($actionType, ['undo_void', 'draft'])) {
          $newStatus = 11;
        } elseif ($currentStatus == 7 && in_array($actionType, ['undo_void', 'verify'])) {
          $newStatus = 15;
        }

        // No valid transition → skip
        if (!$newStatus) {
          continue;
        }

        // ====================== PERFORM UPDATE (Only Once) ======================
        DB::table('commision_employes')
          ->where('id', $commissionRecord->id)
          ->update([
            'statuses_id' => $newStatus,
            'updated_at' => now(),
          ]);

        DB::table('commision_employe_details')
          ->where('commision_employes_id', $commissionRecord->id)
          ->update([
            'statuses_id' => $newStatus,
            'updated_at' => now(),
          ]);

        if ($currentStatus == 15 && $actionType == 'void') {
          $this->updateApprovedCommissionSnapshotStatus([$commissionRecord->id], $newStatus, 'Void(Approved)');
        } elseif ($currentStatus == 7 && in_array($actionType, ['undo_void', 'verify'])) {
          $this->updateApprovedCommissionSnapshotStatus([$commissionRecord->id], $newStatus, 'Approved');
        }

        // Log the action (only once)
        DB::table('actions')->insert([
          'user_id' => $user ? $user->id : null,
          'pageid' => $commissionRecord->id,
          'pagename' => 'commission_tiket_autorization',
          'action' => ucfirst($actionType) . ' (Bulk)',
          'status' => $actionType,
          'time' => Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
          'reason' => $reason ?? null,
          'created_at' => now(),
          'updated_at' => now(),
        ]);
      }

      DB::commit();
      // dd($newStatus, $currentStatus, $actionType, $commissionRecord);
      return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['error' => $e->getMessage()], 500);
    }
  }
  public function getTicketLogs(Request $request)
  {
    // 1. Find the commission ID first
    $commission = DB::table('commision_employes')
      ->where('tiket_number', $request->ticket)
      ->where('date', $request->date)
      ->first();

    if (!$commission) {
      return response()->json(['status' => 'error', 'logs' => []]);
    }

    // 2. Fetch all logs related to this commission ID
    $logs = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->where('pageid', $commission->id)
      ->whereIn('pagename', ['commission_page', 'commission_tiket_autorization'])
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.username as user')
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json([
      'status' => 'success',
      'logs' => $logs,
    ]);
  }
  public function getAmendmentLogs(Request $request)
  {
    $empid = $request->query('empid');
    $month = $request->query('month');
    $year = $request->query('year');

    // 1. Attempt to find the amendment record (optional, but good for context)
    $amendment = DB::table('employees_commistions')
      ->where('employees_id', $empid)
      ->where('month', $month)
      ->where('year', $year)
      ->where('commission_type', 'service')
      ->first();

    /**
     * Determine the ID to filter by.
     * If $amendment exists, we could use its ID,
     * but since you want to see history even after it's cleared,
     * using the $empid (Employee ID) as the 'pageid' is more reliable
     * if that's how you've been saving your logs.
     */
    $targetId = $amendment->employees_id ?? $empid;

    // 2. Fetch logs linked to this ID
    $logs = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      // Using $targetId ensures we don't call properties on a null object
      ->where('pageid', $empid)
      ->whereIn('pagename', ['commission_page', 'commission_tiket_autorization', 'commission_tiket_autorization'])

      // ->where('pagename', 'commission_manual_amendment')

      ->select('actions.action', 'actions.time', 'actions.reason', 'users.username as user')
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json([
      'status' => 'success',
      'logs' => $logs,
    ]);
  }
  // public function amendCommission(Request $request)
  // {
  //   $request->validate([
  //     'employee_id' => 'required|integer',
  //     'flat_commission' => 'nullable|numeric',
  //     'range_commission' => 'nullable|numeric',
  //     'year' => 'required|integer',
  //     'month' => 'required|integer',
  //   ]);

  //   $year = $request->year;
  //   $month = $request->month;

  //   // Ethiopian month names
  //   $ethiopianMonths = [
  //     1 => 'መስከረም',
  //     2 => 'ጥቅምት',
  //     3 => 'ኅዳር',
  //     4 => 'ታኅሣሥ',
  //     5 => 'ጥር',
  //     6 => 'የካቲት',
  //     7 => 'መጋቢት',
  //     8 => 'ሚያዝያ',
  //     9 => 'ግንቦት',
  //     10 => 'ሰኔ',
  //     11 => 'ሐምሌ',
  //     12 => 'ነሐሴ',
  //     13 => 'ጳጉሜን',
  //   ];

  //   $monthName = $ethiopianMonths[$month] ?? '';

  //   // Example Gregorian calculation (adjust as needed)
  //   $gregorianDate = $year == 2018 && $month == 6 ? 'February 2026' : 'Date TBD';

  //   $remark = "Manual amendment [ETH: {$monthName} {$year} | GR: {$gregorianDate}]";

  //   // Insert new or update existing for same employee, month, year
  //   DB::table('employees_commistions')->updateOrInsert(
  //     [
  //       'employees_id' => $request->employee_name,
  //       'year' => $year,
  //       'month' => $month,
  //       'commission_type' => 'service',
  //     ],
  //     [
  //       'flat_amount' => $request->flat_commission,
  //       'range_amount' => $request->range_commission,
  //       'remark' => $remark,
  //       'updated_at' => now(),
  //       'created_at' => now(), // only used if inserting new
  //     ]
  //   );

  //   return response()->json([
  //     'success' => true,
  //     'message' => 'Commission amended successfully',
  //   ]);
  // }
  // public function clearAmendCommission(Request $request)
  // {
  //   $request->validate([
  //     'employee_id' => 'required|integer',
  //     'year' => 'required|integer',
  //     'month' => 'required|integer',
  //   ]);

  //   $employeeId = $request->employee_name;
  //   $year = $request->year;
  //   $month = $request->month;

  //   $deleted = DB::table('employees_commistions')
  //     ->where('employees_id', $employeeId)
  //     ->where('year', $year)
  //     ->where('month', $month)
  //     ->where('commission_type', 'service')
  //     ->delete();

  //   if ($deleted) {
  //     return response()->json([
  //       'success' => true,
  //       'message' => 'Amended commission deleted successfully',
  //     ]);
  //   }

  //   return response()->json([
  //     'success' => false,
  //     'message' => 'No amended commission found to delete',
  //   ]);
  // }
  public function amendCommission(Request $request)
  {
    $request->validate([
      'employee_id' => 'required|integer',
      'flat_commission' => 'nullable|numeric',
      'range_commission' => 'nullable|numeric',
      'year' => 'required|integer',
      'month' => 'required|integer',
    ]);

    $user = Auth::user();
    $year = $request->year;
    $month = $request->month;
    $empId = $request->employee_id; // Using the validated employee_id

    $ethiopianMonths = [
      1 => 'መስከረም',
      2 => 'ጥቅምት',
      3 => 'ኅዳር',
      4 => 'ታኅሣሥ',
      5 => 'ጥር',
      6 => 'የካቲት',
      7 => 'መጋቢት',
      8 => 'ሚያዝያ',
      9 => 'ግንቦት',
      10 => 'ሰኔ',
      11 => 'ሐምሌ',
      12 => 'ነሐሴ',
      13 => 'ጳጉሜን',
    ];
    $monthName = $ethiopianMonths[$month] ?? '';
    $remark = "Manual amendment [ETH: {$monthName} {$year}]";

    try {
      DB::beginTransaction();

      $flat = $request->flat_commission;
      $range = $request->range_commission;

      // 1. Check if both are empty/zero to decide whether to Delete or Update/Insert
      if (($flat === null || $flat === '') && ($range === null || $range === '')) {
        // Find existing record to delete (and to get info for logging)
        $record = DB::table('employees_commistions')
          ->where(['employees_id' => $empId, 'year' => $year, 'month' => $month, 'commission_type' => 'service'])
          ->first();

        if ($record) {
          DB::table('employees_commistions')
            ->where('id', $record->id)
            ->delete();
          $actionVerb = 'Deleted Commission';
        } else {
          // Nothing to delete, nothing to update
          DB::rollBack();
          return response()->json(['success' => true, 'message' => 'No record found to remove']);
        }
      } else {
        // 2. Perform Update/Insert
        DB::table('employees_commistions')->updateOrInsert(
          ['employees_id' => $empId, 'year' => $year, 'month' => $month, 'commission_type' => 'service'],
          [
            'flat_amount' => $flat,
            'range_amount' => $range,
            'remark' => $remark,
            'updated_at' => now(),
            'created_at' => now(),
          ]
        );

        $record = DB::table('employees_commistions')
          ->where(['employees_id' => $empId, 'year' => $year, 'month' => $month])
          ->first();

        $actionVerb = 'Amend Commission';
      }

      // 3. Log Action (Only if we have a record context)
      DB::table('actions')->insert([
        'user_id' => $user ? $user->id : null,
        'pageid' => $empId, // Using $empId directly is safer
        'pagename' => 'commission_manual_amendment',
        'action' => $actionVerb,
        'status' => 'processed',
        'time' => Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
        'reason' => "Flat: {$flat}%, Range: {$range}%",
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      DB::commit();
      return response()->json(['success' => true, 'message' => 'Changes saved and logged successfully']);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
  }

  public function clearAmendCommission(Request $request)
  {
    $request->validate([
      'employee_id' => 'required|integer',
      'year' => 'required|integer',
      'month' => 'required|integer',
    ]);

    $user = Auth::user();
    $empId = $request->employee_id;

    // Get record before deleting so we have the ID for the log
    $record = DB::table('employees_commistions')
      ->where([
        'employees_id' => $empId,
        'year' => $request->year,
        'month' => $request->month,
        'commission_type' => 'service',
      ])
      ->first();

    if ($record) {
      DB::table('actions')->insert([
        'user_id' => $user ? $user->id : null,
        'pageid' => $record->employees_id,
        'pagename' => 'commission_manual_amendment',
        'action' => 'Clear Amendment',
        'status' => 'cleared',
        'time' => Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
        'reason' => 'User cleared custom commission values',
        'created_at' => now(),
      ]);

      DB::table('employees_commistions')
        ->where('id', $record->id)
        ->delete();

      return response()->json(['success' => true, 'message' => 'Amended commission deleted and logged']);
    }

    return response()->json(['success' => false, 'message' => 'No record found to clear'], 404);
  }
  // public function masterApprove(Request $request)
  // {
  //   $ticketNumbers = $request->ticket_numbers;
  //   $employeeId = $request->employee_name;
  //   $month = $request->month;
  //   $year = $request->year;

  //   if (empty($ticketNumbers)) {
  //     return response()->json(['error' => 'No tickets were selected.'], 400);
  //   }

  //   try {
  //     DB::beginTransaction();

  //     // 1. Get the parent tickets
  //     $query = DB::table('commision_employes')
  //       ->where('employees_id', $employeeId)
  //       ->whereMonth('date', $month)
  //       ->whereYear('date', $year)
  //       ->whereIn('tiket_number', $ticketNumbers);

  //     $tickets = $query->get();

  //     if ($tickets->isEmpty()) {
  //       return response()->json(['error' => 'No matching tickets found.'], 404);
  //     }

  //     // 2. Status safety check (ID 2 = Verified)
  //     $notVerified = $tickets->where('statuses_id', '!=', 2);
  //     if ($notVerified->count() > 0) {
  //       return response()->json(['error' => 'Some tickets are no longer in "Verified" status.'], 400);
  //     }

  //     // 3. Extract IDs for the child table update
  //     $parentIds = $tickets->pluck('id')->toArray();

  //     // 4. Update Parent Table
  //     $query->update([
  //       'statuses_id' => 15, // Master Approved
  //       'updated_at' => now(),
  //     ]);

  //     // 5. Update Child Table using whereIn
  //     DB::table('commision_employe_details')
  //       ->whereIn('commision_employes_id', $parentIds)
  //       ->update([
  //         'statuses_id' => 15,
  //         'updated_at' => now(),
  //       ]);

  //     DB::commit();

  //     return response()->json([
  //       'success' => true,
  //       'message' => count($ticketNumbers) . ' tickets and their details have been Master Approved.',
  //     ]);
  //   } catch (\Exception $e) {
  //     DB::rollBack();
  //     return response()->json(['error' => $e->getMessage()], 500);
  //   }
  // }
  public function masterApprove(Request $request)
  {
    $ticketNumbers = $request->ticket_numbers;
    $employeeId = $request->employee_name;
    $month = $request->month;
    $year = $request->year;
    $dateRange = $this->getCommissionDateRange($request, (int) $year, (int) $month);
    $targetStatus = $request->status_id; // Dynamic Status (15 or 2)
    $reason = $request->reason;
    $actionType = null;
    if ($request->status_id == 15) {
      $actionType = 'Approval';
    } else {
      $actionType = 'Undo Approve';
    }
    if (empty($ticketNumbers)) {
      return response()->json(['error' => 'No tickets were selected.'], 400);
    }

    try {
      DB::beginTransaction();

      // 1. Fetch tickets
      $query = DB::table('commision_employes')
        ->where('employees_id', $employeeId)
        ->whereBetween('date', [$dateRange['ethStart']->format('Y-m-d'), $dateRange['ethEnd']->format('Y-m-d')])
        ->whereIn('tiket_number', $ticketNumbers);

      $tickets = $query->get();

      if ($tickets->isEmpty()) {
        return response()->json(['error' => 'No matching tickets found.'], 404);
      }

      $parentIds = $tickets->pluck('id')->toArray();

      // 2. Update Parent Table
      $query->update([
        'statuses_id' => $targetStatus,
        // 'reason'      => $reason, // Store reason if provided
        'updated_at' => now(),
      ]);

      // 3. Update Child Table (Details)
      DB::table('commision_employe_details')
        ->whereIn('commision_employes_id', $parentIds)
        ->update([
          'statuses_id' => $targetStatus,
          'updated_at' => now(),
        ]);
      $user = Auth::user();
      $userId = $user ? $user->id : null;

      if ((int) $targetStatus === 15) {
        $this->snapshotApprovedCommissionDetails($parentIds, $userId);
      } else {
        $this->deleteApprovedCommissionSnapshots($parentIds);
      }

      DB::commit();

      // Log the action with the provided REASON
      $actionLogs = [];

      foreach ($parentIds as $pid) {
        $actionLogs[] = [
          'user_id' => $userId,
          'pageid' => $request->employee_name,
          'pagename' => 'commission_tiket_autorization',
          'action' => ucfirst($actionType) . ' (Bulk)',
          'status' => $actionType,
          'time' => Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
          'reason' => $reason,
          'created_at' => now(),
          'updated_at' => now(),
        ];
      }

      DB::table('actions')->insert($actionLogs);

      $actionName = $targetStatus == 15 ? 'Master Approved' : 'Reverted';
      return response()->json([
        'success' => true,
        'message' => count($ticketNumbers) . " tickets have been $actionName.",
      ]);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['error' => $e->getMessage()], 500);
    }
  }
}
