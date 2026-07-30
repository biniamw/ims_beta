<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\actions;

class DN_Patient extends Model
{
    use HasFactory;

    protected $table = 'dn_patients';
    public const CACHE_KEY = 'all_patients_list';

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

    protected $appends = ['full_name'];

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public static function formatID($idVal): string
    {
        return str_pad((string)$idVal, 6, '0', STR_PAD_LEFT);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    // -------------------------------------------------------------------------
    // Relationships (Standard Eloquent Pattern)
    // -------------------------------------------------------------------------

    public function actions(): HasMany
    {
        return $this->hasMany(actions::class, 'pageid')
            ->where('pagename', 'patient')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->select(['actions.*', 'users.FullName as user']);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(DN_PatientCard::class, 'patient_id')->orderBy('id', 'desc');
    }

    public function active_card(): HasOne
    {
        return $this->hasOne(DN_PatientCard::class, 'patient_id')->latestOfMany('id');
    }

    public function first_card(): HasOne
    {
        return $this->hasOne(DN_PatientCard::class, 'patient_id')->oldestOfMany('id');
    }

    public function relatives(): HasMany
    {
        return $this->hasMany(DN_Relative::class, 'patient_id')->orderBy('id', 'desc');
    }

    public function sponsors(): HasMany
    {
        return $this->hasMany(DN_PatientSponsor::class, 'patient_id')->orderBy('id', 'desc');
    }

    public function files(): HasMany
    {
        return $this->hasMany(DN_PatientFile::class, 'patient_id')->orderBy('id', 'desc');
    }

    // -------------------------------------------------------------------------
    // Complex Query Methods
    // -------------------------------------------------------------------------

    public function getcards()
    {
        $cardIds = DB::table('dn_patient_cards')
            ->where('patient_id', $this->id)
            ->pluck('id');

        if ($cardIds->isEmpty()) {
            return collect();
        }

        return DB::table('dn_patient_cards')
            ->where('dn_patient_cards.patient_id', $this->id)
            ->leftJoin('dn_payment_orders', function ($join) use ($cardIds) {
                $join->on('dn_payment_orders.card_id', '=', 'dn_patient_cards.id')
                    ->whereIn('dn_payment_orders.card_id', $cardIds);
            })
            ->leftJoin('dn_invoices', function ($join) {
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
            ])
            ->orderByDesc('dn_patient_cards.created_at')
            ->get();
    }

    // -------------------------------------------------------------------------
    // Cache Management & Model Observers
    // -------------------------------------------------------------------------

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            static::clearCache();
        });

        static::deleted(function ($model) {
            static::clearCache();
        });

    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
