@extends('layout.app1')

@section('title')
@endsection

@section('content')

    @can('Employee-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom" style="height: 5rem;padding: 0.8rem;">
                            <h3 class="card-title">Employee</h3>
                            
                            <ul class="nav nav-tabs justify-content-end" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="TableView-tab" data-toggle="tab" href="#tableview" aria-controls="tableview" role="tab" aria-selected="false">Table View</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="HierarchyView-tab" data-toggle="tab" href="#hierarchyview" aria-controls="hierarchyview" role="tab" aria-selected="true" onclick="hierarchyviewFn()">Hierarchy View</a>                                
                                </li>
                            </ul>
                            <div>
                                <input type="hidden" class="form-control" name="currentdateval" id="currentdateval" value="{{$currentdate}}" readonly/>
                            </div>
                        </div>
                        <div class="card-datatable">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tableview" aria-labelledby="tableview" role="tabpanel">
                                    <div style="width:99%; margin-left:0.5%;">
                                        <div class="row" style="position: absolute;left: 270px;top: 85px;width:50%;z-index: 10;display:none" id="filter_div">
                                            <div class="col-lg-4 col-xl-4 col-md-4 col-sm-4">
                                                <select class="selectpicker form-control dropdownclass" id="BranchFilter" name="BranchFilter" title="Select Branch here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" multiple="multiple" data-actions-box="true">
                                                    @foreach ($branchfilter as $branchfilter)
                                                        <option selected value="{{$branchfilter->BranchName}}">{{$branchfilter->BranchName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-4 col-xl-4 col-md-4 col-sm-4">
                                                <select class="selectpicker form-control dropdownclass" id="DepartmentFilter" name="DepartmentFilter" title="Select Department here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" multiple="multiple" data-actions-box="true">
                                                    @foreach ($departmentfilter as $departmentfilter)
                                                        <option selected value="{{$departmentfilter->DepartmentName}}">{{$departmentfilter->DepartmentName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div style="display: none;" id="emp_tbl">
                                            <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th style="display: none"></th>
                                                        <th style="width:3%;">#</th>
                                                        <th style="width:5%;">Photo</th>
                                                        <th style="width:9%;">Employee ID</th>
                                                        <th style="width:16%;">Full Name</th>
                                                        <th style="width:7%;">Gender</th>
                                                        <th style="width:10%;">Branch</th>
                                                        <th style="width:10%;">Department</th>
                                                        <th style="width:10%;">Position</th>
                                                        <th style="width:9%;">Salary</th>
                                                        <th style="width:9%;">Employment Type</th>
                                                        <th style="width:8%;">Status</th>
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
                                        
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1" id="pdfExport">
                                            <h2 style="font-weight:bold;text-align: center; color: #82868b;">
                                                <i class="fas fa-sitemap"></i> Employee Structure
                                            </h2>
                                            <div id="emp_tree" class="strclass" style="width: 100%;text-align: center"></div>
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
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modaltitle">Add Employee</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <ul class="nav nav-tabs note" role="tablist">
                                    <li class="nav-item genformnavcon">
                                        <a class="nav-link genformnav disabled" id="General-tab" data-toggle="tab" href="#generalinformationview" aria-controls="generalinformationview" role="tab" aria-selected="false" style="color: #6e6b7b;text-align:left;">General Information</a>
                                    </li>
                                </ul>
                                <div class="tab-content genformtabcon" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane genformtab active" id="generalinformationview" aria-labelledby="generalinformationview" role="tabpanel">
                                        <div class="row">
                                            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4 col-4 mt-1 mb-1">
                                                <div class="row">
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                        <div class="avatar-upload" style="margin-bottom: -4px;margin-top:-2px;">
                                                            <div class="avatar-edit">
                                                                <input type="file" id="imageUpload" name="imageUpload" accept=".png, .jpg, .jpeg" />
                                                                <label for="imageUpload"><p style="text-align: center;margin-top:5px;color:#757575"><i class="fa fa-pencil fa-lg" aria-hidden="true"></i></p></label>
                                                            </div>
                                                            <div class="avatar-preview">
                                                                <img id="imagePreview"/></br>
                                                                <p id="actimageclosebtn" class="imageclosecls" style="text-align:center;margin-top:5px;">
                                                                    <button type="button" id="removeActualPhotoBtn" name="removeActualPhotoBtn" class="btn btn-flat-danger waves-effect btn-sm removeActualPhotoBtn" onclick="removeActualPhotoFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                                </p>
                                                                <input type="hidden" class="form-control" name="actualPhoto" id="actualPhoto" readonly="true" value=""/>  
                                                                {{-- <div id="imagePreview"></div> --}}
                                                            </div>
                                                        </div>
                                                        <div class="mt-1 ml-1">
                                                            <label style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
                                                            <select class="select2 form-control" name="status" id="status" onchange="statusFn()">
                                                                <option value="Active">Active</option>
                                                                <option value="Inactive">Inactive</option>
                                                                <option value="Dismissal">Dismissal</option>
                                                                <option value="Resign">Resign</option>
                                                            </select>
                                                            <span class="text-danger">
                                                                <strong id="status-error"></strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-9 col-lg-8 col-md-8 col-sm-8 col-8 mt-1 mb-1">
                                                <div class="row">
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">Title</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="title" id="title" onchange="titleFn()">
                                                            <option selected disabled value=""></option>
                                                            <option value="Mr">Mr</option>
                                                            <option value="Ms">Ms</option>
                                                            <option value="Dr">Dr</option>
                                                            <option value="Prof">Prof</option>
                                                            <option value="Eng">Eng</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="title-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">First Name</label><label style="color: red; font-size:16px;">*</label>
                                                        <div class="form-group">
                                                            <input type="text" placeholder="First Name" class="form-control" name="FirstName" id="FirstName" onkeyup="firstNameFn()"/>
                                                            <span class="text-danger">
                                                                <strong id="firstname-error"></strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 pr-2">
                                                        <label style="font-size: 14px;">Middle Name</label><label style="color: red; font-size:16px;">*</label>
                                                        <div class="form-group">
                                                            <input type="text" placeholder="Middle Name" class="form-control" name="MiddleName" id="MiddleName" onkeyup="middleNameFn()"/>
                                                            <span class="text-danger">
                                                                <strong id="middlename-error"></strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">Last Name</label><label style="color: red; font-size:16px;">*</label>
                                                        <div class="form-group">
                                                            <input type="text" placeholder="Last Name" class="form-control" name="LastName" id="LastName" onkeyup="lastNameFn()"/>
                                                            <span class="text-danger">
                                                                <strong id="lastname-error"></strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">Gender<b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" name="gender" id="gender" onchange="cleargendererror()">
                                                            <option value=""></option>
                                                            <option value="Male">Male</option>
                                                            <option value="Female">Female</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="gender-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 pr-2">
                                                        <label style="font-size: 14px;" for="fp-default">DOB <i style="font-size: 11px;">(Date of Birth)</i><b style="color:red;">*</b></label>
                                                        <input type="text" name="Dob" id="Dob" class="form-control" placeholder="YYYY-MM-DD" onchange="clearDobError()"  />
                                                        <span class="text-danger">
                                                            <strong id="dob-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">Branch</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="Branch" id="Branch" onchange="branchFn()">
                                                            @foreach ($branch as $branch)
                                                            <option value="{{$branch->id}}">{{$branch->BranchName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="branch-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                                        <label style="font-size: 14px;">Department</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="Department" id="Department" onchange="departmentFn()">
                                                            @foreach ($department as $department)
                                                            <option value="{{$department->id}}">{{$department->DepartmentName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="department-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 pr-2">
                                                        <label style="font-size: 14px;">Position</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="Position" id="Position" onchange="positionFn()"></select>
                                                        <span class="text-danger">
                                                            <strong id="position-error"></strong>
                                                        </span>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <ul class="nav nav-tabs nav-fill" role="tablist">
                                    <li class="nav-item adress note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link adressnav formsidetab active" id="address-tab" data-toggle="tab" href="#adress-view" aria-controls="adress-view" role="tab" aria-selected="false" style="color: #6e6b7b;text-align:left;">Address Information</a>
                                    </li>
                                    <li class="nav-item misc note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link miscnav formsidetab" id="misc-tab" data-toggle="tab" href="#misc-view" aria-controls="misc-view" role="tab" aria-selected="false" style="color: #6e6b7b;text-align:left;">Miscellaneous Information</a>
                                    </li>
                                </ul>
                                <div class="tab-content adress-tab-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane formsideview active" id="adress-view" aria-labelledby="adress-view" role="tabpanel">
                                        <div class="row">   
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mt-1">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 pl-2">
                                                        <label style="font-size: 14px;" class="form-label">Country<b style="color:red;">*</b></label> 
                                                        <select name="country" id="country-dd" class="select2 form-control" onchange="clearCountryError()">
                                                            @foreach ($country as $data)
                                                            <option selected value="{{$data->name}}">{{$data->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="country-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                                                        <label style="font-size: 14px;" class="form-label">City<b style="color:red;">*</b></label>
                                                        <select name="city" id="city-dd" class="select2 form-control" onchange="cityFn()">
                                                            <option value=""></option>
                                                            @foreach ($city as $data)
                                                            <option value="{{$data->id}}">{{$data->city_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="city-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                                                        <label style="font-size: 14px;" class="form-label">Subcity<b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" name="subcity" id="subcity-dd" onchange="clearSubcityError()">
                                                            <option selected value=13>-</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="subcity-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 pr-2">
                                                        <label style="font-size: 14px;" class="form-label">Woreda<b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" name="Woreda" id="Woreda" onchange="clearWoredaError()">
                                                            <option selected value=""></option>
                                                            <option value="Woreda 1">Woreda 1</option>
                                                            <option value="Woreda 2">Woreda 2</option>
                                                            <option value="Woreda 3">Woreda 3</option>
                                                            <option value="Woreda 4">Woreda 4</option>
                                                            <option value="Woreda 5">Woreda 5</option>
                                                            <option value="Woreda 6">Woreda 6</option>
                                                            <option value="Woreda 7">Woreda 7</option>
                                                            <option value="Woreda 8">Woreda 8</option>
                                                            <option value="Woreda 9">Woreda 9</option>
                                                            <option value="Woreda 10">Woreda 10</option>
                                                            <option value="Woreda 11">Woreda 11</option>
                                                            <option value="Woreda 12">Woreda 12</option>
                                                            <option value="Woreda 13">Woreda 13</option>
                                                            <option value="Woreda 14">Woreda 14</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="Woreda-error"></strong>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mt-1 pl-2">
                                                        <label style="font-size: 14px;" class="form-label" for="Mobilenumber">Mobile<b style="color:red;">*</b> & Phone Number</label>
                                                            <div class="input-group">
                                                                <input type="number" id="MobileNumber" name="MobileNumber" class="form-control" onkeypress="return ValidateNum(event);" placeholder="Mobile number" onkeyup="clearMobileError()" />
                                                                <input type="number" id="OfficePhoneNumber" name="OfficePhoneNumber" class="form-control" onkeypress="return ValidateNum(event);" placeholder="Phone number" onkeyup="clearpPhoneError()" />
                                                            </div>
                                                        <span class="text-danger">
                                                            <strong id="Mobilenumber-error"></strong>
                                                        </span>
                                                        <span class="text-danger">
                                                            <strong id="Phonenumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mt-1 pr-2">
                                                        <label style="font-size: 14px;" class="form-label">Email</label>
                                                        <input type="text" id="Email" name="Email" class="form-control" placeholder="Email address" onkeydown="clearEmailError()" onkeyup="ValidateEmail(this);"/>
                                                        <span class="text-danger">
                                                            <strong id="Email-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-3 col-md-6 col-sm-6 mt-1 mb-1 pl-2">
                                                        <label style="font-size: 14px;">Address/ Location</label>
                                                        <textarea type="text" placeholder="Write Specific address here..." class="form-control" rows="2" name="Address" id="Address" onkeyup="addressFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="address-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane formsideview misc-tab" id="misc-view" aria-labelledby="misc-view" role="tabpanel">
                                        <div class="row">   
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mt-1">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 pl-2">
                                                        <label style="font-size: 14px;" class="form-label">Nationality<b style="color:red;">*</b></label> 
                                                        <select name="nationality" id="nationality" class="select2 form-control" placeholder="Select Nationality" onchange="clearNationalityError()">
                                                            <option selected value=""></option>
                                                            @foreach ($countrynat as $countrynat)
                                                            <option value="{{$countrynat->name}}">{{$countrynat->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="nationality-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                                        <label style="font-size: 14px;" class="form-label" for="PassportNumber">Passport No. & Residance ID</label>
                                                        <div class="input-group">
                                                            <input type="text" id="PassportNumber" name="PassportNumber" class="form-control" onkeyup="clearPassportnoError()" placeholder="Passport number" />
                                                            <input type="text" id="ResidanceIdNumber" name="ResidanceIdNumber" class="form-control" onkeyup="clearResidenceidError()" placeholder="Residance ID" />
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="Passport-error"></strong>
                                                        </span>
                                                        <span class="text-danger">
                                                            <strong id="Residenceid-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 pr-2">
                                                        <label style="font-size: 14px;" class="form-label" for="NationalIdNumber">National ID</label>
                                                        <input type="text" name="NationalIdNumber" id="NationalIdNumber" class="form-control" placeholder="National ID" onkeypress="return ValidateNum(event);" onkeyup="nationalIdFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="nationalid-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mt-1 mb-1 pl-2">
                                                        <label style="font-size: 14px;" class="form-label" for="DrivingLicenseNumber">Driving License No.</label>
                                                        <input type="text" name="DrivingLicenseNumber" id="DrivingLicenseNumber" class="form-control" placeholder="Driving license number" onkeypress="return ValidateNum(event);" onkeyup="drivingLicenceFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="drivinglicence-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mt-1 mb-1">
                                                        <label style="font-size: 14px;" class="form-label" for="Postcode">Postcode</label>
                                                        <input type="text" name="Postcode" id="Postcode" class="form-control" placeholder="Postal code" onkeypress="return ValidateNum(event);" onkeyup="postcodeFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="postcode-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mt-1 mb-1">
                                                        <label style="font-size: 14px;">Martial Status</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="MartialStatus" id="MartialStatus" onchange="martialStatusFn()">
                                                            <option value=""></option>
                                                            <option value="Single">Single</option>
                                                            <option value="Married">Married</option>
                                                            <option value="Widowed">Widowed</option>
                                                            <option value="Divorced">Divorced</option>
                                                            <option value="Separated">Separated</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="martialstatus-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mt-1 mb-1 pr-2">
                                                        <label style="font-size: 14px;">Memo</label>
                                                        <textarea type="text" placeholder="Write Memo here..." class="form-control" rows="1" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="memo-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="divider" style="margin-top:-1rem;">
                                                    <div class="divider-text"><b>Emergency Contact</b></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 pl-2">
                                                        <label style="font-size: 14px;">Contact Name</label>
                                                        <input type="text" id="EmergencyName" name="EmergencyName" class="form-control" placeholder="Emergency contact person name" onkeyup="emergencyNameFn()"> 
                                                        <span class="text-danger">
                                                            <strong id="emergencyname-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                                                        <label style="font-size: 14px;">Contact Phone Number</label>
                                                        <input type="number" id="EmergencyPhone" name="EmergencyPhone" onkeypress="return ValidateNum(event);" class="form-control" placeholder="Emergency contact mobile or office phone number" onkeyup="emergencyPhoneFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="emergencyphone-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-3 col-md-6 col-sm-6 mb-1 pr-2">
                                                        <label style="font-size: 14px;">Contact Address/ Location</label>
                                                        <textarea type="text" placeholder="Write Specific address here..." class="form-control" rows="1" name="EmergencyAddress" id="EmergencyAddress" onkeyup="emergencyAddFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="emergencyaddress-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-4 mt-1" style="border:1px solid #D3D3D3;">
                                <!-- Tab navs -->
                                <div class="nav flex-column nav-tabs text-center" id="v-tabs-modules" role="tablist" aria-orientation="vertical">
                                    <a class="nav-link formnav active verticalinfo" id="v-general-tab" data-toggle="tab" href="#v-general-view" role="tab" aria-controls="general-tab" aria-selected="true">General</a>
                                    <a class="nav-link formnav verticalinfo" id="hr-tab" data-toggle="tab" href="#hr-view" role="tab" aria-controls="hr-tab" aria-selected="false">HR</a>
                                    <a class="nav-link formnav verticalinfo" id="wellness-tab" data-toggle="tab" href="#wellness-view" role="tab" aria-controls="wellness-tab" aria-selected="false">Wellness</a>
                                    <a class="nav-link formnav verticalinfo" id="medical-tab" data-toggle="tab" href="#medical-view" role="tab" aria-controls="medical-tab" aria-selected="false">Medical</a>
                                </div>
                                <!-- Tab navs -->
                            </div>
                            <div class="col-xl-10 col-lg-10 col-md-9 col-sm-8 col-8 mt-1">
                                <div class="tab-content" id="v-tabs-tabContent">
                                    <div class="tab-pane active verticalviewinfo" id="v-general-view" role="tabpanel" aria-labelledby="v-general-view">
                                        <ul class="nav nav-tabs nav-fill" role="tablist">
                                            <li class="nav-item general-entity note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav active general-entity-tab" id="AccessSetting-tab" data-toggle="tab" href="#accessSetting" aria-controls="accessSetting" role="tab" aria-selected="true">System Access Setting</a>                                
                                            </li>
                                        </ul>
                                        <div class="tab-content general-entity-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                            <div class="tab-pane formtab general-entity-view-tab active" id="accessSetting" aria-labelledby="accessSetting" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mt-1">
                                                        <label style="font-size: 14px;">Access Status</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="AccessStatus" id="AccessStatus" onchange="accessStatusFn()">
                                                            <option value="Enable">Enable</option>
                                                            <option value="Disable">Disable</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="accstatus-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 col-6 mt-1" style="display:none;" id="role_data_div">
                                                        <div class="row">
                                                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-4 mt-1" style="border:1px solid #D3D3D3">
                                                                <!-- Tab navs -->
                                                                <div class="nav flex-column nav-tabs text-center" id="v-tabs-assignment" role="tablist" aria-orientation="vertical">
                                                                    <a class="nav-link formassign active assigninfo" id="v-role-tab" data-toggle="tab" href="#role-view" role="tab" aria-controls="role-tab" aria-selected="true" style="font-size: 12px;">Role Assignment</a>
                                                                    <a class="nav-link formassign assigninfo" id="acc-assign-tab" data-toggle="tab" href="#acc-assign-view" role="tab" aria-controls="acc-assign-tab" aria-selected="false" style="font-size: 12px;">Access Assignment</a>
                                                                </div>
                                                                <!-- Tab navs -->
                                                            </div>
                                                            <div class="col-xl-10 col-lg-10 col-md-9 col-sm-8 col-8 mt-1">
                                                                <div class="tab-content" id="v-tabs-AssignTabContent">
                                                                    <div class="tab-pane active role-assignment" id="role-view" role="tabpanel" aria-labelledby="v-role-view">
                                                                        <div class="row ml-1" style="border:1px solid #D3D3D3;">
                                                                            <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12 mt-1" style="text-align: left;">
                                                                                <div class="custom-control custom-control-primary custom-checkbox">
                                                                                    <input type="checkbox" class="custom-control-input select-all-role" id="select-all-role" name="select-all-role[]"/>
                                                                                    <label class="custom-control-label" for="select-all-role" style="font-weight: bold;">Select All</label>                                                
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12 mt-1" style="text-align: right;">
                                                                                <div class="search-container">
                                                                                    <input type="text" id="search-role" class="search-box" placeholder="Search...">
                                                                                    <span style="color: #ea5455" id="clear-search-role" class="clear-search">&times;</span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                <span class="text-danger">
                                                                                    <strong id="roledata-error"></strong>
                                                                                </span>
                                                                                <div id="roledatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                <div id="roledatasearchresult"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane role-assignment" id="acc-assign-view" role="tabpanel" aria-labelledby="acc-assign-view">
                                                                        <div class="row ml-1" style="border:1px solid #D3D3D3;">
                                                                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col-4 mt-1 mb-1" style="border-right:1px solid #D3D3D3">
                                                                                <!-- Tab navs -->
                                                                                <div class="nav flex-column nav-tabs text-center" id="v-tabs-module" role="tablist" aria-orientation="vertical">
                                                                                    <a class="nav-link form-module active moduleinfo" id="pos-tab" data-toggle="tab" href="#pos-view" role="tab" aria-controls="pos-tab" aria-selected="true" style="font-size: 12px;">POS & Proforma</a>
                                                                                    <a class="nav-link form-module moduleinfo" id="warehouse-tab" data-toggle="tab" href="#warehouse-view" role="tab" aria-controls="warehouse-tab" aria-selected="false" style="font-size: 12px;">Warehouse</a>
                                                                                    <a class="nav-link form-module moduleinfo" id="fitness-tab" data-toggle="tab" href="#fitness-view" role="tab" aria-controls="fitness-tab" aria-selected="true" style="font-size: 12px;">Fitness & SPA</a>
                                                                                    <a class="nav-link form-module moduleinfo" id="report-tab" data-toggle="tab" href="#report-view" role="tab" aria-controls="report-tab" aria-selected="true" style="font-size: 12px;">Report</a>
                                                                                </div>
                                                                                <!-- Tab navs -->
                                                                            </div>
                                                                            <div class="col-xl-9 col-lg-9 col-md-9 col-sm-8 col-8 mt-1">
                                                                                <div class="tab-content" id="v-tabs-AssignModuleContent">
                                                                                    <div class="tab-pane active module-assignment" id="pos-view" role="tabpanel" aria-labelledby="pos-view">
                                                                                        
                                                                                        <div class="row">
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="border-right:1px solid #D3D3D3">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center;">
                                                                                                        <label style="font-weight: bold;font-size: 15px;">POS (Point of Sales)</label> 
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12" style="text-align: left;">
                                                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input select-all-pos" id="select-all-pos" name="select-all-pos[]"/>
                                                                                                            <label class="custom-control-label" for="select-all-pos" style="font-weight: bold;">Select All</label>                                                
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12" style="text-align: right; display:none;">
                                                                                                        <div class="search-container">
                                                                                                            <input type="text" id="search-pos" class="search-box" placeholder="Search...">
                                                                                                            <span style="color: #ea5455" id="clear-search-pos" class="clear-search">&times;</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                                        <div id="posdatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center;">
                                                                                                        <label style="font-weight: bold;font-size: 15px;">Proforma</label> 
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12" style="text-align: left;">
                                                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input select-all-proforma" id="select-all-proforma" name="select-all-proforma[]"/>
                                                                                                            <label class="custom-control-label" for="select-all-proforma" style="font-weight: bold;">Select All</label>                                                
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12" style="text-align: right; display:none;">
                                                                                                        <div class="search-container">
                                                                                                            <input type="text" id="search-proforma" class="search-box" placeholder="Search...">
                                                                                                            <span style="color: #ea5455" id="clear-search-proforma" class="clear-search">&times;</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                                        <div id="proformadatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane module-assignment" id="warehouse-view" role="tabpanel" aria-labelledby="warehouse-view">
                                                                                        
                                                                                        <div class="row">
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="border-right:1px solid #D3D3D3">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center;">
                                                                                                        <label style="font-weight: bold;font-size: 15px;">Receiving</label> 
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12" style="text-align: left;">
                                                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input select-all-receiving" id="select-all-receiving" name="select-all-receiving[]"/>
                                                                                                            <label class="custom-control-label" for="select-all-receiving" style="font-weight: bold;">Select All</label>                                                
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12" style="text-align: right; display:none;">
                                                                                                        <div class="search-container">
                                                                                                            <input type="text" id="search-receiving" class="search-box" placeholder="Search...">
                                                                                                            <span style="color: #ea5455" id="clear-search-receiving" class="clear-search">&times;</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                                        <div id="receivingdatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center;">
                                                                                                        <label style="font-weight: bold;font-size: 15px;">Requisition</label> 
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12" style="text-align: left;">
                                                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input select-all-req" id="select-all-req" name="select-all-req[]"/>
                                                                                                            <label class="custom-control-label" for="select-all-req" style="font-weight: bold;">Select All</label>                                                
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12" style="text-align: right; display:none;">
                                                                                                        <div class="search-container">
                                                                                                            <input type="text" id="search-req" class="search-box" placeholder="Search...">
                                                                                                            <span style="color: #ea5455" id="clear-search-req" class="clear-search">&times;</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                                        <div id="reqdatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="border-right:1px solid #D3D3D3;border-top:1px solid #D3D3D3">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="text-align: center;">
                                                                                                        <label style="font-weight: bold;font-size: 15px;">Transfer</label> 
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 col-12" style="text-align: left;">
                                                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input select-all-trsrc" id="select-all-trsrc" name="select-all-trsrc[]"/>
                                                                                                            <label class="custom-control-label" for="select-all-trsrc" style="font-weight: bold;">Select All</label>                                                
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12" style="text-align: right; display:none;">
                                                                                                        <div class="search-container">
                                                                                                            <input type="text" id="search-trsrc" class="search-box" placeholder="Search...">
                                                                                                            <span style="color: #ea5455" id="clear-search-trsrc" class="clear-search">&times;</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                                                                        <div id="trsrcdatacanvas" class="row scrollhor append-data" style="width: 100%;overflow-y: scroll;max-height: 10rem;"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane module-assignment" id="fitness-view" role="tabpanel" aria-labelledby="fitness-view">
                                                                                        
                                                                                        <div class="row">
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="border-right:1px solid #D3D3D3">

                                                                                            </div>
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tab-pane module-assignment" id="report-view" role="tabpanel" aria-labelledby="report-view">
                                                                                        
                                                                                        <div class="row">
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12" style="border-right:1px solid #D3D3D3">

                                                                                            </div>
                                                                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                                                                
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
                                                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 mt-1" style="display: none;">
                                                        <label style="font-size: 14px;">Access Role</label>
                                                        <select class="select2 form-control" name="AccessRole" id="AccessRole" onchange="accessRoleFn()"></select>
                                                        <span class="text-danger">
                                                            <strong id="accrole-error"></strong>
                                                        </span>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane verticalviewinfo" id="hr-view" role="tabpanel" aria-labelledby="hr-view">
                                        <ul class="nav nav-tabs nav-fill" role="tablist">
                                            <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link active formnav" id="AttendanceSetting-tab" data-toggle="tab" href="#attendanceSetting" aria-controls="attendanceSetting" role="tab" aria-selected="true">Attendance Setting</a>                                
                                            </li>
                                            <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav" id="Emergency-tab" data-toggle="tab" href="#emergencycontact" aria-controls="emergencycontact" role="tab" aria-selected="true">Guarantor Contact</a>                                
                                            </li>
                                            <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav" id="Biometric-tab" data-toggle="tab" href="#biometricinformation" aria-controls="biometricinformation" role="tab" aria-selected="true">Biometric Information</a>                                
                                            </li>
                                            <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav" id="Documentation-tab" data-toggle="tab" href="#documentation" aria-controls="documentation" role="tab" aria-selected="true">Documentation</a>                                
                                            </li>
                                            <li id="cont-tab" class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav" id="Contract-tab" data-toggle="tab" href="#contractsetting" aria-controls="contractsetting" role="tab" aria-selected="true">Contract Information</a>                                
                                            </li>
                                        </ul>
                                        <div class="tab-content formtabcon" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                            <div class="tab-pane formtab active" id="attendanceSetting" aria-labelledby="attendanceSetting" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Enable Attendance</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="EnableAttendance" id="EnableAttendance" onchange="enableAttFn()">
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="enableatt-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Enable Holiday</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="EnableHoliday" id="EnableHoliday" onchange="enableHolidayFn()">
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="enableholiday-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1" style="display: none;">
                                                        <label style="font-size: 14px;">Attendance Setting Memo</label>
                                                        <textarea type="text" placeholder="Write Attendance setting memo here..." class="form-control" rows="2" name="AttendanceMemo" id="AttendanceMemo" onkeyup="attendanceMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="attmemo-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane formtab" id="emergencycontact" aria-labelledby="emergencycontact" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-lg-3 col-md-3 col-3 mt-1">
                                                        <label style="font-size: 14px;">Guarantor Name</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="text" id="GuarantorName" name="GuarantorName" class="form-control" placeholder="Guarantor person name" onkeyup="guarantorNameFn()">
                                                        <span class="text-danger">
                                                            <strong id="guarantorname-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-3 mt-1">
                                                        <label style="font-size: 14px;">Guarantor Phone Number</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" id="GuarantorPhone" name="GuarantorPhone" onkeypress="return ValidateNum(event);" class="form-control" placeholder="Guarantor mobile or office phone number" onkeyup="guarantorPhoneFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="guarantorphone-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-3 mt-1">
                                                        <label style="font-size: 14px;">Guarantor Document</label>
                                                        <input class="form-control fileuploads" type="file" id="guarantorFile" name="guarantorFile" accept=".pdf"></br>
                                                        <div class="card card-action panel panel-default" id="guarantorcard" style="margin-top: -20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="guarantorPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe class="scrollpane" id="guarantorIframe" src="" scolling="no"></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="guarantorclearbtn">
                                                            <button type="button" id="guarantorBtn" name="guarantorBtn" class="btn btn-flat-danger waves-effect btn-sm removeResumeBtn" onclick="guarantorBtnDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="guarantordoc-error"></strong>
                                                            <input type="hidden" class="form-control" name="GuarantorFileName" id="GuarantorFileName"/>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-3 mt-1">
                                                        <label style="font-size: 14px;">Guarantor Address/ Location</label>
                                                        <textarea type="text" placeholder="Write Specific address here..." class="form-control" rows="2" name="GuarantorAddress" id="GuarantorAddress" onkeyup="guarantorAddFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="guarantoraddress-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane formtab" id="biometricinformation" aria-labelledby="biometricinformation" role="tabpanel">
                                                <div class="row mb-1">
                                                    <div class="col-lg-7 col-md-12 col-12">
                                                        <div class="row ml-1">
                                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                                <label style="font-size: 14px;" class="form-label" for="PIN">PIN</label>
                                                                <input type="text" name="PIN" id="PIN" class="form-control" placeholder="Personal Identification Number" onkeypress="return ValidateNum(event);" onkeyup="pinFn()"/>
                                                                <span class="text-danger">
                                                                    <strong id="pin-error"></strong>
                                                                </span>
                                                            </div>
                                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                                <label style="font-size: 14px;" class="form-label" for="CardNumber">Card Number</label>
                                                                <input type="text" name="CardNumber" id="CardNumber" class="form-control" placeholder="Card number" onkeypress="return ValidateNum(event);" onkeyup="cardNumFn()"/>
                                                                <span class="text-danger">
                                                                    <strong id="cardnum-error"></strong>
                                                                </span>
                                                            </div>
                                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                                <label style="font-size: 14px;">Enroll Device</label><label style="color: red; font-size:16px;">*</label>
                                                                <select class="select2 form-control" name="EnrollDevice" id="EnrollDevice" onchange="enrolldevFn()">
                                                                    @foreach ($devices as $devices)
                                                                    <option value="{{$devices->id}}">{{$devices->DeviceName}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger">
                                                                    <strong id="enroll-error"></strong>
                                                                </span>
                                                            </div>
                                                            <div class="col-lg-12 col-md-12 col-12 mt-1" style="display: none;">
                                                                <label style="font-size: 14px;">Biometric Memo</label>
                                                                <textarea type="text" placeholder="Write Biometric memo here..." class="form-control" rows="2" name="BiometricMemo" id="BiometricMemo" onkeyup="biometricMemoFn()"></textarea>
                                                                <span class="text-danger">
                                                                    <strong id="biometricmemo-error"></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-12 col-12">
                                                        <div class="row mr-1">
                                                            <div class="col-lg-7 col-md-12 col-12 mt-1" id="fingerprintdiv">
                                                                <label style="font-size: 14px;color:#FFFFFF">.</label>
                                                                <button id="syncbuttonfp" type="button" class="btn btn-outline-info waves-effect" title="Get Fingerprint data from the device" style="width: 100%;">Get Fingerprint</button></br>
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td colspan="5" style="text-align: center;">
                                                                            <label style="font-size: 14px;font-weight:bold;" class="form-label"><u>Registered & Non-Registered Finger Print</u></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width:24;"><label style="font-size:12px;" class="form-label">Left Thumb</label></td>
                                                                        <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="leftthumblbl"></label></td>
                                                                        <td style="width:4;"></td>
                                                                        <td style="width:24;"><label style="font-size:12px;" class="form-label">Right Thumb</label></td>
                                                                        <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="rightthumblbl"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label style="font-size:12px;" class="form-label">Left Index</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="leftindexlbl"></label></td>
                                                                        <td></td>
                                                                        <td><label style="font-size:12px;" class="form-label">Right Index</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="rightindexlbl"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label style="font-size:12px;" class="form-label">Left Middle</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="leftmiddlelbl"></label></td>
                                                                        <td></td>
                                                                        <td><label style="font-size:12px;" class="form-label">Right Middle</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="rightmiddlelbl"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label style="font-size:12px;" class="form-label">Left Ring</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="leftringlbl"></label></td>
                                                                        <td></td>
                                                                        <td><label style="font-size:12px;" class="form-label">Right Ring</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="rightringlbl"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label style="font-size:12px;" class="form-label">Left Pinky</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="leftpinkylbl"></label></td>
                                                                        <td></td>
                                                                        <td><label style="font-size:12px;" class="form-label">Right Pinky</label></td>
                                                                        <td><label style="font-size:12px;font-weight:bold;" class="form-label fingerprintcls" id="rightpinkylbl"></label></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-lg-5 col-md-12 col-12 mt-1">
                                                                <label style="font-size: 14px;color:#FFFFFF" class="faceidcl">.</label>
                                                                <button id="syncbutton" type="button" class="btn btn-outline-info waves-effect faceidcls" title="Get Face ID data from the device" style="width: 100%;">Get FaceID</button></br>
                                                                <p class="mt-0" style="text-align: center;margin-bottom:-50px;"><label style="font-size: 14px;font-weight:bold;"><u>Biometric Photo</u></label></p>
                                                                <div class="avatar-upload">
                                                                    <div class="avatar-edit">
                                                                        <input type='file' id="bioImageUpload" name="bioImageUpload" accept=".png, .jpg, .jpeg" />
                                                                        <label for="bioImageUpload" style="display: none;"><p style="text-align: center;margin-top:5px;color:#757575;"><i class="fa fa-pencil fa-lg" aria-hidden="true"></i></p></label>
                                                                    </div>
                                                                    <div class="avatar-preview">
                                                                        <img id="bioImagePreview"/><br>
                                                                        <p id="bioimageclosebtn" class="imageclosecls" style="text-align:center;margin-top:5px;">
                                                                            <button type="button" id="removeBioPhotoBtn" name="removeBioPhotoBtn" class="btn btn-flat-danger waves-effect btn-sm removeBioPhotoBtn" onclick="removeBioPhotoFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                                        </p>
                                                                        <input type="hidden" class="form-control" name="bioPhoto" id="bioPhoto" readonly="true" value=""/>  
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane formtab" id="documentation" aria-labelledby="documentation" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Resume/ CV Document</label>
                                                        <input class="form-control fileuploads" type="file" id="resumeFile" name="resumeFile" accept=".pdf"></br>
                                                        <div class="card card-action panel panel-default" id="resumecard" style="margin-top: -20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="panel-fullscreen" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe class="scrollpane" id="resumeIframe" src="" scolling="no"></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="resumeclearbtndiv">
                                                            <button type="button" id="removeResumeBtn" name="removeResumeBtn" class="btn btn-flat-danger waves-effect btn-sm removeResumeBtn" onclick="resumeDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="resumedoc-error"></strong>
                                                            <input type="hidden" class="form-control" name="ResumeFileName" id="ResumeFileName"/>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Work Experience Document</label>
                                                        <input class="form-control fileuploads" type="file" id="workExpFile" name="workExpFile" accept=".jpg, .jpeg, .png,.pdf"></br>
                                                        <div class="card card-action panel panel-default" id="workexpcard" style="margin-top:-20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="workExpPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe id="workexpIframe" src=""></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="workexpclearbtndiv">
                                                            <button type="button" id="workExpBtn" name="workExpBtn" class="btn btn-flat-danger waves-effect btn-sm workExpBtn" onclick="workDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="workexp-error"></strong>
                                                            <input type="hidden" class="form-control" name="WorkexpFileName" id="WorkexpFileName"/>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Award Document</label>
                                                        <input class="form-control fileuploads" type="file" id="awardFile" name="awardFile" accept=".jpg, .jpeg, .png,.pdf"></br>
                                                        <div class="card card-action panel panel-default" id="awarddoccard" style="margin-top:-20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="awardDocumentPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe id="awardIframe" src=""></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="awarddcoumentbtndiv">
                                                            <button type="button" id="awardDocBtn" name="awardDocBtn" class="btn btn-flat-danger waves-effect btn-sm awardDocBtn" onclick="awardDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="award-error"></strong>
                                                            <input type="hidden" class="form-control" name="awardFileName" id="awardFileName"/>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1 mb-1">
                                                        <label style="font-size: 14px;">Certificate/ Training Document</label>
                                                        <input class="form-control fileuploads" type="file" id="trainingFile" name="trainingFile" accept=".jpg, .jpeg, .png,.pdf"></br>
                                                        <div class="card card-action panel panel-default" id="trainingdoccard" style="margin-top:-20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="trainingDocumentPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe id="trainingIframe" src=""></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="trainingdocbtndiv">
                                                            <button type="button" id="trainingDcoBtn" name="trainingDcoBtn" class="btn btn-flat-danger waves-effect btn-sm trainingDcoBtn" onclick="trainingDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="training-error"></strong>
                                                            <input type="hidden" class="form-control" name="trainingFileName" id="trainingFileName"/>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Recommendation Document</label>
                                                        <input class="form-control fileuploads" type="file" id="recFile" name="recFile" accept=".jpg, .jpeg, .png,.pdf"></br>
                                                        <div class="card card-action panel panel-default" id="recdoccard" style="margin-top:-20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="recDocumentPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe id="recIframe" src=""></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="recdocbtndiv">
                                                            <button type="button" id="recDcoBtn" name="recDcoBtn" class="btn btn-flat-danger waves-effect btn-sm recDcoBtn" onclick="recDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="rec-error"></strong>
                                                            <input type="hidden" class="form-control" name="recFileName" id="recFileName"/>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Other Document</label>
                                                        <input class="form-control fileuploads" type="file" id="otherFile" name="otherFile" accept=".jpg, .jpeg, .png,.pdf"></br>
                                                        <div class="card card-action panel panel-default" id="otherdoccard" style="margin-top:-20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="otherDocumentPanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe id="otherIframe" src=""></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="btngrps" id="otherdocbtndiv">
                                                            <button type="button" id="otherDocBtn" name="otherDocBtn" class="btn btn-flat-danger waves-effect btn-sm otherDocBtn" onclick="otherDocFn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="otherdoc-error"></strong>
                                                            <input type="hidden" class="form-control" name="otherFileName" id="otherFileName"/>
                                                        </span>
                                                    </div>

                                                    <div class="col-lg-4 col-md-12 col-12 mt-1" style="display: none;">
                                                        <label style="font-size: 14px;">Documentation Memo</label>
                                                        <textarea type="text" placeholder="Write Documentation memo here..." class="form-control" rows="2" name="DocumentationMemo" id="DocumentationMemo" onkeyup="documentationMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="documentmemo-error"></strong>
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="tab-pane formtab" id="contractsetting" aria-labelledby="contractsetting" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1 contractdocs">
                                                        <label style="font-size: 14px;">Sign Date<b style="color:red;">*</b></label>
                                                        <input type="text" id="SignDate" name="SignDate" class="form-control" placeholder="YYYY-MM-DD" onchange="signDateVal()"/>
                                                        <span class="text-danger">
                                                            <strong id="signdate-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1 contractdocs">
                                                        <label style="font-size: 14px;">Renew Date<b style="color:red;">*</b></label>
                                                        <input type="text" id="RenewDate" name="RenewDate" class="form-control" placeholder="YYYY-MM-DD" onchange="renewDateVal()"/>
                                                        <span class="text-danger">
                                                            <strong id="renewdate-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1 contractdocs">
                                                        <label style="font-size: 14px;">Contract Duration</label> <i>(<label style="font-size: 12px;">Days</label>)</i>
                                                        <input type="text" id="ContractDuration" name="ContractDuration" class="form-control" placeholder="Contract Duration" onchange="contractDurationFn()" readonly/>
                                                        <span class="text-danger">
                                                            <strong id="contractdur-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Signed Contract</label>
                                                        <input class="form-control fileuploads" type="file" id="signedContract" name="signedContract" accept=".pdf"></br>
                                                        <div class="card card-action panel panel-default" id="signedContractCard" style="margin-top: -20px;">
                                                            <div class="card-header">
                                                                <div class="card-action-title"></div>
                                                                <div class="card-action-element">
                                                                    <ul class="list-inline panel-actions">
                                                                        <li><a href="#" id="signedconpanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="height:20rem !important;">
                                                                <div class="second-row">
                                                                    <iframe class="scrollpane" id="signedContIframe" src="" scolling="no"></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div style="margin-top:-30px;" class="signbtngrps" id="signedcontractdiv">
                                                            <button type="button" id="signedContractBtn" name="signedContractBtn" class="btn btn-flat-danger waves-effect btn-sm signedContractBtn" onclick="signedContractFn()"><i class="fa fa-times" aria-hidden="true"></i></button>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="signeddoc-error"></strong>
                                                            <input type="hidden" class="form-control" name="SignedDocFileName" id="SignedDocFileName"/>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mt-1" style="display: none;">
                                                        <label style="font-size: 14px;">Contract Memo</label>
                                                        <textarea type="text" placeholder="Write Contract memo here..." class="form-control" rows="2" name="ContractMemo" id="ContractMemo" onkeyup="contractMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="contractmemo-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane formtab" id="leaveallocation" aria-labelledby="leaveallocation" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">
                                                    <div class="col-lg-12 col-md-12 col-12 mt-1">
                                                        
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mt-1" style="display: none;">
                                                        <label style="font-size: 14px;">Leave Allocation Memo</label>
                                                        <textarea type="text" placeholder="Write Leave allocation memo here..." class="form-control" rows="2" name="LeaveAllocation" id="LeaveAllocation" onkeyup="leaveAllocMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="leaveallocation-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 
                                    </div>
                                    <div class="tab-pane verticalviewinfo" id="wellness-view" role="tabpanel" aria-labelledby="wellness-view">
                                        <ul class="nav nav-tabs nav-fill" role="tablist">
                                            <li class="nav-item wellness-entity note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav active wellness-skill" id="wellness-skill-tab" data-toggle="tab" href="#wellness-skill-view" aria-controls="wellness-skill-tab" role="tab" aria-selected="true">Skills</a>                                
                                            </li>
                                        </ul>
                                        <div class="tab-content wellness-entity-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                            <div class="tab-pane formtab wellness-entity-view-tab active" id="wellness-skill-view" aria-labelledby="wellness-skill-view" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Skills</label><label style="color: red; font-size:16px;">*</label>
                                                        
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane verticalviewinfo" id="medical-view" role="tabpanel" aria-labelledby="medical-view">
                                        <ul class="nav nav-tabs nav-fill" role="tablist">
                                            <li class="nav-item medical-entity note" style="border-left: 0.1px solid #d9d7ce;">
                                                <a class="nav-link formnav active medical-skill" id="medical-skill-tab" data-toggle="tab" href="#medical-skill-view" aria-controls="medical-skill-tab" role="tab" aria-selected="true">Skills</a>                                
                                            </li>
                                        </ul>
                                        <div class="tab-content medical-entity-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                            <div class="tab-pane formtab medical-entity-view-tab active" id="medical-skill-view" aria-labelledby="medical-skill-view" role="tabpanel">
                                                <div class="row ml-1 mb-1 mr-1">  
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;">Skills</label><label style="color: red; font-size:16px;">*</label>
                                                        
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
                        <input type="hidden" class="form-control" name="name" id="fullName" readonly="true" value=""/>  
                        <input type="hidden" placeholder="Net Salary" class="form-control" name="NetSalary" id="NetSalary" readonly onkeypress="return ValidateNum(event);" onkeyup="netsalaryFn()" />
                        <input type="hidden" class="form-control fingerprintval" name="LeftThumbVal" id="LeftThumbVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="LeftIndexVal" id="LeftIndexVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="LeftMiddelVal" id="LeftMiddelVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="LeftRingVal" id="LeftRingVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="LeftPickyVal" id="LeftPickyVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="RightThumbVal" id="RightThumbVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="RightIndexVal" id="RightIndexVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="RightMiddleVal" id="RightMiddleVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="RightRingVal" id="RightRingVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control fingerprintval" name="RightPickyVal" id="RightPickyVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control" name="recId" id="recId" readonly="true" value=""/>   
                        <input type="hidden" class="form-control" name="personuuid" id="personuuid" readonly="true" value=""/>       
                        <input type="hidden" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        <input type="hidden" class="form-control" name="faceidencoded" id="faceidencoded" readonly="true" value=""/>  
                        <div style="display: none;">
                            <div class="col-xl-3 col-md-6 col-sm-12 mb-1">
                                <label style="font-size: 14px;">Shift</label><label style="color: red; font-size:16px;">*</label>
                                <select class="select2 form-control" name="Shift" id="Shift" onchange="shiftFn()">
                                    @foreach ($shift as $shift)
                                        <option value="{{$shift->id}}">{{$shift->ShiftName}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    <strong id="shift-error"></strong>
                                </span>
                            </div>
                            <select name="PositionCbx" id="PositionCbx" class="select2 form-control">
                                @foreach ($position as $position)
                                <option title="{{$position->departments_id}}" value="{{$position->id}}">{{$position->PositionName}}</option>
                                @endforeach
                            </select>
                            <select name="subcitycbx" id="subcitycbx" class="select2 form-control">
                                <option selected value=""></option>
                                @foreach ($subcity as $subcity)
                                <option label="{{$subcity->city_id}}" value="{{$subcity->id}}">{{$subcity->subcity_name}}</option>
                                @endforeach
                            </select>
                            <select name="AccessRoleCbx" id="AccessRoleCbx" class="select2 form-control">
                                @foreach ($roles as $role)
                                <option value='{{ $role }}'>{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                        @can('Employee-Add')
                        <button style="display: none;" id="savenewbutton" type="button" class="btn btn-info">Save & New</button>
                        <button id="savebutton" type="submit" class="btn btn-info">Save</button>
                        @endcan
                        <button id="closebutton" type="button" class="btn btn-danger" onclick="closeRegisterModal()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--Start Information Modal -->
    <div class="modal fade" id="informationmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Employee Information</h4>
                    <div class="row">
                        <div style="text-align: right" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                </div>
                <form id="InformationForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 col-12">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">General Information</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#generalInformation" id="generalinfo" class="basiccollapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show basicinfocls" id="generalInformation">
                                                <div class="card-body">
                                                    <div>
                                                        <table>
                                                            <tr>
                                                                <td style="width: 50%"><label style="font-size: 14px;">Employee ID</label></td>
                                                                <td style="width: 50%"><label id="employeeIdLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Full Name</label></td>
                                                                <td><label id="fullNameLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Branch</label></td>
                                                                <td><label id="BranchLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Department</label></td>
                                                                <td><label id="DepartmentLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Position</label></td>
                                                                <td><label id="PositionLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Salary</label></td>
                                                                <td><label id="SalaryLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Supervisor/ Immedaite Manager</label></td>
                                                                <td><label id="SupervisorOrImmedaiteManagerLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Employment Type</label></td>
                                                                <td><label id="EmploymentTypeLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Hired Date</label></td>
                                                                <td><label id="HiredDateLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Memo</label></td>
                                                                <td><label id="DescriptionLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Status</label></td>
                                                                <td><label id="statuslbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">System Access Setting</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#accessSettingInfo" id="accessinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="accessSettingInfo">
                                                <div class="card-body">
                                                    <div>
                                                        <table style="width: 100%;">
                                                            <tr>
                                                                <td style="width: 55%"><label style="font-size: 14px;">Access Status</label></td>
                                                                <td style="width: 45%"><label id="AccessStatusLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Access Role</label></td>
                                                                <td><label id="AccessRoleLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Access Setting Memo</label></td>
                                                                <td><label id="AccessMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Attendance Setting</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#attendanceSettingInfo" id="attendanceinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="attendanceSettingInfo">
                                                <div class="card-body">
                                                    <div>
                                                        <table style="width: 100%;">
                                                            <tr>
                                                                <td style="width: 60%"><label style="font-size: 14px;">Enable Attendance</label></td>
                                                                <td style="width: 40%"><label id="EnableAttendanceLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Enable Holiday</label></td>
                                                                <td><label id="EnableHolidayLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Attendance Setting Memo</label></td>
                                                                <td><label id="AttendanceMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card card-action panel panel-default">
                                            <div class="card-header">
                                                <h6 class="card-title">Emergency & Guarantor Contact</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline panel-actions mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#emergencyInformation" id="emergencyinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        <li></li>
                                                        <li><a href="#" id="emergencyguarantormax" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="emergencyInformation">
                                                <div class="card-body">
                                                    <div>
                                                        <table>
                                                            <tr>
                                                                <td style="width: 20%"><label style="font-size: 14px;">Contact Name</label></td>
                                                                <td style="width: 29%"><label id="EmergencyNameLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td style="width: 2%;"></td>
                                                                <td style="width: 20%"><label style="font-size: 14px;">Guarantor Name</label></td>
                                                                <td style="width: 29%"><label id="guarantornamelbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Phone No.</label></td>
                                                                <td><label id="EmergencyPhoneLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size: 14px;">Guarantor Phone No.</label></td>
                                                                <td><label id="guarantorphonelbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Address</label></td>
                                                                <td><label id="EmergencyAddressLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size: 14px;">Guarantor Address</label></td>
                                                                <td><label id="guarantoraddresslbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Memo</label></td>
                                                                <td><label id="EmergencyMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td></td>
                                                                <td colspan="2" style="text-align: left;">
                                                                    <label id="guarantershowdoc" onclick="showguarantdoc()" style="font-size: 14px;text-decoration:underline;color:blue;">Show Guarantor Document</label>
                                                                    <label id="guaranterhidedoc" onclick="hideguarantdoc()" style="font-size: 14px;text-decoration:underline;color:blue;">Hide Guarantor Document</label>
                                                                </td>
                                                            </tr>
                                                            <tr id="guaranteddocontent">
                                                                <td colspan="5" style="width: 100%">
                                                                    <div style="width: 100%">
                                                                        <iframe class="scrollpane" id="guaranteInfoForm" src="" style="width: 100%"></iframe>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Payroll Information</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#payrollInformation" id="payrollinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="payrollInformation">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td style="width: 40%"><label style="font-size: 14px;">Monthly Work Hour</label></td>
                                                                    <td style="width: 60%"><label id="monthly_workhr" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Payment Type</label></td>
                                                                    <td><label id="PaymentTypeLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Payment Period</label></td>
                                                                    <td><label id="PaymentPeriodLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Bank</label></td>
                                                                    <td><label id="BankLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Bank Account</label></td>
                                                                    <td><label id="BankAccountNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                
                                                            </table>
                                                        </div>
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td style="width: 55%"><label style="font-size: 14px;">Provident Fund Account</label></td>
                                                                    <td style="width: 45%"><label id="ProvidentFundAccountLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Pension Number</label></td>
                                                                    <td><label id="PensionNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Use Negotiable Salary</label></td>
                                                                    <td><label id="negotaiblesalarylblinfo" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Salary</label></td>
                                                                    <td><label id="salarynameinfolbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Payroll Memo</label></td>
                                                                    <td><label id="PayrollMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-xl-12 col-lg-12 col-md-12 col-12 mt-1">                                                           
                                                            <div class="row" id="salarydetaildiv">
                                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                    <table id="salaryinfotbl" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <th colspan="6" style="width:3%;font-size: 14px;text-align:center;">Earnings</th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th style="width:3%;font-size: 13px;">#</th>
                                                                                <th style="width:26%;font-size: 13px;">Salary Component Name</th>
                                                                                <th style="width:17%;font-size: 13px;">Taxable</th>
                                                                                <th style="width:17%;font-size: 13px;">Non-Taxable</th>
                                                                                <th style="width:17%;font-size: 13px;">Total</th>
                                                                                <th style="width:20%;font-size: 13px;">Remark</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="table table-sm"></tbody>
                                                                        <tfoot class="table table-sm">
                                                                            <tr>
                                                                                <th colspan="2" style="text-align: right;">Total</th>
                                                                                <th style="text-align: left" id="infotaxableearning"></th>
                                                                                <th style="text-align: left" id="infonontaxableearning"></th>
                                                                                <th style="text-align: left" id="infototalearning"></th>
                                                                                <th></th>
                                                                            </tr>
                                                                        </tfoot>
                                                                    </table>
                                                                </div>
                                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                                                    <table id="salarydedinfotbl" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <th colspan="4" style="width:3%;font-size: 14px;text-align:center;">Deductions</th>
                                                                            </tr>
                                                                            <tr>
                                                                                <th style="width:3%;font-size: 13px;">#</th>
                                                                                <th style="width:33%;font-size: 13px;">Salary Component Name</th>
                                                                                <th style="width:32%;font-size: 13px;">Amount</th>
                                                                                <th style="width:32%;font-size: 13px;">Remark</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="table table-sm"></tbody>
                                                                        <tfoot class="table table-sm">
                                                                            <tr>
                                                                                <th colspan="2" style="text-align: right;">Total</th>
                                                                                <th style="text-align: left" id="infodeductionamount"></th>
                                                                                <th></th>
                                                                            </tr>
                                                                        </tfoot>
                                                                    </table>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 mt-1"></div>
                                                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 mt-1">
                                                                    <table id="infoSummaryTable" class="rtable" style="width:100%;text-align: center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th colspan="2" style="text-align: center">Summary</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody style="font-size: 14px;">
                                                                            <tr>
                                                                                <td style="width: 50%" id="infosummcompanypensionLbl">Company Pension</td>
                                                                                <td style="width: 50%" id="infocompensiondiv">
                                                                                    <div class="input-group">
                                                                                        <label id="infosummcompanypension" class="summfig" style="font-size: 14px;font-weight:bold;width:95%;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);"></label>
                                                                                        <i id="companypensioninfobtn" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="2" style="text-align: center">-</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Taxable Earning</td>
                                                                                <td>
                                                                                    <label id="infosummtaxableearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Non-Taxable Earning</td>
                                                                                <td>
                                                                                    <label id="infosummnontaxableearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Total Earning</td>
                                                                                <td>
                                                                                    <label id="infosummtotalearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Total Deduction</td>
                                                                                <td>
                                                                                    <label id="infosummtotaldeduction" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Net Pay</td>
                                                                                <td id="infonetpaydiv">
                                                                                    <div class="input-group">
                                                                                        <label id="infosummnetpay" class="summfig" style="font-size: 14px;font-weight:bold;width:95%;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);"></label>
                                                                                        <i id="infonetpayinfo" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 mt-1"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card card-action panel panel-default" id="contractinfocard">
                                            <div class="card-header">
                                                <h6 class="card-title">Contract Information</h6>
                                                <div class="card-action-element">
                                                    <ul class="list-inline panel-actions">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#contractInformations" id="contractinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        <li><a href="#" id="contractinfopanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="contractInformations">
                                                <div class="card-body">
                                                    <div>
                                                        <table style="width: 100%">
                                                            <tr>
                                                                <td style="width: 16%"><label style="font-size: 14px;">Sign Date</label></td>
                                                                <td style="width: 16%"><label id="SignDateLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td style="width: 1%"></td>
                                                                <td style="width: 16%"><label style="font-size: 14px;">Renew Date</label></td>
                                                                <td style="width: 16%"><label id="RenewDateLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                <td style="width: 1%"></td>
                                                                <td style="width: 17%"><label style="font-size: 14px;">Contract Duration</label></td>
                                                                <td style="width: 17%"><label id="ContractDurationLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="8"><label style="font-size: 14px;">Signed Contract</label></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="8" style="margin-top:105px;height:50rem !important;">
                                                                    <div class="secondcon-row">
                                                                        <iframe class="scrollpane" id="signedContractIframe" src=""></iframe>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            <tr style="border-top-style: solid;border-top-color:rgba(34, 41, 47, 0.2);border-top-width: 1px;">
                                                                <td><label style="font-size: 14px;">Contract Memo</label></td>
                                                                <td colspan="7"><label id="ContractMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            
                            <div class="col-lg-6 col-md-12 col-12">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Personal Information</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#personalInformation" id="personalinfo" class="basiccollapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show basicinfocls" id="personalInformation">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <table>
                                                                <tr>
                                                                    <td style="width: 40%"><label style="font-size: 14px;">Gender</label></td>
                                                                    <td style="width: 60%"><label id="genderLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Date of Birth</label></td>
                                                                    <td><label id="DobLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">TIN</label></td>
                                                                    <td><label id="TinLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Nationality</label></td>
                                                                    <td><label id="nationalityLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Martial Status</label></td>
                                                                    <td><label id="MartialStatusLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Country</label></td>
                                                                    <td><label id="countryLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">City</label></td>
                                                                    <td><label id="city-ddLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Subcity</label></td>
                                                                    <td><label id="subcity-ddLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Woreda</label></td>
                                                                    <td><label id="WoredaLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Mobile No.</label></td>
                                                                    <td><label id="MobileNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Phone No.</label></td>
                                                                    <td><label id="OfficePhoneNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Email</label></td>
                                                                    <td><label id="EmailLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Passport No</label></td>
                                                                    <td><label id="PassportNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Residance ID</label></td>
                                                                    <td><label id="ResidanceIdNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">National ID</label></td>
                                                                    <td><label id="NationalIdNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Driving License No.</label></td>
                                                                    <td><label id="DrivingLicenseNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Postcode</label></td>
                                                                    <td><label id="PostcodeLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Address/ Location</label></td>
                                                                    <td><label id="AddressLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Memo</label></td>
                                                                    <td><label id="PersonalMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <p class="mt-1" style="text-align: center;margin-bottom:-50px;"><label style="font-size: 14px;">Photo</label></p>
                                                            <div class="avatar-upload">
                                                                <div class="avatar-edit">
                                                                </div>
                                                                <div class="avatar-preview">
                                                                    <img id="infoActualImage"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Biometric Information</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#biometricInformation" id="biometricinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="biometricInformation">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-12">
                                                                    <table style="width: 100%;">
                                                                        <tr>
                                                                            <td style="width: 50%"><label style="font-size: 14px;">PIN</label></td>
                                                                            <td style="width: 50%"><label id="PINLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size: 14px;">Card Number</label></td>
                                                                            <td><label id="CardNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size: 14px;">Enroll Device</label></td>
                                                                            <td><label id="EnrollDeviceLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size: 14px;">Biometric Memo</label></td>
                                                                            <td><label id="BiometricMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-12">
                                                                    <table style="width: 100%;">
                                                                        <tr>
                                                                            <td colspan="5" style="text-align: center;">
                                                                                <label style="font-size: 14px;font-weight:bold;" class="form-label"><u>Registered & Non-Registered Finger Print</u></label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width:24;"><label style="font-size:12px;" class="form-label">Left Thumb</label></td>
                                                                            <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftthumblblinfo"></label></td>
                                                                            <td style="width:4;"></td>
                                                                            <td style="width:24;"><label style="font-size:12px;" class="form-label">Right Thumb</label></td>
                                                                            <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightthumblblinfo"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size:12px;" class="form-label">Left Index</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftindexlblinfo"></label></td>
                                                                            <td></td>
                                                                            <td><label style="font-size:12px;" class="form-label">Right Index</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightindexlblinfo"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size:12px;" class="form-label">Left Middle</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftmiddlelblinfo"></label></td>
                                                                            <td></td>
                                                                            <td><label style="font-size:12px;" class="form-label">Right Middle</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightmiddlelblinfo"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size:12px;" class="form-label">Left Ring</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftringlblinfo"></label></td>
                                                                            <td></td>
                                                                            <td><label style="font-size:12px;" class="form-label">Right Ring</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightringlblinfo"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label style="font-size:12px;" class="form-label">Left Pinky</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftpinkylblinfo"></label></td>
                                                                            <td></td>
                                                                            <td><label style="font-size:12px;" class="form-label">Right Pinky</label></td>
                                                                            <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightpinkylblinfo"></label></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <p class="mt-1" style="text-align: center;margin-bottom:-50px;"><label style="font-size: 14px;">Biometric Photo</label></p>
                                                            <div class="avatar-upload">
                                                                <div class="avatar-edit">
                                                                </div>
                                                                <div class="avatar-preview">
                                                                    <img id="infoBioImage"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card card-action panel panel-default" id="docinfocard">
                                            <div class="card-header">
                                                <div class="card-title">Documentation Information</div>
                                                <div class="card-action-element">
                                                    <ul class="list-inline panel-actions">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#documenationInformation" id="documentationinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        <li></li>
                                                        <li><a href="#" id="documantationpanel" role="button" title="Toggle fullscreen"><i class="fa fa-expand" aria-hidden="true"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="documenationInformation">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-12 col-md-12 col-12">
                                                            <ul class="nav nav-tabs" role="tablist">
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo active" id="resumeinfo-tab" data-toggle="tab" href="#resumeinfo" aria-controls="resumeinfo" role="tab" aria-selected="true">Resume/ CV</a>                                
                                                                </li>
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo" id="workexpinfo-tab" data-toggle="tab" href="#workexpinfo" aria-controls="workexpinfo" role="tab" aria-selected="true">Work Experience</a>                                
                                                                </li>
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo" id="awardinfo-tab" data-toggle="tab" href="#awardinfo" aria-controls="awardinfo" role="tab" aria-selected="true">Award</a>                                
                                                                </li>
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo" id="traininginfo-tab" data-toggle="tab" href="#traininginfo" aria-controls="traininginfo" role="tab" aria-selected="true">Certificate/ Training</a>                                
                                                                </li>
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo" id="recinfo-tab" data-toggle="tab" href="#recommendationinfo" aria-controls="recommendationinfo" role="tab" aria-selected="true">Recommendation</a>                                
                                                                </li>
                                                                <li class="nav-item formnavitminfo">
                                                                    <a class="nav-link formnavinfo" id="otherinfo-tab" data-toggle="tab" href="#otherinfo" aria-controls="otherinfo" role="tab" aria-selected="true">Other</a>                                
                                                                </li>
                                                            </ul>
                                                            <div class="tab-content formtabconinfo" style="margin-top:-15px;height:50rem !important;">
                                                                <div class="tab-pane formtabinfo active" id="resumeinfo" aria-labelledby="resumeinfo" role="tabpanel">
                                                                    <div class="second-row table-responsive">
                                                                        <iframe id="resumeInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane formtabinfo" id="workexpinfo" aria-labelledby="workexpinfo" role="tabpanel">
                                                                    <div class="second-row">
                                                                        <iframe class="scrollpane" id="workInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane formtabinfo" id="awardinfo" aria-labelledby="awardinfo" role="tabpanel">
                                                                    <div class="second-row">
                                                                        <iframe class="scrollpane" id="awardInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane formtabinfo" id="traininginfo" aria-labelledby="traininginfo" role="tabpanel">
                                                                    <div class="second-row">
                                                                        <iframe class="scrollpane" id="trainingInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane formtabinfo" id="recommendationinfo" aria-labelledby="recommendationinfo" role="tabpanel">
                                                                    <div class="second-row">
                                                                        <iframe class="scrollpane" id="recInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane formtabinfo" id="otherinfo" aria-labelledby="otherinfo" role="tabpanel">
                                                                    <div class="second-row">
                                                                        <iframe class="scrollpane" id="otherInfoIframe" src=""></iframe>
                                                                    </div>
                                                                </div>
                                                            </div>  
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-12 mt-1" style="border-top-style: solid;border-top-color:rgba(34, 41, 47, 0.2);border-top-width: 1px;">
                                                            <table style="width:100%;">
                                                                <tr>
                                                                    <td style="width:30%"><label style="font-size: 14px;">Documentation Memo</label></td>
                                                                    <td style="width:70%"><label id="DocumentationMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12 col-md-12 col-12">
                                        <div class="card card-action panel panel-default" id="actioninfocard">
                                            <div class="card-header">
                                                <h6 class="card-title">Action Information</h6>
                                                <div class="card-action-element">
                                                    <ul class="list-inline panel-actions">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#actionInformations" id="actioninfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="actionInformations">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 scrdivhor scrollhor" style="overflow-y: scroll;height:13rem">
                                                            <ul id="actiondiv" class="timeline mb-0 mt-0"></ul>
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
                        <button id="closebuttonk" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Information Modal -->

    <!--Start employee delete modal -->
    <div class="modal fade text-left" id="deleteconfmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35" aria-hidden="true">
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
                        <label style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this employee?</label>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="delId" id="delId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletempbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonl" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End employee delete modal -->

    <!--Start manage leave allocation modal -->
    <div class="modal fade text-left" id="manageleaveallocmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="banktitlelbl" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalleavealloc">Manage Leave Allocation</h4>
                    <div class="row">
                        <div style="text-align: right;" class="errordatalabel" id="leavealloc"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()"><span aria-hidden="true">&times;</span></button>
                    </div>   
                </div>
                <form id="LeaveAllocForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mt-1" style="text-align: left">
                                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mt-1" style="text-align: center;">
                                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto mt-2">
                                        <img id="employeepicleavealloc" src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" class="d-block h-auto ms-0 ms-sm-2 rounded" width="60" height="60">
                                    </div>
                                    <div class="flex-grow-0 mt-0 mt-sm-0" style="margin-left: -25px;">
                                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                            <div class="user-profile-info" style="text-align: left;margin-top:-20px;">
                                                <h3 id="employeenameleavealloc" title="Employee Full Name"></h3>
                                                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                    <li class="list-inline-item d-flex gap-1">
                                                        <label id="departmentleavealloc" title="Department"></label>
                                                    </li>
                                                    <li class="list-inline-item d-flex gap-1">
                                                        <label id="positionleavealloc" title="Position"></label>
                                                    </li>
                                                    {{-- <li class="list-inline-item d-flex gap-1">
                                                        <i class="ti ti-calendar"></i> Joined April 2021
                                                    </li> --}}
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="mb-1"/>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6"></div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6" style="text-align: right;">
                                @if (auth()->user()->can('Leave-Allocation-Add'))
                                    <button type="button" class="btn btn-gradient-info btn-sm addleavealloc" id="addleavealloc">Add</button>
                                @endif
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div style="width:99%; margin-left:0.5%;">
                                    <div style="display: none;" id="leaveAllocDiv">
                                        <table id="leavealloctable" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th style="display: none;"></th>
                                                    <th style="width:3%;">#</th>
                                                    <th style="width:24%;">Leave Allocation No.</th>
                                                    <th style="width:23%;">Type</th>
                                                    <th style="width:23%;">Date</th>
                                                    <th style="width:23%;">Status</th>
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
                    <div class="modal-footer">
                        <button id="closebuttonleave" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End manage leave allocation modal -->

    <!-- start leave allocation form modal-->
    <div class="modal modal-slide-in event-sidebar fade" id="leaveallocformmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
        <form id="LeaveAllocationForm">    
            <div class="modal-dialog sidebar-xl" style="width: 60%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeScheduleDetailFn()" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h4 class="modal-title" id="leavealloctitle"></h4>
                        <div style="text-align: center;padding-right:30px;" id="leaveallocstatus"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-xl-12 col-sm-12">
                                <span class="text-danger">
                                    <strong id="table-error" class="dataclass"></strong>
                                </span>
                                <table id="leavealloctbl" class="rtable" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="width:3%;">#</th>
                                            <th style="width:19%;">Leave Type</th>
                                            <th style="width:19%;">Leave Payment Type</th>
                                            <th style="width:18%;">Year</th>
                                            <th style="width:18%;">Leave Balance</th>
                                            <th style="width:19%;">Remark</th>
                                            <th style="width:4%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr style="font-size: 16px;text-align:left;">
                                            <th colspan="4" style="text-align:left;background-color: #FFFFFF;border:none;padding:0px;">
                                                <button type="button" name="leaveadds" id="leaveadds" class="btn btn-success btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>  Add New</button>
                                                <label style="font-size: 16px;text-align:right;float:right;">Total</label>
                                            </th>
                                            <th class="dataclass" id="totalleavebalance"></th>
                                            <th style="background-color: #FFFFFF;border:none;padding:0px;" colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: none;">
                            <input type="hidden" class="form-control" name="allocEmployeeId" id="allocEmployeeId" readonly="true"/>     
                            <input type="hidden" class="form-control" name="allocRecId" id="allocRecId" readonly="true"/>     
                            <input type="hidden" class="form-control" name="allocOperationType" id="allocOperationType" readonly="true"/>
                            <select name="defaultleavetype" id="defaultleavetype" class="select2 form-control">
                                <option selected disabled value=""></option>
                                @foreach ($hrleavetype as $hrleavetype)
                                <option data-ptype="{{$hrleavetype->LeavePaymentType}}" value="{{ $hrleavetype->id }}">{{ $hrleavetype->LeaveType }}</option>
                                @endforeach
                            </select>
                            <select class="select2 form-control" name="defaultyear" id="defaultyear"></select>
                        </div>
                        <button id="saveleaveallocbtn" type="button" class="btn btn-info">Save</button>
                        <button id="closebuttonleaveform" type="button" class="btn btn-danger" onclick="closeScheduleDetailFn()" data-dismiss="modal">Close</button> 
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end leave allocation form modal-->

    <!-- start leave allocation info modal-->
    <div class="modal modal-slide-in event-sidebar fade" id="leaveallocinfomodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
        <form id="LeaveAllocationInfo">    
            <div class="modal-dialog sidebar-xl" style="width: 60%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeScheduleDetailFn()" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h4 class="modal-title">Leave Allocation Information</h4>
                        <div style="text-align: center;padding-right:30px;" id="leaveallocinfostatus"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-xl-12 col-sm-12">
                                <section id="collapsible">
                                    <div class="card collapse-icon">
                                        <div class="collapse-default">
                                            <div class="card">
                                                <div id="headingCollapse3" class="card-header" data-toggle="collapse" role="button" data-target=".infoleavealloc" aria-expanded="false" aria-controls="collapse1">
                                                    <span class="lead collapse-title">Basic & Action Information</span>
                                                    <div id="shiftScheduleTitle" style="font-weight: bold;font-size:15px;"></div>
                                                </div>
                                                <div id="collapse3" role="tabpanel" aria-labelledby="headingCollapse3" class="collapse infoleavealloc">
                                                    <div class="row ml-1 mb-1">
                                                        <div class="col-xl-7 col-lg-7 col-md-6 col-sm-6" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <th colspan="2" style="text-align: left">
                                                                        <label id="leavealloctitle" style="font-size: 15px;font-weight:bold;">Basic Information</label>
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%"><label style="font-size: 14px;">Type</label></td>
                                                                    <td style="width: 80%"><label id="leavealloctypelbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Date</label></td>
                                                                    <td><label id="leaveallocdate" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                            
                                                        <div class="col-xl-5 col-lg-5 col-md-6 col-sm-6">
                                                            <label id="leaveallocationaction" style="font-size: 15px;font-weight:bold;">Action Information</label>
                                                            <div class="col-lg-12 col-md-12 col-sm-12 scrdivhor scrollhor" style="overflow-y: scroll;height:13rem">
                                                                <ul id="leaveallocactiondiv" class="timeline mb-0 mt-0"></ul>
                                                            </div>
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                        <hr class="m-0"/>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-xl-12 col-sm-12">
                                <div style="display: none" id="leaveallocTblDiv">
                                    <table id="leaveallocTbl" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="width:3%;">#</th>
                                                <th style="width:20%;">Leave Type</th>
                                                <th style="width:19%;">Leave Payment Type</th>
                                                <th style="width:19%;">Year</th>
                                                <th style="width:19%;">Leave Balance</th>
                                                <th style="width:20%;">Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table table-sm"></tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="4" style="text-align: right;">Total</th>
                                                <th id="totaldaysLbl" style="text-align: left;font-weight:bold;"></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="allocDetRecId" id="allocDetRecId" readonly="true"/> 
                        <input type="hidden" class="form-control" name="recordCountVal" id="recordCountVal" readonly="true"/>    
                        @can('Leave-Allocation-ChangeToPending')
                            <button id="changetopending" type="button" onclick="getPendingInfoConf()" class="btn btn-info actionpropbtn">Change to Pending</button>
                            <button id="backtodraft" type="button" onclick="backToDraftFn()" class="btn btn-info actionpropbtn">Back to Draft</button>
                        @endcan
                        @can('Leave-Allocation-Verify')
                            <button id="verifyleavealloc" type="button" onclick="getCheckInfoConf()" class="btn btn-info actionpropbtn">Verify Leave Allocation</button>
                            <button id="backtopending" type="button" onclick="backToPendingFn()" class="btn btn-info actionpropbtn">Back to Pending</button>
                        @endcan
                        @can('Leave-Allocation-Approve')
                            <button id="approveleavealloc" type="button" onclick="getApproveInfo()" class="btn btn-info actionpropbtn">Approve Leave Allocation</button>
                            <button id="backtoverify" type="button" onclick="backToVerifyFn()" class="btn btn-info actionpropbtn">Back to Verify</button>
                        @endcan
                        <button id="closebuttonleaveinfo" type="button" class="btn btn-danger" onclick="closeScheduleDetailFn()" data-dismiss="modal">Close</button> 
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end leave allocation info modal-->

    <!--Start Void modal -->
    <div class="modal fade text-left" id="voidleaveallocmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="voidReason()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="voidreasonform">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label style="font-size: 16px;font-weight:bold;">Do you really want to void leave allocation?</label>
                        </div>
                        <div class="divider">
                            <div class="divider-text">Reason</div>
                        </div>
                        <label style="font-size: 16px;"></label>
                        <textarea type="text" placeholder="Write Reason here..." class="form-control Reason" rows="3" name="Reason" id="Reason" onkeyup="voidReason()"></textarea>
                        <span class="text-danger">
                            <strong id="void-error"></strong>
                        </span>
                        <div class="form-group">
                            <input type="hidden" class="form-control voidid" name="voidid" id="voidid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="voidbtn" type="button" class="btn btn-info">Void</button>
                        <button id="closebuttoni" type="button" class="btn btn-danger" data-dismiss="modal" onclick="voidReason()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Void modal -->

    <!--Start undo void modal -->
    <div class="modal fade text-left" id="undovoidmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="undovoidform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to undo void leave allocation?</label>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="undovoidid" id="undovoidid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="undovoidleaveallocbtn" type="button" class="btn btn-info">Undo Void</button>
                        <button id="closebuttonshundovoid" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End undo void modal -->

    <!--Start Pending modal -->
    <div class="modal fade text-left" id="changetopendingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="changetopendingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to change leave allocation to pending?</label>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="pendingid" id="pendingid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="pendingbtn" type="button" class="btn btn-info">Change to Pending</button>
                        <button id="closebuttong" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Pending modal -->

    <!--Start Back to Draft modal -->
    <div class="modal fade text-left" id="backtodraftmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="backtodraftform">
                    @csrf
                    <div class="modal-body">
                        <label style="font-size: 14px;">Comment</label>
                        <div class="form-group">
                            <textarea type="text" placeholder="Write Comment here..." class="form-control" rows="3" name="Comment" id="Comment" onkeyup="commentValFn()"></textarea>
                            <span class="text-danger">
                                <strong id="comment-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="commentid" id="commentid" readonly="true">
                        <button id="backtodraftbtn" type="button" class="btn btn-info">Back to Draft</button>
                        <button id="closebuttonh" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Back to Draft modal -->

    <!--Start Verify modal -->
    <div class="modal fade text-left" id="verifymodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="verifyleaveallocform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to verify leave allocation?</label>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="checkedid" id="checkedid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="checkedbtn" type="button" class="btn btn-info">Verify Leave Allocation</button>
                        <button id="closebuttonverify" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Verify modal -->

    <!--Start Back to Pending modal -->
    <div class="modal fade text-left" id="backtopendingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="backtopendingform">
                    @csrf
                    <div class="modal-body">
                        <label style="font-size: 14px;">Comment</label>
                        <div class="form-group">
                            <textarea type="text" placeholder="Write Comment here..." class="form-control" rows="3" name="BackToPendingComment" id="BackToPendingComment" onkeyup="backToPenValFn()"></textarea>
                            <span class="text-danger">
                                <strong id="backtopending-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="backtopendingid" id="backtopendingid" readonly="true">
                        <button id="backtopendingbtn" type="button" class="btn btn-info">Back to Pending</button>
                        <button id="closebacktopending" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Back to Pending modal -->

    <!--Start Approve modal -->
    <div class="modal fade text-left" id="approvemodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="approveform">
                    @csrf
                    <div class="modal-body" style="background-color:#28c76f;color:#FFFFFF">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to approve leave allocation?</label>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="approveid" id="approveid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="approveleaveallocbtn" type="button" class="btn btn-info">Approve Leave Allocation</button>
                        <button id="closebuttonapprove" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Approve modal -->

    <!--Start Back to Verify modal -->
    <div class="modal fade text-left" id="backtoverifymodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="backtoverifyform">
                    @csrf
                    <div class="modal-body">
                        <label style="font-size: 14px;">Comment</label>
                        <div class="form-group">
                            <textarea type="text" placeholder="Write Comment here..." class="form-control" rows="3" name="BackToVerifyComment" id="BackToVerifyComment" onkeyup="backToVerfifyFn()"></textarea>
                            <span class="text-danger">
                                <strong id="backtoverify-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="backtoverifyid" id="backtoverifyid" readonly="true">
                        <button id="backtoverifybtn" type="button" class="btn btn-info">Back to Verify</button>
                        <button id="closebacktoverify" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Back to Verify modal -->

    <!--Start payroll setting modal -->
    <div class="modal fade text-left" id="managepayrollsettingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="banktitlelbl" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalpayrollsettingtitle">Manage Payroll Setting</h4>
                    <div class="row">
                        <div style="text-align: right;" class="errordatalabel" id="leavealloc"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeRegisterModal()"><span aria-hidden="true">&times;</span></button>
                    </div>   
                </div>
                <form id="PayrollSettingForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mt-1" style="text-align: left">
                                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mt-1" style="text-align: center;">
                                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto mt-2">
                                        <img id="employeepicpayrollsett" src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" class="d-block h-auto ms-0 ms-sm-2 rounded" width="60" height="60">
                                    </div>
                                    <div class="flex-grow-0 mt-0 mt-sm-0" style="margin-left: -25px;">
                                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                            <div class="user-profile-info" style="text-align: left;margin-top:-20px;">
                                                <h3 id="employeenamepayrollsett" title="Employee Full Name"></h3>
                                                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                    <li class="list-inline-item d-flex gap-1">
                                                        <label id="departmentpayrollsett" title="Department"></label>
                                                    </li>
                                                    <li class="list-inline-item d-flex gap-1">
                                                        <label id="positionpayrollsett" title="Position"></label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="mb-1"/>
                        <div class="row">
                            <div class="col-xl-2 col-lg-2 col-md-4 col-sm-12">
                                <fieldset class="fset">
                                    <legend style="font-size:14px;font-weight:bold;">Payment Type, Bank & Other Information</legend>
                                    <div class="row">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Monthly Work Hour</label><label style="color: red; font-size:16px;">*</label>
                                            <input type="number" id="monthly_work_hour" name="monthly_work_hour" class="form-control" placeholder="Monthly work hour" step="any" onkeyup="monthlyworkhrfn()" onkeypress="return ValidateNum(event);"/>
                                            <span class="text-danger">
                                                <strong id="monthlyworkhr-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <hr class="m-0"/>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Payment Type</label><label style="color: red; font-size:16px;">*</label>
                                            <select class="select2 form-control" name="PaymentType" id="PaymentType" onchange="paymentTypeFn()">
                                                <option value="Bank-Transfer">Bank-Transfer</option>
                                                <option value="Cash">Cash</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="paymenttype-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Payment Period</label><label style="color: red; font-size:16px;">*</label>
                                            <select class="select2 form-control" name="PaymentPeriod" id="PaymentPeriod" onchange="paymentPeriodFn()">
                                                
                                                <option value="Monthly">Monthly</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="paymentperiod-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Bank</label>
                                            <select class="select2 form-control" name="Bank" id="Bank" onchange="bankNameFn()">
                                                @foreach ($banks as $banks)
                                                <option value="{{$banks->id}}">{{$banks->BankName}}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="bankname-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Bank Account</label>
                                            <input type="text" name="BankAccountNumber" id="BankAccountNumber" class="form-control" placeholder="Bank account number" onkeypress="return ValidateNum(event);" onkeyup="bankAccNumFn()"/>
                                            <span class="text-danger">
                                                <strong id="bankaccnumber-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Provident Fund Account</label>
                                            <input type="text" name="ProvidentFundAccount" id="ProvidentFundAccount" class="form-control" placeholder="Provident fund account" onkeypress="return ValidateNum(event);" onkeyup="providentFundAccFn()"/>
                                            <span class="text-danger">
                                                <strong id="providentfundacc-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Pension Number</label>
                                            <input type="text" name="PensionNumber" id="PensionNumber" class="form-control" placeholder="Pension number" onkeypress="return ValidateNum(event);" onkeyup="pensionNumFn()"/>
                                            <span class="text-danger">
                                                <strong id="pensionnumber-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-1">
                                            <label style="font-size: 14px;">Memo</label>
                                            <textarea type="text" placeholder="Write memo here..." class="form-control" rows="2" name="PayrollMemo" id="PayrollMemo" onkeyup="payrollMemoFn()"></textarea>
                                            <span class="text-danger">
                                                <strong id="payrollmemo-error" class="payroll-class"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                       
                            <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12">
                                <fieldset class="fset">
                                    <legend>Salary Information</legend>
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-1">
                                            <label style="font-size: 14px;">Use Negotiable Salary</label><label style="color: red; font-size:16px;">*</label>
                                            <select class="select2 form-control" name="UseCustomizedSalary" id="UseCustomizedSalary" onchange="customizeSalaryFn()">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="customizesalary-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-1" id="salarycontainer">
                                            <label style="font-size: 14px;">Salary</label><label style="color: red; font-size:16px;">*</label>
                                            <select class="select2 form-control" name="Salary" id="Salary">
                                                @foreach ($salary as $salary)
                                                    <option value="{{$salary->id}}">{{$salary->SalaryName}}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="salary-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="row" id="salarydynamictable" style="display: none;">
                                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mt-1">
                                                    <table id="earningDynamicTable" class="rtable" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="7" style="width:3%;font-size: 14px;text-align:center;">Earnings</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="width:3%;font-size: 13px;">#</th>
                                                                <th style="width:25%;font-size: 13px;">Salary Component Name</th>
                                                                <th style="width:16%;font-size: 13px;">Taxable</th>
                                                                <th style="width:16%;font-size: 13px;">Non-Taxable</th>
                                                                <th style="width:16%;font-size: 13px;">Total</th>
                                                                <th style="width:17%;font-size: 13px;">Remark</th>
                                                                <th style="width:5%;font-size: 13px;"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="2" style="background-color: #FFFFFF;border:none;padding:0px;">
                                                                    <button type="button" name="addearningbtn" id="addearningbtn" class="btn btn-success btn-sm" style="float:left;"><i class="fa fa-plus" aria-hidden="true"></i>  Add New</button>
                                                                    <label style="font-size: 13px;text-align:right;float:right;">Total</label>
                                                                </th>
                                                                <th style="text-align: left;">
                                                                    <label id="totaltaxable" style="font-size:14px;font-weight:bold"></label>
                                                                </th>
                                                                <th style="text-align: left;">
                                                                    <label id="totalnontaxable" style="font-size:14px;font-weight:bold"></label>
                                                                </th>
                                                                <th style="text-align: left;">
                                                                    <label id="totalearning" style="font-size:14px;font-weight:bold"></label>
                                                                </th>
                                                                <th colspan="2"></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mt-1">
                                                    <table id="deductionDynamicTable" class="rtable" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="5" style="width:3%;font-size: 14px;text-align:center;">Deductions</th>
                                                            </tr>
                                                            <tr>
                                                                <th style="width:3%;font-size: 13px;">#</th>
                                                                <th style="width:31%;font-size: 13px;">Salary Component Name</th>
                                                                <th style="width:30%;font-size: 13px;">Amount</th>
                                                                <th style="width:31%;font-size: 13px;">Remark</th>
                                                                <th style="width:5%;font-size: 13px;"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="2" style="background-color: #FFFFFF;border:none;padding:0px;">
                                                                    <button type="button" name="adddeductionbtn" id="adddeductionbtn" class="btn btn-success btn-sm" style="float:left;"><i class="fa fa-plus" aria-hidden="true"></i>  Add New</button>
                                                                    <label style="font-size: 13px;text-align:right;float:right;">Total</label>
                                                                </th>
                                                                <th style="text-align: left;">
                                                                    <label id="totaldeduction" style="font-size:14px;font-weight:bold"></label>
                                                                </th>
                                                                <th colspan="2"></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mt-3"></div>
                                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mt-3">
                                                    <table id="summaryTable" class="rtable" style="width:100%;text-align: center">
                                                        <thead>
                                                            <tr>
                                                                <th colspan="2" style="text-align: center">Summary</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody style="font-size: 14px;">
                                                            <tr>
                                                                <td style="width: 50%" id="companypensiontitle">Company Pension</td>
                                                                <td style="width: 50%" id="companypensiondiv">
                                                                    <div class="input-group">
                                                                        <label id="summcompanypension" class="summfig" style="font-size: 14px;font-weight:bold;width:95%;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);"></label>
                                                                        <input type="hidden" class="form-control mainforminp" name="summcompanypensionInp" id="summcompanypensionInp" readonly/>
                                                                        <i id="companypensioninfo" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                                                    </div>  
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" style="text-align: center">-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Taxable Earning</td>
                                                                <td>
                                                                    <label id="summtaxableearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                    <input type="hidden" class="form-control mainforminp" name="summtaxableearningInp" id="summtaxableearningInp" readonly/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Non-Taxable Earning</td>
                                                                <td>
                                                                    <label id="summnontaxableearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                    <input type="hidden" class="form-control mainforminp" name="summnontaxableearningInp" id="summnontaxableearningInp" readonly/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Total Earning</td>
                                                                <td>
                                                                    <label id="summtotalearning" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                    <input type="hidden" class="form-control mainforminp" name="summtotalearningInp" id="summtotalearningInp" readonly/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Total Deduction</td>
                                                                <td>
                                                                    <label id="summtotaldeduction" class="summfig" style="font-size: 14px;font-weight:bold"></label>
                                                                    <input type="hidden" class="form-control mainforminp" name="summtotaldeductionInp" id="summtotaldeductionInp" readonly/>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Net Pay</td>
                                                                <td id="netpaydiv">
                                                                    <div class="input-group">
                                                                        <label id="summnetpay" class="summfig" style="font-size: 14px;font-weight:bold;width:95%;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);"></label>
                                                                        <input type="hidden" class="form-control mainforminp" name="summnetpayInp" id="summnetpayInp" readonly/>
                                                                        <i id="netpayinfo" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 mt-3"></div>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: none;">
                            <select class="select2 form-control" name="earningSalaryTypeDefault" id="earningSalaryTypeDefault">
                                <option selected disabled value=""></option>
                                @foreach ($earningsalary as $earningsalary)
                                    <option data-nontaxable="{{ $earningsalary->NonTaxableAmount }}" data-text="{{ $earningsalary->SalaryTypeName }}" value="{{ $earningsalary->id }}">{{ $earningsalary->SalaryTypeName}}</option>
                                @endforeach
                            </select> 
                            <select class="select2 form-control" name="deductionSalaryTypeDefault" id="deductionSalaryTypeDefault">
                                <option selected disabled value=""></option>
                                @foreach ($deductionsalary as $deductionsalary)
                                    <option data-text="{{ $deductionsalary->SalaryTypeName }}" value="{{ $deductionsalary->id }}">{{ $deductionsalary->SalaryTypeName}}</option>
                                @endforeach
                            </select> 
                            <input type="hidden" class="form-control" name="EmployeePension" id="EmployeePension" readonly/>
                            <input type="hidden" class="form-control" name="CompanyPension" id="CompanyPension" readonly/>
                            <input type="hidden" class="form-control" name="MinimumPensionAmount" id="MinimumPensionAmount" value="0"/>
                            <input type="hidden" id="payrollEmpId" name="payrollEmpId" class="form-control" readonly="true">
                            <input type="hidden" id="payrollSalaryId" name="payrollSalaryId" class="form-control" readonly="true">
                            <input type="hidden" id="payrollOperationType" name="payrollOperationType" class="form-control" readonly="true">
                        </div>
                        <button id="savebuttonpayrollsett" type="button" class="btn btn-info">Save</button>
                        <button id="closebuttonpayrollsett" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End payroll setting modal -->
@endsection

@section('scripts')
    <script type="text/javascript">
        var errorcolor="#ffcccc";
        var currdate=$('#currentdateval').val();
        $(function () {
            cardSection = $('#page-block');
        });

        var j=0;
        var i=0;
        var m=0;
        var anualleaveid=1;
        var ctable = "";

        var j=0;
        var i=0;
        var m=0;

        var je=1;
        var ie=1;
        var me=1;

        var jd=2;
        var id=2;
        var md=2;

        var taxRanges = [];

        $(document).ready( function () {
            $('#HiredDate').daterangepicker({ 
                singleDatePicker: true,
                showDropdowns: true,
                autoApply:true,
                maxDate:currdate,
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });

            $('#Dob').daterangepicker({ 
                singleDatePicker: true,
                showDropdowns: true,
                autoApply:true,
                maxDate:currdate,
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });
            
            $('#SignDate').daterangepicker({ 
                singleDatePicker: true,
                showDropdowns: true,
                autoApply:true,
                maxDate:currdate,
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });

            $('#emp_tbl').hide();
            $('#filter_div').hide();
            
            ctable = $('#laravel-datatable-crud').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [[ 0, "desc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                scrollY:'60vh',
                scrollX: true,
                scrollCollapse: true,
                "dom": "<'row'<'col-sm-12 col-md-2'f><'col-sm-12 col-md-7 left-dom'><'col-sm-12 col-md-3 custom-buttons'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4 d-flex justify-content-center'i><'col-sm-12 col-md-4 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/emplist',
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
                },
                columns: [
                    { data: 'id', name: 'id', 'visible': false},
                    { data:'DT_RowIndex',width:'3%'},
                    {
                        data: 'ActualPicture',
                        "render": function( data, type, row, meta) {
                            if(data != null || row.BiometricPicture != null){
                                return data != null ? '<div style="text-align:left;margin-left:-2%;width:70px;height:82px;"><img src="../../../storage/uploads/HrEmployee/'+data+'" alt="-" width="80px" height="80px"></div>'
                                : '<div style="text-align:left;margin-left:-2%;width:70px;height:82px;"><img src="../../../storage/uploads/BioEmployee/'+row.BiometricPicture+'" alt="-" width="80px" height="80px"></div>';
                            } 
                            if(data == null && row.BiometricPicture == null){
                                if(row.Gender=="Male"){
                                    return '<div style="text-align:left;margin-left:-2%;width:70px;height:82px;"><img src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" width="80px" height="80px"></div>';
                                }
                                if(row.Gender=="Female"){
                                    return '<div style="text-align:left;margin-left:-2%;width:70px;height:82px;"><img src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" width="80px" height="80px"></div>';
                                }   
                            }
                            
                        },
                        width:'5%'
                    },
                    { data: 'EmployeeID', name: 'EmployeeID',width:'9%'},
                    { data: 'name', name: 'name',width:'16%'},
                    { data: 'Gender', name: 'Gender', width:'7%'},
                    { data: 'BranchName', name: 'BranchName',width:'10%'},
                    { data: 'DepartmentName', name: 'DepartmentName',width:'10%'},
                    { data: 'PositionName', name: 'PositionName',width:'10%'},
                    { data: 'SalaryName', name: 'SalaryName',width:'9%'},
                    { data: 'EmploymentTypeName', name: 'EmploymentTypeName',width:'9%'},
                    { data: 'Status', name: 'Status',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Active"){
                                return '<span class="badge bg-success bg-glow">'+data+'</span>';
                            }
                            else{
                                return '<span class="badge bg-danger bg-glow">'+data+'</span>';
                            }
                        },
                        width:'8%'},
                    { data: 'action', name: 'action',width:'4%'}
                ],
                "initComplete": function () {
                    $('.custom-buttons').html(`
                       @can('Employee-Add')
                            <button type="button" class="btn btn-gradient-info btn-sm addemployees" id="addemployees">Add</button>
                        @endcan 
                    `);
                },
                drawCallback: function () { 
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
                    $('#emp_tbl').show();
                    $('#filter_div').show();
                },
            });

            //Toggle fullscreen
            $("#guarantorPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('guarantorPanel');
            });

            $("#emergencyguarantormax").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('emergencyguarantormax');
            });

            $("#panel-fullscreen").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('panel-fullscreen');
            });

            $("#workExpPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('workExpPanel');
            });

            $("#awardDocumentPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('awardDocumentPanel');
            });

            $("#trainingDocumentPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('trainingDocumentPanel');
            });

            $("#recDocumentPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('recDocumentPanel');
            });

            $("#otherDocumentPanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('otherDocumentPanel');
            });

            $("#documantationpanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('documantationpanel');
            });

            $("#signedconpanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('signedconpanel');
            });

            $("#contractinfopanel").click(function (e) {
                e.preventDefault();
                
                var $this = $(this);
            
                if ($this.children('i').hasClass('fa fa-expand'))
                {
                    $this.children('i').removeClass('fa fa-expand');
                    $this.children('i').addClass('fa fa-compress');
                }
                else if ($this.children('i').hasClass('fa fa-compress'))
                {
                    $this.children('i').removeClass('fa fa-compress');
                    $this.children('i').addClass('fa fa-expand');
                }
                $(this).closest('.panel').toggleClass('contractinfopanel');
            });
            getRangeData();
            hierarchyFn();
        });

        $('#BranchFilter').change(function(){
            var selected = $('#BranchFilter option:selected');
            var search = [];

            // Collect selected option values
            $.each(selected, function() {
                search.push($(this).val());
            });

            if (search.length === 0) {
                // No option selected: force DataTable to return no data
                ctable.column(6).search('^$', true, false).draw(); // Match an impossible pattern
            } else {
                // Options selected: build regex for filtering
                var searchRegex = search.join('|'); // OR-separated values for regex
                ctable.column(6).search(searchRegex, true, false).draw();
            }
        });

        $('#DepartmentFilter').change(function(){
            var selected = $('#DepartmentFilter option:selected');
            var search = [];

            // Collect selected option values
            $.each(selected, function() {
                search.push($(this).val());
            });

            if (search.length === 0) {
                // No option selected: force DataTable to return no data
                ctable.column(7).search('^$', true, false).draw(); // Match an impossible pattern
            } else {
                // Options selected: build regex for filtering
                var searchRegex = search.join('|'); // OR-separated values for regex
                ctable.column(7).search(searchRegex, true, false).draw();
            }
        });

        function getRangeData(){
            $.ajax({ 
                url: '/getTaxRange',
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    $.each(data.taxrangelist, function(index, value) {
                        taxRanges.push({
                            min: parseFloat(value.MinAmount),
                            max: isNaN(parseFloat(value.MaxAmount)) ? Infinity : parseFloat(value.MaxAmount),
                            tax: parseFloat(value.TaxRate),
                            deduction: parseFloat(value.Deduction),
                        });
                    });
                }
            });
        }

        function hierarchyFn(){
            var alldepdata=[];
            var alldep=[];
            var alldepd=[];
            var empname="";
            var pids="";
            var myObject="";
            var pic="";
            var empId="";
            var statuscolor = "";
            $.get("/showemployeelist", function(data) {
                google.charts.load('current', {packages:["orgchart"]});
                google.charts.setOnLoadCallback(drawChart);

                function drawChart() {
                    var chdata = new google.visualization.DataTable();
                    chdata.addColumn('string', 'Name');
                    chdata.addColumn('string', 'Manager');
                    chdata.addColumn('string', 'ToolTip');

                    $.each(data.list, function(key, value) {

                        if(value.ActualPicture != null || value.BiometricPicture != null){
                            pic =  value.ActualPicture != null ? '../../../storage/uploads/HrEmployee/'+value.ActualPicture
                            : './../../storage/uploads/BioEmployee/'+value.BiometricPicture;
                        } 
                        if(value.ActualPicture == null && value.BiometricPicture == null){
                            pic = value.Gender == "Male" ? '../../../storage/uploads/HrEmployee/dummypic.jpg' : '../../../storage/uploads/HrEmployee/dummypic.jpg';
                        }

                        statuscolor = value.Status == "Active" ? "#28c76f" : "#ea5455";

                        empname = value.id ==1 ? "Root" : value.name;
                        pids = value.employees_id==1 ? '' : String(value.employees_id);
                        empId = String(value.id); // Ensure it's a string

                        var rowdata = `<div style="
                                            width: 140px;
                                            height: 150px;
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
                                            box-sizing: border-box;
                                            overflow: visible;">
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
                                                    <a class="dropdown-item empInfo" onclick="empInfoFn(${value.id})" data-id="empInfo${value.id}" id="empInfo${value.id}" title="Open employee information page">
                                                        <span><i class="fas fa-info-circle"></i> Info</span>  
                                                    </a>
                                                    @can("Employee-Edit")<a class="dropdown-item empEdit" onclick="empEditFn(${value.id})" data-id="empedit${value.id}" id="empedit${value.id}" title="Open employee edit page">
                                                        <span><i class="fas fa-edit"></i> Edit</span>  
                                                    </a>@endcan
                                                    @can("Employee-Delete")<a class="dropdown-item empDelete" onclick="empDeleteFn(${value.id})" data-id="empdelete${value.id}" id="empdelete${value.id}" title="Open employee delete confirmation">
                                                        <span><i class="fas fa-times-circle"></i> Delete</span>  
                                                    </a>@endcan
                                                    @can("Leave-Allocation-View")<a class="dropdown-item leaveAlloc" onclick="leaveAllocFn(${value.id})" data-id="leavealloc${value.id}" id="leavealloc${value.id}" title="Open leave allocation form">
                                                        <span><i class="fas fa-tasks"></i> Manage Leave Allocation</span>  
                                                    </a>@endcan
                                                     @can("Manage-Payroll-Setting")<a class="dropdown-item payrollSetting" onclick="payrollSettingFn(${value.id})" data-id="payrollsetting${value.id}" id="payrollsetting${value.id}" title="Open payroll setting form">
                                                        <span><i class="fas fa-file-invoice"></i> Payroll Setting</span>  
                                                    </a>@endcan
                                                </div>
                                            </div>

                                            <img src="${pic}" style="
                                                width: 55px;
                                                height: 55px;
                                                border-radius: 50%;
                                                object-fit: cover;"> 
                                            <strong style="font-size:11px;">${empname}</strong>
                                            <span style="font-size:10px;">${value.PositionName}</span>
                                        </div>`;

                        chdata.addRow([
                            {v: empId, f: rowdata},pids,''
                        ]);
                    });

                    var chart = new google.visualization.OrgChart(document.getElementById('emp_tree'));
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
            pdf.save('employee_structure.pdf');
        }

        $('body').on('click', '#addemployees', function() {
            $('#Position').empty();
            $('#Branch').val(null).trigger('change').select2
            ({
                placeholder: "Select Branch here",
            });
            $('#Department').val(null).select2
            ({
                placeholder: "Select Department here",
            });
            $('#Position').val(null).select2
            ({
                placeholder: "Select Position here",
            });
            $('#Salary').val(null).select2
            ({
                placeholder: "Select Salary here",
            });
            $('#Shift').val(null).trigger('change').select2
            ({
                placeholder: "Select Shift here",
            });
            $('#SupervisorOrImmedaiteManager').val(null).trigger('change').select2
            ({
                placeholder: "Select Supervisor/ immedaite manager here",
            });
            $('#EmploymentType').val(null).trigger('change').select2
            ({
                placeholder: "Select Employment type here",
                minimumResultsForSearch: -1
            });
            $('#AccessStatus').val(null).trigger('change').select2
            ({
                placeholder: "Select Access status here",
                minimumResultsForSearch: -1
            });
            $('#AccessRole').val(null).trigger('change').select2
            ({
                placeholder: "Select Access role here",
                minimumResultsForSearch: -1
            });
            $('#EnableAttendance').val(null).trigger('change').select2
            ({
                placeholder: "Select Enable attendance option here",
                minimumResultsForSearch: -1
            });
            $('#EnableHoliday').val(null).trigger('change').select2
            ({
                placeholder: "Select Enable holiday option here",
                minimumResultsForSearch: -1
            });
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#subcity-dd').empty();
            // var subdef = '<option selected value=13>-</option>';
            // $('#subcity-dd').append(subdef);

            $('#gender').select2({
                placeholder: "Select Gender here",
                minimumResultsForSearch: -1
            });

            $('#title').select2({
                placeholder: "Select title here",
                minimumResultsForSearch: -1
            });
            $('#nationality').select2
            ({
                placeholder: "Select Nationality here",
            });
            $('#country-dd').select2({
                minimumResultsForSearch: -1
            });
            $('#city-dd').select2
            ({
                placeholder: "Select city here",
            });
            $('#subcity-dd').select2
            ({
                placeholder: "Select subcity here",
            });
            $('#Woreda').select2
            ({
                placeholder: "Select Woreda here",
            });
            $('#MartialStatus').select2
            ({
                placeholder: "Select Martial status here",
                minimumResultsForSearch: -1
            });
            
            $('#status').val("Active");
            $('#UseCustomizedSalary').val("0");
            $('#recId').val("");
            $('#faceidencoded').val("");
            $('#personuuid').val("");
            $('#operationtypes').val("1");
            $("#modaltitle").html("Add Employee");
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').text('Save & New');
            $('#savenewbutton').prop("disabled",false);
            $('#savebutton').show();
            $('#savenewbutton').hide();
            $('#role_data_div').hide();

            $('#imagePreview').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
            $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
            $('#resumeIframe').attr("src","");
            $('#workexpIframe').attr("src","");
            $('#awardIframe').attr("src","");
            $('#trainingIframe').attr("src","");
            $('#recIframe').attr("src","");
            $('#otherIframe').attr("src","");
            $('.faceidcls').hide();
            $('.bankprop').hide();
            $('.btngrps').hide();
            $('.signbtngrps').hide();
            $('.panel-default').hide();
            $('.imageclosecls').hide();
            $('#salarycontainer').show();
            $(".salaryprop").prop("readonly",true);
            $("#OtherEarning").prop("readonly",false);
            $("#Loan").prop("readonly",false);
            $("#CostSharingDeduction").prop("readonly",false);
            $("#OtherDeduction").prop("readonly",false);
            //flatpickr('#RenewDate', { dateFormat: 'Y-m-d',clickOpens:false});
            //flatpickr('#HiredDate', { dateFormat: 'Y-m-d',monthSelectorType:"dropdown",yearSelectorType: 'static'});
            $('#HiredDate').daterangepicker({ 
                singleDatePicker: true,
                showDropdowns: true,
                autoApply:true,
                maxDate:currdate,
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });
            m=0;
            $('#fingerprintdiv').hide();
            $('#syncbutton').hide();
            
            $('#dynamicTable > tbody').empty();
            retLeaveType();
            tabMgtFn();
            $('#HiredDate').val("");
            $('#Dob').val("");
            $("#inlineForm").modal('show');
        });

        function tabMgtFn(){
            $(".formnav").removeClass("active");
            $(".formsidetab").removeClass("active");
            
            $("#General-tab").removeClass("active");
            $("#generalinformationview").addClass("active");

            $(".formsideview").removeClass("active");
            $(".formtab").removeClass("active");

            $("#hr-view").removeClass("active");
            $("#wellness-view").removeClass("active");
            $("#medical-view").removeClass("active");

            $("#v-general-tab").addClass("active");
            $("#v-general-view").addClass("active");

            $("#AccessSetting-tab").addClass("active");
            $("#accessSetting").addClass("active");

            $("#address-tab").addClass("active");
            $("#adress-view").addClass("active");

            $("#AttendanceSetting-tab").addClass("active");
            $("#attendanceSetting").addClass("active");

            $("#wellness-skill-tab").addClass("active");
            $("#wellness-skill-view").addClass("active");

            $("#medical-skill-tab").addClass("active");
            $("#medical-skill-view").addClass("active");
        }

        function salarytypefn(){
            $.get("/salarytypelistdata" , function(data) {
                $.each(data.salarylists, function(key, value) {
                    ++m;
                    if(parseInt(m)<=9){
                        m="0"+m;
                    }
                    $("#dynamicTable > tbody").append('<tr id="rowind'+m+'"><td style="font-weight:bold;width:3%;text-align:center;">'+m+'</td>'+
                        '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                        '<td style="width:14%;"><input type="text" name="rowsal['+m+'][SalaryTypeName]" id="SalaryTypeName'+m+'" class="SalaryTypeName form-control" readonly value="'+value.SalaryTypeName+'"/></td>'+
                        '<td style="width:16%;"><input type="text" name="rowsal['+m+'][SalaryTypeDescription]" id="SalaryTypeDescription'+m+'" class="SalaryTypeDescription form-control" readonly value="'+value.Descriptions+'" placeholder="Leave type descrioption"/></td>'+
                        '<td style="width:13%;"><input type="text" name="rowsal['+m+'][SalaryType]" id="SalaryType'+m+'" class="SalaryType form-control" readonly value="'+value.SalaryType+'"/></td>'+
                        '<td style="width:14%;"><input type="text" name="rowsal['+m+'][EarningAmount]" id="EarningAmount'+m+'" class="EarningAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="earningamntFn(this)" readonly placeholder="Earning Amount"/></td>'+
                        '<td style="width:14%;"><input type="text" name="rowsal['+m+'][DeductionAmount]" id="DeductionAmount'+m+'" class="DeductionAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="deductionamntFn(this)" readonly placeholder="Deduction Amount"/></td>'+
                        '<td style="width:16%;"><input type="text" name="rowsal['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Write remark here..."/></td>'+
                        '<td style="width:10%;"><select id="Status'+m+'" class="select2 form-control form-control Status" name="rowsal['+m+'][Status]" onchange="statusvalfn(this)"></select></td>'+
                        '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][salarytype_id]" id="salarytype_id'+m+'" class="salarytype_id form-control" readonly="true" style="font-weight:bold;" value="'+value.id+'"/></td></tr>'
                    );
                    if(value.SalaryType=="Earnings"){
                        $('#EarningAmount'+m).prop("readonly",false);
                        $('#DeductionAmount'+m).prop("readonly",true);
                        $('#DeductionAmount'+m).val("0");
                    }
                    else if(value.SalaryType=="Deductions"){
                        $('#EarningAmount'+m).prop("readonly",true);
                        $('#EarningAmount'+m).val("0");
                        $('#DeductionAmount'+m).prop("readonly",false);
                    }
                    var statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
                    $('#Status'+m).append(statusopt);
                    $('#Status'+m).select2
                    ({
                        placeholder: "Select Status here",
                        minimumResultsForSearch: -1
                    });
                });
            });
        }

        $('#Register').submit(function(e) {
            e.preventDefault();
            var fname="";
            let formData = new FormData(this);
            var optype = $("#operationtypes").val();
            $.ajax({
                url: "{{ url('saveHrEmployee') }}",
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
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
                        if (data.errors.name) {
                            $('#firstname-error').html(data.errors.name[0]);
                            $('#middlename-error').html(data.errors.name[0]);
                            $('#lastname-error').html(data.errors.name[0]);
                        }
                        if (data.errors.FirstName) {
                            $('#firstname-error').html(data.errors.FirstName[0]);
                        }
                        if (data.errors.MiddleName) {
                            $('#middlename-error').html(data.errors.MiddleName[0]);
                        }
                        if (data.errors.LastName) {
                            $('#lastname-error').html(data.errors.LastName[0]);
                        }
                        if (data.errors.Branch) {
                            $('#branch-error').html(data.errors.Branch[0]);
                        }
                        if (data.errors.Department) {
                            $('#department-error').html(data.errors.Department[0]);
                        }
                        if (data.errors.Position) {
                            $('#position-error').html(data.errors.Position[0]);
                        }
                        if (data.errors.Shift) {
                            $('#shift-error').html(data.errors.Shift[0]);
                        }
                        if (data.errors.SupervisorOrImmedaiteManager) {
                            $('#supervisor-error').html(data.errors.SupervisorOrImmedaiteManager[0]);
                        }
                        if (data.errors.EmploymentType) {
                            $('#employmenttype-error').html(data.errors.EmploymentType[0]);
                        }
                        if (data.errors.HiredDate) {
                            $('#hireddate-error').html(data.errors.HiredDate[0]);
                        }
                        if (data.errors.Description) {
                            $('#memo-error').html(data.errors.Description[0]);
                        }
                        if (data.errors.status) {
                            $('#status-error').html(data.errors.status[0]);
                        }

                        //----contract validation------
                        if (data.errors.SignDate) {
                            var text=data.errors.SignDate[0];
                            text = text.replace("2", "contract");
                            $('#signdate-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Contract-tab").addClass("active");
							$("#contractsetting").addClass("active");
                        }
                        if (data.errors.RenewDate) {
                            var text=data.errors.RenewDate[0];
                            text = text.replace("2", "contract");
                            $('#renewdate-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Contract-tab").addClass("active");
							$("#contractsetting").addClass("active");
                        }
                        if (data.errors.ContractDuration) {
                            var text=data.errors.ContractDuration[0];
                            text = text.replace("2", "contract");
                            $('#contractdur-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Contract-tab").addClass("active");
							$("#contractsetting").addClass("active");
                        }
                        if (data.errors.SignedDocFileName) {
                            var text=data.errors.SignedDocFileName[0];
                            text = text.replace("signed doc file name", "signed contract document");
                            $('#signeddoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Contract-tab").addClass("active");
							$("#contractsetting").addClass("active");
                        }
                        if (data.errors.signedContract) {
                            var text=data.errors.signedContract[0];
                            text = text.replace("signed doc file name", "signed contract document");
                            $('#signeddoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Contract-tab").addClass("active");
							$("#contractsetting").addClass("active");
                        }

                        //----documentation validation------
                        if (data.errors.ResumeFileName) {
                            var text=data.errors.ResumeFileName[0];
                            text = text.replace("resume file name", "resume or cv document");
                            $('#resumedoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.resumeFile) {
                            var text=data.errors.resumeFile[0];
                            text = text.replace("resume file", "resume or cv document");
                            $('#resumedoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.WorkexpFileName) {
                            var text=data.errors.WorkexpFileName[0];
                            text = text.replace("work exp file name", "work experience document");
                            $('#workexp-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.workExpFile) {
                            var text=data.errors.workExpFile[0];
                            text = text.replace("work exp file", "work experience document");
                            $('#workexp-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.awardFileName) {
                            var text=data.errors.awardFileName[0];
                            text = text.replace("award file name", "award document");
                            $('#award-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.awardFile) {
                            var text=data.errors.awardFile[0];
                            text = text.replace("award file", "award document");
                            $('#award-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.trainingFileName) {
                            var text=data.errors.trainingFileName[0];
                            text = text.replace("training file name", "training or certificate document");
                            $('#training-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.trainingFile) {
                            var text=data.errors.trainingFile[0];
                            text = text.replace("training file", "training or certificate document");
                            $('#training-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.recFileName) {
                            var text=data.errors.recFileName[0];
                            text = text.replace("rec file name", "recommendation document");
                            $('#rec-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.recFile) {
                            var text=data.errors.recFile[0];
                            text = text.replace("rec file", "recommendation document");
                            $('#rec-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.otherFileName) {
                            var text=data.errors.otherFile[0];
                            text = text.replace("other file name", "other document");
                            $('#otherdoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        if (data.errors.otherFile) {
                            var text=data.errors.otherFile[0];
                            text = text.replace("other file", "other document");
                            $('#otherdoc-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Documentation-tab").addClass("active");
							$("#documentation").addClass("active");
                        }
                        
                        //----biometric validation------
                        if (data.errors.PIN) {
                            var text=data.errors.PIN[0];
                            text = text.replace("p i n", "personal identification number");
                            $('#pin-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Biometric-tab").addClass("active");
							$("#biometricinformation").addClass("active");
                        } 
                        if (data.errors.CardNumber) {
                            $('#cardnum-error').html(data.errors.CardNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Biometric-tab").addClass("active");
							$("#biometricinformation").addClass("active");
                        } 
                        if (data.errors.EnrollDevice) {
                            $('#enroll-error').html(data.errors.EnrollDevice[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Biometric-tab").addClass("active");
							$("#biometricinformation").addClass("active");
                        } 

                        //----emergency validation------
                        if (data.errors.EmergencyName) {
                            $('#emergencyname-error').html(data.errors.EmergencyName[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Emergency-tab").addClass("active");
							$("#emergencycontact").addClass("active");
                        } 
                        if (data.errors.EmergencyPhone) {
                            $('#emergencyphone-error').html(data.errors.EmergencyPhone[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Emergency-tab").addClass("active");
							$("#emergencycontact").addClass("active");
                        }
                        if (data.errors.GuarantorName) {
                            $('#guarantorname-error').html(data.errors.GuarantorName[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Emergency-tab").addClass("active");
							$("#emergencycontact").addClass("active");
                        }
                        if (data.errors.GuarantorPhone) {
                            $('#guarantorphone-error').html(data.errors.GuarantorPhone[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Emergency-tab").addClass("active");
							$("#emergencycontact").addClass("active");
                        }

                        //----attendance validation------
                        if (data.errors.EnableAttendance) {
                            $('#enableatt-error').html(data.errors.EnableAttendance[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#AttendanceSetting-tab").addClass("active");
							$("#attendanceSetting").addClass("active");
                        }
                        if (data.errors.EnableHoliday) {
                            $('#enableholiday-error').html(data.errors.EnableHoliday[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#AttendanceSetting-tab").addClass("active");
							$("#attendanceSetting").addClass("active");
                        }

                        //----attendance validation------
                        if (data.errors.AccessStatus) {
                            $('#accstatus-error').html(data.errors.AccessStatus[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#AccessSetting-tab").addClass("active");
							$("#accessSetting").addClass("active");
                        }
                        if (data.errors.AccessRole) {
                            $('#accrole-error').html(data.errors.AccessRole[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#AccessSetting-tab").addClass("active");
							$("#accessSetting").addClass("active");
                        }

                        //----personal validation------
                        if (data.errors.gender) {
                            $('#gender-error').html(data.errors.gender[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.Dob) {
                            var text=data.errors.Dob[0];
                            text = text.replace("dob", "date of birth");
                            $('#dob-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.Tin) {
                            var text=data.errors.Tin[0];
                            text = text.replace("tin", "taxpayer identification number");
                            $('#TinNumber-error').html(text);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.nationality) {
                            $('#nationality-error').html(data.errors.nationality[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.MartialStatus) {
                            $('#martialstatus-error').html(data.errors.MartialStatus[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.country) {
                            $('#country-error').html(data.errors.country[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.city) {
                            $('#city-error').html(data.errors.city[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.subcity) {
                            $('#subcity-error').html(data.errors.subcity[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.Woreda) {
                            $('#Woreda-error').html(data.errors.Woreda[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.MobileNumber) {
                            $('#Mobilenumber-error').html(data.errors.MobileNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.OfficePhoneNumber) {
                            $('#Phonenumber-error').html(data.errors.OfficePhoneNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.Email) {
                            $('#Email-error').html(data.errors.Email[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.PassportNumber) {
                            $('#Passport-error').html(data.errors.PassportNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.ResidanceIdNumber) {
                            $('#Residenceid-error').html(data.errors.ResidanceIdNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.NationalIdNumber) {
                            $('#nationalid-error').html(data.errors.NationalIdNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.DrivingLicenseNumber) {
                            $('#drivinglicence-error').html(data.errors.DrivingLicenseNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }
                        if (data.errors.Postcode) {
                            $('#postcode-error').html(data.errors.Postcode[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Personal-tab").addClass("active");
							$("#personalview").addClass("active");
                        }

                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }  
                        toastrMessage('error',"Please check your input","Error");
                    }
                    if(data.errorv3){
                        for(var k=1;k<=m;k++){
                            if(parseInt(k)<=9){
                                k="0"+k;
                            }
                            var earningamount=($('#EarningAmount'+k)).val();
                            var deductionamount=($('#DeductionAmount'+k)).val();

                            if(($('#EarningAmount'+k).val())!=undefined){
                                var earningamnt=$('#EarningAmount'+k).val();
                                if(isNaN(parseFloat(earningamnt))){
                                    $('#EarningAmount'+k).css("background", errorcolor);
                                }
                            }
                            if(($('#DeductionAmount'+k).val())!=undefined){
                                var deductionamnt=$('#DeductionAmount'+k).val();
                                if(isNaN(parseFloat(deductionamnt))){
                                    $('#DeductionAmount'+k).css("background", errorcolor);
                                }
                            }
                        }
                        $(".formnav").removeClass("active");
                        $(".formtab").removeClass("active");
                        $("#Payroll-tab").addClass("active");
                        $("#payrollsetting").addClass("active");

                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled",false);
                        }
                        toastrMessage('error',"Please insert valid data on highlighted fields!","Error");
                    }
                    else if(data.errflag){
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('error',"Immedaite Manager and Employee can not be the same","Error");
                    }
                    
                    else if(data.errorv2){
                        for(var k=1;k<=m;k++){
                            var useblance=($('#DependOnBalance'+k)).val();
                            var isallowed=($('#IsAllowed'+k)).val();
                            var leavebl=($('#LeaveBalance'+k)).val();
                            if(useblance==""||useblance==null||useblance===""){
                                $('#select2-DependOnBalance'+k+'-container').parent().css('background-color',errorcolor);
                            }
                            if(isallowed==""||isallowed==null||isallowed===""){
                                $('#select2-IsAllowed'+k+'-container').parent().css('background-color',errorcolor);
                            }
                            if(($('#LeaveBalance'+k).val())!=undefined){
                                var leavebal=$('#LeaveBalance'+k).val();
                                if(isNaN(parseFloat(leavebal)) && parseInt(useblance)==1){
                                    $('#LeaveBalance'+k).css("background", errorcolor);
                                }
                            }

                        }
                        $(".formnav").removeClass("active");
                        $(".formtab").removeClass("active");
                        $("#Leave-tab").addClass("active");
                        $("#leaveallocation").addClass("active");
                        
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled",false);
                        }
                        toastrMessage('error',"Please insert valid data on highlighted fields!","Error");
                    }
                    
                    else if (data.dberrors) {
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled",false);
                        }
                        toastrMessage('error',"Error found</br>Please contact the administrator","Error");
                    }
                    else if(data.success){
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        hierarchyFn();
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $.ajax({
                            url: '/getlatestEmp',
                            type: 'POST',
                            data:{
                                fname:$('#fullName').val()||"",
                            },
                            success: function(data) {
                                $.each(data.getlastemp, function(key, value) {
                                    var lastemp='<option value="'+value.id+'">'+value.name+'</option>';
                                    $('#SupervisorOrImmedaiteManager').append(lastemp);
                                });
                            }
                        });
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

        function retLeaveType(){
            $.get("/leavetypelist" , function(data) {
                $.each(data.leavetypedata, function(key, value) {
                    ++m;
                    $("#leavealloctbl > tbody").append('<tr id="rowind'+m+'"><td style="font-weight:bold;width:3%;text-align:center;">'+m+'</td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                        '<td style="width:15%;"><input type="text" name="row['+m+'][LeaveType]" id="LeaveType'+m+'" class="LeaveType form-control" readonly value="'+value.LeaveType+'"/></td>'+
                        '<td style="width:22%;"><input type="text" name="row['+m+'][LeaveDescription]" id="LeaveDescription'+m+'" class="LeaveDescription form-control" readonly value="'+value.Description+'" placeholder="Leave type descrioption"/></td>'+
                        '<td style="width:10%;"><input type="text" name="row['+m+'][LeaveBalance]" id="LeaveBalance'+m+'" class="LeaveBalance form-control" onkeypress="return ValidateNum(event);" readonly onkeyup="leaveBalanceFn(this)" placeholder="Leave balance"/></td>'+
                        '<td style="width:15%;"><select id="DependOnBalance'+m+'" class="select2 form-control DependOnBalance" name="row['+m+'][DependOnBalance]" onchange="useBalanceFn(this)"></select></td>'+
                        '<td style="width:15%;"><select id="IsAllowed'+m+'" class="select2 form-control IsAllowed" name="row['+m+'][IsAllowed]" onchange="isAllowedFn(this)"></select></td>'+
                        '<td style="width:20%;"><input type="text" name="row['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Write remark here..."/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][hr_leavetypes_id]" id="hr_leavetypes_id'+m+'" class="hr_leavetypes_id form-control" readonly="true" style="font-weight:bold;" value="'+value.id+'"/></td></tr>'
                    );
                    var isallowed = '<option selected value=""></option><option value="Allowed">Allow</option><option value="Not-Allowed">Not-Allow</option>';
                    $('#IsAllowed'+m).append(isallowed);
                    $('#IsAllowed'+m).select2
                    ({
                        placeholder: "Select value here",
                        minimumResultsForSearch: -1
                    });

                    var usebalance = '<option selected value=""></option><option value="1">Yes</option><option value="0">No</option>';
                    $('#DependOnBalance'+m).append(usebalance);
                    $('#DependOnBalance'+m).select2
                    ({
                        placeholder: "Select value here",
                        minimumResultsForSearch: -1
                    });
                    $('#select2-IsAllowed'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    $('#select2-DependOnBalance'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                });
            });
        }

        function empEditFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#recId").val(recordId);
            $('#leavealloctbl tbody').empty();
            $(".fingerprintval").val("");
            $(".fingerprintcls").html("");
            j=0;
            m=0;
            var defopt="";
            var actualpic="";
            var guarantorcondoc="";
            var biopic="";
            var resdoc="";
            var workexpdoc="";
            var awarddoc="";
            var trcerdoc="";
            var recdoc="";
            var otherdoc="";
            var signedcontract="";
            var defposition="";
            var positionopt = "";
            var salaryidval = "";
            var usecustomizedsal = "";
            var picdatabin=null;

            $.get("/showemployee"+'/'+recordId , function(data) {
                salaryidval=data.salaryid;
                usecustomizedsal=data.usenegsalary;
                picdatabin=data.picdata;
                defopt='<option selected value='+data.roleid+'>'+data.rolename+'</option>';

                $.each(data.employeedata, function(key, value) {
                    $('#fullName').val(value.name);
                    $('#FirstName').val(value.FirstName);
                    $('#MiddleName').val(value.MiddleName);
                    $('#LastName').val(value.LastName);
                    $('#Branch').select2('destroy');
                    $('#Branch').val(value.branches_id).select2();
                    $('#Department').select2('destroy');
                    $('#Department').val(value.departments_id).select2();
                    positionopt = $("#PositionCbx > option").clone();
                    defposition='<option selected value='+value.positions_id+'>'+value.PositionName+'</option>';
                    $('#Position').append(positionopt);
                    $("#Position option[title!='"+value.departments_id+"']").remove();
                    $("#Position option[value='"+value.positions_id+"']").remove();
                    $('#Position').append(defposition).select2();
                    
                    
                    $('#EmploymentType').select2('destroy');
                    $('#EmploymentType').val(value.employementtypes_id).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#SupervisorOrImmedaiteManager').select2('destroy');
                    $('#SupervisorOrImmedaiteManager').val(value.employees_id).select2();
                    $('#HiredDate').val(value.HiredDate);
                    $('#Description').val(value.GeneralMemo);
                    $('#status').select2('destroy');
                    $('#status').val(value.Status).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#gender').select2('destroy');
                    $('#gender').val(value.Gender).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#Dob').val(value.Dob);
                    $('#Tin').val(value.Tin);
                    $('#nationality').select2('destroy');
                    $('#nationality').val(value.Nationality).select2();
                    $('#MartialStatus').select2('destroy');
                    $('#MartialStatus').val(value.MartialStatus).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });

                    $('#country').select2('destroy');
                    $('#country').val(value.Country).select2();
                    $('#city-dd').select2('destroy');
                    $('#city-dd').val(value.cities_id).trigger('change').select2();
                    $('#subcity-dd').select2('destroy');
                    $('#subcity-dd').val(value.subcities_id).trigger('change').select2();
                    $('#Woreda').select2('destroy');
                    $('#Woreda').val(value.Woreda).trigger('change').select2();
                    $('#MobileNumber').val(value.MobileNumber);
                    $('#OfficePhoneNumber').val(value.OfficePhoneNumber);
                    $('#Email').val(value.Email);
                    $('#PassportNumber').val(value.PassportNumber);
                    $('#ResidanceIdNumber').val(value.ResidanceIdNumber);
                    $('#NationalIdNumber').val(value.NationalIdNumber);
                    $('#DrivingLicenseNumber').val(value.DrivingLicenseNumber);
                    $('#Postcode').val(value.Postcode);
                    $('#Address').val(value.Address);
                    $('#PersonalMemo').val(value.PersonalMemo);
                    $('#AccessStatus').select2('destroy');
                    $('#AccessStatus').val(value.AccessStatus).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#AccessRole').empty();
                    $('#AccessRole').append(defopt);
                    $('#AccessRole').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#AccessMemo').val(value.AccessMemo);
                    $('#EnableAttendance').select2('destroy');
                    $('#EnableAttendance').val(value.EnableAttendance).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#EnableHoliday').select2('destroy');
                    $('#EnableHoliday').val(value.EnableHoliday).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#AttendanceMemo').val(value.AttendanceMemo);
                    $('#EmergencyName').val(value.EmergencyName);
                    $('#EmergencyPhone').val(value.EmergencyPhone);
                    $('#EmergencyAddress').val(value.EmergencyAddress);
                    $('#EmergencyMemo').val(value.EmergencyMemo);
                    $('#GuarantorName').val(value.GuarantorName);
                    $('#GuarantorPhone').val(value.GuarantorPhone);
                    $('#GuarantorAddress').val(value.GuarantorAddress);
                    $('#PIN').val(value.PIN);
                    $('#CardNumber').val(value.CardNumber);
                    $('#EnrollDevice').select2('destroy');
                    $('#EnrollDevice').val(value.devices_id).select2();
                    $('#BiometricMemo').val(value.BiometricMemo);
                    $('#personuuid').val(value.PersonUUID);
                    $('#LeftThumbVal').val(value.LeftThumb);
                    $('#LeftIndexVal').val(value.LeftIndex);
                    $('#LeftMiddelVal').val(value.LeftMiddle);
                    $('#LeftRingVal').val(value.LeftRing);
                    $('#LeftPickyVal').val(value.LeftPinky);
                    $('#RightThumbVal').val(value.RightThumb);
                    $('#RightIndexVal').val(value.RightIndex);
                    $('#RightMiddleVal').val(value.RightMiddle);
                    $('#RightRingVal').val(value.RightRing);
                    $('#RightPickyVal').val(value.RightPinky);

                    var leftthumb = value.LeftThumb;
                    var leftind = value.LeftIndex;
                    var leftmiddle = value.LeftMiddle;
                    var leftring = value.LeftRing;
                    var leftpicky = value.LeftPinky;
                    var rightthumb = value.RightThumb;
                    var rightind = value.RightIndex;
                    var rightmiddle = value.RightMiddle;
                    var rightring = value.RightRing;
                    var rightpicky = value.RightPinky;

                    if(leftthumb===null||leftthumb===''||leftthumb==='NULL'||leftthumb===undefined){
                        $('#leftthumblbl').html('Non-Registered');
                        $("#leftthumblbl").css("color","#5e5873");
                        leftthumbval=0;
                    }
                    if(leftthumb!==null && leftthumb!=='' && leftthumb!=='NULL' && leftthumb!==undefined){
                        $('#leftthumblbl').html('Registered');
                        $("#leftthumblbl").css("color","#1CC88A");
                        leftthumbval=1;
                    }

                    if(leftind===null||leftind===''||leftind==='NULL'||leftind===undefined){
                        $('#leftindexlbl').html('Non-Registered');
                        $("#leftindexlbl").css("color","#5e5873");
                        leftindval=0;
                    }
                    if(leftind!==null && leftind!=='' && leftind!=='NULL' && leftind!==undefined){
                        $('#leftindexlbl').html('Registered');
                        $("#leftindexlbl").css("color","#1CC88A");
                        leftindval=1;
                    }

                    if(leftmiddle===null||leftmiddle===''||leftmiddle==='NULL'||leftmiddle===undefined){
                        $('#leftmiddlelbl').html('Non-Registered');
                        $("#leftmiddlelbl").css("color","#5e5873");
                        leftmiddleval=0;
                    }
                    if(leftmiddle!==null && leftmiddle!=='' && leftmiddle!=='NULL' && leftmiddle!==undefined){
                        $('#leftmiddlelbl').html('Registered');
                        $("#leftmiddlelbl").css("color","#1CC88A");
                        leftmiddleval=1;
                    }

                    if(leftring===null||leftring===''||leftring==='NULL'||leftring===undefined){
                        $('#leftringlbl').html('Non-Registered');
                        $("#leftringlbl").css("color","#5e5873");
                        leftringval=0;
                    }
                    if(leftring!==null && leftring!=='' && leftring!=='NULL' && leftring!==undefined){
                        $('#leftringlbl').html('Registered');
                        $("#leftringlbl").css("color","#1CC88A");
                        leftringval=1;
                    }

                    if(leftpicky===null||leftpicky===''||leftpicky==='NULL'||leftpicky===undefined){
                        $('#leftpinkylbl').html('Non-Registered');
                        $("#leftpinkylbl").css("color","#5e5873");
                        leftpickyval=0;
                    }
                    if(leftpicky!==null && leftpicky!=='' && leftpicky!=='NULL' && leftpicky!==undefined){
                        $('#leftpinkylbl').html('Registered');
                        $("#leftpinkylbl").css("color","#1CC88A");
                        leftpickyval=1;
                    }

                    if(rightthumb===null||rightthumb===''||rightthumb==='NULL'||rightthumb===undefined){
                        $('#rightthumblbl').html('Non-Registered');
                        $("#rightthumblbl").css("color","#5e5873");
                        rightthumbval=0;
                    }
                    if(rightthumb!==null && rightthumb!=='' && rightthumb!=='NULL' && rightthumb!==undefined){
                        $('#rightthumblbl').html('Registered');
                        $("#rightthumblbl").css("color","#1CC88A");
                        rightthumbval=1;
                    }

                    if(rightind===null||rightind===''||rightind==='NULL'||rightind===undefined){
                        $('#rightindexlbl').html('Non-Registered');
                        $("#rightindexlbl").css("color","#5e5873");
                        rightindval=0;
                    }
                    if(rightind!==null && rightind!=='' && rightind!=='NULL' && rightind!==undefined){
                        $('#rightindexlbl').html('Registered');
                        $("#rightindexlbl").css("color","#1CC88A");
                        rightindval=1;
                    }

                    if(rightmiddle===null||rightmiddle===''||rightmiddle==='NULL'||rightmiddle===undefined){
                        $('#rightmiddlelbl').html('Non-Registered');
                        $("#rightmiddlelbl").css("color","#5e5873");
                        rightmiddleval=0;
                    }
                    if(rightmiddle!==null && rightmiddle!=='' && rightmiddle!=='NULL' && rightmiddle!==undefined){
                        $('#rightmiddlelbl').html('Registered');
                        $("#rightmiddlelbl").css("color","#1CC88A");
                        rightmiddleval=1;
                    }

                    if(rightring===null||rightring===''||rightring==='NULL'||rightring===undefined){
                        $('#rightringlbl').html('Non-Registered');
                        $("#rightringlbl").css("color","#5e5873");
                        rightringval=0;
                    }
                    if(rightring!==null && rightring!=='' && rightring!=='NULL' && rightring!==undefined){
                        $('#rightringlbl').html('Registered');
                        $("#rightringlbl").css("color","#1CC88A");
                        rightringval=1;
                    }

                    if(rightpicky===null||rightpicky===''||rightpicky==='NULL'||rightpicky===undefined){
                        $('#rightpinkylbl').html('Non-Registered');
                        $("#rightpinkylbl").css("color","#5e5873");
                        rightpickyval=0;
                    }
                    if(rightpicky!==null && rightpicky!=='' && rightpicky!=='NULL' && rightpicky!==undefined){
                        $('#rightpinkylbl').html('Registered');
                        $("#rightpinkylbl").css("color","#1CC88A");
                        rightpickyval=1;
                    }

                    
					$('#SignDate').val(value.ContractSignDate);
                    $('#RenewDate').val(value.RenewDate);
                    $('#ContractDuration').val(value.ContractDuration);
                    $('#ContractMemo').val(value.ContractMemo);
                    $('#ResumeFileName').val(value.ResumeDocument);
                    $('#WorkexpFileName').val(value.WorkExpDocument);
                    $('#awardFileName').val(value.AwardDocument);
                    $('#trainingFileName').val(value.TrainingDocument);
                    $('#recFileName').val(value.RecommendationDocument);
                    $('#otherFileName').val(value.OtherDocument);
                    $('#SignedDocFileName').val(value.SignedContractDocument);
                    $('#DocumentationMemo').val(value.DocumentMemo);
                    $('#LeaveAllocation').val(value.LeaveAllocationMemo);

                    $('#actualPhoto').val(value.ActualPicture);
                    $('#bioPhoto').val(value.BiometricPicture);
                   
                    guarantorcondoc=value.GuarantorDocument;
                    actualpic=value.ActualPicture;
                    biopic=value.BiometricPicture;
                    resdoc=value.ResumeDocument;
                    workexpdoc=value.WorkExpDocument;
                    awarddoc=value.AwardDocument;
                    trcerdoc=value.TrainingDocument;
                    recdoc=value.RecommendationDocument;
                    otherdoc=value.OtherDocument;
                    signedcontract=value.SignedContractDocument;

                    if(actualpic==null){
                        $('#imagePreview').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
                        $('#actimageclosebtn').hide();
                    }
                    if(actualpic!=null){
                        $('#imagePreview').attr("src","../../../storage/uploads/HrEmployee/"+actualpic);
                        $('#actimageclosebtn').show();
                    }

                    if(biopic==null){
                        $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
                        $('#bioimageclosebtn').hide();
                        $("#faceidencoded").val("");
                    }
                    if(biopic!=null){
                        $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/"+biopic);
                        $('#bioimageclosebtn').show();
                        $("#faceidencoded").val(picdatabin);
                    }

                    if(guarantorcondoc==null){
                        $('#guarantorIframe').attr("src","");
                        $('#guarantorclearbtn').hide();
                        $('#guarantorcard').hide();
                    }
                    if(guarantorcondoc!=null){
                        $('#guarantorIframe').attr("src","../../../storage/uploads/EmployeeDocumets/GuarantorDocument/"+guarantorcondoc);
                        $('#guarantorclearbtn').show();
                        $('#guarantorcard').show();
                    }

                    if(resdoc==null){
                        $('#resumeIframe').attr("src","");
                        $('#resumeclearbtndiv').hide();
                        $('#resumecard').hide();
                    }
                    if(resdoc!=null){
                        $('#resumeIframe').attr("src","../../../storage/uploads/EmployeeDocumets/ResumeDoc/"+resdoc);
                        $('#resumeFile').attr("value","../../../storage/uploads/EmployeeDocumets/ResumeDoc/"+resdoc);
                        $('#resumeclearbtndiv').show();
                        $('#resumecard').show();
                    }

                    if(workexpdoc==null){
                        $('#workexpIframe').attr("src","");
                        $('#workexpclearbtndiv').hide();
                        $('#workexpcard').hide();
                    }
                    if(workexpdoc!=null){
                        $('#workexpIframe').attr("src","../../../storage/uploads/EmployeeDocumets/WorkExpDoc/"+workexpdoc);
                        $('#workexpclearbtndiv').show();
                        $('#workexpcard').show();
                    }

                    if(awarddoc==null){
                        $('#awardIframe').attr("src","");
                        $('#awarddcoumentbtndiv').hide();
                        $('#awarddoccard').hide();
                    }
                    if(awarddoc!=null){
                        $('#awardIframe').attr("src","../../../storage/uploads/EmployeeDocumets/AwardFile/"+awarddoc);
                        $('#awarddcoumentbtndiv').show();
                        $('#awarddoccard').show();
                    }

                    if(trcerdoc==null){
                        $('#trainingIframe').attr("src","");
                        $('#trainingdocbtndiv').hide();
                        $('#trainingdoccard').hide();
                    }
                    if(trcerdoc!=null){
                        $('#trainingIframe').attr("src","../../../storage/uploads/EmployeeDocumets/TrainingFile/"+trcerdoc);
                        $('#trainingdocbtndiv').show();
                        $('#trainingdoccard').show();
                    }

                    if(recdoc==null){
                        $('#recIframe').attr("src","");
                        $('#recdocbtndiv').hide();
                        $('#recdoccard').hide();
                    }
                    if(recdoc!=null){
                        $('#recIframe').attr("src","../../../storage/uploads/EmployeeDocumets/RecommendationFile/"+recdoc);
                        $('#recdocbtndiv').show();
                        $('#recdoccard').show();
                    }

                    if(otherdoc==null){
                        $('#otherIframe').attr("src","");
                        $('#otherdocbtndiv').hide();
                        $('#otherdoccard').hide();
                    }
                    if(otherdoc!=null){
                        $('#otherIframe').attr("src","../../../storage/uploads/EmployeeDocumets/OtherFile/"+otherdoc);
                        $('#otherdocbtndiv').show();
                        $('#otherdoccard').show();
                    }

                    if(signedcontract==null){
                        $('#signedContIframe').attr("src","");
                        $('#signedcontractdiv').hide();
                        $('#signedContractCard').hide();
                    }
                    if(signedcontract!=null){
                        $('#signedContIframe').attr("src","../../../storage/uploads/EmployeeDocumets/SignedDocFile/"+signedcontract);
                        $('#signedcontractdiv').show();
                        $('#signedContractCard').show();
                    }
                });

                if(parseInt(usecustomizedsal)==0){
                    $('#dynamicTable > tbody').empty();
                    m=0;
                    $.each(data.salarydetdata, function(key, value) {
                        ++m;
                        if(parseInt(m)<=9){
                            m="0"+m;
                        }
                        $("#dynamicTable > tbody").append('<tr id="rowind'+m+'"><td style="font-weight:bold;width:3%;text-align:center;">'+m+'</td>'+
                            '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][SalaryTypeName]" id="SalaryTypeName'+m+'" class="SalaryTypeName form-control" readonly value="'+value.SalaryTypeName+'"/></td>'+
                            '<td style="width:16%;"><input type="text" name="rowsal['+m+'][SalaryTypeDescription]" id="SalaryTypeDescription'+m+'" class="SalaryTypeDescription form-control" readonly value="'+value.Descriptions+'" placeholder="Leave type descrioption"/></td>'+
                            '<td style="width:13%;"><input type="text" name="rowsal['+m+'][SalaryType]" id="SalaryType'+m+'" class="SalaryType form-control" readonly value="'+value.SalaryType+'"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][EarningAmount]" id="EarningAmount'+m+'" class="EarningAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="earningamntFn(this)" readonly value="'+value.EarningAmount+'" placeholder="Earning Amount"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][DeductionAmount]" id="DeductionAmount'+m+'" class="DeductionAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="deductionamntFn(this)" value="'+value.DeductionAmount+'" readonly placeholder="Deduction Amount"/></td>'+
                            '<td style="width:16%;"><input type="text" name="rowsal['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" value="'+value.Remarks+'" readonly placeholder="Write remark here..."/></td>'+
                            '<td style="width:10%;"><select id="Status'+m+'" class="select2 form-control form-control Status" name="rowsal['+m+'][Status]" onchange="statusvalfn(this)"></select></td>'+
                            '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][salarytype_id]" id="salarytype_id'+m+'" class="salarytype_id form-control" readonly="true" style="font-weight:bold;" value="'+value.salarytypes_id+'"/></td></tr>'
                        );
                        var statusopt = '<option selected value="'+value.Status+'">'+value.Status+'</option>';
                        $('#Status'+m).append(statusopt);
                        $('#Status'+m).select2
                        ({
                            placeholder: "Select Status here",
                            minimumResultsForSearch: -1
                        });
                    });
                    calcNetSalary();
                }
                else if(parseInt(usecustomizedsal)==1){
                    $('#dynamicTable > tbody').empty();
                    m=0;
                    $.each(data.salarynegdata, function(key, value) {
                        ++m;
                        if(parseInt(m)<=9){
                            m="0"+m;
                        }
                        $("#dynamicTable > tbody").append('<tr id="rowind'+m+'"><td style="font-weight:bold;width:3%;text-align:center;">'+m+'</td>'+
                            '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][SalaryTypeName]" id="SalaryTypeName'+m+'" class="SalaryTypeName form-control" readonly value="'+value.SalaryTypeName+'"/></td>'+
                            '<td style="width:16%;"><input type="text" name="rowsal['+m+'][SalaryTypeDescription]" id="SalaryTypeDescription'+m+'" class="SalaryTypeDescription form-control" readonly value="'+value.Descriptions+'" placeholder="Leave type descrioption"/></td>'+
                            '<td style="width:13%;"><input type="text" name="rowsal['+m+'][SalaryType]" id="SalaryType'+m+'" class="SalaryType form-control" readonly value="'+value.SalaryType+'"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][EarningAmount]" id="EarningAmount'+m+'" class="EarningAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="earningamntFn(this)" value="'+value.EarningAmount+'" readonly placeholder="Earning Amount"/></td>'+
                            '<td style="width:14%;"><input type="text" name="rowsal['+m+'][DeductionAmount]" id="DeductionAmount'+m+'" class="DeductionAmount form-control" onkeypress="return ValidateNum(event);" onkeyup="deductionamntFn(this)" value="'+value.DeductionAmount+'" readonly placeholder="Deduction Amount"/></td>'+
                            '<td style="width:16%;"><input type="text" name="rowsal['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Write remark here..."/></td>'+
                            '<td style="width:10%;"><select id="Status'+m+'" class="select2 form-control form-control Status" name="rowsal['+m+'][Status]" onchange="statusvalfn(this)"></select></td>'+
                            '<td style="display:none;"><input type="hidden" name="rowsal['+m+'][salarytype_id]" id="salarytype_id'+m+'" class="salarytype_id form-control" readonly="true" style="font-weight:bold;" value="'+value.salarytypes_id+'"/></td></tr>'
                        );
                        if(value.SalaryType=="Earnings"){
                            $('#EarningAmount'+m).prop("readonly",false);
                            $('#DeductionAmount'+m).prop("readonly",true);
                            $('#DeductionAmount'+m).val("0");
                        }
                        else if(value.SalaryType=="Deductions"){
                            $('#EarningAmount'+m).prop("readonly",true);
                            $('#EarningAmount'+m).val("0");
                            $('#DeductionAmount'+m).prop("readonly",false);
                        }
                        var statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
                        $('#Status'+m).append(statusopt);
                        $('#Status'+m).select2
                        ({
                            placeholder: "Select Status here",
                            minimumResultsForSearch: -1
                        });
                    });
                    calcNetSalary();
                }

                m=0;
                $.each(data.leavedata, function(key, value) {
                    ++m;
                    $("#leavealloctbl > tbody").append('<tr id="rowind'+m+'"><td style="font-weight:bold;width:3%;text-align:center;">'+m+'</td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                        '<td style="width:15%;"><input type="text" name="row['+m+'][LeaveType]" id="LeaveType'+m+'" class="LeaveType form-control" readonly value="'+value.LeaveType+'"/></td>'+
                        '<td style="width:22%;"><input type="text" name="row['+m+'][LeaveDescription]" id="LeaveDescription'+m+'" class="LeaveDescription form-control" readonly value="'+value.Description+'" placeholder="Leave type descrioption"/></td>'+
                        '<td style="width:10%;"><input type="text" name="row['+m+'][LeaveBalance]" id="LeaveBalance'+m+'" class="LeaveBalance form-control" onkeypress="return ValidateNum(event);" readonly onkeyup="leaveBalanceFn(this)" placeholder="Leave balance" value="'+value.LeaveBalance+'"/></td>'+
                        '<td style="width:15%;"><select id="DependOnBalance'+m+'" class="select2 form-control DependOnBalance" name="row['+m+'][DependOnBalance]" onchange="useBalanceFn(this)"></select></td>'+
                        '<td style="width:15%;"><select id="IsAllowed'+m+'" class="select2 form-control IsAllowed" name="row['+m+'][IsAllowed]" onchange="isAllowedFn(this)"></select></td>'+
                        '<td style="width:20%;"><input type="text" name="row['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Write remark here..." value="'+value.Remark+'"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][hr_leavetypes_id]" id="hr_leavetypes_id'+m+'" class="hr_leavetypes_id form-control" readonly="true" style="font-weight:bold;" value="'+value.hr_leavetypes_id+'"/></td></tr>'
                    );
                    var isallowed = '';
                    var usebalance = '';
                    if(value.IsAllowed=="Allowed"){
                        isallowed = '<option selected value="Allowed">Allow</option><option value="Not-Allowed">Not-Allow</option>';
                    }
                    if(value.IsAllowed=="Not-Allowed"){
                        isallowed = '<option selected value="Not-Allowed">Not-Allow</option><option value="Allowed">Allow</option>';
                    }
                    else if(value.IsAllowed!="Allowed" && value.IsAllowed!="Not-Allowed"){
                        isallowed = '<option selected value=""></option><option value="Allowed">Allow</option><option value="Not-Allowed">Not-Allow</option>';
                    }
                    $('#IsAllowed'+m).append(isallowed);
                    $('#IsAllowed'+m).select2
                    ({
                        placeholder: "Select value here",
                        minimumResultsForSearch: -1
                    });

                    if(value.DepOnBalance==1){
                        usebalance = '<option selected value="1">Yes</option><option value="0">No</option>';
                        $('#LeaveBalance'+m).prop("readonly",false);
                    }
                    if(value.DepOnBalance==0){
                        usebalance = '<option selected value="0">No</option><option value="1">Yes</option>';
                        $('#LeaveBalance'+m).prop("readonly",true);
                    }
                    else if(value.DepOnBalance!=1 && value.DepOnBalance!=0){
                        usebalance = '<option selected value=""></option><option value="1">Yes</option><option value="0">No</option>';
                    }

                    $('#DependOnBalance'+m).append(usebalance);
                    $('#DependOnBalance'+m).select2
                    ({
                        placeholder: "Select value here",
                        minimumResultsForSearch: -1
                    });
                    $('#select2-IsAllowed'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    $('#select2-DependOnBalance'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                });
            });

            $('#fingerprintdiv').show();
            $('#syncbutton').show();
            $(".salaryprop").prop("readonly",true);
            $("#OtherEarning").prop("readonly",false);
            $("#Loan").prop("readonly",false);
            $("#CostSharingDeduction").prop("readonly",false);
            $("#OtherDeduction").prop("readonly",false);
            $(".formnav").removeClass("active");
            $("#Personal-tab").addClass("active");
            $(".formtab").removeClass("active");
            $("#personalview").addClass("active");
            $("#modaltitle").html("Edit Employee");
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').hide();
            $("#inlineForm").modal('show'); 
        }

        function empInfoFn(recordId) { 
            var rolename="";
            var salaryidval = "";
            var usecustomizedsal = "";
            var typeflag = "";
            var compPensionPercent = 11;
            var empPensionPercent = 7;
            var totaltaxable = 0;
            var totalnontaxable = 0;
            var totalearning = 0;
            var totaldeduction = 0;
            var netpay = 0;
            var lidata = "";
            
            $.get("/showemployee"+'/'+recordId , function(data) {
                salaryidval=data.salaryid;
                usecustomizedsal=data.usenegsalary;
                rolename=data.rolename;

                $.each(data.employeedata, function(key, value) {
                    $('#employeeIdLbl').html(value.EmployeeID);
                    $('#fullNameLbl').html(value.name);
                    $('#FirstNameLbl').html(value.FirstName);
                    $('#MiddleNameLbl').html(value.MiddleName);
                    $('#LastNameLbl').html(value.LastName);
                    $('#BranchLbl').html(value.BranchName);
                    $('#DepartmentLbl').html(value.DepartmentName);
                    $('#PositionLbl').html(value.PositionName);
                    $('#SalaryLbl').html(value.SalaryName);
                    $('#EmploymentTypeLbl').html(value.EmploymentTypeName);
                    $('#SupervisorOrImmedaiteManagerLbl').html(value.Supervisor);
                    $('#HiredDateLbl').html(value.HiredDate);
                    $('#DescriptionLbl').html(value.GeneralMemo);
                    $('#createdbylbl').html(value.CreatedBy);
                    $('#createddatelbl').html(value.CreatedDateTime);
                    $('#lasteditedbylbl').html(value.LastEditedBy);
                    var lasteditedname=value.LastEditedBy;
                    if(lasteditedname==null||lasteditedname==""){
                        $('#lastediteddatelbl').html("");
                    }
                    if(lasteditedname!=null){
                        $('#lastediteddatelbl').html(value.UpdatedDateTime);
                    }

                    $('#genderLbl').html(value.Gender);
                    $('#DobLbl').html(value.Dob);
                    $('#TinLbl').html(value.Tin);
                    $('#nationalityLbl').html(value.Nationality);
                    $('#MartialStatusLbl').html(value.MartialStatus);
                    $('#countryLbl').html(value.Country);
                    $('#city-ddLbl').html(value.city_name);
                    $('#subcity-ddLbl').html(value.subcity_name);
                    $('#WoredaLbl').html(value.Woreda);
                    $('#MobileNumberLbl').html(value.MobileNumber);
                    $('#OfficePhoneNumberLbl').html(value.OfficePhoneNumber);
                    $('#EmailLbl').html(value.Email);
                    $('#PassportNumberLbl').html(value.PassportNumber);
                    $('#ResidanceIdNumberLbl').html(value.ResidanceIdNumber);
                    $('#NationalIdNumberLbl').html(value.NationalIdNumber);
                    $('#DrivingLicenseNumberLbl').html(value.DrivingLicenseNumber);
                    $('#PostcodeLbl').html(value.Postcode);
                    $('#AddressLbl').html(value.Address);
                    $('#PersonalMemoLbl').html(value.PersonalMemo);
                    
                    $('#AccessStatusLbl').html(value.AccessStatus);
                    $('#AccessRoleLbl').html(rolename);
                    $('#AccessMemoLbl').html(value.AccessMemo);

                    $('#EnableAttendanceLbl').html(value.EnableAttendance);
                    $('#EnableHolidayLbl').html(value.EnableHoliday);
                    $('#AttendanceMemoLbl').html(value.AttendanceMemo);
                    
                    $('#EmergencyNameLbl').html(value.EmergencyName);
                    $('#EmergencyPhoneLbl').html(value.EmergencyPhone);
                    $('#EmergencyAddressLbl').html(value.EmergencyAddress);
                    $('#EmergencyMemoLbl').html(value.EmergencyMemo);
                    $('#guarantornamelbl').html(value.GuarantorName);
                    $('#guarantorphonelbl').html(value.GuarantorPhone);
                    $('#guarantoraddresslbl').html(value.GuarantorAddress);
                    $('#guarantormemolbl').html(value.EmergencyMemo);
                    
                    $('#PINLbl').html(value.PIN);
                    $('#CardNumberLbl').html(value.CardNumber);
                    $('#EnrollDeviceLbl').html(value.DeviceName);//--
                    $('#BiometricMemoLbl').html(value.BiometricMemo);

                    $('#monthly_workhr').html(value.monthly_work_hour);
                    $('#PaymentTypeLbl').html(value.PaymentType);
                    $('#PaymentPeriodLbl').html(value.PaymentPeriond);
                    $('#BankLbl').html(value.BankName);//--
                    $('#BankAccountNumberLbl').html(value.BankAccountNumber);
                    $('#ProvidentFundAccountLbl').html(value.ProvidentFundAccount);
                    $('#PensionNumberLbl').html(value.PensionNumber);
                    $('#negotaiblesalarylblinfo').html(value.SalaryTypeFlag);
                    $('#salarynameinfolbl').html(value.SalaryName);
                    $('#PayrollMemoLbl').html(value.PayrollMemo);
					
                    $('#SignDateLbl').html(value.ContractSignDate);
                    $('#RenewDateLbl').html(value.RenewDate);
                    $('#ContractDurationLbl').html(value.ContractDuration);
                    $('#ContractMemoLbl').html(value.ContractMemo);
                    
                    $('#ResumeFileNameLbl').html(value.ResumeDocument);
                    $('#WorkexpFileNameLbl').html(value.WorkExpDocument);
                    $('#awardFileNameLbl').html(value.AwardDocument);
                    $('#trainingFileNameLbl').html(value.TrainingDocument);
                    $('#recFileNameLbl').html(value.RecommendationDocument);
                    $('#otherFileNameLbl').html(value.OtherDocument);
                    $('#DocumentationMemoLbl').html(value.DocumentMemo);

                    totaltaxable = value.TaxableEarning;
                    totalnontaxable = value.NonTaxableEarning;
                    totalearning = value.TotalEarnings;
                    totaldeduction = value.TotalDeductions;
                    netpay = value.NetSalary;

                    $("#infosummcompanypension").html(numformat(parseFloat(value.CompanyPension).toFixed(2)));
                    $("#infosummtaxableearning").html(numformat(parseFloat(value.TaxableEarning).toFixed(2)));
                    $("#infosummnontaxableearning").html(numformat(parseFloat(value.NonTaxableEarning).toFixed(2)));
                    $("#infosummtotalearning").html(numformat(parseFloat(value.TotalEarnings).toFixed(2)));
                    $("#infosummtotaldeduction").html(numformat(parseFloat(value.TotalDeductions).toFixed(2)));
                    $("#infosummnetpay").html(numformat(parseFloat(value.NetSalary).toFixed(2)));

                    $('#infocompensiondiv').attr('title', `Pension Percent: ${compPensionPercent}% \nBasic Salary: ${numformat(parseFloat(value.CompanyPension / (compPensionPercent / 100)).toFixed(2))}\n----------------------------------------\nBasic Salary * Pension Percent = Company Pension\n${numformat(parseFloat(value.CompanyPension / (compPensionPercent / 100)).toFixed(2))} * ${parseFloat(compPensionPercent / 100).toFixed(2)} = ${numformat(parseFloat(value.CompanyPension).toFixed(2))}`);
                    $('#infonetpaydiv').attr('title', `(Taxable Earning - Total Deduction) + Total Non-Taxable = Net Pay\n(${numformat(parseFloat(value.TaxableEarning).toFixed(2))} - ${numformat(parseFloat(value.TotalDeductions).toFixed(2))}) + ${numformat(parseFloat(value.NonTaxableEarning).toFixed(2))} = ${numformat(parseFloat(value.NetSalary).toFixed(2))}`);

                    var leftthumb=value.LeftThumb;
                    var leftind=value.LeftIndex;
                    var leftmiddle=value.LeftMiddle;
                    var leftring=value.LeftRing;
                    var leftpicky=value.LeftPinky;
                    var rightthumb=value.RightThumb;
                    var rightind=value.RightIndex;
                    var rightmiddle=value.RightMiddle;
                    var rightring=value.RightRing;
                    var rightpicky=value.RightPinky;

                    var st=value.Status;
                    if(st=="Active"){
                        $("#statuslbl").html("<b style='color:#1cc88a'>"+value.Status+"</b>");
                    }
                    if(st=="Inactive"){
                        $("#statuslbl").html("<b style='color:#e74a3b'>"+value.Status+"</b>");
                    }
                    if(st=="Block"){
                        $("#statuslbl").html("<b style='color:#e74a3b'>"+value.Status+"</b>");
                    }

                    $('#resumeInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/ResumeDoc/"+value.ResumeDocument);
                    $('#workInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/WorkExpDoc/"+value.WorkExpDocument);
                    $('#awardInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/AwardFile/"+value.AwardDocument);
                    $('#trainingInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/TrainingFile/"+value.TrainingDocument);
                    $('#recInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/RecommendationFile/"+value.RecommendationDocument);
                    $('#otherInfoIframe').attr("src","../../../storage/uploads/EmployeeDocumets/OtherFile/"+value.OtherDocument);
                    $('#signedContractIframe').attr("src","../../../storage/uploads/EmployeeDocumets/SignedDocFile/"+value.SignedContractDocument);
                    $('#guaranteInfoForm').attr("src","../../../storage/uploads/EmployeeDocumets/ResumeDoc/"+value.ResumeDocument);

                    if(value.BiometricPicture===null){
                        $('#infoBioImage').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
                        $("#infoBioImage").show(); 
                    }
                    else if(value.BiometricPicture!=null){
                        $('#infoBioImage').attr("src","../../../storage/uploads/BioEmployee/"+value.BiometricPicture);
                        $('#infoBioImage').show();
                    }

                    if(value.ActualPicture===null){
                        $('#infoActualImage').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
                        $("#infoActualImage").show(); 
                    }
                    else if(value.ActualPicture!=null){
                        $('#infoActualImage').attr("src","../../../storage/uploads/HrEmployee/"+value.ActualPicture);
                        $('#infoActualImage').show();
                    }

                    if(leftthumb===null||leftthumb===''||leftthumb==='NULL'){
                        $('#leftthumblblinfo').html('Non-Registered');
                        $("#leftthumblblinfo").css("color","#5e5873");
                    }
                    if(leftthumb!==null && leftthumb!=='' && leftthumb!=='NULL'){
                        $('#leftthumblblinfo').html('Registered');
                        $("#leftthumblblinfo").css("color","#1CC88A");
                    }

                    if(leftind===null||leftind===''||leftind==='NULL'){
                        $('#leftindexlblinfo').html('Non-Registered');
                        $("#leftindexlblinfo").css("color","#5e5873");
                    }
                    if(leftind!==null && leftind!=='' && leftind!=='NULL'){
                        $('#leftindexlblinfo').html('Registered');
                        $("#leftindexlblinfo").css("color","#1CC88A");
                    }

                    if(leftmiddle===null||leftmiddle===''||leftmiddle==='NULL'){
                        $('#leftmiddlelblinfo').html('Non-Registered');
                        $("#leftmiddlelblinfo").css("color","#5e5873");
                    }
                    if(leftmiddle!==null && leftmiddle!=='' && leftmiddle!=='NULL'){
                        $('#leftmiddlelblinfo').html('Registered');
                        $("#leftmiddlelblinfo").css("color","#1CC88A");
                    }

                    if(leftring===null||leftring===''||leftring==='NULL'){
                        $('#leftringlblinfo').html('Non-Registered');
                        $("#leftringlblinfo").css("color","#5e5873");
                    }
                    if(leftring!==null && leftring!=='' && leftring!=='NULL'){
                        $('#leftringlblinfo').html('Registered');
                        $("#leftringlblinfo").css("color","#1CC88A");
                    }

                    if(leftpicky===null||leftpicky===''||leftpicky==='NULL'){
                        $('#leftpinkylblinfo').html('Non-Registered');
                        $("#leftpinkylblinfo").css("color","#5e5873");
                    }
                    if(leftpicky!==null && leftpicky!=='' && leftpicky!=='NULL'){
                        $('#leftpinkylblinfo').html('Registered');
                        $("#leftpinkylblinfo").css("color","#1CC88A");
                    }

                    if(rightthumb===null||rightthumb===''||rightthumb==='NULL'){
                        $('#rightthumblblinfo').html('Non-Registered');
                        $("#rightthumblblinfo").css("color","#5e5873");
                    }
                    if(rightthumb!==null && rightthumb!=='' && rightthumb!=='NULL'){
                        $('#rightthumblblinfo').html('Registered');
                        $("#rightthumblblinfo").css("color","#1CC88A");
                    }

                    if(rightind===null||rightind===''||rightind==='NULL'){
                        $('#rightindexlblinfo').html('Non-Registered');
                        $("#rightindexlblinfo").css("color","#5e5873");
                    }
                    if(rightind!==null && rightind!=='' && rightind!=='NULL'){
                        $('#rightindexlblinfo').html('Registered');
                        $("#rightindexlblinfo").css("color","#1CC88A");
                    }

                    if(rightmiddle===null||rightmiddle===''||rightmiddle==='NULL'){
                        $('#rightmiddlelblinfo').html('Non-Registered');
                        $("#rightmiddlelblinfo").css("color","#5e5873");
                    }
                    if(rightmiddle!==null && rightmiddle!=='' && rightmiddle!=='NULL'){
                        $('#rightmiddlelblinfo').html('Registered');
                        $("#rightmiddlelblinfo").css("color","#1CC88A");
                    }

                    if(rightring===null||rightring===''||rightring==='NULL'){
                        $('#rightringlblinfo').html('Non-Registered');
                        $("#rightringlblinfo").css("color","#5e5873");
                    }
                    if(rightring!==null && rightring!=='' && rightring!=='NULL'){
                        $('#rightringlblinfo').html('Registered');
                        $("#rightringlblinfo").css("color","#1CC88A");
                    }

                    if(rightpicky===null||rightpicky===''||rightpicky==='NULL'){
                        $('#rightpinkylblinfo').html('Non-Registered');
                        $("#rightpinkylblinfo").css("color","#5e5873");
                    }
                    if(rightpicky!==null && rightpicky!=='' && rightpicky!=='NULL'){
                        $('#rightpinkylblinfo').html('Registered');
                        $("#rightpinkylblinfo").css("color","#1CC88A");
                    }
                });

                $.each(data.activitydata, function(key, value) {
                    var classes="";
                    if(value.action == "Edited" || value.action == "Salary-Edited"){
                        classes="warning";
                    }
                    else if(value.action == "Created" || value.action == "Salary-Created"){
                        classes="success";
                    }
                    lidata += `<li class="timeline-item"><span class="timeline-point timeline-point-${classes} timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">${value.action}</h6><span class="text-muted"><i class="fa-regular fa-user"></i> ${value.FullName}</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ${value.time}</span></div></li>`;
                });
                $("#actiondiv").empty();
                $('#actiondiv').append(lidata);

                $('#salarydedinfotbl').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging:false,
                    searching:false,
                    info:false,
                    searchHighlight: true,
                    "order": [[ 0, "asc" ]],
                    "pagingType": "simple",
                    language: { search: '', searchPlaceholder: "Search here"},
                    "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '/showSalaryDetails/'+salaryidval,
                        type: 'POST',
                        data:{
                            typeflag: 2,
                        },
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
                    },
                    columns: [
                        { data: 'DT_RowIndex', width:'3%'},
                        { data: 'SalaryTypeName', name: 'SalaryTypeName',
                            "render": function ( data, type, row, meta ) {
                                if(row.salarytypes_id == 2){
                                    return `${data} (${row.TaxPercent}%)`;
                                }
                                else if(row.salarytypes_id == 3){
                                    return `${data} (${empPensionPercent}%)`;
                                }
                                else{
                                return data;
                                }
                            },
                            width:'33%'
                        },
                        { data: 'TotalAmount', name: 'TotalAmount',
                            "render": function ( data, type, row, meta ) {
                                if(row.salarytypes_id == 2){
                                    return `<div class="input-group">
                                        <div style="width:95%;">${numformat(parseFloat(data).toFixed(2))}</div>
                                        <i title="Tax Percent: ${row.TaxPercent}% \nDeduction: ${numformat(parseFloat(row.Deduction).toFixed(2))}\nTaxable Earning: ${numformat(parseFloat(totaltaxable).toFixed(2))}\n----------------------------------------\n(Taxable Earning * Tax Percent) - Deduction = Income Tax\n(${numformat(parseFloat(totaltaxable).toFixed(2))} * ${row.TaxPercent / 100}) - ${numformat(parseFloat(row.Deduction).toFixed(2))} = ${numformat(parseFloat(data).toFixed(2))}" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                    </div>`;
                                }
                                else if(row.salarytypes_id == 3){
                                    return `<div class="input-group">
                                        <div style="width:95%;">${numformat(parseFloat(data).toFixed(2))}</div>
                                        <i title="Pension Percent: ${empPensionPercent}% \nBasic Salary: ${numformat(parseFloat(data / (empPensionPercent / 100)).toFixed(2))}\n----------------------------------------\nBasic Salary * Pension Percent = Pension\n${numformat(parseFloat(data / (empPensionPercent / 100)).toFixed(2))} * ${parseFloat(empPensionPercent / 100).toFixed(2)} = ${numformat(parseFloat(data).toFixed(2))}" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                    </div>`;
                                }
                                else{
                                return numformat(parseFloat(data).toFixed(2));
                                }
                            },
                            width:"32%"
                        },
                        { data: 'Remarks', name: 'Remarks', width:'32%'},    
                    ],
                    "footerCallback": function ( row, data, start, end, display ) {
                        var api = this.api(),data;
                        // Remove the formatting to get integer data for summation
                        var intVal = function ( i ) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '')*1 :
                                typeof i === 'number' ?
                                    i : 0;
                        };

                        var totaldudction = api
                        .column(2)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );

                        $('#infodeductionamount').html(numformat(parseFloat(totaldudction).toFixed(2)));
                    },
                });

                $('#salaryinfotbl').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    paging:false,
                    searching:false,
                    info:false,
                    searchHighlight: true,
                    "order": [[ 0, "asc" ]],
                    "pagingType": "simple",
                    language: { search: '', searchPlaceholder: "Search here"},
                    "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '/showSalaryDetails/'+salaryidval,
                        type: 'POST',
                        data:{
                            typeflag: 1,
                        },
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
                    },
                    columns: [
                        { data:'DT_RowIndex', width:'3%'},
                        { data: 'SalaryTypeName', name: 'SalaryTypeName', width:'26%'},
                        { data: 'Amount', name: 'Amount',width:"17%",render: $.fn.dataTable.render.number(',', '.',2, '')},
                        { data: 'NonTaxableAmount', name: 'NonTaxableAmount',width:"17%",render: $.fn.dataTable.render.number(',', '.',2, '')},   
                        { data: 'TotalAmount', name: 'TotalAmount',width:"17%",render: $.fn.dataTable.render.number(',', '.',2, '')},   
                        { data: 'Remarks', name: 'Remarks', width:'20%'},    
                    ],
                    "footerCallback": function ( row, data, start, end, display ) {
                        var api = this.api(),data;
                        // Remove the formatting to get integer data for summation
                        var intVal = function ( i ) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '')*1 :
                                typeof i === 'number' ?
                                    i : 0;
                        };

                        var totaltaxable = api
                        .column(2)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );

                        var totalnontaxable = api
                        .column(3)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );

                        var totalearnig = api
                        .column(4)
                        .data()
                        .reduce( function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0 );

                        $('#infotaxableearning').html(numformat(parseFloat(totaltaxable).toFixed(2)));
                        $('#infonontaxableearning').html(numformat(parseFloat(totalnontaxable).toFixed(2)));
                        $('#infototalearning').html(numformat(parseFloat(totalearnig).toFixed(2)));
                    },
                    drawCallback: function(settings) {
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
                        $("#salarydetaildiv").show();
                    },
                });
            });

            $(".collapsiblecards").children('i').removeClass("fa fa-chevron-down");
            $(".collapsiblecards").children('i').removeClass("fa fa-chevron-up");
            $(".collapsiblecards").children('i').addClass("fa fa-chevron-down");

            $(".basiccollapsiblecards").children('i').removeClass("fa fa-chevron-down");
            $(".basiccollapsiblecards").children('i').removeClass("fa fa-chevron-up");
            $(".basiccollapsiblecards").children('i').addClass("fa fa-chevron-down");

            $(".basicinfocls").collapse('show');
            $(".otherinfocls").collapse('show');

            $(".formnavinfo").removeClass("active");
            $("#resumeinfo-tab").addClass("active");
            $(".formtabinfo").removeClass("active");
            $("#resumeinfo").addClass("active");
            $("#docinfocard").show();
            $("#guarantershowdoc").show();
            $("#guaranterhidedoc").hide();
            $("#guaranteddocontent").hide();
            $("#docinfocard").show();
            $("#actioninfocard").show();

            $("#informationmodal").modal('show');
        }

        //--------------Role data start------------------
        function getRoleDataFn(){
            $.ajax({ 
                url: '/getRoleData',
                type: 'POST',
                dataType: 'json',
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
                    $('.append-data').empty();
                    $('#clear-search-role').hide();
                    $('#roledatasearchresult').text("");
                    $("#select-all-role").prop("checked", false);
                    $("#select-all-role")[0].indeterminate = false;
                    $.each(data.roles, function(key, value) {
                        $("#roledatacanvas").append(`<div class="col-xl-3 col-lg-3 col-md-4 col-sm-6"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input roleid" id="roleid${value.id}" name="roleid[]" value="${value.id}"/><label class="custom-control-label" for="roleid${value.id}">${value.name}</label></div></div>`);
                    });  

                    $.each(data.shopdata, function(key, value) {
                        $("#posdatacanvas").append(`<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input pos" id="pos${value.id}" name="pos[]" value="${value.id}"/><label class="custom-control-label" for="pos${value.id}">${value.Name}</label></div></div>`);
                        $("#proformadatacanvas").append(`<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input proforma" id="proforma${value.id}" name="proforma[]" value="${value.id}"/><label class="custom-control-label" for="proforma${value.id}">${value.Name}</label></div></div>`);
                    });  
                    $.each(data.storedata, function(key, value) {
                        $("#receivingdatacanvas").append(`<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input receiving" id="receiving${value.id}" name="receiving[]" value="${value.id}"/><label class="custom-control-label" for="receiving${value.id}">${value.Name}</label></div></div>`);
                        $("#reqdatacanvas").append(`<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input req" id="req${value.id}" name="req[]" value="${value.id}"/><label class="custom-control-label" for="req${value.id}">${value.Name}</label></div></div>`);
                        $("#trsrcdatacanvas").append(`<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="custom-control custom-control-primary custom-checkbox"><input type="checkbox" class="custom-control-input trnsrc" id="trnsrc${value.id}" name="trnsrc[]" value="${value.id}"/><label class="custom-control-label" for="trnsrc${value.id}">${value.Name}</label></div></div>`);
                    });
                    $('#role_data_div').show();
                },
                error: function(xhr, status, error) {
                    $('#roledatacanvas').text(`Error loading data: ${error}`).css('color', 'red');
                }
            });
        }

        $("#search-role").on("keyup", function () {
            let keyword = $(this).val().trim().toLowerCase();

            // Loop all labels
            $("#roledatacanvas .custom-control-label").each(function () {
                let label = $(this);
                let text  = label.text();
                let lower = text.toLowerCase();

                // Remove old highlight
                label.html(text);

                // If empty search: show all
                if (keyword === "") {
                    label.closest("div.col-xl-3, div.col-lg-3, div.col-md-4, div.col-sm-6, div.col-12").show();
                    $('#clear-search-role').hide();
                    return;
                }

                // Check match
                if (lower.includes(keyword)) {
                    // Show item
                    label.closest("div.col-xl-3, div.col-lg-3, div.col-md-4, div.col-sm-6, div.col-12").show();

                    // Highlight matched word
                    let regex = new RegExp("(" + keyword + ")", "gi");
                    label.html(text.replace(regex, "<span class='highlight' style='background-color: yellow;padding: 1px 2px;border-radius: 3px;'>$1</span>"));
                    $('#clear-search-role').show();
                } else {
                    // Hide non-matching
                    label.closest("div.col-xl-3, div.col-lg-3, div.col-md-4, div.col-sm-6, div-col-12").hide();
                    $('#clear-search-role').show();
                }
            });
        });

        $("#clear-search-role").on("click", function () {
            // Clear the textbox
            $("#search-role").val("");

            // Reset all labels (show + remove highlight)
            $("#roledatacanvas .custom-control-label").each(function () {
                let label = $(this);
                let text  = label.text();

                // Remove highlight
                label.html(text);

                // Show all items
                label.closest("div.col-xl-3, div.col-lg-3, div.col-md-4, div.col-sm-6, div.col-12").show();
            });
            $('#clear-search-role').hide();
        });

        // 1. When clicking Select All
        $("#select-all-role").on("change", function () {
            let checked = $(this).prop("checked");

            // Set all role checkboxes
            $(".roleid").prop("checked", checked);

            // Remove indeterminate state
            this.indeterminate = false;
        });

        $(document).on("change", ".roleid", function () {
            let total = $(".roleid").length;
            let checked = $(".roleid:checked").length;

            // If none checked → Select All unchecked
            if (checked === 0) {
                $("#select-all-role").prop("checked", false);
                $("#select-all-role")[0].indeterminate = false;
            }
            // If all checked → Select All fully checked
            else if (checked === total) {
                $("#select-all-role").prop("checked", true);
                $("#select-all-role")[0].indeterminate = false;
            }
            // If partially checked → Select All indeterminate
            else {
                $("#select-all-role").prop("checked", false);
                $("#select-all-role")[0].indeterminate = true;
            }
        });

        //--------------Role data end------------------

        //---------------- Leave Allocation Start-----------------
        function leaveAllocFn(recordId){
            $('#defaultyear').empty();
            $('#leaveAllocDiv').hide();
            $(".actionpropbtn").hide();
            $.ajax({
                type: "get",
                url: "{{url('showemployee')}}"+'/'+recordId,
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
                
                success: function (data) {
                    $('#allocEmployeeId').val(recordId);
                    $.each(data.employeedata, function(key, value) {
                        $('#employeenameleavealloc').html(value.name);
                        $('#departmentleavealloc').html(`<i class="fa-solid fa-landmark"></i> ${value.DepartmentName}`);
                        $('#positionleavealloc').html(`<i class="fa-solid fa-up-down-left-right"></i> ${value.PositionName}`);
                    
                        if(value.ActualPicture!=null || value.BiometricPicture!=null){
                            $('#employeepicleavealloc').attr("src",value.ActualPicture!=null ? `../../../storage/uploads/HrEmployee/${value.ActualPicture}` : `../../../storage/uploads/BioEmployee/${value.BiometricPicture}`);
                        }
                        if(value.ActualPicture==null && value.BiometricPicture===null){
                            $('#employeepicleavealloc').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
                        }
                    });

                    $.each(data.years, function(key, value) {
                        $('#defaultyear').append(`<option value='${value.value}'>${value.label}</option>`);
                    });
                    var defaultoption = '<option selected disabled value=""></option>';
                    $('#defaultyear').append(defaultoption);
                    $('#defaultyear').select2();
                }
            });
            empAllocList(recordId);
        }

        function empAllocList(recordId){
            var empid="";
            $('#leavealloctable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: true,
                searching: true,
                info: true,
                searchHighlight: true,
                "order": [[ 0, "desc" ]],
                "lengthMenu": [[50, 100], [50, 100]],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{url('showEmployeeLeaveAlloc')}}",
                    type: 'POST',
                    data:{
                        empid: recordId,
                    },
                    dataType: "json",
                },
                columns: [
                    { data: 'id', name: 'id', 'visible': false},
                    {
                        data:'DT_RowIndex',
                        width:"3%"
                    },
                    {
                        data: 'LeaveAllocationNo',
                        name: 'LeaveAllocationNo',
                        width:"24%"
                    },
                    {
                        data: 'Type',
                        name: 'Type',
                        width:"23%"
                    },
                    {
                        data: 'Date',
                        name: 'Date',
                        width:"23%"
                    },
                    {
                        data: 'DisplayStatus',
                        name: 'DisplayStatus',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Draft"){
                                return '<span class="badge bg-secondary bg-glow">'+data+'</span>';
                            }
                            else if(data == "Pending"){
                                return '<span class="badge bg-warning bg-glow">'+data+'</span>';
                            }
                            else if(data == "Verified"){
                                return '<span class="badge bg-primary bg-glow">'+data+'</span>';
                            }
                            else if(data == "Approved"){
                                return '<span class="badge bg-success bg-glow">'+data+'</span>';
                            }
                            else if(data == "Void" || data == "Void(Draft)" || data == "Void(Pending)" || data == "Void(Verified)" || data == "Void(Approved)"){
                                return '<span class="badge bg-danger bg-glow">'+data+'</span>';
                            }
                            else{
                                return '<span class="badge bg-dark bg-glow">'+data+'</span>';
                            }
                        },
                        width:"23%"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        width:"4%"
                    },
                ],
                drawCallback: function(settings) {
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
                    $('#leaveAllocDiv').show();
                },
            });
            $("#manageleaveallocmodal").modal('show');
        }

        $('#addleavealloc').click(function(){
            $("#leavealloctbl > tbody").empty();
            $('.dataclass').html("");
            $('#leaveallocstatus').html("");
            $('#allocRecId').val("");
            $('#allocOperationType').val(1);
            $('#saveleaveallocbtn').text('Save');
            $('#saveleaveallocbtn').prop("disabled",false);
            $("#leavealloctitle").html("Add Leave Allocation");
            $("#leaveallocformmodal").modal('show');
        });

        $("#leaveadds").click(function() {
            ++i;
            ++m;
            j += 1;

            $("#leavealloctbl > tbody").append(`<tr>
                <td style="font-weight:bold;text-align:center;width:3%">${j}</td>
                <td style="display:none;"><input type="hidden" name="leaverow[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                <td style="width:19%"><select id="leavetype${m}" class="select2 form-control leavetype" onchange="leavetypeFn(this)" name="leaverow[${m}][LeaveType]"></select></td> 
                <td style="width:19%;"><input type="text" placeholder="Leave payment type" id="LeavePaymentType${m}" class="LeavePaymentType form-control" name="leaverow[${m}][LeavePaymentType]" readonly/></td>
                <td style="width:18%"><select id="leaveyear${m}" class="select2 form-control leaveyear" onchange="leaveyearFn(this)" name="leaverow[${m}][Year]"></select></td> 
                <td style="width:18%"><input type="number" placeholder="Leave Balance" id="leavebalance${m}" class="leavebalance form-control numeral-mask" name="leaverow[${m}][LeaveBalance]" onkeyup="TotalLeaveBalanceFn(this)" onkeypress="return ValidateNum(event);"/></td>
                <td style="width:19%;"><input type="text" placeholder="Write remark here..." id="Remark${m}" class="Remark form-control" name="leaverow[${m}][Remark]"/></td>
                <td style="width:4%;text-align:center;"><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
            </tr>`);

            var defaultoption = '<option selected disabled value=""></option>';
            var leavetypelist = $("#defaultleavetype > option").clone();
            $(`#leavetype${m}`).append(leavetypelist);
            $(`#leavetype${m}`).append(defaultoption);
            $(`#leavetype${m}`).select2({placeholder: "Select leave type here"});

            var yearlist = $("#defaultyear > option").clone();
            $(`#leaveyear${m}`).append(yearlist);
            $(`#leaveyear${m}`).append(defaultoption);
            $(`#leaveyear${m}`).select2({placeholder: "Select year here"});

            $(`#select2-leavetype${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
            $(`#select2-leaveyear${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
            $("#table-error").html("");
            renumberRows();
        });

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
            TotalLeaveBalanceFn(this);
            renumberRows();
            --i;
        });

        function renumberRows() {
            $('#leavealloctbl > tbody > tr').each(function(index, el) {
                $(this).children('td').first().text(++index);
            });
        }

        function leavetypeFn(ele){
            var idval = $(ele).closest('tr').find('.vals').val();
            var leavetypeval = $(`#leavetype${idval}`).val();
            var leaveyear = $(`#leaveyear${idval}`).val();
            var leavepaymenttype = $(`#defaultleavetype option[value="${leavetypeval}"]`).attr('data-ptype');

            if (isDuplicateCombination(leavetypeval, leaveyear, idval)) {
                $(`#leavetype${idval}`).val(null).trigger('change').select2
                ({
                    placeholder: "Select leave type here",
                });
                toastrMessage('error',"Duplicate leave type found with year","Error");
                $(`#select2-leavetype${idval}-container`).parent().css('background-color',errorcolor);
            }
            else{
                if(parseInt(leavetypeval) == parseInt(anualleaveid)){
                    $(`#leaveyear${idval} option[value="-"]`).remove(); 
                }
                else{
                    $(`#leaveyear${idval} option[value="-"]`).remove(); 
                    $(`#leaveyear${idval}`).append('<option value="-">-</option>');
                }
                $(`#LeavePaymentType${idval}`).val(leavepaymenttype);
                $(`#select2-leavetype${idval}-container`).parent().css('background-color',"white");
            }
        }

        function leaveyearFn(ele){
            var idval = $(ele).closest('tr').find('.vals').val();
            var leavetypeval = $(`#leavetype${idval}`).val();
            var leaveyear = $(`#leaveyear${idval}`).val();

            if (isDuplicateCombination(leavetypeval, leaveyear, idval)) {
                $(`#leaveyear${idval}`).val(null).trigger('change').select2
                ({
                    placeholder: "Select year here",
                });
                toastrMessage('error',"Duplicate year found with leave type","Error");
                $(`#select2-leaveyear${idval}-container`).parent().css('background-color',errorcolor);
            }
            else{
                $(`#select2-leaveyear${idval}-container`).parent().css('background-color',"white");
            }
        }

        function TotalLeaveBalanceFn(ele){
            var totalleave=0;
            var idval = $(ele).closest('tr').find('.vals').val();
            $.each($('#leavealloctbl').find('.leavebalance'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    totalleave += parseFloat($(this).val());
                }
            });
            $(`#leavebalance${idval}`).css("background","#FFFFFF");
            $('#totalleavebalance').html(parseFloat(totalleave) <= 0 ? '' : `${totalleave} day(s)`);
        }

        function isDuplicateCombination(firstValue, secondValue, currentRow) {
            if (!firstValue || !secondValue) {
                return false; // Skip check if either value is empty
            }

            let isDuplicate = false;
            let count = 0;

            $('#leavealloctbl > tbody > tr').each(function () {
                if ($(this).is(currentRow)) return;

                let first = $(this).find('.leavetype').val();
                let second = $(this).find('.leaveyear').val();

                if (first === firstValue && second === secondValue) {
                    count++;
                }
            });

            return count > 1;
        }

        $(document).on('keypress', '.leavebalance', function () {
            const char = String.fromCharCode(e.which);

            // Allow only digits and one dot
            if (!/[0-9.]/.test(char)) {
                e.preventDefault();
            }

            // Prevent multiple dots
            if (char === '.' && $(this).val().includes('.')) {
                e.preventDefault();
            }
        });

        // Final validation on blur
        $(document).on('blur', '.leavebalance', function () {
            const val = $(this).val();
            const num = parseFloat(val);

            // Allow empty
            if (val === '') return;

            // Allow whole numbers and .5 fractions
            const isValid = Number.isInteger(num) || (num % 1 === 0.5);

            if (!isValid) {
                $(this).val("");
                toastrMessage('error',"Only natural numbers or X.5 values are allowed","Error");
                TotalLeaveBalanceFn(this);
                $(this).css("background",errorcolor);
            }
        });

        $('#saveleaveallocbtn').click(function() {
            var optype = $("#allocOperationType").val();
            var registerForm = $("#LeaveAllocationForm");
            var formData = registerForm.serialize();
            $.ajax({
                url: "{{url('saveLeaveAllocation')}}",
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
                        $('#saveleaveallocbtn').text('Saving...');
                        $('#saveleaveallocbtn').prop("disabled", true);
                    }
                    else if(parseFloat(optype)==2){
                        $('#saveleaveallocbtn').text('Updating...');
                        $('#saveleaveallocbtn').prop("disabled", true);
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
                    if(data.errorsv2){
                        $('#leavealloctbl > tbody > tr').each(function () {
                            let leavetype = $(this).find('.leavetype').val();
                            let leaveyear = $(this).find('.leaveyear').val();
                            let leavebalance = $(this).find('.leavebalance').val();
                            let rowind = $(this).find('.vals').val();

                            if(isNaN(parseFloat(leavetype))||parseFloat(leavetype)==0){
                                $(`#select2-leavetype${rowind}-container`).parent().css('background-color',errorcolor);
                            }
                            if(isNaN(parseFloat(leaveyear))||parseFloat(leaveyear)==0){
                                $(`#select2-leaveyear${rowind}-container`).parent().css('background-color',errorcolor);
                            }
                            if(leavebalance != undefined){
                                if(isNaN(parseFloat(leavebalance))||parseFloat(leavebalance)==0){
                                    $(`#leavebalance${rowind}`).css("background", errorcolor);
                                }
                            }
                        });

                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled", false);
                        }
                        toastrMessage('error',"Please insert valid data on highlighted fields!","Error");
                    }
                    else if(data.emptyerror){
                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        $("#table-error").html("Please add leave type here");
                        toastrMessage('error',"Please add atleast one leave type","Error");
                    } 
                    else if(data.duplicaterr){
                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        toastrMessage('error',"Duplicate leave type and year found </br>----------------</br>"+data.errors,"Error");
                        
                    } 
                    else if(data.negerror){
                        $.each(data.rowids, function(index, rowno) {
                            $(`#select2-leavetype${rowno}-container`).parent().css('background-color',errorcolor);
                            $(`#select2-leaveyear${rowno}-container`).parent().css('background-color',errorcolor);
                            $(`#leavebalance${rowno}`).css("background", errorcolor);
                        });

                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        toastrMessage('error',"The highlighted record cannot be edited because it has dependent records linked to it","Error");
                    } 
                    else if (data.dberrors) {
                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.success){
                        if(parseFloat(optype)==1){
                            $('#saveleaveallocbtn').text('Save');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#saveleaveallocbtn').text('Update');
                            $('#saveleaveallocbtn').prop("disabled",false);
                        }
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#leaveallocformmodal").modal('hide');
                    }
                }
            });
        });

        function infoLeaveAllocFn(recordId){
            var colors = "";
            var lidata = "";
            $('#leaveallocTblDiv').hide();
            $.ajax({
                type: "get",
                url: "{{url('showleavealloc')}}"+'/'+recordId,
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
                
                success: function (data) {
                    $('#allocDetRecId').val(recordId);
                    $(".actionpropbtn").hide();
                    $.each(data.allocdata, function(key, value) {
                        $("#leavealloctypelbl").html(value.Type);
                        $("#leaveallocdate").html(value.Date);
                        $("#recordCountVal").val(value.RecordCount);
                    
                        if(value.Status === "Draft"){
                            $("#changetopending").show();
                            colors = "#A8AAAE";
                        }
                        else if(value.Status==="Pending"){
                            $("#backtodraft").show();
                            $("#verifyleavealloc").show();
                            colors = "#f6c23e";
                        }
                        else if(value.Status==="Verified"){
                            $("#approveleavealloc").show();
                            $("#backtopending").show();
                            colors = "#7367F0";
                        }
                        else if(value.Status==="Approved"){
                            $("#backtoverify").show();
                            colors = "#1cc88a";
                        }
                        else{
                            $("#changetopending").hide();
                            $("#verifyleavealloc").hide();
                            $("#approveleavealloc").hide();
                            colors = "#e74a3b";
                            //$("#statustitles").html("<span style='color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b;font-size:16px;'>"+value.DocumentNumber+"     |     "+value.Status+"("+value.OldStatus+")</span>");
                        }
                        $("#leaveallocinfostatus").html(`<span style='color:${colors};font-weight:bold;text-shadow;1px 1px 10px ${colors};font-size:16px;'>${value.LeaveAllocationNo}     ,     ${value.Status}</span>`);
                    });

                    $.each(data.activitydata, function(key, value) {
                        var classes="";
                        var reasonbody="";
                        if(value.action == "Edited" || value.action == "Change to Pending"){
                            classes="warning";
                        }
                        else if(value.action == "Verified"){
                            classes="primary";
                        }
                        else if(value.action == "Created" || value.action == "Back to Draft" || value.action == "Undo Void" || value.action == "Back to Pending" || value.action == "Back to Verify"){
                            classes="secondary";
                        }
                        else if(value.action == "Approved"){
                            classes="success";
                        }
                        else if(value.action == "Void"){
                            classes="danger";
                        }

                        if(value.reason!=null && value.reason!=""){
                            reasonbody='</br><span class="text-muted"><b>Reason:</b> '+value.reason+'</span>';
                        }
                        else{
                            reasonbody="";
                        }
                        lidata+='<li class="timeline-item"><span class="timeline-point timeline-point-'+classes+' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">'+value.action+'</h6><span class="text-muted"><i class="fa-regular fa-user"></i> '+value.FullName+'</span>'+reasonbody+'</br><span class="text-muted"><i class="fa-regular fa-clock"></i> '+value.time+'</span></div></li>';
                    });
                    $("#leaveallocactiondiv").empty();
                    $('#leaveallocactiondiv').append(lidata);
                }
            });

            showDetailAllocData(recordId);
            $(".infoleavealloc").collapse('show');
        }

        function showDetailAllocData(recordId){
            $('#leaveallocTbl').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging:false,
                searching:true,
                info:false,
                searchHighlight: true,
                "order": [[ 0, "asc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/showEmpLeaveAlloc/'+recordId,
                    type: 'POST',
                    dataType: "json",
                    
                },
                columns: [
                    { data:'DT_RowIndex', width:'3%'},
                    { data: 'LeaveType', name: 'LeaveType', width:'20%'},
                    { data: 'LeavePaymentType', name: 'LeavePaymentType', width:'19%'},
                    { data: 'Year', name: 'Year', width:'19%'},
                    { data: 'LeaveBalance', name: 'LeaveBalance', width:'19%'},
                    { data: 'Remark', name: 'Remark', width:'20%'},    
                ],
                "footerCallback": function ( row, data, start, end, display ) {
                    var api = this.api(),data;
                    // Remove the formatting to get integer data for summation
                    var intVal = function ( i ) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '')*1 :
                            typeof i === 'number' ?
                                i : 0;
                    };

                    var totaldays = api
                    .column(4)
                    .data()
                    .reduce( function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0 );

                    $('#totaldaysLbl').html(parseFloat(totaldays) <= 0 ? '' : `${totaldays} day(s)`);
                },
                drawCallback: function(settings) {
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
                    $('#leaveallocTblDiv').show();
                },
            });
            $("#leaveallocinfomodal").modal('show');
        }

        function editLeaveAllocFn(recordId){
            var colors="";
            $('.dataclass').html("");
            $('#allocOperationType').val(2);

            $.ajax({
                type: "get",
                url: "{{url('showleavealloc')}}"+'/'+recordId,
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
                complete: function() {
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
                
                success: function (data) {
                    $('#allocRecId').val(recordId);
                    $("#leavealloctbl > tbody").empty();
                    $.each(data.allocdata, function(key, value) {
                        if(value.Status === "Draft"){
                            colors = "#A8AAAE";
                        }
                        else if(value.Status==="Pending"){
                            colors = "#f6c23e";
                        }
                        else if(value.Status==="Verified"){
                            colors = "#7367F0";
                        }
                        else if(value.Status==="Approved"){
                            colors = "#1cc88a";
                        }
                        else{
                            colors = "#e74a3b";
                        }
                        $("#leaveallocstatus").html(`<span style='color:${colors};font-weight:bold;text-shadow;1px 1px 10px ${colors};font-size:16px;'>${value.LeaveAllocationNo}     ,     ${value.Status}</span>`);
                    });

                    $.each(data.leavetypedata, function(key, value) {
                        ++i;
                        ++j;
                        ++m;

                        $("#leavealloctbl > tbody").append(`<tr>
                            <td style="font-weight:bold;text-align:center;width:3%">${j}</td>
                            <td style="display:none;"><input type="hidden" name="leaverow[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                            <td style="width:19%"><select id="leavetype${m}" class="select2 form-control leavetype" onchange="leavetypeFn(this)" name="leaverow[${m}][LeaveType]"></select></td> 
                            <td style="width:19%;"><input type="text" placeholder="Leave payment type" id="LeavePaymentType${m}" class="LeavePaymentType form-control" name="leaverow[${m}][LeavePaymentType]" readonly/></td>
                            <td style="width:18%"><select id="leaveyear${m}" class="select2 form-control leaveyear" onchange="leaveyearFn(this)" name="leaverow[${m}][Year]"></select></td> 
                            <td style="width:18%"><input type="number" placeholder="Leave Balance" id="leavebalance${m}" class="leavebalance form-control numeral-mask" name="leaverow[${m}][LeaveBalance]" value="${value.LeaveBalance}" onkeyup="TotalLeaveBalanceFn(this)" onkeypress="return ValidateNum(event);"/></td>
                            <td style="width:19%;"><input type="text" placeholder="Write remark here..." id="Remark${m}" class="Remark form-control" name="leaverow[${m}][Remark]" value="${value.Remark}"/></td>
                            <td style="width:4%;text-align:center;"><button id="remove-btn${m}" type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF;display:none;"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                        </tr>`);

                        var defaultleavetype = `<option selected value="${value.hr_leavetypes_id}">${value.LeaveType}</option>`;
                        var defaultyear = `<option selected value="${value.Year}">${value.Year}</option>`;
                        var leavepaymenttype = $(`#defaultleavetype option[value="${value.hr_leavetypes_id}"]`).attr('data-ptype');

                        if(parseInt(value.RecordCount) == 0){
                            var leavetypelist = $("#defaultleavetype > option").clone();
                            $(`#leavetype${m}`).append(leavetypelist);
                            $(`#leavetype${m} option[value="${value.hr_leavetypes_id}"]`).remove(); 

                            var yearlist = $("#defaultyear > option").clone();
                            $(`#leaveyear${m}`).append(yearlist);
                            $(`#leaveyear${m} option[value="${value.Year}"]`).remove(); 
                            $(`#remove-btn${m}`).show();
                        }
                        $(`#leavetype${m}`).append(defaultleavetype);
                        $(`#leavetype${m}`).select2({placeholder: "Select leave type here"});

                        $(`#leaveyear${m}`).append(defaultyear);
                        $(`#leaveyear${m}`).select2({placeholder: "Select year here"});
                        $(`#LeavePaymentType${m}`).val(leavepaymenttype);

                        $(`#select2-leavetype${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                        $(`#select2-leaveyear${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                        TotalLeaveBalanceFn(m);
                        renumberRows();
                    });
                }
            });
            $('#saveleaveallocbtn').text('Update');
            $('#saveleaveallocbtn').prop("disabled",false);
            $("#leavealloctitle").html("Edit Leave Allocation");
            $("#leaveallocformmodal").modal('show');
        }

        function voidLeaveAllocFn(recordId,recordCount){
            if(parseInt(recordCount) > 0){
                toastrMessage('error',"This record cannot be voided because it has dependent records linked to it","Error");
            }
            else if(parseInt(recordCount) == 0){
                $('#Reason').val("");
                $('#voidid').val(recordId);
                $('#voidbtn').text('Void');
                $('#voidbtn').prop("disabled",false);
                $("#voidleaveallocmodal").modal('show');
            }
        }

        $('#voidbtn').click(function() {
            var registerForm = $("#voidreasonform");
            var formData = registerForm.serialize();

            $.ajax({
                url: "{{url('voidLeaveAllocation')}}",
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
                    $('#voidbtn').text('Voiding...');
                    $('#voidbtn').prop("disabled", true);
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
                    $('#voidbtn').text('Void');
                    $('#voidbtn').prop("disabled", false);
                },
                success: function(data) {
                    if(data.errors) {
                        if (data.errors.Reason) {
                            $('#void-error').html(data.errors.Reason[0]);
                        }
                        $('#voidbtn').text('Void');
                        $('#voidbtn').prop("disabled", false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if(data.voidError) {
                        $('#voidbtn').text('Void');
                        $('#voidbtn').prop("disabled",false);
                        toastrMessage('error',"Record can not be void because other records are linked with this record","Error");
                    }
                    else if(data.dberrors) {
                        $('#voidbtn').text('Void');
                        $('#voidbtn').prop("disabled",false);
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.success){
                        $('#voidbtn').text('Void');
                        $('#voidbtn').prop("disabled",false);
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#voidleaveallocmodal").modal('hide');
                    }
                }
            });

        });

        function voidReason() {
            $('#void-error').html("");
        }

        function undoVoidLeaveAllocFn(recordId,recordCount){
            $('#undovoidid').val(recordId);
            $('#undovoidleaveallocbtn').text('Undo Void');
            $('#undovoidleaveallocbtn').prop("disabled",false);
            $("#undovoidmodal").modal('show');
        }

        $('#undovoidleaveallocbtn').click(function() {
            var deleteForm = $("#undovoidform");
            var formData = deleteForm.serialize();
            $.ajax({
                url: '/undoVoidLeaveAlloc',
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
                    $('#undovoidleaveallocbtn').text('Changing...');
                    $('#undovoidleaveallocbtn').prop("disabled", true);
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
                    if(data.duplicaterr){
                        $('#undovoidleaveallocbtn').text('Undo Void');
                        $('#undovoidleaveallocbtn').prop("disabled",false);
                        $("#undovoidmodal").modal('hide');
                        toastrMessage('error',"Duplicate leave type and year found </br>----------------</br>"+data.errors,"Error");
                        
                    } 
                    else if (data.dberrors) {
                        $('#undovoidleaveallocbtn').text('Undo Void');
                        $('#undovoidleaveallocbtn').prop("disabled",false);
                        $("#undovoidmodal").modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        $('#undovoidleaveallocbtn').text('Undo Void');
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#undovoidmodal").modal('hide');
                    }
                }
            });
        });

        function getPendingInfoConf() {
            var stid = $('#allocDetRecId').val();
            $('#pendingid').val(stid);
            $('#changetopendingmodal').modal('show');
            $('#pendingbtn').prop("disabled", false);
            $('#pendingbtn').text("Change to Pending");
        }

        $('#pendingbtn').click(function() {
            var pendingForm = $("#changetopendingform");
            var formData = pendingForm.serialize();
            $.ajax({
                url: '/changeToPendingLeaveAlloc',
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
                    $('#pendingbtn').text('Changing...');
                    $('#pendingbtn').prop("disabled", true);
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
                        $('#pendingbtn').text('Change to Pending');
                        $('#pendingbtn').prop("disabled",false);
                        $("#changetopendingmodal").modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        $('#pendingbtn').text('Change to Pending');
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#changetopendingmodal").modal('hide');
                        $("#leaveallocinfomodal").modal('hide');
                    }
                }
            });
        });

        function backToDraftFn() {
            var stid = $('#allocDetRecId').val();
            $('#commentid').val(stid);
            $('#Comment').val("");
            $('#comment-error').html("");
            $('#backtodraftbtn').text("Back to Draft");
            $('#backtodraftbtn').prop("disabled", false);
            $('#backtodraftmodal').modal('show');
        }

        function commentValFn() {
            $('#comment-error').html("");
        }

        $("#backtodraftbtn").click(function() {
            var registerForm = $("#backtodraftform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/backToDraftLeaveAlloc',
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

                    $('#backtodraftbtn').text('Changing...');
                    $('#backtodraftbtn').prop("disabled", true);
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
                    $('#backtodraftbtn').text('Back to Draft');
                    $('#backtodraftbtn').prop("disabled", false);
                },

                success: function(data) {
                    if (data.errors) {
                        if (data.errors.Comment) {
                            $('#comment-error').html(data.errors.Comment[0]);
                        }
                        $('#backtodraftbtn').text('Back to Draft');
                        $('#backtodraftbtn').prop("disabled",false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if (data.dberrors) {
                        $('#backtodraftbtn').text('Back to Draft');
                        $('#backtodraftbtn').prop("disabled",false);
                        $('#backtodraftmodal').modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.statuserror){
                        $('#backtodraftbtn').text('Back to Draft');
                        $('#backtodraftbtn').prop("disabled",false);
                        $('#backtodraftmodal').modal('hide');
                        toastrMessage('error',"Leave allocation status should be on Pending","Error");
                    }
                    else if(data.success){
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $('#backtodraftmodal').modal('hide');
                        $('#leaveallocinfomodal').modal('hide');
                    }
                }
            });
        });

        function getCheckInfoConf() {
            var stid = $('#allocDetRecId').val();
            $('#checkedid').val(stid);
            $('#checkedbtn').text("Verify");
            $('#checkedbtn').prop("disabled", false);
            $('#verifymodal').modal('show');
        }

        $('#checkedbtn').click(function() {
            var verifyForm = $("#verifyleaveallocform");
            var formData = verifyForm.serialize();
            $.ajax({
                url: '/verifyLeaveAlloc',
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
                    $('#checkedbtn').text('Verifying...');
                    $('#checkedbtn').prop("disabled", true);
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
                    $('#checkedbtn').text('Verify');
                    $('#checkedbtn').prop("disabled",false);
                },
                success: function(data) {
                    if (data.dberrors) {
                        $('#checkedbtn').text('Verify');
                        $('#checkedbtn').prop("disabled",false);
                        $("#verifymodal").modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#verifymodal").modal('hide');
                        $("#leaveallocinfomodal").modal('hide');
                    }
                }
            });
        });

        function backToPendingFn(){
            var stid = $('#allocDetRecId').val();
            $('#backtopendingid').val(stid);
            $('#BackToPendingComment').val("");
            $('#backtopending-error').html("");
            $('#backtopendingbtn').text("Back to Pending");
            $('#backtopendingbtn').prop("disabled", false);
            $('#backtopendingmodal').modal('show');
        }

        function backToPenValFn() {
            $('#backtopending-error').html("");
        }

        $("#backtopendingbtn").click(function() {
            var registerForm = $("#backtopendingform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/backToPendingLeaveAlloc',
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

                    $('#backtopendingbtn').text('Changing...');
                    $('#backtopendingbtn').prop("disabled", true);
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
                    $('#backtopendingbtn').text('Back to Pending');
                    $('#backtopendingbtn').prop("disabled", false);
                },

                success: function(data) {
                    if (data.errors) {
                        if (data.errors.BackToPendingComment) {
                            $('#backtopending-error').html(data.errors.BackToPendingComment[0]);
                        }
                        $('#backtopendingbtn').text('Back to Pending');
                        $('#backtopendingbtn').prop("disabled",false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if (data.dberrors) {
                        $('#backtopendingbtn').text('Back to Pending');
                        $('#backtopendingbtn').prop("disabled",false);
                        $('#backtopendingmodal').modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.statuserror){
                        $('#backtopendingbtn').text('Back to Pending');
                        $('#backtopendingbtn').prop("disabled",false);
                        $('#backtopendingmodal').modal('hide');
                        toastrMessage('error',"Leave allocation status should be on Pending","Error");
                    }
                    else if(data.success){
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $('#backtopendingmodal').modal('hide');
                        $('#leaveallocinfomodal').modal('hide');
                    }
                }
            });
        });

        function getApproveInfo() {
            var stid = $('#allocDetRecId').val();
            $('#approveid').val(stid);
            $('#approveleaveallocbtn').text("Approve");
            $('#approveleaveallocbtn').prop("disabled", false);
            $('#approvemodal').modal('show');
        }

        $('#approveleaveallocbtn').click(function() {
            var approveForm = $("#approveform");
            var formData = approveForm.serialize();
            $.ajax({
                url: '/approveLeaveAlloc',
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
                    $('#approveleaveallocbtn').text('Approving...');
                    $('#approveleaveallocbtn').prop("disabled", true);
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
                    $('#approveleaveallocbtn').text('Approve');
                    $('#approveleaveallocbtn').prop("disabled",false);
                },
                success: function(data) {
                    if (data.dberrors) {
                        $('#approveleaveallocbtn').text('Approve');
                        $('#approveleaveallocbtn').prop("disabled",false);
                        $("#approvemodal").modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        $("#approvemodal").modal('hide');
                        $("#leaveallocinfomodal").modal('hide');
                    }
                }
            });
        });

        function backToVerifyFn(){
            var recordCnt = parseInt($('#recordCountVal').val()) > 0 ? $('#recordCountVal').val() : 0;
            if(parseInt(recordCnt) > 0){
                toastrMessage('error',"This record cannot be reverted to <b>Verified</b> because it has linked dependent records","Error");
            }
            else if(parseInt(recordCnt) == 0){
                var stid = $('#allocDetRecId').val();
                $('#backtoverifyid').val(stid);
                $('#BackToVerifyComment').val("");
                $('#backtoverify-error').html("");
                $('#backtoverifybtn').text("Back to Verify");
                $('#backtoverifybtn').prop("disabled", false);
                $('#backtoverifymodal').modal('show');
            }
        }

        function backToVerfifyFn() {
            $('#backtoverify-error').html("");
        }

        $("#backtoverifybtn").click(function() {
            var registerForm = $("#backtoverifyform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/backToVerifyLeaveAlloc',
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

                    $('#backtoverifybtn').text('Changing...');
                    $('#backtoverifybtn').prop("disabled", true);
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
                    $('#backtoverifybtn').text('Back to Verify');
                    $('#backtoverifybtn').prop("disabled", false);
                },

                success: function(data) {
                    if (data.errors) {
                        if (data.errors.BackToVerifyComment) {
                            $('#backtoverify-error').html(data.errors.BackToVerifyComment[0]);
                        }
                        $('#backtoverifybtn').text('Back to Verify');
                        $('#backtoverifybtn').prop("disabled",false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if (data.dberrors) {
                        $('#backtoverifybtn').text('Back to Verify');
                        $('#backtoverifybtn').prop("disabled",false);
                        $('#backtoverifymodal').modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.statuserror){
                        $('#backtoverifybtn').text('Back to Verify');
                        $('#backtoverifybtn').prop("disabled",false);
                        $('#backtoverifymodal').modal('hide');
                        toastrMessage('error',"Leave allocation status should be on Approved","Error");
                    }
                    else if(data.success){
                        var oTable = $('#leavealloctable').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $('#backtoverifymodal').modal('hide');
                        $('#leaveallocinfomodal').modal('hide');
                    }
                }
            });
        });

        //---------------- Leave Allocation End-----------------

        //---------------- Payroll Setting Start-----------------
        function payrollSettingFn(recordId){
            var usecustomizedsal = "";
            $('#payrollEmpId').val(recordId);
            $('#addearningbtn').hide();
            $('#adddeductionbtn').hide();
            $.ajax({
                type: "get",
                url: "{{url('showemployee')}}"+'/'+recordId,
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
                complete: function(settings) {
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
                success: function (data) {
                    
                    usecustomizedsal=data.usenegsalary;
                    $.each(data.employeedata, function(key, value) {
                        $('#employeenamepayrollsett').html(value.name);
                        $('#departmentpayrollsett').html(`<i class="fa-solid fa-landmark"></i> ${value.DepartmentName}`);
                        $('#positionpayrollsett').html(`<i class="fa-solid fa-up-down-left-right"></i> ${value.PositionName}`);
                    
                        if(value.ActualPicture != null || value.BiometricPicture != null){
                            $('#employeepicpayrollsett').attr("src",value.ActualPicture!=null ? `../../../storage/uploads/HrEmployee/${value.ActualPicture}` : `../../../storage/uploads/BioEmployee/${value.BiometricPicture}`);
                        }
                        if(value.ActualPicture === null && value.BiometricPicture === null){
                            $('#employeepicpayrollsett').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
                        }

                        //----------
                        if(parseInt(value.salaries_id) == 1){
                            $('#salarydynamictable').hide();
                            $('#savebuttonpayrollsett').text('Save');
                            $('#payrollOperationType').val(1);
                            $('#payrollSalaryId').val("");
                            $('#UseCustomizedSalary').val(null).select2({
                                placeholder:"Select here...",
                                minimumResultsForSearch: -1
                            });
                            $('#salarycontainer').hide();
                        }
                        else if(parseInt(value.salaries_id) > 1){
                            $('#salarydynamictable').show();
                            $('#savebuttonpayrollsett').text('Update');
                            $('#payrollOperationType').val(2);
                            $('#payrollSalaryId').val(value.salaries_id);
                        
                            if(parseInt(usecustomizedsal)==0){
                                $('#Salary').select2('destroy');
                                $('#Salary').val(value.salaries_id).select2();
                                $('#salarycontainer').show();
                            }
                            else if(parseInt(usecustomizedsal)==1){
                                $('#Salary').select2('destroy');
                                $('#Salary').val(value.salaries_id).select2();
                                $('#salarycontainer').hide();
                            }

                            $('#monthly_work_hour').val(value.monthly_work_hour);
                            $('#PaymentType').select2('destroy');
                            $('#PaymentType').val(value.PaymentType).trigger('change').select2({
                                minimumResultsForSearch: -1
                            });
                            $('#PaymentPeriod').select2('destroy');
                            $('#PaymentPeriod').val(value.PaymentPeriond).trigger('change').select2({
                                minimumResultsForSearch: -1
                            });
                            $('#Bank').select2('destroy');
                            $('#Bank').val(value.banks_id).select2({dropdownCssClass : 'commprp',});
                            $('#BankAccountNumber').val(value.BankAccountNumber);
                            $('#ProvidentFundAccount').val(value.ProvidentFundAccount);
                            $('#PensionNumber').val(value.PensionNumber);
                            $('#UseCustomizedSalary').select2('destroy');
                            $('#UseCustomizedSalary').val(value.UpdateSalaryFlag).select2({
                                minimumResultsForSearch: -1
                            });

                            $('#savebuttonpayrollsett').prop("disabled",false);
                            $('#PayrollMemo').val(value.PayrollMemo);
                            $('#EmployeePension').val(value.PensionPercent);
                            $('#CompanyPension').val(value.CompanyPensionPercent);
                            salaryFetchFn(value.salaries_id);
                        }
                    });
                    $('.payroll-class').html("");
                }
            });

            $("#managepayrollsettingmodal").modal('show');
        }

        function appendDefaultSalaryComp(){
            var earningdefaultdata = $("#earningSalaryTypeDefault > option").clone();
            var deductiondefaultdata = $("#deductionSalaryTypeDefault > option").clone();
            var earningId = [1];
            var deductionId = [2,3];

            $("#earningDynamicTable > tbody").empty();
            $("#deductionDynamicTable > tbody").empty();

            $.each(earningId, function(eindex, evalue) {
                var rowindex = ++eindex;
                $("#earningDynamicTable > tbody").append(`<tr>
                    <td style="font-weight:bold;width:3%;text-align:center;">${rowindex}</td>
                    <td style="display:none;"><input type="hidden" name="erow[${rowindex}][evals]" id="evals${rowindex}" class="evals form-control" readonly="true" style="font-weight:bold;" value="${rowindex}"/></td>
                    <td style="width:25%"><select id="SalaryType${rowindex}" class="select2 form-control SalaryType" onchange="salaryTypeFn(this)" name="erow[${rowindex}][SalaryType]"></select></td>
                    <td style="width:16%"><input type="number" placeholder="Taxable Earning" id="Taxable${rowindex}" class="Taxable form-control numeral-mask" name="erow[${rowindex}][Taxable]" onkeypress="return ValidateNum(event);" onkeyup="taxableFn(this)"/></td>
                    <td style="width:16%"><input type="number" placeholder="Non-Taxable Earning" id="NonTaxable${rowindex}" class="NonTaxable form-control numeral-mask" name="erow[${rowindex}][NonTaxable]" onkeypress="return ValidateNum(event);" onkeyup="nonTaxableFn(this)"/></td>
                    <td style="width:16%"><input type="number" placeholder="Total Earning" id="TotalEarning${rowindex}" class="TotalEarning form-control numeral-mask" name="erow[${rowindex}][TotalEarning]" readonly style="font-weight:bold" onkeypress="return ValidateNum(event);"/></td>
                    <td style="width:19%;"><input type="text" placeholder="Remark" id="Remark${rowindex}" class="Remark form-control" name="erow[${rowindex}][Remark]"/></td>
                    <td style="width:5%;"></td>
                    <td style="display:none;"><input type="hidden" name="erow[${rowindex}][NonTaxableDef]" id="NonTaxableDef${rowindex}" class="NonTaxableDef form-control" readonly="true" style="font-weight:bold;"/></td>
                </tr>`);

                var name = $(`#earningSalaryTypeDefault option[value="${evalue}"]`).attr('data-text');
                var nontaxableamnt = $(`#earningSalaryTypeDefault option[value="${evalue}"]`).attr('data-nontaxable');
                $(`#SalaryType${rowindex}`).append(`<option selected value="${evalue}">${name}</option>`);
                $(`#SalaryType${rowindex}`).select2({placeholder: "Select salary type",minimumResultsForSearch: -1});
                
                $(`#NonTaxable${rowindex}`).val(nontaxableamnt);
                $(`#NonTaxableDef${rowindex}`).val(nontaxableamnt);
                $(`#NonTaxable${rowindex}`).prop("readonly", parseFloat(nontaxableamnt) > 0 ? false : true);
                $(`#select2-SalaryType${rowindex}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
            });

            $.each(deductionId, function(dindex, dvalue) {
                var rowindex = ++dindex;
                $("#deductionDynamicTable > tbody").append(`<tr>
                    <td style="font-weight:bold;width:3%;text-align:center;">${rowindex}</td>
                    <td style="display:none;"><input type="hidden" name="drow[${rowindex}][dvals]" id="dvals${rowindex}" class="dvals form-control" readonly="true" style="font-weight:bold;" value="${rowindex}"/></td>
                    <td style="width:31%"><select id="SalaryTypeDed${rowindex}" class="select2 form-control SalaryTypeDed" onchange="salaryTypeDedFn(this)" name="drow[${rowindex}][SalaryTypeDed]"></select></td>
                    <td style="width:31%">
                        <div class="input-group">
                            <input type="number" placeholder="Deduction Amount" id="DedAmount${rowindex}" class="DedAmount form-control numeral-mask" name="drow[${rowindex}][DedAmount]" readonly onkeypress="return ValidateNum(event);" value="0.00" step="any" style="width:55%;"/>
                            <input type="text" id="TaxPercentInp${rowindex}" class="TaxPercentInp form-control numeral-mask" name="drow[${rowindex}][TaxPercentInp]" readonly style="width:40%;"/>  
                            <i id="DedAmountInfo${rowindex}" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                        </div> 
                    </td>
                    <td style="width:30%;"><input type="text" placeholder="Remark" id="RemarkDed${rowindex}" class="RemarkDed form-control" name="drow[${rowindex}][Remark]"/></td>
                    <td style="width:5%;"></td>
                    <td style="display:none;"><input type="number" placeholder="Tax Percent" id="TaxPercent${rowindex}" class="TaxPercent form-control numeral-mask" name="drow[${rowindex}][TaxPercent]" readonly/></td>
                    <td style="display:none;"><input type="number" placeholder="Deduction" id="Deduction${rowindex}" class="Deduction form-control numeral-mask" name="drow[${rowindex}][Deduction]" readonly/></td>
                </tr>`);

                var name = $(`#deductionSalaryTypeDefault option[value="${dvalue}"]`).attr('data-text');
                $(`#SalaryTypeDed${rowindex}`).append(`<option selected value="${dvalue}">${name}</option>`);
                $(`#SalaryTypeDed${rowindex}`).select2({placeholder: "Select salary type",minimumResultsForSearch: -1});
                $(`#select2-SalaryTypeDed${rowindex}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
            });

            nonTaxableFn(this);
            taxableFn(this);
            calculateGrandTotal();
            calculateTotalDeduction();
            
        }

        function nonTaxableFn(ele){
            var idval = $(ele).closest('tr').find('.evals').val();
            var nontaxablehidden = $(`#NonTaxableDef${idval}`).val();
            var nontaxable = $(`#NonTaxable${idval}`).val();
            var taxable = $(`#Taxable${idval}`).val();
            var totalnontaxable = 0;

            nontaxable = nontaxable == '' ? 0 : nontaxable;
            nontaxablehidden = nontaxablehidden == '' ? 0 : nontaxablehidden;
            taxable = taxable == '' ? 0 : taxable;

            if(parseFloat(nontaxable) > parseFloat(nontaxablehidden)){
                $(`#NonTaxable${idval}`).val(nontaxablehidden);
                toastrMessage('error',`Non-Taxable amount can not be greater than <b>${nontaxablehidden}</b>`,"Error");
            }

            $.each($('#earningDynamicTable').find('.NonTaxable'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    totalnontaxable += parseFloat($(this).val());
                }
            });

            calculateTotal(idval);

            $(`#summnontaxableearning`).html(numformat(parseFloat(totalnontaxable).toFixed(2)));
            $(`#totalnontaxable`).html(numformat(parseFloat(totalnontaxable).toFixed(2)));
            $(`#summnontaxableearningInp`).val(parseFloat(totalnontaxable).toFixed(2));
            calculateGrandTotal();
            calculateTotalDeduction();
            $('#NonTaxable'+idval).css("background","white");
        }

        function nonTaxableKeyFn(ele){
            var idval = $(ele).closest('tr').find('.evals').val();
            $(`#Taxable${idval}`).val("");
            nonTaxableFn(this);
            taxableFn(this);
            calculateTotal(idval);
            calculateGrandTotal();
            calculateTotalDeduction();
        }

        function taxableFn(ele){
            var idval = $(ele).closest('tr').find('.evals').val();
            var nontaxablehidden = $(`#NonTaxableDef${idval}`).val();
            var nontaxable = $(`#NonTaxable${idval}`).val();
            var taxable = $(`#Taxable${idval}`).val();
            var totaltaxable = 0;
            var taxrate = 0;
            var taxpercent = 0;
            var incometax = 0;
            var deductionamount = 0;

            nontaxable = nontaxable == '' ? 0 : nontaxable;
            nontaxablehidden = nontaxablehidden == '' ? 0 : nontaxablehidden;
            taxable = taxable == '' ? 0 : taxable;

            calculateTotal(idval);

            $.each($('#earningDynamicTable').find('.Taxable'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    totaltaxable += parseFloat($(this).val());
                }
            });

            if (!isNaN(totaltaxable)) {
                $.each(taxRanges, function(i, range) {
                    if (parseFloat(totaltaxable) >= parseFloat(range.min) && parseFloat(totaltaxable) <= parseFloat(range.max)) {
                        taxrate = range.tax;
                        deductionamount = range.deduction;
                        return false; // break loop
                    }
                });
            }

            taxpercent = parseFloat(taxrate / 100).toFixed(2);
            incometax = parseFloat((totaltaxable * taxpercent) - deductionamount).toFixed(2);

            $(`#summtaxableearning`).html(numformat(parseFloat(totaltaxable).toFixed(2)));
            $(`#totaltaxable`).html(numformat(parseFloat(totaltaxable).toFixed(2)));
            $(`#summtaxableearningInp`).val(parseFloat(totaltaxable).toFixed(2));
            $(`#DedAmount1`).val(parseFloat(incometax).toFixed(2));
            $(`#TaxPercent1`).val(parseFloat(taxrate).toFixed(2));
            $(`#TaxPercentInp1`).val(`${parseFloat(taxrate).toFixed(2)}%`);
            $(`#Deduction1`).val(parseFloat(deductionamount).toFixed(2));
            $('#DedAmountInfo1').attr('title', `Taxable Earning: ${numformat(parseFloat(totaltaxable).toFixed(2))}\nTax Percent: ${taxrate}% \nDeduction: ${numformat(parseFloat(deductionamount).toFixed(2))}\n----------------------------------------\n(Taxable Earning * Tax Percent) - Deduction = Income Tax\n(${numformat(parseFloat(totaltaxable).toFixed(2))} * ${taxpercent}) - ${numformat(parseFloat(deductionamount).toFixed(2))} = ${numformat(parseFloat(incometax).toFixed(2))}`);
            calculateGrandTotal();
            calculateTotalDeduction();
            $(`#Taxable${idval}`).css("background","white");
        }

        function taxableKeyFn(ele){
            var idval = $(ele).closest('tr').find('.evals').val();
            var nontaxablehidden = $(`#NonTaxableDef${idval}`).val();
            $(`#NonTaxable${idval}`).val(nontaxablehidden);
            nonTaxableFn(this);
            taxableFn(this);
            calculateTotal(idval);
            calculateGrandTotal();
            calculateTotalDeduction();
        }

        function calculateTotal(idval){
            if (typeof idval !== 'undefined') {
                var nontaxablehidden = $(`#NonTaxableDef${idval}`).val();
                var nontaxable = $(`#NonTaxable${idval}`).val();
                var taxable = $(`#Taxable${idval}`).val();
                var salaryTypeId = $(`#SalaryType${idval}`).val();
                var minpensionamount = $(`#MinimumPensionAmount`).val();
                var totaltaxable = 0;
                var empPension = 0;
                var compPension = 0;
                var empPensionPercent = $(`#EmployeePension`).val();
                var compPensionPercent = $(`#CompanyPension`).val();
                var linetotal = 0;
                // $(`#DedAmount2`).val("0.00");
                nontaxable = nontaxable == '' ? 0 : nontaxable;
                nontaxablehidden = nontaxablehidden == '' ? 0 : nontaxablehidden;
                taxable = taxable == '' ? 0 : taxable;
                linetotal = parseFloat(nontaxable) + parseFloat(taxable);
                
                if(parseInt(salaryTypeId) == 1 && parseFloat(linetotal) > parseFloat(minpensionamount)){
                    empPension = ((parseFloat(linetotal) * parseFloat(empPensionPercent)) / 100);
                    compPension = ((parseFloat(linetotal) * parseFloat(compPensionPercent)) / 100);

                    $(`#DedAmount2`).val(parseFloat(empPension) > 0 ? (parseFloat(empPension).toFixed(2)) : "0.00");
                    $(`#summcompanypension`).html(parseFloat(compPension) > 0 ? numformat(parseFloat(compPension).toFixed(2)) : "");
                    $(`#summcompanypensionInp`).val(parseFloat(compPension) > 0 ? (parseFloat(compPension).toFixed(2)) : "");
                    $(`#TaxPercent2`).val(empPensionPercent);
                    $(`#TaxPercentInp2`).val(`${empPensionPercent}%`);
                    $('#DedAmountInfo2').attr('title', `Pension Percent: ${empPensionPercent}% \nBasic Salary: ${numformat(parseFloat(linetotal).toFixed(2))}\n----------------------------------------\nBasic Salary * Pension Percent = Pension\n${numformat(parseFloat(linetotal).toFixed(2))} * ${parseFloat(empPensionPercent / 100).toFixed(2)} = ${numformat(parseFloat(empPension).toFixed(2))}`);
                    $('#companypensiontitle').html(`Company Pension (${compPensionPercent}%)`);
                    $('#companypensioninfo').attr('title', `Pension Percent: ${compPensionPercent}% \nBasic Salary: ${numformat(parseFloat(linetotal).toFixed(2))}\n----------------------------------------\nBasic Salary * Pension Percent = Company Pension\n${numformat(parseFloat(linetotal).toFixed(2))} * ${parseFloat(compPensionPercent / 100).toFixed(2)} = ${numformat(parseFloat(compPension).toFixed(2))}`);
                }
                $(`#TotalEarning${idval}`).val(linetotal);
            }
        }

        function calculateGrandTotal(){
            var grandtotal = 0;
            var totalTaxableEarning =  $(`#summtaxableearningInp`).val();
            var totalDeduction =  $(`#summtotaldeductionInp`).val();
            var totalNonTaxable =  $(`#summnontaxableearningInp`).val();
           
            var netPay = 0;
            $.each($('#earningDynamicTable').find('.TotalEarning'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    grandtotal += parseFloat($(this).val());
                }
            });
            $(`#summtotalearning`).html(numformat(parseFloat(grandtotal).toFixed(2)));
            $(`#totalearning`).html(numformat(parseFloat(grandtotal).toFixed(2)));
            $(`#summtotalearningInp`).val(parseFloat(grandtotal).toFixed(2));

            netPay = (parseFloat(totalTaxableEarning) - parseFloat(totalDeduction)) + parseFloat(totalNonTaxable);
            $(`#summnetpay`).html(numformat(parseFloat(netPay).toFixed(2)));
            $(`#summnetpayInp`).val(parseFloat(netPay).toFixed(2));
            $('#netpayinfo').attr('title', `(Taxable Earning - Total Deduction) + Total Non-Taxable = Net Pay\n(${numformat(parseFloat(totalTaxableEarning).toFixed(2))} - ${numformat(parseFloat(totalDeduction).toFixed(2))}) + ${numformat(parseFloat(totalNonTaxable).toFixed(2))} = ${numformat(parseFloat(netPay).toFixed(2))}`);
        }

        function calculateTotalDeduction(){
            var totalDeduction = 0;
            var totalTaxableEarning =  $(`#summtaxableearningInp`).val();
            var totalNonTaxable =  $(`#summnontaxableearningInp`).val();
            var netPay = 0;
            $.each($('#deductionDynamicTable').find('.DedAmount'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    totalDeduction += parseFloat($(this).val());
                }
            });
            $(`#summtotaldeduction`).html(numformat(parseFloat(totalDeduction).toFixed(2)));
            $(`#totaldeduction`).html(numformat(parseFloat(totalDeduction).toFixed(2)));
            $(`#summtotaldeductionInp`).val(parseFloat(totalDeduction).toFixed(2));

            netPay = (parseFloat(totalTaxableEarning) - parseFloat(totalDeduction)) + parseFloat(totalNonTaxable);
            $(`#summnetpay`).html(numformat(parseFloat(netPay).toFixed(2)));
            $(`#summnetpayInp`).val(parseFloat(netPay).toFixed(2));
            $('#netpayinfo').attr('title', `(Taxable Earning - Total Deduction) + Total Non-Taxable = Net Pay\n(${numformat(parseFloat(totalTaxableEarning).toFixed(2))} - ${numformat(parseFloat(totalDeduction).toFixed(2))}) + ${numformat(parseFloat(totalNonTaxable).toFixed(2))} = ${numformat(parseFloat(netPay).toFixed(2))}`);
        }

        function deductionAmountFn(ele){
            var idval = $(ele).closest('tr').find('.dvals').val();
            var dedamount = $(`#DedAmount${idval}`).val();
            var totaldeduction = 0;

            $.each($('#deductionDynamicTable').find('.DedAmount'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    totaldeduction += parseFloat($(this).val());
                }
            });

            $(`#summtotaldeduction`).html(numformat(parseFloat(totaldeduction).toFixed(2)));
            $(`#totaldeduction`).html(numformat(parseFloat(totaldeduction).toFixed(2)));
            $(`#summtotaldeductionInp`).val(parseFloat(totaldeduction).toFixed(2));

            calculateGrandTotal();
            calculateTotalDeduction();
            $(`#DedAmount${idval}`).css("background","white");
        }

        $("#addearningbtn").click(function() {
            var lastrowindex = $('#earningDynamicTable > tbody > tr:last').find('td').eq(1).find('input').val();
            var salarytypeid = $(`#SalaryType${lastrowindex}`).val();
            var selectedValues = [];

            $('.SalaryType').each(function () {
                var val = $(this).val();
                if (val) {
                    selectedValues.push(val);
                }
            });

            if(salarytypeid !== undefined && salarytypeid === null){
                $(`#select2-SalaryType${lastrowindex}-container`).parent().css('background-color',errorcolor);
                toastrMessage('error',"Please select salary component from highlighted field","Error");
            }
            else{
                ++ie;
                ++me;
                je += 1;
                $("#earningDynamicTable > tbody").append(`<tr>
                    <td style="font-weight:bold;width:3%;text-align:center;">${me}</td>
                    <td style="display:none;"><input type="hidden" name="erow[${me}][evals]" id="evals${me}" class="evals form-control" readonly="true" style="font-weight:bold;" value="${me}"/></td>
                    <td style="width:25%"><select id="SalaryType${me}" class="select2 form-control SalaryType" onchange="salaryTypeFn(this)" name="erow[${me}][SalaryType]"></select></td>
                    <td style="width:16%"><input type="number" placeholder="Taxable Earning" id="Taxable${me}" class="Taxable form-control numeral-mask" name="erow[${me}][Taxable]" onkeypress="return ValidateNum(event);" onkeyup="taxableFn(this)"/></td>
                    <td style="width:16%"><input type="number" placeholder="Non-Taxable Earning" id="NonTaxable${me}" class="NonTaxable form-control numeral-mask" name="erow[${me}][NonTaxable]" onkeypress="return ValidateNum(event);" onkeyup="nonTaxableFn(this)"/></td>
                    <td style="width:16%"><input type="number" placeholder="Total Earning" id="TotalEarning${me}" class="TotalEarning form-control numeral-mask" name="erow[${me}][TotalEarning]" readonly style="font-weight:bold" onkeypress="return ValidateNum(event);"/></td>
                    <td style="width:19%;"><input type="text" placeholder="Remark" id="Remark${me}" class="Remark form-control" name="erow[${me}][Remark]"/></td>
                    <td style="width:5%;"><button id="earromvebtn${me}" type="button" class="btn btn-light btn-sm removeer-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times" aria-hidden="true"></i></button></td>
                    <td style="display:none;"><input type="hidden" name="erow[${me}][NonTaxableDef]" id="NonTaxableDef${me}" class="NonTaxableDef form-control" readonly="true" style="font-weight:bold;"/></td>
                </tr>`);

                var defaultoption = '<option selected disabled value=""></option>';
                var earningdefaultdata = $("#earningSalaryTypeDefault > option").clone();
                $(`#SalaryType${me}`).append(earningdefaultdata);

                $.each(selectedValues, function(i, value) {
                    $(`#SalaryType${me} option[value="${value}"]`).remove(); 
                });

                $(`#SalaryType${me}`).append(defaultoption);
                $(`#SalaryType${me}`).select2({placeholder: "Select salary component here",dropdownCssClass : 'commprp'});
                $(`#select2-SalaryType${me}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                renumberEarningRows();
            }
        });

        $(document).on('click', '.removeer-tr', function() {
            $(this).parents('tr').remove();
            nonTaxableFn(this);
            taxableFn(this);
            calculateTotal(idval);
            calculateGrandTotal();
            calculateTotalDeduction();
            renumberEarningRows();
            --ie;
        });

        function renumberEarningRows() {
            $('#earningDynamicTable > tbody > tr').each(function(index, el) {
                $(this).children('td').first().text(++index);
            });
        }

        $("#adddeductionbtn").click(function() {
            var lastrowindex = $('#deductionDynamicTable > tbody > tr:last').find('td').eq(1).find('input').val();
            var salarytypeid = $(`#SalaryTypeDed${lastrowindex}`).val();
            var selectedValues = [];

            $('.SalaryTypeDed').each(function () {
                var val = $(this).val();
                if (val) {
                    selectedValues.push(val);
                }
            });

            if(salarytypeid !== undefined && salarytypeid === null){
                $(`#select2-SalaryTypeDed${lastrowindex}-container`).parent().css('background-color',errorcolor);
                toastrMessage('error',"Please select salary component from highlighted field","Error");
            }
            else{
                ++id;
                ++md;
                jd += 1;
                $("#deductionDynamicTable > tbody").append(`<tr>
                    <td style="font-weight:bold;width:3%;text-align:center;">${md}</td>
                    <td style="display:none;"><input type="hidden" name="drow[${md}][dvals]" id="dvals${md}" class="dvals form-control" readonly="true" style="font-weight:bold;" value="${md}"/></td>
                    <td style="width:31%"><select id="SalaryTypeDed${md}" class="select2 form-control SalaryTypeDed" onchange="salaryTypeDedFn(this)" name="drow[${md}][SalaryTypeDed]"></select></td>
                    <td style="width:30%"><input type="number" placeholder="Deduction Amount" id="DedAmount${md}" class="DedAmount form-control numeral-mask" name="drow[${md}][DedAmount]" onkeypress="return ValidateNum(event);" onkeyup="deductionAmountFn(this)"/></td>
                    <td style="width:31%;"><input type="text" placeholder="Remark" id="RemarkDed${md}" class="RemarkDed form-control" name="drow[${md}][Remark]"/></td>
                    <td style="width:5%;"><button id="dedromvebtn${md}" type="button" class="btn btn-light btn-sm removede-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times" aria-hidden="true"></i></button></td>
                    <td style="display:none;"><input type="number" placeholder="Tax Percent" id="TaxPercent${md}" class="TaxPercent form-control numeral-mask" name="drow[${md}][TaxPercent]" readonly onkeypress="return ValidateNum(event);"/></td>
                    <td style="display:none;"><input type="number" placeholder="Deduction" id="Deduction${md}" class="Deduction form-control numeral-mask" name="drow[${md}][Deduction]" readonly/></td>
                </tr>`);

                var defaultoption = '<option selected disabled value=""></option>';
                var deductiondefaultdata = $("#deductionSalaryTypeDefault > option").clone();
                $(`#SalaryTypeDed${md}`).append(deductiondefaultdata);

                $.each(selectedValues, function(i, value) {
                    $(`#SalaryTypeDed${md} option[value="${value}"]`).remove(); 
                });

                $(`#SalaryTypeDed${md}`).append(defaultoption);
                $(`#SalaryTypeDed${md}`).select2({placeholder: "Select salary component here",dropdownCssClass : 'commprp'});
                $(`#select2-SalaryTypeDed${md}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                renumberDeductionRows();
            }
        });

        $(document).on('click', '.removede-tr', function() {
            $(this).parents('tr').remove();
            nonTaxableFn(this);
            taxableFn(this);
            calculateTotal(idval);
            calculateGrandTotal();
            calculateTotalDeduction();
            renumberDeductionRows();
            --id;
        });

        function renumberDeductionRows() {
            $('#deductionDynamicTable > tbody > tr').each(function(index, el) {
                $(this).children('td').first().text(++index);
            });
        }

        function salaryTypeFn(ele){
            var idval = $(ele).closest('tr').find('.evals').val();
            var salarytypeid = $('#SalaryType'+idval).val();
            var nontaxableamnt = $(`#earningSalaryTypeDefault option[value="${salarytypeid}"]`).attr('data-nontaxable');
            $(`#NonTaxable${idval}`).val(nontaxableamnt);
            $(`#NonTaxableDef${idval}`).val(nontaxableamnt);
            $(`#NonTaxable${idval}`).prop("readonly", parseFloat(nontaxableamnt) > 0 ? false : true);
            $(`#NonTaxable${idval}`).css("background",parseFloat(nontaxableamnt) > 0 ? "white" : "#efefef");
            $(`#select2-SalaryType${idval}-container`).parent().css('background-color',"white");

            nonTaxableFn(this);
            taxableFn(this);
            calculateTotal(idval);
            calculateGrandTotal();
            calculateTotalDeduction();
        }

        function salaryTypeDedFn(ele){
            var idval = $(ele).closest('tr').find('.dvals').val();
            $(`#select2-SalaryTypeDed${idval}-container`).parent().css('background-color',"white");
        }

        function salaryFetchFn(recordId) { 
            var usecustomsalary = $('#UseCustomizedSalary').val();
            $('#addearningbtn').hide();
            $('#adddeductionbtn').hide();
            $("#earningDynamicTable > tbody").empty();
            $("#deductionDynamicTable > tbody").empty();
            var selectedEarningValues = [];
            var selectedDeductionValues = [];
            me=0;
            md=0;
            $.get("/showsalary"+'/'+recordId , function(data) {

                $.each(data.salarydetdata, function(key, value) {
                    if(parseInt(value.Type) == 1){
                        ++me;
                        $("#earningDynamicTable > tbody").append(`<tr>
                            <td style="font-weight:bold;width:3%;text-align:center;">${me}</td>
                            <td style="display:none;"><input type="hidden" name="erow[${me}][evals]" id="evals${me}" class="evals form-control" readonly="true" style="font-weight:bold;" value="${me}"/></td>
                            <td style="width:25%"><select id="SalaryType${me}" class="select2 form-control SalaryType" onchange="salaryTypeFn(this)" name="erow[${me}][SalaryType]"></select></td>
                            <td style="width:16%"><input type="number" placeholder="Taxable Earning" id="Taxable${me}" class="Taxable form-control numeral-mask" name="erow[${me}][Taxable]" onkeypress="return ValidateNum(event);" onkeyup="taxableFn(this)" value="${value.Amount}"/></td>
                            <td style="width:16%"><input type="number" placeholder="Non-Taxable Earning" id="NonTaxable${me}" class="NonTaxable form-control numeral-mask" name="erow[${me}][NonTaxable]" readonly onkeypress="return ValidateNum(event);" onkeyup="nonTaxableFn(this)" value="${value.NonTaxable}"/></td>
                            <td style="width:16%"><input type="number" placeholder="Total Earning" id="TotalEarning${me}" class="TotalEarning form-control numeral-mask" name="erow[${me}][TotalEarning]" readonly style="font-weight:bold" onkeypress="return ValidateNum(event);" value="${value.TotalAmount}"/></td>
                            <td style="width:19%;"><input type="text" placeholder="Remark" id="Remark${me}" class="Remark form-control" name="erow[${me}][Remark]" value="${value.Remark}"/></td>
                            <td style="width:5%;"><button id="earromvebtn${me}" type="button" class="btn btn-light btn-sm removeer-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                            <td style="display:none;"><input type="hidden" name="erow[${me}][NonTaxableDef]" id="NonTaxableDef${me}" class="NonTaxableDef form-control" value="${value.NonTaxableAmount}" readonly="true" style="font-weight:bold;"/></td>
                        </tr>`);

                        selectedEarningValues.push(value.salarytypes_id);
                        var defaultearningoption = `<option selected value="${value.salarytypes_id}">${value.SalaryTypeName}</option>`;
                        
                        if(parseInt(me) == 1){
                            $(`#SalaryType${me}`).empty();
                            $(`#SalaryType${me}`).append(defaultearningoption);
                            $(`#SalaryType${me}`).select2({placeholder: "Select salary type",minimumResultsForSearch: -1});
                            $(`#earromvebtn${me}`).remove();
                        }
                        if(parseInt(me) != 1){
                            var earningdefaultdata = $("#earningSalaryTypeDefault > option").clone();
                            $(`#SalaryType${me}`).append(earningdefaultdata);
                            $(`#SalaryType${me} option[value="${value.salarytypes_id}"]`).remove(); 
                            $.each(selectedEarningValues, function(i, value) {
                                $(`#SalaryType${me} option[value="${value}"]`).remove(); 
                            });
                            $(`#SalaryType${me}`).append(defaultearningoption);
                            $(`#SalaryType${me}`).select2({placeholder: "Select salary component here"});
                            $(`#earromvebtn${me}`).show();
                        }

                        $(`#select2-SalaryType${me}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                        
                        if(parseFloat(value.NonTaxableAmount) > 0){
                            $(`#NonTaxable${me}`).prop('readonly',false);
                        }
                        calculateTotal(me);
                    }

                    if(parseInt(value.Type) == 2){
                        ++md;
                        var rowdata = "";
                        if(value.salarytypes_id == 2 || value.salarytypes_id == 3){
                            rowdata = `<div class="input-group">
                                    <input type="number" placeholder="Deduction Amount" id="DedAmount${md}" class="DedAmount form-control numeral-mask" name="drow[${md}][DedAmount]" readonly onkeypress="return ValidateNum(event);" value="${value.Amount}" style="width:55%;"/>
                                    <input type="text" id="TaxPercentInp${md}" class="TaxPercentInp form-control numeral-mask" name="drow[${md}][TaxPercentInp]" readonly style="width:40%;" value="${value.TaxPercent}%"/>  
                                    <i id="DedAmountInfo${md}" class="fas fa-info-circle" style="width:5%;position: absolute;top: 50%;left: 95%;transform: translate(-50%, -50%);"></i>
                                </div>`;
                        }
                        else{
                            rowdata =`<input type="number" placeholder="Deduction Amount" id="DedAmount${md}" class="DedAmount form-control numeral-mask" name="drow[${md}][DedAmount]" readonly onkeypress="return ValidateNum(event);" value="${value.Amount}"/>`;
                        }
                        $("#deductionDynamicTable > tbody").append(`<tr>
                            <td style="font-weight:bold;width:3%;text-align:center;">${md}</td>
                            <td style="display:none;"><input type="hidden" name="drow[${md}][dvals]" id="dvals${md}" class="dvals form-control" readonly="true" style="font-weight:bold;" value="${md}"/></td>
                            <td style="width:31%"><select id="SalaryTypeDed${md}" class="select2 form-control SalaryTypeDed" onchange="salaryTypeDedFn(this)" name="drow[${md}][SalaryTypeDed]"></select></td>
                            <td style="width:31%">${rowdata}</td>
                            <td style="width:30%;"><input type="text" placeholder="Remark" id="RemarkDed${md}" class="RemarkDed form-control" name="drow[${md}][Remark]" value="${value.Remark}"/></td>
                            <td style="width:5%;"><button id="dedromvebtn${md}" type="button" class="btn btn-light btn-sm removede-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                            <td style="display:none;"><input type="number" placeholder="Tax Percent" id="TaxPercent${md}" class="TaxPercent form-control numeral-mask" name="drow[${md}][TaxPercent]" readonly value="${value.TaxPercent}"/></td>
                            <td style="display:none;"><input type="number" placeholder="Deduction" id="Deduction${md}" class="Deduction form-control numeral-mask" name="drow[${md}][Deduction]" readonly value="${value.Deduction}"/></td>
                        </tr>`);

                        selectedDeductionValues.push(value.salarytypes_id);
                        var defaultdeductionoption = `<option selected value="${value.salarytypes_id}">${value.SalaryTypeName}</option>`;
                        
                        if(parseInt(md) == 1 || parseInt(md) == 2){
                            $(`#SalaryTypeDed${md}`).empty();
                            $(`#SalaryTypeDed${md}`).append(defaultdeductionoption);
                            $(`#SalaryTypeDed${md}`).select2({placeholder: "Select salary type",minimumResultsForSearch: -1});
                            $(`#dedromvebtn${md}`).remove();
                        }
                        else{
                            var deductiondefaultdata = $("#deductionSalaryTypeDefault > option").clone();
                            $(`#SalaryTypeDed${md}`).append(deductiondefaultdata);
                            $.each(selectedDeductionValues, function(i, value) {
                                $(`#SalaryTypeDed${md} option[value="${value}"]`).remove(); 
                            });
                            $(`#SalaryTypeDed${md}`).append(defaultdeductionoption);
                            $(`#SalaryTypeDed${md}`).select2({placeholder: "Select salary component here"});
                            $(`#dedromvebtn${md}`).show();
                        }
                        $(`#select2-SalaryTypeDed${md}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    }
                });
                nonTaxableFn(this);
                taxableFn(this);
                calculateGrandTotal();
                calculateTotalDeduction();
                calculateTotal(1);

                if(parseInt(usecustomsalary) == 0){
                    $('.SalaryType option').each(function () {
                        if (!$(this).is(':selected')) {
                            $(this).remove();
                        }
                    });
                    $('.SalaryType').select2({minimumResultsForSearch: -1});
                    $(`.select2-SalaryType-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    $('.Taxable').prop('readonly',true);
                    $('.NonTaxable').prop('readonly',true);
                    $('.Remark').prop('readonly',true);
                    $('.removeer-tr').remove();
                    $('#addearningbtn').hide();

                    $('.SalaryTypeDed option').each(function () {
                        if (!$(this).is(':selected')) {
                            $(this).remove();
                        }
                    });
                    $('.SalaryTypeDed').select2({minimumResultsForSearch: -1});
                    $(`.select2-SalaryTypeDed-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    $('.DedAmount').prop('readonly',true);
                    $('.RemarkDed').prop('readonly',true);
                    $('.removede-tr').remove();
                    $('#adddeductionbtn').hide();
                }

                if(parseInt(usecustomsalary) == 1){
                    $('#addearningbtn').show();
                    $('#adddeductionbtn').show();
                }
                $('#salarydynamictable').show();
            });
        }

        $('#savebuttonpayrollsett').click(function() {
            var optype = $("#payrollOperationType").val();
            var registerForm = $("#PayrollSettingForm");
            var formData = registerForm.serialize();
            var depmame="";
            var lastdep="";
            $.ajax({
                url: '/saveEmpSalary',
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
                        $('#savebuttonpayrollsett').text('Saving...');
                        $('#savebuttonpayrollsett').prop("disabled", true);
                    }
                    else if(parseFloat(optype)==2){
                        $('#savebuttonpayrollsett').text('Updating...');
                        $('#savebuttonpayrollsett').prop("disabled", true);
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
                        if (data.errors.monthly_work_hour) {
                            $('#monthlyworkhr-error').html(data.errors.monthly_work_hour[0]);
                        } 
                        if (data.errors.PaymentType) {
                            $('#paymenttype-error').html(data.errors.PaymentType[0]);
                        } 
                        if (data.errors.PaymentPeriod) {
                            $('#paymentperiod-error').html(data.errors.PaymentPeriod[0]);
                        }  
                        if (data.errors.Bank) {
                            $('#bankname-error').html(data.errors.Bank[0]);
                        } 
                        if (data.errors.BankAccountNumber) {
                            $('#bankaccnumber-error').html(data.errors.BankAccountNumber[0]);
                        }    
                        if (data.errors.ProvidentFundAccount) {
                            $('#providentfundacc-error').html(data.errors.ProvidentFundAccount[0]);
                        } 
                        if (data.errors.PensionNumber) {
                            $('#pensionnumber-error').html(data.errors.PensionNumber[0]);
                        } 
                        if (data.errors.UseCustomizedSalary) {
                            $('#customizesalary-error').html(data.errors.UseCustomizedSalary[0]);
                        } 
                        if (data.errors.Salary) {
                            var text=data.errors.Salary[0];
                            text = text.replace("use customized salary is 0", "use negotiable salary is no");
                            $('#salary-error').html(text);
                        }

                        if(parseFloat(optype)==1){
                            $('#savebuttonpayrollsett').text('Save');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        if(parseFloat(optype)==2){
                            $('#savebuttonpayrollsett').text('Update');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }  
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if(data.errorsv2 || data.errorsv3){
                        $('#earningDynamicTable > tbody > tr').each(function () {
                            let salarytypeid = $(this).find('.SalaryType').val();
                            let taxable = $(this).find('.Taxable').val();
                            let nontaxable = $(this).find('.NonTaxable').val();
                            let rowind = $(this).find('.evals').val();

                            if(isNaN(parseFloat(salarytypeid))||parseFloat(salarytypeid)==0){
                                $(`#select2-SalaryType${rowind}-container`).parent().css('background-color',errorcolor);
                            }
                            if(taxable != undefined){
                                if(isNaN(parseFloat(taxable))){
                                    $(`#Taxable${rowind}`).css("background", errorcolor);
                                }
                            }
                            if(nontaxable != undefined){
                                if(isNaN(parseFloat(nontaxable))){
                                    $(`#NonTaxable${rowind}`).css("background", errorcolor);
                                }
                            }
                        });

                        $('#deductionDynamicTable > tbody > tr').each(function () {
                            let salarytypeid = $(this).find('.SalaryTypeDed').val();
                            let dedamount = $(this).find('.DedAmount').val();
                            let rowind = $(this).find('.dvals').val();

                            if(isNaN(parseFloat(salarytypeid))){
                                $(`#select2-SalaryTypeDed${rowind}-container`).parent().css('background-color',errorcolor);
                            }
                            if(dedamount != undefined){
                                if(isNaN(parseFloat(dedamount))){
                                    $(`#DedAmount${rowind}`).css("background", errorcolor);
                                }
                            }
                        });


                        if(parseFloat(optype)==1){
                            $('#savebuttonpayrollsett').text('Save');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebuttonpayrollsett').text('Update');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        toastrMessage('error',"Please insert valid data on highlighted fields!","Error");
                    }
                    else if (data.dberrors) {
                        if(parseFloat(optype)==1){
                            $('#savebuttonpayrollsett').text('Save');
                            $('#savebuttonpayrollsett').prop("disabled",false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebuttonpayrollsett').text('Update');
                            $('#savebuttonpayrollsett').prop("disabled",false);
                        }
                        toastrMessage('error',"Please contact the administrator","Error");
                    }
                    else if(data.netsalaryerr){
                        if(parseFloat(optype)==1){
                            $('#savebuttonpayrollsett').text('Save');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        if(parseFloat(optype)==2){
                            $('#savebuttonpayrollsett').text('Update');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }  
                        toastrMessage('error',"Net salary can not be less than or equal to zero(0)","Error");
                    }
                    else if(data.success){
                        if(parseFloat(optype)==1){
                            $('#savebuttonpayrollsett').text('Save');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebuttonpayrollsett').text('Update');
                            $('#savebuttonpayrollsett').prop("disabled", false);
                        }
                        toastrMessage('success',"Successful","Success");
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        $("#managepayrollsettingmodal").modal('hide');
                    }
                }
            });
        });

        //---------------- Payroll Setting End-----------------

        function empDeleteFn(recordId) { 
            var settcnt=0;
            var detcnt=0;
            $("#delId").val(recordId);
            $.get("/showemployee"+'/'+recordId , function(data) {
                // settcnt=data.settcnt;
                // detcnt=data.bankdetcnt;
                // if(parseFloat(detcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, there is an account number under this bank","Error");
                // }
                // else if(parseFloat(settcnt)>=1){
                //     toastrMessage('error',"Unable to delete bank, settlement is saved with this bank","Error");
                // }
                // else if(parseFloat(detcnt)==0 && parseFloat(settcnt)==0){
                    $('#deletempbtn').text('Delete');
                    $('#deletempbtn').prop("disabled", false);
                    $("#deleteconfmodal").modal('show');
                //}
            });
        }

        $('#syncbuttonfp').click(function() {
            var optype = $("#operationtypes").val();
            var enrolldev = $("#EnrollDevice").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            if(parseInt(enrolldev)==1){
                $('#enroll-error').html('The enrollment device is required!');
                toastrMessage('error',"Plese select enrollment device","Error");
            }
            else if(parseInt(enrolldev)>1){
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                $.ajax({
                    url:'/getEmployeeFingerprint',
                    type:'POST',
                    data:formData,
                    beforeSend:function(){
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
                        $('#syncbuttonfp').text('Getting...');
                        $('#syncbuttonfp').prop("disabled", true);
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
                    success:function(data) {
                        if(data.errors) {
                            if(data.errors.DeviceId){
                                $('#enroll-error').html(data.errors.DeviceId[0]);
                            }
                            $('#syncbuttonfp').text('Get FingerPrint');
                            $('#syncbuttonfp').prop("disabled", false);
                            toastrMessage('error',"Please fill all required fields","Error");
                        }
                        else if (data.dberrors) {
                            $('#syncbuttonfp').text('Get FingerPrint');
                            $('#syncbuttonfp').prop("disabled", false);
                            toastrMessage('error',"Connection Failed </br>Please try again!</br>"+data.dberrors,"Error");
                        }
                        else if(data.success) {
                            var leftthumb=data.success.info.LeftThumb;
                            var leftind=data.success.info.LeftIndex;
                            var leftmiddle=data.success.info.LeftMiddle;
                            var leftring=data.success.info.LeftRing;
                            var leftpicky=data.success.info.LeftPinky;
                            var rightthumb=data.success.info.RightThumb;
                            var rightind=data.success.info.RightIndex;
                            var rightmiddle=data.success.info.RightMiddle;
                            var rightring=data.success.info.RightRing;
                            var rightpicky=data.success.info.RightPinky;

                            var leftthumbval=0;
                            var leftindval=0;
                            var leftmiddleval=0;
                            var leftringval=0;
                            var leftpickyval=0;
                            var rightthumbval=0;
                            var rightindval=0;
                            var rightmiddleval=0;
                            var rightringval=0;
                            var rightpickyval=0;
                            var totalfingerprintcnt=0;
                            $('#LeftThumbVal').val(leftthumb);
                            $('#LeftIndexVal').val(leftind);
                            $('#LeftMiddelVal').val(leftmiddle);
                            $('#LeftRingVal').val(leftring);
                            $('#LeftPickyVal').val(leftpicky);
                            $('#RightThumbVal').val(rightthumb);
                            $('#RightIndexVal').val(rightind);
                            $('#RightMiddleVal').val(rightmiddle);
                            $('#RightRingVal').val(rightring);
                            $('#RightPickyVal').val(rightpicky);


                            if(leftthumb===null||leftthumb===''||leftthumb==='NULL'||leftthumb===undefined){
                                $('#leftthumblbl').html('Non-Registered');
                                $("#leftthumblbl").css("color","#5e5873");
                                leftthumbval=0;
                            }
                            if(leftthumb!==null && leftthumb!=='' && leftthumb!=='NULL' && leftthumb!==undefined){
                                $('#leftthumblbl').html('Registered');
                                $("#leftthumblbl").css("color","#1CC88A");
                                leftthumbval=1;
                            }

                            if(leftind===null||leftind===''||leftind==='NULL'||leftind===undefined){
                                $('#leftindexlbl').html('Non-Registered');
                                $("#leftindexlbl").css("color","#5e5873");
                                leftindval=0;
                            }
                            if(leftind!==null && leftind!=='' && leftind!=='NULL' && leftind!==undefined){
                                $('#leftindexlbl').html('Registered');
                                $("#leftindexlbl").css("color","#1CC88A");
                                leftindval=1;
                            }

                            if(leftmiddle===null||leftmiddle===''||leftmiddle==='NULL'||leftmiddle===undefined){
                                $('#leftmiddlelbl').html('Non-Registered');
                                $("#leftmiddlelbl").css("color","#5e5873");
                                leftmiddleval=0;
                            }
                            if(leftmiddle!==null && leftmiddle!=='' && leftmiddle!=='NULL' && leftmiddle!==undefined){
                                $('#leftmiddlelbl').html('Registered');
                                $("#leftmiddlelbl").css("color","#1CC88A");
                                leftmiddleval=1;
                            }

                            if(leftring===null||leftring===''||leftring==='NULL'||leftring===undefined){
                                $('#leftringlbl').html('Non-Registered');
                                $("#leftringlbl").css("color","#5e5873");
                                leftringval=0;
                            }
                            if(leftring!==null && leftring!=='' && leftring!=='NULL' && leftring!==undefined){
                                $('#leftringlbl').html('Registered');
                                $("#leftringlbl").css("color","#1CC88A");
                                leftringval=1;
                            }

                            if(leftpicky===null||leftpicky===''||leftpicky==='NULL'||leftpicky===undefined){
                                $('#leftpinkylbl').html('Non-Registered');
                                $("#leftpinkylbl").css("color","#5e5873");
                                leftpickyval=0;
                            }
                            if(leftpicky!==null && leftpicky!=='' && leftpicky!=='NULL' && leftpicky!==undefined){
                                $('#leftpinkylbl').html('Registered');
                                $("#leftpinkylbl").css("color","#1CC88A");
                                leftpickyval=1;
                            }

                            if(rightthumb===null||rightthumb===''||rightthumb==='NULL'||rightthumb===undefined){
                                $('#rightthumblbl').html('Non-Registered');
                                $("#rightthumblbl").css("color","#5e5873");
                                rightthumbval=0;
                            }
                            if(rightthumb!==null && rightthumb!=='' && rightthumb!=='NULL' && rightthumb!==undefined){
                                $('#rightthumblbl').html('Registered');
                                $("#rightthumblbl").css("color","#1CC88A");
                                rightthumbval=1;
                            }

                            if(rightind===null||rightind===''||rightind==='NULL'||rightind===undefined){
                                $('#rightindexlbl').html('Non-Registered');
                                $("#rightindexlbl").css("color","#5e5873");
                                rightindval=0;
                            }
                            if(rightind!==null && rightind!=='' && rightind!=='NULL' && rightind!==undefined){
                                $('#rightindexlbl').html('Registered');
                                $("#rightindexlbl").css("color","#1CC88A");
                                rightindval=1;
                            }

                            if(rightmiddle===null||rightmiddle===''||rightmiddle==='NULL'||rightmiddle===undefined){
                                $('#rightmiddlelbl').html('Non-Registered');
                                $("#rightmiddlelbl").css("color","#5e5873");
                                rightmiddleval=0;
                            }
                            if(rightmiddle!==null && rightmiddle!=='' && rightmiddle!=='NULL' && rightmiddle!==undefined){
                                $('#rightmiddlelbl').html('Registered');
                                $("#rightmiddlelbl").css("color","#1CC88A");
                                rightmiddleval=1;
                            }

                            if(rightring===null||rightring===''||rightring==='NULL'||rightring===undefined){
                                $('#rightringlbl').html('Non-Registered');
                                $("#rightringlbl").css("color","#5e5873");
                                rightringval=0;
                            }
                            if(rightring!==null && rightring!=='' && rightring!=='NULL' && rightring!==undefined){
                                $('#rightringlbl').html('Registered');
                                $("#rightringlbl").css("color","#1CC88A");
                                rightringval=1;
                            }

                            if(rightpicky===null||rightpicky===''||rightpicky==='NULL'||rightpicky===undefined){
                                $('#rightpinkylbl').html('Non-Registered');
                                $("#rightpinkylbl").css("color","#5e5873");
                                rightpickyval=0;
                            }
                            if(rightpicky!==null && rightpicky!=='' && rightpicky!=='NULL' && rightpicky!==undefined){
                                $('#rightpinkylbl').html('Registered');
                                $("#rightpinkylbl").css("color","#1CC88A");
                                rightpickyval=1;
                            }
                            
                            totalfingerprintcnt=parseInt(leftthumbval)+parseInt(leftindval)+parseInt(leftmiddleval)+parseInt(leftringval)+parseInt(leftpickyval)+parseInt(rightthumbval)+parseInt(rightindval)+parseInt(rightmiddleval)+parseInt(rightringval)+parseInt(rightpickyval);
                            
                            toastrMessage('success',"<b>"+totalfingerprintcnt+ "</b>  Fingerprint found","Success");
                            $('#syncbuttonfp').text('Get FingerPrint');
                            $('#syncbuttonfp').prop("disabled", false);
                        }
                    },
                });
            }
        });

        $('#syncbutton').click(function() {
            var optype = $("#operationtypes").val();
            var enrolldev = $("#EnrollDevice").val();
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            if(parseInt(enrolldev)==1){
                $('#enroll-error').html('The enrollment device is required!');
                toastrMessage('error',"Plese select enrollment device","Error");
            }
            else if(parseInt(enrolldev)>1){
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                $.ajax({
                    url:'/getEmployeeFaceid',
                    type:'POST',
                    data:formData,
                    beforeSend:function(){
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
                        $('#syncbutton').text('Getting...');
                        $('#syncbutton').prop("disabled", true);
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
                    success:function(data) {
                        if(data.errors) {
                            if(data.errors.DeviceId){
                                $('#enroll-error').html(data.errors.DeviceId[0]);
                            }
                            $('#syncbutton').text('Get FaceID');
                            $('#syncbutton').prop("disabled", false);
                            toastrMessage('error',"Please fill all required fields","Error");
                        }
                        else if (data.dberrors) {
                            $('#syncbutton').text('Get FaceID');
                            $('#syncbutton').prop("disabled", false);
                            toastrMessage('error',"Connection Failed </br>Please try again!</br>"+data.dberrors,"Error");
                        }
                        else if(data.success) {
                            var pic=data.success.pic;
                            var picfl=data.picflag;
                            $('#previewImg').show();
                            $('#imageprv').show();

                            if(parseInt(picfl)==0){
                                $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
                                toastrMessage('warning',"Face ID not found","Warning");
                            }
                            if(parseInt(picfl)==1){
                                $('#faceidencoded').val(pic);
                                $('#bioImagePreview').attr("src",pic);
                            }
                            
                            $('#syncbutton').text('Get FaceID');
                            $('#syncbutton').prop("disabled", false);
                        }
                    },
                });
            }
        });

        $('#deletempbtn').click(function() {
            var delform = $("#deleteForm");
            var formData = delform.serialize();
            $.ajax({
                url: '/deleteEmployee',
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
                    $('#deletempbtn').text('Deleting...');
                    $('#deletempbtn').prop("disabled", true);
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
                        $('#deletempbtn').text('Delete');
                        $('#deletempbtn').prop("disabled", false);
                        $("#deleteconfmodal").modal('hide');
                        toastrMessage('error',"Error found</br>This record cannot be deleted because it exists with other records.","Error");
                    }
                    else if(data.success){
                        $('#deletempbtn').text('Delete');
                        $('#deletempbtn').prop("disabled", false);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $("#deleteconfmodal").modal('hide');
                        hierarchyFn();
                    }
                }
            });
        });

        function leaveBalanceFn(ele) {
            var idval = $(ele).closest('tr').find('.vals').val();
            $('#LeaveBalance'+idval).css("background","white");
        }

        function useBalanceFn(ele){
            var idval = $(ele).closest('tr').find('.vals').val();
            var useBalance=$('#DependOnBalance'+idval).val();
            if(parseInt(useBalance)==0){
                $('#LeaveBalance'+idval).prop("readonly",true);
                $('#LeaveBalance'+idval).css("background","#efefef");
            }
            else if(parseInt(useBalance)==1){
                $('#LeaveBalance'+idval).prop("readonly",false);
                $('#LeaveBalance'+idval).css("background","white");
            }
            $('#LeaveBalance'+idval).val("");
            $('#select2-DependOnBalance'+idval+'-container').parent().css('background-color',"white");
        }

        function isAllowedFn(ele){
            var idval = $(ele).closest('tr').find('.vals').val();
            $('#select2-IsAllowed'+idval+'-container').parent().css('background-color',"white");
        }

        $("#generalinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#accessinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#attendanceinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#emergencyinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#contractinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#payrollinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#personalinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#biometricinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#documentationinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        $("#leaveallocinfo").click(function (e) {
            e.preventDefault();
            
            var $this = $(this);
        
            if ($this.children('i').hasClass('fa fa-chevron-down'))
            {
                $this.children('i').removeClass('fa fa-chevron-down');
                $this.children('i').addClass('fa fa-chevron-up');
            }
            else if ($this.children('i').hasClass('fa fa-chevron-up'))
            {
                $this.children('i').removeClass('fa fa-chevron-up');
                $this.children('i').addClass('fa fa-chevron-down');
            }
        });

        function closeRegisterModal() {
            $('#Register').trigger('reset');
            $('#FirstName').val("");
            $('#MiddleName').val("");
            $('#LastName').val("");
            $('#Position').empty();
            $('#Branch').val(null).trigger('change').select2
            ({
                placeholder: "Select Branch here",
            });
            $('#Department').val(null).select2
            ({
                placeholder: "Select Department here",
            });
            $('#Position').val(null).select2
            ({
                placeholder: "Select Position here",
            });
            $('#Salary').val(null).select2
            ({
                placeholder: "Select Salary here",
            });
            $('#Shift').val(null).trigger('change').select2
            ({
                placeholder: "Select Shift here",
            });
            $('#SupervisorOrImmedaiteManager').val(null).trigger('change').select2
            ({
                placeholder: "Select Supervisor/ immedaite manager here",
            });
            $('#EmploymentType').val(null).trigger('change').select2
            ({
                placeholder: "Select Employment type here",
            });
            
            $('#HiredDate').val("");
            $('#Description').val("");
            $('#status').val("Active");
            $("#customRadio1").prop("checked", false);
            $("#customRadio2").prop("checked", false);
            $('#Dob').val("");
            $('#Tin').val("");
            $('#nationality').val(null).trigger('change');
            $('#MartialStatus').val(null).trigger('change');
            $("#city-dd").val(null).trigger('change');
            $('#subcity-dd').val(null).trigger('change');
            $('#Woreda').val(null).trigger('change');
            $('#PaymentType').val(null).trigger('change');
            $('#PaymentPeriod').val(null).trigger('change');
            $('#Bank').val(null).trigger('change');
            $('#MobileNumber').val("");
            $('#OfficePhoneNumber').val("");
            $('#Email').val("");
            $('#PassportNumber').val("");
            $('#ResidanceIdNumber').val("");
            $('#NationalIdNumber').val("");
            $('#DrivingLicenseNumber').val("");
            $('#Postcode').val("");
            $('#Address').val("");
            $('#PersonalMemo').val("");
            $('#actualPhoto').val("");
            $('#AccessStatus').val(null).trigger('change').select2
            ({
                placeholder: "Select Access status here",
            });
            $('#AccessMemo').val("");
            $('#AccessRole').empty();
            $('#gender').val(null).trigger('change');
            $('#EnableAttendance').val(null).trigger('change');
            $('#EnableHoliday').val(null).trigger('change');
            $('#AttendanceMemo').val("");

            $('#EmergencyName').val("");
            $('#EmergencyPhone').val("");
            $('#EmergencyAddress').val("");
            $('#EmergencyMemo').val("");

            $('#PIN').val("");
            $('#CardNumber').val("");
            // $('#EnrollDevice').val(null).trigger('change').select2
            // ({
            //     placeholder: "Select Enroll device here",
            // });
            $('#bioPhoto').val("");
            $('#BiometricMemo').val("");

            $('#BankAccountNumber').val("");
            $('#ProvidentFundAccount').val("");
            $('#PensionNumber').val("");
            $('#PayrollMemo').val("");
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
            $('#CostSharingDeduction').val("");
            $('#OtherDeduction').val("");

            $('#SignDate').val("");
            $('#RenewDate').val("");
            $('#ContractDuration').val("");
            $('#ContractMemo').val("");

            $('#resumeFile').val("");
            $('#ResumeFileName').val("");
            $('#workExpFile').val("");
            $('#WorkexpFileName').val("");
            $('#awardFile').val("");
            $('#awardFileName').val("");
            $('#trainingFile').val("");
            $('#trainingFileName').val("");
            $('#recFile').val("");
            $('#recFileName').val("");
            $('#otherFile').val("");
            $('#otherFileName').val("");
            $('#DocumentationMemo').val("");

            $('#LeaveAllocation').val("");
            
            $('#firstname-error').html("");
            $('#middlename-error').html("");
            $('#lastname-error').html("");
            $('#branch-error').html("");
            $('#department-error').html("");
            $('#position-error').html("");
            $('#salary-error').html("");
            $('#shift-error').html("");
            $('#supervisor-error').html("");
            $('#employmenttype-error').html("");
            $('#hireddate-error').html("");
            $('#memo-error').html("");
            $('#status-error').html("");

            $('#gender-error').html("");
            $('#dob-error').html("");
            $('#TinNumber-error').html("");
            $('#nationality-error').html("");
            $('#martialstatus-error').html("");
            $('#country-error').html("");
            $('#city-error').html("");
            $('#subcity-error').html("");
            $('#Woreda-error').html("");
            $('#Mobilenumber-error').html("");
            $('#Phonenumber-error').html("");
            $('#Email-error').html("");
            $('#Passport-error').html("");
            $('#Residenceid-error').html("");
            $('#nationalid-error').html("");
            $('#drivinglicence-error').html("");
            $('#postcode-error').html("");
            $('#address-error').html("");
            $('#personalmemo-error').html("");

            $('#accstatus-error').html("");
            $('#accrole-error').html("");
            $('#accessmemo-error').html("");

            $('#enableatt-error').html("");
            $('#enableholiday-error').html("");
            $('#attmemo-error').html("");

            $('#emergencyname-error').html("");
            $('#emergencyphone-error').html("");
            $('#emergencyaddress-error').html("");
            $('#emergencymemo-error').html("");

            $('#pin-error').html("");
            $('#cardnum-error').html("");
            $('#enroll-error').html("");
            $('#biometricmemo-error').html("");

            $('#paymenttype-error').html("");
            $('#paymentperiod-error').html("");
            $('#bankname-error').html("");
            $('#bankaccnumber-error').html("");
            $('#providentfundacc-error').html("");
            $('#pensionnumber-error').html("");
            $('#payrollmemo').text("");
            $('#basicsalary-error').html("");
            $('#netsalary-error').html("");
            $('#medicalallowance-error').html("");
            $('#homerentallowance-error').html("");
            $('#transportallowance-error').html("");
            $('#bonus-error').html("");
            $('#others-error').html("");
            $('#tax-error').html("");
            $('#profidentfund-error').html("");
            $('#loan-error').html("");
            $('#costsharing-error').html("");
            $('#othersdec-error').html("");
            $('#netsalarylbl').text("");
            
            $('#signdate-error').html("");
            $('#renewdate-error').html("");
            $('#contractdur-error').html("");
            $('#contractmemo-error').html("");

            $('#resumedoc-error').html("");
            $('#workexp-error').html("");
            $('#award-error').html("");
            $('#training-error').html("");
            $('#rec-error').html("");
            $('#other-error').html("");
            $('#documentmemo-error').html("");
            $('#signeddoc-error').html("");
            
            $('#leaveallocation-error').html("");

            $('#recId').val("");
            $('#fullName').val("");
            $('#operationtypes').val("1");
            $('#tinCounter').html('0/13');
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#fingerprintdiv').hide();
            $('#syncbutton').hide();
            $('.faceidcls').hide();
            $('.bankprop').hide();
            $('.btngrps').hide();
            $('.signbtngrps').hide();
            $('.panel-default').hide();
            $('.imageclosecls').hide();
			$('#status').val("Active");
            $('#UseCustomizedSalary').val("0");
            $(".salaryprop").prop("readonly",true);
            $("#OtherEarning").prop("readonly",false);
            $("#Loan").prop("readonly",false);
            $("#CostSharingDeduction").prop("readonly",false);
            $("#OtherDeduction").prop("readonly",false);
            // var oTable = $('#laravel-datatable-crud').dataTable();
            // oTable.fnDraw(false);
        }

        function firstNameFn() {
            fullnameFn();
            $('#firstname-error').html("");
        }

        function middleNameFn() {
            fullnameFn();
            $('#middlename-error').html("");
        }

        function lastNameFn() {
            fullnameFn();
            $('#lastname-error').html("");
        }

        function branchFn() {
            $('#branch-error').html("");
        }

        function titleFn() {
            $('#title-error').html("");
        }

        function departmentFn() {
            var depid=$('#Department').val();
            var positionopt = $("#PositionCbx > option").clone();
            var defopt='<option selected value=""></option>';
            $('#Position').append(positionopt);
            $("#Position option[title!='"+depid+"']").remove();
            $('#Position').append(defopt);
            $('#Position').select2
            ({
                placeholder: "Select Position here",
            });
            $('#department-error').html("");
        }

        function positionFn() {
            $('#position-error').html("");
        }

        function fullnameFn() {
            var fn=$.trim($('#FirstName').val()||"");
            var mn=$.trim($('#MiddleName').val()||"");
            var ln=$.trim($('#LastName').val()||"");
            var fullname=fn+" "+mn+" "+ln;
            $('#fullName').val(fullname);
        }

        $('#FirstName').keypress(function( e ) {
            if(e.which === 32) 
                return false;
        });

        $('#MiddleName').keypress(function( e ) {
            if(e.which === 32) 
                return false;
        });

        $('#LastName').keypress(function( e ) {
            if(e.which === 32) 
                return false;
        });

        $('#Salary').on('change', function() {
            salaryFetchFn($(this).val());
            
            $('#salary-error').html("");
            $('#basicsalary-error').html("");
            $('#medicalallowance-error').html("");
            $('#homerentallowance-error').html("");
            $('#transportallowance-error').html("");
            $('#bonus-error').html("");
            $('#others-error').html("");
            $('#tax-error').html("");
            $('#profidentfund-error').html("");
            $('#othersdec-error').html("");
        });

        function calcNetSalary() {
            var totalearning = 0;
            var totaldeduction = 0;
            var g=0;
            var l=0;
            $.each($('#dynamicTable').find('.EarningAmount'), function() {
                ++g;
                if(parseInt(g)<=9){
                    g="0"+g;
                }
                if ($(this).val() != '' && !isNaN($(this).val()) && $('#Status'+g).val()=="Active") {
                    totalearning += parseFloat($(this).val());
                }
            });
            $.each($('#dynamicTable').find('.DeductionAmount'), function() {
                ++l;
                if(parseInt(l)<=9){
                    l="0"+l;
                }
                if ($(this).val() != '' && !isNaN($(this).val()) && $('#Status'+l).val()=="Active") {
                    totaldeduction += parseFloat($(this).val());
                }
            });

            var netsalary=parseFloat(totalearning)-parseFloat(totaldeduction);
            $('#totalearnings').html(numformat(totalearning.toFixed(2)));
            $('#totaldeductions').html(numformat(totaldeduction.toFixed(2)));
            $('#netsalarylbl').html(numformat(netsalary.toFixed(2)));
            $('#NetSalary').val(netsalary.toFixed(2));
        }

        function earningamntFn(ele) {
            calcNetSalary();
            var cid=parseInt($(ele).closest('tr').find('.vals').val());
            if(parseInt(cid) <= 9){
                cid=`0${cid}`;
            }
            $(`#EarningAmount${cid}`).css("background", "white");
        }

        function deductionamntFn(ele) {
            calcNetSalary();
            var cid=parseInt($(ele).closest('tr').find('.vals').val());
            if(parseInt(cid) <= 9){
                cid=`0${cid}`;
            }
            $(`#DeductionAmount${cid}`).css("background", "white");
        }

        function statusvalfn(ele) {
            calcNetSalary();
            var cid=parseInt($(ele).closest('tr').find('.vals').val());
            if(parseInt(cid) <= 9){
                cid=`0${cid}`;
            }
            $(`#select2-Status${cid}-container`).parent().css('background-color',"white");
        }

        function shiftFn() {
            $('#shift-error').html("");
        }

        function supervisorFn() {
            $('#supervisor-error').html("");
        }

        function employmentTypeFn() {
            var emptype=$('#EmploymentType').val();
            if(parseInt(emptype)==2){
                $(".contractdocs").show();
            }
            else{
                $(".contractdocs").hide();
            }
            $('#SignDate').val("");
            $('#RenewDate').val("");
            $('#ContractDuration').val("");
            $('#ContractMemo').val("");
            $('#signdate-error').html("");
            $('#renewdate-error').html("");
            $('#contractdur-error').html("");
            $('#contractmemo-error').html("");
            $('#employmenttype-error').html("");
        }

        function hiredDateVal() {
            $('#hireddate-error').html("");
        }

        function descriptionfn() {
            $('#memo-error').html("");
        }

        function statusFn() {
            $('#status-error').html("");
        }

        function cleargendererror(){
            $('#gender-error').html("");
        }

        function clearDobError() {
            $('#dob-error').html("");
        }

        function TinNumberCounter(){
            var tin=$('#Tin').val();
            var len=tin.length;
            $('#tinCounter').html(len+'/13');
        }

        function clearTinnumberError() {
            $('#TinNumber-error').html("");
        }

        function clearNationalityError() {
            $('#nationality-error').html("");
        }

        function martialStatusFn() {
            $('#martialstatus-error').html("");
        }

        function clearCountryError() {
            $('#country-error').html("");
        }

        function cityFn() {
            $('#city-error').html("");
        }

        function showguarantdoc() {
            $('#guarantershowdoc').hide();
            $('#guaranterhidedoc').show();
            $('#guaranteddocontent').show();
        }

        function hideguarantdoc() {
            $('#guarantershowdoc').show();
            $('#guaranterhidedoc').hide();
            $('#guaranteddocontent').hide();
        }

        $('#city-dd').on('change', function() {
            var cityval= $('#city-dd').val();
            $('#subcity-dd').empty();
            var subdef = '<option selected value=""></option>';
            var subopt = $("#subcitycbx > option").clone();
            $('#subcity-dd').append(subopt);
            $("#subcity-dd option[label!='"+cityval+"']").remove();  
            $('#subcity-dd').append(subdef);
            $('#subcity-dd').select2
            ({
                placeholder: "Select Subcity here",
            });
            $('#city-error').html("");
        });

        function clearSubcityError() {
            $('#subcity-error').html("");
        }

        function clearWoredaError() {
            $('#Woreda-error').html("");
        }

        function clearMobileError() {
            $('#Mobilenumber-error').html("");
        }

        function clearpPhoneError() {
            $('#Phonenumber-error').html("");
        }

        function clearEmailError() {
            $('#Email-error').html("");
        }

        function clearPassportnoError() {
            $('#Passport-error').html("");
        }

        function clearResidenceidError() {
            $('#Residenceid-error').html("");
        }

        function nationalIdFn() {
            $('#nationalid-error').html("");
        }

        function drivingLicenceFn() {
            $('#drivinglicence-error').html("");
        }

        function postcodeFn() {
            $('#postcode-error').html("");
        }

        function addressFn() {
            $('#address-error').html("");
        }

        function personalMemoFn() {
            $('#personalmemo-error').html("");
        }

        function accessStatusFn() {
            var accsett = $('#AccessStatus').val();
            $('#AccessRole').empty();
            $('#roledatacanvas').empty();
            $('#role_data_div').hide();
            if(accsett == "Enable"){
                getRoleDataFn();
                
            }
            $('#accstatus-error').html("");
        }

        function accessRoleFn() {
            $('#accrole-error').html("");
        }

        function accessMemoFn() {
            $('#accessmemo-error').html("");
        }

        function enableAttFn() {
            $('#enableatt-error').html("");
        }

        function enableHolidayFn() {
            $('#enableholiday-error').html("");
        }

        function attendanceMemoFn() {
            $('#attmemo-error').html("");
        }

        function emergencyNameFn() {
            $('#emergencyname-error').html("");
        }

        function emergencyPhoneFn() {
            $('#emergencyphone-error').html("");
        }

        function emergencyAddFn() {
            $('#emergencyaddress-error').html("");
        }

        function emergencyMemoFn() {
            $('#emergencymemo-error').html("");
        }

        function guarantorNameFn() {
            $('#guarantorname-error').html("");
        }

        function guarantorPhoneFn() {
            $('#guarantorphone-error').html("");
        }

        function guarantorAddFn() {
            $('#guarantoraddress-error').html("");
        }

        function pinFn() {
            $('#pin-error').html("");
        }

        function cardNumFn() {
            $('#cardnum-error').html("");
        }

        function enrolldevFn() {
            $('#enroll-error').html("");
        }

        function biometricMemoFn() {
            $('#biometricmemo-error').html("");
        }

        function bankNameFn() {
            $('#bankname-error').html("");
        }

        function bankAccNumFn() {
            $('#bankaccnumber-error').html("");
        }

        function providentFundAccFn() {
            $('#providentfundacc-error').html("");
        }

        function pensionNumFn() {
            $('#pensionnumber-error').html("");
        }

        function payrollMemoFn() {
            $('#payrollmemo-error').html("");
        }

        function customizeSalaryFn() {
            var cusSl = $('#UseCustomizedSalary').val();
            var pensionpercent = $('#EmployeePension').val() || 0;
            if(parseInt(cusSl) == 0 && parseFloat(pensionpercent) > 0){
                $('#salarycontainer').show();
                $("#earningDynamicTable > tbody").empty();
                $("#deductionDynamicTable > tbody").empty();
                $('#addearningbtn').hide();
                $('#adddeductionbtn').hide();
                nonTaxableFn(this);
                taxableFn(this);
                calculateGrandTotal();
                calculateTotalDeduction();
            }
            else if(parseInt(cusSl) == 1){
                $('#salarycontainer').hide();
                $('#Salary').val(null).select2
                ({
                    placeholder: "Select Salary here",
                });
                appendDefaultSalaryComp();
                $('#addearningbtn').show();
                $('#adddeductionbtn').show();
            }
            else if(parseInt(cusSl) == 0 && parseFloat(pensionpercent) <= 0){
                toastrMessage('error',"This employee cannot select a pre-defined salary because no pension percentage is defined.</br>Please create a salary here","Error");
            }
            $('#payrollSalaryId').val("");
            $('#summcompanypension').html("0.00");
            $('#companypensiondiv').attr("title","");
            $('#summcompanypensionInp').val("");
            $('#salarydynamictable').show();
            $('#customizesalary-error').html("");
            $('#salary-error').html("");
        }

        function basicsalaryFn() {
            $('#basicsalary-error').html("");
            calculateNetSalary();
        }

        function netsalaryFn() {
            $('#netsalary-error').html("");
        }

        function medicalallowanceFn() {
            $('#medicalallowance-error').html("");
            calculateNetSalary();
        }

        function homerentallowanceFn() {
            $('#homerentallowance-error').html("");
            calculateNetSalary();
        }

        function transportallowanceFn() {
            $('#transportallowance-error').html("");
            calculateNetSalary();
        }

        function bonusFn() {
            $('#bonus-error').html("");
            calculateNetSalary();
        }

        function otherearningFn() {
            $('#others-error').html("");
            calculateNetSalary();
        }
        
        function taxFn() {
            $('#tax-error').html("");
            calculateNetSalary();
        }

        function profidentfundFn() {
            $('#profidentfund-error').html("");
            calculateNetSalary();
        }

        function loanFn() {
            $('#loan-error').html("");
            calculateNetSalary();
        }

        function costSharingFn() {
            $('#costsharing-error').html("");
            calculateNetSalary();
        }

        function othersdeductionFn() {
            $('#othersdec-error').html("");
            calculateNetSalary();
        }

        function paymentTypeFn() {
            var ptype=$('#PaymentType').val();
            if(ptype=="Bank-Transfer"){
                $('.bankprop').show();
                $('#Bank').val(null).trigger('change').select2
                ({
                    placeholder: "Select Bank here",
                });
            }
            if(ptype=="Cash"){
                $('.bankprop').hide();
                $('#Bank').val(1).trigger('change').select2
                ({
                    placeholder: "Select Bank here",
                });
            }
            $('#BankAccountNumber').val("");
            $('#ProvidentFundAccount').val("");
            $('#bankname-error').html("");
            $('#bankaccnumber-error').html("");
            $('#providentfundacc-error').html("");
            $('#paymenttype-error').html("");
        }

        function monthlyworkhrfn() {
            $('#monthlyworkhr-error').html("");
        }

        function paymentPeriodFn() {
            $('#paymentperiod-error').html("");
        }

        function signDateVal() {
            var signDate=$('#SignDate').val();
            $('#RenewDate').daterangepicker({ 
                singleDatePicker: true,
                showDropdowns: true,
                autoApply:true,
                minDate:signDate,
                maxDate:"2050-01-01",
                locale: {
                    format: 'YYYY-MM-DD'
                }
            });
            $('#RenewDate').val("");
            //flatpickr('#RenewDate', { dateFormat: 'Y-m-d',clickOpens:true,minDate:signDate,maxDate:"2050-01-01"});
            $('#signdate-error').html("");
        }

        function renewDateVal() {
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/getDayDiff',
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
                    $('#ContractDuration').val(data.days);
                }
            });
            $('#renewdate-error').html("");
            $('#contractdur-error').html("");
        }

        function contractDurationFn() {
            $('#contractdur-error').html("");
        }

        function contractMemoFn() {
            $('#contractmemo-error').html("");
        }

        function leaveAllocMemoFn() {
            $('#leaveallocation-error').html("");
        }

        function removeActualPhotoFn() {
            $('#imagePreview').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
            $('#actimageclosebtn').hide();
            $('#actualPhoto').val("");
        }

        function removeBioPhotoFn() {
            $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
            $('#bioimageclosebtn').hide();
            $('#bioPhoto').val("");
        }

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
            var costsharing= $('#CostSharingDeduction').val()||0;
            var otherdeduction= $('#OtherDeduction').val()||0;

            var earnings=parseFloat(basicsalary)+parseFloat(medicalallowance)+parseFloat(homerentallowance)+parseFloat(transportallowance)+parseFloat(bonus)+parseFloat(otherearning);
            var deductions=parseFloat(tax)+parseFloat(profidentfund)+parseFloat(loan)+parseFloat(costsharing)+parseFloat(otherdeduction);
            var netsalary=parseFloat(earnings)-parseFloat(deductions);
            
            $('#netsalarylbl').html("Net Salary: "+numformat(netsalary.toFixed(2)));
            $('#NetSalary').val(netsalary.toFixed(2));
        }

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    //$('#imagePreview').css('background-image', 'url('+e.target.result +')');
                    $('#imagePreview').attr("src",e.target.result);
                    $('#imagePreview').hide();
                    $('#imagePreview').fadeIn(650);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imageUpload").change(function() {
            readURL(this);
            $('#actimageclosebtn').show();
        });

        function readBioURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#bioImagePreview').attr("src",e.target.result);
                    $('#bioImagePreview').hide();
                    $('#bioImagePreview').fadeIn(650);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#bioImageUpload").change(function() {
            readBioURL(this);
            $('#bioimageclosebtn').show();
        });

        function readResumeFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#resumeIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#resumeFile").change(function() {
            readResumeFile(this);
            $('#resumecard').show();
            $('#resumeclearbtndiv').show();
            $('#ResumeFileName').val('resume');
            $('#resumedoc-error').html("");
        });

        function resumeDocFn() {
            $('#guarantorcard').hide();
            $('#resumeclearbtndiv').hide();
            $('#resumeFile').val("");
            $('#ResumeFileName').val("");
            $('#resumedoc-error').html("");
        }

        function readGuarantorFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#guarantorIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#guarantorFile").change(function() {
            readGuarantorFile(this);
            $('#guarantorcard').show();
            $('#guarantorclearbtn').show();
            $('#GuarantorFileName').val('resume');
            $('#guarantordoc-error').html("");
        });

        function guarantorBtnDocFn() {
            $('#guarantorcard').hide();
            $('#guarantorclearbtn').hide();
            $('#guarantorFile').val("");
            $('#GuarantorFileName').val("");
            $('#guarantordoc-error').html("");
        }

        function readWorkExpFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#workexpIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#workExpFile").change(function() {
            readWorkExpFile(this);
            $('#workexpcard').show();
            $('#workexpclearbtndiv').show();
            $('#WorkexpFileName').val('workexp');
            $('#workexp-error').html("");
        });

        function workDocFn() {
            $('#workexpcard').hide();
            $('#workexpclearbtndiv').hide();
            $('#workExpFile').val("");
            $('#WorkexpFileName').val("");
            $('#workexp-error').html("");
        }

        function readAwardDocFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#awardIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#awardFile").change(function() {
            readAwardDocFile(this);
            $('#awarddoccard').show();
            $('#awarddcoumentbtndiv').show();
            $('#awardFileName').val('awardfile');
            $('#award-error').html("");
        });

        function awardDocFn() {
            $('#awarddoccard').hide();
            $('#awarddcoumentbtndiv').hide();
            $('#awardFile').val("");
            $('#awardFileName').val("");
            $('#award-error').html("");
        }

        function readTrainigDocFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#trainingIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#trainingFile").change(function() {
            readTrainigDocFile(this);
            $('#trainingdoccard').show();
            $('#trainingdocbtndiv').show();
            $('#trainingFileName').val('trainingfile');
            $('#training-error').html("");
        });

        function trainingDocFn() {
            $('#trainingdoccard').hide();
            $('#trainingdocbtndiv').hide();
            $('#trainingFile').val("");
            $('#trainingFileName').val("");
            $('#training-error').html("");
        }

        function readRecDocFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#recIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#recFile").change(function() {
            readRecDocFile(this);
            $('#recdoccard').show();
            $('#recdocbtndiv').show();
            $('#recFileName').val('recommendation');
            $('#rec-error').html("");
        });

        function recDocFn() {
            $('#recdoccard').hide();
            $('#recdocbtndiv').hide();
            $('#recFile').val("");
            $('#recFileName').val("");
            $('#rec-error').html("");
        }

        function readOtherDocFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#otherIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#otherFile").change(function() {
            readOtherDocFile(this);
            $('#otherdoccard').show();
            $('#otherdocbtndiv').show();
            $('#otherFileName').val('others');
            $('#otherdoc-error').html("");
        });

        function otherDocFn() {
            $('#otherdoccard').hide();
            $('#otherdocbtndiv').hide();
            $('#otherFile').val("");
            $('#otherFileName').val("");
            $('#otherdoc-error').html("");
        }

        function signedContractFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#signedContIframe').attr("src",e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#signedContract").change(function() {
            signedContractFile(this);
            $('#signedContractCard').show();
            $('#signedcontractdiv').show();
            $('#SignedDocFileName').val('signed');
            $('#signeddoc-error').html("");
        });

        function signedContractFn() {
            $('#signedContractCard').hide();
            $('#signedcontractdiv').hide();
            $('#signedContract').val("");
            $('#SignedDocFileName').val("");
            $('#signeddoc-error').html("");
        }

        function documentationMemoFn() {
            $('#documentmemo-error').html("");
        }

        function hierarchyviewFn() {
            $('#hierarchyviewdiv').show();
        }

        function departmentNameFn() {
            $('#name-error').html("");
        }

        function parentdepFn() {
            $('#parentdep-error').html("");
        }

        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
        
    </script>
@endsection
