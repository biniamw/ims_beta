<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Splits the single kiosk PIN/signature step into two: the store officer
 * confirms first (stock is deducted then, unchanged from before), then the
 * receiving therapist confirms separately. "Store Confirmed" (34) is the
 * new in-between state; STATUS_ISSUED (32) now means "fully complete"
 * (both confirmations done) rather than just "approved".
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('statuses')->insertOrIgnore([
            ['id' => 34, 'StatusName' => 'Store Confirmed', 'IsActive' => '1'],
        ]);

        if (Schema::hasTable('material_issue_requests')) {
            if (!Schema::hasColumn('material_issue_requests', 'received_by_employees_id')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->unsignedBigInteger('received_by_employees_id')->nullable()->after('reason');
                    $table->foreign('received_by_employees_id')->references('id')->on('employees')->nullOnDelete();
                });
            }

            if (!Schema::hasColumn('material_issue_requests', 'received_at')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->timestamp('received_at')->nullable()->after('received_by_employees_id');
                });
            }

            if (!Schema::hasColumn('material_issue_requests', 'received_signature_data')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    // Separate column from signature_data (the store officer's own) —
                    // both confirmations' signatures are kept independently.
                    $table->longText('received_signature_data')->nullable()->after('received_at');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('material_issue_requests')) {
            if (Schema::hasColumn('material_issue_requests', 'received_signature_data')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->dropColumn('received_signature_data');
                });
            }

            if (Schema::hasColumn('material_issue_requests', 'received_at')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->dropColumn('received_at');
                });
            }

            if (Schema::hasColumn('material_issue_requests', 'received_by_employees_id')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->dropForeign(['received_by_employees_id']);
                    $table->dropColumn('received_by_employees_id');
                });
            }
        }
    }
};
