@extends('layout.app1')
@section('title')
@endsection
@section('content')
<div class="app-content content">
        <section id="responsive-datatable11">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Sales by customer report</h3>
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%;">
                                <div style="width:98%; margin-left:2%; margin-top:2%;">
                                    <form id="salesbycustomereportform">
                                    <div class="row">
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Select Date Range</label>
                                            <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                                <input type="hidden" name="from" id="datefrom">
                                                <input type="hidden" name="to" id="dateto">
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Customer</label>
                                            <div>
                                                <select class="selectpicker form-control"  name="customer[]" id="customer" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="customer ({0})" data-live-search-placeholder="search customer" title="Select customer" multiple>
                                                    @foreach ($customerSrc as $customerSrc)
                                                        <option value="{{$customerSrc->id}}">{{$customerSrc->Code}} , {{$customerSrc->Name}} , {{$customerSrc->TinNumber}} </option>
                                                    @endforeach
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                            <strong id="customer-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Point of Sales</label>
                                                <div>
                                                <select class="selectpicker form-control" name="store[]" id="store" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="store ({0})" data-live-search-placeholder="search store" title="Select store" multiple>
                                                    @foreach ($store as $store)
                                                        <option value="{{$store->id}}">{{$store->Name}}   </option>
                                                    @endforeach
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                                <strong id="pointofsale-error"></strong>
                                                </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Payment Type</label>
                                            <div>
                                            <select class=" selectpicker form-control" name="paymenttype[]" id="paymenttype" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="payment type ({0})" data-live-search-placeholder="search payment type" title="Select payment" multiple >
                                                    <option value='"Cash"'>Cash</option>
                                                    <option value='"Credit"'>Credit</option>
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                                <strong id="paymenttype-error"></strong>
                                                </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Item Group</label>
                                            <div>
                                            <select class=" selectpicker form-control" name="itemgroup[]" id="itemgroup" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="group ({0})" data-live-search-placeholder="search group" title="Select group" multiple>
                                                    <option value='"Local"'>Local</option>
                                                    <option value='"Imported"'>Imported</option>
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                            <strong id="itemgroup-error"></strong>
                                            </span>
                                        </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                                <div style="text-align: right;">
                                                    <button id="reportbuttonbycustomer" type="button" class="btn btn-info btn-sm"><i data-feather='file-text'></i>  View</button>
                                                    <div class="btn-group dropdown" id="exportdiv" style="display: none;">
                                                        <button type="button" class="btn btn-info dropdown-toggle hide-arrow btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <span> Print / Export </span><i class="fa fa-caret-down"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <button id="printtable" type="button" class="dropdown-item" ><i class="fa fa-print" aria-hidden="true"></i>  Print</button>
                                                            <button id="downloatoexcel" type="button"  class="dropdown-item"><i class="fa fa-file-excel" aria-hidden="true"></i>To Excel</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="responsive-datatable" style="display: none;">
            <div class="row">
                <div class="col-xl-10 col-md-6 col-sm-12 mb-2">
                </div>
                <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                    
                </div>
            </div>

                <div class="col-12">
                                            <table id="salesReportByCustomer" class="display"  cellspacing="0" name="table" style="width: 100%;color:black;">
                                                <thead>
                                                    <tr style="display: none;" id="compinfotr">
                                                        <td colspan="12">
                                                            <table id="headertables"class="headerTable" style="border-bottom: 1px solid black; margin-top:-60px;" style="width:100%;">
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr id="daterangetr" style="display: none;">
                                                        <th colspan="12">
                                                            <h4><p style="text-align:center; margin:top:-10px;color:#00cfe8;font-family: 'Segoe UI', Verdana, Helvetica, Sans-Serif;"><b>Sales by customer report</b></p></h4>
                                                        </th>
                                                    </tr>
                                                    <tr id="titletr" style="display: none;">
                                                        <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Date Range</label></td>
                                                        <th colspan="4" style="border: 1px solid black;"><label id="daterangehead" strong style="font-size: 14px;"></label></th>
                                                        <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Point of Sales</label></td>
                                                        <th colspan="4" style="border: 1px solid black;"><label id="pointofsaleshead" strong style="font-size: 14px;"></label></th>
                                                    </tr>
                                                    <tr id="paymenttr" style="display: none;">
                                                        <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Payment Type</label></td>
                                                        <th colspan="4" style="border: 1px solid black;"><label id="paymenttypehead" strong style="font-size: 14px;"></label></th>
                                                        <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Item Group</label></td>
                                                        <th colspan="4" style="border: 1px solid black;"><label id="itemgrouphead" strong style="font-size: 14px;"></label></th>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="12" style="color:black; border-bottom-color: black;background-color:white;"></td>
                                                    </tr>
                                                        <tr style="color:white; border: 1px solid white;">
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Item Code</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Item Name</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Customer</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Payment Type</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">UOM</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Store</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Quantity</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Price</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Discount</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Sub Total</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Tax 15%</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Total Price</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr style="color: black;">
                                                        <th colspan="8" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total Cash Sales</h6></th>
                                                        <th id='cashdiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='cashsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='cashtax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='cashtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                    </tr>
                                                    <tr style="color: black;">
                                                        <th colspan="8" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total Credit Sales</h6></th>
                                                        <th id='creditdiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='creditsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='credittax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='credittotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                    </tr>
                                                    <tr style="color: black;">
                                                        <th colspan="8" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Grand Total</h6></th>
                                                        <th id='grandtotaldiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='grandtotaltax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='grandtotalsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        <th id='grandtotaltotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
        </section>
    </div>

@endsection

@section('scripts')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
var table;
    $("#downloatoexcel").click(function(){
        $("#headertables").empty();
        var datefrom=$('#datefrom').val();
        var dateto=$('#dateto').val();
        let tbl = document.getElementById('salesReportByCustomer');
        let footer = tbl.getElementsByTagName('tfoot')[0];
        footer.style.display = 'table-row-group';
        tbl.removeChild(footer);
        tbl.appendChild(footer);
        $("#salesReportByCustomer").table2excel({
        name: "Worksheet Name",
        filename: "Salesbycustomereport"+datefrom+' to '+dateto, //do not include extension
        fileext: ".xls" // file extension
        });
});
$('#printtable').click(function(){
        var tr='<tr>'+
                '<td colspan="6" class="headerTitles" style="text-align:center;font-size:1.7rem;"><b>{{ $companyname }}</b></td>'+
                '<td rowspan="4" style="float:right;width:150px;height:120px;"></td>'+
                '</tr>'+
                '<tr><td style="width:10%"><b>Tel:</b></td>'+
                '<td style="width:50%" colspan="2">{{$companyphone}},{{$companyoffphone}}</td>'+
                '<td style="width:10%"><b>Website:</b></td>'+
                '<td style="width:30%" colspan="2">{{$companywebsite}}</td>'+
                '</tr>'+
                '<tr><td><b>Email:</b></td>'+
                '<td colspan="2">{{$companyemail}}</td>'+
                '<td><b>Address:</b></td>'+
                '<td colspan="2">{{$companyaddress}}</td>'+
                '</tr>'+
                '<tr><td><b>TIN No.:</b></td>'+
                '<td colspan="2">{{$companytin}}</td>'+
                '<td><b>VAT No:</b></td>'+
                '<td colspan="2">{{$companyvat}}</td>'+
                '</tr>';
                $("#headertables").append(tr);
        $('#daterangetr').show();
        $('#titletr').show();
        $('#paymenttr').show();
        $('#compinfotr').show();

        let tbl = document.getElementById('salesReportByCustomer');
        let footer = tbl.getElementsByTagName('tfoot')[0];
        footer.style.display = 'table-row-group';
        let header = tbl.getElementsByTagName('thead')[0];
        header.style.display = 'table-row-group';
        tbl.removeChild(footer);
        tbl.appendChild(footer);
    
        var divToPrint=document.getElementById("salesReportByCustomer");
        var htmlToPrint = '' +
            '<style type="text/css">' +
            'table th, table td {' +
            'border:1px solid #000;' +
            'padding:0.5em;' +
            '}' +
            '</style>';
            htmlToPrint += divToPrint.outerHTML;
            newWin= window.open("");
            newWin.document.write(divToPrint.outerHTML);
            newWin.print();
            newWin.close();
            
        $('#compinfotr').hide();
        $('#daterangetr').hide();
        $('#titletr').hide();
        $('#paymenttr').hide();
        $("#headertables").empty();
        

});
$(document).ready(function() {
    
});
var $fr='';
var $tr='';

$(function() {
var start = moment().subtract(29, 'days');
var end = moment();
function cb(start, end) {
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    var from=start.format('YYYY-MM-DD');
    var to=end.format('YYYY-MM-DD');
    $fr=from;
    $tr=to;
    $("#datefrom").val(from);
    $("#dateto").val(to);
}

$('#reportrange').daterangepicker({
    startDate: start,
    endDate: end,
    ranges: {
    'Today': [moment(), moment()],
    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
    'This Month': [moment().startOf('month'), moment().endOf('month')],
    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
    'Last 6 months': [moment().subtract(179, 'days'), moment()]
    }
}, cb);

cb(start, end);

});
$(function () {
            pageSection = $('#page-block');
        });
$('#reportbuttonbycustomer').click(function(){
    var customer=$('#customer').val();
    var store=$('#store').val();
    var from=$('#datefrom').val();
    var to=$('#dateto').val();
    var paymenttype=$('#paymenttype').val();
    var itemgroup=$('#itemgroup').val();
    var groupColumn=2;
    var stores="";
    var itemgroups='';
    var paymenttypes='';
    if(customer==''||store==''||paymenttype==''||itemgroup==''){
        toastrMessage('error','Please select all required field','Error');
    }
    else{
        $('#daterangehead').html('<b>'+from+' to '+to+'</b>');
        $('#pointofsaleshead').html('<b>'+stores+'</b>');
        $('#itemgrouphead').html('<b>'+itemgroups+'</b>');
        $('#paymenttypehead').html('<b>'+paymenttypes+'</b>');
        table = $("#salesReportByCustomer").DataTable({
        processing:true,
        serverSide: true,
        responsive:true,
        destroy:true,
        buttons: true,
        paging:false,
        searchHighlight: true,
        info:true,
        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
        language: {
                search: '',
                searchPlaceholder: "Search here"
            },
        ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                    url: '/salesdetailreportbycustomertable',
                    type: 'POST',
                    data: function (data) {
                        data.params = {
                        customer: customer,
                        store: store,
                        from: from,
                        to: to,
                        paymenttype: paymenttype,
                        itemgroup: itemgroup
                        }
                    }
                    },
                columns: [
                {data: "Code", className: 'Code',"sortable": false},
                {data: "Name", className: 'Name',"sortable": false},
                {data: "CustomerName", className: 'CustomerName','visible':false},
                {data: "PaymentType", className: 'PaymentType'},
                {data: "UOM", className: 'UOM',"sortable": false},
                {data: "StoreName", className: 'StoreName',"sortable": false},
                {data: "Quantity", className: 'Quantity',"sortable": false},
                {data: "UnitPrice", className: 'UnitPrice',"sortable": false,render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {data: "Discount", className: 'Discount',"sortable": false},
                {data: "SubTotal", className: 'SubTotal',"sortable": false,render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {data: "Tax", className: 'Tax',"sortable": false,render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {data: "TotalPrice", className: 'TotalPrice',"sortable": false,render: $.fn.dataTable.render.number(',', '.', 2, '')},
                ],
                order: [[3, 'asc'], [2, 'asc']],
                columnDefs: [
                        {
                            targets: [0,1,2,3,4,5,6,7,8,9,10,11],
                            createdCell: function (td, cellData, rowData, row, col){
                            $(td).css('border', '0.1px solid black');
                            $(td).css('color', 'black');
                            
                        }
                    }],
                    fixedHeader: {
                        header: true,
                        headerOffset: $('.header-navbar').outerHeight(),
                        footer: true
                    },
            rowGroup: {
            startRender: function ( rows, group,level) {
                var color = 'style="color:black;font-weight:bold;"';
                if(level===0){
                    return $('<tr ' + color + '/>')
                    .append('<th colspan="11" style="text-align:center;border:1px solid;background:#ccc; font-size:12px;">' + group + ' sales</th>')
                }
                else{
                    return $('<tr ' + color + '/>')
                    .append('<th colspan="11" style="text-align:left;border:1px solid;background:#f2f3f4;font-size:12px;">Customer: ' + group + '</th>')
                }
            },
            endRender: function ( rows, group, level ) {
                var intVal = function ( i ) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '')*1 :
                            typeof i === 'number' ?
                                    i : 0;
                    };
                    var totalDiscount = rows
                    .data()
                    .pluck('Discount')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalSubTotal = rows
                    .data()
                    .pluck('SubTotal')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalTax = rows
                    .data()
                    .pluck('Tax')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalTotalprice = rows
                    .data()
                    .pluck('TotalPrice')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var color = 'style="color:black;font-weight:bold;"';
                if(level===0){
                        return $('<tr ' + color + '/>')
                    .append('<th colspan="7" style="text-align:right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>Total '+group+' sales: ('+rows.count()+') item </b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalDiscount.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalSubTotal.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalTax.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalTotalprice.toFixed(2)) + '</b></th>');
                    }
                    else{
                        return $('<tr ' + color + '/>')
                    .append('<th colspan="7" style="text-align:right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>Total sales : ' + group + ' ('+rows.count()+') item </b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalDiscount.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalSubTotal.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalTax.toFixed(2)) + '</b></th>')
                    .append('<th style= "text-align: right;border: 1px solid black;background:#f2f3f4;font-size:12px;"><b>' + numformat(totalTotalprice.toFixed(2)) + '</b></th>');
                    }
            },
            dataSrc: ['PaymentType','CustomerName']
            },
            "footerCallback": function ( row, data, start, end, display ) {
            var api = this.api();
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            //discount total
            discountotal = api
                .column( 8 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            // Total over all pages
            total = api
                .column( 10 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            // Update footer
            //tax total
            taxtotal = api
                .column( 9 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
             //tax total
            grandtotal = api
                .column( 11 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
                   // total discount of cash sales
                   // cash discount
                    totaldiscountcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 8 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        //credit discount
                        totaldiscountcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 8 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // calculate total cash and credit sales
                        // total of cash
                        totalcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 9 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // total of credit
                        totalcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 9 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // tax of cash
                        taxcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 10 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // tax of credit
                        taxcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 10 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // grand total cash
                        grandtotalcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 11 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                       // grand total Credit
                        grandtotalcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 11 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                        var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                        $('#cashdiscount').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(totaldiscountcash)+"</h6>");
                        $('#cashsubtotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(totalcash)+"</h6>");
                        $('#cashtax').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(taxcash)+"</h6>");
                        $('#cashtotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(grandtotalcash)+"</h6>");

                        $('#creditdiscount').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(totaldiscountcredit)+"</h6>");
                        $('#creditsubtotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(totalcredit)+"</h6>");
                        $('#credittax').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(taxcredit)+"</h6>");
                        $('#credittotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(grandtotalcredit)+"</h6>");

                        $('#grandtotaldiscount').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(discountotal)+"</h6>");
                        $('#grandtotaltax').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(taxtotal)+"</h6>");
                        $('#grandtotalsubtotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(total)+"</h6>");
                        $('#grandtotaltotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(grandtotal)+"</h6>");
            }
    });
    $('#responsive-datatable').show();
    }
});

function numformat(val){
        while (/(\d+)(\d{3})/.test(val.toString())){
        val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
        }
        return val;
    }
</script>

@endsection
