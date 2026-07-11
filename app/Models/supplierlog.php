<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class supplierlog extends Model
{
    use HasFactory;
    protected $table='supplierlogs';
    public $primarykey='id';
    public $timestamps=true;
    public $fillable = ['id', 'pesupllier_id','docno','istaxable','subtotal','tax','grandtotal'];
}
