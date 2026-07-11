<?php

namespace App\Models;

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
    'signature',
    'agree',
    'concet_client_lists_id',
    'categories_id',
    'services_id',
    'agree_representative',
    'void_reasons',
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
  public function answers()
  {
    return $this->hasMany(client_concent_answer::class, 'client_concents_id');
  }

  public function user()
  {
    return $this->belongsTo(User::class, 'users_id');
  }
  public static function formatID($idVal)
  {
    $zeros = '';
    $len = strlen($idVal);
    switch ($len) {
      case 1:
        $zeros = '00000';
        break;
      case 2:
        $zeros = '0000';
        break;
      case 3:
        $zeros = '000';
        break;
      case 4:
        $zeros = '00';
        break;
      case 5:
        $zeros = '0';
        break;
      default:
        $zeros = '';
        break;
    }
    return $zeros . $idVal;
  }
}
