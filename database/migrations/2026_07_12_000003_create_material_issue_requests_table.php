<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('material_issue_requests')) {
            return;
        }

        Schema::create('material_issue_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_service_id')->constrained('booking_services')->cascadeOnDelete();
            $table->foreignId('bookings_id')->constrained('bookings')->cascadeOnDelete();
            // Not constrained: mirrors booking_services.services_id, which
            // itself has no FK to `services` in this app.
            $table->unsignedBigInteger('services_id')->nullable();
            $table->string('status', 20)->default('pending'); // pending | issued | rejected
            $table->unsignedBigInteger('created_by_user_id')->nullable();
            $table->unsignedBigInteger('approved_by_employees_id')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('rejected_by_store_device_id')->nullable()->constrained('store_devices')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('approved_by_employees_id')->references('id')->on('employees')->nullOnDelete();

            $table->index(['booking_service_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_issue_requests');
    }
};
