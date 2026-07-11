<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Exception;
use Carbon\Carbon;
use App\Models\transaction;
use App\Models\requisition;
use App\Models\requisitiondetail;
use App\Models\store;

class StoreRequisition extends Controller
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
        $storeSrc=DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=7 AND stores.ActiveStatus="Active" AND stores.IsDeleted=1');
        $desStoreSrc=DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=7 AND stores.ActiveStatus="Active" AND stores.IsDeleted=1');
        $itemSrcs=DB::select('select * from regitems where ActiveStatus="Active" and Type="Good" and IsDeleted=1 order by Name asc');
        $users=DB::select('select * from users where username!="'.$user.'" and id>1 order by username asc');
        //$itemSrc=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND transactions.FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId='.$userid.' AND storeassignments.Type=1)');
        //$itemSrc=DB::select('SELECT DISTINCT regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.ItemId,(SELECT IF((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN ("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)<=0,"0",((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)))) AS Balance,transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE (SELECT sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId))>0 AND regitems.ActiveStatus="Active" AND transactions.FiscalYear='.$fiscalyr.' GROUP BY regitems.Name,transactions.StoreId  order by regitems.Name ASC');
        $itemSrc=DB::select('SELECT DISTINCT regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.ItemId,
        @balance:=(SELECT sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)) AS Balance,
        transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" GROUP BY regitems.Name,transactions.StoreId HAVING Balance>0 ORDER BY regitems.Name ASC');

        $itemSrcEd=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND transactions.FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId='.$userid.' AND storeassignments.Type=1)');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $storelists=DB::select('SELECT * FROM stores');

        if($request->ajax()) {
            return view('inventory.requisition',['storeSrc'=>$storeSrc,'desStoreSrc'=>$desStoreSrc,'itemSrcs'=>$itemSrcs,'users'=>$users,'user'=>$user,'userid'=>$userid,'itemSrc'=>$itemSrc,'itemSrcEd'=>$itemSrcEd,'fiscalyears'=>$fiscalyears,'storelists'=>$storelists,'curdate'=>$curdate])->renderSections()['content'];
        }
        else{
            return view('inventory.requisition',['storeSrc'=>$storeSrc,'desStoreSrc'=>$desStoreSrc,'itemSrcs'=>$itemSrcs,'users'=>$users,'user'=>$user,'userid'=>$userid,'itemSrc'=>$itemSrc,'itemSrcEd'=>$itemSrcEd,'fiscalyears'=>$fiscalyears,'storelists'=>$storelists,'curdate'=>$curdate]);
        }

        return view('inventory.requisition',['storeSrc'=>$storeSrc,'desStoreSrc'=>$desStoreSrc,'itemSrcs'=>$itemSrcs,'users'=>$users,'user'=>$user,'userid'=>$userid,'itemSrc'=>$itemSrc,'itemSrcEd'=>$itemSrcEd,'fiscalyears'=>$fiscalyears,'storelists'=>$storelists,'curdate'=>$curdate]);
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

    public function showRequisitionData()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $req=DB::select('SELECT requisitions.id,requisitions.Type,requisitions.DocumentNumber,sstores.Name as SourceStore,dstores.Name as DestinationStore,requisitions.Date,requisitions.RequestedBy,requisitions.Status,requisitions.Purpose,requisitions.created_at,requisitions.OldStatus,requisitions.IssueDocNumber,requisitions.IssueId FROM requisitions INNER JOIN stores as sstores ON requisitions.SourceStoreId=sstores.id INNER JOIN stores as dstores on requisitions.DestinationStoreId=dstores.id WHERE requisitions.fiscalyear='.$fiscalyr.' AND requisitions.SourceStoreId IN(SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type IN(2,3,7)) ORDER BY requisitions.id DESC');
        if(request()->ajax()) {
            return datatables()->of($req)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $editln='';
                $deleteln='';
                $println='';
                $sivln='';
                $unvoidvlink='';
                if($data->Status=='Issued')
                {
                    $editln='';
                    if($user->can('Void-Requisition-After-Issue'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln=' <a class="dropdown-item printSIVAttachment" href="javascript:void(0)" data-link="/iss/'.$data->IssueId.'" id="printSIV" data-attr="" title="Print Store Issue Voucher Attachment"><i class="fa fa-file"></i><span> Print SIV</span></a>';
                    $unvoidvlink='';
                }
                else if($data->Status=='Pending')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Requisition-Void'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Approved')
                {
                    $editln='';
                    if($user->can('Requisition-Void'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Commented')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Corrected')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                } 
                else if($data->Status=='Rejected')
                {
                    $editln='';
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Approved)'||$data->Status=='Void(Issued)')
                {
                    $editln='';
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Approved)'){
                        if($user->can('Requisition-Void'))
                        {
                            $unvoidvlink= '<a class="dropdown-item undovoidln" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->OldStatus.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                        }
                    }
                    if($data->Status=='Void(Issued)'){
                        if($user->can('Void-Requisition-After-Issue'))
                        {
                            $unvoidvlink= '<a class="dropdown-item undovoidln" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->OldStatus.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                        }
                    } 
                }
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocReqInfo" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtinfobtn" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$deleteln.' 
                        '.$unvoidvlink.' 
                        '.$println.' 
                        '.$sivln.' 
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function getstoreItem(Request $request,$id)
    {
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $itemtype=$request->Type;
        $getStItem=DB::table('transactions')
        ->join('regitems','regitems.id','=','transactions.ItemId')
        ->select('regitems.id','regitems.Name as ItemName','regitems.Code as Code','regitems.SKUNumber as SKUNumber')
        ->where('FiscalYear' ,$fiscalyr)
        ->where('ItemType' ,$itemtype)
        ->where('StoreId' ,$id)
        ->groupBy('regitems.Name','regitems.id','regitems.Code','regitems.SKUNumber')
        ->get();
         return response()->json(['sid'=>$getStItem]);
    }

    public function getItemQuantity(Request $request, $id)
    {
        $fiscalyears=null;
        $sourcestore=$request->SourceStore;
        if($sourcestore!=null){
            $strdata=store::findorFail($sourcestore);
            $fiscalyears=$strdata->FiscalYear;
        }

        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;

        if($sourcestore!=null && $fiscalyr!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $fiscalyr=$fiscalyears;
        }
        
        $getQuantity=DB::select('SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$sourcestore.' and transactions.ItemId='.$id.'');
        $getSalesQuantity=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS TotalSalesQuantity FROM salesitems INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE salesitems.ItemId='.$id.' AND salesitems.StoreId='.$sourcestore.' AND sales.Status IN ("pending..","Checked")');
        $getTrnQuantity=DB::select('SELECT COALESCE(SUM(transferdetails.Quantity),0) AS TotalTrnQuantity FROM transferdetails INNER JOIN transfers ON transferdetails.HeaderId=transfers.id WHERE transferdetails.ItemId='.$id.' AND transferdetails.StoreId='.$sourcestore.' AND transfers.Status IN ("Pending","Approved")');
        $getReqQuantity=DB::select('SELECT COALESCE(SUM(requisitiondetails.Quantity),0) AS TotalReqQuantity FROM requisitiondetails INNER JOIN requisitions ON requisitiondetails.HeaderId=requisitions.id WHERE requisitiondetails.ItemId='.$id.' AND requisitiondetails.StoreId='.$sourcestore.' AND requisitions.Status IN ("Pending","Approved")');
        $iteminfo=DB::select('SELECT regitems.id,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus FROM regitems INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$id);
        $getMaxCost=DB::select('SELECT MAX(UnitCost) AS UnitCost FROM transactions WHERE ItemId='.$id.' AND TransactionsType NOT IN ("Void","Undo-Void")');
        return response()->json(['sid'=>$getQuantity,'itinfo'=>$iteminfo,'getCost'=>$getMaxCost,'salesqnt'=>$getSalesQuantity,'trnqnt'=>$getTrnQuantity,'reqqnt'=>$getReqQuantity]);
    }

    public function getItemEditQuantity(Request $request, $id)
    {
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $sourcestore=$request->SourceStore;
        $getQuantity=DB::select('select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$sourcestore.' and transactions.ItemId='.$id.'');
        $iteminfo=DB::select('SELECT regitems.id,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus FROM regitems INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$id);
        $getMaxCost=DB::select('SELECT MAX(UnitCost) AS UnitCost FROM transactions WHERE ItemId='.$id.' AND TransactionsType NOT IN ("Void","Undo-Void")');
        return response()->json(['sid'=>$getQuantity,'itinfo'=>$iteminfo,'getCost'=>$getMaxCost]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function getRequisitionNumber()
    {
        $settings = DB::table('settings')->latest()->first();
        $hprefix=$settings->RequisitionPrefix;
        $hnumber=$settings->RequisitionNumber;
        $fyear=$settings->FiscalYear;
        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $numberPadding=sprintf("%05d", $hnumber);
        $reqNumber=$hprefix.$numberPadding."/".$suffixdoc."-".$suffixdocs;
        $updn=DB::select('update countable set RequisitionCount=RequisitionCount+1 where id=1');
        $reqCountNum = DB::table('countable')->latest()->first();
        return response()->json(['reqnum'=>$reqNumber,'RequisitionCount'=>$reqCountNum->RequisitionCount]);
    }

    public function store(Request $request)
    {
        $storeid=$request->SourceStore;
        $hiddenstr=$request->hiddenstoreval;
        $fiscalyears=null;
        $fiscalyrcomp=null;
        $hnumber=null;
        $reqNumber=null;
        $hprefix=null;
        $editdiffstr=0;
        if($storeid!=null){
            $strdata=store::findorFail($storeid);
            $fiscalyears=$strdata->FiscalYear;
        }
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $fiscalyrcomp=$settings->FiscalYear;

        if($storeid!=null && $fyear==$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $hprefix=$settings->RequisitionPrefix;
            $hnumber=$settings->RequisitionNumber;
            $fyear=$settings->FiscalYear;
        }

        if($storeid!=null && $fyear!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $requistionprop = DB::table('requisitions')->where('fiscalyear',$fiscalyears)->latest()->first();
            $docdata=$requistionprop->DocumentNumber;
            $hprefix = preg_replace('/[^a-zA-Z]/m','',$docdata);
            $numbersfor = preg_replace('/\D/', '', $docdata);
            $numbersfor = substr($numbersfor, 0, 5);
            $hnumber=$numbersfor+1;
            $fyear=$fiscalyears;
        }
        $suffixdoc=$fyear-2000;
        $suffixdocs=$suffixdoc+1;
        $numberPadding=sprintf("%05d", $hnumber);
        $reqNumber=$hprefix.$numberPadding."/".$suffixdoc."-".$suffixdocs;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->requistionId;
        $findid=$request->requistionId;
        
        $desstoreid=$request->DestinationStore;
        $insids=[];
        $detailids=[];
        if($findid!=null)
        {
            if($hiddenstr!=null){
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
                $itemidlists=requisitiondetail::where('HeaderId', $request->requistionId)->get(['ItemId']);
                foreach ($itemidlists as $itemidlists) {
                    $insids[] = $itemidlists->ItemId;
                }
                $validator = Validator::make($request->all(), [
                    'Type' => ['required'],
                    'SourceStore' => ['required'],
                    'RequestedBy' => ['required'],
                    'date' => ['required'],
                    'Purpose' => ['required'],
                ]);

                $rules=array(
                    'row.*.ItemId' => 'required',
                    'row.*.Quantity' => 'required|numeric|min:1|lte:row.*.AvQuantity|not_in:0',
                    
                );
                $v2= Validator::make($request->all(), $rules);
                if ($validator->passes() && $v2->passes()&&($request->row!=null) && $editdiffstr==0) 
                {
                    try
                    {
                        $requisition=requisition::updateOrCreate(['id' => $request->requistionId], [
                            'Type' => trim($request->Type),
                            'SourceStoreId' => trim($request->SourceStore),
                            'DestinationStoreId' =>1,
                            'RequestedBy' => trim($request->RequestedBy),
                            'RequestDate' => Carbon::today()->toDateString(),
                            'Purpose' => trim($request->Purpose),
                            'Status' => trim($request->commenttype),
                            'fiscalyear' => $fyear,
                        ]);

                        foreach ($request->row as $key => $value) 
                        {
                            $itemname=$value['ItemId'];
                            $quantity=$value['Quantity'];
                            $unitcost=$value['UnitCost'];
                            $common=$value['Common'];
                            $transactiontype=$value['TransactionType'];
                            $itemtype=$value['ItemType'];
                            $storeid=$value['StoreId'];
                            $desstoreid=$value['DestStoreId'];
                            $memo=$value['Memo'];
                            $beforetaxvar=$quantity*$unitcost;
                            $taxvar=($beforetaxvar*15)/100;
                            $totalresultvar=$beforetaxvar+$taxvar;
                            if(in_array($itemname,$insids)){
                                $updaterequitions=requisitiondetail::where('HeaderId',$request->requistionId)->where('ItemId',$itemname)->update(['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxvar,'TaxAmount'=>$taxvar,'TotalCost'=>$totalresultvar,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,'StoreId'=>$storeid,'DestStoreId'=>1,'Memo'=>$memo]);
                            }
                            if(!in_array($itemname,$insids)){
                                $reqdt=new requisitiondetail;
                                $reqdt->HeaderId=$request->requistionId;
                                $reqdt->ItemId=$itemname;
                                $reqdt->Quantity=$quantity;
                                $reqdt->UnitCost=$unitcost;
                                $reqdt->BeforeTaxCost=$beforetaxvar;
                                $reqdt->TaxAmount=$taxvar;
                                $reqdt->TotalCost=$totalresultvar;
                                $reqdt->Common=$common;
                                $reqdt->TransactionType=$transactiontype;
                                $reqdt->StoreId=$storeid;
                                $reqdt->DestStoreId=1;
                                $reqdt->Memo=$memo;
                                $reqdt->save();
                            }
                            $detailids[]=$itemname;
                        }
                        requisitiondetail::where('HeaderId',$request->requistionId)->whereNotIn('ItemId',$detailids)->delete();
                        // DB::table('requisitiondetails')
                        // ->where('HeaderId',$request->requistionId)
                        // ->update(['BeforeTaxCost' =>(DB::raw('TRUNCATE(requisitiondetails.Quantity * requisitiondetails.UnitCost,2)')),'TaxAmount'=>(DB::raw('TRUNCATE((requisitiondetails.BeforeTaxCost * 15)/100,2)')),'TotalCost' =>(DB::raw('TRUNCATE(requisitiondetails.BeforeTaxCost + requisitiondetails.TaxAmount,2)'))]);
                        return Response::json(['success' => $request->requistionId]);
                    }
                    catch(Exception $e)
                    {
                        return Response::json(['dberrors' =>  $e->getMessage()]);
                    }
                }
            }
        }

        if($findid==null)
        {
            $cusid=$request->supplier;
            $validator = Validator::make($request->all(), [
                $reqNumber=>"unique:requisitions,DocumentNumber,$findid",
                'Type' => ['required'],
                'SourceStore' => ['required'],
                'RequestedBy' => ['required'],
                'date' => ['required','before:now'],
                'Purpose' => ['required'],
            ]);

            $rules=array(
                'row.*.ItemId' => 'required',
                'row.*.Quantity' => 'required|numeric|min:1|lte:row.*.AvQuantity|not_in:0',
                
            );
            $v2= Validator::make($request->all(), $rules);
            if ($validator->passes() && $v2->passes() && ($request->row!=null) && $editdiffstr==0)
            {
                try
                {
                    $itemtype=$request->Type;
                    $requisition=requisition::updateOrCreate(['id' => $request->requistionId], [
                        'DocumentNumber' => $reqNumber,
                        'Type' =>$request->Type,
                        'SourceStoreId' => $request->SourceStore,
                        'DestinationStoreId' =>1,
                        'RequestedBy' => $request->RequestedBy,
                        'RequestDate' => Carbon::today()->toDateString(),
                        'Date' => $request->date,
                        'Purpose' => $request->Purpose,
                        'Department' => "-",
                        'AuthorizedBy' => "-",
                        'AuthorizedDate' => "",
                        'ApprovedBy' => "-",
                        'ApprovedDate' => "",
                        'ReceivedBy' => "-",
                        'ReceivedDate' => "",
                        'CommentedBy' => "-",
                        'CommentedDate' => "",
                        'PreparedBy' =>  $user,
                        'PreparedDate' => Carbon::today()->toDateString(),
                        'RejectedBy' => "-",
                        'RejectedDate' => "",
                        'Memo' => "-",
                        'Status' =>"Pending",
                        'Common' =>$request->commonVal,
                        'fiscalyear' => $fyear,
                    ]);
                    foreach ($request->row as $key => $value) 
                    {
                        $itemname=$value['ItemId'];
                        $quantity=$value['Quantity'];
                        $unitcost=$value['UnitCost'];
                        $common=$value['Common'];
                        $transactiontype=$value['TransactionType'];
                        $itemtype=$value['ItemType'];
                        $storeid=$request->SourceStore;
                        $desstoreid=1;
                        $memo=$value['Memo'];
                        $beforetaxvar=$quantity*$unitcost;
                        $taxvar=($beforetaxvar*15)/100;
                        $totalresultvar=$beforetaxvar+$taxvar;
                        $requisition->items()->attach($itemname,
                        ['Quantity'=>$quantity,'UnitCost'=>$unitcost,'BeforeTaxCost'=>$beforetaxvar,'TaxAmount'=>$taxvar,'TotalCost'=>$totalresultvar,'Common'=>$common,'TransactionType'=>$transactiontype,'ItemType'=>$itemtype,'StoreId'=>$storeid,'DestStoreId'=>$desstoreid,'Memo'=>$memo]);
                    }
                    $comn=$request->commonVal;
                    $rtype=$request->Type;
                    if( $request->requistionId==null && $fyear==$fiscalyrcomp)
                    {
                        $updn=DB::select('update settings set RequisitionNumber=RequisitionNumber+1 where id=1');
                    }
                    // DB::table('requisitiondetails')
                    // ->where('HeaderId', $headerid)
                    // ->update(['BeforeTaxCost' =>(DB::raw('TRUNCATE(requisitiondetails.Quantity * requisitiondetails.UnitCost,2)')),'TaxAmount'=>(DB::raw('TRUNCATE((requisitiondetails.BeforeTaxCost * 15)/100,2)')),'TotalCost' =>(DB::raw('TRUNCATE(requisitiondetails.BeforeTaxCost + requisitiondetails.TaxAmount,2)'))]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
        }      
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
        if($v2->fails())
        {
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
        if($editdiffstr>=1){
            return Response::json(['strdifferrors'=>1]);
        }
    }

    public function syncDynamicTable(Request $request)
    {
        $insids=[];
        $tritem=[];
        $inds=null;
        $fiscalyears=null;
        $storeval=$request->SourceStore;
        if($storeval!=null){
            $strdata=store::findorFail($storeval);
            $fiscalyears=$strdata->FiscalYear;
        }
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;

        if($storeval!=null && $fyear!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $fyear=$fiscalyears;
        }
        
        if($request->row!=null){
            foreach ($request->row as $key => $value) 
            {
                $insids[]=$value['ItemId'];
            }
            $inds=implode(',',$insids);
            $getallbalnces=DB::select('SELECT DISTINCT regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.ItemId,(SELECT IF((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(SELECT COALESCE((SUM(Quantity)),0) FROM salesitems INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN ("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)<=0,"0",((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(SELECT COALESCE((sum(Quantity)),0) FROM salesitems INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId=transactions.StoreId AND salesitems.ItemId=transactions.ItemId)))) AS Balance,(SELECT COALESCE((sum(Quantity)),0) FROM requisitiondetails INNER JOIN requisitions ON requisitiondetails.HeaderId=requisitions.id WHERE requisitions.Status IN("Pending","Approved") AND requisitions.SourceStoreId=transactions.StoreId AND requisitiondetails.ItemId=transactions.ItemId) AS ReqBalance,(SELECT COALESCE((sum(Quantity)),0) FROM transferdetails INNER JOIN transfers ON transferdetails.HeaderId=transfers.id WHERE transfers.Status IN("Pending","Approved") AND transfers.SourceStoreId=transactions.StoreId AND transferdetails.ItemId=transactions.ItemId) AS TrnBalance,(SELECT COALESCE((sum(Quantity)),0) FROM salesitems INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId=transactions.StoreId AND salesitems.ItemId=transactions.ItemId) AS SalesBalance,transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE transactions.FiscalYear='.$fyear.' AND transactions.ItemId IN ('.$inds.') AND transactions.StoreId='.$storeval.' GROUP BY regitems.Name,transactions.StoreId ORDER BY FIELD(regitems.id,'.$inds.')');
            return response()->json(['bal'=>$getallbalnces]);
        }
    }

    public function storeNewReqItem(Request $request)
    {
        $headerid=$request->receIds;
        $storeid=$request->receivingstoreid;
        $desstoreid=$request->desstId;
        $findid=$request->requisitionsid;
        $valId=$request->editVal;
      
        if($findid==null)
        {
            $validator = Validator::make($request->all(), [
                'itemNames' =>'required',
                'Quantity' =>"required|numeric|gt:0|not_in:0'",
            ]);
        }
        if($findid!=null)
        {
            $validator = Validator::make($request->all(), [
                'itemNames' =>'required',
                'Quantity' =>"required|numeric|gt:0|not_in:0'",
            ]);
        }

        if($validator->passes())
        {
            try
            {
                $req=requisitiondetail::updateOrCreate(['id' => $request->requisitionsid], [
                'HeaderId' => trim($request->receIds),
                'ItemId' => trim($request->itemNames),
                'Quantity' => trim($request->Quantity),
                'UnitCost' => trim($request->reqEditMaxCost),
                'PartNumber' =>trim($request->PartNumber),
                'Memo' =>trim($request->reqmemo),
                'StoreId' => trim($request->receivingstoreid),
                'DestStoreId' => "1",
                'TransactionType' =>"Requisition",
                'ItemType' =>"Consumption",
                ]);

                $reqrec = DB::table('requisitions')->where('id', $headerid)->latest()->first();
                $comm=$reqrec->Common;
                 
                DB::table('requisitiondetails')
                ->where('HeaderId', $headerid)
                ->update(['Common' => $comm]);
         
                $countitem = DB::table('requisitiondetails')->where('HeaderId', '=', $headerid)->get();
                $getCountItem = $countitem->count();

                DB::table('requisitiondetails')
                ->where('HeaderId', $headerid)
                ->update(['BeforeTaxCost' =>(DB::raw('requisitiondetails.Quantity * requisitiondetails.UnitCost')),'TaxAmount'=>(DB::raw('(requisitiondetails.BeforeTaxCost * 15)/100')),'TotalCost' =>(DB::raw('requisitiondetails.BeforeTaxCost + requisitiondetails.TaxAmount'))]);

                return Response::json(['success' =>  '1','Totalcount'=>$getCountItem]);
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

    public function editRequisition($id)
    {
        $insids=[];
        $fiscalyears=null;
        $recdata = requisition::find($id);
        $srcstoreid=$recdata->SourceStoreId;
        if($srcstoreid!=null){
            $strdata=store::findorFail($srcstoreid);
            $fiscalyears=$strdata->FiscalYear;
        }
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;

        if($srcstoreid!=null && $fyear!=$fiscalyears){ //check whether this shop is posted transaction to the new fiscal year
            $fyear=$fiscalyears;
        }

        $countitem = DB::table('requisitiondetails')->where('HeaderId', '=', $id)->get();
        $getCountItem = $countitem->count();
        $itemidlists=requisitiondetail::where('HeaderId',$id)->orderBy('requisitiondetails.id','asc')->get(['ItemId']);
        foreach ($itemidlists as $itemidlists) {
            $insids[] = $itemidlists->ItemId;
        }
        $inds=implode(',',$insids);
        
        $data = requisitiondetail::join('requisitions', 'requisitiondetails.HeaderId', '=', 'requisitions.id')
            ->join('regitems', 'requisitiondetails.ItemId', '=', 'regitems.id')
            ->join('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
            ->where('requisitiondetails.HeaderId', $id)
            ->orderBy('requisitiondetails.id','asc')
            ->get(['requisitions.*','requisitiondetails.*','requisitiondetails.Common AS recdetcommon','requisitiondetails.StoreId AS recdetstoreid',
            'requisitiondetails.RequireSerialNumber AS ReSerialNm','requisitiondetails.RequireExpireDate AS ReExpDate','regitems.Name AS ItemName','regitems.Code AS ItemCode','regitems.SKUNumber',
            'regitems.PartNumber','uoms.Name AS UomName',DB::raw('IFNULL(requisitiondetails.Memo,"") AS ReqMemo')]);
        
        $getallbalnces=DB::select('SELECT DISTINCT regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.ItemId,(SELECT IF((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN ("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)<=0,"0",((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))-(select COALESCE((sum(Quantity)),0) from salesitems inner join sales on salesitems.HeaderId=sales.id where sales.Status IN("pending..","Checked") and salesitems.StoreId=transactions.StoreId and salesitems.ItemId=transactions.ItemId)))) AS Balance,(SELECT COALESCE((sum(Quantity)),0) FROM requisitiondetails INNER JOIN requisitions ON requisitiondetails.HeaderId=requisitions.id WHERE requisitions.Status IN("Pending","Approved") AND requisitions.SourceStoreId=transactions.StoreId AND requisitiondetails.ItemId=transactions.ItemId) AS ReqBalance,(SELECT COALESCE((sum(Quantity)),0) FROM transferdetails INNER JOIN transfers ON transferdetails.HeaderId=transfers.id WHERE transfers.Status IN("Pending","Approved") AND transfers.SourceStoreId=transactions.StoreId AND transferdetails.ItemId=transactions.ItemId) AS TrnBalance,(SELECT COALESCE((sum(Quantity)),0) FROM salesitems INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId=transactions.StoreId AND salesitems.ItemId=transactions.ItemId) AS SalesBalance,transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE transactions.FiscalYear='.$fyear.' AND transactions.ItemId IN ('.$inds.') AND transactions.StoreId='.$srcstoreid.' GROUP BY regitems.Name,transactions.StoreId ORDER BY FIELD(regitems.id,'.$inds.')');
        return response()->json(['recData'=>$recdata,'count'=>$getCountItem,'reqdetail'=>$data,'bal'=>$getallbalnces,'fyear'=>$fyear,'fyearstr'=>$fiscalyears]);
    }

    public function showRequisitionDetailData($id)
    {
        $detailTable=DB::select('SELECT requisitiondetails.id,requisitiondetails.ItemId,requisitiondetails.HeaderId,regitems.Name AS ItemName,regitems.Code AS Code,requisitiondetails.PartNumber,uoms.Name as UOM,requisitiondetails.Quantity,requisitiondetails.Memo FROM requisitiondetails INNER JOIN regitems ON requisitiondetails.ItemId=regitems.id inner join uoms on regitems.MeasurementId=uoms.id where requisitiondetails.HeaderId='.$id);
        return datatables()->of($detailTable)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {     
            $btn = '<a data-id="'.$data->id.'" data-hid="'.$data->HeaderId.'" data-iid="'.$data->ItemId.'" data-itemname="'.$data->ItemName.'" data-code="'.$data->Code.'" data-uom="'.$data->UOM.'" data-memo="'.$data->Memo.'" class="btn btn-icon btn-gradient-info btn-sm editRecDatas" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
            $btn = $btn.' <a data-id="'.$data->id.'" data-hid="'.$data->HeaderId.'" data-toggle="modal" id="smallButton" class="btn btn-icon btn-gradient-danger btn-sm deleteReqDatas" data-attr="" data-target="#reqremovemodal" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function editRequisitionItem($id)
    {
        $recdataId = requisitiondetail::find($id);
        return response()->json(['recDataId'=>$recdataId]);
    }

    public function undorequistion(Request $request)
    {
        $findid=$request->undovoidid;
        $req=requisition::find($findid);
        $statusval=$req->Status;
        $oldstatusval=$req->OldStatus;
        $storeId=$req->SourceStoreId;
        $fiscalyr=$req->fiscalyear;
        $fiscalyearval=$req->fiscalyear;
        $docnum=$req->IssueDocNumber; 
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $reqtype="Transfer";
        $itemidvals="";
        $itemqnt="0";
        $runqnt="0";
        $totalqnt="0";
        $eachqntval="0";
        $avaq="0";
        $tempcntitemid=[];
        $totalitemid=[];
        $eachqnt=[];
        $tempididval="";
        $totalitemidval="";
        if($oldstatusval=="Issued")
        {
            $issuecon = DB::table('issues')->where('ReqId',$findid)->where('Type','!=',$reqtype)->latest()->first();
            $issid=$issuecon->id;

            $dropTable=DB::unprepared( DB::raw('DROP TEMPORARY TABLE IF EXISTS reqtemp'.$userid.''));
            $creatingtemptables =DB::statement('CREATE TEMPORARY TABLE reqtemp'.$userid.' SELECT transactions.id,transactions.HeaderId,transactions.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,transactions.StoreId,uoms.Name AS UOM,transactions.StockIn,transactions.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY transactions.ItemId,transactions.StoreId ORDER BY transactions.id ASC)) AS AvailableQuantity,transactions.TransactionsType,transactions.FiscalYear FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id INNER JOIN stores ON transactions.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE transactions.ItemId IN(SELECT requisitiondetails.ItemId FROM requisitiondetails WHERE requisitiondetails.HeaderId='.$findid.') AND transactions.FiscalYear='.$fiscalyearval.'');
            $modifytemptable=DB::statement('ALTER TABLE reqtemp'.$userid.' MODIFY id INT NOT NULL AUTO_INCREMENT PRIMARY KEY');
            $recdetails=requisitiondetail::where('HeaderId',$findid)->get(['ItemId','Quantity']);
            foreach ($recdetails as $recdetails) {
                $itemidvals = $recdetails->ItemId;
                $itemqnt = $recdetails->Quantity;
                $updatestockingquantity=DB::select('INSERT INTO reqtemp'.$userid.' (HeaderId,ItemId,StockOut,StoreId,TransactionsType,FiscalYear) VALUES ('.$findid.','.$itemidvals.','.$itemqnt.','.$storeId.',"Requisition",'.$fiscalyearval.')');
                //$updatestockingquantity=DB::select('update reqtemp'.$userid.' set StockOut='.$itemqnt.' where HeaderId='.$findid.' AND TransactionsType="Requisition" AND ItemId='.$itemidvals.'');
                $gettemptable=DB::select('SELECT reqtemp'.$userid.'.id,reqtemp'.$userid.'.HeaderId,reqtemp'.$userid.'.ItemId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,stores.Name AS StoreName,reqtemp'.$userid.'.StoreId,uoms.Name AS UOM,reqtemp'.$userid.'.StockIn,reqtemp'.$userid.'.StockOut,(SUM(COALESCE(StockIn,0)-COALESCE(StockOut,0))OVER(PARTITION BY reqtemp'.$userid.'.ItemId,reqtemp'.$userid.'.StoreId ORDER BY reqtemp'.$userid.'.id ASC)) AS AvailableQuantity,reqtemp'.$userid.'.TransactionsType FROM reqtemp'.$userid.' INNER JOIN regitems ON reqtemp'.$userid.'.ItemId=regitems.id INNER JOIN stores ON reqtemp'.$userid.'.StoreId=stores.id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id WHERE reqtemp'.$userid.'.ItemId='.$itemidvals.' AND reqtemp'.$userid.'.FiscalYear='.$fiscalyearval.' AND reqtemp'.$userid.'.StoreId='.$storeId.'');
                foreach($gettemptable as $row){
                    $eachqntval=$row->AvailableQuantity;
                    $eachqnt[]=$row->AvailableQuantity;
                    if($eachqntval<0){
                        $tempcntitemid[]=$row->ItemId;
                        $runqnt+=1;
                    }
                }
                if($eachqntval<0){
                    $totalitemid[]=$itemidvals;
                    $totalqnt+=1;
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
                $syncToTransactionundoVoid=DB::select('INSERT INTO transactions(HeaderId,ItemId,StockOut,UnitCost,BeforeTaxCost,TaxAmountCost,TotalCost,StoreId,TransactionType,TransactionsType,ItemType,DocumentNumber,FiscalYear,Date) SELECT "'.$issid.'",ItemId,Quantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,TransactionType,"Undo-Void","Goods","'.$docnum.'","'.$fiscalyr.'","'.Carbon::now()->toDateString().'" FROM requisitiondetails WHERE requisitiondetails.HeaderId='.$findid);
                $updateTransactios=DB::select('update transactions set IsVoid=0 where HeaderId='.$issid.' AND TransactionType="Requisition" AND TransactionsType="Requisition"');
            }
        }
        $updateStatus=DB::select('update requisitions set Status=OldStatus,UndoVoidBy="'.$user.'",UndoVoidDate="'.Carbon::today()->toDateString().'",OldStatus="" where id='.$findid.'');
        return Response::json(['success' => '1']);    
    }

    public function deleteRequisitionItem(Request $request, $id)
    {
        $headerid=$request->reqremoveheaderid;
        $reqItem = requisitiondetail::find($id);
        $reqItem->delete();
        $countitem = DB::table('requisitiondetails')->where('HeaderId', '=', $headerid)->get();
        $getCountItem = $countitem->count();
        return Response::json(['success' => 'Item Removed','Totalcount'=>$getCountItem]);
    }

    public function deleteRequisitionData(Request $request, $id)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $reqtype="Transfer";
        $req=requisition::find($id);
        $statusval=$req->Status;
        $storeId=$req->SourceStoreId;
        $fiscalyr=$req->fiscalyear;
        $docnum=$req->IssueDocNumber;    
        $validator = Validator::make($request->all(), [
            'Reason' =>'required',
        ]);
        if($validator->passes())
        {
            if($statusval=="Issued")
            {
                $issuecon = DB::table('issues')->where('ReqId',$id)->where('Type','!=',$reqtype)->latest()->first();
                $issid=$issuecon->id;
                $syncToTransactionVoid=DB::select('INSERT INTO transactions(HeaderId,ItemId,StockIn,UnitCost,BeforeTaxCost,TaxAmountCost,TotalCost,StoreId,TransactionType,TransactionsType,ItemType,DocumentNumber,FiscalYear,IsVoid,Date)SELECT "'.$issid.'",ItemId,Quantity,UnitCost,BeforeTaxCost,TaxAmount,TotalCost,StoreId,TransactionType,"Void","Goods","'.$docnum.'","'.$fiscalyr.'","0","'.Carbon::now()->toDateString().'" FROM requisitiondetails WHERE requisitiondetails.HeaderId='.$id);
                $updateTransactios=DB::select('update transactions set IsVoid=1 where HeaderId='.$issid.' AND TransactionType="Requisition" AND TransactionsType="Requisition"');
            }
            $updateStatus=DB::select('update requisitions set OldStatus=Status where id='.$id.'');
            $updateStatussec=DB::select('update requisitions set Status=CONCAT("Void(",OldStatus,")"),VoidReason="'.$request->Reason.'",VoidBy="'.$user.'",VoidDate="'.Carbon::now()->toDateString().'" where id='.$id.'');
            return Response::json(['success' => 'Item Voided']);
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function showReqDataCon($id)
    {
        $deststore="";
        $sourcestore="";
        $countval="";
        $issueval="";
        $approveval="";
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $ids=$id;
        $reqHeader=DB::select('SELECT requisitions.id,requisitions.SourceStoreId,requisitions.Type,requisitions.DocumentNumber,requisitions.IssueDocNumber,sstores.Name as SourceStore,dstores.Name as DestinationStore,requisitions.Date,requisitions.RequestedBy,requisitions.PreparedBy,requisitions.Status,requisitions.Purpose,requisitions.Memo,requisitions.created_at,requisitions.ApprovedBy,requisitions.ApprovedDate,requisitions.IssuedBy,requisitions.IssuedDate,requisitions.RejectedBy,requisitions.RejectedDate,requisitions.VoidBy,requisitions.VoidDate,requisitions.CommentedBy,requisitions.CommentedDate,requisitions.VoidReason,requisitions.UndoVoidBy,requisitions.UndoVoidDate,requisitions.fiscalyear FROM requisitions INNER JOIN stores as sstores ON requisitions.SourceStoreId=sstores.id INNER JOIN stores as dstores on requisitions.DestinationStoreId=dstores.id where requisitions.id='.$id);
        foreach($reqHeader as $row)
        {
            $sourcestore=$row->SourceStoreId;
        }
        $getIssuedata=DB::select('SELECT COUNT(storeassignments.UserId) AS IssueFlag FROM storeassignments WHERE storeassignments.UserId='.$userid.' AND storeassignments.StoreId='.$sourcestore.' AND storeassignments.Type=2');
        foreach($getIssuedata as $row)
        {
            $issueval=$row->IssueFlag;
        }
        $getApprovedata=DB::select('SELECT COUNT(storeassignments.UserId) AS ApproveFlag FROM storeassignments WHERE storeassignments.UserId='.$userid.' AND storeassignments.StoreId='.$sourcestore.' AND storeassignments.Type=3');
        foreach($getApprovedata as $row)
        {
            $approveval=$row->ApproveFlag;
        }

        $strdata=store::findorFail($sourcestore);
        $fiscalyearstr=$strdata->FiscalYear;

        return response()->json(['reqHeader'=>$reqHeader,'fyear'=>$fyear,'issuecnt'=>$issueval,'approvecnt'=>$approveval,'fyearstr'=>$fiscalyearstr]);       
    }

    public function showReqDetailData($id)
    {
        $detailTable=DB::select('SELECT requisitiondetails.id,requisitiondetails.ItemId,requisitiondetails.HeaderId,regitems.Code AS ItemCode,regitems.Name AS ItemName,regitems.SKUNumber AS SKUNumber,requisitiondetails.Quantity,requisitiondetails.PartNumber,uoms.Name as UOM,requisitiondetails.Quantity,requisitiondetails.Memo FROM requisitiondetails INNER JOIN regitems ON requisitiondetails.ItemId=regitems.id inner join uoms on regitems.MeasurementId=uoms.id where requisitiondetails.HeaderId='.$id);
        return datatables()->of($detailTable)
        ->addIndexColumn()
           
            ->rawColumns(['action'])
            ->make(true);
    }

    public function requisitiondatafy($fy)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $req=DB::select('SELECT requisitions.id,requisitions.Type,requisitions.DocumentNumber,sstores.Name as SourceStore,dstores.Name as DestinationStore,requisitions.Date,requisitions.RequestedBy,requisitions.Status,requisitions.Purpose,requisitions.created_at,requisitions.OldStatus,requisitions.IssueDocNumber,requisitions.IssueId FROM requisitions INNER JOIN stores as sstores ON requisitions.SourceStoreId=sstores.id INNER JOIN stores as dstores on requisitions.DestinationStoreId=dstores.id WHERE requisitions.fiscalyear='.$fy.' AND requisitions.SourceStoreId IN(SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type IN(2,3,7)) ORDER BY requisitions.id DESC');
        if(request()->ajax()) {
            return datatables()->of($req)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $editln='';
                $deleteln='';
                $println='';
                $sivln='';
                $unvoidvlink='';
                if($data->Status=='Issued')
                {
                    $editln='';
                    if($user->can('Void-Requisition-After-Issue'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln=' <a class="dropdown-item printSIVAttachment" href="javascript:void(0)" data-link="/iss/'.$data->IssueId.'" id="printSIV" data-attr="" title="Print Store Issue Voucher Attachment"><i class="fa fa-file"></i><span> Print SIV</span></a>';
                    $unvoidvlink='';
                }
                else if($data->Status=='Pending')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Requisition-Void'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Approved')
                {
                    $editln='';
                    if($user->can('Requisition-Void'))
                    {
                        $deleteln='  <a class="dropdown-item deleteRequisitionRecord" href="javascript:void(0)" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtvoidbtn" data-attr="" title="Delete Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Commented')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                else if($data->Status=='Corrected')
                {
                    if($user->can('Requisition-Edit'))
                    {
                        $editln='  <a class="dropdown-item editRequisitionRecord" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-status="'.$data->Status.'"  data-sst="'.$data->SourceStore.'" data-dst="'.$data->DestinationStore.'" data-typ="'.$data->Type.'" id="dteditbtn" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    } 
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                } 
                else if($data->Status=='Rejected')
                {
                    $editln='';
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    $unvoidvlink='';
                }
                if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Approved)'||$data->Status=='Void(Issued)')
                {
                    $editln='';
                    $deleteln='';
                    $println=' <a class="dropdown-item printAttachment" href="javascript:void(0)" data-link="/req/'.$data->id.'" id="printSRV" data-attr="" title="Print Store Requisition Voucher Attachment"><i class="fa fa-file"></i><span> Print SRV</span></a>';
                    $sivln='';
                    if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Approved)'){
                        if($user->can('Requisition-Void'))
                        {
                            $unvoidvlink= '<a class="dropdown-item undovoidln" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->OldStatus.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                        }
                    }
                    if($data->Status=='Void(Issued)'){
                        if($user->can('Void-Requisition-After-Issue'))
                        {
                            $unvoidvlink= '<a class="dropdown-item undovoidln" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-ostatus="'.$data->OldStatus.'" data-toggle="modal" id="dtundovoidbtn" data-attr="" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                        }
                    } 
                }
                $btn='<div class="btn-group">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item DocReqInfo" data-id="'.$data->id.'" data-status="'.$data->Status.'" data-toggle="modal" id="dtinfobtn" title="">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$editln.'
                        '.$deleteln.' 
                        '.$unvoidvlink.' 
                        '.$println.' 
                        '.$sivln.' 
                    </div>
                </div>';    
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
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
}
