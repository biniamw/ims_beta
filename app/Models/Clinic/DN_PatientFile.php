<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_PatientFile extends Model
{
    use HasFactory;

    protected $table = "dn_patient_files";

    protected $fillable = [
        'patient_id',
        'path',
        'description',
        'upload_date',
        'status',
        'temp_status',
    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'file')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

}
