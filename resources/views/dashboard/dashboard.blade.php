@extends('layout.app1')
@section('title')
@endsection
@section('content')
    @can('ItemMovement-View')
        <div class="app-content content">
            <section id="responsive-datatable">
                <form id="dashboardform">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">Last 7 day sales</h4>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="reload" onclick="getSalesfn()"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <canvas id="chart" height="75"></canvas>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">Customer & Supplier</h4>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="reload" onclick="getsuppfn()"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <table class="table-sm" style="width: 100%;">
                                                                <tr>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="customersval"></label></br>
                                                                        <label style="font-size: 12px;">Customers</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="supplierval"></label></br>
                                                                        <label style="font-size: 12px;">Suppliers</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="customersuppval"></label></br>
                                                                        <label style="font-size: 12px;">Customers & Suppliers</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="foreignersupp"></label></br>
                                                                        <label style="font-size: 12px;">Foreigner Suppliers</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="personsval"></label></br>
                                                                        <label style="font-size: 12px;">Persons</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="blacklistval"></label></br>
                                                                        <label style="font-size: 12px;">Blacklist</label>
                                                                    </td>
                                                                    <td style="width:14%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="inactiveval"></label></br>
                                                                        <label style="font-size: 12px;">Inactive & Blocked</label>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">Items</h4>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="reload" onclick="getItemfn()"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <table class="table-sm" style="width: 100%;">
                                                                <tr>
                                                                    <td style="width:33%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="localitemval"></label></br>
                                                                        <label style="font-size: 12px;">Local</label>
                                                                    </td>
                                                                    <td style="width:33%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="importeditemval"></label></br>
                                                                        <label style="font-size: 12px;">Imported</label>
                                                                    </td>
                                                                    <td style="width:33%;text-align:center;">
                                                                        <label style="font-size: 30px;font-weight:bold;" id="inactiveitemval"></label></br>
                                                                        <label style="font-size: 12px;">Inactive</label>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    @endcan
@endsection

@section('scripts')
<script type="text/javascript">

    $(function () {
        cardSection = $('#page-block');
    });

    $(function () {
        storeSection = $('#storediv');
    });

    $(function () {
        itemSection = $('#itemdiv');
    });

    $(document).ready(function() {
        $("#collapse1").collapse('show');
        $("#collapse2").collapse('show');
        $("#collapse3").collapse('show');
        getsuppfn();
        getItemfn();
        getSalesfn();
    });

    var getsuppfn = function(){
        var registerForm = $("#dashboardform");
        var formData = registerForm.serialize();
        $.ajax({
            url: '/getcustomersuppcnt',
            type:'POST',
            data:formData,
            success:function(data)
            {
                $.each(data.query, function(index, value) {
                    $('#supplierval').html(numformat(value.SupplierCount));
                    $('#customersval').html(numformat(value.CustomerCount));
                    $('#customersuppval').html(numformat(value.CustomerSuppCount));
                    $('#foreignersupp').html(numformat(value.ForeignSupplierCount));
                    $('#personsval').html(numformat(value.PersonCount));
                    $('#blacklistval').html(numformat(value.BlackListCount));
                    $('#inactiveval').html(numformat(value.InactiveCount));
                });
            },
        });
    }

    var getItemfn = function(){
        var registerForm = $("#dashboardform");
        var formData = registerForm.serialize();
        $.ajax({
            url: '/getitemcnt',
            type:'POST',
            data:formData,
            success:function(data)
            {
                $.each(data.query, function(index, value) {
                    $('#localitemval').html(numformat(value.LocalCount));
                    $('#importeditemval').html(numformat(value.ImportedCount));
                    $('#inactiveitemval').html(numformat(value.InactiveCount));

                });
            },
        });
    }

    var ctx_live = document.getElementById("chart");
    var dataFirst={};
    var dataFirst1={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst2={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst3={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst4={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst5={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst6={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst7={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst8={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst9={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst10={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var dataFirst11={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
    var mainData="";
    var chartOptions ="";
    var lineChart ="";
    var pos="";
    var colorsval="#00cfe8";
    var storeids=0;
    var subtotals=[0,0,0,0,0,0,0];
    var subtotals1=[];
    var subtotals2=[];
    var subtotals3=[];
    var dates=[];
    var compdate=[];
    var dt=[];
    var linecolor=["#00cfe8","#7367f0","#28c76f","#ff9f43","#ea5455","#2554C7","#728C00","#CD7F32","#FA8072","#872657","#93917C"];
    var idx=0;
    var cidx=18;
    var crdate="";
    var subtotalidx=0;
    var subtotalvalcomp=0;
    var subtotalcomp=0;
    var getSalesfn = function(){
        var registerForm = $("#dashboardform");
        var formData = registerForm.serialize();
        $.ajax({
            url: '/getsalescnt',
            type:'POST',
            data:formData,
            success:function(data)
            {
                idx=0;
                dataFirst1={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst2={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst3={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst4={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst5={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst6={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst7={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst8={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst9={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst10={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                dataFirst11={label:"",borderColor:"#FFFFFF",foreColor:"#FFFFFF"};
                storeids=0;
                cidx=18;
                colorsval="#00cfe8";
                subtotals=[0,0,0,0,0,0,0];
                $.each(data.query, function(index, value) {
                    subtotalvalcomp=value.LastDaysTotal;
                    if(parseInt(storeids)==parseInt(value.StoreId)){
                        window["dataFirst" + idx ] = {   //using a dynamic variable assignment to every POS
                            label: value.POS,
                            data: subtotals,
                            lineTension: 0,
                            fill: false,
                            borderColor: colorsval
                        };
                    }
                    if(parseInt(storeids)!=parseInt(value.StoreId)){
                        idx+=1;
                        cidx+=32;
                        if(parseInt(storeids)!=0){
                            subtotals=[0,0,0,0,0,0,0];
                            colorsval=linecolor[idx];
                        }    
                    }
                    storeids=value.StoreId;
                    var nxtdate=moment(value.CreatedDate,"YYYY-MM-DD").format('MMM-DD-YYYY');
                    compdate.push(value.CreatedDate);
                    var idxval = unique(compdate.sort()).indexOf(value.CreatedDate);
                    subtotals[idxval]=value.SubTotal;
                    dates.push(nxtdate);
                });
                
                if(parseFloat(subtotalidx)==0||parseFloat(subtotalvalcomp)!=parseFloat(subtotalcomp)){
                    mainData = {
                        labels: unique(dates.sort()),
                        datasets: [dataFirst1,dataFirst2,dataFirst3,dataFirst4,dataFirst5,dataFirst6,dataFirst7,dataFirst8,dataFirst9,dataFirst10,dataFirst11]
                    };
                    chartOptions = {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                filter: function( item, chart){                   
                                    if (item.text == "undefined" || item.text == "") {
                                    return false;
                                    }else{
                                    return item;
                                    }
                                },
                                boxWidth: 20,
                                fontColor: 'black'
                            }
                        }
                    };
                    lineChart = new Chart(ctx_live, {
                        type: 'line',
                        data: [],
                        options: []
                    });
                    lineChart.destroy();
                    lineChart = new Chart(ctx_live, {
                        type: 'line',
                        data: mainData,
                        options: chartOptions
                    });
                    subtotalidx+=1;
                    subtotalcomp=subtotalvalcomp;
                }
            },
        });
    }

    function unique(array)
    {
        var unique_arr=[];
        array.forEach(function(i,e)
        {
            if(unique_arr.indexOf(i)===-1) unique_arr.push(i);
        });
        return unique_arr;
    }

    var ctx_live = document.getElementById("chart");


    setInterval(getsuppfn, 3000);
    setInterval(getItemfn, 3000);
    setInterval(getSalesfn, 3000);
  
    function numformat(val){
        while (/(\d+)(\d{3})/.test(val.toString())){
            val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
        }
        return val;
    }


</script>
@endsection