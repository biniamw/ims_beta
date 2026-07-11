<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_request_details', function (Blueprint $table) {
            $table->id();
            // Foreign Key to parent lab_requests
            $table->foreignId('lab_request_id')->constrained('lab_requests')->onDelete('cascade');
            $table->string('category_type');
            $table->json('selected_items')->nullable();
            $table->longText('clinical_memo')->nullable();
            $table->text('tooth_selections')->nullable();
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
        Schema::dropIfExists('lab_request_details');
    }
}
