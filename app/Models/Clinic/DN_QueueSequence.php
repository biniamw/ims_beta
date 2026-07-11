<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{employe,actions};

class DN_QueueSequence extends Model
{
    use HasFactory;
    protected $table = "dn_queue_sequences";
    protected $fillable = ['date', 'doctor_id','assign_to', 'is_priority', 'patient_id','queue_for','status','last_number'];


    public function patient() {
        return $this->belongsTo(DN_Patient::class, 'patient_id', 'id');
    }
    public function doctor() {
        return $this->belongsTo(employe::class, 'doctor_id', 'id');
    }

     public function assigned_doctor() {
        return $this->belongsTo(employe::class, 'assign_to', 'id');
    }

    }
