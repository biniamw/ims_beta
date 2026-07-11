<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesuplliers extends Model
{
    use HasFactory;

    protected $table='pesuplliers';
    public $primarykey='id';
    protected $guarded = ['id'];
    public $timestamps=true; 
    public $fillable = ['purchasevaulation_id', 'customers_id','code','phone','recievedate','status','oldstatus'];

    public function pedetailsavedata(){
        return $this->hasMany(Purchasevaulationdetail::class,'pesupllier_id','id');
    }
}
