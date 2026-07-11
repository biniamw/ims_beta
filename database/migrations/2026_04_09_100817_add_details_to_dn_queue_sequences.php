<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToDnQueueSequences extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_queue_sequences', function (Blueprint $table) {
            $table->unsignedBigInteger('patient_id')->after('doctor_id')->nullable();
            $table->integer('queue_for')->after('patient_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_queue_sequences', function (Blueprint $table) {
            $table->dropColumn('patient_id');
            $table->dropColumn('queue_for');
        });
    }
}
