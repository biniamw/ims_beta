<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
  use HasFactory;

  protected $table = 'modules';

  protected $fillable = ['name', 'statuses_id', 'users_id', 'remark', 'icon'];

  // // Relationships
  // public function status()
  // {
  //   return $this->belongsTo(Status::class, 'statuses_id');
  // }

  public function user()
  {
    return $this->belongsTo(User::class, 'users_id');
  }
}
