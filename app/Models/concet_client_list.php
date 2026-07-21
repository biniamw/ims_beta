<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class concet_client_list extends Model
{
  use HasFactory;

  protected $fillable = [
    'memberships_id',
    'statuses_id',
    'users_id',
    'timer',
    'service_type',
    'services_id',
    'categories_id',
    'store_devices_id',
    'booking_services_id',
  ];

  // Relationships (optional, based on foreign keys)
  public function membership()
  {
    return $this->belongsTo(Membership::class, 'memberships_id');
  }

  // public function status()
  // {
  //   return $this->belongsTo(Status::class, 'statuses_id');
  // }

  public function user()
  {
    return $this->belongsTo(User::class, 'users_id');
  }
}
