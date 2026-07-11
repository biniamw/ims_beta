<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class concet_spa_questions extends Model
{
  use HasFactory;

  protected $fillable = ['question', 'required', 'concet_spas_id', 'type', 'statuses_id', 'users_id'];

  // Relationships

  public function concent()
  {
    return $this->belongsTo(concet_spa::class, 'concet_spas_id');
  }

  // public function status()
  // {
  //   return $this->belongsTo(Status::class, 'statuses_id');
  // }

  public function user()
  {
    return $this->belongsTo(User::class, 'users_id');
  }

  public function options()
  {
    return $this->hasMany(concet_spa_questions_options::class, 'concet_spa_questions_id');
  }
}
