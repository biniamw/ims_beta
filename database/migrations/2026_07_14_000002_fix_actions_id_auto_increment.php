<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `actions.id` lost its AUTO_INCREMENT at some point despite ~3,900
     * existing rows (unrelated to this feature branch) — every insert that
     * omits `id` silently gets 0 under this DB's non-strict sql_mode, so the
     * second such insert ever since has been throwing a duplicate-key error
     * (surfaced here by the newly-added Store Kiosk / Assignment logging,
     * but it would eventually have hit any other `actions` writer too).
     */
    public function up(): void
    {
        if (!Schema::hasTable('actions')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM actions WHERE Field = 'id'");

        if ($column && stripos($column->Extra, 'auto_increment') !== false) {
            return;
        }

        // MariaDB treats a stored 0 in an AUTO_INCREMENT column as "assign
        // me the next value" (like NULL), which collides with existing rows
        // the moment AUTO_INCREMENT is added — so any id=0 row left over
        // from the missing-AUTO_INCREMENT bug has to be renumbered first.
        $nextId = ((int) DB::table('actions')->max('id')) + 1;
        DB::table('actions')->where('id', 0)->update(['id' => $nextId]);

        DB::statement("ALTER TABLE `actions` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . ($nextId + 1));
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a non-auto-incrementing
        // primary key would just reintroduce the bug this migration fixes.
    }
};
