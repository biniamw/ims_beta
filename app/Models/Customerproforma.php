<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customerproforma extends Model
{
    use HasFactory;
    protected $table='customer_proforma';
    public $primarykey='id';
    public $timestamps=true; 
    public $fillable = ['proforma_id','customer_id','status','proformaNumber'];
}
