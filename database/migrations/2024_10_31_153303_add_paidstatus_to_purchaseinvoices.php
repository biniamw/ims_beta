<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidstatusToPurchaseinvoices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseinvoices', function (Blueprint $table) {
            $table->string('paidstatus')->default('Partial')->nullable()->after('docno');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseinvoices', function (Blueprint $table) {
            $table->dropColumn('paidstatus');
        });
    }
}
