<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDoctorIdToDnVitalSigns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_vital_signs', function (Blueprint $table) {
            $table->unsignedBigInteger('doctor_id')->nullable()->after('appointment_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_vital_signs', function (Blueprint $table) {
            $table->dropColumn('doctor_id');
        });
    }
}
