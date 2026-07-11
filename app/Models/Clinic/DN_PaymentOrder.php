<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{actions,customer,store};

class DN_PaymentOrder extends Model
{
    use HasFactory;

    protected $table = "dn_payment_orders";

    protected $fillable = [
        'order_id',
        'patient_id',
        'card_id',
        'invoice_to',
        'waiting_no',
        'order_date',
        'sub_total',
        'tax',
        'grand_total',
        'withhold',
        'vat',
        'net_pay',
        'no_of_services',
        'payable_amount',
        'remaining_amount',

        'invoice_type',
        'process_type',
        'pos_id',
        'payment_type',
        'receipt_type',
        'receipt_no',
        'fs_no',
        'doc_no',
        'mrc_no',

        'remark',
        'invoice_date',
        'invoice_remark',
        'status',
        'temp_status',
        'waiting_date',
        'total_discount',
        'hold_this_payment',
        'have_invoice',
        'fyear',
        'credit_amount',
        'cash_amount',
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

    public function waitningactions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');
        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'dn_payment_order_waiting')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'dn_payment_order')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function items() {
        return $this->hasMany(DN_PaymentOrderItem::class, 'payment_order_id', 'id');
    }

    public function patient() {
        return $this->belongsTo(DN_Patient::class, 'patient_id', 'id');
    }

    public function invoice_to() {
        return $this->belongsTo(customer::class, 'invoice_to', 'id');
    }
    public function station() {
        return $this->belongsTo(store::class, 'pos_id', 'id');
    }
    public function invoice() {
        return $this->hasOne(DN_Invoice::class, 'payment_order_id', 'id');
    }
}
