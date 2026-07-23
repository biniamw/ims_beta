<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDevice extends Model
{
    public const PURPOSE_MATERIAL_ISSUE = 'material_issue';
    public const PURPOSE_MANAGER_MONITORING = 'manager_monitoring';
    public const PURPOSE_SPA_MONITORING = 'spa_monitoring';
    public const PURPOSE_SALON_MONITORING = 'salon_monitoring';
    public const PURPOSE_CONSENT = 'consent';

    protected $table = 'store_devices';

    protected $hidden = [
        'token_hash',
        'token_encrypted',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    protected $fillable = [
        'name',
        'location_label',
        'purpose',
        'token_hash',
        'token_encrypted',
        'statuses_id',
        'last_seen_at',
        'last_seen_ip',
        'created_by_user_id',
    ];

    /**
     * References the shared `statuses` table (id 9 = Active, 10 = Inactive)
     * rather than a bare boolean column.
     */
    public function getIsActiveAttribute(): bool
    {
        return (int) $this->statuses_id === 9;
    }

    public static function purposeLabels(): array
    {
        return [
            self::PURPOSE_MATERIAL_ISSUE => 'Material Issue',
            self::PURPOSE_MANAGER_MONITORING => 'Manager Monitoring',
            self::PURPOSE_SPA_MONITORING => 'Spa Monitoring',
            self::PURPOSE_SALON_MONITORING => 'Salon Monitoring',
            self::PURPOSE_CONSENT => 'Consent Collection',
        ];
    }

    public function purposeLabel(): string
    {
        return self::purposeLabels()[$this->purpose] ?? $this->purpose;
    }

    /**
     * Kiosk page path for this device's purpose — material_issue devices
     * approve/reject via the original Store Kiosk page; the three
     * monitoring purposes all share the read-only monitor kiosk page
     * (shows Spa-only/Salon-only/both depending on purpose); consent
     * devices show the client-facing consent form queue.
     */
    public function kioskPath(): string
    {
        if ($this->purpose === self::PURPOSE_MATERIAL_ISSUE) {
            return '/store-kiosk';
        }

        if ($this->purpose === self::PURPOSE_CONSENT) {
            return '/consent-kiosk';
        }

        return '/monitor-kiosk';
    }
}
