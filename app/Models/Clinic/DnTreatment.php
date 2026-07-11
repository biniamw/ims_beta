<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// Import related models
use App\Models\{Regitem,actions};
class DnTreatment extends Model
{
    use HasFactory;
    protected $table = 'dn_treatments';
    protected $fillable = [
        'dn_appointment_id',
        'type',
        'docno',
        'content',
        'dental_chart_data',
        'history_of_present_content', // Add this
        'hp_dental_chart_data',      // Add this
        'status',
    ];
    protected $casts = [
        'dental_chart_data' => 'array',
    ];
    /**
     * Relationship to the Parent Appointment
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(DN_Appointment::class, 'dn_appointment_id');
    }
    public static function formatID($idVal) {
        return str_pad($idVal, 6, '0', STR_PAD_LEFT);
    }
    /**
     * Recommended Treatments Relationship
     * Pivot Table: dn_treatment_recommended_regitems
     */
public function recommendedTreatments(): BelongsToMany
{
    return $this->belongsToMany(
        Regitem::class,
        'dn_treatment_recommended_regitems',
        'dn_treatment_id',
        'regitem_id'
    )
    ->withPivot('status', 'dental_chart_selections') // CRITICAL: Add this
    ->withTimestamps();
}

public function agreedTreatments(): BelongsToMany
{
    return $this->belongsToMany(
        Regitem::class,
        'dn_treatment_agreed_regitems',
        'dn_treatment_id',
        'regitem_id'
    )
    ->withPivot('status', 'dental_chart_selections') // CRITICAL: Add this
    ->withTimestamps();
}
    /**
     * Handle cleanup of pivot tables on deletion
     */
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($treatment) {
            $treatment->recommendedTreatments()->detach();
            $treatment->agreedTreatments()->detach();
        });
    }

public function actions()
{
    // Return the relationship object itself
    return $this->hasMany(\App\Models\actions::class, 'pageid', 'id')
                ->where('pagename', 'treatment');
}

/**
 * Helper to get logs with User names for your AJAX response
 */
public function getLoggedActions()
{
    return $this->actions()
        ->join('users', 'actions.user_id', '=', 'users.id')
        ->orderBy('actions.id', 'desc')
        ->get(['actions.*', 'users.FullName as user']);
}
}
