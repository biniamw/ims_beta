<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payroll extends Model
{
    use HasFactory;
    protected $table = 'payrolls';
    public $primarykey = 'id';
    public $timestamps = true; 
    public $fillable = ['DocumentNumber', 'type','calendar_type', 'PayRangeFrom', 'PayRangeTo', 
    'pay_range_from_eth','pay_range_to_eth','PreparedBy', 'PreparedDate', 'LastEditedBy',
    'LastEditedDate','VerifiedBy','VerifiedDate','ApprovedBy','ApprovedDate', 'RejectBy', 
    'RejectDate', 'UndoRejectBy', 'UndoRejectDate','VoidBy', 'VoidDate', 'VoidReason', 
    'UndoVoidBy', 'UndoVoidDate', 'Remark','Status', 'OldStatus'];
}
