<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\actions;
class DN_PatientCard extends Model
{
    use HasFactory;

    protected $table = "dn_patient_cards";

    protected $fillable = [
        'patient_id',
        'card_type',
        'issued_on',
        'expires_on',
        'remark',
        'status',
        'temp_status',
        'is_payable',
    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'patient_card')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function patient(){
        return $this->belongsTo(DN_Patient::class, 'patient_id', 'id');
    }
}
