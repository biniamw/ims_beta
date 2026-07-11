<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_Relative extends Model
{
    use HasFactory;

    protected $table = "dn_relatives";

    protected $fillable = [
        'patient_id',
        'relative_id',
        'type',
        'relation',
    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'relative')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public static function person($personId, $type)
    {
        if ($type == config('dn_constants.patient_relative_type')) {
            $pt = DN_Patient::find($personId);
            $pers = [
                'name' => $pt->first_name . ' ' . $pt->middle_name . ' ' . $pt->last_name,
                'mobile' => $pt->phone_no1 . ', ' . $pt->phone_no2,
            ];
            return $pers;
        }
        if ($type == config('dn_constants.employee_relative_type')) {
            $emp = employe::find($personId);
            $pers = [];
            if ($emp) {
                $pers = [
                    'name' => $emp->Name,
                    'mobile' => $emp->Mobile,
                ];
            }
            return $pers;
        }
        return [];
    }

}
