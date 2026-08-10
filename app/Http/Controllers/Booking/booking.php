<?php

namespace App\Http\Controllers\Booking;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\MaterialIssueItem;
use App\Models\MaterialIssueRequest;
use App\Models\StockLedgerEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class booking extends Controller
{
  private function formatBookingCodeId($id): string
  {
    return str_pad((string) $id, 6, '0', STR_PAD_LEFT);
  }

  private function generateBookingCode(): string
  {
    $next = ((int) DB::table('bookings')->max('id')) + 1;

    return config('dn_constants.booking_code_prefix', 'BKG') .
      $this->formatBookingCodeId($next) .
      '/' .
      config('dn_constants.curr_fiscal_year_code');
  }

  private function attendanceDateFromRequest(Request $request): string
  {
    $date = $request->query('date');

    if ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
      return $date;
    }

    return Carbon::now('Africa/Addis_Ababa')->format('Y-m-d');
  }

  /**
   * One row per therapist: whichever booking_services row they're
   * currently tied to for this date (most recent by service time,
   * excluding cancelled bookings), used to surface the Category + Selection
   * Mode (Assignment/Request) on the Therapist Timing table.
   */
  private function activeAssignmentRankedSubquery(string $attendanceDate)
  {
    $activeAssignment = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->whereNotNull('booking_services.therapists_id')
      ->whereDate('bookings.booking_date', $attendanceDate)
      ->where('bookings.statuses_id', '!=', 26)
      ->select(
        'booking_services.therapists_id',
        'booking_services.categories_id',
        DB::raw("COALESCE(categories.Name, '') as category_name"),
        'booking_services.selection_mode',
        DB::raw("COALESCE(memberships.Name, '') as client_name"),
        DB::raw("IF(booking_services.without_service = 1, 'Without service', COALESCE(services.ServiceName, '')) as service_name"),
        'booking_services.ticket_no',
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'bookings.booking_date',
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as booking_type_label"),
        DB::raw('ROW_NUMBER() OVER (PARTITION BY booking_services.therapists_id ORDER BY booking_services.service_time DESC, booking_services.id DESC) as rn')
      );

    return DB::query()->fromSub($activeAssignment, 'ranked_assignment')->where('rn', 1);
  }

  /**
   * Per (therapist, category) letter code per service assigned that day,
   * for the "Services" column on Therapist Timing — one letter per
   * service, "R" for Request selection mode or "A" for Assignment, grouped
   * (all R's then all A's, e.g. two Request + three Assignment shows
   * "RRAAA") rather than in chronological order. Deliberately unfiltered
   * by recency (unlike activeAssignmentRankedSubquery's rn=1 "most recent
   * only" cut), since this needs every service assigned that day, not just
   * the latest one.
   */
  private function serviceCountByTherapistCategorySubquery(string $attendanceDate)
  {
    return DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->whereNotNull('booking_services.therapists_id')
      ->whereDate('bookings.booking_date', $attendanceDate)
      ->where('bookings.statuses_id', '!=', 26)
      ->groupBy('booking_services.therapists_id', 'booking_services.categories_id')
      ->select(
        'booking_services.therapists_id',
        'booking_services.categories_id',
        DB::raw("
          GROUP_CONCAT(
            CASE WHEN LOWER(booking_services.selection_mode) = 'request' THEN 'R' ELSE 'A' END
            ORDER BY CASE WHEN LOWER(booking_services.selection_mode) = 'request' THEN 0 ELSE 1 END, booking_services.id
            SEPARATOR ''
          ) as service_count
        ")
      );
  }

  private function assignmentEmployeesByTypeBuilder(int $type, string $attendanceDate, string $typeLabel)
  {
    $activeAssignmentRanked = $this->activeAssignmentRankedSubquery($attendanceDate);

    return DB::table('employees')
      ->join('employee_skill_sets', 'employees.id', '=', 'employee_skill_sets.employees_id')
      ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
      ->leftJoin('attendance_logs', function ($join) use ($attendanceDate) {
        $join
          ->on('attendance_logs.employees_id', '=', 'employees.id')
          ->where('attendance_logs.Date', '=', $attendanceDate);
      })
      ->leftJoinSub($activeAssignmentRanked, 'active_assignment', 'active_assignment.therapists_id', '=', 'employees.id')
      ->where('employees.Status', 'Active')
      ->where(function ($query) use ($type) {
        $query->where('categories.categories_id', $type)->orWhere('employee_skill_sets.type', $type);
      })
      ->groupBy('employees.id', 'employees.name', 'employees.EmployeeID')
      ->select(
        'employees.id',
        'employees.name as fullname',
        'employees.EmployeeID as employee_id',
        DB::raw("'{$typeLabel}' as booking_type"),
        DB::raw('MIN(attendance_logs.Time) as attendance_time'),
        DB::raw('MIN(CASE WHEN attendance_logs.PunchType = 1 THEN attendance_logs.Time END) as punch_in_time'),
        DB::raw('MAX(CASE WHEN attendance_logs.PunchType = 0 THEN attendance_logs.Time END) as punch_out_time'),
        DB::raw('MAX(active_assignment.category_name) as category_name'),
        DB::raw('MAX(active_assignment.selection_mode) as selection_mode')
      );
  }

  /**
   * Therapist Timing (per Spa/Salon sub-tab): one row per (employee, skill
   * category) pair from employee_skill_sets, ordered so the DataTables
   * RowGroup extension can cluster employees under the specific category
   * they're skilled in (an employee skilled in more than one category
   * within the same group appears once under each), sorted by Punch In
   * time ascending within each group.
   */
  public function assignmentEmployeesBySkillCategoryBuilder(int $type, string $attendanceDate)
  {
    $activeAssignmentRanked = $this->activeAssignmentRankedSubquery($attendanceDate);
    $serviceCounts = $this->serviceCountByTherapistCategorySubquery($attendanceDate);

    return DB::table('employee_skill_sets')
      ->join('employees', 'employees.id', '=', 'employee_skill_sets.employees_id')
      ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
      ->leftJoin('attendance_logs', function ($join) use ($attendanceDate) {
        $join
          ->on('attendance_logs.employees_id', '=', 'employees.id')
          ->where('attendance_logs.Date', '=', $attendanceDate);
      })
      // Matched on category as well as therapist — otherwise a therapist
      // skilled in more than one category (e.g. Massage and Facial) would
      // have their single most-recent assignment attached to every one of
      // their category rows, showing "A" status and that assignment's
      // client/ticket info even under a category they aren't actually
      // working in today.
      ->leftJoinSub($activeAssignmentRanked, 'active_assignment', function ($join) {
        $join->on('active_assignment.therapists_id', '=', 'employees.id')
          ->on('active_assignment.categories_id', '=', 'employee_skill_sets.categories_id');
      })
      ->leftJoinSub($serviceCounts, 'service_counts', function ($join) {
        $join->on('service_counts.therapists_id', '=', 'employees.id')
          ->on('service_counts.categories_id', '=', 'employee_skill_sets.categories_id');
      })
      ->where('employees.Status', 'Active')
      ->where(function ($query) use ($type) {
        $query->where('categories.categories_id', $type)->orWhere('employee_skill_sets.type', $type);
      })
      ->groupBy(
        'employees.id',
        'employees.name',
        'employees.EmployeeID',
        'employee_skill_sets.categories_id',
        'categories.Name'
      )
      ->select(
        'employees.id',
        'employees.name as fullname',
        'employees.EmployeeID as employee_id',
        DB::raw("COALESCE(categories.Name, 'Uncategorized') as category_group_name"),
        DB::raw('MIN(attendance_logs.Time) as attendance_time'),
        DB::raw('MIN(CASE WHEN attendance_logs.PunchType = 1 THEN attendance_logs.Time END) as punch_in_time'),
        DB::raw('MAX(CASE WHEN attendance_logs.PunchType = 0 THEN attendance_logs.Time END) as punch_out_time'),
        DB::raw('MAX(active_assignment.category_name) as category_name'),
        DB::raw('MAX(active_assignment.selection_mode) as selection_mode'),
        DB::raw('MAX(active_assignment.client_name) as active_client_name'),
        DB::raw('MAX(active_assignment.service_name) as active_service_name'),
        DB::raw('MAX(active_assignment.ticket_no) as active_ticket_no'),
        DB::raw('MAX(active_assignment.service_start_time) as active_service_start_time'),
        DB::raw('MAX(active_assignment.service_finish_time) as active_service_finish_time'),
        DB::raw('MAX(active_assignment.booking_date) as active_booking_date'),
        DB::raw('MAX(active_assignment.booking_type_label) as active_booking_type_label'),
        DB::raw("COALESCE(MAX(service_counts.service_count), '') as service_count")
      )
      // Ordered by the underlying columns/expressions (not the SELECT
      // aliases) so this survives Yajra's count-only query variant, which
      // drops the SELECT list but keeps the ORDER BY clause.
      ->orderByRaw('COALESCE(categories.Name, "Uncategorized") asc')
      ->orderByRaw('MIN(CASE WHEN attendance_logs.PunchType = 1 THEN attendance_logs.Time END) asc');
  }

  /**
   * Auto-creates a Store Material Issue request from the assigned service's
   * active recipe (ingredients_terapists/ingredients_services), right after
   * a therapist assignment succeeds. Skips silently — never blocks the
   * assignment — when there's no service, an active recipe already has a
   * pending/issued request for this row, or no active recipe exists at all.
   */
  private function autoCreateMaterialIssueRequest(int $bookingServiceId, int $bookingsId, ?int $servicesId): void
  {
    if (empty($servicesId)) {
      return;
    }

    try {
      if (MaterialIssueRequest::where('booking_service_id', $bookingServiceId)
        ->whereIn('statuses_id', [MaterialIssueRequest::STATUS_PENDING, MaterialIssueRequest::STATUS_ISSUED])
        ->exists()) {
        return;
      }

      // Sourced from service_kiosk_items (the service's own Treatment
      // Package item list — see services.blade.php's Kiosk Items modal),
      // not the recipe/cost-ingredients tables — those are a separate
      // concept entirely and no longer share any storage with this. Most
      // items are just internal mixing components — only the ones
      // flagged issuable are actually handed to the therapist, so only
      // those should ever generate a kiosk ticket.
      $lines = DB::table('service_kiosk_items')
        ->where('services_id', $servicesId)
        ->whereNotNull('regitems_id')
        ->whereNotNull('qty')
        ->where('is_issuable_to_therapist', 1)
        ->where('statuses_id', 9)
        ->get();

      if ($lines->isEmpty()) {
        return;
      }

      DB::transaction(function () use ($bookingServiceId, $bookingsId, $servicesId, $lines) {
        // Re-check inside the transaction to defend against a rapid
        // double-submit of Assign racing the guard above.
        if (MaterialIssueRequest::where('booking_service_id', $bookingServiceId)
          ->whereIn('statuses_id', [MaterialIssueRequest::STATUS_PENDING, MaterialIssueRequest::STATUS_ISSUED])
          ->lockForUpdate()
          ->exists()) {
          return;
        }

        $issueRequest = MaterialIssueRequest::create([
          'booking_service_id' => $bookingServiceId,
          'bookings_id' => $bookingsId,
          'services_id' => $servicesId,
          'statuses_id' => MaterialIssueRequest::STATUS_PENDING,
          'created_by_user_id' => Auth::id(),
        ]);

        foreach ($lines as $line) {
          MaterialIssueItem::create([
            'material_issue_request_id' => $issueRequest->id,
            'regitems_id' => $line->regitems_id,
            'qty_requested' => $line->qty,
            'unit_label' => $line->units,
            'unit_cost_snapshot' => $line->unit_cost,
          ]);
        }

        $this->logBookingAction(
          $bookingsId,
          'TP: Requested',
          'In Service',
          ''
        );
      });
    } catch (\Throwable $e) {
      // A failure here must never turn an already-successful therapist
      // assignment into an error response.
      Log::error('autoCreateMaterialIssueRequest failed', [
        'booking_service_id' => $bookingServiceId,
        'error' => $e->getMessage(),
      ]);
    }
  }

  /**
   * Auto-voids a still-pending Store Material Issue request when a
   * therapist assignment is undone. An already-`issued` request is left
   * untouched — the stock deduction already happened, and reversing it in
   * software wouldn't un-hand-back physical goods.
   */
  private function autoRejectMaterialIssueRequest(int $bookingServiceId, int $bookingsId, string $undoReason): void
  {
    try {
      DB::transaction(function () use ($bookingServiceId, $bookingsId, $undoReason) {
        $issueRequest = MaterialIssueRequest::where('booking_service_id', $bookingServiceId)
          ->where('statuses_id', MaterialIssueRequest::STATUS_PENDING)
          ->lockForUpdate()
          ->first();

        if (!$issueRequest) {
          return;
        }

        $issueRequest->update([
          'statuses_id' => MaterialIssueRequest::STATUS_VOID,
          'rejected_at' => now(),
          'reason' => 'Auto-voided: therapist assignment was undone. ' . $undoReason,
        ]);

        $this->logBookingAction(
          $bookingsId,
          'TP: Void',
          'Checked In',
          $undoReason
        );
      });
    } catch (\Throwable $e) {
      Log::error('autoRejectMaterialIssueRequest failed', [
        'booking_service_id' => $bookingServiceId,
        'error' => $e->getMessage(),
      ]);
    }
  }

  private function assignmentEmployeesByType(int $type, string $attendanceDate)
  {
    return DB::table('employees')
      ->join('employee_skill_sets', 'employees.id', '=', 'employee_skill_sets.employees_id')
      ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
      ->leftJoin('attendance_logs', function ($join) use ($attendanceDate) {
        $join
          ->on('attendance_logs.employees_id', '=', 'employees.id')
          ->where('attendance_logs.Date', '=', $attendanceDate);
      })
      ->where('employees.Status', 'Active')
      ->where(function ($query) use ($type) {
        $query->where('categories.categories_id', $type)->orWhere('employee_skill_sets.type', $type);
      })
      ->select(
        'employees.id',
        'employees.name as fullname',
        'employees.EmployeeID as employee_id',
        DB::raw('MIN(attendance_logs.Time) as attendance_time')
      )
      ->groupBy('employees.id', 'employees.name', 'employees.EmployeeID')
      ->orderBy('employees.name')
      ->get();
  }

  private function formatBookingCreatedTime($createdAt): string
  {
    if (!$createdAt) {
      return '';
    }

    return Carbon::parse($createdAt, 'UTC')
      ->setTimezone(config('app.display_timezone', config('app.timezone', 'UTC')))
      ->format('g:i A');
  }

  private function gregorianToEthiopianDateString($gregorianDate): ?string
  {
    if (!$gregorianDate) {
      return null;
    }

    $date = Carbon::parse($gregorianDate)->startOfDay();
    $epoch = Carbon::create(1971, 9, 12)->startOfDay();
    $days = $epoch->diffInDays($date, false);
    $year = 1964;

    while ($days >= $this->ethiopianYearDays($year)) {
      $days -= $this->ethiopianYearDays($year);
      $year++;
    }

    while ($days < 0) {
      $year--;
      $days += $this->ethiopianYearDays($year);
    }

    $month = intdiv($days, 30) + 1;
    $day = ($days % 30) + 1;

    return sprintf('%02d/%02d/%04d', $day, $month, $year);
  }

  private function ethiopianToGregorianDateString($ethiopianDate): ?string
  {
    if (!$ethiopianDate || !preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim($ethiopianDate), $matches)) {
      return null;
    }

    $day = (int) $matches[1];
    $month = (int) $matches[2];
    $year = (int) $matches[3];

    if (
      $month < 1 ||
      $month > 13 ||
      $day < 1 ||
      $day > ($month === 13 ? ($this->ethiopianYearDays($year) === 366 ? 6 : 5) : 30)
    ) {
      return null;
    }

    $days = 0;
    for ($currentYear = 1964; $currentYear < $year; $currentYear++) {
      $days += $this->ethiopianYearDays($currentYear);
    }

    $days += ($month - 1) * 30 + ($day - 1);

    return Carbon::create(1971, 9, 12)
      ->startOfDay()
      ->addDays($days)
      ->format('Y-m-d');
  }

  private function normalizedBookingGregorianDate($row): ?string
  {
    if (!empty($row->booking_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $row->booking_date)) {
      return $row->booking_date;
    }

    return $this->ethiopianToGregorianDateString($row->booking_date_ethiopian ?? null);
  }

  private function ethiopianYearDays($year): int
  {
    return ($year + 1) % 4 === 0 ? 366 : 365;
  }

  private function applyBookingStatusChange(
    array $bookingIds,
    int $statusId,
    string $statusLabel,
    string $logAction,
    string $logReason
  ): void {
    $bookingIds = array_values(array_unique(array_map('intval', $bookingIds)));

    if (empty($bookingIds)) {
      return;
    }

    $bookingUpdateData = [
      'statuses_id' => $statusId,
      'updated_at' => now(),
    ];

    if (Schema::hasColumn('bookings', 'booking_status_label')) {
      $bookingUpdateData['booking_status_label'] = $statusLabel;
    }

    DB::table('bookings')
      ->whereIn('id', $bookingIds)
      ->update($bookingUpdateData);

    foreach ($bookingIds as $bookingId) {
      $this->logBookingAction($bookingId, $logAction, $statusLabel, $logReason);
    }

    if ($statusLabel === 'Checked In') {
      $this->queueConsentForCheckIn($bookingIds);
    }
  }

  /**
   * Auto-queues one Consent Kiosk entry per service on a just-checked-in
   * booking — one row per booking_services row, so a combined Spa+Salon
   * booking (multiple bookings sharing a booking_code) or a booking with
   * several services queues once per service. Mirrors clientController@
   * sendConsent's insert shape exactly (same table/columns, service takes
   * priority over category when a row has both) so the Consent Kiosk's
   * existing queue/polling UI needs no changes to show these alongside
   * manually-sent entries. Idempotent per (memberships_id,
   * booking_services_id) — re-saving/re-checking-in the same booking never
   * duplicates a still-pending entry.
   */
  private function queueConsentForCheckIn(array $bookingIds): void
  {
    if (!Schema::hasTable('concet_client_lists')) {
      return;
    }

    $services = DB::table('booking_services')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->whereIn('booking_services.bookings_id', $bookingIds)
      ->where('booking_services.without_service', false)
      ->get([
        'booking_services.id',
        'booking_services.clients_id',
        'booking_services.services_id',
        'booking_services.categories_id',
        'services.service_type',
      ]);

    foreach ($services as $service) {
      if (empty($service->clients_id) || (empty($service->services_id) && empty($service->categories_id))) {
        continue;
      }

      $type = !empty($service->services_id) ? 'service' : 'category';
      $servicesId = $type === 'service' ? $service->services_id : null;
      $categoriesId = $type === 'category' ? $service->categories_id : null;

      // No consent form is tied to this exact service/category — fall back
      // to whichever active consent form matches this service's own type
      // (spa/salon/etc) instead of queueing a client to a form that
      // doesn't exist. Lets one general Spa/Salon consent form cover every
      // category of that type, rather than needing one per category.
      $hasExactForm = Schema::hasTable('concet_spas')
        ? DB::table('concet_spas')
          ->where('statuses_id', 9)
          ->where(function ($query) use ($servicesId, $categoriesId) {
            if ($servicesId) {
              $query->where('services_id', $servicesId);
            } else {
              $query->where('categories_id', $categoriesId);
            }
          })
          ->exists()
        : true;

      if (!$hasExactForm && !empty($service->service_type) && Schema::hasTable('concet_spas')) {
        $fallbackForm = DB::table('concet_spas')
          ->where('statuses_id', 9)
          ->where('service_type', $service->service_type)
          ->orderBy('id')
          ->first();

        if ($fallbackForm) {
          $type = $fallbackForm->services_id ? 'service' : 'category';
          $servicesId = $fallbackForm->services_id;
          $categoriesId = $fallbackForm->categories_id;
        }
      }

      $alreadyQueued = DB::table('concet_client_lists')
        ->where('memberships_id', $service->clients_id)
        ->where('booking_services_id', $service->id)
        ->where('statuses_id', 9)
        ->exists();

      if ($alreadyQueued) {
        continue;
      }

      DB::table('concet_client_lists')->insert([
        'memberships_id' => $service->clients_id,
        'statuses_id' => 9,
        'timer' => 5,
        'service_type' => $type,
        'services_id' => $servicesId,
        'categories_id' => $categoriesId,
        'booking_services_id' => $service->id,
        'created_at' => now(),
        'updated_at' => now(),
      ]);
    }
  }

  private function logBookingAction($bookingId, string $action, string $status, string $reason): void
  {
    DB::table('actions')->insert([
      'user_id' => Auth::id(),
      'pageid' => $bookingId,
      'pagename' => 'booking',
      'action' => $action,
      'status' => $status,
      'reason' => $reason,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'created_at' => now(),
      'updated_at' => now(),
    ]);
  }

  public function index_booking()
  {
    $this->autoCancelStaleBookings();

    // Categories with an active booking service today are floated to the
    // front of the Frontdesk grid's columns (and every other place that
    // reuses these same lists — the Category filter, the booking modal's
    // Category select, etc.), alphabetical within each group — so the
    // categories staff actually need to look at aren't buried among idle
    // ones off to the right.
    $frontdeskToday = Carbon::now('Africa/Addis_Ababa')->toDateString();
    $activeCategoryIds = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->whereDate('bookings.booking_date', $frontdeskToday)
      ->where('bookings.statuses_id', '!=', 26)
      ->distinct()
      ->pluck('booking_services.categories_id')
      ->all();
  
    $sortCategoriesByActivity = function ($categories) use ($activeCategoryIds) {
      return $categories
        ->sortBy(fn ($category) => in_array($category->id, $activeCategoryIds, true) ? 0 : 1)
        ->values();
    };

    $catagories_spa = $sortCategoriesByActivity(
      DB::table('categories')
        ->where('categories.categories_id', 54)
        ->orderBy('Name')
        ->get()
    );
    $catagories_salon = $sortCategoriesByActivity(
      DB::table('categories')
        ->where('categories.categories_id', 53)
        ->orderBy('Name')
        ->get()
    );

    // The Assign modal's own "+ Add Service" (+) row builds its Category
    // select client-side, not from a Blade loop directive — computed here
    // rather than inline in the view since a multi-line @json(...) call
    // with chained ->map()/->concat() confuses Blade's directive-argument
    // parser (silent "Unclosed '[' " compile error).
    $assignmentAllCategories = $catagories_spa
      ->map(fn ($c) => ['id' => $c->id, 'name' => $c->Name, 'type' => 'spa'])
      ->concat($catagories_salon->map(fn ($c) => ['id' => $c->id, 'name' => $c->Name, 'type' => 'salon']))
      ->values();

    $employees = DB::table('employees')
      ->join('employee_skill_sets', 'employees.id', '=', 'employee_skill_sets.employees_id')
      ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
      ->where('employees.Status', 'Active')
      ->where(function ($query) {
        $query->whereIn('categories.categories_id', [54, 53])->orWhereIn('employee_skill_sets.type', [54, 53]);
      })
      ->select(
        'employees.id',
        'employees.name as fullname',
        'employees.EmployeeID as employee_id',
        DB::raw(
          'GROUP_CONCAT(DISTINCT employee_skill_sets.categories_id ORDER BY employee_skill_sets.categories_id) as category_ids'
        ),
        DB::raw(
          'GROUP_CONCAT(DISTINCT COALESCE(categories.categories_id, employee_skill_sets.type) ORDER BY COALESCE(categories.categories_id, employee_skill_sets.type)) as category_groups'
        )
      )
      ->groupBy('employees.id', 'employees.name', 'employees.EmployeeID')
      ->orderBy('employees.name')
      ->get();

    $clients = DB::table('memberships')
      ->select('id', 'MemberId', 'Name', DB::raw('COALESCE(Mobile, Phone) as phone'))
      ->orderBy('Name')
      ->get();

    $services = DB::table('services')
      ->leftJoin('categories', 'services.categories_id', '=', 'categories.id')
      ->select(
        'services.id',
        'services.ServiceName',
        'services.duration',
        'services.categories_id',
        'categories.name as category_name'
      )
      ->orderBy('services.ServiceName')
      ->get();

    $servicesBaseQuery = fn () => DB::table('services')
      ->leftJoin('categories', 'services.categories_id', '=', 'categories.id')
      ->select(
        'services.id',
        'services.ServiceName',
        'services.duration',
        'services.categories_id',
        'categories.name as category_name'
      )
      ->orderBy('services.ServiceName');

    // Scoped by service_type (normalized_services_service_type migration) so
    // the category tab badges/Add Booking modal Service dropdown only ever
    // offer services matching the row's own Spa/Salon tab.
    $servicesSpa = $servicesBaseQuery()->where('services.service_type', 'spa')->get();
    $servicesSalon = $servicesBaseQuery()->where('services.service_type', 'salon')->get();
    $serviceCountByCategorySpa = $servicesSpa->countBy('categories_id');
    $serviceCountByCategorySalon = $servicesSalon->countBy('categories_id');

    $attendanceDate = $this->attendanceDateFromRequest(request());
    $spa_employess = $this->assignmentEmployeesByType(54, $attendanceDate);
    $salon_employess = $this->assignmentEmployeesByType(53, $attendanceDate);

    $bookingTimeSetting = $this->getBookingTimeSetting();
    $timeline = $this->buildBookingTimeline($bookingTimeSetting, (int) $bookingTimeSetting->segment_minutes);
    $timelineFullTime = $this->buildBookingTimeline($bookingTimeSetting, 60);
    // Assign modal's Start Time picker needs finer granularity than the
    // booking form's own segment_minutes slots — every minute, not every
    // 15/30. buildBookingTimeline() floors stepMinutes at 5 by default for
    // its other (booking form) callers, so this is the one call site that
    // overrides that floor down to 1.
    $timelineMinutes = $this->buildBookingTimeline($bookingTimeSetting, 1, 1);

    $bookingEvents = $this->booking_events();
    $bookingAdd = $this->booking_add();
    $frontdeskSlotKeys = array_column($timeline, 'key');
    $bookingGrid = $bookingAdd
      ->filter(fn($item) => !empty($item['time_key']) && !empty($item['categories_id']))
      ->groupBy(function ($item) use ($frontdeskSlotKeys) {
        // Booking Time accepts every minute, while the board contains only
        // configured timeline rows. Put a free-picked time in its latest
        // preceding board slot; the card still displays its exact saved time.
        $slotKey = collect($frontdeskSlotKeys)
          ->filter(fn($key) => $key <= $item['time_key'])
          ->last() ?? $frontdeskSlotKeys[0] ?? $item['time_key'];

        return $slotKey . '_' . $item['categories_id'];
      });
    // Same source collection as $bookingGrid, regrouped by therapist instead
    // of category — powers the Therapist tab's grid (one column per
    // therapist instead of per category).
    $therapistBookingGrid = $bookingAdd
      ->filter(fn($item) => !empty($item['time_key']) && !empty($item['therapists_id']))
      ->groupBy(function ($item) {
        return $item['time_key'] . '_' . $item['therapists_id'];
      });

    // A separate, re-ordered copy of $employees for the Therapist tab's grid
    // columns only — therapists with an assignment today first. $employees
    // itself stays alphabetical since it also feeds the Request Therapist
    // <select> in the Add/Edit Booking modal.
    $todayDateString = Carbon::now('Africa/Addis_Ababa')->toDateString();
    $therapistIdsAssignedToday = $bookingAdd
      ->where('booking_date', $todayDateString)
      ->pluck('therapists_id')
      ->filter()
      ->unique();
    $employeesGridOrder = $employees
      ->sortByDesc(fn($employee) => $therapistIdsAssignedToday->contains($employee->id) ? 1 : 0)
      ->values();

    $roomAvailabilityByCategory = collect();
    if (Schema::hasTable('spa_rooms')) {
      $roomAvailabilityByCategory = DB::table('spa_rooms')
        ->where('status', 'Active')
        ->select('categories_id', DB::raw('SUM(quantity) as total_rooms'))
        ->groupBy('categories_id')
        ->pluck('total_rooms', 'categories_id');
    }

    $therapistAvailabilityByCategory = collect();
    if (Schema::hasTable('employee_skill_sets')) {
      $therapistAvailabilityByCategory = DB::table('employee_skill_sets')
        ->join('employees', 'employees.id', '=', 'employee_skill_sets.employees_id')
        ->where('employees.Status', 'Active')
        ->select('employee_skill_sets.categories_id', DB::raw('COUNT(DISTINCT employees.id) as total_therapists'))
        ->groupBy('employee_skill_sets.categories_id')
        ->pluck('total_therapists', 'employee_skill_sets.categories_id');
    }

    // Entered "Number of Clients" summed per category + date across the WHOLE
    // column (every time slot for that category that day), not just one
    // time-slot cell — one sum per unique booking (falling back to the actual
    // client count when no number was entered), not per row. Used for both
    // Available Rooms and Available Therapist. Note: a booking that spans
    // multiple categories has its entered count attributed to each category
    // it touches.
    $confirmedBookingsByCategoryDate = $bookingAdd
      ->filter(fn($item) => !empty($item['categories_id']) && in_array((int) ($item['status_id'] ?? 0), [3, 16, 17], true))
      ->groupBy(fn($item) => $item['categories_id'] . '_' . $item['booking_date'])
      ->map(function ($items) {
        return $items->unique('booking_id')->sum(function ($item) {
          return $item['planned_client_count'] !== null
            ? (int) $item['planned_client_count']
            : (int) ($item['booking_client_count'] ?? 1);
        });
      });

    $host = request()->getHttpHost();

    $users = DB::table('users')->get();
    $regions = DB::table('cities')->get();
    $countries = DB::table('country')
      ->join('statuses', 'country.statuses_id', '=', 'statuses.id')
      ->select('country.name', 'country.id', 'statuses.StatusName as status')
      ->get();

    return view('booking.booking', [
      'host' => $host,
      'catagories_spa' => $catagories_spa,
      'catagories_salon' => $catagories_salon,
      'assignmentAllCategories' => $assignmentAllCategories,
      'employees' => $employees,
      'employeesGridOrder' => $employeesGridOrder,
      'spa_employess' => $spa_employess,
      'salon_employess' => $salon_employess,
      'clients' => $clients,
      'services' => $services,
      'servicesSpa' => $servicesSpa,
      'servicesSalon' => $servicesSalon,
      'serviceCountByCategorySpa' => $serviceCountByCategorySpa,
      'serviceCountByCategorySalon' => $serviceCountByCategorySalon,
      'bookingEvents' => $bookingEvents,
      'bookingAdd' => $bookingAdd,
      'bookingGrid' => $bookingGrid,
      'therapistBookingGrid' => $therapistBookingGrid,
      'roomAvailabilityByCategory' => $roomAvailabilityByCategory,
      'therapistAvailabilityByCategory' => $therapistAvailabilityByCategory,
      'confirmedBookingsByCategoryDate' => $confirmedBookingsByCategoryDate,
      'countries' => $countries,
      'regions' => $regions,
      'timeline' => $timeline,
      'timelineFullTime' => $timelineFullTime,
      'timelineMinutes' => $timelineMinutes,
      'bookingTimeSetting' => $bookingTimeSetting,
      'users' => $users,
    ]);
  }

  private function getBookingTimeSetting()
  {
    $default = (object) [
      'start_time' => '08:00:00',
      'end_time' => '20:00:00',
      'segment_minutes' => 30,
      'service_gap_minutes' => 30,
      'require_punch_in_therapist' => true,
      'use_ethiopian_calendar' => true,
      'slot_max_time' => '20:30:00',
      'slot_duration' => '00:30:00',
      'auto_cancel_daily_minutes' => null,
      'auto_cancel_past_days_enabled' => false,
      'full_time_enabled' => true,
      'time_format' => '12h',
      'show_ethiopian_time' => false,
      'show_time_period_label' => true,
      'category_drag_enabled' => true,
      'prevent_past_times_enabled' => true,
    ];

    if (!Schema::hasTable('booking_time_settings')) {
      return $default;
    }

    $setting = DB::table('booking_time_settings')
      ->where('status', 'Active')
      ->orderByDesc('id')
      ->first();

    if (!$setting) {
      $setting = DB::table('booking_time_settings')
        ->orderByDesc('id')
        ->first();
    }

    if (!$setting) {
      return $default;
    }

    $segmentMinutes = max(5, (int) ($setting->segment_minutes ?: 30));
    $slotMaxTime = Carbon::parse($setting->end_time)
      ->addMinutes($segmentMinutes)
      ->format('H:i:s');
    $slotDuration = sprintf('%02d:%02d:00', intdiv($segmentMinutes, 60), $segmentMinutes % 60);

    return (object) [
      'start_time' => $setting->start_time ?: $default->start_time,
      'end_time' => $setting->end_time ?: $default->end_time,
      'segment_minutes' => $segmentMinutes,
      'service_gap_minutes' => Schema::hasColumn('booking_time_settings', 'service_gap_minutes')
        ? max(1, (int) ($setting->service_gap_minutes ?: 30))
        : 30,
      // Off lets the Assign/Add Service therapist picker offer every active,
      // skilled therapist for the category regardless of punch-in status —
      // some spas using this app don't track attendance/punch-in at all, so
      // requiring it made every assignment fail with "No punched-in
      // therapist is available" no matter what. On (the default) keeps the
      // existing punched-in-only behavior.
      'require_punch_in_therapist' => Schema::hasColumn('booking_time_settings', 'require_punch_in_therapist')
        ? filter_var($setting->require_punch_in_therapist, FILTER_VALIDATE_BOOLEAN)
        : true,
      'use_ethiopian_calendar' => Schema::hasColumn('booking_time_settings', 'use_ethiopian_calendar')
        ? filter_var($setting->use_ethiopian_calendar, FILTER_VALIDATE_BOOLEAN)
        : true,
      'slot_max_time' => $slotMaxTime,
      'slot_duration' => $slotDuration,
      'auto_cancel_daily_minutes' => Schema::hasColumn('booking_time_settings', 'auto_cancel_daily_minutes')
        ? ($setting->auto_cancel_daily_minutes !== null ? (int) $setting->auto_cancel_daily_minutes : null)
        : null,
      'auto_cancel_past_days_enabled' => Schema::hasColumn('booking_time_settings', 'auto_cancel_past_days_enabled')
        ? filter_var($setting->auto_cancel_past_days_enabled, FILTER_VALIDATE_BOOLEAN)
        : false,
      'full_time_enabled' => Schema::hasColumn('booking_time_settings', 'full_time_enabled')
        ? filter_var($setting->full_time_enabled, FILTER_VALIDATE_BOOLEAN)
        : true,
      'time_format' => Schema::hasColumn('booking_time_settings', 'time_format')
        ? (in_array($setting->time_format, ['24h', 'ethiopian'], true) ? $setting->time_format : '12h')
        : '12h',
      'show_ethiopian_time' => Schema::hasColumn('booking_time_settings', 'show_ethiopian_time')
        ? filter_var($setting->show_ethiopian_time, FILTER_VALIDATE_BOOLEAN)
        : false,
      'show_time_period_label' => Schema::hasColumn('booking_time_settings', 'show_time_period_label')
        ? filter_var($setting->show_time_period_label, FILTER_VALIDATE_BOOLEAN)
        : true,
      'category_drag_enabled' => Schema::hasColumn('booking_time_settings', 'category_drag_enabled')
        ? filter_var($setting->category_drag_enabled, FILTER_VALIDATE_BOOLEAN)
        : true,
      'prevent_past_times_enabled' => Schema::hasColumn('booking_time_settings', 'prevent_past_times_enabled')
        ? filter_var($setting->prevent_past_times_enabled, FILTER_VALIDATE_BOOLEAN)
        : true,
    ];
  }

  /**
   * Lazily cancel stale "Booked" bookings when someone loads or saves the
   * booking board — there is no OS-level cron on this box, so this runs
   * on-demand instead of on a schedule.
   */
  private function autoCancelStaleBookings(): void
  {
    if (!Schema::hasColumn('booking_time_settings', 'auto_cancel_daily_minutes')) {
      return;
    }

    $tz = config('app.display_timezone', 'Africa/Addis_Ababa');
    $setting = $this->getBookingTimeSetting();
    $today = Carbon::now($tz)->format('Y-m-d');
    $now = Carbon::now($tz);

    $dailyMinutes = (int) ($setting->auto_cancel_daily_minutes ?? 0);
    $pastDaysEnabled = (bool) ($setting->auto_cancel_past_days_enabled ?? false);

    if ($dailyMinutes > 0) {
      $candidateIds = DB::table('bookings')
        ->where('statuses_id', 16)
        ->where('booking_date', $today)
        ->pluck('id');

      if ($candidateIds->isNotEmpty()) {
        $earliestTimes = DB::table('booking_services')
          ->whereIn('bookings_id', $candidateIds)
          ->where('is_full_time', false)
          ->whereNotNull('service_time')
          ->groupBy('bookings_id')
          ->select('bookings_id', DB::raw('MIN(service_time) as earliest_time'))
          ->pluck('earliest_time', 'bookings_id');

        $staleIds = [];

        foreach ($earliestTimes as $bookingId => $earliestTime) {
          $deadline = Carbon::parse($today . ' ' . $earliestTime, $tz)->addMinutes($dailyMinutes);

          if ($now->greaterThan($deadline)) {
            $staleIds[] = (int) $bookingId;
          }
        }

        if (!empty($staleIds)) {
          $this->applyBookingStatusChange(
            $staleIds,
            26,
            'Cancelled',
            'Auto-Cancelled Booking (Daily Basis)',
            ''
          );
        }
      }
    }

    if ($pastDaysEnabled) {
      $pastIds = DB::table('bookings')
        ->where('statuses_id', 16)
        ->where('booking_date', '<', $today)
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

      if (!empty($pastIds)) {
        $this->applyBookingStatusChange(
          $pastIds,
          26,
          'Cancelled',
          'Auto-Cancelled Booking (Past Date)',
          ''
        );
      }
    }
  }

  /**
   * Build a list of selectable time slots stepping by $stepMinutes across the
   * configured booking window, formatted per the admin's time-format setting.
   */
  private function buildBookingTimeline($setting, int $stepMinutes, int $minStepMinutes = 5): array
  {
    $timeline = [];
    $stepMinutes = max($minStepMinutes, $stepMinutes);
    $start = Carbon::parse($setting->start_time ?? '08:00:00');
    $end = Carbon::parse($setting->end_time ?? '20:00:00');
    $format = $setting->time_format ?? '12h';
    $showEthiopian = $setting->show_ethiopian_time ?? false;
    $showPeriodLabel = $setting->show_time_period_label ?? true;

    while ($start->lte($end)) {
      $timeline[] = [
        'time' => Helpers::formatBookingTime($start->format('H:i'), $format, $showEthiopian, $showPeriodLabel),
        'key' => $start->format('H:i'),
        'half' => $start->minute !== 0,
      ];

      $start->addMinutes($stepMinutes);
    }

    return $timeline;
  }

  public function services_by_category($categoryId)
  {
    $services = DB::table('services')
      ->where('categories_id', $categoryId)
      ->select('id', 'ServiceName', 'duration', 'categories_id')
      ->orderBy('ServiceName')
      ->get();

    return response()->json([
      'services' => $services,
    ]);
  }

  public function updateStatus(Request $request, $bookingId)
  {
    $validated = $request->validate([
      'status_id' => ['required', 'integer', 'in:3,16,17,26'],
      'confirmation_method' => ['nullable', 'in:in_person,phone,sms'],
      'status_label' => ['nullable', 'in:Booked,Confirmed,Checked In,Cancelled'],
      'cancel_reason' => ['nullable', 'string', 'max:1000'],
      'undo_reason' => ['nullable', 'string', 'max:1000'],
    ]);

    $booking = DB::table('bookings')
      ->where('id', $bookingId)
      ->first();

    if (!$booking) {
      return response()->json(
        [
          'message' => 'Booking not found.',
        ],
        404
      );
    }

    $currentStatusId = (int) $booking->statuses_id;
    $targetStatusId = (int) $validated['status_id'];
    $currentStatusLabel = str_replace('-', ' ', strtolower(trim($booking->booking_status_label ?? '')));
    $targetStatusLabel = str_replace('-', ' ', strtolower(trim($validated['status_label'] ?? '')));
    $isConfirmedToCheckedIn = $currentStatusId === 17 && $targetStatusId === 17 && $targetStatusLabel === 'checked in';
    // Undo can return to either Booked (16) or Confirmed (3) depending on previous status
    $isUndoOperation =
      (($targetStatusId === 16 || $targetStatusId === 3) &&
       (($currentStatusId === 3 && in_array($currentStatusLabel, ['', 'confirmed'], true)) ||
        ($currentStatusId === 17 && in_array($currentStatusLabel, ['', 'confirmed', 'checked in'], true)) ||
        ($currentStatusId === 26 && in_array($currentStatusLabel, ['', 'cancelled'], true))));
    // Cancel is allowed from Confirmed (3) and Checked In (17) to Cancelled (26)
    $isCancelFromConfirmed = $currentStatusId === 3 && $targetStatusId === 26;
    $isCancelFromCheckedIn = $currentStatusId === 17 && $targetStatusId === 26;
    // Manage Assignment's own Cancel Booking action allows cancelling once
    // a therapist is Assigned (28) too, not just Booked/Checked In — but
    // only up to that point: once a service has actually started (19) or
    // finished (20), it's no longer reachable through this endpoint at
    // all (falls through to the generic block below), matching "not
    // started/finished" being the cutoff for cancellability.
    $isCancelFromAssigned = $currentStatusId === 28 && $targetStatusId === 26;

    if ($currentStatusId === 16 && !in_array($targetStatusId, [3, 17, 26], true)) {
      return response()->json(
        [
          'message' => 'Booked appointments can only be confirmed, checked in or cancelled.',
        ],
        422
      );
    }

    if (in_array($currentStatusId, [3, 17, 26], true) && !$isUndoOperation && !$isConfirmedToCheckedIn && !$isCancelFromConfirmed && !$isCancelFromCheckedIn) {
      return response()->json(
        [
          'message' => 'Only undo is allowed for this booking status.',
        ],
        422
      );
    }

    if (!in_array($currentStatusId, [3, 16, 17, 26], true) && !$isCancelFromAssigned) {
      return response()->json(
        [
          'message' => 'This booking status cannot be updated from this action.',
        ],
        422
      );
    }

    // 16/17/26 are "virtual" status ids driven entirely by booking_status_label
    // (see the migration docblock for 28/"Assigned") — they have no real row
    // in `statuses`, so looking one up here would always fail even though
    // status_id is already constrained to these three values by the
    // validator above.
    $virtualStatusNames = [16 => 'Booked', 17 => 'Checked In', 26 => 'Cancelled'];

    $isCancel = $targetStatusId === 26;
    $isUndo = $isUndoOperation;
    
    // When undoing check-in or a cancellation, determine the actual previous
    // status from the action log instead of always collapsing back to a
    // fixed status — e.g. a booking cancelled while already Confirmed (or
    // Checked In) should undo back to that, not always plain Booked.
    if ($isUndo && ($currentStatusId === 17 || $currentStatusId === 26)) {
      $undoFromStatusLabel = $currentStatusId === 17 ? 'Checked In' : 'Cancelled';

      $previousStatus = DB::table('actions')
        ->where('pageid', $bookingId)
        ->where('created_at', '<', DB::table('actions')
          ->where('pageid', $bookingId)
          ->where('status', $undoFromStatusLabel)
          ->max('created_at')
        )
        ->whereIn('status', ['Booked', 'Confirmed', 'Checked In'])
        ->orderBy('created_at', 'desc')
        ->value('status');

      if ($previousStatus === 'Confirmed') {
        $targetStatusId = 3;
        $statusLabel = 'Confirmed';
      } elseif ($previousStatus === 'Checked In') {
        $targetStatusId = 17;
        $statusLabel = 'Checked In';
      } else {
        $targetStatusId = 16;
        $statusLabel = 'Booked';
      }
    } else {
      $statusLabel = $isUndo ? ($targetStatusId === 3 ? 'Confirmed' : 'Booked') : ($isCancel ? 'Cancelled' : ($validated['status_label'] ?? $virtualStatusNames[$targetStatusId]));
    }

    if ($isCancel && trim($validated['cancel_reason'] ?? '') === '') {
      return response()->json(
        [
          'message' => 'Cancel reason is required.',
        ],
        422
      );
    }

    // Undo Confirmation/Check-in reverses something that actually happened
    // to the client — worth a reason for the record. Undo Cancelled just
    // restores a booking that was never actually touched, same reasoning
    // as uncancelBookingService()'s own Undo Cancel Service.
    if ($isUndo && $currentStatusId !== 26 && trim($validated['undo_reason'] ?? '') === '') {
      return response()->json(
        [
          'message' => 'Undo reason is required.',
        ],
        422
      );
    }

    // Confirm/Check-in/Cancel/Undo must stay in sync across every booking that
    // shares the same booking number (booking_code) — e.g. a combined Spa + Salon
    // booking spread over more than one bookings row.
    $relatedBookingIds = trim((string) ($booking->booking_code ?? '')) !== ''
      ? DB::table('bookings')
        ->where('booking_code', $booking->booking_code)
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all()
      : [];

    if (empty($relatedBookingIds)) {
      $relatedBookingIds = [(int) $bookingId];
    }

    if ($statusLabel === 'Checked In') {
      $hasServiceMissingRow = DB::table('booking_services')
        ->whereIn('bookings_id', $relatedBookingIds)
        ->where(function ($query) {
          $query->where('without_service', true)->orWhereNull('services_id');
        })
        ->exists();

      if ($hasServiceMissingRow) {
        return response()->json(
          [
            'message' => 'Bookings without service cannot be checked in.',
          ],
          422
        );
      }
    }

    $cancelReason = trim($validated['cancel_reason'] ?? '');
    $undoReason = trim($validated['undo_reason'] ?? '');

    // Name the undo after whatever status it's actually reverting from (e.g.
    // "Undo Check-in Status", "Undo Confirmation Status") instead of the
    // generic "Undo Booking Status" regardless of what's being undone.
    $undoFromLabel = 'Booking';
    if ($currentStatusId === 26) {
      $undoFromLabel = 'Cancellation';
    } elseif ($currentStatusId === 17 && $currentStatusLabel === 'confirmed') {
      $undoFromLabel = 'Confirmation';
    } elseif ($currentStatusId === 17) {
      $undoFromLabel = 'Check-in';
    }

    $logAction = $isUndo
      ? 'Undo ' . $undoFromLabel . ' Status'
      : ($isCancel
        ? 'Cancelled Booking'
        : ($statusLabel === 'Confirmed'
          ? 'Confirmed Booking'
          : 'Checked In Booking'));
    $logReason = $isUndo
      ? $undoReason
      : ($isCancel ? $cancelReason : '');

    $this->applyBookingStatusChange($relatedBookingIds, $targetStatusId, $statusLabel, $logAction, $logReason);

    // A whole-booking Cancel is supposed to take every service on the
    // booking down with it (see cancelBookingService()'s own docblock),
    // but only the bookings row itself was ever updated above — the
    // booking_services rows stayed untouched, still showing as pending/
    // assigned everywhere they're read from. That let a booking already
    // marked Cancelled get re-selected and re-submitted for Cancel from
    // Manage Assignment, which then failed with "Only undo is allowed for
    // this booking status." Mirrors cancelBookingService()'s own field
    // wipe per row; Undo below is the symmetric reverse. Started/finished
    // services are already unreachable here (bumping the booking's overall
    // status past what this endpoint accepts), so no need to guard those.
    if ($isCancel) {
      $cancellableServices = DB::table('booking_services')
        ->whereIn('bookings_id', $relatedBookingIds)
        ->whereNull('cancelled_at')
        ->whereNull('service_start_time')
        ->whereNull('service_finish_time')
        ->get(['id', 'selection_mode', 'therapists_id']);

      foreach ($cancellableServices as $cancellableService) {
        DB::table('booking_services')->where('id', $cancellableService->id)->update([
          'cancelled_at' => now(),
          'cancel_reason' => $cancelReason,
          'therapists_id' => $cancellableService->selection_mode === 'request' ? $cancellableService->therapists_id : null,
          'floor' => null,
          'spa_rooms_id' => null,
          'planned_start_time' => null,
          'selection_mode' => $cancellableService->selection_mode === 'request' ? 'request' : 'assignment',
          'assignment_remark' => null,
          'ticket_no' => null,
          'updated_at' => now(),
        ]);
      }
    } elseif ($isUndo && $currentStatusId === 26) {
      DB::table('booking_services')
        ->whereIn('bookings_id', $relatedBookingIds)
        ->whereNotNull('cancelled_at')
        ->update([
          'cancelled_at' => null,
          'cancel_reason' => null,
          'updated_at' => now(),
        ]);
    }

    return response()->json([
      'message' => $isUndo
        ? 'Booking status returned to ' . strtolower($statusLabel) . '.'
        : ($isCancel
          ? 'Booking cancelled successfully.'
          : ($statusLabel === 'Confirmed'
            ? 'Booking confirmed successfully.'
            : 'Booking checked in successfully.')),
      'booking_id' => (int) $bookingId,
      'status_id' => $targetStatusId,
      'status_name' => $statusLabel,
      'events' => $this->booking_events($relatedBookingIds),
    ]);
  }

  public function updateServiceSlot(Request $request, $bookingServiceId)
  {
    $validated = $request->validate([
      'booking_type' => ['required', 'in:spa,salon'],
      'category_id' => ['required', 'integer', 'exists:categories,id'],
      'service_time' => ['required', 'date_format:H:i'],
      'booking_date' => ['required', 'date'],
    ]);

    $serviceRow = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.id', $bookingServiceId)
      ->select('booking_services.*', 'bookings.statuses_id', 'bookings.booking_date')
      ->first();

    if (!$serviceRow) {
      return response()->json(
        [
          'message' => 'Booking service row not found.',
        ],
        404
      );
    }

    if (!in_array((int) $serviceRow->statuses_id, [3, 16, 17], true)) {
      return response()->json(
        [
          'message' => 'Only booked, confirmed, or checked-in appointments can be moved.',
        ],
        422
      );
    }

    $bookingTimeSetting = $this->getBookingTimeSetting();
    $bookingStart = Carbon::parse($bookingTimeSetting->start_time);
    $bookingEnd = Carbon::parse($bookingTimeSetting->end_time);
    $segmentMinutes = max(5, (int) $bookingTimeSetting->segment_minutes);
    $serviceTime = Carbon::createFromFormat('H:i', $validated['service_time']);

    if ($serviceTime->lt($bookingStart) || $serviceTime->gt($bookingEnd)) {
      return response()->json(
        [
          'message' =>
            'Service time must be between ' .
            Helpers::formatBookingTime($bookingStart->format('H:i'), $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label) .
            ' and ' .
            Helpers::formatBookingTime($bookingEnd->format('H:i'), $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label) .
            '.',
        ],
        422
      );
    }

    if ($bookingStart->diffInMinutes($serviceTime, false) % $segmentMinutes !== 0) {
      return response()->json(
        [
          'message' => 'Service time must match the configured ' . $segmentMinutes . '-minute segment.',
        ],
        422
      );
    }

    $updateData = [
      'booking_type' => $validated['booking_type'],
      'categories_id' => $validated['category_id'],
      'service_time' => $validated['service_time'],
      'without_service' => false,
      'updated_at' => now(),
    ];

    DB::table('booking_services')
      ->where('id', $bookingServiceId)
      ->update($updateData);

    $bookingDateData = [
      'booking_date' => $validated['booking_date'],
      'updated_at' => now(),
    ];

    if (Schema::hasColumn('bookings', 'booking_date_ethiopian')) {
      $bookingDateData['booking_date_ethiopian'] = $this->gregorianToEthiopianDateString($validated['booking_date']);
    }

    DB::table('bookings')
      ->where('id', $serviceRow->bookings_id)
      ->update($bookingDateData);

    $categoryName =
      DB::table('categories')
        ->where('id', $validated['category_id'])
        ->value('Name') ?:
      DB::table('categories')
        ->where('id', $validated['category_id'])
        ->value('name');

    $this->logBookingAction(
      $serviceRow->bookings_id,
      'Moved Booking Service',
      'Booked',
      ''
    );

    return response()->json([
      'message' => 'Booking moved successfully.',
      'booking_id' => (int) $serviceRow->bookings_id,
      'booking_service_id' => (int) $bookingServiceId,
      'booking_type' => $validated['booking_type'],
      'category_id' => (int) $validated['category_id'],
      'category_name' => $categoryName,
      'booking_date' => $validated['booking_date'],
      'booking_date_ethiopian' => $this->gregorianToEthiopianDateString($validated['booking_date']),
      'time_key' => $validated['service_time'],
      'display_time' => Helpers::formatBookingTime($validated['service_time'], $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label),
    ]);
  }

  public function actions($bookingId)
  {
    return response()->json([
      'actions' => $this->bookingActions($bookingId),
    ]);
  }

  public function details($bookingId)
  {
    $booking = DB::table('bookings')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->where('bookings.id', $bookingId)
      ->select(
        'bookings.*',
        Schema::hasColumn('bookings', 'booking_status_label')
          ? DB::raw('COALESCE(bookings.booking_status_label, statuses.StatusName) as status_name')
          : DB::raw('statuses.StatusName as status_name')
      )
      ->first();

    if (!$booking) {
      return response()->json(
        [
          'message' => 'Booking not found.',
        ],
        404
      );
    }

    return response()->json([
      'booking' => [
        'id' => $booking->id,
        'booking_code' => $booking->booking_code,
        'booking_date' => $this->normalizedBookingGregorianDate($booking),
        'booking_date_ethiopian' => $booking->booking_date_ethiopian ?? null,
        'remark' => $booking->remark,
        'status_id' => $booking->statuses_id,
        'status_name' => $booking->status_name,
        'planned_client_count_spa' => Schema::hasColumn('bookings', 'planned_client_count_spa')
          ? $booking->planned_client_count_spa
          : null,
        'planned_client_count_salon' => Schema::hasColumn('bookings', 'planned_client_count_salon')
          ? $booking->planned_client_count_salon
          : null,
      ],
      'items' => $this->booking_add($bookingId),
      'actions' => $this->bookingActions($bookingId),
    ]);
  }

  public function assignmentAttendance(Request $request)
  { 
    $attendanceDate = $this->attendanceDateFromRequest($request);

    return response()->json([
      'date' => $attendanceDate,
      'spa' => $this->assignmentEmployeesByType(54, $attendanceDate)
        ->map(function ($employee) {
          return [
            'id' => $employee->id,
            'fullname' => $employee->fullname,
            'employee_id' => $employee->employee_id,
            'attendance_time' => $employee->attendance_time,
            'display_time' => $employee->attendance_time
              ? Carbon::parse($employee->attendance_time)->format('g:i A')
              : '-',
          ];
        })
        ->values(),
      'salon' => $this->assignmentEmployeesByType(53, $attendanceDate)
        ->map(function ($employee) {
          return [
            'id' => $employee->id,
            'fullname' => $employee->fullname,
            'employee_id' => $employee->employee_id,
            'attendance_time' => $employee->attendance_time,
            'display_time' => $employee->attendance_time
              ? Carbon::parse($employee->attendance_time)->format('g:i A')
              : '-',
          ];
        })
        ->values(),
    ]);
  }

  private function assignmentCustomersForDate(string $date)
  {
    $directBookingSelect = Schema::hasColumn('booking_services', 'direct_booking')
      ? 'booking_services.direct_booking'
      : DB::raw('0 as direct_booking');
    $statusLabelSelect = Schema::hasColumn('bookings', 'booking_status_label')
      ? DB::raw('COALESCE(bookings.booking_status_label, statuses.StatusName) as status_name')
      : DB::raw('statuses.StatusName as status_name');

    $modeLabels = [
      'walkin' => 'Walk-in',
      'walk-in' => 'Walk-in',
      'phone' => 'Phone',
    ];

    return DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      // Confirmed + Checked-in bookings both live under status id 17.
      ->where('bookings.statuses_id', 17)
      ->whereDate('bookings.booking_date', $date)
      ->select(
        'booking_services.id',
        'booking_services.booking_type',
        'booking_services.booking_mode',
        $directBookingSelect,
        'booking_services.parent_booking_services_id',
        'booking_services.without_service',
        'booking_services.service_time',
        'bookings.booking_code',
        'bookings.remark',
        $statusLabelSelect,
        'memberships.MemberId as client_member_id',
        'memberships.Name as client_name',
        'services.ServiceName as service_name',
        'employees.name as therapist_name'
      )
      ->orderBy('bookings.id')
      ->orderByRaw('COALESCE(booking_services.parent_booking_services_id, booking_services.id)')
      ->orderByRaw('CASE WHEN booking_services.parent_booking_services_id IS NULL THEN 0 ELSE 1 END')
      ->orderBy('booking_services.id')
      ->get()
      ->map(function ($row) use ($modeLabels) {
        $isChild = !is_null($row->parent_booking_services_id);
        $mode = $row->direct_booking
          ? 'Direct Check-in'
          : ($modeLabels[strtolower((string) $row->booking_mode)] ?? ucfirst((string) $row->booking_mode));
        $serviceText = $row->without_service ? 'Without service' : ($row->service_name ?? '');

        return [
          'booking_type' => strtolower((string) $row->booking_type) === 'salon' ? 'salon' : 'spa',
          'is_child' => $isChild,
          'booking_code' => $row->booking_code,
          'client_member_id' => $isChild ? '' : ($row->client_member_id ?? ''),
          'client_name' => $isChild ? '' : ($row->client_name ?? ''),
          'service_name' => $serviceText,
          'mode' => $mode,
          // Not captured yet — populated in the editable assignment pass.
          'placement' => null,
          'therapist_name' => $row->therapist_name ?? '',
          'start_time' => null,
          'finish_time' => null,
          'assigned_by' => null,
          'status_name' => $row->status_name ?? 'Confirmed',
          'remark' => $isChild ? '' : ($row->remark ?? ''),
        ];
      });
  }

  public function assignmentCustomers(Request $request)
  {
    $date = $this->attendanceDateFromRequest($request);
    $rows = $this->assignmentCustomersForDate($date);

    return response()->json([
      'date' => $date,
      'spa' => $rows->where('booking_type', 'spa')->values(),
      'salon' => $rows->where('booking_type', 'salon')->values(),
    ]);
  }

  /**
   * Server-side Yajra DataTable for one Therapist Timing sub-tab (Spa or
   * Salon, per the "category_group" query param). Rows are one per
   * (employee, skill category) pair, pre-sorted by category then Punch In
   * time so the DataTables RowGroup extension can cluster employees under
   * their employee_skill_sets category.
   */
  public function assignmentAttendanceDataTable(Request $request)
  {
    $attendanceDate = $this->attendanceDateFromRequest($request);
    $type = strtolower((string) $request->query('category_group', 'spa')) === 'salon' ? 53 : 54;

    $query = $this->assignmentEmployeesBySkillCategoryBuilder($type, $attendanceDate);

    // Status (Request/Assignment) and Punch Status are both derived/
    // aggregated columns (MAX()/MIN() behind the "selection_mode",
    // "punch_in_time", "punch_out_time" aliases), so they're filtered via
    // HAVING against those aliases rather than a WHERE against a real
    // column — the same multi-select "Frontdesk-style" filters as the
    // Client Assignment table, just applied post-aggregation here.
    $statusFilter = array_values(array_intersect((array) $request->input('status_filter', []), ['request', 'assignment']));
    if (!empty($statusFilter)) {
      $placeholders = implode(',', array_fill(0, count($statusFilter), '?'));
      $query->havingRaw("LOWER(selection_mode) IN ({$placeholders})", $statusFilter);
    }

    $punchStatusFilter = array_values(array_intersect((array) $request->input('punch_status_filter', []), ['punched_in', 'punched_out', 'absent']));
    if (!empty($punchStatusFilter)) {
      $conditions = [];

      if (in_array('punched_in', $punchStatusFilter, true)) {
        $conditions[] = 'punch_in_time IS NOT NULL AND punch_out_time IS NULL';
      }

      if (in_array('punched_out', $punchStatusFilter, true)) {
        $conditions[] = 'punch_in_time IS NOT NULL AND punch_out_time IS NOT NULL';
      }

      if (in_array('absent', $punchStatusFilter, true)) {
        $conditions[] = 'punch_in_time IS NULL';
      }

      $query->havingRaw('(' . implode(' OR ', $conditions) . ')');
    }

    return DataTables::of($query)
      ->filter(function ($query) {
        $search = trim((string) request()->input('search.value', ''));

        if ($search === '') {
          return;
        }

        $like = "%{$search}%";
        $query->where(function ($q) use ($like) {
          $q->where('employees.name', 'like', $like)
            ->orWhere('employees.EmployeeID', 'like', $like)
            ->orWhere('categories.Name', 'like', $like);
        });
      })
      // Employee name on top, Employee ID below it — same two-line
      // treatment as the Customer Assignment table's Customer column.
      ->editColumn('fullname', function ($row) {
        return '<div class="assignment-customer-name">' . e($row->fullname ?: '—') . '</div>'
          . ($row->employee_id ? '<div class="assignment-customer-code text-muted small">' . e($row->employee_id) . '</div>' : '');
      })
      ->editColumn('punch_in_time', fn ($row) => $row->punch_in_time ? Carbon::parse($row->punch_in_time)->format('g:i A') : '-')
      ->editColumn('punch_out_time', fn ($row) => $row->punch_out_time ? Carbon::parse($row->punch_out_time)->format('g:i A') : '-')
      ->editColumn('category_name', fn ($row) => $row->category_name ?: 'N/A')
      ->editColumn('active_client_name', fn ($row) => $row->active_client_name ?: 'N/A')
      ->editColumn('active_service_name', fn ($row) => $row->active_service_name ?: 'N/A')
      ->editColumn('active_ticket_no', fn ($row) => $row->active_ticket_no ?: 'N/A')
      ->editColumn('active_booking_date', fn ($row) => $row->active_booking_date ? Carbon::parse($row->active_booking_date)->format('M d, Y') : 'N/A')
      ->editColumn('active_service_start_time', fn ($row) => $row->active_service_start_time ? Carbon::parse($row->active_service_start_time)->format('g:i A') : 'N/A')
      ->editColumn('active_service_finish_time', fn ($row) => $row->active_service_finish_time ? Carbon::parse($row->active_service_finish_time)->format('g:i A') : 'N/A')
      // Status reflects the therapist's current booking Selection Mode —
      // the short "R"/"A" codes from the statuses table (ids 30/31), N/A
      // when they have no active booking for the date.
      ->addColumn('status', fn ($row) => $this->selectionModeStatusLabel($row->selection_mode ?? null))
      ->editColumn('service_count', fn ($row) => !empty($row->service_count) ? e($row->service_count) : 'N/A')
      ->addColumn('action', function ($row) {
        return '<a href="javascript:void(0)" class="assignment-employee-info-btn"'
          . ' data-employee-id="' . e($row->id) . '"'
          . ' title="View Assignment Info">'
          . '<i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
      })
      ->rawColumns(['fullname', 'action'])
      ->addIndexColumn()
      ->make(true);
}

/**
   * Shapes one assignmentEmployeesByType() row for the Assignment tab's
   * attendance table: formatted Punch In/Out times plus a derived status
   * (Checked In / Checked Out / Absent) based on which punches exist.
   */
  private function formatAssignmentAttendanceRow($employee): array
  {
    $punchIn = $employee->punch_in_time ?? null;
    $punchOut = $employee->punch_out_time ?? null;

    if ($punchIn && $punchOut) {
      $status = 'Checked Out';
    } elseif ($punchIn) {
      $status = 'Checked In';
    } else {
      $status = 'Absent';
    }

    return [
      'id' => $employee->id,
      'fullname' => $employee->fullname,
      'employee_id' => $employee->employee_id,
'attendance_time' => $employee->attendance_time,
      'display_time' => $employee->attendance_time
        ? Carbon::parse($employee->attendance_time)->format('g:i A')
        : '-',
      'punch_in_time' => $punchIn,
      'punch_out_time' => $punchOut,
      'punch_in_display' => $punchIn ? Carbon::parse($punchIn)->format('g:i A') : '-',
      'punch_out_display' => $punchOut ? Carbon::parse($punchOut)->format('g:i A') : '-',
      'status' => $status,
    ];
  }

  /**
   * Powers the Booking page's top stat-card row — one card per real
   * booking status (Booked/Confirmed/Checked In/Assigned/Started/
   * Finished/Cancelled/Rescheduled), shared across the Frontdesk,
   * Assignment and Therapist tabs. Buckets are mutually exclusive and,
   * deliberately, read-only — nothing here writes to bookings/
   * booking_services/booking_status_label, so it can't affect what those
   * fields display elsewhere (the Frontdesk card badges, the Client
   * Assignment table's Status column, etc.). Mirrors the same statuses_id
   * values those other views already key off (16 Booked, 17 Confirmed/
   * Checked In — disambiguated by booking_status_label same as
   * syncBookingInfoActions() does client-side, 19 In Service/Started, 20
   * Service Completed/Finished, 26 Cancelled, 28 Assigned). "Rescheduled"
   * isn't a real statuses_id — it's a Booked/Confirmed booking with at
   * least one "Rescheduled Booking" entry in the `actions` audit log
   * (logged by store()'s reschedule branch), shown instead of Booked/
   * Confirmed rather than alongside it, same as before.
   */
  public function bookingStatusSummary(Request $request)
  {
    $date = $request->query('date') ?: Carbon::now(config('app.display_timezone', 'Africa/Addis_Ababa'))->toDateString();

    $rescheduleLog = DB::table('actions')
      ->where('pagename', 'booking')
      ->where('action', 'Rescheduled Booking')
      ->groupBy('pageid')
      ->select('pageid', DB::raw('COUNT(*) as reschedule_count'));

    $rows = DB::table('bookings')
      ->leftJoinSub($rescheduleLog, 'resch', 'resch.pageid', '=', 'bookings.id')
      ->whereDate('bookings.booking_date', $date)
      ->select(
        'bookings.statuses_id',
        'bookings.booking_status_label',
        DB::raw('COALESCE(resch.reschedule_count, 0) as reschedule_count')
      )
      ->get();

    $counts = [
      'booked' => 0,
      'confirmed' => 0,
      'checked_in' => 0,
      'assigned' => 0,
      'started' => 0,
      'finished' => 0,
      'cancelled' => 0,
      'rescheduled' => 0,
    ];

    foreach ($rows as $row) {
      $statusId = (int) $row->statuses_id;
      $label = strtolower(trim($row->booking_status_label ?? ''));
      $hasRescheduled = (int) $row->reschedule_count > 0;

      if ($statusId === 26) {
        $counts['cancelled']++;
      } elseif ($statusId === 20) {
        $counts['finished']++;
      } elseif ($statusId === 19) {
        $counts['started']++;
      } elseif ($statusId === 28) {
        $counts['assigned']++;
      } elseif ($statusId === 17 && $label === 'confirmed') {
        $counts[$hasRescheduled ? 'rescheduled' : 'confirmed']++;
      } elseif ($statusId === 17) {
        $counts['checked_in']++;
      } elseif ($statusId === 16) {
        $counts[$hasRescheduled ? 'rescheduled' : 'booked']++;
      }
    }

    return response()->json($counts);
  }

  /**
   * Query builder version of assignmentCustomersForDate() — the mode/service
   * name/customer-vs-"Same client" logic is expressed in SQL (CASE/IF
   * expressions) instead of a post-fetch ->map(), so it can be pushed down
   * to the DB for the combined Spa+Salon Customer Assignment DataTable.
   */
  public function assignmentCustomersQuery(string $date)
  {
    // Per-service, not the booking's shared status — a booking with two
    // services (e.g. Massage then Moroccan Bath for the same client)
    // starting the first one moves the whole *booking* to In Service, but
    // the second service hasn't actually started yet. Falling back to the
    // booking's own status here would show "In Service" for both rows even
    // though only one is. Each row's own progress fields (floor/start/
    // finish time) always take priority; only a completely untouched row
    // falls back to Checked In (the only one of the four visible
    // statuses — 17/28/19/20 — that never depends on a row-level field).
    $statusLabelSelect = DB::raw("
      CASE
        WHEN booking_services.cancelled_at IS NOT NULL THEN 'Cancelled'
        WHEN booking_services.service_finish_time IS NOT NULL THEN 'Service Completed'
        WHEN booking_services.service_start_time IS NOT NULL THEN 'In Service'
        WHEN booking_services.floor IS NOT NULL THEN 'Assigned'
        ELSE 'Checked In'
      END as status_name
    ");
    $directBookingSelect = Schema::hasColumn('booking_services', 'direct_booking')
      ? 'booking_services.direct_booking'
      : DB::raw('0 as direct_booking');

    // Same order the query is ultimately sorted by — reused inside the
    // window function below so the running "parent row number" lines up
    // with the row order actually returned (parent rows first, then any of
    // their child rows directly after, matching the group they belong to).
    $orderExpr = 'bookings.id, '
      . 'COALESCE(booking_services.parent_booking_services_id, booking_services.id), '
      . 'CASE WHEN booking_services.parent_booking_services_id IS NULL THEN 0 ELSE 1 END, '
      . 'booking_services.id';

    // Most recent moment each booking actually became Checked In — a
    // booking created directly as Checked In (Direct Check-in) logs it as
    // part of "Created Booking"; one booked first and checked in later
    // logs a separate "Checked In Booking" action. MAX, not MIN: a booking
    // can be checked in, sent back to Booked (Undo/Reschedule), and
    // checked in again later — MIN would keep surfacing that first,
    // now-stale check-in time (e.g. from a much earlier day) instead of
    // the current, actually-active one.
    $checkInLog = DB::table('actions')
      ->where('pagename', 'booking')
      ->where('status', 'Checked In')
      ->groupBy('pageid')
      ->select('pageid', DB::raw('MAX(created_at) as checked_in_at'));

    return DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->leftJoin('spa_rooms', 'booking_services.spa_rooms_id', '=', 'spa_rooms.id')
      ->leftJoinSub($checkInLog, 'checkin_log', 'checkin_log.pageid', '=', 'bookings.id')
      // Checked In (pending assignment), Assigned (therapist/floor/room
      // staged but not started), In Service (started), and Service
      // Completed (finished) all stay visible on the Assignment tab so the
      // whole workflow can be tracked from one place.
      ->whereIn('bookings.statuses_id', [17, 28, 19, 20])
      ->whereDate('bookings.booking_date', $date)
      ->select(
        'booking_services.id',
        'booking_services.bookings_id',
        'booking_services.therapists_id',
        'booking_services.ticket_no',
        'booking_services.floor',
        'booking_services.planned_start_time',
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'checkin_log.checked_in_at',
        DB::raw("COALESCE(spa_rooms.name, '') as room_name"),
        $directBookingSelect,
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as type_label"),
        DB::raw('IF(booking_services.parent_booking_services_id IS NOT NULL, 1, 0) as is_child'),
        // Child rows (same client, additional service) don't get a row
        // number at all — only parent rows count towards it, so the
        // visible numbering never skips/duplicates around a child row.
        DB::raw("
          CASE WHEN booking_services.parent_booking_services_id IS NULL
            THEN SUM(CASE WHEN booking_services.parent_booking_services_id IS NULL THEN 1 ELSE 0 END)
                 OVER (ORDER BY {$orderExpr})
            ELSE NULL
          END as parent_row_number
        "),
        // "Client" shows the Client Name + Phone (not the client's member
        // code) — child rows show "Same client" instead. Booking # is its
        // own separate column now, sourced from the same booking_code.
        DB::raw("IF(booking_services.parent_booking_services_id IS NOT NULL, '', COALESCE(bookings.booking_code, '')) as booking_code_display"),
        DB::raw("IF(booking_services.parent_booking_services_id IS NOT NULL, '', COALESCE(bookings.booking_code, '')) as booking_code_only"),
        // Unlike the two above, never blanked for a child row — this is
        // what rows sharing the same booking (a group booking's several
        // clients, or one client's several services) actually get grouped
        // by client-side; booking_code_only/_display staying blank for
        // children is exactly why they can't be reused for that.
        DB::raw('COALESCE(bookings.booking_code, CONCAT(\'#\', bookings.id)) as booking_code_group'),
        DB::raw("IF(booking_services.parent_booking_services_id IS NOT NULL, '', COALESCE(memberships.Name, '')) as client_name"),
        DB::raw("IF(booking_services.parent_booking_services_id IS NOT NULL, '', COALESCE(memberships.Mobile, memberships.Phone, '')) as client_phone"),
        DB::raw("IF(booking_services.without_service = 1, 'Without service', COALESCE(services.ServiceName, '')) as service_name"),
        'booking_services.service_time',
        'booking_services.selection_mode',
        DB::raw("COALESCE(employees.name, '') as therapist_name"),
        $statusLabelSelect
      )
      ->orderByRaw($orderExpr);
  }

  /**
   * Server-side Yajra DataTable combining Spa + Salon confirmed/checked-in
   * customer assignments (with a "Type" column) into the single Customer
   * Assignment table on the Assignment tab, replacing the old two-table
   * Spa/Salon tab split.
   */
  public function assignmentCustomersDataTable(Request $request)
  {
    $date = $this->attendanceDateFromRequest($request);
    $query = $this->assignmentCustomersQuery($date);

    // Each filter is a multi-select (Frontdesk-style "Select All/Deselect
    // All" dropdown) — an empty array means no constraint, same as before.
    $typeFilter = array_values(array_intersect((array) $request->input('type_filter', []), ['spa', 'salon']));
    if (!empty($typeFilter)) {
      $query->whereIn('booking_services.booking_type', $typeFilter);
    }

    $statusFilter = array_filter((array) $request->input('status_filter', []), fn ($v) => $v !== null && $v !== '');
    if (!empty($statusFilter)) {
      $query->whereIn('bookings.statuses_id', array_map('intval', $statusFilter));
    }

    $bookingModeFilter = array_values(array_intersect((array) $request->input('booking_mode_filter', []), ['direct', 'booking']));
    if (!empty($bookingModeFilter) && count($bookingModeFilter) === 1 && Schema::hasColumn('booking_services', 'direct_booking')) {
      // Both picked = no filter (same as neither picked); only a single
      // pick actually narrows anything.
      $query->where('booking_services.direct_booking', $bookingModeFilter[0] === 'direct' ? 1 : 0);
    }

    $floorFilter = array_filter((array) $request->input('floor_filter', []), fn ($v) => $v !== null && $v !== '');
    if (!empty($floorFilter)) {
      $query->whereIn('booking_services.floor', $floorFilter);
    }

    $therapistFilter = array_filter((array) $request->input('therapist_filter', []), fn ($v) => $v !== null && $v !== '');
    if (!empty($therapistFilter)) {
      $query->whereIn('booking_services.therapists_id', array_map('intval', $therapistFilter));
    }

    return DataTables::of($query)
      ->filter(function ($query) {
        $search = trim((string) request()->input('search.value', ''));

        if ($search === '') {
          return;
        }

        $like = "%{$search}%";
        $query->where(function ($q) use ($like) {
          $q->where('bookings.booking_code', 'like', $like)
            ->orWhere('memberships.Name', 'like', $like)
            ->orWhere('services.ServiceName', 'like', $like)
            ->orWhere('employees.name', 'like', $like)
            ->orWhere('statuses.StatusName', 'like', $like);

          if (Schema::hasColumn('bookings', 'booking_status_label')) {
            $q->orWhere('bookings.booking_status_label', 'like', $like);
          }
        });
      })
      ->addColumn('row_number', fn ($row) => $row->is_child ? '' : (int) $row->parent_row_number)
      ->editColumn('booking_code_display', function ($row) {
        if ($row->is_child) {
          return '<span class="text-muted font-italic">Same client</span>';
        }

        $name = trim((string) ($row->client_name ?: ''));
        $phone = trim((string) ($row->client_phone ?? ''));

        if ($name === '' && $phone === '') {
          return '—';
        }

        $nameLine = trim($name . ($phone !== '' ? ' · ' . $phone : ''));

        return '<div class="assignment-customer-name">' . e($nameLine ?: '—') . '</div>';
      })
      ->editColumn('booking_code_only', function ($row) {
        if ($row->is_child) {
          return '<span class="text-muted font-italic">Same client</span>';
        }

        $code = trim((string) ($row->booking_code_only ?: ''));

        return $code !== '' ? e($code) : 'N/A';
      })
      ->editColumn('service_time', fn ($row) => $row->service_time ? Carbon::parse($row->service_time)->format('g:i A') : 'N/A')
      ->editColumn('direct_booking', fn ($row) => $row->direct_booking ? 'Direct' : 'Booking')
      ->editColumn('checked_in_at', fn ($row) => $row->checked_in_at ? Carbon::parse($row->checked_in_at)->format('g:i A') : 'N/A')
      ->editColumn('floor', fn ($row) => $row->floor ?: 'N/A')
      ->editColumn('room_name', fn ($row) => $row->room_name ?: 'N/A')
      ->editColumn('selection_mode', fn ($row) => ucfirst(strtolower($row->selection_mode ?: 'assignment')))
      // service_start_time is only set once Start Service actually runs —
      // before that, a service that's already through Assign has a
      // planned_start_time (the time staff picked at Assign) instead, so
      // this column doesn't sit at "N/A" for the entire Assigned/In
      // Service-pending window even though a time was in fact chosen.
      ->editColumn('service_start_time', function ($row) {
        if ($row->service_start_time) {
          return Carbon::parse($row->service_start_time)->format('g:i A');
        }

        if ($row->planned_start_time) {
          return Carbon::parse($row->planned_start_time)->format('g:i A') . ' <span class="text-muted small">(planned)</span>';
        }

        return 'N/A';
      })
      ->editColumn('service_finish_time', fn ($row) => $row->service_finish_time ? Carbon::parse($row->service_finish_time)->format('g:i A') : 'N/A')
      // Ticket card: the code on top, Floor + assigned Start Time
      // underneath — the same info a coat-check-style ticket stub would
      // carry, so the number alone doesn't have to be cross-referenced
      // against other columns to know where/when it applies.
      ->editColumn('ticket_no', function ($row) {
        $ticket = trim((string) ($row->ticket_no ?? ''));

        if ($ticket === '') {
          return 'N/A';
        }

        $meta = [];
        if (!empty($row->floor)) {
          $meta[] = e($row->floor);
        }
        if (!empty($row->service_start_time)) {
          $meta[] = e(Carbon::parse($row->service_start_time)->format('g:i A'));
        }

        return '<div class="assignment-customer-name">' . e($ticket) . '</div>'
          . ($meta ? '<div class="assignment-customer-code text-muted small">' . implode(' · ', $meta) . '</div>' : '');
      })
      ->editColumn('therapist_name', fn ($row) => $row->therapist_name ?: 'N/A')
      ->addColumn('action', function ($row) {
        // Matches clients.blade.php's per-row "View" info icon convention
        // (fa-regular fa-circle-info fa-xl, theme cyan) instead of a filled
        // button icon. Carries the specific service row id too — "Assign
        // Therapist" lives in the Assignment Booking Information modal's
        // Actions dropdown now, scoped to whichever row opened it.
        return '<a href="javascript:void(0)" class="assignment-customer-info-btn"'
          . ' data-booking-id="' . e($row->bookings_id) . '"'
          . ' data-service-id="' . e($row->id) . '"'
          . ' data-type-label="' . e($row->type_label) . '"'
          . ' title="View Booking Info">'
          . '<i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
      })
      ->rawColumns(['booking_code_display', 'booking_code_only', 'ticket_no', 'service_start_time', 'action'])
      ->make(true);
  }

  /**
   * Punched-in therapists eligible for one booking_services row: skilled in
   * the service's specific category when possible (falling back to the
   * booking's Spa/Salon group), present on the booking date (PunchType=1),
   * ordered earliest punch-in first so the system-preferred therapist is
   * always the first entry.
   */
  public function assignmentAvailableTherapists(Request $request)
  {
    // category_id (+ booking_type, + date) is the fallback for a row the
    // Assign modal's own "Add Service" (+) just built client-side — it
    // doesn't have a real booking_services row yet to look up, only the
    // category/type/date the user just picked (same fallback pattern
    // assignmentAvailableRooms() already uses for the same reason).
    $categoryId = $request->query('category_id');

    if ($categoryId) {
      $date = $request->query('date')
        ? Carbon::parse($request->query('date'))->toDateString()
        : Carbon::now(config('app.display_timezone', 'Africa/Addis_Ababa'))->toDateString();
      $group = strtolower((string) $request->query('booking_type')) === 'salon' ? 53 : 54;
    } else {
      $service = DB::table('booking_services')
        ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
        ->where('booking_services.id', $request->query('booking_service_id'))
        ->select('booking_services.*', 'bookings.booking_date')
        ->first();

      if (!$service) {
        return response()->json(['message' => 'Booking service not found.'], 404);
      }

      $date = Carbon::parse($service->booking_date)->toDateString();
      $group = strtolower((string) $service->booking_type) === 'salon' ? 53 : 54;
      $categoryId = $service->categories_id;
    }

    $requirePunchIn = (bool) $this->getBookingTimeSetting()->require_punch_in_therapist;

    $therapists = $this->punchedInTherapists($date, $group, $categoryId, $requirePunchIn);

    if ($therapists->isEmpty() && $categoryId) {
      // No therapist skilled in the exact category — offer the wider
      // Spa/Salon group instead of an empty list.
      $therapists = $this->punchedInTherapists($date, $group, null, $requirePunchIn);
    }

    // "Mini previous work" — how many services each of these therapists is
    // STILL UNFINISHED today (not how many they've done in total — one
    // that's already Finished isn't "busy" anymore), so staff see at a
    // glance who's actually tied up right now before picking one. Same
    // definition assignTherapistToBookingService()'s own repeat-assignment
    // warning uses, just visible up front here instead of only after the
    // fact — once a therapist's earlier service is marked Finished, both
    // this count and that warning clear for her.
    $todaysServiceCounts = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->whereIn('booking_services.therapists_id', $therapists->pluck('id'))
      ->where('bookings.statuses_id', '!=', 26)
      ->whereNull('booking_services.service_finish_time')
      ->whereNull('booking_services.cancelled_at')
      ->whereDate('bookings.booking_date', $date)
      ->select('booking_services.therapists_id', DB::raw('COUNT(*) as cnt'))
      ->groupBy('booking_services.therapists_id')
      ->pluck('cnt', 'therapists_id');

    // What each still-busy therapist is currently tied up with — same rows
    // the count above is drawn from, just with enough detail (type +
    // service name) to name it in the repeat-assignment nudge instead of
    // just saying "another service". A therapist with more than one
    // unfinished service today only shows the first one (ORDER BY id) —
    // naming all of them would clutter a one-line warning for a rare case.
    $todaysBusyServices = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->whereIn('booking_services.therapists_id', $therapists->pluck('id'))
      ->where('bookings.statuses_id', '!=', 26)
      ->whereNull('booking_services.service_finish_time')
      ->whereNull('booking_services.cancelled_at')
      ->whereDate('bookings.booking_date', $date)
      ->select(
        'booking_services.therapists_id',
        'booking_services.id',
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as booking_type_label"),
        DB::raw("IF(booking_services.without_service = 1, 'Without service', COALESCE(services.ServiceName, 'N/A')) as service_name")
      )
      ->orderBy('booking_services.id')
      ->get()
      ->groupBy('therapists_id')
      ->map(function ($rows) {
        $first = $rows->first();
        return $first->booking_type_label . ' - ' . $first->service_name;
      });

    return response()->json([
      'date' => $date,
      'therapists' => $therapists->map(function ($t) use ($todaysServiceCounts, $todaysBusyServices) {
        return [
          'id' => $t->id,
          'name' => $t->name,
          'punch_in_display' => $t->punch_in_time ? Carbon::parse($t->punch_in_time)->format('g:i A') : '-',
          'services_today' => (int) ($todaysServiceCounts[$t->id] ?? 0),
          'busy_with' => $todaysBusyServices[$t->id] ?? null,
        ];
      })->values(),
    ]);
  }

  private function punchedInTherapists(string $date, int $group, ?int $categoryId, bool $requirePunchIn = true)
  {
    // Round-robin fairness — least-assigned-today therapist first (ties
    // broken by earliest punch-in, the sole previous ordering), so
    // whoever's had the fewest turns today keeps coming up first/
    // preselected. Once everyone in the category has had one turn, this
    // same sort naturally starts preferring whoever's on their fewest-
    // second turn next, and so on — no separate "round" needs tracking,
    // it falls out of this one sort every time. Counts every non-
    // cancelled assignment today regardless of finished/unfinished
    // (unlike the "already busy" warning in assignTherapistToBookingService,
    // which only cares about still-unfinished ones) — a therapist who
    // already finished one service today has still had her turn.
    $todaysAssignmentCounts = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->whereNotNull('booking_services.therapists_id')
      ->where('bookings.statuses_id', '!=', 26)
      ->whereDate('bookings.booking_date', $date)
      ->groupBy('booking_services.therapists_id')
      ->select('booking_services.therapists_id', DB::raw('COUNT(*) as cnt'));

    $attendanceJoin = function ($join) use ($date) {
      $join
        ->on('attendance_logs.employees_id', '=', 'employees.id')
        ->where('attendance_logs.Date', '=', $date)
        ->where('attendance_logs.PunchType', '=', 1);
    };

    $query = DB::table('employees')
      ->join('employee_skill_sets', 'employees.id', '=', 'employee_skill_sets.employees_id')
      ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id');

    // Off (require_punch_in_therapist setting) lets every active, skilled
    // therapist through regardless of attendance today — a LEFT JOIN
    // instead of the usual INNER JOIN, so someone with no attendance_logs
    // row for today still shows up, just with a null punch_in_time,
    // instead of being excluded entirely (which is what produced "No
    // punched-in therapist is available" with no way around it for spas
    // that don't track attendance/punch-in at all).
    if ($requirePunchIn) {
      $query->join('attendance_logs', $attendanceJoin);
    } else {
      $query->leftJoin('attendance_logs', $attendanceJoin);
    }

    return $query
      ->leftJoinSub($todaysAssignmentCounts, 'today_counts', 'today_counts.therapists_id', '=', 'employees.id')
      ->where('employees.Status', 'Active')
      // The Spa/Salon group check must always run, even when also narrowing
      // to one specific category — a booking service's categories_id can be
      // mistagged relative to its own booking_type (seen live: a "spa" row
      // using category 60 "Barbershop", which itself belongs to the Salon
      // group), and skipping this check in that branch previously let a
      // wrong-group therapist (e.g. Salon) get offered for the mismatched
      // booking. Narrowing to $categoryId now only ever restricts within
      // the correct group, never bypasses it.
      ->where(function ($query) use ($group) {
        $query->where('categories.categories_id', $group)->orWhere('employee_skill_sets.type', $group);
      })
      ->when($categoryId, function ($query) use ($categoryId) {
        $query->where('employee_skill_sets.categories_id', $categoryId);
      })
      ->groupBy('employees.id', 'employees.name')
      ->select(
        'employees.id',
        'employees.name',
        DB::raw('MIN(attendance_logs.Time) as punch_in_time'),
        DB::raw('COALESCE(MAX(today_counts.cnt), 0) as today_count')
      )
      ->orderByRaw('COALESCE(MAX(today_counts.cnt), 0) asc')
      // Punched-in-today therapists still sort ahead of not-punched-in
      // ones on a tie (only reachable when requirePunchIn is off, since
      // otherwise every row here has a real punch time) — MySQL sorts
      // NULL first on ASC, so without this a whole page of never-punched-
      // in therapists would bury everyone who actually punched in today.
      ->orderByRaw('MIN(attendance_logs.Time) IS NULL asc')
      ->orderByRaw('MIN(attendance_logs.Time) asc')
      ->get();
  }

  /**
   * Active spa_rooms scoped to a booking_service's own category — a room
   * is tied to one specific category (e.g. "Massage service"), same
   * scoping rule as assignmentAvailableTherapists but on categories_id
   * alone (rooms aren't skill-tagged like therapists, so there's no
   * Spa/Salon-group fallback to widen to if the exact category has none).
   */
  public function assignmentAvailableRooms(Request $request)
  {
    // category_id is the fallback for a row the Assign modal's own "Add
    // Service" (+) just built client-side — it doesn't have a real
    // booking_services row yet to look up, only the category the user
    // just picked.
    $categoryId = $request->query('category_id');

    if (!$categoryId) {
      $service = DB::table('booking_services')->where('id', $request->query('booking_service_id'))->first();

      if (!$service) {
        return response()->json(['message' => 'Booking service not found.'], 404);
      }

      $categoryId = $service->categories_id;
    }

    $rooms = Schema::hasTable('spa_rooms')
      ? DB::table('spa_rooms')
        ->where('status', 'Active')
        ->where('categories_id', $categoryId)
        ->orderBy('name')
        ->get(['id', 'name', 'room_code'])
      : collect();

    return response()->json([
      'rooms' => $rooms->map(function ($r) {
        return [
          'id' => $r->id,
          'label' => trim($r->name . ($r->room_code ? ' (' . $r->room_code . ')' : '')),
        ];
      })->values(),
    ]);
  }

  /**
   * Therapist options for the Client Assignment table's Therapist filter —
   * scoped to the visible date (not the full staff roster) so the dropdown
   * only lists therapists actually assigned to something that day.
   */
  public function assignmentTherapistFilterOptions(Request $request)
  {
    $date = $this->attendanceDateFromRequest($request);

    $therapists = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->join('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->whereIn('bookings.statuses_id', [17, 28, 19, 20])
      ->whereDate('bookings.booking_date', $date)
      ->select('employees.id', 'employees.name')
      ->distinct()
      ->orderBy('employees.name')
      ->get();

    return response()->json(['therapists' => $therapists]);
  }

  /**
   * Every task (booking_services row) assigned to one therapist for a
   * given date — used by the Employee Information modal on the Therapist
   * Timing table. Strictly scoped to that therapist's own rows; other
   * therapists' bookings never appear here.
   */
  public function assignmentEmployeeTasks(Request $request)
  {
    $employeeId = $request->query('employee_id');
    // Always today — regardless of whatever date the Frontdesk calendar
    // currently happens to be showing. This modal is "what is this
    // employee doing today", not a historical lookup, so it deliberately
    // ignores any date the caller might pass.
    $date = Carbon::now(config('app.display_timezone', 'Africa/Addis_Ababa'))->toDateString();

    $employee = DB::table('employees')->where('id', $employeeId)->first();

    if (!$employee) {
      return response()->json(['message' => 'Employee not found.'], 404);
    }

    $directBookingSelect = Schema::hasColumn('booking_services', 'direct_booking')
      ? 'booking_services.direct_booking'
      : DB::raw('0 as direct_booking');

    $statusLabelSelect = Schema::hasColumn('bookings', 'booking_status_label')
      ? DB::raw('COALESCE(bookings.booking_status_label, statuses.StatusName) as status_name')
      : DB::raw('statuses.StatusName as status_name');

    // Most recent Checked In action per booking — same MAX(created_at)
    // convention (not MIN) used everywhere else this session, so a
    // booking that was checked in, undone, and checked in again doesn't
    // surface its old, now-stale first check-in time.
    $checkInLog = DB::table('actions')
      ->where('pagename', 'booking')
      ->where('status', 'Checked In')
      ->groupBy('pageid')
      ->select('pageid', DB::raw('MAX(created_at) as checked_in_at'));

    $tasks = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('spa_rooms', 'booking_services.spa_rooms_id', '=', 'spa_rooms.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->leftJoinSub($checkInLog, 'checkin_log', 'checkin_log.pageid', '=', 'bookings.id')
      ->where('booking_services.therapists_id', $employeeId)
      ->whereDate('bookings.booking_date', $date)
      ->where('bookings.statuses_id', '!=', 26)
      ->select(
        'booking_services.id',
        'bookings.booking_code',
        'bookings.statuses_id',
        $statusLabelSelect,
        DB::raw("COALESCE(memberships.Name, '') as client_name"),
        DB::raw('COALESCE(memberships.Mobile, memberships.Phone) as client_phone'),
        'booking_services.ticket_no',
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as booking_type_label"),
        $directBookingSelect,
        DB::raw("COALESCE(categories.name, '') as category_name"),
        DB::raw("IF(booking_services.without_service = 1, 'Without service', COALESCE(services.ServiceName, '')) as service_name"),
        'booking_services.selection_mode',
        'booking_services.service_time',
        'checkin_log.checked_in_at',
        'booking_services.floor',
        DB::raw("COALESCE(spa_rooms.name, '') as room_name"),
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'booking_services.assignment_remark',
        'booking_services.cancelled_at'
      )
      // Grouped by booking first — the front end's RowGroup (see
      // renderEmployeeInfoTasks()) merges consecutive same-booking rows
      // into one group header, which only works if rows for the same
      // booking are actually adjacent; sorting by service_start_time
      // alone (the old order) could interleave two different bookings'
      // rows and split one booking's group into repeats.
      ->orderBy('booking_services.bookings_id')
      ->orderByDesc('booking_services.service_start_time')
      ->get()
      ->map(function ($row) {
        // Per-service status, same override booking_add() itself uses —
        // the booking's own shared status_name only reflects whichever
        // service last changed, so a therapist's OTHER service on the
        // same multi-service booking could otherwise show the wrong stage.
        $serviceStatusName = $row->status_name;
        if ($row->cancelled_at) {
          $serviceStatusName = 'Cancelled';
        } elseif (in_array((int) $row->statuses_id, [17, 19, 20, 28], true)) {
          if ($row->service_finish_time) {
            $serviceStatusName = 'Service Completed';
          } elseif ($row->service_start_time) {
            $serviceStatusName = 'In Service';
          } elseif ($row->floor) {
            $serviceStatusName = 'Assigned';
          } else {
            $serviceStatusName = 'Checked In';
          }
        }

        return [
          'id' => $row->id,
          'booking_code' => $row->booking_code ?: 'N/A',
          'status_name' => $serviceStatusName ?: 'N/A',
          'client_name' => $row->client_name ?: 'N/A',
          'client_phone' => $row->client_phone ?: '',
          'ticket_no' => $row->ticket_no ?: 'N/A',
          'booking_type_label' => $row->booking_type_label,
          'booking_mode_label' => $row->direct_booking ? 'Direct' : 'Booking',
          'category_name' => $row->category_name ?: 'N/A',
          'service_name' => $row->service_name ?: 'N/A',
          // Raw mode ('request'/'assignment'), capitalized client-side via
          // bookingInfoTitle() — same treatment the Assignment Information
          // modal's own Selection Mode column already uses. Was previously
          // the short "R"/"A" codes selectionModeStatusLabel() returns for
          // the Therapist Timing table's own compact Status column — fine
          // there (deliberately abbreviated for a dense grid), but this is
          // a fully-labeled "Selection Mode" column, not a status code.
          'selection_mode' => strtolower((string) ($row->selection_mode ?: 'assignment')),
          'booking_time' => $row->service_time ? Carbon::parse($row->service_time)->format('g:i A') : 'N/A',
          'checked_in_at' => $row->checked_in_at ? Carbon::parse($row->checked_in_at)->format('g:i A') : 'N/A',
          'floor' => $row->floor ?: 'N/A',
          'room_name' => $row->room_name ?: 'N/A',
          'service_start_time' => $row->service_start_time ? Carbon::parse($row->service_start_time)->format('g:i A') : 'N/A',
          'service_finish_time' => $row->service_finish_time ? Carbon::parse($row->service_finish_time)->format('g:i A') : 'N/A',
          'assignment_remark' => $row->assignment_remark ?: '',
        ];
      })
      ->values();

    return response()->json([
      'employee' => [
        'id' => $employee->id,
        'name' => $employee->name,
      ],
      'date' => Carbon::parse($date)->format('M d, Y'),
      'tasks' => $tasks,
    ]);
  }

  /**
   * "R" / "A" short status codes from the statuses table (ids 30/31) for a
   * booking_services row's selection_mode — used on the Therapist Timing
   * table and the Employee Information modal's task list instead of the
   * full "Request"/"Assignment" words.
   */
  private function selectionModeStatusLabel(?string $mode): string
  {
    static $labels = null;

    if ($labels === null) {
      $labels = [
        'request' => DB::table('statuses')->where('id', 30)->value('StatusName') ?: 'R',
        'assignment' => DB::table('statuses')->where('id', 31)->value('StatusName') ?: 'A',
      ];
    }

    $mode = strtolower((string) $mode);

    if ($mode === 'request') {
      return $labels['request'];
    }

    return $mode !== '' ? $labels['assignment'] : 'N/A';
  }

  /**
   * Atomically hands out the next per-day, per-type ticket sequence
   * number from ticket_counters. insertOrIgnore() + a locked transaction
   * (rather than the old plain COUNT(*)+1) means two therapist
   * assignments landing in the same instant can never be handed the same
   * number — the unique (counter_date, booking_type) row serializes
   * concurrent callers instead of racing on a read.
   */
  private function nextAssignmentTicketNumber(string $bookingType, string $today): int
  {
    return DB::transaction(function () use ($bookingType, $today) {
      DB::table('ticket_counters')->insertOrIgnore([
        'counter_date' => $today,
        'booking_type' => $bookingType,
        'next_number' => 0,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      $row = DB::table('ticket_counters')
        ->where('counter_date', $today)
        ->where('booking_type', $bookingType)
        ->lockForUpdate()
        ->first();

      $number = (int) $row->next_number + 1;

      DB::table('ticket_counters')
        ->where('id', $row->id)
        ->update(['next_number' => $number, 'updated_at' => now()]);

      return $number;
    });
  }

  /**
   * Type-prefixed, per-day sequential ticket number for a newly-assigned
   * service, e.g. "SP-0001" / "SL-0001" — independent counters per
   * Spa/Salon (a busy Salon day doesn't skip/shift the Spa sequence or
   * vice versa), resetting daily. Prefixes come from ticket_settings
   * (Spa Settings > Ticket Management), falling back to SP/SL if the
   * table is missing or empty.
   */
  private function generateAssignmentTicketNo(string $bookingType): string
  {
    // Matches the app's own "today" (attendanceDateFromRequest()) rather
    // than the server's UTC date, so the daily reset lines up with the
    // date the Assignment tab actually considers "today".
    $today = Carbon::now('Africa/Addis_Ababa')->toDateString();
    $type = strtolower($bookingType) === 'salon' ? 'salon' : 'spa';

    $prefixColumn = $type === 'salon' ? 'salon_prefix' : 'spa_prefix';
    $settingRow = DB::table('ticket_settings')->orderByDesc('id')->first();
    $prefix = ($settingRow->{$prefixColumn} ?? null) ?: ($type === 'salon' ? 'SL' : 'SP');
    $digitLength = (int) ($settingRow->digit_length ?? 4) ?: 4;

    $number = $this->nextAssignmentTicketNumber($type, $today);

    return $prefix . '-' . str_pad((string) $number, $digitLength, '0', STR_PAD_LEFT);
  }

  /**
   * "Client Name (phone)" for the client-gap conflict message below —
   * naming who the conflict is actually about instead of the vague "This
   * client", which matters once staff are batch-assigning several rows at
   * once and a plain "This client" doesn't say which one tripped the rule.
   * Falls back to "This client" if the membership record is somehow gone.
   */
  private function clientLabelForConflict($clientsId): string
  {
    $client = DB::table('memberships')->where('id', $clientsId)->first();

    if (!$client) {
      return 'This client';
    }

    $phone = $client->Mobile ?: $client->Phone;
    $name = trim((string) $client->Name) ?: 'This client';

    return $phone ? "{$name} ({$phone})" : $name;
  }

  /**
   * Adds an extra service for the same client under an EXISTING booking
   * (same booking code) — e.g. a customer already checked in for a
   * Massage decides they also want a Nail service. Always chained as a
   * child under the group's own root row, the same way "two services,
   * one visit" already works everywhere else in this module, rather than
   * starting a brand new booking for the same visit. Same field set as
   * the Add Booking form's own "add service" row (Category/Service/
   * Selection Mode/Therapist/Time) but submitted through this narrow,
   * additive endpoint rather than the booking form's edit-save — that
   * save deletes and re-inserts every booking_services row for the
   * booking from what's on the form, which doesn't carry floor/therapist/
   * ticket/start-finish time at all, so reusing it here would wipe out
   * any service in this booking that's already been assigned or started.
   */
  public function addServiceToBooking(Request $request)
  {
    $validated = $request->validate([
      'reference_service_id' => ['required', 'integer', 'exists:booking_services,id'],
      'category_id' => ['required', 'integer', 'exists:categories,id'],
      'service_id' => ['required', 'integer', 'exists:services,id'],
      'selection_mode' => ['nullable', 'in:assignment,request'],
      'therapist_id' => ['nullable', 'integer'],
      'service_time' => ['required', 'date_format:H:i'],
    ]);

    $reference = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.id', $validated['reference_service_id'])
      ->select(
        'booking_services.*',
        'bookings.statuses_id as booking_status_id',
        'bookings.booking_code',
        'bookings.booking_status_label'
      )
      ->first();

    if (!$reference) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if ((int) $reference->booking_status_id === 26) {
      return response()->json(['message' => 'This booking has been cancelled.'], 422);
    }

    $category = DB::table('categories')->where('id', $validated['category_id'])->first();

    if (!$category) {
      return response()->json(['message' => 'Category not found.'], 404);
    }

    $service = DB::table('services')
      ->where('id', $validated['service_id'])
      ->where('categories_id', $validated['category_id'])
      ->first();

    if (!$service) {
      return response()->json(['message' => 'Service not found for that category.'], 404);
    }

    $selectionMode = $validated['selection_mode'] ?? 'assignment';
    $therapistId = null;

    if ($selectionMode === 'request') {
      // Required — the client asked for this therapist specifically.
      $therapist = DB::table('employees')->where('id', $validated['therapist_id'] ?? null)->where('Status', 'Active')->first();

      if (!$therapist) {
        return response()->json(['message' => 'Select a therapist for Request mode.'], 422);
      }

      $therapistId = $therapist->id;
    } elseif (!empty($validated['therapist_id'])) {
      // Optional in Assignment mode — staff can pick one early instead of
      // waiting for the full Assign flow later; silently ignored (not an
      // error) if the id doesn't resolve to a real active employee.
      $therapist = DB::table('employees')->where('id', $validated['therapist_id'])->where('Status', 'Active')->first();
      $therapistId = $therapist->id ?? null;
    }

    // Chain under the group's own root row (not necessarily the reference
    // row itself, which can already be a child) so every service for this
    // client ends up under one parent regardless of which existing row
    // "Add Service" was opened from.
    $parentId = $reference->parent_booking_services_id ?: $reference->id;
    $bookingType = (int) $category->categories_id === 53 ? 'salon' : 'spa';
    $now = now();

    $newServiceId = DB::table('booking_services')->insertGetId([
      'bookings_id' => $reference->bookings_id,
      'booking_type' => $bookingType,
      'booking_mode' => $reference->booking_mode,
      // Always Direct, regardless of the reference row's own value — a
      // service added here happens on the spot, after the client already
      // checked in, so it's never a fresh ahead-of-time Booking
      // (addNewAssignmentTherapistRow() already displays it this way
      // client-side; this is what makes it stick once actually saved).
      'direct_booking' => 1,
      'clients_id' => $reference->clients_id,
      'parent_booking_services_id' => $parentId,
      'categories_id' => $category->id,
      'services_id' => $service->id,
      'selection_mode' => $selectionMode,
      'therapists_id' => $therapistId,
      'service_time' => $validated['service_time'],
      'is_marked_for_booking' => 0,
      'without_service' => 0,
      'created_at' => $now,
      'updated_at' => $now,
    ]);

    $this->logBookingAction(
      $reference->bookings_id,
      'Added Service',
      $reference->booking_status_label ?: 'Checked In',
      ''
    );

    return response()->json([
      'message' => "{$service->ServiceName} added.",
      'booking_service_id' => $newServiceId,
    ]);
  }

  /**
   * Removes one still-pending booking_services row entirely — a client
   * decided not to take that service after all, before it ever went
   * through Assign. Not available once it's already been assigned a
   * therapist/floor/room (undo the assignment first, same order
   * undoAssignTherapistFromBookingService/undoStartBookingService/
   * undoFinishBookingService already enforce for stepping back), if
   * another service is chained under it as a child (remove those first),
   * or if it's the only service left on the booking (cancel the whole
   * booking instead of leaving it with zero services).
   */
  public function removeBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'A reason is required.'], 422);
    }

    $service = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.id', $serviceRowId)
      ->select('booking_services.*', 'bookings.booking_code', 'bookings.booking_status_label')
      ->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (!empty($service->floor)) {
      return response()->json(['message' => 'This service has already been assigned — undo the assignment first.'], 422);
    }

    // Only services added via "+ Add Service" after check-in are
    // removable this way — the services that were already on the booking
    // at check-in time stay put (undo the check-in itself from Frontdesk
    // if one of those was wrong). Distinguished by comparing this row's
    // own created_at against the booking's own "Checked In" log entry,
    // since parent/child chaining alone doesn't tell "added later" apart
    // from "part of the original multi-service booking".
    $checkedInAt = DB::table('actions')
      ->where('pagename', 'booking')
      ->where('pageid', $service->bookings_id)
      ->where('status', 'Checked In')
      ->min('created_at');

    if ($checkedInAt && $service->created_at <= $checkedInAt) {
      return response()->json(['message' => 'Only services added after check-in can be removed this way.'], 422);
    }

    $hasChildren = DB::table('booking_services')
      ->where('parent_booking_services_id', $serviceRowId)
      ->exists();

    if ($hasChildren) {
      return response()->json(['message' => 'Remove this client\'s other services first.'], 422);
    }

    $siblingCount = DB::table('booking_services')
      ->where('bookings_id', $service->bookings_id)
      ->count();

    if ($siblingCount <= 1) {
      return response()->json(['message' => 'This is the only service on the booking — cancel the booking instead of removing it.'], 422);
    }

    $serviceName = DB::table('services')->where('id', $service->services_id)->value('ServiceName') ?: 'Service';

    DB::table('booking_services')->where('id', $serviceRowId)->delete();

    $this->logBookingAction(
      $service->bookings_id,
      'Removed Service',
      $service->booking_status_label ?: 'Checked In',
      $reason
    );

    return response()->json([
      'message' => "{$serviceName} removed from the booking.",
    ]);
  }

  /**
   * Manage Assignment's per-row "Cancel Service" — cancels just this one
   * service, unlike the whole-booking Cancel (bookings.statuses_id = 26)
   * which takes every service on the booking down with it. Marks the row
   * cancelled_at/cancel_reason rather than deleting it (unlike
   * removeBookingService(), which only ever applies to a not-yet-assigned
   * row) so its history/ticket stays intact and it still shows up — with
   * its own Cancelled status badge — everywhere the booking's services are
   * listed.
   */
  public function cancelBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'A reason is required.'], 422);
    }

    $service = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.id', $serviceRowId)
      ->select('booking_services.*', 'bookings.booking_code', 'bookings.booking_status_label')
      ->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if ($service->cancelled_at) {
      return response()->json(['message' => 'This service is already cancelled.'], 422);
    }

    if ($service->service_finish_time) {
      return response()->json(['message' => 'This service has already finished and cannot be cancelled.'], 422);
    }

    if ($service->service_start_time) {
      return response()->json(['message' => 'This service has already started and cannot be cancelled — undo the start first.'], 422);
    }

    $serviceName = DB::table('services')->where('id', $service->services_id)->value('ServiceName') ?: 'Service';

    DB::table('booking_services')->where('id', $serviceRowId)->update([
      'cancelled_at' => now(),
      'cancel_reason' => $reason,
      // Wipe every assignment-stage field a cancelled service shouldn't
      // still be holding — otherwise its floor/room stay "occupied" as far
      // as availability checks are concerned even though the service
      // itself is cancelled. categories_id/services_id (what was actually
      // booked) are deliberately left alone — those aren't assignment
      // data, and clearing them would erase the record of what this
      // cancelled row even was. therapists_id/selection_mode are handled
      // separately below — 'request' means the client specifically asked
      // for that therapist, worth keeping (both which therapist and the
      // fact it was requested) for whoever re-assigns this service later;
      // only the ordinary 'assignment' case clears the therapist too.
      'therapists_id' => $service->selection_mode === 'request' ? $service->therapists_id : null,
      'floor' => null,
      'spa_rooms_id' => null,
      'planned_start_time' => null,
      'selection_mode' => $service->selection_mode === 'request' ? 'request' : 'assignment',
      'assignment_remark' => null,
      'ticket_no' => null,
      'updated_at' => now(),
    ]);

    $this->logBookingAction(
      $service->bookings_id,
      'Cancelled Service',
      $service->booking_status_label ?: 'Cancelled',
      $reason
    );

    return response()->json([
      'message' => "{$serviceName} cancelled.",
    ]);
  }

  /**
   * Undoes cancelBookingService() — clears cancelled_at/cancel_reason.
   * cancelBookingService() now also wipes the row's floor/room/placement
   * fields (see its own comment for why), so this lands back at Checked
   * In with the placement gone — a floor/room has to be assigned again
   * either way. The therapist itself only survives that wipe when
   * selection_mode was 'request' (the client had specifically asked for
   * them), so a request-mode row comes back still pointing at that same
   * therapist awaiting placement; an ordinary assignment-mode row comes
   * back fully unassigned. Shares Manage Assignment's Undo button with
   * the assigned/started/finished steps (see assignmentUndoLabels'
   * 'cancelled' entry client-side), not a separate action, since it's the
   * same "step back one stage" concept.
   */
  public function uncancelBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');

    $service = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.id', $serviceRowId)
      ->select('booking_services.*', 'bookings.booking_code', 'bookings.booking_status_label')
      ->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (!$service->cancelled_at) {
      return response()->json(['message' => 'This service is not cancelled.'], 422);
    }

    $serviceName = DB::table('services')->where('id', $service->services_id)->value('ServiceName') ?: 'Service';

    DB::table('booking_services')->where('id', $serviceRowId)->update([
      'cancelled_at' => null,
      'cancel_reason' => null,
      'updated_at' => now(),
    ]);

    // No reason to log — unlike undoing an assign/start/finish (something
    // that actually happened to the client), undoing a Cancel just
    // restores a service that was never actually touched.
    $this->logBookingAction(
      $service->bookings_id,
      'Uncancelled Service',
      $service->booking_status_label ?: 'Checked In',
      ''
    );

    return response()->json([
      'message' => "{$serviceName} restored.",
    ]);
  }

  /**
   * Assigns a therapist to a single booking_services row. Selection Mode is
   * now an explicit choice on the Assign modal's own row (Assignment vs
   * Request — the latter meaning the client asked for this specific
   * therapist) rather than always being forced to "assignment" here;
   * defaults to "assignment" when the caller doesn't send one.
   */
  public function assignTherapistToBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $therapistId = $request->input('therapist_id');
    $remark = trim((string) $request->input('remark', ''));
    $floor = trim((string) $request->input('floor', ''));
    $roomId = $request->input('spa_rooms_id');
    $startTime = trim((string) $request->input('start_time', ''));
    $selectionMode = $request->input('selection_mode', 'assignment');
    $selectionMode = in_array($selectionMode, ['assignment', 'request'], true) ? $selectionMode : 'assignment';
    $validFloors = DB::table('floors')->where('status', 'Active')->pluck('name')->all();

    if (!in_array($floor, $validFloors, true)) {
      return response()->json(['message' => 'Floor is required.'], 422);
    }

    if (!preg_match('/^\d{2}:\d{2}$/', $startTime)) {
      return response()->json(['message' => 'Start time is required.'], 422);
    }

    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if ($service->cancelled_at) {
      return response()->json(['message' => 'This service has been cancelled.'], 422);
    }

    // Only enforced when this service's category actually has active rooms
    // configured — Salon categories (Barbershop, Nail, etc.) have none yet,
    // and requiring a pick there would make those bookings unassignable.
    $roomsForCategory = Schema::hasTable('spa_rooms')
      ? DB::table('spa_rooms')->where('status', 'Active')->where('categories_id', $service->categories_id)->pluck('id')
      : collect();

    if ($roomsForCategory->isNotEmpty() && !$roomsForCategory->contains((int) $roomId)) {
      return response()->json(['message' => 'Room is required.'], 422);
    }

    $room = $roomId && $roomsForCategory->contains((int) $roomId)
      ? DB::table('spa_rooms')->where('id', $roomId)->first()
      : null;

    $therapist = DB::table('employees')->where('id', $therapistId)->where('Status', 'Active')->first();

    if (!$therapist) {
      return response()->json(['message' => 'Therapist not found or inactive.'], 422);
    }

    // "Proper assignment" check — the Therapist dropdown is already
    // skill/category-scoped (see punchedInTherapists()), but that's only
    // ever a client-side filter; without this, a stale dropdown or a
    // directly-crafted request could assign a therapist with no matching
    // skill for this service's category at all. Skipped for a client
    // Request, same exception every other assignment rule here makes —
    // they asked for this therapist specifically.
    if ($selectionMode !== 'request') {
      $categoryGroup = strtolower((string) $service->booking_type) === 'salon' ? 53 : 54;
      $groupMatch = function ($query) use ($categoryGroup) {
        $query->where('categories.categories_id', $categoryGroup)->orWhere('employee_skill_sets.type', $categoryGroup);
      };

      $hasExactCategorySkill = DB::table('employee_skill_sets')
        ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
        ->where('employee_skill_sets.employees_id', $therapist->id)
        ->where($groupMatch)
        ->where('employee_skill_sets.categories_id', $service->categories_id)
        ->exists();

      if (!$hasExactCategorySkill) {
        // Same fallback punchedInTherapists() itself uses when building the
        // dropdown — if literally nobody is tagged for this exact category,
        // a general Spa/Salon-group skill is accepted instead of rejecting
        // every therapist the dropdown just legitimately offered via that
        // same widened fallback.
        $anyoneHasExactCategorySkill = DB::table('employee_skill_sets')
          ->where('categories_id', $service->categories_id)
          ->exists();

        $hasGroupSkill = !$anyoneHasExactCategorySkill && DB::table('employee_skill_sets')
          ->leftJoin('categories', 'employee_skill_sets.categories_id', '=', 'categories.id')
          ->where('employee_skill_sets.employees_id', $therapist->id)
          ->where($groupMatch)
          ->exists();

        if (!$hasGroupSkill) {
          return response()->json(['message' => "{$therapist->name} isn't skilled for this service's category."], 422);
        }
      }
    }

    // Same therapist can't be double-booked within a minimum gap of another
    // service on the same day — planned_start_time (not service_start_time,
    // which only exists once Start Service actually runs) is what's
    // compared here, since this check has to work at Assign time, before
    // any service has actually started. Gap comes from Booking Time
    // Setting's own service_gap_minutes (30 by default, whatever an admin
    // configured otherwise) — a separate setting from segment_minutes,
    // which only slices the booking table's time grid — and is skipped
    // entirely for a client Request — they specifically asked for this
    // therapist, so the usual spacing rule doesn't apply.
    $bookingDate = DB::table('bookings')->where('id', $service->bookings_id)->value('booking_date');
    $now = Carbon::now(config('app.display_timezone', 'Africa/Addis_Ababa'));
    $bookingTimeSetting = $this->getBookingTimeSetting();

    // Only meaningful for a booking dated today — a future-dated booking
    // has no "past" yet. Mirrors the booking form's own past-time masking
    // (applyPastTimeMaskToSelect() client-side), enforced here too since a
    // disabled <option> is only ever a UX nicety, not a guarantee — but
    // only when the shop actually wants that enforced (Prevent Past Times
    // in Booking Time Setting); some spas deliberately backdate a
    // service's start time to match when the therapist actually began.
    if ($bookingTimeSetting->prevent_past_times_enabled && Carbon::parse($bookingDate)->isSameDay($now) && $startTime < $now->format('H:i')) {
      return response()->json(['message' => 'Start time cannot be in the past.'], 422);
    }

    $isRequest = $selectionMode === 'request';

    $otherAssignedToday = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.therapists_id', $therapist->id)
      ->where('booking_services.id', '!=', $serviceRowId)
      ->where('bookings.statuses_id', '!=', 26)
      ->whereNull('booking_services.cancelled_at')
      ->whereDate('bookings.booking_date', $bookingDate)
      ->pluck('booking_services.planned_start_time');

    $gapMinutes = (int) $bookingTimeSetting->service_gap_minutes;
    $requestedMinutes = ((int) substr($startTime, 0, 2)) * 60 + (int) substr($startTime, 3, 2);

    if (!$isRequest) {
      foreach ($otherAssignedToday as $otherStartTime) {
        if (!$otherStartTime) {
          continue;
        }

        $otherMinutes = ((int) substr($otherStartTime, 0, 2)) * 60 + (int) substr($otherStartTime, 3, 2);

        if (abs($otherMinutes - $requestedMinutes) < $gapMinutes) {
          return response()->json([
            'message' => "{$therapist->name} already has another service starting within {$gapMinutes} minutes of {$startTime}.",
          ], 422);
        }
      }
    }

    // Same client can't have two services starting within the gap either —
    // this is about the client physically being in one place at a time, not
    // therapist scheduling preference, so unlike the therapist gap check
    // above it's NOT skipped for a client Request (asking for a specific
    // therapist doesn't make the client any less busy at the same moment).
    if (!empty($service->clients_id)) {
      $otherClientServicesToday = DB::table('booking_services')
        ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
        ->where('booking_services.clients_id', $service->clients_id)
        ->where('booking_services.id', '!=', $serviceRowId)
        ->where('bookings.statuses_id', '!=', 26)
        ->whereDate('bookings.booking_date', $bookingDate)
        ->select('booking_services.planned_start_time', 'bookings.booking_code')
        ->get();

      foreach ($otherClientServicesToday as $otherRow) {
        if (!$otherRow->planned_start_time) {
          continue;
        }

        $otherMinutes = ((int) substr($otherRow->planned_start_time, 0, 2)) * 60 + (int) substr($otherRow->planned_start_time, 3, 2);

        if (abs($otherMinutes - $requestedMinutes) < $gapMinutes) {
          return response()->json([
            'message' => "{$this->clientLabelForConflict($service->clients_id)} already has another service (Booking {$otherRow->booking_code}) starting within {$gapMinutes} minutes of {$startTime}.",
          ], 422);
        }
      }
    }

    // Soft nudge, not a block (unlike the gap check above) — only when the
    // therapist is genuinely still busy with that other service (not yet
    // Finished); one she already wrapped up no longer counts against her,
    // same "unfinished only" definition assignmentAvailableTherapists()'s
    // own services_today count uses. A client Request is exempt here too,
    // same reasoning as the gap check: they asked for this therapist
    // specifically, so reusing them isn't something to steer staff away
    // from.
    $isStillBusyElsewhere = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->where('booking_services.therapists_id', $therapist->id)
      ->where('booking_services.id', '!=', $serviceRowId)
      ->where('bookings.statuses_id', '!=', 26)
      ->whereNull('booking_services.service_finish_time')
      ->whereNull('booking_services.cancelled_at')
      ->whereDate('bookings.booking_date', $bookingDate)
      ->exists();

    $repeatAssignmentWarning = (!$isRequest && $isStillBusyElsewhere)
      ? "{$therapist->name} is already assigned to another service today — consider giving another therapist a chance."
      : null;

    $assignedAt = now();

    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'therapists_id' => $therapist->id,
        'selection_mode' => $selectionMode,
        'assignment_remark' => $remark,
        'floor' => $floor,
        'spa_rooms_id' => $room->id ?? null,
        'planned_start_time' => $startTime,
        'updated_at' => $assignedAt,
      ]);

    // Assigning a therapist/floor/room only stages the service — it moves
    // to In Service (and the service clock starts) once Start Service is
    // triggered separately, so Front Desk can prep an assignment ahead of
    // the therapist actually beginning. The ticket number itself isn't
    // generated until finishBookingService() — nothing to print until the
    // service has actually happened.
    $this->applyBookingStatusChange(
      [$service->bookings_id],
      28,
      'Assigned',
      'Therapist Assigned',
      $remark
    );

    $this->autoCreateMaterialIssueRequest($serviceRowId, $service->bookings_id, $service->services_id);

    return response()->json([
      'message' => "Assigned {$therapist->name}.",
      'therapist_id' => $therapist->id,
      'therapist_name' => $therapist->name,
      'assignment_remark' => $remark,
      'floor' => $floor,
      'room_name' => $room->name ?? null,
      'planned_start_time' => $startTime,
      'selection_mode' => $selectionMode,
      'status_id' => 28,
      'status_name' => 'Assigned',
      'warning' => $repeatAssignmentWarning,
    ]);
  }

  /**
   * Marks a therapist-assigned service as actually started — kept separate
   * from assignTherapistToBookingService() so a floor/room/therapist can be
   * staged (status Assigned) without starting the service clock until the
   * therapist actually begins.
   */
  public function startBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    // floor (not just therapists_id) is the real "has been through Assign"
    // marker — a Request-mode service already has therapists_id set from
    // booking time (the client's preference) even though it was never
    // actually run through Assign, so checking therapists_id alone would
    // let Start Service skip straight past Floor/Room entirely.
    if (empty($service->therapists_id) || empty($service->floor)) {
      // The booking number itself is prepended on the frontend (see
      // runAssignmentTherapistBatchAction() in booking.blade.php) for every
      // failure toast from this modal, not just this one message — no need
      // to duplicate it here too.
      return response()->json(['message' => 'Assign a therapist, floor, and room before starting the service.'], 422);
    }

    if ($service->service_start_time) {
      return response()->json(['message' => 'This service has already been started.'], 422);
    }

    // The Assign-time gap check only ever compares planned_start_time
    // (a scheduled slot) — it can't stop the same therapist from actually
    // being walked into two services back to back right now. This is that
    // same "one at a time" rule enforced at the moment it actually
    // matters: a therapist already mid-service elsewhere can't start
    // another until that one's finished.
    $alreadyInService = DB::table('booking_services')
      ->where('therapists_id', $service->therapists_id)
      ->where('id', '!=', $serviceRowId)
      ->whereNotNull('service_start_time')
      ->whereNull('service_finish_time')
      ->first();

    if ($alreadyInService) {
      return response()->json(['message' => 'This therapist is already in another service — finish it before starting this one.'], 422);
    }

    $startTime = now();

    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'service_start_time' => $startTime,
        'updated_at' => $startTime,
      ]);

    $this->applyBookingStatusChange(
      [$service->bookings_id],
      19,
      'In Service',
      'Service Started',
      ''
    );

    return response()->json([
      'message' => 'Service started.',
      'service_start_time' => $startTime->toDateTimeString(),
      'status_id' => 19,
      'status_name' => 'In Service',
    ]);
  }

  /**
   * Marks one booking_services row's service as finished (records the
   * finish time) and moves the whole booking to Service Completed.
   */
  public function finishBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');

    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (empty($service->therapists_id)) {
      return response()->json(['message' => 'This service has not been assigned to a therapist yet.'], 422);
    }

    if (empty($service->service_start_time)) {
      return response()->json(['message' => 'Start the service before marking it finished.'], 422);
    }

    if ($service->service_finish_time) {
      return response()->json(['message' => 'This service has already been marked as completed.'], 422);
    }

    $finishTime = now();
    // Generated here rather than at Assign — nothing to print until the
    // service has actually happened. Reuses an existing ticket_no if one
    // is somehow already on the row (e.g. finish undone and redone)
    // rather than burning a fresh sequential number for the same service.
    $ticketNo = $service->ticket_no ?: $this->generateAssignmentTicketNo($service->booking_type);

    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'service_finish_time' => $finishTime,
        'ticket_no' => $ticketNo,
        'updated_at' => $finishTime,
      ]);

    $this->applyBookingStatusChange(
      [$service->bookings_id],
      20,
      'Service Completed',
      'Service Finished',
      ''
    );

    return response()->json([
      'message' => "Service marked as completed. Ticket {$ticketNo}.",
      'service_finish_time' => $finishTime->toDateTimeString(),
      'ticket_no' => $ticketNo,
      'status_id' => 20,
      'status_name' => 'Service Completed',
    ]);
  }

  /**
   * Reverts a therapist assignment on one booking_services row (clears the
   * therapist, ticket, and start time). If no other service on the same
   * booking is still assigned to a therapist, the booking drops back to
   * Checked In; otherwise it stays In Service. One step back only — not
   * available once the service has already been started (undo the start
   * first, via undoStartBookingService) or finished (undo the finish
   * first, via undoFinishBookingService).
   */
  public function undoAssignTherapistFromBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (empty($service->therapists_id)) {
      return response()->json(['message' => 'This service has not been assigned to a therapist.'], 422);
    }

    if ($service->service_finish_time) {
      return response()->json(['message' => 'This service has already been completed and can no longer be undone.'], 422);
    }

    if ($service->service_start_time) {
      return response()->json(['message' => 'This service has already been started — undo the start first.'], 422);
    }

    // therapists_id only survives this for a Request-mode row — the client
    // specifically asked for that therapist, and re-showing them
    // preselected means staff don't have to look them up again just to
    // redo an assignment mistake (same reasoning cancelBookingService()
    // already uses). An ordinary Assignment-mode row goes back to fully
    // unassigned instead — "Back to Checked In" means genuinely checked
    // in, not still silently holding a therapist nobody can see was ever
    // picked; the reopened pending row starts from a real, fresh pick.
    // floor/room/start time always clear too — a service can't go back to
    // being editable in the Therapist & Placement table (which decides
    // pending vs. already-assigned purely from floor being set) otherwise,
    // and the reopened pending row starts genuinely blank rather than
    // pre-filled with the values just undone.
    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'therapists_id' => $service->selection_mode === 'request' ? $service->therapists_id : null,
        'ticket_no' => null,
        'service_start_time' => null,
        'floor' => null,
        'spa_rooms_id' => null,
        'planned_start_time' => null,
        'updated_at' => now(),
      ]);

    $otherAssignedServices = DB::table('booking_services')
      ->where('bookings_id', $service->bookings_id)
      ->where('id', '!=', $serviceRowId)
      ->whereNotNull('therapists_id')
      ->get(['service_start_time']);

    $statusId = 17;
    $statusName = 'Checked In';

    if ($otherAssignedServices->isNotEmpty()) {
      $anyStarted = $otherAssignedServices->contains(fn ($row) => !empty($row->service_start_time));
      $statusId = $anyStarted ? 19 : 28;
      $statusName = $anyStarted ? 'In Service' : 'Assigned';
    }

    $this->applyBookingStatusChange(
      [$service->bookings_id],
      $statusId,
      $statusName,
      'Undo Assign Therapist',
      $reason
    );

    $this->autoRejectMaterialIssueRequest($serviceRowId, $service->bookings_id, $reason);

    return response()->json([
      'message' => 'Therapist assignment undone.',
      'status_id' => $statusId,
      'status_name' => $statusName,
    ]);
  }

  /**
   * Read-only status for the "Issue" action in the Actions dropdown —
   * shows what autoCreateMaterialIssueRequest() did (or didn't) create for
   * this booking service. Never lets an admin/front-desk user approve or
   * reject from here; that stays exclusively a kiosk (PIN/signature) action.
   */
  public function assignmentMaterialIssueStatus(Request $request)
  {
    $serviceRowId = $request->query('booking_service_id');

    $issueRequest = MaterialIssueRequest::where('booking_service_id', $serviceRowId)
      ->orderByDesc('id')
      ->first();

    if (!$issueRequest) {
      return response()->json(['exists' => false]);
    }

    $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)->get();
    $itemRows = $items->map(function (MaterialIssueItem $item) {
      $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
      $formatQty = fn ($value) => rtrim(rtrim(sprintf('%.3f', (float) $value), '0'), '.');

      return [
        'code' => $regitem->Code ?? '',
        'name' => $regitem->Name ?? ('Item #' . $item->regitems_id),
        // SKUNumber is what services.blade.php already treats as an
        // item's barcode-equivalent value elsewhere (see
        // service_ingridents_terapist's own regitem option text) — there's
        // no separate plain-text barcode column, only BarcodeImage (a raw
        // image blob, not displayable in a table cell).
        'barcode' => $regitem->SKUNumber ?? '',
        'qty_requested' => $formatQty($item->qty_requested),
        // Kept genuinely null (not silently defaulted to qty_requested)
        // until the store officer actually confirms issuing this specific
        // line — a "Received Qty" column showing the requested amount
        // before anything was actually handed over would be misleading,
        // especially now Status is per-item too (see is_received below).
        'qty_issued' => $item->qty_issued !== null ? $formatQty($item->qty_issued) : null,
        'unit' => $item->unit_label ?: '',
        // Per-item, unlike the request-level status above — qty_issued
        // only gets set once the store officer actually confirms issuing
        // that specific line, so this is the real "did this exact item
        // get handed over" signal rather than every item just inheriting
        // the same shared request status.
        'is_received' => $item->qty_issued !== null,
      ];
    })->values();

    $approvedByName = $this->treatmentPackageEmployeeDisplayName($issueRequest->approved_by_employees_id);
    $receivedByName = $this->treatmentPackageEmployeeDisplayName($issueRequest->received_by_employees_id);

    $requestedByName = null;
    if ($issueRequest->created_by_user_id) {
      $requestedByName = optional(DB::table('users')->where('id', $issueRequest->created_by_user_id)->first())->FullName;
    }

    $statusSlugs = [
      MaterialIssueRequest::STATUS_PENDING => 'pending',
      MaterialIssueRequest::STATUS_ISSUED => 'issued',
      MaterialIssueRequest::STATUS_REJECTED => 'rejected',
      MaterialIssueRequest::STATUS_VOID => 'void',
      MaterialIssueRequest::STATUS_STORE_CONFIRMED => 'store_confirmed',
    ];

    return response()->json([
      'exists' => true,
      'status' => $statusSlugs[$issueRequest->statuses_id] ?? 'pending',
      'items' => $itemRows,
      'requested_at' => optional($issueRequest->created_at)->format('M d, Y g:i A'),
      'requested_by' => $requestedByName ?: 'N/A',
      'approved_by' => $approvedByName,
      'approved_via' => $issueRequest->signature_data ? 'signature' : ($approvedByName ? 'pin' : null),
      'approved_at' => optional($issueRequest->approved_at)->format('M d, Y g:i A'),
      'received_by' => $receivedByName,
      'received_via' => $issueRequest->received_signature_data ? 'signature' : ($receivedByName ? 'pin' : null),
      'received_at' => optional($issueRequest->received_at)->format('M d, Y g:i A'),
      'rejected_reason' => $issueRequest->reason,
      'rejected_at' => optional($issueRequest->rejected_at)->format('M d, Y g:i A'),
    ]);
  }

  /**
   * Reverts a finished service back to In Service (clears the finish time
   * — the therapist, ticket, and start time are left intact).
   */
  public function undoFinishBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (empty($service->service_finish_time)) {
      return response()->json(['message' => 'This service has not been marked as completed.'], 422);
    }

    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'service_finish_time' => null,
        'updated_at' => now(),
      ]);

    $this->applyBookingStatusChange(
      [$service->bookings_id],
      19,
      'In Service',
      'Undo Finish Service',
      $reason
    );

    return response()->json([
      'message' => 'Service completion undone.',
      'status_id' => 19,
      'status_name' => 'In Service',
    ]);
  }

  /**
   * Reverts a started service back to Assigned (clears service_start_time
   * only — the therapist, ticket, floor, and room are left intact). Not
   * available once the service has already been marked finished — undo
   * the finish first, same rule undoAssignTherapistFromBookingService()
   * applies for undoing the assignment itself.
   */
  public function undoStartBookingService(Request $request)
  {
    $serviceRowId = $request->input('booking_service_id');
    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $service = DB::table('booking_services')->where('id', $serviceRowId)->first();

    if (!$service) {
      return response()->json(['message' => 'Booking service not found.'], 404);
    }

    if (empty($service->service_start_time)) {
      return response()->json(['message' => 'This service has not been started.'], 422);
    }

    if ($service->service_finish_time) {
      return response()->json(['message' => 'This service has already been completed — undo the finish first.'], 422);
    }

    DB::table('booking_services')
      ->where('id', $serviceRowId)
      ->update([
        'service_start_time' => null,
        'updated_at' => now(),
      ]);

    // Same idea as undoAssignTherapistFromBookingService()'s $anyStarted
    // check — the booking's shared status only drops from In Service to
    // Assigned once every one of its services has stopped being started,
    // not just this one.
    $anyOtherStarted = DB::table('booking_services')
      ->where('bookings_id', $service->bookings_id)
      ->where('id', '!=', $serviceRowId)
      ->whereNotNull('service_start_time')
      ->exists();

    $statusId = $anyOtherStarted ? 19 : 28;
    $statusName = $anyOtherStarted ? 'In Service' : 'Assigned';

    $this->applyBookingStatusChange(
      [$service->bookings_id],
      $statusId,
      $statusName,
      'Undo Start Service',
      $reason
    );

    return response()->json([
      'message' => 'Service start undone.',
      'status_id' => $statusId,
      'status_name' => $statusName,
    ]);
  }

  private function bookingActions($bookingId)
  {
    return DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->where('actions.pagename', 'booking')
      ->where('actions.pageid', $bookingId)
      ->orderBy('actions.id', 'desc')
      ->get([
        'actions.action',
        'actions.status',
        'actions.reason',
        'actions.time',
        'actions.user_id',
        'users.username as user',
      ])
      ->map(function ($action) {
        return [
          'action' => $action->action,
          'status' => $action->status,
          'reason' => $action->reason,
          'time' => $action->time,
          'user' => $action->user ?: ($action->user_id ? 'User #' . $action->user_id : 'System'),
        ];
      });
  }

  private function booking_events($bookingId = null)
  {
    $bookingDateEthiopianSelect = Schema::hasColumn('bookings', 'booking_date_ethiopian')
      ? 'bookings.booking_date_ethiopian'
      : DB::raw('NULL as booking_date_ethiopian');
    $bookingStatusLabelSelect = Schema::hasColumn('bookings', 'booking_status_label')
      ? DB::raw('COALESCE(bookings.booking_status_label, statuses.StatusName) as status_name')
      : DB::raw('statuses.StatusName as status_name');
    $directBookingSelect = Schema::hasColumn('booking_services', 'direct_booking')
      ? 'booking_services.direct_booking'
      : DB::raw('0 as direct_booking');

    $query = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->select(
        'booking_services.id',
        'booking_services.bookings_id',
        'booking_services.booking_type',
        'booking_services.booking_mode',
        $directBookingSelect,
        'booking_services.categories_id',
        'booking_services.services_id',
        'booking_services.clients_id',
        'booking_services.selection_mode',
        'booking_services.therapists_id',
        'booking_services.service_time',
        'booking_services.without_service',
        'bookings.booking_date',
        $bookingDateEthiopianSelect,
        'bookings.booking_code',
        'bookings.created_at as booking_created_at',
        'bookings.statuses_id',
        $bookingStatusLabelSelect,
        'memberships.Name as client_name',
        'services.ServiceName as service_name',
        'services.duration',
        'employees.name as therapist_name',
        'employees.EmployeeID as employee_code'
      )
      ->where('booking_services.without_service', false)
      ->whereNotNull('booking_services.service_time');

    if ($bookingId) {
      if (is_array($bookingId)) {
        $query->whereIn('booking_services.bookings_id', $bookingId);
      } else {
        $query->where('booking_services.bookings_id', $bookingId);
      }
    }

    return $query
      ->orderBy('bookings.booking_date')
      ->orderByRaw('COALESCE(booking_services.parent_booking_services_id, booking_services.id)')
      ->orderByRaw('CASE WHEN booking_services.parent_booking_services_id IS NULL THEN 0 ELSE 1 END')
      ->orderBy('booking_services.id')
      ->get()
      ->map(function ($row) {
        $bookingDate = $this->normalizedBookingGregorianDate($row);
        $ethiopianDate = $row->booking_date_ethiopian ?? $this->gregorianToEthiopianDateString($bookingDate);

        if (!$bookingDate) {
          return null;
        }

        $start = Carbon::parse($bookingDate . ' ' . $row->service_time);
        $end = (clone $start)->addMinutes((int) ($row->duration ?: 60));
        $mode = $row->selection_mode === 'request' ? 'R' : 'P';
        $clientName = $row->client_name ?: 'Client';
        $serviceName = $row->service_name ?: 'Service';
        $therapistName = $row->therapist_name ? ' - ' . $row->therapist_name : '';

        return [
          'id' => (string) $row->id,
          'title' => $clientName . ' - ' . $serviceName . $therapistName . ' (' . $mode . ')',
          'start' => $start->format('Y-m-d\TH:i:s'),
          'end' => $end->format('Y-m-d\TH:i:s'),
          'allDay' => false,
          'extendedProps' => [
            'booking_id' => $row->bookings_id,
            'booking_code' => $row->booking_code,
            'status_id' => $row->statuses_id,
            'status_name' => $row->status_name,
            'booking_type' => $row->booking_type,
            'booking_mode' => $row->booking_mode,
            'direct_booking' => (bool) $row->direct_booking,
            'category_id' => $row->categories_id,
            'service_id' => $row->services_id,
            'therapist_id' => $row->therapists_id,
            'therapist_name' => $row->therapist_name,
            'employee_code' => $row->employee_code,
            'selection_mode' => $row->selection_mode,
          ],
          'backgroundColor' => $row->selection_mode === 'request' ? '#7367f0' : '#ff9f43',
          'borderColor' => $row->selection_mode === 'request' ? '#7367f0' : '#ff9f43',
        ];
      })
      ->filter()
      ->values();
  }

  private function booking_add($bookingId = null)
  {
    $bookingTimeSetting = $this->getBookingTimeSetting();
    $bookingDateEthiopianSelect = Schema::hasColumn('bookings', 'booking_date_ethiopian')
      ? 'bookings.booking_date_ethiopian'
      : DB::raw('NULL as booking_date_ethiopian');
    $bookingStatusLabelSelect = Schema::hasColumn('bookings', 'booking_status_label')
      ? DB::raw('COALESCE(bookings.booking_status_label, statuses.StatusName) as status_name')
      : DB::raw('statuses.StatusName as status_name');
    $directBookingSelect = Schema::hasColumn('booking_services', 'direct_booking')
      ? 'booking_services.direct_booking'
      : DB::raw('0 as direct_booking');
    $isFullTimeSelect = Schema::hasColumn('booking_services', 'is_full_time')
      ? 'booking_services.is_full_time'
      : DB::raw('0 as is_full_time');
    $plannedClientCountSpaSelect = Schema::hasColumn('bookings', 'planned_client_count_spa')
      ? 'bookings.planned_client_count_spa'
      : DB::raw('NULL as planned_client_count_spa');
    $plannedClientCountSalonSelect = Schema::hasColumn('bookings', 'planned_client_count_salon')
      ? 'bookings.planned_client_count_salon'
      : DB::raw('NULL as planned_client_count_salon');

    // Same "most recent Checked In" lookup assignmentCustomersQuery() uses
    // for the Client Assignment table's Check-in Time column — reused here
    // so the Assignment Information modal can show the identical value
    // per item.
    $checkInLog = DB::table('actions')
      ->where('pagename', 'booking')
      ->where('status', 'Checked In')
      ->groupBy('pageid')
      ->select('pageid', DB::raw('MAX(created_at) as checked_in_at'));

    $query = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->leftJoin('spa_rooms', 'booking_services.spa_rooms_id', '=', 'spa_rooms.id')
      ->leftJoinSub($checkInLog, 'checkin_log', 'checkin_log.pageid', '=', 'bookings.id')
      ->select(
        'booking_services.id',
        'booking_services.bookings_id',
        'booking_services.clients_id',
        'booking_services.parent_booking_services_id',
        'booking_services.created_at',
        'booking_services.booking_type',
        'booking_services.booking_mode',
        $directBookingSelect,
        $isFullTimeSelect,
        'booking_services.categories_id',
        'booking_services.services_id',
        'booking_services.selection_mode',
        'booking_services.therapists_id',
        // Raw "HH:MM:SS" (NOT SQL-formatted to 12h) — $timeKey below parses
        // this assuming plain 24h and uses it to snap the card onto the
        // Frontdesk grid's own timeline slots (08:00-20:00 etc.); a 12h
        // string like "04:21 PM" here made every afternoon booking's
        // $timeKey come out as e.g. "04:21" with no AM/PM info, which is
        // earlier than every grid slot and silently fell back to the very
        // first one (08:00) regardless of the booking's real time.
        // formatBookingTime() below still produces the correct "4:21 PM"
        // display either way — it explicitly parses raw "H:i:s" input via
        // Carbon::createFromFormat, not just Carbon::parse()'s general
        // fallback (which is the only reason the 12h SQL string didn't
        // visibly break display_time too).
        'booking_services.service_time',
        'booking_services.planned_start_time',
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'booking_services.floor',
        'booking_services.spa_rooms_id',
        'booking_services.ticket_no',
        'booking_services.cancelled_at',
        'booking_services.cancel_reason',
        DB::raw("COALESCE(spa_rooms.name, '') as room_name"),
        'checkin_log.checked_in_at',
        'booking_services.is_marked_for_booking',
        'booking_services.without_service',
        'bookings.booking_date',
        $bookingDateEthiopianSelect,
        'bookings.booking_code',
        'bookings.created_at as booking_created_at',
        'bookings.statuses_id',
        $bookingStatusLabelSelect,
        'bookings.remark',
        $plannedClientCountSpaSelect,
        $plannedClientCountSalonSelect,
        'memberships.MemberId as client_member_id',
        'memberships.Name as client_name',
        DB::raw('COALESCE(memberships.Mobile, memberships.Phone) as client_phone'),
        DB::raw(
          '(SELECT COUNT(*) FROM booking_services bs_count WHERE bs_count.bookings_id = bookings.id AND bs_count.booking_type = booking_services.booking_type AND bs_count.parent_booking_services_id IS NULL) as booking_client_count'
        ),
        'categories.name as category_name',
        'categories.categories_id as category_group_id',
        'services.ServiceName as service_name',
        'services.duration',
        'employees.name as therapist_name',
        'employees.EmployeeID as employee_code'
      );

    if ($bookingId) {
      $query->where('booking_services.bookings_id', $bookingId);
    }

    return $query
      ->orderBy('bookings.booking_date')
      ->orderByRaw('COALESCE(booking_services.parent_booking_services_id, booking_services.id)')
      ->orderByRaw('CASE WHEN booking_services.parent_booking_services_id IS NULL THEN 0 ELSE 1 END')
      ->orderBy('booking_services.id')
      ->get()
      ->map(function ($row) use ($bookingTimeSetting) {
        $bookingDate = $this->normalizedBookingGregorianDate($row);
        $ethiopianDate = $row->booking_date_ethiopian ?? $this->gregorianToEthiopianDateString($bookingDate);
        // Extract time without timezone conversion for accurate display
        $timeKey = $row->service_time ? (preg_match('/^\d{1,2}:\d{2}/', $row->service_time, $match) ? substr($match[0], 0, 5) : Carbon::parse($row->service_time)->format('H:i')) : null;
        $isFullTime = (bool) $row->is_full_time;

        $bookingClientCount = (int) ($row->booking_client_count ?: 1);
        $plannedClientCount = $row->booking_type === 'salon'
          ? $row->planned_client_count_salon
          : $row->planned_client_count_spa;
        $displayClientCount = ((int) $row->statuses_id === 16 && $plannedClientCount !== null)
          ? (int) $plannedClientCount
          : $bookingClientCount;

        // Per-service status for the Frontdesk card badge — status_name
        // above is bookings.statuses_id, shared by every service on the
        // booking and only ever set to whichever stage the LAST changed
        // service reached, so a booking with two services would otherwise
        // show both cards as e.g. "In Service" the moment either one
        // starts. Mirrors assignmentServiceStatusLabel() in the JS
        // Therapist & Placement table, gated to only the "checked in and
        // still progressing" statuses (17 Checked In, 19 In Service, 20
        // Service Completed, 28 Assigned) — Booked/Confirmed (still
        // shared pre-check-in) and terminal ones like Cancelled are left
        // showing their real status_name untouched. Booking Information's
        // own Confirmed-vs-Checked-In text-label check (both share
        // statuses_id 17) still works here too: floor/start/finish can
        // only ever be set after a real check-in, so this can't fire while
        // the true label is still "Confirmed".
        $serviceStatusName = $row->status_name;
        if ($row->cancelled_at) {
          // Checked first, ahead of the booking-level statuses_id gate
          // below — a service can be individually cancelled (see
          // cancelBookingService()) regardless of what stage the rest of
          // the booking is at.
          $serviceStatusName = 'Cancelled';
        } elseif (in_array((int) $row->statuses_id, [17, 19, 20, 28], true)) {
          if ($row->service_finish_time) {
            $serviceStatusName = 'Service Completed';
          } elseif ($row->service_start_time) {
            $serviceStatusName = 'In Service';
          } elseif ($row->floor) {
            $serviceStatusName = 'Assigned';
          } else {
            $serviceStatusName = 'Checked In';
          }
        }

        // Mirrors removeBookingService()'s own "added after check-in"
        // guard exactly, so the Remove Service button only ever shows
        // where clicking it would actually work — a service already on
        // the booking at check-in time isn't removable this way regardless
        // of this flag; floor/children/sibling-count are still enforced
        // server-side too.
        $isAddedAfterCheckIn = $row->checked_in_at && $row->created_at > $row->checked_in_at;

        return [
          'id' => $row->id,
          'is_removable' => (bool) $isAddedAfterCheckIn,
          'booking_id' => $row->bookings_id,
          'booking_code' => $row->booking_code,
          'ticket_no' => $row->ticket_no,
          'status_id' => $row->statuses_id,
          'status_name' => $row->status_name,
          'service_status_name' => $serviceStatusName,
          'cancelled_at' => $row->cancelled_at,
          'cancel_reason' => $row->cancel_reason,
          'booking_type' => $row->booking_type,
          'booking_mode' => $row->booking_mode,
          'direct_booking' => (bool) $row->direct_booking,
          'is_full_time' => $isFullTime,
          'booking_date' => $bookingDate,
          'booking_date_ethiopian' => $ethiopianDate,
          'time_key' => $timeKey,
          'display_time' => $timeKey ? Helpers::formatBookingTime($row->service_time, $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label) : '',
          'created_time' => $this->formatBookingCreatedTime($row->booking_created_at),
          'categories_id' => $row->categories_id,
          'category_name' => $row->category_name,
          'category_group_id' => $row->category_group_id,
          'services_id' => $row->services_id,
          'service_name' => $row->service_name,
          'duration' => $row->duration,
          'clients_id' => $row->clients_id ?? null,
          'parent_booking_services_id' => $row->parent_booking_services_id,
          'client_member_id' => $row->client_member_id,
          'client_name' => $row->client_name,
          'client_phone' => $row->client_phone,
          'booking_client_count' => $bookingClientCount,
          'display_client_count' => $displayClientCount,
          'planned_client_count' => $plannedClientCount !== null ? (int) $plannedClientCount : null,
          'therapists_id' => $row->therapists_id,
          'therapist_name' => $row->therapist_name,
          'employee_code' => $row->employee_code,
          'selection_mode' => $row->selection_mode,
          'is_marked_for_booking' => (bool) $row->is_marked_for_booking,
          'without_service' => (bool) $row->without_service,
          'is_child' => !empty($row->parent_booking_services_id),
          'remark' => $row->remark,
          'planned_start_time' => $row->planned_start_time,
          'service_start_time' => $row->service_start_time,
          'service_finish_time' => $row->service_finish_time,
          'floor' => $row->floor,
          'spa_rooms_id' => $row->spa_rooms_id,
          'room_name' => $row->room_name,
          'checked_in_at' => $row->checked_in_at,
        ];
      })
      ->values();
  }

  public function store(Request $request)
  {
    $this->autoCancelStaleBookings();
      // dd($request->all());
    $validator = Validator::make(
      $request->all(),
      [
        'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
        'booking_date' => ['required', 'date', 'after_or_equal:today'],
        'remark' => ['nullable', 'string'],
        'planned_client_count_spa' => ['nullable', 'integer', 'min:0', 'max:50'],
        'planned_client_count_salon' => ['nullable', 'integer', 'min:0', 'max:50'],
        'items' => ['required', 'array', 'min:1'],
        'items.*.booking_type' => ['required', 'in:spa,salon'],
        'items.*.booking_mode' => ['required', 'in:walkin,phone'],
        'items.*.direct_booking' => ['nullable', 'boolean'],
        'items.*.client_id' => ['required', 'integer', 'exists:memberships,id'],
        'items.*.category_id' => ['nullable', 'integer', 'exists:categories,id'],
        'items.*.service_id' => ['nullable', 'integer', 'exists:services,id'],
        'items.*.selection_mode' => ['nullable', 'in:assignment,request'],
        'items.*.therapist_id' => ['nullable', 'integer', 'exists:employees,id'],
        'items.*.service_time' => ['nullable', 'date_format:H:i'],
        'items.*.is_full_time' => ['nullable', 'boolean'],
        'items.*.is_marked_for_booking' => ['nullable', 'boolean'],
        'items.*.without_service' => ['nullable', 'boolean'],
        'items.*.is_child' => ['nullable', 'boolean'],
      ],
      [
        'booking_date.after_or_equal' => 'Backdate booking is not allowed.',
        'items.*.booking_mode.required' => 'Booking mode is required.',
        'items.*.booking_mode.in' => 'Booking mode must be Walk-in or Phone.',
      ]
    );

    $validator->after(function ($validator) use ($request) {
      $items = collect($request->input('items', []));
      $bookingTimeSetting = $this->getBookingTimeSetting();
      $bookingStart = Carbon::parse($bookingTimeSetting->start_time);
      $bookingEnd = Carbon::parse($bookingTimeSetting->end_time);
      $gapMinutes = (int) $bookingTimeSetting->service_gap_minutes;
      $tz = config('app.display_timezone', 'Africa/Addis_Ababa');
      $now = Carbon::now($tz);
      $isBookingForToday = $request->input('booking_date') === $now->format('Y-m-d');

      foreach ($items as $index => $item) {
        $withoutService = filter_var($item['without_service'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $isDirectBooking = filter_var($item['direct_booking'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $isFullTime = filter_var($item['is_full_time'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($isFullTime && !($bookingTimeSetting->full_time_enabled ?? true)) {
          $validator->errors()->add("items.$index.is_full_time", 'Full Time booking is currently disabled.');
        }

        if (!$withoutService && !$isDirectBooking && empty($item['category_id'])) {
          $validator->errors()->add("items.$index.category_id", 'Category is required.');
        }

        if (!$withoutService && $isDirectBooking && empty($item['service_id'])) {
          $validator->errors()->add("items.$index.service_id", 'Service is required for direct booking.');
        }

        if (!$withoutService && empty($item['service_time'])) {
          $validator->errors()->add("items.$index.service_time", 'Service time is required.');
        }

        if (!empty($item['service_time']) && preg_match('/^\d{2}:\d{2}$/', $item['service_time'])) {
          $serviceTime = Carbon::createFromFormat('H:i', $item['service_time']);

          if ($serviceTime->lt($bookingStart) || $serviceTime->gt($bookingEnd)) {
            $validator
              ->errors()
              ->add(
                "items.$index.service_time",
                'Service time must be between ' .
                  Helpers::formatBookingTime($bookingStart->format('H:i'), $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label) .
                  ' and ' .
                  Helpers::formatBookingTime($bookingEnd->format('H:i'), $bookingTimeSetting->time_format, $bookingTimeSetting->show_ethiopian_time, $bookingTimeSetting->show_time_period_label) .
                  '.'
              );
          }

          if ($isFullTime && $serviceTime->minute !== 0) {
            $validator
              ->errors()
              ->add("items.$index.service_time", 'Full Time service time must be on the hour.');
          }

          if (
            ($bookingTimeSetting->prevent_past_times_enabled ?? true) &&
            $isBookingForToday &&
            $serviceTime->format('H:i') < $now->format('H:i')
          ) {
            $validator->errors()->add("items.$index.service_time", 'This time has already passed today.');
          }
        }

        if ($withoutService && filter_var($item['is_child'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
          $validator
            ->errors()
            ->add("items.$index.without_service", 'Child service rows cannot be booked without service.');
        }
      }

      $mainClientRows = $items->filter(
        fn($item) => !filter_var($item['is_child'] ?? false, FILTER_VALIDATE_BOOLEAN)
      );
      $markedMainClientRows = $mainClientRows->filter(
        fn($item) => filter_var($item['is_marked_for_booking'] ?? false, FILTER_VALIDATE_BOOLEAN)
      );

      if ($mainClientRows->count() > 0 && $markedMainClientRows->count() !== 1) {
        $validator->errors()->add(
          'items.0.is_marked_for_booking',
          $markedMainClientRows->count() > 1 ? 'Select only one booked by.' : 'Please select booked by.'
        );
      }

      // Same client, same day, within the configured Service Gap — not
      // just an exact-match check, since service_time is now a free-typed
      // field (no more fixed segment slots to collide on exactly). Mirrors
      // the same-client half of assignTherapistToBookingService()'s own
      // gap check, just enforced earlier at booking-creation time instead
      // of only at Assign.
      $clientTimeEntries = [];

      foreach ($items as $index => $item) {
        $withoutService = filter_var($item['without_service'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (
          $withoutService ||
          empty($item['booking_type']) ||
          empty($item['client_id']) ||
          empty($item['service_time']) ||
          !preg_match('/^\d{2}:\d{2}$/', $item['service_time'])
        ) {
          continue;
        }

        $clientTimeEntries[] = [
          'index' => $index,
          'client_id' => $item['client_id'],
          'minutes' => ((int) substr($item['service_time'], 0, 2)) * 60 + (int) substr($item['service_time'], 3, 2),
        ];
      }

      foreach ($clientTimeEntries as $i => $a) {
        foreach ($clientTimeEntries as $j => $b) {
          if ($j <= $i || $a['client_id'] !== $b['client_id']) {
            continue;
          }

          if (abs($a['minutes'] - $b['minutes']) < $gapMinutes) {
            $message = "The same client's services must be at least {$gapMinutes} minutes apart.";
            $validator->errors()->add("items.{$a['index']}.service_time", $message);
            $validator->errors()->add("items.{$b['index']}.service_time", $message);
          }
        }
      }

      $currentBookingId = $request->input('booking_id');
      $bookingDate = $request->input('booking_date');

      if ($bookingDate) {
        foreach ($items as $index => $item) {
          $withoutService = filter_var($item['without_service'] ?? false, FILTER_VALIDATE_BOOLEAN);

          if (
            $withoutService ||
            empty($item['client_id']) ||
            empty($item['service_time'])
          ) {
            continue;
          }

          $existingBooking = DB::table('booking_services')
            ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
            ->where('bookings.booking_date', $bookingDate)
            ->where('booking_services.clients_id', $item['client_id'])
            ->where('booking_services.service_time', $item['service_time'])
            ->whereIn('bookings.statuses_id', [3, 16, 17])
            ->when($currentBookingId, function ($query) use ($currentBookingId) {
              $query->where('booking_services.bookings_id', '<>', $currentBookingId);
            })
            ->exists();

          if ($existingBooking) {
            $validator
              ->errors()
              ->add("items.$index.service_time", 'This client already has a booking at this time.');
          }
        }
      }
    });

    if ($validator->fails()) {
      return response()->json(
        [
          'message' => 'Please check the booking form.',
          'errors' => $validator->errors(),
        ],
        422
      );
    }

    $bookingId = DB::transaction(function () use ($request) {
      $bookingId = $request->input('booking_id');
      $isEdit = !empty($bookingId);
      $hasDirectBooking = collect($request->input('items', []))->contains(
        fn($item) => filter_var($item['direct_booking'] ?? false, FILTER_VALIDATE_BOOLEAN)
      );
      // Saving from the "Edit Check-In" flow explicitly checks the booking in.
      $isCheckIn = filter_var($request->input('check_in', false), FILTER_VALIDATE_BOOLEAN);
      // Saving from the "Reschedule" flow resets the booking back to Booked,
      // regardless of what its status was before (e.g. Confirmed).
      $isReschedule = filter_var($request->input('reschedule', false), FILTER_VALIDATE_BOOLEAN);
      $marksCheckedIn = $hasDirectBooking || $isCheckIn;
      $bookingDateData = [
        'booking_date' => $request->booking_date,
        'remark' => $request->remark,
        'updated_at' => now(),
      ];

      if ($marksCheckedIn) {
        $bookingDateData['statuses_id'] = 17;

        if (Schema::hasColumn('bookings', 'booking_status_label')) {
          $bookingDateData['booking_status_label'] = 'Checked In';
        }
      } elseif ($isReschedule) {
        $bookingDateData['statuses_id'] = 16;

        if (Schema::hasColumn('bookings', 'booking_status_label')) {
          $bookingDateData['booking_status_label'] = 'Booked';
        }
      }

      if (Schema::hasColumn('bookings', 'booking_date_ethiopian')) {
        $bookingDateData['booking_date_ethiopian'] = $this->gregorianToEthiopianDateString($request->booking_date);
      }

      if (Schema::hasColumn('bookings', 'planned_client_count_spa')) {
        $bookingDateData['planned_client_count_spa'] = $request->filled('planned_client_count_spa')
          ? (int) $request->planned_client_count_spa
          : null;
      }

      if (Schema::hasColumn('bookings', 'planned_client_count_salon')) {
        $bookingDateData['planned_client_count_salon'] = $request->filled('planned_client_count_salon')
          ? (int) $request->planned_client_count_salon
          : null;
      }

      if ($isEdit) {
        $booking = DB::table('bookings')
          ->where('id', $bookingId)
          ->first();

        if (!$booking) {
          abort(response()->json(['message' => 'Booking not found.'], 404));
        }

        if (!in_array((int) $booking->statuses_id, [3, 16, 17], true)) {
          abort(response()->json(['message' => 'Only booked, confirmed, or checked-in appointments can be edited.'], 422));
        }

        DB::table('bookings')
          ->where('id', $bookingId)
          ->update($bookingDateData);

        DB::table('booking_services')
          ->where('bookings_id', $bookingId)
          ->delete();

        $this->logBookingAction(
          $bookingId,
          $isCheckIn ? 'Checked In Booking' : ($isReschedule ? 'Rescheduled Booking' : 'Edited Booking'),
          $marksCheckedIn ? 'Checked In' : 'Booked',
          ''
        );
      } else {
        $bookingCode = $this->generateBookingCode();

        $bookingInsertData = array_merge($bookingDateData, [
          'booking_code' => $bookingCode,
          'statuses_id' => $hasDirectBooking ? 17 : 16,
          'users_id' => Auth::id(),
          'created_at' => now(),
        ]);

        if ($hasDirectBooking && Schema::hasColumn('bookings', 'booking_status_label')) {
          $bookingInsertData['booking_status_label'] = 'Checked In';
        }

        $bookingId = DB::table('bookings')->insertGetId($bookingInsertData);

        $this->logBookingAction(
          $bookingId,
          'Created Booking',
          $hasDirectBooking ? 'Checked In' : 'Booked',
          ''
        );
      }

      $lastParentIds = [
        'spa' => null,
        'salon' => null,
      ];

      foreach ($request->items as $item) {
        $bookingType = $item['booking_type'];
        $isChild = filter_var($item['is_child'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $withoutService = filter_var($item['without_service'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $isFullTime = filter_var($item['is_full_time'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $serviceRowId = DB::table('booking_services')->insertGetId([
          'bookings_id' => $bookingId,
          'booking_type' => $bookingType,
          'booking_mode' => $item['booking_mode'] ?? null,
          ...Schema::hasColumn('booking_services', 'direct_booking')
            ? [
              'direct_booking' => filter_var($item['direct_booking'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ]
            : [],
          'clients_id' => $item['client_id'],
          'parent_booking_services_id' => $isChild ? $lastParentIds[$bookingType] : null,
          'categories_id' => !empty($item['category_id']) ? $item['category_id'] : null,
          'services_id' => $withoutService ? null : (!empty($item['service_id']) ? $item['service_id'] : null),
          'selection_mode' => $item['selection_mode'] ?? 'assignment',
          'therapists_id' => $withoutService ? null : (!empty($item['therapist_id']) ? $item['therapist_id'] : null),
          'service_time' => !empty($item['service_time']) ? $item['service_time'] : null,
          ...Schema::hasColumn('booking_services', 'is_full_time') ? ['is_full_time' => $isFullTime] : [],
          'is_marked_for_booking' => filter_var($item['is_marked_for_booking'] ?? false, FILTER_VALIDATE_BOOLEAN),
          'without_service' => $withoutService,
          'created_at' => now(),
          'updated_at' => now(),
        ]);

        if (!$isChild) {
          $lastParentIds[$bookingType] = $serviceRowId;
        }
      }

      if ($marksCheckedIn) {
        $this->queueConsentForCheckIn([$bookingId]);
      }

      return $bookingId;
    });

    return response()->json([
      'message' => $request->input('booking_id') ? 'Booking updated successfully.' : 'Booking saved successfully.',
      'booking_id' => $bookingId,
      'booking_code' => DB::table('bookings')
        ->where('id', $bookingId)
        ->value('booking_code'),
      'events' => $this->booking_events($bookingId),
    ]);
  }

  public function treatment_package_index()
  {
    // Same shape as DNAppointmentController@appointments' own $summary (the
    // stat cards at the top of appointments-list.blade.php) — status id ->
    // count, keyed by the same slugs treatmentPackageStatusSlugs() already
    // uses everywhere else on this page.
    $counts = DB::table('material_issue_requests')
      ->select('statuses_id', DB::raw('count(*) as total'))
      ->groupBy('statuses_id')
      ->pluck('total', 'statuses_id');

    $summary = [
      'pendingCount' => $counts->get(MaterialIssueRequest::STATUS_PENDING, 0),
      'storeConfirmedCount' => $counts->get(MaterialIssueRequest::STATUS_STORE_CONFIRMED, 0),
      'issuedCount' => $counts->get(MaterialIssueRequest::STATUS_ISSUED, 0),
      'receivedCount' => $counts->get(MaterialIssueRequest::STATUS_RECEIVED, 0),
      // Old STATUS_REJECTED (33) records plus new STATUS_VOID (12) ones —
      // Void replaced Rejected for every new cancel/reject-style action,
      // but this stays a single continuous count rather than dropping
      // existing historical rejections off the dashboard.
      'voidCount' => $counts->get(MaterialIssueRequest::STATUS_REJECTED, 0) + $counts->get(MaterialIssueRequest::STATUS_VOID, 0),
      'returnedCount' => $counts->get(MaterialIssueRequest::STATUS_RETURNED, 0),
    ];

    // Same booking_time_settings row Manage Assignment's own date-nav reads
    // (use_ethiopian_calendar) — the Treatment Package date filter now
    // mirrors that exact widget instead of its own separate calendar-mode
    // dropdown, so it needs the same setting.
    $bookingTimeSetting = $this->getBookingTimeSetting();

    return view('booking.treatment_package', compact('summary', 'bookingTimeSetting'));
  }

  /**
   * Status ids <-> the slugs the Treatment Package page's JS filters/badges
   * key off — same three-way mapping repeated across the endpoints below,
   * pulled into one place instead of copy-pasted per method.
   */
  private function treatmentPackageStatusSlugs(): array
  {
    return [
      MaterialIssueRequest::STATUS_PENDING => 'pending',
      MaterialIssueRequest::STATUS_STORE_CONFIRMED => 'store_confirmed',
      MaterialIssueRequest::STATUS_ISSUED => 'issued',
      // Old records only — every new cancel/reject-style action now
      // writes STATUS_VOID instead, see that entry below.
      MaterialIssueRequest::STATUS_REJECTED => 'rejected',
      MaterialIssueRequest::STATUS_VOID => 'void',
      MaterialIssueRequest::STATUS_RETURNED => 'returned',
      MaterialIssueRequest::STATUS_RECEIVED => 'received',
    ];
  }

  private function treatmentPackageNumber(int $requestId): string
  {
    return 'TP' . str_pad((string) $requestId, 6, '0', STR_PAD_LEFT);
  }

  private function treatmentPackageStatusLabels(): array
  {
    return [
      // "Requested" (37 in `statuses`, a real row — see the migration's own
      // docblock) purely relabels what's still actually written/queried as
      // STATUS_PENDING (1) everywhere else, including the Store Kiosk
      // device's own pending queue — nothing on this page writes id 37.
      MaterialIssueRequest::STATUS_PENDING => 'Requested',
      // Displayed as "Issued" — the action that produces this status is
      // this page's own "Issue" button, so the label matches the action
      // name rather than the internal store-confirm terminology. The raw
      // STATUS_ISSUED (32) below is a separate id the physical Store Kiosk
      // device alone writes, coincidentally labelled the same for display.
      MaterialIssueRequest::STATUS_STORE_CONFIRMED => 'Issued',
      MaterialIssueRequest::STATUS_ISSUED => 'Issued',
      // Old records only — kept so anything voided/rejected before this
      // change still shows its original historical label.
      MaterialIssueRequest::STATUS_REJECTED => 'Rejected',
      MaterialIssueRequest::STATUS_VOID => 'Void',
      MaterialIssueRequest::STATUS_RETURNED => 'Returned',
      // "Issued /Received" — the same Issued state, just with the receiving
      // therapist's signature captured via this page's own "Receive" action.
      MaterialIssueRequest::STATUS_RECEIVED => 'Issued /Received',
    ];
  }

  /**
   * Shared by both the Grid view (treatmentPackageList(), a plain JSON
   * list) and the List view (treatmentPackageDataTable(), Yajra) — same
   * joins/columns, just consumed two different ways.
   */
  private function treatmentPackageBaseQuery()
  {
    return DB::table('material_issue_requests')
      ->join('booking_services', 'material_issue_requests.booking_service_id', '=', 'booking_services.id')
      ->join('bookings', 'material_issue_requests.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('spa_rooms', 'booking_services.spa_rooms_id', '=', 'spa_rooms.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->select(
        'material_issue_requests.id',
        'material_issue_requests.statuses_id',
        'material_issue_requests.created_at',
        'bookings.booking_code',
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as type_label"),
        'booking_services.booking_type',
        'booking_services.categories_id',
        'services.ServiceName as service_name',
        'categories.name as category_name',
        'booking_services.floor',
        'spa_rooms.name as room_name',
        'memberships.Name as client_name',
        DB::raw('COALESCE(memberships.Mobile, memberships.Phone) as client_phone'),
        'employees.name as therapist_name',
        'booking_services.planned_start_time',
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'booking_services.cancelled_at'
      );
  }

  /**
   * Same stage-derivation booking_add()'s own $serviceStatusName and
   * treatmentPackageDetails() use — the underlying SPA/SALON service's own
   * progress (Assigned/In Service/...), not the material issue request's
   * own status. Pulled into one place since treatmentPackageList() and
   * treatmentPackageDataTable() both need it per-row now too.
   */
  private function treatmentPackageServiceStatus($row): string
  {
    if (!empty($row->cancelled_at)) {
      return 'Cancelled';
    }

    if (!empty($row->service_finish_time)) {
      return 'Service Completed';
    }

    if (!empty($row->service_start_time)) {
      return 'In Service';
    }

    if (!empty($row->floor)) {
      return 'Assigned';
    }

    return 'Checked In';
  }

  /**
   * Same "actually started, else planned, else N/A" convention Manage
   * Assignment's own assignmentStartTimeCell()/formatAssignmentPlannedTime()
   * use — service_start_time is a full datetime, planned_start_time is a
   * bare "HH:MM:SS" TIME column picked at Assign, so each needs its own
   * parse path.
   */
  private function treatmentPackageStartTimeDisplay($row): string
  {
    if (!empty($row->service_start_time)) {
      return Carbon::parse($row->service_start_time)->format('g:i A');
    }

    // Regex, not createFromFormat — a TIME column reliably comes back as
    // "HH:MM:SS" but this stays defensive against a bare "HH:MM" too,
    // same tolerance the JS side's formatAssignmentPlannedTime() has.
    if (!empty($row->planned_start_time) && preg_match('/^(\d{2}):(\d{2})/', $row->planned_start_time, $match)) {
      return Carbon::createFromTime((int) $match[1], (int) $match[2])->format('g:i A') . ' (planned)';
    }

    return 'N/A';
  }

  /**
   * Resolves a display name for an employees.id. Some employees rows
   * (accounts that aren't actual staff, like this app's admin logins) only
   * have a literal "-" placeholder for `name`, which isn't a useful value
   * to show as "Issued By"/"Received By" — this falls back to whichever
   * users row is linked to that same employee (users.empid) and uses its
   * FullName/username instead.
   */
  private function treatmentPackageEmployeeDisplayName(?int $employeeId): ?string
  {
    if (!$employeeId) {
      return null;
    }

    $name = DB::table('employees')->where('id', $employeeId)->value('name');
    if ($name && $name !== '-') {
      return $name;
    }

    $user = DB::table('users')->where('empid', $employeeId)->first();

    return $user ? ($user->FullName ?: $user->username) : $name;
  }

  /**
   * Status/type/category/date filters shared by both views — same param
   * names (status_filter/type_filter/category_filter/date) sent by both
   * the Grid's own ajax call and the List DataTable's, so this one method
   * covers both instead of the two duplicating the same array-intersect/
   * whereIn boilerplate. Date defaults to today (Africa/Addis_Ababa, same
   * as attendanceDateFromRequest() already does for Manage Assignment) —
   * this page only ever shows one day at a time; older requests need the
   * date filter, not an unbounded "show everything" list.
   */
  private function applyTreatmentPackageFilters($query, Request $request): void
  {
    $statusMap = array_flip($this->treatmentPackageStatusSlugs());
    $statusFilter = array_values(array_intersect((array) $request->input('status_filter', []), array_keys($statusMap)));
    if (!empty($statusFilter)) {
      $query->whereIn('material_issue_requests.statuses_id', array_map(fn ($slug) => $statusMap[$slug], $statusFilter));
    }

    $typeFilter = array_values(array_intersect((array) $request->input('type_filter', []), ['spa', 'salon']));
    if (!empty($typeFilter)) {
      $query->whereIn('booking_services.booking_type', $typeFilter);
    }

    $categoryFilter = array_filter((array) $request->input('category_filter', []), fn ($v) => $v !== null && $v !== '');
    if (!empty($categoryFilter)) {
      $query->whereIn('booking_services.categories_id', array_map('intval', $categoryFilter));
    }

    // date_from/date_to instead of attendanceDateFromRequest()'s own
    // single-date param — that helper is shared with Manage Assignment's
    // own single-day resolution, so a range variant lives here instead of
    // changing its signature/behavior for every other caller. Same
    // "empty = today" default as before: a range picker that's never been
    // touched collapses to a single-day (today) range.
    $today = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d');

    $dateFrom = $request->query('date_from');
    $dateFrom = ($dateFrom && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dateFrom)) ? $dateFrom : $today;

    $dateTo = $request->query('date_to');
    $dateTo = ($dateTo && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dateTo)) ? $dateTo : $today;

    if ($dateFrom > $dateTo) {
      [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
    }

    $query->whereDate('material_issue_requests.created_at', '>=', $dateFrom)
      ->whereDate('material_issue_requests.created_at', '<=', $dateTo);
  }

  /**
   * Category filter options — same "just show every active option" shape
   * loadAssignmentFilterFloorOptions() uses for Manage Assignment's own
   * Floor filter, rather than scoping to only categories that already have
   * a treatment package request (unnecessary complexity for a filter
   * dropdown that starts empty either way).
   */
  public function treatmentPackageCategoryOptions()
  {
    $categories = DB::table('categories')
      ->where('ActiveStatus', 'Active')
      ->orderBy('Name')
      ->get(['id', 'Name']);

    return response()->json(['categories' => $categories]);
  }

  /**
   * Receiving-therapist picker for the Receive modal — defaults to
   * whoever's assigned to the booking service, but the admin can pick any
   * active employee (the actual receiver isn't always the one originally
   * assigned, and isn't necessarily someone who's been a
   * booking_services.therapists_id before either).
   */
  public function treatmentPackageTherapistOptions()
  {
    $therapists = DB::table('employees')
      ->where('Status', 'Active')
      ->orderBy('name')
      ->get(['id', 'name']);

    return response()->json(['therapists' => $therapists]);
  }

  /**
   * Card grid data for the Treatment Package page — one row per
   * material_issue_requests row (a "TP"), joined out to the booking/
   * service/client fields the card shows. Filterable by status/type/
   * category/date and a free-text search across booking #/client/service.
   */
  public function treatmentPackageList(Request $request)
  {
    $search = trim((string) $request->query('search', ''));
    $page = max(1, (int) $request->query('page', 1));
    $perPage = 24;

    $query = $this->treatmentPackageBaseQuery();
    $this->applyTreatmentPackageFilters($query, $request);

    if ($search !== '') {
      // Split into words instead of matching the whole typed phrase as one
      // literal substring — "John Doe" previously required booking_code/
      // client name/service name to contain that exact contiguous text,
      // so typing more than one word almost always matched nothing and
      // the grid just went empty. Each word now only has to appear
      // somewhere across those fields, all words still required (AND
      // across words, OR across fields per word).
      $words = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
      $query->where(function ($q) use ($words) {
        foreach ($words as $word) {
          $like = "%{$word}%";
          $q->where(function ($sub) use ($like) {
            $sub->where('bookings.booking_code', 'like', $like)
              ->orWhere('memberships.Name', 'like', $like)
              ->orWhere('services.ServiceName', 'like', $like);
          });
        }
      });
    }

    $total = (clone $query)->count();
    $rows = $query->orderByDesc('material_issue_requests.id')
      ->forPage($page, $perPage)
      ->get();

    $statusSlugs = $this->treatmentPackageStatusSlugs();
    $statusLabels = $this->treatmentPackageStatusLabels();

    $data = $rows->map(function ($row) use ($statusSlugs, $statusLabels) {
      return [
        'id' => $row->id,
        'tp_number' => $this->treatmentPackageNumber($row->id),
        'booking_code' => $row->booking_code,
        'type_label' => $row->type_label,
        'service_name' => $row->service_name ?: 'N/A',
        'category_name' => $row->category_name ?: 'N/A',
        'floor' => $row->floor ?: 'N/A',
        'room_name' => $row->room_name ?: 'N/A',
        'client_name' => $row->client_name ?: 'N/A',
        'client_phone' => $row->client_phone ?: 'N/A',
        'therapist_name' => $row->therapist_name ?: 'N/A',
        'start_time' => $this->treatmentPackageStartTimeDisplay($row),
        'service_status' => $this->treatmentPackageServiceStatus($row),
        'status' => $statusSlugs[$row->statuses_id] ?? 'pending',
        'status_label' => $statusLabels[$row->statuses_id] ?? 'Requested',
        'requested_at' => $row->created_at ? Carbon::parse($row->created_at)->format('M d, Y g:i A') : 'N/A',
      ];
    })->values();

    return response()->json([
      'data' => $data,
      'total' => $total,
      'page' => $page,
      'per_page' => $perPage,
      'has_more' => ($page * $perPage) < $total,
    ]);
  }

  /**
   * Server-side Yajra DataTable for the page's List view — same data as
   * treatmentPackageList() (the Grid view's cards), just as a sortable/
   * paginated table instead, matching appointments-list.blade.php's own
   * Grid/List split (#grid vs #list tab panes).
   */
  public function treatmentPackageDataTable(Request $request)
  {
    $query = $this->treatmentPackageBaseQuery();
    $this->applyTreatmentPackageFilters($query, $request);

    $statusSlugs = $this->treatmentPackageStatusSlugs();
    $statusLabels = $this->treatmentPackageStatusLabels();

    return DataTables::of($query)
      ->filter(function ($query) {
        $search = trim((string) request()->input('search.value', ''));

        if ($search === '') {
          return;
        }

        // Same per-word matching as treatmentPackageList()'s own grid
        // search — see that method's comment for why a single literal
        // LIKE against the whole phrase broke on more than one word.
        $words = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
        $query->where(function ($q) use ($words) {
          foreach ($words as $word) {
            $like = "%{$word}%";
            $q->where(function ($sub) use ($like) {
              $sub->where('bookings.booking_code', 'like', $like)
                ->orWhere('memberships.Name', 'like', $like)
                ->orWhere('services.ServiceName', 'like', $like);
            });
          }
        });
      })
      ->addColumn('tp_number', fn ($row) => $this->treatmentPackageNumber($row->id))
      ->editColumn('service_name', fn ($row) => $row->service_name ?: 'N/A')
      ->editColumn('category_name', fn ($row) => $row->category_name ?: 'N/A')
      ->editColumn('floor', fn ($row) => $row->floor ?: 'N/A')
      ->editColumn('room_name', fn ($row) => $row->room_name ?: 'N/A')
      ->editColumn('client_name', fn ($row) => $row->client_name ?: 'N/A')
      ->editColumn('client_phone', fn ($row) => $row->client_phone ?: 'N/A')
      ->editColumn('therapist_name', fn ($row) => $row->therapist_name ?: 'N/A')
      ->addColumn('start_time', fn ($row) => $this->treatmentPackageStartTimeDisplay($row))
      ->addColumn('status_label', function ($row) use ($statusSlugs, $statusLabels) {
        $slug = $statusSlugs[$row->statuses_id] ?? 'pending';
        $label = $statusLabels[$row->statuses_id] ?? 'Requested';

        return '<span class="tp-badge status-' . e($slug) . '">' . e($label) . '</span>';
      })
      ->editColumn('created_at', fn ($row) => $row->created_at ? Carbon::parse($row->created_at)->format('M d, Y g:i A') : 'N/A')
      ->addColumn('action', function ($row) {
        // Same info-icon convention spa_settings.blade.php's own "View
        // Details" link uses (fa-sharp fa-regular fa-circle-info fa-xl,
        // theme cyan) instead of a filled button icon.
        return '<a href="javascript:void(0)" class="tp-open-details" data-id="' . $row->id . '" title="View Details">'
          . '<i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
      })
      ->rawColumns(['status_label', 'action'])
      ->make(true);
  }

  /**
   * Basic Information + Items table for the Treatment Package Information
   * modal — scoped to one specific request id (unlike
   * assignmentMaterialIssueStatus(), which always looks up the latest
   * request for a service; this page lists every request historically, so
   * it needs to show exactly the one whose TP # was clicked).
   */
  public function treatmentPackageDetails($id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    $service = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('spa_rooms', 'booking_services.spa_rooms_id', '=', 'spa_rooms.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->where('booking_services.id', $issueRequest->booking_service_id)
      ->select(
        'bookings.booking_code',
        DB::raw("IF(LOWER(booking_services.booking_type) = 'salon', 'Salon', 'Spa') as type_label"),
        'services.ServiceName as service_name',
        'categories.name as category_name',
        'booking_services.floor',
        'spa_rooms.name as room_name',
        'memberships.Name as client_name',
        DB::raw('COALESCE(memberships.Mobile, memberships.Phone) as client_phone'),
        'booking_services.therapists_id',
        'employees.name as therapist_name',
        'booking_services.service_time',
        'booking_services.planned_start_time',
        'booking_services.service_start_time',
        'booking_services.service_finish_time',
        'booking_services.cancelled_at'
      )
      ->first();

    $serviceStatus = $service ? $this->treatmentPackageServiceStatus($service) : 'Checked In';

    $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)->get();
    $itemRows = $items->map(function (MaterialIssueItem $item) {
      $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
      $formatQty = fn ($value) => rtrim(rtrim(sprintf('%.3f', (float) $value), '0'), '.');

      return [
        'id' => $item->id,
        'name' => $regitem->Name ?? ('Item #' . $item->regitems_id),
        'code' => $regitem->Code ?? '',
        'qty_requested' => $formatQty($item->qty_requested),
        'qty_issued' => $item->qty_issued !== null ? $formatQty($item->qty_issued) : null,
        'qty_returned' => $item->qty_returned !== null ? $formatQty($item->qty_returned) : null,
        'unit' => $item->unit_label ?: '',
      ];
    })->values();

    $approvedByName = $this->treatmentPackageEmployeeDisplayName($issueRequest->approved_by_employees_id);
    $receivedByName = $this->treatmentPackageEmployeeDisplayName($issueRequest->received_by_employees_id);
    $requestedByName = $issueRequest->created_by_user_id
      ? optional(DB::table('users')->where('id', $issueRequest->created_by_user_id)->first())->FullName
      : null;

    $status = $this->treatmentPackageStatusSlugs()[$issueRequest->statuses_id] ?? 'pending';
    $isIssuedOrReceived = in_array($status, ['issued', 'received'], true);
    // Return only makes sense once items have actually been received/signed
    // for — store_confirmed (the "Issued" state right after this page's own
    // Issue button, before Receive) intentionally excluded, since nobody's
    // confirmed receipt yet at that point.
    $canReturn = $isIssuedOrReceived;

    return response()->json([
      'id' => $issueRequest->id,
      'tp_number' => $this->treatmentPackageNumber($issueRequest->id),
      'status' => $status,
      'can_issue' => $status === 'pending',
      'can_void' => $status === 'pending',
      'can_receive' => $status === 'store_confirmed',
      // Mutually exclusive with can_undo_receive — Issued (store_confirmed)
      // only offers Back to Request; Issued/Received (the kiosk-only raw
      // "issued" slug included) only offers Back to Issue. Previously both
      // undo actions showed together at once, which was confusing.
      'can_undo_issue' => $status === 'store_confirmed',
      'can_undo_receive' => $isIssuedOrReceived,
      'can_return' => $canReturn,
      'can_undo_return' => $status === 'returned',
      // Printable once it's actually been issued at least once — a still-
      // Requested (pending) or auto-Rejected package never went through
      // Issue, so there's nothing meaningful to print yet.
      'can_print' => in_array($status, ['store_confirmed', 'issued', 'received', 'returned'], true),
      'booking_code' => $service->booking_code ?? 'N/A',
      'type_label' => $service->type_label ?? 'Spa',
      'client_name' => $service->client_name ?: 'N/A',
      'client_phone' => $service->client_phone ?: 'N/A',
      'category_name' => $service->category_name ?: 'N/A',
      'service_name' => $service->service_name ?: 'N/A',
      'floor' => $service->floor ?: 'N/A',
      'room_name' => $service->room_name ?: 'N/A',
      'therapist_id' => $service->therapists_id,
      'therapist_name' => $service->therapist_name ?: 'N/A',
      'service_time' => $service && $service->service_time ? Carbon::parse($service->service_time)->format('g:i A') : 'N/A',
      'start_time' => $this->treatmentPackageStartTimeDisplay($service),
      'service_status' => $serviceStatus,
      'items' => $itemRows,
      'requested_at' => optional($issueRequest->created_at)->format('M d, Y g:i A'),
      'requested_by' => $requestedByName ?: 'N/A',
      'approved_by' => $approvedByName,
      'approved_at' => optional($issueRequest->approved_at)->format('M d, Y g:i A'),
      'received_by' => $receivedByName,
      'received_at' => optional($issueRequest->received_at)->format('M d, Y g:i A'),
      'received_signature' => $issueRequest->received_signature_data,
      'rejected_reason' => $issueRequest->reason,
      'rejected_at' => optional($issueRequest->rejected_at)->format('M d, Y g:i A'),
    ]);
  }

  /**
   * Print — a PDF slip for this treatment package (Booking Information +
   * Package Status Information + items + receiver's signature), opened in
   * a small popup window the same way appointments-list.blade.php's own
   * "Print" (Prescription Information) does. Reuses treatmentPackageDetails()
   * for the data instead of re-querying, so the printed slip always matches
   * exactly what the info modal itself shows. Same mpdf setup
   * PrescriptionController::print() uses (already a working, established
   * pattern in this app) rather than introducing a different PDF approach.
   */
  public function treatmentPackagePrint($id)
  {
    $response = $this->treatmentPackageDetails($id);
    $details = json_decode($response->getContent(), true);

    if ($response->getStatusCode() !== 200) {
      abort(404, $details['message'] ?? 'Treatment package request not found.');
    }

    // The captured signature is a canvas.toDataURL() PNG — canvases are
    // transparent by default, so this has an alpha channel just like the
    // logo did. mPDF's alpha/soft-mask handling produces a broken image
    // embed (structurally present in the PDF, but PDF viewers show it as a
    // broken-image icon) rather than a hard error, so this has to be
    // flattened onto white before it ever reaches mPDF.
    if (!empty($details['received_signature'])) {
      $details['received_signature'] = $this->flattenPngDataUriAlpha($details['received_signature']);
    }

    $mpdf = new \Mpdf\Mpdf([
      'margin_left' => 0,
      'margin_right' => 0,
      'margin_top' => 30,
      'margin_bottom' => 20,
      // A non-zero gap from the literal page edge before the header/footer
      // starts drawing — 0 worked for the old full-bleed banner image
      // (designed to touch the edge), but the text+logo letterhead needs
      // real breathing room or it renders right at the physical edge,
      // print-clipped by any real printer's unprintable margin.
      'margin_header' => 8,
      'margin_footer' => 6,
      'setAutoBottomMargin' => 'pad',
      'orientation' => 'P',
    ]);

    $html = \View::make('booking.print_treatment_package', ['details' => $details])->render();

    $mpdf->SetTitle("Treatment Package - {$details['tp_number']}");
    $mpdf->SetAuthor('Designed By RAK Computer Technology');
    $mpdf->SetWatermarkText('Treatment Packages');
    $mpdf->showWatermarkText = true;

    $mpdf->WriteHTML($html);

    return $mpdf->Output("TreatmentPackage-{$details['tp_number']}.pdf", 'I');
  }

  /**
   * Flattens a base64 PNG data URI onto a white background, stripping its
   * alpha channel — same fix as the static Rome Beauty Spa logo needed
   * (see public/image/rome_beauty_spa_logo_flat.png), just applied at
   * request time since this is per-signature captured data, not a file
   * that can be pre-processed once. Returns the original value unchanged
   * if it isn't a decodable PNG data URI.
   */
  private function flattenPngDataUriAlpha(string $dataUri): string
  {
    if (!preg_match('/^data:image\/png;base64,(.+)$/', $dataUri, $matches)) {
      return $dataUri;
    }

    $binary = base64_decode($matches[1]);
    $source = $binary ? @imagecreatefromstring($binary) : false;

    if (!$source) {
      return $dataUri;
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $flattened = imagecreatetruecolor($width, $height);
    $white = imagecolorallocate($flattened, 255, 255, 255);
    imagefill($flattened, 0, 0, $white);
    imagealphablending($flattened, true);
    imagecopy($flattened, $source, 0, 0, 0, 0, $width, $height);
    imagesavealpha($flattened, false);

    ob_start();
    imagepng($flattened);
    $flatBinary = ob_get_clean();

    return 'data:image/png;base64,' . base64_encode($flatBinary);
  }

  /**
   * Issue action — the store-confirm step only (PENDING -> STORE_CONFIRMED):
   * applies the per-item issue qty adjustments and deducts stock, via
   * StoreKioskController::finalizeStoreConfirmation() rather than
   * re-implementing the stock-ledger math a second time. The logged-in
   * user's own employee record (users.empid, the app's existing
   * users<->employees bridge — see PayrollController/
   * LeaveManagementController for the same lookup) stands in for a PIN/
   * signature: this page is already behind an authenticated admin session,
   * not an anonymous walk-up kiosk device.
   *
   * Deliberately separate from receiving (see treatmentPackageReceive()) —
   * the person issuing from the store isn't necessarily standing with the
   * receiving therapist at the same moment, so this no longer bundles a
   * signature step the way it briefly did.
   */
  public function treatmentPackageIssue(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    $validated = $request->validate([
      'items' => ['required', 'array', 'min:1'],
      'items.*.id' => ['required', 'integer'],
      'items.*.qty_issued' => ['required', 'numeric', 'min:0'],
    ]);

    $itemAdjustments = collect($validated['items'])
      ->keyBy(fn ($row) => (int) $row['id'])
      ->map(fn ($row) => (float) $row['qty_issued']);

    $adminEmployeeId = Auth::user()->empid ?? null;
    $adminEmployeeName = $this->treatmentPackageEmployeeDisplayName($adminEmployeeId)
      ?? Auth::user()->FullName
      ?? Auth::user()->username
      ?? null;

    // No reasonOverride — the client decided Issue doesn't need a typed
    // reason, so this falls back to finalizeStoreConfirmation()'s own
    // auto-generated summary text (same as the physical kiosk's flow).
    return app(\App\Http\Controllers\Store\StoreKioskController::class)
      ->finalizeStoreConfirmation($id, $adminEmployeeId, null, $adminEmployeeName, $itemAdjustments);
  }

  /**
   * Receive action — the second, separate step (STORE_CONFIRMED -> this
   * page's own "Received" label): the therapist assigned to the booking
   * service signs to confirm they physically received the items, via
   * StoreKioskController::finalizeReceiptConfirmation() (no stock
   * movement — that already happened at the Issue step).
   */
  public function treatmentPackageReceive(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    $validated = $request->validate([
      'signature' => ['required', 'string', 'starts_with:data:image/'],
      'therapist_id' => ['nullable', 'integer'],
    ]);

    // Defaults to the therapist assigned to the booking service, but the
    // admin can pick someone else on the page (the actual receiver isn't
    // always the one originally assigned) — whoever's chosen there wins.
    $therapistId = $validated['therapist_id'] ?? null;

    if (empty($therapistId)) {
      $therapistId = DB::table('booking_services')->where('id', $issueRequest->booking_service_id)->value('therapists_id');
    }

    if (empty($therapistId)) {
      return response()->json(['message' => 'No therapist is assigned to this booking service to receive it.'], 422);
    }

    $therapistName = DB::table('employees')->where('id', $therapistId)->value('name');

    if (!$therapistName) {
      return response()->json(['message' => 'Selected therapist was not found.'], 422);
    }

    // No reasonOverride — same as Issue, the client doesn't want a typed
    // reason here either, so this keeps finalizeReceiptConfirmation()'s
    // own auto-generated summary.
    $receiptResponse = app(\App\Http\Controllers\Store\StoreKioskController::class)
      ->finalizeReceiptConfirmation($id, $therapistId, $validated['signature'], $therapistName);

    if ($receiptResponse->getStatusCode() !== 200) {
      return $receiptResponse;
    }

    // finalizeReceiptConfirmation() just wrote STATUS_ISSUED (32, the Store
    // Kiosk device's own wording) — override to this page's own "Received"
    // (36) label for the same fully-complete state. Only this Treatment
    // Package flow does this; the physical kiosk's own routes still end at
    // Issued as before.
    $issueRequest->update(['statuses_id' => MaterialIssueRequest::STATUS_RECEIVED]);

    return response()->json(['message' => "Received by {$therapistName}."]);
  }

  /**
   * Void — manually cancels a still-Requested (pending) request, the same
   * end state autoRejectMaterialIssueRequest() reaches automatically when
   * a therapist assignment is undone, just user-triggered instead. Only
   * reachable while PENDING, same reasoning as that auto-reject: once
   * Issue has happened stock is already deducted, and voiding in software
   * wouldn't un-hand-back physical goods — Back to Request/Return exist
   * for those later stages instead. Requires a reason.
   */
  public function treatmentPackageVoid(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    if ($issueRequest->statuses_id !== MaterialIssueRequest::STATUS_PENDING) {
      return response()->json(['message' => 'Only a requested (not yet issued) request can be voided.'], 422);
    }

    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Void reason is required.'], 422);
    }

    $issueRequest->update([
      'statuses_id' => MaterialIssueRequest::STATUS_VOID,
      'rejected_at' => now(),
      'reason' => $reason,
    ]);

    $this->logBookingAction($issueRequest->bookings_id, 'TP: Void', 'In Service', $reason);

    return response()->json(['message' => 'Treatment package voided.']);
  }

  /**
   * "Back to Request" — fully undoes an Issue/Receive, all the way back to
   * PENDING, from either STORE_CONFIRMED (issued but not yet received) or
   * RECEIVED (fully complete). Both confirmations are cleared and the
   * stock deduction from the Issue step is reversed (a positive
   * stock_ledger_entries row per item) — "the whole thing was a mistake,
   * restart from scratch". Requires a reason — something that actually
   * happened (stock was deducted, possibly also marked received) is being
   * fully reversed. See treatmentPackageUndoReceive() for the smaller,
   * one-stage-back "Back to Issue" instead.
   */
  public function treatmentPackageUndoIssue(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    if (!in_array($issueRequest->statuses_id, [MaterialIssueRequest::STATUS_STORE_CONFIRMED, MaterialIssueRequest::STATUS_ISSUED, MaterialIssueRequest::STATUS_RECEIVED], true)) {
      return response()->json(['message' => 'Only an issued request can be reverted back to Request.'], 422);
    }

    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $employeeId = Auth::user()->empid ?? null;

    DB::transaction(function () use ($issueRequest, $reason, $employeeId) {
      $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)
        ->where('qty_issued', '>', 0)
        ->get();

      foreach ($items as $item) {
        $lastEntry = DB::table('stock_ledger_entries')
          ->where('regitems_id', $item->regitems_id)
          ->orderByDesc('id')
          ->lockForUpdate()
          ->first();

        $previousBalance = $lastEntry->balance_after ?? 0;
        $newBalance = $previousBalance + (float) $item->qty_issued;

        StockLedgerEntry::create([
          'regitems_id' => $item->regitems_id,
          'material_issue_request_id' => $issueRequest->id,
          'material_issue_item_id' => $item->id,
          'transaction_type' => 'material_issue_undo',
          'quantity' => (float) $item->qty_issued,
          'balance_after' => $newBalance,
          'employees_id' => $employeeId,
          'remark' => $reason,
        ]);

        $item->update(['qty_issued' => null]);
      }

      $issueRequest->update([
        'statuses_id' => MaterialIssueRequest::STATUS_PENDING,
        'approved_by_employees_id' => null,
        'approved_at' => null,
        'signature_data' => null,
        'received_by_employees_id' => null,
        'received_at' => null,
        'received_signature_data' => null,
      ]);
    });

    $this->logBookingAction($issueRequest->bookings_id, 'TP: Back to Request', 'In Service', $reason);

    return response()->json(['message' => 'Back to Request — stock restored.']);
  }

  /**
   * "Back to Issue" — steps back just one stage, from RECEIVED to
   * STORE_CONFIRMED, clearing only the receiving therapist's sign-off. No
   * stock movement: the Issue step's own deduction is untouched, this only
   * corrects a wrong/premature receipt confirmation. Requires a reason —
   * same reasoning as Back to Request, just smaller in scope.
   */
  public function treatmentPackageUndoReceive(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    if (!in_array($issueRequest->statuses_id, [MaterialIssueRequest::STATUS_ISSUED, MaterialIssueRequest::STATUS_RECEIVED], true)) {
      return response()->json(['message' => 'Only a received request can be reverted back to Issue.'], 422);
    }

    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $issueRequest->update([
      'statuses_id' => MaterialIssueRequest::STATUS_STORE_CONFIRMED,
      'received_by_employees_id' => null,
      'received_at' => null,
      'received_signature_data' => null,
    ]);

    $this->logBookingAction($issueRequest->bookings_id, 'TP: Back to Issue', 'In Service', $reason);

    return response()->json(['message' => 'Back to Issue.']);
  }

  /**
   * Return — items physically came back to the store, possibly only some
   * of them/some quantity (a partial return), tracked per item via
   * qty_returned rather than assuming the whole issued amount always comes
   * back. Reachable from STORE_CONFIRMED (issued but not yet received) or
   * RECEIVED (fully complete) — either way stock has already been
   * deducted, which this reverses per item (a positive stock_ledger_entries
   * row, mirroring finalizeStoreConfirmation()'s own negative one).
   *
   * Per the client's own rule: this only closes the request out as
   * RETURNED once every issued item has been returned in full. A partial
   * return (anything less than the full issued qty on any item) leaves
   * the status exactly where it was — still "Issued"/"Issued /Received" —
   * so it stays reachable for a later Return call to finish the rest,
   * rather than looking closed out when goods are still outstanding.
   */
  public function treatmentPackageReturn(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    // Matches can_return in treatmentPackageDetails() — items can only be
    // returned once they've actually been received/signed for, not merely
    // issued and still awaiting receipt.
    if (!in_array($issueRequest->statuses_id, [MaterialIssueRequest::STATUS_ISSUED, MaterialIssueRequest::STATUS_RECEIVED], true)) {
      return response()->json(['message' => 'Only a received request can be returned.'], 422);
    }

    $validated = $request->validate([
      'items' => ['required', 'array', 'min:1'],
      'items.*.id' => ['required', 'integer'],
      'items.*.qty_returned' => ['required', 'numeric', 'min:0'],
    ]);

    $returnedQtyByItemId = collect($validated['items'])
      ->keyBy(fn ($row) => (int) $row['id'])
      ->map(fn ($row) => (float) $row['qty_returned']);

    $employeeId = Auth::user()->empid ?? null;
    $employeeName = $this->treatmentPackageEmployeeDisplayName($employeeId)
      ?? Auth::user()->FullName
      ?? Auth::user()->username
      ?? null;

    // No typed reason from the client anymore (matching Issue/Receive) —
    // auto-generated here instead, same "who + what" summary style
    // finalizeStoreConfirmation() already uses for Issue.
    $result = DB::transaction(function () use ($issueRequest, $returnedQtyByItemId, $employeeId, $employeeName) {
      $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)
        ->where('qty_issued', '>', 0)
        ->get();

      $anyReturned = false;
      $summaryParts = [];
      $isFullyReturned = true;

      foreach ($items as $item) {
        $alreadyReturned = (float) ($item->qty_returned ?? 0);
        $issuedQty = (float) $item->qty_issued;
        $requestedReturn = (float) ($returnedQtyByItemId->get($item->id) ?? 0);

        // Server-side clamp — never trust the client to not exceed what's
        // actually still outstanding (issued minus whatever a prior
        // partial return already brought back), same guard
        // finalizeStoreConfirmation() uses against qty_requested.
        $remainingReturnable = max(0.0, $issuedQty - $alreadyReturned);
        $qtyReturnedNow = max(0.0, min($remainingReturnable, $requestedReturn));

        if ($qtyReturnedNow > 0) {
          $anyReturned = true;

          $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
          $itemName = $regitem->Name ?? ('Item #' . $item->regitems_id);
          $qtyDisplay = rtrim(rtrim(sprintf('%.3f', $qtyReturnedNow), '0'), '.');
          $summaryParts[] = $itemName . ' x' . $qtyDisplay;

          $lastEntry = DB::table('stock_ledger_entries')
            ->where('regitems_id', $item->regitems_id)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

          $previousBalance = $lastEntry->balance_after ?? 0;
          $newBalance = $previousBalance + $qtyReturnedNow;

          StockLedgerEntry::create([
            'regitems_id' => $item->regitems_id,
            'material_issue_request_id' => $issueRequest->id,
            'material_issue_item_id' => $item->id,
            'transaction_type' => 'material_return',
            'quantity' => $qtyReturnedNow,
            'balance_after' => $newBalance,
            'employees_id' => $employeeId,
          ]);

          $item->update(['qty_returned' => $alreadyReturned + $qtyReturnedNow]);
        }

        if (($alreadyReturned + $qtyReturnedNow) < $issuedQty) {
          $isFullyReturned = false;
        }
      }

      if (!$anyReturned) {
        return ['error' => 'Enter at least one return quantity.'];
      }

      $reason = $employeeName
        ? "Returned by {$employeeName}. Items returned: " . implode(', ', $summaryParts) . '.'
        : 'Items returned: ' . implode(', ', $summaryParts) . '.';

      $updates = [
        'returned_by_employees_id' => $employeeId,
        'returned_at' => now(),
        'reason' => $reason,
      ];

      if ($isFullyReturned) {
        $updates['statuses_id'] = MaterialIssueRequest::STATUS_RETURNED;
      }

      $issueRequest->update($updates);

      return ['ok' => true, 'reason' => $reason, 'is_fully_returned' => $isFullyReturned];
    });

    if (isset($result['error'])) {
      return response()->json(['message' => $result['error']], 422);
    }

    // Blank, not $result['reason'] — that's an auto-composed "Returned by
    // X. Items returned: ..." description of what Return itself just did,
    // not a reason the user actually typed. It's still saved on the
    // request's own reason column above for record-keeping; it just
    // doesn't belong in the log timeline's "Reason:" line.
    $this->logBookingAction(
      $issueRequest->bookings_id,
      $result['is_fully_returned'] ? 'TP: Returned' : 'TP: Partially Returned',
      'In Service',
      ''
    );

    return response()->json([
      'message' => $result['is_fully_returned']
        ? 'Treatment package marked as returned — stock restored.'
        : 'Partial return recorded — stock restored.',
    ]);
  }

  /**
   * Undo Return — reverses a Return action: deducts the previously-restored
   * stock back out (a negative StockLedgerEntry per item, mirroring
   * finalizeStoreConfirmation()'s own original deduction) and clears each
   * item's qty_returned. Puts the request back wherever it was before the
   * return — RECEIVED if it had already been received, otherwise
   * STORE_CONFIRMED (Issued) — inferred from received_by_employees_id,
   * which Return itself never touches.
   */
  public function treatmentPackageUndoReturn(Request $request, $id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    if ($issueRequest->statuses_id !== MaterialIssueRequest::STATUS_RETURNED) {
      return response()->json(['message' => 'Only a returned request can be undone.'], 422);
    }

    $reason = trim((string) $request->input('reason', ''));

    if ($reason === '') {
      return response()->json(['message' => 'Undo reason is required.'], 422);
    }

    $employeeId = Auth::user()->empid ?? null;
    $targetStatus = $issueRequest->received_by_employees_id
      ? MaterialIssueRequest::STATUS_RECEIVED
      : MaterialIssueRequest::STATUS_STORE_CONFIRMED;

    DB::transaction(function () use ($issueRequest, $reason, $employeeId, $targetStatus) {
      $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)
        ->where('qty_returned', '>', 0)
        ->get();

      foreach ($items as $item) {
        $lastEntry = DB::table('stock_ledger_entries')
          ->where('regitems_id', $item->regitems_id)
          ->orderByDesc('id')
          ->lockForUpdate()
          ->first();

        $previousBalance = $lastEntry->balance_after ?? 0;
        $newBalance = $previousBalance - (float) $item->qty_returned;

        StockLedgerEntry::create([
          'regitems_id' => $item->regitems_id,
          'material_issue_request_id' => $issueRequest->id,
          'material_issue_item_id' => $item->id,
          'transaction_type' => 'material_return_undo',
          'quantity' => -(float) $item->qty_returned,
          'balance_after' => $newBalance,
          'employees_id' => $employeeId,
          'remark' => $reason,
        ]);

        $item->update(['qty_returned' => null]);
      }

      $issueRequest->update([
        'statuses_id' => $targetStatus,
        'returned_by_employees_id' => null,
        'returned_at' => null,
        'reason' => null,
      ]);
    });

    $this->logBookingAction($issueRequest->bookings_id, 'TP: Undo Return', 'In Service', $reason);

    return response()->json(['message' => 'Return undone — stock deducted again.']);
  }

  /**
   * User Action Log for the Treatment Package Information modal — reuses
   * bookingActions()'s same `actions` table read, filtered down to just
   * this request's own events (Requested/Issued/Received/Rejected/
   * Returned/etc.) rather than every unrelated booking action sharing the
   * same bookings_id. The "TP: " prefix is only an internal marker so this
   * filter can reliably tell those rows apart from unrelated booking
   * actions (a bare status word like "Issued" would be too likely to
   * collide with other actions logged against the same booking) — it's
   * stripped before the text ever reaches the page.
   */
  public function treatmentPackageActionLog($id)
  {
    $issueRequest = MaterialIssueRequest::find($id);

    if (!$issueRequest) {
      return response()->json(['message' => 'Treatment package request not found.'], 404);
    }

    $log = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->where('actions.pagename', 'booking')
      ->where('actions.pageid', $issueRequest->bookings_id)
      ->where('actions.action', 'like', 'TP: %')
      ->orderByDesc('actions.id')
      ->get(['actions.action', 'actions.reason', 'actions.time', 'actions.user_id', 'users.username as user'])
      ->map(function ($row) {
        return [
          'action' => preg_replace('/^TP:\s*/', '', $row->action),
          'reason' => $row->reason,
          'time' => $row->time,
          'user' => $row->user ?: ($row->user_id ? 'User #' . $row->user_id : 'System'),
        ];
      });

    return response()->json(['log' => $log]);
  }
}
