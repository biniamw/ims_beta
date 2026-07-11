<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHavecaseToDnAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            // Adding 'havecase' after the status column (adjust position as needed)
            // 0 = No Case, 1 = Has Case
            $table->tinyInteger('havecase')->default(0)->after('status')->comment('0: No, 1: Yes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->dropColumn('havecase');
        });
    }
}
