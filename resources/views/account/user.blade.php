@extends('layout.app1')
@section('title')
@endsection
@section('content')
    <div class="app-content content ">
        <section class="page-blockui" id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">User</h3>
                            @can('User-Add')
                                <button type="button" class="btn btn-gradient-info btn-sm addbutton">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <div>
                                    @can('User-View')
                                        <table id="laravel-datatable-crud"
                                            class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                            style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th></th>
                                                    <th>Full Name</th>
                                                    <th>User Name</th>
                                                    <th>Phone</th>
                                                    <th>Role</th>
                                                    <th>Address</th>
                                                    <th>Gender</th>
                                                    <th>Status</th>
                                                    <th style="width:7%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    @endcan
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
    <div class="modal fade text-left" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">User Form</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <ul class="nav nav-tabs justify-content-end" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="userInfoTab" data-toggle="tab" href="#userinfo"
                                    aria-controls="home-align-end" role="tab" aria-selected="true">User Information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="warehouseTab" data-toggle="tab" href="#clinic"
                                    aria-controls="clinic" role="tab" aria-selected="false">Clinic</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="warehouseTab" data-toggle="tab" href="#warehouse"
                                    aria-controls="warehouse" role="tab" aria-selected="false">Warehouse and
                                    Inventory</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="userinfo" aria-labelledby="userinfo" role="tabpanel">
                                <section id="input-mask-wrapper">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-xl-8 col-md-6 col-sm-12 mb-2">
                                                <fieldset class="fset">
                                                    <legend>Basic Information</legend>
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Full Name</label><label
                                                                style="color: red; font-size:16px;">*</label>
                                                            <input type="hidden" placeholder="customerid"
                                                                class="form-control" name="id" id="id"
                                                                onkeyup="cusNameCV();" />
                                                            <input type="text" placeholder="Full Name"
                                                                class="form-control" name="FullName" id="FullName"
                                                                onkeyup="NameVal();" />
                                                            <span class="text-danger">
                                                                <strong id="name-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">User Name</label><label
                                                                style="color: red; font-size:16px;">*</label>
                                                            <input type="text" placeholder="User Name"
                                                                class="form-control" name="UserName" id="UserName"
                                                                onkeyup="userNameVal();" />
                                                            <span class="text-danger">
                                                                <strong id="uname-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3" style="display: none;">
                                                            <label strong style="font-size: 14px;">Role</label><label
                                                                style="color: red; font-size:16px;">*</label>
                                                            <select class="selectpicker form-control form-control-lg"
                                                                data-live-search="true"
                                                                data-style="btn btn-outline-secondary waves-effect"
                                                                name="updatedrole" id="urole"
                                                                onchange="roleerror();">
                                                                <option disabled selected></option>
                                                                @foreach ($roles as $role)
                                                                    <option value='{{ $role }}'>{{ $role }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Phone Number</label>
                                                            <input type="text" placeholder="Phone Number"
                                                                class="form-control" name="PhoneNumber" id="PhoneNumber"
                                                                onkeypress="return ValidatePhone(event);"
                                                                onkeyup="PhoneVal()" />
                                                            <span class="text-danger">
                                                                <strong id="PhoneNumber-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Alternate Phone
                                                                Number</label>
                                                            <input type="text" placeholder="Alternate Phone Number"
                                                                class="form-control" name="AlternatePhoneNumber"
                                                                id="AlternatePhoneNumber"
                                                                onkeypress="return ValidatePhone(event);"
                                                                onkeyup="alternatePhoneVal()" />
                                                            <span class="text-danger">
                                                                <strong id="AlternatePhoneNumber-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Email Address</label>
                                                            <input type="text" placeholder="Email Address"
                                                                class="form-control" name="EmailAddress"
                                                                id="EmailAddress" onkeyup="ValidateEmail(this);" />
                                                            <span class="text-danger">
                                                                <strong id="email-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Address</label>
                                                            <input type="text" placeholder="Address"
                                                                class="form-control" name="Address" id="Address"
                                                                onkeyup="AddressVal()" />
                                                            <span class="text-danger">
                                                                <strong id="Address-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Nationality</label>
                                                            <select class="selectpicker form-control"
                                                                data-live-search="true"
                                                                data-style="btn btn-outline-secondary waves-effect"
                                                                name="Nationality" id="Nationality"
                                                                onchange="nationalityVal()">
                                                                @foreach ($counrtys as $cn)
                                                                    <option value="{{ $cn->Name }}">{{ $cn->Name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger">
                                                                <strong id="Nationality-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Status</label>
                                                            <div class="input-group input-group-merge">
                                                                <select class="form-control" name="Status"
                                                                    id="ActiveStatus" aria-errormessage="Select Status"
                                                                    onchange="statusVal()">
                                                                    <option value="Active">Active</option>
                                                                    <option value="Inactive">Inactive</option>
                                                                </select>
                                                            </div>
                                                            <span class="text-danger">
                                                                <strong id="status-error"></strong>
                                                            </span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label strong style="font-size: 14px;">Gender</label><label
                                                                style="color: red; font-size:16px;">*</label>
                                                            <div class="demo-inline-spacing">
                                                                <div class="custom-control custom-radio">
                                                                    <input type="radio" id="customRadio1"
                                                                        name="Gender" class="custom-control-input "
                                                                        value="Male" onclick="genderVal()" />
                                                                    <label style="font-size: 14px;"
                                                                        class="custom-control-label"
                                                                        for="customRadio1">Male</label>
                                                                </div>
                                                                <div class="custom-control custom-radio">
                                                                    <input type="radio" id="customRadio2"
                                                                        name="Gender" class="custom-control-input"
                                                                        value="Female" onclick="genderVal()" />
                                                                    <label style="font-size: 14px;"
                                                                        class="custom-control-label"
                                                                        for="customRadio2">Female</label>
                                                                </div>
                                                            </div>
                                                            <span class="text-danger">
                                                                <strong id="Gender-error"></strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset class="fset mt-0.5">
                                                    <legend>File Uploads</legend>
                                                    <div class="row">
                                                        <!-- Profile Photo -->
                                                        <div class="col-md-6">
                                                            <label class="form-label" for="profile_photo_input">Profile
                                                                Photo</label>
                                                            <div class="input-group">
                                                                <!-- File name -->
                                                                <input type="text" class="form-control"
                                                                    placeholder="No file chosen" id="profile_photo_text"
                                                                    readonly>
                                                                <!-- Upload button -->
                                                                <label class="input-group-text btn btn-info mb-0"
                                                                    for="profile_photo_input">
                                                                    Choose
                                                                    <input type="file" class="form-control d-none"
                                                                        name="profile_photo" id="profile_photo_input"
                                                                        accept="image/*"
                                                                        onchange="document.getElementById('profile_photo_text').value = this.files[0]?.name || ''">
                                                                </label>
                                                                <!-- Camera button (only for photo) -->
                                                                <button type="button" class="btn btn-secondary"
                                                                    onclick="startWebcam();" data-toggle="modal"
                                                                    data-target="#photoCaptureModal" title="Take a photo">
                                                                    <i class="fa fa-camera"></i>
                                                                </button>
                                                            </div>
                                                            @error('profile_photo')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                            <!-- Preview + Remove -->
                                                            <div
                                                                class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                                <img src="{{ old('profile_photo_preview', 'image/spa_placeholder_photo.png') }}"
                                                                    alt="Profile Photo" id="profile_photo_preview"
                                                                    class="img-thumbnail clickable-image_client_form"
                                                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn"
                                                                    title="Remove"
                                                                    onclick="removeImage('profile_photo_preview', 'profile_photo_input', 'profile_photo_text', 'image/spa_placeholder_photo.png')"
                                                                    style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                                    &times;
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Identification Document -->
                                                        <div class="col-md-6">
                                                            <label class="form-label" for="id_doc_input">Identification
                                                                Document</label>
                                                            <div class="input-group">
                                                                <!-- File name -->
                                                                <input type="text" class="form-control"
                                                                    placeholder="No file chosen" id="id_doc_text"
                                                                    readonly>
                                                                <!-- Upload button -->
                                                                <label class="input-group-text btn btn-info mb-0"
                                                                    for="id_doc_input">
                                                                    Choose
                                                                    <input type="file" class="form-control d-none"
                                                                        name="identification_document" id="id_doc_input"
                                                                        accept="image/*,.pdf,.doc,.docx"
                                                                        onchange="document.getElementById('id_doc_text').value = this.files[0]?.name || ''">
                                                                </label>
                                                            </div>
                                                            @error('identification_document')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                            <!-- Preview + Remove -->
                                                            <div
                                                                class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                                <img src="{{ old('id_doc_preview', 'image/identificaon_documnet_placeholder.png') }}"
                                                                    alt="ID Document" id="id_doc_preview"
                                                                    class="img-thumbnail clickable-image_client_form"
                                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn"
                                                                    title="Remove"
                                                                    onclick="removeImage('id_doc_preview', 'id_doc_input', 'id_doc_text', 'image/identificaon_documnet_placeholder.png')"
                                                                    style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                                    &times;
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-1">
                                                <fieldset class="fset">
                                                    <legend>Role Information</legend>
                                                    <div class="card h-100">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Role Assignment</h6>
                                                        </div>
                                                        <div class="card-body p-1 max-height-300"
                                                            style="max-height: 300px; overflow-y: auto;">
                                                            <!-- Select All checkbox -->
                                                            <div
                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                <input type="checkbox"
                                                                    class="custom-control-input select-allrole"
                                                                    id="selectAllRole">
                                                                <label class="custom-control-label"
                                                                    for="selectAllRole">Select All</label>
                                                            </div>
                                                            @foreach ($roles as $data)
                                                                <div
                                                                    class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input role-checkbox"
                                                                        id="colorCheck{{ $data }}" name="role[]"
                                                                        value="{{ $data }}" />
                                                                    <label class="custom-control-label"
                                                                        for="colorCheck{{ $data }}">{{ $data }}</label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="role-error"></strong>
                                                        </span>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                            <div class="tab-pane" id="clinic" aria-labelledby="clinic" role="tabpanel">
                                <ul class="nav nav-tabs justify-content-end" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="appointment-tab" data-toggle="tab"
                                            href="#appointment" aria-controls="appointment" role="tab"
                                            aria-selected="true">Appointment</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="radiography-tab" data-toggle="tab" href="#radiography"
                                            aria-controls="radiography" role="tab"
                                            aria-selected="false">Radiography</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="appointment" aria-labelledby="appointment-tab"
                                        role="tabpanel">
                                        <section id="accordion-with-margin">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card collapse-icon">
                                                        <div class="card-body">
                                                            <div class="collapse-margin" id="accordionExampleClicnic">
                                                                <div class="card">
                                                                    <div class="card-header" id="headingOneClient"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseOneClinic"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapseOneClinic">
                                                                        <span class="lead collapse-title">Clinic and Others
                                                                            Configuration</span>
                                                                    </div>
                                                                    <div id="collapseOneClinic" class="collapse"
                                                                        aria-labelledby="headingOneClient"
                                                                        data-parent="#accordionExampleClicnic">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-12">
                                                                                    <div class="custom-control custom-control-primary custom-checkbox">
                                                                                    <input type="checkbox" class="custom-control-input frontview-checkbox"
                                                                                        id="frontViewAccessCheck" name="frontViewAccess" value="1"/>
                                                                                    <label  class="custom-control-label" for="frontViewAccessCheck">Front View Access</label>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Doctors Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Doctor View Acess</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all"
                                                                                                    id="selectAllDoctors"
                                                                                                    data-target=".doctor-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllDoctors">
                                                                                                    Select All Doctors
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($doctors as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input doctor-checkbox"
                                                                                                                id="doctorCheck{{ $data->id }}"
                                                                                                                name="doctors[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="doctorCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Nurses Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Nurse View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all"
                                                                                                    id="selectAllNurses"
                                                                                                    data-target=".nurse-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllNurses">
                                                                                                    Select All Nurses
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($nurses as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input nurse-checkbox"
                                                                                                                id="nurseCheck{{ $data->id }}"
                                                                                                                name="nurse[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="nurseCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Additional accordion items -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="tab-pane" id="radiography" aria-labelledby="radiography-tab"
                                        role="tabpanel">
                                        <div class="radiography-content">
                                            <p>Radiography content here</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="warehouse" aria-labelledby="warehouse" role="tabpanel">
                                <ul class="nav nav-tabs justify-content-end" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="posandproforma-tab" data-toggle="tab"
                                            href="#posandproforma" aria-controls="posandproforma" role="tab"
                                            aria-selected="true">POS & Proforma</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="warehouseandinventory-tab" data-toggle="tab"
                                            href="#warehouseandinventory" aria-controls="warehouseandinventory"
                                            role="tab" aria-selected="false">Warehouse &
                                            Inventory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="fitnessandspa-tab" data-toggle="tab"
                                            href="#fitnessandspa" aria-controls="fitnessandspa" role="tab"
                                            aria-selected="false">Fitness and
                                            Spa</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="report-tab" data-toggle="tab" href="#report"
                                            aria-controls="report" role="tab" aria-selected="false">Report</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="posandproforma" aria-labelledby="posandproforma-tab"
                                        role="tabpanel">
                                        <section id="accordion-with-margin">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card collapse-icon">
                                                        <div class="card-body">
                                                            <div class="collapse-margin" id="accordionExamplePos">
                                                                <div class="card">
                                                                    <div class="card-header" id="headingOnePos"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseOnePos"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapseOnePos">
                                                                        <span class="lead collapse-title">POS and Proforma
                                                                            Configuration</span>
                                                                    </div>
                                                                    <div id="collapseOnePos" class="collapse"
                                                                        aria-labelledby="headingOnePos"
                                                                        data-parent="#accordionExamplePos">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <!-- pos Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">POS
                                                                                                View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all"
                                                                                                    id="selectAllPos"
                                                                                                    data-target=".store-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllPos">
                                                                                                    Select All Point of
                                                                                                    Sales
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($pos as $data)
                                                                                                    <div
                                                                                                        class="store-item mb-3 border-bottom pb-2">
                                                                                                        {{-- Store Checkbox --}}
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox store-header">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input store-checkbox"
                                                                                                                id="store{{ $data->id }}"
                                                                                                                name="SalesStore[]"
                                                                                                                value="{{ $data->id }}"
                                                                                                                data-store-id="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label store-label"
                                                                                                                for="store{{ $data->id }}">
                                                                                                                <strong>{{ $data->Name }}</strong>
                                                                                                                <span
                                                                                                                    class="badge bg-secondary ms-1">{{ count($data->strmrc) }}
                                                                                                                    MRC</span>
                                                                                                            </label>
                                                                                                        </div>

                                                                                                        {{-- MRC Hierarchy --}}
                                                                                                        @if (count($data->strmrc) > 0)
                                                                                                            <div
                                                                                                                class="mrc-container mt-1 ps-4">
                                                                                                                <div
                                                                                                                    class="custom-control custom-control-primary custom-checkbox mb-2">
                                                                                                                    <input
                                                                                                                        type="checkbox"
                                                                                                                        class="custom-control-input select-all-mrc"
                                                                                                                        id="selectAllMrc{{ $data->id }}"
                                                                                                                        data-target=".mrc-checkbox-{{ $data->id }}">
                                                                                                                    <label
                                                                                                                        class="custom-control-label"
                                                                                                                        for="selectAllMrc{{ $data->id }}">
                                                                                                                        <small
                                                                                                                            class="text-muted">Select
                                                                                                                            All
                                                                                                                            MRC
                                                                                                                            for
                                                                                                                            {{ $data->Name }}</small>
                                                                                                                    </label>
                                                                                                                </div>
                                                                                                                @foreach ($data->strmrc as $mrc)
                                                                                                                    <div
                                                                                                                        class="custom-control custom-control-primary custom-checkbox mb-2 mrc-item">
                                                                                                                        <input
                                                                                                                            type="checkbox"
                                                                                                                            class="custom-control-input mrc-checkbox mrc-checkbox-{{ $data->id }}"
                                                                                                                            id="mrc{{ $mrc->id }}"
                                                                                                                            name="MrcNumber[]"
                                                                                                                            value="{{ $mrc->id }}"
                                                                                                                            data-store-id="{{ $data->id }}" />
                                                                                                                        <label
                                                                                                                            class="custom-control-label"
                                                                                                                            for="mrc{{ $mrc->id }}">
                                                                                                                            <span
                                                                                                                                class="mrc-number">{{ $mrc->mrcNumber }}</span>
                                                                                                                        </label>
                                                                                                                    </div>
                                                                                                                @endforeach
                                                                                                            </div>
                                                                                                        @else
                                                                                                            <div
                                                                                                                class="ps-4">
                                                                                                                <small
                                                                                                                    class="text-muted">No
                                                                                                                    MRC
                                                                                                                    assigned
                                                                                                                    to this
                                                                                                                    shop</small>
                                                                                                            </div>
                                                                                                        @endif
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Nurses Card -->

                                                                                <!-- Proforma Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Proforma View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all"
                                                                                                    id="selectAllNurses"
                                                                                                    data-target=".nurse-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllproforma">
                                                                                                    Select All Proforma
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input proforma-checkbox"
                                                                                                                id="proformaCheck{{ $data->id }}"
                                                                                                                name="ProformaStore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="nurseCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- Additional accordion items -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="tab-pane" id="warehouseandinventory"
                                        aria-labelledby="warehouseandinventory-tab" role="tabpanel">
                                        <section id="accordion-with-margin">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card collapse-icon">
                                                        <div class="card-body">
                                                            <div class="collapse-margin" id="accordionExample">
                                                                <div class="card">
                                                                    <div class="card-header" id="headingOne"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseOne" aria-expanded="false"
                                                                        aria-controls="collapseOne">
                                                                        <span class="lead collapse-title"> Warehouse and
                                                                            Inventory
                                                                            Configuration </span>
                                                                    </div>
                                                                    <div id="collapseOne" class="collapse"
                                                                        aria-labelledby="headingOne"
                                                                        data-parent="#accordionExample">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <!-- Proforma Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Recieving View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-allrecieving"
                                                                                                    id="selectAllReceiving"
                                                                                                    data-target=".recieving-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllReceiving">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input recieving-checkbox"
                                                                                                                id="receivingstoreCheck{{ $data->id }}"
                                                                                                                name="receivingstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="receivingstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h2 class="h6 card-title mb-0">
                                                                                                Requisition Store View
                                                                                                Access</h2>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all-requisition"
                                                                                                    id="selectAllRequisition"
                                                                                                    data-target=".requisition-checkbox"
                                                                                                    aria-label="Select all shops/stores">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllRequisition">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input requisition-checkbox"
                                                                                                                id="reqStoreCheck{{ $data->id }}"
                                                                                                                name="reqStore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="reqStoreCheck{{ $data->id }}">
                                                                                                                {{ $data->Name }}
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Transfer Source View Access
                                                                                            </h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-alltransfersource"
                                                                                                    id="selectAllalltransfersource"
                                                                                                    data-target=".transfer-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllalltransfersource">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input transfer-checkbox"
                                                                                                                id="trsrcstoreCheck{{ $data->id }}"
                                                                                                                name="trsrcstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="trsrcstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Transfer Destination View
                                                                                                Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-alldestination"
                                                                                                    id="selectAllalldestination"
                                                                                                    data-target=".destination-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllalldestination">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input destination-checkbox"
                                                                                                                id="trdesstoreCheck{{ $data->id }}"
                                                                                                                name="trdesstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="trdesstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="card">
                                                                    <div class="card-header" id="headingTwo"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseTwo" aria-expanded="false"
                                                                        aria-controls="collapseTwo">
                                                                        <span class="lead collapse-title"> Approval and
                                                                            Issue
                                                                            Configuration </span>
                                                                    </div>
                                                                    <div id="collapseTwo" class="collapse"
                                                                        aria-labelledby="headingTwo"
                                                                        data-parent="#accordionExample">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h2 class="h6 card-title mb-0">
                                                                                                Approval View Access</h2>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-all-approval"
                                                                                                    id="selectAllApproval"
                                                                                                    data-target=".approval-checkbox"
                                                                                                    aria-label="Select all shops/stores">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllApproval">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input approval-checkbox"
                                                                                                                id="approverStoreCheck{{ $data->id }}"
                                                                                                                name="ApproverStore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="approverStoreCheck{{ $data->id }}">
                                                                                                                {{ $data->Name }}
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Issue View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-allissue"
                                                                                                    id="selectAllissue"
                                                                                                    data-target=".issue-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllissue">
                                                                                                    Select All Issue
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input issue-checkbox"
                                                                                                                id="issuestoreCheck{{ $data->id }}"
                                                                                                                name="issuestore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="issuestoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Recieving Store View Access
                                                                                            </h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-allreceivestore"
                                                                                                    id="selectAllallreceivestore"
                                                                                                    data-target=".receivestore-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllallreceivestore">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input recievestore-checkbox"
                                                                                                                id="TransferReceiveStoreCheck{{ $data->id }}"
                                                                                                                name="TransferReceiveStore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="TransferReceiveStoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Adjustment View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-alladjustment"
                                                                                                    id="selectAlladjustment"
                                                                                                    data-target=".destination-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAlladjustment">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input adjustment-checkbox"
                                                                                                                id="adjstoreCheck{{ $data->id }}"
                                                                                                                name="adjstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="adjstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="card">
                                                                    <div class="card-header" id="headingThree"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseThree" aria-expanded="false"
                                                                        aria-controls="collapseThree">
                                                                        <span class="lead collapse-title"> Beggining and
                                                                            Adjusment
                                                                            Configuration </span>
                                                                    </div>
                                                                    <div id="collapseThree" class="collapse"
                                                                        aria-labelledby="headingThree"
                                                                        data-parent="#accordionExample">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Beggining View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-allbeggining"
                                                                                                    id="selectAllbeggining"
                                                                                                    data-target=".beggining-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllbeggining">
                                                                                                    Select All Beggining
                                                                                                    Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input beggining-checkbox"
                                                                                                                id="begstoreCheck{{ $data->id }}"
                                                                                                                name="begstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="begstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Stock Balance View Access
                                                                                            </h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-allstockbalance"
                                                                                                    id="selectAllstockbalance"
                                                                                                    data-target=".stockbalance-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllstockbalance">
                                                                                                    Select All Issue
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input stockbalance-checkbox"
                                                                                                                id="storebalacestoreCheck{{ $data->id }}"
                                                                                                                name="storebalacestore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="storebalacestoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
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
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="tab-pane" id="fitnessandspa" aria-labelledby="fitnessandspa-tab"
                                        role="tabpanel">
                                        <section id="accordion-with-margin">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card collapse-icon">
                                                        <div class="card-body">
                                                            <div class="collapse-margin" id="accordionExamplefitness">
                                                                <div class="card">
                                                                    <div class="card-header" id="headingOnefitness"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseOnefitness"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapseOnefitness">
                                                                        <span class="lead collapse-title"> Wellness & Spa
                                                                            Shop/Outlet </span>
                                                                    </div>
                                                                    <div id="collapseOnefitness" class="collapse"
                                                                        aria-labelledby="headingOnefitness"
                                                                        data-parent="#accordionExamplefitness">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <!-- Proforma Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Wellness View Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-fitnessandspa"
                                                                                                    id="selectAllfitnessandspa"
                                                                                                    data-target=".fitness-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllfitnessandspa">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input fitness-checkbox"
                                                                                                                id="FitnessSpaCheck{{ $data->id }}"
                                                                                                                name="FitnessSpa[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="FitnessSpaCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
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
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                    <div class="tab-pane" id="report" aria-labelledby="report-tab" role="tabpanel">
                                        <section id="accordion-with-margin">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card collapse-icon">
                                                        <div class="card-body">
                                                            <div class="collapse-margin" id="accordionExamplereport">
                                                                <div class="card">
                                                                    <div class="card-header" id="headingOnereport"
                                                                        data-toggle="collapse" role="button"
                                                                        data-target="#collapseOnereport"
                                                                        aria-expanded="false"
                                                                        aria-controls="collapseOnereport">
                                                                        <span class="lead collapse-title">Report
                                                                            Configuration</span>
                                                                    </div>
                                                                    <div id="collapseOnereport" class="collapse"
                                                                        aria-labelledby="headingOnereport"
                                                                        data-parent="#accordionExamplereport">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <!-- Proforma Card -->
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Sales Report View Access
                                                                                            </h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-salesreport"
                                                                                                    id="selectAllsalesreport"
                                                                                                    data-target=".salesreport-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllsalesreport">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input salesreport-checkbox"
                                                                                                                id="salesrepstoreCheck{{ $data->id }}"
                                                                                                                name="salesrepstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="salesrepstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Purchase Report View Access
                                                                                            </h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-purchasereport"
                                                                                                    id="selectAllpurchasereport"
                                                                                                    data-target=".purchasereport-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllpurchasereport">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input purchasereport-checkbox"
                                                                                                                id="purchaserepstoreCheck{{ $data->id }}"
                                                                                                                name="purchaserepstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="purchaserepstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="col-xl-3 col-lg-6 col-md-6 mb-3">
                                                                                    <div class="card h-100">
                                                                                        <div
                                                                                            class="card-header bg-light py-2">
                                                                                            <h6 class="card-title mb-0">
                                                                                                Inventory Report Store View
                                                                                                Access</h6>
                                                                                        </div>
                                                                                        <div class="card-body">
                                                                                            <div
                                                                                                class="custom-control custom-control-primary custom-checkbox mb-1">
                                                                                                <input type="checkbox"
                                                                                                    class="custom-control-input select-inventoryreport"
                                                                                                    id="selectAllinventoryreport"
                                                                                                    data-target=".inventoryreport-checkbox">
                                                                                                <label
                                                                                                    class="custom-control-label"
                                                                                                    for="selectAllinventoryreport">
                                                                                                    Select All Shop/Store
                                                                                                </label>
                                                                                            </div>
                                                                                            <div class="max-height-300"
                                                                                                style="max-height: 300px; overflow-y: auto;">
                                                                                                @foreach ($proforma as $data)
                                                                                                    <div class="mb-2">
                                                                                                        <div
                                                                                                            class="custom-control custom-control-primary custom-checkbox">
                                                                                                            <input
                                                                                                                type="checkbox"
                                                                                                                class="custom-control-input inventoryreport-checkbox"
                                                                                                                id="inventoryrepstoreCheck{{ $data->id }}"
                                                                                                                name="inventoryrepstore[]"
                                                                                                                value="{{ $data->id }}" />
                                                                                                            <label
                                                                                                                class="custom-control-label"
                                                                                                                for="inventoryrepstoreCheck{{ $data->id }}">{{ $data->Name }}</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                @endforeach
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
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="userRecId" id="userRecId"
                            readonly="true" /></label>
                        <input type="hidden" class="form-control" name="commonVal" id="commonVal"
                            readonly="true" /></label>
                        <button id="savebutton" type="button" class="btn btn-info">Save</button>
                        <button id="closebutton" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--Start Info Modal -->
    <div class="modal fade text-left" id="userInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">User Information</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="userInfoform">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Basic Information</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i
                                                                data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload" onclick="refreshUserInfoVal()"><i
                                                                data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Full Name</label>
                                                            </td>
                                                            <td><label id="infoName" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">User Name</label>
                                                            </td>
                                                            <td><label id="infoUName" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Role</label></td>
                                                            <td><label id="infoRoleName" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Phone
                                                                    Number</label>
                                                            </td>
                                                            <td><label id="infophoneno" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Alternate
                                                                    Phone</label></td>
                                                            <td><label id="infoaltphone" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Email
                                                                    Address</label></td>
                                                            <td><label id="infoemailaddress" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Address</label>
                                                            </td>
                                                            <td><label id="infoaddress" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Nationality</label>
                                                            </td>
                                                            <td><label id="infonationality" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Gender</label></td>
                                                            <td><label id="infogender" strong
                                                                    style="font-size: 14px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Status</label></td>
                                                            <td><label id="infostatus" strong
                                                                    style="font-size: 14px;"></label></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-md-6 col-sm-12 mb-2">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td>
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Point of Sales & Proforma</h6>
                                                        <div class="heading-elements">
                                                            <ul class="list-inline mb-0">
                                                                <li>
                                                                    <a data-action="collapse"><i
                                                                            data-feather="chevron-down"></i></a>
                                                                </li>
                                                                <li>
                                                                    <a data-action="reload"
                                                                        onclick="refreshSalesVal()"><i
                                                                            data-feather="rotate-cw"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table>
                                                                    <tr>
                                                                        <td style="width: 12%;">
                                                                            <label strong style="font-size: 14px;">Point
                                                                                of
                                                                                Sales</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="poslbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <label strong
                                                                                style="font-size: 14px;">MRC</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="mrclbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <label strong
                                                                                style="font-size: 14px;">Proforma
                                                                                Store/Shop</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="proformalbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <table style="width: 100%;display:none;">
                                                                    <tr>
                                                                        <td style="width:33%;">
                                                                            <table id="salesstoreTable"
                                                                                class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                                <thead>
                                                                                    <th>Sales Store</th>
                                                                                </thead>
                                                                            </table>
                                                                        </td>
                                                                        <td style="width:33%;">
                                                                            <table id="mrcsTable"
                                                                                class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                                <thead>
                                                                                    <th>MRC Number</th>
                                                                                </thead>
                                                                            </table>
                                                                        </td>
                                                                        <td style="width:33%;">
                                                                            <table id="proformaTable"
                                                                                class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                                <thead>
                                                                                    <th>Proforma Store/Shop</th>
                                                                                </thead>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Warehouse & Inventory</h6>
                                                        <div class="heading-elements">
                                                            <ul class="list-inline mb-0">
                                                                <li>
                                                                    <a data-action="collapse"><i
                                                                            data-feather="chevron-down"></i></a>
                                                                </li>
                                                                <li>
                                                                    <a data-action="reload"
                                                                        onclick="refreshApproverVal()"><i
                                                                            data-feather="rotate-cw"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <table>
                                                                <tr>
                                                                    <td style="width: 25%;">
                                                                        <label strong style="font-size: 14px;">Receiving
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="reclbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Requisition
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="reqlbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Transfer
                                                                            Source Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="trsrclbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Transfer
                                                                            Destination Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="trdestlbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Transfer
                                                                            Receive Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="trreceivelbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Approver
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="applbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Issue
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="isslbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Adjustment
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="adjlbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Beginning
                                                                            Store/Shop</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="beglbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Stock
                                                                            Balance</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="strbalancelbl"
                                                                            style="font-size: 14px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 14px;">Is
                                                                            Purchaser</label>
                                                                    </td>
                                                                    <td>
                                                                        <label id="purchaserInfoLbl" strong
                                                                            style="font-size: 14px;font-style:italic;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            <div class="text-center" style="display: none;">
                                                                <table id="approverTable" style="display: none;"
                                                                    class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                    <thead>
                                                                        <th>Approver Store</th>
                                                                    </thead>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Fitness & Spa</h6>
                                                        <div class="heading-elements">
                                                            <ul class="list-inline mb-0">
                                                                <li>
                                                                    <a data-action="collapse"><i
                                                                            data-feather="chevron-down"></i></a>
                                                                </li>
                                                                <li>
                                                                    <a data-action="reload"
                                                                        onclick="refreshSalesVal()"><i
                                                                            data-feather="rotate-cw"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table>
                                                                    <tr>
                                                                        <td style="width: 25%;">
                                                                            <label strong style="font-size: 14px;">Fitnes
                                                                                &
                                                                                Spa Shop/Outlet</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="fitnesspalbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Report Access</h6>
                                                        <div class="heading-elements">
                                                            <ul class="list-inline mb-0">
                                                                <li>
                                                                    <a data-action="collapse"><i
                                                                            data-feather="chevron-down"></i></a>
                                                                </li>
                                                                <li>
                                                                    <a data-action="reload"
                                                                        onclick="refreshSalesVal()"><i
                                                                            data-feather="rotate-cw"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table>
                                                                    <tr>
                                                                        <td style="width: 25%;">
                                                                            <label strong style="font-size: 14px;">Sales
                                                                                Report Store/Shop</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="salesreplbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <label strong
                                                                                style="font-size: 14px;">Purchase
                                                                                Report Store/Shop</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="purchasereplbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none;">
                                                                        <td>
                                                                            <label strong
                                                                                style="font-size: 14px;">Financial Report
                                                                                Store/Shop</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="financialreplbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <label strong
                                                                                style="font-size: 14px;">Inventory Report
                                                                                Store/Shop</label>
                                                                        </td>
                                                                        <td>
                                                                            <label id="inventoryreplbl"
                                                                                style="font-size: 14px;font-weight:bold;"></label>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </table>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <div class="card" style="display:none;">
                                        <div class="card-header">
                                            <h6 class="card-title">Warehouse & Inventory</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i
                                                                data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload" onclick="refreshReceivingVal()"><i
                                                                data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <table id="receivingTable"
                                                                    class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                    <thead>
                                                                        <th>Receiving Store</th>
                                                                    </thead>
                                                                </table>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table id="issueTable"
                                                                    class="table table-bordered table-striped table-hover dt-responsive table mb-0 text-center">
                                                                    <thead>
                                                                        <th>Issue Store</th>
                                                                    </thead>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <div class="divider">
                                                                    <div class="divider-text"></div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>


                                                            </td>
                                                            <td></td>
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
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="infoUserId"
                            id="infoUserId" readonly="true">
                        <button id="closebuttone" type="button" class="btn btn-danger"
                            data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Info -->

    <!--Start Reset modal -->
    <div class="modal fade text-left" id="resetpass" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="resetpassform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;">Are you sure you want to Reset Password</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="resetUserId"
                                id="resetUserId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="resetpassbtn" type="button" class="btn btn-info">Reset</button>
                        <button id="closebutton" type="button" class="btn btn-danger"
                            data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Reset modal -->
@endsection


@section('scripts')
    <script type="text/javascript">
        //Start page load event
        var selectedOption;
        $(function() {
            cardSection = $('#page-block');
        });
        let frontViewAccessCheck, doctorCheckboxes, nurseCheckboxes, selectAllDoctors, selectAllNurses;
        $('#SalesStore').on('change', function() {
            var store = $('#SalesStore').val();
            var recIdVar = $("#userRecId").val();
            if (recIdVar != '' && store != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ url('getAssignedMrc') }}/" + store + "/" + recIdVar,
                    data: "",
                    dataType: "json",
                    success: function(response) {
                        $.each(response.mrc, function(index, value) {
                            var isExist = !!$('#MrcNumber option').filter(function() {
                                return parseInt($(this).attr('value')) == value
                                    .storemrc_id;
                            }).length;
                            if (!isExist) {
                                $('<option selected>').val(value.storemrc_id).text(value
                                    .mrcNumber).appendTo($('#MrcNumber'));
                            }
                        });
                    }
                });
            }

            if (store != '') {
                $.get("getstoresmrc/" + store, function(data, textStatus, jqXHR) {
                    $.each(data.storemrc, function(index, value) {
                        var st = value.id;
                        var isExist = !!$('#MrcNumber option').filter(function() {
                            return parseInt($(this).attr('value')) == value.id;
                        }).length;
                        if (!isExist) {
                            $('<option>').val(value.id).text(value.mrcNumber).appendTo($(
                                '#MrcNumber'));
                        }
                    });
                });
            }
            $('#salesstore-error').html("");
        });

        $('#FitnessSpa').on('change', function() {
            var store = $('#FitnessSpa').val();
            var recIdVar = $("#userRecId").val();
            if (recIdVar != '' && store != '') {
                $.ajax({
                    type: "GET",
                    url: "{{ url('getAssignedMrcFt') }}/" + store + "/" + recIdVar,
                    data: "",
                    dataType: "json",
                    success: function(response) {
                        $.each(response.mrc, function(index, value) {
                            var isExist = !!$('#MrcNumberFitness option').filter(function() {
                                return parseInt($(this).attr('value')) == value
                                    .storemrc_id;
                            }).length;
                            if (!isExist) {
                                $('<option selected>').val(value.storemrc_id).text(value
                                    .mrcNumber).appendTo($('#MrcNumberFitness'));
                            }
                        });
                    }
                });
            }

            if (store != '') {
                $.get("getstoresmrcft/" + store, function(data, textStatus, jqXHR) {
                    $.each(data.storemrc, function(index, value) {
                        var st = value.id;
                        var isExist = !!$('#MrcNumberFitness option').filter(function() {
                            return parseInt($(this).attr('value')) == value.id;
                        }).length;
                        if (!isExist) {
                            $('<option>').val(value.id).text(value.mrcNumber).appendTo($(
                                '#MrcNumberFitness'));
                        }
                    });
                });
            }
            $('#fitnesspa-error').html("");
        });

        $('#MrcNumber').on('change', function() {

        });

        $('.select-allrole').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.role-checkbox').prop('checked', isChecked);
        });
        // Individual role checkbox functionality
        $('.role-checkbox').on('change', function() {
            updateSelectAllRoleState();
        });

        function updateSelectAllRoleState() {
            const totalCheckboxes = $('.role-checkbox').length;
            const checkedCheckboxes = $('.role-checkbox:checked').length;
            const selectAllCheckbox = $('.select-allrole');
            if (checkedCheckboxes === 0) {
                // No checkboxes are checked
                selectAllCheckbox.prop('checked', false);
                selectAllCheckbox.prop('indeterminate', false);
            } else if (checkedCheckboxes === totalCheckboxes) {
                // All checkboxes are checked
                selectAllCheckbox.prop('checked', true);
                selectAllCheckbox.prop('indeterminate', false);
            } else {
                // Some checkboxes are checked
                selectAllCheckbox.prop('checked', false);
                selectAllCheckbox.prop('indeterminate', true);
            }
        }
        $('.select-all').on('change', function() {
            const target = $(this).data('target');
            const isChecked = $(this).is(':checked');
            $(target).prop('checked', isChecked);
        });

        // Update individual select all checkboxes
        $('.doctor-checkbox, .nurse-checkbox').on('change', function() {
            const cardType = $(this).attr('class').split(' ').find(cls => cls.includes('-checkbox'));
            const selectAllId =
                `#selectAll${cardType.split('-')[0].charAt(0).toUpperCase() + cardType.split('-')[0].slice(1)}s`;
            const allChecked = $(`.${cardType}`).length === $(`.${cardType}:checked`).length;
            $(selectAllId).prop('checked', allChecked);
        });

        $(document).on('change', '.store-checkbox', function() {
            const storeId = $(this).data('store-id');
            const isChecked = $(this).is(':checked');

            // Store checkbox can be selected independently
            // It represents the store itself, not just a collection of MRCs

            // If checked, also check all MRCs for visual consistency
            if (isChecked) {
                // $(`.mrc-checkbox-${storeId}`).prop('checked', true);
                // $(`#selectAllMrc${storeId}`).prop('checked', true);
            }
            // If unchecked, uncheck all MRCs
            else {
                $(`.mrc-checkbox-${storeId}`).prop('checked', false);
                $(`#selectAllMrc${storeId}`).prop('checked', false);
            }
        });

        // When "Select All MRC" for a store is checked/unchecked
        $(document).on('change', '.select-all-mrc', function() {
            const storeId = $(this).attr('id').replace('selectAllMrc', '');
            const isChecked = $(this).is(':checked');

            // Toggle all MRC checkboxes for this store
            $(`.mrc-checkbox-${storeId}`).prop('checked', isChecked);

            // Update store checkbox - store should be checked if any MRCs are selected
            updateStoreCheckboxState(storeId);

            // Update indeterminate state for selectAllMrc
            updateSelectAllMrcIndeterminateState(storeId);
        });

        // When individual MRC checkbox changes
        $(document).on('change', '.mrc-checkbox', function() {
            const storeId = $(this).data('store-id');

            // Update selectAllMrc checkbox state and indeterminate
            updateSelectAllMrcState(storeId);
            updateSelectAllMrcIndeterminateState(storeId);

            // Update store checkbox based on MRC selections
            updateStoreCheckboxState(storeId);
        });
        // Update store checkbox state based on MRC selections
        function updateStoreCheckboxState(storeId) {
            const mrcCheckboxes = $(`.mrc-checkbox-${storeId}`);
            const storeCheckbox = $(`.store-checkbox[data-store-id="${storeId}"]`);
            if (mrcCheckboxes.length === 0) {
                // Store without MRCs can still be selected
                return;
            }
            // Store should be checked if ANY MRCs are selected
            const anyChecked = mrcCheckboxes.filter(':checked').length > 0;
            //storeCheckbox.prop('checked', anyChecked);
        }
        // Update "Select All MRC" checkbox state
        function updateSelectAllMrcState(storeId) {
            const mrcCheckboxes = $(`.mrc-checkbox-${storeId}`);
            const selectAllMrc = $(`#selectAllMrc${storeId}`);
            if (mrcCheckboxes.length === 0) return;
            const allChecked = mrcCheckboxes.length === mrcCheckboxes.filter(':checked').length;
            selectAllMrc.prop('checked', allChecked);
        }
        // Update indeterminate state only for selectAllMrc
        function updateSelectAllMrcIndeterminateState(storeId) {
            const mrcCheckboxes = $(`.mrc-checkbox-${storeId}`);
            const selectAllMrc = $(`#selectAllMrc${storeId}`);
            if (mrcCheckboxes.length === 0) return;
            const checkedCount = mrcCheckboxes.filter(':checked').length;
            const someChecked = checkedCount > 0;
            const allChecked = checkedCount === mrcCheckboxes.length;
            // Set indeterminate state only for selectAllMrc
            selectAllMrc.prop('indeterminate', someChecked && !allChecked);
            // Store checkbox never gets indeterminate state
            $(`.store-checkbox[data-store-id="${storeId}"]`).prop('indeterminate', false);
        }
        // Global Select All functionality
        $('#selectAllPos').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.store-checkbox').prop('checked', isChecked);
            $('.mrc-checkbox').prop('checked', isChecked);
            $('.select-all-mrc').prop('checked', isChecked);
            // Remove indeterminate states
            $('.select-all-mrc').prop('indeterminate', false);
            $('.store-checkbox').prop('indeterminate', false);
            // Update all individual states
            $('.store-checkbox').each(function() {
                const storeId = $(this).data('store-id');
                updateSelectAllMrcIndeterminateState(storeId);
            });
        });

        function startWebcam() {
            const video = document.getElementById('video');
            $('#photoCaptureModal').modal('show'); // Bootstrap 4 syntax
            navigator.mediaDevices.getUserMedia({
                    video: true
                })
                .then(function(stream) {
                    videoStream = stream;
                    video.srcObject = stream;
                    video.play();
                })
                .catch(function(err) {
                    console.error('Error accessing webcam:', err);
                    alert('Unable to access webcam. Please check permissions.');
                    $('#photoCaptureModal').modal('hide');
                });
        }
        $('#frontViewAccessCheck').on('change', function () {
            const isChecked = $(this).is(':checked');
            if ($(this).is(':checked')) {
                $('#frontViewAccess').val(1);
            } else {
                $('#frontViewAccess').val(0);
            }
            toggleDoctorNurseAccess(isChecked);
        });
        function toggleDoctorNurseAccess(isFrontViewEnabled) {
            // Toggle disabled state
            frontViewAccessCheck = $('#frontViewAccessCheck');
            doctorCheckboxes = $('.doctor-checkbox');
            nurseCheckboxes = $('.nurse-checkbox');
            selectAllDoctors = $('#selectAllDoctors');
            selectAllNurses = $('#selectAllNurses');

            doctorCheckboxes.prop('disabled', isFrontViewEnabled);
            nurseCheckboxes.prop('disabled', isFrontViewEnabled);
            selectAllDoctors.prop('disabled', isFrontViewEnabled);
            selectAllNurses.prop('disabled', isFrontViewEnabled);

            // Uncheck all if Front View is enabled
            if (isFrontViewEnabled) {
                doctorCheckboxes.prop('checked', false);
                nurseCheckboxes.prop('checked', false);
                selectAllDoctors.prop('checked', false);
                selectAllNurses.prop('checked', false);
            }

            // Visual feedback
            if (isFrontViewEnabled) {
                $('.doctor-checkbox, .nurse-checkbox').parent().addClass('disabled-checkbox');
                $('.select-all').parent().addClass('disabled-checkbox');
            } else {
                $('.doctor-checkbox, .nurse-checkbox').parent().removeClass('disabled-checkbox');
                $('.select-all').parent().removeClass('disabled-checkbox');
            }
            updateSelectAllStates();
        }
        function updateSelectAllStates() {
            const frontViewAccessCheck = $('#frontViewAccessCheck');

            // Only update if Front View Access is not enabled
            if (!frontViewAccessCheck.is(':checked')) {
                $('#selectAllDoctors').prop('checked',
                    doctorCheckboxes.length > 0 &&
                    doctorCheckboxes.length === doctorCheckboxes.filter(':checked').length
                );

                $('#selectAllNurses').prop('checked',
                    nurseCheckboxes.length > 0 &&
                    nurseCheckboxes.length === nurseCheckboxes.filter(':checked').length
                );
            }
        }
        $(document).ready(function() {
            userlist();
        });

        function userlist() {
            const config = {
                processing: true,
                serverSide: true,
                responsive: true,
                lengthMenu: [50, 100],
                order: [
                    [1, "asc"]
                ],
                pagingType: "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                scrollY: '55vh',
                scrollX: true,
                scrollCollapse: true,
                dom: "<'row'<'col-lg-3 col-md-10 col-xs-1'f><'col-lg-2 col-md-2 col-xs-12'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-4'i><'col-sm-12 col-md-6'><'col-sm-12 col-md-2'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/userdata',
                    type: 'GET', // Changed from DELETE to GET
                    dataType: "json",
                    beforeSend: showLoading,
                    complete: hideLoading
                },
                columns: getColumnDefinitions(),
                fnRowCallback: handleRowStyling
            };
            const table = $('#laravel-datatable-crud').DataTable(config);
            setupTableEvents(table);
        }

        function showLoading() {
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
        }
        function hideLoading() {
            cardSection.unblock();
        }
        function getColumnDefinitions() {
            return [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'id',
                    name: 'id',
                    visible: false
                },
                {
                    data: 'FullName',
                    name: 'FullName'
                },
                {
                    data: 'username',
                    name: 'username'
                },
                {
                    data: 'phone',
                    name: 'phone'
                },
                {
                    data: 'RoleName',
                    name: 'RoleName'
                },
                {
                    data: 'Address',
                    name: 'Address',
                    visible: false
                },
                {
                    data: 'Gender',
                    name: 'Gender',
                    visible: false
                },
                {
                    data: 'Status',
                    name: 'Status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ];
        }

        function handleRowStyling(nRow, aData) {
            const statusCell = $(nRow).find('td:eq(5)'); // Status column
            const statusStyles = getStatusStyles(aData.Status);

            if (statusStyles) {
                statusCell.css(statusStyles);
            }
        }

        function getStatusStyles(status) {
            const styles = {
                Active: {
                    color: "#4CAF50",
                    fontWeight: "bold",
                    textShadow: "1px 1px 10px #4CAF50"
                },
                Inactive: {
                    color: "#f44336",
                    fontWeight: "bold",
                    textShadow: "1px 1px 10px #f44336"
                }
            };

            return styles[status] || null;
        }

        function setupTableEvents(table) {
            table.on('draw', function() {
                const body = $(table.table().body());
                body.unhighlight();
                body.highlight(table.search());
            });

            $.fn.dataTable.ext.errMode = 'throw';
        }

        $('#laravel-datatable-crud tbody').on('click', 'tr', function() {
            if ($(this).hasClass('selected')) {
                $(this).removeClass('selected');
            } else {
                $('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });
        //Start get user number value
        $('body').on('click', '.addbutton', function() {
            $("#inlineForm").modal('show');
            $('#userRecId').val('');
            $.get("/getUserNumber", function(data) {
                var dbval = data.usercnt;
                var rnum = (Math.floor(Math.random() * 10000) + 10000).toString().substring(1);
                $('#commonVal').val(rnum + dbval);
            });
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled", false);
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var uid = "0";

            $.ajax({
                url: 'getRec/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['receivingStr'].length;
                    $.each(data.receivingStr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;

                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#receivingstore").append(option);

                    });
                },
            });

            $.ajax({
                url: 'getIssue/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['issueStr'].length;
                    $.each(data.issueStr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#issuestore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreB/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['storeBalances'].length;
                    $.each(data.storeBalances, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#storebalacestore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreR/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['reqstr'].length;
                    $.each(data.reqstr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#reqstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreTrS/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['trsrc'].length;
                    $.each(data.trsrc, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#trsrcstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreTrD/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['trdes'].length;
                    $.each(data.trdes, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#trdesstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreAd/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['adj'].length;
                    $.each(data.adj, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#adjstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getStoreBeg/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['beg'].length;
                    $.each(data.beg, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#begstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getApprover/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['approveStr'].length;
                    $.each(data.approveStr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#ApproverStore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getTransferRec/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['transferrec'].length;
                    $.each(data.transferrec, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#TransferReceiveStore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getSales/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['salesStr'].length;
                    $.each(data.salesStr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#SalesStore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getFitness/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['salesStr'].length;
                    $.each(data.salesStr, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#FitnessSpa").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getProforma/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['proformaNum'].length;
                    $.each(data.proformaNum, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#ProformaStore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getSalesRep/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['salesrp'].length;
                    $.each(data.salesrp, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#salesrepstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getPurRep/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['purrp'].length;
                    $.each(data.purrp, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#purchaserepstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getInvRep/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['invrp'].length;
                    $.each(data.invrp, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#inventoryrepstore").append(option);
                    });
                },
            });

            $.ajax({
                url: 'getFinRep/' + uid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    var len = data['finrp'].length;
                    $.each(data.finrp, function(index, value) {
                        var name = value.Name;
                        var id = value.id;
                        var tablename = value.TableName;
                        var option = "<option value='" + id + "'>" + name + "</option>";
                        $("#financialstore").append(option);
                    });
                },
            });

            $("#UserName").prop("disabled", false);
            $('#SalesStore').select2();
            $('#FitnessSpa').select2();
            $('#issuestore').select2();
            $('#MrcNumber').select2();
            $('#ProformaStore').select2();
            $('#receivingstore').select2();
            $('#ApproverStore').select2();
            $('#storebalacestore').select2();
            $('#reqstore').select2();
            $('#trsrcstore').select2();
            $('#trdesstore').select2();
            $('#adjstore').select2();
            $('#begstore').select2();
            $('#salesrepstore').select2();
            $('#purchaserepstore').select2();
            $('#inventoryrepstore').select2();
            $('#TransferReceiveStore').select2();
            $('#financialstore').select2();
            $('.nav-tabs a[href="#userinfo"]').tab('show');
        });
        //End get user number value

        function roleerror() {
            $('#role-error').html("");
        }

        function NameVal() {
            $('#name-error').html("");
        }

        function userNameVal() {
            $('#uname-error').html("");
        }

        function PhoneVal() {
            $('#PhoneNumber-error').html("");
        }

        function alternatePhoneVal() {
            $('#AlternatePhoneNumber-error').html("");
        }

        function AddressVal() {
            $('#Address-error').html("");
        }

        function nationalityVal() {
            $('#Nationality-error').html("");
        }

        function genderVal() {
            $('#Gender-error').html("");
        }

        function statusVal() {
            $('#status-error').html("");
        }

        function receivingstoreVal() {
            $('#receivingstore-error').html("");
        }

        function mrcnumbersVal() {
            $('#mrcnumber-error').html("");
        }

        function mrcnumbersFitnessVal() {
            $('#mrcnumberfitness-error').html("");
        }

        function proformastoreVal() {
            $('#proformastore-error').html("");
        }

        function purchaserVal() {
            $('#purchaser-error').html("");
        }

        function transferrecstoreVal() {
            $('#transferrecstore-error').html("");
        }

        function approverstoreVal() {
            $('#approverstore-error').html("");
        }

        function issuestoreVal() {
            $('#issuestore-error').html("");
        }

        function storebalacestoreVal() {
            $('#storebalance-error').html("");
        }

        function reqstoreVal() {
            $('#reqstore-error').html("");
        }

        function trsrcstoreVal() {
            $('#trsrcstore-error').html("");
        }

        function trdesstoreVal() {
            $('#trdesstore-error').html("");
        }

        function adjstoreVal() {
            $('#adjstore-error').html("");
        }

        function begstoreVal() {
            $('#begstore-error').html("");
        }

        function salesrepstoreVal() {
            $('#salesrepstore-error').html("");
        }

        function purchaserepstoreVal() {
            $('#purchaserepstore-error').html("");
        }

        function inventoryrepstoreVal() {
            $('#inventoryrepstore-error').html("");
        }

        function financialstoreVal() {
            $('#financialstore-error').html("");
        }

        function closeModalWithClearValidation() {
            $('#email-error').html("");
            $('#name-error').html("");
            $('#uname-error').html("");
            $('#role-error').html("");
            $('#PhoneNumber-error').html("");
            $('#AlternatePhoneNumber-error').html("");
            $('#Address-error').html("");
            $('#Nationality-error').html("");
            $('#Gender-error').html("");
            $('#status-error').html("");
            $('#receivingstore-error').html("");
            $('#salesstore-error').html("");
            $('#fitnesspa-error').html("");
            $('#mrcnumber-error').html("");
            $('#purchaser-error').html("");
            $('#proformastore-error').html("");
            $('#financialstore-error').html("");
            $('#Nationality').val(null).trigger('change');
            $('#issuestore').val(null).trigger('change');
            $('#SalesStore').val(null).trigger('change');
            $('#FitnessSpa').val(null).trigger('change');
            $('#ProformaStore').val(null).trigger('change');
            $('#MrcNumber').val(null).trigger('change');
            $('#receivingstore').val(null).trigger('change');
            $('#ApproverStore').val(null).trigger('change');
            $('#TransferReceiveStore').val(null).trigger('change');
            $('#storebalacestore').val(null).trigger('change');
            $('#reqstore').val(null).trigger('change');
            $('#trsrcstore').val(null).trigger('change');
            $('#trdesstore').val(null).trigger('change');
            $('#adjstore').val(null).trigger('change');
            $('#begstore').val(null).trigger('change');
            $('#salesrepstore').val(null).trigger('change');
            $('#purchaserepstore').val(null).trigger('change');
            $('#inventoryrepstore').val(null).trigger('change');
            $('#financialstore').val(null).trigger('change');
            $('#urole').val(null).trigger('change');
            $("#Register")[0].reset();
            $('#SalesStore').empty();
            $('#FitnessSpa').empty();
            $('#ProformaStore').empty();
            $('#issuestore').empty();
            $('#MrcNumber').empty();
            $('#receivingstore').empty();
            $('#ApproverStore').empty();
            $('#TransferReceiveStore').empty();
            $('#storebalacestore').empty();
            $('#reqstore').empty();
            $('#trsrcstore').empty();
            $('#trdesstore').empty();
            $('#adjstore').empty();
            $('#begstore').empty();
            $('#salesrepstore').empty();
            $('#purchaserepstore').empty();
            $('#inventoryrepstore').empty();
            $('#financialstore').empty();
            $("#UserName").prop("disabled", false);
        }

        //Start Save records and close
        $('body').on('click', '#savebutton', function() {
            var em = document.getElementById("email-error").innerHTML;
            //alert($("#MrcNumber").val());
            if (em != "") {
                toastrMessage('error', 'Check Your Inputs', 'Error');
            } else {
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                $.ajax({
                    url: '/saveUsers',
                    type: 'POST',
                    data: formData,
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
                        $('#savebutton').text('Saving...');
                        $('#savebutton').prop("disabled", false);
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
                    success: function(data) {
                        if (data.errors) {
                            if (data.errors.FullName) {
                                $('#name-error').html(data.errors.FullName[0]);
                            }
                            if (data.errors.UserName) {
                                $('#uname-error').html(data.errors.UserName[0]);
                            }
                            if (data.errors.PhoneNumber) {
                                $('#PhoneNumber-error').html(data.errors.PhoneNumber[0]);
                            }
                            if (data.errors.AlternatePhoneNumber) {
                                $('#AlternatePhoneNumber-error').html(data.errors.AlternatePhoneNumber[
                                    0]);
                            }
                            if (data.errors.EmailAddress) {
                                $('#email-error').html(data.errors.EmailAddress[0]);
                            }
                            if (data.errors.Address) {
                                $('#Address-error').html(data.errors.Address[0]);
                            }
                            if (data.errors.Nationality) {
                                $('#Nationality-error').html(data.errors.Nationality[0]);
                            }
                            if (data.errors.Gender) {
                                $('#Gender-error').html(data.errors.Gender[0]);
                            }
                            if (data.errors.Status) {
                                $('#status-error').html(data.errors.Status[0]);
                            }
                            if (data.errors.role) {
                                $('#role-error').html(data.errors.role[0]);
                            }
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                            toastrMessage('error', 'Check Your Inputs', 'Error');
                            $("#userInfoTab").tab('show');
                        }
                        if (data.success) {
                            $('#savebutton').text('Save');
                            toastrMessage('success', 'Successfully Saved', 'Success');
                            $("#inlineForm").modal('hide');
                            $("#Register")[0].reset();
                            var oTable = $('#laravel-datatable-crud').dataTable();
                            oTable.fnDraw(false);
                            $('#laravel-datatable-crud').DataTable().ajax.reload();
                            $('#Nationality').val(null).trigger('change');
                            closeModalWithClearValidation();
                        }
                    },
                });
            }
        });
        //End Save records and close

        //start checkbox change function
        $(function() {
            $("#purchaser").click(function() {
                if ($(this).is(":checked")) {
                    $('#checkboxVali').val('1');

                } else {
                    $('#checkboxVali').val('0');
                }
            });
        });
        //end checkbox change function

        //edit modal open
        $('body').on('click', '.editUserInfo', function() {
            var recIdVar = $(this).data('id');
            $("#userRecId").val(recIdVar);
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled", false);
            $.get("/useredit" + '/' + recIdVar, function(data) {
                var user = data.userdata;
                // Set basic form fields
                $('#FullName').val(user.FullName || '');
                $('#UserName').val(user.username || '');
                $('#PhoneNumber').val(user.phone || '');
                $('#AlternatePhoneNumber').val(user.AlternatePhone || '');
                $('#EmailAddress').val(user.email || '');
                $('#Address').val(user.Address || '');
                $('#ActiveStatus').val(user.Status || '');
                // Set Nationality dropdown
                if (user.Nationality) {
                    $('#Nationality').selectpicker('val', user.Nationality);
                    $('#Nationality').selectpicker('refresh');
                }
                // Set Gender radio buttons
                if (user.Gender === "Male") {
                    $("#customRadio1").prop("checked", true);
                    $("#customRadio2").prop("checked", false);
                } else if (user.Gender === "Female") {
                    $("#customRadio1").prop("checked", false);
                    $("#customRadio2").prop("checked", true);
                }
                // Set Purchaser checkbox
                if (user.IsPurchaser == 1) {
                    $("#purchaser").prop("checked", true);
                } else {
                    $("#purchaser").prop("checked", false);
                }
                $.each(data.userRoles, function(index, role) {
                    $(`.role-checkbox[value="${role}"]`).prop("checked", true);
                });
                updateSelectAllRoleState();
                if(user.front_view_access == 1) {
                    $('#frontViewAccessCheck').prop('checked', true);
                    toggleDoctorNurseAccess(true);
                } else {
                    $('#frontViewAccessCheck').prop('checked', false);
                    $.each(data.doctors, function(index, doctor) {
                        $(`.doctor-checkbox[value="${doctor.id}"]`).prop("checked", true);
                    });
                    // For nurses
                    $.each(data.nurses, function(index, nurse) {
                        $(`.nurse-checkbox[value="${nurse.id}"]`).prop("checked", true);
                    });
                }
                // For doctors
                $.each(data.posasignment, function(index, value) {
                    $(`.store-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.proformaassigment, function(index, value) {
                    $(`.proforma-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.storemrc, function(index, value) {
                    $(`.mrc-checkbox[value="${value.id}"]`).prop("checked", true);
                });
                $.each(data.recieveasignment, function(index, value) {
                    $(`.recieving-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.issueasignment, function(index, value) {
                    $(`.issue-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.requisitionasignment, function(index, value) {
                    $(`.requisition-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.sourceassigment, function(index, value) {
                    $(`.transfer-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.destinationassigment, function(index, value) {
                    $(`.destination-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.adjustmentassigmnt, function(index, value) {
                    $(`.adjustment-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.beginingassigmnt, function(index, value) {
                    $(`.beggining-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.storebalanceassigmnt, function(index, value) {
                    $(`.stockbalance-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.recievestoreassigmnt, function(index, value) {
                    $(`.recievestore-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.approvalstoreassigmnt, function(index, value) {
                    $(`.approval-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.fitnessandspastoreassigmnt, function(index, value) {
                    $(`.fitness-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.salesreportstoreassigmnt, function(index, value) {
                    $(`.salesreport-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.purchasereportstoreassigmnt, function(index, value) {
                    $(`.purchasereport-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
                $.each(data.inventoryreportstoreassigmnt, function(index, value) {
                    $(`.inventoryreport-checkbox[value="${value.StoreId}"]`).prop("checked", true);
                });
            });
            $("#UserName").prop("disabled", true);
            $('.nav-tabs a[href="#userinfo"]').tab('show');
            $("#inlineForm").modal('show');
        });
        //end edit modal open

        //start Info Modal
        $(document).on('click', '.DocUserInfo', function() {
            var recordId = $(this).data('id');
            var rolename = $(this).data('role');
            $('#infoUserId').val(recordId);
            $.get("/useredit" + '/' + recordId, function(data) {
                var len = data['userdata'].length;
                $.each(data.userdata, function(index, value) {
                    $('#infoName').text(value.FullName);
                    $('#infoUName').text(value.username);
                    $('#infoRoleName').text(value.RoleName);
                    $('#infophoneno').text(value.phone);
                    $('#infoaltphone').text(value.AlternatePhone);
                    $('#infoemailaddress').text(value.email);
                    $('#infoaddress').text(value.Address);
                    $('#infonationality').text(value.Nationality);
                    $('#infogender').text(value.Gender);
                    var status = value.Status;
                    if (status === "Active") {
                        $('#infostatus').html(
                            "<label class='badge badge-success' strong style='font-size: 14px;'>" +
                            value.Status + "</label>");
                    }
                    if (status === "Inactive") {
                        $('#infostatus').html(
                            "<label class='badge badge-danger' strong style='font-size: 14px;'>" +
                            value.Status + "</label>");
                    }
                    var purchaser = value.IsPurchaser;
                    if (purchaser == 0) {
                        $('#purchaserInfoLbl').text("No");
                    }
                    if (purchaser == 1) {
                        $('#purchaserInfoLbl').text("Yes");
                    }
                });
                $.each(data.rec, function(index, value) {
                    $('#reclbl').html(value.StoreName);
                });
                $.each(data.iss, function(index, value) {
                    $('#isslbl').html(value.StoreName);
                });
                $.each(data.appr, function(index, value) {
                    $('#applbl').html(value.StoreName);
                });
                $.each(data.pos, function(index, value) {
                    $('#poslbl').html(value.StoreName);
                });
                $.each(data.proforma, function(index, value) {
                    $('#proformalbl').html(value.StoreName);
                });
                $.each(data.storebl, function(index, value) {
                    $('#strbalancelbl').html(value.StoreName);
                });
                $.each(data.req, function(index, value) {
                    $('#reqlbl').html(value.StoreName);
                });
                $.each(data.trsrc, function(index, value) {
                    $('#trsrclbl').html(value.StoreName);
                });
                $.each(data.trdest, function(index, value) {
                    $('#trdestlbl').html(value.StoreName);
                });
                $.each(data.adj, function(index, value) {
                    $('#adjlbl').html(value.StoreName);
                });
                $.each(data.beg, function(index, value) {
                    $('#beglbl').html(value.StoreName);
                });
                $.each(data.mrc, function(index, value) {
                    $('#mrclbl').html(value.MrcNumber);
                });
                $.each(data.salesrp, function(index, value) {
                    $('#salesreplbl').html(value.StoreName);
                });
                $.each(data.purrp, function(index, value) {
                    $('#purchasereplbl').html(value.StoreName);
                });
                $.each(data.invrp, function(index, value) {
                    $('#inventoryreplbl').html(value.StoreName);
                });
                $.each(data.transferrec, function(index, value) {
                    $('#trreceivelbl').html(value.StoreName);
                });
                $.each(data.finrp, function(index, value) {
                    $('#financialreplbl').html(value.StoreName);
                });
                $.each(data.fitness, function(index, value) {
                    $('#fitnesspalbl').html(value.StoreName);
                });
            });
            $('#salesstoreTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showSalesStores/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'StoreName',
                    name: 'StoreName'
                }, ],
            });
            $('#proformaTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showProformaStores/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'StoreName',
                    name: 'StoreName'
                }, ],
            });
            $('#mrcsTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showMrcdata/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'mrcNumber',
                    name: 'mrcNumber'
                }, ],
            });
            $('#receivingTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showRecData/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'StoreName',
                    name: 'StoreName'
                }, ],
            });
            $('#issueTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showIssueStore/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'StoreName',
                    name: 'StoreName'
                }, ],
            });
            $('#approverTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                "order": [
                    [0, "asc"]
                ],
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
                    url: '/showApproverData/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                    data: 'StoreName',
                    name: 'StoreName'
                }, ],
            });
            $("#userInfoModal").modal('show');

        });
        //end Info Modal

        $('body').on('click', '.resetPass', function() {
            var recordId = $(this).data('id');
            $("#resetUserId").val(recordId);
            $("#resetpass").modal('show');
        });
        //Start approve here
        $('body').on('click', '#resetpassbtn', function() {
            var registerForm = $("#resetpassform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/resetPassW',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#resetpassbtn').text('Reseting...');
                    $('#resetpassbtn').prop("disabled", true);
                },
                success: function(data) {
                    if (data.success) {
                        $('#resetpassbtn').text('Reset');
                        $('#resetpassbtn').prop("disabled", false);
                        toastrMessage('success', "Successful", "Success");
                        $("#resetpass").modal('hide');
                        $("#resetpassform")[0].reset();
                    }
                },
            });
        });
        //End Approve

        function refreshSalesVal() {
            var oTable = $('#salesstoreTable').dataTable();
            oTable.fnDraw(false);
            var iTable = $('#mrcsTable').dataTable();
            iTable.fnDraw(false);
            var jTable = $('#proformaTable').dataTable();
            jTable.fnDraw(false);
            var kTable = $('#laravel-datatable-crud').dataTable();
            kTable.fnDraw(false);
        }

        function refreshReceivingVal() {
            var oTable = $('#receivingTable').dataTable();
            oTable.fnDraw(false);
            var iTable = $('#issueTable').dataTable();
            iTable.fnDraw(false);
            var kTable = $('#laravel-datatable-crud').dataTable();
            kTable.fnDraw(false);
            var userId = $('#infoUserId').val();
            $.get("/useredit" + '/' + userId, function(data) {
                var len = data['userdata'].length;
                for (var i = 0; i <= len; i++) {
                    var purchaser = data['userdata'][i].IsPurchaser;
                    if (purchaser == 0) {
                        $('#purchaserInfoLbl').text("No");
                    }
                    if (purchaser == 1) {
                        $('#purchaserInfoLbl').text("Yes");
                    }
                }
            });
        }

        function refreshApproverVal() {
            var oTable = $('#approverTable').dataTable();
            oTable.fnDraw(false);
            var kTable = $('#laravel-datatable-crud').dataTable();
            kTable.fnDraw(false);
        }

        function refreshUserInfoVal() {
            var kTable = $('#laravel-datatable-crud').dataTable();
            kTable.fnDraw(false);
            var userId = $('#infoUserId').val();
            $.get("/useredit" + '/' + userId, function(data) {
                var len = data['userdata'].length;
                for (var i = 0; i <= len; i++) {
                    $('#infoName').text(data['userdata'][i].FullName);
                    $('#infoUName').text(data['userdata'][i].username);
                    $('#infoRoleName').text(data['userdata'][i].RoleName);
                    $('#infophoneno').text(data['userdata'][i].phone);
                    $('#infoaltphone').text(data['userdata'][i].AlternatePhone);
                    $('#infoemailaddress').text(data['userdata'][i].email);
                    $('#infoaddress').text(data['userdata'][i].Address);
                    $('#infonationality').text(data['userdata'][i].Nationality);
                    $('#infogender').text(data['userdata'][i].Gender);
                    var status = data['userdata'][i].Status;
                    if (status === "Active") {
                        $('#infostatus').html(
                            "<label class='badge badge-success' strong style='font-size: 14px;'>" +
                            data['userdata'][i].Status + "</label>");
                    }
                    if (status === "Inactive") {
                        $('#infostatus').html(
                            "<label class='badge badge-danger' strong style='font-size: 14px;'>" + data[
                                'userdata'][i].Status + "</label>");
                    }
                    var purchaser = data['userdata'][i].IsPurchaser;
                    if (purchaser == 0) {
                        $('#purchaserInfoLbl').text("No");
                    }
                    if (purchaser == 1) {
                        $('#purchaserInfoLbl').text("Yes");
                    }
                }
            });
        }
    </script>
@endsection