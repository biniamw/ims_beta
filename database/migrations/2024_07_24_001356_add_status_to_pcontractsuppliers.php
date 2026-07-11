<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToPcontractsuppliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
            $table->string('docno')->after('purchasecontract_id')->nullable()->default('');
            $table->integer('status')->after('ddano')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
            $table->dropColumn(['docno', 'status']);
        });
    }
}
