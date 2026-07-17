@extends('layout.app1')
@section('title')
@endsection
@section('styles')
  <style>
      .dataTables_processing {
          display: none !important;
      }

    .accordion-header-biometics {
      font-size: 15px;
      font-weight: 600;
      background-color: #f8f9fa; /* optional */
      border-radius: 6px;
    }

    .accordion-header-biometics:hover {
      background-color: #e9f0ff;
    }

    .accordion-body-biometics {
      transition: height 0.3s ease;
      border-radius: 6px;
      margin-top: 4px;
    }

    /* Extra small buttons */
    .btn-xs {
        padding: 2px 6px;      /* very small padding */
        font-size: 10px;       /* smaller font */
        line-height: 1.2;      /* tighter text */
        border-radius: 3px;    /* smaller rounded corners */
    }
  </style>
@endsection
@section('content')

<section id="responsive-datatable">
  <div class="app-content content">




    <div class="card">
      <div class="card-body">
      <div class="d-flex justify-content-between align-items-center">
          <!-- Left: Title & Refresh Icon -->
          <div class="d-flex align-items-center">
              <h4 class="font-weight-bolder m-0 align-items-center">
                  {{-- <i class="fas fa-users text-primary fs-1 me-3"></i> </h4> --}}

        <!-- Title -->
        <h4 class="mb-0 me-4">Clients
                  <i data-feather="refresh-cw" class="text-info" onclick="refresh_clients_table()"
                      style="width: 18px; height: 18px; cursor: pointer;"></i>
          </h4>
          </div>
          <!-- Right: Add Button (Auto-adjusts spacing) -->
          <button type="button" class="btn btn-gradient-info btn-sm clientAddButton" onclick="openAddClientModal()">
              <i data-feather="plus"></i>
              <span class="d-none d-md-inline">Add</span>
              <span class="d-inline d-md-none">Add</span> <!-- mobile view-->
          </button>
      </div>
                                <hr class="m-1">
      <div class="d-flex justify-content-between align-items-center">
            <!-- Stats Cards - Scrollable on mobile -->
        <div class="d-flex flex-grow-1 pb-1 stats-container">
              <!-- Active Clients -->
              <div class="stat-item">
                  <div class="media">
                      <div class="avatar bg-light-success mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="client_active">{{ $client_active }}</span>
                          <p class="card-text font-small-3 mb-0">Active Clients</p>
                      </div>
                  </div>
              </div>

              <!-- Inactive Clients -->
              <div class="stat-item">
                  <div class="media">
                      <div class="avatar bg-light-secondary mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="client_inactive">{{ $client_inactive }}</span>
                          <p class="card-text font-small-3 mb-0">Inactive Clients</p>
                      </div>
                  </div>
              </div>

                            <!-- Module Cards (Dynamic) -->
              @foreach($modules as $module)
                  @php
                      $count = $module_stats->where('name', $module->name)->first();
                  @endphp
                  <div class="stat-item">
                      <div class="media">
                          <div class="avatar bg-light-warning mr-1">
                              <div class="avatar-content">
                                  {!! $module->icon !!}
                              </div>
                          </div>
                          <div class="media-body my-auto mr-1">
                              <span class="font-weight-bolder mb-0">{{ $count->client_count ?? 0 }}</span>
                              <p class="card-text font-small-3 mb-0">{{ $module->name }} Clients</p>
                          </div>
                      </div>
                  </div>
              @endforeach


              <!-- Total Clients -->
              <div class="stat-item">
                  <div class="media">
                      <div class="avatar bg-light-danger mr-1">
                          <div class="avatar-content">
                              <i data-feather="users" class="avatar-icon"></i>
                          </div>
                      </div>
                      <div class="media-body my-auto mr-1">
                          <span class="font-weight-bolder mb-0" data-stat="clients_total">{{ $clients_total }}</span>
                          <p class="card-text font-small-3 mb-0">Total Clients</p>
                      </div>
                  </div>
              </div>
          </div>

      </div>
        <hr class="m-1">
      <div class="card-datatable table-responsive p-1">
        <table id="clients-table" class="table table-bordered table-striped table-hover preserve-case">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Client</th>
              <th>Phone Number</th>
              <th>Gender</th>
              <th>Age</th>
              <th>Wellness</th>
              <th>Loyalty</th>
              <th>Status</th>
              <th>Action</th>
              <th>Client Id</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
        </table>
      </div>
    </div>
  </div>
  </div>


</section>

<form id="frm_client">
  @csrf
  <div class="modal fade" id="clientaddmoal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleNew" aria-hidden="true">
      <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="add_clien_modal_title">AddClient</h5>
                  <div class="row">
                      <div style="text-align: right;" id="statusdisplay_add"></div>

                      <div id="info_add_client" class="pt-html-label mr-2">
                        Client ID: <b id="client_id_add">PT000003/24-25</b>
                        <br>Client Status: <b><span class="text-secondary" id="client_status_add"></span></b>
                      </div>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">×</span>
                      </button>
                  </div>
              </div>
              <div class="modal-body scroll scrdiv">
                  <div class="col-xl-12">
                    <div class="row">
                      <!-- Left Side (Basic, Address, Other, Medical) -->
                      <div class="col-xl-8 col-lg-6">
                          <!-- Basic Information -->
                          <fieldset class="fset">
                              <legend>Basic Information</legend>
                              <div class="form-row">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                  <input class="form-check-input me-2" type="checkbox" id="isEmployee" name="is_employee">
                                  <label class="form-check-label fw-bold mb-0" for="isEmployee">Is an employee</label>
                                </div>
                                <div class="form-group col-8" id="search_box"  style="display: none">
                                  <div class="form-row">
                                    <div class="form-group col-6">
                                      <select class="form-select select2" id="users" name="users" disabled>
                                        <option selected disabled value="">Select One</option>
                                        @foreach ($users as $user)
                                          <option value="{{ $user->id }}">{{ $user->FullName }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                  </div>

                                </div>
                              </div>


                              <div class="row">
                                  <div class="col-md-3">
                                      <label  for="title">Title
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="title" name="title">
                                        <option selected disabled value="">Select One</option>

                                        <option value="Mr">Mr</option>
                                        <option value="Ms">Ms</option>
                                        <option value="Mrs">Mrs</option>
                                        <option value="Dr">Dr</option>
                                        <option value="Prof.">Prof.</option>
                                        <option value="Amb">Amb</option>
                                        <option value="General">General</option>
                                        <option value="Brigadier">Brigadier</option>
                                        <option value="Major">Major</option>
                                        <option value="Colonel">Colonel</option>
                                        <option value="Captain">Captain</option>
                                      </select>
                                      @error('title') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                      <label class="form-label" for="first_name">First Name
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="first_name" name="first_name" >
                                      @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                      <label class="form-label" for="middle_name">Middle Name
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="middle_name" name="middle_name" >
                                      @error('middle_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                      <label class="form-label" for="last_name">Last Name</label>
                                      <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}">
                                      @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                      <label class="form-label" for="gender">Gender
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <select class="form-select select2" id="gender" name="gender">
                                          <option selected disabled value="">Select One</option>
                                          <option value="Male">Male</option>
                                          <option value="Female">Female</option>
                                      </select>
                                      @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                      <label class="form-label" for="dob">Date of Birth
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>

                                      <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">
                                      @error('dob') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>


                                  <div class="col-md-3">
                                      <label class="form-label" for="age">Age
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <input type="text" class="form-control" id="age" name="age" value="{{ old('age') }}" placeholder="e.g., 30">
                                      @error('age') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-md-3">
                                      <label class="form-label" for="nationality">Nationality
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="nationality" name="nationality">
                                          <option selected disabled value="">Select One</option>
                                         @foreach ($countries as $item)
                                          <option value="{{ $item->id }}"
                                              {{ $item->name === 'Ethiopia' || $item->id === 59 ? 'selected' : '' }}>
                                              {{ $item->name }}
                                          </option>
                                        @endforeach
                                      </select>
                                      @error('nationality') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3">
                                    <label class="form-label" for="blood_type">Blood Type
                                      <span class="text_denger_custom">*</span>
                                    </label>
                                    <select class="form-select select2" id="blood_type" name="blood_type">
                                        <option selected disabled value="">Select One</option>
                                        <option value="A+">A</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="Unknown">Unknown</option>
                                    </select>
                                    @error('blood_type') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3" hidden>
                                    <label class="form-label" for="registration_date">Registration Date</label>
                                    <span class="text_denger_custom">*</span>
                                    <input type="date" class="form-control" id="registration_date" name="registration_date"
                                         value="{{ old('registration_date', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                                          {{-- min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" --}}
                                          max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                                    @error('registration_date') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-3" hidden>
                                      <label class="form-label" for="tin">TIN</label>
                                      <input type="text" class="form-control" id="tin" name="tin" value="{{ old('tin') }}" placeholder="e.g., 1234567890">
                                      @error('tin') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-md-3">
                                      <label class="form-label" for="status">Status
                                        <span class="text_denger_custom">*</span>
                                      </label>

                                      <select class="form-select select2" id="status" name="status">
                                          {{-- <option selected disabled value="">Select One</option> --}}
                                          <option value="Active" selected>Active</option>
                                          <option value="Inactive">Inactive</option>
                                      </select>
                                      @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>

                          <!-- Address Information -->
                          <fieldset class="fset">
                              <legend>Address Information</legend>
                              <div class="row">
                                {{-- <div class="col-md-4">
                                  <label class="form-label" for="primary_phone">Primary Phone Number
                                      <span class="text_denger_custom">*</span>
                                  </label>
                                  <input type="tel" class="form-control phone-input" id="primary_phone" name="primary_phone"
                                         value="{{ old('primary_phone') }}"
                                         placeholder="+251-911-11-11-11"

                                         pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">
                                  <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                  @error('primary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                              </div>

                              <div class="col-md-4">
                                  <label class="form-label" for="secondary_phone">Secondary/Family Phone Number</label>
                                  <input type="tel" class="form-control phone-input" id="secondary_phone" name="secondary_phone"
                                         value="{{ old('secondary_phone') }}"
                                         placeholder="+251-911-11-11-11"
                                         pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">
                                  <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                  @error('secondary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                              </div> --}}
                              <div class="col-md-4">
                                <label class="form-label" for="primary_phone">
                                  Primary Phone Number <span class="text_denger_custom">*</span>
                                  <span class="ms-1"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Required if secondary phone is empty. Format must be +251-911-11-11-11.">
                                    <i class="fas fa-circle-question text-secondary" style="font-size: 0.9rem; cursor: help;"></i>
                                  </span>
                                </label>

                                <input type="tel" class="form-control phone-input"
                                       id="primary_phone"
                                       name="primary_phone"
                                       value="{{ old('primary_phone') }}"
                                       placeholder="+251-911-11-11-11"
                                       pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">

                                <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                @error('primary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                              </div>

                              <div class="col-md-4">
                                <label class="form-label" for="secondary_phone">
                                  Secondary/Family Phone Number
                                  <span class="ms-1"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Optional. Must differ from primary phone. Format: +251-911-11-11-11.">
                                    <i class="fas fa-circle-question text-secondary" style="font-size: 0.9rem; cursor: help;"></i>
                                  </span>
                                </label>

                                <input type="tel" class="form-control phone-input"
                                       id="secondary_phone"
                                       name="secondary_phone"
                                       value="{{ old('secondary_phone') }}"
                                       placeholder="+251-911-11-11-11"
                                       pattern="\+251-\d{3}-\d{2}-\d{2}-\d{2}">

                                <small class="form-text text-muted">Format: +251-XXX-XX-XX-XX</small>
                                @error('secondary_phone') <div class="text-danger">{{ $message }}</div> @enderror
                              </div>


                              <div class="col-md-4">
                                  <label class="form-label" for="email">Email</label>
                                  <input type="email" class="form-control" id="email" name="email"
                                         value="{{ old('email') }}"
                                         placeholder="email@gmail.com"
                                         pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                  <small class="form-text text-muted">Format: user@domain.com</small>
                                  @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                              </div>



                                  <div class="col-md-4">
                                      <label class="form-label" for="country">Country
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="country" name="country">
                                        <option disabled value="">Select One</option>
                                        @foreach ($countries as $item)
                                          <option value="{{ $item->id }}"
                                              {{ $item->name === 'Ethiopia' || $item->id === 59 ? 'selected' : '' }}>
                                              {{ $item->name }}
                                          </option>
                                        @endforeach

                                    </select>
                                      @error('country') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="region_city">Region/City
                                        <span class="text_denger_custom">*</span>
                                      </label>
                                      <select class="form-select select2" id="region_city" name="region_city"   onchange="fetchSubcities()" >
                                          <option selected disabled value="">Select One</option>
                                          @foreach ($regions as $region)
                                          <option value="{{ $region->id }}">{{ $region->city_name }}</option>
                                          @endforeach
                                      </select>
                                      @error('region_city') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="zone_subcity">Zone/Subcity
                                        <span class="text_denger_custom">*</span>

                                      </label>
                                      <div >
                                        <select class="form-select select2 flex-grow-1" id="zone_subcity" name="zone_subcity">
                                          <option selected disabled value="">Select One</option>
                                        </select>

                                        <!-- Spinner (initially hidden) -->
                                        <div id="zone_loader" class="ms-2" style="display: none;">
                                          <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                          </div>
                                        </div>
                                      </div>
                                      @error('zone_subcity') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>

                                  <div class="col-md-4">
                                      <label class="form-label" for="kebele">Kebele</label>
                                      <input type="text" class="form-control" id="kebele" name="kebele" value="{{ old('kebele') }}" placeholder="e.g., 01">
                                      @error('kebele') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="house_number">House Number</label>
                                      <input type="text" class="form-control" id="house_number" name="house_number" value="{{ old('house_number') }}" placeholder="e.g., 0032">
                                      @error('house_number') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="street_address">Street Address</label>
                                      <input type="text" class="form-control" id="street_address" name="street_address" value="{{ old('street_address') }}" placeholder="e.g., abebe bikila st.">
                                      @error('street_address') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>

                          <!-- Other Information -->
                          <fieldset class="fset">
                              <legend>Other Information</legend>
                              <div class="row">
                                  <div class="col-md-4">
                                      <label class="form-label" for="occupation">Occupation
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>
                                      <select class="form-select select2" id="occupation" name="occupation">
                                          <option selected disabled value="">Select One</option>
                                          <option value="Employed">Employed</option>
                                          <option value="Self-employed">Self-employed</option>
                                          <option value="Student">Student</option>
                                          <option value="Others">Others</option>
                                          <option value="Unknown">Unknown</option>
                                      </select>
                                      @error('occupation') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="marital_status">Marital Status
                                        {{-- <span class="text_denger_custom">*</span> --}}
                                      </label>
                                      <select class="form-select select2" id="marital_status" name="marital_status">
                                          <option selected disabled value="">Select One</option>
                                          <option value="Single">Single</option>
                                          <option value="Married">Married</option>
                                          <option value="Divorced">Divorced</option>
                                          <option value="Widowed">Widowed</option>
                                          <option value="Unknown">Unknown</option>

                                      </select>
                                      @error('marital_status') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-md-4">
                                      <label class="form-label" for="religion">Religion</label>
                                      <select class="form-select select2" id="religion" name="religion">
                                          <option selected disabled value="">Select One</option>
                                          <option value="Orthodox">Orthodox</option>
                                          <option value="Muslim">Muslim</option>
                                          <option value="Protestant">Protestant</option>
                                          <option value="Catholic">Catholic</option>
                                          <option value="Unspecified">Unspecified</option>
                                      </select>
                                      @error('religion') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>

                      </div>

                      <!-- Right Side (Emergency Contact, Profile Photo, Identification Document) -->
                      <div class="col-xl-4 col-lg-4">
                          <!-- Emergency Contact Information -->
                          <fieldset class="fset">
                              <legend>Emergency Contact Information</legend>
                              <div class="row">
                                  <div class="col-xl-12 col-lg-12">
                                      <label class="form-label" for="emergency_name">Full Name</label>
                                      <input type="text" class="form-control" id="emergency_name" name="emergency_name" value="{{ old('emergency_name') }}" placeholder="e.g., John Doe">
                                      @error('emergency_name') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-12 col-lg-12">
                                      <label class="form-label" for="emergency_phone">Phone Number</label>
                                      <input type="number" class="form-control" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}" placeholder="e.g., +251-911-12-1314">
                                      @error('emergency_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                                  <div class="col-xl-12 col-lg-12">
                                      <label class="form-label" for="emergency_street_address">Street Address</label>
                                      <input type="text" class="form-control" id="emergency_street_address" name="emergency_street_address" value="{{ old('emergency_street_address') }}" placeholder="e.g., abebe bikila st.">
                                      @error('emergency_street_address') <div class="text-danger">{{ $message }}</div> @enderror
                                  </div>
                              </div>
                          </fieldset>

                          <!-- Profile Photo and Identification Document -->
                          <fieldset class="fset mt-0.5">
                            <legend>File Uploads</legend>

                                    <div class="row">
                                        <!-- Profile Photo -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="profile_photo_input">Profile Photo</label>
                                            <div class="input-group">
                                                <!-- File name -->
                                                <input type="text" class="form-control" placeholder="No file chosen" id="profile_photo_text" readonly>

                                                <!-- Upload button -->
                                                <label class="input-group-text btn btn-info mb-0" for="profile_photo_input">
                                                    Choose
                                                    <input type="file" class="form-control d-none" name="profile_photo" id="profile_photo_input" accept="image/*"
                                                          onchange="document.getElementById('profile_photo_text').value = this.files[0]?.name || ''">
                                                </label>

                                                <!-- Camera button (only for photo) -->
                                                <button type="button" class="btn btn-secondary"
                                                        onclick="startWebcam();"
                                                        data-toggle="modal" data-target="#photoCaptureModal"
                                                        title="Take a photo">
                                                    <i class="fa fa-camera"></i>
                                                </button>
                                            </div>

                                            @error('profile_photo') <div class="text-danger">{{ $message }}</div> @enderror

                                            <!-- Preview + Remove -->
                                            <div class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                <img src="{{ old('profile_photo_preview', 'image/spa_placeholder_photo.png') }}"
                                                    alt="Profile Photo"
                                                    id="profile_photo_preview"
                                                    class="img-thumbnail clickable-image_client_form"
                                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">

                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn" title="Remove"
                                                        onclick="removeImage('profile_photo_preview', 'profile_photo_input', 'profile_photo_text', 'image/spa_placeholder_photo.png')"
                                                        style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                    &times;
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Identification Document -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="id_doc_input">Identification Document</label>
                                            <div class="input-group">
                                                <!-- File name -->
                                                <input type="text" class="form-control" placeholder="No file chosen" id="id_doc_text" readonly>

                                                <!-- Upload button -->
                                                <label class="input-group-text btn btn-info mb-0" for="id_doc_input">
                                                    Choose
                                                    <input type="file" class="form-control d-none" name="identification_document" id="id_doc_input" accept="image/*,.pdf,.doc,.docx"
                                                          onchange="document.getElementById('id_doc_text').value = this.files[0]?.name || ''">
                                                </label>
                                            </div>

                                            @error('identification_document') <div class="text-danger">{{ $message }}</div> @enderror

                                            <!-- Preview + Remove -->
                                            <div class="pl-3 image-preview-wrapper mt-2 position-relative d-inline-block">
                                                <img src="{{ old('id_doc_preview', 'image/identificaon_documnet_placeholder.png') }}"
                                                    alt="ID Document"
                                                    id="id_doc_preview"
                                                    class="img-thumbnail clickable-image_client_form"
                                                    style="width: 100px; height: 100px; object-fit: cover;">

                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle remove-image-btn" title="Remove"
                                                        onclick="removeImage('id_doc_preview', 'id_doc_input', 'id_doc_text', 'image/identificaon_documnet_placeholder.png')"
                                                        style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; padding: 0;">
                                                    &times;
                                                </button>
                                            </div>
                                        </div>
                                    </div>


                        </fieldset>

                          <!-- Medical Information -->
                          <fieldset class="fset">
                            <legend>Medical Information</legend>
                            <div class="col-md-12">
                                <textarea class="form-control" rows="2" id="medical_info" name="medical_info" placeholder="Enter medical information in detail here">{{ old('medical_info') }}</textarea>
                                @error('medical_info') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </fieldset>
                      </div>
                  </div>
                  </div>
              </div>
              <div class="modal-footer">
                  <input type="hidden" name="client_id" id="client_id" value="">
                  <button type="submit" class="btn btn-info" id="submit_client"><i class="fas fa-plus"></i> Save</button>
                  <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"> <i class="fa-regular fa-xmark"></i> Close</button>
              </div>
          </div>
      </div>
  </div>
</form>
<!-- Photo Capture Modal -->
<div class="modal fade" id="photoCaptureModal" tabindex="-1" role="dialog" aria-labelledby="photoCaptureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-slide-right" role="document"> <!-- Added modal-dialog-slide-right class -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoCaptureModalLabel">Take a Photo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <video id="video" width="100%" height="400" autoplay></video>
                <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>
                <div class="mt-3 text-center">
                    <button type="button" class="btn btn-primary" onclick="capturePhoto()">Capture Photo</button>
                    <button type="button" class="btn btn-secondary ml-2" onclick="stopWebcam()">Stop</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="addConcertModal" tabindex="-1" aria-labelledby="addConcertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="addConcertModalLabel">Add Concent</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <form id="addConcertForm">
                  <input type="hidden" id="client_id" name="client_id">
                  <div class="mb-3">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" class="form-control" id="name" name="name" required>
                  </div>
                  <div class="mb-3">
                      <label for="type" class="form-label">Type</label>
                      <input type="text" class="form-control" id="type" name="type" required>
                  </div>
                  <div class="mb-3">
                      <label for="catagory" class="form-label">Category</label>
                      <input type="text" class="form-control" id="catagory" name="catagory" required>
                  </div>
                  <div class="mb-3" id="detailsContainer" style="display: none;">
                      <label for="details" class="form-label">Details</label>
                      <textarea class="form-control" id="details" name="details"></textarea>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="submitConcertForm()">Save</button>
          </div>
      </div>
  </div>
</div>

<div class="modal fade" id="clientInfoModal" tabindex="-1" aria-labelledby="clientInfoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="clientInfoModalLabel">Client Info</h5>
        <div class="row">
            {{-- <div style="text-align: right;" id="client_id_info"></div> --}}

            <div id="patientStatusLabel" class="pt-html-label mr-2">
              Client ID: <b id="client_id_info">PT000003/24-25</b>
              <br>Client Status: <b><span class="text-secondary" id="client_info_status"></span></b>
            </div>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
      </div>
      <div class="modal-body">
        <div style="display: flex; background-color: #f8f9fa;">

          <div class="card col-md-12">
            <div class="card-header d-flex justify-content-between align-items-center py-2">
              <small style="font-weight: bold; font-size: 1.1em;">Basic and Other Information</small>
              <b id="clientDetailsAccordionToggle" class="text-primary cursor-pointer"
                 data-toggle="collapse" data-target="#clientDetailsCollapse">
                  – Collapse
              </b>
          </div>


            <!-- Collapsible Content -->
            <div id="clientDetailsCollapse" class="collapse show">
              <div class="d-flex" >
                <!-- Profile Section (Fixed Left) -->
                {{-- <div clas style="width: 300px; min-width: 300px; border-right: 1px solid #dee2e6; padding-top: 10px;">
                  <div class="profile-section pl-2">
                    <img id="clientPicture" class="img-thumbnail clickable-image_client_form" src="image/spa_placeholder_photo.png" alt="Profile Picture" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">
                    <div id="client_loyalty" class="loyalty-status-box"></div>
                  </div>
                  <div class="text-center" style="font-size: 1.2em; font-weight: bold; margin-top: 10px;" id="clientName"></div>
                  <div class="ml-3" style="margin-top: 15px; text-align: left; font-size: 0.9em; color: #555;">
                    <p>Client ID: <strong id="clientId"></strong></p>
                    <p>Gender: <strong id="clientGender"></strong></p>
                    <p>DoB: <strong id="clientDob"></strong></p>
                    <p>Age: <strong id="clientAge"></strong></p>
                    <p>Phone: <strong id="clientPhone"></strong></p>
                  </div>
                </div> --}}
                <div class="pr-1" style="width: 400px; min-width: 300px; border-right: 1px solid #dee2e6; padding-top: 50px; display: flex;">
                  <div class="profile-section" style="flex-shrink: 0; margin-right: 15px; position: relative;">
                    <img id="clientPicture" class="img-thumbnail clickable-image_client_form" src="image/spa_placeholder_photo.png" alt="Profile Picture" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">

                    <div id="client_loyalty" style="position: absolute; bottom: 55px; left: 35%; transform: translateX(-12%); font-size: 0.75em; white-space: nowrap; font-weight: bold;">
                        N/A
                    </div>



                    <div id="client_active_status" style="position: absolute; bottom:80px; left: 65%; transform: translateX(-12%); background-color: #f0f0f0; color: #8B4513; padding: 2px 8px; border-radius: 10px; font-size: 0.75em; white-space: nowrap; border: 1px solid #dcdcdc; font-weight: bold;">
                       N/A
                    </div>
                  </div>
                  <div style="flex-grow: 2; text-align: left; font-size: 0.9em;">
                    <p style="margin-bottom: 1px;">Client ID: <strong id="clientId">PT000012/24-25</strong></p>
                    <p style="margin-bottom: 1px;">Name: <strong id="clientName">Mr. G/Medhne Haben</strong></p>
                    <p style="margin-bottom: 1px;">Gender: <strong id="clientGender">Male</strong></p>
                    <p style="margin-bottom: 1px;">Age: <strong id="clientAge">20</strong></p>
                    <p style="margin-bottom: 1px;">DoB: <strong id="clientDob">N/A</strong></p>
                    <p style="margin-bottom: 1px;">Blood Type: <strong id="clientBloodType">A</strong></p>
                  </div>
                </div>

                <!-- Tab Section (Centered) -->
                <div style="flex-grow: 1;">
                  <div class="d-flex justify-content-center">
                      <ul class="nav nav-tabs" id="clientServiceTabs_1" role="tablist">
                          <li class="nav-item">
                              <a class="nav-link active" id="recreation-services-tab" data-toggle="tab" href="#basic_info"
                                  role="tab" aria-controls="recreation-services" aria-selected="true">Basic Info</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" id="consent-forms-tab" data-toggle="tab" href="#beniefier_info" role="tab"
                                  aria-controls="consent-forms" aria-selected="false">Benefiter/Insurance Info</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" id="tab3-tab" data-toggle="tab" href="#relatives_info" role="tab"
                                  aria-controls="tab3" aria-selected="false">Relatives Info</a>
                          </li>
                      </ul>
                  </div>

                  <div  class="tab-content pb-0" id="clientServiceTabsContent_1" style="margin-top: 0px;">
                      <div class="tab-pane fade show active" id="basic_info" role="tabpanel" aria-labelledby="recreation-services-tab">

                          <div class="row">
                            <!-- Left Column -->
                            <div class="pl-2" style="flex: 0.3; padding: 15px 15px 0px 15px; border-right: 1px solid #dee2e6;">
                                <p style="margin-bottom: 0px;"><label>Occupation:</label> <strong
                                        id="clientOccupation">Self-Employed</strong></p>
                                <p style="margin-bottom: 0px;"><label>Marital Status:</label> <strong
                                        id="clientMaritalStatus">Single</strong></p>
                                <p style="margin-bottom: 0px;"><label>Religion:</label> <strong
                                        id="clientReligion">Orthodox</strong></p>
                                <p style="margin-bottom: 0px;"><label>Medical Information:</label></p>
                                <ul id="clientMedicalInfo" style="margin-bottom: 0px;">
                                    <li>Lorem ipsum dolor</li>
                                    <li>Lorem ipsum bana</li>
                                    <li>Lorem ipsum</li>
                                    <li>Lorem ipsum vista</li>
                                    <li>Lorem ipsum para</li>
                                </ul>
                            </div>

                            <!-- Middle Column -->
                            <div style="flex: 0.4; padding: 10px 10px 0px 10px; border-right: 1px solid #dee2e6;">
                                <p style="margin-bottom: 0px;"><label>Registered on:</label> <strong
                                        id="clientRegistrationDate">2025-05-22</strong></p>
                                <p style="margin-bottom: 0px;"><label>Nationality:</label> <strong
                                        id="clientNationality">Ethiopia</strong></p>
                                <p style="margin-bottom: 0px;"><label> Phone: <i class="fa fa-phone"></i></label> <strong id="clientPhone">+251911100174, N/A</strong>
                                </p>
                                <p style="margin-bottom: 0px;"><label>  Email: <i class="fa fa-envelope"></i></label> <strong id="clientEmail">N/A</strong></p>
                                <p style="margin-bottom: 0px;"><label>  Full Address: <i class="fa fa-envelope"></i></label> <strong id="clientAddress">, Arada Sub-City,
                                        Addis Ababa, Ethiopia</strong></p>
                                <p style="margin-bottom: 0px;"><label> Street Address: <i class="fa fa-map"></i></label> <strong
                                        id="clientStreetAddress">N/A</strong></p>
                                <p style="margin-bottom: 0px;"><label>Identification:</label>
                                  <strong   id="clientIdentificationId">
                                    <a href="" class="id-link" target="_blank" id="clientIdentificationId">N/A</a>

                                      </strong>
                                </p>
                            </div>

                            <!-- Right Column (Emergency Info) -->
                            <div style="flex: 0.4; padding: 10px 10px 0px 10px;">
                                <div style="background-color: #ffe6e6; border: 1px solid #ffcccc; padding: 15px; border-radius: 1px;">
                                    <h6 style="color: #dc3545; margin-bottom: 10px;">Emergency Information:</h6>
                                    <p style="margin-bottom: 0px;"><i class="fa fa-user"></i> <strong id="emergencyName">N/A</strong></p>
                                    <p style="margin-bottom: 0px;"><i class="fa fa-phone"></i> <strong id="emergencyPhone">N/A</strong></p>
                                    <p style="margin-bottom: 0px;"><i class="fa fa-home"></i> <strong id="emergencyAddress">N/A</strong></p>
                                </div>
                            </div>
                        </div>
                      </div>

                      <div class="tab-pane fade" id="beniefier_info" role="tabpanel" aria-labelledby="consent-forms-tab">
                          <div style="max-width: 600px; margin: 0 auto; border-right: 1px solid #dee2e6;">
                              <p>No Benefiter/Insurance Info available.</p>
                          </div>
                      </div>

                      <div class="tab-pane fade" id="relatives_info" role="tabpanel" aria-labelledby="tab3-tab">
                          <div style="max-width: 600px; margin: 0 auto; border-right: 1px solid #dee2e6;">
                              <p>No Relatives Info available.</p>
                          </div>
                      </div>
                  </div>
              </div>

                <!-- Log Section (Fixed Right) -->
              <div class="card" >
                  <div class="card-header">
                      <h6 class="card-title">Actions</h6>
                  </div>
                  <div class="card-body scroll scrdiv">
                      <ul class="timeline" id="vts_minilog" style="height: 11rem">
                      </ul>
                  </div>
              </div>


              </div>
            </div>
          </div>

        </div>

         <div style="font-family: Arial, sans-serif; shadow-sm">
            <div class="d-flex align-items-center ">
                <div class="d-flex justify-content-center flex-grow-1">
                  <ul class="nav nav-tabs" id="clientServiceTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Wellness</a>
                      </li>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="invoice-forms-tab" data-toggle="tab" href="#invoice-forms" role="tab" aria-controls="invoice-forms" aria-selected="false">Invoice</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="consent-forms-tab" data-toggle="tab" href="#consent-forms" role="tab" aria-controls="consent-forms" aria-selected="false">Consent Forms</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="tab3-tab" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false">Tab 3</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab" aria-controls="tab4" aria-selected="false">Tab 4</a>
                    </li>
                  </ul>
                </div>
                <button  onclick="openServiceModal()" class="btn btn-info ml-auto" id="Add_service_btn_add_concent" style="background-color: #6f42c1; border-color: #6f42c1;">
                  <i class="fa fa-plus"></i>  Add Wellness
                </button>
            </div>

            <div class="tab-content mt-1" id="clientServiceTabsContent">
              <!-- First Tab (Home) -->

              <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-start;">

                  <!-- Left: Recreation div -->
                  <!-- Left: Horizontal Recreation -->
                  <div id="recreation_div" style="flex: 1; display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-start;">
                    <!-- Add your horizontal content here -->
                  </div>
<div class="card biometric-card"      style="border-radius:10px; box-shadow:0 1px 4px rgba(0,0,0,0.08); border:none; min-width:750px; margin:auto;">

  <div class="card-body" style="padding:10px;">
    <h5 class="text-center"
        style="font-size:14px; font-weight:700;">
        Biometrics
    </h5>
   <div class="col-12">
        <div class="d-flex justify-content-center">
            <!-- Enrollment Header -->
            <div class="accordion-header-biometics just"
                onclick="toggleCard()"
                style="cursor:pointer; display:flex; justify-content:space-between;
                        align-items:center; padding:6px 10px;
                        background:#f5f5f5; border-radius:6px;">
              <strong style="font-size:13px;">
                Enrollment
                <span id="toggleIcon" style="transition: transform 0.3s;">▼</span>
              </strong>
            </div>
        </div>
                <!-- Enrollment Body -->
        <div id="bioCard"
             class="col-12 accordion-body-biometics d-flex justify-content-center "
             style="overflow:hidden; height:0; transition: height 0.3s;">
          <div style="width: 200px">
            <select id="deviceSelect"
                    class="form-control form-control-sm mb-2">
              <option>Loading devices...</option>
            </select>

            <div class="d-flex justify-content-between">
              <button id="btn-get-face-id"
                      class="btn btn-xs btn-info">
                Get FaceID
              </button>
              <button id="btn-get-fingerprint"
                      class="btn btn-xs btn-info">
                Get Fingerprint
              </button>
            </div>
          </div>
        </div>

      </div>
    <div class="row mt-2">


      <!-- LEFT SIDE : Enrollment + Face -->
      <div class="col-md-2" >

                    <h6 class="text-center"
                        style="font-size:12px; color:#4a6baf; font-weight:600;">
                      Face ID
                    </h6>


              <div class="row mt-4">


                  <div class="col-md-12 justify-content-center d-flex mb-2">
                    <img id="previewImg"
                                      src=""
                                      alt="Face ID not found"
                                      style="width:60px; height:60px;
                                              background:#f0f5ff;
                                              border-radius:50%;
                                              display:block;
                                              margin:auto;">
                  </div>
              </div>
      </div>
        <!-- Face Preview -->


      <!-- RIGHT SIDE : Fingerprints -->
      <div class="col-md-10">

        <h6 class="text-center"
            style="font-size:12px; color:#4a6baf; font-weight:600;">
          Fingerprints
        </h6>

        <div class="table-responsive">
          <table class="table table-borderless text-center mb-0"
                 style="font-size:10px;">
            <tbody>

              <!-- Right Hand -->
              <tr>
                <td>R-Thumb<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls rightthumblbl badge bg-danger">Not Reg.</span>
                </td>
                <td>R-Index<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls rightindexlbl badge bg-danger">Not Reg.</span>
                </td>
                <td>R-Middle<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls rightmiddlelbl badge bg-danger">Not Reg.</span>
                </td>
                <td>R-Ring<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls rightringlbl badge bg-danger">Not Reg.</span>
                </td>
                <td>R-Pinky<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls rightpinkylbl badge bg-danger">Not Reg.</span>
                </td>
              </tr>

              <!-- Left Hand -->
              <tr>
                <td>L-Thumb<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls leftthumblbl badge bg-danger">Not Reg.</span>
                </td>
                <td>L-Index<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls leftindexlbl badge bg-danger">Not Reg.</span>
                </td>
                <td>L-Middle<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls leftmiddlelbl badge bg-danger">Not Reg.</span>
                </td>
                <td>L-Ring<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls leftringlbl badge bg-danger">Not Reg.</span>
                </td>
                <td>L-Pinky<br><i class="fas fa-fingerprint"></i><br>
                  <span class="fingerprintcls leftpinkylbl badge bg-danger">Not Reg.</span>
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
              </div>

              <div class="tab-pane fade" id="invoice-forms" role="tabpane2" aria-labelledby="invoice-forms-tab">

              </div>
              <!-- Other Tabs -->
              <div class="tab-pane fade" id="consent-forms" role="tabpanel" aria-labelledby="consent-forms-tab">
                {{-- <div class="col-12 d-flex justify-content-end mb-0">
                  <div class="btn-group ml-auto ">
                    <!-- Main button -->
                    <button  class="btn btn-info" style="background-color: #6f42c1; border-color: #6f42c1;">
                      <i class="fa-solid fa-folder-plus"></i>    Consent
                    </button>

                    <!-- Dropdown toggle -->
                    <button type="button" id="concent_add" class="btn btn-info dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #6f42c1; border-color: #6f42c1;">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>

                    <!-- Dropdown menu -->
                    <div class="dropdown-menu  dropdown-menu-right">
                      <a class="dropdown-item" href="#" onclick="add_concent()">
                        <i class="fa fa-plus mr-1"></i> Add Concent
                      </a>
                      <a class="dropdown-item" href="#" onclick="send_concent_by('qrcode')">
                        <i class="fa fa-qrcode mr-1"></i> Send via QR Code
                      </a>
                      <a class="dropdown-item" href="#" onclick="send_concent_by('push')">
                        <i class="fa-solid fa-tablet-screen-button mr-1"></i> Send Via Tablet
                      </a>
                    </div>
                  </div>
                </div> --}}

                <input type="text" value="{{ $host }}" id="host_url" name="host_url" style="display: none;">

                <table id="concent_info" class="display table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Reference</th>
                      <th>Concent Type</th>
                      <th>Type</th>
                      <th>Collection mode</th>
                      <th>Encoded By</th>
                      <th>Collection Date</th>
                      <th>Expires on</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
              <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                <p>Content for Tab 3 will go here.</p>
              </div>
              <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
                <p>Content for Tab 4 will go here.</p>
              </div>
            </div>
        </div>
        </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-info" onclick="edit_client()"><i class="fa-solid fa-pen"></i> Edit</button>
        <input type="text" class="form-control" id="clientIdInput" name="clientIdInput" style="display: none;">
        <button id="closebutton" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->

<form id="consent-form" novalidate>
        @csrf
  <div class="modal fade" id="concet_form_modal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-scrollable" style="position: fixed; right: 1%; top: 0; bottom: 0; width: 76%; max-width: 90%; margin: 0; height: 200vh;">
        <div class="modal-content" style="height: 100%;">
          <div class="modal-header">
            <h5 class="modal-title" id="serviceModalLabel_concent">Add Consent Form</h5>
            <div class="row">
              {{-- <div class="me-3" id="status_display_concent" style="text-align: right;"></div>
              <div class="me-3" id="concet_id_info" style="text-align: right;"></div> --}}
              <div id="concent_code_status" class="pt-html-label mr-2">
                Concent ID: <b id="concet_id_info">N/A</b>
                <br>Concent Status: <b><span class="text-secondary" id="status_display_concent"></span></b>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
          </div>


          <!-- Make modal-body scrollable -->
          <div class="modal-body" style="overflow-y: auto; height: calc(100% - 120px);">
            <div class="client-header-container mb-2" style="display: flex; flex-direction: column; min-width: 300px; background: #fff; border-bottom: 1px solid #dee2e6;" id="headerconcete_info" style="display: none" >
              <!-- Top Center Client Service Info -->
              <div style="text-align: center; padding: 12px; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                <span id="client_service" class="fw-semibold text-dark" style="font-size: 1.1em;">Client Concet Information</span>
              </div>

              <!-- Main Content Row -->
              <div style="display: flex;" id="information_header_concent" >
                <!-- Left Section - Profile Picture and Basic Info -->
                <div style="width: 350px; padding: 12px; display: flex; gap: 12px; border-right: 1px solid #dee2e6;">
                  <!-- Profile Picture Section -->
                  <div class="profile-section" style="flex-shrink: 0; position: relative;">
                    <img id="clientPicture_concent"
                        class="img-thumbnail clickable-image_client_form"
                        src="image/spa_placeholder_photo.png"
                        alt="Profile Picture"
                        style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">

                  </div>


                </div>

                <!-- Middle Section - Personal Details -->
                <div style="flex: 1; padding: 12px; min-width: 250px; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; justify-content: center;">
                  <div style="font-size: 0.9em; color: #555; text-align: center;">
                    <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Personal Details</h6>
                    <p style="margin: 0 0 8px 0;"><strong>DoB:</strong> <span id="clientDob_concent">N/A</span></p>
                    <p style="margin: 0 0 8px 0;"><strong>Blood Type:</strong> <span id="clientBloodType_concent">N/A</span></p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa fa-envelope" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Email:</strong> <span id="clientEmail">N/A</span>
                    </p>
                  </div>
                </div>

                <!-- Right Section - Contact Information -->
                <div style="flex: 1; padding: 12px; min-width: 250px; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; justify-content: center;">
                  <div style="font-size: 0.9em; color: #555; text-align: center;">
                    <h6 style="margin: 0 0 12px 0; color: #495057; font-size: 0.95em;">Concent Information</h6>
                    <p style="margin: 0 0 8px 0;">
                      <i class="a-solid fa-align-justify" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Concet Mode :</strong> <span id="concent_mode"></span>
                    </p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa-solid fa-list" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Type:</strong> <span id="cocnet_type_lbl">N/A</span>
                    </p>
                    <p style="margin: 0 0 8px 0;">
                      <i class="fa-solid fa-spa" style="margin-right: 8px; color: #6c757d;"></i>
                      <strong>Concet Type:</strong> <span id="concent_type_lbl">N/A</span>
                    </p>
                  </div>
                </div>


              </div>


            </div>
            <div class="row" id="information_header_concent_info"  style="display: none" >
                <div class="col">
                    <div class="row">
                        <div class="col">
                            <small>
                                Reference: <br>
                                <span class="md-text-label" id="sp_ref_no_label" style="font-weight: bold;"><b>MDQ000021/25-26</b></span>
                            </small>
                        </div>
                        <div class="col">
                            <small>
                                Encoded by: <br>
                                <span class="md-text-label" id="sp_encoded_by_label" style="font-weight: bold;">Adminstrator</span>
                            </small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <small>
                                Collected on: <br>
                                <span class="md-text-label" id="md_collection_date_label" style="font-weight: bold;">2025-09-13 16:13:09</span>
                            </small>
                        </div>
                        <div class="col">
                            <small>
                                Expires on: <br>
                                <span class="md-text-label" id="md_expires_on_label" style="font-weight: bold;">2026-03-12</span>
                            </small>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">
                            <small>
                                Collection mode: <br>
                                <span class="md-text-label" id="sp_mode_label" style="font-weight: bold;">Staff</span>
                            </small>
                        </div>
                        <div class="col">
                            <small>
                                Questionaire Type: <br>
                                <span class="md-text-label" id="sp_type_label" style="font-weight: bold;">Category</span>
                            </small>
                        </div>
                        <div class="col" id="categoryLabelBox" style="">
                            <small>
                                Questionaire category: <br>
                                <span class="md-text-label" id="sp_concent_type_lbl" style="font-weight: bold;">Local</span></small>
                        </div>

                    </div>

                </div>
                <div class="col-5" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title">Action</h6>
                        </div>
                        <div class="card-body scroll scrdiv">
                            <ul class="timeline" id="concent_add_client_minilog" style="height: 160px;">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-1" id="header_info">
              <!-- Body -->
              <div class="card-body">
                <div class="row justify-content-center text-center align-items-center g-3">
                  <!-- Collection Mode -->
                  <div class="col-md-3 mb-1 ">
                    <label for="collection_mode" class="form-label d-block text-center">Collection Mode</label>
                    <select id="collection_mode" name="collection_mode" class="form-select select2">
                      <option value="self" >Self</option>
                      <option value="assisted">Assisted</option>
                      <option value="Staff" selected>Staff</option>
                    </select>
                  </div>

                  <!-- Type -->
                  <div class="col-md-3 mb-1">
                    <label for="type_sc" class="form-label d-block text-center">Type</label>
                    <select id="type_sc" name="type_sc" class="form-select select2">
                      <option value="" selected> Select</option>
                      <option value="Service">Service</option>
                      <option value="Category">Category</option>
                    </select>
                  </div>

                  <!-- Service -->
                  <div class="col-md-3 mb-1" id="service_div">
                    <label for="service" class="form-label d-block text-center">Service</label>
                    <select id="service" name="service" class="form-select select2">
                      <option value="" selected>Select</option>
                      @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->language }} - {{   $service->ServiceName }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Category -->
                  <div class="col-md-3 mb-1" id="category_div" style="display: none;">
                    <label for="category" class="form-label d-block text-center">Category</label>
                    <select id="category"  name="category" class="form-select select2">
                      <option value="" selected>Select</option>
                      @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->language}} - {{ $category->Name }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Button -->
                  <div class="col-md-3 d-flex justify-content-center">
                    <button type="button" class="btn btn-info w-50  btn-sm" id="show_concete_div">
                      <i class="fas fa-eye"></i> View
                    </button>
                  </div>
                </div>
              </div>
            </div>



            <div id="consent-container" class="consent-container" style="display: none;">


            </div>
              <div class="col-12 d-flex justify-content-center">
                <div class="card" id="signature_info" style="display: none; background-color: #ffffff;  padding: 12px; border-radius: 5px; text-align: center; min-width: 5000px;">
                  {{-- <h6 style="color: #727171; margin: 0 0 12px 0; font-size: 0.95em; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-signature" style="margin-right: 8px;"></i>Signature
                  </h6> --}}
                {{--
                  <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3" style="border-color: rgba(191, 191, 191, 0.361)">

                    <img id="client_concent_signature"
                      class="img-thumbnail clickable-image_client_form"
                      src="image/no_signature.png"
                      alt="Profile Picture"
                      style="width: 400px; height: 200px; object-fit: cover; display: block; margin: 0 auto;">

                  </div> --}}
                </div>
              </div>


          </div>

          {{-- <div class="modal-footer">

            <input type="hidden" name="client_id_concent" id="client_id_concent" value="">
            <button type="button" id="edit_concet_btn"  class="btn btn-info" onclick="edit_concet('${id}', '${mode}', '${type}')"  style="display: none;">
                <i class="fa-solid fa-pen"></i> Edit
            </button>
            <button type="submit" class="btn btn-info" id="submit_conete"><i class="fas fa-plus"></i> Save</button>
            <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger"> <i class="fa-regular fa-xmark"></i> Close</button>
          </div> --}}
          <div class="modal-footer d-flex justify-content-between">


              <div id="div_submit">


                <div>
                    <input type="hidden" name="client_id_concent" id="client_id_concent" value="">
                    <input type="hidden" name="consent_id" id="consent_id" value="">
                    <button type="button" id="edit_concet_btn" class="btn btn-info edit_concet_btn" onclick="edit_concet('${id}', '${mode}', '${type}')" style="display: none;">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <button type="button" id="spQuestVerifyButton" class="btn btn-info" data-action="verify">
                        <i class="fa-sharp fa-solid fa-check"></i> Verify
                    </button>

                    <button type="button" id="backToDraftButton" class="btn btn-info" data-action="draft">
                        Back to Draft
                    </button>

                    <button type="button" id="voidButton" class="btn btn-info" data-action="void">
                        Void
                    </button>
                    <button type="button" id="undovoidButton" class="btn btn-info" data-action="undo-void" data-consent-id="123">
                        Undo Void
                    </button>
                   <button type="button" id="submitedButton" class="btn btn-info" data-action="Submitted" data-consent-id="123">
                        Submited
                    </button>


                </div>


              </div>
                <input type="hidden"  id="id_concent">
                <input type="hidden"  id="isedit">
                <input type="hidden"  id="mode_concent">
                <input type="hidden"   id="type_concent" >
                <input type="hidden"   id="service_type_input" >
                <input type="hidden"   id="service_id_input" >
                <input type="hidden"   id="catagory_input" >
                <input type="hidden"   id="service_type_title" >
                {{-- <button type="button" id="print_concent" class="btn btn-info" onclick="print_client()" style="display: none;">
                    <i class="fa-solid fa-print"></i> Print
                </button> --}}


                <div class="btn-group ml-auto" id="print_div_concet">
                        <button  class="btn btn-info" onclick="print_client()" style="background-color: #6f42c1; border-color: #6f42c1;">
                          <i class="fa-solid fa-print"></i>    Print
                        </button>

                </div>
                <div>




                  <div>
                      <button type="submit" class="btn btn-info" id="submit_conete" style="display:none" >
                        <i class="fas fa-plus"></i> Save
                      </button>
                    <button id="closebutton_service" data-dismiss="modal" type="button" class="btn btn-danger">
                          <i class="fa-regular fa-xmark"></i> Close
                      </button>
                  </div>


            </div>
        </div>
        </div>
      </div>
  </div>
</form>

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
                    <button type="button" class="btn btn-danger" id="cancelButton" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>



  <div class="modal fade slide-in-right" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="service_form">
                @csrf
          <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="serviceModalLabel">Add Wellness</h5>
              <div id="statusdisplay" style="text-align: right; flex:1;"></div>
              <!-- Close button with correct dismiss -->
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">×</span>
                  </button>
            </div>
            <!-- Body -->
            <div class="modal-body">

                    <input type="hidden" name="memberships_id" id="client_id_service">
                    <input type="hidden" name="edit_client_id_service" id="edit_client_id_service" value=''>

                  <div class="form-group mb-1">
                    <label for="serviceSelect">Select Wellness</label>
                    <select class="form-select select2" id="serviceSelect" name="modules_id">
                      <option selected disabled value="">Select One</option>
                      @foreach ($modules as $module)
                        <option value="{{ $module->id }}">{{ $module->name }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="form-group mb-1">
                    <label for="serviceDate">Wellness Active Date</label>
                    {{-- <input type="date" id="serviceDate" name="serviceDate" class="form-control"
                      value="{{ old('serviceDate', \Carbon\Carbon::now()->format('Y-m-d')) }}"> --}}
                      <input
                              type="date"
                              id="serviceDate"
                              name="serviceDate"
                              class="form-control"
                              value="{{ old('serviceDate', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                              {{-- min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" --}}
                              max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                          >

                  </div>

                  <div class="form-group mb-1">
                    <label for="serviceStatus">Wellness Status</label>
                    <select id="serviceStatus" class="form-select select2" name="serviceStatus">
                      <option value="Active" >Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>

                  <div class="form-group mb-3">
                    <label for="recreation_note">Remark</label>
                    <textarea id="recreation_note" name="recreation_note" class="form-control" rows="3"></textarea>
                  </div>


            </div>
            <!-- Footer -->
            <div class="modal-footer ">
              <!-- Correct dismiss attribute -->

              <button type="submit" class="btn btn-info" id="saveServiceBtn">
                <i class="fa-solid fa-floppy-disk"></i> Save
              </button>
                <button id="" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>

            </div>

          </div>
      </form>
    </div>
  </div>



<div class="modal fade slide-in-right" id="bio_info_Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog shake">

      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="serviceModalLabel">
            Biometric Information
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <div class="row">

            <!-- Left: Biometric Info -->
            <div class="col-5">
                              <!-- Face ID -->
                  <h6 style="font-size: 13px; color: #4a6baf; margin-bottom: 6px; font-weight: 600;">Face ID</h6>
                  <div style="width: 60px; height: 60px; background: #f0f5ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #4a6baf; font-size: 22px;">
                    <i class="fas fa-user"></i>
                  </div>
                  <!-- Fingerprints -->
                  <h6 style="font-size: 13px; color: #4a6baf; margin-bottom: 6px; font-weight: 600;">Fingerprints</h6>

                  <!-- Left Hand Fingers -->
                  <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-bottom: 6px;">
                    @foreach(['L1','L2','L3','L4','L5'] as $f)
                    <button class="btn btn-outline-secondary" style="border-radius: 4px; padding: 4px 0; font-size: 11px; border: 1px solid #ddd;">
                      {{ $f }} <span style="color: #ff6b6b;">×</span>
                    </button>
                    @endforeach
                  </div>

                  <!-- Right Hand Fingers -->
                  <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-bottom: 12px;">
                    @foreach(['R1','R2','R3','R4','R5'] as $f)
                    <button class="btn btn-outline-secondary" style="border-radius: 4px; padding: 4px 0; font-size: 11px; border: 1px solid #ddd;">
                      {{ $f }} <span style="color: #ff6b6b;">×</span>
                    </button>
                    @endforeach
                  </div>
            </div>

            <!-- Right: Actions Log -->
            <div class="col-7">
              <div class="card">
                <div class="card-header py-2">
                  <h6 class="card-title m-0">Actions</h6>
                </div>
                <div class="card-body scroll scrdiv p-2">
                  <ul class="timeline small" id="bio_minilog" style="height: 15rem; overflow-y:auto;">
                    <li>Face scan registered</li>
                    <li>Left fingerprint enrolled</li>
                    <li>Right fingerprint enrolled</li>
                    <li>Last verification: Successful</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer d-flex justify-content-between">
          <button type="submit" class="btn btn-info" id="saveServiceBtn">
            <i class="fa-solid fa-floppy-disk"></i> Edit
          </button>
          <button data-dismiss="modal" type="button" class="btn btn-danger">
            <i class="fa-solid fa-xmark"></i> Close
          </button>
        </div>

      </div>

  </div>
</div>



<!-- Modal for Client Info -->
<div class="modal fade " id="serviceModal_clinet_info" tabindex="-1" aria-labelledby="serviceModal_clinet_infoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-slide-right slide-modal">
    <div class="modal-content" >
      <div class="modal-header">
        <h5 class="modal-title" id="serviceModal_clinet_infoLabel">Wellness Info</h5>
        <div class="row">
                      <div style="text-align: right;" id="statusdisplay_add"></div>

                      <div id="info_add_client" class="pt-html-label mr-2">
                       <label id="title_recreation"></label>    : <span id="info_icon"></span>
                        {{-- <br>Module Status: <b><span class="text-secondary" id="recreation_status_info"></span></b> --}}
                      </div>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">×</span>
                      </button>
        </div>
      </div>
     <div class="modal-body">
      <div class="row">
          <div class="col-5">
            <div class="mb-1">
            <p>Wellness Name:</p>
           <p> <strong id="info_module_name"></strong></p>
          </div>

          <div class="mb-1">
            <p>Wellness Status:</p>
            <p> <strong id="info_status"></strong></p>
          </div>
          <div class="mb-1">
            <p>Wellness Active Date:</p>
             <p><strong id="info_start_date"></strong></p>
          </div>
          <div class="mb-1">
            <p>Wellness Registered On:</p>
             <p><strong id="info_registration_date"></strong></p>
          </div>
          <div class="mb-1">
            <p>Wellness  Remark:</p>
            <p id="info_remark" style="white-space: pre-wrap;"></p>
          </div>

        </div>
        <div class="col-7">
              <div class="card" >
                  <div class="card-header">
                      <h6 class="card-title">Actions</h6>
                  </div>
                  <div class="card-body scroll scrdiv">
                      <ul class="timeline" id="service_minilog" style="height: 15rem">
                      </ul>
                  </div>
              </div>
        </div>
      </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" onclick="edit_recreation()"><i class="fa-solid fa-pen"></i> Edit</button>
        <input type="hidden" class="form-control" id="recreation_client_id_info" name="recreation_client_id_info" >
        <input type="hidden" class="form-control" id="recreation_id_info" name="recreation_id_info" >
        <button id="closebutton" data-dismiss="modal" type="button" class="btn btn-danger"><i class="fa-regular fa-xmark"></i> Close</button>
      </div>
    </div>
  </div>
</div>


@endsection
@section('scripts')
<script type="text/javascript">
      var spa_quest_language = {
          @foreach (config('spa.languages_spa') as $key => $value)
              {{ $key }}: "{{ $value }}",
          @endforeach
      };

      // Function to clear validation errors
      function clearValidationErrors($form) {
          // Remove all text-danger error messages
          $form.find('.text-danger').remove();

          // Remove error styling from form fields
          $form.find('.is-invalid').removeClass('is-invalid');

          // Clear Select2 error styling
          $form.find('.select2-container').removeClass('is-invalid');

          // Clear jQuery Validation Plugin errors (if used)
          if ($form.validate) {
              $form.validate().resetForm();
              $form.find('.error').removeClass('error');
              $form.find('label.error').remove();
          }

          // Debug: Log remaining error elements
          console.log('Remaining error elements:', $form.find('.text-danger, .invalid-feedback, .error, .has-error, .alert-danger, label.error').length);
      }
      // function fetchSubcities() {
      // var  selectedRegion = $('#region_city').val();
      //     if (selectedRegion != '') {

      //         $.ajax({
      //             type: "GET",
      //             url: "{{ url('get-subcities') }}/" + selectedRegion,
      //             success: function(response) {
      //                 const cities = response.data;
      //                 let opts = '<option value="" selected> - Select</option>';
      //                 cities.map(function(city) {
      //                     opts += `<option value="${city.id}">${city.subcity_name}</option>`;
      //                 });
      //                 $('#zone_subcity').html(opts);

      //             }
      //         });
      //     }
      // }
 function fetchSubcities() {
    var selectedRegion = $('#region_city').val();

    if (selectedRegion !== '') {
        // Replace dropdown with centered loading message
        $('#zone_subcity')
            .html('<option selected disabled value="">⏳ Loading...</option>')
            .css({
                'text-align': 'center',
                'text-align-last': 'center', // most browsers
            })
            .prop('disabled', true)
            .trigger('change');

        $.ajax({
            type: "GET",
            url: "{{ url('get-subcities') }}/" + selectedRegion,
            success: function(response) {
                const cities = response.data;
                let opts = '<option value="" selected> - Select</option>';
                cities.map(function(city) {
                    opts += `<option value="${city.id}">${city.subcity_name}</option>`;
                });

                $('#zone_subcity')
                    .html(opts)
                    .prop('disabled', false)
                    .css({
                        'text-align': '',
                        'text-align-last': '', // reset alignment
                    })
                    .trigger('change');
            },
            error: function() {
                $('#zone_subcity')
                    .html('<option selected disabled>Error loading data</option>')
                    .prop('disabled', false)
                    .trigger('change');
            }
        });
    }
}




      // Handle .addbutton click
      $('body').on('click', '.addbutton', function () {

          // Deselect any selected rows in DataTable
        var table = $('#clients-table').DataTable();

          // Deselect any selected rows
          table.rows({ selected: true }).deselect();
        // Prepare today's date in YYYY-MM-DD format
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];

        // Reset status display and show modal
        $('#statusdisplay').text('').removeClass('text-danger text-success');


        // Update modal title and submit button
        $('#add_clien_modal_title').text('Add Client');
        $('#submit_client').html('<i class="fa-solid fa-floppy-disk"></i> Save');
        $('#client_id').val('');

        // Get the form reference
        const $form = $('#frm_client');

        if (!$form.length) {
          console.error('Form with ID #frm_client not found');
          return;
        }

        // Reset form and clear validation errors
        $form[0].reset();
        clearValidationErrors($form);

        // Clear specific fields
        $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea').val('');
        $form.find('input[type="file"]').val('');

        // Reset file display texts
        $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');

        // Clear existing file references
        $form.find('#existing_profile_photo, #existing_identification_document').val('');

        // Reset preview images
        $form.find('#profile_photo_preview, #clientPicture, #clientPicture1, #clientPicture2')
            .attr('src', 'image/spa_placeholder_photo.png');
        $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');

        // Reset select elements
        $form.find('select').val('').trigger('change');
        if ($form.find('.select2').length) {
          $form.find('.select2').val('').trigger('change');
        }

        // Reset checkboxes and radios
        $form.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);

        // Reset client display info
        $('#loyaltyStatus').removeClass().addClass('badge');
        $('#clientName, #clientId').text('');

        // Handle employee-specific fields
        $form.find('#isEmployee').prop('checked', false);
        $form.find('#users').val('').trigger('change').prop('disabled', true);

        // ✅ Set registration date (with fallback handling)
        const $regDate = $('#registration_date');
        if ($regDate.length) {
          $regDate.val(todayFormatted).attr({
            // 'min': todayFormatted,
            'value': todayFormatted
          });
        } else {
          console.warn('Registration date field not found');
        }

        // Focus first input field for better UX
        $form.find('input:visible:first').focus();
        $('#status').val('Active').trigger('change');


        $('#country').val(59).trigger('change.select2');
        $('#nationality').val(59).trigger('change.select2');

      });

      // Handle file input changes for previews
      $('#profile_photo_input').on('change', function() {
          if (this.files && this.files[0]) {
              $('#profile_photo_text').val(this.files[0].name);
              $('#profile_photo_preview').attr('src', URL.createObjectURL(this.files[0]));
          }
      });

      $('#id_doc_input').on('change', function() {
          if (this.files && this.files[0]) {
              $('#id_doc_text').val(this.files[0].name);
              $('#id_doc_preview').attr('src', URL.createObjectURL(this.files[0]));
          }
      });

      let selectedClientIds = new Set(); // Use Set to avoid duplicates

      $(document).on('show.bs.modal', '.modal', function () {
        // $('body').addClass('modal-open-lock');
        if (this.id === 'concet_form_modal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }
        if (this.id === 'serviceModal_clinet_info') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }
         if (this.id === 'serviceModal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }

        if (this.id === 'photoCaptureModal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }

        if (this.id === 'bio_info_Modal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }

      });

      $(document).on('show.bs.modal', '.modal', function () {
        // $('body').addClass('modal-open-lock');
        if (this.id === 'clientInfoModal') {
          $(this).data('bs.modal')._config.backdrop = 'static';
          $(this).data('bs.modal')._config.keyboard = false;
        }
      });
    function formatPhone(phone) {
    // Check if phone is null, undefined, or not a string
    if (!phone || typeof phone !== 'string') {
        return ''; // Return empty string or handle as needed
    }

    // Remove all non-digits
    let digits = phone.replace(/\D/g, '');

    // Ensure it starts with 251 (Ethiopia country code)
    if (digits.startsWith('0')) {
        digits = '251' + digits.substring(1);
    } else if (!digits.startsWith('251')) {
        digits = '251' + digits;
    }

    // Check if there are enough digits for the full format
    if (digits.length < 12) {
        return digits; // Return partial number or handle as needed
    }

    // Build into +251-XXX-XX-XX-XX
    return `+${digits.substring(0, 3)}-${digits.substring(3, 6)}-${digits.substring(6, 8)}-${digits.substring(8, 10)}-${digits.substring(10, 12)}`;
}

        // Signature Canvas Functionality
      // function initSignatureCanvas() {

      //     const canvas = document.getElementById('signatureCanvas');
      //     const ctx = canvas.getContext('2d');
      //     let drawing = false;
      //     let penColor = $('#colorPicker').val();

      //     // Update pen color on selection
      //     $('#colorPicker').on('change', function() {
      //         penColor = $(this).val();
      //         ctx.strokeStyle = penColor;
      //     });

      //     ctx.strokeStyle = penColor;
      //     ctx.lineWidth = 2;

      //     function getPosition(e) {
      //         const rect = canvas.getBoundingClientRect();
      //         const evt = e.originalEvent.touches ? e.originalEvent.touches[0] : e;
      //         return {
      //             x: evt.clientX - rect.left,
      //             y: evt.clientY - rect.top
      //         };
      //     }

      //     function startDrawing(e) {
      //         drawing = true;
      //         const pos = getPosition(e);
      //         ctx.beginPath();
      //         ctx.moveTo(pos.x, pos.y);
      //         e.preventDefault();
      //     }

      //     function draw(e) {
      //         if (!drawing) return;
      //         const pos = getPosition(e);
      //         ctx.lineTo(pos.x, pos.y);
      //         ctx.stroke();
      //         e.preventDefault();
      //     }

      //     function stopDrawing() {
      //         drawing = false;
      //     }

      //     // Event listeners
      //     $(canvas).on('mousedown touchstart', startDrawing);
      //     $(canvas).on('mousemove touchmove', draw);
      //     $(canvas).on('mouseup touchend mouseout', stopDrawing);

      //     // Clear button
      //     $('#clearBtn').click(function() {
      //         ctx.clearRect(0, 0, canvas.width, canvas.height);
      //     });
      // }

let isSignatureDrawn = false; // global

function initSignatureCanvas(preloadedDataUrl = null) {
    const canvas = document.getElementById('signatureCanvas');
    const ctx = canvas.getContext('2d');
    let drawing = false;

    ctx.strokeStyle = '#007bff';
    ctx.lineWidth = 2;

    // Load preloaded signature (for edit)
    if (preloadedDataUrl) {
        const img = new Image();
        img.onload = () => {
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            isSignatureDrawn = true; // mark signature as present
        };
        img.src = preloadedDataUrl;
    }

    function getPosition(e) {
        const rect = canvas.getBoundingClientRect();
        const evt = e.touches ? e.touches[0] : e;
        return { x: evt.clientX - rect.left, y: evt.clientY - rect.top };
    }

    function startDrawing(e) {
        clearSignatureError();
        drawing = true;
        const pos = getPosition(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        e.preventDefault();
    }

    function draw(e) {
        if (!drawing) return;
        const pos = getPosition(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        isSignatureDrawn = true; // mark signature as drawn
        e.preventDefault();
    }

    function stopDrawing() {
        drawing = false;
    }

    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);
    canvas.addEventListener('touchstart', startDrawing);
    canvas.addEventListener('touchmove', draw);
    canvas.addEventListener('touchend', stopDrawing);

    const clearBtn = document.getElementById('clearBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            isSignatureDrawn = false; // reset for validation
        });
    }

    function clearSignatureError() {
        const $sigErr = $('.signature_div').find('.error-message').first();
        if ($sigErr.length) $sigErr.text('').hide();
    }
}


      document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('isEmployee');
        const userSelect = document.getElementById('users');
        const searchBox = document.getElementById('search_box');

        checkbox.addEventListener('change', function () {
          const isChecked = this.checked;
          userSelect.disabled = !isChecked;
          searchBox.style.display = isChecked ? 'block' : 'none';
        });
      });
      document.addEventListener('DOMContentLoaded', function() {
          // Format both phone numbers identically
          function formatPhone(input) {
              let value = input.value.replace(/[^\d+]/g, '');

              // Ensure Ethiopian country code
              if (value.startsWith('251')) {
                  value = '+' + value;
              } else if (!value.startsWith('+251') && value.length > 3) {
                  value = '+251' + value;
              }

              // Format: +251-XXX-XX-XX-XX
              let formatted = value;
              if (value.length > 4) formatted = value.slice(0, 4) + '-' + value.slice(4);
              if (value.length > 7) formatted = formatted.slice(0, 8) + '-' + formatted.slice(8);
              if (value.length > 9) formatted = formatted.slice(0, 11) + '-' + formatted.slice(11);
              if (value.length > 11) formatted = formatted.slice(0, 14) + '-' + formatted.slice(14);
              formatted = formatted.slice(0, 17); // +251-XXX-XX-XX-XX

              input.value = formatted;
          }

          // Show toast notification
          function showToast(message, isError = true) {
              Toastify({
                  text: message,
                  duration: 3000,
                  gravity: "top",
                  position: "right",
                  backgroundColor: isError ? "#dc3545" : "#28a745",
                  stopOnFocus: true
              }).showToast();
          }

          // Phone number event listeners
          document.querySelectorAll('.phone-input').forEach(input => {
              input.addEventListener('input', function() {
                  formatPhone(this);
              });

              input.addEventListener('blur', function() {
                  if (this.value && !/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(this.value)) {
                      this.setCustomValidity('Please use format: +251-XXX-XX-XX-XX');
                      showToast('Please use phone format: +251-XXX-XX-XX-XX');
                  } else {
                      this.setCustomValidity('');
                  }
              });
          });

          // Form submission validation
          document.querySelector('form').addEventListener('submit', function(e) {
              const primaryPhone = document.getElementById('primary_phone');
              const secondaryPhone = document.getElementById('secondary_phone');
              const emailInput = document.getElementById('email');

              // Validate primary phone
              if (!/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(primaryPhone.value)) {
                  e.preventDefault();
                  showToast('Primary phone must be in format: +251-XXX-XX-XX-XX');
                  primaryPhone.focus();
                  return;
              }

              // Validate secondary phone if provided
              if (secondaryPhone.value && !/^\+251-\d{3}-\d{2}-\d{2}-\d{2}$/.test(secondaryPhone.value)) {
                  e.preventDefault();
                  showToast('Secondary phone must be in format: +251-XXX-XX-XX-XX');
                  secondaryPhone.focus();
                  return;
              }

              // Validate email if provided
              if (emailInput.value && !/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i.test(emailInput.value)) {
                  e.preventDefault();
                  showToast('Please enter a valid email address');
                  emailInput.focus();
              }
          });
      });
      function openAddClientModal() {
            $('#info_add_client').hide();
           const $form = $('#frm_client');


        // Update modal title and submit button
        $('#add_clien_modal_title').text('Add Client');
        $('#submit_client').html('<i class="fa-solid fa-floppy-disk"></i> Save');
        $('#client_id').val('');



        if (!$form.length) {
          console.error('Form with ID #frm_client not found');
          return;
        }

        // Reset form and clear validation errors
        $form[0].reset();
        clearValidationErrors($form);

        // Clear specific fields
        $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea').val('');
        $form.find('input[type="file"]').val('');

        // Reset file display texts
        $form.find('#profile_photo_text, #id_doc_text').val('No file chosen');

        // Clear existing file references
        $form.find('#existing_profile_photo, #existing_identification_document').val('');

        // Reset preview images
        $form.find('#profile_photo_preview, #clientPicture, #clientPicture1, #clientPicture2')
            .attr('src', 'image/spa_placeholder_photo.png');
        $('#id_doc_preview').attr('src', 'image/identificaon_documnet_placeholder.png');

        // Reset select elements
        $form.find('select').val('').trigger('change');
        if ($form.find('.select2').length) {
          $form.find('.select2').val('').trigger('change');
        }

        // Reset checkboxes and radios
        $form.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);

        // Reset client display info
        $('#loyaltyStatus').removeClass().addClass('badge');
        $('#clientName, #clientId').text('');

        // Handle employee-specific fields
        $form.find('#isEmployee').prop('checked', false);
        $form.find('#users').val('').trigger('change').prop('disabled', true);
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];
        // ✅ Set registration date (with fallback handling)
        const $regDate = $('#registration_date');
        if ($regDate.length) {
          $regDate.val(todayFormatted).attr({
            // 'min': todayFormatted,
            'value': todayFormatted
          });
        } else {
          console.warn('Registration date field not found');
        }

        // Focus first input field for better UX
        $form.find('input:visible:first').focus();
        $('#status').val('Active').trigger('change');


        $('#country').val(59).trigger('change.select2');
        $('#nationality').val(59).trigger('change.select2');
          const modalElement = document.getElementById('clientaddmoal');
          if (modalElement) {
              const modal = new bootstrap.Modal(modalElement);
              modal.show();
          } else {
              console.error('Modal element with ID "addClientModal" not found.');
          }

      }
      function loadClientStatus() {
          $.ajax({
              url: "/get_client_status",
              type: "GET",
              success: function (response) {
                  // Update your stats dynamically

                  $("[data-stat='client_active']").text(response.client_active);
                  $("[data-stat='client_inactive']").text(response.client_inactive);
                  $("[data-stat='clients_total']").text(response.clients_total);
                  $("[data-stat='clients_draft']").text(response.clients_draft);
                  $("[data-stat='clients_void']").text(response.clients_void);
                  // if you add pending later
                  $("[data-stat='clients_pending']").text(response.clients_pending);
              },
              error: function () {
                  console.error("Failed to fetch client status");
              }
          });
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

      $('#primary_phone, #secondary_phone').on('input change', function () {
          // Clear own error
          $(this).removeClass('is-invalid')
                .closest('.col-md-4')
                .find('.text-danger').remove();

          // Also clear the other phone field error if it exists
          $('#primary_phone, #secondary_phone').not(this).each(function () {
              $(this).removeClass('is-invalid')
                    .closest('.col-md-4')
                    .find('.text-danger').remove();
          });
      });
      document.getElementById('primary_phone').addEventListener('input', function (e) {
              let value = e.target.value;

            // Case 1: If the very first character is "0", replace with +251
            if (value === '0') {
                e.target.value = '+251';
                return;
            }

            // Case 2: If it starts with "+2510", remove the "0"
            if (value.startsWith('+2510')) {
                e.target.value = '+251' + value.slice(5);
            }
      });

      document.getElementById('secondary_phone').addEventListener('input', function (e) {
                    let value = e.target.value;

              // Case 1: If the very first character is "0", replace with +251
              if (value === '0') {
                  e.target.value = '+251';
                  return;
              }

              // Case 2: If it starts with "+2510", remove the "0"
              if (value.startsWith('+2510')) {
                  e.target.value = '+251' + value.slice(5);
              }
      });

      document.getElementById('serviceModal').addEventListener('click', function(e) {
          if (e.target.classList.contains('modal')) {
              let dialog = this.querySelector('.modal-dialog');
              dialog.classList.add('shake');
              setTimeout(() => dialog.classList.remove('shake'), 400);
          }
      });

      document.getElementById('serviceModal_clinet_info').addEventListener('click', function(e) {
          if (e.target.classList.contains('modal')) {
              let dialog = this.querySelector('.modal-dialog');
              dialog.classList.add('shake');
              setTimeout(() => dialog.classList.remove('shake'), 400);
          }
      });
// Webcam functionality (Adjusted for Bootstrap 4)
let videoStream = null;

function startWebcam() {
    const video = document.getElementById('video');
    $('#photoCaptureModal').modal('show'); // Bootstrap 4 syntax

    navigator.mediaDevices.getUserMedia({ video: true })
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

function stopWebcam() {
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
        videoStream = null;
    }
    $('#photoCaptureModal').modal('hide'); // Bootstrap 4 syntax
}

function capturePhoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');

    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    // Convert canvas to blob and create file
    canvas.toBlob(function(blob) {
        const file = new File([blob], 'captured_photo.jpg', { type: 'image/jpeg' });

        // Update the file input
        const fileInput = document.getElementById('profile_photo_input');
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;

        // Update text display
        document.getElementById('profile_photo_text').value = file.name;

        // Update preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile_photo_preview').src = e.target.result;
            // Show remove button
            const removeBtn = document.querySelector('#profile_photo_preview').parentElement.querySelector('.remove-image-btn');
            if (removeBtn) {
                removeBtn.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);

        stopWebcam();
    }, 'image/jpeg', 0.8); // 80% quality
}

// Remove image function (shared)
function removeImage(previewId, inputId, textId, placeholderSrc) {
    const preview = document.getElementById(previewId);
    const input = document.getElementById(inputId);
    const text = document.getElementById(textId);

    // Clear input
    const dt = new DataTransfer();
    input.files = dt.files;
    text.value = '';

    // Reset preview
    preview.src = placeholderSrc;

    // Hide remove button
    const removeBtn = preview.parentElement.querySelector('.remove-image-btn');
    if (removeBtn) {
        removeBtn.style.display = 'none';
    }
}

// Close modal on escape or outside click (Bootstrap 4 event)
$(document).ready(function() {
    $('#photoCaptureModal').on('hidden.bs.modal', function () {
        stopWebcam();
    });
       initSignatureCanvas();  // attach event listeners
    toggleSignaturePad();   // apply initial manual/normal state
        // Initially hide the other checkboxes and signature div



});

      $(document).ready(function () {



            // Function to toggle button visibility
          function toggleAddServiceButton(tabId) {
            const addServiceBtn = $('#Add_service_btn_add_concent');
            clientsTable_concent = $('#concent_info').DataTable();
            clientsTable_concent.columns.adjust().draw();
            if (tabId === 'home-tab') {
              addServiceBtn.show();
            } else {
              addServiceBtn.hide();
            }
          }

          // Initial check: Show button if first tab is active
          toggleAddServiceButton('home-tab');

          // Listen for tab change events
          $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            const activeTabId = $(e.target).attr('id'); // Get the ID of the active tab
            toggleAddServiceButton(activeTabId);
          });
        //  $('div.row.justify-content-md-center h1').text('Clients');
          $('#clientDetailsAccordionToggle').text('– Collapse');

          // Handle toggle events
          $('#clientDetailsCollapse').on('show.bs.collapse', function() {
              $('#clientDetailsAccordionToggle').text('– Collapse');
          }).on('hide.bs.collapse', function() {
              $('#clientDetailsAccordionToggle').text('+ Expand');
          });

          $('#users').next('.select2-container').find('.select2-results__options').css('min-width', '300px');


          const dynamicHeight = Math.floor(window.innerHeight * 0.5) + "px";
          function initializeSearchHighlighting(table) {
              // Add highlight plugin if not exists (lightweight version)
              if (!$.fn.highlight) {
                  $.fn.highlight = function(searchText) {
                      return this.each(function() {
                          const element = $(this);
                          const text = element.text();
                          const regex = new RegExp(searchText, 'gi');

                          element.html(
                              text.replace(regex, match =>
                                  `<span class="highlight">${match}</span>`
                              )
                          );
                      });
                  };

                  $.fn.unhighlight = function() {
                      return this.find('span.highlight').each(function() {
                          $(this).replaceWith($(this).text());
                      }).end();
                  };
              }

              // Highlight all matching cells
              const highlightMatches = () => {
                  const searchTerm = table.search();
                  table.$('td, th').unhighlight(); // Clear previous highlights

                  if (searchTerm.trim() !== '') {
                      // Highlight in all cells (including headers if needed)
                      table.$('td').highlight(searchTerm);
                  }
              };

              // Set up event listeners
              table
                  .on('search.dt', highlightMatches)
                  .on('draw.dt', highlightMatches)
                  .on('page.dt', highlightMatches);
          }

          cardSection = $('#page-block');
          var gblIndex =0;
          var table = $('#clients-table').DataTable({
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
             pagingType: "simple",
              dom:
                "<'row mb-2 align-items-center'<'col-md-6 custom-search'f><'col-md-6 d-flex justify-content-end text-end'B>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-md-4'l><'col-md-4 text-center'i><'col-md-4 d-flex justify-content-end'p>>"
              ,
              buttons: [
                  {
                      text: '+ Add ',
                      className: 'btn btn-info addbutton',
                      init: function (dt, node, config) {
                          node.css('display', 'none'); // Hide the button
                      },
                      action: function (e, dt, node, config) {
                          var offcanvas = new bootstrap.Offcanvas(document.getElementById('addClientModal'));
                          // showAddClientModal();
                      }

                  }
              ],
              ajax: {
                  url: "{{ url('spa_show_clients') }}",
                  type: 'GET',
                  beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                  complete: () => {
                    unblockUI(cardSection);
                      setFocus('#clients-table', gblIndex);
                  },
              },
              columns: [
                    // Row number column (added first)
                  {
                      data: null,
                      className: "text-center",
                      orderable: false,
                      searchable: false,
                      render: function (data, type, row, meta) {
                          // Show row number (accounts for pagination)
                          if (type === 'display') {
                              return meta.row + meta.settings._iDisplayStart + 1;
                          }
                          return '';
                      }
                  },
                  {
                   data: 'Picture',
                      orderable: false,
                      searchable: false,
                      className: "text-center",
                      render: function (data, type, row) {
                          // Gender-specific avatar images
                          const genderAvatars = {
                              'Male': 'avatar_male.png',
                              'Female': 'avatar_female.jpeg',
                              'Other': 'placeholder.jpg'
                          };

                          // Get gender from row data (case-insensitive)
                          const gender = (row.Gender || 'Other').charAt(0).toUpperCase() + (row.Gender || 'Other').slice(1).toLowerCase();
                          const avatarImage = genderAvatars[gender] || genderAvatars['Other'];
                          const avatarPath = `/image/${avatarImage}`;

                          // If image data exists and is not empty/null
                          if (data && data.trim() !== '') {
                              return `
                                  <img src="${data}"
                                      alt="Client Image"
                                      class="client-image clickable-image"
                                      style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; cursor: pointer;"
                                      data-image="${data}"
                                      onerror="this.onerror=null;this.src='${avatarPath}'">`;
                          }
                          console.log(avatarPath);
                          // If no image exists, use gender-specific avatar
                          return `
                              <img src="${avatarPath}"
                                  alt="Client Image"
                                  class="client-image clickable-image"
                                  style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"
                                  data-image="${avatarPath}"
                                  onerror="this.onerror=null;this.src='/public/image/placeholder.jpg'">`;
                      }
                  },
                  {
                      data: 'full_name',
                      title: "Client",
                      className: "text-center",
                      searchable: true,

                      render: function (data, type, row) {
                          return `
                          <div>
                              <small class="">${row.MemberId || ''}</small><br>
                              <strong>${row.full_name || ''}</strong>
                          </div>
                          `;

                      }
                  },
                  // {
                  //     data: 'Mobile',
                  //     className: 'text-center mobile-cell',
                  //     width: "12%",
                  //     render: function(data, type, row) {
                  //         if (type !== 'display') return data || '';

                  //         const isPrimaryValid = data && data.toLowerCase() !== 'n/a';
                  //         const hasSecondary = row.phone && row.phone !== data;

                  //         const primaryNumber = isPrimaryValid
                  //             ? `<a href="tel:${data}" class="primary-number">${data}</a>`
                  //             : '<span class="text-muted">N/A</span>';

                  //         const secondaryNumber = hasSecondary
                  //             ? `<div class="secondary-number">
                  //                     <small class="text-muted">Secondary:</small>
                  //                     <a href="tel:${row.phone}">${row.phone}</a>
                  //               </div>`
                  //             : '';

                  //         // If primary is N/A and secondary exists, show secondary first
                  //         if (!isPrimaryValid && hasSecondary) {
                  //             return `
                  //                 <div class="phone-container">
                  //                     ${secondaryNumber}
                  //                     ${primaryNumber}
                  //                 </div>
                  //             `;
                  //         }

                  //         // Default: primary first
                  //         return `
                  //             <div class="phone-container">
                  //                 ${primaryNumber}
                  //                 ${secondaryNumber}
                  //             </div>
                  //         `;
                  //     }
                  // // } ,
                  //   {
                  //     data: null,
                  //     className: 'text-center mobile-cell',

                  //     render: function(data, type, row) {
                  //       const primary = row.Mobile || '';
                  //       const secondary = row.phone || '';
                  //       // Display HTML
                  //       if (type === 'display') {
                  //           const primaryHTML = primary
                  //               ? `<div class="primary-number">${primary}</div>`
                  //               : `<div class="text-muted">N/A</div>`;

                  //           const secondaryHTML = (secondary && secondary !== primary)
                  //               ? `<div class="secondary-number"><span class="secondary-text">${secondary}</span></div>`
                  //               : '';

                  //           return `<div class="phone-container">${primaryHTML}${secondaryHTML}</div>`;
                  //       }

                  //       // For search/sort, return plain text
                  //       return [primary, secondary].filter(Boolean).join(' ');
                  //   }

                  // },
                   {
                      data: 'mobile_combined', // use the combined column from server
                      className: 'text-center mobile-cell',
                      render: function(data, type, row) {
                          if (type === 'display') {
                              const primary = row.Mobile || '';
                              const secondary = row.phone || '';

                              const primaryHTML = primary
                                  ? `<div class="primary-number">${primary}</div>`
                                  : `<div class="text-muted">N/A</div>`;

                              const secondaryHTML = (secondary && secondary !== primary)
                                  ? `<div class="secondary-number"><span class="secondary-text">${secondary}</span></div>`
                                  : '';

                              return `<div class="phone-container">${primaryHTML}${secondaryHTML}</div>`;
                          }

                          // For sorting/searching
                          return data;
                      }
                  }
                  ,
                  { data: 'Gender', className: "text-center" },
                  {
                      data: 'age',
                      className: "text-center",
                       searchable: true
                      // render: function(data, type, row) {
                      //     if (!data) return 'N/A';

                      //     // Calculate age using your helper
                      //     const age = calculateAge(data);

                      //     // Format DOB (optional: keep as is or prettify)
                      //     return `<span title="Age: ${age}">${data}</span>`;
                      // }
                  },
                  { data: 'subscribed_modules',
                   searchable: true,
                   className: "text-center" ,
                   title: "Wellness",
                   render: function(data) {
                        return data ? data.replace(/\n/g, '<br>') : 'N/A';
                    }

                  },
                  {
                    data: 'LoyalityStatus',
                    className: "text-center",
                     searchable: true,
                    render: function (data) {
                      if (!data) return 'N/A';

                      // Map loyalty levels to colors and icons
                      const symbols = {
                        Diamond: { color: '#b9f2ff', emoji: '💎', title: 'Top-tier loyalty member' },
                        Gold: { color: '#ffd700', emoji: '🥇', title: 'High-tier loyalty member' },
                        Silver: { color: '#c0c0c0', emoji: '🥈', title: 'Mid-tier loyalty member' },
                        Bronze: { color: '#cd7f32', emoji: '🥉', title: 'Entry-level loyalty member' }
                      };

                      const item = symbols[data] || { color: '#ccc', emoji: '❓', title: 'Unknown level' };

                      return `
                        <span title="${item.title}" style="display: inline-flex; align-items: center; gap: 5px; color: ${item.color}; font-weight: bold;">
                          ${item.emoji} ${data}
                        </span>`;
                    }
                  },
                  {
                      data: 'Status',
                      className: "text-center",
                       searchable: true,
                      render: function(data) {
                          let classNames = 'font-weight-bold'; // Add bold class for both active and inactive

                          if (data === 'Active') {
                              classNames += ' text-success'; // Add text-success for active status
                          } else if (data === 'Inactive') {
                              classNames += ' text-danger'; // Add text-danger for inactive status
                          } else {
                              // Optional: Add a default text color class if status is neither active nor inactive
                              // classNames += ' text-muted';
                          }

                          return `<span class="${classNames}" style="font-size: 13px;">${data || 'N/A'}</span>`;
                      }
                  },
                  {
                      data: null,
                      orderable: false,
                      searchable: false,
                      className: "text-center",
                      render: function (data, type, row) {
                          return `
                              <a class="clientInfoButton" href="javascript:void(0)"
                                data-id="${row.id}"
                                title="View Patient">
                                  <i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>

                              </a>`;
                      }
                  }
                  ,
                  { data: 'MemberId', className: "text-center", visible: false }

              ],

              drawCallback: function(settings) {
                  // Highlight search terms
                  var body = $(this.api().table().body());
                  body.unhighlight();
                  var search = this.api().search();
                  if (search) {
                      body.highlight(search); // highlights matching text
                  }
              }

          });

          function setFocus(targetTableId, index) {
                        $($(targetTableId + ' tbody > tr')[index]).addClass('selected');
                    }
                    $('#clients-table tbody').on('click', 'tr', function() {
                        $('#clients-table tbody > tr').removeClass('selected');
                        $(this).addClass('selected');
                        gblIndex = $(this).index();
          });


          table.on('select', function (e, dt, type, indexes) {
              const data = table.rows(indexes).data().toArray();
              data.forEach(row => selectedClientIds.add(row.id));
          });

          table.on('deselect', function (e, dt, type, indexes) {
              const data = table.rows(indexes).data().toArray();
              data.forEach(row => selectedClientIds.delete(row.id));
          });


          initializeSearchHighlighting(table);
          // Helper function to calculate age from DOB
          function calculateAge(dob) {
              const birthDate = new Date(dob);
              const diff = Date.now() - birthDate.getTime();
              const ageDate = new Date(diff);
              return Math.abs(ageDate.getUTCFullYear() - 1970);
          }

          // Helper function to format phone numbers
          function formatPhoneNumber(phone) {
              if (!phone) return '';
              // Simple formatting - adjust as needed
              return phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
          }

          $('#clients-table').on('processing.dt', function(e, settings, processing) {
              if (processing) {
                  // Show custom loader if needed
                  $('#clients-table').css('position', 'relative');
                  $('.dataTables_processing').css({
                      'position': 'absolute',
                      'top': '50%',
                      'left': '50%',
                      'transform': 'translate(-50%, -50%)'
                  });
              }
          });

          $(document).on('click', '.clickable-image', function() {
              const imageUrl = $(this).data('image');
              Swal.fire({
                  imageUrl: imageUrl,
                  imageAlt: 'Client Image',
                  imageWidth: '80%',
                  imageHeight: 'auto',
                  showConfirmButton: false,
                  showCloseButton: true,
                  padding: '1rem',
                  background: 'rgba(4, 5, 0, 0.9)', // Dark background for better image visibility
                  customClass: {
                      popup: 'swal-image-popup'
                  }
              });
          });

          // Handle click on client form images
          $(document).on('click', '.clickable-image_client_form', function() {
              const imageUrl = $(this).attr('src');

              // Only show if it's not the placeholder image
              if (!imageUrl.includes('placeholder')) {
                  Swal.fire({
                      imageUrl: imageUrl,
                      imageAlt: 'Client Image',
                      imageWidth: '80%',
                      imageHeight: 'auto',
                      showConfirmButton: false,
                      showCloseButton: true,
                      padding: '1rem',
                      background: 'rgba(4, 5, 0, 0.9)',
                      customClass: {
                          popup: 'swal-image-popup'
                      }
                  });
              }
          });

          // Handle action button clicks
          $('#clients-table').on('click', '.view-client', function () {
              var id = $(this).data('id');
              // Implement view logic (e.g., fetch client details via AJAX)
              console.log('View client ID:', id);
          });

          $('#clients-table').on('click', '.edit-client', function () {
              var id = $(this).data('id');
              // Implement edit logic (e.g., open edit modal with client data)
              console.log('Edit client ID:', id);
          });


          $('#clients-table').on('click', '.delete-client', function () {
              var id = $(this).data('id');
              // Implement delete logic (e.g., confirm deletion and send AJAX request)
              console.log('Delete client ID:', id);
          });


          $('.custom-search').html('<input type="text" id="customSearchBox" class="form-control" placeholder="Search Clients..." style="max-width: 300px;">');


          let searchTimeout;
          $('#customSearchBox').on('keyup', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
              table.search(this.value).draw();
            }, 300); // delay search by 300ms
          });
            // Update file input text when a file is selected
          $('input[type="file"]').on('change', function() {
                const fileName = this.files[0]?.name || 'No file chosen';
                $(this).closest('.input-group').find('input[type="text"]').val(fileName);
          });

          $(document).on('click', '[data-toggle="collapse"]', function() {
            // Get the parent row
            const $row = $(this).closest('tr');

            // Check if this is the expand or collapse action
            const isExpanding = $row.next('tr').hasClass('collapse');

            // Adjust columns based on state
            if (isExpanding) {
              // When expanding - adjust column widths
              table.columns.adjust().draw();

              // Optional: Add specific class to parent row
              $row.addClass('expanded-row');
            } else {
              // When collapsing - reset adjustments
              table.columns.adjust();

              // Optional: Remove specific class
              $row.removeClass('expanded-row');
            }

            // Optional: Redraw to ensure proper rendering
            setTimeout(() => {
              table.columns.adjust().draw();
            }, 350); // Match this delay to your collapse animation duration
          });


        // Preview image when file is selected
        $('#profile_photo_input').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#profile_photo_preview').attr('src', event.target.result);
                    $('#profile_photo_text').val(file.name);
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview ID document when file is selected
        $('#id_doc_input').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    $('#id_doc_preview').attr('src', event.target.result);
                    $('#id_doc_text').val(file.name);
                }
                reader.readAsDataURL(file);
            }
        });

        //concent code

            // Initialize description boxes
          function initDescriptionBoxes() {
              $('input[type="checkbox"], input[type="radio"]').each(function() {
                  toggleDescription($(this));
              });
          }

          // Toggle description visibility
          function toggleDescription(input) {
              const container = input.closest('.form-option-container');
              if (!container.length) return;

              const description = container.find('.option-description');
              if (!description.length) return;

              if (input.is(':checked')) {
                  description.addClass('active');

                  // For radios, hide other descriptions
                  if (input.attr('type') === 'radio') {
                      const groupName = input.attr('name');
                      $(`input[type="radio"][name="${groupName}"]`).not(input).each(function() {
                          $(this).closest('.form-option-container')
                                .find('.option-description')
                                .removeClass('active');
                      });
                  }
              } else {
                  description.removeClass('active');
              }
          }

          // Initialize on page load
          initDescriptionBoxes();

          // Handle clicks on options
          $('.form-option-container').on('click', function(e) {
              if ($(e.target).is('textarea')) return;

              const input = $(this).find('input[type="checkbox"], input[type="radio"]');
              if (input.attr('type') === 'checkbox') {
                  input.prop('checked', !input.prop('checked'));
              }
              input.trigger('change');
          });

          // Handle input changes
          $('input[type="checkbox"], input[type="radio"]').on('change', function() {
              toggleDescription($(this));
          });
      });

        // Click handler: fetch face id for client and show in alert/toastr
            $(document).on('click', '#btn-get-face-id', function(e) {
                e.preventDefault();
                var clientId =  $('#clientIdInput').val();


                if (!clientId) return toastr.error('Client id not found');

                $.ajax({
                    url: '/get-face-id/' + clientId,
                    method: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Getting FaceId Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                    },
                    success: function(res) {
                        if (res.catcherrors) {
                            $('#btn-get-face-id').text('Get FaceID');
                            $('#btn-get-face-id').prop("disabled", false);
                            toastr.error('Please contact administrator!');
                        }
                        else if (res.success) {
                            var pic = res.success.pic;
                            var picfl = res.picflag;
                            if(parseInt(res.res_code) == 464){
                                $('#previewImg').attr("src","");
                                $('#previewImg').attr("alt","Face ID not found");
                                toastr.warning("Face ID not found");
                            }
                            else if(parseInt(res.res_code) == 200){
                                $('#previewImg').attr("src",pic);
                                $('#btn-get-face-id').text('Get FaceID');
                                $('#btn-get-face-id').prop("disabled", false);
                                toastr.success("Successful");
                            }
                        }
                    },
                    error: function(xhr) {
                        unblockUI(cardSection);
                        toastr.error('Request failed');
                    }
                });
            });

            // Click handler: fetch fingerprint id for client
            $(document).on('click', '#btn-get-fingerprint', function(e) {
                e.preventDefault();
                var clientId =  $('#clientIdInput').val();
                if (!clientId) return toastr.error('Client id not found');

                $.ajax({
                    url: '/get-fingerprint/' + clientId,
                    method: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Getting Fingerprint Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                    },
                    success: function(res) {
                        if (res.catcherrors) {
                            $('#btn-get-fingerprint').text('Get Fingerprint');
                            $('#btn-get-fingerprint').prop("disabled", false);
                            toastr.error('Please contact administrator!');
                        }
                        else if (res.success) {

                            if(parseInt(res.res_code) == 464){
                                $('#btn-get-fingerprint').text('Get Fingerprint');
                                $('#btn-get-fingerprint').prop("disabled", false);
                                toastr.warning("Fingerprint not found!");
                            }
                            else if(parseInt(res.res_code) == 200){
                                var total_fp = 0;
                                total_fp += getFingerPrintStatus(res.success.info.LeftThumb, "span-L1");
                                total_fp += getFingerPrintStatus(res.success.info.LeftIndex, "span-L2");
                                total_fp += getFingerPrintStatus(res.success.info.LeftMiddle, "span-L3");
                                total_fp += getFingerPrintStatus(res.success.info.LeftRing, "span-L4");
                                total_fp += getFingerPrintStatus(res.success.info.LeftPinky, "span-L5");

                                total_fp += getFingerPrintStatus(res.success.info.RightThumb, "span-R1");
                                total_fp += getFingerPrintStatus(res.success.info.RightIndex, "span-R2");
                                total_fp += getFingerPrintStatus(res.success.info.RightMiddle, "span-R3");
                                total_fp += getFingerPrintStatus(res.success.info.RightRing, "span-R4");
                                total_fp += getFingerPrintStatus(res.success.info.RightPinky, "span-R5");
                                $('#btn-get-fingerprint').text('Get Fingerprint');
                                $('#btn-get-fingerprint').prop("disabled", false);
                                toastr.success(`<b>${total_fp}</b> Fingerprint(s) found!`);
                            }
                        }
                    },
                    error: function(xhr) {
                        unblockUI(cardSection);
                        toastr.error('Request failed');
                    }
                });
            });

        function getFingerPrintStatus(value, spanId) {
            const isRegistered = value !== null && value !== '' && value !== 'NULL' && value !== undefined;

            $('#' + spanId)
                .html(isRegistered ? '<i class="fas fa-check fa-xs"></i>' : '<i class="fas fa-times fa-xs"></i>')
                .css({
                    'color' : isRegistered ? '#28c76f' : '#ea5455'
                });

            return isRegistered ? 1 : 0;
        }

      function refresh_clients_table() {
        clientsTable = $('#clients-table').DataTable();
        clientsTable.ajax.reload(() => {
          clientsTable.rows().every(function () {
                  const rowData = this.data();
                  if (selectedClientIds.has(rowData.id)) {
                      this.select();
                  }
              });
          }, false); // false to keep pagination
      }
      $('#clientInfoModal').on('show.bs.modal', function () {
          // Freeze background scroll
          $('body').css('overflow', 'hidden');
      });

      $('#clientInfoModal').on('hidden.bs.modal', function () {
          // Restore background scroll
          $('body').css('overflow', '');
      });

      $(document).ready(function() {
          // Initialize Select2
          $('.select2').select2();

          // Update file input text when a file is selected
          $('input[type="file"]').on('change', function() {
              const fileName = this.files[0]?.name || 'No file chosen';
              $(this).closest('.input-group').find('input[type="text"]').val(fileName);
          });

          // Clear error message for a specific control when it changes
          $('#frm_client').on('input change', 'input, select, textarea', function() {
              const $field = $(this);
              // Remove the error message associated with this field
              if ($field.is(':file')) {
                  $field.closest('.input-group').next('.error-message').remove();
              } else if ($field.is('select')) {
                  $field.next('.select2').next('.error-message').remove();
              } else {
                  $field.next('.error-message').remove();
              }
          });

function formatPhone(phone) {
  alert(phone);
    // Check if phone is null, undefined, or not a string
    if (!phone || typeof phone !== 'string') {
        return ''; // or handle as needed, e.g., return null or throw an error
    }

    // Remove all non-digits
    let digits = phone.replace(/\D/g, '');

    // Ensure it starts with 251 (Ethiopia country code)
    if (digits.startsWith('0')) {
        digits = '251' + digits.substring(1);
    } else if (!digits.startsWith('251')) {
        digits = '251' + digits;
    }

    // Check if digits has enough length for formatting
    if (digits.length < 12) {
        return digits; // or handle as needed, e.g., return partial format or throw an error
    }

    // Build into +251-XXX-XX-XX-XX
    return `+${digits.substring(0, 3)}-${digits.substring(3, 6)}-${digits.substring(6, 8)}-${digits.substring(8, 10)}-${digits.substring(10, 12)}`;
}

          // Form submission via AJAX
          $('#frm_client').on('submit', function(e) {
              e.preventDefault();
              const form = this;
              const formData = new FormData(form);

              // Get and clean phone values
              var primaryPhone = $('[name="primary_phone"]').val().replace(/-/g, '').trim();
              var secondaryPhone = $('[name="secondary_phone"]').val().replace(/-/g, '').trim();

              // Clear previous errors
              $('.error-message').remove();
              $('#statusdisplay').html('');

              // let isValid = true;



              $.ajax({
                  type: "POST",
                  url: "{{ url('client_register') }}",
                  data: formData,
                  contentType: false,
                  processData: false,
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                  complete: () => {
                      unblockUI(cardSection);
                  },
                  success: function(response) {
                      $('#statusdisplay').html('');
                      loadClientStatus();
                      $('#clientaddmoal .close').click();


                      toastr.options = {
                          "closeButton": true,
                          "progressBar": true,
                          "positionClass": "toast-top-right",
                          "timeOut": "3000"
                      };
                      var clients_table = $('#clients-table').DataTable();
                      clients_table.draw(false);

                      toastr.success(response.success || 'Client registered successfully.');
                      $('#frm_client')[0].reset();
                      $('.select2').val('').trigger('change');

                  },
                  error: function(xhr) {
                      $('#statusdisplay').html('');
                      $('.error-message').remove();

                      if (xhr.responseJSON && xhr.responseJSON.errors) {
                        // alert("dd");
                        //  $('#clientaddmoal').modal('hide');

                          const errors = xhr.responseJSON.errors;
                          const fieldMap = {
                              'Mobile': 'primary_phone',
                              'Email': 'email',
                              'TinNumber': 'tin'
                          };

                          $.each(errors, function(key, messages) {
                              const frontendField = fieldMap[key] || key.toLowerCase();
                              const $field = $(`[name="${frontendField}"]`);

                              if ($field.length) {
                                  const $error = $('<div>', {
                                      class: 'error-message text-danger',
                                      text: messages.join(', ')
                                  });

                                  if ($field.is(':file')) {
                                      $field.closest('.input-group').after($error);
                                  } else if ($field.is('select')) {
                                      $field.next('.select2').after($error);
                                  } else {
                                      $field.after($error);
                                  }
                              } else {
                                  $('#statusdisplay').append(
                                      $('<div>', {
                                          class: 'error-message text-danger',
                                          text: `${key}: ${messages.join(', ')}`
                                      })
                                  );
                              }
                          });
                      } else {
                          $('#statusdisplay').html(
                              '<div class="alert alert-danger">An error occurred during registration.</div>'
                          );
                      }
                  }
              });
          });
      });
      // Handle action button clicks
      $('#clients-table').on('click', 'a.clientInfoButton', function(e) {
          e.preventDefault();
          var clientId = $(this).data('id');
          open_client_info(clientId);
      });


      function open_client_info(id) {
            // Reset to the "Wellness" tab
        $('#clientInfoModal').on('shown.bs.modal', function () {
          // Reset upper tabs (#clientServiceTabs_1)
          $('#clientServiceTabs_1 a.nav-link').removeClass('active'); // Remove active class from all tabs
          $('#clientServiceTabsContent_1 .tab-pane').removeClass('show active'); // Remove show/active from all panes
          $('#clientServiceTabs_1 a#recreation-services-tab').addClass('active'); // Set "Basic Info" tab as active
          $('#basic_info').addClass('show active'); // Show "Basic Info" content

          // Reset lower tabs (#clientServiceTabs)
          $('#clientServiceTabs a.nav-link').removeClass('active'); // Remove active class from all tabs
          $('#clientServicTabsContent .tab-pane').removeClass('show active'); // Remove show/active from all panes
          $('#clientServiceTabs a#home-tab').addClass('active'); // Set "Wellness" tab as active
          $('#home').addClass('show active'); // Show "Wellness" content
        });
        $('#clientIdInput').val(id); // Set the client ID in the hidden input
        const loyaltyTiers = {
            Diamond: { color: '#b9f2ff', emoji: '💎', title: 'Top-tier loyalty member' },
            Gold: { color: '#ffd700', emoji: '🥇', title: 'High-tier loyalty member' },
            Silver: { color: '#c0c0c0', emoji: '🥈', title: 'Mid-tier loyalty member' },
            Bronze: { color: '#cd7f32', emoji: '🥉', title: 'Entry-level loyalty member' },
            'N/A': { color: '#d4c0ab', emoji: '', title: 'No loyalty status' } // Fallback for unknown status
        };
        // Make AJAX call to the backend
        $.ajax({
          url: `/spa_client_show/${id}`,
          method: 'GET',
          dataType: 'json',
          success: function (response) {
             setminilog(response.actions, '#vts_minilog');
             console.log(response.actions);
            // Assuming response.data contains the client data
            const client = response.data; // Since DataTables returns an array
            const clientLoyaltyStatus = client.LoyalityStatus || 'N/A';
            const tierData = loyaltyTiers[clientLoyaltyStatus] || loyaltyTiers['N/A'];
            const $loyaltyBox = $('#client_loyalty');
            const boxContent = `${tierData.emoji ? tierData.emoji + '&nbsp;' : ''}${clientLoyaltyStatus}`;

            // Apply the content and styling
            $loyaltyBox.html(boxContent);
            $loyaltyBox.css('background-color', tierData.color);
            $loyaltyBox.attr('title', tierData.title);
            // Populate the modal with client data (from previous integration)

            // $('#clientPicture').attr('src', client.Picture || '/image/missing_image.png');
            // $('#clientPicture1').attr('src', client.Picture || '/image/missing_image.png');
            // $('#clientPicture2').attr('src', client.Picture || '/image/missing_image.png');

            const genderIcons = {
                'Male': 'avatar_male.png',
                'Female': 'avatar_female.jpeg',
            };
            $('#clientPicture').css('border', `4px solid ${tierData.color}`);
            // Update the div text and color based on loyalty tier
            $('#client_loyalty')
                .text(clientLoyaltyStatus)
                .css({
                    'color': tierData.color,
                    'background-color': 'transparent', // remove background
                    'border': 'none'                  // remove border
                });
            const gender = client.Gender || 'Other';
            const fallbackImage = genderIcons[gender] || 'missing_image.png';

            // Use actual client picture or fallback based on gender
            const profileImage = client.Picture || `/image/${fallbackImage}`;

            $('#clientPicture').attr('src', profileImage);
            $('#clientPicture1').attr('src', profileImage);
            $('#clientPicture2').attr('src', profileImage);

            $('#clientName').text(client.full_name || `${client.first_name} ${client.last_name}`);
            $('#clientId').text(client.MemberId || 'N/A');
            $('#client_id_info').text(client.MemberId || 'N/A');
            const status = client.Status || 'N/A';
            $('#client_info_status').text(status);
           // Assuming status is coming from your backend (e.g., "Active" or "Inactive")
              $('#client_active_status')
                  .text(status)
                  .removeClass('text-success text-danger') // clear old classes
                  .addClass(status.toLowerCase() === 'active' ? 'text-success' : 'text-danger');


            // Apply Bootstrap text color based on status
            if (status === 'Active') {
                $('#client_info_status').removeClass('text-danger').addClass('text-success');
            } else if (status === 'Inactive') {
                $('#client_info_status').removeClass('text-success').addClass('text-danger');
            } else {
                $('#client_info_status').removeClass('text-success text-danger'); // Optional: clear classes for 'N/A' or other statuses
            }


            $('#clientGender').text(client.Gender || 'N/A');
            $('#clientDob').text(client.DOB || 'N/A');
            $('#clientAge').text(client.age || 'N/A');
            $('#clientPhone').text(client.phone || client.Mobile || 'N/A');
            $('#clientOccupation').text(client.occupation || 'N/A');
            $('#clientNationality').text(client.Nationality || 'N/A');
            $('#clientEmail').text(client.Email || 'N/A');
            $('#clientAddress').text(`${client.city_name || ''}, ${client.subcity_name || ''}, Ethiopia`);
            $('#clientStreetAddress').text(client.street_address || 'N/A');
            $('#clientTin').text(client.TinNumber || 'N/A');
            $('#clientRegistrationDate').text(client.registration_date || 'N/A');
            // $('#clientIdentificationId').text(client.IdentificationId || 'N/A');

            if (client.IdentificationId) {
                let imageUrl = `${client.IdentificationId}`; // e.g. clients/ids/example_image.jpg

                $('#clientIdentificationId')
                    .html(`<a href="${imageUrl}" target="_blank" class="id-link">Preview</a>`)
                    .data('image', imageUrl);
            } else {
                $('#clientIdentificationId').text('N/A').removeData('image');
            }

            $('#emergencyName').text(client.EmergencyName || 'N/A');
            $('#emergencyPhone').text(client.EmergencyMobile || 'N/A');
            $('#emergencyAddress').text(client.EmergencyLocation || 'N/A');

            $('#clientMedicalInfo').text(client.Memo || 'N/A');

            $('#client_loyality').text(client.Memo || 'N/A');

            $('#clientMaritalStatus').text(client.MaritalStatus || 'N/A');
            $('#clientReligion').text(client.Religion || 'N/A');

            $('#previewImg').attr("src",`../../../storage/uploads/MemberPicture/${client.Picture != null ? client.Picture : "dummypic.jpg"}`);

            getFingerPrintStatus(client.LeftThumb, "span-L1");
            getFingerPrintStatus(client.LeftIndex, "span-L2");
            getFingerPrintStatus(client.LeftMiddle, "span-L3");
            getFingerPrintStatus(client.LeftRing, "span-L4");
            getFingerPrintStatus(client.LeftPinky, "span-L5");

            getFingerPrintStatus(client.RightThumb, "span-R1");
            getFingerPrintStatus(client.RightIndex, "span-R2");
            getFingerPrintStatus(client.RightMiddle, "span-R3");
            getFingerPrintStatus(client.RightRing, "span-R4");
            getFingerPrintStatus(client.RightPinky, "span-R5");

            // Populate Wellness Services Data (New Integration for Image 2)
            // Gym Card Data
            const gymStatusSpan = $('.card-gym span').first();
            if (client.gym_status) {
                gymStatusSpan.text(client.gym_status);
                gymStatusSpan.css('background-color', client.gym_status === 'Active' ? '#d4edda' : '#f8d7da');
                gymStatusSpan.css('color', client.gym_status === 'Active' ? '#155724' : '#721c24');
            }
            $('#gymRegistrationDate').text(client.gym_dor || 'N/A');

            // Swimming Card Data
            const swimmingStatusSpan = $('.card-swimming span').first();
            if (client.swimming_status) { // Ensure you use the correct field name from your backend
                swimmingStatusSpan.text(client.swimming_status);
                swimmingStatusSpan.css('background-color', client.swimming_status === 'Active' ? '#d4edda' : '#f8d7da');
                swimmingStatusSpan.css('color', client.swimming_status === 'Active' ? '#155724' : '#721c24');
            }
            $('#swimmingRegistrationDate').text(client.swimming_dor || 'N/A');
            $.ajax({
                url: `/client_module_list/${id}`, // Laravel route
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    let container = $('#recreation_div');
                    container.empty(); // Clear existing cards

                    const modules = response.module || []; // get the module array
                    if (!modules.length) {
                        container.append('<p style="color: #888; font-style: italic;">No modules found for this client.</p>');
                        return;

                    }

                    modules.forEach(item => {
                        let badgeBg = '';
                        let badgeColor = '';

                        if (item.StatusName.toLowerCase() === 'active') {
                            badgeBg = '#d4edda';
                            badgeColor = '#155724';
                        } else if (item.StatusName.toLowerCase() === 'inactive') {
                            badgeBg = '#f8d7da';
                            badgeColor = '#721c24';
                        } else {
                            badgeBg = '#fff3cd';
                            badgeColor = '#856404';
                        }

                        const card = `
                        <div class="m-1" style="background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 15px; width: 250px; position: relative;">
                            <p style="background-color: ${badgeBg}; color: ${badgeColor}; padding: 5px 10px; border-radius: 5px;position: absolute; top: 15px; left: 15px;">
                               <strong> ${item.StatusName}</strong>
                            </p>

                            <div style="text-align: right;" class="icon-containerm-2">
                                <strong> ${item.module_name}</strong>  ${item.icon || ''}
                            </div>

                            <p  class="m-2">
                                 Wellness Active Date: </br> <strong>${item.registration_date || 'N/A'}</span>
                            </p>
                            <button onclick="info_recreation_services(${item.client_module_id});" class="btn btn-info btn-sm">
                                Info
                            </button>
                        </div>
                        `;
                        container.append(card);
                    });

                    // Optionally, handle actions if needed:
                    // let actions = response.actions || [];
                    // Do something with actions...
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching client module list:', error);
                    alert('Failed to load client module list. Please try again.');
                }
            });


          // Show the modal
          $('#clientInfoModal').modal('show');




          },
          error: function (xhr, status, error) {
            console.error('Error fetching client data:', error);
            alert('Failed to load client information. Please try again.');
          }
        });
        if ($.fn.DataTable.isDataTable('#concent_info')) {
            $('#concent_info').DataTable().clear().destroy();
        }

        const dynamicHeight = Math.floor(window.innerHeight * 0.2) + "px";
        function setFocus(targetTableId, index) {
          const $rows = $(targetTableId + ' tbody > tr');
          if (index >= 0 && index < $rows.length) {
            $rows.removeClass('selected');
            $($rows[index]).addClass('selected');
          }
        }

        let gblIndex = -1; // default no selection

        // Track row click inside concent_info table
        $('#concent_info tbody').on('click', 'tr', function () {
          $('#concent_info tbody > tr').removeClass('selected');
          $(this).addClass('selected');
          gblIndex = $(this).index(); // remember selected row index
        });

        $('#concent_info').DataTable({
          scrollCollapse: false,
          lengthMenu: [
            [50, 100],
            [50, 100]
          ],
          fixedHeader: { header: true, headerOffset: 0 },
          searchHighlight: true,
          searching: true,
          scrollY: dynamicHeight,
          "pagingType": "simple",
          language: {
            search: '',
            searchPlaceholder: "Search here"
          },
          dom:
            "<'row mb-2 align-items-center'<'col-md-6 custom-search'f><'col-md-6 d-flex justify-content-end text-end'B>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-md-4'l><'col-md-4 text-center'i><'col-md-4 d-flex justify-content-end'p>>",
          ajax: {
            url: `/client_concent/${id}`,
            type: 'GET',
          },
          buttons: [
            {
              extend: 'collection',
              text: '<i class="fa-solid fa-folder-plus"></i> Consent',
              className: 'btn btn-info custom-consent-btn', // Retained custom class
              autoClose: true,
              dropup: false,
              buttons: [
                {
                  text: '<i class="fa fa-plus mr-1"></i> Add Concent',
                  className: 'dropdown-item',
                  action: function () {
                    add_concent();
                  }
                },
                {
                  text: '<i class="fa fa-qrcode mr-1"></i> Send via QR Code',
                  className: 'dropdown-item',
                  action: function () {
                    send_concent_by('qrcode');
                  }
                },
                {
                  text: '<i class="fa-solid fa-tablet-screen-button mr-1"></i> Send Via Tablet',
                  className: 'dropdown-item',
                  action: function () {
                    send_concent_by('push');
                  }
                }
              ],
              fade: true
            }
          ],
          columns: [
            { data: 'DT_RowIndex', title: '#' },
            { data: 'concent_id'},
            { data: 'service_type' },
            { data: 'type' },
            { data: 'mode' },
            { data: 'enchoded_by' },
            { data: 'created_at' },
            { data: 'created_at' },
            {
              data: 'status',
              className: "text-center",
              render: function (data) {
                let color = '';
                switch (data) {
                  case 'Active': color = 'text-success'; break;
                  case 'Pending': color = 'text-warning'; break;
                  case 'Verified': color = 'text-primary'; break;
                  case 'Submitted': color = 'text-success'; break;
                  case 'Draft': color = 'text-secondary'; break;
                  case 'Void(Pending)':
                  case 'Void(Verified)':
                  case 'Void(Draft)':
                  case 'Void(Confirmed)': color = 'text-danger'; break;
                  case 'Return': color = 'text-dark'; break;
                  case 'Inactive': color = 'text-danger'; break;
                }
                return `<span class="fw-bold ${color}" style="font-size: 14px; font-weight: 700;">${data || 'N/A'}</span>`;
              }
            },
            {
              data: null,
              orderable: false,
              searchable: false,
              className: "text-center",
              render: function (data, type, row, meta) {
                const mode = row.mode?.replace(/"/g, '"') || '';
                return `
                  <a class="info_question" href="javascript:void(0)"
                    data-id="${row.id}"
                    title="View Details"
                    onclick="concent_info('${row.id}', '${mode}', '${row.categories_id}','${row.services_id}','${row.service_type}','${row.concent_id}','${row.enchoded_by}','${row.type}','${row.status}')">
                    <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                  </a>`;
              }
            }
          ],
          ordering: true,
          paging: true,
          stripeClasses: ['odd', 'even'],
          autoWidth: false,
          // 👇 This ensures setFocus runs after DataTable redraws
          drawCallback: function () {
            setFocus('#concent_info', gblIndex);
          }
        });


        // var clientsTable_concent = $('#concent_info').DataTable().ajax.reload();
        // Add the class
        // $('#concent_info_wrapper .dataTables_filter').addClass('custom-filter-style');
         $('#concent_info').DataTable().ajax.reload(null, false);


      }


      function resizeImage(file, maxSize, callback) {
          const reader = new FileReader();
          reader.onload = function (event) {
              const img = new Image();
              img.onload = function () {
                  const canvas = document.createElement("canvas");
                  let width = img.width;
                  let height = img.height;

                  if (width > height) {
                      if (width > maxSize) {
                          height *= maxSize / width;
                          width = maxSize;
                      }
                  } else {
                      if (height > maxSize) {
                          width *= maxSize / height;
                          height = maxSize;
                      }
                  }

                  canvas.width = width;
                  canvas.height = height;
                  const ctx = canvas.getContext("2d");
                  ctx.drawImage(img, 0, 0, width, height);

                  callback(canvas.toDataURL("image/jpeg", 0.7));
              };
              img.src = event.target.result;
          };
          reader.readAsDataURL(file);
      }

      document.getElementById('profile_photo_input').addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (file) {
              document.getElementById('profile_photo_text').value = file.name;
              resizeImage(file, 100, function (dataUrl) {
                  document.getElementById('profile_photo_preview').src = dataUrl;
              });
          }
      });
      $(document).on('click', '.id-link', function (e) {
          e.preventDefault(); // stop default navigation
          let imageUrl = $(this).attr('href');


                  Swal.fire({
                      imageUrl: imageUrl,
                      imageAlt: 'Identification Id Document',
                      imageWidth: '80%',
                      imageHeight: 'auto',
                      showConfirmButton: false,
                      showCloseButton: true,
                      padding: '1rem',
                      background: 'rgba(4, 5, 0, 0.9)',
                      customClass: {
                          popup: 'swal-image-popup'
                      }
                  });
      });


      document.getElementById('id_doc_input').addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (file) {
              document.getElementById('id_doc_text').value = file.name;
              resizeImage(file, 100, function (dataUrl) {
                  document.getElementById('id_doc_preview').src = dataUrl;
              });
          }
      });

      function calculateAgeFromDOB(dob) {
          const birthDate = new Date(dob);
          const today = new Date();
          let age = today.getFullYear() - birthDate.getFullYear();
          const m = today.getMonth() - birthDate.getMonth();
          if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
              age--;
          }
          return age;
      }

      function calculateDOBFromAge(age) {
          const today = new Date();
          const birthYear = today.getFullYear() - age;
          // Set birth date to Jan 1 of that year for consistency
          const birthDate = new Date(birthYear, today.getMonth(), today.getDate());
          return birthDate.toISOString().split('T')[0]; // format as yyyy-mm-dd
      }

      document.getElementById('dob').addEventListener('change', function () {
          const dob = this.value;
          if (dob) {
              const age = calculateAgeFromDOB(dob);
              document.getElementById('age').value = age;
          }
      });

      document.getElementById('age').addEventListener('input', function () {
          // const age = parseInt(this.value, 10);
          // if (!isNaN(age)) {
          //     const dob = calculateDOBFromAge(age);
          //     document.getElementById('dob').value = dob;
          // }
          document.getElementById('age').addEventListener('input', function () {
          document.getElementById('dob').value = ''; // Clear the date of birth field
      });

      });



      function add_concent(){
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton,#submitedButton').hide();

         $('#isedit').val(0);
        const clientId = $('#clientIdInput').val();
        $("#submit_conete").text("Save");
        $('#client_id_concent').val(clientId);
        // $('#print_concent').hide();
        $('#edit_concet_btn').hide();
        $('#submit_conete').show();

        $('#serviceModalLabel').text(`Add Consent `);

        $('#concet_id_info').hide();
        $('#status_display_concent').hide();
        $('#consent-container')
            .html('')           // clear content
            .addClass('d-none'); // hide div
        $('#print_div_concet').hide();
            $('#headerconcete_info').hide();

            $('#signature_info').hide();
            $('#submit_conete').hide();
                        $('#concent_code_status').hide();


        $('#type_sc').val($('#service option:first').val()).trigger('change');
        $('#service').val($('#service option:first').val()).trigger('change');
        $('#category').val($('#category option:first').val()).trigger('change');
        $('#header_info').show();
        $('#serviceModalLabel_concent').text("Add Consent Form");
        $('#information_header_concent_info').hide();
        $('#concet_form_modal').modal('show');


      }

        let originalConsentContent = null;

      function storeOriginalConsentContentOnce() {

          if (originalConsentContent === null) {
              originalConsentContent = $('#consent-container').html();
          }
      }

      $('#concet_form_modal').on('hidden.bs.modal', function () {
          // $('#clientIdInput').val(null);
          //       $('#isedit').val(null);
        $('#serviceModalLabel').text(`Add Consent `);
        $('#concet_id_info').hide();
        $('#concent_code_status').hide();
        $('#status_display_concent').hide();
          if (originalConsentContent) {
            $("#submit_conete").text("Save");

              $('#consent-container').html(originalConsentContent);
          }
      });
      function afterConsentSubmit() {
          $('#concet_form_modal').modal('hide');
          $("#submit_conete").text("Save");

          // Optional: if not using Bootstrap modal hidden event
          if (originalConsentContent) {
              $('#consent-container').html(originalConsentContent);
          }
      }

      function edit_concet() {
            blockUI(cardSection, ' Please Wait Rendering Consent For Edit...');
         $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton').hide();
          // Swal.close();
          $('#isedit').val(1);
          $('#concent_code_status').show();

          const clientId = $('#clientIdInput').val();
          const id = $('#id_concent').val();
          const mode = $('#mode_concent').val();
          const type = $('#type_concent').val();
          const catagory = $('#catagory_input').val();
          const service = $('#service_type_input').val();
          const service_type = $('#service_type_title').val();

          if(catagory != 0){
                $('#category').val(catagory).trigger('change');
          }
          if(service != 0){
                $('#service').val(service).trigger('change');
          }
          $('#consent-container').html('');

        $('#serviceModalLabel_concent').text("Edit Consent Form");
          $('#client_id_concent').val(clientId);
          $('#edit_concet_btn').hide();
            $('#header_info').show();
            $('#information_header_concent_info').hide();

          $('#print_concent').hide();
          $('#serviceModalLabel').text(`Edit Consent`);
          $('#collection_mode').val(mode).trigger('change');
          // Get the select element
          const selectElement = document.getElementById("type_sc");


          // Logic to set the select option based on catagory and service values


              selectElement.value = service_type;

          // Trigger the change event for Select2 to update the UI
          $(selectElement).trigger('change');

          $.ajax({
              url: '/consent-data',
              type: 'GET',
              success: function(html) {
                $('#consent-container').removeClass('d-none').html(html);
              },
              error: function() {
                  $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
              }
          });



          // storeOriginalConsentContentOnce(); // Cache original Blade content

            $('#print_div_concet').hide();
            $('#submit_conete').show();
          $("#submit_conete").text("Update");


            // Trigger the change event for Select2 to update the UI

          $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

          // Fetch the consent data
          $.ajax({
              url: `/client_concent_form_info/${id}/${mode}/${catagory}/${service}`,
              complete: () => {
                  unblockUI(cardSection);
              },
              type: 'GET',
              success: function(response) {
                  // Update modal title with consent ID

                  $('#consent_id').val(id);
                  $('#concet_id_info').text(`#${response.consent_info.concent_id}`);
                setminilog(response.actions, '#concent_add_client_minilog');
                  const fallbackImageSignature = gender || 'no_signature.png';

                  // Use actual client signature (under concet_signature) or fallback (under image)
                  const signature = response.consent_info.signature
                  ? `${response.consent_info.signature}`
                  : `/image/${fallbackImageSignature}`;

                  $('#client_concent_signature').attr('src', signature);
                  $('#status_display_concent').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);

                  // Display status and client info
                  $('#statusdisplay').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);
                  $('#client_id_info').html(`<span class="badge badge-secondary">Client ID: ${clientId}</span>`);
                  console.log(response.consent_info);
                  // Populate the form with the data
                  //  renderConsentForm(response.data, response.consent_info);
                           renderConsentForm(response.data, response.consent_info, response.terms);

                                   $('#spaConsentCheck').on('change', function () {
                  if ($(this).is(':checked')) {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
                  } else {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
                      $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
                      $('#representativeNameDiv').hide();
                      $('#representativeName').val('');
                  }
              });

              },
              error: function(xhr) {
                  Swal.fire('Error', 'Failed to load consent form data', 'error');
                  $('#concet_form_modal').modal('hide');
              }
          });


      }




function renderConsentForm(data, consentInfo = {}, terms = []) {
        $('#consent-container').html('');
        $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

        var val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
        let html = '';
        let sectionCounter = 1;
        let questionCounter = 1;

        data.forEach(spa => {
            html += `<section id="consent-multi-${sectionCounter}" class="consent-multi-section">
                <header class="consent-header">
                    <h2 class="consent-title">T.${sectionCounter++} ${spa.spa_title}</h2>
                    (${spa.service}${spa.service_type ? ` - ${spa.service_type}` : ''})
                    <p class="consent-description">${spa.spa_description}</p>
                    ${spa.spa_remark ? `<p><strong>Remark:</strong> ${spa.spa_remark}</p>` : ''}
                </header>
                <div class="consent-questions-grid">`;

            const questions = Object.values(spa.questions);
            questions.forEach((q, qIndex) => {
                html += renderQuestion(q, spa.spa_title, qIndex, questionCounter++);
            });

            html += `</div></section>`;
        });


        // --- Append Terms & Signature Section ---
        html += `
          <div class="container">
              <div class="p-2 rounded-4 shadow-lg bg-white border border-light">
                  <!-- Section Title -->
                  <h5 class="fw-bold text-primary mb-1">Terms & Conditions</h5>
                  <p class="text-muted small mb-1">
                      Please review our terms and conditions before receiving any services.
                  </p>
                    <div class="p-3 bg-light rounded-3 border" style="max-height: 250px; overflow-y: auto;">
                        @php
                            // Group terms by title
                            $groupedTerms = $terms->groupBy('title');
                        @endphp

                        @foreach ($groupedTerms as $title => $group)
                            <h6 class="fw-bold text-dark">{{ $title ?? 'Terms & Conditions' }}</h6>
                            <ul class="small text-secondary">
                                @foreach ($group as $t)
                                    <li>{{ $t->name }}</li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                        <!-- Consent Checkbox -->
              <div class="form-check mt-1">
                <input class="form-check-input border-primary spaConsentCheck" type="checkbox"
                      id="spaConsentCheck" name="spaConsentCheck">
                <label class="form-check-label small text-dark" for="spaConsentCheck">
                    I have read and agree to the spa's terms and conditions.
                </label>
                <div class="error-message text-danger small" style="display: none;"></div>
              </div>




              <div class="form-check mt-1"  id="manualSignDiv">
                <input class="form-check-input border-primary" type="checkbox"
                      id="representativeCheck_manual" name="representativeCheck_manual">
                <label class="form-check-label small text-dark" for="representativeCheck_manual">
                    I prefer to sign manually
                </label>
              </div>



                </div>



        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-1 d-flex flex-column align-items-center signature_div">
    <div class="card" id="signature_div">
      <div class="card-header bg-light justify-content-center">
        <div class="col-12 text-center">
            <h5 class="card-title mb-0">
                <b>Signature</b> <span class="text-danger">*</span>
            </h5>
        </div>
        <div class="mcol-12 text-center">
            <div class="error-message text-danger small" style="display: none;"></div>
        </div>
      </div>
      <div class="rows">
          <div class="col-12 d-flex justify-content-betweenn">
                <div class="form-check mt-1 col-6 pl-1" id="representativeDiv">
                    <input class="form-check-input border-primary" type="checkbox"
                          id="representativeCheck" name="representativeCheck">
                          I am signing on behalf of someone else (representative)
                </div>

                <!-- Representative Name (hidden by default) -->
                <div id="representativeNameDiv" class="p-1 justify-content-center col-6" style="display: none;">
                    {{-- <label for="representativeName" class="form-label small mb-0">Representative Name:</label> --}}
                  <div class="flex-grow-1">
                      <input type="text" id="representativeName" name="representativeName" class="form-control" placeholder="Enter representative's full name" style="text-align: center;">

                      <div class="error-message text-danger small" id="representativeName_error" style="display: none;"></div>
                  </div>
                </div>
          </div>
      </div>



        <div class="p-1 text-center">
            <canvas id="signatureCanvas" width="600" height="300" class="border" style="border-color: rgba(191, 191, 191, 0.361);"></canvas>

            <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-1">
                <div class="row" style="display:none;">
                    <label for="colorPicker" class="col-auto col-form-label"><strong>Pen Color:</strong></label>
                    <div class="col-auto">
                        <select id="colorPicker" class="form-control w-auto">
                            <option value="#007bff" selected>Blue</option>
                            <option value="#000000">Black</option>
                            <option value="#ff0000">Red</option>
                            <option value="#28a745">Green</option>
                        </select>
                    </div>
                </div>

                <button type="button" id="clearBtn" class="btn btn-outline-secondary btn-sm mt-1">🧹 Clear</button>
            </div>
        </div>
    </div>

    </div>`;

        $('#consent-container').html(html);
        $('#manualSignDiv').css('display', 'none');
        $('#representativeDiv').css('display', 'none');
        const $signatureWrapper = $('.signature_div');
        const $clearBtn = $('#clearBtn');
        // --- Initialize Consent Info ---
        if (consentInfo.agree == 1) $('#spaConsentCheck').prop('checked', true);
        if (consentInfo.agree_representative_prefer == 1) {
          // alert("manual");
          $('#representativeCheck_manual').prop('checked', true);
              $signatureWrapper.css({
                  'filter': 'blur(2px) brightness(0.8)',
                  'pointer-events': 'none',
                  'opacity': 0.6
              });
                $clearBtn.hide();



              $('#representativeDiv').css('display', 'none');
            $('#manualSignDiv').css('display', 'block');
        //      $('#manualSignDiv').css('display', 'none');

        }
        if (consentInfo.spa_representative) {

            $('#representativeCheck').prop('checked', true);
            $('#representativeNameDiv').show();
            $('#manualSignDiv').hide();
            $('#representativeName').val(consentInfo.spa_representative);
              //    $('#representativeDiv').css('display', 'block');
              // $('#manualSignDiv').css('display', 'none');
            $('#representativeDiv').css('display', 'block');
        }
        else
        {
              $('#manualSignDiv').css('display', 'block');
                        $('#representativeDiv').css('display', 'block');

        }

        // Hide representative checkbox if spa_representative exists but is without value
        if (typeof consentInfo.spa_representative !== 'undefined' && (consentInfo.spa_representative || '').trim() === '') {

          $('#representativeCheck').prop('checked', false);
            $('#representativeNameDiv').hide();
            $('#representativeName').val('');
            $('#representativeDiv').css('display', 'none');
        }

        $('#representativeCheck').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#representativeNameDiv').show();
                $('#manualSignDiv').css('display', 'none');
                $('#representativeCheck_manual').prop('checked', false);
            } else {
                $('#representativeNameDiv').hide();
                $('#representativeName').val('');
                if (consentInfo.agree_representative_prefer != 1 && val_edit == 1) $('#manualSignDiv').css('display', 'block');
            }
        });

        $('#representativeCheck_manual').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#manualSignDiv').css('display', 'block');
                $('#representativeDiv').css('display', 'none');
                $('#representativeCheck').prop('checked', false);
            } else {
                if (!consentInfo.spa_representative && val_edit == 1) $('#representativeDiv').css('display', 'block');
            }
        });

        // --- Initialize signature ---
        initSignatureCanvas();

        const $canvas = $('#signatureCanvas');
        const $manualInfo = $('#manualInfo');
        if (consentInfo.signature) {
            const ctx = $canvas[0].getContext('2d');
            const img = new Image();
            img.src = consentInfo.signature;
            img.onload = function() {
                ctx.clearRect(0, 0, $canvas[0].width, $canvas[0].height);
                ctx.drawImage(img, 0, 0, $canvas[0].width, $canvas[0].height);
            };
            $('#clearBtn').hide();
        }


        // --- Handle manual signing display ---
        if (consentInfo.agree_representative_prefer == 1 && val_edit == 0) {
              // Hide representative section if manual and readonly
            $('#representativeDiv').css('display', 'none');

            // Blur canvas and show manual info
            $canvas.css({
                'filter': 'blur(2px) brightness(0.8)',
                'pointer-events': 'none',
                'opacity': 0.6
            });
            $manualInfo.show();
            $('#clearBtn').hide();
        } else if (val_edit == 0) {
              // Read-only but not manual
          $canvas.css({
              'pointer-events': 'none',
              'opacity': 1,
              'filter': 'none'
          });
          $manualInfo.hide();
          $('#clearBtn').hide();
        } else {
            $canvas.css({
                'pointer-events': 'auto',
                'opacity': 1,
                'filter': 'none'
            });
            $manualInfo.hide();
            $('#clearBtn').show();
        }

        // --- Disable inputs if readonly ---
        if (val_edit == 0) {
            $('#consent-container').find('input, textarea, select, button').prop('disabled', true);
        }

        // --- Delegated handler for textareas on option change ---
        $('#consent-container').off('change', '.option-trigger').on('change', '.option-trigger', function () {
            const $input = $(this);
            const textareaId = $input.attr('data-textarea-id');
            const $textWrap = textareaId ? $('#' + textareaId) : $();
            const origName = $input.attr('name') || '';
            const escapedName = origName.replace(/"/g, '\\"');
            const groupSelector = '[name="' + escapedName + '"]';
            const inputType = $input.attr('type');

            if (inputType === 'radio') {
                $(groupSelector).each(function () {
                    const otherId = $(this).attr('data-textarea-id');
                    if (otherId && otherId !== textareaId) $('#' + otherId).hide().find('textarea').val('');
                });
                if ($input.is(':checked')) $textWrap.show();
            } else {
                if ($input.is(':checked')) $textWrap.show();
                else $textWrap.hide().find('textarea').val('');
            }
        });

        $('#consent-container .option-trigger:checked').each(function () {
            $(this).trigger('change');
        });

}
// function renderQuestion(q, spaTitle, qIndex, questionNumber) {
//    // Skip rendering if question status is 10
//     if (q.question_status_id === 10) return '';

//     const val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
//     const safeTitle = String(spaTitle || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');

//       // Question-level required
//     const questionIsRequired = q.required === 'required';

//     let questionHtml = `
//         <article class="consent-question-card"
//                 data-question-id="${qIndex}" data-required="${q.required || ''}">
//             <div class="question-content">
//                 <h3 class="question-text">Q.${questionNumber} ${q.question || ''}
//                     ${questionIsRequired ? '<span class="text-danger">*</span>' : ''}
//                 </h3>
//                 <div class="error-message text-danger small" style="display: none;"></div>`;

//     if (q.has_options && q.options && q.options.length) {
//         let inputType = q.options[0]?.type?.toLowerCase() || (q.options.length > 1 ? 'checkbox' : 'radio');
//         if (!['checkbox', 'radio'].includes(inputType)) inputType = q.options.length > 1 ? 'checkbox' : 'radio';

//         questionHtml += `<div class="options-group">`;

//         // q.options.forEach((option, i) => {
//         //     if (val_edit == 0 && !option.selected) return;


//         //     const isChecked = option.selected ? 'checked' : '';
//         //     const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

//         //     const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
//         //     const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

//         //     questionHtml += `
//         //         <div class="form-option-container">
//         //             <div class="form-option">
//         //                 <input type="${inputType}" class="form-control option-trigger"
//         //                        name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
//         //                        id="${inputId}"
//         //                        value="${option.name || ''}" ${isChecked}
//         //                        data-textarea-id="${textareaId}" data-required="${option.option_required}">
//         //                 <label for="${inputId}">
//         //                     ${option.name || ''} ${optionRequiredHtml}
//         //                 </label>
//         //                 <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
//         //             </div>
//         //             <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
//         //                 <textarea class="form-control text-response"
//         //                           name="details_${spaTitle}_${qIndex}_desc_${i}"
//         //                           placeholder="Please describe your selection of ${option.name}..."
//         //                           rows="3">${option.answer_description || ''}</textarea>
//         //             </div>
//         //         </div>`;
//         // });
//         q.options.forEach((option, i) => {
//           if (val_edit == 0 && !option.selected) return;

//           const isChecked = option.selected ? 'checked' : '';
//           const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

//           const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
//           const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

//           questionHtml += `
//               <div class="form-option-container">
//                   <div class="form-option">
//                       <input type="${inputType}" class="form-control option-trigger"
//                             name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
//                             id="${inputId}"
//                             value="${option.name || ''}" ${isChecked}
//                             data-textarea-id="${textareaId}" data-required="${option.option_required}">
//                       <label for="${inputId}">
//                           ${option.name || ''} ${optionRequiredHtml}
//                       </label>
//                       <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
//                   </div>`;

//           if (option.option_required !== 'none') {
//               questionHtml += `
//                   <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
//                       <textarea class="form-control text-response"
//                                 name="details_${spaTitle}_${qIndex}_desc_${i}"
//                                 placeholder="Please describe your selection of ${option.name}..."
//                                 rows="3">${option.answer_description || ''}</textarea>
//                   </div>`;
//           }

//           questionHtml += `
//               </div>`;
//       });

//         questionHtml += `</div>`;
//     } else {
//         // Plain textarea for no-option questions
//         questionHtml += `
//             <textarea class="form-control text-response"
//                       name="details_${spaTitle}_${qIndex}"
//                       placeholder="Your response..." rows="3">${q.text_answer || ''}</textarea>`;
//     }

//     questionHtml += `</div></article>`;
//     unblockUI(cardSection);
//     // --- Added tracking and rerender logic ---
//     let renderedCount = 0;
//     let checkedCount = 0;

//     // Count how many options were rendered and selected
//     if (q.has_options && q.options && q.options.length) {
//         q.options.forEach(option => {
//             if (val_edit == 0 && !option.selected) return;
//             renderedCount++;
//             if (option.selected) checkedCount++;
//         });
//     }

//     // Log per question
//     console.log(`🧾 Q${questionNumber}: ${q.question}`);
//     console.log(`   Rendered Options: ${renderedCount}`);
//     console.log(`   Selected: ${checkedCount}`);
//     console.log(`-----------------------------------`);

//     // Check if all questions are unanswered and re-render if needed
//     if (renderedCount > 0 && checkedCount === 0) {
//         console.warn('⚠️ All options are unanswered — re-rendering...');
//         setTimeout(() => {
//             renderQuestion(q, spaTitle, qIndex, questionNumber);
//         }, 500);
//     } else {
//         console.log('✅ At least one option selected or no options.');
//     }

//     // Unblock UI
//     unblockUI(cardSection);

//     return questionHtml;
// }

function renderQuestion(q, spaTitle, qIndex, questionNumber) {
   // Skip rendering if question status is 10
    if (q.question_status_id === 10) return '';

    const val_edit = $('#isedit').val(); // 0 = readonly, 1 = editable
    const safeTitle = String(spaTitle || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');

      // Question-level required
    const questionIsRequired = q.required === 'required';

    let questionHtml = `
        <article class="consent-question-card"
                data-question-id="${qIndex}" data-required="${q.required || ''}">
            <div class="question-content">
                <h3 class="question-text">Q.${questionNumber} ${q.question || ''}
                    ${questionIsRequired ? '<span class="text-danger">*</span>' : ''}
                </h3>
                <div class="error-message text-danger small" style="display: none;"></div>`;

    if (q.has_options && q.options && q.options.length) {
        let inputType = q.options[0]?.type?.toLowerCase() || (q.options.length > 1 ? 'checkbox' : 'radio');
        if (!['checkbox', 'radio'].includes(inputType)) inputType = q.options.length > 1 ? 'checkbox' : 'radio';

        questionHtml += `<div class="options-group">`;

        // q.options.forEach((option, i) => {
        //     if (val_edit == 0 && !option.selected) return;


        //     const isChecked = option.selected ? 'checked' : '';
        //     const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

        //     const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
        //     const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

        //     questionHtml += `
        //         <div class="form-option-container">
        //             <div class="form-option">
        //                 <input type="${inputType}" class="form-control option-trigger"
        //                        name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
        //                        id="${inputId}"
        //                        value="${option.name || ''}" ${isChecked}
        //                        data-textarea-id="${textareaId}" data-required="${option.option_required}">
        //                 <label for="${inputId}">
        //                     ${option.name || ''} ${optionRequiredHtml}
        //                 </label>
        //                 <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
        //             </div>
        //             <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
        //                 <textarea class="form-control text-response"
        //                           name="details_${spaTitle}_${qIndex}_desc_${i}"
        //                           placeholder="Please describe your selection of ${option.name}..."
        //                           rows="3">${option.answer_description || ''}</textarea>
        //             </div>
        //         </div>`;
        // });
        q.options.forEach((option, i) => {
          if (val_edit == 0 && !option.selected) return;

          const isChecked = option.selected ? 'checked' : '';
          const optionRequiredHtml = option.option_required === 'required' ? '<span class="text-danger">*</span>' : '';

          const inputId = `${inputType}_${safeTitle}_${qIndex}_${i}`;
          const textareaId = `textarea_${safeTitle}_${qIndex}_${i}`;

          questionHtml += `
              <div class="form-option-container">
                  <div class="form-option">
                      <input type="${inputType}" class="form-control option-trigger"
                            name="details_${spaTitle}_${qIndex}${inputType === 'checkbox' ? '[]' : ''}"
                            id="${inputId}"
                            value="${option.name || ''}" ${isChecked}
                            data-textarea-id="${textareaId}" data-required="${option.option_required}">
                      <label for="${inputId}">
                          ${option.name || ''} ${optionRequiredHtml}
                      </label>
                      <input type="hidden" name="details_${spaTitle}_${qIndex}_option_${i}" value="${option.name || ''}">
                  </div>`;

          if (option.option_required !== 'none') {
              questionHtml += `
                  <div class="option-description" id="${textareaId}" style="${option.selected ? 'display:block;' : 'display:none;'}">
                      <textarea class="form-control text-response"
                                name="details_${spaTitle}_${qIndex}_desc_${i}"
                                placeholder="Please describe your selection of ${option.name}..."
                                rows="3">${option.answer_description || ''}</textarea>
                  </div>`;
          }

          questionHtml += `
              </div>`;
      });

        questionHtml += `</div>`;
    } else {
        // Plain textarea for no-option questions
        questionHtml += `
            <textarea class="form-control text-response"
                      name="details_${spaTitle}_${qIndex}"
                      placeholder="Your response..." rows="3">${q.text_answer || ''}</textarea>`;
    }

    questionHtml += `</div></article>`;
    unblockUI(cardSection);
    // --- Added tracking and rerender logic ---
    let renderedCount = 0;
    let checkedCount = 0;

    // Count how many options were rendered and selected
    if (q.has_options && q.options && q.options.length) {
        q.options.forEach(option => {
            if (val_edit == 0 && !option.selected) return;
            renderedCount++;
            if (option.selected) checkedCount++;
        });
    }

    // Log per question
    console.log(`🧾 Q${questionNumber}: ${q.question}`);
    console.log(`   Rendered Options: ${renderedCount}`);
    console.log(`   Selected: ${checkedCount}`);
    console.log(`-----------------------------------`);

    // Check if all questions are unanswered and re-render if needed
    if (renderedCount > 0 && checkedCount === 0) {
        console.warn('⚠️ All options are unanswered — re-rendering...');
        setTimeout(() => {
            renderQuestion(q, spaTitle, qIndex, questionNumber);
        }, 500);
    } else {
        console.log('✅ At least one option selected or no options.');
    }

    // Unblock UI
    unblockUI(cardSection);

    return questionHtml;
}








      function send_concent(){
        const clientId = $('#clientIdInput').val();
        const deviceId = "device-xtyjx5cco-mcx2f73z" ; // Assuming you have a hidden input

        // $.ajax({
        //         url: '/send-consent', // Laravel route to handle the request
        //         type: 'POST',
        //         data: {
        //             id: clientId,
        //             _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
        //         },
        //         success: function(response) {
        //             if (response.success) {
        //                 alert('Consent form request sent successfully!');
        //             } else {
        //                 alert('Error: ' + response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             alert('An error occurred while sending the request.');
        //         }
        //     });





      }
      // function print_client(mode) {
      //     // mode: 1 for "Answered" (show only answered questions), 0 for "Submitted" (show all content)

      //     // Get client and consent data from the modal
      //     const clientName = $('#clientName_concent').text();
      //     const clientId = $('#clientId_concent').text();
      //     const clientGender = $('#clientGender_concent').text();
      //     const clientAge = $('#clientAge_concent').text();
      //     const clientDob = $('#clientDob_concent').text();
      //     const clientBloodType = $('#clientBloodType_concent').text();
      //     const clientEmail = $('#clientEmail').text();
      //     const concentMode = $('#concent_mode').text();
      //     const concentType = $('#concent_type_lbl').text();
      //     const concentId = $('#concet_id_info').text();
      //     const concentStatus = $('#status_display_concent').text();
      //     const clientSignature = $('#client_concent_signature').attr('src');

      //     // Get terms and conditions
      //     const termsList = $('.p-3.bg-light.rounded-3.border ol').html() || '<li>No terms available</li>';

      //     // Get consent form content
      //     let consentContent = '';
      //     if (mode === 1) {
      //         // Answered mode: Only include questions with answers
      //         $('.consent-question-card').each(function () {
      //             const $card = $(this);
      //             if (!$card.hasClass('unanswered')) {
      //                 consentContent += $card.prop('outerHTML');
      //             }
      //         });
      //     } else {
      //         // Submitted mode: Include all content
      //         consentContent = $('#consent-container').html();
      //     }

      //     // Create print window
      //     const printWindow = window.open('', '_blank');
      //     printWindow.document.write(`
      //         <html>
      //         <head>
      //             <title>Consent Form - ${concentId}</title>
      //             <style>
      //                 body {
      //                     font-family: 'Helvetica Neue', Arial, sans-serif;
      //                     margin: 0;
      //                     padding: 0;
      //                     color: #2d2d2d;
      //                     line-height: 1.6;
      //                     background-color: #f5f5f5;
      //                 }
      //                 .print-container {
      //                     max-width: 900px;
      //                     margin: 20px auto;
      //                     background: #ffffff;
      //                     padding: 30px;
      //                     border-radius: 10px;
      //                     box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      //                 }
      //                 .header {
      //                     text-align: center;
      //                     padding-bottom: 20px;
      //                     border-bottom: 3px solid #007bff;
      //                     margin-bottom: 30px;
      //                 }
      //                 .header h1 {
      //                     font-size: 28px;
      //                     color: #007bff;
      //                     margin: 0;
      //                     font-weight: 700;
      //                 }
      //                 .header p {
      //                     font-size: 14px;
      //                     color: #666;
      //                     margin: 5px 0 0;
      //                 }
      //                 .section-title {
      //                     font-size: 20px;
      //                     font-weight: 600;
      //                     color: #333;
      //                     margin: 20px 0 10px;
      //                     border-left: 4px solid #007bff;
      //                     padding-left: 10px;
      //                 }
      //                 .info-grid {
      //                     display: grid;
      //                     grid-template-columns: repeat(2, 1fr);
      //                     gap: 20px;
      //                     margin-bottom: 30px;
      //                 }
      //                 .info-grid p {
      //                     margin: 8px 0;
      //                     font-size: 14px;
      //                 }
      //                 .info-grid p strong {
      //                     display: inline-block;
      //                     width: 120px;
      //                     font-weight: 600;
      //                     color: #444;
      //                 }
      //                 .consent-multi-section, .consent-single-section {
      //                     margin-bottom: 25px;
      //                     padding: 15px;
      //                     background: #fafafa;
      //                     border-radius: 8px;
      //                     border: 1px solid #e8ecef;
      //                 }
      //                 .consent-header h2 {
      //                     font-size: 18px;
      //                     font-weight: 600;
      //                     color: #333;
      //                     margin: 0 0 10px;
      //                 }
      //                 .consent-description, .question-text {
      //                     font-size: 14px;
      //                     color: #555;
      //                     margin: 5px 0;
      //                 }
      //                 .consent-question-card {
      //                     padding: 15px;
      //                     margin: 10px 0;
      //                     background: #ffffff;
      //                     border: 1px solid #e0e0e0;
      //                     border-radius: 6px;
      //                     box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      //                 }
      //                 .options-group {
      //                     margin-top: 10px;
      //                     padding-left: 20px;
      //                 }
      //                 .form-option-container {
      //                     margin: 8px 0;
      //                     font-size: 14px;
      //                 }
      //                 .form-option input {
      //                     margin-right: 8px;
      //                 }
      //                 .text-response {
      //                     width: 100%;
      //                     border: 1px solid #ddd;
      //                     padding: 8px;
      //                     border-radius: 4px;
      //                     font-size: 14px;
      //                     background: #f9f9f9;
      //                 }
      //                 .option-description, .question-description {
      //                     margin-top: 10px;
      //                     font-size: 13px;
      //                     color: #666;
      //                 }
      //                 .terms-section {
      //                     margin-top: 30px;
      //                     padding: 15px;
      //                     background: #f8f9fa;
      //                     border-radius: 8px;
      //                     border: 1px solid #e8ecef;
      //                 }
      //                 .terms-section ol {
      //                     padding-left: 20px;
      //                     margin: 0;
      //                 }
      //                 .terms-section li {
      //                     font-size: 14px;
      //                     margin-bottom: 8px;
      //                     color: #444;
      //                 }
      //                 .signature-section {
      //                     margin-top: 30px;
      //                     text-align: center;
      //                     padding: 15px;
      //                     border-top: 2px solid #e0e0e0;
      //                 }
      //                 .signature-section img {
      //                     max-width: 250px;
      //                     height: auto;
      //                     border: 1px solid #ddd;
      //                     padding: 5px;
      //                     border-radius: 4px;
      //                 }
      //                 .footer {
      //                     text-align: center;
      //                     margin-top: 30px;
      //                     font-size: 12px;
      //                     color: #888;
      //                 }
      //                 @media print {
      //                     body {
      //                         background: #fff;
      //                     }
      //                     .print-container {
      //                         box-shadow: none;
      //                         margin: 0;
      //                         padding: 10px;
      //                     }
      //                     .header {
      //                         border-bottom: 2px solid #007bff;
      //                     }
      //                     .consent-question-card {
      //                         box-shadow: none;
      //                     }
      //                 }
      //             </style>
      //         </head>
      //         <body>
      //             <div class="print-container">
      //                 <div class="header">
      //                     <h1>Consent Form ${concentId}</h1>
      //                     <p>Generated on ${new Date().toLocaleDateString()} at ${new Date().toLocaleTimeString()}</p>
      //                 </div>
      //                 <div class="client-info">
      //                     <h3 class="section-title">Client Information</h3>
      //                     <div class="info-grid">
      //                         <p><strong>Client ID:</strong> ${clientId}</p>
      //                         <p><strong>Name:</strong> ${clientName}</p>
      //                         <p><strong>Gender:</strong> ${clientGender}</p>
      //                         <p><strong>Age:</strong> ${clientAge}</p>
      //                         <p><strong>Date of Birth:</strong> ${clientDob}</p>
      //                         <p><strong>Blood Type:</strong> ${clientBloodType}</p>
      //                         <p><strong>Email:</strong> ${clientEmail}</p>
      //                     </div>
      //                 </div>
      //                 <div class="consent-info">
      //                     <h3 class="section-title">Consent Information</h3>
      //                     <div class="info-grid">
      //                         <p><strong>Consent ID:</strong> ${concentId}</p>
      //                         <p><strong>Status:</strong> ${concentStatus}</p>
      //                         <p><strong>Mode:</strong> ${concentMode}</p>
      //                         <p><strong>Type:</strong> ${concentType}</p>
      //                     </div>
      //                 </div>
      //                 <div class="consent-sections">
      //                     <h3 class="section-title">Consent Details</h3>
      //                     ${consentContent}
      //                 </div>
      //                 <div class="terms-section">
      //                     <h3 class="section-title">Terms & Conditions</h3>
      //                     <ol>${termsList}</ol>
      //                 </div>
      //                 <div class="signature-section">
      //                     <h3 class="section-title">Client Signature</h3>
      //                     <img src="${clientSignature}" alt="Client Signature" />
      //                 </div>
      //                 <div class="footer">
      //                     <p>Powered by [Your Company Name] | Consent Form System</p>
      //                 </div>
      //             </div>

      //         </body>
      //         </html>
      //     `);
      //     printWindow.document.close();
      // }

function print_client() {
    // --- Static Sections (without Section 3) ---
    const staticSections = `
        <h1 style="text-align:center; color:#6f42c1;">Rue Wellness Center - Consent Form</h1>
        <hr>

        <h2>SECTION 1: WELCOME, SYSTEM UPDATE & CLIENT DECLARATION</h2>
        <p>Welcome to Rue Wellness Center — a space dedicated to your complete well-being. Our facility includes spa, salon, gym, fitness, and wellness services under one unified system.</p>
        <p>As part of our integration, all clients — including long-time members — are now required to complete this new, comprehensive consent form. This ensures:</p>
        <ul>
            <li>A shared medical screening across departments for your safety</li>
            <li>Clear understanding of service risks, rules, and responsibilities</li>
            <li>Transparent communication between service providers</li>
            <li>Legal protection for both clients and Rue Wellness Center staff</li>
        </ul>
        <p>This document applies to all future visits unless updated in writing. It covers all Rue services, including but not limited to: massage, facials, hair services, body treatments, Moroccan bath, Weyiba Tis, nail services, waxing, gym access, fitness classes, and steam/sauna use.</p>

        <h2>SECTION 2: PERSONAL INFORMATION</h2>
        <p>Full Name: _________________________________________</p>
        <p>Date of Birth: ____ / ____ / _______</p>
        <p>Phone Number: _____________________________________</p>
        <p>Email (optional): ___________________________________</p>
        <p>Emergency Contact Name: ____________________________</p>
        <p>Relationship to You: _________________________________</p>
        <p>Emergency Phone Number: ____________________________</p>

        <h2>SECTION 3: SYSTEM CONSENT QUESTIONS</h2>
    `;

    // --- SPA Questions Section ---
    let spaHtml = '';
    const consentContainer = document.getElementById('consent-container');
    if (consentContainer) {
        // Loop through each SPA section
        const sections = consentContainer.querySelectorAll('.consent-multi-section');
        sections.forEach((section, sIndex) => {
            const title = section.querySelector('.consent-title')?.innerText || `SPA Section ${sIndex + 1}`;
            spaHtml += `<h3>${title}</h3><ul>`;

            const questions = section.querySelectorAll('.consent-questions-grid .form-check');
            questions.forEach(q => {
                const label = q.querySelector('label')?.innerText || '';
                let answer = '';
                const input = q.querySelector('input, textarea, select');

                if (input) {
                    if (input.type === 'checkbox') {
                        answer = input.checked ? 'Yes' : 'No';
                    } else if (input.type === 'radio') {
                        answer = input.checked ? 'Yes' : '';
                    } else {
                        answer = input.value || 'N/A';
                    }
                }

                spaHtml += `<li><strong>${label}</strong>: ${answer}</li>`;
            });

            spaHtml += `</ul>`;
        });
    }

    // --- Remaining static sections (Section 4 to 11) ---
    const remainingSections = `
        <h2>SECTION 4: COMMUNICATION, FEEDBACK & EMERGENCY PROTOCOLS</h2>
        <p>At Rue Wellness Center, we encourage open and honest communication between clients and providers. Please let us know immediately if:</p>
        <ul>
            <li>You are uncomfortable at any point during your service</li>
            <li>You experience unexpected pain, anxiety, dizziness, or a reaction</li>
            <li>You need to pause, stop, or modify the treatment for any reason</li>
        </ul>
        <p>We are here to serve you professionally and respectfully. If you are dissatisfied or wish to provide feedback, please:</p>
        <ul>
            <li>Speak directly to the provider or supervisor on duty</li>
            <li>Fill out a client feedback form or email us at feedback@ruewellness.com</li>
            <li>For urgent issues, contact reception immediately so we can assist</li>
        </ul>
        <p>In the case of any emergency or health concern during your session, our team is trained in basic first aid and will notify your emergency contact if necessary.</p>

        <h2>SECTION 5: RISKS, SIDE EFFECTS & LIMITATIONS</h2>
        <p>While Rue Wellness Center takes every professional precaution, all wellness and beauty services carry potential risks. By proceeding with any treatment, you acknowledge that:</p>
        <ul>
            <li>Temporary redness, swelling, soreness, breakouts, fatigue, and skin sensitivity are common after massage, facial, exfoliation, waxing, or heat-based services.</li>
            <li>Muscle aches or soreness may occur 1–2 days post-treatment, especially after deep tissue work or workouts.</li>
            <li>Allergic reactions to products (even natural ones) are possible, and you must notify us of known allergies in advance.</li>
            <li>Some treatments may trigger emotional responses, like tears, or mood changes, which are normal but should be communicated to your therapist if intense.</li>
            <li>You may feel dizzy, sleepy, or light-headed after certain services. Please stand up slowly, rest if needed, and inform staff immediately if symptoms worsen.</li>
            <li>Delayed skin irritation or breakouts may occur even after initial improvement, especially in sensitive individuals.</li>
            <li>Treatments involving steam, heat, or vigorous pressure (e.g., sauna, Moroccan bath, Weyiba, exfoliation, massage) are not recommended for clients with certain conditions such as hypertension, asthma, epilepsy, or heart issues.</li>
            <li>Spa treatments are not a substitute for medical care. You are responsible for consulting your physician for medical advice, including whether services are appropriate for your condition.</li>
        </ul>
        <p style="color:red; font-weight:bold;">⚠️ If you fail to disclose relevant health information, Rue Wellness Center will not be held liable for complications that arise during or after your session.</p>

        <!-- Sections 6-11 remain as before, you can copy them similarly -->
    `;

    // --- Open print window ---
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    printWindow.document.write(`
        <html>
            <head>
                <title>Consent Form - Rue Wellness Center</title>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; padding: 20px; }
                    h1 { color: #6f42c1; text-align: center; }
                    h2, h3 { color: #6f42c1; margin-top: 30px; }
                    ul { margin-left: 20px; }
                    p { margin: 5px 0; }
                    .warning { color: red; font-weight: bold; }
                </style>
            </head>
            <body>
                ${staticSections}
                ${spaHtml}
                ${remainingSections}
            </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

                      // function generatePDF() {

                      //     const element = document.getElementById('print-container');
                      //     const opt = {
                      //         margin: [10, 10, 10, 10],
                      //         filename: 'Consent_Form_${concentId}.pdf',
                      //         image: { type: 'jpeg', quality: 0.98 },
                      //         html2canvas: { scale: 2 },
                      //         jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                      //     };
                      //     html2pdf().set(opt).from(element).save();
                      // }


        function edit_client() {

             $('#info_add_client').show();
            isedit = 1;
            const clientId = $('#clientIdInput').val();
            $('#client_id').val(clientId); // Set the client ID in the hidden input
            $('#clientInfoModal').modal('hide');
            $('#submit_client').text('Update');
            $('#add_clien_modal_title').text('Edit Client');


            if (clientId) {
                $.ajax({
                    url: `/spa_client_show/${clientId}`,
                    method: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const client = response.data; // Since DataTables returns an array
                        console.log('Fetched client data:', client); // Debug log
                        const $form = $('#frm_client'); // Replace with #clientForm if needed

                        // Reset form and clear validation errors
                        if ($form.length) {
                            $form[0].reset(); // Native reset
                            clearValidationErrors($form); // Clear validation errors
                        } else {
                            console.error('Form with ID #frm_client not found');
                        }

                        // Clear text inputs, textareas, and file input text fields
                        $form.find('input[type="text"], input[type="email"], input[type="date"], input[type="tel"], input[type="number"], textarea').val('');
                        $form.find('input[type="file"]').val('');
                        $form.find('#profile_photo_text').val('No file chosen');
                        $form.find('#id_doc_text').val('No file chosen');
                        $form.find('#existing_profile_photo').val('');
                        $form.find('#existing_identification_document').val('');

                        // Parse full_name into title, first_name, middle_name, and last_name
                        let title = '';
                        let first_name = client.first_nam || '';
                        let middle_name = client.middle_name || '';
                        let last_name = client.last_name || '';



                        // Populate the modal form fields

                        // Format DateOfJoining to YYYY-MM-DD
                        let formattedDateOfJoining = '';
                        if (client.registration_date) {
                            const date = new Date(client.registration_date);
                            if (!isNaN(date.getTime())) {
                                formattedDateOfJoining = date.toISOString().split('T')[0]; // Converts to YYYY-MM-DD
                            } else {
                                console.warn('Invalid DateOfJoining format:', client.registration_date);
                            }
                        }

                        // Display status and client info
                        $('#client_id_add').html(`<span class="text-secondayr">${client.MemberId}</span>`);
                        $('#client_status_add').html(`<span class="text-success">${client.Status}</span>`);

                        // Basic Information
                        $('#title').val(title || client.title || '').trigger('change');
                        $('#first_name').val(first_name || client.first_name || '');
                        $('#middle_name').val(middle_name || client.middle_name || '');
                        $('#last_name').val(last_name || client.last_name || '');
                        $('#gender').val(client.Gender || '').trigger('change');
                        $('#dob').val(client.DOB || '');
                        $('#age').val(client.age || '');
                        $('#blood_type').val(client.HealthStatus || '').trigger('change');
                        $('#nationality').val(client.Nationality || '').trigger('change');
                        $('#tin').val(client.TinNumber || '');
                        $('#registration_date').val(formattedDateOfJoining || '');
                        $('#status').val(client.Status || '').trigger('change');
                        $('#statusdisplay').val(client.Status || '').trigger('change');

                        // Address Information
                        $('#secondary_phone').val(formatPhone(client.phone));
                        $('#primary_phone').val(formatPhone(client.Mobile));


                        // alert(client.Mobile);

                        $('#email').val(client.Email || '');
                        // Set country first
                        $('#country').val(client.Country || '').trigger('change');
                            $('#region_city').val(client.cities_id || '').trigger('change');

                      // setTimeout(function () {
                      //       $('#region_city').val(client.cities_id || '').trigger('change');
                      //       setTimeout(function () {
                      //           $('#zone_subcity').val(client.subcities_id || '').trigger('change');
                      //       }, 300);

                      //   }, 300);
                            $.ajax({
                                type: "GET",
                                url: "{{ url('get-subcities') }}/" + client.cities_id,
                                success: function(response) {
                                    const cities = response.data;
                                    let opts = '<option value="" selected> - Select</option>';
                                    cities.map(function(city) {
                                        opts += `<option value="${city.id}">${city.subcity_name}</option>`;
                                    });
                                    $('#zone_subcity').html(opts);
                                    $('#zone_subcity').val(client.subcities_id || '').trigger('change');

                                }
                            });


                        $('#kebele').val(client.Woreda || '');
                        $('#house_number').val(client.ResidanceId || '');
                        $('#street_address').val(client.street_address || '');
                        $('#statusdisplay').text(client.Status || '');
                        // Other Information
                        $('#occupation').val(client.occupation || '').trigger('change');
                        $('#marital_status').val(client.marital_status || '').trigger('change');
                        $('#religion').val(client.religion || '').trigger('change');

                        // Medical Information
                        $('#medical_info').val(client.Memo || '');

                        // Emergency Contact Information
                        $('#emergency_name').val(client.EmergencyName || '');
                        $('#emergency_phone').val(client.EmergencyMobile || '');
                        $('#emergency_street_address').val(client.EmergencyLocation || '');

                        // Handle Profile Photo Preview
                        if (client.Picture) {
                            $('#profile_photo_preview').attr('src', client.Picture);
                            $('#profile_photo_text').val(client.Picture.split('/').pop());
                            $('#existing_profile_photo').val(client.Picture); // Store existing path
                        } else {

                            $('#profile_photo_preview').attr('src', '/image/spa_placeholder_photo.png');
                            $('#profile_photo_text').val('No file chosen');
                            $('#existing_profile_photo').val('');
                        }

                        // Handle Identification Document Preview
                        if (client.IdentificationId) {
                            $('#id_doc_preview').attr('src', client.IdentificationId);
                            $('#id_doc_text').val(client.IdentificationId.split('/').pop());
                            $('#existing_identification_document').val("client.IdentificationId");
                        } else {

                            $('#id_doc_preview').attr('src', '/image/identificaon_documnet_placeholder.png');
                            $('#id_doc_text').val('No file chosen');
                            $('#existing_identification_document').val('');
                        }

                        // Handle Employee Checkbox and User Selection
                        $('#isEmployee').prop('checked', client.is_employee || false);
                        $('#users').val(client.user_id || '').trigger('change');
                        $('#users').prop('disabled', !client.is_employee);
                            $('#clientaddmoal').modal('show');
                            $('#zone_subcity').val(client.subcities_id || '').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching client data:', error);
                        alert('Failed to load client information. Please try again.');
                    }
                });
            } else {
                alert('Client ID not found.');
            }
        }
        $('#serviceModal_clinet_info').on('show.bs.modal', function () {
          $(this).addClass('show'); // Add the 'show' class to trigger the animation
        });

        $('#serviceModal_clinet_info').on('hidden.bs.modal', function () {
          $(this).removeClass('show'); // Clean up after closing
        });

        function info_recreation_services(recreationId) {

            // Reset modal content
            $('#info_module_name, #info_client_name, #info_status, #info_start_date, #info_registration_date, #info_remark, #info_icon').text('');

            // Clear minilog
            $('#service_minilog').empty();

            // Fetch recreation info from backend
            $.ajax({
                url: `/info_recreation/${recreationId}`,
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    const recreation = response.recreation;
                    const actions = response.actions || [];

                    if (!recreation) {
                        toastr.error('Failed to fetch recreation info.');
                        return;
                    }

                    // Populate minilog with actions
                    setminilog(actions, '#service_minilog');

                    // Populate modal fields
                    $('#info_icon').text(recreation.icon);
                    $('#recreation_status_info').html(`
                        <span class="${recreation.StatusName === 'Active' ? 'text-success' : 'text-danger'}">
                            ${recreation.StatusName}
                        </span>
                    `);
                     $('#recreation_id_info').val(recreation.recreation_id);
                     $('#recreation_client_id_info').val(recreation.client_id);
                    $('#info_module_name').text(recreation.module_name);
                    $('#info_client_name').text(recreation.full_name);
                    $('#title_recreation').text(recreation.module_name);

                    $('#info_status').text(recreation.StatusName);
                    $('#info_start_date').text(recreation.start_date || 'N/A');
                    $('#info_registration_date').text(recreation.registration_date || 'N/A');
                    $('#info_remark').text(recreation.remark || 'No remark');

                    // Icon (assuming HTML/SVG returned from DB)
                    if(recreation.icon){
                        $('#info_icon').html(recreation.icon);
                    } else {
                        $('#info_icon').text('No icon available');
                    }

                    // Show modal
                    $('#serviceModal_clinet_info').modal('show');
                },
                error: function(xhr) {
                    toastr.error('Unable to load recreation info.');
                    console.error(xhr);
                }
            });
        }

        function edit_recreation(){
            $('#serviceModal_clinet_info').modal('hide');
            const recreationId = $('#recreation_id_info').val();
            const clientId = $('#recreation_client_id_info').val();

            if(recreationId && clientId){
                // Reset form and validation
                const $form = $('#service_form');
                if ($form.length) {
                    $form[0].reset(); // Native reset
                    clearValidationErrors($form); // Clear validation errors
                } else {
                    console.error('Form with ID #service_form not found');
                }


                $('#isedit_service').val(1);
                $('#service_id').val(recreationId);
                $('#client_id_service').val(clientId);

                         $('#serviceModalLabel').text('Edit Wellness');

                               $('#saveServiceBtn').text('Update');
                // Fetch recreation details
                $.ajax({
                    url: `/info_recreation_edit/${recreationId}/${clientId}`,
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {

                        const recreation = response.recreation;
                        if (!recreation) {
                            toastr.error('Failed to fetch recreation details.');
                            return;
                        }
                        $('#recreation_note').val("");
                        $('#serviceStatus').val("Active").trigger('change');
                        $('#serviceSelect').prop('selectedIndex', 0).trigger('change'); // trigger change if using Select2

                        // Populate form fields
                        $('#serviceSelect').val(recreation.module_id).trigger('change');

                        $('#serviceDate').val(recreation.start_date || '');
                        $('#edit_client_id_service').val(recreation.recreation_id || '');
                        $('#recreation_note').val(recreation.remark || '');
                        $('#serviceStatus').val(recreation.StatusName).trigger('change');

                        // Show modal
                        $('#serviceModal').modal('show');

                    },
                    error: function(xhr) {
                        toastr.error('Unable to load recreation details.');
                        console.error(xhr);
                    }
                });
            } else {
                toastr.error('Wellness or Client ID missing.');
            }
        }


        function openServiceModal() {

          var id_client = $('#clientIdInput').val();
          $('#client_id_service').val(id_client);
             $('#service_form')[0].reset();
            $('#recreation_note').val("");
             $('#serviceStatus').val("Active").trigger('change');
             $('#serviceSelect').prop('selectedIndex', 0).trigger('change'); // trigger change if using Select2

              $('#serviceModalLabel').text('Add Wellness');
                $('#saveServiceBtn').text('Save');
            $('#edit_client_id_service').val(null);
          // document.getElementById('serviceModal');
                     $('#serviceModal').modal('show');
        }

        function closeServiceModal() {
          document.getElementById('serviceModal').classList.remove('active');
        }
        function serviceModal_clinet_infoHeaderModal() {

          document.getElementById('serviceModal_clinet_info').classList.remove('active');
        }
          // Form submission with jQuery AJAX

          function removeImage(previewId, inputId, textId, defaultSrc) {
              const input = document.getElementById(inputId);
              const preview = document.getElementById(previewId);
              const text = document.getElementById(textId);

              if (input) input.value = "";
              if (preview) preview.src = defaultSrc;
              if (text) text.value = "";
          }

          document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
          });

// Show/hide description textareas
// $(document).on('change', '.option-trigger', function() {
//     const targetId = $(this).data('target');
//     $(`#${targetId}`).toggle($(this).is(':checked'));
// });

// Clear error messages on input/change
$(document).on('change input', '.option-trigger, .text-response', function() {
    $(this).closest('.consent-question-card').find('.error-message').text('').hide();
});

function slugify(str) {
  return String(str).toLowerCase()
    .trim()
    .replace(/\s+/g, '_')
    .replace(/[^\w\-]+/g, '')
    .replace(/\_\_+/g, '_');
}

/* ---------- Live clearing for fields ---------- */
$(document).on('change input', '#consent-form input, #consent-form textarea, #consent-form select', function () {
  const $el = $(this);
  // clear nearest error message
  const $card = $el.closest('.consent-question-card, .form-check, #representativeNameDiv');
  $card.find('.error-message').first().text('').hide();
});

/* Representative show/hide and live clearing */
$(document).on('change', '#representativeCheck', function () {
  const $repDiv = $('#representativeNameDiv');
  if (this.checked) {
    $repDiv.show();
    $('#representativeName').prop('disabled', false ).focus();
  } else {
    $repDiv.hide();
    $('#representativeName').prop('disabled', true).val('');
    $repDiv.find('.error-message').text('').hide();
  }
});

// /* Show/hide option description areas based on data-target */
// $(document).on('change', '.option-trigger', function () {
//   const target = $(this).data('target');
//   if (target) {
//     const $target = $('#' + target);
//     if ($(this).is(':checkbox') || $(this).is(':radio')) {
//       // For radios: hide sibling descriptions and show selected
//       if ($(this).is(':radio')) {
//         // hide all siblings' descriptions in the same question
//         $(this).closest('.options-group').find('.option-description').hide().find('textarea').prop('disabled', true);
//       }
//       if ($(this).is(':checked')) {
//         $target.show().find('textarea').prop('disabled', false).focus();
//       } else {
//         $target.hide().find('textarea').prop('disabled', true).val('');
//       }
//     }
//   }
// });
/* Show/hide option description areas based on data-target */
// $(document).on('change', '.option-trigger', function () {
//   const $this = $(this);
//   const target = $this.data('target');
//   const isNone = $this.data('required') === 'none'; // true if 'none'
//   alert(isNone);
//   if (!target) return;
//   const $target = $('#' + target);

//   // For radio: hide all sibling textareas first
//   if ($this.is(':radio')) {
//     $this
//       .closest('.options-group')
//       .find('.option-description')
//       .hide()
//       .find('textarea')
//       .prop('disabled', true)
//       .val('');
//   }

//   // If this option is checked
//   if ($this.is(':checked')) {
//     if (isNone) {
//       // If 'none' → ensure the textarea stays hidden & disabled
//       $target.hide().find('textarea').prop('disabled', false).val('');
//     } else {
//       // Show and enable textarea
//       $target.show().find('textarea').prop('disabled', true).focus();
//     }
//   }
// });




// function validateRequiredQuestions() {
//     let isValid = true;

//     // --- 1) Spa consent ---
//     const $consent = $('#spaConsentCheck');
//     if ($consent.length && !$consent.is(':checked')) {
//         const $consentErr = $consent.closest('.form-check').find('.error-message').first();
//         $consentErr.html("<strong>You must agree to the spa's terms and conditions.</strong>").show();
//         isValid = false;
//     }

//     // --- 2) Question blocks ---
//     $('.consent-question-card, .consent-single-section').each(function () {
//         const $block = $(this);
//         const isRequired = ['required', 'true', '1'].includes(($block.data('required') || '').toString().toLowerCase());
//         if (!isRequired) return;

//         let answered = false;

//         // --- 2a) Text/textarea fields ---
//         $block.find('textarea, input[type="text"]').filter(':visible').each(function () {
//             const $this = $(this);
//             const $err = $this.next('.error-message');
//             if ($this.val().trim() === '') {
//                 if ($err.length) {
//                     $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
//                 } else {
//                     $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
//                 }
//                 isValid = false;
//                 answered = false;
//             } else {
//                 if ($err.length) $err.text('').hide();
//                 answered = true;
//             }
//         });

//         // --- 2b) Checkbox/Radio with optional description ---
//         $block.find('.form-option-container').each(function () {
//             const $container = $(this);
//             const $input = $container.find('input[type="checkbox"], input[type="radio"]');
//             const $desc = $container.find('textarea');

//             const isChecked = $input.is(':checked');
//             const optionRequired = $input.data('required') === 'required';

//             if (optionRequired && !isChecked) {
//                 answered = false;
//                 isValid = false;
//             }

//             if (isChecked && $desc.length) {
//                 const $err = $desc.next('.error-message');
//                 if ($desc.val().trim() === '') {
//                     if ($err.length) {
//                         $err.html('<strong>Please provide a description for your selection.</strong>').show();
//                     } else {
//                         $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for your selection.</strong></div>');
//                     }
//                     answered = false;
//                     isValid = false;
//                 } else {
//                     if ($err.length) $err.text('').hide();
//                     answered = true;
//                 }
//             }
//         });

//         // --- 2c) Block-level error if nothing answered ---
//         if (!answered) {
//             const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
//             if ($blockErr.length) $blockErr.html('<strong>This question is required.</strong>').show();
//             else $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
//         } else {
//             const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
//             if ($blockErr.length) $blockErr.text('').hide();
//         }
//     });

//     // --- 3) Representative name ---
//     const $repCheck = $('#representativeCheck');
//     if ($repCheck.length && $repCheck.is(':checked')) {
//         const $repName = $('#representativeNameInput');
//         const $repErr = $repName.next('.error-message');
//         if (!$repName.val() || !$repName.val().trim()) {
//             if ($repErr.length) $repErr.html("<strong>Please enter the representative's full name.</strong>").show();
//             else $repName.after('<div class="error-message text-danger small"><strong>Please enter the representative\'s full name.</strong></div>');
//             isValid = false;
//         } else if ($repErr.length) $repErr.text('').hide();
//     }

//     // --- 4) Signature ---
//     const isManual = $('#representativeCheck_manual').is(':checked');
//     if (!isManual) {
//         const canvas = document.getElementById('signatureCanvas');
//         const $sigDiv = $('.signature_div');
//         const $sigErr = $sigDiv.find('.error-message').first();

//         if (!canvas || typeof isSignatureDrawn === 'undefined' || !isSignatureDrawn) {
//             if ($sigErr.length) $sigErr.html('<strong>Please provide your signature.</strong>').show();
//             else $sigDiv.append('<div class="error-message text-danger small"><strong>Please provide your signature.</strong></div>');
//             isValid = false;
//         } else if ($sigErr.length) $sigErr.text('').hide();
//     }

//     return isValid;
// }
function validateRequiredQuestions() {
    let isValid = true;

    // --- 1) Spa consent ---
    const $consent = $('#spaConsentCheck');
    if ($consent.length && !$consent.is(':checked')) {
        const $consentErr = $consent.closest('.form-check').find('.error-message').first();
        $consentErr.html("<strong>You must agree to the spa's terms and conditions.</strong>").show();
        isValid = false;
    }

    // --- 2) Question blocks ---
    // $('.consent-question-card, .consent-single-section').each(function () {
    //     const $block = $(this);
    //     const isRequired = ['required', 'true', '1'].includes(($block.data('required') || '').toString().toLowerCase());
    //     if (!isRequired) return;

    //     let answered = false;
    //     let hasSelection = false;
    //     let missingRequired = false;

    //     // --- 2a) Text/textarea fields ---
    //     $block.find('textarea, input[type="text"]').filter(':visible').each(function () {
    //         const $this = $(this);
    //         const $err = $this.next('.error-message');
    //         if ($this.val().trim() === '') {
    //             if ($err.length) {
    //                 $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
    //             } else {
    //                 $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
    //             }
    //             isValid = false;
    //             answered = false;
    //         } else {
    //             if ($err.length) $err.text('').hide();
    //             answered = true;
    //         }
    //     });

    //     // --- 2b) Checkbox/Radio with optional description ---
    //     $block.find('.form-option-container').each(function () {
    //         const $container = $(this);
    //         const $input = $container.find('input[type="checkbox"], input[type="radio"]');
    //         const $desc = $container.find('textarea');

    //         const isChecked = $input.is(':checked');
    //         const optionRequired = $input.data('required') === 'required';

    //         if (optionRequired && !isChecked) {
    //             missingRequired = true;
    //             isValid = false;
    //         }

    //         if (isChecked) {
    //             hasSelection = true;
    //             if ($desc.length) {
    //                 const $err = $desc.next('.error-message');
    //                 if ($desc.val().trim() === '') {
    //                     if ($err.length) {
    //                         $err.html('<strong>Please provide a description for your selection.</strong>').show();
    //                     } else {
    //                         $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for your selection.</strong></div>');
    //                     }
    //                     isValid = false;
    //                 } else {
    //                     if ($err.length) $err.text('').hide();
    //                 }
    //             }
    //         }
    //     });

    //     // Set answered based on selection and required options
    //     if (hasSelection && !missingRequired) {
    //         answered = true;
    //     }

    //     // --- 2c) Block-level error if nothing answered ---
    //     if (!answered) {
    //         const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    //         if ($blockErr.length) $blockErr.html('<strong>This question is required.</strong>').show();
    //         else $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
    //     } else {
    //         const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    //         if ($blockErr.length) $blockErr.text('').hide();
    //     }
    // });



$('.consent-question-card, .consent-single-section').each(function () {
    const $block = $(this);
    const isRequired = ['required', 'true', '1'].includes(
        ($block.data('required') || '').toString().toLowerCase()
    );

    let answered = false;
    let hasSelection = false;

    // --- 1) Text/textarea fields directly in the block ---
    $block.find('textarea:not(.option-description textarea), input[type="text"]:not(.option-description textarea)')
        .filter(':visible')
        .each(function () {
            const $this = $(this);
            const $err = $this.next('.error-message');

            if ($this.val().trim() === '') {
                if ($err.length) {
                    $err.html(`<strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong>`).show();
                } else {
                    $this.after(`<div class="error-message text-danger small"><strong>Please fill out this ${$this.is('textarea') ? 'description' : 'text field'}.</strong></div>`);
                }
                isValid = false;
            } else {
                if ($err.length) $err.text('').hide();
                answered = true;
            }
        });

    // --- 2) Checkbox / Radio Options ---
    $block.find('.form-option-container').each(function () {
        const $container = $(this);
        const $input = $container.find('input[type="checkbox"], input[type="radio"]');
        const $desc = $container.find('textarea');
        const isChecked = $input.is(':checked');

        if (isChecked) {
            hasSelection = true;

            // --- Only validate description for required options ---
            if ($input.data('required') === 'required') {
                if ($desc.length) {
                    const $err = $desc.next('.error-message');
                    if ($desc.val().trim() === '') {
                        if ($err.length) {
                            $err.html('<strong>Please provide a description for this selection.</strong>').show();
                        } else {
                            $desc.after('<div class="error-message text-danger small"><strong>Please provide a description for this selection.</strong></div>');
                        }
                        isValid = false;
                    } else {
                        if ($err.length) $err.text('').hide();
                    }
                }
            }
        } else {
            // Hide any leftover description error if unchecked
            if ($desc.length) {
                const $err = $desc.next('.error-message');
                if ($err.length) $err.text('').hide();
            }
        }
    });

    // --- 3) Determine if the block is answered ---
    if (hasSelection) answered = true;

    // --- 4) Block-level error handling ---
    const $blockErr = $block.find('> .error-message, .question-content > .error-message').first();
    if (!answered && isRequired) {
        if ($blockErr.length) {
            $blockErr.html('<strong>This question is required.</strong>').show();
        } else {
            $block.append('<div class="error-message text-danger"><strong>This question is required.</strong></div>');
        }
        isValid = false;
    } else {
        if ($blockErr.length) $blockErr.text('').hide();
    }
});






      // --- 3) Representative name ---
        const $repCheck = $('#representativeCheck');
      if ($repCheck.length && $repCheck.is(':checked')) {
          const $repName = $('#representativeName');
          const $repErr = $('#representativeName_error'); // target by ID

          if (!$repName.val() || !$repName.val().trim()) {
              $repErr.html("<strong>Please enter the representative's full name.</strong>").show();
              isValid = false;
          } else {
              $repErr.text('').hide();
          }
      }



    // --- 4) Signature ---
    const isManual = $('#representativeCheck_manual').is(':checked');
    const hasConsented = $('#spaConsentCheck').is(':checked');
    const signatureActive = hasConsented && !isManual;
    if (signatureActive) {
        const canvas = document.getElementById('signatureCanvas');
        const $sigDiv = $('.signature_div');
        const $sigErr = $sigDiv.find('.error-message').first();

        if (!canvas || typeof isSignatureDrawn === 'undefined' || !isSignatureDrawn) {
            if ($sigErr.length) $sigErr.html('<strong>Please provide your signature.</strong>').show();
            else $sigDiv.append('<div class="error-message text-danger small"><strong>Please provide your signature.</strong></div>');
            isValid = false;
        } else if ($sigErr.length) $sigErr.text('').hide();
    }

    return isValid;
}



// Call toggle function on manual checkbox change and on terms consent change
$(document).on('change', '#representativeCheck_manual', toggleSignaturePad);
$(document).on('change', '#spaConsentCheck', toggleSignaturePad);

function toggleSignaturePad() {

    const isManual = $('#representativeCheck_manual').is(':checked');
    const hasConsented = $('#spaConsentCheck').is(':checked');
    const val_edit = parseInt($('#isedit').val() || 0);
    const $signatureWrapper = $('.signature_div');
    const $canvas = $('#signatureCanvas');
    const $clearBtn = $('#clearBtn');

    if (val_edit === 0) {
        // readonly mode: respect consent + manual preference
        const active = hasConsented && !isManual;
        if (active) {
            $signatureWrapper.css({ 'filter': 'none', 'pointer-events': 'auto', 'opacity': 1, 'position': 'relative' });
            $canvas.css('pointer-events', 'auto');
            $clearBtn.show();
            if ($('#manualInfo').length) $('#manualInfo').hide();
        } else {
            $signatureWrapper.css({ 'filter': 'blur(2px) brightness(0.8)', 'pointer-events': 'none', 'opacity': 0.6 });
            $canvas.css('pointer-events', 'none');
            $clearBtn.hide();
            const msg = isManual ? 'Manually signed' : 'Signature inactive';
            if (!$('#manualInfo').length) { $signatureWrapper.append('<div id="manualInfo" class="text-center text-muted mt-2">' + msg + '</div>'); }
            $('#manualInfo').css({ 'pointer-events': 'none', 'position': 'absolute', 'top': '50%', 'left': '50%', 'transform': 'translate(-50%, -50%)' }).show();
        }
        return;
    }


    const active = hasConsented && !isManual;
    if (active) {
        // Active: enable drawing
        $signatureWrapper.css({ 'filter': 'none', 'pointer-events': 'auto', 'opacity': 1, 'position': 'relative' });
        $canvas.css('pointer-events', 'auto');
        $clearBtn.show();
        if ($('#manualInfo').length) $('#manualInfo').hide();
    } else {
        // Inactive: disable drawing
        $signatureWrapper.css({ 'filter': 'blur(2px) brightness(0.8)', 'pointer-events': 'none', 'opacity': 0.6 });
        $canvas.css('pointer-events', 'none');
        $clearBtn.hide();
        const msg = isManual ? 'Manually signed' : 'Signature inactive';
        // Clear canvas when disabling
        const canvasEl = $canvas[0];
        if (canvasEl) { const ctx = canvasEl.getContext('2d'); ctx.clearRect(0, 0, canvasEl.width, canvasEl.height); }
        if (typeof isSignatureDrawn !== 'undefined') isSignatureDrawn = false;
        if (!$('#manualInfo').length) { $signatureWrapper.append('<div id="manualInfo" class="text-center text-muted mt-2">' + msg + '</div>'); }
        $('#manualInfo').css({ 'pointer-events': 'none', 'position': 'absolute', 'top': '50%', 'left': '50%', 'transform': 'translate(-50%, -50%)' }).show();
    }
}









// Clear errors on user interaction for inputs, selects, textareas, option triggers
$(document).on('input change', 'input, select, textarea', function () {
    const $el = $(this);

    // --- Spa consent ---
    if ($el.is('#spaConsentCheck')) {
        $el.closest('.form-check').find('.error-message').first().text('').hide();
        return;
    }

    // --- Representative checkbox ---
    if ($el.is('#representativeCheck')) {
        $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
        $('#representativeNameInput').next('.error-message').text('').hide();
        return;
    }

    // --- Representative name input ---
    if ($el.is('#representativeNameInput')) {
        $el.next('.error-message').text('').hide();
        return;
    }

    // --- Regular question blocks ---
    const $block = $el.closest('.consent-question-card, .consent-single-section');
    if ($block.length) {
        $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
    }

    // --- Checkbox/Radio description textarea ---
    if ($el.is('textarea') && $el.closest('.option-description').length) {
        $el.next('.error-message').text('').hide();
    }
});





// // Clear errors on user interaction: changes/inputs on inputs, selects, textareas, option triggers
// $(document).on('input change', 'input, select, textarea', function () {
//     const $el = $(this);

//     // --- Spa consent ---
//     if ($el.is('#spaConsentCheck')) {
//         $el.closest('.form-check').find('.error-message').first().text('').hide();
//         return;
//     }

//     // --- Representative checkbox ---
//     if ($el.is('#representativeCheck')) {
//         $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
//         $('#representativeNameField, #representativeNameDiv').find('.error-message').text('').hide();
//         return;
//     }

//     // --- Representative name input ---
//     if ($el.is('#representativeNameInput')) {  // use the unique ID!
//         $('#representativeNameField, #representativeNameDiv').find('.error-message').text('').hide();
//         return;
//     }

//     // --- Regular question blocks ---
//     const $block = $el.closest('.consent-question-card, .consent-single-section');
//     if ($block.length) {
//         $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
//     }

//     // --- Checkbox/Radio description textarea ---
//     if ($el.is('textarea') && $el.closest('.option-description').length) {
//         const $err = $el.next('.error-message');
//         if ($err.length) $err.text('').hide();
//     }
// });


// // Bind change event
// $(document).on('input change', 'input, select, textarea', function () {
//     const $el = $(this);

//     // --- Spa consent ---
//     if ($el.is('#spaConsentCheck')) {
//         $el.closest('.form-check').find('.error-message').first().text('').hide();
//         return;
//     }

//     // --- Representative checkbox ---
//     if ($el.is('#representativeCheck')) {
//         $('#representativeNameField, #representativeNameDiv').toggle($el.is(':checked'));
//         $('#representativeNameInput').next('.error-message').text('').hide();
//         return;
//     }

//     // --- Representative name input ---
//     if ($el.is('#representativeNameInput')) {
//         $el.next('.error-message').text('').hide();
//         return;
//     }

//     // --- Question blocks ---
//     const $block = $el.closest('.consent-question-card, .consent-single-section');
//     if ($block.length) {
//         $block.find('> .error-message, .question-content > .error-message').first().text('').hide();
//     }

//     // --- Option description textareas ---
//     if ($el.is('textarea') && $el.closest('.option-description').length) {
//         $el.next('.error-message').text('').hide();
//     }
// });


/* ---------- AJAX submit ---------- */
$(document).on('submit', '#consent-form', function (e) {
  e.preventDefault();

  // client-side validation
  if (!validateRequiredQuestions()) {
    toastr.error("Please fill all required questions.");
    return;
  }

  const $submitBtn = $('#submit_conete');
  if ($submitBtn.prop('disabled')) return;
  $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

  // prepare formData - use FormData to keep arrays correctly
  const fd = new FormData(this);
  const representativeName = $('#representativeName').val() || '';
  fd.set('representativeName', representativeName);

  const representativeCheck_manual = $('#representativeCheck_manual').is(':checked') ? 1 : 0;
  fd.set('representativeCheck_manual', representativeCheck_manual);

  // add signature if canvas exists (if signature input exists already you can skip)
  const signatureCanvas = document.getElementById('signatureCanvas');
  if (signatureCanvas) {
    fd.set('signature', signatureCanvas.toDataURL('image/png'));
  }

  const isedit = parseInt($('#isedit').val() || '0', 10);
  const url = isedit === 1 ? '/consent_update' : '/consent_store';

  // send AJAX (jQuery)
  $.ajax({
    url: url,
    beforeSend: () => blockUI(cardSection, 'Saving Please Wait...'),
    complete: () => {
        unblockUI(cardSection);
          $submitBtn.prop('disabled', false).text(isedit === 1 ? 'Update Consent' : 'Submit Consent');
    },
    type: 'POST',
    data: fd,
    processData: false,
    contentType: false,
    dataType: 'json',
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    success: function (res) {
      if (res.success) {
        toastr.success(res.message || 'Saved');

        $('#consent-form')[0].reset();
        $('#representativeNameDiv').hide();
        $('.option-description textarea').prop('disabled', true).val('');
        // hide errors
        $('.error-message').text('').hide();

        $('#submit_conete').text('Submit');

        // reload table if you have one
        if ($.fn.DataTable && $('#concent_info').length) {
          $('#concent_info').DataTable().ajax.reload(null, false);
        }
        // $('#isedit').val(0);
          //
          if(isedit ===1){

             $('#isedit').val(0);
             concent_info(id_concent_info,mode_concent_info,catagory_concent_info,service_concent_info,service_type_concent_info,concent_id_concent_info,enchoded_by_concent_info,type_concent_info,status_concent_info)
            // edit_concet();
            // $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton').hide();


          }
          else
          {
             $('#isedit').val(0);
             $('#concet_form_modal').modal('hide');
          }
      } else {
        // server reported logical failure - show message(s)
        if (res.errors) {
          handleServerValidationErrors(res.errors);
        } else {
          toastr.error(res.message || 'Failed saving');
        }
      }
    },
    error: function (xhr) {
      if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
        handleServerValidationErrors(xhr.responseJSON.errors);
      } else {
        toastr.error(xhr.responseJSON?.message || 'An unexpected error occurred.');
      }
    }

  });
});

/* ---------- map server errors to UI ---------- */
function handleServerValidationErrors(errors) {
  // errors is an object: { fieldName: [msg1, msg2] } OR { fieldName: 'msg' }
  Object.keys(errors).forEach(function (field) {
    const msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];

    // Try to map direct input name
    const $input = $(`[name="${field}"]`);
    if ($input.length) {
      // show error near input's card
      const $card = $input.closest('.consent-question-card, .form-check, #representativeNameDiv');
      $card.find('.error-message').first().text(msg).show();
      return;
    }

    // Fallback: try to find by partial key (for dynamic names like details_* )
    const $possible = $(`[name^="${field}"], [name*="${field}"]`);
    if ($possible.length) {
      const $card = $possible.first().closest('.consent-question-card, .form-check, #representativeNameDiv');
      $card.find('.error-message').first().text(msg).show();
      return;
    }

    // Last fallback: toast it
    toastr.error(msg);
  });
}




  var id_concent_info,mode_concent_info,catagory_concent_info,service_concent_info,service_type_concent_info,concent_id_concent_info,enchoded_by_concent_info,type_concent_info,status_concent_info;


  // function concent_info(id,mode,catagory,service,service_type,concent_id,enchoded_by,type,status) {
  //      blockUI(cardSection, ' Please Wait Rendering Consent For Edit...');
  //         id_concent_info =id;
  //         mode_concent_info=mode;
  //         catagory_concent_info =catagory;
  //         service_concent_info =service;
  //         service_type_concent_info =service_type ;
  //         concent_id_concent_info = concent_id;
  //         enchoded_by_concent_info =enchoded_by;
  //         type_concent_info =type;
  //         status_concent_info =status ;
  //    isSigned = false; // reset
  //   const $table = $('#concent_info');
  //   const $rows = $table.find('tbody > tr');


  //       // Reset buttons visibility
  //   $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton,#submitedButton').hide();
  //   if (!status) status = '';

  //           // Step 1: Normalize status string
  //   let lowerStatus = status.toLowerCase().trim(); // lowercase + trim

  //   // Step 2: Remove all spaces and parentheses
  //   let normalizedStatus = lowerStatus.replace(/\s+/g, '').replace(/[()]/g, '');

  //   // Step 3: Hide all buttons first
  //   $('#spQuestVerifyButton, #backToDraftButton, #submitedButton, #voidButton, #undovoidButton, #edit_concet_btn').hide();

  //   // Step 4: Handle each type of status
  //   if (normalizedStatus === 'draft' || normalizedStatus === 'pending') {
  //       $('#spQuestVerifyButton').show();
  //       $('#voidButton').show();
  //       $('#edit_concet_btn').show();
  //   }
  //   else if (normalizedStatus === 'verified' || normalizedStatus === 'confirmed') {
  //       $('#backToDraftButton').show();
  //       $('#submitedButton').show();
  //       $('#voidButton').show();
  //       $('#edit_concet_btn').show();
  //   }
  //   else if (normalizedStatus === 'submitted') {
  //       $('#backToDraftButton').show();
  //       $('#voidButton').show();
  //       $('#edit_concet_btn').hide();
  //   }
  //   else if (normalizedStatus.startsWith('void')) {
  //       // This handles all void types like 'voidverified' or 'voiddraft'
  //       $('#backToDraftButton').show();
  //       $('#submitedButton').hide();
  //       $('#voidButton').hide();
  //       $('#edit_concet_btn').hide();
  //       $('#undovoidButton').show();

  //       // Optional: if you want different behavior for 'voiddraft' vs 'voidverified'
  //       if (normalizedStatus === 'voiddraft') {
  //           // specific rules for void draft
  //       } else if (normalizedStatus === 'voidverified') {
  //           // specific rules for void verified
  //       }
  //   }
  //   else {
  //       // fallback
  //       $('#edit_concet_btn').hide();
  //   }

  //   $('#isedit').val(0);
  //   $('#consent-container').html('');

  //   $('#consent_id').val(id);
  //   $('#header_info').hide();
  //     $('#headerconcete_info').show();

  //   document.getElementById('consent-container').style.display = 'block';
  //     $('#consent-container').removeClass('d-none');

  //   $('#print_div_concet').show();

  //   $('#catagory_input').val(catagory);
  //   $('#service_type_input').val(service);
  //   $('#service_id_input').val(service_type);
  //   $('#service_type_title').val(type);
  //   const client_Id = $('#clientIdInput').val();
  //   $.ajax({
  //     url: `/spa_client_show/${client_Id}`, // Laravel route
  //     method: 'GET',
  //     dataType: 'json',
  //     success: function (response) {
  //       // Assuming response.data contains the client data
  //       const client = response.data[0]; // Since DataTables returns an array



  //       // const gender = client.Gender || 'Other';
  //       const fallbackImage = gender || 'missing_image.png';






  //     },
  //     error: function (xhr, status, error) {
  //       console.error('Error fetching client data:', error);
  //       alert('Failed to load client information. Please try again.');
  //     }
  //   });

  //     $('#serviceModalLabel').text(`Add Consent`);
  //     $('#concent_code_status').show();
  //     $('#concet_id_info').show();
  //     $('#status_display_concent').show();
  //     const clientId = $('#clientIdInput').val();
  //     $('#client_id_concent').val(clientId);

  //     $('#id_concent').val(id);
  //     $('#mode_concent').val(mode || 'N/A');
  //     $('#type_concent').val(type || 'N/A');
  //     $('#sp_type_label').val(type || 'N/A');

  //     $('#serviceModalLabel').text(`Consent Information`);
  //     $('#concent_mode').text(mode || 'N/A');
  //     $('#sp_mode_label').text(mode || 'N/A');

  //     $('#concent_type_lbl').text(service_type || 'N/A');
  //     $('#sp_concent_type_lbl').text(service_type || 'N/A');
  //     $('#sp_ref_no_label').text(concent_id || 'N/A');
  //     $('#sp_encoded_by_label').text(enchoded_by || 'N/A');



  //     if(catagory === 0)
  //     {
  //       $('#cocnet_type_lbl').text("servoce");
  //     }
  //     else
  //     {
  //       $('#cocnet_type_lbl').text("Catagory");
  //     }
  //     document.getElementById('consent-container').style.display = 'block';

  //       $.ajax({
  //         url: '/consent-data',
  //         type: 'GET',
  //         success: function(html) {
  //           $('#consent-container').removeClass('d-none').html(html);
  //         },
  //         error: function() {
  //             $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
  //         }
  //     });
  //     // storeOriginalConsentContentOnce(); // Cache original Blade content

  //     $('#print_concent').show();

  //     $('#submit_conete').hide();
  //     $('#serviceModalLabel_concent').text("Concent Informaion");
  //       $('#headerconcete_info').hide();

  //     $('#concet_form_modal').modal('show');

  //     $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

  //     $.ajax({
  //         url: `/client_concent_form_info/${id}/${mode}/${catagory}/${service}`,
  //         type: 'GET',
  //         success: function(response) {
  //             // Update modal title with consent ID

  //             $('#concet_id_info').text(`#${response.consent_info.concent_id}`);

  //         const fallbackImageSignature = gender || 'no_signature.png';

  //         // Use actual client signature (under concet_signature) or fallback (under image)
  //         const signature = response.consent_info.signature
  //         ? `${response.consent_info.signature}`
  //         : `/image/${fallbackImageSignature}`;
  //           // alert(signature);
  //             // $('#client_concent_signature').attr('src',  response.consent_info.signature);
  //           let colorClass = '';
  //           switch (response.consent_info.status) {
  //             case 'Active': colorClass = 'bg-success'; break;
  //             case 'Pending': colorClass = 'bg-warning'; break;
  //             case 'Verified': colorClass = 'bg-primary'; break;
  //             case 'Submitted': colorClass = 'bg-success'; break;
  //             case 'Draft': colorClass = 'bg-secondary'; break;
  //             case 'Void(Pending)':
  //             case 'Void(Verified)':
  //             case 'Void(Draft)':
  //             case 'Void(Confirmed)': colorClass = 'bg-danger'; break;
  //             case 'Return': colorClass = 'bg-dark'; break;
  //             case 'Inactive': colorClass = 'bg-danger'; break;
  //             default: colorClass = 'bg-info'; break;
  //           }

  //           $('#status_display_concent').html(
  //             `<span class="badge ${colorClass}">${response.consent_info.status}</span>`
  //           );


  //             // Display status and client info
  //             $('#statusdisplay').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);
  //             $('#client_id_info').html(`<span class="badge badge-secondary">Client ID: ${clientId}</span>`);

  //             // Populate the form with the data
  //                       renderConsentForm(response.data, response.consent_info, response.terms);


  //               setminilog(response.actions, '#concent_add_client_minilog');
  //         },
  //         error: function(xhr) {
  //             Swal.fire('Error', 'Failed to load consent form data', 'error');
  //             $('#concet_form_modal').modal('hide');
  //         }
  //     });

  //             $('#spaConsentCheck').on('change', function () {
  //                 if ($(this).is(':checked')) {
  //                     $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
  //                 } else {
  //                     $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
  //                     $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
  //                     $('#representativeNameDiv').hide();
  //                     $('#representativeName').val('');
  //                 }
  //             });
  //       $('#signature_info').show();
  //       $('#information_header_concent_info').show();



  // }
  function concent_info(id, mode, catagory, service, service_type, concent_id, enchoded_by, type, status) {
    blockUI(cardSection, ' Please Wait Rendering Consent For Edit...');
    id_concent_info = id;
    mode_concent_info = mode;
    catagory_concent_info = catagory;
    service_concent_info = service;
    service_type_concent_info = service_type;
    concent_id_concent_info = concent_id;
    enchoded_by_concent_info = enchoded_by;
    type_concent_info = type;
    status_concent_info = status;
    isSigned = false; // reset
    const $table = $('#concent_info');
    const $rows = $table.find('tbody > tr');

    // Reset buttons visibility
    $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').hide();
    if (!status) status = '';

    // Step 1: Normalize status string
    let lowerStatus = status.toLowerCase().trim(); // lowercase + trim

    // Step 2: Remove all spaces and parentheses
    let normalizedStatus = lowerStatus.replace(/\s+/g, '').replace(/[()]/g, '');

    // Step 3: Hide all buttons first
    $('#spQuestVerifyButton, #backToDraftButton, #submitedButton, #voidButton, #undovoidButton, #edit_concet_btn').hide();

    // Step 4: Handle each type of status
    if (normalizedStatus === 'draft' || normalizedStatus === 'pending') {
        $('#spQuestVerifyButton').show();
        $('#voidButton').show();
        $('#edit_concet_btn').show();
    }
    else if (normalizedStatus === 'verified' || normalizedStatus === 'confirmed') {
        $('#backToDraftButton').show();
        $('#submitedButton').show();
        $('#voidButton').show();
        $('#edit_concet_btn').show();
    }
    else if (normalizedStatus === 'submitted') {
        $('#backToDraftButton').show();
        $('#voidButton').show();
        $('#edit_concet_btn').hide();
    }
    else if (normalizedStatus.startsWith('void')) {
        $('#backToDraftButton').show();
        $('#submitedButton').hide();
        $('#voidButton').hide();
        $('#edit_concet_btn').hide();
        $('#undovoidButton').show();
    } else {
        $('#edit_concet_btn').hide();
    }

    $('#isedit').val(0);
    $('#consent-container').html('');

    $('#consent_id').val(id);
    $('#header_info').hide();
    $('#headerconcete_info').show();

    document.getElementById('consent-container').style.display = 'block';
    $('#consent-container').removeClass('d-none');

    $('#print_div_concet').show();

    $('#catagory_input').val(catagory);
    $('#service_type_input').val(service);
    $('#service_id_input').val(service_type);
    $('#service_type_title').val(type);
    const client_Id = $('#clientIdInput').val();

    $.ajax({
        url: `/spa_client_show/${client_Id}`,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            const client = response.data[0];
            const fallbackImage = gender || 'missing_image.png';
        },
        error: function (xhr, status, error) {
            console.error('Error fetching client data:', error);
            alert('Failed to load client information. Please try again.');
        }
    });

    $('#serviceModalLabel').text(`Add Consent`);
    $('#concent_code_status').show();
    $('#concet_id_info').show();
    $('#status_display_concent').show();
    const clientId = $('#clientIdInput').val();
    $('#client_id_concent').val(clientId);

    $('#id_concent').val(id);
    $('#mode_concent').val(mode || 'N/A');
    $('#type_concent').val(type || 'N/A');
    $('#sp_type_label').val(type || 'N/A');

    $('#serviceModalLabel').text(`Consent Information`);
    $('#concent_mode').text(mode || 'N/A');
    $('#sp_mode_label').text(mode || 'N/A');
    $('#concent_type_lbl').text(service_type || 'N/A');
    $('#sp_concent_type_lbl').text(service_type || 'N/A');
    $('#sp_ref_no_label').text(concent_id || 'N/A');
    $('#sp_encoded_by_label').text(enchoded_by || 'N/A');

    if (catagory === 0) {
        $('#cocnet_type_lbl').text("servoce");
    } else {
        $('#cocnet_type_lbl').text("Catagory");
    }

    document.getElementById('consent-container').style.display = 'block';

    $.ajax({
        url: '/consent-data',
        type: 'GET',
        success: function (html) {
            $('#consent-container').removeClass('d-none').html(html);
        },
        error: function () {
            $('#consent-container').html('<p class="text-danger">Failed to load consent data.</p>');
        }
    });

    $('#print_concent').show();
    $('#submit_conete').hide();
    $('#serviceModalLabel_concent').text("Concent Informaion");
    $('#headerconcete_info').hide();
    $('#concet_form_modal').modal('show');

    $('#consent-container').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Loading consent form...</p></div>');

    $.ajax({
        url: `/client_concent_form_info/${id}/${mode}/${catagory}/${service}`,
        type: 'GET',
        success: function (response) {
            $('#concet_id_info').text(`#${response.consent_info.concent_id}`);

            const fallbackImageSignature = gender || 'no_signature.png';
            const signature = response.consent_info.signature
                ? `${response.consent_info.signature}`
                : `/image/${fallbackImageSignature}`;

            let colorClass = '';
            switch (response.consent_info.status) {
                case 'Active': colorClass = 'bg-success'; break;
                case 'Pending': colorClass = 'bg-warning'; break;
                case 'Verified': colorClass = 'bg-primary'; break;
                case 'Submitted': colorClass = 'bg-success'; break;
                case 'Draft': colorClass = 'bg-secondary'; break;
                case 'Void(Pending)':
                case 'Void(Verified)':
                case 'Void(Draft)':
                case 'Void(Confirmed)': colorClass = 'bg-danger'; break;
                case 'Return': colorClass = 'bg-dark'; break;
                case 'Inactive': colorClass = 'bg-danger'; break;
                default: colorClass = 'bg-info'; break;
            }

            $('#status_display_concent').html(
                `<span class="badge ${colorClass}">${response.consent_info.status}</span>`
            );

            $('#statusdisplay').html(`<span class="badge badge-info">${response.consent_info.status}</span>`);
            $('#client_id_info').html(`<span class="badge badge-secondary">Client ID: ${clientId}</span>`);

            // ✅ Render the consent form
            renderConsentForm(response.data, response.consent_info, response.terms);

            // ✅ Fix: Re-run marking logic after content is rendered
            setTimeout(() => {
                // Re-trigger change events for checked options
                document.querySelectorAll('.option-trigger:checked').forEach(el => {
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                });

                // Reinit select2 if exists
                if ($.fn.select2) {
                    $('.select2').select2();
                }
            }, 200);

            setminilog(response.actions, '#concent_add_client_minilog');
        },
        error: function (xhr) {
            Swal.fire('Error', 'Failed to load consent form data', 'error');
            $('#concet_form_modal').modal('hide');
        }
    });

    $('#spaConsentCheck').on('change', function () {
        if ($(this).is(':checked')) {
            $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
        } else {
            $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
            $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
            $('#representativeNameDiv').hide();
            $('#representativeName').val('');
        }
    });

    $('#signature_info').show();
    $('#information_header_concent_info').show();
}


$(document).on('click', '#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton', function () {
    const $btn = $(this);
    const action = $btn.data('action'); // verify | draft | void | undo-void | submitted
    const consentId = $('#consent_id').val();

    // Map actions to SweetAlert config and dynamic messages
    const actionConfig = {
        'verify': { title: 'Verify Consent', text: 'Are you sure you want to verify this consent?', confirmText: 'Yes, Verify', waitMessage: 'Verifying Please Wait...', btnText: 'Verifying...' },
        'draft': { title: 'Back to Draft', text: 'Are you sure you want to send this consent back to draft?', confirmText: 'Yes, Back to Draft', waitMessage: 'Back To Draft Please Wait...', btnText: 'Updating...' },
        'undo-void': { title: 'Undo Void', text: 'Are you sure you want to undo the void on this consent?', confirmText: 'Yes, Undo Void', waitMessage: 'Undoing Please Wait...', btnText: 'Undoing...' },
        'submitted': { title: 'Mark as Submitted', text: 'Are you sure you want to submit this consent?', confirmText: 'Yes, Submit', waitMessage: 'Submitting Please Wait...', btnText: 'Submitting...' },
        'void': { waitMessage: 'Voiding Please Wait...', btnText: 'Voiding...' } // handled separately
    };

    // Common success handler
    function handleSuccess(res, originalHtml) {
        toastr.success(res.message, '', { timeOut: 1000, extendedTimeOut: 500 });
        $('#statusLabel').text(res.status);
        updateConsentButtons(res.status);
        setminilog(res.actions, '#concent_add_client_minilog');

        if ($.fn.DataTable && $('#concent_info').length) {
            $('#concent_info').DataTable().ajax.reload(null, false);
        }

        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', false);
        $btn.html(originalHtml);
    }

    // Common error handler
    function handleError(originalHtml) {
        toastr.error('Failed to update status.');
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', false);
        $btn.html(originalHtml);
    }

    // AJAX request helper
    function sendConsentAjax(data, waitMessage, btnText) {
        const originalHtml = $btn.html();
        $btn.html(`<i class="fa fa-spinner fa-spin"></i> ${btnText}`);
        $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton, #submitedButton').prop('disabled', true);

        $.ajax({
            url: '/consent/' + consentId + '/status',
            method: 'POST',
            data: data,
            beforeSend: () => blockUI(cardSection, waitMessage),
            complete: () => unblockUI(cardSection),
            success: function (res) {
                if (res.success) handleSuccess(res, originalHtml);
                else handleError(originalHtml);
            },
            error: function () {
                handleError(originalHtml);
            }
        });
    }

    if (action === 'void') {
        $('#confirmationModal').modal('show');
        $('#reason_box').show();
        $('#confirm_reason').val('');
        $('#confirm_reason-error').text('');

        $('#confirmButton').off('click').on('click', function () {
            const reason = $('#confirm_reason').val().trim();
            if (!reason) {
                $('#confirm_reason-error').text('Reason is required.');
                return;
            }
            sendConsentAjax({ _token: $('meta[name="csrf-token"]').attr('content'), action: action, reason: reason }, actionConfig['void'].waitMessage, actionConfig['void'].btnText);
            $('#confirmationModal').modal('hide');
        });
    } else {
        // SweetAlert question mark icon styles
        if (!$('#custom-swal-question-icon').length) {
            const styleContent = `
                .swal2-icon.swal2-question {
                    border-radius: 50% !important;
                    width: 48px !important;
                    height: 48px !important;
                    display: flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    font-size: 24px !important;
                    background: #f8f9fa !important;
                    border: 2px solid #dee2e6 !important;
                    color: #6c757d !important;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
                }
                .swal2-icon.swal2-question .swal2-icon-content { font-weight: bold; }
            `;
            $('<style id="custom-swal-question-icon">' + styleContent + '</style>').appendTo('head');
        }

        const config = actionConfig[action] || { title: 'Confirm', text: `Are you sure you want to ${action} this consent?`, confirmText: 'Yes, Submit', waitMessage: 'Submitting Please Wait...', btnText: 'Processing...' };

        Swal.fire({
            title: config.title,
            text: config.text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: config.confirmText,
            cancelButtonText: 'Cancel',
            showCloseButton: false,
            allowOutsideClick: false,
            customClass: { confirmButton: 'btn btn-info', cancelButton: 'btn btn-danger' }
        }).then((result) => {
            if (result.isConfirmed) {
                sendConsentAjax({ _token: $('meta[name="csrf-token"]').attr('content'), action: action }, config.waitMessage, config.btnText);
            } else {
                $btn.prop('disabled', false);
            }
        });
    }
});


  function updateConsentButtons(status) {
      // --- Badge ---
      let badgeClass = 'badge-secondary'; // default

      switch (status) {
          case 'Pending':
              badgeClass = 'badge-danger';
              break;
          case 'Verified':
              badgeClass = 'badge-primary';
              break;
          case 'Confirmed':
              badgeClass = 'badge-success';
              break;
          case 'Draft':
              badgeClass = 'badge-secondary';
              break;
          case 'Void(Pending)':
          case 'Void(Verified)':
          case 'Void(Confirmed)':
          case 'Void(Draft)':
              badgeClass = 'badge-danger';
              break;
          case 'Active':
              badgeClass = 'badge-success';
              break;
          case 'Submitted':
              badgeClass = 'badge-success';
              break;
          case 'Inactive':
              badgeClass = 'badge-danger';
              break;
      }

      $('#status_display_concent').html(`<span class="badge ${badgeClass}">${status}</span>`);

      // --- Buttons ---
      $('#spQuestVerifyButton, #backToDraftButton, #voidButton, #undovoidButton,#submitedButton').hide();
      // Step 1: Normalize status string
      let lowerStatus = status.toLowerCase().trim(); // lowercase + trim

      // Step 2: Remove all spaces and parentheses
      let normalizedStatus = lowerStatus.replace(/\s+/g, '').replace(/[()]/g, '');

      // Step 3: Hide all buttons first
      $('#spQuestVerifyButton, #backToDraftButton, #submitedButton, #voidButton, #undovoidButton, #edit_concet_btn,#submitedButton').hide();

      // Step 4: Handle each type of status
      if (normalizedStatus === 'draft' || normalizedStatus === 'pending') {
          $('#spQuestVerifyButton').show();
          $('#voidButton').show();
          $('#edit_concet_btn').show();
      }
      else if (normalizedStatus === 'verified' || normalizedStatus === 'confirmed') {
          $('#backToDraftButton').show();
          $('#submitedButton').show();
          $('#voidButton').show();
          $('#edit_concet_btn').show();
      }
      else if (normalizedStatus === 'submitted') {
          $('#backToDraftButton').show();
          $('#voidButton').show();
          $('#edit_concet_btn').hide();
      }
      else if (normalizedStatus.startsWith('void')) {
          // This handles all void types like 'voidverified' or 'voiddraft'
          $('#backToDraftButton').show();
          $('#submitedButton').hide();
          $('#voidButton').hide();
          $('#edit_concet_btn').hide();
          $('#undovoidButton').show();

          // Optional: if you want different behavior for 'voiddraft' vs 'voidverified'
          if (normalizedStatus === 'voiddraft') {
              // specific rules for void draft
          } else if (normalizedStatus === 'voidverified') {
              // specific rules for void verified
          }
      }
      else {
          // fallback
          $('#edit_concet_btn').hide();
      }

  }

  function send_concent_by(method) {
      const deviceList = @json($device);
      const hostUrl = document.getElementById('host_url').value.replace(/\/+$/, '');
      const clientIdInput = document.getElementById('clientIdInput');

      if (!clientIdInput) {
          console.error('Client ID input not found');
          return;
      }

      const clientId = clientIdInput.value.trim();
      if (!/^\d+$/.test(clientId)) {
          Swal.fire({
              icon: 'error',
              title: 'Invalid Client ID',
              text: 'Please enter a valid numeric Client ID.',
          });
          return;
      }

      // Handle QR Code method separately
      if (method === 'qrcode') {
          const fullUrl = `${hostUrl}/spa_concent/${clientId}/general`;
          Swal.fire({
              title: 'Scan to Open Consent Form',
              html: `<div style="display: flex; justify-content: center;"><div id="qrcode"></div></div>`,
              width: '400px',
              confirmButtonText: 'Close',
              showCloseButton: true,
              showConfirmButton: true,
              customClass: {
                  confirmButton: 'swal2-confirm btn btn-danger',
                  closeButton: 'swal2-close',
                  popup: 'swal2-popup'
              },
              buttonsStyling: false,
              didOpen: () => {
                  new QRCode(document.getElementById("qrcode"), {
                      text: fullUrl,
                      width: 200,
                      height: 200,
                  });
              }
          });
          return; // Exit after showing QR code
      }

      // For push method, show tablet/service selection
      const tabletOptions = `
        <select id="swal_tablet_id" class="form-select w-100">
          <option value="" disabled selected>- Select Tablet -</option>
          ${deviceList.map(device => `
            <option value="${device.id}">${device.name}   ${device.browser} "Browser"</option>
          `).join('')}
        </select>`;

      const serviceOptions = `
        <select id="swal_service_type" class="form-select w-100">
          <option value="" disabled selected>- Select Service Type -</option>
          <option value="general">General</option>
          <option value="Massage">Massage Therapy</option>
          <option value="Facial">Facial Treatment</option>
          <option value="Body">Body Treatments</option>
          <option value="Waxing">Waxing & Hair Removal</option>
          <option value="Nails">Manicure & Pedicure</option>
          <option value="Makeup">Makeup Services</option>
          <option value="Hair">Hair Styling & Treatment</option>
          <option value="Aromatherapy">Aromatherapy</option>
          <option value="Scrub">Body Scrub & Polish</option>
          <option value="Wellness">Wellness & Holistic Therapy</option>
        </select>`;
      // When user chooses Service / Category radio
      $('input[name="selection_type"]').on('change', function () {
          let selectionType = $(this).val();
          openServiceTypeSwal(selectionType);
      });
      // Init Select2 for Tablet when Swal opens
      $('#swal_tablet_id').select2({
          dropdownParent: $('.swal2-container'),
          width: '100%'
      });

      // Init Select2 for Service/Category when options are loaded
      $('#swal_service_type').select2({
          dropdownParent: $('.swal2-container'),
          width: '100%'
      });



      Swal.fire({
          title: 'Send Consent',
          html: `
            <div class="d-flex flex-column align-items-center" style="overflow-x: hidden; max-width: 100%; box-sizing: border-box;">

                  <!-- Tablet Dropdown -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Tablet <span class="text-danger">*</span></label>
                      <select id="swal_tablet_id" class="form-select">
                          <option value="" disabled selected>- Select Tablet -</option>
                          ${deviceList.map(device => `
                              <option value="${device.id}">${device.name} (${device.browser} Browser)</option>
                          `).join('')}
                      </select>
                      <div class="text-danger mt-1" id="swal_tablet_error"></div>
                  </div>

                  <!-- Service / Category Radio -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                      <div class="d-flex justify-content-center mt-2 flex-wrap" id="swal_service_or_category_container">
                          <div class="form-check me-3 mb-2">
                              <input class="form-check-input" type="radio" name="swal_selection_type" id="swal_select_service" value="service">
                              <label class="form-check-label" for="swal_select_service">Service</label>
                          </div>
                          <div class="form-check mb-2">
                              <input class="form-check-input" type="radio" name="swal_selection_type" id="swal_select_category" value="category">
                              <label class="form-check-label" for="swal_select_category">Category</label>
                          </div>
                      </div>
                      <div class="text-danger mt-1" id="swal_selection_type_error"></div>
                  </div>

                  <!-- Service / Category Dropdown -->
                  <div class="form-group text-center " style="width:90%; box-sizing: border-box;">
                      <label class="form-label fw-bold">Service / Category <span class="text-danger">*</span></label>
                      <select id="swal_service_type" class="form-select">
                          <option value="" disabled selected>- Select One -</option>
                      </select>
                      <div class="text-danger mt-1" id="swal_service_type_error"></div>
                  </div>

              </div>
          `,

          showCancelButton: true,
          confirmButtonText: 'Send',
          cancelButtonText: 'Cancel',
          customClass: {
              confirmButton: 'btn btn-info ml-2',
              cancelButton: 'btn btn-danger',
              popup: 'swal2-popup'
          },
          didOpen: () => {
              // Apply Select2 to Tablet
              $('#swal_tablet_id').select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              $('#swal_service_type').select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              // Apply Select2 to Service / Category AFTER radio is selected
              $(document).on('change', 'input[name="swal_selection_type"]', function () {
                  let selectionType = $(this).val();
                  updateServiceTypeOptions(selectionType); // you need to define this AJAX to load options
              });
          },
          preConfirm: () => {
              let tablet = $('#swal_tablet_id').val();
              let type = $('input[name="swal_selection_type"]:checked').val(); // service or category
              let selectedId = $('#swal_service_type').val(); // actual selected service/category ID

              // Validation
              if (!tablet) {
                  $('#swal_tablet_error').text('Please select a tablet.');
                  return false;
              }
              if (!type) {
                  $('#swal_selection_type_error').text('Please choose Service or Category.');
                  return false;
              }
              if (!selectedId) {
                  $('#swal_service_type_error').text('Please select a service type.');
                  return false;
              }

              // AJAX inside Promise
              return new Promise((resolve, reject) => {
                  $.ajax({
                      url: '/send-consent',
                      type: 'POST',
                      data: {
                          id: clientId,
                          tablet_id: tablet,
                          service_type: type,           // service or category
                          service_category_id: selectedId,
                          _token: $('meta[name="csrf-token"]').attr('content')
                      },
                      success: function(response) {
                          toastr.options = {
                              "closeButton": true,
                              "progressBar": true,
                              "positionClass": "toast-top-right",
                              "timeOut": "3000"
                          };
                          toastr.success(response.success || 'Consent request sent successfully!');
                          resolve(response);
                      },
                      error: function(xhr) {
                          if (xhr.status === 409) {
                              Swal.fire('Duplicate', xhr.responseJSON?.message || 'This consent already exists.', 'warning');
                          } else {
                              Swal.fire('Error', 'An error occurred while sending the request.', 'error');
                          }
                          reject(xhr);
                      }
                  });
              });
          }
      });



  }

  // Load service/category dynamically and enable Select2
  function updateServiceTypeOptions(selectionType) {
      let url = selectionType === 'service' ? '/services_list_spa' : '/category_list_spa';

      $.ajax({
          url: url,
          type: 'GET',
          success: function (data) {
              let $select = $('#swal_service_type');
              $select.empty().append('<option value="" disabled selected>- Select One -</option>');

              let items = selectionType === 'service' ? data.services : data.categories;
              items.forEach(function (item) {
                  let value = item.id;
                  let name = selectionType === 'service' ? item.name : item.Name;
                  $select.append(`<option value="${value}">${name}</option>`);
              });

              // Apply Select2 NOW (after options are loaded)
              $select.select2({
                  dropdownParent: $('.swal2-container'),
                  width: '100%'
              });

              $('#swal_service_type_error').text('');
          },
          error: function () {
              $('#swal_service_type_error').text('Failed to load options.');
          }
      });
  }

  // Concent Section
  // document.addEventListener('DOMContentLoaded', function() {
  //     // Handle changes to radio buttons and checkboxes
  //     document.addEventListener('change', function(e) {
  //         const input = e.target.closest('.option-trigger');
  //         if (!input) return;

  //         // Handle Radio Buttons
  //         if (input.type === 'radio') {
  //             const targetId = input.dataset.target;
  //             if (!targetId) return;

  //             // Hide and disable all textareas in this radio group
  //             document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
  //                 const otherId = radio.dataset.target;
  //                 if (otherId) {
  //                     const textareaContainer = document.getElementById(otherId);
  //                     textareaContainer.style.display = 'none';
  //                     textareaContainer.querySelector('textarea').disabled = true;
  //                 }
  //             });


  //             // Show and enable the current radio's textarea
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', input.dataset.required === 'required');
  //         }

  //         // Handle Checkboxes
  //         else if (input.type === 'checkbox') {
  //             const targetId = input.dataset.target;
  //             if (!targetId) return;

  //             const textareaContainer = document.getElementById(targetId);
  //             if (!textareaContainer) return;

  //             // Show/hide and enable/disable the textarea based on checkbox state
  //             textareaContainer.style.display = input.checked ? 'block' : 'none';
  //             textareaContainer.querySelector('textarea').disabled = !input.checked;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', input.checked && input.dataset.required === 'required');
  //         }
  //     });

  //     // Initialize pre-selected options
  //     document.querySelectorAll('input[type="radio"].option-trigger:checked').forEach(radio => {
  //         const targetId = radio.dataset.target;
  //         if (targetId) {
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', radio.dataset.required === 'required');
  //         }
  //     });

  //     document.querySelectorAll('input[type="checkbox"].option-trigger:checked').forEach(checkbox => {
  //         const targetId = checkbox.dataset.target;
  //         if (targetId) {
  //             const textareaContainer = document.getElementById(targetId);
  //             textareaContainer.style.display = 'block';
  //             textareaContainer.querySelector('textarea').disabled = false;
  //             textareaContainer.querySelector('textarea').toggleAttribute('required', checkbox.dataset.required === 'required');
  //         }
  //     });
  // });
document.addEventListener('DOMContentLoaded', function() {
      // Handle radio & checkbox changes
      document.addEventListener('change', function(e) {
        const input = e.target.closest('.option-trigger');
        if (!input) return;

        const targetId = input.dataset.target;
        const isRequired = input.dataset.required === 'required';
        const isNone = input.dataset.required === 'none';

        // --- Handle Radio Buttons ---
        if (input.type === 'radio') {
          // Hide & disable all textareas in the same radio group
          document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
            const otherId = radio.dataset.target;
            if (otherId) {
              const container = document.getElementById(otherId);
              if (container) {
                container.style.display = 'none';
                const ta = container.querySelector('textarea');
                if (ta) {
                  ta.disabled = true;
                  ta.removeAttribute('required');
                  ta.value = '';
                }
              }
            }
          });

          // Skip showing textarea if data-required="none"
          if (isNone) return;

          // Show and enable the current radio's textarea
          if (targetId) {
            const container = document.getElementById(targetId);
            if (container) {
              container.style.display = 'block';
              const ta = container.querySelector('textarea');
              if (ta) {
                ta.disabled = false;
                ta.toggleAttribute('required', isRequired);
              }
            }
          }
        }

        // --- Handle Checkboxes ---
        else if (input.type === 'checkbox') {
          if (!targetId) return;
          const container = document.getElementById(targetId);
          if (!container) return;
          const ta = container.querySelector('textarea');
          if (!ta) return;

          if (input.checked && !isNone) {
            container.style.display = 'block';
            ta.disabled = false;
            ta.toggleAttribute('required', isRequired);
          } else {
            container.style.display = 'none';
            ta.disabled = true;
            ta.removeAttribute('required');
            ta.value = '';
          }
        }
      });

      // --- Initialize pre-selected options ---
      document.querySelectorAll('input.option-trigger:checked').forEach(input => {
        const targetId = input.dataset.target;
        const isRequired = input.dataset.required === 'required';
        const isNone = input.dataset.required === 'none';

        if (!targetId || isNone) return;
        const container = document.getElementById(targetId);
        if (container) {
          container.style.display = 'block';
          const ta = container.querySelector('textarea');
          if (ta) {
            ta.disabled = false;
            ta.toggleAttribute('required', isRequired);
          }
        }
      });
});


  $('#type_sc').on('change', function () {
    $('#consent-container')
    .html('')           // clear content
    .addClass('d-none'); // hide div

    if ($(this).val() === 'Service') {
      $('#service_div').show();
      $('#category_div').hide();
      $('#category').val('').trigger('change'); // clear category
    } else {
      $('#category_div').show();
      $('#service_div').hide();
      $('#service').val('').trigger('change'); // clear service
    }
  });

  // Function to clear error messages for a specific input
  function clearErrorMessage(inputElement) {
      const parent = inputElement.closest('.col-md-3'); // Use closest to find parent container
      const errorSpan = parent.querySelector('.validation-error');
      if (errorSpan) {
          errorSpan.remove();
      }
  }

  // Add change event listeners to clear error messages, accounting for select2
  ['collection_mode', 'type_sc', 'service', 'category'].forEach(id => {
      const element = document.getElementById(id);
      if (element) {
          // Use jQuery for select2 compatibility
          $(element).on('change select2:select', function() {
              clearErrorMessage(element);
          });
      }
  });

  document.getElementById('show_concete_div').addEventListener('click', function() {

    // Get values of selections
      const collectionMode = document.getElementById('collection_mode').value;
      const type = document.getElementById('type_sc').value;
      const service = document.getElementById('service').value || null;
      const category = document.getElementById('category').value || null;

      // Clear previous error messages
      document.querySelectorAll('.validation-error').forEach(el => el.remove());
      $('#consent-container').html('').addClass('d-none'); // Clear and hide consent container

      // Validation flags
      let isValid = true;

      // Validation for Collection Mode
      if (!collectionMode) {
          isValid = false;
          const parent = document.getElementById('collection_mode').closest('.col-md-3');
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.textContent = 'Please select Collection Mode';
          parent.appendChild(errorSpan);
      }

    // Validation for Type
      if (!type) {
          isValid = false;
          const parent = document.getElementById('type_sc').closest('.col-md-3');
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>This field is required</b>';
          parent.appendChild(errorSpan);

          const parent_ser = document.getElementById('service').closest('.col-md-3');
          const errorSpan_ser = document.createElement('span');
          errorSpan_ser.className = 'validation-error text-danger';
          errorSpan_ser.innerHTML = '<b>This field is required</b>';
          parent_ser.appendChild(errorSpan_ser);

          const parent_cat = document.getElementById('category').closest('.col-md-3');
          const errorSpan_cat = document.createElement('span');
          errorSpan_cat.className = 'validation-error text-danger';
          errorSpan_cat.innerHTML = '<b>This field is required</b>';
          parent_cat.appendChild(errorSpan_cat);
      }

      // Validation for Service (if Type is Service)
      if (type === 'Service' && !service) {
          isValid = false;
          const parent = document.getElementById('service').closest('.col-md-3');
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>Please select a Service</b>';
          parent.appendChild(errorSpan);
      }

      // Validation for Category (if Type is Category)
      if (type === 'Category' && !category) {
          isValid = false;
          const parent = document.getElementById('category').closest('.col-md-3');
          const errorSpan = document.createElement('span');
          errorSpan.className = 'validation-error text-danger';
          errorSpan.innerHTML = '<b>Please select a Category</b>';
          parent.appendChild(errorSpan);
      }

      // If validation fails, stop further execution
      if (!isValid) {
          return;
      }

      // Build the URL with explicit nulls
      let url = `/consent-data/${category ?? 'null'}/${service ?? 'null'}`;
      $('#submit_conete').show();

      // Ajax request
      $.ajax({
          url: url,
          type: 'GET',
          beforeSend: function () {
              // Show loading spinner
              $('#consent-container')
                  .removeClass('d-none')
                  .html(`
                      <div class="d-flex justify-content-center align-items-center p-3">
                          <div class="spinner-border text-primary" role="status">
                              <span class="visually-hidden"></span>
                          </div>
                          <span class="ms-2">Loading consent data...</span>
                      </div>
                  `);
          },
          success: function (html) {

              $('#consent-container').html(html).removeClass('d-none');
              document.getElementById('consent-container').style.display = 'block';
              initSignatureCanvas();
                   $('#representativeDiv').css('display', 'none');
              $('#manualSignDiv').css('display', 'none');
              $('#signature_div').css('display', 'none');
              $('#div_submit').html('').addClass('d-none'); // hide div

              $('#spaConsentCheck').on('change', function () {
                  if ($(this).is(':checked')) {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideDown(300);
                  } else {
                      $('#representativeDiv, #manualSignDiv, #signature_div').slideUp(300);
                      $('#representativeCheck, #representativeCheck_manual').prop('checked', false);
                      $('#representativeNameDiv').hide();
                      $('#representativeName').val('');
                  }
              });
          },
          error: function () {
              $('#consent-container')
                  .removeClass('d-none')
                  .html('<p class="text-danger">Failed to load consent data.</p>');
          }
      });



      // If validation passed, show the consent container
      document.getElementById('consent-container').style.display = 'block';
  });

  document.getElementById('consent-form').addEventListener('submit', function (e) {
    const canvas = document.getElementById('signatureCanvas');
    const dataUrl = canvas.toDataURL(); // Base64 image (PNG)
    // document.getElementById('signature_data').value = dataUrl;
  });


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
              case 'In Progress':
                  icons = 'primary timeline-point';
                  addedclass = 'text-primary';
                  break;
              case 'Check-in, for Triage':
                  icons = 'warning timeline-point';
                  addedclass = 'text-warning';
                  reason = '<p class="text-muted">' + value.reason ? value.reason : '' + '.</p>';
                  break;
              case 'Undo Checkin':
                  icons = 'warning timeline-point';
                  addedclass = 'text-warning';
                  reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                  break;
              case 'Absent on Call':
                  icons = 'danger timeline-point';
                  addedclass = 'text-danger';
                  break;
              case 'Verified':
                  icons = 'warning timeline-point';
                  addedclass = 'text-warning';
                  break;
              case 'Back to Verified':
                  icons = 'warning timeline-point';
                  addedclass = 'text-warning';
                  break;
              case 'Submitted':
                  icons = 'success timeline-point';
                  addedclass = 'text-success';
                  break;
              case 'Assigned Physician, for Treatment':
                  icons = 'primary timeline-point';
                  addedclass = 'text-primary';
                  reason = '<p class="text-muted">' + value.reason + '.</p>';
                  break;
              case 'Assigned Physician, for Triage':
                  icons = 'primary timeline-point';
                  addedclass = 'text-primary';
                  reason = '<p class="text-muted">' + value.reason + '.</p>';
                  break;
              case 'Rescheduled':
                  icons = 'secondary timeline-point';
                  addedclass = 'text-secondary';
                  break;
              case 'Expired':
                  icons = 'danger timeline-point';
                  addedclass = 'text-danger';
                  value.user = 'Automatic';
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
              '</br></span><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
              .time + '</span>' + reason + '</div></li>';
          reason = '';
      });
      $(targetPosition).append(list);
      setTimeout(function() {
          $(targetPosition).parent().scrollTop(0)
      }, 200);
  }

  $('#service_form').on('submit', function(e) {
      e.preventDefault();
      $(".error-text").remove(); // clear old errors
                  let id = $('#client_id_service').val(); // client ID from form

      var formData = $(this).serialize();

      $.ajax({
          url: '/create_client_module',
          beforeSend: () => blockUI(cardSection, 'Saving Please Wait...'),
          complete: () => {
              unblockUI(cardSection);
          },
          type: 'POST',
          data: formData,
          success: function(response) {
              if (response.success) {
                  toastr.success(response.success);
                  $('#serviceModal').modal('hide');
                  $('#service_form')[0].reset();

                $.ajax({
                  url: `/client_module_list/${id}`, // Laravel route
                  method: 'GET',
                  dataType: 'json',
                  success: function (response) {
                      var clients_table = $('#clients-table').DataTable();
                        clients_table.draw(false);
                      let container = $('#recreation_div');
                      container.html(''); // Clear existing cards

                      const modules = response.module || []; // get the module array
                      if (!modules.length) {
                          container.append('<p style="color: #888; font-style: italic;">No modules found for this client.</p>');
                          return;
                      }

                      modules.forEach(item => {
                          let badgeBg = '';
                          let badgeColor = '';

                          if (item.StatusName.toLowerCase() === 'active') {
                              badgeBg = '#d4edda';
                              badgeColor = '#155724';
                          } else if (item.StatusName.toLowerCase() === 'inactive') {
                              badgeBg = '#f8d7da';
                              badgeColor = '#721c24';
                          } else {
                              badgeBg = '#fff3cd';
                              badgeColor = '#856404';
                          }

                          const card = `
                          <div class="m-1" style="background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 15px; width: 250px; position: relative;">
                              <p style="background-color: ${badgeBg}; color: ${badgeColor}; padding: 5px 10px; border-radius: 5px;position: absolute; top: 15px; left: 15px;">
                                <strong> ${item.StatusName}</strong>
                              </p>

                              <div style="text-align: right;" class="icon-containerm-2">
                                  <strong> ${item.module_name}</strong>  ${item.icon || ''}
                              </div>

                              <p  class="m-2">
                                  Wellness Active Date: </br> <strong>${item.registration_date || 'N/A'}</span>
                              </p>
                              <button onclick="info_recreation_services(${item.client_module_id});" class="btn btn-info btn-sm">
                                  Info
                              </button>
                          </div>
                          `;
                          container.append(card);
                      });

                      // Optionally, handle actions if needed:
                      // let actions = response.actions || [];
                      // Do something with actions...
                  },
                  error: function (xhr, status, error) {
                      console.error('Error fetching client module list:', error);
                      alert('Failed to load client module list. Please try again.');
                  }
                });
              }
          },
          error: function(xhr) {
              if (xhr.status === 422) {
                  $(".error-text").remove(); // clear old errors
                  let errors = xhr.responseJSON.errors;

                  $.each(errors, function(field, messages) {
                      let input = $('[name="'+field+'"]');

                      if (input.length) {
                          input.addClass('is-invalid'); // red border

                          // Place error after the whole form-group instead of right after input
                          let formGroup = input.closest('.form-group');
                          formGroup.append('<span class="text-danger error-text d-block">'+ messages[0] +'</span>');
                      }
                  });
              } else if (xhr.status === 409) {
                  toastr.options = {
                      "closeButton": true,
                      "progressBar": true,
                      "positionClass": "toast-top-right",
                      "timeOut": "4000"
                  };
                  toastr.warning(xhr.responseJSON.error || "This module is already assigned to the client.");
              } else {
                  toastr.error("An error occurred while processing your request.");
              }
          }


      });
  });

// For inputs & textareas (typing clears errors)
$('#service_form').on('input', 'input, textarea', function () {
    $(this).removeClass('is-invalid');
    $(this).closest('.form-group').find('.error-text').remove();
});

// For selects, checkboxes, radios, etc.
$('#service_form').on('change', 'select, input[type=checkbox], input[type=radio]', function () {
    $(this).removeClass('is-invalid');
    $(this).closest('.form-group').find('.error-text').remove();

    // If using Select2, also clear its visible border
    if ($(this).hasClass('select2')) {
        $(this).next('.select2').find('.select2-selection').removeClass('is-invalid');
    }
});


$(document).on('change', '#representativeCheck', function () {

      const isRepChecked = $('#representativeCheck').is(':checked');
    $('#manualSignDiv').css('display', isRepChecked ? 'none' : 'block');

    // --- Toggle on checkbox change ---
    $(document).on('change', '#representativeCheck', function () {
        const isChecked = $(this).is(':checked');

        $('#manualSignDiv').css('display', isChecked ? 'none' : 'block');
    });
});

$(document).on('change', '#representativeCheck_manual', function () {

      const isRepChecked = $('#representativeCheck_manual').is(':checked');
    $('#representativeDiv').css('display', isRepChecked ? 'none' : 'block');

    // --- Toggle on checkbox change ---
    $(document).on('change', '#representativeCheck_manual', function () {
        const isChecked = $(this).is(':checked');

        $('#representativeDiv').css('display', isChecked ? 'none' : 'block');
    });
});
// $(document).on('input', '#representativeName', function () {
//   if ($(this).val().trim()) {
//     $('#representativeNameDiv .error-message').text('').hide();
//   }
// });
function toggleCard() {
  const body = document.getElementById('bioCard');
  const icon = document.getElementById('toggleIcon');

  if (body.style.height === "0px" || body.style.height === "") {
    // open
    body.style.height = body.scrollHeight + "px";
    icon.style.transform = "rotate(180deg)"; // arrow points up
  } else {
    // close
    body.style.height = "0px";
    icon.style.transform = "rotate(0deg)"; // arrow points down
  }
}





</script>
@endsection
