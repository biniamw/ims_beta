<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabRequestDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_request_id',
        'category_type',
        'selected_items',
        'clinical_memo',
        'tooth_selections'
    ];

    // This converts the JSON database column into a PHP array automatically
protected $casts = [
    'selected_items'   => 'array',
    'tooth_selections' => 'array',
];

    public function labRequest()
    {
        return $this->belongsTo(LabRequest::class);
    }
}
