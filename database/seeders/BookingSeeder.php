<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds several sample bookings dated today, covering a mix of Booking Mode
 * (Walk-in / Phone) and Direct Check-in, across Spa (Massage Service +
 * Moroccan Bath) and Salon (Barbershop + Nail), using real Client/Category/
 * Service records already in the database.
 *
 * Every row is left in "Assignment" selection mode with no therapist
 * pre-assigned (therapists_id null) — matching the app's own rule that a
 * therapist is only ever set when Selection Mode is "Request"; under
 * "Assignment" staff assign a therapist later, not at booking time.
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

        $clients = DB::table('memberships')->orderBy('id')->limit(3)->get(['id']);
        $user = DB::table('users')->orderBy('id')->first();

        if ($clients->isEmpty()) {
            $this->command?->warn('BookingSeeder: no clients found, skipping.');
            return;
        }

        $massage = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Massage');
        $moroccanBath = $this->firstServiceForCategoryName(self::SPA_GROUP, 'Moroccan Bath');
        $barbershop = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Barbershop');
        $nail = $this->firstServiceForCategoryName(self::SALON_GROUP, 'Nail');

        if (!$massage || !$moroccanBath || !$barbershop || !$nail) {
            $this->command?->warn('BookingSeeder: could not resolve Massage/Moroccan Bath/Barbershop/Nail categories or services, skipping.');
            return;
        }

        // Matches the app's own "today" (attendanceDateFromRequest() in
        // booking.php) — the server runs on UTC, so Carbon::today() alone
        // can land on the wrong calendar day whenever it's already past
        // midnight in Addis Ababa but not yet in UTC (or vice versa).
        $today = Carbon::now('Africa/Addis_Ababa')->toDateString();
        $clientIds = $clients->pluck('id')->values();

        // Each definition is one full booking: one or more service rows
        // (the first row is the parent, any further rows become child rows
        // under it — same client, additional service). No 'therapist' key —
        // every row stays unassigned (Selection Mode: Assignment).
        $bookings = [
            // Spa, Walk-in, Booked — two services for the same client.
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[0],
                'rows' => [
                    ['type' => 'spa', 'category' => $massage, 'time' => '09:00', 'mode' => 'walkin', 'direct' => false],
                    ['type' => 'spa', 'category' => $moroccanBath, 'time' => '09:30', 'mode' => 'walkin', 'direct' => false],
                ],
            ],
            // Spa, Phone, Booked — single service, different client/time.
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[1] ?? $clientIds[0],
                'rows' => [
                    ['type' => 'spa', 'category' => $massage, 'time' => '11:00', 'mode' => 'phone', 'direct' => false],
                ],
            ],
            // Salon, Walk-in, Booked — two services for the same client.
            [
                'statuses_id' => 16,
                'booking_status_label' => null,
                'client_id' => $clientIds[2] ?? $clientIds[0],
                'rows' => [
                    ['type' => 'salon', 'category' => $barbershop, 'time' => '10:00', 'mode' => 'walkin', 'direct' => false],
                    ['type' => 'salon', 'category' => $nail, 'time' => '10:30', 'mode' => 'walkin', 'direct' => false],
                ],
            ],
            // Salon, Direct Check-in, Checked In.
            [
                'statuses_id' => 17,
                'booking_status_label' => 'Checked In',
                'client_id' => $clientIds[0],
                'rows' => [
                    ['type' => 'salon', 'category' => $nail, 'time' => '13:00', 'mode' => 'walkin', 'direct' => true],
                ],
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

        $parentServiceRowId = null;

        foreach ($definition['rows'] as $index => $row) {
            $isChild = $index > 0;

            $serviceRowId = DB::table('booking_services')->insertGetId([
                'bookings_id' => $bookingId,
                'booking_type' => $row['type'],
                'booking_mode' => $row['mode'],
                'direct_booking' => $row['direct'] ? 1 : 0,
                'clients_id' => $definition['client_id'],
                'parent_booking_services_id' => $isChild ? $parentServiceRowId : null,
                'categories_id' => $row['category']->category_id,
                'services_id' => $row['category']->service_id,
                'selection_mode' => 'assignment',
                'therapists_id' => null,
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

        $this->command?->info("Seeded booking {$bookingCode} for {$bookingDate} (id {$bookingId}).");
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
