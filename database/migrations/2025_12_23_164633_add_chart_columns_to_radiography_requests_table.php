<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChartColumnsToRadiographyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->text('radiography_chart')->nullable()->after('dental_chart_data');
            $table->text('finding_chart')->nullable()->after('radiography_chart');

            // Adds suggestion column after radiography_finding
            $table->text('suggestion')->nullable()->after('radiography_finding');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->dropColumn(['radiography_chart', 'finding_chart', 'suggestion']);
        });
    }
}
