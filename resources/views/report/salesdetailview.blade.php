@extends('layout.app')
@section('title')
@endsection
@section('content')
<div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Sales Detail Report</h3>
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%;">
                                <div style="width:98%; margin-left:2%; margin-top:2%;">
                                    <div class="row">
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;color">Select Date Range</label>
                                            <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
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
                                                <div>
                                                    <label strong style="font-size: 14px;color">Point of Sales</label>
                                                </div>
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
                                                    <select class="form-control" id="paymenttype" multiple="multiple">
                                                        <option value='"Cash"'>Cash</option> 
                                                        <option value='"Credit"'>Credit</option>                 
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="paymenttype-error"></strong>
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
                                    </div>
                                </div>
                                 <div style="width:98%; margin-left:0%;"> 
                                    <?php //$report->render(); ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </section>
     </div>
       <!--Toast Start-->
       <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert" style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
            <div class="toast-body">
                <strong id="toast-massages"></strong>
                <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
   <!--Toast End-->
@endsection

@section('scripts')


<script type="text/javascript">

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
       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    }
}, cb);

cb(start, end);



});

$('#reportbutton').click(function()
{    
    var storeval=$('#store').val(); 
    var paymenttype=$('#paymenttype').val(); 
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
    else
    {   
    $( '#paymenttype-error' ).html('');
    $( '#pointofsale-error' ).html('');
    $( '#customer-error' ).html('');
    
    $.get('/salesdetailreportmain/'+$fr+'/'+$tr+'/'+storeval+'/'+paymenttype+'/'+customer  , function (data) 
    {
    var link='/salesdetailreportmain/'+$fr+'/'+$tr+'/'+storeval+'/'+paymenttype+'/'+customer;
    window.open(link, 'SalesDetail', 'width=1400,height=800,scrollbars=yes');
    });
    }

}); 

</script>

@endsection



