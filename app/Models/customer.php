<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
