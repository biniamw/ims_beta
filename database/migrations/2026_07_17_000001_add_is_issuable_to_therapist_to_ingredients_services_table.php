<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Not every recipe line is something physically handed to the therapist —
 * most are just internal mixing components. Defaults to true (not false):
 * every existing line with a regitems_id+qty is issued today, so defaulting
 * to false would silently stop generating kiosk tickets for every service
 * in production until an admin manually rechecks each recipe line.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ingredients_services') && !Schema::hasColumn('ingredients_services', 'is_issuable_to_therapist')) {
            Schema::table('ingredients_services', function (Blueprint $table) {
                $table->boolean('is_issuable_to_therapist')->default(1)->after('units');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ingredients_services') && Schema::hasColumn('ingredients_services', 'is_issuable_to_therapist')) {
            Schema::table('ingredients_services', function (Blueprint $table) {
                $table->dropColumn('is_issuable_to_therapist');
            });
        }
    }
};
