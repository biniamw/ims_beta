<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubtotalToPurchaseorders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {

            $table->integer('istaxable')->after('status')->nullable()->default(0);
            $table->double('subtotal',15,2)->after('istaxable')->nullable()->default(0.00);
            $table->double('tax',15,2)->after('subtotal')->nullable()->default(0.00);
            $table->double('grandtotal',15,2)->after('tax')->nullable()->default(0.00);
            $table->double('withold',15,2)->after('grandtotal')->nullable()->default(0.00);
            $table->double('netpay',15,2)->after('withold')->nullable()->default(0.00);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {
            $table->dropColumn(['istaxable','subtotal','tax','grandtotal','withold','netpay']);
        });
    }
}
