<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExternalLabFieldsToLabRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            $table->string('cross_match_units')->nullable()->after('priority');
            $table->text('histopathology_notes')->nullable()->after('result_date');
            $table->text('microbiology_notes')->nullable()->after('histopathology_notes');
            $table->text('external_other_notes')->nullable()->after('microbiology_notes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            $table->dropColumn(['cross_match_units', 'histopathology_notes', 'microbiology_notes', 'external_other_notes']);
        });
    }
}
