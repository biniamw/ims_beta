<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "Returned" (35) — a fully Issued request whose items physically came back
 * to the store (as opposed to Rejected, which only ever happens from
 * Pending, before anything was handed over). Stock is restored via a
 * reversing stock_ledger_entries row per item (see
 * booking.php@treatmentPackageReturn), same table the original deduction
 * used, just a positive quantity this time.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('statuses')->insertOrIgnore([
            ['id' => 35, 'StatusName' => 'Returned', 'IsActive' => '1'],
        ]);

        if (Schema::hasTable('material_issue_requests')) {
            if (!Schema::hasColumn('material_issue_requests', 'returned_by_employees_id')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->unsignedBigInteger('returned_by_employees_id')->nullable()->after('received_signature_data');
                    $table->foreign('returned_by_employees_id')->references('id')->on('employees')->nullOnDelete();
                });
            }

            if (!Schema::hasColumn('material_issue_requests', 'returned_at')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->timestamp('returned_at')->nullable()->after('returned_by_employees_id');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('material_issue_requests')) {
            if (Schema::hasColumn('material_issue_requests', 'returned_at')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->dropColumn('returned_at');
                });
            }

            if (Schema::hasColumn('material_issue_requests', 'returned_by_employees_id')) {
                Schema::table('material_issue_requests', function (Blueprint $table) {
                    $table->dropForeign(['returned_by_employees_id']);
                    $table->dropColumn('returned_by_employees_id');
                });
            }
        }
    }
};
