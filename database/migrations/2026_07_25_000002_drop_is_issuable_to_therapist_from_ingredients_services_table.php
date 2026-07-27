<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Undoes 2026_07_17_000001_add_is_issuable_to_therapist_to_ingredients_services_table —
 * that column existed only for Kiosk Items, which now has its own
 * service_kiosk_items table (see 2026_07_25_000001). Nothing reads this
 * column anymore, so it's dropped to restore ingredients_services to its
 * pre-Kiosk-Items shape.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ingredients_services') && Schema::hasColumn('ingredients_services', 'is_issuable_to_therapist')) {
            Schema::table('ingredients_services', function (Blueprint $table) {
                $table->dropColumn('is_issuable_to_therapist');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ingredients_services') && !Schema::hasColumn('ingredients_services', 'is_issuable_to_therapist')) {
            Schema::table('ingredients_services', function (Blueprint $table) {
                $table->boolean('is_issuable_to_therapist')->default(1)->after('units');
            });
        }
    }
};
