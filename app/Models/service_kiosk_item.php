<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class service_kiosk_item extends Model
{
  use HasFactory;
  protected $table = 'service_kiosk_items';

  protected $fillable = [
    'services_id',
    'regitems_id',
    'qty',
    'unit_cost',
    'total_cost',
    'units',
    'is_issuable_to_therapist',
    'statuses_id',
    'users_id',
  ];
}
