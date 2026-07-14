<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same root cause as the `actions` fix (2026_07_14_000002): these tables'
     * `id` is a real PRIMARY KEY but lost AUTO_INCREMENT at some point, so
     * any insert that omits `id` silently gets 0 under this DB's non-strict
     * sql_mode — fine for exactly one such row, then a duplicate-key crash
     * on the next. Found via an information_schema sweep (PRI + integer +
     * no auto_increment) rather than by symptom, since only `actions` had
     * actually been hit yet.
     */
    private const TABLES = [
        'adjustmentdetails',
        'adjustments',
        'afmembers',
        'appconsolidates',
        'applications',
        'appmembers',
        'appointment_case',
        'approved_employee_commission_snapshots',
        'appservices',
        'apptrainers',
        'attendances',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $column = DB::selectOne("SHOW COLUMNS FROM `{$table}` WHERE Field = 'id'");

            if (!$column || stripos($column->Extra, 'auto_increment') !== false) {
                continue;
            }

            // MariaDB treats a stored 0 in an AUTO_INCREMENT column as
            // "assign me the next value" (like NULL), which collides with
            // existing rows the moment AUTO_INCREMENT is added.
            $nextId = ((int) DB::table($table)->max('id')) + 1;
            DB::table($table)->where('id', 0)->update(['id' => $nextId]);

            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . ($nextId + 1));
        }
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a non-auto-incrementing
        // primary key would just reintroduce the bug this migration fixes.
    }
};
