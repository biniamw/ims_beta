@extends('layout.app1')

@section('title')
@endsection

@section('content')

    @can('Salary-Component-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Salary Component</h3>
                            @can('Salary-Component-Add')
                            <button type="button" class="btn btn-gradient-info btn-sm addsalarytype" data-toggle="modal">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <div>
                                    <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="display: none;"></th>
                                                <th style="width:3%;">#</th>
                                                <th style="width:32%;">Component Name</th>
                                                <th style="width:31%;">Component Type</th>
                                                <th style="width:30%;">Status</th>
                                                <th style="width:4%;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table table-sm"></tbody>
                                    </table>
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
                    <h4 class="modal-title" id="modaltitle">Add Salary Component</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Component Name</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Salary Component Name" class="form-control mainforminp" name="SalaryTypeName" id="SalaryTypeName" onkeyup="salaryTypeNameFn()"/>
                                <span class="text-danger">
                                    <strong id="name-error" class="errordatalabel"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Component Type</label><label style="color: red; font-size:16px;">*</label>
                                <select class="select2 form-control" name="SalaryType" id="SalaryType" onchange="salaryTypeFn()">
                                    <option value="Earnings">Earnings</option>
                                    <option value="Deductions">Deductions</option>
                                </select>
                                <span class="text-danger">
                                    <strong id="salarytype-error" class="errordatalabel"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1" id="nontaxablediv" style="display: none;">
                                <label style="font-size: 14px;">Non-Taxable Amount <b style="color:red;">*</b></label>
                                <input type="text" id="NonTaxableAmount" name="NonTaxableAmount" class="form-control mainforminp" placeholder="Non-Taxable Amount" onkeyup="nonTaxableAmountFn()" onkeypress="return ValidateNum(event);"/>
                                <span class="text-danger">
                                    <strong id="nontaxableamount-error" class="errordatalabel"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Description</label>
                                <textarea type="text" placeholder="Write Description here..." class="form-control mainforminp" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                <span class="text-danger">
                                    <strong id="description-error" class="errordatalabel"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
                                <select class="select2 form-control" name="status" id="status" onchange="statusFn()">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                                <span class="text-danger">
                                    <strong id="status-error" class="errordatalabel"></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="recId" id="recId" readonly="true" value=""/>     
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        <button id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                        <button id="savebutton" type="button" class="btn btn-info">Save & Close</button>
                        <button id="closebutton" type="button" class="btn btn-danger" onclick="closeRegisterModal()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--Start Information Modal -->
    <div class="modal fade" id="informationmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Salary Component Information</h4>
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
                                                <label id="basictitle" style="font-size: 16px;font-weight:bold;">Basic Information</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%"><label style="font-size: 14px;">Component Name</label></td>
                                            <td style="width: 50%"><label id="salarytypenamelbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label style="font-size: 14px;">Component Type</label></td>
                                            <td><label id="salarytypelbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr id="nonetaxabletr">
                                            <td><label style="font-size: 14px;">Non-Taxable Amount</label></td>
                                            <td><label id="nontaxableamountlbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label style="font-size: 14px;">Description</label></td>
                                            <td><label id="descriptionlbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label style="font-size: 14px;">Status</label></td>
                                            <td><label id="statuslbl" style="font-size: 14px;font-weight:bold;"></label></td>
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

    <!--Start delete modal -->
    <div class="modal fade text-left" id="deletemodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true">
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
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this salary component?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="delRecId" id="delRecId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleterecbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonj" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End delete modal -->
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
                "order": [[ 0, "desc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/salarytypelist',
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
                    { data: 'SalaryTypeName', name: 'SalaryTypeName',width:"32%"},
                    { data: 'SalaryType', name: 'SalaryType',width:"31%"},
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
                        width:"30%"},
                    { data: 'action', name: 'action',width:"4%"}
                ],
            });
        });

        $('.addsalarytype').click(function(){
            $('.mainforminp').val("");
            $('.errordatalabel').html('');
            $('#status').val("Active");
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#SalaryType').val(null).select2({
                placeholder:"Select component type here",
                minimumResultsForSearch: -1
            });
            $('#recId').val("");
            $('#operationtypes').val("1");
            $("#modaltitle").html("Add Salary Component");
            $('#savebutton').text('Save & Close');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').text('Save & New');
            $('#savenewbutton').prop("disabled",false);
            $('#SalaryTypeName').prop("readonly", false);
            $('#savebutton').show();
            $('#savenewbutton').show();
            $('#nontaxablediv').hide();
            $("#inlineForm").modal('show');
        });
       
        $('#savebutton').click(function() {
            var optype = $("#operationtypes").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var depmame="";
            var lastdep="";
            $.ajax({
                url: '/saveSalaryType',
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
                        if (data.errors.SalaryTypeName) {
                            var text=data.errors.SalaryTypeName[0];
                            text = text.replace("salary type", "component");
                            $('#name-error').html(text);
                        }
                        if (data.errors.SalaryType) {
                            var text=data.errors.SalaryType[0];
                            text = text.replace("salary", "component");
                            $('#salarytype-error').html(text);
                        }
                        if (data.errors.NonTaxableAmount) {
                            var text=data.errors.NonTaxableAmount[0];
                            text = text.replace("salary", "component");
                            $('#nontaxableamount-error').html(text);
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
                        toastrMessage('error',"Please check your input","Error");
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
                        toastrMessage('error',"Please contact administrator","Error");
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
                        closeRegisterModal();
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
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
                url: '/saveSalaryType',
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
                        if (data.errors.SalaryTypeName) {
                            $('#name-error').html(data.errors.SalaryTypeName[0]);
                        }
                        if (data.errors.SalaryType) {
                            var text=data.errors.SalaryType[0];
                            text = text.replace("salary", "component");
                            $('#salarytype-error').html(text);
                        }
                        if (data.errors.NonTaxableAmount) {
                            var text=data.errors.NonTaxableAmount[0];
                            text = text.replace("salary", "component");
                            $('#nontaxableamount-error').html(text);
                        }
                        if (data.errors.Description) {
                            $('#description-error').html(data.errors.Description[0]);
                        }
                        if (data.errors.status) {
                            $('#status-error').html(data.errors.status[0]);
                        }

                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    
                    else if (data.dberrors) {
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.success){
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        closeRegisterModal();
                    }
                }
            });
        });

        function salarytypeEdityFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#recId").val(recordId);
            $("#nontaxablediv").hide();
            if(parseInt(recordId) <= 10){
                toastrMessage('error',"This salary component is not editable.","Error");
            }
            else{
                j=0;
                $.get("/showsalarytype"+'/'+recordId , function(data) {
                    $.each(data.salarytypedata, function(key, value) {
                        $('#SalaryTypeName').val(value.SalaryTypeName);
                        $('#SalaryType').select2('destroy');
                        $('#SalaryType').val(value.SalaryType).trigger('change').select2({
                                minimumResultsForSearch: -1
                            }
                        );
                        $("#NonTaxableAmount").val(value.NonTaxableAmount);
                        $("#Description").val(value.Description);
                        $('#status').select2('destroy');
                        $('#status').val(value.Status).trigger('change').select2({
                                minimumResultsForSearch: -1
                            }
                        );
                        value.SalaryType == "Earnings" ? $("#nontaxablediv").show() : $("#nontaxablediv").hide();
                    });
                });
                $("#modaltitle").html("Edit Salary Component");
                $('#savebutton').text('Update');
                $('#savebutton').prop("disabled",false);
                $('#savenewbutton').hide();
                $("#inlineForm").modal('show'); 
            }
        }

        function salarytypeInfoFn(recordId) { 
            var lidata = "";
            $("#nonetaxabletr").hide()
            $.get("/showsalarytype"+'/'+recordId , function(data) {
                $.each(data.salarytypedata, function(key, value) {
                    $("#salarytypenamelbl").html(value.SalaryTypeName);
                    $("#salarytypelbl").html(value.SalaryType);
                    $("#nontaxableamountlbl").html(value.NonTaxableAmount);
                    $("#descriptionlbl").html(value.Description);
                    
                    value.SalaryType == "Earnings" ? $("#nonetaxabletr").show() : $("#nonetaxabletr").hide();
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

        function salarytypeDeleteFn(recordId) { 
            if(parseInt(recordId) <= 10){
                toastrMessage('error',"Unable to delete system salary component.","Error");
            }
            else{
                $("#delRecId").val(recordId);
                $('#deleterecbtn').text('Delete');
                $('#deleterecbtn').prop("disabled", false);
                $("#deletemodal").modal('show');
            }
        }

        $('#deleterecbtn').click(function() {
            var delform = $("#deleteForm");
            var formData = delform.serialize();
            $.ajax({
                url: '/deletesalarytype',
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
                    $('#deleterecbtn').text('Deleting...');
                    $('#deleterecbtn').prop("disabled", true);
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
                        $('#deleterecbtn').text('Delete');
                        $('#deleterecbtn').prop("disabled", false);
                        $("#deletemodal").modal('hide');
                        toastrMessage('error',"Error found</br>This record cannot be deleted because it exists with other records.","Error");
                    }
                    else if(data.success){
                        $('#deleterecbtn').text('Delete');
                        $('#deleterecbtn').prop("disabled", false);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $("#deletemodal").modal('hide');
                    }
                }
            });
        });

        function closeRegisterModal() {
            $('.mainforminp').val("");
            $('#status').val("Active");
            $('.errordatalabel').html('');
            $('#recId').val("");
            $('#operationtypes').val("1");
            $('#status').select2({
                minimumResultsForSearch: -1
            });
			$('#status').val("Active");
            $('#SalaryType').val(null).select2({
                placeholder:"Select component type here",
                minimumResultsForSearch: -1
            });
			$('#status').val("Active");
        }

        function salaryTypeNameFn() {
            $('#name-error').html('');
        }

        function salaryTypeFn() {
            var comptype = $('#SalaryType').val();
            $("#nontaxablediv").hide();
            $("#NonTaxableAmount").val("");
            if(comptype == "Earnings"){
                $("#nontaxablediv").show();
            }
            $('#salarytype-error').html('');
            $('#nontaxableamount-error').html('');
        }

        function nonTaxableAmountFn() {
            $('#nontaxableamount-error').html('');
        }

        function descriptionfn() {
            $('#description-error').html('');
        }

        function statusFn() {
            $('#status-error').html('');
        }
    </script>
@endsection
