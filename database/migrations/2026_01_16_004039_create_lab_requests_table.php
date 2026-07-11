<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dn_appointment_id')->constrained('dn_appointments')->onDelete('cascade');
            $table->string('laboratory_type');
            $table->text('fixed_rosthodontics')->nullable();
            $table->text('fixed_rosthodontics_chart')->nullable();
            $table->text('removable_prostodontics')->nullable();
            $table->text('removable_prostodontics_chart')->nullable();
            $table->text('implant_supported_prosthodontics')->nullable();
            $table->text('implant_supported_prosthodontics_chart')->nullable();
            $table->text('additional_notes')->nullable();
            $table->integer('status')->default(0);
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
        Schema::dropIfExists('lab_requests');
    }
}
