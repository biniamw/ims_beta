<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDoctorIdToDnPatientMedicalQuestions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::table('dn_patient_medical_questions', function (Blueprint $table) {
        // Adding doctor_id to track the requesting physician
        $table->unsignedBigInteger('doctor_id')->nullable()->after('appointment_id');
        // Optional: Index for faster history lookups
        $table->index('doctor_id');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_patient_medical_questions', function (Blueprint $table) {
            $table->dropColumn('doctor_id');
        });
    }
}
