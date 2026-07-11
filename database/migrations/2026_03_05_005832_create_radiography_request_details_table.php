<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadiographyRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('radiography_request_details', function (Blueprint $table) {
            $table->id();
            // Relationship to the parent request
                $table->foreignId('radiography_request_id')
            ->constrained('radiography_requests') // Assumes parent table is radiography_requests
            ->onDelete('cascade');
            // Stores the category (e.g., 'examination')
        $table->string('category_key');

        // Stores CKEditor HTML content
        $table->longText('clinical_memo')->nullable();

        // Stores checkbox IDs as a JSON array: [1, 4, 10]
        $table->json('selected_examinations')->nullable();

        // Stores dental chart data as JSON: {"11": "selected", "12": "missing"}
        $table->json('dental_chart_data')->nullable();

            $table->timestamps();
            $table->softDeletes(); // Optional: if you want to keep history
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radiography_request_details');
    }
}
