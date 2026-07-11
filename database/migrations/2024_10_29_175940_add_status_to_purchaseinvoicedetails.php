<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToPurchaseinvoicedetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
                $table->string('status')->default('')->nullable()->after('grn');
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
