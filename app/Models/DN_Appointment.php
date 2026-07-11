<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_Appointment extends Model
{
    use HasFactory;

    protected $table = "dn_appointments";

    protected $fillable = [
        'patient_id',
        'appointment_no',
        'case_type',
        'case_id',
        'appointment_type',
        'chief_complaint',
        'appointment_date',
        'appointment_time',
        'assigned_nurse',
        'nurse_room_no',
        'assigned_doctor',
        'doctor_room_no',
        'reason',
        'reschedule_reason',
        'cancelled_reason',
        'remark',
        'status',
        'temp_status',
        'forConsultancy',
        'pateintname',
        'pateintphoneno',
        'visiting_type',
        'gender',
        'istreatment',
        'appointment_mode',
        'checking_type',
    ];
      // Helper methods
    public function markAsTreatment()
    {
        $this->update(['istreament' => true]);
    }

    public function markAsNonTreatment()
    {
        $this->update(['istreament' => false]);
    }

    public function isTreatment()
    {
        return $this->istreament;
    }
    public static function formatID($idVal) {
        $zeros = '';
        $len = strlen($idVal);
        switch ($len) {
            case 1:
                $zeros = '00000';
                break;
            case 2:
                $zeros = '0000';
                break;
            case 3:
                $zeros = '000';
                break;
            case 4:
                $zeros = '00';
                break;
            case 5:
                $zeros = '0';
                break;
            default:
                $zeros = '';
                break;
        }
        return $zeros . $idVal;
    }

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'appointment')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function patient() {
        return $this->belongsTo(DN_Patient::class, 'patient_id', 'id');
    }

    public function doctor() {
        return $this->belongsTo(employe::class, 'assigned_doctor', 'id');
    }

    public function nurse() {
        return $this->belongsTo(employe::class, 'assigned_nurse', 'id');
    }

    function queue() {
        return $this->hasOne(DN_Queue::class, 'appointment_id', 'id')->latest('updated_at');
    }

    public function queues() {
        return $this->hasMany(DN_Queue::class, 'appointment_id', 'id')->latest();
    }

    public function latestQueue() {
        return $this->hasOne(DN_Queue::class, 'appointment_id', 'id')->latestOfMany();
    }

    function vital_signs() {
        return $this->hasMany(DN_VitalSign::class, 'appointment_id', 'id')->orderBy('updated_at', 'DESC');
    }

    public function getGenderTextAttribute()
    {
        return $this->gender == 1 ? 'Male' : ($this->gender == 2 ? 'Female' : 'Unknown');
    }
    // Check if this is a consultancy appointment
    public function getIsConsultancyAttribute()
    {
        return $this->patient_id === null || $this->forConsultancy == 1;
    }
    // Get patient name (either from relationship or direct field)
    public function getPatientNameAttribute()
    {
        if ($this->patient_id && $this->patient) {
            return $this->patient->getFullNameAttribute(); // Adjust based on your patient model
        }
        return $this->pateintname ?? $this->patient_name ?? 'N/A';
    }
    // Get patient phone (either from relationship or direct field)
    public function getPatientPhoneAttribute()
    {
        if ($this->patient_id && $this->patient) {
            return $this->patient->phone_number ?? 'N/A'; // Adjust based on your patient model
        }
        return $this->pateintphoneno ?? $this->patient_phone ?? 'N/A';
    }
    public function treatments()
    {
        return $this->hasMany(DnTreatment::class, 'dn_appointment_id');
    }

    public function radiography()
    {
        return $this->hasMany(RadiographyRequest::class, 'dn_appointment_id');
    }

    // Define the "Latest" specific relationship
public function latestRadiography()
{
    return $this->hasOne(RadiographyRequest::class, 'appointment_id')->latestOfMany();
}
    /**
     * Get treatments by type
     */
    public function treatmentsByType($type)
    {
        return $this->treatments()->where('type', $type)->get();
    }


}