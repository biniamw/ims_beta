<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentCasePivotTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
            Schema::create('appointment_case', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dn_appointment_id');
            $table->unsignedBigInteger('case_id');

            // New Columns
            $table->string('title')->nullable(); // e.g., "Follow-up visit"
            $table->text('description')->nullable(); // Detailed notes for this link
            $table->foreign('dn_appointment_id')->references('id')->on('dn_appointments')->onDelete('cascade');
            $table->foreign('case_id')->references('id')->on('cases')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointment_case_pivot');
    }
}
