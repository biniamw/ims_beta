<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ingredients_service extends Model
{
  use HasFactory;
  protected $table = 'ingredients_services';

  protected $fillable = [
    'services_id',
    'regitems_id',
    'ingredients_terapists_id',
    'qty',
    'unit_cost',
    'total_cost',
    'units',
    'statuses_id',
    'remark',
    'statuses_id',
    'users_id',
    'is_issuable_to_therapist',
  ];
}
