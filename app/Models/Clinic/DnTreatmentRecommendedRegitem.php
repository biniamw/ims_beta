<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{Regitem,actions};

class DnTreatmentRecommendedRegitem extends Model
{
    protected $table = 'dn_treatment_recommended_regitems';

    protected $fillable = [
        'dn_treatment_id',
        'regitem_id',
        'status',
        'dental_chart_selections'
    ];

    /**
     * The attributes that should be cast.
     */

    /**
     * Get the treatment that owns the recommended item.
     */
    public function treatment(): BelongsTo
    {
        return $this->belongsTo(DnTreatment::class, 'dn_treatment_id');
    }

    /**
     * Get the actual registry item (The treatment definition).
     */
    public function registryItem(): BelongsTo
    {
        return $this->belongsTo(Regitem::class, 'regitem_id');
    }
}
