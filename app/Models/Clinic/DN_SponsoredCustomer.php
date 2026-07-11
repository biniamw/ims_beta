<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_SponsoredCustomer extends Model
{
    use HasFactory;

    protected $table = 'dn_sponsored_customers';

    protected $fillable = [
        'full_name',
        'mobile_no',
        'customer_id',
        'id_attachment',
        'id_expiry_date',
        'sponsor_company_id',
        'status',
    ];

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'sponsored_customer')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    function sponsor_company()
    {
        return $this->belongsTo(DN_SponsorCompany::class, 'sponsor_company_id', 'id');
    }

}
