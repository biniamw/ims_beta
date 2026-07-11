<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commision_employe_details extends Model
{
  use HasFactory;
  protected $table = 'commision_employe_details';

  protected $fillable = [
    'employes_id',
    'commision_employes_id',
    'service_id',
    'users_id',
    'price',
    'date',
    'remark',
    'statuses_id',
  ];
}
