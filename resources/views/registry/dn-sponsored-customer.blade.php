@extends('layout.app1')

@section('title')
    Sponsored Customers
@endsection

@section('content')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Sponsored Customers</h3>
                            <button type="button" id="sponsoredCustomerAddButton" class="btn btn-gradient-info btn-sm"
                                data-toggle="modal" data-target="#sponsoredCustomerFormModal">Add</button>
                        </div>
                        <div class="card-datatable">
                            @include('inc.messsages')
                            <div style="width:98%; margin-left:1%;">
                                <div class="table-responsive">
                                    <table id="sponsoredCustomerTable"
                                        class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                        style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="width:7%;">#</th>
                                                <th>Customer Name</th>
                                                <th>Mobile No.</th>
                                                <th>Sponsor Company</th>
                                                <th>Status</th>
                                                <th style="width:7%;">Action</th>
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

    <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert"
        style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
        <div class="toast-body">
            <strong id="toast-massages"></strong>
            <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>

    {{-- sponsored-customer form modal --}}
    <div class="modal fade" id="sponsoredCustomerFormModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsoredCustomerFormModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsoredCustomerFormModalTitle">Sponsored Customer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="sponsoredCustomerForm" name="sponsoredCustomerForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="sponsoredCustomerID" id="sponsoredCustomerID" value="0"
                            class="cus-text-field">
                        <div class="form-group row">
                            <div class="form-group col-8">
                                <label for="full_name">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" id="full_name" name="full_name" class="form-control cus-text-field"
                                    placeholder="Enter Customer Name" required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="full_name-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="mobile_no">Mobile No. <span class="text-danger">*</span></label>
                                <input type="text" id="mobile_no" name="mobile_no" class="form-control cus-text-field"
                                    placeholder="Enter Mobile No." required="required"
                                    onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="mobile_no-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="cus_sponsor_type">Sponsor Type <span class="text-danger">*</span></label>
                                <select id="cus_sponsor_type" name="cus_sponsor_type" class="custom-select cus-select-box"
                                    required="required">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsor_type') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger cus-error-label" id="cus_sponsor_type-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="sponsor_company_id">Sponsor Company <span class="text-danger">*</span></label>
                                <select id="sponsor_company_id" name="sponsor_company_id"
                                    class="custom-select select2 cus-select-box" required="required">
                                    <option value="" hidden>- First, Select sponsor type
                                    </option>
                                </select>
                                <small class="text-danger cus-error-label" id="sponsor_company_id-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="customer_id">Customer ID No. <span class="text-danger">*</span></label>
                                <input type="number" id="customer_id" name="customer_id"
                                    class="form-control cus-text-field" placeholder="Enter Customer ID No. Duration"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="customer_id-error"></small>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="form-group col">
                                <label for="id_expiry_date">ID Expiry Date <span class="text-danger">*</span></label>
                                <input id="id_expiry_date" name="id_expiry_date" placeholder="Enter ID expiry Date"
                                    type="date" value="" class="form-control cus-text-field"
                                    required="required" onkeypress="removeTextfieldValidation(this)">
                                <small class="text-danger cus-error-label" id="id_expiry_date-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="id_attachment">Customer ID Attachment <span
                                        class="text-danger">*</span></label>
                                <input type="file" id="id_attachment" name="id_attachment"
                                    class="form-control cus-text-field" required="required"
                                    onkeypress="removeTextfieldValidation(this)" accept="application/pdf">
                                <small class="text-danger cus-error-label" id="id_attachment-error"></small>
                            </div>
                            <div class="form-group col">
                                <label for="customer_status">Status <span class="text-danger">*</span></label>
                                <select id="customer_status" name="customer_status" class="custom-select cus-select-box"
                                    required="required" onchange="removeTextfieldValidation(this)">
                                    <option value="" hidden>- Select</option>
                                    @foreach (config('dn_options.sponsored_customer_status') as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-danger cus-error-label" id="customer_status-error"></small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="savesponsoredCustomer" type="button" class="btn btn-primary"
                        onclick="sponsoredCustomerSave();">
                        <span>Save</span></button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end of form modal  -->

    {{-- sponsored customer info modal --}}
    <div class="modal fade" id="sponsoredCustomerInfoModal" tabindex="-1" role="dialog"
        aria-labelledby="sponsoredCustomerInfoModalTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sponsoredCustomerInfoModalTitle">Sponsored Customer Info</h5>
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
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Customer Name <br>
                                                        <b id="cus_full_name_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Mobile No.<br>
                                                        <b id="cus_mobile_no_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Sponsor Type<br>
                                                        <b id="cus_cus_sponsor_type_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Company Name<br>
                                                        <b id="cus_company_name_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        Customer ID<br>
                                                        <b id="cus_customer_id_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        ID Expiry Date<br>
                                                        <b id="cus_id_expiry_date_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <p>
                                                        ID Attachment <br>
                                                        <b id="cus_id_attachment_label" class="cus-text-label"></b>
                                                    </p>
                                                </div>
                                                <div class="col">
                                                    <p>
                                                        Status <br>
                                                        <b id="cus_customer_status_label"></b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="card-title">Action</h6>
                                                </div>
                                                <div class="card-body scroll scrdiv">
                                                    <ul class="timeline" id="sponsored_customer_minilog"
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
                            <div class="col-xl-10 col-lg-12">
                                <button type="button" id="sponsoredCustomerEditButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-pen"></i> Edit
                                </button>
                                <button type="button" id="sponsoredCustomerVoidButton"
                                    class="btn btn-primary waves-effect waves-float waves-light btn-sm ptcActionButtons">
                                    <i class="fa fa-sharp fa-solid fa-trash"></i> Void
                                </button>
                            </div>
                            <div class="col-xl-2 col-lg-12" style="text-align:right;">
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
    <!-- end of sponsored customer info modal  -->
@endsection

@section('scripts')
    <script type="text/javascript">
        var gblIndex = 0;

        var sponsor_type = {
            @foreach (config('dn_options.sponsor_type') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var sponsored_customer_status = {
            @foreach (config('dn_options.sponsored_customer_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        function setColoredStatus(statusCode, statusText) {
            let coloredStatus = '';
            let colorCode = '';
            if (statusCode == {{ config('dn_constants.draft_card_status') }}) {
                colorCode = 'text-secondary';
            } else if (statusCode == {{ config('dn_constants.pending_invoice_card_status') }}) {
                colorCode = 'text-warning';
            } else if ([{{ config('dn_constants.active_card_status') }},
                    {{ config('dn_constants.active_relative_status') }}
                ].includes(statusCode)) {
                colorCode = 'text-success';
            } else if (statusCode == {{ config('dn_constants.expired_card_status') }}) {
                colorCode = 'text-danger';
            } else if (statusCode == {{ config('dn_constants.void_card_status') }}) {
                colorCode = 'text-danger';
            }
            coloredStatus = `<span class="${colorCode}">${statusText}</span>`;
            return coloredStatus;
        }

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
                        reason = '';
                        break;
                    case 'Active':
                        icons = 'success timeline-point';
                        addedclass = 'text-success';
                        reason = '';
                        break;

                    case 'Reviewed':
                        icons = 'success timeline-point';
                        addedclass = 'text-success';
                        reason = '';
                        break;
                    case 'Void':
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                        break;
                    case 'Rejected':
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '<p class="text-muted"><b><u>Reason:</u></b>' + value.reason + '.</p>';
                        break;
                    default:
                        icons = 'danger timeline-point';
                        addedclass = 'text-danger';
                        reason = '';
                        break;
                }
                list += '<li class="timeline-item"><span class="timeline-point timeline-point-' +
                    icons +
                    ' timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0 ' +
                    addedclass + '">' + value.action +
                    '</h6><span class="text-muted"><i class="fa-regular fa-user"></i>' + value.user +
                    '</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ' + value
                    .time + '</span>' + reason + '</div></li>';

            });
            $(targetPosition).append(list);
        }

        function removeTextfieldValidation(elem) {
            let errorId = '#' + elem.id + '-error';
            $(errorId).html("");
        }

        function setvaluestoemptyCus() {
            // error labels
            $('.cus-error-label').text('');
            // text fields
            $(".cus-text-field").val('');
            // select boxes
            $('.cus-select-box').val(null).change();
        }

        function setEmptyLabelsCus() {
            // patient status label
            $('.cus-text-label').text('');
            $('.cus-html-label').html('');
        }

        $('#sponsoredCustomerAddButton').click(function() {
            setvaluestoemptyCus();
        });

        function sponsoredCustomerSave() {
            const dataForm = $('#sponsoredCustomerForm')[0];
            var formData = new FormData(dataForm);
            $.ajax({
                type: "POST",
                url: "{{ url('save-sponsored-customer') }}",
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
                        if (errors.sponsor_type) {
                            $('#cus_sponsor_type-error').html(errors.sponsor_type[0]);
                        }
                        if (errors.company_name) {
                            $('#sponsor_company_id-error').html(errors.sponsor_company_id[0]);
                        }
                        if (errors.full_name) {
                            $('#full_name-error').html(errors.full_name[0]);
                        }
                        if (errors.mobile_no) {
                            $('#mobile_no-error').html(errors.mobile_no[0]);
                        }
                        if (errors.id_attachment) {
                            $('#id_attachment-error').html(errors.id_attachment[0]);
                        }
                        if (errors.id_expiry_date) {
                            $('#id_expiry_date-error').html(errors.id_expiry_date[0]);
                        }
                        if (errors.customer_id) {
                            $('#customer_id-error').html(errors.customer_id[0]);
                        }
                        if (errors.customer_status) {
                            $('#customer_status-error').html(errors.customer_status[0]);
                        }
                    }
                },
                success: function(response) {
                    if (response.success) {
                        toastrMessage('success', 'Sponsored customer is successfully saved', 'Save!');
                        $("#sponsoredCustomerFormModal").modal('hide');
                        var oTable = $('#sponsoredCustomerTable').dataTable();
                        oTable.fnDraw(false);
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

        $(document).ready(function() {

            $(function() {
                cardSection = $('#page-block');
            });

            sponsoredCustomerList();
            // --- record list
            function sponsoredCustomerList() {
                ptTable = $('#sponsoredCustomerTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    fixedHeader: true,
                    searchHighlight: true,
                    destroy: true,
                    lengthMenu: [
                        [50, 100],
                        [50, 100]
                    ],
                    "pagingType": "simple",
                    language: {
                        search: '',
                        searchPlaceholder: "Search here"
                    },
                    dom: '<"row mt-75"' +
                        '<"col-lg-12 col-xl-6" f>' +
                        '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
                        '>t' +
                        '<"d-flex justify-content-between mx-2 row mb-1"' +
                        '<"col-sm-12 col-md-3"i>' + '<"col-sm-12 col-md-6">' +
                        '<"col-sm-12 col-md-3"p>' +
                        '>',
                    buttons: [],
                    ajax: {
                        url: "{{ url('list-sponsored-customers') }}",
                        type: 'GET',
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
                            setFocus('#sponsoredCustomerTable');
                        },
                    },
                    columns: [{
                            data: 'DT_RowIndex'
                        },
                        {
                            data: 'full_name',
                            name: 'full_name',
                        },
                        {
                            data: 'mobile_no',
                            name: 'mobile_no',
                        },
                        {
                            data: 'sponsor_company_id',
                            name: 'sponsor_company_id',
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
                    ],
                    columnDefs: [{
                            targets: 4,
                            render: function(data, type, row, meta) {
                                return setColoredStatus(data, sponsored_customer_status[data]);
                            }
                        },
                        {
                            targets: 5,
                            render: function(data, type, row, meta) {
                                var anchor =
                                    '<a class="sponsoredCustomerInfoButton text-info" href="javascript:void(0)" data-id=' +
                                    data +
                                    ' title="info"><i class="fa fa-sharp fa-regular fa-info-circle" ></i></a>';
                                return anchor;
                            }
                        },
                    ],
                });
            }

            // --- set focus on active record
            function setFocus(targetTable) {
                $($(targetTable + ' tbody > tr')[gblIndex]).addClass('selected');
            }

            $('#sponsoredCustomerTable tbody').on('click', 'tr', function() {
                $('#sponsoredCustomerTable tbody > tr').removeClass('selected');
                $(this).addClass('selected');
                gblIndex = $(this).index();
            });

            // --- record info
            $('body').on('click', '.sponsoredCustomerInfoButton', function() {

                setEmptyLabelsCus();

                let recordId = $(this).data('id');

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsored-customer') }}/" + recordId,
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
                        $('#sponsoredCustomerInfoModal').modal('show');
                    },
                    success: function(response) {
                        var item = response.sponsored_customer;
                        $('#sponsoredCustomerEditButton').attr('data-id', item.id);
                        $('#cus_cus_sponsor_type_label').text((response.sponsor_company) ?
                            sponsor_type[response.sponsor_company.sponsor_type] : 'N/A');
                        $('#cus_company_name_label').text((response.sponsor_company) ? response
                            .sponsor_company.company_name : 'N/A');
                        $('#cus_full_name_label').text(item.full_name);
                        $('#cus_mobile_no_label').text(item.mobile_no);
                        $('#cus_customer_id_label').text(item.customer_id);
                        $('#cus_id_expiry_date_label').text(item.id_expiry_date);
                        $('#cus_id_attachment_label').text(item.id_attachment);
                        $('#cus_customer_status_label').html(setColoredStatus(item.status,
                            sponsored_customer_status[item.status]));

                        setminilog(response.actions, '#sponsored_customer_minilog');
                    }
                });
            });

            $('#sponsoredCustomerEditButton').click(function() {
                var id = $(this).data('id');

                setvaluestoemptyCus();

                $.ajax({
                    type: "GET",
                    url: "{{ url('sponsored-customer') }}/" + id,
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
                        $('#sponsoredCustomerInfoModal').modal('hide');
                        $('#sponsoredCustomerFormModal').modal('show');
                        $("#sponsoredCustomerFormTitle").text("Edit Sponsored Customer");
                        $("#savesponsoredCustomer").find('span').text("Update");
                    },
                    success: function(response) {
                        var valueOfElement = response.sponsored_customer;
                        $('#sponsoredCustomerID').val(valueOfElement.id);
                        // ---
                        $('#cus_sponsor_type').val((response.sponsor_company) ? response
                            .sponsor_company.sponsor_type : null).change();
                        $('#sponsor_company_id').val(valueOfElement.sponsor_company_id)
                    .change();
                        $('#full_name').val(valueOfElement.full_name);
                        $('#mobile_no').val(valueOfElement.mobile_no);
                        $('#customer_id').val(valueOfElement.customer_id);
                        $('#id_expiry_date').val(valueOfElement.id_expiry_date);
                        // $('#id_attachment').val(valueOfElement.id_attachment);
                        $('#customer_status').val(valueOfElement.status).change();
                    }
                });
            });

            $('#cus_sponsor_type').change(function() {
                let spType = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "{{ url('get-sponsor-companies') }}/" + spType,
                    success: function(response) {
                        const spComps = response.data;
                        let opts = '';
                        spComps.map(function(item) {
                            opts +=
                                `<option value="${item.id}">${item.company_name}</option>`;
                        });
                        $('#sponsor_company_id').html(opts);
                        $('#sponsor_company_id').val(null);
                        $('#sponsor_company_id').select2({
                            placeholder: "- Select",
                        });
                    }
                });
            });

        });
    </script>
@endsection
