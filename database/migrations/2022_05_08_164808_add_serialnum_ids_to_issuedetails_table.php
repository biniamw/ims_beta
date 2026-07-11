<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSerialnumIdsToIssuedetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('issuedetails', function (Blueprint $table) {
            //
            $table->string('SerialnumIds')->nullable()->after('TransactionType');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('issuedetails', function (Blueprint $table) {
            //
            $table->dropColumn('SerialnumIds');
        });
    }
}
