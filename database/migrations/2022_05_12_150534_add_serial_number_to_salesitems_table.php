<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSerialNumberToSalesitemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('salesitems', function (Blueprint $table) {
            //
            $table->string('serialNumber')->nullable()->after('ItemType');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesitems', function (Blueprint $table) {
            //
            $table->dropColumn('serialNumber');
        });
    }
}
