<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same missing-primary-key pattern as the spa-related tables fixed in
     * 2026_07_14_000004 — `statuses` is used app-wide (not spa-specific),
     * but was explicitly called out to fix too. Verified duplicate-free
     * before applying.
     */
    public function up(): void
    {
        if (!Schema::hasTable('statuses')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM statuses WHERE Field = 'id'");

        if (!$column || $column->Key === 'PRI') {
            return;
        }

        $hasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT id FROM statuses GROUP BY id HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($hasDuplicates) {
            return;
        }

        $nextId = ((int) DB::table('statuses')->max('id')) + 1;

        DB::statement("ALTER TABLE `statuses` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId);
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a keyless `id` column would
        // just reintroduce the bug this migration fixes.
    }
};
