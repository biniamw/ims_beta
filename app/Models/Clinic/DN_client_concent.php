<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class client_concent extends Model
{
  use HasFactory;
  protected $table = 'client_concents';

  protected $fillable = [
    'concent_id',
    'memberships_id',
    'statuses_id',
    'users_id',
    'text_answer',
    'remark',
    'mode',
    'service_type',
  ];

  /**
   * Relationships
   */

  public function membership()
  {
    return $this->belongsTo(membership::class, 'memberships_id');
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
