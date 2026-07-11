<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGradeToPurchaseordersdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseordersdetails', function (Blueprint $table) {
            $table->string('grade')->after('proccesstype')->nullable()->default('');
            $table->double('ton',8,2)->after('grade')->nullable()->default(0.00);
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseordersdetails', function (Blueprint $table) {
            $table->dropColumn(['grade','ton']);
        });
    }
}
