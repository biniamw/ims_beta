<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialIssueRequest extends Model
{
    protected $table = 'material_issue_requests';

    /**
     * References the shared `statuses` table (id 1 = Pending, an existing
     * row; 32 = Issued, 33 = Rejected, 34 = Store Confirmed — new rows added
     * alongside these columns) rather than a bare string column, matching
     * the app's statuses_id convention used elsewhere (e.g. store_devices).
     *
     * Lifecycle: PENDING -> STORE_CONFIRMED (store officer confirmed, stock
     * deducted) -> ISSUED (receiving therapist also confirmed — ISSUED now
     * means "fully complete", not just "store approved"). REJECTED is only
     * reachable from PENDING. RETURNED is the reverse of a full ISSUED/
     * RECEIVED — items physically came back to the store, so stock is
     * restored via a reversing stock_ledger_entries row per item (see
     * booking.php@treatmentPackageReturn).
     *
     * RECEIVED (36) is the Treatment Package page's own label for the same
     * "fully complete" end state ISSUED (32) already means — the physical
     * Store Kiosk device flow (StoreKioskController) still writes 32 as
     * before; only booking.php@treatmentPackageIssue writes 36, as a final
     * override right after reusing the same finalizeStoreConfirmation()/
     * finalizeReceiptConfirmation() logic. Both are treated as "fully
     * complete" everywhere they're checked (undo/return eligibility, etc).
     */
    public const STATUS_PENDING = 1;
    public const STATUS_ISSUED = 32;
    public const STATUS_REJECTED = 33;
    public const STATUS_STORE_CONFIRMED = 34;
    public const STATUS_RETURNED = 35;
    public const STATUS_RECEIVED = 36;
    // 12 ("Void") already exists in the shared `statuses` lookup table for
    // an unrelated feature — reused here rather than inserting a
    // duplicate row. Replaces STATUS_REJECTED for every new
    // cancel/reject-style action going forward (manual Void, auto-reject
    // on undone assignment, kiosk PIN-reject); old STATUS_REJECTED (33)
    // records are left as-is and keep displaying their original label.
    public const STATUS_VOID = 12;

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'received_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    protected $fillable = [
        'booking_service_id',
        'bookings_id',
        'services_id',
        'statuses_id',
        'created_by_user_id',
        'approved_by_employees_id',
        'approved_at',
        'signature_data',
        'rejected_by_store_device_id',
        'rejected_at',
        'reason',
        'received_by_employees_id',
        'received_at',
        'received_signature_data',
        'returned_by_employees_id',
        'returned_at',
    ];

    public function items()
    {
        return $this->hasMany(MaterialIssueItem::class);
    }
}
