<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDnAppointmentsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->unsignedTinyInteger('visiting_type')->nullable()->default(0)->after('appointment_type')->comment('1: Consultancy, 2: Triage, 3: Treatment');
            $table->boolean('forConsultancy')->default(0)->after('patient_id')->comment('0: No, 1: Yes');
            $table->string('pateintname')->nullable()->after('forConsultancy');
            $table->string('pateintphoneno')->nullable()->after('pateintname');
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
            $table->dropColumn(['visiting_type', 'forConsultancy', 'pateintname', 'pateintphoneno']);
        });
    }
}
