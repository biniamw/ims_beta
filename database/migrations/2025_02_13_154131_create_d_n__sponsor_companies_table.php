<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNSponsorCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_sponsor_companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('sponsor_type');
            $table->string('company_name');
            $table->string('contract_no');
            $table->date('contract_start_date');
            $table->date('contract_end_date');
            $table->unsignedInteger('contract_duration');
            $table->string('contract_attachment');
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
        Schema::dropIfExists('dn_sponsor_companies');
    }
}
