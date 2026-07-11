<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBagwiehtToPurchaseordersdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseordersdetails', function (Blueprint $table) {
            $table->double('bagweight',15,2)->default(0.00)->nullable()->after('qty');
            $table->double('netkg',15,2)->default(0.00)->nullable()->after('totalkg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseordersdetails', function (Blueprint $table) {
            $table->dropColumn(['bagweight','netkg']);
        });
    }
}
