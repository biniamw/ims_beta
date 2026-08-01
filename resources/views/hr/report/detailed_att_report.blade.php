@extends('layout.app1')
@section('title')
@endsection
@section('content')
@can('Detailed-Attendance-Report-View')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title form_title">Detailed Attendance Report</h3>
                        </div>
                        <form id="detailedAttReportForm">
                            @csrf  
                            <div class="card-datatable">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <section id="card-text-alignment">
                                        <div class="d-flex justify-content-between align-items-center cursor-pointer" data-toggle="collapse" data-target=".info-rep-parameter" aria-expanded="true">
                                            <h5 class="mb-0 mt-1 form_title parameter_header_info"></h5>
                                            <div class="mt-0 d-flex align-items-center header-tab">
                                                <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                                                <div class="collapse-icon">
                                                    <i class="fas text-secondary fa-minus-circle"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse show info-rep-parameter shadow-none pl-1 pr-1">
                                            <div class="row mt-1 fit-content">
                                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                    <label class="form_lbl" id="range_lbl">Range</label>
                                                    <input type="text" id="range" name="range" class="form-control reg_form" placeholder="YYYY-MM-DD to YYYY-MM-DD" readonly="true" />
                                                    <span class="text-danger">
                                                        <strong class="errordatalabel" id="range-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3 col-12 mb-1" id="branchdiv">
                                                    <label class="form_lbl">Branch</label>
                                                    <select class="selectpicker form-control" id="branch" name="branch[]" data-live-search="true" multiple="multiple" data-placeholder="Select branch here" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Branch ({0})">
                                                        @foreach ($branch_data as $branch_data)
                                                            <option value="{{ $branch_data->branch_id }}">{{ $branch_data->branch_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger">
                                                        <strong class="errordatalabel" id="branch-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3 col-12 mb-1" id="itemdiv">
                                                    <label class="form_lbl">Department</label>
                                                    <select class="selectpicker form-control" id="department" name="department[]" data-live-search="true" multiple="multiple" data-placeholder="Select department here" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Department ({0})"></select>
                                                    <span class="text-danger">
                                                        <strong class="errordatalabel" id="department-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-12 mb-1">
                                                    <label class="form_lbl">Position</label>
                                                    <select class="selectpicker form-control" id="position" name="position[]" data-live-search="true" multiple="multiple" data-placeholder="Select position here" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Position ({0})"></select>
                                                    <span class="text-danger">
                                                        <strong class="errordatalabel" id="position-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                    <label class="form_lbl">Employee [ID]</label>
                                                    <select class="selectpicker form-control" id="employee" name="employee[]" data-live-search="true" multiple="multiple" data-placeholder="Select employee here" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Employee ({0})"></select>
                                                    <span class="text-danger">
                                                        <strong class="errordatalabel" id="employee-error"></strong>
                                                    </span>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 text-right">
                                                    <button id="reportbutton" type="button" class="btn btn-info btn-sm form_btn"><i class="fa fa-eye" aria-hidden="true"></i><span> View</span></button>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 text-left">
                                                    <div class="btn-group dropdown" id="exportdiv" style="display: none;">
                                                        <button type="button" class="btn btn-outline-info btn-sm dropdown-toggle hide-arrow action-btn form_btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-caret-down"></i><span> Print & Export</span>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <li><a id="printtable" class="dropdown-item" href="javascript:void(0);"><i class="fa-solid fa-print"></i>  Print</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a id="downloatoexcel" class="dropdown-item" href="javascript:void(0);"><i class="fa-solid fa-file-excel"></i> To Excel</a></li>
                                                            <li><a id="downloadtopdf" class="dropdown-item" href="javascript:void(0);"><i class="fa-solid fa-file-pdf"></i> To Pdf</a></li>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                                <hr class="mt-1 mb-0">
                                <div class="row mt-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mt-0">
                                        <div id="attendance_report_tbl_div" class="table-responsive fit-content mt-0" style="width:99%; margin-left:0.5%;display:none;">
                                            <table id="detailed_attendance_report" class="report-dt table-bordered table-sm dt-responsive mb-0" style="width: 100%;">
                                                <tbody class="table table-sm"></tbody>
                                                <tfoot class="table table-sm"></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display:none;">
                                        <table id="company_info_tbl" class="table table-sm" style="width:100%;border: none !important;">
                                            <tbody>
                                                <tr>
                                                    <td style="width:8%;border: none !important;"><b>Tel:</b></td>
                                                    <td style="width:42%;border: none !important;">{{$compInfo->Phone}}, {{$compInfo->OfficePhone}}</td>
                                                    <td style="width:10%;border: none !important;"><b>Website:</b></td>
                                                    <td style="width:40%;border: none !important;">{{$compInfo->Website}}</td>
                                                </tr>
                                                <tr>
                                                    <td style="border: none !important;"><b>Email:</b></td>
                                                    <td style="border: none !important;">{{$compInfo->Email}}</td>
                                                    <td style="border: none !important;"><b>Address:</b></td>
                                                    <td style="border: none !important;">{{$compInfo->Address}}</td>
                                                </tr>
                                                <tr style="border-bottom: 1px solid #000000;">
                                                    <td style="border: none !important;"><b>TIN:</b></td>
                                                    <td style="border: none !important;">{{$compInfo->TIN}}</td>
                                                    <td style="border: none !important;"><b>VAT No:</b></td>
                                                    <td style="border: none !important;">{{$compInfo->VATReg}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <input type="hidden" id="info_company_name" name="info_company_name" value="{{$compInfo->Name}}"/>
                                    </div>
                                </div>
                                <div style="display: none;">
                                    <input type="hidden" class="form-control" name="calendarType" id="calendarType" readonly />
                                    <select class="selectpicker form-control" id="default_department" name="default_department[]" data-live-search="true" multiple="multiple" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Department ({0})">
                                        @foreach ($department_data as $department_data)
                                            <option data-branchid="{{ $department_data->branches_id }}" value="{{ $department_data->department_id }}">{{ $department_data->department_name }}</option>
                                        @endforeach
                                    </select>
                                    <select class="selectpicker form-control" id="default_position" name="default_position[]" data-live-search="true" multiple="multiple" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Position ({0})">
                                        @foreach ($position_data as $position_data)
                                            <option data-branch_department="{{ $position_data->branch_department }}" value="{{ $position_data->position_id }}">{{ $position_data->positions_name }}</option>
                                        @endforeach
                                    </select>
                                    <select class="selectpicker form-control" id="default_employee" name="default_employee[]" data-live-search="true" multiple="multiple" data-style="btn btn-outline-secondary waves-effect" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Employee ({0})">
                                        @foreach ($employee_data as $employee_data)
                                            <option data-branch_department_position="{{ $employee_data->branch_department_position }}" value="{{ $employee_data->employee_id }}">{{ $employee_data->employee_name }} [{{$employee_data->EmployeeID}}]</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endcan
@endsection

@section('scripts')
    <script type="text/javascript">
        var report_table;
        var gblIndex = -1;
        $(document).ready(function() {
            $('#attendance_report_tbl_div').hide();
            $('#exportdiv').hide();
        });

        $("#range").dualDatePicker({
            calendar: 'gregorian',
            mode: 'range',
            onSelect: function (value, cal, startJD, endJD) {
                var calendar_type = cal == "gregorian" ? "Gregorian" : "Ethiopian";
                $('#calendarType').val(calendar_type);
                $('#range_lbl').html(`Range <i>(${calendar_type})</i>`);
                $('#range-error').html("");
            }
        });

        $('#reportbutton').click(function() {
            var registerForm = $("#detailedAttReportForm");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/fetchDetailedAttRep',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching detailed attendance report...');
                },
                success:async function(data) {
                    await fetchDetailedAttRepFn(data)
                },
                error: function() {
                    unblockPage(cardSection);
                }
            });
        });

        function fetchDetailedAttRepFn(data){
            if(data.errors) {
                if (data.errors.range) {
                    $('#range-error').html(data.errors.range[0]);
                }
                if (data.errors.branch) {
                    $('#branch-error').html(data.errors.branch[0]);
                }
                if (data.errors.department) {
                    $('#department-error').html(data.errors.department[0]);
                }
                if (data.errors.position) {
                    $('#position-error').html(data.errors.position[0]);
                }
                if (data.errors.employee) {
                    $('#employee-error').html(data.errors.employee[0]);
                }
                unblockPage(cardSection);
                toastrMessage('error',"Check your inputs","Error");
            }
            else if(data.success){
                fetchDetailedAttendaceReportFn();
            }
        }

        function fetchDetailedAttendaceReportFn() {
            gblIndex = -1;
            $('#attendance_report_tbl_div').hide();
            $('#exportdiv').hide();

            report_table = $("#detailed_attendance_report").DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: true,
                fixedHeader: false,
                searchHighlight: true,
                responsive:true,
                ordering: false,
                paging: false,
                deferRender: true,
                order: [[16, "asc"], [17, "asc"]],
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-sm-3 col-md-2 col-4 pr-0 mr-0'f><'col-sm-4 col-md-2 col-4 mt-1 pr-0 mr-0'><'col-sm-4 col-md-2 col-4 mt-1'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-12 col-12 d-flex justify-content-center'i>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/fetchDetailedAtt',
                    type: 'POST',
                    data: {
                        range: $('#range').val(),
                        branch: $('#branch').val(),
                        department: $('#department').val(),
                        position: $('#position').val(),
                        employee: $('#employee').val(),
                        calendarType: $('#calendarType').val(),
                    },
                    complete: function () {
                        $('#detailed_attendance_report > thead').hide();
                        report_table.columns.adjust();
                    },
                    error: function () {
                        unblockPage(cardSection);
                    }
                },
                columns: [
                    { data: "DT_RowIndex", name: "DT_RowIndex", width: "3%" },
                    { data: "Shift", name: "Shift", width: "8%" },
                    { data: "TimetableName", name: "TimetableName", width: "9%" },
                    { data: "Time", name: "Time", width: "5%" },
                    { data: "Type", name: "Type", width: "6%" },
                    { 
                        data: "DutyHour", 
                        name: "DutyHour",
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%" 
                    },
                    { 
                        data: "WorkingHour", 
                        name: "WorkingHour",
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%" 
                    },
                    { 
                        data: "WorkingHourPending", 
                        name: "WorkingHourPending", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "9%" 
                    },
                    { 
                        data: "BreakHour", 
                        name: "BreakHour", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%" 
                    },
                    { 
                        data: "BreakHourPending",
                        name: "BreakHourPending", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "8%" 
                    },
                    { 
                        data: "Overtime", 
                        name: "Overtime", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%"
                    },
                    { 
                        data: "OvertimePending", 
                        name: "OvertimePending", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "8%" 
                    },
                    { 
                        data: "EarlyPunchIn", 
                        name: "EarlyPunchIn", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%" 
                    },
                    { 
                        data: "LatePunchIn",
                        name: "LatePunchIn", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "5%" 
                    },
                    { 
                        data: "LatePunchOut", 
                        name: "LatePunchOut",
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "7%" 
                    },
                    { 
                        data: "EarlyPunchOut", 
                        name: "EarlyPunchOut", 
                        "render": function( data, type, row, meta) {
                            return formatDurationFn(data);
                        },
                        width: "7%" 
                    },
                    { data: 'employee_name', name: 'employee_name', visible: false },
                    { data: 'Date', name: 'Date', visible: false }
                ],
                rowGroup: {
                    dataSrc: ['employee_name','Date'],
                    startRender: function (rows, group, level) {
                        if(level === 0){
                            const groupData = rows.data();
                            const firstRow = groupData[0];
                            var groupId = group.replace(/\s+/g, '_');
                            var header_group = `
                                <tr class="group-header-row employee-group" data-group="${groupId}" data-group-name="${group}">
                                    <th class="merged-header text-left" colspan="3" style="background:#f8f9fa;color: #495057;">Branch: ${firstRow.branch_name || 'N/A'}</th>
                                    <th class="merged-header text-left" colspan="7" style="background:#f8f9fa;color: #495057;">Employee Name: ${group} | Employee ID: ${firstRow.EmployeeID || 'N/A'}</th>
                                    <th class="merged-header text-left" colspan="3" style="background:#f8f9fa;color: #495057;">Department: ${firstRow.department_name || 'N/A'}</th>
                                    <th class="merged-header text-left" colspan="3" style="background:#f8f9fa;color: #495057;">Position: ${firstRow.positions_name || 'N/A'}</th>
                                </tr>`;

                            return $(header_group);
                        }
                        else if(level === 1){
                            const groupData = rows.data();
                            const secondRow = groupData[0];
                            var groupId = secondRow.employee_name.replace(/\s+/g, '_');
                            var header_group_1 = `
                                <tr class="group-header-row group-column-headers date-group" data-group="${groupId}" data-group-name="${group}">
                                    <th class="merged-header text-left" colspan="4" style="background:#f8f9fa;color: #495057;">Date: ${group || 'N/A'}</th>
                                    <th class="merged-header text-left" colspan="8" style="background:#f8f9fa;color: #495057;">Employee Name: ${secondRow.employee_name || 'N/A'}</th>
                                    <th class="merged-header text-left" colspan="4" style="background:#f8f9fa;color: #495057;">Status: ${secondRow.AttendanceStatus || 'N/A'}</th>
                                </tr>
                                <tr class="column-header-row">
                                    <th style="width:3%;background:#f8f9fa;color: #495057;">#</th>
                                    <th style="width:8%;background:#f8f9fa;color: #495057;">Shift</th>
                                    <th style="width:9%;background:#f8f9fa;color: #495057;">Timetable</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;">Time</br>24 | 12</th>
                                    <th style="width:6%;background:#f8f9fa;color: #495057;">Type</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;" title="Duty Hour">Duty Hr.</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;" title="Working Hour Usual">Working Hr. Usual</th>
                                    <th style="width:9%;background:#f8f9fa;color: #495057;" title="Working Hour Pending/ Reject">Working Hr. Pending/ Reject</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;" title="Break Hour Usual">Break Hr. Usual</th>
                                    <th style="width:8%;background:#f8f9fa;color: #495057;" title="Break Hour Pending/ Reject">Break Hr. Pending/ Reject</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;" title="Overtime Hour Usual">Overtime Hr. Usual</th>
                                    <th style="width:8%;background:#f8f9fa;color: #495057;" title="Overtime Hour Pending/ Reject">Overtime Hr. Pending/ Reject</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;">Early Punch In</th>
                                    <th style="width:5%;background:#f8f9fa;color: #495057;">Late Punch In</th>
                                    <th style="width:7%;background:#f8f9fa;color: #495057;">Late Punch Out</th>
                                    <th style="width:7%;background:#f8f9fa;color: #495057;">Early Punch Out</th>
                                </tr>`;

                            return $(header_group_1);
                        }
                    },
                    endRender: function (rows, group, level) {
                        const groupData = rows.data();
                        var groupId = group.replace(/\s+/g, '_');
                        var intVal = function ( i ) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '')*1 :
                                typeof i === 'number' ?
                                        i : 0;
                        };
                        if(level === 0){
                            let total_duty_hr = 0;
                            let total_working_hr = 0;
                            let total_pen_working_hr = 0;
                            let total_break_hr = 0;
                            let total_pen_break_hr = 0;
                            let total_ot_hr = 0;
                            let total_pen_ot_hr = 0;
                            let total_early_pi = 0;
                            let total_late_pi = 0;
                            let total_late_po = 0;
                            let total_early_po = 0;

                            var uniqueCombinations = new Set();
                            var uniqueRows = [];
                            groupData.each(function(row) {
                                // Create a unique key using Date and Timetable ID
                                var key = (row.Date || '') + '|' + (row.timetable_id || '');
                                
                                // Only process if this combination hasn't been seen before
                                if (!uniqueCombinations.has(key)) {
                                    uniqueCombinations.add(key);
                                    uniqueRows.push(row);
                                }
                            });

                            uniqueRows.forEach(function(row) {
                                total_duty_hr += parseFloat(row.WorkTime) || 0;
                                total_working_hr += parseFloat(row.WorkingTimeAmount) || 0;
                                total_pen_working_hr += parseFloat(row.WorkHourPending) || 0;
                                total_break_hr += parseFloat(row.BreakTimeAmount) || 0;
                                total_pen_break_hr += parseFloat(row.BreakHourPending) || 0;
                                total_ot_hr += parseFloat(row.TotalOvertimeAmount) || 0;
                                total_pen_ot_hr += parseFloat(row.OvertimePending) || 0;
                                total_early_pi += parseFloat(row.BeforeOnDutyTimeAmount) || 0;
                                total_late_pi += parseFloat(row.LateCheckInTimeAmount) || 0;
                                total_late_po += parseFloat(row.AfterOffDutyTimeAmount) || 0;
                                total_early_po += parseFloat(row.EarlyCheckOutTimeAmount) || 0;
                            });

                            var total_merged_row = `
                                <tr class="group-footer-row" data-group="${groupId}" data-group-name="${group}">
                                    <td colspan="5" class="report-total-footer">Total of ${group}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_duty_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_working_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_pen_working_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_break_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_pen_break_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_ot_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_pen_ot_hr)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_early_pi)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_late_pi)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_late_po)}</td>
                                    <td class="report-total-footer text-left">${minutesToHHMMFn(total_early_po)}</td>
                                </tr>`;
                            return $(total_merged_row);   
                        }
                        // else if(level === 1){
                        //     var total_merged_row_1 = `<tr class="group-footer-row" data-group="${groupId}" data-group-name="${group}"><td colspan="16" class="report-total-footer">Total of ${group}:</td></tr>`;
                        //     return "";
                        //     //return $(total_merged_row_1);   
                        // }
                        
                    }
                },
                drawCallback: function(settings) {
                    var api = this.api();
                    var currentIndex = 1;
                    var currentGroup = null;
                    api.rows({ page: 'current', search: 'applied' }).every(function() {
                        var rowData = this.data();
                        if (rowData) {
                            var group = rowData['employee_name','Date'];
                            if (group !== currentGroup) {
                                currentIndex = 1; // Reset index for a new group
                                currentGroup = group;
                            }
                            $(this.node()).find('td:first').text(currentIndex++);
                        }
                    }); 
                },
                initComplete: function () {
                    $("#exportdiv").show();
                    $('#attendance_report_tbl_div').show();
                    unblockPage(cardSection);
                    report_table.columns.adjust();
                    mergeWithinDateGroups(report_table, [1,2,5,6,7,8,9,10,11,12,13,14,15]);
                }
            });
        }

        //-----Start print and export------
        $('#printtable').click(function() {
            try {
                // Get filter values
                var branch_name = "";
                $("#branch :selected").each(function() {
                    branch_name += this.text+", ";
                });
                branch_name = branch_name.replace(/,\s*$/, ""); // Remove trailing comma

                let range = $('#range').val();
                let calendar_type = $('#calendarType').val();
                var page_title = "Detailed Attendance Report";

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('landscape', 'mm', 'a4');

                const company_name = $("#info_company_name").val();
                doc.autoTable({
                    startY: 2,
                    theme: 'plain',
                    showHead: 'firstPage',
                    styles: { lineWidth: 0, fontSize: 12 },
                    columnStyles: { 0: { cellWidth: 50 }, 1: { cellWidth: 50 }, 2: { cellWidth: 50 } },
                    body: [
                        [{ 
                            content: company_name, 
                            colSpan: 3, 
                            styles: { halign: 'center', fontStyle: 'bold', fontSize: 20 } 
                        }]
                    ]
                });

                doc.autoTable({ 
                    html: '#company_info_tbl',
                    startY: doc.lastAutoTable.finalY + 0,      // Y position to start the table
                    margin: { top: 1, left: 1, right: 1, bottom: 1 },
                    styles: { fontSize: 8, cellPadding: 0.6, halign: 'left', valign: 'middle' },
                    bodyStyles: { fillColor: [255, 255, 255] },
                    columnStyles: { 
                        0: { cellWidth: 13 }, 
                        1: { cellWidth: 137,fontStyle: 'bold' }, 
                        2: { cellWidth: 13 }, 
                        3: { cellWidth: 137,fontStyle: 'bold' }, 
                    }, // specific columns
                    theme: 'plain',  // 'striped', 'grid', 'plain'
                    showHead: 'firstPage', // 'never', 'firstPage', 'everyPage'
                    tableWidth: 'auto',     // 'auto', 'wrap', numeric value
                    pageBreak: 'auto',      // 'auto', 'avoid', 'always'
                });

                const companyTableEndY = doc.lastAutoTable.finalY + 1;
                const pageWidth = doc.internal.pageSize.getWidth();
                doc.line(0, companyTableEndY, pageWidth , companyTableEndY);

                const totalPagesExp = "{total_pages_count_string}";
                
                let bodyData = [];
                let colspanMap = []; // Store colspan information with column positions
                let cellStyles = []; // Store cell styling information
                let headers = [];

                const marginTop = 43; // Enough for title + header lines

                // Get headers (handling colspan for headers)
                $("#detailed_attendance_report thead tr").each(function () {
                    let rowData = [];
                    let headerMerge = []; // Store merge info for headers

                    $(this).find("th").each(function (colIndex) {
                        let colspan = parseInt($(this).attr("colspan")) || 1;
                        let text = $(this).text().trim();

                        rowData.push({ content: text, colSpan: colspan }); // Use colSpan key

                        if (colspan > 1) {
                            headerMerge.push({
                                col: colIndex,
                                colspan: colspan,
                            });
                        }
                    });
                    headers.push(rowData);
                });

                // Process body data and build colspan map and styles
                $("#detailed_attendance_report tbody tr").each(function (rowIndex) {
                    let rowData = [];
                    let rowColspanInfo = [];
                    let rowCellStyles = [];
                    let currentCol = 0;
                    
                    $(this).find("td, th").each(function () {
                        let text = $(this).text().trim();
                        let colspan = parseInt($(this).attr("colspan")) || 1;
                        let isTh = $(this).is("th");
                        
                        rowData.push(text);
                        
                        // Store colspan information with actual column positions
                        rowColspanInfo.push({
                            startCol: currentCol,
                            endCol: currentCol + colspan - 1,
                            colspan: colspan,
                            text: text,
                            isTh: isTh
                        });
                        
                        // Store styling information
                        rowCellStyles.push({
                            startCol: currentCol,
                            endCol: currentCol + colspan - 1,
                            colspan: colspan,
                            isTh: isTh,
                            text: text
                        });
                        
                        // Add empty cells for colspan
                        for (let i = 1; i < colspan; i++) {
                            rowData.push("");
                        }
                        
                        currentCol += colspan;
                    });
            
                    if (rowData.length > 0) {
                        bodyData.push(rowData);
                        colspanMap.push(rowColspanInfo);
                        cellStyles.push(rowCellStyles);
                    }
                });

                // Check if there's actual data
                if (bodyData.length === 0) {
                    toastrMessage('error', "No data available for the selected criteria", "Error");
                    return;
                }

                // Add title
                doc.setFontSize(14);
                doc.setFont("helvetica", "bold");
                doc.text(page_title, doc.internal.pageSize.width / 2, 35, { align: "center" });

                // Add metadata in two columns
                doc.setFontSize(8);
                let yPosition = 40;

                // Left column
                if (range) {
                    doc.setFont("helvetica", "normal");
                    doc.text("Date Range: ", 14, yPosition);
                    doc.setFont("helvetica", "bold");
                    doc.text(`${range} (${calendar_type})`, 14 + doc.getTextWidth("Date Range: "), yPosition);
                }

                // Right column
                let rightX = doc.internal.pageSize.width - 70;
                let rightY = 40;

                if (branch_name) {
                    doc.setFont("helvetica", "normal");
                    doc.text("Branch: ", rightX, rightY);
                    doc.setFont("helvetica", "bold");
                    doc.text(branch_name, rightX + doc.getTextWidth("Branch: "), rightY);
                    rightY += 5;
                }

                // Set yPosition for table after both columns
                let finalYPosition = Math.max(yPosition, rightY) + 5;

                // Generate table with colspan handling and styling
                doc.autoTable({
                    html: '#detailed_attendance_report',
                    useCss: true, // Important: reads actual CSS from your HTML table
                    showHead:false,
                    theme: "grid",
                    startY: marginTop, // Ensures first table starts below the header
                    //showHead: 'firstPage', // only on first page
                    showFoot: 'lastPage', // only on last page
                    styles: {
                        fontSize: 8,
                        cellPadding: 0.5,
                        overflow: "linebreak",
                        valign: "middle",
                        halign: "center",
                        lineWidth: 0.1,
                        lineColor: [0, 0, 0],
                        textColor: [0, 0, 0],
                    },
                    
                    footStyles: {
                        fontSize: 9,
                        fillColor: [255, 255, 255],  // A bit darker gray than head
                        textColor: [0, 0, 0],
                        halign: 'center', // default center alignment in footer
                    },
                    margin: { top: 1, left: 1, right: 1 },
                    didParseCell: function (data) {
                        if (data.section === 'foot' && data.column.index === 0) {
                            data.cell.styles.halign = 'right';
                        }
                    },
                    didDrawPage: function (data) {
                        const pageCount = doc.internal.getNumberOfPages();
                        const pageWidth = doc.internal.pageSize.getWidth();
                        const pageHeight = doc.internal.pageSize.getHeight();

                        doc.setFontSize(8);
                        doc.setFont("helvetica", "normal");
                        doc.text(`Page ${data.pageNumber} of ${totalPagesExp}`, pageWidth + 25, pageHeight - 3, {
                            align: "right"
                        });

                        doc.text(`Printed on: ${getDateTimeTZ('Africa/Addis_Ababa')}`, 5, pageHeight - 3);

                        // Thin separator line (just above the bottom margin)
                        doc.setDrawColor(0); // Black
                        doc.setLineWidth(0.1); // Thin line
                        doc.line(1, pageHeight - 7, pageWidth - 1, pageHeight - 7); // From (x1, y1) to (x2, y2)
                    }
                });

                if (typeof doc.putTotalPages === 'function') {
                    doc.putTotalPages(totalPagesExp);
                }

                if (typeof doc.putTotalPages === 'function') {
                    doc.putTotalPages(totalPagesExp);
                }

                const blob = doc.output("blob");
                const blobUrl = URL.createObjectURL(blob);

                // Open blank popup first
                const printWindow = window.open('about:blank', '_blank', 'width=1400,height=800,top=100,left=100');

                if (printWindow) {
                    // Create iframe inside the blank popup
                    printWindow.document.write(`<iframe style="width:100%;height:100%;" src="${blobUrl}"></iframe>`);
                    printWindow.document.close();
                    
                    // Auto-print when iframe loads
                    printWindow.onload = function() {
                        setTimeout(function() {
                            const iframe = printWindow.document.querySelector('iframe');
                            if (iframe) {
                                iframe.onload = function() {
                                    setTimeout(function() {
                                        iframe.contentWindow.print();
                                    }, 500);
                                };
                            }
                        }, 500);
                    };
                    
                    // Clean up
                    setTimeout(function() {
                        URL.revokeObjectURL(blobUrl);
                    }, 10000);
                } else {
                    toastrMessage('error', "Please allow popups!", "Error");
                }
                
            } catch (error) {
                toastrMessage('error', "Error generating PDF: " + error.message, "Error");
            }
        });

        $('#downloadtopdf').click(function() {
            try {
                // Get filter values
                var branch_name = "";
                $("#branch :selected").each(function() {
                    branch_name += this.text+", ";
                });
                branch_name = branch_name.replace(/,\s*$/, ""); // Remove trailing comma

                let range = $('#range').val();
                let calendar_type = $('#calendarType').val();
                var page_title = "Detailed Attendance Report";

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('landscape', 'mm', 'a4');

                const company_name = $("#info_company_name").val();
                doc.autoTable({
                    startY: 2,
                    theme: 'plain',
                    showHead: 'firstPage',
                    styles: { lineWidth: 0, fontSize: 12 },
                    columnStyles: { 0: { cellWidth: 50 }, 1: { cellWidth: 50 }, 2: { cellWidth: 50 } },
                    body: [
                        [{ 
                            content: company_name, 
                            colSpan: 3, 
                            styles: { halign: 'center', fontStyle: 'bold', fontSize: 20 } 
                        }]
                    ]
                });

                doc.autoTable({ 
                    html: '#company_info_tbl',
                    startY: doc.lastAutoTable.finalY + 0,      // Y position to start the table
                    margin: { top: 1, left: 1, right: 1, bottom: 1 },
                    styles: { fontSize: 8, cellPadding: 0.6, halign: 'left', valign: 'middle' },
                    bodyStyles: { fillColor: [255, 255, 255] },
                    columnStyles: { 
                        0: { cellWidth: 13 }, 
                        1: { cellWidth: 137,fontStyle: 'bold' }, 
                        2: { cellWidth: 13 }, 
                        3: { cellWidth: 137,fontStyle: 'bold' }, 
                    }, // specific columns
                    theme: 'plain',  // 'striped', 'grid', 'plain'
                    showHead: 'firstPage', // 'never', 'firstPage', 'everyPage'
                    tableWidth: 'auto',     // 'auto', 'wrap', numeric value
                    pageBreak: 'auto',      // 'auto', 'avoid', 'always'
                });

                const companyTableEndY = doc.lastAutoTable.finalY + 1;
                const pageWidth = doc.internal.pageSize.getWidth();
                doc.line(0, companyTableEndY, pageWidth , companyTableEndY);

                const totalPagesExp = "{total_pages_count_string}";
                
                let bodyData = [];
                let colspanMap = []; // Store colspan information with column positions
                let cellStyles = []; // Store cell styling information
                let headers = [];

                const marginTop = 43; // Enough for title + header lines

                // Get headers (handling colspan for headers)
                $("#detailed_attendance_report thead tr").each(function () {
                    let rowData = [];
                    let headerMerge = []; // Store merge info for headers

                    $(this).find("th").each(function (colIndex) {
                        let colspan = parseInt($(this).attr("colspan")) || 1;
                        let text = $(this).text().trim();

                        rowData.push({ content: text, colSpan: colspan }); // Use colSpan key

                        if (colspan > 1) {
                            headerMerge.push({
                                col: colIndex,
                                colspan: colspan,
                            });
                        }
                    });
                    headers.push(rowData);
                });

                // Process body data and build colspan map and styles
                $("#detailed_attendance_report tbody tr").each(function (rowIndex) {
                    let rowData = [];
                    let rowColspanInfo = [];
                    let rowCellStyles = [];
                    let currentCol = 0;
                    
                    $(this).find("td, th").each(function () {
                        let text = $(this).text().trim();
                        let colspan = parseInt($(this).attr("colspan")) || 1;
                        let isTh = $(this).is("th");
                        
                        rowData.push(text);
                        
                        // Store colspan information with actual column positions
                        rowColspanInfo.push({
                            startCol: currentCol,
                            endCol: currentCol + colspan - 1,
                            colspan: colspan,
                            text: text,
                            isTh: isTh
                        });
                        
                        // Store styling information
                        rowCellStyles.push({
                            startCol: currentCol,
                            endCol: currentCol + colspan - 1,
                            colspan: colspan,
                            isTh: isTh,
                            text: text
                        });
                        
                        // Add empty cells for colspan
                        for (let i = 1; i < colspan; i++) {
                            rowData.push("");
                        }
                        
                        currentCol += colspan;
                    });
            
                    if (rowData.length > 0) {
                        bodyData.push(rowData);
                        colspanMap.push(rowColspanInfo);
                        cellStyles.push(rowCellStyles);
                    }
                });

                // Check if there's actual data
                if (bodyData.length === 0) {
                    toastrMessage('error', "No data available for the selected criteria", "Error");
                    return;
                }

                // Add title
                doc.setFontSize(14);
                doc.setFont("helvetica", "bold");
                doc.text(page_title, doc.internal.pageSize.width / 2, 35, { align: "center" });

                // Add metadata in two columns
                doc.setFontSize(8);
                let yPosition = 40;

                // Left column
                if (range) {
                    doc.setFont("helvetica", "normal");
                    doc.text("Date Range: ", 14, yPosition);
                    doc.setFont("helvetica", "bold");
                    doc.text(`${range} (${calendar_type})`, 14 + doc.getTextWidth("Date Range: "), yPosition);
                }

                // Right column
                let rightX = doc.internal.pageSize.width - 70;
                let rightY = 40;

                if (branch_name) {
                    doc.setFont("helvetica", "normal");
                    doc.text("Branch: ", rightX, rightY);
                    doc.setFont("helvetica", "bold");
                    doc.text(branch_name, rightX + doc.getTextWidth("Branch: "), rightY);
                    rightY += 5;
                }

                // Set yPosition for table after both columns
                let finalYPosition = Math.max(yPosition, rightY) + 5;

                // Generate table with colspan handling and styling
                doc.autoTable({
                    html: '#detailed_attendance_report',
                    useCss: true, // Important: reads actual CSS from your HTML table
                    showHead:false,
                    theme: "grid",
                    startY: marginTop, // Ensures first table starts below the header
                    //showHead: 'firstPage', // only on first page
                    showFoot: 'lastPage', // only on last page
                    styles: {
                        fontSize: 8,
                        cellPadding: 0.5,
                        overflow: "linebreak",
                        valign: "middle",
                        halign: "center",
                        lineWidth: 0.1,
                        lineColor: [0, 0, 0],
                        textColor: [0, 0, 0],
                    },
                    
                    footStyles: {
                        fontSize: 9,
                        fillColor: [255, 255, 255],  // A bit darker gray than head
                        textColor: [0, 0, 0],
                        halign: 'center', // default center alignment in footer
                    },
                    margin: { top: 1, left: 1, right: 1 },
                    didParseCell: function (data) {
                        if (data.section === 'foot' && data.column.index === 0) {
                            data.cell.styles.halign = 'right';
                        }
                    },
                    didDrawPage: function (data) {
                        const pageCount = doc.internal.getNumberOfPages();
                        const pageWidth = doc.internal.pageSize.getWidth();
                        const pageHeight = doc.internal.pageSize.getHeight();

                        doc.setFontSize(8);
                        doc.setFont("helvetica", "normal");
                        doc.text(`Page ${data.pageNumber} of ${totalPagesExp}`, pageWidth + 25, pageHeight - 3, {
                            align: "right"
                        });

                        doc.text(`Exported on: ${getDateTimeTZ('Africa/Addis_Ababa')}`, 5, pageHeight - 3);

                        // Thin separator line (just above the bottom margin)
                        doc.setDrawColor(0); // Black
                        doc.setLineWidth(0.1); // Thin line
                        doc.line(1, pageHeight - 7, pageWidth - 1, pageHeight - 7); // From (x1, y1) to (x2, y2)
                    }
                });

                if (typeof doc.putTotalPages === 'function') {
                    doc.putTotalPages(totalPagesExp);
                }

                if (typeof doc.putTotalPages === 'function') {
                    doc.putTotalPages(totalPagesExp);
                }

                const fileName = `Detailed_Attendance_Report_${range}.pdf`;
                doc.save(fileName);
                
            } catch (error) {
                toastrMessage('error', "Error generating PDF: " + error.message, "Error");
            }
        });

        $("#downloatoexcel").click(function () {
            // Get filter values
            var branch_name = "";
            $("#branch :selected").each(function() {
                branch_name += this.text+", ";
            });
            branch_name = branch_name.replace(/,\s*$/, ""); // Remove trailing comma

            let range = $('#range').val();
            let calendar_type = $('#calendarType').val();

            var table = document.getElementById("detailed_attendance_report");
            var workbook = new ExcelJS.Workbook();
            var worksheet = workbook.addWorksheet("Detailed_Attendance_Report");

            // --- TITLE ROW ---
            let titleRow = worksheet.addRow(["Detailed Attendance Report"]);
            titleRow.height = 24;
            titleRow.font = { bold: true, size: 14, color: { argb: "000000" }, name: 'Montserrat' };
            titleRow.alignment = { horizontal: "center", vertical: "middle" };
            
            worksheet.mergeCells(1, 1, 1, 16); // Merge across all columns

            // --- ROW 2: METADATA & FILTERS ---
            let metaRow = worksheet.addRow([]);
            metaRow.height = 20;

            worksheet.mergeCells(2, 1, 2, 3); // A2:C2 -> Range Label
            worksheet.mergeCells(2, 4, 2, 5); // D2:E2 -> Range Value
            worksheet.mergeCells(2, 6, 2, 7); // F2:G2 -> Branch Label
            worksheet.mergeCells(2, 8, 2, 16); // H2:P2 -> Branch Value

            const range_title = worksheet.getCell(2, 1);
            range_title.value = "Range";
            range_title.alignment = { horizontal: "right", vertical: "middle" };

            const range_value = worksheet.getCell(2, 4);
            range_value.value = `${range} (${calendar_type})`;
            range_value.alignment = { horizontal: "left", vertical: "middle" };
            range_value.font = { bold: true };

            const branch_title = worksheet.getCell(2, 6);
            branch_title.value = "Branch";
            branch_title.alignment = { horizontal: "right", vertical: "middle" };

            const branch_value = worksheet.getCell(2, 8);
            branch_value.value = branch_name;
            branch_value.alignment = { horizontal: "left", vertical: "middle" };
            branch_value.font = { bold: true };

            let headerEndRow = 3;

            // Empty row spacer
            let spacerRow = worksheet.addRow([]);
            spacerRow.height = 10;
            worksheet.mergeCells(3, 1, 3, 16); 

            worksheet.views = [
                {
                    state: 'frozen',
                    ySplit: headerEndRow,
                    xSplit: 0
                }
            ];

            // --- DATA ROWS PROCESSING ---
            const data = [];
            const tbodyColspans = []; 
            const subheaderRows = []; 
            const colspanRowsIndices = []; 
            const startRow = worksheet.rowCount + 1;

            let previousWasColspan = false;

            $(`#detailed_attendance_report tbody tr`).each(function (rowIndex) {
                const row = [];
                let colPos = 1;
                let isColspanRow = false;
                const currentExcelRowIndex = startRow + rowIndex;

                $(this).find("td,th").each(function () {
                    const text = $(this).text().trim();
                    const colspan = parseInt($(this).attr("colspan")) || 1;

                    row.push(text);

                    if (colspan > 1) {
                        isColspanRow = true;
                        tbodyColspans.push({
                            row: currentExcelRowIndex,
                            startCol: colPos,
                            endCol: colPos + colspan - 1
                        });

                        for (let i = 1; i < colspan; i++) {
                            row.push("");
                        }
                    }
                    colPos += colspan;
                });

                if (isColspanRow) {
                    colspanRowsIndices.push(currentExcelRowIndex);
                }

                if (previousWasColspan && !isColspanRow) {
                    subheaderRows.push(currentExcelRowIndex);
                }
                previousWasColspan = isColspanRow;

                data.push(row);
            });

            data.forEach(row => worksheet.addRow(row));

            // --- BASE TABLE FORMATTING ---
            worksheet.eachRow(function (row, rowNumber) {
                row.eachCell(function (cell) {
                    const existingFont = cell.font || {};
                    cell.alignment = cell.alignment || { horizontal: 'center', vertical: 'middle', wrapText: true };
                    cell.border = {
                        top: { style: 'thin' },
                        left: { style: 'thin' },
                        bottom: { style: 'thin' },
                        right: { style: 'thin' }
                    };
                    cell.font = { 
                        ...existingFont, 
                        name: 'Montserrat'
                    };
                });
            });

            // Execute horizontal merges for body rows with colspans
            tbodyColspans.forEach(m => {
                try {
                    worksheet.mergeCells(m.row, m.startCol, m.row, m.endCol);
                } catch (e) {
                    // Ignore collision
                }
            });

            // --- REVERTED STYLING: COLSPAN / GROUP HEADER ROWS ---
            colspanRowsIndices.forEach(rowNum => {
                const row = worksheet.getRow(rowNum);
                row.height = 20; 
                
                for (let col = 1; col <= 16; col++) {
                    const cell = row.getCell(col);
                    const existingFont = cell.font || {};
                    
                    cell.font = { 
                        ...existingFont, 
                        bold: true, 
                        name: 'Montserrat' 
                    };
                    cell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: 'FFF2F2F2' } // Original light gray background
                    };
                    cell.border = {
                        top: { style: 'thin' },
                        left: { style: 'thin' },
                        bottom: { style: 'thin' },
                        right: { style: 'thin' }
                    };
                }
            });

            // --- REVERTED STYLING: SUB-HEADER ROWS ---
            subheaderRows.forEach(rowNum => {
                const row = worksheet.getRow(rowNum);
                row.height = 19;
                
                row.eachCell((cell) => {
                    cell.font = { bold: true, name: 'Montserrat' };
                    cell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: 'FFE8E8E8' } // Original light gray accent
                    };
                });
            });

            // --- REVERTED STYLING: FOOTER ROWS ---
            $(`#detailed_attendance_report tfoot tr`).each(function () {
                const cells = [];
                const colspans = [];
                $(this).find("td").each(function () {
                    cells.push($(this).text().trim());
                    colspans.push(parseInt($(this).attr("colspan")) || 1);
                });

                const totalColumns = colspans.reduce((a, b) => a + b, 0);
                const newRow = worksheet.addRow(new Array(totalColumns).fill(""));

                let colIndex = 1;
                for (let i = 0; i < cells.length; i++) {
                    const colspan = colspans[i];
                    const text = cells[i];

                    if (colspan > 1) {
                        try {
                            worksheet.mergeCells(newRow.number, colIndex, newRow.number, colIndex + colspan - 1);
                        } catch (e) {
                            // Ignore collision
                        }
                    }
                    
                    for (let c = colIndex; c < colIndex + colspan; c++) {
                        const targetCell = worksheet.getCell(newRow.number, c);
                        targetCell.border = {
                            top: { style: 'thin' },
                            left: { style: 'thin' },
                            bottom: { style: 'thin' },
                            right: { style: 'thin' }
                        };
                        targetCell.fill = {
                            type: 'pattern',
                            pattern: 'solid',
                            fgColor: { argb: 'FFF2F2F2' }
                        };
                    }

                    const cell = worksheet.getCell(newRow.number, colIndex);
                    cell.value = text;
                    cell.alignment = colspan > 1 ? { horizontal: 'right', vertical: 'middle' } : { horizontal: 'center', vertical: 'middle' };
                    cell.font = { 
                        bold: true,
                        size: 11,
                        name: 'Montserrat'
                    };
                    colIndex += colspan;
                }
            });

            // --- COMPACT COLUMN WIDTHS WITH INCREASED 5TH & 16TH COLUMNS ---
            worksheet.columns.forEach((column) => {
                let maxLength = 8;
                column.eachCell({ includeEmpty: true }, (cell) => {
                    let cellValue = cell.value ? cell.value.toString() : '';
                    if (cellValue.length > maxLength) {
                        maxLength = cellValue.length;
                    }
                });
                column.width = Math.min(maxLength + 2, 14); 
            });

            worksheet.getColumn(1).width = 5;  
            worksheet.getColumn(2).width = 12; 
            worksheet.getColumn(3).width = 14; 
            worksheet.getColumn(4).width = 16; 
            worksheet.getColumn(5).width = 22; // Increased width for 5th column
            worksheet.getColumn(6).width = 16; 

            for (let c = 7; c <= 15; c++) {
                worksheet.getColumn(c).width = 11;
            }
            worksheet.getColumn(16).width = 18; // Increased width for 16th column

            // --- DYNAMIC AUTO-FIT ROW HEIGHT (EXCLUDING MERGED COLSPAN ROWS) ---
            function autoFitRowHeights(worksheet) {
                const baseLineHeight = 14; 
                const basePadding = 6;      

                worksheet.eachRow((row, rowNumber) => {
                    if (rowNumber <= 3 || colspanRowsIndices.includes(rowNumber)) return;

                    let maxLines = 1;

                    row.eachCell({ includeEmpty: false }, (cell) => {
                        if (!cell.value) return;

                        const colWidth = worksheet.getColumn(cell.col).width || 12;
                        const cellText = cell.value.toString();

                        const splitLines = cellText.split(/\r\n|\r|\n/);

                        let totalCalculatedLines = 0;
                        splitLines.forEach(line => {
                            const linesForThisString = Math.ceil(line.length / Math.max(colWidth - 1, 1));
                            totalCalculatedLines += (linesForThisString || 1);
                        });

                        if (totalCalculatedLines > maxLines) {
                            maxLines = totalCalculatedLines;
                        }
                    });

                    row.height = Math.max(18, (maxLines * baseLineHeight) + basePadding);
                });
            }

            autoFitRowHeights(worksheet);

            // === Hierarchical Merge Function ===
            function mergeByColumnsHierarchically(data, startRow, worksheet) {
                const totalRows = data.length || 0;
                const col1Merges = [];

                const safeMerge = (fromR, fromC, toR, toC) => {
                    try {
                        worksheet.mergeCells(fromR, fromC, toR, toC);
                    } catch (e) {
                        // Ignore collision
                    }
                };

                let mergeStart = 0;
                for (let row = 1; row < totalRows; row++) {
                    const current = data[row][1];
                    const previous = data[row - 1][1];

                    if (current !== previous) {
                        if (row - 1 > mergeStart) {
                            const fromRow = startRow + mergeStart;
                            const toRow = startRow + row - 1;
                            safeMerge(fromRow, 2, toRow, 2);
                            col1Merges.push([mergeStart, row - 1]);
                        }
                        mergeStart = row;
                    }
                }

                if (totalRows - 1 > mergeStart) {
                    const fromRow = startRow + mergeStart;
                    const toRow = startRow + totalRows - 1;
                    safeMerge(fromRow, 2, toRow, 2);
                    col1Merges.push([mergeStart, totalRows - 1]);
                }

                for (let colIndex = 2; colIndex <= 3; colIndex++) {
                    for (const [parentStart, parentEnd] of col1Merges) {
                        let childMergeStart = parentStart;
                        for (let row = parentStart + 1; row <= parentEnd; row++) {
                            const current = data[row][colIndex];
                            const previous = data[row - 1][colIndex];
                            const parentMatch = data[row][colIndex - 1] === data[row - 1][colIndex - 1];

                            if (current !== previous || !parentMatch) {
                                if (row - 1 > childMergeStart) {
                                    const fromRow = startRow + childMergeStart;
                                    const toRow = startRow + row - 1;
                                    safeMerge(fromRow, colIndex + 1, toRow, colIndex + 1);
                                }
                                childMergeStart = row;
                            }
                        }

                        if (parentEnd > childMergeStart) {
                            const fromRow = startRow + childMergeStart;
                            const toRow = startRow + parentEnd;
                            safeMerge(fromRow, colIndex + 1, toRow, colIndex + 1);
                        }
                    }
                }

                for (let colIndex = 5; colIndex < 16; colIndex++) {
                    const colNumber = colIndex + 1;
                    for (const [rowStart, rowEnd] of col1Merges) {
                        if (rowEnd > rowStart) {
                            const fromRow = startRow + rowStart;
                            const toRow = startRow + rowEnd;
                            safeMerge(fromRow, colNumber, toRow, colNumber);
                        }
                    }
                }
            }

            mergeByColumnsHierarchically(data, startRow, worksheet);

            workbook.xlsx.writeBuffer().then((data) => {
                var blob = new Blob([data], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                saveAs(blob, `Detailed_Attendance_Report_${range}.xlsx`);
            });
        });
        //-----End print and export------

        function getSelectedBranchFn(){
            var selected_branch = [];
            $("#branch :selected").each(function() {
                selected_branch.push($(this).val());
            });
            return selected_branch;
        }

        $('#branch').change(function() { 
            var selected_branch_id = getSelectedBranchFn();
            var department_default = $('#default_department');
            var department_option = $('#department');
            var department = department_default.find('option');
            var data_id = department.data('branchid');

            var clonedOptions = 0;
            department_option.empty();
            $('#position').empty().selectpicker('refresh');
            $('#employee').empty().selectpicker('refresh');
            department_default.find('option').each(function() {
                var option = $(this);
                var branch_id = option.data('branchid');
                var department_id = option.val();
                var department_name = option.text();

                if (department_id === '') return;

                if (selected_branch_id.includes(String(branch_id))) {
                    department_option.append(`<option data-branchid="${branch_id}" value="${department_id}">${department_name}</option>`);
                    clonedOptions++;
                }
            });

            $('#department').selectpicker('refresh');
            $("#branch-error").html("");
        });

        function getSelectedDepartmentFn(){
            var selected_branch_department = [];
            $("#department :selected").each(function() {
                var option = $(this);
                var branchdep = `${option.data('branchid')}${option.val()}`;
                selected_branch_department.push(branchdep);
            });
            return selected_branch_department;
        }

        $('#department').change(function() { 
            var selected_branch_dep = getSelectedDepartmentFn();
            var position_default = $('#default_position');
            var position_option = $('#position');
            var position = position_default.find('option');
            var data_id = position.data('branch_department');

            var clonedOptions = 0;
            position_option.empty();
            position_default.find('option').each(function() {
                var option = $(this);
                var branch_dep = option.data('branch_department');
                var position_id = option.val();
                var position_name = option.text();

                if (position_id === '') return;

                if (selected_branch_dep.includes(String(branch_dep))) {
                    position_option.append(`<option data-branch_department="${branch_dep}" value="${position_id}">${position_name}</option>`);
                    clonedOptions++;
                }
            });

            $('#position').selectpicker('refresh');
            $("#department-error").html("");
        });

        function getSelectedPositionFn(){
            var selected_branch_department_position = [];
            $("#position :selected").each(function() {
                var option = $(this);
                var branchdep = `${option.data('branch_department')}${option.val()}`;
                selected_branch_department_position.push(branchdep);
            });
            return selected_branch_department_position;
        }

        $('#position').change(function() { 
            var selected_branch_dep_pos = getSelectedPositionFn();
            var employee_default = $('#default_employee');
            var employee_option = $('#employee');
            var employee = employee_default.find('option');
            var data_id = employee.data('branch_department_position');

            var clonedOptions = 0;
            employee_option.empty();
            employee_default.find('option').each(function() {
                var option = $(this);
                var branch_dep_pos = option.data('branch_department_position');
                var employee_id = option.val();
                var employee_name = option.text();

                if (employee_id === '') return;

                if (selected_branch_dep_pos.includes(String(branch_dep_pos))) {
                    employee_option.append(`<option data-branch_department_position="${branch_dep_pos}" value="${employee_id}">${employee_name}</option>`);
                    clonedOptions++;
                }
            });

            $('#employee').selectpicker('refresh');
            $("#position-error").html("");
        });

        $('#employee').change(function() { 
            $("#employee-error").html("");
        });

        $(document).on('show.bs.collapse hide.bs.collapse', '.collapse', function (e) {
            e.stopPropagation();
            const collapse = $(this);
            const container = collapse.closest('.card, .modal-content, .row');
            const infoTarget = container.find('.parameter_header_info');
            const collapseId = collapse.attr('id');
            const trigger = $(`[data-target="#${collapseId}"], [data-bs-target="#${collapseId}"]`);

            const isOpening = e.type === 'show';

            $('.toggle-text-label').html(isOpening ? 'Collapse' : 'Expand');
            $('.collapse-icon').html(isOpening ? '<i class="fas text-secondary fa-minus-circle"></i>' : '<i class="fas text-secondary fa-plus-circle"></i>');

            if (isOpening) {
                const originalHeader = "";
                infoTarget.html(originalHeader);
            } 
            else {
                var branch_name = "";
                
                $("#branch :selected").each(function() {
                    branch_name += this.text + ", ";
                });
                
                branch_name = branch_name.replace(/,\s*$/, ""); // Remove trailing comma

                let range = $('#range').val();
                let calendar_type = $('#calendarType').val();

                const report_parameter = `
                    Date Range: <b>${range} <i>(${calendar_type})</i></b>,
                    Branch: <b>${branch_name}</b>`;

                infoTarget.html(report_parameter);
            }
        });

        function hexToRgbFn(hex) {
            hex = hex.replace('#', '');
            const r = parseInt(hex.substring(0, 2), 16);
            const g = parseInt(hex.substring(2, 4), 16);
            const b = parseInt(hex.substring(4, 6), 16);
            return [r, g, b];
        }
        
        function getDateTimeTZ(timezone) {
            const now = new Date();

            const parts = new Intl.DateTimeFormat('en-US', {
                timeZone: timezone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            }).formatToParts(now);

            const map = {};
            parts.forEach(p => map[p.type] = p.value);

            return `${map.year}-${map.month}-${map.day} @ ${map.hour}:${map.minute}:${map.second} ${map.dayPeriod}`;
        }

        function minutesToHHMMFn(minutes) {
            if (!minutes || isNaN(minutes)) return '0H,0M';
            const hours = Math.floor(minutes / 60);
            const mins = Math.round(minutes % 60);
            return String(hours).padStart(1, '0') + 'H,' + String(mins).padStart(1, '0') + 'M';
        }

        function formatDurationFn(value) {
            if (!value) return '0H,0M';
    
            // Clean up the value first
            var cleaned = value.replace(/\b0+/g, '');
            
            // Extract hours and minutes
            var match = cleaned.match(/(\d*)H,?(\d*)M?/);
            if (!match) {
                // Try "HH:MM" format
                match = value.match(/(\d{2}):(\d{2})/);
                if (!match) return value;
            }
            
            var hours = match[1] && match[1] !== '' ? parseInt(match[1]) : 0;
            var minutes = match[2] && match[2] !== '' ? parseInt(match[2]) : 0;
            
            return hours + 'H,' + minutes + 'M';
        }

        function mergeWithinDateGroups(table, columnsToMerge) {
            if (!Array.isArray(columnsToMerge)) {
                columnsToMerge = [columnsToMerge];
            }
            
            console.log('=== MERGE WITHIN DATE GROUPS ===');
            console.log('Columns to merge:', columnsToMerge);
            
            // Find all date group headers
            var $dateGroups = $('tr.date-group');
            console.log('Found ' + $dateGroups.length + ' date groups');
            
            if ($dateGroups.length === 0) {
                console.log('No date groups found!');
                return;
            }
            
            // Process each date group
            $dateGroups.each(function(index) {
                var $dateHeader = $(this);
                var groupId = $dateHeader.data('group');
                console.log('Processing date group: ' + groupId);
                
                // Find all rows between this date header and the next date header or employee footer
                var $rows = [];
                var $currentRow = $dateHeader.next();
                
                // Skip column header row
                if ($currentRow.hasClass('column-header-row')) {
                    $currentRow = $currentRow.next();
                }
                
                // Collect all data rows until we hit another date header or employee footer
                while ($currentRow.length > 0) {
                    // Stop if we hit another date header or employee footer
                    if ($currentRow.hasClass('date-group') || 
                        $currentRow.hasClass('group-footer-row') ||
                        $currentRow.hasClass('group-header-row') && $currentRow.hasClass('employee-group')) {
                        break;
                    }
                    
                    // Skip column header rows
                    if ($currentRow.hasClass('column-header-row')) {
                        $currentRow = $currentRow.next();
                        continue;
                    }
                    
                    $rows.push($currentRow);
                    $currentRow = $currentRow.next();
                }
                
                console.log('Found ' + $rows.length + ' data rows in this date group');
                
                if ($rows.length < 2) {
                    return;
                }
                
                // Reset all cells in this group first
                $rows.forEach(function($row) {
                    $row.find('td').each(function() {
                        $(this).removeAttr('rowspan').show();
                    });
                });
                
                // Get data from rows
                var rowsData = [];
                $rows.forEach(function($row) {
                    var rowData = [];
                    var $cells = $row.find('td');
                    for (var i = 0; i < $cells.length; i++) {
                        rowData.push($($cells[i]).text().trim());
                    }
                    rowsData.push(rowData);
                });
                
                // Find consecutive identical rows within this date group only
                var i = 0;
                var mergedCount = 0;
                
                while (i < rowsData.length) {
                    var j = i + 1;
                    var count = 1;
                    
                    // Check if rows are identical
                    while (j < rowsData.length) {
                        var identical = true;
                        var row1 = rowsData[i];
                        var row2 = rowsData[j];
                        
                        // Only compare specified columns
                        for (var c = 0; c < columnsToMerge.length; c++) {
                            var colIdx = columnsToMerge[c];
                            if (colIdx < row1.length && colIdx < row2.length) {
                                // Skip empty values - only merge non-empty
                                if (row1[colIdx] === '' || row2[colIdx] === '') {
                                    // If both are empty, they match
                                    if (row1[colIdx] === '' && row2[colIdx] === '') {
                                        continue;
                                    }
                                    identical = false;
                                    break;
                                }
                                if (row1[colIdx] !== row2[colIdx]) {
                                    identical = false;
                                    break;
                                }
                            }
                        }
                        
                        if (identical) {
                            count++;
                            j++;
                        } else {
                            break;
                        }
                    }
                    
                    if (count > 1) {
                        console.log('Merging ' + count + ' rows starting at ' + i + ' in date group');
                        mergedCount++;
                        
                        // Apply merge for each column
                        for (var c = 0; c < columnsToMerge.length; c++) {
                            var colIdx = columnsToMerge[c];
                            var $firstRow = $($rows[i]);
                            var $firstCell = $($firstRow.find('td')[colIdx]);
                            
                            if ($firstCell.length && $firstCell.text().trim() !== '') {
                                $firstCell.attr('rowspan', count);
                                
                                for (var k = i + 1; k < i + count; k++) {
                                    var $hideRow = $($rows[k]);
                                    var $hideCell = $($hideRow.find('td')[colIdx]);
                                    if ($hideCell.length) {
                                        $hideCell.hide();
                                    }
                                }
                            }
                        }
                    }
                    
                    i = j;
                }
                
                console.log('Date group: ' + mergedCount + ' merges applied');
            });
            
            console.log('=== MERGE COMPLETE ===');
        }
    </script>
@endsection