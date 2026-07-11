<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNSponsoredCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_sponsored_customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('mobile_no');
            $table->string('customer_id');
            $table->string('id_attachment');
            $table->date('id_expiry_date');
            $table->unsignedBigInteger('sponsor_company_id');
            $table->unsignedTinyInteger('status');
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
        Schema::dropIfExists('dn_sponsored_customers');
    }
}
