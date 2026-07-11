<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class client_module extends Model
{
  use HasFactory;

  protected $table = 'clients_modules';

   protected $fillable = ['memberships_id', 'modules_id', 'statuses_id', 'start_date', 'users_id', 'remark'];


  // Relationships (optional, depending on your usage)
  public function membership()
  {
    return $this->belongsTo(Membership::class, 'memberships_id');
  }

  public function module()
  {
    return $this->belongsTo(Module::class, 'modules_id');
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
