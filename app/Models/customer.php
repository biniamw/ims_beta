<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class customer extends Model
{
    use HasFactory;
    protected $table = 'customers';
    public $primarykey = 'id';
    public $timestamps = true; 
    protected $fillable = [
        'Name','Code','entity','CustomerCategory','is_foreigner','sector','DefaultPrice','TinNumber','VatNumber',
        'MRCNumber','VatType','Witholding','PhoneNumber','OfficePhone','EmailAddress','Address','Website','Country',
        'city','subcity','woreda','house_no','Memo','ActiveStatus','Reason','assigned_purchaser','purchase_payment_type',
        'purchase_payment_term','activity','assigned_sales_person','IsDeleted','CreditLimitPeriod','CreditLimit',
        'salesamount','IsAllowedCreditSales','CreditSalesLimitStart','CreditSalesLimitEnd','CreditSalesLimitFlag',
        'CreditSalesLimitDay','CreditSalesAdditionPercentage','SettleAllOutstanding','MinimumPurchaseAmount',
        'IsWholesaleBefore','old_code','code_mode','is_contract_expired','CreatedBy','CreatedDate','LastEditedBy','LastEditedDate'
    ];


    const CACHE_KEY = 'customer_supplier_all';

    protected static function boot()
    {
        parent::boot();

        // Clear cache when a record is created
        static::created(function ($model) {
            static::clearCache();
        });

        // Clear cache when a record is updated
        static::updated(function ($model) {
            static::clearCache();
        });

        // Clear cache when a record is deleted
        static::deleted(function ($model) {
            static::clearCache();
        });

        // Clear cache when multiple records are updated (for updateOrCreate)
        static::saved(function ($model) {
            static::clearCache();
        });

        // Clear cache when bulk operations happen
        static::saving(function ($model) {
            static::clearCache();
        });
    }

    public static function clearCache()
    {
        Cache::forget(self::CACHE_KEY);
        // If you have search caches, clear them too
        // Cache::forget('inventory_search_*');
        
        \Log::info('cache cleared');
    }

    public static function getCachedItems()
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return self::all();
        });
    }

    public static function refreshCache()
    {
        self::clearCache();
        return self::getCachedItems();
    }

    public static function updateOrCreateWithCache(array $attributes, array $values = [])
    {
        $cus = self::updateOrCreate($attributes, $values);
        // Cache is automatically cleared via model events
        return $cus;
    }

    public static function upsertWithCache(array $values, array $uniqueBy, array $update = null)
    {
        $result = self::upsert($values, $uniqueBy, $update);
        // Cache is automatically cleared via model events
        return $result;
    }
}
