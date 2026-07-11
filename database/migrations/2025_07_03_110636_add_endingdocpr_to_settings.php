<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEndingdocprToSettings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->string('ending_owner_doc_prefix')->default("")->nullable()->after('CommodityBeginningNumber');
            $table->string('ending_customer_doc_prefix')->default("")->nullable()->after('ending_owner_doc_prefix');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->dropColumn("ending_owner_doc_prefix");
            $table->dropColumn("ending_customer_doc_prefix");
        });
    }
}
