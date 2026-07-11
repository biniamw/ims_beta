<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'dn_appointment_id',
        'laboratory_type',
        'fixed_rosthodontics',
        'fixed_rosthodontics_chart',
        'removable_prostodontics',
        'removable_prostodontics_chart',
        'implant_supported_prosthodontics',
        'implant_supported_prosthodontics_chart',
        'additional_notes',
        'status',
        'tempstatus',
        'labno',
        'laboratory_id',
        'doctor_id',
        'room_number',
        'priority',
        'result_date',
        'submission_memo',
        'submission_chart',
        'images'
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

    public function appointment()
    {
        return $this->belongsTo(DN_Appointment::class, 'dn_appointment_id');
    }

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'LabRequest')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function laboratorist(): BelongsTo
    {
        // Adjust model/table name if needed (e.g., User::class, 'user_id')
        return $this->belongsTo(employe::class, 'laboratory_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(employe::class, 'doctor_id');
    }

}