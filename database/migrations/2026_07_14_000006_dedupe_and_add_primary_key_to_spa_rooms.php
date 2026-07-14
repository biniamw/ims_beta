<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `spa_rooms` had no PRIMARY KEY at all, and — unlike the other
     * spa-related tables fixed in 2026_07_14_000004 — actually had 7 rooms
     * duplicated under the same id: an incomplete 2026-06-29 seed batch (no
     * room_code) and a complete 2026-07-14 re-seed (room codes, allowed
     * categories, amenity flags). Nothing else in the schema references
     * spa_rooms by id, so for each duplicated id the older/incomplete row
     * is dropped and the newer one kept before the key is added.
     */
    public function up(): void
    {
        if (!Schema::hasTable('spa_rooms')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM spa_rooms WHERE Field = 'id'");

        if (!$column || $column->Key === 'PRI') {
            return;
        }

        $dupIds = DB::table('spa_rooms')->select('id')->groupBy('id')->havingRaw('COUNT(*) > 1')->pluck('id');

        foreach ($dupIds as $id) {
            $rows = DB::table('spa_rooms')->where('id', $id)->orderByDesc('created_at')->orderByDesc('updated_at')->get();
            // Keep the most recently created/updated row for this id, drop the rest.
            $rows->skip(1)->each(function ($row) {
                DB::table('spa_rooms')
                    ->where('id', $row->id)
                    ->where('created_at', $row->created_at)
                    ->limit(1)
                    ->delete();
            });
        }

        $stillHasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT id FROM spa_rooms GROUP BY id HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($stillHasDuplicates) {
            // Leave it for manual review rather than adding a key that will fail.
            return;
        }

        $nextId = ((int) DB::table('spa_rooms')->max('id')) + 1;

        DB::statement("ALTER TABLE `spa_rooms` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId);
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to a keyless `id` column (and
        // undoing the de-dupe) would just reintroduce the bug this fixes.
    }
};
