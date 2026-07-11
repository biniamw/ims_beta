<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_PaymentOrderItem extends Model
{
    use HasFactory;

    protected $table = "dn_payment_order_items";

    protected $fillable = [
        'payment_order_id',
        'item_id',
        'qty',
        'unit_price',
        'total_price',
        'payment_reason',
        'discount',
    ];

    public static function formatID($idVal) {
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
