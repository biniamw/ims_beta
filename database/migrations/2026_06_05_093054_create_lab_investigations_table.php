<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabInvestigationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_investigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('lab_categories')->onDelete('cascade');
            $table->string('name', 150);
            $table->string('slug', 150)->unique(); // Form field value token (e.g., 'cbc_indices')
            $table->text('description')->nullable(); // Captures panel details or drug list arrays
            $table->enum('input_type', ['checkbox', 'checkbox_with_text'])->default('checkbox');
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('lab_investigations');
    }
}
