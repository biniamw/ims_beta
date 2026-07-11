@extends('layout.app1')
@section('title')
@endsection
@section('content')
<div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Sales Deduct Withold & VAT Report</h3>
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%;">
                                <div style="width:98%; margin-left:2%; margin-top:2%;">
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
                                                <select class="form-control" id="customer" multiple="multiple">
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
                                                <select class="form-control" id="store" multiple="multiple">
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
                                            <select class="form-control" id="paymenttype" multiple="multiple" >
                                                    <option value='"Cash"'>Cash</option>
                                                    <option value='"Credit"'>Credit</option>
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                                <strong id="paymenttype-error"></strong>
                                                </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Settlement Status</label>
                                            <div>
                                            <select class="form-control" id="status" multiple="multiple" >
                                                    <option value='1'>Settled</option>
                                                    <option value='0'>Not Settled</option>
                                                </select>
                                                </div>
                                                <span class="text-danger">
                                            <strong id="status-error"></strong>
                                            </span>
                                        </div>
                                        </div>
                                        <div class="row">
                                        <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                            {{-- <div class="row">
                                                <button id="reportbutton" type="button" class="btn btn-info btn-sm"><i data-feather='refresh-ccw'></i>  Load</button>
                                            </div> --}}
                                            <div style="text-align: right;">
                                                <button id="reportbuttonsalededuct" type="button" class="btn btn-info btn-sm"><i data-feather='file-text'></i>  View</button>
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
        <section id="responsive-datatable">
            <div class="row" id="printablediv">
                <div class="col-12">
                                            <table id="salesdeductdatable" class="display" style="width: 100%;color:black;">
                                                <thead>
                                                    {{-- <tr>
                                                        <td colspan="12">
                                                            <h4><p style="text-align:center; margin:top:-10px;color:#00cfe8;font-family: 'Segoe UI', Verdana, Helvetica, Sans-Serif;"><b>Sales deduct withold and vat report</b></p></h4>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="border: 1 px solid black;"><label strong style="font-size: 14px;">Date Range</label></td>
                                                        <td colspan="4"><label id="daterangehead" strong style="font-size: 14px;"></label></td>
                                                        <td colspan="2"><label strong style="font-size: 14px;">Point of Sales</label></td>
                                                        <td colspan="4"><label id="pointofsaleshead" strong style="font-size: 14px;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><label strong style="font-size: 14px;">Payment Type</label></td>
                                                        <td colspan="4"><label id="paymenttypehead" strong style="font-size: 14px;"></label></td>
                                                        <td colspan="2"><label strong style="font-size: 14px;">Status</label></td>
                                                        <td colspan="4"><label id="statushead" strong style="font-size: 14px;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="12" style="color:black; border-bottom-color: black;background-color:white;"></td>
                                                    </tr> --}}
                                                        <tr style="color:white; border: 1px solid white;">
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Customer Code</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Customer Name</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Tin No</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Payment Type</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Store </th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Voucher No</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Withold Amount</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Withold No</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Vat Amount</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Vat No</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Date</th>
                                                        <th style="color:white; border: 1px solid white;background-color:#00cfe8;">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr></tr>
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
    </div>
    <!--Toast Start-->
<!--Toast End-->
@endsection

@section('scripts')

<script type="text/javascript">

$(document).ready(function() {
$('#printablediv').hide();
});
var $fr='';
var $tr='';
document.multiselect('#store')
		.setCheckBoxClick("checkboxAll", function(target, args) {
        })
		.setCheckBoxClick("1", function(target, args) {
		});
        document.multiselect('#paymenttype')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
        document.multiselect('#status')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
        document.multiselect('#customer')
		.setCheckBoxClick("checkboxAll", function(target, args) {
		})
		.setCheckBoxClick("1", function(target, args) {
		});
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
$('#reportbuttonsalededuct').click(function(){
    var customer=$('#customer').val();
    var store=$('#store').val();
    var from=$('#datefrom').val();
    var to=$('#dateto').val();
    var paymenttype=$('#paymenttype').val();
    var status=$('#status').val();
    var stores='';
    var paymenttypes='';
    var statuss='';
    if(customer==''||store==''||paymenttype==''||status==''){
        toastrMessage('error','Please select all required field','Error');
    }
    else{
        // $("#store :selected").each(function() {
        //     stores+=this.text+" , ";
        // });
        // $("#paymenttype :selected").each(function() {
        //     paymenttypes+=this.text+" , ";
        // });
        // $("#status :selected").each(function() {
        //     statuss+=this.text+" , ";
        // });
        // $('#daterangehead').html('<b>'+from+' to '+to+'</b>');
        // $('#pointofsaleshead').html('<b>'+stores+'</b>');
        // $('#statushead').html('<b>'+statuss+'</b>');
        // $('#paymenttypehead').html('<b>'+paymenttypes+'</b>');
        var table = $("#salesdeductdatable").DataTable({
        processing:true,
        serverSide: true,
        destroy:true,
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
                url: 'witholdandvatreporttable/' + from + '/' + to + '/' + paymenttype + '/' + status + '/' +store,
                type: 'POST',
                data:{
                    customer: $('#customer').val(),
                        },
            },
            columns: [
                {data: "CustomerCode", className: 'CustomerCode'},
                {data: "CustomerName", className: 'CustomerName'},
                {data: "TIN", className: 'TIN'},
                {data: "PaymentType", className: 'PaymentType'},
                {data: "StoreName", className: 'StoreName'},
                {data: "VoucherNumber", className: 'VoucherNumber'},
                {data: "WitholdAmount", className: 'WitholdAmount',render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {data: "witholdNumber", className: 'witholdNumber'},
                {data: "Vat", className: 'Vat',render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {data: "vatNumber", className: 'vatNumber'},
                {data: "CreatedDate", className: 'CreatedDate'},
                {data: "SettlementStatus", className: "SettlementStatus"},
            ],
            fixedHeader: {
                        header: true,
                        footer: true,
                        headerOffset: $('.header-navbar').outerHeight()
                    },
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                if (aData.SettlementStatus == "Settled")
                {
                    $(nRow).find('td:eq(11)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                }
                else{
                    $(nRow).find('td:eq(11)').css({"color": "#f6c23e", "font-weight": "bold","text-shadow":"1px 1px 10px #f6c23e"});
                }
            },
            buttons: true,
            ordering:false,
            paging:false,
            info:true,
            "order": [[ 2, 'asc' ]],
            columnDefs: [
                        {
                            targets: [0,1,2,3,4,5,6,7,8,9,10,11],
                            createdCell: function (td, cellData, rowData, row, col){
                            $(td).css('border', '0.1px solid black');
                            $(td).css('color', 'black');
                            $(td).css('font-size', '12px');
                            // if(cellData=="Not Settled"){
                            // }
                        }
                    }],
                    rowGroup: {
                        startRender: function ( rows, group, level ) {
                var color = 'style="color:black;font-weight:bold;"';
                if(level===0){
                    return $('<tr ' + color + '/>')
                    .append('<td colspan="12" style="text-align:center;border:1px solid;background:#ccc; font-size:12px;">' + group + '</td>')
                        }
                        else{
                            return $('<tr ' + color + '/>')
                    .append('<td colspan="12" style="text-align:left;border:1px solid;background:#f2f3f4;font-size:12px;">Customer: ' + group + '</td>')
                        }

            },
            endRender: function ( rows, group ) {
                var intVal = function ( i ) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '')*1 :
                            typeof i === 'number' ?
                                    i : 0;
                    };
                    var totalwithold = rows
                    .data()
                    .pluck('WitholdAmount')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalvat = rows
                    .data()
                    .pluck('Vat')
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                var color = 'style="color:black;font-weight:bold;"';
                return $('<tr ' + color + '/>')
                    .append('<td colspan="6" style="text-align:right;border:1px solid;background:#ccc;font-size:12px;">Total: ' + group + ' ('+rows.count()+') sales</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;font-size:12px;">' + numformat(totalwithold.toFixed(2)) + '</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;">'  + '</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;font-size:12px;">' + numformat(totalvat.toFixed(2)) + '</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;">'  + '</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;">'  + '</td>')
                    .append('<td style= "text-align: right;border:1px solid;background:#ccc;">'  + '</td>');
            },
                        dataSrc:['SettlementStatus','CustomerName']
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
                        // calculate grand total values
                        grandtotalwithold = api
                        .column( 6 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );
                        grandtotalvat = api
                        .column( 8 )
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );
                        // calclulate settled and not settled amount
                    totalwitholdsettled = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().SettlementStatus === "Settled" ?
                                true : false;
                        }, 6)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                        totalvatsettled = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().SettlementStatus === "Settled" ?
                                true : false;
                                console.log('st='+SettlementStatus);
                        }, 8)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                        totalwitholdnotsettled = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().SettlementStatus === "Not Settled" ?
                                true : false;
                        }, 6)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                        totalvatnotsettled = api
                        .cells( function ( index, data, node ) {
                            return api.row( index ).data().SettlementStatus === "Not Settled" ?
                                true : false;
                        }, 8)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                var tf='<tr style="color:black;"><td colspan="6" class="text-right" style="background:#f2f3f4;color: black; font-weight:bold;border: 1px solid black;font-size:12px;">Total settled:</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;">'+numformat(totalwitholdsettled.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4; border: 1px solid black;font-size:12px;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4; border: 1px solid black;font-size:12px;">'+numformat(totalvatsettled.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4; border: 1px solid black;font-size:12px;"></td>'+
                '</tr>'+
                '<tr style="color:black;"><td colspan="6" class="text-right" style="color: black; background:#f2f3f4; font-weight:bold; border: 1px solid black;font-size:12px;">Total not settled</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;">'+numformat(totalwitholdnotsettled.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;">'+numformat(totalvatnotsettled.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4; border: 1px solid black;"></td>'+
                '</tr>'+
                '<tr style="color:black;"><td colspan="6" class="text-right" style="color: black; background:#f2f3f4; font-weight:bold;border: 1px solid black;font-size:12px;">Grand deduct amount</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;">'+numformat(grandtotalwithold.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;font-size:12px;">'+numformat(grandtotalvat.toFixed(2))+'</td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4;border: 1px solid black;"></td>'+
                '<td style="text-align: right; font-weight:bold; color:black; background:#f2f3f4; border: 1px solid black;"></td>'+
                '</tr>';

                $(table.table().footer()).empty().append(tf);
                    },

    });
    $('#printablediv').show();
            table.on( 'draw', function () {
            var body = $( table.table().body() );
            body.unhighlight();
            body.highlight( table.search() );
        });
    }
});
$('#reportbutton').click(function()
{
    var storeval=$('#store').val();
    var paymenttype=$('#paymenttype').val();
    var status=$('#status').val();
    var customer=$('#customer').val();

     if(customer=='')
     {
        $( '#customer-error' ).html('Customer is required');
     }
     else if(storeval=='')
     {
     $( '#pointofsale-error' ).html('Point of sale is required');
     }
     else if(paymenttype=='')
     {
        $( '#paymenttype-error' ).html('Payment type is required');
     }
     else if(status=='')
     {
        $( '#status-error' ).html('Item group is required');
    }

    else
    {
    $( '#paymenttype-error' ).html('');
    $( '#pointofsale-error' ).html('');
    $( '#status-error' ).html('');
    $( '#customer-error' ).html('');

    $.get('/witholdandvatreport/'+customer+'/'+$fr+'/'+$tr+'/'+storeval+'/'+paymenttype+'/'+status  , function (data)
    {
    var link='/witholdandvatreport/'+customer+'/'+$fr+'/'+$tr+'/'+storeval+'/'+paymenttype+'/'+status;
    window.open(link, 'Sales by Customer', 'width=1200,height=800,scrollbars=yes');
    });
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
