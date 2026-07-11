<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdduploadToPcontractsuppliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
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
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
            $table->dropColumn(['name','path']);
        });
    }
}
