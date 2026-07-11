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
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Employee</h3>
                            <ul class="nav nav-tabs justify-content-end" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="TableView-tab" data-toggle="tab" href="#tableview" aria-controls="tableview" role="tab" aria-selected="false">Table View</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="HierarchyView-tab" data-toggle="tab" href="#hierarchyview" aria-controls="hierarchyview" role="tab" aria-selected="true" onclick="hierarchyviewFn()">Hierarchy View</a>                                
                                </li>
                            </ul>
                            <input type="hidden" class="form-control" name="currentdateval" id="currentdateval" value="{{$currentdate}}" readonly/>
                            @can('Employee-Add')

                                <button type="button" class="btn btn-gradient-info btn-sm addemployees" data-toggle="modal" data-target="#inlineForm">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tableview" aria-labelledby="tableview" role="tabpanel">
                                    <div style="width:98%; margin-left:1%;">
                                        <div>
                                            <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th style="width:3%;">#</th>
                                                        <th>Photo</th>
                                                        <th>Employee ID</th>
                                                        <th>Full Name</th>
                                                        <th>Gender</th>
                                                        <th>Branch</th>
                                                        <th>Department</th>
                                                        <th>Position</th>
                                                        <th>Salary</th>
                                                        <th>Shift</th>
                                                        <th>Employment Type</th>
                                                        <th>Status</th>
                                                        <th style="width:5%;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="hierarchyview" aria-labelledby="hierarchyview" role="tabpanel">
                                    <div class="row" id="hierarchyviewdiv">
                                        <div class="col-xl-12 col-md-12 col-sm-12 mb-1">
                                            <div id="my_tree" style="width: 100%;"></div>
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
                            <div class="col-lg-12 col-md-12 col-12">
                               <ul class="nav nav-tabs note" role="tablist">
                                    <li class="nav-item genformnavcon">
                                        <a class="nav-link genformnav disabled" id="General-tab" data-toggle="tab" href="#generalinformationview" aria-controls="generalinformationview" role="tab" aria-selected="false" style="color: #6e6b7b;text-align:left;">General Information</a>
                                    </li>
                               </ul>
                               <div class="tab-content genformtabcon" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane genformtab active" id="generalinformationview" aria-labelledby="generalinformationview" role="tabpanel">
                                        <div class="col-lg-12 col-md-12 col-12 mt-1">
                                            <div class="row">
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <label strong style="font-size: 14px;">First Name</label><label style="color: red; font-size:16px;">*</label>
                                                    <div class="form-group">
                                                        <input type="text" placeholder="First Name" class="form-control" name="FirstName" id="FirstName" onkeyup="firstNameFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="firstname-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12">
                                                    <label strong style="font-size: 14px;">Middle Name</label><label style="color: red; font-size:16px;">*</label>
                                                    <div class="form-group">
                                                        <input type="text" placeholder="Middle Name" class="form-control" name="MiddleName" id="MiddleName" onkeyup="middleNameFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="middlename-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12">
                                                    <label strong style="font-size: 14px;">Last Name</label><label style="color: red; font-size:16px;">*</label>
                                                    <div class="form-group">
                                                        <input type="text" placeholder="Last Name" class="form-control" name="LastName" id="LastName" onkeyup="lastNameFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="lastname-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 mb-1">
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
                                                <div class="col-xl-3 col-md-6 col-sm-12 mb-1">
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
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
                                                    <label style="font-size: 14px;">Position</label><label style="color: red; font-size:16px;">*</label>
                                                    <select class="select2 form-control" name="Position" id="Position" onchange="positionFn()"></select>
                                                    <span class="text-danger">
                                                        <strong id="position-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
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
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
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
                                                <div class="col-xl-3 col-md-6 col-sm-12 mb-1">
                                                    <label style="font-size: 14px;">Supervisor/ Immedaite Manager</label><label style="color: red; font-size:16px;">*</label>
                                                    <select class="select2 form-control" name="SupervisorOrImmedaiteManager" id="SupervisorOrImmedaiteManager" onchange="supervisorFn()">
                                                        @foreach ($employee as $employee)
                                                        <option value="{{$employee->id}}">{{$employee->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger">
                                                        <strong id="supervisor-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-3 col-md-6 col-sm-12 mb-1">
                                                    <label style="font-size: 14px;">Employment Type</label><label style="color: red; font-size:16px;">*</label>
                                                    <select class="select2 form-control" name="EmploymentType" id="EmploymentType" onchange="employmentTypeFn()">
                                                        @foreach ($employment as $employment)
                                                        <option value="{{$employment->id}}">{{$employment->EmploymentTypeName}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger">
                                                        <strong id="employmenttype-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
                                                    <label style="font-size: 14px;">Hired Date<b style="color:red;">*</b></label>
                                                    <input type="text" id="HiredDate" name="HiredDate" class="form-control" placeholder="YYYY-MM-DD" onchange="hiredDateVal()"/>
                                                    <span class="text-danger">
                                                        <strong id="hireddate-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
                                                    <label strong style="font-size: 14px;">Memo</label>
                                                    <textarea type="text" placeholder="Write Memo here..." class="form-control" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                                    <span class="text-danger">
                                                        <strong id="memo-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-md-6 col-sm-12 mb-1">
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
                                    </div>
                               </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-12 mt-1">
                                <ul class="nav nav-tabs nav-fill" role="tablist">
                                    <li class="nav-item formnavcon note">
                                        <a class="nav-link formnav active" id="Personal-tab" data-toggle="tab" href="#personalview" aria-controls="personalview" role="tab" aria-selected="false">Personal Information</a>
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="AccessSetting-tab" data-toggle="tab" href="#accessSetting" aria-controls="accessSetting" role="tab" aria-selected="true">Access Setting</a>                                
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="AttendanceSetting-tab" data-toggle="tab" href="#attendanceSetting" aria-controls="attendanceSetting" role="tab" aria-selected="true">Attendance Setting</a>                                
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="Emergency-tab" data-toggle="tab" href="#emergencycontact" aria-controls="emergencycontact" role="tab" aria-selected="true">Emergency Contact</a>                                
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="Biometric-tab" data-toggle="tab" href="#biometricinformation" aria-controls="biometricinformation" role="tab" aria-selected="true">Biometric Information</a>                                
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="Payroll-tab" data-toggle="tab" href="#payrollsetting" aria-controls="payrollsetting" role="tab" aria-selected="true">Payroll Setting</a>                                
                                    </li>
                                    <li class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="Documentation-tab" data-toggle="tab" href="#documentation" aria-controls="documentation" role="tab" aria-selected="true">Documentation</a>                                
                                    </li>
                                    <li id="cont-tab" class="nav-item formnavitm note" style="border-left: 0.1px solid #d9d7ce;">
                                        <a class="nav-link formnav" id="Contract-tab" data-toggle="tab" href="#contractsetting" aria-controls="contractsetting" role="tab" aria-selected="true">Contract Information</a>                                
                                    </li>
                                </ul>
                                <div class="tab-content formtabcon" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane formtab active" id="personalview" aria-labelledby="personalview" role="tabpanel">
                                        <div class="row">   
                                            <div class="col-lg-10 col-md-12 col-12 mt-1">
                                                <div class="row ml-1">
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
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
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" for="fp-default">DOB <i style="font-size: 11px;">(Date of Birth)</i><b style="color:red;">*</b></label>
                                                        <input type="text" name="Dob" id="Dob" class="form-control" placeholder="YYYY-MM-DD" onchange="clearDobError()"  />
                                                        <span class="text-danger">
                                                            <strong id="dob-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" class="form-label" for="Tin">TIN</label>
                                                        <input type="text" name="Tin" id="Tin" class="form-control" minlength="10" maxlength="13" placeholder="Taxpayer identification number" onkeypress="return ValidateNum(event);" onkeydown="clearTinnumberError()" onkeyup="TinNumberCounter()"/>
                                                        <span><label strong style="font-size: 14px;color" id="tinCounter">0/13</label></span></br>
                                                        <span class="text-danger">
                                                            <strong id="TinNumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mt-1">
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
                                                    
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mt-1">
                                                        <label style="font-size: 14px;">Martial Status</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="MartialStatus" id="MartialStatus" onchange="martialStatusFn()">
                                                            <option value=""></option>
                                                            <option value="Single">Single</option>
                                                            <option value="Married">Married</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="martialstatus-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-2 col-md-6 col-sm-12">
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
                                                    <div class="col-xl-2 col-md-6 col-sm-12">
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
                                                    <div class="col-xl-2 col-md-6 col-sm-12">
                                                        <label style="font-size: 14px;" class="form-label">Subcity<b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" name="subcity" id="subcity-dd" onchange="clearSubcityError()">
                                                            <option selected value=13>-</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="subcity-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-2 col-md-6 col-sm-12">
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
                                                    
                                                    <div class="col-lg-4 col-md-12 col-12">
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
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" class="form-label">Email</label>
                                                        <input type="text" id="Email" name="Email" class="form-control" placeholder="Email address here" onkeydown="clearEmailError()" onkeyup="ValidateEmail(this);"/>
                                                        <span class="text-danger">
                                                            <strong id="Email-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mt-1">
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
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" class="form-label" for="NationalIdNumber">National ID</label>
                                                        <input type="text" name="NationalIdNumber" id="NationalIdNumber" class="form-control" placeholder="National ID" onkeypress="return ValidateNum(event);" onkeyup="nationalIdFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="nationalid-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" class="form-label" for="DrivingLicenseNumber">Driving License No.</label>
                                                        <input type="text" name="DrivingLicenseNumber" id="DrivingLicenseNumber" class="form-control" placeholder="Driving license number" onkeypress="return ValidateNum(event);" onkeyup="drivingLicenceFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="drivinglicence-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;" class="form-label" for="Postcode">Postcode</label>
                                                        <input type="text" name="Postcode" id="Postcode" class="form-control" placeholder="Postal code" onkeypress="return ValidateNum(event);" onkeyup="postcodeFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="postcode-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-md-6 col-sm-12 mb-1 mt-1">
                                                        <label strong style="font-size: 14px;">Address/ Location</label>
                                                        <textarea type="text" placeholder="Write Specific address here..." class="form-control" rows="2" name="Address" id="Address" onkeyup="addressFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="address-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-md-6 col-sm-12 mb-1 mt-1">
                                                        <label strong style="font-size: 14px;">Personal Information Memo</label>
                                                        <textarea type="text" placeholder="Write Personal information memo here" class="form-control" rows="2" name="PersonalMemo" id="PersonalMemo" onkeyup="personalMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="personalmemo-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-12 col-12 mt-1">
                                                <p class="mt-1" style="text-align: center;margin-bottom:-50px;"><label style="font-size: 14px;">Photo</label></p>
                                                <div class="avatar-upload">
                                                    <div class="avatar-edit">
                                                        <input type='file' id="imageUpload" name="imageUpload" accept=".png, .jpg, .jpeg" />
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
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane formtab" id="accessSetting" aria-labelledby="accessSetting" role="tabpanel">
                                        <div class="row ml-1 mb-1 mr-1">  
                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Access Status</label><label style="color: red; font-size:16px;">*</label>
                                                <select class="select2 form-control" name="AccessStatus" id="AccessStatus" onchange="accessStatusFn()">
                                                    <option value="Enable">Enable</option>
                                                    <option value="Disable">Disable</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="accstatus-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Access Role</label>
                                                <select class="select2 form-control" name="AccessRole" id="AccessRole" onchange="accessRoleFn()"></select>
                                                <span class="text-danger">
                                                    <strong id="accrole-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                <label strong style="font-size: 14px;">Access Setting Memo</label>
                                                <textarea type="text" placeholder="Write Access setting memo here..." class="form-control" rows="2" name="AccessMemo" id="AccessMemo" onkeyup="accessMemoFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="accessmemo-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane formtab" id="attendanceSetting" aria-labelledby="attendanceSetting" role="tabpanel">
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
                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                <label strong style="font-size: 14px;">Attendance Setting Memo</label>
                                                <textarea type="text" placeholder="Write Attendance setting memo here..." class="form-control" rows="2" name="AttendanceMemo" id="AttendanceMemo" onkeyup="attendanceMemoFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="attmemo-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane formtab" id="emergencycontact" aria-labelledby="emergencycontact" role="tabpanel">
                                        <div class="row ml-1 mb-1 mr-1">  
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Emergency Contact Name</label>
                                                <input type="text" id="EmergencyName" name="EmergencyName" class="form-control" placeholder="Emergency contact person name" onkeyup="emergencyNameFn()">
                                                <span class="text-danger">
                                                    <strong id="emergencyname-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Emergency Contact Phone Number</label>
                                                <input type="number" id="EmergencyPhone" name="EmergencyPhone" onkeypress="return ValidateNum(event);" class="form-control" placeholder="Emergency contact mobile or office phone number" onkeyup="emergencyPhoneFn()/>
                                                <span class="text-danger">
                                                    <strong id="emergencyphone-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Emergency Contact Address/ Location</label>
                                                <textarea type="text" placeholder="Write Specific address here..." class="form-control" rows="2" name="EmergencyAddress" id="EmergencyAddress" onkeyup="emergencyAddFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="emergencyaddress-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label strong style="font-size: 14px;">Emergency Contact Memo</label>
                                                <textarea type="text" placeholder="Write Emergency contact memo here..." class="form-control" rows="2" name="EmergencyMemo" id="EmergencyMemo" onkeyup="emergencyMemoFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="emergencymemo-error"></strong>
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
                                                    <div class="col-lg-12 col-md-12 col-12 mt-1">
                                                        <label strong style="font-size: 14px;">Biometric Memo</label>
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
                                                                <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftthumblbl"></label></td>
                                                                <td style="width:4;"></td>
                                                                <td style="width:24;"><label style="font-size:12px;" class="form-label">Right Thumb</label></td>
                                                                <td style="width:24;"><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightthumblbl"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size:12px;" class="form-label">Left Index</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftindexlbl"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size:12px;" class="form-label">Right Index</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightindexlbl"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size:12px;" class="form-label">Left Middle</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftmiddlelbl"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size:12px;" class="form-label">Right Middle</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightmiddlelbl"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size:12px;" class="form-label">Left Ring</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftringlbl"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size:12px;" class="form-label">Right Ring</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightringlbl"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size:12px;" class="form-label">Left Pinky</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="leftpinkylbl"></label></td>
                                                                <td></td>
                                                                <td><label style="font-size:12px;" class="form-label">Right Pinky</label></td>
                                                                <td><label style="font-size:12px;font-weight:bold;" class="form-label" id="rightpinkylbl"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    <div class="col-lg-5 col-md-12 col-12 mt-1">
                                                        <label style="font-size: 14px;color:#FFFFFF" class="faceidcls">.</label>
                                                        <button id="syncbutton" type="button" class="btn btn-outline-info waves-effect faceidcls" title="Get Face ID data from the device" style="width: 100%;">Get FaceID</button></br>
                                                        <p class="mt-1" style="text-align: center;margin-bottom:-50px;"><label style="font-size: 14px;">Biometric Photo</label></p>
                                                        <div class="avatar-upload">
                                                            <div class="avatar-edit">
                                                                <input type='file' id="bioImageUpload" name="bioImageUpload" accept=".png, .jpg, .jpeg" />
                                                                <label for="bioImageUpload"><p style="text-align: center;margin-top:5px;color:#757575"><i class="fa fa-pencil fa-lg" aria-hidden="true"></i></p></label>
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
                                    <div class="tab-pane formtab" id="payrollsetting" aria-labelledby="payrollsetting" role="tabpanel">
                                        <div class="row mb-1">
                                            <div class="col-lg-5 col-md-12 col-12">
                                                <div class="divider ">
                                                    <div class="divider-text">Payment Type & Bank Information</div>
                                                </div>
                                                <div class="row ml-1">
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Payment Type</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="PaymentType" id="PaymentType" onchange="paymentTypeFn()">
                                                            <option value=""></option>
                                                            <option value="Bank-Transfer">Bank-Transfer</option>
                                                            <option value="Cash">Cash</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="paymenttype-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Payment Period</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="PaymentPeriod" id="PaymentPeriod" onchange="paymentPeriodFn()">
                                                            <option value=""></option>
                                                            <option value="Monthly">Monthly</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="paymentperiod-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1 bankprop">
                                                        <label style="font-size: 14px;">Bank</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="Bank" id="Bank" onchange="bankNameFn()">
                                                            @foreach ($banks as $banks)
                                                            <option value="{{$banks->id}}">{{$banks->BankName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="bankname-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1 bankprop">
                                                        <label style="font-size: 14px;">Bank Account</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="text" name="BankAccountNumber" id="BankAccountNumber" class="form-control" placeholder="Bank account number" onkeypress="return ValidateNum(event);" onkeyup="bankAccNumFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="bankaccnumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1 bankprop">
                                                        <label style="font-size: 14px;">Provident Fund Account</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="text" name="ProvidentFundAccount" id="ProvidentFundAccount" class="form-control" placeholder="Provident fund account" onkeypress="return ValidateNum(event);" onkeyup="providentFundAccFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="providentfundacc-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Pension Number</label>
                                                        <input type="text" name="PensionNumber" id="PensionNumber" class="form-control" placeholder="Pension number" onkeypress="return ValidateNum(event);" onkeyup="pensionNumFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="pensionnumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12 mb-1">
                                                        <label strong style="font-size: 14px;">Payroll Memo</label>
                                                        <textarea type="text" placeholder="Write Payroll memo here..." class="form-control" rows="2" name="PayrollMemo" id="PayrollMemo" onkeyup="payrollMemoFn()"></textarea>
                                                        <span class="text-danger">
                                                            <strong id="payrollmemo-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7 col-md-12 col-12">
                                                
                                                <div class="row mr-1" style="display: none;">
                                                    <div class="col-lg-4 col-md-12 col-12">
                                                        <label style="font-size: 14px;">Use Customized Salary</label><label style="color: red; font-size:16px;">*</label>
                                                        <select class="select2 form-control" name="UseCustomizedSalary" id="UseCustomizedSalary" onchange="customizeSalaryFn()">
                                                            <option value="0">No</option>
                                                            <option value="1">Yes</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="customizesalary-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="divider ml-1">
                                                    <div class="divider-text">Salary Earnings</div>
                                                </div>
                                                <div class="row mr-1 ml-1">
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Basic Salary</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Basic Salary" class="form-control salaryprop" name="BasicSalary" id="BasicSalary" onkeypress="return ValidateNum(event);" onkeyup="basicsalaryFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="basicsalary-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Medical Allowance</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Medical Allowance" class="form-control salaryprop" name="MedicalAllowance" id="MedicalAllowance" onkeypress="return ValidateNum(event);" onkeyup="medicalallowanceFn()" />
                                                        <span class="text-danger">
                                                            <strong id="medicalallowance-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Home Rent Allowance</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Home Rent Allowance" class="form-control salaryprop" name="HomeRentAllowance" id="HomeRentAllowance" onkeypress="return ValidateNum(event);" onkeyup="homerentallowanceFn()" />
                                                        <span class="text-danger">
                                                            <strong id="homerentallowance-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Transport Allowance</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Transport Allowance" class="form-control salaryprop" name="TransportAllowance" id="TransportAllowance" onkeypress="return ValidateNum(event);" onkeyup="transportallowanceFn()" />
                                                        <span class="text-danger">
                                                            <strong id="transportallowance-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Bonus</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Bonus" class="form-control salaryprop" name="Bonus" id="Bonus" onkeypress="return ValidateNum(event);" onkeyup="bonusFn()" />
                                                        <span class="text-danger">
                                                            <strong id="bonus-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Other Earning</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Other Earning" class="form-control salaryprop" name="OtherEarning" id="OtherEarning" onkeypress="return ValidateNum(event);" onkeyup="otherearningFn()" />
                                                        <span class="text-danger">
                                                            <strong id="others-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="divider ml-1">
                                                    <div class="divider-text">Salary Deductions</div>
                                                </div>
                                                <div class="row mr-1 ml-1">
                                                    <div class="col-lg-2 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Tax</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Tax" class="form-control salaryprop" name="Tax" id="Tax" onkeypress="return ValidateNum(event);" onkeyup="taxFn()" />
                                                        <span class="text-danger">
                                                            <strong id="tax-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Provident Fund (PF)</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Provident Fund" class="form-control salaryprop" name="ProvidentFund" id="ProvidentFund" onkeypress="return ValidateNum(event);" onkeyup="profidentfundFn()" />
                                                        <span class="text-danger">
                                                            <strong id="profidentfund-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Loan</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Loan" class="form-control salaryprop" name="Loan" id="Loan" onkeypress="return ValidateNum(event);" onkeyup="loanFn()" />
                                                        <span class="text-danger">
                                                            <strong id="loan-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Cost Sharing Deduction</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Cost Sharing Deduction" class="form-control salaryprop" name="CostSharingDeduction" id="CostSharingDeduction" onkeypress="return ValidateNum(event);" onkeyup="costSharingFn()" />
                                                        <span class="text-danger">
                                                            <strong id="costsharing-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-lg-2 col-md-12 col-12 mb-1">
                                                        <label style="font-size: 14px;">Other Deduction</label><label style="color: red; font-size:16px;">*</label>
                                                        <input type="number" placeholder="Other Deduction" class="form-control salaryprop" name="OtherDeduction" id="OtherDeduction" onkeypress="return ValidateNum(event);" onkeyup="othersdeductionFn()" />
                                                        <span class="text-danger">
                                                            <strong id="othersdec-error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="row mr-1">
                                                    <div class="col-lg-12 col-md-12 col-12 mb-1" style="text-align: center;">
                                                        <label id="netsalarylbl" style="font-size: 16px;font-weight:bold"></label>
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

                                            <div class="col-lg-4 col-md-12 col-12 mt-1">
                                                <label strong style="font-size: 14px;">Documentation Memo</label>
                                                <textarea type="text" placeholder="Write Documentation memo here..." class="form-control" rows="2" name="DocumentationMemo" id="DocumentationMemo" onkeyup="documentationMemoFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="documentmemo-error"></strong>
                                                </span>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane formtab" id="contractsetting" aria-labelledby="contractsetting" role="tabpanel">
                                        <div class="row ml-1 mb-1 mr-1">  
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Sign Date<b style="color:red;">*</b></label>
                                                <input type="text" id="SignDate" name="SignDate" class="form-control" placeholder="YYYY-MM-DD" onchange="signDateVal()"/>
                                                <span class="text-danger">
                                                    <strong id="signdate-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Renew Date<b style="color:red;">*</b></label>
                                                <input type="text" id="RenewDate" name="RenewDate" class="form-control" placeholder="YYYY-MM-DD" onchange="renewDateVal()"/>
                                                <span class="text-danger">
                                                    <strong id="renewdate-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label style="font-size: 14px;">Contract Duration</label> <i>(<label style="font-size: 12px;">Days</label>)</i>
                                                <input type="text" id="ContractDuration" name="ContractDuration" class="form-control" placeholder="Contract Duration" onchange="contractDurationFn()" readonly/>
                                                <span class="text-danger">
                                                    <strong id="contractdur-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-12 mt-1">
                                                <label strong style="font-size: 14px;">Contract Memo</label>
                                                <textarea type="text" placeholder="Write Contract memo here..." class="form-control" rows="2" name="ContractMemo" id="ContractMemo" onkeyup="contractMemoFn()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="contractmemo-error"></strong>
                                                </span>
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
                        <input type="hidden" placeholder="" class="form-control" name="LeftThumbVal" id="LeftThumbVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="LeftIndexVal" id="LeftIndexVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="LeftMiddelVal" id="LeftMiddelVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="LeftRingVal" id="LeftRingVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="LeftPickyVal" id="LeftPickyVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="RightThumbVal" id="RightThumbVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="RightIndexVal" id="RightIndexVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="RightMiddleVal" id="RightMiddleVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="RightRingVal" id="RightRingVal" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="RightPickyVal" id="RightPickyVal" readonly="true" value=""/>
                        <input type="hidden" class="form-control" name="recId" id="recId" readonly="true" value=""/>     
                        <input type="hidden" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        <div style="display: none;">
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
                                                                <td style="width: 50%"><label strong style="font-size: 14px;">Employee ID</label></td>
                                                                <td style="width: 50%"><label id="employeeIdLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Full Name</label></td>
                                                                <td><label id="fullNameLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Branch</label></td>
                                                                <td><label id="BranchLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Department</label></td>
                                                                <td><label id="DepartmentLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Position</label></td>
                                                                <td><label id="PositionLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Salary</label></td>
                                                                <td><label id="SalaryLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Shift</label></td>
                                                                <td><label id="ShiftLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Supervisor/ Immedaite Manager</label></td>
                                                                <td><label id="SupervisorOrImmedaiteManagerLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Employment Type</label></td>
                                                                <td><label id="EmploymentTypeLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Hired Date</label></td>
                                                                <td><label id="HiredDateLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Memo</label></td>
                                                                <td><label id="DescriptionLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Status</label></td>
                                                                <td><label id="statuslbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table></br>
                                                        <table>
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
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Access Setting</h6>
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
                                                        <table>
                                                            <tr>
                                                                <td style="width: 50%"><label strong style="font-size: 14px;">Access Status</label></td>
                                                                <td style="width: 50%"><label id="AccessStatusLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Access Role</label></td>
                                                                <td><label id="AccessRoleLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Access Setting Memo</label></td>
                                                                <td><label id="AccessMemoLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                        <table>
                                                            <tr>
                                                                <td style="width: 55%"><label style="font-size: 14px;">Enable Attendance</label></td>
                                                                <td style="width: 45%"><label id="EnableAttendanceLbl" style="font-size: 14px;font-weight:bold;"></label></td>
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
                                    
                                    <div class="col-lg-6 col-md-12 col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Emergency Contact</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#emergencyInformation" id="emergencyinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="emergencyInformation">
                                                <div class="card-body">
                                                    <div>
                                                        <table>
                                                            <tr>
                                                                <td style="width: 50%"><label style="font-size: 14px;">Contact Name</label></td>
                                                                <td style="width: 50%"><label id="EmergencyNameLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Phone No.</label></td>
                                                                <td><label id="EmergencyPhoneLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Address</label></td>
                                                                <td><label id="EmergencyAddressLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contact Memo</label></td>
                                                                <td><label id="EmergencyMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                <h6 class="card-title">Contract Information</h6>
                                                <div class="heading-elements">
                                                    <ul class="list-inline mb-0">
                                                        <li>
                                                            <a data-toggle="collapse" data-target="#contractInformations" id="contractinfo" class="collapsiblecards"><i class="fa fa-chevron-down" aria-hidden="true"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="card-content collapse show otherinfocls" id="contractInformations">
                                                <div class="card-body">
                                                    <div>
                                                        <table>
                                                            <tr>
                                                                <td style="width: 55%"><label style="font-size: 14px;">Sign Date</label></td>
                                                                <td style="width: 45%"><label id="SignDateLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Renew Date</label></td>
                                                                <td><label id="RenewDateLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contract Duration</label></td>
                                                                <td><label id="ContractDurationLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label style="font-size: 14px;">Contract Memo</label></td>
                                                                <td><label id="ContractMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 col-12">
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
                                                                    <td style="width: 55%"><label style="font-size: 14px;">Payment Type</label></td>
                                                                    <td style="width: 45%"><label id="PaymentTypeLbl" style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Provident Fund Account</label></td>
                                                                    <td><label id="ProvidentFundAccountLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Pension Number</label></td>
                                                                    <td><label id="PensionNumberLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label style="font-size: 14px;">Payroll Memo</label></td>
                                                                    <td><label id="PayrollMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-lg-6 col-md-12 col-12">
                                                            <label style="font-size: 14px;font-weight:bold;">Earning & Deduction Information</label>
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
                                                                    <tr>
                                                                        <td style="text-align: center;"><label style="font-size: 12px;">09</label></td>
                                                                        <td><label style="font-size: 12px;">Loan</label></td>
                                                                        <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                                        <td style="text-align: center;"><label id="loaninfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="text-align: center;"><label style="font-size: 12px;">10</label></td>
                                                                        <td><label style="font-size: 12px;">Cost Sharing Deduction</label></td>
                                                                        <td style="text-align: center;"><label style="font-size:12px;font-weight:bold;">-</label></td>
                                                                        <td style="text-align: center;"><label id="costsharinginfo" style="font-size:12px;font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="text-align: center;"><label style="font-size: 12px;">11</label></td>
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
                                                                    <td style="width: 40%"><label strong style="font-size: 14px;">Gender</label></td>
                                                                    <td style="width: 60%"><label id="genderLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Date of Birth</label></td>
                                                                    <td><label id="DobLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">TIN</label></td>
                                                                    <td><label id="TinLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Nationality</label></td>
                                                                    <td><label id="nationalityLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Martial Status</label></td>
                                                                    <td><label id="MartialStatusLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Country</label></td>
                                                                    <td><label id="countryLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">City</label></td>
                                                                    <td><label id="city-ddLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Subcity</label></td>
                                                                    <td><label id="subcity-ddLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Woreda</label></td>
                                                                    <td><label id="WoredaLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Mobile No.</label></td>
                                                                    <td><label id="MobileNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Phone No.</label></td>
                                                                    <td><label id="OfficePhoneNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Email</label></td>
                                                                    <td><label id="EmailLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Passport No</label></td>
                                                                    <td><label id="PassportNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Residance ID</label></td>
                                                                    <td><label id="ResidanceIdNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">National ID</label></td>
                                                                    <td><label id="NationalIdNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Driving License No.</label></td>
                                                                    <td><label id="DrivingLicenseNumberLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Postcode</label></td>
                                                                    <td><label id="PostcodeLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Address/ Location</label></td>
                                                                    <td><label id="AddressLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Memo</label></td>
                                                                    <td><label id="PersonalMemoLbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                                    <td style="width:10%"><label style="font-size: 14px;">Memo</label></td>
                                                                    <td style="width:90%"><label id="DocumentationMemoLbl" style="font-size: 14px;font-weight:bold;"></label></td>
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
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this employee?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="delId" id="delId" readonly="true">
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
                    { data:'DT_RowIndex'},
                    {
                        data: 'ActualPicture',
                        "render": function( data, type, row, meta) {
                            if(data==null){
                                if(row.Gender=="Male"){
                                    return '<div style="text-align:left;margin-left:-10%;width:111px;height:111px;"><img src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" width="140px" height="110px"></div>';
                                }
                                if(row.Gender=="Female"){
                                    return '<div style="text-align:left;margin-left:-10%;width:111px;height:111px;"><img src="../../../storage/uploads/HrEmployee/dummypic.jpg" alt="-" width="140px" height="110px"></div>';
                                }   
                            }
                            if(data!=null){
                                return '<div style="text-align:left;margin-left:-10%;width:111px;height:111px;"><img src="../../../storage/uploads/HrEmployee/'+data+'" alt="-" width="140px" height="110px"></div>';
                            } 
                        },
                    },
                    { data: 'EmployeeID', name: 'EmployeeID'},
                    { data: 'name', name: 'name'},
                    { data: 'Gender', name: 'Gender', width:'10%'},
                    { data: 'BranchName', name: 'BranchName'},
                    { data: 'DepartmentName', name: 'DepartmentName'},
                    { data: 'PositionName', name: 'PositionName'},
                    { data: 'SalaryName', name: 'SalaryName'},
                    { data: 'ShiftName', name: 'ShiftName'},
                    { data: 'EmploymentTypeName', name: 'EmploymentTypeName'},
                    { data: 'Status', name: 'Status' },
                    { data: 'action', name: 'action' }
                ],
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
                {
                    if (aData.Status == "Active")
                    {
                        $(nRow).find('td:eq(11)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                    }
                    else if (aData.Status == "Inactive")
                    {
                        $(nRow).find('td:eq(11)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                    }
                }
            });

            //Toggle fullscreen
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

            hierarchyFn();
        });

        function hierarchyFn(){
            var alldepdata=[];
            var alldep=[];
            var alldepd=[];
            var singledata="";
            var bodyname="";
            var pids="";
            var myObject="";
            $.get("/showemployeelist", function(data) {
                singledata="";
                $.each(data.list, function(key, value) {
                    var pic="";
                    if(value.ActualPicture==null){
                        pic="dummypic.jpg";
                    }
                    if(value.ActualPicture!=null){
                        pic=value.ActualPicture;
                    }

                    if(parseInt(value.id)==1){
                        bodyname="Root";
                        pids="";
                    }
                    else{
                        bodyname=value.name;
                        pids=value.employees_id;
                    }
                    singledata = {
                        "id":value.id,
                        "pid":pids,
                        "name":bodyname,
                        "title":value.PositionName,
                        "phone":value.MobileNumber+" , "+value.OfficePhone,
                        "email":value.Email,
                        "img":"../../../storage/uploads/HrEmployee/"+pic
                    }
                    alldepdata.push(singledata);
                });
                
                
                OrgChart.templates.myTemplate = Object.assign({}, OrgChart.templates.ula);
                
                let chart = new OrgChart(document.getElementById("my_tree"), {
                    mouseScrool: OrgChart.action.none,
                    enableSearch: true,
                    searchFields: ["name", "title","phone","email"],
                    template: "ula",
                   
                    lazyLoading: true,
                    showXScroll: OrgChart.scroll.visible,
                    mouseScrool: OrgChart.action.xScroll,
                    layout: OrgChart.mixed,
                    scaleInitial: OrgChart.match.height,
                    editForm: {
                        buttons: {
                            edit: null,
                            share: null,
                            pdf: null,
                            remove: null
                        },
                        elements: [
                            { type: 'textbox', label: 'Full Name', binding: 'name' },
                            { type: 'textbox', label: 'Job Title / Position', binding: 'title' },
                            { type: 'textbox', label: 'Phone Number', binding: 'phone' },
                            { type: 'textbox', label: 'Email Address', binding: 'email' },
                            { type: 'checkbox', label: '', binding: 'img' },
                        ]
                    },
                    menu: {
                        pdf: { text: "Export PDF" },
                        png: { text: "Export PNG" }
                    },
                    nodeBinding: {
                        field_0: "name",
                        field_1: "title",
                        field_2: "phone",
                        field_3: "email",
                        img_0: "img",
                    },
                    nodes:alldepdata
                });    
            });
            
            

              
        }

        $('.addemployees').click(function(){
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
            $('#PaymentType').val(null).trigger('change').select2
            ({
                placeholder: "Select Payment type here",
                minimumResultsForSearch: -1
            });
            $('#PaymentPeriod').val(null).trigger('change').select2
            ({
                placeholder: "Select Payment period here",
                minimumResultsForSearch: -1
            });
            $('#Bank').val(1).trigger('change').select2
            ({
                placeholder: "Select Employment type here",
            });
            $('#UseCustomizedSalary').select2({
                minimumResultsForSearch: -1
            });
            $('#status').val("Active");
            $('#UseCustomizedSalary').val("0");
            $('#recId').val("");
            $('#operationtypes').val("1");
            $("#modaltitle").html("Add Employee");
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled",false);
            $('#savenewbutton').text('Save & New');
            $('#savenewbutton').prop("disabled",false);
            $('#savebutton').show();
            $('#savenewbutton').hide();
            $("#General-tab").removeClass("active");
            $("#generalinformationview").addClass("active");
            $(".formnav").removeClass("active");
            $("#Personal-tab").addClass("active");
            $(".formtab").removeClass("active");
            $("#personalview").addClass("active");
            $('#imagePreview').attr("src","../../../storage/uploads/HrEmployee/dummypic.jpg");
            $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
            $('#resumeIframe').attr("src","");
            $('#workexpIframe').attr("src","");
            $('#awardIframe').attr("src","");
            $('#trainingIframe').attr("src","");
            $('#recIframe').attr("src","");
            $('#otherIframe').attr("src","");
            $('#fingerprintdiv').hide();
            $('.faceidcls').hide();
            $('.bankprop').hide();
            $('.btngrps').hide();
            $('.panel-default').hide();
            $('.imageclosecls').hide();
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
            $('#HiredDate').val("");
            $('#Dob').val("");
            $("#inlineForm").modal('show');
        });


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
                        if (data.errors.Salary) {
                            $('#salary-error').html(data.errors.Salary[0]);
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

                        //----payroll validation------
                        if (data.errors.PaymentType) {
                            $('#paymenttype-error').html(data.errors.PaymentType[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.PaymentPeriod) {
                            $('#paymentperiod-error').html(data.errors.PaymentPeriod[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }  
                        if (data.errors.Bank) {
                            $('#bankname-error').html(data.errors.Bank[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.BankAccountNumber) {
                            $('#bankaccnumber-error').html(data.errors.BankAccountNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }    
                        if (data.errors.ProvidentFundAccount) {
                            $('#providentfundacc-error').html(data.errors.ProvidentFundAccount[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.PensionNumber) {
                            $('#pensionnumber-error').html(data.errors.PensionNumber[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.UseCustomizedSalary) {
                            $('#customizesalary-error').html(data.errors.UseCustomizedSalary[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.BasicSalary) {
                            $('#basicsalary-error').html(data.errors.BasicSalary[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.MedicalAllowance) {
                            $('#medicalallowance-error').html(data.errors.MedicalAllowance[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.HomeRentAllowance) {
                            $('#homerentallowance-error').html(data.errors.HomeRentAllowance[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }  
                        if (data.errors.TransportAllowance) {
                            $('#transportallowance-error').html(data.errors.TransportAllowance[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }  
                        if (data.errors.Bonus) {
                            $('#bonus-error').html(data.errors.Bonus[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.OtherEarning) {
                            $('#others-error').html(data.errors.OtherEarning[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.Tax) {
                            $('#tax-error').html(data.errors.Tax[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }  
                        if (data.errors.ProvidentFund) {
                            $('#profidentfund-error').html(data.errors.ProvidentFund[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.Loan) {
                            $('#loan-error').html(data.errors.Loan[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        }  
                        if (data.errors.CostSharingDeduction) {
                            $('#costsharing-error').html(data.errors.CostSharingDeduction[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
                        } 
                        if (data.errors.OtherDeduction) {
                            $('#othersdec-error').html(data.errors.OtherDeduction[0]);
                            $(".formnav").removeClass("active");
							$(".formtab").removeClass("active");
                            $("#Payroll-tab").addClass("active");
							$("#payrollsetting").addClass("active");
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

        function empEditFn(recordId) { 
            $('.select2').select2();
            $("#operationtypes").val("2");
            $("#recId").val(recordId);
            j=0;
            var defopt="";
            var actualpic="";
            var biopic="";
            var resdoc="";
            var workexpdoc="";
            var awarddoc="";
            var trcerdoc="";
            var recdoc="";
            var otherdoc="";
            var defposition="";
            var positionopt = "";

            $.get("/showemployee"+'/'+recordId , function(data) {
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
                   
                    $('#Salary').select2('destroy');
                    $('#Salary').val(value.salaries_id).select2();
                    $('#Shift').select2('destroy');
                    $('#Shift').val(value.shifts_id).select2();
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
                    $('#PIN').val(value.PIN);
                    $('#CardNumber').val(value.CardNumber);
                    $('#EnrollDevice').select2('destroy');
                    $('#EnrollDevice').val(value.devices_id).select2();
                    $('#BiometricMemo').val(value.BiometricMemo);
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
                    $('#PaymentType').select2('destroy');
                    $('#PaymentType').val(value.PaymentType).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#PaymentPeriod').select2('destroy');
                    $('#PaymentPeriod').val(value.PaymentPeriond).trigger('change').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#Bank').select2('destroy');
                    $('#Bank').val(value.banks_id).select2();
                    $('#BankAccountNumber').val(value.BankAccountNumber);
                    $('#ProvidentFundAccount').val(value.ProvidentFundAccount);
                    $('#PensionNumber').val(value.PensionNumber);
                    $('#UseCustomizedSalary').val(value.UpdateSalaryFlag);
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
                    $('#CostSharingDeduction').val(value.CostSharingDeduction);
                    $('#OtherDeduction').val(value.OtherDeduction);
                    $('#PayrollMemo').val(value.PayrollMemo);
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
                    $('#DocumentationMemo').val(value.DocumentMemo);

                    $('#actualPhoto').val(value.ActualPicture);
                    $('#bioPhoto').val(value.BiometricPicture);
                   

                    actualpic=value.ActualPicture;
                    biopic=value.BiometricPicture;
                    resdoc=value.ResumeDocument;
                    workexpdoc=value.WorkExpDocument;
                    awarddoc=value.AwardDocument;
                    trcerdoc=value.TrainingDocument;
                    recdoc=value.RecommendationDocument;
                    otherdoc=value.OtherDocument;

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
                    }
                    if(biopic!=null){
                        $('#bioImagePreview').attr("src","../../../storage/uploads/BioEmployee/"+biopic);
                        $('#bioimageclosebtn').show();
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
                });
            });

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
            $.get("/showemployee"+'/'+recordId , function(data) {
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
                    $('#ShiftLbl').html(value.ShiftName);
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
                    
                    $('#PINLbl').html(value.PIN);
                    $('#CardNumberLbl').html(value.CardNumber);
                    $('#EnrollDeviceLbl').html(value.DeviceName);//--
                    $('#BiometricMemoLbl').html(value.BiometricMemo);

                    $('#PaymentTypeLbl').html(value.PaymentType);
                    $('#PaymentPeriodLbl').html(value.PaymentPeriond);
                    $('#BankLbl').html(value.BankName);//--
                    $('#BankAccountNumberLbl').html(value.BankAccountNumber);
                    $('#ProvidentFundAccountLbl').html(value.ProvidentFundAccount);
                    $('#PensionNumberLbl').html(value.PensionNumber);
                    $('#UseCustomizedSalaryLbl').html(value.UpdateSalaryFlag);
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

                    $("#basicsalaryinfo").html(numformat(value.BasicSalary.toFixed(2)));
                    $("#medicalallowanceinfo").html(numformat(value.MedicalAllowance.toFixed(2)));
                    $("#homerentallowanceinfo").html(numformat(value.HomeRentAllowance.toFixed(2)));
                    $("#transprtallowanceinfo").html(numformat(value.TransportAllowance.toFixed(2)));
                    $("#bonusinfo").html(numformat(value.Bonus.toFixed(2)));
                    $("#otherearninginfo").html(numformat(value.OtherEarning.toFixed(2)));
                    $("#taxinfo").html(numformat(value.Tax.toFixed(2)));
                    $("#pfinfo").html(numformat(value.ProvidentFund.toFixed(2)));
                    $("#loaninfo").html(numformat(value.Loan.toFixed(2)));
                    $("#costsharinginfo").html(numformat(value.CostSharingDeduction.toFixed(2)));
                    $("#otherdeductioninfo").html(numformat(value.OtherDeduction.toFixed(2)));

                    var earnings=parseFloat(value.BasicSalary)+parseFloat(value.MedicalAllowance)+parseFloat(value.HomeRentAllowance)+parseFloat(value.TransportAllowance)+parseFloat(value.Bonus)+parseFloat(value.OtherEarning);
                    var deductions=parseFloat(value.Tax)+parseFloat(value.ProvidentFund)+parseFloat(value.Loan)+parseFloat(value.CostSharingDeduction)+parseFloat(value.OtherDeduction);
                    var netsalary=parseFloat(earnings)-parseFloat(deductions);

                    $("#totalearninginfo").html(numformat(earnings.toFixed(2)));
                    $("#totaldeductioninfo").html(numformat(deductions.toFixed(2)));
                    $("#netsalaryinfo").html(numformat(netsalary.toFixed(2)));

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
            $("#informationmodal").modal('show');
        }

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
                                $('#infoBioImage').attr("src","../../../storage/uploads/BioEmployee/dummypic.jpg");
                                toastrMessage('warning',"Face ID not found","Warning");
                            }
                            if(parseInt(picfl)==1){
                                $('#faceidencoded').val(pic);
                                $('#infoBioImage').attr("src",pic);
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
            
            $('#firstname-error').html('');
            $('#middlename-error').html('');
            $('#lastname-error').html('');
            $('#branch-error').html('');
            $('#department-error').html('');
            $('#position-error').html('');
            $('#salary-error').html('');
            $('#shift-error').html('');
            $('#supervisor-error').html('');
            $('#employmenttype-error').html('');
            $('#hireddate-error').html('');
            $('#memo-error').html('');
            $('#status-error').html('');

            $('#gender-error').html('');
            $('#dob-error').html('');
            $('#TinNumber-error').html('');
            $('#nationality-error').html('');
            $('#martialstatus-error').html('');
            $('#country-error').html('');
            $('#city-error').html('');
            $('#subcity-error').html('');
            $('#Woreda-error').html('');
            $('#Mobilenumber-error').html('');
            $('#Phonenumber-error').html('');
            $('#Email-error').html('');
            $('#Passport-error').html('');
            $('#Residenceid-error').html('');
            $('#nationalid-error').html('');
            $('#drivinglicence-error').html('');
            $('#postcode-error').html('');
            $('#address-error').html('');
            $('#personalmemo-error').html('');

            $('#accstatus-error').html('');
            $('#accrole-error').html('');
            $('#accessmemo-error').html('');

            $('#enableatt-error').html('');
            $('#enableholiday-error').html('');
            $('#attmemo-error').html('');

            $('#emergencyname-error').html('');
            $('#emergencyphone-error').html('');
            $('#emergencyaddress-error').html('');
            $('#emergencymemo-error').html('');

            $('#pin-error').html('');
            $('#cardnum-error').html('');
            $('#enroll-error').html('');
            $('#biometricmemo-error').html('');

            $('#paymenttype-error').html('');
            $('#paymentperiod-error').html('');
            $('#bankname-error').html('');
            $('#bankaccnumber-error').html('');
            $('#providentfundacc-error').html('');
            $('#pensionnumber-error').html('');
            $('#payrollmemo').text("");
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
            $('#costsharing-error').html('');
            $('#othersdec-error').html('');
            $('#netsalarylbl').text("");
            
            $('#signdate-error').html('');
            $('#renewdate-error').html('');
            $('#contractdur-error').html('');
            $('#contractmemo-error').html('');

            $('#resumedoc-error').html('');
            $('#workexp-error').html('');
            $('#award-error').html('');
            $('#training-error').html('');
            $('#rec-error').html('');
            $('#other-error').html('');
            $('#documentmemo-error').html('');

            $('#recId').val("");
            $('#fullName').val("");
            $('#operationtypes').val("1");
            $('#tinCounter').html('0/13');
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#fingerprintdiv').hide();
            $('.faceidcls').hide();
            $('.bankprop').hide();
            $('.btngrps').hide();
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
            $('#firstname-error').html('');
        }

        function middleNameFn() {
            fullnameFn();
            $('#middlename-error').html('');
        }

        function lastNameFn() {
            fullnameFn();
            $('#lastname-error').html('');
        }

        function branchFn() {
            $('#branch-error').html('');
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
            $('#department-error').html('');
        }

        function positionFn() {
            $('#position-error').html('');
        }

        function fullnameFn() {
            var fn=$('#FirstName').val()||"";
            var mn=$('#MiddleName').val()||"";
            var ln=$('#LastName').val()||"";
            var fullname=fn+" "+mn+" "+ln;
            $('#fullName').val(fullname);
        }

        $('#Salary').on('change', function() {
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/getSalaries',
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
                    $.each(data.salarylist, function(key, value) {
                        $('#BasicSalary').val(value.BasicSalary);
                        $('#NetSalary').val(value.NetSalary);
                        $('#MedicalAllowance').val(value.MedicalAllowance);
                        $('#HomeRentAllowance').val(value.HomeRentAllowance);
                        $('#TransportAllowance').val(value.TransportAllowance);
                        $('#Bonus').val(value.Bonus);
                        $('#OtherEarning').val(value.OtherEarning);
                        $('#Tax').val(value.Tax);
                        $('#ProvidentFund').val(value.ProvidentFund);
                        //$('#Loan').val(value.Loan);
                        $('#OtherDeduction').val(value.OtherDeduction);
                        calculateNetSalary();
                    });
                }
            });
            $('#salary-error').html('');
            $('#basicsalary-error').html('');
            $('#medicalallowance-error').html('');
            $('#homerentallowance-error').html('');
            $('#transportallowance-error').html('');
            $('#bonus-error').html('');
            $('#others-error').html('');
            $('#tax-error').html('');
            $('#profidentfund-error').html('');
            $('#othersdec-error').html('');
        });

        function shiftFn() {
            $('#shift-error').html('');
        }

        function supervisorFn() {
            $('#supervisor-error').html('');
        }

        function employmentTypeFn() {
            var emptype=$('#EmploymentType').val();
            if(parseInt(emptype)==2){
                $("#cont-tab").show();
            }
            else{
                $("#cont-tab").hide();
                $("#contractsetting").removeClass("active");
                $("#cont-tab").removeClass("active");
            }
            $('#SignDate').val("");
            $('#RenewDate').val("");
           // flatpickr('#RenewDate', { dateFormat: 'Y-m-d',clickOpens:false});
            $('#ContractDuration').val("");
            $('#ContractMemo').val("");
            $('#signdate-error').html('');
            $('#renewdate-error').html('');
            $('#contractdur-error').html('');
            $('#contractmemo-error').html('');
            $('#employmenttype-error').html('');
        }

        function hiredDateVal() {
            $('#hireddate-error').html('');
        }

        function descriptionfn() {
            $('#memo-error').html('');
        }

        function statusFn() {
            $('#status-error').html('');
        }

        function cleargendererror(){
            $('#gender-error').html('');
        }

        function clearDobError() {
            $('#dob-error').html('');
        }

        function TinNumberCounter(){
            var tin=$('#Tin').val();
            var len=tin.length;
            $('#tinCounter').html(len+'/13');
        }

        function clearTinnumberError() {
            $('#TinNumber-error').html('');
        }

        function clearNationalityError() {
            $('#nationality-error').html('');
        }

        function martialStatusFn() {
            $('#martialstatus-error').html('');
        }

        function clearCountryError() {
            $('#country-error').html('');
        }

        function cityFn() {
            $('#city-error').html('');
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
            $('#city-error').html('');
        });

        function clearSubcityError() {
            $('#subcity-error').html('');
        }

        function clearWoredaError() {
            $('#Woreda-error').html('');
        }

        function clearMobileError() {
            $('#Mobilenumber-error').html('');
        }

        function clearpPhoneError() {
            $('#Phonenumber-error').html('');
        }

        function clearEmailError() {
            $('#Email-error').html('');
        }

        function clearPassportnoError() {
            $('#Passport-error').html('');
        }

        function clearResidenceidError() {
            $('#Residenceid-error').html('');
        }

        function nationalIdFn() {
            $('#nationalid-error').html('');
        }

        function drivingLicenceFn() {
            $('#drivinglicence-error').html('');
        }

        function postcodeFn() {
            $('#postcode-error').html('');
        }

        function addressFn() {
            $('#address-error').html('');
        }

        function personalMemoFn() {
            $('#personalmemo-error').html('');
        }

        function accessStatusFn() {
            var accsett=$('#AccessStatus').val();
            $('#AccessRole').empty();
            if(accsett=="Enable"){
                var accroleopt = $("#AccessRoleCbx > option").clone();
                $('#AccessRole').append(accroleopt);
            }
            if(accsett=="Disable"){
                var defopt='<option selected value=""></option>';
                $('#AccessRole').append(defopt);
            }
            $('#accstatus-error').html('');
        }

        function accessRoleFn() {
            $('#accrole-error').html('');
        }

        function accessMemoFn() {
            $('#accessmemo-error').html('');
        }

        function enableAttFn() {
            $('#enableatt-error').html('');
        }

        function enableHolidayFn() {
            $('#enableholiday-error').html('');
        }

        function attendanceMemoFn() {
            $('#attmemo-error').html('');
        }

        function emergencyNameFn() {
            $('#emergencyname-error').html('');
        }

        function emergencyPhoneFn() {
            $('#emergencyphone-error').html('');
        }

        function emergencyAddFn() {
            $('#emergencyaddress-error').html('');
        }

        function emergencyMemoFn() {
            $('#emergencymemo-error').html('');
        }

        function pinFn() {
            $('#pin-error').html('');
        }

        function cardNumFn() {
            $('#cardnum-error').html('');
        }

        function enrolldevFn() {
            $('#enroll-error').html('');
        }

        function biometricMemoFn() {
            $('#biometricmemo-error').html('');
        }

        function bankNameFn() {
            $('#bankname-error').html('');
        }

        function bankAccNumFn() {
            $('#bankaccnumber-error').html('');
        }

        function providentFundAccFn() {
            $('#providentfundacc-error').html('');
        }

        function pensionNumFn() {
            $('#pensionnumber-error').html('');
        }

        function payrollMemoFn() {
            $('#payrollmemo-error').html('');
        }

        function customizeSalaryFn() {
            var cusSl=$('#UseCustomizedSalary').val();
            if(cusSl=="0"){
                $(".salaryprop").prop("readonly",true);
                $("#OtherEarning").prop("readonly",false);
                $("#Loan").prop("readonly",false);
                $("#CostSharingDeduction").prop("readonly",false);
                $("#OtherDeduction").prop("readonly",false);
            }
            if(cusSl=="1"){
                $(".salaryprop").prop("readonly",false);
                $("#OtherEarning").prop("readonly",false);
                $("#Loan").prop("readonly",false);
                $("#CostSharingDeduction").prop("readonly",false);
                $("#OtherDeduction").prop("readonly",false);
            }
            $('#customizesalary-error').html('');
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

        function costSharingFn() {
            $('#costsharing-error').html('');
            calculateNetSalary();
        }

        function othersdeductionFn() {
            $('#othersdec-error').html('');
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
            $('#bankname-error').html('');
            $('#bankaccnumber-error').html('');
            $('#providentfundacc-error').html('');
            $('#paymenttype-error').html('');
        }

        function paymentPeriodFn() {
            $('#paymentperiod-error').html('');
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
            $('#signdate-error').html('');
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
            $('#renewdate-error').html('');
            $('#contractdur-error').html('');
        }

        function contractDurationFn() {
            $('#contractdur-error').html('');
        }

        function contractMemoFn() {
            $('#contractmemo-error').html('');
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
            $('#resumedoc-error').html('');
        });

        function resumeDocFn() {
            $('#resumecard').hide();
            $('#resumeclearbtndiv').hide();
            $('#resumeFile').val("");
            $('#ResumeFileName').val("");
            $('#resumedoc-error').html('');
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
            $('#workexp-error').html('');
        });

        function workDocFn() {
            $('#workexpcard').hide();
            $('#workexpclearbtndiv').hide();
            $('#workExpFile').val("");
            $('#WorkexpFileName').val("");
            $('#workexp-error').html('');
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
            $('#award-error').html('');
        });

        function awardDocFn() {
            $('#awarddoccard').hide();
            $('#awarddcoumentbtndiv').hide();
            $('#awardFile').val("");
            $('#awardFileName').val("");
            $('#award-error').html('');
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
            $('#training-error').html('');
        });

        function trainingDocFn() {
            $('#trainingdoccard').hide();
            $('#trainingdocbtndiv').hide();
            $('#trainingFile').val("");
            $('#trainingFileName').val("");
            $('#training-error').html('');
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
            $('#rec-error').html('');
        });

        function recDocFn() {
            $('#recdoccard').hide();
            $('#recdocbtndiv').hide();
            $('#recFile').val("");
            $('#recFileName').val("");
            $('#rec-error').html('');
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
            $('#otherdoc-error').html('');
        });

        function otherDocFn() {
            $('#otherdoccard').hide();
            $('#otherdocbtndiv').hide();
            $('#otherFile').val("");
            $('#otherFileName').val("");
            $('#otherdoc-error').html('');
        }

        function documentationMemoFn() {
            $('#documentmemo-error').html('');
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

        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
        
    </script>
@endsection
