@extends('layout.app1')
@section('title')
@endsection
@section('content')
    @can('Customer-View')
        <div class="app-content content">
            <section id="responsive-datatable">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header border-bottom fit-content mb-0 pb-0">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align: left !important;align-items: center;padding: 10px 5px;">
                                            <h3 class="card-title form_title">Customer & Supplier</h3>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align: right !important;align-items: center;padding: 10px 5px;">
                                            <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="refreshMainDatatbleFn()"><i class="fas fa-sync-alt"></i></button>
                                            @can('Customer-Add')
                                            <button type="button" class="btn btn-gradient-info btn-sm header-prop addcustomer" id="addcustomer"><i class="fas fa-plus"></i><span class="header-text">&nbsp Add</span></button>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-datatable fit-content">
                                <div style="width:99%; margin-left:0.5%;" id="table-block">
                                    <table id="customerdatatables" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 mobile-dt" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th style="display: none;"></th>
                                                <th style="width:3%;">#</th>
                                                <th style="width:9%">ID</th>
                                                <th style="width:9%">Category</th>
                                                <th style="width:14%">Name</th>
                                                <th style="width:9%">TIN</th>
                                                <th style="width:9%" title="MRC Number">MRC No.</th>
                                                <th style="width:9%" title="VAT Number">VAT No.</th>
                                                <th style="width:9%">Price Type</th>
                                                <th style="width:9%" title="Is Credit Sales Allowed">Is Credit Sales Allow.</th>
                                                <th style="width:9%" title="Phone Number">Phone No.</th>
                                                <th style="width:8%;">Status</th>
                                                <th style="width:4%;">Action</th>
                                                <th style="display: none;"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="table table-sm"></tbody>
                                    </table>
                                </div>
                                <div style="display: none;">
                                    <select class="selectpicker form-control dropdownclass" id="entity_filter" name="entity_filter" title="Select entity here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Entity ({0})">
                                        <option selected value="Company">Company</option>
                                        <option selected value="Individual">Individual</option>
                                    </select>
                                    <select class="selectpicker form-control dropdownclass" id="category_filter" name="category_filter" title="Select category here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Category ({0})">
                                        <option selected value="Customer">Customer</option>
                                        <option selected value="Supplier">Supplier</option>
                                        <option selected value="Customer&Supplier">Both</option>
                                    </select>
                                    <select class="selectpicker form-control dropdownclass" id="price_type_filter" name="price_type_filter" title="Select price type here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Price Type ({0})">
                                        <option selected value="Retailer">Retail</option>
                                        <option selected value="Wholeseller">Wholesale</option>
                                        <option selected value="N/A">N/A</option>
                                    </select>
                                    <select class="selectpicker form-control dropdownclass" id="credit_sales_filter" name="credit_sales_filter" title="Select credit sales here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Credit Sales ({0})">
                                        <option selected value="Allow">Allowed</option>
                                        <option selected value="Not-Allowed">Not-Allowed</option>
                                        <option selected value="N/A">N/A</option>
                                    </select>
                                    <select class="selectpicker form-control dropdownclass" id="status_filter" name="status_filter" title="Select status here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Status ({0})">
                                        <option selected value="Active">Active</option>
                                        <option selected value="Inactive">Inactive</option>
                                    </select>
                                    <input type="hidden" class="form-control" name="currentdateval" id="currentdateval" value="{{ $curdate }}" readonly />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endcan

    <!--Start Info Modal -->
    <div class="modal fade text-left fit-content" id="cusInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleNew" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title form_title">Customer and/or Supplier Information</h4>
                    <div class="row">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <form id="customerInfoForm">
				    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row mb-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <section id="card-text-alignment">
                                    <div class="d-flex justify-content-between align-items-center cursor-pointer border-bottom"
                                        data-toggle="collapse" data-target=".infoscl" aria-expanded="true">
                                        <h5 class="mb-0 form_title customer_header_info">
                                            <i class="fas fa-database"></i> General Information</h5>
                                        <div class="d-flex align-items-center header-tab">
                                            <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                                            <div class="collapse-icon">
                                                <i class="fas text-secondary fa-minus-circle"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="collapse show infoscl shadow p-1">
                                        <div class="row mb-1">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                <div class="card shadow-none border m-0">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                                    <tr>
                                                                        <td><label class="info_lbl">Entity</label></td>
                                                                        <td><label class="info_lbl" id="entity_lbl" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Category</label></td>
                                                                        <td><label class="info_lbl" id="cusinfocustomercategory" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Is Foreigner</label></td>
                                                                        <td><label class="info_lbl" id="is_foreigner_lbl" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">ID</label></td>
                                                                        <td><label class="info_lbl" id="cusinfoId" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Name</label></td>
                                                                        <td><label class="info_lbl" id="cusinfoName" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Sector</label></td>
                                                                        <td><label class="info_lbl" id="sector_lbl" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                                    <tr>
                                                                        <td><label class="info_lbl" title="Taxpayer Identification Number">TIN</label></td>
                                                                        <td id="customer_tin_td"></td>
                                                                    </tr>
                                                                    <tr class="info-default-off-containers" id="tin_info_tr">
                                                                        <td colspan="2">
                                                                            <div class="row">
                                                                                <div id="info_tradename_container_tin" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 m-0"></div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl" title="VAT Registration Number">VAT Reg. No.</label></td>
                                                                        <td id="customer_vat_td"></td>
                                                                    </tr>
                                                                    <tr class="info-default-off-containers" id="vat_info_tr">
                                                                        <td colspan="2">
                                                                            <div class="row">
                                                                                <div id="info_tradename_container_vat" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 m-0">1231231231</div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl" title="VAT Deduction">VAT Ded.</label></td>
                                                                        <td><label class="info_lbl" id="cusinfovatp" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl" title="Withholding Deduction">With. Ded.</label></td>
                                                                        <td><label class="info_lbl" id="cusinfowitholdp" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Memo</label></td>
                                                                        <td><label class="info_lbl" id="memo_lbl" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label class="info_lbl">Status</label></td>
                                                                        <td><label class="info_lbl" id="cusinfostatus" style="font-weight:bold;"></label></td>
                                                                    </tr>
                                                                </table>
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
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <ul class="nav nav-tabs nav-fill" role="tablist">
                                    <li class="nav-item formnavitm note">
                                        <a class="nav-link active cus-sup-info-tabs info-tab-title info-active-tab-title" id="cus-sup-info-address-tab" data-toggle="tab" href="#cus-sup-info-address-view" aria-controls="cus-sup-address-tab" role="tab" aria-selected="true" title="Address Information"><i class="fas fa-address-card"></i><span class="tab-text">Address Information</span></a>
                                    </li>
                                    @can('Purchase-Tab-Manage')
                                    <li class="nav-item formnavitm note major-tab-info info-purchase-tab">
                                        <a class="nav-link cus-sup-info-tabs info-tab-title" id="cus-sup-info-purchase-tab" data-toggle="tab" href="#cus-sup-info-purchase-view" aria-controls="cus-sup-purchase-tab" role="tab" aria-selected="true" title="Purchase"><i class="fas fa-cart-plus"></i><span class="tab-text">Purchase</span></a>
                                    </li>
                                    @endcan
                                    @can('Sales-Tab-Manage')
                                    <li class="nav-item formnavitm note major-tab-info info-sales-tab">
                                        <a class="nav-link cus-sup-info-tabs info-tab-title" id="cus-sup-info-sales-tab" data-toggle="tab" href="#cus-sup-info-sales-view" aria-controls="cus-sup-sales-tab" role="tab" aria-selected="true" title="Sales"><i class="fas fa-cash-register"></i><span class="tab-text">Sales</span></a>
                                    </li>
                                    @endcan
                                    <li class="nav-item formnavitm note">
                                        <a class="nav-link cus-sup-info-tabs info-tab-title" id="cus-sup-info-others-tab" data-toggle="tab" href="#cus-sup-info-others-view" aria-controls="item-info-others-tab" role="tab" aria-selected="true" title="Others">
                                            <i class="fas fa-circle-check"></i><span class="tab-text">Others</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content formtabcon cus-sup-content-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane cus-sup-info-views active info-tab-view info-active-tab-view" id="cus-sup-info-address-view" aria-labelledby="cus-sup-address-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Address Information</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl" title="Phone Number">Phone No.</label></td>
                                                        <td><label class="info_lbl" id="cusinfophoneno" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl" title="Optional Phone Number">Opt. Phone No.</label></td>
                                                        <td><label class="info_lbl" id="cusinfoofficephoneno" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Email</label></td>
                                                        <td><label class="info_lbl" id="cusinfoemailaddress" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Country</label></td>
                                                        <td><label class="info_lbl" id="cusinfocountry" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl">City</label></td>
                                                        <td><label class="info_lbl" id="city_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Subcity</label></td>
                                                        <td><label class="info_lbl" id="subcity_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Woreda</label></td>
                                                        <td><label class="info_lbl" id="woreda_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl" title="House Number">House No.</label></td>
                                                        <td><label class="info_lbl" id="houseno_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Street Address</label></td>
                                                        <td><label class="info_lbl" id="cusinfoaddress" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane cus-sup-info-views info-tab-view" id="cus-sup-info-purchase-view" aria-labelledby="cus-sup-purchase-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Purchase</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl">Assigned Purchaser</label></td>
                                                        <td><label class="info_lbl" id="assigned_purchaser_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Payment Type</label></td>
                                                        <td><label class="info_lbl" id="payment_type_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr class="info-default-off-containers" id="payment-term-tr">
                                                        <td><label class="info_lbl">Payment Term</label></td>
                                                        <td><label class="info_lbl" id="payment_term_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label class="info_lbl">Activity</label></td>
                                                        <td><label class="info_lbl" id="activity_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane cus-sup-info-views info-tab-view" id="cus-sup-info-sales-view" aria-labelledby="cus-sup-sales-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Sales</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl">Assigned Sales Person</label></td>
                                                        <td><label class="info_lbl" id="assigned_sales_person_lbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl">Price Type</label></td>
                                                        <td><label class="info_lbl" id="cusinfodefaultpayment" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr class="info-default-off-containers" id="price-type-tr">
                                                        <td colspan="2">
                                                            <div class="col-xl-12 col-lg-7 col-md-12 col-sm-12 col-12 p-0">
                                                                <fieldset class="fset">
                                                                    <legend class="mb-0 form_lbl info_lbl">Wholesaler Rule</legend>
                                                                    <div class="row">
                                                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                                            <table class="infotbl" style="width:100%;font-size:12px;">
                                                                                <tr>
                                                                                    <td><label class="info_lbl">First Purchase Amount<i class="fas fa-info-circle d-none" aria-hidden="true" title="When a customer makes their first purchase, set a minimum purchase amount that must be meet in order to unlock a wholesale price."></i></label></td>
                                                                                    <td><label class="info_lbl" id="cusinfocreditamount" style="font-weight:bold;"></label></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><label class="info_lbl">Days/ Period<i class="fas fa-info-circle d-none" aria-hidden="true" title="Set a day for the customer's purchases of the specified amount over the specified number of days."></i></label></td>
                                                                                    <td><label class="info_lbl" id="cusinfocreditlimitper" style="font-weight:bold;"></label></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><label class="info_lbl">Days/ Period Amount<i class="fas fa-info-circle d-none" aria-hidden="true" title="The customer must purchase provided amount within a given day/period in order to continue being a wholesale customer."></i></label></td>
                                                                                    <td><label class="info_lbl" id="cusinfocreditlimit" style="font-weight:bold;"></label></td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </td> 
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                    <tr>
                                                        <td><label class="info_lbl">Credit Sales</label></td>
                                                        <td><label class="info_lbl" id="isallowedcrinfolbl" style="font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr class="info-default-off-containers" id="credit-sales-tr">
                                                        <td colspan="2">
                                                            <div class="row pl-1 pr-1">
                                                                <div class="col-xl-12 col-lg-7 col-md-12 col-sm-12 col-12 p-0 mb-1 mr-1">
                                                                    <fieldset class="fset">
                                                                        <legend class="mb-0 form_lbl info_lbl">
                                                                            <div class="row">
                                                                                <div class="col-xl-7 col-lg-6 col-md-7 col-sm-6 col-6 form_lbl">
                                                                                    Credit Sales Configuration 
                                                                                </div>
                                                                                <div class="col-xl-5 col-lg-6 col-md-5 col-sm-6 col-6" style="text-align: right">
                                                                                    <a class="form_lbl" style="text-decoration:underline;color:blue;" onclick="showcreditlog('info')">View Credit Score</a>
                                                                                </div>
                                                                            </div>
                                                                        </legend>
                                                                        <div class="row">
                                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                                                    <tr>
                                                                                        <td><label class="info_lbl" title="Minimum Amount">Min. Amount<i class="fas fa-info-circle d-none" aria-hidden="true" title="The minimum transaction amount that qualifies for credit sales. Orders below this amount will require full payment upfront."></i></label></td>
                                                                                        <td><label class="info_lbl" id="creditminsalesinfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl" title="Maximum Amount">Max. Amount<i class="fas fa-info-circle d-none" aria-hidden="true" title="The maximum amount the customer can purchase on credit in a single transaction."></i></label></td>
                                                                                        <td><label class="info_lbl" id="creditmaxsalesinfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Payment Term<i class="fas fa-info-circle d-none" aria-hidden="true" title="Defines the credit period allowed for the customer to settle payment after the invoice date."></i></label></td>
                                                                                        <td><label class="info_lbl" id="creditsaleslimitdayinfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Additional Percentage<i class="fas fa-info-circle d-none" aria-hidden="true" title="Specify an additional percentage to be applied to the base transaction value."></i></label></td>
                                                                                        <td><label class="info_lbl" id="creditsalesadditioninfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Allow Open Balance Purchases<i class="fas fa-info-circle d-none" aria-hidden="true" title="If 'Yes', the customer can place new purchase even if they have an outstanding unpaid balance. If 'No', the customer must clear all existing dues before making any new purchases."></i></label></td>
                                                                                        <td><label class="info_lbl" id="settleoutstandinginfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr id="remainingcreditbalancetr">
                                                                                        <td><label class="info_lbl">Remaining Credit Balance</label></td>
                                                                                        <td><label class="info_lbl" id="settleoutstandinginfo" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </fieldset>
                                                                </div>
                                                                <div class="col-xl-12 col-lg-4 col-md-12 col-sm-12 col-12 p-0">
                                                                    <fieldset class="fset">
                                                                        <legend class="mb-0 form_lbl info_lbl">
                                                                            Credit Sales Activity
                                                                        </legend>
                                                                        <div class="row">
                                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                                                <table class="infotbl" style="width:100%;font-size:12px;">
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Credit Sales</label></td>
                                                                                        <td><label class="info_lbl" id="creditsalesnetpay" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Settled Amount</label></td>
                                                                                        <td><label class="info_lbl" id="settledamountlbl" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td><label class="info_lbl">Outstanding Balance</label></td>
                                                                                        <td><label class="info_lbl" id="outstandinglbl" style="font-weight:bold;"></label></td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </fieldset>
                                                                </div>
                                                            </div>
                                                        </td> 
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane cus-sup-info-views info-tab-view" id="cus-sup-info-others-view" aria-labelledby="cus-sup-info-others-view" role="tabpanel">
                                        <div class="row mt-1 ml-1">
                                            <div class="col-xl-1 col-lg-1 col-md-1 col-sm-1 col-1">
                                                <!-- Tab navs -->
                                                <div class="nav flex-column nav-tabs text-left" id="v-tabs-modules" role="tablist" aria-orientation="vertical">
                                                    <a class="nav-link mod-vertical-tab active verticalinfo info-tab-title ver-cus-tab info-active-tab-title" id="info-mrc-tab" data-toggle="tab" href="#info-mrc-view" role="tab" aria-controls="info-general-tab" aria-selected="true" title="Machine Registration Code"><i class="fas fa-receipt"></i><span class="tab-text">MRC</span></a>
                                                    <a class="nav-link mod-vertical-tab verticalinfo mod info-tab-title ver-cus-tab" id="info-document-tab" data-mod="hr" data-toggle="tab" href="#info-document-view" role="tab" aria-controls="info-hr-tab" aria-selected="false" title="Documents"><i class="fas fa-books"></i><span class="tab-text">Documents</span></a>
                                                </div>
                                                <!-- Tab navs -->
                                            </div>
                                            <div class="col-xl-11 col-lg-11 col-md-11 col-sm-11 col-11" style="margin-right: -5rem;padding-right: -5rem !important;">
                                                <div class="tab-content mb-1" id="v-tabs-tabContent" style="border: 0.1px solid #d9d7ce;">
                                                    <div class="tab-pane active verticalviewinfo info-tab-view info-active-tab-view" id="info-mrc-view" role="tabpanel" aria-labelledby="info-mrc-view">
                                                        <div class="row m-1">
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 section-path">
                                                                <div class="breadcrumb-path">
                                                                    <div class="crumb"><a>Others</a></div>
                                                                    <div class="crumb active"><a>MRC</a></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1 table-responsive scroll scrdiv">
                                                                <table id="cusinfodetail" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 info_datatable mr-1" style="width: 100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width:3%;">#</th>
                                                                            <th style="width:34%;" title="MRC Number">MRC No.</th>
                                                                            <th style="width:33%;">Remark</th>
                                                                            <th style="width:30%;">Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="table table-sm"></tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane verticalviewinfo info-tab-view" id="info-document-view" role="tabpanel" aria-labelledby="info-document-view">
                                                        <div class="row m-1">
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 section-path">
                                                                <div class="breadcrumb-path">
                                                                    <div class="crumb"><a>Others</a></div>
                                                                    <div class="crumb active"><a>Documents</a></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 table-responsive scroll scrdiv">
                                                                <table id="info-document-datatable" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 info_datatable mr-1" style="width: 100%;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="display: none;"></th>
                                                                            <th style="width:3%;">#</th>
                                                                            <th style="width:13%;">Type</th>
                                                                            <th style="width:13%;">Contract/ Sign Date</th>
                                                                            <th style="width:13%;">Expiry Date</th>
                                                                            <th style="width:22%;">Document</th>
                                                                            <th style="width:13%;">Require Valid Contract</th>
                                                                            <th style="width:13%;">Remark</th>
                                                                            <th style="width:10%;">Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="table table-sm"></tbody>
                                                                </table>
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
                    <div class="modal-footer">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align:left">
                                    <div class="btn-group dropup">
                                        <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn form_btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i>
                                            <span class="btn-text">&nbsp Actions</span>
                                        </button>
                                        <ul class="dropdown-menu" id="customer_action_ul"></ul>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align:right">
                                    <input type="hidden" class="form-control" name="statusid" id="statusid" readonly="true">
                                    <input type="hidden" class="form-control" name="customeramehidde" id="customeramehidde" readonly="true">
                                    <input type="hidden" class="form-control" name="mrchidde" id="mrchidde" readonly="true">
                                    <button id="closebuttoninfo" type="button" class="btn btn-danger form_btn" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="modal-body scroll scrdiv d-none" id="card-block" >
                    <div class="col-xl-12">
                    <div class="row">
                        <div class="col-xl-5 col-md-6 col-sm-12 mb-2">
                                <div class="row">
                                    <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                        <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Basic Information</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                        <div class="card-body">
                                            <div class="table-responsive scroll scrdiv">
                                                <table>
                                                    <tr>
                                                        <td style="width: 40%"><label strong style="font-size: 14px;">ID:</label></td>
                                                        <td style="width: 60%"><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Name:</label></td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Category:</label></td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Price Type:</label> </td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">TIN:</label>
                                                        </td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">VAT No:</label>
                                                        </td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">VAT (%):</label></td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Witholding (%):</label></td>
                                                        <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr id="totalsalesondemisstr">
                                                        <td><label strong style="font-size: 14px;">Subtotal sales with in 180 days:</label></td>
                                                        <td><label id="totalsalesondemiss" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr id="totalsalesongohtr" style="display:none;">
                                                        <td><label strong style="font-size: 14px;">Sales in 180 days on Goh:</label></td>
                                                        <td><label id="totalsalesongoh" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id='wholesalerule'>
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Wholesale rule</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                            <table>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">First Purchase Amount</label>&nbsp;<label strong="" style="font-size: 14px;" title="When a customer makes their first purchase, set a minimum purchase amount that must be meet in order to unlock a wholesale price."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Days/ Period</label>&nbsp;<label strong="" style="font-size: 14px;" title="Set a day for the customer's purchases of the specified amount over the specified number of days."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Days/ Period Amount</label>&nbsp;<label strong="" style="font-size: 14px;" title="The customer must purchase provided amount within a given day/period in order to continue being a wholesale customer."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><label id="" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                
                                                            </table>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Action information</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                            <table>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Created by:</label></td>
                                                                    <td><label id="prepareby" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Created date:</label></td>
                                                                    <td><label id="prepareday" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Last Edited By:</label></td>
                                                                    <td><label id="lasteditedby" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Last Edited Day:</label></td>
                                                                    <td><label id="lastediteday" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Address & other information</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2" id="creditsalesinfodiv">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Credit sales information</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload" onclick="refreshcrsales()"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <div class="divider divider-info">
                                                            <div class="divider-text">Credit rule </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">MRC Numbers</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="display: none;">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Action Info</h6>
                                            <div class="heading-elements">
                                                <ul class="list-inline mb-0">
                                                    <li>
                                                        <a data-action="collapse"><i data-feather="chevron-down"></i></a>
                                                    </li>
                                                    <li>
                                                        <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-content collapse show">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Created By</label></td>
                                                            <td><label id="createdbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Created Date</label></td>
                                                            <td><label id="createddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Last Edited By</label></td>
                                                            <td><label id="lasteditedbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 14px;">Last Edited Date</label></td>
                                                            <td><label id="lastediteddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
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
                </div>
            </div>
                
            </div>
        </div>
    </div>
    <!-- End Info -->

    <!--Registration Modal -->
    <div class="modal fade text-left fit-content" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleAdd" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="cus_sup_form_title">Add Customer and/or Supplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row mb-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <ul class="nav nav-tabs one-note" role="tablist">
                                    <li class="nav-item genformnavcon">
                                        <a class="nav-link genformnav disabled one-tab-prop" id="General-tab" data-toggle="tab" href="#generalinformationview" aria-controls="generalinformationview" role="tab" aria-selected="false" title="General"><i class="fas fa-database"></i><span class="tab-text">General</span></a>
                                    </li>
                                </ul>
                                <div class="tab-content genformtabcon general-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane active pr-2" id="generalinformationview" aria-labelledby="generalinformationview" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1">
                                            <div class="col-xl-3 col-lg-5 col-md-4 col-sm-4 col-4 mb-1 border-right">
                                                <div class="demo-inline-spacing mt-0">
                                                    <div class="custom-control custom-radio mt-0 mr-0">
                                                        <label class="form_lbl"><b>Entity<b style="color: red; font-size:16px;">*</b>:&nbsp;</b></label>
                                                    </div>
                                                    <div class="custom-control custom-radio mt-0" style="white-space: nowrap;">
                                                        <input type="radio" id="entity_company" name="entity_cs" class="custom-control-input" value="Company"/>
                                                        <label class="custom-control-label form_lbl" for="entity_company">Company</label>
                                                    </div>
                                                    <div class="custom-control custom-radio mt-0" style="white-space: nowrap;">
                                                        <input type="radio" id="entity_individual" name="entity_cs" class="custom-control-input" value="Individual"/>
                                                        <label class="custom-control-label form_lbl" for="entity_individual">Individual</label>
                                                    </div>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="entity_cs_error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-3 col-lg-5 col-md-4 col-sm-4 col-4 mb-1 border-right">
                                                <div class="demo-inline-spacing mt-0">
                                                    <div class="custom-control custom-radio mt-0 mr-0">
                                                        <label class="form_lbl"><b>Category<b style="color: red; font-size:16px;">*</b>:&nbsp;</b></label>
                                                    </div>
                                                    <div class="custom-control custom-control-primary custom-checkbox mt-0" style="white-space: nowrap;">
                                                        <input type="checkbox" class="custom-control-input cus_sup_category" id="cus_sup_customer" name="CustomerCategory[]" value="Customer" />
                                                        <label class="custom-control-label form_lbl" for="cus_sup_customer">Customer</label>
                                                    </div>
                                                    <div class="custom-control custom-control-primary custom-checkbox mt-0" style="white-space: nowrap;">
                                                        <input type="checkbox" class="custom-control-input cus_sup_category" id="cus_sup_supplier" name="CustomerCategory[]" value="Supplier" />
                                                        <label class="custom-control-label form_lbl" for="cus_sup_supplier">Supplier</label>
                                                    </div>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="cuscategory-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-4 mb-1">
                                                <div class="custom-control custom-control-primary custom-checkbox" style="white-space: nowrap;">
                                                    <input type="checkbox" class="custom-control-input is_foreigner" id="is_foreigner" name="is_foreigner" value="0" />
                                                    <label class="custom-control-label form_lbl" for="is_foreigner">Is Foreigner</label>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="is-foreigner-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="row pl-1">
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1 non_editable_containers" id="customer_code_div">
                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-8 col-md-9 col-sm-9 col-6 mr-0 pr-0">
                                                        <label class="form_lbl" title="Customer or Supplier ID">ID<b style="color: red; font-size:16px;">*</b></label>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-4 col-md-3 col-sm-3 col-6 pr-2" style="text-align:right;">
                                                        <a class="generate_customer_code" href="javascript:void(0)" onclick="generateCusCodeFn()" id="generate_customer_code" title="Generate customer and/or supplier code">
                                                            <i class="fas fa-g fa-lg" style="color:#00cfe8;"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                                        <input type="text" placeholder="Enter ID or click [G] button to generate" class="form-control mainforminp" name="CustomerId" id="Code" onkeyup="customerIDFn();"/>
                                                        <input type="hidden" class="form-control mainforminp" readonly="true" name="codetypeinput" id="codetypeinput" />
                                                        <span class="text-danger">
                                                            <strong id="id-error" class="errordatalabel"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mb-1 non_editable_containers">
                                                <label class="form_lbl" title="Customer and/or Supplier Name">Name<b style="color: red; font-size:16px;">*</b></label>
                                                <input type="hidden" placeholder="customerid" class="form-control" name="id" id="id" onkeyup="cusNameCV();" />
                                                <input type="text" placeholder="Enter customer and/or supplier here" class="form-control mainforminp" name="name" id="name" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusNameCV();" />
                                                <span class="text-danger">
                                                    <strong id="name-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Sector</label>
                                                <select class="form-control" name="Sector" id="Sector" onchange="sectorFn()">
                                                    <option value="0">-</option>
                                                    @foreach ($sector_data as $sec_data)
                                                        <option value="{{ $sec_data->id }}">{{ $sec_data->LookupName }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="sector-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1 non_editable_containers" id="customer_tin_div">
                                                <label class="form_lbl" title="Taxpayer Identification Number">TIN</label>
                                                <input type="number" placeholder="Enter TIN (Taxpayer identification number) here" class="form-control tinrestriction mainforminp" name="TinNumber" id="TinNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusTinFn()" onblur="getTrNameTINFn(this)"/>
                                                <div class="row">
                                                    <div id="tradename_container_tin" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 m-0 tradename_info_div"></div>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="tin-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1 non_editable_containers" id="customer_vat_div">
                                                <label class="form_lbl" title="VAT Registration Number">VAT Reg. No.</label>
                                                <input type="number" placeholder="Enter VAT registration number here" class="form-control mainforminp" name="VatNumber" id="VatNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusVATCV();" onblur="getTrNameVATFn(this)"/>
                                                <div class="row">
                                                    <div id="tradename_container_vat" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 m-0 tradename_info_div"></div>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="VatNumber-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1" id="vatDiv">
                                                <label class="form_lbl">VAT Deduction</label>
                                                <select class="select2 form-control" name="VatDeduct" id="VatType" onchange="cusVATDedCV()">
                                                    @foreach ($vats as $vt)
                                                        <option value="{{ $vt->Value }}">{{ $vt->Name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="VatDeduct-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1" id="withDiv">
                                                <label class="form_lbl">Withholding Deduction</label>
                                                <select class="select2 form-control" name="WitholdDeduct" id="Witholding" onchange="cusWithDedCV()">
                                                    @foreach ($witholds as $wh)
                                                        <option value="{{ $wh->Value }}">{{ $wh->Name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="WitholdDeduct-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Memo</label>
                                                <textarea type="text" placeholder="Enter memo here" class="form-control mainforminp" rows="1" name="Memo" id="Memo" onkeyup="cusMemoV()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="Memo-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Status<b style="color: red; font-size:16px;">*</b></label>
                                                <select class="select2 form-control" name="CustomerStatus" id="ActiveStatus" aria-errormessage="Select Status" onchange="customerstatusCV()">
                                                    <option value="Active">Active</option>
                                                    <option value="Inactive">Inactive</option>
                                                    {{-- <option value="Block">Block</option> --}}
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="status-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>

                                            <div class="col-xl-2 col-lg-4 col-md-4 col-sm-4 col-4 mb-1 d-none" id="ReasonDiv_">
                                                <label class="form_lbl">Reason<b style="color: red; font-size:16px;">*</b></label>
                                                <textarea type="text" placeholder="Enter reason here" class="form-control mainforminp" rows="1" name="Reason" id="Reason" onkeyup="cusReasonV()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="Reason-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <ul class="nav nav-tabs nav-fill" role="tablist">
                                    <li class="nav-item formnavitm note">
                                        <a class="nav-link active cus-sup-tabs tab-title active-tab-title" id="cus-sup-address-tab" data-toggle="tab" href="#cus-sup-address-view" aria-controls="cus-sup-address-tab" role="tab" aria-selected="true" title="Address Information"><i class="fas fa-address-card"></i><span class="tab-text">Address Information</span></a>
                                    </li>
                                    @can('Purchase-Tab-Manage')
                                    <li class="nav-item formnavitm note major-tab-form form-purchase-tab">
                                        <a class="nav-link cus-sup-tabs tab-title" id="cus-sup-purchase-tab" data-toggle="tab" href="#cus-sup-purchase-view" aria-controls="cus-sup-purchase-tab" role="tab" aria-selected="true" title="Purchase"><i class="fas fa-cart-plus"></i><span class="tab-text">Purchase</span></a>
                                    </li>
                                    @endcan
                                    @can('Sales-Tab-Manage')
                                    <li class="nav-item formnavitm note major-tab-form form-sales-tab">
                                        <a class="nav-link cus-sup-tabs tab-title" id="cus-sup-sales-tab" data-toggle="tab" href="#cus-sup-sales-view" aria-controls="cus-sup-sales-tab" role="tab" aria-selected="true" title="Sales"><i class="fas fa-cash-register"></i><span class="tab-text">Sales</span></a>
                                    </li>
                                    @endcan
                                </ul>
                                <div class="tab-content formtabcon cus-sup-content-view" style="border: 0.1px solid #d9d7ce;margin-top:-14px;">
                                    <div class="tab-pane cus-sup-views active tab-view active-tab-view" id="cus-sup-address-view" aria-labelledby="cus-sup-address-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Address Information</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl" title="Phone Number">Phone No.</label>
                                                <input type="text" placeholder="Enter phone number here" class="form-control mainforminp" name="PhoneNumber" id="PhoneNumber" onkeypress="return ValidatePhone(event);" onkeyup="cusPhoneCV()" />
                                                <span class="text-danger">
                                                    <strong id="PhoneNumber-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl" title="Optional Phone Number">Optional Phone No.</label>
                                                <input type="text" placeholder="Enter optional phone number here" class="form-control mainforminp" name="OfficePhoneNumber" id="OfficePhone" onkeypress="return ValidatePhone(event);" onkeyup="cusOffPhoneCV()" />
                                                <span class="text-danger">
                                                    <strong id="OfficePhoneNumber-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Email</label>
                                                <input type="email" placeholder="Enter email address here" class="form-control email_validation mainforminp" name="EmailAddress" id="EmailAddress" onkeyup="emailAddressFn();" />
                                                <span class="text-danger">
                                                    <strong id="email-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Country<b style="color: red; font-size:16px;">*</b></label>
                                                <select class="select2 form-control" name="Country" id="Country">
                                                    @foreach ($counrtys as $cn)
                                                        <option value="{{ $cn->Name }}">{{ $cn->Name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="Country-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">City</label>
                                                <select class="select2 form-control" name="city" id="city-dd">
                                                    <option selected value=""></option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="city-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Subcity</label>
                                                <select class="select2 form-control" name="subcity" id="subcity-dd" onchange="clearSubcityError()">
                                                    <option selected value=13>-</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="subcity-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Woreda</label>
                                                <select class="select2 form-control" name="Woreda" id="Woreda" onchange="clearWoredaError()"></select>
                                                <span class="text-danger">
                                                    <strong id="Woreda-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl" title="House Number">House No.</label>
                                                <input type="text" placeholder="Enter house number here" class="form-control mainforminp" name="HouseNumber" id="HouseNumber" onkeyup="housenoFn()()"/>
                                                <span class="text-danger">
                                                    <strong id="houseno-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12 mb-1">
                                                <label class="form_lbl">Street Address</label>
                                                <textarea type="text" placeholder="Enter street address here" class="form-control mainforminp" rows="1" name="Address" id="Address" onkeyup="cusAddressv()"></textarea>
                                                <span class="text-danger">
                                                    <strong id="Address-error" class="errordatalabel"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane cus-sup-views tab-view" id="cus-sup-purchase-view" aria-labelledby="cus-sup-purchase-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1 major-tab-form form-purchase-tab">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Purchase</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Assigned Purchaser</label>
                                                <select class="select2 form-control" name="AssignedPurchasePerson" id="AssignedPurchasePerson" onchange="assignedPurchasePersonFn()">
                                                    @foreach ($uses_data as $purchaser_data)
                                                        <option value="{{ $purchaser_data->id }}">{{ $purchaser_data->username }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="assigned_purchase-error" class="errordatalabel purchase_error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Payment Type</label>
                                                <select class="select2 form-control" name="PaymentType" id="PaymentType" onchange="paymentTypeFn()">
                                                    <option value="Cash">Cash</option>
                                                    <option value="Credit">Credit</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="payment_type-error" class="errordatalabel purchase_error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1 default_hidden_div payment_term_div" style="display:none">
                                                <label class="form_lbl">Payment Term</label>
                                                <select class="select2 form-control" name="PaymentTerm" id="PaymentTerm" onchange="paymentTermFn()">
                                                    @foreach ($payment_term_data as $paym_data)
                                                        <option value="{{ $paym_data->id }}">{{ $paym_data->LookupName }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="payment_term-error" class="errordatalabel purchase_error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                <label class="form_lbl">Activity</label>
                                                <select class="select2 form-control" name="Activity" id="Activity" onchange="activityFn()">
                                                    <option value="0">-</option>
                                                    @foreach ($activity_data as $act_data)
                                                        <option value="{{ $act_data->id }}">{{ $act_data->LookupName }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="activity-error" class="errordatalabel purchase_error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane cus-sup-views tab-view" id="cus-sup-sales-view" aria-labelledby="cus-sup-sales-view" role="tabpanel">
                                        <div class="row pt-1 pl-1 pr-1 major-tab-form form-sales-tab">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 pl-1 pr-1 mb-1 section-path">
                                                <div class="breadcrumb-path">
                                                    <div class="crumb active"><a>Sales</a></div>
                                                </div>
                                            </div>

                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1">
                                                <div class="row">
                                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                        <label class="form_lbl">Assigned Sales Person</label>
                                                        <select class="select2 form-control" name="AssignedSalesPerson" id="AssignedSalesPerson" onchange="assignedSalesPersonFn()">
                                                            @foreach ($uses_data as $sales_data)
                                                                <option value="{{ $sales_data->id }}">{{ $sales_data->username }}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="assigned_sales-error" class="errordatalabel sales_error"></strong>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                        <label class="form_lbl">Price Type</label>
                                                        <select class="select2 form-control" name="DefaultPayment" id="DefaultPrice" onchange="cusDefPayCV()">
                                                            <option value="Retailer">Retail</option>
                                                            <option value="Wholeseller">Wholesale</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="defaultpayment-error" class="errordatalabel sales_error"></strong>
                                                        </span>
                                                    </div>

                                                    <div class="col-xl-10 col-lg-9 col-md-12 col-sm-12 col-12 mb-1 default_hidden_div price_type_rule_div" style="display: none">
                                                        <fieldset class="fset">
                                                            <legend class="mb-0 price_type_config_title form_lbl">Wholesale Rule</legend>
                                                            <div class="row">
                                                                <div class="col-xl-4 col-lg-5 col-md-6 col-sm-6 col-12 mb-1">
                                                                    <label class="form_lbl">First Purchase Amount<i class="fas fa-info-circle" aria-hidden="true" title="When a customer makes their first purchase, set a minimum purchase amount that must be meet in order to unlock a wholesale price."></i></label></label>
                                                                    <input type="number" placeholder="Minimum Purchase Amount" class="form-control" name="MinimumPurchaseAmount" id="MinimumPurchaseAmount" onkeypress="return ValidateOnlyNum(event);" onkeyup="minPurAmount();" ondblclick="minpurdbl()" readonly="true" ondrop="return false;" onpaste="return false;" />
                                                                    <span class="text-danger">
                                                                        <strong id="minpuramount-error" class="errordatalabel sales_error pricetype_rule_error"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                                    <label class="form_lbl">Days/ Period<i class="fas fa-info-circle" aria-hidden="true" title="Set a day for the customer's purchases of the specified amount over the specified number of days."></i></label>
                                                                    <input type="number" placeholder="Input days" class="form-control" value="0" name="CreditLimitPeriod" id="CreditLimitPeriod" onkeyup="creditLimitPeriodVal()" onkeypress="return ValidateOnlyNum(event);" ondrop="return false;" onpaste="return false;" readonly="true" ondblclick="crPerLimitVal()" />
                                                                    <span class="text-danger">
                                                                        <strong id="creditlimitperiod-error" class="errordatalabel sales_error pricetype_rule_error"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 mb-1">  
                                                                    <label class="form_lbl">Days/ Period Amount<i class="fas fa-info-circle" aria-hidden="true" title="The customer must purchase provided amount within a given day/period in order to continue being a wholesale customer."></i></label>
                                                                    <input type="number" placeholder="Credit Limit" class="form-control" value="0" name="CreditLimit" id="CreditLimit" onkeyup="creditLimitVal()" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;" readonly="true" ondblclick="crLimitVal()" />
                                                                    <span class="text-danger">
                                                                        <strong id="creditlimit-error" class="errordatalabel sales_error pricetype_rule_error"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-0 col-md-6 col-sm-12" id="creditLimitDiv" style="display:none;"></div>
                                                            </div>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 col-12 mb-1">
                                                        <label class="form_lbl">Credit Sales</label>
                                                        <select class="select2 form-control" name="IsAllowedCreditSales" id="IsAllowedCreditSales">
                                                            <option selected value="Not-Allowed">Not-Allowed</option>
                                                            @can('Change-Credit-Sales-Option')<option value="Allow">Allow</option>@endcan
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="allowedcreditsales-error" class="errordatalabel sales_error"></strong>
                                                        </span>
                                                    </div>

                                                    <div class="col-xl-10 col-lg-9 col-md-12 col-sm-12 col-12 mb-1 default_hidden_div credit_sales_config_div" style="display: none">
                                                        <fieldset class="fset">
                                                            <legend class="mb-0">
                                                                <div class="row">
                                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 form_lbl">
                                                                        Credit Sales Configuration 
                                                                    </div>
                                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 pt-0" style="text-align: right">
                                                                        <a class="form_lbl" style="text-decoration:underline;color:blue;" onclick="showcreditlog('edit')">View Credit Score</a>
                                                                    </div>
                                                                </div>
                                                            </legend>
                                                            <div class="row">
                                                                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                                                    <label class="form_lbl" title="Minimum Amount">Min. Amount<i class="fas fa-info-circle" aria-hidden="true" title="The minimum transaction amount that qualifies for credit sales. Orders below this amount will require full payment upfront."></i></label>
                                                                    <input type="number" class="form-control crdprop" name="CreditSalesLimitStart" id="CreditSalesLimitStart" onkeyup="creditlimitstart()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credminval()"/>
                                                                    <span class="text-danger">
                                                                        <strong id="creditlimitstart-error" class="errordatalabel sales_error creditsales_error_lbl"></strong>
                                                                    </span> 
                                                                </div>
                                                                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12 mb-1" ondblclick="unlimiteddblcl()">
                                                                    <label class="form_lbl" title="Maximum Amount">Max. Amount<i class="fas fa-info-circle" aria-hidden="true" title="The maximum amount the customer can purchase on credit in a single transaction."></i></label>
                                                                    <input type="number" class="form-control crdprop" name="CreditSalesLimitEnd" id="CreditSalesLimitEnd" onkeyup="creditlimitend()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credmaxval()"/>
                                                                    <span>   
                                                                        <div class="custom-control custom-control-primary custom-checkbox">
                                                                            <input type="checkbox" class="custom-control-input" name="unlimitcreditslcbx" id="unlimitcreditslcbx" unchecked />
                                                                            <label class="custom-control-label" style="font-size:11px" for="unlimitcreditslcbx">Unlimit max. amount</label>
                                                                        </div>     
                                                                        <strong id="creditlimitend-error" class="text-danger errordatalabel sales_error creditsales_error_lbl"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                                                    <label class="form_lbl">Payment Term<i class="fas fa-info-circle" aria-hidden="true" title="Defines the credit period allowed for the customer to settle payment after the invoice date."></i></label>
                                                                    <input type="number" class="form-control crdprop" name="CreditSalesLimitDay" id="CreditSalesLimitDay" onkeyup="creditslimitval()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credlimitdayval()"/>
                                                                    <span class="text-danger">
                                                                        <strong id="creditslimit-error" class="errordatalabel sales_error creditsales_error_lbl"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                                                    <label class="form_lbl">Additional %<i class="fas fa-info-circle" aria-hidden="true" title="Specify an additional percentage to be applied to the base transaction value."></i></label>
                                                                    <input type="number" class="form-control crdprop" name="CreditSalesAdditionPercentage" id="CreditSalesAdditionPercentage" onkeypress="return ValidateOnlyNum(event);" ondblclick="credsalesperval()"/>
                                                                    <span class="text-danger">
                                                                        <strong id="creditsalesadd-error" class="errordatalabel sales_error creditsales_error_lbl"></strong>
                                                                    </span>
                                                                </div>
                                                                <div class="col-xl-4 col-lg-6 col-md-12 col-sm-8 col-12 mb-1" id="divsettleoutstanding" ondblclick="settdblval()">
                                                                    <label class="form_lbl">Allow Open Balance Purchases<i class="fas fa-info-circle" aria-hidden="true" title="If 'Yes', the customer can place new purchase even if they have an outstanding unpaid balance. If 'No', the customer must clear all existing dues before making any new purchases."></i></label>
                                                                    <select class="select2 form-control" name="settleoutstanding" id="settleoutstanding">
                                                                        <option selected value="1">Yes</option>
                                                                        <option value="0">No</option>
                                                                    </select>
                                                                    <span class="text-danger">
                                                                        <strong id="isprevioussalespaid-error" class="errordatalabel sales_error creditsales_error_lbl"></strong>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </fieldset>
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
                        <div style="display: none;">
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 d-none" id="mrcDiv">
                                <label>MRC</label>
                                <input type="text" placeholder="MRC Number" class="form-control" name="MrcNumber" id="MRCNumber" onkeypress="return ValidateMrc(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="countMrcChar(this)" ondrop="return false;" onpaste="return false;" />
                                <span class="text-danger">
                                    <strong id="mrc-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 d-none">
                                <label style="font-size: 14px;">Website</label>
                                <input type="text" placeholder="Website" class="form-control" name="Website"
                                    id="Website" onkeyup="ValidateWebsite(this);" />
                                <span class="text-danger">
                                    <strong id="Website-error"></strong>
                                </span>
                            </div>
                            <select name="city_default" id="city_default" class="select2 form-control">
                                <option selected value=""></option>
                                @foreach ($city as $data)
                                <option value="{{$data->id}}">{{$data->city_name}}</option>
                                @endforeach
                            </select>
                            <select name="subcitycbx" id="subcitycbx" class="select2 form-control">
                                <option disabled selected value=""></option>
                                @foreach ($subcity as $subcity)
                                <option data-city="{{$subcity->city_id}}" value="{{$subcity->id}}">{{$subcity->subcity_name}}</option>
                                @endforeach
                            </select>
                            <select class="select2 form-control" name="woreda_default" id="woreda_default">
                                <option selected disabled value=""></option>
                                <option data-w="main" value="-">-</option>
                                <option data-w="main" value="Woreda 01">Woreda 01</option>
                                <option data-w="main" value="Woreda 02">Woreda 02</option>
                                <option data-w="main" value="Woreda 03">Woreda 03</option>
                                <option data-w="main" value="Woreda 04">Woreda 04</option>
                                <option data-w="main" value="Woreda 05">Woreda 05</option>
                                <option data-w="main" value="Woreda 06">Woreda 06</option>
                                <option data-w="main" value="Woreda 07">Woreda 07</option>
                                <option data-w="main" value="Woreda 08">Woreda 08</option>
                                <option data-w="main" value="Woreda 09">Woreda 09</option>
                                <option data-w="main" value="Woreda 10">Woreda 10</option>
                                <option data-w="main" value="Woreda 11">Woreda 11</option>
                                <option data-w="main" value="Woreda 12">Woreda 12</option>
                                <option data-w="main" value="Woreda 13">Woreda 13</option>
                                <option data-w="main" value="Woreda 14">Woreda 14</option>
                            </select>
                            <input type="hidden" class="form-control mainforminp" name="recordId" id="recordId"/>
                            <input type="hidden" class="form-control mainforminp" name="CustomerCodeMode" id="CustomerCodeMode"/>
                            <input type="hidden" class="form-control mainforminp" name="CustomerOldCode" id="CustomerOldCode"/>
                            <input type="hidden" class="form-control" name="iswholesalebef" id="iswholesalebef"/>
                            <input type="hidden" class="form-control" name="unlimitflag" id="unlimitflag"/>
                            <input type="hidden" class="form-control mainforminp" name="totalcreditsales" id="totalcreditsales"/>
                            <input type="hidden" class="form-control" name="normalsales" id="normalsales" />
                            <input type="hidden" class="form-control" name="operationType" id="operationType" value="0" />
                            <input type="hidden" class="form-control" name="dprice" id="dprice" value="Retailer" />
                            <input type="hidden" class="form-control" name="transactionEdit" id="transactionEdit" value="{{ auth()->user()->can('Edit-Transactions') ? 1 : 0 }}" readonly />
                        </div>
                        
                        <button id="savebutton" type="button" class="btn btn-info">Save</button>  
                        <button id="closebuttona" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Registation Modal -->

    <!--Start Blacklist delete modal -->
    <div class="modal fade text-left" id="examplemodal-bldelete" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteBlacklistForm">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;">Are you sure you want to delete</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="id" id="blcustid">
                            <input type="hidden" placeholder="id" class="form-control" name="name" id="bldelcustname">
                            <span class="text-danger">
                                <strong id="uname-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleteblbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonf" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Blacklist delete Modal -->

    <!--Start Blacklist Registration Modal -->
    <div class="modal fade" id="blacklistInlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel334">Register Blacklist</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="BlacklistRegister">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <!-- Input Mask start -->
                        <section id="input-mask-wrapper">
                            <div class="col-md-12">
                                <div class="divider">
                                    <div class="divider-text">Basic Information</div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Name</label>
                                        <button id="searchCustomeropen" type="button"
                                            class="btn btn-icon btn-icon rounded-circle btn-flat-success btn-sm"
                                            onclick="OpenSearchCustomer()"><i data-feather='search'></i></button>
                                        <button id="searchCustomerclose" type="button"
                                            class="btn btn-icon btn-icon rounded-circle btn-flat-danger btn-sm"
                                            onclick="CloseSearchCustomer()"><i data-feather='search'></i></button>
                                        <input type="hidden" placeholder="customerid" class="form-control" name="id"
                                            id="blid" />
                                        <input type="text" placeholder="Customer Name" class="form-control" name="name"
                                            id="blname" onkeyup="cusNameCV();" autofocus />
                                        <div id="SearchCusNameDiv">
                                            <select name="CustomerName" id="blNameSearch" class="form-control">
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <span class="text-danger">
                                            <strong id="blname-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Customer ID</label>
                                        <input type="text" placeholder="Customer Id" class="form-control"
                                            name="CustomerId" id="blcode" onkeyup="customerIDFn();" />
                                        <span class="text-danger">
                                            <strong id="blid-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="tinDiv">
                                        <label strong style="font-size: 14px;">TIN</label>
                                        <input type="number" placeholder="TIN Number" class="form-control"
                                            name="TinNumber" id="BlTinNumber" onkeypress="return ValidateOnlyNum(event);"
                                            onkeyup="countTinChar(this)" ondrop="return false;" onpaste="return false;" />
                                        <span class="text-danger">
                                            <strong id="bltin-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="vatRegDiv">
                                        <label strong style="font-size: 14px;">VAT Registration No.</label>
                                        <input type="number" placeholder="VAT Registration Number" class="form-control"
                                            name="VatNumber" id="blVatNumber" onkeypress="return ValidateOnlyNum(event);"
                                            onkeyup="cusVATCV();" ondrop="return false;" onpaste="return false;" />
                                        <span class="text-danger">
                                            <strong id="blVatNumber-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="divider">
                                    <div class="divider-text">Address Information & Other Information</div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Phone Number</label>
                                        <input type="text" placeholder="Phone or Mobile Number" class="form-control"
                                            name="PhoneNumber" id="blPhoneNumber" onkeypress="return ValidatePhone(event);"
                                            onkeyup="cusPhoneCV()" />
                                        <span class="text-danger">
                                            <strong id="blPhoneNumber-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Office Phone Number</label>
                                        <input type="text" placeholder="Office Phone Number" class="form-control"
                                            name="OfficePhoneNumber" id="blOfficePhone"
                                            onkeypress="return ValidatePhone(event);" onkeyup="cusOffPhoneCV()" />
                                        <span class="text-danger">
                                            <strong id="blOfficePhoneNumber-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Email</label>
                                        <input type="text" placeholder="Email Address" class="form-control"
                                            name="EmailAddress" id="blEmailAddress" onkeyup="ValidateBlEmail(this);" />
                                        <span class="text-danger">
                                            <strong id="blemail-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Address</label>
                                        <input type="text" placeholder="Address" class="form-control" name="Address"
                                            id="blAddress" onkeyup="cusAddressv()" />
                                        <span class="text-danger">
                                            <strong id="blAddress-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Website</label>
                                        <input type="text" placeholder="Website" class="form-control" name="Website"
                                            id="blWebsite" onkeyup="ValidateBlWebsite(this);" />
                                        <span class="text-danger">
                                            <strong id="blWebsite-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Country</label>
                                        <div>
                                            <select class="select2 form-control" name="Country" id="blCountry"
                                                onchange="cusCountryVC()">
                                                @foreach ($counrtys as $cn)
                                                    <option value="{{ $cn->Name }}">{{ $cn->Name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <span class="text-danger">
                                            <strong id="blCountry-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Memo</label>
                                        <textarea type="text" placeholder="Write Memo here..." class="form-control"
                                            rows="3" name="Memo" id="blMemo" onkeyup="cusMemoV()"></textarea>
                                        <span class="text-danger">
                                            <strong id="blMemo-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                </div>
                            </div>
                    </div>
                    </section>
                    <!--  -->
                    <div class="modal-footer">
                        @can('Blacklist-Edit')
                            <button id="updateblcustomer" type="button" class="btn btn-info">Update</button>
                        @endcan
                        @can('Blacklist-Add')
                            <button id="savenewblbutton" type="button" class="btn btn-info">Save & New</button>
                            <button id="saveblbutton" type="button" class="btn btn-info">Save & Close</button>
                        @endcan
                        <button id="closeblbutton" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Registation Modal -->

    <!-- start manage mrc modal-->
    <div class="modal modal-slide-in event-sidebar fade fit-content" id="MRCRegModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="MRCRegModal" aria-hidden="true">
        <form id="MRCRegister">
            {{ csrf_field() }}
            <div class="modal-dialog sidebar-xl" style="width: 95%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title form_title" id="manage-mrc-title">Manage MRC</h5>
                        <div class="info_modal_title_lbl info_modal_title_lbl" style="text-align: center;padding-right:30px;"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scrdivhor scrollhor" style="overflow-y:auto;height:100vh;">
                        <div class="row mr-1 ml-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="width: 100%;overflow-x: auto;-webkit-overflow-scrolling: touch;margin: 0 -1rem;padding: 0 1rem;">
                                <table id="mrcDynamicTable" class="mt-0 rtable form_dynamic_table" style="width: 100%;min-width: 900px;">
                                    <thead>
                                        <tr style="text-align:center;">
                                            <th style="width:3%;">#</th>
                                            <th style="width:34%;" title="MRC Number">MRC No.<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:30%;">Remark</th>
                                            <th style="width:30%;">Status<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:3%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="background-color:#FFFFFF;padding: 0px 0px 0px 0px">
                                                <button type="button" name="mrc_btn" id="mrc_btn" class="btn btn-sm btn-light" style="color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF;padding: 4px 5px;font-weight:bold;"><i class="fa fa-plus fa-lg" aria-hidden="true" style="font-size: :14%;"></i></button>
                                            </th>
                                            <th colspan="5" style="background-color:#FFFFFF;border-color:#FFFFFF;"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <span class="text-danger">
                                    <strong class="errordatalabel" id="mrc-mng-error"></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: none;">
                            <input type="hidden" id="customerid" class="form-control" name="customerid" />
                        </div>
                        <button id="savemrcbtn" type="button" class="btn btn-info form_btn">Submit</button>
                        <button id="closebutton-mrc" type="button" class="btn btn-danger form_btn" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end manage mrc modal-->

    <!-- start manage document modal-->
    <div class="modal modal-slide-in event-sidebar fade fit-content" id="manageDocumentModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="manageDocumentModal" aria-hidden="true">
        <form id="ManageDocumentForm">
            <div class="modal-dialog sidebar-xl" style="width: 95%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title form_title" id="manage-document-title">Manage Documents</h5>
                        <div class="info_modal_title_lbl info_modal_title_lbl" style="text-align: center;padding-right:30px;"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scrdivhor scrollhor" style="overflow-y:auto;height:100vh;">
                        <div class="row mr-1 ml-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="width: 100%;overflow-x: auto;-webkit-overflow-scrolling: touch;margin: 0 -1rem;padding: 0 1rem;">
                                <table id="documentDynamicTable" class="mt-0 rtable form_dynamic_table" style="width: 100%;min-width: 900px;">
                                    <thead>
                                        <tr style="text-align:center;">
                                            <th style="width:3%;">#</th>
                                            <th style="width:13%;">Type<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:13%;">Contract/ Sign Date<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:13%;">Expiry Date</th>
                                            <th style="width:16%;">Document<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:16%;">Require Valid Contract<i class="fas fa-info-circle" aria-hidden="true" title="If set to 'Yes', the customer/supplier must have a valid contract to transact. If 'No', contract status is ignored."></i></th>
                                            <th style="width:13%;">Remark</th>
                                            <th style="width:10%;">Status<b style="color: red; font-size:16px;">*</b></th>
                                            <th style="width:3%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="background-color:#FFFFFF;padding: 0px 0px 0px 0px">
                                                <button type="button" name="docmnt_btn" id="docmnt_btn" class="btn btn-sm btn-light" style="color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF;padding: 4px 5px;font-weight:bold;"><i class="fa fa-plus fa-lg" aria-hidden="true" style="font-size: :14%;"></i></button>
                                            </th>
                                            <th colspan="6" style="background-color:#FFFFFF;border-color:#FFFFFF;"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <span class="text-danger">
                                    <strong class="errordatalabel" id="docmnt-doc-error"></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: none;">
                            <select class="select2 form-control" name="DocumentTypeDefault" id="DocumentTypeDefault">
                                <option selected disabled value=""></option>
                                @foreach ($doc_type_data as $doc_type)
                                <option value="{{ $doc_type->id }}">{{ $doc_type->LookupName }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" class="form-control" name="uploadRecDoc" id="uploadRecDoc" readonly="true">
                        </div>
                        <button id="uploadDocButton" type="submit" class="btn btn-info form_btn">Upload</button>
                        <button id="closebutton-doc" type="button" class="btn btn-danger form_btn" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end manage document modal-->

    <!--Start Info Modal -->
    <div class="modal fade text-left" id="blInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Black List Info</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="blInfoform">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Basic Information</h6>
                                            <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">ID</label></td>
                                                        <td><label id="blinfoId" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Name</label></td>
                                                        <td><label id="blinfoName" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Customer Category</label>
                                                        </td>
                                                        <td><label id="blinfocustomercategory" strong
                                                                style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Price Type</label>
                                                        </td>
                                                        <td><label id="blinfodefaultpayment" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">TIN No.</label></td>
                                                        <td><label id="blinfotinno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">VAT No.</label></td>
                                                        <td><label id="blinfovatno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">VAT (%)</label></td>
                                                        <td><label id="blinfovatp" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Witholding (%)</label>
                                                        </td>
                                                        <td><label id="blinfowitholdp" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Address Info & Other Info</h6>
                                            <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Phone Number</label></td>
                                                        <td><label id="blinfophoneno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Office Phone</label></td>
                                                        <td><label id="blinfoofficephoneno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Email Address</label>
                                                        </td>
                                                        <td><label id="blinfoemailaddress" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Address</label></td>
                                                        <td><label id="blinfoaddress" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Website</label></td>
                                                        <td><label id="blinfowebsite" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                    <tr>
                                                        <td><label strong style="font-size: 14px;">Country</label></td>
                                                        <td><label id="blinfocountry" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">MRC Numbers</h6>
                                            <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                        </div>
                                        <div class="card-body">
                                            <div class="text-center">
                                                <table id="blinfodetail"
                                                    class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                                    <thead>
                                                        <th>MRC Numbers</th>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="closebuttonk" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Info -->

    <!-- start credit history modal-->
    <div class="modal modal-slide-in event-sidebar fade fit-content" id="creditlistmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="manageDocumentModal" aria-hidden="true">
        <form id="CreditHistoryForm">
            <div class="modal-dialog sidebar-xl" style="width: 95%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title form_title" id="credit-history-title">Credit History</h5>
                        <div class="info_modal_title_lbl info_modal_title_lbl" style="text-align: center;padding-right:30px;"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scrdivhor scrollhor" style="overflow-y:auto;height:100vh;">
                        <div class="row mr-1 ml-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-1" style="width: 100%;overflow-x: auto;-webkit-overflow-scrolling: touch;margin: 0 -1rem;padding: 0 1rem;">
                                <table id="creditlistables" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 info_datatable mr-1" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="display: none;"></th>
                                            <th style="display: none;"></th>
                                            <th style="width:3%;">#</th>
                                            <th style="width:10%;">Point of Sales</th>
                                            <th style="width:10%;">Voucher Type</th>
                                            <th style="width:10%;" title="MRC Number">MRC No.</th>
                                            <th style="width:10%;" title="Document/ FS Number">Doc./ FS No.</th>
                                            <th style="width:10%;" title="Invoice/ Reference Number">Invoice/ Ref. No.</th>
                                            <th style="width:10%;">Invoice Date</th>
                                            <th style="width:10%;">Due Date</th>
                                            <th style="width:10%;">Settle Date</th>
                                            <th style="width:10%;">Remaining Day</th>
                                            <th style="width:7%;">Point</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table table-sm"></tbody>
                                </table>
                            </div>
                            <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 col-12"></div>
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12" style="text-align: right;margin: 0 -1rem;padding: 0 1rem;">
                                <table class="rtable" style="width: 100%">
                                    <tr">
                                        <td style="padding:0.25rem" id="totalscorelbl">Total Point</td>
                                        <td style="padding:0.25rem;text-align:left" id="totalscore"></td>
                                    </tr>
                                    <tr>
                                        <td style="padding:0.25rem" id="creditscorelbl">Credit Score</td>
                                        <td style="padding:0.25rem;text-align:left" id="creditscore"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="closebutton-credit" type="button" class="btn btn-danger form_btn" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end credit history modal-->

    @include('layout.universal-component')
@endsection

@section('scripts')
    <script type="text/javascript">
        var gblIndex = 0;
        var customerlist = "";
        var errorcolor = "#ffcccc";
        var currentdate = $('#currentdateval').val();
        var contract_ids = [250,251,252];
        var j = 0;
        var i = 0;
        var m = 0;
        var x3 = 0;
        var y3 = 0;
        var z3 = 0;
        $(function() {
            customerCodeSection = $('#customer_code_div');
            customerTINSection = $('#customer_tin_div');
            customerVATSection = $('#customer_vat_div');
        });

        function closecredithistorymodal() {
            $('#creditlistmodal').modal('hide');
        }

        function showcreditlog(param) {
            var cname='';
            var recordId=-1;
            var tinumberifo='';
            switch (param) {
                case 'edit':
                    recordId=$("#recordId").val();
                    cname=$('#name').val();
                    tinumberifo=$('#TinNumber').val();
                    break;
                default:
                    recordId=$("#statusid").val();
                    cname=$('#cusinfoName').text();
                    tinumberifo=$('#cusinfotinno').text();
                    break;
            }
            $.ajax({
                type: "GET",
                url: "{{ url('checkdataexist') }}/"+recordId,
                beforeSend: function () { 
                    blockPage(cardSection, "Fetching credit history...");
                },
                error: function () { 
                    unblockPage(cardSection);
                },
                success: function (response) {
                    switch (response.exist) {
                        case true:
                            listofcreditdatables(recordId,cname,tinumberifo);
                            break;
                        default:
                            toastrMessage('error','The customer doess not have credit history', 'Error');
                            unblockPage(cardSection);
                            break;
                    }
                }
            });
        }

        function listofcreditdatables(recordId,cname,tinumberifo){
            $('#creditlistables').DataTable({
                destroy:true,
                processing: true,
                serverSide: false,
                paging: false,
                info:false,
                searchHighlight: true,
                searching: true,
                "order": [[ 0, "asc" ]],
                language: { 
                    search: '', 
                    searchPlaceholder: "Search here"
                },
                autoWidth: false,
                deferRender: true,
                dom: "<'row'<'col-sm-6 col-md-6 col-6 ml-0'f><'col-sm-6 col-md-6 col-6 mt-2 d-flex justify-content-end expand-collapse-class'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    type: 'GET',
                    url: "{{ url('showcreditlog') }}/"+recordId,
                    // beforeSend: function () { 
                    //     blockPage(cardSection, "Fetching credit history...");
                    // },
                    error: function () { 
                        unblockPage(cardSection);
                    },
                },
                columns: [
                    { data: 'id', name: 'id','visible': false},
                    { data: 'sale_id', name: 'sale_id','visible': false},
                    { data: 'DT_RowIndex',width:'3%'},
                    { data: 'Name', name: 'Name',width:'10%'},
                    { data: 'VoucherType', name: 'VoucherType',width:'10%'},
                    { data: 'CustomerMRC', name: 'CustomerMRC',width:'10%'},
                    { data: 'VoucherNumber', name: 'VoucherNumber',width:'10%'},
                    { data: 'invoiceNo', name: 'invoiceNo',width:'10%'},
                    { data: 'salesdate', name: 'salesdate',width:'10%'},
                    { data: 'settlementexpiredate', name: 'settlementexpiredate',width:'10%'},
                    { data: 'setlementdate', name: 'setlementdate',width:'10%'},
                    { data: 'dayremain', name: 'dayremain',width:'10%'},
                    { data: 'scores', name: 'scores',width:'7%'},
                ],
                columnDefs: [{
                    targets: 6,
                    orderable:false,
                    render: function(data, type, row, meta){
                        var anchor = `<a class="enVoice" href="javascript:void(0)" data-link="/salereport/'${row.id}"  data-id="${row.id}" data-original-title="" title="Check Invoice" style="text-decoration:underline;"><span>${data}</span></a>`;
                        return anchor;
                    }
                }],
                footerCallback: function (row, data, start, end, display) {
                    let api = this.api();
                    // Remove the formatting to get integer data for summation
                    let intVal = function (i) {
                        return typeof i === 'string'
                            ? i.replace(/[\$,]/g, '') * 1
                            : typeof i === 'number'
                            ? i
                            : 0;
                    };
                    var columnData = api.column(12).data();
                    var row = columnData.count();
                    // Total over all pages
                    total = api
                        .column(12)
                        .data()
                        .reduce((a, b) => intVal(a) + intVal(b), 0);
                        var totalscore = parseFloat(row)*10;
                        var score = (total * 10) / totalscore;
                    // Total over this page
                    var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                    if(parseFloat(total) >= 0){
                        $("#totalscorelbl").html("<a style='text-align: right;color:#1cc88a;font-weight:bold;'>Total Point</a>");
                        $("#creditscorelbl").html("<a style='text-align: right;color:#1cc88a;font-weight:bold;'>Credit Score</a>");
                        $('#totalscore').html(`<a style='color:#1cc88a;font-weight:bold;'>${numberendering(total)} / ${totalscore}</a>`);
                        $('#creditscore').html(`<a style='color:#1cc88a;font-weight:bold;'>${numberendering(score)} / 10</a>`);
                    } 
                    else{
                        $("#totalscorelbl").html(`<a style='text-align: right;color:red;font-weight:bold;'>Total Point</a>`);
                        $("#creditscorelbl").html(`<a style='text-align: right;color:red;font-weight:bold;'>Credit Score</a>`);
                        $('#totalscore').html(`<a style='color:red;font-weight:bold;'>${numberendering(total)} / ${totalscore}</a>`);
                        $('#creditscore').html(`<a style='color:red;font-weight:bold;'>${numberendering(score)} / 10</a>`);
                    }
                },
                "initComplete": function(settings, json) {
                    unblockPage(cardSection);
                    $('#creditlistmodal').modal('show');
                },
            });
        }

        $('body').on('click', '.enVoice', function () {
            var id = $(this).data('id');
            var link=$(this).data('link');
            window.open(link, 'Sale Report', 'width=1200,height=800,scrollbars=yes');
        });

        function resetFormFn(){
            $('#Sector').val(null).select2({
                placeholder: "Select sector here",
            });

            $('#VatType').val(0).select2({
                placeholder: "Select vat deduction here",
            });

            $('#Witholding').val(0).select2({
                placeholder: "Select withholding deduction here",
            });

            $('#ActiveStatus').val("Active").select2({
                placeholder: "Select status here",
                minimumResultsForSearch: -1
            });

            $('#Country').val("--").select2({
                placeholder: "Select country here",
            });

            $('#city-dd').empty().select2({
                placeholder: "Select country first",
            });

            $('#subcity-dd').empty().select2({
                placeholder: "Select city first",
            });

            $('#Woreda').empty().select2({
                placeholder: "Select subcity first",
            });

            $('#AssignedPurchasePerson').val(null).select2({
                placeholder: "Select assigned purchase person here",
            });

            $('#PaymentType').val("Cash").select2({
                placeholder: "Select payment type here",
                minimumResultsForSearch: -1
            });

            $('#PaymentTerm').val(null).select2({
                placeholder: "Select payment term here",
            });

            $('#Activity').val(null).select2({
                placeholder: "Select activity here",
            });

            $('#AssignedSalesPerson').val(null).select2({
                placeholder: "Select assigned sales person here",
            });

            $('#DefaultPrice').val("Retailer").select2({
                placeholder: "Select price type here",
            });

            $('#IsAllowedCreditSales').val("Not-Allowed").select2({
                placeholder: "Select credit sales here",
                minimumResultsForSearch: -1
            });

            $('input[name="entity_cs"]').prop('checked', false);
            $('input[id="entity_company"]').prop('checked', true);
            $('input[name="CustomerCategory[]"]').prop('checked', false);
            $('input[name="is_foreigner"]').prop('checked', false);

            $('.default_hidden_div').hide();
            $('.price_type_rule_div').hide();
            $('.major-tab-form').hide();

            $('.mainforminp').val("");
		    $('.errordatalabel').html("");
            $('.tradename_info_div').html("");
            $('#EmailAddress').removeClass('is-invalid');
            cusSuppTabMgtFn();
            unlockContainerFn();
        }

        function cusSuppTabMgtFn() {
            $(".tab-title").removeClass("active");
            $(".tab-view").removeClass("active");

            $(".active-tab-title").addClass("active");
            $(".active-tab-view").addClass("active");
        }

        function cusSuppTabMgtInfoFn() {
            $(".info-tab-title").removeClass("active");
            $(".info-tab-view").removeClass("active");

            $(".info-active-tab-title").addClass("active");
            $(".info-active-tab-view").addClass("active");
        }

        function cusSuppActiveMRCTabFn(){
            $("#info-mrc-tab").addClass("active");
            $("#info-mrc-view").addClass("active");
        }

        function cusSuppActiveDocTabFn(){
            $("#info-document-tab").addClass("active");
            $("#info-document-view").addClass("active");
        }

        $('input[name="entity_cs"]').on('change', function() {
            $('#entity_cs_error').html("");
        });

        $('input[name="CustomerCategory[]"]').on('change', function() {
            var selected_category = [];

            $('input[name="CustomerCategory[]"]:checked').each(function() {
                selected_category.push($(this).val());
            });
            selected_category = selected_category.join('&');
            $('.major-tab-form').hide();

            if(selected_category == "Customer"){
                $('.form-sales-tab').show();
            }
            else if(selected_category == "Supplier"){
                $('.form-purchase-tab').show();
            }
            else if(selected_category == "Customer&Supplier"){
                $('.major-tab-form').show();
            }
            else{
                $('.major-tab-form').hide();
                cusSuppTabMgtFn();
                resetPurchaseSalesTabFn();
            }
            $('#cuscategory-error').html("");
        });

        function resetPurchaseSalesTabFn(){
            $('#AssignedPurchasePerson').val(null).select2({
                placeholder: "Select assigned purchase person here",
            });

            $('#PaymentType').val("Cash").select2({
                placeholder: "Select payment type here",
                minimumResultsForSearch: -1
            });

            $('#PaymentTerm').val(null).select2({
                placeholder: "Select payment term here",
            });

            $('#Activity').val(null).select2({
                placeholder: "Select activity here",
            });

            $('#AssignedSalesPerson').val(null).select2({
                placeholder: "Select assigned sales person here",
            });
            
            $('#DefaultPrice').val("Retailer").select2({
                placeholder: "Select price type here",
            });

            $('#IsAllowedCreditSales').val("Not-Allowed").select2({
                placeholder: "Select credit sales here",
                minimumResultsForSearch: -1
            });

            $('.payment_term_div').hide();
            $('.price_type_rule_div').hide();
            $('.credit_sales_config_div').hide();

            $('.purchase_error').html("");
            $('.sales_error').html("");
        }

        $('input[name="is_foreigner"]').on('change', function() {
            $('#is-foreigner-error').html("");
            $('#tin-error').html("");
        });

        $('.email_validation').on('input', function () {
            const email = $(this).val().trim();

            const isValid = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);

            $(this).toggleClass('is-invalid', email !== '' && !isValid);
        });
        
        function emailAddressFn(){
            var email = $('#EmailAddress').val();
            if(email == "" || email == null){
                $('#EmailAddress').removeClass('is-invalid');
            }
            $('#email-error').html("");
        }

        function deleteCustomerFn(id) {
            Swal.fire({
                title: warning_title,
                text: delete_record_text1,
                icon: warning_icon,
                showCloseButton: true,
                showCancelButton: true,
                allowOutsideClick: false,
                confirmButtonText: 'Delete',
                cancelButtonText: 'Close',
                customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function(result) {
                if (result.value) {
                    Swal.close();

                    setTimeout(function() {
                        deleteCustomerSupplierFn(id);
                    }, 200);
                } else if (result.dismiss === Swal.DismissReason.cancel) {}
            });
        }

        function deleteCustomerSupplierFn(recordId){
            $.ajax({
                url: '/deleteCustomer/'+recordId,
                type: 'DELETE',
                beforeSend: function() { 
                   blockPage(cardSection,'Deleting customer and/or supplier...');
                },
                success: function(data) {
                    if(data.errors){
                        toastrMessage('error',"This record cannot be deleted because it is currently linked to other entries.","Error");
                        unblockPage(cardSection);
                    }
                    else if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                        unblockPage(cardSection);
                    }
                    else if(data.success){
                        toastrMessage('success',"Successful","Success");
                        refreshtbl();
                        $("#cusInfoModal").modal('hide');
                    }
                }
            });
        }

        function generateCusCodeFn() {
            var old_code = $("#CustomerOldCode").val();
            if (old_code == "") {
                manageCustomerCodeFn();
            } else {
                $("#Code").val(old_code);
                $("#CustomerCodeMode").val("Generated");
            }
            $('#id-error').html("");
        }

        function manageCustomerCodeFn() {
            $.ajax({
                url: '/getCustomerCode',
                type: 'GET',
                beforeSend: function() {
                    blockPage(customerCodeSection, "Generating ID...");
                },
                success: async function(data) {
                    await getCustomerCodeFn(data);
                    unblockPage(customerCodeSection);
                },
                error: function() {
                    unblockPage(customerCodeSection);
                },
            });
        }

        function getCustomerCodeFn(data) {
            var code_mode = data.ctype;
            if(parseInt(code_mode) == 1){
                $("#Code").val(data.cuscode);
                $("#CustomerOldCode").val("");
                $("#CustomerCodeMode").val("Generated");
                $("#generate_customer_code").show();
            }
            else if(parseInt(code_mode) == 0){
                $("#Code").val("");
                $("#CustomerOldCode").val("");
                $("#CustomerCodeMode").val("Manual");
                $("#generate_customer_code").hide();
            }
        }

        function customerIDFn() {
            var customer_code = $("#Code").val().trim();
            var customer_old_code = $("#CustomerOldCode").val().trim();
            if(customer_code === customer_old_code){
                $("#CustomerCodeMode").val("Generated");
            }
            else{
                $("#CustomerCodeMode").val("Manual");
            }
            $('#id-error').html("");
        }

        function cusNameCV() {
            $('#name-error').html("");
            $('#mname-error').html("");
            $('#blname-error').html("");
        }

        function sectorFn() {
            $('#sector-error').html("");
        }
        
        function cusCatCV() {
            $('#cuscategory-error').html("");
        }

        function cusVATCV() {
            $('#VatNumber-error').html("");
            $('#tradename_container_vat').html("");
        }

        function cusVATDedCV() {
            $('#VatDeduct-error').html("");
        }

        function minPurAmount() {
            $('#minpuramount-error').html("");
        }

        function cusWithDedCV() {
            $('#WitholdDeduct-error').html("");
        }

        function creditLimitPeriodVal() {
            $('#creditlimitperiod-error').html("");
        }

        function creditLimitVal() {
            $('#creditlimit-error').html("");
        }

        function cusMemoV() {
            $('#Memo-error').html("");
            $('#blMemo-error').html("");
        }

        function customerstatusCV() {
            $('#status-error').html("");
        }

        function cusReasonV() {
            $('#Reason-error').html("");
        }

        function cusPhoneCV() {
            $('#PhoneNumber-error').html("");
            $('#blPhoneNumber-error').html("");
        }

        function cusOffPhoneCV() {
            $('#OfficePhoneNumber-error').html("");
            $('#blOfficePhoneNumber-error').html("");
        }

        $('#Country').on('change', function() {
            var country_name = $(this).val();
            $('#city-dd').empty();
            var default_data = `<option selected disabled value=""></option>`;
            if(country_name == "Ethiopia"){
                var city_data = $("#city_default > option").clone();
                $('#city-dd').append(city_data);
                $('#city-dd').append(default_data);
                $('#city-dd').select2({placeholder: "Select city here"});
            }
            else{
                $('#city-dd').append(default_data);
                $('#city-dd').select2({placeholder: "City not found",minimumResultsForSearch: -1});
                $('#subcity-dd').empty().append(default_data).select2({placeholder: "subcity not found",minimumResultsForSearch: -1});
                $('#Woreda').empty().append(default_data).select2({placeholder: "Woreda not found",minimumResultsForSearch: -1});
            }
            $('#Country-error').html("");
        });

        $('#city-dd').on('change', function() {
            var cityval = $('#city-dd').val();
            var subdef = `<option selected disabled value=""></option>`;
            var default_subcity = `<option value="13">-</option>`;
            var subopt = $("#subcitycbx > option").clone();
            $('#subcity-dd').empty();
            $('#subcity-dd').append(subopt);
            $(`#subcity-dd option[data-city!="${cityval}"]`).remove();  
            $('#subcity-dd').append(default_subcity);
            $('#subcity-dd').append(subdef);
            $('#subcity-dd').select2
            ({
                placeholder: "Select subcity here",
                dropdownCssClass : 'cusprop',
            });
            $('#city-error').html("");
        });

        function clearSubcityError() {
            var sub_city = $('#subcity-dd').val();
            var opt_data = "";
            var default_opt = `<option selected disabled value=""></option>`;
            var default_woreda = `<option selected value="-">-</option>`;
            var woreda_data = $("#woreda_default > option").clone();
            $('#Woreda').empty();
            $('#Woreda').append(woreda_data);
            $(`#Woreda option[data-w!="${opt_data = sub_city == 13 ? "default" : "main"}"]`).remove();
            $('#Woreda').append(sub_city == 13 ? default_woreda : default_opt);
            $('#Woreda').select2
            ({
                placeholder: "Select woreda here",
            });
            $('#subcity-error').html("");
        }

        function clearWoredaError() {
            $('#Woreda-error').html("");
        }

        function housenoFn() {
            $('#houseno-error').html("");
        }

        function cusAddressv() {
            $('#Address-error').html("");
            $('#blAddress-error').html("");
        }

        function assignedPurchasePersonFn() {
            $('#assigned_purchase-error').html("");
        }

        function paymentTypeFn() {
            var payment_type = $('#PaymentType').val();
            $('#PaymentTerm').val(null).select2({
                placeholder: "Select payment term here",
            });
            $('.payment_term_div').hide();
            if(payment_type == "Credit"){
                $('.payment_term_div').show();
            }

            $('#payment_term-error').html("");
            $('#payment_type-error').html("");
        }

        function paymentTermFn() {
            $('#payment_term-error').html("");
        }

        function activityFn() {
            $('#activity-error').html("");
        }

        function assignedSalesPersonFn() {
            $('#assigned_sales-error').html("");
        }

        function getTradeNameFn(tin){
            var cus_tin;
            var cus_id;
            $.ajax({ 
                url: '/fetchTradeName', 
                type: 'POST',
                data:{
                    cus_tin:tin,
                    cus_id:$('#recordId').val(),
                },
                beforeSend: function() {
                    blockPage(customerTINSection, `Fetching trade name data...`);
                },
                success: async function(data) {
                    await getTradeNameListFn(data);
                    unblockPage(customerTINSection);
                },
                error: function () { 
                    unblockPage(customerTINSection);
                },
            });
        }

        function getTradeNameListFn(data){
            var tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_data, function(key, value) {
                tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            tradename += `</div></div>`;
            $('#tradename_container_tin').html(tradename);
        }

        function cusTinFn(){
            $('#tin-error').html("");
            $('#tradename_container_tin').html("");
        }

        function getTrNameTINFn(ele){
            var tin = $('#TinNumber').val();
            if(tin != ""){
                getTradeNameFn(tin);
            }
        }

        function getTradeNameVATFn(vat){
            var cus_vat;
            var cus_id;
            $.ajax({ 
                url: '/fetchTradeNameVAT', 
                type: 'POST',
                data:{
                    cus_vat:vat,
                    cus_id:$('#recordId').val(),
                },
                beforeSend: function() {
                    blockPage(customerVATSection, `Fetching trade name data...`);
                },
                success: async function(data) {
                    await getTradeNameListVATFn(data);
                    unblockPage(customerVATSection);
                },
                error: function () { 
                    unblockPage(customerVATSection);
                },
            });
        }
        
        function getTradeNameListVATFn(data){
            var tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_data, function(key, value) {
                tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            tradename += `</div></div>`;
            $('#tradename_container_vat').html(tradename);
        }

        function getTrNameVATFn(ele){
            var vat = $('#VatNumber').val();
            if(vat != ""){
                getTradeNameVATFn(vat);
            } 
        }

        function removeMrcNameValidation() {
            $('#muname-error').html("");
        }
        
        //------Manage MRC Start-------
        function addMRCFn(id) {
            $.ajax({
                url: '/showmrc/'+id,
                type: 'GET',
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching mrc numbers...');
                },
                error: function() {
                    unblockPage(cardSection);
                },
                success:async function(data) {
                    $("#mrcDynamicTable > tbody").empty();
                    await getMRCNumberListFn(data);
                    unblockPage(cardSection);
                }
            });

            $('#savemrcbtn').text('Submit');
            $('#savemrcbtn').prop("disabled", false);
            $('#customerid').val(id);
            $('#MRCRegModal').modal('show');
        }

        function getMRCNumberListFn(data){
            $.each(data.customer_mrc_data, function(key, value) {
                ++i;
                ++m;
                ++j;
                $("#mrcDynamicTable > tbody").append(`<tr id="rowind${m}">
                    <td style="font-weight:bold;width:3%;text-align:center;">${j}</td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][currentid]" id="currentid${m}" class="currentid form-control" readonly="true" style="font-weight:bold;" value="${value.id}"/></td>
                    <td style="width:34%;"><input type="text" name="row[${m}][MrcNumber]" placeholder="Enter mrc number here" id="MrcNumber${m}" class="MrcNumber form-control numeral-mask" onkeyup="mrcNumberFn(this)" onblur="checkMRCNumFn(this)" ondblclick="releaseMRCFn(this)" readonly value="${value.MRCNumber}"/></td>
                    <td style="width:30%;"><input type="text" name="row[${m}][Remark]" placeholder="Enter remark here" id="Remark${m}" class="Remark form-control" onkeyup="remarkFn(this)" value="${(value.remark == null || value.remark == "") ? "" : value.remark}"/></td>
                    <td style="width:30%;"><select id="Status${m}" class="select2 form-control Status" name="row[${m}][Status]" onchange="statusFn(this)"></select></td>
                    <td style="width:3%;text-align:center;"><button type="button" id="removebtn${m}" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF;display:none;"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                </tr>`);

                var selected_status = `<option selected value="${value.ActiveStatus}">${value.ActiveStatus}</option>`;
                var status_option = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
                $(`#Status${m}`).append(status_option);
                $(`#Status${m} option[value="${value.ActiveStatus}"]`).remove();
                $(`#Status${m}`).append(selected_status).select2({minimumResultsForSearch: -1});

                if(parseInt(value.mrc_count) > 0){
                    $(`#removebtn${m}`).remove();
                }
                else if(parseInt(value.mrc_count) == 0){
                    $(`#removebtn${m}`).show();
                }
            });
            renumberRows();
        }

        $("#mrc_btn").click(function() {
            ++i;
            ++m;
            ++j;
            var lastrowcount = $('#mrcDynamicTable > tbody > tr:last').find('td').eq(1).find('input').val();
            var mrc_num = $(`#MrcNumber${lastrowcount}`).val();

            if(mrc_num !== undefined && mrc_num == ""){
                $(`#MrcNumber${lastrowcount}`).css('background-color',errorcolor);
                toastrMessage('error',"Please insert valid data on highlighted field","Error");
            }
            else{
                $("#mrcDynamicTable > tbody").append(`<tr id="rowind${m}">
                    <td style="font-weight:bold;width:3%;text-align:center;">${j}</td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][currentid]" id="currentid${m}" class="currentid form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="width:34%;"><input type="text" name="row[${m}][MrcNumber]" placeholder="Enter mrc number here" id="MrcNumber${m}" class="MrcNumber form-control numeral-mask" onkeyup="mrcNumberFn(this)" onblur="checkMRCNumFn(this)"/></td>
                    <td style="width:30%;"><input type="text" name="row[${m}][Remark]" placeholder="Enter remark here" id="Remark${m}" class="Remark form-control" onkeyup="remarkFn(this)"/></td>
                    <td style="width:30%;"><select id="Status${m}" class="select2 form-control Status" name="row[${m}][Status]" onchange="statusFn(this)"></select></td>
                    <td style="width:3%;text-align:center;"><button type="button" id="removebtn${m}" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                </tr>`);

                var statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
                $(`#Status${m}`).append(statusopt).select2({
                    placeholder: "Select status here",
                    minimumResultsForSearch: -1
                });
                renumberRows();
            }
        });

        $("#savemrcbtn").click(function() {
            var registerForm = $("#MRCRegister");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/savemrc',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    blockPage(cardSection, `Submitting mrc number...`);
                    $('#savemrcbtn').text('Submitting...');
                    $('#savemrcbtn').prop("disabled", true);
                },
                error: function () { 
                    unblockPage(cardSection);
                },
                success:async function(data) {
                    await submitMRCDataFn(data);
                    unblockPage(cardSection);
                },
            });
        });

        function submitMRCDataFn(data){
            if (data.errorv2) {
                $('#mrcDynamicTable > tbody > tr').each(function(index) {
                    let k = $(this).find('.vals').val()
                    var status = $(`#Status${k}`).val();
                    var mrc_number = $(`#MrcNumber${k}`).val();

                    if (status == null || status == "") {
                        $(`#select2-Status${k}-container`).parent().css('background-color', errorcolor);
                    }
                    if (($(`#MrcNumber${k}`).val()) != undefined) {
                        if (mrc_number == "" || mrc_number == null) {
                            $(`#MrcNumber${k}`).css("background", errorcolor);
                        }
                    }
                });
                $('#savemrcbtn').text('Submit');
                $('#savemrcbtn').prop("disabled", false);
                toastrMessage('error', "Please fill all highlighted required fields", "Error");
                unblockPage(cardSection);
            }
            else if (data.dberrors) {
                $('#savemrcbtn').text('Submit');
                $('#savemrcbtn').prop("disabled", false);
                toastrMessage('error', "Please contact administrator", "Error");
                unblockPage(cardSection);
            } 
            else if (data.emptyerror) {
                $('#savemrcbtn').text('Submit');
                $('#savemrcbtn').prop("disabled", false);
                toastrMessage('error', "You should add atleast one mrc number", "Error");
                unblockPage(cardSection);
            } 
            else if (data.success) {
                toastrMessage('success',"Successful","Success");
                createCustomerInfoFn(data.rec_id);
                refreshtbl();

                $(".info-tab-title").removeClass("active");
                $(".info-tab-view").removeClass("active");

                $("#cus-sup-info-others-tab").addClass("active");
                $("#cus-sup-info-others-view").addClass("active");

                $("#info-mrc-tab").addClass("active");
                $("#info-mrc-view").addClass("active");

                $("#MRCRegModal").modal('hide');
            }
        }

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
            renumberRows();
            --i;
        });

        function renumberRows() {
            $('#mrcDynamicTable > tbody > tr').each(function(index,el) {
                $(this).children('td').first().text(index += 1);
            });
        }

        function mrcNumberFn(ele) {
            var cid = $(ele).closest('tr').find('.vals').val();
            $(`#MrcNumber${cid}`).css("background", "white");
        }

        function remarkFn(ele) {
            var cid = $(ele).closest('tr').find('.vals').val();
            $(`#Remark${cid}`).css("background", "white");
        }

        function statusFn(ele) {
            var cid = $(ele).closest('tr').find('.vals').val();
            $(`#select2-Status${cid}-container`).parent().css({"background":"white","position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
        }

        function checkMRCNumFn(ele){
            var cid = $(ele).closest('tr').find('.vals').val();
            var mrc_no = $(`#MrcNumber${cid}`).val();
            var current_id = $(`#currentid${cid}`).val();
            current_id = (current_id == null || current_id == "") ? 0 : current_id;
            var values = [];
            var hasDuplicate = false;
            $('input.MrcNumber').each(function() {
                var val = $(this).val().trim().toLowerCase();
                if (val && values.includes(val)) {
                    hasDuplicate = true;
                    return false; // Stop checking
                }
                values.push(val);
            });

            if (hasDuplicate) {
                $(`#MrcNumber${cid}`).val("");
                $(`#MrcNumber${cid}`).css("background",errorcolor);
                toastrMessage('error',"MRC number already exist","Error");
                return false;
            }

            if(mrc_no != "" && !hasDuplicate){
                getMRCNameFn(mrc_no,current_id,cid);
            }
        }

        function getMRCNameFn(mrc_no,current_id,cid){
            var cus_mrc;
            var mrc_id;
            $.ajax({ 
                url: '/fetchMRCNumber', 
                type: 'POST',
                data:{
                    cus_mrc:mrc_no,
                    mrc_id:current_id,
                },
                beforeSend: function() {
                    blockPage(cardSection, `Checking availability...`);
                },
                success: async function(data) {
                    await checkDuplicateMRCFn(data,cid);
                    unblockPage(cardSection);
                },
                error: function () { 
                    unblockPage(cardSection);
                },
            });
        }

        function checkDuplicateMRCFn(data,cid){
            if(data.exists){
                $(`#MrcNumber${cid}`).val("");
                $(`#MrcNumber${cid}`).css('background-color',errorcolor);
                toastrMessage('error',"MRC number already exist","Error");
            }
        }

        function releaseMRCFn(ele){
            var cid = $(ele).closest('tr').find('.vals').val();
            $(`#MrcNumber${cid}`).prop('readonly', false);
        }
        //------Manage MRC End---------

        //------Manage documentation start------
        function openDocumentUploadFn(rec_id) {
            var customer_id = null;
            var default_date = "1900-01-01";
            $.ajax({
                url: '/fetchCustomerDoc',
                type: 'POST',
                data: {
                    customer_id: rec_id,
                },
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching documents...');
                },
                complete: function() {
                    unblockPage(cardSection);
                },
                success: function(data) {
                    $("#documentDynamicTable > tbody").empty();
                    $.each(data.document_data, function(key, value) {
                        ++y3;
                        ++z3;
                        ++x3;
                        $("#documentDynamicTable > tbody").append(`<tr id="docrowtr${z3}">
                            <td style="font-weight:bold;width:3%;text-align:center;">${x3}</td>
                            <td style="display:none;"><input type="hidden" name="docrow[${z3}][docvals]" id="docvals${z3}" class="docvals form-control" readonly="true" style="font-weight:bold;" value="${z3}"/></td>
                            <td style="width:13%;"><select id="document_type${z3}" class="select2 form-control document_type" onchange="docTypeFn(this)" name="docrow[${z3}][document_type]"></select></td>
                            <td style="width:13%;"><input type="text" id="upload_date${z3}" name="docrow[${z3}][upload_date]" class="form-control upload_date${z3}" value="${value.date}" placeholder="YYYY-MM-DD" readonly onchange="uploadDateFn(this)"/></td>
                            <td style="width:13%;"><input type="text" id="expiry_date${z3}" name="docrow[${z3}][expiry_date]" class="form-control expiry_date${z3}" value="${value.date}" placeholder="YYYY-MM-DD" onchange="expiryDateFn(this)"/></td>
                            <td style="width:16%;">
                                <div class="input-group">
                                    <input class="form-control fileuploads" type="file" id="doc_upload${z3}" name="docrow[${z3}][doc_upload]" onchange="docmntUploadFn(this)" accept=".jpg, .jpeg, .png,.pdf" style="width:80%;">
                                    <button type="button" id="doc_view${z3}" class="btn btn-light btn-sm doc_view view-doc" onclick="previewDocFn(this,'doc')" style="color:#00cfe8;background-color:#FFFFFF;border-color:#FFFFFF;padding: 1px 1px;width:15%;" title="Open uploaded document"><i class="fas fa-eye fa-lg" aria-hidden="true"></i></button>
                                    <input type="hidden" class="form-control" value="${value.doc_name}" name="docrow[${z3}][documents]" id="documents${z3}"/>
                                    <input type="hidden" class="form-control" value="${value.doc_name}" name="docrow[${z3}][doc_upload_hidden]" id="doc_upload_hidden${z3}"/>
                                    <input type="hidden" class="form-control" value="${value.actual_file_name}" name="docrow[${z3}][doc_actual_name]" id="doc_actual_name${z3}"/>
                                <div>
                            </td>
                            <td style="width:16%;"><select id="require_valid_status${z3}" class="select2 form-control require_valid_status" name="docrow[${z3}][require_valid_status]" onchange="reqValidContractFn(this)"></select></td>
                            <td style="width:13%;"><input type="text" name="docrow[${z3}][doc_remark]" id="cont_remark${z3}" class="cont_remark form-control" value="${value.remark == "" || value.remark == null ? "" : value.remark}" placeholder="Enter remark here"/></td>
                            <td style="width:10%;"><select id="doc_status${z3}" class="select2 form-control doc_status" name="docrow[${z3}][doc_status]"></select></td>
                            <td style="width:3%;text-align:center;"></td>
                        </tr>`);

                        var default_document_type = `<option selected value="${value.document_type}">${value.doc_type}</option>`;
                        var default_allow_expiry = `<option selected value="${value.allow_trade_with_expiry}">${value.allow_trade_with_expiry}</option>`;
                        var req_valid_contract = '<option value="Yes">Yes</option><option value="No">No</option>';

                        var doc_type_opt = $("#DocumentTypeDefault > option").clone();
                        $(`#document_type${z3}`).append(doc_type_opt);
                        $(`#document_type${z3} option[value="${value.document_type}"]`).remove();
                        $(`#document_type${z3}`).append(default_document_type);
                        $(`#document_type${z3}`).select2({dropdownCssClass:'cusprop'});

                        var statusdefopt = `<option selected value="${value.status}">${value.status}</option>`;
                        var current_date = new Date(currentdate);
                        var expiry_date = new Date(value.expiry_date);

                        var statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
                        if(current_date > expiry_date && (contract_ids.includes(Number(value.document_type)))){
                            statusopt = '<option value="Expired">Expired</option>';
                        }
                        $(`#doc_status${z3}`).append(statusopt);
                        $(`#doc_status${z3} option[value="${value.status}"]`).remove();
                        $(`#doc_status${z3}`).append(statusdefopt).select2({minimumResultsForSearch: -1});

                        if (contract_ids.includes(Number(value.document_type))){
                            $(`#require_valid_status${z3}`).append(req_valid_contract);
                            $(`#require_valid_status${z3} option[value="${value.allow_trade_with_expiry}"]`).remove();

                            flatpickr(`#expiry_date${z3}`, {
                                dateFormat: 'Y-m-d',
                                allowInput: true,
                                clickOpens: true,
                                minDate: value.date
                            });
                        }
                        else{
                            flatpickr(`#expiry_date${z3}`, {
                                dateFormat: 'Y-m-d',
                                allowInput: false,
                                clickOpens: false
                            });
                        }

                        $(`#require_valid_status${z3}`).append(default_allow_expiry).select2({
                            placeholder: "Select option here",
                            minimumResultsForSearch: -1
                        });

                        flatpickr(`#upload_date${z3}`,{
                            dateFormat: 'Y-m-d',
                            allowInput: true,
                            clickOpens: true,
                            minDate: default_date,
                            maxDate: currentdate
                        });

                        $(`#select2-document_type${z3}-container`).parent().css({
                            "position": "relative",
                            "z-index": "2",
                            "display": "grid",
                            "table-layout": "fixed",
                            "width": "100%"
                        });

                        $(`#select2-doc_status${z3}-container`).parent().css({
                            "position": "relative",
                            "z-index": "2",
                            "display": "grid",
                            "table-layout": "fixed",
                            "width": "100%"
                        });
                    });
                    renumberDocRows();
                }
            });

            $('#uploadRecDoc').val(rec_id);
            $('#uploadDocButton').text('Upload');
            $('#uploadDocButton').prop("disabled", false);
            $('#manageDocumentModal').modal('show');
        }

        $("#docmnt_btn").click(function() {
            var last_row_id = $('#documentDynamicTable > tbody tr:last').find('td').eq(1).find('input').val();
            var default_date = "1900-01-01";
            ++y3;
            ++z3;
            ++x3;

            $("#documentDynamicTable > tbody").append(`<tr id="docrowtr${z3}">
                <td style="font-weight:bold;width:3%;text-align:center;">${x3}</td>
                <td style="display:none;"><input type="hidden" name="docrow[${z3}][docvals]" id="docvals${z3}" class="docvals form-control" readonly="true" style="font-weight:bold;" value="${z3}"/></td>
                <td style="width:13%;"><select id="document_type${z3}" class="select2 form-control document_type" onchange="docTypeFn(this)" name="docrow[${z3}][document_type]"></select></td>
                <td style="width:13%;"><input type="text" id="upload_date${z3}" name="docrow[${z3}][upload_date]" class="form-control upload_date${z3}" placeholder="YYYY-MM-DD" readonly onchange="uploadDateFn(this)"/></td>
                <td style="width:13%;"><input type="text" id="expiry_date${z3}" name="docrow[${z3}][expiry_date]" class="form-control expiry_date${z3}" placeholder="YYYY-MM-DD" readonly onchange="expiryDateFn(this)"/></td>
                <td style="width:16%;">
                    <div class="input-group">
                        <input class="form-control fileuploads" type="file" id="doc_upload${z3}" name="docrow[${z3}][doc_upload]" onchange="docmntUploadFn(this)" accept=".jpg, .jpeg, .png,.pdf" style="width:80%;">
                        <button type="button" id="doc_view${z3}" class="btn btn-light btn-sm doc_view" onclick="previewDocFn(this,'doc')" style="color:#00cfe8;background-color:#FFFFFF;border-color:#FFFFFF;padding: 1px 1px;width:15%;display:none;" title="Open uploaded document"><i class="fas fa-eye fa-lg" aria-hidden="true"></i></button>
                        <input type="hidden" class="form-control" name="docrow[${z3}][documents]" id="documents${z3}"/>
                        <input type="hidden" class="form-control" name="docrow[${z3}][doc_upload_hidden]" id="doc_upload_hidden${z3}"/>
                        <input type="hidden" class="form-control" name="docrow[${z3}][doc_actual_name]" id="doc_actual_name${z3}"/>
                    <div>
                </td>
                <td style="width:16%;"><select id="require_valid_status${z3}" class="select2 form-control require_valid_status" name="docrow[${z3}][require_valid_status]" onchange="reqValidContractFn(this)"></select></td>
                <td style="width:13%;"><input type="text" name="docrow[${z3}][doc_remark]" id="cont_remark${z3}" class="cont_remark form-control" placeholder="Enter remark here"/></td>
                <td style="width:10%;"><select id="doc_status${z3}" class="select2 form-control doc_status" name="docrow[${z3}][doc_status]"></select></td>
                <td style="width:3%;text-align:center;"><button type="button" id="remove_doc_btn${z3}" class="btn btn-light btn-sm remove_doc_btn" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF;padding: 1px 1px"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
            </tr>`);

            var default_option = `<option selected disabled value=""></option>`;
            var doc_type_opt = $("#DocumentTypeDefault > option").clone();
            $(`#document_type${z3}`).append(doc_type_opt);
            $(`#document_type${z3}`).append(default_option);
            $(`#document_type${z3}`).val(null).select2({
                placeholder: "Select type here...",
                dropdownCssClass: 'cusprop',
            });

            $(`#require_valid_status${z3}`).empty().select2({
                placeholder: "Select type & date first",
                minimumResultsForSearch: -1
            });

            var statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
            $(`#doc_status${z3}`).append(statusopt).select2({
                placeholder: "Select status here",
                minimumResultsForSearch: -1
            });

            flatpickr(`#upload_date${z3}`, {
                dateFormat: 'Y-m-d',
                allowInput: true,
                clickOpens: true,
                minDate: default_date,
                maxDate: currentdate
            });

            flatpickr(`#expiry_date${z3}`, {
                dateFormat: 'Y-m-d',
                allowInput: true,
                clickOpens: false
            });

            $(`#select2-document_type${z3}-container`).parent().css({
                "position": "relative",
                "z-index": "2",
                "display": "grid",
                "table-layout": "fixed",
                "width": "100%"
            });

            $(`#select2-doc_status${z3}-container`).parent().css({
                "position": "relative",
                "z-index": "2",
                "display": "grid",
                "table-layout": "fixed",
                "width": "100%"
            });

            renumberDocRows();
            $("#docmnt-doc-error").html("");
        });

        $(document).on('click', '.remove_doc_btn', function() {
            $(this).parents('tr').remove();
            var last_row_id = $('#documentDynamicTable > tbody tr:last').find('td').eq(1).find('input').val();
            renumberDocRows();
            --x3;
        });

        function docmntUploadFn(ele) {
            var cont_val = $(ele).closest('tr').find('.docvals').val();
            $(`#doc_view${cont_val}`).show();
            $(`#doc_upload${cont_val}`).css("background", "white");
            $(`#doc_upload_hidden${cont_val}`).val(cont_val);
        }

        function uploadDateFn(ele) {
            var cont_val = $(ele).closest('tr').find('.docvals').val();
            $(`#upload_date${cont_val}`).css("background", "white");
            validateExpiryDateFn(cont_val);
        }

        function validateExpiryDateFn(doc_indx){
            var default_date = "1900-01-01";
            var doc_type = $(`#document_type${doc_indx}`).val();
            var start_date = $(`#upload_date${doc_indx}`).val();

            if (contract_ids.includes(Number(doc_type)) && (start_date !== "")) {
                flatpickr(`#expiry_date${doc_indx}`, {
                    dateFormat: 'Y-m-d',
                    allowInput: true,
                    clickOpens: true,
                    minDate: start_date
                });
            }
            else {
                $(`#expiry_date${doc_indx}`).val("");
                flatpickr(`#expiry_date${doc_indx}`, {
                    dateFormat: 'Y-m-d',
                    allowInput: false,
                    clickOpens: false
                });
            }
        }

        function validateReqValidContractFn(doc_indx){
            var req_valid_contract = "";
            var doc_type = $(`#document_type${doc_indx}`).val();

            if (contract_ids.includes(Number(doc_type))) {
                req_valid_contract = '<option value="Yes">Yes</option><option value="No">No</option>';
            }

            $(`#require_valid_status${doc_indx}`).append(req_valid_contract).val(null).select2({
                placeholder: "Select option here",
                minimumResultsForSearch: -1
            });
        }

        function expiryDateFn(ele) {
            var cont_val = $(ele).closest('tr').find('.docvals').val();
            var expiry_date = $(`#expiry_date${cont_val}`).val();
            var doc_type = $(`#document_type${cont_val}`).val();
            var current_date = new Date(currentdate);
            var expiry_date = new Date(expiry_date);
            var statusopt = "";

            if(current_date > expiry_date && (contract_ids.includes(Number(doc_type)))){
                statusopt = '<option value="Expired">Expired</option>';
            }
            else{
                statusopt = '<option value="Active">Active</option><option value="Inactive">Inactive</option>';
            }
            $(`#doc_status${z3}`).empty().append(statusopt).select2({
                placeholder: "Select status here",
                minimumResultsForSearch: -1
            });
            $(`#expiry_date${cont_val}`).css("background", "white");
        }

        function reqValidContractFn(ele) {
            var cont_val = $(ele).closest('tr').find('.docvals').val();
            $(`#select2-require_valid_status${cont_val}-container`).parent().css('background-color','white');
        }

        function docTypeFn(ele) {
            var doc_indx = $(ele).closest('tr').find('.docvals').val();

            $(`#select2-document_type${doc_indx}-container`).parent().css({
                "background-color": "white",
                "position": "relative",
                "z-index": "2",
                "display": "grid",
                "table-layout": "fixed",
                "width": "100%"
            });

            validateExpiryDateFn(doc_indx);
            validateReqValidContractFn(doc_indx);
        }

        function previewDocFn(ele, type) {
            var indx = "";
            var rec_id = "";
            var file_name = "";
            var file_inp = "";
            var document_folder = "";
            if (type == "doc") {
                indx = $(ele).closest('tr').find('.docvals').val();
                rec_id = $(`#documents${indx}`).val();
                file_name = $(`#documents${indx}`).val();
                file_inp = `doc_upload${indx}`;
                document_folder = "Documents";
            }
            if (type == "con") {
                indx = $(ele).closest('tr').find('.contvals').val();
                rec_id = $(`#contracts${indx}`).val();
                file_name = $(`#contracts${indx}`).val();
                file_inp = `cont_document${indx}`;
                document_folder = "Contracts";
            }

            const features = 'width=1000,height=700,scrollbars=yes,resizable=yes,location=yes,toolbar=yes,menubar=yes';

            // =========================
            // ADD / CREATE MODE
            // =========================
            if (!rec_id) {

                const fileInput = $(`#${file_inp}`)[0];

                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    toastrMessage('error', 'Please select a file first!', 'Error');
                    return;
                }

                const file = fileInput.files[0];

                const isImage = file.type.startsWith('image/');
                const isPDF = file.type === 'application/pdf';

                if (!isImage && !isPDF) {
                    toastrMessage('error', 'Only PDF and Image files can be opened in new window!', 'Error');
                    return;
                }

                const blobUrl = URL.createObjectURL(file);
                window.open(blobUrl, '_blank', features);

                setTimeout(() => URL.revokeObjectURL(blobUrl), 10000);
                return;
            }

            // =========================
            // EDIT MODE
            // =========================
            if (!file_name) {
                toastrMessage('error', 'No file found!', 'Error');
                return;
            }

            const filePath = `/storage/uploads/Customer/${document_folder}/${file_name}`;
            window.open(filePath, '_blank', features);
        }

        function openDocFn(row_id, doc_name, doc_type) {
            var link = `../../../storage/uploads/Customer/Documents/${doc_name}`;
            window.open(link, '', 'width=1200,height=800,scrollbars=yes');
        }

        function renumberDocRows() {
            $('#documentDynamicTable tr').each(function(index, el) {
                $(this).children('td').first().text(index++);
            });
        }

        $('#ManageDocumentForm').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: '/uploadCustomerDocument',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    blockPage(cardSection, 'Uploading documents...');

                    $('#uploadDocButton').text('Uploading...');
                    $('#uploadDocButton').prop("disabled", true);
                },
                success: async function(data) {
                    await uploadDocumentFn(data);
                    unblockPage(cardSection);
                },
                error: function() {
                    unblockPage(cardSection);
                }
            });
        });

        function uploadDocumentFn(data) {
            if (data.errorv2) {
                $('#documentDynamicTable > tbody > tr').each(function(index) {
                    let k = $(this).find('.docvals').val()
                    var doc_type = $(`#document_type${k}`).val();
                    var doc_date = $(`#upload_date${k}`).val();
                    var docuplaod = $(`#doc_upload${k}`).val();
                    var doc_upload = $(`#doc_upload_hidden${k}`).val();
                    var expiry_date = $(`#expiry_date${k}`).val();
                    var req_valid_contract = $(`#require_valid_status${k}`).val();

                    if (isNaN(parseFloat(doc_type)) || parseFloat(doc_type) == 0) {
                        $(`#select2-document_type${k}-container`).parent().css('background-color', errorcolor);
                    }
                    if (($(`#upload_date${k}`).val()) != undefined) {
                        if (doc_date == "" || doc_date == null) {
                            $(`#upload_date${k}`).css("background", errorcolor);
                        }
                    }
                    if (doc_upload == null || doc_upload == "") {
                        $(`#doc_upload${k}`).css("background", errorcolor);
                    }
                    if (contract_ids.includes(Number(doc_type)) && (expiry_date == "" || expiry_date == null)) {
                        $(`#expiry_date${k}`).css("background", errorcolor);
                    }
                    if (contract_ids.includes(Number(doc_type)) && (req_valid_contract == "" || req_valid_contract == null)) {
                        $(`#select2-require_valid_status${k}-container`).parent().css('background-color', errorcolor);
                    }
                });
                $('#uploadDocButton').text('Upload');
                $('#uploadDocButton').prop("disabled", false);
                toastrMessage('error', "Please fill all highlighted required fields", "Error");
                unblockPage(cardSection);
            } 
            else if (data.dberrors) {
                $('#uploadDocButton').text('Upload');
                $('#uploadDocButton').prop("disabled", false);
                toastrMessage('error', "Please contact administrator", "Error");
                unblockPage(cardSection);
            } 
            else if (data.emptyerror) {
                $('#uploadDocButton').text('Upload');
                $('#uploadDocButton').prop("disabled", false);
                toastrMessage('error', "You should add atleast one document", "Error");
                unblockPage(cardSection);
            } 
            else if (data.success) {
                toastrMessage('success', "Successful", "Success");
                //createCustomerInfoFn(data.rec_id);
                getDocumentDataFn(data.rec_id);

                $(".info-tab-title").removeClass("active");
                $(".info-tab-view").removeClass("active");

                $("#cus-sup-info-others-tab").addClass("active");
                $("#cus-sup-info-others-view").addClass("active");

                $("#info-document-tab").addClass("active");
                $("#info-document-view").addClass("active");

                $("#manageDocumentModal").modal('hide');
            }
        }

        function openDocFn(row_id, doc_name, doc_type) {
            var link = `../../../storage/uploads/Customer/Documents/${doc_name}`;
            window.open(link, '', 'width=1200,height=800,scrollbars=yes');
        }
        //------Manage documentation ends------

        //Reset forms or modals starts
        function closeModalWithClearValidation() {
            $("#Register")[0].reset();
            $("#MRCRegister")[0].reset();
            $("#BlacklistRegister")[0].reset();
            $('#name-error').html("");
            $('#status-error').html("");
            $('#uname-error').html("");
            $('#ustatus-error').html("");
            $('#tinDiv').show();
            $('#TinNumber').val("");
            $('#tin-error').html("");
            $('#bltin-error').html("");
            $('#vatRegDiv').show();
            $('#VatNumber').val("");
            $('#VatNumber-error').html("");
            $('#mrcDiv').show();
            $('#MrcNumber').val("");
            $('#mrc-error').html("");
            $('#vatDiv').show();
            $('#VatDeduct').val("");
            $('#VatDeduct-error').html("");
            $('#withDiv').show();
            $('#WitholdDeduct').val("");
            $('#WitholdDeduct-error').html("");
            $('#defpaymentDiv').show();
            $('#DefaultPayment').val("");
            $('#defaultpayment-error').html("");
            $('#ReasonDiv').hide();
            $('#Reason').val("");
            $('#Reason-error').html("");
            $('#mname-error').html("");
            $('#id-error').html("");
            $('#cuscategory-error').html("");
            $('#tin-error').html("");
            $('#VatNumber-error').html("");
            $('#mrc-error').html("");
            $('#VatDeduct-error').html("");
            $('#WitholdDeduct-error').html("");
            $('#defaultpayment-error').html("");
            $('#PhoneNumber-error').html("");
            $('#OfficePhoneNumber-error').html("");
            $('#Address-error').html("");
            $('#Country-error').html("");
            $('#Memo-error').html("");
            $('#status-error').html("");
            $('#Reason-error').html("");
            $('#ReasonDiv').hide();
            $('#defpaymentDiv').show(); //show defaultpayment
            $('#savenewbutton').show();
            $('#savebutton').show();
            $('#updatecustomer').hide();
            $('#myModalLabel333').html("Register Customer");
            $('#blname-error').html("");
            $('#blid-error').html("");
            $('#blVatNumber-error').html("");
            $('#blPhoneNumber-error').html("");
            $('#blOfficePhoneNumber-error').html("");
            $('#blAddress-error').html("");
            $('#blCountry-error').html("");
            $('#blMemo-error').html("");
            $('#savenewblbutton').show();
            $('#saveblbutton').show();
            $('#updateblcustomer').hide();
            $('#myModalLabel334').html("Register Blacklist");
            $('#DefaultPrice').val("Retailer");
            $('#dprice').val("Retailer");
            $('#dprice').val("Retailer");
            $('#allowedcrsales').hide();
            $('.creditprop').hide();
            $('#IsAllowedCreditSales').val("Not-Allowed");
            $('#creditlimitstart-error').html("");
            $('#creditlimitend-error').html("");
            $('#creditslimit-error').html("");
            $('#creditsalesadd-error').html("");
            $('#allowedcreditsales-error').html("");
            $('#minpuramount-error').html("");
        }

        function closeMrcEditModalWithClearValidation() {
            $("#updatemrcform")[0].reset();
            $("#muname-error").html("");
        }
        //Reset forms or modals ends

        //start checkbox change function
        $("#unlimitcreditslcbx").click(function() {
            if ($(this).is(":checked")) {
                $('#unlimitflag').val('1');
                $("#CreditSalesLimitEnd").prop("readonly",true);
            } else {
                $('#unlimitflag').val('0');
                $("#CreditSalesLimitEnd").prop("readonly",false);
            }
            $("#CreditSalesLimitEnd").val("");
            $("#creditlimitend-error").html("");
        });
        //end checkbox change function

        function cusDefPayCV() {
            $('#defaultpayment-error').html("");
            var totalcreditsales = $('#normalsales').val();
            totalcreditsales = totalcreditsales == '' || totalcreditsales == null ? 0 : totalcreditsales;
            switch (totalcreditsales) {
                case 0:
                    chagepricetype();
                    break;
                default:
                    chagepricetypewithmessages();
                    break;
            }
        }

        function chagepricetypewithmessages() {
            var dprices = $('#DefaultPrice').val();
            var msgqoh= "There are peding/check sales on this customer TIN!<br>Are you sure do want to change.";
            Swal.fire({
                title: 'Warning!',
                html: msgqoh,
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Close',
                allowOutsideClick: false,
                customClass: {
                confirmButton: 'btn btn-info',
                cancelButton: 'btn btn-danger ml-1'
                },
                buttonsStyling: false
                }).then(function (result) {
                    if (result.value) {
                        chagepricetype();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        switch (dprices) {
                            case 'Wholeseller':
                                    $('#DefaultPrice').select2('destroy');
                                    $('#DefaultPrice').val('Retailer').select2();
                                break;
                            default:
                                $('#DefaultPrice').select2('destroy');
                                $('#DefaultPrice').val('Wholeseller').select2();
                                break;
                        }
                        
                    }
                });
        }

        function chagepricetype() {
            var dprices = $('#DefaultPrice').val();
            var optype = $('#operationType').val();
            var iswholesale = $('#iswholesalebef').val();
            $('#dprice').val(dprices);
            $.get("/getCustomerCode", function(data) {
                if(dprices == "Wholeseller") {
                    $('.price_type_rule_div').show();
                    $('#CreditLimitPeriod').prop('readonly', true);
                    $('#CreditLimit').prop('readonly', true);
                    $('#MinimumPurchaseAmount').prop('readonly', true);
                    $('#CreditLimitPeriod').val(data.setting.MinimumPeriod);
                    $('#CreditLimit').val(data.setting.PurchaseLimit);
                    if(parseFloat(optype) == 1){
                        $('#minpurchasediv').show();
                        $('#MinimumPurchaseAmount').val(data.setting.MinimumPurchaseAmount);
                    }
                    else if(parseFloat(optype) == 2 && parseFloat(iswholesale) == 0){
                        $('#minpurchasediv').show();
                        $('#MinimumPurchaseAmount').val(data.setting.MinimumPurchaseAmount);
                    }
                    else if(parseFloat(optype) == 2 && parseFloat(iswholesale) >= 1){
                        $('#minpurchasediv').hide();
                    }
                } 
                else if(dprices == "Retailer") {
                    $('.price_type_rule_div').hide();
                    $('#CreditLimitPeriod').val("0");
                    $('#CreditLimit').val("0");
                }
            });

            $('.pricetype_rule_error').html("");
            creditLimitVal();
            creditLimitPeriodVal();
        }

        $('#IsAllowedCreditSales').change(function() {
            var isallowedval = $('#IsAllowedCreditSales').val();
            var totalcreditsales = $('#totalcreditsales').val();
            totalcreditsales = (isNaN(parseFloat(totalcreditsales)) || parseFloat(totalcreditsales) == 0) ? 0 : totalcreditsales;
            switch (isallowedval) {
                case 'Allow':
                    generatecreditfromsetting();
                    break;
                default:
                    switch (totalcreditsales) {
                        case 0:
                            generatecreditfromsetting();
                            break;
                        default:
                            customerhavecreditsales();
                            break;
                    }
                    break;
            }
        });

        function generatecreditfromsetting(){
            $.get("/getCustomerCode", function(data) {
                var crsalesminlimit = data.setting.CreditSalesLimitStart;
                var crsalesmaxlimit = data.setting.CreditSalesLimitEnd;
                var crsalesdaylimit = data.setting.CreditSalesLimitDay;
                var crsalesadditionlimit = data.setting.CreditSalesAdditionPercentage;
                var unlimitflagvar = data.setting.CreditSalesLimitFlag;
                var settleoutst = data.setting.SettleAllOutstanding;
                var isallowedval = $('#IsAllowedCreditSales').val();
                switch (isallowedval) {
                    case 'Allow':
                        switch (unlimitflagvar) {
                            case 0:
                                $("#unlimitcreditslcbx").prop("checked", false);
                                $("#unlimitflag").prop("checked", false);
                                $("#CreditSalesLimitEnd").prop("readonly",false);
                                break;
                            default:
                                $("#unlimitcreditslcbx").prop("checked", true);
                                $("#CreditSalesLimitEnd").prop("readonly",true);
                                $("#CreditSalesLimitEnd").val("");
                                break;
                        }
                        
                        
                        $('#CreditSalesLimitStart').val(crsalesminlimit);
                        $('#CreditSalesLimitEnd').val(crsalesmaxlimit);
                        $('#CreditSalesLimitDay').val(crsalesdaylimit);
                        $('#CreditSalesAdditionPercentage').val(crsalesadditionlimit);
                        $('.credit_sales_config_div').show();
                        $(".crdprop").prop("readonly",true);
                        $("#unlimitcreditslcbx").prop('disabled',true);
                        break;
                    default:
                        $('#CreditSalesLimitStart').val("");
                        $('#CreditSalesLimitEnd').val("");
                        $('#CreditSalesLimitDay').val("");
                        $('#CreditSalesAdditionPercentage').val("");
                        $('.credit_sales_config_div').hide();
                        break;
                }
                $('.creditsales_error_lbl').html("");
            });
        }

        $('#settleoutstanding').change(function() {
                var settleoutstanding=$('#settleoutstanding').val()||0;
                var totalcreditsales=$('#totalcreditsales').val();
                var msgqoh= "There are peding/check credit sales on this customer TIN!<br>Are you sure do want to change.";
                switch (totalcreditsales) {
                    case '0':
                        
                        break;
                    default:
                        Swal.fire({
                            title: 'Warning!',
                            html: msgqoh,
                            icon: 'warning',
                            showCancelButton: true,
                            showConfirmButton: true,
                            confirmButtonText: 'Yes',
                            cancelButtonText: 'Close',
                            allowOutsideClick: false,
                            customClass: {
                            confirmButton: 'btn btn-info',
                            cancelButton: 'btn btn-danger ml-1'
                            },
                            buttonsStyling: false
                            }).then(function (result) {
                                if (result.value) {
                                    
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
                                    switch (settleoutstanding) {
                                        case '1':
                                                $('#settleoutstanding').select2('destroy');
                                                $('#settleoutstanding').val('0').select2();
                                            break;
                                        default:
                                            $('#settleoutstanding').select2('destroy');
                                            $('#settleoutstanding').val('1').select2();
                                            break;
                                    }
                                    
                                }
                            });
                        break;
                }
        });

        function customerhavecreditsales() {
            Swal.fire({
                title: 'Notice!',
                html: 'There are peding/check credit sales on this customer TIN!<br>Are you sure do want to change',
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Close',
                allowOutsideClick: false,
                customClass: {
                confirmButton: 'btn btn-info',
                cancelButton: 'btn btn-danger ml-1'
                },
                buttonsStyling: false
                }).then(function (result) {
                    if (result.value) {
                        generatecreditfromsetting();
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        $('#IsAllowedCreditSales').select2('destroy');
                        $('#IsAllowedCreditSales').val('Allow').select2();
                    }
                });
        }

        

        var eventhandler = function(e) {
            e.preventDefault();      
        }
        //dropdown events starts
        

        $('#ActiveStatus').change(function() {
            $('#status-error').html("");
        });
        //dropdown events ends

        //page load event starts
        $(document).ready(async function() {
            await customerdatalist();
            //blacklistcustomer();
        });

        //page load events ends
        function customerdatalist() {
            customerlist = $('#customerdatatables').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [
                    [0, "desc"]
                ],
                "lengthMenu": [25, 50, 100, 250, 500],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here",
                },
                scrollY: '65vh',
                scrollX: true,
                scrollCollapse: true,
                deferRender: true,
                fixedHeader: true,
                dom: "<'row'<'col-sm-4 col-md-2 col-6 pr-2'f><'col-sm-4 col-md-2 col-6 mt-1 customer-filter-1'><'col-sm-4 col-md-2 col-6 mt-1 customer-filter-2'><'col-sm-4 col-md-2 col-6 mt-1 customer-filter-3'><'col-sm-4 col-md-2 col-6 mt-1 customer-filter-4'><'col-sm-4 col-md-2 col-6 mt-1 customer-filter-5'>>" +
                    "<'row'<'col-sm-12 margin_top_class'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/getcustomer',
                    type: 'DELETE',
                    data: function(d) {
                        var selected_entity = $('#entity_filter option:selected');
                        var selected_category = $('#category_filter option:selected');
                        var selected_price_type = $('#price_type_filter option:selected');
                        var selected_credit_sales = $('#credit_sales_filter option:selected');
                        var selected_status = $('#status_filter option:selected');
                        var entityFilter = [];
                        var categoryFilter = [];
                        var priceTypeFilter = [];
                        var creditSalesFilter = [];
                        var statusFilter = [];
                        
                        $.each(selected_entity, function() {
                            entityFilter.push($(this).val());
                        });

                        $.each(selected_category, function() {
                            categoryFilter.push($(this).val());
                        });

                        $.each(selected_price_type, function() {
                            priceTypeFilter.push($(this).val());
                        });

                        $.each(selected_credit_sales, function() {
                            creditSalesFilter.push($(this).val());
                        });

                        $.each(selected_status, function() {
                            statusFilter.push($(this).val());
                        });
                        
                        // ✅ Send as JSON string
                        d.entity_filter = JSON.stringify(entityFilter);
                        d.category_filter = JSON.stringify(categoryFilter);
                        d.price_type_filter = JSON.stringify(priceTypeFilter);
                        d.credit_sales_filter = JSON.stringify(creditSalesFilter);
                        d.status_filter = JSON.stringify(statusFilter);
                    },
                    beforeSend: function () { 
                        blockPage(cardSection, 'Loading customer and/or supplier...');
                    },
                    complete: function () { 
                        setFocus();
                        $('#customerdatatables').DataTable().columns.adjust();  
                    },
                    error: function() {
                        unblockPage(cardSection);
                    },
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data: 'DT_RowIndex',
                        width: "3%"
                    },
                    {
                        data: 'Code',
                        name: 'Code',
                        width: "9%"
                    },
                    {
                        data: 'CustomerCategory',
                        name: 'CustomerCategory',
                        width: "9%"
                    },
                    {
                        data: 'Name',
                        name: 'Name',
                        width: "14%"
                    },
                    {
                        data: 'TinNumber',
                        name: 'TinNumber',
                        width: "9%"
                    },
                    {
                        data: 'mrc_numbers',
                        name: 'mrc_numbers',
                        width: "9%"
                    },
                    {
                        data: 'VatNumber',
                        name: 'VatNumber',
                        width: "9%"
                    },
                    {
                        data: 'DefaultPrice',
                        name: 'DefaultPrice',
                        "render": function(data, type, row, meta) {
                            var wholesaleexpire = "Wholesale Expire";
                            switch(row.DefaultPrice){
                                case 'Wholeseller':
                                    if(parseFloat(row.IsWholesaleBefore) == 0){
                                        return "<span style='color:#F6C23E;font-weight:bold'>New Wholesale</span>";
                                    }
                                    else if(parseFloat(row.CreditLimit) > parseFloat(row.salesamount) && parseFloat(row.IsWholesaleBefore) >= 1){
                                        return `<span style='color:#f44336;font-weight:bold'>${wholesaleexpire}</span>`;
                                    }
                                    else{
                                        return 'Wholesale';
                                    }    
                                break;
                                case 'Retailer':
                                    return 'Retail';
                                break;
                            default:
                                return data;    
                            }
                        },
                        width: "9%"
                    },
                    {
                        data: 'IsAllowedCreditSales',
                        name: 'IsAllowedCreditSales',
                        width: "9%"
                    },
                    {
                        data: 'PhoneNumber',
                        name: 'PhoneNumber',
                        width: "9%"
                    },
                    {
                        data: 'ActiveStatus',
                        name: 'ActiveStatus',
                        "render": function(data, type, row, meta) {
                            if (data == "Active") {
                                return `<span class="badge bg-success bg-glow">${data}</span>`;
                            } 
                            else if (data == "Inactive") {
                                return `<span class="badge bg-danger bg-glow">${data}</span>`;
                            } 
                            else {
                                return `<span class="badge bg-warning bg-glow">${data}</span>`;
                            }
                        },
                        width: "7%"
                    },
                    {
                        data: 'action',
                        name: 'action',
                        "render": function ( data, type, row, meta ) {
                            return `<div class="text-center"><a class="customerInfo" href="javascript:void(0)" onclick="customerInfo(${row.id})" data-id="rec_${row.id}" id="rec_${row.id}" title="Open customer and/or supplier information page"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a></div>`;
                        },
                        width: "4%"
                    },
                    {
                        data: 'entity',
                        name: 'entity',
                        'visible': false
                    },
                ],
                "initComplete": function(settings, json) {
                    unblockPage(cardSection);
                },
                drawCallback: function() {
                    this.api().columns().every(function() {
                        var column = this;
                        var header = $(column.header()).text().trim();

                        $(column.nodes()).each(function() {
                            $(this).attr('data-title', header);
                        });
                    });
                    $(customerlist).DataTable().columns.adjust();
                    unblockPage(cardSection);
                },
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });

            $('#entity_filter').selectpicker('destroy').remove();
		    $('#category_filter').selectpicker('destroy').remove();
            $('#price_type_filter').selectpicker('destroy').remove();
            $('#credit_sales_filter').selectpicker('destroy').remove();
            $('#status_filter').selectpicker('destroy').remove();

            appendCustomerFilterFn();
        }

        function appendCustomerFilterFn(){
            var entity_options = $(`
                <select class="selectpicker form-control dropdownclass" id="entity_filter" name="entity_filter[]" title="Select entity here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Entity ({0})">
                    <option selected value="Company">Company</option>
                    <option selected value="Individual">Individual</option>
                </select>
            `);

            $('.customer-filter-1').html(entity_options);
            $('#entity_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#entity_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    customerlist.column(14).search('__NO_RECORDS__', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    //var searchRegex = search.join('|'); // OR-separated values for regex
                    var searchRegex = search.map(function(value) {
                        return '^' + value + '$'; // Exact match from start to end
                    }).join('|');
                    customerlist.column(14).search(searchRegex, true, false).draw();
                }
            });

            var category_options = $(`
                <select class="selectpicker form-control dropdownclass" id="category_filter" name="category_filter[]" title="Select category here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Category ({0})">
                    <option selected value="Customer">Customer</option>
                    <option selected value="Supplier">Supplier</option>
                    <option selected value="Customer&Supplier">Both</option>
                </select>
            `);

            $('.customer-filter-2').html(category_options);
            $('#category_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#category_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    customerlist.column(3).search('__NO_RECORDS__', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    //var searchRegex = search.join('|'); // OR-separated values for regex
                    var searchRegex = search.map(function(value) {
                        return '^' + value + '$'; // Exact match from start to end
                    }).join('|');
                    customerlist.column(3).search(searchRegex, true, false).draw();
                }
            });

            var price_type_options = $(`
                <select class="selectpicker form-control dropdownclass" id="price_type_filter" name="price_type_filter[]" title="Select price type here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Price Type ({0})">
                    <option selected value="Retailer">Retail</option>
                    <option selected value="Wholeseller">Wholesale</option>
                    <option selected value="N/A">N/A</option>
                </select>
            `);

            $('.customer-filter-3').html(price_type_options);
            $('#price_type_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#price_type_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    customerlist.column(8).search('__NO_RECORDS__', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    //var searchRegex = search.join('|'); // OR-separated values for regex
                    var searchRegex = search.map(function(value) {
                        return '^' + value + '$'; // Exact match from start to end
                    }).join('|');
                    customerlist.column(8).search(searchRegex, true, false).draw();
                }
            });

            var credit_sales_options = $(`
                <select class="selectpicker form-control dropdownclass" id="credit_sales_filter" name="credit_sales_filter[]" title="Select credit sales here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Credit Sales ({0})">
                    <option selected value="Allow">Allowed</option>
                    <option selected value="Not-Allowed">Not-Allowed</option>
                    <option selected value="N/A">N/A</option>
                </select>
            `);

            $('.customer-filter-4').html(credit_sales_options);
            $('#credit_sales_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#credit_sales_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    customerlist.column(9).search('__NO_RECORDS__', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    //var searchRegex = search.join('|'); // OR-separated values for regex
                    var searchRegex = search.map(function(value) {
                        return '^' + value + '$'; // Exact match from start to end
                    }).join('|');
                    customerlist.column(9).search(searchRegex, true, false).draw();
                }
            });

            var status_options = $(`
                <select class="selectpicker form-control dropdownclass" id="status_filter" name="status_filter[]" title="Select status here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Status ({0})">
                    <option selected value="Active">Active</option>
                    <option selected value="Inactive">Inactive</option>
                </select>
            `);

            $('.customer-filter-5').html(status_options);
            $('#status_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#status_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    customerlist.column(11).search('__NO_RECORDS__', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    //var searchRegex = search.join('|'); // OR-separated values for regex
                    var searchRegex = search.map(function(value) {
                        return '^' + value + '$'; // Exact match from start to end
                    }).join('|');
                    customerlist.column(11).search(searchRegex, true, false).draw();
                }
            });
        }

        function blacklistcustomer(){
            $('#datatable-crud-bl').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                "order": [
                    [0, "desc"]
                ],
                "lengthMenu": [50,100],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                scrollY:'55vh',
                scrollX: true,
                scrollCollapse: true,
                "dom": "<'row'<'col-lg-3 col-md-10 col-xs-1'f><'col-lg-2 col-md-2 col-xs-12'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-4'i><'col-sm-12 col-md-6'><'col-sm-12 col-md-2'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/blacklistview',
                    type: 'DELETE',
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {data: 'Code',
                        name: 'Code'
                    },
                    {
                        data: 'Name',
                        name: 'Name'
                    },
                    {
                        data: 'TinNumber',
                        name: 'TinNumber'
                    },
                    {
                        data: 'VatNumber',
                        name: 'VatNumber'
                    },
                    {
                        data: 'PhoneNumber',
                        name: 'PhoneNumber'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
                
            });
        }

        function setFocus(){ 
            $($('#customerdatatables tbody > tr')[gblIndex]).addClass('selected');  
        }

        $('#customerdatatables tbody').on('click', 'tr', function () {
            $('#customerdatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
                    
        });

        $('#datatable-crud-bl tbody').on('click', 'tr', function () {
            if($(this).hasClass('selected') ) {
                $(this).removeClass('selected');
            }
            else {
                $('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });

        //Start Save records and close
        $('#savebutton').click(function(){
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var optype = $("#operationType").val();
            var progress_text = "";
            $.ajax({
                url: '/savecustomer',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    if (parseInt(optype) == 1) {
                        $('#savebutton').text('Saving...');
                        $('#savebutton').prop("disabled", true);
                        progress_text = "Saving customer and/or supplier...";
                    } else if (parseInt(optype) == 2) {
                        $('#savebutton').text('Updating...');
                        $('#savebutton').prop("disabled", true);
                        progress_text = "Updating customer and/or supplier...";
                    }
                    blockPage(cardSection, progress_text);
                },
                success:async function(data) {
                    await saveCustomerFn(data)
                },
                error: function() {
                    unblockPage(cardSection);
                },
            });
        });
        //End Save records and close

        function saveCustomerFn(data){
            var optype = $("#operationType").val();
            if (data.errors) {
                if (data.errors.entity_cs) {
                    $('#entity_cs_error').html(data.errors.entity_cs[0]);
                }
                if (data.errors.CustomerCategory) {
                    $('#cuscategory-error').html("The category field is required.");
                }
                if (data.errors.is_foreigner) {
                    $('#is-foreigner-error').html(data.errors.is_foreigner[0]);
                }
                if (data.errors.CustomerId) {
                    var text = data.errors.CustomerId[0];
                    text = text.replace("customer", "");
                    $('#id-error').html(text);
                }
                if (data.errors.name) {
                    $('#name-error').html(data.errors.name[0]);
                }
                if (data.errors.Sector) {
                    $('#sector-error').html(data.errors.Sector[0]);
                }
                if (data.errors.TinNumber) {
                    var text = data.errors.TinNumber[0];
                    text = text.replace("number", "");
                    text = text.replace("present", "selected");
                    $('#tin-error').html(text);
                }
                if (data.errors.VatNumber) {
                    $('#VatNumber-error').html(data.errors.VatNumber[0]);
                }
                if (data.errors.VatDeduct) {
                    $('#VatDeduct-error').html(data.errors.VatDeduct[0]);
                }
                if (data.errors.WitholdDeduct) {
                    $('#WitholdDeduct-error').html(data.errors.WitholdDeduct[0]);
                }
                if (data.errors.Memo) {
                    $('#Memo-error').html(data.errors.Memo[0]);
                }
                if (data.errors.CustomerStatus) {
                    $('#status-error').html(data.errors.CustomerStatus[0]);
                }

                //----sales tab start-----
                if (data.errors.AssignedSalesPerson) {
                    $('#assigned_sales-error').html(data.errors.AssignedSalesPerson[0]);
                    tabMgtSalesFn();
                }
                if (data.errors.DefaultPayment) {
                    $('#defaultpayment-error').html(data.errors.DefaultPayment[0]);
                    tabMgtSalesFn();
                }
                if (data.errors.MinimumPurchaseAmount) {
                    var text = data.errors.MinimumPurchaseAmount[0];
                    text = text.replace("The minimum", "First purchase amount");
                    $('#minpuramount-error').html(text);
                    tabMgtSalesFn();
                }
                if (data.errors.CreditLimitPeriod) {
                    $('#creditlimitperiod-error').html("The minimum period period field is required when default payment is Wholeseller.");
                    tabMgtSalesFn();
                }
                if (data.errors.CreditLimit) {
                    $('#creditlimit-error').html("The minimum purchase limit field is required when default payment is Wholeseller.");
                    tabMgtSalesFn();
                }
                if (data.errors.IsAllowedCreditSales) {
                    $('#allowedcreditsales-error').html("Credit sales field is required");
                    tabMgtSalesFn();
                }
                if (data.errors.CreditSalesLimitStart) {
                    var text = data.errors.CreditSalesLimitStart[0];
                    text = text.replace("credit sales limit start", "credit sales min amount");
                    $('#creditlimitstart-error').html(text);
                    tabMgtSalesFn();
                }
                if (data.errors.CreditSalesLimitEnd) {
                    var text = data.errors.CreditSalesLimitEnd[0];
                    text = text.replace("credit sales limit end", "credit sales max amount");
                    text = text.replace("credit sales limit start", "credit sales min amount");
                    $('#creditlimitend-error').html(text);
                    tabMgtSalesFn();
                }
                if (data.errors.CreditSalesLimitDay) {
                    var text = data.errors.CreditSalesLimitDay[0];
                    text = text.replace("credit sales limit day", "credit sales payment term");
                    $('#creditslimit-error').html(text);
                    tabMgtSalesFn();
                }
                if (data.errors.CreditSalesAdditionPercentage) {
                    $('#creditsalesadd-error').html(data.errors.CreditSalesAdditionPercentage[0]);
                    tabMgtSalesFn();
                }
                if (data.errors.settleoutstanding) {
                    $('#isprevioussalespaid-error').html("the allow open balance purchases field is required");
                    tabMgtSalesFn();
                }
                //----sales tab end-----
                
                //----purchase tab start-----
                if (data.errors.AssignedPurchasePerson) {
                    $('#assigned_purchase-error').html(data.errors.AssignedPurchasePerson[0]);
                    tabMgtPurchaseFn();
                }
                if (data.errors.PaymentType) {
                    $('#payment_type-error').html(data.errors.PaymentType[0]);
                    tabMgtPurchaseFn();
                }
                if (data.errors.PaymentTerm) {
                    $('#payment_term-error').html(data.errors.PaymentTerm[0]);
                    tabMgtPurchaseFn();
                }
                if (data.errors.Activity) {
                    $('#activity-error').html(data.errors.Activity[0]);
                    tabMgtPurchaseFn();
                }
                //----purchase tab end-----

                //----address tab start----
                if (data.errors.PhoneNumber) {
                    var text = data.errors.PhoneNumber[0];
                    text = text.replace("office", "optional");
                    $('#PhoneNumber-error').html(text);
                    tabMgtAddressFn();
                }
                if (data.errors.OfficePhoneNumber) {
                    var text = data.errors.OfficePhoneNumber[0];
                    text = text.replace("office", "optional");
                    $('#OfficePhoneNumber-error').html(text);
                    tabMgtAddressFn();
                }
                if (data.errors.EmailAddress) {
                    $('#email-error').html(data.errors.EmailAddress[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.Country) {
                    $('#Country-error').html(data.errors.Country[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.city) {
                    $('#city-error').html(data.errors.city[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.subcity) {
                    $('#subcity-error').html(data.errors.subcity[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.Woreda) {
                    $('#Woreda-error').html(data.errors.Woreda[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.HouseNumber) {
                    $('#houseno-error').html(data.errors.HouseNumber[0]);
                    tabMgtAddressFn();
                }
                if (data.errors.Address) {
                    $('#Address-error').html(data.errors.Address[0]);
                    tabMgtAddressFn();
                }

                if (parseInt(optype) == 1) {
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                } else if (parseInt(optype) == 2) {
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error', "Check your inputs", "Error");
                unblockPage(cardSection);
            }
            else if (data.dberrors) {
                if (parseInt(optype) == 1) {
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                } else if (parseInt(optype) == 2) {
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error', "Please contact administrator", "Error");
                unblockPage(cardSection);
            }
            else if (data.success) {
                toastrMessage('success','Successful','Success');
                if (parseInt(optype) == 1) {
                    refreshtbl();
                } 
                else if (parseInt(optype) == 2) {
                    createCustomerInfoFn(data.latest);
                    cusSuppTabMgtInfoFn();
                    refreshtbl();
                }
                $("#inlineForm").modal('hide');
            }
        }

        function tabMgtAddressFn() {
            $(".tab-title").removeClass("active");
            $(".tab-view").removeClass("active");
            $("#cus-sup-address-tab").addClass("active");
            $("#cus-sup-address-view").addClass("active");
        }

        function tabMgtPurchaseFn() {
            $(".tab-title").removeClass("active");
            $(".tab-view").removeClass("active");
            $("#cus-sup-purchase-tab").addClass("active");
            $("#cus-sup-purchase-view").addClass("active");
        }

        function tabMgtSalesFn() {
            $(".tab-title").removeClass("active");
            $(".tab-view").removeClass("active");
            $("#cus-sup-sales-tab").addClass("active");
            $("#cus-sup-sales-view").addClass("active");
        }

        function refreshtbl() {
            customerlist.ajax.reload(function() {
                unblockPage(cardSection);
            }, false);
        }

        function refreshMainDatatbleFn() {
            var oTable = $('#customerdatatables').dataTable();
            oTable.fnDraw(false);
        }

        function editCustomerFn(recordId) {
            resetFormFn();
            $.ajax({
                type: "GET",
                url: "{{ url('showCustomerInfo') }}/" + recordId,
                data: "",
                dataType: "",
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching customer and/or supplier data...');
                },
                success: async function(data) {
                    await getCustomerEditDataFn(data);
                    unblockPage(cardSection);
                },
                error: function() {
                    unblockPage(cardSection);
                }
            });

            $('#recordId').val(recordId);
            $('#operationType').val(2);
            $("#cus_sup_form_title").html('Edit Customer and/or Supplier');
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled", false);
            $("#inlineForm").modal('show');
        }

        function getCustomerEditDataFn(data){
            $('.major-tab-form').hide();
            var receivingcount = data.getCountItem;
            var salescount = data.getSalesCount;

            if (parseInt(receivingcount) > 0 || parseInt(salescount) > 0) {
                lockContainerFn();
            } 
            else if (parseInt(receivingcount) == 0 && parseInt(salescount) == 0) {
                unlockContainerFn();
            }

            $.each(data.cusHeader, function (key, value) { 
                var customer_category = value.CustomerCategory;
                var country_name = value.Country;
                $(`input[name="entity_cs"][value="${value.entity}"]`).prop('checked', true);

                if(customer_category == "Customer"){
                    $(`input[name="CustomerCategory[]"][value="Customer"]`).prop('checked', true);
                    $('.form-sales-tab').show();
                }
                else if(customer_category == "Supplier"){
                    $(`input[name="CustomerCategory[]"][value="Supplier"]`).prop('checked', true);
                    $('.form-purchase-tab').show();
                }
                else if(customer_category == "Customer&Supplier"){
                    $(`input[name="CustomerCategory[]"]`).prop('checked', true);
                    $('.major-tab-form').show();
                }

                $(`input[name="is_foreigner"]`).prop('checked',value.is_foreigner == 1);

                $('#Code').val(value.Code);
                $('#name').val(value.Name);
                $('#Sector').val(value.sector).select2();
                $('#TinNumber').val(value.TinNumber);
                $('#VatNumber').val(value.VatNumber);
                $('#VatType').val(value.VatType).select2();
                $('#Witholding').val(value.Witholding).select2();
                $('#Memo').val(value.Memo);
                $('#ActiveStatus').val(value.ActiveStatus).select2({minimumResultsForSearch: -1});

                $('#PhoneNumber').val(value.PhoneNumber);
                $('#OfficePhone').val(value.OfficePhone);
                $('#EmailAddress').val(value.EmailAddress);
                $('#Country').val(country_name).select2();
                
                $('#city-dd').empty();
                $('#subcity-dd').empty();
                $('#Woreda').empty();
                if(country_name == "Ethiopia"){
                    var city_data = $("#city_default > option").clone();
                    var selected_city = `<option selected value="${value.city}">${value.city_name}</option>`;
                    $(`#city-dd option[value="${value.city}"]`).remove();  
                    $('#city-dd').append(city_data);
                    $('#city-dd').append(selected_city).select2();

                    var subcity_data = $("#subcitycbx > option").clone();
                    var selected_subcity = `<option selected value="${value.subcity}">${value.subcity_name}</option>`;
                    $(`#subcity-dd option[data-city!="${value.city}"]`).remove();
                    $(`#subcity-dd option[value="${value.subcity}"]`).remove();
                    $('#subcity-dd').append(subcity_data);
                    $('#subcity-dd').append(selected_subcity).select2();

                    var woreda_data = $("#woreda_default > option").clone();
                    var selected_woreda = `<option selected value="${value.woreda}">${value.woreda}</option>`;
                    var opt_data = "";
                    $('#Woreda').append(woreda_data);
                    $(`#Woreda option[data-w!="${opt_data = value.subcity == 13 ? "default" : "main"}"]`).remove();
                    $(`#Woreda option[value="${value.woreda}"]`).remove();
                    $('#Woreda').append(selected_woreda).select2();
                }
                $('#HouseNumber').val(value.house_no);
                $('#Address').val(value.Address);

                $('#AssignedPurchasePerson').val(value.assigned_purchaser).select2();
                $('#PaymentType').val(value.purchase_payment_type).select2({minimumResultsForSearch: -1});

                $('#PaymentTerm').val(value.purchase_payment_term).select2();
                $('#Activity').val(value.activity).select2();

                $('#AssignedSalesPerson').val(value.assigned_sales_person).select2();
                $('#DefaultPrice').val(value.DefaultPrice).select2();
                $('#IsAllowedCreditSales').val(value.IsAllowedCreditSales).select2({minimumResultsForSearch: -1});

                $('#MinimumPurchaseAmount').val(value.MinimumPurchaseAmount);
                $('#CreditLimitPeriod').val(value.CreditLimitPeriod);
                $('#CreditLimit').val(value.CreditLimit);

                $('#CreditSalesLimitStart').val(value.CreditSalesLimitStart);
                $('#CreditSalesLimitEnd').val(value.CreditSalesLimitEnd);
                $("#unlimitcreditslcbx").prop("checked", value.CreditSalesLimitFlag == 1);
                $('#CreditSalesLimitDay').val(value.CreditSalesLimitDay);
                $('#CreditSalesAdditionPercentage').val(value.CreditSalesAdditionPercentage);
                $('#settleoutstanding').val(value.SettleAllOutstanding).select2();

                value.purchase_payment_type == "Credit" ? $('.payment_term_div').show() : $('.payment_term_div').hide();
                value.DefaultPrice == "Retailer" ? $('.price_type_rule_div').hide() : $('.price_type_rule_div').show();
                value.IsAllowedCreditSales == "Allow" ? $('.credit_sales_config_div').show() : $('.credit_sales_config_div').hide();

                $('#recordId').val(data.rec_id);
                $('#CustomerCodeMode').val(value.code_mode);
                $('#CustomerOldCode').val(value.old_code);
                $('#iswholesalebef').val(value.IsWholesaleBefore);
            });

            var tin_tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_tin_data, function(key, value) {
                tin_tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            tin_tradename += `</div></div>`;
            $('#tradename_container_tin').html(tin_tradename);

            var vat_tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_vat_data, function(key, value) {
                vat_tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            vat_tradename += `</div></div>`;
            $('#tradename_container_vat').html(vat_tradename);

            $.each(data.creditsales, function (index, value) { 
                $('#totalcreditsales').val(value.totalcredit);
            });
            $.each(data.normalsales, function (index, value) { 
                $('#normalsales').val(value.totalcredit);
            });
        }

        function lockContainerFn() {
            $('.non_editable_containers').css({
                'pointer-events': 'none',
                'opacity': '0.7',
                'background-color': '#f8f9fa',
                'border': '1px solid #ffcdd2 ',
                'user-select': 'none'
            });

            var $overlay = $('<div class="container_lock_overlay"></div>').css({
                'position': 'absolute',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%',
                'z-index': '10',
                'pointer-events': 'auto', // This allows events
                'background': 'transparent'
            });

            $('.non_editable_containers').append($overlay);
        }

        function unlockContainerFn() {
            $('.non_editable_containers').css({
                'pointer-events': 'auto',
                'opacity': '1',
                'background-color': 'transparent',
                'border': '1px solid transparent',
                'user-select': 'auto'
            });

            $('.container_lock_overlay').remove();
        }

        $(document).on('dblclick', '.container_lock_overlay', function() {
            var have_permission = $('#transactionEdit').val();
            if (parseInt(have_permission) == 1) {
                unlockContainerFn();
            }
        });

        //edit customer modal open
        function editCustomerFn2(customer_id){
            $('.select2').select2();
            var salescount="0";
            var receivingcount="0";
            $('#operationType').val("1");
            $.ajax({
                type: "GET",
                url: "{{ url('custometedit') }}/"+customer_id,
                dataType: "json",
                beforeSend: function () { 
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });
                    $('#cusInfoModal').modal('hide');
                    $('#inlineForm').modal('show');
                },
                success: function (data) {
                    $('#myModalLabel333').html("Update Customer");
                    $('#savenewbutton').hide();
                    $('#savebutton').hide();
                    $('#updatecustomer').show();
                    $('#id').val(data.cust.id);
                    $('#name').val(data.cust.Name);
                    $('#Code').val(data.cust.Code);
                    $('#CustomerCategory').val(data.cust.CustomerCategory);
                    $('#DefaultPrice').select2('destroy');
                    $('#DefaultPrice').val(data.cust.DefaultPrice).select2();
                    $('#dprice').val(data.cust.DefaultPrice);
                    $('#CreditLimitPeriod').val(data.cust.CreditLimitPeriod);
                    $('#CreditLimit').val(data.cust.CreditLimit);
                    $('#TinNumber').val(data.cust.TinNumber);
                    $('#VatNumber').val(data.cust.VatNumber);
                    $('#MRCNumber').val(data.cust.MRCNumber);
                    $('#VatType').val(data.cust.VatType);
                    $('#Witholding').val(data.cust.Witholding);
                    $('#PhoneNumber').val(data.cust.PhoneNumber);
                    $('#OfficePhone').val(data.cust.OfficePhone);
                    $('#EmailAddress').val(data.cust.EmailAddress);
                    $('#EmailAddress').val(data.cust.EmailAddress);
                    $('#Website').val(data.Website);
                    $('#Country').select2('destroy');
                    $('#Country').val(data.cust.Country).select2();
                    $('#Memo').val(data.cust.Memo);
                    $('#Address').val(data.cust.Address);
                    $('#ActiveStatus').val(data.cust.ActiveStatus);
                    $('#Reason').val(data.cust.Reason);
                    $('#CreditSalesLimitStart').val(data.cust.CreditSalesLimitStart);
                    $('#CreditSalesLimitDay').val(data.cust.CreditSalesLimitDay);
                    $('#CreditSalesAdditionPercentage').val(data.cust.CreditSalesAdditionPercentage);
                    $('#iswholesalebef').val(data.cust.IsWholesaleBefore);
                    $('#unlimitflag').val(data.cust.CreditSalesLimitFlag);
                    $('#MinimumPurchaseAmount').val(data.cust.MinimumPurchaseAmount);
                    $('#settleoutstanding').select2('destroy');
                    $('#settleoutstanding').val(data.cust.SettleAllOutstanding).select2();
                    $('#IsAllowedCreditSales').select2('destroy');
                    $('#IsAllowedCreditSales').val(data.cust.IsAllowedCreditSales).select2();
                    var dpricedd=$('#DefaultPrice').val();
                    var isallowed=data.cust.IsAllowedCreditSales;
                    var unlimitflagvar=data.cust.CreditSalesLimitFlag;
                    var settleoutst = data.cust.SettleAllOutstanding;
                    var iswholesalebf=data.cust.IsWholesaleBefore;
                    var dprices=data.cust.DefaultPrice;
                    $.each(data.creditsales, function (index, value) { 
                        $('#totalcreditsales').val(value.totalcredit);
                    });
                    $.each(data.normalsales, function (index, value) { 
                        $('#normalsales').val(value.totalcredit);
                    });
                    if(parseFloat(data.creditscore)>=0){
                        $("#creditscoredit").html("<span style='color:#1cc88a;font-weight:bold;'>"+data.creditscore+"</span>");
                        
                    } else{
                        $("#creditscoredit").html("<span style='color:red;font-weight:bold;'>"+data.creditscore+"</span>");
                    }
                    switch (unlimitflagvar) {
                        case 0:
                            $("#unlimitcreditslcbx").prop("checked", false);
                            $("#unlimitflag").prop("checked", false);
                            $("#CreditSalesLimitEnd").prop("readonly",false);
                            $('#CreditSalesLimitEnd').val(data.cust.CreditSalesLimitEnd);
                            break;
                        default:
                            $("#unlimitcreditslcbx").prop("checked", true);
                            $("#CreditSalesLimitEnd").prop("readonly",true);
                            $("#CreditSalesLimitEnd").val("");
                            break;
                    }
                    if(isallowed=="Allow"){
                    $('.creditprop').show();
                    }
                    if(isallowed!="Allow"){
                        $('.creditprop').hide();
                    }
                    $(".crdprop").prop("readonly",true);
                    
                    $("#MinimumPurchaseAmount").prop('readonly',true);
                    $("#unlimitcreditslcbx").prop('disabled',true);
                    receivingcount=data.getCountItem;
                    salescount=data.getSalesCount;
                    var cc = data.cust.CustomerCategory;
                    var as = data.cust.ActiveStatus;
                    $('#creditlimitstart-error').html("");
                    $('#creditlimitend-error').html("");
                    $('#creditslimit-error').html("");
                    $('#creditsalesadd-error').html("");
                    $('#allowedcreditsales-error').html("");
                    if(parseFloat(receivingcount)>=1||parseFloat(salescount)>=1){
                        $("#name").prop("readonly", true);
                        $("#TinNumber").prop("readonly", true);
                        $("#VatNumber").prop("readonly", true);
                    }
                    else if(parseFloat(receivingcount)==0||parseFloat(salescount)==0){
                        $("#name").prop("readonly", false);
                        $("#TinNumber").prop("readonly", false);
                        $("#MRCNumber").prop("readonly", false);
                        $("#VatNumber").prop("readonly", false);
                        $("#CustomerCategory option[value!=100]").show();
                    }
                        if (cc == "Customer") {
                        $('#tinDiv').show();
                        $('#vatRegDiv').show();
                        $('#mrcDiv').show();
                        $('#vatDiv').show();
                        $('#withDiv').show();
                        $('#defpaymentDiv').show();
                        $('#mrc-error').html("");
                        $('#allowedcrsales').show();
                    } else if (cc == "Customer&Supplier") {
                        $('#tinDiv').show();
                        $('#vatRegDiv').show();
                        $('#VatNumber-error').html("");
                        $('#mrcDiv').show();
                        $('#mrc-error').html("");
                        $('#vatDiv').hide();
                        $('#VatDeduct-error').html("");
                        $('#withDiv').show();
                        $('#WitholdDeduct-error').html("");
                        $('#defpaymentDiv').show();
                        $('#defaultpayment-error').html("");
                        $('#allowedcrsales').show();
                    } else if (cc == "Supplier") {
                        $('#tinDiv').show();
                        $('#vatRegDiv').show();
                        $('#VatNumber-error').html("");
                        $('#mrcDiv').show();
                        $('#vatDiv').hide();
                        $('#VatDeduct-error').html("");
                        $('#withDiv').hide();
                        $('#WitholdDeduct-error').html("");
                        $('#defpaymentDiv').hide();
                        $('#defaultpayment-error').html("");
                        $('#allowedcrsales').hide();
                    } else if (cc == "Person") {
                        $('#tinDiv').hide();
                        $('#TinNumber').val("");
                        $('#tin-error').html("");
                        $('#vatRegDiv').hide();
                        $('#VatNumber').val("");
                        $('#VatNumber-error').html("");
                        $('#mrcDiv').hide();
                        $('#MrcNumber').val("");
                        $('#mrc-error').html("");
                        $('#vatDiv').hide();
                        $('#VatDeduct').val("");
                        $('#VatDeduct-error').html("");
                        $('#withDiv').hide();
                        $('#WitholdDeduct').val("");
                        $('#WitholdDeduct-error').html("");
                        $('#defpaymentDiv').show();
                        $('#defaultpayment-error').html("");
                        $('#allowedcrsales').show();
                    } else {
                        $('#tinDiv').hide();
                        $('#TinNumber').val("");
                        $('#tin-error').html("");
                        $('#vatRegDiv').hide();
                        $('#VatNumber').val("");
                        $('#VatNumber-error').html("");
                        $('#mrcDiv').hide();
                        $('#MrcNumber').val("");
                        $('#mrc-error').html("");
                        $('#vatDiv').hide();
                        $('#VatDeduct').val("");
                        $('#VatDeduct-error').html("");
                        $('#withDiv').hide();
                        $('#WitholdDeduct').val("");
                        $('#WitholdDeduct-error').html("");
                        $('#defpaymentDiv').hide();
                        $('#DefaultPayment').val("");
                        $('#defaultpayment-error').html("");
                        $('#allowedcrsales').hide();
                    }
                    if (as == "Inactive" || as == "Block") {
                        $('#ReasonDiv').show();
                    } 
                    else if (as == "Active") {
                        $('#ReasonDiv').hide();
                    }
                    var dprices = data.cust.DefaultPrice;
                    if (dprices === "Wholeseller") {
                        $('#creditLimitDiv').hide();  
                        if(dpricedd===undefined){
                            $('.creditLimitPeriodDiv').hide();
                            $('#minpurchasediv').hide();
                            $('#wholesalerulediv').hide();
                        }
                        if(dpricedd!==undefined){
                            $('#wholesalerulediv').show();
                            $('.creditLimitPeriodDiv').show();
                            $('#minpurchasediv').show();
                        }
                        if(parseFloat(iswholesalebf)==0){
                            $('#minpurchasediv').show();
                        }
                        if(parseFloat(iswholesalebf)>=1){
                            $('#minpurchasediv').hide();
                        }
                    } 
                    else if (dprices === "Retailer") {
                        $('.creditLimitPeriodDiv').hide();
                        $('#wholesalerulediv').hide();
                        $('#minpurchasediv').hide();
                        $('#creditLimitDiv').hide();
                    }
                    $("#MinimumPurchaseAmount").prop("readonly", true);
                    $("#CreditLimitPeriod").prop("readonly", true);
                    $("#CreditLimit").prop("readonly", true);
                    creditLimitVal();
                    creditLimitPeriodVal();
                }
            });
        }
        //end edit customer modal open

        //update button click
        $('#updatecustomer').click(function(){
            var cc = CustomerCategory.value;
            var ast = ActiveStatus.value;
            var tn = document.getElementById("tin-error").innerHTML;
            var mc = document.getElementById("mrc-error").innerHTML;
            var em = document.getElementById("email-error").innerHTML;
            var wb = document.getElementById("Website-error").innerHTML;
            if (((ast == "Inactive" || ast == "Block") && document.getElementById("Reason").value == "") || (tn !=
                    "" || mc != "" || em != "" || wb != "")) {
                if ((ast == "Inactive" || ast == "Block") && document.getElementById("Reason").value == "") {
                    $('#Reason-error').html("Reason is required");
                }
                if (tn != "" || mc != "" || em != "" || wb != "") {
                    toastrMessage('error',"Check your inputs","Error");
                }
                toastrMessage('error',"Check your inputs","Error");
            } else {
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                $('#name-error').html("");
                $('#id-error').html("");
                $('#cuscategory-error').html("");
                $('#tin-error').html("");
                $('#VatNumber-error').html("");
                $('#mrc-error').html("");
                $('#VatDeduct-error').html("");
                $('#WitholdDeduct-error').html("");
                $('#defaultpayment-error').html("");
                $('#PhoneNumber-error').html("");
                $('#OfficePhoneNumber-error').html("");
                $('#Address-error').html("");
                $('#Country-error').html("");
                $('#Memo-error').html("");
                $('#status-error').html("");
                $('#Reason-error').html("");
                $.ajax({
                    url: '/customerUpdate',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                        $('#updatecustomer').text('Updating...');
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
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
                            if (data.errors.name) {
                                $('#name-error').html(data.errors.name[0]);
                            }
                            if (data.errors.CustomerId) {
                                $('#id-error').html(data.errors.CustomerId[0]);
                            }
                            if (data.errors.CustomerCategory) {
                                $('#cuscategory-error').html(data.errors.CustomerCategory[0]);
                            }
                            if (data.errors.TinNumber) {
                                $('#tin-error').html(data.errors.TinNumber[0]);
                            }
                            if (data.errors.VatNumber) {
                                $('#VatNumber-error').html(data.errors.VatNumber[0]);
                            }
                            if (data.errors.MrcNumber) {
                                $('#mrc-error').html(data.errors.MrcNumber[0]);
                            }
                            if (data.errors.VatDeduct) {
                                $('#VatDeduct-error').html(data.errors.VatDeduct[0]);
                            }
                            if (data.errors.WitholdDeduct) {
                                $('#WitholdDeduct-error').html(data.errors.WitholdDeduct[0]);
                            }
                            if (data.errors.PhoneNumber) {
                                $('#PhoneNumber-error').html(data.errors.PhoneNumber[0]);
                            }
                            if (data.errors.OfficePhoneNumber) {
                                $('#OfficePhoneNumber-error').html(data.errors.OfficePhoneNumber[0]);
                            }
                            if (data.errors.EmailAddress) {
                                $('#email-error').html(data.errors.EmailAddress[0]);
                            }
                            if (data.errors.Address) {
                                $('#Address-error').html(data.errors.Address[0]);
                            }
                            if (data.errors.Website) {
                                $('#Website-error').html(data.errors.Website[0]);
                            }
                            if (data.errors.Country) {
                                $('#Country-error').html(data.errors.Country[0]);
                            }
                            if (data.errors.Memo) {
                                $('#Memo-error').html(data.errors.Memo[0]);
                            }
                            if (data.errors.CustomerStatus) {
                                $('#status-error').html(data.errors.CustomerStatus[0]);
                            }
                            if (data.errors.Reason) {
                                $('#Reason-error').html(data.errors.Reason[0]);
                            }
                            if (data.errors.IsAllowedCreditSales) {
                                $('#allowedcreditsales-error').html("Credit sales field is required");
                            }
                            if (data.errors.CreditSalesLimitStart) {
                                var text=data.errors.CreditSalesLimitStart[0];
                                text = text.replace("credit sales limit start", "credit sales min amount");
                                $('#creditlimitstart-error').html(text);
                            }
                            if (data.errors.CreditSalesLimitEnd) {
                                var text=data.errors.CreditSalesLimitEnd[0];
                                text = text.replace("credit sales limit end", "credit sales max amount");
                                text=text.replace("credit sales limit start", "credit sales min amount");
                                $('#creditlimitend-error').html(text);
                            }
                            if (data.errors.CreditLimit) {
                                var text=data.errors.CreditLimit[0];
                                text = text.replace("The credit limit", "The days/ period amount");
                                $('#creditlimit-error').html(text);
                            }
                            if (data.errors.CreditSalesLimitDay) {
                                var text=data.errors.CreditSalesLimitDay[0];
                                text = text.replace("credit sales limit day", "credit sales payment term");
                                $('#creditslimit-error').html(text);
                            }
                            if (data.errors.MinimumPurchaseAmount) {
                                var text=data.errors.MinimumPurchaseAmount[0];
                                text = text.replace("The minimum", "First purchase amount");
                                $('#minpuramount-error').html(text);
                            }
                            if (data.errors.CreditSalesAdditionPercentage) {
                                $('#creditsalesadd-error').html(data.errors.CreditSalesAdditionPercentage[0]);
                            }
                            $('#updatecustomer').text('Update');
                            toastrMessage('error',"Check your inputs","Error");
                        }
                        if (data.success) {
                            $('#updatecustomer').text('Update');
                            toastrMessage('success',"Successful","Success");
                            $("#inlineForm").modal('hide');
                            $("#Register")[0].reset();
                            gblIndex= gblIndex;
                            var oTable = $('#customerdatatables').dataTable();
                            oTable.fnDraw(false);
                            $('#ReasonDiv').hide();
                            $('#defpaymentDiv').show(); //show defaultpayment
                            $('#savenewbutton').show();
                            $('#savebutton').show();
                            $('#updatecustomer').hide();
                        }
                    },
                });
            }
        });
        //End of update button click

        //Start show customer doc info
        function customerInfo(recordId){
            createCustomerInfoFn(recordId);
            cusSuppTabMgtInfoFn();
            $("#cusInfoModal").modal('show');
        }
        //End show customer doc info

        function createCustomerInfoFn(recordId){
            $(".info-default-off-containers").hide();
            $('.major-tab-info').hide();
            $.ajax({
                type: "get",
                url: "{{ url('showCustomerInfo') }}" + '/' + recordId,
                dataType: "json",
                beforeSend: function() {
                    blockPage(cardSection, 'Fetching customer and/or supplier data...');
                },
                success: async function(data) {
                    $("#statusid").val(recordId);
                    await getCustomerDataFn(data);
                    await getMRCDataFn(recordId);
                    await getDocumentDataFn(recordId);
                    unblockPage(cardSection);
                },
                error: function() {
                    unblockPage(cardSection);
                }
            });
        }

        function getCustomerDataFn(data){
            var action_log = "";
            var action_links = "";
            var lidata = "";
            var mrc_link = "";
            var upload_doc_link = "";
            var comments;
            var totalsales = 0;
            var totalcredit = 0;
            var totaldebit = 0;
            var totalnetpay = 0;
            var maxcreditlimit = 0;
            var setleamount = 0;
            var outstandingbalance = 0;
            var remainincredit = 0;
            var creditflag = 0;
            var recordId = data.rec_id;
            
            $.each(data.crLimit, function (key, value) {
                totalsales = value.TotalSales;
            });

            $.each(data.cusHeader, function (key, value) { 
                var customer_category = value.CustomerCategory;
                $('#entity_lbl').text(value.entity);
                $('#cusinfocustomercategory').text(customer_category);
                $('#is_foreigner_lbl').text(value.is_foreigner == 1 ? "Yes" : "No");
                $('#cusinfoId').text(value.Code);
                $('#cusinfoName').text(value.Name);
                $('#customeramehidde').val(value.Name);
                $('#sector_lbl').text(value.sector_name);

                $('#customer_tin_td').html(value.TinNumber == null || value.TinNumber == "" ? "" : `<a class="info_lbl" id="cusinfotinno" style="font-weight:bold;text-decoration:underline;color:blue;">${value.TinNumber}</a>`);
                $('#customer_vat_td').html(value.VatNumber == null || value.VatNumber == "" ? "" : `<a class="info_lbl" id="cusinfovatno" style="font-weight:bold;text-decoration:underline;color:blue;">${value.VatNumber}</a>`);
                $('#cusinfovatp').html(`${value.VatType} %`);
                $('#cusinfowitholdp').html(`${value.Witholding} %`);
                $('#memo_lbl').text(value.Memo);
                $('#cusinfostatus').html(value.ActiveStatus == "Active" ?
                    `<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:12px;'>${value.ActiveStatus}</span>` :
                    `<span style='color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b;font-size:12px;'>${value.ActiveStatus}</span>`
                );

                $('#cusinfophoneno').text(value.PhoneNumber);
                $('#cusinfoofficephoneno').text(value.OfficePhone);
                $('#cusinfoemailaddress').text(value.EmailAddress);
                $('#cusinfocountry').text(value.Country);
                $('#city_lbl').text(value.city_name);
                $('#subcity_lbl').text(value.subcity_name);
                $('#woreda_lbl').text(value.woreda == 0 ? "" : value.woreda);
                $('#houseno_lbl').text(value.house_no);
                $('#cusinfoaddress').text(value.Address);

                $('#assigned_purchaser_lbl').text(value.assigned_purchaser_name);
                $('#payment_type_lbl').text(value.purchase_payment_type);
                $('#payment_term_lbl').text(value.pur_payment_term);
                $('#activity_lbl').text(value.activity_name);

                $('#assigned_sales_person_lbl').text(value.assigned_sales_person_name);
                $('#cusinfocreditamount').text(isNaN(parseFloat(value.MinimumPurchaseAmount)) ? "" : numformat(parseFloat(value.MinimumPurchaseAmount).toFixed(2)));
                $('#cusinfocreditlimitper').text(value.CreditLimitPeriod);
                $('#cusinfocreditlimit').text(isNaN(parseFloat(value.CreditLimit)) ? "" : numformat(parseFloat(value.CreditLimit).toFixed(2)));

                $('#isallowedcrinfolbl').text(value.IsAllowedCreditSales);
                $('#creditminsalesinfo').text(isNaN(parseFloat(value.CreditSalesLimitStart)) ? "" : numformat(parseFloat(value.CreditSalesLimitStart).toFixed(2)));
                $('#creditmaxsalesinfo').text(value.CreditSalesLimitFlag == 1 ? "Unlimited" : (isNaN(parseFloat(value.CreditSalesLimitEnd)) ? "" : numformat(parseFloat(value.CreditSalesLimitEnd).toFixed(2))));
                $('#creditsaleslimitdayinfo').text(`${value.CreditSalesLimitDay} days`);
                $('#creditsalesadditioninfo').text(`${value.CreditSalesAdditionPercentage} %`);
                $('#settleoutstandinginfo').text(value.SettleAllOutstanding == 1 ? "Yes" : "No");

                value.purchase_payment_type == "Credit" ? $('#payment-term-tr').show() : $('#payment-term-tr').hide();
                value.IsAllowedCreditSales == "Allow" ? $('#credit-sales-tr').show() : $('#credit-sales-tr').hide();
                value.DefaultPrice == "Retailer" ? $('#price-type-tr').hide() : $('#price-type-tr').show();
                value.SettleAllOutstanding == 1 ? $('#remainingcreditbalancetr').hide() : $('#remainingcreditbalancetr').hide();

                if(customer_category == "Customer"){
                    $('.info-sales-tab').show();
                    $('#info-mrc-tab').hide();
                    $('#info-mrc-view').hide();
                    cusSuppActiveDocTabFn();
                    mrc_link = "";
                }
                else if(customer_category == "Supplier"){
                    $('.info-purchase-tab').show();
                    $('#info-mrc-tab').show();
                    $('#info-mrc-view').show();
                    cusSuppActiveMRCTabFn();
                    mrc_link = `@can('Customer-MRC')
                    <li>
                        <a class="dropdown-item" id="addmrcbutton" onclick="addMRCFn(${recordId})" title="Open mrc manage form">
                            <span><i class="fas fa-sliders-h"></i> Manage MRC</span>
                        </a>
                    </li>
                    @endcan`;
                }
                else if(customer_category == "Customer&Supplier"){
                    $('.major-tab-info').show();
                    $('#info-mrc-tab').show();
                    $('#info-mrc-view').show();
                    cusSuppActiveMRCTabFn();
                    mrc_link = `@can('Customer-MRC')
                    <li>
                        <a class="dropdown-item" id="addmrcbutton" onclick="addMRCFn(${recordId})" title="Open mrc manage form">
                            <span><i class="fas fa-sliders-h"></i> Manage MRC</span>
                        </a>
                    </li>
                    @endcan`;
                }
                else{
                    $('.major-tab-info').hide();
                    $('#info-mrc-tab').hide();
                    $('#info-mrc-view').hide();
                    cusSuppActiveDocTabFn();
                    mrc_link = "";
                }

                var creditLimit = value.CreditLimit;
                var creditLimitPer = value.CreditLimitPeriod;
                var dprice = value.DefaultPrice;
                var isallowed = value.IsAllowedCreditSales;
                var settleoutstanding = value.SettleAllOutstanding;
                var isunlimitedcrsales = value.CreditSalesLimitFlag;
                var customercat = value.CustomerCategory;
                var iswholesale = value.IsWholesaleBefore;
                var salesamount = value.salesamount;
                maxcreditlimit = value.CreditSalesLimitEnd;
                creditflag = value.CreditSalesLimitFlag;
                switch (value.CustomerCategory) {
                    case 'Customer':
                        $('#addmrcbutton').hide();
                        break;
                    case 'Person':
                        $('#addmrcbutton').hide();
                        break;
                    default:
                        $('#addmrcbutton').show();
                        break;
                }

                $('#totalsalesondemiss').text(isNaN(parseFloat(salesamount)) ? "" : numformat(parseFloat(salesamount).toFixed(2)));
                
                if(customercat == "Customer" || customercat == "Customer&Supplier" || customercat == "Person"){
                    $('#isallowedcrinfo').show();
                    $('#creditsalesinfodiv').show();
                }
                if(customercat == "Supplier" || customercat == "Foreigner-Supplier"){
                    $('#isallowedcrinfo').hide();
                    $('#creditsalesinfodiv').hide();
                }

                switch (dprice) {
                    case 'Wholeseller':
                            $('#totalsalesondemisstr').show();
                            $('#wholesalerule').show();
                            switch (iswholesale) {
                                case 0: 
                                    $('#cusinfodefaultpayment').html("<label style='color:#ff9f43'>New Wholesale</label>");
                                    break;
                                default:
                                        if(parseFloat(salesamount)<parseFloat(creditLimit)){
                                            $('#cusinfodefaultpayment').html("<label style='color:#ea5455'>Wholesale Expire</label>");
                                        } else{
                                            $('#cusinfodefaultpayment').html("<label style='color:#7367f0'>Wholesale</label>");
                                        }
                                    break;
                            }
                        break;
                    default:
                        $('#cusinfodefaultpayment').html("Retail");
                        $('#totalsalesondemisstr').show();
                        $('#totalsalesongohtr').hide();
                        $('#wholesalerule').hide();
                        break;
                }
            });

            $.each(data.settlementdata, function (index, value) { 
                setleamount = value.setleamount;
            });

            $.each(data.totalcredit, function (index, value) { 
                totalcredit = value.totalcredit;
                totalnetpay = value.totalnetpay;
            });

            outstandingbalance = parseFloat(totalcredit) - parseFloat(setleamount);
            totaldebit = totalcredit;
            remainincredit = parseFloat(maxcreditlimit) - parseFloat(outstandingbalance);
            $('#creditsalesnetpay').text(isNaN(parseFloat(totaldebit)) ? "" : numformat(parseFloat(totaldebit).toFixed(2)));
            $('#settledamountlbl').text(isNaN(parseFloat(setleamount)) ? "" : numformat(parseFloat(setleamount).toFixed(2)));
            $('#outstandinglbl').text(isNaN(parseFloat(outstandingbalance)) ? "" : numformat(parseFloat(outstandingbalance).toFixed(2)));

            var tin_tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_tin_data, function(key, value) {
                tin_tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            tin_tradename += `</div></div>`;
            $('#info_tradename_container_tin').html(tin_tradename);

            var vat_tradename = `<div class="card shadow-none m-0" style="background-color: #fff1e3 !important;border-color:white;"><div class="card-body pt-0 pr-0 pb-0 pl-1">`;
            $.each(data.customer_vat_data, function(key, value) {
                vat_tradename += `<label style="font-size:11px;font-weight:bold"><i class="fas fa-check"></i> ${value.customer}</label></br>`;
            });
            vat_tradename += `</div></div>`;
            $('#info_tradename_container_vat').html(vat_tradename);

            $.each(data.activitydata, function(key, value) {
                var classes = "";
                if (value.action == "Edited") {
                    classes = "warning";
                } else if (value.action == "Created") {
                    classes = "success";
                } else {
                    classes = "secondary";
                }
                lidata += `<li class="timeline-item"><span class="timeline-point timeline-point-${classes} timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">${value.action}</h6><span class="text-muted"><i class="fa-regular fa-user"></i> ${value.FullName}</span></br><span class="text-muted"><i class="fa-regular fa-clock"></i> ${value.time}</span></div></li>`;
            });

            $("#universal-action-log-canvas").empty().append(lidata);

            action_links = `
                <li>
                    <a class="dropdown-item viewCustomerAction" onclick="viewCustomerFn(${recordId})" data-id="viewactionbtn${recordId}" id="viewactionbtn${recordId}" title="View user log">
                        <span><i class="fa-solid fa-eye"></i> View User Log</span>  
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @can('Customer-Edit')
                <li>
                    <a class="dropdown-item customereditbutton" onclick="editCustomerFn(${recordId})" data-id="customereditbutton${recordId}" id="customereditbutton" title="Open customer and/or supplier edit page">
                        <span><i class="fa-solid fa-pencil"></i> Edit</span>  
                    </a>
                </li>
                @endcan
                @can('Customer-Delete')
                <li>
                    <a class="dropdown-item customerdeletebutton" onclick="deleteCustomerFn(${recordId})" data-id="customerdeletebutton${recordId}" id="customerdeletebutton" title="Open customer and/or supplier delete confirmation">
                    <span><i class="fa-solid fa-xmark"></i> Delete</span>  
                    </a>
                </li>
                @endcan
                <li><hr class="dropdown-divider"></li>
                ${mrc_link}
                <li>
                    <a class="dropdown-item" id="documentuploadbutton" onclick="openDocumentUploadFn(${recordId})" title="Open document upload form">
                        <span><i class="fa-regular fa-cloud-arrow-up"></i> Document Upload</span>
                    </a>
                </li>`;

            $("#customer_action_ul").empty().append(action_links);
            $(".infoscl").collapse('show'); 
        }

        function getMRCDataFn(recordId){
            $('#cusinfodetail').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                autoWidth: false,
			    deferRender: true,
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-sm-4 col-md-5 col-6'f><'col-sm-3 col-md-2 col-6'><'col-sm-3 col-md-2 col-6'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    url: '/showCustomerDetail/' + recordId,
                    type: 'GET',
                    dataType: "json"
                },
                columns: [
                    { data: 'DT_RowIndex',width:"3%"},
                    { data: 'MRCNumber',name: 'MRCNumber',width:"34%"}, 
                    { data: 'remark',name: 'remark',width:"33%"}, 
                    { data: 'ActiveStatus',name: 'ActiveStatus',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Active"){
                                return `<span class="badge bg-success bg-glow">${data}</span>`;
                            }
                            else if(data == "Inactive"){
                                return `<span class="badge bg-danger bg-glow">${data}</span>`;
                            }
                            else{
                                return `<span class="badge bg-warning bg-glow">${data}</span>`;
                            }
                        },
                        width:"30%"
                    }, 
                ],
            });
        }

        function getDocumentDataFn(recordId){
            $('#info-document-datatable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                info: false,
                searchHighlight: true,
                "order": [
                    [0, "asc"]
                ],
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                autoWidth: false,
                deferRender: true,
                dom: "<'row'<'col-sm-4 col-md-5 col-6'f><'col-sm-3 col-md-2 col-6'><'col-sm-3 col-md-2 col-6'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/showCustomerDocumentData/' + recordId,
                    type: 'POST',
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data: 'DT_RowIndex',
                        width: '3%',
                    },
                    {
                        data: 'doc_type',
                        name: 'doc_type',
                        width: '13%',
                    },
                    {
                        data: 'date',
                        name: 'date',
                        width: '13%',
                    },
                    {
                        data: 'expiry_date',
                        name: 'expiry_date',
                        width: '13%',
                    },
                    {
                        data: 'actual_file_name',
                        name: 'actual_file_name',
                        width: '22%',
                        "render": function(data, type, row, meta) {
                            return `<a style="text-decoration:underline;color:blue;" onclick=openDocFn("${row.id}","${row.doc_name}","${row.upload_type}")>${data}</a>`;
                        }
                    },
                    {
                        data: 'allow_trade_with_expiry',
                        name: 'allow_trade_with_expiry',
                        width: '13%',
                    },
                    {
                        data: 'remark',
                        name: 'remark',
                        width: '13%',
                    },
                    {
                        data: 'status',
                        name: 'status',
                        "render": function(data, type, row, meta) {
                            if (data == "Active") {
                                return `<span class="badge bg-success bg-glow">${data}</span>`;
                            } else if (data == "Inactive") {
                                return `<span class="badge bg-danger bg-glow">${data}</span>`;
                            } else {
                                return `<span class="badge bg-warning bg-glow">${data}</span>`;
                            }
                        },
                        width: "10%"
                    },
                ],
            });
        }

        function viewCustomerFn(recordId) {
            $("#action-log-title").html("User Log Information");
            $("#action-log-universal-modal").modal('show');
        }

        $(document).on('click', '#cusinfotinno', function(e) {
            e.preventDefault(); // Prevent page jump
            $('#tin_info_tr').toggle();
        });

        $(document).on('click', '#cusinfovatno', function(e) {
            e.preventDefault(); // Prevent page jump
            $('#vat_info_tr').toggle();
        });

        //Start show blacklist doc info
        $(document).on('click', '.blInfo', function() {
            var comments;
            var recordId = $(this).data('id');
            var cusName = $(this).data('name');
            var statusval = $(this).data('status');
            $("#statusid").val(recordId);
            $.get("/showBlInfo" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.blHeader.length;
                for (var i = 0; i <= len; i++) {
                    $('#blinfoId').text(data.blHeader[i].Code);
                    $('#blinfoName').text(data.blHeader[i].Name);
                    $('#blinfocustomercategory').text(data.blHeader[i].CustomerCategory);
                    $('#blinfodefaultpayment').text(data.blHeader[i].DefaultPrice);
                    $('#blinfotinno').text(data.blHeader[i].TinNumber);
                    $('#blinfovatno').text(data.blHeader[i].VatNumber);
                    $('#blinfovatp').text(data.blHeader[i].VatType);
                    $('#blinfowitholdp').text(data.blHeader[i].Witholding);
                    $('#blinfophoneno').text(data.blHeader[i].PhoneNumber);
                    $('#blinfoofficephoneno').text(data.blHeader[i].OfficePhone);
                    $('#blinfoemailaddress').text(data.blHeader[i].EmailAddress);
                    $('#blinfoaddress').text(data.blHeader[i].Address);
                    $('#blinfowebsite').text(data.blHeader[i].Website);
                    $('#blinfocountry').text(data.blHeader[i].Country);
                }
            })
            $('#blinfodetail').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: false,
                info: false,
                "order": [
                    [0, "asc"]
                ],
                "lengthMenu": [50,100],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: '/showBlDetail/' + cusName,
                    type: 'GET',
                    dataType: "json",
                    beforeSend: function () { 
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                },
                columns: [{
                    data: 'MRCNumber',
                    name: 'MRCNumber'
                }, ],
            });
            // var rTable = $('#blinfodetail').dataTable();
            // rTable.fnDraw(false);
            $("#blInfoModal").modal('show');
        });
        //End show blacklist doc info

        //------Start collapsible------
        $(document).on('show.bs.collapse hide.bs.collapse', '.collapse', function (e) {
            e.stopPropagation();
            const collapse = $(this);
            const container = collapse.closest('.card, .modal-content, .row');
            const infoTarget = container.find('.customer_header_info');
            const collapseId = collapse.attr('id');
            const trigger = $(`[data-target="#${collapseId}"], [data-bs-target="#${collapseId}"]`);

            const isOpening = e.type === 'show';

            $('.toggle-text-label').html(isOpening ? 'Collapse' : 'Expand');
            $('.collapse-icon').html(isOpening ? '<i class="fas text-secondary fa-minus-circle"></i>' : '<i class="fas text-secondary fa-plus-circle"></i>');

            if (isOpening) {
                const originalHeader = `<i class="fas fa-database"></i> General Information`;
                infoTarget.html(originalHeader);
            } 
            else {
                // Section is COLLAPSING: Show the data summary
                const cus_id = container.find('#cusinfoId').text().trim();
                const cus_name = container.find('#cusinfoName').text().trim();
                const cus_tin = container.find('#cusinfotinno').text().trim();
                const cus_status = container.find('#cusinfostatus').text().trim();
                const summaryItem = `
                    ID: <b>${cus_id}</b>,
                    Name: <b>${cus_name}</b>,
                    TIN: <b>${cus_tin}</b>,
                    Status: <b style="color: ${cus_status == "Active" ? "#28c76f" : "#ea5455"}">${cus_status}</b>`;

                infoTarget.html(summaryItem);
            }
        });
        //------End collapsible-------

        //MRC Search Customer
        function OpenSearchCustomer() {
            $('#blname').hide();
            $('#SearchCusNameDiv').show();
            $('#searchCustomeropen').hide();
            $('#searchCustomerclose').show();
        }
        function CloseSearchCustomer() {
            $('#blname').show();
            $('#SearchCusNameDiv').hide();
            $('#searchCustomeropen').show();
            $('#searchCustomerclose').hide();
        }
        //MRC Search customer ends
        //Start Save Blacklist records and close
        $('body').on('click', '#saveblbutton', function() {
            var tn = document.getElementById("bltin-error").innerHTML;
            var em = document.getElementById("blemail-error").innerHTML;
            var wb = document.getElementById("blWebsite-error").innerHTML;
            if ((tn != "" || em != "" || wb != "")) {
                if (tn != "" || em != "" || wb != "") {
                    toastrMessage('error',"Check your inputs","Error");
                }
                toastrMessage('error',"Check your inputs","Error");
            } else {
                var registerForm = $("#BlacklistRegister");
                var cname = document.forms['BlacklistRegister'].elements['blname'].value;
                var formData = registerForm.serialize();
                $('#blname-error').html("");
                $('#blid-error').html("");
                $('#blVatNumber-error').html("");
                $('#blPhoneNumber-error').html("");
                $('#blOfficePhoneNumber-error').html("");
                $('#blAddress-error').html("");
                $('#blCountry-error').html("");
                $('#blMemo-error').html("");
                $.ajax({
                    url: '/saveblacklist',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                        $('#saveblbutton').text('Saving...');
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.errors) {
                            if (data.errors.name) {
                                $('#blname-error').html(data.errors.name[0]);
                            }
                            if (data.errors.CustomerId) {
                                $('#blid-error').html(data.errors.CustomerId[0]);
                            }
                            if (data.errors.TinNumber) {
                                $('#bltin-error').html(data.errors.TinNumber[0]);
                            }
                            if (data.errors.VatNumber) {
                                $('#blVatNumber-error').html(data.errors.VatNumber[0]);
                            }
                            if (data.errors.PhoneNumber) {
                                $('#blPhoneNumber-error').html(data.errors.PhoneNumber[0]);
                            }
                            if (data.errors.OfficePhoneNumber) {
                                $('#blOfficePhoneNumber-error').html(data.errors.OfficePhoneNumber[0]);
                            }
                            if (data.errors.EmailAddress) {
                                $('#blemail-error').html(data.errors.EmailAddress[0]);
                            }
                            if (data.errors.Address) {
                                $('#blAddress-error').html(data.errors.Address[0]);
                            }
                            if (data.errors.Website) {
                                $('#blWebsite-error').html(data.errors.Website[0]);
                            }
                            if (data.errors.Country) {
                                $('#blCountry-error').html(data.errors.Country[0]);
                            }
                            if (data.errors.Memo) {
                                $('#blMemo-error').html(data.errors.Memo[0]);
                            }
                            $('#saveblbutton').text('Save & Close');
                            toastrMessage('error',"Check your inputs","Error");
                        }
                        if (data.success) {
                            $('#saveblbutton').text('Save & Close');
                            toastrMessage('success',"Successful","Success");
                            $("#blacklistInlineForm").modal('hide');
                            $("#BlacklistRegister")[0].reset();
                            var oTable = $('#datatable-crud-bl').dataTable();
                            oTable.fnDraw(false);
                            var cTable = $('#customerdatatables').dataTable();
                            cTable.fnDraw(false);
                            $('#savenewblbutton').show();
                            $('#saveblbutton').show();
                            $('#updateblcustomer').hide();
                            $('#blNameSearch').val(null).trigger('change');
                            $('#blCountry').val(null).trigger('change');
                        }
                    },
                });
            }
        });
        //End Save blacklist records
        //Start Save and new Blacklist records and close
        $('body').on('click', '#savenewblbutton', function() {
            var tn = document.getElementById("bltin-error").innerHTML;
            var em = document.getElementById("blemail-error").innerHTML;
            var wb = document.getElementById("blWebsite-error").innerHTML;
            if ((tn != "" || em != "" || wb != "")) {
                if (tn != "" || em != "" || wb != "") {
                    toastrMessage('error',"Check your inputs","Error");
                }
                toastrMessage('error',"Check your inputs","Error");
            } else {
                var registerForm = $("#BlacklistRegister");
                var cname = document.forms['BlacklistRegister'].elements['blname'].value;
                var formData = registerForm.serialize();
                $('#blname-error').html("");
                $('#blid-error').html("");
                $('#blVatNumber-error').html("");
                $('#blPhoneNumber-error').html("");
                $('#blOfficePhoneNumber-error').html("");
                $('#blAddress-error').html("");
                $('#blCountry-error').html("");
                $('#blMemo-error').html("");
                $.ajax({
                    url: '/saveblacklist',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                        $('#savenewblbutton').text('Saving...');
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.errors) {
                            if (data.errors.name) {
                                $('#blname-error').html(data.errors.name[0]);
                            }
                            if (data.errors.CustomerId) {
                                $('#blid-error').html(data.errors.CustomerId[0]);
                            }
                            if (data.errors.TinNumber) {
                                $('#bltin-error').html(data.errors.TinNumber[0]);
                            }
                            if (data.errors.VatNumber) {
                                $('#blVatNumber-error').html(data.errors.VatNumber[0]);
                            }
                            if (data.errors.PhoneNumber) {
                                $('#blPhoneNumber-error').html(data.errors.PhoneNumber[0]);
                            }
                            if (data.errors.OfficePhoneNumber) {
                                $('#blOfficePhoneNumber-error').html(data.errors.OfficePhoneNumber[0]);
                            }
                            if (data.errors.EmailAddress) {
                                $('#blemail-error').html(data.errors.EmailAddress[0]);
                            }
                            if (data.errors.Address) {
                                $('#blAddress-error').html(data.errors.Address[0]);
                            }
                            if (data.errors.Website) {
                                $('#blWebsite-error').html(data.errors.Website[0]);
                            }
                            if (data.errors.Country) {
                                $('#blCountry-error').html(data.errors.Country[0]);
                            }
                            if (data.errors.Memo) {
                                $('#blMemo-error').html(data.errors.Memo[0]);
                            }
                            $('#savenewblbutton').text('Save & New');
                            toastrMessage('error',"Check your inputs","Error");
                        }
                        if (data.success) {
                            $('#savenewblbutton').text('Save & New');
                            toastrMessage('success',"Successful","Success");
                            $("#BlacklistRegister")[0].reset();
                            var oTable = $('#datatable-crud-bl').dataTable();
                            oTable.fnDraw(false);
                            var cTable = $('#customerdatatables').dataTable();
                            cTable.fnDraw(false);
                            $('#savenewblbutton').show();
                            $('#saveblbutton').show();
                            $('#updateblcustomer').hide();
                            $('#blname').show();
                            $('#SearchCusNameDiv').hide();
                            $('#searchCustomeropen').show();
                            $('#searchCustomerclose').hide();
                            $('#myModalLabel334').html("Register Blacklist");
                            $('#blNameSearch').val(null).trigger('change');
                            $('#blCountry').val(null).trigger('change');
                        }
                    },
                });
            }
        });
        //End Save and new blacklist records
        //Start open modal with values
        $('body').on('click', '.editBlacklist', function() {
            $('.select2').select2();
            var customer_id = $(this).data('id');
            console.log('customer id=' + customer_id);
            $.get("blacklistedit" + '/' + customer_id, function(data) {
                $('#myModalLabel334').html("Update Blacklist");
                $('#savenewblbutton').hide();
                $('#saveblbutton').hide();
                $('#updateblcustomer').show();
                $('#blacklistInlineForm').modal('show');
                $('#blid').val(data.id);
                $('#blname').val(data.Name);
                $('#blcode').val(data.Code);
                $('#BlTinNumber').val(data.TinNumber);
                $('#blVatNumber').val(data.VatNumber);
                $('#blPhoneNumber').val(data.PhoneNumber);
                $('#blOfficePhone').val(data.OfficePhone);
                $('#blEmailAddress').val(data.EmailAddress);
                $('#blAddress').val(data.Address);
                $('#blWebsite').val(data.Website);
                $('#blCountry').select2('destroy');
                $('#blCountry').val(data.Country).select2();
                $('#blMemo').val(data.Memo);
            })
        });
        //end edit blacklist customer modal open
        //Start blacklist update code
        $('body').on('click', '#updateblcustomer', function() {
            var tn = document.getElementById("bltin-error").innerHTML;
            var em = document.getElementById("blemail-error").innerHTML;
            var wb = document.getElementById("blWebsite-error").innerHTML;
            if ((tn != "" || em != "" || wb != "")) {
                if (tn != "" || em != "" || wb != "") {
                    toastrMessage('error',"Check your inputs","Error");
                }
                toastrMessage('error',"Check your inputs","Error");
            } else {
                var registerForm = $("#BlacklistRegister");
                var cname = document.forms['BlacklistRegister'].elements['blname'].value;
                var formData = registerForm.serialize();
                $('#blname-error').html("");
                $('#blid-error').html("");
                $('#blVatNumber-error').html("");
                $('#blPhoneNumber-error').html("");
                $('#blOfficePhoneNumber-error').html("");
                $('#blAddress-error').html("");
                $('#blCountry-error').html("");
                $('#blMemo-error').html("");
                $.ajax({
                    url: '/updateblacklist',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                        $('#updateblcustomer').text('Updating...');
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.errors) {
                            if (data.errors.name) {
                                $('#blname-error').html(data.errors.name[0]);
                            }
                            if (data.errors.CustomerId) {
                                $('#blid-error').html(data.errors.CustomerId[0]);
                            }
                            if (data.errors.TinNumber) {
                                $('#bltin-error').html(data.errors.TinNumber[0]);
                            }
                            if (data.errors.VatNumber) {
                                $('#blVatNumber-error').html(data.errors.VatNumber[0]);
                            }
                            if (data.errors.PhoneNumber) {
                                $('#blPhoneNumber-error').html(data.errors.PhoneNumber[0]);
                            }
                            if (data.errors.OfficePhoneNumber) {
                                $('#blOfficePhoneNumber-error').html(data.errors.OfficePhoneNumber[0]);
                            }
                            if (data.errors.EmailAddress) {
                                $('#blemail-error').html(data.errors.EmailAddress[0]);
                            }
                            if (data.errors.Address) {
                                $('#blAddress-error').html(data.errors.Address[0]);
                            }
                            if (data.errors.Website) {
                                $('#blWebsite-error').html(data.errors.Website[0]);
                            }
                            if (data.errors.Country) {
                                $('#blCountry-error').html(data.errors.Country[0]);
                            }
                            if (data.errors.Memo) {
                                $('#blMemo-error').html(data.errors.Memo[0]);
                            }
                            $('#updateblcustomer').text('Update');
                            toastrMessage('error',"Check your inputs","Error");
                        }
                        if (data.success) {
                            $('#updateblcustomer').text('Update');
                            toastrMessage('success',"Successful","Success");
                            $("#blacklistInlineForm").modal('hide');
                            $("#BlacklistRegister")[0].reset();
                            var oTable = $('#datatable-crud-bl').dataTable();
                            oTable.fnDraw(false);
                            var cTable = $('#customerdatatables').dataTable();
                            cTable.fnDraw(false);
                            $('#savenewblbutton').show();
                            $('#saveblbutton').show();
                            $('#updateblcustomer').hide();
                            $('#blNameSearch').val(null).trigger('change');
                            $('#blCountry').val(null).trigger('change');
                        }
                    },
                });
            }
        });
        //End blacklist update code
        //Start get customer info
        $(document).ready(function() {
            $('#blNameSearch').on('change', function() {
                $('#blname-error').html("");
                $('#blname').show();
                $('#SearchCusNameDiv').hide();
                $('#searchCustomeropen').show();
                $('#searchCustomerclose').hide();
                $('#blname').val($("#blNameSearch").val());
                var nm = $('#blNameSearch').val();
                $.get("/showBlCustomerInfo" + '/' + nm, function(data) {
                    var len = data.length;
                    for (var i = 0; i <= len; i++) {
                        $('#blcode').val(data[i].Code);
                        $('#BlTinNumber').val(data[i].TinNumber);
                        $('#blVatNumber').val(data[i].VatNumber);
                    }
                })
            });
        });
        //End get customer info
        //Starts blacklist delete Modal With Value 
        $('#examplemodal-bldelete').on('show.bs.modal', function(event) {
            console.log('d')
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var name = button.data('name')
            console.log(id)
            var modal = $(this)
            modal.find('.modal-body #blcustid').val(id);
            modal.find('.modal-body #bldelcustname').val(name);
        });
        //End blacklist delete Modal With Value
        //Delete Records Starts
        $('#deleteblbtn').click(function() {
            var deleteForm = $("#deleteBlacklistForm");
            var formData = deleteForm.serialize();
            var bid = $('#blcustid').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/blacklistdelete/' + bid,
                type: 'DELETE',
                data: formData,
                beforeSend: function() {
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                    $('#deleteblbtn').text('Deleting...');
                },
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });     
                },
                success: function(data) {
                    $('#deleteblbtn').text('Delete');
                    toastrMessage('success',"Successful","Success");
                    $('#examplemodal-bldelete').modal('hide');
                    var oTable = $('#datatable-crud-bl').dataTable();
                    oTable.fnDraw(false);
                    var cTable = $('#customerdatatables').dataTable();
                    cTable.fnDraw(false);
                }
            })
        });
        //Delete Records Ends
        function showcusbtn() {
            $('#customeraddbtn').show();
            $('#blacklistaddbtn').hide();
            var cTable = $('#customerdatatables').dataTable();
            cTable.fnDraw(false);
        }
        function showblbtn() {
            $('#customeraddbtn').hide();
            $('#blacklistaddbtn').show();
            $('#addbldiv').show();
            var oTable = $('#datatable-crud-bl').dataTable();
            oTable.fnDraw(false);
        }
        function crPerLimitVal() {
            getaccesstoedit('#CreditLimitPeriod');
        }
        function crLimitVal() {
            
                getaccesstoedit('#CreditLimit');
        }
            function minpurdbl() {
            getaccesstoedit('#MinimumPurchaseAmount');
        }
        function credminval() {
            getaccesstoedit('#CreditSalesLimitStart');
        }
        function credmaxval() {
            getaccesstoedit('#CreditSalesLimitEnd');
        }
        function credlimitdayval() {
            getaccesstoedit('#CreditSalesLimitDay');
        }
        function credsalesperval() {
            getaccesstoedit('#CreditSalesAdditionPercentage');
        }
        
        function unlimiteddblcl() {
            getaccesstoedit('#CreditSalesLimitEnd');
        }
        function settdblval() {
            // $("#divsettleoutstanding :input").attr("disabled", false);
        }
        function addMRC() {
            $('#MrcNumber').val("");
            $('#mname-error').html("");
        }
        function getaccesstoedit(textfielid){
        var msgqoh= "There are peding/check sales on this customer TIN!<br>Are you sure do want to edit.";
        switch (textfielid) {
            case '#CreditLimitPeriod':
                var totalcreditsales=$('#normalsales').val();
            break;
            case '#CreditLimit':
                var totalcreditsales=$('#normalsales').val();
            break
            case '#MinimumPurchaseAmount':
                var totalcreditsales=$('#normalsales').val();
            break
            default:
                var totalcreditsales=$('#totalcreditsales').val();
                break;
        }
        switch (totalcreditsales) {
            case '0':
                $(textfielid).prop('readonly', false);
                break;
            default:
                Swal.fire({
                    title: 'Warning!',
                    html:  msgqoh,
                    icon: 'warning',
                    showCancelButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Close',
                    allowOutsideClick: false,
                    customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger ml-1'
                    },
                    buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                            $(textfielid).prop('readonly', false);
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            $(textfielid).prop('readonly', true);
                        }
                    });
                break;
        }
        }
        $('.openBlForm').click(function(){
            $("#blacklistInlineForm").modal('show');
            $('#blNameSearch').find('option').not(':first').remove();
            $.get("/getAllCustomers", function(data) {
                var len = data['cus'].length;
                for (var i = 0; i <= len; i++) {
                    var name = data['cus'][i].Name;
                    var id = data['cus'][i].id;
                    var option = "<option value='" + name + "'>" + name + "</option>";
                    $("#blNameSearch").append(option);
                    $('#blNameSearch').select2();
                }
            });
        });

        $('body').on('click', '.addcustomer', function () {
            resetFormFn();
            manageCustomerCodeFn();
            $('#operationType').val(1);
            $("#cus_sup_form_title").html('Add Customer and/or Supplier');
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled", false);
            $("#inlineForm").modal('show');
        });

        $('#TinNumber').keyup(function(e) {
            if ($(this).val().length >= 13) {
                $(this).val($(this).val().substr(0, 13));
            }
        });
        $('#BlTinNumber').keyup(function(e) {
            if ($(this).val().length > 13) {
                $(this).val($(this).val().substr(0, 13));
            }
        });
        $('#blVatNumber').keyup(function(e) {
            if ($(this).val().length > 10) {
                $(this).val($(this).val().substr(0, 10));
            }
        });
        $('#MRCNumber').keyup(function(e) {
            if ($(this).val().length > 10) {
                $(this).val($(this).val().substr(0, 10));
            }
        });
        $('#VatNumber').keyup(function(e) {
            if ($(this).val().length > 10) {
                $(this).val($(this).val().substr(0, 10));
            }
        });
        $('.AddMrcNum').keyup(function(e) {
            if ($(this).val().length > 10) {
                $(this).val($(this).val().substr(0, 10));
            }
        });
        function adjustprop(ele){
            $("#name").prop("readonly", false);
            $("#TinNumber").prop("readonly", false);
            $("#MRCNumber").prop("readonly", false);
            $("#VatNumber").prop("readonly", false);
            $("#CustomerCategory option[value!=100]").show();
        }
        function numformat(val){
            while (/(\d+)(\d{3})/.test(val.toString())){
            val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
            }
            return val;
    }
    </script>

@endsection