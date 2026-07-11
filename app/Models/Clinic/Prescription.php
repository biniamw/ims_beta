<?php
namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{employe,actions};

class Prescription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'dn_appointment_id',
        'medication',
        'dosage',
        'af',
        'ra',
        'remark',
        'docno',
        'status',
        'temp_status'
    ];
    /**
     * Relationship to the Appointment
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Clinic\DN_Appointment::class, 'dn_appointment_id');
    }

    public function items()
{
    return $this->hasMany(PrescriptionItem::class, 'prescription_id');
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
        return $actions->where('pagename', 'Prescription')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }
}
