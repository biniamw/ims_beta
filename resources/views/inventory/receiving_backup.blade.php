@extends('layout.app1')
@section('title')
@endsection
@section('content')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom fit-content mb-0 pb-0">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-3" style="text-align: left !important;align-items: center;padding: 10px 5px;">
                                        <h3 class="card-title form_title">Goods Receiving</h3>
                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-6" style="text-align: center !important;">
                                        <ul class="nav nav-tabs justify-content-center" role="tablist"> 
                                            <li class="nav-item">
                                                <a class="nav-link active header-tab pur-view receiving-tab-view" id="purchase-tab" data-toggle="tab" href="#purchase-view" aria-controls="purchase-tab" role="tab" aria-selected="false" title="Purchase List"><i class="fas fa-dolly"></i><span class="tab-text">Purchase</span></a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link header-tab prd-view receiving-tab-view" id="production-tab" data-toggle="tab" href="#production-view" aria-controls="production-tab" role="tab" aria-selected="true" title="Production List"><i class="fas fa-industry"></i><span class="tab-text">Production</span></a>                                
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3" style="text-align: right !important;align-items: center;padding: 10px 5px;">
                                        <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="refreshReceivingDataFn()"><i class="fas fa-sync-alt"></i></button>
                                        @if (auth()->user()->can('Receiving-Add'))
                                        <button type="button" class="btn btn-gradient-info btn-sm addrecbutton header-prop" id="addrecbutton"><i class="fas fa-plus"></i><span class="header-text">&nbsp Add</span></button>
                                        @endcan 
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-datatable">
                            <div class="tab-content fit-content">
                                <div class="tab-pane active pur-view receiving-tab-view" id="purchase-view" aria-labelledby="purchase-view" role="tabpanel">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div class="row mt-1 border-bottom">
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-secondary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_draft_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Draft</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-warning mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_pending_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Pending</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-primary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_checked_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Checked</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-success mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_confirmed_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Confirmed</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-danger mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_void_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Void</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-secondary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-dolly"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 receiving_status_record_lbl" id="receiving_total_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Total</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>      
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div class="row main_datatable" id="receiving_tbl">
                                            <div style="width:99%; margin-left:0.5%;">
                                                <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover defaultdatatable mb-0 mobile-dt" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 0%;display:none;"></th>
                                                            <th style="width: 3%;">#</th>
                                                            <th style="width: 12%;" title="Good Receiving Voucher Number">GRV No.</th>
                                                            <th style="width: 13%;">Supplier Name</th>
                                                            <th style="width: 7%;" title="Taxpayer Identification Number">TIN</th>
                                                            <th style="width: 7%;">Payment Type</th>
                                                            <th style="width: 10%;">Station</th>
                                                            <th style="width: 8%;">Invoice Type</th>
                                                            <th style="width: 7%;" title="MRC Number">MRC No.</th>
                                                            <th style="width: 7%;" title="Document or FS Number">Doc/ FS No.</th>
                                                            <th style="width: 8%;" title="Invoice or Reference Number">Invoice/ Ref No.</th>
                                                            <th style="width: 7%;">Invoice Date</th>
                                                            <th style="width: 7%;">Status</th>
                                                            <th style="width: 4%;">Action</th>
                                                            <th style="width: 0%;display:none;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table table-sm"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="tab-pane prd-view receiving-tab-view" id="production-view" aria-labelledby="production-view" role="tabpanel">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div class="row mt-1 border-bottom">
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-secondary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_draft_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Draft</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-warning mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_pending_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Pending</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-primary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_checked_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Checked</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-success mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_confirmed_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Confirmed</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-danger mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_void_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Void</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-4 col-4 mb-1">
                                                <div class="stat-item">
                                                    <div class="media">
                                                        <div class="avatar bg-light-secondary mr-1">
                                                            <div class="avatar-content">
                                                                <i class="fas fa-industry"></i>
                                                            </div>
                                                        </div>
                                                        <div class="media-body my-auto mr-1">
                                                            <span class="font-weight-bolder mb-0 prd_rec_status_record_lbl" id="prd_rec_total_record_lbl"></span>
                                                            <p class="card-text font-small-3 mb-0">Total</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>      
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div class="row main_datatable" id="prd_tbl">
                                            <div style="width:99%; margin-left:0.5%;">
                                                <table id="laravel-datatable-crud-prd" class="display table-bordered table-striped table-hover defaultdatatable mb-0 mobile-dt" style="width: 100%">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 0%;display:none;"></th>
                                                            <th style="width: 3%;">#</th>
                                                            <th style="width: 15%;" title="Good Receiving Voucher Number">GRV No.</th>
                                                            <th style="width: 16%;" title="Production Number">Production No.</th>
                                                            <th style="width: 16%;" title="Requisition Number">Requisition No.</th>
                                                            <th style="width: 16%;">Station</th>
                                                            <th style="width: 15%;">Date</th>
                                                            <th style="width: 15%;">Status</th>
                                                            <th style="width: 4%;">Action</th>
                                                            <th style="width: 0%;display:none;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table table-sm"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" class="form-control" name="fiscalyearval" id="fiscalyearval" value="{{$fiscalyr}}" readonly/>
                            <input type="hidden" class="form-control" name="currentdateval" id="currentdateval" value="{{$curdate}}" readonly/>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!--Start Info Modal -->
    <div class="modal fade text-left fit-content" id="docInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title form_title" id="receivinginfomodaltitle">Receiving Information</h4>
                    <div class="row">
                        <div style="text-align: right;" class="form_title info_modal_title_lbl" id="statustitles"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>  
                </div>
                <form id="receivingInfoForm">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <section id="card-text-alignment">
                                        <div class="d-flex justify-content-between align-items-center cursor-pointer border-bottom" data-toggle="collapse" data-target=".infoscl" aria-expanded="true">
                                            <h5 class="mb-0 form_title receiving_header_info"><i class="far fa-info-circle"></i> Basic Information</h5>
                                            <div class="d-flex align-items-center header-tab">
                                                <span class="text-uppercase font-weight-bold mr-50 toggle-text-label tab-text">Collapse</span>
                                                <div class="collapse-icon">
                                                    <i class="fas text-secondary fa-minus-circle"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse show infoscl shadow pl-1 pr-1">
                                            <div class="row mb-1">
                                                
                                                <div class="col-xl-2 col-lg-12 col-md-12 col-sm-12 col-12 mt-1">
                                                    <div class="card shadow-none border m-0">
                                                        <div class="card-body">
                                                            <h4 class="card-title mb-0"></h4>
                                                            <table class="infotbl" style="width:100%;font-size:12px;">
                                                                <tr>
                                                                    <td><label class="info_lbl">Source Type</label></td>
                                                                    <td><label class="info_lbl" id="info_source_type" style="font-weight: bold;"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 mt-1 mb-1 info_common_div" id="info_purchase_div">
                                                    <div class="card shadow-none border m-0">
                                                        <div class="card-body mb-0">
                                                            <h6 class="card-title mb-0"><i class="fas fa-dolly"></i> Purchase Information</h6>
                                                            <hr class="my-50">
                                                            <div class="row">
                                                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                                                    <table class="infotbl" style="width:100%;font-size:12px;">
                                                                        <tr>
                                                                            <td><label class="info_lbl">Supplier Name</label></td>
                                                                            <td><label class="info_lbl" id="infoDocCustomerName" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label class="info_lbl">Payment Type</label></td>
                                                                            <td><label class="info_lbl" id="infoDocPaymentType" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label class="info_lbl">Receiving Type</label></td>
                                                                            <td><label class="info_lbl" id="infoVoucherStatus" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr class="receipt-prop">
                                                                            <td><label class="info_lbl">Invoice Type</label></td>
                                                                            <td><label class="info_lbl" id="infoDocVoucherType" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 receipt-prop">
                                                                    <table class="infotbl" style="width:100%;font-size:12px;">
                                                                        <tr>
                                                                            <td><label class="info_lbl" title="Document or FS Number">Doc/ FS No.</label></td>
                                                                            <td><label class="info_lbl" id="infoDocVoucherNumber" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label class="info_lbl" title="Invoice Number">Invoice No.</label></td>
                                                                            <td><label class="info_lbl" id="infoinvoicenumber" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label class="info_lbl" title="MRC Number">MRC No.</label></td>
                                                                            <td><label class="info_lbl" id="infoDocMrcNumber" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr id="infowitholdrectr">
                                                                            <td><label class="info_lbl" title="Withholding Receipt Number">Withholding Rec. No.</label></td>
                                                                            <td><label id="infoWitholdReceiptLbl" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                        <tr id="infowitholdrectr">
                                                                            <td><label class="info_lbl" title="Withholding Receipt Date">Withholding Rec. Date</label></td>
                                                                            <td><label id="infoWitholdDateLbl" style="font-weight: bold;"></label></td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 mt-1 info_common_div" id="info_production_div">
                                                    <div class="card shadow-none border m-0">
                                                        <div class="card-body">
                                                            <h6 class="card-title mb-0"><i class="fas fa-industry"></i> Production Information</h6>
                                                            <hr class="my-50">
                                                            <table class="infotbl" style="width:100%;font-size:12px;">
                                                                <tr>
                                                                    <td><label class="info_lbl">Production No.</label></td>
                                                                    <td><label class="info_lbl" id="info_receiving_prdno" style="font-weight: bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label class="info_lbl">Requisition No.</label></td>
                                                                    <td><label class="info_lbl" style="font-weight: bold;" id="info_receiving_reqno"></label></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 mt-1">
                                                    <div class="card shadow-none border mb-1">
                                                        <div class="card-body">
                                                            <h6 class="card-title mb-0"><i class="fas fa-database"></i> General Information</h6>
                                                            <hr class="my-50">
                                                            <table class="infotbl" style="width:100%;font-size:12px;">
                                                                <tr>
                                                                    <td><label id="invoice_deliver_date" class="info_lbl">Date</label></td>
                                                                    <td><label class="info_lbl" id="infoDocDate" style="font-weight: bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label class="info_lbl">Station</label></td>
                                                                    <td><label class="info_lbl" style="font-weight: bold;" id="infoDocReceivingStore"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label id="purchase_deliver_infolbl" class="info_lbl">Purchased/ Delivered By</label></td>
                                                                    <td><label class="info_lbl" style="font-weight: bold;" id="infoDocPurchaserName"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label class="info_lbl">Remark</label></td>
                                                                    <td><label class="info_lbl" style="font-weight: bold;" id="info_receiving_remark"></label></td>
                                                                </tr>
                                                            </table>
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
                                    <div class="table-responsive scroll scrdiv">
                                        <div class="row infoRecDiv">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" id="receiving_item_div">
                                                <table id="docRecInfoItem" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 info_datatable receiving_item_dt" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th style="display: none;"></th>
                                                            <th style="width: 3%">#</th>
                                                            <th style="width: 13%">Item Code</th>
                                                            <th style="width: 17%">Item Name</th>
                                                            <th style="width: 13%" title="Barcode Number">Barcode No.</th>
                                                            <th style="width: 8%" title="Unit of Measurement">UOM</th>
                                                            <th style="width: 8%">Quantity</th>
                                                            <th style="width: 8%">Unit Cost</th>
                                                            <th id="before_total_cost" style="width: 10%">Before Tax</th>
                                                            <th style="width: 10%">Tax Amount</th>
                                                            <th style="width: 10%">Total Cost</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="table table-sm"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-8 col-lg-6 col-md-3 col-sm-3 col-12" id="witholdingtablediv">
                                                
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-9 col-sm-9 col-12 mt-1" style="text-align: right;">
                                                <table style="width: 100%;font-size:12px" class="rtable infoRecDiv" id="receiving_pricing_tbl">
                                                    <tr>
                                                        <td style="text-align: right;width:55%;">
                                                            <label id="info_subtotal_lbl" class="info_lbl">Sub Total</label>
                                                        </td>
                                                        <td style="text-align: center;width:45%;">
                                                            <label id="infosubtotalLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                                                            <input type="hidden" class="form-control" name="infosubtotali" id="infosubtotali" readonly="true" value="0" />
                                                        </td>
                                                    </tr>
                                                    <tr class="vatpropinfo">
                                                        <td style="text-align: right;">
                                                            <label class="info_lbl" id="info_tax_pricing_tbl">Tax</label>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <label id="infotaxLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                                                            <input type="hidden" class="form-control" name="infotaxi" id="infotaxi" readonly="true" value="0" />
                                                        </td>
                                                    </tr>
                                                    <tr class="vatpropinfo">
                                                        <td style="text-align: right;">
                                                            <label class="info_lbl">Grand Total</label>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <label id="infograndtotalLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                                                            <input type="hidden" class="form-control" name="infograndtotali" id="infograndtotali" readonly="true" value="0" />
                                                        </td>
                                                    </tr>
                                                    <tr id="infowitholdingTr" style="display: none">
                                                        <td style="text-align: right;">
                                                            <label id="settledLabelPr" class="badge badge-success withold_lbl withhold_sett_lbl" style="font-size: 9px;font-weight:bold;">Settled</label>
                                                            <label id="notsettledLabelPr" class="badge badge-warning withold_lbl withhold_notsett_lbl" style="font-size: 9px;font-weight:bold;">Not-Settled</label>
                                                            <label id="infowitholdingTitle" class="info_lbl">Witholding</label>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <label id="infowitholdinglbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                                                            <input type="hidden" class="form-control" name="infowitholdingi" id="infowitholdingi" readonly="true" value="0" />
                                                        </td>
                                                    </tr>
                                                    <tr id="infonetpayTr" style="display: none">
                                                        <td style="text-align: right;">
                                                            <label class="info_lbl">Net Pay</label>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <label id="infoNetPayLbl" class="formattedNum info_lbl" style="font-weight: bold;"></label>
                                                            <input type="hidden" class="form-control" name="infoNetPayi" id="infoNetPayi" readonly="true" value="0" />
                                                        </td>
                                                    </tr>
                                                    <tr style="display: none;">
                                                        <td style="text-align: right;">
                                                            <label class="info_lbl">No. of Items</label>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <label id="infonumberofItemsLbl" class="info_lbl" style="font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                </table>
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
                                        <button type="button" class="btn btn-outline-info dropdown-toggle hide-arrow action-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa-sharp fa-solid fa-caret-up fa-xl"></i><span class="btn-text">&nbsp Actions</span>
                                        </button>
                                        <ul class="dropdown-menu" id="receiving_action_ul"></ul>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6" style="text-align:right">
                                    <input type="hidden" class="form-control" name="usernamelbl" id="usernamelbl" readonly="true" value="{{$user}}">
                                    <input type="hidden" class="form-control" name="selectedids" id="selectedids" readonly="true">
                                    <input type="hidden" class="form-control" name="recordIds" id="recordIds" readonly="true">
                                    <input type="hidden" class="form-control" name="statusIds" id="statusIds" readonly="true">
                                    <input type="hidden" class="form-control" name="customerIdInp" id="customerIdInp" readonly="true">

                                    <input type="hidden" class="form-control" name="infoWitholdPercent" id="infoWitholdPercent" readonly="true">
                                    <input type="hidden" class="form-control" name="currentStatus" id="currentStatus" readonly="true">
                                    <input type="hidden" class="form-control" name="forwardReqId" id="forwardReqId" readonly="true">
                                    <input type="hidden" class="form-control" name="newForwardStatusValue" id="newForwardStatusValue" readonly="true">
                                    <input type="hidden" class="form-control" name="forwarkBtnTextValue" id="forwarkBtnTextValue" readonly="true">
                                    <input type="hidden" class="form-control" name="forwardActionValue" id="forwardActionValue" readonly="true">
                                    
                                    <button id="closebuttonrec" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Info Modal -->

    <!--Start Registration Modal -->
    <div class="modal fade text-left fit-content" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="newreceivingmodaltitles">Add Receiving</h4>
                    <div class="row">
                        <div style="text-align: right;" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>   
                </div>
                <form id="RegisterRec">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row"> 
                            <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-12 mb-1">
                                <label class="form_lbl">Source Type<b style="color: red; font-size:16px;">*</b></label>
                                <select class="select2 form-control" name="SourceType" id="source_type" onchange="sourceTypeFn()">
                                    <option selected disabled value=""></option>
                                    <option value="Purchase">Purchase</option>
                                    <option value="Production">Production</option>
                                </select>
                                <span class="text-danger">
                                    <strong id="source_type-error" class="errordatalabel"></strong>
                                </span>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-1 purchase_class major_class" style="display: none;">
                                <fieldset class="fset">
                                    <legend>Purchase Detail</legend>
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Supplier<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control purchase_select" name="supplier" id="supplier" onchange="supplierVal()">
                                                <option selected disabled value=""></option>
                                                @foreach ($customerSrc as $customerSrc)
                                                    <option value="{{ $customerSrc->id }}">{{ $customerSrc->Code }}     ,       {{ $customerSrc->Name }}  ,     {{ $customerSrc->TinNumber }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="supplier-error" class="errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Payment Type<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control purchase_select" name="PaymentType" id="PaymentType" onchange="paymentTypeVal()">
                                                <option selected disabled value=""></option>
                                                <option value="Cash">Cash</option>
                                                <option value="Credit">Credit</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="paymentType-error" class="errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Receiving Type<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control purchase_select" name="VoucherStatus" id="VoucherStatus" onchange="voucherStatusFn()">
                                                <option selected disabled value=""></option>
                                                <option value="1">With</option>
                                                <option value="2">WithOut</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="voucherstatus-error" class="errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-1 with_rec">
                                            <label class="form_lbl">Invoice Type<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control purchase_select" name="voucherType" id="voucherType" onchange="voucherTypeVal()">
                                                <option selected disabled value=""></option>
                                                <option class="regularoption" value="Fiscal-Receipt">Fiscal-Receipt</option>
                                                <option class="regularoption" value="Manual-Receipt">Manual-Receipt</option>
                                                <option class="irregularoption" value="Declarasion">Declarasion</option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="voucherType-error" class="errlblclass errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-1 with_rec">
                                            <label class="form_lbl">FS No.<b style="color: red; font-size:16px;">*</b></label>
                                            <input type="text" placeholder="Doc/Fs Number" class="form-control invtypeval mainforminp purchase_input" name="VoucherNumber" id="VoucherNumber" onkeyup="voucherNumberval()" onkeypress="return ValidateOnlyNum(event);" />
                                            <span class="text-danger">
                                                <strong id="voucherNumber-error" class="errlblclass errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-1 with_rec">
                                            <label class="form_lbl">Invoice/ Ref. No.</label>
                                            <input type="text" placeholder="Invoice/ Reference Number" class="form-control invtypeval mainforminp purchase_input" name="InvoiceNumber" id="InvoiceNumber" onkeyup="invoiceNumberval()"/>
                                            <span class="text-danger">
                                                <strong id="invoiceNumber-error" class="errlblclass errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-1 with_rec">
                                            <label class="form_lbl">MRC No.<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control purchase_select" name="MrcNumber" id="MrcNumber" onchange="mrcNumberVal()">
                                                <option selected disabled value=""></option>
                                            </select>
                                            <span class="text-danger">
                                                <strong id="mrcNumber-error" class="errlblclass errordatalabel purchase_error"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-1 production_class major_class" style="display: none;">
                                <fieldset class="fset">
                                    <legend>Production Detail</legend>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Production No.<b style="color: red; font-size:16px;">*</b></label>
                                            <input type="text" placeholder="Write production number here" class="form-control mainforminp production_input" name="productionNumber" id="production_number" onkeyup="productionNumFn()"/>
                                            <span class="text-danger">
                                                <strong id="production-number-error" class="errordatalabel production_error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Requisition No.</label>
                                            <input type="text" placeholder="Write requisition number here" class="form-control mainforminp production_input" name="requisitionNumber" id="requisition_number" onkeyup="requisitionNumFn()"/>
                                            <span class="text-danger">
                                                <strong id="req-number-error" class="errordatalabel production_error"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            
                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-1 global_class">
                                <fieldset class="fset">
                                    <legend>General</legend>
                                    <div class="row">  
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12 mb-1">
                                            <label id="invoice_deliver_lbl" class="form_lbl">Date<b style="color: red; font-size:16px;">*</b></label>
                                            <input type="text" id="date" name="date" class="form-control flatpickr-basic mainforminp" placeholder="YYYY-MM-DD" onchange="dateVal()"/>
                                            <span class="text-danger">
                                                <strong id="date-error" class="errordatalabel"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Station<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control" name="store" id="store" onchange="storeVal()">
                                                <option selected disabled value=""></option>
                                                @foreach ($storeSrc as $storeSrc)
                                                    <option value="{{ $storeSrc->StoreId }}">{{ $storeSrc->StoreName }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="store-error" class="errordatalabel"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12 mb-1">
                                            <label id="purchase_deliver_lbl" class="form_lbl">Purchased By<b style="color: red; font-size:16px;">*</b></label>
                                            <select class="select2 form-control" name="Purchaser" id="Purchaser" onchange="purchaserVal()">
                                                <option selected disabled value=""></option>
                                                @foreach ($purchaser as $purchaser)
                                                    <option value="{{ $purchaser->username }}"> {{ $purchaser->username }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">
                                                <strong id="purchaser-error" class="errordatalabel"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-6 col-lg-12 col-md-6 col-sm-6 col-12 mb-1">
                                            <label class="form_lbl">Remark</label>
                                            <textarea type="text" placeholder="Write remark here..." class="form-control mainforminp" name="Memo" id="Memo" rows="1"></textarea>
                                            <span class="text-danger">
                                                <strong id="memo-error" class="errordatalabel"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                        <hr class="mb-1"/>
                        <div class="row"> 
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="table-responsive pr-0 pl-0" style="width: 100%;overflow-x: auto;-webkit-overflow-scrolling: touch;margin: 0 0rem;padding: 0 1rem;">
                                    <table id="dynamicTable" class="mb-0 rtable form_dynamic_table" style="width:100%;min-width: 950px;">
                                        <thead>
                                            <tr>
                                                <th class="form_lbl" style="width:3%;">#</th>
                                                <th class="form_lbl" style="width:25%">Item Name<b style="color: red; font-size:16px;">*</b></th>
                                                <th class="form_lbl" style="width:10%" title="Unit of Measurement">UOM</th>
                                                <th class="form_lbl" style="width:11%">Quantity<b style="color: red; font-size:16px;">*</b></th>
                                                <th class="form_lbl" style="width:12%">Unit Cost<b style="color: red; font-size:16px;">*</b></th>
                                                <th class="form_lbl" style="width:12%" id="beforeAfterTax">Before Tax</th>
                                                <th style="width:12%" class="form_lbl vatproperty">Tax Amount</th>
                                                <th style="width:12%" class="form_lbl vatproperty">Total Cost</th>
                                                <th class="form_lbl" style="width:3%"></th>
                                            </tr>
                                        <thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <table class="mb-0">
                                    <tr>
                                        <td>
                                            <button type="button" name="adds" id="adds" class="btn btn-success btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>  Add New</button>
                                        <td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-xl-9 col-lg-8 col-md-6 col-sm-5 col-12"></div>
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-7 col-12" style="text-align: right;">
                                <table style="width:100%;" id="pricingTable" class="rtable">
                                    <tr>
                                        <td style="text-align: right;width:45%">
                                            <label id="subGrandTotalLbl" class="form_lbl">Sub Total</label>
                                        </td>
                                        <td style="text-align: center; width:55%">
                                            <label id="subtotalLbl" class="formattedNum form_lbl form_reset_cls" style="font-weight: bold;"></label>
                                            <input type="hidden" class="form-control" name="subtotali" id="subtotali" readonly="true" value="0" />
                                        </td>
                                    </tr>
                                    <tr class="vatproperty">
                                        <td style="text-align: right;">
                                            <label class="form_lbl" id="pricing_tbl_tax">Tax</label>
                                        </td>
                                        <td style="text-align: center;">
                                            <label id="taxLbl" class="formattedNum form_lbl form_reset_cls" style="font-weight: bold;"></label>
                                            <input type="hidden" class="form-control" name="taxi" id="taxi" readonly="true" value="0" />
                                        </td>
                                    </tr>
                                    <tr class="vatproperty">
                                        <td style="text-align: right;">
                                            <label class="form_lbl">Grand Total</label>
                                        </td>
                                        <td style="text-align: center;">
                                            <label id="grandtotalLbl" class="formattedNum form_lbl form_reset_cls" style="font-weight: bold;"></label>
                                            <input type="hidden" class="form-control" name="grandtotali" id="grandtotali" readonly="true" value="0" />
                                        </td>
                                    </tr>
                                    <tr id="witholdingTr">
                                        <td style="text-align: right;">
                                            <label id="withodingTitleLbl" class="form_lbl">Witholding</label>
                                        </td>
                                        <td style="text-align: center;">
                                            <label id="witholdingAmntLbl" class="formattedNum form_lbl form_reset_cls" style="font-weight: bold;"></label>
                                            <input type="hidden" class="form-control" name="witholdingAmntin" id="witholdingAmntin" readonly="true" value="0" />
                                        </td>
                                    </tr>
                                    <tr id="netpayTr">
                                        <td style="text-align: right;">
                                            <label class="form_lbl">Net Pay</label>
                                        </td>
                                        <td style="text-align: center;">
                                            <label id="netpayLbl" class="formattedNum form_lbl form_reset_cls" style="font-weight: bold;"></label>
                                            <input type="hidden" class="form-control" name="netpayin" id="netpayin" readonly="true" value="0" />
                                        </td>
                                    </tr>  
                                    <tr style="display: none;">
                                        <td style="text-align: right;">
                                            <label class="form_lbl">No. of Items</label>
                                        </td>
                                        <td style="text-align: center;">
                                            <label id="numberofItemsLbl form_lbl" style="font-weight: bold;">0</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right;align-items: center;" colspan="2">
                                            @can('Receiving-Hide')
                                                <div class="form-check form-check-inline" id="hideGRV">
                                                    <div class="custom-control custom-control-primary custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="hideGRVCBX" name="hideGRVCBX"/>
                                                        <label class="custom-control-label mr-1" for="hideGRVCBX" style="font-size:12px">Hide GRV</label>                                  
                                                    </div>
                                                    <input type="hidden" class="form-control" name="hidegrvcheckbox" id="hidegrvcheckbox" readonly="true" value="0" />
                                                </div>
                                            @endcan
                                            <div class="form-check form-check-inline border-left" id="printgrvdiv">
                                                <div class="custom-control custom-control-primary custom-checkbox ml-1">
                                                    <input type="checkbox" class="custom-control-input" id="printGRVCBX" name="printGRVCBX" checked/>
                                                    <label class="custom-control-label" for="printGRVCBX" style="font-size:12px">Print GRV</label>                                  
                                                </div>
                                                <input type="hidden" class="form-control" name="checkboxVali" id="checkboxVali" readonly="true" value="" />
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display:none;">
                            <select class="select2 form-control eNames" name="eNames" id="itemnamefooter">
                                <option selected disabled value=""></option>
                                @foreach ($itemSrcs as $itemSrcs)
                                    <option value="{{ $itemSrcs->id }}">{{ $itemSrcs->Code }} , {{ $itemSrcs->Name }} , {{ $itemSrcs->SKUNumber }}</option>
                                @endforeach 
                            </select>
                        </div>
                        <input type="hidden" class="form-control" name="cdatevals" id="cdatevals" readonly="true" value="{{$curdate}}"/>
                        <input type="hidden" class="form-control" name="hiddenstoreval" id="hiddenstoreval" readonly="true"/>
                        <input type="hidden" class="form-control" name="tid" id="tid" readonly="true"/>
                        <input type="hidden" class="form-control" name="receivingId" id="receivingId" readonly="true"/>
                        <input type="hidden" class="form-control" name="operationtypes" id="operationtypes" readonly="true" value="1"/>
                        <input type="hidden" class="form-control" name="witholdMinAmounti" id="witholdMinAmounti" readonly="true"/>
                        <input type="hidden" class="form-control" name="witholdPercenti" id="witholdPercenti" readonly="true"/>
                        <input type="hidden" class="form-control" name="commonVal" id="commonVal" readonly="true"/>
                        <input type="hidden" class="form-control" name="holdnumberi" id="holdnumberi" readonly="true" value=""/>
                        <input type="hidden" class="form-control" name="receivingnumberi" id="receivingnumberi" readonly="true" value=""/>
                        @can('Receiving-Add')
                            <button id="savebutton" type="button" class="btn btn-info form_btn">Save</button>
                        @endcan
                        <button id="closebuttonk" type="button" class="btn btn-danger form_btn closebutton" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Registation Modal -->

    <!--Start backward action modal -->
    <div class="modal fade text-left" id="backwardActionModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="backwardActionForm">
                    @csrf
                    <div class="modal-body">
                        <label style="font-size: 14px;" id="backwardActionLabel"></label>
                        <div class="form-group">
                            <textarea type="text" placeholder="Write Reason here..." class="form-control" rows="3" name="CommentOrReason" id="CommentOrReason" onkeyup="receivingReasonFn()"></textarea>
                            <span class="text-danger">
                                <strong id="commentres-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="backwardReqId" id="backwardReqId" readonly="true">
                        <input type="hidden" class="form-control" name="newBackwardStatusValue" id="newBackwardStatusValue" readonly="true">
                        <input type="hidden" class="form-control" name="backwardBtnTextValue" id="backwardBtnTextValue" readonly="true">
                        <input type="hidden" class="form-control" name="backwardActionValue" id="backwardActionValue" readonly="true">
                        <button id="backwardActionBtn" type="button" class="btn btn-info"></button>
                        <button id="closebuttonbackwardAction" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End backward action modal -->

    <!--Start Void modal -->
    <div class="modal fade text-left" id="voidreasonmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="void-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="voidReason()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="voidreasonform">
                    @csrf
                    <div class="modal-body">
                        <label class="form_lbl">Reason</label>
                        <textarea type="text" placeholder="Write Reason here..." class="form-control Reason" rows="3" name="Reason" id="Reason" onkeyup="voidReason()"></textarea>
                        <span class="text-danger">
                            <strong id="void-error"></strong>
                        </span>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control voidid" name="voidid" id="voidid" readonly="true">
                        <input type="hidden" class="form-control vstatus" name="vstatus" id="vstatus" readonly="true">
                        <button id="voidbtn" type="button" class="btn btn-info">Void</button>
                        <button id="closebuttoni" type="button" class="btn btn-danger" data-dismiss="modal" onclick="voidReason()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Void modal -->

    <!-- Start serial number modal -->
    <div class="modal fade text-left" id="serialNumberModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="serialnumbertitle">Register Serial Number / Manufacture Date  <strong id="st-name"></strong></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeSn();">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="serialNumberRegForm">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0">
                                    <label style="font-size: 14px;">Brand</label>
                                    <select class="selectpicker form-control" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="brand" id="brand" onchange="brandVal();">
                                        <option selected value="1"></option>
                                        @foreach ($brand as $brand)
                                            <option value="{{$brand->id}}"> {{$brand->Name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">
                                        <strong id="brand-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0">
                                    <label style="font-size: 14px;">Model</label>
                                    <div>
                                        <select class="selectpicker form-control" data-live-search="true" data-style="btn btn-outline-secondary waves-effect" name="modelNumber" id="modelNumber" onchange="modelNumberVal();">
                                            <option selected disabled value=""></option>
                                        </select>
                                    </div>
                                    <span class="text-danger">
                                        <strong id="model-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0">
                                    <label style="font-size: 14px;">Manufacture Date</label>
                                    <input type="text" id="ManufactureDate" name="ManufactureDate" class="form-control" placeholder="YYYY-MM-DD" onchange="mfgDateVal();" readonly="true"/>
                                    <span class="text-danger">
                                        <strong id="manfdate-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="expiredatediv" style="display:none;">
                                    <label style="font-size: 14px;">Expired Date</label>
                                    <input type="text" id="ExpireDate" name="ExpireDate" class="form-control" placeholder="YYYY-MM-DD" onchange="expireDateVal();" readonly="true"/>
                                    <span class="text-danger">
                                        <strong id="expiredate-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="batchnumberdiv" style="display:none;">
                                    <label style="font-size: 14px;">Batch Number</label>
                                    <div class="invoice-customer">
                                        <input type="text" placeholder="Enter batch number" class="form-control" name="BatchNumber" id="BatchNumber" onkeyup="batchNumberVal();"/>       
                                        <span class="text-danger">
                                            <strong id="batchnum-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="serialnumdiv" style="display:none;">
                                    <label style="font-size: 14px;">Serial Number</label>
                                    <div class="invoice-customer">
                                        <input type="text" placeholder="Enter serial number" class="form-control" name="SerialNumber" id="SerialNumber" onkeyup="serialNumberVal();"/>       
                                        <span class="text-danger">
                                            <strong id="serialnum-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="quantitydiv" style="display:none;">
                                    <label style="font-size: 14px;">Quantity</label>
                                    <div class="invoice-customer">
                                        <input type="number" placeholder="Enter quantity" class="form-control" name="Quantity" id="Quantity" value="1" onkeyup="batchQuantityVal();" onkeypress="return ValidateNum(event);"/>       
                                        <span class="text-danger">
                                            <strong id="quantitybatch-error"></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-10 col-md-6 col-sm-12 mb-2">
                                </div>
                                <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                    <label style="font-size: 16px;"></label>
                                    <div style="text-align: right;">
                                        <div id="dynamicbuttondiv">
                                            <button id="saveSerialNum" type="button" class="btn btn-info btn-sm">Add</button>
                                            <button id="closeSerialNum" type="button" class="btn btn-danger btn-sm" style="display: none;" onclick="closeSn();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                        </div>
                                        <div id="staticbuttondiv" display="display:none;">
                                            <button id="saveSerialNumSt" type="button" class="btn btn-info btn-sm">Add</button>
                                            <button id="closeSerialNumSt" type="button" class="btn btn-danger btn-sm" style="display: none;" onclick="closeSnSt();"><i class="fa fa-times" aria-hidden="true"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-11 col-md-6 col-sm-12 mb-2">
                                </div>
                                <div class="col-xl-1 col-md-6 col-sm-12 mb-2">
                                    <div>
                                        <table>
                                            <tr>
                                                <td><label style="font-size: 12px;">Total Qty </label></td>
                                                <td><label id="totalQuantityLbl" strong style="font-size: 12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label style="font-size: 12px;">Inserted </label></td>
                                                <td><label id="insertedQuantityLbl" strong style="font-size: 12px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td><label style="font-size: 12px;">Remaining </label></td>
                                                <td><label id="remainingQuantityLbl" strong style="font-size: 12px;font-weight:bold;"></label></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="divider">
                                <div class="divider-text">-</div>
                            </div>                                   
                        </div>
                    <div style="width:98%; margin-left:1%;" style="display: none;">
                        <div id="dynamicTableDiv">        
                            <table id="laravel-datatable-crud-sn" class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>ItemId</th>
                                        <th>StoreId</th>
                                        <th>Brand Name</th>
                                        <th>Model Name</th>
                                        <th>Manufacture Date</th>
                                        <th>Expire Date</th>
                                        <th>Batch Number</th>
                                        <th>Serial Number</th>
                                        <th style="width:20%;">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div id="staticTableDiv" style="display:none;">        
                            <table id="laravel-datatable-crud-snedit" class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>ItemId</th>
                                        <th>StoreId</th>
                                        <th>Brand Name</th>
                                        <th>Model Name</th>
                                        <th>Manufacture Date</th>
                                        <th>Expire Date</th>
                                        <th>Batch Number</th>
                                        <th>Serial Number</th>
                                        <th style="width:20%;">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="tableid" class="form-control" name="tableid" readonly="true"/>
                        <input type="hidden" id="serialnumreq" class="form-control" name="serialnumreq" readonly="true"/>
                        <input type="hidden" id="expirenumreq" class="form-control" name="expirenumreq" readonly="true"/>
                        <input type="hidden" id="seritemid" class="form-control" name="seritemid" readonly="true"/>
                        <input type="hidden" id="serheaderid" class="form-control" name="serheaderid" readonly="true"/>
                        <input type="hidden" id="serstoreid" class="form-control" name="serstoreid" readonly="true"/>
                        <input type="hidden" id="storeQuantity" class="form-control" name="storeQuantity" readonly="true"/>
                        <input type="hidden" id="commonserval" class="form-control" name="commonserval" readonly="true"/>
                        <input type="hidden" id="dynamicrownum" class="form-control" name="dynamicrownum" readonly="true"/>
                        <button id="closebuttonq" type="button" class="btn btn-danger" data-dismiss="modal" onclick="closeSn();">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Serial Number Registation Modal -->

    <!--Start Serial Number Delete modal -->
    <div class="modal fade text-left" id="sernumDeleteModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteserialnumform">
                    <div class="modal-body">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="sid" id="sid" readonly="true">
                            <input type="hidden" class="form-control" name="totalBegQuantity" id="totalBegQuantity" readonly="true">
                            <input type="hidden" class="form-control" name="dynamicdelval" id="dynamicdelval" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleteSerialNumberBtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Serial Number Delete Modal -->

    <!--Start Static Serial Number Delete modal -->
    <div class="modal fade text-left" id="sernumDeleteModalSt" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteserialnumformst">
                    <div class="modal-body">
                        <label style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="stid" id="stid" readonly="true">
                            <input type="hidden" class="form-control" name="totalBegQuantityst" id="totalBegQuantityst" readonly="true">
                            <input type="hidden" class="form-control" name="dynamicdelvalst" id="dynamicdelvalst" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleteSerialNumberBtnSt" type="button" class="btn btn-info">Delete</button>
                        <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Static Serial Number Delete Modal -->

    <!-- add settlement info modal-->
    <div class="modal modal-slide-in event-sidebar fade" id="suppliermodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
        <div class="modal-dialog sidebar-xl" style="width: 97%;">
            <form id="Register">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetsupplierform()">×</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title">Add Supplier</h5>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div>
                            <div class="row">
                                <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <div class="divider">
                                        <div class="divider-text">Basic Information</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Supplier ID</label>
                                            <input type="text" placeholder="Supplier Id" class="form-control" name="CustomerId" id="Code" onkeyup="cusCodeCV();"  autofocus/>
                                            <input type="hidden" class="form-control" readonly="true" name="codetypeinput"
                                                id="codetypeinput" />
                                            <span class="text-danger">
                                                <strong id="id-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Category</label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="CustomerCategory" id="CustomerCategory" onchange="cusCatCV()" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan/>
                                                    <option value="Supplier">Supplier</option>
                                                    <option value="Customer&Supplier">Customer&Supplier</option>
                                                    <option value="Foreigner-Supplier">Foreigner-Supplier</option>
                                                    <option value="Person">Person</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="cuscategory-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Supplier Name</label>
                                            <input type="hidden" placeholder="customerid" class="form-control" name="id" id="id" onkeyup="cusNameCV();" />
                                            <input type="text" placeholder="Supplier Name" class="form-control" name="name" id="name" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusNameCV();" />
                                            <span class="text-danger">
                                                <strong id="name-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="tinDiv">
                                            <label style="font-size: 14px;">TIN</label>
                                            <input type="number" placeholder="TIN Number" class="form-control tinrestriction" name="TinNumber" id="TinNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="countTinChar(this)" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="tin-error"></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="mrcDiv">
                                            <label style="font-size: 14px;">MRC</label>
                                            <input type="text" placeholder="MRC Number" class="form-control" name="MrcNumber" id="MRCNumber" onkeypress="return ValidateMrc(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="countMrcChar(this)" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="mrc-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="vatRegDiv">
                                            <label style="font-size: 14px;">VAT Registration No.</label>
                                            <input type="number" placeholder="VAT Registration Number" class="form-control" name="VatNumber" id="VatNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusVATCV();" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="VatNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="vatDiv" style="display: none;">
                                            <label style="font-size: 14px;">VAT Deduct</label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="VatDeduct" id="VatType" onchange="cusVATDedCV()">
                                                    @foreach ($vats as $vt)
                                                        <option value="{{ $vt->Value }}">{{ $vt->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="VatDeduct-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="withDiv" style="display: none;">
                                            <label style="font-size: 14px;">Witholding Deduct</label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="WitholdDeduct" id="Witholding" onchange="cusWithDedCV()">
                                                    @foreach ($witholds as $wh)
                                                        <option value="{{ $wh->Value }}">{{ $wh->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="WitholdDeduct-error"></strong>
                                            </span>
                                        </div>
                                        @can('Customer-Adjust-Default-Price')
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="defpaymentDiv">
                                                <label style="font-size: 14px;">Default Price</label>
                                                <div>
                                                    <select class="form-control"
                                                        data-style="btn btn-outline-secondary waves-effect" name="DefaultPayment"
                                                        id="DefaultPrice" onchange="cusDefPayCV()">
                                                        <option value="Retailer">Retailer</option>
                                                        <option value="Wholeseller">Wholeseller</option>
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="defaultpayment-error"></strong>
                                                </span>
                                            </div>
                                        @endcan
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="creditLimitPeriodDiv"
                                            style="display:none;">
                                            <label style="font-size: 14px;">Minimum Period(day) & Purchase Limit</label>
                                            <div class="input-group">
                                                <input type="number" placeholder="Input days" class="form-control" value="0"
                                                    name="CreditLimitPeriod" id="CreditLimitPeriod"
                                                    onkeyup="creditLimitPeriodVal()" onkeypress="return ValidateOnlyNum(event);"
                                                    ondrop="return false;" onpaste="return false;" readonly="true"
                                                    ondblclick="crPerLimitVal()" />
                                                <input type="number" placeholder="Credit Limit" class="form-control" value="0"
                                                    name="CreditLimit" id="CreditLimit" onkeyup="creditLimitVal()"
                                                    onkeypress="return ValidateNum(event);" ondrop="return false;"
                                                    onpaste="return false;" readonly="true" ondblclick="crLimitVal()" />
                                            </div>
                                            <div class="input-group">
                                                <span class="text-danger">
                                                    <strong id="creditlimitperiod-error"></strong>
                                                </span>
                                                <span class="text-danger">
                                                    <strong id="creditlimit-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-0 col-md-6 col-sm-12 mb-2" id="creditLimitDiv" style="display:none;">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="allowedcrsales">
                                            <label style="font-size: 14px;">Credit Sales</label>
                                            <div>
                                                <select class="form-control" data-style="btn btn-outline-secondary waves-effect" name="IsAllowedCreditSales" id="IsAllowedCreditSales">
                                                    <option selected disabled value="">-Select here-</option>
                                                    @can('Change-Credit-Sales-Option')<option value="Allow">Allow</option>@endcan
                                                    <option value="Not-Allowed">Not-Allow</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="allowedcreditsales-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;">
                                            <label style="font-size: 14px;">Credit Sales Min Amount</label>
                                            <div>
                                                <input type="number" class="form-control crdprop" name="CreditSalesLimitStart" id="CreditSalesLimitStart" onkeyup="creditlimitstart()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credminval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditlimitstart-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;" ondblclick="unlimiteddblcl()">
                                            <label style="font-size: 14px;">Credit Sales Max Amount</label>
                                            <div>
                                                <input type="number" class="form-control crdprop" name="CreditSalesLimitEnd" id="CreditSalesLimitEnd" onkeyup="creditlimitend()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credmaxval()"/>
                                                <span>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <input class="unlimitcreditslcbx" name="unlimitcreditslcbx" type="checkbox" id="unlimitcreditslcbx"/>
                                                            <label class="col-form-label" for="unlimitcreditslcbx" style="font-size: 11px;">Unlimit credit sales</label>
                                                        </div>
                                                    </div>
                                                    <strong class="text-danger" id="creditlimitend-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;">
                                            <label style="font-size: 14px;">Credit Sales Payment Term</label>
                                            <div>
                                                <input type="number" class="form-control crdprop" name="CreditSalesLimitDay" id="CreditSalesLimitDay" onkeyup="creditslimitval()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credlimitdayval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditslimit-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;">
                                            <label style="font-size: 14px;">Credit Sales Additional %</label>
                                            <div>
                                                <input type="number" class="form-control crdprop" name="CreditSalesAdditionPercentage" id="CreditSalesAdditionPercentage" onkeyup="creditsalesaddval()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credsalesperval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditsalesadd-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;" ondblclick="settdblval()">
                                            <label style="font-size:14px;" for="settleallouts">Settle All Previous Outstanding for New Credit Sales</label>
                                            <div>
                                                <div id="settlecbxdiv">
                                                    <input name="settleallouts" id="settleallouts" type="checkbox" readonly="readonly" ondblclick="settdblval()"/>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="isprevioussalespaid-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="divider">
                                        <div class="divider-text">Address Information & Other Information</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Phone Number</label>
                                            <input type="text" placeholder="Phone or Mobile Number" class="form-control"
                                                name="PhoneNumber" id="PhoneNumber" onkeypress="return ValidatePhone(event);"
                                                onkeyup="cusPhoneCV()" />
                                            <span class="text-danger">
                                                <strong id="PhoneNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Office Phone Number</label>
                                            <input type="text" placeholder="Office Phone Number" class="form-control"
                                                name="OfficePhoneNumber" id="OfficePhone"
                                                onkeypress="return ValidatePhone(event);" onkeyup="cusOffPhoneCV()" />
                                            <span class="text-danger">
                                                <strong id="OfficePhoneNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Email</label>
                                            <input type="text" placeholder="Email Address" class="form-control"
                                                name="EmailAddress" id="EmailAddress" onkeyup="ValidateEmail(this);" />
                                            <span class="text-danger">
                                                <strong id="email-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Address</label>
                                            <input type="text" placeholder="Address" class="form-control" name="Address"
                                                id="Address" onkeyup="cusAddressv()" />
                                            <span class="text-danger">
                                                <strong id="Address-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Website</label>
                                            <input type="text" placeholder="Website" class="form-control" name="Website"
                                                id="Website" onkeyup="ValidateWebsite(this);" />
                                            <span class="text-danger">
                                                <strong id="Website-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Country</label>
                                            <div>
                                                <select class="select2 form-control" name="Country"
                                                    id="Country" onchange="cusCountryVC()">
                                                    @foreach ($counrtys as $cn)
                                                        <option value="{{ $cn->Name }}">{{ $cn->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="Country-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Memo</label>
                                            <textarea type="text" placeholder="Write Memo here..." class="form-control"
                                                rows="2" name="Memo" id="Memo" onkeyup="cusMemoV()"></textarea>
                                            <span class="text-danger">
                                                <strong id="Memo-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-1 col-md-6 col-sm-12 mb-2">
                                            <label style="font-size: 14px;">Status</label>
                                            <div class="input-group input-group-merge">
                                                <select class="form-control" name="CustomerStatus" id="ActiveStatus"
                                                    aria-errormessage="Select Status" onchange="customerstatusCV()">
                                                    <option value="Active">Active</option>
                                                </select>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="status-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="ReasonDiv">
                                            <label style="font-size: 14px;">Reason</label>
                                            <textarea type="text" placeholder="Write Reason here..." class="form-control" rows="1" name="Reason" id="Reason" onkeyup="cusReasonV()"></textarea>
                                            <span class="text-danger">
                                                <strong id="Reason-error"></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="creditminlimithidden" id="creditminlimithidden" readonly="true" value="{{ $setting->CreditSalesLimitStart }}"/>
                        <input type="hidden" class="form-control" name="creditmaxlimithidden" id="creditmaxlimithidden" readonly="true" value="{{ $setting->CreditSalesLimitEnd }}"/>
                        <input type="hidden" class="form-control" name="creditlimitdayhidden" id="creditlimitdayhidden" readonly="true" value="{{ $setting->CreditSalesLimitDay }}"/>
                        <input type="hidden" class="form-control" name="creditsalesadditionhidden" id="creditsalesadditionhidden" readonly="true" value="{{ $setting->CreditSalesAdditionPercentage }}"/>
                        <input type="hidden" class="form-control" name="unlimitflag" id="unlimitflag" readonly="true" value="{{ $setting->CreditSalesLimitFlag }}"/>
                        <input type="hidden" class="form-control" name="settleoutstanding" id="settleoutstanding" readonly="true" value="{{ $setting->SettleAllOutstanding }}"/>
                        <input type="hidden" class="form-control" name="dprice" id="dprice" value="Retailer" />
                        @can('Customer-Add')
                            <button id="savenewbutton" type="button" class="btn btn-info">Save</button>
                        @endcan
                        <button id="closebuttonab" type="button" class="btn btn-danger" onclick="resetsupplierform()" data-dismiss="modal">Close</button> 
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!--/ add settlement info modal-->

    <!-- start manage withold modal-->
    <div class="modal modal-slide-in event-sidebar fade fit-content" id="witholdManageModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <form id="ManageWitholdForm">    
            <div class="modal-dialog sidebar-xl withholding_mgt_modal" style="width: 50%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ea5455 !important;font-weight:bold;">x</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title form_title" id="manage-withold-title">Withholding Management</h5>
                        <div class="info_modal_title_lbl info_modal_title_lbl" style="text-align: center;padding-right:30px;" id="managewitholdlbl"></div>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scrdivhor scrollhor" style="overflow-y:auto;height:100vh;">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="card shadow-none border">
                                    <div class="card-body p-1">
                                        {{-- <h6 class="card-title mb-0"><i class="fas fa-sliders-h"></i> Withholding Management</h6>
                                        <hr class="my-50"> --}}
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 table-responsive" id="withholding_dt_div">
                                                <table id="witholdingTables" class="display table-bordered table-striped table-hover dt-responsive defaultdatatable mb-0 info_datatable">
                                                    <thead>
                                                        <th style="display: none;"></th>
                                                        <th style="display: none;"></th>
                                                        <th style="width: 5%">#</th>
                                                        <th style="width: 21%" title="Good Receiving Voucher Number">GRV No.</th>
                                                        <th style="width: 15%" title="Document or FS Number">FS No.</th>
                                                        <th style="width: 20%" title="Withholding Receipt Number">Rec. No.</th>
                                                        <th style="width: 20%" title="Withholding Receipt Date">Rec. Date</th>
                                                        <th style="width: 15%">Sub Total</th>
                                                        <th style="display: none;"></th>
                                                        <th style="width: 4%;">
                                                            <div class="text-center custom-control custom-control-primary custom-checkbox" style="padding: 0px 2px 0px 2px !important;">
                                                                <input type="checkbox" class="custom-control-input" data-id="settle_all_grv" id="settle_all_grv" name="settle_all_grv[]"/>
                                                                <label class="custom-control-label" for="settle_all_grv" style="font-size:0px"></label>                                  
                                                            </div>
                                                        </th>
                                                    </thead>
                                                    <tbody class="table table-sm"></tbody>
                                                    <tfoot class="table table-sm">
                                                        <tr>
                                                            <td colspan="7" style="text-align:right;padding-right:2px !important">
                                                                <label id="witholdAmountTotalTitle" style="font-size: 12px;font-weight:bold;">Total</label>
                                                            </td>
                                                            <td style="padding-left:7px !important;">
                                                                <label id="witholdSubtotalLbl" style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="7" style="text-align:right;padding-right:2px !important">
                                                                <label id="witholdreceiptlbl" class="badge badge-success" style="font-size: 9px;font-weight:bold;display:none;"></label>
                                                                <label id="settledLabel" class="badge badge-success withold_status_class" style="font-size: 9px;font-weight:bold;">Fully-Settled</label>
                                                                <label id="partialsettledLabel" class="badge badge-primary withold_status_class" style="font-size: 9px;font-weight:bold;">Partially-Settled</label>
                                                                <label id="notsettledLabel" class="badge badge-warning withold_status_class" style="font-size: 9px;font-weight:bold;">Not-Settled</label>
                                                                <label id="witholdAmountLblTitle" style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                            <td style="padding-left:7px !important;">
                                                                <label id="witholdAmountLbl" style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row" style="display: none;">
                                            <div class="col-xl-6 col-lg-4 col-md-4 col-sm-2 col-12"></div>
                                            <div class="col-xl-6 col-lg-8 col-md-8 col-sm-10 col-12 mt-1" style="text-align: right">
                                                @can('Withold-Settle')
                                                    <button id="settlemodalbtn" type="button" class="btn btn-icon btn-gradient-info btn-sm SettleWiholdBtn" title="Add / Edit Withholding Receipt"><i class="fa fa-plus"></i></button>
                                                    <button id="unsettlemodalbtn" type="button" class="btn btn-icon btn-gradient-warning btn-sm UnSettleWiholdBtn" title="Remove Withholding Receipt"><i class="fa fa-minus-circle"></i></button>
                                                @endcan
                                            </div>
                                        </div>
                                        <div class="row mt-1 mb-1">
                                            <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-12"></div>
                                            @can('Withold-Settle')
                                            <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-12 border" style="display: none;" id="receipt_div">
                                                <div class="row mt-1 mb-1">
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                                        <label class="form_lbl">Receipt No.<b style="color: red; font-size:16px;">*</b></label>
                                                        <input type="number" placeholder="Write receipt number here..." class="form-control mainforminp" name="ReceiptNumber" id="ReceiptNumber" onkeyup="ReceiptNumberVal()" onkeypress="return ValidateOnlyNum(event);" />
                                                        <span class="text-danger">
                                                            <strong id="receipt-error" class="errlblclass errordatalabel"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 mb-1">
                                                        <label class="form_lbl">Receipt Date<b style="color: red; font-size:16px;">*</b></label>
                                                        <input type="text" placeholder="YYYY-MM-DD" class="form-control mainforminp" name="ReceiptDate" id="ReceiptDate" onchange="ReceiptDateFn()"/>
                                                        <span class="text-danger">
                                                            <strong id="receipt-date-error" class="errlblclass errordatalabel"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                                                        <button id="settlewitholdbtn" type="button" class="btn btn-info btn-sm">Settle</button>
                                                        <button id="unSettlewitholdbtn" type="button" class="btn btn-info btn-sm">Unsettle</button>
                                                    </div>
                                                </div>
                                            </div>
                                            @endcan
                                           <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-12"></div>
                                        </div>
                                    </div>
                                </div> 
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12" style="display: none;">
                                <div class="card shadow-none border">
                                    <div class="card-body p-1">
                                        <h6 class="card-title mb-0"><i class="fas fa-database"></i> Current Record Information</h6>
                                        <hr class="my-50">
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 table-responsive" id="current_record_canvas"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-5 col-md-5 col-sm-4 col-12"></div>
                                            <div class="col-xl-6 col-lg-7 col-md-7 col-sm-8 col-12 mt-1" id="current_rec_pricing_canvas" style="text-align: right;"></div>
                                        </div>
                                    </div>
                                </div>                                
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" class="form-control" name="currRecId" id="currRecId" readonly="true"/>
                        <input type="hidden" class="form-control" name="witholdRecFlag" id="witholdRecFlag" readonly="true"/>
                        <input type="hidden" class="form-control" name="settWitholdPercent" id="settWitholdPercent" readonly="true"/>
                        <button id="closebutton-withold" type="button" class="btn btn-danger" data-dismiss="modal">Close</button> 
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--/ end manage withold modal-->

    @include('layout.universal-component')
@endsection

@section('scripts')
    <script type="text/javascript">
        var errorcolor = "#ffcccc";
        var voideditor;
        var fyears = $('#fiscalyearval').val();
        var currentdate = $('#currentdateval').val();
        var cdatevar = $('#currentdateval').val();
        var table = "";
        var prd_table = "";
        var can_change_src_type = true;
        var srctype_value = "";
        var with_table = "";
        var selectAllCheckbox = $('#settle_all_grv');
        var j = 0;
        var i = 0;
        var m = 0;
        var purGlobalIndex = -1;
        var prdGlobalIndex = -1;

        var statusTransitions = {
            'Draft': {
                forward: {
                    status: 'Pending',
                    text: 'Change to Pending',
                    action: 'Change to Pending',
                    message: 'Are you sure you want to change the status of this record to Pending?',
                    forecolor: '#6e6b7b',
                    backcolor: '#f6c23e'
                }
            },
            'Pending': {
                forward: {
                    status: 'Checked',
                    text: 'Check',
                    action: 'Checked',
                    message: 'Are you sure you want to change the status of this record to Checked?',
                    forecolor: '#6e6b7b',
                    backcolor: '#f6c23e'
                },
                backward: {
                    status: 'Draft',
                    text: 'Back to Draft',
                    action: 'Back to Draft',
                    message: 'Reason'
                }
            },
            'Checked': {
                forward: {
                    status: 'Confirmed',
                    text: 'Confirm',
                    action: 'Confirmed',
                    message: 'Are you sure you want to change the status of this record to Confirmed?',
                    forecolor: '#FFFFFF',
                    backcolor: '#28c76f'
                },
                backward: {
                    status: 'Pending',
                    text: 'Back to Pending',
                    action: 'Back to Pending',
                    message: 'Reason'
                },
                reject: {
                    status: 'Rejected',
                    text: 'Reject',
                    action: 'Rejected',
                    message: 'Reason'
                }
            },
            'Confirmed': {
                backward: {
                    status: 'Checked',
                    text: 'Back to Check',
                    action: 'Back to Check',
                    message: 'Reason'
                },
                reject: {
                    status: 'Rejected',
                    text: 'Reject',
                    action: 'Rejected',
                    message: 'Reason'
                }
            },
            'Rejected': {
                forward: {
                    status: 'Approved',
                    text: 'Approve',
                    action: 'Approved',
                    message: 'Are you sure you want to change the status of this record to Approved?',
                    forecolor: '#FFFFFF',
                    backcolor: '#28c76f'
                }
            },
        };

        $(function () {
            cardSection = $('#page-block');
        });

        function formatText (icon) {
            return $('<span><i class="fas ' + $(icon.element).data('icon') + '"></i> ' + icon.text + '</span>');
        };

        function getReceivingData(fyears){
            table = $('#laravel-datatable-crud').DataTable({
                destroy:true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [[ 2, "desc" ]],
                "lengthMenu": [25,50,100,250,500],
                "pagingType": "simple",
                language: { 
                    search: '', 
                    searchPlaceholder: "Search here"
                },
                scrollY:'100%',
                scrollX: true,
                scrollCollapse: true, 
                deferRender: true,
                dom: "<'row'<'col-sm-3 col-md-2 col-6'f><'col-sm-3 col-md-2 col-6 mt-1 custom-1'><'col-sm-3 col-md-2 col-6 mt-1 custom-2'><'col-sm-3 col-md-2 col-6 mt-1 custom-3'>>" +
                    "<'row'<'col-sm-12 margin_top_class'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/receivingtable/1/'+fyears,
                    type: 'DELETE',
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
                        setPurFocus('#laravel-datatable-crud');
                        $('#laravel-datatable-crud').DataTable().columns.adjust();
                    },
                },
                columns: [{
                        data: 'id',
                        "render": function ( data, type, row, meta ) {
                            return "";
                        },
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex',
                        width:"3%"
                    },
                    {
                        data: 'DocumentNumber',
                        name: 'DocumentNumber',
                        width:"12%"
                    },
                    {
                        data: 'CustomerName',
                        name: 'CustomerName',
                        width:"13%"
                    },
                    {
                        data: 'TIN',
                        name: 'TIN',
                        width:"7%"
                    },
                    {
                        data: 'PaymentType',
                        name: 'PaymentType',
                        width:"7%"
                    },
                    {
                        data: 'StoreName',
                        name: 'StoreName',
                        width:"10%"
                    },
                    {
                        data: 'VoucherType',
                        name: 'VoucherType',
                        width:"8%"
                    },
                    {
                        data: 'CustomerMRC',
                        name: 'CustomerMRC',
                        width:"7%"
                    },
                    {
                        data: 'VoucherNumber',
                        name: 'VoucherNumber',
                        "render": function ( data, type, row, meta ) {
                            return  row.IsSeparatelySettled == 1 ? 
                                        `${data} <b title="Withholding Settled" style="color:#28c76f;font-size:9px">(WS)</b>` 
                                    : (row.IsSeparatelySettled != 1 && parseFloat(row.WitholdAmount) > 0 ? `${data} <b title="Withholding Not Settled" style="color:#ff9f43;font-size:9px">(NS)</b>` : data)
                                ;
                        },
                        width:"7%"
                    },
                    {
                        data: 'InvoiceNumber',
                        name: 'InvoiceNumber',
                        width:"8%"
                    },
                    {
                        data: 'TransactionDate',
                        name: 'TransactionDate',
                        width:"7%"
                    },
                    {
                        data: 'Status',name: 'Status',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Draft"){
                                return `<span class="badge bg-secondary bg-glow">${data}</span>`;
                            }
                            else if(data == "Pending"){
                                return `<span class="badge bg-warning bg-glow">${data}</span>`;
                            }
                            else if(data == "Checked"){
                                return `<span class="badge bg-primary bg-glow">${data}</span>`;
                            }
                            else if(data == "Confirmed"){
                                return `<span class="badge bg-success bg-glow">${data}</span>`;
                            }
                            else if(data == "Void" || data == "Void(Draft)" || data == "Void(Pending)" || data == "Void(Checked)" || data == "Void(Confirmed)"){
                                return `<span class="badge bg-danger bg-glow">${data}</span>`;
                            }
                            else{
                                return `<span class="badge bg-dark bg-glow">${data}</span>`;
                            }
                        },
                        width:"7%"
                    },
                    {
                        data: 'action',
                        "render": function ( data, type, row, meta ) {
                            return `<div class="text-center"><a class="receivingInfo" href="javascript:void(0)" onclick="receivingInfoFn(${row.id},${row.VoucherStatus})" data-id="receiving_tbl_id${row.id}" id="receiving_tbl_id${row.id}" title="Open receiving information page"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a></div>`;
                        },
                        width:"4%"
                    },
                    {
                        data: 'StoreId',
                        "render": function ( data, type, row, meta ) {
                            return "";
                        },
                        'visible': false
                    },
                ],
                drawCallback: function () { 
                    this.api().columns().every(function() {
                        var column = this;
                        var header = $(column.header()).text().trim();
                        
                        $(column.nodes()).each(function() {
                            $(this).attr('data-title', header);
                        });
                    });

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

                    $('#receiving_tbl').show();
                    $('#laravel-datatable-crud').DataTable().columns.adjust();
                },
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });
            appendReceivingFilterFn(fyears);
        }

        $('#purchase-tab').on('shown.bs.tab', function () {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            $('#laravel-datatable-crud').DataTable().columns.adjust();
        });

        function appendReceivingFilterFn(fyears){
            var receiving_fiscalyear = $(`
                <select class="selectpicker form-control dropdownclass" id="receiving_fy" name="receiving_fy[]" title="Select fiscal year here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Fiscal Year ({0})">
                    @foreach ($fiscalyears as $receivingfy)
                        <option value="{{ $receivingfy->FiscalYear }}">{{ $receivingfy->Monthrange }}</option>
                    @endforeach
                </select>
            `);

            $('.custom-1').html(receiving_fiscalyear);
            $('#receiving_fy')
            .selectpicker()
            .selectpicker('val', fyears)
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {
                let fyear = $(this).val();
                countReceivingStatusFn(fyear,"pur");
                getReceivingData(fyear); 
            });

            var store_filter = $(`
                <select class="selectpicker form-control dropdownclass" id="receiving_store_filter" name="receiving_store_filter[]" title="Select station here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Station ({0})">
                    @foreach ($storefilter as $receivingstr)
                        <option selected value="{{ $receivingstr->store_id }}">{{ $receivingstr->store_name }}</option>
                    @endforeach
                </select>
            `);

            $('.custom-2').html(store_filter);
            $('#receiving_store_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#receiving_store_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    table.column(14).search('^$', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    var searchRegex = search.join('|'); // OR-separated values for regex
                    table.column(14).search(searchRegex, true, false).draw();
                }
            });

            var status_filter = $(`
                <select class="selectpicker form-control dropdownclass" id="receiving_status_filter" name="receiving_status_filter[]" title="Select status here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Status ({0})">
                    <option selected value="Draft">Draft</option>
                    <option selected value="Pending">Pending</option>
                    <option selected value="Checked">Checked</option>
                    <option selected value="Confirmed">Confirmed</option>
                    <option selected value="Void">Void</option>
                </select>
            `);

            $('.custom-3').html(status_filter);
            $('#receiving_status_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#receiving_status_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    table.column(12).search('^$', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    var searchRegex = search.join('|'); // OR-separated values for regex
                    table.column(12).search(searchRegex, true, false).draw();
                }
            });
        }

        function getProductionData(fyears){
            prd_table = $('#laravel-datatable-crud-prd').DataTable({
                destroy:true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [[ 2, "desc" ]],
                "lengthMenu": [25,50,100,250,500],
                "pagingType": "simple",
                language: { 
                    search: '', 
                    searchPlaceholder: "Search here"
                },
                scrollY:'100%',
                scrollX: true,
                scrollCollapse: true,
                deferRender: true,
                dom: "<'row'<'col-sm-3 col-md-2 col-6'f><'col-sm-3 col-md-2 col-6 mt-1 prd-custom-1'><'col-sm-3 col-md-2 col-6 mt-1 prd-custom-2'><'col-sm-3 col-md-2 col-6 mt-1 prd-custom-3'>>" +
                    "<'row'<'col-sm-12 margin_top_class'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",

                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/receivingtable/2/'+fyears,
                    type: 'DELETE',
                    complete: function () { 
                        setPrdFocus('#laravel-datatable-crud-prd');
                        $('#laravel-datatable-crud-prd').DataTable().columns.adjust();
                    },
                },

                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex',
                        width:"3%"
                    },
                    {
                        data: 'DocumentNumber',
                        name: 'DocumentNumber',
                        width:"15%"
                    },
                    {
                        data: 'productiono',
                        name: 'productiono',
                        width:"16%"
                    },
                    {
                        data: 'requisitiono',
                        name: 'requisitiono',
                        width:"16%"
                    },
                    {
                        data: 'StoreName',
                        name: 'StoreName',
                        width:"16%"
                    },                
                    {
                        data: 'TransactionDate',
                        name: 'TransactionDate',
                        width:"15%"
                    },
                    {
                        data: 'Status',name: 'Status',
                        "render": function ( data, type, row, meta ) {
                            if(data == "Draft"){
                                return `<span class="badge bg-secondary bg-glow">${data}</span>`;
                            }
                            else if(data == "Pending"){
                                return `<span class="badge bg-warning bg-glow">${data}</span>`;
                            }
                            else if(data == "Checked"){
                                return `<span class="badge bg-primary bg-glow">${data}</span>`;
                            }
                            else if(data == "Confirmed"){
                                return `<span class="badge bg-success bg-glow">${data}</span>`;
                            }
                            else if(data == "Void" || data == "Void(Draft)" || data == "Void(Pending)" || data == "Void(Checked)" || data == "Void(Confirmed)"){
                                return `<span class="badge bg-danger bg-glow">${data}</span>`;
                            }
                            else{
                                return `<span class="badge bg-dark bg-glow">${data}</span>`;
                            }
                        },
                        width:"15%"
                    },
                    {
                        data: 'action',name: 'action',
                        "render": function ( data, type, row, meta ) {
                            return `<div class="text-center"><a class="receivingInfo" href="javascript:void(0)" onclick="receivingInfoFn(${row.id},${row.VoucherStatus})" data-id="receiving_tbl_id${row.id}" id="receiving_tbl_id${row.id}" title="Open receiving information page"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a></div>`;
                        },
                        width:"4%"
                    },
                    {
                        data: 'StoreId',
                        'visible': false
                    },
                ],
                drawCallback: function () { 
                    this.api().columns().every(function() {
                        var column = this;
                        var header = $(column.header()).text().trim();
                        
                        $(column.nodes()).each(function() {
                            $(this).attr('data-title', header);
                        });
                    });
                    $('#prd_tbl').show();  
                    $('#laravel-datatable-crud-prd').DataTable().columns.adjust();
                },
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });
            appendPrdFilterFn(fyears);
        } 

        $('#production-tab').on('shown.bs.tab', function () {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            $('#laravel-datatable-crud-prd').DataTable().columns.adjust();
        });

        function appendPrdFilterFn(fyears){
            var prd_fiscalyear = $(`
                <select class="selectpicker form-control dropdownclass" id="prd_fy" name="prd_fy[]" title="Select fiscal year here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Fiscal Year ({0})">
                    @foreach ($fiscalyears as $prdfy)
                        <option value="{{ $prdfy->FiscalYear }}">{{ $prdfy->Monthrange }}</option>
                    @endforeach
                </select>
            `);

            $('.prd-custom-1').html(prd_fiscalyear);
            $('#prd_fy')
            .selectpicker()
            .selectpicker('val', fyears)
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {
                let year = $(this).val();
                getProductionData(year); 
            });

            var store_filter = $(`
                <select class="selectpicker form-control dropdownclass" id="prd_store_filter" name="prd_store_filter[]" title="Select store/ shop here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Station ({0})">
                    @foreach ($storefilter as $holdstr)
                        <option selected value="{{ $holdstr->store_id }}">{{ $holdstr->store_name }}</option>
                    @endforeach
                </select>
            `);

            $('.prd-custom-2').html(store_filter);
            $('#prd_store_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#prd_store_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    prd_table.column(9).search('^$', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    var searchRegex = search.join('|'); // OR-separated values for regex
                    prd_table.column(9).search(searchRegex, true, false).draw();
                }
            });

            var status_filter = $(`
                <select class="selectpicker form-control dropdownclass" id="prd_rec_status_filter" name="prd_rec_status_filter[]" title="Select status here..." data-style="btn btn-outline-secondary waves-effect" data-live-search="true" data-actions-box="true" multiple data-selected-text-format="count" data-count-selected-text="Status ({0})">
                    <option selected value="Draft">Draft</option>
                    <option selected value="Pending">Pending</option>
                    <option selected value="Checked">Checked</option>
                    <option selected value="Confirmed">Confirmed</option>
                    <option selected value="Void">Void</option>
                </select>
            `);

            $('.prd-custom-3').html(status_filter);
            $('#prd_rec_status_filter')
            .selectpicker()
            .off('changed.bs.select') 
            .on('changed.bs.select', function () {  
                var selected = $('#prd_rec_status_filter option:selected');
                var search = [];

                // Collect selected option values
                $.each(selected, function() {
                    search.push($(this).val());
                });

                if (search.length === 0) {
                    // No option selected: force DataTable to return no data
                    prd_table.column(7).search('^$', true, false).draw(); // Match an impossible pattern
                } else {
                    // Options selected: build regex for filtering
                    var searchRegex = search.join('|'); // OR-separated values for regex
                    prd_table.column(7).search(searchRegex, true, false).draw();
                }
            });
        }

        function countReceivingStatusFn(fiscalyear,src_type) {
            var fyear = 0;
            var pur_void_cnt = 0;
            var prd_void_cnt = 0;
            
            $.ajax({
                url: '/countReceivingStatus',
                type: 'POST',
                data:{
                    fyear: fiscalyear,
                },
                dataType: 'json',
                success: function(data) {
                    if(src_type == "pur"){
                        $(".receiving_status_record_lbl").html("0");
                        $.each(data.purchase_receiving_status, function(key, value) {
                            if(value.Status == "Draft"){
                                $("#receiving_draft_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Pending"){
                                $("#receiving_pending_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Checked"){
                                $("#receiving_checked_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Confirmed"){
                                $("#receiving_confirmed_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Total"){
                                $("#receiving_total_record_lbl").html(value.status_count);
                            }
                            else {
                                pur_void_cnt += parseInt(value.status_count);
                                $("#receiving_void_record_lbl").html(pur_void_cnt);
                            }
                        });
                    }

                    if(src_type == "prd"){
                        $(".prd_rec_status_record_lbl").html("0");
                        $.each(data.production_receiving_status, function(key, value) {
                            if(value.Status == "Draft"){
                                $("#prd_rec_draft_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Pending"){
                                $("#prd_rec_pending_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Checked"){
                                $("#prd_rec_checked_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Confirmed"){
                                $("#prd_rec_confirmed_record_lbl").html(value.status_count);
                            }
                            else if(value.Status == "Total"){
                                $("#prd_rec_total_record_lbl").html(value.status_count);
                            }
                            else {
                                prd_void_cnt += parseInt(value.status_count);
                                $("#prd_rec_void_record_lbl").html(prd_void_cnt);
                            }
                        });
                    }
                }
            });
        }

        //Start page load
        $(document).ready(function() {
            $('.main_datatable').hide();
            countReceivingStatusFn(fyears,"pur");
            countReceivingStatusFn(fyears,"prd");
            getReceivingData(fyears);
            getProductionData(fyears);
        });
        //End page load

        $('#laravel-datatable-crud tbody').on('click', 'tr', function () {
            $('#laravel-datatable-crud tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            purGlobalIndex = $(this).index();
            
        });

        $('#laravel-datatable-crud-prd tbody').on('click', 'tr', function () {
            $('#laravel-datatable-crud-prd tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            prdGlobalIndex = $(this).index();
        });

        function setPurFocus(targetTable) {
            $($(targetTable + ' tbody > tr')[purGlobalIndex]).addClass('selected');
        }

        function setPrdFocus(targetTable) {
            $($(targetTable + ' tbody > tr')[prdGlobalIndex]).addClass('selected');
        }

        function refreshReceivingDataFn(){
            var f_year = $('#receiving_fy').val();
            countReceivingStatusFn(f_year,"pur");

            var prd_fyear = $('#prd_fy').val();
            countReceivingStatusFn(prd_fyear,"prd");

            var rTable = $('#laravel-datatable-crud').dataTable();
            rTable.fnDraw(false);

            var hTable = $('#laravel-datatable-crud-prd').dataTable();
            hTable.fnDraw(false);
        }

        function sourceTypeFn(){
            if(can_change_src_type){
                var source_type = $("#source_type").val();
                $(".major_class").hide();

                if(source_type == "Purchase"){
                    $(".purchase_class").show();
                    $("#purchase_deliver_lbl").html("Purchased By<b style='color: red; font-size:16px;'>*</b>");
                    $("#invoice_deliver_lbl").html("Invoice Date<b style='color: red; font-size:16px;'>*</b>");
                    $('#Purchaser').select2({placeholder: "Select purchased by here"});

                    $(".production_input").val("");
                    $(".production_error").html("");
                }
                if(source_type == "Production"){
                    $(".production_class").show();
                    $("#purchase_deliver_lbl").html("Delivered By<b style='color: red; font-size:16px;'>*</b>");
                    $("#invoice_deliver_lbl").html("Date<b style='color: red; font-size:16px;'>*</b>");
                    $('#Purchaser').select2({placeholder: "Select delivered by here"});

                    $(".purchase_input").val("");
                    $(".purchase_error").html("");
                    $('.purchase_select').val(null).select2({placeholder: "Select value here..."});
                    resWitholdCalcFn();
                }
                voucherStatusFn();
                $("#source_type-error").html("");
            }
            else{
                $('#source_type').val(srctype_value).select2({minimumResultsForSearch: -1});
                toastrMessage('error',"You can not change source type, because there is a record after this receiving.","Error");
            }
            CalculateGrandTotal();
        }

        function productionNumFn(){
            $("#production-number-error").html("");
        }

        function requisitionNumFn(){
            $("#req-number-error").html("");
        }

        $(document).on('show.bs.collapse hide.bs.collapse', '.collapse', function (e) {
            e.stopPropagation();
            const collapse = $(this);
            const container = collapse.closest('.card, .modal-content, .row');
            const infoTarget = container.find('.receiving_header_info');
            const collapseId = collapse.attr('id');
            const trigger = $(`[data-target="#${collapseId}"], [data-bs-target="#${collapseId}"]`);

            const isOpening = e.type === 'show';

            $('.toggle-text-label').html(isOpening ? 'Collapse' : 'Expand');
            $('.collapse-icon').html(isOpening ? '<i class="fas text-secondary fa-minus-circle"></i>' : '<i class="fas text-secondary fa-plus-circle"></i>');

            if (isOpening) {
                const originalHeader = `<i class="far fa-info-circle"></i> Basic Information`;
                infoTarget.html(originalHeader);
            } 
            else {
                // Section is COLLAPSING: Show the data summary
                const source_type = container.find('#info_source_type').text().trim();
                const station = container.find('#infoDocReceivingStore').text().trim();
                const supplier_name = `Supplier Name: <b>${container.find('#infoDocCustomerName').text().trim()}</b>, `;
                const summaryHtml = `
                    Source Type: <b>${source_type}</b>, 
                    ${source_type == "Purchase" ? supplier_name : ""}
                    Station: <b>${station}</b>`;
                infoTarget.html(summaryHtml);
            }
        });

        //Start get customer info
        
        $('#supplier').on('change', function() {
            var registerForm = $("#RegisterRec");
            var formData = registerForm.serialize();
            var sid = $('#supplier').val();
            var voucherTypeVar = $('#voucherType').val();
            var supNameVar = null;
            var supCategoryVar = null;
            var supTinNumberVar = null;
            var supVatNumberVar = null;
            var mrc_option = `<option selected disabled value=''></option>`;
            if(sid == "supp01"){
                addsupplier();
            }
            else{
                $.ajax({
                    url: 'showSupplierInfo/' + sid,
                    type: 'GET',
                    success: function(data) {
                        $.each(data.customer, function(key, value) {
                            supCategoryVar = value.CustomerCategory;
                            $('#nameInfoLbl').text(value.Name);
                            $('#categoryInfoLbl').text(value.CustomerCategory);
                            $('#tinInfoLbl').text(value.TinNumber);
                            $('#vatInfoLbl').text(value.VatNumber);
                            $('#infoCardDiv').show();

                            if ((supCategoryVar === "Supplier" || supCategoryVar ==="Customer&Supplier") && voucherTypeVar === "Fiscal-Receipt") {
                                $("#voucherType option[value=Fiscal-Receipt]").show();
                                $("#voucherType option[value=Manual-Receipt]").show();
                                $("#voucherType option[value=Declarasion]").hide();
                                $("#netpayin").val($("#netpayLbl").text());
                                $("#witholdingAmntin").val($("#witholdingAmntLbl").text());
                            }
                            else if (supCategoryVar != "Foreigner-Supplier" && voucherTypeVar ==="Manual-Receipt") {
                                $('#invoicenumberdiv').hide();
                                $('#MrcNumber').val(null).trigger('change');
                                $("#voucherType option[value=Fiscal-Receipt]").show();
                                $("#voucherType option[value=Manual-Receipt]").show();
                                $("#voucherType option[value=Declarasion]").hide();
                                $("#netpayin").val($("#netpayLbl").text());
                                $("#witholdingAmntin").val($("#witholdingAmntLbl").text());
                            } 
                            else if (supCategoryVar === "Foreigner-Supplier") {
                                $('#invoicenumberdiv').hide();
                                $('#MrcNumber').val(null).trigger('change');
                                $("#voucherType option[value=Fiscal-Receipt]").hide();
                                $("#voucherType option[value=Manual-Receipt]").hide();
                                $("#voucherType").val("Declarasion");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                                $("#netpayin").val("0");
                                $("#witholdingAmntin").val("0");
                            } 
                            else {
                                //$('#MrcNumber').val(null).trigger('change');
                                $("#voucherType option[value=Fiscal-Receipt]").show();
                                $("#voucherType option[value=Manual-Receipt]").show();
                                $("#voucherType option[value=Declarasion]").hide();
                                $("#witholdingTr").show();
                                $("#netpayTr").show();
                                $("#netpayin").val($("#netpayLbl").text());
                                $("#witholdingAmntin").val($("#witholdingAmntLbl").text());
                            }
                            CalculateGrandTotal();
                        });
                    }
                });

                $.ajax({
                    url: 'showMRCInfo/' + sid,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        $.each(data.mrc, function(key, value) {
                            mrc_option += `<option value='${value.MRCNumber}'>${value.MRCNumber}</option>`;
                        });
                        $("#MrcNumber").empty().append(mrc_option).select2({placeholder: "Select MRC here"});
                    },
                });
            }
        });
       
        //End get customer info

        //Start get item info
        $('#itemNameSl').on('change', function() {
            var sid = $(this).val();
            $.ajax({
                url: 'showItemInfo/' + sid,
                type: 'GET',
                success: function(data) {
                    $.each(data.item, function(key, value) {
                        $('#itemcodeInfoLbl').text(value.Code);
                        $('#itemInfoLbl').text(value.Type);
                        $('#itemInfoLbl').text(value.Name);
                        $('#uomInfoLbl').text(value.UOM);
                        $('#itemCategoryInfoLbl').text(value.Category);
                        $('#rpInfoLbl').text(value.RetailerPrice);
                        $('#wsInfoLbl').text(value.WholesellerPrice);
                        $('#partNumInfoLbl').text(value.PartNumber);
                        $('#skuInfoLbl').text(value.SKUNumber);
                        $('#taxInfoLbl').text(value.TaxTypeId);
                        $('#itemInfoCardDiv').show();
                    });
                },
            });
        });
        
        //End get item info

        //Start Show Item Info
        function showItemInfos(sid){
            $.ajax({
                url: 'showItemInfo/' + sid,
                type: 'GET',
                success: function(data) {
                    $.each(data.item, function(key, value) {
                        $('#itemcodeInfoLbl').text(value.Code);
                        $('#itemInfoLbl').text(value.Type);
                        $('#itemInfoLbl').text(value.Name);
                        $('#uomInfoLbl').text(value.UOM);
                        $('#itemCategoryInfoLbl').text(value.Category);
                        $('#rpInfoLbl').text(value.RetailerPrice);
                        $('#wsInfoLbl').text(value.WholesellerPrice);
                        $('#partNumInfoLbl').text(value.PartNumber);
                        $('#skuInfoLbl').text(value.SKUNumber);
                        $('#taxInfoLbl').text(value.TaxTypeId);
                        $('#itemInfoCardDiv').show();
                    });
                },
            });
        }
        //End Show Item Info

        //Start Show Item Info
        function itemVal(ele) {
            var registerForm = $("#RegisterRec");
            var formData = registerForm.serialize();
            var sid = $(ele).closest('tr').find('.itemName').val();
            var idval = $(ele).closest('tr').find('.vals').val();
            var arr = [];
            var found = 0;
            var reqsn = "";
            var reqed = "";
            $('.itemName').each (function() 
            { 
                var name=$(this).val();
                if(arr.includes(name))
                found++;
                else
                arr.push(name);
            });
            
            if(found) 
            {
                toastrMessage('error',"Item already exist","Error");
                $(ele).closest('tr').find('.itemName').val("0").trigger('change');
                $(ele).closest('tr').find('.ItemType').val("");
                $(ele).closest('tr').find('.RetailerPrice').val("");
                $(ele).closest('tr').find('.Wholeseller').val("");
                $(ele).closest('tr').find('.tax').val("");
                $(ele).closest('tr').find('.RequireSerialNumber').val("");
                $(ele).closest('tr').find('.RequireExpireDate').val("");
                $(ele).closest('tr').find('.uom').empty();
                $(ele).closest('tr').find('.quantity').val("");
                $(ele).closest('tr').find('.beforetax').val("");
                $(ele).closest('tr').find('.taxamount').val("");
                $(ele).closest('tr').find('.total').val("");
                $('#select2-itemNameSl'+idval+'-container').parent().css('background-color',errorcolor);
                CalculateGrandTotal();
            }
            else{
                $.ajax({
                    url: 'showItemInfo/' + sid,
                    type: 'GET',
                    success: function(data) {
                        $.each(data.item, function(key, value) {
                            reqsn = value.RequireSerialNumber;
                            reqed = value.RequireExpireDate;
                            $('#itemcodeInfoLbl').text(value.Code);
                            $('#itemInfoLbl').text(value.Type);
                            $('#itemInfoLbl').text(value.Name);
                            $('#uomInfoLbl').text(value.UOM);
                            $('#itemCategoryInfoLbl').text(value.Category);
                            $('#rpInfoLbl').text(value.RetailerPrice);
                            $('#wsInfoLbl').text(value.WholesellerPrice);
                            $('#partNumInfoLbl').text(value.PartNumber);
                            $('#skuInfoLbl').text(value.SKUNumber);
                            $('#taxInfoLbl').text(value.TaxTypeId);
                            $('#pricing_tbl_tax').text(`Tax (${value.TaxTypeId}%)`);
                            $('#itemInfoCardDiv').show();

                            $(ele).closest('tr').find('.addsernum').attr('title','Add serial number or expire date for '+value.Code+' ,   '+value.Name+' item!');
                            $(`#ItemType${idval}`).val(value.Type);
                            $(`#tax${idval}`).val(value.TaxTypeId);
                            $(`#RetailerPrice${idval}`).val(value.RetailerPrice);
                            $(`#Wholeseller${idval}`).val(value.WholesellerPrice);
                            $(`#RequireSerialNumber${idval}`).val(value.reqsn);
                            $(`#RequireExpireDate${idval}`).val(value.reqed);
                            
                            $(ele).closest('tr').find('.uom').empty();
                            $(ele).closest('tr').find('.quantity').val("");
                            $(ele).closest('tr').find('.beforetax').val("");
                            $(ele).closest('tr').find('.taxamount').val("");
                            $(ele).closest('tr').find('.total').val("");
                            if(reqsn != "Not-Require" || reqed != "Not-Require"){
                                $(ele).closest('tr').find('.addsernum').show();
                            }
                        });
                        CalculateGrandTotal();
                    },
                });
                
                $.ajax({
                    url: 'getUOMS/' + sid,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        var defname = data.defuom;
                        var defid = data.defuomid;
                        var lastcost = data.lastCost;
                        var taxper = data.taxpr;
                        var option = `<option selected value='${defid}'>${defname}</option>`;
                        $.each(data.sid, function(key, value) {
                            if(parseFloat(lastcost)>0){
                                $(`#unitcost${idval}`).css("background","white");
                                $(ele).closest('tr').find('.unitcost').css("background","white");
                            }
                            $("#taxpercenti").val(taxper);
                            $(ele).closest('tr').find('.unitcost').val(lastcost);
                            $(ele).closest('tr').find('.DefaultUOMId').val(defid);
                            $(ele).closest('tr').find('.NewUOMId').val(defid);
                            $(ele).closest('tr').find('.ConversionAmount').val(1);
                            option += `<option value='${value.ToUomID}'>${value.ToUnitName}</option>`;
                        });
                        $(ele).closest('tr').find('.uom').append(option).select2();
                    },
                });
                $('#select2-itemNameSl'+idval+'-container').parent().css('background-color',"white");
        }
        }
        //End Show Item Info

        //Start UOM Change
        function uomsavedVal(ele) {
            var uomnewval = $('#uoms').val();
            $('#newuomi').val(uomnewval);
            var uomdefval = $('#defaultuomi').val();
            if (parseFloat(uomnewval) == parseFloat(uomdefval)) {
                $('#convertedamnti').val("1");
            } else if (parseFloat(uomnewval) != parseFloat(uomdefval)) {
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: 'getUOMAmount/' + uomdefval + "/" + uomnewval,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        if (data.sid) {
                            var amount = data['sid'];
                            $('#convertedamnti').val(amount);
                        }
                    },
                });
            }
            $('#convertedqi').val("");
            $('#quantityhold').val("");
        }
        //End UOM change

        //Start UOM Change
        function uomVal(ele) {
            var uomnewval = $(ele).closest('tr').find('.uom').val();
            $(ele).closest('tr').find('.NewUOMId').val(uomnewval);
            var uomdefval = $(ele).closest('tr').find('.DefaultUOMId').val();
            if (parseFloat(uomnewval) == parseFloat(uomdefval)) {
                $(ele).closest('tr').find('.ConversionAmount').val("1");
            } else if (parseFloat(uomnewval) != parseFloat(uomdefval)) {
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: 'getUOMAmount/' + uomdefval + "/" + uomnewval,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        if (data.sid) {
                            var amount = data['sid'];
                            $(ele).closest('tr').find('.ConversionAmount').val(amount);
                        }
                    },
                });
            }
            $(ele).closest('tr').find('.quantity').val("");
            $(ele).closest('tr').find('.ConvertedQuantity').val("");
        }
        //End UOM change

        //Add serial no or batch no or expire date
        function addser(ele){
            var itemnames="";
            var optype=$("#operationtypes").val();
            var headerid = $("#receivingId").val();
            var quantity = $(ele).closest('tr').find('.quantity').val();
            var itemid = $(ele).closest('tr').find('.itemName').val();
            var storeid = $(ele).closest('tr').find('.storeid').val();
            var common = $(ele).closest('tr').find('.common').val();
            var reqsnm = $(ele).closest('tr').find('.RequireSerialNumber').val();
            var reqexd = $(ele).closest('tr').find('.RequireExpireDate').val();
            var vals = $(ele).closest('tr').find('.vals').val();
            var inserted = $(ele).closest('tr').find('.insertedqty').val();
            var itemname = $(ele).closest('tr').find('.itemName :selected').text();
            $(".itemName :selected").each(function() {
                itemnames+=this.text+" , ";
            });
            if(parseFloat(optype)==1){
                $("#serialnumbertitle").html("Register Serial number , Batch number or Expire date for <b><u>"+itemname+"<u></b>");
                quantity = quantity == '' ? 0 : quantity;
                if(quantity==0){
                    toastrMessage('error',"Please insert quantity first","Error");
                }
                else{
                    if(reqsnm==="Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                    }
                    if(reqexd==="Require-ExpireDate"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                    }
                    if(reqexd==="Require-Both"){
                        $("#batchnumberdiv").show();
                        $("#expiredatediv").show();
                        $("#quantitydiv").show();
                    }
                    if(reqexd==="Not-Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                    }
                    if(reqexd==="Not-Require" && reqsnm==="Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqsnm==="Require" && reqexd==="Require-ExpireDate"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber" && reqsnm==="Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-Both" && reqsnm==="Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").show();
                    }
                    if(reqsnm==="Require" && reqexd==="Not-Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber" && reqsnm==="Not-Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").hide();
                    }
                    if(reqexd==="Require-Both" && reqsnm==="Not-Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").hide();
                    }
                    $("#serialnumreq").val(reqsnm);
                    $("#expirenumreq").val(reqexd);
                    $("#tableid").val("");
                    $("#seritemid").val(itemid);
                    $("#serstoreid").val(storeid);
                    $("#storeQuantity").val(quantity);
                    $("#commonserval").val(common);
                    $("#dynamicrownum").val(vals);
                    var remaining=parseFloat(quantity)-parseFloat(inserted);
                    $("#totalQuantityLbl").html(quantity);
                    $("#insertedQuantityLbl").html(inserted);
                    $("#remainingQuantityLbl").html(remaining);
                    $("#serialNumberModal").modal('show');
                    $("#staticTableDiv").hide();
                    $("#dynamicTableDiv").show();
                    $("#staticbuttondiv").hide();
                    $("#dynamicbuttondiv").show();   
                    $('#laravel-datatable-crud-sn').DataTable({
                        destroy: true,
                        processing: true,
                        serverSide: true,
                        "order": [[ 0, "desc" ]],
                        "pagingType": "simple",
                        language: { search: '', searchPlaceholder: "Search here"},
                        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                        ajax: {
                            url: '/showSerialNmRec/'+common+'/'+itemid,
                            type: 'GET',
                            },
                        columns: [
                            { data: 'id', name: 'id', 'visible': false },
                            { data: 'item_id', name: 'item_id','visible': false},
                            { data: 'store_id', name: 'store_id','visible': false},  
                            { data: 'BrandName', name: 'BrandName'},
                            { data: 'ModelName', name: 'ModelName' },
                            { data: 'ManufactureDate', name: 'ManufactureDate' },
                            { data: 'ExpireDate', name: 'ExpireDate' },
                            { data: 'BatchNumber', name: 'BatchNumber' },
                            { data: 'SerialNumber', name: 'SerialNumber' },
                            { data: 'action', name: 'action' },
                        ],
                    });
                }
            }
            else if(parseFloat(optype)==2){
                $("#serialnumbertitle").html("Register Serial number , Batch number or Expire date for <b><u>"+itemname+"<u></b>");
                quantity = quantity == '' ? 0 : quantity;
                if(quantity==0){
                    toastrMessage('error',"Please insert quantity first","Error");
                }
                else{
                    if(reqsnm==="Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                    }
                    if(reqexd==="Require-ExpireDate"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                    }
                    if(reqexd==="Require-Both"){
                        $("#batchnumberdiv").show();
                        $("#expiredatediv").show();
                        $("#quantitydiv").show();
                    }
                    if(reqexd==="Not-Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                    }
                    if(reqexd==="Not-Require" && reqsnm==="Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqsnm==="Require" && reqexd==="Require-ExpireDate"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber" && reqsnm==="Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-Both" && reqsnm==="Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").show();
                    }
                    if(reqsnm==="Require" && reqexd==="Not-Require"){
                        $("#batchnumberdiv").hide();
                        $("#quantitydiv").hide();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").show();
                    }
                    if(reqexd==="Require-BatchNumber" && reqsnm==="Not-Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").hide();
                        $("#serialnumdiv").hide();
                    }
                    if(reqexd==="Require-Both" && reqsnm==="Not-Require"){
                        $("#batchnumberdiv").show();
                        $("#quantitydiv").show();
                        $("#expiredatediv").show();
                        $("#serialnumdiv").hide();  
                    }
                    $("#serialnumreq").val(reqsnm);
                    $("#expirenumreq").val(reqexd);
                    $("#tableid").val("");
                    $("#serheaderid").val(headerid);
                    $("#seritemid").val(itemid);
                    $("#serstoreid").val(storeid);
                    $("#storeQuantity").val(quantity);
                    var remaining=parseFloat(quantity)-parseFloat(inserted);
                    $("#totalQuantityLbl").html(quantity);
                    $("#insertedQuantityLbl").html(inserted);
                    $("#remainingQuantityLbl").html(remaining);
                    $("#serialNumberModal").modal('show');
                    $("#staticTableDiv").show();
                    $("#dynamicTableDiv").hide();
                    $("#staticbuttondiv").show();
                    $("#dynamicbuttondiv").hide();
                    
                    $('#laravel-datatable-crud-snedit').DataTable({
                        destroy: true,
                        processing: true,
                        serverSide: true,
                        "order": [[ 0, "desc" ]],
                        "pagingType": "simple",
                        language: { search: '', searchPlaceholder: "Search here"},
                        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                        ajax: {
                            url: '/showSerialNmRecStatic/'+headerid+'/'+itemid,
                            type: 'GET',
                            },
                        columns: [
                            { data: 'id', name: 'id', 'visible': false },
                            { data: 'item_id', name: 'item_id','visible': false},
                            { data: 'store_id', name: 'store_id','visible': false},  
                            { data: 'BrandName', name: 'BrandName'},
                            { data: 'ModelName', name: 'ModelName' },
                            { data: 'ManufactureDate', name: 'ManufactureDate' },
                            { data: 'ExpireDate', name: 'ExpireDate' },
                            { data: 'BatchNumber', name: 'BatchNumber' },
                            { data: 'SerialNumber', name: 'SerialNumber' },
                            { data: 'action', name: 'action' },
                        ],
                    });
                }
            }  
        }
        //End serial no or batch no or expire date

        //Add serial no or batch no or expire date
        $('.addSerialnumbes').click(function() {
            var quantity = $(this).data('qnt');
            var headerid = $(this).data('headerid');
            var itemid = $(this).data('itemid');
            var storeid = $(this).data('storeid');
            var reqsnm = $(this).data('reqsn');
            var reqexd = $(this).data('reqed');
            var inserted = $(this).data('itemcnt');
            var itemname = $(this).data('itmname');
            $("#serialnumbertitle").html("Register Serial number , Batch number or Expire date for <b><u>"+itemname+"<u></b>");
            quantity = quantity == '' ? 0 : quantity;
            if(quantity==0){
                toastrMessage('error',"Please insert quantity first","Error");
            }
            else{
                
                if(reqsnm==="Require"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#serialnumdiv").show();
                }
                if(reqexd==="Require-BatchNumber"){
                    $("#batchnumberdiv").show();
                    $("#quantitydiv").show();
                    $("#expiredatediv").hide();
                }
                if(reqexd==="Require-ExpireDate"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").show();
                }
                if(reqexd==="Require-Both"){
                    $("#batchnumberdiv").show();
                    $("#expiredatediv").show();
                    $("#quantitydiv").show();
                }
                if(reqexd==="Not-Require"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").hide();
                }
                if(reqexd==="Not-Require" && reqsnm==="Require"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").hide();
                    $("#serialnumdiv").show();
                }
                if(reqsnm==="Require" && reqexd==="Require-ExpireDate"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").show();
                    $("#serialnumdiv").show();
                }
                if(reqexd==="Require-BatchNumber" && reqsnm==="Require"){
                    $("#batchnumberdiv").show();
                    $("#quantitydiv").show();
                    $("#expiredatediv").hide();
                    $("#serialnumdiv").show();
                }
                if(reqexd==="Require-Both" && reqsnm==="Require"){
                    $("#batchnumberdiv").show();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").show();
                    $("#serialnumdiv").show();
                }
                if(reqsnm==="Require" && reqexd==="Not-Require"){
                    $("#batchnumberdiv").hide();
                    $("#quantitydiv").hide();
                    $("#expiredatediv").hide();
                    $("#serialnumdiv").show();
                }
                if(reqexd==="Require-BatchNumber" && reqsnm==="Not-Require"){
                    $("#batchnumberdiv").show();
                    $("#quantitydiv").show();
                    $("#expiredatediv").hide();
                    $("#serialnumdiv").hide();
                }
                if(reqexd==="Require-Both" && reqsnm==="Not-Require"){
                    $("#batchnumberdiv").show();
                    $("#quantitydiv").show();
                    $("#expiredatediv").show();
                    $("#serialnumdiv").hide();
                    
                }
                $("#serialnumreq").val(reqsnm);
                $("#expirenumreq").val(reqexd);
                $("#tableid").val("");
                $("#serheaderid").val(headerid);
                $("#seritemid").val(itemid);
                $("#serstoreid").val(storeid);
                $("#storeQuantity").val(quantity);
                var remaining=parseFloat(quantity)-parseFloat(inserted);
                $("#totalQuantityLbl").html(quantity);
                $("#insertedQuantityLbl").html(inserted);
                $("#remainingQuantityLbl").html(remaining);
                $("#serialNumberModal").modal('show');
                $("#staticTableDiv").show();
                $("#dynamicTableDiv").hide();
                $("#staticbuttondiv").show();
                $("#dynamicbuttondiv").hide();
                $('#laravel-datatable-crud-snedit').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                "order": [[ 0, "desc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: '/showSerialNmRecStatic/'+headerid+'/'+itemid,
                    type: 'GET',
                    },
                columns: [
                    { data: 'id', name: 'id', 'visible': false },
                    { data: 'item_id', name: 'item_id','visible': false},
                    { data: 'store_id', name: 'store_id','visible': false},  
                    { data: 'BrandName', name: 'BrandName'},
                    { data: 'ModelName', name: 'ModelName' },
                    { data: 'ManufactureDate', name: 'ManufactureDate' },
                    { data: 'ExpireDate', name: 'ExpireDate' },
                    { data: 'BatchNumber', name: 'BatchNumber' },
                    { data: 'SerialNumber', name: 'SerialNumber' },
                    { data: 'action', name: 'action' },
                ],
            });
            }
        });
        //End serial no or batch no or expire date

        //Start Voucher type info
        $('#voucherType').on('change', function() {
            var sid = $('#supplier').val();
            var voucherTypeVar = $('#voucherType').val();
            if (voucherTypeVar === "Manual-Receipt") {
                $('#mrcDiv').hide();
                $('#MrcNumber').val(null).trigger('change');
                $('#invoicenumberdiv').hide();
                $('#InvoiceNumber').val("");
                $('#invoiceNumber-error').html("");
                $('#docinfolbl').html("Doc. Number");
            }
            else if (voucherTypeVar === "Fiscal-Receipt") {
                $('#mrcDiv').show();
                $('#MrcNumber').val(null).trigger('change');
                $('#invoicenumberdiv').show();
                $('#InvoiceNumber').val("");
                $('#invoiceNumber-error').html("");
                $('#docinfolbl').html("FS Number");
            } 
            else if (($('#categoryInfoLbl').text() == "Supplier" || $('#categoryInfoLbl').text() =="Customer&Supplier") && voucherTypeVar == "Fiscal-Receipt") {
                $('#mrcDiv').show();
                $('#invoicenumberdiv').show();
                $('#InvoiceNumber').val("");
                $('#invoiceNumber-error').html("");
                $('#docinfolbl').html("FS Number");
            } else if ($('#categoryInfoLbl').text() == "") {
                $('#mrcDiv').hide();
                $('#MrcNumber').val(null).trigger('change');
                $('#invoicenumberdiv').hide();
                $('#InvoiceNumber').val("");
                $('#invoiceNumber-error').html("");
                $('#docinfolbl').html("Doc. Number");
            } else {
                $('#mrcDiv').hide();
                $('#MrcNumber').val(null).trigger('change');
                $('#invoicenumberdiv').hide();
                $('#InvoiceNumber').val("");
                $('#invoiceNumber-error').html("");
                $('#docinfolbl').html("Doc. Number");
            }
        });
        //End Voucher type info

        //Start Store events
        $('#store').on('change', function() {
            var sroreidvar = $(this).val();
            $('.storeid').val(sroreidvar);
        });
        //End Store events
        
        $("#adds").click(function() {
            var voucherst = $('#VoucherStatus').val()||0;
            var source_type = $('#source_type').val();
            var lastrowcount = $('#dynamicTable tr:last').find('td').eq(23).find('input').val();
            var itemids = $(`#itemNameSl${lastrowcount}`).val();
            if(itemids !== undefined && itemids === null){
                $(`#select2-itemNameSl${lastrowcount}-container`).parent().css('background-color',errorcolor);
                toastrMessage('error',"Please select item from highlighted field","Error");
            }
            else{
                ++i;
                ++m;
                j += 1;
                
                $("#dynamicTable > tbody").append(`<tr>
                    <td style="font-weight:bold;text-align:center;width:3%">${j}</td>
                    <td style="width:25%"><select id="itemNameSl${m}" class="select2 form-control itemName" onchange="itemVal(this)" name="row[${m}][ItemId]"></select></td>
                    <td style="width:10%"><select id = "uom${m}" class ="select2 form-control uom" onchange = "uomVal(this)" name = "row[${m}][uom]"></select></td>
                    <td style="width:11%"><input type="number" name="row[${m}][Quantity]" placeholder="Quantity" id="quantity${m}" class="quantity form-control numeral-mask" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;"/></td>
                    <td style="width:12%"><input type="number" name="row[${m}][UnitCost]" placeholder="Unit Cost" id="unitcost${m}" class="unitcost form-control numeral-mask" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>
                    <td style="width:12%"><input type="number" name="row[${m}][BeforeTaxCost]" id="beforetax${m}" class="beforetax form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>
                    <td style="width:12%" class="vatproperty"><input type="number" name="row[${m}][TaxAmount]" id="taxamounts${m}" class="taxamount form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>
                    <td style="width:12%" class="vatproperty"><input type="number" name="row[${m}][TotalCost]" id="total${m}" class="total form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][Common]" id="common${m}" class="common form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][TransactionType]" id="TransactionType${m}" class="TransactionType form-control" readonly="true" value="Receiving" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][ItemType]" id="ItemType${m}" class="ItemType form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][StoreId]" id="storeid${m}" class="storeid form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][DefaultUOMId]" id="DefaultUOMId${m}" class="DefaultUOMId form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][NewUOMId]" id="NewUOMId${m}" class="NewUOMId form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][ConversionAmount]" id="ConversionAmount${m}" class="ConversionAmount form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][ConvertedQuantity]" id="ConvertedQuantity${m}" class="ConvertedQuantity form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][RetailerPrice]" id="RetailerPrice${m}" class="RetailerPrice form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][Wholeseller]" id="Wholeseller${m}" class="Wholeseller form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][tax]" id="tax${m}" class="tax form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="width:3%;text-align:center;"><button type="button" class="btn btn-light btn-sm addsernum" style="display:none;color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF" onclick="addser(this)"><i class="fa fa-plus fa-lg" aria-hidden="true"></i></button><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][RequireSerialNumber]" id="RequireSerialNumber${m}" class="RequireSerialNumber form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][RequireExpireDate]" id="RequireExpireDate${m}" class="RequireExpireDate form-control" readonly="true" style="font-weight:bold;"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][insertedqty]" id="insertedqty${i}" class="insertedqty form-control" readonly="true" style="font-weight:bold;" value="0"/></td>
                    <td style="display:none;"><input type="hidden" name="row[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                </tr>`);

                if(parseInt(voucherst) == 1 && source_type == "Purchase"){
                    $('.vatproperty').show();
                }
                else if(parseInt(voucherst) == 2 || source_type == "Production"){
                    $('.vatproperty').hide();
                }

                var rnum = $('#commonVal').val();
                $('.common').val(rnum);
                var sroreidvar = $('#store').val();
                $('.storeid').val(sroreidvar);
                var opt = `<option selected disabled value=""></option>`;
                var options = $("#itemnamefooter > option").clone();
                $(`#itemNameSl${m}`).append(options);
                $('#dynamicTable > tbody  > tr').each(function(index, tr) {
                    let item_id = $(this).find('.itemName').val();
                    $(`#itemNameSl${m} option[value="${item_id}"]`).remove(); 
                });
                
                $(`#itemNameSl${m}`).append(opt);
                $(`#itemNameSl${m}`).select2
                ({
                    placeholder: "Select item here...",
                });
                $(`#uom${m}`).select2
                ({
                    placeholder: "Select UOM here...",
                });
                $(`#select2-itemNameSl${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                $(`#select2-uom${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
            
                CalculateGrandTotal();
                renumberRows();
            }
        });

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
            CalculateGrandTotal();
            renumberRows();
            --i;
        });

        function renumberRows() {
            var ind;
            $('#dynamicTable > tbody > tr').each(function(index, el) {
                $(this).children('td').first().text(++index);
                $('#numberofItemsLbl').html(index);
                ind = index;
            });
            if (ind == 0) {
                $('#itemcodeInfoLbl').text("");
                $('#itemInfoLbl').text("");
                $('#itemInfoLbl').text("");
                $('#uomInfoLbl').text("");
                $('#itemCategoryInfoLbl').text("");
                $('#rpInfoLbl').text("");
                $('#wsInfoLbl').text("");
                $('#partNumInfoLbl').text("");
                $('#skuInfoLbl').text("");
                $('#taxInfoLbl').text("");
                $('#itemInfoCardDiv').hide();
                $('#pricingTable').hide();
            } else {
                $('#itemInfoCardDiv').show();
                $('#pricingTable').show();
            }
        }

        //Start save receiving
        $('#savebutton').click(function() {
            var optype = $("#operationtypes").val();
            var vType = $("#VoucherStatus").val() == 1 && $("#source_type").val() == "Purchase" ? 1 : 2;
            var source_type = $("#source_type").val();
            var voucher_st = $("#VoucherStatus").val();
            var sup = supplier.value;
            var str = store.value;
            var arr = [];
            var found = 0;
            $('.itemName').each(function() {
                var name = $(this).val();

                if (arr.includes(name)) {
                    found++;
                } else {
                    arr.push(name);
                }
            });
            if (found) {
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                    $('#saveHoldbutton').prop("disabled", false);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error',"There is duplicate item","Error");
            } else if (sup == "1" && str == "1") {
                $('#store-error').html("Invalid Selection");
                $('#supplier-error').html("Invalid Selection");
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                    $('#saveHoldbutton').prop("disabled", false);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error',"Invalid supplier and store selection","Error");
            } else if (sup == "1") {
                $('#supplier-error').html("Invalid Selection");
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                    $('#saveHoldbutton').prop("disabled", false);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error',"Invalid supplier selection","Error");
            } else if (str == "1") {
                $('#store-error').html("Invalid Selection");
                if(parseFloat(optype)==1){
                    $('#savebutton').text('Save');
                    $('#savebutton').prop("disabled", false);
                    $('#saveHoldbutton').prop("disabled", false);
                }
                else if(parseFloat(optype)==2){
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                }
                toastrMessage('error',"Invalid staion selection","Error");
            } else {
                var numofitems = $('#numberofItemsLbl').text();
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: '/saveReceiving',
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
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Saving...');
                            $('#savebutton').prop("disabled", true);
                            $('#saveHoldbutton').prop("disabled", true);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Updating...');
                            $('#savebutton').prop("disabled", true);
                        }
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
                            if (data.errors.SourceType) {
                                $('#source_type-error').html(data.errors.SourceType[0]);
                            }
                            if (data.errors.supplier) {
                                $('#supplier-error').html(data.errors.supplier[0]);
                            }
                            if (data.errors.PaymentType) {
                                $('#paymentType-error').html(data.errors.PaymentType[0]);
                            }
                            if (data.errors.VoucherStatus) {
                                var text = data.errors.VoucherStatus[0];
                                text = text.replace("voucher status", "receiving type");
                                $('#voucherstatus-error').html(text);
                            }
                            if (data.errors.voucherType) {
                                var text = data.errors.voucherType[0];
                                text = text.replace("1", "available");
                                text = text.replace("voucher", "invoice");
                                $('#voucherType-error').html(text);
                            }
                            if (data.errors.VoucherNumber) {
                                var text = data.errors.VoucherNumber[0];
                                text = text.replace("1", "available");
                                $('#voucherNumber-error').html(text);
                            }
                            if (data.errors.InvoiceNumber) {
                                $('#invoiceNumber-error').html(data.errors.InvoiceNumber[0]);
                            }
                            if (data.errors.productionNumber) {
                                $('#production-number-error').html(data.errors.productionNumber[0]);
                            }
                            if (data.errors.MrcNumber) {
                                $('#mrcNumber-error').html(data.errors.MrcNumber[0]);
                            }
                            if (data.errors.date) {
                                $('#date-error').html(data.errors.date[0]);
                            }
                            if (data.errors.store) {
                                $('#store-error').html(data.errors.store[0]);
                            }
                            if (data.errors.Purchaser) {
                                var src_type = $('#source_type').html();
                                var text = data.errors.Purchaser[0];
                                text = text.replace("purchaser", "purchaser/ delivered by");
                                $('#purchaser-error').html(text);
                            }
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Check your inputs","Error");
                        } 
                        else if (data.errorv2) {
                            var error_html = '';
                            var selecteditemsvar = '';
                            $('#dynamicTable > tbody > tr').each(function (index) {
                                let k = $(this).find('.vals').val();
                                var itmid = ($(`#itemNameSl${k}`)).val();
                                var insqnt = ($(`#insertedqty${k}`)).val();
                                if(($(`#quantity${k}`).val())!=undefined){
                                    var qnt = $(`#quantity${k}`).val();
                                    if(isNaN(parseFloat(qnt)) || parseFloat(qnt) == 0){
                                        $(`#quantity${k}`).css("background", errorcolor);
                                    }
                                }
                                if(($(`#unitcost${k}`).val()) != undefined){
                                    var unitc = $(`#unitcost${k}`).val();
                                    if(isNaN(parseFloat(unitc)) || parseFloat(unitc) == 0){
                                        $(`#unitcost${k}`).css("background", errorcolor);
                                    }
                                }
                                if(($(`#beforetax${k}`).val()) != undefined){
                                    var beforetx = $(`#beforetax${k}`).val();
                                    if(isNaN(parseFloat(beforetx)) || parseFloat(beforetx) == 0){
                                        $(`#beforetax${k}`).css("background", errorcolor);
                                    }
                                }
                                if(($(`#taxamounts${k}`).val()) != undefined){
                                    var totaltax = $(`#taxamounts${k}`).val();
                                    if(isNaN(parseFloat(totaltax)) || parseFloat(totaltax) == 0){
                                        $(`#taxamounts${k}`).css("background", errorcolor);
                                    }
                                }
                                if(($(`#total${k}`).val()) != undefined){
                                    var gtotal=$(`#total${k}`).val();
                                    if(isNaN(parseFloat(gtotal)) || parseFloat(gtotal) == 0){
                                        $(`#total${k}`).css("background", errorcolor);
                                    }
                                }
                                if(isNaN(parseFloat(itmid)) || parseFloat(itmid) == 0){
                                    $(`#select2-itemNameSl${k}-container`).parent().css('background-color',errorcolor);
                                }
                                if(($(`#insertedqty${k}`).val())!=undefined && ($(`#quantity${k}`).val())!=undefined){
                                    var insertedquantitys = $(`#insertedqty${k}`).val();
                                    var actualquantity = $(`#quantity${k}`).val()||0;
                                    if((parseFloat(insertedquantitys) != parseFloat(actualquantity)) && parseFloat(actualquantity) != 0){
                                        $(`#itemNameSl${k} :selected`).each(function() {
                                            selecteditemsvar += `${this.text} </br>`;
                                        });
                                        error_html = ` and insert serial number or expire date for</br>${selecteditemsvar}`;
                                    } 
                                }
                            });
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Please insert valid data on highlighted fields!</br>"+error_html,"Error");
                        } 
                        else if (found) {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"There is duplicate entry","Error");
                        } 
                        else if (data.dberrors) {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Please contact administrator","Error");
                        }
                        else if(data.emptyerror)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Please add atleast one item","Error");
                        } 
                        else if(data.dateerrors)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Please post ending first to register this purchase","Error");
                        }
                        else if(data.strdifferrors)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"You can not change current station to posted station","Error");
                        }
                        else if(data.fydaterror)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"The Invoice date is outoff the current system fisical year. please check the invoce date </br>OR</br>Post the ending","Error");
                        }
                        else if(data.empty_table)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"You should add atleast one item","Error");
                        }
                        else if (data.qnterror) {
                            var singleVal='';
                            var remitems='';
                            var loopedVal='';
                            var indx='';
                            var indxrem='';
                            var count='';
                            var len=data['qnterror'].length;
                            count=data.countedval;
                            $.each(data.countItems, function(index, value) {
                                singleVal=value.ItemName;
                            });
                            $.each(data.countremitems, function(index, value) {
                                remitems=value.RemovedItemName;
                            });
                            loopedVal=singleVal+"</br>"+remitems;
                            toastrMessage('error',"The following items have a transactions you cant edit</br>"+loopedVal,"Error");
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                        } 
                        else if (data.detqnterror) {
                            var singleVal='';
                            var remitems='';
                            var loopedVal='';
                            var indx='';
                            var indxrem='';
                            var count='';
                            var len=data['detqnterror'].length;
                            count=data.countedval;

                            $.each(data.countItems, function(index, value) {
                                singleVal = value.ItemName;
                            });

                            $.each(data.countremitems, function(index, value) {
                                remitems = value.RemovedItemName;
                            });
                            loopedVal = singleVal+"</br>"+remitems;
                            toastrMessage('error',"The following items have a transactions you cant edit</br>"+loopedVal,"Error");
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                        } 
                        else if (data.success) {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('success',"Successful","Success");

                            $(".receiving-tab-view").removeClass("active");
                            $("#source_type").val() == "Production" ? $(".prd-view").addClass("active") : $(".pur-view").addClass("active");
                            countReceivingStatusFn(data.fiscalyr,"pur");
                            countReceivingStatusFn(data.fiscalyr,"prd");

                            var oTable = $('#laravel-datatable-crud').dataTable();
                            oTable.fnDraw(false);

                            var pTable = $('#laravel-datatable-crud-prd').dataTable();
                            pTable.fnDraw(false);
                            if(parseFloat(optype) == 2){
                                createReceivingInfoFn(data.receivingId,vType);
                            }
                            $("#inlineForm").modal('hide');
                            var isChecked = $('#printGRVCBX').is(':checked');
                            if (isChecked == true) {
                                var link = $("#source_type").val() == "Purchase" ? "/grv/" + data.receivingId : "/grv_prd/" + data.receivingId;
                                window.open(link, 'GRV', 'width=1200,height=800,scrollbars=yes');
                            }
                        }
                    },
                });
            }
        });
        //End save receiving

        //start checkbox change function
        $(function() {
            $("#printGRVCBX").click(function() {
                if ($(this).is(":checked")) {
                    $('#checkboxVali').val('1');

                } else {
                    $('#checkboxVali').val('0');
                }
            });
        });
        //end checkbox change function

        //start checkbox change function
        $(function() {
            $("#hideGRVCBX").click(function() {
                if ($(this).is(":checked")) {
                    $('#hidegrvcheckbox').val('1');

                } else {
                    $('#hidegrvcheckbox').val('0');
                }
            });
        });
        //end checkbox change function

        //Start get hold number value
        $('#addrecbutton').click(function(){ 
            $.get("/getHoldNumber", function(data) {
                $('#holdnumberi').val(data.holdnum);
                $('#receivingnumberi').val(data.recnum);
                $('#witholdPercenti').val(data.witholdPer);
                $('#withodingTitleLbl').html("Witholding (" + data.witholdPer + "%)");
                $('#witholdMinAmounti').val(data.witholdAmnt);
                var dbval = data.ReceivingHoldCount;
                var rnum = (Math.floor(Math.random() * 10000) + 10000).toString().substring(1);
                $('#commonVal').val(rnum + dbval);
            });
            resetFormFn();
            $('#tid').val("");
            $('#receivingId').val("");
            $('#hiddenstoreval').val("");
            $("#newreceivingmodaltitles").html("Add Receiving");
            $("#inlineForm").modal('show');
        });
        //End get hold number value

        function resetFormFn(){
            $('#source_type').val(null).select2
            ({
                placeholder: "Select source type here",
                minimumResultsForSearch: -1
            });
            $('#supplier').val(null).select2
            ({
                placeholder: "Select supplier here",
                dropdownCssClass : 'commprp',
            });
            $('#store').val(null).select2
            ({
                placeholder: "Select station here",
            });
            $('#Purchaser').val(null).select2
            ({
                placeholder: "Select purchased by here",
            });
            $('#voucherType').val(null).select2
            ({
                placeholder: "Select voucher type here",
                minimumResultsForSearch: -1
            });
            $('#PaymentType').val(null).select2
            ({
                placeholder: "Select payment type here",
                minimumResultsForSearch: -1
            });
            $('#MrcNumber').val(null).select2
            ({
                placeholder: "Select MRC No. here",
            });
            $('#VoucherStatus').val(null).select2
            ({
                placeholder: "Select receiving type here",
                minimumResultsForSearch: -1
            });
            $('#ReceivingType').val(null).select2
            ({
                placeholder: "Select type here",
                minimumResultsForSearch: -1
            });
            $('#ProductType').val(null).select2
            ({
                placeholder: "Select production type here",
                minimumResultsForSearch: -1
            });

            $("#printgrvdiv").show();
            $("#savebutton").show();
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled", false);
            $("#checkboxVali").val("1");
            $("#operationtypes").val("1");
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            
            $('#docinfolbl').html("FS Number");
            $("#voucherType option[value=Declarasion]").hide();
            $("#voucherType option[value=Manual-Receipt]").show();
            $('#invoicenumberdiv').hide();
            $('.invprop').show(); 
            $('.vatproperty').show();
            $('#beforeAfterTax').html("Before Tax");
            $('#subGrandTotalLbl').html("Sub Total");
            $('#invdatelbl').html("Invoice Date");
            $('#mrcDiv').hide();

            $("#statusdisplay").html("");
            $(".errordatalabel").html("");
            $(".mainforminp").val("");
            $(".form_reset_cls").html("");
            $("#invoicenumberdiv").show();
            $(".major_class").hide();

            $("#purchase_deliver_lbl").html("Purchased By");
            $("#invoice_deliver_lbl").html("Date<b style='color: red; font-size:16px;'>*</b>");

            $("#voucherType option[value=Declarasion]").hide();
            $("#voucherType option[value=Fiscal-Receipt]").show();
            $("#voucherType option[value=Manual-Receipt]").show();

            $("#dynamicTable > tbody").empty();

            can_change_src_type = true;

            $('#printGRVCBX').prop('checked', true);
            $('#hideGRVCBX').prop('checked', false);

            flatpickr('#date', { dateFormat: 'Y-m-d',clickOpens:true,maxDate:currentdate});
        }

        function calculateVat(vstatus){
            var quantity = 0;
            var unitcost = 0;
            var beforetax = 0;
            var tax = 0;
            var total = 0;
            var linetotal = 0;
            var taxpercent = 15;
            
            if(parseInt(vstatus) == 1){
                for(var i = 0;i <= m;i++){
                    quantity = $('#quantity'+i).val()||0;
                    unitcost = $('#unitcost'+i).val()||0;
                    unitcost = unitcost == '' ? 0 : unitcost;
                    quantity = quantity == '' ? 0 : quantity;
                    total = parseFloat(unitcost) * parseFloat(quantity);
                    taxamount = (parseFloat(total) * parseFloat(taxpercent) / 100);
                    linetotal = parseFloat(total) + parseFloat(taxamount);
                    $('#beforetax'+i).val(total.toFixed(2));
                    $('#taxamounts'+i).val(taxamount.toFixed(2));
                    $('#total'+i).val(linetotal.toFixed(2));
                }
            }
            else if(parseInt(vstatus)==2){
                for(var i=0;i<=m;i++){
                    quantity=$('#quantity'+i).val()||0;
                    unitcost=$('#unitcost'+i).val()||0;
                    unitcost = unitcost == '' ? 0 : unitcost;
                    quantity = quantity == '' ? 0 : quantity;
                    total = parseFloat(unitcost) * parseFloat(quantity);
                    
                    $('#beforetax'+i).val(total.toFixed(2));
                    $('#taxamounts'+i).val("0");
                    $('#total'+i).val(total.toFixed(2));
                }
            }
            CalculateGrandTotal();
        }

        function CalculateTotal(ele) {
            var inputid = ele.getAttribute('id');
            var cid = $(ele).closest('tr').find('.vals').val();
            var taxpercent = $(`#tax${cid}`).val() > 0 ? $(`#tax${cid}`).val() : 0;
            var unitcost = $(ele).closest('tr').find('.unitcost').val();
            var quantity = $(ele).closest('tr').find('.quantity').val();
            var retailerprice = $(ele).closest('tr').find('.RetailerPrice').val();
            var wholeseller = $(ele).closest('tr').find('.Wholeseller').val();
            var reqexp = $(ele).closest('tr').find('.RequireExpireDate').val();
            var reqser = $(ele).closest('tr').find('.RequireSerialNumber').val();
            
            unitcost = unitcost == '' ? 0 : unitcost;
            quantity = quantity == '' ? 0 : quantity;
            retailerprice = retailerprice == '' ? 0 : retailerprice;
            wholeseller = wholeseller == '' ? 0 : wholeseller;
            
            if (!isNaN(unitcost) && !isNaN(quantity)) {
                var total = parseFloat(unitcost) * parseFloat(quantity);
                var taxamount = (parseFloat(total) * parseFloat(taxpercent) / 100);
                var linetotal = parseFloat(total) + parseFloat(taxamount);
                $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
                $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
                $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));

                if(inputid==="unitcost"+cid){
                    $(ele).closest('tr').find('.unitcost').css("background","white");
                }
                if(inputid==="quantity"+cid){
                    $(ele).closest('tr').find('.quantity').css("background","white");
                }
                if(parseFloat(total)>0){
                    $(ele).closest('tr').find('.beforetax').css("background","#efefef");
                    $(ele).closest('tr').find('.taxamount').css("background","#efefef");
                    $(ele).closest('tr').find('.total').css("background","#efefef");
                }
            }
            var defuom = $(ele).closest('tr').find('.DefaultUOMId').val();
            var newuom = $(ele).closest('tr').find('.NewUOMId').val();
            var convamount = $(ele).closest('tr').find('.ConversionAmount').val();
            var convertedq = parseFloat(quantity) / parseFloat(convamount);
            $(ele).closest('tr').find('.ConvertedQuantity').val(convertedq);
            if(reqexp === "Not-Require" && reqser === "Not-Require"){
                $(ele).closest('tr').find('.insertedqty').val(quantity);
            }
            CalculateGrandTotal();
        }

        function CalculateGrandTotal() {
            var subtotal = 0;
            var tax = 0;
            var grandTotal = 0;
            var witholdam = $('#witholdMinAmounti').val()||0;
            var witholdpr = $('#witholdPercenti').val()||0;
            var source_type = $('#source_type').val();
            var receiving_type = $('#VoucherStatus').val();

            $.each($('#dynamicTable').find('.beforetax'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    subtotal += parseFloat($(this).val());
                }
            });
            $.each($('#dynamicTable').find('.taxamount'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    tax += parseFloat($(this).val());
                }
            });
            $.each($('#dynamicTable').find('.total'), function() {
                if ($(this).val() != '' && !isNaN($(this).val())) {
                    grandTotal += parseFloat($(this).val());
                }
            });
            var cc = $('#categoryInfoLbl').text();
            if (parseFloat(subtotal.toFixed(2)) >= parseFloat(witholdam) && parseFloat(witholdpr) > 0 && source_type == "Purchase" && receiving_type == 1) {
                var st = parseFloat(subtotal.toFixed(2));
                var wp = parseFloat(witholdpr);
                var tt = 0;
                var np = 0;
                tt = (st * wp) / 100;
                np = parseFloat(grandTotal.toFixed(2)) - tt;
                $('#witholdingAmntLbl').html(numformat(tt.toFixed(2)));
                $('#witholdingAmntin').val(tt.toFixed(2));
                $('#netpayLbl').html(numformat(np.toFixed(2)));
                $('#netpayin').val(np.toFixed(2));
                if (cc === "Foreigner-Supplier" || cc === "Person") {
                    $("#witholdingTr").hide();
                    $("#netpayTr").hide();
                } 
                else if (parseFloat(subtotal.toFixed(2)) >= parseFloat(witholdam) && parseFloat(witholdpr) > 0) {
                    $("#witholdingTr").show();
                    $("#netpayTr").show();
                }
            } 
            else if (parseFloat(subtotal.toFixed(2)) < parseFloat(witholdam) || parseFloat(witholdpr) == 0 || cc ==="Foreigner-Supplier" || cc === "Person") {
                resWitholdCalcFn();
            }
            $('#subtotalLbl').html(numformat(subtotal.toFixed(2)));
            $('#subtotali').val(subtotal.toFixed(2));
            $('#taxLbl').html(numformat(tax.toFixed(2)));
            $('#taxi').val(tax.toFixed(2));
            $('#grandtotalLbl').html(numformat(grandTotal.toFixed(2)));
            $('#grandtotali').val(grandTotal.toFixed(2));
        }

        function resWitholdCalcFn(){
            $('#witholdingAmntLbl').html("0");
            $('#witholdingAmntin').val("0");
            $('#netpayLbl').html("0");
            $('#netpayin').val("0");
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
        }

        function CalculateAddHoldTotal(ele) {
            var taxpercent = $("#taxpercenti").val();
            var quantity = $('#quantityhold').val();
            var unitcost = $('#unitcosthold').val();
            var retailerprice = $('#retailerpricei').val();
            var wholeseller = $('#wholeselleri').val();
            unitcost = unitcost == '' ? 0 : unitcost;
            quantity = quantity == '' ? 0 : quantity;
            if (!isNaN(unitcost) && !isNaN(quantity)) {
                var total = parseFloat(unitcost) * parseFloat(quantity);
                var taxamount = (parseFloat(total) * parseFloat(taxpercent) / 100);
                var linetotal = parseFloat(total) + parseFloat(taxamount);
                $('#beforetaxhold').val(total.toFixed(2));
                $('#taxamounthold').val(taxamount.toFixed(2));
                $('#totalcosthold').val(linetotal.toFixed(2));
            }
            var defuom = $('#defaultuomi').val();
            var newuom = $('#newuomi').val();
            var convamount = $('#convertedamnti').val();
            var convertedq = parseFloat(quantity) / parseFloat(convamount);
            $('#convertedqi').val(convertedq);
        }

        //Start withold settle 
        $('#settlewitholdbtn').click(function(){
            var receipt_num = $('#ReceiptNumber').val();
            var receipt_date = $('#ReceiptDate').val();

            if(!isNaN(parseInt(receipt_num)) && receipt_date != ""){
                Swal.fire({
                    title: confirmation_title,
                    text: 'Are you sure you want to settle the withholding receipts for the selected records?',
                    icon: confirmation_icon,
                    showCloseButton: true,
                    showCancelButton: true,      
                    allowOutsideClick: false,
                    confirmButtonText: 'Settle',
                    cancelButtonText: 'Close',
                    customClass: {
                        confirmButton: 'btn btn-info',
                        cancelButton: 'btn btn-danger'
                    }
                }).then(function (result) {
                    if (result.value) {
                        settleWitholdRecFn();
                    }
                    else if (result.dismiss === Swal.DismissReason.cancel) {}
                });
            }
            else{
                if(isNaN(parseInt(receipt_num))){
                    $('#receipt-error').html("The receipt number field is required.");
                }
                if(receipt_date == "" || receipt_date == null){
                    $('#receipt-date-error').html("The receipt date field is required.");
                }
                toastrMessage('error',"Check your inputs","Error");
            }
        });
        //End withold settle number

        function settleWitholdRecFn(){
            var registerForm = $('#ManageWitholdForm');
            var formData = registerForm.serialize();
            
            $.ajax({
                url: '/settleWitholdFn',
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
                    if (data.recerror) {
                        $('#receipt-error').html("receipt number already taken.");
                        toastrMessage('error',"Check your inputs, receipt number already taken.","Error");
                    }
                    else if (data.errors) {
                        if (data.errors.ReceiptNumber) {
                            $('#receipt-error').html(data.errors.ReceiptNumber[0]);
                        }
                        if (data.errors.ReceiptDate) {
                            $('#receipt-date-error').html(data.errors.ReceiptDate[0]);
                        }
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    else if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success){
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(data.recId,data.vStatus);
                        getWitholdDataFn(data.cus_id,data.trn_date);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                }
            });
        }

        //Start withold settle 
        $('#separateSettleBtn').click(function(){
            var registerForm = $('#sepwitholdSettleForm');
            var formData = registerForm.serialize();
            $.ajax({
                url: '/sepsettleWitholdFn',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#separateSettleBtn').text('Please Wait...');
                    $('#separateSettleBtn').prop("disabled", true);
                },
                success: function(data) {
                    if (data.recerror) {
                        $('#receipts-error').html("receipt number already taken.");
                        $('#separateSettleBtn').text('Settle');
                        $('#separateSettleBtn').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.errors) {
                        if (data.errors.ReceiptNumbers) {
                            $('#receipts-error').html(data.errors.ReceiptNumbers[0]);
                        }
                        $('#separateSettleBtn').text('Settle');
                        $('#separateSettleBtn').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.success) {
                        $('#separateSettleBtn').text('Settle');
                        $('#separateSettleBtn').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $("#separateSettleModal").modal('hide');
                        ReceiptNumberVal();
                    }
                },
            });
        });
        //End withold settle number

        function editReceivingFn(recIdVar) {
            var customercat = "";
            var status_color = "";
            var j = 0;
            $(".major_class").hide();
            $("#dynamicTable > tbody").empty();
            $('#printGRVCBX').prop('checked', false);
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $.ajax({
                type: "get",
                url: "{{url('getWithNumber')}}",
                dataType: "json",
                success: function (data) {
                    $('#witholdPercenti').val(data.witholdPer);
                    $('#withodingTitleLbl').html("Witholding (" + data.witholdPer + "%)");
                    $('#witholdMinAmounti').val(data.witholdAmnt);
                }
            });

            $.ajax({
                type: "get",
                url: "{{url('recevingedit')}}"+"/"+recIdVar,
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
                success: function (data) {
                    customercat = data.cuscatdata;
                    var statusvals = data.recData.Status;
                    var fyearrec = data.recData.fiscalyear;
                    var fyearcurr = data.fiscalyr;
                    var fyearstore = data.fiscalyrval;
                    
                    $.each(data.recData, function(key, value) {
                        $('#source_type').val(value.source_type).select2({minimumResultsForSearch: -1});
                        $('#supplier').val(value.CustomerId).select2({dropdownCssClass : 'commprp',});
                        $('#PaymentType').val(value.PaymentType).select2({minimumResultsForSearch: -1});
                        $('#VoucherStatus').val(value.VoucherStatus).select2({minimumResultsForSearch: -1});
                        $('#voucherType').val(value.VoucherType).select2({minimumResultsForSearch: -1});

                        $('#VoucherNumber').val(value.VoucherNumber);
                        $('#InvoiceNumber').val(value.InvoiceNumber);

                        $(`#MrcNumber option[value="${value.CustomerMRC}"]`).remove(); 
                        $('#MrcNumber').append(`<option selected value="${value.CustomerMRC}">${value.CustomerMRC}</option>`).select2();

                        $('#date').val(value.TransactionDate);
                        $('#Memo').val(value.Memo);
                        $('#store').val(value.StoreId).select2();
                        $('#hiddenstoreval').val(value.StoreId);
                        $('#Purchaser').val(value.source_type == "Purchase" ? value.PurchaserName : value.DeliveredBy).select2();

                        $('#production_number').val(value.productiono);
                        $('#requisition_number').val(value.requisitiono);

                        if(value.source_type == "Purchase"){
                            $(".purchase_class").show();
                            $("#purchase_deliver_lbl").html("Purchased By<b style='color: red; font-size:16px;'>*</b>");
                            $("#invoice_deliver_lbl").html("Invoice Date<b style='color: red; font-size:16px;'>*</b>");
                        }
                        else if(value.source_type == "Production"){
                            $(".production_class").show();
                            $("#purchase_deliver_lbl").html("Delivered By<b style='color: red; font-size:16px;'>*</b>");
                            $("#invoice_deliver_lbl").html("Date<b style='color: red; font-size:16px;'>*</b>");
                        }

                        var sid = value.CustomerId;
                        var statusvals = value.Status;
                        var voucherTypeVar = value.VoucherType;

                        if (voucherTypeVar == "Manual-Receipt") {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        }
                        else if (voucherTypeVar == "Fiscal-Receipt") {
                            $('#mrcDiv').show();
                            $('#invoicenumberdiv').show();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("FS Number");
                        }
                        else if ((customercat == "Supplier" || customercat =="Customer&Supplier") && voucherTypeVar == "Fiscal-Receipt") {
                            $('#mrcDiv').show();
                            $('#invoicenumberdiv').show();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("FS Number");
                        } 
                        else if (customercat == "") {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        } 
                        else {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        }

                        if(value.Status == "Draft"){
                            status_color = "#A8AAAE";
                        }
                        else if(value.Status == "Pending"){
                            status_color = "#f6c23e";
                        }
                        else if(value.Status == "Verified" || value.Status == "Checked"){
                            status_color = "#7367F0";
                        }
                        else if(value.Status == "Approved" || value.Status == "Confirmed"){
                            status_color = "#1cc88a";
                        }
                        else{
                            status_color = "#e74a3b";
                        }
                        $("#statusdisplay").html(`<span class="form_title" style='color:${status_color};font-weight:bold;text-shadow;1px 1px 10px ${status_color};font-size:16px;'>${value.DocumentNumber},     ${value.Status}</span>`);
                    });

                    $.each(data.receivingdt, function(key, value) {
                        ++i;
                        ++m;
                        ++j;
                        var vis = "";
                        if(value.ReSerialNm == "Require" || value.ReExpDate == "Require"){
                            vis = "visible";
                        }
                        else{
                            vis = "none";
                        }

                        $("#dynamicTable > tbody").append(`<tr>
                            <td style="font-weight:bold;text-align:center;width:3%;">${j}</td>
                            <td style="width:25%;"><select id="itemNameSl${m}" class="select2 form-control itemName" onchange="itemVal(this)" name="row[${m}][ItemId]"><option selected value="${value.ItemId}">${value.ItemCode}  ,   ${value.ItemName}  ,   ${value.SKUNumber}</option>@foreach ($itemSrced as $itemSrced)<option value="{{ $itemSrced->id }}">{{ $itemSrced->Code }} , {{ $itemSrced->Name }} , {{ $itemSrced->SKUNumber }}</option>@endforeach </select></td>
                            <td style="width:10%"><select id="uom${m}" class = "select2 form-control uom" onchange="uomVal(this)" name = "row[${m}][uom]"><option selected disabled value="${value.DefaultUOMId}">${value.UomName}</option></select></td>
                            <td style="width:11%"><input type="number" name="row[${m}][Quantity]" placeholder="Quantity" id="quantity${m}" class="quantity form-control numeral-mask" onkeyup="CalculateTotal(this)" value="${value.Quantity}" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;"/></td>
                            <td style="width:12%"><input type="number" name="row[${m}][UnitCost]" placeholder="Unit Cost" id="unitcost${m}" class="unitcost form-control numeral-mask" onkeyup="CalculateTotal(this)" value="${value.UnitCost}" onkeypress="return ValidateNum(event);"/></td>
                            <td style="width:12%"><input type="number" name="row[${m}][BeforeTaxCost]" id="beforetax${m}" class="beforetax form-control numeral-mask" readonly="true" value="${value.BeforeTaxCost}" style="font-weight:bold;"/></td>
                            <td style="width:12%" class="vatproperty"><input type="number" name="row[${m}][TaxAmount]" id="taxamounts${m}" class="taxamount form-control numeral-mask" readonly="true" value="${value.TaxAmount}" style="font-weight:bold;"/></td>
                            <td style="width:12%" class="vatproperty"><input type="number" name="row[${m}][TotalCost]" id="total${m}" class="total form-control numeral-mask" readonly="true" value="${value.TotalCost}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][Common]" id="common${m}" class="common form-control" readonly="true" value="${value.recdetcommon}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][TransactionType]" id="TransactionType${m}" class="TransactionType form-control" readonly="true" value="Receiving" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][ItemType]" id="ItemType${m}" class="ItemType form-control" readonly="true" value="${value.ItemType}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][StoreId]" id="storeid${m}" class="storeid form-control" readonly="true" value="${value.recdetstoreid}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][DefaultUOMId]" id="DefaultUOMId${m}" class="DefaultUOMId form-control" value="${value.DefaultUOMId}" readonly="true" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][NewUOMId]" id="NewUOMId${m}" class="NewUOMId form-control" readonly="true" value="${value.NewUOMId}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][ConversionAmount]" id="ConversionAmount${m}" class="ConversionAmount form-control" value="${value.ConversionAmount}" readonly="true" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][ConvertedQuantity]" id="ConvertedQuantity${m}" class="ConvertedQuantity form-control" readonly="true" value="${value.ConvertedQuantity}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][RetailerPrice]" id="RetailerPrice${m}" class="RetailerPrice form-control" readonly="true" value="${value.RetailerPrice}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][Wholeseller]" id="Wholeseller${m}" class="Wholeseller form-control" readonly="true" value="${value.Wholeseller}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][tax]" id="tax${m}" class="tax form-control" readonly="true" value="15" style="font-weight:bold;"/></td>
                            <td style="width:3%;text-align:center"><button type="button" class="btn btn-light btn-sm addsernum" style="display:${vis};color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF" onclick="addser(this)" title="Add serial number or expire date for value.ItemCode} ,   value.ItemName}  ,   value.SKUNumber} item!"><i class="fa fa-plus fa-lg" aria-hidden="true"></i></button><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][RequireSerialNumber]" id="RequireSerialNumber${m}" class="RequireSerialNumber form-control" readonly="true" value="${value.ReSerialNm}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][RequireExpireDate]" id="RequireExpireDate${m}" class="RequireExpireDate form-control" readonly="true" value="${value.ReExpDate}" style="font-weight:bold;"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][insertedqty]" id="insertedqty${i}" class="insertedqty form-control" readonly="true" style="font-weight:bold;" value="${value.Quantity}"/></td>
                            <td style="display:none;"><input type="hidden" name="row[${m}][vals]" id="vals${m}" class="vals form-control" readonly="true" style="font-weight:bold;" value="${m}"/></td>
                        </tr>`);

                        $('#pricing_tbl_tax').text(`Tax (${value.TaxTypeId}%)`);
                        $(`#itemNameSl${m}`).select2();
                        $('#numberofItemsLbl').text(j);
                        $(`#select2-itemNameSl${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                        $(`#select2-uom${m}-container`).parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    });
                    voucherStatusFn();
                    CalculateGrandTotal();
                }
            });

            $(".errordatalabel").html("");
            $("#pricingTable").show();
            $("#operationtypes").val(2);
            $('#receivingId').val(recIdVar);
            $('#savebutton').text('Update');
            $('#savebutton').prop("disabled", false);
            $("#printgrvdiv").hide();
            $('#checkboxVali').val(0);
            $("#newreceivingmodaltitles").html("Edit Receiving");
            $('#inlineForm').modal('show');
        }

        //Start show receiving doc info
        function receivingInfoFn(recordId,vStatus){
            createReceivingInfoFn(recordId,vStatus);
            $("#docInfoModal").modal('show');
        }

        function createReceivingInfoFn(recordId,vStatus){
            $("#statusid").val(recordId);
            $("#recordIds").val(recordId); 
            $('.info_common_div').hide();
            $('.infoRecDiv').hide();  
            $('.withold_lbl').hide();  
            var visibilitymode = false;
            var withold_count = null;
            var subtotal = 0;
            var withold_min_amount = 0;
            var receiving_type = 0;
            var lidata = "";
            var status_color = "";
            var action_links = "";
            var withold_btn_link = "";
            var major_btn_link = `<li><hr class="dropdown-divider"></li>`;
            var status_btn_link = `<li><hr class="dropdown-divider"></li>`;
            var flag_btn_link = `@can("Receiving-Hide")<li><hr class="dropdown-divider"></li>@endcan`;
            var print_btn_link = "";
            var edit_link = `
                @can("Receiving-Edit")
                    <li>
                        <a class="dropdown-item editReceivingRecord" href="javascript:void(0)" onclick="editReceivingFn(${recordId})" data-id="editReceivingLink${recordId}" id="editReceivingLink${recordId}" title="Edit record">
                        <span><i class="fa-solid fa-pencil"></i> Edit</span>  
                        </a>
                    </li>
                @endcan`;

            var withold_link = `
                @can("Withold-Settle")
                    <li>
                        <a class="dropdown-item witholdRecevingRecord" href="javascript:void(0)" onclick="witholdReceivingFn(${recordId})" data-id="witholdRecevingLink${recordId}" id="witholdRecevingLink${recordId}" title="Manage withold">
                        <span><i class="fas fa-sliders-h"></i> Manage Withholding</span>  
                        </a>
                    </li>
                @endcan`;
            
            var void_link = `
                @can("Receiving-Void")
                    <li>
                        <a class="dropdown-item voidlnbtn" href="javascript:void(0)" onclick="voidReceivingFn(${recordId})" data-id="voidReceivingLink${recordId}" id="voidReceivingLink${recordId}" title="Void record">
                        <span><i class="fa-solid fa-ban"></i> Void</span>  
                        </a>
                    </li>
                @endcan`;

            var undovoid_link = `
                @can("Receiving-Void")
                <li>
                    <a class="dropdown-item undovoidlnbtn" href="javascript:void(0)" onclick="undoReceivingFn(${recordId})" data-id="undovoidlink${recordId}" id="undovoidlink${recordId}" title="Undo void record">
                    <span><i class="fa fa-undo"></i> Undo Void</span>  
                    </a>
                </li>
                @endcan`;

            var show_link = `
                @can("Receiving-Hide")
                <li>
                    <a class="dropdown-item showreceivinglink" href="javascript:void(0)" onclick="showReceivingFn(${recordId})" data-id="showreceivinglink${recordId}" id="showreceivinglink${recordId}" title="Show receiving record">
                    <span><i class="fa fa-eye"></i> Show</span>  
                    </a>
                </li>
                @endcan`;

            var hide_link = `
                @can("Receiving-Hide")
                <li>
                    <a class="dropdown-item hideModal" href="javascript:void(0)" onclick="hideReceivingFn(${recordId})" data-id="hidereceivinglink${recordId}" id="hidereceivinglink${recordId}" title="Hide receiving record">
                    <span><i class="fa fa-eye-slash"></i> Hide</span>  
                    </a>
                </li>
                @endcan`;

            var change_to_pending_link = `
                @can("Receiving-ChangeToPending")
                <li>
                    <a class="dropdown-item changetopending" onclick="forwardReceivingFn()" id="changetopending" title="Change record to pending">
                    <span><i class="fa-solid fa-forward"></i> Change to Pending</span>  
                    </a>
                </li>
                @endcan`;

            var back_to_draft_link = `
                @can("Receiving-ChangeToPending")
                <li>
                    <a class="dropdown-item receivingbackward" id="backtodraft" title="Change record to draft">
                    <span><i class="fa-solid fa-backward"></i> Back to Draft</span>  
                    </a>
                </li>
                @endcan`;

            var check_link = `
                @can("Receiving-Check")
                <li>
                    <a class="dropdown-item checkreceiving" onclick="forwardReceivingFn()" id="checkreceiving" title="Change record to checked">
                    <span><i class="fa-solid fa-forward"></i> Check</span>  
                    </a>
                </li>
                @endcan`;

            var back_to_pending = `
                @can("Receiving-Check")
                <li>
                    <a class="dropdown-item receivingbackward" id="backtopending" title="Change record to pending">
                    <span><i class="fa-solid fa-backward"></i> Back to Pending</span>  
                    </a>
                </li>
                @endcan`;

            var approve_link = `
                @can("Receiving-Confirm")
                <li>
                    <a class="dropdown-item confirmreceiving" onclick="forwardReceivingFn()" id="confirmreceiving" title="Change record to confirmed">
                    <span><i class="fa-solid fa-forward"></i> Confirm</span>  
                    </a>
                </li>
                @endcan`;

            var back_to_check_link = `
                @can("Receiving-Confirm")
                <li>
                    <a class="dropdown-item receivingbackward" id="backtocheck" title="Change record to checked">
                    <span><i class="fa-solid fa-backward"></i> Back to Checked</span>  
                    </a>
                </li>
                @endcan`;

            var print_purchase_link = `
                <li>
                    <a class="dropdown-item printGrnLink" href="javascript:void(0)" data-link="/grv/${recordId}" data-id="printgrnlink${recordId}" id="printgrnlink${recordId}" title="Print GRV Attachment">
                    <span><i class="fa fa-file"></i> Print GRV</span>  
                    </a>
                </li>`;

            var print_production_link = `
                <li>
                    <a class="dropdown-item printGrnLink" href="javascript:void(0)" data-link="/grv_prd/${recordId}" data-id="printgrnprdlink${recordId}" id="printgrnprdlink${recordId}" title="Print GRV Attachment">
                    <span><i class="fa fa-file"></i> Print GRV</span>  
                    </a>
                </li>`;

            $.ajax({
                type: "get",
                url: "{{url('getWithNumber')}}",
                dataType: "json",
                success: function (data) {
                    $('#witholdPercenti').val(data.witholdPer);
                    $('#infowitholdingTitle').html("Witholding (" + data.witholdPer + "%)");
                    $('#witholdMinAmounti').val(data.witholdAmnt);
                    $("#infoWitholdPercent").val(data.witholdPer);
                }
            });

            $.ajax({
                type: "get",
                url: "{{url('showRecDataRec')}}"+'/'+recordId,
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
                success: function (data) {
                    can_change_src_type = data.can_change_srctype;
                    withold_count = data.getcountRec;
                    ids = [];
                    $('#selectedids').val(ids);
                    $('.infolbls').text("");
                    $('#infonumberofItemsLbl').text(data.count);
                    withold_min_amount = $('#witholdMinAmounti').val();

                    $.each(data.pricing, function(key, value) {
                        subtotal = value.SubTotal;
                    });

                    $.each(data.holdHeader, function(key, value) {
                        $('#info_source_type').html(value.source_type);
                        srctype_value = value.source_type;
                        receiving_type = value.VoucherStatus;
                        $('#infoDocType').html(value.Type);
                        $('#infoDocDocNo').html(value.DocumentNumber);
                        $('#infoDocCustomerCategory').html(value.CustomerCategory);
                        $('#infoDocCustomerName').html(value.CustomerName);
                        $("#customerIdInp").val(value.CustomerId); 

                        $('#infoDocPaymentType').html(value.PaymentType);
                        $('#infoVoucherStatus').html(value.VoucherStatusName);
                        $('#infoDocVoucherType').html(value.VoucherType);
                        $('#infoDocVoucherNumber').html(value.VoucherNumber);
                        $('#infoinvoicenumber').html(value.InvoiceNumber);

                        $('#infoDocMrcNumber').html(value.CustomerMRC);
                        $('#infoDocReceivingStore').html(value.StoreName);
                        $('#infoDocPurchaserName').html(value.source_type == "Purchase" ? value.PurchaserName : value.DeliveredBy);
                        $('#infoDocDate').html(value.TransactionDate);
                        $('#infoWitholdReceiptLbl').html(value.WitholdReceipt);
                        $('#infoWitholdDateLbl').html(value.withhold_receipt_date);

                        $('#infotinnumberlbl').html(value.TinNumber);
                        $('#infovatnumberlbl').html(value.VatNumber);
                        $('#witholdreceiptlbl').html(`Withholding Receipt: ${value.WitholdReceipt}`);
                        $('#info_receiving_prdno').html(value.productiono);
                        $('#info_receiving_reqno').html(value.requisitiono);

                        $('#info_receiving_remark').html(value.Memo);
                        $("#statusIds").val(value.Status);
                        $("#currentStatus").val(value.Status);
                        
                        if(value.source_type == "Purchase"){
                            $('#info_purchase_div').show();
                            $('#invoice_deliver_date').html(value.VoucherStatus == 1 ? "Invoice Date" : "Date");
                            $('#purchase_deliver_infolbl').html("Purchased By");
                            value.VoucherStatus == 1 ? $('.receipt-prop').show() : $('.receipt-prop').hide();
                        }
                        else if(value.source_type == "Production"){
                            $('#info_production_div').show();
                            $('#invoice_deliver_date').html("Date");
                            $('#purchase_deliver_infolbl').html("Delivered By");

                            $('.vatpropinfo').hide();
                            $('#before_total_cost').html("Total Cost");
                            $('#info_subtotal_lbl').html("Grand Total");
                        }

                        $('#infosubtotalLbl').html(value.SubTotal === 0 ? '' : numformat(parseFloat(value.SubTotal).toFixed(2)));
                        $('#infotaxLbl').html(value.Tax === 0 ? '' : numformat(parseFloat(value.Tax).toFixed(2)));
                        $('#infograndtotalLbl').html(value.GrandTotal === 0 ? '' : numformat(parseFloat(value.GrandTotal).toFixed(2)));
                        $('#infowitholdinglbl').html(value.WitholdAmount === 0 ? '' : numformat(parseFloat(value.WitholdAmount).toFixed(2)));
                        $('#infoNetPayLbl').html(value.NetPay === 0 ? '' : numformat(parseFloat(value.NetPay).toFixed(2)));

                        $("#infotaxi").val(value.Tax);
                        $("#infograndtotali").val(value.GrandTotal);
                        $("#infowitholdingi").val(value.WitholdAmount);
                        $("#infoNetPayi").val(value.NetPay);
                        $('#infocreateddate').text(value.created_at);
                        $('#infowitholdingTitle').html(`Witholding(${value.WitholdPercent}%)`);

                        value.IsSeparatelySettled == 1 ? $('.withhold_sett_lbl').show() : $('.withhold_notsett_lbl').show();    

                        withold_btn_link = withold_count > 0 && parseFloat(subtotal) >= parseFloat(withold_min_amount) && srctype_value == "Purchase" && receiving_type == 1 ? withold_link : "";

                        if(value.IsFromProcurement == 0 && value.IsHide == 1){
                            flag_btn_link += show_link;
                        }
                        if(value.IsFromProcurement == 0 && value.IsHide == 0){
                            flag_btn_link += hide_link;
                        }

                        if(value.Status == "Draft"){
                            major_btn_link += edit_link;
                            major_btn_link += withold_btn_link;
                            major_btn_link += void_link;

                            status_btn_link += change_to_pending_link;

                            print_btn_link = `<li><hr class="dropdown-divider"></li>`;
                            print_btn_link += value.source_type == "Purchase" ? print_purchase_link : print_production_link;
                            status_color = "#A8AAAE";
                        }
                        else if(value.Status == "Pending"){
                            major_btn_link += edit_link;
                            major_btn_link += withold_btn_link;
                            major_btn_link += void_link;

                            status_btn_link += back_to_draft_link;
                            status_btn_link += check_link;

                            print_btn_link = `<li><hr class="dropdown-divider"></li>`;
                            print_btn_link += value.source_type == "Purchase" ? print_purchase_link : print_production_link;
                            status_color = "#f6c23e";
                        }
                        else if(value.Status == "Verified" || value.Status == "Checked"){
                            major_btn_link += edit_link;
                            major_btn_link += withold_btn_link;
                            major_btn_link += void_link;

                            status_btn_link += approve_link;
                            status_btn_link += back_to_pending;

                            print_btn_link = `<li><hr class="dropdown-divider"></li>`;
                            print_btn_link += value.source_type == "Purchase" ? print_purchase_link : print_production_link;
                            status_color = "#7367F0";
                        }
                        else if(value.Status == "Approved" || value.Status == "Confirmed"){
                            major_btn_link += edit_link;
                            major_btn_link += withold_btn_link;
                            major_btn_link += void_link;

                            status_btn_link = "";
                            print_btn_link = `<li><hr class="dropdown-divider"></li>`;
                            print_btn_link += value.source_type == "Purchase" ? print_purchase_link : print_production_link;
                            status_color = "#1cc88a";
                        }
                        else if(value.Status == "Void" || value.Status == "Void(Draft)" || value.Status == "Void(Pending)" || value.Status == "Void(Checked)" || value.Status == "Void(Verified)" || value.Status == "Void(Confirmed)"){
                            major_btn_link += undovoid_link;

                            status_btn_link = "";

                            print_btn_link = `<li><hr class="dropdown-divider"></li>`;
                            print_btn_link += value.source_type == "Purchase" ? print_purchase_link : print_production_link;
                            status_color = "#e74a3b";
                        }
                        else{
                            status_color = "#e74a3b";
                        }
                        $(".info_modal_title_lbl").html(`<span class="form_title" style='color:${status_color};font-weight:bold;text-shadow;1px 1px 10px ${status_color};font-size:16px;'>${value.DocumentNumber},     ${value.Status}</span>`);
                        //$("#action-log-status-lbl").html(`<span class="form_title" style='color:${status_color};font-weight:bold;text-shadow;1px 1px 10px ${status_color};font-size:13px;'>${value.DocumentNumber},     ${value.Status}</span>`);

                        action_links = `
                        <li>
                            <a class="dropdown-item viewReceivingAction" onclick="viewReceivingActionFn(${recordId})" data-id="view_receiving_actionbtn${recordId}" id="view_receiving_actionbtn${recordId}" title="View user log">
                            <span><i class="fa-solid fa-eye"></i> View User Log</span>  
                            </a>
                        </li>
                        ${major_btn_link}
                        ${status_btn_link}
                        ${flag_btn_link}
                        ${print_btn_link}`;

                        $("#receiving_action_ul").empty().append(action_links);

                        var trdate = value.TransactionDate;
                        var cusId = value.CustomerId;
                        var settlementType = value.IsWitholdSettle;

                        var stotal = value.SubTotal;
                        var withold_amnt = value.WitholdAmount;
                        var withold_percent = value.WitholdPercent;
                        var customer_category = value.CustomerCategory;
                        var st = value.Status;
                        var status = value.Status;

                        if (parseFloat(withold_amnt) > 0 && parseFloat(withold_percent) > 0 && customer_category != "Foreigner-Supplier" && customer_category != "Person") 
                        {
                            $("#infowitholdingTr").show();
                            $("#infonetpayTr").show();
                        } 
                        else if (parseFloat(withold_amnt) == 0 || parseFloat(withold_percent) == 0 || customer_category ==="Foreigner-Supplier" || customer_category === "Person") {
                            $("#infowitholdingTr").hide();
                            $("#infonetpayTr").hide();
                        }

                        if (settlementType == "Settled") {
                            $('#settledLabel').show();
                        } 
                        else {
                            $('#notsettledLabelPr').show();
                        }

                    });

                    $.each(data.activitydata, function(key, value) {
                        var classes = "";
                        var reasonbody = "";
                        if(value.action == "Edited" || value.action == "Change to Pending" || value.action == "Hide-Record"){
                            classes = "warning";
                        }
                        else if(value.action == "Verified" || value.action == "Show-Record" || value.action == "Withholding Settled"){
                            classes = "primary";
                        }
                        else if(value.action == "Back to Draft" || value.action == "Undo Void" || value.action == "Back to Pending" || value.action == "Back to Verify" || value.action == "Withholding Unsettled"){
                            classes = "secondary";
                        }
                        else if(value.action == "Created" || value.action == "Approved" || value.action == "Confirmed"){
                            classes = "success";
                        }
                        else if(value.action == "Void"){
                            classes = "danger";
                        }

                        if(value.reason != null && value.reason != ""){
                            reasonbody = `</br><span class="text-muted"><b>Reason:</b> ${value.reason}</span>`;
                        }
                        else{
                            reasonbody = "";
                        }
                        lidata += `<li class="timeline-item"><span class="timeline-point timeline-point-${classes} timeline-point-indicator"></span><div class="timeline-header mb-sm-0 mb-0"><h6 class="mb-0">${value.action}</h6><span class="text-muted"><i class="fa-regular fa-user"></i> ${value.FullName}</span>${reasonbody}</br><span class="text-muted"><i class="fa-regular fa-clock"></i> ${value.time}</span></div></li>`;
                    });
                    $("#universal-action-log-canvas").empty().append(lidata);
                }
            });

            if(parseInt(vStatus) == 1){
                visibilitymode = true;
                $('.vatpropinfo').show();
                $('#before_total_cost').html("Before Tax");
                $('#info_subtotal_lbl').html("Sub Total");
            }
            else if(parseInt(vStatus) == 2){
                visibilitymode = false;
                $('.vatpropinfo').hide();
                $('#info_subtotal_lbl').html("Grand Total");
            }

            getReceivingItemFn(recordId,visibilitymode);
            $(".infoscl").collapse('show');
        }

        function viewReceivingActionFn(recordId){
            $("#action-log-title").html("User Log Information");
            $("#action-log-universal-modal").modal('show');
        }
        
        function getReceivingItemFn(recordId,visibilitymode){
            $('#docRecInfoItem').DataTable({
                destroy:true,
                processing: true,
                serverSide: true,
                paging: false,
                info:false,
                searchHighlight: true,
                "order": [[ 0, "desc" ]],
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
                    url: '/showrecDetail/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex',
                        width:'3%',
                    },
                    {
                        data: 'ItemCode',
                        name: 'ItemCode',
                        width:'13%',
                    },
                    {
                        data: 'ItemName',
                        name: 'ItemName',
                        width:'17%',
                        "render": function ( data, type, row, meta ) {
                            $('#info_tax_pricing_tbl').text(`Tax (${row.TaxTypeId}%)`);
                            if(row.RequireSerialNumber=="Not-Require" && row.RequireExpireDate=="Not-Require"){
                                return `<div>${data}</div>`
                            }
                            else{
                                return `<div><u>${data}</u><br/><table><tr><td>Batch#</td><td>Serial#</td><td>ExpiredDate</td><td>ManfacDate</td></tr><tr><td>${row.BatchNumber}</td><td>${row.SerialNumber}</td><td>${row.ExpireDate}</td><td>${row.ManufactureDate}</td></tr></table></div>`
                            }
                        } 
                    },
                    {
                        data: 'SKUNumber',
                        name: 'SKUNumber',
                        width:'13%',
                    },
                    {
                        data: 'UOM',
                        name: 'UOM',
                        width:'8%',
                    },
                    {
                        data: 'Quantity',
                        name: 'Quantity',
                        width:'8%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    },
                    {
                        data: 'UnitCost',
                        name: 'UnitCost',
                        width:'8%',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'BeforeTaxCost',
                        name: 'BeforeTaxCost',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'TaxAmount',
                        name: 'TaxAmount',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'TotalCost',
                        name: 'TotalCost',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },     
                ],
                "columnDefs": [
                    {
                        "targets": [9,10],
                        "visible": visibilitymode,
                    },
                ],
                drawCallback: function () { 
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
                    $('.infoRecDiv').show();  
                },
            });

        }

        function showReceivingFn(recordId){
            Swal.fire({
                title: confirmation_title,
                text: 'Are you sure you want to show this record? It will be visible to all users with viewing permissions.',
                icon: confirmation_icon,
                showCloseButton: true,
                showCancelButton: true,      
                allowOutsideClick: false,
                confirmButtonText: 'Show',
                cancelButtonText: 'Close',
                customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {
                if (result.value) {
                    showReceivingRecordFn(recordId);
                }
                else if (result.dismiss === Swal.DismissReason.cancel) {}
            });
        }
        
        function showReceivingRecordFn(recordId){
            var registerForm = $("#receivingInfoForm");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/showReceiving',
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
                    if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(recordId,data.vstatus);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);

                        var pTable = $('#laravel-datatable-crud-prd').dataTable();
                        pTable.fnDraw(false);
                    }
                },
            });
        }

        function hideReceivingFn(recordId){
            Swal.fire({
                title: confirmation_title,
                text: 'Are you sure you want to hide this record? It will no longer be visible to all users.',
                icon: confirmation_icon,
                showCloseButton: true,
                showCancelButton: true,      
                allowOutsideClick: false,
                confirmButtonText: 'Hide',
                cancelButtonText: 'Close',
                customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {
                if (result.value) {
                    hideReceivingRecordFn(recordId);
                }
                else if (result.dismiss === Swal.DismissReason.cancel) {}
            });
        }

        function hideReceivingRecordFn(recordId){
            var registerForm = $("#receivingInfoForm");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/hideReceiving',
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
                    if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(recordId,data.vstatus);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);

                        var pTable = $('#laravel-datatable-crud-prd').dataTable();
                        pTable.fnDraw(false);
                    }
                },
            });
        }

        function forwardReceivingFn() {
            const requestId = $('#recordIds').val();
            const currentStatus = $('#currentStatus').val();
            const transition = statusTransitions[currentStatus].forward;

            $('#forwardReqId').val(requestId);
            $('#newForwardStatusValue').val(transition.status);
            $('#forwardActionLabel').html(transition.message);
            $('#forwarkBtnTextValue').val(transition.text);
            $('#forwardActionBtn').text(transition.text);
            $('#forwardActionValue').val(transition.action);

            Swal.fire({
                title: confirmation_title,
                text: transition.message,
                icon: confirmation_icon,
                showCloseButton: true,
                showCancelButton: true,      
                allowOutsideClick: false,
                confirmButtonText: transition.text,
                cancelButtonText: 'Close',
                customClass: {
                    confirmButton: 'btn btn-info',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {
                if (result.value) {
                    receivingForwardActionFn();
                }
                else if (result.dismiss === Swal.DismissReason.cancel) {}
            });
        }

        function receivingForwardActionFn(){
            var forwardForm = $("#receivingInfoForm");
            var formData = forwardForm.serialize();
            var recordId = $('#recordIds').val();
            $.ajax({
                url: '/receivingForwardAction',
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
                    if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success) {
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(recordId,data.vstatus);
                        countReceivingStatusFn(data.fiscalyr,"pur");
                        countReceivingStatusFn(data.fiscalyr,"prd");

                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);

                        var pTable = $('#laravel-datatable-crud-prd').dataTable();
                        pTable.fnDraw(false);
                    }
                }
            });
        }

        $(document).on('click', '.receivingbackward', function(){
            const requestId = $('#recordIds').val();
            const currentStatus = $('#currentStatus').val();

            const transition = $(this).attr('id') == "salrejectbtn" ? statusTransitions[currentStatus].reject : statusTransitions[currentStatus].backward;

            $('#backwardReqId').val(requestId);
            $('#newBackwardStatusValue').val(transition.status);
            $('#backwardActionLabel').html(transition.message);
            $('#backwardBtnTextValue').val(transition.text);
            $('#backwardActionBtn').text(transition.text);
            $('#backwardActionBtn').prop("disabled",false);
            $('#backwardActionValue').val(transition.action);
            $('#CommentOrReason').val("");
            $('#commentres-error').html("");
            $('#backwardActionModal').modal('show');
        });

        $("#backwardActionBtn").click(function() {
            var registerForm = $("#backwardActionForm");
            var formData = registerForm.serialize();
            var btntxt = $('#backwardBtnTextValue').val();
            var recordId = $('#backwardReqId').val();
            $.ajax({
                url: '/receivingBackwardAction',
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

                    $('#backwardActionBtn').text('Changing...');
                    $('#backwardActionBtn').prop("disabled", true);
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
                    $('#backwardActionBtn').text(btntxt);
                    $('#backwardActionBtn').prop("disabled", false);
                },
                success: function(data) {
                    if (data.errors) {
                        if (data.errors.CommentOrReason) {
                            var text = data.errors.CommentOrReason[0];
                            text = text.replace("comment or ", "");       
                            $('#commentres-error').html(text);
                        }
                        $('#backwardActionBtn').text(btntxt);
                        $('#backwardActionBtn').prop("disabled",false);
                        toastrMessage('error',"Please check your input","Error");
                    }
                    else if (data.dberrors) {
                        $('#backwardActionBtn').text(btntxt);
                        $('#backwardActionBtn').prop("disabled",false);
                        $('#backwardActionModal').modal('hide');
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if(data.success){
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(recordId,data.vstatus);
                        countReceivingStatusFn(data.fiscalyr,"pur");
                        countReceivingStatusFn(data.fiscalyr,"prd");

                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);

                        var pTable = $('#laravel-datatable-crud-prd').dataTable();
                        pTable.fnDraw(false);
                        $('#backwardActionModal').modal('hide');
                    }
                }
            });
        });

        function receivingReasonFn() {
            $('#commentres-error').html("");
        }

        //Start Void Modal With Value 
        function voidReceivingFn(recordId){
            $('.Reason').val("");
            var fiscal_year_current = null;
            var fiscal_year_store = null;
            var fiscal_year_record = null;
            var status = "";
            $.ajax({
                type: "get",
                url: "{{url('showRecDataRec')}}"+'/'+recordId,
                dataType: "json",
                success: function (data) {
                    fiscal_year_current = data.fyear;
                    fiscal_year_store = data.fyearstr;
                    $.each(data.holdHeader, function(key, value) {
                        status = value.Status;
                        fiscal_year_record = value.fiscalyear;
                    });

                    if (status == "Void") {
                        toastrMessage('error',"This record cannot be voided again because its current status is Void","Error");
                        $("#voidreasonmodal").modal('hide');
                    }
                    else if(parseInt(fiscal_year_record) != parseInt(fiscal_year_store)){
                        toastrMessage('error',"You can not void a closed fiscal year transaction","Error");
                        $("#voidreasonmodal").modal('hide');
                    }
                    else{
                        $("#voidid").val(recordId);
                        $('#vstatus').val(status);
                        $('#voidbtn').prop("disabled", false);
                        $('#voidbtn').text("Void");
                        $("#voidreasonmodal").modal('show');
                    }
                }
            });
        }
        //End Void Modal With Value 

        //Start void
        $('#voidbtn').click(function(){    
            var registerForm = $("#voidreasonform");
            var formData = registerForm.serialize();
            var recordId = $('#voidid').val();
            var fiscalyearcurr = "";

            var fiscal_year_current = null;
            var fiscal_year_store = null;
            var fiscal_year_record = null;
            var status = "";

            $.ajax({
                type: "get",
                url: "{{url('showRecDataRec')}}"+'/'+recordId,
                dataType: "json",
                success: function (data) {
                    fiscal_year_current = data.fyear;
                    fiscal_year_store = data.fyearstr;
                    $.each(data.holdHeader, function(key, value) {
                        status = value.Status;
                        fiscal_year_record = value.fiscalyear;
                    });

                    if (status == "Void") {
                        toastrMessage('error',"This item cannot be voided again because its current status is void","Error");
                        $("#voidreasonmodal").modal('hide');
                    }
                    else if(parseInt(fiscal_year_record) != parseInt(fiscal_year_store)){
                        toastrMessage('error',"You cant void a closed fiscal year transaction","Error");
                        $("#voidreasonmodal").modal('hide');
                    }
                    else if(status == "Confirmed"){
                        $.ajax({
                            url: '/voidReceiving',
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
                                $('#voidbtn').text('Voiding...');
                                $('#voidbtn').prop("disabled", true);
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
                                if (data.valerror) {
                                    var singleVal = '';
                                    var singleValTemp = '';
                                    var item_name = '';
                                    var count = data.countedval;
                                    $.each(data.countItems, function(key, value) {
                                        item_name += `${++key}) ${singleVal}</br>`;
                                    });
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('error',`You cannot void <b>${count}</b> item(s) because item(s) have transaction ${item_name}`,"Error");
                                    $("#voidreasonmodal").modal('hide');
                                }
                                else if (data.errors) {
                                    if (data.errors.Reason) {
                                        $('#void-error').html(data.errors.Reason[0]);
                                    }
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('error',"Check your inputs","Error");
                                }
                                else if (data.dberrors) {
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    $("#voidreasonmodal").modal('hide');
                                    toastrMessage('error',"Please contact administrator","Error");
                                }
                                else if (data.success) {
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('success',"Successful","Success");
                                    createReceivingInfoFn(data.receivingId,vType);
                                    countReceivingStatusFn(data.fiscalyr,"pur");
                                    countReceivingStatusFn(data.fiscalyr,"prd");

                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);

                                    var pTable = $('#laravel-datatable-crud-prd').dataTable();
                                    pTable.fnDraw(false);
                                    $("#voidreasonmodal").modal('hide');
                                }
                            },
                        });
                    }
                    else{
                        $.ajax({
                            url: '/voidRec',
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
                                $('#voidbtn').text('Voiding...');
                                $('#voidbtn').prop("disabled", true);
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
                                    if (data.errors.Reason) {
                                        $('#void-error').html(data.errors.Reason[0]);
                                    }
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('error',"Check your inputs","Error");
                                }
                                else if (data.dberrors) {
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    $("#voidreasonmodal").modal('hide');
                                    toastrMessage('error',"Please contact administrator","Error");
                                }
                                else if (data.success) {
                                    $('#voidbtn').text('Void');
                                    toastrMessage('success',"Successful","Success");
                                    createReceivingInfoFn(recordId,data.vstatus);
                                    countReceivingStatusFn(data.fiscalyr,"pur");
                                    countReceivingStatusFn(data.fiscalyr,"prd");

                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);

                                    var pTable = $('#laravel-datatable-crud-prd').dataTable();
                                    pTable.fnDraw(false);
                                    $("#voidreasonmodal").modal('hide');
                                }
                            },
                        });
                    }
                }
            });
        });
        //End void

        function undoReceivingFn(recordId){
            var fiscalyearcurr = null;
            var fyearstrs = null;
            var fyear_rec = null;
            var status = "";
            $.ajax({
                type: "get",
                url: "{{url('showRecDataRec')}}"+'/'+recordId,
                dataType: "json",
                success: function (data) {
                    fiscal_year_curr = data.fyear;
                    fyearstrs = data.fyearstr;

                    $.each(data.holdHeader, function(key, value) {
                        status = value.Status;
                        fyear_rec = value.fiscalyear
                    });

                    if (status != "Void") {
                        toastrMessage('error',"Record status should be void","Error");
                    }
                    else if(parseInt(fyear_rec) != parseInt(fyearstrs)){
                        toastrMessage('error',"You can not undo void on a closed fiscal year transaction","Error");
                    }
                    else{
                        Swal.fire({
                            title: confirmation_title,
                            text: undo_void_confirmation,
                            icon: confirmation_icon,
                            showCloseButton: true,
                            showCancelButton: true,      
                            allowOutsideClick: false,
                            confirmButtonText: 'Undo Void',
                            cancelButtonText: 'Close',
                            customClass: {
                                confirmButton: 'btn btn-info',
                                cancelButton: 'btn btn-danger'
                            }
                        }).then(function (result) {
                            if (result.value) {
                                undoVoidReceivingFn(recordId);
                            }
                            else if (result.dismiss === Swal.DismissReason.cancel) {}
                        });
                    }
                }
            });
        }

        //Start undo void
        function undoVoidReceivingFn(recordId){
            var registerForm = $("#receivingInfoForm");
            var formData = registerForm.serialize();
            var status = "";
            var old_status = "";
            $.ajax({
                type: "get",
                url: "{{url('showRecDataRec')}}"+'/'+recordId,
                dataType: "json",
                success: function (data) {
                    $.each(data.holdHeader, function(key, value) {
                        status = value.Status;
                        old_status = value.Status;
                    });

                    if (status == "Void" && old_status == "Confirmed") {
                        $.ajax({
                            url: '/undoVoid',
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
                                if(data.undoerror) {
                                    toastrMessage('error',"This doc/fs number is taken by another transaction","Error");
                                }
                                else if (data.dberrors) {
                                    toastrMessage('error',"Please contact administrator","Error");
                                }
                                else if (data.success) {
                                    toastrMessage('success',"Successful","Success");
                                    createReceivingInfoFn(recordId,data.vstatus);
                                    countReceivingStatusFn(data.fiscalyr,"pur");
                                    countReceivingStatusFn(data.fiscalyr,"prd");

                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);

                                    var pTable = $('#laravel-datatable-crud-prd').dataTable();
                                    pTable.fnDraw(false);
                                }
                            },
                        });
                    }
                    else if (status == "Void" && old_status != "Confirmed") {
                        $.ajax({
                            url: '/undoVd',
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
                                if(data.undoerror){
                                    toastrMessage('error',"This doc/fs number is taken by another transaction","Error");
                                }
                                else if (data.dberrors) {
                                    toastrMessage('error',"Please contact administrator","Error");
                                }
                                else if (data.success){
                                    toastrMessage('success',"Successful","Success");
                                    createReceivingInfoFn(recordId,data.vstatus);
                                    countReceivingStatusFn(data.fiscalyr,"pur");
                                    countReceivingStatusFn(data.fiscalyr,"prd");

                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);

                                    var pTable = $('#laravel-datatable-crud-prd').dataTable();
                                    pTable.fnDraw(false);
                                }
                            },
                        });
                    }
                    else if (status != "Void") {
                        toastrMessage('error',"Receiving should be void","Error");
                    }
                }
            });
        }
        //End undo void

        function witholdReceivingFn(recordId){
            $('#currRecId').val(recordId);
            flatpickr('#ReceiptDate', { dateFormat: 'Y-m-d',clickOpens:true,maxDate:currentdate});
            var withold_percent = $('#infoWitholdPercent').val();
            $('#settWitholdPercent').val(withold_percent);
            const tbl_id = 'receiving_item_tbl';
            const cloned_dt = $('#docRecInfoItem').clone(true, true);
            const cloned_pt = $('#receiving_pricing_tbl').clone(true, true);
            cloned_dt.attr('id', tbl_id);
            $('#current_record_canvas').empty().append(cloned_dt);
            $('#current_rec_pricing_canvas').empty().append(cloned_pt);

            $('#'+tbl_id).DataTable({
                destroy:true,
                processing: true,
                serverSide: false,
                paging: false,
                info:false,
                searchHighlight: true,
                "order": [[ 1, "asc" ]],
                language: { 
                    search: '', 
                    searchPlaceholder: "Search here"
                },
                autoWidth: false,
                deferRender: true,
                dom: "<'row'<'col-sm-4 col-md-4 col-6'f><'col-sm-3 col-md-2 col-6'><'col-sm-3 col-md-2 col-6'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
            });

            var cus_id = $('#customerIdInp').val();
            var trn_date = $('#infoDocDate').text();

            getWitholdDataFn(cus_id,trn_date);

            $('#witholdManageModal').modal('show');
        }

        function getWitholdDataFn(cus_id,trn_date){
            var withold_percent = $('#settWitholdPercent').val();
            $('#withholding_dt_div').hide();
            with_table = $('#witholdingTables').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                searchHighlight: true,
                "order": [
                    [0, "desc"]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                autoWidth: false,
                deferRender: true,
                dom: "<'row'<'col-sm-4 col-md-4 col-6'f><'col-sm-3 col-md-2 col-6'><'col-sm-3 col-md-2 col-6'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-4 col-md-4 col-4'l><'col-sm-4 col-md-4 col-4 d-flex justify-content-center'i><'col-sm-4 col-md-4 col-4 d-flex justify-content-end'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/showwitholdDt/' + cus_id + '/' + trn_date,
                    type: 'DELETE',
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data: 'Type',
                        name: 'Type',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex',
                        width:'5%'
                    },
                    {
                        data: 'DocumentNumber',
                        name: 'DocumentNumber',
                        width:'21%'
                    },
                    {
                        data: 'VoucherNumber',
                        name: 'VoucherNumber',
                        width:'15%'
                    },
                    {
                        data: 'WitholdReceipt',
                        name: 'WitholdReceipt',
                        width:'20%'
                    },
                    {
                        data: 'withhold_receipt_date',
                        name: 'withhold_receipt_date',
                        width:'20%'
                    },
                    {
                        data: 'SubTotal',
                        name: 'SubTotal',
                        render: $.fn.dataTable.render.number(',','.',2,''),
                        width:'15%'
                    },
                    {
                        data: 'IsSeparatelySettled',
                        name: 'IsSeparatelySettled',
                        'visible': false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        "render": function ( data, type, row, meta ) {
                           return `<div class="text-center custom-control custom-control-primary custom-checkbox" style="padding: 0px 2px 0px 2px !important;">
                                        <input type="checkbox" class="custom-control-input settleSeparateCbx" data-id="settle_grv${row.id}" id="settle_grv${row.id}" value="${row.id}" name="settleSeparateCbx[]"/>
                                        <label class="custom-control-label" for="settle_grv${row.id}" style="font-size:0px"></label>                                  
                                    </div>`;
                        },
                        orderable: false,
                        searchable: false,
                        width:'4%'
                    },
                ],
                
                "fnRowCallback": function(nRow, aData, iDisplayIndex,iDisplayIndexFull) {
                    if (aData.IsSeparatelySettled == 1) {
                        for (var i = 0;i <= 5;i++){
                            $(nRow).find('td:eq('+i+')').css({"color": "#1cc88a"});
                        }
                    }
                },
                "footerCallback": function ( row, data, start, end, display ) {
                    var api = this.api(),data;
                    // Remove the formatting to get integer data for summation
                    var intVal = function ( i ) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '')*1 :
                            typeof i === 'number' ?
                                i : 0;
                    };

                    var total = api
                    .column(7)
                    .data()
                    .reduce( function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0 );

                    $('#witholdSubtotalLbl').html(parseFloat(total) === 0 ? '' : numformat(parseFloat(total).toFixed(2)));
                    withold_percent = withold_percent == null ? 0 : withold_percent;
                    var withold_amnt = parseFloat(total) * (withold_percent / 100);
                    $('#witholdAmountLbl').html(parseFloat(withold_amnt) === 0 ? '' : numformat(parseFloat(withold_amnt).toFixed(2)));
                    $('#witholdAmountLblTitle').html(`Withold (${withold_percent}%)`);

                    let settCount = 0;
                    let total_count = api.rows().count();
                    api.rows().every(function() {
                        const rowData = this.data();
                        if (rowData.IsSeparatelySettled == 1) {
                            settCount++;
                        }
                    });

                    $('.withold_status_class').hide();
                    if(settCount == 0){
                        $('#notsettledLabel').show();
                    }
                    else if(settCount == total_count){
                        $('#settledLabel').show();
                    }
                    else{
                        $('#partialsettledLabel').show();
                    }
                },
                drawCallback: function(settings) {
                    $("#withholding_dt_div").show();
                },
            });

            resetWitholdReceiptFormFn();
            selectAllCheckbox.prop('checked', false);
            selectAllCheckbox.prop('indeterminate', false);
        }

        function updateSelectAllState() {
            const totalRows = with_table.rows({ search: 'applied' }).count();
            const checkedRows = with_table.$('input.settleSeparateCbx:checked', { search: 'applied' }).length;
            
            if (checkedRows === 0) {
                // No rows selected
                selectAllCheckbox.prop('checked', false);
                selectAllCheckbox.prop('indeterminate', false);
            } else if (checkedRows === totalRows) {
                // All rows selected
                selectAllCheckbox.prop('checked', true);
                selectAllCheckbox.prop('indeterminate', false);
            } else {
                // Some rows selected (indeterminate state)
                selectAllCheckbox.prop('checked', false);
                selectAllCheckbox.prop('indeterminate', true);
            }

            getSelectedColumnSum(with_table, 7, checkboxClass = 'settleSeparateCbx');
        }

        $('#settle_all_grv').on('click', function() {
            const isChecked = $(this).prop('checked');
            const checkboxes = with_table.$('input.settleSeparateCbx', { search: 'applied' });
            
            // Check/uncheck all visible checkboxes
            checkboxes.each(function() {
                $(this).prop('checked', isChecked);
            });
            
            // Update DataTable's selection state
            if (isChecked) {
                with_table.rows({ search: 'applied' }).select();
            } else {
                with_table.rows({ search: 'applied' }).deselect();
            }
            
            // Remove indeterminate state
            selectAllCheckbox.prop('indeterminate', false);

            getSelectedColumnSum(with_table, 7, checkboxClass = 'settleSeparateCbx');
        });

        $(document).on("change", ".settleSeparateCbx", function () {
            const row = with_table.row($(this).closest('tr'));
            
            if ($(this).prop('checked')) {
                row.select();
            } else {
                row.deselect();
            }
            
            updateSelectAllState();
        });

        function getSelectedColumnSum(table, columnIndex, checkboxClass = 'settleSeparateCbx') {
            let sum = 0;
            let total = 0;
            var withold_min_amount = $('#witholdMinAmounti').val();
            // Get all checked checkboxes in the table
            $(table.table().node()).find('.' + checkboxClass + ':checked').each(function() {
                const row = table.row($(this).closest('tr'));
                const rowData = row.data();
                
                if (rowData) {
                    // Get cell data from the DataTable API
                    const cellData = table.cell(row.index(), columnIndex).data();
                    
                    // Parse numeric value (remove non-numeric characters)
                    const numericValue = parseFloat(
                        String(cellData).replace(/[^0-9.-]+/g, '')
                    ) || 0;
                    
                    sum += numericValue;
                }
            });

            if(parseFloat(sum) >= parseFloat(withold_min_amount)){
                $('#receipt_div').show();
            }
            else{
                resetWitholdReceiptFormFn();
            }
        }

        function getUnselectedColumnSum(table, columnIndex, checkboxClass = 'settleSeparateCbx') {
            let total_checked = 0;
            let total_unchecked = 0;
            let total = 0;
            var withold_min_amount = $('#witholdMinAmounti').val();
            // Get all checked checkboxes in the table

            $(table.table().node()).find('.' + checkboxClass + ':checked').each(function() {
                const row = table.row($(this).closest('tr'));
                const rowData = row.data();
                
                if (rowData) {
                    // Get cell data from the DataTable API
                    const cellData = table.cell(row.index(), columnIndex).data();
                    
                    // Parse numeric value (remove non-numeric characters)
                    const numericValue = parseFloat(
                        String(cellData).replace(/[^0-9.-]+/g, '')
                    ) || 0;
                    
                    total_checked += numericValue;
                }
            });

            $(table.table().node()).find('.' + checkboxClass + ':not(:checked)').each(function() {
                const row = table.row($(this).closest('tr'));
                const rowData = row.data();
                
                if (rowData) {
                    // Get cell data from the DataTable API
                    const cellData = table.cell(row.index(), columnIndex).data();
                    
                    // Parse numeric value (remove non-numeric characters)
                    const numericValue = parseFloat(
                        String(cellData).replace(/[^0-9.-]+/g, '')
                    ) || 0;
                    
                    total_unchecked += numericValue;
                }
            });

            return parseFloat(total_unchecked) >= parseFloat(withold_min_amount) || parseFloat(total_unchecked) == 0 ? true : false;
        }

        function getUnselectedColumnCount(table, columnIndex, checkboxClass = 'settleSeparateCbx') {
            let count = 0;
            let total = 0;
            // Get all checked checkboxes in the table
            $(table.table().node()).find('.' + checkboxClass + ':checked').each(function() {
                const row = table.row($(this).closest('tr'));
                const rowData = row.data();
                
                if (rowData) {
                    // Get cell data from the DataTable API
                    const cellData = table.cell(row.index(), columnIndex).data();
                    
                    // Parse numeric value (remove non-numeric characters)
                    const numericValue = parseFloat(
                        String(cellData).replace(/[^0-9.-]+/g, '')
                    ) || 0;
                    
                    count += numericValue;
                }
            });

            return count;
        }

        $('#unSettlewitholdbtn').click(function(){   
            var is_valid_to_unsettle = getUnselectedColumnSum(with_table, 7, checkboxClass = 'settleSeparateCbx');
            var unsettle_count = getUnselectedColumnCount(with_table, 8, checkboxClass = 'settleSeparateCbx');
            var count = $('.settleSeparateCbx:checked').length;

            if(!is_valid_to_unsettle){
                toastrMessage('error',"You can not unsettle records, because the remaining amount would be less than the required minimum for withholding.","Error");
            }
            else if(unsettle_count != count){
                toastrMessage('error',"You can not unsettle these records because some of the selected records have not yet been settled.","Error");
            }
            else if(count == 0){
                toastrMessage('error',"Please select one or more records to unsettle.","Error");
            }
            else{
                Swal.fire({
                    title: confirmation_title,
                    text: 'Are you sure you want to unsettle the selected records?',
                    icon: confirmation_icon,
                    showCloseButton: true,
                    showCancelButton: true,      
                    allowOutsideClick: false,
                    confirmButtonText: 'Unsettle',
                    cancelButtonText: 'Close',
                    customClass: {
                        confirmButton: 'btn btn-info',
                        cancelButton: 'btn btn-danger'
                    }
                }).then(function (result) {
                    if (result.value) {
                        unSettleWitholdRecFn();
                    }
                    else if (result.dismiss === Swal.DismissReason.cancel) {}
                });
            }
        });

        function unSettleWitholdRecFn(){
            var registerForm = $('#ManageWitholdForm');
            var formData = registerForm.serialize();
            
            $.ajax({
                url: '/unsettleWithold',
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
                    if (data.dberrors) {
                        toastrMessage('error',"Please contact administrator","Error");
                    }
                    else if (data.success){
                        toastrMessage('success',"Successful","Success");
                        createReceivingInfoFn(data.recId,data.vStatus);
                        getWitholdDataFn(data.cus_id,data.trn_date);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                }
            });
        }

        function resetWitholdReceiptFormFn(){
            $('#receipt_div').hide();
            $('.mainforminp').val("");
            $('.errordatalabel').html("");
            $('#settlewitholdbtn').text('Settle');
            $('#settlewitholdbtn').prop("disabled", false);
        }

        //hide receiving btn starts
        $('#removeReceiptBtn').click(function(){    
            $('#removeReceiptBtn').prop("disabled", true);
            var recordId = $('#unsettledid').val();
            var registerForm = $("#showunsettledform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/unsettleWithold',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#removeReceiptBtn').text('Removing...');
                    $('#removeReceiptBtn').prop("disabled", true);
                },
                success: function(data) {
                    if (data.success) {
                        $('#removeReceiptBtn').text('Remove');
                        $('#removeReceiptBtn').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $("#showUnsettledModal").modal('hide');
                        var oTable = $('#witholdingTables').dataTable();
                        oTable.fnDraw(false);
                        ids = [];
                        $('#selectedids').val(ids);
                        var len = data.recData.length;
                        for (var i = 0; i <= len; i++) {
                            var settleType = data.recData[i].IsWitholdSettle;
                            $('#infoWitholdReceiptLbl').html(data.recData[i].WitholdReceipt);
                            $('#infoWitholdSettleBy').html(data.recData[i].WitholdSettledBy);
                            $('#infoWitholdSettleDate').html(data.recData[i].WitholdSettleDate);
                            if (settleType === "Settled") {
                                $('#settledLabelPr').show();
                                $('#notsettledLabelPr').hide();
                            } else if (settleType === "Not-Settled") {
                                $('#settledLabelPr').hide();
                                $('#notsettledLabelPr').show();
                            }
                            var total = data.TotalCount;
                            var settled = data.Settled;
                            var notsettled = data.NotSettled;

                            if (parseFloat(total) == parseFloat(settled) && parseFloat(notsettled) == 0) {
                                $('#settledLabel').show();
                                $('#notsettledLabel').hide();
                            } else if (parseFloat(total) == parseFloat(notsettled) && parseFloat(
                                    settled) == 0) {
                                $('#settledLabel').hide();
                                $('#notsettledLabel').show();
                                $('#notsettledLabel').text('Not-Settled');
                            } else if (parseFloat(settled) >= 1 && parseFloat(notsettled) >= 1) {
                                $('#settledLabel').hide();
                                $('#notsettledLabel').show();
                                $('#notsettledLabel').text('Partially-Settled');
                            }
                        }
                    }
                },
            });
        });
        //Hide receiving btn ends

        //Start Print Attachment
        $('body').on('click', '.printGrnLink', function() {
            var id = $(this).data('id');
            var link = $(this).data('link');
            window.open(link, 'GRV', 'width=1200,height=800,scrollbars=yes');
        });
        //End Print Attachment

        function supplierVal() {
            $('#supplier-error').html("");
            CalculateGrandTotal();
        }

        function paymentTypeVal() {
            $('#paymentType-error').html("");
        }

        function voucherTypeVal() {
            $('#voucherType-error').html("");
        }

        function voucherStatusFn() {
            var voucherst = $('#VoucherStatus').val() || 0;
            var source_type = $('#source_type').val();
            if((parseInt(voucherst) == 0 || parseInt(voucherst) == 1) && source_type == "Purchase"){
               $('.invprop').show(); 
               $('.vatproperty').show();
               $('.with_rec').show();
               $('#invdatelbl').html("Invoice Date");
               $('#beforeAfterTax').html("Before Tax");
               $('#subGrandTotalLbl').html("Sub Total");
               $('#invoice_deliver_lbl').html("Invoice Date<b style='color: red; font-size:16px;'>*</b>");
            }
            if(parseInt(voucherst) == 2 || source_type == "Production"){
                $('.invprop').hide();
                $('.vatproperty').hide();
                $('.with_rec').hide();
                $('#invdatelbl').html("Purchase Date");
                $('#beforeAfterTax').html("Total Cost");
                $('#subGrandTotalLbl').html("Grand Total");
                $('#invoice_deliver_lbl').html("Date<b style='color: red; font-size:16px;'>*</b>");
            }
            $('.errlblclass').html("");
            $('#voucherstatus-error').html("");
            calculateVat(voucherst);
        }

        function voucherNumberval() {
            $('#voucherNumber-error').html("");
        }

        function invoiceNumberval() {
            $('#invoiceNumber-error').html("");
        }

        function mrcNumberVal() {
            $('#mrcNumber-error').html("");
        }

        function dateVal() {
            $('#date-error').html("");
        }

        function storeVal() {
            $('#store-error').html("");
        }

        function purchaserVal() {
            $('#purchaser-error').html("");
        }

        function validateQuantityVal() {
            $('#addHoldQuantity-error').html("");
        }

        function validateUnitcostVal() {
            $('#addHoldunitCost-error').html("");
        }

        function voidReason() {
            $('#void-error').html("");
        }

        function ReceiptNumberVal() {
            $('#receipt-error').html("");
        }

        function ReceiptDateFn() {
            $('#receipt-date-error').html("");
        }

        function ReceiptNumberVals() {
            $('#receipts-error').html("");
        }

        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }

        function updateTextView(_obj) {
            var num = getNumber(_obj.val());
            if (num == 0) {
                _obj.val('');
            } else {
                _obj.val(num.toLocaleString());
            }
        }

        function getNumber(_str) {
            var arr = _str.split('');
            var out = new Array();
            for (var cnt = 0; cnt < arr.length; cnt++) {
                if (isNaN(arr[cnt]) == false) {
                    out.push(arr[cnt]);
                }
            }
            return Number(out.join(''));
        }

        $('#brand').on('change', function (){
            var sid = $('#brand').val();
            $('#modelNumber').find('option').not(':first').remove();
            var registerForm = $("#serialNumberRegForm");
            var formData = registerForm.serialize();
            $.ajax({
                url:'showModelsRec/'+sid,
                type:'DELETE',
                data:formData,
                success:function(data)
                {
                    if(data.model)
                    {
                        var len=data['model'].length;
                        for(var i=0;i<=len;i++)
                        {
                            var name=data['model'][i].Name;
                            var option = "<option value='"+name+"'>"+name+"</option>";
                            $("#modelNumber").append(option);
                            $('#modelNumber').selectpicker('refresh');
                        }
                    }
                },
            });
        });

    $('#saveSerialNum').click(function()
    {
        var registerForm = $('#serialNumberRegForm');
        var formData = registerForm.serialize();
        $.ajax({
           url:'/addSerialnumbersRec',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#saveSerialNum').text('Adding...');
            $('#saveSerialNum').prop( "disabled", true );
            },
            success:function(data) {
                if(data.errors) 
                {
                    if(data.errors.ExpireDate){
                        $('#expiredate-error').html( data.errors.ExpireDate[0] );
                    }
                    if(data.errors.SerialNumber){
                        $('#serialnum-error').html( data.errors.SerialNumber[0] );
                    }
                    if(data.errors.brand){
                        $('#brand-error').html( data.errors.brand[0] );
                    }
                    if(data.errors.modelNumber){
                        $('#model-error').html( data.errors.modelNumber[0] );
                    }
                    if(data.errors.ManufactureDate){
                        $('#manfdate-error').html( data.errors.ManufactureDate[0] );
                    }
                    if(data.errors.BatchNumber){
                        $('#batchnum-error').html( data.errors.BatchNumber[0] );
                    }
                    if(data.errors.Quantity){
                        $('#quantitybatch-error').html( data.errors.Quantity[0] );
                    }
                    $('#saveSerialNum').text('Add');
                    $('#saveSerialNum').prop( "disabled", false );
                    toastrMessage('error',"Check your inputs","Error");
                }
                if(data.valerror)
                {
                    $('#saveSerialNum').text('Add');
                    $('#saveSerialNum').prop("disabled",false);
                    toastrMessage('error',"Inserted for all quantity","Error");
                }
                if(data.qnterror)
                {
                    $('#saveSerialNum').text('Add');
                    $('#saveSerialNum').prop( "disabled", false );
                    toastrMessage('error',"The remaining quantity is not the same with inserted quantity","Error");
                }
                if(data.success) 
                {    
                    $('#saveSerialNum').text('Add');
                    $('#saveSerialNum').prop("disabled", false);
                    toastrMessage('success',"Successful","Success");
                    $('#insertedQuantityLbl').text(data.Totalcount);
                    var inserted=data.Totalcount;
                    var dval=$('#dynamicrownum').val();
                    var totalcnt=$('#totalQuantityLbl').text();
                    var netQ=parseFloat(totalcnt)-parseFloat(inserted);
                    $('#remainingQuantityLbl').text(netQ);
                    $('#insertedqty'+dval).val(inserted);
                    $('#SerialNumber').val("");
                    $('#tableid').val("");
                    var iTable = $('#laravel-datatable-crud-sn').dataTable(); 
                    iTable.fnDraw(false);
                    var oTable = $('#doneinfodetail').dataTable(); 
                    oTable.fnDraw(false);
                    clearSn();
                    $('#modelNumber').empty();
                }
            },
        });
    });

    $('#saveSerialNumSt').click(function()
    {
        var registerForm = $('#serialNumberRegForm');
        var formData = registerForm.serialize();
        $.ajax({
           url:'/addSerialnumbersRecStatic',
            type:'POST',
            data:formData,
            beforeSend:function(){$('#saveSerialNumSt').text('Adding...');
            $('#saveSerialNumSt').prop( "disabled", true );
            },
            success:function(data) {
                if(data.errors) 
                {
                    if(data.errors.ExpireDate){
                        $('#expiredate-error').html( data.errors.ExpireDate[0] );
                    }
                    if(data.errors.SerialNumber){
                        $('#serialnum-error').html( data.errors.SerialNumber[0] );
                    }
                    if(data.errors.brand){
                        $('#brand-error').html( data.errors.brand[0] );
                    }
                    if(data.errors.modelNumber){
                        $('#model-error').html( data.errors.modelNumber[0] );
                    }
                    if(data.errors.ManufactureDate){
                        $('#manfdate-error').html( data.errors.ManufactureDate[0] );
                    }
                    if(data.errors.BatchNumber){
                        $('#batchnum-error').html( data.errors.BatchNumber[0] );
                    }
                    if(data.errors.Quantity){
                        $('#quantitybatch-error').html( data.errors.Quantity[0] );
                    }
                    $('#saveSerialNumSt').text('Add');
                    $('#saveSerialNumSt').prop( "disabled", false );
                    toastrMessage('error',"Check your inputs","Error");
                }
                if(data.valerror)
                {
                    $('#saveSerialNumSt').text('Add');
                    $('#saveSerialNumSt').prop( "disabled", false );
                    toastrMessage('error',"Inserted for all quantity","Error");
                }
                if(data.qnterror)
                {
                    $('#saveSerialNumSt').text('Add');
                    $('#saveSerialNumSt').prop( "disabled", false );
                    toastrMessage('error',"The remaining quantity is not the same with inserted quantity","Error");
                }
                if(data.success) 
                {    
                    $('#saveSerialNumSt').text('Add');
                    $('#saveSerialNumSt').prop("disabled", false );
                    toastrMessage('success',"Successful","Success");
                    $('#insertedQuantityLbl').text(data.Totalcount);
                    var inserted=data.Totalcount;
                    var dval=$('#dynamicrownum').val();
                    var totalcnt=$('#totalQuantityLbl').text();
                    var netQ=parseFloat(totalcnt)-parseFloat(inserted);
                    $('#remainingQuantityLbl').text(netQ);
                    $('#insertedqty').val(inserted);
                    $('#SerialNumber').val("");
                    $('#tableid').val("");
                    var iTable = $('#laravel-datatable-crud-snedit').dataTable(); 
                    iTable.fnDraw(false);
                    var kTable = $('#laravel-datatable-crud-sn').dataTable(); 
                    kTable.fnDraw(false);
                    var oTable = $('#doneinfodetail').dataTable(); 
                    oTable.fnDraw(false);
                    var jTable = $('#receivingEditTable').dataTable();
                    jTable.fnDraw(false);
                    clearSnSt();
                    $('#modelNumber').empty();
                }
            },
        });
    });

    function serialNumberVal() 
    {
        $( '#serialnum-error' ).html("");
    }
    function batchNumberVal() 
    {
        $( '#batchnum-error' ).html("");
    }
    function expireDateVal() 
    {
        $( '#expiredate-error' ).html("");
    }
    function modelNumberVal() 
    {
        $( '#model-error' ).html("");
    }
    function brandVal() 
    {
        $( '#brand-error' ).html("");
    }
    function mfgDateVal() 
    {
        $('#manfdate-error').html("");
    }

    function batchQuantityVal() 
    {
        var remainingqnt=$('#remainingQuantityLbl').text();
        var quantityvals=$('#Quantity').val();
        if(parseFloat(quantityvals)==0){
            $('#Quantity').val("");
        }
        if(parseFloat(remainingqnt)<parseFloat(quantityvals)){
            $('#Quantity').val("");
            toastrMessage('error',"Inserted quantity is greater than remaining quantity","Error");
        }
        $('#quantitybatch-error').html("");
    }

    function closeSn()
    {
        $('#brand').val(null).trigger('change');
        $('#modelNumber').empty();
        $("#serialNumberRegForm")[0].reset();
        $('#ManufactureDate').val("");
        $('#tableid').val("");
        $('#ExpireDate').val("");
        $('#BatchNumber').val("");
        $('#brand-error').html("");
        $('#model-error').html("");
        $('#expiredate-error').html("");
        $('#serialnum-error').html("");
        $('#manfdate-error').html("");
        $('#batchnum-error' ).html("");
        $('#saveSerialNum').text("Add");
        $('#saveSerialNum').prop( "disabled", false );
        $('#closeSerialNum').hide();
    }

    function closeSnSt()
    {
        $('#brand').val(null).trigger('change');
        $('#modelNumber').empty();
        $("#serialNumberRegForm")[0].reset();
        $('#ManufactureDate').val("");
        $('#tableid').val("");
        $('#ExpireDate').val("");
        $('#BatchNumber').val("");
        $('#brand-error').html("");
        $('#model-error').html("");
        $('#expiredate-error').html("");
        $('#serialnum-error').html("");
        $('#manfdate-error').html("");
        $('#batchnum-error' ).html("");
        $('#saveSerialNumSt').text("Add");
        $('#saveSerialNumSt').prop( "disabled", false );
        $('#closeSerialNumSt').hide();
    }

    function clearSn()
    {
        $('#brand').val(null).trigger('change');
        $('#brand').selectpicker('refresh');
        $('#modelNumber').empty();
        $('#modelNumber').selectpicker('refresh');
        $('#ManufactureDate').val("");
        $('#SerialNumber').val("");
        $('#Quantity').val("1");
        $('#tableid').val("");
        $('#brand-error').html("");
        $('#model-error').html("");
        $('#expiredate-error').html("");
        $('#serialnum-error').html("");
        $('#manfdate-error').html("");
        $('#batchnum-error' ).html("");
        $('#saveSerialNum').text("Add");
        $('#saveSerialNum').prop( "disabled", false );
        $('#closeSerialNum').hide();
    }

    function clearSnSt()
    {
        $('#brand').val(null).trigger('change');
        $('#brand').selectpicker('refresh');
        $('#modelNumber').empty();
        $('#modelNumber').selectpicker('refresh');
        $('#ManufactureDate').val("");
        $('#SerialNumber').val("");
        $('#Quantity').val("1");
        $('#tableid').val("");
        $('#brand-error').html("");
        $('#model-error').html("");
        $('#expiredate-error').html("");
        $('#serialnum-error').html("");
        $('#manfdate-error').html("");
        $('#batchnum-error' ).html("");
        $('#saveSerialNumSt').text("Add");
        $('#saveSerialNumSt').prop( "disabled", false );
        $('#closeSerialNumSt').hide();
    }

    //start edit serial number modal
    function editSN(recIdVar){
        //var recIdVar = $(this).data('id');
        //var mod = $(this).data('mod');
        $('#modelNumber').empty();
       // var options = "<option selected value="+mod+">"+mod+"</option>";
        //$('#modelNumber').append(options);
        $.get("/serialnumbereditRec" +'/' + recIdVar , function (data)
        {
            $('#tableid').val(recIdVar);
            $('#brand').selectpicker('val',data.recData.brand_id).trigger('change');
            $('#ManufactureDate').val(data.recData.ManufactureDate);
            $('#ExpireDate').val(data.recData.ExpireDate);
            $('#BatchNumber').val(data.recData.BatchNumber);
            $('#SerialNumber').val(data.recData.SerialNumber);
        });
        $('#saveSerialNum').text("Update");
        $('#saveSerialNum').prop( "disabled", false );
        $('#closeSerialNum').show();
        $('#serialNumberModal').animate({scrollTop: 0},'slow');
    }
    //end edit serial number modal

    //start edit serial number modal
    function editSNSt(recIdVar){
        //var recIdVar = $(this).data('id');
        //var mod = $(this).data('mod');
        $('#modelNumber').empty();
        //var options = "<option selected value="+mod+">"+mod+"</option>";
        //$('#modelNumber').append(options);
        $.get("/serialnumbereditRecStatic" +'/' + recIdVar , function (data)
        {
            $('#tableid').val(recIdVar);
            $('#brand').selectpicker('val',data.recData.brand_id).trigger('change');
            $('#ManufactureDate').val(data.recData.ManufactureDate);
            $('#ExpireDate').val(data.recData.ExpireDate);
            $('#BatchNumber').val(data.recData.BatchNumber);
            $('#SerialNumber').val(data.recData.SerialNumber);
        });
        $('#saveSerialNumSt').text("Update");
        $('#saveSerialNumSt').prop( "disabled", false );
        $('#closeSerialNumSt').show();
        $('#serialNumberModal').animate({scrollTop: 0},'slow');
    }
    //end edit serial number moda

    $('#sernumDeleteModal').on('show.bs.modal',function(event)
    {
        var button=$(event.relatedTarget);
        var totalqnt=$('#totalQuantityLbl').text();
        $('#dynamicdelval').val($('#dynamicrownum').val());
        $('#totalBegQuantity').val(totalqnt);
        var id=button.data('id');
        var modal=$(this);
        modal.find('.modal-body #sid').val(id);
    });

    $('#sernumDeleteModalSt').on('show.bs.modal',function(event)
    {
        var button=$(event.relatedTarget);
        var totalqnt=$('#totalQuantityLbl').text();
        $('#dynamicdelval').val($('#dynamicrownum').val());
        $('#totalBegQuantity').val(totalqnt);
        var id=button.data('id');
        var modal=$(this);
        modal.find('.modal-body #stid').val(id);
    });

    //Delete Records Starts
    $('#deleteSerialNumberBtn').click(function()
    {
        var deleteForm = $("#deleteserialnumform");
        var formData = deleteForm.serialize();
        var sid=$('#sid').val();
        $.ajax(
        {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url:'/serialdeleteRec/'+sid,
            type:'DELETE',
            data:'',
            beforeSend:function(){
            $('#deleteSerialNumberBtn').text('Deleting...');},
            success:function(data)
            {
                $('#deleteSerialNumberBtn').text('Delete');
                toastrMessage('success',"Removed","Success");
                $('#sernumDeleteModal').modal('hide');
                $('#insertedQuantityLbl').text(data.Totalcount);
                var dval=$('#dynamicdelval').val();
                var inserted=data.Totalcount;
                var totalcnt=$('#totalBegQuantity').val();
                var netQ=parseFloat(totalcnt)-parseFloat(inserted);
                $('#remainingQuantityLbl').text(netQ);
                $('#insertedqty'+dval).val(inserted);
                var oTable = $('#doneinfodetail').dataTable(); 
                oTable.fnDraw(false);
                var iTable = $('#laravel-datatable-crud-sn').dataTable(); 
                iTable.fnDraw(false);
            }
        });
    });
    //Delete Records Ends

    //Delete Records Starts
    $('#deleteSerialNumberBtnSt').click(function()
    {
        var deleteForm = $("#deleteserialnumformst");
        var formData = deleteForm.serialize();
        var sid=$('#stid').val();
        $.ajax(
        {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url:'/serialdeleteRecStatic/'+sid,
            type:'DELETE',
            data:'',
            beforeSend:function(){
            $('#deleteSerialNumberBtnSt').text('Deleting...');},
            success:function(data)
            {
                $('#deleteSerialNumberBtnSt').text('Delete');
                toastrMessage('success',"Removed","Success");
                $('#sernumDeleteModalSt').modal('hide');
                $('#insertedQuantityLbl').text(data.Totalcount);
                var dval=$('#dynamicdelval').val();
                var inserted=data.Totalcount;
                var totalcnt=$('#totalBegQuantity').val();
                var netQ=parseFloat(totalcnt)-parseFloat(inserted);
                $('#remainingQuantityLbl').text(netQ);
                $('#insertedqty'+dval).val(inserted);
                var oTable = $('#doneinfodetail').dataTable(); 
                oTable.fnDraw(false);
                var iTable = $('#laravel-datatable-crud-snedit').dataTable(); 
                iTable.fnDraw(false);
                var kTable = $('#laravel-datatable-crud-sn').dataTable(); 
                kTable.fnDraw(false);
                var jTable = $('#receivingEditTable').dataTable();
                jTable.fnDraw(false);
            }
        });
    });
    //Delete Records Ends

    $(function () {
        cardSection = $('#page-block');
    });


 
        //------------Supplier add section--------------------

        function addsupplier(){
            $("#suppliermodal").modal('show');
            $('#DefaultPrice').val("Retailer");
            $('#creditLimitPeriodDiv').hide();
            $('#creditLimitDiv').hide();
            $('#CreditLimitPeriod').val("0");
            $('#CreditLimit').val("0");
            $('#dprice').val("Retailer");
            $('#creditLimitPeriodDiv').hide();
            $('#creditLimitDiv').hide();
            $('#allowedcrsales').show();
            $('#allowedcreditsales-error').html("");
            $("#name").prop("readonly", false);
            $("#TinNumber").prop("readonly", false);
            $("#MRCNumber").prop("readonly", false);
            $("#VatNumber").prop("readonly", false);
            resetsupplierform();
            $("#CustomerCategory option[value!=100]").show();
            $.get("/getCustomerCode", function(data) {
                $("#codetypeinput").val(data.ctype);
                var codetype = data.ctype;
                if (codetype == "1") {
                    $("#Code").prop("readonly", true);
                    $("#Code").val(data.cuscode);
                }
                if (codetype == "0") {
                    $("#Code").prop("readonly", false);
                    $("#Code").val("");
                }
            });
        }

        //Reset forms or modals starts
        function resetsupplierform() {
            $("#Register")[0].reset();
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
            $('#vatDiv').hide();
            $('#VatDeduct').val("");
            $('#VatDeduct-error').html("");
            $('#withDiv').hide();
            $('#WitholdDeduct').val("");
            $('#WitholdDeduct-error').html("");
            $('#defpaymentDiv').hide();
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
            $('#savenewbutton').show();
            $('#savebutton').show();
            $('#updatecustomer').hide();
            $('#myModalLabel333').html("Add Supplier");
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
            $('#allowedcrsales').hide();
            $('.creditprop').hide();
            $('#IsAllowedCreditSales').val("");
            $('#CustomerCategory').val("Supplier");
            $('#creditlimitstart-error').html("");
            $('#creditlimitend-error').html("");
            $('#creditslimit-error').html("");
            $('#creditsalesadd-error').html("");
            $('#allowedcreditsales-error').html("");
            $('#allowedcreditsales-error').html("");
            $('#supplier').val(null).trigger('change');
        }

        //dropdown events starts
        $(function() {
            $('#CustomerCategory').change(function() {
                $('#cuscategory-error').html("");
                if ($(this).val() == "Customer") {
                    $('#tinDiv').show();
                    $('#vatRegDiv').show();
                    $('#mrcDiv').show();
                    $('#vatDiv').show();
                    $('#withDiv').show();
                    $('#defpaymentDiv').show();
                    $('#mrc-error').html("");
                    $('#DefaultPrice').val("Retailer");
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#CreditLimitPeriod').val("0");
                    $('#CreditLimit').val("0");
                    $('#dprice').val("Retailer");
                    $('#allowedcrsales').show();
                } else if ($(this).val() == "Customer&Supplier") {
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
                    $('#DefaultPrice').val("Retailer");
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#CreditLimitPeriod').val("0");
                    $('#CreditLimit').val("0");
                    $('#allowedcrsales').show();
                    $('#dprice').val("Retailer");
                } else if ($(this).val() == "Supplier") {
                    $('#tinDiv').show();
                    $('#vatRegDiv').show();
                    $('#VatNumber-error').html("");
                    $('#mrcDiv').show();
                    $('#vatDiv').hide();
                    $('#VatDeduct-error').html("");
                    $('#withDiv').hide();
                    $('#WitholdDeduct-error').html("");
                    $('#defpaymentDiv').hide();
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#defaultpayment-error').html("");
                    $('#DefaultPrice').val("");
                    $('#dprice').val("");
                    $('#allowedcrsales').hide();
                    $('#IsAllowedCreditSales').val("");
                    $('.creditprop').hide();
                } else if ($(this).val() == "Person") {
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
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#DefaultPrice').val("Retailer");
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#CreditLimitPeriod').val("0");
                    $('#CreditLimit').val("0");
                    $('#dprice').val("Retailer");
                    $('#defaultpayment-error').html("");
                    $('#allowedcrsales').show();
                    $('#IsAllowedCreditSales').val("");
                } else if ($(this).val() == "Foreigner-Supplier") {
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
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#DefaultPayment').val("");
                    $('#DefaultPrice').val("");
                    $('#dprice').val("");
                    $('#defaultpayment-error').html("");
                    $('#allowedcrsales').hide();
                    $('#IsAllowedCreditSales').val("");
                    $('.creditprop').hide();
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
                    $('#creditLimitPeriodDiv').hide();
                    $('#creditLimitDiv').hide();
                    $('#DefaultPayment').val("");
                    $('#defaultpayment-error').html("");
                    $('#allowedcrsales').hide();
                    $('#IsAllowedCreditSales').val("");
                    $('.creditprop').hide();
                }
            });
        });

        $(function() {
            $('#ActiveStatus').change(function() {
                $('#status-error').html("");
                if ($(this).val() == "Inactive" || $(this).val() == "Block") {
                    $('#ReasonDiv').show();
                    $('#Reason-error').html("");
                } else {
                    $('#ReasonDiv').hide();
                    $('#Reason').val("");
                    $('#Reason-error').html("");
                }
            });
        });
        //dropdown events ends

        //Reset Validation Starts
        function cusNameCV() {
            $('#name-error').html("");
            $('#mname-error').html("");
            $('#blname-error').html("");
        }

        function cusCodeCV() {
            var codeValue;
            codeValue = document.getElementById("Code").value.toUpperCase();
            document.getElementById("Code").value = codeValue;
            $('#id-error').html("");
            $('#blid-error').html("");
        }

        function cusCatCV() {
            $('#cuscategory-error').html("");
        }

        function cusVATCV() {
            $('#VatNumber-error').html("");
            $('#blVatNumber-error').html("");
        }

        function cusVATDedCV() {
            $('#VatDeduct-error').html("");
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

        function cusDefPayCV() {
            $('#defaultpayment-error').html("");
            $('#dprice').val($('#DefaultPrice').val());
            var dprices = $('#DefaultPrice').val();
            if (dprices === "Wholeseller") {
                $('#creditLimitPeriodDiv').show();
                $('#creditLimitDiv').hide();
                $('#CreditLimitPeriod').val("180");
                $('#CreditLimit').val("50000");
            } else if (dprices === "Retailer") {
                $('#creditLimitPeriodDiv').hide();
                $('#creditLimitDiv').hide();
                $('#CreditLimitPeriod').val("0");
                $('#CreditLimit').val("0");
            }
            creditLimitVal();
            creditLimitPeriodVal();
        }

        function cusPhoneCV() {
            $('#PhoneNumber-error').html("");
            $('#blPhoneNumber-error').html("");
        }

        function cusOffPhoneCV() {
            $('#OfficePhoneNumber-error').html("");
            $('#blOfficePhoneNumber-error').html("");
        }

        function cusAddressv() {
            $('#Address-error').html("");
            $('#blAddress-error').html("");
        }

        function cusCountryVC() {
            $('#Country-error').html("");
            $('#blCountry-error').html("");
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

        function removeMrcNameValidation() {
            $('#muname-error').html("");
        }

        function creditlimitstart() {
            $('#creditlimitstart-error').html("");
        }

        function creditlimitend() {
            $('#creditlimitend-error').html("");
            $("#unlimitcreditslcbx").prop("checked", false);     
            $('#unlimitflag').val('0');       
        }

        function creditslimitval() {
            $('#creditslimit-error').html("");
        }
        
        function creditsalesaddval() {
            $('#creditsalesadd-error').html("");
        }
        //Reset Validation Ends

        function adjustprop(ele){
            $("#name").prop("readonly", false);
            $("#TinNumber").prop("readonly", false);
            $("#MRCNumber").prop("readonly", false);
            $("#VatNumber").prop("readonly", false);
            $("#CustomerCategory option[value!=100]").show();
        }

        //Start Save records and new
        $('#savenewbutton').click(function() {
            var tinnum="";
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
                    url: '/savecustomer',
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
                        $('#savenewbutton').text('Saving...');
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
                            if (data.errors.DefaultPayment) {
                                $('#defaultpayment-error').html(data.errors.DefaultPayment[0]);
                            }
                            if (data.errors.TinNumber) {
                                var text=data.errors.TinNumber[0];
                                text = text.replace("customer category", "category");
                                $('#tin-error').html(text);
                            }
                            if (data.errors.VatNumber) {
                                $('#VatNumber-error').html(data.errors.VatNumber[0]);
                            }
                            if (data.errors.MrcNumber) {
                                var text=data.errors.MrcNumber[0];
                                text = text.replace("customer category", "category");
                                $('#mrc-error').html(text);
                            }
                            if (data.errors.VatDeduct) {
                                $('#VatDeduct-error').html(data.errors.VatDeduct[0]);
                            }
                            if (data.errors.WitholdDeduct) {
                                $('#WitholdDeduct-error').html(data.errors.WitholdDeduct[0]);
                            }
                            if (data.errors.CreditLimitPeriod) {
                                $('#creditlimitperiod-error').html(
                                    "The minimum period period field is required when default payment is Wholeseller."
                                );
                            }
                            if (data.errors.CreditLimit) {
                                $('#creditlimit-error').html(
                                    "The minimum purchase limit field is required when default payment is Wholeseller."
                                );
                            }
                            if (data.errors.PhoneNumber) {
                                var text=data.errors.PhoneNumber[0];
                                text = text.replace("is allowed credit sales", "credit sales");
                                $('#PhoneNumber-error').html(text);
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
                            if (data.errors.CreditSalesLimitDay) {
                                var text=data.errors.CreditSalesLimitDay[0];
                                text = text.replace("credit sales limit day", "credit sales payment term");
                                $('#creditslimit-error').html(text);
                            }
                            if (data.errors.CreditSalesAdditionPercentage) {
                                $('#creditsalesadd-error').html(data.errors.CreditSalesAdditionPercentage[0]);
                            }
                            $('#savenewbutton').text('Save');
                            toastrMessage('error',"Check your inputs","Error");
                        }
                        if (data.success) {
                            $('#savenewbutton').text('Save');
                            toastrMessage('success',"Successful","Success");
                            //$("#Register")[0].reset();
                            $('#savenewbutton').show();
                            $('#ReasonDiv').hide();
                            $('#defpaymentDiv').show();
                            $('#tinDiv').show();
                            $('#vatRegDiv').show();
                            $('#mrcDiv').show();
                            $('#vatDiv').show();
                            $('#withDiv').show();
                            $('#DefaultPrice').val("Retailer");
                            $('#dprice').val("Retailer");
                            $('#Country').val(null).trigger('change');
                            $.ajax({
                                url: '/getcustlastid',
                                type: 'POST',
                                data:{
                                    tinnum:$('#TinNumber').val(),
                                },
                                success: function(data) {
                                    $.each(data.customer, function(key, value) {
                                        $('#supplier').append("<option selected value='" + value.id + "'>" + value.Code+"    ,   " +value.Name+" ,   "+value.TinNumber+"</option>").trigger('change');
                                    });
                                }
                            });
                            $("#suppliermodal").modal('hide');
                        }
                    },
                });
            }
        });
        //End Save records and new

    </script>
@endsection
