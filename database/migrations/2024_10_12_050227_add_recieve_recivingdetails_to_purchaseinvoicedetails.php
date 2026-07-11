<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecieveRecivingdetailsToPurchaseinvoicedetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
            $table->integer('reciveid')->after('grn')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
            $table->dropColumn('reciveid');
        });
    }
}
