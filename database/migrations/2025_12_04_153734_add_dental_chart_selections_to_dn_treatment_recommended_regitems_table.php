<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDentalChartSelectionsToDnTreatmentRecommendedRegitemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_treatment_recommended_regitems', function (Blueprint $table) {
            if (!Schema::hasColumn('dn_treatment_recommended_regitems', 'dental_chart_selections')) {
                $table->json('dental_chart_selections')->nullable()->comment('JSON array of selected teeth for this treatment');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_treatment_recommended_regitems', function (Blueprint $table) {
            if (Schema::hasColumn('dn_treatment_recommended_regitems', 'dental_chart_selections')) {
                $table->dropColumn('dental_chart_selections');
            }
        });
    }
}
