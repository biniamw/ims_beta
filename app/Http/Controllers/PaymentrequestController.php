<?php

namespace App\Http\Controllers;

use App\Models\{Paymentrequest,customer,uom,PurchaseOrder,Purchasevaulation,store,actions,Paymentrequestdetails,Regitem,
    setting,purchaseOrderDetails,companyinfo,User,PurchaseInvoice,PurchaseInvoiceDetails,receiving,receivingdetail};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
class PaymentrequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
            $currentdate = Carbon::today()->toDateString();
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
            $woreda=DB::select('SELECT regions.Rgn_Name,zones.Zone_Name,woredas.Woreda_Name,woredas.Wh_name,woredas.id FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id Where woredas.Type=1');
            $data=['Supplier','Customer&Supplier','Person'];
            $customer=customer::whereIn('CustomerCategory',$data)->get();
            $item=Regitem::where('id','>',1)->orderby('Code','asc')->get();
            $uom=uom::orderby('id','desc')->get();
            $advancepercent=$settingsval->advancepercent;
            $po=PurchaseOrder::join('customers','purchaseorders.customers_id','customers.id')->where('status',3)->orderby('purchaseorders.id','desc')->get(['purchaseorders.id','purchaseorders.porderno','customers.Name','customers.TinNumber']);
            return view('pr.paymentrequest',[
                                        'fiscalyears'=>$fiscalyears,
                                        'todayDate'=>$currentdate,
                                        'woreda'=>$woreda,
                                        'customer'=>$customer,
                                        'uom'=>$uom,
                                        'item'=>$item,
                                        'po'=>$po,
                                        'advancepercent'=>$advancepercent,
                                        ]);
    }
    
        public function paymentrequestreport(){ 
                            $settingsval = DB::table('settings')->latest()->first();
                            $fiscalyr=$settingsval->FiscalYear;
                            $data=['Supplier','Customer&Supplier','Person'];
                            $customer=customer::whereIn('CustomerCategory',$data)->get();
                            $purchaseorder=PurchaseOrder::whereIn('status',[3,4,5])->orderBy('id', 'desc')->get();
                            $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
                            $cropyear=DB::select('SELECT lookups.CropYear FROM lookups WHERE lookups.CropYearStatus="Active" ORDER BY lookups.CropYearValue  DESC');
                            $grade=DB::select('SELECT lookups.GradeValue,lookups.Grade FROM lookups WHERE lookups.GradeStatus="Active" ORDER BY lookups.Grade  ASC');
                            $proccesstype=DB::select('SELECT lookups.ProcessType,lookups.ProcessTypeValue FROM lookups WHERE lookups.ProcessTypeStatus="Active" ORDER BY lookups.ProcessType  ASC');
                            $woreda=DB::select('SELECT regions.Rgn_Name,zones.Zone_Name,woredas.Woreda_Name,woredas.Wh_name,woredas.id FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id Where woredas.Type=1');
                            $customerSrc=DB::select('SELECT CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber FROM sales INNER JOIN customers ON sales.CustomerId=customers.id WHERE sales.Status="Confirmed" GROUP BY CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber');
                            $compId="1";
                            $compInfo=companyinfo::find($compId);
                            $companyname=$compInfo->Name;
                            $companytin=$compInfo->TIN;
                            $companyvat=$compInfo->VATReg;
                            $companyphone=$compInfo->Phone;
                            $companyoffphone=$compInfo->OfficePhone;
                            $companyemail=$compInfo->Email;
                            $companyaddress=$compInfo->Address;
                            $companywebsite=$compInfo->Website;
                            $companycountry=$compInfo->Country;
                            $companyLogo=$compInfo->companyLogo;
                            $companyalladdress=$compInfo->AllAddress;
                            return view('pr.paymentrequestreport',[
                                            'fiscalyears'=>$fiscalyears,
                                            'customer'=>$customer,
                                            'purchaseorder'=>$purchaseorder,
                                            'proccesstype'=>$proccesstype,
                                            'grade'=>$grade,
                                            'cropyear'=>$cropyear,
                                            'woreda'=>$woreda,
                                            'companyname'=>$companyname,
                                            'companytin'=>$companytin,
                                            'companyvat'=>$companyvat,
                                            'companyphone'=>$companyphone,
                                            'companyoffphone'=>$companyoffphone,
                                            'companyemail'=>$companyemail,
                                            'companyaddress'=>$companyaddress,
                                            'companywebsite'=>$companywebsite,
                                            'companycountry'=>$companycountry,
                                            'companyalladdress'=>$companyalladdress,
                                            'companyLogo'=>$companyLogo,
                                        ]);

            }
            public function filtersupplier($from,$to){

                    $supplier= Paymentrequest::join('customers','paymentrequests.supplier','customers.id')
                                                    ->whereBetween('paymentrequests.date',[$from,$to])
                                                    ->distinct()->get(['customers.id','customers.Name','customers.Code','customers.TinNumber']);
                return response()->json([
                        'success' => true, 
                        'message' => 'yes',
                        'supplier' => $supplier,
                    ]);
                
            }
        public function pofilter(Request $request){
                    $options = $request->input('options'); // Retrieve the array of selected values
                    $supplier=[];
                    if (is_array($options)) {
                        foreach ($options as $option) {
                            $supplier[]=$option;
                        }
                    }


                    $supplier=array_map('intval', $supplier);

                    $purchaseorder=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                                    ->whereIn('supplier',$supplier)->distinct()->get(['purchaseorders.id','purchaseorders.porderno']);
                    
                    return response()->json([
                        'success' => true, 
                        'message' => $supplier,
                        'purchaseorder' => $purchaseorder
                    ]);
                    
            }
            public function getporeference(Request $request){
                $options = $request->input('options'); // Retrieve the array of selected values
                $from=$request->input('from');
                $to=$request->input('to');
                $supplier=[];
                $referarray=[];

            if (is_array($options)) {
                foreach ($options as $options) {
                    $supplier[]=$options;
                }
            }

            $supplier=array_map('intval', $supplier);

            $purchaseorder=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                                    ->whereIn('supplier',$supplier)
                                                    ->whereBetween('paymentrequests.date',[$from,$to])
                                                    ->where('reference','PO')
                                                    ->distinct()->get(['purchaseorders.id','purchaseorders.porderno']);
                return response()->json([
                        'success' => true, 
                        'supplier' => $supplier,
                        'from' => $from,
                        'to' => $to,
                        'purchaseorder' => $purchaseorder
                    ]);
            }
        public function pofilteringstatus(Request $request){
            $options = $request->input('options'); // Retrieve the array of selected values
            $options2 = $request->input('options2');
            $from=$request->input('from');
            $to=$request->input('to');
            $supplier=[];
            $referarray=[];

            if (is_array($options2)) {
                foreach ($options2 as $options2) {
                    $supplier[]=$options2;
                }
            }

            $supplier=array_map('intval', $supplier);
            
            if (is_array($options)) {
                        foreach ($options as $option) {
                            $referarray[]=$option;
                        }
                    }
                    $purchaseorder=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                                    ->whereIn('supplier',$supplier)
                                                    ->whereIn('reference',$referarray)
                                                    ->whereBetween('paymentrequests.date',[$from,$to])
                                                    ->distinct()->get(['purchaseorders.id','purchaseorders.porderno']);
            return response()->json([
                        'success' => true, 
                        'referarray' => $referarray,
                        'supplier' => $supplier,
                        'purchaseorder' => $purchaseorder
                    ]);
        }
        
        public function getcommodtyperpo(Request $request){
            $purchaseorder='';
            $poaray=[];
            $pyrarray=[];
            $options = $request->input('options');
            if (is_array($options)) {
                foreach ($options as $options) {
                    $poaray[]=$options;
                }
            }
            $poaray=array_map('intval', $poaray);
            $py=Paymentrequest::whereIn('poid',$poaray)->get(['id']);
            $count=Paymentrequest::whereIn('poid',$poaray)->count();
            foreach ($py as $key => $value) {
                $pyrarray[]=$value->id;
            }
            $data=Paymentrequestdetails::join('woredas','paymentrequestdetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                    ->orderby('paymentrequestdetails.id','ASC')
                    ->whereIn('paymentrequestdetails.paymentrequestid',$pyrarray)
                    ->distinct()
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'paymentrequestdetails.commodity as supplyworeda',
                            ]);
            $paymentreference=Paymentrequest::whereIn('poid',$poaray)->distinct()->get(['paymentreference']);
            return response()->json([
                        'success' => true, 
                        'count' => $count,
                        'paymentreference' => $paymentreference,
                    ]);
        }

    public function paymentrequestreportdispaly(Request $request){

            $validator = Validator::make($request->all(), [
            'fiscalYear' => ['required'],
            'from' => ['required'],
            'to' => ['required'],
            'supplier' => ['required'],
            'purchaseorder' => ['required'],
            'paymentreference' => ['required'],
            'status' => ['required'],
        ]);

        if ($validator->passes()) {
                $supplierarray=[];
                $poarray=[];
                $pyrarray=[];
                $commodityarray=[];
                $preparationarray=[];
                $cropyeararray=[];
                $gradearray=[];
                $statusarray=[];
                
                $from=$request->input('from');
                $to =$request->input('to');
                $supplier=$request->input('supplier');
                foreach($supplier as $key){
                    $supplierarray[]=$key;
                }
                $supplierarray=array_map('intval', $supplierarray);
                $supplierlist =  implode(',', $supplierarray);

                    $purchaseorder=$request->input('purchaseorder');
                    foreach($purchaseorder as $key){
                        $poarray[]=$key;
                    }
                    $poarray=array_map('intval', $poarray);
                    $polist =  implode(',', $poarray);
                    
                    $paymentreference=$request->input('paymentreference'); 
                    foreach($paymentreference as $key){
                        $pyrarray[]=$key;
                    }
                    $pyrlist =  implode(',', $pyrarray);

                    $status=$request->input('status');
                    foreach($status as $key){
                        $statusarray[]=$key;
                    }    
                    $statusarray=array_map('intval', $statusarray);

                    $data=  Paymentrequest::select(DB::raw("CONCAT('Payment Request#:',paymentrequests.docno,', Date:',paymentrequests.date,', Payment Reference:',paymentrequests.paymentreference,', Payment Mode:',paymentrequests.paymentmode,', Payment Status:',paymentrequests.paymentstatus) AS DocumentNo"),
                                                    'purchaseorders.porderno as PoNo',
                                                    DB::raw("CONCAT(customers.Name,' ',customers.TinNumber) AS SupplierName"),
                                                    'paymentrequests.paymentreference as PaymentReference',
                                                    'paymentrequests.paymentmode',
                                                    'paymentrequests.paymentstatus',
                                                    'paymentrequests.status',
                                                    DB::raw("CONCAT(regions.Rgn_Name,' ',zones.Zone_Name,' ',woredas.Woreda_Name) AS Commodity"),
                                                    'paymentrequestdetails.grade',
                                                    'paymentrequestdetails.cropyear',
                                                    'paymentrequestdetails.proccesstype',
                                                    'uoms.Name AS UOM',
                                                    'paymentrequestdetails.nofbag as NoOfBag',
                                                    'paymentrequestdetails.bagwieght',
                                                    'paymentrequestdetails.totalkg',
                                                    'paymentrequestdetails.netkg',
                                                    'paymentrequestdetails.ton',
                                                    'paymentrequestdetails.feresula',
                                                    'paymentrequestdetails.price',
                                                    'paymentrequestdetails.total',
                                                    
                                                    'receivings.DocumentNumber as GRV',
                                                    'purchaseinvoices.docno as PIV',
                                                    'paymentrequestdetails.grn',
                                                    'paymentrequestdetails.piv',
                                                    'paymentrequests.id as pyrid',
                                                    'purchaseorders.id as poid',
                                                    // Subquery for counting child rows (without applying the commodity filter for the count)
                                                    DB::raw('(
                                                        SELECT COUNT(*) 
                                                        FROM paymentrequestdetails 
                                                        WHERE paymentrequestdetails.paymentrequestid = paymentrequests.id
                                                    ) as TotalChildCount'),
                                                    DB::raw('(paymentrequests.Amount / NULLIF((
                                                        SELECT COUNT(*) 
                                                        FROM paymentrequestdetails 
                                                        WHERE paymentrequestdetails.paymentrequestid = paymentrequests.id
                                                    ), 0)) as PaidAmount') // Calculate PaidAmount based on total count of children (without commodity filter)
                                                )
                                                ->leftJoin('purchaseorders', 'paymentrequests.poid', 'purchaseorders.id')
                                                ->leftJoin('paymentrequestdetails', 'paymentrequests.id', 'paymentrequestdetails.paymentrequestid')
                                                ->leftJoin('customers', 'paymentrequests.supplier', 'customers.id')
                                                ->leftJoin('woredas', 'paymentrequestdetails.commodity', 'woredas.id')
                                                ->leftJoin('zones', 'woredas.zone_id', 'zones.id')
                                                ->leftJoin('regions', 'zones.Rgn_Id', 'regions.id')
                                                ->leftJoin('uoms', 'paymentrequestdetails.uom', 'uoms.id')
                                                ->leftJoin('receivings', 'paymentrequestdetails.grn', 'receivings.id')
                                                ->leftJoin('purchaseinvoices', 'paymentrequestdetails.piv', 'purchaseinvoices.id')
                                                ->whereBetween('paymentrequests.date', [$from, $to])
                                                ->whereIn('paymentrequests.status', $statusarray)
                                                ->whereIn('paymentrequests.supplier', $supplierarray)
                                                ->whereIn('paymentrequests.poid', $poarray)
                                                ->whereIn('paymentrequests.paymentreference', $pyrarray)
                                                ->orderBy('paymentrequests.supplier', 'asc') // Order by payment request ID
                                                ->get();
                                                
                                return datatables()->of($data)->addIndexColumn()->toJson();
                    }
                        
                else if($validator->fails()){
                                    return response()->json([
                                        'success' => false,
                                        'message' => 'Validation failed',
                                        'errors' => $validator->errors(),
                                    ],422);
                    }
                    else{
                            
                        return Response::json(['errorv2' => $v2->errors()->all()]);
                            }
                    
            }
        
    public function getreference($id,$productype)
    {
                $po=PurchaseOrder::join('customers','purchaseorders.customers_id','customers.id')->where([['purchaseorders.purchaseordertype',$productype],['purchaseorders.status',3]])->orderby('purchaseorders.id','desc')->get(['purchaseorders.id','purchaseorders.porderno','customers.Name','customers.TinNumber']);
                
                return Response::json([
                    'success' =>200,
                    'po'=>$po,
                ]);
                
    }

    function paymentrequestlist(){
        $data=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                    ->join('customers','paymentrequests.supplier','customers.id')
                                    ->orderby('paymentrequests.id','Desc')
                                    ->get(['paymentrequests.id','paymentrequests.reference','purchaseorders.porderno as refno','paymentrequests.productypes',
                                    'paymentrequests.commoditype','paymentrequests.commoditysource','paymentrequests.commoditystatus','paymentrequests.date',
                                    'paymentrequests.paymentmode','paymentrequests.paymentreference','paymentrequests.paymentstatus','paymentrequests.date',
                                    'paymentrequests.paymentmode','customers.Name','customers.TinNumber','paymentrequests.Amount','paymentrequests.remainamount',
                                    'paymentrequests.status','paymentrequests.docno','paymentrequests.reference'
                        ]);

        return datatables()->of($data)->addIndexColumn()->toJson();
    }

    function historypaymentrequestlist($po,$suplier){
            // $data=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
            //                         ->join('customers','paymentrequests.supplier','customers.id')
            //                         ->where('paymentrequests.poid',$po)
            //                         ->orderby('ordercolumn','asc')
            //                         ->get(['paymentrequests.id','paymentrequests.reference','purchaseorders.porderno as refno',
            //                         'paymentrequests.commoditype','paymentrequests.commoditysource','paymentrequests.commoditystatus','paymentrequests.date',
            //                         'paymentrequests.paymentmode','paymentrequests.paymentreference','paymentrequests.paymentstatus','paymentrequests.date','paymentrequests.paymentmode','customers.Name','customers.TinNumber',
            //                         'paymentrequests.Amount','paymentrequests.remainamount','paymentrequests.status','paymentrequests.docno','paymentrequests.reference','paymentrequests.remainamount',
            //                         DB::raw('CASE WHEN paymentrequests.paymentreference="PO" THEN 1 WHEN paymentrequests.paymentreference="GRV" THEN 2 WHEN paymentrequests.paymentreference="PI" THEN 3 END AS ordercolumn'),
            //                 ]);

                $data=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                    ->join('customers','paymentrequests.supplier','customers.id')
                                    ->where('paymentrequests.poid',$po)
                                    ->orderby('paymentrequests.id','asc')
                                    ->get(['paymentrequests.id','paymentrequests.reference','purchaseorders.porderno as refno',
                                    'paymentrequests.commoditype','paymentrequests.commoditysource','paymentrequests.commoditystatus','paymentrequests.date',
                                    'paymentrequests.paymentmode','paymentrequests.paymentreference','paymentrequests.paymentstatus','paymentrequests.date','paymentrequests.paymentmode','customers.Name','customers.TinNumber',
                                    'paymentrequests.Amount','paymentrequests.remainamount','paymentrequests.status','paymentrequests.docno','paymentrequests.reference','paymentrequests.remainamount',
                            ]);

        return datatables()->of($data)->addIndexColumn()->toJson();
    }
    public function payrequestpocommoditylist($id){

            $data=Paymentrequestdetails::join('woredas','paymentrequestdetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                    ->orderby('paymentrequestdetails.id','ASC')
                    ->where('paymentrequestdetails.paymentrequestid',$id)
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'paymentrequestdetails.commodity as supplyworeda',
                            'paymentrequestdetails.grade','paymentrequestdetails.proccesstype','paymentrequestdetails.cropyear','paymentrequestdetails.nofbag',
                            'paymentrequestdetails.totalkg','paymentrequestdetails.bagwieght','paymentrequestdetails.netkg','paymentrequestdetails.ton',
                            'paymentrequestdetails.price','paymentrequestdetails.total','paymentrequestdetails.id',
                            'paymentrequestdetails.feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                            ]);

        return datatables()->of($data)->addIndexColumn()->toJson();
    }
    public function payrequestcommoditylist($id){
            $data=Paymentrequestdetails::join('woredas','paymentrequestdetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                    ->join('receivings','paymentrequestdetails.grn','receivings.id')
                    ->join('purchaseinvoices','paymentrequestdetails.piv','purchaseinvoices.id')
                    ->orderby('receivings.id','ASC')
                    ->where('paymentrequestdetails.paymentrequestid',$id)
                    ->get([ 'purchaseinvoices.id as pid','purchaseinvoices.docno as pidocno',DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'paymentrequestdetails.commodity as supplyworeda',
                            'paymentrequestdetails.grade','paymentrequestdetails.proccesstype','paymentrequestdetails.cropyear','paymentrequestdetails.nofbag',
                            'paymentrequestdetails.totalkg','paymentrequestdetails.bagwieght','paymentrequestdetails.netkg','paymentrequestdetails.ton',
                            'paymentrequestdetails.price','paymentrequestdetails.total','paymentrequestdetails.id',
                            'paymentrequestdetails.feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount','receivings.id as recid','receivings.DocumentNumber as docno'
                            ]);

        return datatables()->of($data)->addIndexColumn()->toJson();
    }
    
    public function payrdirectcommoditylist($id,$status){
        $pidetidrecieved=[];
        $piidreciveid=[];
        
        switch ($status) {
            case 'info':
                    $comiditylist=purchaseOrderDetails::join('woredas','purchaseordersdetails.itemid','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','purchaseordersdetails.uom','uoms.id')
                    ->orderby('purchaseordersdetails.itemid','ASC')
                    ->where('purchaseordersdetails.purchaseorder_id',$id)
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'purchaseordersdetails.itemid as supplyworeda',
                            'purchaseordersdetails.cropyear','purchaseordersdetails.proccesstype','purchaseordersdetails.uom','purchaseordersdetails.qty',
                            'purchaseordersdetails.qty','purchaseordersdetails.totalKg','purchaseordersdetails.feresula','purchaseordersdetails.price',
                            'purchaseordersdetails.Total','purchaseordersdetails.status','purchaseordersdetails.id','purchaseordersdetails.rank',
                            'purchaseordersdetails.grade','purchaseordersdetails.ton','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount','uoms.bagweight'
                            ]);
                return datatables()->of($comiditylist)->addIndexColumn()->toJson();
                break;
                
            default:
                            $recievexist =receiving::where([['PoId',$id],['Status','Confirmed']])->get();
                            switch ($recievexist) {
                                    case true:
                                        $pirecieve=receiving::where('poid',$id)->get();
                                            foreach($pirecieve as $st){
                                                $piidreciveid[]=$st->id;
                                            }
                                        $pidetails=receivingdetail::whereIn('HeaderId',$piidreciveid)->get();
                                            foreach($pidetails as $st){
                                                $pidetidrecieved[]=$st->CommodityId;
                                            }
                                        break;
                                        default: 
                                            
                                        break;
                                    }
                                        $comiditylist=purchaseOrderDetails::join('woredas','purchaseordersdetails.itemid','woredas.id')
                                    ->join('zones','woredas.zone_id','zones.id')
                                    ->join('regions','zones.Rgn_Id','regions.id')
                                    ->join('uoms','purchaseordersdetails.uom','uoms.id')
                                    ->orderby('purchaseordersdetails.itemid','ASC')
                                    ->where('purchaseordersdetails.purchaseorder_id',$id)
                                    // ->whereNotIn('itemid',$pidetidrecieved)
                                    ->get([DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                                            'purchaseordersdetails.itemid as supplyworeda',
                                            'purchaseordersdetails.cropyear','purchaseordersdetails.proccesstype','purchaseordersdetails.uom','purchaseordersdetails.qty',
                                            'purchaseordersdetails.qty','purchaseordersdetails.totalKg','purchaseordersdetails.feresula','purchaseordersdetails.price',
                                            'purchaseordersdetails.Total','purchaseordersdetails.status','purchaseordersdetails.id','purchaseordersdetails.rank',
                                            'purchaseordersdetails.grade','purchaseordersdetails.ton','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount','uoms.bagweight'
                                            ]);
                return Response::json([
                    'success' =>200,
                    'comiditylist'=>$comiditylist,
                ]);
                break;
        }
                    
    }
    public function downloadpaymentrequest($ids) 
    {
        $file_name=$pc=Paymentrequest::where('id',$ids)->first()->path;
        if (empty($file_name)) {

                return Response::json(['success' => 201,
                                    
                                    ]);
            } else{
                $file_path = public_path($file_name);
                $fileContent = file_get_contents($file_path);
                return response($fileContent, 200)
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', 'inline; filename="example.pdf"');
            }
        
    }

    public function payrvoid(Request $request){
            $validator = Validator::make($request->all(), [
                'Reason' => ['required'],
            ]);
            if ($validator->passes()){
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userby=Auth()->user()->FullName;
                $voidby=$userby.' on '.$day;
                $oldstatus=Paymentrequest::where('id',$request->povoidid)->first()->status;
                $pevaction=new actions();
                
                switch ($request->voidtype) {
                    case 'Void':
                        $ac='Void';
                        $prstatus='Void';
                        $status=4;
                        break;
                    case 'Pending':
                        $ac='Back To pending';
                        $prstatus='Pending';
                        $status=1;
                    break; 
                        
                    case 'Draft':
                        $ac='Back To Draft';
                        $prstatus='Draft';
                        $status=0;
                    break; 
                    case 'Verify':
                        $poid=Paymentrequest::where('id',$request->povoidid)->first()->poid;
                        $record = Paymentrequest::find($request->povoidid);  // Find the specific record
                        $latestRecord = Paymentrequest::where([['poid',$poid],['status','<=',3]])->latest()->first();  // Get the latest record
                        if ($record && $latestRecord && $record->id == $latestRecord->id) {  // This record is the latest
                                $ac='Back To Verify';
                                $prstatus='Verify';
                                $status=2;
                            } else {  // This record is not the latest
                                return Response::json([
                                    'success' => 300,
                                ]);
                            }
                        $ac='Back To Verify';
                        $prstatus='Verify';
                        $status=2;
                    break; 
                    default:
                            $ac='Rejected';
                            $prstatus='Rejected';
                            $status=5;
                        break;
                }
                
                try {
                    $pev=Paymentrequest::find($request->povoidid);
                    $pr=Paymentrequest::updateOrCreate(['id' =>$request->povoidid], [
                        'status' =>  $status,
                        'oldstatus' =>$oldstatus,
                        'isreviewed'=>0
                    ]);
                    $pevaction->action=$ac;
                    $pevaction->status=$prstatus;
                    $pevaction->user_id=Auth()->user()->id;
                    $pevaction->pagename='paymentrequest';
                    $pevaction->time=$day;
                    $pevaction->reason=$request->Reason;
                    $pev->actions()->save($pevaction);
                    $actions=actions::join('users','actions.user_id','=','users.id')
                        ->where([['pageid',$request->povoidid],['actions.pagename','paymentrequest']])
                        ->orderBy('actions.id','DESC')
                        ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
                    return Response::json([
                        'success' => 200,
                        'actions' => $actions,
                    ]);
                } catch (\Throwable $th) {
                    return Response::json(['dberrors' =>  $th->getMessage()]);
                }
            }
            if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
    }
    function checkdirectexist($supplier){

            $dataexist=Paymentrequest::where([['reference','Direct'],['supplier',$supplier],['status','<',3]])->exists();
            return Response::json([
                'success' =>200,
                'dataexist'=>$dataexist,
            ]);
    }

    public function calcRemAmount(Request $request){
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $status=["Confirmed"];
        $commodity=$_POST['commodity']; 
        $grade=$_POST['grade']; 
        $prtype=$_POST['prtype']; 
        $cropyear=$_POST['cropyear']; 
        $uomval=$_POST['uomval']; 
        $poId=$_POST['poId']; 
        $poDetId=$_POST['poDetId']; 
        $recId=0;
        $commodity = !empty($commodity) ? $commodity : 0;
        $grade = !empty($grade) ? $grade : 0;
        $prtype = !empty($prtype) ? $prtype : 0;
        $cropyear = !empty($cropyear) ? $cropyear : 0;
        $uomval = !empty($uomval) ? $uomval : 0;
        $poId = !empty($poId) ? $poId : 0;
        $poDetId = !empty($poDetId) ? $poDetId : 0;
        $recId = !empty($recId) ? $recId : 0;
        $purdetaildata=purchaseOrderDetails::Join('purchaseorders','purchaseordersdetails.purchaseorder_id','purchaseorders.id')
                                            ->join('uoms','purchaseordersdetails.uom','uoms.id')
                                            ->where('purchaseordersdetails.id',$poDetId)
                                            ->get(['purchaseordersdetails.*','uoms.id as uomid','uoms.bagweight']);

            $recdetaildata=receivingdetail::join('receivings','receivingdetails.HeaderId','receivings.id')
                    ->where('receivings.PoId',$poId)
                    ->where('receivingdetails.CommodityId',$commodity)
                    ->where('receivingdetails.PoDetId',$poDetId)
                    ->whereIn('receivings.Status',$status)
                    ->get(['receivingdetails.*',DB::raw('COALESCE(SUM(receivingdetails.NumOfBag),0) AS NumOfBag'),DB::raw('COALESCE(SUM(receivingdetails.NetKg),0) AS NetKg'),
                    DB::raw('COALESCE(SUM(receivingdetails.TotalKg),0) AS TotalKg'),DB::raw('COALESCE(SUM(receivingdetails.Feresula),0) AS Feresula')]);

        return Response::json([
                    'success' =>200,
                    'purdetaildata'=>$purdetaildata,'recdetaildata'=>$recdetaildata
                ]);
    }
    
    public function getpaymentreference($id,$suplier,$paymentreference){
            $piid=[];
            $grnarray=[];
            $pidetid=[];
            $grvpiid=[];
            $grvpidetid=[];
            $pidetidrecieved=[];
            $podetiailid=[];
            $porecieveid=[];
            $poexist=false;
            $piidreciveid=[];
            $piidreciveidarray=[];
            $grvintArray=0;
            $recieveid=[];
            $purchaseinvoicexist=0;
            $intArray=0;
            $pinvoicexist=0;
            $paidamount=0;
            $remainamount='';
            $ponetpay=0;
            $totalamount=0;
            $istaxble=0;
            $logic=0;
            $latestrecordid=0;
            $sumofrecieved=0;
            $sumofpo=0;
            $isgrvexist=false;
            $istaxble=PurchaseOrder::where('id',$id)->first()->istaxable;
            $dataexist=Paymentrequest::where('poid',$id)->exists();
            $pinvoicexist=PurchaseInvoice::where('poid',$id)->exists();
            $pocount=purchaseOrderDetails::where('purchaseorder_id',$id)->count();
            $recieve=receiving::where('PoId',$id)->get();
            $fullypaidexist=Paymentrequest::where([['poid',$id],['status',3],['paymentstatus','Fully Paid']])->exists();
            switch ($fullypaidexist) {
                case true:
                    $lastRecord =Paymentrequest::where([['poid',$id],['status',3],['paymentstatus','Fully Paid']])->latest()->first();
                        if ($id == $lastRecord->poid) {
                            $islatest=1;
                            $logic=1;
                            $latestrecordid=$lastRecord->id;
                            $paidamount=Paymentrequest::where([['poid',$id],['id','>',$latestrecordid],['status',3]])->sum('Amount');
                        } 
                        else{
                            $islatest=0;
                            $logic=2;
                            $paidamount=Paymentrequest::where([['poid',$id],['status',3]])->sum('Amount');
                        }
                    break;
                
                default:
                        $logic=3;
                    $paidamount=Paymentrequest::where([['poid',$id],['status',3]])->sum('Amount');
                    break;
            }
            foreach($recieve as $st){
                    $recieveid[]=$st->id;
                }
            $recievcount=receivingdetail::whereIn('HeaderId',$recieveid)->count();
            switch ($dataexist) {
                case true:
                        $pi=Paymentrequest::where('poid',$id)->get();
                        foreach($pi as $st){
                            $piid[]=$st->id;
                        }
                        $pidetails=Paymentrequestdetails::whereIn('paymentrequestid',$piid)->get();
                        foreach($pidetails as $st){
                            $pidetid[]=$st->commodity;
                            $grnarray[]=$st->grn;
                        }
                        $intArray =  implode(', ', $pidetid);
                    break;
                        
                default:
                    
                    break;
            }
            switch ($paymentreference) {
                case 'PO':
                        $totalamount=PurchaseOrder::where('id',$id)->first()->netpay;
                        $recievexist =receiving::where([['PoId',$id],['Status','Confirmed']])->get();
                        switch ($recievexist) {
                            case true:
                                $pirecieve=receiving::where('poid',$id)->get();
                                    foreach($pirecieve as $st){
                                        $piidreciveid[]=$st->id;
                                    }
                                $sumofrecieved=receivingdetail::whereIn('HeaderId',$piidreciveid)->sum('TotalKg');
                                $pidetails=receivingdetail::whereIn('HeaderId',$piidreciveid)->get();
                                    foreach($pidetails as $st){
                                        $pidetidrecieved[]=$st->CommodityId;
                                        $porecieveid[]=$st->PoDetId;
                                    }
                                    $sumofpo=purchaseOrderDetails::where('purchaseorder_id',$id)->sum('totalkg');
                                    $podetails=purchaseOrderDetails::where('purchaseorder_id',$id)->get();
                                    foreach($podetails as $st){
                                        $podetiailid[]=$st->id;
                                    }
                                    $porecieveid = array_unique($porecieveid);
                                    $porecieveid = array_map('intval', $porecieveid);
                                    // if (count($podetiailid) === count($porecieveid)) {
                                    //         $poexist=false;
                                    // } else {
                                    //         $poexist=true;
                                    // }
                                    if($sumofrecieved>=$sumofpo){
                                            $poexist=false;
                                        } else{
                                            $poexist=true;
                                        }
                                    $grn=purchaseOrderDetails::join('woredas','purchaseordersdetails.itemid','woredas.id')
                                        ->join('zones','woredas.zone_id','zones.id')
                                        ->join('regions','zones.Rgn_Id','regions.id')
                                        ->join('uoms','purchaseordersdetails.uom','uoms.id')
                                        ->orderby('purchaseordersdetails.itemid','ASC')
                                        ->where('purchaseordersdetails.purchaseorder_id',$id)
                                        // ->whereNotIn('itemid',$pidetidrecieved)
                                        ->get([ 'purchaseordersdetails.id',DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                                'purchaseordersdetails.itemid as CommodityId',
                                                'purchaseordersdetails.cropyear as CropYear','purchaseordersdetails.proccesstype as ProcessType',
                                                'purchaseordersdetails.qty as NumOfBag','purchaseordersdetails.totalKg as TotalKg','purchaseordersdetails.feresula as Feresula','purchaseordersdetails.price as Price',
                                                'purchaseordersdetails.Total AS TotalPrice','purchaseordersdetails.status','purchaseordersdetails.rank',
                                                'purchaseordersdetails.grade as Grade','purchaseordersdetails.ton','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                                ]);
                                break;
                            
                            default:
                                                $grn=purchaseOrderDetails::join('woredas','purchaseordersdetails.itemid','woredas.id')
                                                ->join('zones','woredas.zone_id','zones.id')
                                                ->join('regions','zones.Rgn_Id','regions.id')
                                                ->join('uoms','purchaseordersdetails.uom','uoms.id')
                                                ->orderby('purchaseordersdetails.itemid','ASC')
                                                ->where('purchaseordersdetails.purchaseorder_id',$id)
                                                ->whereNotIn('itemid',$pidetid)
                                                ->get([ 'purchaseordersdetails.id',DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                                        'purchaseordersdetails.itemid as CommodityId',
                                                        'purchaseordersdetails.cropyear as CropYear','purchaseordersdetails.proccesstype as ProcessType',
                                                        'purchaseordersdetails.qty as NumOfBag','purchaseordersdetails.totalKg as TotalKg','purchaseordersdetails.feresula as Feresula','purchaseordersdetails.price as Price',
                                                        'purchaseordersdetails.Total AS TotalPrice','purchaseordersdetails.status','purchaseordersdetails.rank',
                                                        'purchaseordersdetails.grade as Grade','purchaseordersdetails.ton','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                                        ]);
                                break;
                        }
                        
                    break;
                case 'GRV': 
                        $piid=[];
                        $pidetid=[];
                        $grn=[];
                        $purchaseinvoicexist=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->exists();
                            switch ($purchaseinvoicexist) {
                                case true:
                                            $logic=1;
                                            $aa=[0,1];
                                            $pinvoice=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->get();
                                            foreach($pinvoice as $st){
                                                        $piidreciveid[]=$st->id;
                                                    }
                                            $pivdetailid=PurchaseInvoiceDetails::whereIn('purchaseinvoice_id',$piidreciveid)->get();
                                            foreach($pivdetailid as $st){
                                                        $piidreciveidarray[]=$st->reciveid;
                                                    }
                                            $pi=receiving::where([['PoId',$id],['Status','Confirmed']])->get();
                                                    foreach($pi as $st){
                                                        $piid[]=$st->id;
                                                    }
                                            $isgrvexist= receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->exists();
                                            switch ($isgrvexist) {
                                                case true:
                                                        $aa=[0,1];
                                                        $logic=8;
                                                        $pidetails=receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->get(); 
                                                        foreach($pidetails as $st){
                                                                $pidetid[]=$st->id;
                                                            }
                                                        
                                                        $intArray =  implode(',', $pidetid);

                                                        $grn=DB::select('SELECT receivings.id as recid,receivings.DocumentNumber,receivingdetails.id as recidetid,receivingdetails.BagWeight as bagweight,receivingdetails.CommodityId,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,
                                                        receivingdetails.Grade,receivingdetails.ProcessType, receivingdetails.CropYear,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as amount,receivingdetails.NumOfBag,receivingdetails.TotalKg,
                                                        receivingdetails.TotalKg,receivingdetails.NetKg,receivingdetails.Feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear
                                                        AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType AND purchaseordersdetails.grade=receivingdetails.Grade) AS Price,
                                                        (ROUND(@price*receivingdetails.Feresula,2)) AS TotalPrice FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id 
                                                        left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.HeaderId IN ('.$intArray.') AND receivingdetails.HeaderId 
                                                        IN(SELECT receivings.id FROM receivings WHERE receivings.Status="Confirmed" AND receivings.PoId='.$id.')');
                                                    break;
                                                
                                                default:
                                                        $logic=9;
                                                        $grn=[];
                                                    break;
                                            }
                                    break;
                                default:
                                    $aa=[0,1];
                                    $logic=2;
                                    
                                    $pi=receiving::where([['PoId',$id],['Status','Confirmed']])->get();
                                            foreach($pi as $st){
                                                $piid[]=$st->id;
                                            }
                                            $isgrvexist= receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->exists();
                                            switch ($isgrvexist) {
                                                    case true:
                                                            $pidetails=receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->get(); 
                                                                    foreach($pidetails as $st){
                                                                            $pidetid[]=$st->id;
                                                                        }
                                                                    
                                                                    $intArray =  implode(',', $pidetid);
                                                    break;
                                                    
                                                    default: 
                                                        $intArray=0;
                                                    break;
                                                    }
                                                    
                                                    $grn=DB::select('SELECT receivings.id as recid,receivings.DocumentNumber,receivingdetails.id as recidetid,receivingdetails.BagWeight as bagweight,receivingdetails.CommodityId,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,
                                                        receivingdetails.Grade,receivingdetails.ProcessType, receivingdetails.CropYear,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as amount,receivingdetails.NumOfBag,receivingdetails.TotalKg,
                                                        receivingdetails.TotalKg,receivingdetails.NetKg,receivingdetails.Feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear 
                                                        AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType AND purchaseordersdetails.grade=receivingdetails.Grade ) AS Price,(ROUND(@price*receivingdetails.Feresula,2)) AS TotalPrice FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id 
                                                        left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.HeaderId IN ('.$intArray.') AND receivingdetails.HeaderId 
                                                        IN(SELECT receivings.id FROM receivings WHERE receivings.Status="Confirmed" AND receivings.PoId='.$id.')');
                                    break;
                            }

                break;
                case 'PI': 
                        $purchaseinvoicexist=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->exists();
                        switch ($purchaseinvoicexist) {
                            case true:
                                    // $paidamount=Paymentrequest::where([['poid',$id],['status',3]])->sum('Amount');

                                        $piid=[];
                                        $pi=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->get();
                                        foreach($pi as $st){
                                            $piid[]=$st->id;
                                        }
                                        $grn= PurchaseInvoiceDetails::join('woredas','purchaseinvoicedetails.commodity','woredas.id')
                                            ->join('zones','woredas.zone_id','zones.id')
                                            ->join('regions','zones.Rgn_Id','regions.id')
                                            ->join('uoms','purchaseinvoicedetails.uom','uoms.id')
                                            ->join('receivings','purchaseinvoicedetails.grn','receivings.id')
                                            ->join('purchaseinvoices','purchaseinvoicedetails.purchaseinvoice_id','purchaseinvoices.id')
                                            ->orderby('purchaseinvoicedetails.grn','ASC')
                                            ->whereIn('purchaseinvoicedetails.purchaseinvoice_id',$piid)
                                            ->get(['purchaseinvoices.id as pid','purchaseinvoices.docno',DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                                        'purchaseinvoicedetails.commodity as CommodityId','purchaseinvoicedetails.reciveid as recidetid',
                                                        'purchaseinvoicedetails.grade as Grade','purchaseinvoicedetails.proccesstype as ProcessType','purchaseinvoicedetails.cropyear as CropYear',
                                                        'purchaseinvoicedetails.nofbag as NumOfBag','purchaseinvoicedetails.netkg as TotalKg','purchaseinvoicedetails.netkg as NetKg',
                                                        'purchaseinvoicedetails.ton','purchaseinvoicedetails.price as Price','purchaseinvoicedetails.total as TotalPrice','purchaseinvoicedetails.id',
                                                        'purchaseinvoicedetails.feresula as Feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount as amount','uoms.bagweight','receivings.id as recid','receivings.DocumentNumber'
                                                    ]);
                                break;
                            
                            default:
                                $grn=-1;                   
                                break;
                        }
                        
                    break;
                default:
                    
                    break;
            }

        return Response::json([
                'success' =>200,
                'dataexist'=>$dataexist,
                'pinvoicexist'=>$pinvoicexist,
                'isgrvexist'=>$isgrvexist,
                'poexist'=>$poexist,
                'logic'=>$logic,
                'sumofrecieved'=>$sumofrecieved,
                'sumofpo'=>$sumofpo,
                'fullypaidexist'=>$fullypaidexist,
                'purchaseinvoicexist'=>$purchaseinvoicexist,
                'piid'=>$piid,
                'piidreciveid'=>$piidreciveid,
                'piidreciveidarray'=>$piidreciveidarray,
                'pidetid'=>$pidetid,
                'podetiailid'=>$podetiailid,
                'porecieveid'=>$porecieveid,
                'grvpiid'=>$grvpiid,
                'grvpidetid'=>$grvpidetid,
                'grvintArray'=>$grvintArray,
                'recieveid'=>$recieveid,
                'grnarray'=>$grnarray,
                'intArray'=>$intArray,
                'pocount'=>$pocount,
                'recievcount'=>$recievcount,
                'totalamount'=>$totalamount,
                'paidamount'=>$paidamount,
                'remainamount'=>$remainamount,
                'istaxble'=>$istaxble,
                'grn'=>$grn,
        ]);
    }

    public function papoinfo($id,$suplier){
            $storename='';
            $supplier='';
            $paidamount=0;
            $paidamountbypo=0;
            $remainamount=0;
            $ponetpay=0;
            $latestrecordid=0;
            $totalamount=0;
            $totalofprefinance=0;
            $fullypaidexist='-1';
            $islatest='-1';
            $piid=[];
            $grnarray=[];
            $pidetid=[];
            $payrequest=[];
            $grvpidetid=[];
            $grvintArray=0;
            $recieveid=[];
            $intArray=0;
            $logic=0;
            $grn=[];
            $isgrvexist=0;
            $recievedeatialexist=0;
            $podetiailid=[];
            $porecieveid=[];
            $poexist=false;
            $isrecievexist=false;
            $sumofrecieved=0;
            $sumofpo=0;
            $peid=PurchaseOrder::where('id',$id)->first()->purchasevaulation_id;
            $purchaseordertype=PurchaseOrder::where('id',$id)->first()->purchaseordertype;
            $type=Purchasevaulation::where('id',$peid)->first()->type;
            $pedocno=Purchasevaulation::where('id',$peid)->first()->documentumber;
            $po=PurchaseOrder::where('id',$id)->get();
            $storeid=PurchaseOrder::where('id',$id)->first()->store;
            $potype=PurchaseOrder::where('id',$id)->first()->type;
            $customerid=PurchaseOrder::where('id',$id)->first()->customers_id;
            $customer=customer::where('id',$customerid)->get(['Code','Name','TinNumber']);
            $created_at=PurchaseOrder::where('id',$id)->first()->created_at;
            $createdAtInAddisAbaba = Carbon::createFromFormat('Y-m-d H:i:s', $created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $purchaseinvoicexist=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->exists();
            $isprefinancexist=Paymentrequest::where([['supplier',$suplier],['reference','Direct']])->whereNotIn('status',[3,4,5])->exists();
            $existofprefinance=Paymentrequest::where([['supplier',$suplier],['reference','Direct']])->whereNotIn('status',[3,4,5])->exists();
            $fullypaidexist=Paymentrequest::where([['poid',$id],['status',3],['paymentstatus','Fully Paid']])->exists();
            $existonprogress=Paymentrequest::where('poid',$id)->whereNotIn('status',[3,4,5])->exists();
            switch ($fullypaidexist) {
                case true:
                        $lastRecord =Paymentrequest::where([['poid',$id],['status',3],['paymentstatus','Fully Paid']])->latest()->first();
                        if ($id == $lastRecord->poid) {
                            $islatest=1;
                            $latestrecordid=$lastRecord->id;
                            $paidamount=Paymentrequest::where([['poid',$id],['id','>',$latestrecordid],['status',3]])->sum('Amount');
                        } 
                        else{
                            $islatest=0;
                            $paidamount=Paymentrequest::where([['poid',$id],['status',3]])->sum('Amount');
                        }
                    break;
                
                default:
                        $paidamount=Paymentrequest::where([['poid',$id],['status',3]])->sum('Amount');
                    break;
            }

            switch ($purchaseinvoicexist) {
                        case true:
                                $logic=1;
                                $piid=[];
                                $payrequest=[];
                                $payrequestdetailid=[];
                                $pi=PurchaseInvoice::where([['poid',$id],['paidstatus','Partial'],['status',3]])->get();
                                foreach($pi as $st){
                                    $piid[]=$st->id;
                                }
                                    $pi=Paymentrequest::where('poid',$id)->get();
                                            foreach($pi as $st){
                                                $payrequest[]=$st->id;
                                            }
                                    $pidetails=Paymentrequestdetails::where('status','Fully Paid')->whereIn('paymentrequestid',$payrequest)->get();
                                        foreach($pidetails as $st){
                                            $pidetid[]=$st->reciveid;
                                        }
                                $grn= PurchaseInvoiceDetails::join('woredas','purchaseinvoicedetails.commodity','woredas.id')
                                    ->join('purchaseinvoices','purchaseinvoicedetails.purchaseinvoice_id','purchaseinvoices.id')
                                    ->join('zones','woredas.zone_id','zones.id')
                                    ->join('regions','zones.Rgn_Id','regions.id')
                                    ->join('uoms','purchaseinvoicedetails.uom','uoms.id')
                                    ->join('receivings','purchaseinvoicedetails.grn','receivings.id')
                                    ->orderby('purchaseinvoicedetails.grn','ASC')
                                    ->whereIn('purchaseinvoicedetails.purchaseinvoice_id',$piid)
                                    ->whereNotIn('purchaseinvoicedetails.reciveid',$payrequestdetailid)
                                    ->get([ 'purchaseinvoices.id as pid','purchaseinvoices.docno' ,DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                                'purchaseinvoicedetails.commodity as CommodityId','purchaseinvoicedetails.reciveid as recidetid',
                                                'purchaseinvoicedetails.grade as Grade','purchaseinvoicedetails.proccesstype as ProcessType','purchaseinvoicedetails.cropyear as CropYear',
                                                'purchaseinvoicedetails.nofbag as NumOfBag','purchaseinvoicedetails.totalkg as TotalKg','purchaseinvoicedetails.netkg as NetKg','purchaseinvoicedetails.bagwieght as BagWeight',
                                                'purchaseinvoicedetails.ton','purchaseinvoicedetails.price as Price','purchaseinvoicedetails.total as TotalPrice','purchaseinvoicedetails.id',
                                                'purchaseinvoicedetails.feresula as Feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount as amount','uoms.bagweight','receivings.id as recid','receivings.DocumentNumber'
                                            ]);
                            break;
                        
                        default:  
                                //check for if grv is exist or not;
                                $logic=2;
                                $aa=[0,1];
                                $pi=receiving::where([['PoId',$id],['Status','Confirmed']])->get();
                                        foreach($pi as $st){
                                            $piid[]=$st->id;
                                        }
                                // $isgrvexist= receivingdetail::whereIn('HeaderId',$piid)->whereIn('invoicestatus',$aa)->exists();
                                $isgrvexist= receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->exists();
                                switch ($isgrvexist) {
                                    case true:
                                            $logic=3;
                                                $pidetails=receiving::whereIn('id',$piid)->whereIn('InvoiceStatus',$aa)->get(); 
                                                        foreach($pidetails as $st){
                                                                $pidetid[]=$st->id;
                                                            }
                                                        
                                                        $intArray =  implode(',', $pidetid);
                                                    $grn=DB::select('SELECT receivings.id as recid,receivings.DocumentNumber,receivingdetails.id as recidetid,receivingdetails.CommodityId,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,
                                                            receivingdetails.Grade,receivingdetails.ProcessType, receivingdetails.CropYear,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as amount,receivingdetails.NumOfBag,receivingdetails.TotalKg,
                                                            receivingdetails.BagWeight as BagWeight,receivingdetails.NetKg,receivingdetails.Feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear 
                                                            AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType AND receivingdetails.PoDetId=purchaseordersdetails.id) AS Price,(ROUND(@price*receivingdetails.Feresula,2)) AS TotalPrice FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id 
                                                            left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.HeaderId IN ('.$intArray.') AND receivingdetails.HeaderId 
                                                            IN(SELECT receivings.id FROM receivings WHERE receivings.Status="Confirmed" AND receivings.PoId='.$id.')');
                                        break;
                                            
                                    default:
                                        # now we going to check purchase orders
                                        //$grn=-3;
                                        $logic=4;
                                        $grn=[];
                                            $isrecievexist =receiving::where([['PoId',$id],['Status','Confirmed']])->exists();
                                            $totalamount=PurchaseOrder::where('id',$id)->first()->netpay;
                                            switch ($isrecievexist) {
                                                case true:
                                                        $pirecieve=receiving::where('PoId',$id)->get();
                                                        foreach($pirecieve as $st){
                                                            $piidreciveid[]=$st->id;
                                                        }
                                                    $sumofrecieved=receivingdetail::whereIn('HeaderId',$piidreciveid)->sum('TotalKg');
                                                    $pidetails=receivingdetail::whereIn('HeaderId',$piidreciveid)->get();
                                                        foreach($pidetails as $st){
                                                            $pidetidrecieved[]=$st->CommodityId;
                                                            $porecieveid[]=$st->PoDetId;
                                                        }
                                                        $sumofpo=purchaseOrderDetails::where('purchaseorder_id',$id)->sum('totalkg');
                                                        $podetails=purchaseOrderDetails::where('purchaseorder_id',$id)->get();
                                                        foreach($podetails as $st){
                                                            $podetiailid[]=$st->id;
                                                        }
                                                        $porecieveid = array_unique($porecieveid);
                                                        $porecieveid = array_map('intval', $porecieveid);
                                                        
                                                        if($sumofrecieved>=$sumofpo){
                                                            $poexist=false;
                                                        } else{
                                                            $poexist=true;
                                                        }
                                                    break;
                                                
                                                default:
                                                    $poexist=true;
                                                    break;
                                            }
                                        break;
                                }
                                
                            break;
                    }

            switch ($potype) {
                case 'Direct':
                case 'PE':
                    $exist=store::where('id',$storeid)->exists();
                    switch ($exist) {
                        case true:
                            $storename=store::where('id',$storeid)->first()->Name;
                            break;
                        
                        default:
                            # code...
                            break;
                    }
                    
                    break;
                
                default:
                $supplier=Purchasevaulation::join('pesuplliers','purchasevaulations.id','=','pesuplliers.purchasevaulation_id')
                    ->join('customers','pesuplliers.customers_id','=','customers.id')
                    ->orderby('pesuplliers.row_number','ASC')
                    ->where('pesuplliers.purchasevaulation_id',$peid)
                    ->get(['pesuplliers.id','pesuplliers.purchasevaulation_id as peid','pesuplliers.docno','pesuplliers.customers_id as customerid',
                                    'customers.Name','customers.Code','customers.TinNumber','pesuplliers.phone','pesuplliers.recievedate','pesuplliers.status',
                                    'pesuplliers.orderdate','pesuplliers.deliverydate'
                                ]);
                    break;
            }
            
            $remainamount=$totalamount-$paidamount;
            
            return Response::json([
                'success' =>200,
                'purchaseordertype'=>$purchaseordertype,
                'pedocno'=>$pedocno,
                'logic'=>$logic,
                'existonprogress'=>$existonprogress,
                'isgrvexist'=>$isgrvexist,
                'poexist'=>$poexist,
                'sumofrecieved'=>$sumofrecieved,
                'sumofpo'=>$sumofpo,
                'isrecievexist'=>$isrecievexist,
                'podetiailid'=>$podetiailid,
                'porecieveid'=>$porecieveid,
                'latestrecordid'=>$latestrecordid,
                'piid'=>$piid,
                'pidetid'=>$pidetid,
                'payrequest'=>$payrequest,
                'intArray'=>$intArray,
                'recieveid'=>$recieveid,
                'grnarray'=>$grnarray,
                'createdAtInAddisAbaba'=>$createdAtInAddisAbaba,
                'purchaseinvoicexist'=>$purchaseinvoicexist,
                'islatest'=>$islatest,
                'fullypaidexist'=>$fullypaidexist,
                'totalamount'=>$totalamount,
                'paidamount'=>$paidamount,
                'remainamount'=>$remainamount,
                'po'=>$po,
                'supplier'=>$supplier,
                'storename'=>$storename,
                'type'=>$type,
                'peid'=>$peid,
                'customer'=>$customer,
                'grn'=>$grn,
        ]);
    }
    public function getgoodpurchaseorder($id){
                    $comiditylist=purchaseOrderDetails::join('regitems','purchaseordersdetails.itemid','regitems.id')
                            ->join('uoms','purchaseordersdetails.uom','uoms.id')
                            ->orderby('purchaseordersdetails.itemid','ASC')
                            ->where('purchaseordersdetails.purchaseorder_id',$id)
                            ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                    'regitems.id as itemid','regitems.Code','regitems.Name','regitems.SKUNumber','purchaseordersdetails.itemid as goodid','purchaseordersdetails.id as pdetailid',
                                    'purchaseordersdetails.uom','purchaseordersdetails.qty','purchaseordersdetails.price', 'purchaseordersdetails.Total',
                                    'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                    ]);
        return Response::json([
            'success' =>200,
            'comiditylist'=>$comiditylist,
        ]);
    }
    public function directwithitemsgood($id){
                $comiditylist=Paymentrequestdetails::join('regitems','paymentrequestdetails.commodity','regitems.id')
                        ->join('uoms','paymentrequestdetails.uom','uoms.id')
                        ->orderby('paymentrequestdetails.commodity','ASC')
                        ->where('paymentrequestdetails.paymentrequestid',$id)
                        ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                'paymentrequestdetails.commodity as itemid','regitems.Code','regitems.Name','regitems.SKUNumber',
                                'paymentrequestdetails.uom','paymentrequestdetails.nofbag as qty','paymentrequestdetails.price as price', 'paymentrequestdetails.total as Total',
                                'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                ]);
                                
                        return Response::json([
                                'success' => 200,
                                'comiditylist'=>$comiditylist,
                                ]);
    }
    public function getotalpodetiails($id){
        $exist=Paymentrequest::where('poid',$id)->exists();
        
        switch ($exist) {
            case true:
                    $totalamount=number_format(PurchaseOrder::where('id',$id)->first()->netpay,2);
                break;
            
            default:
                $totalamount=0;
                
                break;
        }
        
        return Response::json([
                                'success' => 200,
                                'totalamount' => $totalamount,
                                ]);
    }
    public function getpaymentrequestgoods($id){
                $comiditylist=Paymentrequestdetails::join('regitems','paymentrequestdetails.commodity','regitems.id')
                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                    ->orderby('paymentrequestdetails.commodity','ASC')
                    ->where('paymentrequestdetails.paymentrequestid',$id)
                    ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                            'regitems.Code','regitems.Name','regitems.SKUNumber','paymentrequestdetails.commodity as goodid',
                            'paymentrequestdetails.uom','paymentrequestdetails.nofbag as qty','paymentrequestdetails.price as price', 'paymentrequestdetails.total as Total',
                            'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                            ]);
                        return datatables()->of($comiditylist)->addIndexColumn()->toJson();
    }
    

    
    public function payrinfo($id)
    {
        $payrninfo=Paymentrequest::join('purchaseorders','paymentrequests.poid','purchaseorders.id')
                                        ->where('paymentrequests.id',$id)->get(['purchaseorders.porderno','paymentrequests.*']);
        $poid=Paymentrequest::where('id',$id)->first()->poid;
        $podata=PurchaseOrder::where('id',$poid)->get(['id','customers_id as supplier','type','purchaseordertype','porderno','istaxable','subtotal','tax','grandtotal','withold','netpay']);
        $exist=Paymentrequestdetails::where([['paymentrequestid',$id],['paymentreference','!=','PO']])->exists();
        $reference=Paymentrequest::where('id',$id)->first()->reference;
        $fullypaidexist=Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->exists();
        $remainamount=0.00;
        $islatest=-1;
        $lgic=0;
        switch ($reference) {
            case 'Direct':
                $paidamount=0;
                $popaidamount=0;
                $previouspaidamount=0;
                break;
            default:
                switch ($fullypaidexist) {
                    case true:
                        $lastRecord =Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->latest()->first();
                        if ($poid == $lastRecord->poid) {
                            $islatest=1;
                            $latestrecordid=$lastRecord->id;
                            $paidamount=Paymentrequest::where([['poid',$poid],['id','>',$latestrecordid],['id','<=',$id],['status',3]])->sum('Amount');
                        } 
                        else{
                            $islatest=0;
                            $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                        }
                        break;
                        
                    default:
                        $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                        break;
                }
                $popaidamount=Paymentrequest::where([['poid',$poid],['paymentreference','PO']])->sum('Amount');
                $previouspaidamount=0;
                break;
            }
                    $paymentreference=Paymentrequest::where('id',$id)->latest()->first()->paymentreference;
                    switch ($paymentreference) {
                        case 'PO':
                            $lgic=1;
                            $totalamount=number_format(PurchaseOrder::where('id',$poid)->first()->netpay,2);
                            break;
                        case 'PI':
                                $lgic=2;
                                $totalamount=number_format(Paymentrequest::where([['id',$id],['paymentreference','PI']])->latest()->first()->netpay,2);
                            break;
                        case 'Direct':
                            $totalamount=0;
                        break;
                        default:
                            $lgic=3;
                            $totalamount=number_format(Paymentrequest::where([['poid',$poid],['paymentreference','GRV']])->latest()->first()->netpay,2);
                            break;
                    }
                    $totalamount = str_replace(',', '', $totalamount);
                    $totalamount = floatval($totalamount);
                    $remainamount=$totalamount-$paidamount;
                    $remainamount=round($remainamount,2);
                    $paidamount=round($paidamount,2);
        $actions=actions::join('users','actions.user_id','=','users.id')
                ->where([['pageid',$id],['actions.pagename','paymentrequest']])
                ->orderBy('actions.id','DESC')
                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);

        $supplier=Paymentrequest::join('customers','paymentrequests.supplier','customers.id')
                                    ->where('paymentrequests.id',$id)
                                    ->get(['customers.Name','customers.TinNumber','customers.Code']);
        return Response::json([
                                'success' => 200,
                                'logic' => $lgic,
                                'exist' => $exist,
                                'islatest' => $islatest,
                                'fullypaidexist' => $fullypaidexist,
                                'totalamount' => $totalamount,
                                'popaidamount'=>$popaidamount,
                                'paidamount'=>$paidamount,
                                'previouspaidamount'=>$previouspaidamount,
                                'remainamount'=>$remainamount,
                                'payrninfo' => $payrninfo,
                                'actions' => $actions,
                                'supplier' => $supplier,
                                'podata' => $podata,
                                
                                ]);
    }
    public function editepaymentrequest($id){
        $payrequest=Paymentrequest::where('id',$id)->get();
        $poid=Paymentrequest::where('id',$id)->first()->poid;
        $supplier=Paymentrequest::where('id',$id)->first()->supplier;
        $grnexist=Paymentrequestdetails::where([['paymentrequestid',$id],['paymentreference','!=','PO']])->exists();
        $reference=Paymentrequest::where('id',$id)->first()->reference;
        $paymentreference=Paymentrequest::where('id',$id)->first()->paymentreference;
        $po=PurchaseOrder::join('customers','purchaseorders.customers_id','customers.id')->where([['customers_id',$supplier],['status',3]])->orderby('purchaseorders.id','desc')->get(['purchaseorders.id','purchaseorders.porderno','customers.Name','customers.TinNumber']);
        $podata=PurchaseOrder::where('id',$poid)->get();
        $purchaseordertype=PurchaseOrder::where('id',$poid)->first()->purchaseordertype;
        $isprefinancexist=Paymentrequest::where('supplier',$supplier)->whereNotIn('status',[3,4,5])->exists();
        $existofprefinance=Paymentrequest::where([['supplier',$supplier],['status',3]])->exists();
        $fullypaidexist=Paymentrequest::where([['poid',$poid],['status',3],['paymentstatus','Fully Paid']])->exists();
        $totalamount=0;
        $totalofprefinance=0;
        switch ($reference) {
            case 'Direct':
                $paidamount=0;
                $previouspaidamount=0;
                break;
            default:
                switch ($fullypaidexist) {
                    case true:
                        $lastRecord =Paymentrequest::where([['poid',$poid],['status',3],['paymentstatus','Fully Paid']])->latest()->first();
                        if ($poid == $lastRecord->poid) {
                            $islatest=1;
                            $latestrecordid=$lastRecord->id;
                            $paidamount=Paymentrequest::where([['poid',$poid],['id','>',$latestrecordid],['status',3]])->sum('Amount');
                        } 
                        else{
                            $islatest=0;
                            $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                        }
                        break;
                    
                    default:
                        $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                        break;
                }
                
                $previouspaidamount=Paymentrequest::where([['poid',$poid],['id','!=',$id]])->sum('Amount');
                $paidamount=round($paidamount,2);
                $previouspaidamount=round($previouspaidamount,2);

                switch ($paymentreference) {
                    case 'PO':
                        $totalamount=number_format(PurchaseOrder::where('id',$poid)->first()->netpay,2);
                        break;
                    case 'PI':
                            $totalamount=number_format(Paymentrequest::where([['poid',$poid],['paymentreference','PI']])->latest()->first()->netpay,2);
                        break;
                    default:
                        $totalamount=number_format(Paymentrequest::where([['poid',$poid],['paymentreference','GRV']])->latest()->first()->netpay,2);
                        break;
                }
                break;
        }
        
        switch ($grnexist) {
            case true: 
                $ponetpay=Paymentrequest::where('id',$id)->first()->netpay;
                $totalamount = str_replace(',', '', $totalamount);
                $totalamount = floatval($totalamount);
                $paidamount=$totalofprefinance+$paidamount;
                $paidamount=round($paidamount,2);
                $remainamount=$totalamount-$paidamount;
                $remainamount=round($remainamount,2);
                $comiditylist=Paymentrequestdetails::join('woredas','paymentrequestdetails.commodity','woredas.id')
                    ->join('receivings','paymentrequestdetails.grn','receivings.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                    ->join('purchaseinvoices','paymentrequestdetails.piv','purchaseinvoices.id')
                    ->orderby('paymentrequestdetails.commodity','ASC')
                    ->where('paymentrequestdetails.paymentrequestid',$id)
                    ->get([ 'purchaseinvoices.id as pid','purchaseinvoices.docno','receivings.id as recid','receivings.DocumentNumber','paymentrequestdetails.recieveid as recidetid',
                            'paymentrequestdetails.commodity as CommodityId',DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                            'paymentrequestdetails.grade as Grade','paymentrequestdetails.proccesstype as ProcessType',
                            'paymentrequestdetails.cropyear as CropYear','uoms.id as uomid','uoms.Name as uomname','uoms.uomamount as amount','paymentrequestdetails.bagwieght as BagWeight',
                            'paymentrequestdetails.nofbag as NumOfBag','paymentrequestdetails.totalkg as TotalKg','paymentrequestdetails.netkg as NetKg',
                            'paymentrequestdetails.feresula as Feresula',
                            'paymentrequestdetails.price as Price',
                            'paymentrequestdetails.total as TotalPrice','paymentrequestdetails.id',
                            'paymentrequestdetails.ton',
                            ]);
                break;
            default:
                $ponetpay=PurchaseOrder::where('id',$poid)->first()->netpay;
                $totalamount = str_replace(',', '', $totalamount);
                $totalamount = floatval($totalamount);
                $remainamount=$totalamount-$paidamount;
                $remainamount=round($remainamount,2);
                $comiditylist=0;
                break;
        }
        return Response::json([
                        'success' => 200,
                        'grnexist'=>$grnexist,
                        'isprefinancexist'=>$isprefinancexist,
                        'existofprefinance'=>$existofprefinance,
                        'totalamount'=>$totalamount,
                        'paidamount'=>$paidamount,
                        'previouspaidamount'=>$previouspaidamount,
                        'remainamount'=>$remainamount,
                        'po' => $po,
                        'payrequest' => $payrequest,
                        'podata' => $podata,
                        'comiditylist' => $comiditylist,
                    ]);
    }

    public function paymentrequestattachemnt($id){
                $porderno=Paymentrequest::where('id',$id)->first()->porderno;
                $customerid=Paymentrequest::where('id',$id)->first()->supplier;
                $settingsval = DB::table('settings')->latest()->first();
                $due_date=Carbon::now();
                $totalprice=Paymentrequest::find($id);
                $count=0;
                $pototalprice=0;
                $compInfo=companyinfo::find(1);
                $customer=customer::find($customerid);
                $watermark='Payment Request';
                $updated_at = Carbon::createFromFormat('Y-m-d H:i:s', $totalprice->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userid=actions::where('pageid',$id)->latest()->first()->user_id;
                $username=User::where('id',$userid)->first()->FullName;
                $poid=Paymentrequest::where('id',$id)->first()->poid;
                $podoc=PurchaseOrder::where('id',$poid)->first()->porderno;
                $purchaseordertype=PurchaseOrder::where('id',$poid)->first()->purchaseordertype;
                $reference=Paymentrequest::where('id',$id)->first()->reference;
                $preparedbyid=actions::where([['pagename','paymentrequest'],['status','Draft'],['pageid',$id]])->latest()->first()->user_id;
                $preparedby=User::where('id',$preparedbyid)->first()->FullName;
                $verifybyid=actions::where([['pagename','paymentrequest'],['status','Verify'],['pageid',$id]])->latest()->first()->user_id;
                $verifyby=User::where('id',$verifybyid)->first()->FullName;
                $aprovebyid=actions::where([['pagename','paymentrequest'],['status','Approve'],['pageid',$id]])->latest()->first()->user_id;
                $aproveby=User::where('id',$aprovebyid)->first()->FullName;
                $reviewebyid=actions::where([['pagename','paymentrequest'],['status','Reviewed'],['pageid',$id]])->latest()->first()->user_id;
                $revieweby=User::where('id',$reviewebyid)->first()->FullName;
                switch ($reference) {
                    case 'PO':
                        $paidamount=Paymentrequest::where([['poid',$poid],['status',3]])->sum('Amount');
                        $paymentreference=Paymentrequest::where('id',$id)->first()->paymentreference;
                        switch ($paymentreference) {
                            case 'GRV':
                            case 'PI':
                                $netpay=Paymentrequest::where('id',$id)->first()->netpay;
                                $comiditylist=Paymentrequestdetails::join('woredas','paymentrequestdetails.commodity','woredas.id')
                                    ->join('receivings','paymentrequestdetails.grn','receivings.id')
                                    ->join('zones','woredas.zone_id','zones.id')
                                    ->join('regions','zones.Rgn_Id','regions.id')
                                    ->join('uoms','paymentrequestdetails.uom','uoms.id')
                                    ->join('purchaseinvoices','paymentrequestdetails.piv','purchaseinvoices.id')
                                    ->orderby('paymentrequestdetails.commodity','ASC')
                                    ->where('paymentrequestdetails.paymentrequestid',$id)
                                    ->get([ 'receivings.id as recid','receivings.DocumentNumber','purchaseinvoices.docno as pidocno','paymentrequestdetails.commodity as CommodityId',
                                            DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                            'paymentrequestdetails.grade as Grade','paymentrequestdetails.proccesstype as ProcessType',
                                            'paymentrequestdetails.cropyear as CropYear','uoms.id as uomid','uoms.Name as uomname','uoms.uomamount as amount',
                                            'paymentrequestdetails.nofbag as NumOfBag','paymentrequestdetails.totalkg as TotalKg','paymentrequestdetails.netkg as NetKg',
                                            'paymentrequestdetails.feresula as Feresula',
                                            'paymentrequestdetails.price as Price',
                                            'paymentrequestdetails.total as TotalPrice','paymentrequestdetails.id',
                                            'paymentrequestdetails.ton',
                                            ]);
                                break;
                            
                            default:
                                        $pototalprice=PurchaseOrder::find($poid);
                                        $netpay=PurchaseOrder::where('id',$poid)->first()->netpay;
                                        switch ($purchaseordertype) {
                                            case 'Goods':
                                                    $comiditylist=Paymentrequestdetails::join('regitems','paymentrequestdetails.commodity','regitems.id')
                                                            ->join('uoms','paymentrequestdetails.uom','uoms.id')
                                                            ->orderby('paymentrequestdetails.commodity','ASC')
                                                            ->where('paymentrequestdetails.paymentrequestid',$id)
                                                            ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                                                    'regitems.Code','regitems.Name','regitems.SKUNumber','paymentrequestdetails.commodity as goodid',
                                                                    'paymentrequestdetails.uom','paymentrequestdetails.nofbag as qty','paymentrequestdetails.price as price', 'paymentrequestdetails.total as Total',
                                                                    'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                                                    ]);
                                                break;
                                            
                                            default:
                                                    $comiditylist=Paymentrequestdetails::leftjoin('woredas','paymentrequestdetails.commodity','woredas.id')
                                                    ->leftjoin('zones','woredas.zone_id','zones.id')
                                                    ->leftjoin('regions','zones.Rgn_Id','regions.id')
                                                    ->leftjoin('uoms','paymentrequestdetails.uom','uoms.id')
                                                    ->orderby('paymentrequestdetails.commodity','ASC')
                                                    ->where('paymentrequestdetails.paymentrequestid',$id)
                                                    ->get([ 'paymentrequestdetails.commodity as CommodityId',
                                                            DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS Origin'),
                                                            'paymentrequestdetails.grade as Grade','paymentrequestdetails.proccesstype as ProcessType',
                                                            'paymentrequestdetails.cropyear as CropYear','uoms.id as uomid','uoms.Name as uomname','uoms.uomamount as amount',
                                                            'paymentrequestdetails.nofbag as NumOfBag','paymentrequestdetails.totalkg as TotalKg','paymentrequestdetails.netkg as NetKg',
                                                            'paymentrequestdetails.feresula as Feresula',
                                                            'paymentrequestdetails.price as Price',
                                                            'paymentrequestdetails.total as TotalPrice','paymentrequestdetails.id',
                                                            'paymentrequestdetails.ton',
                                                            ]);
                                                break;
                                        }
                                        
                                break;
                        }
                            $fullypaidexist=Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->exists();
                            switch ($fullypaidexist) {
                                case true:
                                    $lastRecord =Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->latest()->first();
                                    if ($poid == $lastRecord->poid) {
                                        $islatest=1;
                                        $latestrecordid=$lastRecord->id;
                                        $paidamount=Paymentrequest::where([['poid',$poid],['id','>',$latestrecordid],['id','<=',$id],['status',3]])->sum('Amount');
                                    } 
                                    else{
                                        $islatest=0;
                                        $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                                    }
                                    break;
                                    
                                default:
                                    $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                                    break;
                            }
                        $remainamount=$netpay-$paidamount;
                        $paidamount=round($paidamount,2);
                        $remainamount=round($remainamount,2);
                        break;
                    
                    default:
                        $paidamount=0;
                        $remainamount=0;
                        $comiditylist=0;
                        break;
                }
        $data=[
                'totalprice'=>$totalprice,
                'purchaseordertype'=>$purchaseordertype,
                'pototalprice'=>$pototalprice,
                'count'=>$count,
                'due_date'=>$due_date,
                'compInfo'=>$compInfo,
                'customer'=>$customer,
                'settingsval'=>$settingsval,
                'comiditylist'=>$comiditylist,
                'updated_at'=>$updated_at,
                'username'=>$username,
                'preparedby'=>$preparedby,
                'verifyby'=>$verifyby,
                'aproveby'=>$aproveby,
                'revieweby'=>$revieweby,
                'porderno'=>$porderno,
                'paidamount'=>$paidamount,
                'remainamount'=>$remainamount,
                'podoc'=>$podoc,
                
                //'amountinword'=>$amountinword,
            ];
            
                $mpdf=new \Mpdf\Mpdf([
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 32,
                    'margin_bottom' => 25,
                    'margin_header' => 10,
                    'margin_footer' => 1,
                    'orientation'=>'P',
                ]);
            $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
            $html=\View::make('pr.paymentrequestprint')->with($data);
            $html=$html->render();
            $mpdf->SetProtection(array('print'));
            $mpdf->SetTitle("Payment Request");
            $mpdf->SetAuthor("Designed By RAK Computer Technology");
            $mpdf->SetWatermarkText($watermark);
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->showWatermarkText = true;
            $mpdf->WriteHTML($html);
            $mpdf->Output('rfqattachment.pdf','I');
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $logic=0;
        $validator = Validator::make($request->all(), [
            'type' => ['required'],
            'referenceno' => ['required'],
            'date' => ['required'],
            'paymentmode' => ['required'],
            'amount' => ['required'],
            'paymentreference' => ['required'],
            'paymentstatus' => ['required'],
            'supplier' => ['required'],
            'productype' => ['required'],
            'purpose' => ['required'],
            'referenceno' => ['required_if:type,PO'],
        ]);
        $validator->sometimes(['commoditytype', 'coffeesource', 'coffestatus'], 'required', function ($input) {
                    return $input->productype === 'Commodity';
            });
            $validator->sometimes('withitems',  'required', function ($input) {
                    return $input->productype === 'Goods' &&  $input->type==='Direct';
            });

        if ($validator->passes()) {
                $itemdata=[];
                $payrid = ($request->payrid === null || $request->payrid === '') ? 'EMPTY' : $request->payrid;
                $settingsval = DB::table('settings')->latest()->first();
                $inc=$settingsval->paymentrequestno+1;
                $fiscalyr=$settingsval->FiscalYear;
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userby=Auth()->user()->FullName;
                if($request->documentnumber==null){
                    $year=$fiscalyr-2000;
                    $addyear=$year+1;
                    $docPrefix=$settingsval->paymentrequestprefix;
                    $docNum=$settingsval->paymentrequestno;
                    $numberPadding=sprintf("%06d", $docNum);
                    $docNumber=$docPrefix.$numberPadding;
                    $docNumber=$docNumber.'/'.$year.'-'.$addyear;
                    $inc=$settingsval->paymentrequestno+1;
                    $settingUpdate=setting::where('id',1)->update(['paymentrequestno'=>$inc]);
                } else{
                    $docNumber=$request->documentnumber;
                }
                
                if ($request->hasFile('pdf')) {
                        $originalname=time() . '_' . $request->file('pdf')->getClientOriginalName();
                        $fileName = time() . '_' . $request->file('pdf')->getClientOriginalName();
                        $filePath = $request->file('pdf')->storeAs('uploads', $fileName, 'public');
                        $pdf = $request->file('pdf');
                        $pdf->move(public_path('uploads'),$fileName);
                    }
                    else{
                        if (!empty($request->payrid)) {
                            $originalname=$request->filaname;
                            $filePath=$request->filepath;
                        }else{
                            $originalname='';
                            $filePath='';
                        }
                    }
                    switch ($request->type) {
                        case 'Direct':
                                switch ($request->withitems) {
                                    case 'Without':
                                            $poid=1;
                                            if (!empty($request->payrid)) {
                                                Paymentrequestdetails::where('paymentrequestid',$request->payrid)->delete();
                                            }
                                        break;
                                    
                                    default:
                                        $poid=1;
                                        break;
                                }
                                
                            break;
                        
                        default:
                            $poid=$request->referenceno;
                            break;
                    }
                    
            $pc=Paymentrequest::updateOrCreate(['id' =>$request->payrid], [
                            'docno'=>$docNumber,
                            'reference'=>$request->type,
                            'withitems'=>$request->withitems,
                            'poid'=>$poid,
                            'productypes'=>$request->productype,
                            'commoditype'=>$request->commoditytype,
                            'commoditysource'=>$request->coffeesource,
                            'commoditystatus'=>$request->coffestatus,
                            'date'=>$request->date,
                            'paymentmode'=>$request->paymentmode,
                            'Amount'=>$request->amount,
                            'remainamount'=>$request->remainamount,
                            'subtotal'=>$request->directsubtotali,
                            'tax'=>$request->directtaxi,
                            'withold'=>$request->directwitholdingAmntin,
                            'grandtotal'=>$request->directgrandtotali,
                            'netpay'=>$request->directnetpayin,
                            'istaxable'=>$request->directistaxable,
                            'paymentreference'=>$request->paymentreference,
                            'supplier'=>$request->supplier,
                            'paymentstatus'=>$request->paymentstatus,
                            'memo'=>$request->memo,
                            'purpose'=>$request->purpose,
                            'name'=>$originalname,
                            'path'=>$filePath,
                        ]);
                        switch ($payrid) {
                            case 'EMPTY':
                                $poid=Paymentrequest::latest()->first()->id;
                                $action='Created';
                                $stat='Draft';
                                break;
                                
                            default:
                                $action='Edited';
                                $stat='Draft';
                                $poid=$payrid;
                                break;
                        }
                            switch ($request->type) {
                                case 'Direct':
                                        switch ($request->productype) {
                                            case 'Goods':
                                                    switch ($request->withitems) {
                                                        case 'With':
                                                                $logic=10;
                                                                    foreach ($request->row as $key => $value){
                                                                                $itemdata[(int)$value['itemid']] = 
                                                                                [   
                                                                                    'uom' =>(int)$value['uom'],
                                                                                    'nofbag' =>(int)$value['qauntity'],
                                                                                    'price'=>(float)$value['unitprice'],
                                                                                    'total'=>(float)$value['total'],
                                                                                    'paymentreference'=>'Direct'
                                                                                ];
                                                                            }
                                                                    $pc->items()->sync($itemdata);
                                                            break;
                                                        
                                                        default:
                                                                            $logic=11;
                                                            if (!empty($request->payrid)) {
                                                                    Paymentrequestdetails::where('paymentrequestid',$request->payrid)->delete();
                                                                }
                                                                $pedetials=Paymentrequestdetails::Create([
                                                                    'paymentrequestid'=>$poid,
                                                                    'commodity' =>3,
                                                                    'grn' =>1,
                                                                    'piv' =>1,
                                                                    'grade'=>'--',
                                                                    'proccesstype'=>'--',
                                                                    'cropyear'=>'--',
                                                                    
                                                                ]);
                                                            break;
                                                    }
                                                break;
                                            
                                            default:
                                                    $logic=12;
                                            if (!empty($request->payrid)) {
                                                            Paymentrequestdetails::where('paymentrequestid',$request->payrid)->delete();
                                                        }
                                                        $pedetials=Paymentrequestdetails::Create([
                                                            'paymentrequestid'=>$poid,
                                                            'commodity' =>3,
                                                            'grn' =>1,
                                                            'piv' =>1,
                                                            'grade'=>'--',
                                                            'proccesstype'=>'--',
                                                            'cropyear'=>'--',
                                                            
                                                        ]);
                                        break;
                                        }
                                break;
                        
                                default:
                                        $logic=13;
                                        switch ($request->productype) {
                                            case 'Goods':
                                                foreach ($request->row as $key => $value){
                                                            $itemdata[(int)$value['itemid']] = 
                                                            [   
                                                                'uom' =>(int)$value['uom'],
                                                                'nofbag' =>(int)$value['qauntity'],
                                                                'price'=>(float)$value['unitprice'],
                                                                'total'=>(float)$value['total'],
                                                                'paymentreference'=>'PO'
                                                            ];
                                                        }
                                                $pc->items()->sync($itemdata);
                                                break;
                                            
                                            default:
                                                # code...
                                                    if($request->row!=null){
                                                        $detarray=[];
                                                        $headertarray=[];
                                                            if (!empty($request->payrid)) {
                                                                    Paymentrequestdetails::where('paymentrequestid',$request->payrid)->delete();
                                                                }

                                                                foreach ($request->row as $key => $value){
                                                                    $commodity=(int)$value['evItemId'];
                                                                    $cropyear=(int)$value['evcropyear'];
                                                                    $proccesstype=$value['coffeproccesstype'];
                                                                    $grade=$value['directgrade'];
                                                                    $uom=(int)$value['uom'];
                                                                    $nofbag=(int)$value['nofbag'];
                                                                    $bagweight=$value['bagweight'];
                                                                    $totalkg=(float)$value['totalkg'];
                                                                    $netkg=(float)$value['netkg'];
                                                                    $ton=(float)$value['ton'];
                                                                    $feresula=(float)$value['feresula'];
                                                                    $price=(float)$value['price'];
                                                                    $total=(float)$value['total'];
                                                                    $pedetials=Paymentrequestdetails::Create([
                                                                        'paymentrequestid'=>$poid,
                                                                        'commodity' =>$commodity,
                                                                        'grade'=>$grade,
                                                                        'proccesstype'=>$proccesstype,
                                                                        'cropyear'=>$cropyear,
                                                                        'uom'=>$uom,
                                                                        'nofbag'=>$nofbag,
                                                                        'totalkg'=>$totalkg,
                                                                        'netkg'=>$netkg,
                                                                        'bagwieght'=>$bagweight,
                                                                        'ton'=>$ton,
                                                                        'price'=>$price,
                                                                        'total'=>$total,
                                                                        'feresula'=>$feresula,
                                                                        'status'=>$request->paymentstatus,
                                                                        'paymentreference'=>$request->paymentreference,
                                                                    ]);
                                                                }
                                                    }

                                                    if($request->fevrow!=null){
                                                        $detarray=[];
                                                        $headertarray=[];
                                                        if (!empty($request->payrid)) {
                                                                Paymentrequestdetails::where('paymentrequestid',$request->payrid)->delete();
                                                            }
                                                        foreach ($request->fevrow as $key => $value){
                                                            $detarray[]=(int)$value['grnidetailid'];
                                                            $headertarray[]=(int)$value['grnid'];
                                                            $detailid=(int)$value['pdetid'];
                                                            $grn=(int)$value['grnid'];
                                                            $commodity=(int)$value['evItemId'];
                                                            $cropyear=(int)$value['evcropyear'];
                                                            $proccesstype=$value['coffeproccesstype'];
                                                            $grade=$value['directgrade'];
                                                            $uom=(int)$value['uom'];
                                                            $nofbag=(int)$value['nofbag'];
                                                            $netkg=(float)$value['netkg'];
                                                            $totalkg=(float)$value['totalkg'];
                                                            $ton=(float)$value['ton'];
                                                            $feresula=(float)$value['feresula'];
                                                            $price=(float)$value['price'];
                                                            $total=(float)$value['total'];
                                                            $bagweight=$value['bagweight'];
                                                            $recievedetailid=$value['grnidetailid'];
                                                            $pidetailid=$value['pivdetailid'];
                                                            $pedetials=Paymentrequestdetails::updateOrCreate(['id' =>$detailid],[
                                                                        'paymentrequestid'=>$poid,
                                                                        'grn'=>$grn,
                                                                        'recieveid'=>$recievedetailid,
                                                                        'commodity' =>$commodity,
                                                                        'grade'=>$grade,
                                                                        'proccesstype'=>$proccesstype,
                                                                        'cropyear'=>$cropyear,
                                                                        'uom'=>$uom,
                                                                        'nofbag'=>$nofbag,
                                                                        'totalkg'=>$totalkg,
                                                                        'netkg'=>$netkg,
                                                                        'bagwieght'=>$bagweight,
                                                                        'ton'=>$ton,
                                                                        'price'=>$price,
                                                                        'total'=>$total,
                                                                        'feresula'=>$feresula,
                                                                        'status'=>$request->paymentstatus,
                                                                        'paymentreference'=>$request->paymentreference,
                                                                        'piv'=>$pidetailid,
                                                                        
                                                            ]);
                                                        }
                                                        switch ($request->paymentreference) {
                                                            case 'PO':
                                                                
                                                                break;
                                                            case 'Direct': 
                                                                
                                                            break;
                                                            default:
                                                                    switch ($request->paymentstatus) {
                                                                        case 'Fully Paid':
                                                                            $logic=1;
                                                                            PurchaseInvoice::where([['poid',$request->referenceno],['paidstatus','Partial']])->update(['paidstatus'=>'Full']);
                                                                            receivingdetail::whereIn('id',$detarray)->update(['invoicestatus'=>2]);
                                                                            
                                                                            break;
                                                                            
                                                                        default:
                                                                            $logic=2;
                                                                            PurchaseInvoice::where([['poid',$request->referenceno],['paidstatus','Partial']])->update(['paidstatus'=>'Partial']);
                                                                            receivingdetail::whereIn('id',$detarray)->update(['invoicestatus'=>1]);
                                                                            
                                                                            break;
                                                                    }
                                                                break;
                                                        }
                                                        
                                                    }
                                                break;
                                        }
                                    break;
                            }
                        
                        
                    $po=Paymentrequest::find($poid);
                    $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                    $userby=Auth()->user()->FullName;
                    $voidby=$userby.' on '.$day;
                    $poaction=new actions();
                    $poaction->action=$action;
                    $poaction->status=$stat;
                    $poaction->pagename='paymentrequest';
                    $poaction->user_id=Auth()->user()->id;
                    $poaction->time=$day;
                    $po->actions()->save($poaction);

                return Response::json([
                                        'success' => 200,
                                        'logic' => $logic,
                                        'poid' => $poid,
                                        'paymentreference' => $request->paymentreference,
                                    ]);
        } 

        else if($validator->fails()){
                    return Response::json(['errors' => $validator->errors()]);
                }
                else{
                        
                    return Response::json(['errorv2' => $v2->errors()->all()]);
                    }

    }    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Paymentrequest  $paymentrequest
     * @return \Illuminate\Http\Response
     */

    public function paymentrequestaction($id,$status){
        $poaction=new actions();
        $totalamount=0;
        $paidamount=0;
        $remainamount=0;
        switch ($status) {
            case 1:
                    Paymentrequest::where('id',$id)->update(['status'=>1]);
                    $action='Changed To Pending';
                    $stat='Pending';
                    $message='successfully changed to pending';
                break;
                case 2:
                    $budget=setting::where('id',1)->first()->budget;
                    $poid=Paymentrequest::where('id',$id)->first()->poid;
                    $isreviewed=Paymentrequest::where('id',$id)->first()->isreviewed;
                    $oldstatus=Paymentrequest::where('id',$id)->first()->status;
                    switch ($isreviewed) {
                    case 0:
                        $action='Verified';
                        $stat='Verify';
                        $paymentreference=Paymentrequest::where('id',$id)->first()->paymentreference;
                        $reference=Paymentrequest::where('id',$id)->first()->reference;
                        switch ($paymentreference) {
                            case 'PO':
                                $subtotal=PurchaseOrder::where('id',$poid)->first()->subtotal;
                                break;
                            
                            default:
                                $subtotal=Paymentrequest::where('id',$id)->first()->subtotal;
                                break;
                        }
                        switch ($reference) {
                            case 'Direct':
                                $paidamount=Paymentrequest::where('id',$id)->first()->Amount;
                                if($paidamount>$budget){
                                    Paymentrequest::where('id',$id)->update(['status'=>6,'oldstatus'=>$oldstatus]);
                                } else{
                                    Paymentrequest::where('id',$id)->update(['status'=>2]);
                                }
                                break;
                            
                            default:
                                    if($subtotal>$budget){
                                            Paymentrequest::where('id',$id)->update(['status'=>6,'oldstatus'=>$oldstatus]);
                                        } else{
                                            Paymentrequest::where('id',$id)->update(['status'=>2]);
                                        }
                                break;
                        }
                        
                        break;
                    
                    default:
                            Paymentrequest::where('id',$id)->update(['status'=>2]);
                                $action='Verified';
                                $stat='Verify';
                        break;
                }
                    $message='successfully changed to verified';
                break;
                
                case 3:
                        Paymentrequest::where('id',$id)->update(['status'=>3]);
                        $action='Approved';
                        $stat='Approve';
                        $message='successfully changed to Approve';
                        $poid=Paymentrequest::where('id',$id)->first()->poid;
                        $paymentreference=Paymentrequest::where('id',$id)->latest()->first()->paymentreference;
                        $fullypaidexist=Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->exists();
                        switch ($fullypaidexist) {
                                case true:
                                    $lastRecord =Paymentrequest::where([['poid',$poid],['status',3],['id','<',$id],['paymentstatus','Fully Paid']])->latest()->first();
                                    if ($poid == $lastRecord->poid) {
                                        $islatest=1;
                                        $latestrecordid=$lastRecord->id;
                                        $paidamount=Paymentrequest::where([['poid',$poid],['id','>',$latestrecordid],['id','<=',$id],['status',3]])->sum('Amount');
                                    } 
                                    else{
                                        $islatest=0;
                                        $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                                    }
                                    break;
                                    
                                default:
                                    $paidamount=Paymentrequest::where([['poid',$poid],['id','<=',$id],['status',3]])->sum('Amount');
                                    break;
                        }

                        $paymentreference=Paymentrequest::where('id',$id)->latest()->first()->paymentreference;
                    switch ($paymentreference) {
                        case 'PO':
                            $lgic=1;
                            $totalamount=number_format(PurchaseOrder::where('id',$poid)->first()->netpay,2);
                            break;
                        case 'PI':
                                $lgic=2;
                                $totalamount=number_format(Paymentrequest::where([['id',$id],['paymentreference','PI']])->latest()->first()->netpay,2);
                            break;
                        case 'Direct':
                            $totalamount=0;
                        break;
                        default:
                            $lgic=3;
                            $totalamount=number_format(Paymentrequest::where([['poid',$poid],['paymentreference','GRV']])->latest()->first()->netpay,2);
                            break;
                    }
                    $totalamount = str_replace(',', '', $totalamount);
                    $totalamount = floatval($totalamount);
                    $remainamount=$totalamount-$paidamount;
                    
                    $remainamount=round($remainamount,2);

                break;
                case 5:
                        $oldstatus=Paymentrequest::where('id',$id)->first()->oldstatus;
                        Paymentrequest::where('id',$id)->update(['status'=>$oldstatus]);
                        $action='Undo Reject';
                        $stat='Undo Reject';
                        $message='successfully undo reject';
                    break;
                    case 4:
                        $oldstatus=Paymentrequest::where('id',$id)->first()->oldstatus;
                        Paymentrequest::where('id',$id)->update(['status'=>$oldstatus]);
                        $action='Undo Void';
                        $stat='Undo Void';
                        $message='successfully undo Void';
                    break;
                    case 6:
                        $oldstatus=Paymentrequest::where('id',$id)->first()->oldstatus;
                        Paymentrequest::where('id',$id)->update(['status'=>7,'isreviewed'=>1]);
                        $action='Reviewed';
                        $stat='Reviewed';
                        $message='successfully Reviewed';
                    break;
                    case 7:  
                            $oldstatus=Paymentrequest::where('id',$id)->first()->oldstatus;
                            Paymentrequest::where('id',$id)->update(['status'=>6]);
                            $action='Undo Review';
                            $stat='Undo Review';
                            $message='successfully reviewed';
                        break;
            default:
                    
                break;
        }

            $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $po=Paymentrequest::find($id);
            $poaction->action=$action;
            $poaction->status=$stat;
            $poaction->pagename='paymentrequest';
            $poaction->user_id=Auth()->user()->id;
            $poaction->time=$day;
            $po->actions()->save($poaction);
            $laststatus=Paymentrequest::where('id',$id)->first()->status;
            $docno=Paymentrequest::where('id',$id)->first()->docno;
            $actions=actions::join('users','actions.user_id','=','users.id')
                                ->where([['pageid',$id],['actions.pagename','paymentrequest']])
                                ->orderBy('actions.id','DESC')
                                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);

                return Response::json([ 
                                            'success' => 200,
                                            'totalamount'=>$totalamount,
                                            'paidamount'=>$paidamount,
                                            'remainamount'=>$remainamount,
                                            'message'=>$message,
                                            'docno'=>$docno,
                                            'status'=>$laststatus,
                                            'actions'=>$actions,
                                        ]);
                        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Paymentrequest  $paymentrequest
     * @return \Illuminate\Http\Response
     */
    public function edit(Paymentrequest $paymentrequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Paymentrequest  $paymentrequest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Paymentrequest $paymentrequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Paymentrequest  $paymentrequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(Paymentrequest $paymentrequest)
    {
        //
    }
}
