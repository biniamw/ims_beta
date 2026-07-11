<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class concet_spa extends Model
{
  use HasFactory;

  protected $fillable = [
    'language',
    'title',
    'description',
    'categories_id',
    'services_id',
    'remark',
    'statuses_id',
    'service_type',
    'users_id',
  ];

  // Relationships
  public function questions()
  {
    return $this->hasMany(concet_spa_questions::class, 'concet_spas_id');
  }
  public function user()
  {
    return $this->belongsTo(User::class, 'users_id');
  }
}
