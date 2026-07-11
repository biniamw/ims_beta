<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            // Foreign Key to the parent Prescription (Draft/Active record)
            $table->foreignId('prescription_id')
                ->constrained('prescriptions')
                ->onDelete('cascade');
            // Foreign Key to the Regitems table (The actual medication)
            $table->foreignId('regitem_id')
                ->constrained('regitems')
                ->onDelete('restrict');
            // Additional columns for specific prescription details
            $table->string('medication')->nullable(); // Can store the name for quick access
            $table->string('dosage')->nullable();    // e.g., 500mg
            $table->string('af')->nullable();        // e.g., TID, BID
            $table->string('ra')->nullable();        // e.g., Oral, IV
            $table->text('remarks')->nullable();     // Special instructions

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
        Schema::dropIfExists('prescription_items');
    }
}
