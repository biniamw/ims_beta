<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sales;
use App\Models\Salesitem;
use App\Models\customer;
use App\Models\companyinfo;
use App\Models\systeminfo;
use Invoice;
use Carbon\Carbon;
use App\Reports\MyReport;
use App\Reports\ItemReport;
use App\Reports\StoreMovementReport;
use Response;
use PdfReport;
use PDF;
use DB;
use DateTime;
use DateTimeZone;
use Session;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('dashboard.dashboard');
    }

    public function getSupplierCnt(Request $request)
    {
        $query = DB::select('SELECT (SELECT COUNT(customers.id) FROM customers WHERE customers.CustomerCategory="Supplier" AND customers.ActiveStatus="Active") AS SupplierCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.CustomerCategory="Customer" AND customers.ActiveStatus="Active") AS CustomerCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.CustomerCategory="Customer&Supplier" AND customers.ActiveStatus="Active") AS CustomerSuppCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.CustomerCategory="Foreigner-Supplier" AND customers.ActiveStatus="Active") AS ForeignSupplierCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.CustomerCategory="Person" AND customers.ActiveStatus="Active") AS PersonCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.ActiveStatus IN("Inactive","Block")) AS InactiveCount,(SELECT COUNT(customers.id) FROM customers WHERE customers.ActiveStatus="BlackList") AS BlackListCount FROM customers WHERE customers.IsDeleted=1 GROUP BY customers.CustomerCategory LIMIT 1');
        return response()->json(['query'=>$query]);
    }

    public function getItemCnt(Request $request)
    {
        $query = DB::select('SELECT (SELECT COUNT(regitems.id) FROM regitems WHERE regitems.itemGroup="Local" AND regitems.ActiveStatus="Active") AS LocalCount,(SELECT COUNT(regitems.id) FROM regitems WHERE regitems.itemGroup="Imported" AND regitems.ActiveStatus="Active") AS ImportedCount,(SELECT COUNT(regitems.id) FROM regitems WHERE regitems.ActiveStatus="Inactive") AS InactiveCount  FROM regitems WHERE regitems.IsDeleted=1 GROUP BY regitems.itemGroup LIMIT 1');
        return response()->json(['query'=>$query]);
    }

    public function getSalesCnt(Request $request)
    {
        $query = DB::select('SELECT COALESCE(TRUNCATE(SUM(sales.SubTotal),2),0) AS SubTotal,stores.Name AS POS,sales.CreatedDate,sales.StoreId,(CURRENT_DATE()-INTERVAL 7 day) AS LastSevenDays,CURRENT_DATE() AS CurrentDate,(SELECT COALESCE(TRUNCATE(SUM(sales.SubTotal),2),0) FROM sales WHERE sales.Status IN("pending..","Checked","Confirmed") AND sales.CreatedDate BETWEEN DATE_SUB(CURDATE(),INTERVAL 7 DAY) AND NOW()) AS LastDaysTotal FROM sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status IN("pending..","Checked","Confirmed") AND sales.CreatedDate BETWEEN DATE_SUB(CURDATE(),INTERVAL 7 DAY) AND NOW() GROUP BY sales.CreatedDate,sales.StoreId ORDER BY stores.Name ASC,sales.CreatedDate ASC');
        return response()->json(['query'=>$query]);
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
        //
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
