<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNQueuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_queues', function (Blueprint $table) {
            $table->id();
            $table->string('queue_id');
            $table->string('queue_no');
            $table->string('patient_id');
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->dateTime('check_in_time');
            $table->dateTime('call_time')->nullable();
            $table->dateTime('in_chair_time')->nullable();
            $table->dateTime('out_chair_time')->nullable();
            $table->unsignedBigInteger('assigned_doctor');
            $table->unsignedTinyInteger('doctor_room_no')->nullable();
            $table->unsignedTinyInteger('queue_for')->nullable();
            $table->string('remark')->nullable();
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('temp_status')->nullable();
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
        Schema::dropIfExists('dn_queues');
    }
}
