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
use Illuminate\Support\Facades\Cache;
use Response;
use Carbon\Carbon;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    const CACHE_KEY = 'customer_supplier_all';
    const CACHE_TTL = 3600; // 1 hour

    public function index(Request $request){
        $setting = DB::table('settings')->latest()->first();
        $curdate = Carbon::today()->toDateString();
        //$updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id=sales.CustomerId SET customers.salesamount=(SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CustomerId=customers.id AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day)) WHERE customers.id=sales.CustomerId AND customers.DefaultPrice="Wholeseller"');
        $sector_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=91 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $vats = DB::select('SELECT * FROM vat');
        $witholds = DB::select('SELECT * FROM withold');
        $counrtys = DB::select('SELECT country.Name FROM country ORDER BY country.Name ASC');
        $payment_term_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=1000 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $activity_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=92 AND lookuprefs.Status=1 ORDER BY lookuprefs.LookupName ASC');
        $uses_data = DB::select('SELECT id,FullName,username FROM users WHERE id>1 ORDER BY users.username ASC');
        $customerval = DB::select('SELECT * FROM customers WHERE customers.id>1 ORDER BY customers.Name ASC');
        $city = City::get(["city_name", "id"]);
        $subcity = Subcity::orderBy("subcity_name","ASC")->get(["city_id","subcity_name", "id"]);
        $doc_type_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=93 AND lookuprefs.Status=1 ORDER BY lookuprefs.id ASC');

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
          'subcity' => $subcity,
          'doc_type_data' => $doc_type_data,
          'curdate' => $curdate
        ];

        if($request->ajax()) {
            return view('registry.customer',$customer_properties)->renderSections()['content'];
        }
        else{
            return view('registry.customer',$customer_properties);
        }    
    }

    public function showCustomerData(Request $request){
        try{
            // Get request params
            $draw = (int) $request->get('draw', 1);
            $start = (int) $request->get('start', 0);
            $length = (int) $request->get('length', 10);
            $search = $request->get('search')['value'] ?? '';

            // Get order parameters
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDirection = $request->get('order')[0]['dir'] ?? 'desc';
            $columns = $request->get('columns', []);

            $entity_filter = json_decode($request->get('entity_filter', '[]'), true);
            $category_filter = json_decode($request->get('category_filter', '[]'), true);
            $price_type_filter = json_decode($request->get('price_type_filter', '[]'), true);
            $credit_sales_filter = json_decode($request->get('credit_sales_filter', '[]'), true);
            $status_filter = json_decode($request->get('status_filter', '[]'), true);

            // Cache key - include filters
            $cacheKey = self::CACHE_KEY . '_' . md5(json_encode([
                'start' => $start,
                'length' => $length,
                'search' => $search,
                'order_column' => $orderColumn,
                'order_direction' => $orderDirection,
                'draw' => $draw // Include draw to ensure uniqueness
            ]));

            // Check cache
            if ($cached = Cache::get($cacheKey)) {
                return response()->json($cached);
            }

            // Build query
            $query = DB::table('customers')
            ->select([
                'customers.*',
                DB::raw("CONCAT_WS(', ',NULLIF(customers.PhoneNumber,''),NULLIF(customers.OfficePhone,'')) AS phone_numbers"),
                DB::raw("CASE WHEN customers.is_foreigner=1 THEN 'Yes' ELSE 'No' END AS is_foreigner_lbl"),
                DB::raw("(SELECT GROUP_CONCAT(NULLIF(mrcs.MRCNumber,'') SEPARATOR ', ') FROM mrcs WHERE mrcs.CustomerId=customers.id) AS mrc_numbers"),
            ])
            ->where('customers.id','>',1)
            ->where('customers.IsDeleted',1)
            ->orderBy('customers.id','DESC');

            $query->whereIn('customers.entity', $entity_filter);
            $query->whereIn('customers.DefaultPrice', $price_type_filter);
            $query->whereIn('customers.IsAllowedCreditSales', $credit_sales_filter);
            $query->whereIn('customers.CustomerCategory', $category_filter);
            $query->whereIn('customers.ActiveStatus', $status_filter);

            // Apply search
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('customers.Code', 'LIKE', "%{$search}%")
                    ->orWhere('customers.Name', 'LIKE', "%{$search}%")
                    ->orWhere('customers.CustomerCategory', 'LIKE', "%{$search}%")
                    ->orWhere('customers.TinNumber', 'LIKE', "%{$search}%")
                    ->orWhere('customers.VatNumber', 'LIKE', "%{$search}%")
                    ->orWhere('customers.DefaultPrice', 'LIKE', "%{$search}%")
                    ->orWhere('customers.IsAllowedCreditSales', 'LIKE', "%{$search}%")
                    ->orWhere('customers.PhoneNumber', 'LIKE', "%{$search}%")
                    ->orWhere('customers.OfficePhone', 'LIKE', "%{$search}%")
                    ->orWhere('customers.ActiveStatus', 'LIKE', "%{$search}%")
                    // ✅ Repeat the subquery for searching
                    ->orWhereExists(function($subquery) use ($search) {
                        $subquery->select(DB::raw(1))
                            ->from('mrcs')
                            ->whereColumn('mrcs.CustomerId', 'customers.id')
                            ->where('mrcs.MRCNumber', 'LIKE', "%{$search}%");
                    });
                });
            }

            // Get filtered total BEFORE pagination
            $filteredTotal = $query->count();

            // Get total count (unfiltered) - consider caching this
            $total = DB::table('customers')->count();

            // Get paginated results
            $customers = $query->skip($start)->take($length)->get();

            // Format data with index
            $data = $customers->map(function($customer, $key) use ($start) {
                // Convert to array
                $customerArray = (array) $customer;
                $customerArray['DT_RowIndex'] = $start + $key + 1;
                return $customerArray;
            })->toArray();

            // Prepare response
            $response = [
                'draw' => $draw,
                'recordsTotal' => $filteredTotal,
                'recordsFiltered' => $filteredTotal,
                'data' => $data
            ];

            // Cache response (with TTL)
            Cache::put(self::CACHE_KEY, $response, self::CACHE_TTL);

            return response()->json($response);
        }
        catch (\Exception $e) {
            \Log::error('DataTable Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function fetchTradeName(Request $request){
        $cus_tin = $_POST['cus_tin'];
        $cus_id = $_POST['cus_id']; 
        $cus_id = ($cus_id == "" || $cus_id == null) ? 0 : $cus_id;
        $customer_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE customers.id!='.$cus_id.' AND customers.TinNumber='.$cus_tin);
        return response()->json(['customer_data' => $customer_data]);
    }

    public function fetchTradeNameVAT(Request $request){
        $cus_vat = $_POST['cus_vat'];
        $cus_id = $_POST['cus_id'];
        $cus_id = ($cus_id == "" || $cus_id == null) ? 0 : $cus_id;
        $customer_data = DB::select('SELECT CONCAT_WS(", ", NULLIF(customers.Name, ""), NULLIF(CONCAT("[",customers.CustomerCategory,"]"), "")) AS customer FROM customers WHERE customers.id!='.$cus_id.' AND customers.VatNumber='.$cus_vat);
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
        $category_data = implode('&', array_filter($request->CustomerCategory ?? []));


        $validator = Validator::make($request->all(), [
            'entity_cs' => ['required'],
            'CustomerCategory' => ['required'],
            'is_foreigner' => 'nullable|boolean',
            'CustomerId' => ['required','string','max:255',Rule::unique('customers','Code')->ignore($findid)],
            'name' => ['required','min:2','max:255',Rule::unique('customers','Name')->ignore($findid)],
            'Sector' => ['nullable'],
            //'TinNumber' => ['required_without:is_foreigner'],
            //'TinNumber' => ['required_if:is_foreigner,true,on,1','string','regex:/^\d{10}$|^\d{13}$/'],
            //'VatNumber' => ['nullable'],
            'VatDeduct' => ['nullable'],
            'WitholdDeduct' => ['nullable'],
            'Memo' => ['nullable'],
            'CustomerStatus' => ['nullable'],

            // 'PhoneNumber' => ['nullable','different:OfficePhoneNumber'],
            // 'OfficePhoneNumber' => ['nullable','different:PhoneNumber'],
            'EmailAddress' => ['nullable','email'],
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
            'MinimumPurchaseAmount' => ['required_if:DefaultPayment,Wholeseller'],
            'CreditLimitPeriod' => ['nullable','required_if:DefaultPayment,Wholeseller'],
            'CreditLimit' => ['required_if:DefaultPayment,Wholeseller'],

            'CreditSalesLimitStart' => ['required_if:IsAllowedCreditSales,Allowed'],
            'CreditSalesLimitEnd' => ['nullable','gte:CreditSalesLimitStart'],
            'CreditSalesLimitDay' => ['required_if:IsAllowedCreditSales,Allowed'],
            'CreditSalesAdditionPercentage' => ['required_if:IsAllowedCreditSales,Allowed'],
            'settleoutstanding' => ['required_if:IsAllowedCreditSales,Allowed'],
        ]);

        // $validator->after(function ($validator) use ($request, $findid) {
            
        //     $name = $request->name;
        //     $tin = $request->TinNumber;
        //     $vat = $request->VatNumber;
            
        //     // Build the query
        //     $query = DB::table('customers');
            
        //     if (!empty($tin) && !empty($vat)) {
        //         // Check combination 1: name + taxid + vat
        //         $query->where(function ($q) use ($name, $tin, $vat, $findid) {
        //             $q->where('Name', $name)
        //             ->where('TinNumber', $tin)
        //             ->where('VatNumber', $vat);
        //         });
        //     }
            
        //     // Check combination 2: name + taxid (when vat is null)
        //     if (empty($vat) && !empty($tin)) {
        //         $query->orWhere(function ($q) use ($name, $tin) {
        //             $q->where('Name', $name)
        //               ->where('TinNumber', $tin);
        //         });
        //     }
            
        //     // Check combination 3: name + vat (when taxid is null)
        //     if (empty($tin) && !empty($vat)) {
        //         $query->orWhere(function ($q) use ($name, $vat) {
        //             $q->where('Name', $name)
        //               ->where('VatNumber', $vat);
        //         });
        //     }

        //     if (empty($tin) && empty($vat)) {
        //         $query->orWhere(function ($q) use ($name) {
        //             $q->where('Name', $name);
        //         });
        //     }
            
        //     // Ignore current record for update
        //     if ($findid != null) {
        //         $query->where('id', '!=', $findid);
        //     }
            
        //     $exists = $query->exists();
    
        //     if($exists){
        //         $validator->errors()->add('name', 'Name already exists for this TIN or VAT registration number.');
        //     }
        // });

        $validator->sometimes('TinNumber', [
            'required',
            'string',
            'regex:/^[0-9]+$/',
            function ($attribute, $value, $fail) {
                $length = strlen($value);
                if (!in_array($length, [10, 13])) {
                    $fail('The tin must be exactly 10 or 13 numeric digits.');
                }
            },
        ], function ($input) {
            return $input->is_foreigner == null;
        });

        $validator->sometimes('VatNumber', [
            'required',
            'string',
            'regex:/^[0-9]+$/',
            function ($attribute, $value, $fail) {
                $length = strlen($value);
                if (!in_array($length, [10])) {
                    $fail('The vat reg. number must be exactly 10 numeric digits.');
                }
            },
        ], function ($input) {
            return $input->is_foreigner == null;
        });

        $validator->sometimes('PhoneNumber', [
            'nullable',
            'different:OfficePhoneNumber',
            'string',
            'regex:/^(09|07)\d{8}$/',
            Rule::unique('customers','PhoneNumber')->ignore($findid),
            function ($attribute, $value, $fail) {
                $length = strlen($value);
                if (!in_array($length, [10])) {
                    $fail('The phone number format is incorrect. Use 09 or 07 format');
                }
            },
        ], function ($input) {
            return $input->is_foreigner == null;
        });

        $validator->sometimes('OfficePhoneNumber', [
            'nullable',
            'different:PhoneNumber',
            'string',
            'regex:/^(09|07)\d{8}$/',
            Rule::unique('customers','OfficePhoneNumber')->ignore($findid),
            function ($attribute, $value, $fail) {
                $length = strlen($value);
                if (!in_array($length, [10])) {
                    $fail('The optional phone number format is incorrect. Use 09 or 07 format');
                }
            },
        ], function ($input) {
            return $input->is_foreigner == null;
        });

        $validator->sometimes('DefaultPayment', 'required', function($request) use($category_data) {
            return ($category_data == 'Customer' || $category_data == 'Customer&Supplier');
        });

        $validator->sometimes('IsAllowedCreditSales', 'required', function($request) use($category_data) {
            return ($category_data == 'Customer' || $category_data == 'Customer&Supplier');
        });

        $validator->sometimes('CreditSalesLimitEnd', 'required', function($request) {
            return ($request->IsAllowedCreditSales == 'Allowed' && $request->unlimitflag == 0);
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
                    'DefaultPrice' => $request->CustomerCategory === ["Supplier"] ? "Retailer" : $request->DefaultPayment,
                    'MinimumPurchaseAmount' => $request->MinimumPurchaseAmount,
                    'CreditLimitPeriod' => $request->CreditLimitPeriod,
                    'CreditLimit' => $request->CreditLimit,

                    'IsAllowedCreditSales' => $request->CustomerCategory === ["Supplier"] ? "Not-Allowed" : $request->IsAllowedCreditSales,
                    'CreditSalesLimitStart' => $request->CreditSalesLimitStart,
                    'CreditSalesLimitEnd' => $request->CreditSalesLimitEnd,
                    'CreditSalesLimitFlag' => $request->unlimitflag == null ? 0 : 1,
                    'CreditSalesLimitDay' => $request->CreditSalesLimitDay,
                    'CreditSalesAdditionPercentage' => $request->CreditSalesAdditionPercentage,
                    'SettleAllOutstanding' => $request->settleoutstanding,

                    'old_code' => ($customercode_mode == "Generated" && $settings->CustomerCodeType == 1 && $findid == null) ? $request->CustomerId : $request->CustomerOldCode,
                    'code_mode' => $customercode_mode,

                    'IsWholesaleBefore' => 0,
                    'IsDeleted' => 1,
                    'Reason' => "-"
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
        $cust = customer::find($findid);
        $is_foreigner = $cust->is_foreigner;
        $mrc_values = [];
        $duplicate_mrc = [];
        $seen_mrc = [];
        $incorrect_mrc_format = [];

        $rules = array(
            'row.*.MrcNumber' => 'required',
            'row.*.Status' => 'required',
        );
        $v2 = Validator::make($request->all(), $rules);

        if($request->row != null){

            foreach ($request->row as $key => $check_value){
                $mrc_values[] = $check_value['MrcNumber'] ?? "";
            }
            
            foreach ($request->row as $key => $value){
                $mrc = $value['MrcNumber'] ?? "";
                $index = $value['vals'] ?? "";
                $mrc = trim($mrc);

                $mrc_count = count(array_keys($mrc_values, $mrc));

                if($mrc_count > 1){
                    if (isset($seen_mrc[$mrc])) {
                        $duplicate_mrc[] = [
                            'mrc_number' => $mrc,
                            'index' => $index,
                        ];
                    } 
                    else {
                        $seen_mrc[$mrc] = true;
                    }
                }
                else{
                    $exists = DB::table('mrcs')
                    ->where('MRCNumber', $mrc)
                    ->where('CustomerId', '!=', $findid)  
                    ->exists();

                    if($exists){
                        $duplicate_mrc[] = [
                            'mrc_number' => $mrc,
                            'index' => $index
                        ];
                    }
                }

                if($is_foreigner != 1 && strlen($mrc) != 10){
                    $incorrect_mrc_format[] = [
                        'mrc_number' => $mrc,
                        'index' => $index
                    ];
                }   
            }
        }

        if($v2->passes() && $request->row != null && empty($duplicate_mrc) && empty($incorrect_mrc_format)){
            DB::beginTransaction();
            $mrc_data = [];
            try{
                foreach ($request->row as $key => $value){
                    $mrc_data[] = [
                        "CustomerId" => $findid,
                        "MRCNumber" => strtoupper($value['MrcNumber'] ?? ""),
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
        else if($request->row == null){
            return response()->json(['emptyerror' => "error"]);
        }
        else if(!empty($duplicate_mrc)){
            return response()->json(['duplicate_mrc' => $duplicate_mrc]);
        }
        else if(!empty($incorrect_mrc_format)){
            return response()->json(['incorrect_mrc_format' => $incorrect_mrc_format]);
        }
    }

    public function storeBlacklist(Request $request){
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

    public function updateMRC(Request $request){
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

    public function updateBlacklist(Request $request){
        $recordId = $request->id;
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

    public function fetchCustomerDoc(){
        $customer_id = $_POST['customer_id'];
        $document_data = DB::select('SELECT lookuprefs.LookupName AS doc_type,documents.* FROM documents LEFT JOIN lookuprefs ON documents.document_type=lookuprefs.id WHERE documents.record_id='.$customer_id.' AND documents.record_type="customer" ORDER BY documents.id ASC');

        return response()->json(['document_data' => $document_data]);
    }

    public function uploadCustomerDocument(Request $request){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $findid = $request->uploadRecDoc;
        $document_upload_data = [];

        $rules = array(
            'docrow.*.document_type' => 'required',
            'docrow.*.doc_upload_hidden' => 'required',
            'docrow.*.upload_date' => 'required',
            'docrow.*.expiry_date' => 'required_if:docrow.*.document_type,250,251,252',
            'docrow.*.require_valid_status' => 'required_if:docrow.*.document_type,250,251,252',
            'docrow.*.doc_status' => 'required',
        );
        $v2 = Validator::make($request->all(), $rules);

        if($v2->passes() && $request->docrow != null){
            DB::beginTransaction();
            $expiry_flag = 0;
            try{
                foreach ($request->docrow as $key => $value){
                    $doc = $value['doc_upload'] ?? "";
                    if($doc != null) {
                        $doc_file = $value['doc_upload'];
                        $actual_name = $doc_file->getClientOriginalName();
                        $documentations = $this->randNumber().$findid.'_'.'doc.' . $value['doc_upload']->extension();
                        $docPathIdentification = public_path() . '/storage/uploads/Customer/Documents';
                        $docpathnameIdentification = '/storage/uploads/Customer/Documents/'.$documentations;
                        $doc_file->move($docPathIdentification, $documentations);
                    }
                    if($doc == null) {
                        $documentations = $value['documents'];
                        $actual_name = $value['doc_actual_name'];
                    }
                    
                    $document_upload_data[] = [
                        "record_id" => $findid,
                        "record_type" => "customer",
                        "document_type" => $value['document_type'],
                        "date" => $value['upload_date'],
                        "expiry_date" => $value['expiry_date'],
                        "doc_name" => $documentations,
                        "actual_file_name" => $actual_name,
                        "remark" => $value['doc_remark'],
                        "allow_trade_with_expiry" => $value['require_valid_status'],
                        "status" => $value['doc_status'],
                        "created_at" => Carbon::now(),
                        "updated_at" => Carbon::now()
                    ];

                    if($value['require_valid_status'] == "Yes" && $value['doc_status'] == "Expired"){
                        $expiry_flag = 1;
                    }
                }

                DB::table('documents')->where('record_id',$findid)->where('record_type',"customer")->delete();
                DB::table('documents')->insert($document_upload_data);

                DB::table('customers')->where('customers.id',$findid)->update(['customers.is_contract_expired' => $expiry_flag]);

                DB::table('actions')->insert([
                    'user_id' => $userid,
                    'pageid' => $findid,
                    'pagename' => "customer",
                    'action' => "Document-Uploaded",
                    'status' => "Document-Uploaded",
                    'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                    'created_at' => Carbon::now(),
                    'updated_at'=>Carbon::now()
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

    public function showCustomerDocumentData($id){
        $document_data = DB::select('SELECT lookuprefs.LookupName AS doc_type,documents.* FROM documents LEFT JOIN lookuprefs ON documents.document_type=lookuprefs.id WHERE documents.record_id='.$id.' AND documents.record_type="customer" ORDER BY documents.id ASC');
        return datatables()->of($document_data)
        ->addIndexColumn()
        ->make(true);
    }

    public function getAllCustomerCon(){
        $cus = DB::select('SELECT * FROM customers WHERE customers.id>1 AND customers.CustomerCategory IN("Supplier","Customer&Supplier") ORDER BY customers.Name ASC');
        return response()->json(['cus' => $cus]);    
    }

    public function getLastId(){
        $tinnum = $_POST['tinnum']; 
        $customer = customer::where('TinNumber',$tinnum)->orderBy('id','DESC')->skip(0)->take(1)->get();
        return response()->json(['customer' => $customer]);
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
    
    public function editBlacklist($id){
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

    public function deleteMRC($id){
        $mrc = mrc::find($id);
        $mrcnum = $mrc->MRCNumber;
        $receiving = DB::select('SELECT * FROM receivings WHERE CustomerMRC='.$mrcnum.'');
        $receivinghold = DB::select('SELECT * FROM receivingholds WHERE CustomerMRC='.$mrcnum.'');
        if($receiving == null && $receivinghold == null){
            $mrc->delete();
            return Response::json(['success' => 'MRC Record Deleted success fully']);
        }
        return Response::json(['errors' => 'There is some record saved with this MRC Number']);
    }

    public function deleteBlackList(Request $request, $id){
        $cname = $request->input('name');
        $upcus = DB::select("UPDATE customers SET ActiveStatus='Active' WHERE Name='$cname'");
        $blacklist = blacklist::find($id);
        $blacklist->delete();
        return Response::json(['success' => 'Blacklist Record Deleted success fully',$cname]);
    }

    public function randNumber(): int{
        return random_int(100000, 999999);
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
