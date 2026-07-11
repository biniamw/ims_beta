<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_PatientSponsor extends Model
{
    use HasFactory;

    protected $table = 'dn_patient_sponsors';

    protected $fillable = [
        'patient_id',
        'sponsored_id',
        'status',
    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'sponsor')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function sponsored_customer()
    {
        return $this->belongsTo(DN_SponsoredCustomer::class, 'sponsored_id', 'id');
    }

}
