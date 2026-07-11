<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customerfq extends Model
{
    use HasFactory;
    protected $table='customer_rfq';
    public $primarykey='id';
    public $timestamps=true; 
    public $fillable = ['rfq_id','customer_id','status','phonenumber','contactperson','date','isaddorder'];
}
