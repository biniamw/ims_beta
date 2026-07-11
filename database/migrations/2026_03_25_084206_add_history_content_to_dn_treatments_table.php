<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHistoryContentToDnTreatmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_treatments', function (Blueprint $table) {
            // Adding the history content after the main content column
            $table->text('history_of_present_content')->nullable()->after('content');

            // Adding the HPI specific chart data after the main chart data
            $table->text('hp_dental_chart_data')->nullable()->after('dental_chart_data');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_treatments', function (Blueprint $table) {
            // Drop the columns in reverse order if the migration is rolled back
            $table->dropColumn(['history_of_present_content', 'hp_dental_chart_data']);
        });
    }
}
