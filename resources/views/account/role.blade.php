@extends('layout.app1')
@section('title')
@endsection
@section('content')
@can('Role-View')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Roles</h3>
                            @can('Role-Add')
                            <button type="button" class="btn btn-gradient-info btn-sm addrole" data-toggle="modal" data-target="">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <div>
                                    <table id="laravel-datatable-b1" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th style="width:3%">#</th>
                                                <th style="width:46%">Role Name</th>
                                                <th style="width:46%">Status</th>
                                                <th style="width:5%">Action</th>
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
    <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert" style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
        <div class="toast-body">
            <strong id="toast-massages"></strong>
            <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    <div class="modal fade" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="roleregmodaltitle" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="roleregmodaltitle">Add Role & Permission</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <section id="input-mask-wrapper">
                            <div class="col-xl-12">
                                <div class="row">
                                    <div class="col-xl-4" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                        <div class="divider">
                                            <div class="divider-text">Role Section</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <label strong style="font-size: 14px;">Role Name</label>
                                                <div class="form-group">
                                                    <input type="hidden" class="form-control" name="roleID" id='roleID' />
                                                    <input type="text" placeholder="Enter Role Name here..." class="form-control" name="role" id='role' onkeyup="removeNameValidation()" autofocus/>
                                                    <span class="text-danger">
                                                        <strong id="role-error"></strong>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-xl-4 mt-1">
                                                <label strong style="font-size: 14px;">Status</label>
                                                <div class="form-group">
                                                    <select class="form-control" name="status" id="status" onchange="reqstatusVal()">
                                                        <option value="Active">Active</option>
                                                        <option value="Inactive">Inactive </option>
                                                    </select>
                                                    <span class="text-danger">
                                                        <strong id="status-error"></strong>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-xl-8 mt-1">
                                                <label strong style="font-size: 14px;">Description</label>
                                                <div class="form-group">
                                                        <textarea type="text" placeholder="Write Description here..." class="form-control" rows="3" name="description" id="description"> </textarea>
                                                        <span class="text-danger">
                                                            <strong id="description-error"></strong>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-8">
                                        <div class="divider">
                                            <div class="divider-text">Permission Section</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-3">
                                                <ul id="tree">
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="menu"></i>   Registry</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('Category')"><i data-feather="circle"></i>   Category</a></li>
                                                            <li><a href="#" onclick="showCard('UOM')"><i data-feather="circle"></i>   UOM</a></li>
                                                            <li><a href="#" onclick="showCard('Item')"><i data-feather="circle"></i>   Item/Service</a></li>
                                                            <li><a href="#" onclick="showCard('Customer')"><i data-feather="circle"></i>   Customer/Supplier</a></li>
                                                            <li><a href="#" onclick="showCard('Store')"><i data-feather="circle"></i>   Store/Shop</a></li>
                                                            <li><a href="#" onclick="showCard('Brand')"><i data-feather="circle"></i>   Brand & Model</a></li>
                                                            <li><a href="#" onclick="showCard('Bank')"><i data-feather="circle"></i>   Bank</a></li>
                                                            <li><a href="#" onclick="showCard('Devices')"><i data-feather="circle"></i>   Device</a></li>
                                                            <li><a href="#" onclick="showCard('StoreKiosk')"><i data-feather="circle"></i>   Store Kiosk</a></li>
                                                            <li><a href="#" onclick="showCard('Period')"><i data-feather="circle"></i>   Period</a></li>
                                                            <li><a href="#" onclick="showCard('Branch')"><i data-feather="circle"></i>   Branch</a></li>
                                                            <li><a href="#" onclick="showCard('Department')"><i data-feather="circle"></i>   Department</a></li>
                                                            <li><a href="#" onclick="showCard('Region')"><i data-feather="circle"></i>   Region</a></li>
                                                            <li><a href="#" onclick="showCard('Zone')"><i data-feather="circle"></i>   Zone</a></li>
                                                            <li><a href="#" onclick="showCard('Woreda')"><i data-feather="circle"></i>   Woreda</a></li>

                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#" onclick="moduleFn()"><i data-feather='archive'></i> Clinics</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('patient')"><i data-feather="circle"></i> Pateint</a></li>
                                                            <li><a href="#" onclick="showCard('paymentorder')"><i data-feather="circle"></i> Payment Order</a></li>
                                                            <li><a href="#" onclick="showCard('patientinvoice')"><i data-feather="circle"></i> Patient Invoice</a></li>
                                                            <li><a href="#" onclick="showCard('appoitment')"><i data-feather="circle"></i> Appointment</a></li>
                                                            <li><a href="#" onclick="showCard('triage')"><i data-feather="circle"></i> Triage</a></li>
                                                            <li><a href="#" onclick="showCard('treatment')"><i data-feather="circle"></i> Treatment</a></li>
                                                            <li><a href="#" onclick="showCard('radiography')"><i data-feather="circle"></i> Radiograpy</a></li>
                                                            <li><a href="#" onclick="showCard('laboratory')"><i data-feather="circle"></i> Laboratory</a></li>
                                                            <li><a href="#" onclick="showCard('prescription')"><i data-feather="circle"></i> Prescription</a></li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#" onclick="moduleFn()"><i class="fa-solid fa-spa"></i> Wellness</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('Client')"><i data-feather="circle"></i>   Client</a></li>
                                                            <li><a href="#" onclick="showCard('Service')"><i data-feather="circle"></i>   Service</a></li>
                                                            <li><a href="#" onclick="showCard('Spa_Setting')"><i data-feather="circle"></i> Setting</a></li>
                                                            <li><a href="#" onclick="showCard('Commission')"><i data-feather="circle"></i> Commission</a></li>
                                                    
                                                        </ul>
                                                    </li>                                                    
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="shopping-bag"></i>   Sales & Marketing</a>
                                                        <ul class="opt">
                                                             <li><a href="#" onclick="showCard('creditnote')"><i data-feather="circle"></i>Creditnote</a></li>
                                                             <li><a href="#" onclick="showCard('Salesorder')"><i data-feather="circle"></i>Sales Order</a></li>
                                                            <li><a href="#" onclick="showCard('Sales')"><i data-feather="circle"></i>   Sales</a></li>
                                                            <li><a href="#" onclick="showCard('proforma')"><i data-feather="circle"></i>   Proforma</a></li>
                                                            <li><a href="#" onclick="showCard('DO')"><i data-feather="circle"></i>   Delivery Order</a></li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="#" onclick="moduleFn()"><i data-feather="shopping-bag"></i>Procurement & Purchase</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="PRfn('pr')"><i data-feather="circle"></i>Purchase Request</a></li>
                                                            <li><a href="#" onclick="PRfn('rfq')"><i data-feather="circle"></i>Requeset For Qoate</a></li>
                                                            <li><a href="#" onclick="PRfn('pev')"><i data-feather="circle"></i>Purchase Evualation</a></li>
                                                            <li><a href="#" onclick="PRfn('tev')"><i data-feather="circle"></i>Technical Evaluation</a></li>
                                                            <li><a href="#" onclick="PRfn('fev')"><i data-feather="circle"></i>Financial Evaluation</a></li>
                                                            <li><a href="#" onclick="PRfn('proder')"><i data-feather="circle"></i>Purchase Order</a></li>
                                                            <li><a href="#" onclick="PRfn('pcontract')"><i data-feather="circle"></i>Purchase Contract</a></li>
                                                            <li><a href="#" onclick="PRfn('paymentrequest')"><i data-feather="circle"></i>Payment Request</a></li>
                                                            <li><a href="#" onclick="PRfn('purchaseinvoice')"><i data-feather="circle"></i>Purchase Invoice</a></li>
                                                        </ul>
                                                    </li>

                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="home"></i>   Warehouse & Inventory</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('Receiving')"><i data-feather="circle"></i>   Good Receiving</a></li>
                                                            <li><a href="#" onclick="showCard('Requisition')"><i data-feather="circle"></i>   Stock Requisition</a></li>
                                                            <li><a href="#" onclick="showCard('Transfer')"><i data-feather="circle"></i>   Stock Transfer</a></li>
                                                            <li><a href="#" onclick="showCard('Balance')"><i data-feather="circle"></i>   Stock Balance</a></li>
                                                            <li><a href="#" onclick="showCard('Adjustment')"><i data-feather="circle"></i>   Stock Adjustment</a></li>
                                                            <li><a href="#" onclick="showCard('Beginning')"><i data-feather="circle"></i>   Stock Beginning</a></li>
                                                            <li><a href="#" onclick="showCard('CommBeginning')"><i data-feather="circle"></i>   Commodity Beginning</a></li>
                                                            <li><a href="#" onclick="showCard('CommStockBalance')"><i data-feather="circle"></i>   Commodity Stock Balance</a></li>
                                                            <li><a href="#" onclick="showCard('Dispatch')"><i data-feather="circle"></i>   Dispatch</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="home"></i>   D S</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('DSI')"><i data-feather="circle"></i>   DS</a></li>
                                                            <li><a href="#" onclick="showCard('directstockIn')"><i data-feather="circle"></i>   Stock-IN</a></li>
                                                            <li><a href="#" onclick="showCard('directstockOut')"><i data-feather="circle"></i>   Stock-OUT</a></li>
                                                            <li><a href="#" onclick="showCard('directstockBalance')"><i data-feather="circle"></i>   Stock Balance</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="star"></i>   Utility</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('SalesSettlement')"><i data-feather="circle"></i>   Sales Settlement</a></li>
                                                            <li><a href="#" onclick="showCard('SalesClosing')"><i data-feather="circle"></i>   Income Follow-Up</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i class="fa fa-industry" aria-hidden="true"></i>  Production</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('bom')"><i data-feather="circle"></i>   Bill of Material (BOM)</a></li>
                                                            <li><a href="#" onclick="showCard('prorder')"><i data-feather="circle"></i>   Production Order</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i class="fa fa-user" aria-hidden="true"></i>   HR</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('LeaveRequest')"><i data-feather="circle"></i>  Leave Request</a></li>
                                                            <li><a href="#" onclick="showCard('ShiftSchedule')"><i data-feather="circle"></i>  Shift Schedule</a></li>
                                                            <li><a href="#" onclick="showCard('Attendance')"><i data-feather="circle"></i>  Attendance</a></li>
                                                            <li><a href="#" onclick="showCard('PayrollAdd')"><i data-feather="circle"></i>  Payroll Addition/Deduction</a></li>
                                                            <li><a href="#" onclick="showCard('Payroll')"><i data-feather="circle"></i>  Payroll</a></li>
                                                            <li><a href="#" onclick="moduleFn()"><i class="fa fa-cog" aria-hidden="true"></i> Set Up</a>
                                                                <ul class="opt">
                                                                    <li><a href="#" onclick="showCard('Overtime-Level')"><i data-feather="circle"></i>  Overtime Level</a></li>
                                                                    <li><a href="#" onclick="showCard('Holiday')"><i data-feather="circle"></i>  Holiday</a></li>
                                                                    <li><a href="#" onclick="showCard('Leave-Type')"><i data-feather="circle"></i>  Leave Type</a></li>
                                                                    <li><a href="#" onclick="showCard('SalaryComponent')"><i data-feather="circle"></i>   Salary Component</a></li>
                                                                    <li><a href="#" onclick="showCard('Salary')"><i data-feather="circle"></i>   Salary</a></li>
                                                                    <li><a href="#" onclick="showCard('Position')"><i data-feather="circle"></i>   Position</a></li>
                                                                    <li><a href="#" onclick="showCard('Timetable')"><i data-feather="circle"></i>   Timetable</a></li>
                                                                    <li><a href="#" onclick="showCard('Shift')"><i data-feather="circle"></i>   Shift</a></li>
                                                                    <li><a href="#" onclick="showCard('Employee')"><i data-feather="circle"></i>   Employee</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="book-open"></i>   Report</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('Reports')"><i data-feather="circle"></i>   Reports</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="settings"></i>   Setting</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('Setting')"><i data-feather="circle"></i>   Setting-Change</a></li>
                                                        </ul>
                                                    </li>
                                                    <li><a href="#" onclick="moduleFn()"><i data-feather="users"></i>   Account</a>
                                                        <ul class="opt">
                                                            <li><a href="#" onclick="showCard('User')"><i data-feather="circle"></i>   User</a></li>
                                                            <li><a href="#" onclick="showCard('Role')"><i data-feather="circle"></i>   Role</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-xl-9">
                                                                                                <div class="card cardpermission" id="triage">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Triage Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                    <!-- Select All stays at the top -->
                                                    <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                        <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                        <label class="custom-control-label" for="selectAllPointment"><strong>Select All Permissions</strong></label>
                                                    </div>

                                                    <div id="jstree-catcheckbox"></div>
                                                    <!-- Grid Container -->
                                                    <div class="row">
                                                        <!-- Left Column: Triage Permissions -->
                                                        <div class="col-md-4 border-right">
                                                            <h6 class="mb-1 text-secondary"> Triage Permissions</h6>
                                                            @foreach ($triagePermission as $data)
                                                            <div class="custom-control custom-control-primary custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                                <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                            </div>
                                                            @endforeach
                                                        </div>

                                                        <div class="col-md-4 border-right">
                                                            <h6 class="mb-1 text-secondary">Vital Sign Permissions</h6>
                                                            @foreach ($vitalPermission as $data)
                                                            <div class="custom-control custom-control-primary custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                                <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                        <!-- Right Column: Medical Questionnaire Permissions -->
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 text-secondary">Medical Questionnaire</h6>
                                                            @foreach ($medicalQuestionaryPermission as $data)
                                                            <div class="custom-control custom-control-primary custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                                <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>

                                                <div class="card cardpermission" id="treatment">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Treatment Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                            <label class="custom-control-label" for="selectAllPointment">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($treatmentPermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="radiography">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Radiography Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                            <label class="custom-control-label" for="selectAllPointment">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($radiographyPermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="laboratory">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Laboratory Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                            <label class="custom-control-label" for="selectAllPointment">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($laboratoryPermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="prescription">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Prescription Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                            <label class="custom-control-label" for="selectAllPointment">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($prescriptionPermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="consent">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Consent Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Select All checkbox -->
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPatient" data-target="patient">
                                                            <label class="custom-control-label" for="selectAllPatient">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($consentPermissiom as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                 <div class="card cardpermission" id="patient">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Patient Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Select All checkbox -->
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPatient" data-target="patient">
                                                            <label class="custom-control-label" for="selectAllPatient">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($pateintPermissiom as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="appoitment">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Appointment Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                            <label class="custom-control-label" for="selectAllPointment">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($appointmentPermissiom as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="paymentorder">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Payment Order Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Select All checkbox -->
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPaymentOrder" data-target="paymentorder">
                                                            <label class="custom-control-label" for="selectAllPaymentOrder">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($paymentOrderPermissiom as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="patientinvoice">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Patient Invoice Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Select All Checkbox -->
                                                        <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                            <input type="checkbox" class="custom-control-input select-all" id="selectAllPatientInvoice" data-target="patientinvoice">
                                                            <label class="custom-control-label" for="selectAllPatientInvoice">Select All</label>
                                                        </div>
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($pateintInvoicePermissiom as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="creditnote">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Creditnote Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($creditnotepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                                                                <div class="card cardpermission" id="pr">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Purchase Request</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($prpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="rfq">
                                                    <div class="card-header">
                                                        <h6 class="card-title">RFQ</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($rfqpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="pev">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Purchase Evaluation</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($pevpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="tev">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Technical Evaluation</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($tevpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="fev">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Financial Evaluation</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($fevpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="proder">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Purchase Order</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($popermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="pcontract">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Purchase Contract</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($pcpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="paymentrequest">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Payment Request</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($paymentrequestpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="purchaseinvoice">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Purchase Invoice</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($purchaseinvoicepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="Category">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Category Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($categorypermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="UOM">
                                                    <div class="card-header">
                                                        <h6 class="card-title">UOM Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($uompermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>  

                                                <div class="card cardpermission" id="Item">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Item Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($itempermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>  

                                                <div class="card cardpermission" id="Customer">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Customer/ Supplier Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($customerpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>  

                                                <div class="card cardpermission" id="Store">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Store/ Shop Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($storerpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>   

                                                <div class="card cardpermission" id="Brand">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Brand & Model Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($brandpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Bank">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Bank Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($bankpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Devices">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Device Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($devicepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Period">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Period Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($periodpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Client">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Client Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                   <!-- Select All stays at the top -->
                                                    <div class="custom-control custom-control-primary custom-checkbox mb-3">
                                                        <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                        <label class="custom-control-label" for="selectAllPointment"><strong>Select All Permissions</strong></label>
                                                    </div>                                                        
                                                      <div class="row">
                                                        <!-- Left Column: Triage Permissions -->
                                                        <div class="col-md-4 border-right">
                                                            <h6 class="mb-1 text-secondary"> Client </h6>
                                                        @foreach ($memberpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                        </div>
          
                                                        <div class="col-md-4 border-right">
                                                             <h6 class="text-secondary"> Wellness </h6>
                                                       @foreach ($wellnesspermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach                                                            
                                                            <!--<h6 class="mb-1 mt-1 text-secondary"> Biometrics </h6>-->
                                                        @foreach ($biopermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                        </div>
                                                       <div class="col-md-4 border-right">
                                                            <h6 class="mb-1 text-secondary"> Concent </h6>
                                                        @foreach ($concentpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                        </div>                                                      
                                                      </div>    
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Service">

                                                    <div class="card-body">
                                                                <!-- Select All stays at the top -->
                                                    <div class="custom-control custom-control-primary custom-checkbox mb-2">
                                                        <input type="checkbox" class="custom-control-input select-all" id="selectAllPointment" data-target="appoitment">
                                                        <label class="custom-control-label" for="selectAllPointment"><strong>Select All Permissions</strong></label>
                                                    </div>   
                                                     <div class="row">  
                                                   
                                                       <div class="col-md-4 border-right">
                                                            <h6  class="text-secondary" >Service </h6>
                                                        @foreach ($servicepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                       </div>    
                                                       
                                                       <div class="col-md-4 ">
                                                                 <h6 class="text-secondary"> Service Componet </h6>
                                                           @foreach ($service_componetpermission as $data)
                                                            <div class="custom-control custom-control-primary custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                                <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                            </div>
                                                            @endforeach 
                                                       </div>        
                                                     </div>    
                                                    </div>
                                                    </div>

                                                
                                                <div class="card cardpermission" id="Spa_Setting">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Setting Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($spasettingpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="card-header">
                                                        <h6 class="card-title">Store Kiosk Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($storekioskpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>                                                    
                                                </div>
                                                <div class="card cardpermission" id="StoreKiosk">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Store Kiosk Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        {{-- @foreach ($storekioskpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach --}}
                                                    </div>
                                                </div>
                                                <div class="card cardpermission" id="Commission">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Commission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($commissionpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>                                                 

                                                <div class="card cardpermission" id="Branch">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Branch Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($branchpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Department">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Department Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($departmentpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Region">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Region Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($regionpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Zone">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Zone Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($zonepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Woreda">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Woreda Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($woredapermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="SalaryComponent">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Salary Component Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($salarytypepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Salary">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Salary Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($salarypermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Position">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Position Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($positionpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Shift">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Shift Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($shiftpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                 <div class="card cardpermission" id="Timetable">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Timetable Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($timetablepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="ShiftSchedule">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Shift Schedule Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($shiftschpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Attendance">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Attendance Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($attendancepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Employee">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Employee Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($employeepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Trainer">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Trainer Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($trainerpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="LeaveRequest">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Leave Request Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($leaverequestpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Holiday">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Holiday Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($holidaypermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Overtime-Level">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Overtime Level Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div id="jstree-catcheckbox"></div>
                                                        @foreach ($otlevelpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="PayrollAdd">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Payroll-Addition / Deduction Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($payrolladdpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Payroll">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Payroll Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($payrollpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Leave-Type">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Leave Type Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($leavetypepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Salesorder">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Sales Order Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($salesorderpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Sales">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Sales Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($salespermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="proforma">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Proforma Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($proformapermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="DO">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Delivery Order Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($deliveryorderpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Receiving">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Receiving Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($recievingpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Requisition">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Stock Requisition Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($requisitiongpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Transfer">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Stock Transfer Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($storetransferpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Aprroval Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($approvalpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Issue Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($issuepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Adjustment">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Stock Adjustment Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($adjustmentpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Beginning">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Stock Beginning Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($beginingpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="Dispatch">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Dispatch Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($dispatchpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div> 

                                                <div class="card cardpermission" id="CommBeginning">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Commodity Beginning Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($commoditybegpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="CommStockBalance">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Commodity Stock Balance Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($commoditystockbalancepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Balance">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Stock Balance Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($stockbalancepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="DSI">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Dead Stock Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($deadpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="directstockIn">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Direct Stock-IN Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($directstockin as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="directstockOut">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Direct Stock-OUT Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($directstockout as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <div class="card cardpermission" id="directstockBalance">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Direct Stock Balance Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($directstockbalance as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="SalesSettlement">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Sales Settlement Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($settlementpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="SalesClosing">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Income Follow-Up Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($incomefollowuppermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="bom">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Bill of Material (BOM) Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($bompermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="prorder">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Production Order Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($prorderpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="FitnessForm">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Application Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($applicationpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Reports">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Report Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($reportpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Setting">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Setting Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($setingpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="User">
                                                    <div class="card-header">
                                                        <h6 class="card-title">User Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($accountpermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="card cardpermission" id="Role">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Role Permission</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @foreach ($rolepermission as $data)
                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input userpermission" id="colorCheck{{ $data->id }}" name="permission[]" value="{{ $data->id }}"/>
                                                            <label class="custom-control-label" for="colorCheck{{ $data->id }}">{{ $data->name }}</label>                                                
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        <button id="savebuttonupdate" type="button" class="btn btn-info">Save</button>
                        <button id="savebutton" type="button" class="btn btn-info">Save</button>
                        <button id="closebuttons" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<div class="modal fade text-left" id="examplemodal-delete" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form  id="deletform" >
                @csrf
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Are You Sure You Want to Delete This Roles</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="rid" id="rid">
                        <input type="hidden" placeholder="hhaderid" class="form-control" name="hid" id="hid">
                        <span class="text-danger">
                            <strong id="uname-error"></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">

                    <button id="deleteBtn" type="button" class="btn btn-info">Delete</button>


                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script type="text/javascript">

    $(function () {
        pageSection = $('#page-block');
    });

    $(function () {
        cardSection = $('#page-block');
    });

    //start checkbox change function
    $(function () {
        $("#fullpermission").click(function () {
            if ($(this).is(":checked")) {
                $("#allPermission").find('option').prop("selected",true);
                $("#allPermission").trigger('change');
            } else {
                $("#allPermission").find('option').prop("selected",false);
                $("#allPermission").trigger('change');
            }
        });
        var checkboxTree = $('#jstree-catcheckbox'),
        ajaxTree = $('#jstree-ajax');       
    });
    //end checkbox change function



    function GetRegistryPermission()
    {

    }

    function GetSalePermission()
    {
        
    }


    $('body').on('click', '.addrole', function () {
        $("#roleID").val('');
        $("#inlineForm").modal('show');
        $("#roleregmodaltitle").text('Add Role & Permission');
        $("#savebuttonupdate").hide();
        $("#permsionu").hide();
        $("#permsion").show();
        $("#savebutton").show();
        $("#allPermission").find('option').prop("selected",false);
        $("#allPermission").trigger('change');
        $("#description").val('');
        GetRegistryPermission();
        $(".opt").hide();
        $(".cardpermission").hide();
        $('#operationtypes').val("1");
        $('#savebutton').text('Save');
        $('#savebutton').prop("disabled",false);
    });

    $('body').on('click', '.deleteUser', function () {
        $("#examplemodal-delete").modal('show');
        var sid = $(this).data('id');
        $("#rid").val(sid);
    });

    $('body').on('click', '.editRole', function () {
        $("#inlineForm").modal('show');
        $("#roleregmodaltitle").text('Update Role & Permission');
        $("#roleTab").tab('show');
        $("#savebuttonupdate").hide();
        $("#savebutton").show();
        $("#permsionu").show();
        $("#permsion").hide();
        $("#allPermission").find('option').prop("selected",false);
        $("#allPermission").trigger('change');
        var sid = $(this).data('id');
        $("#roleID").val(sid);
        $("#categoryPermission").empty();
        $("#UOMPermission").empty();
        $("#itemPermission").empty();
        $("#cusotmerPermission").empty();
        $("#storePermission").empty();
        $("#brandPermission").empty();
        $("#salePermission").empty();
        $("#recievingPermission").empty();
        $("#requisitionPermission").empty();
        $("#storeTransferPermission").empty();
        $("#settingPermission").empty();
        $("#issuePermission").empty();
        $("#approvalPermission").empty();
        $("#rolePermission").empty();
        $("#beginingPermission").empty();
        $("#storeBalancePermission").empty();
        $("#adjustmentPermission").empty();
        $("#approvalPermission").empty();
        $("#deadStockPermission").empty();
        $("#reportPermission").empty();
        $("#userPermission").empty();
        $("#rolePermission").empty();
        $(".opt").hide();
        $(".cardpermission").hide();
        $('#operationtypes').val("2");
        $('#savebutton').text('Update');
        $('#savebutton').prop("disabled",false);
        $.ajax({
            type: "GET",
            url: "{{ url('editrole') }}/"+sid,
            data: "",
            dataType: "json",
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
            success: function (response) {
                $("#role").val(response.role.name);
                $("#status").val(response.role.status);
                $("#description").val(response.role.description);
                $.each(response.rolePermissions, function (index, value) { 
                $('.userpermission').each(function(e){
                    if($(this).val() == value.id){
                        $(this).prop("checked", true);
                    }
                });
            });
            }
        });

        $('#savebuttonupdate').click(function(){
            var sid= $("#roleID").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
                url:'/updaterole/'+sid,
                type:'PUT',
                data:formData,
                beforeSend:function(){$('#savebuttonupdate').text('updating...');},
                success:function(data) {
                    if(data.errors)
                    {
                        if(data.errors.role)
                            {
                                $( '#role-error' ).html( data.errors.role[0] );
                            }
                            if(data.errors.permissions)
                                {
                                    $( '#permissions-error' ).html( data.errors.permissions[0] );
                            }
                    }
                },
            });
        });
    });

    $('#deleteBtn').click(function(){
        var cid = document.forms['deletform'].elements['rid'].value;
        var registerForm = $("#deletform");
        var formData = registerForm.serialize();
        $.ajax({
            url:'/deleterole/'+cid,
            type:'DELETE',
            data:formData,
            beforeSend:function(){
                $('#deleteBtn').text('Deleting Role...');
            },
            success:function(data)
            {
                if(data.success)
                {
                    $('#deleteBtn').text('Delete');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html(data.success);
                    $('.toast-body').css({"background-color": "  #28a745","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $('#examplemodal-delete').modal('hide');
                    var oTable = $('#laravel-datatable-b1').dataTable();
                    oTable.fnDraw(false);
                }
                if(data.deleterrors)
                {
                    $('#deleteBtn').text('Delete');
                    $("#myToast").toast({ delay: 10000 });
                    $("#myToast").toast('show');
                    $('#toast-massages').html(data.deleterrors);
                    $('.toast-body').css({"background-color": "  #dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                    $('#examplemodal-delete').modal('hide');
                    $('#deletebtn').text('Delete');
                    var oTable = $('#laravel-datatable-b1').dataTable();
                    oTable.fnDraw(false);
                }
            }
        });
    });

    
    $('#savebutton').click(function(){
        var optype = $("#operationtypes").val();
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $.ajax({
            url:'/saverole',
            type:'POST',
            data:formData,
            beforeSend:function(){
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Saving...');
                    $('#savebutton').prop("disabled", true);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Updating...');
                    $('#savebutton').prop("disabled", true);
                }
                pageSection.block({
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
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Save');
                    $('#savebutton').prop('disabled',false);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Update');
                    $('#savebutton').prop('disabled',false);
                }
                pageSection.block({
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
            success:function(data) {
                if(data.errors)
                {
                    if(data.errors.role)
                    {
                        if(data.errors.role[0]=='The role format is invalid.')
                        {
                            $("#myToast").toast({ delay: 10000 });
                            $("#myToast").toast('show');
                            $('#toast-massages').html("Role Format is invalid, Do not use space in role name");
                            $('.toast-body').css({"background-color": "  #dc3545","color":"white", "font-weight": "bold","font-size":"15px","border-radius":"15px"});
                        }
                        $('#role-error' ).html( data.errors.role[0] );
                    }
                    if(data.errors.permission)
                    {
                        $( '#permission-error' ).html( data.errors.permission[0] );
                    }
                    toastrMessage('error','Check Your Inputs','Error');
                }
                if(data.success)
                {
                    toastrMessage('success','Successfully Saved','successfull');
                    $('#inlineForm').modal('hide');
                    $("#Register")[0].reset();
                    var oTable = $('#laravel-datatable-b1').dataTable();
                    oTable.fnDraw(false);
                    closeModalWithClearValidation();
                }
            },
        });
    });

    // Treeview Initialization
    $(document).ready(function() {
        $("#tree").explr();
    });

    $(document).ready( function ()
    {
        
        $('.select-all').change(function() {
        const cardId = $(this).data('target');
        const isChecked = $(this).is(':checked');
        $(`#${cardId} .userpermission`).prop('checked', isChecked);
    });
    // Uncheck "Select All" if any checkbox is unchecked
    $('.userpermission').change(function() {
        const cardId = $(this).closest('.cardpermission').attr('id');
        const allChecked = $(`#${cardId} .userpermission`).length === $(`#${cardId} .userpermission:checked`).length;
        $(`#${cardId} .select-all`).prop('checked', allChecked);
    });
    
        $('#laravel-datatable-b1').DataTable({
            processing: true,
            serverSide: true,
            searchHighlight: true,
            "order": [[ 0, "desc" ]],
            "lengthMenu": [50,100],
            "pagingType": "simple",
            language: { search: '', searchPlaceholder: "Search here"},
            scrollY:'55vh',
            scrollX: true,
            scrollCollapse: true,
            "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
            ajax: {
                headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                url: '/rolelist',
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
                { data: 'id', name: 'id', 'visible': false },
                { data:'DT_RowIndex',width:"3%"},
                { data: 'name', name: 'name',width:"46%"},
                { data: 'status', name: 'status',width:"46%"},
                { data: 'action', name: 'action',width:"5%"}
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                if (aData.status == "Active")
                {
                    $(nRow).find('td:eq(2)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                }
                else if (aData.status == "Inactive")
                {
                    $(nRow).find('td:eq(2)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                }
            }
        });
    });

    $('#laravel-datatable-b1 tbody').on('click', 'tr', function () {
        if($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        }
        else {
            $('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    function removeNameValidation()
    {
        $( '#role-error' ).html('');
    }

    function v()
    {
        $('#permissions-error' ).html('');
    }
    function PRfn(name){
        $(".cardpermission").hide();
        switch (name) {
            case 'paymentrequest':
                $("#paymentrequest").show();
            break;
            case 'purchaseinvoice':
                $("#purchaseinvoice").show();
            break;
            case 'pr':
                $("#pr").show();
            break;
            case 'tev':
                $("#tev").show();
            break;
        
            case 'rfq':
                $("#rfq").show();
            break;
            case 'pev':
                $("#pev").show();
            break;
            case 'fev':
                $('#fev').show();
            break;
            case 'proder': 
                $('#proder').show();
            break;
            case 'pcontract': 
                $('#pcontract').show();
            break;
            default:
                
                break;
        }
    }
    function showCard(name) {
        $(".cardpermission").hide();
        $("#" + name).show();
    }

    function moduleFn(name)
    {
        $(".cardpermission").hide();
    }

    function closeModalWithClearValidation()
    {
        $('#role-error' ).html('');
        $('#status-error' ).html('');
        $('#permission-error' ).html('');
        $('#permissions-error' ).html('');
        $('#savebutton').text('Save');
        $("#Register")[0].reset();
        $('#savebutton').prop('disabled',false);
    }
    </script>

    
@endsection

