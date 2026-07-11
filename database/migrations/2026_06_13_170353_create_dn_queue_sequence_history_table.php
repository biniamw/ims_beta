<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDnQueueSequenceHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_queue_sequence_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('dn_appointments')->onDelete('cascade');
            $table->date('date');
            $table->unsignedBigInteger('doctor_id'); // The doctor who handled/is handling the patient
            $table->unsignedBigInteger('assign_to')->nullable(); // Who the patient is being handed over to
            $table->unsignedBigInteger('patient_id');
            $table->string('queue_for'); // e.g., 'triage', 'treatment'
            $table->string('status');    // e.g., 'waiting', 'assigned', 'in-chair'
            $table->integer('last_number'); // The token sequence number assigned during this event
            $table->tinyInteger('is_priority')->default(0);
            $table->string('action_by')->nullable();
            $table->timestamps();

            $table->index(['date', 'doctor_id']);
            $table->index('appointment_id');
            $table->index('patient_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dn_queue_sequence_history');
    }
}
