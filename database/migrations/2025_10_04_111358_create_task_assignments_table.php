<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskAssignmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // The user who assigns the task
            $table->unsignedBigInteger('employe_id'); // The employee who receives the task
            $table->string('task_title');
            $table->text('task_description')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->date('due_date')->nullable();
            $table->integer('priority')->default(1); // 1: Low, 2: Medium, 3: High
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
            // Indexes for better performance
            $table->index('user_id');
            $table->index('employe_id');
            $table->index('status');
            $table->index('due_date');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('task_assignments');
    }
}
