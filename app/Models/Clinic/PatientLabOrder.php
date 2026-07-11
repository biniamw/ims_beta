<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientLabOrder extends Model
{
    protected $table = 'patient_lab_orders';

    protected $fillable = [
        'lab_request_id',
        'lab_investigation_id', // Points to lab_investigations.id
        'custom_value',   // Stores the slug for history/fast lookups if needed
    ];

    public function investigation(): BelongsTo
    {
        return $this->belongsTo(LabInvestigation::class, 'lab_investigation_id', 'id');
    }
}
