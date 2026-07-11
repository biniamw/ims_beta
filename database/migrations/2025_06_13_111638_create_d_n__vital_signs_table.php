<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNVitalSignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_vital_signs', function (Blueprint $table) {
            $table->id();
            $table->string('vital_sign_id');
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->unsignedDouble('blood_pressure')->nullable();
            $table->unsignedDouble('pulse')->nullable();
            $table->unsignedDouble('blood_sugar_level')->nullable();
            $table->unsignedDouble('random_blood_sugar')->nullable();
            $table->unsignedDouble('weight')->nullable();
            $table->unsignedDouble('temperature')->nullable();

            $table->unsignedBigInteger('encoded_by');
            $table->date('expires_on');
            $table->string('remark')->nullable();
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('temp_status')->nullable();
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
        Schema::dropIfExists('dn_vital_signs');
    }
}
