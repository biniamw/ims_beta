<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'store_pin')) {
                // Hashed PIN used to approve Store Material Issue requests on
                // the kiosk. Deliberately separate from the legacy `PIN`
                // column, which is a plaintext attendance-clock PIN.
                $table->string('store_pin')->nullable()->after('PIN');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'store_pin')) {
                $table->dropColumn('store_pin');
            }
        });
    }
};
