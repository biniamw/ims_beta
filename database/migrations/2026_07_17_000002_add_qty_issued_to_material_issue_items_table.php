<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * NULL = not yet processed by the store officer. 0 = the officer removed
 * the line (e.g. out of stock) before confirming. A positive value <=
 * qty_requested = what was actually deducted/handed over. qty_requested
 * itself is never touched — it stays the untouched original-recipe
 * snapshot for audit.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('material_issue_items') && !Schema::hasColumn('material_issue_items', 'qty_issued')) {
            Schema::table('material_issue_items', function (Blueprint $table) {
                $table->decimal('qty_issued', 12, 3)->nullable()->after('qty_requested');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('material_issue_items') && Schema::hasColumn('material_issue_items', 'qty_issued')) {
            Schema::table('material_issue_items', function (Blueprint $table) {
                $table->dropColumn('qty_issued');
            });
        }
    }
};
