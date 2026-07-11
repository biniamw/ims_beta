<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryAndServiceColsToDnPatientMedicalQuestionsTable extends Migration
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
            $table->unsignedBigInteger('categories_id')->nullable();
            $table->unsignedBigInteger('services_id')->nullable();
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
            $table->dropColumn('categories_id');
            $table->dropColumn('services_id');
        });
    }
}
