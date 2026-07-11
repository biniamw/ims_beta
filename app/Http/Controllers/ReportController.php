<?php

namespace App\Http\Controllers;

use DB;
use PDF;
use Image;
use Invoice;
use DateTime;
use PdfReport;
use DataTables;
use DateTimeZone;
use Carbon\Carbon;
use App\Models\User;
use App\Models\store;
use App\Models\Sales;
use App\Models\Regitem;
use App\Models\customer;
use App\Reports\MyReport;
use App\Models\Salesitem;
use App\Models\systeminfo;
use App\Models\companyinfo;
use App\Reports\datareport;
use App\Reports\ItemReport;
use App\Reports\salesbyItem;
use Illuminate\Http\Request;
use App\Reports\WitholdReport;
use App\Reports\salesbyCustomer;
use App\Reports\SalesDetailReport;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{

    public function __contruct () {
        $this->middleware("guest");
    }
    //
    public function index($id)
    {
        if(Salesitem::where('HeaderId',$id)->exists())
   {
    $sale=DB::select('SELECT salesitems.id,salesitems.HeaderId,salesitems.ItemId,regitems.Name AS ItemName,regitems.Code As ItemCode ,salesitems.Quantity,salesitems.UnitPrice,salesitems.Discount,salesitems.BeforeTaxPrice,salesitems.TaxAmount,salesitems.TotalPrice FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id where salesitems.TransactionType="Sales" AND salesitems.HeaderId='.$id);
    $totalprice=Sales::find($id);
    $customerid=$totalprice->CustomerId;
    $store=$totalprice->StoreId;
    $storename=store::find($store)->Name;
    $customerDetails=customer::find($customerid);
    $due_date=Carbon::now();
    $compId="1";
    $compInfo=companyinfo::find($compId);
    $count=0;
    $data=['sale'=>$sale,'totalprice'=>$totalprice,'count'=>$count,'customerDetails'=>$customerDetails,'due_date'=>$due_date,'compInfo'=>$compInfo,'storename'=>$storename];
    if($totalprice->Status=="Test-Confirmed"){
        $attachment="Test";
    }
    else if($totalprice->Status=="Cancel-Confirmed"){
        $attachment="Cancel";
    }
    else{
        $attachment="Attachment";
    }
                $mpdf=new \Mpdf\Mpdf([
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 32,
                    'margin_bottom' => 25,
                    'margin_header' => 10,
                    'margin_footer' => 1
                ]);
            $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
            $html=\View::make('report.salereport')->with($data);
            $html=$html->render();
            $mpdf->SetProtection(array('print'));
            $mpdf->SetTitle("Sales Attachment");
            $mpdf->SetAuthor("Designed By RAK Computer Technology");
            $mpdf->SetWatermarkText($attachment);
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->showWatermarkText = true;
            $mpdf->WriteHTML($html);
            $mpdf->Output('Attachment.pdf','I');
    }
    else{
        return 'No sales found';
    }
    }

    public function saleReport()
    {
        $report = new MyReport;
        $report->run();
       //$store=DB::select('SELECT StoreId,stores.id,stores.Name from sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status="Confirmed" GROUP BY StoreId,stores.id,stores.Name');
        $store=store::where('type','Shop')->get(); 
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
        $companyLogo=$compInfo->Logo;
        $companyalladdress=$compInfo->AllAddress;
    // $report=DB::select('SELECT categories.Name AS Category,regitems.Name,SUM(salesitems.Quantity) AS Quantity,TRUNCATE(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,TRUNCATE(SUM(salesitems.TaxAmount),2) AS Tax,TRUNCATE(SUM(salesitems.TotalPrice),2) AS TotalPrice FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN sales ON salesitems.HeaderId=sales.id GROUP BY salesitems.ItemId,categories.Name,regitems.Name ORDER BY categories.Name ASC');
        return view('report.report',['report'=>$report,'store'=>$store,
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
        'companyLogo'=>$companyLogo
    ]);

    //  return view("report.report");

    }

    public function salebycustomer()
    {
        $store=DB::select('SELECT StoreId,stores.id,stores.Name from sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status="Confirmed" GROUP BY StoreId,stores.id,stores.Name');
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


        return view('report.salebycustomer',[
        'customerSrc'=>$customerSrc,
        'store'=>$store,
        "report"=>"1",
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
        'companyLogo'=>$companyLogo
    ]);
    }

    public function salebyitem()
    {
        $itemSrc=DB::select('SELECT regitems.id,regitems.Name,regitems.Code,regitems.SKUNumber FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id GROUP BY regitems.id,regitems.Name,regitems.Code,regitems.SKUNumber ORDER BY regitems.Name ASC');
        $store=DB::select('SELECT StoreId,stores.id,stores.Name from sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status="Confirmed" GROUP BY StoreId,stores.id,stores.Name');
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
        return view('report.salesbyItem',[
            'itemSrc'=>$itemSrc,
            'store'=>$store,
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
            'companyLogo'=>$companyLogo

        ]);
    }

    public function witholdreportIndex()
    {
        $customerSrc=DB::select('SELECT CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber FROM sales INNER JOIN customers ON sales.CustomerId=customers.id WHERE sales.Status="Confirmed" GROUP BY CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber');
        $store=DB::select('SELECT StoreId,stores.id,stores.Name from sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status="Confirmed" GROUP BY StoreId,stores.id,stores.Name');
        $itemSrc=DB::select('SELECT regitems.id,regitems.Name,regitems.Code,regitems.SKUNumber FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id GROUP BY regitems.id,regitems.Name,regitems.Code,regitems.SKUNumber ORDER BY regitems.Name ASC');
        return view('report.witholdView',['customerSrc'=>$customerSrc,'itemSrc'=>$itemSrc,'store'=>$store]);
    }

    public function salesDetailIndex()
    {
        $customerSrc=DB::select('SELECT CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber FROM sales INNER JOIN customers ON sales.CustomerId=customers.id WHERE sales.Status="Confirmed" GROUP BY CustomerId,customers.id,customers.Name,customers.Code,customers.TinNumber');
        $store=DB::select('SELECT StoreId,stores.id,stores.Name from sales INNER JOIN stores ON sales.StoreId=stores.id WHERE sales.Status="Confirmed" GROUP BY StoreId,stores.id,stores.Name');
        return view('report.salesdetailview',['customerSrc'=>$customerSrc,'store'=>$store]);
    }

    public function generalsalesprint($from,$to,$paymenttype,$itemgroup,$store){
        $xx= $paymenttype;
        $itemgroups= $itemgroup;

        $query = DB::select('SELECT categories.Name AS Category,categories.id AS Catid,stores.Name as StoreName,regitems.Name,regitems.Code,regitems.SKUNumber,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,salesitems.DiscountAmount AS Discount,TRUNCATE(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,TRUNCATE(SUM(salesitems.TaxAmount),2) AS Tax,TRUNCATE(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN stores ON sales.StoreId=stores.id where DATE(sales.CreatedDate)>= "'.$from.'" AND DATE(sales.CreatedDate)<="'.$to.'" AND sales.StoreId IN('.$store.') AND sales.PaymentType IN('.$xx.') AND regitems.itemGroup IN('.$itemgroups.') AND sales.Status="Confirmed" GROUP BY salesitems.ItemId,categories.id,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,stores.Name,sales.Status ORDER BY sales.PaymentType ASC');
        $html = view('report.generalsaleprint',['from'=>$from,'to'=>$to,'store'=>$store,'paymentype'=>$paymenttype,'itemgroup'=>$itemgroup,'query'=>$query]);
        // return Response::json([
        //     'status' => true,
        //     'html' => $html,
        //     'message' => 'Coupon code applied successfully.',
        // ]);
        return $html;
    }
    // public function generalsalesprint(Request $request){
    //     $xx= $request->paymenttype;
    //     $itemgroups= $request->$itemgroup;
    //     $store=re

    //     $query = DB::select('SELECT categories.Name AS Category,categories.id AS Catid,stores.Name as StoreName,regitems.Name,regitems.Code,regitems.SKUNumber,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,salesitems.DiscountAmount AS Discount,TRUNCATE(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,TRUNCATE(SUM(salesitems.TaxAmount),2) AS Tax,TRUNCATE(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN stores ON sales.StoreId=stores.id where DATE(sales.CreatedDate)>= "'.$from.'" AND DATE(sales.CreatedDate)<="'.$to.'" AND sales.StoreId IN('.$store.') AND sales.PaymentType IN('.$xx.') AND regitems.itemGroup IN('.$itemgroups.') AND sales.Status="Confirmed" GROUP BY salesitems.ItemId,categories.id,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,stores.Name,sales.Status ORDER BY sales.PaymentType ASC');
    //     $html = view('report.generalsaleprint',['from'=>$from,'to'=>$to,'store'=>$store,'paymentype'=>$paymenttype,'itemgroup'=>$itemgroup,'query'=>$query])->render();
    //     return Response::json([
    //         'status' => true,
    //         'html' => $html,
    //         'message' => 'Coupon code applied successfully.',
    //     ]);

    // }
    public function HtmlToPDF(Request $request)
    {       $c=null;
            $params = $request->params;
            $from=$params['from'];
            $to=$params['to'];
            $store= $params['store'];
            $store= implode(',', $store);
            $paymentype=$params['paymenttype'];
            $xx= implode(',', $paymentype);
            $itemgroup=$params['itemgroup'];
            $itemgroups= implode(',', $itemgroup);
            $compId="1";
            $compInfo=companyinfo::find($compId);

            $query = DB::select('SELECT categories.Name AS Category,categories.id AS Catid,stores.Name as StoreName,regitems.Name,regitems.Code,regitems.SKUNumber,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,ROUND(SUM(salesitems.DiscountAmount),2) AS Discount,ROUND(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,ROUND(SUM(salesitems.TaxAmount),2) AS Tax,ROUND(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN stores ON sales.StoreId=stores.id where DATE(sales.CreatedDate)>= "'.$from.'" AND DATE(sales.CreatedDate)<="'.$to.'" AND sales.StoreId IN('.$store.') AND sales.PaymentType IN('.$xx.') AND regitems.itemGroup IN('.$itemgroups.') AND sales.Status="Confirmed" GROUP BY salesitems.ItemId,categories.id,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,stores.Name,sales.Status ORDER BY sales.PaymentType ASC');
            return datatables()->of($query)->toJson();
        //return Response::json(['success' => 'ok','payment'=>$paymentype,'xx'=>$c]);
            //return view('report.generalSalescooltable')->with($data);
        //     $mpdf=new \Mpdf\Mpdf([
        //         // 'orientation' => 'L',
        //         'margin_left'=>3,
        //         'margin_right'=>3,
        //         'margin_top'=>5,
        //         'margin_bottom'=>2,
        //         'margin_header'=>5,
        //         'margin_footer'=>1,
        //     ]);
        //     //return view('report.HtmlToPDF')->with($data);
        //     $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
        //     $html=\View::make('report.HtmlToPDF')->with($data);
        //     $html=$html->render();
        //     $mpdf->SetHTMLFooter('
        //     <table width="100%">
        //     <tr>
        //     <td colspan="3" style="border-top:white;border-right:white;border-left:white;"></td>
        //     </tr>
        //     <tr>
        //         <td width="50%" style="border:none;">Generated on : '.$date.'</td>
        //         <td width="17%" align="center" style="border:none;"></td>
        //         <td width="33%" style="text-align: right;border:none;">Page {PAGENO} of {nbpg}</td>
        //     </tr>
        //    </table>');
        //     $mpdf->WriteHTML($html);
        //     $mpdf->Output('GeneralSales.pdf','I');
    }
    public function salesdetailreportkool(Request $request){
        $params = $request->params;
        $from=$request->from;
        $to=$request->to;
        $store= $request->store;
        $paymentype=$request->paymenttype;
        $itemgroup=$request->itemgroup;
        $itemgroups= implode(',', $itemgroup);
        $paymentypes= implode(',', $paymentype);
        $store= implode(',', $store);

        $report = new ItemReport(array(
            'from'=>$from,
            'to'=>$to,
            'store'=>$store,
            'paymentype'=>$paymentypes,
            'itemgroup'=>$itemgroups,
        ));
        $report->run();
        $data = [
            'report'=>$report,
        ];
        return view('report.generalSalescooltable')->with($data);
       //return Response::json(['success' => 'ok','payment'=>$paymentype,'xx'=>$itemgroup]);

    }
    public function coolreport(){
        $report = new datareport;
        $report->run();
        $data = [
            'report'=>$report,
        ];

        return view('report.datatablescool')->with($data);


    }

    public function SalesDetailCon($from,$to,$store,$paymentype,$customer)
    {
        $compId="1";
        $compInfo=companyinfo::find($compId);

            $report = new SalesDetailReport(array(
                'from'=>$from,
                'to'=>$to,
                'store'=>$store,
                'paymentype'=>$paymentype,
                'customer'=>$customer,
            ));
            $report->run();
            $paymentypes=str_replace('"', '', $paymentype);
            $storename=DB::select('SELECT GROUP_CONCAT(name , " ") AS StoreName FROM stores WHERE id in ('.$store.')');

            $data = [
            'report'=>$report,
            'compInfo'  => $compInfo,
            'from' => $from,
            'to' => $to,
            'storename'=>$storename,
            'paymentypes'=>$paymentypes,

        ];
        $mpdf=new \Mpdf\Mpdf([
            // 'orientation' => 'L',
            'margin_left'=>3,
            'margin_right'=>3,
            'margin_top'=>5,
            'margin_bottom'=>2,
            'margin_header'=>5,
            'margin_footer'=>1,
        ]);

        $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
        $html=\View::make('report.salesdetail')->with($data);
        $html=$html->render();

        $mpdf->SetHTMLFooter('
        <table width="100%">
        <tr>
        <td colspan="3" style="border-top:white;border-right:white;border-left:white;"></td>
        </tr>
        <tr>
            <td width="50%" style="border:none;">Generated on : '.$date.'</td>
            <td width="17%" align="center" style="border:none;"></td>
            <td width="33%" style="text-align: right;border:none;">Page {PAGENO} of {nbpg}</td>
        </tr>
       </table>');
        $mpdf->WriteHTML($html);
        $mpdf->Output('SalesDetail.pdf','I');
    }

    // public function salesdetailreportbycustomertable(Request $request,$from,$to,$paymenttype,$itemgroup,$store){
        
    //         $customer=$_POST['customer'];
    //         $customer=implode(',', $customer);
    //         $query = DB::select("SELECT customers.Name AS CustomerName,stores.Name as StoreName,categories.Name AS Category,regitems.Name,regitems.Code,regitems.SKUNumber,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,ROUND(SUM(salesitems.DiscountAmount),2) AS Discount,ROUND(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,ROUND(SUM(salesitems.TaxAmount),2) AS Tax,ROUND(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN customers ON sales.CustomerId=customers.id INNER JOIN stores ON sales.StoreId=stores.id  where DATE(sales.CreatedDate)>= '".$from."' AND DATE(sales.CreatedDate)<='".$to."' AND sales.StoreId IN($store) AND sales.PaymentType IN($paymenttype) AND regitems.itemGroup IN($itemgroup) AND sales.CustomerId IN($customer) AND sales.Status='Confirmed' GROUP BY salesitems.ItemId,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,customers.Name,stores.Name,sales.Status ORDER BY sales.PaymentType ASC");
    //         return datatables()->of($query)->toJson();
    // }
    public function salesdetailreportbycustomertable(Request $request){
            ini_set('max_execution_time', '300000');
            ini_set("pcre.backtrack_limit", "300000");
            ini_set('memory_limit', '-1');
            $params = $request->params;
            $customer=$params['customer'];
            $from=$params['from'];
            $to=$params['to'];
            $paymenttype=$params['paymenttype'];
            $itemgroup=$params['itemgroup'];
            $store=$params['store'];
            $customer=implode(',', $customer);
            $paymenttype=implode(',', $paymenttype);
            $itemgroup=implode(',', $itemgroup);
            $store=implode(',', $store);
            $query = DB::select("SELECT customers.Name AS CustomerName,stores.Name as StoreName,categories.Name AS Category,regitems.Name,regitems.Code,regitems.SKUNumber,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,ROUND(SUM(salesitems.DiscountAmount),2) AS Discount,ROUND(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,ROUND(SUM(salesitems.TaxAmount),2) AS Tax,ROUND(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN customers ON sales.CustomerId=customers.id INNER JOIN stores ON sales.StoreId=stores.id  where DATE(sales.CreatedDate)>= '".$from."' AND DATE(sales.CreatedDate)<='".$to."' AND sales.StoreId IN($store) AND sales.PaymentType IN($paymenttype) AND regitems.itemGroup IN($itemgroup) AND sales.CustomerId IN($customer) AND sales.Status='Confirmed' GROUP BY salesitems.ItemId,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,customers.Name,stores.Name,sales.Status ORDER BY sales.PaymentType ASC");
            return datatables()->of($query)->toJson();
    }

    public function salesbycustomer(Request $request)
    {
        $compId="1";
        $compInfo=companyinfo::find($compId);
        $customer= implode(',', $request->customer);
        $store= implode(',', $request->store);
        $paymentype= implode(',', $request->paymenttype);
        $itemgroup= implode(',', $request->itemgroup);

        //return Response::json(['success' => $itemgroup]);
        $custid=customer::findOrFail($customer);
        $customerName=$custid->Name;

        $report = new salesbyCustomer(array(
            'customer'=>$customer,
            'from'=>$request->from,
            'to'=>$request->to,
            'store'=>$store,
            'paymentype'=>$paymentype,
            'itemgroup'=>$itemgroup,
        ));
        $report->run();

        $paymentypes=str_replace('"', '', $paymentype);
        $itemgroups=str_replace('"', '', $itemgroup);

        $storename=DB::select('SELECT GROUP_CONCAT(name , " ") AS StoreName FROM stores WHERE id in ('.$store.')');

        $data = [
            'customerName'=>$customerName,
            'report'=>$report,
            'compInfo'  => $compInfo,
            'from' => $request->from,
            'to' => $request->to,
            'storename'=>$storename,
            'paymentypes'=>$paymentypes,
            'itemgroups'=>$itemgroups,
        ];
        return view('report.salebycustomercooltable')->with($data);
        // $mpdf=new \Mpdf\Mpdf([
        // // 'orientation' => 'L',
        // 'margin_left'=>3,
        // 'margin_right'=>3,
        // 'margin_top'=>5,
        // 'margin_bottom'=>2,
        // 'margin_header'=>5,
        // 'margin_footer'=>1,
        // ]);

    //     $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
    //     $html=\View::make('report.salesbycustomerpdf')->with($data);

    //     $html=$html->render();
    //     $mpdf->SetHTMLFooter('
    //     <table width="100%">
    //     <tr>
    //     <td colspan="3" style="border-top:white;border-right:white;border-left:white;"></td>
    //     </tr>
    //     <tr>
    //         <td width="50%" style="border:none;">Generated on : '.$date.'</td>
    //         <td width="17%" align="center" style="border:none;"></td>
    //         <td width="33%" style="text-align: right;border:none;">Page {PAGENO} of {nbpg}</td>
    //     </tr>
    // </table>');

        // $mpdf->WriteHTML($html);
        // $mpdf->Output('salesbycustomer.pdf','I');
    }
    public function witholdandvatreporttable($from,$to,$paymentype,$status,$store){
        $customer=$_POST['customer'];
        $customer=implode(',', $customer);
        $query = DB::select("SELECT sales.id,customers.Code AS CustomerCode,customers.Name AS CustomerName,customers.TinNumber AS TIN,sales.PaymentType,stores.Name as StoreName,sales.VoucherNumber,sales.WitholdAmount,COALESCE(sales.witholdNumber,'-')AS witholdNumber,sales.Vat,COALESCE(sales.vatNumber,'-') AS vatNumber,sales.WitholdSetle,IF(WitholdSetle>0,'Settled','Not Settled') AS SettlementStatus,sales.SubTotal,sales.Tax,sales.GrandTotal,sales.NetPay,sales.CreatedDate,sales.Status FROM sales INNER JOIN customers ON sales.CustomerId=customers.id INNER JOIN stores ON sales.StoreId=stores.id where DATE(sales.CreatedDate)>= '".$from."' AND DATE(sales.CreatedDate)<='".$to."' AND sales.StoreId IN($store) AND sales.PaymentType IN($paymentype) AND sales.CustomerId IN($customer) AND sales.Status='Confirmed' AND (sales.WitholdAmount>0 OR sales.Vat>0) AND sales.WitholdSetle IN($status) GROUP BY sales.id,sales.PaymentType,customers.Name,stores.Name,sales.witholdNumber,sales.vatNumber,sales.VoucherNumber,sales.witholdNumber,sales.WitholdAmount,sales.Vat,sales.vatNumber,sales.WitholdSetle,sales.SubTotal,sales.Tax,sales.GrandTotal,sales.NetPay,customers.Code,customers.Name,customers.TinNumber,sales.CreatedDate,sales.Status ORDER BY SettlementStatus DESC");
        return datatables()->of($query)->toJson();
    }
    public function witholdreport($customer,$from,$to,$store,$paymentype,$status)
    {
        $compId="1";
        $compInfo=companyinfo::find($compId);
        $custid=customer::findOrFail($customer);
        $customerName=$custid->Name;

        $report = new WitholdReport(array(
            'customer'=>$customer,
            'from'=>$from,
            'to'=>$to,
            'store'=>$store,
            'paymentype'=>$paymentype,
            'status'=>$status,
        ));
        $report->run();

        $paymentypes=str_replace('"', '', $paymentype);
        //$status=str_replace('"', '', $status);
        if($status=="1,0")
        {
            $status="Settled,Not Settled";
        }
        if($status=="0")
        {
            $status="Not Settled";
        }
        if($status=="1")
        {
            $status="Settled";
        }
        $storename=DB::select('SELECT GROUP_CONCAT(name , " ") AS StoreName FROM stores WHERE id in ('.$store.')');

        $data = [
            'customerName'=>$customerName,
            'report'=>$report,
            'compInfo'  => $compInfo,
            'from' => $from,
            'to' => $to,
            'storename'=>$storename,
            'paymentypes'=>$paymentypes,
            'status'=>$status,
        ];

        $mpdf=new \Mpdf\Mpdf([
        // 'orientation' => 'L',
        'margin_left'=>3,
        'margin_right'=>3,
        'margin_top'=>5,
        'margin_bottom'=>2,
        'margin_header'=>5,
        'margin_footer'=>1,
        ]);

        $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
        $html=\View::make('report.witholdReport')->with($data);
        $html=$html->render();
        $mpdf->SetHTMLFooter('
        <table width="100%">
        <tr>
        <td colspan="3" style="border-top:white;border-right:white;border-left:white;"></td>
        </tr>
        <tr>
            <td width="50%" style="border:none;">Generated on : '.$date.'</td>
            <td width="17%" align="center" style="border:none;"></td>
            <td width="33%" style="text-align: right;border:none;">Page {PAGENO} of {nbpg}</td>
        </tr>
    </table>');

        $mpdf->WriteHTML($html);
        $mpdf->Output('WitholdandVatReport.pdf','I');
    }
    public function salesdetailreportbyitemtable(Request $request,$from,$to,$paymenttype,$itemgroup,$store){
        
        $item=$_POST['item'];
        $item=implode(',', $item);
        $query = DB::select("SELECT categories.Name AS Category,regitems.Name,regitems.Code,regitems.SKUNumber,customers.Name AS CustomerName,stores.Name AS StoreName,sales.PaymentType,uoms.Name AS UOM,SUM(salesitems.Quantity) AS Quantity,salesitems.UnitPrice,ROUND(SUM(salesitems.DiscountAmount),2) AS Discount,ROUND(SUM(salesitems.BeforeTaxPrice),2) AS SubTotal,ROUND(SUM(salesitems.TaxAmount),2) AS Tax,ROUND(SUM(salesitems.TotalPrice),2) AS TotalPrice,sales.Status FROM salesitems INNER JOIN regitems ON salesitems.ItemId=regitems.id INNER JOIN categories ON regitems.CategoryId=categories.id INNER JOIN uoms ON salesitems.NewUOMId=uoms.id INNER JOIN sales ON salesitems.HeaderId=sales.id INNER JOIN customers ON sales.CustomerId=customers.id INNER JOIN stores ON sales.StoreId=stores.id WHERE DATE(sales.CreatedDate)>= '".$from."' AND DATE(sales.CreatedDate)<='".$to."' AND sales.StoreId IN($store) AND sales.PaymentType IN($paymenttype) AND regitems.itemGroup IN($itemgroup) AND salesitems.ItemId IN($item) AND sales.Status='Confirmed' GROUP BY salesitems.ItemId,categories.Name,regitems.Name,regitems.Code,regitems.SKUNumber,uoms.Name,salesitems.UnitPrice,salesitems.DiscountAmount,sales.PaymentType,customers.Name,stores.Name,sales.Status ORDER BY sales.PaymentType ASC");
        return datatables()->of($query)->toJson();
           // return Response::json(['success' => 'ok','payment'=>$xx]);
    }
    public function salesbyitem($item,$from,$to,$store,$paymentype,$itemgroup )
    {
                        $compId="1";
                        $compInfo=companyinfo::find($compId);
                        $items=Regitem::findOrFail($item);
                        $itemName=$items->Name;
                        $report = new salesbyItem(array(
                            'item'=>$item,
                            'from'=>$from,
                            'to'=>$to,
                            'store'=>$store,
                            'paymentype'=>$paymentype,
                            'itemgroup'=>$itemgroup,
                        ));
                    $report->run();
                    $paymentypes=str_replace('"', '', $paymentype);
                    $itemgroups=str_replace('"', '', $itemgroup);
                    $storename=DB::select('SELECT GROUP_CONCAT(name , " ") AS StoreName FROM stores WHERE id in ('.$store.')');
                $data = [
                    'itemName'=>$itemName,
                    'report'=>$report,
                    'compInfo'  => $compInfo,
                    'from' => $from,
                    'to' => $to,
                    'storename'=>$storename,
                    'paymentypes'=>$paymentypes,
                    'itemgroups'=>$itemgroups,
                ];
                $mpdf=new \Mpdf\Mpdf([
                    // 'orientation' => 'L',
                    'margin_left'=>3,
                    'margin_right'=>3,
                    'margin_top'=>5,
                    'margin_bottom'=>2,
                    'margin_header'=>5,
                    'margin_footer'=>1,
                ]);
             // return view('report.salesbycustomerpdf')->with($data);
                $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
                $html=\View::make('report.salebyitempdf')->with($data);
                $html=$html->render();
                $mpdf->SetHTMLFooter('
                <table width="100%">
                <tr>
                <td colspan="3" style="border-top:white;border-right:white;border-left:white;"></td>
                </tr>
                <tr>
                    <td width="50%" style="border:none;">Generated on : '.$date.'</td>
                    <td width="17%" align="center" style="border:none;"></td>
                    <td width="33%" style="text-align: right;border:none;">Page {PAGENO} of {nbpg}</td>
                </tr>
            </table>');
                $mpdf->WriteHTML($html);
                $mpdf->Output('salesbyitem.pdf','I');
    }

}
