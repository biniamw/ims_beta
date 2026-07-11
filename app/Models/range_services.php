<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class range_services extends Model
{
  use HasFactory;
  protected $table = 'range_services';

  protected $fillable = ['name', 'description', 'remark', 'categories_id', 'statuses_id', 'users_id'];
}
