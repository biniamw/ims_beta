<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class DN_VitalSign extends Model
{
    use HasFactory;

    protected $table = 'dn_vital_signs';

    protected $fillable = [
        'vital_sign_id',
        'appointment_id',
        'blood_pressure',
        'pulse',
        'blood_sugar_level',
        'random_blood_sugar',
        'weight',
        'temperature',
        'encoded_by',
        'expires_on',
        'remark',
        'status',
        'temp_status',
    ];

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
    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'vital_sign')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }
    function encoder() {
        return $this->belongsTo(User::class, 'encoded_by', 'id');
    }

}