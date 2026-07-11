<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{employe,actions};

class DN_Queue extends Model
{
    use HasFactory;
    protected $table = "dn_queues";

    protected $fillable = [
        'queue_id',
        'queue_no',
        'patient_id',
        'appointment_id',
        'check_in_time',
        'call_time',
        'in_chair_time',
        'out_chair_time',
        'assigned_doctor',
        'doctor_room_no',
        'queue_for',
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

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'queue')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }
    function appointment() {
        return $this->belongsTo(DN_Appointment::class, 'appointment_id', 'id');
    }

    public function doctor() {
        return $this->belongsTo(\App\Models\employe::class, 'assigned_doctor', 'id');
    }
}
