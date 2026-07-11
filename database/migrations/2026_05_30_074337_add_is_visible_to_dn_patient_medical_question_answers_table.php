<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsVisibleToDnPatientMedicalQuestionAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_patient_medical_question_answers', function (Blueprint $table) {
            $table->tinyInteger('is_visible')->default(0)->after('statuses_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_patient_medical_question_answers', function (Blueprint $table) {
            $table->dropColumn('is_visible');
        });
    }
}
