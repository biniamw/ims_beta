<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialIssueItem extends Model
{
    protected $table = 'material_issue_items';

    protected $casts = [
        'qty_requested' => 'decimal:3',
        'qty_issued' => 'decimal:3',
        'qty_returned' => 'decimal:3',
        'unit_cost_snapshot' => 'decimal:4',
    ];

    protected $fillable = [
        'material_issue_request_id',
        'regitems_id',
        'qty_requested',
        'qty_issued',
        'qty_returned',
        'unit_label',
        'unit_cost_snapshot',
    ];

    public function request()
    {
        return $this->belongsTo(MaterialIssueRequest::class, 'material_issue_request_id');
    }
}
