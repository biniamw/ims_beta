<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\customer;
use App\Models\prd_bomchild;
use App\Models\store;
use App\Models\prd_bomdetail;
use App\Models\User;
use App\Models\uom;
use App\Models\prd_order;
use App\Models\prd_order_cert;
use App\Models\prd_order_detail;
use App\Models\prd_order_process;
use App\Models\prd_duration;
use App\Models\prd_biproduct;
use App\Models\prd_output;
use App\Models\com_certificate;
use App\Models\woreda_certificate;
use App\Models\actions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ProductionOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public $overagepercent;
    public $shortagepercent;

    public $disoveragepercent;
    public $disshortagepercent;

    public function __construct(){
        $this->overagepercent=10;
        $this->shortagepercent=0;

        $this->disoveragepercent=10;
        $this->disshortagepercent=0;
    }

    public function index(Request $request)
    {
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $currentdate=Carbon::today()->toDateString();
        $customercategory=["Customer","Customer&Supplier"];
        $customerdata = customer::orderBy("Name","ASC")->where("ActiveStatus","Active")->whereIn("CustomerCategory",$customercategory)->get();
        $bomdata = prd_bomchild::join('prd_boms','prd_bomchildren.prd_boms_id','prd_boms.id')->where('prd_bomchildren.Status',"Active")->where('prd_boms.Status',"Active")->get(['prd_bomchildren.id','prd_boms.BomNumber','prd_boms.BomName','prd_bomchildren.BomChildName']);
        //$origin=DB::select('SELECT woredas.id,CONCAT(zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.id>1');
        $origin=DB::select('SELECT woredas.id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,woredas.Type AS CommType FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.status="Active"');
        $storedata = store::where("id",'>',1)->where("ActiveStatus","Active")->orderBy("Name","ASC")->get();
        $storedatadytbl=DB::select('SELECT DISTINCT transactions.StoreId,stores.Name FROM transactions INNER JOIN stores ON transactions.StoreId=stores.id WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND stores.ActiveStatus="Active"');
        $uomdata=uom::orderBy("Name","ASC")->where("ActiveStatus","Active")->get();
        //$origindatasrc=DB::select('SELECT woredas.id,woredas.Woreda_Name AS Origin,"1" AS CommType FROM woredas WHERE woredas.id=1 UNION SELECT woredas.id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,"2" AS CommType FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.id>1');
        $origindatasrc=DB::select('SELECT woredas.id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin,woredas.Type AS CommType FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.status="Active"');
        $users = User::where("id",'>',1)->where("Status","Active")->orderBy("FullName","ASC")->get();
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fyear.' order by fiscalyear.FiscalYear DESC');
        $prdstoredata = store::where("id",'>',1)->where("ActiveStatus","Active")->orderBy("Name","ASC")->get();
        $locationdatasrc=DB::select('SELECT * FROM locations WHERE locations.ActiveStatus="Active" ORDER BY locations.Name ASC');
        $prdDetailDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.CommodityType AS CommTypeId,CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommodityTypeName FROM prd_order_details');
        $prdCommodityDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.woredas_id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Region FROM prd_order_details INNER JOIN woredas ON prd_order_details.woredas_id=woredas.id INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id');
        $prdGradeDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.woredas_id,prd_order_details.Grade,CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END AS GradeName FROM prd_order_details');
        $prdProcessTypeDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.woredas_id,prd_order_details.ProcessType FROM prd_order_details');
        $prdCropYearDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.woredas_id,prd_order_details.CropYear FROM prd_order_details');
        $prdStoreDataSrc=DB::select('SELECT DISTINCT prd_order_details.prd_orders_id,prd_order_details.woredas_id,prd_order_details.stores_id,stores.Name AS StoreName FROM prd_order_details INNER JOIN stores ON prd_order_details.stores_id=stores.id');
        $prepCoffeeTypeDataSrc=DB::select('SELECT prd_orders.id,woredas.id AS WId,CONCAT(zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin FROM prd_orders INNER JOIN woredas on prd_orders.woredas_id=woredas.id INNER JOIN zones on woredas.zone_id=zones.id');
        $prdUomDataSrc=uom::orderBy("Name","ASC")->where("ActiveStatus","Active")->get();
        $prdOrderDataSrc=DB::select('SELECT * FROM prd_order_certs');
        $prdSupplierDataSrc=DB::select('SELECT customers.id,customers.Code,customers.Name,customers.TinNumber,CONCAT(transactions.woredaId,transactions.Grade,transactions.ProcessType,transactions.CropYear,transactions.customers_id) AS MergedData FROM transactions LEFT JOIN customers ON transactions.SupplierId=customers.id WHERE transactions.SupplierId>0');
        $prdGrnNumberDataSrc=DB::select('SELECT transactions.GrnNumber,CONCAT(transactions.woredaId,transactions.Grade,transactions.ProcessType,transactions.CropYear,transactions.customers_id,transactions.SupplierId) AS MergedData FROM transactions LEFT JOIN customers ON transactions.SupplierId=customers.id WHERE transactions.SupplierId>0');
        $prdProductionDataSrc=DB::select('SELECT DISTINCT transactions.ProductionNumber,CONCAT(transactions.woredaId,transactions.Grade,transactions.ProcessType,transactions.CropYear,transactions.customers_id,transactions.CommodityType) AS MergedData FROM transactions WHERE transactions.CertNumber!="" OR transactions.ProductionNumber!=null');
        $prdCertNumberDataSrc=DB::select('SELECT DISTINCT transactions.CertNumber,CONCAT(transactions.woredaId,transactions.Grade,transactions.ProcessType,transactions.CropYear,transactions.customers_id,transactions.CommodityType,transactions.ProductionNumber) AS MergedData FROM transactions WHERE transactions.CertNumber!="" OR transactions.CertNumber!=null');
        $expdefaltuomDataSrc=uom::orderBy("Name","ASC")->where("ActiveStatus","Active")->get();
        $prdbiproduct=prd_biproduct::orderBy("BiProductName","ASC")->where("Status","Active")->get();

        if($request->ajax()) {
            return view('production.prdorder',["cusdatasrc"=>$customerdata,'bomdata'=>$bomdata,'origin'=>$origin,'currentdate'=>$currentdate,'storedata'=>$storedata,'storedatadytbl'=>$storedatadytbl,'uomdata'=>$uomdata,'origindatasrc'=>$origindatasrc,'users'=>$users,'fiscalyears'=>$fiscalyears,'prdstoredata'=>$prdstoredata,'locationdatasrc'=>$locationdatasrc,'prdDetailDataSrc'=>$prdDetailDataSrc,
            'prdCommodityDataSrc'=>$prdCommodityDataSrc,'prdGradeDataSrc'=>$prdGradeDataSrc,'prdProcessTypeDataSrc'=>$prdProcessTypeDataSrc,'prdCropYearDataSrc'=>$prdCropYearDataSrc,'prdStoreDataSrc'=>$prdStoreDataSrc,'prdUomDataSrc'=>$prdUomDataSrc,'prepCoffeeTypeDataSrc'=>$prepCoffeeTypeDataSrc,'prdOrderDataSrc'=>$prdOrderDataSrc,'expdefaltuomDataSrc'=>$expdefaltuomDataSrc,'prdbiproduct'=>$prdbiproduct,
            'prdSupplierDataSrc'=>$prdSupplierDataSrc,'prdGrnNumberDataSrc'=>$prdGrnNumberDataSrc,'prdProductionDataSrc'=>$prdProductionDataSrc,'prdCertNumberDataSrc'=>$prdCertNumberDataSrc])->renderSections()['content'];
        }
        else{
            return view('production.prdorder',["cusdatasrc"=>$customerdata,'bomdata'=>$bomdata,'origin'=>$origin,'currentdate'=>$currentdate,'storedata'=>$storedata,'storedatadytbl'=>$storedatadytbl,'uomdata'=>$uomdata,'origindatasrc'=>$origindatasrc,'users'=>$users,'fiscalyears'=>$fiscalyears,'prdstoredata'=>$prdstoredata,'locationdatasrc'=>$locationdatasrc,'prdDetailDataSrc'=>$prdDetailDataSrc,
            'prdCommodityDataSrc'=>$prdCommodityDataSrc,'prdGradeDataSrc'=>$prdGradeDataSrc,'prdProcessTypeDataSrc'=>$prdProcessTypeDataSrc,'prdCropYearDataSrc'=>$prdCropYearDataSrc,'prdStoreDataSrc'=>$prdStoreDataSrc,'prdUomDataSrc'=>$prdUomDataSrc,'prepCoffeeTypeDataSrc'=>$prepCoffeeTypeDataSrc,'prdOrderDataSrc'=>$prdOrderDataSrc,'expdefaltuomDataSrc'=>$expdefaltuomDataSrc,'prdbiproduct'=>$prdbiproduct,
            'prdSupplierDataSrc'=>$prdSupplierDataSrc,'prdGrnNumberDataSrc'=>$prdGrnNumberDataSrc,'prdProductionDataSrc'=>$prdProductionDataSrc,'prdCertNumberDataSrc'=>$prdCertNumberDataSrc]);
        }
    }

    public function prdorderlist($fyear)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $prdorderdatalist=DB::select('SELECT prd_orders.*,CASE WHEN prd_orders.CompanyType=1 THEN "Owner" WHEN prd_orders.CompanyType=2 THEN "Customer" END AS CompanyTypes,customers.Name AS CustomerName,customers.TinNumber,prd_bomchildren.BomChildName FROM prd_orders INNER JOIN customers ON prd_orders.customers_id=customers.id INNER JOIN prd_bomchildren ON prd_orders.prd_bomchildren_id=prd_bomchildren.id WHERE prd_orders.FiscalYear='.$fyear.' ORDER BY prd_orders.id DESC');
        if(request()->ajax()) {
            return datatables()->of($prdorderdatalist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $prdedit='';
                $prdvoid='';
                $prdundovoid='';
                $prdabort='';
                $prdundoabort='';
                $prdratio='';
                if($data->Status=='Void'||$data->Status=='Void(Pending)'||$data->Status=='Void(Draft)'||$data->Status=='Void(Ready)'){
                    if($user->can('BOM-Delete')){
                        $prdundovoid='<a class="dropdown-item prdOrderUndoVoid" onclick="prdOrderUndoVoidFn('.$data->id.')" data-id="'.$data->id.'" id="undovoidbtn'.$data->id.'" title="Open production order undo void confirmation">
                                <i class="fa fa-undo"></i><span> Undo Void</span>  
                            </a>';
                    }
                    $prdedit='';
                    $prdvoid='';
                    $prdabort='';
                    $prdundoabort='';
                    $prdratio='';
                }
                else if($data->Status=='On-Production'){
                    if($user->can('BOM-Edit')){
                        $prdedit='<a class="dropdown-item prdOrderEdit" onclick="prdOrderEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn'.$data->id.'" title="Open production order edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                    }
                    if($user->can('BOM-Delete')){
                        $prdabort='<a class="dropdown-item prdOrderAbort" onclick="prdOrderAbortFn('.$data->id.')" data-id="'.$data->id.'" id="voidbtn'.$data->id.'" title="Open production order abort confirmation">
                                <i class="fa-solid fa-ban"></i><span> Abort</span>  
                            </a>';
                    }
                    if($user->can('BOM-Edit')){
                        $prdratio='<a class="dropdown-item prdRatio" onclick="prdRatioFn('.$data->id.')" data-id="'.$data->id.'" id="ratdteditbtn'.$data->id.'" title="Open production ratio page">
                            <i class="fa fa-plus"></i><span> Add/Edit Ratio</span>  
                        </a>';
                    }
                    $prdvoid='';
                    $prdundovoid='';
                }
                else if($data->Status=='Aborted'){
                    if($user->can('BOM-Delete')){
                        $prdundoabort='<a class="dropdown-item prdOrderUndoAbort" onclick="prdOrderUndoAbortFn('.$data->id.')" data-id="'.$data->id.'" id="undovoidbtn'.$data->id.'" title="Open production order undo abort confirmation">
                                <i class="fa fa-undo"></i><span> Undo Abort</span>  
                            </a>';
                    }
                    $prdedit='';
                    $prdvoid='';
                    $prdabort='';
                    $prdundovoid='';
                    $prdratio='';
                }
                else if($data->Status=='Production-Finished'){ 
                    $prdedit='';
                    $prdvoid='';
                    $prdabort='';
                    $prdundovoid='';
                    $prdundoabort='';
                    $prdratio='';
                }
                else{
                    if($user->can('BOM-Edit')){
                        $prdedit='<a class="dropdown-item prdOrderEdit" onclick="prdOrderEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn'.$data->id.'" title="Open production order edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                    }
                    if($user->can('BOM-Delete')){
                        $prdvoid='<a class="dropdown-item prdOrderVoid" onclick="prdOrderVoidFn('.$data->id.')" data-id="'.$data->id.'" id="voidbtn'.$data->id.'" title="Open production order void confirmation">
                                <i class="fa fa-trash"></i><span> Void</span>  
                            </a>';
                    }
                    if($user->can('BOM-Edit')){
                        $prdratio='<a class="dropdown-item prdRatio" onclick="prdRatioFn('.$data->id.')" data-id="'.$data->id.'" id="ratdteditbtn'.$data->id.'" title="Open production ratio page">
                            <i class="fa fa-plus"></i><span> Add/Edit Ratio</span>  
                        </a>';
                    }
                    $prdundovoid='';
                    $prdabort='';
                    $prdundoabort='';
                }
                
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item prdOrderInfo" onclick="prdOrderInfoFn('.$data->id.')" data-id="'.$data->id.'" id="dtinfobtn'.$data->id.'" title="Open production order information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$prdedit.'
                        '.$prdratio.'
                        '.$prdvoid.'
                        '.$prdundovoid.'
                        '.$prdabort.'
                        '.$prdundoabort.'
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->recId;
        $findid=$request->recId;
        $prdorderst=prd_order::find($findid);
        $statusval=$prdorderst->Status ?? "None";
        $companytype=$request->CompanyType;
        $PoDocumentNumber=null;
        $additionalDoc=null;
        $customerid=1;
        $currentdocnum=null;
        $actions=null;
        $cerids=[];
        $detids=[];
        $commstflag=0;
        
        if($companytype==1){
            $prdorder = prd_order::where('CompanyType',1)->latest()->first();
            $PoDocumentNumber=$settings->PrdOwnerPrefix.sprintf("%03d",($prdorder->CurrentDocumentNumber ?? 0)+1)."/".($settings->FiscalYear-2000)."-".($settings->FiscalYear-1999);
            $currentdocnum=($prdorder->CurrentDocumentNumber ?? 0)+1;

            if($findid!=null){
                $prdorderdata = prd_order::where('id',$findid)->latest()->first();
                if($prdorderdata->CompanyType==2){
                    $prdorderedt = prd_order::where('CompanyType',1)->latest()->first();
                    $PoDocumentNumber=$settings->PrdOwnerPrefix.sprintf("%03d",($prdorderedt->CurrentDocumentNumber ?? 0)+1)."/".($settings->FiscalYear-2000)."-".($settings->FiscalYear-1999);
                    $currentdocnum=($prdorderedt->CurrentDocumentNumber ?? 0)+1;
                }
                if($prdorderdata->CompanyType==1){
                    $PoDocumentNumber=$prdorderdata->ProductionOrderNumber;
                    $currentdocnum=$prdorderdata->CurrentDocumentNumber;
                }
            }
        }
        else if($companytype==2){
            $prdorder = prd_order::where('CompanyType',2)->latest()->first();
            $PoDocumentNumber=$settings->PrdCustomerPrefix.sprintf("%03d",($prdorder->CurrentDocumentNumber ?? 0)+1)."/".($settings->FiscalYear-2000)."-".($settings->FiscalYear-1999);
            $currentdocnum=($prdorder->CurrentDocumentNumber ?? 0)+1;

            if($findid!=null){
                $prdorderdata = prd_order::where('id',$findid)->latest()->first();
                if($prdorderdata->CompanyType==1){
                    $prdorderedt = prd_order::where('CompanyType',2)->latest()->first();
                    $PoDocumentNumber=$settings->PrdOwnerPrefix.sprintf("%03d",($prdorderedt->CurrentDocumentNumber ?? 0)+1)."/".($settings->FiscalYear-2000)."-".($settings->FiscalYear-1999);
                    $currentdocnum=($prdorderedt->CurrentDocumentNumber ?? 0)+1;
                }
                if($prdorderdata->CompanyType==2){
                    $PoDocumentNumber=$prdorderdata->ProductionOrderNumber;
                    $currentdocnum=$prdorderdata->CurrentDocumentNumber;
                }
            }
        }
       
        $validator = Validator::make($request->all(),[
            'CompanyType' => 'required',
            'Customer' => 'required_if:CompanyType,2',
            //'CustomerRepresentativeName' => 'required_if:CompanyType,2',
            //'CustomerRepresentativePhoneNumber' => 'required_if:CompanyType,2',
            'ProductionOutputType' => 'required',
            'BillOfMaterial' => 'required',
            'ExpectedFinalAmount' => 'nullable|numeric|min:0',
            'Commodity' => 'required',
            'Grade' => 'required',
            'ProcessType' => 'required',
            'OrderDate' => 'required',
            'Deadline' => 'required',
            'ContractNumber' => ['nullable',Rule::unique('prd_orders')->where(function ($query){
                })->ignore($findid)
            ],
            'Moisture' => 'nullable|numeric|min:0',
            'WaterActivity' => 'nullable|numeric|min:0',
            'DefectCount' => 'nullable|numeric|min:0',
            'FrontSideBagLabel' => 'nullable|string|max:65535',
            'BackSideBagLabel' => 'nullable|string|max:65535',
            'AdditionalInstruction' => 'nullable|string|max:65535',
            'AssignedPersonnel' => 'required',
            'AdditionalFile'=> 'nullable|mimes:pdf,jpg,jpeg,png',
            'Remark' => 'nullable|string|max:65535',
        ]);

        $cerules=array(
            'cerrow.*.CertNumber' => 'required',
            'cerrow.*.CerUom' => 'required',
            'cerrow.*.NumofBag' => 'required',
            'cerrow.*.GrainPro' => 'required',
        );

        $rules=array(
            'row.*.CommType' => 'required',
            'row.*.Origin' => 'required',
            'row.*.Grade' => 'required',
            'row.*.ProcessType' => 'required',
            'row.*.CropYear' => 'required',
            'row.*.store' => 'required',
            'row.*.Uom' => 'required',
            'row.*.Quantity' => 'required|gt:0',
        );

        $v1= Validator::make($request->all(), $cerules);
        $v2= Validator::make($request->all(), $rules);

        
        if($request->row == null && ($statusval=="None" || $statusval=="Draft" || $statusval=="Pending")){
            $commstflag=0;
        }
        if($request->row == null && $statusval=="Ready"){
            $commstflag=1;
        }

        if($validator->passes() && $v1->passes() && $v2->passes() && $commstflag==0){
            try
            {
                if ($request->file('AdditionalFile')) {
                    $file = $request->file('AdditionalFile');
                    $additionalDoc = "Prd".time().".".$request->file('AdditionalFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/ProductionOrderDocument';
                    $pathnameIdentification='/storage/uploads/ProductionOrderDocument/'.$additionalDoc;
                    $file->move($pathIdentification, $additionalDoc);
                }
                if($request->file('AdditionalFile')==''){
                    $additionalDoc=$request->additionalfilelbl;
                }

                if($request->CompanyType==1){
                    $customerid=1;
                }
                if($request->CompanyType==2){
                    $customerid=$request->Customer;
                }

                $DbData = prd_order::where('id',$findid)->first();
                $BasicVal = [
                    'ProductionOrderNumber' => $PoDocumentNumber,
                    'CompanyType' => $request->CompanyType,
                    'customers_id' => $customerid,
                    'RepName' => $request->CustomerRepresentativeName,
                    'RepPhone' => $request->CustomerRepresentativePhoneNumber,
                    'OutputType' => $request->ProductionOutputType,
                    'prd_bomchildren_id' => $request->BillOfMaterial,
                    'ExpectedAmount' => $request->ExpectedFinalAmount,
                    'woredas_id' => $request->Commodity,
                    'Grade' => $request->Grade,
                    'ProcessType' => $request->ProcessType,
                    'Symbol' => Str::upper($request->Symbol),
                    'OrderDate' => $request->OrderDate,
                    'Deadline' => $request->Deadline,
                    'GrainPro' => $request->GrainPro,
                    'ContractNumber' => $request->ContractNumber,
                    'SieveSize' => $request->ScreenSize,
                    'CGrade' => $request->CGrade,
                    'ThickCoffee' => $request->ThickCoffee,
                    'Moisture' => $request->Moisture,
                    'WaterActivity' => $request->WaterActivity,
                    'DefectCount' => $request->DefectCount,
                    'FrontSideBagLabel' => $request->FrontSideBagLabel,
                    'BackSideBagLabel' => $request->BackSideBagLabel,
                    'AdditionalInstruction' => $request->AdditionalInstruction,
                    'users_id' => $request->AssignedPersonnel,
                    'AdditionalFile' => $additionalDoc,
                    'Remark' => $request->Remark,
                    'FiscalYear' => $fyear,
                    'CurrentDocumentNumber' => $currentdocnum,
                ];

                $CreateData = ['Status'=>"Draft"];
                $UpdateData = ['updated_at'=>Carbon::now()];

                $prdorderdb = prd_order::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $UpdateData : $CreateData),
                );

                if($request->cerrow!=null){
                    foreach ($request->cerrow as $key => $cvalue){
                        $cerids[]=$cvalue['cid'];
                    }
                    prd_order_cert::where('prd_order_certs.prd_orders_id',$prdorderdb->id)->whereNotIn('id',$cerids)->delete();
                    foreach ($request->cerrow as $key => $cvalue){
                        prd_order_cert::updateOrCreate(['id' => $cvalue['cid']],
                        [
                            'prd_orders_id'=>$prdorderdb->id,
                            'CertificateNumber'=>$cvalue['CertNumber'],
                            'uoms_id'=>$cvalue['CerUom'],
                            'NumofBag'=>$cvalue['NumofBag'],
                            'GrainPro'=>$cvalue['GrainPro'],
                        ]);
                    }
                }

                

                if($findid!=null && $request->cerrow==null){
                    prd_order_cert::where('prd_order_certs.prd_orders_id',$findid)->delete();
                }
                
                if($findid==null){
                    $actions="Created";
                }
                else if($findid!=null){
                    $actions="Edited";
                }
                actions::insert(['user_id'=>$userid,'pageid'=>$prdorderdb->id,'pagename'=>"prdorder",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' =>1]);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }

        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
        if($v1->fails())
        {
            return response()->json(['errorv1'=> $v1->errors()->all()]);
        }
        if($request->cerrow==null)
        {
            return Response::json(['ceremptyerror'=> 462]);
        }
        if($commstflag==1)
        {
            return Response::json(['comemptyerror'=> 462]);
        }
        if($v2->fails())
        {
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
    }

    public function saveRatio(Request $request){
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $suppcnt=0;
        $grnnumcnt=0;
        $prdnumcnt=0;
        $cernumcnt=0;
        $detids=[];
        $customerid=$request->ratioCustomerId;
        $recordid=$request->ratioRecId;
        $optType=$request->ratioOperationtypes;
        $actions="";

        $rules=array(
            'row.*.CommType' => 'required',
            'row.*.Origin' => 'required',
            'row.*.Grade' => 'required',
            'row.*.ProcessType' => 'required',
            'row.*.CropYear' => 'required',
            'row.*.store' => 'required',
            'row.*.Uom' => 'required',
            'row.*.Quantity' => 'required|gt:0',
        );

        $v2= Validator::make($request->all(), $rules);

        if($request->row!=null){

            foreach ($request->row as $key => $value){
                $suppid=$value['Supplier']??0;
                $grnnum=$value['GrnNumber']??"";
                $cernum=$value['CertificateNum']??"";
                $prdnum=$value['ProductionNum']??"";
                if($suppid==0 && $request->customers_id==1 && ($value['CommType']==1 || $value['CommType']==4)){
                    $suppcnt+=1;
                }
                if($grnnum=="" && $request->customers_id==1 && ($value['CommType']==1 || $value['CommType']==4)){
                    $grnnumcnt+=1;
                }
                if($cernum=="" && $request->customers_id==1 && ($value['CommType']==2 || $value['CommType']==3 || $value['CommType']==5 || $value['CommType']==6)){
                    $cernumcnt+=1;
                }
                if($prdnum=="" && $request->customers_id==1 && ($value['CommType']==2 || $value['CommType']==3 || $value['CommType']==5 || $value['CommType']==6)){
                    $prdnumcnt+=1;
                }
            }
        }
        if($v2->passes() && $request->row!=null && $suppcnt==0 && $grnnumcnt==0 && $prdnumcnt==0 && $cernumcnt==0){
            try
            {
                foreach ($request->row as $key => $value){
                    $detids[]=$value['id'];
                }
                prd_order_detail::where('prd_order_details.prd_orders_id',$recordid)->whereNotIn('id',$detids)->delete();
                foreach ($request->row as $key => $value){
                    prd_order_detail::updateOrCreate(['id' => $value['id']],
                    [ 
                        'prd_orders_id'=>$recordid,
                        'CommodityType'=>$value['CommType'],
                        'woredas_id' =>(int)$value['Origin'],
                        'Grade'=>(int)$value['Grade'],
                        'ProcessType'=>$value['ProcessType'],
                        'CropYear'=>(int)$value['CropYear'],
                        'Symbol'=> Str::upper($value['Symbols']),
                        'SupplierId'=>$value['Supplier']??"",
                        'GrnNumber'=>$value['GrnNumber']??"",
                        'ProductionNumber'=>$value['ProductionNum']??"",
                        'CertNumber'=>$value['CertificateNum']??"",
                        'stores_id'=>(int)$value['store'],
                        'uoms_id'=>(int)$value['Uom'],
                        'Quantity'=>(float)$value['Quantity'],
                        'QuantityInKG'=>(float)$value['QtyConverted'],
                        'UnitCost'=>(float)$value['UnitPrice']??0,
                        'TotalCost'=>(float)$value['TotalPrice']??0,
                        'UomFactor'=>(float)$value['uomfactor'],
                        'Remark'=>$value['Remark']
                    ]);
                }

                if($optType==1){
                    $actions="Ratio-Created";
                }
                else if($optType==2){
                    $actions="Ratio-Edited";
                }
                actions::insert(['user_id'=>$userid,'pageid'=>$recordid,'pagename'=>"prdorder",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);

                return Response::json(['success' =>1]);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if($request->row==null)
        {
            return Response::json(['emptyerror'=> 462]);
        }
        if($v2->fails())
        {
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
        if($suppcnt>0)
        {
            return response()->json(['suppcnt'=> 460]);
        }
        if($grnnumcnt>0)
        {
            return response()->json(['grnnumcnt'=> 461]);
        }
        if($cernumcnt>0)
        {
            return response()->json(['cernumcnt'=> 462]);
        }
        if($prdnumcnt>0)
        {
            return response()->json(['prdnumcnt'=> 462]);
        }
    }

    public function showPrdOrder($id){
        $datefromval=0;
        $totalrationqnt=0;
        $prdorders=prd_order::join('customers','prd_orders.customers_id','customers.id')
        ->join('prd_bomchildren','prd_orders.prd_bomchildren_id','prd_bomchildren.id')
        ->join('woredas','prd_orders.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('users','prd_orders.users_id','users.id')
        ->where('prd_orders.id',$id)
        ->get(['prd_orders.*','prd_orders.OutputType AS PrdOutputType',DB::raw('CASE WHEN prd_orders.CompanyType=1 THEN "Owner" WHEN prd_orders.CompanyType=2 THEN "Customer" END AS CompanyTypes'),
            DB::raw('CONCAT(zones.Zone_Name," , ",woredas.Woreda_Name) AS Commodities'),
            DB::raw('CASE WHEN GrainPro=0 THEN "No" WHEN GrainPro=1 THEN "Yes" END AS GrainPros'),
            DB::raw('CASE WHEN prd_orders.OutputType=1 THEN "Commodity" END AS OutputType'),DB::raw('CASE WHEN prd_orders.Grade=100 THEN "UG (Under Grade)" WHEN prd_orders.Grade=101 THEN "NG (No Grade)" WHEN prd_orders.Grade=102 THEN "Peaberry Coffee" ELSE prd_orders.Grade END AS Grades'),
            DB::raw('IFNULL(prd_orders.ExportRemark,"") AS ExportRemark'),DB::raw('IFNULL(prd_orders.RejectRemark,"") AS RejectRemark'),DB::raw('IFNULL(prd_orders.WastageRemark,"") AS WastageRemark'),
            'customers.Name AS CustomerName','customers.TinNumber','customers.Code AS CustomerCode','customers.PhoneNumber','customers.OfficePhone','customers.EmailAddress','prd_bomchildren.BomChildName','users.FullName'
        ]);

        $prdcerorder=prd_order_cert::join('uoms','prd_order_certs.uoms_id','uoms.id')
        ->where('prd_order_certs.prd_orders_id',$id)
        ->get(['prd_order_certs.*','uoms.Name AS UomName',DB::raw('CASE WHEN GrainPro=2 THEN "No" WHEN GrainPro=1 THEN "Yes" END AS GrainPros'),
            DB::raw('(SELECT COUNT(prd_outputs.id) FROM prd_outputs WHERE prd_outputs.CertificationId=prd_order_certs.id) AS TotalCerCount')
        ]);

        $woredacer= woreda_certificate::join('com_certificates','woreda_certificates.com_certificates_id','com_certificates.id')
        ->where('woreda_certificates.woredas_id',$prdorders[0]->woredas_id)->get(['com_certificates.Certification']);

        $prdorderdetails=prd_order_detail::join('prd_orders','prd_order_details.prd_orders_id','prd_orders.id')
        ->join('woredas','prd_order_details.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_order_details.uoms_id','uoms.id')
        ->join('stores','prd_order_details.stores_id','stores.id')
        ->leftJoin('customers','prd_order_details.SupplierId','customers.id')
        ->where('prd_order_details.prd_orders_id',$id)
        ->orderBy('prd_order_details.id','ASC')
        ->get(['prd_orders.OrderDate','prd_orders.ProductionStartDate','prd_order_details.*','prd_order_details.id AS PrdDetailId',
            DB::raw('CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommodityTypeName'),
            DB::raw('CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END AS GradeName'),
            'prd_order_details.SupplierId','customers.Code','customers.Name AS SupplierName','customers.TinNumber','prd_order_details.Quantity','prd_order_details.QuantityInKG','prd_order_details.UnitCost','prd_order_details.TotalCost',
            DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),DB::raw('IFNULL(prd_order_details.Remark,"") AS PrdDetailRemark'),DB::raw('IFNULL(prd_order_details.Symbol,"") AS Symbol'),
            'uoms.Name AS UomName','uoms.uomamount','uoms.bagweight','stores.Name AS StoreName',
            DB::raw('(SELECT COALESCE(SUM(prd_order_processes.QuantityByKg),0) FROM prd_order_processes WHERE prd_order_processes.prd_order_details_id=prd_order_details.id) AS TotalQuantityByKg')
        ]);

        $prdoutputs=prd_output::where('prd_outputs.prd_orders_id',$id)
        ->orderBy('prd_outputs.OutputType','ASC')
        ->orderBy('prd_outputs.id','ASC')
        ->get(['prd_outputs.*',DB::raw('IF(prd_outputs.FullUomId IS NULL OR prd_outputs.FullUomId="",0,prd_outputs.FullUomId) AS FullUomId'),
        DB::raw('IF(prd_outputs.PartialUomId IS NULL OR prd_outputs.PartialUomId="",0,prd_outputs.PartialUomId) AS PartialUomId'),DB::raw('IFNULL(prd_outputs.Inspection,"") AS InspectionData')]);

        $prdprocessdata=prd_order_process::join('prd_order_details','prd_order_processes.prd_order_details_id','prd_order_details.id')
        ->join('locations','prd_order_processes.LocationId','locations.id')
        ->join('prd_orders','prd_order_details.prd_orders_id','prd_orders.id')
        ->join('woredas','prd_order_details.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_order_details.uoms_id','uoms.id')
        ->join('uoms AS uomprocess','prd_order_processes.uoms_id','uomprocess.id')
        ->join('stores','prd_order_details.stores_id','stores.id')
        ->where('prd_order_details.prd_orders_id',$id)
        ->orderBy('prd_order_details.id','ASC')
        ->get(['prd_orders.OrderDate','prd_orders.ProductionStartDate','prd_order_processes.*','prd_order_processes.Date AS ProcDate','locations.Name AS LocationName','prd_order_details.*','prd_order_details.id AS PrdDetailId',
            DB::raw('CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommodityTypeName'),
            DB::raw('CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END AS GradeName'),
            DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),DB::raw('IFNULL(prd_order_details.Remark,"") AS Remark'),DB::raw('IFNULL(prd_order_details.Symbol,"") AS Symbol'),
            'prd_order_details.CommodityType AS CommDetType','prd_order_details.woredas_id AS CommDetRegion','prd_order_details.Grade AS CommDetGrade','prd_order_details.ProcessType AS CommDetProcessType','prd_order_details.CropYear AS CommDetCropYear','prd_order_details.stores_id AS CommDetStoreId',
            'uoms.Name AS UomName','uoms.uomamount','uoms.bagweight','stores.Name AS StoreName',DB::raw('IFNULL(prd_order_processes.Remark,"")  AS ProcRemark'),'prd_order_processes.id AS ProcId',
            'uomprocess.Name AS ProcUomName','uomprocess.uomamount AS ProcUomAmount','uomprocess.bagweight AS ProcBagWeight','prd_order_processes.uoms_id AS ProcUomId'
        ]);

        $getratioqnt=DB::select('SELECT COALESCE(SUM(prd_order_processes.QuantityByKg),0) AS TotalQuantityByKg FROM prd_order_processes WHERE prd_order_processes.prd_orders_id='.$id);
        $totalrationqnt=$getratioqnt[0]->TotalQuantityByKg ?? 0;
        
        $activitydata=actions::join('users','actions.user_id','users.id')
        ->where('actions.pagename',"prdorder")
        ->where('pageid',$id)
        ->orderBy('actions.id','DESC')
        ->get(['actions.*','users.FullName','users.username']);

        return response()->json(['prdorders'=>$prdorders,'prdcerorder'=>$prdcerorder,'woredacer'=>$woredacer,'prdorderdetails'=>$prdorderdetails,'prdoutputs'=>$prdoutputs,'prdprocessdata'=>$prdprocessdata,'totalrationqnt'=>$totalrationqnt,'activitydata'=>$activitydata]);       
    }

    public function showPrdOrderDetail($id)
    {
        $prdorderdetaildata=prd_order_detail::join('woredas','prd_order_details.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_order_details.uoms_id','uoms.id')
        ->join('stores','prd_order_details.stores_id','stores.id')
        ->leftJoin('customers','prd_order_details.SupplierId','customers.id')
        ->where('prd_order_details.prd_orders_id',$id)
        ->orderBy('prd_order_details.id','ASC')
        ->get(['prd_order_details.*',DB::raw('CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommType'),DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),
            DB::raw('IFNULL(prd_order_details.Remark,"") AS Remark'),DB::raw('IFNULL(prd_order_details.Symbol,"") AS Symbol'),'uoms.Name AS UomName','stores.Name AS StoreName',
            'customers.Name AS SupplierName',DB::raw('IFNULL(prd_order_details.GrnNumber,"") AS GrnNumber'),DB::raw('IFNULL(prd_order_details.CertNumber,"") AS CertNumber')
        ]);

        return datatables()->of($prdorderdetaildata)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }
    
    public function showPrdProcess($id)
    {
        $prdprocessdetaildata=prd_order_process::join('prd_order_details','prd_order_processes.prd_order_details_id','prd_order_details.id')
        ->join('locations','prd_order_processes.LocationId','locations.id')
        ->join('prd_orders','prd_order_details.prd_orders_id','prd_orders.id')
        ->join('woredas','prd_order_details.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_order_details.uoms_id','uoms.id')
        ->join('uoms AS uomprocess','prd_order_processes.uoms_id','uomprocess.id')
        ->join('stores','prd_order_details.stores_id','stores.id')
        ->where('prd_order_processes.prd_orders_id',$id)
        ->orderBy('prd_order_processes.prd_order_details_id','ASC')
        ->get(['prd_orders.OrderDate','prd_orders.ProductionStartDate','prd_order_processes.*','prd_order_processes.Date AS ProcDate','locations.Name AS LocationName','prd_order_details.*','prd_order_details.id AS PrdDetailId',
            DB::raw('CONCAT("Type: ",CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END,"   |   Region, Zone, Woreda:",regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name,"   |   Grade:",
            CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END,"   |   Process Type:",prd_order_details.ProcessType,"  |   Crop Year:",
            prd_order_details.CropYear,"  |   Symbol:",prd_order_details.Symbol,"  |   Store:",stores.Name,"  |   Quantity:",prd_order_details.Quantity," ",uoms.Name," | ",prd_order_details.QuantityInKG," KG","      |      Remark: ",IFNULL(prd_order_details.Remark,"")) AS AllRatioData'),
            DB::raw('CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommodityTypeName'),
            DB::raw('CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END AS GradeName'),
            DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),DB::raw('IFNULL(prd_order_details.Remark,"") AS Remark'),DB::raw('IFNULL(prd_order_details.Symbol,"") AS Symbol'),
            'uoms.Name AS UomName','uoms.uomamount','uoms.bagweight','stores.Name AS StoreName',DB::raw('IFNULL(prd_order_processes.Remark,"")  AS ProcRemark'),'prd_order_processes.id AS ProcId',
            'uomprocess.Name AS ProcUomName','uomprocess.uomamount AS ProcUomAmount','uomprocess.bagweight AS ProcBagWeight','prd_order_processes.uoms_id AS ProcUomId'
        ]);

        return datatables()->of($prdprocessdetaildata)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function show($id)
    {
        //
    }

    public function showPoBom($id){
        $bomdetaildata=prd_bomdetail::where('prd_bomchildren_id',$id)
        ->join('woredas','prd_bomdetails.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_bomdetails.uoms_id','uoms.id')
        ->orderBy('prd_bomdetails.id','ASC')
        ->get(['prd_bomdetails.*',DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),DB::raw('IFNULL(prd_bomdetails.Remark,"") AS Remark'),'uoms.Name AS UomName','uoms.uomamount']);
    
        return response()->json(['bomdetaildata'=>$bomdetaildata]);
    }

    public function calcComBalance(Request $request){
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $baseRecordId=$_POST['baseRecordId']??0;
        $commtype=$_POST['commtype']; 
        $origin=$_POST['origin']; 
        $grade=$_POST['grade']; 
        $processtype=$_POST['processtype']; 
        $cropyear=$_POST['cropyear']; 
        $storeval=$_POST['storeval']; 
        $uom=$_POST['uom']; 
        $cusOrOwner=$_POST['cusOrOwner']; 
        $supplierid=$_POST['supplierid']; 
        $grnnumber=$_POST['grnnumber']; 
        $prdordernumber=$_POST['prdordernumber']; 
        $certnumber=$_POST['certnumber']; 
        $uomfactor=0;
        $uombagweight=0;

        $baseRecordId = !empty($baseRecordId) ? $baseRecordId : 0;
        $supplierid = !empty($supplierid) ? $supplierid : 0;
        $grnnumber = !empty($grnnumber) ? $grnnumber : 0;
        $prdordernumber = !empty($prdordernumber) ? $prdordernumber : 0;
        $certnumber = !empty($certnumber) ? $certnumber : 0;

        $uomprop = uom::where('id',$uom)->first();
        $uomfactor= $uomprop->uomamount;
        $uombagweight= $uomprop->bagweight;
        $uomname= $uomprop->Name;

        if($commtype==1 || $commtype==4){
            $qtyonhandata=DB::select('SELECT ROUND((SUM(COALESCE(transactions.StockInNumOfBag,0))-SUM(COALESCE(transactions.StockOutNumOfBag,0))),2) AS AvailableBalanceBag,ROUND((SUM(COALESCE(transactions.StockInComm,0))-SUM(COALESCE(transactions.StockOutComm,0))),2) AS AvailableBalanceKg FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.StoreId='.$storeval.' AND transactions.TransactionsType IN("Beginning","Production","Undo-Abort") AND transactions.ItemType="Commodity" AND transactions.uomId='.$uom.' AND transactions.SupplierId='.$supplierid.' AND transactions.GrnNumber="'.$grnnumber.'" AND transactions.customers_id='.$cusOrOwner);
            $qtystockoutdata=DB::select('SELECT ROUND(SUM(COALESCE(transactions.StockOutNumOfBag,0)),2) AS StockOutBag,ROUND(SUM(COALESCE(transactions.StockOutComm,0)),2) AS StockOutKg FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.StoreId='.$storeval.' AND transactions.SupplierId='.$supplierid.' AND transactions.GrnNumber="'.$grnnumber.'" AND transactions.uomId='.$uom.' AND transactions.HeaderId='.$baseRecordId);
        }
        else if($commtype==2 || $commtype==3 || $commtype==5 || $commtype==6){
            $qtyonhandata=DB::select('SELECT ROUND((SUM(COALESCE(transactions.StockInNumOfBag,0))-SUM(COALESCE(transactions.StockOutNumOfBag,0))),2) AS AvailableBalanceBag,ROUND((SUM(COALESCE(transactions.StockInComm,0))-SUM(COALESCE(transactions.StockOutComm,0))),2) AS AvailableBalanceKg FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.StoreId='.$storeval.' AND transactions.TransactionsType IN("Beginning","Production","Undo-Abort") AND transactions.ItemType="Commodity" AND transactions.uomId='.$uom.' AND transactions.ProductionNumber="'.$prdordernumber.'" AND transactions.CertNumber="'.$certnumber.'" AND transactions.customers_id='.$cusOrOwner);
            $qtystockoutdata=DB::select('SELECT ROUND(SUM(COALESCE(transactions.StockOutNumOfBag,0)),2) AS StockOutBag,ROUND(SUM(COALESCE(transactions.StockOutComm,0)),2) AS StockOutKg FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.StoreId='.$storeval.' AND transactions.CertNumber="'.$certnumber.'" AND transactions.uomId='.$uom.' AND transactions.ProductionNumber="'.$prdordernumber.'" AND transactions.HeaderId='.$baseRecordId);
        }
        $averagecost=DB::select('SELECT ROUND((SUM(COALESCE(transactions.TotalCostComm,0)) / SUM(COALESCE(transactions.StockInComm,0))),2) AS AverageCost FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.StoreId='.$storeval.' AND transactions.TransactionsType IN("Beginning","Production","Undo-Abort") AND transactions.ItemType="Commodity" AND transactions.customers_id='.$cusOrOwner);
        $avcost=$averagecost[0]->AverageCost ?? 0;
        
        $avbalancekg=$qtyonhandata[0]->AvailableBalanceKg ?? 0;
        $avbalancebag=$qtyonhandata[0]->AvailableBalanceBag ?? 0;
        $avbalanceother=round(($avbalancekg/$uomfactor),2);

        $stockoutkg=$qtystockoutdata[0]->StockOutKg ?? 0;
        $stockoutbag=$qtystockoutdata[0]->StockOutBag ?? 0;
        $stockoutother=round(($stockoutkg/$uomfactor),2);

        return response()->json(['avbalancekg'=>$avbalancekg,'avbalancebag'=>$avbalancebag,'uomname'=>$uomname,'avbalanceother'=>$avbalanceother,'stockoutkg'=>$stockoutkg,'stockoutbag'=>$stockoutbag,'stockoutother'=>$stockoutother,'uomfactor'=>$uomfactor,'bagweight'=>$uombagweight,'avcost'=>$avcost]); 
    }

    public function calcPrepComBalance(Request $request){
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $baseRecordId=$_POST['baseRecordId']??0;
        $commtype=$_POST['commtype'];  
        $origin=$_POST['origin']; 
        $grade=$_POST['grade']; 
        $processtype=$_POST['processtype']; 
        $cropyear=$_POST['cropyear']; 
        $storeval=$_POST['storeval']; 
        $floormap=$_POST['floormap']; 
        $uom=$_POST['uom']; 
        $uomfactor=0;
        $uombagweight=0;
        $customerid=0;

        $baseRecordId = !empty($baseRecordId) ? $baseRecordId : 0;

        $prdorder=prd_order::find($baseRecordId);
        $customerid=$prdorder->customers_id;

        $uomprop = uom::where('id', $uom)->first();
        $uomfactor= $uomprop->uomamount;
        $uombagweight= $uomprop->bagweight;

        $qtyonhandata=DB::select('SELECT ROUND((SUM(COALESCE(transactions.StockInComm,0))-SUM(COALESCE(transactions.StockOutComm,0))),2) AS AvailableBalance FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.LocationId='.$floormap.' AND transactions.StoreId='.$storeval.' AND transactions.TransactionsType IN("Beginning","Production","Undo-Abort") AND transactions.customers_id='.$customerid);
        $avbalancekg=$qtyonhandata[0]->AvailableBalance ?? 0;
        $avbalanceother=round(($avbalancekg/$uomfactor),2);

        $qtystockoutdata=DB::select('SELECT ROUND(SUM(COALESCE(transactions.StockOutComm,0)),2) AS StockOut FROM transactions WHERE transactions.ItemType="Commodity" AND transactions.FiscalYear='.$fyear.' AND transactions.CommodityType='.$commtype.' AND transactions.woredaId='.$origin.' AND transactions.Grade='.$grade.' AND transactions.ProcessType="'.$processtype.'" AND transactions.CropYear='.$cropyear.' AND transactions.LocationId='.$floormap.' AND transactions.StoreId='.$storeval.' AND transactions.HeaderId='.$baseRecordId);
        $stockoutkg=$qtystockoutdata[0]->StockOut ?? 0;
        $stockoutother=round(($stockoutkg/$uomfactor),2);

        return response()->json(['avbalancekg'=>$avbalancekg,'avbalanceother'=>$avbalanceother,'stockoutkg'=>$stockoutkg,'stockoutother'=>$stockoutother,'uomfactor'=>$uomfactor,'uomid'=>$uom,'bagweight'=>$uombagweight]); 
    }

    public function getCommodityData(Request $request){
        $recordid=$_POST['recordid']; 
        $prdorderdetails=prd_order_detail::join('prd_orders','prd_order_details.prd_orders_id','prd_orders.id')
        ->join('woredas','prd_order_details.woredas_id','woredas.id')
        ->join('zones','woredas.zone_id','zones.id')
        ->join('regions','zones.Rgn_Id','regions.id')
        ->join('uoms','prd_order_details.uoms_id','uoms.id')
        ->join('stores','prd_order_details.stores_id','stores.id')
        ->where('prd_order_details.id',$recordid)
        ->orderBy('prd_order_details.id','ASC')
        ->get(['prd_orders.OrderDate','prd_orders.ProductionStartDate','prd_order_details.*','prd_order_details.id AS PrdDetailId',
        DB::raw('CASE WHEN prd_order_details.CommodityType=1 THEN "Arrival" WHEN prd_order_details.CommodityType=2 THEN "Export" WHEN prd_order_details.CommodityType=3 THEN "Reject" END AS CommodityTypeName'),
        DB::raw('CASE WHEN prd_order_details.Grade=100 THEN "UG (Under Grade)" WHEN prd_order_details.Grade=101 THEN "NG (No Grade)" WHEN prd_order_details.Grade=102 THEN "Peaberry Coffee" ELSE prd_order_details.Grade END AS GradeName'),
        DB::raw('CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin'),DB::raw('IFNULL(prd_order_details.Remark,"") AS Remark'),DB::raw('IFNULL(prd_order_details.Symbol,"") AS Symbol'),
        'uoms.Name AS UomName','uoms.uomamount','uoms.bagweight','stores.Name AS StoreName']);

        return response()->json(['prdorderdetails'=>$prdorderdetails]);
    }

    public function prdChangeToPending(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->pendingid;
        $prdorder=prd_order::find($findid);

        if($prdorder->Status=="Draft"){
            try{
                $prdorder->Status="Pending";
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Change to Pending",'status'=>"Change to Pending",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else{
            return Response::json(['statuserror' =>462]);
        }
    }

    public function prdBackToPending(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->backtopendingid;
        $prdorder=prd_order::find($findid);

        if($prdorder->Status=="Ready"){
            try{
                $prdorder->Status="Pending";
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Back to Pending",'status'=>"Back to Pending",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->BackToPendingComment",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else{
            return Response::json(['statuserror' =>462]);
        }
    }

    public function prdBackToDraft(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->commentid;
        $prdorder=prd_order::find($findid);

        $validator = Validator::make($request->all(),[
            'Comment' => 'required',
        ]);

        if($validator->passes()){
            if($prdorder->Status=="Pending"){
                try{
                    $prdorder->Status="Draft";
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Back to Draft",'status'=>"Back to Draft",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->Comment",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror' =>462]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function prdChangeToReady(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->readyid;
        $prdorder=prd_order::find($findid);
        $expectedamount=($prdorder->ExpectedAmount??0)*(int)100;

        $actualdata=0;
        $inserteddata=0;
        $shortageamount=0;
        $overageamount=0;
        $shortageerrorflag=0;
        $overageerrorflag=0;
        $shortageval=[];

        $varianceshortagecount=0;
        $varianceoveragecount=0;

        $varianceshortagecomm=[];
        $varianceoveragecomm=[];
        
        $countprdorder = prd_order_detail::where('prd_orders_id',$findid)->count();
        $getproductiondata=DB::select('SELECT COALESCE(SUM(prd_order_details.QuantityInKG),0) AS TotalKG FROM prd_order_details WHERE prd_order_details.prd_orders_id='.$findid);
        foreach($getproductiondata as $prdrow){
            $shortageamount=((float)$prdrow->TotalKG??0)*((int) 1 - ((float)$this->disshortagepercent / (int)100));
            $overageamount=((float)$prdrow->TotalKG??0)*((int) 1 + ((float)$this->disoveragepercent / (int)100));
        }

        if((float)$shortageamount < (float)$expectedamount){
            $shortageerrorflag+=1;
        }
        if((float)$overageamount > (float)$expectedamount){
            $overageerrorflag+=1;
        }
        //dd($expectedamount."    =   ".$overageamount);

        if($prdorder->Status=="Pending" && $countprdorder>0 && $expectedamount>0 && $shortageerrorflag==0 && $overageerrorflag==0){
            try{
                $prdorder->Status="Ready";
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Change to Ready",'status'=>"Change to Ready",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($expectedamount==0){
            return Response::json(['prdexperror' =>459]);
        }
        else if($shortageerrorflag>0){
            return Response::json(['prdshortageerr' =>460]);
        }
        else if($overageerrorflag>0){
            return Response::json(['prdoverageerr' =>461]);
        }
        else if($countprdorder==0){
            return Response::json(['prdordererror' =>462]);
        }
        else{
            return Response::json(['statuserror' =>463]);
        }
    }

    public function prdOrderVoid(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->voidid;
        $prdorder=prd_order::find($findid);
        $statusval=$prdorder->Status;

        $validator = Validator::make($request->all(),[
            'Reason' => 'required',
        ]);

        if($validator->passes()){
            if($prdorder->Status=="Draft" || $prdorder->Status=="Pending" || $prdorder->Status=="Ready"){
                try{
                    $prdorder->Status="Void(".$statusval.")";
                    $prdorder->OldStatus=$statusval;
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Void",'status'=>"Void",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->Reason",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function prdOrderUndoVoid(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->undovoidid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;

        if($prdorder->Status=="Void" || $prdorder->Status=="Void(Draft)" || $prdorder->Status=="Void(Pending)" || $prdorder->Status=="Void(Ready)"){
            try{
                $prdorder->Status=$oldstatusval;
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Undo Void",'status'=>"Undo Void",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($countprdorder==0)
        {
            return Response::json(['prdordererror' =>462]);
        }
        else{
            return Response::json(['statuserror' =>462]);
        }
    }

    public function saveProduction(Request $request){
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->productionId;
        $findid=$request->recId;
        $prdStatus=$request->prdStatusVal;
        
        $actions=null;
        $acstatus=null;
        $cerids=[];
        $detids=[];
        $adjdata=[];
        $commstflag=0;

        $validator = Validator::make($request->all(),[
            'ProductionStore' => 'required',
        ]);

        $rules=array(
            'preprow.*.prepDate' => 'required',
            'preprow.*.prepFloorMap' => 'required',
            'preprow.*.prepUom' => 'required',
            'preprow.*.prepQtyOnHand' => 'required|gt:0',
            'preprow.*.prepQuantity' => 'required|lte:preprow.*.prepQtyOnHand|gt:0',
            'preprow.*.prepQuantityInKg' => 'required|gt:0',
        );
        $v2= Validator::make($request->all(), $rules);

        if($validator->passes() && $v2->passes() && $request->preprow!=null){
            foreach ($request->preprow as $key => $value){
                $detids[]=$value['prepid'];
            }

            prd_order_process::where('prd_order_processes.prd_orders_id',$headerid)->whereNotIn('id',$detids)->delete();
            DB::table('transactions')->where('HeaderId',$headerid)->where('TransactionType',"Production")->delete();
            prd_order_detail::where('prd_order_details.prd_orders_id',$headerid)->update(['MoisturePercent'=>0,'PrdWeightByKg'=>0,'PrdNumofBag'=>0,'PrdBagByKg'=>0,'PrdAdjustment'=>0,'PrdNetWeight'=>0]);

            foreach ($request->preprow as $key => $value){
                prd_order_process::updateOrCreate(['id' => $value['prepid']],
                [ 
                    'prd_orders_id'=>$headerid,
                    'prd_order_details_id'=>$value['commRecId'],
                    'Date'=>$value['prepDate'],
                    'LocationId'=>$value['prepFloorMap'],
                    'uoms_id'=>(int)$value['prepUom'],
                    'QuantityByUom'=>(float)$value['prepQuantity'],
                    'QuantityByKg'=>(float)$value['prepQuantityInKg'],
                    'Remark'=>$value['prepRemark']
                ]);

                foreach ($request->comtotrow as $keycomm => $valuecomm){
                    $currentidval=$valuecomm['CurrentDetailIdVal'];
                    if($currentidval == $value['commRecId']){
                        prd_order_detail::where('prd_order_details.id',$value['commRecId'])->update(['MoisturePercent'=>$valuecomm['MoisturePercent'],'PrdWeightByKg'=>$valuecomm['WeightKG'],'PrdNumofBag'=>$valuecomm['NoOfBag'],'PrdBagByKg'=>$valuecomm['BagWeight'],'PrdAdjustment'=>$valuecomm['Adjustment'],'PrdNetWeight'=>$valuecomm['NetWeight']]);
                    }
                }
                
                $prdorder=prd_order::find($headerid);
                $prdorderdetail=prd_order_detail::find($value['commRecId']);

                DB::table('transactions')->insert([
                    'HeaderId' => $headerid,
                    'woredaId' => $prdorderdetail->woredas_id,
                    'uomId' => $prdorderdetail->uoms_id,
                    'CommodityType' => $prdorderdetail->CommodityType,
                    'Grade' =>  $prdorderdetail->Grade,
                    'ProcessType' => $prdorderdetail->ProcessType,
                    'CropYear' => $prdorderdetail->CropYear,
                    'StockOutComm' => $value['prepQuantityInKg'],
                    'StockOutFeresula' => round(($value['prepQuantityInKg']/17),2),
                    'ItemType' => "Commodity",
                    'FiscalYear' => $fyear,
                    'StoreId' => $prdorderdetail->stores_id,
                    'LocationId' => $value['prepFloorMap'],
                    'TransactionType' => 'Production',
                    'TransactionsType' => 'Production',
                    'Date' => Carbon::now(),
                    'DocumentNumber' => $prdorder->ProductionOrderNumber,
                ]);

                DB::table('transactions')->insert([
                    'HeaderId' => $headerid,
                    'woredaId' => $prdorderdetail->woredas_id,
                    'uomId' => $prdorderdetail->uoms_id,
                    'CommodityType' => $prdorderdetail->CommodityType,
                    'Grade' =>  $prdorderdetail->Grade,
                    'ProcessType' => $prdorderdetail->ProcessType,
                    'CropYear' => $prdorderdetail->CropYear,
                    'StockInComm' => $value['prepQuantityInKg'],
                    'StockInFeresula' => round(($value['prepQuantityInKg']/17),2),
                    'ItemType' => "Commodity",
                    'FiscalYear' => $fyear,
                    'StoreId' => $request->ProductionStore,
                    'TransactionType' => 'Production',
                    'TransactionsType' => 'Production',
                    'IsOnShipment' => 1,
                    'ShipmentQuantity' => $value['prepQuantityInKg'],
                    'Date' => Carbon::now(),
                    'DocumentNumber' => $prdorder->ProductionOrderNumber,
                ]);  
            }

            prd_order::where('prd_orders.id',$headerid)->update(['prd_orders.PrdWarehouse'=>$request->ProductionStore,'prd_orders.Status'=>"On-Production",'prd_orders.PrdStatus'=>"On-Production",
            'MoisturePercent'=>$request->MoisturePercentTotal,'PrdWeightByKg'=>$request->WeightinKGVal,'PrdNumofBag'=>$request->NoOfBagVal ,'PrdBagByKg'=>$request->BagWeightVal,
            'PrdAdjustment'=>$request->AdjustmentVal,'PrdNetWeight'=>$request->NetWeightVal]);     

            if($prdStatus==1){
                $actions="Started/Created";
                $acstatus="Production Process Started";
            }
            else if($prdStatus==2){
                $actions="Edited";
                $acstatus="Production Process Edited";
            }

            actions::insert(['user_id'=>$userid,'pageid'=>$headerid,'pagename'=>"prdorder",'action'=>$acstatus,'status'=>$acstatus,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            return Response::json(['success' =>1]);
        }

        if($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
        if($v2->fails())
        {
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
        if($request->preprow==null)
        {
            return response()->json(['emptyrow'=>462]);
        }
    }

    public function prdOrderAbort(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->abortid;
        $prdorder=prd_order::find($findid);
        $statusval=$prdorder->Status;
        $prdorderdoc=$prdorder->ProductionOrderNumber;
        //$statusval=$prdorder->Status;

        $validator = Validator::make($request->all(),[
            'AbortReason' => 'required',
        ]);

        if($validator->passes()){
            if($prdorder->Status=="On-Production"){
                try{
                    $prdorder->Status="Aborted";
                    $prdorder->OldStatus=$statusval;
                    $prdorder->save();

                    $getRatioData=DB::select('SELECT prd_order_details.*,prd_order_processes.QuantityByKg AS PrdQuantityKg,prd_order_processes.LocationId,uoms.uomamount FROM prd_order_processes INNER JOIN prd_order_details ON prd_order_processes.prd_order_details_id=prd_order_details.id INNER JOIN uoms ON prd_order_processes.uoms_id=uoms.id WHERE prd_order_processes.prd_orders_id='.$findid);
                    foreach($getRatioData as $ratiorow){
                        DB::table('transactions')->insert([
                            'HeaderId' => $findid,
                            'woredaId' => $ratiorow->woredas_id,
                            'uomId' => $ratiorow->uoms_id,
                            'CommodityType' => $ratiorow->CommodityType,
                            'Grade' =>  $ratiorow->Grade,
                            'ProcessType' => $ratiorow->ProcessType,
                            'CropYear' => $ratiorow->CropYear,
                            'StockInComm' => $ratiorow->PrdQuantityKg,
                            'StockInFeresula' => round(($ratiorow->PrdQuantityKg/17),2),
                            'ItemType' => "Commodity",
                            'FiscalYear' => $fyear,
                            'StoreId' => $ratiorow->stores_id,
                            'LocationId' => $ratiorow->LocationId,
                            'TransactionType' => 'Production',
                            'TransactionsType' => 'Abort',
                            'Date' => Carbon::now(),
                            'DocumentNumber' => $prdorderdoc,
                        ]);  
                    }
                    DB::table('transactions')->where('HeaderId',$findid)->where('IsOnShipment',1)->where('TransactionType',"Production")->delete();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Aborted",'status'=>"Aborted",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->AbortReason",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function prdOrderUndoAbort(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $settings = DB::table('settings')->latest()->first();
        $fyear=$settings->FiscalYear;
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->undoabortid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;
        $prdorderdoc=$prdorder->ProductionOrderNumber;
        $prdstoreid=$prdorder->PrdWarehouse;

        if($prdorder->Status=="Aborted"){
            try{
                $prdorder->Status=$oldstatusval;
                $prdorder->save();

                $getRatioData=DB::select('SELECT prd_order_details.*,prd_order_processes.QuantityByKg AS PrdQuantityKg,prd_order_processes.LocationId,uoms.uomamount FROM prd_order_processes INNER JOIN prd_order_details ON prd_order_processes.prd_order_details_id=prd_order_details.id INNER JOIN uoms ON prd_order_processes.uoms_id=uoms.id WHERE prd_order_processes.prd_orders_id='.$findid);
                foreach($getRatioData as $ratiorow){
                    DB::table('transactions')->insert([
                        'HeaderId' => $findid,
                        'woredaId' => $ratiorow->woredas_id,
                        'uomId' => $ratiorow->uoms_id,
                        'CommodityType' => $ratiorow->CommodityType,
                        'Grade' =>  $ratiorow->Grade,
                        'ProcessType' => $ratiorow->ProcessType,
                        'CropYear' => $ratiorow->CropYear,
                        'StockOutComm' => $ratiorow->PrdQuantityKg,
                        'StockOutFeresula' => round(($ratiorow->PrdQuantityKg/17),2),
                        'ItemType' => "Commodity",
                        'FiscalYear' => $fyear,
                        'StoreId' => $ratiorow->stores_id,
                        'LocationId' => $ratiorow->LocationId,
                        'TransactionType' => 'Production',
                        'TransactionsType' => 'Undo-Abort',
                        'Date' => Carbon::now(),
                        'DocumentNumber' => $prdorderdoc,
                    ]);

                    DB::table('transactions')->insert([
                        'HeaderId' => $findid,
                        'woredaId' => $ratiorow->woredas_id,
                        'uomId' => $ratiorow->uoms_id,
                        'CommodityType' => $ratiorow->CommodityType,
                        'Grade' =>  $ratiorow->Grade,
                        'ProcessType' => $ratiorow->ProcessType,
                        'CropYear' => $ratiorow->CropYear,
                        'StockInComm' => $ratiorow->PrdQuantityKg,
                        'StockInFeresula' => round(($ratiorow->PrdQuantityKg/17),2),
                        'ItemType' => "Commodity",
                        'FiscalYear' => $fyear,
                        'StoreId' => $prdstoreid,
                        'TransactionType' => 'Production',
                        'TransactionsType' => 'Undo-Abort',
                        'IsOnShipment' => 1,
                        'ShipmentQuantity' => $ratiorow->PrdQuantityKg,
                        'Date' => Carbon::now(),
                        'DocumentNumber' => $prdorderdoc,
                    ]);  
                }

                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Undo Abort",'status'=>"Undo Abort",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($countprdorder==0)
        {
            return Response::json(['prdordererror' =>462]);
        }
        else{
            return Response::json(['statuserror' =>462]);
        }
    }

    public function prdStartProcess(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $curdate=Carbon::today()->toDateString();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->startprdprcid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;
        try{
            prd_duration::insert([
                'prd_orders_id' => $findid,
                'StartTime' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                'StartedBy' => $userid,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            prd_order::where('prd_orders.id',$findid)->update(['CurrentWorkStatus'=>"Started"]);
            prd_order::where('prd_orders.id',$findid)->whereNull('ProductionStartDate')->update(['ProductionStartDate'=>$curdate]);

            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function prdPauseProcess(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->pauseprdprcid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;
        try{
            prd_duration::where('prd_durations.prd_orders_id',$findid)->whereNull('EndTime')->orWhere('EndTime','')->update(['EndTime'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'PausedBy'=>$userid,'updated_at'=>Carbon::now(),'Duration'=>DB::raw('ROUND((TIMESTAMPDIFF(SECOND,prd_durations.created_at,"'.Carbon::now().'")/60),2)')]);
            prd_order::where('prd_orders.id',$findid)->update(['CurrentWorkStatus'=>"Paused"]);
            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function prdCompleteProcess(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $curdate=Carbon::today()->toDateString();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->completeprdprcid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;
        $statusval=$prdorder->Status;
        $totaldurationcnt=0;

        $actualdata=0;
        $inserteddata=0;
        $shortageamount=0;
        $overageamount=0;
        $shortageval=[];

        $varianceshortagecount=0;
        $varianceoveragecount=0;

        $varianceshortagecomm=[];
        $varianceoveragecomm=[];
        
        $getproductiondata=DB::select('SELECT * FROM prd_order_details WHERE prd_order_details.prd_orders_id='.$findid);
        foreach($getproductiondata as $prdrow){
            $shortageamount=((float)$prdrow->QuantityInKG??0)*((int) 1 - ((float)$this->shortagepercent / (int)100));
            $overageamount=((float)$prdrow->QuantityInKG??0)*((int) 1 + ((float)$this->overagepercent / (int)100));
            
            if((float)$prdrow->PrdNetWeight < (float)$shortageamount){
                $varianceshortagecount+=1;
                $varianceshortagecomm[]=$prdrow->woredas_id;
            }
            if((float)$prdrow->PrdNetWeight > (float)$overageamount){
                $varianceoveragecount+=1;
                $varianceoveragecomm[]=$prdrow->woredas_id;
            }
        }

        $totaldurationcount=DB::select('SELECT COUNT(prd_durations.id) AS PrdCount FROM prd_durations WHERE (prd_durations.PausedBy IS NULL OR prd_durations.PausedBy="") AND prd_durations.prd_orders_id='.$findid);
        $totaldurationcnt=$totaldurationcount[0]->PrdCount ?? 0;

        if($prdorder->Status=="On-Production" && $totaldurationcnt==0 && $varianceshortagecount==0 && $varianceoveragecount==0){
            try{
                $prdorder->Status="Production-Finished";
                $prdorder->OldStatus=$statusval;
                $prdorder->ProductionEndDate=$curdate;
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Production-Finished",'status'=>"Production-Finished",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($prdorder->Status!="On-Production"){
            return Response::json(['statuserror'=>462]);
        }
        else if($totaldurationcnt>=1){
            return Response::json(['durationerror'=>462]);
        }
        else if($varianceshortagecount>0){
            $shorg=implode(',', $varianceshortagecomm);
            $originshortage=DB::select('SELECT woredas.id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.id IN('.$shorg.')');
            return Response::json(['shortagerr'=>463,'originshortage'=>$originshortage]);
        }
        else if($varianceoveragecount>0){
            $ovorg=implode(',', $varianceoveragecomm);
            $originoverage=DB::select('SELECT woredas.id,CONCAT(regions.Rgn_Name," , ",zones.Zone_Name," , ",woredas.Woreda_Name) AS Origin FROM woredas INNER JOIN zones ON woredas.zone_id=zones.id INNER JOIN regions ON zones.Rgn_Id=regions.id WHERE woredas.id IN('.$ovorg.')');
            return Response::json(['overagerr'=>464,'originoverage'=>$originoverage]);
        }
    }

    public function prdBackToProduction(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->backtoproductionid;
        $prdorder=prd_order::find($findid);
        $statusval=$prdorder->Status;

        $validator = Validator::make($request->all(),[
            'BackToProductionReason' => 'required',
        ]);

        if($validator->passes()){
            if($prdorder->Status=="Production-Finished"){
                try{
                    $prdorder->Status="On-Production";
                    $prdorder->OldStatus=$statusval;
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Back to Production",'status'=>"Back to Production",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->BackToProductionReason",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function submitExport(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->prdoutputid;
        $prdorder=prd_order::find($findid);
        $arrdata=[];
        $detids=[];
        $totalbagnum=0;
        $totalweightkg=0;
        $certnumerdata=DB::select('SELECT id FROM prd_order_certs WHERE prd_order_certs.prd_orders_id='.$findid);
        foreach($certnumerdata as $cerRow){
            $arrdata[]=$cerRow->id;
        }
        $arrdata = implode(',', $arrdata);

        $rules=array(
            'exprow.*.expcertnum' => 'required',
            'exprow.*.exprefuom' => ['required_if:exprow.*.expcertnum,'.$arrdata],
            'exprow.*.exprefbagnum' => ['required_if:exprow.*.expcertnum,'.$arrdata],
            'exprow.*.exprefkg' => ['required_if:exprow.*.expcertnum,'.$arrdata],
            'exprow.*.expblankuom' => ['required_if:exprow.*.expcertnum,0'],
            'exprow.*.expblankbagnum' => ['required_if:exprow.*.expcertnum,0'],
            'exprow.*.expblankkg' =>['required_if:exprow.*.expcertnum,0'],
        );
        $v2= Validator::make($request->all(), $rules);

        if($v2->passes() && $request->exprow!=null){
            if($prdorder->Status=="Production-Finished"){
                try{
                    foreach ($request->exprow as $key => $value){
                        $detids[]=$value['expid'];
                    }
                    prd_output::where('prd_outputs.prd_orders_id',$findid)->where('prd_outputs.OutputType',1)->whereNotIn('id',$detids)->delete();
                    foreach ($request->exprow as $key => $value){
                        prd_output::updateOrCreate(['id' => $value['expid']],
                        [ 
                            'prd_orders_id'=>$findid,
                            'CertificationId'=>$value['expcertnum']??"",
                            'OutputType'=>1,
                            'FullUomId'=>$value['exprefuom']??"",
                            'FullNumofBag'=>$value['exprefbagnum']??"",
                            'FullWeightbyKg'=>$value['exprefkg']??"",
                            'PartialUomId'=>$value['expblankuom']??"",
                            'PartialNumofBag'=>$value['expblankbagnum']??"",
                            'PartialWeightbyKg'=>$value['expblankkg']??"",
                            'TotalNumofBag'=>$value['exptotalbagnum']??"",
                            'TotalWeightbyKg'=>$value['exptotalkg']??"",
                            'Inspection'=>$value['expinspection']
                        ]);

                        $totalbagnum+=$value['exptotalbagnum'];
                        $totalweightkg+=$value['exptotalkg'];
                    }
                    $prdorder->ExportNumofBag=round($totalbagnum,2);
                    $prdorder->ExportWeightbyKg=round($totalweightkg,2);
                    $prdorder->ExportRemark=$request->ExportRemark;
                    $prdorder->PrdStatus="Export-Submitted";
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Export-Submitted",'status'=>"Export-Submitted",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if($request->exprow==null){
            return response()->json(['emptyerror'=>465]);
        }
        if ($v2->fails()){
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
    }

    public function submitReject(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->prdoutputid;
        $prdorder=prd_order::find($findid);
        $arrdata=[];
        $detids=[];
        $totalbagnum=0;
        $totalweightkg=0;
        $certnumerdata=DB::select('SELECT id FROM uoms');
        foreach($certnumerdata as $cerRow){
            $arrdata[]=$cerRow->id;
        }
        $arrdata = implode(',', $arrdata);

        $rules=array(
            'rejrow.*.rejcoffeetype' => 'required',
            'rejrow.*.rejrefuom' => ['required_without:rejrow.*.rejblankuom'],
            'rejrow.*.rejrefbagnum' => ['required_if:rejrow.*.rejrefuom,'.$arrdata],
            'rejrow.*.rejrefkg' => ['required_if:rejrow.*.rejrefuom,'.$arrdata],
            'rejrow.*.rejblankuom' => ['required_if:rejrow.*.rejrefuom,0'],
            'rejrow.*.rejblankbagnum' => ['required_if:rejrow.*.rejblankuom,'.$arrdata],
            'rejrow.*.rejblankkg' =>['required_if:rejrow.*.rejblankuom,'.$arrdata],
        );
        $v2= Validator::make($request->all(), $rules);

        if($v2->passes() && $request->rejrow!=null){
            if($prdorder->Status=="Production-Finished"){
                try{
                    foreach ($request->rejrow as $key => $value){
                        $detids[]=$value['rejid'];
                    }
                    prd_output::where('prd_outputs.prd_orders_id',$findid)->where('prd_outputs.OutputType',2)->whereNotIn('id',$detids)->delete();
                    foreach ($request->rejrow as $key => $value){
                        prd_output::updateOrCreate(['id' => $value['rejid']],
                        [ 
                            'prd_orders_id'=>$findid,
                            'BiProductId'=>$value['rejcoffeetype']??"",
                            'OutputType'=>2,
                            'FullUomId'=>$value['rejrefuom']??"",
                            'FullNumofBag'=>$value['rejrefbagnum']??"",
                            'FullWeightbyKg'=>$value['rejrefkg']??"",
                            'PartialUomId'=>$value['rejblankuom']??"",
                            'PartialNumofBag'=>$value['rejblankbagnum']??"",
                            'PartialWeightbyKg'=>$value['rejblankkg']??"",
                            'TotalNumofBag'=>$value['rejtotalbagnum']??"",
                            'TotalWeightbyKg'=>$value['rejtotalkg']??"",
                            'Inspection'=>$value['rejinspection']
                        ]);

                        $totalbagnum+=$value['rejtotalbagnum'];
                        $totalweightkg+=$value['rejtotalkg'];
                    }
                    $prdorder->RejectNumofBag=round($totalbagnum,2);
                    $prdorder->RejectWeightbyKg=round($totalweightkg,2);
                    $prdorder->RejectRemark=$request->RejectRemark;
                    $prdorder->PrdStatus="Reject-Submitted";
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Reject-Submitted",'status'=>"Reject-Submitted",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if($request->rejrow==null){
            return response()->json(['emptyerror'=>465]);
        }
        if ($v2->fails()){
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
    }

    public function submitWastage(Request $request)
    {
        ini_set('max_execution_time','30000');
        ini_set("pcre.backtrack_limit","500000000");
        $currenttime=Carbon::now();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->prdoutputid;
        $prdorder=prd_order::find($findid);
        $arrdata=[];
        $detids=[];
        $totalbagnum=0;
        $totalweightkg=0;
        $totalstbbagnum=0;
        $totalstbweightkg=0;
        $certnumerdata=DB::select('SELECT id FROM uoms');
        foreach($certnumerdata as $cerRow){
            $arrdata[]=$cerRow->id;
        }
        $arrdata = implode(',', $arrdata);

        $rules=array(
            'wesrow.*.wescoffeetype' => 'required',
            'wesrow.*.wesrefuom' => ['required_without:wesrow.*.wesblankuom'],
            'wesrow.*.wesrefbagnum' => ['required_if:wesrow.*.wesrefuom,'.$arrdata],
            'wesrow.*.wesrefkg' => ['required_if:wesrow.*.wesrefuom,'.$arrdata],
            'wesrow.*.wesblankuom' => ['required_if:wesrow.*.wesrefuom,0'],
            'wesrow.*.wesblankbagnum' => ['required_if:wesrow.*.wesblankuom,'.$arrdata],
            'wesrow.*.wesblankkg' =>['required_if:wesrow.*.wesblankuom,'.$arrdata],
        );
        $v2= Validator::make($request->all(), $rules);

        if($v2->passes() && $request->wesrow!=null){
            if($prdorder->Status=="Production-Finished"){
                try{
                    foreach ($request->wesrow as $key => $value){
                        $detids[]=$value['wesid'];
                    }
                    prd_output::where('prd_outputs.prd_orders_id',$findid)->where('prd_outputs.OutputType',3)->whereNotIn('id',$detids)->delete();
                    foreach ($request->wesrow as $key => $value){
                        prd_output::updateOrCreate(['id' => $value['wesid']],
                        [ 
                            'prd_orders_id'=>$findid,
                            'BiProductId'=>$value['wescoffeetype']??"",
                            'OutputType'=>3,
                            'FullUomId'=>$value['wesrefuom']??"",
                            'FullNumofBag'=>$value['wesrefbagnum']??"",
                            'FullWeightbyKg'=>$value['wesrefkg']??"",
                            'PartialUomId'=>$value['wesblankuom']??"",
                            'PartialNumofBag'=>$value['wesblankbagnum']??"",
                            'PartialWeightbyKg'=>$value['wesblankkg']??"",
                            'TotalNumofBag'=>$value['westotalbagnum']??"",
                            'TotalWeightbyKg'=>$value['westotalkg']??"",
                            'Inspection'=>$value['wesinspection']
                        ]);

                        if($value['wescoffeetype'] == 3){
                            $totalstbbagnum+=$value['westotalbagnum'];
                            $totalstbweightkg+=$value['westotalkg'];
                        }
                        if($value['wescoffeetype'] != 3){
                            $totalbagnum+=$value['westotalbagnum'];
                            $totalweightkg+=$value['westotalkg'];
                        }
                        
                    }
                    $prdorder->StubbleNumofBag=round($totalstbbagnum,2);
                    $prdorder->StubbleWeightbyKg=round($totalstbweightkg,2);
                    $prdorder->WastageNumofBag=round($totalbagnum,2);
                    $prdorder->WastageWeightbyKg=round($totalweightkg,2);
                    $prdorder->WastageRemark=$request->WestageRemark;
                    $prdorder->PrdStatus="Wastage-Submitted";
                    $prdorder->save();
                    actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Wastage-Submitted",'status'=>"Wastage-Submitted",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                    return Response::json(['success' => '1']);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
            else{
                return Response::json(['statuserror'=>462]);
            }
        }
        if($request->wesrow==null){
            return response()->json(['emptyerror'=>465]);
        }
        if ($v2->fails()){
            return response()->json(['errorv2'=> $v2->errors()->all()]);
        }
    }

    public function prdCompleteOutput(Request $request)
    {
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $currenttime=Carbon::now();
        $curdate=Carbon::today()->toDateString();
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->completeprdid;
        $prdorder=prd_order::find($findid);
        $oldstatusval=$prdorder->OldStatus;
        $statusval=$prdorder->Status;
        $totalexport=0;
        $totalreject=0;
        $totalwastage=0;

        $totalexportdata=DB::select('SELECT COUNT(prd_outputs.id) AS ExportCount FROM prd_outputs WHERE prd_outputs.OutputType=1 AND prd_outputs.prd_orders_id='.$findid);
        $totalexport=$totalexportdata[0]->ExportCount ?? 0;

        $totalrejectdata=DB::select('SELECT COUNT(prd_outputs.id) AS RejectCount FROM prd_outputs WHERE prd_outputs.OutputType=2 AND prd_outputs.prd_orders_id='.$findid);
        $totalreject=$totalrejectdata[0]->RejectCount ?? 0;

        $totalwastagedata=DB::select('SELECT COUNT(prd_outputs.id) AS WastageCount FROM prd_outputs WHERE prd_outputs.OutputType=3 AND prd_outputs.prd_orders_id='.$findid);
        $totalwastage=$totalwastagedata[0]->WastageCount ?? 0;

        if($prdorder->Status=="Production-Finished" && $totalexport>0 && $totalreject>0 && $totalwastage>0){
            try{
                $prdorder->Status="Completed";
                $prdorder->save();
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"prdorder",'action'=>"Completed",'status'=>"Completed",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($prdorder->Status!="Production-Finished"){
            return Response::json(['statuserror'=>462]);
        }
        else if($totalexport==0){
            return Response::json(['experror'=>462]);
        }
        else if($totalreject==0){
            return Response::json(['rejerror'=>462]);
        }
        else if($totalwastage==0){
            return Response::json(['waserror'=>462]);
        }
    }

    public function showPrdDuration($id)
    {
        $prdprocessduration=prd_duration::where('prd_durations.prd_orders_id',$id)
        ->orderBy('prd_durations.id','ASC')
        ->get(['prd_durations.*',DB::raw('ROUND(prd_durations.Duration/60,2) AS DurationHour')]);

        return datatables()->of($prdprocessduration)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showExportData($id)
    {
        $prdexportdata=prd_output::leftJoin('prd_order_certs','prd_outputs.CertificationId','=','prd_order_certs.id')
        ->leftJoin('uoms AS fulluom','prd_outputs.FullUomId','=','fulluom.id')
        ->leftJoin('uoms AS paruom','prd_outputs.PartialUomId','=','paruom.id')
        ->where('prd_outputs.prd_orders_id',$id)
        ->where('prd_outputs.OutputType',1)
        ->orderBy('prd_outputs.id','ASC')
        ->get(['prd_outputs.*','prd_order_certs.CertificateNumber','fulluom.Name AS FullUomName','paruom.Name AS PartialUomName',DB::raw('IFNULL(prd_outputs.Inspection,"") AS InspectionData')]);

        return datatables()->of($prdexportdata)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showRejectData($id)
    {
        $prdrejectdata=prd_output::leftJoin('prd_biproducts','prd_outputs.BiProductId','=','prd_biproducts.id')
        ->leftJoin('uoms AS fulluom','prd_outputs.FullUomId','=','fulluom.id')
        ->leftJoin('uoms AS paruom','prd_outputs.PartialUomId','=','paruom.id')
        ->where('prd_outputs.prd_orders_id',$id)
        ->where('prd_outputs.OutputType',2)
        ->orderBy('prd_outputs.id','ASC')
        ->get(['prd_outputs.*','prd_biproducts.BiProductName','fulluom.Name AS FullUomName','paruom.Name AS PartialUomName',DB::raw('IFNULL(prd_outputs.Inspection,"") AS InspectionData')]);

        return datatables()->of($prdrejectdata)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showWastageData($id)
    {
        $prdwastagedata=prd_output::leftJoin('prd_biproducts','prd_outputs.BiProductId','=','prd_biproducts.id')
        ->leftJoin('uoms AS fulluom','prd_outputs.FullUomId','=','fulluom.id')
        ->leftJoin('uoms AS paruom','prd_outputs.PartialUomId','=','paruom.id')
        ->where('prd_outputs.prd_orders_id',$id)
        ->where('prd_outputs.OutputType',3)
        ->orderBy('prd_outputs.id','ASC')
        ->get(['prd_outputs.*','prd_biproducts.BiProductName','fulluom.Name AS FullUomName','paruom.Name AS PartialUomName',DB::raw('IFNULL(prd_outputs.Inspection,"") AS InspectionData')]);

        return datatables()->of($prdwastagedata)
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function downloadPrOrder($ids,$file_name) 
    {
        $file_path = public_path('storage/uploads/ProductionOrderDocument/'.$file_name);
        return response()->download($file_path);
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
