<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\actions;

class Prescription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'dn_appointment_id',
        'medication',
        'dosage',
        'af',
        'ra',
        'remark',
        'docno',
        'status',
        'temp_status',
        'dx'
    ];

    /**
     * Relationship to the Appointment
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(DN_Appointment::class, 'dn_appointment_id');
    }

    /**
     * Relationship to Prescription Items
     */
    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'prescription_id');
    }

    /**
     * Relationship to Actions Log
     * Filters for Prescription actions, joins users, and orders by latest
     */
    public function actions(): HasMany
    {
        return $this->hasMany(actions::class, 'pageid')
            ->where('pagename', 'Prescription')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->select('actions.*', 'users.FullName as user');
    }

    /**
     * Pad IDs with leading zeros up to 6 characters (e.g., 1 -> 000001)
     */
    public static function formatID($idVal): string
    {
        return str_pad($idVal, 6, '0', STR_PAD_LEFT);
    }
}
