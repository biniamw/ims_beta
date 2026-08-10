<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Requested" (37) — the Treatment Package page's own wording for a
 * freshly-created material issue request, used instead of the shared
 * "Pending" (1) label everywhere else in the app relies on. The row exists
 * for a real "Requested" status entry, but nothing's actually written with
 * id 37: autoCreateMaterialIssueRequest() (booking.php) still writes
 * STATUS_PENDING (1) as before — StoreKioskController::pending() queries
 * that exact id for the physical kiosk device's own queue, so changing what
 * gets written would break that. treatmentPackageStatusLabels() just maps
 * 1 => "Requested" for display on this page only, same relabel-not-rewrite
 * approach id 36 "Received" uses for its own DB-write override, minus the
 * override itself since there's no safe place to make one here without
 * touching the kiosk's shared query.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('statuses')->insertOrIgnore([
            ['id' => 37, 'StatusName' => 'Requested', 'IsActive' => '1'],
        ]);
    }

    public function down(): void
    {
        DB::table('statuses')->where('id', 37)->where('StatusName', 'Requested')->delete();
    }
};
