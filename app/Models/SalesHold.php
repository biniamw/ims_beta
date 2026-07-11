<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesHold extends Model
{
    use HasFactory;
    protected $table='sales_holds';
    public $primarykey='id';
    public $fillable = ['holdnumber','CustomerId', 'PaymentType','invoiceNo','VoucherNumber','VoucherType','VoidedDate','StoreId','SubTotal','Tax','GrandTotal','Status','Common',
                        'CustomerMRC','WitholdAmount','NetPay','Vat','Username','DiscountAmount','DiscountPercent','memo','type'];
    public $timestamps=true;

    public function customers(){
        return $this->belongsTo(customer::class,'CustomerId');
    }
    public function stores(){
        return $this->belongsTo(store::class,'StoreId');
    }

    public function items(){
        return $this->belongsToMany(Regitem::class,'salesholddetails','HeaderId','ItemId')->withTimestamps();
    }

}
