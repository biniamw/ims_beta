@extends('layout.app1')

@section('title')
@endsection

@section('content')

    @can('Salary-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Salary</h3>
                            @can('Salary-Add')
                            <button type="button" class="btn btn-gradient-info btn-sm addsalary" data-toggle="modal" data-target="#inlineForm">Add</button>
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
                                                <th style="width:30%;">Salary Name</th>
                                                <th style="width:25%;">Basic Salary</th>
                                                <th style="width:25%;">Net Salary</th>
                                                <th style="width:12%;">Status</th>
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
                    <h4 class="modal-title" id="modaltitle">Add Salary</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Salary Name</label><label style="color: red; font-size:16px;">*</label>
                                <input type="text" placeholder="Salary Name" class="form-control" name="SalaryName" id="SalaryName" onkeyup="salaryNameFn()"/>
                                <span class="text-danger">
                                    <strong id="name-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-6 col-sm-12">
                                <div class="divider">
                                    <div class="divider-text">Earnings</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Basic Salary</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Basic Salary" class="form-control" name="BasicSalary" id="BasicSalary" onkeypress="return ValidateNum(event);" onkeyup="basicsalaryFn()"/>
                                <span class="text-danger">
                                    <strong id="basicsalary-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1" style="display: none;">
                                <label style="font-size: 14px;">Net Salary</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Net Salary" class="form-control" name="NetSalary" id="NetSalary" readonly onkeypress="return ValidateNum(event);" onkeyup="netsalaryFn()" />
                                <span class="text-danger">
                                    <strong id="netsalarys-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Medical Allowance</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Medical Allowance" class="form-control" name="MedicalAllowance" id="MedicalAllowance" onkeypress="return ValidateNum(event);" onkeyup="medicalallowanceFn()" />
                                <span class="text-danger">
                                    <strong id="medicalallowance-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Home Rent Allowance</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Home Rent Allowance" class="form-control" name="HomeRentAllowance" id="HomeRentAllowance" onkeypress="return ValidateNum(event);" onkeyup="homerentallowanceFn()" />
                                <span class="text-danger">
                                    <strong id="homerentallowance-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Transport Allowance</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Transport Allowance" class="form-control" name="TransportAllowance" id="TransportAllowance" onkeypress="return ValidateNum(event);" onkeyup="transportallowanceFn()" />
                                <span class="text-danger">
                                    <strong id="transportallowance-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Bonus</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Bonus" class="form-control" name="Bonus" id="Bonus" onkeypress="return ValidateNum(event);" onkeyup="bonusFn()" />
                                <span class="text-danger">
                                    <strong id="bonus-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Other Earning</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Other Earning" class="form-control" name="OtherEarning" id="OtherEarning" onkeypress="return ValidateNum(event);" onkeyup="otherearningFn()" />
                                <span class="text-danger">
                                    <strong id="others-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-6 col-sm-12">
                                <div class="divider">
                                    <div class="divider-text">Deductions</div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Tax</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Tax" class="form-control" name="Tax" id="Tax" onkeypress="return ValidateNum(event);" onkeyup="taxFn()" />
                                <span class="text-danger">
                                    <strong id="tax-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Provident Fund (PF)</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Provident Fund" class="form-control" name="ProvidentFund" id="ProvidentFund" onkeypress="return ValidateNum(event);" onkeyup="profidentfundFn()" />
                                <span class="text-danger">
                                    <strong id="profidentfund-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1" style="display: none;">
                                <label style="font-size: 14px;">Loan</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Loan" class="form-control" name="Loan" id="Loan" onkeypress="return ValidateNum(event);" onkeyup="loanFn()" value="0" />
                                <span class="text-danger">
                                    <strong id="loan-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Other Deduction</label><label style="color: red; font-size:16px;">*</label>
                                <input type="number" placeholder="Other Deduction" class="form-control" name="OtherDeduction" id="OtherDeduction" onkeypress="return ValidateNum(event);" onkeyup="othersdeductionFn()" />
                                <span class="text-danger">
                                    <strong id="othersdec-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-12 col-md-6 col-sm-12 mb-1" style="text-align: center;">
                                <label id="netsalarylbl" style="font-size: 16px;font-weight:bold"></label></br>
                                <span class="text-danger">
                                    <strong id="netsalary-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Description</label>
                                <textarea type="text" placeholder="Write Description here..." class="form-control" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                <span class="text-danger">
                                    <strong id="description-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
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
                        <input type="hidden" placeholder="" class="form-control" name="recId" id="recId" readonly="true" value=""/>     
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        @can('Salary-Add')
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
                    <h4 class="modal-title">Salary Information</h4>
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
                                            <td style="width: 40%"><label strong style="font-size: 14px;">Salary Name</label></td>
                                            <td style="width: 60%"><label id="salarynamelbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                    <table class="mt-2" style="width: 100%;">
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
                                <div class="col-lg-6 col-md-6 col-12">
                                    <label style="font-size: 16px;font-weight:bold;">Earning & Deduction Information</label>
                                    <table class="rtable" style="width: 100%;">
                                       <thead>
                                            <tr>
                                                <th style="width:3%;font-size: 13px;">#</th>
                                                <th style="width:50%;font-size: 13px;">Descriptions</th>
                                                <th style="width:23%;font-size: 13px;">Earnings</th>
                                                <th style="width:22%;font-size: 13px;">Deductions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">01</label></td>
                                                <td><label style="font-size: 12px;">Basic Salary</label></td>
                                                <td style="text-align: center;"><label id="basicsalaryinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">02</label></td>
                                                <td><label style="font-size: 12px;">Medical Allowance</label></td>
                                                <td style="text-align: center;"><label id="medicalallowanceinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">03</label></td>
                                                <td><label style="font-size: 12px;">Home Rent Allowance</label></td>
                                                <td style="text-align: center;"><label id="homerentallowanceinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">04</label></td>
                                                <td><label style="font-size: 12px;">Transport Allowance</label></td>
                                                <td style="text-align: center;"><label id="transprtallowanceinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">05</label></td>
                                                <td><label style="font-size: 12px;">Bonus</label></td>
                                                <td style="text-align: center;"><label id="bonusinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">06</label></td>
                                                <td><label style="font-size: 12px;">Other Earning</label></td>
                                                <td style="text-align: center;"><label id="otherearninginfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">07</label></td>
                                                <td><label style="font-size: 12px;">Tax</label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                <td style="text-align: center;"><label id="taxinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">08</label></td>
                                                <td><label style="font-size: 12px;">Provident Fund (PF)</label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                <td style="text-align: center;"><label id="pfinfo" style="font-size:12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr style="display: none;">
                                                <td style="text-align: center;"><label style="font-size: 12px;">09</label></td>
                                                <td><label style="font-size: 12px;">Loan</label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                <td style="text-align: center;"><label id="loaninfo" style="font-size:12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;"><label style="font-size: 12px;">09</label></td>
                                                <td><label style="font-size: 12px;">Other Deduction</label></td>
                                                <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                <td style="text-align: center;"><label id="otherdeductioninfo" style="font-size:12px;font-weight:bold;"></label></td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" style="text-align: right;"><label style="font-size: 12px;">Total</label></td>
                                                <td style="text-align: center;"><label id="totalearninginfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                <td style="text-align: center;"><label id="totaldeductioninfo" style="font-size:12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="text-align: right;"><label style="font-size: 12px;">Net Salary</label></td>
                                                <td colspan="2" style="text-align: center;background-color:rgb(76, 175, 80)"><label id="netsalaryinfo" style="font-size:13px;font-weight:bold;color:#FFFFFF"></label></td>
                                            </tr>
                                        </tfoot>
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

    <!--Start salary delete modal -->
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
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this salary?</label>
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
    <!-- End salary delete modal -->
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
                    url: '/salarylist',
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
                    { data:'DT_RowIndex',width:"3%"},
                    { data: 'id', name: 'id', 'visible': false},
                    { data: 'SalaryName', name: 'SalaryName',width:"30%"},
                    { data: 'BasicSalary', name: 'BasicSalary',width:"25%",render: $.fn.dataTable.render.number(',', '.',2, '')},
                    { data: 'NetSalary', name: 'NetSalary',width:"25%",render: $.fn.dataTable.render.number(',', '.',2, '')},
                    { data: 'Status', name: 'Status',width:"12%"},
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

        $('.addsalary').click(function(){
            $('#status').val("Active");
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#recId').val("");
            $('#operationtypes').val("1");
            $("#modaltitle").html("Add Salary");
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
            var depmame="";
            var lastdep="";
            $.ajax({
                url: '/saveSalary',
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
                        if (data.errors.SalaryName) {
                            $('#name-error').html(data.errors.SalaryName[0]);
                        }
                        if (data.errors.BasicSalary) {
                            $('#basicsalary-error').html(data.errors.BasicSalary[0]);
                        }
                        if (data.errors.NetSalary) {
                            $('#netsalary-error').html(data.errors.NetSalary[0]);
                        }
                        if (data.errors.MedicalAllowance) {
                            $('#medicalallowance-error').html(data.errors.MedicalAllowance[0]);
                        }
                        if (data.errors.HomeRentAllowance) {
                            $('#homerentallowance-error').html(data.errors.HomeRentAllowance[0]);
                        }
                        if (data.errors.TransportAllowance) {
                            $('#transportallowance-error').html(data.errors.TransportAllowance[0]);
                        }
                        if (data.errors.Bonus) {
                            $('#bonus-error').html(data.errors.Bonus[0]);
                        }
                        if (data.errors.OtherEarning) {
                            $('#others-error').html(data.errors.OtherEarning[0]);
                        }
                        if (data.errors.Tax) {
                            $('#tax-error').html(data.errors.Tax[0]);
                        }
                        if (data.errors.ProvidentFund) {
                            $('#profidentfund-error').html(data.errors.ProvidentFund[0]);
                        }
                        if (data.errors.Loan) {
                            $('#loan-error').html(data.errors.Loan[0]);
                        }
                        if (data.errors.OtherDeduction) {
                            $('#othersdec-error').html(data.errors.OtherDeduction[0]);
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
                url: '/saveSalary',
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
                        if (data.errors.SalaryName) {
                            $('#name-error').html(data.errors.SalaryName[0]);
                        }
                        if (data.errors.BasicSalary) {
                            $('#basicsalary-error').html(data.errors.BasicSalary[0]);
                        }
                        if (data.errors.NetSalary) {
                            $('#netsalary-error').html(data.errors.NetSalary[0]);
                        }
                        if (data.errors.MedicalAllowance) {
                            $('#medicalallowance-error').html(data.errors.MedicalAllowance[0]);
                        }
                        if (data.errors.HomeRentAllowance) {
                            $('#homerentallowance-error').html(data.errors.HomeRentAllowance[0]);
                        }
                        if (data.errors.TransportAllowance) {
                            $('#transportallowance-error').html(data.errors.TransportAllowance[0]);
                        }
                        if (data.errors.Bonus) {
                            $('#bonus-error').html(data.errors.Bonus[0]);
                        }
                        if (data.errors.OthersEarning) {
                            $('#others-error').html(data.errors.OthersEarning[0]);
                        }
                        if (data.errors.Tax) {
                            $('#tax-error').html(data.errors.Tax[0]);
                        }
                        if (data.errors.ProvidentFund) {
                            $('#profidentfund-error').html(data.errors.ProvidentFund[0]);
                        }
                        if (data.errors.Loan) {
                            $('#loan-error').html(data.errors.Loan[0]);
                        }
                        if (data.errors.OtherDeduction) {
                            $('#othersdec-error').html(data.errors.OtherDeduction[0]);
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
                        closeRegisterModal();
                    }
                }
            });
        });

        function salaryEditFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#recId").val(recordId);
            j=0;
            $.get("/showsalary"+'/'+recordId , function(data) {
                $.each(data.salarylist, function(key, value) {
                    $('#SalaryName').val(value.SalaryName);
                    $('#BasicSalary').val(value.BasicSalary);
                    $('#NetSalary').val(value.NetSalary);
                    $('#MedicalAllowance').val(value.MedicalAllowance);
                    $('#HomeRentAllowance').val(value.HomeRentAllowance);
                    $('#TransportAllowance').val(value.TransportAllowance);
                    $('#Bonus').val(value.Bonus);
                    $('#OtherEarning').val(value.OtherEarning);
                    $('#Tax').val(value.Tax);
                    $('#ProvidentFund').val(value.ProvidentFund);
                    $('#Loan').val(value.Loan);
                    $('#OtherDeduction').val(value.OtherDeduction);
                    
                    $("#Description").val(value.Description);
                    $('#status').select2('destroy');
                    $('#status').val(value.Status).trigger('change').select2({
                            minimumResultsForSearch: -1
                        }
                    );
                });
                calculateNetSalary();
            });
            $("#modaltitle").html("Edit Salary");
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').hide();
            $("#inlineForm").modal('show'); 
        }

        function salaryInfoFn(recordId) { 
            $.get("/showsalary"+'/'+recordId , function(data) {
                $.each(data.salarylist, function(key, value) {
                    $("#salarynamelbl").html(value.SalaryName);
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

                    $("#basicsalaryinfo").html(numformat(value.BasicSalary.toFixed(2)));
                    $("#medicalallowanceinfo").html(numformat(value.MedicalAllowance.toFixed(2)));
                    $("#homerentallowanceinfo").html(numformat(value.HomeRentAllowance.toFixed(2)));
                    $("#transprtallowanceinfo").html(numformat(value.TransportAllowance.toFixed(2)));
                    $("#bonusinfo").html(numformat(value.Bonus.toFixed(2)));
                    $("#otherearninginfo").html(numformat(value.OtherEarning.toFixed(2)));
                    $("#taxinfo").html(numformat(value.Tax.toFixed(2)));
                    $("#pfinfo").html(numformat(value.ProvidentFund.toFixed(2)));
                    $("#loaninfo").html(numformat(value.Loan.toFixed(2)));
                    $("#otherdeductioninfo").html(numformat(value.OtherDeduction.toFixed(2)));

                    var earnings=parseFloat(value.BasicSalary)+parseFloat(value.MedicalAllowance)+parseFloat(value.HomeRentAllowance)+parseFloat(value.TransportAllowance)+parseFloat(value.Bonus)+parseFloat(value.OtherEarning);
                    var deductions=parseFloat(value.Tax)+parseFloat(value.ProvidentFund)+parseFloat(value.Loan)+parseFloat(value.OtherDeduction);
                    var netsalary=parseFloat(earnings)-parseFloat(deductions);

                    $("#totalearninginfo").html(numformat(earnings.toFixed(2)));
                    $("#totaldeductioninfo").html(numformat(deductions.toFixed(2)));
                    $("#netsalaryinfo").html(numformat(netsalary.toFixed(2)));
                });
            });
            $("#informationmodal").modal('show');
        }

        function salaryDeleteFn(recordId) { 
            var settcnt=0;
            var detcnt=0;
            $("#delRecId").val(recordId);
            $.get("/showsalary"+'/'+recordId , function(data) {
                // settcnt=data.settcnt;
                // detcnt=data.bankdetcnt;
                // if(parseFloat(detcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, there is an account number under this bank","Error");
                // }
                // else if(parseFloat(settcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, settlement is saved with this bank","Error");
                // }
                // else if(parseFloat(detcnt)==0 && parseFloat(settcnt)==0){
                    $('#deleterecbtn').text('Delete');
                    $('#deleterecbtn').prop("disabled", false);
                    $("#deletemodal").modal('show');
                //}
            });
        }

        $('#deleterecbtn').click(function() {
            var delform = $("#deleteForm");
            var formData = delform.serialize();
            $.ajax({
                url: '/deletesalary',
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

        function calculateNetSalary() {
            var basicsalary= $('#BasicSalary').val()||0;
            var medicalallowance= $('#MedicalAllowance').val()||0;
            var homerentallowance= $('#HomeRentAllowance').val()||0;
            var transportallowance= $('#TransportAllowance').val()||0;
            var bonus= $('#Bonus').val()||0;
            var otherearning= $('#OtherEarning').val()||0;

            var tax= $('#Tax').val()||0;
            var profidentfund= $('#ProvidentFund').val()||0;
            var loan= $('#Loan').val()||0;
            var otherdeduction= $('#OtherDeduction').val()||0;

            var earnings=parseFloat(basicsalary)+parseFloat(medicalallowance)+parseFloat(homerentallowance)+parseFloat(transportallowance)+parseFloat(bonus)+parseFloat(otherearning);
            var deductions=parseFloat(tax)+parseFloat(profidentfund)+parseFloat(loan)+parseFloat(otherdeduction);
            var netsalary=parseFloat(earnings)-parseFloat(deductions);
            
            $('#netsalarylbl').html("Net Salary: "+numformat(netsalary.toFixed(2)));
            $('#NetSalary').val(netsalary.toFixed(2));
            $('#netsalary-error').html('');
        }

        function closeRegisterModal() {
            $('#SalaryName').val("");
            $('#BasicSalary').val("");
            $('#NetSalary').val("");
            $('#MedicalAllowance').val("");
            $('#HomeRentAllowance').val("");
            $('#TransportAllowance').val("");
            $('#Bonus').val("");
            $('#OtherEarning').val("");
            $('#Tax').val("");
            $('#ProvidentFund').val("");
            $('#Loan').val("");
            $('#OtherDeduction').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $('#netsalarylbl').text("");
            $('#name-error').html('');
            $('#basicsalary-error').html('');
            $('#netsalary-error').html('');
            $('#medicalallowance-error').html('');
            $('#homerentallowance-error').html('');
            $('#transportallowance-error').html('');
            $('#bonus-error').html('');
            $('#others-error').html('');
            $('#tax-error').html('');
            $('#profidentfund-error').html('');
            $('#loan-error').html('');
            $('#othersdec-error').html('');
            $('#description-error').html('');
            $('#status-error').html('');
            $('#recId').val("");
            $('#operationtypes').val("1");
            $('#status').select2({
                minimumResultsForSearch: -1
            });
			$('#status').val("Active");
            var oTable = $('#laravel-datatable-crud').dataTable();
            oTable.fnDraw(false);
        }

        function salaryNameFn() {
            $('#name-error').html('');
        }

        function basicsalaryFn() {
            $('#basicsalary-error').html('');
            calculateNetSalary();
        }

        function netsalaryFn() {
            $('#netsalary-error').html('');
        }

        function medicalallowanceFn() {
            $('#medicalallowance-error').html('');
            calculateNetSalary();
        }

        function homerentallowanceFn() {
            $('#homerentallowance-error').html('');
            calculateNetSalary();
        }

        function transportallowanceFn() {
            $('#transportallowance-error').html('');
            calculateNetSalary();
        }

        function bonusFn() {
            $('#bonus-error').html('');
            calculateNetSalary();
        }

        function otherearningFn() {
            $('#others-error').html('');
            calculateNetSalary();
        }
        
        function taxFn() {
            $('#tax-error').html('');
            calculateNetSalary();
        }

        function profidentfundFn() {
            $('#profidentfund-error').html('');
            calculateNetSalary();
        }

        function loanFn() {
            $('#loan-error').html('');
            calculateNetSalary();
        }

        function othersdeductionFn() {
            $('#othersdec-error').html('');
            calculateNetSalary();
        }
        
        function descriptionfn() {
            $('#description-error').html('');
        }

        function statusFn() {
            $('#status-error').html('');
        }

        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
    </script>
@endsection
