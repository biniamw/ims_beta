<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReciveidToPaymentrequestdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequestdetails', function (Blueprint $table) {
            $table->integer('recieveid')->default(0)->nullable()->after('grn');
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
            $table->dropColumn("recieveid");
        });
    }
}
