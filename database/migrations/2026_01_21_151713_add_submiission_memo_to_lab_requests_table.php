<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubmiissionMemoToLabRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            $table->text('submission_memo')->after('additional_notes')->nullable();
            $table->text('submission_chart')->after('submission_memo')->nullable();
            $table->text('result_delivery_date')->after('submission_chart')->nullable();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lab_requests', function (Blueprint $table) {
            $table->dropColumn([
                'submission_memo',
                'submission_chart',
                'result_delivery_date'
            ]);
        });
    }
}
