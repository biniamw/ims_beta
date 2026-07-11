<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToMedicalOptionsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_medical_question_options', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('dn_medical_question_entries', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_medical_question_options', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
            Schema::table('dn_medical_question_entries', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
    }
}
