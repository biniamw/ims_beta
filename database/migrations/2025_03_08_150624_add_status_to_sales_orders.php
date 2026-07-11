<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToSalesOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->after('paymenterm', function (Blueprint $table) {
                $table->double('subtotal', 15, 2)->default(0.00)->nullable();
                $table->double('tax', 15, 2)->default(0.00)->nullable();
                $table->double('grandtotal', 15, 2)->default(0.00)->nullable();
                $table->double('withold', 15, 2)->default(0.00)->nullable();
                $table->double('vat', 15, 2)->default(0.00)->nullable();
                $table->double('netpay', 15, 2)->default(0.00)->nullable();
                $table->integer('istaxable')->default(0)->nullable();
                $table->integer('status')->default(0)->nullable();
            });
            $table->integer('documentnocount')->default(0)->nullable()->after('docno');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'tax',
                'grandtotal',
                'withold',
                'vat',
                'netpay',
                'istaxable',
                'status',
                'documentnocount', // Added to ensure the down method is complete
            ]);
        });
    }
}
