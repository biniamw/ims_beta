<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToPaymentrequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequests', function (Blueprint $table) {
            $table->integer('poid')->after('reference')->nullable()->default(1);
            $table->string('commoditype')->after('poid')->nullable()->default('');
            $table->string('commoditysource')->after('commoditype')->nullable()->default('');
            $table->string('commoditystatus')->after('commoditysource')->nullable()->default('');
            $table->text('date')->after('commoditystatus')->nullable()->default('');
            $table->string('paymentmode')->after('date')->nullable()->default('');
            $table->string('Amount')->after('paymentmode')->nullable()->default('');
            $table->integer('status')->after('Amount')->nullable()->default(0);
            $table->integer('oldstatus')->after('status')->nullable()->default(0);
            $table->text('memo')->after('oldstatus')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('paymentrequests', function (Blueprint $table) {
            $table->dropColumn(['poid','commoditype','commoditysource','date','paymentmode','oldstatus','status','oldstatus','memo']);
        });
    }
}
