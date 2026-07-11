@extends('layout.app1')
@section('title')
@endsection
@section('content')
<div class="app-content content">
    <form id="salesbycustomereportform" >
        @csrf
        <section id="responsive-datatable1">
            <div class="row" id="fixedbar">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">General Sales Report</h3>
                        </div>
                        <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert" style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
                            <div class="toast-body">
                                <strong id="toast-massages"></strong>
                                <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>

                        <div class="card-datatable">
                            <div style="width:98%;">
                                <div style="width:98%; margin-left:2%; margin-top:3%;">

                                    <div class="row">
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Select Date Range</label><label strong style="font-size: 14px;color:red;"> *</label>
                                            <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 0.1px solid #ccc;">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                                <input type="hidden" name="from" id="datefrom">
                                                <input type="hidden" name="to" id="dateto">
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Point Of Sales</label><label strong style="font-size: 14px;color:red;"> *</label>
                                            <div>
                                                <select class="form-control" name="store[]" title="Select Point of sales" id="store" multiple >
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
                                            <label strong style="font-size: 14px;color">Payment Type</label><label strong style="font-size: 14px;color:red;"> *</label>
                                            <div>
                                                <select class="form-control" id="paymenttype" name="paymenttype[]" multiple="multiple">
                                                    <option value='"Cash"'>Cash</option>
                                                    <option value='"Credit"'>Credit</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="paymenttype-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Item group</label><label strong style="font-size: 14px;color:red;"> *</label>
                                            <div>
                                                <select class="form-control" id="itemgroup" name="itemgroup[]" multiple="multiple">
                                                    <option value='"Local"'>Local</option>
                                                    <option value='"Imported"'>Imported</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="itemgroup-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <div class="row">
                                                &nbsp;
                                            </div>
                                            <div class="row">
                                                <button id="reportbutton" type="button" class="btn btn-info btn-sm"><i data-feather='file-text'></i>  View</button>
                                                <div style="width:5px;"></div>
                                                <div class="btn-group dropdown" id="exportdiv">
                                                    <button type="button" class="btn btn-info dropdown-toggle hide-arrow btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span> Print / Export </span><i class="fa fa-caret-down"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <button id="printtable" type="button" class="dropdown-item" ><i class="fa fa-print" aria-hidden="true"></i>  Print</button>
                                                        <button id="downloatoexcel" type="button"  class="dropdown-item"><i class="fa fa-file-excel" aria-hidden="true"></i> To Excel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-10 col-md-6 col-sm-12 mb-2">
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2">

                                            </div>
                                        </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="responsive-datatable" >
                                            <div class="col-12">
                                                <table id="saleReportDatatables" name="table" class="display responsive" cellspacing="0" style="width: 100%;">
                                                    <thead>
                                                        <tr style="display: none;" id="compinfotr">
                                                            <td colspan="12">
                                                                <table id="headertables"class="headerTable" style="border-bottom: 1px solid black; margin-top:-60px;" style="width:100%;">
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <tr id="titletr" style="display: none;">
                                                            <th colspan="12">
                                                                <h4><p style="text-align:center; margin:top:-10px;color:#00cfe8;font-family: 'Segoe UI', Verdana, Helvetica, Sans-Serif;"><b>General Sales Report</b></p></h4>
                                                            </th>
                                                        </tr>
                                                        <tr id="daterangetr" style="display: none;">
                                                            <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Date Range</label></td>
                                                            <th colspan="3" style="border: 1px solid black;"><label id="daterangehead" strong style="font-size: 14px;"></label></th>
                                                            <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Point of Sales</label></td>
                                                            <th colspan="5" style="border: 1px solid black;"><label id="pointofsaleshead" strong style="font-size: 14px;"></label></th>
                                                        </tr>
                                                        <tr id="paymenttr" style="display: none;">
                                                            <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Payment Type</label></td>
                                                            <th colspan="3" style="border: 1px solid black;"><label id="paymenttypehead" strong style="font-size: 14px;"></label></th>
                                                            <td colspan="2" style="border: 1px solid black;"><label strong style="font-size: 14px;">Item Group</label></td>
                                                            <th colspan="5" style="border: 1px solid black;"><label id="itemgrouphead" strong style="font-size: 14px;"></label></th>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="12" style="color:black; border-bottom-color: black;background-color:white;"></td>
                                                        </tr>
                                                            <tr style="color:white; border: 0.1px solid black;">
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Item Code</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Item Name</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Payment Type</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>UOM</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Point of sale</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Qty</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Price</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Discount</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Sub Total</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Tax 15%</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"><b>Total Price</b></th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr style="color: black;">
                                                            <th colspan="7" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total Cash Sales</h6></th>
                                                            <th id='cashdiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='cashsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='cashtax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='cashtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        </tr>
                                                        <tr style="color: black;">
                                                            <th colspan="7" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total Credit Sales</h6></th>
                                                            <th id='creditdiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='creditsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='credittax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='credittotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                        </tr>
                                                        <tr style="color: black;">
                                                            <th colspan="7" style="background:#f2f3f4;border: 0.1px solid black;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Grand Total</h6></th>
                                                            <th id='grandtotaldiscount' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='grandtotalsubtotal' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
                                                            <th id='grandtotaltax' style="background:#f2f3f4;color: black;border: 0.1px solid black;font-size:12px;"></th>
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
                    </div>
                </div>
        </section>
    </form>
    </div>

@endsection

@section('scripts')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
    // jQuery('#store').multiselect({
    //             columns: 1,
    //             placeholder: 'Select point of sales',
    //             search: true,
    //             selectAll: true
    //         });
    //         jQuery('#itemgroup').multiselect({
    //             columns: 1,
    //             placeholder: 'Select Item group',
    //             search: true,
    //             selectAll: true
    //         });

    //         jQuery('#itemgroup').multiselect({
    //             columns: 1,
    //             placeholder: 'Select Item group',
    //             search: true,
    //             selectAll: true
    //         });



var table;
$("#downloatoexcel").click(function(){
    $("#headertables").empty();
    var datefrom=$('#datefrom').val();
    var dateto=$('#dateto').val();
    let tbl = document.getElementById('saleReportDatatables');

    let footer = tbl.getElementsByTagName('tfoot')[0];
    footer.style.display = 'table-row-group';
    tbl.removeChild(footer);
    tbl.appendChild(footer);
    $("#saleReportDatatables").table2excel({
    name: "Worksheet Name",
    filename: "Generalsalesreportfrom"+datefrom+' to '+dateto, //do not include extension
    fileext: ".xls" // file extension
    });
});

function ExportToExcel(type, fn, dl) {
        var elt = document.getElementById('saleReportDatatables');
        var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
        return dl ?
            XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
            XLSX.writeFile(wb, fn || ('MySheetName.' + (type || 'xlsx')));
    }
$('#printtable').click(function(){
    var tr='<tr>'+
            '<td colspan="6" class="headerTitles" style="text-align:center;font-size:1.7rem;"><b>{{ $companyname }}</b></td>'+
            '<td rowspan="4" style="display: inline-block;float:left;width:10px;height:120px;table-layout: fixed;"></td>'+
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

    let tbl = document.getElementById('saleReportDatatables');
    let footer = tbl.getElementsByTagName('tfoot')[0];
    footer.style.display = 'table-row-group';
    let header = tbl.getElementsByTagName('thead')[0];
    header.style.display = 'table-row-group';
    tbl.removeChild(footer);
    tbl.appendChild(footer);
    var divToPrint=document.getElementById("saleReportDatatables");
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

    $('#daterangetr').hide();
    $('#titletr').hide();
    $('#paymenttr').hide();
    $('#compinfotr').hide();
    $("#headertables").empty();

});
$(document).ready(function() {
$('#responsive-datatable').hide();
$('#exportdiv').hide();
});
var $fr='';
var $tr='';
$(function() {
    var start = moment().subtract(29, 'days');
    var end = moment();
    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM DD, YYYY') + ' - ' + end.format('MMMM DD, YYYY'));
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

        document.multiselect('#paymenttype')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
        document.multiselect('#itemgroup')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
        document.multiselect('#store')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
        $('#printbutton').click(function(){
            var store=$('#store').val();
            var from=$('#datefrom').val();
            var to=$('#dateto').val();
            var paymenttype=$('#paymenttype').val();
            var itemgroup=$('#itemgroup').val();
            var registerForm = $("#salesbycustomereportform");
            var formData = registerForm.serialize();
            $.ajax({
                type: "GET",
                url: "{{ url('generalsalesprint') }}/"+from+'/'+to+'/'+paymenttype+'/'+itemgroup+'/'+store,
                success: function (response) {
                    if(response.status==true){
                        var w = window.open('about:blank');
                        w.document.open();
                        w.document.write(response.html);
                        w.document.close();
                    }
                }
            });
        });
        $(document).ready(function() {
    $('#reportbutton').click(function(){
    var registerForm = $("#salesbycustomereportform");
    var formData = registerForm.serialize();
    var store=$('#store').val();
    var from=$('#datefrom').val();
    var to=$('#dateto').val();
    var paymenttype=$('#paymenttype').val();
    var itemgroup=$('#itemgroup').val();
    var stores="";
    var itemgroups='';
    var paymenttypes='';
    if(store==''||paymenttype==''||itemgroup==''){
        toastrMessage('error','Please select all required field','Error');
    }
    else
    {
        $("#store :selected").each(function() {
            stores+=this.text+" , ";
        });
        $("#itemgroup :selected").each(function() {
            itemgroups+=this.text+" , ";
        });
        $("#paymenttype :selected").each(function() {
            paymenttypes+=this.text+" , ";
        });
        $('#daterangehead').html('<b>'+from+' to '+to+'</b>');
        $('#pointofsaleshead').html('<b>'+stores+'</b>');
        $('#itemgrouphead').html('<b>'+itemgroups+'</b>');
        $('#paymenttypehead').html('<b>'+paymenttypes+'</b>');

        var groupColumn = 2;
        table = $("#saleReportDatatables").DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive:true,
                paging: false,
                info: true,
                buttons: true,
                paging: false,
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-3 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: "{{ url('salesdetailreport') }}",
                    type:'GET',
                    data: function (data) {
                        data.params = {
                            store: store,
                            from: from,
                            to: to,
                            paymenttype: paymenttype,
                            itemgroup: itemgroup
                        }
                    }
                },
                columns: [
                    {data: "Code", className: 'Code',"sortable": false,width:"5%",},
                    {data: "Name", className: 'Name',"sortable": false,width:"25%"},
                    {data: "PaymentType", className: 'PaymentType',width:"5%"},
                    {data: "UOM", className: 'UOM',"sortable": false,width:"5%"},
                    {data: "StoreName", className: 'StoreName',"sortable": false,width:"10%"},
                    {data: "Quantity", className: 'Quantity',"sortable": false,width:"5%"},
                    {data: "UnitPrice", className: 'UnitPrice',"sortable": false,width:"10%"},
                    {data: "Discount", className: 'Discount',"sortable": false,width:"5%"},
                    {data: "SubTotal", className: 'SubTotal',"sortable": false,width:"5%",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {data: "Tax", className: 'Tax', "sortable": false,width:"5%"},
                    {data: "TotalPrice", className: 'TotalPrice',width:"5%","sortable": false },
                    {data: "Category", className: 'Category','visible':false}
                ],
                columnDefs: [
                        {
                            targets: [0,1,2,3,4,5,6,7,8,9,10,11],
                            createdCell: function (td, cellData, rowData, row, col){
                            $(td).css('border', '0.1px solid black');
                            $(td).css('color', 'black');
                            $(td).css('font-size', '12px');
                            $(td).css('background', 'white');
                        }
                    }],
                    fixedHeader: {
                        header: true,
                        headerOffset: $('.header-navbar').outerHeight(),
                        footer: true
                    },
                    order: [[2, 'asc'], [11, 'asc']],
                rowGroup: {
                startRender: function ( rows, group, level ) {
                var color = 'style="color:black"';
                if(level===0){
                    return $('<tr style="color:black" >')
                    .append('<th colspan="11" style="text-align:center;border: 0.1px solid black; background:#ccc;font-size:12px;"><b><center>' + group + ' Sales </center></b></th></tr>')
                }
                else{
                    return $('<tr style="color:black" >')
                    .append('<th colspan="11" style="text-align:left;border: 0.1px solid black; background:#f2f3f4;font-size:12px;"><b>Category of: ' + group + '</b></th></tr>')
                }
            },
            endRender: function ( rows, group, level ) {
                var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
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
                    var color = 'style="color:black"';
                    if(level===0){
                        return $('<tr ' + color + '/>')
                    .append('<th colspan="7" style="text-align:right;border: 0.1px solid black;background:#f2f3f4;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total '+group+' sales: ('+rows.count()+') item </h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalDiscount) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalSubTotal) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalTax) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalTotalprice) + '</h6></th>');
                    }
                    else{
                        return $('<tr ' + color + '/>')
                    .append('<th colspan="7" style="text-align:right;border: 0.1px solid black;background:#f2f3f4;"><h6 style="text-align: right;color:black;font-weight:bold;font-size:13px;">Total sales of : ' + group + ' ('+rows.count()+') item</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;font-size:12px;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalDiscount) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;font-size:12px;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalSubTotal) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;font-size:12px;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalTax) + '</h6></th>')
                    .append('<th style= "text-align: left;border: 0.1px solid black;background:#f2f3f4;font-size:12px;"><h6 style="font-size:13px;color:black;font-weight:bold;">' + numberendering(totalTotalprice) + '</h6></th>');
                    }
            },
            dataSrc: ['PaymentType', 'Category'],
        },
                "footerCallback": function ( row, data, start, end, display ) {
            var api = this.api(),data;
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            //discount total
            discountotal = api
                .column( 7 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            // Total over all pages
            total = api
                .column( 8 )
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
                .column( 10 )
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
                        }, 7 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        //credit discount
                        totaldiscountcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 7 )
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
                        }, 8 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // total of credit
                        totalcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 8 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // tax of cash
                        taxcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 9 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // tax of credit
                        taxcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 9 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                        // grand total cash
                        grandtotalcash = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Cash' ?
                                true : false;
                        }, 10 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                       // grand total Credit
                        grandtotalcredit = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().PaymentType === 'Credit' ?
                                true : false;
                        }, 10 )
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
                        $('#grandtotalsubtotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(total)+"</h6>");
                        $('#grandtotaltax').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(taxtotal)+"</h6>");
                        $('#grandtotaltotal').html("<h6 style='font-size:13px;color:black;font-weight:bold;'>"+numberendering(grandtotal)+"</h6>");

            }
        });


        $('#responsive-datatable').show();
        $('#exportdiv').show();
        table.on( 'draw', function () {
            var body = $( table.table().body() );
            body.unhighlight();
            body.highlight( table.search() );
        });

    }

});
        });
        function numformat(val){
        while (/(\d+)(\d{3})/.test(val.toString())){
        val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
        }
        return val;
    }

</script>

@endsection



