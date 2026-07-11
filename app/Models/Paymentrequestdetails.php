<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paymentrequestdetails extends Model
{
    use HasFactory;
    protected $table='paymentrequestdetails';
    public $primarykey='id';
    protected $guarded = ['id'];
    public $timestamps=true; 
    public $fillable = ['paymentrequestid','grn','piv','status','paidamount','paymentreference','commodity','grade','proccesstype','cropyear','uom','totalkg','nofbag','bagwieght','ton','price','total','feresula','netkg','recieveid'];
}
