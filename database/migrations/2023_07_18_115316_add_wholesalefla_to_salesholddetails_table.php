<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWholesaleflaToSalesholddetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('salesholddetails', function (Blueprint $table) {
            //
            $table->integer('wholesaleflag')->default(0)->nullable()->after('DefaultUOMId');
            $table->string('serialNumber')->nullable()->after('ItemType');
            $table->string('status')->nullable()->after('Common');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesholddetails', function (Blueprint $table) {
            //
            $table->dropColumn(['wholesaleflag','serialNumber','status']);
        });
    }
}
