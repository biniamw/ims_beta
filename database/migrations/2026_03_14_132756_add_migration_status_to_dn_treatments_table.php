<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMigrationStatusToDnTreatmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_treatments', function (Blueprint $table) {
            // Placing migration_status specifically after dental_chart_data
            $table->tinyInteger('status')
                  ->default(0)
                  ->after('dental_chart_data')
                  ->comment('0: draft, 1: submit, 2: void');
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
            $table->dropColumn('status');
        });
    }
}
