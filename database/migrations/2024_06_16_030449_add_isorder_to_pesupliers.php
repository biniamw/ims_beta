<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsorderToPesupliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pesuplliers', function (Blueprint $table) {
            $table->integer('isorder')->after('docno')->nullable()->default(0);
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pesuplliers', function (Blueprint $table) {
            $table->dropColumn('isorder');
        });
    }
}
