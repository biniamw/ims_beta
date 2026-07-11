<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paymentrequest extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'paymentrequests';

    // Primary key
    protected $primaryKey = 'id';

    // Timestamps
    public $timestamps = true;

    // Guarded attributes
    protected $guarded = ['id'];

    // Fillable attributes
    protected $fillable = [
        'reference', 'poid', 'commoditype', 'commoditysource', 'commoditystatus', 'date', 'paymentmode', 
        'Amount', 'remainamount', 'status', 'oldstatus', 'memo', 'subtotal', 'tax', 'withold', 
        'grandtotal', 'netpay', 'docno', 'istaxable', 'supplier', 'paymentreference', 'paymentstatus', 
        'purpose', 'name', 'path', 'isreviewed','withitems','productypes'
    ];

    /**
     * Get the actions associated with the payment request.
     *
     * @return HasMany
     */
    public function actions(): HasMany
    {
        return $this->hasMany(actions::class, 'pageid');
    }

    /**
     * Get the payment request details (children) associated with the payment request.
     *
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Paymentrequestdetails::class, 'paymentrequestid');
    }
    /**
     * Get the items associated with the payment request.
     *
     * @return BelongsToMany
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Regitem::class, 'paymentrequestdetails', 'paymentrequestid', 'commodity')->withTimestamps();
    }
}