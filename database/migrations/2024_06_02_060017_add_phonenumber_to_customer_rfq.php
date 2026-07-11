<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhonenumberToCustomerRfq extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_rfq', function (Blueprint $table) {
            $table->string('phonenumber')->after('totalpoint')->nullable()->default('');
            $table->string('contactperson')->after('phonenumber')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_rfq', function (Blueprint $table) {
            $table->dropColumn(['phonenumber', 'contactperson']);
        });
    }
}
