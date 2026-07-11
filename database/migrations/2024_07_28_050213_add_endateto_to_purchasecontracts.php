<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEndatetoToPurchasecontracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasecontracts', function (Blueprint $table) {
            $table->string('signedate')->after('ddano')->nullable()->default('');
            $table->string('endate')->after('signedate')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasecontracts', function (Blueprint $table) {
            $table->dropColumn(['signedate','endate']);
        });
    }
}
