<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPathandimageToPurchasecontracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasecontracts', function (Blueprint $table) {
            $table->string('name')->after('endate')->nullable()->default('');
            $table->string('path')->after('name')->nullable()->default('');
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
            $table->dropColumn(['name','path']);
        });
    }
}
