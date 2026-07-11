<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoforetaxToPurchaseordersdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseordersdetails', function (Blueprint $table) {
            $table->double('beforetax',15,2)->default(0.00)->nullable()->after('price');
            $table->double('tax',15,2)->default(0.00)->nullable()->after('beforetax');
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
            $table->dropColumn(['beforetax','tax']);
        });
    }
}
