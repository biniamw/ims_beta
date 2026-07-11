<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proformalog extends Model
{
    use HasFactory;
    protected $table='proformalogs';
    public $primarykey='id';
    public $fillable = ['proforma_id', 'status', 'emailto', 'Date', 'Expiredate', 'Extendedate', 'extendday','username'];
    public $timestamps=true;

    public function proforma(){
        return $this->belongsTo(Proforma::class);
    }


}
