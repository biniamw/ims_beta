<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class terapist_service extends Model
{
  use HasFactory;
  protected $table = 'terapist_services';

  protected $fillable = [
    'services_id',
    'employes_id',
    'range_exist',
    'terapist',
    'ingredients_terapists_id',
    'to',
    'qty',
    'commission',
    'total_commission',
    'grand_total',
    'remark',
    'statuses_id',
    'users_id',
  ];
}
