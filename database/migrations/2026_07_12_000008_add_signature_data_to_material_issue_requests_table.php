<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores the captured signature as a base64 PNG data URL directly in the
 * DB rather than on disk — avoids depending on `php artisan storage:link`
 * / public disk setup for what's typically a small (few KB) image.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_issue_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('material_issue_requests', 'signature_data')) {
                $table->longText('signature_data')->nullable()->after('approved_by_employees_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('material_issue_requests', function (Blueprint $table) {
            if (Schema::hasColumn('material_issue_requests', 'signature_data')) {
                $table->dropColumn('signature_data');
            }
        });
    }
};
