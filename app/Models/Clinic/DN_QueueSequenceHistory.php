<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{employe,actions};
class DN_QueueSequenceHistory extends Model
{
    use HasFactory;
    protected $table = 'dn_queue_sequence_history';
    protected $fillable = [
        'appointment_id',
        'date',
        'doctor_id',
        'assign_to',
        'patient_id',
        'queue_for',
        'status',
        'last_number',
        'is_priority',
        'action_by'
    ];
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(DN_Appointment::class, 'appointment_id');
    }
    public function patient(): BelongsTo
    {
        return $this->belongsTo(DN_Patient::class, 'patient_id');
    }


    public function assigned_doctor() {
        return $this->belongsTo(employe::class, 'assign_to', 'id');
    }
    public function doctor() {
        return $this->belongsTo(employe::class, 'doctor_id', 'id');
    }
}
