<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Replaces store_devices.is_active (a bare boolean) with statuses_id,
 * referencing the app's shared `statuses` lookup table — id 9 = Active,
 * id 10 = Inactive, the same pair already used by
 * ingredients_terapists.statuses_id and others.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('store_devices', 'statuses_id')) {
                $table->unsignedInteger('statuses_id')->default(9)->after('token_hash');
            }
        });

        if (Schema::hasColumn('store_devices', 'is_active')) {
            DB::table('store_devices')->where('is_active', true)->update(['statuses_id' => 9]);
            DB::table('store_devices')->where('is_active', false)->update(['statuses_id' => 10]);

            Schema::table('store_devices', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::table('store_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('store_devices', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('token_hash');
            }
        });

        DB::table('store_devices')->where('statuses_id', 9)->update(['is_active' => true]);
        DB::table('store_devices')->where('statuses_id', 10)->update(['is_active' => false]);

        Schema::table('store_devices', function (Blueprint $table) {
            if (Schema::hasColumn('store_devices', 'statuses_id')) {
                $table->dropColumn('statuses_id');
            }
        });
    }
};
