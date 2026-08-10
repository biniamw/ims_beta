<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-item return tracking for the Treatment Package page's own Return
 * modal — a request can be partially returned (some items/quantities
 * physically came back, not necessarily the full issued amount), so this
 * needs its own column per line rather than inferring it from the request-
 * level RETURNED status alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('material_issue_items') && !Schema::hasColumn('material_issue_items', 'qty_returned')) {
            Schema::table('material_issue_items', function (Blueprint $table) {
                $table->decimal('qty_returned', 12, 3)->nullable()->after('qty_issued');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('material_issue_items') && Schema::hasColumn('material_issue_items', 'qty_returned')) {
            Schema::table('material_issue_items', function (Blueprint $table) {
                $table->dropColumn('qty_returned');
            });
        }
    }
};
