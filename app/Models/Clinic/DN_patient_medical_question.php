<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{employe,actions,User};
class DN_patient_medical_question extends Model
{
use HasFactory;
protected $table = 'dn_patient_medical_questions';
protected $fillable = ['concent_id', 'memberships_id', 'statuses_id', 'users_id', 'text_answer', 'remark', 'mode', 'categories_id', 'services_id', 'manual_signature'];
/**
 * Relationships
 */
public function membership()
{
    return $this->belongsTo(membership::class, 'memberships_id');
}

// public function status()
// {
//   return $this->belongsTo(Status::class, 'statuses_id');
// }

public function user()
{
    return $this->belongsTo(User::class, 'users_id');
}

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'med_quest')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function medicalQuestion()
    {
        // 1. Target Model: DN_medical_question
        // 2. Foreign Key: medical_question_id (on this table)
        // 3. Owner Key: id (on the master questions table)
        return $this->belongsTo(DN_medical_question::class, 'medical_question_id', 'id');
    }

    public static function encoder($userId)
    {
        $user = \App\Models\User::find($userId);
        return $user ? $user->name : '---';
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

    public function appointment(): BelongsTo
    {
        // Assuming your Appointment model is named DnAppointment
        return $this->belongsTo(DN_Appointment::class, 'appointment_id');
    }

    public function doctor() {
        return $this->belongsTo(employe::class, 'doctor_id', 'id');
    }
}
