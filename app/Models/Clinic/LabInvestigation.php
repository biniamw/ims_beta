<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabInvestigation extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Declared explicitly to map with our migration parameters.
     *
     * @var string
     */
    protected $table = 'lab_investigations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'input_type',
        'display_order',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     * Ensures database booleans return cleanly as true/false primitives.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Get the structural parent category layout block that owns this test option.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LabCategory::class, 'category_id', 'id');
    }
}
