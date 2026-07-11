<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creditlogs extends Model
{
    use HasFactory;
    protected $table='creditlogs';
    public $primarykey='id';
    public $fillable = [
        'customer_id','sale_id','salesdate','setlementdate','dayremain','scores'
    ];
    public function sales(){
        return $this->belongsTo(Sales::class,'sale_id');
    }

}
