<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A sibling `erp` database on this same MySQL server still has correct
     * PRIMARY KEY / UNIQUE constraints for tables that also exist here in
     * `erpeth` (which lost them the same way `actions`/`bookings`/etc. did).
     * Cross-referenced there to confirm exactly what each of these tables
     * is missing, rather than guessing. `users`, `permissions`, and `roles`
     * are deliberately excluded from this pass.
     */
    private const PRIMARY_KEY_ONLY = [
        'branches', 'country', 'devices', 'employees', 'overtimes',
        'regions', 'services', 'terms_and_condtions', 'uoms',
        // regitems: erp also has UNIQUE(Code)/UNIQUE(Name), but this table
        // has 93 duplicate Code values and 106 duplicate Name values here
        // — real data conflicts, not something to auto-resolve. PK only.
        'regitems',
    ];

    private const PRIMARY_KEY_PLUS_UNIQUE = [
        'categories' => 'Name',
        'failed_jobs' => 'uuid',
        'personal_access_tokens' => 'token',
    ];

    public function up(): void
    {
        $this->fixMigrationsTable();

        foreach (self::PRIMARY_KEY_ONLY as $table) {
            $this->addPrimaryKeyOnly($table);
        }

        foreach (self::PRIMARY_KEY_PLUS_UNIQUE as $table => $uniqueColumn) {
            $this->addPrimaryKeyOnly($table);
            $this->addUniqueIfClean($table, $uniqueColumn);
        }
    }

    private function addPrimaryKeyOnly(string $table): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM `{$table}` WHERE Field = 'id'");

        if (!$column || $column->Key === 'PRI') {
            return;
        }

        $hasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT id FROM `{$table}` GROUP BY id HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($hasDuplicates) {
            return;
        }

        $nextId = ((int) DB::table($table)->max('id')) + 1;

        DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId);
    }

    private function addUniqueIfClean(string $table, string $column): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
            return;
        }

        $indexExists = DB::selectOne(
            "SELECT COUNT(*) as c FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND NON_UNIQUE = 0",
            [$table, $column]
        )->c > 0;

        if ($indexExists) {
            return;
        }

        $hasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT `{$column}` FROM `{$table}` WHERE `{$column}` IS NOT NULL GROUP BY `{$column}` HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($hasDuplicates) {
            return;
        }

        DB::statement("ALTER TABLE `{$table}` ADD UNIQUE (`{$column}`)");
    }

    /**
     * `migrations.id` has no AUTO_INCREMENT either, so every migration run
     * against this database (before this fix) inserted its tracking row
     * with id=0 — 35 rows currently share it, distinguishable only by
     * `batch`. Renumbered in batch order (their actual run order) before
     * the key is added; `batch` itself is untouched so rollback grouping
     * still works exactly as before.
     */
    private function fixMigrationsTable(): void
    {
        if (!Schema::hasTable('migrations')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM migrations WHERE Field = 'id'");

        if (!$column || $column->Key === 'PRI') {
            return;
        }

        $dupIds = DB::table('migrations')->select('id')->groupBy('id')->havingRaw('COUNT(*) > 1')->pluck('id');

        if ($dupIds->isNotEmpty()) {
            // `migration` is a name that Laravel only ever logs once, so it
            // safely disambiguates rows that currently share the same id —
            // renumber every affected row (not just all-but-one) to a fresh
            // sequential id in actual run order (batch, then name).
            $rows = DB::table('migrations')
                ->whereIn('id', $dupIds)
                ->orderBy('batch')
                ->orderBy('migration')
                ->get();

            $nextId = ((int) DB::table('migrations')->max('id')) + 1;
            foreach ($rows as $row) {
                DB::table('migrations')
                    ->where('migration', $row->migration)
                    ->update(['id' => $nextId]);
                $nextId++;
            }
        }

        $stillHasDuplicates = DB::selectOne(
            "SELECT COUNT(*) as c FROM (SELECT id FROM migrations GROUP BY id HAVING COUNT(*) > 1) x"
        )->c > 0;

        if ($stillHasDuplicates) {
            return;
        }

        $nextId = ((int) DB::table('migrations')->max('id')) + 1;

        DB::statement("ALTER TABLE `migrations` ADD PRIMARY KEY (`id`), MODIFY `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = " . $nextId);
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to keyless columns would just
        // reintroduce the bugs this migration fixes.
    }
};
