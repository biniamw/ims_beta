<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\actions;
class RadiographyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'doc_no',
        'dn_appointment_id',
        'radiologist_id',
        'room_number',
        'examination_type',
        'request_notes',
        'dental_chart_data',
        'priority',
        'examination_date',
        'status',
        'tempstatus',
        'x_ray_images',
        'findings',
        'radiography_finding',
        'x_ray_memo',
        'doctor_id',
        'radiography_chart',
        'finding_chart',
        'suggestion'
    ];
    /*
     * Get the appointment that owns the radiography request.
     */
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
        return $this->belongsTo(\App\Models\employe::class, 'radiologist_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(\APP\Models\employe::class, 'doctor_id');
    }

    public static function formatID($idVal) {
        return str_pad($idVal, 6, '0', STR_PAD_LEFT);
    }

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'radiography_request')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function details()
{
    return $this->hasMany(RadiographyRequestDetail::class, 'radiography_request_id');
}
}
