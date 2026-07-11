@extends('layout.app1')

@section('title')
@endsection

@section('content')
    @can('Branch-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Branch</h3>
                            @can('Branch-Add')
                            <button type="button" class="btn btn-gradient-info btn-sm addbranch" data-toggle="modal" data-target="#inlineForm">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <div>
                                    <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="width:3%;">#</th>
                                                <th></th>
                                                <th style="width:23%;">Branch Name</th>
                                                <th style="width:30%;">Location</th>
                                                <th style="width:23%;">Phone</th>
                                                <th style="width:16%;">Status</th>
                                                <th style="width:5%;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="branchtitle">Add Branch</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Branch Name</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Branch Name" class="form-control" name="BranchName" id="BranchName" onkeyup="branchNameFn()"/>
                                <span class="text-danger">
                                    <strong id="name-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Branch Location</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Branch Location" class="form-control" name="BranchLocation" id="BranchLocation" onkeyup="branchlocationFn()"/>
                                <span class="text-danger">
                                    <strong id="branchlocation-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Phone Number</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Phone or Mobile Number" class="form-control" name="PhoneNumber" id="PhoneNumber" onkeypress="return ValidatePhone(event);" onkeyup="phoneNumberFn()" />
                                <span class="text-danger">
                                    <strong id="PhoneNumber-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Email</label>
                                <input type="text" placeholder="Email Address" class="form-control" name="EmailAddress" id="EmailAddress" onkeyup="emailvalFn()" />
                                <span class="text-danger">
                                    <strong id="email-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Description</label>
                                <textarea type="text" placeholder="Write Description here..." class="form-control" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                <span class="text-danger">
                                    <strong id="description-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label strong style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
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
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="branchId" id="branchId" readonly="true" value=""/>     
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        @can('Branch-Add')
                        <button id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                        <button id="savebutton" type="button" class="btn btn-info">Save & Close</button>
                        @endcan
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
                    <h4 class="modal-title">Branch Information</h4>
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
                                            <td style="width: 40%"><label strong style="font-size: 14px;">Branch Name</label></td>
                                            <td style="width: 60%"><label id="branchnamelbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Branch Location</label></td>
                                            <td><label id="branchlocationlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Phone Number</label></td>
                                            <td><label id="phonenumberlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Email Address</label></td>
                                            <td><label id="emailaddresslbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                    <table style="width: 100%;">
                                        <tr>
                                            <td colspan="2">
                                                <label id="actiontitle" strong style="font-size: 16px;font-weight:bold;">Action Information</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 40%"><label strong style="font-size: 14px;">Created By</label></td>
                                            <td style="width: 60%"><label id="createdbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Created Date</label></td>
                                            <td><label id="createddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Last Edited By</label></td>
                                            <td><label id="lasteditedbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Last Edited Date</label></td>
                                            <td><label id="lastediteddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                    </table>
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

    <!--Start branch delete modal -->
    <div class="modal fade text-left" id="deletebranchconmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel35">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deletebranchform">
                    @csrf
                    <div class="modal-body" style="background-color:#e74a3b">
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this branch?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="branchdelId" id="branchdelId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletebankbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonj" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End branch delete modal -->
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
                    url: '/branchlist',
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
                    {data:'DT_RowIndex',width:"3%"},
                    { data: 'id', name: 'id', 'visible': false},
                    { data: 'BranchName', name: 'BranchName',width:"23%"},
                    { data: 'BranchLocation', name: 'BranchLocation',width:"30%"},
                    { data: 'PhoneNumber', name: 'PhoneNumber',width:"23%"},
                    { data: 'Status', name: 'Status',width:"16%"},
                    { data: 'action', name: 'action',width:"5%"}
                ],
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
                {
                    if (aData.Status == "Active")
                    {
                        $(nRow).find('td:eq(4)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                    }
                    else if (aData.Status == "Inactive")
                    {
                        $(nRow).find('td:eq(4)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                    }
                }
            });
        });

        $('.addbranch').click(function(){
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#BranchName').val("");
            $('#BranchLocation').val("");
            $('#PhoneNumber').val("");
            $('#EmailAddress').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $('#branchId').val("");
            $('#operationtypes').val("1");
            $("#branchtitle").html("Add Branch");
            $('#savebutton').text('Save & Close');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').text('Save & New');
            $('#savenewbutton').prop("disabled",false);
            $('#savebutton').show();
            $('#savenewbutton').show();
            $("#inlineForm").modal('show');
        });

        
        $('#savebutton').click(function() {
            var optype = $("#operationtypes").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/saveBranch',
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
                        if (data.errors.BranchName) {
                            $('#name-error').html(data.errors.BranchName[0]);
                        }
                        if (data.errors.BranchLocation) {
                            $('#branchlocation-error').html(data.errors.BranchLocation[0]);
                        }
                        if (data.errors.PhoneNumber) {
                            $('#PhoneNumber-error').html(data.errors.PhoneNumber[0]);
                        }
                        if (data.errors.EmailAddress) {
                            $('#email-error').html(data.errors.EmailAddress[0]);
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
            $.ajax({
                url: '/saveBranch',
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
                        if (data.errors.BranchName) {
                            $('#name-error').html(data.errors.BranchName[0]);
                        }
                        if (data.errors.BranchLocation) {
                            $('#branchlocation-error').html(data.errors.BranchLocation[0]);
                        }
                        if (data.errors.PhoneNumber) {
                            $('#PhoneNumber-error').html(data.errors.PhoneNumber[0]);
                        }
                        if (data.errors.EmailAddress) {
                            $('#email-error').html(data.errors.EmailAddress[0]);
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
                    else if (data.dberrors) {
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Error found</br>"+data.dberrors,"Error");
                    }
                    else if(data.success){
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        closeRegisterModal();
                    }
                }
            });
        });

        function branchEditFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#branchId").val(recordId);
            j=0;
            $.get("/showbranch"+'/'+recordId , function(data) {
                $.each(data.branchlist, function(key, value) {
                    $('#BranchName').val(value.BranchName);
                    $('#BranchLocation').val(value.BranchLocation);
                    $('#PhoneNumber').val(value.PhoneNumber);
                    $('#EmailAddress').val(value.EmailAddress);
                    $("#Description").val(value.Description);
                    $('#status').select2('destroy');
                    $('#status').val(value.Status).trigger('change').select2({
                            minimumResultsForSearch: -1
                        }
                    );
                });
            });
            $("#branchtitle").html("Edit Branch");
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').hide();
            $("#inlineForm").modal('show'); 
        }

        function branchInfoFn(recordId) { 
            $.get("/showbranch"+'/'+recordId , function(data) {
                $.each(data.branchlist, function(key, value) {
                    $('#branchnamelbl').html(value.BranchName);
                    $('#branchlocationlbl').html(value.BranchLocation);
                    $('#phonenumberlbl').html(value.PhoneNumber);
                    $('#emailaddresslbl').html(value.EmailAddress);
                    $("#descriptionlbl").html(value.Description);
                    $("#createdbylbl").html(value.CreatedBy);
                    $("#createddatelbl").html(value.CreatedDateTime);
                    $("#lasteditedbylbl").html(value.LastEditedBy);
                    if(value.LastEditedBy==null || value.LastEditedBy==""){
                        $("#lastediteddatelbl").html("");
                    }
                    if(value.LastEditedBy!=null && value.LastEditedBy!=""){
                        $("#lastediteddatelbl").html(value.UpdatedDateTime);
                    }
                    
                    var st=value.Status;
                    if(st=="Active"){
                        $("#statuslbl").html("<b style='color:#1cc88a'>"+value.Status+"</b>");
                    }
                    if(st=="Inactive"){
                        $("#statuslbl").html("<b style='color:#e74a3b'>"+value.Status+"</b>");
                    }
                });
            });
            $("#informationmodal").modal('show');
        }

        function branchDeleteFn(recordId) { 
            var settcnt=0;
            var detcnt=0;
            $("#branchdelId").val(recordId);
            $.get("/showbranch"+'/'+recordId , function(data) {
                // settcnt=data.settcnt;
                // detcnt=data.bankdetcnt;
                // if(parseFloat(detcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, there is an account number under this bank","Error");
                // }
                // else if(parseFloat(settcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, settlement is saved with this bank","Error");
                // }
                // else if(parseFloat(detcnt)==0 && parseFloat(settcnt)==0){
                    $('#deletebankbtn').text('Delete');
                    $('#deletebankbtn').prop("disabled", false);
                    $("#deletebranchconmodal").modal('show');
                //}
            });
        }

        $('#deletebankbtn').click(function() {
            var delform = $("#deletebranchform");
            var formData = delform.serialize();
            $.ajax({
                url: '/deletebranch',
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
                    $('#deletebankbtn').text('Deleting...');
                    $('#deletebankbtn').prop("disabled", true);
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
                        $('#deletebankbtn').text('Delete');
                        $('#deletebankbtn').prop("disabled", false);
                        toastrMessage('error',"Error found</br>This record cannot be deleted because it exists with other records.","Error");
                    }
                    if(data.success){
                        $('#deletebankbtn').text('Delete');
                        $('#deletebankbtn').prop("disabled", false);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $("#deletebranchconmodal").modal('hide');
                    }
                }
            });
        });

        function closeRegisterModal() {
            $('#BranchName').val("");
            $('#BranchLocation').val("");
            $('#PhoneNumber').val("");
            $('#EmailAddress').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $('#name-error').html('');
            $('#branchlocation-error').html('');
            $('#PhoneNumber-error').html('');
            $('#email-error').html('');
            $('#description-error').html('');
            $('#status-error').html('');
            $('#branchId').val("");
            $('#operationtypes').val("1");
            $('#status').select2({
                minimumResultsForSearch: -1
            });
			$('#status').val("Active");
            var oTable = $('#laravel-datatable-crud').dataTable();
            oTable.fnDraw(false);
        }

        function branchNameFn() {
            $('#name-error').html('');
        }
        function branchlocationFn() {
            $('#branchlocation-error').html('');
        }
        function phoneNumberFn() {
            $('#PhoneNumber-error').html('');
        }
        function emailvalFn() {
            $('#email-error').html('');
        }
        function descriptionfn() {
            $('#description-error').html('');
        }
        function statusFn() {
            $('#status-error').html('');
        }
    </script>
@endsection
