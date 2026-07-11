<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssignToToDnQueueSequencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_queue_sequences', function (Blueprint $table) {
            $table->unsignedBigInteger('assign_to')->nullable()->after('doctor_id');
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
            $table->dropColumn('assign_to');
        });
    }
}
