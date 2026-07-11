<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabCategory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Since we didn't use the standard pluralization naming convention 'lab_categories',
     * we explicitly declare the custom table name here.
     *
     * @var string
     */
    protected $table = 'lab_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'theme_color',
        'display_order',
    ];

    /**
     * Get the active investigation items belonging to this category container card.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function investigations(): HasMany
    {
        // If your LabInvestigation model is also inside the Clinic folder, map it here:
        return $this->hasMany(LabInvestigation::class, 'category_id', 'id');
    }
}
