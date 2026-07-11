<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFiscalcashinvoiceToStoremrcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('storemrcs', function (Blueprint $table) {
            $table->integer('fiscalcashinvoice')->default(0)->after('manualnumber');
            $table->integer('fiscalcreditinvoice')->default(0)->after('fiscalcashinvoice');
            $table->integer('manualcashinvoice')->default(0)->after('fiscalcreditinvoice');
            $table->integer('manualcreditinvoice')->default(0)->after('manualcashinvoice');
            $table->integer('fiscalvoidtype')->default(0)->after('manualcreditinvoice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('storemrcs', function (Blueprint $table) {
            //
            $table->dropColumn(['fiscalcashinvoice','fiscalcreditinvoice','manualcashinvoice','manualcreditinvoice','fiscalvoidtype']);
        });
    }
}
