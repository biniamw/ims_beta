<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalkgToPurdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->double('totalkg',15,2)->after('qty')->nullable()->default(0.00);
            $table->double('ton',15,2)->after('totalkg')->nullable()->default(0.00);
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->dropColumn(['totalkg', 'ton']);
        });
    }
}
