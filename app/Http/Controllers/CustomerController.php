<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{customer,customer2,settlement,
                Sales,Creditlogs,store,mrc,blacklist,
                City,Subcity,actions};
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Illuminate\Validation\Rule;
use Response;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $setting = DB::table('settings')->latest()->first();
        //$updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id=sales.CustomerId SET customers.salesamount=(SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CustomerId=customers.id AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day)) WHERE customers.id=sales.CustomerId AND customers.DefaultPrice="Wholeseller"');
        $sector_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=91 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $vats = DB::select('SELECT * FROM vat');
        $witholds = DB::select('SELECT * FROM withold');
        $counrtys = DB::select('SELECT country.Name FROM country ORDER BY country.Name ASC');
        $payment_term_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=1000 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $activity_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=92 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $uses_data = DB::select('SELECT id,FullName,username FROM users WHERE id>1 ORDER BY users.username ASC');
        $customerval = DB::select('select * from customers where customers.id>1 order by Name asc');
        $city = City::get(["city_name", "id"]);
        $subcity = Subcity::orderBy("subcity_name","ASC")->get(["city_id","subcity_name", "id"]);

        $customer_properties = [
          'setting' => $setting,
          'sector_data' => $sector_data,
          'vats' => $vats,
          'witholds' => $witholds,
          'counrtys' => $counrtys,
          'payment_term_data' => $payment_term_data,
          'activity_data' => $activity_data,
          'uses_data' => $uses_data,
          'customerval' => $customerval,
          'city' => $city,
          'subcity' => $subcity
        ];

        if($request->ajax()) {
            return view('registry.customer',$customer_properties)->renderSections()['content'];
        }
        else{
            return view('registry.customer',$customer_properties);
        }    
    }

    public function fetchTradeName(Request $request){
        $cus_tin = $_POST['cus_tin'];
        $customer_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE customers.TinNumber='.$cus_tin);
        return response()->json(['customer_data' => $customer_data]);
    }

    public function fetchTradeNameVAT(Request $request){
        $cus_vat = $_POST['cus_vat'];
        $customer_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE customers.VatNumber='.$cus_vat);
        return response()->json(['customer_data' => $customer_data]);
    }

    public function fetchMRCNumber(Request $request){
        $cus_mrc = $_POST['cus_mrc'];
        $mrc_id = $_POST['mrc_id'];
        $exists = DB::table('mrcs')
            ->where('MRCNumber', $cus_mrc)
            ->where('id', '!=', $mrc_id)  
            ->exists();
        return response()->json(['exists' => $exists]);
    }

    function checkdataexist($id){
        $exist = Creditlogs::where('customer_id', $id)->exists();
        return Response::json(['exist' => $exist]);
    }

    public function showcreditlog($id){
        $creditlog = Creditlogs::join('sales','creditlogs.sale_id','sales.id')
            ->leftJoin('stores','sales.StoreId','stores.id')
            ->where('customer_id',$id)
            ->get([
                'stores.Name','sales.VoucherType','sales.CustomerMRC','sales.VoucherNumber',
                'sales.invoiceNo','creditlogs.salesdate','creditlogs.setlementdate',
                'creditlogs.dayremain','creditlogs.scores','creditlogs.id','creditlogs.sale_id','sales.settlementexpiredate'
            ]);
        return datatables()->of($creditlog)->addIndexColumn()->toJson();
    }

    public function showCustomerInfoData($id){ 
        $creditscore = 0;
        $totalscore = 0;
        $count = 0;
        $statusvalues=['Confirmed','Void','Refund'];
        $cus = customer::FindorFail($id);
        $tinumber = $cus->TinNumber == "" || $cus->TinNumber == null ? '"-"' : $cus->TinNumber; 
        $vatnumber = $cus->VatNumber == "" || $cus->VatNumber == null ? '"-"' : $cus->VatNumber;
        $defaultprice = $cus->DefaultPrice;
        $gohsales = customer::where('TinNumber',$tinumber)->get(['salesamount']);
        $CreditLimitPeriod = $cus->CreditLimitPeriod;
        $createddateval = $cus->created_at;
        $cusHeader = customer::leftJoin('lookuprefs','customers.sector','=','lookuprefs.id')
        ->leftJoin('cities', 'customers.city', '=', 'cities.id')
        ->leftJoin('subcities', 'customers.subcity', '=', 'subcities.id')
        ->leftJoin('users AS assigned_pur', 'customers.assigned_purchaser', '=', 'assigned_pur.id')
        ->leftJoin('users AS assigned_sales', 'customers.assigned_sales_person', '=', 'assigned_sales.id')
        ->leftJoin('lookuprefs AS act_data','customers.activity','=','act_data.id')
        ->leftJoin('lookuprefs AS payment_term','customers.purchase_payment_term','=','payment_term.id')
        ->where('customers.id', $id)
        ->get(['customers.*','lookuprefs.LookupName AS sector_name','cities.city_name',
            'subcities.subcity_name','assigned_pur.FullName AS assigned_purchaser_name','assigned_sales.FullName AS assigned_sales_person_name',
            'payment_term.LookupName AS pur_payment_term','act_data.LookupName AS activity_name'
        ]);

        $customer_tin_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE id!='.$id.' AND customers.TinNumber='.$tinumber);
        $customer_vat_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE id!='.$id.' AND customers.VatNumber='.$vatnumber);

        $countreceiving = DB::table('receivings')
            ->where('CustomerId', '=', $id)
            ->whereIn('Status',$statusvalues)
            ->get();
        $getCountItem = $countreceiving->count();

        $countsales = DB::table('sales')
            ->where('CustomerId', '=', $id)
            ->whereIn('Status',$statusvalues)->get();
        $getSalesCount = $countsales->count();

        $creditsales = Sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'))
            ->where([['CustomerId',$id],['PaymentType','Credit']])
            ->whereIn('Status',['pending..','Checked'])
            ->get();
        $normalsales = Sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'))
            ->where([['CustomerId',$id]])
            ->whereIn('Status',['pending..','Checked'])
            ->get();

        $getTotalSumLimitDay = DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$id.' AND sales.Status="Confirmed"');
        $settlementdata = settlement::select(DB::raw('IFNULL(sum(SettlementAmount),0) as setleamount'),DB::raw('IFNULL(sum(UnSettlementAmount),0) as unsetleamount'),DB::raw('IFNULL(sum(OutstandingAmount),0) as outstanding'))->where([['customers_id',$id],['Status',3]])->get();
        $totalcredit = sales::select(DB::raw('IFNULL(sum(GrandTotal-WitholdAmount-Vat),0) as totalcredit'),DB::raw('IFNULL(sum(NetPay),0) as totalnetpay'))->where([['CustomerId',$id],['PaymentType','Credit']])->get();
        $exist = Creditlogs::where('customer_id', $id)->exists();
        switch ($exist) {
            case true:
                $totalscore = Creditlogs::where('customer_id', $id)->sum('scores');
                $count = Creditlogs::where('customer_id', $id)->count();
                $row = $count * 10;
                $creditscore = round($totalscore*10/$row,2);
                break;
            default:
                
                break;
        }

        $activitydata = actions::join('users','actions.user_id','users.id')
            ->where('actions.pagename',"customer")
            ->where('pageid',$id)
            ->orderBy('actions.id','DESC')
            ->get(['actions.*','users.FullName','users.username']);
        
        return Response::json([
            'cusHeader' => $cusHeader,
            'crLimit' => $getTotalSumLimitDay,
            'gohsales' => $gohsales,
            'settlementdata' => $settlementdata,
            'totalcredit' => $totalcredit,
            'creditscore' => $creditscore,
            'count' => $count,
            'totalscore' => $totalscore,
            'customer_tin_data' => $customer_tin_data,
            'customer_vat_data' => $customer_vat_data,
            'getCountItem' => $getCountItem,
            'getSalesCount' => $getSalesCount,
            'creditsales' => $creditsales,
            'normalsales' => $normalsales,
            'activitydata' => $activitydata,
            'rec_id' => $id
        ]);
    }

    public function edit($id){
        $creditscore=0;
        $totalscore=0;
        $count=0;
        $statusvalues=['Confirmed','Void','Refund'];
        $cust = customer::find($id);
        $countreceiving = DB::table('receivings')->where('CustomerId', '=', $id)->whereIn('Status',$statusvalues)->get();
        $getCountItem = $countreceiving->count();
        $countsales = DB::table('sales')->where('CustomerId', '=', $id)->whereIn('Status',$statusvalues)->get();
        $getSalesCount = $countsales->count();
        $creditsales=Sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'))->where([['CustomerId',$id],['PaymentType','Credit']])->whereIn('Status',['pending..','Checked'])->get();
        $normalsales=Sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'))->where([['CustomerId',$id]])->whereIn('Status',['pending..','Checked'])->get();
        $exist=Creditlogs::where('customer_id', $id)->exists();
        switch ($exist) {
            case true:
                $totalscore = Creditlogs::where('customer_id', $id)->sum('scores');
                $count = Creditlogs::where('customer_id', $id)->count();
                $row = $count*10;
                $creditscore = round($totalscore*10/$row,2);
                break;
            default:
                break;
        }

        return Response::json([
            'cust'=>$cust,
            'getCountItem'=>$getCountItem,
            'getSalesCount'=>$getSalesCount,
            'creditsales'=>$creditsales,
            'normalsales'=>$normalsales,
            'creditscore'=>$creditscore,
            'count'=>$count,
            'totalscore'=>$totalscore
        ]);
    }

    public function checksyncustomer(){
        $cus=DB::select('select * from customers');
        foreach($cus as $customer){
            $createddateval=$customer->created_at;
            $datetime = Carbon::createFromFormat('Y-m-d H:i:s', $createddateval)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $update=DB::select('UPDATE customers set CreatedDate="'.$datetime.'" ');
        }
        return Response::json(['success' => '1']);
    }

    public function showCustomerData(){
        $cus = DB::select('SELECT id, Name, Code, CustomerCategory, DefaultPrice, TinNumber, VatNumber, IFNULL(MRCNumber,"") AS MRCNumber, VatType, Witholding, PhoneNumber, OfficePhone, EmailAddress, Address, Website, Country, Memo, ActiveStatus, Reason, IsDeleted, CreditLimitPeriod, CreditLimit, created_at, updated_at,salesamount,MinimumPurchaseAmount,IsWholesaleBefore FROM customers AS cus WHERE cus.id>1 AND cus.IsDeleted=1 ORDER BY id DESC');
        return datatables()->of($cus)->addIndexColumn()->toJson();
    }

    public function showMrcData($id){
        $customer_mrc_data = DB::select('SELECT mrcs.*,(SELECT COUNT(*) FROM receivings WHERE receivings.CustomerMRC=mrcs.MRCNumber) AS mrc_count FROM mrcs WHERE mrcs.CustomerId='.$id.' ORDER BY mrcs.id ASC');
        return Response::json(['customer_mrc_data' => $customer_mrc_data]);
    }

    public function showBlacklistData(){
        $cus=DB::select('select * from blacklists order by id desc');
        if(request()->ajax()) {
            return datatables()->of($cus)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $editln='';
                if($user->can('Blacklist-Edit'))
                {
                    $editln=' <a class="dropdown-item editBlacklist" href="javascript:void(0)" data-toggle="modal" data-id="'.$data->id.'" data-original-title="Edit"><i class="fa fa-edit"></i><span> Edit</span></a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item blInfo" data-id="'.$data->id.'" data-name="'.$data->Name.'" data-toggle="modal" id="dtinfobtn" title="">
                        <i class="fa fa-info"></i><span> Info</span>  
                    </a>
                    '.$editln.'
                    <a class="dropdown-item" data-id="'.$data->id.'" data-name="'.$data->Name.'" data-toggle="modal" id="smallButton" data-target="#examplemodal-bldelete" data-attr="" title="Delete Record">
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

    public function getCustomerCodeCon(){
        $settings = DB::table('settings')->latest()->first();
        $ctype=$settings->CustomerCodeType;
        $cprefix=$settings->CustomerCodePrefix;
        $cnumber=$settings->CustomerCodeNumber;
        $numberPadding=sprintf("%06d", $cnumber);
        $cuscode=$cprefix.$numberPadding;
        return response()->json(['cuscode'=>$cuscode,'ctype'=>$ctype,'setting'=>$settings]);
    }

    public function showCustomerOnBl($cusname){
        $CustomerName = $cusname;
        $columnName = "Name";
        $customer = customer::select('Code','TinNumber','VatNumber')->where($columnName,'=',$cusname)->get();
        return response()->json($customer);
    }
    
    public function showBlInfoData($id){
        $ids=$id;
        $blHeader=DB::select('select * from blacklists where blacklists.id='.$id);
        return response()->json(['blHeader'=>$blHeader]);       
    }

    public function showCusDetailData($id){
        $detailTable = DB::select('SELECT mrcs.* FROM mrcs WHERE mrcs.CustomerId='.$id.' ORDER BY mrcs.id ASC');
        return datatables()->of($detailTable)
        ->addIndexColumn()
        ->make(true);
    }

    public function showBlDetailData($id){
        $mrccusname = DB::table('customers')->where('Name', $id)->latest()->first();
        $cusid=$mrccusname->id;
        $detailTable=DB::select('SELECT MRCNumber from customers WHERE customers.id='.$cusid.' UNION SELECT MRCNumber from mrcs WHERE mrcs.CustomerId='.$cusid);
        return datatables()->of($detailTable)
        ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function store(Request $request){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $users = Auth()->user();
        $iswholesalebef = 0;
        $multi_exists = false;
        $codeType = $request->codetypeinput;
        $defpay = $request->DefaultPayment;
        $findid = $request->recordId;
        $customercode_mode = $request->CustomerCodeMode;
        $old_code = $request->CustomerOldCode;
        $settings = DB::table('settings')->latest()->first();
        $cprefix = $settings->CustomerCodePrefix;
        $cnumber = $settings->CustomerCodeNumber;
        $rnumberPadding = sprintf("%06d",$cnumber);
        $customerids = $cprefix.$rnumberPadding;

        $validator = Validator::make($request->all(), [
            'entity_cs' => ['required'],
            'CustomerCategory' => ['required'],
            'is_foreigner' => 'nullable|boolean',
            'CustomerId' => ['required','string','max:255',Rule::unique('customers','Code')->ignore($findid)],
            'name' => ['required','min:2','max:255'],
            'Sector' => ['nullable'],
            'TinNumber' => ['required_without:is_foreigner'],
            'VatNumber' => ['nullable'],
            'VatDeduct' => ['nullable'],
            'WitholdDeduct' => ['nullable'],
            'Memo' => ['nullable'],
            'CustomerStatus' => ['nullable'],

            'PhoneNumber' => ['nullable','different:OfficePhoneNumber'],
            'OfficePhoneNumber' => ['nullable','different:PhoneNumber'],
            'EmailAddress' => ['nullable'],
            'Country' => ['required'],
            'city' => ['nullable'],
            'subcity' => ['nullable'],
            'Woreda' => ['nullable'],
            'HouseNumber' => ['nullable'],
            'Address' => ['nullable'],

            'AssignedPurchasePerson' => ['nullable'],
            'PaymentType' => ['nullable'],
            'PaymentTerm' => ['required_if:PaymentType,Credit'],
            'Activity' => ['nullable'],
            
            'AssignedSalesPerson' => ['nullable'],
            'DefaultPayment' => ['required'],
            'MinimumPurchaseAmount' => ['required_if:DefaultPayment,Wholeseller'],
            'CreditLimitPeriod' => ['nullable','required_if:DefaultPayment,Wholeseller'],
            'CreditLimit' => ['required_if:DefaultPayment,Wholeseller'],

            'IsAllowedCreditSales' => ['required'],
            'CreditSalesLimitStart' => ['required_if:IsAllowedCreditSales,Allow'],
            'CreditSalesLimitEnd' => ['nullable','gt:CreditSalesLimitStart'],
            'CreditSalesLimitDay' => ['required_if:IsAllowedCreditSales,Allow'],
            'CreditSalesAdditionPercentage' => ['required_if:IsAllowedCreditSales,Allow'],
            'settleoutstanding' => ['required_if:IsAllowedCreditSales,Allow'],
        ]);

        $validator->after(function ($validator) use ($request, $findid) {
            
            $name = $request->name;
            $tin = $request->TinNumber;
            $vat = $request->VatNumber;
            
            // Build the query
            $query = DB::table('customers');
            
            if (!empty($tin) && !empty($vat)) {
                // Check combination 1: name + taxid + vat
                $query->where(function ($q) use ($name, $tin, $vat, $findid) {
                    $q->where('Name', $name)
                    ->where('TinNumber', $tin)
                    ->where('VatNumber', $vat);
                });
            }
            
            // Check combination 2: name + taxid (when vat is null)
            if (empty($vat) && !empty($tin)) {
                $query->orWhere(function ($q) use ($name, $tin) {
                    $q->where('Name', $name)
                      ->where('TinNumber', $tin);
                });
            }
            
            // Check combination 3: name + vat (when taxid is null)
            if (empty($tin) && !empty($vat)) {
                $query->orWhere(function ($q) use ($name, $vat) {
                    $q->where('Name', $name)
                      ->where('VatNumber', $vat);
                });
            }

            if (empty($tin) && empty($vat)) {
                $query->orWhere(function ($q) use ($name) {
                    $q->where('Name', $name);
                });
            }
            
            // Ignore current record for update
            if ($findid != null) {
                $query->where('id', '!=', $findid);
            }
            
            $exists = $query->exists();
    
            if($exists){
                $validator->errors()->add('name', 'Name already exists for this TIN or VAT registration number.');
            }
        });

        $validator->sometimes('CreditSalesLimitEnd', 'required', function($request) {
            return ($request->IsAllowedCreditSales == 'Allow' && $request->unlimitflag == 0);
        });
        $validator->sometimes('MinimumPurchaseAmount', 'gt:0', function($request) {
            return ($request->DefaultPayment == 'Wholeseller');
        });
        $validator->sometimes('CreditLimit', 'lte:MinimumPurchaseAmount', function($request) {
            return ($request->DefaultPayment == 'Wholeseller');
        });
        $validator->sometimes('MinimumPurchaseAmount', 'gte:CreditLimit', function($request) {
            return ($request->DefaultPayment == 'Wholeseller');
        });

        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
        else{

            DB::beginTransaction();
            try{
                $cus = customer::updateOrCreate(['id' => $findid], [
                    'entity' => $request->entity_cs,
                    'CustomerCategory' => is_array($request->CustomerCategory) ? implode('&', array_filter($request->CustomerCategory)) : $request->CustomerCategory,
                    'is_foreigner' => $request->is_foreigner == null ? 0 : 1,
                    
                    'Code' => $request->CustomerId,
                    'Name' => $request->name,
                    'sector' => $request->Sector,
                    'TinNumber' => $request->TinNumber,
                    'VatNumber' => $request->VatNumber,
                    'VatType' => $request->VatDeduct,
                    'Witholding' => $request->WitholdDeduct,
                    'Memo' => $request->Memo,
                    'ActiveStatus' => $request->CustomerStatus,

                    'PhoneNumber' => $request->PhoneNumber,
                    'OfficePhone' => $request->OfficePhoneNumber,
                    'EmailAddress' => $request->EmailAddress,
                    'Country' => $request->Country,
                    'city' => $request->city,
                    'subcity' => $request->subcity,
                    'woreda' => $request->Woreda,
                    'house_no' => $request->HouseNumber,
                    'Address' => $request->Address,
                    
                    'assigned_purchaser' => $request->AssignedPurchasePerson,
                    'purchase_payment_type' => $request->PaymentType,
                    'purchase_payment_term' => $request->PaymentTerm,
                    'activity' => $request->Activity,

                    'assigned_sales_person' => $request->AssignedSalesPerson,
                    'DefaultPrice' => $request->DefaultPayment,
                    'MinimumPurchaseAmount' => $request->MinimumPurchaseAmount,
                    'CreditLimitPeriod' => $request->CreditLimitPeriod,
                    'CreditLimit' => $request->CreditLimit,

                    'IsAllowedCreditSales' => $request->IsAllowedCreditSales,
                    'CreditSalesLimitStart' => $request->CreditSalesLimitStart,
                    'CreditSalesLimitEnd' => $request->CreditSalesLimitEnd,
                    'CreditSalesLimitFlag' => $request->unlimitflag == null ? 0 : 1,
                    'CreditSalesLimitDay' => $request->CreditSalesLimitDay,
                    'CreditSalesAdditionPercentage' => $request->CreditSalesAdditionPercentage,
                    'SettleAllOutstanding' => $request->settleoutstanding,

                    'old_code' => ($customercode_mode == "Generated" && $settings->CustomerCodeType == 1 && $findid == null) ? $request->CustomerId : $request->CustomerOldCode,
                    'code_mode' => $customercode_mode,

                    'Reason' => $request->Reason,
                    'IsWholesaleBefore' => 0,
                    'IsDeleted' => 1
                ]);

                if($old_code == null && $customercode_mode == "Generated" && $settings->CustomerCodeType == 1){
                    DB::select('UPDATE settings SET CustomerCodeNumber=CustomerCodeNumber+1 WHERE settings.id=1');
                }

                $actions = $findid == null ? "Created" : "Edited";
                DB::table('actions')->insert([
                    'user_id' => $userid,
                    'pageid' => $cus->id,
                    'pagename' => "customer",
                    'action' => $actions,
                    'status' => $actions,
                    'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                    'reason' => "",
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                DB::commit();
                return Response::json(['success' => 1,'latest' => $cus->id]);
            }
            catch(Exception $e){
                DB::rollBack();
                return Response::json(['dberrors' => $e->getMessage()]);
            }
        }
    }

    public function storeMRC(Request $request){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $findid = $request->customerid;

        $rules = array(
            'row.*.MrcNumber' => 'required',
            'row.*.Status' => 'required',
        );
        $v2 = Validator::make($request->all(), $rules);

        if($v2->passes() && $request->row != null){
            DB::beginTransaction();
            $mrc_data = [];
            try{
                foreach ($request->row as $key => $value){
                    $mrc_data[] = [
                        "CustomerId" => $findid,
                        "MRCNumber" => $value['MrcNumber'] ?? "",
                        "remark" => $value['Remark'] ?? "",
                        "ActiveStatus" => $value['Status'] ?? "",
                        "IsDeleted" => 1,
                        "created_at" => Carbon::now(),
                        "updated_at" => Carbon::now()
                    ];
                }

                DB::table('mrcs')->where('CustomerId',$findid)->delete();
                DB::table('mrcs')->insert($mrc_data);

                DB::table('actions')->insert([
                    'user_id' => $userid,
                    'pageid' => $findid,
                    'pagename' => "customer",
                    'action' => "MRC-Submitted",
                    'status' => "MRC-Submitted",
                    'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                DB::commit();
                return Response::json(['success' => 1,'rec_id' => $findid]);
            }
            catch(Exception $e){
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        else if($v2->fails()){
            return response()->json(['errorv2' => $v2->errors()->all()]);
        }
        else if($request->docrow == null){
            return response()->json(['emptyerror' => "error"]);
        }
    }

    public function storeBlacklist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required','max:255','min:2','unique:blacklists,Name'],
            'CustomerId' => ['required','max:255','min:1','unique:blacklists,Code'],
            'TinNumber' => ['unique:blacklists,TinNumber'],
            'VatNumber' => ['unique:blacklists,VatNumber'],
            'PhoneNumber' => ['unique:blacklists,PhoneNumber'],
            'OfficePhoneNumber' => ['unique:blacklists,OfficePhone'],
            'EmailAddress' => ['unique:blacklists,EmailAddress'],
            'Website' => ['unique:blacklists,Website'],
        ]);
            if ($validator->passes()) {
            $bl=new blacklist;
            $bl->Name=trim($request->input('name'));
            $bl->Code=trim($request->input('CustomerId'));
            $bl->TinNumber =trim($request->input('TinNumber'));
            $bl->VatNumber =trim($request->input('VatNumber'));
            $bl->PhoneNumber =trim($request->input('PhoneNumber'));
            $bl->OfficePhone =trim($request->input('OfficePhoneNumber'));
            $bl->EmailAddress =trim($request->input('EmailAddress'));
            $bl->Address=trim($request->input('Address'));
            $bl->Website =trim($request->input('Website'));
            $bl->Country=trim($request->input('Country'));
            $bl->Memo=trim($request->input('Memo'));
            $bl->save();
            $cname=$request->name;
            $upcus=DB::select("UPDATE customers SET ActiveStatus='Blacklist' WHERE Name='$cname'");
            return Response::json(['success' => '1']);
            }
        return Response::json(['errors' => $validator->errors()]);
    }

    public function updateCutomer(Request $request){
            $recordId=$request->id;
            $validator = Validator::make($request->all(), [
                'name'=>"required|max:255|min:2|unique:customers,Name,$recordId",
                'CustomerId'=>"required|max:255|min:2|unique:customers,Code,$recordId",
                'CustomerCategory' => ['required','max:255','min:2'],
                'TinNumber'=>"required_if:CustomerCategory,Customer,Customer&Supplier,Supplier|unique:customers,TinNumber,$recordId",
                'VatNumber'=>"unique:customers,VatNumber,$recordId",
                'MrcNumber'=>"required_if:CustomerCategory,Customer&Supplier,Supplier|unique:customers,MRCNumber,$recordId|unique:mrcs,MRCNumber|unique:companymrcs,MRCNumber",
                'PhoneNumber'=>"unique:customers,PhoneNumber,$recordId",
                'OfficePhoneNumber'=>"unique:customers,OfficePhone,$recordId",
                'CreditLimitPeriod' => ['required_if:DefaultPayment,Wholeseller'],
                'CreditLimit' => ['required_if:DefaultPayment,Wholeseller','lte:MinimumPurchaseAmount'],
                'MinimumPurchaseAmount' => ['required_if:DefaultPayment,Wholeseller','gte:CreditLimit'],
                'EmailAddress'=>"unique:customers,EmailAddress,$recordId",
                'Website'=>"unique:customers,Website,$recordId",
                'CustomerStatus' => ['required','string','max:255','min:2'],  
                'IsAllowedCreditSales' => ['required_if:CustomerCategory,Customer&Supplier,Customer,Person'],
                'CreditSalesLimitStart' => ['required_if:IsAllowedCreditSales,Allow'],
                'CreditSalesLimitDay' => ['required_if:IsAllowedCreditSales,Allow'],
                //'CreditSalesLimitEnd' => ['nullable','required_if:IsAllowedCreditSales,Allow','gt:CreditSalesLimitStart'],
                'CreditSalesAdditionPercentage' => ['required_if:IsAllowedCreditSales,Allow'],
            ]);
        $validator->sometimes('CreditSalesLimitEnd', 'required', function($request) {
            return ($request->IsAllowedCreditSales=='Allow' && $request->unlimitflag=='0');
        });
        $validator->sometimes('MinimumPurchaseAmount', 'gt:0', function($request) {
            return ($request->DefaultPayment=='Wholeseller');
        });
        $validator->sometimes('CreditLimit', 'lte:MinimumPurchaseAmount', function($request) {
            return ($request->DefaultPayment=='Wholeseller');
        });
        $validator->sometimes('MinimumPurchaseAmount', 'gte:CreditLimit', function($request) {
            return ($request->DefaultPayment=='Wholeseller');
        });
        if ($validator->passes()) {

            $dpreice=$request->input('dprice');
            $dpreice = ($dpreice === null || $dpreice === '') ? 'EMPTY' : $dpreice;
            switch ($dpreice) {
                case 'EMPTY':
                    $dpreice='Retailer';
                    break;
                
                default:
                    $dpreice=$request->input('dprice');
                    break;
            }

            $cus=customer::FindorFail($recordId);
            $cus->Name=trim($request->input('name'));
            $cus->Code=trim($request->input('CustomerId'));
            $cus->CustomerCategory=trim($request->input('CustomerCategory'));
            $cus->DefaultPrice=$dpreice;
            $cus->TinNumber =trim($request->input('TinNumber'));
            $cus->VatNumber =trim($request->input('VatNumber'));
            $cus->MRCNumber =trim($request->input('MrcNumber'));
            $cus->CreditLimitPeriod =trim($request->input('CreditLimitPeriod'));
            $cus->CreditLimit =trim($request->input('CreditLimit'));
            $cus->VatType=trim($request->input('VatDeduct'));
            $cus->Witholding=trim($request->input('WitholdDeduct'));
            $cus->PhoneNumber =trim($request->input('PhoneNumber'));
            $cus->OfficePhone =trim($request->input('OfficePhoneNumber'));
            $cus->EmailAddress =trim($request->input('EmailAddress'));
            $cus->Address=trim($request->input('Address'));
            $cus->Website =trim($request->input('Website'));
            $cus->Country=trim($request->input('Country'));
            $cus->Memo=trim($request->input('Memo'));
            $cus->ActiveStatus=trim($request->input('CustomerStatus'));
            $cus->Reason=trim($request->input('Reason'));
            $cus->IsAllowedCreditSales=$request->input('IsAllowedCreditSales');
            $cus->MinimumPurchaseAmount=$request->input('MinimumPurchaseAmount');
            $cus->CreditSalesLimitStart=trim($request->input('CreditSalesLimitStart'));
            $cus->CreditSalesLimitEnd=trim($request->input('CreditSalesLimitEnd'));
            $cus->CreditSalesLimitDay=trim($request->input('CreditSalesLimitDay'));
            $cus->CreditSalesAdditionPercentage=trim($request->input('CreditSalesAdditionPercentage'));
            $cus->CreditSalesLimitFlag=trim($request->input('unlimitflag'));
            $cus->SettleAllOutstanding=trim($request->input('settleoutstanding'));
            $cus->LastEditedBy=Auth()->user()->FullName;
            $cus->LastEditedDate=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A');
            $cus->save();
            $updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id=sales.CustomerId SET customers.salesamount=(SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CustomerId='.$recordId.' AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day)) WHERE customers.id='.$recordId.' AND customers.DefaultPrice="Wholeseller"');
            return Response::json(['success' => '1']);
        }

        return Response::json(['errors' => $validator->errors()]);
    }

    public function updateMRC(Request $request)
    {
        $findid=$request->id;
        $findcusid=$request->CustomerId;
        $mrc=mrc::find($findid);
        $customer=customer::find($findcusid);
        $validator = Validator::make($request->all(), [
        'mrcnumber'=>"required|min:10|max:10|unique:mrcs,MRCNumber,$findid|unique:customers,MRCNumber|unique:companymrcs,MRCNumber",
        'status'=>"required|min:2|max:255",
        ]);
        if ($validator->passes()) 
        {
            $mrc->MRCNumber=trim($request->input('mrcnumber'));
            $mrc->ActiveStatus=trim($request->input('status'));
            $mrc->save();
            return Response::json(['success' => '1']);
        }
        else
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function updateBlacklist(Request $request)
    {
        $recordId=$request->id;

        $validator = Validator::make($request->all(), [
            'name'=>"required|max:255|min:2|unique:blacklists,Name,$recordId",
            'CustomerId'=>"required|max:255|min:2|unique:blacklists,Code,$recordId",
            'TinTumber'=>"unique:blacklists,TinNumber,$recordId",
            'VatNumber'=>"unique:blacklists,VatNumber,$recordId",
            'PhoneNumber'=>"unique:blacklists,PhoneNumber,$recordId",
            'OfficePhoneNumber'=>"unique:blacklists,OfficePhone,$recordId",
            'EmailAddress'=>"unique:blacklists,EmailAddress,$recordId",
            'Website'=>"unique:blacklists,Website,$recordId",
        ]);

        if ($validator->passes()) 
        {
        $bl=blacklist::FindorFail($recordId);
        $bl->Name=trim($request->input('name'));
        $bl->Code=trim($request->input('CustomerId'));
        $bl->TinNumber =trim($request->input('TinNumber'));
        $bl->VatNumber =trim($request->input('VatNumber'));
        $bl->PhoneNumber =trim($request->input('PhoneNumber'));
        $bl->OfficePhone =trim($request->input('OfficePhoneNumber'));
        $bl->EmailAddress =trim($request->input('EmailAddress'));
        $bl->Address=trim($request->input('Address'));
        $bl->Website =trim($request->input('Website'));
        $bl->Country=trim($request->input('Country'));
        $bl->Memo=trim($request->input('Memo'));
        $bl->save();
        $cname=$request->name;
        $upcus=DB::select("UPDATE customers SET ActiveStatus='Blacklist' WHERE Name='$cname'");
        return Response::json(['success' => '1']);
        }
        return Response::json(['errors' => $validator->errors()]);
    }

    public function getAllCustomerCon()
    {
        $cus=DB::select('select * from customers where customers.id>1 and customers.CustomerCategory IN("Supplier","Customer&Supplier") order by customers.Name asc');
        return response()->json(['cus'=>$cus]);    
    }

    public function getLastId()
    {
        $tinnum=$_POST['tinnum']; 
        $customer=customer::where('TinNumber',$tinnum)->orderBy('id','DESC')->skip(0)->take(1)->get();
        return response()->json(['customer'=>$customer]);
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
    
    public function editBlacklist($id)
    {
        //
        $blist = blacklist::find($id);
        return response()->json($blist);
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

    public function delete($id){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $users = Auth()->user();

        DB::beginTransaction();
        try{
            $receiving = DB::select('select * from receivings where CustomerId='.$id);
            $receivinghold = DB::select('select * from receivingholds where CustomerId='.$id);
            $sales = DB::select('select * from sales where CustomerId='.$id);
            $saleshold = DB::select('select * from sales_holds where CustomerId='.$id);

            if($receiving == null && $receivinghold == null && $sales == null && $saleshold == null){

                DB::table('mrcs')->where('CustomerId',$id)->delete();
                DB::table('customers')->where('id',$id)->delete();

                $actions = "Delete";
                DB::table('actions')->insert([
                    'user_id' => $userid,
                    'pageid' => $id,
                    'pagename' => "customer",
                    'action' => $actions,
                    'status' => $actions,
                    'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                    'reason' => "",
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                DB::commit();
                return Response::json(['success' => 1]);
            }
            return Response::json(['errors' => 462]);
        }
        catch(Exception $e){
            DB::rollBack();
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function deleteMRC($id)
    {
        $mrc = mrc::find($id);
        $mrcnum=$mrc->MRCNumber;
        $receiving=DB::select('select * from receivings where CustomerMRC='.$mrcnum.'');
        $receivinghold=DB::select('select * from receivingholds where CustomerMRC='.$mrcnum.'');
        if($receiving==null&&$receivinghold==null)
        {
            $mrc->delete();
            return Response::json(['success' => 'MRC Record Deleted success fully']);
        }
        return Response::json(['errors' => 'There is some record saved with this MRC Number']);
    }

    public function deleteBlackList(Request $request, $id)
    {
        $cname=$request->input('name');
        $upcus=DB::select("UPDATE customers SET ActiveStatus='Active' WHERE Name='$cname'");
        $blacklist = blacklist::find($id);
        $blacklist->delete();
        return Response::json(['success' => 'Blacklist Record Deleted success fully',$cname]);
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
