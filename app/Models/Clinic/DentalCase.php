<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{employe,actions};

class DentalCase extends Model
{
    use HasFactory,SoftDeletes;



    protected $table = 'cases';
    protected $fillable = [
        'dn_appointment_id', 'dn_patient_id', 'doctor_id','case_no', 'title',
        'description','start_date', 'end_date', 'total_estimated_cost',
        'priority','status','old_status'
    ];
    /*
     * Get the appointment that owns the radiography request.
     */
public function dn_appointments()
{
    // 1. The related model is DN_Appointment
    // 2. The table is 'appointment_case'
    // 3. The 'foreignPivotKey' is 'case_id' (current model's ID in pivot)
    // 4. The 'relatedPivotKey' is 'dn_appointment_id' (target model's ID in pivot)
    return $this->belongsToMany(DN_Appointment::class, 'appointment_case', 'case_id', 'dn_appointment_id')
                ->withPivot('title', 'description')
                ->withTimestamps();
}

    public function appointment(): BelongsTo
    {
        // Assuming your Appointment model is named DnAppointment
        return $this->belongsTo(DN_Appointment::class, 'dn_appointment_id');
    }

    /**
     * Get the radiologist assigned to the request.
     */
    public function radiologist(): BelongsTo
    {
        // Adjust model/table name if needed (e.g., User::class, 'user_id')
        return $this->belongsTo(employe::class, 'radiologist_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(employe::class, 'doctor_id');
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
        return $actions->where('pagename', 'cases')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc');
    }
}
