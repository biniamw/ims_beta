<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->string('appointment_no');
            $table->unsignedTinyInteger('case_type');
            $table->unsignedTinyInteger('case_id')->nullable();
            $table->text('chief_complaint')->nullable();
            $table->unsignedTinyInteger('appointment_type');
            $table->date('appointment_date');
            $table->time('appointment_time')->nullable();
            $table->unsignedBigInteger('assigned_nurse')->nullable();
            $table->unsignedTinyInteger('nurse_room_no')->nullable();
            $table->unsignedBigInteger('assigned_doctor')->nullable();
            $table->unsignedTinyInteger('doctor_room_no')->nullable();
            $table->string('reason')->nullable();
            $table->string('reschedule_reason')->nullable();
            $table->string('cancelled_reason')->nullable();
            $table->string('remark')->nullable();
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('temp_status')->nullable();
            $table->boolean('is_priority')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dn_appointments');
    }
}
