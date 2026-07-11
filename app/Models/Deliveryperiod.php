<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deliveryperiod extends Model
{
    use HasFactory;
    protected $table='deliveryperiods';
    public $primarykey='id';
    public $timestamps=true; 

    public $fillable = [
        'periodname',
        
    ];

}
