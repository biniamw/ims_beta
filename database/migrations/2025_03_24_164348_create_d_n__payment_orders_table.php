<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNPaymentOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_payment_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->string('waiting_no')->nullable();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('invoice_to')->nullable();

            $table->double('sub_total');
            $table->double('tax');
            $table->double('grand_total');
            $table->double('withhold');
            $table->double('net_pay');
            $table->unsignedSmallInteger('no_of_services');
            $table->double('payable_amount');
            $table->double('remaining_amount');

            $table->unsignedTinyInteger('process_type')->nullable();
            $table->unsignedTinyInteger('invoice_type');
            $table->unsignedBigInteger('pos_id')->nullable();
            $table->unsignedTinyInteger('payment_type')->nullable();
            $table->unsignedTinyInteger('receipt_type')->nullable();
            $table->string('receipt_no')->nullable();
            $table->string('fs_no')->nullable();
            $table->string('doc_no')->nullable();
            $table->string('mrc_no')->nullable();
            $table->date('order_date');
            $table->string('remark')->nullable();
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('temp_status')->nullable();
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
        Schema::dropIfExists('dn_payment_orders');
    }
}
