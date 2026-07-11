<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToCustomerRfq extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_rfq', function (Blueprint $table) {
            $table->string('status')->after('contactperson')->nullable()->default('');
            $table->string('date')->after('status')->nullable()->default('');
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
            $table->dropColumn(['status', 'date']);
        });
    }
}
