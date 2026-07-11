<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class concet_spa_questions_options extends Model
{
  use HasFactory;

  protected $fillable = ['name', 'concet_spa_questions_id', 'required', 'type', 'statuses_id', 'users_id', 'remark'];

  // Relationships

  public function question()
  {
    return $this->belongsTo(concet_spa_questions::class, 'concet_spa_questions_id');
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
