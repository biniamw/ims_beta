<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('docno')->nullable()->default('');
            $table->string('reference')->nullable()->default('');
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('store_id')->constrained();
            $table->string('preparedate')->nullable()->default('');
            $table->string('orderdate')->nullable()->default('');
            $table->string('deliverydate')->nullable()->default('');
            $table->string('paymenterm')->nullable()->default('');
            $table->text('memo')->nullable()->default('');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_orders');
    }
}
