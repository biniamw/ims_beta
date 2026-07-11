<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RepairQueueSequenceIndex extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_queue_sequences', function (Blueprint $table) {
        // 1. Remove the old, restrictive index
        // Use the name found in your error message
        $table->dropUnique('daily_physician_sequence_unique');

        // 2. Add the NEW index that allows different patients for the same doctor
        $table->unique(
            ['date', 'doctor_id', 'patient_id', 'queue_for', 'is_priority'],
            'dn_queue_seq_full_unique'
        );
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
