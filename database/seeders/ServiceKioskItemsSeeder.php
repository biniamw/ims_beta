<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Demo/test data only — Kiosk Items (service_kiosk_items) starts empty for
 * every service by design (see the migration that split it out of
 * ingredients_services/ingredients_terapists), since there's no reliable
 * existing source to seed real item lists from. This just gives every
 * service a plausible starter list (1-3 existing regitems, random-ish qty/
 * cost) so the feature isn't empty everywhere while testing.
 *
 * Idempotent per service: a service that already has any service_kiosk_items
 * rows is left alone, so re-running this only fills in ones still empty
 * (e.g. after a fresh service was added) rather than piling up duplicates.
 *
 * Run with: php artisan db:seed --class=ServiceKioskItemsSeeder
 */
class ServiceKioskItemsSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('service_kiosk_items') || !Schema::hasTable('services') || !Schema::hasTable('regitems')) {
            return;
        }

        $regitems = DB::table('regitems')
            ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
            ->select('regitems.id', 'regitems.averageCost', 'regitems.RetailerPrice', 'uoms.Name as uom_name')
            ->get();

        if ($regitems->isEmpty()) {
            optional($this->command)->warn('ServiceKioskItemsSeeder: no regitems found, skipping.');
            return;
        }

        $user = DB::table('users')->orderBy('id')->first();
        $services = DB::table('services')->select('id')->get();
        $alreadySeeded = DB::table('service_kiosk_items')->distinct()->pluck('services_id')->all();
        $now = now();
        $seededCount = 0;

        foreach ($services as $service) {
            if (in_array($service->id, $alreadySeeded, true)) {
                continue;
            }

            $itemCount = random_int(1, 3);
            $picks = $regitems->random(min($itemCount, $regitems->count()));
            $picks = $picks instanceof \Illuminate\Support\Collection ? $picks : collect([$picks]);

            foreach ($picks as $index => $regitem) {
                $qty = random_int(1, 3);
                $unitCost = (float) ($regitem->averageCost ?: $regitem->RetailerPrice ?: random_int(5, 50));

                DB::table('service_kiosk_items')->insert([
                    'services_id' => $service->id,
                    'regitems_id' => $regitem->id,
                    'qty' => $qty,
                    'unit_cost' => (int) round($unitCost),
                    'total_cost' => (int) round($qty * $unitCost),
                    'units' => $regitem->uom_name,
                    // First item issuable to the therapist, any extras
                    // marked as internal mixing components — just so both
                    // states show up in the demo data, not a real rule.
                    'is_issuable_to_therapist' => $index === 0 ? 1 : 0,
                    'statuses_id' => 9,
                    'users_id' => $user->id ?? null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $seededCount++;
        }

        optional($this->command)->info("ServiceKioskItemsSeeder: seeded kiosk items for {$seededCount} service(s).");
    }
}
