<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToDnQueueSequencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_queue_sequences', function (Blueprint $table) {
            // Adds the status column as an integer, defaulting to 0, placed after last_number
            $table->integer('status')
                  ->default(0)
                  ->after('last_number');

            // Keeps lookups and processing sorting fast
            $table->index('status');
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
            // Drops the index and column cleanly during rollbacks
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
}
