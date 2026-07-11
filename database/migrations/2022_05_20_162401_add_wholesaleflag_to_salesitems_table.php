<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWholesaleflagToSalesitemsTable extends Migration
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
            $table->integer('wholesaleflag')->default(0)->after('DefaultUOMId');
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
            $table->dropColumn('wholesaleflag');
        });
    }
}
