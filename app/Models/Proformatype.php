<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proformatype extends Model
{
    use HasFactory;

    protected $table='proformatype';
    public $primarykey='id';
    public $fillable = ['name', 'isactive'];
    public $timestamps=true;

}
