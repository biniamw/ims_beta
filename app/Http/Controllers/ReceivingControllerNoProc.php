<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\customer;
use App\Models\mrc;
use App\Models\Regitem;
use App\Models\receivinghold;
use App\Models\receivingholddetail;
use App\Models\receiving;
use App\Models\receivingdetail;
use App\Models\serialandbatchnum_temp;
use App\Models\serialandbatchnum;
use App\Models\transaction;
use App\Models\uom;
use App\Models\store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;

class ReceivingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $curdate=Carbon::today()->toDateString();
        $setting=DB::table('settings')->latest()->first();
        $customerSrc=DB::select('select * from customers where CustomerCategory!="Customer" and CustomerCategory!="Person" and ActiveStatus="Active" and IsDeleted=1 order by Name asc');
        $storeSrc=DB::select('SELECT DISTINCT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1 AND stores.ActiveStatus="Active" AND stores.IsDeleted=1');
        $itemSrc=DB::select('select * from regitems where ActiveStatus="Active" and Type!="Service" and IsDeleted=1 order by Name ASC');
        $itemSrcs=DB::select('select * from regitems where ActiveStatus="Active" and Type!="Service" and IsDeleted=1 order by Name ASC');
        $itemSrced=DB::select('select * from regitems where ActiveStatus="Active" and Type!="Service" and IsDeleted=1 order by Name ASC');
        $itemSrcedho=DB::select('select * from regitems where ActiveStatus="Active" and Type!="Service" and IsDeleted=1 order by Name ASC');
        $itemSrcAddHold=DB::select('select * from regitems where ActiveStatus="Active" and Type!="Service" and IsDeleted=1 order by Name ASC');
        $purchaser=DB::select('select * from users where IsPurchaser=1 and id>1');
        $brand=DB::select('select * from brands where ActiveStatus="Active" and IsDeleted=1');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $counrtys=DB::select('select Name from country ORDER BY Name ASC');
        $vats=DB::select('select * from vat');
        $witholds=DB::select('select * from withold');     


        if($request->ajax()) {
            return view('inventory.receiving',['setting'=>$setting,'customerSrc'=>$customerSrc,'storeSrc'=>$storeSrc,'itemSrc'=>$itemSrc,'itemSrcs'=>$itemSrcs,'itemSrcAddHold'=>$itemSrcAddHold,'purchaser'=>$purchaser,'user'=> $user,'brand'=>$brand,'fiscalyears'=>$fiscalyears,'itemSrced'=>$itemSrced,'itemSrcedho'=>$itemSrcedho,'curdate'=>$curdate,'counrtys'=>$counrtys,'vats'=>$vats,'witholds'=>$witholds])->renderSections()['content'];
        }
        else{
            return view('inventory.receiving',['setting'=>$setting,'customerSrc'=>$customerSrc,'storeSrc'=>$storeSrc,'itemSrc'=>$itemSrc,'itemSrcs'=>$itemSrcs,'itemSrcAddHold'=>$itemSrcAddHold,'purchaser'=>$purchaser,'user'=> $user,'brand'=>$brand,'fiscalyears'=>$fiscalyears,'itemSrced'=>$itemSrced,'itemSrcedho'=>$itemSrcedho,'curdate'=>$curdate,'counrtys'=>$counrtys,'vats'=>$vats,'witholds'=>$witholds]);
        }
    }

    public function showRecevingData()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $rechide='';
        if($users->can('Receiving-Hide'))
        {
            $rechide='1';
        }  
        else
        {
            $rechide='0';
        }
        $accepted=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivings.PaymentType,receivings.VoucherStatus,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,if(receivings.Status="Void",concat(receivings.Status,"(",receivings.StatusOld,")"),receivings.Status) AS Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.SubTotal,receivings.Tax,receivings.GrandTotal,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.Memo,receivings.IsHide,receivings.InvoiceNumber,receivings.created_at,stores.IsOnCount FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.IsHide=0 AND receivings.fiscalyear='.$fiscalyr.' AND receivings.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1) UNION SELECT receivings.id,receivings.Type,receivings.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivings.PaymentType,receivings.VoucherStatus,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,if(receivings.Status="Void",concat(receivings.Status,"(",receivings.StatusOld,")"),receivings.Status) AS Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.SubTotal,receivings.Tax,receivings.GrandTotal,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.Memo,receivings.IsHide,receivings.InvoiceNumber,receivings.created_at,stores.IsOnCount FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.IsHide=1 AND "'.$rechide.'"=1 AND receivings.fiscalyear='.$fiscalyr.' AND receivings.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1)');
        if(request()->ajax()) {
            return datatables()->of($accepted)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $unvoidvlink='';
                $voidlink='';
                $witholdln='';
                $editln='';
                $println='';
                $hideln='';
                $showln='';
                if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Checked)'||$data->Status=='Void(Confirmed)')
                {
                    if($user->can('Receiving-Void'))
                    {
                        $unvoidvlink= '<a class="dropdown-item undovoidlnbtn" onclick="undovoidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->StatusOld.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    } 
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';  
                    $voidlink='';
                    $editln='';
                    $witholdln='';
                }
                else if($data->Status=='Confirmed')
                {
                    if($user->can('Edit-Confirmed-Document'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Receiving-Confirm') && $user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    } 
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }   
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status=='Checked')
                {
                    if($user->can('Receiving-Check') && $user->can('Receiving-Edit'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    if($user->can('Receiving-Check') && $user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }    
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status=='Pending')
                {
                    if($user->can('Receiving-Edit'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status!='Void'||$data->Status!='Void(Pending)'||$data->Status!='Void(Checked)'||$data->Status!='Void(Confirmed)')
                {
                    if($user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    }    
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }     
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocRecInfo" onclick="DocRecInfo('.$data->id.','.$data->VoucherStatus.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtinfobtn" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$witholdln.'
                        '.$voidlink.'
                        '.$unvoidvlink.'
                        '.$showln.'
                        '.$hideln.'
                        '.$println.'
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function showHoldData()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $holds=DB::select('SELECT receivingholds.id,receivingholds.Type,receivingholds.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivingholds.PaymentType,receivingholds.VoucherStatus,receivingholds.VoucherType,receivingholds.VoucherNumber,receivingholds.CustomerMRC,receivingholds.CustomerMRC,stores.Name as StoreName,receivingholds.PurchaserName,receivingholds.IsVoid,receivingholds.VoidReason,receivingholds.VoidedBy,receivingholds.VoidedDate,receivingholds.TransactionDate,receivingholds.Status,receivingholds.WitholdPercent,receivingholds.WitholdAmount,receivingholds.SubTotal,receivingholds.Tax,receivingholds.GrandTotal,receivingholds.Username,receivingholds.Memo,receivingholds.InvoiceNumber,receivingholds.created_at FROM receivingholds INNER JOIN stores ON receivingholds.StoreId=stores.id INNER JOIN customers on receivingholds.CustomerId=customers.id WHERE receivingholds.fiscalyear='.$fiscalyr.' AND receivingholds.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1) ORDER BY receivingholds.id DESC');
        if(request()->ajax()) {
            return datatables()->of($holds)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $editln='';
                $delete='';
                if($user->can('Hold-Edit'))
                {
                    $editln=' <a class="dropdown-item editHoldRecord" onclick="editholddata('.$data->id.')" href="javascript:void(0)" data-toggle="modal"  data-id="'.$data->id.'" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                }
                if($user->can('Hold-Delete'))
                {
                    $delete='<a class="dropdown-item" data-id="'.$data->id.'" data-toggle="modal" id="smallButton" data-target="#holddataremoved" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Delete</span></a>';
                }   
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocInfo" onclick="DocInfo('.$data->id.','.$data->VoucherStatus.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="smallButton" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$delete.'
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function showReceivingData()
    {
        $holds=DB::select('SELECT receivingholds.id,receivingholds.Type,receivingholds.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,receivingholds.PaymentType,receivingholds.VoucherStatus,receivingholds.VoucherType,receivingholds.VoucherNumber,receivingholds.CustomerMRC,stores.Name as StoreName,receivingholds.PurchaserName,receivingholds.IsVoid,receivingholds.VoidReason,receivingholds.VoidedBy,receivingholds.VoidedDate,receivingholds.TransactionDate,receivingholds.Status,receivingholds.WitholdPercent,receivingholds.WitholdAmount,receivingholds.SubTotal,receivingholds.Tax,receivingholds.GrandTotal,receivingholds.Username,receivingholds.Memo,receivingholds.created_at FROM `receivingholds` INNER JOIN stores ON receivingholds.StoreId=stores.id INNER JOIN customers on receivingholds.CustomerId=customers.id ORDER BY receivingholds.id DESC');
        if(request()->ajax()) {
            return datatables()->of($holds)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocInfo" onclick="DocInfo('.$data->id.','.$data->VoucherStatus.')" data-id="'.$data->id.'" data-toggle="modal" id="smallButton" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        <a class="dropdown-item editHoldRecord" href="javascript:void(0)" data-toggle="modal"  data-id="'.$data->id.'" data-original-title="Edit">
                            <i class="fa fa-edit"></i><span> Edit</span>
                        </a>
                        <a class="dropdown-item" data-id="'.$data->id.'" data-toggle="modal" id="smallButton" data-target="#holddataremoved" data-attr="" title="Delete Record">
                            <i class="fa fa-trash"></i><span> Delete</span>  
                        </a>
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function getHoldNumberData()
    {
        $settings = DB::table('settings')->latest()->first();
        $hprefix=$settings->HoldPrefix;
        $hnumber=$settings->HoldNumber;
        $rprefix=$settings->GRVPrefix;
        $rnumber=$settings->GRVNumber;
        $witholdAmnt=$settings->WitholdMinimumAmount;
        $fyear=$settings->FiscalYear;
        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $numberPadding=sprintf("%05d", $hnumber);
        $holdNumber=$hprefix.$numberPadding."/".$suffixdoc."-".$suffixdocs;

        $rnumberPadding=sprintf("%05d", $rnumber);
        $receivingNumber=$rprefix.$rnumberPadding."/".$suffixdoc."-".$suffixdocs;

        $updn=DB::select('update countable set ReceivingHoldCount=ReceivingHoldCount+1 where id=1');
        $receivingholdcnt = DB::table('countable')->latest()->first();
        $companyInfo = DB::table('companyinfos')->latest()->first();
        $witholdPer=$companyInfo->WitholdDeduct;
        return response()->json(['holdnum'=>$holdNumber,'recnum'=>$receivingNumber,'ReceivingHoldCount'=>$receivingholdcnt->ReceivingHoldCount,'witholdAmnt'=>$witholdAmnt,'witholdPer'=>$witholdPer]);
    }

    public function getWitholdNumberData()
    {
        $settings = DB::table('settings')->latest()->first();
        $witholdAmnt=$settings->WitholdMinimumAmount;
        $companyInfo = DB::table('companyinfos')->latest()->first();
        $witholdPer=$companyInfo->WitholdDeduct;
        return response()->json(['witholdAmnt'=>$witholdAmnt,'witholdPer'=>$witholdPer]);
    }

    public function getNewHoldNumberData()
    {
        $settings = DB::table('settings')->latest()->first();
        $hprefix=$settings->HoldPrefix;
        $hnumber=$settings->HoldNumber;
        $rprefix=$settings->GRVPrefix;
        $rnumber=$settings->GRVNumber;
        $fyear=$settings->FiscalYear;
        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $numberPadding=sprintf("%05d", $hnumber);
        $holdNumber=$hprefix.$numberPadding."/".$suffixdoc."-".$suffixdocs;
        $rnumberPadding=sprintf("%05d", $rnumber);
        $receivingNumber=$rprefix.$rnumberPadding."/".$suffixdoc."-".$suffixdocs;
        return response()->json(['holdnum'=>$holdNumber,'recnum'=>$receivingNumber]);
    }

    public function showSupplierInfoCon($suppId)
    {
        $SupplierId=$suppId;
        $columnName="id";
        $customer=customer::select('Name','CustomerCategory','TinNumber','VatNumber')->where($columnName,'=',$suppId)->get();
        return response()->json($customer);
    }

    public function showItemInfoCon($itemId)
    {
        $ItemId=$itemId;
        $columnName="id";
        $Regitem=DB::select('SELECT regitems.id,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus FROM `regitems` INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$itemId);
        return response()->json($Regitem);
    }

    public function showHoldDataCon($id)
    {
        $ids=$id;
        $columnName="id";
        $rechold = receivinghold::find($id);
        $createddateval=$rechold->created_at;

        $datetime = Carbon::createFromFormat('Y-m-d H:i:s', $createddateval)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $holdHeader=DB::select('SELECT receivingholds.id,receivingholds.Type,receivingholds.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,receivingholds.PaymentType,CASE WHEN receivingholds.VoucherStatus=1 THEN "With" WHEN receivingholds.VoucherStatus=2 THEN "WithOut" END AS VoucherStatusName,receivingholds.VoucherType,receivingholds.VoucherNumber,receivingholds.CustomerMRC,stores.Name as StoreName,receivingholds.PurchaserName,receivingholds.IsVoid,receivingholds.VoidReason,receivingholds.VoidedBy,receivingholds.VoidedDate,receivingholds.TransactionDate,receivingholds.Status,receivingholds.WitholdPercent,receivingholds.WitholdAmount,receivingholds.SubTotal,receivingholds.Tax,receivingholds.GrandTotal,receivingholds.NetPay,receivingholds.Username,receivingholds.InvoiceNumber,receivingholds.Memo,"'.$datetime.'" AS created_at FROM receivingholds INNER JOIN stores ON receivingholds.StoreId=stores.id INNER JOIN customers on receivingholds.CustomerId=customers.id WHERE receivingholds.id='.$id);
        $countitem = DB::table('receivingholddetails')->where('HeaderId', '=', $id)
        ->get();
        $getCountItem = $countitem->count();
        
        return response()->json(['holdHeader'=>$holdHeader,'count'=>$getCountItem]);       
    }

    public function showRecDataCon($id)
    {
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $ids=$id;
        $columnName="id";
        $person="Person";
        $foreign="Foreigner-Supplier";
        $rechold = receiving::find($id);
        $createddateval=$rechold->created_at;

        $datetime = Carbon::createFromFormat('Y-m-d H:i:s', $createddateval)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $holdHeader=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.CustomerId,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TinNumber,customers.VatNumber as VatNumber,receivings.PaymentType,CASE WHEN receivings.VoucherStatus=1 THEN "With" WHEN receivings.VoucherStatus=2 THEN "WithOut" END AS VoucherStatusName,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,receivings.Status,receivings.StatusOld,receivings.WitholdPercent,receivings.InvoiceNumber,receivings.WitholdAmount,TRUNCATE(receivings.SubTotal,2) AS SubTotal,TRUNCATE(receivings.Tax,2) AS Tax,TRUNCATE(receivings.GrandTotal,2) AS GrandTotal,TRUNCATE(receivings.NetPay,2) AS NetPay,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.CheckedBy,receivings.CheckedDate,receivings.ConfirmedBy,receivings.ConfirmedDate,receivings.ChangeToPendingBy,receivings.ChangeToPendingDate,receivings.WitholdSettledBy,receivings.WitholdSettleDate,receivings.Memo,"'.$datetime.'" AS created_at,receivings.WitholdReceipt,receivings.IsWitholdSettle,receivings.UndoVoidBy,receivings.UndoVoidDate,receivings.EditConfirmedBy,receivings.EditConfirmedDate,receivings.fiscalyear FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.id='.$id); 
        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $id)
        ->get();
        $getCountItem = $countitem->count();
        $cusId=$rechold->CustomerId;
        $trDate=$rechold->TransactionDate;
        $strid=$rechold->StoreId;
        $status="Void";

        $strdata=store::findorFail($strid);
        $fiscalyearstr=$strdata->FiscalYear;

        $pricing = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->get();

        $pricingsett = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->where('receivings.IsSeparatelySettled', '=',0)
        ->get();

        $allValues = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        //->whereIn('receivings.id',$selectedids)
        ->get();
        
        $diffValues = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        //->whereNotIn('receivings.id',$selectedids)
        ->get();

        $countRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->get();
        $getcountRec = $countRec->count();

        $getids=DB::select('SELECT GROUP_CONCAT(id) AS id FROM receivings WHERE CustomerId='.$cusId.' AND TransactionDate="'.$trDate.'"');

        return response()->json(['holdHeader'=>$holdHeader,'count'=>$getCountItem,'pricing'=>$pricing,'getcountRec'=>$getcountRec,'pricingsett'=>$pricingsett,'getids'=>$getids,'allValues'=>$allValues,'diffValues'=>$diffValues,'fyear'=>$fyear,'fyearstr'=>$fiscalyearstr]);       
    }

    public function showRecDataConSett($id,$sids)
    {
        $ids=$id;
        $selectedids=$sids;
        $selectedid = is_array($selectedids) ? $selectedids : [$selectedids];
        $columnName="id";
        $person="Person";
        $foreign="Foreigner-Supplier";
        $settle="Settled";
        $holdHeader=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.CustomerId,customers.CustomerCategory,customers.Name as CustomerName,receivings.PaymentType,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,receivings.Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.InvoiceNumber,TRUNCATE(receivings.SubTotal,2) AS SubTotal,TRUNCATE(receivings.Tax,2) AS Tax,TRUNCATE(receivings.GrandTotal,2) AS GrandTotal,TRUNCATE(receivings.NetPay,2) AS NetPay,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.CheckedBy,receivings.CheckedDate,receivings.ConfirmedBy,receivings.ConfirmedDate,receivings.ChangeToPendingBy,receivings.ChangeToPendingDate,receivings.WitholdSettledBy,receivings.WitholdSettleDate,receivings.Memo,DATE(receivings.created_at) AS created_at,receivings.WitholdReceipt,receivings.IsWitholdSettle FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.id='.$id); 
        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $id)
        ->get();
        $getCountItem = $countitem->count();
        $rechold = receiving::find($id);
        $cusId=$rechold->CustomerId;
        $trDate=$rechold->TransactionDate;
        $status="Void";
        $pricing = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->get();

        $pricingsett = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->get();

       

        $countRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->get();
        $getcountRec = $countRec->count();

        $countSettRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->where('receivings.IsWitholdSettle', '=', $settle)
        ->get();
        $getcountSettRec = $countSettRec->count();

        $countUnSettRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->where('receivings.IsWitholdSettle', '!=', $settle)
        ->get();
        $getcountUnSettRec = $countUnSettRec->count();

        if($getcountRec==$getcountSettRec)
        {
            $allVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
            $diffVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
        }
        if($getcountRec==$getcountUnSettRec)
        {
            $allVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
            $diffVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
        }
        if(($getcountRec!=$getcountUnSettRec)&&($getcountRec!=$getcountSettRec))
        {
            $allVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id IN('.$sids.') AND receivings.IsWitholdSettle!="'.$settle.'" AND receivings.Status!="'.$status.'"'); 
            $diffVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.IsWitholdSettle!="'.$settle.'" AND receivings.Status!="'.$status.'"'); 
        }
        if($getcountRec!=$getcountSettRec)
        {
            $allVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
            $diffVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.Status!="'.$status.'"'); 
        }
        $getids=DB::select('SELECT GROUP_CONCAT(id) AS id FROM receivings WHERE CustomerId='.$cusId.' AND TransactionDate="'.$trDate.'"');

        return response()->json(['holdHeader'=>$holdHeader,'count'=>$getCountItem,'pricing'=>$pricing,'getcountRec'=>$getcountRec,'pricingsett'=>$pricingsett,'getids'=>$getids,'selectedids'=>$sids,'allVal'=>$allVal,'diffVal'=>$diffVal,'getcountRec'=>$getcountRec,'getcountSettRec'=>$getcountSettRec,'getcountUnSettRec'=>$getcountUnSettRec]);       
    }

    public function showRecDataConUnSett($id,$sids)
    {
        $ids=$id;
        $selectedids=$sids;
        $selectedid = is_array($selectedids) ? $selectedids : [$selectedids];
        $columnName="id";
        $person="Person";
        $foreign="Foreigner-Supplier";
        $settle="Settled";
        $holdHeader=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.CustomerId,customers.CustomerCategory,customers.Name as CustomerName,receivings.PaymentType,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,receivings.Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.InvoiceNumber,TRUNCATE(receivings.SubTotal,2) AS SubTotal,TRUNCATE(receivings.Tax,2) AS Tax,TRUNCATE(receivings.GrandTotal,2) AS GrandTotal,TRUNCATE(receivings.NetPay,2) AS NetPay,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.CheckedBy,receivings.CheckedDate,receivings.ConfirmedBy,receivings.ConfirmedDate,receivings.ChangeToPendingBy,receivings.ChangeToPendingDate,receivings.WitholdSettledBy,receivings.WitholdSettleDate,receivings.Memo,DATE(receivings.created_at) AS created_at,receivings.WitholdReceipt,receivings.IsWitholdSettle FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.id='.$id); 
        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $id)
        ->get();
        $getCountItem = $countitem->count();
        $rechold = receiving::find($id);
        $cusId=$rechold->CustomerId;
        $trDate=$rechold->TransactionDate;
        $withReceipt=$rechold->WitholdReceipt;
        $status="Void";
        $pricing = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->get();

        $pricingsett = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->get();

        $allVal=DB::select('SELECT TRUNCATE(SUM(receivings.SubTotal),2) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id IN('.$sids.') AND receivings.IsWitholdSettle="'.$settle.'" AND receivings.Status!="'.$status.'"'); 
        $diffVal=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.IsWitholdSettle="'.$settle.'" AND receivings.Status!="'.$status.'"'); 
        $diffValReceipt=DB::select('SELECT COALESCE(TRUNCATE(SUM(receivings.SubTotal),2),0) AS SubTotal FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND (customers.CustomerCategory!="'.$person.'" OR customers.CustomerCategory!="'.$foreign.'") AND receivings.id NOT IN('.$sids.') AND receivings.IsWitholdSettle="'.$settle.'" AND receivings.WitholdReceipt IN(SELECT WitholdReceipt FROM receivings WHERE receivings.id IN('.$sids.')) AND receivings.Status!="'.$status.'"'); 

        $countRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->get();

        $getcountRec = $countRec->count();
        $getids=DB::select('SELECT GROUP_CONCAT(id) AS id FROM receivings WHERE CustomerId='.$cusId.' AND TransactionDate="'.$trDate.'"');

        return response()->json(['holdHeader'=>$holdHeader,'count'=>$getCountItem,'pricing'=>$pricing,'getcountRec'=>$getcountRec,'pricingsett'=>$pricingsett,'getids'=>$getids,'selectedids'=>$sids,'allVal'=>$allVal,'diffVal'=>$diffVal,'diffValReceipt'=>$diffValReceipt,'with'=>$withReceipt]);       
    }

    public function showRecDataConSep($id)
    {
        $ids=$id;
        $columnName="id";
        $person="Person";
        $foreign="Foreigner-Supplier";
        $zeroflag="0";
        $oneflag="1";
        $holdHeader=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.CustomerId,customers.CustomerCategory,customers.Name as CustomerName,receivings.PaymentType,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,receivings.Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,TRUNCATE(receivings.SubTotal,2) AS SubTotal,TRUNCATE(receivings.Tax,2) AS Tax,TRUNCATE(receivings.GrandTotal,2) AS GrandTotal,TRUNCATE(receivings.NetPay,2) AS NetPay,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.CheckedBy,receivings.CheckedDate,receivings.ConfirmedBy,receivings.ConfirmedDate,receivings.ChangeToPendingBy,receivings.ChangeToPendingDate,receivings.WitholdSettledBy,receivings.WitholdSettleDate,receivings.Memo,DATE(receivings.created_at) AS created_at,receivings.WitholdReceipt,receivings.IsWitholdSettle FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.id='.$id); 
        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $id)
        ->get();
        $getCountItem = $countitem->count();
        $rechold = receiving::find($id);
        $cusId=$rechold->CustomerId;
        $trDate=$rechold->TransactionDate;
        $status="Void";
        $pricing = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('TransactionDate', '=', $trDate)
        ->where('CustomerId', '=', $cusId)
        ->where('customers.CustomerCategory', '!=',$person)
        ->where('customers.CustomerCategory', '!=',$foreign)
        ->where('receivings.Status', '!=',$status)
        ->where('receivings.id', '!=',$id)
        ->get();

        $pricingsingle = DB::table('receivings')
        ->join('customers','customers.id','=','receivings.CustomerId')
        ->select(DB::raw('TRUNCATE(SUM(SubTotal),2) as SubTotal'))
        ->where('receivings.id', '=',$id)
        ->get();

        $countRec = DB::table('receivings')
        ->where('CustomerId', '=', $cusId)
        ->where('TransactionDate', '=', $trDate)
        ->where('receivings.Status', '!=',$status)
        ->get();
        $getcountRec = $countRec->count();
        return response()->json(['holdHeader'=>$holdHeader,'count'=>$getCountItem,'pricing'=>$pricing,'pricingsingle'=>$pricingsingle,'getcountRec'=>$getcountRec]);       
    }

    public function showMRCSCon($suppId)
    {
        $mrc=DB::select('SELECT MRCNumber FROM customers WHERE customers.id='.$suppId.' UNION SELECT MRCNumber FROM mrcs WHERE CustomerId='.$suppId.' AND ActiveStatus="Active" AND IsDeleted=1');
        return response()->json(['mrc'=>$mrc]);  
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(Request $request)
    {
        $findid=$request->receivingId;
        $thisdate = Carbon::today()->toDateString();
        $nws = Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
        $hiddenstr=$request->hiddenstoreval;
        $strid=$request->store;
        $datevalfy=$request->date;
        $fiscalyears=null;
        $fiscalyrcomp=null;
        $fiscalyrstr=null;
        $rnumber=null;
        $receivingNumber=null;
        $rprefix=null;
        $dateerrorval=0;
        $fiscalrecdaterror=0;
        $editdiffstr=0;
        if($strid!=null){
            $strdata=store::findorFail($strid);
            $fiscalyears=$strdata->FiscalYear;
        }

        $settings = DB::table('settings')->latest()->first();
        $witholdAmnt=$settings->WitholdMinimumAmount;
        $fyear=$settings->FiscalYear;
        $fiscalyrcomp=$settings->FiscalYear;
        $fychanged=$settings->IsFiscalYearChanged;
        $fiscayearnext=$fyear+1;
        $lastdatecurrfy=$fiscayearnext."-07-08";
        

        if($strid!=null && $fyear==$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $rprefix=$settings->GRVPrefix;
            $rnumber=$settings->GRVNumber;
            $fyear=$settings->FiscalYear;
        }

        if($strid!=null && $fyear!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $recprop = DB::table('receivings')->where('fiscalyear',$fiscalyears)->orderBy('id', 'desc')->first();
            $docdata=$recprop->DocumentNumber;
            $rprefix = preg_replace('/[^a-zA-Z]/m','',$docdata);
            $numbersfor = preg_replace('/\D/', '', $docdata);
            $numbersfor = substr($numbersfor,0,5);
            $rnumber=$numbersfor+1;
            $fyear=$fiscalyears;
            $fiscaly=$fiscalyrcomp."-07-08";
            if($datevalfy>=$fiscaly){
                $dateerrorval=1;
            }
        }
        if($strid!=null && $fyear==$fiscalyears && $fychanged==0){
            $fiscaly=$fiscalyrcomp."-07-08";
            if($datevalfy>=$fiscaly){
                $dateerrorval=1;
            }
        }
        if($strid!=null && $datevalfy>=$lastdatecurrfy){
            $fiscalrecdaterror=1;
        }

        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $rnumberPadding=sprintf("%05d",$rnumber);
        $receivingNumber=$rprefix.$rnumberPadding."/".$suffixdoc."-".$suffixdocs;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->receivingId;
        $vnumber=$request->VoucherNumber;
        $inumber=$request->InvoiceNumber;
        $vtype=$request->voucherType;
        $customerid=$request->supplier;
        $mrcnum=$request->MrcNumber;
        $fiscalr="Fiscal-Receipt";
        $rectransactiontype="Receiving";
        $cval="0";
        $upval="0";
        $statusval=null;
        $headeridsval=null;
        $insids=[];
        $dynamictblitem=[];
        $detailids=[];
        $unavailableitems=[];
        $upunavailableitems=[];
        $statusvalues=['Receiving','Undo-Void'];
        $unavitems="";
        $getItemLists="";
        $getremovedItemLists="";
        $documentnumbers="";
        $confirmdates="";
        $fiscalyearval="";
        $singleqnt="";
        $singlenonqnt="";
        $tempval=[];
        $tempvalunavailable=[];
        $tempcnt=0;
        $tempcntitemid=[];
        $tempnoncnt=0;
        $tempnoncntitemid=[];
        $unavtempitems="";
        $unavnontempitems="";
        
        if($findid!=null)
        {
            if($hiddenstr!=null){//check the old and new store fiscal year
                $strdatahid=store::findorFail($hiddenstr);
                $fiscalyrstr=$strdatahid->FiscalYear;
                if($fiscalyrstr!=$fiscalyears){
                    $editdiffstr=1;
                }
            } 

            if($request->row==null){
                return Response::json(['emptyerror'=>"error"]);
            }
            
            else{
                $itemidlists=receivingdetail::where('HeaderId', $request->receivingId)->get(['ItemId']);
                foreach ($itemidlists as $itemidlists) {
                    $insids[] = $itemidlists->ItemId;
                }
                $recstatus=receiving::where('id', $request->receivingId)->get(['Status','DocumentNumber','ConfirmedDate','fiscalyear']);
                foreach ($recstatus as $recstatus) {
                    $statusval = $recstatus->Status;
                    $documentnumbers = $recstatus->DocumentNumber;
                    $confirmdates = $recstatus->ConfirmedDate;
                    $fiscalyearval = $recstatus->fiscalyear;
                }
                if($statusval=="Confirmed"){
                    $dropTable=DB::unprepared( DB::raw('DROP TEMPORARY TABLE IF EXISTS rectemp'.$userid.''));
                    //Create a temp table to store a specific item transactios to check whether item is available or not
                    $creatingtemptables =DB::statement('CREATE TEMPORARY TABLE rectemp'.$userid.' SELECT transactions.id,transactions.HeaderId,transactions.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,transactions.StoreId,uoms.Name AS UOM,transactions.StockIn,transactions.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY transactions.ItemId,transactions.StoreId ORDER BY transactions.id ASC)) AS AvailableQuantity,transactions.TransactionsType,transactions.FiscalYear FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id INNER JOIN stores ON transactions.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE transactions.ItemId IN(SELECT receivingdetails.ItemId FROM receivingdetails WHERE receivingdetails.HeaderId='.$request->receivingId.') AND transactions.FiscalYear='.$fiscalyearval.'');
                    foreach ($request->row as $key => $value){
                        $totalavailable="0";
                        $updatevalue="0";
                        $totalresult="0";
                        $totalresval="0";
                        $newquantity="0";
                        $itemids=$value['ItemId'];
                        $dynamictblitem[]=$value['ItemId'];
                        $dynamicqnt=$value['Quantity'];
                        $storeids=$value['StoreId'];
                        if($dynamicqnt==null){
                            $newquantity="0";
                        }
                        else if($dynamicqnt!=null){
                            $newquantity=$dynamicqnt;
                        }
                        // $getavailableqnt=DB::select('SELECT COALESCE(SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0)),0) AS TotalBalance FROM transactions WHERE transactions.ItemId='.$itemids.' AND transactions.StoreId='.$hiddenstr.' AND transactions.FiscalYear='.$fiscalyearval.'');
                        // foreach($getavailableqnt as $row)
                        // {
                        //     $totalavailable=$row->TotalBalance;
                        // }
                        // $getrecevingdetail=receivingdetail::where('HeaderId', $request->receivingId)->where('ItemId',$itemids)->get(['Quantity']);
                        // foreach ($getrecevingdetail as $getrecevingdetail) {
                        //     $updatevalue = $getrecevingdetail->Quantity;
                        // }
                        // $totalresult=$totalavailable-$updatevalue;
                        
                        // if($hiddenstr==$storeids){
                        //     $totalresval=$totalresult+$newquantity;
                        // }
                        // $totalresvals=(float)$totalresval;
                        // if($totalresvals<0){
                        //     $unavailableitems[]=$itemids;
                        //     $cval+=1;
                        // } 
                        if($hiddenstr!=$request->store){
                            $newquantity="0";
                        }
                        $updatestockingquantity=DB::select('update rectemp'.$userid.' set StockIn='.$newquantity.' where HeaderId='.$request->receivingId.' AND TransactionsType="Receiving" AND ItemId='.$itemids.' AND StoreId='.$hiddenstr.'');
                        $gettemptable=DB::select('SELECT rectemp'.$userid.'.id,rectemp'.$userid.'.HeaderId,rectemp'.$userid.'.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,rectemp'.$userid.'.StoreId,uoms.Name AS UOM,rectemp'.$userid.'.StockIn,rectemp'.$userid.'.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY rectemp'.$userid.'.ItemId,rectemp'.$userid.'.StoreId ORDER BY rectemp'.$userid.'.id ASC)) AS AvailableQuantity,rectemp'.$userid.'.TransactionsType FROM rectemp'.$userid.' INNER JOIN regitems ON rectemp'.$userid.'.ItemId=regitems.id INNER JOIN stores ON rectemp'.$userid.'.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE rectemp'.$userid.'.ItemId='.$itemids.' AND rectemp'.$userid.'.FiscalYear='.$fiscalyearval.' AND rectemp'.$userid.'.StoreId='.$hiddenstr.'');
                        foreach($gettemptable as $row)
                        {
                            $tempval[]=$row->AvailableQuantity;
                            $singleqnt=$row->AvailableQuantity;
                            if($singleqnt<0){
                                $tempcntitemid[]=$row->ItemId;
                                $tempcnt+=1;
                            }
                        }

                        if($singleqnt<0){
                            $unavailableitems[]=$itemids;
                            $cval+=1;
                        } 
                    }
                    
                    foreach($insids as $val) {
                        $untotalavailable="0";
                        $unupdatevalue="0";
                        $untotalresult="0";
                        $untotalresval="0";
                        if(!in_array($val,$dynamictblitem)){
                            $ds=implode(',',$dynamictblitem);
                            $inds=implode(',',$insids);
                            // $getavailableqnt=DB::select('SELECT COALESCE(SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0)),0) AS TotalBalance FROM transactions WHERE transactions.ItemId='.$val.' AND transactions.StoreId='.$hiddenstr.' AND transactions.FiscalYear='.$fiscalyearval.'');
                            // foreach($getavailableqnt as $row)
                            // {
                            //     $untotalavailable=$row->TotalBalance;
                            // }
                            // $getrecevingdetail=receivingdetail::where('HeaderId', $request->receivingId)->where('ItemId',$val)->get(['Quantity']);
                            // foreach ($getrecevingdetail as $getrecevingdetail) {
                            //     $unupdatevalue = $getrecevingdetail->Quantity;
                            // }
                            // $untotalresult=$untotalavailable-$unupdatevalue;
                            // $untotalresval=$untotalresult+0;
                            // $untotalresvals=(float)$untotalresval;
                            // if($untotalresvals<0){
                            //     $upunavailableitems[]=$val;
                            //     $upval+=1;
                            // }
                            $updatestockingquantity=DB::select('update rectemp'.$userid.' set StockIn=0 where HeaderId='.$request->receivingId.' AND TransactionsType="Receiving" AND ItemId='.$val.' AND StoreId='.$hiddenstr.'');
                            $gettemptable=DB::select('SELECT rectemp'.$userid.'.id,rectemp'.$userid.'.HeaderId,rectemp'.$userid.'.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,rectemp'.$userid.'.StoreId,uoms.Name AS UOM,rectemp'.$userid.'.StockIn,rectemp'.$userid.'.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY rectemp'.$userid.'.ItemId,rectemp'.$userid.'.StoreId ORDER BY rectemp'.$userid.'.id ASC)) AS AvailableQuantity,rectemp'.$userid.'.TransactionsType FROM rectemp'.$userid.' INNER JOIN regitems ON rectemp'.$userid.'.ItemId=regitems.id INNER JOIN stores ON rectemp'.$userid.'.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE rectemp'.$userid.'.ItemId='.$val.' AND rectemp'.$userid.'.FiscalYear='.$fiscalyearval.' AND rectemp'.$userid.'.StoreId='.$hiddenstr.'');
                            foreach($gettemptable as $row)
                            {
                                $tempvalunavailable[]=$row->AvailableQuantity;
                                $singlenonqnt=$row->AvailableQuantity;
                                if($singlenonqnt<0){
                                    $tempnoncntitemid[]=$row->ItemId;
                                    $tempnoncnt+=1;
                                }
                            } 
                            if($singlenonqnt<0){
                                $upunavailableitems[]=$val;
                                $upval+=1;
                            }
                        } 
                    }
                    $unavitems=implode(',',$unavailableitems);
                    $upunavitems=implode(',',$upunavailableitems);
                    $unavtempitems=implode(',',$tempcntitemid);
                    $unavnontempitems=implode(',',$tempnoncntitemid);
                }
                
                $validator = Validator::make($request->all(), [
                    'supplier' => ['required'],
                    'PaymentType' => ['required'],
                    'VoucherStatus' => ['required'],
                    'voucherType' => ['required_if:VoucherStatus,1'],
                    'VoucherNumber' => ['required_if:VoucherStatus,1',Rule::unique('receivings')->where(function ($query) use($vnumber,$customerid,$mrcnum) {
                            return $query->where('VoucherNumber', $vnumber)
                            ->where('CustomerMRC', $mrcnum)
                            ->where('CustomerId', $customerid);
                        })->ignore($findid)
                    ],
                    'InvoiceNumber' => ['nullable',Rule::unique('receivings')->where(function ($query) use($inumber,$customerid,$mrcnum) {
                            return $query->where('InvoiceNumber', $inumber)
                            ->where('CustomerMRC', $mrcnum)
                            ->where('CustomerId', $customerid);
                        })->ignore($findid)
                    ],
                    'MrcNumber' => ['required_if:voucherType,Fiscal-Receipt'],
                    'date' => ['required','before:now'],
                    'store' => ['required'],
                    'Purchaser' => ['required'],
                ]);

                $rules=array(
                    'row.*.ItemId' => 'required',
                    'row.*.Quantity' => 'required|gt:0|same:row.*.insertedqty',
                    'row.*.UnitCost' => 'required|gt:0',
                );

                $cvals=(float)$cval;
                $upvals=(float)$upval;
                $tempcnts=(float)$tempcnt;
                $tempnoncnts=(float)$tempnoncnt;
                if($cvals>=1||$upvals>=1){
                    $totalvals=$cvals+$upvals;
                    $selecteditems=null;
                    $removeditemsselected=null;
                    if($unavitems!=null){
                        $selecteditems=$unavitems;
                    }
                    if($unavitems==null){
                        $selecteditems="0";
                    }
                    if($upunavitems!=null){
                        $removeditemsselected=$upunavitems;
                    }
                    if($upunavitems==null){
                        $removeditemsselected="0";
                    }
                    $getItemLists=DB::select('SELECT CONCAT(regitems.Code,"	,	",regitems.Name,"	,	",regitems.SKUNumber) AS ItemName FROM regitems WHERE regitems.id IN('.$selecteditems.')');
                    $getremovedItemLists=DB::select('SELECT CONCAT(regitems.Code,"	,	",regitems.Name,"	,	",regitems.SKUNumber) AS RemovedItemName FROM regitems WHERE regitems.id IN('.$removeditemsselected.')');
                    return Response::json(['qnterror'=>"error",'countedval'=>$totalvals,'countItems'=>$getItemLists,'countremitems'=>$getremovedItemLists]);
                }
                else if($tempcnts>=1||$tempnoncnts>=1){
                    $totalvals=$tempcnts+$tempnoncnts;
                    $selecteditems=null;
                    $removeditemsselected=null;
                    if($unavtempitems!=null){
                        $selecteditems=$unavtempitems;
                    }
                    if($unavtempitems==null){
                        $selecteditems="0";
                    }
                    if($unavnontempitems!=null){
                        $removeditemsselected=$unavnontempitems;
                    }
                    if($unavnontempitems==null){
                        $removeditemsselected="0";
                    }
                    $getItemLists=DB::select('SELECT CONCAT(regitems.Code,"	,	",regitems.Name,"	,	",regitems.SKUNumber) AS ItemName FROM regitems WHERE regitems.id IN('.$selecteditems.')');
                    $getremovedItemLists=DB::select('SELECT CONCAT(regitems.Code,"	,	",regitems.Name,"	,	",regitems.SKUNumber) AS RemovedItemName FROM regitems WHERE regitems.id IN('.$removeditemsselected.')');
                    return Response::json(['detqnterror'=>"error",'countedval'=>$totalvals,'countItems'=>$getItemLists,'countremitems'=>$getremovedItemLists]);
                }
                
                else if($cval==0 && $upval==0 && $tempcnts==0 && $tempnoncnts==0){
                    $v2= Validator::make($request->all(), $rules);
                    if($validator->passes() && $v2->passes() && ($request->row!=null) && $dateerrorval==0 && $editdiffstr==0 && $fiscalrecdaterror==0)
                    {
                        try
                        {
                            $storeid=$request->store;
                            $receiving=receiving::updateOrCreate(['id' => $request->receivingId], [
                                'CustomerId' =>trim($request->supplier),
                                'PaymentType' => trim($request->PaymentType),
                                'VoucherStatus' => trim($request->VoucherStatus),
                                'VoucherType' => trim($request->voucherType),
                                'VoucherNumber' => trim($request->VoucherNumber),
                                'InvoiceNumber' => trim($request->InvoiceNumber),
                                'CustomerMRC' => trim($request->MrcNumber),
                                'StoreId' => trim($request->store),
                                'PurchaserName' => trim($request->Purchaser),
                                'TransactionDate' => trim($request->date),
                                'WitholdPercent' =>trim($request->witholdPercenti),
                                'WitholdAmount' => trim($request->witholdingAmntin),
                                'SubTotal' => trim($request->subtotali),
                                'Tax' => trim($request->taxi),
                                'GrandTotal' => trim($request->grandtotali),
                                'NetPay' => trim($request->netpayin),
                                'Memo' => trim($request->Memo),
                                'EditConfirmedBy' => $user,
                                'EditConfirmedDate' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                                //'fiscalyear' => $fyear,
                            ]);
                            foreach ($request->row as $key => $value)
                            {
                                $headeridsval=$request->receivingId;
                                $itemname=$value['ItemId'];
                                $quantity=$value['Quantity'];
                                $unitcost=$value['UnitCost'];
                                $beforetaxcost=$value['BeforeTaxCost'];
                                $taxamount=$value['TaxAmount'];
                                $totalcost=$value['TotalCost'];
                                $common=$value['Common'];
                                $transactiontype=$value['TransactionType'];
                                $itemtype=$value['ItemType'];
                                $storeid=$value['StoreId'];
                                $defaultuomid=$value['DefaultUOMId'];
                                $newuomid=$value['NewUOMId'];
                                $conversionamount=$value['ConversionAmount'];
                                $convertedquantity=$value['ConvertedQuantity'];
                                $retailerprice=$value['RetailerPrice'];
                                $wholeseller=$value['Wholeseller'];
                                $reqserialnum=$value['RequireSerialNumber'];
                                $reqexpiredate=$value['RequireExpireDate'];

                                if(in_array($itemname,$insids)){
                                    $updaterecitems=receivingdetail::where('HeaderId',$request->receivingId)->where('ItemId',$itemname)->update(['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmount'=>$taxamount,'TotalCost'=>$totalcost,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,'StoreId'=>$storeid,'DefaultUOMId'=>$defaultuomid,'NewUOMId'=>$newuomid,'ConversionAmount'=>$conversionamount,'ConvertedQuantity'=>$convertedquantity,'RetailerPrice'=>$retailerprice,'Wholeseller'=>$wholeseller,'RequireSerialNumber'=>$reqserialnum,'RequireExpireDate'=>$reqexpiredate]);
                                    if($statusval=="Confirmed"){
                                        $updatetransctions=transaction::where('HeaderId',$request->receivingId)->where('ItemId',$itemname)->where('TransactionType',$rectransactiontype)->whereIn('TransactionsType',$statusvalues)->update(['StockIn'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmountCost'=>$taxamount,'TotalCost'=>$totalcost,'StoreId'=>$storeid,'ItemType'=>$itemtype,'DocumentNumber'=>$documentnumbers,'Date'=>$confirmdates]);
                                        $updatetransctionsvd=transaction::where('HeaderId',$request->receivingId)->where('ItemId',$itemname)->where('TransactionType',$rectransactiontype)->where('TransactionsType',"Void")->update(['StockOut'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmountCost'=>$taxamount,'TotalCost'=>$totalcost,'StoreId'=>$storeid,'ItemType'=>$itemtype,'DocumentNumber'=>$documentnumbers,'Date'=>$confirmdates]);
                                    }
                                }
                                if(!in_array($itemname,$insids)){
                                    $recdt=new receivingdetail;
                                    $recdt->HeaderId=$request->receivingId;
                                    $recdt->ItemId=$itemname;
                                    $recdt->Quantity=$quantity;
                                    $recdt->UnitCost=$unitcost;
                                    $recdt->BeforeTaxCost=$beforetaxcost;
                                    $recdt->TaxAmount=$taxamount;
                                    $recdt->TotalCost=$totalcost;
                                    $recdt->Common=$common;
                                    $recdt->TransactionType="Receiving";
                                    $recdt->ItemType=$itemtype;
                                    $recdt->StoreId=$storeid;
                                    $recdt->DefaultUOMId=$defaultuomid;
                                    $recdt->NewUOMId=$newuomid;
                                    $recdt->ConversionAmount=$conversionamount;
                                    $recdt->ConvertedQuantity=$convertedquantity;
                                    $recdt->RetailerPrice=$retailerprice;
                                    $recdt->Wholeseller=$wholeseller;
                                    $recdt->RequireSerialNumber=$reqserialnum;
                                    $recdt->RequireExpireDate=$reqexpiredate;
                                    $recdt->save();
                                    if($statusval=="Confirmed"){
                                        $tran=new transaction;
                                        $tran->HeaderId=$request->receivingId;
                                        $tran->ItemId=$itemname;
                                        $tran->StockIn=$quantity;
                                        $tran->UnitCost=$unitcost;
                                        $tran->BeforeTaxCost=$beforetaxcost;
                                        $tran->TaxAmountCost=$taxamount;
                                        $tran->TotalCost=$totalcost;
                                        $tran->StoreId=$storeid;
                                        $tran->IsVoid=0;
                                        $tran->TransactionType="Receiving";
                                        $tran->TransactionsType="Receiving";
                                        $tran->ItemType=$itemtype;
                                        $tran->DocumentNumber=$documentnumbers;
                                        $tran->FiscalYear=$fiscalyearval;
                                        $tran->Date=$confirmdates;
                                        $tran->save();
                                    }
                                }
                                $detailids[]=$itemname;
                            }
                            receivingdetail::where('HeaderId',$request->receivingId)->whereNotIn('ItemId',$detailids)->delete();
                            transaction::where('HeaderId',$request->receivingId)->where('TransactionType',$rectransactiontype)->whereNotIn('ItemId',$detailids)->delete();
                            serialandbatchnum::where('header_id',$request->receivingId)->where('TransactionType',1)->whereNotIn('item_id',$detailids)->delete();
                            $updatereceivingsuserlog=receiving::where('id',$request->receivingId)->update(['EditConfirmedBy'=>$user,'EditConfirmedDate'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A')]);
                            $updStore=DB::select('update receivingdetails set StoreId='.$storeid.' where HeaderId='.$headerid.'');
                            if($statusval=="Confirmed"){
                                $updateMaxCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.MaxCost = (SELECT ROUND(COALESCE(MAX(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                                $updateAverageCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.averageCost = (SELECT ROUND(COALESCE(SUM(BeforeTaxCost),0)/(COALESCE(SUM(StockIn),0))*1.15,2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                                $updateMinCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.minCost = (SELECT ROUND(COALESCE(MIN(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                                $dropTable=DB::unprepared( DB::raw('DROP TEMPORARY TABLE rectemp'.$userid.''));
                            }
                            return Response::json(['success' => '1']);
                        }
                        catch(Exception $e)
                        {
                            return Response::json(['dberrors' =>  $e->getMessage()]);
                        }
                    }
                }
            }
        }

        if($findid==null)
        {
            $cusid=$request->supplier;
            $validator = Validator::make($request->all(), [
                $receivingNumber=>"unique:receivings,DocumentNumber,$findid",
                'supplier' => ['required'],
                'PaymentType' => ['required'],
                'VoucherStatus' => ['required'],
                'voucherType' => ['required_if:VoucherStatus,1'],
                'VoucherNumber' => ['required_if:VoucherStatus,1',Rule::unique('receivings')->where(function ($query) use($vnumber,$customerid,$mrcnum) {
                    return $query->where('VoucherNumber', $vnumber)
                    ->where('CustomerMRC', $mrcnum)
                    ->where('CustomerId', $customerid);
                }),
            ],
            'InvoiceNumber' => ['nullable',Rule::unique('receivings')->where(function ($query) use($inumber,$customerid,$mrcnum) {
                    return $query->where('InvoiceNumber', $inumber)
                    ->where('CustomerMRC', $mrcnum)
                    ->where('CustomerId', $customerid);
                }),
            ],
            'MrcNumber' => ['required_if:voucherType,Fiscal-Receipt'],
                'date' => ['required','before:now'],
                'store' => ['required'],
                'Purchaser' => ['required'],
            ]);

            $rules=array(
                'row.*.ItemId' => 'required',
                'row.*.Quantity' => 'required|gt:0|same:row.*.insertedqty',
                'row.*.UnitCost' => 'required|gt:0',
            );
            $v2= Validator::make($request->all(), $rules);
            if ($validator->passes() && $v2->passes() && ($request->row!=null) && $dateerrorval==0 && $editdiffstr==0 && $fiscalrecdaterror==0)
            {
                try
                {
                    $storeid=$request->store;
                    $receiving=receiving::updateOrCreate(['id' => $request->receivingId], [
                        'Type' =>"Direct",
                        'DocumentNumber' => $receivingNumber,
                        'CustomerId' =>trim($request->supplier),
                        'PaymentType' => trim($request->PaymentType),
                        'VoucherStatus' => trim($request->VoucherStatus),
                        'VoucherType' => trim($request->voucherType),
                        'VoucherNumber' => trim($request->VoucherNumber),
                        'InvoiceNumber' => trim($request->InvoiceNumber),
                        'CustomerMRC' => trim($request->MrcNumber),
                        'StoreId' => trim($request->store),
                        'PurchaserName' => trim($request->Purchaser),
                        'IsVoid' => 0,
                        'VoidReason' => "",
                        'VoidedBy' => "",
                        'VoidedDate' => "",
                        'TransactionDate' => trim($request->date),
                        'Status' => "Pending",
                        'StatusOld' => "",
                        'WitholdPercent' =>trim($request->witholdPercenti),
                        'WitholdAmount' => trim($request->witholdingAmntin),
                        'SubTotal' => trim($request->subtotali),
                        'Tax' => trim($request->taxi),
                        'GrandTotal' => trim($request->grandtotali),
                        'NetPay' => trim($request->netpayin),
                        'Username' => $user,
                        'ReceivedBy' => "",
                        'DeliveredBy' => "-",
                        'Common' =>  trim($request->commonVal),
                        'IsHide' =>  trim($request->hidegrvcheckbox),
                        'Memo' => trim($request->Memo),
                        'fiscalyear' => $fyear,
                    ]);

                    foreach ($request->row as $key => $value)
                    {
                        $itemname=$value['ItemId'];
                        $quantity=$value['Quantity'];
                        $unitcost=$value['UnitCost'];
                        $beforetaxcost=$value['BeforeTaxCost'];
                        $taxamount=$value['TaxAmount'];
                        $totalcost=$value['TotalCost'];
                        $common=$value['Common'];
                        $transactiontype=$value['TransactionType'];
                        $itemtype=$value['ItemType'];
                        $storeid=$value['StoreId'];
                        $defaultuomid=$value['DefaultUOMId'];
                        $newuomid=$value['NewUOMId'];
                        $conversionamount=$value['ConversionAmount'];
                        $convertedquantity=$value['ConvertedQuantity'];
                        $retailerprice=$value['RetailerPrice'];
                        $wholeseller=$value['Wholeseller'];
                        $reqserialnum=$value['RequireSerialNumber'];
                        $reqexpiredate=$value['RequireExpireDate'];
                        $receiving->items()->attach($itemname,
                        ['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmount'=>$taxamount,'TotalCost'=>$totalcost,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,
                        'StoreId'=>$storeid,'DefaultUOMId'=>$defaultuomid,'NewUOMId'=>$newuomid,'ConversionAmount'=>$conversionamount,'ConvertedQuantity'=>$convertedquantity,'RetailerPrice'=>$retailerprice,'Wholeseller'=>$wholeseller,
                        'RequireSerialNumber'=>$reqserialnum,'RequireExpireDate'=>$reqexpiredate]);
                    }

                    $comn=$request->commonVal;
                    $receiving = DB::table('receivings')->where('Username', $user)->latest()->first();
                    $headerid=$receiving->id;

                    $serialnumbercopy=DB::table('serialandbatchnums')->insertUsing(
                    [
                        'header_id', 'item_id','store_id','brand_id','ModelName','ManufactureDate','ExpireDate','SerialNumber','BatchNumber','IsIssued',
                        'IsSold','TransactionType','TransactionDate','Common'
                    ],
                    function ($query)use($comn) {
                            $query
                                ->select(
                                 [
                                    'header_id', 'item_id','store_id','brand_id','ModelName','ManufactureDate','ExpireDate','SerialNumber','BatchNumber','IsIssued',
                                    'IsSold','TransactionType','TransactionDate','Common'
                                ])
                                ->from('serialandbatchnum_temps')->where('Common', '=',$comn);
                        }
                    );

                    if($request->receivingId==null && $fyear==$fiscalyrcomp)
                    {
                        $updn=DB::select('update settings set GRVNumber=GRVNumber+1 where id=1');
                    }
                    $updStore=DB::select('update receivingdetails set StoreId='.$storeid.' where HeaderId='.$headerid.'');
                    $updsernum=DB::select('update serialandbatchnums set store_id='.$storeid.',header_id='.$headerid.' where Common='.$comn.'');
                    if($request->tid!=null){
                        receivingholddetail::where('HeaderId',$request->tid)->delete();
                        receivinghold::where('id',$request->tid)->delete();
                    }
                    return Response::json(['success' => $fiscalr,'receivingId'=>$headerid]);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
        }    

        if($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }

        if($v2->fails())
        {
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }

        if($dateerrorval>=1){
            return Response::json(['dateerrors'=>1]);
        }

        if($editdiffstr>=1){
            return Response::json(['strdifferrors'=>1]);
        }
        if($fiscalrecdaterror>=1){
            return Response::json(['fydaterror'=>1]);
        }
        
    }

    public function saveHoldReceiving(Request $request)
    {
        $settings = DB::table('settings')->latest()->first();
        $rprefix=$settings->GRVPrefix;
        $rnumber=$settings->GRVNumber;
        $witholdAmnt=$settings->WitholdMinimumAmount;
        $fyear=$settings->FiscalYear;
        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $rnumberPadding=sprintf("%05d", $rnumber);
        $receivingNumber=$rprefix.$rnumberPadding."/".$suffixdoc."-".$suffixdocs;

        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->tid;
        $headeridinput=$request->tid;
        $holdheaderid=$request->tid;
        $findid=$request->tid;
        $vnumber=$request->VoucherNumber;
        $customerid=$request->supplier;
        $mrcnum=$request->MrcNumber;
        $cusid=$request->supplier;
        $validator = Validator::make($request->all(), [
            $receivingNumber=>"unique:receivings,DocumentNumber,$findid",
            'supplier' => ['required'],
            'PaymentType' => ['required'],
            'VoucherStatus' => ['required'],
            'voucherType' => ['required_if:VoucherStatus,1'],
            'VoucherNumber' => ['required_if:VoucherStatus,1'],
            'MrcNumber' => ['required_if:voucherType,Fiscal-Receipt'],
            'date' => ['required','before:now'],
            'store' => ['required'],
            'Purchaser' => ['required'],
        ]);

            if ($validator->passes())
            {
                try
                {
                    $storeid=$request->store;
                    $rec=new receiving;
                    $rec->Type="Direct";
                    $rec->DocumentNumber=$receivingNumber;
                    $rec->CustomerId=trim($request->input('supplier'));
                    $rec->PaymentType=trim($request->input('PaymentType'));
                    $rec->VoucherStatus=trim($request->input('VoucherStatus'));
                    $rec->VoucherType=trim($request->input('voucherType'));
                    $rec->VoucherNumber=trim($request->input('VoucherNumber'));
                    $rec->CustomerMRC=trim($request->input('MrcNumber'));
                    $rec->StoreId=trim($request->input('store'));
                    $rec->PurchaserName=trim($request->input('Purchaser'));
                    $rec->IsVoid=0;
                    $rec->VoidReason="-";
                    $rec->VoidedBy="-";
                    $rec->VoidedDate="0000-00-00";
                    $rec->TransactionDate=trim($request->input('date'));
                    $rec->Status="Pending";
                    $rec->StatusOld="-";
                    $rec->WitholdPercent=trim($request->input('witholdPercenti'));
                    $rec->WitholdAmount=trim($request->input('witholdingAmntin'));
                    $rec->SubTotal=trim($request->input('subtotali'));
                    $rec->Tax=trim($request->input('taxi'));
                    $rec->GrandTotal=trim($request->input('grandtotali'));
                    $rec->NetPay=trim($request->input('netpayin'));
                    $rec->Username= $user;
                    $rec->ReceivedBy="-";
                    $rec->DeliveredBy="-";
                    $rec->Common=trim($request->input('commonVal'));
                    $rec->Memo="-";
                    $rec->fiscalyear=$fyear;
                    $rec->save();

                    $comn=$request->commonVal;
                    $receiving = DB::table('receivings')->where('Common', $comn)->latest()->first();
                    $headerid=$receiving->id;
  
                    $syncToReceivingDetail=DB::select('INSERT INTO receivingdetails(ItemId,Quantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,LocationId,RetailerPrice,Wholeseller,Date,RequireSerialNumber,RequireExpireDate,ConvertedQuantity,ConversionAmount,NewUOMId,DefaultUOMId,IsVoid,Memo,TransactionType,TransactionsType,ItemType,HeaderId,Common)SELECT ItemId,Quantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,LocationId,RetailerPrice,Wholeseller,Date,RequireSerialNumber,RequireExpireDate,ConvertedQuantity,ConversionAmount,NewUOMId,DefaultUOMId,IsVoid,Memo,TransactionType,TransactionsType,ItemType,'.$headerid.','.$comn.' FROM receivingholddetails WHERE receivingholddetails.HeaderId='.$holdheaderid);
                   
                    $updn=DB::select('update settings set GRVNumber=GRVNumber+1 where id=1');
                    $updStore=DB::select('update receivingdetails set StoreId='.$storeid.' where HeaderId='.$headerid.'');
                    $deleteHoldData=DB::select('DELETE FROM receivingholddetails WHERE HeaderId='.$holdheaderid);
                    $holdData = receivinghold::find($holdheaderid);
                    $holdData->delete();
                    return Response::json(['success' => '1','receivingId'=>$headerid]);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
        //}      
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function holdstore(Request $request)
    {
        $fiscalyears=null;
        $desfiscalyears=null;
        $fiscalyrcomp=null;
        $fiscalyrstr=null;
        $editdiffstr=0;
        $storeid=$request->store;
        $hiddenstr=$request->hiddenstoreval;
        if($storeid!=null){
            $strdata=store::findorFail($storeid);
            $fiscalyears=$strdata->FiscalYear;
        }
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $fiscalyrcomp=$settings->FiscalYear;

        if($storeid!=null && $fyear==$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $hprefix=$settings->HoldPrefix;
            $hnumber=$settings->HoldNumber;
            $fyear=$settings->FiscalYear;
        }

        if($storeid!=null && $fyear!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $countholdrec = DB::table('receivingholds')->where('fiscalyear',$fiscalyears)->get();
            $getholdcount = $countholdrec->count();
            if($getholdcount==0){
                $hprefix=$settings->HoldPrefix;
                $hnumber=1;
            }
            else if($getholdcount>=1){
                $rechold = DB::table('receivingholds')->where('fiscalyear',$fiscalyears)->orderBy('id', 'desc')->first();
                $docdata=$rechold->DocumentNumber;
                $hprefix = preg_replace('/[^a-zA-Z]/m','',$docdata);
                $numbersfor = preg_replace('/\D/', '', $docdata);
                $numbersfor = substr($numbersfor,0,5);
                $hnumber=$numbersfor+1;
            }
            $fyear=$fiscalyears;
        }

        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $numberPadding=sprintf("%05d",$hnumber);
        $holdNumber=$hprefix.$numberPadding."/".$suffixdoc."-".$suffixdocs;
        $insids=[];
        $detailids=[];
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->tid;
        $rechold=receivinghold::find($findid);

        if($findid!=null){
            if($hiddenstr!=null){//check the old and new store fiscal year
                $strdatahid=store::findorFail($hiddenstr);
                $fiscalyrstr=$strdatahid->FiscalYear;
                if($fiscalyrstr!=$fiscalyears){
                    $editdiffstr=1;
                }
            } 

            $itemidlists=receivingholddetail::where('HeaderId',$request->tid)->get(['ItemId']);
            foreach ($itemidlists as $itemidlists) {
                $insids[] = $itemidlists->ItemId;
            }
            $validator = Validator::make($request->all(), [
                $holdNumber=>"unique:receivingholds,DocumentNumber,$findid",
                'supplier' => ['required'],
                'store' => ['required'],
                'date' => ['before:now'],
            ]);

            $rules=array
            (
                'row.*.ItemId' => 'required',
                'row.*.Quantity' => 'required|gt:0',
                'row.*.UnitCost' => 'required|gt:0',
            );
            $v2= Validator::make($request->all(), $rules);
       
            if($validator->fails())
            {
                return Response::json(['errors' => $validator->errors()]);
            }
            if($v2->fails())
            {
                return response()->json(['errorv2'  => $v2->errors()->all()]);
            }
       
            if (($validator->passes() || $v2->passes()) && $editdiffstr==0) 
            { 
                $storeid=$request->store;
                $receivinghold=receivinghold::updateOrCreate(['id' => $request->tid], [
                'Type' =>"Direct",
                'CustomerId' =>trim($request->supplier),
                'PaymentType' => trim($request->PaymentType),
                'VoucherStatus' => trim($request->VoucherStatus),
                'VoucherType' => trim($request->voucherType),
                'VoucherNumber' => trim($request->VoucherNumber),
                'InvoiceNumber' => trim($request->InvoiceNumber),
                'CustomerMRC' => trim($request->MrcNumber),
                'StoreId' => trim($request->store),
                'PurchaserName' => trim($request->Purchaser),
                'IsVoid' => 0,
                'VoidReason' => "-",
                'VoidedBy' => "-",
                'VoidedDate' => "0000-00-00",
                'TransactionDate' => trim($request->date),
                'Status' => "Hold",
                'WitholdPercent' =>$request->witholdPercenti,
                'WitholdAmount' => $request->witholdingAmntin,
                'SubTotal' => $request->subtotali,
                'Tax' => $request->taxi,
                'GrandTotal' =>$request->grandtotali,
                'NetPay' => $request->netpayin,
                'Username' => $user,
                'Memo' => "-",
                'Common' => $request->commonVal,
                'fiscalyear' => $fyear,
                ]);
                if($v2->passes())
                {
                    if($request->row!=null){
                        foreach ($request->row as $key => $value)
                        {
                            $itemname=$value['ItemId'];
                            $quantity=$value['Quantity'];
                            $unitcost=$value['UnitCost'];
                            $beforetaxcost=$value['BeforeTaxCost'];
                            $taxamount=$value['TaxAmount'];
                            $totalcost=$value['TotalCost'];
                            $common=$value['Common'];
                            $transactiontype=$value['TransactionType'];
                            $itemtype=$value['ItemType'];
                            $storeid=$value['StoreId'];
                            $defaultuomid=$value['DefaultUOMId'];
                            $newuomid=$value['NewUOMId'];
                            $conversionamount=$value['ConversionAmount'];
                            $convertedquantity=$value['ConvertedQuantity'];
                            $retailerprice=$value['RetailerPrice'];
                            $wholeseller=$value['Wholeseller'];
                            $reqserialnum=$value['RequireSerialNumber'];
                            $reqexpiredate=$value['RequireExpireDate'];

                            if(in_array($itemname,$insids)){
                                $updateholddetails=receivingholddetail::where('HeaderId',$request->tid)->where('ItemId',$itemname)->update(['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmount'=>$taxamount,'TotalCost'=>$totalcost,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,'StoreId'=>$storeid,'DefaultUOMId'=>$defaultuomid,'NewUOMId'=>$newuomid,'ConversionAmount'=>$conversionamount,'ConvertedQuantity'=>$convertedquantity,'RetailerPrice'=>$retailerprice,'Wholeseller'=>$wholeseller,'RequireSerialNumber'=>$reqserialnum,'RequireExpireDate'=>$reqexpiredate]);
                            }

                            if(!in_array($itemname,$insids)){
                                $recdt=new receivingholddetail;
                                $recdt->HeaderId=$request->tid;
                                $recdt->ItemId=$itemname;
                                $recdt->Quantity=$quantity;
                                $recdt->UnitCost=$unitcost;
                                $recdt->BeforeTaxCost=$beforetaxcost;
                                $recdt->TaxAmount=$taxamount;
                                $recdt->TotalCost=$totalcost;
                                $recdt->Common=$common;
                                $recdt->TransactionType="Receiving";
                                $recdt->ItemType=$itemtype;
                                $recdt->StoreId=$storeid;
                                $recdt->DefaultUOMId=$defaultuomid;
                                $recdt->NewUOMId=$newuomid;
                                $recdt->ConversionAmount=$conversionamount;
                                $recdt->ConvertedQuantity=$convertedquantity;
                                $recdt->RetailerPrice=$retailerprice;
                                $recdt->Wholeseller=$wholeseller;
                                $recdt->RequireSerialNumber=$reqserialnum;
                                $recdt->RequireExpireDate=$reqexpiredate;
                                $recdt->save();
                            }
                            $detailids[]=$itemname;
                        }
                        receivingholddetail::where('HeaderId',$request->tid)->whereNotIn('ItemId',$detailids)->delete();
                    }

                    else if($request->row==null){
                        receivingholddetail::where('HeaderId',$request->tid)->delete();
                    }
                }
                return Response::json(['success' => '1']);
            }
        }

        if($findid==null){
            $validator = Validator::make($request->all(), [
                $holdNumber=>"unique:receivingholds,DocumentNumber",
                'supplier' => ['required'],
                'store' => ['required'],
                'date' => ['before:now'],
            ]);

            $rules=array
            (
                'row.*.ItemId' => 'required',
                'row.*.Quantity' => 'required|gt:0',
                'row.*.UnitCost' => 'required|gt:0',
            );
            $v2= Validator::make($request->all(), $rules);
       
            if($validator->fails())
            {
                return Response::json(['errors' => $validator->errors()]);
            }
            if($v2->fails())
            {
                return response()->json(['errorv2'  => $v2->errors()->all()]);
            }
       
            if ($validator->passes() || $v2->passes()) 
            { 
                $storeid=$request->store;
                $receivinghold=receivinghold::updateOrCreate(['id' => $request->tid], [
                'Type' =>"Direct",
                'DocumentNumber' => $holdNumber,
                'CustomerId' =>trim($request->supplier),
                'PaymentType' => trim($request->PaymentType),
                'VoucherStatus' => trim($request->VoucherStatus),
                'VoucherType' => trim($request->voucherType),
                'VoucherNumber' => trim($request->VoucherNumber),
                'InvoiceNumber' => trim($request->InvoiceNumber),
                'CustomerMRC' => trim($request->MrcNumber),
                'StoreId' => trim($request->store),
                'PurchaserName' => trim($request->Purchaser),
                'IsVoid' => 0,
                'VoidReason' => "-",
                'VoidedBy' => "-",
                'VoidedDate' => "0000-00-00",
                'TransactionDate' => trim($request->date),
                'Status' => "Hold",
                'WitholdPercent' =>$request->witholdPercenti,
                'WitholdAmount' => $request->witholdingAmntin,
                'SubTotal' => $request->subtotali,
                'Tax' => $request->taxi,
                'GrandTotal' =>$request->grandtotali,
                'NetPay' => $request->netpayin,
                'Username' => $user,
                'Memo' => "-",
                'Common' => $request->commonVal,
                'fiscalyear' => $fyear,
                ]);
                if($v2->passes()&& $request->row!=null)
                {
                    foreach ($request->row as $key => $value)
                    {
                        $itemname=$value['ItemId'];
                        $quantity=$value['Quantity'];
                        $unitcost=$value['UnitCost'];
                        $beforetaxcost=$value['BeforeTaxCost'];
                        $taxamount=$value['TaxAmount'];
                        $totalcost=$value['TotalCost'];
                        $common=$value['Common'];
                        $transactiontype=$value['TransactionType'];
                        $itemtype=$value['ItemType'];
                        $storeid=$value['StoreId'];
                        $defaultuomid=$value['DefaultUOMId'];
                        $newuomid=$value['NewUOMId'];
                        $conversionamount=$value['ConversionAmount'];
                        $convertedquantity=$value['ConvertedQuantity'];
                        $retailerprice=$value['RetailerPrice'];
                        $wholeseller=$value['Wholeseller'];
                        $reqserialnum=$value['RequireSerialNumber'];
                        $reqexpiredate=$value['RequireExpireDate'];
                        $receivinghold->items()->attach($itemname,
                        ['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxcost,'TaxAmount'=>$taxamount,'TotalCost'=>$totalcost,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,'StoreId'=>$storeid,'DefaultUOMId'=>$defaultuomid,'NewUOMId'=>$newuomid,'ConversionAmount'=>$conversionamount,'ConvertedQuantity'=>$convertedquantity,'RetailerPrice'=>$retailerprice,'Wholeseller'=>$wholeseller,'RequireSerialNumber'=>$reqserialnum,'RequireExpireDate'=>$reqexpiredate]);
                    }
                }
                $comn=$request->commonVal;
                $receivnghold = DB::table('receivingholds')->where('Username', $user)->latest()->first();
                $headerid=$receivnghold->id;
                $updn=DB::select('update settings set HoldNumber=HoldNumber+1 where id=1');
                $updStore=DB::select('update receivingholddetails set StoreId='.$storeid.' where HeaderId='.$headerid.'');
                return Response::json(['success' => '1']);
            }
        }

        if($editdiffstr>=1){
            return Response::json(['strdifferrors'=>1]);
        }
    }

    public function storeNewholdItem(Request $request)
    {
        $headerid=$request->itid;
        $storeid=$request->stId;
        $findid=$request->recId;
        $valId=$request->editVal;
      
        if($findid==null)
        {
            $validator = Validator::make($request->all(), [
                'addHoldItem' => ['required'],
                'quantityhold' =>"required|numeric|gt:0",
                'unitcosthold' =>"required|numeric|gt:0",
            ]);
        }
        if($findid!=null)
        {
            $validator = Validator::make($request->all(), [
                'addHoldItem' => ['required'],
                'quantityhold' =>"required|numeric|gt:0",
                'unitcosthold' =>"required|numeric|gt:0",
            ]);
        }

        if($validator->passes())
        {
            try
            {
                $hold=receivingholddetail::updateOrCreate(['id' => $request->recId], [
                'HeaderId' => trim($request->itid),
                'ItemId' => trim($request->addHoldItem),
                'Quantity' => trim($request->quantityhold),
                'UnitCost' =>trim($request->unitcosthold),
                'BeforeTaxCost' =>trim($request->beforetaxhold),
                'TaxAmount' => trim($request->taxamounthold),
                'TotalCost' => trim($request->totalcosthold),
                'StoreId' => trim($request->stId),
                'ConvertedQuantity' => trim($request->convertedqi),
                'ConversionAmount' => trim($request->convertedamnti),
                'NewUOMId' => trim($request->newuomi),
                'DefaultUOMId' => trim($request->defaultuomi),
                'ItemType' => trim($request->itemtypei),
                'TransactionType' =>"Receiving"
                ]);

                $holdrec = DB::table('receivingholds')->where('id', $headerid)->latest()->first();
                        $comm=$holdrec->Common;

                        DB::table('receivingholddetails')
                        ->where('HeaderId', $headerid)
                        ->update(['Common' => $comm]);

                $countitem = DB::table('receivingholddetails')->where('HeaderId', '=', $headerid)->get();
                $getCountItem = $countitem->count();
                
                $pricing = DB::table('receivingholddetails')
                ->select(DB::raw('SUM(BeforeTaxCost) as BeforeTaxCost,SUM(TaxAmount) as TaxAmount,SUM(TotalCost) as TotalCost'))
                ->where('HeaderId', '=', $headerid)
                ->get();

                $updprice=DB::select('update receivingholds set SubTotal=(SELECT SUM(BeforeTaxCost) FROM receivingholddetails WHERE HeaderId='.$headerid.'),
                Tax=(SELECT SUM(TaxAmount) FROM receivingholddetails WHERE HeaderId='.$headerid.'),
                GrandTotal=(SELECT SUM(TotalCost) FROM receivingholddetails WHERE HeaderId='.$headerid.')
                where id='.$headerid.'');

                return Response::json(['success' =>  '1','Totalcount'=>$getCountItem,'PricingVal'=>$pricing]);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }


    public function storeNewRecItem(Request $request)
    {
        $headerid=$request->recevingedit;
        $storeid=$request->receivingstoreid;
        $ss=$request->receivingidinput;
        $findid=$request->recevingedit;
        $valId=$request->editVal;
        $hids=$request->receIds;

        if($findid==null)
        {
            $validator = Validator::make($request->all(), [
                'addHoldItem' => ['required',
                Rule::unique('receivingdetails', 'ItemId')->where(function ($query) use ($hids) {
                    return $query->where('HeaderId', $hids);
                })
                ],
                'quantityhold' =>"required|numeric|min:1|not_in:0'",
                'unitcosthold' =>"required",
            ]);

           
        }
        if($findid!=null)
        {
            $validator = Validator::make($request->all(), [
                'addHoldItem' =>'required',
                'quantityhold' =>"required|numeric|min:1|gt:0",
                'unitcosthold' =>"required|numeric|min:1|gt:0",
            ]);

        }

        if($validator->passes())
        {
            try
            {
                $hold=receivingdetail::updateOrCreate(['id' => $request->recevingedit], [
                'HeaderId' => trim($request->receIds),
                'ItemId' => trim($request->addHoldItem),
                'Quantity' => trim($request->quantityhold),
                'UnitCost' =>trim($request->unitcosthold),
                'BeforeTaxCost' =>trim($request->beforetaxhold),
                'TaxAmount' => trim($request->taxamounthold),
                'TotalCost' => trim($request->totalcosthold),
                'StoreId' => trim($request->receivingstoreid),
                'ConvertedQuantity' => trim($request->convertedqi),
                'ConversionAmount' => trim($request->convertedamnti),
                'NewUOMId' => trim($request->newuomi),
                'DefaultUOMId' => trim($request->defaultuomi),
                'ItemType' => trim($request->itemtypei),
                'TransactionType' =>"Receiving"
                  ]);
                    $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $hids)->get();
                    $getCountItem = $countitem->count();
                    
                    $pricing = DB::table('receivingdetails')
                    ->select(DB::raw('SUM(BeforeTaxCost) as BeforeTaxCost,SUM(TaxAmount) as TaxAmount,SUM(TotalCost) as TotalCost'))
                    ->where('HeaderId', '=', $hids)
                    ->get();
    
                    $updprice=DB::select('update receivings set SubTotal=(SELECT SUM(BeforeTaxCost) FROM receivingdetails WHERE HeaderId='.$hids.'),
                    Tax=(SELECT SUM(TaxAmount) FROM receivingdetails WHERE HeaderId='.$hids.'),
                    GrandTotal=(SELECT SUM(TotalCost) FROM receivingdetails WHERE HeaderId='.$hids.')
                    where id='.$hids.'');
    
                return Response::json(['success' =>  '1','Totalcount'=>$getCountItem,'PricingVal'=>$pricing]);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }

        }

        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function SettleWitholdCon(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $customerid=$request->WitholdCustomerId;
        $transactiondate=$request->witholdTransactionDate;
        $receiptnumber=$request->ReceiptNumber;
        $ids=$request->selectedIdsWithold;
        $recId=$request->recSettIds;
        $settleName="Settled";
      
        
        if($receiptnumber!=null)
        {
            $getRecProperty=DB::select('SELECT COUNT(id) AS CountId FROM receivings WHERE WitholdReceipt='.$receiptnumber.' AND receivings.id NOT IN('.$ids.')');
            foreach($getRecProperty as $row)
            {
                $cid=$row->CountId;
                if($cid>=1)
                {
                    return Response::json(['recerror' =>  "error"]);
                }
            }
        }

        $validator = Validator::make($request->all(), [
            'ReceiptNumber' =>'required|numeric',
        ]);

        if($validator->passes())
        {
            try
            {
                $currentDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
                $updateReceipt=DB::select('update receivings set WitholdReceipt='.$receiptnumber.',IsWitholdSettle="'.$settleName.'",WitholdSettledBy="'.$user.'",WitholdSettleDate="'.$currentDate.'",IsSeparatelySettled=1 where id IN('.$ids.')');
                $countitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->get();
                $getTotalCount = $countitem->count();

                $settcountitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->where('IsWitholdSettle', '=', $settleName)
                ->get();
                $getSettledCount = $settcountitem->count();

                $notsettcountitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->where('IsWitholdSettle', '!=', $settleName)
                ->get();
                $getNotSettledCount = $notsettcountitem->count();

                $recData=DB::select('SELECT * FROM receivings WHERE receivings.id='.$recId.'');

                return Response::json(['success' =>  '1','TotalCount'=>$getTotalCount,'Settled'=>$getSettledCount,'NotSettled'=>$getNotSettledCount,'recData'=>$recData]);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }

        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }


    public function unsettledControl(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $ids=$request->unsettledid;
        $customerid=$request->UnWitholdCustomerId;
        $transactiondate=$request->UnwitholdTransactionDate;
        $receiptnumber=$request->ReceiptNumber;
        $recId=$request->singleUnSettledId;
        $currentDate=Carbon::today()->toDateString();
        $notSettled="Not-Settled";
        $settleName="Settled";
        try
        {
            $updateReceipt=DB::select('update receivings set WitholdReceipt=null,IsWitholdSettle="'.$notSettled.'",WitholdSettledBy=null,WitholdSettleDate=null,IsSeparatelySettled=0 where id IN('.$ids.')');
            $countitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->get();
                $getTotalCount = $countitem->count();

                $settcountitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->where('IsWitholdSettle', '=', $settleName)
                ->get();
                $getSettledCount = $settcountitem->count();

                $notsettcountitem = DB::table('receivings')
                ->where('CustomerId', '=', $customerid)
                ->where('TransactionDate', '=', $transactiondate)
                ->where('IsWitholdSettle', '!=', $settleName)
                ->get();
                $getNotSettledCount = $notsettcountitem->count();

                $recData=DB::select('SELECT * FROM receivings WHERE receivings.id='.$recId.'');

                return Response::json(['success'=>'1','TotalCount'=>$getTotalCount,'Settled'=>$getSettledCount,'NotSettled'=>$getNotSettledCount,'recData'=>$recData]);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }


    public function SettleWitholdConSep(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $receiptnumber=$request->ReceiptNumbers;
        $ids=$request->separatesettid;
        $settleName="Settled";
      
        $currentDate=Carbon::today()->toDateString();
        
        if($receiptnumber!=null)
        {
            $getRecProperty=DB::select('SELECT COUNT(id) AS CountId FROM receivings WHERE WitholdReceipt='.$receiptnumber.' AND id!='.$ids.'');
            foreach($getRecProperty as $row)
            {
                $cnt=$row->CountId;
                if($cnt>=1)
                {
                    return Response::json(['recerror' =>  "error",'cnt'=>$cnt]);
                }
            }  
        }

        $validator = Validator::make($request->all(), [
            'ReceiptNumbers' =>'required|numeric',
        ]);

        if($validator->passes())
        {
            try
            {
                $updateReceipt=DB::select('update receivings set WitholdReceipt='.$receiptnumber.',IsWitholdSettle="'.$settleName.'",WitholdSettledBy="'.$user.'",WitholdSettleDate="'.$currentDate.'",IsSeparatelySettled=1 where id='.$ids.'');
                return Response::json(['success' =>  '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }

        }

        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function getAllUoms(Request $request,$id)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $regitem = DB::table('regitems')->where('id', $id)->latest()->first();
        $uomid=$regitem->MeasurementId;
        $retailerp=$regitem->RetailerPrice;
        $wholeseller=$regitem->WholesellerPrice;
        $taxper=$regitem->TaxTypeId;
        $itemtype=$regitem->Type;
        $cnv=uom::find($uomid);
        $defuom=$cnv->Name;
        $conv=DB::select('SELECT t.id,t.FromUomID,w1.Name AS FromUnitName,t.ToUomID,w2.Name AS ToUnitName,t.Amount,t.ActiveStatus FROM conversions AS t JOIN uoms AS w1 on w1.id=t.FromUomID JOIN uoms AS w2 on w2.id=t.ToUomID WHERE t.FromUomID='.$uomid.' AND t.ActiveStatus="Active"');
        $getCost=DB::select('SELECT UnitCost FROM transactions WHERE ItemId='.$id.' AND TransactionsType NOT IN("Void","Undo-Void")ORDER BY id DESC LIMIT 1');
        if($getCost==null)
        {
            $getLastCost=0;
        }
        foreach($getCost as $row)
        {
            if($row!=null)
            {
                $getLastCost=$row->UnitCost;
            }
            if($row==null)
            {
                $getLastCost=0;
            }
            if($row=="")
            {
                $getLastCost=0;
            }
        }
        
        return response()->json(['sid'=>$conv,'defuom'=>$defuom,'defuomid'=>$uomid,'lastCost'=>$getLastCost,'retailer'=>$retailerp,'wholeseller'=>$wholeseller,'taxpr'=>$taxper,'itemtype'=>$itemtype]);
    }
    
    public function getConversionAmount(Request $request,$id,$nid)
    {
        $conversion = DB::table('conversions')->where('FromUomID', $id)->where('ToUomID', $nid)->latest()->first();
        $amnt=$conversion->Amount;
        return response()->json(['sid'=>$amnt]);
    }

    public function showReceivingDetailData($id)
    {
        $HeaderId=$id;
        $columnName="HeaderId";
        $detailTable=DB::select('SELECT receivingdetails.id,receivingdetails.ItemId,receivingdetails.HeaderId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKU,regitems.RequireSerialNumber,regitems.RequireExpireDate,uoms.Name AS UOM,receivingdetails.Quantity,receivingdetails.UnitCost,receivingdetails.BeforeTaxCost,receivingdetails.TaxAmount,receivingdetails.TotalCost,receivingdetails.StoreId,(SELECT COUNT(item_id) FROM serialandbatchnums WHERE item_id=receivingdetails.ItemId AND header_id=receivingdetails.HeaderId) AS ItemCount FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id INNER JOIN uoms ON receivingdetails.NewUOMId=uoms.id where receivingdetails.HeaderId='.$HeaderId);
        return datatables()->of($detailTable)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {     
            $addserbtn="";
            $btn =  ' <a data-id="'.$data->id.'" data-HeaderId="'.$data->HeaderId.'" data-uom="'.$data->UOM.'" class="btn btn-icon btn-gradient-info btn-sm editRecDatas" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
            $btn = $btn.' <a data-id="'.$data->id.'" data-hid="'.$data->HeaderId.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm" data-target="#receivingremovemodal" data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
            if($data->RequireSerialNumber=='Not-Require' && $data->RequireExpireDate=='Not-Require'){
                $addserbtn="";
            }
            else{
                $addserbtn = ' <a data-id="'.$data->id.'" data-HeaderId="'.$data->HeaderId.'" data-headerid="'.$data->HeaderId.'" data-uom="'.$data->UOM.'" data-reqsn="'.$data->RequireSerialNumber.'" data-reqed="'.$data->RequireExpireDate.'" data-itemid="'.$data->ItemId.'" data-storeid="'.$data->StoreId.'" data-itemcnt="'.$data->ItemCount.'" data-qnt="'.$data->Quantity.'" data-itmname="'.$data->ItemName.'" class="btn btn-icon btn-gradient-info btn-sm addSerialnumbes" data-toggle="modal" id="mediumButton" style="color: white;" title="Add serial number, batch number or expire date"><i class="fa fa-plus"></i></a>';
            }     
            
            return $btn.$addserbtn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showHoldDetailData($id)
    {
        $HeaderId=$id;
        $columnName="HeaderId";
        $detailTable=DB::select('SELECT receivingholddetails.id,receivingholddetails.ItemId,receivingholddetails.HeaderId,regitems.Code AS ItemCode,regitems.Name AS ItemName,uoms.Name AS UOM,regitems.SKUNumber AS SKUNumber,uoms.Name AS UOM,receivingholddetails.Quantity,receivingholddetails.UnitCost,receivingholddetails.BeforeTaxCost,receivingholddetails.TaxAmount,receivingholddetails.TotalCost FROM receivingholddetails INNER JOIN regitems ON receivingholddetails.ItemId=regitems.id INNER JOIN uoms ON receivingholddetails.NewUOMId=uoms.id where receivingholddetails.HeaderId='.$HeaderId);
        return datatables()->of($detailTable)
        ->addIndexColumn()
            ->addColumn('action', function($data)
            {     
                 $btn = ' <a data-id="'.$data->id.'" data-HeaderId="'.$data->HeaderId.'" data-uom="'.$data->UOM.'" class="btn btn-icon btn-gradient-info btn-sm editHoldItem" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                 $btn = $btn.' <a data-id="'.$data->id.'" data-hid="'.$data->HeaderId.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm" data-target="#holdremovemodal" data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                 return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showRecDetailData($id)
    {
        $HeaderId=$id;
        $columnName="HeaderId";
        $detailTable=DB::select('SELECT receivingdetails.id,receivingdetails.ItemId,receivingdetails.HeaderId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,uoms.Name AS UOM,receivingdetails.Quantity,receivingdetails.UnitCost,receivingdetails.BeforeTaxCost,receivingdetails.TaxAmount,receivingdetails.TotalCost,COALESCE(CONCAT((SELECT GROUP_CONCAT(BatchNumber," ") FROM serialandbatchnums WHERE header_id=receivingdetails.HeaderId AND item_id=regitems.id AND serialandbatchnums.TransactionType=2)),"") AS BatchNumber,COALESCE(CONCAT((SELECT GROUP_CONCAT(SerialNumber," ") FROM serialandbatchnums WHERE header_id=receivingdetails.HeaderId AND item_id=regitems.id AND serialandbatchnums.TransactionType=2)),"") AS SerialNumber,COALESCE(CONCAT((SELECT GROUP_CONCAT(ExpireDate," ") FROM serialandbatchnums WHERE header_id=receivingdetails.HeaderId AND item_id=regitems.id AND serialandbatchnums.TransactionType=2)),"") AS ExpireDate,COALESCE(CONCAT((SELECT GROUP_CONCAT(ManufactureDate," ") FROM serialandbatchnums WHERE header_id=receivingdetails.HeaderId AND item_id=regitems.id AND serialandbatchnums.TransactionType=2)),"") AS ManufactureDate,regitems.RequireSerialNumber,regitems.RequireExpireDate FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id INNER JOIN uoms ON receivingdetails.NewUOMId=uoms.id where receivingdetails.HeaderId='.$HeaderId.' order by receivingdetails.id asc');
        return datatables()->of($detailTable)
        ->addIndexColumn()
            ->addColumn('action', function($data)
            {     
                 $btn =  ' <a data-id="'.$data->ItemId.'" class="btn btn-icon btn-gradient-info btn-sm showItemInfos" onclick="showItemInfos('.$data->ItemId.')" data-toggle="modal" id="mediumButton" data-target="#examplemodal-locedit" style="color: white;" title="Show Item Info"><i class="fa fa-info"></i></a>';
                 $btn =  $btn.' <a data-id="'.$data->id.'" data-HeaderId="'.$data->HeaderId.'" class="btn btn-icon btn-gradient-info btn-sm editHoldItem" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                 $btn = $btn.' <a data-id="'.$data->id.'" data-hid="'.$data->HeaderId.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm" data-target="#holdremovemodal" data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                 return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showWitholdingDataTable($cusId,$trDate)
    {
        $detailTable=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.VoucherNumber,receivings.SubTotal,receivings.WitholdReceipt,receivings.IsSeparatelySettled FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND receivings.Status NOT IN("Void") AND customers.CustomerCategory NOT IN("Foreigner-Supplier","Person")');
        return datatables()->of($detailTable)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {     
            $btn =  '<input type="checkbox" data-id="'.$data->id.'" class="btn btn-icon btn-xl settleSeparateCbx">';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showWitholdingDataTableSep($cusId,$trDate)
    {
        $detailTable=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.VoucherNumber,receivings.SubTotal,receivings.WitholdReceipt,receivings.IsSeparatelySettled FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND receivings.Status NOT IN("Void") AND customers.CustomerCategory NOT IN("Foreigner-Supplier","Person") AND receivings.IsSeparatelySettled=0');
        return datatables()->of($detailTable)
        ->addIndexColumn()
            ->addColumn('action', function($data)
            {     
                 $btn =  '<a data-id="'.$data->id.'" class="btn btn-icon btn-gradient-warning btn-sm settleSeparate" onclick="settleSeparate('.$data->id.')" data-toggle="modal" id="mediumButton" style="color: white;" title="Add / Edit WitholdReceipt"><i class="fa fa-plus"></i></a>';
                  return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function showWitholdingDataTableSepSelected($cusId,$trDate,$ids)
    {
        $detailTable=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,receivings.VoucherNumber,receivings.SubTotal,receivings.WitholdReceipt,receivings.IsSeparatelySettled FROM receivings INNER JOIN customers ON receivings.CustomerId=customers.id WHERE receivings.TransactionDate="'.$trDate.'" AND receivings.CustomerId='.$cusId.' AND receivings.Status NOT IN("Void") AND customers.CustomerCategory NOT IN("Foreigner-Supplier","Person") AND receivings.id IN('.$ids.')');
        return datatables()->of($detailTable)
        ->addIndexColumn()
            ->addColumn('action', function($data)
            {     
                 $btn =  '<a data-id="'.$data->id.'" class="btn btn-icon btn-gradient-warning btn-sm settleSeparate" onclick="settleSeparate('.$data->id.')" data-toggle="modal" id="mediumButton" style="color: white;" title="Add / Edit WitholdReceipt"><i class="fa fa-plus"></i></a>';
                  return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function editHold($id)
    {
        $countitem = DB::table('receivingholddetails')->where('HeaderId', '=', $id)
            ->get();
        $getCountItem = $countitem->count();
        $rechold = receivinghold::find($id);

        $data = receivingholddetail::join('receivingholds', 'receivingholddetails.HeaderId', '=', 'receivingholds.id')
            ->join('regitems', 'receivingholddetails.ItemId', '=', 'regitems.id')
            ->join('uoms', 'receivingholddetails.DefaultUOMId', '=', 'uoms.id')
            ->where('receivingholddetails.HeaderId', $id)
            ->orderBy('receivingholddetails.id','asc')
            ->get(['receivingholds.*','receivingholddetails.*','receivingholddetails.Common AS recdetcommon','receivingholddetails.StoreId AS recdetstoreid',
            'receivingholddetails.RequireSerialNumber AS ReSerialNm','receivingholddetails.RequireExpireDate AS ReExpDate','regitems.Name AS ItemName','regitems.Code AS ItemCode',DB::raw('IFNULL(regitems.SKUNumber,"") AS SKUNumber'),
            'uoms.Name AS UomName']);

        return response()->json(['recHold'=>$rechold,'count'=>$getCountItem,'receivingdt'=>$data]);
    }

    public function editReceiving($id)
    {
        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $id)
            ->get();
        $getCountItem = $countitem->count();
        $recdata = receiving::find($id);
        $customerid=$recdata->CustomerId;
        $strid=$recdata->StoreId;

        $strdata=store::findorFail($strid);
        $fiscalyears=$strdata->FiscalYear;

        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;

        $cusdata=customer::find($customerid);
        $custmercategory=$cusdata->CustomerCategory;
        $data = receivingdetail::join('receivings', 'receivingdetails.HeaderId', '=', 'receivings.id')
            ->join('regitems','receivingdetails.ItemId', '=', 'regitems.id')
            ->join('uoms','receivingdetails.DefaultUOMId', '=', 'uoms.id')
            ->where('receivingdetails.HeaderId', $id)
            ->orderBy('receivingdetails.id','asc')
            ->get(['receivings.*','receivingdetails.*','receivingdetails.Common AS recdetcommon','receivingdetails.StoreId AS recdetstoreid',
            'receivingdetails.RequireSerialNumber AS ReSerialNm','receivingdetails.RequireExpireDate AS ReExpDate','regitems.Name AS ItemName','regitems.Code AS ItemCode',DB::raw('IFNULL(regitems.SKUNumber,"") AS SKUNumber'),
            'uoms.Name AS UomName']);
        return response()->json(['recData'=>$recdata,'count'=>$getCountItem,'receivingdt'=>$data,'cuscatdata'=>$custmercategory,'fiscalyr'=>$fiscalyr,'fiscalyrval'=>$fiscalyears]);
    }

    public function editHoldItem($id)
    {
        $recholdId = receivingholddetail::find($id);
        return response()->json(['recHoldId'=>$recholdId]);
    }

    public function editReceivingItem($id)
    {
        $recdataId = receivingdetail::find($id);
        return response()->json(['recDataId'=>$recdataId]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function deleteHoldData($id)
    {
        $deleteHoldData=DB::select('DELETE FROM receivingholddetails WHERE HeaderId='.$id);
        $holdData = receivinghold::find($id);
        $holdData->delete();
        return Response::json(['success' => 'Hold Data Removed']);
    }

    public function deleteHoldItem(Request $request, $id)
    {
        $headerid=$request->holdremoveheaderid;
        $st=$request->subtotali;
        $holdItem = receivingholddetail::find($id);
        $holdItem->delete();

        $countitem = DB::table('receivingholddetails')->where('HeaderId', '=', $headerid)->get();
        $getCountItem = $countitem->count();

        $pricing = DB::table('receivingholddetails')
        ->select(DB::raw('SUM(BeforeTaxCost) as BeforeTaxCost,SUM(TaxAmount) as TaxAmount,SUM(TotalCost) as TotalCost'))
        ->where('HeaderId', '=', $headerid)
        ->get();
        $updprice=DB::select('update receivingholds set SubTotal=(SELECT SUM(BeforeTaxCost) FROM receivingholddetails WHERE HeaderId='.$headerid.'),
        Tax=(SELECT SUM(TaxAmount) FROM receivingholddetails WHERE HeaderId='.$headerid.'),
        GrandTotal=(SELECT SUM(TotalCost) FROM receivingholddetails WHERE HeaderId='.$headerid.')
        where id='.$headerid.'');

        return Response::json(['success' => 'Item Removed','Totalcount'=>$getCountItem,'PricingVal'=>$pricing]);
    }

    public function deleteReceivingItem(Request $request, $id)
    {
        $headerid=$request->receivingremoveheaderid;
        $st=$request->subtotali;
        $recevingItem = receivingdetail::find($id);
        $recevingItem->delete();

        $countitem = DB::table('receivingdetails')->where('HeaderId', '=', $headerid)->get();
        $getCountItem = $countitem->count();

        $pricing = DB::table('receivingdetails')
        ->select(DB::raw('SUM(BeforeTaxCost) as BeforeTaxCost,SUM(TaxAmount) as TaxAmount,SUM(TotalCost) as TotalCost'))
        ->where('HeaderId', '=', $headerid)
        ->get();
        $updprice=DB::select('update receivings set SubTotal=(SELECT SUM(BeforeTaxCost) FROM receivingdetails WHERE HeaderId='.$headerid.'),
        Tax=(SELECT SUM(TaxAmount) FROM receivingdetails WHERE HeaderId='.$headerid.'),
        GrandTotal=(SELECT SUM(TotalCost) FROM receivingdetails WHERE HeaderId='.$headerid.')
        where id='.$headerid.'');
        return Response::json(['success' => 'Item Removed','Totalcount'=>$getCountItem,'PricingVal'=>$pricing]);
    }

    public function updateChecked(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->checkedid;
        
        $getCheckedVal=DB::select('SELECT COUNT(ItemId) AS ItemCount FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id WHERE HeaderId='.$findid.' AND receivingdetails.Quantity!=(SELECT COUNT(ItemId) FROM serialandbatchnums WHERE serialandbatchnums.header_id=receivingdetails.HeaderId AND serialandbatchnums.item_id=receivingdetails.ItemId) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
        foreach($getCheckedVal as $row)
        {
            $avaq=$row->ItemCount;
        }
        $avaqp = (float)$avaq;
        if($avaqp>=1){
            $getItemName=DB::select('SELECT regitems.Name AS ItemName FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id WHERE HeaderId='.$findid.' AND receivingdetails.Quantity!=(SELECT COUNT(ItemId) FROM serialandbatchnums WHERE serialandbatchnums.header_id=receivingdetails.HeaderId AND serialandbatchnums.item_id=receivingdetails.ItemId) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
            return Response::json(['valerror' =>"error",'countedval'=>$avaqp,'countItems'=>$getItemName]);
        }
        else{
            $rec=receiving::find($findid);
            $rec->CheckedBy= $user;
            $rec->CheckedDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
            //$rec->CheckedDate=Carbon::today()->toDateString();
            $rec->Status="Checked";
            $rec->save();
            return Response::json(['success' => '1']);
        }   
    }

    public function updatePending(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->pendingid;
        $rec=receiving::find($findid);
        $rec->ChangeToPendingBy= $user;
        $rec->ChangeToPendingDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
        //$rec->ChangeToPendingDate=Carbon::today()->toDateString();
        $rec->Status="Pending";
        $rec->save();
        return Response::json(['success' => '1']);
    }

    public function updateHide(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->hiderecid;
        $rec=receiving::find($findid);
        $rec->IsHide="1";
        $rec->save();
        return Response::json(['success' => '1']);
    }

    public function updateShow(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->showrecid;
        $rec=receiving::find($findid);
        $rec->IsHide="0";
        $rec->save();
        return Response::json(['success' => '1']);
    }

    public function updateConfimed(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->confirmid;
        $rec=receiving::find($findid);
        $fiscalyr=$rec->fiscalyear;
        $settingsval = DB::table('settings')->latest()->first();
        //$fiscalyr=$settingsval->FiscalYear; 
        $getCheckedVal=DB::select('SELECT COUNT(ItemId) AS ItemCount FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id WHERE HeaderId='.$findid.' AND receivingdetails.Quantity!=(SELECT COUNT(ItemId) FROM serialandbatchnums WHERE serialandbatchnums.header_id=receivingdetails.HeaderId AND serialandbatchnums.item_id=receivingdetails.ItemId) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
        foreach($getCheckedVal as $row)
        {
            $avaq=$row->ItemCount;
        }
        $avaqp = (float)$avaq;
        if($avaqp>=1){
            $getItemName=DB::select('SELECT regitems.Name AS ItemName FROM receivingdetails INNER JOIN regitems ON receivingdetails.ItemId=regitems.id WHERE HeaderId='.$findid.' AND receivingdetails.Quantity!=(SELECT COUNT(ItemId) FROM serialandbatchnums WHERE serialandbatchnums.header_id=receivingdetails.HeaderId AND serialandbatchnums.item_id=receivingdetails.ItemId) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
            return Response::json(['valerror' =>  "error",'countedval'=>$avaqp,'countItems'=>$getItemName]);
        }
        else{
            
            $docnum=$rec->DocumentNumber;
            $syncToTransactions=DB::select('INSERT INTO transactions(HeaderId,ItemId,StockIn,UnitCost,BeforeTaxCost,TaxAmountCost,TotalCost,StoreId,TransactionType,ItemType,DocumentNumber,TransactionsType,FiscalYear,Date)SELECT HeaderId,ItemId,ConvertedQuantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,TransactionType,ItemType,"'.$docnum.'","Receiving","'.$fiscalyr.'","'.Carbon::now()->toDateString().'" FROM receivingdetails WHERE receivingdetails.HeaderId='.$findid);
            $trtype="Void";
            $undotransaction="Undo-Void";
            $rec->ConfirmedBy=$user;
            $rec->ConfirmedDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
            //$rec->ConfirmedDate=Carbon::today()->toDateString();
            $rec->Status="Confirmed";
            $rec->save();

            $updateMaxCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.MaxCost = (SELECT ROUND(COALESCE(MAX(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            $updateAverageCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.averageCost = (SELECT ROUND(COALESCE(SUM(BeforeTaxCost),0)/(COALESCE(SUM(StockIn),0))*1.15,2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            $updateMinCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.minCost = (SELECT ROUND(COALESCE(MIN(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            $updateSerNum=DB::select('UPDATE serialandbatchnums SET IsConfirmed=1 WHERE header_id='.$findid.' AND TransactionType=2');
            $syncToSerialNumberHistory=DB::select('INSERT INTO serialnumberhistories(serialnumheader_id,transactionheader_id,DocumentNumber,TransactionType,TransactionDate)SELECT id,'.$findid.',"'.$docnum.'","2","'.Carbon::today()->toDateString().'" from serialandbatchnums where header_id='.$findid.' AND TransactionType=2');
            return Response::json(['success' => '1']);
        }
    }

    public function receivingVoid(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $itemidvals="";
        $runqnt="0";
        $totalqnt="0";
        $eachqntval="0";
        $avaq="0";
        $tempcntitemid=[];
        $totalitemid=[];
        $eachqnt=[];
        $findid=$request->voidid;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $rec=receiving::find($findid);
        $customerid=$rec->CustomerId;
        $transactiondate=$rec->TransactionDate;
        $storeId=$rec->StoreId;
        $fiscalyearval=$rec->fiscalyear;
        // $getApprovedQuantity=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM receivingdetails AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$findid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeId.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.Quantity)<0');
        // foreach($getApprovedQuantity as $row)
        // {
        //     $avaq=$row->ApprovedItems;
        // }
        $dropTable=DB::unprepared( DB::raw('DROP TEMPORARY TABLE IF EXISTS rectemp'.$userid.''));
        $creatingtemptables =DB::statement('CREATE TEMPORARY TABLE rectemp'.$userid.' SELECT transactions.id,transactions.HeaderId,transactions.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,transactions.StoreId,uoms.Name AS UOM,transactions.StockIn,transactions.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY transactions.ItemId,transactions.StoreId ORDER BY transactions.id ASC)) AS AvailableQuantity,transactions.TransactionsType,transactions.FiscalYear FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id INNER JOIN stores ON transactions.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE transactions.ItemId IN(SELECT receivingdetails.ItemId FROM receivingdetails WHERE receivingdetails.HeaderId='.$findid.') AND transactions.FiscalYear='.$fiscalyearval.'');
        $modifytemptable=DB::statement('ALTER TABLE rectemp'.$userid.' MODIFY id INT NOT NULL AUTO_INCREMENT PRIMARY KEY');
        $recdetails=receivingdetail::where('HeaderId',$findid)->get(['ItemId','Quantity']);
        foreach ($recdetails as $recdetails) {
            $itemidvals = $recdetails->ItemId;
            $itemqnt = $recdetails->Quantity;
            $updatestockingquantity=DB::select('INSERT INTO rectemp'.$userid.' (HeaderId,ItemId,StockOut,StoreId,TransactionsType,FiscalYear) VALUES ('.$findid.','.$itemidvals.','.$itemqnt.','.$storeId.',"Receiving",'.$fiscalyearval.')');
            $gettemptable=DB::select('SELECT rectemp'.$userid.'.id,rectemp'.$userid.'.HeaderId,rectemp'.$userid.'.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,rectemp'.$userid.'.StoreId,uoms.Name AS UOM,rectemp'.$userid.'.StockIn,rectemp'.$userid.'.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY rectemp'.$userid.'.ItemId,rectemp'.$userid.'.StoreId ORDER BY rectemp'.$userid.'.id ASC)) AS AvailableQuantity,rectemp'.$userid.'.TransactionsType FROM rectemp'.$userid.' INNER JOIN regitems ON rectemp'.$userid.'.ItemId=regitems.id INNER JOIN stores ON rectemp'.$userid.'.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE rectemp'.$userid.'.ItemId='.$itemidvals.' AND rectemp'.$userid.'.FiscalYear='.$fiscalyearval.' AND rectemp'.$userid.'.StoreId='.$storeId.'');
            foreach($gettemptable as $row){
                $eachqntval=$row->AvailableQuantity;
                $eachqnt[]=$row->AvailableQuantity;
                if($eachqntval<0){
                    $tempcntitemid[]=$row->ItemId;
                    $runqnt+=1;//increment on each loop if items quantity gets negative.
                }
            }
            if($eachqntval<0){
                $totalitemid[]=$itemidvals;
                $totalqnt+=1;//increment the last item quantity gets negative.
            }
        }
        $tempididval=implode(',',$tempcntitemid);
        $totalitemidval=implode(',',$totalitemid);
        $totaluniqueval = count(array_unique(array_merge($tempcntitemid,$totalitemid)));
        
        if($runqnt>=1||$totalqnt>=1)
        {
            $allitems=$tempididval.",".$totalitemidval;
            $getItemLists=DB::select('SELECT DISTINCT regitems.Name,regitems.id AS ApprovedItems,regitems.id AS AvailableItems FROM regitems WHERE regitems.id IN('.$allitems.')');
            return Response::json(['valerror'=>"error",'countedval'=>$totaluniqueval,'countItems'=>$getItemLists]);
        }
        else
        {
            $validator = Validator::make($request->all(), [
                'Reason'=>"required",
            ]);
            if ($validator->passes()) 
            {
                $receivngcon = DB::table('receivings')->where('id',$findid)->latest()->first();
                $docnum=$receivngcon->DocumentNumber;
                $fyear=$receivngcon->fiscalyear;
                $transactiontype="Receiving";

                $updatebeforetax=DB::select('update transactions set transactions.IsPriceVoid=1 where transactions.HeaderId='.$findid.' AND transactions.TransactionType IN("Receiving") AND transactions.TransactionsType IN("Receiving","Undo-Void")');

                $syncToTransactionVoid=DB::select('INSERT INTO transactions(HeaderId,ItemId,StockOut,UnitCost,BeforeTaxCost,TaxAmountCost,TotalCost,StoreId,TransactionType,TransactionsType,ItemType,DocumentNumber,FiscalYear,IsVoid,Date)SELECT HeaderId,ItemId,ConvertedQuantity,"0",BeforeTaxCost,TaxAmount,TotalCost,StoreId,TransactionType,"Void",ItemType,"'.$docnum.'","'.$fyear.'","1","'.Carbon::now()->toDateString().'" FROM receivingdetails WHERE receivingdetails.HeaderId='.$findid);

                $updateStatus=DB::select('update receivings set StatusOld=Status where id='.$findid.'');
                $rec->Status="Void";
                $rec->IsVoid="1";
                $vnumber=$rec->VoucherNumber;//get voucher number
                $rec->VoucherNumber=$vnumber."(void".$findid.")";
                $rec->VoidedBy=$user;
                $rec->VoidReason=trim($request->input('Reason'));
                $rec->VoidedDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
                //$rec->VoidedDate=Carbon::today()->toDateString();
                // $rec->UndoVoidBy="";
                // $rec->UndoVoidDate="";
                $rec->save();

                $updateWithold=DB::select('update receivings set IsWitholdSettle="Not-Settled",WitholdReceipt=null,WitholdSettledBy=null,WitholdSettleDate=null,IsSeparatelySettled=0 where receivings.CustomerId='.$customerid.' AND receivings.TransactionDate="'.$transactiondate.'"');

                $transactiontype="Receiving";
                $undotransaction="Undo-Void";

                $updateMaxCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.MaxCost = (SELECT ROUND(COALESCE(MAX(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                $updateAverageCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.averageCost = (SELECT ROUND(COALESCE(SUM(BeforeTaxCost),0)/(COALESCE(SUM(StockIn),0))*1.15,2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                $updateMinCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.minCost = (SELECT ROUND(COALESCE(MIN(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
                
                return Response::json(['success' => '1','customer'=>$customerid,'transactiondate'=>$transactiondate]);
            }
            else
            {
                return Response::json(['errors' => $validator->errors()]);
            }
        }
    }

    public function receivingRecVoid(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->voidid;
        $rec=receiving::find($findid);
        $customerid=$rec->CustomerId;
        $transactiondate=$rec->TransactionDate;
        $validator = Validator::make($request->all(), [
            'Reason'=>"required",
        ]);
        if ($validator->passes()) 
        {
            $updateStatus=DB::select('update receivings set StatusOld=Status where id='.$findid.'');
            $rec->Status="Void";
            $rec->IsVoid="1";
            $vnumber=$rec->VoucherNumber;//get voucher number
            $rec->VoucherNumber=$vnumber."(void".$findid.")";
            $rec->VoidedBy=$user;
            $rec->VoidReason=trim($request->input('Reason'));
            $rec->VoidedDate=Carbon::today()->toDateString();
            //$rec->UndoVoidBy="";
            //$rec->UndoVoidDate="";
            $rec->save();
            $updateWithold=DB::select('update receivings set IsWitholdSettle="Not-Settled",WitholdReceipt=null,WitholdSettledBy=null,WitholdSettleDate=null,IsSeparatelySettled=0 where receivings.CustomerId='.$customerid.' AND receivings.TransactionDate="'.$transactiondate.'"');
            return Response::json(['success' => '1']);
        }
        else
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function undoReceivingVoid(Request $request)
    {
        $findid=$request->undovoidid;
        $rec=receiving::find($findid);
        $vnumber=$rec->VoucherNumber;//get voucher number
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $vtype=$rec->VoucherType;
        $custid=$rec->CustomerId;
        $custmrc=$rec->CustomerMRC;
        $newvouchernumber=str_replace("(void".$findid.")","",$vnumber);

        $getCountedVouchernum=DB::select('select count(id) as VoucherCount from receivings where receivings.VoucherType="'.$vtype.'" and receivings.VoucherNumber="'.$newvouchernumber.'" and receivings.CustomerId='.$custid.' and receivings.CustomerMRC="'.$custmrc.'"');
        foreach($getCountedVouchernum as $row)
        {
            $vcount=$row->VoucherCount;
        }
        $vcounts = (float)$vcount;
        if($vcounts>=1){
            return Response::json(['undoerror' =>  "error"]);
        }
        else{
            $receivingtype="Receiving";
            $voidtype="Void";
            $trtype="Undo-Void";
            DB::table('receivingdetails')
            ->where('HeaderId', $findid)
            ->update(['TransactionsType'=>$receivingtype]);

            $receivngcon = DB::table('receivings')->where('id', $findid)->latest()->first();
            $docnum=$receivngcon->DocumentNumber;
            $transactiontype="Receiving";
            $fyear=$receivngcon->fiscalyear;

            $syncToTransactionUndoVoid=DB::select('INSERT INTO transactions(HeaderId,ItemId,StockIn,UnitCost,BeforeTaxCost,TaxAmountCost,TotalCost,StoreId,TransactionType,TransactionsType,ItemType,DocumentNumber,FiscalYear,IsVoid,Date)SELECT HeaderId,ItemId,ConvertedQuantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,TransactionType,"Undo-Void",ItemType,"'.$docnum.'","'.$fyear.'","0","'.Carbon::now()->toDateString().'" FROM receivingdetails WHERE receivingdetails.HeaderId='.$findid);
            $updateStatus=DB::select('update receivings set Status=StatusOld,VoucherNumber=REPLACE(VoucherNumber,concat("(void",'.$findid.',")"),"") where id='.$findid.'');
            $rec->StatusOld="-";
            $rec->IsVoid="0";
            $vnumber=$rec->VoucherNumber;//get voucher number 
            $rec->VoucherNumber=$vnumber;
            // $rec->VoidedBy="-";
            // $rec->VoidReason="-";
            // $rec->VoidedDate="-";
            $rec->UndoVoidBy=$user;
            $rec->UndoVoidDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
            //$rec->UndoVoidDate=Carbon::today()->toDateString();
            $rec->save();
            $trtype="Void";
            $undotransaction="Undo-Void";

            $updateMaxCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.MaxCost = (SELECT ROUND(COALESCE(MAX(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            $updateAverageCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.averageCost = (SELECT ROUND(COALESCE(SUM(BeforeTaxCost),0)/(COALESCE(SUM(StockIn),0))*1.15,2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            $updateMinCost=DB::select('UPDATE regitems as b1 INNER JOIN transactions as b2 ON b1.id = b2.ItemId SET b1.minCost = (SELECT ROUND(COALESCE(MIN(UnitCost*1.15),0),2) FROM transactions WHERE transactions.ItemId=b2.ItemId AND transactions.TransactionsType IN("Begining","Receiving","Adjustment","Undo-Void") AND transactions.IsPriceVoid=0)');
            return Response::json(['success' => '1']);
        }   
    }

    public function undoRecVoid(Request $request)
    {
        $findid=$request->undovoidid;
        $rec=receiving::find($findid);
        $vnumber=$rec->VoucherNumber;//get voucher number
        $vtype=$rec->VoucherType;
        $custid=$rec->CustomerId;
        $custmrc=$rec->CustomerMRC;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $newvouchernumber=str_replace("(void".$findid.")","",$vnumber);

        $getCountedVouchernum=DB::select('select count(id) as VoucherCount from receivings where receivings.VoucherType="'.$vtype.'" and receivings.VoucherNumber="'.$newvouchernumber.'" and receivings.CustomerId='.$custid.' and receivings.CustomerMRC="'.$custmrc.'"');
        foreach($getCountedVouchernum as $row)
        {
            $vcount=$row->VoucherCount;
        }
        $vcounts = (float)$vcount;
        if($vcounts>=1){
            return Response::json(['undoerror' =>  "error"]);
        }
        else{
            $updateStatus=DB::select('update receivings set Status=StatusOld,VoucherNumber=REPLACE(VoucherNumber,concat("(void",'.$findid.',")"),"") where id='.$findid.'');
            $rec->StatusOld="-";
            $rec->IsVoid="0";
            // $rec->VoidedBy="-";
            // $rec->VoidReason="-";
            // $rec->VoidedDate="-";
            $rec->UndoVoidBy=$user;
            $rec->UndoVoidDate=Carbon::today()->toDateString();
            $rec->save();
            return Response::json(['success' => '1','vnumber'=>$vnumber]);
        }
    }

    public function showModelsConRec($id)
    {
        $model=DB::select('SELECT models.Name FROM models WHERE models.BrandId='.$id.' AND models.ActiveStatus="Active" AND models.IsDeleted=1');
        return response()->json(['model'=>$model]);  
    }

    public function showSerialNumbersRec($cmn,$nid)
    {
        $sernum=DB::select('SELECT serialandbatchnum_temps.id,item_id,store_id,brand_id AS BrandId,brands.Name AS BrandName,ModelName,ManufactureDate,ExpireDate,SerialNumber,BatchNumber,IsIssued,TransactionDate FROM serialandbatchnum_temps INNER JOIN brands ON serialandbatchnum_temps.brand_id=brands.id WHERE Common='.$cmn.' and item_id='.$nid.' ORDER BY id DESC');
        return datatables()->of($sernum)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {     
                $btn =  ' <a class="btn btn-icon btn-gradient-info btn-sm editSN" onclick="editSN('.$data->id.')" data-id="'.$data->id.'" data-mod="'.$data->ModelName.'" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                $btn = $btn.' <a data-id="'.$data->id.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm" data-target="#sernumDeleteModal" data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showSerialNumbersRecStatic($hid,$nid)
    {
        $sernum=DB::select('SELECT serialandbatchnums.id,item_id,store_id,brand_id AS BrandId,brands.Name AS BrandName,ModelName,ManufactureDate,ExpireDate,SerialNumber,BatchNumber,IsIssued,TransactionDate FROM serialandbatchnums INNER JOIN brands ON serialandbatchnums.brand_id=brands.id WHERE header_id='.$hid.' and item_id='.$nid.' ORDER BY id DESC');
        return datatables()->of($sernum)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {     
                $btn =  ' <a class="btn btn-icon btn-gradient-info btn-sm editSNSt" onclick="editSNSt('.$data->id.')" data-id="'.$data->id.'" data-mod="'.$data->ModelName.'" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                $btn = $btn.' <a data-id="'.$data->id.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm" data-target="#sernumDeleteModalSt" data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function addSerialnumberConRec(Request $request)
    {
        $itemid=$request->seritemid;
        $headerid=$request->serheaderid;
        $storeid=$request->serstoreid;
        $storeqnt=$request->storeQuantity;
        $tableids=$request->tableid;
        $qnt=$request->Quantity;
        $cmn=$request->commonserval;
        $ItemInfo=Regitem::find($itemid);
        $reqSerialNum=$ItemInfo->RequireSerialNumber;
        $reqExpireDate=$ItemInfo->RequireExpireDate;
        $countitem = DB::table('serialandbatchnum_temps')->where('Common', '=', $cmn)->where('item_id', '=', $itemid)->get();
        $getCountItems = $countitem->count();
        $citem = (float)$getCountItems;
        $qitem = (float)$storeqnt;
        $scount = (float)$storeqnt;
        $qcount = (float)$qnt;
        $remvalue=$scount-$citem;
        $validator = Validator::make($request->all(), [
            'brand' => 'required',
            'modelNumber' => 'required',
            'ManufactureDate' => 'nullable|before:today',
            'SerialNumber' => ['nullable',Rule::unique('serialandbatchnum_temps')->where(function ($query) use($cmn) {
                return $query->where('Common', $cmn)
                ->where('TransactionType', 2);
            })],
        ]);

        $validator->sometimes('SerialNumber', 'required|nullable|unique:serialandbatchnums', function($request) {
            return ($request->serialnumreq=='Require');
        });

        $validator->sometimes('BatchNumber', 'required', function($request) {
            return ($request->expirenumreq=='Require-Both'||$request->expirenumreq=='Require-BatchNumber');
        });

        $validator->sometimes('Quantity', 'required|gt:0', function($request) {
            return ($request->expirenumreq=="Require-Both"||$request->serialnumreq=='Require-BatchNumber');
        });

        $validator->sometimes('ExpireDate', 'required|after:today', function($request) {
            return ($request->expirenumreq=="Require-Both"||$request->expirenumreq=="Require-ExpireDate");
        });

        if($citem>=$qitem && $tableids==null)
        {
            return Response::json(['valerror' =>  "error"]);
        }
        if($validator->passes())
        {
            try
            {
                if($tableids==null){
                    if($remvalue>=$qcount){
                        for ($i = 1; $i <= $qcount; $i++ ) {
                            $ser=new serialandbatchnum_temp;
                            $ser->item_id=$request->seritemid;
                            $ser->store_id=$request->serstoreid;
                            $ser->brand_id=$request->brand;
                            $ser->ModelName=$request->modelNumber;
                            $ser->ManufactureDate=$request->ManufactureDate;
                            $ser->ExpireDate=$request->ExpireDate;
                            $ser->SerialNumber=$request->SerialNumber;
                            $ser->BatchNumber=$request->BatchNumber;
                            $ser->IsIssued=0;
                            $ser->IsSold=0;
                            $ser->TransactionType=2;
                            $ser->TransactionDate=Carbon::today()->toDateString();
                            $ser->Common=$request->commonserval;
                            $ser->save();
                        }
                    }
                    else if($remvalue<$qcount){
                        return Response::json(['qnterror' =>  "error"]);
                    }  
                }
                else if($tableids!=null){
                    $sernum=serialandbatchnum_temp::updateOrCreate(['id' =>$request->tableid], [
                        'item_id' => $request->seritemid,
                        'store_id' => $request->serstoreid,
                        'brand_id' => $request->brand,
                        'ModelName' => $request->modelNumber,
                        'ManufactureDate' => $request->ManufactureDate,
                        'ExpireDate' => $request->ExpireDate,
                        'SerialNumber' => $request->SerialNumber,
                        'BatchNumber'=> $request->BatchNumber,
                        'IsIssued'=> 0,
                        'IsSold'=> 0,
                        'TransactionType'=>2,
                        'TransactionDate'=>Carbon::today()->toDateString(),
                        'Common' => $request->commonserval,
                    ]);
                }
                $countitem = DB::table('serialandbatchnum_temps')->where('Common', '=', $cmn)->where('item_id', '=', $itemid)->get();
                $getCountItem = $countitem->count();
               
                return Response::json(['success' => '1','Totalcount'=>$getCountItem]);   
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }     
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function addSerialnumberConRecStatic(Request $request)
    {
        $itemid=$request->seritemid;
        $headerid=$request->serheaderid;
        $storeid=$request->serstoreid;
        $storeqnt=$request->storeQuantity;
        $tableids=$request->tableid;
        $qnt=$request->Quantity;
        $cmn=$request->commonserval;
        $ItemInfo=Regitem::find($itemid);
        $reqSerialNum=$ItemInfo->RequireSerialNumber;
        $reqExpireDate=$ItemInfo->RequireExpireDate;
        $countitem = DB::table('serialandbatchnums')->where('header_id', '=', $headerid)->where('item_id', '=', $itemid)->where('TransactionType',2)->get();
        $getCountItems = $countitem->count();
        $citem = (float)$getCountItems;
        $qitem = (float)$storeqnt;
        $scount = (float)$storeqnt;
        $qcount = (float)$qnt;
        $remvalue=$scount-$citem;
        $validator = Validator::make($request->all(), [
            'brand' => 'required',
            'modelNumber' => 'required',
            'ManufactureDate' => 'nullable|before:today',
        ]);
        $validator->sometimes('SerialNumber', 'required|nullable|unique:serialandbatchnums,SerialNumber,'.$tableids, function($request) {
            return ($request->serialnumreq=='Require');
        });

        $validator->sometimes('BatchNumber', 'required', function($request) {
            return ($request->expirenumreq=='Require-Both'||$request->expirenumreq=='Require-BatchNumber');
        });

        $validator->sometimes('Quantity', 'required|gt:0', function($request) {
            return ($request->expirenumreq=="Require-Both"||$request->serialnumreq=='Require-BatchNumber');
        });

        $validator->sometimes('ExpireDate', 'required|after:today', function($request) {
            return ($request->expirenumreq=="Require-Both"||$request->expirenumreq=="Require-ExpireDate");
        });

        if($citem>=$qitem && $tableids==null)
        {
            return Response::json(['valerror' =>  "error"]);
        }
        if($validator->passes())
        {
            try
            {
                if($tableids==null){
                    if($remvalue>=$qcount){
                        for ($i = 1; $i <= $qcount; $i++ ) {
                            $ser=new serialandbatchnum;
                            $ser->header_id=$request->serheaderid;
                            $ser->item_id=$request->seritemid;
                            $ser->store_id=$request->serstoreid;
                            $ser->brand_id=$request->brand;
                            $ser->ModelName=$request->modelNumber;
                            $ser->ManufactureDate=$request->ManufactureDate;
                            $ser->ExpireDate=$request->ExpireDate;
                            $ser->SerialNumber=$request->SerialNumber;
                            $ser->BatchNumber=$request->BatchNumber;
                            $ser->IsIssued=0;
                            $ser->IsSold=0;
                            $ser->TransactionType=2;
                            $ser->IsConfirmed=0;
                            $ser->TransactionDate=Carbon::today()->toDateString();
                            $ser->save();
                        }
                    }
                    else if($remvalue<$qcount){
                        return Response::json(['qnterror' =>  "error"]);
                    }  
                }
                else if($tableids!=null){
                    $sernum=serialandbatchnum::updateOrCreate(['id' =>$request->tableid], [
                        'header_id' => $request->serheaderid,
                        'item_id' => $request->seritemid,
                        'store_id' => $request->serstoreid,
                        'brand_id' => $request->brand,
                        'ModelName' => $request->modelNumber,
                        'ManufactureDate' => $request->ManufactureDate,
                        'ExpireDate' => $request->ExpireDate,
                        'SerialNumber' => $request->SerialNumber,
                        'BatchNumber'=> $request->BatchNumber,
                        'IsIssued'=> 0,
                        'IsSold'=> 0,
                        'TransactionType'=>2,
                        'TransactionDate'=>Carbon::today()->toDateString(),
                    ]);
                }
                $countitem = DB::table('serialandbatchnums')->where('header_id', '=', $headerid)->where('item_id', '=', $itemid)->where('TransactionType',2)->get();
                $getCountItem = $countitem->count();
               
                return Response::json(['success' => '1','Totalcount'=>$getCountItem]);   
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }     
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function editSerialNumberConRec($id)
    {
        $recdata = serialandbatchnum_temp::find($id);
        return response()->json(['recData'=>$recdata]);
    }

    public function editSerialNumberConRecStatic($id)
    {
        $recdata = serialandbatchnum::find($id);
        return response()->json(['recData'=>$recdata]);
    }

    public function deleteSerialNumRec($id)
    {
        $sernum = serialandbatchnum_temp::find($id);
        $cmn=$sernum->Common;
        $itemid=$sernum->item_id;
        $sernum->delete();
        $countitem = DB::table('serialandbatchnum_temps')->where('Common', '=', $cmn)->where('item_id', '=', $itemid)->get();
        $getCountItem = $countitem->count();
        return Response::json(['success' => '1','Totalcount'=>$getCountItem]);
    }

    public function deleteSerialNumRecStatic($id)
    {
        $sernum = serialandbatchnum::find($id);
        $hid=$sernum->header_id;
        $itemid=$sernum->item_id;
        $sernum->delete();
        $countitem = DB::table('serialandbatchnums')->where('header_id', '=', $hid)->where('item_id', '=', $itemid)->where('TransactionType',2)->get();
        $getCountItem = $countitem->count();
        return Response::json(['success' => '1','Totalcount'=>$getCountItem]);
    }

    public function receivingtablefy($fy)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $rechide='';
        if($users->can('Receiving-Hide'))
        {
            $rechide='1';
        }  
        else
        {
            $rechide='0';
        }
        $accepted=DB::select('SELECT receivings.id,receivings.Type,receivings.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivings.PaymentType,receivings.VoucherStatus,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,if(receivings.Status="Void",concat(receivings.Status,"(",receivings.StatusOld,")"),receivings.Status) AS Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.SubTotal,receivings.Tax,receivings.GrandTotal,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.Memo,receivings.IsHide,receivings.InvoiceNumber,receivings.created_at,stores.IsOnCount FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.IsHide=0 AND receivings.fiscalyear='.$fy.' AND receivings.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1) UNION SELECT receivings.id,receivings.Type,receivings.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivings.PaymentType,receivings.VoucherStatus,receivings.VoucherType,receivings.VoucherNumber,receivings.CustomerMRC,receivings.CustomerMRC,stores.Name as StoreName,receivings.PurchaserName,receivings.IsVoid,receivings.VoidReason,receivings.VoidedBy,receivings.VoidedDate,receivings.TransactionDate,if(receivings.Status="Void",concat(receivings.Status,"(",receivings.StatusOld,")"),receivings.Status) AS Status,receivings.StatusOld,receivings.WitholdPercent,receivings.WitholdAmount,receivings.SubTotal,receivings.Tax,receivings.GrandTotal,receivings.Username,receivings.ReceivedBy,receivings.DeliveredBy,receivings.Memo,receivings.IsHide,receivings.InvoiceNumber,receivings.created_at,stores.IsOnCount FROM receivings INNER JOIN stores ON receivings.StoreId=stores.id INNER JOIN customers on receivings.CustomerId=customers.id WHERE receivings.IsHide=1 AND "'.$rechide.'"=1 AND receivings.fiscalyear='.$fy.' AND receivings.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1)');
        if(request()->ajax()) {
            return datatables()->of($accepted)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $unvoidvlink='';
                $voidlink='';
                $witholdln='';
                $editln='';
                $println='';
                $hideln='';
                $showln='';
                if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Checked)'||$data->Status=='Void(Confirmed)')
                {
                    if($user->can('Receiving-Void'))
                    {
                        $unvoidvlink= '<a class="dropdown-item undovoidlnbtn" onclick="undovoidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->StatusOld.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }   
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                    $voidlink='';
                    $editln='';
                    $witholdln='';
                }
                else if($data->Status=='Confirmed')
                {
                    if($user->can('Edit-Confirmed-Document'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Receiving-Confirm') && $user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    } 
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }   
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status=='Checked')
                {
                    if($user->can('Receiving-Check') && $user->can('Receiving-Edit'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    if($user->can('Receiving-Check') && $user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }    
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status=='Pending')
                {
                    if($user->can('Receiving-Edit'))
                    {
                        $editln='<a class="dropdown-item editReceivingRecord" onclick="editrecdata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>'; 
                        $unvoidvlink='';
                    }
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                else if($data->Status!='Void'||$data->Status!='Void(Pending)'||$data->Status!='Void(Checked)'||$data->Status!='Void(Confirmed)')
                {
                    if($user->can('Receiving-Void'))
                    {
                        $voidlink='<a class="dropdown-item voidlnbtn" onclick="voidlnbtn('.$data->id.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>';  
                        $unvoidvlink='';
                    }    
                    if($user->can('Receiving-Hide'))
                    {
                        if($data->IsHide=='1')
                        {
                            $showln='<a class="dropdown-item showModal" onclick="showModal('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Show"><i class="fa fa-eye"></i><span> Show</span></a>';
                            $hideln='';
                        }
                        if($data->IsHide=='0')
                        {
                            $showln='';
                            $hideln='<a class="dropdown-item hideModal" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="dteditbtn" data-original-title="Hide"><i class="fa fa-eye-slash"></i><span> Hide</span></a>';
                        }
                    }     
                    // if($user->can('Withold-Settle'))
                    // {
                    //     $witholdln='<a class="dropdown-item SettleWihold" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-voucher="'.$data->VoucherType.'" id="settlewith" data-original-title="Hide"><i class="fa fa-plus"></i><span> Settle Withold</span></a>'; 
                    // }
                    $println='<a class="dropdown-item printRecAttachment" href="javascript:void(0)" data-link="/grv/'.$data->id.'" id="printGrv" data-attr="" title="Print GRV Attachment"><i class="fa fa-file"></i><span> Print GRV</span></a>';
                }
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocRecInfo" onclick="DocRecInfo('.$data->id.','.$data->VoucherStatus.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtinfobtn" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$witholdln.'
                        '.$voidlink.'
                        '.$unvoidvlink.'
                        '.$showln.'
                        '.$hideln.'
                        '.$println.'
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }


    public function holdtablefy($fy)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
      
        $holds=DB::select('SELECT receivingholds.id,receivingholds.Type,receivingholds.DocumentNumber,customers.CustomerCategory,customers.Name as CustomerName,customers.TinNumber as TIN,receivingholds.PaymentType,receivingholds.VoucherStatus,receivingholds.VoucherType,receivingholds.VoucherNumber,receivingholds.CustomerMRC,receivingholds.CustomerMRC,stores.Name as StoreName,receivingholds.PurchaserName,receivingholds.IsVoid,receivingholds.VoidReason,receivingholds.VoidedBy,receivingholds.VoidedDate,receivingholds.TransactionDate,receivingholds.Status,receivingholds.WitholdPercent,receivingholds.WitholdAmount,receivingholds.SubTotal,receivingholds.Tax,receivingholds.GrandTotal,receivingholds.Username,receivingholds.Memo,receivingholds.InvoiceNumber,receivingholds.created_at FROM receivingholds INNER JOIN stores ON receivingholds.StoreId=stores.id INNER JOIN customers on receivingholds.CustomerId=customers.id WHERE receivingholds.fiscalyear='.$fy.' AND receivingholds.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=1) ORDER BY receivingholds.id DESC');
        if(request()->ajax()) {
            return datatables()->of($holds)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $editln='';
                $delete='';
                if($user->can('Hold-Edit'))
                {
                    $editln=' <a class="dropdown-item editHoldRecord" onclick="editholddata('.$data->id.')" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                }
                if($user->can('Hold-Delete'))
                {
                    $delete='<a class="dropdown-item" data-id="'.$data->id.'" data-toggle="modal" id="smallButton" data-target="#holddataremoved" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Delete</span></a>';
                }   
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocInfo" onclick="DocInfo('.$data->id.','.$data->VoucherStatus.')" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="smallButton" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$delete.'
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }
}
