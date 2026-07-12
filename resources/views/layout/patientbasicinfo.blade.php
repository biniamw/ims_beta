<div class="col-12 mb-1">
    <div class="d-flex justify-content-between align-items-center mb-1 mt-2 cursor-pointer border-bottom pb-50"
        data-toggle="collapse" data-target="#addBasicCollapseInformation"
        aria-expanded="true">
        <h5 class="mb-0 font-weight-bolder appointmentinfoheader">
            <i data-feather='info'></i> Basic information
        </h5>
        <div class="d-flex align-items-center">
            <small class="text-uppercase font-weight-bold mr-50 toggle-text-label">
                Collapse
            </small>
            <div class="collapse-icon">
                <i class="fas fa-minus-circle text-secondary toggle-icon"></i>
            </div>
        </div>
    </div>
    <div class="collapse show basicinfo" id="addBasicCollapseInformation">
        <div class="row">
            <div class="col-md-4 col-lg-4 col-xl-4 col-12 mb-1">
                <div class="card h-100 shadow-none border">
                    <div class="card-body p-1">
                        <h4 class="card-title font-small-3 mb-0"><i
                                class="fas fa-user mr-50"></i>Patient Information</h4>
                        <hr class="my-50">
                        <div id="patient_info_content" class="font-small-3">
                            <div class="row">
                                <table class="table infotbl table-sm table-borderless"
                                    style="width:100%;font-size:12px;">
                                    <tbody>
                                        <tr>
                                            <td><small class="text-dark">Patient
                                                    ID</small></td>
                                            <td><small
                                                    class="font-weight-bold apt_patient_id_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">DRN</small>
                                            </td>
                                            <td><small
                                                    class="font-weight-bold apt_drn_no_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">Name</small>
                                            </td>
                                            <td><small
                                                    class="font-weight-bold apt_patient_name_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">Phone
                                                    No</small></td>
                                            <td><small
                                                    class="font-weight-bold apt_phone_no_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small
                                                    class="text-dark">Gender</small>
                                            </td>
                                            <td><small
                                                    class="font-weight-bold apt_gender_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">Age</small>
                                            </td>
                                            <td><small
                                                    class="font-weight-bold apt_age_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">DOB</small>
                                            </td>
                                            <td><small
                                                    class="font-weight-bold apt_dob_label"></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><small class="text-dark">Blood
                                                    Type</small></td>
                                            <td><small
                                                    class="font-weight-bold apt_blood_type_label"></small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-xl-4 col-12 mb-1">
                <div class="card h-100 shadow-none border">
                    <div class="card-body p-1">
                        <h6 class="card-title mb-0 font-small-3"><i
                                class="fas fa-calendar-alt mr-50"></i>Appointment
                            Information</h6>
                        <hr class="my-50">
                        <div id="appointment_info_content" class="font-small-3"
                            style="max-height: 180px; overflow-y: auto;">
                            <table class="infotbl table table-sm table-borderless"
                                style="width:100%;font-size:12px;">
                                <tbody>
                                    <tr>
                                        <td><small class="text-dark">Appointment
                                                No.</small></td>
                                        <td class="text-left"><small
                                                class="font-weight-bold apt_appointment_no_label"></small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><small class="text-dark">Appoitment
                                                Mode</small></td>
                                        <td class="text-left"><small
                                                class="font-weight-bold apt_visiting_type_label"></small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><small class="text-dark">Appointment
                                                Type</small></td>
                                        <td class="text-left"><small
                                                class="font-weight-bold apt_appointment_type_label"></small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><small class="text-dark">Appointment
                                                Date</small></td>
                                        <td class="text-left"><small
                                                class="font-weight-bold apt_appointment_date_label"></small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><small class="text-dark">Examining
                                                physician</small></td>
                                        <td class="text-left"><small
                                                class="font-weight-bold apt_assigned_doctor_label"></small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-64 col-xl-4 col-12 mb-1 case-info-section">
                <div class="card h-100 shadow-none border">
                    <div class="card-body p-1">
                        <h6 class="card-title mb-0 font-small-3"><i
                                class="fas fa-calendar-alt mr-50"></i>Case Information
                                </h6>
                        <hr class="my-50">
                        <div id="queue_info_content" class="font-small-3">
                            <div class="d-flex align-items-center justify-content-start py-1 border-bottom"
                                style="font-size: 12px; gap: 20px;">
                                <div class="d-flex align-items-center">
                                    <span class="text-dark mr-1">Case No:</span>
                                    <span
                                        class="font-weight-bold apt_case_id_label"></span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="text-dark mr-1">Case Type:</span>
                                    <span
                                        class="font-weight-bold apt_case_type_label"></span>
                                </div>
                            </div>
                            <div class="card" style="display: none"
                                id="chiefComplaintBox">
                                <div class="card-header"
                                    style="background-color: hsl(47,83%,91%); border: 1px solid hsl(47,65%,84%); height: 0.5rem;">
                                    <h6 class="card-title"
                                        style="font-size: 12px; font-weight: bold;">
                                        Primary Reason For Visit:
                                    </h6>
                                </div>
                                <div class="card-body scroll scrdiv"
                                    id="customerInfoCardDiv"
                                    style="overflow-y: scroll; height: 140px; background-color: hsl(47,87%,94%); border: 1px solid hsl(47,65%,84%); width: auto;">
                                    <small>
                                        <span class="apt-text-label fw-bold"
                                            id="apt_chief_complaint_label"></span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
