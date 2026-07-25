<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabRequest extends Model
{
    use HasFactory;
protected $fillable = [
        'dn_appointment_id',
        'laboratory_type',
        'doctor_id',
        'laboratory_id', // Represents the technician/laboratorist
        'room_number',
        'priority',
        'result_date',

        // External Fields
        'lab_items',
        'cross_match_units',
        'histopathology_notes',
        'microbiology_notes',
        'other_notes',

        // Internal Base Fields
        'submission_chart',
        'submission_memo',
        'doctor_chart',
        'doctor_note',
        'status',
        'tempstatus'
    ];
    protected $casts = [
        'lab_items'   => 'array',
        'result_date' => 'date:Y-m-d',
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
        $actions = $this->hasMany(\App\Models\actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'LabRequest')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function laboratorist(): BelongsTo
    {
        // Adjust model/table name if needed (e.g., User::class, 'user_id')
        return $this->belongsTo(\App\Models\employe::class, 'laboratory_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(\App\Models\employe::class, 'doctor_id');
    }

    public function details()
{
    // You must provide the full path or import it at the top
    return $this->hasMany(\App\Models\Clinic\LabRequestDetail::class);
}

/**
     * Helper accessor to get the human-readable text for laboratory type
     */
    public function getLaboratoryTypeUnwrappedAttribute(): string
    {
        $type = strtolower($this->laboratory_type);
        if ($type === '1' || $type === 'external') {
            return 'External Lab';
        }
        return 'Internal Lab';
    }

}
