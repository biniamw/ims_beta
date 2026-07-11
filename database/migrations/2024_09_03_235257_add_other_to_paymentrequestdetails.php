<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtherToPaymentrequestdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequestdetails', function (Blueprint $table) {
            $table->integer('uom')->after('cropyear')->nullable()->default(1);
            $table->double('bagwieght',15,2)->after('totalkg')->nullable()->default(0.00);
            $table->double('netkg',15,2)->after('bagwieght')->nullable()->default(0.00);
            $table->double('ton',15,2)->after('netkg')->nullable()->default(0.00);
            $table->double('price',15,2)->after('ton')->nullable()->default(0.00);
            $table->double('total',15,2)->after('price')->nullable()->default(0.00);
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('paymentrequestdetails', function (Blueprint $table) {
            $table->dropColumn(['uom','bagwieght','netkg','ton','price','total']);
        });
    }
}
