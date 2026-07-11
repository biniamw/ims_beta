<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class praction extends Model
{
    use HasFactory;
    protected $table='praction';
    public $primarykey='id';
    protected $guarded = ['id'];
    public $timestamps=true; 
    public $fillable = ['purequest_id', 'action'];

    public function purequest(){
        return $this->belongsTo(purchaseRequest::class);
    }
}
