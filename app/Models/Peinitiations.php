<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Peinitiations extends Model
{
    use HasFactory;
    protected $table='peinitiations';
    public $primarykey='id';
    protected $guarded = ['id'];
    public $timestamps=true; 
    public $fillable = ['purchasevaulation_id', 'regitem_id','commudities_id','woreda_id','sampleamount','qty','proccesstype','cropyear'];
}
