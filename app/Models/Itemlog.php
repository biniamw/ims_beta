<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itemlog extends Model
{
    use HasFactory;
    protected $table='itemlogs';
    public $primarykey='id';
    public $fillable = ['regitem_id', 'retailprice', 'wholesaleprice', 'newretailprice', 'newwholesaleprice', 'type', 'percent','changedby'];
    public $timestamps=true;

    public function proforma(){
        return $this->belongsTo(Regitem::class);
    }
}
