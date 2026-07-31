@extends('layout.app1')
@section('title')
@endsection
@section('content')
@can('General-Attendance-Report-View')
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
                                        <div id="employeeStickyHeader"></div>
                                        <div id="attendance_report_tbl_div" class="table-responsive fit-content mt-0" style="width:99%; margin-left:0.5%;display:none;">
                                            
                                            <table id="detailed_attendance_report" class="report-dt table-bordered table-hover table-sm dt-responsive mb-0" style="width: 100%;">
                                                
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



        function setFocus() {
            $(('#detailed_attendance_report > tbody > tr')[gblIndex]).addClass('selected');
        }

        $('#detailed_attendance_report tbody').on('click', 'tr', function () {
            $('#detailed_attendance_report tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
        });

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

        (function($) {
            $.fn.dataTable.ext.mergeCells = function(table, columnIndices) {
                // Ensure columnIndices is an array
                if (!Array.isArray(columnIndices)) {
                    columnIndices = [columnIndices];
                }
                
                var settings = table.settings()[0];
                
                function mergeCells() {
                    // Reset all cells in the specified columns first
                    columnIndices.forEach(function(colIdx) {
                        table.rows().every(function(rowIdx) {
                            var cell = table.cell(rowIdx, colIdx).node();
                            $(cell).removeAttr('rowspan').show();
                        });
                    });
                    
                    // Get data for all specified columns
                    var rowData = [];
                    table.rows({order: 'applied'}).every(function(rowIdx) {
                        var row = [];
                        columnIndices.forEach(function(colIdx) {
                            var cell = table.cell(rowIdx, colIdx).node();
                            row.push($(cell).text().trim());
                        });
                        rowData.push(row);
                    });
                    
                    // Process each column
                    columnIndices.forEach(function(colIdx, idx) {
                        var mergeGroups = [];
                        var i = 0;
                        
                        while (i < rowData.length) {
                            var j = i + 1;
                            var count = 1;
                            
                            while (j < rowData.length) {
                                // Check if current column value matches
                                var currentColMatch = (rowData[i][idx] === rowData[j][idx]);
                                
                                // If there are previous columns, check if they also match
                                var prevColsMatch = true;
                                for (var k = 0; k < idx; k++) {
                                    if (rowData[i][k] !== rowData[j][k]) {
                                        prevColsMatch = false;
                                        break;
                                    }
                                }
                                
                                if (prevColsMatch && currentColMatch) {
                                    count++;
                                    j++;
                                } else {
                                    break;
                                }
                            }
                            
                            mergeGroups.push({start: i, count: count});
                            i = j;
                        }
                        
                        // Apply rowspans for this column
                        mergeGroups.forEach(function(group) {
                            if (group.count > 1) {
                                var firstCell = table.cell(group.start, colIdx).node();
                                $(firstCell).attr('rowspan', group.count);
                                
                                for (var k = group.start + 1; k < group.start + group.count; k++) {
                                    var cellToHide = table.cell(k, colIdx).node();
                                    $(cellToHide).hide();
                                }
                            }
                        });
                    });
                }
                
                // Attach to draw event
                table.on('draw', function() {
                    mergeCells();
                });
                
                // Initial merge
                setTimeout(function() {
                    mergeCells();
                }, 100);
                
                // Return the table for chaining
                return table;
            };
        })(jQuery);

     
        function fetchDetailedAttendaceReportFn() {
            gblIndex = -1;
            $('#attendance_report_tbl_div').hide();
            $('#exportdiv').hide();

            // First, destroy any existing DataTable
            if ($.fn.DataTable.isDataTable('#detailed_attendance_report')) {
                $('#detailed_attendance_report').DataTable().destroy();
            }

            report_table = $("#detailed_attendance_report").DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: true,
                ordering: false,
                order: [[18, "asc"], [2, "asc"]],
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
                        // Hide the original thead
                        $('#detailed_attendance_report > thead').hide();
                        report_table.columns.adjust();
                        
                        // Force fixedHeader to work with rowGroup
                        setTimeout(function() {
                            if (report_table.fixedHeader) {
                                report_table.fixedHeader.enable();
                            }
                        }, 100);
                    },
                    error: function () {
                        unblockPage(cardSection);
                    }
                },
                columns: [
                    { data: "DT_RowIndex", name: "DT_RowIndex", width: "3%" },
                    { data: "Date", name: "Date", width: "5%" },
                    { data: "Shift", name: "Shift", width: "10%" },
                    { data: "TimetableName", name: "TimetableName", width: "12%" },
                    { data: "Time", name: "Time", width: "5%" },
                    { data: "Type", name: "Type", width: "5%" },
                    { data: "DutyHour", name: "DutyHour", width: "5%" },
                    { data: "WorkingHour", name: "WorkingHour", width: "5%" },
                    { data: "WorkingHourPending", name: "WorkingHourPending", width: "5%" },
                    { data: "BreakHour", name: "BreakHour", width: "5%" },
                    { data: "BreakHourPending", name: "BreakHourPending", width: "5%" },
                    { data: "Overtime", name: "Overtime", width: "5%" },
                    { data: "OvertimePending", name: "OvertimePending", width: "5%" },
                    { data: "EarlyPunchIn", name: "EarlyPunchIn", width: "5%" },
                    { data: "LatePunchIn", name: "LatePunchIn", width: "5%" },
                    { data: "LatePunchOut", name: "LatePunchOut", width: "5%" },
                    { data: "EarlyPunchOut", name: "EarlyPunchOut", width: "5%" },
                    { data: "AttendanceStatus", name: "AttendanceStatus", width: "5%" },
                    { data: 'employee_name', name: 'employee_name', visible: false }
                ],
                rowGroup: {
                    dataSrc: 'employee_name',
                    startRender: function (rows, group) {
                        // Create a combined header with employee name and column headers
                        return `
                            <tr>
                                <th colspan="19" class="sticky-group-title">${group}</th>
                            </tr>
                            <tr>
                                <th style="width:3%;">#</th>
                                <th style="width:5%;">Date</th>
                                <th style="width:10%;">Shift</th>
                                <th style="width:12%;">Timetable</th>
                                <th style="width:5%;">Time</br>24 | 12</th>
                                <th style="width:5%;">Type</th>
                                <th style="width:5%;">Duty Hour</th>
                                <th style="width:5%;">Working Hour Usual</th>
                                <th style="width:5%;">Working Hour Pending/ Reject</th>
                                <th style="width:5%;">Break Hour Usual</th>
                                <th style="width:5%;">Break Hour Pending/ Reject</th>
                                <th style="width:5%;">Overtime Usual</th>
                                <th style="width:5%;">Overtime Pending/ Reject</th>
                                <th style="width:5%;">Early Punch In</th>
                                <th style="width:5%;">Late Punch In</th>
                                <th style="width:5%;">Late Punch Out</th>
                                <th style="width:5%;">Early Punch Out</th>
                                <th style="width:5%;">Status</th>
                                <th style="display: none;"></th>
                            </tr>
                        `;
                    },
                    endRender: function (rows, group) {
                        return `<tr class="group-footer-row"><td colspan="19" class="group-total">Total of ${group}:</td></tr>`;
                    }
                },
                initComplete: function () {
                    $("#exportdiv").show();
                    $('#attendance_report_tbl_div').show();
                    unblockPage(cardSection);
                    report_table.columns.adjust();
                    
                    // Hide the default thead
                    $('#detailed_attendance_report > thead').hide();

                    console.warn($.fn.dataTable.version);
                    console.warn($.fn.dataTable.RowGroup.version);
                    console.warn($('#detailed_attendance_report tbody').html());


                    enableEmployeeStickyGroup(report_table);
                    
                    // Enable fixedHeader
                    // if (report_table.fixedHeader) {
                    //     report_table.fixedHeader.enable();
                    // }
                }
            });
        }

        function enableEmployeeStickyGroup(table){

            const wrapper = $(table.table().container());
            const body = wrapper.find('.dataTables_scrollBody');

            if($("#employeeStickyHeader").length===0){
                wrapper.prepend('<div id="employeeStickyHeader"></div>');
            }

            const sticky = $("#employeeStickyHeader");

            function update(){

                let currentGroup = null;

                body.find("tr.dtrg-start").each(function(){

                    const top = $(this).position().top;

                    if(top <= 0){
                        currentGroup = $(this);
                    }
                });

                if(currentGroup){

                    sticky.html(
                        "<table><tbody>"+currentGroup.prop("outerHTML")+"</tbody></table>"
                    );

                    sticky.show();
                }
            }

            body.off("scroll.employeeSticky");

            body.on("scroll.employeeSticky",update);

            update();
        }

// Add the CSS styles

        

    </script>
@endsection