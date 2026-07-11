<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paymentype extends Model
{
    use HasFactory;
    protected $table='paymentypes';
    public $primarykey='id';
    public $fillable = ['name', 'isactive'];
    public $timestamps=true;
}
