<?php

namespace App\Http\Controllers;
use App\Models\{Creditnote,CreditNoteDetail,actions,uom,setting,Regitem,customer,store,supplierlog,companyinfo,User,Sales,storeassignment};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Response;
use DataTables;
class CreditnoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $fiscalyr = DB::table('settings')->latest()->value('FiscalYear');
        $isabove = DB::table('settings')->latest()->value('aboveqtyonhand');
        $cosetype = DB::table('settings')->latest()->value('costType');
        $taxallow=DB::table('settings')->latest()->value('tax_allow_credit_note');
        $taxdefault=DB::table('settings')->latest()->value('taxabledefault');
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $user=Auth()->user()->FullName;
        $userid=Auth()->user()->id;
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
            return view('sales.creditnote', [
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
                            'taxallow'=>$taxallow,
                            'taxdefault'=>$taxdefault,
                        ]);
    }
    public function getitemdetails($item){
            $itemdetails=Regitem::join('uoms','regitems.MeasurementId','uoms.id')
            ->join('categories','regitems.CategoryId','categories.id')
            ->where('regitems.id',$item)
            ->get(['regitems.Code','regitems.Name','regitems.SKUNumber','regitems.RetailerPrice','regitems.WholesellerPrice','regitems.wholeSellerMinAmount',
            'regitems.wholeSellerMaxAmount','regitems.MaxCost','uoms.Name as uomname','categories.Name as categoryname']);
            return Response::json([
                    'success' => 200,
                    'message' => 'Item details retrieved successfully',
                    'itemdetails' => $itemdetails,
            ]);
        }
public function creditnotesalesgoodsuom($item, $store) {
    $userid = Auth()->user()->id;
    // Get authorized stores for the user
    $storeSrc = DB::table('storeassignments')
                ->join('stores', 'storeassignments.StoreId', '=', 'stores.id')
                ->where('storeassignments.UserId', $userid)
                ->where('storeassignments.Type', 6)
                ->where('stores.ActiveStatus', 'Active')
                ->where('stores.type', 'Shop')
                ->where('stores.IsDeleted', 1)
                ->pluck('storeassignments.StoreId')
                ->toArray();
    // Check if requested store is authorized
    $storeAuthorized = in_array($store, $storeSrc);
    // Get item details
    $regItem = DB::table('regitems')
        ->join('categories', 'regitems.CategoryId', '=', 'categories.id')
        ->join('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
        ->select('regitems.*', 'uoms.Name as UOM', 'categories.Name as Category')
        ->where('regitems.id', $item)
        ->first();
    if (!$regItem) {
        return response()->json([
            'error' => 'Item not found'
        ], 404);
    }
    $uomid = $regItem->MeasurementId;
    $fiscalYear = DB::table('settings')->latest()->value('FiscalYear');
    // Initialize default quantity objects
    $emptyQuantity = (object)['CheckedQuantity' => 0];
    $emptyStoreQuantity = (object)['AvailableQuantity' => 0];
    $emptyPendingStoreQuantity = (object)['PendingQuantityInStore' => 0];
    $emptyAllQuantity = (object)['AllAvailableQuantity' => 0];
    // Only calculate quantities if store is authorized
    if ($storeAuthorized) {
        $checkedPendingQuantity = DB::table('salesitems')
            ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
            ->whereIn('sales.Status', ['pending..', 'Checked'])
            ->where('sales.fiscalyear', $fiscalYear)
            ->where('salesitems.ItemId', $item)
            ->selectRaw('COALESCE(SUM(salesitems.Quantity), 0) as CheckedQuantity')
            ->first() ?? $emptyQuantity;

        $availableQuantityinstore = DB::table('transactions')
            ->where('FiscalYear', $fiscalYear)
            ->where('StoreId', $store)
            ->where('ItemId', $item)
            ->selectRaw('COALESCE(SUM(COALESCE(StockIn, 0)) - SUM(COALESCE(StockOut, 0)), 0) as AvailableQuantity')
            ->first() ?? $emptyStoreQuantity;

        $pendingQuantityInStore = DB::table('salesitems')
            ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
            ->whereIn('sales.Status', ['pending..', 'Checked'])
            ->where('sales.fiscalyear', $fiscalYear)
            ->where('salesitems.StoreId', $store)
            ->where('salesitems.ItemId', $item)
            ->selectRaw('COALESCE(SUM(salesitems.Quantity), 0) as PendingQuantityInStore')
            ->first() ?? $emptyPendingStoreQuantity;

        $allAvailableQuantity = DB::table('transactions')
            ->where('FiscalYear', $fiscalYear)
            ->whereIn('StoreId', function ($query) {
                $query->select('id')
                    ->from('stores')
                    ->where('ActiveStatus', 'Active');
            })
            ->where('ItemId', $item)
            ->selectRaw('COALESCE(SUM(StockIn),0) - COALESCE(SUM(StockOut),0) as AllAvailableQuantity')
            ->first() ?? $emptyAllQuantity;
    } else {
        // Return zeros if store is not authorized
        $checkedPendingQuantity = $emptyQuantity;
        $availableQuantityinstore = $emptyStoreQuantity;
        $pendingQuantityInStore = $emptyPendingStoreQuantity;
        $allAvailableQuantity = $emptyAllQuantity;
    }

    return response()->json([
        'storeSrc' => $storeSrc,
        'Regitem' => $regItem,
        'uomid' => $uomid,
        'getAllQuantity' => $allAvailableQuantity,
        'getCheckedPending' => $checkedPendingQuantity,
        'getQuantityinstore' => $availableQuantityinstore,
        'pendinquantityinstore' => $pendingQuantityInStore,
        'storeAuthorized' => $storeAuthorized // Added for debugging
    ]);
}
    public function creditnoteattachment($id){
        $customercode=Creditnote::where('id',$id)->first()->customer_id;
        $customer=customer::find($customercode);
        $customername=customer::where('id',$customercode)->first()->Name;
        $settingsval = DB::table('settings')->latest()->first();
        $totalprice=Creditnote::find($id);
        $itemlist=CreditNoteDetail::join('regitems','credit_note_details.regitem_id','regitems.id')
                        ->join('uoms','credit_note_details.uom_id','uoms.id')
                        ->where('credit_note_details.creditnote_id',$id)
                        ->get([DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                'regitems.Code','regitems.Name','regitems.SKUNumber','credit_note_details.regitem_id as goodid','credit_note_details.id as itemid',
                                'credit_note_details.quantity','credit_note_details.unit_price', 'credit_note_details.total_price as Total',
                                'credit_note_details.dprice','credit_note_details.miqty',
                                'credit_note_details.retail_price','credit_note_details.wholesale_price',
                                'uoms.Name as uomname','uoms.id as uomid']);
        $due_date=Carbon::now();
        $count=0;
        $compInfo=companyinfo::find(1);
        $watermark='Purchase Order';
        $updated_at = Carbon::createFromFormat('Y-m-d H:i:s', $totalprice->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        // First, get all action user IDs in a single query
            $actions = actions::where('pageid', $id)
                ->where('pagename', 'creditnotes')
                ->whereIn('action', ['Approved', 'Verified', 'Created'])
                ->latest()
                ->get()
                ->groupBy('action');
            // Then get all needed user data in one query
            $userIds = collect([
                $actions->get('Approved')?->first()?->user_id,
                $actions->get('Verified')?->first()?->user_id,
                $actions->get('Created')?->first()?->user_id
            ])->filter()->unique();
            $users = User::whereIn('id', $userIds)->pluck('FullName', 'id');
            // Assign values with null checks
            $approvedby = $users->get($actions->get('Approved')?->first()?->user_id) ?? 'N/A';
            $verifiedby = $users->get($actions->get('Verified')?->first()?->user_id) ?? 'N/A';
            $createdby = $users->get($actions->get('Created')?->first()?->user_id) ?? 'N/A';

        $amountinword=$this->convert_number_to_words($totalprice->subtotal);
        $data=[
                'totalprice'=>$totalprice,
                'count'=>$count,
                'due_date'=>$due_date,
                'compInfo'=>$compInfo,
                'customername'=>$customername,
                'customer'=>$customer,
                'settingsval'=>$settingsval,
                'itemlist'=>$itemlist,
                'actions'=>$actions,
                'updated_at'=>$updated_at,
                'approvedby'=>$approvedby,
                'verifiedby'=>$verifiedby,
                'createdby'=>$createdby,
                'amountinword'=>$amountinword,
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
            $html=\View::make('sales.creditnoteattachment')->with($data);
            $html=$html->render();
            $mpdf->SetProtection(array('print'));
            $mpdf->SetTitle("Credit Note Attachment");
            $mpdf->SetAuthor("Designed By RAK Computer Technology");
            $mpdf->SetWatermarkText($watermark);
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->showWatermarkText = true;
            $mpdf->WriteHTML($html);
            $mpdf->Output('creditnoteattachment.pdf','I');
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

        public function getstorebalancedynamic(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'item_ids' => 'required|array',
        'item_ids.*' => 'integer',
        'warehouse_id' => 'required|integer|exists:stores,id'
    ]);
    // Cast item IDs to integers and remove duplicates
    $itemIds = array_unique(array_map('intval', $validated['item_ids']));
    $storeId = (int)$validated['warehouse_id'];
    // Fetch item details (using first() since we're querying multiple items)
    $itemDetails = DB::table('regitems')
        ->join('categories', 'regitems.CategoryId', '=', 'categories.id')
        ->join('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
        ->select([
            'regitems.id',
            'regitems.MeasurementId',
            'regitems.Name',
            'uoms.Name as UOM',
            'categories.Name as Category'
        ])
        ->whereIn('regitems.id', $itemIds)
        ->get(); // Changed from first() to get() since we have multiple items
    if ($itemDetails->isEmpty()) {
        return response()->json([
            'success' => 404,
            'message' => 'No items found with the provided IDs'
        ], 404);
    }
    // Fetch fiscal year from settings
    $fiscalYear = DB::table('settings')->latest()->value('FiscalYear');
    // Single query for all stock calculations
    $stockData = DB::transaction(function () use ($itemIds, $storeId, $fiscalYear) {
        // Available quantity in specified store
        $availableQuantity = DB::table('transactions')
            ->where('FiscalYear', $fiscalYear)
            ->where('StoreId', $storeId)
            ->whereIn('ItemId', $itemIds)
            ->selectRaw('ItemId, COALESCE(SUM(StockIn), 0) - COALESCE(SUM(StockOut), 0) as AvailableQuantity')
            ->groupBy('ItemId')
            ->get()
            ->keyBy('ItemId');

        // Checked and pending quantities
        $checkedPendingQuantity = DB::table('salesitems')
            ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
            ->whereIn('sales.Status', ['pending..', 'Checked'])
            ->where('sales.fiscalyear', $fiscalYear)
            ->whereIn('salesitems.ItemId', $itemIds)
            ->selectRaw('salesitems.ItemId, COALESCE(SUM(salesitems.Quantity), 0) as CheckedQuantity')
            ->groupBy('salesitems.ItemId')
            ->get()
            ->keyBy('ItemId');

        // Pending quantity in specified store
        $pendingQuantityInStore = DB::table('salesitems')
            ->join('sales', 'salesitems.HeaderId', '=', 'sales.id')
            ->whereIn('sales.Status', ['pending..', 'Checked'])
            ->where('sales.fiscalyear', $fiscalYear)
            ->where('salesitems.StoreId', $storeId)
            ->whereIn('salesitems.ItemId', $itemIds)
            ->selectRaw('salesitems.ItemId, COALESCE(SUM(salesitems.Quantity), 0) as PendingQuantityInStore')
            ->groupBy('salesitems.ItemId')
            ->get()
            ->keyBy('ItemId');

        // All available quantities across active stores
        $allAvailableQuantity = DB::table('transactions')
            ->where('FiscalYear', $fiscalYear)
            ->whereIn('StoreId', function ($query) {
                $query->select('id')
                    ->from('stores')
                    ->where('ActiveStatus', 'Active');
            })
            ->whereIn('ItemId', $itemIds)
            ->selectRaw('ItemId, COALESCE(SUM(StockIn), 0) - COALESCE(SUM(StockOut), 0) as AllAvailableQuantity')
            ->groupBy('ItemId')
            ->get()
            ->keyBy('ItemId');

        return [
            'available' => $availableQuantity,
            'checked_pending' => $checkedPendingQuantity,
            'pending_in_store' => $pendingQuantityInStore,
            'all_available' => $allAvailableQuantity
        ];
    });
    // Format response for multiple items
    $responseItems = $itemDetails->map(function ($item) use ($stockData) {

        $availableQty = $stockData['available'][$item->id]->AvailableQuantity ?? 0;
        $pendingQty = $stockData['pending_in_store'][$item->id]->PendingQuantityInStore ?? 0;
        $qtyOnHand = max(0, $availableQty - $pendingQty); // Ensure not negative
        return [
            'item_id' => $item->id,
            'details' => $item,
            'all_available_quantity' => $stockData['all_available'][$item->id]->AllAvailableQuantity ?? 0,
            'checked_pending_quantity' => $stockData['checked_pending'][$item->id]->CheckedQuantity ?? 0,
            'available_quantity_in_store' => $stockData['available'][$item->id]->AvailableQuantity ?? 0,
            'pending_quantity_in_store' => $stockData['pending_in_store'][$item->id]->PendingQuantityInStore ?? 0,
            'qty_on_hand' => $qtyOnHand,
            'is_available' => $qtyOnHand > 0
        ];
    });

    return response()->json([
        'success' => 200,
        'message' => 'Item details retrieved successfully',
        'data' => $responseItems
    ]);
}
    public function creditornotesalesgetgoodstorebalance($itemIds, $storeId){
        $userid = Auth()->user()->id;
        $storeid=storeassignment::where('UserId',$userid)->where('Type',6)->get(['StoreId']);
        $itemdata=Regitem::where('id',$itemIds)->get(['Code','Name','SKUNumber']);
        $detailTable = DB::select('WITH TransactionSummary AS (SELECT StoreId,ItemId,SUM(COALESCE(StockIn, 0)) - SUM(COALESCE(StockOut, 0)) AS Balance
                FROM transactions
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
    function creditnotelist(){
            $creditnote=Creditnote::join('customers','creditnotes.customer_id','customers.id')
                        ->join('stores','creditnotes.store_id','stores.id')
                        ->orderby('creditnotes.id','Desc')
                        ->get(['creditnotes.preparedate','creditnotes.expiredate','customers.TinNumber as TIN',
                        'customers.Name as supllier' , 'creditnotes.id',
                        'creditnotes.reference', 'creditnotes.docno as documentumber',
                        'creditnotes.netpay','creditnotes.status','stores.Name as station',
                    ]);
            return datatables()->of($creditnote)->addIndexColumn()->toJson();
    }
    function creditorslist(){
        $creditnote = Creditnote::join('customers', 'creditnotes.customer_id', 'customers.id')
            ->where('creditnotes.status', 3)
            ->orderBy('creditnotes.id', 'Desc')
            ->groupBy('customers.id') // Group by customer ID
            ->get([
                'customers.id',
                'customers.Code as customerCode',
                'customers.TinNumber as TIN',
                'customers.Name as supplier',
                'creditnotes.preparedate',
                'creditnotes.expiredate',
                DB::raw('SUM(creditnotes.netpay) as total_netpay'), // Sum netpay per customer
            ]);
        return datatables()->of($creditnote)->addIndexColumn()->toJson();
    }
    function creditnoteedit($id){
        $salesorder=Creditnote::join('customers','creditnotes.customer_id','customers.id')
                        ->join('stores','creditnotes.store_id','stores.id')
                        ->where('creditnotes.id',$id)
                        ->get(['customers.TinNumber as TIN','customers.Code','customers.Name as supllier' ,'creditnotes.*', 'stores.Name as station']);
                        $orderdetails=CreditNoteDetail::join('regitems','credit_note_details.regitem_id','regitems.id')
                        ->join('uoms','credit_note_details.uom_id','uoms.id')
                        ->orderby('credit_note_details.regitem_id','ASC')
                        ->where('credit_note_details.creditnote_id',$id)
                        ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                                'regitems.Code','regitems.Name','regitems.SKUNumber','credit_note_details.regitem_id as goodid','credit_note_details.id as itemid',
                                'credit_note_details.quantity','credit_note_details.unit_price', 'credit_note_details.total_price as Total',
                                'credit_note_details.dprice','credit_note_details.miqty',
                                'credit_note_details.retail_price','credit_note_details.wholesale_price',
                                'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                                ]);
                        return Response::json(['salesorder' => $salesorder,'orderdetails' => $orderdetails]);
    }

    public function creditnotevoid(Request $request)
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
            $creditNote = Creditnote::findOrFail($request->povoidid);
            $oldstatus = $creditNote->status;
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
            $creditNote->update([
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
            $creditNote->actions()->save($pevaction);
            $actions=$creditNote->getActions();
            return Response::json([
                'success' => 200,
                'actions' => $actions,
            ]);
        } catch (\Throwable $th) {
            return Response::json(['dberrors' => $th->getMessage()]);
        }
    }
}
    public function creditnotederaction($id,$status){
        $action='';
        $stat='';
        $CreditNote = Creditnote::findOrFail($id);
        $pno = $CreditNote->docno;
        $actionDetails = $this->getActionDetails($status, $CreditNote);
        $action = $actionDetails['action'];
        $stat = $actionDetails['stat'];
        $message = $actionDetails['message'];
        $this->updatePurchaseOrderStatus($CreditNote, $status);
        $this->sslogAction($CreditNote, $action, $stat);
        $actions=$CreditNote->getActions();
        return response()->json([
            'success' => 200,
            'message' => $message,
            'pno' => $pno,
            'status' => (int)$CreditNote->status,
            'actions' => $actions,
        ]);
}
    private function getActionDetails($status, $CreditNote)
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
                    $status = $CreditNote->status;
                    $CreditNote->update(['oldstatus' => $status]);
                return [
                    'action' => 'Void',
                    'stat' => 'void',
                    'message' => 'Successfully changed to Voided',
                ];
            case 5:
                $oldstatus = $CreditNote->oldstatus;
                $CreditNote->update(['status' => $oldstatus]);
                return [
                    'action' => 'Undo Void',
                    'stat' => 'Undo Void',
                    'message' => 'Successfully undo void',
                ];

            case 6:
                $status = $CreditNote->status;
                    $CreditNote->update(['oldstatus' => $status]);
                return [
                    'action' => 'Rejected',
                    'stat' => 'Reject',
                    'message' => 'Successfully Rejected',
                ];
            case 7:
                $oldstatus = $CreditNote->oldstatus;
                $CreditNote->update(['status' => $oldstatus]);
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

    private function updatePurchaseOrderStatus($CreditNote, $status)
        {
            switch ($status) {
                case 5:
                case 7:
                    # code...
                    break;
                default:
                    $CreditNote->update(['status' => $status]);
                    break;
            }
        }

        private function sslogAction($CreditNote, $action, $stat){
            $day = Carbon::now()->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $CreditNote->actions()->create([
                'action' => $action,
                'status' => $stat,
                'pagename' => 'creditnotes',
                'user_id' => Auth()->user()->id,
                'time' => $day,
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
        $validated = $this->validateRequest($request);
        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()]);
        }
        return DB::transaction(function () use ($request) {
            $docNumber = $this->generateDocumentNumber($request);
            [$fileName, $filePath] = $this->processDocument($request);
            $creditNote = $this->updateOrCreateCreditNote($request, $docNumber, $fileName, $filePath);
            $this->syncItems($creditNote, $request->row);
            $this->logAction($creditNote, empty($request->salesorderid));
            return response()->json(['success' => true, 'id' => $creditNote->id]);
        });
    }
    protected function validateRequest(Request $request)
    {
        return Validator::make($request->all(), [
            'reference' => 'required|string|max:255',
            'supplier' => 'required|integer|exists:customers,id',
            'directwarehouse' => 'required|integer|exists:stores,id',
            'preparedate' => 'required|date',
            'priceValidity' => 'required|numeric|gt:0',
            'expiredate' => 'required|date|after_or_equal:preparedate',
            'row.*.itemid' => 'required|integer|exists:regitems,id',
            'row.*.uom' => 'required|integer|exists:uoms,id',
            'row.*.qauntity' => 'required|numeric|gt:0',
            'row.*.unitprice' => 'required|numeric|gte:0',
            'pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);
    }
    protected function generateDocumentNumber(Request $request): string
    {
        if ($request->filled('documentnumber')) {
            return $request->documentnumber;
        }
        $settings = Setting::firstOrFail();
        $year = $settings->FiscalYear - 2000;
        Setting::where('id', 1)->increment('creditnoteno');
        return sprintf(
            '%s%06d/%d-%d',
            $settings->creditnoteprefix,
            $settings->creditnoteno,
            $year,
            $year + 1
        );
    }

protected function processDocument(Request $request): array
{
    // Initialize return values
    $fileName = null;
    $relativePath = null;
    $publicUrl = null;
    // Handle existing credit note (edit scenario)
    if ($request->filled('salesorderid')) {
        $existingNote = Creditnote::find($request->salesorderid);
        $existingFilePath = $existingNote->path ?? null;
        $existingFileName = $existingNote->name ?? null;
        // Case 1: Explicit file removal (filepath = null in request)
        if ($request->filepath === null && $existingFilePath) {
            $fullPath = public_path($existingFilePath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
            return [null, null, null]; // Indicate file removal
        }
        // Case 2: No new file uploaded - keep existing file
        if (!$request->hasFile('pdf')) {
            return [
                $existingFileName,
                $existingFilePath,
                $existingFilePath ? asset($existingFilePath) : null
            ];
        }
    }
    // Case 3: Handle new file upload (either create or update)
    if ($request->hasFile('pdf')) {
        $file = $request->file('pdf');
        // Generate safe filename
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileName = time().'_'.Str::slug($originalName).'.'.$extension;
        // Define upload directory
        $uploadPath = public_path('uploads/credit-notes');
        try {
            // Ensure directory exists
            File::ensureDirectoryExists($uploadPath);
            // Delete old file if exists (for updates)
            if (isset($existingFilePath) && $existingFilePath) {
                $oldPath = public_path($existingFilePath);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            // Store new file
            $file->move($uploadPath, $fileName);
            // Set return values
            $relativePath = 'uploads/credit-notes/'.$fileName;
            $publicUrl = asset($relativePath);
        } catch (\Exception $e) {
            Log::error('Document upload failed: '.$e->getMessage());
            throw new \RuntimeException('Failed to process document upload');
        }
    }
    return [$fileName, $relativePath, $publicUrl];
}
    protected function updateOrCreateCreditNote(
        Request $request,
        string $docNumber,
        ?string $fileName,
        ?string $filePath
    ): Creditnote {
        return Creditnote::updateOrCreate(
            ['id' => $request->salesorderid],
            [
                'reference' => $request->reference,
                'docno' => $docNumber,
                'customer_id' => $request->supplier,
                'store_id' => $request->directwarehouse,
                'preparedate' => $request->preparedate,
                'istaxable' => $request->directistaxable ?? false,
                'subtotal' => (float)$request->directsubtotali,
                'tax' => (float)$request->directtaxi,
                'grandtotal' => (float)$request->directgrandtotali,
                'withold' => (float)$request->directwitholdingAmntin,
                'vat' => (float)$request->directvatAmntin,
                'netpay' => (float)$request->directnetpayin,
                'memo' => $request->memo,
                'contactperson' => $request->contactPerson,
                'address' => $request->address,
                'phone' => $request->phone,
                'name' => $fileName,
                'path' => $filePath,
                'pricevalidity' => (int)$request->priceValidity,
                'expiredate' => $request->expiredate,
            ]
        );
    }
    protected function syncItems(Creditnote $creditNote, array $items): void
    {
        $creditNote->items()->sync(
            collect($items)->mapWithKeys(fn ($item) => [
                (int)$item['itemid'] => [
                    'uom_id' => (int)$item['uom'],
                    'quantity' => (float)$item['qauntity'],
                    'unit_price' => (float)$item['unitprice'],
                    'total_price' => (float)$item['total'],
                    'retail_price' => (float)$item['RetailerPrice'],
                    'wholesale_price' => (float)$item['wholesaleprice'],
                    'dprice' => $item['defprice'],
                    'miqty' => (float)($item['qauntityonhand'] ?? 0),
                ]
            ])
        );
    }
    protected function logAction(Creditnote $creditNote, bool $isNew): void
    {
        $status = $isNew ? 'Draft' : match($creditNote->status) {
            0 => 'Draft',
            1 => 'Pending',
            default => 'Verify'
        };
        actions::create([
            'action' => $isNew ? 'Created' : 'Edited',
            'status' => $status,
            'pageid' => $creditNote->id,
            'pagename' =>'creditnotes',
            'user_id' => auth()->id(),
            'time' => now()->timezone('Africa/Addis_Ababa')->format('Y-m-d @ g:i:s A'),
        ]);
    }
        public function downloadcreditnoteattachment($ids)
    {
        $file_name=$pc=Creditnote::where('id',$ids)->first()->path;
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
    public function infocreditnotelist($recordid,$source){
        $totalcredsales=0.00;
        $totalcreditnote=0.00;

        switch ($source) {
            case 'creditnotes':
            case 'creditnotesfromcustomers':
                $salesorder=Creditnote::join('customers','creditnotes.customer_id','customers.id')
                        ->join('stores','creditnotes.store_id','stores.id')
                        ->where('creditnotes.id',$recordid)
                        ->get(['customers.TinNumber as TIN','customers.Code','customers.Name as supllier' ,'customers.VatType as vatpercent','customers.Witholding as witholdpercent','creditnotes.*', 'stores.Name as station']);
                        $actions=Creditnote::find($recordid)->getActions();
                break;
            default:
                    $salesorder=customer::where('id',$recordid)->get(['id','Code','Name','TinNumber','PhoneNumber','DefaultPrice','Witholding','VatType']);
                    $totalcredsales=Sales::where([['CustomerId',$recordid],['PaymentType','Credit']])->sum('SubTotal');
                    $totalcreditnote=Creditnote::where('customer_id',$recordid)->sum('netpay');
                    $actions='';
            break;
        }
        $outstanding=$totalcreditnote-$totalcredsales;
                        return Response::json([
                            'salesorder' => $salesorder,
                            'totalcreditnote' => number_format($totalcreditnote,2),
                            'totalcredsales' => number_format($totalcredsales,2),
                            'outstanding' => number_format($outstanding,2),
                            'actions' => $actions]);
    }
    public function creditnotedetails($id,$source){
        switch ($source) {
            case 'creditnotes':
            case 'creditnotesfromcustomers':
                $creditdetails=CreditNoteDetail::join('regitems','credit_note_details.regitem_id','regitems.id')
                    ->join('uoms','credit_note_details.uom_id','uoms.id')
                    ->orderby('credit_note_details.regitem_id','ASC')
                    ->where('credit_note_details.creditnote_id',$id)
                    ->get([ DB::raw('CONCAT(regitems.Code," ", regitems.Name," ",regitems.SKUNumber) AS item'),
                            'regitems.Code','regitems.Name','regitems.SKUNumber','credit_note_details.regitem_id as goodid','credit_note_details.id as itemid',
                            'credit_note_details.quantity','credit_note_details.dprice','credit_note_details.unit_price', 'credit_note_details.total_price as Total',
                            'uoms.Name as uomname','uoms.id as uomid','uoms.uomamount'
                            ]);
                break;
            default:
                    $creditdetails=Creditnote::join('customers','creditnotes.customer_id','customers.id')
                        ->join('stores','creditnotes.store_id','stores.id')
                        ->orderby('creditnotes.store_id','Desc')
                        ->where([['customers.id',$id],['creditnotes.status',3]])
                        ->get(['creditnotes.preparedate','creditnotes.expiredate','customers.TinNumber as TIN',
                        'customers.Name as supllier' , 'creditnotes.id',
                        'creditnotes.reference', 'creditnotes.docno as documentumber', 'creditnotes.subtotal','creditnotes.tax','creditnotes.vat','creditnotes.withold','creditnotes.grandtotal',
                        'creditnotes.netpay','creditnotes.status','stores.Name as station',
                    ]);
                     // Group the results by station name
                break;
        }
        return datatables()->of($creditdetails)->addIndexColumn()->toJson();
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Creditnote  $creditnote
     * @return \Illuminate\Http\Response
     */
    public function show(Creditnote $creditnote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Creditnote  $creditnote
     * @return \Illuminate\Http\Response
     */
    public function edit(Creditnote $creditnote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Creditnote  $creditnote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Creditnote $creditnote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Creditnote  $creditnote
     * @return \Illuminate\Http\Response
     */
    public function destroy(Creditnote $creditnote)
    {
        //
    }
}