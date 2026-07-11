<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFinancialapprovalstatusToPurchasevaulationdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->string('fevstatus')->nullable()->default('')->after('evstatus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->dropColumn('fevstatus');
        });
    }
}
