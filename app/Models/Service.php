<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
  use HasFactory;
  protected $table = 'services';

  protected $fillable = [
    'ServiceName',
    'categories_id',
    'service_type',
    'commission_type',
    'range_services_id',
    'range_services',
    'duration',
    'tolerance',
    'price',
    'remark',
    'statuses_id',
    'users_id',
    'code',
  ];

  /**
   * Relationships
   */

  // public function category()
  // {
  //   return $this->belongsTo(Category::class, 'categories_id');
  // }

  // public function status()
  // {
  //   return $this->belongsTo(Status::class, 'statuses_id');
  // }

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
