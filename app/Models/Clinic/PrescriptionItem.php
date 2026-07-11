<?php

namespace App\Models\Clinic; // Ensure this matches your folder path

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{employe,actions,Regitem};

class PrescriptionItem extends Model
{
    use HasFactory;

    protected $table = 'prescription_items';

    protected $fillable = [
        'prescription_id',
        'regitem_id',
        'medication',
        'dosage',
        'af',
        'ra',
        'remarks',
        'duration'
    ];
    public function prescription()
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }
    public function regitem()
    {
        return $this->belongsTo(Regitem::class, 'regitem_id');
    }
}
