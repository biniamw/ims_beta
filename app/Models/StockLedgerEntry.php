<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLedgerEntry extends Model
{
    protected $table = 'stock_ledger_entries';

    protected $casts = [
        'quantity' => 'decimal:3',
        'balance_after' => 'decimal:3',
    ];

    protected $fillable = [
        'regitems_id',
        'material_issue_request_id',
        'material_issue_item_id',
        'transaction_type',
        'quantity',
        'balance_after',
        'employees_id',
        'remark',
    ];

    public function request()
    {
        return $this->belongsTo(MaterialIssueRequest::class, 'material_issue_request_id');
    }
}
