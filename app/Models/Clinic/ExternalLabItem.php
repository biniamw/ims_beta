<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ExternalLabItem extends Model
{
    use HasFactory;
    protected $table = 'external_lab_items';
    protected $fillable = [
        'lab_request_id',
        'item_key'
    ];
    /**
     * Relationship back to the parent Lab Request.
     */
    public function labRequest(): BelongsTo
    {
        return $this->belongsTo(LabRequest::class, 'lab_request_id');
    }
}
