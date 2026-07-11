<?php

namespace App\Http\Controllers\Booking;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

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

    $catagories_spa = DB::table('categories')
      ->where('categories.categories_id', 54)
      ->get();
    $catagories_salon = DB::table('categories')
      ->where('categories.categories_id', 53)
      ->get();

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
    $attendanceDate = $this->attendanceDateFromRequest(request());
    $spa_employess = $this->assignmentEmployeesByType(54, $attendanceDate);
    $salon_employess = $this->assignmentEmployeesByType(53, $attendanceDate);

    $bookingEvents = $this->booking_events();
    $bookingAdd = $this->booking_add();
    $bookingGrid = $bookingAdd
      ->filter(fn($item) => !empty($item['time_key']) && !empty($item['categories_id']))
      ->groupBy(function ($item) {
        return $item['time_key'] . '_' . $item['categories_id'];
      });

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
      ->filter(fn($item) => !empty($item['categories_id']) && in_array((int) ($item['status_id'] ?? 0), [16, 17], true))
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

    $bookingTimeSetting = $this->getBookingTimeSetting();
    $timeline = $this->buildBookingTimeline($bookingTimeSetting, (int) $bookingTimeSetting->segment_minutes);
    $timelineFullTime = $this->buildBookingTimeline($bookingTimeSetting, 60);

    return view('booking.booking', [
      'host' => $host,
      'catagories_spa' => $catagories_spa,
      'catagories_salon' => $catagories_salon,
      'employees' => $employees,
      'spa_employess' => $spa_employess,
      'salon_employess' => $salon_employess,
      'clients' => $clients,
      'services' => $services,
      'bookingEvents' => $bookingEvents,
      'bookingAdd' => $bookingAdd,
      'bookingGrid' => $bookingGrid,
      'roomAvailabilityByCategory' => $roomAvailabilityByCategory,
      'therapistAvailabilityByCategory' => $therapistAvailabilityByCategory,
      'confirmedBookingsByCategoryDate' => $confirmedBookingsByCategoryDate,
      'countries' => $countries,
      'regions' => $regions,
      'timeline' => $timeline,
      'timelineFullTime' => $timelineFullTime,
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
            'Auto-cancelled: booking not checked in within ' . $dailyMinutes . ' minutes after its scheduled time.'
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
          'Auto-cancelled: booking date has passed without check-in.'
        );
      }
    }
  }

  /**
   * Build a list of selectable time slots stepping by $stepMinutes across the
   * configured booking window, formatted per the admin's time-format setting.
   */
  private function buildBookingTimeline($setting, int $stepMinutes): array
  {
    $timeline = [];
    $stepMinutes = max(5, $stepMinutes);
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
      'status_id' => ['required', 'integer', 'in:16,17,26'],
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
    $isUndoToBooked =
      $targetStatusId === 16 &&
      (($currentStatusId === 17 && in_array($currentStatusLabel, ['', 'confirmed', 'checked in'], true)) ||
        ($currentStatusId === 26 && in_array($currentStatusLabel, ['', 'cancelled'], true)));

    if ($currentStatusId === 16 && !in_array($targetStatusId, [17, 26], true)) {
      return response()->json(
        [
          'message' => 'Booked appointments can only be checked in or cancelled.',
        ],
        422
      );
    }

    if (in_array($currentStatusId, [17, 26], true) && !$isUndoToBooked && !$isConfirmedToCheckedIn) {
      return response()->json(
        [
          'message' => 'Only undo is allowed for this booking status.',
        ],
        422
      );
    }

    if (!in_array($currentStatusId, [16, 17, 26], true)) {
      return response()->json(
        [
          'message' => 'This booking status cannot be updated from this action.',
        ],
        422
      );
    }

    $status = DB::table('statuses')
      ->where('id', $validated['status_id'])
      ->first();

    if (!$status) {
      return response()->json(
        [
          'message' => 'Status not found.',
        ],
        422
      );
    }

    $isCancel = $targetStatusId === 26;
    $isUndo = $targetStatusId === 16;
    $statusLabel = $isUndo ? 'Booked' : ($isCancel ? 'Cancelled' : $validated['status_label'] ?? $status->StatusName);

    if ($isCancel && trim($validated['cancel_reason'] ?? '') === '') {
      return response()->json(
        [
          'message' => 'Cancel reason is required.',
        ],
        422
      );
    }

    if ($isUndo && trim($validated['undo_reason'] ?? '') === '') {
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

    $confirmationMethodLabels = [
      'in_person' => 'in person',
      'phone' => 'by phone',
      'sms' => 'by SMS',
    ];
    $confirmationMethod = $validated['confirmation_method'] ?? null;
    $confirmationReason = $confirmationMethod
      ? ' Confirmation method: ' . $confirmationMethodLabels[$confirmationMethod] . '.'
      : '';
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
      ? 'Booking status returned to booked from booking information actions. Reason: ' . $undoReason
      : ($isCancel
        ? 'Booking cancelled from booking information actions. Reason: ' . $cancelReason
        : ($statusLabel === 'Confirmed'
            ? 'Booking confirmed from booking information actions.'
            : 'Booking checked in from booking information actions.') . $confirmationReason);

    $this->applyBookingStatusChange($relatedBookingIds, $targetStatusId, $statusLabel, $logAction, $logReason);

    return response()->json([
      'message' => $isUndo
        ? 'Booking status returned to booked.'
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

    if (!in_array((int) $serviceRow->statuses_id, [16, 17], true)) {
      return response()->json(
        [
          'message' => 'Only booked or checked-in appointments can be moved.',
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
      'Moved service to ' . ($categoryName ?: 'selected category') . ' at ' . $serviceTime->format('g:i A')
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

    $query = DB::table('booking_services')
      ->join('bookings', 'booking_services.bookings_id', '=', 'bookings.id')
      ->leftJoin('memberships', 'booking_services.clients_id', '=', 'memberships.id')
      ->leftJoin('categories', 'booking_services.categories_id', '=', 'categories.id')
      ->leftJoin('services', 'booking_services.services_id', '=', 'services.id')
      ->leftJoin('employees', 'booking_services.therapists_id', '=', 'employees.id')
      ->leftJoin('statuses', 'bookings.statuses_id', '=', 'statuses.id')
      ->select(
        'booking_services.id',
        'booking_services.bookings_id',
        'booking_services.clients_id',
        'booking_services.parent_booking_services_id',
        'booking_services.booking_type',
        'booking_services.booking_mode',
        $directBookingSelect,
        $isFullTimeSelect,
        'booking_services.categories_id',
        'booking_services.services_id',
        'booking_services.selection_mode',
        'booking_services.therapists_id',
        'booking_services.service_time',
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
        $timeKey = $row->service_time ? Carbon::parse($row->service_time)->format('H:i') : null;
        $isFullTime = (bool) $row->is_full_time;

        $bookingClientCount = (int) ($row->booking_client_count ?: 1);
        $plannedClientCount = $row->booking_type === 'salon'
          ? $row->planned_client_count_salon
          : $row->planned_client_count_spa;
        $displayClientCount = ((int) $row->statuses_id === 16 && $plannedClientCount !== null)
          ? (int) $plannedClientCount
          : $bookingClientCount;

        return [
          'id' => $row->id,
          'booking_id' => $row->bookings_id,
          'booking_code' => $row->booking_code,
          'status_id' => $row->statuses_id,
          'status_name' => $row->status_name,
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
        ];
      })
      ->values();
  }

  public function store(Request $request)
  {
    $this->autoCancelStaleBookings();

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
      $segmentMinutes = max(5, (int) $bookingTimeSetting->segment_minutes);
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

          if ($isFullTime) {
            if ($serviceTime->minute !== 0) {
              $validator
                ->errors()
                ->add("items.$index.service_time", 'Full Time service time must be on the hour.');
            }
          } elseif ($bookingStart->diffInMinutes($serviceTime, false) % $segmentMinutes !== 0) {
            $validator
              ->errors()
              ->add(
                "items.$index.service_time",
                'Service time must match the configured ' . $segmentMinutes . '-minute segment.'
              );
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

      $clientTimeSlotKeys = [];

      foreach ($items as $index => $item) {
        $withoutService = filter_var($item['without_service'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (
          $withoutService ||
          empty($item['booking_type']) ||
          empty($item['client_id']) ||
          empty($item['service_time'])
        ) {
          continue;
        }

        $duplicateKey = implode('|', [
          $item['client_id'],
          $item['service_time'],
        ]);

        if (array_key_exists($duplicateKey, $clientTimeSlotKeys)) {
          $validator
            ->errors()
            ->add("items.$index.service_time", 'The same client cannot be booked at the same time.');
          $validator
            ->errors()
            ->add("items.{$clientTimeSlotKeys[$duplicateKey]}.service_time", 'The same client cannot be booked at the same time.');
        } else {
          $clientTimeSlotKeys[$duplicateKey] = $index;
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
            ->whereIn('bookings.statuses_id', [16, 17])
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

        if (!in_array((int) $booking->statuses_id, [16, 17], true)) {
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
          $isCheckIn
            ? 'Booking checked in from booking information actions'
            : ($isReschedule
              ? 'Booking rescheduled and reset to Booked'
              : ($hasDirectBooking
                ? 'Booking edited and checked in from direct booking'
                : 'Booking edited from booking information actions'))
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
          $hasDirectBooking
            ? 'Booking created and checked in from direct booking'
            : 'Booking created from booking add form'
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
}
