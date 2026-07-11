<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRankToPesuplliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pesuplliers', function (Blueprint $table) {
            $table->integer('rank')->after('docno')->nullable()->default(0);
            $table->integer('dense_rank')->after('rank')->nullable()->default(0);
            $table->integer('row_number')->after('dense_rank')->nullable()->default(0);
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
            $table->dropColumn(['rank', 'dense_rank', 'row_number']);
        });
    }
}
