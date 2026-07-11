<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class range_services_details extends Model
{
  use HasFactory;
  protected $table = 'range_services_details';
  protected $fillable = ['range_services_id', 'from', 'to', 'commission', 'statuses_id', 'remark', 'users_id'];
}
