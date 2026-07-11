<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ingredients_terapist extends Model
{
  use HasFactory;
  protected $fillable = [
    'services_id',
    'range_services_id',
    'remark',
    'statuses_id',
    'users_id',
    'ref_number',
    'is_range',
  ];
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
