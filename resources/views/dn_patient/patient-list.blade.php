    @extends('layout.app1')
    @section('content')
        @can('Patient-View')
            <div class="app-content content">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-app-design">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <!-- Left: Title & Refresh Icon -->
                                    <div class="d-flex align-items-center">
                                        <h4 class="font-weight-bolder m-0 align-items-center">
                                            Patients
                                            <i data-feather="refresh-cw" class="text-info" onclick="patientsTableRefresh()"
                                                style="width: 18px; height: 18px; cursor: pointer;"></i>
                                        </h4>
                                    </div>
                                    <!-- Right: Add Button (Auto-adjusts spacing) -->
                                    <button type="button" class="btn btn-gradient-info btn-sm patientAddButton">
                                        <i data-feather="plus"></i>
                                        <span class="d-none d-md-inline">Add</span>
                                        <span class="d-inline d-md-none">Add</span> <!-- mobile view-->
                                    </button>
                                </div>
                                <hr class="m-1">
                                <div class="d-flex flex-column flex-md-row align-items-md-center mt-1">
                                    <!-- Stats Cards - Scrollable on mobile -->
                                    <div class="d-flex flex-grow-1 pb-1 stats-container">
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-success mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="users" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <span class="font-weight-bolder mb-0">{{ $activepatients }}</span>
                                                    <p class="card-text font-small-3 mb-0">Active Patients</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Inactive Patients -->
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-secondary mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="users" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <span class="font-weight-bolder mb-0">{{ $inactivepatients }}</span>
                                                    <p class="card-text font-small-3 mb-0">Inactive Patients</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- N/A Card -->
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-danger mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="credit-card" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <h6 class="font-weight-bolder mb-0">{{ $nocards }}</h6>
                                                    <p class="card-text font-small-3 mb-0">N/A Card</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Active Card -->
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-secondary mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="credit-card" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <h6 class="font-weight-bolder mb-0">{{ $activecards }}</h6>
                                                    <p class="card-text font-small-3 mb-0">Active Card</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-secondary mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="credit-card" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <h6 class="font-weight-bolder mb-0">{{ $draftcards }}</h6>
                                                    <p class="card-text font-small-3 mb-0">Draft Card</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Void Card -->
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-warning mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="credit-card" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <h6 class="font-weight-bolder mb-0">{{ $voidcards }}</h6>
                                                    <p class="card-text font-small-3 mb-0">Void card</p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Expired Card -->
                                        <div class="stat-item">
                                            <div class="media">
                                                <div class="avatar bg-light-danger mr-1">
                                                    <div class="avatar-content">
                                                        <i data-feather="credit-card" class="avatar-icon"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body my-auto mr-1">
                                                    <h6 class="font-weight-bolder mb-0">{{ $expiredcards }}</h6>
                                                    <p class="card-text font-small-3 mb-0">Expired card</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr class="m-0">
                                <div class="table-responsive">
                                    <table id="ptTable"
                                        class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Patient ID</th>
                                                <th>DRN</th>
                                                <th>Phone No.</th>
                                                <th>Full Name</th>
                                                <th>Gender</th>
                                                <th>Age</th>
                                                <th>Payment Info</th>
                                                <th>Reg Date</th>
                                                <th>Card Status</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
            <!-- start of patient form modal  -->
            <div class="modal fade" id="patientFormModal" tabindex="-1" role="dialog" aria-labelledby="patientFormTitle"
                data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientFormTitle">Add Patient</h5>
                            <div class="row">
                                <div style="text-align: right; margin-right: 10px" id="patientStatus">
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <form id="Register" name="Register" enctype="multipart/form-data" method="POST">
                                {{ csrf_field() }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <fieldset class="fset">
                                            <legend>
                                                Basic Information
                                            </legend>
                                            <div class="form-row">
                                                <div class="form-group col-3">
                                                    <div class="custom-control custom-checkbox custom-control-inline">
                                                        <input name="is_employee" id="is_employee" type="checkbox"
                                                            class="custom-control-input" value="1"
                                                            onclick="toggleComponent('#search_box')">
                                                        <label for="is_employee" class="custom-control-label">Is an
                                                            Employee</label>
                                                    </div>
                                                    <input type="hidden" class="form-control" name="ptID"
                                                        id="ptID" readonly />
                                                </div>
                                                <div class="form-group col-5" id="search_box" style="display: none;">
                                                    <div class="form-row">
                                                        <div class="form-group col">
                                                            <label for="search_employee">Search Employee <span
                                                                    class="text-danger">*</span></label>
                                                            <input id="search_employee" name="search_employee"
                                                                placeholder="Enter Employee Name, phone number"
                                                                type="text" class="form-control form-control-sm"
                                                                required="required">
                                                            <small class="text-danger" id="employee-error"></small>
                                                        </div>
                                                        <div class="form-group col-2">
                                                            <label for="search">&nbsp;&nbsp;&nbsp;</label>
                                                            <button type="submit" name="search" id="search"
                                                                class="btn btn-info btn-sm">Search</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col-2">
                                                    <label for="title">Title <span class="text-danger">*</span></label>
                                                    <select id="title" name="title"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.title') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="title-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="first_name">First Name <span
                                                            class="text-danger">*</span></label>
                                                    <input id="first_name" name="first_name"
                                                        placeholder="Enter First Name" type="text"
                                                        class="form-control pt-text-field" required="required"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="first_name-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="middle_name">Middle Name <span
                                                            class="text-danger">*</span></label>
                                                    <input id="middle_name" name="middle_name"
                                                        placeholder="Enter Middle Name" type="text"
                                                        class="form-control pt-text-field" required="required"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="middle_name-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="last_name">Last Name <span
                                                            class="text-danger">*</span></label>
                                                    <input id="last_name" name="last_name" placeholder="Enter Last Name"
                                                        type="text" class="form-control pt-text-field"
                                                        required="required" onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="last_name-error"></small>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col-2">
                                                    <label for="gender">Gender <span
                                                            class="text-danger">*</span></label>
                                                    <select id="gender" name="gender"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.gender') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="gender-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="birth_date">Date of Birth (DoB)<span
                                                            class="text-danger">*</span></label>
                                                    <input id="birth_date" name="birth_date"
                                                        placeholder="Enter Birth Date" type="date"
                                                        class="form-control pt-text-field" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="birth_date-error"></small>
                                                </div>
                                                <div class="form-group col-2">
                                                    <label for="age">Age <span class="text-danger">*</span></label>
                                                    <input id="age" name="age" placeholder="Enter Age"
                                                        type="number" class="form-control pt-text-field"
                                                        required="required" onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label" id="age-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="nationality">Nationality <span
                                                            class="text-danger">*</span></label>
                                                    <select id="nationality" name="nationality"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach ($countries as $item)
                                                            <option value="{{ $item->id }}"
                                                                @if ($key == 1) selected @endif>
                                                                {{ $item->Name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label"
                                                        id="nationality-error"></small>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col-2">
                                                    <label for="blood_type">Blood Type <span
                                                            class="text-danger">*</span></label>
                                                    <select id="blood_type" name="blood_type"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.blood_type') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label"
                                                        id="blood_type-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="reg_date">Registration Date <span
                                                            class="text-danger">*</span></label>
                                                    <input id="reg_date" name="reg_date"
                                                        placeholder="Enter Registration Date" type="date"
                                                        max="{{ date('Y-m-d') }}" class="form-control pt-text-field"
                                                        required="required" onchange="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label" id="reg_date-error"></small>
                                                </div>
                                                <div class="form-group col-2">
                                                    <label for="status">Status <span
                                                            class="text-danger">*</span></label>
                                                    <select id="status" name="status"
                                                        class="custom-select pt-select-box" required="required">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.status') as $key => $value)
                                                            <option value="{{ $key }}"
                                                                @if ($key == 1) selected @endif>
                                                                {{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="status-error"></small>
                                                </div>
                                                <div class="form-group col-4">
                                                    <label for="drn_no">DNR <span class="text-danger">*</span></label>
                                                    <input id="drn_no" name="drn_no" placeholder="Enter DNR No."
                                                        type="text" class="form-control pt-text-field"
                                                        required="required" onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label" id="drn_no-error"></small>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="fset">
                                            <legend>Address Information</legend>
                                            <div class="form-group row">
                                                <div class="form-group col">
                                                    <label for="primary_phone_number">Primary Phone Number <span
                                                            class="text-danger">*</span></label>
                                                    {{-- <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">+251</div>
                                                </div> --}}
                                                    <input id="primary_phone_number" name="primary_phone_number"
                                                        placeholder="Enter Primary Phone No. E.g. +251 .." type="text"
                                                        class="form-control pt-text-field" required="required"
                                                        onkeypress="removeTextfieldValidation(this)" maxlength="16"
                                                        minlength="11" onkeydown="limit(this, 16)"
                                                        onkeyup="limit(this, 16)">
                                                    <small class="text-danger pt-error-label"
                                                        id="primary_phone_number-error"></small>
                                                    {{-- </div> --}}
                                                </div>
                                                <div class="form-group col">
                                                    <label for="secondary_phone_number">Secondary/Family Phone
                                                        Number</label>
                                                    {{-- <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">+251</div>
                                                </div> --}}
                                                    <input id="secondary_phone_number" name="secondary_phone_number"
                                                        placeholder="Enter Secondary Phone No. E.g. +251.." type="text"
                                                        class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)"
                                                        onkeydown="limit(this, 16)" onkeyup="limit(this, 16)">
                                                    <small class="text-danger pt-error-label"
                                                        id="secondary_phone_number-error"></small>
                                                    {{-- </div> --}}
                                                </div>
                                                <div class="form-group col">
                                                    <label for="email">Email</label>
                                                    {{-- <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">@</div>
                                                </div> --}}
                                                    <input id="email" name="email" placeholder="Enter Email"
                                                        type="email" class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label" id="email-error"></small>
                                                    {{-- </div> --}}
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col">
                                                    <label for="country">Country <span
                                                            class="text-danger">*</span></label>
                                                    <select id="country" name="country"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach ($countries as $item)
                                                            <option value="{{ $item->id }}"
                                                                @if ($key == config('dn_constants.patient_default_country')) selected @endif>
                                                                {{ $item->Name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="country-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="region">Region/City <span
                                                            class="text-danger">*</span></label>
                                                    <select id="region" name="region"
                                                        class="select2 custom-select pt-select-box" required="required"
                                                        onchange="fetchSubcities(this.value, '', setSelected)">
                                                        <option value="">- Select</option>
                                                        @foreach ($cities as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->city_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="region-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="zone">Zone/Subcity <span
                                                            class="text-danger">*</span></label>
                                                    <select id="zone" name="zone"
                                                        class="select2 custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="zone-error"></small>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col">
                                                    <label for="kebelle">Kebelle</label>
                                                    <input id="kebelle" name="kebelle" placeholder="Enter Kebelle"
                                                        type="text" class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label" id="kebelle-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="house_number">House Number</label>
                                                    <input id="house_number" name="house_number"
                                                        placeholder="Enter House Number" type="text"
                                                        class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="house_number-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="street_address">Street Address</label>
                                                    <textarea id="street_address" name="street_address" cols="40" rows="1"
                                                        placeholder="Enter Street Address" class="form-control pt-text-field" aria-describedby="street_addressHelpBlock"
                                                        onkeypress="removeTextfieldValidation(this)"></textarea>
                                                    <small class="text-danger pt-error-label"
                                                        id="street_address-error"></small>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="col-md-6">
                                        <fieldset class="fset">
                                            <legend>Emergency Contact Information</legend>
                                            <div class="form-group row">
                                                <div class="form-group col">
                                                    <label for="emergency_full_name">Full Name</label>
                                                    <input id="emergency_full_name" name="emergency_full_name"
                                                        placeholder="Enter Full Name " type="text"
                                                        class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)">
                                                    <small class="text-danger pt-error-label"
                                                        id="emergency_full_name-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="emergency_phone_no">Phone Number</label>
                                                    {{-- <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">+251</div>
                                                </div> --}}
                                                    <input id="emergency_phone_no" name="emergency_phone_no"
                                                        placeholder="Enter Phone No. E.g. +251.." type="text"
                                                        class="form-control pt-text-field"
                                                        onkeypress="removeTextfieldValidation(this)"
                                                        onkeydown="limit(this, 16)" onkeyup="limit(this, 16)">
                                                    <small class="text-danger pt-error-label"
                                                        id="emergency_phone_no-error"></small>
                                                    {{-- </div> --}}
                                                </div>
                                                <div class="form-group col">
                                                    <label for="emergency_street_address">Street Address</label>
                                                    <textarea id="emergency_street_address" name="emergency_street_address" cols="40" rows="1"
                                                        placeholder="Enter Street Address" class="form-control pt-text-field" id="emergency_street_address"
                                                        onkeypress="removeTextfieldValidation(this)"></textarea>
                                                    <small class="text-danger pt-error-label"
                                                        id="emergency_street_address-error"></small>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="fset">
                                            <legend>Other Information</legend>
                                            <div class="form-group row">
                                                <div class="form-group col">
                                                    <label for="occupation">Occupation <span
                                                            class="text-danger">*</span></label>
                                                    <select id="occupation" name="occupation"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.occupation') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label"
                                                        id="occupation-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="marital_status">Marital Status <span
                                                            class="text-danger">*</span></label>
                                                    <select id="marital_status" name="marital_status"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.marital_status') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label"
                                                        id="marital_status-error"></small>
                                                </div>
                                                <div class="form-group col">
                                                    <label for="religion">Religion</label>
                                                    <select id="religion" name="religion"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.religion') as $key => $value)
                                                            <option value="{{ $key }}">{{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="religion-error"></small>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="form-group col-4">
                                                    <label for="language">Primary Language <span
                                                            class="text-danger">*</span></label>
                                                    <select id="language" name="language"
                                                        class="custom-select pt-select-box" required="required"
                                                        onchange="removeTextfieldValidation(this)">
                                                        <option value="">- Select</option>
                                                        @foreach (config('dn_options.language') as $key => $value)
                                                            <option value="{{ $key }}"
                                                                @if ($key == config('dn_constants.patient_default_language')) selected @endif>
                                                                {{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label" id="language-error"></small>
                                                </div>
                                                <div class="form-group col-8">
                                                    <label for="other_languages">Additional Languages </label>
                                                    <select id="other_languages" name="other_languages[]"
                                                        class="custom-select pt-select-box"
                                                        onchange="removeTextfieldValidation(this)" multiple>
                                                        @foreach (config('dn_options.language') as $key => $value)
                                                            <option value="{{ $key }}">
                                                                {{ $value }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-danger pt-error-label"
                                                        id="other_languages-error"></small>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="fset">
                                            <legend>File Uploads</legend>
                                            <div class="form-group row">
                                                <div class="col">
                                                    <label for="photo">Photo</label>
                                                    <input type="hidden" name="photo_temp" id="photo_temp"
                                                        class="pt-text-field">
                                                    <div class="row">
                                                        <div class="col">
                                                            <input id="photo" name="photo" type="file"
                                                                class="form-control">
                                                            <small class="text-danger pt-error-label"
                                                                id="photo-error"></small>
                                                        </div>
                                                        <div class="col-4">
                                                            <input type="hidden" name="webcam_image" id="webcam_image">
                                                            <button type="button" id="camera" name="camera"
                                                                class="btn btn-secondary" onclick="startWebcam();"
                                                                data-toggle="modal" data-target="#photoCaptureModal">
                                                                <i class="fa fa-camera"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <label for="id_scan">Identification Document</label>
                                                    <input type="hidden" name="id_scan_temp" id="id_scan_temp"
                                                        class="pt-text-field">
                                                    <input id="id_scan" name="id_scan" type="file"
                                                        class="form-control">
                                                    <small class="text-danger pt-error-label" id="id_scan-error"></small>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col">
                                                    <div class="text-center" style="width: auto; position: relative;">
                                                        <button type="button" class="close" id="remove_photo"
                                                            style="position: absolute; right: 120px; top: 0px"
                                                            onclick="removeUploaded('#photo');">
                                                            <b>
                                                                <span class="text-danger">&times;</span>
                                                            </b>
                                                        </button>
                                                        <div style="width: 120px; height: 120px;">
                                                            <img src="https://placehold.co/120x120" id="photo_preview"
                                                                class="rounded-circle img-fluid img-thumbnail"
                                                                style="border: 5px solid #cd7f32; max-width: 100%; min-width: 100%; max-height: 100%; min-height: 100%;"
                                                                alt="..." style="display: inline-block;"
                                                                data-toggle="modal" href="#photoPreviewModal">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="text-center" style="width: auto; position: relative;">
                                                        <button type="button" class="close" id="remove_id_scan"
                                                            style="position: absolute; right: 100px; top: 0px;"
                                                            onclick="removeUploaded('#id_scan');">
                                                            <b>
                                                                <span class="text-danger">&times;</span>
                                                            </b>
                                                        </button>
                                                        <div style="width: 150px; height: 120px;">
                                                            <img src="https://placehold.co/150x120" id="id_scan_preview"
                                                                class="img-fluid img-thumbnail" alt="..."
                                                                style="max-width: 100%; min-width: 100%; max-height: 100%; min-height: 100%;"
                                                                data-toggle="modal" href="#photoPreviewModal" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            @can('Patient-Add')
                                <button id="savebutton" type="button" class="btn btn-info" onclick="patientSave();"><i
                                        id="savedicon" class="fa-sharp fa-solid fa-floppy-disk"></i>
                                    <span>Save</span></button>
                            @endcan
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- start info modal --}}
            <div class="modal fade" id="patientInfoModal" tabindex="-1" role="dialog"
                aria-labelledby="ptInfoModalTitle" aria-hidden="true" data-keyboard="false" data-backdrop="static">
                <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                    <div class="modal-content">
                        <!-- Fixed Modal Header -->
                        <div class="modal-header d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="modal-title mb-1" id="ptInfoModalTitle">Patient Information</h5>
                            </div>
                            <div class="d-flex align-items-center">
                                <div id="patientStatusLabel" class="pt-html-label mr-2"></div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="id" value="0">
                            <!-- Patient Info Card -->
                            <div class="card mb-3">
                                <div class="card-header d-flex justify-content-between align-items-center py-2">
                                    <small style="font-weight: bold;">Basic and Other Information</small>
                                    <div class="text-center mx-3 flex-grow-1">
                                        <!-- Put center data you want here -->
                                    </div>
                                    <b id="ptInfoAccordionToggle" class="text-primary cursor-pointer"
                                        onclick="$('.card-content').collapse('toggle')">- Collapse</b>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Left Column - Patient Photo & Basic Info -->
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 pr-lg-2 pr-md-2 pr-sm-0"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <div class="d-flex">
                                                    <div class="me-2">
                                                        <div class="image_with_badge_container position-relative">
                                                            <img src="https://placehold.co/120x120"
                                                                id="photo_preview_label"
                                                                class="rounded-circle img-fluid img-thumbnail"
                                                                style="border: 5px solid #cd7f32; max-width: 100%; min-width: 100%; max-height: 100%; min-height: 100%;"
                                                                alt="patient photo" data-toggle="modal"
                                                                href="#photoPreviewModal"
                                                                data-id="https://placehold.co/120x120">
                                                            <span
                                                                class="badge badge-pill badge-light badge-on-image pt-html-label"
                                                                id="status_label">Active</span>
                                                        </div>
                                                        <div class="text-center">
                                                            <b id="layalty_status_label"
                                                                style="color: #cd7f32; font-size: 0.7rem;"></b>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 pl-2">
                                                        <div class="d-flex flex-column">
                                                            <div><small>Patient ID: <span id="patient_id_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>DRN: <span id="drn_no_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>Name: <span id="full_name_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>Gender: <span id="gender_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>Age: <span id="age_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>DoB: <span id="birth_date_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                            <div><small>Blood Type: <span id="blood_type_label"
                                                                        style="font-weight: bold;"></span></small></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Middle Column - Additional Info -->
                                            <div class="col-xl-7 col-lg-12 pr-2"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <ul class="nav nav-tabs patient-info-tabs justify-content-center small"
                                                    id="patientInfoTabs" role="tablist" style="font-size: 0.875rem;">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="basics-tab" data-toggle="tab"
                                                            href="#basicsTab" role="tab" aria-controls="basicsTab"
                                                            aria-selected="true">Basic</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="payment-tab" data-toggle="tab"
                                                            href="#paymentTab" role="tab" aria-controls="paymentTab"
                                                            aria-selected="false">Benefiter/Insurance</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="family-tab" data-toggle="tab"
                                                            href="#familyTab" role="tab" aria-controls="familyTab"
                                                            aria-selected="false">Relatives Info</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <!-- Basic Information Tab -->
                                                    <div class="tab-pane active" id="basicsTab" role="tabpanel"
                                                        aria-labelledby="basics-tab">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div><small>Occupation: <span id="occupation_label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Marital Status: <span id="marital_status_label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Religion: <span id="religion_label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Payment Info: <span id="payment_info_label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Primary Language: <span id="language_label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Additional Languages: <span
                                                                            id="other_languages_label"
                                                                            style="font-weight: bold;">N/A</span></small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <div><small>Registered on: <span id="reg_date_label"
                                                                            class="pt-text-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Nationality: <span id="nationality_label"
                                                                            class="pt-text-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Phone: <span id="phone_no_label"
                                                                            class="pt-html-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Email: <span id="email_label"
                                                                            class="pt-text-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Full Address: <span id="full_address_label"
                                                                            class="pt-html-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Street Address: <span id="street_address_label"
                                                                            class="pt-html-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                                <div><small>Identification: <span
                                                                            id="id_scan_preview_label"
                                                                            class="pt-html-label"
                                                                            style="font-weight: bold;"></span></small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="alert alert-danger p-2">
                                                                    <div><small><b><u>Emergency Information:</u></b></small>
                                                                    </div>
                                                                    <div><small><b id="emergency_full_name_label"
                                                                                class="pt-text-label"></b></small></div>
                                                                    <div><small><b id="emergency_phone_no_label"
                                                                                class="pt-html-label"></b></small></div>
                                                                    <div><small><b id="emergency_street_address_label"
                                                                                class="pt-html-label"></b></small></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Benefiter/Insurance Tab -->
                                                    <div class="tab-pane" id="paymentTab" role="tabpanel"
                                                        aria-labelledby="payment-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped table-hover"
                                                                id="paymentInfoTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Type</th>
                                                                        <th>Company</th>
                                                                        <th>Name</th>
                                                                        <th>Status</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="paymentInfoTableBody"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <!-- Relatives Info Tab -->
                                                    <div class="tab-pane" id="familyTab" role="tabpanel"
                                                        aria-labelledby="family-tab">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped table-hover"
                                                                id="relativesTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Type</th>
                                                                        <th>Name</th>
                                                                        <th>Mobile</th>
                                                                        <th>Relation</th>
                                                                        <th>Status</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="ptRelativesTableBody"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Right Column - Actions -->
                                            <div class="col-xl-2 col-lg-12"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;height: 10rem">
                                                <h5 class="mb-2">Actions</h5>
                                                <div class="scroll scrdiv" style="height: 10rem; overflow-y: auto;">
                                                    <ul class="timeline" id="pt_minilog"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Bottom Tabs -->
                            <div class="nav-horizontal">
                                <ul class="nav nav-tabs justify-content-center" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="tabOne" data-toggle="tab" href="#tab1"
                                            role="tab" aria-selected="true">Cards</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabTwo" data-toggle="tab" href="#tab2"
                                            role="tab" aria-selected="false">Appointments</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabThree" data-toggle="tab" href="#tab3"
                                            role="tab" aria-selected="false">Medical Questionnaire</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabFour" data-toggle="tab" href="#tab4"
                                            role="tab" aria-selected="false">Treatments</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabFive" data-toggle="tab" href="#tab5"
                                            role="tab" aria-selected="false">Prescriptions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabSix" data-toggle="tab" href="#tab6"
                                            role="tab" aria-selected="false">Laboratory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabSeven" data-toggle="tab" href="#tab7"
                                            role="tab" aria-selected="false">Invoices</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabEight" data-toggle="tab" href="#tab8"
                                            role="tab" aria-selected="false">Files</a>
                                    </li>
                                </ul>
                                <div class="tab-content mt-2">
                                    <div class="tab-pane active" id="tab1" role="tabpanel"
                                        aria-labelledby="tabOne">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="hidden" id="num_of_cards">
                                                <div class="table-responsive">
                                                    <table
                                                        class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0"
                                                        id="ptCardTable">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2" style="vertical-align: middle;">#</th>
                                                                <th colspan="2" style="text-align: center;">Payment
                                                                    Order</th>
                                                                <th colspan="3" style="text-align: center;">Card</th>
                                                                <th colspan="4" style="text-align: center;">Status</th>
                                                                <th rowspan="2">Action</th>
                                                            </tr>
                                                            <tr style="text-align: center;">
                                                                <th>Ref#</th>
                                                                <th>Status</th>
                                                                <th>Type</th>
                                                                <th>Issued on</th>
                                                                <th>Expires</th>
                                                                <th>Card</th>
                                                                <th>Invoice #</th>
                                                                <th>Invoice Type</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="ptCardTableBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-md-4" id="ptCardPreview">
                                                <div class="card-preview-container border rounded p-2">
                                                    <!-- Preview area with auto height -->
                                                    <div class="position-relative w-100">
                                                        <object data="#" type="text/html" id="cardPreviewURL"
                                                            class="w-100" style="min-height: 300px; border: none;">
                                                            <div class="preview-unavailable d-flex flex-column justify-content-center align-items-center"
                                                                style="min-height: 200px;">
                                                                <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                                <p class="text-muted">Preview not available</p>
                                                            </div>
                                                        </object>
                                                        {{-- <button id="cardPrintBtn" class="btn btn-outline-secondary">
                                                        <i class="fas fa-print"></i>
                                                    </button> --}}
                                                    </div>
                                                    <!-- Button row -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="tabTwo">
                                        Appointments here</div>
                                    <div class="tab-pane" id="tab3" role="tabpanel" aria-labelledby="tabThree">
                                        Medical
                                        Questionnaires here</div>
                                    <div class="tab-pane" id="tab4" role="tabpanel" aria-labelledby="tabFour">
                                        Procedures and Treatments here</div>
                                    <div class="tab-pane" id="tab5" role="tabpanel" aria-labelledby="tabFive">
                                        Prescriptions here</div>
                                    <div class="tab-pane" id="tab6" role="tabpanel" aria-labelledby="tabSix">
                                        Laboratory
                                        here</div>
                                    <div class="tab-pane" id="tab7" role="tabpanel" aria-labelledby="tabSeven">
                                        Invoices
                                        here</div>
                                    <div class="tab-pane" id="tab8" role="tabpanel" aria-labelledby="tabEight">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover" id="filesTable">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>File Path</th>
                                                        <th>Description</th>
                                                        <th>Upload Date</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="filesTableBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="row w-100">
                                <div class="col-md-5">
                                    @can('Patient-Edit')
                                        <button type="button" id="patientEditButton" class="btn btn-info"><i
                                                class="fa-sharp fa-solid fa-pen mr-1"></i>Edit</button>
                                    @endcan
                                </div>
                                <div class="col-md-7 text-right">
                                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">
                                        <i class="fa-regular fa-xmark mr-1"></i>Close </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- capture photo --}}
            <div class="modal fade modal-right" id="photoCaptureModal" tabindex="-1" role="dialog"
                aria-labelledby="capturePhotoModal" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-sm modal-dialog-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="capturePhotoModal">Capture Photo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <div class="form-group row">
                                <div class="form-group col">
                                    <div class="text-center">
                                        <video onclick="snapshot(this);" width="100%" height="300" id="video"
                                            controls autoplay></video>
                                        <br>
                                        <button type="button" class="btn btn-info" onclick="snapshot();">Take
                                            Photo</button>
                                    </div>
                                    <div class="text-center">
                                        <canvas id="myCanvas" width="auto" height="300"
                                            class="img imb-thumbnail rounded" style="display: none"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closebutton" type="button" class="btn btn-danger" onclick="stopWebcam();"
                                data-dismiss="modal"><i class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end of capture photo modal  -->

            {{-- preview photo --}}
            <div class="modal fade modal-right" id="photoPreviewModal" tabindex="-1" role="dialog"
                aria-labelledby="PreviewPhotoModal" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="PreviewPhotoModal">Preview</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <div class="form-group row">
                                <div class="form-group col text-center"
                                    style="width: 800px; height: 500px; overflow: hidden;">
                                    <object data="#" id="preview_image" class="rounded-border"
                                        style="min-width: 100%; max-width: 100%; min-height: 100%; max-height: 100%;"></object>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col form-group">
                                    {{-- <button type="button" class="btn btn-info btn-sm">Print</button> --}}
                                    <img src="#" alt="" id="preview_imagess"
                                        class="img img-rounded img-fluid rounded-border"
                                        style="min-width: 100%; min-height: 100%; min-height: 100%; max-height: 100%;">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end of preview photo modal  -->
            <div class="modal modal-slide-in event-sidebar fade" id="ptCardFormModal" data-keyboard="false"
                data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                aria-hidden="true" style="overflow-y:scroll;">
                <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 25%;">
                    <div class="modal-content p-0">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pcardexampleModalScrollableTitle">Patient Card Info</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body flex-grow-1 pb-sm-0 scroll scrdiv">
                            <form id="patientCardForm" name="patientCardForm" method="POST">
                                @csrf
                                <input type="hidden" name="patientCardID" id="patientCardID" value="0"
                                    class="ptc-text-field">
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="card_type">Card Types <span class="text-danger">*</span></label>
                                        <select id="card_type" name="card_type" class="select2 custom-select"
                                            data-placeholder="Select Card Type"
                                            onchange="removeTextfieldValidation(this)">
                                            @foreach (config('dn_options.card_type') as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-danger ptc-error-label" id="card_type-error"></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="issued_on">Issued on Date <span class="text-danger">*</span></label>
                                        <input id="issued_on" name="issued_on"
                                            class="form-control flatpickr-basic flatpickr-input active ptc-text-field"
                                            placeholder="YYYY-MM-DD" required="required"
                                            onkeypress="removeTextfieldValidation(this)">
                                        <small class="text-danger ptc-error-label" id="issued_on-error"></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="card_remark">Remark</label>
                                        <textarea id="card_remark" name="card_remark" placeholder="Enter Remark" class="form-control ptc-text-field"
                                            onkeypress="removeTextfieldValidation(this)" rows="2"></textarea>
                                        <small class="text-danger ptc-error-label" id="card_remark-error"></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input name="not_payable" id="not_payable" type="checkbox"
                                                class="custom-control-input  ptc-check-box" value="1"
                                                required="required" checked="checked">
                                            <label for="not_payable" class="custom-control-label">Do not Send
                                                Invoice</label>
                                        </div>
                                        <small class="text-danger ptc-error-label" id="not_payable-error"></small>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button id="savePatientCard" type="button" class="btn btn-info"
                                onclick="patientCardSave();">
                                <span>Save</span>
                            </button>
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end of patient-card form modal  -->
            <div class="modal modal-slide-in event-sidebar fade" id="ptCardInfoModal" data-keyboard="false"
                data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 50%;">
                    <div class="modal-content p-0">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalScrollableTitle">Patient Card Info</h5>
                        </div>
                        <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scroll scrdiv">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group row">
                                        <!-- Left Column (unchanged) -->
                                        <div class="col-6">
                                            <div><small>Card Type: <span id="ptc_card_type_label"
                                                        style="font-weight: bold;"></span></small></div>
                                            <div><small>Issued on Date: <span id="ptc_issued_on_label"
                                                        style="font-weight: bold;"></span></small></div>
                                            <div><small>Expires on Date: <span id="ptc_expires_on_label"
                                                        style="font-weight: bold;"></span></small></div>
                                            <div><small>Status: <span id="ptc_card_status_label"
                                                        style="font-weight: bold;"></span></small></div>
                                            <div><small>Remark: <span id="ptc_card_remark_label"
                                                        style="font-weight: bold;"></span></small></div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input name="not_payable_info" id="not_payable_info" type="checkbox"
                                                    class="custom-control-input po-check-box" onclick="return false;">
                                                <label for="not_payable_info"
                                                    class="custom-control-label font-weight-bold">Do not Send
                                                    Invoice</label>
                                            </div>
                                        </div>
                                        <!-- Right Column (card removed) -->
                                        <div class="col-6" style="border-right: 1px solid rgba(34, 41, 47, 0.2);">
                                            <h6 class="mb-2">Action Log</h6>
                                            <div class="scroll scrdiv" style="height: 800px; overflow-y: auto;">
                                                <ul class="timeline" id="card_minilog">
                                                    <!-- Timeline items will go here -->
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-xl-12 col-lg-12">
                                <div class="row">
                                    <input type="hidden" class="ptc-text-field" name="ptCardID" id="ptCardID"
                                        value="0">
                                    <div class="col-xl-7 col-lg-12">
                                        <input type="hidden" name="hasinvoicestatus" id="hasinvoicestatus"
                                            value="0">
                                        @can('Patient-Card-Edit')
                                            <button type="button" id="ptCardEditButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                                <i class="fa-sharp fa-solid fa-pen"></i> Edit
                                            </button>
                                            <button type="button" id="ptCardBackToDraftButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons"
                                                style="display: none">
                                                <i class="fa-sharp fa-solid fa-note"></i> Back to Draft
                                            </button>
                                        @endcan
                                        @can('Patient-Card-Void')
                                            <button type="button" id="ptCardVoidButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons"
                                                style="display: none">
                                                <i class="fa-sharp fa-solid fa-trash"></i> Void
                                            </button>
                                            <button type="button" id="ptCardUndoVoidButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons"
                                                style="display: none">
                                                <i class="fa-sharp fa-solid fa-undo"></i> Undo Void
                                            </button>
                                        @endcan
                                    </div>
                                    <div class="col-xl-5 col-lg-12" style="text-align:right;">
                                        @can('Patient-Card-Confirm')
                                            <button type="button" id="ptCardConfirmButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons"
                                                style="display: none">
                                                <i class="fa-sharp fa-solid fa-check"></i> Confirm
                                            </button>
                                        @endcan
                                        @can('Payment-Order-Add')
                                            <button type="button" id="ptCardInvoiceButton"
                                                class="btn btn-info waves-effect waves-float waves-light btn-sm ptcActionButtons"
                                                style="display: none">
                                                <i class="fa-sharp fa-solid fa-usd"></i> Initiate Payment Order
                                            </button>
                                        @endcan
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
            {{-- payment info form modal --}}
            <div class="modal fade modal-right" id="paymentInfoFormModal" tabindex="-1" role="dialog"
                aria-labelledby="paymentInfoFormModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentInfoFormModalTitle">Payment Information</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <form id="sponsorInfoForm">
                                                <div class="form-row">
                                                    <div class="form-group col" id="add_benefiter">
                                                        <div class="form-group row">
                                                            <div class="form-group col">
                                                                <label for="sponsor_type">Sponsor Type</label>
                                                                <select id="sponsor_type" name="sponsor_type"
                                                                    class="custom-select spon-select-box"
                                                                    required="required">
                                                                    <option value="" hidden>- Select</option>
                                                                    @foreach (config('dn_options.sponsor_type') as $key => $value)
                                                                        <option value="{{ $key }}">
                                                                            {{ $value }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="sponsor_company">Sponsor Company</label>
                                                                <select id="sponsor_company" name="sponsor_company"
                                                                    class="custom-select select2 spon-select-box"
                                                                    required="required">
                                                                    <option value="" hidden>- First, Select sponsor
                                                                        type
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col">
                                                        <div class="form-group row">
                                                            <div class="form-group col">
                                                                <label for="sponsored_customer">Search
                                                                    Patient</label>
                                                                <select id="sponsored_customer"
                                                                    name="sponsored_customer"
                                                                    class="custom-select select2 spon-select-box"
                                                                    required="required">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-3">
                                                                <label style="color: white">Manage Sponsored</label>
                                                                <button type="button" name="sponsorMiniInfoButton"
                                                                    id="sponsorMiniInfoButton" class="btn btn-info">
                                                                    <i class="fa fa-circle-info"></i>
                                                                </button>
                                                                <button type="button" name="sponsorAddButton"
                                                                    id="sponsorAddButton"
                                                                    class="btn btn-primary">Add</button>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <div class="col">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>#</th>
                                                                            <th>Type</th>
                                                                            <th>Company</th>
                                                                            <th>Name</th>
                                                                            <th>Mobile</th>
                                                                            <th>Status</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="selected_sponsors"></tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="savePaymentInfoButton" type="button" class="btn btn-info"
                                onclick="sponsorInfoSave();">
                                <span>Save</span>
                            </button>
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">
                                <i class="fa-regular fa-xmark"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- payment sponsor info modal --}}
            <div class="modal fade modal-right" id="sponsorInfoModal" tabindex="-1" role="dialog"
                aria-labelledby="sponsorInfoModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="sponsorInfoModalTitle">Sponsor Info</h5>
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
                                                    <div>
                                                        <p>
                                                            Sponsor Type <br>
                                                            <b id="spon_sponsor_type_label" class="spon-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Company Name <br>
                                                            <b id="spon_company_name_label" class="spon-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Customer/Employee Name<br>
                                                            <b id="spon_customer_name_label"
                                                                class="spon-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Mobile No.<br>
                                                            <b id="spon_mobile_no_label" class="spon-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            <b id="spon_status_label" class="spon-html-label"></b>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col"
                                                    style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Action</h6>
                                                        </div>
                                                        <div class="card-body scroll scrdiv">
                                                            <ul class="timeline" id="sponsor_minilog"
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
                                    <input type="hidden" class="spon-text-field" name="ptSponsorID"
                                        id="ptSponsorID" value="0">
                                    <div class="col-xl-6 col-lg-12">
                                        <button type="button" id="sponsorVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm">
                                            <i class="fa-sharp fa-solid fa-trash"></i> Void
                                        </button>
                                    </div>
                                    {{-- <div class="col-xl-1 col-lg-12">
                                </div> --}}
                                    <div class="col-xl-6 col-lg-12" style="text-align:right;">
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
            {{-- relatives info form modal --}}
            <div class="modal fade modal-right" id="relativesInfoFormModal" tabindex="-1" role="dialog"
                aria-labelledby="relativesInfoFormModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="relativesInfoFormModalTitle">Manage Relatives Information</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <form id="relativeInfoForm" method="POST">
                                                <div class="form-row">
                                                    <div class="form-group col">
                                                        <label>
                                                            If you have Relatives (Customers or Employees) here? *
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="form-group row" id="add_relative">
                                                    <div class="col">
                                                        <div class="row">
                                                            <div class="form-group col-6">
                                                                <label for="search_relative">Search Relatives <span
                                                                        class="text-danger">*</span></label>
                                                                <select class="custom-select select2 rel-select-box"
                                                                    name="search_relative" id="search_relative">
                                                                    @foreach ($result as $item)
                                                                        <option value="{{ implode('-', $item) }}">
                                                                            {{ $item['name'] }}
                                                                            ({{ config('dn_options.relative_type.' . $item['type']) }})
                                                                            -
                                                                            {{ $item['mobile'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="relative_relation">Relation <span
                                                                        class="text-danger">*</span></label>
                                                                <select class="custom-select rel-select-box"
                                                                    name="relative_relation" id="relative_relation">
                                                                    <option value="">- Select</option>
                                                                    @foreach (config('dn_options.relative_relation') as $key => $value)
                                                                        <option value="{{ $key }}">
                                                                            {{ $value }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group col">
                                                                <label style="color: white">Manage Relative</label>
                                                                <button type="button" class="btn btn-primary"
                                                                    id="relativesAddButton">
                                                                    Add
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>#</th>
                                                                            <th>Type</th>
                                                                            <th>Name</th>
                                                                            <th>Mobile</th>
                                                                            <th>Relation</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="selected_relatives"></tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="saveRelativeInfo" type="button" class="btn btn-info"
                                onclick="relativeInfoSave();">
                                <span>Save</span>
                            </button>
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">
                                <i class="fa-regular fa-xmark"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- relatives info modal --}}
            <div class="modal fade modal-right" id="relativesInfoModal" tabindex="-1" role="dialog"
                aria-labelledby="relativesInfoModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="relativesInfoModalTitle">Relative Info</h5>
                            <div class="row">
                                <div style="text-align: right; margin-right: 10px" id="#">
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
                                                    <div>
                                                        <p>
                                                            Relative Type <br>
                                                            <b id="rel_type_label" class="rel-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Full Name <br>
                                                            <b id="rel_name_label" class="rel-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Mobile No.<br>
                                                            <b id="rel_mobile_no_label" class="rel-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Relation<br>
                                                            <b id="rel_relation_label" class="rel-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            <b id="relStatusLabel" class="rel-text-label"></b>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col"
                                                    style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Action</h6>
                                                        </div>
                                                        <div class="card-body scroll scrdiv">
                                                            <ul class="timeline" id="relative_minilog"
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
                                    <input type="hidden" class="rel-text-field" name="ptRelativeID"
                                        id="ptRelativeID" value="0">
                                    <div class="col-xl-6 col-lg-12">
                                        <button type="button" id="relativesVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm">
                                            <i class="fa-sharp fa-solid fa-trash"></i> Void
                                        </button>
                                    </div>
                                    {{-- <div class="col-xl-1 col-lg-12">
                                </div> --}}
                                    <div class="col-xl-6 col-lg-12" style="text-align:right;">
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



            <!-- end of form modal  -->

            {{-- file form modal --}}
            <div class="modal fade modal-right" id="fileFormModal" tabindex="-1" role="dialog"
                aria-labelledby="fileFormModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fileFormModalTitle">File</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body scroll scrdiv">
                            <form id="fileForm" name="fileForm" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="patientFileID" id="patientFileID" value="0"
                                    class="fl-text-field">
                                <input type="hidden" name="file_attachment_temp" id="file_attachment_temp"
                                    value="" class="fl-text-field">
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="file_attachment">File <span class="text-danger">*</span></label>
                                        <input type="file" id="file_attachment" name="file_attachment"
                                            class="form-control fl-text-field" required="required">
                                        <small class="text-danger fl-error-label" id="file_attachment-error"></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <b id="file_attachment_text"></b>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="file_description">Description</label>
                                        <textarea id="file_description" name="file_description" placeholder="Enter file description"
                                            class="form-control fl-text-field" onkeypress="removeTextfieldValidation(this)" rows="2"></textarea>
                                        <small class="text-danger fl-error-label" id="file_description-error"></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="form-group col">
                                        <label for="upload_date">Upload Date <span class="text-danger">*</span></label>
                                        <input type="date" value="{{ date('Y-m-d') }}" id="upload_date"
                                            name="upload_date" class="form-control fl-text-field" required="required"
                                            onchange="removeTextfieldValidation(this)" readonly>
                                        <small class="text-danger fl-error-label" id="upload_date-error"></small>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button id="fileSaveButton" type="button" class="btn btn-info" onclick="fileSave();">
                                <span>Save</span>
                            </button>
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end of form modal  -->

            {{-- patient file info modal --}}
            <div class="modal fade modal-right" id="fileInfoModal" tabindex="-1" role="dialog"
                aria-labelledby="fileInfoModalTitle" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-right modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fileInfoModalTitle">File Info</h5>
                            <div class="row">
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
                                                <div class="col-6">
                                                    <div>
                                                        <p>
                                                            File Name <br>
                                                            <b id="fl_file_path_label" class="fl-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Description <br>
                                                            <b id="fl_file_description_label" class="fl-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Upload Date <br>
                                                            <b id="fl_upload_date_label" class="fl-text-label"></b>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p>
                                                            Status <br>
                                                            <span id="fl_file_status_label"
                                                                class="fl-html-label"></span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-6"
                                                    style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Action</h6>
                                                        </div>
                                                        <div class="card-body scroll scrdiv">
                                                            <ul class="timeline" id="file_minilog"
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
                                    <input type="hidden" name="fileID" id="fileID" value="0"
                                        class="fl-text-field">
                                    <div class="col-xl-9 col-lg-12">
                                        <button type="button" id="fileEditButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm flActionButtons"
                                            style="display: none;">
                                            <i class="fa-sharp fa-solid fa-pen"></i> Edit
                                        </button>
                                        <button type="button" id="fileVerifyButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm flActionButtons"
                                            style="display: none;">
                                            <i class="fa-sharp fa-solid fa-check"></i> Verify
                                        </button>
                                        <button type="button" id="fileBackToDraftButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm flActionButtons"
                                            style="display: none;">
                                            <i class="fa-sharp fa-solid fa-note"></i> Back to Draft
                                        </button>
                                        <button type="button" id="fileVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm flActionButtons"
                                            style="display: none;">
                                            <i class="fa-sharp fa-solid fa-trash"></i> Void
                                        </button>
                                        <button type="button" id="fileUndoVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light btn-sm flActionButtons"
                                            style="display: none;">
                                            <i class="fa-sharp fa-solid fa-restore"></i> Undo Void
                                        </button>
                                    </div>
                                    <div class="col-xl-3 col-lg-12" style="text-align:right;">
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
            <!-- Preview Modal -->
            <div class="modal fade modal-right" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-right">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="previewModalLabel">Preview</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div style="width: 800px; height: 500px; overflow: hidden;">
                                <!-- Content will be dynamically inserted here -->
                                <img id="imagePreview" src="" alt="Image Preview"
                                    style="display: none; min-width: 100%; max-width: 100%; min-height: 100%; max-height: 100%;"
                                    class="img-fluid rounded-border">
                                <div>
                                    <object id="pdfPreview" data="" type="application/pdf" width="100%"
                                        height="500px" style="display: none;" class="rounded-border">
                                        <p>Your browser does not support PDFs. <a href="#"
                                                id="pdfDownloadLink">Download
                                                the PDF instead.</a></p>
                                    </object>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap Confirmation Modal -->
            <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="confirmationModalLabel" aria-hidden="true" data-backdrop="static">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>
                                Are you sure you want to proceed?
                            </p>
                            <div class="form-group" id="reason_box" style="display: none;">
                                <textarea name="confirm_reason" id="confirm_reason" class="form-control" placeholder="Enter Reason"></textarea>
                                <small id="confirm_reason-error" class="text-danger"></small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" id="cancelButton"
                                data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal modal-slide-in event-sidebar fade" id="paymentinformationmodal" data-keyboard="false"
                data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
                    <div class="modal-content p-0">
                        <div class="modal-header">
                            <small id="paymentOrderInfoModalTitle" style="font-weight: bold;">Payment Order
                                Information</small>
                            <div class="row">
                                <div id="po_order_id_label-top" class="po-html-label"></div>
                                &nbsp;
                                <div style="text-align: right; margin-right: 10px" id="po_order_status_label"
                                    class="po-html-label">
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scroll scrdiv">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <!-- Left: Title -->
                                    <small style="font-weight: bold;">Basic and Other Information</small>
                                    <!-- Center: Tabs -->
                                    <div class="flex-grow-1 text-center mx-3">
                                        <!-- if some thing is av we add to this section -->
                                    </div>
                                    <!-- Right: Collapse Toggle as <b> tag -->
                                    <div>
                                        <b id="ptInfoAccordionToggle" class="text-primary cursor-pointer"
                                            onclick="$('.card-content').collapse('toggle')">
                                            - Collapse
                                        </b>
                                    </div>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-xl-3 col-lg-12"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <div style="width: 100%;">
                                                    <div><small><u>Payment Order Info</u></small></div>
                                                    <div><small>Payment Order No: <span id="po_order_id_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Payment Order Date: <span id="po_order_date_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Invoice Type: <span id="po_order_invoice_type_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Invoice Status: <span id="po_order_invoice_status_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Remark: <span id="po_remark_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div class="demo-inline-spacing">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input"
                                                                onclick="return false;" id="infoholdthispayment"
                                                                name="info_hold_this_payment" value="1"
                                                                data-info-payment-id="">
                                                            <label class="custom-control-label"
                                                                for="infoholdthispayment">Hold this payment</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-12"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <div style="width: 100%;">
                                                    <div><small style="font-size: 12px; font-weight: bold;"><u>Patient
                                                                Info</u></small></div>
                                                    <div><small>Patient ID: <span id="po_patient_id_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Patient Name: <span id="po_patient_name_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Gender: <span id="po_gender_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Phone No: <span id="po_phone_no_label"
                                                                style="font-weight: bold;"></span></small></div>



                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-12"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <div style="width: 100%;">
                                                    <div><small
                                                            style="font-size: 14px; font-weight: bold; text-decoration: underline;">Invoice
                                                            to Info</small></div>
                                                    <div><small>Customer ID: <span id="po_customer_code_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>Customer Name: <span id="po_customer_name_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                    <div><small>TIN No: <span id="po_tin_no_label"
                                                                style="font-weight: bold;"></span></small></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-12"
                                                style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h6 class="card-title">Action</h6>
                                                    </div>
                                                    <div class="card-body scroll scrdiv">
                                                        <ul class="timeline" id="po_minilog" style="height:10rem;">
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divider divider-info">
                                <div class="divider-text">Service List</div>
                            </div>
                            <div class="row">
                                <div class="col" style="width:98%; margin-left:1%;">
                                    <div class="table-responsive scroll scrdiv">
                                        <table class="display table-bordered table-hover table-striped dt-responsive mb-0"
                                            id="poItems">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Category</th>
                                                    <th>Service</th>
                                                    <th>Code</th>
                                                    <th>Qty.</th>
                                                    <th>Unit Price</th>
                                                    <th>Discount (%)</th>
                                                    <th>Total Price</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                        <div class="row mt-1">
                                            <div class="col-xl-5 col-lg-12">
                                            </div>
                                            <div class="col-xl-4 col-lg-12">
                                                <div class="row match-height" id="splitrowinfo"
                                                    style="display: none;">
                                                    <!-- Cash Invoice -->
                                                    <div class="col-md-6 col-12">
                                                        <div class="card split-card cash">
                                                            <div class="card-body">
                                                                <h6 class="text-success "><i
                                                                        class="fas fa-money-bill-wave mr-1"></i>
                                                                    Cash Invoice <span id="cashdata"></span></h6>
                                                                <div class="total-display">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center mb-2">
                                                                        <span class="font-weight-bold">Sub
                                                                            Total</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocashsubtotalLbl">0.00</span></span>
                                                                    </div>
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center mb-2">
                                                                        <span class="font-weight-bold">Tax
                                                                            (0%)</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocashtaxLbl">0.00</span></span>
                                                                    </div>
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                                        <span class="font-weight-bold">Grand
                                                                            Total</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocashgrandtotalLbl">0.00</span></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Credit Invoice -->
                                                    <div class="col-md-6 col-12">
                                                        <div class="card split-card credit">
                                                            <div class="card-body">
                                                                <h6 class="text-warning"><i
                                                                        class="fas fa-credit-card mr-1"></i>
                                                                    Credit
                                                                    Invoice <span id="creditdata"></span></h6>
                                                                <div class="total-display">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center mb-2">
                                                                        <span class="font-weight-bold">Sub
                                                                            Total</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocreditsubtotalLbl">0.00</span></span>
                                                                    </div>
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center mb-2">
                                                                        <span class="font-weight-bold">Tax
                                                                            (0%)</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocredittaxLbl">0.00</span></span>
                                                                    </div>
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                                        <span class="font-weight-bold">Grand
                                                                            Total</span>
                                                                        <span class="amount-display"><span
                                                                                id="infocreditgrandtotalLbl">0.00</span></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-12">
                                                <table style="width: 100%;" class="table rtable">
                                                    <tbody>
                                                        <!-- Summary Rows -->
                                                        <tr class="summary-row">
                                                            <td colspan="6"
                                                                style="font-size: 16px; text-align: right;"
                                                                class="summary-label">
                                                                <span class="summary-label-text">Sub Total</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text d-block"
                                                                    id="po-sub-total-label"></span>
                                                            </td>
                                                        </tr>
                                                        <tr class="summary-row" style="display: none"
                                                            id="taxLabelBox">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Tax (0%)</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-tax-label"></span>
                                                            </td>
                                                        </tr>
                                                        <tr class="summary-row" style="display: none"
                                                            id="grandTotalLabelBox">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Grand Total</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-grand-total-label"></span>
                                                            </td>
                                                        </tr>

                                                        <tr class="summary-row" id="withholdLabelBox"
                                                            style="display: none">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Withhold (2%)</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-withhold-label"></span>
                                                            </td>
                                                        </tr>

                                                        <tr class="summary-row" id="vatLabelBox"
                                                            style="display: none">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Vat (<span
                                                                        id="poVatLabel"></span>%)</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-vat-label"></span>
                                                            </td>
                                                        </tr>

                                                        <tr class="summary-row text-danger" style="display: none"
                                                            id="discountLabelBox">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Discount Amount</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text text-danger"
                                                                    id="po-total-discount-label"></span>
                                                            </td>
                                                        </tr>

                                                        <tr class="summary-row" id="netPayLabelBox"
                                                            style="display: none">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">Net Pay</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-net-pay-label"></span>
                                                            </td>
                                                        </tr>

                                                        <tr class="summary-row">
                                                            <td colspan="6" class="summary-label"
                                                                style="font-size: 16px; text-align: right;">
                                                                <span class="summary-label-text">No. of Services:</span>
                                                            </td>
                                                            <td class="summary-value"
                                                                style="font-size: 16px; text-align: center; font-weight: bold;">
                                                                <span class="po-text-label summary-value-text"
                                                                    id="po-service-count-label"></span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-xl-12 col-lg-12">
                                <input type="hidden" name="poID" id="poID">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-12">
                                        <button type="button" id="paymentOrderEditButton"
                                            class="btn btn-info flActionButtons"><i
                                                class="fa-sharp fa-solid fa-pen"></i>
                                            Edit</button>
                                        <button type="button" id="paymentOrderBackToDraftButton"
                                            class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                            style="display: none">
                                            <i class="fa-sharp fa-solid fa-note"></i> Back to Draft
                                        </button>
                                        <button type="button" id="paymentOrderVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                            style="display: none">
                                            <i class="fa-sharp fa-solid fa-trash"></i> Void
                                        </button>
                                        <button type="button" id="paymentOrderUndoVoidButton"
                                            class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                            style="display: none">
                                            <i class="fa-sharp fa-solid fa-undo"></i> Undo Void
                                        </button>
                                    </div>
                                    <div class="col-xl-1 col-lg-12">
                                    </div>
                                    <div class="col-xl-6 col-lg-12" style="text-align:right;">
                                        <button type="button" id="paymentOrderInvoiceButton"
                                            class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                            style="display: none">
                                            <i class="fa-sharp fa-solid fa-usd"></i> Send to Invoice
                                        </button>
                                        <button type="button" class="btn btn-danger"
                                            data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="paymentOrderconfirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="paymentOrderconfirmationModalLabel" aria-hidden="true" data-backdrop="static">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentOrderconfirmationModalLabel">Confirmation</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>
                                Are you sure you want to proceed?
                            </p>
                            <div class="form-group" id="paymentOrderreason_box" style="display: none;">
                                <textarea name="paymentOrderconfirm_reason" id="paymentOrderconfirm_reason" class="form-control"
                                    placeholder="Enter Reason"></textarea>
                                <small id="paymentOrderconfirm_reason-error" class="text-danger"></small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" id="paymentOrdercancelButton"
                                data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-info"
                                id="paymentOrderconfirmButton">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal modal-slide-in event-sidebar fade" id="poFormModal" data-keyboard="false"
                data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
                aria-hidden="true" style="overflow-y:scroll;">
                <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
                    <div class="modal-content p-0">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentOrderFormTitle">Payment Order</h5>
                            <div style="text-align: right;">
                            </div>
                            <div class="row">
                                <div id="po_order_id" class="po-static-text"></div>
                                <div id="po_order_status" class="po-static-text"></div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scroll scrdiv">
                            <form id="poForm" name="poForm" method="POST">
                                <input type="hidden" name="patientpoID" id="patientpoID" value="0"
                                    class="po-text-field">
                                <input type="hidden" name="paymentOrderID" id="paymentOrderID" value="0"
                                    class="po-text-field">
                                <input type="hidden" name="patient" id="patient" value="0"
                                    class="po-text-field">
                                <input type="hidden" name="process_type" id="process_type" value="">
                                <input type="hidden" name="have_invoice" id="have_invoice" value="">
                                <input type="hidden" name="pocardid" class="form-control" id="pocardid" readonly
                                    value="0" class="po-text-field">
                                <div class="form-group row">
                                    <div class="form-group col" style="display: none;">
                                        <label for="patient_name">Patient <span class="text-danger">*</span></label>
                                        <input type="text" id="patient_name" name="patient_name"
                                            class="form-control po-text-field" required="required" readonly>
                                        <small class="text-danger po-error-label" id="patient_name-error"></small>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="">Patient <span class="text-danger">*</span></label>
                                            <select id="patientid" name="patient"
                                                class="custom-select po-select-box select2" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach ($patients as $patient)
                                                    @php
                                                        // Prepare data attributes
                                                        $fullName = trim(
                                                            "{$patient->first_name} {$patient->middle_name} {$patient->last_name}",
                                                        );
                                                        $patientId = $patient->patient_id;
                                                        $gender = $patient->gender;
                                                        $phoneNumbers = trim(
                                                            "{$patient->phone_no1} {$patient->phone_no2}",
                                                        );
                                                        // Prepare display text
                                                        $displayText = "{$patientId} - {$patient->first_name} {$patient->middle_name}";
                                                        $displayText .= $patient->last_name
                                                            ? " {$patient->last_name}"
                                                            : '';
                                                        $displayText .= $phoneNumbers ? " - {$phoneNumbers}" : '';
                                                    @endphp
                                                    <option value="{{ $patient->id }}"
                                                        data-fullname="{{ $fullName }}"
                                                        data-patient-id="{{ $patientId }}"
                                                        data-gender="{{ $gender }}"
                                                        data-phone="{{ $phoneNumbers }}">
                                                        {{ $displayText }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger po-error-label" id="patient-error"></small>
                                        </div>
                                        <div class="form-group" style="display: none">
                                            <div class="card card-body card-warning">
                                                <p>
                                                    Patient ID: <br>
                                                    <b id="po_patient_id_text" class="po-text"></b>
                                                </p>
                                                <p>
                                                    Patient Name: <br>
                                                    <b id="po_patient_name_text" class="po-text"></b>
                                                </p>
                                                <p>
                                                    Gender: <br>
                                                    <b id="po_gender_text" class="po-text"></b>
                                                </p>
                                                <p>
                                                    Phone No: <br>
                                                    <b id="po_phone_no_text" class="po-text"></b>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="demo-inline-spacing">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="holdthispayment" name="hold_this_payment" value="1"
                                                    data-payment-id="">
                                                <label class="custom-control-label" for="holdthispayment">Hold this
                                                    payment</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="">Invoice to</label>
                                            <select id="invoice_to" name="invoice_to"
                                                class="custom-select po-select-box select2"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach ($customers as $item)
                                                    <option value="{{ $item->id }}"
                                                        withold="{{ $item->Witholding }}" vat="{{ $item->VatType }}"
                                                        fullname_{{ $item->id }} = "{{ $item->Name }}"
                                                        tin_no_{{ $item->id }} = "{{ $item->PhoneNumber }}">
                                                        {{ $item->Code }} -
                                                        {{ $item->Name }} -
                                                        {{ $item->TinNumber ? $item->TinNumber : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger po-error-label" id="invoice_to-error"></small>
                                        </div>
                                    </div>
                                    <div class="col errorclear">
                                        <div class="form-group">
                                            <label for="">Invoice Type</label>
                                            <select id="invoice_type" name="invoice_type"
                                                class="custom-select form-control po-select-box select2"
                                                data-placeholder="Select an invoice type">
                                                @foreach (config('dn_options.payment_type') as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="invoice_type-error" class="rmerror"></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="">Remark</label>
                                            <textarea id="remark" name="remark" class="form-control po-text-field"
                                                onkeyup="removeTextfieldValidation(this)" placeholder="Enter Remark"></textarea>
                                            <small class="text-danger po-error-label" id="remark-error"></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label for="">Services <span class="text-danger">*</span></label>
                                        <div class="table-responsive">
                                            <table id="services-table"
                                                class="display rtable table-bordered table-striped table-hover dt-responsive mb-0"
                                                width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Category</th>
                                                        <th>Service Name</th>
                                                        <th>Service Code</th>
                                                        <th>Qty</th>
                                                        <th>Price Type</th>
                                                        <th>Unit Price</th>
                                                        <th>Discount(%)</th>
                                                        <th>Total Price</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="poItemsTableBody"></tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="10">
                                                            <button type="button" id="add-row-btn"
                                                                class="btn btn-sm btn-success">
                                                                <span class="fa fa-plus"></span> Add Service
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <!-- Add these rows right after your <tbody> closing tag -->
                                                </tfoot>
                                            </table>
                                            <div class="row">
                                                <div class="col-xl-5 col-lg-12">
                                                </div>
                                                <div class="col-xl-4 col-lg-12">
                                                    <div class="row match-height" id="splitrow"
                                                        style="display: none;">
                                                        <!-- Cash Invoice -->
                                                        <div class="col-md-6 col-12">
                                                            <div class="card split-card cash">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-success"><i
                                                                            class="fas fa-money-bill-wave mr-1"></i>
                                                                        Cash Invoice</h6>
                                                                    <div class="form-group percentage-input errorclear">
                                                                        <input type="number" step="0.01"
                                                                            min="1" max="99"
                                                                            name="percentamount" id="percentamount"
                                                                            class="form-control" placeholder="0"
                                                                            onkeypress="return ValidateNum(event)"
                                                                            onkeyup="calculateCashAndCredit()">
                                                                        <span class="text-danger">
                                                                            <strong id="percentamount-error"
                                                                                class="rmerror"></strong>
                                                                        </span>
                                                                    </div>
                                                                    <div class="total-display">
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center mb-2">
                                                                            <span class="font-weight-bold">Sub
                                                                                Total</span>
                                                                            <span class="amount-display"><span
                                                                                    id="cashsubtotalLbl">0.00</span></span>
                                                                        </div>
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center mb-2">
                                                                            <span class="font-weight-bold">Tax
                                                                                (0%)</span>
                                                                            <span class="amount-display"><span
                                                                                    id="cashtaxLbl">0.00</span></span>
                                                                        </div>
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                                            <span class="font-weight-bold">Grand
                                                                                Total</span>
                                                                            <span class="amount-display"><span
                                                                                    id="cashgrandtotalLbl">0.00</span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- Credit Invoice -->
                                                        <div class="col-md-6 col-12">
                                                            <div class="card split-card credit">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-warning"><i
                                                                            class="fas fa-credit-card mr-1"></i> Credit
                                                                        Invoice</h6>
                                                                    <div class="form-group percentage-input errorclear">
                                                                        <input type="number" step="0.01"
                                                                            min="1" max="99"
                                                                            name="creditpercentamount"
                                                                            id="creditpercentamount"
                                                                            class="form-control" placeholder="0"
                                                                            onkeypress="return ValidateNum(event)"
                                                                            onkeyup="calculateCreditAndCash()">
                                                                        <span class="text-danger">
                                                                            <strong id="creditpercentamount-error"
                                                                                class="rmerror"></strong>
                                                                        </span>
                                                                    </div>
                                                                    <div class="total-display">
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center mb-2">
                                                                            <span class="font-weight-bold">Sub
                                                                                Total</span>
                                                                            <span class="amount-display"><span
                                                                                    id="creditsubtotalLbl">0.00</span></span>
                                                                        </div>
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center mb-2">
                                                                            <span class="font-weight-bold">Tax
                                                                                (0%)</span>
                                                                            <span class="amount-display"><span
                                                                                    id="credittaxLbl">0.00</span></span>
                                                                        </div>
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                                            <span class="font-weight-bold">Grand
                                                                                Total</span>
                                                                            <span class="amount-display"><span
                                                                                    id="creditgrandtotalLbl">0.00</span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-lg-12">
                                                    <table class="rtable summary-table mt-1" style="width: 100%;">
                                                        <tbody>
                                                            <!-- Subtotal Row -->
                                                            <tr class="summary-row">
                                                                <td class="summary-label text-right">
                                                                    <label style="font-size: 16px;"
                                                                        class="summary-label-text">Sub Total</label>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="sub-total-label"></label>
                                                                    <input type="hidden" name="sub_total"
                                                                        class="form-control po-text-field"
                                                                        id="sub-total" readonly>
                                                                </td>
                                                            </tr>

                                                            <!-- Taxable Fields (initially hidden) -->
                                                            <tr class="summary-row taxable-field" id="taxBox"
                                                                style="display: none">
                                                                <td class="summary-label text-right">
                                                                    <label style="font-size: 16px;"
                                                                        class="summary-label-text">Tax (0%)</label>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="tax-label"></label>
                                                                    <input type="hidden" name="tax"
                                                                        class="form-control po-text-field"
                                                                        id="tax" readonly>
                                                                </td>
                                                            </tr>

                                                            <tr class="summary-row taxable-field" id="grandTotalBox"
                                                                style="display: none">
                                                                <td class="summary-label text-right">
                                                                    <label style="font-size: 16px;"
                                                                        class="summary-label-text">Grand Total</label>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="grand-total-label"></label>
                                                                    <input type="hidden" name="grand_total"
                                                                        class="form-control po-text-field"
                                                                        id="grand-total" readonly>
                                                                </td>
                                                            </tr>
                                                            <!-- Discount Row (initially hidden) -->
                                                            <tr class="summary-row text-danger" style="display: none"
                                                                id="discountBox">
                                                                <td class="summary-label text-right">
                                                                    <span
                                                                        class="summary-label-text font-weight-bold">Discount:</span>
                                                                    <span class="summary-label-text font-weight-bold"
                                                                        id="total-discount-label-percent"></span>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block text-danger"
                                                                        id="total-discount-label"></label>
                                                                    <input type="hidden" name="total_discount"
                                                                        class="form-control po-text-field"
                                                                        id="total-discount" readonly>
                                                                </td>
                                                            </tr>

                                                            <tr class="summary-row taxable-field" id="withholdBox"
                                                                style="display: none">
                                                                <td class="summary-label text-right">
                                                                    <label style="font-size: 16px;"
                                                                        class="summary-label-text font-weight-bold">Withhold
                                                                        (2%)</label>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="withhold-label"></label>
                                                                    <input type="hidden" name="withhold"
                                                                        class="form-control po-text-field"
                                                                        id="withhold" readonly>
                                                                </td>
                                                            </tr>

                                                            <tr class="summary-row taxable-field" id="vatBox"
                                                                style="display: none">
                                                                <td class="summary-label text-right">
                                                                    <span class="summary-label-text font-weight-bold">Vat
                                                                        (<span id="vatRateLabel"></span>%)</span>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="vat-label"></label>
                                                                    <input type="hidden" name="vat"
                                                                        class="form-control po-text-field"
                                                                        id="vat" readonly>
                                                                </td>
                                                            </tr>
                                                            <!-- Net Pay Row -->
                                                            <tr class="summary-row" id="netPayBox">
                                                                <td class="summary-label text-right">
                                                                    <span class="summary-label-text font-weight-bold">Net
                                                                        Pay:</span>
                                                                </td>
                                                                <td style="font-size: 16px;"
                                                                    class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="net-pay-label"></label>
                                                                    <input type="hidden" name="net_pay"
                                                                        class="form-control po-text-field"
                                                                        id="net-pay" readonly>
                                                                </td>
                                                            </tr>
                                                            <!-- Service Count Row -->
                                                            <tr class="summary-row">
                                                                <td class="summary-label text-right">
                                                                    <span class="summary-label-text font-weight-bold">No.
                                                                        of Services:</span>
                                                                </td>
                                                                <td class="summary-value text-center">
                                                                    <label style="font-size: 16px;"
                                                                        class="po-static-label font-weight-bold d-block"
                                                                        id="service-count-label"></label>
                                                                    <input type="hidden" name="no_of_services"
                                                                        class="form-control po-text-field"
                                                                        id="service-count" readonly>
                                                                </td>
                                                            </tr>
                                                            <!-- Taxable Checkbox Row -->
                                                            <tr>
                                                                <td colspan="3">
                                                                    <div
                                                                        class="custom-control custom-checkbox custom-control-inline">
                                                                        <input name="is_taxable" id="is_taxable"
                                                                            type="checkbox"
                                                                            class="custom-control-input po-check-box"
                                                                            value="1" required checked>
                                                                        <label for="is_taxable"
                                                                            class="custom-control-label font-weight-bold">Has
                                                                            Invoice?</label>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button id="pofileSaveButton" type="button" class="btn btn-info"
                                onclick="paymentOrderSave();">
                                <i id="posavedicon" class="fa-sharp fa-solid fa-floppy-disk"></i>
                                <span>Save</span></button>
                            <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa-regular fa-xmark"></i> Close</button>
                        </div>
                    </div>
                </div>
            @endsection
            @section('scripts')
                <script type="text/javascript">
                    // ui list of options
                    var taxRate = 0; // 15%
                    var withholdRate = 2; // 2%
                    var priceTypes = ['Fixed', 'Hourly', 'Daily', 'Monthly'];
                    var ptCardTable = '';
                    const pusherKey = "{{ config('broadcasting.connections.pusher.key') }}";
                    const pusherCluster = "{{ config('broadcasting.connections.pusher.options.cluster') }}";
                    const csrfToken = "{{ csrf_token() }}";
                    $(document).ready(function() {
                        $('#invoice_type').on('change', handleInvoiceTypeChange);
                        initializePusher();
                        patientsList();
                    });

                    function initializePusher() {
                        const pusher = new Pusher(pusherKey, {
                            cluster: pusherCluster,
                            forceTLS: true,
                            enabledTransports: ['ws', 'wss']
                        });
                        // Debugging connection
                        pusher.connection.bind('state_change', function(states) {
                            console.log('Pusher connection state changed:', states.current);
                        });
                        pusher.connection.bind('connected', function() {
                            console.log('Connected to Pusher with socket ID:', pusher.connection.socket_id);
                        });
                        pusher.connection.bind('error', function(err) {
                            // console.error('Pusher connection error:', err);
                            showNotification('Connection to real-time updates failed. Will retry...', 'error');
                        });
                        // Subscribe to channel
                        // Make sure the channel name matches what you broadcast from Laravel (public: 'payment-orders-update', private: 'private-payment-orders-update')
                        let channel = pusher.subscribe('patient-updates');
                        let channel2 = pusher.subscribe('card-updates');
                        let channel3 = pusher.subscribe('invoice-updates');
                        let channel4 = pusher.subscribe('payment-order-updates');
                        channel.bind('pusher:subscription_succeeded', function() {
                            console.log('Successfully subscribed to patient-updates channel');
                        });
                        channel.bind('pusher:subscription_error', function(status) {
                            console.error('Subscription error:', status);
                        });
                        let paymentOrderEvents = {
                            'payment.order.send to invoice': 'send to invoice',
                            'payment.order.back to draft': 'back to draft',
                            'payment.order.void': 'void',
                            'payment.order.undovoid': 'undovoid',
                            'payment.order.undobackpo': 'undobackpo',
                            'payment.order.update': 'update',
                            'payment.order.create': 'create',
                        };
                        let patiientEvents = {
                            'patient.update': 'update',
                            'patient.create': 'create',
                        };
                        let cardEvents = {
                            'card.create': 'create',
                            'card.update': 'update',
                            'card.confirm': 'confirm',
                            'card.expired': 'expired',
                            'card.back to draft': 'back to draft',
                            'card.void': 'void',
                            'card.undovoid': 'undovoid',
                        };
                        const invoiceEvents = {
                            'invoice.create': 'create',
                            'invoice.change to pending': 'change to pending',
                            'invoice.verify': 'verify',
                            'invoice.confirm': 'confirm',
                            'invoice.refund': 'refund',
                            'invoice.undorefund': 'undorefund',
                            'invoice.void': 'void',
                            'invoice.undovoid': 'undovoid',
                            'invoice.back to verify': 'back to verify',
                            'invoice.back to pending': 'back to pending'
                        };
                        Object.entries(paymentOrderEvents).forEach(([eventName, action]) => {
                            channel4.bind(eventName, (data) => {
                                console.log(`Received patien-update.${action} event:`, data);
                                paymentOrderRealTimeUpdate(data, action);
                            });
                        });
                        Object.entries(patiientEvents).forEach(([eventName, action]) => {
                            channel.bind(eventName, (data) => {
                                console.log(`Received patient-update.${action} event:`, data);
                                handleRealTimeUpdate(data, action);
                            });
                        });
                        Object.entries(cardEvents).forEach(([eventName, action]) => {
                            channel2.bind(eventName, (data) => {
                                console.log(`Received card-update.${action} event:`, data);
                                patientcardhandleRealTimeUpdate(data, action);
                            });
                        });
                        Object.entries(invoiceEvents).forEach(([eventName, action]) => {
                            channel3.bind(eventName, (data) => {
                                console.log(`Received invoice-update.${action} event:`, data);
                                patientinvoicehandleRealTimeUpdate(data, action);
                            });
                        });
                        // For debugging - log all events
                        channel.bind_global(function(event, data) {
                            console.log(`Global event: ${event}`, data);
                        });
                    }
                    function handleInvoiceTypeChange() {
                        const invoiceType = $(this).val();
                        $('#percentamount').val('0');
                        $('#creditpercentamount').val('0');
                        // Reset Cash & Credit totals
                        $('#cashsubtotalLbl').text('0.00');
                        $('#cashtaxLbl').text('0.00');
                        $('#cashgrandtotalLbl').text('0.00');
                        $('#creditsubtotalLbl').text('0.00');
                        $('#credittaxLbl').text('0.00');
                        $('#creditgrandtotalLbl').text('0.00');
                        if (invoiceType == {{ config('dn_constants.cash_credit_payment_type') }}) {
                            $('#splitrow').slideToggle('fast');
                        } else {
                            $('#splitrow').slideUp('fast');
                        }
                    }
                    function calculateCashAndCredit() {
                        let percent = parseFloat($('#percentamount').val()) || 0;
                        const creditPercent = 100 - percent;
                        $('#creditpercentamount').val(creditPercent.toFixed(2));
                        // Get subtotal safely
                        const total = parseFormattedNumber($('#sub-total-label').html()) || 0;
                        const tax = 0;
                        // Cash & Credit calculations
                        const cash = total * (percent / 100);
                        const credit = total - cash;
                        // Grand totals
                        const cashGrandTotal = cash + tax;
                        const creditGrandTotal = credit + tax;
                        // Update UI
                        updateTotals('#cash', cash, tax, cashGrandTotal);
                        updateTotals('#credit', credit, tax, creditGrandTotal);
                    }

                    function calculateCreditAndCash() {
                        let percent = parseFloat($('#creditpercentamount').val()) || 0;
                        const cashPercent = 100 - percent;
                        $('#percentamount').val(cashPercent.toFixed(2));
                        // Get subtotal safely
                        const total = parseFormattedNumber($('#sub-total-label').html()) || 0;
                        const tax = 0;

                        // Cash & Credit calculations
                        const credit = total * (percent / 100);
                        const cash = total - credit;

                        // Grand totals
                        const cashGrandTotal = cash + tax;
                        const creditGrandTotal = credit + tax;

                        // Update UI
                        updateTotals('#cash', cash, tax, cashGrandTotal);
                        updateTotals('#credit', credit, tax, creditGrandTotal);
                    }

                    function updateTotals(prefix, subtotal, tax, grandTotal) {
                        $(`${prefix}subtotalLbl`).html(`<b>${numformat(subtotal.toFixed(2))}</b>`);
                        $(`${prefix}taxLbl`).html(`<b>${numformat(tax.toFixed(2))}</b>`);
                        $(`${prefix}grandtotalLbl`).html(`<b>${numformat(grandTotal.toFixed(2))}</b>`);
                    }

                    function parseFormattedNumber(formattedNumber) {
                        if (!formattedNumber || typeof formattedNumber !== 'string') {
                            return 0;
                        }

                        // Remove commas and any other non-numeric characters except decimal point
                        const numericString = formattedNumber.replace(/[^\d.-]/g, '');

                        // Parse to float, return 0 if result is NaN
                        const result = parseFloat(numericString);
                        return isNaN(result) ? 0 : result;
                    }

                    function patientinvoicehandleRealTimeUpdate(data, action) {
                        if (ptTable) {
                            ptTable.search('').draw();
                            ptTable.ajax.reload(null, true);
                        }
                        const orderId = data.model.patient.patient_id ? `${data.model.patient.patient_id}` : '';
                        const patient_card_status = data.model.patient.card_status ? data.model.patient.card_status : '';
                        const notificationSettings = {
                            'create': {
                                message: `This Patient id ${orderId} patient card has been created`,
                                type: 'info'
                            },
                            'update': {
                                message: `This Patient id ${orderId} patient card has been updated`,
                                type: 'info'
                            },
                            'verify': {
                                message: `This Patient id ${orderId} patient card has been actived`,
                                type: 'info'
                            },
                            'confirm': {
                                message: `This Patient id ${orderId} patient card has been confirmed`,
                                type: 'info'
                            },
                            'void': {
                                message: `This Patient id ${orderId} patient card has been void`,
                                type: 'info'
                            },
                            'undovoid': {
                                message: `This Patient id ${orderId} patient card has been undo void`,
                                type: 'info'
                            },
                            'expired': {
                                message: `This Patient id ${orderId} patient card has been expired`,
                                type: 'info'
                            },
                            'back to draft': {
                                message: `This Patient id ${orderId} patient card has been changed to draft`,
                                type: 'info'
                            },
                        };
                        const defaultSetting = {
                            message: `This Patient id ${orderId} patient card has been modified`,
                            type: 'info'
                        };
                        const setting = notificationSettings[data.action] || defaultSetting;
                        showNotification(setting.message, setting.type);
                        let patientInfoModalIsOpen = $("#patientInfoModal").hasClass("show");
                        let paymentinformationmodalIsOpen = $("#paymentinformationmodal").hasClass("show");
                        if(paymentinformationmodalIsOpen){
                            let oldpaymentorder=$('#po_order_id_label').html()||0;
                            if(oldpaymentorder===data.model.payment_order.order_id){
                                viewOrderDetails(data.model.payment_order.id, data.model.payment_order.card_id);
                            }
                        }
                        if (patientInfoModalIsOpen) {
                            populatePtCardTable(data.model.patient_id);
                        }
                        $('#patientStatusLabel').html(
                            `Patient ID: <b>${escapeHtml(orderId)}</b><br>Card Status: <b>${setColoredStatus(patient_card_status, card_status[patient_card_status])}</b>`
                        );
                    }
                    function escapeHtml(unsafe) {
                        return unsafe?.toString()
                            .replace(/&/g, "&amp;")
                            .replace(/</g, "&lt;")
                            .replace(/>/g, "&gt;")
                            .replace(/"/g, "&quot;")
                            .replace(/'/g, "&#039;") || '';
                    }

                    function patientcardhandleRealTimeUpdate(data, action) {
                        if (ptTable) {
                            ptTable.search('').draw();
                            ptTable.ajax.reload(null, true);
                        }
                        const orderId = data.model.patient_id ? `#${data.model.patient_id}` : '';
                        const patient_card_status = data.model.card_status ? data.model.card_status : '';
                        const notificationSettings = {
                            'create': {
                                message: `This Patient id ${orderId} patient card has been created`,
                                type: 'info'
                            },
                            'update': {
                                message: `This Patient id ${orderId} patient card has been updated`,
                                type: 'info'
                            },
                            'confirm': {
                                message: `This Patient id ${orderId} patient card has been confirmed`,
                                type: 'info'
                            },
                            'void': {
                                message: `This Patient id ${orderId} patient card has been voided`,
                                type: 'info'
                            },
                            'undovoid': {
                                message: `This Patient id ${orderId} patient card has been undo voided`,
                                type: 'info'
                            },
                            'expired': {
                                message: `This Patient id ${orderId} patient card has been expired`,
                                type: 'info'
                            },
                            'back to draft': {
                                message: `This Patient id ${orderId} patient card has been changed to draft`,
                                type: 'info'
                            },
                        };
                        const defaultSetting = {
                            message: `This Patient id ${orderId} patient card has been modified`,
                            type: 'info'
                        };
                        const setting = notificationSettings[data.action] || defaultSetting;
                        showNotification(setting.message, setting.type);
                        console.log(`Patient Card Status: ${patient_card_status}`);
                        let patientInfoModalIsOpen = $("#patientInfoModal").hasClass("show");
                        if (patientInfoModalIsOpen) {
                            let patientid=$('#patient_id_label').html()||0;
                            if(patientid===data.model.patient_id){
                                showpaytientInformation(data.model.id);
                            }
                        }
                        $('#patientStatusLabel').html(
                            `Patient ID: <b>${escapeHtml(orderId)}</b><br>Card Status: <b>${setColoredStatus(patient_card_status, card_status[patient_card_status])}</b>`
                        );
                    }
                    function handleRealTimeUpdate(data, action) {
                        if (ptTable) {
                            ptTable.search('').draw();
                            ptTable.ajax.reload(null, true);
                        }
                        console.log('handleRealTimeUpdate data:', data);
                        const orderId = data.model.patient_id ? `#${data.model.patient_id}` : '';
                        const notificationSettings = {
                            'create': {
                                message: `This Patient id ${orderId} has been created`,
                                type: 'info'
                            },
                            'update': {
                                message: `This Patient id ${orderId} has been updated`,
                                type: 'info'
                            },
                            'void': {
                                message: `This Patient id ${orderId} has been voided`,
                                type: 'info'
                            },
                            'undovoid': {
                                message: `This Patient id ${orderId} void status has been undovoid`,
                                type: 'info'
                            },
                            'back to draft': {
                                message: `This Patient id ${orderId} has been changed to draft`,
                                type: 'info'
                            },
                            'send to invoice': {
                                message: `This Patient id ${orderId} has been sent to invoice`,
                                type: 'info'
                            }
                        };
                        const defaultSetting = {
                            message: `This Patient id ${orderId} has been modified`,
                            type: 'info'
                        };
                        const setting = notificationSettings[data.action] || defaultSetting;
                        showNotification(setting.message, setting.type);
                        let patientInfoModalIsOpen = $("#patientInfoModal").hasClass("show");
                        if (patientInfoModalIsOpen) {
                            let patientid=$('#patient_id_label').html()||0;
                            if(patientid===data.model.patient_id){
                                showpaytientInformation(data.model.id);
                            }
                        }
                    }
                    function paymentOrderRealTimeUpdate(data, action) {
                        if (ptTable) {
                            ptTable.search('').draw();
                            ptTable.ajax.reload(null, true);
                        }
                        const orderId = data.model.patient_id ? `${data.model.patient_id}` : '';
                        const patient_card_status = data.model.patient.card_status ? data.model.patient.card_status : '';
                        const notificationSettings = {
                            'create': {
                                message: `This Patient id ${orderId} has been created`,
                                type: 'info'
                            },
                            'update': {
                                message: `This Patient id ${orderId} has been updated`,
                                type: 'info'
                            },
                            'void': {
                                message: `This Patient id ${orderId} has been voided`,
                                type: 'info'
                            },
                            'undovoid': {
                                message: `This Patient id ${orderId} void status has been undovoid`,
                                type: 'info'
                            },
                            'back to draft': {
                                message: `This Patient id ${orderId} has been changed to draft`,
                                type: 'info'
                            },
                            'send to invoice': {
                                message: `This Patient id ${orderId} has been sent to invoice`,
                                type: 'info'
                            }
                        };
                        const defaultSetting = {
                            message: `This Patient id ${orderId} has been modified`,
                            type: 'info'
                        };
                        const setting = notificationSettings[data.action] || defaultSetting;
                        showNotification(setting.message, setting.type);
                        //updatePaymentCardtables();
                        let patientInfoModalIsOpen = $("#patientInfoModal").hasClass("show");
                        let paymentinformationmodalIsOpen = $("#paymentinformationmodal").hasClass("show");
                        let ptCardInfoModalIsOpen = $("#ptCardInfoModal").hasClass("show");
                        if (paymentinformationmodalIsOpen) {
                            let oldpaymentorder=$('#po_order_id_label').html()||0;
                            if(oldpaymentorder===data.model.order_id){
                                viewOrderDetails(data.model.id, data.model.card_id);
                            }
                        }
                        if (patientInfoModalIsOpen) {
                            let patientid=$('#patient_id_label').html()||0;
                            if(patientid===data.model.patient_id){
                                showpaytientInformation(data.model.id);
                            }
                        }
                        if (ptCardInfoModalIsOpen) {
                            let recordId = $('#ptCardID').val();
                            if(recordId==data.model.card_id){
                                showPatientCardInformation(data.model.card_id, data.model.id, data.model.have_invoice);
                            }
                        }
                        $('#patientStatusLabel').html(
                            `Patient ID: <b>${escapeHtml(orderId)}</b><br>Card Status: <b>${setColoredStatus(patient_card_status, card_status[patient_card_status])}</b>`
                        );
                    }
                    function showNotification(message, type = 'info') {
                        // Configure Toastr options (position, padding, animation, etc.)
                        toastr.options = {
                            positionClass: 'toast-top-right', // Positioning
                            timeOut: 5000, // Auto-close delay (ms)
                            extendedTimeOut: 1000, // Additional time on hover
                            closeButton: true, // Show close button
                            progressBar: true, // Show progress bar
                            newestOnTop: true, // New notifications appear on top
                            preventDuplicates: false, // Allow duplicate messages
                            // Adjust padding/margins via CSS properties (if needed)
                            toastClass: 'custom-toast-style', // Optional: Add a custom class for styling
                        };
                        // Apply dynamic top padding (if needed)
                        const toastrContainer = document.querySelector('.toast-top-right');
                        if (toastrContainer) {
                            toastrContainer.style.paddingTop = '30px'; // Adjust as needed
                        }
                        // Show the notification
                        toastr[type](message);
                    }
                    // Initialize tabs
                    $('#patientInfoTabs a').on('click', function(e) {
                        e.preventDefault();
                        $(this).tab('show');
                    });
                    $('.nav-tabs a').on('click', function(e) {
                        e.preventDefault();
                        $(this).tab('show');
                    });
                    // Activate first tabs
                    $('#patientInfoTabs a:first').tab('show');
                    $('.nav-tabs a:first').tab('show');

                    var payment_type = {
                        @foreach (config('dn_options.payment_type') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var gender = {
                        @foreach (config('dn_options.gender') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var card_status = {
                        @foreach (config('dn_options.card_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var card_type = {
                        @foreach (config('dn_options.card_type') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var occupation = {
                        @foreach (config('dn_options.occupation') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var marital_status = {
                        @foreach (config('dn_options.marital_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var religion = {
                        @foreach (config('dn_options.religion') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var language = {
                        @foreach (config('dn_options.language') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var blood_type = {
                        @foreach (config('dn_options.blood_type') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var title = {
                        @foreach (config('dn_options.title') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var loyalty_status = {
                        @foreach (config('dn_options.loyalty_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var pt_status = {
                        @foreach (config('dn_options.status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var payment_info = {
                        @foreach (config('dn_options.payment_info') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var country = {
                        @foreach ($countries as $item)
                            {{ $item->id }}: "{{ $item->Name }}",
                        @endforeach
                    };
                    var region = {
                        @foreach ($cities as $item)
                            {{ $item->id }}: "{{ $item->city_name }}",
                        @endforeach
                    };
                    var zone = {
                        @foreach ($subcities as $item)
                            {{ $item->id }}: "{{ $item->subcity_name }}",
                        @endforeach
                    };
                    var nationality = {
                        @foreach ($countries as $item)
                            {{ $item->id }}: "{{ $item->Name }}",
                        @endforeach
                    };
                    var relative_relation = {
                        @foreach (config('dn_options.relative_relation') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var relative_type = {
                        @foreach (config('dn_options.relative_type') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var relative_status = {
                        @foreach (config('dn_options.relative_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var sponsor_type = {
                        @foreach (config('dn_options.sponsor_type') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var sponsor_status = {
                        @foreach (config('dn_options.sponsor_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var file_status = {
                        @foreach (config('dn_options.file_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var payment_order_status = {
                        @foreach (config('dn_options.payment_order_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    var invoice_status = {
                        @foreach (config('dn_options.invoice_status') as $key => $value)
                            {{ $key }}: "{{ $value }}",
                        @endforeach
                    };
                    // data structure
                    var services = {
                        @foreach ($categories as $item)
                            {{ $item->id }}: {
                                name: "{{ $item->Name }}",
                                services: [
                                    @foreach ($item->services as $svc)
                                        {
                                            id: "{{ $svc->id }}",
                                            name: "{{ $svc->Name }}",
                                            code: "{{ $svc->Code }}",
                                            unit_price: "{{ $svc->RetailerPrice }}",
                                        },
                                    @endforeach
                                ],
                            },
                        @endforeach
                    };
                    var svcItems = {
                        @foreach ($services as $item)
                            {{ $item->id }}: {
                                name: "{{ $item->Name }}",
                                code: "{{ $item->Code }}",
                                
                            },
                        @endforeach
                    };

                    function PaymentorderaddNewRow() {
                        $("#pofileSaveButton").find('span').text("Save");
                        $("#posavedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                        $("#posavedicon").removeClass("fa-duotone fa-pen");
                        $("#posavedicon").addClass("fa-sharp fa-solid fa-floppy-disk");
                        // Get service IDs where service name is "Patient cards"
                        const newRow = $('<tr>').addClass('align-middle');
                        // Row number cell (will be updated during renumbering)
                        newRow.append('<td class="row-number text-center"></td>');
                        // Category dropdown with validation
                        const categoryCell = $('<td>');
                        const categorySelect = $('<select name="category[]">')
                            .addClass('form-control select2 category')
                            .append('<option value="">Select Category</option>');
                        // Populate categories from new data structure
                        $.each(services, function(categoryId, categoryData) {
                            categorySelect.append(`<option value="${categoryId}">${categoryData.name}</option>`);
                        });
                        categoryCell.append(categorySelect);
                        categoryCell.append('<div class="invalid-feedback">Please select a category</div>');
                        newRow.append(categoryCell);
                        // Service dropdown with validation
                        const serviceCell = $('<td>');
                        const serviceSelect = $('<select name="service[]">')
                            .addClass('form-control select2 service')
                            .append('<option value="">Select Service</option>');
                        serviceCell.append(serviceSelect);
                        serviceCell.append('<div class="invalid-feedback">Please select a service</div>');
                        newRow.append(serviceCell);
                        // Service code (readonly)
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'text',
                                name: 'code[]',
                                class: 'form-control code',
                                readonly: true
                            })
                        ));
                        // Quantity
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: 'qty[]',
                                class: 'form-control quantity',
                                min: '1',
                                value: '1'
                            })
                        ));
                        // Price type dropdown
                        const priceTypeSelect = $('<select name="price_type[]">').addClass('form-control price-type');
                        $.each(priceTypes, function(index, type) {
                            priceTypeSelect.append(`<option value="${type}">${type}</option>`);
                        });
                        newRow.append($('<td>').append(priceTypeSelect));
                        // Unit price
                        let hasPriceChangePermission = true;
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: 'unit_price[]',
                                class: 'form-control unit-price',
                                min: '0',
                                step: '0.01',
                                readonly: true,
                                onclick: `${hasPriceChangePermission ? 'enablePriceEditing(this)' : 'showPermissionAlert()'}`,
                                onblur: `disablePriceEditing(this)`,
                                ondblclick: `${hasPriceChangePermission ? 'calculateaftervat(this)' : 'showPermissionAlert()'}`,
                            })
                        ));
                        // Discount
                        newRow.append($('<td>').append(
                            $('<div>').append(
                                $('<input>').attr({
                                    type: 'number',
                                    name: 'discount[]',
                                    class: 'form-control discount',
                                    min: '0',
                                    max: '100',
                                    step: '0.01',
                                    value: '',
                                    readonly: true,
                                    onclick: `${hasPriceChangePermission ? 'enablePriceEditing(this)' : 'showPermissionAlert()'}`,
                                    onblur: `disablePriceEditing(this)`,
                                })
                            )
                        ));
                        // Total (calculated)
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: 'total_price[]',
                                class: 'form-control total',
                                readonly: true
                            })
                        ));
                        // discount-amount (calculated)
                        newRow.append($('<td style="display:none">').append(
                            $('<input>').attr({
                                type: 'text',
                                name: 'discount_amount[]',
                                class: 'form-control discount_amount',
                                readonly: true
                            })
                        ));
                        // Delete button
                        newRow.append($('<td>').addClass('text-center').append(
                            $('<button>').addClass('btn btn-light btn-sm text-danger delete-btn')
                            .attr('type', 'button')
                            .html('<i class="fa fa-trash"></i>')
                        ));
                        // Add row to table
                        $('#services-table tbody').append(newRow);
                        // Set up event handlers for the new row
                        setupRowEventHandlers(newRow);
                        // Check if this is the first row
                        if ($('#services-table tbody tr').length === 1) {
                            // Set default values for first row
                            const defaultCategoryId = '30'; // DN Dental
                            const defaultServiceId = '2676'; // Patient Cards
                            const patientCardServiceIds = Object.entries(svcItems)
                                .filter(([_, service]) => service.name === "Patient card")
                                .map(([serviceId]) => serviceId);
                            // Get category IDs where category name is "DN Dental"
                            const dentalCategoryIds = Object.values(svcItems)
                                .filter(service => service.category?.name === "DN Dental")
                                .map(service => service.category.id);
                            // If you need the first match of each:
                            const firstPatientCardServiceId = patientCardServiceIds[0];
                            const firstDentalCategoryId = dentalCategoryIds[0];
                            // console.log('Patient Card Service IDs:', patientCardServiceIds);
                            // console.log('DN Dental Category IDs:', dentalCategoryIds);
                            // console.log('First Patient Card Service ID:', firstPatientCardServiceId);
                            // console.log('First DN Dental Category ID:', firstDentalCategoryId);
                            // Set category
                            categorySelect.val(firstDentalCategoryId).trigger('change');
                            // After a small delay to allow the service dropdown to populate
                            setTimeout(() => {
                                // Set service
                                serviceSelect.val(firstPatientCardServiceId).trigger('change');
                            }, 100);
                        }
                        // Focus on the category dropdown of the new row
                        newRow.find('.category').focus();
                        $('.select2').select2({
                            placeholder: '- Select'
                        });
                    }

                    // Helper functions
                    function enablePriceEditing(element) {
                        if (element.readOnly) {
                            element.readOnly = false;
                            element.focus();
                            element.style.backgroundColor = '#fff8dc'; // Light yellow background when editing
                        }
                    }

                    function disablePriceEditing(element) {
                        element.readOnly = true;
                        element.style.backgroundColor = '';
                    }
                    $('#is_taxable').click(function() {
                        const $invoiceTo = $('#invoice_to');
                        if ($(this).is(':checked')) {
                            $('#process_type').val({{ config('dn_constants.with_process_type') }});
                            $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
                            // emporarily remove opening prevention and open
                            // $invoiceTo.off('select2:opening').select2('open');
                            $invoiceTo.off('select2:opening');
                        } else {
                            $('#process_type').val({{ config('dn_constants.without_process_type') }});
                            $('#have_invoice').val({{ config('dn_constants.has-no-invoice') }});
                            // Reset Select2 with opening prevention
                            $invoiceTo.select2('destroy')
                                .val(null)
                                .select2({
                                    minimumResultsForSearch: -1
                                })
                                .on('select2:opening', function(e) {
                                    e.preventDefault();
                                });
                        }
                        PaymentordercalculateSummary();
                    });

                    function PaymentordercalculateSummary() {
                        $('.taxableField').hide();
                        let subTotal = 0;
                        let discTotal = 0;
                        const rows = $('#services-table tbody tr');
                        // Calculate sub total
                        rows.each(function() {
                            const rowTotal = parseFloat($(this).find('.total').val()) || 0;
                            subTotal += rowTotal;
                            const rowDisc = parseFloat($(this).find('.discount').val()) || 0;
                            discTotal += rowDisc;
                        });

                        if (discTotal > 0) {
                            $('#discountBox').show();
                            $('#total-discount-label-percent').text(`${discTotal} %`);
                        } else {
                            $('#discountBox').hide();
                        }
                        let tax = 0;
                        let withholdVal = 0;
                        let vatVal = 0;
                        let grandTotal = 0;
                        let grandTotalVal = subTotal;
                        let discountamount = 0;
                        // Calculate other values
                        let istaxable = $('#process_type').val() == {{ config('dn_constants.with_process_type') }} ? true : false;
                        let hasinvoice = $('#have_invoice').val() == {{ config('dn_constants.has-invoice') }} ? true : false;
                        if (hasinvoice) {
                            tax = subTotal * (taxRate / 100);
                            $('#taxBox').show();
                            $('#grandTotalBox').show();
                        } else {
                            $('#taxBox').hide();
                            $('#grandTotalBox').hide();
                        }
                        grandTotalVal = subTotal + tax;
                        grandTotal = grandTotalVal;
                        let withholdRate = $('#invoice_to option:selected').attr('withold') || 0;
                        let vatRate = $('#invoice_to option:selected').attr('vat') || 0;
                        if (subTotal >= 10000) {
                            if (withholdRate > 0) {
                                $('#withholdBox').show();
                                withholdVal = subTotal * (withholdRate / 100);
                            }
                            if (vatRate > 0) {
                                $('#vatBox').show();
                                $("#vatRateLabel").text(vatRate);
                                vatVal = subTotal * (vatRate / 100);
                            }
                        }
                        if (withholdVal > 0 || vatVal > 0) {
                            $('#netPayBox').show();
                        } else {
                            $('#netPayBox').hide();
                        }
                        discountamount = parseFloat(grandTotalVal) * parseFloat(discTotal / 100);
                        const netPay = (grandTotalVal - withholdVal) - vatVal - discountamount;
                        const serviceCount = rows.length;
                        // Update summary fields
                        $('#sub-total').val(subTotal.toFixed(2));
                        $('#sub-total-label').text(numformat(subTotal.toFixed(2)));
                        $('#total-discount').val(discountamount.toFixed(2));
                        $('#total-discount-label').text(numformat(discountamount.toFixed(2)));
                        $('#tax').val(tax.toFixed(2));
                        $('#tax-label').text(numformat(tax.toFixed(2)));
                        $('#grand-total').val(grandTotal.toFixed(2));
                        $('#grand-total-label').text(numformat(grandTotal.toFixed(2)));
                        $('#withhold').val(withholdVal.toFixed(2));
                        $('#withhold-label').text(numformat(withholdVal.toFixed(2)));
                        $('#vat').val(vatVal.toFixed(2));
                        $('#vat-label').text(numformat(vatVal.toFixed(2)));
                        $('#net-pay').val(netPay.toFixed(2));
                        $('#net-pay-label').text(numformat(netPay.toFixed(2)));
                        $('#service-count').val(serviceCount);
                        $('#service-count-label').text(serviceCount);
                    }

                    function setColoredStatus(statusCode, statusText) {
                        let coloredStatus = '';
                        let colorCode = '';
                        let blackStatuses = [
                            card_status[{{ config('dn_constants.draft_card_status') }}],
                            card_status[{{ config('dn_constants.no_card_status') }}],
                            invoice_status[{{ config('dn_constants.draft_invoice_status') }}],
                        ];
                        let orangeStatuses = [
                            card_status[{{ config('dn_constants.pending_invoice_card_status') }}],
                            card_status[{{ config('dn_constants.pending_invoice_card_status') }}],
                            invoice_status[{{ config('dn_constants.pending_invoice_status') }}],
                            "Undo Void",
                            "Pending Invoice",
                            "Back to Draft"
                        ];
                        let greenStatuses = [
                            card_status[{{ config('dn_constants.active_card_status') }}],
                            // relative_status[{{ config('dn_constants.active_relative_status') }}],
                            // sponsor_status[{{ config('dn_constants.active_sponsor_status') }}],
                            // file_status[{{ config('dn_constants.verified_file_status') }}],
                            invoice_status[{{ config('dn_constants.confirmed_invoice_status') }}],

                        ];
                        let verifyStatus = [
                            card_status[{{ config('dn_constants.active_card_status') }}],
                            // relative_status[{{ config('dn_constants.active_relative_status') }}],
                            // sponsor_status[{{ config('dn_constants.active_sponsor_status') }}],
                            // file_status[{{ config('dn_constants.verified_file_status') }}],
                            invoice_status[{{ config('dn_constants.verified_invoice_status') }}],

                        ];
                        let redStatuses = [
                            card_status[{{ config('dn_constants.void_card_status') }}],
                            card_status[{{ config('dn_constants.expired_card_status') }}],
                            // relative_status[{{ config('dn_constants.void_relative_status') }}],
                            // sponsor_status[{{ config('dn_constants.void_sponsor_status') }}],
                            pt_status[{{ config('dn_constants.inactive_patient_status') }}],
                        ];
                        if (blackStatuses.includes(statusText)) {
                            colorCode = 'text-secondary';
                        } else if (orangeStatuses.includes(statusText)) {
                            colorCode = 'text-warning';
                        } else if (greenStatuses.includes(statusText)) {
                            colorCode = 'text-success';
                        } else if (redStatuses.includes(statusText)) {
                            colorCode = 'text-danger';
                        } else if (verifyStatus.includes(statusText)) {
                            colorCode = 'text-primary';
                        }
                        coloredStatus = `<b><span class="${colorCode}">${statusText}</span></b>`;
                        return coloredStatus;
                    }

                    function paymentOrdersetColoredStatus(cardstatuscode, statusCode, statusText) {
                        let poStatusColor = '';
                        let colorCode = '';
                        let cardstatusCode = parseInt(cardstatuscode, 10);
                        switch (cardstatusCode) {
                            case 4:
                            case 5:
                                switch (statusText) {
                                    case 'N/A':
                                        colorCode = 'text-secondary';
                                        break;
                                    default:
                                        colorCode = 'text-success';
                                        break;
                                }
                                poStatusColor = `<b><span class="${colorCode}">${statusText}</span></b>`;
                                return poStatusColor;
                                break;
                            default:
                                let blackStatuses = ['Draft', 'Hold', 'N/A'];
                                let orangeStatuses = [
                                    "Undo Void",
                                    "Pending Invoice",
                                    "Submitted",
                                    "Back to Draft",
                                    invoice_status[{{ config('dn_constants.pending_invoice_status') }}],
                                ];
                                let poStatusesgreen = [
                                    payment_order_status[{{ config('dn_constants.completed_payment_order_status') }}],
                                    "Active",
                                    // "Verified",
                                    invoice_status[{{ config('dn_constants.confirmed_invoice_status') }}],
                                ];
                                let redStatuses = [
                                    "Void",
                                    "Inactive",
                                    "Expired",
                                ];
                                let blueStatuses = [
                                    payment_order_status[{{ config('dn_constants.inprogress_payment_order_status') }}],
                                    invoice_status[{{ config('dn_constants.verified_invoice_status') }}],
                                ];
                                if (blackStatuses.includes(statusText)) {
                                    colorCode = 'text-secondary';
                                } else if (orangeStatuses.includes(statusText)) {
                                    colorCode = 'text-warning';
                                } else if (poStatusesgreen.includes(statusText)) {
                                    colorCode = 'text-success';
                                } else if (redStatuses.includes(statusText)) {
                                    colorCode = 'text-danger';
                                } else if (blueStatuses.includes(statusText)) {
                                    colorCode = 'text-primary';
                                }
                                poStatusColor = `<b><span class="${colorCode}">${statusText}</span></b>`;
                                return poStatusColor;
                                break;
                        }
                    }
                    // --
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
                                    break;
                                case 'Active':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Reviewed':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Void':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                                    break;
                                case 'Undo Void':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    break;
                                case 'Back to Draft':
                                    icons = 'secondary timeline-point';
                                    addedclass = 'text-secondary';
                                    reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                                    break;
                                case 'Confirmed':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Invoice Pending':
                                    icons = 'warning timeline-point';
                                    addedclass = 'text-warning';
                                    break;
                                case 'Verify':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Rejected':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                                    break;
                                default:
                                    icons = 'primary timeline-point';
                                    addedclass = 'text-primary';
                                    break;
                            }
                            list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                                icons +
                                ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
                                addedclass + '">' + value.action +
                                '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                                '</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                                .time + '</span>' + reason + '</div></li>';
                            reason = '';
                        });
                        $(targetPosition).append(list);
                    }
                    // --
                    var ptTable = '';
                    var gblIndex = 0;
                    var ptcgblIndex = 0;
                    var prcrgblIndex = 0;
                    var i = 0;
                    var j = 0;
                    var m = 0;
                    var errorcolor = "#ffcccc";
                    var photoPlaceholder = 'https://placehold.co/120x120';
                    var idScanPlaceholder = 'https://placehold.co/150x120';
                    // --
                    function setvaluestoemptyPT() {
                        // error labels
                        $('.pt-error-label').text('');
                        // patient status label
                        $('#patientStatus').html('');
                        // text fields
                        $(".pt-text-field").val('');
                        $('#ptID').val('');
                        // select boxes
                        $('.pt-select-box').val(null).change();
                        $('.po-select-box').select2('destroy').val(null).select2();
                        //$('.pt-select-box').select2('destroy').val(null).select2();
                        // make default choices on select boxes
                        $('#reg_date').val("{{ date('Y-m-d') }}");
                        $('#status').val({{ config('dn_constants.patient_default_status') }}).change();
                        $('#country').val({{ config('dn_constants.patient_default_country') }}).change();
                        $('#language').val({{ config('dn_constants.patient_default_language') }}).change();
                        $('#nationality').val({{ config('dn_constants.patient_default_nationality') }}).change();
                        //$('#region').val({{ config('dn_constants.patient_default_city') }}).change();
                        $('#region').select2({
                            placeholder: "Select a region",
                            allowClear: true
                        });
                        $('#zone').select2({
                            placeholder: "Select a sub city",
                            allowClear: true
                        });
                        $('#region').val({{ config('dn_constants.patient_default_city') }}).trigger('change.select2');
                        // file input fields
                        $("#photo_preview").attr('src', photoPlaceholder);
                        $("#id_scan_preview").attr('src', idScanPlaceholder);
                        // reset is employee
                        if ($('#is_employee').is(':checked')) {
                            $('#is_employee').prop('checked', false);
                            toggleComponent('#search_box');
                        }
                        // --
                        $('#other_languages').select2({
                            placeholder: "- Select",
                        });
                        $("#dynamicTable tbody").empty();
                        $("#patientFormTitle").text("Add Patient Information");
                        $("#savebutton").find('span').text("Save");
                        $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                        $("#savedicon").removeClass("fa-duotone fa-pen");
                        $("#savedicon").addClass("fa-sharp fa-solid fa-floppy-disk");
                        // --
                        $('#region').removeAttr('disabled');
                        $('#zone').removeAttr('disabled');
                        $('#kebelle').removeAttr('readonly');
                    }
                    // --
                    $('body').on('click', '.patientAddButton', function() {
                        $('#patientFormModal').modal('show');
                        setvaluestoemptyPT();
                    });
                    // patient save
                    function patientSave() {
                        // error labels
                        $('.pt-error-label').text('');
                        var registerForm = $("#Register")[0];
                        var formData = new FormData(registerForm);
                        if (document.querySelector('#webcam_image').value) {
                            const base64 = document.querySelector('#webcam_image').value.split(',')[1]; // Extract base64 data
                            const binary = atob(base64);
                            const array = [];
                            for (let i = 0; i < binary.length; i++) {
                                array.push(binary.charCodeAt(i));
                            }
                            const blob = new Blob([new Uint8Array(array)], {
                                type: 'image/png'
                            });
                            formData.set('photo', blob, 'webcam_image.png');
                        }
                        var id = $('#ptID').val() || 0;
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-patient') }}",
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
                                    if (errors.title) {
                                        $('#title-error').html(errors.title[0]);
                                    }
                                    if (errors.first_name) {
                                        $('#first_name-error').html(errors.first_name[0]);
                                    }
                                    if (errors.middle_name) {
                                        $('#middle_name-error').html(errors.middle_name[0]);
                                    }
                                    if (errors.last_name) {
                                        $('#last_name-error').html(errors.last_name[0]);
                                    }
                                    if (errors.gender) {
                                        $('#gender-error').html(errors.gender[0]);
                                    }
                                    if (errors.birth_date) {
                                        $('#birth_date-error').html(errors.birth_date[0]);
                                    }
                                    if (errors.age) {
                                        $('#age-error').html(errors.age[0]);
                                    }
                                    if (errors.blood_type) {
                                        $('#blood_type-error').html(errors.blood_type[0]);
                                    }
                                    if (errors.status) {
                                        $('#status-error').html(errors.status[0]);
                                    }
                                    if (errors.primary_phone_number) {
                                        $('#primary_phone_number-error').html(errors.primary_phone_number[0]);
                                    }
                                    if (errors.secondary_phone_number) {
                                        $('#secondary_phone_number-error').html(errors.secondary_phone_number[0]);
                                    }
                                    if (errors.email) {
                                        $('#email-error').html(errors.email[0]);
                                    }
                                    if (errors.reg_date) {
                                        $('#reg_date-error').html(errors.reg_date[0]);
                                    }
                                    if (errors.drn_no) {
                                        $('#drn_no-error').html(errors.drn_no[0]);
                                    }
                                    if (errors.nationality) {
                                        $('#nationality-error').html(errors.nationality[0]);
                                    }
                                    if (errors.country) {
                                        $('#country-error').html(errors.country[0]);
                                    }
                                    if (errors.region) {
                                        $('#region-error').html(errors.region[0]);
                                    }
                                    if (errors.zone) {
                                        $('#zone-error').html(errors.zone[0]);
                                    }
                                    if (errors.kebelle) {
                                        $('#kebelle-error').html(errors.kebelle[0]);
                                    }
                                    if (errors.house_number) {
                                        $('#house_number-error').html(errors.house_number[0]);
                                    }
                                    if (errors.street_address) {
                                        $('#street_address-error').html(errors.street_address[0]);
                                    }
                                    if (errors.emergency_full_name) {
                                        $('#emergency_full_name-error').html(errors.emergency_full_name[0]);
                                    }
                                    if (errors.emergency_phone_no) {
                                        $('#emergency_phone_no-error').html(errors.emergency_phone_no[0]);
                                    }
                                    if (errors.emergency_street_address) {
                                        $('#emergency_street_address-error').html(errors.emergency_street_address[
                                            0]);
                                    }
                                    if (errors.occupation) {
                                        $('#occupation-error').html(errors.occupation[0]);
                                    }
                                    if (errors.marital_status) {
                                        $('#marital_status-error').html(errors.marital_status[0]);
                                    }
                                    if (errors.religion) {
                                        $('#religion-error').html(errors.religion[0]);
                                    }
                                    if (errors.language) {
                                        $('#language-error').html(errors.language[0]);
                                    }
                                    if (errors.photo) {
                                        $('#photo-error').html(errors.photo[0]);
                                    }
                                    if (errors.id_scan) {
                                        $('#id_scan-error').html(errors.id_scan[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    //toastrMessage('success', 'Patient is successfully saved', 'Save!');
                                    $("#patientFormModal").modal('hide');
                                    gblIndex = id === 0 ? 0 : gblIndex;
                                    var oTable = $('#ptTable').dataTable();
                                    oTable.fnDraw(false);
                                    // setminilog(response.actions, '#pt_minilog');
                                    showpaytientInformation(response.data.id);
                                } else {
                                    toastrMessage('error', response, 'Whoops');
                                }
                            }
                        });
                    }
                    // --
                    function patientsList() {
                        ptTable = $('#ptTable').DataTable({
                            responsive: true,
                            processing: true,
                            serverSide: true,
                            fixedHeader: true,
                            searchHighlight: true,
                            scrollY: 'calc(100vh - 535px)', // This automatically adjusts to screen height
                            scrollX: true,
                            scrollCollapse: true, // Important for proper height management
                            lengthMenu: [
                                [50, 100],
                                [50, 100]
                            ],
                            "pagingType": "simple",
                            language: {
                                search: '',
                                searchPlaceholder: "Search here"
                            },
                            dom: `<"row mt-75"
                                <"col-lg-12 col-xl-2"f>
                                <"col-lg-12 col-xl-10 pl-xl-75 pl-0 filters">
                                >t
                                "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4 d-flex justify-content-center'i><'col-sm-12 col-md-4 d-flex justify-content-end'p>>",
                            `,
                            ajax: {
                                url: "{{ url('list-patients') }}",
                                type: 'GET',
                                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                                complete: () => {
                                    unblockUI(cardSection);
                                    setFocus('#ptTable', gblIndex);
                                    ptTable.settings()[0].oFeatures.bServerSide = false;
                                },
                            },
                            columns: [{
                                    data: 'DT_RowIndex'
                                },
                                {
                                    data: 'patient_id',
                                    name: 'patient_id',
                                },
                                {
                                    data: 'drn_no',
                                    name: 'drn_no',
                                },
                                {
                                    data: 'first_name',
                                    name: 'first_name',
                                },
                                {
                                    data: 'phone_no1',
                                    name: 'phone_no1',
                                },
                                {
                                    data: 'gender',
                                    name: 'gender',
                                },
                                {
                                    data: 'age',
                                    name: 'age',
                                },
                                {
                                    data: 'payment_info',
                                    name: 'payment_info',
                                },
                                {
                                    data: 'reg_date',
                                    name: 'reg_date',
                                },
                                {
                                    data: 'card_status',
                                    name: 'card_status',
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
                                {
                                    data: 'phone_no2',
                                    name: 'phone_no2',
                                },
                            ],
                            columnDefs: [{
                                    targets: 12,
                                    searchable: true,
                                    visible: false
                                }, {
                                    targets: 3,
                                    render: function(data, type, row, meta) {
                                        let phoneNo1 = row['phone_no1'] ? row['phone_no1'] : '';
                                        let phoneNo2 = row['phone_no2'] ? row['phone_no2'] : '';
                                        let phones = [phoneNo1, phoneNo2];
                                        return phones.join(', ');
                                    }
                                }, {
                                    targets: 4,
                                    render: function(data, type, row, meta) {
                                        let l_name = row['last_name'] ? row['last_name'] : '';
                                        return row['first_name'] + ' ' + row['middle_name'] + ' ' + l_name;
                                    }
                                },
                                {
                                    targets: 5,
                                    render: function(data, type, row, meta) {
                                        return gender[data];
                                    }
                                },
                                {
                                    targets: 7,
                                    render: function(data, type, row, meta) {
                                        return payment_info[data];
                                    }
                                },
                                {
                                    targets: 9,
                                    render: function(data, type, row, meta) {
                                        return `<b>${setColoredStatus(data, card_status[data])}</b>`;
                                    }
                                },
                                {
                                    targets: 10,
                                    render: function(data, type, row, meta) {
                                        return `<b>${setColoredStatus(data, pt_status[data])}</b>`;
                                    }
                                },
                                {
                                    targets: 11,
                                    render: function(data, type, row, meta) {
                                        var anchor = '<a class="patientInfoButton" href="javascript:void(0)" data-id=' +
                                            data +
                                            ' title="View Patient"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
                                        return anchor;
                                    }
                                },
                            ],
                            initComplete: function() {
                                const statusOptions = {
                                    gender: {
                                        @foreach (config('dn_options.gender') as $key => $value)
                                            {{ $key }}: "{{ $value }}",
                                        @endforeach
                                    },
                                    card: {
                                        @foreach (config('dn_options.card_status') as $key => $value)
                                            {{ $key }}: "{{ $value }}",
                                        @endforeach
                                    },
                                    patient: {
                                        @foreach (config('dn_options.status') as $key => $value)
                                            {{ $key }}: "{{ $value }}",
                                        @endforeach
                                    },
                                };
                                // Create container for filters
                                const filtersContainer = $('.filters');
                                filtersContainer.css({
                                    'display': 'flex',
                                    'gap': '5px',
                                    'align-items': 'center'
                                });
                                // Function to create select picker with placeholder and fixed width
                                const createSelectPicker = (name, options, placeholder, columnIndex) => {
                                    const selectId = `select-${name}`;
                                    const select = $(`<select id="${selectId}" class="selectpicker" multiple
                                            data-actions-box="true"
                                            data-live-search="true"
                                            data-selected-text-format="count > 2"
                                            data-count-selected-text="{0} selected"
                                            title="${placeholder}">
                                    </select>
                                `).appendTo(filtersContainer);
                                    // Add status options
                                    Object.entries(options).forEach(([key, value]) => {
                                        select.append(`<option value="${key}">${value}</option>`);
                                    });
                                    // Initialize Bootstrap Select Picker with fixed width
                                    select.selectpicker({
                                        width: '250px',
                                        style: 'btn-light',
                                        //size: 5,
                                        noneSelectedText: placeholder
                                    });
                                    // Handle selection changes
                                    select.on('changed.bs.select', function() {
                                        // Update table filtering
                                        const values = $(this).val() || [];
                                        ptTable.column(columnIndex).search(values.length ? values.join('|') :
                                            '', true, false).draw();
                                    });
                                    return select;
                                };
                                // Create filters with placeholders and fixed width
                                createSelectPicker('gender', statusOptions.gender, 'Select gender', 5);
                                createSelectPicker('card', statusOptions.card, 'Select card status', 9);
                                createSelectPicker('patient', statusOptions.patient, 'Select patient status', 10);
                                // Refresh pickers to ensure proper rendering
                                $('.selectpicker').selectpicker('refresh');
                            },
                            drawCallback: function(settings) {
                                // This fires after each table redraw (including initial load)
                            }
                        });
                    }



                    function setFocus(targetTableId, index) {
                        $($(targetTableId + ' tbody > tr')[index]).addClass('selected');
                    }
                    $('#ptTable tbody').on('click', 'tr', function() {
                        $('#ptTable tbody > tr').removeClass('selected');
                        $(this).addClass('selected');
                        gblIndex = $(this).index();
                    });
                    $('#ptCardTable tbody').on('click', 'tr', function() {
                        $('#ptCardTable tbody > tr').removeClass('selected');
                        $(this).addClass('selected');
                        ptcgblIndex = $(this).index();
                    });
                    $('#relativesTable tbody').on('click', 'tr', function() {
                        $('#relativesTable tbody > tr').removeClass('selected');
                        $(this).addClass('selected');
                        prcrgblIndex = $(this).index();
                    });

                    function patientsTableRefresh() {
                        var tabletr = $('#ptTable').DataTable();
                        tabletr.search('');
                        var oTable = $('#ptTable').dataTable();
                        oTable.fnDraw(false);
                    }

                    function modalhider() {
                        $('#patientInfoModal').modal('hide');
                        var tabletr = $('#ptTable').DataTable();
                        tabletr.search('');
                        var oTable = $('#ptTable').dataTable();
                        oTable.fnDraw(false);
                    }

                    function setEmptyLabelsPT() {
                        // patient status label
                        $('#id').val('');
                        $('#patientStatusLabel').html('');
                        $('.pt-text-label').text('');
                        $('.pt-html-label').html('');
                        $("#photo_preview_label").attr('src', photoPlaceholder);
                        $('#photo_preview_label').attr('data-id', photoPlaceholder);
                        $("#id_scan_preview_label").html('N/A');
                        $("#preview_image").attr('data', '#');
                        $('.nav-tabs a[href="#basicsTab"]').tab('show');
                        $('.nav-tabs a[href="#tab1"]').tab('show');
                    }

                    function showpaytientInformation(recordId) {
                        setEmptyLabelsPT();
                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient') }}/" + recordId,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#patientInfoModal').modal('show');
                                $('.card-content').collapse('show').on({
                                    'show.bs.collapse': updateCollapseText,
                                    'hide.bs.collapse': updateCollapseText
                                });
                            },
                            success: function(response) {
                                var patient = response.patient;
                                let l_name = patient.last_name ? patient.last_name : '';
                                let patient_fullname = patient.first_name + ' ' + patient.middle_name + ' ' +
                                    l_name;
                                $('#id').val(patient.id);
                                // form po form
                                $('#patient').val(patient.id);
                                $('#patient_name').val(patient_fullname);
                                //$('#patientid').select2('destroy').val(patient.id).select2();
                                // First destroy Select2 if it exists
                                $('#patientid').select2('destroy');
                                // Get the select element
                                var select = $('#patientid');
                                // Disable all options except the one matching patient.id
                                select.find('option').each(function() {
                                    $(this).prop('disabled', $(this).val() != patient.id);
                                });
                                // Reinitialize Select2 with the modified options
                                select.val(patient.id).select2({
                                    // Optional: Add configuration if needed
                                });
                                //$('.pt-select-box').select2('destroy').val(null).select2();
                                // --
                                $('#patientStatusLabel').html("Patient ID: <b>" + patient
                                    .patient_id + "</b><br>Card Status: <b>" +
                                    setColoredStatus(patient.card_status, card_status[patient.card_status]) +
                                    "</b>");
                                $('#drnLabel').text(patient.drn_no);
                                // --
                                let photo = (patient.photo) ? '{{ env('APP_URL') }}' +
                                    patient.photo : photoPlaceholder;
                                $('#photo_preview_label').attr('src', photo);
                                $('#photo_preview_label').attr('data-id', photo);
                                // --
                                $('#status_label').html(setColoredStatus(patient.status, pt_status[patient
                                    .status]));
                                $('#layalty_status_label').text(loyalty_status[patient.loyalty_status]);
                                // --
                                $('#full_name_label').text(title[patient.title] + '. ' + patient.first_name + ' ' +
                                    patient.middle_name + ' ' + l_name);
                                $('#patient_id_label').text(patient.patient_id);
                                $('#drn_no_label').text(patient.drn_no ? patient.drn_no : 'N/A');
                                $('#gender_label').text(gender[patient.gender]);
                                $('#age_label').text(patient.age);
                                $('#birth_date_label').text(patient.birth_date ? patient.birth_date : 'N/A');
                                // ---
                                $('#reg_date_label').text(patient.reg_date);
                                $('#nationality_label').text(nationality[patient.nationality]);
                                // ---
                                let phoneNum1 = (patient.phone_no1) ? patient.phone_no1 : 'N/A';
                                let phoneNum2 = (patient.phone_no2) ? patient.phone_no2 : 'N/A';
                                let emailAddr = (patient.email) ? patient.email : 'N/A';
                                fullAddr = '';
                                fullAddr += (patient.kebelle) ? patient.kebelle : ' ';
                                fullAddr += (patient.house_no) ? patient.house_no : ' ';
                                let reg = patient.region ? region[patient.region] : 'N/A';
                                let zon = patient.zone ? zone[patient.zone] : 'N/A';
                                fullAddr += ', ' + zon + ', ' + reg + ', ' +
                                    country[patient.country];
                                let streetAddr = (patient.street_address) ? patient.street_address : 'N/A ';
                                $('#phone_no_label').html(`<i class="fa fa-phone"></i>${phoneNum1} , ${phoneNum2}`);
                                $('#email_label').html(`<i class="fa fa-envelope"></i> ${emailAddr}`);
                                $('#full_address_label').html(`<i class="fa fa-home"></i> ${fullAddr}`);
                                $('#street_address_label').html(`<i class="fa fa-map"></i> ${streetAddr}`);
                                // ---
                                if (patient.id_scan != null) {
                                    let idScan = '{{ env('APP_URL') }}' + patient.id_scan;
                                    let type = 'image';
                                    let ext = idScan.split('.')[1];
                                    if (ext == 'pdf') {
                                        type = 'pdf';
                                    }
                                    const link =
                                        `<a href='#' class='preview-link' data-type='${type}' data-src='${idScan}'>Preview</a>`;
                                    $('#id_scan_preview_label').html(link);
                                }
                                // ---
                                let emergFullname = (patient.emergency_full_name) ? patient.emergency_full_name :
                                    'N/A';
                                let emergPhoneNum = (patient.emergency_phone_no) ? patient.emergency_phone_no :
                                    'N/A';
                                let emergStreet = (patient.emergency_street_address) ? patient
                                    .emergency_street_address : 'N/A';
                                $('#emergency_full_name_label').html(`<i class="fa fa-user"></i> ${emergFullname}`);
                                $('#emergency_phone_no_label').html(`<i class="fa fa-phone"></i> ${emergPhoneNum}`);
                                $('#emergency_street_address_label').html(
                                    `<i class="fa fa-home"></i>${emergStreet}`);
                                // ---
                                $('#occupation_label').text(occupation[patient.occupation]);
                                $('#marital_status_label').text(marital_status[patient.marital_status]);
                                $('#religion_label').text((patient.religion) ? religion[patient.religion] : 'N/A');
                                $('#language_label').text(language[patient.language]);
                                var otherLanguages = patient.other_languages;
                                if (otherLanguages != null) {
                                    let otherLangs = "";
                                    const langArray = otherLanguages.map(item => language[item]);
                                    otherLangs = langArray.join(", ");
                                    $('#other_languages_label').text(otherLangs);
                                } else {
                                    $('#other_languages_label').text("N/A");
                                }
                                $('#blood_type_label').text(blood_type[patient.blood_type]);
                                $('#payment_info_label').text(payment_info[patient.payment_info]);
                                // ---
                                let ptCardURL = "patient/card/" + patient.id;
                                let previewObj = document.getElementById('cardPreviewURL');
                                let newPreviewObj = previewObj.cloneNode(true);
                                newPreviewObj.data = ptCardURL;
                                previewObj.parentNode.replaceChild(newPreviewObj, previewObj);
                                $('#cardPrintURL').attr("href", "patient/card/" + patient.id);
                                $('#cardPrintURL2').attr("href", "patient/card/" + patient.id);
                                populatePtCardTable(recordId);
                                setFocus('#ptCardTable', ptcgblIndex);
                                populateRelativesTable(response.relatives);
                                setFocus('#relativesTable', prcrgblIndex);
                                populateSponsorsTable(response.sponsors);
                                setFocus('#sponsorsTable', prcrgblIndex);
                                populateFilesTable(response.files);
                                setFocus('#filesTable', prcrgblIndex);
                                // --
                                $('#ptCardPreview').hide();
                                if (patient.card_status == {{ config('dn_constants.active_card_status') }}) {
                                    $('#ptCardPreview').show();
                                }
                                if (patient.card_status == {{ config('dn_constants.expired_card_status') }}) {
                                    $('#ptCardAddButton').show();
                                    $('#ptCardAddButton').text('Renew Card');
                                }
                                let latestCard = response.active_card;
                                if (latestCard && latestCard.expires_on) {
                                    const expiryDate = Date.parse(latestCard.expires_on);
                                    const currentDate = Date.parse(new Date().toISOString().split('T')[0]);
                                    if ((expiryDate < currentDate) && (latestCard.status ==
                                            {{ config('dn_constants.active_card_status') }})) {
                                        setExpiredPatientCard(latestCard.id);
                                    }
                                }
                                setminilog(response.actions, '#pt_minilog');
                            }
                        });
                    }
                    // --
                    $('body').on('click', '.patientInfoButton', function() {
                        var recordId = $(this).data('id');
                        showpaytientInformation(recordId);
                    });
                    // Zoom functionality
                    let currentZoom = 1;

                    function zoomPreview(factor) {
                        const object = document.querySelector('#cardPreviewURL');
                        currentZoom = factor;
                        object.style.transform = `scale(${currentZoom})`;
                        object.style.width = `${100/currentZoom}%`;
                        object.style.height = `${100/currentZoom}%`;
                    }
                    // Refresh preview
                    function refreshPreview() {
                        const object = document.querySelector('#cardPreviewURL');
                        object.data = object.data; // Reloads the content
                    }
                    // Print functionality
                    $('#patientEditButton').click(function() {
                        var id = $('#id').val();
                        setvaluestoemptyPT();
                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient') }}/" + id,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#patientInfoModal').modal('hide');
                                $('#patientFormModal').modal('show');
                                $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                                $("#savedicon").removeClass("fa-duotone fa-pen");
                                $("#savedicon").addClass("fa-duotone fa-pen");
                                $("#patientFormTitle").text("Edit Patient Information");
                                $("#savebutton").find('span').text("Update");
                                $(".pt-error-label").text("");
                            },
                            success: function(response) {
                                var valueOfElement = response.patient;
                                // $('#id').val(valueOfElement.id);
                                $('#ptID').val(valueOfElement.id);
                                $('#patient_id').val(valueOfElement.patient_id);
                                // ---
                                $('#patientStatus').html("Patient ID: <b>" + valueOfElement
                                    .patient_id + "</b><br>Card Status: <b>" + setColoredStatus(valueOfElement
                                        .card_status,
                                        card_status[valueOfElement.card_status]) + "</b>");
                                // ---
                                $('#title').val(valueOfElement.title).change();
                                $('#first_name').val(valueOfElement.first_name);
                                $('#middle_name').val(valueOfElement.middle_name);
                                $('#last_name').val(valueOfElement.last_name);
                                $('#gender').val(valueOfElement.gender).change();
                                // ---
                                $('#age').val(valueOfElement.age);
                                $('#birth_date').val(valueOfElement.birth_date);
                                $('#status').val(valueOfElement.status).change();
                                $('#blood_type').val(valueOfElement.blood_type).change();
                                $('#nationality').val(valueOfElement.nationality).change();
                                $('#reg_date').val(valueOfElement.reg_date);
                                $('#drn_no').val(valueOfElement.drn_no);
                                $('#primary_phone_number').val(valueOfElement.phone_no1);
                                $('#secondary_phone_number').val(valueOfElement.phone_no2);
                                $('#email').val(valueOfElement.email);
                                $('#country').val(valueOfElement.country).change();
                                $('#region').val(valueOfElement.region);
                                // --
                                let zoneItem = valueOfElement.zone;
                                fetchSubcities(valueOfElement.region, zoneItem, setSelected);
                                $('#kebelle').val(valueOfElement.kebelle);
                                $('#house_number').val(valueOfElement.house_no);
                                $('#street_address').val(valueOfElement.street_address);
                                $('#emergency_full_name').val(valueOfElement.emergency_full_name);
                                $('#emergency_phone_no').val(valueOfElement.emergency_phone_no);
                                $('#emergency_street_address').val(valueOfElement.emergency_street_address);
                                // ---
                                $('#occupation').val(valueOfElement.occupation).change();
                                $('#marital_status').val(valueOfElement.marital_status).change();
                                $('#religion').val(valueOfElement.religion).change();
                                $('#language').val(valueOfElement.language).change();
                                // ---
                                var otherLanguages = valueOfElement.other_languages;
                                if (otherLanguages != null) {
                                    var otherLangs = "";
                                    for (var index in language) {
                                        let item = language[index];
                                        otherLangs +=
                                            `<option value="${index}" ${otherLanguages.includes(index) ? "selected" : ""}>${item}</option>`;
                                    }
                                    $('#other_languages').html(otherLangs);
                                }
                                // ---
                                if (valueOfElement.photo !== null) {
                                    $('#photo_preview').attr("src", "{{ env('APP_URL') }}" + valueOfElement
                                        .photo);
                                    $('#photo_temp').val(valueOfElement.photo);
                                }
                                if (valueOfElement.id_scan !== null) {
                                    $('#id_scan_preview').attr("src", "{{ env('APP_URL') }}" + valueOfElement
                                        .id_scan);
                                    $('#id_scan_temp').val(valueOfElement.id_scan);
                                }
                            }
                        });
                    });

                    function populatePtCardTable(patientId) {
                        // Initialize DataTable with Ajax
                        const ptCardTable = $('#ptCardTable').DataTable({
                            responsive: true,
                            processing: true,
                            serverSide: true,
                            fixedHeader: true,
                            searchHighlight: true,
                            destroy: true,
                            autoWidth: false,
                            lengthMenu: [
                                [6, 10],
                                [6, 10]
                            ],
                            pagingType: "simple",
                            language: {
                                search: '',
                                searchPlaceholder: "Search Here"
                            },
                            dom: '<"row mt-75"' +
                                '<"col-lg-12 col-xl-6" f>' +
                                '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                                '>t' +
                                '<"d-flex justify-content-between mx-2 row mb-1"' +
                                '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                                '<"col-sm-12 col-md-3"p>' +
                                '>',
                            buttons: [{
                                    text: '<i class="fa-solid fa-rotate"></i><span class="refresh-text sr-only">Refresh</span>',
                                    className: `text-info btn btn-sm`,
                                    action: function() {
                                        /* Button action */
                                        ptCardTable.ajax.reload(null, false); // false means don't reset paging
                                    },
                                    init: function(api, node) {
                                        if (!@json(auth()->user()->can('Creditnote-Add'))) {
                                            $(node).hide();
                                        }
                                    }
                                },
                                @can('Patient-Card-New/Renew')
                                    {
                                        text: 'Generate/Renew Card',
                                        className: 'btn btn-info btn-sm',
                                        attr: {
                                            id: 'ptCardAddButton',
                                            style: 'display: none;'
                                        },
                                    }
                                @endcan
                            ],
                            ajax: {
                                url: "{{ url('patient-cards') }}",
                                type: 'GET',
                                data: {
                                    patient_id: patientId
                                },
                                dataSrc: function(json) {
                                    $('#num_of_cards').val(json.recordsTotal);
                                    return json.data;
                                },
                                beforeSend: function() {
                                    blockUI(cardSection, 'Loading Patient Cards...');
                                },
                                complete: function() {
                                    unblockUI(cardSection);
                                }
                            },
                            columns: [{
                                    data: 'DT_RowIndex'
                                },
                                {
                                    data: 'order_id',
                                    name: 'order_id'
                                },
                                {
                                    data: 'payment_status',
                                    name: 'payment_status'
                                },
                                {
                                    data: 'card_type',
                                    name: 'card_type'
                                },
                                {
                                    data: 'issued_on',
                                    name: 'issued_on'
                                },
                                {
                                    data: 'expires_on',
                                    name: 'expires_on'
                                },
                                {
                                    data: 'status',
                                    name: 'status'
                                },
                                {
                                    data: 'invoice_no',
                                    name: 'invoice_no'
                                },
                                {
                                    data: 'payment_type',
                                    name: 'payment_type'
                                },
                                {
                                    data: 'invoice_status',
                                    name: 'invoice_status'
                                },
                                {
                                    data: 'card_id',
                                    name: 'card_id'
                                },
                            ],
                            columnDefs: [{
                                    targets: 1,
                                    render: function(data, type, row, meta) {
                                        const canViewPaymentOrder =
                                            {{ auth()->user()->can('Payment-Order-View') ? 'true' : 'false' }};
                                        if (data && !['N/A', 'n/a'].includes(data) && canViewPaymentOrder) {
                                            return `<a href="javascript:void(0);" class="view-order" data-card-id="${row.card_id}" data-order-id="${row.payment_id}"><u>${data}</u></a>`;
                                        }
                                        return data || '';
                                    }
                                },
                                {
                                    targets: 2,
                                    render: function(data, type, row, meta) {
                                        return paymentOrdersetColoredStatus(row.status, row.payment_status,
                                            payment_order_status[row.payment_status]);
                                    }
                                },
                                {
                                    targets: 3,
                                    render: function(data, type, row, meta) {
                                        return card_type[data] || '';
                                    }
                                },
                                {
                                    targets: 6,
                                    render: function(data, type, row, meta) {
                                        return `<b>${setColoredStatus(data, card_status[data])}</b>`;
                                    }
                                },
                                {
                                    targets: 7,
                                    render: function(data, type, row, meta) {
                                        return (data && !['N/A', 'n/a'].includes(data)) ? `<a href="javascript:void(0);" class="view-invoice" data-invoice-no="${data}"><u>${data}</u></a>` : 'N/A';
                                    }
                                },
                                {
                                    targets: 8,
                                    render: function(data, type, row, meta) {
                                        return payment_type[data] || '';
                                    }
                                },
                                {
                                    targets: 9,
                                    render: function(data, type, row, meta) {
                                        return `<b>${setColoredStatus(data, invoice_status[data])}</b>`;
                                    }
                                },
                                {
                                    targets: 10,
                                    render: function(data, type, row, meta) {
                                        return `<a data-id="${row.card_id}" data-po="${row.payment_id}"data-haveinvoice="${row.waitingno}" class="ptCardInfoButton text-info">
                                        <i class="fa fa-sharp fa-regular fa-circle-info fa-xl"></i></a>`;
                                    }
                                },
                            ],
                            drawCallback: function(settings) {
                                let api = this.api();
                                let rows = api.rows({
                                    page: 'current'
                                }).nodes();
                                let last = null;
                                api.column(1, {
                                    page: 'current'
                                }).data().each(function(group, i) {
                                    if (last === group) {
                                        $(rows).eq(i).find("td:eq(1)").hide(); // remove duplicate cell
                                    } else {
                                        let count = api
                                            .column(1, {
                                                page: 'current'
                                            })
                                            .data()
                                            .filter(val => val === group).length;
                                        if (count > 1) {
                                            $(rows).eq(i).find("td:eq(1)").attr("rowspan", count);
                                        }
                                        last = group;
                                    }
                                });
                            },
                            initComplete: function() {
                                // Update button visibility after initial load
                                const api = this.api();
                                api.ajax.reload(function(json) {
                                    const voidCardStatus = {{ Config('dn_constants.void_card_status') }};
                                    const naCardStatus = {{ Config('dn_constants.no_card_status') }};
                                    const expiredCardStatus = {{ Config('dn_constants.expired_card_status') }};
                                    const firstRecord = json.data && json.data.length > 0 ? json.data[0] : null;
                                    if (json.recordsTotal === 0) {
                                        $('#ptCardAddButton').show().text('Add New Card');
                                        $('#pcardexampleModalScrollableTitle').text('Generate Patient Card');
                                    } else if (firstRecord && firstRecord.status == voidCardStatus || firstRecord
                                        .status == naCardStatus || firstRecord.status == expiredCardStatus) {
                                        $('#ptCardAddButton').show().text('Renew Card');
                                    } else {
                                        $('#ptCardAddButton').text('Add New Card');
                                    }
                                    $('#pcardexampleModalScrollableTitle').text(
                                        json.recordsTotal === 0 ? 'Generate Patient Card' : 'Edit Patient Card'
                                    );
                                }, false); // false means don't reset paging
                            }
                        });
                        return ptCardTable;
                    }
                    $('#ptCardTableBody').on('click', '.view-order', function() {
                        const orderId = $(this).data('order-id');
                        const cardId = $(this).data('card-id');
                        const patientid = $(this).data('card-id');
                        $('#percentamounthidden').val('0');
                        $('#creditpercentamounthidden').val('0');
                        //updatePaymentCardtables();
                        viewOrderDetails(orderId, cardId);
                    });
                    $('#ptCardTableBody').on('click', '.view-invoice', function() {
                        const invoiceNo = $(this).data('invoice-no');
                    });
                    function viewOrderDetails(orderId, cardId) {
                        $('#splitrowinfo').hide();
                        $.ajax({
                            type: "GET",
                            url: `{{ url('payment-order') }}/paymentorder/ ${orderId}`,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#paymentinformationmodal').modal('show');
                                $('#pocardid').val(cardId);
                            },
                            success: function(response) {
                                var paymentOrder = response.payment_order;
                                var serviceList = paymentOrder.items;
                                var patient = paymentOrder.patient;
                                var invoiceTo = paymentOrder.invoice_to ? paymentOrder.invoice_to : null;

                                let invoice = paymentOrder.invoice == null ? 'N/A' : paymentOrder.invoice.status;
                                let invarrray = invoice == 'N/A' ? invoice : invoice_status[invoice];
                                // --
                                $('#poID').val(paymentOrder.id);
                                $('#po_order_id_label-top').html(`<b>${paymentOrder.order_id}</b>`);
                                $('#po_order_id_label').text(paymentOrder.order_id);
                                // --
                                let l_name = patient.last_name ? patient.last_name : '';
                                let patient_fullname = patient.first_name + ' ' + patient.middle_name + ' ' +
                                    l_name;
                                $('#po_patient_id_label').text(patient.patient_id);
                                $('#po_patient_name_label').text(patient_fullname);
                                $('#po_gender_label').text(gender[patient.gender]);
                                $('#po_phone_no_label').text(patient.phone_no1);
                                $('#infoholdthispayment').data('info-payment-id', paymentOrder.hold_this_payment).prop(
                                    'checked', paymentOrder.hold_this_payment);
                                // --
                                // $('#po_waiting_no_label').text(paymentOrder.waiting_no);
                                $('#po_order_date_label').text(paymentOrder.order_date);
                                $('#po_order_status_label').html(
                                    `<b>${headerpaymentordersetColoredStatus(paymentOrder.status,payment_order_status[paymentOrder.status])}</b>`
                                );
                                $('#po_remark_label').text(paymentOrder.remark);
                                // --
                                $('#po_customer_code_label').text(invoiceTo ? invoiceTo.Code : 'N/A');
                                $('#po_customer_name_label').text(invoiceTo ? invoiceTo.Name : 'N/A');
                                $('#po_tin_no_label').text(invoiceTo ? invoiceTo.TinNumber : 'N/A');

                                $('#po_order_invoice_type_label').html(
                                    `<b>${(payment_type[paymentOrder.invoice_type])}</b>`);
                                $('#po_order_invoice_status_label').html(`<b>${setColoredStatus(invoice,invarrray)}</b>`);
                                // Destroy existing DataTable instance if initialized
                                if ($.fn.DataTable.isDataTable('#poItems')) {
                                    $('#poItems').DataTable().destroy();
                                }
                                // Populate services table
                                const tbody = $('#poItems tbody');
                                tbody.empty();
                                $.each(paymentOrder.items, function(index, item) {
                                    const row = $('<tr>');
                                    // Get service details (you may need to adjust this based on your actual service data structure)
                                    const serviceDetails = getServiceDetails(item
                                        .item_id); // You'll need to implement this
                                    row.append(`<td>${index + 1}</td>`);
                                    row.append(`<td>${serviceDetails.category || ''}</td>`);
                                    row.append(`<td>${serviceDetails.name || ''}</td>`);
                                    row.append(`<td>${serviceDetails.code || ''}</td>`);
                                    row.append(`<td>${item.qty}</td>`);
                                    row.append(`<td>${parseFloat(item.unit_price).toFixed(2)}</td>`);
                                    row.append(`<td>${item.discount ? item.discount : ''}</td>`);
                                    row.append(`<td>${parseFloat(item.total_price).toFixed(2)}</td>`);
                                    tbody.append(row);
                                });
                                // Reinitialize DataTable
                                $('#poItems').DataTable({
                                    responsive: true,
                                    processing: true,
                                    searching: true,
                                    paging: false,
                                    info: false,
                                    searchHighlight: true,
                                    "pagingType": "simple",
                                    language: {
                                        search: '',
                                        searchPlaceholder: "Search here"
                                    },
                                    dom: '<"row mt-75"' +
                                        '<"col-lg-12 col-xl-6" f>' +
                                        '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"' +
                                        '<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                                        '>t' +
                                        '<"d-flex justify-content-between mx-2 row mb-1"' +
                                        '<"col-sm-12 col-md-3"i>' +
                                        '<"col-sm-12 col-md-6">' +
                                        '<"col-sm-12 col-md-3"p>' +
                                        '>',
                                    buttons: [],
                                });
                                // Populate summary section
                                $('#po-sub-total-label').text(numformat(paymentOrder.sub_total.toFixed(2)));
                                // --
                                $('#grandTotalLabelBox').hide();
                                $('#netPayLabelBox').hide();
                                if (paymentOrder.grand_total) {
                                    $('#po-grand-total-label').text(numformat(paymentOrder.grand_total.toFixed(2)));
                                }
                                $('#discountLabelBox').hide();
                                if (paymentOrder.total_discount) {
                                    $('#discountLabelBox').show();
                                    $('#po-total-discount-label').text(numformat(paymentOrder.total_discount.toFixed(2)));
                                }
                                $('#taxLabelBox').hide();
                                if (paymentOrder.have_invoice) {
                                    $('#taxLabelBox').show();
                                    $('#grandTotalLabelBox').show();
                                    $('#po-tax-label').text(numformat(paymentOrder.tax.toFixed(2)));
                                }
                                $('#withholdLabelBox').hide();
                                if (paymentOrder.withhold) {
                                    $('#withholdLabelBox').show();
                                    $('#netPayLabelBox').show();
                                    $('#po-withhold-label').text(numformat(paymentOrder.withhold.toFixed(2)));
                                }
                                $('#vatLabelBox').hide();
                                if (paymentOrder.vat) {
                                    $('#vatLabelBox').show();
                                    $('#netPayLabelBox').show();
                                    $('#poVatLabel').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                                    $('#po-vat-label').text(numformat(paymentOrder.vat.toFixed(2)));
                                }
                                $('#po-net-pay-label').text(numformat(paymentOrder.net_pay.toFixed(2)));
                                $('#po-service-count-label').text(paymentOrder.no_of_services);
                                // ---
                                if (paymentOrder.invoice_type == {{ config('dn_constants.cash_credit_payment_type') }}) {
                                    $('#splitrowinfo').slideToggle('fast');
                                    $('#creditdata').html(`<b>${parseFloat(paymentOrder.credit_amount).toFixed(2)} %</b>`);
                                    $('#cashdata').html(`<b>${parseFloat(paymentOrder.cash_amount).toFixed(2)} %</b>`);
                                    calaculateCreditAmountLabel(parseFloat(paymentOrder.sub_total).toFixed(2), parseFloat(
                                            paymentOrder.credit_amount).toFixed(2), parseFloat(paymentOrder.cash_amount)
                                        .toFixed(2));
                                } else {
                                    $('#splitrowinfo').slideUp('fast');
                                }
                                showPaymentOrderActionButtons(paymentOrder.status, paymentOrder.hold_this_payment);
                                if (paymentOrder.invoice) {
                                    $('.flActionButtons').hide();
                                }
                                // --
                                setPaymentOrderminilog(response.actions, '#po_minilog');
                            }
                        });
                    }

                    function calaculateCreditAmountLabel(subtotal, creditpercent, cashpercent) {
                        let TaxRate = 0;
                        let cashamount = parseFloat(subtotal) * parseFloat(cashpercent) / 100;
                        let cashtaxamount = (parseFloat(cashamount) * parseFloat(TaxRate)) / 100;
                        let grandtotal = parseFloat(cashamount) + parseFloat(cashtaxamount);

                        let creditamount = (parseFloat(subtotal) * parseFloat(creditpercent)) / 100;
                        let credittaxamount = (parseFloat(creditamount) * parseFloat(TaxRate)) / 100;
                        let creditgrandtotal = parseFloat(creditamount) + parseFloat(credittaxamount);
                        // --- cash
                        $(`#infocashsubtotalLbl`).html(`<b>${numformat(cashamount.toFixed(2))}</b>`);
                        $(`#infocashtaxLbl`).html(`<b>${numformat(cashtaxamount.toFixed(2))}</b>`);
                        $(`#infocashgrandtotalLbl`).html(`<b>${numformat(grandtotal.toFixed(2))}</b>`);
                        // --- Credit
                        $(`#infocreditsubtotalLbl`).html(`<b>${numformat(creditamount.toFixed(2))}</b>`);
                        $(`#infocredittaxLbl`).html(`<b>${numformat(credittaxamount.toFixed(2))}</b>`);
                        $(`#infocreditgrandtotalLbl`).html(`<b>${numformat(creditgrandtotal.toFixed(2))}</b>`);
                    }

                    function headerpaymentordersetColoredStatus(statusCode, statusText) {
                        let coloredStatus = '';
                        let colorCode = '';
                        let blackStatuses = ['Draft', 'Hold', 'N/A'];
                        let orangeStatuses = [
                            "Undo Void",
                            "Pending Invoice",
                            "Submitted",
                            "Back to Draft",
                            invoice_status[{{ config('dn_constants.pending_invoice_status') }}],
                        ];
                        let greenStatuses = [
                            payment_order_status[{{ config('dn_constants.completed_payment_order_status') }}],
                            "Active",
                            // "Verified",
                            invoice_status[{{ config('dn_constants.confirmed_invoice_status') }}],
                        ];
                        let redStatuses = [
                            "Void",
                            "Inactive",
                            "Expired",
                        ];
                        let blueStatuses = [
                            payment_order_status[{{ config('dn_constants.inprogress_payment_order_status') }}],
                            invoice_status[{{ config('dn_constants.verified_invoice_status') }}],
                        ];
                        if (blackStatuses.includes(statusText)) {
                            colorCode = 'text-secondary';
                        } else if (orangeStatuses.includes(statusText)) {
                            colorCode = 'text-warning';
                        } else if (greenStatuses.includes(statusText)) {
                            colorCode = 'text-success';
                        } else if (redStatuses.includes(statusText)) {
                            colorCode = 'text-danger';
                        } else if (blueStatuses.includes(statusText)) {
                            colorCode = 'text-primary';
                        }
                        coloredStatus = `<span class="${colorCode}">${statusText}</span>`;
                        return coloredStatus;
                    }

                    function setPaymentOrderminilog(actions, targetPosition) {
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
                                    break;
                                case 'Active':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Reviewed':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Void':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                                    break;
                                case 'Undo Void':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    break;
                                case 'Back to Draft':
                                    icons = 'secondary timeline-point';
                                    addedclass = 'text-secondary';
                                    reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
                                    break;
                                case 'Confirmed':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Invoice Pending':
                                    icons = 'warning timeline-point';
                                    addedclass = 'text-warning';
                                    break;
                                case 'Verify':
                                    icons = 'success timeline-point';
                                    addedclass = 'text-success';
                                    break;
                                case 'Rejected':
                                    icons = 'danger timeline-point';
                                    addedclass = 'text-danger';
                                    reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                                    break;
                                case 'In Progress':
                                    icons = 'primary timeline-point';
                                    addedclass = 'text-primary';
                                    break;
                                default:
                                    icons = 'primary timeline-point';
                                    addedclass = 'text-primary';
                                    break;
                            }
                            list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                                icons +
                                ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
                                addedclass + '">' + value.action +
                                '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                                '</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                                .time + '</span>' + reason + '</div></li>';
                            reason = '';
                        });
                        $(targetPosition).append(list);
                        setTimeout(function() {
                            $(targetPosition).parent().scrollTop(0)
                        }, 200);
                    }
                    function showPaymentOrderActionButtons(recStatus, holdThisPayment) {
                        $('.flActionButtons').hide();
                        // $('#paymentOrderVoidButton').show();
                        const editableStatuses = [
                            {{ config('dn_constants.draft_payment_order_status') }},
                            {{ config('dn_constants.returned_from_waiting_payment_order_status') }}
                        ];
                        if (editableStatuses.includes(recStatus)) {
                                ['#paymentOrderEditButton', '#paymentOrderVoidButton', '#paymentOrderInvoiceButton']
                                .forEach(selector => $(selector).show());
                            }
                                            const showActionStatuses = [{{ config('dn_constants.waiting_payment_order_status') }},
                                {{ config('dn_constants.completed_payment_order_status') }}
                            ];
                            if (showActionStatuses.includes(recStatus)) {
                                $('#paymentOrderBackToDraftButton, #paymentOrderVoidButton').show();
                            }
                            const voidStatus = [{{ config('dn_constants.void_payment_order_status') }}];
                            if(voidStatus.includes(recStatus)){
                                $('#paymentOrderUndoVoidButton').show();
                            }
                        // if (recStatus == {{ config('dn_constants.draft_payment_order_status') }} ||
                        //     recStatus == {{ config('dn_constants.hold_payment_order_status') }}) {
                        //     $('#paymentOrderEditButton').show();
                        //     $('#paymentOrderVoidButton').show();
                        //     $('#paymentOrderInvoiceButton').show();
                        //     // Only show invoice button if NOT on hold
                        //     // if (!holdThisPayment || holdThisPayment == 0) {
                        //     // }
                        // } else if (recStatus == {{ config('dn_constants.waiting_payment_order_status') }} ||
                        //     recStatus == {{ config('dn_constants.completed_payment_order_status') }}) {
                        //     $('#paymentOrderBackToDraftButton').show();
                        //     $('#paymentOrderVoidButton').show();
                        // } else if (recStatus == {{ config('dn_constants.void_payment_order_status') }}) {
                        //     $('#paymentOrderUndoVoidButton').show();
                        //     $('#paymentOrderVoidButton').hide();
                        // }
                    }
                    $('#paymentOrderEditButton').click(function() {
                        var id = $('#poID').val();
                        $("#paymentOrderFormTitle").text("Edit Payment Order");
                        $('#splitrow').hide();
                        $('#creditpercentamount-error').html('');
                        $('#percentamount-error').html('');
                        $('#percentamounthidden').val('0');
                        $('#creditpercentamounthidden').val('0');
                        $.ajax({
                            type: "GET",
                            url: `{{ url('payment-order') }}/paymentorder/ ${id}`,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#paymentinformationmodal').modal('hide');
                                $('#poFormModal').modal('show');
                                $("#posavedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                                $("#posavedicon").removeClass("fa-duotone fa-pen");
                                $("#posavedicon").addClass("fa-duotone fa-pen");
                                $("#pofileSaveButton").find('span').text("Update");
                            },
                            success: function(response) {
                                var paymentOrder = response.payment_order;
                                var patient = paymentOrder.patient;
                                var invoiceTo = paymentOrder.invoice_to;
                                // ---
                                $('#po_order_id').html(`<b>${paymentOrder.order_id}</b>`);
                                $('#po_order_status').html(
                                    `<b>${setColoredStatus(paymentOrder.status, payment_order_status[paymentOrder.status])}</b>`
                                );
                                // --
                                $('#paymentOrderID').val(paymentOrder.id);
                                // ---
                                // Populate services table
                                let savedServices = paymentOrder.items;
                                populateServicesTable(savedServices);
                                // ---
                                $('#patient').val(patient.id).change();
                                $('#invoice_to').val(invoiceTo ? invoiceTo.id : null).change();
                                updateSelect2('#invoice_type', paymentOrder.invoice_type, false);
                                $('#remark').val(paymentOrder.remark);
                                const invoiceStatus = parseInt(paymentOrder.have_invoice) === 1 ?
                                    {{ config('dn_constants.has-invoice') }} :
                                    {{ config('dn_constants.has-no-invoice') }};
                                $('#have_invoice').val(invoiceStatus);
                                $('#holdthispayment').data('payment-id', paymentOrder.hold_this_payment).prop(
                                    'checked', paymentOrder.hold_this_payment);
                                // ---
                                $('#sub-total').val(paymentOrder.sub_total);
                                $('#tax').val(paymentOrder.tax);
                                $('#grand-total').val(paymentOrder.grand_total);
                                $('#discountBox').hide();
                                if (paymentOrder.total_discount) {
                                    $('#discountBox').show();
                                    $('#total-discount').val(parseFloat(paymentOrder.total_discount).toFixed(2));
                                }
                                $('#withholdBox').hide();
                                $('#vatBox').hide();
                                if (paymentOrder.withhold) {
                                    $('#withholdBox').show();
                                    $('#withhold').val(paymentOrder.withhold);
                                }
                                if (paymentOrder.vat) {
                                    $('#vatBox').show();
                                    $('#vatRateLabel').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                                    $('#vat').val(paymentOrder.vat);
                                }
                                $('#net-pay').val(paymentOrder.net_pay);
                                $('#service-count').val(paymentOrder.service_count);

                                if (paymentOrder.invoice_type ==
                                    {{ config('dn_constants.cash_credit_payment_type') }}) {
                                    $('#splitrow').slideToggle('fast');
                                    calaculateCreditAmountforEdit(parseFloat(paymentOrder.sub_total).toFixed(2),
                                        parseFloat(paymentOrder.credit_amount).toFixed(2), parseFloat(
                                            paymentOrder.cash_amount)
                                        .toFixed(2));
                                } else {
                                    $('#splitrow').slideUp('fast');
                                }
                            }
                        });
                    });

                    function updateSelect2(selector, value, disableOtherOptions = false) {
                        $(selector).select2('destroy').val(value).select2();
                        if (disableOtherOptions) {
                            $(`${selector} option[value!="${value}"]`).prop('disabled', true);
                        }
                    }

                    function calaculateCreditAmountforEdit(subtotal, creditpercent, cashpercent) {
                        let TaxRate = 0;
                        let cashamount = parseFloat(subtotal) * parseFloat(cashpercent) / 100;
                        let cashtaxamount = (parseFloat(cashamount) * parseFloat(TaxRate)) / 100;
                        let grandtotal = parseFloat(cashamount) + parseFloat(cashtaxamount);

                        let creditamount = (parseFloat(subtotal) * parseFloat(creditpercent)) / 100;
                        let credittaxamount = (parseFloat(creditamount) * parseFloat(TaxRate)) / 100;
                        let creditgrandtotal = parseFloat(creditamount) + parseFloat(credittaxamount);
                        // --- cash
                        $('#percentamount').val(cashpercent);
                        $('#creditpercentamount').val(creditpercent);

                        $('#percentamounthidden').val(cashpercent);
                        $('#creditpercentamounthidden').val(creditpercent);

                        $(`#cashsubtotalLbl`).html(`<b>${numformat(cashamount.toFixed(2))}</b>`);
                        $(`#cashtaxLbl`).html(`<b>${numformat(cashtaxamount.toFixed(2))}</b>`);
                        $(`#cashgrandtotalLbl`).html(`<b>${numformat(grandtotal.toFixed(2))}</b>`);
                        // --- Credit
                        $(`#creditsubtotalLbl`).html(`<b>${numformat(creditamount.toFixed(2))}</b>`);
                        $(`#credittaxLbl`).html(`<b>${numformat(credittaxamount.toFixed(2))}</b>`);
                        $(`#creditgrandtotalLbl`).html(`<b>${numformat(creditgrandtotal.toFixed(2))}</b>`);

                    }

                    function populateServicesTable(items) {
                        const tbody = $('#services-table tbody');
                        tbody.empty();
                        if (items.length === 0) {
                            PaymentorderaddNewRow(); // Add one empty row if no services exist
                            return;
                        }
                        $.each(items, function(index, item) {
                            // Add new row
                            PaymentorderaddNewRow();
                            // Get the newly added row (last row)
                            const row = $('#services-table tbody tr:last');
                            // Get service details
                            const serviceDetails = getServiceDetails(item.item_id);
                            // Populate the row with saved data
                            populateRowWithServiceData(row, item, serviceDetails);
                        });
                        // Add one empty row at the end for new entries
                        // addNewRow();
                    }

                    function populateRowWithServiceData(row, item, serviceDetails) {
                        // Set category
                        row.find('.category').val(serviceDetails.category_id).trigger('change');
                        // After a small delay (to allow category change to process), set service
                        setTimeout(() => {
                            row.find('.service').val(item.item_id).trigger('change');
                            // Set other fields
                            row.find('.quantity').val(item.qty || 1);
                            //row.find('.discount').val(item.discount || 0);
                            row.find('.discount').val(item.discount !== null && item.discount !== undefined && item.discount >
                                0 ? item.discount : '');
                            // These will be set automatically by the service change event
                            // but we set them directly if needed
                            if (serviceDetails.code) {
                                row.find('.code').val(serviceDetails.code);
                            }
                            if (item.unit_price) {
                                row.find('.unit-price').val(parseFloat(item.unit_price).toFixed(2));
                            }
                            if (item.total_price) {
                                row.find('.total').val(parseFloat(item.total_price).toFixed(2));
                            }
                            // Trigger calculation
                            calculateTotal(row);
                            PaymentordercalculateSummary();
                        }, 100);
                    }
                    $('#paymentOrderInvoiceButton').click(async function() {
                        if (await showAlertConfirmationModal('', '', "Send to Invoice")) {
                            let recID = $('#poID').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('invoice-payment-order') }}/" + recID,
                                processData: false, // Prevent jQuery from processing the data
                                contentType: false, // Prevent jQuery from setting the content-type
                                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                                complete: () => {
                                    unblockUI(cardSection);
                                },
                                error: function(response) {
                                    var errors = response.responseJSON.errors;
                                    if (errors) {
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success','Payment order is successfully Sent to Invoice', 'Invoice!');
                                        // paymentOrderTableRefresh();
                                        updatePaymentCardtables();
                                        //$("#paymentinformationmodal").modal('hide');
                                        let cardId = $('#pocardid').val() || 0;
                                        viewOrderDetails(recID, cardId);
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#paymentOrderBackToDraftButton').click(async function() {
                        if (await paymentOrdershowConfirmationModal("Back to Draft Payment Order", true)) {
                            let recID = $('#poID').val();
                            let reason = $('#paymentOrderconfirm_reason').val();
                            $.ajax({
                                type: "put",
                                url: `{{ url('back-to-draft-payment-order') }}/paymentorder/${recID}  ?&reason=${reason}`,
                                processData: false, // Prevent jQuery from processing the data
                                contentType: false, // Prevent jQuery from setting the content-type
                                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                                complete: () => {
                                    unblockUI(cardSection);
                                },
                                error: function(response) {
                                    var errors = response.responseJSON.errors;
                                    if (errors) {
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Payment order is successfully Back to Draft', 'Back to Draft!');
                                        // paymentOrderTableRefresh();
                                        updatePaymentCardtables();
                                        //$("#paymentinformationmodal").modal('hide');
                                        let cardId = $('#pocardid').val() || 0;
                                        viewOrderDetails(recID, cardId);
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#paymentOrderVoidButton').click(async function() {
                        if (await paymentOrdershowConfirmationModal("Void Payment Order", true)) {
                            let recID = $('#poID').val();
                            let reason = $('#paymentOrderconfirm_reason').val();
                            $.ajax({
                                type: "delete",
                                url: "{{ url('void-payment-order') }}/" + recID + "?&reason=" + reason,
                                processData: false, // Prevent jQuery from processing the data
                                contentType: false, // Prevent jQuery from setting the content-type
                                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                                complete: () => {
                                    unblockUI(cardSection);
                                },
                                error: function(response) {
                                    var errors = response.responseJSON.errors;
                                    if (errors) {
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Payment order is successfully void', 'Void!');
                                        // paymentOrderTableRefresh();
                                        //$("#paymentinformationmodal").modal('hide');
                                        updatePaymentCardtables();
                                        let cardId = $('#pocardid').val() || 0;
                                        viewOrderDetails(recID, cardId);
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#paymentOrderUndoVoidButton').click(async function() {
                        if (await showAlertConfirmationModal('', "Undo Void Payment Order", '')) {
                            let recID = $('#poID').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('undovoid-payment-order') }}/" + recID,
                                processData: false, // Prevent jQuery from processing the data
                                contentType: false, // Prevent jQuery from setting the content-type
                                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                                complete: () => {
                                    unblockUI(cardSection);
                                },
                                error: function(response) {
                                    var errors = response.responseJSON.errors;
                                    if (errors) {
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Payment is successfully undo void', 'Undo Void!');
                                        // paymentOrderTableRefresh();
                                        //$("#paymentinformationmodal").modal('hide');
                                        updatePaymentCardtables();
                                        let cardId = $('#pocardid').val() || 0;
                                        viewOrderDetails(recID, cardId);
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });

                    function paymentOrdershowConfirmationModal(title, reason = false) {
                        return new Promise((resolve) => {
                            // Update the modal title
                            // $('#confirmationModal .modal-title').text(`${title}`);
                            $('#paymentOrderconfirmButton').text(`${title}`);
                            $('#paymentOrderreason_box').hide();
                            $('#paymentOrderconfirm_reason').val("");
                            $('#paymentOrderconfirm_reason-error').text("");
                            if (reason) {
                                $('#paymentOrderreason_box').show();
                            }
                            // Show the modal
                            $('#paymentOrderconfirmationModal').modal('show');
                            // Handle Confirm button click
                            $('#paymentOrderconfirmButton').off('click').on('click', function() {
                                if (reason && $('#paymentOrderconfirm_reason').val() == "") {
                                    $('#paymentOrderconfirm_reason-error').text("Reason is required.");
                                    return false;
                                }
                                $('#paymentOrderconfirmationModal').modal('hide'); // Hide the modal
                                resolve(true); // Resolve with true
                            });
                            // Handle Cancel button click
                            $('#paymentOrdercancelButton').off('click').on('click', function() {
                                $('#paymentOrderconfirmationModal').modal('hide'); // Hide the modal
                                resolve(false); // Resolve with false
                            });
                        });
                    }

                    function showAlertConfirmationModal(title, message, btnText) {
                        return new Promise((resolve) => {
                            // Update the modal title, message, button text
                            swal.fire({
                                title: title ? title : 'Confirm',
                                icon: 'question',
                                html: message ? message : 'Are you sure to proceed?',
                                showCancelButton: !0,
                                allowOutsideClick: false,
                                confirmButtonClass: "btn-info",
                                // confirmButtonId: "alertConfirmButton",
                                confirmButtonText: btnText ? btnText : 'Confirm',
                                cancelButtonText: "Cancel",
                                cancelButtonClass: "btn-danger",
                                // cancelButtonId: "alertCancelButton",
                                reverseButtons: !0
                            }).then(function(result) {
                                if (result.isConfirmed) {
                                    resolve(true); // Resolve with true
                                } else {
                                    resolve(false); // Resolve with false
                                }
                            });
                        });
                    }

                    function updatePaymentCardtables() {
                        let id = $('#id').val();
                        let parsedId = parseInt(id, 10); // Parse to base-10 integer
                        if (isNaN(parsedId) || parsedId === 0) {
                            toastrMessage('error', 'Patient ID is missing or invalid', 'Error');
                            return;
                        }
                        $.ajax({
                            type: "GET",
                            url: `{{ url('patient') }}/${id}`,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                            },
                            success: function(response) {
                                populatePtCardTable(id);
                                let patient = response.patient;
                                if (patient.card_status == {{ config('dn_constants.expired_card_status') }}) {
                                    $('#ptCardAddButton').show();
                                    $('#ptCardAddButton').text('Renew Card');
                                    $('#pcardexampleModalScrollableTitle').text('Renew Patient Card');
                                }
                                let latestCard = response.active_card;
                                if (latestCard && latestCard.expires_on) {
                                    const expiryDate = Date.parse(latestCard.expires_on);
                                    const currentDate = Date.parse(new Date().toISOString().split('T')[0]);
                                    if ((expiryDate < currentDate) && (latestCard.status ==
                                            {{ config('dn_constants.active_card_status') }})) {
                                        setExpiredPatientCard(latestCard.id);
                                    }
                                }
                            }
                        });
                    }

                    function getServiceDetails(itemId) {
                        // This should return an object with category, name, code properties
                        // You might need to make an AJAX call or use a predefined services object
                        svcDetail = svcItems[itemId];
                        return {
                            category_id: svcDetail.category.id,
                            category: svcDetail.category.name, // Example
                            name: svcDetail.name, // Example
                            code: svcDetail.code // Example
                        };
                    }

                    function blockUI(element, message) {
                        element.block({
                            message: `<div class="d-flex justify-content-center align-items-center">
                    <p class="mr-50 mb-50">${message}</p>
                    <div class="spinner-grow spinner-grow-sm text-white" role="status"></div>
                </div>`,
                            css: {
                                backgroundColor: 'transparent',
                                color: '#fff',
                                border: '0'
                            },
                            overlayCSS: {
                                opacity: 0.5
                            },
                        });
                    }
                    // Helper function to unblock UI
                    function unblockUI(element) {
                        element.unblock();
                    }
                    $('#ptCardVoidButton').click(async function() {
                        if (await showConfirmationModal("Void Patient Card", true)) {
                            let recID = $('#ptCardID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "delete",
                                url: "{{ url('void-patient-card') }}/" + recID + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Patient card is successfully void', 'Void!');
                                        populatePtCardTable(recID);
                                        $("#ptCardInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#ptCardUndoVoidButton').click(async function() {
                        if (await showConfirmationModal("Undo Void Patient Card")) {
                            let recID = $('#ptCardID').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('undovoid-patient-card') }}/" + recID,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Patient card is successfully undo void','Undo Void!');
                                        populatePtCardTable(recID);
                                        $("#ptCardInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#ptCardConfirmButton').click(async function() {
                        if (await showConfirmationModal("Confirm Patient Card")) {
                            let recID = $('#ptCardID').val();
                            $.ajax({
                                type: "post",
                                url: "{{ url('confirm-patient-card') }}/" + recID,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Patient card is successfully confirmed','Confirm!');
                                        populatePtCardTable(recID);
                                        $('#ptCardPreview').show();
                                        let latestCard = response.card;
                                        // auto expire it if date passed
                                        if (latestCard && latestCard.expires_on) {
                                            const expiryDate = Date.parse(latestCard.expires_on);
                                            const currentDate = Date.parse(new Date().toISOString().split('T')[
                                                0]);
                                            if ((expiryDate < currentDate) && (latestCard.status ==
                                                    {{ config('dn_constants.active_card_status') }})) {
                                                setExpiredPatientCard(latestCard.id);
                                                $('#ptCardPreview').hide();
                                            }
                                        }
                                        $("#ptCardInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#ptCardInvoiceButton').click(async function() {
                        $('#ptCardInfoModal').modal('hide');
                        $('#splitrow').hide();
                        $('#poFormModal').modal('show');
                        $('#paymentOrderID').val('');
                        $('#services-table tbody').empty();
                        $('#invoice_to').select2('destroy').val(null).select2();
                        $('#process_type').val('1');
                        $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
                        $('#is_taxable').prop('checked', true);
                        $('#holdthispayment').prop('checked', false);
                        let $invoiceTo = $('#invoice_to');
                        $invoiceTo.off('select2:opening');
                        $("#paymentOrderFormTitle").text("Add Payment Order");
                        $('#po_order_id').html('');
                        $('#po_order_status').html('');
                        $('#invoice_type').select2('destroy').val(null).select2();
                        PaymentorderaddNewRow();
                        PaymentordercalculateSummary(); // Add this to initialize values
                    });
                    $('#ptCardInvoiceButtons').click(async function() {
                        if (await showConfirmationModal("Send Invoice")) {
                            let recID = $('#ptCardID').val();
                            $.ajax({
                                type: "post",
                                url: "{{ url('invoice-patient-card') }}/" + recID,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Patient card is successfully sent invoice', 'Send Invoice!');
                                        populatePtCardTable(recID);
                                        $('#ptCardPreview').hide();
                                        $("#ptCardInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#ptCardBackToDraftButton').click(async function() {
                        if (await showConfirmationModal("Back to Draft Patient Card", true)) {
                            let recID = $('#ptCardID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('back-to-draft-patient-card') }}/" + recID + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Patient card is successfully back to Draft', 'Back to Draft!');
                                        populatePtCardTable(recID);
                                        $('#ptCardPreview').hide();
                                        $("#ptCardInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });

                    // --
                    function setExpiredPatientCard(id) {
                        $.ajax({
                            type: "put",
                            url: "{{ url('set-expired-patient-card') }}/" + id,
                            processData: false, // Prevent jQuery from processing the data
                            contentType: false, // Prevent jQuery from setting the content-type
                            beforeSend: function() {
                                console.log("Setting pt card expired ...");
                            },
                            complete: function() {
                                console.log("Set pt card expired");
                            },
                            error: function(response) {
                                var errors = response.responseJSON.errors;
                                if (errors) {
                                    if (errors.id) {
                                        $('#rel_id-error').html(errors.id[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    console.log("Successfully set patient card expired.");
                                    populatePtCardTable(recID);
                                    $('#ptCardAddButton').show();
                                    $('#ptCardAddButton').text('Renew Card');
                                    $('#pcardexampleModalScrollableTitle').text('Renew Patient Card');
                                } else {
                                    console.log("Error setting pt card expired.");
                                }
                            }
                        });
                    }
                    // --
                    function populateSponsorsTable(data) {
                        let $tableBody = $('#paymentInfoTableBody');
                        let $table = $('#paymentInfoTable');
                        if ($.fn.DataTable.isDataTable($table)) {
                            $table.DataTable().destroy();
                        }
                        let rows = '';
                        data.forEach((item, index) => {
                            let statusText = setColoredStatus(item.status, sponsor_status[item.status]);
                            rows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${sponsor_type[item.sponsored_customer?.sponsor_company?.sponsor_type || 'N/A']}</td>
                    <td>${item.sponsored_customer?.sponsor_company?.company_name || 'N/A'}</td>
                    <td>${item.sponsored_customer?.full_name || 'N/A'}</td>
                    <td><b>${statusText}</b></td>
                    <td>
                        <a href="#" data-id="${item.id}" class="sponsorInfoButton text-info">
                            <i class="fa fa-sharp fa-regular fa-circle-info fa-xl"></i>
                        </a>
                    </td>
                </tr>`;
                        });
                        $tableBody.html(rows);
                        $table.DataTable({
                            pageLength: 5,
                            language: {
                                search: '',
                                searchPlaceholder: "Search here"
                            },
                            pagingType: "simple",
                            dom: '<"row mt-75"' +
                                '<"col-lg-12 col-xl-6" f>' +
                                '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                                '>t' +
                                '<"d-flex justify-content-between mx-2 row mb-1"' +
                                '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                                '<"col-sm-12 col-md-3"p>' +
                                '>',
                            buttons: [{
                                text: 'Manage Sponsors',
                                className: 'btn btn-info btn-sm',
                                attr: {
                                    id: 'sponsorsManageButton',
                                    onclick: 'manageSponsors();'
                                },
                            }],
                        });
                    }
                    // --
                    function populateRelativesTable(data) {
                        let rows = '';
                        data.forEach((item, index) => {
                            let statusText = setColoredStatus(item.status, relative_status[item.status]);
                            rows += `<tr>
                            <td>${index + 1}</td>
                            <td>${relative_type[item.type]}</td>
                            <td>${item.person ? item.person.name : 'N/A'}</td>
                            <td>${item.person ? item.person.mobile : 'N/A'}</td>
                            <td>${relative_relation[item.relation]}</td>
                            <td><b>${statusText}</b></td>
                            <td>
                                <a href="#" data-id="${item.id}" class="relativesInfoButton text-info">
                                    <i class="fa fa-sharp fa-regular fa-circle-info fa-xl"></i>
                                </a>
                            </td>
                        </tr>`;
                        });
                        // Destroy existing DataTable instance if initialized
                        if ($.fn.DataTable.isDataTable('#relativesTable')) {
                            $('#relativesTable').DataTable().destroy();
                        }
                        // Update table body content
                        $('#ptRelativesTableBody').html(rows);
                        // Reinitialize DataTable
                        $('#relativesTable').DataTable({
                            pageLength: 5,
                            language: {
                                search: '',
                                searchPlaceholder: "Search here"
                            },
                            pagingType: "simple",
                            dom: '<"row mt-75"' +
                                '<"col-lg-12 col-xl-6" f>' +
                                '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"' +
                                '<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                                '>t' +
                                '<"d-flex justify-content-between mx-2 row mb-1"' +
                                '<"col-sm-12 col-md-3"i>' +
                                '<"col-sm-12 col-md-6">' +
                                '<"col-sm-12 col-md-3"p>' +
                                '>',
                            buttons: [{
                                text: 'Manage Relatives',
                                className: 'btn btn-info btn-sm',
                                attr: {
                                    id: 'relativesManageButton',
                                    onclick: 'manageRelatives();'
                                },
                            }],
                        });
                    }
                    // --
                    function setEmptyLabelsPTC() {
                        // patient status label
                        $('#cardStatusLabel').html('');
                        $('.ptc-text-label').text('');
                        $('.ptc-html-label').html('');
                    }
                    // --
                    $('body').on('click', '.ptCardInfoButton', function() {
                        setEmptyLabelsPTC();
                        updatePaymentCardtables();
                        let recordId = $(this).data('id');
                        let poid = $(this).data('po');
                        let haveinvoice = $(this).data('haveinvoice');
                        $('#hasinvoicestatus').val(poid);
                        showPatientCardInformation(recordId, poid, haveinvoice);
                    });
                    function showPatientCardInformation(recordId, poid, haveinvoice) {
                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-card') }}/" + recordId,
                            processData: false, // Prevent jQuery from processing the data
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#ptCardInfoModal').modal('show');
                            },
                            success: function(response) {
                                var card = response.card;
                                $('#ptCardEditButton').attr('data-id', card.id);
                                $('#ptCardEditButton').attr('data-hasinv', haveinvoice);
                                $('#ptCardID').val(card.id);
                                $('#pocardid').val(card.id);
                                $('#cardStatusLabel').html("Card Status: <b>" + setColoredStatus(card.status,
                                    card_status[card.status]) + "</b>");
                                $('#ptc_card_type_label').text(card_type[card.card_type]);
                                $('#ptc_issued_on_label').text(card.issued_on);
                                $('#ptc_expires_on_label').text(card.expires_on);
                                $('#ptc_card_status_label').html(setColoredStatus(card.status, card_status[card
                                    .status]));
                                $('#ptc_card_remark_label').text(card.remark);
                                // --
                                // $('#ptCardInvoiceButton').text("Send Invoice");
                                // if (card.card_type == {{ config('dn_constants.old_card_type') }}) {
                                //     $('#ptCardInvoiceButton').text("Confirm");
                                // }
                                if (card.is_payable == 1) {
                                    $('#not_payable_info').prop('checked', false);
                                } else {
                                    $('#not_payable_info').prop('checked', true);
                                }
                                setminilog(response.actions, '#card_minilog');
                                let cardType = "new";
                                if (card.card_type == {{ config('dn_constants.old_card_type') }}) {
                                    cardType = "old";
                                }
                                showPatientCardActionButtons(card, poid, haveinvoice);
                            }
                        });
                    }
                    // --
                    function setvaluestoemptyPTC() {
                        // error labels
                        $('.ptc-error-label').text('');
                        // text fields
                        $(".ptc-text-field").val('');
                        $(".ptc-check-box").checked = true;
                        // select boxes
                        $('.ptc-select-box').val(null);
                        // form title
                        $("#ptCardFormModalTitle").text("Patient Card");
                        // button text
                        $("#savePatientCard").find('span').text("Save");
                        const currentDate = $('#currentdate').val();
                        flatpickr('#issued_on', {
                            dateFormat: 'Y-m-d',
                            maxDate: currentDate, // Set maxDate directly instead of in `onOpen`
                            defaultDate: '',
                            allowInput: false,
                            clickOpens: true,
                        });
                    }
                    // --
                    $(document).on('click', '#ptCardAddButton', function() {
                        setvaluestoemptyPTC();
                        let status = $('#status_label').text().trim();
                        if (status == "Active") {
                            let btntx = $('#ptCardAddButton').text().trim();
                            console.log("Button text: ", btntx);
                            $('#card_type option').prop('disabled', false);
                            switch (btntx) {
                                case 'Add New Card':
                                    $(`#card_type`).select2('destroy');
                                    $(`#card_type`).val(1).select2();
                                    $('#card_type option').not(':selected').prop('disabled', true);
                                    break;
                                default:
                                    $(`#card_type`).select2('destroy');
                                    $(`#card_type`).val(2).select2();
                                    $('#card_type option').not(':selected').prop('disabled', true);
                                    break;
                            }
                            $('#ptCardFormModal').modal('show');
                            $('#not_payable').prop('checked', true);
                            let hasinv = 'N/A'; // Default value for new card
                            const allowCheckboxChanges = hasinv === "N/A";
                            console.log(allowCheckboxChanges ? "Invoice exists - enabling checkbox" :
                                "No invoice - locking checkbox");
                            $('#not_payable').off('click').on('click', function(e) {
                                if (!allowCheckboxChanges) {
                                    e.preventDefault();
                                    // Visual feedback
                                    $(this).closest('.custom-control').addClass('blocked-attempt');
                                    setTimeout(() => {
                                        $(this).closest('.custom-control').removeClass('blocked-attempt');
                                    }, 300);
                                    return false;
                                }
                                // Allow normal operation
                                return true;
                            });
                        } else {
                            toastrMessage('error', 'To generate a card plaese active the pateint status first', 'Whoops');
                            return false;
                        }
                    });
                    $(document).on('click', '#ptCardRefreshButton', function() {
                        updatePaymentCardtables();
                    });
                    // --
                    $('body').on('click', '#ptCardEditButton', function() {
                        let recordId = $('#ptCardID').val();
                        setvaluestoemptyPTC();
                        let hasinv = $('#hasinvoicestatus').val() || 0;
                        console.log("hasinv: " + hasinv);
                        const allowCheckboxChanges = hasinv === "N/A";
                        $('#not_payable').off('click').on('click', function(e) {
                            if (!allowCheckboxChanges) {
                                e.preventDefault();
                                // Visual feedback
                                $(this).closest('.custom-control').addClass('blocked-attempt');
                                setTimeout(() => {
                                    $(this).closest('.custom-control').removeClass('blocked-attempt');
                                }, 300);
                                return false;
                            }
                            // Allow normal operation
                            return true;
                        });
                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-card') }}/" + recordId,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#ptCardInfoModal').modal('hide');
                                $('#ptCardFormModal').modal('show');
                                $("#ptCardFormModalTitle").text("Edit Patient Card");
                                $("#savePatientCard").find('span').text("Update");
                            },
                            success: function(response) {
                                var card = response.card;
                                $('#id').val(card.patient_id);
                                $('#patientCardID').val(card.id);
                                $('#card_type').val(card.card_type).change();
                                $('#issued_on').val(card.issued_on);
                                $('#expires_on').val(card.expires_on);
                                $('#card_status').val(card.card_status);
                                $('#card_remark').val(card.remark);
                                // $('#not_payable').checked = card.is_payable ? false : true;
                            }
                        });
                    });
                    // --
                    function setEmptyLabelsRel() {
                        // patient status label
                        $('.rel-text-label').text('');
                        $('.rel-html-label').html('');
                    }
                    // --
                    $('body').on('click', '.relativesInfoButton', function() {

                        setEmptyLabelsRel();

                        let recordId = $(this).data('id');

                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-relative') }}/" + recordId,
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                                $('#relativesInfoModal').modal('show');
                            },

                            success: function(response) {
                                let item = response.relative;
                                $('#relEditButton').attr('data-id', item.id);
                                $('#ptRelativeID').val(item.id);
                                $('#relStatusLabel').html("Status: <b>" + setColoredStatus(item.status,
                                    relative_status[item.status]) + "</b>");
                                $('#rel_type_label').text(relative_type[item.type]);
                                let pers = response.person;
                                $('#rel_name_label').text(pers.name);
                                $('#rel_mobile_no_label').text(pers.mobile);
                                $('#rel_relation_label').text(relative_relation[item.relation]);
                                setminilog(response.actions, '#relative_minilog');
                            }
                        });
                    });

                    // script for Web cam capture
                    //--------------------
                    // GET USER MEDIA CODE
                    //--------------------
                    navigator.getUserMedia = (navigator.getUserMedia ||
                        navigator.webkitGetUserMedia ||
                        navigator.mozGetUserMedia ||
                        navigator.msGetUserMedia);

                    var video;
                    var webcamStream;

                    function startWebcam() {
                        if (navigator.getUserMedia) {
                            navigator.getUserMedia(

                                // constraints
                                {
                                    video: true,
                                    audio: false
                                },

                                // successCallback
                                function(localMediaStream) {
                                    video = document.querySelector('video');
                                    video.srcObject = localMediaStream;
                                    webcamStream = localMediaStream;
                                },

                                // errorCallback
                                function(err) {
                                    console.log("The following error occured: " + err);
                                }
                            );
                        } else {
                            console.log("getUserMedia not supported");
                        }
                    }

                    function stopWebcam() {
                        // webcamStream.stop();
                        webcamStream.getVideoTracks()[0].stop();
                    }
                    //---------------------
                    // TAKE A SNAPSHOT CODE
                    //---------------------
                    var canvas, ctx;

                    function init() {
                        // Get the canvas and obtain a context for
                        // drawing in it
                        canvas = document.getElementById("myCanvas");
                        ctx = canvas.getContext('2d');
                    }

                    function snapshot() {
                        // Draws current image from the video element into the canvas
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                        useCapturedPhoto();
                    }

                    // script for controlling visibility of UI components
                    function toggleComponent(targetContent) {
                        $(targetContent).toggle();
                    }

                    function showComponent(targetContent) {
                        $(targetContent).show();
                    }

                    function hideComponent(targetContent) {
                        $(targetContent).hide();
                    }

                    webcamImage = document.querySelector('#webcam_image');

                    imgInp = document.querySelector('#photo');
                    imgInp.onchange = evt => {
                        document.querySelector('#photo-error').innerHTML = '';
                        const [file] = imgInp.files
                        if (file) {
                            document.querySelector('#photo_preview').src = URL.createObjectURL(file);
                            document.querySelector('#photo_temp').value = URL.createObjectURL(file);
                            webcamImage.value = '';
                        }
                    }

                    idScanInp = document.querySelector('#id_scan');
                    idScanInp.onchange = evt => {
                        document.querySelector('#id_scan-error').innerHTML = '';
                        const [file] = idScanInp.files
                        if (file) {
                            document.querySelector('#id_scan_preview').src = URL.createObjectURL(file)
                            document.querySelector('#id_scan_temp').value = URL.createObjectURL(file)
                        }
                    }

                    function useCapturedPhoto() {
                        document.querySelector('#photo-error').innerHTML = '';

                        canvas = document.querySelector('#myCanvas');

                        var url = canvas.toDataURL();

                        var webcam_input = document.querySelector("#webcam_image");
                        webcam_input.value = url;
                        var photoPreview = document.querySelector("#photo_preview"); // create img tag
                        photoPreview.src = url;
                        document.querySelector('#photo_temp').value = url;
                    }

                    $('#age').on('input', function() {
                        $('#birth_date').val('');
                    });
                    // Update age when date of birth changes
                    $('#birth_date').on('input', function() {
                        const dob = new Date($(this).val());
                        if (!isNaN(dob)) {
                            const today = new Date();
                            let age = today.getFullYear() - dob.getFullYear();
                            const monthDiff = today.getMonth() - dob.getMonth();
                            const dayDiff = today.getDate() - dob.getDate();
                            // Adjust age if the birth date has not occurred yet this year
                            if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
                                age--;
                            }
                            $('#age').val(age);
                        }
                    });
                    $('#photo_preview').on('click', function() {
                        let path = $(this).attr('src');
                        // $('#preview_image').attr('data', path);
                        let obj = document.getElementById('preview_image');
                        let newObj = obj.cloneNode(true);
                        newObj.data = path;
                        obj.parentNode.replaceChild(newObj, obj);
                    });
                    $('#id_scan_preview').on('click', function() {
                        let path = $(this).attr('src');
                        // $('#preview_image').attr('data', path);
                        let obj = document.getElementById('preview_image');
                        let newObj = obj.cloneNode(true);
                        newObj.data = path;
                        obj.parentNode.replaceChild(newObj, obj);
                    });
                    $('#photo_preview_label').on('click', function() {
                        let path = $(this).attr('src');
                        // $('#preview_image').attr('data', path);
                        let obj = document.getElementById('preview_image');
                        let newObj = obj.cloneNode(true);
                        newObj.data = path;
                        obj.parentNode.replaceChild(newObj, obj);
                    });
                    $(document).on('click', '#id_scan_preview_label_link', function() {
                        let path = $(this).data('id');
                        // $('#preview_image').attr('data', path);
                        let obj = document.getElementById('preview_image');
                        let newObj = obj.cloneNode(true);
                        newObj.data = path;
                        obj.parentNode.replaceChild(newObj, obj);
                    });
                    $('#photoPreviewModal').on('show.bs.modal', function(event) {
                        $("#patientInfoModal").addClass('inactive-modal');
                        $("#patientFormModal").addClass('inactive-modal');
                    });
                    $('#photoPreviewModal').on('hidden.bs.modal', function(event) {
                        $('#preview_image').attr('data', "#");
                        $("#patientInfoModal").removeClass('inactive-modal');
                        $("#patientFormModal").removeClass('inactive-modal');
                    });
                    // --
                    $('#ptCardFormModal').on('show.bs.modal', function(event) {
                        $("#patientInfoModal").addClass('inactive-modal');
                    });
                    $('#ptCardFormModal').on('hidden.bs.modal', function(event) {
                        $("#patientInfoModal").removeClass('inactive-modal');
                    });
                    // --
                    $('#photoCaptureModal').on('show.bs.modal', function(event) {
                        $("#patientFormModal").addClass('inactive-modal');
                    });
                    $('#photoCaptureModal').on('hidden.bs.modal', function(event) {
                        $("#patientFormModal").removeClass('inactive-modal');
                    });
                    // Initialize collapse state
                    //updateCollapseText();
                    // Update text when collapse state changes
                    $('.card-content').on('show.bs.collapse hide.bs.collapse', function() {
                        updateCollapseText();
                    });

                    function updateCollapseText() {
                        if ($('.card-content').hasClass('show')) {
                            $('#ptInfoAccordionToggle').text('- Collapse');
                        } else {
                            $('#ptInfoAccordionToggle').text('+ Expand');
                        }
                    }
                    async function removeUploaded(targetContainerId) {
                        if (targetContainerId == "#photo") {
                            if (await showConfirmationModal("Remove Photo")) {
                                $('#webcam_image').val('');
                                $(targetContainerId).val('');
                                $(targetContainerId + '_preview').attr('src', photoPlaceholder);
                                document.querySelector(targetContainerId + '_temp').value = "";
                            }
                        } else if (targetContainerId == "#id_scan") {
                            if (await showConfirmationModal("Remove Identification Document")) {
                                $(targetContainerId).val('');
                                $(targetContainerId + '_preview').attr('src', idScanPlaceholder);
                                document.querySelector(targetContainerId + '_temp').value = "";
                            }
                        }
                    }
                    // --
                    function removeTextfieldValidation(elem) {
                        let errorId = '#' + elem.id + '-error';
                        $(errorId).html("");
                    }
                    // --
                    function setSelected(item) {
                        $('#zone').val(item).change();
                    }
                    // --
                    function fetchSubcities(selectedRegion, item, setSelected) {
                        if (selectedRegion != '') {
                            document.querySelector('#region-error').innerHTML = '';
                            $.ajax({
                                type: "GET",
                                url: "{{ url('get-subcities') }}/" + selectedRegion,
                                success: function(response) {
                                    const cities = response.data;
                                    var opts = '<option value="" selected>- Select</option>';
                                    cities.map(function(item) {
                                        opts += `<option value="${item.id}">${item.subcity_name}</option>`;
                                        // return opts;
                                    });
                                    $('#zone').html(opts);
                                    setSelected(item);
                                }
                            });
                        }
                    }
                    // -- patient cards module
                    function patientCardSave() {
                        const ptCardForm = $('#patientCardForm')[0];
                        var formData = new FormData(ptCardForm);
                        const ptId = $('#id').val();
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-patient-card') }}/" + ptId,
                            data: formData,
                            dataType: 'json',
                            processData: false, // Prevent jQuery from processing the data
                            contentType: false, // Prevent jQuery from setting the content-type
                            beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                            complete: () => {
                                unblockUI(cardSection);
                            },
                            error: function(response) {
                                var errors = response.responseJSON.errors;
                                if (errors) {
                                    if (errors.card_type) {
                                        $('#card_type-error').html(errors.card_type[0]);
                                    }
                                    if (errors.issued_on) {
                                        $('#issued_on-error').html(errors.issued_on[0]);
                                    }
                                    if (errors.card_remark) {
                                        $('#card_remark-error').html(errors.card_remark[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    //toastrMessage('success', 'Patient card is successfully saved', 'Save!');
                                    $("#ptCardFormModal").modal('hide');
                                    //populatePtCardTable(response.cards);
                                    updatePaymentCardtables();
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
                    // --
                    function showPatientCardActionButtons(cardInfo, poid, haveinvoice) {
                        $('.ptcActionButtons').hide();
                        let cardStatus = cardInfo.status;
                        switch (haveinvoice) {
                            case 0:
                                if (cardStatus == {{ config('dn_constants.draft_card_status') }}) {
                                    $('#ptCardEditButton').show();
                                    $('#ptCardVoidButton').show();
                                    if (cardInfo.is_payable == 0) {
                                        $('#ptCardInvoiceButton').hide();
                                        $('#ptCardConfirmButton').show();
                                    } else {
                                        $('#ptCardConfirmButton').hide();
                                        if (poid == 'N/A') {
                                            $('#ptCardInvoiceButton').show();
                                            $('#ptCardVoidButton').show();
                                        } else {
                                            $('#ptCardInvoiceButton').hide();
                                            $('#ptCardVoidButton').hide();
                                        }
                                    }
                                } else if (cardStatus == {{ config('dn_constants.pending_invoice_card_status') }}) {
                                    $('#ptCardBackToDraftButton').show();
                                    $('#ptCardVoidButton').show();
                                } else if (cardStatus == {{ config('dn_constants.void_card_status') }}) {
                                    $('#ptCardUndoVoidButton').show();
                                } else if (cardStatus == {{ config('dn_constants.active_card_status') }}) {
                                    $('#ptCardBackToDraftButton').show();
                                    $('#ptCardVoidButton').show();
                                } else if (cardStatus == {{ config('dn_constants.expired_card_status') }}) {
                                    $('#ptCardBackToDraftButton').show();
                                    $('#ptCardVoidButton').show();
                                }
                                break;
                            default:
                                $('#ptCardVoidButton').hide();
                                $('#ptCardBackToDraftButton').hide();
                                $('#ptCardUndoVoidButton').hide();
                                $('#ptCardVoidButton').hide();
                                $('#ptCardInvoiceButton').hide();
                                if (cardStatus == {{ config('dn_constants.draft_card_status') }}) {
                                    $('#ptCardEditButton').show();
                                } else {
                                    $('#ptCardEditButton').hide();
                                }
                                break;
                        }
                    }

                    function setvaluestoemptyRel() {
                        // error labels
                        $('.rel-error-label').text('');
                        // select boxes
                        $('.rel-select-box').val(null);
                        $('#selected_relatives').html('');
                    }
                    // --- relatives module
                    var selectedRelatives = [];

                    function manageRelatives() {
                        let recordId = $('#id').val();
                        setvaluestoemptyRel();
                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-relatives') }}/" + recordId,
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
                                $('#relativesInfoFormModal').modal('show');
                            },
                            success: function(response) {
                                var relatives = response.relatives;
                                var rels = [];
                                relatives.forEach((item) => {
                                    rels.push({
                                        'rel_id': item.id,
                                        'type': item.type,
                                        'id': item.relative_id,
                                        'name': item.person.name,
                                        'mobile': item.person.mobile,
                                        'relation': item.relation,
                                    });
                                });

                                selectedRelatives = rels;

                                populateRelativesTempTable(rels);

                            }
                        });
                    }

                    // --
                    function relativeInfoSave() {
                        const relInfoForm = $('#relativeInfoForm')[0];
                        var formData = new FormData(relInfoForm);
                        const ptId = $('#id').val();
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-relatives') }}/" + ptId,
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
                                    if (errors.rel_type) {
                                        $('#card_type-error').html(errors.card_type[0]);
                                    }
                                    if (errors.rel_id) {
                                        $('#issued_on-error').html(errors.issued_on[0]);
                                    }
                                    if (errors.rel_relation) {
                                        $('#card_remark-error').html(errors.card_remark[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastrMessage('success', 'Relative info is successfully saved', 'Save!');
                                    populateRelativesTable(response.relatives);
                                    $("#relativesInfoFormModal").modal('hide');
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

                    // --
                    $('#search_relative').select2({
                        placeholder: "Search Relatives by name, phone number",
                    });

                    // --
                    function resetRelativesFormFields() {
                        $('#search_relative').val(null).change();
                        $('#relative_relation').val(null).change();
                        $('#relativesAddButton').text('Add');
                    }

                    // --
                    $('#relativesAddButton').click(function() {
                        if (!($('#search_relative').find(":selected").val()) && !($('#relative_relation').find(
                                ":selected").val())) {
                            alert('Relative and Relation fields are required');
                        } else {
                            let selRelative = $('#search_relative').find(":selected").val();
                            let selRelation = $('#relative_relation').find(":selected").val();

                            let valArr = selRelative.split('-');
                            let type = valArr[0];
                            let id = valArr[1];
                            let name = valArr[2];
                            let mobile = valArr[3];

                            let row = {
                                'rel_id': 0,
                                'type': type,
                                'id': id,
                                'name': name,
                                'mobile': mobile,
                                'relation': selRelation,
                            };

                            let foundIndex = selectedRelatives.findIndex(el => el.id == id && el.type == type);

                            if (foundIndex == -1) {
                                selectedRelatives.push(row);
                            } else {
                                selectedRelatives[foundIndex]['relation'] = row.relation;
                            }

                            populateRelativesTempTable(selectedRelatives);
                            resetRelativesFormFields();

                        }
                    });

                    // --
                    $('body').on('click', '.editRelativeButton', function() {
                        let relativeIndex = $(this).data('relative');
                        let relationIndex = $(this).data('relation');
                        $('#search_relative').val(relativeIndex).change();
                        $('#relative_relation').val(relationIndex).change();
                        $('#relativesAddButton').text('Update');
                        // set focus on clicked row
                    });

                    // --
                    $('body').on('click', '.removeRelativeButton', function() {
                        let index = $(this).data('id');
                        if (index > -1) { // only splice array when item is found
                            selectedRelatives.splice(index, 1); // 2nd parameter means remove one item only
                        }
                        populateRelativesTempTable(selectedRelatives);
                    });

                    // --
                    function populateRelativesTempTable(data) {
                        var ptID = $('#id').val();
                        var rows = '';
                        var i = 1;
                        if (data.length > 0) {
                            data.forEach(function(item, index, array) {
                                let delBtn = '';
                                if (!(item.rel_id)) {
                                    delBtn =
                                        `<button type="button" class="btn btn-danger btn-sm btn-link removeRelativeButton" data-id="${index}"><i class="fa fa-trash"></i></button>`;
                                }
                                let relData = `${item.type}-${item.id}-${item.name}-${item.mobile}`;
                                rows +=
                                    `<tr>
                                <td>
                                    <input type="hidden" name="ptRelativeID[]" value="${item.rel_id}">
                                    <input type="hidden" name="rel_type[]" value="${item.type}">
                                    <input type="hidden" name="rel_id[]" value="${item.id}">
                                    <input type="hidden" name="rel_relation[]" value="${item.relation}">
                                    ${i}
                                    </td>
                                    <td>${relative_type[item.type]}</td>
                                    <td>${item.name}</td>
                                    <td>${item.mobile}</td>
                                    <td>${relative_relation[item.relation]}</td>
                                    <td>
                                        ${delBtn}
                                        <button type="button" class="btn btn-secondary btn-sm btn-link editRelativeButton" data-relative="${relData}" data-relation="${item.relation}"><i class="fa fa-pen"></i></button>
                                        </td>
                                    </tr>`;
                                i++;
                            });
                            $('#selected_relatives').html(rows);
                        }
                    }

                    // --
                    $('#relativesVoidButton').click(async function() {
                        if (await showConfirmationModal("Void Relative", true)) {
                            let relId = $('#ptRelativeID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "delete",
                                url: "{{ url('void-relative') }}/" + relId + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        //toastrMessage('success', 'Relative info is successfully void', 'Void!');
                                        populateRelativesTable(response.relatives);
                                        $("#relativesInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });

                    // --
                    function setvaluestoemptySpon() {
                        // error labels
                        $('.spon-error-label').text('');
                        // select boxes
                        $('.spon-select-box').val(null).change();
                        $('#selected_sponsors').html('');
                    }

                    // --
                    function resetSponsorsFormFields() {
                        $('#sponsor_type').val(null).change();
                        $('#sponsor_company').val(null).change();
                        $('#sponsored_customer').val(null).change();
                    }

                    // --- sponsors module
                    var selectedSponsors = [];

                    function manageSponsors() {

                        let recordId = $('#id').val();

                        setvaluestoemptySpon();

                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-sponsors') }}/" + recordId,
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
                                $('#paymentInfoFormModal').modal('show');
                            },
                            success: function(response) {
                                var sponsors = response.sponsors;
                                var spons = [];
                                sponsors.forEach((item) => {
                                    spons.push({
                                        'rel_id': item.id,
                                        'type': item.sponsored_customer.sponsor_company.sponsor_type,
                                        'comp': item.sponsored_customer.sponsor_company.company_name,
                                        'id': item.sponsored_id,
                                        'name': item.sponsored_customer.full_name,
                                        'mobile': item.sponsored_customer.mobile_no,
                                        'status': item.status,
                                    });
                                });

                                selectedSponsors = spons;

                                populateSponsorsTempTable(spons);

                            }
                        });
                    }

                    // --
                    $('#sponsor_type').change(function() {
                        let spType = $(this).val();
                        $.ajax({
                            type: "GET",
                            url: "{{ url('get-sponsor-companies') }}/" + spType,
                            success: function(response) {
                                const spComps = response.data;
                                var opts = '';
                                spComps.map(function(item) {
                                    opts +=
                                        `<option value="${item.id}-${item.company_name}">${item.company_name}</option>`;
                                });
                                $('#sponsor_company').html(opts);
                                $('#sponsor_company').val(null);
                                $('#sponsor_company').select2({
                                    placeholder: "- Select",
                                });
                            }
                        });
                    });

                    // --
                    $('#sponsor_company').change(function() {
                        let selComp = $(this).val();
                        if (selComp != null) {
                            let spComp = selComp.split('-')[0];
                            $.ajax({
                                type: "GET",
                                url: "{{ url('get-sponsored-customers') }}/" + spComp,
                                success: function(response) {
                                    const spCusts = response.data;
                                    var opts = '';
                                    spCusts.map(function(item) {
                                        opts +=
                                            `<option value="${item.id}-${item.full_name}-${item.mobile_no}-${item.status}">${item.full_name} - ${item.mobile_no}</option>`;
                                    });
                                    $('#sponsored_customer').html(opts);
                                    $('#sponsored_customer').val(null);
                                }
                            });
                        }
                    });

                    // --
                    $('#sponsored_customer').select2({
                        placeholder: "Search Sponsor by name, phone number",
                    });

                    // --
                    $('#sponsorAddButton').click(function() {
                        if (!($('#sponsored_customer').find(":selected").val())) {
                            alert('Patient search field is required');
                        } else {
                            let selType = $('#sponsor_type').find(":selected").val();
                            let selComp = $('#sponsor_company').find(":selected").val();
                            let selPat = $('#sponsored_customer').find(":selected").val();
                            let valArr = selPat.split('-');
                            let type = selType;
                            let comp = selComp.split('-')[1];
                            let id = valArr[0];
                            let name = valArr[1];
                            let mobile = valArr[2];
                            let sp_status = valArr[3];
                            let row = {
                                'rel_id': 0,
                                'type': type,
                                'comp': comp,
                                'id': id,
                                'name': name,
                                'mobile': mobile,
                                'status': sp_status,
                            };
                            let foundIndex = selectedSponsors.findIndex(el => el.comp == comp && el.type ==
                                {{ config('dn_constants.benefiter_sponsor_type') }});
                            if (foundIndex == -1) {
                                selectedSponsors.push(row);
                            } else {
                                selectedSponsors[foundIndex]['id'] = row.id;
                                selectedSponsors[foundIndex]['name'] = row.name;
                                selectedSponsors[foundIndex]['mobile'] = row.mobile;
                            }
                            populateSponsorsTempTable(selectedSponsors);
                            $('.spon-select-box').val(null).change();
                        }
                    });

                    // --
                    $('body').on('click', '.removeSponsorButton', function() {
                        let index = $(this).data('id');
                        if (index > -1) { // only splice array when item is found
                            selectedSponsors.splice(index, 1); // 2nd parameter means remove one item only
                        }
                        populateSponsorsTempTable(selectedSponsors);
                    });

                    // --
                    function populateSponsorsTempTable(data) {
                        var ptID = $('#id').val();
                        var rows = '';
                        var i = 1;
                        data.forEach(function(item, index, array) {
                            let delBtn = '';
                            if (!(item.rel_id)) {
                                delBtn =
                                    `<button type="button" class="btn btn-danger btn-sm btn-link removeSponsorButton" data-id="${index}"><i class="fa fa-trash"></i></button>`;
                            }
                            let relData = `${item.id}-${item.name}-${item.mobile}`;
                            let statusText = setColoredStatus(item.status, sponsor_status[item.status]);
                            rows +=
                                `<tr>
                        <td>
                            <input type="hidden" name="ptSponsorID[]" value="${item.rel_id}">
                            <input type="hidden" name="spon_id[]" value="${item.id}">
                            <small class="text-danger" id="spon_id_${i}-error"></small>
                            ${i}
                        </td>
                        <td>${sponsor_type[item.type]}</td>
                        <td>${item.comp}</td>
                        <td>${item.name}</td>
                        <td>${item.mobile}</td>
                        <td><b>${statusText}</b></td>
                        <td>${delBtn}</td>
                        </tr>`;
                            i++;
                        });
                        $('#selected_sponsors').html(rows);
                    }

                    // --
                    function sponsorInfoSave() {
                        const sponInfoForm = $('#sponsorInfoForm')[0];
                        var formData = new FormData(sponInfoForm);
                        const ptId = $('#id').val();
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-sponsors') }}/" + ptId,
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
                                    if (errors.spon_id_1) {
                                        $('#spon_id_1-error').html(errors.spon_id_1[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastrMessage('success', 'Sponsor info is successfully saved', 'Save!');
                                    populateSponsorsTable(response.sponsors);
                                    $("#paymentInfoFormModal").modal('hide');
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

                    // --
                    function setEmptyLabelsSpon() {
                        // patient status label
                        $('.spon-text-label').text('');
                        $('.spon-html-label').html('');
                    }

                    // --
                    $('body').on('click', '.sponsorInfoButton', function() {

                        setEmptyLabelsSpon();

                        let recordId = $(this).data('id');

                        $.ajax({
                            type: "GET",
                            url: "{{ url('patient-sponsor') }}/" + recordId,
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
                                $('#sponsorInfoModal').modal('show');
                            },
                            success: function(response) {
                                let item = response.sponsor;
                                $('#ptSponsorID').val(item.id);
                                $('#spon_status_label').html("Status: <b>" + setColoredStatus(item.status,
                                    sponsor_status[item.status]) + "</b>");
                                $('#spon_sponsor_type_label').text(sponsor_type[item.sponsored_customer
                                    .sponsor_company.sponsor_type]);
                                $('#spon_company_name_label').text(item.sponsored_customer.sponsor_company
                                    .company_name);
                                let pers = response.sponsor.sponsored_customer;
                                $('#spon_customer_name_label').text(pers.full_name);
                                $('#spon_mobile_no_label').text(pers.mobile_no);
                                setminilog(response.actions, '#sponsor_minilog');
                            }
                        });
                    });

                    // --
                    $('#sponsorVoidButton').click(async function() {
                        if (await showConfirmationModal("Void Benefiter/Sponsor", true)) {
                            let relId = $('#ptSponsorID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "delete",
                                url: "{{ url('void-sponsor') }}/" + relId + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#spon_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastrMessage('success', 'Sponsor info is successfully void', 'Void!');
                                        populateSponsorsTable(response.sponsors);
                                        $("#sponsorInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    // });
                    // -- webcam initiator
                    document.querySelector('body').addEventListener('load', function() {
                        init();
                    });
                    //--- files module
                    function populateFilesTable(data) {
                        let rows = '';
                        var i = 1;
                        data.forEach(item => {
                            let statusText = setColoredStatus(item.status, file_status[item.status]);
                            let fileName = item.path ? item.path.split('/').pop() : 'Unknown';
                            rows += `
                <tr>
                    <td>${i}</td>
                    <td><a href="#" class="text-primary preview-link" data-type="pdf" data-src="${item.path}"><b>${fileName}</b></a></td>
                    <td>${item.description ? item.description : 'N/A'}</td>
                    <td>${item.upload_date}</td>
                    <td><b>${statusText}</b></td>
                    <td>
                        <a href="#" data-id="${item.id}" class="fileInfoButton text-info" data-toggle="modal" data-target="#fileInfoModal">
                            <i class="fa fa-sharp fa-regular fa-circle-info fa-xl"></i>
                        </a>
                    </td>
                </tr>`;
                            i++;
                        });
                        let filesTable = $('#filesTable').DataTable();
                        // **Destroy DataTable before replacing HTML**
                        if ($.fn.DataTable.isDataTable("#filesTable")) {
                            filesTable.clear().destroy(); // Clear & destroy the existing table
                        }
                        $('#filesTableBody').html(rows); // Update table body with new rows
                        // **Reinitialize DataTable**
                        $('#filesTable').DataTable({
                            pageLength: 5,
                            language: {
                                search: '',
                                searchPlaceholder: "Search here"
                            },
                            pagingType: "simple",
                            destroy: true, // Ensure previous instance is removed
                            dom: '<"row mt-75"' +
                                '<"col-lg-12 col-xl-6" f>' +
                                '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                                '>t' +
                                '<"d-flex justify-content-between mx-2 row mb-1"' +
                                '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                                '<"col-sm-12 col-md-3"p>' +
                                '>',
                            buttons: [{
                                text: 'Upload File',
                                className: 'btn btn-info btn-sm',
                                attr: {
                                    id: 'fileAddButton'
                                },
                            }],
                        });
                    }
                    // --
                    function setEmptyLabelsFL() {
                        $('.fl-text-label').text('');
                        $('.fl-html-label').html('');

                    }
                    // --
                    function showFileActionButtons(recStatus) {
                        $('.flActionButtons').hide();
                        if (recStatus == {{ config('dn_constants.draft_file_status') }}) {
                            $('#fileEditButton').show();
                            $('#fileVerifyButton').show();
                            $('#fileVoidButton').show();
                        } else if (recStatus == {{ config('dn_constants.verified_file_status') }}) {
                            $('#fileBackToDraftButton').show();
                            $('#fileVoidButton').show();
                        } else if (recStatus == {{ config('dn_constants.void_file_status') }}) {
                            $('#fileUndoVoidButton').show();
                        }
                    }
                    // --
                    $('body').on('click', '.fileInfoButton', function() {
                        setEmptyLabelsFL();
                        let recordId = $(this).data('id');
                        $.ajax({
                            type: "GET",
                            url: "{{ url('file') }}/" + recordId,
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
                                $('#fileInfoModal').modal('show');
                            },
                            success: function(response) {
                                var item = response.file;
                                $('#fileEditButton').attr('data-id', item.id);
                                $('#fileID').val(item.id);
                                let file_name = item.path.split('/')[1];
                                $('#fl_file_path_label').text(file_name);
                                $('#fl_file_description_label').text(item.description ? item.description : 'N/A');
                                $('#fl_upload_date_label').text(item.upload_date);
                                $('#fl_file_status_label').html(`<b>${setColoredStatus(item.status, file_status[item
                            .status])}</b>`);
                                showFileActionButtons(item.status)
                                setminilog(response.actions, '#file_minilog');
                            }
                        });
                    });
                    // --
                    function setvaluestoemptyFL() {
                        // error labels
                        $('.fl-error-label').text('');
                        // input fields
                        $('.fl-select-box').val(null);
                        $('.fl-text-field').val('');
                        $('#upload_date').val("{{ date('Y-m-d') }}");
                        $('#file_attachment_text').html('');
                        // form title
                        $("#fileFormModalTitle").text("File");
                        // button text
                        $("#fileSaveButton").find('span').text("Save");
                    }
                    // --
                    $(document).on('click', '#fileAddButton', function() {
                        setvaluestoemptyFL();
                        $('#fileFormModal').modal('show');
                    });
                    // --
                    $('#file_attachment').change(function() {
                        $('#file_attachment-error').text('');
                        let filename = $('#file_attachment').val().split('\\').pop();
                        $('#file_attachment_temp').val(filename);
                        $('#file_attachment_text').html(
                            `<a href="#" class="preview-link" data-type="pdf" data-src="${filename}">${filename}</a>`);
                    });
                    // --
                    function fileSave() {
                        const dataForm = $('#fileForm')[0];
                        var formData = new FormData(dataForm);
                        const ptId = $('#id').val();
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-file') }}/" + ptId,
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
                                    if (errors.file_attachment) {
                                        $('#file_attachment-error').html(errors.file_attachment[0]);
                                    }
                                    if (errors.file_description) {
                                        $('#file_description-error').html(errors.file_description[0]);
                                    }
                                    if (errors.upload_date) {
                                        $('#upload_date-error').html(errors.upload_date[0]);
                                    }
                                }
                            },
                            success: function(response) {
                                if (response.success) {
                                    //toastrMessage('success', 'Patient file is successfully saved', 'Save!');
                                    $("#fileFormModal").modal('hide');
                                    populateFilesTable(response.files);
                                    switch (ptID) {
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
                    // --
                    $('#fileEditButton').click(function() {
                        let recordId = $('#fileID').val();
                        setvaluestoemptyFL();
                        $.ajax({
                            type: "GET",
                            url: "{{ url('file') }}/" + recordId,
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
                                $('#fileInfoModal').modal('hide');
                                $('#fileFormModal').modal('show');
                                $("#fileFormModalTitle").text("Edit File");
                                $("#fileSaveButton").find('span').text("Update");
                            },
                            success: function(response) {
                                var item = response.file;
                                let file_name = item.path.split('/')[1];
                                $('#id').val(item.patient_id);
                                $('#patientFileID').val(item.id);
                                $('#file_attachment_temp').val(item.path);
                                $('#file_attachment_text').html(
                                    `<a href="#" class="preview-link" data-type="pdf" data-src="${item.path}">${file_name}</a>`
                                );
                                $('#file_description').val(item.description);
                                $('#upload_date').val(item.upload_date);
                            }
                        });
                    });
                    $('#fileVoidButton').click(async function() {
                        if (await showConfirmationModal("Void File", true)) {
                            let recID = $('#fileID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "delete",
                                url: "{{ url('void-file') }}/" + recID + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastrMessage('success', 'File is successfully void', 'Void!');
                                        populateFilesTable(response.files);
                                        $("#fileInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#fileUndoVoidButton').click(async function() {
                        if (await showConfirmationModal("Undo Void File")) {
                            let recID = $('#fileID').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('undovoid-file') }}/" + recID,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastrMessage('success', 'File is successfully undo void',
                                            'Undo Void!');
                                        populateFilesTable(response.files);
                                        $("#fileInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#fileVerifyButton').click(async function() {
                        if (await showConfirmationModal("Verify File")) {
                            let recID = $('#fileID').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('verify-file') }}/" + recID,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastrMessage('success', 'File is successfully Verified', 'Verify!');
                                        populateFilesTable(response.files);
                                        $("#fileInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    $('#fileBackToDraftButton').click(async function() {
                        if (await showConfirmationModal("Back to Draft File", true)) {
                            let recID = $('#fileID').val();
                            let reason = $('#confirm_reason').val();
                            $.ajax({
                                type: "put",
                                url: "{{ url('back-to-draft-file') }}/" + recID + "?&reason=" + reason,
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
                                        if (errors.id) {
                                            $('#rel_id-error').html(errors.id[0]);
                                        }
                                    }
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastrMessage('success', 'File is successfully Back to Draft',
                                            'Back to Draft!');
                                        populateFilesTable(response.files);
                                        $("#fileInfoModal").modal('hide');
                                    } else {
                                        toastrMessage('error', response, 'Whoops');
                                    }
                                }
                            });
                        }
                    });
                    // --- confirmation modal
                    // Function to show the confirmation modal and return a Promise
                    function showConfirmationModal(title, reason = false) {
                        return new Promise((resolve) => {
                            // Update the modal title
                            // $('#confirmationModal .modal-title').text(`${title}`);
                            $('#confirmButton').text(`${title}`);
                            $('#reason_box').hide();
                            $('#confirm_reason').val("");
                            $('#confirm_reason-error').text("");
                            if (reason) {
                                $('#reason_box').show();
                            }
                            // Show the modal
                            $('#confirmationModal').modal('show');
                            // Handle Confirm button click
                            $('#confirmButton').off('click').on('click', function() {
                                if (reason && $('#confirm_reason').val() == "") {
                                    $('#confirm_reason-error').text("Reason is required.");
                                    return false;
                                }
                                $('#confirmationModal').modal('hide'); // Hide the modal
                                resolve(true); // Resolve with true
                            });
                            // Handle Cancel button click
                            $('#cancelButton').off('click').on('click', function() {
                                $('#confirmationModal').modal('hide'); // Hide the modal
                                resolve(false); // Resolve with false
                            });
                        });
                    }
                    $(document).on('click', '.preview-link', function(e) {
                        e.preventDefault();
                        // Get the data attributes
                        const type = $(this).data('type'); // 'image' or 'pdf'
                        const src = $(this).data('src'); // Source file path
                        // Hide both preview elements initially
                        $('#imagePreview').hide();
                        $('#pdfPreview').hide();
                        $('#imagePreview').attr('src', '');
                        $('#pdfPreview').attr('data', '');
                        if (type === 'image') {
                            // Show image preview
                            $('#imagePreview').attr('src', src).show();
                        } else if (type === 'pdf') {
                            // Show PDF preview using the <object> tag
                            let obj = document.getElementById('pdfPreview');
                            let newObj = obj.cloneNode(true);
                            newObj.data = src;
                            obj.parentNode.replaceChild(newObj, obj);
                            $('#pdfPreview').show();
                            $('#pdfDownloadLink').attr('href', src); // Update download link
                        }
                        // Open the modal
                        $('#previewModal').modal('show');
                    });

                    function limit(element, max_chars = 9) {
                        if (element.value.length > max_chars) {
                            element.value = element.value.substr(0, max_chars);
                        }
                    }
                    $('#country').change(function() {
                        if ($('#country').val() != {{ config('dn_constants.patient_default_country') }}) {
                            $('#region').val(null).change();
                            $('#region').attr('disabled', '');
                            $('#zone').val(null).change();
                            $('#zone').attr('disabled', '');
                            $('#kebelle').val('');
                            $('#kebelle').attr('readonly', 'readonly');
                        } else {
                            $('#region').removeAttr('disabled');
                            $('#zone').removeAttr('disabled');
                            $('#kebelle').removeAttr('readonly');
                        }
                    });
                    // record save
                    function paymentOrderSave() {
                        // error labels
                        $('.pt-error-label').text('');
                        let form = $("#poForm")[0];
                        var formData = new FormData(form);
                        $.ajax({
                            type: "POST",
                            url: "{{ url('save-payment-order') }}/paymentorder",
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
                                displayFormErrors(errors);
                            },
                            success: function(response) {
                                if (response.success) {
                                    // toastrMessage('success', 'Payment order is successfully saved', 'Save!');
                                    updatePaymentCardtables();
                                    $("#poFormModal").modal('hide');
                                    if (response.payment_order) {
                                        $('#pocardid').val(response.payment_order.card_id);
                                        viewOrderDetails(response.payment_order.id, response.payment_order.card_id);
                                    }
                                } else {
                                    toastrMessage('error', response, 'Whoops');
                                }
                            }
                        });
                    }

                    function displayFormErrors(errors) {
                        const errorFields = {
                            'patient': '#patient-error',
                            'service': '#service-error',
                            'qty': '#qty-error',
                            'discount': '#discount-error',
                            'invoice_type': '#invoice_type-error',
                            'percentamount': '#percentamount-error',
                            'creditpercentamount': '#creditpercentamount-error'
                        };
                        // Display errors for each field
                        Object.keys(errorFields).forEach(field => {
                            if (errors[field]) {
                                $(errorFields[field]).html(errors[field][0]);
                            }
                        });
                    }
                    /**
                     * Clear all error messages
                     */


                    $(document).on('change', '.form-control', function() {
                        const errorElement = $(this).closest('.errorclear').find('.text-danger strong');
                        errorElement.text('');
                    });
                    $('#add-row-btn').on('click', function() {
                        const lastRow = $('#services-table tbody tr:last');
                        // If this is not the first row, validate the last row
                        if (lastRow.length > 0 && !validateRow(lastRow)) {
                            // showToast('Please complete the current service row before adding a new one');
                            toastrMessage('error', 'Please complete the current service row before adding a new one', 'Error!');
                            return;
                        }
                        PaymentorderaddNewRow();
                        renumberRows();
                        //calculateSummary(); // Add this line
                        PaymentordercalculateSummary();
                    });

                    function validateRow(row) {
                        let isValid = true;
                        // Validate category
                        const category = row.find('.category').val();
                        if (!category) {
                            row.find('.category').addClass('is-invalid');
                            isValid = false;
                        } else {
                            row.find('.category').removeClass('is-invalid');
                        }
                        // Validate service
                        const service = row.find('.service').val();
                        if (!service) {
                            row.find('.service').addClass('is-invalid');
                            isValid = false;
                        } else {
                            row.find('.service').removeClass('is-invalid');
                        }
                        return isValid;
                    }

                    function showToast(message) {
                        // Remove existing toasts
                        $('.toast').remove();

                        const toast = $(`
                    <div class="toast align-items-center text-white bg-danger border-0 position-fixed bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                `);

                        $('body').append(toast);
                        new bootstrap.Toast(toast[0]).show();
                    }

                    function addNewRow() {
                        const newRow = $('<tr>').addClass('align-middle');

                        // Row number cell (will be updated during renumbering)
                        newRow.append('<td class="row-number text-center"></td>');

                        // Category dropdown with validation
                        const categoryCell = $('<td>');
                        const categorySelect = $('<select name="category[]">')
                            .addClass('form-control form-control-sm select2 category')
                            .append('<option value="">Select Category</option>');

                        // Populate categories from new data structure
                        $.each(services, function(categoryId, categoryData) {
                            categorySelect.append(`<option value="${categoryId}">${categoryData.name}</option>`);
                        });

                        categoryCell.append(categorySelect);
                        newRow.append(categoryCell);

                        // Service dropdown with validation
                        const serviceCell = $('<td>');
                        const serviceSelect = $('<select name="service[]">')
                            .addClass('form-control form-control-sm select2 service')
                            .append('<option value="">Select Service</option>');

                        serviceCell.append(serviceSelect);
                        newRow.append(serviceCell);

                        // Service code (readonly)
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'text',
                                name: "code[]",
                                class: 'form-control form-control-sm code',
                                readonly: true
                            })
                        ));

                        // Quantity
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: "qty[]",
                                class: 'form-control form-control-sm quantity',
                                min: '1',
                                value: '1'
                            })
                        ));
                        // Price type dropdown
                        const priceTypeSelect = $('<select name="price_type[]">').addClass(
                            'form-control form-control-sm select2 price-type');
                        $.each(priceTypes, function(index, type) {
                            priceTypeSelect.append(`<option value="${type}">${type}</option>`);
                        });
                        newRow.append($('<td>').append(priceTypeSelect));
                        // Unit price
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: "unit_price[]",
                                class: 'form-control form-control-sm unit-price',
                                min: '0',
                                step: '0.01',
                                readonly: true
                            })
                        ));
                        // Discount
                        newRow.append($('<td>').append(
                            $('<div>').addClass('input-group input-group-sm').append(
                                $('<input>').attr({
                                    type: 'number',
                                    name: "discount[]",
                                    class: 'form-control discount',
                                    min: '0',
                                    max: '100',
                                    step: '0.01',
                                    value: '0'
                                }),
                                // $('<span>').addClass('input-group-text').text('%')
                            )
                        ));
                        // Total (calculated)
                        newRow.append($('<td>').append(
                            $('<input>').attr({
                                type: 'number',
                                name: "total_price[]",
                                class: 'form-control form-control-sm total',
                                readonly: true
                            })
                        ));
                        // Delete button
                        newRow.append($('<td>').addClass('text-center').append(
                            $('<button>').addClass('btn btn-danger btn-sm delete-btn')
                            .attr('type', 'button')
                            .html('<i class="fa fa-trash"></i>')
                        ));
                        // Add row to table
                        $('#services-table tbody').append(newRow);
                        // Set up event handlers for the new row
                        setupRowEventHandlers(newRow);
                        // Focus on the category dropdown of the new row
                        newRow.find('.category').focus();
                    }
                    // Set up event handlers for a row
                    function setupRowEventHandlers(row) {
                        // Category change handler
                        row.find('.category').on('change', function() {
                            const categoryId = $(this).val();
                            const serviceSelect = row.find('.service');
                            // Clear and repopulate services
                            serviceSelect.empty().append('<option value="">Select Service</option>');
                            if (categoryId && services[categoryId]) {
                                $.each(services[categoryId].services, function(index, service) {
                                    serviceSelect.append(
                                        `<option value="${service.id}" data-code="${service.code}" data-price="${service.unit_price}">${service.name}</option>`
                                    );
                                });
                            }
                            // Clear dependent fields
                            row.find('.code, .unit-price, .total').val('');
                            // Remove validation classes when user makes a selection
                            $(this).removeClass('is-invalid');
                        });
                        // Service change handler
                        row.find('.service').on('change', function() {
                            const selectedOption = $(this).find('option:selected');
                            const code = selectedOption.data('code');
                            const price = selectedOption.data('price');
                            if (code && price !== undefined) {
                                row.find('.code').val(code);
                                row.find('.unit-price').val(price);
                                calculateTotal(row);
                            } else {
                                row.find('.code, .unit-price, .total').val('');
                            }
                            // Remove validation classes when user makes a selection
                            $(this).removeClass('is-invalid');
                            PaymentordercalculateSummary(); // Add this line
                        });
                        // Quantity, discount, unit price change handlers
                        row.find('.quantity, .discount, .unit-price').on('input', function() {
                            calculateTotal(row);
                            PaymentordercalculateSummary(); // Add this line
                        });
                        // Delete button handler
                        row.find('.delete-btn').on('click', function() {
                            $(this).closest('tr').remove();
                            renumberRows();
                            PaymentordercalculateSummary(); // Add this line
                        });
                    }
                    // Calculate row total
                    function calculateTotal(row) {
                        const quantity = parseFloat(row.find('.quantity').val()) || 0;
                        const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
                        const discount = parseFloat(row.find('.discount').val()) || 0;
                        const discountAmount = (unitPrice * quantity) * (discount / 100);
                        const total = (unitPrice * quantity) - discountAmount;
                        row.find('.total').val(total.toFixed(2));
                    }

                    function calculateSummary() {
                        let subTotal = 0;
                        const rows = $('#services-table tbody tr');
                        // Calculate sub total
                        rows.each(function() {
                            const rowTotal = parseFloat($(this).find('.total').val()) || 0;
                            subTotal += rowTotal;
                        });
                        // Calculate other values
                        const tax = subTotal * (taxRate / 100);
                        const grandTotal = subTotal + tax;
                        const withhold = grandTotal * (withholdRate / 100);
                        const netPay = grandTotal - withhold;
                        const serviceCount = rows.length;
                        // Update summary fields
                        $('#sub-total').val(subTotal.toFixed(2));
                        $('#tax').val(tax.toFixed(2));
                        $('#grand-total').val(grandTotal.toFixed(2));
                        $('#withhold').val(withhold.toFixed(2));
                        $('#net-pay').val(netPay.toFixed(2));
                        $('#service-count').val(serviceCount);
                    }

                    function renumberRows() {
                        $('#services-table tbody tr').each(function(index) {
                            $(this).find('.row-number').text(index + 1);
                        });
                    }

                    function numformat(val) {
                        return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                </script>
            @endsection