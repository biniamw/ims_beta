<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDnQueueSequencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_queue_sequences', function (Blueprint $table) {
            $table->id();
            $table->date('date'); // The specific day (e.g., 2026-04-07)
            $table->unsignedBigInteger('doctor_id'); // Physician ID
            $table->boolean('is_priority')->default(false); // Split Standard vs Priority
            $table->integer('last_number')->default(0); // The current "high water mark"
            // This index is the "Secret Sauce" - it prevents duplicates at the database level
            $table->unique(['date', 'doctor_id', 'is_priority'], 'daily_physician_sequence_unique');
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
        Schema::dropIfExists('dn_queue_sequences');
    }
}
