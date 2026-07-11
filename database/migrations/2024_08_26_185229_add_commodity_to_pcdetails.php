<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommodityToPcdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pcdetails', function (Blueprint $table) {
            $table->string('cropyear')->after('feresula')->nullable()->default('');
            $table->integer('uom')->after('cropyear')->nullable()->default(1);
            $table->integer('nofbag')->after('uom')->nullable()->default(0);
            $table->integer('supplier')->after('nofbag')->nullable()->default(0);
            $table->double('price',15,2)->after('supplier')->nullable()->default(0.00);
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
        Schema::table('pcdetails', function (Blueprint $table) {
            $table->dropColumn(['cropyear','uom','nofbag','supplier','price','total']);
        });
    }
}
