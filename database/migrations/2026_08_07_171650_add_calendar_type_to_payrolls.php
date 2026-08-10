<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCalendarTypeToPayrolls extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            //
            $table->string('calendar_type')->nullable()->default("")->after('type');
            $table->string('pay_range_from_eth')->nullable()->default("")->after('PayRangeTo');
            $table->string('pay_range_to_eth')->nullable()->default("")->after('pay_range_from_eth');
            $table->string('VerifiedBy')->nullable()->default("")->after('LastEditedDate');
            $table->string('VerifiedDate')->nullable()->default("")->after('VerifiedBy');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            //
            $table->dropColumn('calendar_type');
            $table->dropColumn('pay_range_from_eth');
            $table->dropColumn('pay_range_to_eth');
            $table->dropColumn('VerifiedBy');
            $table->dropColumn('VerifiedDate');
        });
    }
}
