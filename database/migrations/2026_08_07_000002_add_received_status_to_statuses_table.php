<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Received" (36) — the Treatment Package page's own wording for a fully
 * complete issue (store confirmed + receiving therapist signed), used
 * instead of the Store Kiosk device's own "Issued" (32) label. Deliberately
 * a distinct status rather than reusing/renaming 32: the physical kiosk
 * flow (StoreKioskController) still writes "Issued" as before, and existing
 * historical rows already saved as 32 stay that way — treatmentPackageIssue()
 * is the only place that writes 36, right after the shared
 * finalizeStoreConfirmation()/finalizeReceiptConfirmation() calls it
 * reuses have already run.
 *
 * id 29 was requested but already belongs to "Reserved" — 36 is the next
 * free id (35 is this app's current max).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('statuses')->insertOrIgnore([
            ['id' => 36, 'StatusName' => 'Received', 'IsActive' => '1'],
        ]);
    }

    public function down(): void
    {
        DB::table('statuses')->where('id', 36)->where('StatusName', 'Received')->delete();
    }
};
