<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class membership extends Model
{
  use HasFactory;
  protected $table = 'memberships';
  public $primarykey = 'id';
  protected $fillable = [
    'MemberId',
    'Name',
    'first_name',
    'middle_name',
    'last_name',
    'TinNumber',
    'states_id',
    'Nationality',  
    'name_title',
    'age',
    'Country',
    'cities_id',
    'subcities_id',
    'Woreda',
    'Location',
    'Mobile',
    'Phone',
    'Email',
    'ResidanceId',
    'PassportNo',
    'DOB',
    'Occupation',
    'Gender',
    'IdentificationId',
    'HealthStatus',
    'Memo',
    'Picture',
    'Status',
    'CreatedBy',
    'CreatedDate',
    'LastEditedBy',
    'LastEditedDate',
    'EmergencyName',
    'EmergencyMobile',
    'EmergencyLocation',
    'LoyalityStatus',
    'DateOfJoining',
    'devices_id',
    'PersonUUID',
    'LeftThumb',
    'LeftIndex',
    'LeftMiddle',
    'LeftRing',
    'LeftPinky',
    'RightThumb',
    'RightIndex',
    'RightMiddle',
    'RightRing',
    'RightPinky',
    'marital_status',
    'religion',
    'concent_fill',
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
