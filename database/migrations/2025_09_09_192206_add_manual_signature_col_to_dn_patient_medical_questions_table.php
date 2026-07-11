<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddManualSignatureColToDnPatientMedicalQuestionsTable extends Migration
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
            $table->unsignedBigInteger('manual_signature')->nullable();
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
            $table->dropColumn('manual_signature');
        });
    }
}
