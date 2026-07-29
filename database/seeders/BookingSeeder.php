<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds several sample bookings dated today, covering a mix of Booking Mode
 * (Walk-in / Phone) and Direct Check-in, across Spa (Massage, Moroccan Bath,
 * Weyiba Tis, VIP, Facial, Wax) and Salon (Barbershop, Nail, Hair Salon,
 * Makeup, Braids), using real Client/Category/Service records already in
 * the database. Most of the extra category coverage is seeded as Checked
 * In, so the Client Assignment table (and its Type/Category filters) and
 * Therapist Timing have more than just the original Massage/Moroccan
 * Bath/Barbershop/Nail rows to show.
 *
 * Most rows are left in "Assignment" selection mode with no therapist
 * pre-assigned (therapists_id null) — matching the app's own rule that a
 * therapist is only ever set when Selection Mode is "Request"; under
 * "Assignment" staff assign a therapist later, not at booking time. A
 * handful of rows are marked 'selection' => 'request' instead, each
 * resolved to a real active therapist skilled in that row's category, so
 * Request-mode data (the Client Assignment Status filter, and the "R"/"A"
 * per-service letter codes on Therapist Timing) has something to show too.
 *
 * Meant to be run on demand whenever fresh test bookings are needed — every
 * run creates brand-new bookings with today's date, it is not idempotent.
 *
 * Run with: php artisan db:seed --class=BookingSeeder
 */
class BookingSeeder extends Seeder
{
    /** categories_id group id: 54 = Spa, 53 = Salon */
    private const SPA_GROUP = 54;
    private const SALON_GROUP = 53;

    public function run(): void
    {
        if (!Schema::hasTable('bookings') || !Schema::hasTable('booking_services')) {
            return;
        }

        $clients = DB::table('memberships')->orderBy('id')->limit(8)->get(['id']);
        $user = DB::table('users')->orderBy('id')->first();

        if ($clients->isEmpty()) {
            optional($this->command)->warn('BookingSeeder: no clients found, skipping.');
            return;
        }

        $massage = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Massage');
        $moroccanBath = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Moroccan Bath');
        $barbershop = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Barbershop');
        $nail = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Nail');

        if (!$massage || !$moroccanBath || !$barbershop || !$nail) {
            optional($this->command)->warn('BookingSeeder: could not resolve Massage/Moroccan Bath/Barbershop/Nail categories or services, skipping.');
            return;
        }

        // Extra Checked In coverage across the rest of the Spa/Salon
        // category lineup — each resolved defensively since not every
        // category is guaranteed to have a service configured (e.g. "Steam
        // and Sauna" currently has none), and a missing one should just
        // drop that one booking, not abort the whole seeder.
        $weyibaTis = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Weyiba Tis');
        $vip = $this->firstServiceForCategoryName(self::SPA_GROUP, 'VIP');
        $facial = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Facial');
        $wax = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Wax');
        $hairSalon = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Hair Salon');
        $makeup = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Makeup');
        $braids = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Braids');

        // Matches the app's own "today" (attendanceDateFromRequest() in
        // booking.php) — the server runs on UTC, so Carbon::today() alone
        // can land on the wrong calendar day whenever it's already past
        // midnight in Addis Ababa but not yet in UTC (or vice versa).
        $today = Carbon::now('Africa/Addis_Ababa')->toDateString();
        $clientIds = $clients->pluck('id')->values();
        $clientCount = $clientIds->count();
        $pickClient = fn (int $n) => $clientIds[$n % $clientCount];

        // Five independent client "slots" on one booking (a walk-in group),
        // each its own top-level row rather than a child/additional-service
        // row of another client — for testing Assign/Assignment
        // Information/Client Assignment rendering when a single booking
        // covers several clients at once, not just one. Capped to however
        // many real clients actually exist so a client is never forced into
        // two slots of the same booking.
        //
        // Staggered 'segment_minutes' apart (the system's own configured
        // booking-slot granularity, booking_time_settings.segment_minutes —
        // 30 minutes if that setting row is missing) starting at 13:00,
        // rather than all five sharing one identical time: one station/
        // therapist can't actually take five Nail clients at the same
        // instant, and identical times also collapse the group into a
        // single Therapist Timing column instead of testing five.
        $groupSlotStepMinutes = (int) (DB::table('booking_time_settings')->value('segment_minutes') ?: 30);
        $groupSlotStart = Carbon::parse('13:00');
        $groupBookingRows = [];
        for ($i = 0; $i < min(5, $clientCount); $i++) {
            $groupBookingRows[] = [
                'type' => 'salon',
                'category' => $nail,
                'time' => $groupSlotStart->copy()->addMinutes($i * $groupSlotStepMinutes)->format('H:i'),
                'mode' => 'walkin',
                'direct' => true,
                'client_id' => $pickClient($i),
            ];
        }
        // Last slot asks for a specific therapist, so the group booking also
        // covers a Request-mode row mixed in with Assignment-mode ones.
        if (count($groupBookingRows) > 1) {
            $groupBookingRows[count($groupBookingRows) - 1]['selection'] = 'request';
        }

        // Each definition is one full booking: one or more service rows
        // (the first row is the parent, any further rows become child rows
        // under it — same client, additional service). No 'therapist' key —
        // every row stays unassigned (Selection Mode: Assignment).
        $bookings = [
            // Spa, Walk-in, Booked — two services for the same client;
            // the Moroccan Bath one is Request mode (client asked for a
            // specific therapist at booking time).
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[0],
                'rows' => [
                    ['type' => 'spa', 'category' => $massage, 'time' => '09:00', 'mode' => 'walkin', 'direct' => false],
                    ['type' => 'spa', 'category' => $moroccanBath, 'time' => '09:30', 'mode' => 'walkin', 'direct' => false, 'selection' => 'request'],
                ],
            ],
            // Spa, Phone, Booked — single service, different client/time, Request mode.
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[1] ?? $clientIds[0],
                'rows' => [
                    ['type' => 'spa', 'category' => $massage, 'time' => '11:00', 'mode' => 'phone', 'direct' => false, 'selection' => 'request'],
                ],
            ],
            // Salon, Walk-in, Booked — two services for the same client;
            // the Nail one is Request mode.
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[2] ?? $clientIds[0],
                'rows' => [
                    ['type' => 'salon', 'category' => $barbershop, 'time' => '10:00', 'mode' => 'walkin', 'direct' => false],
                    ['type' => 'salon', 'category' => $nail, 'time' => '10:30', 'mode' => 'walkin', 'direct' => false, 'selection' => 'request'],
                ],
            ],
            // Salon, Direct Check-in, Checked In — group booking, five
            // clients (see $groupBookingRows above).
            [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(0),
                'rows' => $groupBookingRows,
            ],
            // Spa, Direct Check-in, Checked In.
            [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $clientIds[1] ?? $clientIds[0],
                'rows' => [
                    ['type' => 'spa', 'category' => $massage, 'time' => '15:00', 'mode' => 'walkin', 'direct' => true],
                ],
            ],
        ];

        // More Checked In coverage across the rest of the Spa/Salon
        // category lineup, so the Client Assignment table, its filters, and
        // Therapist Timing all have more than just Massage/Moroccan Bath/
        // Barbershop/Nail to show. Each entry only gets added if its
        // category actually resolved to a service above.
        $moreCheckedIn = [
            $weyibaTis ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(3),
                'rows' => [
                    ['type' => 'spa', 'category' => $weyibaTis, 'time' => '09:15', 'mode' => 'walkin', 'direct' => false, 'selection' => 'request'],
                ],
            ] : null,
            ($vip && $facial) ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(4),
                'rows' => [
                    ['type' => 'spa', 'category' => $vip, 'time' => '14:00', 'mode' => 'phone', 'direct' => false, 'selection' => 'request'],
                    ['type' => 'spa', 'category' => $facial, 'time' => '14:30', 'mode' => 'phone', 'direct' => false],
                ],
            ] : null,
            $wax ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(5),
                'rows' => [
                    ['type' => 'spa', 'category' => $wax, 'time' => '16:00', 'mode' => 'walkin', 'direct' => true],
                ],
            ] : null,
            $hairSalon ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(6),
                'rows' => [
                    ['type' => 'salon', 'category' => $hairSalon, 'time' => '11:30', 'mode' => 'walkin', 'direct' => false, 'selection' => 'request'],
                ],
            ] : null,
            $makeup ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(7),
                'rows' => [
                    ['type' => 'salon', 'category' => $makeup, 'time' => '12:30', 'mode' => 'phone', 'direct' => false],
                ],
            ] : null,
            $braids ? [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $pickClient(8),
                'rows' => [
                    ['type' => 'salon', 'category' => $braids, 'time' => '17:00', 'mode' => 'walkin', 'direct' => true, 'selection' => 'request'],
                ],
            ] : null,
        ];

        $bookings = array_merge($bookings, array_values(array_filter($moreCheckedIn)));

        foreach ($bookings as $definition) {
            $this->seedOneBooking($definition, $today, $user->id ?? null);
        }
    }

    private function seedOneBooking(array $definition, string $bookingDate, ?int $userId): void
    {
        $nextId = ((int) DB::table('bookings')->max('id')) + 1;
        $bookingCode = config('dn_constants.booking_code_prefix', 'BKG')
            . str_pad((string) $nextId, 6, '0', STR_PAD_LEFT)
            . '/' . config('dn_constants.curr_fiscal_year_code');

        $now = now();
        $spaCount = collect($definition['rows'])->where('type', 'spa')->count();
        $salonCount = collect($definition['rows'])->where('type', 'salon')->count();

        $bookingData = [
            'booking_code' => $bookingCode,
            'statuses_id' => $definition['statuses_id'],
            'booking_date' => $bookingDate,
            'remark' => 'Seeded sample booking',
            'users_id' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (Schema::hasColumn('bookings', 'booking_status_label') && $definition['booking_status_label']) {
            $bookingData['booking_status_label'] = $definition['booking_status_label'];
        }

        if (Schema::hasColumn('bookings', 'planned_client_count_spa')) {
            $bookingData['planned_client_count_spa'] = $spaCount > 0 ? 1 : null;
        }

        if (Schema::hasColumn('bookings', 'planned_client_count_salon')) {
            $bookingData['planned_client_count_salon'] = $salonCount > 0 ? 1 : null;
        }

        $bookingId = DB::table('bookings')->insertGetId($bookingData);

        // Assignment's "Check-in Time" column is sourced from
        // actions.pagename='booking'+status='Checked In' rows (see
        // assignmentCustomersQuery()'s $checkInLog), not a bookings column
        // — a Checked In seed row needs the matching log entry too, or the
        // Assignment tab shows "N/A" for its check-in time despite the
        // booking genuinely being Checked In (this is what real Direct
        // Check-in bookings get from store()'s own logBookingAction call).
        if ((int) $definition['statuses_id'] === 17 && Schema::hasTable('actions')) {
            $isDirectCheckIn = collect($definition['rows'])->contains(fn ($row) => !empty($row['direct']));

            DB::table('actions')->insert([
                'user_id' => $userId,
                'pageid' => $bookingId,
                'pagename' => 'booking',
                'action' => $isDirectCheckIn ? 'Created Booking' : 'Checked In Booking',
                'status' => 'Checked In',
                'reason' => $isDirectCheckIn
                    ? 'Booking created and checked in from direct booking'
                    : 'Booking checked in from booking information actions',
                'time' => $now->format('Y-m-d @ g:i:s A'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $parentServiceRowId = null;

        foreach ($definition['rows'] as $index => $row) {
            // A row with its own 'client_id' is a different client
            // entirely — an independent top-level slot on this booking
            // (a walk-in group), not a child/additional-service row of
            // whichever client came before it.
            $isChild = $index > 0 && !array_key_exists('client_id', $row);
            $rowClientId = $row['client_id'] ?? $definition['client_id'];

            // 'selection' => 'request' rows get a real active therapist
            // resolved from that category's skill set; if none is
            // configured, fall back to Assignment/unassigned rather than
            // leaving a Request row with no therapist (which the app
            // itself never does — see assignTherapistToBookingService()'s
            // "Request" vs "Assignment" rule in the class docblock above).
            $selectionMode = $row['selection'] ?? 'assignment';
            $therapistId = null;

            if ($selectionMode === 'request') {
                $therapistId = $this->firstActiveTherapistForCategory($row['category']->category_id);

                if (!$therapistId) {
                    $selectionMode = 'assignment';
                }
            }

            $serviceRowId = DB::table('booking_services')->insertGetId([
                'bookings_id' => $bookingId,
                'booking_type' => $row['type'],
                'booking_mode' => $row['mode'],
                'direct_booking' => $row['direct'] ? 1 : 0,
                'clients_id' => $rowClientId,
                'parent_booking_services_id' => $isChild ? $parentServiceRowId : null,
                'categories_id' => $row['category']->category_id,
                'services_id' => $row['category']->service_id,
                'selection_mode' => $selectionMode,
                'therapists_id' => $therapistId,
                'service_time' => $row['time'],
                'is_marked_for_booking' => $isChild ? 0 : 1,
                'without_service' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if (!$isChild) {
                $parentServiceRowId = $serviceRowId;
            }
        }

        optional($this->command)->info("Seeded booking {$bookingCode} for {$bookingDate} (id {$bookingId}).");
    }

    /**
     * Resolves a real active employee skilled in the given category, for
     * 'selection' => 'request' rows (Request mode always has a therapist
     * set at booking time — deterministic pick by lowest employee id, not
     * random, so re-running the seeder is easy to reason about).
     */
    private function firstActiveTherapistForCategory(int $categoryId): ?int
    {
        return DB::table('employee_skill_sets')
            ->join('employees', 'employees.id', '=', 'employee_skill_sets.employees_id')
            ->where('employee_skill_sets.categories_id', $categoryId)
            ->where('employees.Status', 'Active')
            ->orderBy('employees.id')
            ->value('employees.id');
    }

    /**
     * Finds the first category within the given group (54=Spa, 53=Salon)
     * whose name contains $nameContains, plus the first service tied to it.
     * Returns null if either can't be resolved.
     */
    private function firstServiceForCategoryName(int $categoryGroupId, string $nameContains): ?object
    {
        $category = DB::table('categories')
            ->where('categories_id', $categoryGroupId)
            ->where('Name', 'like', "%{$nameContains}%")
            ->orderBy('id')
            ->first();

        if (!$category) {
            return null;
        }

        $service = DB::table('services')
            ->where('categories_id', $category->id)
            ->orderBy('id')
            ->first();

        if (!$service) {
            return null;
        }

        return (object) [
            'category_id' => $category->id,
            'service_id' => $service->id,
        ];
    }
}
