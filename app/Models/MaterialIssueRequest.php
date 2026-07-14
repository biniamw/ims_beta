<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialIssueRequest extends Model
{
    protected $table = 'material_issue_requests';

    /**
     * References the shared `statuses` table (id 1 = Pending, an existing
     * row; 32 = Issued, 33 = Rejected — new rows added alongside this
     * column) rather than a bare string column, matching the app's
     * statuses_id convention used elsewhere (e.g. store_devices).
     */
    public const STATUS_PENDING = 1;
    public const STATUS_ISSUED = 32;
    public const STATUS_REJECTED = 33;

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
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
    ];

    public function items()
    {
        return $this->hasMany(MaterialIssueItem::class);
    }
}
