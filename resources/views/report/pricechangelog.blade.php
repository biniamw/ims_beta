@extends('layout.app1')
@section('title')
@endsection
@section('content')
    
        <div class="app-content content">
            <section id="responsive-datatable">
                <div class="row">
                    <div class="col-12">
                        <form id="batchupdateform">
                            {{ csrf_field() }}
                        <div class="card">
                            <div class="card-header border-bottom">
                                <h3 class="card-title">Price Update Log</h3>
                            </div>
                            <div style="width:98%; margin-left:1%; margin-top:1%;">
                            <div class="row">
                            
                                <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;color">Select Date Range<b style="color:red;"> *</b></label>
                                    <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 0.1px solid #ccc;">
                                        <i class="fa fa-calendar"></i>&nbsp;
                                        <span></span> <i class="fa fa-caret-down"></i>
                                        <input type="hidden" name="from" id="datefrom">
                                        <input type="hidden" name="to" id="dateto">
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Group <b style="color:red;">*</b> </label>
                                
                                        <select class="selectpicker form-control" name="itemGroup[]" id="batchgroup" multiple data-live-search="true" title="Select item group" data-style="btn btn-outline-secondary waves-effect">
                                            @can('Log-View-Local-Item')
                                            <option value='Local'>Local</option>
                                            @endcan
                                            @can('Log-View-Import-Item')
                                            <option value='Imported'>Imported</option>  
                                            @endcan
                                        </select>
                                    
                                    <span class="text-danger">
                                        <strong id="batchgroup-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Category <b style="color:red;">*</b> </label>
                                    
                                        <select class="selectpicker form-control" name="category[]" id="batchcategory" multiple data-live-search="true" title="Select category" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="category ({0})">
                                        
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->Name }}</option>
                                            @endforeach
                                        </select>
                                    
                                    <span class="text-danger">
                                        <strong id="batchcategory-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="">
                                    <label strong style="font-size: 14px;">Item <b style="color:red;">*</b> </label>
                                    
                                        <select class="selectpicker form-control" name="item[]" id="batchitem" multiple data-actions-box="true" data-live-search="true"  title="Select items" data-style="btn btn-outline-secondary waves-effect" data-selected-text-format="count" data-count-selected-text="Selected items ({0})">
                                        
                                        </select>
                                    
                                    <span class="text-danger">
                                        <strong id="batchitem-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-12 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Plus/Minus <b style="color:red;">*</b></label>
                                    <select class="selectpicker  form-control" name="increaseDescrease[]" id="increaseDescrease" multiple title="Select values" data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-show-subtext="true" >
                                        <option value="1" data-content="<i class='fa fa-plus'></i> Plus">Plus</option>
                                        <option value="2" data-content="<i class='fa fa-minus'></i> Minus">Minus</option>
                                        
                                    </select>
                                    <span class="text-danger">
                                        <strong id="increaseDescrease-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-8 col-md-12 col-sm-12 mb-2"></div>
                                <div class="col-xl-4 col-md-12 col-sm-12 mb-2" id="itemlogbuttondiv" style="text-align: right; display:none;">
                                                @can('Log-View-Local-Item-Cost')
                                                <input type="hidden" name="localpermission" id="localpermission" value="1">
                                                @endcan 
                                                @can('Log-View-Import-Item-Cost')
                                                <input type="hidden" name="importpermission" id="importpermission" value="1">
                                                @endcan 
                                            <button type="button" id="itemlogbutton" class="btn btn-info btn-sm waves-effect waves-float waves-light">
                                                <i data-feather='eye'></i>
                                                <span id="loadid"></span>
                                                <span id="saveid">View</span>
                                            
                                            </button>

                                            <div class="btn-group" id="exportdiv" style="display: none;">
                                                <button type="button" id="itemlogprintbutton" class="btn btn-info btn-sm waves-effect waves-float waves-light">
                                                    <i data-feather='printer'></i>
                                                    <span>Print</span>
                                                </button>
                                            
                                                    <button type="button" id="buttontoogle" class="btn btn-info btn-sm dropdown-toggle dropdown-toggle-split waves-effect waves-float waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="sr-only">Toggle Dropdown</span>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right" id="toglediv">
                                                        <div class="dropdown-item disabled"><b>Export to</b></div>
                                                        <a class="dropdown-item topdf"><i data-feather='printer'></i>Pdf</a>
                                                        <a class="dropdown-item toexcell"><i data-feather='file-text'></i>Excell</a>
                                                    </div>
                                                
                                            </div>
                                </div>
                                
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
            <section id="responsive-datatable">
                <div class="row">
                    <div class="col-12">
                        <div class="card" id="card-block">
                            <div class="card-datatable" id="itemlogtablediv">
                                <div style="width:100%;">
                                    <div class="row" id="printable">
                                    
                                    
                                    <div class="col-xl-12 col-md-6 col-sm-12 mb-2" >
                                        <div style="width: 100%;">
                                            <div class="table-responsive">
                                            <table id="itemlogtable" class="display" cellspacing="0" style="width: 100%">
                                                    <thead>
                                                        <tr id="compinfotr">
                                                            <td colspan="14">
                                                                <table id="headertables"class="headerTable" style="border-bottom: 1px solid black; margin-top:-60px;" style="width:100%;">
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td id="daterangetr" colspan="14" style="display: none;">
                                                                <h4><p style="text-align:center; margin:top:-10px;color:#00cfe8;font-family: 'Segoe UI', Verdana, Helvetica, Sans-Serif;"><b>Item Price update Logs</b></p></h4>
                                                            </td>
                                                        </tr>
                                                        <tr id="titletr" style="display: none;">
                                                            <td colspan="5" style="border: 1px solid black;"><label strong style="font-size: 14px;">Date Range</label></td>
                                                            <td colspan="5" style="border: 1px solid black;"><label strong style="font-size: 14px;">Item Group</label></td>
                                                            <td colspan="4" style="border: 1px solid black;"><label strong style="font-size: 14px;">Type</label></td>
                                                        </tr>
                                                        <tr id="paymenttr" style="display: none;">
                                                            <td colspan="5" style="border: 1px solid black;"><label id="daterangelbl" strong style="font-size: 14px;"></label></td>
                                                            <td colspan="5" style="border: 1px solid black;"><label id="itemgrouplbl" strong style="font-size: 14px;"></label></td>
                                                            <td colspan="4" style="border: 1px solid black;"><label id="typelbl" strong style="font-size: 14px;"></label></td>
                                                        </tr>
                                                        <tr><td colspan="14"></td></tr>
                                                        <tr>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">#</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Group</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Item Code</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Item Name</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">SKU No</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Cost</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Ret Price</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Ws Price</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">New Ret Price</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">New Ws Price</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Plus/Minus</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Percent</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Changed By</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Date</th>
                                                            <th style="color:white; border: 0.1px solid white;background-color:#00cfe8;">Category</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                    <tfoot>
                                                        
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
                </div>
            </section>
        </div>
    
@endsection

@section('scripts')
    <script type="text/javascript">
    $('.toexcell').click(function() {
        var datefrom=$('#datefrom').val();
        var dateto=$('#dateto').val();
        $("#itemlogtable").table2excel({
        name: "Worksheet Name",
        filename: "priceupdatelog"+datefrom+' to '+dateto, //do not include extension
        fileext: ".xls" // file extension
        });
    });
    $('#itemlogprintbutton').click(function() {
        var tr='<tr>'+
                '<td colspan="6" class="headerTitles" style="text-align:center;font-size:1.7rem;"><b>{{ $companyname }}</b></td>'+
                '<td rowspan="4" style="float:right;width:150px;height:120px;"><img src="{{ asset("storage/Logo/202206021241.png") }}" alt="avatar"></td>'+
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
                // let tbl = document.getElementById('itemlogtable');
                // let header = tbl.getElementsByTagName('thead')[0];
                // header.style.display = 'table-row-group';

        var divToPrint=document.getElementById("itemlogtable");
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
    $(function () {
            cardSection = $('#card-block');
        });
        $('#itemlogbutton').click(function() {
            var from=$('#datefrom').val();
            var to=$('#dateto').val();
            var group=$('#batchgroup').val();
            var category=$('#batchcategory').val();
            var item=$('#batchitem').val();
            var type=$('#increaseDescrease').val();
            var itemgroups='';
            var types='';
            $("#batchgroup :selected").each(function() {
            itemgroups+=this.text+" , ";
            });
            $("#increaseDescrease :selected").each(function() {
                types+=this.text+" , ";
            });
            
            $('#daterangelbl').html('<b>'+from+' to '+to+'</b>');
            $('#itemgrouplbl').html('<b>'+itemgroups+'</b>');
            $('#typelbl').html('<b>'+types+'</b>');

            var itemtable = $("#itemlogtable").DataTable({
            processing: true,
            serverSide: true,
            paging: false,
            searching: true,
            destroy:true,
            
            language: {
                        search: '',
                        searchPlaceholder: "Search here"
                    },
            "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
            ajax: {
                        
                        url: "{{ url('getpricelog') }}/"+from+"/"+to+"/"+group+"/"+type,
                        type: 'POST',
                        data:{
                            category: $('#batchcategory').val(),
                            item: $('#batchitem').val(),
                        },
                        beforeSend: function () {
                            $('#itemlogbutton').prop('disabled',true);
                            $('#loadid').addClass('spinner-border spinner-border-sm');
                            $('#saveid').addClass('sml-25 align-middle').text('Please wait...');
                            cardSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                
                                css: {
                                backgroundColor: 'transparent',
                                color: '#fff',
                                border: '0'
                                },
                                overlayCSS: {
                                opacity: 0.5
                                }
                    });
                        },
                    complete: function () {
                            $('#itemlogbutton').prop('disabled',false);
                            $('#loadid').removeClass('spinner-border spinner-border-sm');
                            $('#saveid').text('View');
                            cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                },
                            
                    });
                    },

                    },
                    columns: [
                        {
                    data:'DT_RowIndex'
                    },
                        {
                            data: "itemGroup",
                        
                        },
                        {
                            data: "Code",
                            
                        },
                        {
                            data: "Name",
                        
                        },
                        {
                            data: "SKUNumber",
                            
                        },
                        {
                            data: "MaxCost",
                            
                        },
                        {
                            data: "retailprice",
                            
                        },
                        {
                            data: "wholesaleprice",
                            
                        },
                        {
                            data: "newretailprice",
                            
                        },
                        {
                            data: "newwholesaleprice",
                        
                        },
                        
                        {
                            data: "incrdcr",
                            
                        },
                        {
                            data: "percent",
                            
                        },
                        {
                            data: "changedby",
                            
                        },
                        {
                            data: "created_at",
                            
                        
                        },
                        {
                            data: "CatergoryName",
                            visible:false,
                            
                        },
                        
                ],
                
                fixedHeader: {
                        header: true,
                        
                        headerOffset: $('.header-navbar').outerHeight(),
                    },
                columnDefs: [  {
                            targets: [0,1,2,3,4,5,6,7,8,9,10,11,12,13],
                            createdCell: function (td, cellData, rowData, row, col){
                            $(td).css('border', '0.1px solid black');
                            $(td).css('color', 'black');
                            $(td).css('font-size', '12px');
                            $(td).css('background', 'white');
                        }
                    },{
                        targets:5,
                        
                        render: function(data,type,row){
                            var localpermission=$('#localpermission').val()||0;
                            var importpermission=$('#importpermission').val()||0;
                            if(row.itemGroup=="Local"){
                            
                                if(localpermission==1){
                                    if(data==0){
                                        return "";
                                    }
                                    else{
                                        return "<span class='badge badge-light-success'>"+data+"</span>";
                                    }
                                    
                                }
                                else{
                                    return "<span class='badge badge-light-danger'>Access Denied</span>";
                                }
                            }
                            else{
                                if(importpermission==1){
                                    if(data==0){
                                        return "";
                                    } else{
                                        return "<span class='badge badge-light-success'>"+data+"</span>";
                                    }
                                    
                                }
                                else{
                                    return "<span class='badge badge-light-danger'>Access Denied</span>";
                                }
                            }
                        
                        }
                    },
                    {
                        targets:6,
                        render: function(data,type,row){
                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;

                            return numberendering(data);
                        
                        }
                    },
                    {
                        targets:7,
                        render: function(data,type,row){
                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                            return numberendering(data);
                        }
                    },
                    {
                    targets:8,
                    render: function(data,type,row){
                        var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                        if(row.percent==0){
                            var dt=numberendering(data);
                            if(data!=0){
                                if(row.newretailprice>row.retailprice){
                                
                                        return "<span class='badge badge-light-success'>"+dt+"</span>";
                                    }
                                    else{
                                        return "<span class='badge badge-light-warning'>"+dt+"</span>";
                                    }
                            }
                            else{
                                return "";
                            }
                        

                        }
                        else{
                        
                        if(row.incrdcr==1){
                            
                                    var dt=numberendering(data);
                            return "<span class='badge badge-light-success'>"+dt+"</span>";
                                
                                
                            
                        }
                        else if(row.incrdcr==2){
                            
                                var dt=numberendering(data);
                            return "<span class='badge badge-light-warning'>"+dt+"</span>";
                        }
                        else{
                            return data;
                        }
                        }
                        
                    }
                },{
                    targets:9,
                    render: function(data,type,row){
                        var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                        if(row.percent==0){
                            var dt=numberendering(data);
                            if(data!=0){
                                if(row.newwholesaleprice>row.wholesaleprice){
                                    return "<span class='badge badge-light-success'>"+dt+"</span>";
                                    }
                                    else{
                                        return "<span class='badge badge-light-warning'>"+dt+"</span>";
                                    }
                            }
                            else{
                                return "";
                            }
                            
                        }
                        else{
                            if(row.incrdcr==1){
                            
                                var dt=numberendering(data);
                            return "<span class='badge badge-light-success'>"+dt+"</span>";
                        }
                            else if(row.incrdcr==2){
                                
                                    var dt=numberendering(data);
                                    return "<span class='badge badge-light-warning'>"+dt+"</span>";
                            }
                            else{
                                return data;
                            }
                        }
                        
                    }
                },
                    {
                    targets:10,
                    render: function(data,type,row){
                        if(row.percent==0){
                            var retype='';
                            var wstype='';
                            if(row.newretailprice!=0){
                                    if(row.newretailprice>row.retailprice){
                                            retype='+';
                                        }
                                        else if(row.newretailprice<row.retailprice){
                                            retype='-';
                                        }
                            }
                        
                            if(row.newwholesaleprice!=0){
                                if(row.newwholesaleprice>row.wholesaleprice){
                                wstype='+';
                                }

                                else if(row.newwholesaleprice<row.wholesaleprice){
                                    wstype='-';
                                }
                            }
                            

                            return "<span class='badge badge-light-primary'>"+retype+" "+wstype+"</span>";
                        }
                        else{
                            if(data==1){
                            return "<span class='badge badge-light-success'>+plus</span>";
                            
                            }
                            else if(data==2){
                                return "<span class='badge badge-light-warning'>-minus</span>";
                            }
                            else{
                                return "";
                            }
                        }
                        
                    }
                    
                },{
                    targets:11,
                    render: function(data,type,row){
                        if(row.incrdcr==1){
                            if(data!=0){
                                return "<span class='badge badge-light-success'>"+data+"%</span>";
                            }
                            else{
                                return "<span class='badge badge-light-primary'>Manual</span>";
                            }
                            
                        }
                        else if(row.incrdcr==2){
                            if(data!=0){
                                return "<span class='badge badge-light-warning'>"+data+"%</span>";
                            }
                            else{
                                return "<span class='badge badge-light-primary'>Manual</span>";
                            }
                            
                        }
                        else{
                            return "";
                        }
                    }
                },
                {
                    targets:13,
                    render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD hh:mm:ss');
                        }
                }],
                order: [[14, 'asc'],[3,'asc'],[13,'desc']],
                rowGroup: {
                    startRender: function ( rows, group, level ) {
                        var color = 'style="color:black"';
                        if(level===0){
                            return $('<tr style="color:black" >')
                            .append('<th colspan="14" style="text-align:center;border: 0.1px solid black; background:#ccc;font-size:12px;"><b><center> Category Name:- ' + group + '</center></b></th></tr>')
                        }
                        else{
                            return $('<tr style="color:black" >')
                    .append('<th colspan="14" style="text-align:left;border: 0.1px solid black; background:#f2f3f4;font-size:12px;"><b>Item Name:- ' + group + '</b></th></tr>')
                        }
                    },
                    dataSrc: ['CatergoryName','Name'],
                },
        

        });
        itemtable.on( 'draw', function () {
            var body = $( itemtable.table().body() );
            body.unhighlight();
            body.highlight( itemtable.search() );
            });

        
            $('#itemlogtablediv').show();
            $('#exportdiv').show();
        
        });
    $('#batchcategory').on ('change', function () {
        var cate=$('#batchcategory').val()||0;
        $("#batchitem").attr('disabled',false);
        $('#batchitem').selectpicker('refresh');
            $('#batchitem').empty();
            var registerForm = $("#batchupdateform");
            var formData = registerForm.serialize();
        if(cate!=0){
            $.ajax({
                    type: "POST",
                    url: "getbatchitemlog",
                    data: formData,
                    dataType: "json",
                    success: function (response) {
                        if(response.errors){
                            if(response.errors.itemGroup){
                                $('#batchgroup-error').html(response.errors.itemGroup[0]);
                                $('#batchcategory').val(null).trigger('change');
                            }
                        }else{
                            $.each(response.items, function (index, value) { 
                            var optionedit = "<option value='"+value.id+"'>"+value.Code+","+value.Name+","+value.SKUNumber+"</option>";
                            $("#batchitem").append(optionedit);
                        });
                        $('#batchitem').selectpicker('refresh');
                        }
                        
                    }
                });
        }

    });

    $('#batchgroup').on ('change', function () {
            $('#batchgroup-error').html('');
            $("#batchcategory").attr('disabled',false);
            $('#batchcategory').selectpicker('refresh');
        });
        $('#batchitem').on ('change', function () {
            $("#increaseDescrease").attr('disabled',false);
            $('#increaseDescrease').selectpicker('refresh');
        });
        $('#increaseDescrease').on ('change', function () {
            $('#itemlogbuttondiv').show();
        });
    $(document).ready(function () {
        $("#batchcategory").attr('disabled',true);
        $('#batchcategory').selectpicker('refresh');
        $("#batchitem").attr('disabled',true);
        $('#batchitem').selectpicker('refresh');
        $("#increaseDescrease").attr('disabled',true);
        $('#increaseDescrease').selectpicker('refresh');
        //$('#itemlogbuttondiv').show();
        // $('#toglediv').hide();
        // $('#buttontoogle').hide();
        
        
        $('#itemlogtablediv').hide();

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
        

    });   

    </script>
@endsection
