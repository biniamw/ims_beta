<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class RadiographyRequestDetail extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'radiography_request_id',
        'category_key',
        'clinical_memo',
        'selected_examinations',
        'dental_chart_data'
    ];

    // This converts the JSON database columns into PHP arrays automatically
    protected $casts = [
        'selected_examinations' => 'array',
        'dental_chart_data' => 'array',
    ];

    public function parentRequest()
    {
        return $this->belongsTo(RadiographyRequest::class, 'radiography_request_id');
    }
}
