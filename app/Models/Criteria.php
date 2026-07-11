<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;
    protected $table='criterias';
    public $primarykey='id';
    public $timestamps=true; 
    protected $fillable = ['Name','point'];
}
