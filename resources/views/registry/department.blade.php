@extends('layout.app1')

@section('title')
@endsection

@section('content')

    @can('Department-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Department</h3>
                            <ul class="nav nav-tabs justify-content-end" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="TableView-tab" data-toggle="tab" href="#tableview" aria-controls="tableview" role="tab" aria-selected="false">Table View</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="HierarchyView-tab" data-toggle="tab" href="#hierarchyview" aria-controls="hierarchyview" role="tab" aria-selected="true" onclick="hierarchyviewFn()">Hierarchy View</a>                                
                                </li>
                            </ul>
                            @can('Department-Add')
                                <button type="button" class="btn btn-gradient-info btn-sm adddepartment" data-toggle="modal" data-target="#inlineForm">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tableview" aria-labelledby="tableview" role="tabpanel">
                                    <div style="width:98%; margin-left:1%;">
                                        <div>
                                            <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th style="display: none;"></th>
                                                        <th style="width:3%;">#</th>
                                                        <th style="width:31%;">Parent Department</th>
                                                        <th style="width:31;">Department Name</th>
                                                        <th style="width:31%;">Status</th>
                                                        <th style="width:4%;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table table-sm"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="hierarchyview" aria-labelledby="hierarchyview" role="tabpanel">
                                    <div class="row" id="hierarchyviewdiv">
                                        <div class="col-xl-3 col-md-3 col-sm-3 mb-1 mt-1">
                                            <div class="input-group ml-1">
                                                {{-- <span class="input-group-text"><i class="fa fa-search" aria-hidden="true"></i></span> --}}
                                                {{-- <input type="text" class="form-control mainforminp" name="SearchEmployee" id="SearchEmployee" placeholder="Search Employee or Position here..." aria-label="Search Employee here..." aria-describedby="button-addon"> --}}
                                                {{-- <button class="btn btn-outline-danger waves-effect btn-sm" type="button" id="button-addon"><i class="fa fa-times fa-1x" aria-hidden="true"></i></button> --}}
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6 col-sm-6"></div>
                                        <div class="col-xl-3 col-md-3 col-sm-3 mb-1 mt-1" style="text-align: right;">
                                            <button type="button" onclick="downloadPDF()" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" title="Export the entire tree to pdf"><i class="fa-solid fa-file-pdf fa-lg" aria-hidden="true"></i></button>
                                        </div>

                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1" id="pdfExport" style="width: 100%;">
                                            <h2 style="font-weight:bold;text-align: center; color: #82868b;">
                                                <i class="fas fa-sitemap"></i> Department Structure
                                            </h2>
                                            <div id="dep_tree" class="strclass" style="width: 100%;"></div>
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
    @endcan

    <div class="modal fade text-left" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="banktitlelbl" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="departmenttitle">Add Department</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 col-md-12 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Parent Department</label><label style="color: red; font-size:16px;">*</label>
                                <select class="select2 form-control" name="ParentDepartment" id="ParentDepartment" onchange="parentdepFn()">
                                    @foreach ($department as $department)
                                    <option value="{{$department->id}}">{{$department->DepartmentName}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    <strong id="parentdep-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Department Name</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Department Name" class="form-control" name="DepartmentName" id="DepartmentName" onkeyup="departmentNameFn()"/>
                                <span class="text-danger">
                                    <strong id="name-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Description</label>
                                <textarea type="text" placeholder="Write Description here..." class="form-control" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                <span class="text-danger">
                                    <strong id="description-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
                                <div class="form-group">
                                    <div>
                                        <select class="select2 form-control" name="status" id="status" onchange="statusFn()">
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                        <span class="text-danger">
                                            <strong id="status-error"></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="departmentId" id="departmentId" readonly="true" value=""/>     
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        @can('Department-Add')
                        <button id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                        <button id="savebutton" type="button" class="btn btn-info">Save & Close</button>
                        @endcan
                        <button id="closebutton" type="button" class="btn btn-danger" onclick="closeRegisterModal()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade text-left" id="depstructuremodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Department Structure</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
               
                   
                    <div class="modal-body">
                       
                    </div>
                    <div class="modal-footer">
                        <button id="closebuttonn" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                
            </div>
        </div>
    </div>

    <!--Start Information Modal -->
    <div class="modal fade" id="informationmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Department Information</h4>
                    <div class="row">
                        <div style="text-align: right" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                </div>
                <form id="InformationForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td colspan="2">
                                                <label id="basictitle" strong style="font-size: 16px;font-weight:bold;">Basic Information</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%"><label strong style="font-size: 14px;">Parent Department</label></td>
                                            <td style="width: 50%"><label id="parentdepartmentlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Department Name</label></td>
                                            <td><label id="departmentnamelbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Description</label></td>
                                            <td><label id="descriptionlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Status</label></td>
                                            <td><label id="statuslbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-12">
                                    <label id="actioninformationtitle" style="font-size: 15px;font-weight:bold;">Action Information</label>
                                    <div class="col-lg-12 col-md-12 col-sm-12 scrdivhor scrollhor" style="overflow-y: scroll;height:13rem">
                                        <ul id="actiondiv" class="timeline mb-0 mt-0"></ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="closebuttonk" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Information Modal -->

    <!--Start department delete modal -->
    <div class="modal fade text-left" id="deletedepartmentmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteForm">
                    @csrf
                    <div class="modal-body" style="background-color:#e74a3b">
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this department?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="departmentDelId" id="departmentDelId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletedepbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonj" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End department delete modal -->
@endsection

@section('scripts')
    <script type="text/javascript">
        var errorcolor="#ffcccc";
        $(function () {
            cardSection = $('#page-block');
        });

        var j=0;
        var i=0;
        var m=0;

        $(document).ready( function () {
            var ctable=$('#laravel-datatable-crud').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [[ 1, "desc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/departmentlist',
                    type: 'DELETE',
                    beforeSend: function () { 
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    { data: 'id', name: 'id', 'visible': false},
                    { data:'DT_RowIndex',width:"3%"},
                    { data: 'ParentDepartmentName', name: 'ParentDepartmentName',width:"31%"},
                    { data: 'DepartmentName', name: 'DepartmentName',width:"31%"},
                    { data: 'Status', name: 'Status',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Active"){
                                return '<span class="badge bg-success bg-glow">'+data+'</span>';
                            }
                            else if(data == "Inactive"){
                                return '<span class="badge bg-danger bg-glow">'+data+'</span>';
                            }
                            else{
                                return '<span class="badge bg-warning bg-glow">'+data+'</span>';
                            }
                        },
                        width:"31%"
                     },
                    { data: 'action', name: 'action',width:"4%"}
                ],
                
            });

            hierarchyFn();
        });

        function hierarchyFn(){
            var alldepdata=[];
            var alldep=[];
            var alldepd=[];
            var singledata="";
            var departmentname="";
            var pids="";
            var myObject="";
            var depId="";
            $.get("/showdepartmenthier", function(data) {
                singledata="";
                google.charts.load('current', {packages:["orgchart"]});
                google.charts.setOnLoadCallback(drawChart);

                function drawChart() {
                    var chdata = new google.visualization.DataTable();
                    chdata.addColumn('string', 'Name');
                    chdata.addColumn('string', 'Manager');
                    chdata.addColumn('string', 'ToolTip');

                    $.each(data.deplist, function(key, value) {
                        
                        departmentname = value.id ==1 ? "Root" : value.DepartmentName;
                        pids = value.departments_id==1 ? '' : String(value.departments_id);
                        depId = String(value.id); // Ensure it's a string

                        var rowdata = `<div style="
                                            width: 140px;
                                            height: 50px;
                                            font-family: 'Montserrat', sans-serif;
                                            text-align: center;
                                            padding: 10px;
                                            border-radius: 10px;
                                            background: #fcfcff; 
                                            border: 2px solid #00cfe8;
                                            color: #333;
                                            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                                            display: flex;
                                            flex-direction: column;
                                            align-items: center;
                                            position: relative;
                                            box-sizing: border-box;">
                                            <div class="btn-group" title="Action" style="
                                                position: absolute;
                                                top: 2px;
                                                right: 2px;
                                                background: transparent;
                                                border: none;
                                                font-size: 16px;
                                                color: #00cfe8;
                                                cursor: pointer;
                                                z-index: 1;">
                                                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v fa-sm"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item depInfo" onclick="departmentInfoFn(${value.id})" data-id="depInfo${value.id}" id="depInfo${value.id}" title="Open department information form">
                                                        <span><i class="fas fa-info-circle"></i> Info</span>  
                                                    </a>
                                                    @can("Department-Edit")<a class="dropdown-item depEdit" onclick="departmentEditFn(${value.id})" data-id="depEdit${value.id}" id="depEdit${value.id}" title="Open department edit form">
                                                        <span><i class="fas fa-edit"></i> Edit</span>  
                                                    </a>@endcan
                                                    @can("Department-Delete")<a class="dropdown-item depDelete" onclick="departmentDeleteFn(${value.id})" data-id="depDelete${value.id}" id="depDelete${value.id}" title="Open department delete confirmation">
                                                        <span><i class="fas fa-times-circle"></i> Delete</span>  
                                                    </a>@endcan
                                                </div>
                                            </div>
                                            <strong style="font-size:12px;">${departmentname}</strong>
                                        </div>`;

                        chdata.addRow([
                            {v: depId, f: rowdata},pids,''
                        ]);
                    });

                    var chart = new google.visualization.OrgChart(document.getElementById('dep_tree'));
                    chart.draw(chdata, {allowHtml:true});
                }   
            });  
        }

        async function downloadPDF() {
            const chartElement = document.getElementById('pdfExport');
            const canvas = await html2canvas(chartElement, {
                backgroundColor: null,
                scale: 2
            });
            const imageData = canvas.toDataURL('image/png');
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                orientation: 'landscape',
                unit: 'px',
                format: [canvas.width, canvas.height]
            });
            pdf.addImage(imageData, 'PNG', 0, 0, canvas.width, canvas.height);
            pdf.save('department_structure.pdf');
        }


        $('.adddepartment').click(function(){
            $('#ParentDepartment').val(null).trigger('change').select2
            ({
                placeholder: "Select Parent department here",
            });
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#DepartmentName').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $('#departmentId').val("");
            $('#operationtypes').val("1");
            $("#departmenttitle").html("Add Department");
            $('#savebutton').text('Save & Close');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').text('Save & New');
            $('#savenewbutton').prop("disabled",false);
            $('#savebutton').show();
            $('#savenewbutton').show();
            $("#inlineForm").modal('show');
        });

        $('.showstructure').click(function(){
            
            $("#depstructuremodal").modal('show');
        });
       
        $('#savebutton').click(function() {
            var optype = $("#operationtypes").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var depmame="";
            var lastdep="";
            $.ajax({
                url: '/saveDepartment',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                    if(parseFloat(optype)==1){
                        $('#savebutton').text('Saving...');
                        $('#savebutton').prop("disabled", true);
                    }
                    else if(parseFloat(optype)==2){
                        $('#savebutton').text('Updating...');
                        $('#savebutton').prop("disabled", true);
                    }
                },
                complete: function () { 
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

                success: function(data) {
                    if (data.errors) {
                        if (data.errors.DepartmentName) {
                            $('#name-error').html(data.errors.DepartmentName[0]);
                        }
                        if (data.errors.ParentDepartment) {
                            $('#parentdep-error').html(data.errors.ParentDepartment[0]);
                        }
                        if (data.errors.Description) {
                            $('#description-error').html(data.errors.Description[0]);
                        }
                        if (data.errors.status) {
                            $('#status-error').html(data.errors.status[0]);
                        }

                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save & Close');
                            $('#savebutton').prop("disabled", false);
                        }
                        if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }  
                    }
                    else if(data.errflag){
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save & Close');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('error',"Parent department and Department can't be the same","Error");
                    }
                    else if (data.dberrors) {
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save & Close');
                            $('#savebutton').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled",false);
                        }
                        toastrMessage('error',"Error found</br>"+data.dberrors,"Error");
                    }
                    else if(data.success){
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save & Close');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('success',"Successful","Success");
                        $.ajax({
                            url: '/getlastdepartment',
                            type: 'POST',
                            data:{
                                depmame:$('#DepartmentName').val()||0,
                            },
                            success: function(data) {
                                $.each(data.getlastdep, function(key, value) {
                                    lastdep='<option value="'+value.id+'">'+value.DepartmentName+'</option>';
                                    $('#ParentDepartment').append(lastdep);
                                });
                            }
                        });
                        hierarchyFn();
                        closeRegisterModal();
                        $("#inlineForm").modal('hide');
                    }
                }
            });
        });

        $('#savenewbutton').click(function() {
            var optype = $("#operationtypes").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var depmame="";
            var lastdep="";
            $.ajax({
                url: '/saveDepartment',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });

                    $('#savenewbutton').text('Saving...');
                    $('#savenewbutton').prop("disabled", true);
                },
                complete: function () { 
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

                success: function(data) {
                    if (data.errors) {
                        if (data.errors.DepartmentName) {
                            $('#name-error').html(data.errors.DepartmentName[0]);
                        }
                        if (data.errors.ParentDepartment) {
                            $('#parentdep-error').html(data.errors.ParentDepartment[0]);
                        }
                        if (data.errors.Description) {
                            $('#description-error').html(data.errors.Description[0]);
                        }
                        if (data.errors.status) {
                            $('#status-error').html(data.errors.status[0]);
                        }

                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                    }
                    else if(data.errflag){
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Parent department and Department can't be the same","Error");
                    }
                    else if (data.dberrors) {
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Error found</br>"+data.dberrors,"Error");
                    }
                    else if(data.success){
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $.ajax({
                            url: '/getlastdepartment',
                            type: 'POST',
                            data:{
                                depmame:$('#DepartmentName').val()||0,
                            },
                            success: function(data) {
                                $.each(data.getlastdep, function(key, value) {
                                    lastdep='<option value="'+value.id+'">'+value.DepartmentName+'</option>';
                                    $('#ParentDepartment').append(lastdep);
                                });
                            }
                        });
                        hierarchyFn();
                        closeRegisterModal();
                    }
                }
            });
        });

        function departmentEditFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#departmentId").val(recordId);
            j=0;
            $.get("/showdepartment"+'/'+recordId , function(data) {
                $.each(data.departmentlist, function(key, value) {
                    $('#DepartmentName').val(value.DepartmentName);
                    $('#ParentDepartment').val(value.departments_id).trigger('change').select2();
                    $("#Description").val(value.Description);
                    $('#status').select2('destroy');
                    $('#status').val(value.Status).trigger('change').select2({
                            minimumResultsForSearch: -1
                        }
                    );
                });
            });
            $("#departmenttitle").html("Edit Department");
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').hide();
            $("#inlineForm").modal('show'); 
        }

        function departmentInfoFn(recordId) { 
            var lidata = "";
            $.get("/showdepartment"+'/'+recordId , function(data) {
                $.each(data.departmentlist, function(key, value) {
                    $('#parentdepartmentlbl').html(value.ParentDepartment);
                    $('#departmentnamelbl').html(value.DepartmentName);
                    $("#descriptionlbl").html(value.Description);

                    $("#statuslbl").html(value.Status == "Active" ? "<b style='color:#1cc88a'>"+value.Status+"</b>" : "<b style='color:#e74a3b'>"+value.Status+"</b>");
                });

                $.each(data.activitydata, function(key, value) {
                    var classes="";
                    if(value.action == "Edited"){
                        classes="warning";
                    }
                    else if(value.action == "Created"){
                        classes="success";
                    }
                    lidata+='<li class="timeline-item"><span class="timeline-point timeline-point-'+classes+' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">'+value.action+'</h6><span class="text-muted"><i class="fa-regular fa-user"></i> '+value.FullName+'</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> '+value.time+'</span></div></li>';
                });
                $("#actiondiv").empty();
                $('#actiondiv').append(lidata);
            });
            $("#informationmodal").modal('show');
        }

        function departmentDeleteFn(recordId) { 
            var settcnt=0;
            var detcnt=0;
            $("#departmentDelId").val(recordId);
            $.get("/showdepartment"+'/'+recordId , function(data) {
                // settcnt=data.settcnt;
                // detcnt=data.bankdetcnt;
                // if(parseFloat(detcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, there is an account number under this bank","Error");
                // }
                // else if(parseFloat(settcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, settlement is saved with this bank","Error");
                // }
                // else if(parseFloat(detcnt)==0 && parseFloat(settcnt)==0){
                    $('#deletedepbtn').text('Delete');
                    $('#deletedepbtn').prop("disabled", false);
                    $("#deletedepartmentmodal").modal('show');
                //}
            });
        }

        $('#deletedepbtn').click(function() {
            var delform = $("#deleteForm");
            var formData = delform.serialize();
            $.ajax({
                url: '/deletedep',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                    $('#deletedepbtn').text('Deleting...');
                    $('#deletedepbtn').prop("disabled", true);
                },
                complete: function () { 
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
                success: function(data) {
                    if (data.dberrors) {
                        $('#deletedepbtn').text('Delete');
                        $('#deletedepbtn').prop("disabled", false);
                        toastrMessage('error',"Error found</br>This record cannot be deleted because it exists with other records.","Error");
                    }
                    else if(data.success){
                        $('#deletedepbtn').text('Delete');
                        $('#deletedepbtn').prop("disabled", false);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $("#deletedepartmentmodal").modal('hide');
                        hierarchyFn();
                    }
                }
            });
        });

        function closeRegisterModal() {
            $('#DepartmentName').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $('#name-error').html('');
            $('#parentdep-error').html('');
            $('#description-error').html('');
            $('#status-error').html('');
            $('#departmentId').val("");
            $('#operationtypes').val("1");
            $('#ParentDepartment').val(null).trigger('change').select2
            ({
                placeholder: "Select Parent department here",
            });
            $('#status').select2({
                minimumResultsForSearch: -1
            });
			$('#status').val("Active");
            var oTable = $('#laravel-datatable-crud').dataTable();
            oTable.fnDraw(false);
        }

        function hierarchyviewFn() {
            $('#hierarchyviewdiv').show();
        }

        function departmentNameFn() {
            $('#name-error').html('');
        }
        function parentdepFn() {
            $('#parentdep-error').html('');
        }
        
        function descriptionfn() {
            $('#description-error').html('');
        }
        function statusFn() {
            $('#status-error').html('');
        }
    </script>
@endsection
