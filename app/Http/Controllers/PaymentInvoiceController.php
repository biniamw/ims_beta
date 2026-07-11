<?php

namespace App\Http\Controllers;
use App\Models\{PurchaseInvoice,Paymentrequest,receiving,customer,uom,PurchaseOrder,receivingdetail,Purchasevaulation,store,actions,Paymentrequestdetails,setting,purchaseOrderDetails,companyinfo,User,PurchaseInvoiceDetails};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;
use Response;

class PaymentInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {        $user=Auth()->user()->FullName;
            $userid=Auth()->user()->id;
            $currentdate = Carbon::today()->toDateString();
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $advancepercent=$settingsval->advancepercent;
            $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
            $woreda=DB::select('SELECT regions.Rgn_Name,zones.Zone_Name,woredas.Woreda_Name,woredas.Wh_name,woredas.id FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id Where woredas.Type=1');
            $data=['Supplier','Customer&Supplier','Person'];
            $customer=customer::whereIn('CustomerCategory',$data)->get();
            $uom=uom::where('id','>',1)->orderby('id','desc')->get();
            $storeSrc=DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=4 AND stores.ActiveStatus="Active" AND stores.type="Shop" AND stores.IsDeleted=1');
            $po=PurchaseOrder::join('customers','purchaseorders.customers_id','customers.id')->where('status',3)->orderby('purchaseorders.id','desc')->get(['purchaseorders.id','purchaseorders.porderno','customers.Name','customers.TinNumber']);
            $cropyear=DB::select('SELECT lookups.CropYear FROM lookups WHERE lookups.CropYearStatus="Active" ORDER BY lookups.CropYearValue  DESC');

        return view('pr.paymentinvoice',[
                                        'fiscalyears'=>$fiscalyears,
                                        'todayDate'=>$currentdate,
                                        'woreda'=>$woreda,
                                        'customer'=>$customer,
                                        'uom'=>$uom,
                                        'po'=>$po,
                                        'storeSrc'=>$storeSrc,
                                        'advancepercent'=>$advancepercent,
                                        'cropyear'=>$cropyear,
                                        ]);
    }

    public function purchaseinvoicereport(){
                            $settingsval = DB::table('settings')->latest()->first();
                            $fiscalyr=$settingsval->FiscalYear;
                            $data=['Supplier','Customer&Supplier','Person'];
                            $customer=customer::whereIn('CustomerCategory',$data)->get();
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
            return view('pr.purchaseinvoicereport',[
                                            'fiscalyears'=>$fiscalyears,
                                            'customer'=>$customer,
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

    public function invoicefiltersupplier($from,$to){

                    $supplier= PurchaseInvoice::join('customers','purchaseinvoices.supplier','customers.id')
                                                    ->whereBetween('purchaseinvoices.invoicedate',[$from,$to])
                                                    ->distinct()->get(['customers.id','customers.Name','customers.Code','customers.TinNumber']);
                return response()->json([
                        'success' => true, 
                        'message' => 'yes',
                        'supplier' => $supplier,
                    ]);
                    
            }

            public function invloicepofilteringstatus(Request $request){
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
                    $purchaseorder=PurchaseInvoice::join('purchaseorders','purchaseinvoices.poid','purchaseorders.id')
                                                    ->whereIn('supplier',$supplier)
                                                    ->whereIn('reference',$referarray)
                                                    ->whereBetween('purchaseinvoices.invoicedate',[$from,$to])
                                                    ->distinct()->get(['purchaseorders.id','purchaseorders.porderno']);
            return response()->json([
                        'success' => true, 
                        'referarray' => $referarray,
                        'supplier' => $supplier,
                        'purchaseorder' => $purchaseorder
                    ]);
        }

        public function invoicegetcommodtyperpo(Request $request){ 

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
            $py=PurchaseInvoice::whereIn('poid',$poaray)->get();
            $count=PurchaseInvoice::whereIn('poid',$poaray)->count();
            foreach ($py as $key => $value) {
                $pyrarray[]=$value->id;
            }
            $fsinvooice=PurchaseInvoice::whereIn('id',$pyrarray)->get(['voucherno','invoiceno']);

            $data=purchaseinvoicedetails::join('woredas','purchaseinvoicedetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','purchaseinvoicedetails.uom','uoms.id')
                    ->orderby('purchaseinvoicedetails.id','ASC')
                    ->whereIn('purchaseinvoicedetails.purchaseinvoice_id',$pyrarray)
                    ->distinct()
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'purchaseinvoicedetails.commodity as supplyworeda',
                            ]);
            $paymentreference=PurchaseInvoice::whereIn('poid',$poaray)->distinct()->get(['invoicetype']);
            return response()->json([
                        'success' => true, 
                        'poaray' => $poaray,
                        'pyrarray' => $pyrarray,
                        'count' => $count,
                        'paymentreference' => $paymentreference,
                        'commodity' => $data,
                        'fsinvooice' => $fsinvooice,
                    ]);
        }

        public function getinvoicereference(Request $request){
            $supplierarray=[];
            $options = $request->input('options');
            if (is_array($options)) {
                foreach ($options as $options) {
                    $supplierarray[]=$options;
                }
            }
            $supplierarray=array_map('intval', $supplierarray);
            
            $purchaseorder=PurchaseInvoice::join('purchaseorders','purchaseinvoices.poid','purchaseorders.id')
                                                    ->where('reference','PO')
                                                    ->whereIn('supplier',$supplierarray)
                                                    ->distinct()->get(['purchaseorders.id','purchaseorders.porderno']);
            return response()->json([
                        'success' => true, 
                        'supplierarray' => $supplierarray,
                        'purchaseorder' => $purchaseorder,
                    ]);
        }
        public function invoicereportdispaly(Request $request){
        
            $validator = Validator::make($request->all(), [
            'fiscalYear' => ['required'],
            'from' => ['required'],
            'to' => ['required'],
            'supplier' => ['required'],
            'purchaseorder' => ['required'],
            'reciept' => ['required'],
            'status' => ['required'],
            'fsinvoice' => ['required'],
            'commodity' => ['required'],
            'preparation' => ['required'],
            'cropyear' => ['required'],
            'grade' => ['required'],
        ]);

        if ($validator->passes()) {
                $supplierarray=[];
                $poarray=[];
                $pyrarray=[];
                $fsinvooicearray=[];
                $preparationarray=[];
                $cropyeararray=[];
                $gradearray=[];
                $statusarray=[];
                $commodityarray=[];
                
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
                    
                    $paymentreference=$request->input('reciept'); 
                    foreach($paymentreference as $key){
                        $pyrarray[]=$key;
                    }
                    $pyrlist =  implode(',', $pyrarray);

                    $status=$request->input('status');
                    foreach($status as $key){
                        $statusarray[]=$key;
                    }  
                    $statusarray=array_map('intval', $statusarray);

                    $fsinvloice=$request->input('fsinvoice');
                    foreach($fsinvloice as $key){
                        $fsinvooicearray[]=$key;
                    } 
                    
                    $commodity=$request->input('commodity');
                    foreach($commodity as $key){
                        $commodityarray[]=$key;
                    }

                    $commodityarray=array_map('intval', $commodityarray);

                    $preparation=$request->input('preparation');
                    foreach($preparation as $key){
                        $preparationarray[]=$key;
                    }

                    $cropyear=$request->input('cropyear');
                    foreach($cropyear as $key){
                        $cropyeararray[]=$key;
                    }
                    
                    $grade=$request->input('grade');
                    foreach($grade as $key){
                        $gradearray[]=$key;
                    }

                    $data = PurchaseInvoice::select(
                                DB::raw("CONCAT(purchaseinvoices.docno, ' ') AS DocumentNo"),
                                DB::raw("CONCAT(customers.Name, ' ', customers.TinNumber) AS SupplierName"),
                                DB::raw("CONCAT(regions.Rgn_Name, ' ', zones.Zone_Name, ' ', woredas.Woreda_Name) AS Commodity"),
                                DB::raw("CONCAT_WS(' ', 'Purchase Invoice #:', purchaseinvoices.docno, 'Fs/Doc#:', purchaseinvoices.voucherno, 'Invoice/Ref#:', purchaseinvoices.invoiceno, 'Invoice Date:', purchaseinvoices.invoicedate) AS fs"),
                                'purchaseinvoices.paymentype',
                                'purchaseinvoices.istaxable',
                                'purchaseinvoices.invoicetype',
                                'purchaseorders.porderno AS PoNo',
                                'purchaseinvoicedetails.grade',
                                'purchaseinvoicedetails.cropyear',
                                'purchaseinvoicedetails.proccesstype',
                                'uoms.Name AS UOM',
                                'purchaseinvoicedetails.nofbag AS NoOfBag',
                                'purchaseinvoicedetails.bagwieght',
                                'purchaseinvoicedetails.totalkg',
                                'purchaseinvoicedetails.netkg',
                                'purchaseinvoicedetails.ton',
                                'purchaseinvoicedetails.feresula',
                                'purchaseinvoicedetails.price',
                                'purchaseinvoicedetails.total',
                                'receivings.DocumentNumber AS GRV',
                                'purchaseinvoices.docno AS PIV',
                                'purchaseorders.id AS poid',
                                'receivings.id AS grn',
                                'purchaseinvoices.id AS piv'
                            )
                            ->leftJoin('purchaseinvoicedetails', 'purchaseinvoicedetails.purchaseinvoice_id', '=', 'purchaseinvoices.id')
                            ->leftJoin('purchaseorders', 'purchaseinvoices.poid', '=', 'purchaseorders.id')
                            ->leftJoin('customers', 'purchaseinvoices.supplier', '=', 'customers.id')
                            ->leftJoin('woredas', 'purchaseinvoicedetails.commodity', '=', 'woredas.id')
                            ->leftJoin('zones', 'woredas.zone_id', '=', 'zones.id')
                            ->leftJoin('regions', 'zones.Rgn_Id', '=', 'regions.id')
                            ->leftJoin('uoms', 'purchaseinvoicedetails.uom', '=', 'uoms.id')
                            ->leftJoin('receivings', 'purchaseinvoicedetails.grn', '=', 'receivings.id')
                            ->whereBetween('purchaseinvoices.invoicedate', [$from, $to])
                            ->when($statusarray, function ($query) use ($statusarray) {
                                $query->whereIn('purchaseinvoices.status', $statusarray);
                            })
                            ->when($supplierarray, function ($query) use ($supplierarray) {
                                $query->whereIn('purchaseinvoices.supplier', $supplierarray);
                            })
                            ->when($poarray, function ($query) use ($poarray) {
                                $query->whereIn('purchaseinvoices.poid', $poarray);
                            })
                            ->when($pyrarray, function ($query) use ($pyrarray) {
                                $query->whereIn('purchaseinvoices.invoicetype', $pyrarray);
                            })
                            ->when($fsinvooicearray, function ($query) use ($fsinvooicearray) {
                                $query->whereIn('purchaseinvoices.voucherno', $fsinvooicearray);
                            })
                            ->when($commodityarray, function ($query) use ($commodityarray) {
                                $query->whereIn('purchaseinvoicedetails.commodity', $commodityarray);
                            })
                            ->when($preparationarray, function ($query) use ($preparationarray) {
                                $query->whereIn('purchaseinvoicedetails.proccesstype', $preparationarray);
                            })
                            ->when($gradearray, function ($query) use ($gradearray) {
                                $query->whereIn('purchaseinvoicedetails.grade', $gradearray);
                            })
                            ->orderByDesc('purchaseinvoices.id')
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

    public function getcustomermrc($id){
            $mrcadd=DB::table('mrcs')->where([['CustomerId', $id],['ActiveStatus','Active']])->get(['MRCNumber']);
            $mrcdef=DB::table('customers')->where([['id', $id],['MRCNumber','!=','']])->get(['MRCNumber']);
            $mrc = $mrcdef->union($mrcadd);
            $count=DB::table('mrcs')->where([['CustomerId', $id],['ActiveStatus','Active']])->count();
            $countdef=DB::table('customers')->where([['id', $id],['MRCNumber','!=','']])->count();
            
            return Response::json([
                'success' =>200,
                'mrc' =>$mrc,
                'count' =>($count+$countdef),
            ]);
    }

    function paymentinvloicelist($fiscalyr){

        $data=PurchaseInvoice::join('purchaseorders','purchaseinvoices.poid','purchaseorders.id')
                                    ->join('customers','purchaseinvoices.supplier','customers.id')
                                    ->orderby('purchaseinvoices.id','Desc')
                                    ->get(['purchaseinvoices.id','purchaseinvoices.reference','purchaseorders.porderno as refno','purchaseorders.id as poid',
                                    'purchaseinvoices.commoditype','purchaseinvoices.commoditysource','purchaseinvoices.commoditystatus',
                                    'purchaseinvoices.invoicedate','customers.Name','customers.TinNumber','purchaseinvoices.invoicetype','purchaseinvoices.paymentype',
                                    'purchaseinvoices.status','purchaseinvoices.docno','purchaseinvoices.reference','purchaseinvoices.mrc','purchaseinvoices.voucherno',
                                    'purchaseinvoices.invoiceno','purchaseinvoices.netpay'
                            ]);

        return datatables()->of($data)->addIndexColumn()->toJson();

    }
    public function purinvoinfo($id){
                $payrninfo=PurchaseInvoice::join('purchaseorders','purchaseinvoices.poid','purchaseorders.id')
                                        ->where('purchaseinvoices.id',$id)->get(['purchaseorders.porderno','purchaseinvoices.*']);

        $actions=actions::join('users','actions.user_id','=','users.id')
                ->where([['pageid',$id],['actions.pagename','purchaseinvoice']])
                ->orderBy('actions.id','DESC')
                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);

                $supplier=PurchaseInvoice::join('customers','purchaseinvoices.supplier','customers.id')
                                    ->where('purchaseinvoices.id',$id)
                                    ->get(['customers.Name','customers.TinNumber','customers.Code']);
            return Response::json([
                                'success' => 200,
                                
                                'payrninfo' => $payrninfo,
                                'actions' => $actions,
                                'supplier' => $supplier,
                            
                                ]);

    }
    public function pipaymentrequestaction($id,$status){
        $poaction=new actions();
        $piid=[];
        switch ($status) {
            case 1:
                    PurchaseInvoice::where('id',$id)->update(['status'=>1]);
                    $action='Changed To Pending';
                    $stat='Pending';
                    $message='successfully changed to pending';
                break;
                case 2:
                    
                    PurchaseInvoice::where('id',$id)->update(['status'=>2]);
                                $action='Verified';
                                $stat='Verify';
                    $message='successfully changed to verified';
                break;
                    
                case 3:
                        $piid=[];
                        PurchaseInvoice::where('id',$id)->update(['status'=>3]);
                        $getgrn=PurchaseInvoiceDetails::where('purchaseinvoice_id',$id)->get();
                            foreach($getgrn as $st){
                                $piid[]=$st->grn;
                            }
                        receiving::whereIn('id',$piid)->update(['InvoiceStatus'=>3]);

                        $action='Confirmed';
                        $stat='Confirmed';
                        $message='successfully changed to Approve';

                break;
                case 5:
                        $oldstatus=PurchaseInvoice::where('id',$id)->first()->oldstatus;
                        PurchaseInvoice::where('id',$id)->update(['status'=>$oldstatus]);
                        $action='Undo Refund';
                        $stat='Undo Refund';
                        $message='successfully undo refund';
                    break;
                    case 4:
                        $oldstatus=PurchaseInvoice::where('id',$id)->first()->oldstatus;
                        PurchaseInvoice::where('id',$id)->update(['status'=>$oldstatus]);
                        $action='Undo Void';
                        $stat='Undo Void';
                        $message='successfully undo Void';
                    break;
                    case 6:
                        $oldstatus=PurchaseInvoice::where('id',$id)->first()->oldstatus;
                        PurchaseInvoice::where('id',$id)->update(['status'=>7,'isreviewed'=>1]);
                        $action='Reviewed';
                        $stat='Reviewed';
                        $message='successfully Reviewed';
                    break;
                    case 7:  
                            $oldstatus=PurchaseInvoice::where('id',$id)->first()->oldstatus;
                            PurchaseInvoice::where('id',$id)->update(['status'=>6]);
                            $action='Undo Review';
                            $stat='Undo Review';
                            $message='successfully reviewed';
                        break;
            default:
                    
                break;
        }

            $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $po=PurchaseInvoice::find($id);
            $poaction->action=$action;
            $poaction->status=$stat;
            $poaction->pagename='purchaseinvoice';
            $poaction->user_id=Auth()->user()->id;
            $poaction->time=$day;
            $po->actions()->save($poaction);
            $laststatus=PurchaseInvoice::where('id',$id)->first()->status;
            $docno=PurchaseInvoice::where('id',$id)->first()->docno;
            $actions=actions::join('users','actions.user_id','=','users.id')
                                ->where([['pageid',$id],['actions.pagename','purchaseinvoice']])
                                ->orderBy('actions.id','DESC')
                                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
                                
            return Response::json([ 
                                        'success' => 200,
                                        'message'=>$message,
                                        'piid'=>$piid,
                                        'docno'=>$docno,
                                        'status'=>$laststatus,
                                        'actions'=>$actions,
                                    ]);
                                }
    public function purcachaseinvloicecommoditylist($id){

            $data=PurchaseInvoiceDetails::join('woredas','purchaseinvoicedetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','purchaseinvoicedetails.uom','uoms.id')
                    ->join('receivings','purchaseinvoicedetails.grn','receivings.id')
                    ->orderby('purchaseinvoicedetails.grn','ASC')
                    ->where('purchaseinvoicedetails.purchaseinvoice_id',$id)
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'purchaseinvoicedetails.commodity as supplyworeda',
                            'purchaseinvoicedetails.grade','purchaseinvoicedetails.proccesstype','purchaseinvoicedetails.cropyear','purchaseinvoicedetails.nofbag',
                            'purchaseinvoicedetails.totalkg','purchaseinvoicedetails.bagwieght','purchaseinvoicedetails.netkg','purchaseinvoicedetails.ton',
                            'purchaseinvoicedetails.price','purchaseinvoicedetails.total','purchaseinvoicedetails.id',
                            'purchaseinvoicedetails.feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount','receivings.id as recid','receivings.DocumentNumber as docno'
                            ]);

        return datatables()->of($data)->addIndexColumn()->toJson();
    }
    public function pigetotalpodetiails($id){
        $exist=PurchaseInvoice::where('poid',$id)->exists();
        switch ($exist) {
            case true:

                    //$totalamount=number_format(PurchaseInvoice::where('poid',$id)->latest()->first()->netpay,2);
                    $totalamount=number_format(PurchaseOrder::where('id',$id)->first()->netpay,2);
                break;
            
            default:
                $totalamount=0;
                $paymentreference=0;
                break;
        }
        
        return Response::json([
                                'success' => 200,
                                'exist' => $exist,
                                'totalamount' => $totalamount,
                                ]);

    }
    function pihistorypaymentrequestlist($po){
            
            $paiddata=receivingdetail::join('receivings','receivingdetails.HeaderId','receivings.id')
                                    ->join('purchaseinvoicedetails','receivings.id','purchaseinvoicedetails.grn')
                                    ->join('purchaseinvoices','purchaseinvoicedetails.purchaseinvoice_id','purchaseinvoices.id')
                                    ->select('purchaseinvoices.id','purchaseinvoices.docno as piv','purchaseinvoices.invoicedate','purchaseinvoices.invoicetype',
                                    'purchaseinvoices.paymentype',
                                    'purchaseinvoices.reference','purchaseinvoices.invoicedate','purchaseinvoices.voucherno','purchaseinvoices.mrc',
                                    'purchaseinvoices.invoiceno','purchaseinvoices.status','receivings.DocumentNumber as grv','receivings.Status as grvstatus')
                                    ->where('receivings.PoId',$po)
                                    ->where('receivingdetails.invoicestatus',1)
                                    ->distinct();

                                    //     $paiddata=receivingdetail::join('receivings','receivingdetails.HeaderId','receivings.id')
                                    // ->select(DB::raw('"" AS id'),DB::raw('"" AS piv'),DB::raw('"" AS invoicedate'),DB::raw('"" AS invoicetype'),DB::raw('"" AS paymentype'),
                                    // DB::raw('"" AS reference'),DB::raw('"" AS invoicedate'),DB::raw('"" AS voucherno'),DB::raw('"" AS mrc'),
                                    // DB::raw('"" AS invoiceno'),DB::raw('"paid" AS status'),'receivings.DocumentNumber AS grv')
                                    // ->where('receivings.PoId',$po)
                                    // ->where('receivingdetails.invoicestatus',1)
                                    // ->distinct();

            $recdetail=receivingdetail::join('receivings','receivingdetails.HeaderId','receivings.id')
                                    ->select(DB::raw('"" AS id'),DB::raw('"" AS piv'),DB::raw('"" AS invoicedate'),DB::raw('"" AS invoicetype'),DB::raw('"" AS paymentype'),
                                    DB::raw('"" AS reference'),DB::raw('"" AS invoicedate'),DB::raw('"" AS voucherno'),DB::raw('"" AS mrc'),
                                    DB::raw('"" AS invoiceno'),DB::raw('"Not-Paid" AS status'),'receivings.DocumentNumber AS grv','receivings.Status as grvstatus')
                                    ->where('receivings.PoId',$po)
                                    ->where('receivingdetails.invoicestatus',0)
                                    ->distinct();

                                    
            $data = $paiddata->union($recdetail)->get();

        return datatables()->of($data)->addIndexColumn()->toJson();
    }
    public function editepurchaseeinvloice($id){
        $payrequest=PurchaseInvoice::where('id',$id)->get();
        $poid=PurchaseInvoice::where('id',$id)->first()->poid;
        $supplier=PurchaseInvoice::where('id',$id)->first()->supplier;
        $reference=PurchaseInvoice::where('id',$id)->first()->reference;
        $po=PurchaseOrder::join('customers','purchaseorders.customers_id','customers.id')->where([['customers_id',$supplier],['status',3]])->orderby('purchaseorders.id','desc')->get(['purchaseorders.id','purchaseorders.porderno','customers.Name','customers.TinNumber']);
        $podata=PurchaseOrder::where('id',$poid)->get();
        $recievexist=false;
        $mrc=DB::table('mrcs')->where([['CustomerId', $supplier],['ActiveStatus','Active']])->get();
            $mrcadd=DB::table('mrcs')->where([['CustomerId', $supplier],['ActiveStatus','Active']])->get(['MRCNumber']);
            $mrcdef=DB::table('customers')->where([['id', $supplier],['MRCNumber','!=','']])->get(['MRCNumber']);
            $mrc = $mrcdef->union($mrcadd);
        $comiditylist= PurchaseInvoiceDetails::join('woredas','purchaseinvoicedetails.commodity','woredas.id')
                    ->join('zones','woredas.zone_id','zones.id')
                    ->join('regions','zones.Rgn_Id','regions.id')
                    ->join('uoms','purchaseinvoicedetails.uom','uoms.id')
                    ->join('receivings','purchaseinvoicedetails.grn','receivings.id')
                    ->orderby('purchaseinvoicedetails.grn','ASC')
                    ->where('purchaseinvoicedetails.purchaseinvoice_id',$id)
                    ->get([ DB::raw('CONCAT(regions.Rgn_Name," ", zones.Zone_Name," ",woredas.Woreda_Name) AS origin'),
                            'purchaseinvoicedetails.commodity as supplyworeda','purchaseinvoicedetails.reciveid as recidetid',
                            'purchaseinvoicedetails.grade','purchaseinvoicedetails.proccesstype','purchaseinvoicedetails.cropyear','purchaseinvoicedetails.nofbag',
                            'purchaseinvoicedetails.totalkg','purchaseinvoicedetails.bagwieght','purchaseinvoicedetails.netkg','purchaseinvoicedetails.ton',
                            'purchaseinvoicedetails.price','purchaseinvoicedetails.total','purchaseinvoicedetails.id',
                            'purchaseinvoicedetails.feresula','uoms.Name as uomname','uoms.id as uomid','uoms.uomamount','receivings.id as recid','receivings.DocumentNumber as docno'
                            ]);

        switch ($reference) {
            case 'PO':
                    $piid=[];
                    $aa=[0,1];
                    $pedetail=PurchaseInvoiceDetails::where('purchaseinvoice_id',$id)->get();
                                foreach($pedetail as $st){
                                    $piid[]=$st->grn;
                                }
                        $recievexist=receiving::where([['PoId',$poid],['Status','Confirmed']])->whereIn('InvoiceStatus',$aa)->exists();
                        switch ($recievexist) {
                            case true:
                            $pi=receiving::where([['PoId',$poid],['Status','Confirmed']])->whereIn('InvoiceStatus',$aa)->get();
                                foreach($pi as $st){
                                    $piid[]=$st->id;
                                }
                            
                            $intArray =  implode(', ', $piid);
                                break;
                            
                            default:
                                $intArray =  implode(', ', $piid);
                                break;
                        }   
                        
                            $grn=DB::select('SELECT receivings.id as recid,receivingdetails.id as recidetid,receivings.DocumentNumber as docno,receivingdetails.CommodityId as supplyworeda,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS origin,
                            receivingdetails.Grade as grade ,receivingdetails.ProcessType as proccesstype, receivingdetails.CropYear as cropyear ,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as uomamount,receivingdetails.NumOfBag as nofbag,receivingdetails.BagWeight as bagwieght,
                            receivingdetails.TotalKg as totalkg,receivingdetails.NetKg as netkg,receivingdetails.Feresula as feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType AND purchaseordersdetails.grade=receivingdetails.Grade) AS price,
                            (ROUND(@price*receivingdetails.Feresula,2)) AS total FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id  
                            left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.HeaderId IN ('.$intArray.') AND receivingdetails.HeaderId  
                            IN(SELECT receivings.id FROM receivings WHERE receivings.Status="Confirmed" AND receivings.PoId='.$poid.')');
                            
                break;
            
            default:
                $piid=0;
                $pidetid=0;
                $intArray=0;
                $grn=0;
                break;
        }
        
        return Response::json([
                        'success' => 200,
                        'recievexist'=>$recievexist,
                        'piid'=>$piid,
                        'intArray'=>$intArray,
                        'po' => $po,
                        'payrequest' => $payrequest,
                        'mrc' => $mrc,
                        'podata' => $podata,
                        'comiditylist' => $comiditylist,
                        'grn'=>$grn,
                    ]);
    }

    public function pipoinfo($id,$type){
            $storename='';
            $supplier='';
            $paidamount=0;
            $remainamount='';
            $ponetpay=0;
            $logic=0;
            $peid=PurchaseOrder::where('id',$id)->first()->purchasevaulation_id;
            $type=Purchasevaulation::where('id',$peid)->first()->type;
            $pedocno=Purchasevaulation::where('id',$peid)->first()->documentumber;
            $po=PurchaseOrder::where('id',$id)->get();
            $storeid=PurchaseOrder::where('id',$id)->first()->store;
            $potype=PurchaseOrder::where('id',$id)->first()->type;
            $customerid=PurchaseOrder::where('id',$id)->first()->customers_id;
            $customer=customer::where('id',$customerid)->get(['id','Code','Name','TinNumber']);
            $created_at=PurchaseOrder::where('id',$id)->first()->created_at;
            $createdAtInAddisAbaba = Carbon::createFromFormat('Y-m-d H:i:s', $created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A'); 
            $dataexist=PurchaseInvoice::where('poid',$id)->exists();
            $unapproveddata=PurchaseInvoice::where('poid',$id)->whereNotIn('status',[3,4,5])->exists();
            
            $piid=[];
            $pidetid=[];
            $intArray=0;
            $aa=[0,1,4];

            $piexist=receiving::where([['PoId',$id],['Status','Confirmed']])->whereIn('InvoiceStatus',$aa)->exists();
                switch ($piexist) {
                        case true:
                            $logic=1;
                            $pi=receiving::where([['PoId',$id],['Status','Confirmed']])->whereIn('InvoiceStatus',$aa)->get();
                                                    foreach($pi as $st){
                                                        $piid[]=$st->id;
                                                    }
                                $intArray =  implode(',', $piid);
                            break;
                                                    
                        default:
                            $logic=2;
                            $intArray=0; 
                            break;
                    }
                    
                        $grn=DB::select('SELECT receivings.id as recid,receivingdetails.id as recidetid,receivings.DocumentNumber as docno,receivingdetails.CommodityId as supplyworeda,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS origin,
                                receivingdetails.Grade as grade ,receivingdetails.ProcessType as proccesstype, receivingdetails.CropYear as cropyear ,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as uomamount,receivingdetails.NumOfBag as nofbag,receivingdetails.BagWeight as bagwieght,
                                receivingdetails.TotalKg as totalkg,receivingdetails.NetKg as netkg,receivingdetails.Feresula as feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType AND purchaseordersdetails.grade=receivingdetails.Grade) AS price,
                                (ROUND(@price*receivingdetails.Feresula,2)) AS total FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id  
                                left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.HeaderId IN ('.$intArray.') AND receivingdetails.HeaderId  
                                IN(SELECT receivings.id FROM receivings WHERE receivings.Status="Confirmed" AND receivings.PoId='.$id.')');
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
            
            return Response::json([
                'success' =>200,
                'logic'=>$logic,
                'piexist'=>$piexist,
                'pedocno'=>$pedocno,
                'unapproveddata'=>$unapproveddata,
                'createdAtInAddisAbaba'=>$createdAtInAddisAbaba,
                'dataexist'=>$dataexist,
                'piid'=>$piid,
                'intArray'=>$intArray,
                'po'=>$po,
                'supplier'=>$supplier,
                'storename'=>$storename,
                'type'=>$type,
                'peid'=>$peid,
                'customer'=>$customer,
                'grn'=>$grn,
        ]);
    }

    public function downloadpaymentinvoice($ids) 
    {
        $file_name=$pc=PurchaseInvoice::where('id',$ids)->first()->path;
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
    function getrecivaledata($id){
            // $recivedetail=receivingdetail::join('uoms','receivingdetails.NewUOMId','uoms.id')
            //                             ->join('receivings','receivingdetails.HeaderId','receivings.id')

            //                             ->where('receivingdetails.id',$id)->get(['receivingdetails.CropYear','receivingdetails.ProcessType','receivingdetails.Grade',
            //                         'receivingdetails.NumOfBag','uoms.id as uomid','uoms.Name as uomname','uoms.uomamount as uomamount','receivingdetails.NetKg','receivingdetails.NetKg','receivingdetails.Feresula',
            //                         'receivingdetails.TotalCost','receivingdetails.UnitCost'
                            
            //                     ]);

                $headerid=receivingdetail::where('id',$id)->first()->HeaderId;
                $poid=(int)receiving::where('id',$headerid)->first()->PoId;
                $id=(int)$id;
                $recivedetail=DB::select('SELECT receivings.id as recid,receivingdetails.id as recidetid,receivings.DocumentNumber as docno,receivingdetails.CommodityId as supplyworeda,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS origin,
                                receivingdetails.Grade as grade ,receivingdetails.ProcessType as proccesstype, receivingdetails.CropYear as cropyear ,uoms.id as uomid,uoms.Name as uomname,uoms.uomamount as uomamount,receivingdetails.NumOfBag as nofbag,receivingdetails.TotalKg as totalkg,
                                receivingdetails.BagWeight as bagwieght,receivingdetails.NetKg as netkg,receivingdetails.Feresula as feresula, @price:=(SELECT purchaseordersdetails.price FROM purchaseordersdetails WHERE purchaseordersdetails.purchaseorder_id=receivings.PoId AND purchaseordersdetails.itemid=receivingdetails.CommodityId AND purchaseordersdetails.cropyear=receivingdetails.CropYear AND purchaseordersdetails.proccesstype=receivingdetails.ProcessType) AS price,
                                (ROUND(@price*receivingdetails.Feresula,2)) AS total FROM receivingdetails INNER JOIN receivings ON receivingdetails.HeaderId=receivings.id left join woredas on receivingdetails.CommodityId = woredas.id  
                                left join zones on woredas.zone_id = zones.id left join regions on zones.Rgn_Id = regions.id left join uoms on receivingdetails.DefaultUOMId=uoms.id WHERE receivingdetails.id ='.$id);

            return Response::json([
                    'success' =>200,
                    'id' =>$id,
                    'poid' =>$poid,
                    'recivedetail' =>$recivedetail,
            ]);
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
        $vnumber=$request->voucherno;
        $invumber=$request->invoiceno;
        $mrcnum=$request->mrc;
        $idup=$request->payrid;
        $validator = Validator::make($request->all(), [
            'type' => ['required'],
            'referenceno' => ['required'],
            'commoditytype' => ['required'],
            'coffeesource' => ['required'],
            'coffestatus' => ['required'],
            'date' => ['required'],
            'paymentype' => ['required'],
            'invoicetype' => ['required'],
            'productype' => ['required'],
            'voucherno' => ['required','nullable',Rule::unique('purchaseinvoices')->where(function ($query) use($vnumber,$mrcnum) {
                return $query->where([['voucherno', $vnumber],['mrc', $mrcnum]]);
            })->ignore($idup)],
            'invoiceno' => ['required_if:invoicetype,Fiscal','nullable',Rule::unique('purchaseinvoices')->where(function ($query) use($invumber,$mrcnum) {
                return $query->where([['invoiceno', $invumber],['mrc', $mrcnum]]);
            })->ignore($idup)],
            'supplier' => ['required'],
            'productype' => ['required'],
            'mrc' => ['required_if:invoicetype,Fiscal'],
            'referenceno' => ['required_if:type,PO'],
            ]);
            $rules2=array(
                        'fevrow.*.evItemId' => 'required',
                        'fevrow.*.evcropyear' => 'required',
                        'fevrow.*.coffeproccesstype' => 'required',
                        'fevrow.*.directgrade' => 'required',
                        'fevrow.*.uom' => 'required',
                        'fevrow.*.nofbag' => 'required',
                        'fevrow.*.feresula' => 'required',
                        'fevrow.*.price' => 'required',
        );

        $v2= Validator::make($request->all(), $rules2);
        if($validator->passes() && $v2->passes()){
            $payrid = ($request->payrid === null || $request->payrid === '') ? 'EMPTY' : $request->payrid;
                $settingsval = DB::table('settings')->latest()->first();
                $inc=$settingsval->paymentrequestno+1;
                $fiscalyr=$settingsval->FiscalYear;
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userby=Auth()->user()->FullName;
                if($request->documentnumber==null){
                    $year=$fiscalyr-2000;
                    $addyear=$year+1;
                    $docPrefix=$settingsval->piprefix;
                    $docNum=$settingsval->pino;
                    $numberPadding=sprintf("%06d", $docNum);
                    $docNumber=$docPrefix.$numberPadding;
                    $docNumber=$docNumber.'/'.$year.'-'.$addyear;
                    $inc=$settingsval->pino+1;
                    $settingUpdate=setting::where('id',1)->update(['pino'=>$inc]);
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
                    
                    if (!empty($request->referenceno)) {
                        $poid=$request->referenceno;
                    }
                    else{
                        $poid=1;
                    }
            $pc=PurchaseInvoice::updateOrCreate(['id' =>$request->payrid], [
                            'docno'=>$docNumber,
                            'productype'=>$request->productype,
                            'reference'=>$request->type,
                            'poid'=>$poid,
                            'commoditype'=>$request->commoditytype,
                            'commoditysource'=>$request->coffeesource,
                            'commoditystatus'=>$request->coffestatus,
                            'invoicedate'=>$request->date,
                            'invoicetype'=>$request->invoicetype,
                            'paymentype'=>$request->paymentype,
                            'voucherno'=>$request->voucherno,
                            'invoiceno'=>$request->invoiceno,
                            'subtotal'=>$request->directsubtotali,
                            'tax'=>$request->directtaxi,
                            'withold'=>$request->directwitholdingAmntin,
                            'grandtotal'=>$request->directgrandtotali,
                            'netpay'=>$request->directnetpayin,
                            'istaxable'=>$request->directistaxable,
                            'mrc'=>$request->mrc,
                            'supplier'=>$request->supplier,
                            'memo'=>$request->memo,
                            'name'=>$originalname,
                            'path'=>$filePath,
                            'fiscalyear'=>$fiscalyr,
                            
                        ]);
                        switch ($payrid) {
                            case 'EMPTY':
                                $poid=PurchaseInvoice::latest()->first()->id;
                                $action='Created';
                                $stat='Draft';
                                break;
                                
                            default:
                                $action='Edited';
                                $stat='Draft';
                                $poid=$payrid;
                                break;
                        }
                        if($request->fevrow!=null){
                                $headertarray=[];
                            if (!empty($request->payrid)) {
                                        $cerids=[];
                                        $pidetid=[];
                                        foreach ($request->fevrow as $key => $value){
                                            $cerids[]=(int)$value['recivedetailid'];
                                        }
                                        $headerid=PurchaseInvoiceDetails::select('grn')->whereIn('reciveid',$cerids)->distinct()->get();
                                        foreach($headerid as $st){
                                                $pidetid[]=$st->grn;
                                            }
                                        
                                        $recdetails=receiving::whereIn('id',$pidetid)->update(['InvoiceStatus'=>4]);
                                        PurchaseInvoiceDetails::where('purchaseinvoice_id',$request->payrid)->delete();
                                }
                            
                            foreach ($request->fevrow as $key => $value){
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
                                $bagweigt=(float)$value['bagweight'];
                                $totalkg=(float)$value['totalkg'];
                                $ton=(float)$value['ton'];
                                $feresula=(float)$value['feresula'];
                                $price=(float)$value['price'];
                                $total=(float)$value['total'];
                                $recivedetailid=(int)$value['recivedetailid'];
                                $pedetials=PurchaseInvoiceDetails::updateOrCreate(['id' =>$detailid],[
                                            'purchaseinvoice_id'=>$poid,
                                            'grn'=>$grn,
                                            'reciveid'=>$recivedetailid,
                                            'commodity' =>$commodity,
                                            'grade'=>$grade,
                                            'proccesstype'=>$proccesstype,
                                            'cropyear'=>$cropyear,
                                            'uom'=>$uom,
                                            'nofbag'=>$nofbag,
                                            'netkg'=>$netkg,
                                            'ton'=>$ton,
                                            'price'=>$price,
                                            'total'=>$total,
                                            'feresula'=>$feresula,
                                            'bagwieght'=>$bagweigt,
                                            'totalkg'=>$totalkg,
                                ]);
                                $recdetails=receivingdetail::updateOrCreate(['id' =>$recivedetailid],[
                                            'invoicestatus'=>1,
                                ]);
                            } 
                            
                        }
                    $po=PurchaseInvoice::find($poid);
                    $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                    $userby=Auth()->user()->FullName;
                    $voidby=$userby.' on '.$day;
                    $poaction=new actions();
                    $poaction->action=$action;
                    $poaction->status=$stat;
                    $poaction->pagename='purchaseinvoice';
                    $poaction->user_id=Auth()->user()->id;
                    $poaction->time=$day;
                    $po->actions()->save($poaction);
                    
                return Response::json(['success' => 200]);

        }

        else if($validator->fails()){
                    return Response::json(['errors' => $validator->errors()]);
                }
                else if($v2->fails()){
                        return Response::json(['errorv2' => $v2->errors()->all()]);
                    }
    }

    public function pipayrvoid(Request $request){
            $validator = Validator::make($request->all(), [
                'Reason' => ['required'],
            ]);
            if ($validator->passes()){
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userby=Auth()->user()->FullName;
                $voidby=$userby.' on '.$day;
                $oldstatus=PurchaseInvoice::where('id',$request->povoidid)->first()->status;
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
                        
                        $ac='Back To Verify';
                        $prstatus='Verify';
                        $status=2;
                    break; 
                    default:
                            $ac='Refund';
                            $prstatus='Refund';
                            $status=5;
                        break;
                }
                
                try {
                    $pev=PurchaseInvoice::find($request->povoidid);
                    $pr=PurchaseInvoice::updateOrCreate(['id' =>$request->povoidid], [
                        'status' =>  $status,
                        'oldstatus' =>$oldstatus,
                        'isreviewed'=>0
                    ]);
                    $pevaction->action=$ac;
                    $pevaction->status=$prstatus;
                    $pevaction->user_id=Auth()->user()->id;
                    $pevaction->pagename='purchaseinvoice';
                    $pevaction->time=$day;
                    $pevaction->reason=$request->Reason;
                    $pev->actions()->save($pevaction);
                    $actions=actions::join('users','actions.user_id','=','users.id')
                        ->where([['pageid',$request->povoidid],['actions.pagename','purchaseinvoice']])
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
