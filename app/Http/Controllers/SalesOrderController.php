<?php

namespace App\Http\Controllers;

use App\Models\{SalesOrder,SalesOrderItems,PurchaseOrder,receiving,Purchasevaulation,Pesuplliers,Purchasevaulationdetail,purchaseOrderDetails,actions,uom,setting,Regitem,customer,store,supplierlog,companyinfo,User,rfq};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Response;
use DataTables;
class SalesOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $fiscalyr = DB::table('settings')->latest()->value('FiscalYear');
        $isabove = DB::table('settings')->latest()->value('aboveqtyonhand');
        $cosetype = DB::table('settings')->latest()->value('costType');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $storeSrc = DB::table('storeassignments')
                    ->join('stores', 'storeassignments.StoreId', '=', 'stores.id')
                    ->where('storeassignments.UserId', $userid)
                    ->where('storeassignments.Type', 4)
                    ->where('stores.ActiveStatus', 'Active')
                    ->where('stores.type', 'Shop')
                    ->where('stores.IsDeleted', 1)
                    ->select('storeassignments.StoreId', 'stores.Name as StoreName')
                    ->get();
                    $stores=store::where('id','>',1)->orderby('Name','asc')->get();
                    $data=['Supplier','Customer&Supplier','Person','Customer'];
                    $customer=customer::whereIn('CustomerCategory',$data)->get(['id','Code','Name','TinNumber','PhoneNumber','DefaultPrice','Witholding','VatType']);
                    $item=Regitem::where('id','>',1)->orderby('Code','asc')->get();
                    $uom=uom::orderby('id','desc')->get();
                    $user=User::all();
                    $currentdate = Carbon::today()->toDateString();
        return view('sales.salesOrder', [
                        'fiscalyears'=>$fiscalyears,
                        'stores'=>$stores,
                        'isabove'=>$isabove,
                        'customer'=>$customer,
                        'storeSrc1'=>$storeSrc,
                        'item'=>$item,
                        'uom'=>$uom,
                        'user'=>$user,
                        'todayDate'=>$currentdate,
                        'cosetype'=>$cosetype,
                    ]);
    }
    public function manageasset()
    {
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
        $fiscalyr = DB::table('settings')->latest()->value('FiscalYear');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $storeSrc = DB::table('storeassignments')
                    ->join('stores', 'storeassignments.StoreId', '=', 'stores.id')
                    ->where('storeassignments.UserId', $userid)
                    ->where('storeassignments.Type', 4)
                    ->where('stores.ActiveStatus', 'Active')
                    ->where('stores.type', 'Shop')
                    ->where('stores.IsDeleted', 1)
                    ->select('storeassignments.StoreId', 'stores.Name as StoreName')
                    ->get();
                    $stores=store::where('id','>',1)->orderby('Name','asc')->get();
                    $data=['Supplier','Customer&Supplier','Person','Customer'];
                    $customer=customer::whereIn('CustomerCategory',$data)->get(['id','Code','Name','TinNumber','PhoneNumber']);
                    $item=Regitem::where('id','>',1)->orderby('Code','asc')->get();
                    $uom=uom::orderby('id','desc')->get();
                    $user=User::all();
                    $currentdate = Carbon::today()->toDateString();

        return view('sales.asset',[
                                    'fiscalyears'=>$fiscalyears,
                                    'stores'=>$stores,
                                    'customer'=>$customer,
                                    'storeSrc1'=>$storeSrc,
                                    'item'=>$item,
                                    'uom'=>$uom,
                                    'user'=>$user,
                                    'todayDate'=>$currentdate,
                                    ]);
    }
    function salesorderlist(){
            $soexpired = SalesOrder::where('status', '!=', 8)
            ->where('expiredate', '<', Carbon::today()->toDateString())
            ->update([
                'oldstatus' => DB::raw('status'), // Set oldstatus to the current status
                'status' => 8, // Update status to 8
            ]);
            $po=SalesOrder::join('customers','sales_orders.customer_id','customers.id')
                        ->join('users','sales_orders.user_id','users.id')
                        ->join('stores','sales_orders.store_id','stores.id')
                        ->orderby('sales_orders.id','Desc')
                        ->get(['sales_orders.preparedate','sales_orders.expiredate','sales_orders.preparedate','sales_orders.purchaseorderno','customers.TinNumber as TIN','customers.Name as supllier' ,'sales_orders.preparedate','sales_orders.orderdate','sales_orders.deliverydate',
                            'sales_orders.id', 'sales_orders.reference', 'sales_orders.docno as documentumber', 'sales_orders.netpay','sales_orders.status','stores.Name as station','users.FullName as username'
                    ]);
        return datatables()->of($po)->addIndexColumn()->toJson();
    }

    public function salesgetgoodstorebalance($itemIds, $storeId){
        $userid = Auth()->user()->id;
    // Fetch item details
        //$detailTable=DB::select('select transactions.ItemId,transactions.StoreId, stores.Name as StoreName,regitems.Code as ItemCode,regitems.Name as ItemName,uoms.Name as UOM,categories.Name as Category,CONCAT(SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0))) AS StoreBalance,(SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0))) AS StrBalance,COALESCE((SELECT UserId FROM storeassignments WHERE StoreId=transactions.StoreId and storeassignments.UserId='.$userid.' and Type=6),0) AS UserIds,(SELECT IFNULL(SUM(salesitems.Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT sales.id FROM sales WHERE sales.StoreId=transactions.StoreId AND sales.Status IN("pending..","Checked"))) AS PendingQuantity,(SELECT COALESCE(SUM(transactions.ShipmentQuantity),0) FROM transactions WHERE transactions.IsOnShipment=1 AND transactions.IsVoid=0 AND transactions.StoreId=stores.id AND transactions.ItemId=regitems.id AND transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)) AS QtyOnDelivery from transactions INNER JOIN stores on transactions.StoreId=stores.Id INNER JOIN regitems on transactions.ItemId=regitems.Id INNER JOIN uoms ON regitems.MeasurementId=uoms.Id INNER JOIN categories ON regitems.CategoryId=categories.Id where ItemId='.$itemIds.' and transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) and ((SELECT COALESCE((sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))),0) FROM transactions WHERE StoreId=stores.id AND transactions.ItemId=regitems.id and transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings)))>=0 group by stores.Name,regitems.Code,regitems.Name,uoms.Name,categories.Name,transactions.ItemId,transactions.StoreId order by stores.Name asc');
    // Return the response as JSON
    $detailTable = DB::select('
    WITH TransactionSummary AS (
        SELECT
            StoreId,
            ItemId,
            SUM(COALESCE(StockIn, 0)) - SUM(COALESCE(StockOut, 0)) AS Balance
        FROM
            transactions
        WHERE
            FiscalYear = (SELECT FiscalYear FROM settings)
        GROUP BY
            StoreId, ItemId
    ),
    PendingSales AS (
        SELECT
            si.ItemId,
            s.StoreId,
            SUM(si.Quantity) AS PendingQuantity
        FROM
            salesitems si
        INNER JOIN
            sales s ON si.HeaderId = s.id
        WHERE
            s.Status IN ("pending..", "Checked")
        GROUP BY
            si.ItemId, s.StoreId
    ),
    ShipmentSummary AS (
        SELECT
            StoreId,
            ItemId,
            SUM(ShipmentQuantity) AS QtyOnDelivery
        FROM
            transactions
        WHERE
            IsOnShipment = 1
            AND IsVoid = 0
            AND FiscalYear = (SELECT FiscalYear FROM settings)
        GROUP BY
            StoreId, ItemId
    )
    SELECT
        t.ItemId,
        t.StoreId,
        s.Name AS StoreName,
        r.Code AS ItemCode,
        r.Name AS ItemName,
        u.Name AS UOM,
        c.Name AS Category,
        ts.Balance AS StoreBalance,
        ts.Balance AS StrBalance,
        COALESCE(sa.UserId, 0) AS UserIds,
        COALESCE(ps.PendingQuantity, 0) AS PendingQuantity,
        COALESCE(ss.QtyOnDelivery, 0) AS QtyOnDelivery
    FROM
        transactions t
    INNER JOIN
        stores s ON t.StoreId = s.Id
    INNER JOIN
        regitems r ON t.ItemId = r.Id
    INNER JOIN
        uoms u ON r.MeasurementId = u.Id
    INNER JOIN
        categories c ON r.CategoryId = c.Id
    LEFT JOIN
        TransactionSummary ts ON t.StoreId = ts.StoreId AND t.ItemId = ts.ItemId
    LEFT JOIN
        PendingSales ps ON t.ItemId = ps.ItemId AND t.StoreId = ps.StoreId
    LEFT JOIN
        ShipmentSummary ss ON t.StoreId = ss.StoreId AND t.ItemId = ss.ItemId
    LEFT JOIN
        storeassignments sa ON t.StoreId = sa.StoreId
            AND sa.UserId = ?
            AND sa.Type = 6
    WHERE
        t.ItemId = ?
        AND t.FiscalYear = (SELECT FiscalYear FROM settings)
        AND ts.Balance >= 0
    GROUP BY
        s.Name, r.Code, r.Name, u.Name, c.Name, t.ItemId, t.StoreId
    ORDER BY
        s.Name ASC
', [$userid, $itemIds]);

    return datatables()->of($detailTable)->addIndexColumn()->toJson();
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function salesorderextends(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'extendDays'=>'required|gt:0',
            'extendExpireDate' => 'required|after:now',
        ]);
        if ($validator->passes()) {
            $prmid=$request->proformaextendid;
            $status=SalesOrder::where('id',$prmid)->first()->status;
            $pno=SalesOrder::where('id',$prmid)->first()->docno;
            if($status===8){
                $user=Auth()->user()->FullName;
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $salesorderextend=SalesOrder::where('id',$prmid)->update(['status'=>DB::raw('oldstatus'),'expiredate'=>$request->extendExpireDate]);
                    $salesorder=SalesOrder::where('id',$prmid)->first();
                    $action='Extended';
                    $stat='Extend';
                    $peaction=new actions();
                    $peaction->action=$action;
                    $peaction->status=$stat;
                    $peaction->pagename='salesorders';
                    $peaction->user_id=Auth()->user()->id;
                    $peaction->time=$day;
                    $salesorder->actions()->save($peaction);
                    $actions=$salesorder->getActions();
                        return response()->json([
                            'success' => 'Successfully extended for '.$request->extendDays.' days',
                            'pno' => $pno,
                            'status' => (int)$salesorder->status,
                            'actions' => $actions,
                        ]);
            }
            else{
                return Response::json(['success' => 'This proforma is allready extended']);
            }
        }
        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }
        public function downloadsalesorderattachment($ids)
    {
        $file_name=$pc=SalesOrder::where('id',$ids)->first()->path;
        if (empty($file_name)) {
                return Response::json(['success' => 201
                                    ]);
            } else{
                $file_path = public_path($file_name);
                $fileContent = file_get_contents($file_path);
                return response($fileContent, 200)
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', 'inline; filename="example.pdf"');
            }

    }
    // public function salesgoodsuom($item, $store){
    //         $columnName="id";
    //         $Regitem=DB::select('SELECT regitems.id,regitems.MeasurementId,regitems.Type,regitems.Code,regitems.Name,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.minCost,regitems.Maxcost,averageCost,regitems.WholesellerPrice,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus,regitems.wholeSellerMinAmount,regitems.MinimumStock,regitems.itemGroup FROM regitems INNER JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.id='.$item);
    //         $settingsval = DB::table('settings')->latest()->first();
    //         $fiscalyr=$settingsval->FiscalYear;
    //         $getQuantity=DB::select('SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId='.$store.' and transactions.ItemId='.$item.'');
    //         $getCheckedPending=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS CheckedQuantity FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.ItemId='.$item.'');
    //         $pendinquantityinstore=DB::select('SELECT COALESCE(SUM(salesitems.Quantity),0) AS pendinquantityinstore FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN sales ON salesitems.HeaderId=sales.id WHERE sales.Status IN("pending..","Checked") AND sales.fiscalyear='.$fiscalyr.' AND salesitems.StoreId='.$store.' AND salesitems.ItemId='.$item.'');
    //         $getAllQuantity=DB::select('SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) as AllAvailableQuantity from transactions where transactions.FiscalYear='.$fiscalyr.' and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId='.$item.'');
    //         return response()->json(['Regitem'=>$Regitem,'getQuantity'=>$getQuantity,'getAllQuantity'=>$getAllQuantity,'getCheckedPending'=>$getCheckedPending,'pendinquantityinstore'=>$pendinquantityinstore]);
    // }
    public function salesgoodsuom($item, $store)
{
    // Fetch item details
    $regItem = DB::table('regitems')
        ->join('categories', 'regitems.CategoryId', '=', 'categories.id')
        ->join('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
        ->select(
            'regitems.id',
            'regitems.MeasurementId',
            'regitems.Type',
            'regitems.Code',
            'regitems.Name',
            'uoms.Name as UOM',
            'categories.Name as Category',
            'regitems.RetailerPrice',
            'regitems.minCost',
            'regitems.Maxcost',
            'regitems.averageCost',
            'regitems.WholesellerPrice',
            'regitems.TaxTypeId',
            'regitems.RequireSerialNumber',
            'regitems.RequireExpireDate',
            'regitems.PartNumber',
            'regitems.Description',
            'regitems.SKUNumber',
            'regitems.BarcodeType',
            'regitems.ActiveStatus',
            'regitems.wholeSellerMinAmount',
            'regitems.MinimumStock',
            'regitems.itemGroup'
        )
        ->where('regitems.id', $item)
        ->first();
        $uomid=$regItem->MeasurementId;
    // Fetch fiscal year from settings
        $fiscalYear = DB::table('settings')->latest()->value('FiscalYear');
    // Fetch available quantity in the specified store
        $availableQuantity = DB::table('transactions')
            ->where('FiscalYear', $fiscalYear)
            ->where('StoreId', $store)
            ->where('ItemId', $item)
            ->selectRaw('COALESCE(SUM(COALESCE(StockIn, 0)) - SUM(COALESCE(StockOut, 0)), 0) as AvailableQuantity')
            ->first();

    // Fetch checked and pending quantities for the item
    $checkedPendingQuantity = DB::table('salesitems')
        ->join('regitems', 'salesitems.ItemId', '=', 'regitems.id')
        ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
        ->whereIn('sales.Status', ['pending..', 'Checked'])
        ->where('sales.fiscalyear', $fiscalYear)
        ->where('salesitems.ItemId', $item)
        ->selectRaw('COALESCE(SUM(salesitems.Quantity), 0) as CheckedQuantity')
        ->first();

    // Fetch pending quantity in the specified store
    $pendingQuantityInStore = DB::table('salesitems')
        ->join('regitems', 'salesitems.ItemId', '=', 'regitems.id')
        ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
        ->whereIn('sales.Status', ['pending..', 'Checked'])
        ->where('sales.fiscalyear', $fiscalYear)
        ->where('salesitems.StoreId', $store)
        ->where('salesitems.ItemId', $item)
        ->selectRaw('COALESCE(SUM(salesitems.Quantity), 0) as PendingQuantityInStore')
        ->first();

    // Fetch all available quantities across all active stores
    $allAvailableQuantity = DB::table('transactions')
        ->where('FiscalYear', $fiscalYear)
        ->whereIn('StoreId', function ($query) {
            $query->select('id')
                ->from('stores')
                ->where('ActiveStatus', 'Active');
        })
        ->where('ItemId', $item)
        ->selectRaw('COALESCE(SUM(StockIn),0) - COALESCE(SUM(StockOut),0) as AllAvailableQuantity')
        ->first();

    // Return the response as JSON
    return response()->json([
        'Regitem' => $regItem,
        'uomid'=>$uomid,
        'getQuantity' => $availableQuantity,
        'getAllQuantity' => $allAvailableQuantity,
        'getCheckedPending' => $checkedPendingQuantity,
        'pendinquantityinstore' => $pendingQuantityInStore,
    ]);
}
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'reference' => ['required'],
            'supplier' => ['required'],
            'salesperson' => ['required'],
            'directwarehouse' => ['required'],
            'preparedate' => ['required'],
            'orderdate' => ['required'],
            'deliverydate' => ['required'],
            'directpaymenterm' => ['required'],
            'priceValidity' => ['required', 'numeric', 'gt:0'],
            'expiredate' => ['required'],
        ]);
        $rules2=array(
                        'row.*.itemid' => 'required',
                        'row.*.uom' => 'required',
                        'row.*.qauntity' => 'required',
                        'row.*.unitprice' => 'required',
                    );
        $v2= Validator::make($request->all(), $rules2);

        if($validator->passes() && $v2->passes() ){
                    $isvalid=1;
                    $peaction=new actions();
                    $settingsval = DB::table('settings')->latest()->first();
                    $fiscalyr=$settingsval->FiscalYear;
                    if($request->documentnumber==null){
                        $year=$fiscalyr-2000;
                        $addyear=$year+1;
                        $docPrefix=$settingsval->salesorderprefix;
                        $docNum=$settingsval->salesorderno;
                        $numberPadding=sprintf("%06d", $docNum);
                        $docNumber=$docPrefix.$numberPadding;
                        $docNumber=$docNumber.'/'.$year.'-'.$addyear;
                        $inc=$settingsval->salesorderno+1;
                        $settingUpdate=setting::where('id',1)->update(['salesorderno'=>$inc]);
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
                        if (!empty($request->salesorderid)) {
                            $originalname=$request->filaname;
                            $filePath=$request->filepath;
                        }else{
                            $originalname='';
                            $filePath='';
                        }
                    }
                    $salesorder=SalesOrder::updateOrCreate(['id' =>$request->salesorderid], [
                        'reference'=>$request->reference,
                        'docno'=>$docNumber,
                        'customer_id'=>$request->supplier,
                        'user_id'=>$request->salesperson,
                        'purchaseorderno'=>$request->OrderNo,
                        'store_id'=>$request->directwarehouse,
                        'preparedate'=>$request->preparedate,
                        'orderdate'=>$request->orderdate,
                        'deliverydate'=>$request->deliverydate,
                        'paymenterm'=>$request->directpaymenterm,
                        'istaxable'=>$request->directistaxable,
                        'subtotal'=>$request->directsubtotali,
                        'tax'=>$request->directtaxi,
                        'grandtotal'=>$request->directgrandtotali,
                        'withold'=>$request->directwitholdingAmntin,
                        'vat'=>$request->directvatAmntin,
                        'netpay'=>$request->directnetpayin,
                        'memo'=>$request->memo,
                        'contactperson'=>$request->contactPerson,
                        'address'=>$request->address,
                        'phone'=>$request->phone,
                        'pricevalidity'=>$request->priceValidity,
                        'expiredate'=>$request->expiredate,
                        'name'=>$originalname,
                        'path'=>$filePath,
                    ]);
                    $itemdata=[];
                    foreach ($request->row as $key => $value){
                                $itemdata[(int)$value['itemid']] =
                                [
                                    'uom_id' =>(int)$value['uom'],
                                    'quantity' =>(int)$value['qauntity'],
                                    'unit_price'=>(float)$value['unitprice'],
                                    'total_price'=>(float)$value['total'],
                                    'retail_price'=>(float)$value['RetailerPrice'],
                                    'wholesale_price'=>(float)$value['wholesaleprice'],
                                    'dprice'=>$value['defprice'],
                                    'miqty'=>$value['qauntityonhand'],
                                ];
                            }
                    $salesorder->items()->sync($itemdata);
                        if (empty($request->salesorderid)) {
                            $action='Created';
                            $stat='Draft';
                        } else {
                            $status=SalesOrder::where('id',$request->salesorderid)->first()->status;
                            switch ($status) {
                                case 0:
                                    $action='Edited';
                                    $stat='Draft';
                                    break;
                                    case 1:
                                    $action='Edited';
                                    $stat='Pending';
                                    break;
                                default:
                                    $action='Edited';
                                    $stat='Verify';
                                    break;
                            }
                            $poid=$request->porderid;
                    }
                    $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                    $peaction->action=$action;
                    $peaction->status=$stat;
                    $peaction->pagename='salesorders';
                    $peaction->user_id=Auth()->user()->id;
                    $peaction->time=$day;
                    $salesorder->actions()->save($peaction);
                    return Response::json(['success' => 200]);
            } else{
                    if($validator->fails()){
                        return Response::json(['errors' => $validator->errors()]);
                    }
                    if($v2->fails()){
                            return Response::json(['errorv2' => $v2->errors()->all()]);
                        }
            }
    }
    public function infosalesorderlist($recordid){
        $salesorder=SalesOrder::join('customers','sales_orders.customer_id','customers.id')
                        ->join('users','sales_orders.user_id','users.id')
                        ->join('stores','sales_orders.store_id','stores.id')
                        ->where('sales_orders.id',$recordid)
                        ->get(['customers.TinNumber as TIN','customers.Code','customers.Name as supllier' ,'customers.VatType as vatpercent','customers.Witholding as witholdpercent','sales_orders.*', 'stores.Name as station','users.FullName as username']);
                        $actions=SalesOrder::find($recordid)->getActions();
                        return Response::json(['salesorder' => $salesorder,'actions' => $actions]);
    }
    function salesorderedit($id){
        $salesorder=SalesOrder::join('customers','sales_orders.customer_id','customers.id')
                        ->join('users','sales_orders.user_id','users.id')
                        ->join('stores','sales_orders.store_id','stores.id')
                        ->where('sales_orders.id',$id)
                        ->get(['customers.TinNumber as TIN','customers.Code','customers.Name as supllier' ,'sales_orders.*', 'stores.Name as station','users.FullName as username']);
                        $orderdetails=SalesOrderItems::join('regitems','sales_order_items.regitem_id','regitems.id')
                        ->join('uoms','sales_order_items.uom_id','uoms.id')
                        ->orderby('sales_order_items.regitem_id','ASC')
                        ->where('sales_order_items.sales_order_id',$id)
                        ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                'regitems.Code','regitems.Name','regitems.SKUNumber','sales_order_items.regitem_id as goodid','sales_order_items.id as itemid',
                                'sales_order_items.quantity','sales_order_items.unit_price', 'sales_order_items.total_price as Total',
                                'sales_order_items.dprice','sales_order_items.miqty',
                                'sales_order_items.retail_price','sales_order_items.wholesale_price',
                                'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                ]);
                        return Response::json(['salesorder' => $salesorder,'orderdetails' => $orderdetails]);
    }
    public function salesorderdetails($id){
                $orderdetails=SalesOrderItems::join('regitems','sales_order_items.regitem_id','regitems.id')
                    ->join('uoms','sales_order_items.uom_id','uoms.id')
                    ->orderby('sales_order_items.regitem_id','ASC')
                    ->where('sales_order_items.sales_order_id',$id)
                    ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                            'regitems.Code','regitems.Name','regitems.SKUNumber','sales_order_items.regitem_id as goodid','sales_order_items.id as itemid',
                            'sales_order_items.quantity','sales_order_items.dprice','sales_order_items.unit_price', 'sales_order_items.total_price as Total',
                            'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                            ]);
                        return datatables()->of($orderdetails)->addIndexColumn()->toJson();
    }
    public function salesorderaction($id,$status){
        $action='';
        $stat='';
        $salesOrder = SalesOrder::findOrFail($id);
        $pno = $salesOrder->docno;
        $actionDetails = $this->getActionDetails($status, $salesOrder);
        $action = $actionDetails['action'];
        $stat = $actionDetails['stat'];
        $message = $actionDetails['message'];
        $this->updatePurchaseOrderStatus($salesOrder, $status);
        $this->logAction($salesOrder, $action, $stat);
        $actions=$salesOrder->getActions();
        return response()->json([
            'success' => 200,
            'message' => $message,
            'pno' => $pno,
            'status' => (int)$salesOrder->status,
            'actions' => $actions,
        ]);
}
    private function getActionDetails($status, $salesOrder)
    {
        switch ($status) {
            case 1:
                return [
                    'action' => 'Changed To Pending',
                    'stat' => 'Pending',
                    'message' => 'Successfully changed to pending',
                ];
            case 2:
                return [
                    'action' => 'Verified',
                    'stat' => 'Verify',
                    'message' => 'Successfully changed to verify',
                ];
            case 3:
                return [
                    'action' => 'Approved',
                    'stat' => 'Approve',
                    'message' => 'Successfully changed to Approve',
                ];
                case 4:
                    $status = $salesOrder->status;
                    $salesOrder->update(['oldstatus' => $status]);
                return [
                    'action' => 'Void',
                    'stat' => 'void',
                    'message' => 'Successfully changed to Voided',
                ];
            case 5:
                $oldstatus = $salesOrder->oldstatus;
                $salesOrder->update(['status' => $oldstatus]);
                return [
                    'action' => 'Undo Void',
                    'stat' => 'Undo Void',
                    'message' => 'Successfully undo void',
                ];

            case 6:
                $status = $salesOrder->status;
                    $salesOrder->update(['oldstatus' => $status]);
                return [
                    'action' => 'Rejected',
                    'stat' => 'Reject',
                    'message' => 'Successfully Rejected',
                ];
            case 7:
                $oldstatus = $salesOrder->oldstatus;
                $salesOrder->update(['status' => $oldstatus]);
                return [
                    'action' => 'Undo Reject',
                    'stat' => 'Undo Reject',
                    'message' => 'Successfully Rejected',
                ];
            default:
                return [
                    'action' => '',
                    'stat' => '',
                    'message' => 'Invalid status',
                ];
        }
    }

    private function updatePurchaseOrderStatus($salesOrder, $status)
        {
            switch ($status) {
                case 5:
                case 7:
                    # code...
                    break;
                default:
                    $salesOrder->update(['status' => $status]);
                    break;
            }
        }
        private function logAction($salesOrder, $action, $stat){
            $day = Carbon::now()->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $salesOrder->actions()->create([
                'action' => $action,
                'status' => $stat,
                'pagename' => 'salesorders',
                'user_id' => Auth()->user()->id,
                'time' => $day,
            ]);
}

/**
 * Get actions for the purchase order.
 *
 * @param int $id
 * @return \Illuminate\Database\Eloquent\Collection
 */
private function getActions($id)
{
    return actions::join('users', 'actions.user_id', '=', 'users.id')
        ->where('pageid', $id)
        ->where('actions.pagename', 'salesorders')
        ->orderBy('actions.id', 'DESC')
        ->get(['users.FullName as user', 'actions.action', 'actions.status', 'actions.time', 'actions.reason']);
}
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Http\Response
     */
    public function show(SalesOrder $salesOrder)
    {
        //
    }

public function sovoid(Request $request)
{
    // Validate the request
    $validator = Validator::make($request->all(), [
        'Reason' => ['required'],
    ]);
    if ($validator->fails()) {
        return Response::json(['errors' => $validator->errors()]);
    } else{
        try {
        // Get current date and user information
            $day = Carbon::now()->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $userby = Auth()->user()->FullName;
            $voidby = $userby . ' on ' . $day;
            // Fetch the purchase order and its old status
            $salesOrder = SalesOrder::findOrFail($request->povoidid);
            $oldstatus = $salesOrder->status;
            // Determine action and status based on voidtype
            $actionMap = [
                'Void' => ['action' => 'Void', 'status' => 4, 'prstatus' => 'Void'],
                'Pending' => ['action' => 'Back To pending', 'status' => 1, 'prstatus' => 'Pending'],
                'Draft' => ['action' => 'Back To Draft', 'status' => 0, 'prstatus' => 'Draft'],
                'default' => ['action' => 'Rejected', 'status' => 5, 'prstatus' => 'Rejected'],
            ];
            $actionData = $actionMap[$request->voidtype] ?? $actionMap['default'];
            $ac = $actionData['action'];
            $status = $actionData['status'];
            $prstatus = $actionData['prstatus'];
            // Update or create the purchase order
            $salesOrder->update([
                'status' => $status,
                'oldstatus' => $oldstatus,
            ]);
            // Save the action
            $pevaction = new actions([
                'action' => $ac,
                'status' => $prstatus,
                'user_id' => Auth()->user()->id,
                'pagename' => 'salesorders',
                'time' => $day,
                'reason' => $request->Reason,
            ]);
            $salesOrder->actions()->save($pevaction);
            $actions=$salesOrder->getActions();
            return Response::json([
                'success' => 200,
                'actions' => $actions,
            ]);
        } catch (\Throwable $th) {
            return Response::json(['dberrors' => $th->getMessage()]);
        }
    }
}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Http\Response
     */
    public function edit(SalesOrder $salesOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SalesOrder $salesOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(SalesOrder $salesOrder)
    {
        //
    }
}
