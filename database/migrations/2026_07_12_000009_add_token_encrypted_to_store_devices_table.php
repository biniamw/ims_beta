<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * token_hash (SHA-256) stays the source of truth for authenticating the
     * kiosk — cheap indexed equality lookup, never reversible. This column
     * is a separate, app-encrypted (Crypt::encryptString) copy of the same
     * raw token, written alongside it, so an admin can re-reveal a working
     * QR/link for an already-paired device without regenerating (which
     * would invalidate the tablet's current token).
     */
    public function up(): void
    {
        if (Schema::hasTable('store_devices') && !Schema::hasColumn('store_devices', 'token_encrypted')) {
            Schema::table('store_devices', function (Blueprint $table) {
                $table->text('token_encrypted')->nullable()->after('token_hash');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('store_devices') && Schema::hasColumn('store_devices', 'token_encrypted')) {
            Schema::table('store_devices', function (Blueprint $table) {
                $table->dropColumn('token_encrypted');
            });
        }
    }
};
