<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderdateToPurchaseorders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {
            $table->string('orderdate')->after('date')->nullable()->default('');
            $table->string('deliverydate')->after('orderdate')->nullable()->default('');
            $table->integer('store')->after('deliverydate')->nullable()->default(1);
            $table->string('paymenterm')->after('store')->nullable()->default('');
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
            $table->dropColumn(['orderdate','deliverydate','store','paymenterm']);
        });
    }
}
