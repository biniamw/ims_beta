<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class afmembers extends Model
{
    use HasFactory;
    protected $table='afmembers';
    public $primarykey='id';
    public $fillable = ['firstname','middlename','lastname','phone','status','amount',
                        'support','qrcode','total'
                            ];
    public $timestamps=true;
}
