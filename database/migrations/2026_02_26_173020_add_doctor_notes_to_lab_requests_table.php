<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDoctorNotesToLabRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_requests', function (Blueprint $blueprint) {
            $blueprint->text('doctor_note')->nullable()->after('laboratory_type');
            $blueprint->string('doctor_chart')->nullable()->after('doctor_note');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lab_requests', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['doctor_note', 'doctor_chart']);
        });
    }
}
