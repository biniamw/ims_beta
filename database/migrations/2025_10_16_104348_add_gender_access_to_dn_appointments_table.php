<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGenderAccessToDnAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->tinyInteger('gender')->default(0)->nullable()->comment('1: Male, 2: Female')->after('pateintphoneno');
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
            $table->dropColumn('gender');
        });
    }
}
