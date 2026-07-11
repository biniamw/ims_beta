<?php

namespace App\Http\Controllers;



use PDF;
use Carbon\Carbon;
use App\Models\{uom,store,Regitem,setting,customer,Proforma,
                Warranty,companyinfo,Proformalog,ProformaItem,
                Proformatype,Deliveryperiod,storeassignment,
                Customerproforma,paymentype,
            };
use App\Mail\ProformaMail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProformaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $cosetype=$settingsval->costType;
        $SalesWithHold=$settingsval->SalesWithHold;
        $vatDeduct=$settingsval->vatDeduct;
        session()->put('Wholeseller','Wholeseller');
        session()->put('Retailer','Retailer');
        $rt=session()->get('Retailer');
        $ws=session()->get('Wholeseller');
        $customerSrc=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 and DefaultPrice IN("'.$rt.'","'.$ws.'") order by Name asc');
        $customer=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 order by Name asc');
        $customerappend=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 order by Name asc');
        $customerafall=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 order by Name asc');
        $customerSrcw=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 and DefaultPrice IN("Wholeseller") order by Name asc');
        $storeSrc=DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=5 AND stores.ActiveStatus="Active" AND stores.IsDeleted=1');
        $itemSrc=DB::select('SELECT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=5) group by transactions.StoreId,transactions.ItemId,regitems.Name,regitems.Code,regitems.SKUNumber');
        $itemSrcs=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=5 )');
        $itemSrcss=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=5 )');
        $mrc=DB::select('SELECT MRCId,companymrcs.MRCNumber as MRCNumber FROM mrcassignments INNER JOIN companymrcs ON mrcassignments.MRCId=companymrcs.id WHERE mrcassignments.UserId="'.$userid.'" AND mrcassignments.Type=1 AND companymrcs.ActiveStatus="Active" AND companymrcs.IsDeleted=1');
        $users=DB::select('select * from users where id>1');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $deliverytime=Deliveryperiod::get();
        $warranty=Warranty::get();
        $proformatype = Proformatype::where('isactive',1)->get();
        return view('sales.proforma',[
            'cosetype'=>$cosetype,
            'customerSrc'=>$customerSrc,
            'storeSrc'=>$storeSrc,
            'storeSrc1'=>$storeSrc,
            'itemSrc'=>$itemSrc,
            'itemSrcs'=>$itemSrcs,
            'itemSrcss'=>$itemSrcss,
            'mrc'=>$mrc,
            'customer'=>$customer,
            'customerSrcw'=>$customerSrcw,
            'users'=>$users,
            'deliverytime'=>$deliverytime,
            'warranty'=>$warranty,
            'customerappend'=>$customerappend,
            'customerafall'=>$customerafall,
            'fiscalyears'=>$fiscalyears,
            'SalesWithHold'=>$SalesWithHold,
            'vatDeduct'=>$vatDeduct,
            'proformatype'=>$proformatype,
        ]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        
    }
    public function proformachildlist($id) {
        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
                                ->where('proforma_regitem.proforma_id','=',$id)
                                ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid']);
        if(request()->ajax()) {
        return datatables()->of($proformalist)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {
            $user=Auth()->user();
            $btn='';
            $btn =  $btn.' <a data-id="'.$data->proformaid.'" data-uom=""  class="btn btn-icon btn-gradient-info btn-sm proformaedititem" data-toggle="modal" onclick="proformaitemedit('.$data->proformaid.')" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
            $btn = $btn.' <a data-id="'.$data->proformaid.'"  data-hid="" class="btn btn-icon btn-gradient-danger btn-sm proformadeleteitem"  onclick="deleteConfirmation('.$data->proformaid.')" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }
    }
    public function proformawrapuplist($id){
        $proformawrpuplist=Customerproforma::join('customers','customers.id','=','customer_proforma.customer_id')
                                ->where('customer_proforma.proforma_id','=',$id)
                                ->get(['customers.Name as CustomerName','customer_proforma.proformaNumber','customer_proforma.id as proformaid']);
            if(request()->ajax()) {
            return datatables()->of($proformawrpuplist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $btn='';
                $btn =  $btn.' <a data-id="'.$data->proformaid.'" data-uom=""  class="btn btn-icon btn-gradient-info btn-sm wrapcustomeredit" data-toggle="modal" onclick="wrapcustomeredit('.$data->proformaid.')" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                $btn = $btn.' <a data-id="'.$data->proformaid.'"  data-hid="" class="btn btn-icon btn-gradient-danger btn-sm wrapupdelete"  onclick="deleteWrapupCustomerConfirmation('.$data->proformaid.')" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }
    public function proformalist($fiscalyear){
        $ste=[];
        $user=Auth()->user();
        $userid=Auth()->user()->id;
        $storeid=storeassignment::where('UserId',$userid)->where('Type',5)->get(['StoreId']);
        foreach($storeid as $store){
            $ste[]=$store->StoreId;
        }
        $proexpired=Proforma::where('Status','!=','Expired')->where('Status','=','pending..')->where('expireDate','<',Carbon::today()->toDateString())->update(['Status'=>"Expired"]);
        $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
        ->join('stores', 'stores.id', '=', 'proformas.store_id')
        ->where('proformas.fiscalyear',$fiscalyear)->orderBy('proformas.id', 'DESC')
        ->get(['customers.*', 'proformas.*','stores.Name AS StoreName','proformas.id as proformaid','proformas.Status AS proformaStatus']);
        return datatables()->of($proforma)->addIndexColumn()->toJson();
    }
    public function proformahistory($id){
        $prf=Proforma::find($id)->getProformaloghistory;
        return datatables()->of($prf)->addIndexColumn()->toJson();
    }
    public function proformainfolist($id)
    {
            $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
            ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
            ->where('proforma_regitem.proforma_id','=',$id)
            ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as UOMName']);
            return datatables()->of($proformalist)->addIndexColumn()->toJson();
    }
    public function getItemMemo($id,$itemcode){
        $itemid=Regitem::where('Code',$itemcode)->first()->id;
        $proformalist = ProformaItem::where('proforma_regitem.proforma_id','=',$id)
                        ->where('proforma_regitem.regitem_id','=',$itemid)
                        ->get(['proforma_regitem.*']);
        return Response::json(['success' => 200,
                                "proformalist"=>$proformalist,'xx'=>$itemid]);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function proformaextends(Request $request){
        $validator = Validator::make($request->all(), [
            'extendDays'=>'required|gt:0',
            'extendExpireDate' => 'required|after:now',
        ]);
        if ($validator->passes()) {
            $prmid=$request->proformaextendid;
            $status=Proforma::where('id',$prmid)->first()->Status;
            $oldexpiredate=Proforma::where('id',$prmid)->first()->expireDate;
            if($status==="Expired"){
            $user=Auth()->user()->FullName;
            $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $extendby=$user.' on '.$day.' extends '.$request->extendDays.' days';
            $extendproforma=Proforma::where('id',$prmid)->update(['Status'=>'pending..','expireDate'=>$request->extendExpireDate,'extendby'=>$extendby]);
            $updateStat=ProformaItem::where('proforma_id',$prmid)->update(['winStatus'=>4]);
            $prfrma=Proforma::find($prmid);
            $prfrmalog=new Proformalog();
            $prfrmalog->status='Extended';
            $prfrmalog->extenday=$request->extendDays;
            $prfrmalog->Expiredate=$oldexpiredate;
            $prfrmalog->Extendedate=$request->extendExpireDate;
            $prfrmalog->username=auth()->user()->FullName;
            $prfrma->addproformalog()->save($prfrmalog);
            return Response::json(['success' => 'Successfully extended for '.$request->extendDays.' days']);
            }
            else{
                return Response::json(['success' => 'This proforma is allready extended']);
            }
        }
        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    public function store(Request $request)
    {
        $proformaHeader=null;
        $settingsval = DB::table('settings')->latest()->first();
        $inc=$settingsval->proformaNumber+1;
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $user=Auth()->user()->FullName;
        $user=$user.' on '.$day;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $lasteditedby='';
        if($request->documentNumber==null){
            $fiscalyears=setting::latest()->first()->FiscalYear;
            $year=$fiscalyears-2000;
            $addyear=$year+1;
            $docPrefix=$settingsval->proformaPrefix;
            $docNum=$settingsval->proformaNumber;
            $numberPadding=sprintf("%06d", $docNum);
            $docNumber=$docPrefix.$numberPadding;
            $docNumber=$docNumber.'/'.$year.'-'.$addyear;
        }
        if($request->documentNumber!=null){
            $docNumber=$request->documentNumber;
        }
        if($request->proformaid!=null){
            $userby=Auth()->user()->FullName;
            $user=Proforma::where('id',$request->proformaid)->first()->Username;
            $lasteditedby=$userby.' on '.$day;
        }
        $validator = Validator::make($request->all(), [
            'customer' => 'required|numeric',
            //'contactPersonName' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            //'ContactPersonPhone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|max:15|min:10',
            'orderBy' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'store' => 'numeric',
            //'rfqNumber' =>'required|regex:/^[a-zA-Z0-9]+$/',
            'date' => 'required|before:now',
            'priceValidity'=>'required|gt:0',
            // 'deliveryTime'=>'required',
            'proformaType'=>'required',
            'proformaFor'=>'required_if:proformaType,Fall',
        ]);
        $rules=array(
            'row.*.ItemId' => 'required',
            'row.*.Quantity' => 'required|gt:0',
            'row.*.UnitPrice' => 'required|gt:0',
            'row.*.BeforeTaxPrice' => 'required|gt:0',
            'row.*.TaxAmount' => 'required|gt:0',
            'row.*.TotalPrice' => 'required|gt:0',
            );
    $rules2=array(
            'proformarow.*.proformaFor' => 'required',
            'proformarow.*.proformaNumber' => 'required|numeric|gt:0',
        );
    $v2= Validator::make($request->all(), $rules);
    $v3=Validator::make($request->all(), $rules2);
        if ($validator->passes() && $v2->passes()&&$v3->passes()){
                $itemdata=[];
                $customerdata=[];
                $proforma=Proforma::updateOrCreate(['id' =>$request->proformaid], [
                'CustomerId' => $request->customer,
                'profomraFor'=>$request->proformaFor,
                'DocumentNumber' =>$docNumber,
                'ContactPerson'=>$request->contactPersonName,
                'ContactPersonPhone'=>$request->ContactPersonPhone,
                'store_id'=>$request->store,
                'RfQNumber'=>$request->rfqNumber,
                'OrderBy'=>$request->orderBy,
                'CreatedDate'=>$request->date,
                'Memo'=>$request->proformamemo,
                'WitholdAmount' =>$request->witholdingAmntin,
                'Vat' =>$request->vatAmntin,
                'SubTotal' =>$request->subtotali,
                'Tax' =>$request->taxi,
                'GrandTotal' =>$request->grandtotali,
                'NetPay' =>$request->netpayin,
                'Username'=>$user,
                'priceValidity'=>$request->priceValidity,
                'expireDate'=>$request->expireDate,
                'type'=>$request->proformaType,
                'deliveryTime'=>trim($request->deliveryTime),
                'warranty'=>trim($request->warranty),
                'otherInfo'=>trim($request->otherinfo),
                'Status' =>'pending..',
                'fiscalyear' =>$fiscalyr,
                'lasteditedby' =>$lasteditedby,
            ]);
            foreach ($request->row as $key => $value){
                $itemdata[(int)$value['ItemId']] = 
                    [ 
                        'Quantity' =>(int)$value['Quantity'],
                        'UnitPrice'=>(float)$value['UnitPrice'],
                        'store_id'=>(int)$value['StoreId'],
                        'BeforeTaxPrice'=>(float)$value['BeforeTaxPrice'],
                        'TaxAmount'=>(float)$value['TaxAmount'],
                        'TotalPrice'=>(float)$value['TotalPrice'],
                        'winStatus'=>4,
                        'ConvertedQuantity'=>(float)$value['ConvertedQuantity'],
                        'ConversionAmount'=>(float)$value['ConversionAmount'],
                        'NewUOMId'=>(int)$value['NewUOMId'],
                        'DefaultUOMId'=>(int)$value['DefaultUOMId'],
                        'TransactionType'=>$value['TransactionType'],
                        'ItemType'=>$value['ItemType'],
                        'RetailerPrice'=>(float)$value['retailprice'],
                        'Wholeseller'=>(float)$value['wholesaleprice'],
                        'Memo'=>$value['Memo'],
                        'remark'=>$value['remark'],
                    ];
            }
                $proforma->items()->sync($itemdata);
                $settingUpdate=setting::where('id',1)->update(['proformaNumber'=>$inc]);
                $proformaLatest=Proforma::latest()->first();
                $proformaHeader=$proformaLatest->id;
                
            if($request->proformaType=='Three'){
                    foreach ($request->proformarow as $pkey => $pvalue){
                        
                        // imageupload here- 
                        $customerdata[(int)$pvalue['proformaFor']] = 
                            [ 
                                'status' =>'pending...',
                                'proformaNumber'=>(float)$pvalue['proformaNumber'],
                            ];
                    }
                    $proforma->customers()->sync($customerdata);
            }
            if($request->proformaid!=null){
                $proformaHeader=$request->proformaid;
            }
                return Response::json(['success' => '1','proformaHeader'=>$proformaHeader]);
        }
            if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
            if($v3->fails()){
                return Response::json(['errorv3'  => $v3->errors()->all()]);
            }
            if($v2->fails()){
                return Response::json(['errorv2'  => $v2->errors()->all()]);
            }
    }
    public function edit($id){
        $proforma=Proforma::FindorFail($id);
        $custid=$proforma->CustomerId;
        $store=$proforma->store_id;
        $subTotal=$proforma->SubTotal;
        $GrandTotal=$proforma->GrandTotal;
        $Tax=$proforma->Tax;
        $NetPay=$proforma->NetPay;
        $WitholdAmount=$proforma->WitholdAmount;
        $Vat=$proforma->Vat;
        $createdDate=$proforma->created_at;
        $createdate=$createdDate->format('Y-m-d');
        $Storeval=store::FindorFail($store);
        $storeName=$Storeval->Name;
        $cust=customer::FindorFail($custid);
        $custname=$cust->Name;
        $custcode=$cust->Code;
        $custTinNumber=$cust->TinNumber;
        $custcategory=$cust->CustomerCategory;
        $defualPrice=$cust->DefaultPrice;
        $custvat=$cust->VatType;
        $custwithold=$cust->Witholding;
        $getCountItem=ProformaItem::where('proforma_id','=',$id)->count();
        $settings = DB::table('settings')->latest()->first();
        $SalesWithHold=$settings->SalesWithHold;
        $ServiceWithHold=$settings->ServiceWithHold;
        $vatDeduct=$settings->vatDeduct;
        $customer=customer::join('customer_proforma','customer_proforma.customer_id','=','customers.id')
        ->where('customer_proforma.proforma_id','=',$id)->get(['customer_proforma.customer_id as customerid','customers.name as customername','customers.Code','customers.TinNumber','customer_proforma.proformaNumber']);
        $proformalist=DB::select('SELECT regitems.id,regitems.Code,regitems.SKUNumber,regitems.Name as itemname,regitems.wholeSellerMinAmount as minamount,regitems.MaxCost,regitems.minCost,regitems.averageCost,regitems.itemGroup,regitems.MinimumStock as minstock,stores.Name as storename,proforma_regitem.Quantity,proforma_regitem.remark,proforma_regitem.UnitPrice,proforma_regitem.BeforeTaxPrice,proforma_regitem.TaxAmount,proforma_regitem.TotalPrice,proforma_regitem.store_id,proforma_regitem.RetailerPrice,proforma_regitem.Wholeseller,proforma_regitem.Memo,uoms.id AS UOMID,uoms.Name AS UOM,
        (SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId IN(select id from stores where stores.IsDeleted=1) AND 
        transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,
        (SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(SELECT id FROM stores WHERE stores.IsDeleted=1) AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity,
        (SELECT SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0)) FROM transactions where transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) AND transactions.StoreId=proforma_regitem.store_id and transactions.ItemId=proforma_regitem.regitem_id) AS avalaiblequantity,
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear=2023 AND salesit.StoreId=stores.id AND salesit.ItemId=regitems.id) AS PendinginStore,
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear=2023 AND salesit.ItemId=regitems.id) AS PendingandChecked
        FROM proforma_regitem INNER JOIN regitems ON proforma_regitem.regitem_id=regitems.id INNER JOIN stores ON proforma_regitem.store_id=stores.id INNER JOIN uoms ON proforma_regitem.NewUOMId=uoms.id INNER JOIN proformas ON proforma_regitem.proforma_id=proformas.id WHERE proforma_regitem.proforma_id='.$id.'');
        $cid=[];
        foreach($customer as $custi){
            $cid[]=$custi->customerid;
        }
        $allcustomer=customer::whereNotIn('id',$cid)->get(['id','Name']);
        $countitem=Proforma::where([['id','!=',$id],['CustomerId',$custid]])->count();
        $isproformalog=Proformalog::where('proforma_id',$id)->exists();
        return response()->json([
            'proforma'=>$proforma,
            'vatDeduct'=>$vatDeduct,
            'SalesWithHold'=>$SalesWithHold,
            'ServiceWithHold'=>$ServiceWithHold,
            'storeName'=>$storeName,
            'createdate'=>$createdate,
            'getCountItem'=>$getCountItem,
            'custwithold'=>$custwithold,
            'custvat'=>$custvat,
            'proformalist'=>$proformalist,
            'customer'=>$customer,
            'cust'=>$cust,
            'countitem'=>$countitem,
            'isproformalog'=>$isproformalog,
        ]);
    }
    function customertreetables($id){
            $customer=customer::join('customer_proforma','customer_proforma.customer_id','=','customers.id')->where('customer_proforma.proforma_id',$id)->get(['customer_proforma.customer_id as customerid','customers.name as customername','customers.Code','customers.TinNumber','customer_proforma.proformaNumber']);
                return datatables()->of($customer)->addIndexColumn()->toJson();
    }
    public function winnnerstatus(Request $request){
        $pid=$request->pid;
        $proformaid=$request->proformaid;
        $id=explode(",",$pid);
        $updateStat=ProformaItem::whereIn('id',$id)->update(['winStatus'=>1]);
        $countitem=ProformaItem::where('proforma_id',$proformaid)->count();
        $countwin=ProformaItem::where('proforma_id',$proformaid)->where('winStatus',1)->count();
        if($countitem==$countwin){
            $updateWinner=Proforma::where('id',$proformaid)->update(['Status'=>'Pass']);
        }
        else{
            $updateWinner=Proforma::where('id',$proformaid)->update(['Status'=>'Pass']);
        }
        $user=Auth()->user()->FullName;
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $winby=$user.' on '.$day;
        $updastatuswinby=Proforma::where('id',$proformaid)->update(['winby'=>$winby]);
        $winstat=Proforma::where('id',$proformaid)->first()->Status;
        return Response::json(['pass' =>'Ok','winstat'=>$winstat]);
    }
    public function failstatus(Request $request){
        $pid=$request->pid;
        $proformaid=$request->proformaid;
        $id=explode(",",$pid);
        $updateStat=ProformaItem::whereIn('id',$id)->update(['winStatus'=>0]);
        $countitem=ProformaItem::where('proforma_id',$proformaid)->count();
        $countwin=ProformaItem::where('proforma_id',$proformaid)->where('winStatus',0)->count();
        if($countitem==$countwin){
            $updateWinner=Proforma::where('id',$proformaid)->update(['Status'=>'Fail']);
        }
        else{
            $updateWinner=Proforma::where('id',$proformaid)->update(['winStatus'=>'Pass']);
        }
        $user=Auth()->user()->FullName;
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $failby=$user.' on '.$day;
        $updastatusfailby=Proforma::where('id',$proformaid)->update(['failby'=>$failby]);
        $winstat=Proforma::where('id',$proformaid)->first()->Status;
        return Response::json(['fail' =>'Ok','winstat'=>$winstat ]);
    }
    public function undoproforma(Request $request){
        $id=$request->proformaid;
        $pid=explode(",",$request->pid);
        $createdate=Proforma::where('id',$id)->first()->CreatedDate;
        $expiredate=Proforma::where('id',$id)->first()->expireDate;
        $now = Carbon::now();
        $start_date = Carbon::parse($createdate);
        $end_date = Carbon::parse($expiredate);
        $countitem=ProformaItem::where('proforma_id',$id)->count();
        $countfail=ProformaItem::where('proforma_id',$id)->where('winStatus',0)->count();
        if($now->between($start_date,$end_date)){
            $updateStat=ProformaItem::whereIn('id',$pid)->update(['winStatus'=>4]);
                    if($countitem==$countfail){
                        $updateproforma=Proforma::where('id',$id)->update(['Status'=>'pending..']);
                    }
                    else{
                        $countwin=ProformaItem::where('proforma_id',$id)->where('winStatus',1)->count();
                        if($countitem==$countwin){
                            $updateproforma=Proforma::where('id',$id)->update(['Status'=>'Pass']);
                        }else{
                            $countpending=ProformaItem::where('proforma_id',$id)->where('winStatus',4)->count();
                            if($countitem==$countpending){
                                $updateproforma=Proforma::where('id',$id)->update(['Status'=>'pending..']);
                            } else{
                                $updateproforma=Proforma::where('id',$id)->update(['Status'=>'Pass']);
                            }
                        }
                    }
        } else {
            $updateproforma=Proforma::where('id',$id)->update(['Status'=>'Expired']);
            $updateStat=ProformaItem::whereIn('id',$pid)->update(['winStatus'=>2]);
        }
        $user=Auth()->user()->FullName;
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $undoby=$user.' on '.$day;
        $updastatusundoby=Proforma::where('id',$id)->update(['undoby'=>$undoby]);
        $winstat=Proforma::where('id',$id)->first()->Status;
        return Response::json(['success' => 200,'winstat'=>$winstat]);
    }
    public function wrapupcustomersave(Request $request){
        $customerid=$request->customer_id;
        $proformaid=$request->wrapupproformaid;
        $idupdate=$request->customerproformaid;
        $validator = Validator::make($request->all(), [
            'customer_id' => ['required',Rule::unique('customer_proforma')->where(function ($query) use($customerid,$proformaid) {
            return $query->where('proforma_id', $proformaid)
            ->where('customer_id', $customerid);
            })->ignore($idupdate)],
            'ProformaNumber' =>"required|numeric|min:1|gt:0",
        ]);
        if($validator->passes())
        {
            $wrapcustomer=Customerproforma::updateOrCreate(['id' => $idupdate], [
                'customer_id'=>$request->customer_id,
                'proforma_id' => $request->wrapupproformaid,
                'status' => 'pending...',
                'proformaNumber'=>$request->ProformaNumber,
            ]);
            return Response::json(['success' => '1']);
        }
        else{
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    public function proformasaveitem(Request $request){
        $user=Auth()->user()->username;
        $regitemid=$request->regitem_id;
        $proformaid=$request->HeaderId;
        $headerid=$request->HeaderId;
        $validator = Validator::make($request->all(), [
            'regitem_id' => ['required',Rule::unique('proforma_regitem')->where(function ($query) use($regitemid,$proformaid) {
                    return $query->where('regitem_id', $regitemid)
                    ->where('proforma_id', $proformaid);
                    })->ignore($request->itemid)],
            'Quantity' =>"required|numeric|min:1|gt:0",
            'UnitPrice' =>"required|numeric|gt:0",
        ]);
        if($validator->passes()){
            $proformaItem=ProformaItem::updateOrCreate(['id' => $request->itemid], [
                'proforma_id'=>trim($request->HeaderId),
                'regitem_id' => trim($request->regitem_id),
                'Quantity' => trim($request->Quantity),
                'UnitPrice' =>trim($request->UnitPrice),
                'BeforeTaxPrice' =>$request->BeforeTaxPrice,
                'TaxAmount' =>$request->TaxAmount,
                'TotalPrice' =>$request->TotalPrice,
                'TransactionType'=>'Sales',
                'ItemType'=>'Goods',
                'ConvertedQuantity' => trim($request->convertedqi),
                'ConversionAmount' => trim($request->convertedamnti),
                'NewUOMId' => trim($request->newuomi),
                'DefaultUOMId' => trim($request->defaultuomi),
                'store_id' => trim($request->storeId),
                'Memo'=>trim($request->itemdescription),
                'winStatus'=>4,
            ]);
                $pricing = DB::table('proforma_regitem')
                ->select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice'))
                ->where('proforma_id', '=', $headerid)
                ->get();
                $updprice=DB::select('update proformas set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM proforma_regitem WHERE proforma_id='.$headerid.') where id='.$headerid.'');
                DB::table('proformas')
                ->where('id', $headerid)
                ->update(['Tax'=>(DB::raw('ROUND((proformas.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(proformas.SubTotal + proformas.Tax,2)'))]);
                $countitem=ProformaItem::where('proforma_id',$request->HeaderId)->count();
                return Response::json(['success' => 'Sale item saved',"countitem"=>$countitem,'pricing'=>$pricing]);
        }
        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showwarapupcustomer($id){
        $cwrp=Customerproforma::FindorFail($id);
        return Response::json(['cwrp' => $cwrp]);
    }
    public function show($id)
    {
        $proformaitem=ProformaItem::FindorFail($id);
        $newoumid=$proformaitem->NewUOMId;
        $uomname=uom::where('id',$newoumid)->first()->Name;
        return Response::json(['proformaitem' => $proformaitem,'uomname'=>$uomname]);
    }
    function proformavoid(Request $request){
        
        $today=Carbon::today()->toDateString();
        $validator = Validator::make($request->all(), [
        'voidReason' =>"required",
        ]);
        if($validator->passes()){
            $user=Auth()->user()->FullName;
            $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $voidby=$user.' on '.$day;
            $proformavoid=Proforma::where('id',$request->proformavoidid)->update(['Status'=>"Void",'voidReason'=>$request->voidReason,'VoidBy'=>$voidby,'VoidDate'=>$today]);
            return Response::json([
                'success' => true,
                'message'=>"Proforma successfully voided"]);
            }
        else{
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    function proformaunvoid($id){
        $user=Auth()->user()->FullName;
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $undovoidby=$user.' on '.$day;
        $proformaunvoid=Proforma::where('id',$id)->update(['Status'=>"pending..",'UnvoidBy'=>$undovoidby,'UnVoidDate'=>Carbon::today()->toDateString()]);
        if($proformaunvoid){
            return Response::json(['success' => true,'message'=>'Proforma successfully undo void']);
        }
    }
    function getproformastatus($id)
    {
        $proformastatus=Proforma::where('id',$id)->first()->Status;
        return Response::json(['proformastatus' => $proformastatus]);
    }

    function getwrapupcustomer($id){
        $customer=customer::join('customer_proforma','customer_proforma.customer_id','=','customers.id')
                                ->where('customer_proforma.proforma_id','=',$id)->get(['customer_proforma.id as prid','customer_proforma.customer_id as customerid','customers.name as customername']);
                            return Response::json(['customer' => $customer]);
    }
    function customerproforma(Request $request){
        $this->validate($request,[
        'customerName'=>"required",
        ]);
        $cust=$request->customerName;
        $proformaid=Customerproforma::where('id',$cust)->first()->proforma_id;
        $customerName=Customerproforma::where('id',$cust)->first()->customer_id;
        $company=customer::FindorFail($customerName);
        $checkname=setting::where('id',1)->first()->ChequeName;
        $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
        ->where('proformas.id',$proformaid)
        ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus']);
        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
        ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
        ->where('proforma_regitem.proforma_id','=',$proformaid)
        ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
        return view('sales.customerproforma',['company'=>$company,'proformalist'=>$proformalist,'proforma'=>$proforma,'checkname'=>$checkname]);
    }
    function proformaprint($id){
        $company=companyinfo::FindorFail(1);
        $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
        ->where('proformas.id',$id)
        ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus']);
        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
        ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
        ->where('proforma_regitem.proforma_id','=',$id)
        ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
        return view('sales.proformaprint',['company'=>$company,'proforma'=>$proforma,'proformalist'=>$proformalist]);
    }
    public function customerproformadownload($id,$customerid){
        $company=customer::FindorFail($customerid);
        $companies=companyinfo::FindorFail(1);
        $checkname=setting::where('id',1)->first()->ChequeName;
        $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
        ->join('stores','stores.id','=','proformas.store_id')
        ->where('proformas.id',$id)
        ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus','stores.Name as storename']);
        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
        ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
        ->where('proforma_regitem.proforma_id','=',$id)
        ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);

        $data = [
            'company'=>$company,
            'companies'=>$companies,
            'proforma'=>$proforma,
            'proformalist'  => $proformalist,
            'checkname'=>$checkname,
        ];
        $mpdf=new \Mpdf\Mpdf([
            'orientation' => 'P',
            'margin_left'=>3,
            'margin_right'=>3,
            'margin_top'=>5,
            'margin_bottom'=>2,
            'margin_header'=>5,
            'margin_footer'=>1,
            ]);
            $html=\View::make('sales.customerproformapdf')->with($data);
            $html=$html->render();
            $mpdf->WriteHTML($html);
            $mpdf->Output('customerproforma.pdf','I');
    }
    public function sendproforma(Request $request){
        $validator = Validator::make($request->all(), [
            'proformaMailTo' =>"required|email|regex:/(.+)@(.+)\.(.+)/i",
            ]);
            if($validator->passes()){
                $id=$request->mailproformaid;
                $checkname=setting::where('id',1)->first()->ChequeName;
                $compInfo=companyinfo::FindorFail(1);
                $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
                ->where('proformas.id',$id)
                ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus']);
                $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
                ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
                ->where('proforma_regitem.proforma_id','=',$id)
                ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
                $prfhistory=Proforma::find($id)->getProformalog;
                $crdate=Proforma::where('id',$id)->first()->CreatedDate;
                $prvalidity=Proforma::where('id',$id)->first()->priceValidity;
                $oldexpireday=Carbon::parse($crdate)->addDays($prvalidity)->format('Y-m-d');
                $customerid=proforma::where('id',$id)->first()->CustomerId;
                $vat=customer::where('id',$customerid)->first()->VatType;
                $withold=customer::where('id',$customerid)->first()->Witholding;
                $count=0;
                $due_date=Carbon::now();
                $total=proforma::where('id',$id)->first()->GrandTotal;
                $netpay=proforma::where('id',$id)->first()->NetPay;
                $proformanote=setting::where('id',1)->first()->proformanote;
                $proformaothernote=setting::where('id',1)->first()->proformaothernote;
                $currentTime = Carbon::now();
                $day=$currentTime->toDateTimeString();
                $prfrma=Proforma::find($id);
                $prfrmalog=new Proformalog();
                $prfrmalog->status='Email Sent';
                $prfrmalog->emailto=$request->proformaMailTo;
                $prfrmalog->Date=$day;
                $prfrmalog->username=auth()->user()->username;
                $prfrma->addproformalog()->save($prfrmalog);
                $total=proforma::where('id',$id)->first()->GrandTotal;
                $netpay=proforma::where('id',$id)->first()->NetPay;
                $paymentype = paymentype::where('isactive',1)->get();
        
            $string='';
            foreach($paymentype as $value){
                $string .=  $value->name.',';
            }
                    switch ($netpay) {
                        case 0.00:
                            $amountinword=$this->convert_number_to_words($total);
                            break;
                        
                        default:
                            $amountinword=$this->convert_number_to_words($netpay);
                            break;
                    }
                $data = [
                    'compInfo'=>$compInfo,
                    'proforma'=>$proforma,
                    'oldexpireday'=>$oldexpireday,
                    'prfhistory'=>$prfhistory,
                    'proformalist'  => $proformalist,
                    'checkname'=>$checkname,
                    'count'=>$count,
                    'due_date'=>$due_date,
                    'vat'=>$vat,
                    'withold'=>$withold,
                    'amountinword'=>$amountinword,
                    'string'=>$string,
                    'proformanote'=>$proformanote,
                    'proformaothernote'=>$proformaothernote,
                ];
            $docnumber=Proforma::where('id',$id)->first()->DocumentNumber;
            $upload_dir = public_path('storage/proformas');
            //$upload_dir='../../../proforma';
            $filename = $upload_dir.'/proforma-'.$docnumber.'.pdf';
            $getfilename='proforma-'.$docnumber.'.pdf';
            
            // $filenamereplaced = str_replace('\/', '/', $filename);
            // //dd($filename);
            // return Response::json([
            //         'success' =>200 ,
            //         'getfilename'=>$getfilename,
            //         'filename'=>$filename,
            //         'filenamereplaced'=>$filenamereplaced,
            //         'upload_dir'=>$upload_dir,
            //     ]);

            $mpdf=new \Mpdf\Mpdf([
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 32,
                    'margin_bottom' => 25,
                    'margin_header' => 10,
                    'margin_footer' => 1
            ]);
                $html=\View::make('sales.proformapdf')->with($data);
                $html=$html->render();
                $mpdf->SetWatermarkText('Proforma invoice');
                $mpdf->watermark_font = 'DejaVuSansCondensed';
                $mpdf->showWatermarkText = true;
                $mpdf->WriteHTML($html);
                $mpdf->Output($filename,"F");
                Mail::to($request->proformaMailTo)->send(new ProformaMail($request->proformaMessage,$request->proformaSubject,$getfilename));
                return Response::json([
                    'success' =>200 ,
                    'getfilename'=>$getfilename
                ]);
        }
        else{
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    public function proformadownload($id){
        $compInfo=companyinfo::find(1);
        $checkname=setting::where('id',1)->first()->ChequeName;
        $proformanote=setting::where('id',1)->first()->proformanote;
        $proformaothernote=setting::where('id',1)->first()->proformaothernote;
        $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
        ->join('stores','stores.id','=','proformas.store_id')
        ->where('proformas.id',$id)
        ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus','stores.Name as storename']);
        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
        ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
        ->where('proforma_regitem.proforma_id','=',$id)
        ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
        $customerid=proforma::where('id',$id)->first()->CustomerId;
        $vat=customer::where('id',$customerid)->first()->VatType;
        $withold=customer::where('id',$customerid)->first()->Witholding;
        $prfhistory=Proforma::find($id)->getProformalog;
        $crdate=Proforma::where('id',$id)->first()->CreatedDate;
        $prvalidity=Proforma::where('id',$id)->first()->priceValidity;
        $oldexpireday=Carbon::parse($crdate)->addDays($prvalidity)->format('Y-m-d');
        $currentTime = Carbon::now();
        $day=$currentTime->toDateTimeString();
        $prfrma=Proforma::find($id);
        $prfrmalog=new Proformalog();
        $prfrmalog->status='Printed';
        $prfrmalog->Date=$day;
        $prfrmalog->username=auth()->user()->username;
        $prfrma->addproformalog()->save($prfrmalog);
        $count=0;
        $due_date=Carbon::now();
        $total=proforma::where('id',$id)->first()->GrandTotal;
        $netpay=proforma::where('id',$id)->first()->NetPay;
        $paymentype = paymentype::where('isactive',1)->get();
        
            $string='';
            foreach($paymentype as $value){
                $string .=  $value->name.',';
            }
            switch ($netpay) {
                case 0.00:
                    $amountinword=$this->convert_number_to_words($total);
                    break;
                
                default:
                    $amountinword=$this->convert_number_to_words($netpay);
                    break;
            }
        $data = [
            'compInfo'=>$compInfo,
            'proforma'=>$proforma,
            'oldexpireday'=>$oldexpireday,
            'prfhistory'=>$prfhistory,
            'proformalist'  => $proformalist,
            'checkname'=>$checkname,
            'count'=>$count,
            'due_date'=>$due_date,
            'vat'=>$vat,
            'withold'=>$withold,
            'amountinword'=>$amountinword,
            'string'=>$string,
            'proformanote'=>$proformanote,
            'proformaothernote'=>$proformaothernote,
        ];
        $mpdf=new \Mpdf\Mpdf([
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 32,
                    'margin_bottom' => 25,
                    'margin_header' => 10,
                    'margin_footer' => 1
            ]);
            $html=\View::make('sales.proformapdf')->with($data);
            $html=$html->render();
            $mpdf->SetWatermarkText('Proforma invoice');
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->showWatermarkText = true;
            $mpdf->WriteHTML($html);
            $mpdf->Output('proforma.pdf','I');
    }
    function proformadetails($id){
            $company=companyinfo::FindorFail(1);
            $checkname=setting::where('id',1)->first()->ChequeName;
            $proformanote=setting::where('id',1)->first()->proformanote;
            $proformaothernote=setting::where('id',1)->first()->proformaothernote;
            $store=Proforma::where('id',$id)->first()->store_id;
            $userid=Auth()->user()->id;
            $istorepermit=storeassignment::where([['UserId',$userid],['StoreId',$store],['Type',5]])->exists();
            $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
            ->join('stores','stores.id','=','proformas.store_id')
            ->where('proformas.id',$id)
            ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus','stores.Name as storename']);
            $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
            ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
            ->where('proforma_regitem.proforma_id','=',$id)
            ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
            $prfhistory=Proforma::find($id)->getProformalog;
            $crdate=Proforma::where('id',$id)->first()->CreatedDate;
            $prvalidity=Proforma::where('id',$id)->first()->priceValidity;
            $oldexpireday=Carbon::parse($crdate)->addDays($prvalidity)->format('Y-m-d');
            $total=proforma::where('id',$id)->first()->GrandTotal;
            $netpay=proforma::where('id',$id)->first()->NetPay;
            $paymentype = paymentype::where('isactive',1)->get();
            $string='';
            foreach($paymentype as $value){
                $string .=  $value->name.',';
            }
            
            switch ($netpay) {
                case 0.00:
                    $amountinword=$this->convert_number_to_words($total);
                    break;
                
                default:
                    $amountinword=$this->convert_number_to_words($netpay);
                    break;
            }
            $count=0;
            return view('sales.proformadetail',[
                'proforma'=>$proforma,
                'proformalist'=>$proformalist,
                'company'=>$company,
                'checkname'=>$checkname,
                'prfhistory'=>$prfhistory,
                'oldexpireday'=>$oldexpireday,
                'amountinword'=>$amountinword,
                'count'=>$count,
                'string'=>$string,
                'proformanote'=>$proformanote,
                'proformaothernote'=>$proformaothernote,
                'istorepermit'=>$istorepermit,
            ]);
    }
    public static function convert_number_to_words($number) {
        $hyphen      = '-';
        $conjunction = ' and ';
        $separator   = ', ';
        $negative    = 'negative ';
        $decimal     = ' point ';
        $dictionary  = array(
            0                   => 'zero',
            1                   => 'one',
            2                   => 'two',
            3                   => 'three',
            4                   => 'four',
            5                   => 'five',
            6                   => 'six',
            7                   => 'seven',
            8                   => 'eight',
            9                   => 'nine',
            10                  => 'ten',
            11                  => 'eleven',
            12                  => 'twelve',
            13                  => 'thirteen',
            14                  => 'fourteen',
            15                  => 'fifteen',
            16                  => 'sixteen',
            17                  => 'seventeen',
            18                  => 'eighteen',
            19                  => 'nineteen',
            20                  => 'twenty',
            30                  => 'thirty',
            40                  => 'fourty',
            50                  => 'fifty',
            60                  => 'sixty',
            70                  => 'seventy',
            80                  => 'eighty',
            90                  => 'ninety',
            100                 => 'hundred',
            1000                => 'thousand',
            1000000             => 'million',
            1000000000          => 'billion',
            1000000000000       => 'trillion',
            1000000000000000    => 'quadrillion',
            1000000000000000000 => 'quintillion'
        );
        if (!is_numeric($number)) {
            return false;
        }
        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }
        if ($number < 0) {
            return $negative . Self::convert_number_to_words(abs($number));
        }
        $string = $fraction = null;
        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }
        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . Self::convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = Self::convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= Self::convert_number_to_words($remainder);
                }
                break;
        }
        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }
        return $string;
    }
    public function sendproformacustomer(Request $request){
        $validator = Validator::make($request->all(), [
            'proformaMailTo' =>"required|email|regex:/(.+)@(.+)\.(.+)/i",
            ]);
            if($validator->passes()){
            $id=$request->mailproformaid;
            $customerid=$request->customerId;
            $companies=companyinfo::FindorFail(1);
            $checkname=setting::where('id',1)->first()->ChequeName;
            $company=customer::FindorFail($customerid);
            $proforma = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
            ->where('proformas.id',$id)
            ->get(['customers.*', 'proformas.*','proformas.id as proformaid','proformas.Status AS proformaStatus']);
            $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
            ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
            ->where('proforma_regitem.proforma_id','=',$id)
            ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as uomname']);
            $data = [
                'company'=>$company,
                'companies'=>$companies,
                'proforma'=>$proforma,
                'proformalist'  => $proformalist,
                'checkname'=>$checkname,
            ];
            foreach($proforma as $proforma){
                $docnumber=$proforma->DocumentNumber;
            }
            $upload_dir = public_path('/storage/proformas');
            $filename = $upload_dir.'/Proforma-'.$docnumber.'.pdf';
            $getfilename='Proforma-'.$docnumber.'.pdf';
            $mpdf=new \Mpdf\Mpdf([
                'orientation' => 'P',
                'margin_left'=>3,
                'margin_right'=>3,
                'margin_top'=>5,
                'margin_bottom'=>2,
                'margin_header'=>5,
                'margin_footer'=>1,
                ]);
                $html=\View::make('sales.customerproformapdf')->with($data);
                $html=$html->render();
                $mpdf->WriteHTML($html);
                $mpdf->Output($filename,'F');
                Mail::to($request->proformaMailTo)->send(new ProformaMail($request->proformaMessage,$request->proformaSubject,$getfilename));
            return Response::json(['success' =>200 ,
                                    'getfilename'=>$getfilename]);
            }
            else{
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
    function wrapupcustomerdelete($id){
        $getheader=Customerproforma::where('id',$id)->first()->proforma_id;
        $count=Customerproforma::where('proforma_id',$getheader)->count();
        if($count>1){
            $delete=Customerproforma::where('id',$id)->delete();
            return Response::json(['success' =>"Customer is successfully Deleted"]);
        }
        else{
            return Response::json(['error' =>"You can not delete all Customers"]);
        }
    }
    function getproformainfo($id){
        $status=Proforma::where('id',$id)->first()->Status;
        $customerid=Proforma::where('id',$id)->first()->CustomerId;
        $store=Proforma::where('id',$id)->first()->store_id;
        $userid=Auth()->user()->id;
        $istorepermit=storeassignment::where([['UserId',$userid],['StoreId',$store],['Type',5]])->exists();
        $winstat=null;
        if($status==="Expired"){
            $updateStat=ProformaItem::where('proforma_id',$id)->where('winStatus',$winstat)->update(['winStatus'=>2]);
        }
        if($status==="Void"){
            $updateStat=ProformaItem::where('proforma_id',$id)->where('winStatus',$winstat)->update(['winStatus'=>3]);
        }
        
        $countitem=Proforma::where([['id','!=',$id],['CustomerId',$customerid]])->count();
        $nofitems=ProformaItem::where('proforma_id',$id)->count();
        $proformainfo = Proforma::join('customers', 'customers.id', '=', 'proformas.CustomerId')
                        ->join('stores', 'stores.id', '=', 'proformas.store_id')
                        ->where('proformas.id','=',$id)
                        ->get(['customers.*', 'proformas.*','stores.Name AS StoreName','proformas.id as proformaid','proformas.Status AS proformaStatus']);

    return Response::json([
                'success' => 1,
                'status'=>$status,
                "proformainfo"=>$proformainfo,
                'countitem'=>$countitem,
                'nofitems'=>$nofitems,
                'istorepermit'=>$istorepermit,
                
            ]);
    }
    function showcustomerproforma($id){
        $customer=customer::where('id',$id)->get(['Name','CustomerCategory','DefaultPrice','TinNumber','VatType','Witholding']);
        $countitem=Proforma::where('CustomerId',$id)->count();
        return Response::json([
                'success' => 1,
                'customer'=>$customer,
                'countitem'=>$countitem,
            ]);
    }
    public function proformahistorylist($id){
                $customerid=Proforma::where('id',$id)->first()->CustomerId;
                $history=Proforma::where([['id','!=',$id],['CustomerId',$customerid]])->orderBy('id','desc')->get(['id','DocumentNumber','Status','CreatedDate','username']);
                return datatables()->of($history)->addIndexColumn()->toJson();
        }
    public function proformahistorylistforadd($id){
            $history=Proforma::where('CustomerId',$id)->orderBy('id','desc')->get(['DocumentNumber','Status','CreatedDate','username']);
            return datatables()->of($history)->addIndexColumn()->toJson();
    }
    public function destroy($id){
        $getheader=ProformaItem::where('id',$id)->first()->proforma_id;
        $headerid=$getheader;
        $countitem=ProformaItem::where('proforma_id',$getheader)->count();
    if($countitem>1){
            $delete=ProformaItem::where('id',$id)->delete();
            $pricing = DB::table('proforma_regitem')
            ->select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice'))
            ->where('proforma_id', '=', $headerid)
            ->get();

            $updprice=DB::select('update proformas set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM proforma_regitem WHERE proforma_id='.$headerid.') where id='.$headerid.'');
            DB::table('proformas')
            ->where('id', $headerid)
            ->update(['Tax'=>(DB::raw('ROUND((proformas.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(proformas.SubTotal + proformas.Tax,2)'))]);
            
            $countitemreturn=ProformaItem::where('proforma_id',$getheader)->count();
            return response()->json([
                'success'=>"Successfully deleted item",
                'getheader'=>$getheader,
                'countitem'=>$countitemreturn,
                'pricing'=>$pricing,
            ]);
        }
        else{
            $countitemreturn=ProformaItem::where('proforma_id',$getheader)->count();
            return response()->json([
                'error'=>"You can not delete all items",
                'getheader'=>$getheader,
                'countitem'=>$countitemreturn,
            ]);
        }
    }
    
}