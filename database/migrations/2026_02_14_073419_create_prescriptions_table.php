<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            // Foreign key to dn_appointments table
            $table->foreignId('dn_appointment_id')->constrained('dn_appointments')->onDelete('cascade');
            $table->string('docno')->nullable();
            $table->string('medication');
            $table->string('dosage');
            $table->string('af')->comment('After Food');
            $table->string('ra')->comment('Route of Administration');
            $table->text('remark')->nullable();
            $table->integer('status')->default(1)->comment('1=active, 0=inactive');
            $table->softDeletes(); // Optional: good for medical records;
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
        Schema::dropIfExists('prescriptions');
    }
}
