<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\{employe,actions};

class DN_Patient extends Model
{
    use HasFactory;
    protected $table = 'dn_patients';

    protected $fillable = [
        'patient_id',
        'is_employee',
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'age',
        'birth_date',
        'status',
        'blood_type',
        'reg_date',
        'nationality',
        'phone_no1',
        'phone_no2',
        'email',
        'country',
        'region',
        'zone',
        'kebelle',
        'house_no',
        'street_address',
        'emergency_full_name',
        'emergency_phone_no',
        'emergency_street_address',
        'occupation',
        'marital_status',
        'religion',
        'language',
        'photo',
        'id_scan',
        'other_languages',
        'drn_no',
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

    // public function actions()
    // {
    //     $actions = $this->hasMany(actions::class, 'pageid');
    //     return $actions->where('pagename', 'patient')->orderby('id', 'desc')->get();
    // }
    public function actions()
    {
        // Define the relationship with the actions table
        $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return $actions->where('pagename', 'patient')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    // In your DN_Patient model
public function cards()
{
    return $this->hasMany(DN_PatientCard::class, 'patient_id')->orderBy('id', 'desc');
}

//     public function cards(){
//         $cards = $this->hasMany(DN_PatientCard::class, 'patient_id')->get();
//         $payments = $this->hasMany(DN_PaymentOrder::class, 'patient_id')->get();
//         // Merge collections
//         $combined = $cards->merge($payments);
//         // Sort by created_at (assuming both tables have this column)
//         return $combined->sortByDesc('created_at')->values();
// }
public function getcards() {
    // Get all card IDs for this patient in a single query
    $cardIds = DB::table('dn_patient_cards')
        ->where('patient_id', $this->id)
        ->pluck('id');

    // Return empty array if no cards exist
    if ($cardIds->isEmpty()) {
        return [];
    }

    // Main query with optimized joins and select
    $cards = DB::table('dn_patient_cards')  // Start with cards table since we know cards exist
        ->where('dn_patient_cards.patient_id', $this->id)
        ->leftJoin('dn_payment_orders', function($join) use ($cardIds) {
            $join->on('dn_payment_orders.card_id', '=', 'dn_patient_cards.id')
                ->whereIn('dn_payment_orders.card_id', $cardIds);
        })
        ->leftJoin('dn_invoices', function($join) {
            $join->on('dn_invoices.patient_id', '=', 'dn_patient_cards.patient_id')
                ->whereColumn('dn_invoices.payment_order_id', 'dn_payment_orders.id');
        })
        ->select([
            'dn_patient_cards.id as card_id',
            'dn_patient_cards.status',
            'dn_patient_cards.card_type',
            'dn_patient_cards.issued_on',
            'dn_patient_cards.expires_on',
            'dn_patient_cards.is_payable as payable',
            'dn_patient_cards.created_at as card_created_at',
            DB::raw('IFNULL(dn_payment_orders.id, "N/A") as payment_id'),
            DB::raw('IFNULL(dn_payment_orders.order_id, "N/A") as order_id'),
            DB::raw('COALESCE(dn_payment_orders.status, 0) as payment_status'),
            DB::raw('IFNULL(dn_payment_orders.waiting_no, 0) as waitingno'),
            DB::raw('IFNULL(dn_payment_orders.created_at, "") as payment_created_at'),
            DB::raw('IFNULL(dn_invoices.status, 0) as invoice_status'),
            DB::raw('IFNULL(dn_invoices.payment_type, "N/A") as payment_type'),
            DB::raw('IFNULL(dn_invoices.invoice_id, "N/A") as invoice_no'),
            // Add other fields as needed
        ])
        ->orderByDesc('dn_patient_cards.created_at')
        ->get();

    return $cards;
}
    public function active_card()
    {
        $cards = $this->hasMany(DN_PatientCard::class, 'patient_id');
        return $cards->orderBy('id', 'desc')->first();
    }

    public function first_card()
    {
        $cards = $this->hasMany(DN_PatientCard::class, 'patient_id');
        return $cards->orderBy('id', 'asc')->first();
    }

    public function relatives()
    {
        $relatives = $this->hasMany(DN_Relative::class, 'patient_id');
        return $relatives->orderby('id', 'desc')->get();
    }

    public function sponsors()
    {
        $sponsors = $this->hasMany(DN_PatientSponsor::class, 'patient_id');
        return $sponsors->orderby('id', 'desc')->get();
    }

    public function files()
    {
        $recs = $this->hasMany(DN_PatientFile::class, 'patient_id');
        return $recs->orderby('id', 'desc')->get();
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

}