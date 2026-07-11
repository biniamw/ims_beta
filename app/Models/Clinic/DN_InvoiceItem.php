<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_InvoiceItem extends Model
{
    use HasFactory;

    protected $table = "dn_invoice_items";

    protected $fillable = [
        'invoice_id',
        'item_id',
        'qty',
        'unit_price',
        'total_price',
        'payment_reason',
        'discount',
    ];

}
