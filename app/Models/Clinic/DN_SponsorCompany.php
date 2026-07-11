<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_SponsorCompany extends Model
{
    use HasFactory;

    protected $table = 'dn_sponsor_companies';

    protected $fillable = [
        'sponsor_type',
        'company_name',
        'contract_no',
        'contract_duration',
        'contract_start_date',
        'contract_end_date',
        'contract_attachment',
        'status',

    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'sponsor_company')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function sponsored_customers()
    {
        return $this->hasMany(DN_SponsoredCustomer::class, 'sponsor_company_id', 'id');
    }
}
