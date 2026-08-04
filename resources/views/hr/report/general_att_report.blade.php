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
                            <h3 class="card-title form_title">General Attendance Report</h3>
                        </div>
                        <form id="generalAttReportForm">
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
                                            <table id="general_attendance_report" class="report-dt table-bordered table-hover table-sm dt-responsive mb-0" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width:3%;">#</th>
                                                        <th style="width:5%;">Branch</th>
                                                        <th style="width:10%;">Employee Name [ID]</th>
                                                        <th style="width:5%;">Department</th>
                                                        <th style="width:5%;">Position</th>
                                                        <th style="width:5%;">Duty Hour</th>
                                                        <th style="width:5%;">Working Hour</th>
                                                        <th style="width:5%;">Break Hour</th>
                                                        <th style="width:5%;">OT Hour</th>
                                                        <th style="width:5%;">Off Schedule Punch</th>
                                                        <th style="width:5%;">Late Punch-In</th>
                                                        <th style="width:5%;">Early Punch-Out</th>
                                                        <th style="width:5%;">Present</th>
                                                        <th style="width:5%;">Absent</th>
                                                        <th style="width:5%;">Incomplete Punch</th>
                                                        <th style="width:5%;">Holiday</th>
                                                        <th style="width:4%;">Leave</th>
                                                        <th style="width:4%;">Day Off</th>
                                                        <th style="width:5%;">Automated Punch</th>
                                                        <th style="width:5%;">Manual Punch</th>
                                                    </tr>
                                                </thead>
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
            var registerForm = $("#generalAttReportForm");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/fetchGeneralAttRep',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching general attendance report...');
                },
                success:async function(data) {
                    await fetchGeneralAttRepFn(data)
                },
                error: function() {
                    unblockPage(cardSection);
                }
            });
        });

        function fetchGeneralAttRepFn(data){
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
                fetchGeneralAttendaceReportFn();
            }
        }

        function fetchGeneralAttendaceReportFn(){
            var range;
            var branch;
            var department;
            var position;
            var employee;
            var calendarType;
            gblIndex = -1;
            $('#attendance_report_tbl_div').hide();
            $('#exportdiv').hide();
            report_table = $("#general_attendance_report").DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: true,
                fixedHeader: false,
                searchHighlight: true,
                responsive: true,
                ordering: false,
                paging: false,
                deferRender: true,
                "order": [[2, "asc"]],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-sm-3 col-md-2 col-4 pr-0 mr-0'f><'col-sm-4 col-md-2 col-4 mt-1 pr-0 mr-0'><'col-sm-4 col-md-2 col-4 mt-1'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-0 col-md-0 col-0'l><'col-sm-12 col-md-12 col-12 d-flex justify-content-center'i><'col-sm-0 col-md-0 col-0 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/fetchGeneralAtt',
                    type: 'POST',
                    data:{
                        range: $('#range').val(),
                        branch: $('#branch').val(),
                        department: $('#department').val(),
                        position: $('#position').val(),
                        employee: $('#employee').val(),
                        calendarType: $('#calendarType').val(),
                    },
                    beforeSend: function() {
                        blockPage(cardSection, 'Fetching general attendance report...');
                    },
                    complete: function() {
                        setFocus();
                        $('#general_attendance_report').DataTable().columns.adjust();
                    },
                    error: function() {
                        unblockPage(cardSection);
                    },
                    dataType: "json",
                },
                columns: [{
                        data: "DT_RowIndex",
                        name: "DT_RowIndex",
                        width:"3%",
                    },
                    {
                        data: "branch_name",
                        name: "branch_name",
                        width:"5%",
                    },
                    {
                        data: "employee_name_id",
                        name: "employee_name_id",
                        width:"10%",
                    },
                    {
                        data: "department_name",
                        name: "department_name",
                        width:"5%",
                    },
                    {
                        data: "position_name",
                        name: "position_name",
                        width:"5%",
                    },
                    {
                        data: "duty_time",
                        name: "duty_time",
                        width:"5%",
                    },
                    {
                        data: "working_hour",
                        name: "working_hour",
                        width:"5%",
                    },
                    {
                        data: "break_hour",
                        name: "break_hour",
                        width:"5%",
                    },
                    {
                        data: "total_ot_hour",
                        name: "total_ot_hour",
                        width:"5%",
                    },
                    {
                        data: "offschedule_presence_hour",
                        name: "offschedule_presence_hour",
                        width:"5%",
                    },
                    {
                        data: "late_punch_in_hour",
                        name: "late_punch_in_hour",
                        width:"5%",
                    },
                    {
                        data: "early_punch_out_hour",
                        name: "early_punch_out_hour",
                        width:"5%",
                    },
                    {
                        data: "total_present",
                        name: "total_present",
                        "render": function( data, type, row, meta) {
                            var present = data;
                            var partial_present = row.partial_present;
                            present = (present == "" || present == null) ? 0 : present;
                            partial_present = (partial_present == "" || partial_present == null) ? 0 : partial_present;
                            return parseFloat(present) + parseFloat(partial_present);
                        },
                        width:"5%",
                    },
                    {
                        data: "total_absent",
                        name: "total_absent",
                        width:"5%",
                    },
                    {
                        data: "incomplete_punch",
                        name: "incomplete_punch",
                        width:"5%",
                    },
                    {
                        data: "holiday",
                        name: "holiday",
                        width:"5%",
                    },
                    {
                        data: "onleave",
                        name: "onleave",
                        width:"4%",
                    },
                    {
                        data: "day_off",
                        name: "day_off",
                        width:"4%",
                    },
                    {
                        data: "automated_punch",
                        name: "automated_punch",
                        width:"5%",
                    },
                    {
                        data: "manual_punch",
                        name: "manual_punch",
                        width:"5%",
                    },
                ],
                fixedHeader: {
                    header: false,
                    headerOffset: $('.header-navbar').outerHeight(),
                    footer: true
                },
                drawCallback: function(settings) {
                    unblockPage(cardSection);
                },
                "initComplete": function(settings, json) {
                    $("#exportdiv").show();
                    $('#attendance_report_tbl_div').show();
                    unblockPage(cardSection);
                },
            });
        }

        function setFocus() {
            $(('#general_attendance_report > tbody > tr')[gblIndex]).addClass('selected');
        }

        $('#general_attendance_report tbody').on('click', 'tr', function () {
            $('#general_attendance_report tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
        });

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
                var page_title = "General Attendance Report";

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

                // Get headers (handling colspan for headers)
                $("#general_attendance_report thead tr").each(function () {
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
                $("#general_attendance_report tbody tr").each(function (rowIndex) {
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
                    head: headers, 
                    body: bodyData,
                    theme: "grid",
                    startY: yPosition + 2,
                    styles: {
                        fontSize: 8,
                        cellPadding: 1.5,
                        overflow: "linebreak",
                        valign: "middle",
                        halign: "center",
                        lineWidth: 0.1,
                        lineColor: [0, 0, 0], // Black border
                        textColor: [0, 0, 0], // Black font
                        fillColor: [255, 255, 255], // White background
                    },
                    headStyles: {
                        fillColor: [249, 250, 251], 
                        textColor: [0, 0, 0], 
                        lineWidth: 0.1, // Border thickness
                        lineColor: [0, 0, 0], // White border
                        fontStyle: "bold",
                    },
                    margin: { top: 1, left: 1, right: 1, bottom: 8},
                    didParseCell: function (data) {
                        // Handle colspan and styling
                        if (data.row.section === 'body' && cellStyles[data.row.index]) {
                            const value = parseFloat(data.row.raw[9]);

                            // if(value < 0) {
                            //     data.cell.styles.textColor = hexToRgbFn('#ea5455');
                            // }
                            // else if(value >= 0 && value <= 30) {
                            //     data.cell.styles.textColor = hexToRgbFn('#ff9f43');
                            // }
                            // else if(value > 30) {
                            //     data.cell.styles.textColor = hexToRgbFn('#28c76f');
                            // }

                            for (let i = 0; i < cellStyles[data.row.index].length; i++) {
                                let cellInfo = cellStyles[data.row.index][i];
                                
                                // Check if this column is the start of a merged cell
                                if (data.column.index === cellInfo.startCol) {
                                    // Apply colspan if greater than 1
                                    if (cellInfo.colspan > 1) {
                                        data.cell.colSpan = cellInfo.colspan;
                                    }
                                    
                                    // Apply styling based on cell type
                                    if (cellInfo.isTh) {
                                        if(cellInfo.colspan > 1){
                                            data.cell.styles.fontSize = 10;
                                        }
                                        else{
                                            data.cell.styles.fontSize = 8;
                                        }
                                        data.cell.styles.fontStyle = 'bold';
                                        data.cell.styles.halign = 'center';
                                        data.cell.styles.fillColor = [243, 244, 246];
                                    }
                                    
                                    // Right align for cells with colspan > 1
                                    if (cellInfo.colspan > 1 && !cellInfo.isTh) {
                                        data.cell.styles.fontSize = 9;
                                        data.cell.styles.fontStyle = 'bold';
                                        data.cell.styles.halign = 'right';
                                        data.cell.styles.fillColor = [249, 250, 251];
                                    }                                    
                                    break;
                                }
                            }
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

        $("#downloadtopdf").click(function () {
            try {
                // Get filter values
                var branch_name = "";
                $("#branch :selected").each(function() {
                    branch_name += this.text+", ";
                });
                branch_name = branch_name.replace(/,\s*$/, ""); // Remove trailing comma

                let range = $('#range').val();
                let calendar_type = $('#calendarType').val();
                var page_title = "General Attendance Report";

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

                // Get headers (handling colspan for headers)
                $("#general_attendance_report thead tr").each(function () {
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
                $("#general_attendance_report tbody tr").each(function (rowIndex) {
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
                    head: headers, 
                    body: bodyData,
                    theme: "grid",
                    startY: yPosition + 2,
                    styles: {
                        fontSize: 8,
                        cellPadding: 1.5,
                        overflow: "linebreak",
                        valign: "middle",
                        halign: "center",
                        lineWidth: 0.1,
                        lineColor: [0, 0, 0], // Black border
                        textColor: [0, 0, 0], // Black font
                        fillColor: [255, 255, 255], // White background
                    },
                    headStyles: {
                        fillColor: [249, 250, 251], 
                        textColor: [0, 0, 0], 
                        lineWidth: 0.1, // Border thickness
                        lineColor: [0, 0, 0], // White border
                        fontStyle: "bold",
                    },
                    margin: { top: 1, left: 1, right: 1, bottom: 8},
                    didParseCell: function (data) {
                        // Handle colspan and styling
                        if (data.row.section === 'body' && cellStyles[data.row.index]) {
                            for (let i = 0; i < cellStyles[data.row.index].length; i++) {
                                let cellInfo = cellStyles[data.row.index][i];
                                
                                // Check if this column is the start of a merged cell
                                if (data.column.index === cellInfo.startCol) {
                                    // Apply colspan if greater than 1
                                    if (cellInfo.colspan > 1) {
                                        data.cell.colSpan = cellInfo.colspan;
                                    }
                                    
                                    // Apply styling based on cell type
                                    if (cellInfo.isTh) {
                                        if(cellInfo.colspan > 1){
                                            data.cell.styles.fontSize = 10;
                                        }
                                        else{
                                            data.cell.styles.fontSize = 8;
                                        }
                                        data.cell.styles.fontStyle = 'bold';
                                        data.cell.styles.halign = 'center';
                                        data.cell.styles.fillColor = [243, 244, 246];
                                    }
                                    
                                    // Right align for cells with colspan > 1
                                    if (cellInfo.colspan > 1 && !cellInfo.isTh) {
                                        data.cell.styles.fontSize = 9;
                                        data.cell.styles.fontStyle = 'bold';
                                        data.cell.styles.halign = 'right';
                                        data.cell.styles.fillColor = [249, 250, 251];
                                    }                                    
                                    break;
                                }
                            }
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

                // Save PDF
                const fileName = `General_Attendance_Report_${range}.pdf`;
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

            var table = document.getElementById("general_attendance_report");
            var workbook = new ExcelJS.Workbook();
            var worksheet = workbook.addWorksheet("General_Attendance_Report");

            let mergeCells = [];
            let maxColumnWidths = {}; // Store max column widths

            let titleRow = worksheet.addRow(["General Attendance Report"]);
            titleRow.font = { bold: true, size: 16, color: { argb: "000000" } };
            titleRow.alignment = { horizontal: "center", vertical: "middle" };
            
            worksheet.mergeCells(1, 1, 1, 20); // 🔹 Merge across all columns
            // **🔹 Leave an empty row below the title**
            worksheet.addRow([]);
            worksheet.mergeCells(2, 1, 2, 3); 
            worksheet.mergeCells(2, 4, 2, 5); 
            worksheet.mergeCells(2, 6, 2, 7); 
            worksheet.mergeCells(2, 8, 2, 20); 

            const range_title = worksheet.getCell(2, 3);
            const range_value = worksheet.getCell(2, 5);

            const branch_title = worksheet.getCell(2, 7);
            const branch_value = worksheet.getCell(2, 20);

            range_title.value = "Range";
            range_title.alignment = { horizontal: "right", vertical: "middle" };

            range_value.value = `${range} (${calendar_type})`;
            range_value.alignment = { horizontal: "left", vertical: "middle" };
            range_value.font = { bold: true};

            branch_title.value = "Branch";
            branch_title.alignment = { horizontal: "right", vertical: "middle" };
            branch_value.value = branch_name;
            branch_value.alignment = { horizontal: "left", vertical: "middle" };
            branch_value.font = { bold: true};

            worksheet.addRow([]);
            worksheet.mergeCells(3, 1, 3, 20); 

            function processTableRows(tableSection, startRow, isHeader = false) {
                let excelRowIndex = startRow;
                let rowSpanMap = {}; 

                $(tableSection).find("tr").each(function () {
                    let rowData = [];
                    let colIndex = 1;

                    $(this).find("th, td").each(function () {
                        let text = $(this).text().trim();
                        let colspan = parseInt($(this).attr("colspan") || 1);
                        let rowspan = parseInt($(this).attr("rowspan") || 1);

                        // Ensure column is not occupied by previous row span
                        while (rowSpanMap[`${excelRowIndex}-${colIndex}`]) {
                            colIndex++;
                        }

                        rowData[colIndex - 1] = text;
                        let estimatedWidth = text.length * 1.2; // 1.2 units per character (better scaling)
                        estimatedWidth = Math.max(estimatedWidth, 5); // Minimum width for any column

                        if (colIndex === 1) {
                            maxColumnWidths[colIndex] = 5;
                        }
                        else{
                            maxColumnWidths[colIndex] = Math.max(maxColumnWidths[colIndex] || 5, estimatedWidth);
                            maxColumnWidths[colIndex] = Math.min(maxColumnWidths[colIndex], 50); // **Limit max width to 30**
                        }

                        if (colspan > 1 || rowspan > 1) {
                            mergeCells.push({
                                start: { row: excelRowIndex, col: colIndex },
                                end: { row: excelRowIndex + rowspan - 1, col: colIndex + colspan - 1 }
                            });

                            for (let r = 0; r < rowspan; r++) {
                                for (let c = 0; c < colspan; c++) {
                                    rowSpanMap[`${excelRowIndex + r}-${colIndex + c}`] = true;
                                }
                            }
                        }

                        colIndex += colspan;
                    });

                    let row = worksheet.addRow(rowData);

                    row.eachCell((cell, cellIndex) => {
                        // Track current position in the original HTML cells
                        let currentColIndex = 0;
                        let foundOriginalCell = null;
                        let originalCells = $(this).find("th, td");
                        
                        // Find which original cell this Excel column belongs to
                        for (let i = 0; i < originalCells.length; i++) {
                            let originalCell = $(originalCells[i]);
                            let colspan = parseInt(originalCell.attr("colspan") || 1);
                            
                            // Check if the current Excel column falls within this original cell's colspan range
                            if (cellIndex > currentColIndex && cellIndex <= currentColIndex + colspan) {
                                foundOriginalCell = originalCell;
                                break;
                            }
                            currentColIndex += colspan;
                        }
                        
                        if (foundOriginalCell) {
                            let isTh = foundOriginalCell.is("th");
                            let isTd = foundOriginalCell.is("td");
                            let colspan = parseInt(foundOriginalCell.attr("colspan") || 1);
                            
                            // Make <th> cells bold
                            if (isTh) {
                                cell.font = { bold: true, size: 12, color: { argb: "000000" } };
                                cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: "F3F4F6"}};
                            }
                            
                            // Apply header styling if this is a header row
                            if (isHeader) {
                                cell.font = { bold: true, size: 12, color: { argb: "000000" } };
                                cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: "F9FAFB" } };
                                if (colspan === 1) {
                                    cell.alignment = { horizontal: "center", vertical: "middle" };
                                }
                            }
                            
                            // If no alignment was set, default to center
                            if (!cell.alignment) {
                                cell.alignment = { horizontal: "center", vertical: "middle" };
                            }
                            // Handle colspan alignment to the right
                            if (colspan > 1 && isTd) {
                                cell.style = {
                                    alignment: { horizontal: "right", vertical: "middle" },
                                    font: { bold: true, size: 12 },
                                    fill: { type: "pattern", pattern: "solid", fgColor: { argb: "F9FAFB" }}
                                };
                            }
                        } 
                        else {
                            // Default alignment if no original cell found
                            cell.alignment = { horizontal: "center", vertical: "middle" };
                        }
                    });
                    excelRowIndex++;
                });

                return excelRowIndex;
            }

            let lastRow = processTableRows($(table).find("thead"), 5, true);
            processTableRows($(table).find("tbody"), lastRow);

            mergeCells.forEach((cell) => {
                worksheet.mergeCells(
                    cell.start.row,
                    cell.start.col,
                    cell.end.row,
                    cell.end.col
                );
            });

            worksheet.eachRow((row) => {
                row.eachCell((cell) => {
                    cell.border = {
                        top: { style: "thin" },
                        left: { style: "thin" },
                        bottom: { style: "thin" },
                        right: { style: "thin" },
                    };
                    //cell.alignment = { horizontal: "center", vertical: "middle" };
                });
            });

            worksheet.columns.forEach((column, i) => {
                column.width = maxColumnWidths[i + 1] || 5; // **Set a default min width of 10**
            });

            workbook.xlsx.writeBuffer().then((data) => {
                var blob = new Blob([data], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                saveAs(blob,`General_Attendance_Report_${range}.xlsx`);
            });
        });
        //-----End print and export--------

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
    </script>
@endsection