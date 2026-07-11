<?php

namespace App\Http\Controllers;

use PDF;
use Image;
use Picqer;
use Barcode;
//use App\Models\barcode;
use App\Models\{
          Regitem,User,Sales,itemimage,Itemlog,setting,
          Category,Salesitem,companyinfo,transaction,
          beginingdetail,receivingdetail,item_type,
          compatible_items,item_suppliers,actions
        };
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Nexmo\Laravel\Facade\Nexmo;
use Illuminate\Support\Collection;
//use Response;
use Illuminate\Support\Facades\DB;
use LaravelDaily\Invoices\Invoice;
use Spatie\Permission\Models\Role;
Use Exception;
use Illuminate\Pagination\Paginator;
use App\CustomClass\barcode_generator;
use App\Notifications\itemNotification;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Response;
use LaravelDaily\Invoices\Classes\Buyer;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;
use App\Notifications\RealTimeNotification;
use Illuminate\Support\Facades\Notification;
use LaravelDaily\Invoices\Classes\InvoiceItem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ItemController extends Controller
{

    const CACHE_KEY = 'products_all';
    const CACHE_TTL = 3600; // 1 hour

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request){
        $setings = DB::table('settings')->latest()->first();
        $category = DB::select('select * from categories where ActiveStatus="Active" and IsDeleted=1 order by Name asc');
        $uom = DB::select('select * from uoms where ActiveStatus="Active" and IsDeleted=1 order by Name asc');
        $taxtypes = DB::select('SELECT * FROM taxtype');
        $itemtypes = DB::select('SELECT * FROM item_types WHERE item_types.status="Active" ORDER BY item_types.type ASC');
        $supplier_data = DB::select('SELECT customers.id,CONCAT_WS(", ", NULLIF(customers.Code, ""), NULLIF(customers.Name, ""), NULLIF(customers.TinNumber, "")) AS customer FROM customers WHERE customers.CustomerCategory IN("Supplier","Customer&Supplier") AND customers.ActiveStatus="Active" ORDER BY customers.Name ASC');
        $item_data = DB::select('SELECT regitems.id,regitems.Name,regitems.Type FROM regitems WHERE regitems.ActiveStatus="Active" ORDER BY regitems.Name DESC LIMIT 1000');
        $doc_type_data = DB::select('SELECT * FROM lookuprefs WHERE lookuprefs.Type=90 AND lookuprefs.Status=1 ORDER BY lookuprefs.id ASC'); 
        $lastsku = DB::table('regitems')->latest()->first();
        $curdate = Carbon::today()->toDateString();

        $item_properties = [
          'category' => $category,'uom' => $uom,'taxtypes' => $taxtypes,'supplier_data' => $supplier_data,
          'lastsku' => $lastsku,'setings' => $setings,'itemtypes' => $itemtypes,'item_data' => $item_data,
          'doc_type_data' => $doc_type_data,'curdate' => $curdate
        ];

        if($request->ajax()) {
          return view('registry.item',$item_properties)->renderSections()['content'];
        }
        else{
          return view('registry.item',$item_properties);
        }
    }

    public function paginate($items, $perPage = 5, $page = null, $options = []){
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function showItemData($type,Request $request){

  //     try {
  //         // Get DataTables parameters
  //         $draw = (int) $request->get('draw', 1);
  //         $start = (int) $request->get('start', 0);
  //         $length = (int) $request->get('length', 10);
  //         $search = $request->get('search')['value'] ?? '';

  //         // Filters
  //         $itemGroup = json_decode($request->get('item_group', '[]'), true);
  //         $itemCategory = json_decode($request->get('category_filter', '[]'), true);

  //         // Create unique cache key
  //         $cacheKey = self::CACHE_KEY . '_' . md5(json_encode([
  //             'start'      => $start,
  //             'length'     => $length,
  //             'search'     => $search,
  //             'itemGroup'  => $itemGroup,
  //             'category'   => $itemCategory
  //         ]));


  //         $searchColumns = [
  //             'regitems.Code',
  //             'regitems.Name',
  //             'regitems.SKUNumber',
  //             'regitems.itemGroup',
  //             'regitems.default_price_bt',
  //             'regitems.default_price_at',
  //             'regitems.ActiveStatus',
  //             'uoms.Name',
  //             'categories.Name'
  //         ];


  //       // Cache only the query result
  //       $items = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () use (
  //             $start,
  //             $length,
  //             $search,
  //             $itemGroup,
  //             $itemCategory,
  //             $searchColumns
  //         ) {

  //         // Build query
  //         $query = DB::table('regitems')
  //             ->select(['regitems.*', 'uoms.Name AS UOM', 'categories.Name AS Category',
  //                 DB::raw("(SELECT (SUM(COALESCE(StockIn,0)) - SUM(COALESCE(StockOut,0))) FROM transactions WHERE transactions.FiscalYear=(SELECT FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE ActiveStatus='Active') AND transactions.ItemId=regitems.id) AS Balance"),
  //                 DB::raw("(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN('pending..','Checked'))) AS PendingQuantity")
  //             ])
  //             ->leftJoin('categories', 'regitems.CategoryId', 'categories.id')
  //             ->leftJoin('uoms', 'regitems.MeasurementId', 'uoms.id')
  //             ->orderBy('regitems.id','DESC');
          
  //         $query->whereIn('regitems.itemGroup', $itemGroup);
  //         $query->whereIn('regitems.CategoryId', $itemCategory);

  //         if ($search) {
  //             $query->where(function($q) use ($search, $searchColumns) {
  //                 foreach ($searchColumns as $column) {
  //                     $q->orWhere($column, 'LIKE', "%{$search}%");
  //                 }
  //             });
  //         }
          
  //         return $query
  //             ->orderBy('regitems.id','DESC')
  //             ->skip($start)
  //             ->take($length)
  //             ->get();

  //       });

  //       // Total records cache
  //       $total = Cache::remember(
  //           'regitems_total_count',
  //           self::CACHE_TTL,
  //           function () {
  //               return DB::table('regitems')->count();
  //           }
  //       );

  //       // Add DataTables row index
  //       $items->transform(function ($item, $key) use ($start) {
  //         $item->DT_RowIndex = $start + $key + 1;
  //         return $item;
  //       });



  //   // DataTables required response
  //   return response()->json([
  //       'draw' => $draw,
  //       'recordsTotal' => $total,
  //       'recordsFiltered' => $total,
  //       'data' => $items
  //   ]);
  // } 
  // catch (\Exception $e) {
  //     return response()->json([
  //         'error' => true,
  //         'message' => $e->getMessage()
  //     ], 500);
  // }

      // try {
      //     // Get request params
      //     [$draw, $start, $length, $search] = [
      //         (int) $request->get('draw', 1),
      //         (int) $request->get('start', 0),
      //         (int) $request->get('length', 10),
      //         $request->get('search')['value'] ?? ''
      //     ];

      //     $itemGroup = json_decode($request->get('item_group', '[]'), true);
      //     $itemCategory = json_decode($request->get('category_filter', '[]'), true);

      //     // Cache key
      //     $cacheKey = self::CACHE_KEY . '_' . md5("{$start}{$length}{$search}");
          
      //     // Return cached
      //     if ($cached = Cache::get($cacheKey)) {
      //         return response()->json($cached);
      //     }

      //     $searchColumns = [
      //       'regitems.Code',
      //       'regitems.Name',
      //       'regitems.SKUNumber',
      //       'regitems.itemGroup',
      //       'regitems.default_price_bt',
      //       'regitems.default_price_at',
      //       'regitems.ActiveStatus',
      //       'uoms.Name',
      //       'categories.Name'
      //     ];
          
      //     // Build query
      //     $query = DB::table('regitems')
      //         ->select(['regitems.*', 'uoms.Name AS UOM', 'categories.Name AS Category',
      //             DB::raw("(SELECT (SUM(COALESCE(StockIn,0)) - SUM(COALESCE(StockOut,0))) FROM transactions WHERE transactions.FiscalYear=(SELECT FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE ActiveStatus='Active') AND transactions.ItemId=regitems.id) AS Balance"),
      //             DB::raw("(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN('pending..','Checked'))) AS PendingQuantity")
      //         ])
      //         ->leftJoin('categories', 'regitems.CategoryId', 'categories.id')
      //         ->leftJoin('uoms', 'regitems.MeasurementId', 'uoms.id')
      //         ->orderBy('regitems.id','DESC');
          

      //     $query->whereIn('regitems.itemGroup', $itemGroup);
      //     $query->whereIn('regitems.CategoryId', $itemCategory);
        
      //     // Apply search
      //     if ($search) {
      //         $query->where(function($q) use ($search, $searchColumns) {
      //             foreach ($searchColumns as $column) {
      //                 $q->orWhere($column, 'LIKE', "%{$search}%");
      //             }
      //         });
      //     }
          
      //     // Get results with pagination
      //     $items = $query->skip($start)->take($length)->get();
      //     $total = DB::table('regitems')->count();
      //     $filteredTotal = $query->count(); // Important! Use the filtered query count
          
      //     // Add index
      //     $items = $items->map(function($item, $key) use ($start) {
      //         $item->DT_RowIndex = $start + $key + 1;
      //         return $item;
      //     });
          
      //     // Prepare response
      //     $response = [
      //       'draw' => $draw,
      //       'recordsTotal' => $total,
      //       'recordsFiltered' => $filteredTotal, // Use filtered count
      //       'data' => $items->toArray() // Ensure it's an array
      //     ];
          
      //     if (!empty($items)) {
      //         Cache::put($cacheKey, $response, self::CACHE_TTL);
      //     }
          
      //     return response()->json($response);
          
      // } catch (\Exception $e) {
      //     return response()->json(['error' => true, 'message' => $e->getMessage()], 500);
      // }

      try {
        // Get request params
        $draw = (int) $request->get('draw', 1);
        $start = (int) $request->get('start', 0);
        $length = (int) $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';
        
        // Get order parameters
        $orderColumn = $request->get('order')[0]['column'] ?? 0;
        $orderDirection = $request->get('order')[0]['dir'] ?? 'desc';
        $columns = $request->get('columns', []);
        
        $itemGroup = json_decode($request->get('item_group', '[]'), true);
        $itemCategory = json_decode($request->get('category_filter', '[]'), true);
        
        // Cache key - include filters
        $cacheKey = self::CACHE_KEY . '_' . md5(json_encode([
            'start' => $start,
            'length' => $length,
            'search' => $search,
            'order_column' => $orderColumn,
            'order_direction' => $orderDirection,
            'itemGroup' => $itemGroup,
            'itemCategory' => $itemCategory,
            'draw' => $draw // Include draw to ensure uniqueness
        ]));
        
        // Check cache
        if ($cached = Cache::get($cacheKey)) {
            return response()->json($cached);
        }
        
        $searchColumns = [
            'regitems.Code',
            'regitems.Name',
            'regitems.SKUNumber',
            'regitems.itemGroup',
            'regitems.default_price_bt',
            'regitems.default_price_at',
            'regitems.ActiveStatus',
            'uoms.Name',
            'categories.Name'
        ];
        
        // Build query
        $query = DB::table('regitems')
            ->select([
                'regitems.*', 
                'uoms.Name AS UOM', 
                'categories.Name AS Category',
                DB::raw("(SELECT (SUM(COALESCE(StockIn,0)) - SUM(COALESCE(StockOut,0))) FROM transactions WHERE transactions.FiscalYear=(SELECT FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE ActiveStatus='Active') AND transactions.ItemId=regitems.id) AS Balance"),
                DB::raw("(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT id FROM sales WHERE Status IN('pending..','Checked'))) AS PendingQuantity")
            ])
            ->leftJoin('categories', 'regitems.CategoryId', 'categories.id')
            ->leftJoin('uoms', 'regitems.MeasurementId', 'uoms.id')
            ->orderBy('regitems.id','DESC');
        
        // Apply filters (only if not empty)

        $query->whereIn('regitems.itemGroup', $itemGroup);

        $query->whereIn('regitems.CategoryId', $itemCategory);
        
        // Apply search
        if (!empty($search)) {
            $query->where(function($q) use ($search, $searchColumns) {
                foreach ($searchColumns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            });
        }
        
        // Get filtered total BEFORE pagination
        $filteredTotal = $query->count();
        
        // Get total count (unfiltered) - consider caching this
        $total = DB::table('regitems')->count();
        
        // Get paginated results
        $items = $query->skip($start)->take($length)->get();
        
        // Format data with index
        $data = $items->map(function($item, $key) use ($start) {
            // Convert to array
            $itemArray = (array) $item;
            $itemArray['DT_RowIndex'] = $start + $key + 1;
            return $itemArray;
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
        
    } catch (\Exception $e) {
        // Log error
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

    

      // try{
        
      //   $item = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
      //     $items = [];
      //     DB::table('regitems')
      //       ->select(['regitems.*','uoms.Name AS UOM','categories.Name AS Category',DB::raw('(SELECT (SUM(COALESCE(StockIn,0)) - SUM(COALESCE(StockOut,0))) FROM transactions WHERE transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.ItemId=regitems.id) AS Balance'),DB::raw('(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT sales.id FROM sales WHERE sales.Status IN("pending..","Checked"))) AS PendingQuantity')])
      //       ->leftJoin('categories','regitems.CategoryId','categories.id')
      //       ->leftJoin('uoms','regitems.MeasurementId','uoms.id')
      //       ->orderBy('regitems.id','DESC')
      //       ->chunk(1000, function ($chunk) use (&$items) {
      //           foreach ($chunk as $row) {
      //               $items[] = (array) $row;
      //           }
      //       });

      //       return $items;

      //     //return DB::select('SELECT regitems.*,uoms.Name AS UOM,categories.Name AS Category,(SELECT (SUM(COALESCE(StockIn,0)) - SUM(COALESCE(StockOut,0))) FROM transactions WHERE transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.ItemId=regitems.id) AS Balance,(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT sales.id FROM sales WHERE sales.Status IN("pending..","Checked"))) AS PendingQuantity FROM regitems LEFT JOIN categories ON regitems.CategoryId=categories.id LEFT JOIN uoms ON regitems.MeasurementId=uoms.id WHERE regitems.IsDeleted=1 ORDER BY id ASC');
      //   });
      //   return datatables()->of($item)->addIndexColumn()->toJson();
      // }
      // catch (\Exception $e) {
      //     return response()->json([
      //         'error' => true,
      //         'message' => $e->getMessage()
      //     ], 500);
      // }

      // $item = DB::select('SELECT regitems.id,regitems.Type,regitems.Name,regitems.itemGroup,regitems.Code,regitems.MaxCost,regitems.averageCost,uoms.Name as UOM,categories.Name as Category,regitems.RetailerPrice,regitems.WholesellerPrice,regitems.wholeSellerMinAmount,regitems.TaxTypeId,regitems.RequireSerialNumber,regitems.RequireExpireDate,regitems.PartNumber,regitems.Description,regitems.SKUNumber,regitems.BarcodeType,regitems.ActiveStatus,regitems.MinimumStock,(SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) from transactions where transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId=regitems.id) AS Balance,(SELECT IFNULL(SUM(salesitems.ConvertedQuantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT sales.id FROM sales WHERE sales.Status IN("pending..","Checked"))) AS PendingQuantity FROM regitems LEFT JOIN categories on regitems.CategoryId=categories.id INNER JOIN uoms on regitems.MeasurementId=uoms.id where regitems.IsDeleted=1 ORDER BY id ASC');
      // return datatables()->of($item)->addIndexColumn()->toJson();   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      // $items=Regitem::whereIn('id',[2133,2132])->with('category')->get(['id','Name']);
      $items=Regitem::join('categories','categories.id','=','regitems.CategoryId')
                      ->join('uoms','uoms.id','=','regitems.MeasurementId')
                      ->whereIn('regitems.id',[2133,2132])
                      ->get(['regitems.itemGroup','regitems.Code','regitems.Name','regitems.SKUNumber','categories.Name as category','uoms.Name as UOM','regitems.RetailerPrice','regitems.WholesellerPrice']);
      //$category=Category::with('items')->get();
      return Response::json(['success' => $items,]);
    }
    public function printbarcodes($id)
    {
      $bacode=Regitem::find($id);
      $data=['bacode'=>$bacode];
      $pdf=PDF::loadView('registry.invoice',$data);
      return view('registry.invoice',['bacode'=>$bacode]);
    }
    public function printbar()
    {
      return view('registry.barcode');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function batchupdate(Request $request){
      
        $validator = Validator::make($request->all(), [
          'category'=>'required',
          'itemGroup' =>'required',
          'percent'=>'required|integer|gt:0',
          'item'=>'required',
          'increaseDescrease'=>'required'
        
            ]);

            if ($validator->passes()) {
              $groups = implode(", ", $request->item);
              $itemid = array_map('intval', explode(',', $groups));
            
              $items=Regitem::whereIn('CategoryId',$request->category)->whereIn('itemGroup',$request->itemGroup)->whereIn('id',$itemid)->get(['id','MaxCost','RetailerPrice','WholesellerPrice']);
              
              if($request->increaseDescrease==1){
                foreach($items as $item){
                  $itemlog=new Itemlog();
                  $itemss=Regitem::find($item['id']);
                  $group=$item['itemGroup'];
                  // $newprice=($request->percent*$item['RetailerPrice'])/100;
                  // $newsprice=($request->percent*$item['WholesellerPrice'])/100;
                  $newprice=($request->percent/100)+1;
                  
                  $updateprice=round($newprice*$item['RetailerPrice'],2);
                  
                  $updatewsprice=round($newprice*$item['WholesellerPrice'],2);
                
                  Regitem::where('id',$item['id'])->update(['RetailerPrice'=>$updateprice,'WholesellerPrice'=>$updatewsprice]);
                  $itemlog->retailprice=$item['RetailerPrice'];
                  $itemlog->wholesaleprice=$item['WholesellerPrice'];
                  $itemlog->newretailprice=$updateprice;
                  $itemlog->newwholesaleprice=$updatewsprice;
                  $itemlog->type=1;
                  $itemlog->percent=$request->percent;
                  $itemlog->changedby=auth()->user()->username;
                  $itemss->additemlog()->save($itemlog);


                }
                return Response::json(['success' => "increased",]);

              }
              else if($request->increaseDescrease==2){
                $itemunchanged=[];

                foreach($items as $item){
                  $itemlog=new Itemlog();
                  $itemss=Regitem::find($item['id']);
                    $group=$item['itemGroup'];
                    $newprice=($request->percent/100)+1;
                  // $newprice=($request->percent*$item['RetailerPrice'])/100;
                  // $newsprice=($request->percent*$item['WholesellerPrice'])/100;
                    $updateprice=round($item['RetailerPrice']/$newprice,2);
                    $updatewsprice=round($item['WholesellerPrice']/$newprice,2);
                  if($updateprice>$item['MaxCost']){
                  
                  Regitem::where('id',$item['id'])->update(['RetailerPrice'=>$updateprice,'WholesellerPrice'=>$updatewsprice]);
                  $itemlog->retailprice=$item['RetailerPrice'];
                  $itemlog->wholesaleprice=$item['WholesellerPrice'];
                  $itemlog->newretailprice=$updateprice;
                  $itemlog->newwholesaleprice=$updatewsprice;
                  $itemlog->type=2;
                  $itemlog->percent=$request->percent;
                  $itemlog->changedby=auth()->user()->username;
                  $itemss->additemlog()->save($itemlog);

                  }
                  else if($updateprice<=$item['MaxCost']){
                    $itemunchanged[]=$item['id'];
                  
                  }
                
                }
                $length=count($itemunchanged);
                if($length>=1){
                  $unchageditems=Regitem::whereIn('id',$itemunchanged)->get(['id','Name','Code','SKUNumber']);
                }
                else if($length==0){
                  $unchageditems=0;
                }
                return Response::json(['success' => "decreased",'itemunchanged'=>$unchageditems,'length'=>$length]);
              }

              
            }

            if($validator->fails())
          {
              return Response::json(['errors' => $validator->errors()]);
          }


    
    }

    public function getbatchitemlog(Request $request){
      $validator = Validator::make($request->all(), [
        'itemGroup' =>'required',
        'category'=>'required',
      
          ]);
      
          if ($validator->passes()) {

            $groups = implode(", ", $request->category);
            $category = array_map('intval', explode(',', $groups));
            $items = Itemlog::join('regitems','regitems.id','=','itemlogs.regitem_id')
                              ->whereIn('regitems.itemGroup',$request->itemGroup)
                              ->whereIn('regitems.CategoryId',$category)
                              ->distinct()
                              ->get(['regitems.id','regitems.Code','regitems.Name','regitems.SKUNumber']);
            return Response::json(['items' => $items]);
          }
          if($validator->fails())
          {
              return Response::json(['errors' => $validator->errors()]);
          }

      
    }

    public function getbatchitem(Request $request){
      $validator = Validator::make($request->all(), [
        
        'itemGroup' =>'required',
        'category'=>'required',
      
          ]);
      
          if ($validator->passes()) {
            $groups = implode(", ", $request->category);
            $category = array_map('intval', explode(',', $groups));
            $items=Regitem::whereIn('itemGroup',$request->itemGroup)->whereIn('CategoryId',$category)->whereNotNull('RetailerPrice')->whereNotNull('WholesellerPrice')->get(['id','Name','Code','SKUNumber']);
            
            return Response::json(['items' => $items]);
          }
          if($validator->fails())
          {
              return Response::json(['errors' => $validator->errors()]);
          }
    }

    public function batchupdatepreview($item){
      $items = array_map('intval', explode(',', $item));
      //$items=Regitem::whereIn('id',$request->item)->get(['itemGroup','Code','Name']);
      $item=Regitem::join('categories','categories.id','=','regitems.CategoryId')
                      ->join('uoms','uoms.id','=','regitems.MeasurementId')
                      ->whereIn('regitems.id',$items)
                      ->orderBy('regitems.id','DESC')
                      ->get(['regitems.itemGroup','regitems.Code','regitems.Name','regitems.SKUNumber','regitems.MaxCost','categories.Name as category','uoms.Name as UOM','regitems.RetailerPrice','regitems.WholesellerPrice','regitems.MaxCost','regitems.id']);
                    return datatables()->of($item)->addIndexColumn()->toJson();
      // return Response::json(['errors' => $items]);
    }

    public function pricehangelog(){
      $category=Category::where('ActiveStatus','Active')->where('IsDeleted',1)->orderBy('Name','Asc')->get(['id','Name']);
      $items=Itemlog::join('regitems','regitems.id','=','itemlogs.regitem_id')
                          ->orderBy('itemlogs.created_at','DESC')
                        ->get(['itemlogs.id','regitems.Name','regitems.Code','regitems.SKUNumber']);
                        $compInfo=companyinfo::find(1);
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

      return view('report.pricechangelog',[
        'category'=>$category,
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
    ]);
    }

    public function getpricelog( $from,$to,$group,$type){
      $categories=$_POST['category'];
      $items=$_POST['item'];
      // $categories=implode(',', $category);
      // $items=implode(',', $item);
      // $categories = array_map('intval', explode(',', $category));
      // $items=array_map('intval', explode(',', $item));
      $groups=explode(",",$group);
      $types=array_map('intval', explode(',', $type));
      $itemlog=Itemlog::join('regitems','regitems.id','=','itemlogs.regitem_id')->join('categories','regitems.CategoryId','=','categories.id')->whereIn('regitems.itemGroup',$groups)
                        ->whereIn('regitems.CategoryId',$categories)->whereIn('itemlogs.regitem_id',$items)->whereIn('itemlogs.type',$types)->whereDate('itemlogs.created_at','>=',$from)
                        ->whereDate('itemlogs.created_at','<=',$to)->orderBy('itemlogs.created_at','DESC')->get(['regitems.itemGroup','regitems.Code','regitems.Name','categories.Name AS CatergoryName','regitems.SKUNumber','regitems.MaxCost','itemlogs.retailprice','itemlogs.wholesaleprice','itemlogs.newretailprice','itemlogs.newwholesaleprice','itemlogs.type as incrdcr','itemlogs.percent','itemlogs.changedby','itemlogs.created_at']);
                        return datatables()->of($itemlog)->addIndexColumn()->toJson();
      // return Response::json(['items' => $group]);
    }

    public function upload(Request $request){
      ini_set('max_execution_time', '30000');
      ini_set("pcre.backtrack_limit", "30000");
      $user = Auth()->user()->username;
      $userid = Auth()->user()->id;
      $image = $request->file('file');
      $imageid = $request->itemsid;
      $imageName = $image->getClientOriginalName();
      $filePath = public_path('/itemimage');
      $image->move(public_path('itemimage'),$imageName);
      $itemimg = itemimage::updateOrCreate(['imagename' => $imageName,'regitem_id' => $request->regitemsid],
      [
        'imagename' => $imageName,
        'regitem_id' => $request->regitemsid,
        'imagepath' => $filePath
      ]);

      DB::table('actions')->insert([
        'user_id' => $userid,
        'pageid' => $request->regitemsid,
        'pagename' => "item",
        'action' => "Image-Uploaded",
        'status' => "Image-Uploaded",
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => "",
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now()
      ]);

      return response()->json(['success' => $imageName]);
    }

    public function fetch($id){
      $images='';
      $success=0;
      $exist= $images=itemimage::where('regitem_id',$id)->exists();
      switch ($exist) {
        case True:
          $images= $images=itemimage::where('regitem_id',$id)->orderBy('id','DESC')->get();
          $success=1;
          break;
        default:
        $success=0;
          break;
      }

      return Response::json([
        'success' => $success,
        'images'=>$images,
      ]);
    }


    public function store(Request $request){
      ini_set('max_execution_time', '30000');
      ini_set("pcre.backtrack_limit", "30000");
      $settings = DB::table('settings')->latest()->first();
      $user = Auth()->user()->username;
      $userid = Auth()->user()->id;
      $number = null;
      $barcodename = null;
      $itempathstore = null;
      $ty = null;
      $oldsknumber = null;
      $oldbarcodetype = null;
      $profitmarginretail = null;
      $profitmarginwholesale = null;
      $message = "";
      $type = $request->TypeId;
      $findid = $request->id;
      $old_code = $request->codeHidden;
      $itemcode_mode = $request->ItemCodeMode;
      $supplier_data = [];
      $compatible_items = [];

      $regular_validation = [
        'product_class' => 'required',
        'code' => [
          'required',
          Rule::unique('regitems','Code')->ignore($findid)
        ],
        'name' => [
          'required',
          Rule::unique('regitems','Name')->ignore($findid)
        ],
        'skuNumber' => [
          'nullable',
          Rule::unique('regitems','SKUNumber')->ignore($findid)
        ],
        'Uom'=> 'required',
        'Category' => 'required',
        'TypeId' => 'nullable',
        'item_type' => 'required_if:product_class,Goods',
        'item_group' => 'required_if:product_class,Goods',
        'price_type' => 'required',
        'MinSellingPriceBeforeTax' => 'required_if:price_type,Flexible',
        'MinSellingPriceAfterTax' => 'required_if:price_type,Flexible',
        'SellingPriceBeforeTax' => 'required_if:price_type,Flexible',
        'SellingPriceAfterTax' => 'required_if:price_type,Flexible',
        'MaxSellingPriceBeforeTax' => 'required_if:price_type,Flexible',
        'MaxSellingPriceAfterTax' => 'required_if:price_type,Flexible'
      ];

      $supplier_validation = [
        'row.*.supplier' => 'required',
        'row.*.uom' => 'required',
        'row.*.quantity' => 'required',
        'row.*.price' => 'nullable',
        'row.*.availablity' => 'required',
      ];

      $allvalidation = array_merge($regular_validation,$supplier_validation);

      $validator = Validator::make($request->all(),$allvalidation);
 
      if($validator->passes()){
        $item = new Regitem;
        $number = $request->skuNumber;
        if(!empty($number)){
          $barcodelenth = Str::length($number);
          if($barcodelenth == 12 || $barcodelenth == 13){
            include(app_path().'/CustomClass/barcode.php');
            $barcode_images = new Barcode($number, 4);
            $barcode_image = $barcode_images->image();
            $barcode = Image::make($barcode_image);
            Response::make($barcode->encode('jpeg'));
            $savename = $number.'.'.'png';
            $barcodepath = public_path() . '/barcode/'.$savename;
            $barcodename = "barcode/".$savename;
            file_put_contents($barcodepath,$barcode);
          }
        } 
        else{
          $number = null;
          $barcodename = null;
        }
                  
        switch ($request->TypeId){
          case 'Service':
            $barcode=null;
            break;
          default:
            if($request->BarcodeTypes == 'Generate'){
                if($request->id==null){
                  $num = $request->skupdate;
                  $num += 1;
                  $updn = DB::select('UPDATE settings SET skunumber=skunumber+1 WHERE 1');
                } 
                else{ // on edit generate barcode if it is not generated before
                  if($request->BarcodeTypesupdate==null){ 
                      switch ($request->BarcodeTypes) {
                        case 'Generate':
                          $updn = DB::select('UPDATE settings SET skunumber=skunumber+1 WHERE 1');
                          break;
                        
                        default:
                          # code...
                          break;
                      }
                  }
                }
            }
            if($request->id == null){
              $oldsknumber = $number;
              $oldbarcodetype = $request->BarcodeTypes;
            }
            else if($request->id != null){
              $oldsknumber = $request->skuNumberupdate;
              if($request->BarcodeTypes == 'Generate'){
                $oldbarcodetype = "Generate";
                $oldsknumber = $number;
              }
              else{
                $oldbarcodetype = $request->BarcodeTypesupdate;
                $oldsknumber = $request->skuNumberupdate;
              }
            }
          break;
        }
           
        DB::beginTransaction();
        try{
          $item = Regitem::updateOrCreate(['id' => $findid], [
            'Type' => $request->product_class,
            'Code' => $request->code,
            'Name' => $request->name,
            'SKUNumber' => $number,
            'MeasurementId' => $request->Uom,
            'CategoryId' => $request->Category,
            'TaxTypeId' => $request->TaxType,
            'item_type' => json_encode($request->item_type ?? []),
            'Description' => $request->description,
            'ActiveStatus' => $request->status,

            'PartNumber' => $request->partNumber,
            'LowStock' => $request->lowStock,
            'lot_description' => $request->lotDescription,
            'standard_factor' => $request->factor,
            'cartoon_size' => $request->cartoonSize,

            'RequireSerialNumber' => $request->ReqSerialNumber,
            'RequireExpireDate' => $request->ReqExpireDate,

            'itemGroup' => is_array($request->item_group) ? implode(', ', array_filter($request->item_group)) : $request->item_group,

            'price_type' => $request->price_type,
            'min_price_bt' => $request->MinSellingPriceBeforeTax,
            'min_price_at' => $request->MinSellingPriceAfterTax,
            'default_price_bt' => $request->SellingPriceBeforeTax,
            'default_price_at' => $request->SellingPriceAfterTax,
            'max_price_bt' => $request->MaxSellingPriceBeforeTax,
            'max_price_at' => $request->MaxSellingPriceAfterTax,

            'item_code_mode' => $request->ItemCodeMode,
            'old_item_code' => ($itemcode_mode == "Generated" && $settings->ItemCodeType == 1 && $findid == null) ? $request->code : $request->codeHidden,
            'BarcodeType' => $request->BarcodeTypes,
            'oldBarcodeType' => $oldbarcodetype,
            'IsDeleted' => 1,
            'imageName' => $barcodename,
            'oldSKUNumber' => $oldsknumber,
          ]);

          if($request->row != null){
            foreach ($request->row as $key => $supprow){
              $supplier_data[] = [
                "item_id" => $item->id,
                "supplier_id" => $supprow['supplier'],
                "uom_id" => $supprow['uom'],
                "quantity" => $supprow['quantity'],
                "price" => $supprow['price'],
                "availability" => $supprow['availablity'],
                "remark" => $supprow['remark'],
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now()
              ];
            }
          }

          if(!empty($request->CompatibleProducts) && is_array($request->CompatibleProducts)){
              foreach($request->CompatibleProducts as $comp_item_id){
                  $compatible_items[] = [
                      "base_item_id" => $item->id,
                      "compatible_item_id" => $comp_item_id,
                      "created_at" => Carbon::now(),
                      "updated_at" => Carbon::now()
                  ];
              }
          }

          DB::table('item_suppliers')->where('item_suppliers.item_id',$item->id)->delete();
          DB::table('item_suppliers')->insert($supplier_data);

          DB::table('compatible_items')->where('compatible_items.base_item_id',$item->id)->delete();
          DB::table('compatible_items')->insert($compatible_items);

          if($old_code == null && $itemcode_mode == "Generated" && $settings->ItemCodeType == 1){
            DB::select('UPDATE settings SET ItemCodeNumber=ItemCodeNumber+1 WHERE id=1');
          }

          $actions = $findid == null ? "Created" : "Edited";
          DB::table('actions')->insert([
            'user_id' => $userid,
            'pageid' => $item->id,
            'pagename' => "item",
            'action' => $actions,
            'status' => $actions,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => "",
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
          ]);
      
          DB::commit();
          return Response::json(['success' => 1,'latest' => $item->id]);
        }
        catch(Exception $e){
          DB::rollBack();
          return Response::json(['dberrors' => $e->getMessage()]);
        }
      }
      else if($validator->fails()){
        return Response::json(['errors' => $validator->errors()]);
      }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function geteset(){
      return "ok geseted";
    }

    public function getitemcodes(){
      $setings=setting::where('id',1)->get(['ItemCodePrefix','ItemCodeNumber','BarcodeRequire','ItemCodeType','wholesalefeature']);
      foreach($setings as $seting){
        $itemprefix=$seting->ItemCodePrefix;
        $itemcodenumber=$seting->ItemCodeNumber;
      }
      $docPrefix=$itemprefix;
      $docNum=$itemcodenumber;
      $numberPadding=sprintf("%06d", $docNum);
      $docNumber=$docPrefix.$numberPadding;

      return Response::json(['setings' =>$setings,'docNumber'=>$docNumber]);
    }

    public function show($id){
      $item_record = DB::table('regitems')->where('id', $id)->get(['item_type'])->first();
      $product_type_ids = json_decode($item_record->item_type, true); 
      $product_type_ids = array_map('intval', $product_type_ids ?? []);
      $product_type = DB::table('item_types')
        ->whereIn('id', $product_type_ids)
        ->orderBy('type','ASC')
        ->get(['type']);

      $product_type_data = collect($product_type); // Convert to collection if not already
      $product_type_refined = $product_type_data->pluck('type')->implode(', ');

      $item = DB::select('SELECT regitems.*,uoms.Name AS uom_name,categories.Name AS category_name,taxtype.Name AS tax_type_name,"'.$product_type_refined.'" AS product_type,(SELECT (sum(COALESCE(StockIn,0))-sum(COALESCE(StockOut,0))) from transactions where transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) and transactions.StoreId in(select id from stores where stores.ActiveStatus="Active") and transactions.ItemId='.$id.') AS AvailableQuantity,(SELECT IFNULL(SUM(salesitems.Quantity),0) FROM salesitems WHERE salesitems.ItemId=regitems.id AND salesitems.HeaderId IN(SELECT sales.id FROM sales WHERE sales.Status IN("pending..","Checked"))) AS PendingQuantity FROM regitems LEFT JOIN categories on regitems.CategoryId=categories.id LEFT JOIN uoms on regitems.MeasurementId=uoms.id LEFT JOIN taxtype ON regitems.TaxTypeId=taxtype.Value WHERE regitems.id='.$id);
      $exist = $images=itemimage::where('regitem_id',$id)->exists();
      switch ($exist) {
        case True:
          $itemimage=itemimage::where('regitem_id',$id)->orderby('id','DESC')->get(['imagename']);
          $success=1;
          break;
        
        default:
        $success=0;
        $itemimage='';
          break;
      }

      $activitydata = actions::join('users','actions.user_id','users.id')
        ->where('actions.pagename',"item")
        ->where('pageid',$id)
        ->orderBy('actions.id','DESC')
        ->get(['actions.*','users.FullName','users.username']);

      return Response::json([
        'success' => $success,
        'item' => $item,
        'itemimage' => $itemimage,
        'activitydata' => $activitydata,
        'item_id' => $id
      ]);
    }

    public function showSupplierData($id){
      $supplier_data = DB::select('SELECT item_suppliers.*,IFNULL(item_suppliers.remark,"") AS remark,CONCAT_WS(", ", NULLIF(customers.Code, ""), NULLIF(customers.Name, ""), NULLIF(customers.TinNumber, "")) AS supplier,uoms.Name AS uom_name FROM item_suppliers LEFT JOIN customers ON item_suppliers.supplier_id=customers.id LEFT JOIN uoms ON item_suppliers.uom_id=uoms.id WHERE item_suppliers.item_id='.$id.' ORDER BY item_suppliers.id ASC'); 
      return datatables()->of($supplier_data)
      ->addIndexColumn()
      ->make(true);
    }

    public function showCompatibleData($id){
      $compatible_data = DB::select('SELECT compatible_items.*,CONCAT_WS(", ", NULLIF(regitems.Code, ""), NULLIF(regitems.Name, ""), NULLIF(regitems.SKUNumber, "")) AS comp_items FROM compatible_items LEFT JOIN regitems ON compatible_items.compatible_item_id=regitems.id WHERE compatible_items.base_item_id='.$id.' ORDER BY compatible_items.id ASC'); 
      return datatables()->of($compatible_data)
      ->addIndexColumn()
      ->make(true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function edit($id){
      $item = DB::select('SELECT regitems.*,(SELECT (SUM(COALESCE(StockIn,0))-SUM(COALESCE(StockOut,0))) AS Balance FROM transactions WHERE transactions.FiscalYear=(SELECT settings.FiscalYear FROM settings) AND transactions.StoreId IN(SELECT id FROM stores WHERE stores.ActiveStatus="Active") AND transactions.ItemId='.$id.') AS AvailableQuantity FROM regitems WHERE regitems.id='.$id);
      $transaction = transaction::where('ItemId',$id)->count();
      $item_record = DB::table('regitems')->where('id', $id)->get(['item_type'])->first();
      $product_type_ids = json_decode($item_record->item_type, true); 
      $product_type_ids = array_map('intval', $product_type_ids ?? []);

      $compatible_data = DB::select('SELECT compatible_items.*,CONCAT_WS(", ", NULLIF(regitems.Code, ""), NULLIF(regitems.Name, ""), NULLIF(regitems.SKUNumber, "")) AS comp_items FROM compatible_items LEFT JOIN regitems ON compatible_items.compatible_item_id=regitems.id WHERE compatible_items.base_item_id='.$id.' ORDER BY compatible_items.id ASC'); 

      $supplier_data = DB::select('SELECT item_suppliers.*,IFNULL(item_suppliers.remark,"") AS remark,CONCAT_WS(", ", NULLIF(customers.Code, ""), NULLIF(customers.Name, ""), NULLIF(customers.TinNumber, "")) AS supplier,uoms.Name AS uom_name FROM item_suppliers LEFT JOIN customers ON item_suppliers.supplier_id=customers.id LEFT JOIN uoms ON item_suppliers.uom_id=uoms.id WHERE item_suppliers.item_id='.$id.' ORDER BY item_suppliers.id ASC'); 
      
      return Response::json([
        'transaction' => $transaction,
        'item' => $item,
        'product_type_ids' => $product_type_ids,
        'compatible_data' => $compatible_data,
        'supplier_data' => $supplier_data,
        'item_id' => $id,
      ]);
    }

    public function uploadItemDocument(Request $request){
      $user = Auth()->user()->username;
      $userid = Auth()->user()->id;
      $findid = $request->uploadRecDoc;
      $rec = Regitem::find($findid);
      $document_upload_data = [];

      $rules = array(
          'docrow.*.document_type' => 'required',
          'docrow.*.doc_upload_hidden' => 'required',
          'docrow.*.doc_status' => 'required',
      );
      $v2 = Validator::make($request->all(), $rules);

      if($v2->passes() && $request->docrow != null){
          DB::beginTransaction();
          try{
              foreach ($request->docrow as $key => $value){
                  $doc = $value['doc_upload'] ?? "";
                  if($doc != null) {
                      $doc_file = $value['doc_upload'];
                      $actual_name = $doc_file->getClientOriginalName();
                      $documentations = $this->randNumber().$findid.'_'.'doc.' . $value['doc_upload']->extension();
                      $docPathIdentification = public_path() . '/storage/uploads/Item/SupportingDocument';
                      $docpathnameIdentification = '/storage/uploads/Item/SupportingDocument/'.$documentations;
                      $doc_file->move($docPathIdentification, $documentations);
                  }
                  if($doc == null) {
                      $documentations = $value['documents'];
                      $actual_name = $value['doc_actual_name'];
                  }
                  $document_upload_data[] = [
                      "record_id" => $findid,
                      "record_type" => "item",
                      "document_type" => $value['document_type'],
                      "date" => $value['upload_date'],
                      "doc_name" => $documentations,
                      "actual_file_name" => $actual_name,
                      "remark" => $value['doc_remark'],
                      "status" => $value['doc_status'],
                      "created_at" => Carbon::now(),
                      "updated_at" => Carbon::now()
                  ];
              }

              DB::table('documents')->where('record_id',$findid)->where('record_type',"item")->delete();
              DB::table('documents')->insert($document_upload_data);

              DB::table('actions')->insert([
                  'user_id' => $userid,
                  'pageid' => $findid,
                  'pagename' => "item",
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

    public function fetchItemDoc(){
      $item_id = $_POST['item_id'];
      $document_data = DB::select('SELECT lookuprefs.LookupName AS doc_type,documents.* FROM documents LEFT JOIN lookuprefs ON documents.document_type=lookuprefs.id WHERE documents.record_id='.$item_id.' AND documents.record_type="item" ORDER BY documents.id ASC');
  
      return response()->json(['document_data' => $document_data]);
    }

    public function showItemDocumentData($id){
      $document_data = DB::select('SELECT lookuprefs.LookupName AS doc_type,documents.* FROM documents LEFT JOIN lookuprefs ON documents.document_type=lookuprefs.id WHERE documents.record_id='.$id.' AND documents.record_type="item" ORDER BY documents.id ASC');
      return datatables()->of($document_data)
      ->addIndexColumn()
      ->make(true);
    }

    public function getsknumber()
    {
        $setings=DB::table('settings')->latest()->first();
        $numberPadding=sprintf("%05d", $setings->skunumber);
        $sknumber=$setings->prefix.$numberPadding;
        $sklength=strlen($sknumber);
            if($sklength==12 || $sklength==13){
              include(app_path().'/CustomClass/barcode.php');
              $barcode_images = new Barcode($sknumber, 4);
              $sk=$barcode_images->checksum($sknumber);
              return Response::json([
              'success' => 200,
              'setting'=>$setings,
              'numberpaddging'=>$numberPadding,
              'padded'=>$sk,
              'number'=>$sklength,
            ]);
            }
            else if($sklength<12){
              {
                return Response::json(['minierror' => "The sku number must be at least 12 characters."]);
            }
            }
            else if($sklength>13){
              return Response::json(['maxerror' => "The sku number must be at most 13 characters."]);
            }
            else{
              return Response::json(['systemerror' => "Please contact your support team"]);
            }
          
    }
    public function getgeneratebarcode()
    {
                  $setings=DB::table('settings')->latest()->first();
                  $numberPadding=sprintf("%05d", $setings->skunumber);
                  $sknumber=$setings->prefix.$numberPadding;
                  include(app_path().'/CustomClass/barcode.php');
                  $barcode_images = new Barcode($sknumber, 4);
                  $barcode_image=$barcode_images->image();
                  $barcodegen=Image::make($barcode_image);
                  $responsegen=Response::make($barcodegen->encode('jpeg'));
                  $responsegen->header('Content-Type', 'image/jpeg');
                  $setings=DB::table('settings')->latest()->first();
                  return response()->json([
                    'generated_barcodeimage' => '<img class="card-img-top" src="data:image/jpg;base64,'.chunk_split(base64_encode($barcodegen)).'"  />',
                    'setting'=>$setings,
                  ]);
    }

    public function getoldsknumber($sknumber){
                
                  include(app_path().'/CustomClass/barcode.php');
                  $barcode_images = new Barcode($sknumber, 4);
                  $barcode_image=$barcode_images->image();
                  $barcodegen=Image::make($barcode_image);
                  $responsegen=Response::make($barcodegen->encode('jpeg'));
                  $responsegen->header('Content-Type', 'image/jpeg');
                  $setings=DB::table('settings')->latest()->first();
                  return response()->json([
                    'generated_barcodeimage' => '<img class="card-img-top" src="data:image/jpg;base64,'.chunk_split(base64_encode($barcodegen)).'"  />',
                    'setting'=>$setings,
                  ]);
    }

public function getbarcode($id)
{
$item=Regitem::findOrFail($id);
if($item==NUll)
{
  return 'no selectes item';
}
else
{
  if($item->BarcodeImage!=null)
  {

    $barcode_file = Image::make($item->BarcodeImage);
    $responsebar = Response::make($barcode_file->encode('jpeg'));

    $responsebar->header('Content-Type', 'image/jpeg');

    return response()->json([

      'uploaded_barcodeimage' => '<img class="card-img-top" src="data:image/jpg;base64,'.chunk_split(base64_encode($item->BarcodeImage)).'"  />',

      ]);
  }
  else
  {
    return response()->json([
      'uploaded_barcodeimage'   => 'Barcode Not Found',
    ]);

  }
}

}

    public function getimage($id)
    {
      $item=Regitem::findOrFail($id);
      if($item==NULL)
      {
        return "def";
      }
      else{
        if($item->itemImage!=null)
        {
          $image_file = Image::make($item->itemImage);
          $response = Response::make($image_file->encode('jpeg'));
          session(["item_image_file"=>$image_file]);
          $response->header('Content-Type', 'image/jpeg');
          return response()->json([
            'message'   => 'Image Upload Successfully',
            'uploaded_image' => '<img class="card-img-top" src="data:image/jpg;base64,'.chunk_split(base64_encode($item->itemImage)).'"  />',
           // 'uploaded_barcodeimage' => '<img class="card-img-top" src="data:image/jpg;base64,'.chunk_split(base64_encode($item->BarcodeImage)).'"  />',
            'class_name'  => 'alert-success'
          ]);

        }
        else
        {
            session(["item_image_file"=>null]);
          return response()->json([
            'uploaded_image'   => 'Image Not Found',

          ]);

        }
      }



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
    public function destroy(Request $request)
    {
        if ($request->get('name')) {
            \File::delete(public_path('itemimage/' . $request->get('name')));
        }
          $images=itemimage::where('id',$request->get('name'))->delete();
          return Response::json(['success' => 'Image is successfully removed',
          ]);
    }
    

    public function delete($id){
      $user = Auth()->user()->username;
      $userid = Auth()->user()->id;
      $users = Auth()->user();

      DB::beginTransaction();
      try{
        $item = Regitem::FindorFail($id);
        $salecount = Salesitem::where('ItemId', $id)->count();
        $recievecount = receivingdetail::where('ItemId', $id)->count();
        $beginingcount = beginingdetail::where('ItemId', $id)->count();
        
        if($salecount==0 && $recievecount==0 && $beginingcount==0){
          $item->delete();

          $actions = "Delete";
          DB::table('actions')->insert([
            'user_id' => $userid,
            'pageid' => $id,
            'pagename' => "item",
            'action' => $actions,
            'status' => $actions,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'reason' => "",
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
          ]);
          DB::commit();
          return Response::json(['success' => 'Item Record Deleted success fully','salecount'=>$salecount,'recievecount'=>$recievecount,'beginingcount'=>$beginingcount]);
        }
        else{
          return Response::json(['errors' => 'Impossible to delete this items','salecount'=>$salecount,'recievecount'=>$recievecount,'beginingcount'=>$beginingcount]);
        }
      }
      catch(Exception $e){
        DB::rollBack();
        return Response::json(['deleteErrors' => $e->getMessage()]);
      }
    }


                  public  function ean_checkdigit($code){
                  //  $font = "FreeSansBold.ttf";
                    $code = str_pad($code, 12, "0", STR_PAD_LEFT);
                    $sum = 0;
                    for($i=(strlen($code)-1);$i>=0;$i--){
                      $sum += (($i % 2) * 2 + 1 ) * $code[$i];
                    }
                    //$bn=(10 - ($sum % 10));
                    //echo $bn;
                    return (10 - ($sum % 10));
                  }


                  public  function encode_ean13($ean){

                    //$font = "FreeSansBold.ttf";
                    //$font_loc=dirname(__FILE__)."/"."FreeSansBold.ttf";
                    $font = public_path("app-assets/fonts/FreeSansBold.ttf");

                    $digits=array(3211,2221,2122,1411,1132,1231,1114,1312,1213,3112);
                    $mirror=array("000000","001011","001101","001110","010011","011001","011100","010101","010110","011010");
                    $guards=array("9a1a","1a1a1","a1a");

                    $ean=trim($ean);
                    if (preg_match("#[^0-9]#i",$ean)){
                      //die("Invalid EAN-Code");
                      return Response::json(['sknumberInvalid' => 'Invalid EAN-Code']);
                    }

                    if (strlen($ean)<12 || strlen($ean)>13){
                      // die("Invalid EAN13 Code (must have 12/13 numbers)");
                      return Response::json(['sknumberError' => 'Invalid EAN13 Code must have 12/13 numbers']);
                    }

                    $ean=substr($ean,0,12);
                    $eansum=$this->ean_checkdigit($ean);
                    $ean.=$eansum;
                    $line=$guards[0];
                    for ($i=1;$i<13;$i++){
                      $str=$digits[$ean[$i]];
                      if ($i<7 && $mirror[$ean[0]][$i-1]==1) $line.=strrev($str); else $line.=$str;
                      if ($i==6) $line.=$guards[1];
                    }
                    $line.=$guards[2];

                    /* create text */
                    $pos=0;
                    $text="";
                    for ($a=0;$a<13;$a++){
                      if ($a>0) $text.=" ";
                      $text.="$pos:12:{$ean[$a]}";
                      if ($a==0) $pos+=12;
                      else if ($a==6) $pos+=12;
                      else $pos+=7;
                    }

                    $datas=["bars" => $line,	"text" => $text];
                      return $datas;
                  }

                  public  function ean13_barcode($code, $scale = 1, $height = 0)
                  {
                    //$font = "FreeSansBold.ttf";
                    $font = public_path("app-assets/fonts/FreeSansBold.ttf");

                    $ean=$this->encode_ean13($code);

                    //foreach($ean as $ean)

                      $bars=$ean['bars'];
                      $text=$ean['text'];
                    $bar_color=Array(0,0,0);
                    $bg_color=Array(255,255,255);
                    $text_color=Array(0,0,0);

                    /* set defaults */
                    if ($scale<1) $scale=2;
                    $height=(int)($height);
                    if ($height<1) $height=(int)$scale * 60;

                    $space=array('top'=>2*$scale,'bottom'=>2*$scale,'left'=>2*$scale,'right'=>2*$scale);

                    /* count total width */
                    $xpos=0;
                    $width=true;
                    for ($i=0;$i<strlen($bars);$i++){
                      $val=strtolower($bars[$i]);
                      if ($width){
                          $xpos+=$val*$scale;
                          $width=false;
                          continue;
                      }
                      if (preg_match("#[a-z]#", $val)){
                          /* tall bar */
                          $val=ord($val)-ord('a')+1;
                      }
                      $xpos+=$val*$scale;
                      $width=true;
                    }

                    /* allocate the image */
                    $total_x=( $xpos )+$space['right']+$space['right'];
                    $xpos=$space['left'];
                    if (!function_exists("imagecreate")){
                    // return "Please ask your site admin to install php_gd2 extention";
                      return Response::json(['ImageError' => 'Please ask your site admin to install php_gd2 extention']);

                    }
                    $im=imagecreate($total_x, $height);
                    /* create two images */
                    $col_bg=ImageColorAllocate($im,$bg_color[0],$bg_color[1],$bg_color[2]);
                    $col_bar=ImageColorAllocate($im,$bar_color[0],$bar_color[1],$bar_color[2]);
                    $col_text=ImageColorAllocate($im,$text_color[0],$text_color[1],$text_color[2]);
                    $height1=round($height-($scale*10));
                    $height12=round($height-$space['bottom']);
                    /* paint the bars */
                    $width=true;
                    for ($i=0;$i<strlen($bars);$i++){
                      $val=strtolower($bars[$i]);
                      if ($width){
                        $xpos+=$val*$scale;
                        $width=false;
                        continue;
                      }
                      if (preg_match("#[a-z]#", $val)){
                        /* tall bar */
                        $val=ord($val)-ord('a')+1;
                        $h=$height12;
                      } else $h=$height1;
                      imagefilledrectangle($im, $xpos, $space['top'], $xpos+($val*$scale)-1, $h, $col_bar);
                      $xpos+=$val*$scale;
                      $width=true;
                    }
                    global $_SERVER;
                    $chars=explode(" ", $text);
                    reset($chars);
                    foreach($chars as $n => $v) {
                      if (trim($v)){
                          $inf=explode(":", $v);
                          $fontsize=$scale*($inf[1]/1.8);
                          $fontheight1=$height-($fontsize/2.7)+2;
                          @imagettftext($im, $fontsize, 0, $space['left']+($scale*$inf[0])+2,
                          $fontheight1, $col_text, $font, $inf[2]);
                      }
                    }
                    header("Content-Type: image/png; name=\"barcode.png\"");
                    return $im;
                  }

  public function randNumber(): int{
    return random_int(100000, 999999);
  }
}

