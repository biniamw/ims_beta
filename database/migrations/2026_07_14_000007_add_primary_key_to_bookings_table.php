<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `bookings` had no PRIMARY KEY on `id` at all — same pattern as the
     * other spa-related tables in 2026_07_14_000004, but excluded from that
     * migration because a real duplicate id existed at the time (two
     * distinct bookings both stored as id=5, neither referenced by any
     * booking_services/material_issue_requests row, so it looked like a
     * lingering data issue rather than something to silently resolve).
     * Re-checked here: skips if duplicates still exist so this never fails
     * or corrupts data outright.
     */
    public function up(): void
    {
        if (!Schema::hasTable('bookings')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM bookings WHERE Field = 'id'");

        if (!$column || $column->Key === 'PRI') {
            return;
        }

        $hasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT id FROM bookings GROUP BY id HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($hasDuplicates) {
            return;
        }

        $nextId = ((int) DB::table('bookings')->max('id')) + 1;

        DB::statement("ALTER TABLE `bookings` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId);
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a keyless `id` column would
        // just reintroduce the bug this migration fixes.
    }
};
