<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSerialNumbersToBeginingdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('beginingdetails', function (Blueprint $table) {
            //
            $table->string('SerialNumbers')->nullable()->after('TransactionType');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('beginingdetails', function (Blueprint $table) {
            //
            $table->dropColumn('SerialNumbers');
        });
    }
}
