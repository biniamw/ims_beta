<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mirrors the same statuses_id treatment already applied to
     * store_devices — 'pending' maps to the shared table's existing
     * "Pending" (id 1); "Issued" and "Rejected" are new rows (explicit ids,
     * matching how Active/Inactive were assigned 9/10 rather than left to
     * auto-increment) since neither concept existed there yet.
     */
    public function up(): void
    {
        DB::table('statuses')->insertOrIgnore([
            ['id' => 32, 'StatusName' => 'Issued', 'IsActive' => '1'],
            ['id' => 33, 'StatusName' => 'Rejected', 'IsActive' => '1'],
        ]);

        if (Schema::hasTable('material_issue_requests') && !Schema::hasColumn('material_issue_requests', 'statuses_id')) {
            Schema::table('material_issue_requests', function (Blueprint $table) {
                $table->unsignedBigInteger('statuses_id')->default(1)->after('status');
            });

            DB::table('material_issue_requests')->where('status', 'pending')->update(['statuses_id' => 1]);
            DB::table('material_issue_requests')->where('status', 'issued')->update(['statuses_id' => 32]);
            DB::table('material_issue_requests')->where('status', 'rejected')->update(['statuses_id' => 33]);

            Schema::table('material_issue_requests', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('material_issue_requests') && Schema::hasColumn('material_issue_requests', 'statuses_id')) {
            Schema::table('material_issue_requests', function (Blueprint $table) {
                $table->string('status', 20)->default('pending')->after('services_id');
            });

            DB::table('material_issue_requests')->where('statuses_id', 1)->update(['status' => 'pending']);
            DB::table('material_issue_requests')->where('statuses_id', 32)->update(['status' => 'issued']);
            DB::table('material_issue_requests')->where('statuses_id', 33)->update(['status' => 'rejected']);

            Schema::table('material_issue_requests', function (Blueprint $table) {
                $table->dropColumn('statuses_id');
            });
        }
    }
};
