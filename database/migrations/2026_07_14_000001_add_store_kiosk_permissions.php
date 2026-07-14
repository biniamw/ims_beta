<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adds the 3 abilities the ported Store Kiosk device-admin UI checks via
     * @can('StoreKiosk-*') (spa_settings.blade.php). Uses the existing
     * spatie/laravel-permission `permissions` table + its Page column
     * (matches PermissionTableSeeder's convention) rather than spa's parallel
     * custom Permission model, since this app already runs spatie for every
     * other @can() check.
     *
     * `permissions.id` has no AUTO_INCREMENT in this database (a pre-existing
     * condition, not introduced here) — every insert must supply an explicit
     * id or MySQL silently stores 0, so the next id is computed by hand.
     */
    public function up(): void
    {
        $names = ['StoreKiosk-View', 'StoreKiosk-Add', 'StoreKiosk-Edit'];
        $nextId = (int) (DB::table('permissions')->max('id')) + 1;

        foreach ($names as $name) {
            if (DB::table('permissions')->where('name', $name)->where('guard_name', 'web')->exists()) {
                continue;
            }

            DB::table('permissions')->insert([
                'id' => $nextId++,
                'name' => $name,
                'guard_name' => 'web',
                'Page' => 'StoreKiosk',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('permissions')
            ->whereIn('name', ['StoreKiosk-View', 'StoreKiosk-Add', 'StoreKiosk-Edit'])
            ->where('guard_name', 'web')
            ->delete();
    }
};
