<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddManualcashinvoiceToStoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stores', function (Blueprint $table) {
            //
            
            $table->integer('manualnumber')->default(0)->after('IsDeleted');
            $table->integer('manualcashinvoice')->default(0)->after('manualnumber');
            $table->integer('manualcreditinvoice')->default(0)->after('manualcashinvoice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stores', function (Blueprint $table) {
            
            $table->dropColumn(['manualnumber','manualcashinvoice','manualcreditinvoice']);
        });
    }
}
