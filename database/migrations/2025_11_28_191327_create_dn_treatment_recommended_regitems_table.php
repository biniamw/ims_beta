<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDnTreatmentRecommendedRegitemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_treatment_recommended_regitems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dn_treatment_id')->constrained('dn_treatments')->onDelete('cascade');
            $table->foreignId('regitem_id')->constrained('regitems')->onDelete('cascade');
            $table->integer('status')->default(0)->nullable();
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
        Schema::dropIfExists('dn_treatment_recommended_regitems');
    }
}
