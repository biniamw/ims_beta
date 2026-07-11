<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDNPatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_patients', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('is_employee')->nullable();
            $table->string('title', 5)->nullable();
            $table->string('first_name', 20)->nullable();
            $table->string('middle_name', 20)->nullable();
            $table->string('last_name', 20)->nullable();
            $table->unsignedTinyInteger('gender')->nullable();
            $table->unsignedSmallInteger('age')->nullable();
            $table->date('birth_date')->nullable();
            $table->unsignedTinyInteger('status')->default(1);
            $table->unsignedTinyInteger('blood_type');

            $table->string('phone_no1')->nullable();
            $table->string('phone_no2')->nullable();
            $table->string('email')->nullable();
            $table->string('country');
            $table->string('region')->nullable();
            $table->string('zone')->nullable();
            $table->string('kebelle')->nullable();
            $table->string('house_no')->nullable();
            $table->string('street_address')->nullable();

            $table->string('emergency_full_name')->nullable();
            $table->string('emergency_phone_no')->nullable();
            $table->string('emergency_street_address')->nullable();

            $table->unsignedTinyInteger('occupation');
            $table->unsignedTinyInteger('marital_status');
            $table->unsignedTinyInteger('religion')->nullable();

            // languages in other model
            $table->unsignedTinyInteger('language');

            // relatives in other model
            // $table->unsignedTinyInteger('has_relatives')->nullable();

            $table->unsignedSmallInteger('benefiter')->nullable();
            $table->unsignedSmallInteger('insurance')->nullable();

            $table->string('photo')->nullable();
            $table->string('id_scan')->nullable();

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
        Schema::dropIfExists('dn_patients');
    }
}
