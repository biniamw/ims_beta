<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commision_employe extends Model
{
  use HasFactory;
  protected $table = 'commision_employes';

  protected $fillable = ['employes_id', 'service_id', 'users_id', 'price', 'date', 'remark', 'statuses_id'];
}
