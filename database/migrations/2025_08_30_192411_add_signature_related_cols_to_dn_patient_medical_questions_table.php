<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignatureRelatedColsToDnPatientMedicalQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_patient_medical_questions', function (Blueprint $table) {
            //
            $table->string('signature', 400)->nullable();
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
            //
            $table->dropColumn('signature');
        });
    }
}
