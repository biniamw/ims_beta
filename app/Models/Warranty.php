<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    use HasFactory;
    protected $table='warranties';
    public $primarykey='id';
    public $timestamps=true; 

    public $fillable = [
        'name',
        
    ];

}
