@extends('layout.app1')
@section('content')
    @can('Payment-Order-View')
        <div class="app-content content">
            <div class="row">
                <div class="col-12">
                    <div class="card card-app-design">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <!-- Left: Title & Refresh Icon -->
                                <div class="d-flex align-items-center">
                                    <h4 class="font-weight-bolder m-0 align-items-center">
                                        Payment Order
                                        <i data-feather="refresh-cw" class="text-info" onclick="paymentOrderTableRefresh()"
                                            style="width: 18px; height: 18px; cursor: pointer;"></i>
                                    </h4>
                                </div>
                                <!-- Right: Add Button (Auto-adjusts spacing) -->
                                <button type="button" class="btn btn-gradient-info btn-sm paymentOrderAddButton">
                                    <i data-feather="plus"></i>
                                    <span class="d-none d-md-inline">Add</span>
                                    <span class="d-inline d-md-none">Add</span> <!-- mobile view-->
                                </button>
                            </div>
                            <hr class="m-1">
                            <div class="d-flex flex-column flex-md-row align-items-md-center mt-1">
                                <!-- Stats Cards - Scrollable on mobile -->
                                <div class="d-flex flex-grow-1 pb-1 stats-container">
                                    <!-- Draft PO -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-secondary mr-1">
                                                <div class="avatar-content">
                                                    <i class="fa-duotone fa-regular fa-file-invoice-dollar"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <span class="font-weight-bolder mb-0">{{ $draftpaymentorder }}</span>
                                                <p class="card-text font-small-3 mb-0">Draft PO</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Submitted PO -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-success mr-1">
                                                <div class="avatar-content">
                                                    <i class="fa-duotone fa-regular fa-file-invoice-dollar"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <span class="font-weight-bolder mb-0">{{ $submittedpaymentorder }}</span>
                                                <p class="card-text font-small-3 mb-0">Submitted PO</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Void PO -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-danger mr-1">
                                                <div class="avatar-content">
                                                    <i class="fa-duotone fa-regular fa-file-invoice-dollar"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $voidpaymentorder }}</h6>
                                                <p class="card-text font-small-3 mb-0">Void PO</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Total PO -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-primary mr-1">
                                                <div class="avatar-content">
                                                    <i class="fa-duotone fa-regular fa-file-invoice-dollar"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $totalpaymenterorder }}</h6>
                                                <p class="card-text font-small-3 mb-0">Total PO</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- N/A Invoice -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-secondary mr-1">
                                                <div class="avatar-content">
                                                    <i data-feather="file" class="avatar-icon"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $noinvoice }}</h6>
                                                <p class="card-text font-small-3 mb-0">N/A Invoice</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Draft Invoice -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-secondary mr-1">
                                                <div class="avatar-content">
                                                    <i data-feather="file" class="avatar-icon"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $verifyinvoice }}</h6>
                                                <p class="card-text font-small-3 mb-0">Draft invoice</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pending Invoice -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-warning mr-1">
                                                <div class="avatar-content">
                                                    <i data-feather="file" class="avatar-icon"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $pendinginvoice }}</h6>
                                                <p class="card-text font-small-3 mb-0">Pending invoice</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Verified Invoice -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-primary mr-1">
                                                <div class="avatar-content">
                                                    <i data-feather="file" class="avatar-icon"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $verifyinvoice }}</h6>
                                                <p class="card-text font-small-3 mb-0">Verified invoice</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Confirmed Invoice -->
                                    <div class="stat-item">
                                        <div class="media">
                                            <div class="avatar bg-light-success mr-1">
                                                <div class="avatar-content">
                                                    <i data-feather="file" class="avatar-icon"></i>
                                                </div>
                                            </div>
                                            <div class="media-body my-auto mr-1">
                                                <h6 class="font-weight-bolder mb-0">{{ $confirminvoice }}</h6>
                                                <p class="card-text font-small-3 mb-0">Confirmed invoice</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr class="m-0">
                            <!-- Datatable -->
                            <div class="table-responsive">
                                <table id="pyOrderTable"
                                    class="display table-bordered table-striped table-hover dt-responsive w-100 mb-0">
                                    <thead>
                                        <tr>
                                            <th class="all">No.</th>
                                            <th class="min-tablet">Payment Order No.</th>
                                            <th class="min-phone-l">Patient ID</th>
                                            <th class="all">Patient Name</th>
                                            <th class="min-tablet">Phone No.</th>
                                            <th class="min-phone-l">Gender</th>
                                            <th class="min-tablet">Date</th>
                                            <th class="min-tablet">Net Pay</th>
                                            <th class="all">Status</th>
                                            <th class="min-tablet">Invoice Status</th>
                                            <th class="all">Action</th>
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
    @endcan
    {{-- start info modal --}}
    <div class="modal fade" id="paymentOrderInfoModal" tabindex="-1" role="dialog"
        aria-labelledby="paymentOrderInfoModalTitle" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <small id="paymentOrderInfoModalTitle" style="font-weight: bold;">Payment Order Information</small>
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
                <div class="modal-body scroll scrdiv">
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
                                                    <label class="custom-control-label" for="infoholdthispayment">Hold
                                                        this payment</label>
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
                                        <div class="row match-height" id="splitrowinfo" style="display: none;">
                                            <!-- Cash Invoice -->
                                            <div class="col-md-6 col-12">
                                                <div class="card split-card cash">
                                                    <div class="card-body">
                                                        <h6 class="text-success"><i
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
                                                        <h6 class="text-warning"><i class="fas fa-credit-card mr-1"></i>
                                                            Credit                                    Invoice <span id="creditdata"></span></h6>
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
                                                <!-- Add these rows right after your <tbody> closing tag -->
                                                <tr class="summary-row">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Sub Total:</span></td>
                                                    <td class="summary-value"><span
                                                            class="po-text-label summary-value-text"
                                                            id="po-sub-total-label">
                                                    </td>
                                                </tr>
                                                <tr class="summary-row" style="display: none" id="taxLabelBox">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Tax (0%):</span> </td>
                                                    <td class="summary-value">
                                                        <span class="po-text-label summary-value-text"
                                                            id="po-tax-label"></span>
                                                    </td>
                                                </tr>
                                                <tr class="summary-row" style="display: none" id="grandTotalLabelBox">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Grand Total:</span> </td>
                                                    <td class="summary-value">
                                                        <span class="po-text-label summary-value-text"
                                                            id="po-grand-total-label"></span>
                                                    </td>
                                                </tr>
                                                <tr class="summary-row " id="withholdLabelBox" style="display: none">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Withhold (2%):</span> </td>
                                                    <td class="summary-value">
                                                        <span class="po-text-label summary-value-text"
                                                            id="po-withhold-label"></span>
                                                    </td>
                                                </tr>
                                                <tr class="summary-row " id="vatLabelBox" style="display: none">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Vat (<span
                                                                id="poVatLabel"></span>%):</span> </td>
                                                    <td class="summary-value">
                                                        <span class="po-text-label summary-value-text"
                                                            id="po-vat-label"></span>
                                                    </td>
                                                </tr>
                                                <tr class="summary-row" id="netPayLabelBox">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Net Pay:</span> </td>
                                                    <td class="summary-value">
                                                        <span class="po-text-label summary-value-text"
                                                            id="po-net-pay-label"></span>
                                                    </td>
                                                </tr>
                                                <tr class="summary-row text-danger" style="display: none"
                                                    id="discountLabelBox">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">Discount Amount:</span></td>
                                                    <td class="summary-value"><span
                                                            class="po-text-label summary-value-text text-danger"
                                                            id="po-total-discount-label">
                                                    </td>
                                                </tr>
                                                <tr class="summary-row">
                                                    <td colspan="6" class="summary-label"><span
                                                            class="summary-label-text">No. of Services:</span> </td>
                                                    <td class="summary-value">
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
                                @can('Payment-Order-Edit')
                                    <button type="button" id="paymentOrderEditButton"
                                        class="btn btn-info flActionButtons"><i class="fa-sharp fa-solid fa-pen"></i>
                                        Edit
                                    </button>
                                    <button type="button" id="paymentOrderBackToDraftButton"
                                        class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                        style="display: none">
                                        <i class="fa-sharp fa-solid fa-note"></i> Back to Draft
                                    </button>
                                @endcan
                                @can('Payment-Order-Void')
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
                                @endcan
                            </div>
                            <div class="col-xl-1 col-lg-12">
                            </div>
                            <div class="col-xl-6 col-lg-12" style="text-align:right;">
                                @can('Payment-Order-Send-Invoice')
                                    <button type="button" id="paymentOrderInvoiceButton"
                                        class="btn btn-info waves-effect waves-float waves-light flActionButtons"
                                        style="display: none">
                                        <i class="fa-sharp fa-solid fa-usd"></i> Send to Invoice
                                    </button>
                                @endcan
                                <button id="closebutton" type="button" class="btn btn-danger"
                                    onclick="paymentOrderTableRefresh()" data-dismiss="modal"><i
                                        class="fa-regular fa-xmark"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end info modal --}}
    <!-- start of paymentOrder form modal  -->
    <div class="modal fade" id="paymentOrderFormModal" tabindex="-1" role="dialog"
        aria-labelledby="paymentOrderFormTitle" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentOrderFormTitle">Add Payment Order</h5>
                    <div class="row">
                        <div id="po_order_id" class="po-static-text"></div>
                        &nbsp;
                        <div style="text-align: right; margin-right: 10px" id="po_order_status" class="po-static-text">
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv">
                    <form id="paymentOrderForm" name="paymentOrderForm" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col errorclear">
                                <div class="form-group">
                                    <label for="">Patient <span class="text-danger">*</span></label>
                                    <input type="hidden" name="pocardid" class="form-control" id="pocardid" readonly value="0" class="po-text-field">
                                    <input type="hidden" name="paymentOrderID" id="paymentOrderID" value="0" class="form-control">
                                    <input type="hidden" name="percentamounthidden" id="percentamounthidden" value="0" class="form-control">
                                    <input type="hidden" name="creditpercentamounthidden" id="creditpercentamounthidden" value="0" class="form-control">
                                    <input type="hidden" name="have_invoice" id="have_invoice" value="">
                                    <select id="patient" name="patient"
                                        class="custom-select form-control po-select-box select2" required="required">
                                        <option value="">- Select</option>
                                        @foreach ($patients as $patient)
                                            @php
                                                // Prepare data attributes
                                                $fullName = trim(
                                                    "{$patient->first_name} {$patient->middle_name} {$patient->last_name}",
                                                );
                                                $patientId = $patient->patient_id;
                                                $gender = $patient->gender;
                                                $phoneNumbers = trim("{$patient->phone_no1} {$patient->phone_no2}");
                                                // Prepare display text
                                                $displayText = "{$patientId} - {$patient->first_name} {$patient->middle_name}";
                                                $displayText .= $patient->last_name ? " {$patient->last_name}" : '';
                                                $displayText .= $phoneNumbers ? " - {$phoneNumbers}" : '';
                                            @endphp
                                            <option value="{{ $patient->id }}" data-fullname="{{ $fullName }}"
                                                data-patient-id="{{ $patientId }}" data-gender="{{ $gender }}"
                                                data-phone="{{ $phoneNumbers }}">
                                                {{ $displayText }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">
                                        <strong id="patient-error" class="rmerror"></strong>
                                    </span>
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
                                        <input type="checkbox" class="custom-control-input" id="holdthispayment"
                                            name="hold_this_payment" value="1" data-payment-id="">
                                        <label class="custom-control-label" for="holdthispayment">Hold this
                                            payment</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label for="">Invoice to</label>
                                    <select id="invoice_to" name="invoice_to" class="custom-select po-select-box select2"
                                        onchange="removeTextfieldValidation(this)">
                                        <option value="">- Select</option>
                                        @foreach ($customers as $item)
                                            <option value="{{ $item->id }}" withold="{{ $item->Witholding }}"
                                                vat="{{ $item->VatType }}"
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
                                    <textarea id="remark" name="remark" class="form-control po-text-field" onkeyup="removeTextfieldValidation(this)"
                                        placeholder="Enter Remark"></textarea>
                                    <small class="text-danger po-error-label" id="remark-error"></small>
                                </div>
                            </div>
                        </div>
                        <div class="divider divider-info">
                            <div class="divider-text">Service List</div>
                        </div>
                        <div class="row">
                            <div class="col" style="width:98%; margin-left:1%;">
                                <div class="table-responsive scroll scrdiv">
                                    <table id="services-table"
                                        class="display rtable table-bordered table-striped table-hover dt-responsive mb-0"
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
                                        <tbody id="poItemsTableBody">
                                        </tbody>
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
                                    <div class="row mt-1">
                                        <div class="col-xl-5 col-lg-12">
                                        </div>
                                        <div class="col-xl-4 col-lg-12">
                                            <div class="row match-height" id="splitrow" style="display: none;">
                                                <!-- Cash Invoice -->
                                                <div class="col-md-6 col-12">
                                                    <div class="card split-card cash">
                                                        <div class="card-body">
                                                            <h6 class="card-title text-success"><i
                                                                    class="fas fa-money-bill-wave mr-1"></i>
                                                                Cash Invoice</h6>
                                                            <div class="form-group percentage-input errorclear">
                                                                <input type="number" step="0.01" min="1"
                                                                    max="99" name="percentamount"
                                                                    id="percentamount" class="form-control"
                                                                    placeholder="0" onkeypress="return ValidateNum(event)"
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
                                                                <input type="number" step="0.01" min="1"
                                                                    max="99" name="creditpercentamount"
                                                                    id="creditpercentamount" class="form-control"
                                                                    placeholder="0" onkeypress="return ValidateNum(event)"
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
                                            <table style="width: 100%;" class="table table-bordered rtable">
                                                <tbody>
                                                    <!-- Add these rows right after your <tbody> closing tag -->
                                                    <tr class="summary-row">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Sub Total:</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="sub-total-label"></label>
                                                            <input type="hidden" name="sub_total"
                                                                class="form-control po-text-field" id="sub-total"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="taxBox"
                                                        style="display: none">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Tax (0%):</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="tax-label"></label>
                                                            <input type="hidden" name="tax"
                                                                class="form-control po-text-field" id="tax"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="grandTotalBox"
                                                        style="display: none">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Grand Total:</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="grand-total-label"></label>
                                                            <input type="hidden" name="grand_total"
                                                                class="form-control po-text-field" id="grand-total"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="withholdBox"
                                                        style="display: none">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Withhold (2%):</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="withhold-label"></label>
                                                            <input type="hidden" name="withhold"
                                                                class="form-control po-text-field" id="withhold"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row taxableField" id="vatBox"
                                                        style="display: none">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Vat (<span
                                                                    id="vatRateLabel"></span>%):</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="vat-label"></label>
                                                            <input type="hidden" name="vat"
                                                                class="form-control po-text-field" id="vat"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row" id="netPayBox">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Net Pay:</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="net-pay-label"></label>
                                                            <input type="hidden" name="net_pay"
                                                                class="form-control po-text-field" id="net-pay"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row text-danger" style="display: none"
                                                        id="discountBox">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">Discount Amount:</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label text-danger"
                                                                id="total-discount-label"></label>
                                                            <input type="hidden" name="total_discount"
                                                                class="form-control po-text-field" id="total-discount"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr class="summary-row">
                                                        <td colspan="8" class="summary-label"><span
                                                                class="summary-label-text">No. of Services:</span> </td>
                                                        <td class="summary-value">
                                                            <label class="summary-value-text po-static-label"
                                                                id="service-count-label"></label>
                                                            <input type="hidden" name="no_of_services"
                                                                class="form-control po-text-field" id="service-count"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                            <div
                                                                class="custom-control custom-checkbox custom-control-inline">
                                                                <input name="is_taxable" id="is_taxable" type="checkbox"
                                                                    class="custom-control-input po-check-box"
                                                                    value="1" required="required"
                                                                    checked="checked" />
                                                                <label for="is_taxable" class="custom-control-label">Has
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
                    <button id="savebutton" type="button" class="btn btn-info" onclick="paymentOrderSave();">
                        <i id="savedicon" class="fa-sharp fa-solid fa-floppy-disk"></i> <span>Save</span></button>

                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"><i
                            class="fa-regular fa-xmark"></i> Close</button>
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
                    <button type="button" class="btn btn-danger" id="cancelButton" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-info" id="confirmButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script type="text/javascript">
        const pusherKey = "{{ config('broadcasting.connections.pusher.key') }}";
        const pusherCluster = "{{ config('broadcasting.connections.pusher.options.cluster') }}";
        const csrfToken = "{{ csrf_token() }}";
        let pyOrderTable;
        var gblIndex = 0;
        // --
        $(document).ready(function() {
            initializePusher();
            paymentOrdersList();
            setupEventHandlers();
            // --
            $('#paymentOrderInfoModal').on('hidden.bs.modal', function() {
                paymentOrderTableRefresh();
            });
            $('#paymentOrderFormModal').on('hidden.bs.modal', function() {
                paymentOrderTableRefresh();
            });
            // Initialize collapse state
            updateCollapseText();
            // Update text when collapse state changes
            $('.card-content').on('show.bs.collapse hide.bs.collapse', function() {
                updateCollapseText();
            });
            // Set up event handler using jQuery's .on() method
            $('#invoice_type').on('change', handleInvoiceTypeChange);
        });
        function handleInvoiceTypeChange() {
            const invoiceType = $(this).val();
            if (invoiceType == {{ config('dn_constants.cash_credit_payment_type') }}) {
                $('#splitrow').slideToggle('fast');
                // let cashpercent=$('#percentamounthidden').val()||0;
                //     if(cashpercent>0){
                //         $('#percentamount').val(cashpercent);
                //         calculateCashAndCredit();
                //     }
            } else {
                $('#splitrow').slideUp('fast');
                $('#percentamount').val('0');
                $('#creditpercentamount').val('0');
                // Reset Cash & Credit totals
                $('#cashsubtotalLbl').text('0.00');
                $('#cashtaxLbl').text('0.00');
                $('#cashgrandtotalLbl').text('0.00');
                $('#creditsubtotalLbl').text('0.00');
                $('#credittaxLbl').text('0.00');
                $('#creditgrandtotalLbl').text('0.00');
            }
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
        function calculateCreditAndCash() {
            let percent = parseFloat($('#creditpercentamount').val()) || 0;
            // Enforce min = 1 and max = 99
            if (percent < 1) {
                percent = 1;
                showNotification('Minimum allowed percent is 1.', 'info');
            } else if (percent > 99) {
                percent = 99;
                showNotification('Maximum allowed percent is 99.', 'info');
            }
            $('#creditpercentamount').val(percent);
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
                console.log('Successfully subscribed to payment-orders-update channel');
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
                'invoice.back to draft': 'back to draft'
            };
            let paymentOrderEvents = {
                'payment.order.update': 'update',
                'payment.order.create': 'create',
                'payment.order.void': 'void',
                'payment.order.undovoid': 'undovoid',
                'payment.order.send to invoice': 'send to invoice',
                'payment.order.back to draft': 'back to draft',
                'payment.order.undobackpo': 'undobackpo',
            };
            Object.entries(invoiceEvents).forEach(([eventName, action]) => {
                channel2.bind(eventName, (data) => {
                    console.log(`Received invoice-update.${action} event:`, data);
                    invoicehandleRealTimeUpdate(data, action);
                });
            });
            Object.entries(paymentOrderEvents).forEach(([eventName, action]) => {
                channel.bind(eventName, (data) => {
                    console.log(`Received payment-order.${action} event:`, data);
                    handleRealTimeUpdate(data, action);
                });
            });
            // For debugging - log all events
            channel.bind_global(function(event, data) {
                console.log(`Global event: ${event}`, data);
            });
        }
        // You can add additional debugging here to check Pusher config and connection
        if (!pusherKey || !pusherCluster) {
            console.error('Pusher key or cluster is missing in config/broadcasting.php');
            showNotification('Pusher configuration is missing. Please check your .env and config/broadcasting.php',
                'error');
        }

        function invoicehandleRealTimeUpdate(data, action) {
            // Refresh DataTable if exists
            if (pyOrderTable) {
                pyOrderTable.search('').draw();
                pyOrderTable.ajax.reload(null, true);
            }
            const orderId = data.model.payment_order.order_id ? `#${data.model.payment_order.order_id}` : '';
            const notificationSettings = {
                'create': {
                    message: `This payment order ${orderId} invoice status has been changed to draft`,
                    type: 'info'
                },
                'update': {
                    message: `This payment order ${orderId} invoice has been updated`,
                    type: 'info'
                },
                'change to pending': {
                    message: `This payment order ${orderId} invoice status has been changed to pending`,
                    type: 'info'
                },
                'verify': {
                    message: `This payment order ${orderId} invoice status has been verified`,
                    type: 'info'
                },
                'confirm': {
                    message: `This payment order ${orderId} invoice status has been confirmed`,
                    type: 'info'
                },
                'refund': {
                    message: `This payment order ${orderId} invoice status has been refunded`,
                    type: 'info'
                },
                'undorefund': {
                    message: `This payment order ${orderId} invoice status has been undone`,
                    type: 'info'
                },
                'void': {
                    message: `This payment order ${orderId} invoice status has been voided`,
                    type: 'info'
                },
                'undovoid': {
                    message: `This payment order ${orderId} invoice status has been und voided`,
                    type: 'info'
                },
                'back to verify': {
                    message: `This payment order ${orderId} invoice status reverted to verify`,
                    type: 'info'
                },
                'back to pending': {
                    message: `This payment order ${orderId} invoice status reverted to pending`,
                    type: 'info'
                },
                'back to draft': {
                    message: `This payment order ${orderId} invoice status has been reverted to draft status`,
                    type: 'info'
                }
            };
            const defaultSetting = {
                message: `This payment order ${orderId}  invoice status has been modified`,
                type: 'info'
            };
            const setting = notificationSettings[action] || defaultSetting;
            showNotification(setting.message, setting.type);
            let isOpen = $("#paymentOrderInfoModal").hasClass("show");
            if (isOpen) {
                let pmentOrderId = $('#po_order_id_label').html() || 0;
                if(pmentOrderId===data.model.payment_order.order_id){
                    showpaymentInformation(data.model.payment_order.id);
                }
            }
        }

        function handleRealTimeUpdate(data, action) {
            if (pyOrderTable) {
                pyOrderTable.search('').draw();
                pyOrderTable.ajax.reload(null, true);
            }
            // console.log('data=',data);
            const orderId = data.model.order_id ? `${data.model.order_id}` : '';
            const notificationSettings = {
                'create': {
                    message: `This payment order ${orderId} has been created`,
                    type: 'info'
                },
                'update': {
                    message: `This payment order ${orderId} has been updated`,
                    type: 'info'
                },
                'void': {
                    message: `This payment order ${orderId} has been voided`,
                    type: 'info'
                },
                'undovoid': {
                    message: `This payment order ${orderId} void status has been undo voided`,
                    type: 'info'
                },
                'back to draft': {
                    message: `This payment order ${orderId} has been changed to draft status`,
                    type: 'info'
                },
                'send to invoice': {
                    message: `This payment order ${orderId} has been sent to invoice for processing`,
                    type: 'info'
                }
            };
            const defaultSetting = {
                message: `This payment order ${orderId} has been modified`,
                type: 'info'
            };
            const setting = notificationSettings[data.action] || defaultSetting;
            showNotification(setting.message, setting.type);
            let isOpen = $("#paymentOrderInfoModal").hasClass("show");
            let paymentOrderModalIsOpen = $("#paymentOrderFormModal").hasClass("show");
            if (action === 'void') {
                if (paymentOrderModalIsOpen) {
                    let isOneditedMode = parseInt($('#paymentOrderID').val()) || 0; // Note the # for ID selector
                    if (isOneditedMode > 0) {
                        let oldordererid = $('#po_order_id').text() || 0;
                        if (data.model.order_id === oldordererid) {
                            showpopupmessagestoastr(`info`,
                                `This payment order ${orderId} has been void, you cannot edit it anymore.`, `Notice`);
                        }
                    }
                }
            }
            if (isOpen) {
                let pmentOrderId = $('#po_order_id_label').html() || 0;
                if(pmentOrderId===data.model.order_id){
                    showpaymentInformation(data.model.id);
                }
            }
        }

        function laterhandleRealTimeUpdate(data, action) {
            if (!pyOrderTable) return;

            const orderId = data.model.order_id ? `#${data.model.order_id}` : '';
            const rowData = transformDataForTable(data.model); // Transform incoming data to match table structure

            // Show notification (unchanged)
            const notificationSettings = {
                'create': {
                    message: `Payment order ${orderId} has been created`,
                    type: 'success'
                },
                // ... other notification settings ...
            };
            const setting = notificationSettings[action] || {
                message: `Payment order ${orderId} has been modified`,
                type: 'info'
            };
            showNotification(setting.message, setting.type);
            // Handle table updates
            if (action === 'create') {
                addNewRowToTop(rowData);
            } else {
                updateExistingRow(data.model.id, rowData);
            }
        }

        function showpopupmessagestoastr(icon, message, title) {
            Swal.fire({
                title: title,
                icon: icon,
                html: `<b><p style='color:red;'>${message}</b></p>`,
                showCancelButton: false,
                allowOutsideClick: false,
                cancelButtonText: "Cancel",
                confirmButtonText: "Ok",
                confirmButtonClass: "btn-info",
                cancelButtonClass: "btn-danger",
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#paymentOrderFormModal").modal('hide');
                } else {
                    $("#paymentOrderFormModal").modal('hide');
                }
            });
        }

        function transformDataForTable(modelData) {
            const patient = modelData.patient || {};
            return {
                DT_RowIndex: '',
                order_id: modelData.order_id || '',
                id: modelData.id || '',
                order_date: modelData.order_date || '',
                net_pay: modelData.net_pay || 0,
                status: modelData.status || '',
                patient: { // Maintain nested structure
                    patient_id: patient.patient_id || '',
                    first_name: patient.first_name || '',
                    middle_name: patient.middle_name || '',
                    last_name: patient.last_name || '',
                    phone_no1: patient.phone_no1 || '',
                    phone_no2: patient.phone_no2 || '',
                    gender: patient.gender || ''
                },
                invoice_status: (modelData.invoice || {}).status || 'N/A'
            };
        }

        function addNewRowToTop(rowData) {
            if (pyOrderTable.rows().count() === 0) {
                console.log('No existing rows, adding new row');
                pyOrderTable.ajax.reload(null, false);
            } else {
                // Add new row at the top
                pyOrderTable.row.add(rowData).draw();
                console.log('New row added:', rowData);
                // Move to first position
                const addedRow = pyOrderTable.row(0).node();
                $(addedRow).addClass('highlight-new-row');

                // Reorder rows to maintain server-side sorting if needed
                // pyOrderTable.order([6, 'desc']).draw(); // Assuming column 6 is order_date

                // Focus on the new row
                setFocus('#pyOrderTable', 0, 'order_id');

                // Remove highlight after 3 seconds
                setTimeout(() => {
                    $(addedRow).removeClass('highlight-new-row');
                }, 3000);
            }
        }

        function updateExistingRow(rowId, newData) {
            const rowIndex = pyOrderTable.rows().indexes().findIndex(i => {
                const rowData = pyOrderTable.row(i).data();
                return rowData && rowData.id === rowId;
            });

            if (rowIndex >= 0) {
                pyOrderTable.row(rowIndex).data(newData).draw(false);
                const rowNode = pyOrderTable.row(rowIndex).node();
                $(rowNode).addClass('highlight-updated-row');
                setFocus('#pyOrderTable', rowIndex, 'status');
                setTimeout(() => $(rowNode).removeClass('highlight-updated-row'), 3000);
            } else {
                pyOrderTable.ajax.reload(null, false);
            }
        }

        function showNotification(message, type = 'info') {
            // Configure Toastr options
            toastr.options = {
                positionClass: 'toast-top-right',
                timeOut: 5000, // 5 second auto-close
                extendedTimeOut: 1000,
                closeButton: true,
                progressBar: true,
                newestOnTop: true,
                preventDuplicates: false,
                toastClass: 'custom-toast-style',
            };
            // Adjust container padding if needed
            const toastrContainer = document.querySelector('.toast-top-right');
            if (toastrContainer) {
                toastrContainer.style.paddingTop = '30px';
            }
            // Show notification with title
            toastr[type](message);
        }
        // --
        function paymentOrdersList() {
            pyOrderTable = $('#pyOrderTable').DataTable({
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
                pagingType: "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: `<"row"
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
                    url: "{{ url('list-payment-orders') }}",
                    type: 'GET',
                    data: function(d) {
                        // Convert DataTables parameters to match server expectations
                        if (d.search.value) {
                            d.search_value = d.search.value;
                        }
                    },
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => {
                        unblockUI(cardSection);
                        setFocus('#pyOrderTable');
                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'order_id',
                        name: 'order_id'
                    },
                    {
                        data: 'patient.patient_id',
                        name: 'patient.patient_id',
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const patient = row.patient || {};
                            return [
                                patient.first_name,
                                patient.middle_name,
                                patient.last_name
                            ].filter(Boolean).join(' ').trim();
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            const patient = row.patient || {};
                            return [
                                patient.phone_no1,
                                patient.phone_no2
                            ].filter(Boolean).join(' ').trim();
                        }
                    },
                    {
                        data: 'patient.gender',
                        name: 'patient.gender',
                        render: function(data) {
                            return gender[data] || data;
                        }
                    },
                    {
                        data: 'order_date',
                        name: 'order_date'
                    },
                    {
                        data: 'net_pay',
                        name: 'net_pay'
                    },
                    {
                        data: 'status',
                        name: 'status',
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        render: function(data) {
                            return `<a class="paymentOrderInfoButton" href="javascript:void(0)" data-id=${data} title="View Patient">
                            <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>`;
                        }
                    },
                    {
                        data: 'patient.middle_name',
                        name: 'patient.middle_name',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'patient.last_name',
                        name: 'patient.last_name',
                        visible: false,
                        searchable: true
                    },
                    {
                        data: 'patient.phone_no2',
                        name: 'patient.phone_no2',
                        visible: false,
                        searchable: true
                    }
                ],

                columnDefs: [{
                        targets: 2,
                        render: function(data, type, row) {
                            return data || '';
                        }
                    },
                    {
                        targets: 3,
                        render: function(data, type, row) {
                            return data || '';
                        }
                    },
                    {
                        targets: 8,
                        render: function(data, type, row, meta) {
                            // If invoice exists and has a verified/confirmed status, force green
                            if (row['invoice'] && (row['invoice']['status'] ===
                                    {{ config('dn_constants.verified_invoice_status') }} || row['invoice'][
                                        'status'
                                    ] === {{ config('dn_constants.confirmed_invoice_status') }})) {
                                return `<b><span class="text-success">${payment_order_status[data]}</span></b>`;
                            }
                            // Otherwise, use the default coloring logic
                            return `<b>${setColoredStatus(data, payment_order_status[data])}</b>`;
                        }
                    },
                    {
                        targets: 9,
                        render: function(data, type, row, meta) {
                            return row['invoice'] ?
                                `<b>${setColoredStatus(row['invoice']['status'], invoice_status[row['invoice']['status']])}</b>` :
                                'N/A';
                        }
                    }

                ],

                initComplete: function() {
                    const statusOptions = {
                        fiscalyear: Object.fromEntries(
                            @json($fiscalyears->sortByDesc(fn($fy) => (int) $fy->FiscalYear)->map(fn($fy) => [$fy->FiscalYear, $fy->Monthrange]))
                        ),
                        paymentOrderStatus: {
                            @foreach (config('dn_options.payment_order_status') as $key => $value)
                                {{ $key }}: "{{ $value }}",
                            @endforeach
                        },
                        invoiceStatus: {
                            @foreach (config('dn_options.invoice_status') as $key => $value)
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
                        // Get the latest (first) key from the sorted options
                        const latestKey = Object.keys(options)[0];

                        // Add options and mark the latest as selected
                        Object.entries(options).forEach(([key, value]) => {
                            const selected = key === latestKey ? 'selected' : '';
                            select.append(`<option value="${key}" ${selected}>${value}</option>`);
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
                            // size: 1,
                            noneSelectedText: placeholder
                        });
                        // Handle selection changes
                        select.on('changed.bs.select', function() {
                            // Update table filtering
                            const values = $(this).val() || [];
                            pyOrderTable.column(columnIndex).search(values.length ? values.join(
                                '|') : '', true, false).draw();
                        });
                        return select;
                    };
                    // Create filters with placeholders and fixed width
                    createSingleSelectPicker('paymentorderfiscalyear', statusOptions.fiscalyear,
                        'Select fiscal year', 11);
                    createSelectPicker('paymentorder', statusOptions.paymentOrderStatus, 'Select status', 8);
                    createSelectPicker('invoice', statusOptions.invoiceStatus, 'Select invoice status', 9);
                    // Refresh pickers to ensure proper rendering
                    $('.selectpicker').selectpicker('refresh');
                }
            });
        }
        // Helper functions
        // function handleRealTimeUpdate(data) {
        //     console.log('data=',data);
        //     switch(data.action) {
        //         case 'create':
        //             addNewPaymentOrder(data.record);
        //             break;
        //         case 'update':
        //             updatePaymentOrderRow(data.record);
        //             break;
        //         case 'delete':
        //             removePaymentOrderRow(data.id);
        //             break;
        //         default:
        //             pyOrderTable.ajax.reload(null, false);
        //     }
        // }
        function addNewPaymentOrder(record) {
            pyOrderTable.row.add(record).draw();
            highlightRow(record.id, '#d4edda');
            showNotification(`New order #${record.order_id} added`, 'success');
        }

        function updatePaymentOrderRow(record) {
            const row = $(`#waiting-row-${record.id}`);
            if (row.length) {
                pyOrderTable.row(`#waiting-row-${record.id}`).data(record).draw(false);
                highlightRow(record.id, '#fff3cd');
                showNotification(`Order #${record.order_id} updated`, 'info');
            } else {
                wtTable.ajax.reload(null, false);
            }
        }

        function removePaymentOrderRow(id) {
            const row = $(`#waiting-row-${id}`);
            if (row.length) {
                pyOrderTable.row(`#waiting-row-${id}`).remove().draw();
                showNotification('Order removed', 'warning');
            }
        }


        function highlightRow(id, color) {
            $(`#waiting-row-${id}`).effect('highlight', {
                color
            }, 2000);
        }


        function setupEventHandlers() {
            $(document).on('click', '.waitingInfoButton', function() {
                const orderId = $(this).data('id');
                showOrderDetails(orderId);
            });
        }

        function showOrderDetails(orderId) {
            // Implement your order details logic
            console.log('Showing details for order:', orderId);
        }
        function confirmAction(title = 'Confirm', message = 'Are you sure to proceed?', btnText = 'Confirm') {
            swal.fire({
                title: title,
                icon: 'question',
                html: message,
                showCancelButton: !0,
                allowOutsideClick: false,
                confirmButtonClass: "btn-info",
                confirmButtonText: btnText,
                cancelButtonText: "Cancel",
                cancelButtonClass: "btn-danger",
                reverseButtons: !0
            }).then(function() {
                console.log('proceeded');
            });
        }
        // ui list of options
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
        var pt_status = {
            @foreach (config('dn_options.status') as $key => $value)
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
            let blackStatuses = ['Draft', 'Hold', 'N/A',
                payment_order_status[{{ config('dn_constants.refund_payment_order_status') }}]
            ];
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
        // --
        function setvaluestoemptyPO() {
            // error labels
            const $invoiceTo = $('#invoice_to');
            $invoiceTo.off('select2:opening');
            $('#patient option').prop('disabled', false);
            $('.po-error-label').text('');
            // text fields
            $(".po-text-field").val('');
            $(".po-static-text").text('');
            $(".po-static-label").text('0.00');
            // select boxes
            $('.po-select-box').select2('destroy').val(null).select2();
            $("#poItemsTableBody").empty();
            $("#paymentOrderFormTitle").text("Add Payment Order");
            $("#savebutton").find('span').text("Save");
            $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
            $("#savedicon").removeClass("fa-duotone fa-pen");
            $("#savedicon").addClass("fa-sharp fa-solid fa-floppy-disk");
            $('#holdthispayment').prop('checked', false);
            $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
            $('#percentamounthidden').val('0');
            $('#creditpercentamounthidden').val('0');
        }
        // --
        $('body').on('click', '.paymentOrderAddButton', function() {
            setvaluestoemptyPO();
            $('#paymentOrderFormModal').modal('show');
            $('#paymentOrderID').val('');
        });
        // record save
        function paymentOrderSave() {
            const lastRow = $('#services-table tbody tr:last');
            // If this is not the first row, validate the last row
            if ((lastRow.length == 0) || (lastRow.length > 0 && !validateRow(lastRow))) {
                toastrMessage('error', 'Please add a service or completely fill it before saving.', 'Error');
                return;
            }

            // error labels
            $('.pt-error-label').text('');

            let form = $("#paymentOrderForm")[0];
            var formData = new FormData(form);
            var id = $('#patint_id').val() || 0;

            $.ajax({
                type: "POST",
                url: "{{ url('save-payment-order') }}/paymentorder",
                data: formData,
                dataType: 'json',
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting the content-type
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                },
                error: function(response) {
                    let errors = response.responseJSON.errors;
                    displayFormErrors(errors);
                },
                success: function(response) {
                    if (!response.success) {
                        const errorMsg = response.message || 'An unknown error occurred';
                        toastrMessage('error', errorMsg, 'Error');
                        return;
                    }
                    if (response.notedit) {
                        toastrMessage('error', response.message, 'Error');
                        return;
                    }
                    $("#paymentOrderFormModal").modal('hide');
                    showpaymentInformation(response.payment_order.id);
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

        function handleValidationErrors(errorResponse) {
            // Handle dynamic row errors
            $.each(errorResponse.errors, function(fieldName, messages) {
                // Check if this is a dynamic field error (service.0, discount.1, etc.)
                const dynamicFieldMatch = fieldName.match(/(\w+)\.(\d+)/);
                consol.log('dynamicFieldMatch=', dynamicFieldMatch);
                if (dynamicFieldMatch) {
                    const fieldType = dynamicFieldMatch[1]; // 'service' or 'discount'
                    const rowIndex = dynamicFieldMatch[2]; // '0', '1', etc.
                    // Find the specific row and field
                    const row = $('table tbody tr').eq(rowIndex);
                    const field = row.find(`.${fieldType}`);
                    // Apply error styling
                    field.addClass('is-invalid');
                    // Add error message
                    if (fieldType === 'service') {
                        // For select dropdowns
                        field.closest('.form-group').append(
                            `<div class="invalid-feedback">${messages[0]}</div>`
                        );
                    } else {
                        // For input fields
                        field.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    }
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

        function setFocus(targetTable) {
            $($(targetTable + ' tbody > tr')[gblIndex]).addClass('selected');
        }
        $('#pyOrderTable tbody').on('click', 'tr', function() {
            $('#pyOrderTable tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
        });

        function paymentOrderTableRefresh() {
            // Clear search and refresh the whole table
            if (pyOrderTable) {
                pyOrderTable.search('').draw(); // Clear search and redraw
                pyOrderTable.ajax.reload(null, true); // Reload and reset paging
            }
        }

        function setEmptyLabelsPO() {
            // patient status label
            $('#id').val('');
            $('.po-text-label').text('');
            $('.po-html-label').html('');
        }

        // --
        $('body').on('click', '.paymentOrderInfoButton', function() {
            setEmptyLabelsPO();
            var recordId = $(this).data('id');
            showpaymentInformation(recordId);
        });

        function showpaymentInformation(recordId) {
            // Validate recordId
            if (!recordId) {
                toastrMessage('error', 'Invalid record ID', 'Error');
                return;
            }
            // Clear previous data
            setEmptyLabelsPO();
            $('#splitrowinfo').hide();
            // Show the modal
            $.ajax({
                type: "GET",
                url: `{{ url('payment-order') }}/paymentorder/ ${recordId}`,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                    $("#payrcollapseOne").collapse('show');
                    $('#paymentOrderInfoModal').modal('show');
                },
                success: function(response) {
                    var paymentOrder = response.payment_order;
                    var serviceList = paymentOrder.items;
                    var patient = paymentOrder.patient;
                    var invoiceTo = paymentOrder.invoice_to ? paymentOrder.invoice_to : null;
                    //let invoice= paymentOrder.invoice ? paymentOrder.invoice.status : 'N/A';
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
                    $('#infoholdthispayment').data('info-payment-id', paymentOrder.hold_this_payment)
                        .prop('checked', paymentOrder.hold_this_payment);
                    // $('#po_waiting_no_label').text(paymentOrder.waiting_no);
                    $('#po_order_date_label').text(paymentOrder.order_date);
                    $('#po_order_status_label').html(`<b>${setColoredStatus(paymentOrder.status,payment_order_status[paymentOrder.status])}</b>`);
                    $('#po_order_invoice_type_label').html(`<b>${(payment_type[paymentOrder.invoice_type])}</b>`);
                    $('#po_order_invoice_status_label').html(`<b>${setColoredStatus(invoice,invarrray)}</b>`);
                    $('#po_remark_label').text(paymentOrder.remark);
                    $('#po_customer_code_label').text(invoiceTo ? invoiceTo.Code : 'N/A');
                    $('#po_customer_name_label').text(invoiceTo ? invoiceTo.Name : 'N/A');
                    $('#po_tin_no_label').text(invoiceTo ? invoiceTo.TinNumber : 'N/A');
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
                    $('#po-sub-total-label').text(parseFloat(paymentOrder.sub_total).toFixed(2));
                    // --
                    $('#grandTotalLabelBox').hide();
                    $('#netPayLabelBox').hide();
                    if (paymentOrder.grand_total) {
                        $('#po-grand-total-label').text(parseFloat(paymentOrder.grand_total).toFixed(
                            2));
                    }
                    $('#discountLabelBox').hide();
                    if (paymentOrder.total_discount) {
                        $('#discountLabelBox').show();
                        $('#po-total-discount-label').text(parseFloat(paymentOrder.total_discount)
                            .toFixed(2));
                    }
                    $('#taxLabelBox').hide();
                    if (paymentOrder.have_invoice) {
                        $('#taxLabelBox').show();
                        $('#grandTotalLabelBox').show();
                        $('#po-tax-label').text(parseFloat(paymentOrder.tax).toFixed(2));
                    }
                    $('#withholdLabelBox').hide();
                    if (paymentOrder.withhold) {
                        $('#withholdLabelBox').show();
                        $('#netPayLabelBox').show();
                        $('#po-withhold-label').text(parseFloat(paymentOrder.withhold).toFixed(2));
                    }
                    $('#vatLabelBox').hide();
                    if (paymentOrder.vat) {
                        $('#vatLabelBox').show();
                        $('#netPayLabelBox').show();
                        $('#poVatLabel').text(invoiceTo ? invoiceTo.VatType : 'N/A');
                        $('#po-vat-label').text(parseFloat(paymentOrder.vat).toFixed(2));
                    }
                    $('#po-net-pay-label').text(parseFloat(paymentOrder.net_pay).toFixed(2));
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
                    showPaymentOrderActionButtons(paymentOrder.status, paymentOrder.hold_this_payment, response
                        .has_void_cards, response.isLatestVoidCard, response.hasothercard);
                    if (paymentOrder.invoice) {
                        $('.flActionButtons').hide();
                    }
                    // --
                    setminilog(response.actions, '#po_minilog');
                }
            });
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

        $('#paymentOrderEditButton').click(function() {
            var id = $('#poID').val();
            $('#splitrow').hide();
            $('#creditpercentamount-error').html('');
            $('#percentamount-error').html('');
            setvaluestoemptyPO();
            $.ajax({
                type: "GET",
                url: `{{ url('payment-order') }}/paymentorder/ ${id}`,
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
                    $('#paymentOrderInfoModal').modal('hide');
                    $('#paymentOrderFormModal').modal('show');
                    $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                    $("#savedicon").removeClass("fa-duotone fa-pen");
                    $("#savedicon").addClass("fa-duotone fa-pen");
                    $("#savebutton").find('span').text("Update");
                    $("#paymentOrderFormTitle").text("Edit Payment Order");
                    $(".pt-error-label").text("");
                },
                success: function(response) {
                    var paymentOrder = response.payment_order;
                    var patient = paymentOrder.patient;
                    var invoiceTo = paymentOrder.invoice_to;
                    // ---
                    $('#po_order_id').html(`<b>${paymentOrder.order_id}</b>`);
                    $('#pocardid').val(paymentOrder.card_id);
                    $('#po_order_status').html(
                        `<b>${setColoredStatus(paymentOrder.status, payment_order_status[paymentOrder.status])}</b>`
                    );
                    updateSelect2('#invoice_type', paymentOrder.invoice_type, false);
                    // --
                    if (paymentOrder.invoice_type == {{ config('dn_constants.cash_credit_payment_type') }}) {
                        $('#splitrow').slideToggle('fast');
                        calaculateCreditAmountforEdit(parseFloat(paymentOrder.sub_total).toFixed(2), parseFloat(paymentOrder.credit_amount).toFixed(2), parseFloat(paymentOrder.cash_amount)
                            .toFixed(2));
                    } else {
                        $('#splitrow').slideUp('fast');
                    }
                    $('#paymentOrderID').val(paymentOrder.id);
                    // ---
                    // Populate services table
                    let savedServices = paymentOrder.items;
                    populateServicesTable(savedServices);
                    // ---
                    $('#patient').val(patient.id).change();
                    // Disable all other options
                    $('#patient option').not(':selected').prop('disabled', true);

                    // Refresh Select2 to show the changes
                    $('#patient').select2();
                    $('#invoice_to').val(invoiceTo ? invoiceTo.id : null).change();
                    $('#holdthispayment').data('payment-id', paymentOrder.hold_this_payment).prop(
                        'checked', paymentOrder.hold_this_payment);
                    $('#remark').val(paymentOrder.remark);
                    // ---
                    const invoiceStatus = parseInt(paymentOrder.have_invoice) === 1 ?
                        {{ config('dn_constants.has-invoice') }} :
                        {{ config('dn_constants.has-no-invoice') }};
                    $('#have_invoice').val(invoiceStatus);
                   // $('#invoice_type').val(invoiceStatus);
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
                calculateSummary();
            }, 100);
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
                $('#ptInfoAccordionToggle').text('- Collapse');
            } else {
                $('#ptInfoAccordionToggle').text('+ Expand');
            }
        }
        // --
        function removeTextfieldValidation(elem) {
            let errorId = '#' + elem.id + '-error';
            $(errorId).html("");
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
        function showPaymentOrderActionButtons(recStatus, holdThisPayment, hasvoid, haslatestVoidCard, hasothercard) {
            console.log('hasvoid=', hasvoid);
            console.log('haslatestVoidCard=', haslatestVoidCard);
            console.log('hasothercard=', hasothercard);

            $('.flActionButtons').hide();
            $('#paymentOrderVoidButton').show();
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
            if (recStatus == {{ config('dn_constants.void_payment_order_status') }}) {
                if (hasvoid == true && haslatestVoidCard == true) {
                    if (hasothercard == true) {
                        $('#paymentOrderUndoVoidButton').hide();
                    } else {
                        $('#paymentOrderUndoVoidButton').show();
                    }
                } else {
                    $('#paymentOrderUndoVoidButton').hide();
                }
                $('#paymentOrderVoidButton').hide();
            }
        }
        // --
        $('#paymentOrderVoidButton').click(async function() {
            if (await showConfirmationModal("Void Payment Order", true)) {
                let recID = $('#poID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: "delete",
                    url: "{{ url('void-payment-order') }}/" + recID + "?&reason=" + reason,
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
                            //toastrMessage('success', 'Payment order is successfully void', 'Void!');
                            // paymentOrderTableRefresh();
                            //$("#paymentOrderInfoModal").modal('hide');
                            showpaymentInformation(recID);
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
                            //toastrMessage('success', 'Payment is successfully undo void','Undo Void!');
                            // paymentOrderTableRefresh();
                            //$("#paymentOrderInfoModal").modal('hide');
                            showpaymentInformation(recID);
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#paymentOrderInvoiceButton').click(async function() {
            if (await showAlertConfirmationModal('', '', "Send to Invoice")) {
                let recID = $('#poID').val();
                $.ajax({
                    type: "put",
                    url: "{{ url('invoice-payment-order') }}/" + recID,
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
                            //toastrMessage('success','Payment order is successfully Sent to Invoice', 'Invoice!');
                            // paymentOrderTableRefresh();
                            //$("#paymentOrderInfoModal").modal('hide');
                            showpaymentInformation(recID);
                        } else {
                            toastrMessage('error', response, 'Whoops');
                        }
                    }
                });
            }
        });

        $('#paymentOrderBackToDraftButton').click(async function() {
            if (await showConfirmationModal("Back to Draft Payment Order", true)) {
                let recID = $('#poID').val();
                let reason = $('#confirm_reason').val();
                $.ajax({
                    type: `put`,
                    url: `{{ url('back-to-draft-payment-order') }}/paymentorder/${recID}  ?&reason=${reason}`,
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
                            //toastrMessage('success', 'Payment order is successfully Back to Draft', 'Back to Draft!');
                            // paymentOrderTableRefresh();
                            //$("#paymentOrderInfoModal").modal('hide');
                            showpaymentInformation(recID);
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
            row.find('.total-price').val(total); // Assuming total price field has class 'total-price'

            // Hide the popover after applying the value
            inputElement.popover('hide');
            inputElement.prop('readonly', false);

            // Assuming defprice is a select element with class 'defprice'
            row.find('.defprice').empty().append("<option value='Type'>Type</option>").select2();

            calculateSummary();
        }
        // Set up event handlers for a row
        function setupRowEventHandlers(row) {
            // Category change handler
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

        $('#invoice_to').change(function() {
            calculateSummary();
        });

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
            // Calculate other values
            if ($('#is_taxable').is(':checked')) {
                tax = subTotal * (taxRate / 100);
                grandTotalVal = subTotal + tax;
                grandTotal = grandTotalVal;
                $('#taxBox').show();
                $('#grandTotalBox').show();
                if (subTotal >= 10000) {
                    let withholdRate = $('#invoice_to option:selected').attr('withold') || 0;
                    let vatRate = $('#invoice_to option:selected').attr('vat') || 0;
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
                if (vatVal > 0 || withholdVal > 0) {
                    $('#netPayBox').show();
                } else {
                    $('#netPayBox').hide();
                }
            }
            const netPay = (grandTotalVal - withholdVal) - vatVal;
            const serviceCount = rows.length;
            // Update summary fields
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
        $('#is_taxable').click(function() {
            const $invoiceTo = $('#invoice_to');
            if ($(this).is(':checked')) {
                $('.taxableField').show();
                $invoiceTo.off('select2:opening');
                $('#have_invoice').val({{ config('dn_constants.has-invoice') }});
            } else {
                $('#tax').val('');
                $('#grand-total').val('');
                $('#withhold').val('');
                $('#vat').val('');
                $('.taxableField').hide();
                $invoiceTo.select2('destroy').val(null).select2({
                    minimumResultsForSearch: -1
                }).on('select2:opening', function(e) {
                    e.preventDefault();
                });
                $('#have_invoice').val({{ config('dn_constants.has-no-invoice') }});
            }
            calculateSummary();
        });

        // function numformat(val) {
        //     while (/(\d+)(\d{3})/.test(val.toString())) {
        //         val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
        //     }
        //     return val;
        // }
        function numformat(val) {
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // });
    </script>
@endsection