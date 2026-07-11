<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSerialNumberFlagToBeginingdetailsTable extends Migration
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
            $table->integer('SerialNumberFlag')->nullable()->default(0)->after('SerialNumbers');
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
            $table->dropColumn('SerialNumberFlag');
        });
    }
}
