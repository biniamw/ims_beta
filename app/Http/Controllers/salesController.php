<?php

namespace App\Http\Controllers;

use Session;
use Response;
use Carbon\Carbon;
use App\Models\{Creditlogs,uom,User,store,Sales,Testm,Regitem,
                setting,customer,Proforma,storemrc,SalesHold,Salesitem,
                settlement,ProformaItem,Storemrcuser,storeassignment,salesHoldDetails
                };
use Illuminate\Http\Request;
use App\Rules\OneOf;
//use DB;
//use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Notifications\TaskComplete;
use App\Notifications\TestNotificatio;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Validator;
use App\Notifications\RealTimeNotification;
use Illuminate\Support\Facades\Notification;
Use Exception;
class salesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function getreorder(){
        // $countitem = DB::table('serialandbatchnums')->where('header_id', '=', $headerid)->where('item_id', '=', $itemid)->get();
        // $getCountItems = $countitem->count();
        $c=DB::select('SELECT COUNT(regitems.id) AS ReorderCount FROM regitems WHERE regitems.LowStock>(SELECT (SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0)))FROM transactions WHERE transactions.ItemId=regitems.id) AND COALESCE(regitems.LowStock,0)>0');
        foreach($c as $coutn){
            $cc=$coutn->ReorderCount;
        }

        return Response::json(['no' =>$cc]);
    }
    public function testitem(){
        $ste=[];
        $userid=Auth()->user()->id;
        $store=DB::select('SELECT StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=4');
        foreach($store as $st){
            $ste[]=$st->StoreId;
        }
        $item=transaction::with('items')->get();
        return Response::json(['data' =>$ste,'item'=>$item]);
    }
    public function index()
    {
        //
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $cosetype=$settingsval->costType;
        $pendingdays=setting::where('id',1)->first()->pendingdays;
        session()->put('Wholeseller','Wholeseller');
        session()->put('Retailer','Retailer');
        $rt=session()->get('Retailer');
        $ws=session()->get('Wholeseller');
        $customerSrc=DB::select('select * from customers where CustomerCategory!="Supplier" and CustomerCategory!="Foreigner-Supplier"  and ActiveStatus="Active" and DefaultPrice!="" and IsDeleted=1 and id>=2 and DefaultPrice IN("'.$rt.'","'.$ws.'") order by Name asc');
        $customerSrcr=customer::where('CustomerCategory','!=','Supplier')->where('CustomerCategory','!=','Foreigner-Supplier')->where('DefaultPrice','Retailer')->where('id','>',1)->get();
        $customerSrcw=customer::where('CustomerCategory','!=','Supplier')->where('CustomerCategory','!=','Foreigner-Supplier')->Where('DefaultPrice','Wholeseller')->where('salesamount','>=',50000)->get();
        $customerSrcwexipre=customer::where('CustomerCategory','!=','Supplier')->where('CustomerCategory','!=','Foreigner-Supplier')->Where('DefaultPrice','Wholeseller')->where('salesamount','<',50000)->get();
        $storeSrc=DB::select('SELECT StoreId,stores.Name as StoreName FROM storeassignments INNER JOIN stores ON storeassignments.StoreId=stores.id WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=4 AND stores.ActiveStatus="Active" AND stores.type="Shop" AND stores.IsDeleted=1');
        $itemSrc=DB::select('SELECT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.StoreId FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=4) group by transactions.StoreId,transactions.ItemId,regitems.Name,regitems.Code,regitems.SKUNumber');
        $itemSrcs=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=4 )');
        $itemSrcss=DB::select('SELECT DISTINCT ItemId,regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE regitems.ActiveStatus="Active" AND regitems.Type!="Service" AND FiscalYear='.$fiscalyr.' AND StoreId IN(Select StoreId from storeassignments where UserId ='.$userid.' AND storeassignments.Type=4 )');
        $mrc=DB::select('SELECT MRCId,companymrcs.MRCNumber as MRCNumber FROM mrcassignments INNER JOIN companymrcs ON mrcassignments.MRCId=companymrcs.id WHERE mrcassignments.UserId="'.$userid.'" AND mrcassignments.Type=1 AND companymrcs.ActiveStatus="Active" AND companymrcs.IsDeleted=1');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        return view('sales.sales',
                    ['cosetype'=>$cosetype,
                    'customerSrc'=>$customerSrc,
                    'storeSrc'=>$storeSrc,
                    'storeSrc1'=>$storeSrc,
                    'itemSrc'=>$itemSrc,
                    'itemSrcs'=>$itemSrcs,
                    'itemSrcss'=>$itemSrcss,
                    'mrc'=>$mrc,
                    'customerSrcr'=>$customerSrcr,
                    'customerSrcw'=>$customerSrcw,
                    'customerSrcwexipre'=>$customerSrcwexipre,
                    'fiscalyears'=>$fiscalyears
                ]);
    }
    
    public function salescount($fiscalyr){
        $ste[]='';
        $userid=Auth()->user()->id;
        $storeid=storeassignment::where('UserId',$userid)->where('Type',4)->get(['StoreId']);
        foreach($storeid as $store){
            $ste[]=$store->StoreId;
        }
        $pendingdays=setting::where('id',1)->first()->pendingdays;
        $update=Sales::where([['Status','pending..'],['ispermitted',0],['fiscalyear',$fiscalyr],[DB::raw('DATEDIFF(CURDATE(),sales.CreatedDate)'),'>',$pendingdays]])->orWhere([['Status', 'Checked'],['ispermitted',0],['fiscalyear',$fiscalyr],[DB::raw('DATEDIFF(CURDATE(),sales.CreatedDate)'),'>',$pendingdays]])->update(['pendingdays'=>DB::raw('DATEDIFF(CURDATE(),sales.CreatedDate)'),'ischecked'=>1]);
        $pendingsales=Sales::where([['fiscalyear',$fiscalyr],['Status','pending..']])->whereIn('StoreId',$ste)->count();
        $pendingsaleswait=Sales::where([['fiscalyear',$fiscalyr],['Status','pending..'],['pendingdays','>=',$pendingdays]])->whereIn('StoreId',$ste)->count();
        $checkedsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Checked']])->whereIn('StoreId',$ste)->count();
        $checkedsaleswait=Sales::where([['fiscalyear',$fiscalyr],['Status','Checked'],['pendingdays','>=',$pendingdays]])->whereIn('StoreId',$ste)->count();
        $cancelsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Cancel']])->whereIn('StoreId',$ste)->count();
        $cancelConfirmedsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Cancel-Confirmed']])->whereIn('StoreId',$ste)->count();
        $voidsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Void']])->whereIn('StoreId',$ste)->count();
        $testsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Test']])->whereIn('StoreId',$ste)->count();
        $testconfirmedsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Test-Confirmed']])->whereIn('StoreId',$ste)->count();
        $refundsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Refund']])->whereIn('StoreId',$ste)->count();
        $confirmsales=Sales::where([['fiscalyear',$fiscalyr],['Status','Confirmed']])->whereIn('StoreId',$ste)->count();
        $totalsales=Sales::where('fiscalyear',$fiscalyr)->whereIn('StoreId',$ste)->count();
        return Response::json(['success' =>200,
        'pendingsales'=>$pendingsales,
        'pendingsaleswait'=>$pendingsaleswait,
        'checkedsales'=>$checkedsales,
        'checkedsaleswait'=>$checkedsaleswait,
        'cancelsales'=>$cancelsales,
        'cancelConfirmedsales'=>$cancelConfirmedsales,
        'voidsales'=>$voidsales,
        'testsales'=>$testsales,
        'testconfirmedsales'=>$testconfirmedsales,
        'refundsales'=>$refundsales,
        'confirmsales'=>$confirmsales,
        'totalsales'=>$totalsales,
    ]);
    }
    public function userandstore(){
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $storeid=storeassignment::where('UserId',$userid)->where('Type',5)->get(['StoreId']);
        return Response::json(['success' =>$storeid]);
        
    }
    public function salelist($fy){
        $ste[]='';
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $storeid=storeassignment::where('UserId',$userid)->where('Type',4)->get(['StoreId']);
        foreach($storeid as $store){
            $ste[]=$store->StoreId;
        }
        $getStItem=Sales::join('customers','customers.id','=','sales.CustomerId')
            ->join('stores','stores.id','=','sales.StoreId')
            ->whereIn('sales.StoreId',$ste)
            ->where('sales.fiscalyear',$fy)
            ->get(['customers.CustomerCategory','customers.Name','customers.TinNumber','customers.VatType','customers.Witholding','sales.id','sales.type','sales.PaymentType','sales.ischecked','sales.ispermitted','sales.VoucherType','sales.CustomerMRC','sales.invoiceNo','sales.WitholdAmount','sales.SubTotal','stores.Name as StoreName','sales.CreatedDate','sales.Status','sales.VoucherNumber','sales.StoreId']);
            return datatables()->of($getStItem)->addIndexColumn()->toJson();
    }
    public function waitedpendingsales($fiscalyr){
        $pendingdays=setting::where('id',1)->first()->pendingdays;
        $getStItem=Sales::join('customers','customers.id','=','sales.CustomerId')
            ->join('stores','stores.id','=','sales.StoreId')
            ->where([['sales.Status','pending..'],['sales.fiscalyear',$fiscalyr],['sales.pendingdays','>=',$pendingdays]])->orWhere([['sales.Status','Checked'],['sales.fiscalyear',$fiscalyr],['sales.pendingdays','>=',$pendingdays]])
            ->get(['customers.CustomerCategory','customers.Name','customers.TinNumber','customers.VatType','customers.Witholding','sales.id','sales.pendingdays','sales.type','sales.ispermitted','sales.authorizedate','sales.authorizedby','sales.PaymentType','sales.VoucherType','sales.CustomerMRC','sales.invoiceNo','sales.WitholdAmount','sales.SubTotal','stores.Name as StoreName','sales.CreatedDate','sales.Status','sales.VoucherNumber','sales.StoreId']);
        return datatables()->of($getStItem)->addIndexColumn()->toJson();
    }
    public function salesholdlist()
    {
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $salehol=DB::select('SELECT sales_holds.id,sales_holds.type,sales_holds.holdnumber,sales_holds.invoiceNo,customers.CustomerCategory,customers.Name, customers.TinNumber, sales_holds.PaymentType,sales_holds.VoucherType,sales_holds.VoucherNumber,sales_holds.CustomerMRC,stores.Name as StoreName,sales_holds.VoidedDate,sales_holds.Status FROM sales_holds INNER JOIN customers ON sales_holds.CustomerId=customers.id INNER JOIN stores ON sales_holds.StoreId=stores.id WHERE sales_holds.StoreId IN (SELECT storeassignments.StoreId FROM storeassignments WHERE storeassignments.UserId="'.$userid.'" AND storeassignments.Type=4)');
        return datatables()->of($salehol)->addIndexColumn()->toJson();
    }
        public function store(Request $request){
            $customerid=$request->customer;
            $vnumber=$request->voucherNumber;
            $invumber=$request->invoiceNo;
            $paymentype=$request->paymentType;
            $mrcnum=$request->CustomerMRC;
            $storeID=$request->store;
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $fychanged=$settingsval->IsFiscalYearChanged;
            $vtype='Fiscal-Receipt';
            $CustomerId='';
            $customervalidation='';
            $CustomerType='';
            $DefaultPrice='';
            $INVN=NULL;
            $idup=$request->id;
            $isaddsales=0;
            $lastediteday='';
            $lasteditedby='';
            $fiscalyears=0;
            $dateerrorval=0;
            $fiscaly=0;
            if($idup==null){
                $isaddsales=0;
                $user=Auth()->user()->FullName;
            }
            else{
                $user=Sales::where('id',$request->id)->latest()->first()->Username;
                $isaddsales=$idup;
                $lastediteday=now();
                $lasteditedby=Auth()->user()->FullName;
            }
            if($request->store!=null){
                $fiscalyears=store::where('id',$request->store)->latest()->first()->FiscalYear;
            }
            switch ($request->paymentType) {
                case 'Credit':
                    $salesdate = Carbon::parse($request->date);
                    $expiredate=  Carbon::parse($salesdate)->addDays($request->creditsalespaymenterminput);
                    $exdate=Carbon::parse($expiredate)->format('Y-m-d');
                    break;
                
                default:
                    $exdate='';
                    break;
            }
            if($request->store!=null && $fiscalyr==$fiscalyears && $fychanged==0){
                $fiscaly=$fiscalyr."-07-08";
                if($request->date>=$fiscaly){
                    $dateerrorval=1;
                } else{
                    $dateerrorval=-1;
                }
            }
            switch ($dateerrorval) {
                case 1:
                    return Response::json([
                        'dateerrorval' => $dateerrorval,
                        
                    ]);
                    break;
                default:
                        switch ($request->salestype) {
                            case 1:
                                    
                                    switch ($request->voucherType) {
                                        case 'Fiscal-Receipt':
                                            $validator = Validator::make($request->all(), [
                                                'customer' => ['required'],
                                                'paymentType' => ['required'],
                                                'voucherType' => ['required'],
                                                'voucherNumber' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($vnumber,$mrcnum) {
                                                    return $query->where([['VoucherNumber', $vnumber],['CustomerMRC', $mrcnum]]);
                                                })->ignore($idup)],
                                                'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($invumber,$mrcnum) {
                                                    return $query->where([['invoiceNo', $invumber],['CustomerMRC', $mrcnum]]);
                                                })->ignore($idup)],
                                                'date' => ['required','before:now'],
                                                'store' => ['required'],
                                            ]);
                                            break;
                                        default:
                                            $validator = Validator::make($request->all(), [
                                                'customer' => ['required'],
                                                'paymentType' => ['required'],
                                                'voucherType' => ['required'],
                                                'voucherNumber' => ['required_if:voucherType,Manual-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($vnumber,$paymentype) {
                                                        return $query->where([['VoucherNumber', $vnumber],['PaymentType', $paymentype]]);
                                                    })->ignore($idup)],
                                                'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($invumber,$mrcnum) {
                                                    return $query->where([['invoiceNo', $invumber],['CustomerMRC', $mrcnum]]);
                                                })->ignore($idup)],
                                                'date' => ['required','before:now'],
                                                'store' => ['required'],
                                            ]);
                                            break;
                                    }
                                            switch ($request->creditsalesmaxamounti) {
                                                case 0:
                                                    $validator->sometimes('grandtotali', 'numeric|min:'.$request->creditsalesminamounti, function ($input) {
                                                        return $input->paymentType=='Credit';
                                                    });
                                                    break;
                                                default:
                                                    $validator->sometimes('grandtotali', 'numeric|min:'.$request->creditsalesminamounti.'|max:'.$request->creditsalesmaxamounti, function ($input) {
                                                        return $input->paymentType=='Credit';
                                                    });
                                                    break;
                                            }
                                            switch ($request->iscustomernewholesale) {
                                                case 0:
                                                    $validator->sometimes('subtotali', 'numeric|min:'.$request->MinimumPurchaseAmount, function ($input) {
                                                        return $input->wholesalexpireflag==3;
                                                        });
                                                    break;
                                                default:
                                                    break;
                                            }
                                            $validator->sometimes('subtotali', 'gt:'.$request->CreditLimit, function ($input) {
                                                return $input->wholesalexpireflag==2;
                                            });

                                break;
                            
                            default:
                                    $validator = Validator::make($request->all(), [
                                                'customer' => ['required'],
                                                'paymentType' => ['required'],
                                                'salestype' => ['required'],
                                                'date' => ['required','before:now'],
                                                'store' => ['required'],
                                            ]);
                                break;
                        }
                        
                            $rules=array(
                                    'row.*.ItemId' => 'required',
                                    'row.*.Quantity' => 'required|gt:0|same:row.*.serialNo',
                                    'row.*.UnitPrice' => 'required|gt:0',
                                    'row.*.BeforeTaxPrice' => 'required|gt:0',
                                    'row.*.TaxAmount' => 'required',
                                    'row.*.TotalPrice' => 'required|gt:0',
                                    'row.*.DefaultUOMId' => 'required|gt:0',
                                    'row.*.NewUOMId' => 'required|gt:0',
                                    'row.*.ConversionAmount' => 'required|gt:0',
                                    'row.*.ConvertedQuantity' => 'required|gt:0',
                            );
                            $v2= Validator::make($request->all(), $rules);
                            
                            if ($validator->passes() && $v2->passes() && ($request->row!=null)) {
                                try{
                                
                                    $getitems=[];
                                    $getall=[];
                                    $unitprice=[];
                                    $itemdata=[];
                                    $cust=customer::findOrFail($request->customer);
                                    $DefaultPrice=$cust->DefaultPrice;
                                    $sale=Sales::updateOrCreate(['id' =>$request->id], [
                                    'CustomerId' => $request->customer,
                                    'type' => trim($request->saleType),
                                    'PaymentType' => trim($request->paymentType),
                                    'VoucherNumber' =>$request->voucherNumber,
                                    'invoiceNo'=>$request->invoiceNo,
                                    'CustomerMRC'=>$request->CustomerMRC,
                                    'VoucherType' => trim($request->voucherType),
                                    'CreatedDate' => $request->date,
                                    'settlementexpiredate' => $exdate,
                                    'StoreId' => $request->store,
                                    'WitholdAmount' =>$request->witholdingAmntin,
                                    'DiscountPercent' =>$request->discountpercenti,
                                    'DiscountAmount' =>$request->discountamountli,
                                    'NetPay' => $request->netpayin,
                                    'Vat' => $request->vatAmntin,
                                    'Common'=>$request->salecounti,
                                    'memo'=>trim($request->memo),
                                    'Status' =>$request->status,
                                    'Username'=>$user,
                                    'SubTotal' =>$request->subtotali,
                                    'Tax' =>$request->taxi,
                                    'GrandTotal' =>$request->grandtotali,
                                    'NetPay' =>$request->netpayin,
                                    'vat' =>$request->vatAmntin,
                                    'lasteditedby'=>$lasteditedby,
                                    'lasteditedate'=>$lastediteday,
                                    'WitholdSetle'=>'0',
                                    'VatSetle'=> '0',
                                    'fiscalyear' =>$fiscalyr,
                                    'wholesalexpireflag'=>$request->wholesalexpireflag,
                                    'creditpercentage'=>$request->creditpercentage,
                                    'salestype'=>$request->salestype,
                                    
                                    ]);
                                    foreach ($request->row as $key => $value)
                                    {
                                        $itemdata[(int)$value['ItemId']] = 
                                        [ 
                                            'Quantity' =>(int)$value['Quantity'],
                                            'UnitPrice'=>(float)$value['UnitPrice'],
                                            'Dprice'=>$value['Dprice'],
                                            'StoreId'=>$value['StoreId'],
                                            'Discount'=>(float)$value['Discount'],
                                            'DiscountAmount'=>(float)$value['DiscountAmount'],
                                            'BeforeTaxPrice'=>(float)$value['BeforeTaxPrice'],
                                            'TaxAmount'=>(float)$value['TaxAmount'],
                                            'TotalPrice'=>(float)$value['TotalPrice'],
                                            'ConvertedQuantity'=>(float)$value['ConvertedQuantity'],
                                            'ConversionAmount'=>(float)$value['ConversionAmount'],
                                            'NewUOMId'=>(int)$value['NewUOMId'],
                                            'DefaultUOMId'=>(int)$value['DefaultUOMId'],
                                            'Common'=>(int)$value['Common'],
                                            'TransactionType'=>$value['TransactionType'],
                                            'ItemType'=>$value['ItemType'],
                                            'serialNumber'=>$value['serialNumber'],
                                            'RetailerPrice'=>(float)$value['retailprice'],
                                            'Wholeseller'=>(float)$value['wholesaleprice'],
                                            'wholesaleflag'=>(int)$value['wholesaleflag'],
                                        ];
                                    }
                                    $sale->items()->sync($itemdata);
                                    $headerid=Sales::where('Username',$user)->latest()->first()->id;
                                    if($DefaultPrice==="Wholeseller"){
                                        $itemunderetail=[];
                                        $getallitemwithflag='';
                                        $getMinimumStockConfirmed=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                                        foreach($getMinimumStockConfirmed as $row){
                                                $avaq=$row->ApprovedItems;
                                        }
                                            $avaqp = (float)$avaq;
                                            if($avaqp>=1){
                                                $getItemLists=DB::select('SELECT DISTINCT regitems.Name AS Name,trs.ItemId AS ItemId FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId ='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                                                
                                            foreach ($getItemLists as $itemlist)
                                            {
                                                $itemName=$itemlist->Name;
                                                $itemunderetail[]=$itemlist->ItemId;
                                            }
                                            $result = array_intersect($itemunderetail, $getallitemwithflag);
                                            $notification=array
                                            (
                                                'message'=>'You can not sale in Wholesale price the following items '.$avaqp.' items '.$itemName,
                                            );
                                            sort($result);
                                            sort($itemunderetail);
                                            if($result==$itemunderetail){ //check if both array are equal
                                                $msgflag="both are equal";
                                                switch ($request->salestype) {
                                                    case 1:
                                                        
                                                        switch ($isaddsales) {
                                                            case 0:
                                                                $this->autoincrementinvoice($request->voucherType,$request->paymentType,$request->store,$request->CustomerMRC,$request->voucherNumber,$request->invoiceNo);
                                                                break;
                                                            default:
                                                            $this->autoincrementinvoiceonedit($request->voucherType,$request->store,$request->CustomerMRC);
                                                                break;
                                                        }
                                                        break;
                                                    
                                                    default:
                                                        # code...
                                                        break;
                                                }
                                                
                                                return Response::json(['success' => '1','aquan'=>$avaqp]);
                                            }
                                            else{
                                                $msgflag="both are not equal";
                                                $deletesalesitems=Salesitem::where('HeaderId',$headerid)->delete();
                                                $deletesales=Sales::where('id',$headerid)->delete();
                                                
                                                return Response::json(['pendingerror' => 'error','countedval'=>$avaqp,'countItems'=>$getItemLists,'underetail items'=>$itemunderetail,'items'=>$getitems,'getitemwithflag'=>$getallitemwithflag,'itemwithpermission'=>$result,'msgflag'=>$msgflag]);
                                            }
                                        }
                                        else if($avaqp==0){
                                            switch ($request->salestype) {
                                                case 1:
                                                            switch ($isaddsales) {
                                                            case 0:
                                                                $this->autoincrementinvoice($request->voucherType,$request->paymentType,$request->store,$request->CustomerMRC,$request->voucherNumber,$request->invoiceNo);
                                                                break;
                                                            default:
                                                                $this->autoincrementinvoiceonedit($request->voucherType,$request->store,$request->CustomerMRC);
                                                                break;
                                                        }
                                                    break;
                                                
                                                default:
                                                    # code...
                                                    break;
                                            }
                                            
                                            return Response::json(['success' => '1','aquan'=>$avaqp]);
                                        }
                                    }
                                    else{
                                        switch ($request->salestype) {
                                            case 1:
                                                    switch ($isaddsales) {
                                                        case 0:
                                                            $this->autoincrementinvoice($request->voucherType,$request->paymentType,$request->store,$request->CustomerMRC,$request->voucherNumber,$request->invoiceNo);
                                                            break;
                                                        default:
                                                            $this->autoincrementinvoiceonedit($request->voucherType,$request->store,$request->CustomerMRC);
                                                            break;
                                                    }
                                                    
                                                break;
                                            
                                            default:
                                                # code...
                                                break;
                                        }
                                        return Response::json(['success' => 1]);
                                    }
                                    //return Response::json(['success' => '1']);
                                }
                                catch(Exception $e)
                                {
                                    return Response::json(['dberrors' =>  $e->getMessage()]);
                                }
                            }
                        
                        if($validator->fails()){
                            return Response::json(['errors' => $validator->errors()]);
                        }
                        if($request->row==null){
                            return Response::json(['noitem' => '1']);
                        }
                        if($v2->fails()){
                            return response()->json([
                                'errorv2'  => $v2->errors()->all()]);
                        }
                    break;
            }
            
    }
    public function autoincrementinvoiceonedit($voucherType,$store,$CustomerMRC){
        switch ($voucherType) {
            case 'Fiscal-Receipt':
                $cashinvoice=Sales::where([['StoreId',$store],['CustomerMRC',$CustomerMRC],['PaymentType','Cash'],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                $creditinvoice=Sales::where([['StoreId',$store],['CustomerMRC',$CustomerMRC],['PaymentType','Credit'],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                $fsnumber=Sales::where([['StoreId',$store],['CustomerMRC',$CustomerMRC]])->latest()->first()->VoucherNumber;
                $cashinvoice_value=explode("-", $cashinvoice);
                $cashcount=count($cashinvoice_value);
                $cashafter=$cashinvoice_value[$cashcount-1];
                $cashinvoice_value = (int) $cashafter;
                
                $creditinvoice_value=explode("-", $creditinvoice);
                $creditcount=count($creditinvoice_value);
                $creditafter=$creditinvoice_value[$creditcount-1];
                $creditinvoice_value = (int) $creditafter;
                $fsnumber = (int) $fsnumber;
                $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->update(['fsnumber'=>$fsnumber,'fiscalcashinvoice'=>$cashinvoice_value,'fiscalcreditinvoice'=>$creditinvoice_value]);
                break;
            default:
                $cashinvoice=Sales::where([['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Cash'],['Status','!=','Cancel']])->latest()->first()->VoucherNumber;
                $creditinvoice=Sales::where([['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Credit'],['Status','!=','Cancel']])->latest()->first()->VoucherNumber;
                $cashinvoice= (int) $cashinvoice;
                $creditinvoice= (int) $creditinvoice;
                $storeupdate=store::where('id',$store)->update(['manualcashinvoice'=>$cashinvoice,'manualcreditinvoice'=>$creditinvoice]);
                break;
        }
    }
    public function autoincrementinvoice($voucherType,$paymentType,$store,$CustomerMRC,$fsnumber,$invoice){
        switch ($voucherType) {
            case 'Fiscal-Receipt':
                switch ($paymentType) {
                    case 'Cash':
                        $column='fiscalcashinvoice';
                        break;
                    default:
                    $column='fiscalcreditinvoice';
                        break;
                }
                $fs_value = (int) $fsnumber;
                $invoice_value=explode("-", $invoice);
                $count=count($invoice_value);
                $after=$invoice_value[$count-1];
                $invoice_value = (int) $after;
                $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->update(['fsnumber'=>$fs_value,$column=>$invoice_value]);
                break;
            default:
                    switch ($paymentType) {
                        case 'Cash':
                        $column='manualcashinvoice';
                            break;
                        default:
                        $column='manualcreditinvoice';
                            break;
                    }
                    $fsnumber= (int) $fsnumber;
                    $storeupdate=store::where('id',$store)->update([$column=>$fsnumber]);
                    
                break;
        }
    }
    public function showSaleinfo($id){
        $issalesissettled=0;
        $vatsitholdsettle=0;
        $sales=Sales::FindorFail($id);
        $createdate=$sales->CreatedDate;
        $store=$sales->StoreId;
        $status=$sales->Status;
        $custid=$sales->CustomerId;
        $cust=customer::FindorFail($custid);
        $custvat=$cust->VatType;
        $salesamount=$cust->salesamount;
        $custwithold=$cust->Witholding;
        $lasteditedate='';
        $checkedate='';
        $confirmdate='';
        $authorizedate='';
        $createdat='';
            if($custvat!=0 || $custwithold!=0){
            $sumofsalesperday=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('SubTotal');
            if($sumofsalesperday>10000){
                $vatsitholdsettle=round($sumofsalesperday,2);
                $iswitholdsettled=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('WitholdSetle');
                $isvatsettled=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('VatSetle');
                if($status=="Void" || $status=="Refund" || $status=="Cancel" || $status=="Test" ){
                    $issalesissettled=0;
                }
                else{
                    $issalesissettled=1;   
                }
            } else{
                $vatsitholdsettle=0;
            }
        }
        $sale=Sales::with('customers:id,Name,Code,DefaultPrice,CustomerCategory,TinNumber,VatType,Witholding,salesamount,CreditLimit,IsAllowedCreditSales,IsWholesaleBefore,MinimumPurchaseAmount','Stores:id,Name')->withCount('items as totalitems')->where('id',$id)->get();
            $createdat = Carbon::createFromFormat('Y-m-d H:i:s', $sales->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            if($sales->lasteditedate!=null){
                $lasteditedate = Carbon::createFromFormat('Y-m-d H:i:s', $sales->lasteditedate)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            }
            if($sales->CheckedDate!=null){
                $checkedate = Carbon::createFromFormat('Y-m-d H:i:s', $sales->CheckedDate)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            }
            if($sales->ConfirmedDate!=null){
                $confirmdate = Carbon::createFromFormat('Y-m-d H:i:s', $sales->ConfirmedDate)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            }
            if($sales->authorizedate!=null){
                $authorizedate = Carbon::createFromFormat('Y-m-d H:i:s', $sales->authorizedate)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            }
        return Response::json([
                                'success' =>200,
                                'data'=>$sale,
                                'created'=>$createdat,
                                'lasteditedate'=>$lasteditedate,
                                'checkedate'=>$checkedate,
                                'confirmdate'=>$confirmdate,
                                'issalesissettled'=>$issalesissettled,
                                'authorizedate'=>$authorizedate,
                                'vatsitholdsettle'=>$vatsitholdsettle,
                                'custvat'=>$custvat,
                                'custwithold'=>$custwithold
                            ]);
    }
        public function checksync(){
            $sale=Sales::select('id','CustomerId','StoreId')->with(['customers'=>function($query){
                return $query->select('id','Name');  
            },'stores'=>function($query){
                return $query->select('id','Name');}])->withCount('items as totalquantity')->where('sales.FiscalYear',2022)->get();
            //$sale=Sales::with('trans')->where('id',815916)->get();
            return view('sales.salesp',['sale'=>$sale]);
            //return Response::json(['success' => '1','data'=>$sale]);
        }
        
        public function getsalesitemdetails($itemId,$storeId,$headerid){
            $ItemId=$itemId;
            $columnName="id";
            $Regitem=DB::select('SELECT regitems.id,regitems.MeasurementId,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.Maxcost,averageCost,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus,regitems.wholeSellerMinAmount,regitems.MinimumStock FROM regitems INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$itemId);
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $getQuantity=DB::select('select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$storeId.' and transactions.ItemId='.$itemId.'');
            $getCheckedPending=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS CheckedQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.StoreId='.$storeId.' AND salesitems.ItemId='.$itemId.' AND salesitems.HeaderId!='.$headerid.'');
            $CheckedQuantitywithoutstore=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS CheckedQuantitywithoutstore FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.ItemId='.$itemId.' AND salesitems.HeaderId!='.$headerid.'');
            $getAllQuantity=DB::select('select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AllAvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId='.$itemId.'');
            return response()->json(['Regitem'=>$Regitem,
                                    'getQuantity'=>$getQuantity,
                                    'getAllQuantity'=>$getAllQuantity,
                                    'headerid'=>$headerid,
                                    'getCheckedPending'=>$getCheckedPending,
                                    'CheckedQuantitywithoutstore'=>$CheckedQuantitywithoutstore,
                                ]);
        }
        public function showItemInfoCon($itemId,$storeId) {
            $ItemId=$itemId;
            $columnName="id";
            $Regitem=DB::select('SELECT regitems.id,regitems.MeasurementId,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.minCost,regitems.Maxcost,averageCost,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus,regitems.wholeSellerMinAmount,regitems.MinimumStock,regitems.itemGroup FROM regitems INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$itemId);
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $getQuantity=DB::select('SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$storeId.' and transactions.ItemId='.$itemId.'');
            $getCheckedPending=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS CheckedQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.ItemId='.$itemId.'');
            $pendinquantityinstore=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS pendinquantityinstore FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.StoreId='.$storeId.' AND salesitems.ItemId='.$itemId.'');
            $getAllQuantity=DB::select('SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AllAvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId='.$itemId.'');
            return response()->json(['Regitem'=>$Regitem,'getQuantity'=>$getQuantity,'getAllQuantity'=>$getAllQuantity,'getCheckedPending'=>$getCheckedPending,'pendinquantityinstore'=>$pendinquantityinstore]);
        }
    public function salechildsalelist($id)
    {   
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $store=Sales::where('id',$id)->first()->StoreId;
        //$salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.HeaderId='.$id);
        $salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,
        regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,
        uoms.id AS UOMID,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,
        salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller,
        salesitems.wholesaleflag,salesitems.DiscountAmount,salesitems.NewUOMId,salesitems.DefaultUOMId,salesitems.Common,salesitems.StoreId,salesitems.DefaultUOMId,
        salesitems.ConvertedQuantity,salesitems.ConversionAmount,
        (SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId IN(select id from stores where stores.IsDeleted=1) AND 
        transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,
        (SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(select id from stores where stores.IsDeleted=1) AND 
        salesitems.HeaderId!='.$id.' AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity,
        (SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))  from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId=salesitems.StoreId and transactions.ItemId=salesitems.ItemId) AS avalaiblequantity,
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN regitems ON salesit.ItemId=regitems.id INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesit.StoreId=salesitems.StoreId AND salesit.ItemId=salesitems.ItemId) AS PendinginStore,
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN regitems ON salesit.ItemId=regitems.id INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesit.ItemId=salesitems.ItemId) AS PendingandChecked
        FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN stores ON salesitems.StoreId=stores.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.TransactionType="Sales" AND salesitems.HeaderId='.$id);
        return Response::json([
            'salechild' =>$salechild
        ]);
    }
    function saleinfoslateitemlist($id){
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        //$salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.HeaderId='.$id);
        $salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller,(SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId IN(select id from stores where stores.IsDeleted=1) AND transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,(SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(select id from stores where stores.IsDeleted=1) AND salesitems.HeaderId!='.$id.' AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN stores ON salesitems.StoreId=stores.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.TransactionType="Sales" AND salesitems.HeaderId='.$id);
            return datatables()->of($salechild)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $saletype=Sales::where('id',$data->HeaderId)->first()->type;
                $cid=Sales::where('id',$data->HeaderId)->first()->CustomerId;
                $cust=customer::FindorFail($cid);
                $DefaultPrice=$cust->DefaultPrice;
                $CreditLimit =(float)$cust->CreditLimit;
                $CreditLimitPeriod=$cust->CreditLimitPeriod;
                $colors=null;
                $dprice=null;
                if($DefaultPrice=="Wholeseller"){
                $getTotalSumLimitDay=DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$cid.'');
                foreach($getTotalSumLimitDay as $row)
                {
                        $sum=$row->TotalSales;
                }
                $totalsum = (float)$sum;
                if($totalsum<$CreditLimit)
                {
                    $dprice="Retailer";
                    $colors="red";
                }
                else
                {
                    $dprice="Wholeseller";
                    $colors="yellow";
                }    
            }
            else{
                $dprice=$DefaultPrice;
                $colors="yellow"; 
            }
            $unitprice=$data->UnitPrice;
            $retailprice=$data->RetailerPrice;
            $wholesaleprice=$data->Wholeseller;
            $defualPrice=$data->Dprice;
            $retaillink='';
            $wholesalelink='';
            $serialink='';
            $requireSerial=$data->RequireSerialNumber;
            $requireExpiredate=$data->RequireExpireDate;
            $DefaultPrice=$data->DefaultPrices;
            $serial=$data->serialNumber!=''?$data->serialNumber:0;
            $user=Auth()->user();
        
        if($DefaultPrice=='Wholeseller'){
            if($user->can('Price-Switch')){
                
                if($colors=="red"){
                    if((float)$data->Quantity>=(float)$data->minamount){
                        $balance=(float)$data->Balance;
                        if((float)$balance>(float)$data->minamount){
                        $wholesalemax=(float)$data->Balance-(float)$data->PendingQuantity-(float)$data->minstock;
                        if((float)$wholesalemax>0 && (float)$wholesalemax>(float)$data->minamount){
                                if((float)$wholesaleprice==0){
                                    $retaillink='';
                                    $wholesalelink='';
                                }else{
                                    if($defualPrice==='Rp'){
                                
                                    $wholesalelink=' <a class="btn btn-icon btn-gradient-info btn-sm" data-lname="wholesale" data-id="'.$data->id.'" onclick=defaultpricechange('.$data->id.',"retailer",'.$data->Quantity.','.$data->minamount.','.$data->ItemId.','.$data->StoreId.','.$data->HeaderId.') title="Change to wholeseller" style="color: white;">
                                        <i class="fa fa-toggle-on"></i>
                                    </a>';
                                    }
                                    if($defualPrice==='Ws'){
                                        $retaillink=' <a class="btn btn-icon btn-gradient-info btn-sm" data-lname="retailer" data-id="'.$data->id.'" onclick=defaultpricechange('.$data->id.',"wholeseller",'.$data->Quantity.','.$data->minamount.','.$data->ItemId.','.$data->StoreId.','.$data->HeaderId.') title="Change to retailer" style="color: white;">
                                        <i class="fa fa-toggle-off"></i>
                                        </a>';
                                    }
                                }
                        }
                    }
                    }
                    
                }
                
        }
    }   
    
        if($requireSerial!="Not-Require"||$requireExpiredate!="Not-Require"){
            $serialink='<a class="btn btn-icon btn-gradient-info btn-sm addsernumbers" style="color: white;" title="Add Serial or batch or ExpireDate" data-id="'.$data->id.'" data-qnt="'.$data->Quantity.'" data-itemid="'.$data->ItemId.'" data-storeid="'.$data->StoreId.'" data-serial="'.$serial.'"><i class="fa fa-plus" aria-hidden="true"></i></a>';
        }
        
            $btn='';
            $btn =  $btn.' <a data-id="'.$data->id.'" data-uom="'.$data->UOM.'" data-itemid="'.$data->ItemId.'" data-headerid="'.$data->HeaderId.'" data-store="'.$data->StoreId.'" data-minamount="'.$data->minamount.'" data-quantity="'.$data->Quantity.'" class="btn btn-icon btn-gradient-info btn-sm saleeditItem" data-toggle="modal" id="mediumButton" style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
            if($saletype=="Direct"){
                $btn = $btn.' <a data-id="'.$data->id.'"  data-hid="'.$data->HeaderId.'" class="btn btn-icon btn-gradient-danger btn-sm saledeleteItem"  data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
            }
            $btn= $btn.$wholesalelink;
            $btn=$btn.$retaillink;
            $btn=$btn.$serialink;
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }
    public function serialnumbersave(Request $request){
        $validator = Validator::make($request->all(), [
            'SerialNumber' => ['required'],
        ]);
        if ($validator->passes()){
            $serial=$request->SerialNumber;
            $recordid=$request->recids;
            $sern=implode(",",$serial);
            $updateserial=Salesitem::where('id',$recordid)->update(['serialNumber'=>$sern]);
            return Response::json(['success' =>1,'serial'=>$sern]);
        }
        else if($validator->fails()) {
            return Response::json(['errors' => $validator->errors()]);
        }
        
    }
    public function getmanualnumber($store,$paymentype,$salesid){
        $invoice='';
        $isalelast=0;
        $invoice_value=1;
        $storemrc=store::where('id',$store)->latest()->first();
        switch ($salesid) {
            case 0:
                $manualnumber=sprintf("%03d", $storemrc->manualnumber);
                $cash=sprintf("%03d", $storemrc->manualcashinvoice+1);
                $credit=sprintf("%03d", $storemrc->manualcreditinvoice+1);
                switch ($paymentype) {
                    case 'Cash':
                        $invoice_value=$cash; 
                        break;
                    default:
                        $invoice_value=$credit;
                        break;
                }
                break;
            default:
                    
                    switch ($paymentype) {
                        case 'Cash':
                            $isalelast=Sales::where([['id','>',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Cash']])->count();
                            $exist=Sales::where([['id','<',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Cash']])->exists();
                            switch ($exist) {
                                case true:
                                        $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Cash']])->latest()->first()->VoucherNumber;
                                        $invoice_value = (int) $invoice;
                                        $invoice_value+=1;
                                        $invoice_value=sprintf("%03d", $invoice_value);
                                    break;
                                    
                                default:
                                        $invoice_value=sprintf("%03d", $invoice_value);
                                    break;
                            }
                            break;
                        default:
                            $isalelast=Sales::where([['id','>',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Credit']])->count();
                            $exist=Sales::where([['id','<',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Credit']])->exists();
                            switch ($exist) {
                                case true:
                                    $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['VoucherType','Manual-Receipt'],['PaymentType','Credit']])->latest()->first()->VoucherNumber;
                                    $invoice_value = (int) $invoice;
                                    $invoice_value+=1;
                                    $invoice_value=sprintf("%03d", $invoice_value);
                                    break;
                                default: 
                                    $invoice_value=sprintf("%03d", $invoice_value);
                                    break;
                            }
                            
                            break;
                    }
                break;
        }
        return Response::json([
                                'success' => 1,
                                'invoice'=>$invoice_value,
                                'isalelast'=>$isalelast,
                                'isincrement'=>$storemrc->isincrement,
                            ]);
    }
    public function getfsnumber($store,$mrc,$paymentype,$salesid){
        $invoice=-1;
        $numpading=0;
        $isalelast=0;
        $before=-1;
        $after=-1;
        $invoice_value=1;
        $prefix=0;
        $exist=0;
        $count=-1;
        $status='';
        $fsnumber=1;
        $vouchernumber=-1;
        $isadd='--';
        $storemrc=storemrc::where('store_id',$store)->where('mrcNumber',$mrc)->latest()->first();
        $voidtype=$storemrc->fiscalvoidtype;
        switch($voidtype){
            case 1:
                $numpading=8;
                break;
            default:
                $numpading=7;
        }
        switch ($salesid) {
            case 0:
                $isadd='Yes';
                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                $cash=sprintf("%0".$numpading."d", $storemrc->fiscalcashinvoice+1);
                $credit=sprintf("%0".$numpading."d", $storemrc->fiscalcreditinvoice+1);
                switch ($paymentype) {
                    case 'Cash':
                        $invoice=$cash; 
                        $prefix=$storemrc->cashprefix;
                        break;
                    default:
                        $invoice=$credit;
                        $prefix=$storemrc->creditprefix;
                        break;
                }
            break;
            default:
                $isadd='No';
                $status=Sales::where('id',$salesid)->first()->Status;
                $isalelast=Sales::where([['id','>',$salesid],['StoreId',$store],['CustomerMRC',$mrc]])->count();
                switch ($paymentype) {
                    case 'Cash':
                        $exist=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Cash']])->exists();
                        $prefix=$storemrc->cashprefix;
                        switch ($exist) {
                            case true:
                                switch ($storemrc->fiscalvoidtype) {
                                    case 1:
                                            $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Cash'],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                                        break;
                                    
                                    default:
                                        $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Cash']])->latest()->first()->invoiceNo;
                                        break;
                                }
                                $invoice_value=explode("-", $invoice);
                                $count=count($invoice_value);
                                $after=$invoice_value[$count-1];
                                $invoice_value = (int) $after;
                                $invoice_value+=1;
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                                break;
                            default:
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $fsnumber+1);
                                break;
                        }
                        break;
                    default:
                        $exist=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Credit']])->exists();
                        $prefix=$storemrc->creditprefix;
                        switch ($exist) {
                            case true:
                                switch ($storemrc->fiscalvoidtype) {
                                    case 1:
                                            $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Cash'],['Status','!=','Cancel']])->latest()->first()->invoiceNo;
                                        break;
                                    
                                    default:
                                        $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Cash']])->latest()->first()->invoiceNo;
                                        break;
                                }
                                $invoice=Sales::where([['id','<',$salesid],['StoreId',$store],['CustomerMRC',$mrc],['PaymentType','Credit']])->latest()->first()->invoiceNo;
                                $invoice_value=explode("-", $invoice);
                                $count=count($invoice_value);
                                $after=$invoice_value[$count-1];
                                $invoice_value = (int) $after;
                                $invoice_value+=1;
                                $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                $fsnumber=sprintf("%08d", $storemrc->fsnumber+1);
                                break;
                            default:
                                    $invoice_value=sprintf("%0".$numpading."d", $invoice_value);
                                    $fsnumber=sprintf("%08d", $fsnumber+1);
                                break;
                        }
                        
                        break;
                }
                break;
        }
        return Response::json([
                                    'success' => 1,
                                    'fsnumber'=>$fsnumber,
                                    'invoice'=>$invoice,
                                    'void'=>$storemrc->fiscalvoidtype,
                                    'prefix'=>$prefix,
                                    'isincrement'=>$storemrc->isincrement,
                                    'isalelast'=>$isalelast,
                                    'status'=>$status,
                                    'before'=>$before,
                                    'after'=>$after,
                                    'invoice_value'=>$invoice_value,
                                    'count'=>$count,
                                    'exist'=>$exist,
                                    'isadd'=>$isadd,
                                    
                                ]);
    }
    function undodeletependingsales($headerid){
        $updatesalesitemstat=Salesitem::where('HeaderId',$headerid)->update(['TransactionType'=>"Sales"]);
        $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
        $beforetax=round(Salesitem::where('HeaderId',$headerid)->sum('BeforeTaxPrice'),2);
        $tax=round(Salesitem::where('HeaderId',$headerid)->sum('TaxAmount'),2);
        $total=round(Salesitem::where('HeaderId',$headerid)->sum('TotalPrice'),2);
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'beforetax'=>$beforetax,'tax'=>$tax,'total'=>$total]);
    }
    function deletependingsales($headerid){
        $updatesalesitemstat=Salesitem::where('HeaderId',$headerid)->update(['TransactionType'=>"ptst",'Quantity'=>0]);
        $beforetax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('BeforeTaxPrice'),2);
        $tax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TaxAmount'),2);
        $total=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TotalPrice'),2);
        $update=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total,'Status'=>'Test']);
        $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
        $getItems = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->get(['ItemId']);
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'getItems'=>$getItems]);
    }
    function deletependingsalescancel($headerid){
        $updatesalesitemstat=Salesitem::where('HeaderId',$headerid)->update(['TransactionType'=>"Cancel",'Quantity'=>0]);
        $beforetax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('BeforeTaxPrice'),2);
        $tax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TaxAmount'),2);
        $total=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TotalPrice'),2);
        $update=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total,'Status'=>'Cancel']);
        $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
        $getItems = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->get(['ItemId']);
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'getItems'=>$getItems]);
    }
    
    function undocancelsales($headerid){
        $beforetax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('BeforeTaxPrice'),2);
        $tax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TaxAmount'),2);
        $total=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TotalPrice'),2);
        $update=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total]);
        $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'beforetax'=>$beforetax,'tax'=>$tax,'total'=>$total]);
    }
    function undodeletetestsales($headerid){
        $updatesalesitemstat=Salesitem::where('HeaderId',$headerid)->update(['TransactionType'=>"Sales"]);
        $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
        $beforetax=round(Salesitem::where('HeaderId',$headerid)->sum('BeforeTaxPrice'),2);
        $tax=round(Salesitem::where('HeaderId',$headerid)->sum('TaxAmount'),2);
        $total=round(Salesitem::where('HeaderId',$headerid)->sum('TotalPrice'),2);
        $update=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total]);
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'beforetax'=>$beforetax,'tax'=>$tax,'total'=>$total]);
    }
    function deletetestsales($headerid){
            $updatesalesitemstat=Salesitem::where('HeaderId',$headerid)->update(['TransactionType'=>"Test",'Quantity'=>0]);
            //$delete=Salesitem::where('HeaderId',$headerid)->delete();
            $beforetax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('BeforeTaxPrice'),2);
            $tax=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TaxAmount'),2);
            $total=round(Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->sum('TotalPrice'),2);
            $saleitemcount=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
            $update=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total]);
            $getItems = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->get(['ItemId']);
            return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'getItems'=>$getItems]);
    }
    function deletetestholdsales($headerid){
        $delete=salesHoldDetails::where('HeaderId',$headerid)->delete();
        $update=SalesHold::where('id',$headerid)->update(['SubTotal'=>0,'Tax'=>0,'GrandTotal'=>0]);
        $getItems = salesHoldDetails::where('HeaderId',$headerid)->get(['ItemId']);
        $saleitemcount=salesHoldDetails::where('HeaderId',$headerid)->count();
        return Response::json(['success' => 200,'saleitemcount'=>$saleitemcount,'getItems'=>$getItems]);
    }
    function canceltestconfirm($id){
        $sale=Sales::where('id',$id)->update(['Status'=>'Test-Confirmed','ConfirmedBy'=>Auth()->user()->FullName,'ConfirmedDate'=>now()]);
        return Response::json(['success' => 200]);
    }
    public function cancelsaleconfirm($id){
        $sale=Sales::where('id',$id)->update(['Status'=>'Cancel-Confirmed','ConfirmedBy'=>Auth()->user()->FullName,'ConfirmedDate'=>now()]);
        return Response::json(['success' => 200]);
    }
    public function checkaftercancel($store,$mrc){
        $getid=0;
        $gettlatestid=Sales::where('Storeid',$store)->where('CustomerMRC',$mrc)->where('Status','Cancel')->oldest()->first();
        $getestsales=Sales::where('Storeid',$store)->where('CustomerMRC',$mrc)->where('Status','Test')->oldest()->first();
        if($gettlatestid!=null){
            $getid=$gettlatestid->id;
            $countsales=Sales::where('Storeid',$store)->where([['CustomerMRC',$mrc],['Status','Cancel']])->where('id','>',$getid)->count();
        }else{
            $countsales=0;
        } 
        if($getestsales!=null){
            $countestsales=Sales::where('Storeid',$store)->where([['CustomerMRC',$mrc],['Status','Test']])->where('id','>',$getestsales->id)->count();
        }
        else{
            $countestsales=0;
        }
        
        return Response::json(['countsales'=>$countsales,'countestsales'=>$countestsales,'getoldid'=>$getid]);
    }
    public function checkaftercancelmanual($store){
        $gettlatestid=Sales::where('StoreId',$store)->where('VoucherType','Manual-Receipt')->where('Status','Cancel')->oldest()->first();
        $getoldtestsale=Sales::where('StoreId',$store)->where('VoucherType','Manual-Receipt')->where('Status','Test')->oldest()->first();
        if($gettlatestid!=null){
            $countsales=Sales::where('StoreId',$store)->where([['VoucherType','Manual-Receipt'],['Status','Cancel']])->where('id','>',$gettlatestid->id)->count();
        }else{
            $countsales=0;
        }
        if($getoldtestsale!=null){
            $counttestsales=Sales::where('StoreId',$store)->where([['VoucherType','Manual-Receipt'],['Status','Test']])->where('id','>',$getoldtestsale->id)->count();
        }
        else{
            $counttestsales=0;
        }
            return Response::json(['countsales'=>$countsales,'counttestsales'=>$counttestsales]);
    }
    public function canceconfirbeforecheck($id,$store,$mrc){
        $countwsalesinsalesitems=0;
        $newholesalemeet=0;
        $iscustomerwholesalexpire=0;
        $customerid=Sales::where('id',$id)->first()->CustomerId;
        $defualPrice=customer::where('id',$customerid)->first()->DefaultPrice;
        $IsWholesaleBefore=customer::where('id',$customerid)->first()->IsWholesaleBefore;
        $MinimumPurchaseAmount=customer::where('id',$customerid)->first()->MinimumPurchaseAmount;
        $CreditLimit=customer::where('id',$customerid)->first()->CreditLimit;
        $salesamount=customer::where('id',$customerid)->first()->salesamount;
        $gettlatestid=Sales::where('StoreId',$store)->where('CustomerMRC',$mrc)->where('Status','Cancel')->oldest()->first();
        $pendingdays=setting::where('id',1)->first()->pendingdays;
        $ischecked=Sales::where('id',$id)->first()->ischecked;
        $wholesalexpireflag=Sales::where('id',$id)->first()->wholesalexpireflag;
        $subtotal=Sales::where('id',$id)->first()->SubTotal;
        $todate=Carbon::parse(Sales::where('id',$id)->first()->CreatedDate);
        $fromdate=Carbon::parse(Carbon::now()->format('Y-m-d'));
        $differnace=$todate->diffInDays($fromdate);
        if($gettlatestid!=null){
            if($id>$gettlatestid->id){
            $countsales=Sales::where('id','>',$gettlatestid->id)->count();
            }
            else{
                $countsales=0;
            }
        }
        else{
            $countsales=0;  
        }
        switch ($defualPrice) {
            case 'Retailer'://now check the retailer inside salesitems
                $countwsalesinsalesitems=Salesitem::where([['HeaderId',$id],['Dprice','Ws']])->count();
                $newholesalemeet=1;
                break;
            default:
                switch ($IsWholesaleBefore) {
                    case 0:
                        if($subtotal<$MinimumPurchaseAmount){
                            switch ($wholesalexpireflag) {
                                case 4:
                                $newholesalemeet=1;
                                    break;
                                case 6:
                                    $newholesalemeet=1;
                                    break;
                                default:
                                    $newholesalemeet=0;
                                    break;
                            }
                            
                        }else{
                            $newholesalemeet=1;
                        }
                        break;
                    default:
                        $newholesalemeet=1;
                            if($salesamount<$CreditLimit){
                                    if($subtotal<$CreditLimit){
                                        $countwsalesinsalesitems=Salesitem::where([['HeaderId',$id],['Dprice','Ws']])->count();
                                        switch ($countwsalesinsalesitems) {
                                            case 0:
                                                $iscustomerwholesalexpire=0;
                                                break;
                                            default:
                                                $iscustomerwholesalexpire=0; 
                                                break;
                                            }
                                    } else{
                                        $iscustomerwholesalexpire=0;
                                    }
                            } else{
                                $iscustomerwholesalexpire=0; // not wholesale expire
                            }
                        break;
                }
                break;
        }
        return Response::json([
            'countsales'=>$countsales,
            'todate'=>$todate,
            'fromdate'=>$fromdate,
            'pendingdays'=>$pendingdays,
            'differnace'=>$differnace,
            'ischecked'=>$ischecked,
            'countwsalesinsalesitems'=>$countwsalesinsalesitems,
            'newholesalemeet'=>$newholesalemeet,
            'MinimumPurchaseAmount'=>$MinimumPurchaseAmount,
            'defualPrice'=>$defualPrice,
            'iscustomerwholesalexpire'=>$iscustomerwholesalexpire,
            'CreditLimit'=>$CreditLimit,
            'salesamount'=>$salesamount,
            'IsWholesaleBefore'=>$IsWholesaleBefore,
            'wholesalexpireflag'=>$wholesalexpireflag,
        ]);
    }
    public function canceconfirbeforecheckmanual($id,$store){
        $countwsalesinsalesitems=0;
        $customerid=Sales::where('id',$id)->first()->CustomerId;
        $defualPrice=customer::where('id',$customerid)->first()->DefaultPrice;
        $gettlatestid=Sales::where('StoreId',$store)->where('VoucherType','Manual-Receipt')->where('Status','Cancel')->oldest()->first();
        $pendingdays=setting::where('id',1)->first()->pendingdays;
        $ischecked=Sales::where('id',$id)->first()->ischecked;
        $todate=Carbon::parse(Sales::where('id',$id)->first()->CreatedDate);
        $fromdate=Carbon::parse(Carbon::now()->format('Y-m-d'));
        $differnace=$todate->diffInDays($fromdate);
        if($gettlatestid!=null){
            if($id>$gettlatestid->id){
                $countsales=Sales::where('id','>',$gettlatestid->id)->count();
            }
            else{
                $countsales=0;  
            }
        }
        else{
            $countsales=0;  
        }
        switch ($defualPrice) {
            case 'Retailer'://now check the retailer inside salesitems
                $countwsalesinsalesitems=Salesitem::where([['HeaderId',$id],['Dprice','Ws']])->count();
                break;
            default:
                # code...
                break;
        }
        return Response::json(['countsales'=>$countsales,
                                'todate'=>$todate,
                                'fromdate'=>$fromdate,
                                'pendingdays'=>$pendingdays,
                                'differnace'=>$differnace,
                                'ischecked'=>$ischecked,
                                'countwsalesinsalesitems'=>$countwsalesinsalesitems,
                                'defualPrice'=>$defualPrice,
                                ]);
    }
    public function showsalecancelled($id){
        $sale=Sales::where('id',$id)->get();
        foreach($sale as $s){
            $custid=$s->CustomerId;
            $storeid=$s->StoreId;
        }
        $store=store::where('id',$storeid)->get(['Name']);
        $customer=customer::where('id',$custid)->get(['DefaultPrice','salesamount']);
        $saleitemcount=Salesitem::where([['HeaderId',$id],['TransactionType','Sales']])->count();
        return Response::json(['saleitemcount'=>$saleitemcount, 'customer'=>$customer, 'store'=>$store, 'sale' =>$sale]);
    }
    public function saleinfodholdlist($id)
    {
            $saleholchild=DB::select('SELECT salesholddetails.id,salesholddetails.HeaderId,salesholddetails.ItemId,salesholddetails.Dprice,regitems.Code,regitems.SKUNumber,regitems.Name AS ItemName,uoms.Name AS UOM,salesholddetails.Quantity,salesholddetails.UnitPrice,salesholddetails.Discount,salesholddetails.BeforeTaxPrice,salesholddetails.TaxAmount,salesholddetails.TotalPrice FROM salesholddetails INNER JOIN regitems ON salesholddetails.ItemId=regitems.id INNER JOIN uoms ON salesholddetails.NewUOMId=uoms.id where salesholddetails.HeaderId='.$id);
            return datatables()->of($saleholchild)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $btn =  ' <a data-id="'.$data->ItemId.'"  class="btn btn-icon btn-gradient-info btn-sm infoItem" data-toggle="modal" id="mediumButton" data-target="#examplemodal-locedit" style="color: white;" title="Edit Record"><i class="fa fa-info"></i></a>';
                $btn =  $btn.' <a data-id="'.$data->id.'"  class="btn btn-icon btn-gradient-info btn-sm editItem" data-toggle="modal" id="mediumButton"  style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
                $btn = $btn.' <a data-id="'.$data->id.'"   class="btn btn-icon btn-gradient-danger btn-sm deleteItem"  data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
                return $btn;
            })
        ->rawColumns(['action'])
        ->make(true);

    }
    public function salesholdchildlist($id)
    {
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        //$saleholchild=DB::select('SELECT salesholddetails.id,salesholddetails.Dprice,salesholddetails.HeaderId,salesholddetails.StoreId,salesholddetails.ItemId,regitems.Code,regitems.SKUNumber,regitems.wholeSellerMinAmount AS minamount,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales_holds.CustomerId) AS DefaultPrices,salesholddetails.Quantity,salesholddetails.UnitPrice,salesholddetails.Discount,salesholddetails.BeforeTaxPrice,salesholddetails.TaxAmount,salesholddetails.TotalPrice FROM salesholddetails INNER JOIN regitems ON salesholddetails.ItemId=regitems.id INNER JOIN uoms ON salesholddetails.NewUOMId=uoms.id INNER JOIN sales_holds ON salesholddetails.HeaderId=sales_holds.id where salesholddetails.HeaderId='.$id);
        $saleholchild=DB::select('SELECT salesholddetails.id,salesholddetails.Dprice,salesholddetails.HeaderId,salesholddetails.StoreId,salesholddetails.Wholeseller,salesholddetails.ItemId,regitems.Code,regitems.SKUNumber,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock AS minstock,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales_holds.CustomerId) AS DefaultPrices,salesholddetails.Quantity,salesholddetails.UnitPrice,salesholddetails.Discount,salesholddetails.BeforeTaxPrice,salesholddetails.TaxAmount,salesholddetails.TotalPrice,(SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId IN(select id from stores where stores.IsDeleted=1) AND transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,(SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(select id from stores where stores.IsDeleted=1) AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity,(SELECT COALESCE(SUM(Quantity),0) FROM salesholddetails WHERE salesholddetails.ItemId=regitems.id and salesholddetails.HeaderId!='.$id.' and salesholddetails.StoreId IN(select id from stores where stores.IsDeleted=1) AND salesholddetails.HeaderId IN(SELECT id FROM sales WHERE Status IN("Hold"))) AS HoldQuantity FROM salesholddetails INNER JOIN regitems ON salesholddetails.ItemId=regitems.id INNER JOIN uoms ON salesholddetails.NewUOMId=uoms.id INNER JOIN sales_holds ON salesholddetails.HeaderId=sales_holds.id where salesholddetails.HeaderId='.$id);
        return datatables()->of($saleholchild)
        ->addIndexColumn()
        ->addColumn('action', function($data)
        {
            $cid=SalesHold::where('id',$data->HeaderId)->first()->CustomerId;
                
            $cust=customer::FindorFail($cid);
            $DefaultPrice=$cust->DefaultPrice;
            $CreditLimit =(float)$cust->CreditLimit;
            $CreditLimitPeriod=$cust->CreditLimitPeriod;
            $colors=null;
            $dprice=null;
            $wholesaleprice=(float)$data->Wholeseller;
            $defualPrice=$data->Dprice;
            $retaillink='';
            $wholesalelink='';
            $user=Auth()->user();
            
            if($DefaultPrice=='Wholeseller'){
                $getTotalSumLimitDay=DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$cid.'');
                foreach($getTotalSumLimitDay as $row)
                {
                        $sum=$row->TotalSales;
                }
                $totalsum = (float)$sum;
                if($totalsum<$CreditLimit)
                {
                    $dprice="Retailer";
                    $colors="red";
                }
                else
                {
                    $dprice="Wholeseller";
                    $colors="yellow";
                }
                if($user->can('Price-Switch')){
                    
                    switch($colors){
                        case('red'):
                            if((float)$data->Quantity>=(float)$data->minamount){
                                $balance=(float)$data->Balance-(float)$data->PendingQuantity-(float)$data->HoldQuantity;
                                if((float)$balance>=(float)$data->minamount){
                                    $wholesalemax=(float)$balance-(float)$data->minstock;
                                    if((float)$wholesalemax>0 &&(float)$data->Quantity<=(float)$wholesalemax ){
                                        if($wholesaleprice==0){
                                            $wholesalelink='';
                                            $retaillink=''; 
                                        } else{
                                                switch($defualPrice){
                                                case('Rp'):
                                                    $wholesalelink=' <a class="btn btn-icon btn-gradient-info btn-sm" data-lname="wholesale" data-id="'.$data->id.'" onclick=holddefaultpricechange('.$data->id.',"retailer",'.$data->Quantity.','.$data->minamount.','.$data->ItemId.','.$data->StoreId.','.$data->HeaderId.') title="Change to wholeseller" style="color: white;">
                                                    <i class="fa fa-toggle-on"></i>
                                                    </a>';
                                                break;
                                                case('Ws'):
                                                    $retaillink=' <a class="btn btn-icon btn-gradient-info btn-sm" data-lname="retailer" data-id="'.$data->id.'" onclick=holddefaultpricechange('.$data->id.',"wholeseller",'.$data->Quantity.','.$data->minamount.','.$data->ItemId.','.$data->StoreId.','.$data->HeaderId.') title="Change to retailer" style="color: white;">
                                                    <i class="fa fa-toggle-off"></i>
                                                    </a>';
                                                break;
                                                default:
                                                    $wholesalelink='';
                                                    $retaillink='';        
                                            }
                                        }
                                    }
                                }
                            }
                            break;
                        default:
                            $wholesalelink='';
                            $retaillink='';
                    }
                    
                }
            }

            $btn='';
            $btn =  $btn.' <a data-id="'.$data->id.'" data-itemid="'.$data->ItemId.'" data-headerid="'.$data->HeaderId.'" data-store="'.$data->StoreId.'" data-minamount="'.$data->minamount.'" data-quantity="'.$data->Quantity.'" data-uom="'.$data->UOM.'" class="btn btn-icon btn-gradient-info btn-sm editItem" data-toggle="modal" id="mediumButton"  style="color: white;" title="Edit Record"><i class="fa fa-edit"></i></a>';
            $btn = $btn.' <a data-id="'.$data->id.'"  data-hid="'.$data->HeaderId.'"  class="btn btn-icon btn-gradient-danger btn-sm deleteItem"  data-attr="" style="color: white;" title="Delete Record"><i class="fa fa-trash"></i></a>';
            $btn= $btn.$wholesalelink;
            $btn=$btn.$retaillink;
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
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
    public function refundsale(Request $request,$id)
    {
        $varchecked=$request->refundtatus;
        $currentstatus=$request->refundcurrentstatus;
        $getoldstat=Sales::find($id);
        $oldStatus=$getoldstat->OldStatus;
        $customerid=$getoldstat->CustomerId;
        $VoucherNumber=$getoldstat->VoucherNumber;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $validator = Validator::make($request->all(), [
            'Reason' => ['required'],
        ]);
        if ($validator->passes())
        {
            if($varchecked=='Refund')
        {
            $transactiontype='Sales';
            $transactionVoid='Refund';

            if($currentstatus=='Confirmed')
            {

                $transactiondata=DB::table('transactions')->insertUsing(
                    ['HeaderId', 'ItemId', 'StockIn','UnitPrice','BeforeTaxPrice','TaxAmountPrice','TotalPrice','StoreId','TransactionType','ItemType'
                    ],
                    function ($query)use($id) {
                        $query
                            ->select(['HeaderId', 'ItemId', 'ConvertedQuantity','UnitPrice','BeforeTaxPrice','TaxAmount','TotalPrice','StoreId','TransactionType','ItemType']) // ..., columnN
                            ->from('salesitems')->where('HeaderId', '=',$id);
                    }
                );

            }
                        $today=now();
                        $updatestatus= DB::table('sales')->where('id', $id) ->update(['Status' => $varchecked,'RefundBy'=>$user,'RefundDate'=>$today,'RefundReason'=>$request->Reason]);
                        $updatetrans=DB::table('transactions')->where('HeaderId', $id)->where('TransactionType', 'Sales')->update(['FiscalYear'=>$fiscalyr,'TransactionsType'=>"Refund"]);
                        $updatetrans=DB::table('transactions')->where('HeaderId', $id)->where('TransactionType', 'Sales')->where('TransactionsType', 'Refund')->update(['Date'=>Carbon::now(),'DocumentNumber'=>$VoucherNumber]);
                        $updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id = sales.CustomerId SET salesamount = (SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day) AND sales.CustomerId=customers.id) WHERE customers.id='.$customerid);
                        $users2= User::Permission(['Sales-Refund'])->get();
                        $url='/sales';
                        $username=Auth()->user()->FullName;
                        $messages='Sales Refund of '.$VoucherNumber.' Voucher Number';
                            try {
                            Notification::send($users2, new RealTimeNotification($username,$messages,$url));
                        } catch(\Exception $e){
                        }
            return Response::json(['success' =>'Refunded Success Fully='.$id]);

        }

        }
        else
        {
            return Response::json(['errors' => $validator->errors()]);
        }

    }
    public function kool()
    {
        return view('report.koolreport');
    }
    public function checkStatus(Request $request,$id)
    {
        $varchecked=$request->checkedst;
        $currentstatus=$request->currentstatus;
        $VoucherNumber=$request->voucherNumber;
        $invoiceNo=$request->invoiceNo;
        $mrcnum=$request->CustomerMRC;
        $vtype=$request->voucherType;
        //get old status from database
        $getoldstat=Sales::find($id);
        $oldStatus=$getoldstat->OldStatus;
        $currstatus=$getoldstat->Status;
        $storeID=$getoldstat->StoreId;
        $customerid=$getoldstat->CustomerId;
        $customername=customer::where('id',$customerid)->latest()->first()->Name;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        if($varchecked=='Checked')
        {
            $getAllIds=DB::select('SELECT COALESCE(GROUP_CONCAT(salesitems.serialNumber,""),"0") AS AllIds FROM salesitems WHERE HeaderId='.$id.'');
            foreach($getAllIds as $row)
            {
                $allids[]=$row->AllIds;
            }
            $serids=implode(",",$allids);
            $getIssuedSerialNum=DB::select('SELECT COUNT(item_id) AS ItemCount FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'") AND IsSold=1');
            foreach($getIssuedSerialNum as $row)
            {
                $serialcnt=$row->ItemCount;
            }
            $getSerCount=DB::select('SELECT COUNT(ItemId) AS ItemCount FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id WHERE HeaderId='.$id.' AND salesitems.Quantity!=(SELECT COUNT(id) FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,salesitems.serialNumber)) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
            foreach($getSerCount as $row)
            {
                $availser=$row->ItemCount;
            }
            $serialcntnm = (float)$serialcnt;
            $availsernm = (float)$availser;
            if($availsernm>=1)
            {
                $getSerItemLists=DB::select('SELECT regitems.Name AS ItemName FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id WHERE HeaderId='.$id.' AND salesitems.Quantity!=(SELECT COUNT(id) FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,salesitems.serialNumber)) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
                return Response::json(['sererror' =>  "error",'countedserval'=>$availsernm,'countSerItems'=>$getSerItemLists]);
            }
            else if($serialcntnm>=1 && $currstatus=="Checked"){
                $getIssuedserialnumlist=DB::select('SELECT CONCAT(COALESCE(regitems.Name,"")," , ",COALESCE(serialandbatchnums.BatchNumber,""),"  , ",COALESCE(serialandbatchnums.SerialNumber,"")," , ",COALESCE(serialandbatchnums.ExpireDate,"")," ",COALESCE(serialandbatchnums.ManufactureDate,"")) AS AllValues FROM serialandbatchnums INNER JOIN regitems ON serialandbatchnums.item_id=regitems.id WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'") AND store_id!='.$storeID.'');
                return Response::json(['serisserror' =>  "error",'countedisserval'=>$serialcntnm,'countisSerItems'=>$getIssuedserialnumlist]);
            }
            else{
                $updatestatus= DB::table('sales')->where('id', $id) ->update(['Status' => $varchecked,'CheckedBy'=>$user,'CheckedDate'=>now()]);
                $status=Sales::where('id',$id)->latest()->first()->Status;
                return Response::json(['success' => 'Ok Checked','customername'=>$customername,'status'=>$status]);
            }
        }
        else if($varchecked=='pending..')
        {
            $updatestatus= DB::table('sales')->where('id', $id) ->update(['Status' => $varchecked,'ChangeToPendingBy'=>$user,'ChangeToPendingDate'=>now()]);
            $status=Sales::where('id',$id)->latest()->first()->Status;
            return Response::json(['success' => 'Ok pending','customername'=>$customername,'status'=>$status]);
        }
        else if($varchecked=='Confirmed'){
            $getAllIds=DB::select('SELECT COALESCE(GROUP_CONCAT(salesitems.serialNumber,""),"0") AS AllIds FROM salesitems WHERE HeaderId='.$id.'');
            foreach($getAllIds as $row){
                $allids[]=$row->AllIds;
            }
            $serids=implode(",",$allids);
            $getIssuedSerialNum=DB::select('SELECT COUNT(item_id) AS ItemCount FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'") AND IsSold=1');
            foreach($getIssuedSerialNum as $row){
                $serialcnt=$row->ItemCount;
            }
            $getSerCount=DB::select('SELECT COUNT(ItemId) AS ItemCount FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id WHERE HeaderId='.$id.' AND salesitems.Quantity!=(SELECT COUNT(id) FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,salesitems.serialNumber)) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
            foreach($getSerCount as $row){
                $availser=$row->ItemCount;
            }
            $serialcntnm = (float)$serialcnt;
            $availsernm = (float)$availser;
            $getApprovedQuantity=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.Quantity)<0');
            foreach($getApprovedQuantity as $row){
                    $avaq=$row->ApprovedItems;
            }
            $avaqp = (float)$avaq;
            if($avaqp>=1){
                $getItemLists=DB::select('SELECT DISTINCT regitems.Name,trs.ItemId AS ApprovedItems,trn.ItemId AS AvailableItems,(select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.') AS AvailableQuantity FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND
                (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.Quantity)<0');
                return Response::json(['valerror' =>  "error",'countedval'=>$avaqp,'countItems'=>$getItemLists]);
            }
            else if($availsernm>=1){
                $getSerItemLists=DB::select('SELECT regitems.Name AS ItemName FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id WHERE HeaderId='.$id.' AND salesitems.Quantity!=(SELECT COUNT(id) FROM serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,salesitems.serialNumber)) AND (regitems.RequireSerialNumber!="Not-Require" OR regitems.RequireExpireDate!="Not-Require")');
                return Response::json(['sererror' =>  "error",'countedserval'=>$availsernm,'countSerItems'=>$getSerItemLists]);
            }
            else if($serialcntnm>=1){
                $getIssuedserialnumlist=DB::select('SELECT CONCAT(COALESCE(regitems.Name,"")," , ",COALESCE(serialandbatchnums.BatchNumber,""),"  , ",COALESCE(serialandbatchnums.SerialNumber,"")," , ",COALESCE(serialandbatchnums.ExpireDate,"")," ",COALESCE(serialandbatchnums.ManufactureDate,"")) AS AllValues FROM serialandbatchnums INNER JOIN regitems ON serialandbatchnums.item_id=regitems.id WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'") AND IsSold=1');
                return Response::json(['serisserror' =>  "error",'countedisserval'=>$serialcntnm,'countisSerItems'=>$getIssuedserialnumlist]);
            }
            else{
                $transactiontype='Sales';
                $transactiondata=DB::table('transactions')->insertUsing(['HeaderId', 'ItemId', 'StockOut','UnitPrice','BeforeTaxPrice','TaxAmountPrice','TotalPrice','StoreId','TransactionType','ItemType'
                    ],
                    function ($query)use($id) {
                        $query->select(['HeaderId', 'ItemId', 'Quantity','UnitPrice','BeforeTaxPrice','TaxAmount','TotalPrice','StoreId','TransactionType','ItemType']) // ..., columnN
                            ->from('salesitems')->where('HeaderId', '=',$id);
                    }
                );
                $sales = DB::table('sales')->where('id', $id)->latest()->first();
                $customer=customer::where('id',$customerid)->latest()->first();
                
                if($sales->wholesalexpireflag==3 && $sales->SubTotal>=$customer->MinimumPurchaseAmount){ // update the customer to wholesale price type.
                    customer::where('id',$customerid)->update(['IsWholesaleBefore'=>1,'salesamount'=>$sales->SubTotal]);
                }
                $vunum=$sales->VoucherNumber;
                $updatetrans=DB::table('transactions')->where('HeaderId', $id)
                ->where('TransactionType',$transactiontype)
                ->update(['DocumentNumber' => $vunum,'FiscalYear'=>$fiscalyr,'TransactionsType'=>$transactiontype,'Date'=>Carbon::now()]);
                $updateSerialNumIssue=DB::select('UPDATE serialandbatchnums SET store_id='.$storeID.',IsSold=1 WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'")');
                $syncToSerialNumberHistory=DB::select('INSERT INTO serialnumberhistories(serialnumheader_id,transactionheader_id,DocumentNumber,TransactionType,TransactionDate)SELECT id,'.$id.',"'.$vunum.'","6","'.now().'" from serialandbatchnums WHERE FIND_IN_SET(serialandbatchnums.id,"'.$serids.'")');
                $updatestatus= DB::table('sales')->where('id', $id) ->update(['Status' => $varchecked,'ConfirmedBy'=>$user,'ConfirmedDate'=>now()]);
                $updatesalesitemstat=Salesitem::where('HeaderId',$id)->update(['status'=>$varchecked]);
                $updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id = sales.CustomerId SET salesamount = (SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day) AND sales.CustomerId=customers.id) WHERE customers.id='.$customerid);
                return Response::json(['success' => 'Ok confirmed','avaq'=>$avaq]);
            }
        }
        else if($varchecked=='Void')
        {
            $validator = Validator::make($request->all(), [
                'salesvoidreason' => ['required'],
                
            ]);
            if ($validator->passes())
            {
            $transactiontype='Sales';
            $transactionVoid='Void';
            if($currentstatus=='Confirmed')
            {
                $transactiondata=DB::table('transactions')->insertUsing(
                    ['HeaderId', 'ItemId', 'StockIn','UnitPrice','BeforeTaxPrice','TaxAmountPrice','TotalPrice','StoreId','TransactionType','ItemType'
                    ],
                    function ($query)use($id) {
                        $query
                            ->select(['HeaderId', 'ItemId', 'ConvertedQuantity','UnitPrice','BeforeTaxPrice','TaxAmount','TotalPrice','StoreId','TransactionType','ItemType']) // ..., columnN
                            ->from('salesitems')->where('HeaderId', '=',$id);
                    }
                );
            }
            $today=now();
            $updateStatusold=DB::select('update sales set OldStatus=Status,VoidedBy="'.$user.'",VoidedDate="'.$today.'",VoucherNumber=concat(VoucherNumber,"(void'.$id.')"), invoiceNo=concat(invoiceNo,"(void'.$id.')")  where id='.$id.'');
            $sales = DB::table('sales')->where('id', $id)->latest()->first();
            $vunum=$sales->VoucherNumber;
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            $updatetrans=DB::table('transactions')
            ->where('HeaderId', $id)
            ->where('TransactionType',$transactiontype)
            ->update(['DocumentNumber' => $vunum,'FiscalYear'=>$fiscalyr,'TransactionsType'=>$transactionVoid,'Date'=>Carbon::now()]);
            $updatestatus= DB::table('sales')->where('id', $id) ->update(['Status' => $varchecked,'VoidReason'=>$request->salesvoidreason]);
            $updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id = sales.CustomerId SET salesamount = (SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day) AND sales.CustomerId=customers.id) WHERE customers.id='.$customerid);
            $users2= User::Permission(['Sales-Void'])->get();
            $url='/sales';
            $username=Auth()->user()->FullName;
            $messages='Sales Void of '.$vunum.' Voucher Number';
                try {
            Notification::send($users2, new RealTimeNotification($username,$messages,$url));
            } catch(\Exception $e){
            }
            return Response::json(['success' => 'Void confirmed']);
            }
            if($validator->fails())
            {
                return Response::json(['errors' => $validator->errors()]);
            }
        }
        else if($varchecked=='unVoid')
        {
            $transactiontype='Sales';
            $transactionVoid='Undo-Void';
            $validator = Validator::make($request->all(), [
                // 'undoVoucherNumber' => ['required'],
                // 'undoInvoiceNumber' => ['required'],
                'voucherNumber' => ['required',Rule::unique('sales')->where(function ($query) use($VoucherNumber,$mrcnum) {
                    return $query->where('VoucherNumber', $VoucherNumber)
                    ->where('CustomerMRC', $mrcnum);
                })->ignore($id)],
                'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($invoiceNo,$mrcnum) {
                    return $query->where('invoiceNo', $invoiceNo)
                    ->where('CustomerMRC', $mrcnum);
                })->ignore($id)],

            ]);
            if ($validator->passes())
            {
                try{
                    $today=now();
                    $getApprovedQuantity=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId IN(SELECT ItemId FROM salesitems where salesitems.HeaderId='.$id.')))<trs.Quantity');
                    $getCheckedPending=DB::select('SELECT COUNT(DISTINCT(salesitems.ItemId)) AS CheckedQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId='.$id.' WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=regitems.id AND (SELECT COALESCE(SUM(salesitems.Quantity),0) AS TotalVal FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=regitems.id)');
                    foreach($getApprovedQuantity as $row)
                    {
                        $avaq=$row->ApprovedItems;
                    }
                    foreach($getCheckedPending as $row)
                    {
                        $avapending=$row->CheckedQuantity;
                    }
                    $avaqp = (float)$avaq;
                    $avapending = (float)$avapending;
                    $alavapending=$avaqp+$avapending;
                    if($avaqp>=1)
                    {
                        // $getItemLists=DB::select('SELECT DISTINCT regitems.Name,trs.ItemId AS ApprovedItems,trn.ItemId AS AvailableItems,(select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.') AS AvailableQuantity FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND
                        // (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.Quantity)<0');
                        $getItemLists=DB::select('SELECT DISTINCT regitems.Name,trs.ItemId AS ApprovedItems,trn.ItemId AS AvailableItems,(select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId IN(SELECT ItemId FROM salesitems where salesitems.HeaderId='.$id.'))) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.') AS AvailableQuantity FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId IN(SELECT ItemId FROM salesitems where salesitems.HeaderId='.$id.')))<trs.Quantity');
                        return Response::json(['countItems'=>$getItemLists,'valerror'=>"error",'countedval'=>$avaqp,'countedconfirmed'=>$avaqp,'countedPending'=>$avapending]);
                    } else{
                        
                    $updateStatusold=DB::select('update sales set Status=OldStatus,UnvoidBy="'.$user.'",UnVoidDate="'.$today.'",VoucherNumber="'.$VoucherNumber.'",invoiceNo="'.$invoiceNo.'" where id='.$id.'');
                    if($oldStatus=='Confirmed')
                    {
                        $transactiondata=DB::table('transactions')->insertUsing(
                            ['HeaderId', 'ItemId', 'StockOut','UnitPrice','BeforeTaxPrice','TaxAmountPrice','TotalPrice','StoreId','TransactionType','ItemType'
                            ],
                            function ($query)use($id) {
                                $query
                                    ->select(['HeaderId', 'ItemId', 'ConvertedQuantity','UnitPrice','BeforeTaxPrice','TaxAmount','TotalPrice','StoreId','TransactionType','ItemType']) // ..., columnN
                                    ->from('salesitems')->where('HeaderId', '=',$id);
                            }
                        );
                    }
                    $sales = DB::table('sales')->where('id', $id)->latest()->first();
                    $vunum=$sales->VoucherNumber;
                    $status=$sales->Status;
                    $settingsval = DB::table('settings')->latest()->first();
                    $fiscalyr=$settingsval->FiscalYear;
                    $updatetrans=DB::table('transactions')->where('HeaderId', $id)->where('TransactionType',$transactiontype)->update(['DocumentNumber' => $vunum,'FiscalYear'=>$fiscalyr,'TransactionsType'=>$transactionVoid,'Date'=>Carbon::now()]);
                    $updatecustomer=DB::select('UPDATE customers INNER JOIN sales ON customers.id = sales.CustomerId SET salesamount = (SELECT TRUNCATE(COALESCE(SUM(sales.SubTotal),0),2) FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL (customers.CreditLimitPeriod) day) AND sales.CustomerId=customers.id) WHERE sales.OldStatus="Confirmed" AND customers.id='.$customerid);
                    return Response::json(['success' => 'un Void confirmed','avapending'=>$avapending,'status'=>$status,]);
                }
                    }
                    catch(Exception $e)
                        {
                            return Response::json(['dberrors' =>  $e->getMessage()]);
                        }

            } else
            {
                return Response::json(['errors' => $validator->errors()]);
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function proformasavesale(Request $request){

        $customerid=$request->customer;
        $proformaheader=$request->proformaNumber;
        $vnumber=$request->voucherNumber;
        $mrcnum=$request->CustomerMRC;
        $vtype='Fiscal-Receipt';
        $paymentype=$request->paymentType;
        $user=Auth()->user()->FullName;

        $validator = Validator::make($request->all(), [
            'saleType' => ['required'],
            'customer' => ['required'],
            'paymentType' => ['required'],
            'voucherType' => ['required'],
            'voucherNumber' => ['required',Rule::unique('sales')->where(function ($query) use($vnumber,$customerid,$mrcnum,$paymentype) {
            return $query->where('VoucherNumber', $vnumber)
            ->where('CustomerMRC', $mrcnum);
            })],
            'date' => ['required','before:now'],
            'store' => ['required'],
        ]);
        $validator->sometimes('proformaNumber', 'required', function($request) {
            return ($request->saleType == 'Proforma');
        });

        if ($validator->passes()) {
            $proformalist=ProformaItem::where('proforma_id',$proformaheader)
            ->where('winStatus',1)
            ->get();
            $proformasale=Sales::Create([
                'CustomerId' =>$request->customer,
                'type' =>$request->saleType,
                'proforma_id' =>$request->proformaNumber,
                'PaymentType' =>$request->paymentType,
                'VoucherNumber' =>$request->voucherNumber,
                'CustomerMRC'=>$request->CustomerMRC,
                'VoucherType' => trim($request->voucherType),
                'CreatedDate' =>$request->date,
                'StoreId' =>$request->store,
                'WitholdAmount' =>$request->witholdingAmntin,
                'NetPay' => $request->netpayin,
                'Vat' =>$request->vatAmntin,
                'Common'=> $request->salecounti,
                'Status' =>'pending..',
                'Username'=>$user,
                'WitholdSetle'=>'0',
                'VatSetle'=> '0',
                ]);
                foreach($proformalist as $key => $value){
                    $proformasale->items()->attach($value->regitem_id,
                        ['Quantity'=>$value->Quantity,'StoreId'=>$value->store_id,'UnitPrice'=>$value->UnitPrice,'BeforeTaxPrice'=>$value->BeforeTaxPrice,'TaxAmount'=>$value->TaxAmount,
                        'TotalPrice'=>$value->TotalPrice,'ConvertedQuantity'=>$value->ConvertedQuantity,'ConversionAmount'=>$value->ConversionAmount,'NewUOMId'=>$value->NewUOMId,
                        'DefaultUOMId'=>$value->DefaultUOMId,'TransactionType'=>'Sales','ItemType'=>$value->ItemType,'RetailerPrice'=>$value->RetailerPrice,'Wholeseller'=>$value->Wholeseller]);
                }

                $headerid=Sales::where('Username',$user)->latest()->first()->id;
                $beforetax=Salesitem::where('HeaderId',$headerid)->sum('BeforeTaxPrice');
                $tax=round(Salesitem::where('HeaderId',$headerid)->sum('TaxAmount'),2);
                $total=Salesitem::where('HeaderId',$headerid)->sum('TotalPrice');
                $salesupdate=Sales::where('id',$headerid)->update(['SubTotal'=>$beforetax,'Tax'=>$tax,'GrandTotal'=>$total]);
                $winstat=Proforma::where('id',$proformaheader)->first()->Status;
                $newstat=$winstat.'-Sold';
                $proformastatusupdate=Proforma::where('id',$proformaheader)->update(['Status'=>$newstat]);
            return Response::json(['success' => '200','headerid'=>$headerid,'beforetax'=>$beforetax,'tax'=>$tax,'total'=>$total]);
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    public function salessavesalevoid($request){
        
    }
    public function holdsavesalevoid($request){
        
    }
    public function savesalevoid(Request $request){
                switch ($request->numbercounti) {
                    case 0:
                        $this->salewithoutitems($request->all());
                        return Response::json(['fgfgfg' => 23]);
                        break;
                    default:
                    $this->salewithitems($request);
                        break;
                }
    }
    public function salewithoutitems(Request $request){
            $customerid='';
            $vnumber=$request->voucherNumber;
            $mrcnum=$request->CustomerMRC;
            $vtype=$request->voucherType;
            $paymentype=$request->paymentType;
            $user=Auth()->user()->FullName;
            $fsno=null;
            $envoiceno=null;
            $fsvoid=0;
            $v2validator=null;
            $customerid=$request->customer;
            $isaleshaveitems='-1';
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;

            if($request->voucherType==="Fiscal-Receipt"){
                    $fsvoid=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->latest()->first()->fiscalvoidtype; 
                    if($fsvoid==1){
                        $fsno=$request->voucherNumber;
                    }
                    else if($fsvoid==2){
                        $envoiceno=$request->invoiceNo;
                    }
                    else if($fsvoid==3){
                        $fsno=$request->voucherNumber;
                        $envoiceno=$request->invoiceNo;
                    }
                    else if($fsvoid==0){
                        return Response::json(['voidtypeisnotset' => 200,]);             
                    }
                }else if($request->voucherType==="Manual-Receipt"){
                    $fsno=$request->voucherNumber;
                    $envoiceno=$request->invoiceNo;
                }
                $validator = Validator::make($request->all(), [
                'customer' => ['required'],
                'paymentType' => ['required'],
                'voucherType' => ['required'],
                // 'voucherNumber' => ['required',Rule::unique('sales')->where(function ($query) use($vnumber,$customerid,$mrcnum,$paymentype) {
                //     return $query->where([['VoucherNumber', $vnumber],['CustomerMRC', $mrcnum]]);
                // })->ignore($request->id)],
                'date' => ['required','before:now'],
                'store' => ['required'],
                'voidReaon' => ['required'],
                ]);
                switch ($fsvoid) {
                    case 1:
                        $validator->sometimes('voucherNumber', "required|unique:sales,voucherNumber,$request->id", function ($input) {
                            return $input->status=='Cancel';
                            });
                        break;
                    default:
                        # code...
                        break;
                }
                if ($validator->passes()){
                    $sale=Sales::updateOrCreate(['id' =>$request->id], [
                        'CustomerId'=>$customerid,
                        'type'=>$request->saleType,
                        'PaymentType'=>$request->paymentType,
                        'VoucherNumber'=>$fsno,
                        'invoiceNo'=>$envoiceno,
                        'CustomerMRC'=>$request->CustomerMRC,
                        'VoucherType'=>$request->voucherType,
                        'CreatedDate'=> $request->date,
                        'StoreId'=> $request->store,
                        'memo'=>trim($request->memo),
                        'Status' =>'Cancel',
                        'Username'=>$user,
                        'VoidReason'=>trim($request->voidReaon),
                        'fiscalyear' =>$fiscalyr,
                    ]); 
                    if($sale->salesitems->isNotEmpty()){ 
                        $isaleshaveitems='yes';
                        $sale->salesitems()->delete();
                        } else{
                            $isaleshaveitems='no';
                        }
                    
                    switch ($request->id) {
                        case 0:
                                switch ($request->voucherType) {
                                    case 'Fiscal-Receipt':
                                        switch ($request->paymentType) {
                                            case 'Cash':
                                                switch ($fsvoid) {
                                                    case 1:
                                                        $fs_value = (int) $fsno;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value]);
                                                        break;
                                                    case 2:
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fiscalcashinvoice'=>$invoice_value]);
                                                        break;
                                                    case 3:
                                                        $fs_value = (int) $fsno;
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value,'fiscalcashinvoice'=>$invoice_value]);
                                                        break;    
                                                    default:
                                                        break;
                                                }
                                                break;
                                            case 'Credit':
                                                switch ($fsvoid) {
                                                    case 1:
                                                        $fs_value = (int) $fsno;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value]);
                                                        break;
                                                    case 2:
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fiscalcreditinvoice'=>$invoice_value]);
                                                        break;
                                                    case 3:
                                                        $fs_value = (int) $fsno;
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value,'fiscalcreditinvoice'=>$invoice_value]);
                                                        break;     
                                                    default:
                                                        # code...
                                                        break;
                                                }
                                                break;
                                            default:
                                                # code...
                                                break;
                                        }
                                        break;
                                        case 'Manual-Receipt':
                                            switch ($request->paymentType) {
                                                case 'Cash':
                                                    $column='manualcashinvoice';
                                                    $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                                    break;
                                                case 'Credit':
                                                    $column='manualcreditinvoice';
                                                    $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                                    break;
                                                default:
                                                    # code...
                                                    break;
                                            }
                                        break;
                                    default:
                                        # code...
                                        break;
                                }
                            break;
                            default:
                                # code...
                                break;
                    }
                    
                return Response::json(['success' => 200,'isaleshaveitems'=>$isaleshaveitems]);
                
                }
                if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
            
    }
    public function salewithitems(Request $request){
            $vnumber=$request->voucherNumber;
            $mrcnum=$request->CustomerMRC;
            $vtype=$request->voucherType;
            $paymentype=$request->paymentType;
            $invumber=$request->invoiceNo;
            $user=Auth()->user()->FullName;
            $fsno=null;
            $envoiceno=null;
            $fsvoid=0;
            $v2validator=null;
            $customerid=$request->customer;
            $idup=$request->id;
            $settingsval = DB::table('settings')->latest()->first();
            $fiscalyr=$settingsval->FiscalYear;
            
            if($request->voucherType==="Fiscal-Receipt"){
                    $fsvoid=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->latest()->first()->fiscalvoidtype; 
                    if($fsvoid==1){
                        $fsno=$request->voucherNumber;
                    
                    }
                    else if($fsvoid==2){
                        $envoiceno=$request->invoiceNo;
                    }
                    else if($fsvoid==3){
                        $fsno=$request->voucherNumber;
                        $envoiceno=$request->invoiceNo;
                    }
                    else if($fsvoid==0){
                        return Response::json(['voidtypeisnotset' => 200,]);             
                    }
                }else if($request->voucherType==="Manual-Receipt"){
                    $fsno=$request->voucherNumber;
                    $envoiceno=$request->invoiceNo;
                }
                switch($request->voucherType){
                            case 'Fiscal-Receipt':
                                $validator = Validator::make($request->all(), [
                                    'customer' => ['required'],
                                    'paymentType' => ['required'],
                                    'voucherType' => ['required'],
                                    'voucherNumber' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($vnumber,$mrcnum) {
                                        return $query->where([['VoucherNumber', $vnumber],['CustomerMRC', $mrcnum]]);
                                    })->ignore($idup)],
                                    
                                    'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($invumber,$mrcnum) {
                                        return $query->where([['invoiceNo', $invumber],['CustomerMRC', $mrcnum]]);
                                    })->ignore($idup)],
                                    'date' => ['required','before:now'],
                                    'store' => ['required'],
                                ]);
                            break;
                            default:
                                    $validator = Validator::make($request->all(), [
                                        'customer' => ['required'],
                                        'paymentType' => ['required'],
                                        'voucherType' => ['required'],
                                        'voucherNumber' => ['required_if:voucherType,Manual-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($vnumber,$paymentype) {
                                            return $query->where([['VoucherNumber', $vnumber],['PaymentType', $paymentype]]);
                                        })->ignore($idup)],
                                        'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt','nullable',Rule::unique('sales')->where(function ($query) use($invumber,$mrcnum) {
                                            return $query->where([['invoiceNo', $invumber],['CustomerMRC', $mrcnum]]);
                                        })->ignore($idup)],
                                        'date' => ['required','before:now'],
                                        'store' => ['required'],
                                    ]);
                            break;
                        }
                $rules=array(
                    'row.*.ItemId' => 'required',
                    'row.*.Quantity' => 'required|gt:0|same:row.*.serialNo',
                    'row.*.UnitPrice' => 'required|gt:0',
                    'row.*.BeforeTaxPrice' => 'required|gt:0',
                    'row.*.TaxAmount' => 'required|gt:0',
                    'row.*.TotalPrice' => 'required|gt:0',
                    'row.*.DefaultUOMId' => 'required|gt:0',
                    'row.*.NewUOMId' => 'required|gt:0',
                    'row.*.ConversionAmount' => 'required|gt:0',
                    'row.*.ConvertedQuantity' => 'required|gt:0',
            );
            $v2= Validator::make($request->all(), $rules);
                if ($validator->passes() && $v2->passes()){
                    $sale=Sales::updateOrCreate(['id' =>$request->id], [
                        'CustomerId'=>$customerid,
                        'type'=>$request->saleType,
                        'PaymentType'=>$request->paymentType,
                        'VoucherNumber'=>$fsno,
                        'invoiceNo'=>$envoiceno,
                        'CustomerMRC'=>$request->CustomerMRC,
                        'VoucherType'=>$request->voucherType,
                        'CreatedDate'=> $request->date,
                        'StoreId'=> $request->store,
                        'memo'=>trim($request->memo),
                        'Status' =>'Cancel',
                        'Username'=>$user,
                        'VoidReason'=>trim($request->voidReaon),
                        'fiscalyear' =>$fiscalyr,
                    ]); 
                    foreach ($request->row as $key => $value){
                        $itemdata[(int)$value['ItemId']] = 
                        [ 
                            'Quantity' =>(int)$value['Quantity'],
                            'UnitPrice'=>(float)$value['UnitPrice'],
                            'Dprice'=>$value['Dprice'],
                            'StoreId'=>$value['StoreId'],
                            'Discount'=>(float)$value['Discount'],
                            'DiscountAmount'=>(float)$value['DiscountAmount'],
                            'BeforeTaxPrice'=>(float)$value['BeforeTaxPrice'],
                            'TaxAmount'=>(float)$value['TaxAmount'],
                            'TotalPrice'=>(float)$value['TotalPrice'],
                            'ConvertedQuantity'=>(float)$value['ConvertedQuantity'],
                            'ConversionAmount'=>(float)$value['ConversionAmount'],
                            'NewUOMId'=>(int)$value['NewUOMId'],
                            'DefaultUOMId'=>(int)$value['DefaultUOMId'],
                            'Common'=>(int)$value['Common'],
                            'TransactionType'=>$value['TransactionType'],
                            'ItemType'=>$value['ItemType'],
                            'serialNumber'=>$value['serialNumber'],
                            'RetailerPrice'=>(float)$value['retailprice'],
                            'Wholeseller'=>(float)$value['wholesaleprice'],
                            'wholesaleflag'=>(int)$value['wholesaleflag'],
                        ];
                    }
                    $sale->items()->sync($itemdata);
                                switch ($request->voucherType) {
                                    case 'Fiscal-Receipt':
                                        switch ($request->paymentType) {
                                            case 'Cash':
                                                switch ($fsvoid) {
                                                    case 1:
                                                        $fs_value = (int) $fsno;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value]);
                                                        break;
                                                    case 2:
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fiscalcashinvoice'=>$invoice_value]);
                                                        break;
                                                    case 3:
                                                        $fs_value = (int) $fsno;
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value,'fiscalcashinvoice'=>$invoice_value]);
                                                        break;    
                                                    default:
                                                        break;
                                                }
                                                break;
                                            case 'Credit':
                                                switch ($fsvoid) {
                                                    case 1:
                                                        $fs_value = (int) $fsno;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value]);
                                                        break;
                                                    case 2:
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fiscalcreditinvoice'=>$invoice_value]);
                                                        break;
                                                    case 3:
                                                        $fs_value = (int) $fsno;
                                                        $invoice_value=explode("-", $envoiceno);
                                                        $count=count($invoice_value);
                                                        $after=$invoice_value[$count-1];
                                                        $invoice_value = (int) $after;
                                                        $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->update(['fsnumber'=>$fs_value,'fiscalcreditinvoice'=>$invoice_value]);
                                                        break;   
                                                    default:
                                                        # code...
                                                        break;
                                                }
                                                break;
                                            default:
                                                # code...
                                                break;
                                        }
                                        break;
                                        case 'Manual-Receipt':
                                            switch ($request->paymentType) {
                                                case 'Cash':
                                                    $column='manualcashinvoice';
                                                    $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                                    break;
                                                case 'Credit':
                                                    $column='manualcreditinvoice';
                                                    $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                                    break;
                                                default:
                                                    # code...
                                                    break;
                                            }
                                        break;
                                    default:
                                        # code...
                                        break;
                                }
                return Response::json(['success' => 200,]);
                }
                if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
            if($v2->fails()){
                    return Response::json(['errorv2' => $v2->errors()->all()]);
        }
    }
    public function notifi(){
        $admins = User::whereHas('storeassignments', function ($query) {
        $query->where('UserId', 3);
            })->whereHas('storeassignments',function($query)
            {
            $query->where('StoreId', 2);
            })->whereHas('storeassignments',function($query)
        {
            $query->where('Type', 4);
        })->get();
        // $cc=[{'id'=>auth()->user()->unreadnotifications->count()}];
        $nc=auth()->user()->unreadnotifications->count();
        $data="You have new Request";
        $cc = array
        (
            array('id'=>$nc, 'data'=>$data),
            // array('id'=>$nc, 'data'=>$data),
        );
            echo json_encode($cc);
    }

    public function holdStore(Request $request)
    {
        $user=Auth()->user()->FullName;
        $customerid=$request->customer;
        $CustomerId=$request->customer;
        $id=$request->id;
        $itemdata=[];
            $validator = Validator::make($request->all(), [
            'customer' => ['required'],
            'store' => ['required'],
            ]);
        $rules=array(
            'row.*.ItemId' => 'required',
            'row.*.Quantity' => 'required|gt:0',
            'row.*.UnitPrice' => 'required|gt:0',
            'row.*.BeforeTaxPrice' => 'required|gt:0',
            'row.*.TaxAmount' => 'required|gt:0',
            'row.*.TotalPrice' => 'required|gt:0',
            'row.*.DefaultUOMId' => 'required|gt:0',
            'row.*.NewUOMId' => 'required|gt:0',
            'row.*.ConversionAmount' => 'required|gt:0',
            'row.*.ConvertedQuantity' => 'required|gt:0',
            'row.*.StoreId' => 'required|gt:0',
        );
        $v2= Validator::make($request->all(), $rules);
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
        if($v2->fails())
        {
            return response()->json([
                'errorv2'  => $v2->errors()->all()
                ]);
        }
        if ($validator->passes() || $v2->passes() ) {
            try{
                $saleshold=new SalesHold;
                $hold=SalesHold::updateOrCreate(['id' => $request->id], [
                'CustomerId' =>$request->customer,
                'type' => trim($request->saleType),
                'PaymentType' =>'',
                'invoiceNo'=>'',
                'VoucherNumber' =>'',
                'VoucherType' => '',
                'CustomerMRC'=>'',
                'VoidedDate' => trim($request->date),
                'StoreId' => trim($request->store),
                'SubTotal' => trim($request->subtotali),
                'Tax' => trim($request->taxi),
                'GrandTotal' => trim($request->grandtotali),
                'WitholdAmount' => trim($request->witholdingAmntin),
                'NetPay' => $request->netpayin,
                'Vat' => trim($request->vatAmntin),
                'Common'=> trim($request->salecounti),
                'Username'=>$user,
                'Status'=>'Hold',
                'DiscountAmount'=>$request->discountamountli,
                'DiscountPercent'=>$request->discountpercenti,
            ]);
            foreach ($request->row as $key => $value){
                        $itemdata[(int)$value['ItemId']] = 
                        [ 
                            'Quantity' =>(int)$value['Quantity'],
                            'UnitPrice'=>(float)$value['UnitPrice'],
                            'Dprice'=>$value['Dprice'],
                            'StoreId'=>$value['StoreId'],
                            'Discount'=>(float)$value['Discount'],
                            'DiscountAmount'=>(float)$value['DiscountAmount'],
                            'BeforeTaxPrice'=>(float)$value['BeforeTaxPrice'],
                            'TaxAmount'=>(float)$value['TaxAmount'],
                            'TotalPrice'=>(float)$value['TotalPrice'],
                            'ConvertedQuantity'=>(float)$value['ConvertedQuantity'],
                            'ConversionAmount'=>(float)$value['ConversionAmount'],
                            'NewUOMId'=>(int)$value['NewUOMId'],
                            'DefaultUOMId'=>(int)$value['DefaultUOMId'],
                            'Common'=>(int)$value['Common'],
                            'TransactionType'=>$value['TransactionType'],
                            'ItemType'=>$value['ItemType'],
                            'serialNumber'=>$value['serialNumber'],
                            'RetailerPrice'=>(int)$value['retailprice'],
                            'Wholeseller'=>(int)$value['wholesaleprice'],
                            'wholesaleflag'=>(int)$value['wholesaleflag'],
                        ];
                    }
            $hold->items()->sync($itemdata);
            $comn=$request->salecounti;
            $salesHoldprefix=setting::latest()->first()->SalesHoldPrefix;
            $SalesHoldNumber=setting::latest()->first()->SalesHoldNumber;
            $fiscalyears=setting::latest()->first()->FiscalYear;
            $holdNumber=sprintf("%05d", $SalesHoldNumber);
            $year=$fiscalyears-2000;
            $addyear=$year+1;
            $holdnum=$salesHoldprefix.$holdNumber.'/'.$year.'-'.$addyear;
            if($id==null){
                $settupdate=setting::where('id',1)->increment('SalesHoldNumber');
                $latestid=SalesHold::latest()->first()->id;
                $update=SalesHold::where('id',$latestid)->update(['holdnumber'=>$holdnum]);
            }

            // if($comn!=null&&$id==null){
            //     $saleshead = DB::table('sales_holds')->latest()->first();
            //     $headerid=$saleshead->id;
            //     $updn=DB::select('update salesholddetails set HeaderId='.$headerid.' where Common='.$comn.'');
            //     $updprice=DB::select('update sales_holds set DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.'), DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.') where id='.$headerid);
            // }
            // if($comn!=null&&$id!=null){
                
            //     $headerid=$id;
            //     $updn=DB::select('update salesholddetails set HeaderId='.$headerid.' where Common='.$comn.'');
            //     $updprice=DB::select('update sales_holds set DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.'), DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.') where id='.$headerid);
            // }

            return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
    }

    public function savesaleitem(Request $request)
    {
        $user=Auth()->user()->FullName;
        $item=$request->ItemId;
        $headerid=$request->HeaderId;
        $transactiontype="Sales";
        $validator = Validator::make($request->all(), [
            'ItemId' => ['required',Rule::unique('salesitems')->where(function ($query) use($item,$headerid,$transactiontype) {
                return $query->where('ItemId', $item)
                ->where('HeaderId', $headerid)
                ->where('TransactionType',$transactiontype);
            })->ignore($request->itemid)],
           // 'ItemName' => ['required',],
            'Quantity' =>"required|numeric|min:1|gt:0",
            'UnitPrice' =>"required|numeric|gt:0",
            'store' =>"required|numeric|min:1|not_in:0",
            'convertedqi' =>"required|numeric|min:1|not_in:0",
            'convertedamnti' =>"required|numeric|min:1|not_in:0",
            'newuomi' =>"required|numeric|min:1|not_in:0",
            'defaultuomi' =>"required|numeric|min:1|not_in:0",
        ]);
            if($validator->passes())
            {
            try{
                
                $wholeflag=$request->wsaleflag;
                $salesid=Sales::findOrFail($headerid);
                $saleid=$salesid->CustomerId;
                $customerid=customer::findOrFail($saleid);
                $DefaultPrice=$customerid->DefaultPrice;
                $itemId=$item;
                $Minmumstockid=Regitem::findOrFail($itemId);
                $minimumstock=(float)$Minmumstockid->MinimumStock;
                $minamount=(float)$Minmumstockid->wholeSellerMinAmount;
                $storeId=$request->storeId;
                $settingsval = DB::table('settings')->latest()->first();
                $fiscalyr=$settingsval->FiscalYear;
                $getQuantity=DB::select('select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$storeId.' and transactions.ItemId='.$itemId.'');
                $getCheckedPending=DB::select('SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) AS CheckedQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.ItemId='.$itemId.' AND salesitems.HeaderId!='.$headerid.'');
                $getAllQuantity=DB::select('select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AllAvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId='.$itemId.'');
                $itemunderetail=DB::select('SELECT COUNT(regitems.id) AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.FiscalYear=2021),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND salesitems.ItemId='.$itemId.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                foreach($itemunderetail as $items)
                {
                    $itemsunderetail=(float)$items->ApprovedItems;
                }
                foreach($getCheckedPending as $checkded)
                {
                    $checkquntity=(float)$checkded->CheckedQuantity;
                }
                foreach($getQuantity as $quantity)
                {
                    $quant=(float)$quantity->AvailableQuantity;
                }
                foreach($getAllQuantity as $getquantity)
                {
                    $allqauntys=(float)$getquantity->AllAvailableQuantity;
                }
                $inputQuantity=(float)$request->Quantity;
                $avaliableQuantity=$allqauntys-$checkquntity-$inputQuantity;
                $remainquantiy=$allqauntys-$checkquntity-$inputQuantity;
                $buyquantity=$allqauntys-$checkquntity-$minimumstock;
                $dp=$request->defPrice;
               // if($DefaultPrice=="Retailer" ||($DefaultPrice=="Wholeseller" && $avaliableQuantity<=$minimumstock && $dp=="Rp")||($DefaultPrice=="Wholeseller" && $avaliableQuantity>$minimumstock && $dp=="Ws"))
                    if($DefaultPrice=="Wholeseller" && $remainquantiy<$minimumstock && $wholeflag==0 && $dp=="Ws"){
                        if($buyquantity>=$minamount){
                            $messages="You can not sell this amount of quantity at wholesale price possible to sell only {$buyquantity} quantities. please chang to retail price!";
                        }
                        else{
                            $messages='This item is under retail price, Please change to retail price!';
                        }
                        return Response::json(['Pendingerror' => 1,'messages'=>$messages]);
                    } 
                    else{
                        $hold=Salesitem::updateOrCreate(['id' => $request->itemid], [
                            'HeaderId'=>$request->HeaderId,
                            'ItemId' => $request->ItemId,
                            'Quantity' => $request->Quantity,
                            'UnitPrice' =>$request->UnitPrice,
                            'Discount' => $request->Discounts,
                            'BeforeTaxPrice' =>$request->BeforeTaxPrice,
                            'TaxAmount' =>$request->TaxAmount,
                            'TotalPrice' =>$request->TotalPrice,
                            'TransactionType'=>$transactiontype,
                            'ItemType'=>'Goods',
                            'ConvertedQuantity' =>$request->convertedqi,
                            'ConversionAmount' =>$request->convertedamnti,
                            'NewUOMId' =>$request->newuomi,
                            'DefaultUOMId' =>$request->defaultuomi,
                            'StoreId' =>$request->store,
                            'Common'=>$request->commonId,
                            'DiscountAmount'=>$request->discountiamount,
                            'Dprice'=>$request->defPrice,
                            'RetailerPrice'=>$request->Rsaleprice,
                            'Wholeseller'=>$request->Wsaleprice,
                            'wholesaleflag'=>$wholeflag,
                        ]);
                        $pricing = DB::table('salesitems')->select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
                        ->where([['HeaderId', $headerid],['TransactionType','Sales']])->get();
                            $updprice=DB::select('update sales set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.'), DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.'), DiscountPercent=(SELECT SUM(Discount) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.') where id='.$headerid.'');
                                DB::table('sales')->where('id', $headerid)->update(['Tax'=>(DB::raw('ROUND((sales.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(sales.SubTotal + sales.Tax,2)')),'Status'=>$request->statusitem]);
                                $getCountItem=Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
                                $getItems = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->get(['ItemId']);
                                
                            return Response::json(['success' => 'Sale item saved',
                                                            'Totalcount'=>$getCountItem,
                                                            'PricingVal'=>$pricing,
                                                            'getQuantity'=>$quant,
                                                            'allquantity'=>$allqauntys,
                                                            'checkquntity'=>$checkquntity,
                                                            'DefaultPrice'=>$DefaultPrice,
                                                            'minimumstock'=>$minimumstock,
                                                            'itemunderetail'=>$itemsunderetail,
                                                            'getItems'=>$getItems,
                                                        ]);
                
                    }
                                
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

    public function changedefaultprice($id){

        $data=Salesitem::where('id',$id)->get(['HeaderId','ConvertedQuantity','Unitprice','RetailerPrice','Wholeseller','Discount']);
        foreach($data as $data){
            $wholesellprice=$data->Wholeseller;
            $retailerprice=$data->RetailerPrice;
            $headerid=$data->HeaderId;
            $unitprice=$data->Unitprice;
            $quantity=$data->ConvertedQuantity;
            $discount=$data->Discount;
        }

        if($unitprice===$retailerprice){
            $beforetax=$quantity*$wholesellprice;
            $tax=round(($beforetax*15)/100,2);
            $total=round($beforetax+$tax,2);
            $discountAmount=round(($quantity*$wholesellprice*$discount)/100,2);
            $beforetax=$beforetax-$discountAmount;
            $updateprice=Salesitem::where('id',$id)->update(['Unitprice'=>$wholesellprice,'Dprice'=>'Ws','BeforeTaxPrice'=>$beforetax,'TaxAmount'=>$tax,'TotalPrice'=>$total,'DiscountAmount'=>$discountAmount]);
            $updateheadertable=DB::select('update sales set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesitems WHERE HeaderId='.$headerid.'),
            DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesitems WHERE HeaderId='.$headerid.'),
            DiscountPercent=(SELECT SUM(Discount) FROM salesitems WHERE HeaderId='.$headerid.')
            where id='.$headerid.'');

            DB::table('sales')
            ->where('id', $headerid)
            ->update(['Tax'=>(DB::raw('ROUND((sales.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(sales.SubTotal + sales.Tax,2)'))]);

            $pricing = Salesitem::select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
            ->where('HeaderId', '=', $headerid)
            ->get();
            $message='Successully changed to whole sell price';
        }
        else if($unitprice===$wholesellprice){
            $beforetax=$quantity*$retailerprice;
            $tax=round(($beforetax*15)/100,2);
            $total=round($beforetax+$tax,2);
            $discountAmount=round(($quantity*$retailerprice*$discount)/100,2);
            $beforetax=$beforetax-$discountAmount;
            $updateprice=Salesitem::where('id',$id)->update(['Unitprice'=>$retailerprice,'Dprice'=>'Rp','BeforeTaxPrice'=>$beforetax,'TaxAmount'=>$tax,'TotalPrice'=>$total,'DiscountAmount'=>$discountAmount]);
            $updateheadertable=DB::select('update sales set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesitems WHERE HeaderId='.$headerid.'),
            DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesitems WHERE HeaderId='.$headerid.'),
            DiscountPercent=(SELECT SUM(Discount) FROM salesitems WHERE HeaderId='.$headerid.')
            where id='.$headerid.'');
            DB::table('sales')
            ->where('id', $headerid)
            ->update(['Tax'=>(DB::raw('ROUND((sales.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(sales.SubTotal + sales.Tax,2)'))]);
            $pricing = Salesitem::select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
            ->where('HeaderId', '=', $headerid)
            ->get();
            $message='Successully changed to Retail  price';
        }
        if($updateprice){
            return Response::json(['success' => $message,'headerid'=>$headerid,'data'=>$data,'wholesellprice'=>$wholesellprice,'pricing'=>$pricing]);
        }
        else{
            return Response::json(['error' => 'Something is went wrong please contact system administrator']);
        }
    }

    public function getproformacustomer($id){
        $proforma=Proforma::join('customers','customers.id','=','proformas.CustomerId')->where('proformas.id',$id)->get(['customers.id as customerid', 'customers.Name as customername','proformas.store_id','proformas.WitholdAmount','proformas.Vat','proformas.NetPay']);
        $customerid=Proforma::where('id',$id)->first()->CustomerId;
        $cust=customer::FindorFail($customerid);
        $DefaultPrice=$cust->DefaultPrice;
        $CreditLimit =(float)$cust->CreditLimit;
        $CreditLimitPeriod=$cust->CreditLimitPeriod;
        $colors=null;
        $dprice=null;
        if($DefaultPrice=="Wholeseller"){
            $getTotalSumLimitDay=DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$id.'');
            foreach($getTotalSumLimitDay as $row){
                    $sum=$row->TotalSales;
            }
            $totalsum = (float)$sum;
            if($totalsum<$CreditLimit){
                $dprice="Retailer";
                $colors="red";
            }
            else{
                $dprice="Wholeseller";
                $colors="yellow";
            }
        }
        else{
            $dprice=$DefaultPrice;
            $colors="yellow";
        }
        return Response::json(['proforma'=>$proforma,'cust'=>$cust,'dprice'=>$dprice,'colors'=>$colors]);
    }
    public function getusermrcwithstore($storeid){
        $checkandwaiting=-1;
        $pendingdays=0;
        $userid=Auth()->user()->id;
        $isaleblock=setting::where('id',1)->first()->isaleblock;
        $nofsalesonpending=setting::where('id',1)->first()->nofsalesonpending;
        $data = Storemrcuser::join('storemrcs', 'storemrcs.id', '=', 'storemrc_user.storemrc_id')
        ->where([['storemrc_user.user_id',$userid],['storemrcs.store_id',$storeid],['storemrcs.status','Active']])
        ->get(['storemrcs.id','storemrcs.mrcNumber']);
        $creditallowed=store::where('id',$storeid)->first()->IsAllowedCreditSales;
        switch ($isaleblock) {
            case 1:
                $fiscalyr=setting::where('id',1)->first()->FiscalYear;
                $pendingdays=setting::where('id',1)->first()->pendingdays;
                $checkandwaiting=Sales::where([['fiscalyear',$fiscalyr],['Status','pending..'],['StoreId',$storeid],['pendingdays','>',$pendingdays]])->orWhere([['fiscalyear',$fiscalyr],['Status','Checked'],['StoreId',$storeid],['pendingdays','>',$pendingdays]])->count();
                break;
            
            default:
                # code...
                break;
        }
        //$query = DB::select('SELECT DISTINCT regitems.Name AS ItemName,regitems.Code,regitems.SKUNumber,transactions.ItemId,(sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) AS Balance FROM transactions INNER JOIN regitems ON transactions.ItemId=regitems.id WHERE transactions.StoreId IN('.$storeid.') AND (SELECT sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE StoreId='.$storeid.' AND transactions.ItemId=regitems.id)>0 GROUP BY regitems.Name,regitems.Code,regitems.SKUNumber,transactions.ItemId order by regitems.Name ASC');
        return Response::json(['mrc'=>$data,
                                'creditallowed'=>$creditallowed,
                                'isaleblock'=>$isaleblock,
                                'nofsalesonpending'=>$nofsalesonpending,
                                'checkandwaiting'=>$checkandwaiting,
                                'pendingdays'=>$pendingdays,
                            ]);
    }
    public function getwinnnerproforma(){
        $winnerproforma=Proforma::whereIn('Status',['Pass','Partial Win'])->orderBy('id','DESC')->get(['id','DocumentNumber']);
        return Response::json(['winnerproforma'=>$winnerproforma]);
    }
    public function saleproformalist($id){

        $proformalist=ProformaItem::join('regitems','regitems.id','=','proforma_regitem.regitem_id')
            ->join('uoms','uoms.id','=','proforma_regitem.NewUOMId')
            ->where('proforma_regitem.proforma_id',$id)
            ->where('proforma_regitem.winStatus',1)
            ->get(['regitems.*','proforma_regitem.*','proforma_regitem.id as proformaid','uoms.Name as UOMName']);
            return datatables()->of($proformalist)->toJson();

    }
    public function holdchangedefaultprice($id){
        $data=salesHoldDetails::where('id',$id)->get(['HeaderId','ConvertedQuantity','Unitprice','RetailerPrice','Wholeseller','Discount']);
        foreach($data as $data){
            $wholesellprice=$data->Wholeseller;
            $retailerprice=$data->RetailerPrice;
            $headerid=$data->HeaderId;
            $unitprice=$data->Unitprice;
            $quantity=$data->ConvertedQuantity;
            $discount=$data->Discount;
        }
        if($unitprice===$retailerprice){
            $beforetax=$quantity*$wholesellprice;
            $tax=round(($beforetax*15)/100,2);
            $total=round($beforetax+$tax,2);
            $discountAmount=round(($quantity*$wholesellprice*$discount)/100,2);
            $beforetax=$beforetax-$discountAmount;
            $updateprice=salesHoldDetails::where('id',$id)->update(['Unitprice'=>$wholesellprice,'Dprice'=>'Ws','BeforeTaxPrice'=>$beforetax,'TaxAmount'=>$tax,'TotalPrice'=>$total,'DiscountAmount'=>$discountAmount]);
            $updateheadertable=DB::select('update sales_holds set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.')
            where id='.$headerid.'');

            $pricing = salesHoldDetails::select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
            ->where('HeaderId', '=', $headerid)
            ->get();
            $message='Successully changed to whole sell price';
        }
        else if($unitprice===$wholesellprice){
            $beforetax=$quantity*$retailerprice;
            $tax=round(($beforetax*15)/100,2);
            $total=round($beforetax+$tax,2);
            $discountAmount=round(($quantity*$retailerprice*$discount)/100,2);
            $beforetax=$beforetax-$discountAmount;
            $updateprice=salesHoldDetails::where('id',$id)->update(['Unitprice'=>$retailerprice,'Dprice'=>'Rp','BeforeTaxPrice'=>$beforetax,'TaxAmount'=>$tax,'TotalPrice'=>$total,'DiscountAmount'=>$discountAmount]);
            $updateheadertable=DB::select('update sales_holds set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.')
            where id='.$headerid.'');
            $pricing = salesHoldDetails::select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
            ->where('HeaderId', '=', $headerid)
            ->get();
            $message='Successully changed to Retail  price';
        }
        if($updateprice){
            return Response::json(['success' => $message,'data'=>$data,'wholesellprice'=>$wholesellprice,'pricing'=>$pricing]);
        }

        else{
            return Response::json(['error' => 'Something is went wrong please contact system administrator']);
        }

    }
    public function saveholditem(Request $request)
    {
        $user=Auth()->user()->FullName;
        $headerid=$request->HeaderId;
        $item=$request->ItemId;
        $validator = Validator::make($request->all(), [
           // 'ItemName' =>"required|unique:salesholddetails,ItemId,$headerid",
            // 'ItemId' => ['required'],
            'ItemId' => ['required',Rule::unique('salesholddetails')->where(function ($query) use($item,$headerid) {
                return $query->where('ItemId', $item)
                ->where('HeaderId', $headerid);
            })->ignore($request->itemid)],
            'Quantity' =>"required|numeric|min:1|not_in:0",
            'UnitPrice' =>"required|numeric|min:1|not_in:0",
            'store' =>"required|numeric|min:1|not_in:0",
            'convertedqi' =>"required|numeric|min:1|not_in:0",
            'convertedamnti' =>"required|numeric|min:1|not_in:0",
            'newuomi' =>"required|numeric|min:1|not_in:0",
            'defaultuomi' =>"required|numeric|min:1|not_in:0",
           /// 'Discounts' =>"required|numeric",
            //'Type' =>"required|in:rp,ws",
        ]);

        if($validator->passes())
        {

            try{
                $hold=salesHoldDetails::updateOrCreate(['id' => $request->itemid], [
                    'HeaderId'=>$request->HeaderId,
                    'ItemId' => $request->ItemId,
                    'Quantity' => $request->Quantity,
                    'UnitPrice' =>$request->UnitPrice,
                    'Discount' => $request->Discounts,
                    'BeforeTaxPrice' => $request->BeforeTaxPrice,
                    'TaxAmount' => $request->TaxAmount,
                    'TotalPrice' => $request->TotalPrice,
                    'TransactionType'=>'Sales',
                    'ItemType'=>'Goods',
                    'ConvertedQuantity' => $request->convertedqi,
                    'ConversionAmount' => $request->convertedamnti,
                    'NewUOMId' => $request->newuomi,
                    'DefaultUOMId' => $request->defaultuomi,
                    'StoreId' => $request->store,
                    'Common'=>$request->commonId,
                    'DiscountAmount'=>$request->discountiamount,
                    'Dprice'=>$request->defPrice,
                    'RetailerPrice'=>$request->Rsaleprice,
                    'Wholeseller'=>$request->Wsaleprice
                    ]);
                    $pricing = DB::table('salesholddetails')
            ->select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount,SUM(Discount) as DiscountPercent'))
            ->where('HeaderId', '=', $headerid)
            ->get();
            $updprice=DB::select('update sales_holds set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            Tax=(SELECT ROUND(SUM(TaxAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            GrandTotal=(SELECT ROUND(SUM(TotalPrice),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesholddetails WHERE HeaderId='.$headerid.'),
            DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.')
            where id='.$headerid.'');
            $countitem = DB::table('salesholddetails')->where('HeaderId', '=', $headerid)->get();
            $getCountItem = $countitem->count();
            $getItems = salesHoldDetails::where('HeaderId',$headerid)->get(['ItemId']);
            return Response::json([ 'success' => 'Item Saved',
                                    'Totalcount'=>$getCountItem,
                                    'PricingVal'=>$pricing,
                                    'getItems'=>$getItems
                                ]);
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateVatNumber(Request $request)
    {
        $customerid=$request->customerid;
        $vatnumber=$request->vatNumber;
        $witholdNumber=$request->witholdNumber;
        $idup=$request->recieptid;
        $validator = Validator::make($request->all(), [


            'vatNumber' => ['nullable','regex:/^[0-9\.-]+$/',Rule::unique('sales')->where(function ($query) use($vatnumber,$customerid) {
                return $query->where('vatNumber', $vatnumber)
                ->where('CustomerId', $customerid);
            })->ignore($idup)],

            'witholdNumber' => ['nullable','regex:/^[0-9\.-]+$/',Rule::unique('sales')->where(function ($query) use($witholdNumber,$customerid) {
                return $query->where('witholdNumber', $witholdNumber)
                ->where('CustomerId', $customerid);
            })->ignore($idup)],


            ]);

            if($validator->passes())
            {
            $id=$request->recieptid;
            $vatNumber=$request->vatNumber;
            $witholdNumber=$request->witholdNumber;
            $vatAmount=$request->vatAmountvalue;
            $witholdAmount=$request->witholdAmountvalue;
            $netpayAmount=$request->netpayvlaue;

            if($vatNumber==null)
            {
              $vatsetle='0';
            }
            if($vatNumber!=null){
                $vatsetle='1';
            }
            if($witholdNumber==null)
            {
              $witholdsetle='0';
            }
            if($witholdNumber!=null)
            {
              $witholdsetle='1';
            }
            try
            {
                $updatestatus= DB::table('sales')
                ->where('id', $id) ->update(['vatNumber' => $vatNumber,'VatSetle'=>$vatsetle,'witholdNumber' => $witholdNumber,'WitholdSetle'=>$witholdsetle,'NetPay'=>$netpayAmount,'vat'=>$vatAmount,'WitholdAmount'=>$witholdAmount]);

                return Response::json(['success' => 'Success Fully Updated Vat Number']);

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
    public function updateWitholdNumber(Request $request)
    {

        $validator = Validator::make($request->all(), [

            'witholdRecieptNumber'=>'nullable|numeric',
        ]);

        if($validator->passes())
        {
            $id=$request->witholdRecieptNumberid;
            $witholdAmount=$request->witholdRecieptNumber;

            if($witholdAmount==null)
            {
              $witholdsetle='1';
            }
            else{
                $witholdsetle='0';
            }
            try
            {
                $updatestatus= DB::table('sales')
                ->where('id', $id) ->update(['witholdNumber' => $witholdAmount,'WitholdSetle'=>$witholdsetle]);
               return Response::json(['success' => 'Success Fully Updated Withold Number']);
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
    public function showVat($id)
    {
        $saledata=Sales::FindorFail($id);
        $customerid=$saledata->CustomerId;
        $custid=customer::FindorFail($customerid);
        $cvat=$custid->VatType;
        $cwithold=$custid->Witholding;
        return response()->json([
            'saledata'=>$saledata,
            'cvat'=>$cvat,
            'cwithold'=>$cwithold,
        ]);

    }
    public function show($id)
    {
        $salehold=SalesHold::with('customers:id,Name,Code,DefaultPrice,CustomerCategory,TinNumber,VatNumber,Witholding,salesamount,CreditLimit','Stores:id,Name')
        ->withSum('items as totalquantity','salesholddetails.Quantity')
        ->withCount('items as totalitems')->where('id',$id)->get();
        $saleholchild=DB::select('SELECT salesholddetails.id,salesholddetails.Dprice,salesholddetails.HeaderId,salesholddetails.StoreId,salesholddetails.Wholeseller,salesholddetails.RetailerPrice,
        salesholddetails.ItemId,regitems.Code,regitems.SKUNumber,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock AS minstock,regitems.Name AS ItemName,
        uoms.id AS UOMID,uoms.Name AS UOM,salesholddetails.Quantity,salesholddetails.UnitPrice,salesholddetails.Discount,salesholddetails.BeforeTaxPrice,salesholddetails.TaxAmount,
        salesholddetails.TotalPrice,salesholddetails.wholesaleflag,salesholddetails.NewUOMId,salesholddetails.DefaultUOMId,salesholddetails.ConversionAmount,salesholddetails.ConvertedQuantity,
        salesholddetails.RequireExpireDate,salesholddetails.serialNumber,salesholddetails.RequireSerialNumber,salesholddetails.Common,
        (SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId 
        IN(select id from stores where stores.IsDeleted=1) AND transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,
        (SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(select id from stores where stores.IsDeleted=1) AND salesitems.HeaderId
        IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity,(SELECT COALESCE(SUM(Quantity),0) FROM salesholddetails WHERE salesholddetails.ItemId=regitems.id 
        and salesholddetails.HeaderId!='.$id.' and salesholddetails.StoreId IN(select id from stores where stores.IsDeleted=1) AND salesholddetails.HeaderId
        IN(SELECT id FROM sales WHERE Status IN("Hold"))) AS HoldQuantity FROM salesholddetails INNER JOIN regitems ON salesholddetails.ItemId=regitems.id 
        INNER JOIN uoms ON salesholddetails.NewUOMId=uoms.id INNER JOIN sales_holds ON salesholddetails.HeaderId=sales_holds.id where salesholddetails.HeaderId='.$id);
        return response()->json([
            'salehold'=>$salehold,
            'saleholchild'=>$saleholchild,
        ]);
    }
    public function showsaleswithold($id){
        $sales=Sales::FindorFail($id);
        $store=$sales->StoreId;
        $custid=$sales->CustomerId;
        $createdDate=$sales->created_at;
        $createdate=$sales->CreatedDate;
        $vatsitholdsettle=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->get(['id','VoucherNumber','SubTotal','WitholdSetle','VatSetle','witholdNumber','vatNumber','invoiceNo']);
        return datatables()->of($vatsitholdsettle)->addIndexColumn()->toJson();

    }
    public function settleremove($checkid,$notcheckedid,$id){
        $message="";
        $iswitholdsettled=0;
        $isvatsettled=0;
        $checkid=explode(",",$checkid);
        $notcheckedid=explode(",",$notcheckedid);
        $sales=Sales::FindorFail($id);
        $store=$sales->StoreId;
        $custid=$sales->CustomerId;
        $cust=customer::FindorFail($custid);
        $custvat=$cust->VatType;
        $custwithold=$cust->Witholding;
        $sumOfChecked=round(Sales::where('StoreId',$store)->whereIn('id',$checkid)->sum('SubTotal'),2);
        $sumOfUnChecked=round(Sales::where('StoreId',$store)->whereIn('id',$notcheckedid)->sum('SubTotal'),2);
        if(($sumOfChecked>10000)&&($sumOfUnChecked>10000||$sumOfUnChecked==0)){
            $removesettle=Sales::whereIn('id',$checkid)->update(['witholdNumber'=>'','vatNumber'=>'','VatSetle'=>0,'WitholdSetle'=>0]);
            $iswitholdsettled=Sales::where('id',$id)->first()->WitholdSetle;
            $isvatsettled=Sales::where('id',$id)->first()->VatSetle;
            $message="remove";
        }
        else{
            $message="notremove";
            $removesettle=0;
        }
        return Response::json(['checkid' => $checkid,'notcheckedid'=>$notcheckedid,'sumOfChecked'=>$sumOfChecked,'sumOfUnChecked'=>$sumOfUnChecked,'message'=>$message,'removesettle'=>$removesettle,'iswitholdsettled'=>$iswitholdsettled,'isvatsettled'=>$isvatsettled]); 
    }
public function reviewsalespermit($checkid){
        try {
            $currentTime = now();
            $user=Auth()->user()->FullName;
            $checkid=explode(",",$checkid);
            $update=Sales::whereIn('id',$checkid)->update(['ischecked'=>1,'ispermitted'=>2,'authorizedby'=>$user,'authorizedate'=>$currentTime]);
            return Response::json(['success' => 200,
                                ]);
        } catch (\Throwable $th) {
            return Response::json(['error' => $e->getMessage() ,
                                ]);
        }
    }
    public function salespermit($checkid){
        try {
        $currentTime =now();
        $user=Auth()->user()->FullName;
        $checkid=explode(",",$checkid);
        $update=Sales::whereIn('id',$checkid)->update(['ischecked'=>0,'ispermitted'=>1,'authorizedby'=>$user,'authorizedate'=>$currentTime]);
        return Response::json(['success' => 200,
                                ]);
    } catch (Throwable $e) {
        return Response::json(['error' => $e->getMessage() ,
                                ]);
    }
        
    }
    public function settlereceipt($checkid,$notcheckedid,$id){
        $message="";
        $vat=0;
        $withold=0;
        $vatamount=0;
        $witholdAmount=0;
        $checkid=explode(",",$checkid);
        $notcheckedid=explode(",",$notcheckedid);
        $sales=Sales::FindorFail($id);
        $store=$sales->StoreId;
        $custid=$sales->CustomerId;
        $cust=customer::FindorFail($custid);
        $custvat=$cust->VatType;
        $custwithold=$cust->Witholding;
        $sumOfChecked=round(Sales::where('StoreId',$store)->whereIn('id',$checkid)->sum('SubTotal'),2);
        $sumOfUnChecked=round(Sales::where('StoreId',$store)->whereIn('id',$notcheckedid)->sum('SubTotal'),2);
        //if(($sumOfChecked>10000)&&($sumOfUnChecked>10000||$sumOfUnChecked==0)){
            if($sumOfChecked>10000){
                $custid=Sales::where('id',$id)->first()->CustomerId;
                $vat=(float)customer::where('id',$custid)->first()->VatType;
                $withold=(float)customer::where('id',$custid)->first()->Witholding;
                switch($vat){
                case 0:
                    $vatamount=-1;
                    break;
                default:
                    $vatamount=round($sumOfChecked*($vat/100),2);      
                }
            switch($withold){
                case 0:
                    $witholdAmount=-1;
                    break;
                default:
                    $witholdAmount=round($sumOfChecked*0.02,2);    
            }
            $message="settle";
        } else{
            $message="notsettle";
        }
        
        return Response::json(['checkid' => $checkid,'notcheckedid'=>$notcheckedid,'sumOfChecked'=>$sumOfChecked,'sumOfUnChecked'=>$sumOfUnChecked,'message'=>$message,'vat'=>$vat,'withold'=>$withold,'vatamount'=>$vatamount,'witholdAmount'=>$witholdAmount,'custvat'=>$custvat,'custwithold'=>$custwithold]);        
    }
    public function salesetle(Request $request,$id){
        $vatsetle=0;
        $witholdsettle=0;
        $sales=Sales::FindorFail($id);
        $createdate=$sales->CreatedDate;
        $custid=$sales->CustomerId;
        $cust=customer::FindorFail($custid);
        $custvat=$cust->VatType;
        $custwithold=$cust->Witholding;
        $validator = Validator::make($request->all(), [
            'witholdNumber' => ['required_without:vatNumber','nullable',Rule::unique('sales')->where(function ($query) use($createdate,$custid) {
                return $query->where('CustomerId',$custid)->where('CreatedDate','!=', $createdate);
            })->ignore($id)],
            'vatNumber' => ['required_without:witholdNumber','nullable',Rule::unique('sales')->where(function ($query) use($createdate,$custid) {
                return $query->where('CustomerId',$custid)->where('CreatedDate','!=', $createdate);
            })->ignore($id)],
            ]);
            
        if ($validator->passes()){
        
            $id=explode(",",$id);
            if($request->vatNumber!=null){
                $vatsetle=1;
            }
            if($request->witholdNumber!=null){
                $witholdsettle=1;
            }
            $integerArray = array_map('intval', $id);
            $arrayLength = count($integerArray);
            for ($i = 0; $i < $arrayLength; $i++) {
                $subtotal=Sales::where('id',$integerArray[$i])->first()->SubTotal;
                $withold=round(($subtotal*$custwithold)/100,2);
                $vat=round(($subtotal*$custvat)/100,2);
                $update=Sales::where('id',$integerArray[$i])->update(['WitholdAmount'=>$withold,'Vat'=>$vat]);
            }
            $updatesale=Sales::whereIn('id',$id)->update(['WitholdPercent'=>$request->witholdwitholdpercentinput,'witholdNumber'=>$request->witholdNumber,'vatNumber'=>$request->vatNumber,'VatSetle'=>$vatsetle,'WitholdSetle'=>$witholdsettle]);
            $iswitholdsettled=Sales::where('id',$id)->first()->WitholdSetle;
            $isvatsettled=Sales::where('id',$id)->first()->VatSetle;
            
            return Response::json(['success'=>"ok",'data' => $integerArray,'arrayLength' => $arrayLength,'updatesale'=>$updatesale,'custvat'=>$custvat,'custwithold'=>$custwithold,'vatsetle'=>$vatsetle,'witholdsettle'=>$witholdsettle,'iswitholdsettled'=>$iswitholdsettled,'isvatsettled'=>$isvatsettled]);  
        }
        if($validator->fails())
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    
    
    }
    public function showSale($id)
    {   $documentNumber=0;
        $vatsitholdsettle=0;
        $iswitholdsettled=0;
        $isvatsettled=0;
        $issalesissettled=0;
        $sales=Sales::FindorFail($id);
        $store=$sales->StoreId;
        $custid=$sales->CustomerId;
        $subTotal=$sales->SubTotal;
        $GrandTotal=$sales->GrandTotal;
        $status=$sales->Status;
        $Tax=$sales->Tax;
        $NetPay=$sales->NetPay;
        $WitholdAmount=$sales->WitholdAmount;
        $Vat=$sales->Vat;
        $createdDate=$sales->created_at->format('Y-m-d');
        $createdate=$sales->CreatedDate;
        $proformaid=$sales->proforma_id;
        $Storeval=store::FindorFail($store);
        $storeName=$Storeval->Name;
        $cust=customer::FindorFail($custid);
        $custname=$cust->Name;
        $custcode=$cust->Code;
        $custTinNumber=$cust->TinNumber;
        $custcategory=$cust->CustomerCategory;
        $defualPrice=$cust->DefaultPrice;
        $custvat=$cust->VatType;
        $salesamount=$cust->salesamount;
        $custwithold=$cust->Witholding;
        if($proformaid!=null){
            $documentNumber=Proforma::where('id',$proformaid)->first()->DocumentNumber;
        }
        $getCountItem = Salesitem::where([['HeaderId',$id],['TransactionType','Sales']])->count();
        $getItems = Salesitem::where([['HeaderId',$id],['TransactionType','Sales']])->get(['ItemId']);
        
        $settings = DB::table('settings')->latest()->first();
        $SalesWithHold=$settings->SalesWithHold;
        $ServiceWithHold=$settings->ServiceWithHold;
        $vatDeduct=$settings->vatDeduct;
        

    if($subTotal>=$vatDeduct||$subTotal>=$SalesWithHold)
    {
            $newNetPay=0;
            $newVat=($subTotal*$custvat)/100;
            $newVat=round($newVat,2);
            $newWitholdAmount=($subTotal*$custwithold)/100;
            $newWitholdAmount=round($newWitholdAmount, 2);
            $deduction=$newVat+$newWitholdAmount;
            $deduction=floor(($deduction*100))/100;
            $newNetPay=$GrandTotal-$deduction;
            $newNetPay=round($newNetPay, 2);
            if($GrandTotal==$newNetPay)
            {
                $newNetPay=0;
            }
            $updatesales=DB::table('sales')->where('id', $id)->update(['Netpay'=>$newNetPay,'Vat'=>$newVat,'WitholdAmount'=>$newWitholdAmount,'Tax'=>(DB::raw('ROUND((sales.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(sales.SubTotal + sales.Tax,2)'))]);
        
    }

    if($custvat!=0 || $custwithold!=0){

        $sumofsalesperday=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('SubTotal');
        if($sumofsalesperday>10000){
            $vatsitholdsettle=round($sumofsalesperday,2);
            $iswitholdsettled=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('WitholdSetle');
            $isvatsettled=Sales::where('CustomerId',$custid)->where('CreatedDate',$createdate)->where('StoreId',$store)->whereIn('Status',['pending..','Checked','Confirmed'])->sum('VatSetle');
            if($status=="Void" || $status=="Refund" || $status=="Cancel" || $status=="Test" ){
                $issalesissettled=0;
            }
            else{
                $issalesissettled=1;   
            }
        } else{
            $vatsitholdsettle=0;
        }
    }

            $DiscountPercent = DB::table('salesitems')->select(DB::raw('ROUND(SUM(Discount),2) as DiscountPercent'))->where('HeaderId', '=', $id)->get();
            
            $sale=Sales::FindorFail($id);
            return response()->json([
            'sale'=>$sale,
            'cname'=>$custname,
            'custcode'=>$custcode,
            'custTinNumber'=>$custTinNumber,
            'ccat'=>$custcategory,
            'countItem'=>$getCountItem,
            'SalesWithHold'=>$SalesWithHold,
            'ServiceWithHold'=>$ServiceWithHold,
            'vatDeduct'=>$vatDeduct,
            'storeName'=>$storeName,
            'defualPrice'=>$defualPrice,
            'custvat'=>$custvat,
            'custwithold'=>$custwithold,
            'createdate'=>$createdate,
            'documentNumber'=>$documentNumber,
            'vatsitholdsettle'=>$vatsitholdsettle,
            'iswitholdsettled'=>$iswitholdsettled,
            'isvatsettled'=>$isvatsettled,
            'issalesissettled'=>$issalesissettled,
            'createdDate'=>$createdDate,
            'defualPrice'=>$defualPrice,
            'custvat'=>$custvat,
            'custwithold'=>$custwithold,
            'salesamount'=>$salesamount,
            'getItems'=>$getItems
            
        ]);
    }
    
    public function showSaleItem($id)
    {
        //$salholdite=salesitem::FindorFail($id);
        $salholdite = DB::table('salesitems')->where('id', $id)->first();

        return response()->json(['saleholditem'=>$salholdite,]);

    }
    public function showholdItem($id)
    {
        $salholdite=salesHoldDetails::FindorFail($id);

        return response()->json([
            'saleholditem'=>$salholdite,

        ]);

    }
public function showcustomerhold($id)
{
    $salhold=SalesHold::FindorFail($id);
    $custid=$salhold->CustomerId;
    $custhold=customer::FindorFail($custid);
    $custid=$custhold->id;
    $custname=$custhold->Name;
    return ['custid'=>$custid,'custname'=>$custname];

}
public function getCountHold()
{

    $updn=DB::select('update countable set 	salescount=	salescount+1 where id=1');
    $salescounts = DB::table('countable')->latest()->first();
    $settings = DB::table('settings')->latest()->first();
    $SalesWithHold=$settings->SalesWithHold;
    $ServiceWithHold=$settings->ServiceWithHold;
    $vatDeduct=$settings->vatDeduct;
    return response()->json(['salecount'=>$salescounts->salescount,'SalesWithHold'=>$SalesWithHold,'ServiceWithHold'=>$ServiceWithHold,'vatDeduct'=>$vatDeduct]);

}
public function editsales($id){
        $creditscore=0;
        $totalscore=0;
        $count=0;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $store=Sales::where('id',$id)->first()->StoreId;
        $customerid=Sales::where('id',$id)->first()->CustomerId;
        $userid=Auth()->user()->id;
        $CreditLimitPeriod=customer::where('id',$customerid)->first()->CreditLimitPeriod;
        $sale=Sales::with('customers:id,Name,Code,DefaultPrice,CustomerCategory,TinNumber,VatType,Witholding,IsAllowedCreditSales,CreditSalesLimitStart,CreditSalesLimitEnd,CreditSalesLimitFlag,SettleAllOutstanding,CreditSalesAdditionPercentage,CreditSalesLimitDay,IsWholesaleBefore,MinimumPurchaseAmount,CreditLimit,CreditLimitPeriod,salesamount','Stores:id,Name')->withSum('items as totalquantity','salesitems.Quantity')->withCount('items as totalitems')->where('id',$id)->get();
        //$store=$sale->stores->id;
        //$salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.HeaderId='.$id);
        $salechild=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId as itemid,salesitems.Dprice,salesitems.StoreId,salesitems.serialNumber,regitems.Code,regitems.SKUNumber,
        regitems.RequireSerialNumber,regitems.RequireExpireDate,salesitems.ItemId,regitems.wholeSellerMinAmount AS minamount,regitems.MinimumStock as minstock,regitems.Name AS ItemName,regitems.MaxCost,regitems.averageCost,
        uoms.id AS UOMID,uoms.Name AS UOM,(SELECT customers.DefaultPrice FROM customers WHERE id=sales.CustomerId) AS DefaultPrices,salesitems.Quantity,salesitems.Dprice,
        salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice,salesitems.RetailerPrice,salesitems.Wholeseller,
        salesitems.wholesaleflag,salesitems.DiscountAmount,salesitems.NewUOMId,salesitems.DefaultUOMId,salesitems.Common,salesitems.StoreId,salesitems.DefaultUOMId,
        salesitems.ConvertedQuantity,salesitems.ConversionAmount,
        (SELECT SUM(COALESCE(transactions.StockIn,0))-SUM(COALESCE(transactions.StockOut)) FROM transactions where transactions.StoreId IN(select id from stores where stores.IsDeleted=1) AND 
        transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS Balance,
        (SELECT COALESCE(SUM(Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id and salesitems.StoreId IN(select id from stores where stores.IsDeleted=1) AND 
        salesitems.HeaderId!='.$id.' AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN("pending..","Checked"))) AS PendingQuantity,
        (SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)))  from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId=salesitems.StoreId and transactions.ItemId=salesitems.ItemId) AS avalaiblequantity,
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN regitems ON salesit.ItemId=regitems.id INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesit.StoreId=salesitems.StoreId AND salesit.ItemId=salesitems.ItemId) AS PendinginStore, 
        (SELECT COALESCE(SUM(salesit.Quantity),0) FROM salesitems AS salesit INNER JOIN regitems ON salesit.ItemId=regitems.id INNER JOIN sales ON salesit.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesit.ItemId=salesitems.ItemId) AS PendingandChecked
        FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN stores ON salesitems.StoreId=stores.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id where salesitems.TransactionType="Sales" AND salesitems.HeaderId='.$id.' ORDER BY salesitems.id ASC');
        $settlementdata=settlement::select(DB::raw('IFNULL(sum(SettlementAmount),0) as setleamount'),DB::raw('IFNULL(sum(UnSettlementAmount),0) as unsetleamount'),DB::raw('IFNULL(sum(OutstandingAmount),0) as outstanding'))->where([['customers_id',$customerid],['Status',3]])->get();
        $totalcredit=sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'),DB::raw('IFNULL(sum(NetPay),0) as totalnetpay'))->where([['CustomerId',$customerid],['PaymentType','Credit'],['id','!=',$id]])->get();
        $alltotalcredit=sales::select(DB::raw('IFNULL(sum(GrandTotal),0) as totalcredit'),DB::raw('IFNULL(sum(NetPay),0) as totalnetpay'))->where([['CustomerId',$customerid],['PaymentType','Credit']])->get();
        $getTotalSumLimitDay=DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$customerid.'');
        $storemrc = Storemrcuser::join('storemrcs', 'storemrcs.id', '=', 'storemrc_user.storemrc_id')
        ->where([['storemrc_user.user_id',$userid],['storemrcs.store_id',$store],['storemrcs.status','Active']])
        ->get(['storemrcs.id','storemrcs.mrcNumber']);
        $exist=Creditlogs::where('customer_id', $customerid)->exists();
        switch ($exist) {
            case true:
                $totalscore=Creditlogs::where('customer_id', $customerid)->sum('scores');
                $count=Creditlogs::where('customer_id', $customerid)->count();
                $row=$count*10;
                $creditscore=round($totalscore*10/$row,2);
                break;
            default:
                break;
        }
        return Response::json([
                                'success' => '1',
                                'data'=>$sale,
                                'salechild'=>$salechild,
                                'storemrc'=>$storemrc,
                                'settlementdata'=>$settlementdata,
                                'totalcredit'=>$totalcredit,
                                'alltotalcredit'=>$alltotalcredit,
                                'getTotalSumLimitDay'=>$getTotalSumLimitDay,
                                'creditscore'=>$creditscore,
                            ]);
        }
    public function showcustomer($id){
        $creditscore=0;
        $totalscore=0;
        $count=0;
        $IsWholesaleBefore=-1;
        $MinimumPurchaseAmount=-1;
        $priceflag=-1;
        $cust=customer::FindorFail($id);
        $DefaultPrice=$cust->DefaultPrice;
        $CreditLimit =(float)$cust->CreditLimit;
        $CreditLimitPeriod=$cust->CreditLimitPeriod;
        $colors=null;
        $dprice=null;
        $defaultpricetype='';
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $getTotalSumLimitDay=DB::select('SELECT COALESCE(SUM(sales.SubTotal),0) AS TotalSales FROM sales WHERE sales.Status="Confirmed" AND sales.CreatedDate>=(CURRENT_DATE()-INTERVAL '.$CreditLimitPeriod.' day) AND sales.CustomerId='.$id.'');
        if($DefaultPrice=="Wholeseller"){
            $IsWholesaleBefore=$cust->IsWholesaleBefore;
            $MinimumPurchaseAmount=$cust->MinimumPurchaseAmount;
            foreach($getTotalSumLimitDay as $row){
                        $sum=$row->TotalSales;
                }
            $totalsum = (float)$sum;
            switch ($IsWholesaleBefore) {
                case 0:
                    $defaultpricetype='newWholesale';
                    $dprice="New Wholesale";
                    $colors="green";
                    $priceflag=3;
                    break;
                default:
                        if($totalsum<$CreditLimit){
                            $defaultpricetype='Wholesale Expire';
                            $dprice="Wholesale Expire";
                            $colors="red";
                            $priceflag=1;
                        }
                        else{
                            $defaultpricetype='Wholesale';
                            $dprice="Wholesale";
                            $colors="yellow";
                            $priceflag=5;
                        }
                    break;
            }
        }
        else{
            $dprice='Retail';
            $defaultpricetype=$DefaultPrice;
            $colors="yellow";
            $priceflag=6;
        }
        $settlementdata=settlement::select(DB::raw('IFNULL(sum(SettlementAmount),0) as setleamount'),DB::raw('IFNULL(sum(UnSettlementAmount),0) as unsetleamount'),DB::raw('IFNULL(sum(OutstandingAmount),0) as outstanding'))->where([['customers_id',$id],['Status',3]])->get();
        $totalcredit=sales::select(DB::raw('IFNULL(sum(GrandTotal-WitholdAmount-Vat),0) as totalcredit'),DB::raw('IFNULL(sum(NetPay),0) as totalnetpay'))->where([['CustomerId',$id],['PaymentType','Credit'],['CreatedDate','>','2024-02-15']])->get();
        $exist=Creditlogs::where('customer_id', $id)->exists();
        switch ($exist) {
            case true:
                $totalscore=Creditlogs::where('customer_id', $id)->sum('scores');
                $count=Creditlogs::where('customer_id', $id)->count();
                $row=$count*10;
                $creditscore=round($totalscore*10/$row,2);
                break;
            default:
                break;
        }
        return response()->json(['cust'=>$cust,
                                'dprice'=>$dprice,
                                'colors'=>$colors,
                                'priceflag'=>$priceflag,
                                'defaultpricetype'=>$defaultpricetype,
                                'IsWholesaleBefore'=>$IsWholesaleBefore,
                                'MinimumPurchaseAmount'=>$MinimumPurchaseAmount,
                                'settlementdata'=>$settlementdata,
                                'totalcredit'=>$totalcredit,
                                'getTotalSumLimitDay'=>$getTotalSumLimitDay,
                                'creditscore'=>$creditscore
                            ]);
    }
    public function getConversionAmount($id,$nid)
    {
        $conversion = DB::table('conversions')->where('FromUomID', $id)->where('ToUomID', $nid)->latest()->first();
        $amnt=$conversion->Amount;
        return response()->json(['sid'=>$amnt]);
    }
    public function getAllUoms($itemId)
    {
        $regitems = DB::table('regitems')->where('id', $itemId)->latest()->first();
        $uomid=$regitems->MeasurementId;
        $cnv=uom::find($uomid);
        $defuom=$cnv->Name;
        $conv=DB::select('SELECT t.id,t.FromUomID,w1.Name AS FromUnitName,t.ToUomID,w2.Name AS ToUnitName,t.Amount,t.ActiveStatus FROM conversions AS t JOIN uoms AS w1 on w1.id=t.FromUomID JOIN uoms AS w2 on w2.id=t.ToUomID WHERE t.FromUomID='.$uomid.' AND t.ActiveStatus="Active"');
        return response()->json(['sid'=>$conv,'defuom'=>$defuom,'uomid'=>$uomid]);
    }
    public function saveholdcopy(Request $request)
    {
        $DefaultPrice=null;
        $wholesaleflag=0;
        $customerid=$request->customer;
        $vnumber=$request->voucherNumber;
        $mrcnum=$request->CustomerMRC;
        $vtype='Fiscal-Receipt';
        $paymentype=$request->paymentType;
        $invumber=$request->invoiceNo;
        $idup=$request->id;
        $id=$request->id;
        $storeID=$request->store;
        $commonid=SalesHold::FindorFail($idup);
        $commonVal=$commonid->Common;
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $INVN=null;
        $fsno=null;
        $envoiceno=null;
        $fsvoid=0;
        $itemdata=[];
        if($request->invoiceNoPrefix!='' && $request->invoiceNo!=''){
            $INVN=$request->invoiceNoPrefix.$request->invoiceNo;
        }
        $validator = Validator::make($request->all(), [
       // 'customer' => ['required'],
        'paymentType' => ['required'],
        'voucherType' => ['required'],
        'voucherNumber' => ['required',Rule::unique('sales')->where(function ($query) use($vnumber,$customerid,$mrcnum,$paymentype) {
            return $query->where('VoucherNumber', $vnumber)
            ->where('CustomerMRC', $mrcnum);
        })],
        'invoiceNo' => ['required_if:voucherType,Fiscal-Receipt',Rule::unique('sales')->where(function ($query) use($invumber,$customerid,$mrcnum,$vtype) {
            return $query->where('invoiceNo', $invumber)
            ->where('CustomerMRC', $mrcnum);
        })],
        'date' => ['required','before:now'],
        'store' => ['required'],
    ]);

    $rules=array
            (
                    'row.*.ItemId' => 'required',
                    'row.*.Quantity' => 'required|gt:0|same:row.*.serialNo',
                    'row.*.UnitPrice' => 'required|gt:0',
                    'row.*.BeforeTaxPrice' => 'required|gt:0',
                    'row.*.TaxAmount' => 'required|gt:0',
                    'row.*.TotalPrice' => 'required|gt:0',
                    'row.*.DefaultUOMId' => 'required|gt:0',
                    'row.*.NewUOMId' => 'required|gt:0',
                    'row.*.ConversionAmount' => 'required|gt:0',
                    'row.*.ConvertedQuantity' => 'required|gt:0',
            );
        $getApprovedQuantity=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM salesholddetails AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=trs.ItemId))<trs.Quantity');
    
    foreach($getApprovedQuantity as $row)
    {
            $avaq=$row->ApprovedItems;
    }
    $avaqp = (float)$avaq;
        if($avaqp>=1)
        {
            $getItemLists=DB::select('SELECT DISTINCT regitems.Code,regitems.SKUNumber, regitems.Name,trs.ItemId AS ApprovedItems,trn.ItemId AS AvailableItems,(select (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=trs.ItemId)) FROM transactions WHERE transactions.ItemId=trn.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.') AS AvailableQuantity,trs.Quantity,(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=trs.ItemId) AS PendingQuantity FROM salesholddetails AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.HeaderId='.$id.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-(SELECT COALESCE(SUM(salesitems.Quantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND salesitems.StoreId='.$storeID.' AND salesitems.ItemId=trs.ItemId))<trs.Quantity');
            return Response::json(['valerror' =>  "error",'countedval'=>$avaqp,'countItems'=>$getItemLists]);
        }
        else
        {
            $v2= Validator::make($request->all(), $rules);
            if ($validator->passes()&& $v2->passes() && ($request->row!=null))
            {
                try
                {
                    $cust=customer::findOrFail($customerid);
                    $DefaultPrice=$cust->DefaultPrice;

                    if($request->status=="Cancel"){
                        if($request->voucherType==="Fiscal-Receipt"){
                            $fsvoid=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->latest()->first()->fiscalvoidtype; 
                            if($fsvoid==1){
                                $fsno=$request->voucherNumber;
                            }
                            else if($fsvoid==2){
                                $envoiceno=$request->invoiceNo;
                            }
                            else if($fsvoid==3){
                                $fsno=$request->voucherNumber;
                                $envoiceno=$request->invoiceNo;
                            }
                            else if($fsvoid==0){
                                return Response::json(['voidtypeisnotset' => 200,]);             
                            }
                            }
                            else if($request->voucherType==="Manual-Receipt"){
                                $fsno=$request->voucherNumber;
                                $envoiceno=$request->invoiceNo;
                            }
                    }else{
                        $fsno=$request->voucherNumber;
                        $envoiceno=$request->invoiceNo;
                    }
                        $sale=Sales::Create([
                        'CustomerId' => $request->customer,
                        'type' => $request->saleType,
                        'PaymentType' => $request->paymentType,
                        'VoucherNumber' =>$request->voucherNumber,
                        'VoucherNumber'=>$fsno,
                        'invoiceNo'=>$envoiceno,
                        'VoucherType'=>$request->voucherType,
                        'CreatedDate' => $request->date,
                        'CustomerMRC'=>$request->CustomerMRC,
                        'StoreId' => $request->store,
                        'SubTotal' => $request->subtotali,
                        'Tax' => $request->taxi,
                        'GrandTotal' => $request->grandtotali,
                        'WitholdAmount' => $request->witholdingAmntin,
                        'NetPay' => $request->netpayin,
                        'Vat' => $request->vatAmntin,
                        'DiscountAmount'=>$request->discountamountli,
                        'Common'=>$request->salecounti,
                        'Status' =>$request->status,
                        'VoidReason'=>trim($request->voidReaon)
                        ]);
                        
                        foreach ($request->row as $key => $value){
                        $itemdata[(int)$value['ItemId']] = 
                        [ 
                            'Quantity' =>(int)$value['Quantity'],
                            'UnitPrice'=>(float)$value['UnitPrice'],
                            'Dprice'=>$value['Dprice'],
                            'StoreId'=>$value['StoreId'],
                            'Discount'=>(float)$value['Discount'],
                            'DiscountAmount'=>(float)$value['DiscountAmount'],
                            'BeforeTaxPrice'=>(float)$value['BeforeTaxPrice'],
                            'TaxAmount'=>(float)$value['TaxAmount'],
                            'TotalPrice'=>(float)$value['TotalPrice'],
                            'ConvertedQuantity'=>(float)$value['ConvertedQuantity'],
                            'ConversionAmount'=>(float)$value['ConversionAmount'],
                            'NewUOMId'=>(int)$value['NewUOMId'],
                            'DefaultUOMId'=>(int)$value['DefaultUOMId'],
                            'Common'=>(int)$value['Common'],
                            'TransactionType'=>$value['TransactionType'],
                            'ItemType'=>$value['ItemType'],
                            'serialNumber'=>$value['serialNumber'],
                            'RetailerPrice'=>(int)$value['retailprice'],
                            'Wholeseller'=>(int)$value['wholesaleprice'],
                            'wholesaleflag'=>(int)$value['wholesaleflag'],
                        ];
                    }
                    $sale->items()->sync($itemdata);
                        
                        $storeID=$request->store;
                        $fiscalyr = DB::table('settings')->latest()->first()->FiscalYear;
                        if($DefaultPrice==="Wholeseller")
                        {
                                $getMinimumStockCon=DB::select('SELECT DISTINCT regitems.Name AS Name,trs.ItemId AS ItemId FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                            // $getMinimumStockCon=DB::select('SELECT DISTINCT trs.ItemId AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                                $getMinimumStockConfirmed=DB::select('SELECT COUNT(DISTINCT trs.ItemId) AS ApprovedItems FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                                foreach($getMinimumStockConfirmed as $row)
                                {
                                        $avaq=$row->ApprovedItems;
                                }
                                $avaqp = (float)$avaq;
                                if($avaqp>=1)
                                {
                                    $getItemLists=DB::select('SELECT DISTINCT regitems.Name AS Name,regitems.Code,regitems.SKUNumber,trs.ItemId AS ItemId FROM salesitems AS trs INNER JOIN regitems ON trs.ItemId=regitems.id JOIN transactions AS trn ON (trs.ItemId = trn.ItemId) WHERE trs.Dprice="Ws" AND trs.HeaderId='.$headerid.' AND (SELECT COALESCE((select sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0)) FROM transactions WHERE transactions.ItemId=trs.ItemId AND transactions.StoreId ='.$storeID.' AND transactions.FiscalYear='.$fiscalyr.'),0)-trs.ConvertedQuantity-(SELECT COALESCE(SUM(salesitems.ConvertedQuantity),0) FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE trs.ItemId=salesitems.ItemId AND salesitems.HeaderId!='.$headerid.' AND sales.Status IN("pending..","Checked")))<regitems.MinimumStock');
                                    $deletesales=Sales::where('id',$headerid)->delete();
                                    $deletesalesitems=Salesitem::where('HeaderId',$headerid)->delete();
                                    $wholesaleflag=1;
                                    foreach ($getItemLists as $itemlist)
                                    {
                                        $itemName=$itemlist->Name;
                                    }
                                    $notification=array(
                                                        'message'=>'You Can not Sale in Whole Price the following Items '.$avaqp.' items '.$itemName,
                                                    );
                                    return Response::json(['pendingerrorcopy' => 'error','countedval'=>$avaqp,'countItems'=>$getItemLists,'notification'=>$notification]);
                                }
                                else if($avaqp==0)
                                {
                                    $deletesolditem=DB::select('DELETE FROM salesholddetails WHERE HeaderId='.$idup);
                                    $deletesold=DB::select('DELETE FROM sales_holds WHERE id='.$idup);
                                    if($request->status=="pending.."){
                                        if($request->voucherType==="Fiscal-Receipt"){
                                            if($request->paymentType=="Cash"){
                                                $column='fiscalcashinvoice';
                                            }
                                            else if($request->paymentType=="Credit"){
                                                $column='fiscalcreditinvoice';
                                            }
                                            $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->increment('fsnumber',1,[$column=>DB::raw($column.'+1')]);
                                        }
                                        else if($request->voucherType==="Manual-Receipt"){
                                            if($request->paymentType=="Cash"){
                                                $column='manualcashinvoice';
                                            }
                                            else if($request->paymentType=="Credit"){
                                                $column='manualcreditinvoice';
                                            }
                                            $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                        }
                                    }
                                    else if($request->status=="Cancel"){
                                            
                                            if($request->voucherType==="Fiscal-Receipt"){
                                                $fsvoid=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->latest()->first()->fiscalvoidtype; 
                                                
                                            }
                                                else if($request->voucherType==="Manual-Receipt"){
                                                    $fsno=$request->voucherNumber;
                                                
                                                }
                                            $this->canceldcumentnumber($request->voucherType,$request->paymentType,$fsvoid,$request->store,$request->CustomerMRC);
                                        }
                                    

                                    return Response::json(['copySuccess' =>  'yes']);
                                }
                            }
                            else{
                                $deletesolditem=DB::select('DELETE FROM salesholddetails WHERE HeaderId='.$idup);
                                $deletesold=DB::select('DELETE FROM sales_holds WHERE id='.$idup);
                                if($request->status=="pending.."){
                                    if($request->voucherType==="Fiscal-Receipt"){
                                    if($request->paymentType=="Cash"){
                                        $column='fiscalcashinvoice';
                                    }
                                    else if($request->paymentType=="Credit"){
                                        $column='fiscalcreditinvoice';
                                    }
                                    $storemrcupdate=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->increment('fsnumber',1,[$column=>DB::raw($column.'+1')]);
                                    }
                                    else if($request->voucherType==="Manual-Receipt"){
                                        if($request->paymentType=="Cash"){
                                            $column='manualcashinvoice';
                                        }
                                        else if($request->paymentType=="Credit"){
                                            $column='manualcreditinvoice';
                                        }
                                        $storeupdate=store::where('id',$request->store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
                                    }
                                }
                                    else if($request->status=="Cancel"){
                                            
                                            if($request->voucherType==="Fiscal-Receipt"){
                                                $fsvoid=storemrc::where('store_id',$request->store)->where('mrcNumber',$request->CustomerMRC)->latest()->first()->fiscalvoidtype; 
                                                
                                            }
                                                else if($request->voucherType==="Manual-Receipt"){
                                                    $fsno=$request->voucherNumber;
                                                
                                                }
                                            $this->canceldcumentnumber($request->voucherType,$request->paymentType,$fsvoid,$request->store,$request->CustomerMRC);
                                        }
                                return Response::json(['copySuccess' =>  'yes','fsvoid'=>$fsvoid]);
                            }
                        //}
                }catch(Exception $e){
                    return Response::json(['copydberrors' =>  $e->getMessage()]);
                }
            }
            if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
            if($v2->fails()){
                return Response::json(['errorv2'  => $v2->errors()->all()]);
            }
        }

    }
    function canceldcumentnumber($voucherType,$paymentype,$fsvoid,$store,$CustomerMRC){
        if($voucherType==="Fiscal-Receipt"){
           // dd($voucherType.' '.$paymentype.' '.$fsvoid.' '.$store.' '.$CustomerMRC);
            if($paymentype=="Cash"){
                if($fsvoid==1){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fsnumber',1);
                }
                else if($fsvoid==2){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fiscalcashinvoice');
                }
                else if($fsvoid==3){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fsnumber',1,['fiscalcashinvoice'=>DB::raw("fiscalcashinvoice+1")]);
                }
                
            }
            else if($paymentype=="Credit"){
                if($fsvoid==1){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fsnumber',1);
                }
                else if($fsvoid==2){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fiscalcreditinvoice');
                }
                else if($fsvoid==3){
                    $storemrcupdate=storemrc::where('store_id',$store)->where('mrcNumber',$CustomerMRC)->increment('fsnumber',1,['fiscalcashinvoice'=>DB::raw("fiscalcashinvoice+1")]);
                }
            }
        }
        else if($voucherType==="Manual-Receipt"){
            if($paymentype=="Cash"){
                $column='manualcashinvoice';
                $storeupdate=store::where('id',$store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
            }
            else if($paymentype=="Credit"){
                $column='manualcreditinvoice';
                $storeupdate=store::where('id',$store)->increment('manualnumber',1,[$column=>DB::raw($column.'+1')]);
            }
            
        }
    }
    public function testdata(Request $request )
    {
        $rules = [];
        $result=$request->input('names');
        foreach($result as $key => $value) {
            $rules["names.{$key}"] = 'required';
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->passes()) {
            foreach($result as $key => $value) {
                Testm::create(['Name'=>$value]);
            }
            return response()->json(['success'=>'done ']);
        }
        return response()->json(['error'=>$validator->errors()->all()]);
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

    }
    public function saleitemdelete(Request $request,$id)
    {
        $headerid=$request->hid;
        $delete=DB::table('salesitems')->where('id', $id)->delete();
        $pricing = DB::table('salesitems')->select(DB::raw('ROUND(SUM(BeforeTaxPrice),2) as BeforeTaxPrice,ROUND(SUM(TaxAmount),2) as TaxAmount,ROUND(SUM(TotalPrice),2) as TotalPrice,ROUND(SUM(DiscountAmount),2) as DiscountAmount ,SUM(Discount) as DiscountPercent'))
                    ->where([['HeaderId', $headerid],['TransactionType','Sales']])->get();
                    $updprice=DB::select('update sales set SubTotal=(SELECT ROUND(SUM(BeforeTaxPrice),2) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.'),
                    DiscountAmount=(SELECT ROUND(SUM(DiscountAmount),2) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.'),
                    DiscountPercent=(SELECT SUM(Discount) FROM salesitems WHERE TransactionType="Sales" AND HeaderId='.$headerid.')
                    where id='.$headerid.'');
                    DB::table('sales')->where('id', $headerid)->update(['Tax'=>(DB::raw('ROUND((sales.SubTotal * 15)/100,2)')),'GrandTotal' =>(DB::raw('ROUND(sales.SubTotal + sales.Tax,2)'))]);
                    $getCountItem = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->count();
                    $getItems = Salesitem::where([['HeaderId',$headerid],['TransactionType','Sales']])->get(['ItemId']);
            
    return Response::json(['success' => 'Sale item removed',
                            'Totalcount'=>$getCountItem,
                            'PricingVal'=>$pricing,
                            'getItems'=>$getItems,
                        ]);
    }
    public function saleholditemdelete(Request $request,$id)
    {
        $headerid=$request->hid;
        $deletes=salesHoldDetails::FindorFail($id);
        $deletes->delete();
        $pricing = DB::table('salesholddetails')
        ->select(DB::raw('SUM(BeforeTaxPrice) as BeforeTaxPrice,SUM(TaxAmount) as TaxAmount,SUM(TotalPrice) as TotalPrice,SUM(DiscountAmount) as DiscountAmount,SUM(Discount) as DiscountPercent'))
        ->where('HeaderId', '=', $headerid)
        ->get();
        $updprice=DB::select('update sales_holds set SubTotal=(SELECT SUM(BeforeTaxPrice) FROM salesholddetails WHERE HeaderId='.$headerid.'),
        Tax=(SELECT SUM(TaxAmount) FROM salesholddetails WHERE HeaderId='.$headerid.'),
        GrandTotal=(SELECT SUM(TotalPrice) FROM salesholddetails WHERE HeaderId='.$headerid.'),
        DiscountAmount=(SELECT SUM(DiscountAmount) FROM salesholddetails WHERE HeaderId='.$headerid.'),
        DiscountPercent=(SELECT SUM(Discount) FROM salesholddetails WHERE HeaderId='.$headerid.')
        where id='.$headerid.'');
        $countitem = DB::table('salesholddetails')->where('HeaderId', '=', $headerid)->get();
        $getCountItem = $countitem->count();
        $getItems = salesHoldDetails::where('HeaderId',$headerid)->get(['ItemId']);

       // return Response::json(['success' => 'Item Record Deleted success fully']);
        return Response::json(['success' => 'Item Removed','Totalcount'=>$getCountItem,'PricingVal'=>$pricing,'getItems'=>$getItems]);
    }

    public function saleholddelete($id)
    {
        $deletesolditem=DB::select('DELETE FROM salesholddetails WHERE HeaderId='.$id);
        $delete=SalesHold::FindorFail($id)->delete();
        
        return Response::json(['success' => 'Hold Record Deleted success fully']);
    }
}