<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use App\Models\employe;
use App\Models\actions;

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
        'appointment_given_for',
        'dental_chart',
        'is_end',
        'havecase',
        'isrequest',
        'is_priority',
    ];

    /**
     * The "booted" method of the model.
     * Automatically invalidates cached grid datasets when changes happen.
     */

    /*
    |--------------------------------------------------------------------------
    | Helper Utilities
    |--------------------------------------------------------------------------
    */

    public function markAsTreatment()
    {
        $this->update(['istreatment' => true]);
    }

    public function markAsNonTreatment()
    {
        $this->update(['istreatment' => false]);
    }

    public function isTreatment()
    {
        return (bool) $this->istreatment;
    }

    /**
     * Formats IDs to 6 digits padded with leading zeros cleanly.
     */
    public static function formatID($idVal)
    {
        return str_pad($idVal, 6, '0', STR_PAD_LEFT);
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    // public function getGenderTextAttribute()
    // {
    //     return match ((int)$this->gender) {
    //         1       => 'Male',
    //         2       => 'Female',
    //         default => 'Unknown',
    //     };
    // }

    public function getIsConsultancyAttribute()
    {
        return $this->patient_id === null || (int)$this->forConsultancy === 1;
    }

    public function getPatientNameAttribute()
    {
        if ($this->patient_id && $this->patient) {
            // Falls back to checking custom patient model name strategies cleanly
            return method_exists($this->patient, 'getFullNameAttribute')
                ? $this->patient->getFullNameAttribute()
                : ($this->patient->full_name ?? trim("{$this->patient->first_name} {$this->patient->middle_name} {$this->patient->last_name}"));
        }
        return $this->pateintname ?? 'N/A';
    }

    public function getPatientPhoneAttribute()
    {
        if ($this->patient_id && $this->patient) {
            return $this->patient->phone_number ?? $this->patient->phone_no1 ?? 'N/A';
        }
        return $this->pateintphoneno ?? 'N/A';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationship Definition Rules Map
    |--------------------------------------------------------------------------
    */

    public function actions()
    {
        // Returns the relationship query builder cleanly without premature completion compilation execution
        return $this->hasMany(actions::class, 'pageid')
            ->where('pagename', 'appointment')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->select('actions.*', 'users.FullName as user');
    }

    public function patient()
    {

        return $this->belongsTo(DN_Patient::class)->withDefault([
            'name' => 'N/A',
        ]);
    }

    public function doctor()
    {

        return $this->belongsTo(employe::class)->withDefault([
            'name' => 'N/A',
        ]);
    }

    public function nurse()
    {
        return $this->belongsTo(employe::class, 'assigned_nurse', 'id');
    }

    public function queue()
    {
        return $this->hasOne(DN_Queue::class, 'appointment_id', 'id')->latest('updated_at');
    }

    public function queues()
    {
        return $this->hasMany(DN_Queue::class, 'appointment_id', 'id')->latest();
    }

    public function latestQueue()
    {
        return $this->hasOne(DN_Queue::class, 'appointment_id', 'id')->latestOfMany();
    }

    public function vital_signs()
    {
        return $this->hasMany(DN_VitalSign::class, 'appointment_id', 'id')->orderBy('updated_at', 'DESC');
    }

    public function treatments()
    {
        return $this->hasMany(DnTreatment::class, 'dn_appointment_id');
    }

    public function radiography()
    {
        return $this->hasMany(RadiographyRequest::class, 'dn_appointment_id');
    }

    public function latestRadiography()
    {
        return $this->hasOne(RadiographyRequest::class, 'appointment_id')->latestOfMany();
    }

    public function labRequests()
    {
        return $this->hasMany(LabRequest::class, 'dn_appointment_id');
    }

    public function dentalcases()
    {
        return $this->hasMany(DentalCase::class, 'dn_appointment_id', 'id')->orderBy('updated_at', 'DESC');
    }

    /**
     * Accessor for the latest case number (returns 'N/A' if missing)
     */
    public function getLatestCaseNoAttribute()
    {
        return $this->dentalcases->first()?->case_no ?? 'N/A';
    }

    public function cases()
    {
        return $this->belongsToMany(DentalCase::class, 'appointment_case', 'dn_appointment_id', 'case_id')
            ->withPivot('title', 'description')
            ->withTimestamps();
    }

    /**
     * Direct context filters query wrapper scoping.
     */
    public function scopeTreatmentsByType($query, $type)
    {
        return $this->treatments()->where('type', $type);
    }
}
