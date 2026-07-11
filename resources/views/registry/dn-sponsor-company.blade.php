@extends('layout.app1')

@section('title')
    Sponsor Companies
@endsection

@section('content')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Sponsor Companies</h3>
                            <button type="button" id="sponsorCompanyAddButton" class="btn btn-gradient-info btn-sm"
                                data-toggle="modal" data-target="#sponsorCompanyFormModal">Add</button>
                        </div>
                        <div class="card-datatable">
                            @include('inc.messsages')
                            <div style="width:98%; margin-left:1%;">
                                <div class="table-responsive">
                                    <table id="sponsorCompanyTable"
                                        class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                        style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="width:7%;">#</th>
                                                <th>Sponsor Type</th>
                                                <th>Company Name</th>
                                                <th>Contract No</th>
                                                <th>Contract End Date</th>
                                                <th>Status</th>
                                                <th style="width:7%;">Action</th>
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

    <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert"
        style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
        <div class="toast-body">
            <strong id="toast-massages"></strong>
            <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    {{-- sponsor-company form modal --}}
    <div class="modal fade" id="sponsorCompanyFormModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsorCompanyFormModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsorCompanyFormModalTitle">Sponsor Company</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="sponsorCompanyForm" name="sponsorCompanyForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="sponsorCompanyID" id="sponsorCompanyID" value="0"
                            class="spo-text-field">
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="sponsor_type">Company Type <span class="text-danger">*</span></label>
                                <select id="sponsor_type" name="sponsor_type" class="custom-select spo-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsor_type') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger spo-error-label" id="sponsor_type-error"></small>
                            </div>
                            <div class="form-group col-8">
                                <label for="company_name">Company Name <span class="text-danger">*</span></label>
                                <input type="text" id="company_name" name="company_name"
                                    class="form-control spo-text-field" placeholder="Enter Company Name" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="company_name-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="contract_start_date">Contract Start Date <span
                                        class="text-danger">*</span></label>
                                <input id="contract_start_date" name="contract_start_date"
                                    placeholder="Enter Contract Start Date" type="date" value=""
                                    class="form-control spo-text-field" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_start_date-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="contract_end_date">Contract End Date <span class="text-danger">*</span></label>
                                <input id="contract_end_date" name="contract_end_date"
                                    placeholder="Enter Contract End Date" type="date" value=""
                                    class="form-control spo-text-field" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_end_date-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="contract_duration">Contract Duration (days) <span
                                        class="text-danger">*</span></label>
                                <input type="number" id="contract_duration" name="contract_duration"
                                    class="form-control spo-text-field" placeholder="Enter Contract Duration"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_duration-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="contract_no">Contract No. <span class="text-danger">*</span></label>
                                <input type="text" id="contract_no" name="contract_no"
                                    class="form-control spo-text-field" placeholder="Enter Contract No."
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_no-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="contract_attachment">Contract Attachment <span
                                        class="text-danger">*</span></label>
                                <input type="file" id="contract_attachment" name="contract_attachment"
                                    class="form-control spo-text-field" required="required"
                                    onkeypress="removeTextfieldValidation(this)" accept="application/pdf">
                                <small class="text-danger spo-error-label" id="contract_attachment-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="company_status">Status <span class="text-danger">*</span></label>
                                <select id="company_status" name="company_status" class="custom-select spo-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsor_company_status') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger spo-error-label" id="company_status-error"></small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="savesponsorCompany" type="button" class="btn btn-primary"
                        onclick="sponsorCompanySave();">
                        <span>Save</span></button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end of sponsor-company form modal  -->

    {{-- sponsor-company info modal --}}
    <div class="modal fade" id="sponsorCompanyInfoModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsorCompanyInfoModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsorCompanyInfoModalTitle">Sponsor Company Info</h5>
                    <div class="row">
                        <div style="text-align: right; margin-right: 10px" id="cardStatusLabel">
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <div class="nav-horizontal">
                                        <ul class="nav nav-tabs justify-content-center" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="company-tab" data-toggle="tab"
                                                    aria-controls="tabCompany" href="#tabCompany" role="presentation"
                                                    aria-selected="true">Company Info</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="staff-tab" data-toggle="tab"
                                                    aria-controls="tabStaff" href="#tabStaff" role="presentation"
                                                    aria-selected="false">Staff Info</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tabCompany" role="tabpanel"
                                                aria-labelledby="company-tab">
                                                <div class="row">
                                                    <div class="col">
                                                        <input type="hidden" id="id">
                                                        <div class="row">
                                                            <div class="col">
                                                                <p>
                                                                    Company Name <br>
                                                                    <b id="spo_company_name_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                            <div class="col">
                                                                <p>
                                                                    Sponsor Type <br>
                                                                    <b id="spo_sponsor_type_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <p>
                                                                    Contract No.<br>
                                                                    <b id="spo_contract_no_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                            <div class="col">
                                                                <p>
                                                                    Contract Duration<br>
                                                                    <b id="spo_contract_duration_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <p>
                                                                    Contract Start Date<br>
                                                                    <b id="spo_contract_start_date_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                            <div class="col">
                                                                <p>
                                                                    Contract End Date<br>
                                                                    <b id="spo_contract_end_date_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <p>
                                                                    Status <br>
                                                                    <b id="spo_company_status_label"></b>
                                                                </p>
                                                            </div>
                                                            <div class="col">
                                                                <p>
                                                                    Contract Attachment <br>
                                                                    <b id="spo_contract_attachment_label"
                                                                        class="spo-text-label"></b>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Action</h6>
                                                            </div>
                                                            <div class="card-body scroll scrdiv">
                                                                <ul class="timeline" id="sponsor_company_minilog"
                                                                    style="height:150px;">
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="nav-horizontal">
                                                            <ul class="nav nav-tabs justify-content-center"
                                                                role="tablist">
                                                                <li class="nav-item">
                                                                    <a class="nav-link active" id="one-tab"
                                                                        data-toggle="tab" aria-controls="tabOne"
                                                                        href="#tabOne" role="presentation"
                                                                        aria-selected="true">Discount Info</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" id="two-tab" data-toggle="tab"
                                                                        aria-controls="tabTwo" href="#tabTwo"
                                                                        role="presentation" aria-selected="false">Credit
                                                                        Info</a>
                                                                </li>
                                                            </ul>
                                                            <div class="tab-content">
                                                                <div class="tab-pane active" id="tabOne"
                                                                    role="tabpanel" aria-labelledby="one-tab">
                                                                    <div class="row">
                                                                        <div class="col">
                                                                            <button type="button"
                                                                                id="manageSponsorDiscount"
                                                                                class="btn btn-sm btn-primary"
                                                                                data-toggle="modal"
                                                                                data-target="#discountConfigFormModal">Manage
                                                                                Discount</button>
                                                                        </div>
                                                                        <div class="col">
                                                                            <table class="table table-sm table-striped">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Condition Type</th>
                                                                                        <th>Condition Value</th>
                                                                                        <th>Discount Type</th>
                                                                                        <th>Discount Value</th>
                                                                                        <th>Discount for Family</th>
                                                                                        <th>Credit Type</th>
                                                                                        <th>Credit Value</th>
                                                                                        <th>Credit for Family</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>Bill Range</td>
                                                                                        <td>Bill Total</td>
                                                                                        <td>1000 - 3000</td>
                                                                                        <td>10%</td>
                                                                                        <td>5%</td>
                                                                                        <td>Limit(ETB)</td>
                                                                                        <td>500</td>
                                                                                        <td>300</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Case Type</td>
                                                                                        <td>Emergency</td>
                                                                                        <td>YES</td>
                                                                                        <td>20%</td>
                                                                                        <td>15%</td>
                                                                                        <td>Limit(ETB)</td>
                                                                                        <td>5000</td>
                                                                                        <td>3000</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Treatment Type</td>
                                                                                        <td>Treatment xx</td>
                                                                                        <td>YES</td>
                                                                                        <td>10%</td>
                                                                                        <td>8%</td>
                                                                                        <td>Limit(ETB)</td>
                                                                                        <td>1500</td>
                                                                                        <td>1000</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>General Type</td>
                                                                                        <td>Bill Total</td>
                                                                                        <td>YES</td>
                                                                                        <td>10%</td>
                                                                                        <td>8%</td>
                                                                                        <td>Limit(ETB)</td>
                                                                                        <td>1500</td>
                                                                                        <td>1000</td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane" id="tabTwo" role="tabpanel"
                                                                    aria-labelledby="two-tab">
                                                                    <div class="row">
                                                                        <div class="col">
                                                                            credi
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tabStaff" role="tabpanel"
                                                aria-labelledby="staff-tab">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="table-responsive">
                                                            <table id="sponsoredCustomerTable"
                                                                class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                                                style="width: 100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="width:7%;">#</th>
                                                                        <th>Customer Name</th>
                                                                        <th>Mobile No.</th>
                                                                        <th>Status</th>
                                                                        <th style="width:7%;">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="sponsoredCustomerTableBody"></tbody>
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
                </div>
                <div class="modal-footer">
                    <div class="col-xl-12 col-lg-12">
                        <div class="row">
                            <div class="col-xl-10 col-lg-12">
                                <button type="button" id="sponsorCompanyEditButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-pen"></i> Edit
                                </button>
                                <button type="button" id="sponsorCompanyVoidButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-trash"></i> Void
                                </button>
                            </div>
                            <div class="col-xl-2 col-lg-12" style="text-align:right;">
                                <button id="closebutton" type="button"
                                    class="btn btn-danger waves-effect waves-float waves-light btn-sm"
                                    data-dismiss="modal">
                                    <i class="fa-regular fa-xmark"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of sponsor-company info modal  -->

    {{-- sponsor-discount form modal --}}
    <div class="modal fade" id="discountConfigFormModal" tabindex="-1" role="dialog"
        aria-labelledby="discountConfigFormModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="discountConfigFormModalTitle">Discount Info</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="discountConfigForm" name="discountConfigForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="sponsorCompanyID" id="sponsorCompanyID" value="0"
                            class="spo-text-field">
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="sponsor_type">Condition Type <span class="text-danger">*</span></label>
                                <select id="sponsor_type" name="sponsor_type" class="custom-select spo-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (['Case Type', 'Treatment Type', 'Bill Range', 'General'] as $value)
                                        <option>{{ $value }}</option>
                                    @endforeach
                                </select>
                                <small class="text-danger spo-error-label" id="sponsor_type-error"></small>
                            </div>
                            <div class="form-group col-8">
                                <label for="company_name">Condition Value <span class="text-danger">*</span></label>
                                <input type="text" id="company_name" name="company_name"
                                    class="form-control spo-text-field" placeholder="Enter Company Name"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="company_name-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="contract_duration">Discount <span class="text-danger">*</span></label>
                                <input type="number" id="contract_duration" name="contract_duration"
                                    class="form-control spo-text-field" placeholder="- Select" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_duration-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="contract_duration">Discount Type <span class="text-danger">*</span></label>
                                <input type="number" id="contract_duration" name="contract_duration"
                                    class="form-control spo-text-field" placeholder="- Select" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_duration-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="contract_no">Discount Rate <span class="text-danger">*</span></label>
                                <input type="text" id="contract_no" name="contract_no"
                                    class="form-control spo-text-field" placeholder="Enter Discount Rate"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_no-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="contract_no">Discount for Family <span class="text-danger">*</span></label>
                                <input type="text" id="contract_no" name="contract_no"
                                    class="form-control spo-text-field" placeholder="Enter Discount for Family No."
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger spo-error-label" id="contract_no-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="company_status">Status <span class="text-danger">*</span></label>
                                <select id="company_status" name="company_status" class="custom-select spo-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsor_company_status') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger spo-error-label" id="company_status-error"></small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="savesponsorCompany" type="button" class="btn btn-primary"
                        onclick="sponsorCompanySave();">
                        <span>Save</span></button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end of sponsor-discount form modal  -->



    {{-- sponsored-customer form modal --}}
    <div class="modal fade" id="sponsoredCustomerFormModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsoredCustomerFormModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsoredCustomerFormModalTitle">Sponsored Customer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="sponsoredCustomerForm" name="sponsoredCustomerForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="sponsoredCustomerID" id="sponsoredCustomerID" value="0"
                            class="cus-text-field">
                        <div class="form-group row">
                            <div class="form-group col-8">
                                <label for="full_name">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" id="full_name" name="full_name"
                                    class="form-control cus-text-field" placeholder="Enter Customer Name"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="full_name-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="mobile_no">Mobile No. <span class="text-danger">*</span></label>
                                <input type="text" id="mobile_no" name="mobile_no"
                                    class="form-control cus-text-field" placeholder="Enter Mobile No."
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="mobile_no-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="cus_sponsor_type">Sponsor Type <span class="text-danger">*</span></label>
                                <select id="cus_sponsor_type" name="cus_sponsor_type"
                                    class="custom-select cus-select-box" required="required">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsor_type') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger cus-error-label" id="cus_sponsor_type-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="sponsor_company_id">Sponsor Company <span class="text-danger">*</span></label>
                                <select id="sponsor_company_id" name="sponsor_company_id"
                                    class="custom-select select2 cus-select-box" required="required">
                                    <option value="" hidden>- First, Select sponsor type
                                    </option>
                                </select>
                                <small class="text-danger cus-error-label" id="sponsor_company_id-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="customer_id">Customer ID No. <span class="text-danger">*</span></label>
                                <input type="number" id="customer_id" name="customer_id"
                                    class="form-control cus-text-field" placeholder="Enter Customer ID No. Duration"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="customer_id-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="id_expiry_date">ID Expiry Date <span class="text-danger">*</span></label>
                                <input id="id_expiry_date" name="id_expiry_date" placeholder="Enter ID expiry Date"
                                    type="date" value="" class="form-control cus-text-field"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="id_expiry_date-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="id_attachment">Customer ID Attachment <span
                                        class="text-danger">*</span></label>
                                <input type="file" id="id_attachment" name="id_attachment"
                                    class="form-control cus-text-field" required="required"
                                    onkeypress="removeTextfieldValidation(this)" accept="application/pdf">
                                <small class="text-danger cus-error-label" id="id_attachment-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="customer_status">Status <span class="text-danger">*</span></label>
                                <select id="customer_status" name="customer_status" class="custom-select cus-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsored_customer_status') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger cus-error-label" id="customer_status-error"></small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="savesponsoredCustomer" type="button" class="btn btn-primary"
                        onclick="sponsoredCustomerSave();">
                        <span>Save</span></button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end of form modal  -->

    {{-- sponsored customer info modal --}}
    <div class="modal fade" id="sponsoredCustomerInfoModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsoredCustomerInfoModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsoredCustomerInfoModalTitle">Sponsored Customer Info</h5>
                    <div class="row">
                        <div style="text-align: right; margin-right: 10px" id="cardStatusLabel">
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <div class="col">
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Customer Name <br>
                                                        <b id="cus_full_name_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Mobile No.<br>
                                                        <b id="cus_mobile_no_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Sponsor Type<br>
                                                        <b id="cus_sponsor_type_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Company Name<br>
                                                        <b id="cus_company_name_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Customer ID<br>
                                                        <b id="cus_customer_id_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        ID Expiry Date<br>
                                                        <b id="cus_id_expiry_date_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        ID Attachment <br>
                                                        <b id="cus_id_attachment_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Status <br>
                                                        <b id="cus_customer_status_label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="card-title">Action</h6>
                                                </div>
                                                <div class="card-body scroll scrdiv">
                                                    <ul class="timeline" id="sponsored_customer_minilog"
                                                        style="height:250px;">
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-xl-12 col-lg-12">
                        <div class="row">
                            <div class="col-xl-10 col-lg-12">
                                <button type="button" id="sponsoredCustomerEditButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-pen"></i> Edit
                                </button>
                                <button type="button" id="sponsoredCustomerVoidButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-trash"></i> Void
                                </button>
                            </div>
                            <div class="col-xl-2 col-lg-12" style="text-align:right;">
                                <button id="closebutton" type="button"
                                    class="btn btn-danger waves-effect waves-float waves-light btn-sm"
                                    data-dismiss="modal">
                                    <i class="fa-regular fa-xmark"></i> Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of sponsored customer info modal  -->
@endsection

@section('scripts')
    <script type="text/javascript">
        var gblIndex = 0;

        var sponsor_type = {
            @foreach (config('dn_options.sponsor_type') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var sponsor_company_status = {
            @foreach (config('dn_options.sponsor_company_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var sponsored_customer_status = {
            @foreach (config('dn_options.sponsored_customer_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        function setColoredStatus(statusCode, statusText) {
            let coloredStatus = '';
            let colorCode = '';
            if (statusCode == {{ config('dn_constants.draft_card_status') }}) {
                colorCode = 'text-secondary';
            } else if (statusCode == {{ config('dn_constants.pending_invoice_card_status') }}) {
                colorCode = 'text-warning';
            } else if ([{{ config('dn_constants.active_card_status') }},
                    {{ config('dn_constants.active_relative_status') }}
                ].includes(statusCode)) {
                colorCode = 'text-success';
            } else if (statusCode == {{ config('dn_constants.expired_card_status') }}) {
                colorCode = 'text-danger';
            } else if (statusCode == {{ config('dn_constants.void_card_status') }}) {
                colorCode = 'text-danger';
            }
            coloredStatus = `<span class="${colorCode}">${statusText}</span>`;
            return coloredStatus;
        }

        function setminilog(actions, targetPosition) {
            var list = '';
            var icons = ''
            var reason = '';
            var addedclass = '';
            $(targetPosition).html('');
            $.each(actions, function(index, value) {
                switch (value.status) {
                    case 'Draft':
                        icons = 'secondary timeline-point';
                        addedclass = 'text-secondary';
                        break;

                    case 'Created':
                        icons = 'secondary timeline-point';
                        addedclass = 'text-secondary';
                        break;
                    case 'Edited':
                        icons = 'warning timeline-point';
                        addedclass = 'text-warning';
                        reason = '';
                        break;
                    case 'Active':
                        icons = 'success timeline-point';
                        addedclass = 'text-success';
                        reason = '';
                        break;

                    case 'Reviewed':
                        icons = 'success timeline-point';
                        addedclass = 'text-success';
                        reason = '';
                        break;
                    case 'Void':
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                        break;
                    case 'Rejected':
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                        break;
                    default:
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '';
                        break;
                }
                list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                    icons +
                    ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
                    addedclass + '">' + value.action +
                    '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                    '</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                    .time + '</span>' + reason + '</div></li>';

            });
            $(targetPosition).append(list);
        }

        function removeTextfieldValidation(elem) {
            let errorId = '#' + elem.id + '-error';
            $(errorId).html("");
        }

        function setvaluestoemptySpo() {
            // error labels
            $('.spo-error-label').text('');
            // text fields
            $(".spo-text-field").val('');
            // select boxes
            $('.spo-select-box').val(null).change();
        }

        function setEmptyLabelsSpo() {
            // patient status label
            $('.spo-text-label').text('');
            $('.spo-html-label').html('');
        }

        $('#sponsorCompanyAddButton').click(function() {
            setvaluestoemptySpo();
        });

        function sponsorCompanySave() {
            const dataForm = $('#sponsorCompanyForm')[0];
            var formData = new FormData(dataForm);
            $.ajax({
                type: "POST",
                url: "{{ url('save-sponsor-company') }}",
                data: formData,
                dataType: 'json',
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting the content-type
                beforeSend: function() {
                    cardSection.block({
                        message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                complete: function() {
                    cardSection.block({
                        message: '',
                        timeout: 1,
                        css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                        },
                    });
                },
                error: function(response) {
                    var errors = response.responseJSON.errors;
                    if (errors) {
                        if (errors.sponsor_type) {
                            $('#sponsor_type-error').html(errors.sponsor_type[0]);
                        }
                        if (errors.company_name) {
                            $('#company_name-error').html(errors.company_name[0]);
                        }
                        if (errors.contract_no) {
                            $('#contract_no-error').html(errors.contract_no[0]);
                        }
                        if (errors.contract_attachment) {
                            $('#contract_attachment-error').html(errors.contract_attachment[0]);
                        }
                        if (errors.contract_duration) {
                            $('#contract_duration-error').html(errors.contract_duration[0]);
                        }
                        if (errors.contract_start_date) {
                            $('#contract_start_date-error').html(errors.contract_start_date[0]);
                        }
                        if (errors.contract_end_date) {
                            $('#contract_end_date-error').html(errors.contract_end_date[0]);
                        }
                        if (errors.company_status) {
                            $('#company_status-error').html(errors.company_status[0]);
                        }
                    }
                },
                success: function(response) {
                    if (response.success) {
                        toastrMessage('success', 'Sponsor company is successfully saved', 'Save!');
                        $("#sponsorCompanyFormModal").modal('hide');
                        var oTable = $('#sponsorCompanyTable').dataTable();
                        oTable.fnDraw(false);
                        switch (id) {
                            case 0:
                                gblIndex = 0;
                                break;
                            default:
                                gblIndex = gblIndex;
                                break;
                        }
                    } else {
                        toastrMessage('error', response, 'Whoops');
                    }
                }
            });
        }

        $(document).ready(function() {

            $(function() {
                cardSection = $('#page-block');
            });

            sponsorCompanyList();
            // --- record list
            function sponsorCompanyList() {
                ptTable = $('#sponsorCompanyTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    fixedHeader: true,
                    searchHighlight: true,
                    destroy: true,
                    lengthMenu: [
                        [50, 100],
                        [50, 100]
                    ],
                    "pagingType": "simple",
                    language: {
                        search: '',
                        searchPlaceholder: "Search here"
                    },
                    dom: '<"row mt-75"' +
                        '<"col-lg-12 col-xl-6" f>' +
                        '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                        '>t' +
                        '<"d-flex justify-content-between mx-2 row mb-1"' +
                        '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                        '<"col-sm-12 col-md-3"p>' +
                        '>',
                    buttons: [],
                    ajax: {
                        url: "{{ url('list-sponsor-companies') }}",
                        type: 'GET',
                        beforeSend: function() {
                            cardSection.block({
                                message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                        complete: function() {
                            cardSection.block({
                                message: '',
                                timeout: 1,
                                css: {
                                    backgroundColor: '',
                                    color: '',
                                    border: ''
                                },
                            });
                            setFocus('#sponsorCompanyTable');
                        },
                    },
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'sponsor_type',
                            name: 'sponsor_type',
                        },
                        {
                            data: 'company_name',
                            name: 'company_name',
                        },
                        {
                            data: 'contract_no',
                            name: 'contract_no',
                        },
                        {
                            data: 'contract_end_date',
                            name: 'contract_end_date',
                        },
                        {
                            data: 'status',
                            name: 'status',
                        },
                        {
                            data: 'id',
                            name: 'id',
                            orderable: false,
                        },
                    ],
                    columnDefs: [{
                            targets: 1,
                            render: function(data, type, row, meta) {
                                return sponsor_type[data];
                            }
                        },
                        {
                            targets: 5,
                            render: function(data, type, row, meta) {
                                return setColoredStatus(data, sponsor_company_status[data]);
                            }
                        },
                        {
                            targets: 6,
                            render: function(data, type, row, meta) {
                                var anchor =
                                    '<a data-id=' + data +
                                    ' class="sponsorCompanyInfoButton text-info"><i class="fa fa-sharp fa-regular fa-info-circle fa-xl" ></i></a>';
                                return anchor;
                            }
                        },
                    ],
                });
            }

            // --- set focus on active record
            function setFocus(targetTable) {
                $($(targetTable + ' tbody > tr')[gblIndex]).addClass('selected');
            }

            $('#sponsorCompanyTable tbody').on('click', 'tr', function() {
                $('#sponsorCompanyTable tbody > tr').removeClass('selected');
                $(this).addClass('selected');
                gblIndex = $(this).index();
            });

            // --- record info
            $('body').on('click', '.sponsorCompanyInfoButton', function() {

                setEmptyLabelsSpo();

                let recordId = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsor-company') }}/" + recordId,
                    beforeSend: function() {
                        cardSection.block({
                            message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    complete: function() {
                        cardSection.block({
                            message: '',
                            timeout: 1,
                            css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                            },
                        });
                        $('#sponsorCompanyInfoModal').modal('show');
                    },
                    success: function(response) {
                        var item = response.sponsor_company;
                        $('#id').val(item.id);
                        $('#sponsorCompanyEditButton').attr('data-id', item.id);
                        $('#sponsorCompanyID').val(item.id);
                        $('#spo_sponsor_type_label').text(sponsor_type[item.sponsor_type]);
                        $('#spo_company_name_label').text(item.company_name);
                        $('#spo_contract_no_label').text(item.contract_no);
                        $('#spo_contract_start_date_label').text(item.contract_start_date);
                        $('#spo_contract_end_date_label').text(item.contract_end_date);
                        $('#spo_contract_duration_label').text(item.contract_duration);
                        $('#spo_contract_attachment_label').text(item.contract_attachment);
                        $('#spo_company_status_label').html(setColoredStatus(item.status,
                            sponsor_company_status[item.status]));
                        populateSponsoredCustomersTable(response.sponsored_customers);
                        setminilog(response.actions, '#sponsor_company_minilog');
                    }
                });
            });

            $('#sponsorCompanyEditButton').click(function() {
                var id = $(this).data('id');

                setvaluestoemptySpo();

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsor-company') }}/" + id,
                    beforeSend: function() {
                        cardSection.block({
                            message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    complete: function() {
                        cardSection.block({
                            message: '',
                            timeout: 1,
                            css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                            },
                        });
                        $('#sponsorCompanyInfoModal').modal('hide');
                        $('#sponsorCompanyFormModal').modal('show');
                        $("#sponsorCompanyFormTitle").text("Edit Sponsor Company");
                        $("#savesponsorCompany").find('span').text("Update");
                        $(".spo-error-label").text("");
                    },
                    success: function(response) {
                        var valueOfElement = response.sponsor_company;
                        $('#sponsorCompanyID').val(valueOfElement.id);
                        // ---
                        $('#sponsor_type').val(valueOfElement.sponsor_type).change();
                        $('#company_name').val(valueOfElement.company_name);
                        $('#contract_no').val(valueOfElement.contract_no);
                        $('#contract_duration').val(valueOfElement.contract_duration);
                        $('#contract_start_date').val(valueOfElement.contract_start_date);
                        $('#contract_end_date').val(valueOfElement.contract_end_date);
                        $('#company_status').val(valueOfElement.status).change();
                    }
                });
            });
        });

        function populateSponsoredCustomersTable(data) {
                let rows = '';
                data.forEach(item => {
                    let statusText = setColoredStatus(item.status, sponsored_customer_status[item.status]);
                    rows +=
                        `<tr><td>${item.id}</td><td>${item.full_name}</td><td>${item.mobile_no}</td><td><b>${statusText}</b></td><td><a data-id="${item.id}" class="sponsoredCustomerInfoButton text-info"><i class="fa fa-sharp fa-regular fa-info-circle fa-xl"></i></a></td></tr>`;
                });

                // Check if DataTable is already initialized
                let table = $('#sponsoredCustomerTable').DataTable();
                if ($.fn.DataTable.isDataTable('#sponsoredCustomerTable')) {
                    // Destroy the existing DataTable instance
                    table.destroy();
                }

                // Update the table body with new rows
                $('#sponsoredCustomerTableBody').html(rows);

                // Reinitialize the DataTable
                $('#sponsoredCustomerTable').DataTable({
                    pageLength: 5,
                    language: {
                        search: '',
                        searchPlaceholder: "Search here"
                    },
                    "pagingType": "simple",
                    dom: '<"row mt-75"' +
                        '<"col-lg-12 col-xl-6" f>' +
                        '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                        '>t' +
                        '<"d-flex justify-content-between mx-2 row mb-1"' +
                        '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                        '<"col-sm-12 col-md-3"p>' +
                        '>',
                    buttons: [{
                        text: 'Add Sponsored Staff',
                        className: 'btn btn-primary btn-sm',
                        attr: {
                            href: '#sponsoredCustomerFormModal',
                            id: 'sponsoredCustomerAddButton',
                            'data-toggle': 'modal'
                        },
                    }],
                });
            }

        // sponsored customers

        function setvaluestoemptyCus() {
            // error labels
            $('.cus-error-label').text('');
            // text fields
            $(".cus-text-field").val('');
            // select boxes
            $('.cus-select-box').val(null).change();
            $('#customer_status').val({{config('dn_constants.default_record_status')}}).change();
        }

        function setEmptyLabelsCus() {
            // patient status label
            $('.cus-text-label').text('');
            $('.cus-html-label').html('');
        }

        function sponsoredCustomerSave() {
            const dataForm = $('#sponsoredCustomerForm')[0];
            var formData = new FormData(dataForm);
            $.ajax({
                type: "POST",
                url: "{{ url('save-sponsored-customer') }}",
                data: formData,
                dataType: 'json',
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting the content-type
                beforeSend: function() {
                    cardSection.block({
                        message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                complete: function() {
                    cardSection.block({
                        message: '',
                        timeout: 1,
                        css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                        },
                    });
                },
                error: function(response) {
                    var errors = response.responseJSON.errors;
                    if (errors) {
                        if (errors.sponsor_type) {
                            $('#cus_sponsor_type-error').html(errors.sponsor_type[0]);
                        }
                        if (errors.company_name) {
                            $('#sponsor_company_id-error').html(errors.sponsor_company_id[0]);
                        }
                        if (errors.full_name) {
                            $('#full_name-error').html(errors.full_name[0]);
                        }
                        if (errors.mobile_no) {
                            $('#mobile_no-error').html(errors.mobile_no[0]);
                        }
                        if (errors.id_attachment) {
                            $('#id_attachment-error').html(errors.id_attachment[0]);
                        }
                        if (errors.id_expiry_date) {
                            $('#id_expiry_date-error').html(errors.id_expiry_date[0]);
                        }
                        if (errors.customer_id) {
                            $('#customer_id-error').html(errors.customer_id[0]);
                        }
                        if (errors.customer_status) {
                            $('#customer_status-error').html(errors.customer_status[0]);
                        }
                    }
                },
                success: function(response) {
                    if (response.success) {
                        toastrMessage('success', 'Sponsored customer is successfully saved', 'Save!');
                        $("#sponsoredCustomerFormModal").modal('hide');
                        populateSponsoredCustomersTable(response.sponsored_customers);
                        switch (id) {
                            case 0:
                                gblIndex = 0;
                                break;
                            default:
                                gblIndex = gblIndex;
                                break;
                        }
                    } else {
                        toastrMessage('error', response, 'Whoops');
                    }
                }
            });
        }

        $(document).ready(function() {


            $('#sponsoredCustomerTable tbody').on('click', 'tr', function() {
                $('#sponsoredCustomerTable tbody > tr').removeClass('selected');
                $(this).addClass('selected');
                gblIndex = $(this).index();
            });

            // --- record info
            $('body').on('click', '.sponsoredCustomerInfoButton', function() {

                setEmptyLabelsCus();

                let recordId = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsored-customer') }}/" + recordId,
                    beforeSend: function() {
                        cardSection.block({
                            message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    complete: function() {
                        cardSection.block({
                            message: '',
                            timeout: 1,
                            css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                            },
                        });
                        $('#sponsoredCustomerInfoModal').modal('show');
                    },
                    success: function(response) {
                        var item = response.sponsored_customer;
                        $('#sponsoredCustomerEditButton').attr('data-id', item.id);
                        $('#cus_sponsor_type_label').text((response.sponsor_company) ?
                            sponsor_type[response.sponsor_company.sponsor_type] : 'N/A');
                        $('#cus_company_name_label').text((response.sponsor_company) ? response
                            .sponsor_company.company_name : 'N/A');
                        $('#cus_full_name_label').text(item.full_name);
                        $('#cus_mobile_no_label').text(item.mobile_no);
                        $('#cus_customer_id_label').text(item.customer_id);
                        $('#cus_id_expiry_date_label').text(item.id_expiry_date);
                        $('#cus_id_attachment_label').text(item.id_attachment);
                        $('#cus_customer_status_label').html(setColoredStatus(item.status,
                            sponsored_customer_status[item.status]));

                        setminilog(response.actions, '#sponsored_customer_minilog');
                    }
                });
            });

            $('#sponsoredCustomerEditButton').click(function() {
                var id = $(this).data('id');

                setvaluestoemptyCus();

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsored-customer') }}/" + id,
                    beforeSend: function() {
                        cardSection.block({
                            message: '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    complete: function() {
                        cardSection.block({
                            message: '',
                            timeout: 1,
                            css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                            },
                        });
                        $('#sponsoredCustomerInfoModal').modal('hide');
                        $('#sponsoredCustomerFormModal').modal('show');
                        $("#sponsoredCustomerFormTitle").text("Edit Sponsored Customer");
                        $("#savesponsoredCustomer").find('span').text("Update");
                    },
                    success: function(response) {
                        var valueOfElement = response.sponsored_customer;
                        $('#sponsoredCustomerID').val(valueOfElement.id);
                        // ---
                        $('#cus_sponsor_type').val((response.sponsor_company) ? response
                            .sponsor_company.sponsor_type : null).change();
                        $('#sponsor_company_id').val(valueOfElement.sponsor_company_id)
                            .change();
                        $('#full_name').val(valueOfElement.full_name);
                        $('#mobile_no').val(valueOfElement.mobile_no);
                        $('#customer_id').val(valueOfElement.customer_id);
                        $('#id_expiry_date').val(valueOfElement.id_expiry_date);
                        // $('#id_attachment').val(valueOfElement.id_attachment);
                        $('#customer_status').val(valueOfElement.status).change();
                    }
                });
            });

            $('#cus_sponsor_type').change(function() {
                let spType = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "{{ url('get-sponsor-companies') }}/" + spType,
                    success: function(response) {
                        const spComps = response.data;
                        let opts = '';
                        spComps.map(function(item) {
                            opts +=
                                `<option value="${item.id}">${item.company_name}</option>`;
                        });
                        $('#sponsor_company_id').html(opts);
                        $('#sponsor_company_id').val(null);
                        $('#sponsor_company_id').select2({
                            placeholder: "- Select",
                        });
                    }
                });
            });

        });
    </script>
@endsection
