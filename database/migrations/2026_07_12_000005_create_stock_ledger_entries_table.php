<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_ledger_entries')) {
            return;
        }

        Schema::create('stock_ledger_entries', function (Blueprint $table) {
            $table->id();
            // Not constrained: mirrors ingredients_services.regitems_id.
            $table->unsignedBigInteger('regitems_id');
            $table->foreignId('material_issue_request_id')->nullable()->constrained('material_issue_requests')->nullOnDelete();
            $table->foreignId('material_issue_item_id')->nullable()->constrained('material_issue_items')->nullOnDelete();
            $table->string('transaction_type', 20)->default('material_issue');
            $table->decimal('quantity', 12, 3); // signed: negative for a deduction
            $table->decimal('balance_after', 14, 3);
            $table->unsignedBigInteger('employees_id')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();

            $table->foreign('employees_id')->references('id')->on('employees')->nullOnDelete();

            $table->index(['regitems_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ledger_entries');
    }
};
