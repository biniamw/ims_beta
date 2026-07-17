<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `erp.actions.user_id` is nullable (system/kiosk-triggered log entries
     * have no Laravel-authenticated user); `erpeth.actions.user_id` was
     * NOT NULL, another schema drift like the missing AUTO_INCREMENT fixes
     * above. StoreKioskController's approve()/reject() intentionally log
     * with a null user_id for kiosk actions (the officer's identity is
     * already embedded in the reason text) — matching erp's schema here
     * instead of fabricating a fake user id.
     */
    public function up(): void
    {
        if (!Schema::hasTable('actions') || !Schema::hasColumn('actions', 'user_id')) {
            return;
        }

        $column = DB::selectOne("SHOW COLUMNS FROM actions WHERE Field = 'user_id'");

        if ($column && $column->Null === 'YES') {
            return;
        }

        DB::statement('ALTER TABLE `actions` MODIFY `user_id` BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        // Intentionally a no-op: reverting to NOT NULL would just
        // reintroduce the bug this migration fixes.
    }
};
