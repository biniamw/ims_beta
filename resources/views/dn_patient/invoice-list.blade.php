@extends('layout.app1')
@section('content')
    <div class="app-content content">
        <div class="card card-app-design">
            <div class="card-body">
                <div class="header-container d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <!-- First Row (Mobile) / First Column (Desktop) -->
                    <div class="d-flex align-items-center flex-shrink-0 order-1 order-md-0">
                        <!-- Title and Refresh -->
                        <div class="d-flex align-items-center">
                            <h4 class="font-weight-bolder m-0" id="dynamicCardTitle">Waitings</h4>
                            <i data-feather="refresh-cw" class="text-info ml-2 cursor-pointer" onclick="maintablesrefresh()"
                                style="width: 18px; height: 18px;"></i>
                        </div>
                        <!-- Add Button (visible on mobile) -->
                        <div class="d-md-none ml-2">
                            <button type="button" class="btn btn-gradient-info btn-sm invoiceAddButton">
                                <i data-feather="plus"></i> New
                            </button>
                        </div>
                    </div>
                    <!-- Tabs (Second Row on Mobile, Centered on Desktop) -->
                    <div class="w-100 order-2 order-md-0 mt-2 mt-md-0 mx-auto" style="max-width: fit-content;">
                        <div class="nav-scrollable-wrapper">
                            <ul class="nav nav-tabs flex-nowrap" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="waitings-tab" data-toggle="tab" href="#waitingsTab"
                                        role="tab" aria-selected="true">Waitings</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="invoices-tab" data-toggle="tab" href="#invoicesTab"
                                        role="tab" aria-selected="false">Invoices</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="otherinvoices-tab" data-toggle="tab" href="#otherinvoicesTab"
                                        role="tab" aria-selected="false">Other Invoices</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Add Button (visible on tablet and larger) -->
                    <div class="d-none d-md-flex order-1 order-md-0">
                        <button type="button" class="btn btn-gradient-info btn-sm invoiceAddButton">
                            <i data-feather="plus"></i> Add
                        </button>
                    </div>
                </div>
                <hr class="m-1">
                <div class="tab-content">
                    <!-- Waitings Tab -->
                    <div class="tab-pane fade show active" id="waitingsTab" role="tabpanel" aria-labelledby="waitings-tab">
                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                            <div class="d-flex flex-grow-1 overflow-auto pb-2 stats-container">
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-secondary mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $totalreturnwaiting }}</span>
                                            <p class="card-text font-small-3 mb-0">Waiting Return</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-danger mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $totalvoidwaiting }}</span>
                                            <p class="card-text font-small-3 mb-0">Waiting Void</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $totalwaiting }}</span>
                                            <p class="card-text font-small-3 mb-0">Total Waiting</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="m-0">
                        @can('Waiting-Invoice-View')
                            <div class="table-responsive">
                                <table id="waitingTable"
                                    class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Waiting No.</th>
                                            <th>Payment Order No.</th>
                                            <th>Patient ID</th>
                                            <th>Patient Name</th>
                                            <th>Phone No.</th>
                                            <th>Gender</th>
                                            <th>Waiting Date</th>
                                            <th>Net Pay</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        @endcan

                    </div>
                    <!-- Invoices Tab -->
                    <div class="tab-pane fade" id="invoicesTab" role="tabpanel" aria-labelledby="invoices-tab">
                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                            <div class="d-flex flex-grow-1 pb-1 stats-container">
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $draftinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Draft invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-warning mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $pendinginvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Pending invoice</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-primary mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $verifyinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Verify invoice</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $confirminvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Confirmed invoice</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-secondary mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $refundinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Refund invoice</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-danger mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $voidinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Void invoice</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $totalinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Total invoice</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="m-0">
                        @can('Patient-Invoice-View')
                            <div class="table-responsive">
                                <table id="invoiceTable" class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                    <thead>
                                        <tr>
                                            <th class="all">#</th>
                                            <th class="min-tablet">Invoice No.</th>
                                            <th class="min-desktop">Reference</th>
                                            <th class="none">Patient ID</th>
                                            <th class="all">Patient Name</th>
                                            <th class="min-tablet">Phone No.</th>
                                            <th class="min-desktop">Customer Name</th>
                                            <th class="none">TIN</th>
                                            <th class="min-tablet">Station</th>
                                            <th class="min-desktop">Invoice Date</th>
                                            <th class="none">Payment Type</th>
                                            <th class="none">Receipt Type</th>
                                            <th class="none">MRC #</th>
                                            <th class="none">FS/DOC #</th>
                                            <th class="min-tablet">Invoice/Ref#</th>
                                            <th class="all">Net Pay</th>
                                            <th class="all">Status</th>
                                            <th class="all">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        @endcan
                    </div>
                    <div class="tab-pane fade" id="otherinvoicesTab" role="tabpanel" aria-labelledby="invoices-tab">
                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                            <div class="d-flex flex-grow-1 pb-1 stats-container">
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $draftinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Draft invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-warning mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $pendinginvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Pending invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-primary mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $verifyinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Verify invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $confirminvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Confirmed invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-secondary mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $refundinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Refund invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-danger mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $voidinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Void invoice</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="media">
                                        <div class="avatar bg-light-success mr-1">
                                            <div class="avatar-content">
                                                <i data-feather="file" class="avatar-icon"></i>
                                            </div>
                                        </div>
                                        <div class="media-body my-auto mr-1">
                                            <span class="font-weight-bolder mb-0">{{ $totalinvoice }}</span>
                                            <p class="card-text font-small-3 mb-0">Total invoice</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="m-0">
                        @can('Patient-Invoice-View')
                            <div class="table-responsive">
                                <table id="OtherinvoiceTable"
                                    class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                    <thead>
                                        <tr>
                                            <th class="all">#</th>
                                            <th class="min-tablet">Invoice No.</th>
                                            <th class="min-desktop">Reference</th>
                                            <th class="none">Patient ID</th>
                                            <th class="all">Patient Name</th>
                                            <th class="min-tablet">Phone No.</th>
                                            <th class="min-desktop">Customer Name</th>
                                            <th class="none">TIN</th>
                                            <th class="min-tablet">Station</th>
                                            <th class="min-desktop">Invoice Date</th>
                                            <th class="none">Payment Type</th>
                                            <th class="none">Receipt Type</th>
                                            <th class="none">MRC #</th>
                                            <th class="none">FS/DOC #</th>
                                            <th class="min-tablet">Invoice/Ref#</th>
                                            <th class="all">Net Pay</th>
                                            <th class="all">Status</th>
                                            <th class="all">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- start info modal --}}
    <div class="modal fade" id="invoiceInfoModal" tabindex="-1" role="dialog" aria-labelledby="invoiceInfoModalTitle"
        aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center justify-content-between">
                    <h5 class="modal-title mb-0" id="invoiceInfoModalTitle">Invoice Information</h5>
                    <div class="d-flex align-items-center">
                        <div id="iv_invoice_no_label-top" class="iv-html-label mr-1"></div>
                        <div id="iv_invoice_status_label" class="iv-html-label text-right"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <!-- [Rest of the content remains exactly the same] -->
                    <form id="">
                        @csrf
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <!-- Left: Title -->
                                <h4 class="card-title mb-0">
                                    Basic and Other Information
                                </h4>
                                <!-- Center: Tabs -->
                                <div class="flex-grow-1 text-center mx-3">
                                    <!-- if some thing is av we add to this section -->
                                </div>
                                <!-- Right: Collapse Toggle as <b> tag -->
                                <div>
                                    <b id="ptInfoAccordionToggle" class="text-primary cursor-pointer"
                                        onclick="$('.card-content').collapse('toggle')">
                                        - Less
                                    </b>
                                </div>
                            </div>
                            <div class="card-content collapse show">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-2 col-lg-12"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <table style="width: 100%;">
                                                <tr>
                                                    <td colspan="2">
                                                        <label id="basictitle" strong
                                                            style="font-size: 14px;font-weight:bold;">Payment Order
                                                            Information</label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label style="font-size: 12px;">Reference Type</label></td>
                                                    <td><label id="iv_invoice_type_label"
                                                            style="font-size: 14px;font-weight:bold;"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label style="font-size: 12px;">Reference#.</label></td>
                                                    <td><label id="iv_reference_label"
                                                            style="font-size: 12px;font-weight:bold;"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label style="font-size: 12px;">
                                                            Status</label></td>
                                                    <td><label id="iv_order_status_label"
                                                            style="font-size: 12px;font-weight:bold;"></label></td>
                                                </tr>
                                                <tr>
                                                    <td><label style="font-size: 12px;">Remark</label></td>
                                                    <td><label iid="iv_po_remark_label"
                                                            style="font-size: 12px;font-weight:bold;"></label></td>
                                                </tr>
                                                <tr id="holdpaymentr">
                                                    <td colspan="2">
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
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-xl-4 col-lg-12"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <div style="width: 100%;">
                                                <!-- Header -->
                                                <div style="text-align: center; margin-bottom: 10px;">
                                                    <small
                                                        style="font-size: 14px; font-weight: bold; text-decoration: underline;">Invoice
                                                        Information</small>
                                                </div>
                                                <!-- Two-column container -->
                                                <div style="display: flex; flex-wrap: wrap;">
                                                    <!-- Left Column (Invoice Info) -->
                                                    <div style="width: 50%;">
                                                        <div><small>Waiting Invoice#: <span id="iv_waiting_no_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Waiting Invoice Date: <span id="iv_waiting_date_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div id="ivNoLabel" style="display: none"><small>Invoice No: <span
                                                                    id="iv_invoice_no_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Invoice Date: <span id="iv_invoice_date_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Remark: <span id="iv_remark_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                    </div>

                                                    <!-- Right Column (Payment Info) -->
                                                    <div style="width: 50%;">
                                                        <div><small>Station: <span id="iv_pos_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Payment Type: <span id="iv_payment_type_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Receipt Type: <span id="iv_receipt_type_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>MRC#: <span id="iv_mrc_no_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>FS/Doc#: <span id="iv_fs_no_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                        <div><small>Invoice/Ref#: <span id="iv_receipt_no_label"
                                                                    style="font-weight: bold;"></span></small></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-2 col-lg-12"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <div style="width: 100%;">
                                                <div style="margin-bottom: 5px;">
                                                    <small
                                                        style="font-size: 14px; font-weight: bold; text-decoration: underline;">Patient
                                                        Info</small>
                                                </div>
                                                <div style="margin-bottom: 3px;"><small>Patient ID: <span
                                                            id="iv_patient_id_label"
                                                            style="font-weight: bold;"></span></small></div>
                                                <div style="margin-bottom: 3px;"><small>Patient Name: <span
                                                            id="iv_patient_name_label"
                                                            style="font-weight: bold;"></span></small></div>
                                                <div style="margin-bottom: 3px;"><small>Gender: <span id="iv_gender_label"
                                                            style="font-weight: bold;"></span></small></div>
                                                <div style="margin-bottom: 3px;"><small>Phone No: <span
                                                            id="iv_phone_no_label"
                                                            style="font-weight: bold;"></span></small></div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-12"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                            <div style="width: 100%;">
                                                <!-- Header -->
                                                <div style="margin-bottom: 5px;">
                                                    <small
                                                        style="font-size: 16px; font-weight: bold; text-decoration: underline;">Invoice
                                                        to</small>
                                                </div>
                                                <!-- Customer Details -->
                                                <div style="margin-bottom: 3px;">
                                                    <small style="font-size: 14px;">Customer ID: <span
                                                            id="iv_customer_code_label"
                                                            style="font-weight: bold;"></span></small>
                                                </div>
                                                <div style="margin-bottom: 3px;">
                                                    <small style="font-size: 14px;">Customer Name: <span
                                                            id="iv_customer_name_label"
                                                            style="font-weight: bold;"></span></small>
                                                </div>
                                                <div style="margin-bottom: 3px;">
                                                    <small style="font-size: 14px;">TIN No: <span id="iv_tin_no_label"
                                                            style="font-weight: bold;"></span></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-12"
                                            style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;height:12rem">
                                            <h5>Actions</h5>
                                            <div class="scroll scrdiv">
                                                <ul class="timeline" id="iv_minilog" style="height:12rem;">
                                                </ul>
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
                                    <table class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                        id="ivItemsTableLabel" width="100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Category</th>
                                                <th>Service</th>
                                                <th>Code</th>
                                                <th>Qty.</th>
                                                <th>Unit Price</th>
                                                <th>Discount(%)</th>
                                                <th>Total Price</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    <div class="row">
                                        <div class="col-xl-5 col-lg-12">
                                            <div class="alert alert-danger" role="alert" style="display: none;"
                                                id="cancelledsaleslaertinfodiv">
                                                <h4 class="alert-heading" id="alertheadinginfo">Cancelled</h4>
                                                <div class="alert-body" id="alertbodyinfo">
                                                    The above sales document number is cancelled!
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-lg-12">
                                            <div class="row match-height" id="splitrowinfo" style="display: none;">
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
                                            <table style="width: 100%;" class="table table-bordered rtable">
                                                <tbody>
                                                    <tr class="summary-row">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">

                                                                Sub
                                                                Total</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-sub-total-label">
                                                            </label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" style="display: none"
                                                        id="taxLabelBox">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Tax
                                                                (0%)</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-tax-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" style="display: none"
                                                        id="grandTotalLabelBox">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Grand
                                                                Total</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-grand-total-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="withholdLabelBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;"
                                                                class="summary-label-text">Withhold (2%)</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-withhold-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="vatLabelBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Vat
                                                                (<span id="ivVatLabel"></span>%):</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-vat-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row" id="netPayLabelBox">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Net
                                                                Pay</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-net-pay-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row text-danger" style="display: none"
                                                        id="discountLabelBox">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;"
                                                                class="summary-label-text">Discount Amount</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text text-danger font-weight-bold d-block"
                                                                id="iv-total-discount-label"></label>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">No. of
                                                                Services</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="iv-text-label summary-value-text font-weight-bold d-block"
                                                                id="iv-service-count-label"></label>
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
                    <!-- [Footer content remains exactly the same] -->
                    <div class="col-xl-12 col-lg-12">
                        <input type="hidden" name="poID" id="poID">
                        <input type="hidden" name="ivID" id="ivID">
                        <div class="row">
                            <div class="col-xl-8 col-lg-12">
                                @can('Waiting-Invoice-Edit')
                                    <button type="button" id="waitingEditButton" class="btn btn-info ivActionButtons"
                                        style="display: none"><i class="fa-sharp fa-solid fa-pen"></i> Edit</button>
                                @endcan
                                @can('Patient-Invoice-Edit')
                                    <button type="button" id="invoiceEditButton" class="btn btn-info ivActionButtons"
                                        style="display: none"><i class="fa-sharp fa-solid fa-pen"></i> Edit</button>
                                @endcan
                                @can('Patient-Invoice-Void')
                                    <button type="button" id="invoiceVoidButton"
                                        class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                        style="display: none"> <i class="fa-sharp fa-solid fa-trash"></i> Void </button>
                                    <button type="button" id="invoiceUndoVoidButton"
                                        class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                        style="display: none">
                                        <i class="fa-sharp fa-solid fa-undo"></i> Undo Void
                                    </button>
                                @endcan
                                <button type="button" id="waitingBackToPOButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-note"></i> Back to Payment Order
                                </button>
                                <button type="button" id="undoBackToPOButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-note"></i> Undo Back To Payment Order
                                </button>
                                <button type="button" id="invoiceBackToDraftButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-note"></i> Back to Draft
                                </button>
                                <button type="button" id="invoiceBackToPendingButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-note"></i> Back to Pending
                                </button>
                                <button type="button" id="invoiceBackToVerifiedButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-note"></i> Back to Verified
                                </button>
                                <button type="button" id="invoiceRefundButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-undo"></i> Refund
                                </button>
                                <button type="button" id="invoiceUndoRefundButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-undo"></i> Undo Refund
                                </button>
                            </div>
                            <div class="col-xl-4 col-lg-12" style="text-align:right;">
                                <button type="button" id="invoiceChangeToInvoiceButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-usd"></i> Change to invoice
                                </button>
                                <button type="button" id="invoiceChangeToPendingButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-usd"></i> Change to Pending
                                </button>
                                <button type="button" id="invoiceVerifyButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-usd"></i> Verify
                                </button>
                                <button type="button" id="invoiceConfirmButton"
                                    class="btn btn-info waves-effect waves-float waves-light ivActionButtons"
                                    style="display: none">
                                    <i class="fa-sharp fa-solid fa-usd"></i> Confirm
                                </button>
                                <button id="closebutton" type="button" class="btn btn-danger"
                                    onclick="invoiceTableRefresh()" data-dismiss="modal"><i
                                        class="fa-regular fa-xmark"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- start of patient form modal  -->
    <div class="modal fade" id="invoiceFormModal" tabindex="-1" role="dialog" aria-labelledby="invoiceFormModalTitle"
        data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="invoiceFormModalTitle">Add Invoice</h5>
                    <div class="row">
                        <div id="iv_invoice_no" class="iv-static-field"></div>
                        &nbsp;
                        <div style="text-align: right; margin-right: 10px" id="iv_invoice_status"
                            class="iv-static-field">
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="invoiceForm" method="post">
                        @csrf
                        <input type="hidden" name="paymentOrderID" id="paymentOrderID" value="0">
                        <input type="hidden" name="have_invoice" id="have_invoice" value="">
                        <input type="hidden" name="invoiceID" id="invoiceID" value="0">
                        <input type="hidden" name="fs_no_for_edit" id="fs_no_for_edit" value="">
                        <input type="hidden" name="doc_no_for_edit" id="doc_no_for_edit" value="">
                        <input type="hidden" name="receipt_no_for_edit" id="receipt_no_for_edit" value="">
                        <input type="hidden" name="pos_for_edit" id="pos_for_edit" value="">
                        <input type="hidden" name="process_type" id="process_type" value="">
                        <input type="hidden" name="reciept_type_for_edit" id="reciept_type_for_edit" value="">
                        <input type="hidden" name="mrc_for_edit" id="mrc_for_edit" value="">
                        <input type="hidden" name="payment_type_for_edit" id="payment_type_for_edit" value="">
                        <input type="hidden" name="payment_type_for_po" id="payment_type_for_po" value="">
                        <input type="hidden" name="pocardid" class="form-control" id="pocardid" readonly
                            value="0" class="po-text-field">
                        <div class="row">
                            <div class="col-6">
                                <fieldset class="fset">
                                    <legend id="invoice_info_title">Invoice Basic Info</legend>
                                    <div class="form-group row">
                                        <div class="form-group col-3">
                                            <label for="invoice_type" class="form-label">Reference <span
                                                    class="text-danger">*</span></label>
                                            <select id="invoice_type" name="invoice_type"
                                                class="form-control select2 iv-select-box" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach (config('dn_options.invoice_type') as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger iv-error-label" id="invoice_type-error"></small>
                                        </div>
                                        <div class="form-group col-3" id="payment_order_box" style="display: none">
                                            <label for="payment_order" class="form-label">Reference No <span
                                                    class="text-danger">*</span></label>
                                            <select id="payment_order" name="payment_order"
                                                class="select2 form-control iv-select-box" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach ($paymentOrders as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ $item->order_id }} -
                                                        {{ $item->no_of_services }} items -
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger iv-error-label" id="payment_order-error"></small>
                                        </div>
                                        <div class="form-group col-3 errorclear">
                                            <label for="pos" class="form-label">Station <span
                                                    class="text-danger">*</span></label>
                                            <select id="pos" name="pos"
                                                class="select2 form-control iv-select-box" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option selected disabled value=""></option>
                                                @foreach ($storeSrc as $strSrc)
                                                    <option data-status="{{ $strSrc->StoreId }}"
                                                        value="{{ $strSrc->StoreId }}">{{ $strSrc->StoreName }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="pos-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3" id="receipt_type_box">
                                            <label for="receipt_type" class="form-label">Receipt Type <span
                                                    class="text-danger">*</span></label>
                                            <select id="receipt_type" name="receipt_type"
                                                class="form-control select2 iv-select-box" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach (config('dn_options.receipt_type') as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>

                                            <span class="text-danger">
                                                <strong id="receipt_type-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3" id="mrc_no_box" style="display: none">
                                            <label for="mrc_no" class="form-label">MRC No <span
                                                    class="text-danger">*</span></label>
                                            <select id="mrc_no" name="mrc_no" class="select2 iv-select-box"
                                                required="required" onchange="removeTextfieldValidation(this)">
                                            </select>
                                            <span class="text-danger">
                                                <strong id="mrc_no-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3">
                                            <label for="payment_type" class="form-label">Payment Type <span
                                                    class="text-danger">*</span></label>
                                            <select id="payment_type" name="payment_type"
                                                class="form-control select2 iv-select-box" required="required" data-placeholder="Select Payment Type"
                                                onchange="removeTextfieldValidation(this)">
                                                @foreach (config('dn_options.payment_type') as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="payment_type-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3" id="fs_no_box" style="display: none">
                                            <label for="fs_no" class="form-label">FS No <span
                                                    class="text-danger">*</span></label>
                                            <input id="fs_no" name="fs_no" placeholder="FS No" type="text"
                                                class="form-control iv-text-field" required="required" readonly
                                                ondblclick="openfsno()" onkeyup="removeTextfieldValidation(this)">

                                            <span class="text-danger">
                                                <strong id="fs_no-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3" id="doc_no_box" style="display: none">
                                            <label for="doc_no" class="form-label">Doc No <span
                                                    class="text-danger">*</span></label>
                                            <input id="doc_no" name="doc_no" placeholder="Doc No" type="text"
                                                class="form-control iv-text-field" required="required" readonly
                                                ondblclick="opendocno()" onkeyup="removeTextfieldValidation(this)">

                                            <span class="text-danger">
                                                <strong id="doc_no-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-3" id="receipt_no_box" style="display: none">
                                            <label for="receipt_no" class="form-label">Invoice/Ref# <span
                                                    class="text-danger">*</span></label>
                                            <input id="receipt_no" name="receipt_no" placeholder="Receipt No"
                                                type="text" class="form-control iv-text-field" required="required"
                                                readonly ondblclick="openreceiptno()"
                                                onkeyup="removeTextfieldValidation(this)">

                                            <span class="text-danger">
                                                <strong id="receipt_no-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>
                                        <div class="form-group col-2">
                                            <label for="invoice_date" class="form-label">Invoice Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="invoice_date" id="invoice_date"
                                                class="form-control flatpickr-basic iv-text-field"
                                                placeholder="YYYY-MM-DD" onchange="removeTextfieldValidation(this)" />
                                            <span class="text-danger">
                                                <strong id="invoice_date-error" class="iv-error-label rmerror"></strong>
                                            </span>
                                        </div>

                                        {{-- <div class="demo-inline-spacing">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="holdthispayment" name="hold_this_payment" value="1" data-payment-id="">
                                                    <label class="custom-control-label" for="holdthispayment">Hold this payment</label>
                                                </div>
                                            </div> --}}

                                        <div class="form-group col-3">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="holdthispayment"
                                                    name="hold_this_payment" value="1" data-payment-id="">
                                                <label class="custom-control-label" for="holdthispayment">Hold this
                                                    payment</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-3" id="cancelBox">
                                            <div class="custom-control custom-control-info custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="cancelcheckbox"
                                                    unchecked="">
                                                <input type="hidden" class="form-control iv-text-field"
                                                    name="cancelcheckboxvalue" id="cancelcheckboxvalue" value=""
                                                    readonly />
                                                <label class="custom-control-label" for="cancelcheckbox"
                                                    id="voidtypelabel">Cancel</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-3" id="testBox">
                                            <div class="custom-control custom-control-info custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="testcheckbox"
                                                    unchecked="">
                                                <input type="hidden" class="form-control iv-text-field"
                                                    name="testcheckboxvalue" id="testcheckboxvalue" value=""
                                                    readonly />
                                                <label class="custom-control-label" for="testcheckbox"
                                                    id="testlabel">Test Sales</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-4">
                                            <label for="">Remark</label>
                                            <textarea id="remark" name="invoice_remark" class="form-control iv-text-field"
                                                onkeyup="removeTextfieldValidation(this)" placeholder="Enter Remark"></textarea>
                                            <small class="text-danger iv-error-label" id="remark-error"></small>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="fset">
                                    <legend>Patient Info</legend>
                                    <div class="form-group row">
                                        <div class="form-group col">
                                            <label for="patient" class="form-label">Select Patient <span
                                                    class="text-danger">*</span></label>
                                            <select id="patient" name="patient"
                                                class="form-control select2 iv-select-box" required="required"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach ($patients as $item)
                                                    <option value="{{ $item->id }}"
                                                        patient_id = "{{ $item->patient_id }}"
                                                        patient_name = "{{ $item->first_name . ' ' . $item->middle_name . ' ' . $item->last_name }}"
                                                        gender = "{{ $item->gender }}"
                                                        phone_no = "{{ $item->phone_no1 }} {{ $item->phone_no2 }}">
                                                        {{ $item->patient_id }} -
                                                        {{ $item->first_name }}
                                                        {{ $item->middle_name }}
                                                        {{ $item->last_name ? $item->last_name : '' }} -
                                                        {{ $item->phone_no1 ? $item->phone_no1 : '' }}
                                                        {{ $item->phone_no2 ? $item->phone_no2 : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger iv-error-label" id="patient-error"></small>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header"
                                            style="background-color: hsl(47,83%,91%);border: 1px solid hsl(47,65%,84%);height:0.5rem;">
                                            <h6 class="card-title" style="font-size: 12px;font-weight:bold;">Patient
                                                Information</h6>
                                        </div>
                                        <div class="card-body scrdiv overflow-auto" id="customerInfoCardDiv"
                                            style="background-color: hsl(47,87%,94%); border: 1px solid hsl(47,65%,84%);">
                                            <div><small>Patient ID: <span id="iv_patient_id"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                            <div><small>Patient Name: <span id="iv_patient_name"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                            <div><small>Gender: <span id="iv_gender"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                            <div><small>Phone No: <span id="iv_phone_no"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="fset">
                                    <legend>Invoice to Info</legend>
                                    <div class="form-group row">
                                        <div class="form-group col">
                                            <label for="invoice_to" class="form-label">Invoice To</label>
                                            <select id="invoice_to" name="invoice_to"
                                                class="form-control select2 iv-select-box"
                                                onchange="removeTextfieldValidation(this)">
                                                <option value="">- Select</option>
                                                @foreach ($customers as $item)
                                                    <option value="{{ $item->id }}"
                                                        withold="{{ $item->Witholding }}" vat="{{ $item->VatType }}"
                                                        customer_code = "{{ $item->Code }}"
                                                        customer_name = "{{ $item->Name }}"
                                                        tin = "{{ $item->TinNumber }}">
                                                        {{ $item->Code }} -
                                                        {{ $item->Name }} -
                                                        {{ $item->TinNumber ? $item->TinNumber : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-danger iv-error-label" id="invoice_to-error"></small>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header"
                                            style="background-color: hsl(47,83%,91%);border: 1px solid hsl(47,65%,84%);height:0.5rem;">
                                            <h6 class="card-title" style="font-size: 12px;font-weight:bold;">Customer
                                                Information</h6>
                                        </div>
                                        <div class="card-body scroll scrdiv" id="customerInfoCardDiv"
                                            style="overflow-y:scroll;height:auto;background-color: hsl(47,87%,94%);border: 1px solid hsl(47,65%,84%);">
                                            <div><small>Customer ID: <span id="iv_customer_code"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                            <div><small>Customer Name: <span id="iv_customer_name"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                            <div><small>TIN: <span id="iv_tin"
                                                        style="font-weight: bold;">N/A</span></small></div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div> <!--end of above row -->
                        <div class="divider divider-info">
                            <div class="divider-text">Service List</div>
                        </div>
                        <div class="row">
                            <div class="col" style="width:98%; margin-left:1%;">
                                <div class="table-responsive scroll scrdiv">
                                    {{-- <small class="text-danger" id="service-error"></small> --}}
                                    <table id="services-table"
                                        class="rtable display table-bordered table-striped table-hover dt-responsive mb-0"
                                        width="100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Category</th>
                                                <th>Service Name</th>
                                                <th>Service Code</th>
                                                <th>Qty.</th>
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
                                        </tfoot>
                                    </table>
                                    {{-- </div>
                        </div> --}}

                                    <div class="row">
                                        <div class="col-xl-9 col-lg-12 mt-2">
                                            <div class="alert alert-danger" role="alert" style="display: none;"
                                                id="cancelledsaleslaertdiv">
                                                <h4 class="alert-heading" id="alertheading">Cancelled</h4>
                                                <div class="alert-body" id="alertboby">
                                                    The sales document number was cancelled!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-12">
                                            <table style="width: 100%;" class="rtable mt-1" style="font-size: 16px;">
                                                <tbody>
                                                    <!-- First row (unchanged) -->
                                                    <tr class="summary-row">
                                                        <td class="summary-label text-right">Sub Total</td>
                                                        <td class="summary-value text-center">
                                                            <label
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="sub-total-label"></label>
                                                            <input type="hidden" name="sub_total"
                                                                class="form-control iv-text-field" id="sub-total"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <!-- Modified rows with font-weight-bold d-block -->
                                                    <tr class="summary-row taxableField" id="taxBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Tax
                                                                (15%)</label></td>
                                                        <td class="summary-value text-center">
                                                            <label
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="tax-label"></label>
                                                            <input type="hidden" name="tax"
                                                                class="form-control iv-text-field" id="tax"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="grandTotalBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                class="summary-label-text">Grand Total</label></td>
                                                        <td class="summary-value text-center">
                                                            <label
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="grand-total-label"></label>
                                                            <input type="hidden" name="grand_total"
                                                                class="form-control iv-text-field" id="grand-total"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="withholdBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;"
                                                                class="summary-label-text">Withhold (2%)</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="withhold-label"></label>
                                                            <input type="hidden" name="withhold"
                                                                class="form-control iv-text-field" id="withhold"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="vatBox"
                                                        style="display: none">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">Vat
                                                                (<span id="vatRateLabel"></span>%)</label></td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="vat-label"></label>
                                                            <input type="hidden" name="vat"
                                                                class="form-control iv-text-field" id="vat"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row" id="netPayBox">
                                                        <td style="font-size: 16px;" class="summary-label text-right">
                                                            <label style="font-size: 16px;"
                                                                class="summary-label-text">Net
                                                                Pay</label>
                                                        </td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="net-pay-label"></label>
                                                            <input type="hidden" name="net_pay"
                                                                class="form-control iv-text-field" id="net-pay"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row text-danger" style="display: none"
                                                        id="discountBox">
                                                        <td style="font-size: 16px;" class="summary-label text-right">
                                                            <label class="summary-label-text">Discount Amount</label>
                                                        </td>
                                                        <td class="summary-value text-center">
                                                            <label style="font-size: 16px;"
                                                                class="summary-value-text iv-static-label text-danger font-weight-bold d-block"
                                                                id="total-discount-label"></label>
                                                            <input type="hidden" name="total_discount"
                                                                class="form-control iv-text-field" id="total-discount"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row">
                                                        <td class="summary-label text-right"><label
                                                                style="font-size: 16px;" class="summary-label-text">No.
                                                                of
                                                                Services</label></td>
                                                        <td class="summary-value text-center">
                                                            <label
                                                                class="summary-value-text iv-static-label font-weight-bold d-block"
                                                                id="service-count-label"></label>
                                                            <input type="hidden" name="no_of_services"
                                                                class="form-control iv-text-field" id="service-count"
                                                                readonly>
                                                            <span id="service-count-text"
                                                                class="summary-value-text iv-static-label"></span>
                                                        </td>
                                                    </tr>
                                                    <!-- Checkbox row remains unchanged -->
                                                    <tr class="summary-row">
                                                        <td colspan="2" style="text-align: center;">
                                                            <div class="demo-inline-spacing">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        id="directcustomCheck1" />
                                                                    <label class="custom-control-label"
                                                                        for="directcustomCheck1">Taxable</label>
                                                                </div>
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
                    <button id="waitingChangeToInvoiceButton" type="button" class="btn btn-info"
                        style="display: none"><i class="fa-sharp fa-solid fa-voucher"></i> <span>Change to
                            Invoice</span></button>
                    <button id="waitingsavebutton" type="button" class="btn btn-info" onclick="waitingSave();"
                        style="display: none"><i id="waitingsavedicon" class="fa-sharp fa-solid fa-floppy-disk"></i>
                        <span>Update</span></button>
                    <button id="savebutton" type="button" class="btn btn-info" onclick="invoiceSave();"><i
                            id="savedicon" class="fa-sharp fa-solid fa-floppy-disk"></i> <span>Save</span></button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
        </div>
    </div>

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
                        <div class="form-group col text-center" style="width: 800px; height: 500px; overflow: hidden;">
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
                        <img id="imagePreview" src="" alt="Image Preview" class="img-fluid"
                            style="display: none;" class="rounded-border"
                            style="min-width: 100%; max-width: 100%; min-height: 100%; max-height: 100%;">
                        <div>
                            <object id="pdfPreview" data="" type="application/pdf" width="100%"
                                height="500px" style="display: none;" class="rounded-border"
                                style="min-width: 100%; max-width: 100%; min-height: 100%; max-height: 100%;">
                                <p>Your browser does not support PDFs. <a href="#" id="pdfDownloadLink">Download
                                        the
                                        PDF instead.</a></p>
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

    <!-- Bootstrap Confirmation (Payment confirm) Modal -->
    <div class="modal fade" id="payConfirmationModal" tabindex="-1" role="dialog"
        aria-labelledby="payConfirmationModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="payConfirmationModalLabel">Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        Are you sure you want to proceed?
                    </p>
                    <small id="conf-error" class="text-danger"></small>
                    <div class="form-group">
                        <label for="conf_fsdoc_no">Fs No. /Doc No.</label>
                        <input type="text" name="conf_fsdoc_no" id="conf_fsdoc_no" class="form-control"
                            placeholder="Enter FS No. or Doc No.">
                        <small id="conf_fsdoc_no-error" class="text-danger"></small>
                    </div>
                    <div class="form-group">
                        <label for="conf_receipt_no">Invoice/Ref No.</label>
                        <input type="text" name="conf_receipt_no" id="conf_receipt_no" class="form-control"
                            placeholder="Enter Invoice/Ref No.">
                        <small id="conf_receipt_no-error" class="text-danger"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="cancelPayButton"
                        data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="confirmPayButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        // ui list of options
        // start of red code
        var invoiceTable;
        var waitingTable;
        var otherinvoiceTable;
        const pusherKey = "{{ config('broadcasting.connections.pusher.key') }}";
        const pusherCluster = "{{ config('broadcasting.connections.pusher.options.cluster') }}";
        const csrfToken = "{{ csrf_token() }}";
        $(document).ready(function() {

            initializePusher();
            blockpasteparemeters();
            let tabtext = 'Waitings Invoices';
            $('#dynamicCardTitle').text(` ${tabtext}`);
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                const activeTabText = $(e.target).text().trim();
                switch (activeTabText) {
                    case 'Waitings':
                        tabtext = 'Waitings Invoices';
                        break;
                    case 'Invoices':
                        tabtext = 'Invoices';
                        break;
                    default:
                        tabtext = 'Other Invoices';
                        break;
                }
                $('#dynamicCardTitle').text(` ${tabtext}`);
            });
            $('#payment_type option[value="3"]').remove();
            waitingsList();
            invoicesList();
            otherinvoicesList();
            // --
            updateCollapseText();
            // Update text when collapse state changes
            $('.card-content').on('show.bs.collapse hide.bs.collapse', function() {
                updateCollapseText();
            });
            $('#invoiceInfoModal').on('hidden.bs.modal', function() {
                invoiceTableRefresh();
                waitingTableRefresh();
            });
            $('#invoiceFormModal').on('hidden.bs.modal', function() {
                invoiceTableRefresh();
                waitingTableRefresh();
            });
            $('a[data-toggle="tab"][href="#waitingsTab"]').on('shown.bs.tab', function() {
                waitingTableRefresh();
            });
            $('a[data-toggle="tab"][href="#invoicesTab"]').on('shown.bs.tab', function() {
                invoiceTableRefresh();
            });
        });

        function blockpasteparemeters() {
            $('#percentamount').on('paste drop contextmenu', function(e) {
                e.preventDefault(); // disable paste, drag-drop, right-click
            });
            // Also block Ctrl+V / Shift+Insert
            $('#percentamount').on('keydown', function(e) {
                if ((e.ctrlKey && e.key === 'v') || (e.shiftKey && e.key === 'Insert')) {
                    e.preventDefault();
                }
            });
        }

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
            let channel = pusher.subscribe('payment-order-updates');
            let channel2 = pusher.subscribe('invoice-updates');
            channel.bind('pusher:subscription_succeeded', function() {
                console.log('Successfully subscribed to patient-updates channel');
            });
            channel.bind('pusher:subscription_error', function(status) {
                console.error('Subscription error:', status);
            });
            const invoiceEvents = {
                'invoice.create': 'create',
                'invoice.update': 'update',
                'invoice.change to pending': 'change to pending',
                'invoice.verify': 'verify',
                'invoice.confirm': 'confirm',
                'invoice.refund': 'refund',
                'invoice.undorefund': 'undorefund',
                'invoice.void': 'void',
                'invoice.undovoid': 'undovoid',
                'invoice.back to verify': 'back to verify',
                'invoice.back to pending': 'back to pending',
                'invoice.back to draft': 'back to draft',
            };
            let paymentOrderEvents = {
                'payment.order.send to invoice': 'send to invoice',
                'payment.order.back to draft': 'back to draft',
                'payment.order.update': 'update',
                'payment.order.undobackpo': 'undobackpo',
                'payment.order.void': 'void',
                'payment.order.undovoid': 'undovoid',
            };
            Object.entries(paymentOrderEvents).forEach(([eventName, action]) => {
                channel.bind(eventName, (data) => {
                    console.log(`Received payment-update.${action} event:`, data);
                    waitinghandleRealTimeUpdate(data, action);
                });
            });
            Object.entries(invoiceEvents).forEach(([eventName, action]) => {
                channel2.bind(eventName, (data) => {
                    console.log(`Received invoice-update.${action} event:`, data);
                    invoicehandleRealTimeUpdate(data, action);
                });
            });
            // For debugging - log all events
            channel.bind_global(function(event, data) {
                console.log(`Global event: ${event}`, data);
            });
        }

        function waitinghandleRealTimeUpdate(data, action) {
            if (waitingTable) {
                waitingTable.search('').draw();
                waitingTable.ajax.reload(null, true);
            }
            // console.log('data=',data);
            const orderId = data.model.waiting_no ? `${data.model.waiting_no}` : '';
            const notificationSettings = {
                'back to draft': {
                    message: `This reference number ${orderId} has been changed to draft`,
                    type: 'info'
                },
                'send to invoice': {
                    message: `This reference number ${orderId} has been created`,
                    type: 'info'
                },
            };
            const defaultSetting = {
                message: `This reference number ${orderId} has been modified`,
                type: 'info'
            };
            const setting = notificationSettings[data.action] || defaultSetting;
            showNotification(setting.message, setting.type);
            let waitingInfoModalIsOpened = $('#invoiceFormModal').hasClass('show');
            let isOpen = $('#invoiceInfoModal').hasClass('show');
            if (isOpen) {
                let recordId = parseInt($('#ivID').val()) || 0; // Note the # for ID selector
                if (recordId === data.model.id){
                    showwaitinginformation(data.model.id);
                }
            }
            if (waitingInfoModalIsOpened) {
                // If the waiting info modal is open, refresh the waiting info
                if (action === 'void') {
                    let isOneditedMode = parseInt($('#paymentOrderID').val()) || 0; // Note the # for ID selector
                    if (isOneditedMode > 0) {
                        showpopupmessagestoastr('info', 'This payment order has been voided, you cannot edit it anymore.',
                            'Notice');
                    }
                }
            }
        }

        function invoicehandleRealTimeUpdate(data, action) {
            // Refresh DataTable if exists
            if (invoiceTable) {
                invoiceTable.search('').draw();
                invoiceTable.ajax.reload(null, true);
            }
            const orderId = data.model.invoice_id ? `#${data.model.invoice_id}` : '';
            const notificationSettings = {
                'create': {
                    message: `This invoice ${orderId} has been created`,
                    type: 'info'
                },
                'update': {
                    message: `This invoice ${orderId} has been updated`,
                    type: 'info'
                },
                'change to pending': {
                    message: `This invoice ${orderId} status changed to pending`,
                    type: 'info'
                },
                'verify': {
                    message: `This invoice ${orderId} has been verified`,
                    type: 'info'
                },
                'confirm': {
                    message: `Invoice ${orderId} has been confirmed`,
                    type: 'info'
                },
                'refund': {
                    message: `Invoice ${orderId} has been refunded`,
                    type: 'info'
                },
                'undorefund': {
                    message: `This invoice ${orderId} has been undo refund`,
                    type: 'info'
                },
                'void': {
                    message: `This invoice ${orderId} has been voided`,
                    type: 'info'
                },
                'undovoid': {
                    message: `This invoice ${orderId} has been undo void`,
                    type: 'info'
                },
                'back to verify': {
                    message: `This invoice ${orderId} status reverted to verify`,
                    type: 'info'
                },
                'back to pending': {
                    message: `This invoice ${orderId} status reverted to pending`,
                    type: 'info'
                },
                'back to draft': {
                    message: `This invoice ${orderId} has been reverted to draft status`,
                    type: 'info'
                }
            };
            const defaultSetting = {
                message: `This invoice ${orderId} has been modified`,
                type: 'info'
            };
            let invoiceInfoModalIsOpened = $('#invoiceInfoModal').hasClass('show');
            if (invoiceInfoModalIsOpened) {
                let recordId = parseInt($('#ivID').val()) || 0; // Note the # for ID selector
                if (recordId === data.model.id){
                    // If the invoice info modal is open, refresh the invoice info
                    showInvoiceInfo(data.model.id);
                }
            }
            const setting = notificationSettings[action] || defaultSetting;
            showNotification(setting.message, setting.type);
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

        function showpopupmessagestoastr(icon, message, title) {
            Swal.fire({
                title: title,
                icon: icon,
                html: `<b><p style='color:red;'>${message}</b></p>`,
                showCancelButton: true,
                allowOutsideClick: false,
                cancelButtonText: "Cancel",
                confirmButtonText: "Ok",
                confirmButtonClass: "btn-info",
                cancelButtonClass: "btn-danger",
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#invoiceFormModal").modal('hide');
                } else {
                    $("#invoiceFormModal").modal('hide');
                }
            });
        }

        function openfsno() {
            $("#fs_no").prop("readonly", false);
        }

        function openreceiptno() {
            $("#receipt_no").prop("readonly", false);
        }

        function opendocno() {
            $("#doc_no").prop("readonly", false);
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


        // Payment type change handler
        $('#payment_type').on('change', function() {
            const $paymentType = $(this);
            const selectedPaymentType = $paymentType.val();
            const fields = {
                mrc: $('#mrc_no').val() || 0,
                pos: $('#pos').val() || 0,
                invoiceID: $('#invoiceID').val() || 0,
                receipt_type: $('#receipt_type').val() || 0,
                process_type: $('#process_type').val() || 0,
                pos_for_edit: $('#pos_for_edit').val() || 0
            };

            // Reset previous errors
            toastr.clear();

            // Validation checks
            const validations = [{
                    condition: !selectedPaymentType,
                    message: 'Please select a payment type'
                },
                {
                    condition: fields.process_type == 0,
                    message: 'Payment Process value cannot be empty or zero'
                },
                {
                    condition: fields.receipt_type == 0,
                    message: 'Receipt value cannot be empty or zero'
                },
                {
                    condition: fields.pos == 0,
                    message: 'Station value cannot be empty or zero'
                },
                {
                    condition: fields.receipt_type == {{ config('dn_constants.fiscal_receipt_type') }} &&
                        fields.mrc == 0,
                    message: 'MRC number cannot be empty or zero'
                }
            ];
            let istaxable = $('#process_type').val() == {{ config('dn_constants.with_process_type') }} ? true :
                false;
            if (istaxable) {
                for (const validation of validations) {
                    if (validation.condition) {
                        resetPaymentType($paymentType);
                        toastrMessage('error', validation.message, 'Validation Error');
                        return;
                    }
                }
            }
            // Check for validations


            // Process based on receipt type
            if (fields.receipt_type == {{ config('dn_constants.fiscal_receipt_type') }}) {
                handleFiscalReceipt(selectedPaymentType, fields);
            } else {
                handleManualReceipt(selectedPaymentType, fields);
            }
        });

        function reassignvalues() {
            const fields = {
                mrc: $('#mrc_no').val() || '0',
                pos: $('#pos').val() || '0',
                invoiceID: $('#invoiceID').val() || '0',
                receipt_type: $('#receipt_type').val() || '0',
                process_type: $('#process_type').val() || '0',
                pos_for_edit: $('#pos_for_edit').val() || '0',
            };

            if (fields.invoiceID !== '0' && fields.pos === fields.pos_for_edit && $('#directcustomCheck1').is(':checked')) {
                $('#fs_no').val($('#fs_no_for_edit').val());
                $('#receipt_no').val($('#receipt_no_for_edit').val());
                $('#receipt_type').select2('destroy').val($('#reciept_type_for_edit').val()).select2();
                $('#mrc_no').select2('destroy').val($('#mrc_for_edit').val()).select2();
                $('#payment_type').select2('destroy').val($('#payment_type_for_edit').val()).select2();
            }
        }
        // Helper functions
        function resetPaymentType($element) {
            $element.select2('destroy').val(null).select2();
        }

        function handleFiscalReceipt(paymentType, fields) {
            if (fields.invoiceID == 0) {
                generateInvoiceAndFsNumber(fields.pos, fields.mrc, paymentType, fields.invoiceID);
            } else {
                fields.pos == fields.pos_for_edit ?
                    assignFsAndInvoiceFromHidden() :
                    generateInvoiceAndFsNumber(fields.pos, fields.mrc, paymentType, 0);
            }
        }

        function handleManualReceipt(paymentType, fields) {
            $('#voidtypelabel').html('Cancel Doc No');
            $('#alertboby').html('The sales document number is cancelled!');
            $.ajax({
                type: "GET",
                url: `{{ url('getinvoiceandmanulnumber') }}/${fields.pos}/${paymentType}/${fields.invoiceID}`,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => unblockUI(cardSection),
                success: handleManualSuccessResponse,
                error: handleAjaxError
            });
        }

        function assignFsAndInvoiceFromHidden() {
            $('#fs_no').val($('#fs_no_for_edit').val());
            $('#receipt_no').val($('#receipt_no_for_edit').val());
        }

        function generateInvoiceAndFsNumber(pos, mrc, paymentType, invoiceID) {
            $.ajax({
                url: `{{ url('getinvoiceandfsnumber') }}/${pos}/${mrc}/${paymentType}/${invoiceID}`,
                type: 'GET',
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => unblockUI(cardSection),
                success: handleSuccessResponse,
                error: handleAjaxError
            });
        }

        function handleManualSuccessResponse(response) {
            $('#doc_no').val(response.invoice);
        }

        function handleSuccessResponse(response) {
            $('#fs_no').val(response.fsnumber);
            $('#receipt_no').val(response.prefix + response.invoice);

            const voidMessages = {
                1: {
                    label: 'Cancel FS No',
                    message: 'The Invoice FS number is cancelled!'
                },
                2: {
                    label: 'Cancel Invoice/Ref#',
                    message: 'The invoice number is cancelled!'
                },
                3: {
                    label: 'Cancel Fs & Invoice No',
                    message: 'The Fs and invoice number is cancelled!'
                }
            };

            if (response.void in voidMessages) {
                const {
                    label,
                    message
                } = voidMessages[response.void];
                $('#voidtypelabel').text(label);
                $('#alertboby').html(message);
            } else {
                $('#voidtypelabel').text('unknown');
            }

            if (response.status == "Test") {
                $('#alertheading').html('Test invoices');
                $('#alertboby').html('The sales Fs and invoice number is test!');
                $('#cancelledsaleslaertdiv').show();
            } else {
                $('#cancelledsaleslaertdiv').hide();
            }
        }

        function handleAjaxError(xhr) {
            const errorMessage = xhr.responseJSON?.message || 'An error occurred';
            toastrMessage('error', errorMessage, 'Error!');
        }


        $("#testcheckbox").click(function() {
            handleCheckboxChange($(this), $('#cancelcheckbox'), 'Test Invoices',
                'The sales Fs and Invoice number is test!', $('#testcheckboxvalue'), $('#cancelcheckboxvalue'));
        });

        $("#cancelcheckbox").click(function() {
            handleCheckboxChange($(this), $('#testcheckbox'), 'Cancelled',
                'The sales document number is cancelled!', $('#cancelcheckboxvalue'), $('#testcheckboxvalue'));
        });

        function handleCheckboxChange(checkbox, otherCheckbox, heading, body, valueField, otherValueField) {
            $('#cancelledsaleslaertdiv').show();
            if (checkbox.is(":checked")) {
                otherCheckbox.prop('checked', false);
                $('#alertheading').html(heading);
                $('#alertboby').html(body);
                valueField.val(valueField.attr('id') === 'testcheckboxvalue' ? 'Test' : 'Cancel');
                otherValueField.val('');
            } else {
                valueField.val('');
                $('#cancelledsaleslaertdiv').hide();
            }
        }
        // end of red code
        var gender = {
            @foreach (config('dn_options.gender') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var pt_status = {
            @foreach (config('dn_options.status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var waiting_payment_order_status = {
            @foreach (config('dn_options.waiting_payment_order_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var payment_order_status = {
            @foreach (config('dn_options.payment_order_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var invoice_type = {
            @foreach (config('dn_options.invoice_type') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var payment_type = {
            @foreach (config('dn_options.payment_type') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var receipt_type = {
            @foreach (config('dn_options.receipt_type') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var invoice_status = {
            @foreach (config('dn_options.invoice_status') as $key => $value)
                {{ $key }}: "{{ $value }}",
            @endforeach
        };

        var categories = {
            @foreach ($categories as $item)
                {{ $item->id }}: "{{ $item->Name }}",
            @endforeach
        };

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
                    category: {
                        id: {{ $item->category ? $item->category->id : null }},
                        name: "{{ $item->category ? $item->category->Name : null }}",
                    }
                },
            @endforeach
        };
        // ---
        function setColoredStatus(statusCode, statusText) {
            let coloredStatus = '';
            let colorCode = '';
            let blackStatuses = [
                invoice_status[{{ config('dn_constants.draft_invoice_status') }}],
                invoice_status[{{ config('dn_constants.refunded_invoice_status') }}],
                waiting_payment_order_status[{{ config('dn_constants.hold_payment_order_status') }}],
                waiting_payment_order_status[{{ config('dn_constants.returned_from_waiting_payment_order_status') }}],
            ];
            let orangeStatuses = [
                waiting_payment_order_status[{{ config('dn_constants.waiting_payment_order_status') }}],
                invoice_status[{{ config('dn_constants.pending_invoice_status') }}],
                "Undo Void",
                "Back to Draft"
            ];
            let greenStatuses = [
                invoice_status[{{ config('dn_constants.confirmed_invoice_status') }}],
                waiting_payment_order_status[{{ config('dn_constants.completed_payment_order_status') }}],
            ];
            let redStatuses = [
                invoice_status[{{ config('dn_constants.void_invoice_status') }}],
                invoice_status[{{ config('dn_constants.cancelled_invoice_status') }}],
                invoice_status[{{ config('dn_constants.tested_invoice_status') }}],
            ];
            let blueStatuses = [
                invoice_status[{{ config('dn_constants.verified_invoice_status') }}],
                invoice_status[{{ config('dn_constants.refunded_invoice_status') }}],
                waiting_payment_order_status[{{ config('dn_constants.inprogress_payment_order_status') }}],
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

        function calculateCashAndCredit() {
            let percent = parseFloat($('#percentamount').val()) || 0;
            // Enforce min = 1 and max = 99
            if (percent < 1) {
                percent = 1;
                showNotification('Minimum allowed percent is 1.', 'info');
            } else if (percent > 99) {
                percent = 99;
                showNotification('Maximum allowed percent is 99.', 'info');
            }
            $('#percentamount').val(percent);

            const total = parseFloat($('#iv-sub-total-label').text()) || 0;
            const tax = parseFloat($('#iv-tax-label').text()) || 0; // assuming tax label exists

            // Cash & Credit calculations
            const cash = (total * (percent / 100)).toFixed(2);
            const credit = (total - cash).toFixed(2);

            // Grand totals
            const cashGrandTotal = (parseFloat(cash) + tax).toFixed(2);
            const creditGrandTotal = (parseFloat(credit) + tax).toFixed(2);

            // Update UI
            $('#cashsubtotalLbl').text(cash);
            $('#cashtaxLbl').text(tax);
            $('#cashgrandtotalLbl').text(cashGrandTotal);

            $('#creditsubtotalLbl').text(credit);
            $('#credittaxLbl').text(tax);
            $('#creditgrandtotalLbl').text(creditGrandTotal);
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
                    case 'Pending':
                        icons = 'warning timeline-point';
                        addedclass = 'text-warning';
                        break;
                    case 'Back to Pending':
                        icons = 'warning timeline-point';
                        addedclass = 'text-warning';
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
                    case 'Back to Verified':
                        icons = 'primary timeline-point';
                        addedclass = 'text-primary';
                        reason = '<p class="text-muted"><b><u>Reason: </u></b>' + value.reason + '.</p>';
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
                    case 'Refunded':
                        icons = 'primary timeline-point';
                        addedclass = 'text-primary';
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
            setTimeout(function() {
                $(targetPosition).parent().scrollTop(0)
            }, 200);
        }
        // --
        var gblIndex = 0;
        var gbl2Index = 0;
        // --
        function setvaluestoemptyIV() {
            // error labels
            $('.iv-error-label').text('');
            // text fields
            $(".iv-text-field").val('');
            $(".iv-static-field").text('');
            $(".iv-static-label").text('');
            $('#add-row-btn').prop('disabled', false);
            $('#cancelcheckbox, #testcheckbox').prop('checked', false);
            // select boxes
            $('#directcustomCheck1').prop('checked', true);
            const $invoiceTo = $('#invoice_to');
            const $pamentorder = $('#payment_order');
            const $paymentType = $('#payment_type');
            $paymentType.find('option').prop('disabled', false).removeAttr('hidden');
            $invoiceTo.off('select2:opening');
            let ivType = '';
            $.each(invoice_type, function(index, item) {
                ivType += `<option value="${index}">${item}</option>`;
            });
            resetSelect2Dropdowns();
            enableDropdownOptions();
            getAllPaymentOrders();
            $('#invoice_type').html(ivType);
            // set field defaults
            // $('#invoice_type').val({{ config('dn_constants.direct_invoice_reference') }}).change();
            //$('#process_type').select2('destroy').val({{ config('dn_constants.with_process_type') }}).select2();
            $('#process_type').val({{ config('dn_constants.with_process_type') }});
            $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
            // $('#receipt_type').val({{ config('dn_constants.fiscal_receipt_type') }}).change();
            $('#services-table tbody').empty();
            $("#waitingChangeToInvoiceButton").hide();
            $("#waitingsavebutton").hide();
            $("#savebutton").show();
            $("#invoiceFormModalTitle").text("Add Invoice");
            $("#savebutton").find('span').text("Save");
            $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
            $("#savedicon").removeClass("fa-duotone fa-pen");
            $("#savedicon").addClass("fa-sharp fa-solid fa-floppy-disk");
            $('#cancelledsaleslaertdiv').hide();
        }

        function getAllPaymentOrders() {
            const $paymentOrder = $('#payment_order');
            $.ajax({
                type: "GET",
                url: "{{ url('getallpaymentorders') }}",
                beforeSend: () => blockUI(cardSection, 'Loading payment orders...'),
                complete: () => unblockUI(cardSection),
                success: (response) => {
                    const {
                        paymentOrders = []
                    } = response;

                    // Reset dropdown with default option
                    $paymentOrder.empty().append(
                        $('<option>', {
                            value: '',
                            text: 'Select Payment Order'
                        })
                    );

                    // Append fetched orders
                    paymentOrders.forEach(order => {
                        const patientName = order.patient ?
                            `${order.patient.first_name} ${order.patient.middle_name || ''}`.trim() :
                            '';

                        $paymentOrder.append(
                            $('<option>', {
                                value: order.id,
                                text: `${order.order_id} - ${order.no_of_services} items`,
                                'data-patient': patientName,
                                'data-date': order.order_date,
                                'data-amount': order.grand_total
                            })
                        );
                    });

                    // Initialize/refresh select2
                    $paymentOrder.select2({
                        placeholder: "Select Payment Order",
                        allowClear: true,
                        width: '100%'
                    });
                },
                error: (xhr, status, error) => {
                    console.error('Error fetching payment orders:', error);
                    toastrMessage('error', 'Failed to load payment orders. Please try again.', 'Error');
                }
            });
        }


        function resetSelect2Dropdowns() {
            const dropdowns = [
                '#pos',
                '#payment_type',
                '#receipt_type',
                '#mrc_no',
                '#patient',
                '#invoice_to',
                '#patient'
                // Add other dropdown selectors as needed'
            ];
            dropdowns.forEach(dropdown => {
                $(dropdown).select2('destroy').val(null).select2();
            });
        }

        function enableDropdownOptions() {
            const dropdownOptions = [
                '#pos option',
                '#invoice_to option',
                '#patient option',
            ];
            dropdownOptions.forEach(option => {
                $(option).prop('disabled', false);
            });
        }

        $('body').on('click', '#waitingChangeToInvoiceButton', function() {
            invoiceSavedata();
        });

        // --
        $('body').on('click', '.invoiceAddButton', function() {
            $('#invoiceID').val('');
            $('#paymentOrderID').val('');
            setvaluestoemptyIV();
            $('.summary-value .iv-text-field').val("0.0");
            $('.summary-value-text .iv-static-label').text("0.0");
            $('#invoiceFormModal').modal('show');
            var currentdate = $('#currentdate').val();
            flatpickr('#invoice_date', { // Initialize flatpickr with the desired configuration
                dateFormat: 'Y-m-d',
                defaultDate: currentdate,
                maxDate: 'today',
                clickOpens: true,
                allowInput: false
            });
        });

        function invoiceSave() {
            // DOM elements cache
            const $cancelCheckbox = $('#cancelcheckbox');
            const $voidTypeLabel = $('#voidtypelabel');

            // Get values with proper fallbacks
            const docNo = $('#doc_no').val() || '0';
            const fsNo = $('#fs_no').val() || '0';
            const invoiceNo = $('#receipt_no').val() || '0';
            const cancelLabel = $voidTypeLabel.text() || '';

            // Early return if no cancellation needed
            if (!$cancelCheckbox.is(':checked')) {
                return invoiceSavedata();
            }

            // Message configuration based on cancellation type
            const cancellationMessages = {
                'Cancel Invoice/Ref#': `Are you sure you want to cancel this invoice number <b>${invoiceNo}</b>?`,
                'Cancel FS No': `Are you sure you want to cancel this invoice FS number <b>${fsNo}</b>?`,
                'Cancel Doc No': `Are you sure you want to cancel this invoice document number <b>${docNo}</b>?`,
                'Cancel Fs & Invoice No': `Are you sure you want to cancel this invoice FS number and invoice number <b>${fsNo} and ${invoiceNo}</b>?`
            };
            // Get the appropriate message or use default
            const message = cancellationMessages[cancelLabel] ||
                `Are you sure you want to cancel this document?`;
            // Show confirmation dialog
            Swal.fire({
                title: 'Notice!',
                html: message,
                icon: 'warning',
                showCancelButton: true,
                allowOutsideClick: false,
                confirmButtonText: 'Cancel invoice',
                customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger ml-1'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    invoiceSavedata();
                }
                // No need for else-if since we don't do anything on cancel
            });
        }
        // record save
        function invoiceSavedata() {
            const $lastRow = $('#services-table tbody tr:last');
            const isCancelInvoice = $('#cancelcheckbox').is(':checked');
            const isTestInvoice = $('#testcheckbox').is(':checked'); // kept in case used later
            // 🔹 Validation: require a valid row unless it's a cancel invoice
            const isRowInvalid = $lastRow.length === 0 || ($lastRow.length > 0 && !validateRow($lastRow));
            if (!isCancelInvoice && isRowInvalid) {
                toastrMessage('error', 'Please add a service or complete the last row before saving.', 'Error');
                return;
            }
            // 🔹 Clear previous error labels
            $('.iv-error-label').empty();
            // 🔹 Prepare form data
            const formEl = document.getElementById("invoiceForm");
            const formData = new FormData(formEl);
            $.ajax({
                type: "POST",
                url: "{{ url('save-invoice') }}",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                beforeSend: () => blockUI(cardSection, 'Saving invoice, please wait...'),
                complete: () => unblockUI(cardSection),
                error: (xhr) => {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        showValidationErrors(errors);
                    }
                    toastrMessage('error', 'Please check the form for errors.', 'Validation Error');
                },
                success: (response) => {
                    if (response.success) {
                        $("#invoiceFormModal").modal('hide');
                        showInvoiceInfo(response.invoice.id);
                        return;
                    }
                    if (response.notedit) {
                        toastrMessage('error', response.message, 'Error');
                        return;
                    }
                    // 🔹 Fallback error if no recognized keys
                    const message = response.message || 'An unexpected error occurred. Please try again.';
                    toastrMessage('error', message, 'Whoops');
                }
            });
        }
        function showValidationErrors(errors) {
            const errorFields = {
                'payment_order': '#payment_order-error',
                'process_type': '#process_type-error',
                'receipt_type': '#receipt_type-error',
                'mrc_no': '#mrc_no-error',
                'fs_no': '#fs_no-error',
                'doc_no': '#doc_no-error',
                'pos': '#pos-error',
                'invoice_type': '#invoice_type-error',
                'process_type': '#process_type-error',
                'payment_type': '#payment_type-error',
                'invoice_date': '#invoice_date-error',
            };
            // Display errors for each field
            Object.keys(errorFields).forEach(field => {
                if (errors[field]) {
                    $(errorFields[field]).html(errors[field][0]);
                }
            });
        }

        $('#invoiceEditButton').click(function() {
            var id = $('#ivID').val() || 0;
            setvaluestoemptyIV();
            $("#fs_no").prop("readonly", true);
            $("#receipt_no").prop("readonly", true);
            $("#doc_no").prop("readonly", true);
            $('#receipt_type_box').show();
            $.ajax({
                type: "GET",
                url: "{{ url('invoice') }}/" + id,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                    $('#invoiceInfoModal').modal('hide');
                    $('#invoiceFormModal').modal('show');
                    $('#savebutton').show();
                    $("#invoiceFormModalTitle").text("Edit Invoice");
                    $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                    $("#savedicon").removeClass("fa-duotone fa-pen");
                    $("#savedicon").addClass("fa-duotone fa-pen");
                    $("#savebutton").find('span').text("Update");
                },
                success: function(response) {
                    let recordData = response.invoice;
                    let paymentOrder = recordData.payment_order;
                    let patient = recordData.patient;
                    let invoiceTo = recordData.invoice_to;
                    // ---
                    $('#iv_invoice_no').html(`<b>${recordData.invoice_id}</b>`);
                    $('#iv_invoice_status').html(
                        `<b>${setColoredStatus(recordData.status, invoice_status[recordData.status])}</b>`
                    );
                    // --
                    $('#invoiceID').val(recordData.id);
                    $('#invoice_type').select2('destroy').val(recordData.invoice_type).select2();
                    toggleByInvoiceType();
                    updateSelect2('#payment_order', paymentOrder ? paymentOrder.id : null, true);
                    toggleByPaymentOrder();
                    // ---
                    //$('#patient').select2('destroy').val(patient.id).select2();
                    updateSelect2('#patient', patient.id, true);
                    toggleByPatient();
                    $('#invoice_to').select2('destroy').val(invoiceTo ? invoiceTo.id : null).select2();
                    toggleByInvoiceTo();
                    // --
                    $('#pos').select2('destroy').val(recordData.pos_id).select2();
                    toggleByPOS();
                    $('#process_type').val(recordData.process_type);
                    $('#have_invoice').val(recordData.have_invoice);
                    const $invoiceTo = $('#invoice_to');
                    if (recordData.process_type == 1) {
                        $('#directcustomCheck1').prop('checked', true);
                        $invoiceTo.off('select2:opening');
                    } else {
                        $('#directcustomCheck1').prop('checked', false);
                        $invoiceTo.select2('destroy').val(null).select2({
                            minimumResultsForSearch: -1
                        }).on('select2:opening', function(e) {
                            e.preventDefault();
                        });
                    }

                    toggleByProcType();
                    $('#receipt_type').select2('destroy').val(recordData.receipt_type).select2();
                    toggleByReceiptType();
                    if (recordData.receipt_type == {{ config('dn_constants.fiscal_receipt_type') }}) {
                        $('#mrc_no_box').show();
                        $('#fs_no_box').show();
                        $('#receipt_no_box').show();
                        $('#doc_no_box').hide();
                        fetchMRCs(recordData.pos_id, recordData.mrc_no, setSelected);
                    } else {
                        $('#mrc_no_box').hide();
                        $('#fs_no_box').hide();
                        $('#receipt_no_box').hide();
                        $('#doc_no_box').show();
                    }
                    const fieldsToUpdate = {
                        '#fs_no': recordData.fs_no,
                        '#doc_no': recordData.doc_no,
                        '#receipt_no': recordData.receipt_no,
                        '#fs_no_for_edit': recordData.fs_no,
                        '#doc_no_for_edit': recordData.doc_no,
                        '#receipt_no_for_edit': recordData.receipt_no,
                        '#pos_for_edit': recordData.pos_id,
                        '#reciept_type_for_edit': recordData.receipt_type,
                        '#mrc_for_edit': recordData.mrc_no,
                        '#payment_type_for_edit': recordData.payment_type,
                        '#payment_type_for_po': paymentOrder.invoice_type,
                    };
                    $.each(fieldsToUpdate, function(selector, value) {
                        $(selector).val(value || ''); // Sets empty string if value is falsy
                    });
                    $('#remark').val(recordData.remark);


                    // Destroy and reinitialize select2
                    // Populate services table
                    let savedServices = recordData.items;
                    populateServicesTable(savedServices);
                    const posId = recordData.pos_id;
                    const $paymentType = $('#payment_type');
                    if ($paymentType.hasClass('select2-hidden-accessible')) {
                            $paymentType.select2('destroy');
                        }
                    if (paymentOrder.invoice_type == {{ config('dn_constants.cash_credit_payment_type') }}) {
                        console.log('Only the matching payment_type option will be visible');
                         // Hide all options first
                        const target = String(recordData.payment_type).trim();
                         // Hide + disable all options except the matching one
                        $paymentType.find('option').each(function () {
                            const $opt = $(this);
                            const val = String($opt.val()).trim();
                            const txt = $opt.text().trim();
                            if (val !== target && txt !== target) {
                            $opt.prop('disabled', true).attr('hidden', true);
                            } else {
                            $opt.prop('disabled', false).removeAttr('hidden');
                            }
                        });
                        if(posId == 0){
                            $paymentType.val(null);
                        } else{
                            $paymentType.val(recordData.payment_type);
                        }
                        $('#add-row-btn').prop('disabled', true);
                        $('.delete-btn').prop('disabled', true);
                        // Always unbind before binding
                        $('#services-table tbody').off('focus', 'td.unit-price input');
                    } else {
                        console.log('Show all payment type options');
                        $paymentType.find('option').prop('disabled', false).removeAttr('hidden');
                        $paymentType.val(recordData.payment_type);
                        $('#add-row-btn').prop('disabled', false);
                        $('.delete-btn').prop('disabled', false);
                        // Always unbind before binding
                    }
                    $paymentType.select2({ width: '100%', allowClear: true });
                    flatpickr('#invoice_date', { // Initialize flatpickr with the desired configuration
                        dateFormat: 'Y-m-d',
                        defaultDate: recordData.invoice_date,
                        maxDate: 'today',
                        clickOpens: true,
                        allowInput: false
                    });
                    // ---
                    // ---
                    $('#sub-total').val(recordData.sub_total);
                    $('#tax').val(recordData.tax);
                    $('#grand-total').val(recordData.grand_total);
                    $('#discountBox').hide();
                    if (recordData.total_discount) {
                        $('#discountBox').show();
                        $('#total-discount').val(parseFloat(recordData.total_discount).toFixed(2));
                        $('#total-discount-label').text(parseFloat(recordData.total_discount).toFixed(
                            2));
                    }
                    $('#withholdBox').hide();
                    $('#vatBox').hide();
                    if (recordData.withhold) {
                        $('#withholdBox').show();
                        $('#withhold').val(recordData.withhold);
                    }
                    if (recordData.vat) {
                        $('#vatBox').show();
                        $('#vatRate').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                        $('#vat').val(recordData.vat);
                    }
                    $('#withhold').val(recordData.withhold);
                    $('#net-pay').val(recordData.net_pay);
                    $('#service-count').val(recordData.no_of_services);
                    assignCancelAndTestCheckBox(recordData.status);
                }
            });
        });

        function assignCancelAndTestCheckBox(status) {
            // Cache DOM elements
            const $cancelCheckbox = $('#cancelcheckbox');
            const $testCheckbox = $('#testcheckbox');
            const $alertDiv = $('#cancelledsaleslaertdiv');
            const $alertHeading = $('#alertheading');
            const $alertBody = $('#alertboby'); // Note: Fixed typo from original ('alertboby')
            // Define status constants
            const STATUS = {
                CANCELLED: [8, 9],
                TEST: 10
            };
            // Determine alert state
            const isCancelled = STATUS.CANCELLED.includes(status);
            const isTest = status === STATUS.TEST;
            const shouldShowAlert = isCancelled || isTest;
            // Set checkboxes - ensure only one can be checked
            $cancelCheckbox.prop('checked', isCancelled);
            $testCheckbox.prop('checked', isTest);
            // Toggle alert visibility
            $alertDiv.toggle(shouldShowAlert);
            // Set alert content if visible
            if (shouldShowAlert) {
                if (isCancelled) {
                    $alertHeading.text('Cancelled');
                    $alertBody.text('The above invoice is cancelled');
                } else {
                    $alertHeading.text('Tested');
                    $alertBody.text('The above invoice is tested');
                }
            }
        }
        // --
        function waitingsList() {
            waitingTable = $('#waitingTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                fixedHeader: true,
                searchHighlight: true,
                destroy: true,
                scrollY: 'calc(100vh - 450px)', // This automatically adjusts to screen height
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
                                <"col-lg-12 col-xl-9 pl-xl-75 pl-0 filters">
                                <"col-lg-12 col-xl-1 pl-xl-75 pl-0"
                                    <"dt-action-buttons text-xl-right text-lg-left text-md-right text-left
                                    d-flex align-items-center justify-content-lg-end align-items-center
                                    flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>
                                >t
                                <"d-flex justify-content-between mx-2 row mb-1"
                                    <"col-sm-12 col-md-3"i>
                                    <"col-sm-12 col-md-6">
                                    <"col-sm-12 col-md-3"p>
                                >
                            `,
                buttons: [],
                ajax: {
                    url: "{{ url('list-waiting-invoices') }}",
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocusWaiting('#waitingTable');
                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'waiting_no',
                        name: 'waiting_no',
                    },
                    {
                        data: 'order_id',
                        name: 'order_id',
                    },
                    {
                        data: 'patient.patient_id',
                        name: 'patient.patient_id',
                    },
                    {
                        data: 'patient.first_name',
                        name: 'patient.first_name',
                    },
                    {
                        data: 'patient.phone_no1',
                        name: 'patient.phone_no1',
                    },
                    {
                        data: 'patient.gender',
                        name: 'patient.gender',
                    },
                    {
                        data: 'waiting_date',
                        name: 'waiting_date',
                    },
                    {
                        data: 'net_pay',
                        name: 'net_pay',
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
                        data: 'patient.middle_name',
                        name: 'patient.middle_name',
                    },
                    {
                        data: 'patient.last_name',
                        name: 'patient.last_name',
                    },
                    {
                        data: 'patient.phone_no2',
                        name: 'patient.phone_no2',
                    },
                ],
                columnDefs: [{
                        targets: 4,
                        render: function(data, type, row, meta) {
                            let l_name = row['patient']['last_name'] ? row[
                                'patient'
                            ]['last_name'] : '';
                            return row['patient']['first_name'] + ' ' + row[
                                'patient'
                            ]['middle_name'] + ' ' + l_name;
                        }
                    },
                    {
                        targets: 5,
                        render: function(data, type, row, meta) {
                            let phone1 = row['patient']['phone_no1'] ? row[
                                'patient'
                            ]['phone_no1'] : '';
                            let phone2 = row['patient']['phone_no2'] ? row[
                                'patient'
                            ]['phone_no2'] : '';
                            return phone1 + ' ' + phone2;
                        }
                    },
                    {
                        targets: 6,
                        render: function(data, type, row, meta) {
                            return gender[data];
                        }
                    },
                    {
                        targets: 9,
                        render: function(data, type, row, meta) {
                            return `<b>${setColoredStatus(data, waiting_payment_order_status[data])}</b>`;
                            //return `<b><span class="text-warning">Waiting</span></b>`;
                        }
                    },
                    {
                        targets: 10,
                        render: function(data, type, row, meta) {
                            var anchor = `<a class="waitingInfoButton" href="javascript:void(0)" data-id='${data}' data-status='${row.status}' title="Record Info">
                                <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                            </a>`;
                            return anchor;
                        }
                    },
                    {
                        targets: 11,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 12,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 13,
                        searchable: true,
                        visible: false
                    },
                ],

                initComplete: function() {
                    const statusOptions = {
                        fiscalyear: {
                            @foreach ($fiscalyears as $fiscalyear)
                                "{{ $fiscalyear->FiscalYear }}": "{{ $fiscalyear->Monthrange }}",
                            @endforeach
                        },
                        gender: {
                            @foreach (config('dn_options.gender') as $key => $value)
                                {{ $key }}: "{{ $value }}",
                            @endforeach
                        },
                        waitingStatus: {
                            @foreach (config('dn_options.waiting_payment_order_status') as $key => $value)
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
                    const createSingleSelectPicker = (name, options, placeholder, columnIndex) => {
                        const selectId = `select-${name}`;
                        const select = $(`
                                        <select id="${selectId}" class="selectpicker invoiceselect"
                                                data-live-search="true"
                                                title="${placeholder}"
                                                style="width: 250px">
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
                            noneSelectedText: placeholder
                        });
                        // Handle selection changes
                        select.on('changed.bs.select', function() {
                            // Update table filtering with single value
                            const value = $(this).val() || '';
                            waitingTable.column(columnIndex).search(value, true, false).draw();
                        });
                        return select;
                    };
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
                            waitingTable.column(columnIndex).search(values.length ? values.join(
                                '|') : '', true, false).draw();
                        });
                        return select;
                    };
                    // Create filters with placeholders and fixed width
                    createSingleSelectPicker('waitingfiscalyear', statusOptions.fiscalyear,
                        'Select fiscal year', 11);
                    createSelectPicker('gender', statusOptions.gender, 'Select gender', 6);
                    createSelectPicker('card', statusOptions.waitingStatus, 'Select  status', 9);
                    // Refresh pickers to ensure proper rendering
                    $('.selectpicker').selectpicker('refresh');
                }
            });
        }

        $('#waitingTable tbody').on('click', 'tr', function() {
            $('#waitingTable tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gbl2Index = $(this).index();
        });

        function maintablesrefresh() {
            waitingTableRefresh();
            invoiceTableRefresh();
        }

        function waitingTableRefresh() {
            var tabletr = $('#waitingTable').DataTable();
            tabletr.search('');
            var oTable = $('#waitingTable').dataTable();
            oTable.fnDraw(false);
        }
        // --
        $('body').on('click', '.waitingInfoButton', function() {
            setEmptyLabelsIV();
            $('#ivNoLabel').show();
            $('#holdpaymentr').show();
            var recordId = $(this).data('id');
            let status = $(this).data('status');
            $('#ivID').val(recordId);
            showwaitinginformation(recordId)
        });

        function showwaitinginformation(recordId) {
            $('#ptInfoAccordionToggle').text('- Less');
            $('#splitrow').hide();
            $('#splitrowinfo').hide();
            $.ajax({
                type: "GET",
                url: `{{ url('payment-order') }}/invoice/ ${recordId}`,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                    $("#payrcollapseOne").collapse('show');
                    $("#invoiceInfoModalTitle").text("Waiting Invoice Information");
                },
                success: function(response) {
                    var recordData = response.payment_order;
                    let paymentOrder = response.payment_order;
                    var patient = recordData.patient;
                    var invoiceTo = recordData.invoice_to ? recordData.invoice_to : null;
                    var serviceList = recordData.items
                    // const isRestrictedStatus = [
                    //             {{ config('dn_constants.draft_payment_order_status') }},
                    //             {{ config('dn_constants.void_payment_order_status') }}
                    //         ].includes(recordData.status);
                    //         if (isRestrictedStatus) {
                    //             toastrMessage('error', 'This information may be void or drafted', 'Error');
                    //             $('#invoiceInfoModal').modal('hide');
                    //             waitingTableRefresh();
                    //         } else {
                    //             $('#invoiceInfoModal').modal('show');
                    //         }
                    $('#invoiceInfoModal').modal('show');
                    $('#poID').val(recordData.id);
                    // --
                    $('#iv_invoice_no_label-top').html(`<b>${recordData.waiting_no}</b>`);
                    $('#iv_invoice_no_label').text('N/A');
                    $('#iv_invoice_status_label').html(
                        `<b>${setColoredStatus(recordData.status, waiting_payment_order_status[recordData.status])}</b>`
                    );
                    $('#iv_invoice_type_label').text(invoice_type[recordData.invoice_type]);
                    $('#iv_reference_label').text(recordData.order_id ? recordData.order_id : 'N/A');
                    $('#iv_waiting_date_label').text(recordData.waiting_date);
                    $('#iv_invoice_date_label').text(recordData.invoice_date ? recordData.invoice_date :
                        'N/A');
                    $('#iv_pos_label').text(recordData.station ?
                        `${recordData.station.Name} (${recordData.station.type})` : 'N/A');
                    $('#iv_payment_type_label').html(`<b>${(payment_type[paymentOrder.invoice_type])}</b>`);
                    $('#iv_receipt_type_label').text(recordData.receipt_type ? receipt_type[recordData
                        .receipt_type] : 'N/A');
                    $('#iv_mrc_no_label').text(recordData.mrc_no ? recordData.mrc_no : 'N/A');
                    $('#infoholdthispayment').data('info-payment-id', recordData.hold_this_payment)
                        .prop('checked', recordData.hold_this_payment);
                    if (recordData.fs_no) {
                        $('#iv_fs_no_label').text(recordData.fs_no);
                    } else if (recordData.doc_no) {
                        $('#iv_fs_no_label').text(recordData.doc_no);
                    } else {
                        $('#iv_fs_no_label').text('N/A');
                    }
                    $('#iv_receipt_no_label').text(recordData.receipt_no ? recordData.receipt_no :
                        'N/A');
                    $('#iv_remark_label').text(recordData.remark ? recordData.remark : 'N/A');
                    // payment order info
                    $('#iv_waiting_no_label').text(recordData ? recordData.waiting_no : 'N/A');
                    $('#iv_order_date_label').text(recordData ? recordData.order_date : 'N/A');
                    $('#iv_order_status_label').html(recordData ?
                        `<b>${setColoredStatus(recordData.status, waiting_payment_order_status[recordData.status])}</b>` :
                        'N/A');
                    $('#iv_po_remark_label').text(recordData ? recordData.remark : 'N/A');
                    // patient info
                    let l_name = patient.last_name ? patient.last_name : '';
                    let patient_fullname = patient.first_name + ' ' + patient.middle_name + ' ' +
                        l_name;
                    $('#iv_patient_id_label').text(patient.patient_id);
                    $('#iv_patient_name_label').text(patient_fullname);
                    $('#iv_gender_label').text(gender[patient.gender]);
                    $('#iv_phone_no_label').text(patient.phone_no1);
                    // customer info
                    $('#iv_customer_code_label').text(invoiceTo ? invoiceTo.Code : 'N/A');
                    $('#iv_customer_name_label').text(invoiceTo ? invoiceTo.Name : 'N/A');
                    $('#iv_tin_no_label').text(invoiceTo ? invoiceTo.TinNumber : 'N/A');

                    // Destroy existing DataTable instance if initialized
                    if ($.fn.DataTable.isDataTable('#ivItemsTableLabel')) {
                        $('#ivItemsTableLabel').DataTable().destroy();
                    }

                    // Populate services table
                    const tbody = $('#ivItemsTableLabel tbody');
                    tbody.empty();
                    $.each(recordData.items, function(index, item) {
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
                    $('#ivItemsTableLabel').DataTable({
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
                    $('#iv-sub-total-label').text(parseFloat(recordData.sub_total).toFixed(2));
                    // $('#iv-tax-label').text(parseFloat(recordData.tax).toFixed(2));
                    // $('#iv-grand-total-label').text(parseFloat(recordData.grand_total).toFixed(2));
                    $('#grandTotalLabelBox').hide();
                    if (recordData.grand_total) {
                        $('#grandTotalLabelBox').show();
                        $('#iv-grand-total-label').text(parseFloat(recordData.grand_total).toFixed(2));
                    }
                    $('#taxLabelBox').hide();
                    if (recordData.have_invoice > 0) {
                        $('#taxLabelBox').show();
                        $('#iv-tax-label').text(parseFloat(recordData.tax).toFixed(2));
                    }
                    $('#discountLabelBox').hide();
                    if (recordData.total_discount) {
                        $('#discountLabelBox').show();
                        $('#iv-total-discount-label').text(parseFloat(recordData.total_discount)
                            .toFixed(2));
                    }
                    $('#withholdLabelBox').hide();
                    if (recordData.withhold) {
                        $('#withholdLabelBox').show();
                        $('#iv-withhold-label').text(parseFloat(recordData.withhold).toFixed(2));
                    }
                    $('#vatLabelBox').hide();
                    if (recordData.vat) {
                        $('#vatLabelBox').show();
                        $('#ivVatLabel').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                        $('#iv-vat-label').text(parseFloat(recordData.vat).toFixed(2));
                    }
                    if (recordData.vat > 0 || recordData.withhold > 0) {
                        $('#netPayLabelBox').show();
                    } else {
                        $('#netPayLabelBox').hide();
                    }
                    $('#iv-net-pay-label').text(parseFloat(recordData.net_pay).toFixed(2));
                    $('#iv-service-count-label').text(recordData.no_of_services);
                    // ---
                    showWaitingActionButtons(recordData.status, recordData.invoice_type);
                    // --
                    setminilog(response.actions, '#iv_minilog');
                    if (paymentOrder.invoice_type == {{ config('dn_constants.cash_credit_payment_type') }}) {
                        $('#splitrowinfo').slideToggle('fast');
                        $('#creditdata').html(`<b>${parseFloat(paymentOrder.credit_amount).toFixed(2)} %</b>`);
                        $('#cashdata').html(`<b>${parseFloat(paymentOrder.cash_amount).toFixed(2)} %</b>`);
                        calaculateCreditAmountLabel(parseFloat(paymentOrder.sub_total).toFixed(2), parseFloat(
                                paymentOrder.credit_amount).toFixed(2), parseFloat(paymentOrder.cash_amount)
                            .toFixed(2));
                        // $('#waitingEditButton').hide();
                        // $('#waitingBackToPOButton').show();
                        // $('#invoiceChangeToInvoiceButton').show();
                    } else {
                        $('#splitrowinfo').slideUp('fast');
                    }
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
        // record save
        function waitingSave() {
            const lastRow = $('#services-table tbody tr:last');
            // If this is not the first row, validate the last row
            if ((lastRow.length == 0) || (lastRow.length > 0 && !validateRow(lastRow))) {
                toastrMessage('error', 'Please add service or completely fill it before saving', 'Error');
                return;
            }
            // error labels
            $('.iv-error-label').text('');
            let form = $("#invoiceForm")[0];
            var formData = new FormData(form);
            $.ajax({
                type: "POST",
                url: "{{ url('save-payment-order') }}/waiting",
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
                        if (errors.patient) {
                            $('#patient-error').html(errors.patient[0]);
                        }
                        if (errors.service) {
                            $('#service-error').html(errors.service[0]);
                        }
                        if (errors.qty) {
                            $('#qty-error').html(errors.qty[0]);
                        }
                        if (errors.discount) {
                            $('#discount-error').html(errors.discount[0]);
                        }
                    }
                },
                success: function(response) {
                    if (response.success) {
                        //toastrMessage('success', 'Waiting invoice is successfully saved', 'Save!');
                        // waitingTableRefresh();
                        $("#invoiceFormModal").modal('hide');
                        showwaitinginformation(response.payment_order.id);
                    }
                    if (response.notedit) {
                        toastrMessage('error', response.message, 'Error');
                        return;
                    } else {
                        toastrMessage('error', response, 'Whoops');
                    }
                }
            });
        }
        $('#waitingEditButton').click(function() {
            var id = $('#poID').val();
            setvaluestoemptyIV();
            $("#fs_no").prop("readonly", true);
            $("#receipt_no").prop("readonly", true);
            $("#doc_no").prop("readonly", true);
            $.ajax({
                type: "GET",
                url: `{{ url('payment-order') }}/invoice/ ${id}`,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                    $('#invoiceInfoModal').modal('hide');
                    $('#invoiceFormModal').modal('show');
                    $('#savebutton').hide();
                    $('#waitingsavebutton').show();
                    $("#invoiceFormModalTitle").text("Edit Waiting Invoice");
                    $("#waitingsavedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                    $("#waitingsavedicon").removeClass("fa-duotone fa-pen");
                    $("#waitingsavedicon").addClass("fa-duotone fa-pen");
                    $("#waitingsavebutton").find('span').text("Wait");
                },
                success: function(response) {
                    let paymentOrder = response.payment_order;
                    let patient = paymentOrder.patient;
                    let invoiceTo = paymentOrder.invoice_to;
                    // ---
                    $('#iv_invoice_no').html(`<b>${paymentOrder.waiting_no}</b>`);
                    $('#iv_invoice_status').html(
                        `<b>${setColoredStatus(paymentOrder.status, waiting_payment_order_status[paymentOrder.status])}</b>`
                    );
                    // --
                    $('#paymentOrderID').val(paymentOrder.id);
                    $('#pocardid').val(paymentOrder.card_id);
                    // --
                    updateSelect2('#invoice_type',
                        {{ config('dn_constants.payment_order_invoice_reference') }}, true);
                    toggleByInvoiceType();
                    updateSelect2('#payment_order', paymentOrder.id, true);
                    toggleByPaymentOrder();
                    // ---
                    $('#patient').html(
                        `<option value="" selected hidden></option><option value="${patient.id}"
                        patient_id = "${ patient.patient_id }"
                        patient_name = "${ patient.first_name + ' ' + patient.middle_name + ' ' + patient.last_name }"
                        gender = "${ patient.gender }"
                        phone_no = "${ patient.phone_no1 } ${ patient.phone_no2 }">
                        ${patient.patient_id} - ${patient.first_name} ${patient.middle_name} - ${patient.phone_no1}
                        </option>`
                    );
                    $('#patient').select2('destroy').val(patient.id).select2();
                    toggleByPatient();
                    // --
                    $('#invoice_to').select2('destroy').val(invoiceTo ? invoiceTo.id : null).select2();
                    toggleByInvoiceTo();
                    // --
                    $('#pos').select2('destroy').val(paymentOrder.pos_id).select2();
                    $('#holdthispayment').data('payment-id', paymentOrder.hold_this_payment).prop(
                        'checked', paymentOrder.hold_this_payment);
                    // $('#waitingChangeToInvoiceButton').show();
                    $('#waitingChangeToInvoiceButton').toggle(!paymentOrder.hold_this_payment);
                    toggleByPOS();
                    if (paymentOrder.process_type) {
                        const $invoiceTo = $('#invoice_to');
                        $('#process_type').val(paymentOrder.process_type);
                        $('#have_invoice').val(paymentOrder.have_invoice);

                        if (paymentOrder.process_type == 1) {
                            $('#directcustomCheck1').prop('checked', true);
                            $invoiceTo.off('select2:opening');
                        } else {
                            $('#directcustomCheck1').prop('checked', false);
                            $invoiceTo.select2('destroy').val(null).select2({
                                minimumResultsForSearch: -1
                            }).on('select2:opening', function(e) {
                                e.preventDefault();
                            });
                        }
                        toggleByProcType();
                    }
                    $('#receipt_type').select2('destroy').val(paymentOrder.receipt_type).select2();
                    toggleByReceiptType();
                    if (paymentOrder.receipt_type ==
                        {{ config('dn_constants.fiscal_receipt_type') }}) {
                        let mrcItem = paymentOrder.mrc_no;
                        fetchMRCs(paymentOrder.pos_id, mrcItem, setSelected);
                    }
                    $('#fs_no').val(paymentOrder.fs_no ? paymentOrder.fs_no : '');
                    $('#doc_no').val(paymentOrder.doc_no ? paymentOrder.doc_no : '');
                    $('#receipt_no').val(paymentOrder.receipt_no ? paymentOrder.receipt_no : '');
                    if (paymentOrder.payment_type) {
                        $('#payment_type').select2('destroy').val(paymentOrder.payment_type).select2();
                    }
                    // $('#invoice_date').val(paymentOrder.invoice_date ? paymentOrder.invoice_date : '');
                    flatpickr('#invoice_date', { // Initialize flatpickr with the desired configuration
                        dateFormat: 'Y-m-d',
                        defaultDate: paymentOrder.invoice_date ? paymentOrder.invoice_date : '',
                        maxDate: 'today',
                        clickOpens: true,
                        allowInput: false
                    });
                    $('#remark').val(paymentOrder.invoice_remark);
                    // ---
                    // Populate services table
                    let savedServices = paymentOrder.items;
                    populateServicesTable(savedServices);
                    // ---
                    $('#sub-total').val(paymentOrder.sub_total);
                    $('#tax').val(paymentOrder.tax);
                    $('#grand-total').val(paymentOrder.grand_total);
                    $('#discountBox').hide();
                    if (paymentOrder.total_discount) {
                        $('#discountBox').show();
                        $('#total-discount').val(parseFloat(paymentOrder.total_discount).toFixed(2));
                        $('#total-discount-label').text(parseFloat(paymentOrder.total_discount).toFixed(
                            2));
                    }
                    $('#withholdBox').hide();
                    $('#vatBox').hide();
                    if (paymentOrder.withhold) {
                        $('#withholdBox').show();
                        $('#withhold').val(paymentOrder.withhold);
                    }
                    if (paymentOrder.vat) {
                        $('#vatBox').show();
                        $('#vatRate').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                        $('#vat').val(paymentOrder.vat);
                    }
                    $('#net-pay').val(paymentOrder.net_pay);
                    $('#service-count').val(paymentOrder.no_of_services);
                }
            });
        });

        function updateSelect2(selector, value, disableOtherOptions = false) {
            $(selector).select2('destroy').val(value).select2();
            if (disableOtherOptions) {
                $(`${selector} option[value!="${value}"]`).prop('disabled', true);
            }
        }
        // Optimized populateServicesTable function
        function populateServicesTable(items) {
            const tbody = $('#services-table tbody');
            tbody.empty();
            if (items.length === 0) {
                addNewRow(); // Add one empty row if no services exist
                return;
            }
            $.each(items, function(index, item) {
                // Add new row
                addNewRow();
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
        // Function to populate a row with service data
        function populateRowWithServiceData(row, item, serviceDetails) {
            // Set category
            row.find('.category').val(serviceDetails.category_id).trigger('change');
            // After a small delay (to allow category change to process), set service
            setTimeout(() => {
                row.find('.service').val(item.item_id).trigger('change');
                // Set other fields
                row.find('.quantity').val(item.qty || 1);
                //row.find('.discount').val(item.discount || '');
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
                calculateSummary();
            }, 100);
        }

        function otherinvoicesList() {
            let others = 0;
            otherinvoiceTable = $('#OtherinvoiceTable').DataTable({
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
                dom: `<"row mt-75"
                            <"col-lg-12 col-xl-2"f>
                            <"col-lg-12 col-xl-10 pl-xl-75 pl-0 filters">
                            >t
                            <"d-flex justify-content-between mx-2 row mb-1"
                                <"col-sm-12 col-md-3"i>
                                <"col-sm-12 col-md-6">
                                <"col-sm-12 col-md-3"p>
                            >
                        `,

                ajax: {
                    url: `{{ url('list-invoices') }}/${others}`,
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocusInvoice('#OtherinvoiceTable');
                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'invoice_id',
                        name: 'invoice_id',
                        visible: true,
                    },
                    {
                        data: 'invoice_type',
                        name: 'invoice_type',
                    },
                    {
                        data: 'patient.patient_id',
                        name: 'patient.patient_id',
                        visible: false,
                    },
                    {
                        data: 'patient.first_name',
                        name: 'patient.first_name',
                    },
                    {
                        data: 'patient.phone_no1',
                        name: 'patient.phone_no1',
                    },
                    {
                        data: 'invoice_to.Name',
                        name: 'invoice_to.Name',
                    },
                    {
                        data: 'invoice_to.TinNumber',
                        name: 'invoice_to.TinNumber',
                    },
                    {
                        data: 'pos_id',
                        name: 'pos_id',
                    },
                    {
                        data: 'invoice_date',
                        name: 'invoice_date',
                    },
                    {
                        data: 'payment_type',
                        name: 'payment_type',
                    },
                    {
                        data: 'receipt_type',
                        name: 'receipt_type',
                        visible: false,
                    },
                    {
                        data: 'mrc_no',
                        name: 'mrc_no',
                        visible: false,
                    },
                    {
                        data: 'fs_no',
                        name: 'fs_no',
                        visible: false,
                    },
                    {
                        data: 'receipt_no',
                        name: 'receipt_no',
                        visible: false,
                    },
                    {
                        data: 'net_pay',
                        name: 'net_pay',
                        visible: true,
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
                        data: 'patient.middle_name',
                        name: 'patient.middle_name',
                    },
                    {
                        data: 'patient.last_name',
                        name: 'patient.last_name',
                    },
                    {
                        data: 'patient.phone_no2',
                        name: 'patient.phone_no2',
                    },
                ],
                columnDefs: [{
                        targets: 2,
                        render: function(data, type, row, meta) {
                            return row['invoice_type'] ==
                                {{ config('dn_constants.payment_order_invoice_reference') }} ? row[
                                    'payment_order']['order_id'] : 'Direct';
                        }
                    },
                    {
                        targets: 3,
                        render: function(data, type, row, meta) {
                            return row['patient']['patient_id'];
                        }
                    },
                    {
                        targets: 4,
                        render: function(data, type, row, meta) {
                            let l_name = row['patient']['last_name'] ? row['patient']['last_name'] : '';
                            return row['patient']['first_name'] + ' ' + row['patient']['middle_name'] +
                                ' ' + l_name;
                        }
                    },
                    {
                        targets: 5,
                        render: function(data, type, row, meta) {
                            let phone1 = row['patient']['phone_no1'] ? row['patient']['phone_no1'] : '';
                            let phone2 = row['patient']['phone_no2'] ? row['patient']['phone_no2'] : '';
                            return phone1 + ' ' + phone2;
                        }
                    },
                    {
                        targets: 6,
                        render: function(data, type, row, meta) {
                            return row['invoice_to'] ? row['invoice_to']['Name'] : 'N/A';
                        }
                    },
                    {
                        targets: 7,
                        render: function(data, type, row, meta) {
                            return row['invoice_to'] ? row['invoice_to']['TinNumber'] : 'N/A';
                        }
                    },
                    {
                        targets: 8,
                        render: function(data, type, row, meta) {
                            if (data == 0) {
                                return 'N/A';
                            } else {
                                const name = row.station.Name ?? '';
                                const typeText = row.station.type ?? '';
                                return name && typeText ? `${name} (${typeText})` :
                                    name || typeText || 'N/A';
                            }

                        }
                    },
                    {
                        targets: 10,
                        render: function(data, type, row, meta) {
                            return payment_type[data];
                        }
                    },
                    {
                        targets: 11,
                        render: function(data, type, row, meta) {
                            return data ? receipt_type[data] : 'N/A';
                        }
                    },
                    {
                        targets: 13,
                        render: function(data, type, row, meta) {
                            let dt = '';
                            if (row['receipt_type'] == {{ config('dn_constants.fiscal_receipt_type') }}) {
                                dt = row['fs_no'];
                            } else {
                                dt = row['doc_no'];
                            }
                            if ([{{ config('dn_constants.cancelled_invoice_status') }},
                                    {{ config('dn_constants.tested_invoice_status') }},
                                    {{ config('dn_constants.cancel_confirmed_invoice_status') }}
                                ].includes(row['status'])) {
                                return `<span class="text-danger">${dt}</span>`;
                            } else {
                                return dt;
                            }
                        }
                    },
                    {
                        targets: 14,
                        render: function(data, type, row, meta) {
                            if ([{{ config('dn_constants.cancelled_invoice_status') }},
                                    {{ config('dn_constants.tested_invoice_status') }},
                                    {{ config('dn_constants.cancel_confirmed_invoice_status') }}
                                ].includes(row['status'])) {
                                return `<span class="text-danger">${data}</span>`;
                            } else {
                                return data;
                            }
                        }
                    },
                    {
                        targets: 16,
                        render: function(data, type, row, meta) {
                            return `<b>${setColoredStatus(data, invoice_status[data])}</b>`;
                        }
                    },
                    {
                        targets: 17,
                        render: function(data, type, row, meta) {
                            var anchor = '<a class="invoiceInfoButton" href="javascript:void(0)" data-id=' +
                                data +
                                ' title="View Patient"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
                            return anchor;
                        }
                    },
                    {
                        targets: 18,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 19,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 20,
                        searchable: true,
                        visible: false
                    },

                ],

                initComplete: function() {
                    const statusOptions = {
                        fiscalyear: {
                            @foreach ($fiscalyears as $fiscalyear)
                                "{{ $fiscalyear->FiscalYear }}": "{{ $fiscalyear->Monthrange }}",
                            @endforeach
                        },
                        store: {
                            @foreach ($storeSrc as $store)
                                "{{ $store->StoreName }}": "{{ $store->StoreName }}",
                            @endforeach
                        },
                        invoiceStatus: {
                            @foreach (config('dn_options.invoice_status') as $key => $value)
                                "{{ $key }}": "{{ $value }}",
                            @endforeach
                        }
                    };
                    // Create container for filters
                    const filtersContainer = $('.otherinvoicefilters');
                    filtersContainer.css({
                        'display': 'flex',
                        'gap': '5px',
                        'align-items': 'center'
                    });
                    const createSingleSelectPicker = (name, options, placeholder, columnIndex) => {
                        const selectId = `select-${name}`;
                        const select = $(`
                                        <select id="${selectId}" class="selectpicker otherselect"
                                                data-live-search="true"
                                                title="${placeholder}"
                                                style="width: 250px">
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
                            noneSelectedText: placeholder
                        });
                        // Handle selection changes
                        select.on('changed.bs.select', function() {
                            // Update table filtering with single value
                            const value = $(this).val() || '';
                            otherinvoiceTable.column(columnIndex).search(value, true, false).draw();
                        });
                        return select;
                    };
                    // Function to create select picker with placeholder and fixed width
                    const createSelectPicker = (name, options, placeholder, columnIndex) => {
                        const selectId = `select-${name}`;
                        const select = $(`<select id="${selectId}" class="selectpicker otherselect" multiple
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
                            otherinvoiceTable.column(columnIndex).search(values.length ? values
                                .join('|') : '', true, false).draw();
                        });
                        return select;
                    };
                    // Create filters with placeholders and fixed width

                    createSingleSelectPicker('otherinvoicefiscalyear', statusOptions.fiscalyear,
                        'Select fiscal year', 11);
                    createSelectPicker('otherinvoicestation', statusOptions.store, 'Select station', 9);
                    createSelectPicker('otherinvoicesstatus', statusOptions.invoiceStatus, 'Select status', 16);
                    // Refresh pickers to ensure proper rendering
                    $('.otherselect').selectpicker('refresh');
                }
            });
        }
        // --
        function invoicesList() {
            let others = 1;
            invoiceTable = $('#invoiceTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                fixedHeader: true,
                searchHighlight: true,
                destroy: true,
                scrollY: 'calc(100vh - 525px)', // This automatically adjusts to screen height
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
                            <"d-flex justify-content-between mx-2 row mb-1"
                                <"col-sm-12 col-md-3"i>
                                <"col-sm-12 col-md-6">
                                <"col-sm-12 col-md-3"p>
                            >
                        `,
                ajax: {
                    url: `{{ url('list-invoices') }}/${others}`,
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocusInvoice('#invoiceTable');

                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'invoice_id',
                        name: 'invoice_id',
                        visible: true,
                    },
                    {
                        data: 'invoice_type',
                        name: 'invoice_type',
                    },
                    {
                        data: 'patient.patient_id',
                        name: 'patient.patient_id',
                        visible: false,
                    },
                    {
                        data: 'patient.first_name',
                        name: 'patient.first_name',
                    },
                    {
                        data: 'patient.phone_no1',
                        name: 'patient.phone_no1',
                    },
                    {
                        data: 'invoice_to.Name',
                        name: 'invoice_to.Name',
                        visible: false,
                    },
                    {
                        data: 'invoice_to.TinNumber',
                        name: 'invoice_to.TinNumber',
                        visible: false,
                    },
                    {
                        data: 'pos_id',
                        name: 'pos_id',
                    },
                    {
                        data: 'invoice_date',
                        name: 'invoice_date',
                    },
                    {
                        data: 'payment_type',
                        name: 'payment_type',
                    },
                    {
                        data: 'receipt_type',
                        name: 'receipt_type',
                    },
                    {
                        data: 'mrc_no',
                        name: 'mrc_no',
                    },
                    {
                        data: 'fs_no',
                        name: 'fs_no',
                    },
                    {
                        data: 'receipt_no',
                        name: 'receipt_no',
                    },
                    {
                        data: 'net_pay',
                        name: 'net_pay',
                        visible: true,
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
                        data: 'patient.middle_name',
                        name: 'patient.middle_name',
                    },
                    {
                        data: 'patient.last_name',
                        name: 'patient.last_name',
                    },
                    {
                        data: 'patient.phone_no2',
                        name: 'patient.phone_no2',
                    },

                ],
                columnDefs: [{
                        targets: 2,
                        render: function(data, type, row, meta) {
                            return row['invoice_type'] ==
                                {{ config('dn_constants.payment_order_invoice_reference') }} ? row[
                                    'payment_order']['order_id'] : 'Direct';
                        }
                    },
                    {
                        targets: 3,
                        render: function(data, type, row, meta) {
                            return row['patient']['patient_id'];
                        }
                    },
                    {
                        targets: 4,
                        render: function(data, type, row, meta) {
                            let l_name = row['patient']['last_name'] ? row['patient']['last_name'] : '';
                            return row['patient']['first_name'] + ' ' + row['patient']['middle_name'] +
                                ' ' + l_name;
                        }
                    },
                    {
                        targets: 5,
                        render: function(data, type, row, meta) {
                            let phone1 = row['patient']['phone_no1'] ? row['patient']['phone_no1'] : '';
                            let phone2 = row['patient']['phone_no2'] ? row['patient']['phone_no2'] : '';
                            return phone1 + ' ' + phone2;
                        }
                    },
                    {
                        targets: 6,
                        render: function(data, type, row, meta) {
                            return row['invoice_to'] ? row['invoice_to']['Name'] : 'N/A';
                        }
                    },
                    {
                        targets: 7,
                        render: function(data, type, row, meta) {
                            return row['invoice_to'] ? row['invoice_to']['TinNumber'] : 'N/A';
                        }
                    },
                    {
                        targets: 8,
                        render: function(data, type, row, meta) {
                            if (data == 0) {
                                return 'N/A';
                            } else {
                                const name = row.station.Name ?? '';
                                const typeText = row.station.type ?? '';
                                return name && typeText ? `${name}` :
                                    name || typeText || 'N/A';
                            }

                        }
                    },
                    {
                        targets: 10,
                        render: function(data, type, row, meta) {
                            return payment_type[data];
                        }
                    },
                    {
                        targets: 11,
                        render: function(data, type, row, meta) {
                            return data ? receipt_type[data] : 'N/A';
                        }
                    },
                    {
                        targets: 13,
                        render: function(data, type, row, meta) {
                            let dt = '';
                            if (row['receipt_type'] == {{ config('dn_constants.fiscal_receipt_type') }}) {
                                dt = row['fs_no'];
                            } else {
                                dt = row['doc_no'];
                            }
                            if ([{{ config('dn_constants.cancelled_invoice_status') }},
                                    {{ config('dn_constants.tested_invoice_status') }},
                                    {{ config('dn_constants.cancel_confirmed_invoice_status') }}
                                ].includes(row['status'])) {
                                return `<span class="text-danger">${dt}</span>`;
                            } else {
                                return dt;
                            }
                        }
                    },
                    {
                        targets: 14,
                        render: function(data, type, row, meta) {
                            if ([{{ config('dn_constants.cancelled_invoice_status') }},
                                    {{ config('dn_constants.tested_invoice_status') }},
                                    {{ config('dn_constants.cancel_confirmed_invoice_status') }}
                                ].includes(row['status'])) {
                                return `<span class="text-danger">${data}</span>`;
                            } else {
                                return data;
                            }
                        }
                    },
                    {
                        targets: 16,
                        render: function(data, type, row, meta) {
                            return `<b>${setColoredStatus(data, invoice_status[data])}</b>`;
                        }
                    },
                    {
                        targets: 17,
                        render: function(data, type, row, meta) {
                            var anchor = '<a class="invoiceInfoButton" href="javascript:void(0)" data-id=' +
                                data +
                                ' title="View Patient"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
                            return anchor;
                        }
                    },
                    {
                        targets: 18,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 19,
                        searchable: true,
                        visible: false
                    },
                    {
                        targets: 20,
                        searchable: true,
                        visible: false
                    },

                ],

                initComplete: function() {
                    const statusOptions = {
                        fiscalyear: {
                            @foreach ($fiscalyears as $fiscalyear)
                                "{{ $fiscalyear->FiscalYear }}": "{{ $fiscalyear->Monthrange }}",
                            @endforeach
                        },
                        store: {
                            @foreach ($storeSrc as $store)
                                "{{ $store->StoreName }}": "{{ $store->StoreName }}",
                            @endforeach
                        },
                        invoiceStatus: {
                            @foreach (config('dn_options.invoice_status') as $key => $value)
                                "{{ $key }}": "{{ $value }}",
                            @endforeach
                        }
                    };
                    // Create container for filters
                    const filtersContainer = $('.invoicefilters');
                    filtersContainer.css({
                        'display': 'flex',
                        'gap': '5px',
                        'align-items': 'center'
                    });
                    // Function to create fiscal year select (single select)
                    const createSingleSelectPicker = (name, options, placeholder, columnIndex) => {
                        const selectId = `select-${name}`;
                        const select = $(`
                                        <select id="${selectId}" class="selectpicker invoiceselect"
                                                data-live-search="true"
                                                title="${placeholder}"
                                                style="width: 250px">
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
                            noneSelectedText: placeholder
                        });
                        // Handle selection changes
                        select.on('changed.bs.select', function() {
                            // Update table filtering with single value
                            const value = $(this).val() || '';
                            otherinvoiceTable.column(columnIndex).search(value, true, false).draw();
                        });
                        return select;
                    };

                    // Function to create multiple select pickers
                    const createMultiSelectPicker = (name, options, placeholder, columnIndex) => {
                        const select = $(`
            <select id="select-${name}" class="selectpicker invoiceselect" multiple
                    data-actions-box="true"
                    data-live-search="true"
                    data-selected-text-format="count > 2"
                    data-count-selected-text="{0} selected"
                    title="${placeholder}"
                    style="width: 250px">
            </select>
        `).appendTo(filtersContainer);
                        Object.entries(options).forEach(([key, value]) => {
                            select.append(`<option value="${key}">${value}</option>`);
                        });
                        select.selectpicker({
                            width: '250px',
                            style: 'btn-light',
                            noneSelectedText: placeholder
                        }).on('changed.bs.select', function() {
                            const values = $(this).val() || [];
                            invoiceTable.column(columnIndex).search(values.length ? values.join(
                                '|') : '', true, false).draw();
                        });
                        return select;
                    };
                    // Create filters
                    createSingleSelectPicker('invoicefiscalyear', statusOptions.fiscalyear,
                        'Select fiscal year', 11);
                    createMultiSelectPicker('invoicestation', statusOptions.store, 'Select station', 9);
                    createMultiSelectPicker('invoicesstatus', statusOptions.invoiceStatus, 'Select status', 16);
                    // Refresh pickers
                    $('.invoiceselect').selectpicker('refresh');
                }
            });
        }

        function setFocusWaiting(targetTable) {
            $($(targetTable + ' tbody > tr')[gbl2Index]).addClass('selected');
        }

        function setFocusInvoice(targetTable) {
            $($(targetTable + ' tbody > tr')[gblIndex]).addClass('selected');
        }
        $('#invoiceTable tbody').on('click', 'tr', function() {
            $('#invoiceTable tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
        });

        function invoiceTableRefresh() {
            // Refresh both DataTables instances
            ['#invoiceTable', '#otherinvoiceTable'].forEach(tableId => {
                let table = $(tableId).DataTable();
                table.search('').draw(false);
            });
        }

        function setEmptyLabelsIV() {
            $('.iv-text-label').text('N/A');
            $('.iv-html-label').html('');
        }
        // --
        $('body').on('click', '.invoiceInfoButton', function() {
            var recordId = $(this).data('id');
            $('#ivNoLabel').show();
            $('#holdpaymentr').hide();
            $('#splitrowinfo').hide();
            $('.fa-split').hide();
            showInvoiceInfo(recordId);
        });

        function showInvoiceInfo(recordId) {
            setEmptyLabelsIV();
            $('#ptInfoAccordionToggle').text('- Less');
            $.ajax({
                type: "GET",
                url: "{{ url('invoice') }}/" + recordId,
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
                    $("#invoiceInfoModalTitle").text("Invoice Information");
                    $('.card-content').addClass('show'); // Force show
                    $('#invoiceInfoModal').modal('show');
                },
                success: function(response) {
                    var recordData = response.invoice;
                    var paymentOrder = recordData.payment_order ? recordData.payment_order : null;
                    var patient = recordData.patient;
                    var invoiceTo = recordData.invoice_to ? recordData.invoice_to : null;
                    var serviceList = recordData.items;
                    // --
                    $('#iv_invoice_no_label-top').html(`<b>${recordData.invoice_id}</b>`);
                    $('#iv_invoice_status_label').html(
                        `<b>${setColoredStatus(recordData.status, invoice_status[recordData.status])}</b>`
                    );
                    // --
                    $('#ivID').val(recordData.id);
                    // --
                    // invoice info
                    $('#iv_invoice_type_label').text(invoice_type[recordData.invoice_type]);
                    $('#ivNoLabel').show();
                    $('#iv_invoice_no_label').text(recordData.invoice_id);
                    $('#iv_reference_label').text(paymentOrder ? paymentOrder.order_id : 'N/A');
                    $('#iv_waiting_date_label').text(paymentOrder ? paymentOrder.waiting_date : 'N/A');
                    $('#iv_invoice_date_label').text(recordData.invoice_date);
                    $('#iv_pos_label').text(recordData.station ?
                        `${recordData.station.Name} (${recordData.station.type})` : 'N/A');
                    $('#iv_payment_type_label').text(payment_type[recordData.payment_type]);
                    $('#iv_receipt_type_label').text(receipt_type[recordData.receipt_type]);
                    if (recordData.receipt_type == {{ config('dn_constants.fiscal_receipt_type') }}) {
                        $('#iv_mrc_no_label').text(recordData.mrc_no ? recordData.mrc_no : 'N/A');
                        $('#iv_receipt_no_label').text(recordData.receipt_no ? recordData.receipt_no : 'N/A');
                        $('#iv_fs_no_label').text(recordData.fs_no ? recordData.fs_no : 'N/A');
                    } else if (recordData.receipt_type == {{ config('dn_constants.manual_receipt_type') }}) {
                        $('#iv_fs_no_label').text(recordData.doc_no ? recordData.doc_no : 'N/A');
                    }
                    $('#iv_remark_label').text(recordData.remark);
                    // payment order info
                    $('#iv_waiting_no_label').text(paymentOrder ? paymentOrder.waiting_no : 'N/A');
                    $('#iv_order_date_label').text(paymentOrder ? paymentOrder.order_date : 'N/A');
                    $('#iv_order_status_label').html(paymentOrder ?
                        `<b>${setColoredStatus(paymentOrder.status, payment_order_status[paymentOrder.status])}</b>` :
                        'N/A');
                    $('#iv_po_remark_label').text(paymentOrder ? paymentOrder.remark : 'N/A');
                    // patient info
                    let l_name = patient.last_name ? patient.last_name : '';
                    let patient_fullname = patient.first_name + ' ' + patient.middle_name + ' ' +
                        l_name;
                    $('#iv_patient_id_label').text(patient.patient_id);
                    $('#iv_patient_name_label').text(patient_fullname);
                    $('#iv_gender_label').text(gender[patient.gender]);
                    $('#iv_phone_no_label').text(patient.phone_no1);
                    // customer info
                    $('#iv_customer_code_label').text(invoiceTo ? invoiceTo.Code : 'N/A');
                    $('#iv_customer_name_label').text(invoiceTo ? invoiceTo.Name : 'N/A');
                    $('#iv_tin_no_label').text(invoiceTo ? invoiceTo.TinNumber : 'N/A');

                    // Destroy existing DataTable instance if initialized
                    if ($.fn.DataTable.isDataTable('#ivItemsTableLabel')) {
                        $('#ivItemsTableLabel').DataTable().destroy();
                    }
                    // Populate services table
                    const tbody = $('#ivItemsTableLabel tbody');
                    tbody.empty();
                    $.each(recordData.items, function(index, item) {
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
                    $('#ivItemsTableLabel').DataTable({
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
                    $('#iv-sub-total-label').text(parseFloat(recordData.sub_total).toFixed(2));
                    // $('#iv-tax-label').text(parseFloat(recordData.tax).toFixed(2));
                    // $('#iv-grand-total-label').text(parseFloat(recordData.grand_total).toFixed(2));
                    $('#grandTotalLabelBox').hide();
                    if (recordData.grand_total) {
                        $('#iv-grand-total-label').text(parseFloat(recordData.grand_total).toFixed(2));
                    }
                    $('#taxLabelBox').hide();
                    $('#netPayLabelBox').hide();
                    if (recordData.have_invoice) {
                        $('#taxLabelBox').show();
                        $('#grandTotalLabelBox').show();
                        $('#iv-tax-label').text(parseFloat(recordData.tax).toFixed(2));
                    }
                    $('#discountLabelBox').hide();
                    if (recordData.total_discount) {
                        $('#discountLabelBox').show();
                        $('#iv-total-discount-label').text(parseFloat(recordData.total_discount).toFixed(2));
                    }
                    $('#withholdLabelBox').hide();
                    $('#vatLabelBox').hide();
                    if (recordData.withhold) {
                        $('#withholdLabelBox').show();
                        $('#netPayLabelBox').show();
                        $('#iv-withhold-label').text(parseFloat(recordData.withhold).toFixed(2));
                    }
                    if (recordData.vat) {
                        $('#vatLabelBox').show();
                        $('#netPayLabelBox').show();
                        $('#ivVatLabel').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                        $('#iv-vat-label').text(parseFloat(recordData.vat).toFixed(2));
                    }
                    $('#iv-net-pay-label').text(parseFloat(recordData.net_pay).toFixed(2));
                    $('#iv-service-count-label').text(recordData.no_of_services);
                    if (!recordData.fs_no && !recordData.doc_no && !recordData.receipt_no) {
                        $('#invoiceRefundButton').hide();
                    } else {
                        $('#invoiceRefundButton').show();
                    }
                    hanldecancelandtestalert(recordData.status);
                    // ---
                    showInvoiceActionButtons(recordData.status, response.has_void_cards, response
                        .isLatestVoidCard, response.hasothercard);
                    // --
                    setminilog(response.actions, '#iv_minilog');
                }
            });
        }

        function hanldecancelandtestalert(status) {
            // Cache DOM elements
            const $alertDiv = $("#cancelledsaleslaertinfodiv");
            const $alertHeading = $("#alertheadinginfo");
            const $alertBody = $("#alertbodyinfo");
            // Define status groups
            const cancelledStatuses = [8, 9];
            const shouldShowAlert = cancelledStatuses.includes(status) || status === 10;
            // Toggle visibility based on status
            $alertDiv.toggle(shouldShowAlert);
            // Set content if visible
            if (shouldShowAlert) {
                if (cancelledStatuses.includes(status)) {
                    $alertHeading.html('Cancelled!');
                    $alertBody.html('The above invoice document number is cancelled!');
                } else {
                    $alertHeading.html('Test!');
                    $alertBody.html('The above inoiveice document number is test!');
                }
            }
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

        function updateCollapseText() {
            if ($('.card-content').hasClass('show')) {
                $('#ptInfoAccordionToggle').text('+ More');
            } else {
                $('#ptInfoAccordionToggle').text('- Less');
            }
        }
        // --
        function removeTextfieldValidation(elem) {
            let errorId = '#' + elem.id + '-error';
            $(errorId).html("");
        }
        // --
        // function showWaitingActionButtons(recStatus) {
        //     $('.ivActionButtons').hide();
        //     if (recStatus == {{ config('dn_constants.void_payment_order_status') }}) {
        //         $('#waitingVoidButton').hide();
        //         $('#waitingUndoVoidButton').show();
        //     } else if (recStatus == {{ config('dn_constants.returned_from_waiting_payment_order_status') }}) {
        //         $('#waitingBackToPOButton').hide();
        //         $('#undoBackToPOButton').show();
        //     } else if (recStatus == {{ config('dn_constants.draft_payment_order_status') }}) {
        //         $('#waitingBackToPOButton').hide(); //
        //         $('#undoBackToPOButton').hide();
        //     } else if (recStatus == {{ config('dn_constants.waiting_payment_order_status') }}) {
        //         $('#waitingBackToPOButton').show();
        //         $('#waitingEditButton').show();
        //     } else {
        //         $('#waitingEditButton').show();
        //         $('#waitingPayButton').show();
        //     }
        // }

        function showWaitingActionButtons(recStatus, invoicetype) {
            console.log('Showing buttons for status:', recStatus, 'Invoice type:', invoicetype);
            // Hide all action buttons first
            $('.ivActionButtons').hide();
            // Special rule: cash/credit invoices under waiting status
            if (recStatus == {{ config('dn_constants.waiting_payment_order_status') }} && invoicetype ==
                {{ config('dn_constants.cash_credit_payment_type') }}) {
                ['#invoiceChangeToInvoiceButton', '#waitingBackToPOButton']
                .forEach(selector => $(selector).show());
                return; // stop here, no need to apply other rules
            }
            // General rules for each status
            const statusActions = {
                {{ config('dn_constants.void_payment_order_status') }}: ['#waitingUndoVoidButton'],
                {{ config('dn_constants.returned_from_waiting_payment_order_status') }}: ['#undoBackToPOButton'],
                {{ config('dn_constants.draft_payment_order_status') }}: [], // no buttons
                {{ config('dn_constants.waiting_payment_order_status') }}: [
                    '#waitingBackToPOButton',
                    '#waitingEditButton',
                ]
            };
            // Default actions (fallback)
            const defaultActions = ['#waitingEditButton', '#waitingPayButton'];
            // Pick actions for the given status or fallback
            const actionsToShow = statusActions[recStatus] || defaultActions;
            // Show the relevant buttons
            actionsToShow.forEach(selector => $(selector).show());
        }
        // --
        function showInvoiceActionButtons(recStatus, hasvoid, haslatestVoidCard, hasothercard) {
            $('.ivActionButtons').hide();
            $('#invoiceEditButton').show();
            $('#invoiceVoidButton').show();
            $('#invoiceRefundButton').show();
            if (recStatus == {{ config('dn_constants.draft_invoice_status') }}) {
                $('#invoiceChangeToPendingButton').show();
            } else if (recStatus == {{ config('dn_constants.pending_invoice_status') }}) {
                $('#invoiceBackToDraftButton').show();
                $('#invoiceVerifyButton').show();
            } else if (recStatus == {{ config('dn_constants.verified_invoice_status') }}) {
                $('#invoiceBackToPendingButton').show();
                $('#invoiceConfirmButton').show();
            } else if (recStatus == {{ config('dn_constants.confirmed_invoice_status') }}) {
                $('#invoiceBackToVerifiedButton').show();
                $('#invoiceEditButton').hide();
            } else if (recStatus == {{ config('dn_constants.void_invoice_status') }}) {
                if (hasvoid == true && haslatestVoidCard == true) {
                    if (hasothercard == true) {
                        $('#invoiceUndoVoidButton').hide();
                    } else {
                        $('#invoiceUndoVoidButton').show();
                    }
                } else {
                    $('#invoiceUndoVoidButton').hide();
                }
                $('#invoiceVoidButton').hide();
                $('#invoiceRefundButton').hide();
                $('#invoiceEditButton').hide();
            } else if (recStatus == {{ config('dn_constants.refunded_invoice_status') }}) {
                if (hasvoid == true && haslatestVoidCard == true) {
                    if (hasothercard == true) {
                        $('#invoiceUndoRefundButton').hide();
                    } else {
                        $('#invoiceUndoRefundButton').show();
                    }
                } else {
                    $('#invoiceUndoRefundButton').hide();
                }
                $('#invoiceRefundButton').hide();
                $('#invoiceVoidButton').hide();
                $('#invoiceEditButton').hide();
            }
        }
        $('#waitingBackToPOButton').click(async function() {
            if (await showConfirmationModal("Back to Payment Order", true)) {
                let recID = $('#poID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "put",
                    url: `{{ url('back-to-draft-payment-order') }}/invoice/  ${recID} ?&reason=  ${reason}`,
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
                            // toastrMessage('success', 'Waiting Invoice is successfully Back to PO',
                            // 'Back to PO!');
                            // waitingTableRefresh();
                            $("#invoiceInfoModal").modal('hide');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#waitingPayButton').click(async function() {
            if (await showPayConfirmationModal("Change to Paid Invoice")) {
                let recID = $('#poID').val();
                let fsdoc_no = $('#conf_fsdoc_no').val();
                let receipt_no = $('#conf_receipt_no').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('change-to-paid-invoice') }}/" + recID + "?&fsdoc_no=" + fsdoc_no +
                        "&receipt_no=" + receipt_no,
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
                            // toastrMessage('success', 'Invoice is successfully changed to paid',              'Paid!');
                            // waitingTableRefresh();
                            // invoiceTableRefresh();
                            $("#invoiceInfoModal").modal('hide');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceChangeToInvoiceButton').click(async function() {
            if (await showAlertConfirmationModal('', '', 'Change To Invoice')) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: `{{ url('send-split-invoice') }}/${recID}`,
                    processData: false, // Prevent jQuery from processing the data
                    contentType: false, // Prevent jQuery from setting the content-type
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocusInvoice('#invoiceTable');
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
                            toastrMessage('success', 'Invoice is successfully sent to invoice',
                                'Success!');
                            $("#invoiceInfoModal").modal('hide');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceBackToDraftButton').click(async function() {
            if (await showConfirmationModal("Back To Draft Invoice", true)) {
                let recID = $('#ivID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('back-to-draft-invoice') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Invoice is successfully Back to Draft',                            'Back to Draft!');
                            // invoiceTableRefresh();
                            // // $("#invoiceInfoModal").modal('hide');
                            // showInvoiceInfo(recID);
                            showInvoiceActionButtons(1);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(1, 'Draft')}</b>`);
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#undoBackToPOButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Undo Back To Payment order")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: `PUT`,
                    url: `{{ url('undo-back-to-po') }}/ ${recID}`,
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
                            //toastrMessage('success', 'Invoice is successfully changed to pending',  'Pending!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showWaitingActionButtons(
                                {{ config('dn_constants.waiting_payment_order_status') }});
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus({{ config('dn_constants.waiting_payment_order_status') }}, waiting_payment_order_status[{{ config('dn_constants.waiting_payment_order_status') }}])}</b>`
                            );
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceChangeToPendingButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Change to Pending")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('change-to-pending-invoice') }}/" + recID,
                    processData: false,
                    contentType: false,
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => unblockUI(cardSection),
                    error: function(xhr, status, error) {
                        // Handle HTTP errors (404, 500, etc.)
                        if (xhr.status === 422) {
                            // Validation errors
                            var response = xhr.responseJSON;
                            if (response && response.errors) {
                                var errorMessage = response.errors.join('<br>');
                                toastrMessage('error', errorMessage, 'Validation Error');
                            } else {
                                toastrMessage('error', 'Validation failed', 'Error');
                            }
                        } else if (xhr.status === 404) {
                            toastrMessage('error', 'Invoice not found', 'Error');
                        } else {
                            toastrMessage('error', 'An unexpected error occurred', 'Error');
                        }
                    },
                    success: function(response) {
                        if (response.success) {
                            showInvoiceActionButtons(2);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(2, 'Pending')}</b>`);
                            setminilog(response.actions, '#iv_minilog');
                            toastrMessage('success', response.status, 'Success');
                        } else {
                            // Handle other types of failures
                            if (response.errors) {
                                var errorMessage = Array.isArray(response.errors) ?
                                    response.errors.join('<br>') : response.errors;
                                toastrMessage('error', errorMessage, 'Validation Error');
                            } else if (response.message) {
                                toastrMessage('error', response.message, 'Error');
                            } else {
                                toastrMessage('error', 'Operation failed', 'Error');
                            }
                        }
                    }
                });
            }
        });
        $('#invoiceBackToPendingButton').click(async function() {
            if (await showConfirmationModal("Back to Pending Invoice", true)) {
                let recID = $('#ivID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('back-to-pending-invoice') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Invoice is successfully Back to Pending',       'Back to Pending!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(2);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(2, 'Pending')}</b>`);
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });
        $('#invoiceVerifyButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Verify Invoice")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('verify-invoice') }}/" + recID,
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
                            //toastrMessage('success', 'Invoice is successfully Verified', 'Verify!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(3);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(3, 'Verified')}</b>`);
                            setminilog(response.actions, '#iv_minilog');

                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceBackToVerifiedButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Back to Verified", true)) {
                let recID = $('#ivID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('back-to-verified-invoice') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Invoice is successfully Back to Verified',                                'Back to Verified!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(3);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(3, 'Verified')}</b>`);
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceConfirmButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Confirm Invoice")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('confirm-invoice') }}/" + recID,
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
                            //toastrMessage('success', 'Invoice is successfully confirmed',                                'Confirm!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(4);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(4, 'Confirmed')}</b>`);
                            setminilog(response.actions, '#iv_minilog');

                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceRefundButton').click(async function() {
            if (await showConfirmationModal("Refund Invoice", true)) {
                let recID = $('#ivID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('refund-invoice') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Invoice is successfully refunded','Refund!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(response.temp_status);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(response.temp_status, invoice_status[response.temp_status])}</b>`
                            );
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });


        $('#invoiceUndoRefundButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Undo Refund")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('undorefund-invoice') }}/" + recID,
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
                            //toastrMessage('success', 'Invoice is successfully undo refund', 'Undo Refund!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            // showInvoiceActionButtons(response.temp_status);
                            showInvoiceInfo(recID); // Refresh the invoice info
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(response.temp_status, invoice_status[response.temp_status])}</b>`
                            );
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceVoidButton').click(async function() {
            if (await showConfirmationModal("Void Invoice", true)) {
                let recID = $('#ivID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "delete",
                    url: "{{ url('void-invoice') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Invoice is successfully void', 'Void!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(response.temp_status);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(response.temp_status, invoice_status[response.temp_status])}</b>`
                            );
                            setminilog(response.actions, '#iv_minilog');
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#invoiceUndoVoidButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Undo Void")) {
                let recID = $('#ivID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('undovoid-invoice') }}/" + recID,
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
                            //toastrMessage('success', 'Invoice is successfully undo void', 'Undo Void!');
                            //invoiceTableRefresh();
                            // $("#invoiceInfoModal").modal('hide');
                            //showInvoiceInfo(recID);
                            showInvoiceActionButtons(response.temp_status);
                            $('#iv_invoice_status_label').html(
                                `<b>${setColoredStatus(response.temp_status, invoice_status[response.temp_status])}</b>`
                            );
                            setminilog(response.actions, '#iv_minilog');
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

        // --- confirmation modal
        // Function to show the confirmation modal and return a Promise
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

        function showPayConfirmationModal(title) {
            return new Promise((resolve) => {
                $('#confirmPayButton').text(`${title}`);
                $('#conf_fsdoc_no').val("");
                $('#conf_fsdoc_no-error').text("");
                $('#conf_receipt_no').val("");
                $('#conf_receipt_no-error').text("");
                $('#conf-error').text("");
                // Show the modal
                $('#payConfirmationModal').modal('show');
                // Handle Confirm button click
                $('#confirmPayButton').off('click').on('click', function() {
                    if ($('#conf_fsdoc_no').val() == "" && $('#conf_receipt_no').val() == "") {
                        $('#conf-error').text("Please fill atleast one of these fields!");
                        return false;
                    }
                    $('#payConfirmationModal').modal('hide'); // Hide the modal
                    resolve(true); // Resolve with true
                });
                // Handle Cancel button click
                $('#cancelPayButton').off('click').on('click', function() {
                    $('#confirmationModal').modal('hide'); // Hide the modal
                    resolve(false); // Resolve with false
                });
            });
        }

        // Event delegation for dynamically added preview links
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
        // -------------------------------
        const priceTypes = ['Fixed'];
        const taxRate = 0; // 15%
        // const withholdRate = 2; // 2%
        // Add new row with validation
        $('#add-row-btn').on('click', function() {
            const lastRow = $('#services-table tbody tr:last');
            // If this is not the first row, validate the last row
            if (lastRow.length > 0 && !validateRow(lastRow)) {
                showToast('Please complete the current service row before adding a new one');
                return;
            }
            addNewRow();
            renumberRows();
            calculateSummary();
        });
        // Initialize with one empty row
        addNewRow();
        calculateSummary();
        // Validate a row
        function validateRow(row) {
            let isValid = true;
            // Validate category
            const category = row.find('.category').val();
            const $selectCat = row.find('.category');
            const $select2Cat = $selectCat.next('.select2-container');
            if (!category) {
                $select2Cat.find('.select2-selection').addClass('is-invalid');
                toastr.clear();
                toastrMessage('error', 'Please fill highlighted field!', 'Error');
                isValid = false;
            } else {
                $select2Cat.find('.select2-selection').removeClass('is-invalid');
            }
            // Validate service
            const service = row.find('.service').val();
            const $selectSvc = row.find('.service');
            const $select2Svc = $selectSvc.next('.select2-container');
            if (!service) {
                $select2Svc.find('.select2-selection').addClass('is-invalid');
                toastrMessage('error', 'Please fill highlighted field!', 'Error');
                isValid = false;
            } else {
                $select2Svc.find('.select2-selection').removeClass('is-invalid');
            }
            return isValid;
        }
        // Show toast notification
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
        // Function to add a new row
        function addNewRow() {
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
            // categoryCell.append('<div class="invalid-feedback">Please select a category</div>');
            newRow.append(categoryCell);
            // Service dropdown with validation
            const serviceCell = $('<td>');
            const serviceSelect = $('<select name="service[]">')
                .addClass('form-control select2 service')
                .append('<option value="">Select Service</option>');
            serviceCell.append(serviceSelect);
            // serviceCell.append('<div class="invalid-feedback">Please select a service</div>');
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
            // dicsount-amount (calculated)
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
            // Focus on the category dropdown of the new row
            newRow.find('.category').focus();
            $('.select2').select2({
                placeholder: '- Select'
            });
        }

        function showPermissionAlert() {
            toastrMessage('error', 'You do not have permission to change prices. Please contact your administrator.',
                'Error');
        }
        // Helper functions
    function enablePriceEditing(element) {
        const isplit = $('#payment_type_for_po').val()||0;
        console.log('isplit=:', isplit);
        if (isplit =={{ config('dn_constants.cash_credit_payment_type') }}) {
            // Full form: prevent editing
            toastrMessage('info', 'Split invoice does not allow editing unit price.', 'Notice');
            return;
        }
        // Short form ("") or no attribute: allow editing
        element.readOnly = false;
        element.focus();
        element.style.backgroundColor = '#fff8dc'; // Highlight when editing
    }
        function disablePriceEditing(element) {
            element.readOnly = true;
            element.style.backgroundColor = '';
        }
        function calculateaftervat(ele) {
            var inputElement = $(ele).is('input') ? $(ele) : $(ele).closest('tr').find('.unit-price');
            var row = inputElement.closest('tr');
            inputElement.prop('readonly', true);
            // Generate a unique identifier for this instance
            var instanceId = 'vat_' + Math.random().toString(36).substr(2, 9);
            // Initialize the popover
            inputElement.popover({
                trigger: "manual",
                title: 'Unit Price With Vat',
                container: "body",
                sanitize: false,
                html: true,
                content: function() {
                    return '<div>' +
                        '<label for="vatInput' + instanceId + '">Enter Price</label>' +
                        '<input type="number" id="vatInput' + instanceId +
                        '" class="form-control" placeholder="Enter Price">' +
                        '<button class="btn btn-primary btn-sm mt-2 applyVatBtn" data-instance="' + instanceId +
                        '">Apply</button>' +
                        '<button class="btn btn-danger btn-sm mt-2 cancelVatBtn" data-instance="' + instanceId +
                        '">Cancel</button>' +
                        '</div>';
                }
            });
            // Toggle popover visibility on double-click
            inputElement.on('dblclick', function() {
                const $this = $(this);
                const popoverVisible = $this.next('.popover').is(':visible');
                if (popoverVisible) {
                    $this.popover('hide');
                } else {
                    $this.popover('show');
                    setTimeout(function() {
                        $('#vatInput' + instanceId).focus();
                    }, 100);
                }
            });

            // Handle the "Apply" button click inside the popover
            $(document).off('click', '.applyVatBtn').on('click', '.applyVatBtn', function() {
                const button = $(this);
                const instance = button.data('instance');
                const vatValue = $('#vatInput' + instance).val();
                handleApply(vatValue, inputElement, row);
            });

            // Handle the "Cancel" button click
            $(document).off('click', '.cancelVatBtn').on('click', '.cancelVatBtn', function() {
                const button = $(this);
                const instance = button.data('instance');
                inputElement.popover('hide');
                inputElement.prop('readonly', false);
            });

            $(document).off('keydown', '#vatInput' + instanceId).on('keydown', '#vatInput' + instanceId, function(e) {
                if (e.key === 'Enter') {
                    const vatValue = $(this).val();
                    handleApply(vatValue, inputElement, row);
                }
            });

            // Hide the popover when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest(inputElement).length && !$(e.target).closest('.popover').length) {
                    inputElement.popover('hide');
                    inputElement.prop('readonly', false);
                }
            });
        }

        function handleApply(vatValue, inputElement, row) {
            // Validate input to ensure it's a valid number
            if (!vatValue || isNaN(vatValue)) {
                toastrMessage('error', 'Please enter a valid number', 'Error!');
                return;
            }
            var qty = row.find('.quantity').val() || 0; // Assuming quantity field has class 'quantity'
            var aftervat = parseFloat(vatValue) / 1.15;
            aftervat = Number(aftervat.toFixed(2));
            var total = parseFloat(aftervat) * parseFloat(qty);
            total = Number(total.toFixed(2));
            inputElement.val(aftervat);
            row.find('.total').val(total); // Assuming total price field has class 'total-price'
            // Hide the popover after applying the value
            inputElement.popover('hide');
            inputElement.prop('readonly', false);
            // Assuming defprice is a select element with class 'defprice'
            row.find('.defprice').empty().append("<option value='Type'>Type</option>").select2();
            calculateSummary();
        }

        // Set up event handlers for a row
        function setupRowEventHandlers(row) {
            // // Category change handler
            // row.find('.category').on('change', function() {
            //     const categoryId = $(this).val();
            //     const serviceSelect = row.find('.service');

            //     // Clear and repopulate services
            //     serviceSelect.empty().append('<option value="">Select Service</option>');

            //     if (categoryId && services[categoryId]) {
            //         $.each(services[categoryId].services, function(index, service) {
            //             serviceSelect.append(
            //                 `<option value="${service.id}" data-code="${service.code}" data-price="${service.unit_price}">${service.code} - ${service.name}</option>`
            //             );
            //         });
            //     }

            //     // Clear dependent fields
            //     row.find('.code, .unit-price, .total').val('');

            //     // Remove validation classes when user makes a selection
            //     $(this).removeClass('is-invalid');
            // });

            // // Service change handler
            // row.find('.service').on('change', function() {
            //     const selectedOption = $(this).find('option:selected');
            //     const code = selectedOption.data('code');
            //     const price = selectedOption.data('price');

            //     if (code && price !== undefined) {
            //         row.find('.code').val(code);
            //         row.find('.unit-price').val(price);
            //         calculateTotal(row);
            //         calculateSummary();
            //     } else {
            //         row.find('.code, .unit-price, .total').val('');
            //         calculateSummary();
            //     }

            //     // Remove validation classes when user makes a selection
            //     $(this).removeClass('is-invalid');
            // });

            row.find('.category').on('change', function() {
                const categoryId = $(this).val();
                const serviceSelect = row.find('.service');

                // Get all currently selected service IDs from ALL rows except the current one
                const allSelectedServiceIds = $('table').find('.service').not(serviceSelect)
                    .map(function() {
                        return $(this).val();
                    }).get();

                // Clear and repopulate services
                serviceSelect.empty().append('<option value="">Select Service</option>');

                if (categoryId && services[categoryId]) {
                    $.each(services[categoryId].services, function(index, service) {
                        // Only add option if it's not selected in any other row
                        if (!allSelectedServiceIds.includes(service.id.toString())) {
                            serviceSelect.append(
                                `<option value="${service.id}" data-code="${service.code}" data-price="${service.unit_price}">${service.code} - ${service.name}</option>`
                            );
                        }
                    });
                }
                // Clear dependent fields
                row.find('.code, .unit-price, .total').val('');
                // Remove validation classes when user makes a selection
                $(this).removeClass('is-invalid');
            });
            // Service change handler remains the same
            row.find('.service').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const code = selectedOption.data('code');
                const price = selectedOption.data('price');
                if (code && price !== undefined) {
                    row.find('.code').val(code);
                    row.find('.unit-price').val(price);
                    calculateTotal(row);
                    calculateSummary();
                } else {
                    row.find('.code, .unit-price, .total').val('');
                    calculateSummary();
                }
                $(this).removeClass('is-invalid');
            });
            // Quantity, discount, unit price change handlers
            row.find('.quantity, .discount, .unit-price').on('input', function() {
                calculateTotal(row);
                calculateSummary();
            });
            // Delete button handler
            row.find('.delete-btn').on('click', function() {
                $(this).closest('tr').remove();
                renumberRows();
                calculateSummary();
            });
        }
        // Calculate row total
        function calculateTotal(row) {
            const quantity = parseFloat(row.find('.quantity').val()) || 0;
            const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;
            const discountAmount = (unitPrice * quantity) * (discount / 100);
            const total = (unitPrice * quantity) - discountAmount;
            row.find('.discount_amount').val(discountAmount.toFixed(2));
            row.find('.total').val(total.toFixed(2));
        }

        // Calculate all summary values
        function calculateSummary() {
            $('.taxableField').hide();
            let subTotal = 0;
            let discTotal = 0;
            const rows = $('#services-table tbody tr');
            // Calculate sub total
            rows.each(function() {
                const rowTotal = parseFloat($(this).find('.total').val()) || 0;
                subTotal += rowTotal;
                const rowDisc = parseFloat($(this).find('.discount_amount').val()) || 0;
                discTotal += rowDisc;
            });
            if (discTotal > 0) {
                $('#discountBox').show();
            } else {
                $('#discountBox').hide();
            }
            let tax = 0;
            let withholdVal = 0;
            let vatVal = 0;
            let grandTotal = 0;
            let grandTotalVal = subTotal;
            let istaxable = $('#process_type').val() == {{ config('dn_constants.with_process_type') }} ? true : false;
            let have_invoice = $('#have_invoice').val() == {{ config('dn_constants.has-invoice') }} ? true : false;

            if (have_invoice) {
                tax = subTotal * (taxRate / 100);
                $('#taxBox').show();
                $('#grandTotalBox').show();
                $('#receipt_type_box').show();
                $('#mrc_no_box').show();
                $('#fs_no_box').show();
                $('#receipt_no_box').show();
                $('#doc_no_box').hide();
            } else {
                $('#taxBox').hide();
                tax = 0;
                $('#taxBox').hide();
                $('#grandTotalBox').hide();
                $('#receipt_type_box').hide();
                $('#mrc_no_box').hide();
                $('#fs_no_box').hide();
                $('#receipt_no_box').hide();
                $('#doc_no_box').hide();
                // $('#invoice_to').select2('destroy').val(null).select2();
                // toggleByInvoiceTo();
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
            if (withholdRate > 0 || vatRate > 0) {
                $('#netPayBox').show();
            } else {
                $('#netPayBox').hide();
            }
            const netPay = (grandTotalVal - withholdVal) - vatVal;
            const serviceCount = rows.length;
            $('#sub-total').val(subTotal.toFixed(2));
            $('#sub-total-label').text(numformat(subTotal.toFixed(2)));
            $('#total-discount').val(discTotal.toFixed(2));
            $('#total-discount-label').text(numformat(discTotal.toFixed(2)));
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
        // Renumber all rows
        function renumberRows() {
            $('#services-table tbody tr').each(function(index) {
                $(this).find('.row-number').text(index + 1);
            });
        }
        // ------------
        $('#invoice_type').change(function() {
            toggleByInvoiceType();
        });

        function toggleByInvoiceType() {
            let ref = $('#invoice_type').val();
            if (ref == {{ config('dn_constants.direct_invoice_reference') }}) {
                $('#payment_order_box').hide();
                $('#payment_order').val('');
            } else if (ref == {{ config('dn_constants.payment_order_invoice_reference') }}) {
                $('#payment_order_box').show();
            }
        }
        // --
        $('#payment_order').change(function() {
            toggleByPaymentOrder();
        });

        function toggleByPaymentOrder() {
            let poRef = $('#payment_order').val() || 0;
            if (poRef != '' && $('#poID').val() != 0) {
                $.ajax({
                    type: "GET",
                    url: `{{ url('payment-order') }}/invoice/ ${poRef}`,
                    success: function(response) {
                        const rec = response.payment_order;
                        $('#patient').select2('destroy').val(rec.patient.id).select2();
                        if (rec.invoice_to && rec.invoice_to.id) {
                            $('#invoice_to').select2('destroy').val(rec.invoice_to.id || null).select2();
                        }
                        if (rec.invoice && rec.invoice.id) {
                            $('#invoice_to').select2('destroy').val(rec.invoice.id || null).select2();
                        }
                    }
                });
            }
        }
        // --
        $('#pos').change(function() {
            toggleByPOS();
        });
        $('#mrc_no').on('change', function() {
            let invoiceID = $('#invoiceID').val() || 0;
            if (invoiceID == 0) {
                $('#payment_type').select2('destroy').val(null).select2();
            } else {
                let pos_for_edit = $('#pos_for_edit').val() || 0;
                if (pos_for_edit != 0) {
                    $('#payment_type').select2('destroy').val(null).select2();
                }
            }
            $('#fs_no').val('');
            $('#receipt_no').val('');
        });

        function toggleByPOS() {
            let invoiceID = $('#invoiceID').val() || 0;
            console.log('invoiceID', invoiceID);
            if (invoiceID == 0) {
                console.log('logic1');
                $('#payment_type').select2('destroy').val(null).select2();
            } else {
                console.log('logic2');
                let pos_for_edit = $('#pos_for_edit').val() || 0;
                if (pos_for_edit != 0) {
                    $('#payment_type').select2('destroy').val(null).select2();
                }
            }
            $('#receipt_type').select2('destroy').val(null).select2();
            $('#mrc_no').select2('destroy').val(null).select2();
            let selectedShop = $('#pos').val();
            fetchMRCs(selectedShop, '', setSelected);
        }

        function setSelected(item) {
            $('#mrc_no').select2('destroy').val(item).select2();
        }
        // --
        // $('#process_type').change(function() {
        //     calculateSummary();
        //     toggleByProcType();
        // });
        $('#holdthispayment').click(function() {
            if ($('#holdthispayment').is(':checked')) {
                $('#waitingChangeToInvoiceButton').hide();
            } else {
                $('#waitingChangeToInvoiceButton').show();
            }
        });
        $('#directcustomCheck1').click(function() {
            const $invoiceTo = $('#invoice_to');
            if ($('#directcustomCheck1').is(':checked')) {
                $('#process_type').val({{ config('dn_constants.with_process_type') }});
                $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
                $invoiceTo.off('select2:opening');
            } else {
                $('#process_type').val({{ config('dn_constants.without_process_type') }});
                $('#have_invoice').val({{ config('dn_constants.has-no-invoice') }});
                $('#fs_no').val('');
                $('#doc_no').val('');
                $('#receipt_no').val('');
                $invoiceTo.select2('destroy').val(null).select2({
                    minimumResultsForSearch: -1
                }).on('select2:opening', function(e) {
                    e.preventDefault();
                });
                toggleByInvoiceTo();
            }
            calculateSummary();
            toggleByProcType();
            reassignvalues(); //
        });

        function toggleByProcType() {
            let payProc = $('#process_type').val();
            $('#receipt_type').select2('destroy').val(null).select2();
            $('#mrc_no').select2('destroy').val(null).select2();
            //$('#payment_type').select2('destroy').val(null).select2();
            if (payProc == {{ config('dn_constants.with_process_type') }}) {
                // $('#receipt_type').val({{ config('dn_constants.fiscal_receipt_type') }}).change();
                //$('#receipt_type_box').show();
                $('#fs_no').val('');
                $('#mrc_no_box').show();
                $('#fs_no_box').show();
                $('#doc_no').val('');
                $('#receipt_no_box').show();
                // cancel and test alert boxes
                $('#cancelBox').show();
                $('#testBox').show();
            } else if (payProc == {{ config('dn_constants.without_process_type') }}) {
                $('#receipt_type').select2('destroy').val(null).select2();
                //$('#receipt_type_box').hide();
                $('#mrc_no').select2('destroy').val(null).select2();
                $('#mrc_no_box').hide();
                $('#fs_no').val('');
                $('#fs_no_box').hide();
                $('#doc_no').val('');
                $('#receipt_no').val('');
                $('#receipt_no_box').hide();
                // cancel and test alert boxes
                $('#cancelBox').hide();
                $('#testBox').hide();
            }
        }
        // --
        $('#receipt_type').change(function() {
            toggleByReceiptType();
        });

        function toggleByReceiptType() {
            let rcpType = $('#receipt_type').val();
            if (rcpType == {{ config('dn_constants.fiscal_receipt_type') }}) {
                $('#mrc_no_box').show();
                $('#fs_no_box').show();
                $('#doc_no').val('');
                $('#doc_no_box').hide();
                $('#receipt_no_box').show();
            } else if (rcpType == {{ config('dn_constants.manual_receipt_type') }}) {
                $('#mrc_no').select2('destroy').val(null).select2();
                $('#mrc_no_box').hide();
                $('#fs_no').val('');
                $('#fs_no_box').hide();
                $('#doc_no_box').show();
                $('#receipt_no').val('');
                $('#receipt_no_box').hide();
            }
        }
        // patient and invoice to
        $('#patient').change(function() {
            toggleByPatient();
        });

        function toggleByPatient() {
            let ptID = $('option:selected', $('#patient')).attr('patient_id');
            let ptName = $('option:selected', $('#patient')).attr('patient_name');
            let ptGender = $('option:selected', $('#patient')).attr('gender');
            let ptPhoneNo = $('option:selected', $('#patient')).attr('phone_no');
            $('#iv_patient_id').text(ptID);
            $('#iv_patient_name').text(ptName);
            $('#iv_gender').text(gender[ptGender]);
            $('#iv_phone_no').text(ptPhoneNo);
        }
        $('#invoice_to').change(function() {
            toggleByInvoiceTo();
            calculateSummary();
        });

        function toggleByInvoiceTo() {
            let custCode = $('option:selected', $('#invoice_to')).attr('customer_code') || 'N/A';
            let custName = $('option:selected', $('#invoice_to')).attr('customer_name') || 'N/A';
            let custTIN = $('option:selected', $('#invoice_to')).attr('tin') || 'N/A';
            console.log('Customer Code:', custCode);
            console.log('Customer Name:', custName);
            console.log('Customer TIN:', custTIN);
            $('#iv_customer_code').text(custCode);
            $('#iv_customer_name').text(custName);
            $('#iv_tin').text(custTIN);
        }
        // --
        function fetchMRCs(selectedParent, Item, setSelected) {
            if (selectedParent != '') {
                let pos = selectedParent || 0;
                $.ajax({
                    type: "get",
                    url: "{{ url('get-station-mrc') }}/" + pos,
                    success: function(response) {
                        let opts = '';
                        if (response.length > 0) {
                            if (response.length > 1) {
                                opts += `<option value="">-- Select</option>`;
                            }
                            $.each(response, function(index, item) {
                                opts += `<option value="${item.mrcNumber}">${item.mrcNumber}</option>`;
                            });
                        }
                        $("#mrc_no").html(opts);
                        setSelected(Item);
                    }
                });
            }
        }

        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
    </script>
@endsection