<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('material_issue_items')) {
            return;
        }

        Schema::create('material_issue_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_issue_request_id')->constrained('material_issue_requests')->cascadeOnDelete();
            // Not constrained: mirrors ingredients_services.regitems_id.
            $table->unsignedBigInteger('regitems_id');
            $table->decimal('qty_requested', 12, 3);
            $table->string('unit_label')->nullable();
            $table->decimal('unit_cost_snapshot', 15, 4)->nullable();
            $table->timestamps();

            $table->index('regitems_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_issue_items');
    }
};
