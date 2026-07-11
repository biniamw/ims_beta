<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPricelistToSalesOrderItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->decimal('retail_price', 15, 2)->default(0.00)->after('total_price');
            $table->decimal('wholesale_price', 15, 2)->default(0.00)->after('retail_price');
            $table->integer('miqty')->default(0.00)->after('wholesale_price');
            $table->string('dprice')->nullable()->default('')->after('miqty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn(['retail_price', 'wholesale_price', 'miqty', 'dprice']);
        });
    }
}
