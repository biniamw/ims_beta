<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTempStatusToDnTreatmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_treatments', function (Blueprint $table) {
            $table->tinyInteger('temp_status')->default(0)->after('status')->comment('0: Normal, 1: Pending, 2: Draft');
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
            $table->dropColumn('temp_status');
        });
    }
}
