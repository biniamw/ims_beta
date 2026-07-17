<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * These spa/booking-related tables have an `id` column that was never
     * made the PRIMARY KEY at all (part of the wider 282-table finding —
     * see 2026_07_14_000002/000003 for the sibling bug where a PK exists
     * but lost AUTO_INCREMENT). Scoped to spa/booking only, and only tables
     * verified to have zero duplicate id values already — `bookings` and
     * `spa_rooms` both have real pre-existing duplicate-id data and are
     * deliberately excluded; fixing those needs a data decision, not a
     * schema migration.
     */
    private const TABLES = [
        'booking_services',
        'booking_time_settings',
        'spa_therapist_roles',
        'concet_spas',
        'concet_spa_questions',
        'concet_spa_questions_options',
        'concet_tablets',
        'client_concents',
        'client_concent_answers',
        'clients_modules',
        'memberships',
        'modules',
        'commision_employes',
        'commision_employe_details',
        'commission_month_settings',
        'commission_months',
        'commission_month_details',
        'employees_commistions',
        'ingredients_services',
        'ingredients_terapists',
        'range_services',
        'range_services_details',
        'terapist_services',
        'employee_skill_sets',
        'skills',
        'attendance_logs',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $column = DB::selectOne("SHOW COLUMNS FROM `{$table}` WHERE Field = 'id'");

            if (!$column || $column->Key === 'PRI') {
                continue;
            }

            $hasDuplicates = DB::selectOne(
                "SELECT COUNT(*) as c FROM (SELECT id FROM `{$table}` GROUP BY id HAVING COUNT(*) > 1) x"
            )->c > 0;

            if ($hasDuplicates) {
                // Safety net: skip rather than fail the whole migration if a
                // table turns out to have duplicate ids after all.
                continue;
            }

            $nextId = ((int) DB::table($table)->max('id')) + 1;

            DB::statement(
                "ALTER TABLE `{$table}` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId
            );
        }
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a keyless `id` column would
        // just reintroduce the bug this migration fixes.
    }
};
