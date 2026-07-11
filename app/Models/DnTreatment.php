<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DnTreatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'dn_appointment_id',
        'type',
        'content',
        'dental_chart_data',
    ];

    protected $casts = [
        'dental_chart_data' => 'array',
    ];

    /**
     * Get the recommended treatments (regitems)
     */
    public function recommendedTreatments(): BelongsToMany
    {
        return $this->belongsToMany(Regitem::class, 'dn_treatment_recommended_regitems')
                    ->withTimestamps();
    }

    /**
     * Get the agreed treatments (regitems)
     */
    public function agreedTreatments(): BelongsToMany
    {
        return $this->belongsToMany(Regitem::class, 'dn_treatment_agreed_regitems')
                    ->withTimestamps();
    }

    /**
     * Get the appointment that owns the treatment
     */
    public function appointment()
    {
        return $this->belongsTo(DnAppointment::class, 'dn_appointment_id');
    }
}
