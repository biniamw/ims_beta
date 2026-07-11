<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClinicalToLabRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            // Text Memos
            $table->text('fixed_memo')->after('additional_notes')->nullable();
            $table->text('removal_memo')->after('fixed_memo')->nullable();
            $table->text('implant_memo')->after('removal_memo')->nullable();

            // Laboratory & Doctor Relationships
            $table->unsignedBigInteger('laboratory_id')->after('labno')->nullable();
            $table->foreign('laboratory_id')
                ->references('id')
                ->on('employes') // Ensure 'employes' is the correct spelling of your table
                ->onDelete('set null');

            $table->unsignedBigInteger('doctor_id')->after('laboratory_id')->nullable();
            $table->foreign('doctor_id')
                ->references('id')
                ->on('employes')
                ->onDelete('set null');

            // Metadata
            $table->string('room_number')->after('doctor_id')->nullable();
            $table->string('priority')->after('room_number')->nullable();
            $table->string('result_date')->after('priority')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            // 1. Drop Foreign Keys first (Required for database engines like MySQL)
            $table->dropForeign(['laboratory_id']);
            $table->dropForeign(['doctor_id']);

            // 2. Drop all added columns
            $table->dropColumn([
                'fixed_memo',
                'removal_memo',
                'implant_memo',
                'laboratory_id',
                'doctor_id',
                'room_number',
                'priority',
                'result_date'
            ]);
        });
    }
}
