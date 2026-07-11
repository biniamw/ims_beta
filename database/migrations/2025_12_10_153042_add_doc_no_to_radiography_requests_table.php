<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            // Add doc_no column after 'id'
            $table->string('doc_no', 20)->unique()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->dropColumn('doc_no');
        });
    }
};
