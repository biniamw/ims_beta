@extends('layout.app1')
@section('title')
@endsection
@section('styles')
<link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
@endsection
@section('content')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card card-app-design">
                        <div class="card-header">
                            <h4 class="card-title"></h4>
                        </div>
                        <div class="row" style="margin-left:1%; margin-right:1%; margin-top:-2%;">
                            <div class="col-xl-4 col-lg-12">
                                    <h3 class="card-title">Sales
                                    <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="refreshsalestables()"><i data-feather="refresh-cw"></i></button>
                                    </h3>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-12">
                                            <label strong style="font-size: 12px;font-weight:bold;">Fiscal Year</label>
                                            <select class="select2 form-control" name="fiscalyear" id="fiscalyear">
                                                @foreach ($fiscalyears as $fiscalyears)
                                            <option value="{{ $fiscalyears->FiscalYear }}">{{ $fiscalyears->Monthrange }}</option>
                                            @endforeach 
                                            </select>
                                        </div>
                                        <div class="col-xl-6 col-lg-12">
                                            <label strong style="font-size: 12px;font-weight:bold;">Point of sales</label>
                                            <select data-column="6" class="selectpicker form-control filter-select" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="Pos ({0})" data-live-search-placeholder="search shop" title="Select shop" multiple>
                                                @foreach ($storeSrc1 as $store)
                                                    <option value="{{$store->StoreName}}">{{$store->StoreName}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="costType" id="costType" class="form-control" value="{{ $cosetype }}"  readonly/>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-xl-3 col-lg-12">
                                    <ul class="nav nav-tabs justify-content-right" role="tablist" style="margin-top:1px;">
                                        <li class="nav-item">
                                            @can('sales-show')
                                            <a class="nav-link active" id="sales-tab" data-toggle="tab" href="#salestab" aria-controls="customer" role="tab" aria-selected="true">Sales List</a>
                                        </li>
                                        @endcan
                                        <li class="nav-item">
                                            @can('sale-holdView')
                                                <a class="nav-link" id="salehold-tab" data-toggle="tab" href="#saleshold" aria-controls="blacklist" role="tab" aria-selected="false">Sales Hold List</a>
                                            @endcan
                                        </li>
                                    </ul>
                            </div>
                            <div class="col-xl-5 col-lg-12">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover table-bordered">
                                        <tr>
                                            <th style="text-align:center" colspan="8">
                                                Sales Invoice Status
                                            </th>
                                        </tr>
                                        <tr>
                                            <td><b>Pending</b></td>
                                            <td><label id="pendingcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Checked</b></td>
                                            <td><label id="checkedcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Confirm</b></td>
                                            <td><label id="confirmedcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Test</b></td>
                                            <td><label id="testcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><b>Cancel</b></td><td><label id="cancelcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Refund</b></td><td><label id="refundcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Void</b></td><td><label id="voidcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                            <td><b>Totals</b></td><td><label id="totalcountlbl" strong style="font-weight:bold;font-size:12px;"></label></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center" colspan="8">
                                                <b>Review sales invoice:</b>
                                                <label id="waitcheckedcountlbl" strong style="font-weight:bold;font-size:12px;color:red;"></label> 
                                                <span onclick="waitedpendingsales();" strong style="font-weight:bold;font-size:12px;text-decoration:underline;color:blue;">View</span>
                                            </td>
                                        </tr>  
                                    </table>
                                </div>
                            </div>
                        </div>
                    <div class="card-datatable">
                        <div class="tab-content">
                            <div class="tab-pane active" id="salestab" aria-labelledby="sales-tab" role="tabpanel">
                                    @can('sales-show')
                                <div style="width:98%; margin-left:1%" class="" id="table-block">
                                <table id="salesdatatables" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>Type</th>
                                            <th>Category</th>
                                            <th>Customer Name</th>
                                            <th>TIN</th>
                                            <th>Point of Sales</th>
                                            <th>Payment Type</th>
                                            <th>Voucher Type</th>
                                            <th>MRC#</th>
                                            <th>Doc/Fs#</th>
                                            <th>Invoice/Ref#</th>
                                            <th>Invoice Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                                @endcan
                            </div>
                            <div class="tab-pane" id="saleshold" aria-labelledby="saleshold-tab" role="tabpanel">
                                @can('sale-holdView')
                                <div style="width:98%; margin-left:1%" id="table-block">
                                <table id="holdsalesdatatables" class="display table-bordered table-striped table-hover dt-responsive" style="width:100%">
                                    <thead>
                                        <tr> 
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>Hold No.</th>
                                            <th>Type</th>
                                            <th>Category</th>
                                            <th>Customer Name</th>
                                            <th>TIN No.</th>
                                            <th>Point Of Sales</th>
                                            <th>Payment Type</th>
                                            <th>Voucher Type</th>
                                            <th>MRC#</th>
                                            <th>Doc/Fs#</th>
                                            <th>Invoice/Ref#</th>
                                            <th>Invoice Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                                </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>
<!--Registration Modal -->
<div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleNew" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalScrollableTitleNew">Modal title</h5>
                    <div class="row">
                        <div style="text-align: right;" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeinlineFormModalWithClearValidation()>
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv" id="card-block" >
                    <form id="Register">
                            <div class="col-xl-12">
                                <div class="row"> <!--start row -->
                                        <div class="col-xl-9 col-lg-12">
                                            <div class="row"> <!--start of form row -->
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                        <label strong style="font-size: 14px;">Sale Type <b style="color:red;">*</b></label>
                                                            <select class="select2 form-control" name="saleType" id="saleType" onchange="checksaleType()" >
                                                                <option value="Direct">Direct</option>
                                                                <option value="Proforma">Proforma</option>
                                                            </select>
                                                        <span class="text-danger">
                                                            <strong id="saleType-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="proformaNumberdiv" style="display: none;">
                                                        <label strong style="font-size: 14px;">Proforma# <b style="color:red;">*</b></label>
                                                            <select class="select2 form-control" name="proformaNumber" id="proformaNumber" data-placeholder="Select proforma number">
                                                            </select>
                                                        <span class="text-danger">
                                                            <strong id="proformaNumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="customerdiv">
                                                        <label strong style="font-size: 14px;color">Customer <b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" data-placeholder="Select customer" name="customer" id="customer" title="Select customer">
                                                                <option selected disabled  value=""></option>
                                                                @foreach ($customerSrc as $customerSrc)
                                                                <option value="{{$customerSrc->id}}">{{$customerSrc->Code}}  ,  {{$customerSrc->Name}} ,   {{$customerSrc->TinNumber}} </option>
                                                                @endforeach
                                                            </select>
                                                        <span class="text-danger">
                                                            <strong id="customer-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="storediv">
                                                        <label strong style="font-size: 14px;">Point Of Sales <b style="color:red;">*</b></label>
                                                            <select class="select2 form-control" name="store" id="store" data-placeholder="Select point of sale">
                                                                <option selected disabled  value=""></option>
                                                                @foreach ($storeSrc as $storeSrc)
                                                                    <option data-status="{{$storeSrc->StoreId}}" value="{{$storeSrc->StoreId}}">{{$storeSrc->StoreName}}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" name="salecounti" id="salecounti" readonly="true" value="0"/>
                                                            <input type="hidden" name="calcutionhide" id="calcutionhide" readonly="true"/>
                                                        <span class="text-danger">
                                                            <strong id="store-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="storediv">
                                                        <label strong style="font-size: 14px;">Sales Type<b style="color:red;">*</b></label>
                                                            <select class="select2 form-control" name="salestype" id="salestype" data-placeholder="Select sales type">
                                                                <option selected disabled  value=""></option>
                                                                    <option value="1">With</option>
                                                                    <option value="2">WithOut</option>
                                                            </select>
                                                            
                                                        <span class="text-danger">
                                                            <strong id="salestype-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2 invprop">
                                                        <label strong style="font-size: 14px;">Voucher Type <b style="color:red;">*</b></label>
                                                        <select class="select2 form-control" data-placeholder="Select Voucher Type" name="voucherType" id="voucherType" onchange="mrcValid()">
                                                                <option value="" disabled selected></option>
                                                                <option value="Fiscal-Receipt">Fiscal-Receipt</option>
                                                                <option value="Manual-Receipt">Manual-Receipt</option>
                                                        </select>
                                                        <span class="text-danger">
                                                            <strong id="vouchertype-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2 invprop" id="mrcdiv">
                                                        <label strong style="font-size: 14px;">MRC <b style="color:red;">*</b></label>
                                                        <div class="">
                                                            <select class="select2 form-control" name="CustomerMRC" id="CustomerMRC" data-placeholder="Select MRC" onchange="removeMrcValidation()">
                                                                
                                                            </select>
                                                            <input type="hidden" name="CustomerMRChidden" id="CustomerMRChidden" readonly="true"/>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="CustomerMRC-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                        <label strong style="font-size: 14px;">Payment Type <b style="color:red;">*</b></label>
                                                            <select class="select2 form-control" data-placeholder="Select Payment Type" name="paymentType" id="paymentType"  onchange="paymenttyperemoveeroor();">
                                                                <option value="" disabled selected></option>
                                                                <option data-status="0" value="Cash">Cash</option>
                                                                <option data-status="1" value="Credit">Credit</option>
                                                            </select>
                                                            <input type="hidden" placeholder="doc hide" class="form-control" name="paymentTypehide" id="paymentTypehide" readonly/>
                                                            <input type="hidden" placeholder="doc hide" class="form-control" name="istoincrementenvoice" id="istoincrementenvoice" value='0' readonly/>
                                                        <span class="text-danger">
                                                            <strong id="paymenttype-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2 invprop">
                                                        <label strong style="font-size: 14px;" id="docfslabel">Doc/FS No. <b style="color:red;">*</b></label>
                                                        <div class="input-group">
                                                            <input type="text" placeholder="Enter Doc/Fs No" class="form-control" name="voucherNumber" id="voucherNumber" @can('Voucher-number-edit') ondblclick="openvoucherNumber()" @endcan onkeyup="removevoucherNumberValidation()" onkeypress="return ValidateOnlyNum(event);" readonly/>
                                                            <input type="hidden" placeholder="doc hide" class="form-control" name="voucherNumberhide" id="voucherNumberhide" readonly/>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="vouchernumber-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2 invprop" id="invoicediv">
                                                        <label strong style="font-size: 14px;">Invoice/Ref.# <b style="color:red;">*</b></label>
                                                        <div class="input-group">
                                                            <input type="text" placeholder="Invoice No" class="form-control" name="invoiceNo" id="invoiceNo" @can('Voucher-number-edit') ondblclick="openinvoiceNo()" @endcan onkeypress="return ValidateOnlyNum(event);" onclick="removeinvoicenumbervaliation()" readonly/>
                                                            <input type="hidden" placeholder="Invoice hide" class="form-control" name="invoiceNohide" id="invoiceNohide" readonly/>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="invoiceNo-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                                        <label strong style="font-size: 14px;">Invoice Date <b style="color:red;">*</b></label>
                                                        <div class="input-group input-group-merge">
                                                            <input type="text"  name="date" id="date" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" onchange="removeDateValidation()"/>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="date-error"></strong>
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                        <label strong style="font-size: 14px;">Memo</label>
                                                        <div class="input-group input-group-merge">
                                                            <textarea  class="form-control" id="memo" name="memo" placeholder="Write memo here" ></textarea>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="date-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="canceldocdiv" style="display:none;">
                                                        <div class="custom-control custom-control-info custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="colorCheck6" unchecked="">
                                                            <input type="hidden" class="form-control" id="colorCheck6value" value="0" readonly/>
                                                            <label class="custom-control-label" for="colorCheck6" id="voidtypelabel">Cancel</label>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="testlabeldiv" style="display:none;">
                                                        <div class="custom-control custom-control-info custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="colorCheck7" unchecked="">
                                                            <input type="hidden" class="form-control" id="testcheckboxvalue" value="0" readonly/>
                                                            <label class="custom-control-label" for="colorCheck7" id="testlabel">Test Sales</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="voidreasondiv" style="display: none;">
                                                        <label strong style="font-size: 14px;">Cancel Reason <b style="color:red;">*</b></label>
                                                        <div class="input-group input-group-merge">
                                                            <textarea  class="form-control" id="voidReaon" placeholder="Write reason here" name="voidReaon" onclick="clearvoidreason()" ></textarea>
                                                        </div>
                                                        <span class="text-danger">
                                                            <strong id="voidReaon-error"></strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="" style="display: none;">
                                                        <select class="select2 form-control" name="hiddenitem" id="hiddenitem" data-placeholder="item">
                                                                <option selected disabled  value=""></option>
                                                                @foreach ($itemSrc as $item)
                                                                <option title="{{$item->StoreId}}" value="{{$item->ItemId}}">{{$item->Code}}  ,  {{$item->ItemName}} ,   {{$item->SKUNumber}} </option>
                                                                @endforeach
                                                        </select>
                                                            <input type="hidden" class="form-control" name="id" id="id" readonly="true">
                                                            <input type="hidden" class="form-control" name="istrigger" id="istrigger" value='0' readonly="true">
                                                            <input type="hidden" class="form-control" name="ce" id="ce" readonly="true">
                                                            <input type="hidden" class="form-control" name="status" id="status" readonly="true">
                                                    </div>
                                            </div> <!--end of form row -->
                                        </div>
                                        <div class="col-xl-3 col-lg-12" >
                                            <div class="card">
                                                <div class="card-header" style="background-color: hsl(47,83%,91%);border: 1px solid hsl(47,65%,84%);height:0.5rem;">
                                                    <h6 class="card-title" style="font-size: 12px;font-weight:bold;">Customer Information</h6>
                                                </div>
                                                <div class="card-body scroll scrdiv" id="customerInfoCardDiv" style="overflow-y:scroll;height:17rem;background-color: hsl(47,87%,94%);border: 1px solid hsl(47,65%,84%);">
                                                    <table class="table-responsive">
                                                        <tr>
                                                            <td><label strong style="font-size: 12px;">Name: </label></td>
                                                            <td>
                                                                <b><label id="cname" strong style="font-size: 12px;" class=""></label></b>
                                                                <input type="hidden" class="form-control" name="customerid" id="customerid" value="0" readonly/>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 12px;">Category: </label></td>
                                                            <td><b><label id="ccategory" strong style="font-size: 12px;" class=""></label></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 12px;">Price Type: </label></td>
                                                            <td>
                                                            <div class="custom-control custom-switch custom-switch-info" id="divcustomSwitch10">
                                                                <label id="cdefaultPrice" strong style="font-size: 12px;"></label>
                                                                <label id="cdefaultPricehidden" strong style="font-size: 12px;display:none;"></label>
                                                                <input type="checkbox" class="custom-control-input" id="customSwitch10" unchecked/>
                                                                <label class="custom-control-label" for="customSwitch10" id="labelcustomSwitch10" >
                                                                    <span class="switch-icon-left"><i data-feather="check"></i></span>
                                                                    <span class="switch-icon-right"><i data-feather="x"></i></span>
                                                                </label>
                                                                <input type="checkbox" class="custom-control-input" id="iswholesalexpireswitch" unchecked/>
                                                                <label class="custom-control-label" for="iswholesalexpireswitch" id="labeliswholesalexpireswitch" >
                                                                    <span class="switch-icon-left"><i data-feather="check"></i></span>
                                                                    <span class="switch-icon-right"><i data-feather="x"></i></span>
                                                                </label>
                                                                <input type="hidden" class="form-control" name="wholesalexpireflag" id="customSwitch10value" value="0" readonly/>
                                                                <input type="hidden" class="form-control" name="MinimumPurchaseAmount" id="MinimumPurchaseAmount" value="0" readonly/>
                                                                <input type="hidden" class="form-control" name="iscustomernewholesale" id="iscustomernewholesale" value="0" readonly/>
                                                                <input type="hidden" class="form-control" name="CreditLimit" id="CreditLimit" value="0" readonly/>
                                                            </div>
                                                            </td>
                                                    </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 12px;">TIN: </label></td>
                                                            <td><b><label id="ctinNumber" strong style="font-size: 12px;" class=""></label></b></td>
                                                            </tr>
                                                        <tr>
                                                            <td><label strong style="font-size: 12px;">Vat: </label></td>
                                                            <td><b><label id="cvat" strong style="font-size: 12px;" class=""></label></b></td>
                                                        </tr>
                                                        <tr>
                                                            <td >
                                                                <label strong style="font-size: 12px;">Withold: </label>
                                                            </td>
                                                            <td>
                                                                <b><label id="cwithold" strong style="font-size: 12px;" class=""></label></b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td >
                                                                <label strong style="font-size: 12px;">Subtotal sales with in 180 days: </label>
                                                            </td>
                                                            <td>
                                                                <b><label id="subtotalin180day" strong style="font-size: 12px;" class=""></label></b>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <div id="wholesalecustomerinfodiv">
                                                            <div class="divider divider-info">
                                                                <div class="divider-text">Whole sales rule</div>
                                                            </div>
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">First purchase amount</label>&nbsp;<label strong="" style="font-size: 14px;" title="When a customer makes their first purchase, set a minimum purchase amount that must be meet in order to unlock a wholesale price."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><b><label id="firstpurchaseamount" strong style="font-size: 12px;" ></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Days/Period</label>&nbsp;<label strong="" style="font-size: 14px;" title="Set a day for the customer's purchases of the specified amount over the specified number of days."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><b><label id="daysperiod" strong style="font-size: 12px;" ></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Days/Period Amount</label>&nbsp;<label strong="" style="font-size: 14px;" title="The customer must purchase provided amount within a given day/period in order to continue being a wholesale customer."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                    <td><b><label id="daysperiodamount" strong style="font-size: 12px;" ></label></b></td>
                                                                </tr>
                                                            </table>
                                                    </div>
                                                    <div id="creditcustomerinfodiv" style="display: none;">
                                                        <div class="divider divider-info">
                                                            <div class="divider-text">Credit rule</div>
                                                        </div>
                                                        <table class="table-responsive">
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 12px;">Credit sales min limit: </label>
                                                                    </td>
                                                                    <td>
                                                                    <b><label id="creditsalesminamount" strong style="font-size: 12px;" ></label>
                                                                        <input type="hidden" class="form-control" name="creditsalesminamounti" id="creditsalesminamounti" readonly>
                                                                    </b> 
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 12px;">Credit sales max limit: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="creditsalesmaxamount" strong style="font-size: 12px;" ></label>
                                                                            <input type="hidden" class="form-control" name="creditsalesmaxamounti" id="creditsalesmaxamounti" readonly>
                                                                        </b>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Credit payment term days: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="creditsalespaymenterm" strong style="font-size: 12px;" ></label></b>
                                                                        <input type="hidden" class="form-control" name="creditsalespaymenterminput" id="creditsalespaymenterminput" readonly>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Credit sales additional %: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="creditsalesadditionalpercent" strong style="font-size: 12px;" ></label>
                                                                        <input type="hidden" class="form-control" name="creditpercentage" id="creditpercentage" readonly>
                                                                        </b>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 12px;">Without paying additional credit sales: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="settleaoutstandingforcreditsales" strong style="font-size: 12px;" ></label></b>
                                                                    </td>
                                                                </tr>
                                                                
                                                                <tr id="remainingcreditbalancetr">
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Remaining credit balance: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="remainingcreditbalance" strong style="font-size: 12px;" ></label></b>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <label strong style="font-size: 12px;">Credit Score: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="creditscores" strong style="font-size: 12px;" ></label></b>&#160&#160<label onclick="showcreditlog('add')"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></label>
                                                                    </td>
                                                                </tr>
                                                        </table>
                                                        
                                                        <div class="divider divider-info">
                                                            <div class="divider-text">Customer Debit Status</div>
                                                        </div>
                                                        <table class="table-responsive">
                                                                <tr>
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Total credit sales: </label>
                                                                    </td>
                                                                    <td>
                                                                    <b><label id="totalcredit" strong style="font-size: 12px;" ></label>
                                                                        <input type="hidden" class="form-control" name="totalcrediti" id="totalcredit" readonly>
                                                                    </b> 
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Settled Amount: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="totalpaid" strong style="font-size: 12px;" ></label>
                                                                            <input type="hidden" class="form-control" name="totalpaidi" id="totalpaidi" readonly>
                                                                        </b>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td >
                                                                        <label strong style="font-size: 12px;">Outstanding balance: </label>
                                                                    </td>
                                                                    <td>
                                                                        <b><label id="outstandingbalance" strong style="font-size: 12px;" ></label></b>
                                                                        <input type="hidden" class="form-control" name="outstandingbalancei" id="outstandingbalancei" readonly>
                                                                    </td>
                                                                </tr>
                                                                
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </div> <!--end of above row -->
                                <div class="row"> <!--start of item row -->
                                        <div class="col-xl-12 col-lg-12">
                                            <div style="width:98%; margin-left:1%;">
                                                <div class="table-responsive scroll scrdiv">
                                                    <table id="dynamicTable" class="table rtable mb-0">
                                                        <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Item Name</th>
                                                            <th>UOM</th>
                                                            <th>Qty.on Hand</th>
                                                            <th>Qty</th>
                                                            <th>Price Type</th>
                                                            <th>Unit price</th>    
                                                            <th>Discount(%)</th>    
                                                            <th id="beforeAfterTax">Before Tax</th>
                                                            <th class="vatproperty">Tax Amount</th>
                                                            <th class="vatproperty">Total Price</th>
                                                            <th style="display: none;">Discount Amount</th>
                                                            <th style="display: none;"></th>
                                                            <th></th>
                                                            <th style="display: none;"></th>
                                                        </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                    <table id="docInfoItem" class="display table-bordered table-striped table-hover dt-responsive table mb-0">
                                                        <thead>
                                                            <th id="docitemhead" style="font-size:10px;"></th>
                                                            <th style="font-size:10px; width:5%;">Item Code</th>
                                                            <th style="font-size:10px; width:15%;">Item Name</th>
                                                            <th style="font-size:10px; width:5%;">SKU Number</th>
                                                            <th style="font-size:10px; width:5%;">UOM</th>
                                                            <th style="font-size:10px; width:5%;">Qty</th>
                                                            <th style="font-size:10px; width:15%;">Unit Price</th>
                                                            <th style="font-size:10px; width:15%;">Before Tax</th>
                                                            <th style="font-size:10px; width:15%;">Tax</th>
                                                            <th style="font-size:10px; width:15%;">Total</th>
                                                        </thead>
                                                    </table>
                                                    <div id="datatable-crud-childdiv" style="display:none;" class="scroll scrdiv">
                                                            <table id="datatable-crud-child" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Id</th>
                                                                        <th>Item Code</th>
                                                                        <th>Item Name</th>
                                                                        <th>Sku #</th>
                                                                        <th>UOM</th>
                                                                        <th>Quantity</th>
                                                                        <th id="itemheadholdedit">Price-Type</th>
                                                                        <th>Unitprice</th>
                                                                        <th>Discount(%)</th>
                                                                        <th>Before Tax</th>
                                                                        <th>Tax Amount</th>
                                                                        <th>Total Pric</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                            </table>
                                                    </div>
                                                    <div id="datatable-crud-childsalediv" style="display:none;" class="scroll scrdiv">
                                                        <table id="datatable-crud-childsale" class="display table-bordered table-striped table-hover dt-responsive  mb-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Id</th>
                                                                    <th>DefaultPrice</th>
                                                                    <th>Item Code</th>
                                                                    <th>Item Name</th>
                                                                    <th>Sku #</th>
                                                                    <th>UOM</th>
                                                                    <th>Quantity</th>
                                                                    <th id="itemhead">Price-Type</th>
                                                                    <th>UnitPrice</th>
                                                                    <th>Discount(%)</th>
                                                                    <th>Before Tax</th>
                                                                    <th>Tax Amount</th>
                                                                    <th>Total Price</th>
                                                                    <th>Action</th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                    <table>
                                                        <tr>
                                                            <td>
                                                                <button type="button" name="adds" id="adds" class="btn btn-success btn-sm" style="display:none;"><i data-feather='plus'></i> Add New </button>  
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <div class="alert alert-danger" role="alert" style="display: none;" id="cancelledsaleslaertdiv">
                                                        <h4 class="alert-heading" id="alertheading">Cancelled</h4>
                                                        <div class="alert-body" id="alertboby">
                                                            The sales document number was cancelled! 
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                            <div class="col-xl-9 col-lg-12">
                                                            </div>
                                                            <div class="col-xl-3 col-lg-12">
                                                                    <table style="width:100%;" id="pricetable" class="rtable">
                                                                        <tr>
                                                                            <td style="text-align: right; width:50%;"><label strong style="font-size: 16px;" class="subtotaltxt">Sub Total</label></td>
                                                                            <td style="text-align: center; width:50%;"><label id="subtotalLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                                            <td style="display: none;"><input type="hidden" placeholder="" class="form-control" name="subtotali" id="subtotali" readonly="true" value="0"/></td>
                                                                        </tr>
                                                                        <tr class="vatproperty">
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Tax(15%)</label></td>
                                                                            <td style="text-align: center;"><label id="taxLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                                            <td><input type="hidden" placeholder="" class="form-control" name="taxi" id="taxi" readonly="true" value="0"/></td>
                                                                        </tr>
                                                                        <tr class="vatproperty">
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Grand Total</label></td>
                                                                            <td style="text-align: center;"><label id="grandtotalLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                                            <td><input type="hidden" placeholder="" class="form-control" name="grandtotali" id="grandtotali" readonly="true" value="0"/></td>
                                                                        </tr>
                                                                        <tr id="witholdingTr">
                                                                            <td style="text-align: right;"><label id="withodingTitleLbl" strong style="font-size: 16px;">Witholding</label></td>
                                                                            <td style="text-align: center;">
                                                                                <label id="witholdingAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                                                <input type="hidden" placeholder="" class="form-control" name="witholdingAmntin" id="witholdingAmntin" readonly="true" value="0"/>
                                                                            </td>
                                                                        </tr>
                                                                        <tr id="vatTr">
                                                                            <td style="text-align: right;"><label id="vatTitleLbl" strong style="font-size: 16px;">Vat</label></td>
                                                                            <td style="text-align: center;">
                                                                                <label id="vatAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                                                <input type="hidden" placeholder="" class="form-control" name="vatAmntin" id="vatAmntin" readonly="true" value="0"/>
                                                                            </td>
                                                                        </tr>
                                                                        <tr id="netpayTr">
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Net Pay</label></td>
                                                                            <td style="text-align: center;">
                                                                                <label id="netpayLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                                                <input type="hidden" placeholder="" class="form-control" name="netpayin" id="netpayin" readonly="true" value="0"/>
                                                                            </td>
                                                                        </tr>
                                                                        <tr id="discountTr">
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;color:#dc3545;" id="discountamountextLbl">Discount:</label></td>
                                                                                <td style="text-align: center;"><label id="discountamountLbl" strong style="font-size: 16px; font-weight: bold;color:#dc3545;"></label></td>
                                                                                <td><input type="hidden" placeholder="" class="form-control" name="discountamountli" id="discountamountli" readonly="true" /></td>
                                                                                <td><input type="hidden" placeholder="" class="form-control" name="discountpercenti" id="discountpercenti" readonly="true" /></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;">No. of Items</label></td>
                                                                            <td style="text-align: center;"><label id="numberofItemsLbl" strong style="font-size: 16px; font-weight: bold;">0</label></td>
                                                                            <td><input type="hidden" name="numbercounti" id="numbercounti" value='0'/></td>
                                                                        </tr>
                                                                        <tr id="additionpercentagelbltr">
                                                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Credit sales additional</label><label id="additionpercentagelbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                                            <td style="text-align: center;"><label id="additionpercentagelblamount" strong style="font-size: 16px; font-weight: bold;">0</label></td>
                                                                        </tr>
                                                                        <tr id="hidewitholdTr" style="display: none;">
                                                                            <td colspan="3" style="text-align: center;">
                                                                            <div class="form-check form-check-inline" id="hidewitholddiv">
                                                                                    <label class="form-check-label" >Hide Deduction: </label>
                                                                                    <input class="form-check-input" name="hidewithold" type="checkbox" id="hidewithold" />
                                                                                    <input type="hidden" placeholder="" class="form-control" name="hidewitholdi" id="hidewitholdi" readonly="true" value="1"/>
                                                                                    <input type="hidden" placeholder="" class="form-control" name="hidevati" id="hidevati" readonly="true" value="1"/>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                </div> <!--end of item row -->
                            </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <input type="hidden" class="form-control" name="checkstatus" id="checkstatus" readonly="true">
                    <input type="hidden" class="form-control" name="witholdMinAmounti" id="witholdMinAmounti" readonly="true"/>
                    <input type="hidden" class="form-control" name="servicewitholdMinAmounti" id="servicewitholdMinAmounti" readonly="true"/>
                    <input type="hidden" class="form-control" name="witholdPercenti" id="witholdPercenti" readonly="true"/>
                    <input type="hidden" class="form-control" name="vatPercenti" id="vatPercenti" readonly="true"/>
                    <input type="hidden" class="form-control" name="vatAmount" id="vatAmount" readonly="true"/>
                    <input type="hidden" class="form-control" name="mysales" id="mysales" readonly="true"/>
                    <input type="hidden" class="form-control" name="oldefaultprice" id="oldefaultprice" readonly="true"/>
                    <input type="hidden" class="form-control" name="oldevouchertype" id="oldevouchertype" readonly="true"/>
                    <input type="hidden" class="form-control" name="itemids[]" id="itemids" readonly="true"/>
                    <input type="hidden" class="form-control" name="creditsalesallow" id="creditsalesallow" readonly="true"/>
                    <input type="hidden" class="form-control" name="storecreditsalesallow" id="storecreditsalesallow" readonly="true"/>
                    <button id="saveupbutton" type="button" class="btn btn-info" style="display: none;">Update</button>
                    <button type="button" id="savebuttoncopy" class="btn btn-info waves-effect waves-float waves-light" style="display: none;">
                        <span id="savecopyloadid"></span>
                        <span id="savecopysaveid">Move to sales</span>
                    </button>
                    @can('sales-add')
                    <button type="button" id="savebutton" class="btn btn-info waves-effect waves-float waves-light" style="display: none;">
                        <span id="saveloadid"></span>
                        <span id="savesaveid">Save</span>
                    </button>
                    @endcan
                    <button type="button" id="savebuttonvoid" class="btn btn-info waves-effect waves-float waves-light" style="display: none;">
                        <span id="loadid"></span>
                        <span id="saveid">Save</span>
                    </button>
                    @can('sale-holdAdd')
                    <button type="button" id="savebuttonhold" class="btn btn-info waves-effect waves-float waves-light" style="display: none;">
                        <span id="holdloadid"></span>
                        <span id="holdsaveid">Hold</span>
                    </button>
                    @endcan
                    <button id="proformasavebutton" type="button" class="btn btn-info" style="display: none;">Save</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeinlineFormModalWithClearValidation()">Close</button>
                </div>
            </div>
    </div>
</div>
<!--End Registation Modal -->
{{-- info show modal --}}
<div class="modal fade" id="docInfoModal" tabindex="-1" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true" data-backdrop="static" style="display: none;">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalScrollableTitle">Sales information</h5>
                <div class="row">
                    <div style="text-align: right;" id="dividertext"></div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="refreshsaleonclose()">
                    <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <div class="modal-body scroll scrdiv">
                <form id="holdInfo">
                @csrf
                <div class="col-xl-12" id="docinfo-block">
                    <div class="card collapse-icon">
                            <div class="collapse-default" id="accordionExample">
                                <div class="card">
                                    <div class="card-header" id="headingOne" data-toggle="collapse" role="button" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <span class="lead collapse-title">Invoice Detail</span>
                                        <span id="" style="font-size:16px;"></span>
                                    </div>
                                    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-3 col-lg-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Customer info<label onclick="showcustomerinformation()"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></label></h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">ID:</label></td>
                                                                    <td><b><label id="infoDocCustomerId" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Category:</label></td>
                                                                    <td><b><label id="infoDocCustomerCategory" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Name:</label></td>
                                                                    <td><b><label id="infoDocCustomerName" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Tin:</label></td>
                                                                    <td><b><label id="infoTinNumber" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Price Type:</label></td>
                                                                    <td><b><label id="infoDocCustomerType" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Wihold:</label></td>
                                                                    <td><b><label id="infoDocCustomerWithold" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Vat:</label></td>
                                                                    <td><b><label id="infoDocCustomerVat" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 col-lg-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Invoice info</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Point of sale: </label></td>
                                                                    <td><b><label id="infoDocsaleShop" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Voucher Type: </label></td>
                                                                    <td><b><label id="infoDocVoucherType" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Payment Type: </label></td>
                                                                    <td><b><label id="infoDocPaymentType" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Doc/Fs#: </label></td>
                                                                    <td><b><label id="infoDocVoucherNumber" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Invoice/Ref.#: </label></td>
                                                                    <td><b><label id="infoDocInvoiceRefNo" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Invoice Date: </label></td>
                                                                    <td><b><label id="infoDocDate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Withold Reciept#: </label></td>
                                                                    <td><b><label id="infoDowitholdNumber" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Vat Reciept#: </label></td>
                                                                    <td><b><label id="infoDocVatNumber" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-lg-12" >
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Action information</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Prepared By: </label></td>
                                                                    <td><b><label id="infoDocholdby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Prepare Date: </label></td>
                                                                    <td><b><label id="infocreateddate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Checked By: </label></td>
                                                                    <td><b><label id="infoCheckedby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Checked Date: </label></td>
                                                                    <td><b><label id="infoCheckedDate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Confirmed By: </label></td>
                                                                    <td><b><label id="infoConfirmedby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Confirmed Date: </label></td>
                                                                    <td><b><label id="infoConfirmedDate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 col-lg-12" >
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title"></h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;"> Void By: </label></td>
                                                                    <td><b><label id="infovoidby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Void Date: </label></td>
                                                                    <td><b><label id="infovoidate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Void Reason: </label></td>
                                                                    <td><b><label id="infovoidreason" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Unvoid by: </label></td>
                                                                    <td><b><label id="infounvoidby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Unvoid Date: </label></td>
                                                                    <td><b><label id="infunvoiddate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Refund By: </label></td>
                                                                    <td><b><label id="inforefundby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Refund Date: </label></td>
                                                                    <td><b><label id="inforefundate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title"></h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Refund reason: </label></td>
                                                                    <td><b><label id="inforefundreason" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Last Edited By: </label></td>
                                                                    <td><b><label id="lasteditedby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Last Edited@: </label></td>
                                                                    <td><b><label id="lastediteday" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr id="reviewinfolbltr">
                                                                    <td><label strong style="font-size: 12px;">Review By: </label></td>
                                                                    <td><b><label id="reviewinfolbl" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr id="memolbltr">
                                                                    <td><label strong style="font-size: 12px;">Memo: </label></td>
                                                                    <td><b><label id="memolbl" strong style="font-size: 12px;"></label></b></td>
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
            <div class="divider divider-info">
                <div class="divider-text">Item Detials</div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="table-responsive">
                        <div id="holdtable" class="scroll scrdiv">
                            <table id="docInfoholdItem" class="table-bordered table-striped table-hover dt-responsive mb-0">
                            <thead>
                                        <th>#</th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>SKU #</th>
                                        <th>UOM</th>
                                        <th>Qty</th>
                                        <th id="itemheadinfohold">Price-Type</th>
                                        <th>Unitprice</th>
                                        <th>Discount(%)</th>
                                        <th>Before Tax</th>
                                        <th>Tax Amount</th>
                                        <th>Total Price</th>
                            </thead>
                            </table>
                        </div>
                        <div id="saletable" class="scroll scrdiv">
                            <table id="docInfosaleItem" class="display table-bordered table-striped table-hover dt-responsive mb-0">
                                <thead>
                                    <th>#</th>
                                    <th>id</th>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>SKU #</th>
                                    <th>UOM</th>
                                    <th>Qty</th>
                                    <th id="itemheadinfo">Price-Type</th>
                                    <th>Unitprice</th>
                                    <th>Discount(%)</th>
                                    <th class="">Before Tax</th>
                                    <th class="">Tax Amount</th>
                                    <th>Total Price</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
    <div class="row">
        <div class="col-xl-12 col-lg-12 mb-1" ></div>
        <div class="col-xl-9 col-lg-12" >
            <div id="witholdingtablediv">
                <div class="divider divider-info">
                    <div class="divider-text">Withold & Vat deduction settlement</div>
                </div>
                <table id="witholdingTables" class="display table-bordered table-striped table-hover dt-responsive mb-0">
                    <thead>
                        <th><input type="checkbox" id="selectall" class="btn btn-icon btn-xl"></th>
                        <th>#</th>
                        <th>Doc/Fs #</th>
                        <th>Invoice/Ref. #</th>
                        <th>Withold Reciept #</th>
                        <th>Vat Reciept #</th>
                        <th>Sub Total</th>
                        <th></th>
                        <th></th>
                    </thead>
                    <tfoot>
                        <tr>
                            <th colspan="6" style="text-align:right;">Total: </th>
                            <th id="witholdingsubtotal"></th>
                        </tr>
                        <tr id="witholdingtableraw">
                            <th colspan="6" style="text-align:right;" id="witholdingtablefoot"> </th>
                            <th id="witholdingwithold"></th>
                        </tr>
                        <tr id="witholdingvatraw">
                            <th colspan="6" style="text-align:right;" id="witholdingvattfoot"> </th>
                            <th id="witholdingvat"></th>
                        </tr>
                        <tr style=";border: 0.1px solid black;">
                            <th colspan="6" style="text-align:right;" > </th>
                            <th id="witholdingvat">
                                    <button type="button"id="addwitholdingrecieptbutton" class="btn btn-icon btn-gradient-info btn-sm" title="Add/Edit reciept number">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                    <button type="button" id="removewitholdingrecieptbutton" class="btn btn-icon btn-gradient-warning btn-sm" title="Remove reciept number">
                                        <i class="fa fa-minus"></i>
                                    </button>
                            </th>
                        </tr>
                    </tfoot>
                </table>
                <div class="collapse" id="collapseExample" >
                    <div class="col-xl-12">
                            <div class="col-xl-12 col-lg-12">
                                <div class="row">
                                    
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;" id="">Sub Total</label>
                                            <div class="input-group">                    <label id="witholdSubtotal"></label>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="witholdSubtotal-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="witholdwitholdAmountdiv">
                                            <label strong style="font-size: 14px;" id="witholdwitholdAmountlabel">Withold</label>
                                            <div class="input-group">
                                                <label id="witholdwitholdAmount"></label>
                                                <input type="hidden" placeholder="Enter Withold Reciept#" class="form-control" name="witholdwitholdAmountinput" id="witholdwitholdAmountinput" >
                                                <input type="hidden" placeholder="Enter Withold Reciept#" class="form-control" name="witholdwitholdpercentinput" id="witholdwitholdpercentinput" >
                                            </div>
                                            <span class="text-danger">
                                                <strong id="witholdwitholdAmount-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="witholdvatAmountdiv">
                                            <label strong style="font-size: 14px;" id="witholdvatAmountlabel">Vat </label>
                                            <div class="input-group">
                                                <label id="witholdvatAmount"></label>
                                            </div>
                                            <span class="text-danger">
                                                <strong id="witholdvatAmount-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="witholdRecieptdiv">
                                            <label strong style="font-size: 14px;" id="">Withold Recipt </label>
                                            <div class="input-group">
                                                <input type="number" placeholder="Enter Withold Reciept#" class="form-control" name="witholdNumber" id="witholdwitholdReciept" onkeyup="rmwitholdwitholdReciept()"/>
                                                
                                            </div>
                                            <span class="text-danger">
                                                <strong id="witholdwitholdReciept-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="witholvatRecieptdiv">
                                            <label strong style="font-size: 14px;" id="">Vat Reciept </label>
                                            <div class="input-group">
                                                <input type="number" placeholder="Enter Vat Reciept#" class="form-control" name="vatNumber" id="witholvatReciept" onkeyup="rmwitholvatReciept()"/>
                                                
                                            </div>
                                            <span class="text-danger">
                                                <strong id="witholvatReciept-error"></strong>
                                            </span>
                                        </div>  
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="settlewitholdbtn" class="btn btn-info waves-effect waves-float waves-light">
                            <span id="settlewitholdbtnloadid"></span>
                            <span id="settlewitholdbtnsaveid">Settle</span>
                        </button>
                        <button id="closedwitholdsettlebutton" type="button" class="btn btn-danger waves-effect waves-float waves-light">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-12">
            <table style="width:100%;" id="infopricingTable" class="rtable">
                <tr>
                    <td style="text-align: right;width:50%;"><label strong style="font-size: 16px;" class="infosubtotaltxt">Sub Total</label></td>
                    <td style="text-align: center; width:50%;">
                        <label id="infosubtotalLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infosubtotali" id="infosubtotali" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr class="infovatprop">
                    <td style="text-align: right;"><label strong style="font-size: 16px;">Tax(15%)</label></td>
                    <td style="text-align: center;">
                        <label id="infotaxLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infotaxi" id="infotaxi" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr class="infovatprop">
                    <td style="text-align: right;"><label strong style="font-size: 16px;">Grand Total</label></td>
                    <td style="text-align: center;">
                        <label id="infograndtotalLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infograndtotali" id="infograndtotali" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr id="infowitholdingTr">
                    <td style="text-align: right;">
                        <label id="infowithodingTitleLblsettled" class="text-success" strong style="font-size: 16px;">Settled</label>
                        <label id="infowithodingTitleLblnotsettled" class="text-warning" strong style="font-size: 16px;">Not-Settled</label>
                        <label id="infowithodingTitleLbl" strong style="font-size: 16px;">Witholding</label>
                    </td>
                    <td style="text-align: center;">
                        <label id="infowitholdingAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infowitholdingAmntin" id="infowitholdingAmntin" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr id="infovatTr">
                    <td style="text-align: right;">
                        <label id="infovatTitleLblsettled" class="text-success" strong style="font-size: 16px;">Settled</label>
                        <label id="infovatTitleLblnotsettled" class="text-warning" strong style="font-size: 16px;">Not-Settled</label>
                        <label id="infovatTitleLbl" strong style="font-size: 16px;">Vat</label>
                    </td>
                    <td style="text-align: center;">
                        <label id="infovatAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infovatAmntin" id="infovatAmntin" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr id="infonetpayTr">
                    <td style="text-align: right;"><label strong style="font-size: 16px;">Net Pay</label></td>
                    <td style="text-align: center;">
                        <label id="infonetpayLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infonetpayin" id="infonetpayin" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr id="infodiscountTr" style="">
                    <td style="text-align: right;"><label id="infodiscountamountextLbl" strong style="font-size: 16px;color:#dc3545;">Discount </label></td>
                    <td style="text-align: center;">
                        <label id="infodiscountLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;color:#dc3545;"></label>
                        <input type="hidden" placeholder="" class="form-control" name="infodiscountin" id="infodiscountin" readonly="true" value="0"/>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: right;"><label strong style="font-size: 16px;">No. of Items</label></td>
                    <td style="text-align: center;"><label id="infonumberofItemsLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                </tr>
                <tr id="additionpercentagetr">
                    <td style="text-align: right;"><label strong style="font-size: 16px;">Credit sales additional</label><label id="additionpercentageinfolable" strong style="font-size: 16px; font-weight: bold;"></label></td>
                    <td style="text-align: center;"><label id="additionpercentageifoamount" strong style="font-size: 16px; font-weight: bold;"></label></td>
                </tr>
            </table>
        </div>
        </div>
            <div class="alert alert-danger" role="alert" style="display: none;" id="cancelledsaleslaertinfodiv">
                <h4 class="alert-heading" id="alertheadinginfo">Cancelled</h4>
                <div class="alert-body" id="alertbodyinfo">
                    The above sales document number is cancelled! 
                </div>
            </div>
        </div>
    </form>   
    </div>
        <div class="modal-footer">
            <div class="col-xl-12 col-lg-12">
                    <div class="row">
                        <input type="hidden" placeholder="" class="form-control" name="statusid" id="statusid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="infostatus" id="infostatus" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="voucherid" id="voucherid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="envoiceid" id="envoiceid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="infostoreid" id="infostoreid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="infomrc" id="infomrc" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="infomysales" id="infomysales" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="setlmentstatus" id="setlmentstatus" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="IsPaymentFollowUpClosed" id="IsPaymentFollowUpClosed" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="infovouchertype" id="infovouchertype" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="customeridinfo" id="customeridinfo" readonly="true">
                            <div class="col-xl-5 col-lg-12">
                                @can('sales-edit')
                                <button type="button" id="saleseditbutton" class="btn btn-outline-primary"><i data-feather="edit" class="mr-25"></i>Edit</button>
                                @endcan
                                @can('sale-holdDelete')
                                <button type="button" id="salesdeletholdbutton" class="btn btn-outline-danger"><i data-feather="trash" class="mr-25"></i>Delete</button>
                                @endcan
                                @can('Sales-Refund')
                                <button type="button" id="salesrefundbutton" class="btn btn-outline-secondary"><i class="fa fa-undo" class="mr-25"></i> Refund</button>
                                @endcan
                                @can('Sales-Void')
                                <button type="button" id="salesvoidbutton" class="btn btn-outline-danger"><i class="fa fa-trash" class="mr-25"></i> Void</button>
                                <button type="button" id="saleundobutton" class="btn btn-outline-warning"><i class="fa fa-undo" class="mr-25"></i> Undo Void</button>
                                @endcan
                                <button type="button" id="saleseprintbutton" class="btn btn-outline-dark"><i data-feather="printer" class="mr-25"></i>Print</button>
                                
                            </div>        
                            <div class="col-xl-3 col-lg-12">
                                
                            </div> 
                            <div class="col-xl-4 col-lg-12" style="text-align:right;">
                                <button id="confirmtestsales" type="button" class="btn btn-relief-info" style="display:none;">Confirm Test Sales</button>
                                @can('Cancel-sale-confirm')
                                <button id="confirmcancelsales" type="button" class="btn btn-relief-info">Confirm Cancel Doc</button>
                                @endcan
                                @can('sale-pending')
                                <button id="changetopending" type="button" class="btn btn-relief-info">Change to pending</button>
                                @endcan
                                @can('sale-check')
                                <button id="checksales" type="button"  class="btn btn-relief-info">Check Sale</button>
                                @endcan
                                @can('sale-confirm')
                                <button id="confirmsales" type="button" class="btn btn-relief-info">Confirm Sale</button>
                                @endcan
                                <button id="closebutton" type="button" class="btn btn-relief-danger" data-dismiss="modal" onclick="refreshsaleonclose()">Close</button>
                            </div> 
                        </div>
                    </div>
        </div>
    </div>
    </div>
</div>
<!--end Info Modal -->
<!--Start Delete modal -->
<div class="modal fade text-left" id="examplemodal-delete" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form  id="deletform" >
                @csrf
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Are you sure you want to delete</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="did" id="did">
                        <input type="hidden" placeholder="hhaderid" class="form-control" name="hid" id="hid">
                        <span class="text-danger">
                            <strong id="uname-error"></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="deleteBtn" type="button" class="btn btn-info">Delete</button>
                    <button id="deleteBtnsaleItemChild" type="button" class="btn btn-info">Delete </button>
                    <button id="deleteBtnItemChild" type="button" class="btn btn-info">Delete</button>
                    <button id="closebutton" type="button" class="btn btn-danger" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Delete Modal -->
<!-- add waitedsales info modal-->
        <div class="modal modal-slide-in event-sidebar fade" id="waitedpendingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
            <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title">Review Sales Invoice</h5>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="table-responsive scroll scrdiv">
                                        <table id="waitedsaleslist" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-primary custom-checkbox" id="waitedselectalldiv">
                                                            <input type="checkbox" class="custom-control-input waitedselectall" id="waitedselectall" onclick="waitedselectallcheck()"/>
                                                            <label class="custom-control-label" for="waitedselectall"></label>
                                                        </div>  
                                                    </th>
                                                    <th>#</th>
                                                    <th>Customer Name</th>
                                                    <th>TIN#</th>
                                                    <th>Point of Sales</th>
                                                    <th>Payment Type</th>
                                                    <th>Voucher Type</th>
                                                    <th>MRC#</th>
                                                    <th>Doc/Fs#</th>
                                                    <th>Invoice/Ref#</th>
                                                    <th>Invoice Date</th>
                                                    <th>Status</th>
                                                    <th>Duration</th>
                                                    <th>Review</th>
                                                    <th>Aut date</th>
                                                    <th>Auth by</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                                <div class="alert alert-success" role="alert" id="reviewdiv">
                                    <h4 class="alert-heading" id="reviewtitle"> </h4>
                                    <div class="alert-body" id="reviewbody">
                                    
                                    </div>
                                </div>
                        @can('Review-sales')
                            <button id="undoreview" type="button" class="btn btn-info" style="display:none;">Undo Review</button>
                            <button id="permit" type="button" class="btn btn-info" style="display:none;">Review</button>
                        @endcan
                        <button id="" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!--/ add waited sales info modal-->
        <!-- add customer info modal-->
        <div class="modal modal-slide-in event-sidebar fade" id="customerinfomodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
            <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title">Customer information</h5>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div>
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
                                                                <td style="width: 60%"><label id="cusinfoId" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Name:</label></td>
                                                                <td><label id="cusinfoName" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Category:</label></td>
                                                                <td><label id="cusinfocustomercategory" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Price Type:</label> </td>
                                                                <td><label id="cusinfodefaultpayment" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">TIN:</label>
                                                                </td>
                                                                <td><label id="cusinfotinno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">VAT No:</label>
                                                                </td>
                                                                <td><label id="cusinfovatno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">VAT (%):</label></td>
                                                                <td><label id="cusinfovatp" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label strong style="font-size: 14px;">Witholding (%):</label></td>
                                                                <td><label id="cusinfowitholdp" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                                            <td><label id="cusinfocreditamount" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label strong style="font-size: 14px;">Days/ Period</label>&nbsp;<label strong="" style="font-size: 14px;" title="Set a day for the customer's purchases of the specified amount over the specified number of days."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                            <td><label id="cusinfocreditlimitper" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><label strong style="font-size: 14px;">Days/ Period Amount</label>&nbsp;<label strong="" style="font-size: 14px;" title="The customer must purchase provided amount within a given day/period in order to continue being a wholesale customer."><i class="fa fa-info" aria-hidden="true"></i>:</label></td>
                                                                            <td><label id="cusinfocreditlimit" strong style="font-size: 14px;font-weight:bold;"></label></td>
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
                                                            <table>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Phone No.:</label>
                                                                    </td>
                                                                    <td><label id="cusinfophoneno" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Office Phone:</label>
                                                                    </td>
                                                                    <td><label id="cusinfoofficephoneno" strong
                                                                            style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Email Address:</label>
                                                                    </td>
                                                                    <td><label id="cusinfoemailaddress" strong
                                                                            style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Address:</label></td>
                                                                    <td><label id="cusinfoaddress" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Website:</label></td>
                                                                    <td><label id="cusinfowebsite" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Country:</label></td>
                                                                    <td><label id="cusinfocountry" strong style="font-size: 14px;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Status:</label></td>
                                                                    <td><label id="cusinfostatus" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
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
                                                            <table>
                                                                <tr id="isallowedcrinfo">
                                                                    <td><label strong style="font-size: 14px;">Credit Sales:</label></td>
                                                                    <td><label id="isallowedcrinfolbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr class="crpropinfo">
                                                                    <td><label strong style="font-size: 14px;">Credit Sales Min Amount:</label></td>
                                                                    <td><label id="creditminsalesinfo" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr class="crpropinfo">
                                                                    <td><label strong style="font-size: 14px;">Credit Sales Max Amount:</label></td>
                                                                    <td><label id="creditmaxsalesinfo" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr class="crpropinfo">
                                                                    <td><label strong style="font-size: 14px;">Credit Sales Payment Term days:</label></td>
                                                                    <td><label id="creditsaleslimitdayinfo" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr class="crpropinfo">
                                                                    <td><label strong style="font-size: 14px;">Credit Sales Additional %:</label></td>
                                                                    <td><label id="creditsalesadditioninfo" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr class="crpropinfo">
                                                                    <td><label strong style="font-size: 14px;">Without paying additional credit sales:</label></td>
                                                                    <td><label id="settleoutstandinginfo" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr id="remainingcreditbalancetr">
                                                                    <td><label strong style="font-size: 14px;">Remaining credit balance:</label></td>
                                                                    <td><label id="remainigamountlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr id="creditscoretr">
                                                                    <td><label strong style="font-size: 14px;">Credit Score:</label></td>
                                                                    <td><label id="creditscoreinfo" strong style="font-size: 14px;font-weight:bold;"></label>&#160&#160<label onclick="showcreditlog('info')"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></label></td>
                                                                </tr>
                                                            </table>
                                                                <div class="divider divider-info">
                                                                    <div class="divider-text">Credit sales activity</div>
                                                                </div>
                                                            <table>
                                                                <tr>
                                                                    <td style="width: 72%"><label strong style="font-size: 14px;">Credit sales:</label></td>
                                                                    <td style="width: 28%"><label id="creditsalesnetpay" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Settled Amount:</label></td>
                                                                    <td><label id="settledamountlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 14px;">Outstanding balance:</label></td>
                                                                    <td><label id="outstandinglbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                                                </tr>
                                                            </table>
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
                                                            <table id="cusinfodetail"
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
                    <div class="modal-footer">
                        <button id="" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!--/ end of showcustomer modal waited sales info modal-->
<!-- End Hold Info -->
<!--Start Check Receiving modal -->
<div class="modal fade text-left" id="receivingcheckmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="void-block">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="checkreceivingform" >
                {{ csrf_field() }}
                <div class="modal-body">
                    <label id="confirmLbl" strong style="font-size: 16px;">Are you sure you want Check Sales</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="" class="form-control" name="checkedid" id="checkedid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="checkedst" id="checkedst" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="currentstatus" id="currentstatus" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="currentstore" id="currentstore" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="CustomerMRC" id="undoCustomerMRC" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="voucherType" id="undovoucherType" readonly="true">
                        
                    </div>
                    <div class="form-group" id="voucherNumberDive">
                        <label strong style="font-size: 14px;">Doc/Fs Number</label>
                        <input type="number" placeholder="Enter Doc/Fs Number" class="form-control" name="voucherNumber" id="undoVoucherNumber" onkeypress="removeundoVoucherNumberError();" ondblclick="openundoVoucherNumber()" autofocus/>
                        <span class="text-danger">
                            <strong id="undoVoucherNumber-error"></strong>
                        </span>
                    </div>
                    <div class="form-group" id="envoiceNumberDive">
                        <label strong style="font-size: 14px;">Invoice Number</label>
                        <input type="text" placeholder="Enter Invoice Number" class="form-control" name="invoiceNo" id="undoInvoiceNumber" onkeypress="removeundoEnvoiceNumberError();" ondblclick="openundoInvoiceNumber()" autofocus/>
                        <span class="text-danger">
                            <strong id="undoInvoiceNumber-error"></strong>
                        </span>
                    </div>
                </div>
                <div class="col-xl-12 col-md-6 col-sm-12 mb-2" id="voidReasonDiv">
                        
                                <textarea  class="form-control" id="salesvoidreason" placeholder="Write Reason here" name="salesvoidreason" onkeypress="removesalesvoidreason();"></textarea>
                                <span class="text-danger">
                                    <strong id="salesvoidreason-error"></strong>
                                </span>
                </div>
                <div class="modal-footer">
                    <button id="checkedbtnvoid" type="button" class="btn btn-info">Void</button>
                    <button id="checkedbtnunvoid" type="button" class="btn btn-info">Undo Void</button>
                    <button id="checkedbtnpending" type="button" class="btn btn-info">Change to Pending</button>
                    <button id="checkedbtnsale" type="button" class="btn btn-info">Check Sales</button>
                    <button id="checkedbtnconfirm" type="button" class="btn btn-info">Confirm Sales</button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal" onclick="removeundoVoucherNumberErrorclose();">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
 <!-- End Check Receiving modal -->
<!-- Start refund modal -->
<div class="modal fade text-left" id="refundreasonmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="refundreasonform">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label strong style="font-size: 16px;">Are you sure you want Refund Sales</label>
                    </div>
                    <div class="divider">
                        <div class="divider-text">Reason</div>
                    </div>
                    <label strong style="font-size: 16px;"></label>
                    <div class="form-group">
                        <textarea type="text" placeholder="Write Reason here..." class="form-control" rows="3" name="Reason" id="Reason" onkeyup="voidReason()"></textarea>
                        <span class="text-danger">
                            <strong id="reason-error"></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <input type="hidden" placeholder="" class="form-control" name="refundid" id="refundid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="refundtatus" id="refundtatus" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="refundcurrentstatus" id="refundcurrentstatus" readonly="true">
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="refundbtn" type="button" class="btn btn-info">Refund</button>
                    <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal" onclick="voidReason()">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End refund modal  --}}
<!--Start Issue modal -->
<div class="modal fade text-left" id="issueserialnumodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="issueserialnumberstitle">Select serial numbers</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="serialnumberVal()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="issueserialnumberform">
                @csrf
                <div class="modal-body">
                    <label strong style="font-size: 16px;">Select serial number, batch number or expire date</label>
                    <div class="form-group">
                        <div>
                            <select class="select2 form-control" name="SerialNumber[]" id="SerialNumber" onchange="serialnumberVal()" multiple="multiple"></select>
                        </div>
                        <span class="text-danger">
                            <strong id="serialnumbers-error"></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <input type="hidden" placeholder="" class="form-control" name="recids" id="recids" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="listofsernum" id="listofsernum" readonly="true">
                        <input type="hidden" name="rowval" id="rowval" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="serialupdatebtn" type="button" class="btn btn-info">Save</button>    
                    <button id="serialnumissuebtn" type="button" class="btn btn-info">Save</button>
                    <button id="closebuttonk" type="button" class="btn btn-danger" data-dismiss="modal" onclick="serialnumberVal()">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Issue modal -->
<!-- add waitedsales info modal-->
        <div class="modal modal-slide-in event-sidebar fade" id="creditlistmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
            <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
                <div class="modal-content p-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                    <div class="modal-header mb-1">
                        <h5 class="modal-title" strong style="font-size: 14px;font-weight:bold;">Credit history</h5>
                    </div>
                    <div class="modal-body flex-grow-1 pb-sm-0 pb-3">
                        <div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
                            <div>
                                <div class="logo-wrapper">
                                    <h4 class="invoice-title">
                                        <b class="invoice-title"><span class="invoice-number" id="credithistory">Customer:</span></b>&#160&#160|
                                        <b class="invoice-title">TIN:<span class="invoice-number" id="tinumberifo"></span></b>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="table-responsive scroll scrdiv">
                                        <table id="creditlistables" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>id</th>
                                                    <th>saleid</th>
                                                    <th>Point of sales</th>
                                                    <th>Voucher Type</th>
                                                    <th>MRC#</th>
                                                    <th>Doc/Fs#</th>
                                                    <th>Invoice/Ref#</th>
                                                    <th>Invoice Date</th>
                                                    <th>Due Date</th>
                                                    <th>Settle Date</th>
                                                    <th>Remaining Day</th>
                                                    <th>Point</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                            <tfoot>
                                                <tr>
                                                        <th colspan="12" id="totalscorelbl">Total Point</th>
                                                        <th id='totalscore'></th>
                                                </tr>
                                                <tr>
                                                        <th colspan="12" id="creditscorelbl">Credit Score</h6></th>
                                                        <th id='creditscore'></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!--/ add waited sales info modal-->
<!--Start popover div -->
    <div id="myPopoverContent" style="display:none">
        <div class='row'>
            <div class='col-xl-6 col-lg-12' id="popoveretailpricediv"><b><u>RT Price BV</u></b><div id="popoveretailprice"></div></div>
            <div class='col-xl-6 col-lg-12' id="popoveretailpriceavdiv"><b><u>RT Price AV</u></b><div id="popoveretailpriceav"></div></div>
            <div class='col-xl-6 col-lg-12' id="popoverwholesalepricediv"><b><u>WS Price BV</u></b><div id="popoverwholesaleprice"></div></div>
            <div class='col-xl-6 col-lg-12' id="popoverwholesalepriceavdiv"><b><u>WS Price Av</u></b><div id="popoverwholesalepriceav"></div></div>
        </div>
        <div class="row">
            <div class='col-xl-6 col-lg-12' id='popovereminqtydiv'><b><u>Min Qty</u></b><div id="popovereminqty"></div></div>
            <div class='col-xl-6 col-lg-12' id='popoveremaxqtydiv'><b><u>Max Qty</u></b><div id="popoveremaxqty"></div></div>
        </div>
    </div>
<!--End popover div-->
@endsection
@section('scripts')
<script type="text/javascript">
        var errorcolor="#ffcccc";
        var i = 0;
        var j=0;
        var m=0;
        var salestable='';
        var waitedtables='';
        var gblIndex = 0;
        var itemidarray=[]; // stores item id for removal;
        $('#salestype').on('change', function(e) {
            let salestype = $(this).val();
            switch (salestype) {
                case '1':
                    $('.vatproperty').show();
                    $('.invprop').show();
                    $('#beforeAfterTax').html("Before Tax");
                    $('.subtotaltxt').html('Sub Total');
                    break;
                default:
                    $('.vatproperty').hide();
                    $('.invprop').hide();
                    $('#beforeAfterTax').html('Total');
                    $('.subtotaltxt').html('Grand Total');
                    
                    break;
            }
            
            $('#voucherType').select2('destroy');
            $('#voucherType').val('').select2();

            $('#CustomerMRC').select2('destroy');
            $('#CustomerMRC').val('').select2();
            $('#voucherNumber').val('');
            $('#invoiceNo').val('');

            $('#salestype-error').html('');
            calculateVat(salestype);
        });

        function calculateVat(saletype){
            var quantity=0;
            var unitcost=0;
            var beforetax=0;
            var tax=0;
            var total=0;
            var linetotal=0;
            var taxpercent = 15;

            switch (saletype) {
                case '1':
                        for(var i=0;i<=m;i++){
                            quantity=$('#quantity'+i).val()||0;
                            unitcost=$('#unitprice'+i).val()||0;
                            unitcost = unitcost == '' ? 0 : unitcost;
                            quantity = quantity == '' ? 0 : quantity;
                            unitcost=unitcost/1.15;
                            console.log('cost with='+unitcost);
                            total = parseFloat(unitcost) * parseFloat(quantity);
                            taxamount = (parseFloat(total) * parseFloat(taxpercent) / 100);
                            linetotal = parseFloat(total) + parseFloat(taxamount);

                            $('#unitprice'+i).val(unitcost.toFixed(2));
                            $('#BeforeTaxPrice'+i).val(total.toFixed(2));
                            $('#taxamounts'+i).val(taxamount.toFixed(2));
                            $('#total'+i).val(linetotal.toFixed(2));
                        }
                    break;
            
                default:
                        for(var i=0;i<=m;i++){
                            quantity=$('#quantity'+i).val()||0;
                            unitcost=$('#unitprice'+i).val()||0;
                            unitcost = unitcost == '' ? 0 : unitcost;
                            quantity = quantity == '' ? 0 : quantity;
                            unitcost=unitcost*1.15;
                            console.log('cost with out='+unitcost);
                            
                            total = parseFloat(unitcost) * parseFloat(quantity);
                            
                            $('#unitprice'+i).val(unitcost.toFixed(2));
                            $('#BeforeTaxPrice'+i).val(total.toFixed(2));
                            $('#taxamounts'+i).val('0.00');
                            $('#total'+i).val(total.toFixed(2));
                            
                        }
                    break;
            }

            CalculateGrandTotal();
        }
        function refreshsalestables(){
            var fyear = $('#fiscalyear').val()||0;
            salescountdata(fyear);
            var tabletr = $('#salesdatatables').DataTable(); 
            tabletr.search('');
            var oTable = $('#salesdatatables').dataTable(); 
            oTable.fnDraw(false);
            //$('#salesdatatables').DataTable().ajax.reload(null, false);
        }
        function refreshsaleonclose(){
            var fyear = $('#fiscalyear').val()||0;
            salescountdata(fyear);
            var oTable = $('#salesdatatables').dataTable(); 
            oTable.fnDraw(false);
            
        }
        function showcreditlog(param) {
            var recordId=0;
            var cname='';
            var tinumberifo='';
            switch (param) {
                case 'info':
                    recordId=$("#customeridinfo").val();
                    cname=$('#cusinfoName').text();
                    tinumberifo=$('#cusinfotinno').text();
                    break;
                default:
                    cname=$('#cname').text()||0;
                    tinumberifo=$('#ctinNumber').text()||0;
                    recordId=$('#customer').val()||0;
                    break;
            }
            $.ajax({
                type: "GET",
                url: "{{ url('checkdataexist') }}/"+recordId,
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
                success: function (response) {
                    switch (response.exist) {
                        case true:
                            listofcreditdatables(recordId,cname,tinumberifo);
                            break;
                        default:
                            toastrMessage('error','The customer doess not have credit history', 'Error');
                            break;
                    }
                }
            });
        }
        function listofcreditdatables(recordId,cname,tinumberifo){
                $('#creditlistables').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                destroy:true,
                pagingType: "simple",
                order: [[ 1, "desc" ]],
                lengthMenu: [[50, 100], [50, 100]],
                language: { search: '', searchPlaceholder: "Search here"},
                dom:'<"row mt-75"' +
                '<"col-lg-12 col-xl-6" f>' +
                '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">>>' +
                '>t' +
                '<"d-flex justify-content-between mx-2 row mb-1"' +
                '<"col-sm-12 col-md-3"i>' +'<"col-sm-12 col-md-6">' +
                '<"col-sm-12 col-md-3"p>' +
                '>',
                ajax: {
                    type: 'GET',
                    url: "{{ url('showcreditlog') }}/"+recordId,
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
                        $('#creditlistmodal').modal('show');
                        $('#credithistory').text('Customer:'+cname);
                        $('#tinumberifo').text(tinumberifo);
                    },
                    },
                    columns: [
                        { data:'DT_RowIndex' },
                        { data: 'id', name: 'id','visible': false},
                        { data: 'sale_id', name: 'sale_id','visible': false},
                        { data: 'Name', name: 'Name'},
                        { data: 'VoucherType', name: 'VoucherType'},
                        { data: 'CustomerMRC', name: 'CustomerMRC'},
                        { data: 'VoucherNumber', name: 'VoucherNumber'},
                        { data: 'invoiceNo', name: 'invoiceNo'},
                        { data: 'salesdate', name: 'salesdate' },
                        { data: 'settlementexpiredate', name: 'settlementexpiredate' },
                        { data: 'setlementdate', name: 'setlementdate' },
                        { data: 'dayremain', name: 'dayremain' },
                        { data: 'scores', name: 'scores' },
                    ],
                    columnDefs: [ 
                        {
                        targets: 6,
                        orderable:false,
                        render: function(data, type, row, meta){
                            var anchor='<a class="enVoice" href="javascript:void(0)" data-link="/salereport/'+row.id+'"  data-id="'+row.id+'" data-original-title="" title="Check Invoice" style="text-decoration:underline;"><span>'+data+'</span></a>';
                            return anchor;
                        }
                    }
                    ],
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
                            var columnData = api
                                            .column( 12 )
                                            .data();
                            var row = columnData.count();
                            // Total over all pages
                            total = api
                                .column(12)
                                .data()
                                .reduce((a, b) => intVal(a) + intVal(b), 0);
                                var totalscore=parseFloat(row)*10;
                                var score=(total*10)/totalscore;
                            // Total over this page
                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                            if(parseFloat(total)>=0){
                                    $("#totalscorelbl").html("<h6 style='text-align: right;color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>Total Point</h6>");
                                    $("#creditscorelbl").html("<h6 style='text-align: right;color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>Credit Score</h6>");
                                    $('#totalscore').html("<h6 style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+numberendering(total)+"/"+totalscore+"</h6>");
                                    $('#creditscore').html("<h6 style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+numberendering(score)+"/10</h6>");
                            } else{
                                    $("#totalscorelbl").html("<h6 style='text-align: right;color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>Total Point</h6>");
                                    $("#creditscorelbl").html("<h6 style='text-align: right;color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>Credit Score</h6>");
                                    $('#totalscore').html("<h6 style='color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+numberendering(total)+"/"+totalscore+"</h6>");
                                    $('#creditscore').html("<h6 style='color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+numberendering(score)+"/10</h6>");
                            }
                            // Update footer
                        }
            });
        }
        function showcustomerinformation() {
            var recordId=$('#customeridinfo').val()||0;
            var comments;
            var totalsales=0;
            var totalcredit=0;
            var totaldebit=0;
            var totalnetpay=0;
            var maxcreditlimit=0;
            var setleamount=0;
            var outstandingbalance=0;
            var remainincredit=0;
            var creditflag=0;
            $.ajax({
                type: "GET",
                url: "{{ url('showCustomerInfo') }}/"+recordId,
                success: function (data) {
                    $.each(data.crLimit, function (key, value) {
                        totalsales = value.TotalSales;
                    });
                    $.each(data.cusHeader, function (key, value) { 
                        $('#cusinfoId').text(value.Code);
                        $('#cusinfoName').text(value.Name);
                        $('#customeramehidde').val(value.Name);
                        $('#mrchidde').val(value.MRCNumber);
                        $('#cusinfocustomercategory').text(value.CustomerCategory);
                        $('#cusinfotinno').text(value.TinNumber);
                        $('#cusinfovatno').text(value.VatNumber);
                        $('#cusinfovatp').text(value.VatType);
                        $('#cusinfocreditlimitper').text(value.CreditLimitPeriod);
                        $('#cusinfocreditlimit').text(numformat(value.CreditLimit));
                        $('#cusinfocreditamount').text(numformat(value.MinimumPurchaseAmount));
                        $('#cusinfowitholdp').text(value.Witholding);
                        $('#cusinfophoneno').text(value.PhoneNumber);
                        $('#cusinfoofficephoneno').text(value.OfficePhone);
                        $('#cusinfoemailaddress').text(value.EmailAddress);
                        $('#cusinfoaddress').text(value.Address);
                        $('#cusinfowebsite').text(value.Website);
                        $('#cusinfocountry').text(value.Country);
                        $('#prepareby').text(value.CreatedBy);
                        $('#prepareday').text(value.CreatedDate);
                        $('#lasteditedby').text(value.LastEditedBy);
                        $('#lastediteday').text(value.LastEditedDate);
                        $('#creditminsalesinfo').text(numformat(value.CreditSalesLimitStart));
                        $('#creditsaleslimitdayinfo').text(value.CreditSalesLimitDay);
                        $('#creditsalesadditioninfo').text(value.CreditSalesAdditionPercentage);
                        $('#createdbylbl').html(value.CreatedBy);
                        $('#createddatelbl').html(value.CreatedDateTime);
                        $('#lasteditedbylbl').html(value.LastEditedBy);
                        $('#lastediteddatelbl').html(value.LastEditedDate);
                        var creditLimit = value.CreditLimit;
                        var creditLimitPer = value.CreditLimitPeriod;
                        var dprice = value.DefaultPrice;
                        var isallowed=value.IsAllowedCreditSales;
                        var settleoutstanding=value.SettleAllOutstanding;
                        var isunlimitedcrsales=value.CreditSalesLimitFlag;
                        var customercat=value.CustomerCategory;
                        var iswholesale=value.IsWholesaleBefore;
                        var salesamount=value.salesamount;
                            maxcreditlimit=value.CreditSalesLimitEnd;
                            creditflag=value.CreditSalesLimitFlag;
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
                        $('#totalsalesondemiss').text(numformat(salesamount));
                        
                        if(value.ActiveStatus=="Active"){
                            $("#cusinfostatus").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+value.ActiveStatus+"</span>");
                        }
                        if(value.ActiveStatus=="Inactive"){
                            $("#cusinfostatus").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+value.ActiveStatus+"</span>");
                        }
                        
                        switch (settleoutstanding) {
                            case 1:
                                $('#settleoutstandinginfo').html("Yes");
                                $('#remainingcreditbalancetr').show();
                                break;
                            default:
                                $('#settleoutstandinginfo').html("No");
                                $('#remainingcreditbalancetr').hide();
                                break;
                        }
                        if(isunlimitedcrsales=="1"){
                            $('#creditmaxsalesinfo').text("Unlimited");
                        }
                        if(isunlimitedcrsales=="0"){
                            $('#creditmaxsalesinfo').text(numformat(value.CreditSalesLimitEnd));
                        }
                        if(customercat=="Customer"||customercat=="Customer&Supplier"||customercat=="Person"){
                            $('#isallowedcrinfo').show();
                            $('#creditsalesinfodiv').show();
                        }
                        if(customercat=="Supplier"||customercat=="Foreigner-Supplier"){
                            $('#isallowedcrinfo').hide();
                            $('#creditsalesinfodiv').hide();
                        }
                        if(isallowed=="Allow"){
                            $('.crpropinfo').show();
                            $('#isallowedcrinfolbl').text("Allowed");
                            $('#creditsalesinfodiv').show();
                        }
                        if(isallowed!="Allow"){
                            $('.crpropinfo').hide();
                            $('#isallowedcrinfolbl').text("Not-Allowed");
                            $('#creditsalesinfodiv').hide();
                        }

                        switch (dprice) {
                            case 'Wholeseller':
                                    $('#totalsalesondemisstr').show();
                                    $('#wholesalerule').show();
                                    switch (iswholesale) {
                                        case 0: 
                                            $('#cusinfodefaultpayment').html("<label class='badge badge-light-warning' strong style='font-size: 14px;'>New Wholesale</label>");
                                            break;
                                        default:
                                                if(parseFloat(salesamount)<parseFloat(creditLimit)){
                                                    $('#cusinfodefaultpayment').html("<label class='badge badge-light-danger' strong style='font-size: 14px;'>Wholesale Expire</label>");
                                                } else{
                                                    $('#cusinfodefaultpayment').html("<label class='badge badge-light-primary' strong style='font-size: 14px;'>Wholesale</label>");
                                                }
                                            break;
                                    }
                                break;
                            default:
                                $('#cusinfodefaultpayment').html("<label class='badge badge-light-primary' strong style='font-size: 14px;'>Retail</label>");
                                $('#totalsalesondemisstr').show();
                                $('#totalsalesongohtr').hide();
                                $('#wholesalerule').hide();
                                break;
                        }
                    });
                    $.each(data.settlementdata, function (index, value) { 
                        setleamount=value.setleamount;
                    });
                    $.each(data.totalcredit, function (index, value) { 
                        totalcredit=value.totalcredit;
                        totalnetpay=value.totalnetpay;
                    });
                    outstandingbalance=parseFloat(totalcredit)-parseFloat(setleamount);
                    totaldebit=totalcredit;
                    remainincredit=parseFloat(maxcreditlimit)-parseFloat(outstandingbalance);
                    $('#creditsalesnetpay').text(numformat(totaldebit.toFixed(2)));
                    $('#settledamountlbl').text(numformat(setleamount.toFixed(2)));
                    $('#outstandinglbl').text(numformat(outstandingbalance.toFixed(2)));
                    if(parseFloat(data.creditscore)>=0){
                        $("#creditscoreinfo").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+data.creditscore+"</span>");
                        
                    } else{
                        $("#creditscoreinfo").html("<span style='color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+data.creditscore+"</span>");
                    }
                    switch (creditflag) {
                        case 0:
                            $('#remainigamountlbl').text(numformat(remainincredit.toFixed(2)));
                            break;
                        default:
                            $('#remainigamountlbl').text('Unlimited');
                            break;
                    }
                }
            });
            
            $('#cusinfodetail').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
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
                    url: '/showCustomerDetail/' + recordId,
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
            
            $("#cusInfoModal").modal('show');
            $('#customerinfomodal').modal('show');
        }
        $('.nav li a').click(function(){
            var data = $(this).attr("href");
            switch (data) {
                case '#saleshold':
                    var oTable = $('#holdsalesdatatables').dataTable(); 
                    oTable.fnDraw(false);
                    break;
                case '#salestab':
                    var oTable = $('#salesdatatables').dataTable(); 
                    oTable.fnDraw(false);
                    break;
                default:
                    break;
            }
        });
    function rmwitholdwitholdReciept(){
        $('#witholdwitholdReciept-error').html('');
    }
    function rmwitholvatReciept(){
        $('#witholvatReciept-error').html('');
    }
    function closeModalWithClearValidation(){
        
    }
//start checkbox change function
$(function () {

        $("#hidewithold").click(function () {
            if ($(this).is(":checked")) {
                $("#witholdingTr").hide();
                $("#vatTr").hide();
                $("#netpayTr").hide();
            } else {
                var vat=$('#vatAmntin').val();
                var withold=$('#witholdingAmntin').val();
                if(vat>0)
                {
                    $("#vatTr").show();
                }
                if(withold>0)
                {
                    $("#witholdingTr").show();
                }
                $("#netpayTr").show();
                
            }
        });
        
        $("#customSwitch10").click(function () {
            var switchedVal=$('#customSwitch10value').val();
            var numberofitems=$('#numberofItemsLbl').text();
            var defaultprice=$('#cdefaultPrice').text();
            var iscustomernewholesale=$('#iscustomernewholesale').val();
            var paymentype=$('#paymentType').val()||0;
            var additionpercent=$('#creditsalesadditionalpercent').text();
            if ($(this).is(":checked")) {
                $('#customSwitch10value').val('2');
                $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>Wholesale</label>");
                switch (numberofitems) {
                    case '0':
                        
                        break;
                    default:
                        switch (paymentype) {
                            case 'Credit':
                                    increasethepriceoncredit(additionpercent);
                                break;
                            default:
                                changetowholesaleprice();
                                break;
                        }
                        break;
                }
            }
            else{
                $('#customSwitch10value').val('1');
                $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>Wholesale Expire</label>");
                switch (numberofitems) {
                        case '0':
                        break;
                    default:
                        switch (paymentype) {
                            case 'Credit':
                                increasethepriceoncredit(additionpercent);
                                break;
                            default:
                                changetoretailprice();
                                break;
                        }
                    break;
                }
            }
        });
    });
    //end checkbox change function
    $("#iswholesalexpireswitch").click(function () {
        var numberofitems=$('#numberofItemsLbl').text();
        var paymentype=$('#paymentType').val()||0;
        var additionpercent=$('#creditsalesadditionalpercent').text();
            if ($(this).is(":checked")) {
                $('#iscustomernewholesale').val('0');
                $('#customSwitch10value').val('3');
                $('#cdefaultPrice').html("<label class='badge badge-light-warning' strong style='font-size: 12px;'>New Wholesale</label>");
                switch (numberofitems) {
                    case '0':
                        break;
                    default:
                        switch (paymentype) {
                            case 'Credit':
                                    increasethepriceoncredit(additionpercent);
                                break;
                            default:
                                    changetowholesaleprice();
                                break;
                        }
                        break;
                }
            } else {
                $('#iscustomernewholesale').val('1');
                $('#customSwitch10value').val('4');
                $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>Retail</label>");
                switch (numberofitems) {
                    case '0':
                        break;
                    default:
                        switch (paymentype) {
                            case 'Credit':
                                increasethepriceoncredit(additionpercent);
                                break;
                            default:
                                changetoretailprice();
                                break;
                        }
                        break;
                }
            }
    });
    function changetoretailprice(){
            var retailprice=0;
            var wholesaleprice=0;
            var quantity=0;
            var total=0;
            var taxamount=0;
            var linetotal=0;
            var taxpercent=15;
            var unitprice=0;
            var cost=0;
            var option='';
            var cosetype=$('#costType').val();
            for(var k=1;k<=m;k++){
                quantity=$('#quantity'+k).val()||0;
                if(parseFloat(quantity)>0){
                    averagecost=$('#averagecost'+k).val();
                    maxcost=$('#maxCost'+k).val();
                    quantity=$('#quantity'+k).val();
                    retailprice=$('#retailerPrice'+k).val();
                    cost=cosetype==0?maxcost:averagecost;
                    if(parseFloat(retailprice)>=parseFloat(cost)){
                        unitprice=retailprice 
                        option = "<option value='Rp'>Rp</option>";
                    }else{
                        unitprice=0;
                        option='';
                    }
                    total=parseFloat(quantity)*parseFloat(unitprice);
                    taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                    linetotal=parseFloat(total)+parseFloat(taxamount);
                    $('#unitprice'+k).val(unitprice);
                    $('#DefualtPrice'+k).empty();
                    $('#DefualtPrice'+k).append(option);
                    $('#DefualtPrice'+k).select2();
                    $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                    $('#taxamounts'+k).val(taxamount.toFixed(2));
                    $('#total'+k).val(linetotal.toFixed(2));
                }
            }
        CalculateGrandTotal();
    }
    function changetowholesaleprice(){
                        var retailprice=0;
                        var wholesaleprice=0;
                        var quantity=0;
                        var total=0;
                        var taxamount=0;
                        var linetotal=0;
                        var taxpercent=15;
                        var minamount=0;
                        var maxamount=0;
                        var balance=0;
                        var pendingquantity=0;
                        var minimumstock=0;
                        var cost=0;
                        var averagecost=0;
                        var maxcost=0;
                        var unitprice=0;
                        var option=''
                        var cosetype=$('#costType').val();
                        for(var k=1;k<=m;k++){
                            quantity=$('#quantity'+k).val()||0;
                            if(parseFloat(quantity)>0){
                                    quantity=$('#quantity'+k).val();
                                    balance=$('#avaliableAllquantity'+k).val();
                                    pendingquantity=$('#checkependingQauntity'+k).val();
                                    minimumstock=$('#minimumstock'+k).val();
                                    minamount=$('#wholesaleminamount'+k).val();
                                    retailprice=$('#retailerPrice'+k).val();
                                    wholesaleprice=$('#wholesellerPrice'+k).val();
                                    averagecost=$('#averagecost'+k).val();
                                    maxcost=$('#maxCost'+k).val();
                                    cost=cosetype==0?maxcost:averagecost;
                                    cost=cost/1.15;
                                    maxamount=parseFloat(balance)-parseFloat(pendingquantity)-parseFloat(minimumstock);
                                    if(parseFloat(quantity)<parseFloat(minamount)){
                                        console.log('1 if');
                                        if(parseFloat(retailprice)>=parseFloat(cost)){
                                            unitprice=retailprice;
                                            option = "<option value='Rp'>Rp</option>";
                                        } else{
                                            unitprice=0;
                                            option='';
                                        }
                                        
                                    }else{
                                        if(parseFloat(maxamount)<parseFloat(minamount)){
                                                
                                                if(parseFloat(retailprice)>=parseFloat(cost)){
                                                    unitprice=retailprice;
                                                    option = "<option value='Rp'>Rp</option>";
                                                } else{
                                                    unitprice=0;
                                                    option='';
                                                }
                                        } else{
                                            if(parseFloat(quantity)>parseFloat(maxamount)){
                                                    if(parseFloat(retailprice)>=parseFloat(cost)){
                                                        unitprice=retailprice;
                                                        option = "<option value='Rp'>Rp</option>";
                                                    }else{
                                                        unitprice=0;
                                                        option='';
                                                    }
                                                    
                                            } else{
                                                    if(parseFloat(wholesaleprice)>=parseFloat(cost)){
                                                        
                                                        unitprice=wholesaleprice;
                                                        option = "<option value='Ws'>Ws</option><option value='Rp'>Rp</option>";
                                                    }else{
                                                        if(parseFloat(retailprice)>=parseFloat(cost)){
                                                            
                                                            unitprice=retailprice;
                                                            option = "<option value='Rp'>Rp</option>";
                                                        } else{
                                                                unitprice=0;
                                                                option='';
                                                        }
                                                    }
                                            }
                                        }
                                    }
                                    total=parseFloat(quantity)*parseFloat(unitprice);
                                    taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                                    linetotal=parseFloat(total)+parseFloat(taxamount);
                                    $('#unitprice'+k).val(unitprice);
                                    $('#DefualtPrice'+k).empty();
                                    $('#DefualtPrice'+k).append(option);
                                    $('#DefualtPrice'+k).select2();
                                    $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                                    $('#taxamounts'+k).val(taxamount.toFixed(2));
                                    $('#total'+k).val(linetotal.toFixed(2));
                                }
                        }
        CalculateGrandTotal();
    }
//Start Store events
$(document).ready(function () {
    $('#customerInfoCardDiv').hide();
    $("#iteminfo").hide();
});
function checksaleType(){
        var type=$('#saleType').val();
        switch (type) {
            case 'Proforma':
                    $('#proformaNumber').empty();
                    $('#additionpercentagelbltr').hide();
                    $.get("getwinnnerproforma", function (data, textStatus, jqXHR) {
                            $.each(data.winnerproforma, function (index, value) {
                                $("#proformaNumber").append('<option value="" selected> </option>');
                                $("#proformaNumber").append('<option value="' + value.id + '">' + value.DocumentNumber + '</option>');
                                $('#proformaNumber').select2();
                            });
                        });
                    $('#proformaNumberdiv').show();
                    $('#savebutton').hide();
                    $('#savebuttonhold').hide();
                    $('#adds').hide();
                    $('#proformasavebutton').show();
                    $("#dynamicTable").hide();
                break;
            default:
                    $('#proformaNumberdiv').hide();
                    $('#savebutton').show();
                    $('#savebuttonhold').show();
                    $('#proformasavebutton').hide();
                    $("#docInfoItem").hide();
                    $('#paymentType').select2('destroy');
                    $('#paymentType').val(null).select2();
                    $('#voucherType').select2('destroy');
                    $('#voucherType').val(null).select2();
                    $('#customer').select2('destroy');
                    $('#customer').val(null).select2();
                    $('#store').select2('destroy');
                    $('#store').val(null).select2();
                    $("#customer option[value!=0]").prop('disabled',false);
                    $("#store option[value!=0]").prop('disabled',false);
                break;
        }
    }
$('#proformaNumber').on ('change', function () {
        var pid = $('#proformaNumber').val();
        $('#proformaNumber-error' ).html('');
        var WitholdAmount=0;
        var Vat=0;
        var NetPay=0;
        var witholdsetle=$('#hidewitholdi').val();
        var vatsetled=$('#hidevati').val();
        $('#customerInfoCardDiv').show();
        if(pid!=''){
            $.get("getproformacustomer/"+pid,  function (data, textStatus, jqXHR) {
                var colors=data.colors;
                $('#cname').text(data.cust.Name);
                $('#ccategory').text(data.cust.CustomerCategory);
                $('#ctinNumber').text(data.cust.TinNumber);
                $('#cvat').text(data.cust.VatType+"%");
                $('#witholdPercenti').val(data.cust.Witholding);
                $('#vatPercenti').val(data.cust.VatType);
                $('#labelcustomSwitch10').hide();
                $('#labeliswholesalexpireswitch').hide();
                $('#creditcustomerinfodiv').hide();
                $('#wholesalecustomerinfodiv').hide();
                if(colors=="red"){
                    $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+data.dprice+"</label>");
                    $('#customSwitch10value').val('1');
                }
                if(colors=="yellow"){
                    $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+data.dprice+"</label>");
                    $('#customSwitch10value').val('0');
                }
                if(witholdsetle=='0'){
                $('#withodingTitleLbl').html("<p style='color:#f0ad4e;'><b>Not-Settled </b>Withold   ("+data.cust.Witholding+"%)</p>");
                }
                if(witholdsetle=='1'){
                    $('#withodingTitleLbl').html("<p style='color:#f0ad4e;'><b>Settled Withold</b> ("+data.cust.Witholding+"%)</p>");
                }
                if(vatsetled=='0'){
                $('#vatTitleLbl').html("<p style='color:#f0ad4e;'<b> Not-Settled </b>Vat("+data.cust.VatType+"%)</p>");
                }
                if(vatsetled=='1'){
                    $('#vatTitleLbl').html("<p style='color:#f0ad4e;'><b>Settled Vat </b> ("+data.cust.VatType+"%)</p>");
                }
                $('#cwithold').html(data.cust.Witholding+"%");
                $.each(data.proforma, function (index, value) {
                            $('#customer').select2('destroy');
                            $('#customer').val(value.customerid).select2();
                            $('#store').select2('destroy');
                            $('#store').val(value.store_id).select2();
                            $("#customer option[value!="+value.customerid+"]").prop('disabled',true);
                            $("#store option[value!="+value.store_id+"]").prop('disabled',true);
                            var WitholdAmount=value.WitholdAmount;
                            var Vat=value.Vat;
                            var NetPay=value.NetPay;
                            var doctable=$('#docInfoItem').DataTable({
                            responsive: true,
                            processing: true,
                            serverSide: true,
                            searching: false,
                            paging: false,
                            info: false,
                            destroy: true,
                            "order": [
                                [0, "desc"]
                            ],
                            "pagingType": "simple",
                            language: {
                                search: '',
                                searchPlaceholder: "Search here"
                            },
                            ajax: {
                                url: '/saleproformalist/' + pid,
                                type: 'GET',
                            },
                            columns: [{
                                    data: 'id',
                                    name: 'id',
                                    visible:false
                                },
                                {
                                    data: 'Code',
                                    name: 'Code'
                                },
                                {
                                    data: 'Name',
                                    name: 'Name'
                                },
                                {
                                    data: 'SKUNumber',
                                    name: 'SKUNumber'
                                },
                                {
                                    data: 'UOMName',
                                    name: 'UOMName'
                                },
                                {
                                    data: 'Quantity',
                                    name: 'Quantity'
                                },
                                {
                                    data: 'UnitPrice',
                                    name: 'UnitPrice'
                                },
                                {
                                    data: 'BeforeTaxPrice',
                                    name: 'BeforeTaxPrice'
                                },
                                {
                                    data: 'TaxAmount',
                                    name: 'TaxAmount'
                                },
                                {
                                    data: 'TotalPrice',
                                    name: 'TotalPrice'
                                }
                            ],
                            "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                                var api = this.api();
                                var intVal = function ( i ) {
                                return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '')*1 :
                                typeof i === 'number' ?
                                    i : 0;
                                };
                                subtotal = api
                                .column( 7 )
                                .data()
                                .reduce( function (a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0 );
                                tax = api
                                .column( 8 )
                                .data()
                                .reduce( function (a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0 );
                                garndtotal = api
                                .column( 9 )
                                .data()
                                .reduce( function (a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0 );
                                var numberofrows=api.rows().count();
                                $('#subtotalLbl').text(subtotal);
                                $('#taxLbl').text(tax);
                                $('#grandtotalLbl').text(garndtotal);
                                $('#subtotali').val(subtotal);
                                $('#taxi').val(tax);
                                $('#grandtotali').val(garndtotal);
                                $('#netpayLbl').text(numformat(NetPay));
                                $('#netpayin').val(NetPay);
                                $('#witholdingAmntLbl').text(numformat(WitholdAmount));
                                $('#witholdingAmntin').val(WitholdAmount);
                                $('#vatAmntLbl').text(numformat(Vat));
                                $('#vatAmntin').val(Vat);
                                $('#numberofItemsLbl').text(numberofrows);
                                
                            }
                        });
                        $("#docInfoItem").show();
                        $('#pricetable').show();
                        
                });
                });
        }
    });
$('#store').on ('change', function () {
        var sroreidvar = $('#store').val()||0;
        var paymentype=$('#paymentType').val()||0;
        var id=$('#id').val()||0;
        $('#paymentType').val('')
        $('#paymentType').select2('destroy');
        $('#paymentType').val(null).select2();
        $('#invoiceNo').val('');
        if(sroreidvar!=0){
            var type=$('#saleType').val();
            switch (type) {
                case 'Direct':
                    $('#savebutton').show();
                    $('#savebuttonhold').show();
                    $('#proformasavebutton').hide();
                    break;
                default:
                        $('#savebutton').hide();
                        $('#savebuttonhold').hide();
                        $('#proformasavebutton').show();
                    break;
            }
            $('#date').val('');
            $('#voucherNumber').val('');
            $('#invoiceNo').val('');
            $('#savebuttonvoid').hide();
            $('#dynamicTable').hide();
            $('#voidreasondiv').hide();
            $('#voidReaon').val('');
            $('#cancelledsaleslaertdiv').hide();
            $('#canceldocdiv').hide();
            $('#testlabeldiv').hide();
            $('#adds').hide();
            $('#pricetable').hide();
            $('#subtotalLbl').html('0.0');
            $('#taxLbl').html('0.0');
            $('#grandtotalLbl').html('0.0');
            $('#numberofItemsLbl').html('0');
            $('#grandtotalLbl').text('0');
            $('#discountamountextLbl').text('0');
            $('#discountamountLbl').text('0');
            $('#subtotali').val('0');
            $('#taxi').val('0');
            $('#grandtotali').val('0');
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $("#vatTr").hide();
            $("#discountTr").hide();
            $("#hidewitholdTr").hide();
            $('#witholdingAmntin').val("0");
            $('#vatAmntin').val("0");
            $('#netpayin').val("0");
            $('#netpayLbl').html("0");
            $('#witholdingAmntLbl').html("0");
            $('#vatAmntLbl').html("0");
        }
            $('#store-error' ).html('');
                $('.storeappend').val(sroreidvar);
                $('#CustomerMRC-error').html('');
                    var voucherType=$('#voucherType').val();
                    $("#CustomerMRC").append('<option selected disabled value=""></option>');
                    sendrequestonstore(sroreidvar);
                    
    });
    function sendrequestonstore(sroreidvar){
        var customercreditsalesaloow=$('#creditsalesallow').val()||0;
        $.ajax({
            type: "GET",
            url: "{{ url('getusermrcwithstore') }}/"+sroreidvar,
            beforeSend: function () {
            pageSection.block({
            message:
            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
            pageSection.block({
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
                $('#storecreditsalesallow').val(data.creditallowed);
                var mrcno=data.mrc.length;
                var storecreditsaleallowed=data.creditallowed;
                var isaleblock=data.isaleblock;
                var nofsalesonpending=data.nofsalesonpending;
                var checkandwaiting=data.checkandwaiting;
                switch (isaleblock) {
                case 1:
                    if(parseFloat(checkandwaiting)>parseFloat(nofsalesonpending)){
                        viewmessages(data.pendingdays);
                    } else{
                        setvaluesdependingonstore(mrcno,customercreditsalesaloow,storecreditsaleallowed);
                    }
                    break;
                    
                default:
                    setvaluesdependingonstore(mrcno,customercreditsalesaloow,storecreditsaleallowed)
                    break;
            }
            }
        });
    }
    function viewmessages(pendingdays){
    Swal.fire({
        title: 'Notice!',
        html: 'Before adding new sales ,first complete the pending sales of the last '+pendingdays+' days',
        icon: 'warning',
        showCancelButton: true,
        showConfirmButton: false,
        confirmButtonText: 'Ok',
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
                $('#store').select2('destroy');
                $('#store').val(null).select2();
            }
    });
}
function setvaluesdependingonstore(mrcno,customercreditsalesaloow,storecreditsaleallowed){
        if(mrcno==0){
            $('#voucherType').val('Manual-Receipt').trigger('change');
            $("#voucherType option[value=Fiscal-Receipt]").hide();
        }
        else if(mrcno>=1){
            $('#voucherType').select2('destroy');
            $('#voucherType').val(null).select2(); 
            $("#voucherType option[value=Fiscal-Receipt]").show();
        }
        else{
            $('#voucherType').select2('destroy');
            $('#voucherType').val(null).select2();
            // $('#voucherType').val(null).trigger('change');
        }
        
        if(customercreditsalesaloow=="Allow" && storecreditsaleallowed=="Allow" ){
            $("#paymentType").select2();
            $("#paymentType option[data-status='1']").prop("disabled", false);
        }
        else{
            $("#paymentType").select2();
            $("#paymentType option[data-status='1']").prop("disabled", true);
        }
}
//End Store events
//Start get customer info
$('#customer').on('change', function () {
    var customerdefaultprice=$('#cdefaultPricehidden').text()||0;
    var customerswitch=$('#customSwitch10value').val();
    var storecreditsalesallow=$('#storecreditsalesallow').val()||0;
    var paymentype=$('#paymentType').val()||0;
    var nm = $('#customer').val()||0;
    var witholdsetle=$('#hidewitholdi').val()||0;
    var vatsetled=$('#hidevati').val()||0;
    var id=$('#id').val()||0;
    var mysale=$('#mysales').val()||0;
    var isaleedit=$('#istrigger').val();
    var iscustomerexpire=0;
    var totalcredit=0;
    var totaldebit=0;
    var totalnetpay=0;
    var setleamount=0;
    var outstandungbalance=0;
    var creditmaxLimit=0;
    var maximumcredit=0;
    var creditflag=0;
    var iscreditallow='';
    var isnewcredit='';
    $('#customerInfoCardDiv').show();
    if(nm!=0){    
        $.ajax({
            type: "GET",
            url: "{{ url('showcustomer') }}/"+nm,
                        beforeSend: function () {
                            pageSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                        
                        pageSection.block({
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
                var colors=data.colors;
                $('#cname').text(data.cust.Name);
                $('#ccategory').text(data.cust.CustomerCategory);
                $('#ctinNumber').text(data.cust.TinNumber);
                $('#cvat').text(data.cust.VatType+"%");
                $('#witholdPercenti').val(data.cust.Witholding);
                $('#vatPercenti').val(data.cust.VatType);
                $('#creditsalesallow').val(data.cust.IsAllowedCreditSales);
                $('#cdefaultPricehidden').html(data.dprice);
                $('#creditsalesminamount').text(numformat(data.cust.CreditSalesLimitStart));
                $('#creditsalesminamounti').val(data.cust.CreditSalesLimitStart);
                $('#creditsalespaymenterm').text(data.cust.CreditSalesLimitDay);
                $('#creditsalespaymenterminput').val(data.cust.CreditSalesLimitDay);
                $('#creditsalesadditionalpercent').text(data.cust.CreditSalesAdditionPercentage);
                $('#creditpercentage').val(data.cust.CreditSalesAdditionPercentage);
                $('#firstpurchaseamount').text(numformat(data.cust.MinimumPurchaseAmount));
                $('#daysperiod').text(data.cust.CreditLimitPeriod);
                $('#daysperiodamount').text(numformat(data.cust.CreditLimit));
                var salesamount=data.cust.salesamount;
                var CreditLimit=data.cust.CreditLimit;
                creditflag=data.cust.CreditSalesLimitFlag;
                creditmaxLimit=data.cust.CreditSalesLimitEnd
                iscreditallow=data.cust.IsAllowedCreditSales;
                switch (data.dprice) {
                    case 'Retail':
                        $('#wholesalecustomerinfodiv').hide();
                        break;
                    default:
                        $('#wholesalecustomerinfodiv').show();
                        break;
                }
                switch (data.cust.SettleAllOutstanding) {
                    case 1:
                        $('#settleaoutstandingforcreditsales').text("Yes");
                        $('#remainingcreditbalancetr').show();
                        isnewcredit='Yes';
                        break;
                    default:
                        $('#settleaoutstandingforcreditsales').text("No");
                        $('#remainingcreditbalancetr').hide();
                        isnewcredit='No';
                        break;
                }
                switch (colors) {
                    case "red":
                            $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+data.dprice+"</label>");
                            $('#customSwitch10value').val(data.priceflag);
                            $('#iscustomernewholesale').val('1');
                            $('#labelcustomSwitch10').show();
                            $('#labeliswholesalexpireswitch').hide();
                            $('#customSwitch10').prop('checked', false);
                            iscustomerexpire=1;
                        break;
                    case "yellow":
                        $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+data.dprice+"</label>");
                        $('#customSwitch10value').val(data.priceflag);
                        $('#iscustomernewholesale').val('1');
                        $('#labelcustomSwitch10').hide();
                        $('#labeliswholesalexpireswitch').hide();
                        iscustomerexpire=0;
                    break;
                    case "green":
                            $('#cdefaultPrice').html("<label class='badge badge-light-warning' strong style='font-size: 12px;'>"+data.dprice+"</label>");
                            $('#customSwitch10value').val(data.priceflag);
                            $('#MinimumPurchaseAmount').val(data.MinimumPurchaseAmount);
                            $('#iscustomernewholesale').val('0');
                            $('#labelcustomSwitch10').hide();
                            $('#labeliswholesalexpireswitch').show();
                            $('#iswholesalexpireswitch').prop('checked', true);
                            iscustomerexpire=0;
                        break;
                    default:
                        break;
                }
                $('#withodingTitleLbl').html("<span class='text-warning'>Not-settled </span>Withold ("+data.cust.Witholding+"%)");
                $('#vatTitleLbl').html("<span class='text-warning'>Not-Settled </span>Vat ("+data.cust.VatType+"%)");
                $('#cwithold').html(data.cust.Witholding+"%");
                $('#CreditLimit').val(data.cust.CreditLimit);
                if(parseFloat(data.creditscore)>=0){
                        $("#creditscores").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+data.creditscore+"</span>");
                        
                    } else{
                        $("#creditscores").html("<span style='color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+data.creditscore+"</span>");
                    }
                $.each(data.settlementdata, function (index, value) { 
                        setleamount=value.setleamount
                });
                $.each(data.totalcredit, function (index, value) { 
                    totalcredit=value.totalcredit;
                    totalnetpay=value.totalnetpay;
                });
                $.each(data.getTotalSumLimitDay, function (index, value) { 
                        $('#subtotalin180day').text(numformat(value.TotalSales.toFixed(2)));
                });
                outstandungbalance=parseFloat(totalcredit)-parseFloat(setleamount);
                totaldebit=totalcredit;
                $('#totalcredit').text(numformat(totaldebit.toFixed(2)));
                $('#totalpaid').text(numformat(setleamount.toFixed(2)));
                $('#outstandingbalance').text(numformat(outstandungbalance.toFixed(2)));
                $('#outstandingbalancei').val(outstandungbalance.toFixed(2));
                switch (creditflag) {
                    case 1:
                        $('#creditsalesmaxamount').text('Unlimited');
                        $('#creditsalesmaxamounti').val(creditmaxLimit);
                        $('#remainingcreditbalance').text('Unlimited');
                        break;
                    default:
                        maximumcredit=parseFloat(creditmaxLimit)-parseFloat(outstandungbalance);
                        $('#creditsalesmaxamount').text(numformat(creditmaxLimit.toFixed(2)));
                        $('#remainingcreditbalance').text(numformat(maximumcredit.toFixed(2)));
                        $('#creditsalesmaxamounti').val(maximumcredit.toFixed(2));
                        break;
                }
                switch (iscreditallow) {
                    case 'Allow':
                        $("#paymentType option[data-status='1']").prop("disabled", false);
                        $('#creditcustomerinfodiv').show();
                        switch (paymentype) {
                            case 'Credit':
                                if(isnewcredit==="No" && parseFloat(outstandungbalance)>0){
                                    resetpaymentype(1);
                                }
                                break;
                            default:
                                break;
                        }
                        break;
                    default:
                        switch (paymentype) { //credit ke nbra ahun gin customer is changed
                            case 'Credit':
                                    resetpaymentype(0);
                                break;
                            default:
                                break;
                        }
                        $("#paymentType option[data-status='1']").prop("disabled", true);
                        $('#creditcustomerinfodiv').hide();
                        break;
                }
                if(customerdefaultprice!=data.dprice && isaleedit==0){
                    i=0;
                    j=0; 
                    $('#customer-error').html('');
                    $('#customerInfoCardDiv').show();
                    $('.quantity ').val('');
                    $('.Dprice').empty();
                    $('.Dprice').select2();
                    $('.unitprice').val('');
                    $('.discount').val('');
                    $('.beforetax').val('');
                    $('.taxamount').val('');
                    $('.total').val('');
                    $('.unitprice').prop('readonly',true);
                    CalculateGrandTotal();
                } else{
                    
                }
            }
        });     
    }
});
//End get customer info
function resetpaymentype(flag) {
    $('#paymentType').select2('destroy');
    $('#paymentType').val(null).select2();
    $('#voucherNumber').val('');
    $('#invoiceNo').val('');
    switch (flag) {
        case 1:
            toastrMessage('error','Settle the outstanding balance first. To get more credit sales','Error');
            break;
        default:
            break;
    }
    
}

    $('#add').click(function(){
    var i=1;
        i++;
        $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td><input type="text" name="namess[]" placeholder="Enter your Name" class="form-control name_list" /></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');

    });
    $(document).on('click', '.btn_remove', function(){
        var button_id = $(this).attr("id");
        $('#row'+button_id+'').remove();
    });
        $('#changetopending').click(function(){
            var headid=$('#statusid').val();
            $('#checkedid').val(headid);
            $('#checkedst').val('pending..');
            $('#checkedbtnconfirm').text('Change To Pending ');
            $('#confirmLbl').text('Are you sure you want Change to Pending..');
            $("#receivingcheckmodal").modal('show');
            $("#voucherNumberDive").hide();
            $("#envoiceNumberDive").hide();
            $("#checkedbtnsale").hide();
            $("#checkedbtnconfirm").hide();
            $("#checkedbtnpending").show();
            $("#checkedbtnvoid").hide();
            $("#checkedbtnunvoid").hide();
            $("#voidReasonDiv").hide();
        });
        function waitedpendingsales(){
            $('.waitedselectall').prop('checked', false);
            var fyear = $('#fiscalyear').val()||0;
            waitedtables=$('#waitedsaleslist').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searchHighlight: true,
            destroy:true,
            paging:false,
            order: [[ 12, "desc" ]],
            language: { search: '', searchPlaceholder: "Search here"},
            dom: "<'row'<'col-lg-2 col-md-10 col-xs-2'f><'col-lg-2 col-md-2 col-xs-12'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-4'i><'col-sm-12 col-md-6'><'col-sm-12 col-md-2'p>>",
            ajax: {
                type: 'GET',
                url: "{{ url('waitedpendingsales') }}/"+fyear,
                beforeSend: function () {
                        pageSection.block({
                        message:'<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div></div>',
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
                        pageSection.block({
                            message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            },
                        });
                        $('#waitedpendingmodal').modal('show');
                        $('#undoreview').hide();
                        $('#permit').hide();
                        $('#reviewdiv').hide();
                    },
                },
                columns: [
                { data: 'id', name: 'id' },
                { data:'DT_RowIndex' },
                { data: 'Name', name: 'Name' },
                { data: 'TinNumber', name: 'TinNumber' },
                { data: 'StoreName', name: 'StoreName' },
                { data: 'PaymentType', name: 'PaymentType' },
                { data: 'VoucherType', name: 'VoucherType' },
                { data: 'CustomerMRC', name: 'CustomerMRC' },
                { data: 'VoucherNumber', name: 'VoucherNumber' },
                { data: 'invoiceNo', name: 'invoiceNo' },
                { data: 'CreatedDate', name: 'CreatedDate' },
                { data: 'Status', name: 'Status' },
                { data: 'pendingdays', name: 'pendingdays' },
                { data: 'ispermitted', name: 'ispermitted' },
                { data: 'authorizedate', name: 'authorizedate','visible': false },
                { data: 'authorizedby', name: 'authorizedby', 'visible': false },
                ],
                columnDefs: [ 
                    
                    {
                        targets: 0,
                        orderable:false,
                        render: function(data, type, row, meta){
                            switch (row.ispermitted) {
                                case 1:
                                    var xc='<div class="custom-control custom-control-danger custom-checkbox">'+
                                            '<input type="checkbox" value="'+data+'" name="reviewaitedsalesid[]" class="custom-control-input waitedcheckboxpermitted" id="colorCheck'+row.id+'" onclick="checkallitemswaitedundoreview();"/>'+
                                            '<label class="custom-control-label" for="colorCheck'+row.id+'"></label>'+
                                            '</div>';
                                    return xc;        
                                    break;
                                default:
                                        var xc='<div class="custom-control custom-control-success custom-checkbox">'+
                                            '<input type="checkbox" value="'+data+'" name="waitedsalesid[]" class="custom-control-input waitedcheckbox" id="check'+row.id+'" onclick="checkallitemswaited();"/>'+
                                            '<label class="custom-control-label" for="check'+row.id+'"></label>'+
                                            '</div>';
                                    return xc; 
                                    
                                    break;
                            }
                            
                        }
                    },
                    {
                        targets: 8,
                        orderable:false,
                        render: function(data, type, row, meta){
                            var anchor='<a class="enVoice" href="javascript:void(0)" data-link="/salereport/'+row.id+'"  data-id="'+row.id+'" data-status="'+row.Status+'" data-original-title="" title="Check Invoice" style="text-decoration:underline;"><span>'+data+'</span></a>';
                            return anchor;
                        }
                    },
                    {
                        targets: 13,
                        orderable:false,
                        render: function(data, type, row, meta){
                            switch (data) {
                                case 1:
                                    return "<span class='badge badge-light-success'>Reviewed @ </span>"+row.authorizedate+" by "+row.authorizedby;
                                    break;
                                case 2:
                                    return "<span class='badge badge-light-danger'>Undo-Reviewed @ </span>"+row.authorizedate+" by "+row.authorizedby;
                                    break;
                                default:
                                    return '';
                                    break;
                            }
                            return anchor;
                        }
                    },
                    {
                        targets: 11,
                        orderable:false,
                        render: function(data, type, row, meta){
                            if(data=="pending.."){
                                        return "<span class='badge badge-light-warning'>"+data+"</span>";
                                    }
                                    else{
                                        return "<span class='badge badge-light-primary'>"+data+"</span>";
                                    }
                    
                        }
                    }
                ],
        });
        }
        function notifymessages(MinimumPurchaseAmount) {
            Swal.fire({
                title: 'Notice!',
                html: 'This customers New Wholesale First Purchase amount has been changed! For the first time To sell the Items at wholesale price, the subtotal must be more than '+MinimumPurchaseAmount,
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: false,
                confirmButtonText: 'Ok',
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
                        
                    }
            });
        }
        function notifymessagesinretials(msg) {
            Swal.fire({
                title: 'Notice!',
                html: msg,
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: false,
                confirmButtonText: 'Ok',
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
                        
                    }
            });
        }

        function checksales(headid){
            $('#checkedid').val(headid);
            $('#checkedst').val('Checked');
            $("#receivingcheckmodal").modal('show');
            $('#confirmLbl').text('Are you sure you want Check Sales ');
            $("#checkedbtnsale").show();
            $("#checkedbtnconfirm").hide();
            $("#voucherNumberDive").hide();
            $("#envoiceNumberDive").hide();
            $("#checkedbtnpending").hide();
            $("#checkedbtnvoid").hide();
            $("#checkedbtnunvoid").hide();
            $("#voidReasonDiv").hide();
        }
        function confirmsales(headid){
            $('#checkedbtnconfirm').text('Confirm Sales ');
            $('#confirmLbl').text('Are you sure you want Confirm Sales ');
            $('#checkedid').val(headid);
            $('#checkedst').val('Confirmed');
            $("#receivingcheckmodal").modal('show');
            $("#checkedbtnsale").hide();
            $("#voucherNumberDive").hide();
            $("#envoiceNumberDive").hide();
            $("#checkedbtnconfirm").show();
            $("#checkedbtnpending").hide();
            $("#checkedbtnvoid").hide();
            $("#checkedbtnunvoid").hide();
            $("#voidReasonDiv").hide();
        }
        function delayedmessage(days,from){
            var msg='';
            switch (from) {
                case 'check':
                    msg="There is sales waited for "+days+" days, to be checked this sales please contact your supervisor";
                    break;
            
                default:
                    msg="There is sales waited for "+days+" days, to be confirm this sales please contact your supervisor";
                    break;
            }
            Swal.fire({
                title: 'Notice!',
                html: msg,
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: false,
                confirmButtonText: 'Ok',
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
                        //$('#docInfoModal').modal('hide');
                    }
            });
        }
        function cancelledsalesmessages(){
            Swal.fire({
                title: 'Notice!',
                html: "There is cancelled sales document, please confirm the cancelled document",
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: false,
                confirmButtonText: 'Ok',
                cancelButtonText: 'Close',
                allowOutsideClick: false,
                customClass: {
                confirmButton: 'btn btn-info',
                cancelButton: 'btn btn-danger ml-1'
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.value) {
                    $('#docInfoModal').modal('hide');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                
                }
            });
        }
        function canceconfirbeforechecksend(headid,store,mrc,from){
            $.ajax({
                    type: "GET",
                    url: "canceconfirbeforecheck/"+headid+"/"+store+"/"+mrc,
                    data: "",
                    dataType: "",
                    beforeSend: function () {
                                pageSection.block({
                                    message:
                                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                
                                pageSection.block({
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
                        switch (data.countsales) {
                            case 0:
                                switch (data.ischecked) {
                                    case 0:
                                        switch (data.defualPrice) {
                                            case 'Retailer':
                                                switch (data.countwsalesinsalesitems) {
                                                    case 0:
                                                        switch (from) {
                                                                case 'check':
                                                                        checksales(headid);
                                                                    break;
                                                                default:
                                                                    confirmsales(headid);
                                                                    break;
                                                                }
                                                        break;
                                                    default:
                                                        // var msg='This customer price type is Changed from wholesale to retail! Please update your sales invoice or contact your supervisor';
                                                        // notifymessagesinretials(msg);
                                                        checksales(headid);
                                                        break;
                                                }
                                                break;
                                            default:
                                                switch (data.newholesalemeet) {
                                                    case 1:
                                                        switch (data.iscustomerwholesalexpire) {
                                                        case 1:
                                                            var msg='This customers wholesale price type is expired or Day/Period amount has been changed! to sell these items at wholesale price, the subtotal must be more than '+data.CreditLimit;
                                                            notifymessagesinretials(msg);
                                                            break;
                                                    
                                                        default:
                                                            switch (from) {
                                                                case 'check':
                                                                        checksales(headid);
                                                                    break;
                                                                default:
                                                                    confirmsales(headid);
                                                                    break;
                                                                }
                                                            break;
                                                    }
                                                    
                                                        break;
                                                    default:
                                                        notifymessages(data.MinimumPurchaseAmount);
                                                        break;
                                                }
                                                break;
                                        }
                                        break;
                                    default:
                                        delayedmessage(data.differnace,from);
                                        break;
                                }
                                break;
                            default:
                                cancelledsalesmessages();
                                break;
                        }
                    }
                });
        }
        function canceconfirbeforecheckmanualsend(headid,store,from){
            $.ajax({
                    type: "GET",
                    url: "canceconfirbeforecheckmanual/"+headid+"/"+store,
                    data: "",
                    dataType: "",
                    beforeSend: function () {
                            
                                pageSection.block({
                                    message:
                                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                    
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
                                
                                pageSection.block({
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
                        switch (data.countsales) {
                            case 0:
                                switch (data.ischecked) {
                                    case 0:
                                        switch (from) {
                                            case 'check':
                                                    checksales(headid);
                                                break;
                                            default:
                                                confirmsales(headid);
                                                break;
                                        }
                                        break;
                                    default:
                                        delayedmessage(data.differnace,from);
                                        break;
                                }
                                break;
                            default:
                                cancelledsalesmessages();
                                break;
                        }
                    }
                });
        }
        function checkandconfirmsales(from){
            var headid=$('#statusid').val()||0;
            var store=$('#infostoreid').val()||0;
            var mrc=$('#infomrc').val()||0;
            var vouchertype=$('#infovouchertype').val()||0;
            if(vouchertype=="Fiscal-Receipt"){
                canceconfirbeforechecksend(headid,store,mrc,from);
            }
            if(vouchertype=="Manual-Receipt"){
                canceconfirbeforecheckmanualsend(headid,store,from);
            }
        }
        $('#checksales').click(function(){
            checkandconfirmsales('check');
        });
        $('#confirmsales').click(function(){

            checkandconfirmsales('confirm');
        });
    $('#checkedbtnpending').click(function(){
        $('#checkedbtnpending').prop( "disabled", true );
        var headid=$('#statusid').val();
        $.get("/showSale" +'/' + headid , function (data)
        {
                    var status=data.sale.Status;
                    if(status=='Confirmed')
                    {
                        toastrMessage('info',"Sales already confirmed","Confirmed");           
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else if(status=='Void')
                    {
                        toastrMessage('info',"Sales already Void","Void");                       
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else if(status=="pending..")
                    {
                        toastrMessage('success',"Sales already on Pending Status","Pending");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else
                    {
                        var registerForm = $("#checkreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                        url:'/checkedsale/'+headid,
                        type:'DELETE',
                        data:formData,
                        beforeSend:function(){$('#checkedbtnpending').text('Pending...');},
                        success:function(data)
                        {
                                if(data.success)
                                {
                                    if(data.success)
                                {
                                    $('#checkedbtnpending').prop( "disabled", false );
                                    $('#checkedbtnconfirm').text('Change To Pending ');
                                    toastrMessage('success',"Sale  Pending Successfully","Pending");
                                    $("#receivingcheckmodal").modal('hide');
                                    $('#changetopending').hide();
                                    $('#confirmsales').hide();
                                    $('#checksales').show();
                                    $('#dividertext').html('<span style="color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">'+data.status+'</span>');
                                    $("#checkreceivingform")[0].reset();
                                    var fyear = $('#fiscalyear').val()||0;
                                    salescountdata(fyear);
                                    var oTable = $('#salesdatatables').dataTable();
                                    oTable.fnDraw(false);
                                }
                            }
                    },
        });
                    }
        });
});
        $('#checkedbtnconfirm').click(function(){
            $('#checkedbtnconfirm').prop( "disabled", true );
            var headid=$('#statusid').val();
            $.get("/showSale" +'/' + headid , function (data){
                    var status=data.sale.Status;
                    if(status=='Confirmed')
                    {
                        toastrMessage('info',"Sales already Confirmed","Confirmed");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else if(status=='Void')
                    {
                        toastrMessage('info',"Sales already Void","Void");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else
                    {
                        var registerForm = $("#checkreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                        url:'/checkedsale/'+headid,
                        type:'DELETE',
                        data:formData,
                        beforeSend:function(){$('#checkedbtnconfirm').text('Confirm...');
                        },
                        success:function(data) {
                                if(data.success)
                                {
                                    if(data.success)
                                {
                                    $('#checkedbtnconfirm').prop( "disabled", false );
                                    $('#checkedbtnconfirm').text('Confirm Sales');
                                    toastrMessage('success',"Sale confirmed Successfully","confirmed");
                                    $("#receivingcheckmodal").modal('hide');
                                    $("#docInfoModal").modal('hide');
                                    $("#checkreceivingform")[0].reset();
                                    var fyear = $('#fiscalyear').val()||0;
			                        salescountdata(fyear);
                                    var oTable = $('#salesdatatables').dataTable();
                                    oTable.fnDraw(false);
                                }

            }
            if(data.valerror)
                {
                    $('#checkedbtnconfirm').prop( "disabled", false);
                    var singleVal='';
                    var loopedVal='';
                    var len=data['valerror'].length;
                    for(var i=0;i<=len;i++)
                    {
                        var count=data.countedval;
                        var inc=i+1;
                        singleVal=(data['countItems'][i].Name);
                        loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                        $('#checkedbtnconfirm').text('Confirm Sales ');
                        toastrMessage('error',"There is no available quantity for "+count+"  Items"+loopedVal,"Error");
                        $("#receivingcheckmodal").modal('hide');
                        $("#checkreceivingform")[0].reset();
                    }
                }
                if(data.sererror){
                        var singleVal='';
                                var loopedVal='';
                                var len=data['sererror'].length;
                                for(var i=0;i<=len;i++) 
                                {  
                                    var count=data.countedserval;
                                    var inc=i+1;
                                    singleVal=(data['countSerItems'][i].ItemName);
                                    loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                    $('#checkedbtnconfirm').prop( "disabled", false );
                                    $('#checkedbtnconfirm').text('Confirm Sales ');
                                    toastrMessage('error',"The number of selected serial number and quantity doesnt match for "+count+"  Items"+loopedVal,"Error");
                                    $("#receivingcheckmodal").modal('hide');
                                    $("#checkreceivingform")[0].reset();
                                }    
                    }
                    if(data.serisserror){
                        var singleVal='';
                                var loopedVal='';
                                var len=data['serisserror'].length;
                                for(var i=0;i<=len;i++) 
                                {  
                                    var count=data.countedisserval;
                                    var inc=i+1;
                                    singleVal=(data['countisSerItems'][i].AllValues);
                                    loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                    $('#checkedbtnconfirm').prop( "disabled", false );
                                    $('#checkedbtnconfirm').text('Confirm Sales');
                                    toastrMessage('error',"Please select another serial number or batch number, the following "+count+" serial number or batch number are being issued </br>"+loopedVal,"Error");
                                    $("#receivingcheckmodal").modal('hide');
                                    $("#checkreceivingform")[0].reset();
                                }    
                    }

        },
  });
                    }
        });


});


        $('#checkedbtnsale').click(function(){
        $('#checkedbtnsale').prop("disabled", true);
        var headid=$('#statusid').val();
        $.get("/showSale" +'/' + headid , function (data)
            {
                    var status=data.sale.Status;
                    if(status=='Confirmed')
                    {
                        toastrMessage('info',"Sales already Confirmed","Confirmed");    
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else if(status=='Void')
                    {
                        toastrMessage('info',"Sales already Void","Void");   
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    else if(status=="Checked")
                    {
                        toastrMessage('info',"Sales already on Checked Status","Checked");
                        $("#receivingcheckmodal").modal('hide');
                    $("#docInfoModal").modal('hide');
                    var oTable = $('#salesdatatables').dataTable();
                    oTable.fnDraw(false);
                    }
                    else
                    {
                        var registerForm = $("#checkreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                        url:'/checkedsale/'+headid,
                        type:'DELETE',
                        data:formData,
                        beforeSend:function(){$('#checkedbtnsale').text('checking...');
                        },
                        success:function(data) {
                        if(data.success)
                        {
                        if(data.success)
                        {
                        $('#checkedbtnsale').prop( "disabled", false);
                        $('#checkedbtnsale').text('Check Sales ');
                        toastrMessage('success',"Sale  Checked Successfully","Checked");
                        $("#receivingcheckmodal").modal('hide');
                        $('#dividertext').html('<span style="color:#4e73df;font-weight:bold;text-shadow;1px 1px 10px #4e73df">'+data.status+'</span>');
                        $('#changetopending').show();
                        $('#confirmsales').show();
                        $('#checksales').hide();
                        $("#checkreceivingform")[0].reset();
                        var fyear = $('#fiscalyear').val()||0;
                        salescountdata(fyear);
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                    }
                    
                }
                if(data.sererror){
                        var singleVal='';
                                var loopedVal='';
                                var len=data['sererror'].length;
                                for(var i=0;i<=len;i++) 
                                {  
                                    var count=data.countedserval;
                                    var inc=i+1;
                                    singleVal=(data['countSerItems'][i].ItemName);
                                    loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                    $('#checkedbtnsale').prop( "disabled", false);
                                    $('#checkedbtnsale').text('Check Sales');
                                    toastrMessage('error',"The number of selected serial number and quantity doesnt match for "+count+"  Items"+loopedVal,"Error");
                                    $("#receivingcheckmodal").modal('hide');
                                    $("#checkreceivingform")[0].reset();
                                }    
                    }
                    if(data.serisserror){
                        var singleVal='';
                                var loopedVal='';
                                var len=data['serisserror'].length;
                                for(var i=0;i<=len;i++) 
                                {  
                                    var count=data.countedisserval;
                                    var inc=i+1;
                                    singleVal=(data['countisSerItems'][i].AllValues);
                                    loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                    $('#checkedbtnsale').prop( "disabled", false);
                                    $('#checkedbtnsale').text('Check Sales');
                                    toastrMessage('error',"Please select another serial number or batch number, the following "+count+" serial number or batch number are being issued </br>"+loopedVal,"Error");
                                    $("#receivingcheckmodal").modal('hide');
                                    $("#checkreceivingform")[0].reset();
                                }    
                    }

                },
            });


                    }

        });

    });
    $(function () {
            cardSection = $('#card-block');
            prefixMask = $('.prefix-mask');
            tableblock=$('#table-block');
            docSection = $('#docinfo-block');
            voidSection = $('#void-block');
            pageSection = $('#page-block');
            IteminlineFormSection=$('#IteminlineForm-block');
            collapseSection=$('#collapseExample');
            witholdingtabledivSection=$('#witholdingtablediv');
        });

    $('#savebuttonvoid').click(function(){
        var docno=$('#voucherNumber').val()||0;
        var envoice=$('#invoiceNo').val()||0;
        var cancelabel=$('#voidtypelabel').text()||0;
        var mysale=$("#mysales").val()||0;
        var numberofItemsLbl=$("#numberofItemsLbl").text()||0;
        var msg='';
        var route='';
        
        if(cancelabel=="Cancel Sales Invoice/Ref#"){
            msg="Are you sure do you want to Cancel this sales invoice number <b>"+ envoice +".</b>";
        }
        else if(cancelabel=="Cancel Sales FS No"){
            msg="Are you sure do you want to Cancel this sales FS number <b>"+ docno +"</b>";
        }
        else if(cancelabel=="Cancel Sales Doc No"){
            msg="Are you sure do you want to Cancel this sales document number <b>"+ docno +"</b>";
        }
        else if(cancelabel=="Cancel Fs & Invoice No"){
            msg="Are you sure do you want to Cancel this sales FS number and invoice number <b>"+ docno +"</b>"
        }
            switch (numberofItemsLbl) {
                case '0':
                    route='salewithoutitems';
                    break;
                default:
                    route='salewithitems';
                    break;
            }
            Swal.fire({
            title: 'Notice!',
            html: msg,
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            confirmButtonText: 'Cancel Sales Doc',
            customClass: {
            confirmButton: 'btn btn-info',
            cancelButton: 'btn btn-danger ml-1'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.value) {
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                $.ajax({
                    type: "POST",
                    url: route,
                    data: formData,
                    dataType: "json",
                    beforeSend: function () {
                            $('#savebuttonvoid').prop('disabled',true);
                            $('#loadid').addClass('spinner-border spinner-border-sm');
                            $('#saveid').addClass('sml-25 align-middle').text('Please wait...');
                            cardSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                            $('#savebuttonvoid').prop('disabled',false);
                            $('#loadid').removeClass('spinner-border spinner-border-sm');
                            $('#saveid').text('Save');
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
                if(data.success){
                    var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                        if(mysale=="hold"){
                            var holdTable = $('#holdsalesdatatables').dataTable();
                            holdTable.fnDraw(false);
                        }
                        clearance();
                        $("#inlineForm").modal('hide');
                        toastrMessage("success","Sale cancelled successfully","Cancel");
                }
                if(data.voidtypeisnotset){
                    toastrMessage("error","Can't void these sales, please define void type in setting for this MRC","Void");
                }
                if(data.errors){
                    if(data.errors.customer){
                            $( '#customer-error' ).html( data.errors.customer[0] );
                            }
                            if(data.errors.paymentType){
                                $( '#paymenttype-error').html( data.errors.paymentType[0]);
                            }
                            if(data.errors.voucherType){
                                var text=data.errors.voucherType[0];
                                text = text.replace("voucher", "invoice");
                                $( '#vouchertype-error' ).html(text);
                            }
                            if(data.errors.voucherNumber){
                                var text=data.errors.voucherNumber[0];
                                text = text.replace("voucher number", "Doc/Fs number");
                                $('#vouchernumber-error' ).html(text);
                            }
                            if(data.errors.invoiceNo){
                                $('#invoiceNo-error').html(data.errors.invoiceNo[0]);
                            }
                            if(data.errors.date){
                                $( '#date-error' ).html(data.errors.date[0]);
                            }
                            if(data.errors.store){
                                var text=data.errors.store[0];
                                text = text.replace("store", "point of sale");
                                $('#store-error').html(text);
                            }
                            if(data.errors.voidReaon){
                                var text=data.errors.voidReaon[0];
                                text = text.replace("void", "cancel");
                                $('#voidReaon-error').html(text);
                            }
                            
                }
                            if(data.errorv2){
                                var error_html = '';
                                for(var k=1;k<=m;k++){
                                    var itmid=($('#itemNameSl'+k)).val();
                                    if(isNaN(parseFloat(itmid))||parseFloat(itmid)==0){
                                        $('#select2-itemNameSl'+k+'-container').parent().css('background-color',errorcolor);
                                    }
                                    if(($('#quantity'+k).val())!=undefined){
                                        var quantity=$('#quantity'+k).val();
                                        if(isNaN(parseFloat(quantity))||parseFloat(quantity)==0){
                                            $('#quantity'+k).css("background", errorcolor);
                                        }
                                    }
                                        var defaultprice=$('#DefualtPrice'+k).val()||0;
                                        switch (defaultprice) {
                                            case 0:
                                                $('#select2-DefualtPrice'+k+'-container').parent().css('background-color',errorcolor);
                                                break;
                                            default:
                                                break;
                                        }
                                }
                                toastrMessage("error","Please insert a valid data on highlighted fields","Error");
                    }
            }
        });
            
            } else if (result.dismiss === Swal.DismissReason.cancel) {
            
            }
        });

        
    });
//button save to sales
$('#savebutton').click(function(){
    var cust = customer.value;
    var id=$('#id').val()||0;
    var storeval = store.value;
    var voucherTypeVal=voucherType.value;
    var CustomerMRCVal=CustomerMRC.value;
    var paymentTypeval=paymentType.value;
    var isvoid=colorCheck6value.value;
        var arr = [];
        var found = 0;
        $('.eName').each (function() {
            var name=$(this).val();
                if(arr.includes(name))
                found++;
                    else
                    arr.push(name);
                    });
                if(found)
                {
                toastrMessage("error"," Item Name Can't Duplicates","Error");
                }
                if(cust=="1"){
                    $('#savebutton').text('Save');
                    $('#customer-error' ).html("Invalid customer Selection");
                    toastrMessage("error","Invalid customer Selection","Error");
                }
                if(storeval=="1"){
                    $('#savebutton').text('Save');
                    $( '#store-error' ).html('Invalid Store Selection');
                    toastrMessage("error","Invalid Store Selection","Error");
                }
                if(found==0){
                    var headid=$('#id').val();
                    var numofitems=$('#numberofItemsLbl').text()||0;
                    var registerForm = $("#Register");
                    var formData = registerForm.serialize();
                if(voucherTypeVal=="Fiscal-Receipt" &&  CustomerMRCVal=='')
                {
                $('#CustomerMRC-error' ).html('For Fiscal Reciept MRC Is Required');
                toastrMessage("error","Invalid Mrc Selection","Error");
                }
                    else if(cust=="2" && paymentTypeval=='Credit'){
                        $('#savebutton').text('Save');
                        $('#paymenttype-error' ).html("Invalid Payment type Selection");
                        toastrMessage("error","You can not Select credit payment for Walking customer","Error");
                    }
                else if(numofitems==0){
                        toastrMessage("error","You should add atleast one item","Error");
                        }
                else
                {
                    $.ajax({
                    url:'/savesale',
                    type:'DELETE',
                    data:formData,
                    beforeSend: function () {
                            $('#savebutton').prop('disabled',true);
                            $('#saveloadid').addClass('spinner-border spinner-border-sm');
                            $('#savesaveid').addClass('sml-25 align-middle').text('Please wait...');
                            pageSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                            $('#savebutton').prop('disabled',false);
                            $('#saveloadid').removeClass('spinner-border spinner-border-sm');
                            switch (id) {
                                case 0:
                                    $('#savesaveid').text('Save');
                                    break;
                            
                                default:
                                    $('#savesaveid').text('Update');
                                    break;
                            }
                            
                            pageSection.block({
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
                
                success:function(data) {
                if(data.success)
                {
                        clearance();
                        $("#inlineForm").modal('hide');
                        $("#dynamicTable tbody").empty();
                        $("#Register")[0].reset();
                        switch (id) {
                                case 0:
                                    gblIndex=gblIndex+1;
                                    break;
                                default:
                                    gblIndex= gblIndex;
                                    break;
                            }
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                        var fyear = $('#fiscalyear').val()||0;
                        salescountdata(fyear);
                        toastrMessage("success","Sale saved successfully","Success");
                }
                if(data.noitem){
                    toastrMessage("error","You should add atleast one item","Error");
                }
                if(data.dateerrorval){
                    toastrMessage("error","Please post ending first to register this sales","Error");
                }
                if(data.errors)
                {
                            
                            if(data.errors.customer){
                            $( '#customer-error' ).html( data.errors.customer[0] );
                            }
                            if(data.errors.paymentType){
                                $( '#paymenttype-error').html( data.errors.paymentType[0] );
                            }
                            if(data.errors.invoiceNo){
                                $( '#invoiceNo-error').html( data.errors.invoiceNo[0] );
                            }
                            if(data.errors.salestype){
                                $('#salestype-error').html( data.errors.salestype[0] );
                            }
                            if(data.errors.voucherType){
                                var text=data.errors.voucherType[0];
                                text = text.replace("voucher", "invoice");
                                $('#vouchertype-error' ).html(text);
                            }
                            if(data.errors.voucherNumber){
                                var text=data.errors.voucherNumber[0];
                                text = text.replace("voucher number", "Doc/Fs number");
                                $('#vouchernumber-error' ).html(text);
                            }
                            if(data.errors.date){
                                $( '#date-error' ).html( data.errors.date[0] );
                            }
                            if(data.errors.store){
                                var text=data.errors.store[0];
                                text = text.replace("store", "point of sale ");
                                $( '#store-error').html(text);
                            }
                            if(data.errors.subtotali){
                                var text=data.errors.subtotali[0];
                                text = text.replace("The subtotali must be greater", "This customer wholesale price type is expired! To sell the Items in wholesale price, the sub total must be more");
                                text = text.replace("The subtotali must be at least", "This customer wholesale price type is New Wholesale! For the first time To sell the Items at wholesale price, the subtotal must be more than");
                                toastrMessage('error',text,'Error');
                            }
                            if(data.errors.grandtotali){
                                var text=data.errors.grandtotali[0];
                                text = text.replace("The grandtotali must be at least", "The mimimum credit sales allowed is when Grand Total is more than");
                                text = text.replace("The grandtotali must not be greater than", "The maximum credit sales is allowed a Grand Total of only up to");
                                toastrMessage('error',text,'Error');
                            }
                            }
                            if(data.pendingerror)
                            {
                                var loopedVal='';
                                var errormsg=[];
                                $.each(data.countItems, function( index, value ) {
                                    var inc=index+1;
                                    loopedVal="</br>"+inc+" ) "+value.Name;
                                    errormsg.push(loopedVal);
                                });
                                toastrMessage("error","The following item is under retial Price, Not Possible to sale with wholesale price, Please change item default prices "+data.countedval+"  Items. <br>"+errormsg,"Error");
                                    }
                    if(data.dberrors)
                        {
                            toastrMessage('error','Some thing is wrong please contact the support team','Whoops');
                        }
                    if(data.errorv2)
                    {
                            var error_html = '';
                        
                            for(var k=1;k<=m;k++){
                                var itmid=($('#itemNameSl'+k)).val();
                                if(isNaN(parseFloat(itmid))||parseFloat(itmid)==0){
                                    $('#select2-itemNameSl'+k+'-container').parent().css('background-color',errorcolor);
                                }
                                if(($('#quantity'+k).val())!=undefined){
                                    var quantity=$('#quantity'+k).val();
                                    if(isNaN(parseFloat(quantity))||parseFloat(quantity)==0){
                                        $('#quantity'+k).css("background", errorcolor);
                                    }
                                }
                                    var defaultprice=$('#DefualtPrice'+k).val()||0;
                                    switch (defaultprice) {
                                        case 0:
                                            //$('#DefualtPrice'+k).css("background", errorcolor);
                                            $('#select2-DefualtPrice'+k+'-container').parent().css('background-color',errorcolor);
                                            break;
                                    
                                        default:
                                            break;
                                    }
                                
                            }
                            toastrMessage("error","Please insert a valid data on highlighted fields","Error");
                    }
                },
            });
                        }
        }

    });

        $('#proformasavebutton').click(function(){
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('proformasavesale') }}",
                data: formData,
                dataType: "json",
                beforeSend:function(){
                    $('#proformasavebutton').text('Save...');
                    $('#proformasavebutton').prop('disabled',true);
                            },
                success: function (response) {
                    if(response.success){
                        $("#inlineForm").modal('hide');
                        var oTable = $('#salesdatatables').dataTable();
                        oTable.fnDraw(false);
                        $('#proformasavebutton').text('Fail');
                        $('#proformasavebutton').prop('disabled',false);
                    }
                    if(response.errors){
                        if(response.errors.customer){
                            $( '#customer-error' ).html( response.errors.customer[0] );
                            }
                            if(response.errors.paymentType){
                                $( '#paymenttype-error').html( response.errors.paymentType[0] );
                            }
                            if(response.errors.voucherType){
                                $( '#vouchertype-error' ).html( response.errors.voucherType[0] );
                            }
                            if(response.errors.voucherNumber){
                                $( '#vouchernumber-error' ).html( response.errors.voucherNumber[0] );
                            }
                            if(response.errors.date){
                                $( '#date-error' ).html( response.errors.date[0] );
                            }
                            if(response.errors.store){
                                $( '#store-error' ).html( response.errors.store[0] );
                            }
                            if(response.errors.proformaNumber){
                                $('#proformaNumber-error' ).html( response.errors.proformaNumber[0]);
                            }
                    }
                }
            });

        });

    $('#savebuttoncopy').click(function()
            {
                var cust = customer.value;
                var storeval = store.value;
                var voucherTypeVal=voucherType.value;
                var CustomerMRCVal=CustomerMRC.value;
                var hid=$('#id').val();
                var numbercount=$('#numberofItemsLbl').text();
                var numbercounti=$('#numbercounti').val();
                if(numbercount==0)
                {
                    toastrMessage('error',"You should add atleast one item","Error");
                }
            else if(cust=="1")
                {
                toastrMessage('error',"Invalid customer Selection",'Error');
                $( '#customer-error' ).html("Invalid customer Selection");    
                }
            else if(storeval=="1")
                {
                toastrMessage('error',"Invalid Store Selection",'Error');
                $("#myToast").toast('show');
                $( '#store-error' ).html('Invalid Store Selection');
            
                }
                else if(voucherTypeVal=="Fiscal-Receipt" &&  CustomerMRCVal=='')
                {
                toastrMessage('error',"Invalid Mrc Selection",'Error');
                $('#CustomerMRC-error' ).html('For Fiscal Reciept MRC Is Required');
                }
                else
                {
                    if($('#colorCheck6').is(":checked")){ 
                        var voidreason=$('#voidReaon').val()||0;
                        
                        switch (voidreason) {
                            case 0:
                                $('#voidReaon-error').html('Cancel reason is required');
                                break;
                            default:
                                
                                copydatafromhold();
                                break;
                        }
                    }
                    else{
                        copydatafromhold();
                    }
                
                } // end of else
            });
    function copydatafromhold(){
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        $.ajax({
            url:'/saveholdcopy',
            type:'POST',
            data:formData,
                beforeSend: function () {
                    $('#savebuttoncopy').prop('disabled',true);
                    $('#savecopyloadid').addClass('spinner-border spinner-border-sm');
                    $('#savecopysaveid').addClass('sml-25 align-middle').text('Please wait...');
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        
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
                    $('#savebuttoncopy').prop('disabled',false);
                    $('#savecopyloadid').removeClass('spinner-border spinner-border-sm');
                    $('#savecopysaveid').text('Move to sales');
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

            success:function(data) {
                if(data.copydberrors)
                {
                    toastrMessage('error','Whoops there some problem on saving data','Copy-Error');
                }
            if(data.errors){
                
                if(data.errors.voucherNumber){
                    var text=data.errors.voucherNumber[0];
                        text = text.replace("voucher number", "Doc/FS number");
                        $('#vouchernumber-error' ).html(text);
                    
                }
                if(data.errors.date){
                    $('#date-error').html( data.errors.date[0]);
                }
                if(data.errors.store){
                    $('#store-error').html( data.errors.store[0]);
                }
                if(data.errors.paymentType){
                    $('#paymenttype-error').html( data.errors.paymentType[0] );
                }
                if(data.errors.store){
                    $('#store-error').html( data.errors.store[0]);
                }
                if(data.errors.customer){
                    $('#customer-error').html( data.errors.customer[0] );
                }
                if(data.errors.invoiceNo){
                    $('#invoiceNo-error').html( data.errors.invoiceNo[0] );
                }
                
            }
            if(data.valerror){
                        var singleVal='';
                        var loopedVal='';
                        var count='';
                        var len=data['valerror'].length;
                        
                        $.each(data.countItems, function (index, value) { 
                            var count=data.countedval;
                            var inc=index+1;
                            singleVal=value.Code+", "+value.Name+", "+value.SKUNumber;
                            loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                            
                        });
                        toastrMessage('error',"There is no available quantity for "+count+" Item(s) "+loopedVal,'Error');
                    }
            if(data.copySuccess){
                    toastrMessage('success',"Hold sales saved successfully",'Copy');
                    $("#inlineForm").modal('hide');
                    $("#Register")[0].reset();
                    var oTable = $('#salesdatatables').dataTable();
                    oTable.fnDraw(false);
                    var holdTable = $('#holdsalesdatatables').dataTable();
                    holdTable.fnDraw(false);
                    clearance();
            }
                if(data.pendingerrorcopy){
                    var loopedVal='';
                    var errormsg=[];
                    $.each(data.countItems, function( index, value ){
                        var inc=index+1;
                        loopedVal="</br>"+inc+" ) "+value.Code+", "+value.Name+", "+value.SKUNumber;
                        errormsg.push(loopedVal);
                    });
                    toastrMessage('error',"The following item is under retail price, Not possible to sale with wholesale price, Please change item default price  "+data.countedval+"  Items <br>"+errormsg,"Error");
                }
            },
        });
    } 
     // savebuttonhold
        $('#savebuttonhold').click(function(){
            var id=$('#id').val()||0;
            var storeval = store.value;
            var arr = [];
            var found = 0;
            var numofitems=$('#numberofItemsLbl').text()||0;
            $('.eName').each (function() {
                var name=$(this).val();
                    if(arr.includes(name))
                    found++;
                        else
                        arr.push(name);
                            });
                        if(found)
                        {
                            toastrMessage('error','Item name can not duplicate','Duplicate');
                            
                        }
                if(found==0)
                    {
                        if(numofitems==0){
                            toastrMessage('error','You should add atleast one item','Error');
                        }
                        else{
                        if($('#colorCheck7').is(":checked")){ 
                            toastrMessage('info','Can not hold test sales','Information');
                            }
                            else{
                            if($('#colorCheck6').is(":checked")){ 
                            toastrMessage('info','Can not hold Cancel sales','Information');
                            } else{
                                    var registerForm = $("#Register");
                            var formData = registerForm.serialize();
                            $.ajax({
                                url:'/savehold',
                                type:'POST',
                                data:formData,
                                
                                    beforeSend: function () {
                                        $('#savebuttonhold').prop('disabled',true);
                                        $('#holdloadid').addClass('spinner-border spinner-border-sm');
                                        $('#holdsaveid').addClass('sml-25 align-middle').text('Please wait...');
                                        cardSection.block({
                                            message:
                                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                            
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
                                        $('#savebuttonhold').prop('disabled',false);
                                        $('#holdloadid').removeClass('spinner-border spinner-border-sm');
                                        $('#holdsaveid').text('Hold');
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
                                success:function(data) {
                                    if(data.success)
                                    {
                                        if(data.success)
                                        {
                                            toastrMessage('success','Sale Hold Saved Successfully','Hold');
                                            $("#inlineForm").modal('hide');
                                            $("#Register")[0].reset();
                                            var oTable = $('#holdsalesdatatables').dataTable();
                                            oTable.fnDraw(false);
                                            clearance();
                                        }
                                    }
                                    if(data.dberrors)
                                    {
                                        toastrMessage('error','There is some problem please contact your support team','Whoops');
                                    }
                                    if(data.errors)
                                    {
                                        if(data.errors.customer){
                                        $( '#customer-error' ).html( data.errors.customer[0] );
                                }
                                if(data.errors.paymentType){
                                    $( '#paymenttype-error' ).html( data.errors.paymentType[0] );
                                }
                                if(data.errors.voucherType){
                                    $( '#vouchertype-error' ).html( data.errors.voucherType[0]);
                                }
                                if(data.errors.voucherNumber){
                                    $( '#vouchernumber-error' ).html( data.errors.voucherNumber[0]);
                                }
                                if(data.errors.date){
                                    $( '#date-error' ).html( data.errors.date[0]);
                                }
                                if(data.errors.store){
                                    $( '#store-error' ).html( data.errors.store[0] );
                                }
                                    }
                                    if(data.errorv2)
                                    {
                                    
                                        var error_html = '';
                                        for(var count = 0; count < data.errorv2.length; count++)
                                        {
                                        error_html += '<p>'+data.errorv2[count]+'</p>';
                                        }
                                        toastrMessage('error',error_html,'Error');
                                        }
                                },
                            });
                            }
                        }              
            }
        }
        });
        
            var ids=0;
            $("#adds").on('click', function() {
                $('#istrigger').val(0);
                var lastrowcount=$('#dynamicTable tr:last').find('td').eq(14).find('input').val();
                var itemids=$('#itemNameSl'+lastrowcount).val();
                if(itemids!==undefined && itemids===null){
                    $('#select2-itemNameSl'+lastrowcount+'-container').parent().css('background-color',errorcolor);
                    toastrMessage('error',"Please select item from highlighted field","Error");
                }
                else{
                    ++i;
                    ++j;
                    ++m;
                    appendtable(j,m);

                    var sc= $('#salecounti').val();
                    var salestype=$('#salestype').val()||0;
                    if(parseInt(salestype)==1||parseInt(salestype)==0){
                        $('.vatproperty').show();
                        }
                        else if(parseInt(salestype)==2){
                            $('.vatproperty').hide();
                        }

                    $('.common').val(sc);
                    renumberRows();
                    var sroreidvar = $('#store').val()||0;
                    $('.storeappend').val(sroreidvar);
                    var options = $("#hiddenitem > option").clone();
                    var options2 = '<option selected disabled value=""></option>';
                    $('#itemNameSl'+m).append(options);
                    $("#itemNameSl"+m+" option[title!='"+sroreidvar+"']").remove();
                    $('#itemNameSl'+m).append(options2);    
                    for(var k=1;k<=m;k++){
                        if(($('#itemNameSl'+k).val())!=undefined){
                            var selectedval=$('#itemNameSl'+k).val();
                            $("#itemNameSl"+m+" option[value='"+selectedval+"']").remove();   
                        }
                    }
                    $('#itemNameSl'+m).select2({
                        placeholder: "Select Item here",
                    });
                    $('#select2-itemNameSl'+lastrowcount+'-container').parent().css('background-color',"white");
                }
                
                
        });
        $(document).on('click', '.remove-tr', function(){
            --i;
            --j;
            $(this).parents('tr').remove();
            $("#hidewithold" ).prop( "checked", false );
            $('#adds').prop('disabled', false);
            CalculateGrandTotal();
            renumberRows();
            
    });
    function renumberRows()
    {
        var ind;
        $('#dynamicTable tr').each(function(index, el)
        {
            $(this).children('td').first().text(index++);
            $('#numberofItemsLbl').html(index-1);
            $('#numbercounti').val(index-1);
            ind=index-1;
            j=ind;
        });
        switch (ind) {
            case 0:
                $('#pricetable').hide();
                break;
            default:
                $('#pricetable').show();
                break;
        }
    }

    function appendtable(j,m){
                $("#dynamicTable tbody").append('<tr id="row'+j+'" class="dynamic-added">'+
                '<td style="text-align:center;">'+j+'</td>'+
                '<td style="width: 20%;"><select id="itemNameSl'+m+'" class="select2 form-control form-control-lg eName" onchange="itemVal(this)" name="row['+m+'][ItemId]"></select></td>'+
                '<td style="width:8%"><select id="uom'+m+'" class="select2 form-control uom" onchange="uomVal(this)" name="row['+m+'][uom]"></select></td>'+
                '<td><input type="text" name="row['+m+'][AvQuantity]" id="AvQuantity'+m+'" class="AvQuantity form-control" ondblclick="AvQuantityActive(this)";  readonly/><input type="hidden" name="row['+m+'][AvQuantityh]" id="AvQuantityh" class="AvQuantityh form-control"  readonly/></td>'+
                '<td><input type="text" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" class="quantity form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" readonly/></td>'+
                '<td id="editptypetdd" style="width: 10%;"><select id="DefualtPrice'+m+'" class="select2 form-control Dprice" onchange="DefualPriceChange(this)" name="row['+m+'][Dprice]"></select></td>'+
                '<td style="width:8%"><input type="text" name="row['+m+'][UnitPrice]" placeholder="Unit Cost" id="unitprice'+m+'" class="unitprice form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" readonly  @can('UnitPrice-Active') ondblclick="unitpriceActive(this)"; @endcan </td>'+
                '<td><input type="text" name="row['+m+'][Discount]" placeholder="Enter your discount" class="form-control discount" onkeyup="Calculatediscount(this)" onkeypress="return ValidateNum(event);" readonly @can('sales-discount') ondblclick="discountActive(this)"; @endcan/></td>'+
                '<td><input type="text" name="row['+m+'][BeforeTaxPrice]" id="BeforeTaxPrice'+m+'" class="beforetax form-control"  style="font-weight:bold;" readonly/></td>'+
                '<td class="vatproperty"><input type="text" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" class="taxamount form-control"  style="font-weight:bold;" readonly/></td>'+
                '<td class="vatproperty"><input type="text" name="row['+m+'][TotalPrice]" id="total'+m+'" class="total form-control"  style="font-weight:bold;" readonly/>'+
                '<input type="hidden" name="row['+m+'][serialNumber]" id="serialnumber'+m+'" class="serialnumber form-control"  style="font-weight:bold;" readonly/>'+
                '<input type="hidden" name="incrementval" id="incrementval" class="incrementval form-control"  style="font-weight:bold;" value="'+m+'" readonly/>'+
                '<input type="hidden" name="row['+m+'][serialNo]" id="serialNo'+m+'" class="serialNo form-control"  style="font-weight:bold;" readonly/>'+
                '<input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" class="RequireSerialNumber form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" class="RequireExpireDate form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][wholesaleflag]" id="wholesaleflag'+m+'" class="wholesaleflag form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][avaliableAllquantity]" id="avaliableAllquantity'+m+'" class="avaliableAllquantity form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][minimumstock]" id="minimumstock'+m+'" class="minimumstock form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][checkependingQauntity]" id="checkependingQauntity'+m+'" class="checkependingQauntity form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][wholesaleminamount]" id="wholesaleminamount'+m+'" class="wholesaleminamount form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][StoreId]" id="storeappend'+m+'" class="storeappend form-control" readonly/>'+
                '<input type="hidden" name="row['+m+'][Common]" id="common'+m+'" class="common form-control" readonly/>'+
                '<input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'" class="TransactionType form-control" value="Sales" readonly/>'+
                '<input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" value="Goods" readonly/>'+
                '<input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" class="DefaultUOMId form-control" value="1" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" class="NewUOMId form-control" value="1" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount'+m+'" class="ConversionAmount form-control" value="1" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" class="ConvertedQuantity form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][isaledit]" id="isaledit'+m+'" value="0" class="isaledit form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][mainPrice]" id="mainPrice'+m+'" class="mainPrice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][maxCost]" id="maxCost'+m+'" class="maxCost form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][retailprice]" id="retailprice'+m+'" class="retailprice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][wholesaleprice]" id="wholesaleprice'+m+'" class="wholesaleprice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][RetailerPrice]" id="retailerPrice'+m+'" class="retailerPrice form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][Wholeseller]" id="wholesellerPrice'+m+'" class="wholesellerPrice form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][averagecost]" id="averagecost'+m+'" class="averagecost form-control" value="0" readonly="true" style="font-weight:bold;"/></td>'+
                '<td style="display:none;"><input type="hidden" name="row['+m+'][DiscountAmount]" id="discountamount'+m+'" class="discountamount form-control" readonly="true" value="0" style="font-weight:bold;"/></td>'+
                '<td style="display:none;"><button type="button" class="btn btn-info btn-sm addsernum" style="display:none;" onclick="addserialnumber(this)"><i class="fa fa-plus" aria-hidden="true"></i></button></td>'+
                '<td style="width:6%;text-align:center;background-color:#efefef;"><a type="button" class="" id="viemiteminfo'+m+'" onmouseover="viewiteminformation(this)"><i class="fa-solid fa-info fa-lg" style="color: #00cfe8;"></i></a><button type="button" class="btn btn-lignt btn-sm remove-tr"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></button></td>'+
                '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                '</tr>');
    }
    function viewiteminformation(ele) {
        var value= $(ele).closest('tr').find('.vals').val()||0;
        var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val()||0;
        var retailprice=$(ele).closest('tr').find('.retailprice').val()||0;
        var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val()||0;
        var minimumstock=$(ele).closest('tr').find('.minimumstock').val()||0;
        var maxcostvalue=$(ele).closest('tr').find('.maxCost').val()||0;
        var averagecostvalue=$(ele).closest('tr').find('.averagecost').val()||0;
        var AllAvailableQuantity=$(ele).closest('tr').find('.avaliableAllquantity').val()||0;
        var checkependingQauntity=$(ele).closest('tr').find('.checkependingQauntity').val()||0;
        var cosetype=$('#costType').val();
        var cost=cosetype==0?maxcostvalue:averagecostvalue;
        var maxquantity=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity)-parseFloat(minimumstock);
        var totalq=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity);
        var retailpriceav=0;
        var wholesalepriceav=0;
        cost=cost/1.15;
        if(parseFloat(maxquantity)>=0){
            maxquantity=maxquantity;
        } else{
            maxquantity=0;
        }
        if(parseFloat(retailprice)>0){
                if(parseFloat(retailprice)>=parseFloat(cost)){
                    if(parseFloat(totalq)<=0){
                        retailprice="<p style='text-decoration:line-through;text-decoration-color:red;'>"+retailprice+"</p>";
                    } else{
                        retailpriceav=(retailprice*1.15).toFixed(2);
                        retailprice=numformat(retailprice);
                        retailpriceav=numformat(retailpriceav);
                    }
                    
                } else{
                    retailprice='<span class="badge badge-light-danger">unc</span>';
                    retailpriceav='<span class="badge badge-light-danger">unc</span>';
                }
            $('#popoveretailpricediv').show();
            $('#popoveretailpriceavdiv').show();
        } 
        else{
            retailprice='';
            retailpriceav='';
            $('#popoveretailpricediv').hide();
            $('#popoveretailpriceavdiv').hide();
        }
        if(parseFloat(wholesaleprice)>0){
            if(parseFloat(wholesaleprice)>=parseFloat(cost)){
                if(parseFloat(totalq)<parseFloat(minimumstock)||parseFloat(maxquantity)<parseFloat(minAmount) || parseFloat(totalq)<parseFloat(minAmount)){
                    wholesaleprice="<p style='text-decoration:line-through;text-decoration-color:red;'>"+wholesaleprice+"</p>";
                    maxquantity="<p style='text-decoration:line-through;text-decoration-color:red;'>"+maxquantity+"</p>";
                    minAmount='<p style="text-decoration:line-through;text-decoration-color:red;">'+minAmount+'</p>';
                } else{
                    wholesalepriceav=(wholesaleprice*1.15).toFixed(2);
                    wholesaleprice=numformat(wholesaleprice);
                    wholesalepriceav=numformat(wholesalepriceav);
                    maxquantity=numformat(maxquantity);
                    minAmount=numformat(minAmount);
                }
                $('#popoverwholesalepricediv').show();
                $('#popoverwholesalepriceavdiv').show();
                $('#popovereminqtydiv').show();
                $('#popoveremaxqtydiv').show();
            } else{
                wholesaleprice='<span class="badge badge-light-danger">unc</span>';
                wholesalepriceav='<span class="badge badge-light-danger">unc</span>';
                $('#popoverwholesalepricediv').show();
                $('#popoverwholesalepriceavdiv').show();
                $('#popovereminqtydiv').show();
                $('#popoveremaxqtydiv').show();
            }
        } else{
            wholesaleprice='';
            wholesalepriceav='';
            $('#popoverwholesalepricediv').hide();
            $('#popoverwholesalepriceavdiv').hide();
            $('#popovereminqtydiv').hide();
            $('#popoveremaxqtydiv').hide();
        }
        $('#popoveretailprice').html(retailprice);
        $('#popoveretailpriceav').html(retailpriceav);
        $('#popoverwholesaleprice').html(wholesaleprice);
        $('#popoverwholesalepriceav').html(wholesalepriceav);
        $('#popovereminqty').html(minAmount);
        $('#popoveremaxqty').html(maxquantity);
        $('#viemiteminfo'+value).popover({
                trigger: "hover",
                title: 'Item Information',
                width:'1000px',
                container: "body",
                sanitize: false,
                html: true,
                content: function () {
                    return $('#myPopoverContent').html();
                }
            });
    }
    function discountActive(ele){
        $(ele).closest('tr').find('.discount').prop("readonly", false);
    }
    function AvQuantityActive(ele){
        $(ele).closest('tr').find('.AvQuantity').prop("readonly", true);
    }

function unitpriceActive(ele){
    $(ele).closest('tr').find('.unitprice').prop("readonly", false);
    
    }
//Start UOM Change
function uomVal(ele)
{
    var uomnewval = $(ele).closest('tr').find('.uom').val();
    var UnitpriceVal= $(ele).closest('tr').find('.unitprice').val();
    var mainpriceval= $(ele).closest('tr').find('.mainPrice').val();
    var quantityOnhand=$(ele).closest('tr').find('.AvQuantity').val();
    var quantityOnhandh=$(ele).closest('tr').find('.AvQuantityh').val();

    $(ele).closest('tr').find('.NewUOMId').val(uomnewval);
    var uomdefval = $(ele).closest('tr').find('.DefaultUOMId').val();
    if(parseFloat(uomnewval)==parseFloat(uomdefval))
    {
        $(ele).closest('tr').find('.ConversionAmount').val("1");
        $(ele).closest('tr').find('.unitprice').val(mainpriceval);
        $(ele).closest('tr').find('.AvQuantity').val(quantityOnhandh);
    }
    else if(parseFloat(uomnewval)!=parseFloat(uomdefval))
    {
        var registerForm = $("#Register");
        var formData = registerForm.serialize();
        if(uomnewval!=null)
        {
            $.ajax({
            url:'getsaleUOMAmount/'+uomdefval+"/"+uomnewval,
            type:'DELETE',
            data:formData,
            success:function(data)
            {
                if(data.sid)
                {
                    var amount=data['sid'];
                    $(ele).closest('tr').find('.ConversionAmount').val(amount);
                    var Result= mainpriceval/amount;
                    var onhandResult=quantityOnhandh/amount;
                    $(ele).closest('tr').find('.unitprice').val(Result);
                    $(ele).closest('tr').find('.AvQuantity').val(onhandResult);


                }
            },
        });

        }

    }
    $(ele).closest('tr').find('.quantity').val("");
    $(ele).closest('tr').find('.ConvertedQuantity').val("");
}
//End UOM change
function rst()
{
            $('#witholdingAmntLbl').html("0");
            $('#vatAmntLbl').html("0");
            $('#witholdingAmntin').val("0");
            $('#vatAmntin').val("0");
            $('#netpayLbl').html("0");
            $('#netpayin').val("0");
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $("#vatTr").hide();
            $("#hidewitholdTr").hide();
            $('#grandtotalLbl').html('0');
            $('#subtotalLbl').html('0');
            $('#taxLbl').html('0');
            $('#discountamountLbl').html('0');
            $('#discountamountextLbl').html('0');
            $('#subtotali').val('0');
            $('#taxi').val('0');
            $('#grandtotali').val('0');
            $('#discountamountli').val('0');
            $('#discountpercenti').val('0');
}
function rex(ele)
{
  // alert('clicked');
}
    function DefualPriceChange(ele){
        var defprice= $(ele).closest('tr').find('.Dprice').val();
        var retialprice=$(ele).closest('tr').find('.retailprice').val();
        var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val();
        var maxcostvalue=$(ele).closest('tr').find('.maxCost').val()||0;
        var averagecostvalue=$(ele).closest('tr').find('.averagecost').val()||0;
        var cosetype=$('#costType').val();
        var cost=cosetype==0?maxcostvalue:averagecostvalue;
        switch (defprice) {
            case 'Rp':
                    if(parseFloat(cost)>parseFloat(retialprice)){
                        toastrMessage('error','Unable to change the retail price type. because the item selling price is less than the cost. Please update the selling price','Error');
                        stayonwholesaleprice(ele);
                    } else{
                        defaultpricechangetoretails(ele);
                    }
                break;
                    case 'Ws':
                    if(parseFloat(cost)>parseFloat(wholesaleprice)){
                        toastrMessage('error','Unable to change the whole sale price type. because the item selling price is less than the cost. Please update the selling price','Error');
                        stayonretailprice(ele);
                    } else{
                        defaultpricechangetowholesales(ele);
                    }
                    break;
            default:
                break;
        }
    }
function defaultpricechangetowholesales(ele){
        var retialprice=$(ele).closest('tr').find('.retailprice').val();
        var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val();
        var availableq = $(ele).closest('tr').find('.AvQuantity').val();
        var quantity = $(ele).closest('tr').find('.quantity').val();
        var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val();
        var AllAvailableQuantity= $(ele).closest('tr').find('.avaliableAllquantity').val();
        var allpendingQuantity=$(ele).closest('tr').find('.checkependingQauntity').val();
        var minimumstock=$(ele).closest('tr').find('.minimumstock').val();
        var defualtprice=$('#cdefaultPrice').text();
        var switchedvalue=$('#customSwitch10value').val();
        var msgprefix=switchedvalue==1?'This customer wholesale default price is expired!':'';
        var taxpercent=15;
        var avaliablebuyQuantity=parseFloat(AllAvailableQuantity)-parseFloat(allpendingQuantity)-parseFloat(minimumstock);
        var buyquantiy=avaliablebuyQuantity>0?avaliablebuyQuantity:0;
        var confirmbool = true;
        var paymentype=$('#paymentType').val();
        var additionpercent=$('#creditsalesadditionalpercent').text();
        var maxcostvalue=$(ele).closest('tr').find('.maxCost').val()||0;
        var averagecostvalue=$(ele).closest('tr').find('.averagecost').val()||0;
        var cosetype=$('#costType').val();
        var maxcost=cosetype==0?maxcostvalue:averagecostvalue;
        var unitprice=0;
        var total=0;
        var taxamount=0;
        var linetotal=0;
        var remainQuantity=0;
        switch (paymentype) {
            case "Credit":
                unitprice=(parseFloat(wholesaleprice)+parseFloat(wholesaleprice)*parseFloat(additionpercent)/100).toFixed(2);
                break;
            default:
                unitprice=wholesaleprice;
                break;
        }
            remainQuantity=parseFloat(AllAvailableQuantity)-parseFloat(allpendingQuantity)-parseFloat(quantity);
            if(parseFloat(quantity)<parseFloat(minAmount)){
                    $msg='<b><p style="color:red;">'+msgprefix+"</b></p> This item does not meet the whole sale minimum quantity. The minimum quantity is "+minAmount+". Are you sure do you want  change to wholesale price?";
                    wholesaleflag=1;
                    confirmbool=true;
            }
            else{
                if(parseFloat(remainQuantity)<parseFloat(minimumstock)){
                    if(parseFloat(buyquantiy)>=parseFloat(minAmount)){
                        $msg='<b><p style="color:red;">'+msgprefix+"</b></p> You can't sell this amount of quantity at wholesale price possible to sell only <b>"+buyquantiy+"</b> quantity with wholesale price. </br> <b><p style='color:red;'>The selling price is immidiatelly changed to retail price</p></b> ";
                        wholesaleflag=1;
                        confirmbool=false;
                    }
                    else{
                        $msg='<b><p style="color:red;">'+msgprefix+"</b></p> This item is under retail price, Are You Sure do you want change to wholesale price?";
                        wholesaleflag=1;
                        confirmbool=true;
                    }
                }
                else{
                    $msg=  $msg='<b><p style="color:red;">'+msgprefix+"</b></p> Are you sure do you want change to wholesale price?";
                    wholesaleflag=1;
                }
            }
            switch (confirmbool) {
                case true:
                    convertowholesaleprice(ele);
                    break;
                default:
                    swal.fire({
                            position: 'top-end',
                            title:"Notice",
                            icon: 'info',
                            html:$msg,
                            showConfirmButton: false,
                            timer:10000
                        })
                        toastrMessage('info',$msg,'Info');
                        
                        $(ele).closest('tr').find('.Dprice').empty();
                        var option = "<option selected value='Rp'>Rp</option><option value='Ws'>Ws</option>";
                        $(ele).closest('tr').find('.Dprice').append(option);
                        $(ele).closest('tr').find('.Dprice').select2();
                    break;
            }
}
function convertowholesaleprice(ele){
    var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val();
    var retialprice=$(ele).closest('tr').find('.retailprice').val();
    var quantity = $(ele).closest('tr').find('.quantity').val();
    var paymentype=$('#paymentType').val();
    var taxpercent=15;
    var unitprice=0;
    var additionpercent=$('#creditsalesadditionalpercent').text();
    swal.fire({
        title: "Notice",
        icon: 'info',
        html: $msg,
        type: "warning",
        showCancelButton: !0,
        allowOutsideClick: false,
        cancelButtonText: "Cancel",
        confirmButtonClass: "btn-info",
        cancelButtonClass: "btn-danger",
        confirmButtonText: "Change",
        showConfirmButton: true,
        }).then(function (e) {
        if (e.value === true) {
                switch (paymentype) {
                    case 'Credit':
                        unitprice=(parseFloat(wholesaleprice)+parseFloat(wholesaleprice)*parseFloat(additionpercent)/100).toFixed(2);
                        break;
                    default:
                        unitprice=wholesaleprice;
                        break;
                }
                total = parseFloat(unitprice) * parseFloat(quantity);
                taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
                linetotal=parseFloat(total)+parseFloat(taxamount);
                $(ele).closest('tr').find('.unitprice').val(unitprice);
                $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
                $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
                $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));
                CalculateGrandTotal();
                toastrMessage('success','The price is successfully changed to wholesale price','Done');
        } else {
            e.dismiss;
            $(ele).closest('tr').find('.Dprice').empty();
            var option = "<option selected value='Rp'>Rp</option><option value='Ws'>Ws</option>";
            $(ele).closest('tr').find('.Dprice').append(option);
            $(ele).closest('tr').find('.Dprice').select2();
        }
    }, function (dismiss) {
        return false;
    })
}
function defaultpricechangetoretails(ele) {
        var switchedvalue=$('#customSwitch10value').val();
        var msgprefix=switchedvalue==1?'This customer wholesale default price is expired!':'';
        $msg='<b><p style="color:red;">'+msgprefix+"</b></p> Are you sure do you want change to retail price";
        swal.fire({
            title: "Notice",
            icon: 'info',
            html: $msg,
            type: "warning",
            showCancelButton: !0,
            allowOutsideClick: false,
            cancelButtonText: "Cancel",
            confirmButtonClass: "btn-info",
            cancelButtonClass: "btn-danger",
            confirmButtonText: "Change",
            }).then(function (e) {
            if (e.value === true) {
                    convertoretailprice(ele)
                    toastrMessage('success','The price is successfully changed to retail price','Done');
            } else {
                e.dismiss;
                stayonwholesaleprice(ele);
            }
        }, function (dismiss) {
            return false;
        })
}
function convertoretailprice(ele) {
    var retialprice=$(ele).closest('tr').find('.retailprice').val();
    var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val();
    var availableq = $(ele).closest('tr').find('.AvQuantity').val();
    var quantity = $(ele).closest('tr').find('.quantity').val();
    var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val();
    var AllAvailableQuantity= $(ele).closest('tr').find('.avaliableAllquantity').val();
    var allpendingQuantity=$(ele).closest('tr').find('.checkependingQauntity').val();
    var minimumstock=$(ele).closest('tr').find('.minimumstock').val();
    var defualtprice=$('#cdefaultPrice').text();
    var avaliablebuyQuantity=parseFloat(AllAvailableQuantity)-parseFloat(allpendingQuantity)-parseFloat(minimumstock);
    var buyquantiy=avaliablebuyQuantity>0?avaliablebuyQuantity:0;
    var confirmbool = true;
    var paymentype=$('#paymentType').val();
    var additionpercent=$('#creditsalesadditionalpercent').text();
    var maxcostvalue=$(ele).closest('tr').find('.maxCost').val()||0;
    var averagecostvalue=$(ele).closest('tr').find('.averagecost').val()||0;
    var cosetype=$('#costType').val();
    var maxcost=cosetype==0?maxcostvalue:averagecostvalue;
    var unitprice=0;
    var total=0;
    var taxamount=0;
    var linetotal=0;
    var taxpercent=15;
    switch (paymentype) {
        case "Credit":
            unitprice=(parseFloat(retialprice)+parseFloat(retialprice)*parseFloat(additionpercent)/100).toFixed(2);
            break;
        default:
            unitprice=retialprice;
            break;
    }
    option = "<option selected value='Rp'>Rp</option><option value='Ws'>Ws</option>"; 
    total = parseFloat(unitprice) * parseFloat(quantity);
    taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
    linetotal=parseFloat(total)+parseFloat(taxamount);
    $(ele).closest('tr').find('.unitprice').val(unitprice);
    $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
    $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
    $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));
    $(ele).closest('tr').find('.Dprice').empty();
    $(ele).closest('tr').find('.Dprice').append(option);
    $(ele).closest('tr').find('.Dprice').select2();
    CalculateGrandTotal();
}
function stayonretailprice(ele){
    option = "<option selected value='Rp'>Rp</option><option value='Ws'>Ws</option>"; 
    $(ele).closest('tr').find('.Dprice').empty();
    $(ele).closest('tr').find('.Dprice').append(option);
    $(ele).closest('tr').find('.Dprice').select2();
}
function stayonwholesaleprice(ele) {
    option = "<option selected value='Ws'>Ws</option><option value='Rp'>Rp</option>"; 
    $(ele).closest('tr').find('.Dprice').empty();
    $(ele).closest('tr').find('.Dprice').append(option);
    $(ele).closest('tr').find('.Dprice').select2();
}
function CalculateTotal(ele) {
        var availableq = $(ele).closest('tr').find('.AvQuantity').val()||0; //qty on hand
        var quantity = $(ele).closest('tr').find('.quantity').val()||0;
        var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val()||0;
        var retailprice=$(ele).closest('tr').find('.retailprice').val()||0;
        var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val()||0;
        var minimumstock=$(ele).closest('tr').find('.minimumstock').val()||0;
        var AllAvailableQuantity=$(ele).closest('tr').find('.avaliableAllquantity').val()||0;
        var checkependingQauntity=$(ele).closest('tr').find('.checkependingQauntity').val()||0;
        var reqiuireserial=$(ele).closest('tr').find('.RequireSerialNumber').val()||0;
        var requireexpire=$(ele).closest('tr').find('.RequireExpireDate').val()||0;
        var maxcostvalue=$(ele).closest('tr').find('.maxCost').val()||0;
        var averagecostvalue=$(ele).closest('tr').find('.averagecost').val()||0;
        var defualtprice=$('#cdefaultPrice').text();
        var switchedvalue=$('#customSwitch10value').val();
        var cosetype=$('#costType').val();
        var maxcost=cosetype==0?maxcostvalue:averagecostvalue;
        $("#hidewithold" ).prop( "checked", false );
        var inputid = ele.getAttribute('id');
        var uniquevalue=$(ele).closest('tr').find('.vals ').val();
        var taxpercent=0;
        if(reqiuireserial=="Not-Require" && requireexpire=="Not-Require"){
                $(ele).closest('tr').find('.serialNo').val(quantity);
            }
            if(inputid=='quantity'+uniquevalue)
            {
                $('#quantity'+uniquevalue).css("background", "white");
                var paymentype=$('#paymentType').val();
                var additionpercent=$('#creditsalesadditionalpercent').text();
                var avaliableStock=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity); // AVAL
                var maxquantity=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity)-parseFloat(minimumstock); 
                var differanceQuantity=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity)-parseFloat(quantity);
                var avaliablebuyQuantity=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity)-parseFloat(minimumstock); // this is maximim to sale in wholesale
                var buyquantiy=avaliablebuyQuantity>0?avaliablebuyQuantity:0;
                switch (paymentype) {
                        case 'Credit':
                            retailprice=(parseFloat(retailprice)+parseFloat(retailprice)*parseFloat(additionpercent)/100).toFixed(2);
                            wholesaleprice=(parseFloat(wholesaleprice)+parseFloat(wholesaleprice)*parseFloat(additionpercent)/100).toFixed(2);
                            break;
                        default:
                            retailprice=retailprice;
                            wholesaleprice=wholesaleprice;
                            break;
                    }
                if(defualtprice=='Retail' || defualtprice=="Wholesale Expire"){
                    if($('#colorCheck7').is(":checked"))
                                {
                                    $(ele).closest('tr').find('.unitprice').val('');
                                    $(ele).closest('tr').find('.unitprice').prop("readonly", false);
                                }
                                else{
                                        switch(retailprice){
                                            case '0.00':
                                                    $(ele).closest('tr').find('.unitprice').val("0.00");
                                                    $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                    $(ele).closest('tr').find('.Dprice').empty();
                                                    $(ele).closest('tr').find('.Dprice').select2();
                                                    toastrMessage('error','This item has no selling price.Please update the selling price','Error');
                                                break;
                                            default:
                                                if(parseFloat(quantity)>parseFloat(availableq)){
                                                    $(ele).closest('tr').find('.Dprice').empty();
                                                    toastrMessage('error','There is no available quantity','Error');
                                                    $(ele).closest('tr').find('.quantity').val('');
                                                    $(ele).closest('tr').find('.Dprice').val('');
                                                    $("#hidewithold" ).prop( "checked", false );
                                                }
                                                else{
                                                        if(parseFloat(maxcost)>parseFloat(retailprice)){
                                                            $(ele).closest('tr').find('.unitprice').val("0.00");
                                                            $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            toastrMessage('error','This item selling price is less than the cost. Please update the selling price','Error');
                                                        } else{
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            var option = "<option value='Rp'>Rp</option>";
                                                            $(ele).closest('tr').find('.Dprice').append(option);
                                                            $(ele).closest('tr').find('.Dprice').select2();
                                                            $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                            $(ele).closest('tr').find('.mainPrice').val(retailprice);
                                                            if(switchedvalue==2){
                                                                $(ele).closest('tr').find('.Dprice').empty();
                                                                if(parseFloat(quantity)<parseFloat(minAmount)){
                                                                    var option = "<option value='Rp'>Rp</option>";
                                                                }
                                                                else{
                                                                    if(parseFloat(avaliableStock)>parseFloat(minAmount)){
                                                                    if(parseFloat(maxquantity)>0){
                                                                        switch(wholesaleprice){
                                                                            case '0.00':
                                                                                    var option = "<option value='Rp'>Rp</option>";
                                                                                break;
                                                                            default:
                                                                                if(parseFloat(maxquantity)<parseFloat(minAmount)){
                                                                                    var option = "<option value='Rp'>Rp</option>";
                                                                                }else{
                                                                                    var option = "<option value='Rp'>Rp</option>@can('Price-Switch')<option value='Ws'>Ws</option>@endcan";
                                                                                }
                                                                                
                                                                        }
                                                                        
                                                                    }
                                                                    else{
                                                                        var option = "<option value='Rp'>Rp</option>";
                                                                    }
                                                                }
                                                                else{
                                                                    var option = "<option value='Rp'>Rp</option>";
                                                                }
                                                                }
                                                                $(ele).closest('tr').find('.Dprice').append(option);
                                                                $(ele).closest('tr').find('.Dprice').select2();
                                                                $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                                $(ele).closest('tr').find('.mainPrice').val(retailprice);
                                                        }
                                                    }
                                                }
                                        }
                                        
                                        
                                }
                
                }
                else{ // acta as wholesale customer
                    if($('#colorCheck7').is(":checked"))
                                {
                                    $(ele).closest('tr').find('.unitprice').val('');
                                    $(ele).closest('tr').find('.unitprice').prop("readonly", false);
                                }
                                else{
                                        if(parseFloat(quantity)>parseFloat(availableq)){
                                            $(ele).closest('tr').find('.Dprice').empty();
                                            toastrMessage('error','There is no available quantity','Error');
                                            $(ele).closest('tr').find('.quantity').val('');
                                            $(ele).closest('tr').find('.Dprice').empty();
                                            $("#hidewithold" ).prop( "checked", false );
                                        } 
                                        else{
                                            
                                                if(parseFloat(wholesaleprice)==0 && parseFloat(retailprice)==0){
                                                        $(ele).closest('tr').find('.unitprice').val("0.00");
                                                        $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                        $(ele).closest('tr').find('.Dprice').empty();
                                                        toastrMessage('error','This item has no selling price. Please update the selling price','Error');
                                                }
                                                else if(parseFloat(wholesaleprice)==0 && parseFloat(retailprice)>0){
                                                if(parseFloat(maxcost)>parseFloat(retailprice)){
                                                    $(ele).closest('tr').find('.Dprice').empty();
                                                    $(ele).closest('tr').find('.unitprice').val("0.00");
                                                    $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                    toastrMessage('error','This item selling price is less than the cost. Please update the selling price','Error');
                                                } else{
                                                        if(parseFloat(maxcost)>parseFloat(retailprice)){
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            $(ele).closest('tr').find('.unitprice').val("0.00");
                                                            $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                            toastrMessage('error','This item selling price is less than the cost. Please update the selling price','Error');
                                                        } else{
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            var option = "<option value='Rp'>Rp</option>";
                                                            $(ele).closest('tr').find('.Dprice').append(option);
                                                            $(ele).closest('tr').find('.Dprice').select2();
                                                            $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                            $(ele).closest('tr').find('.mainPrice').val(retailprice);
                                                        }
                                                        
                                                }
                                                }else{
                                                if(parseFloat(quantity)<parseFloat(minAmount)){
                                                        if(parseFloat(maxcost)>parseFloat(retailprice)){
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            $(ele).closest('tr').find('.unitprice').val("0.00");
                                                            $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                            toastrMessage('error','This item selling price is less than the cost. Please update the selling price','Error');
                                                        }
                                                        else{
                                                            $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                            $(ele).closest('tr').find('.Dprice').empty();
                                                            var option = "<option selected value='Rp'>Rp</option>";
                                                            $(ele).closest('tr').find('.Dprice').append(option);
                                                            $(ele).closest('tr').find('.Dprice').select2();
                                                        }
                                                    
                                                }
                                                else{
                                                    if(!isNaN(maxquantity)){
                                                        
                                                        if(parseFloat(maxquantity)<parseFloat(minAmount)){
                                                            
                                                                    $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                                    $(ele).closest('tr').find('.Dprice').empty();
                                                                    var option = "<option selected value='Rp'>Rp</option>";
                                                                    $(ele).closest('tr').find('.Dprice').append(option);
                                                                    $(ele).closest('tr').find('.Dprice').select2();
                                                        }
                                                    else{
                                                        if(parseFloat(differanceQuantity)<parseFloat(minimumstock)){
                                                                
                                                                $(ele).closest('tr').find('.unitprice').val(retailprice);
                                                                $(ele).closest('tr').find('.Dprice').empty();
                                                                var option = "<option value='Rp'>Rp</option>";
                                                                $(ele).closest('tr').find('.Dprice').append(option);
                                                                $(ele).closest('tr').find('.Dprice').select2();
                                                                
                                                                if(parseFloat(buyquantiy)>=parseFloat(minAmount)){
                                                                    swal.fire({
                                                                    position: 'top-end',
                                                                    title:"Notice",
                                                                    icon: 'info',
                                                                    html: 'You can not sell this amount of quantity with wholesale price</br> possible to sell only <b>('+buyquantiy+')</b> quantity with wholesale price</br> <b><p style="color:red;">The selling price is immidiatelly changed to retail price</p></b>',
                                                                    showConfirmButton: false,
                                                                    timer:10000
                                                                })
                                                                }
                                                        
                                                        }
                                                        else{
                                                            var option='';
                                                            var unitprice=0;
                                                            if(parseFloat(maxcost)>parseFloat(wholesaleprice)){
                                                                if(parseFloat(maxcost)>parseFloat(retailprice)){
                                                                    $(ele).closest('tr').find('.unitprice').val("0.00");
                                                                    $(ele).closest('tr').find('.mainPrice').val("0.00");
                                                                    toastrMessage('error','This item selling price is less than the cost. Please update the selling price','Error');
                                                                } else{
                                                                    unitprice=retailprice; 
                                                                    option = "<option selected value='Rp'>Rp</option>";
                                                                }
                                                            
                                                            } else{
                                                                unitprice=wholesaleprice;
                                                                option = "<option selected value='Ws'>Ws</option><option value='Rp'>Rp</option>"; 
                                                            }
                                                            
                                                                $(ele).closest('tr').find('.unitprice').val(unitprice);
                                                                $(ele).closest('tr').find('.Dprice').empty();
                                                                $(ele).closest('tr').find('.Dprice').append(option);
                                                                $(ele).closest('tr').find('.Dprice').select2();
                                                            
                                                        }
                                                    }
                                                }
                                            
                                            }
                                        }
                                    }
                                    
                            }
                            
                }
            }
            if(inputid=='unitprice'+uniquevalue)
            {
                
                $(ele).closest('tr').find('.Dprice').empty();
                var option = "<option value='Type'>Type</option>";
                $(ele).closest('tr').find('.Dprice').append(option);
                $(ele).closest('tr').find('.Dprice').select2();
            }
        if(parseFloat(quantity)==0)
        {
            $(ele).closest('tr').find('.quantity').val('');
            $(ele).closest('tr').find('.unitprice').val('');
            $(ele).closest('tr').find('.mainPrice').val('');
            $(ele).closest('tr').find('.Dprice').empty();
            $(ele).closest('tr').find('.Dprice').select2();
            $(ele).closest('tr').find('.discount').prop("readonly", true);
        }
        if(quantity.length===0)
        {
            $(ele).closest('tr').find('.Dprice').empty();
            $(ele).closest('tr').find('.Dprice').select2();
            $(ele).closest('tr').find('.unitprice').val('');
            $(ele).closest('tr').find('.mainPrice').val('');
            $(ele).closest('tr').find('.discount').prop("readonly", true);
        }
        var salestype=$('#salestype').val()||0;
        switch (salestype) {
            case '1':
                taxpercent=15;
                break;
        
            default:
                taxpercent=0;
                break;
        }
        
        var unitprice = $(ele).closest('tr').find('.unitprice').val();
        var quantity = $(ele).closest('tr').find('.quantity').val();
        $(ele).closest('tr').find('.discount').val('');
        $(ele).closest('tr').find('.discountamount').val('0');
        unitprice = unitprice == '' ? 0 : unitprice;
        quantity = quantity == '' ? 0 : quantity;
        if (!isNaN(unitprice) && !isNaN(quantity)) {
            var total = parseFloat(unitprice) * parseFloat(quantity);
            var taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
            var linetotal=parseFloat(total)+parseFloat(taxamount);
            $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
            $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
            $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));
        }
        var defuom=$(ele).closest('tr').find('.DefaultUOMId').val();
        var newuom=$(ele).closest('tr').find('.NewUOMId').val();
        var convamount=$(ele).closest('tr').find('.ConversionAmount').val();
        var convertedq=parseFloat(quantity)/parseFloat(convamount);
        $(ele).closest('tr').find('.ConvertedQuantity').val(convertedq);
        CalculateGrandTotal();
        var discounthider=$("#discountamountli").val();
            if(parseFloat(discounthider)>0)
            {
                $("#discountTr").show();
            }
            else
            {
                $("#discountTr").hide();
            }
    }
    function CalculateGrandTotal() {
        var subtotal = 0;
        var tax = 0;
        var grandTotal = 0;
        var discountamount=0;
        var discountPercent=0;
        var subtotalwithouttype=0;
        var discountprice=0;
        var originalprice=0;
        var pricetype='';
        var witholdam=$('#witholdMinAmounti').val();
        var vatamount=$('#vatAmount').val();
        var vatpercent=$('#vatPercenti').val();
        var Servicewitholdam=$('#servicewitholdMinAmounti').val();
        var witholdpr=$('#witholdPercenti').val();
        var additionpercent=$('#creditsalesadditionalpercent').text();
        var salestype=$('#salestype').val()||0;
        $("#dynamicTable > tbody tr").each(function(i, val){
                    pricetype=($(this).find('td').eq(5).find('select').val());  
                    subtotal += parseFloat($(this).find('td').eq(8).find('input').val()||0);
                    tax += parseFloat($(this).find('td').eq(9).find('input').val()||0);
                    grandTotal += parseFloat($(this).find('td').eq(10).find('input').val()||0);
                    discountPercent += parseFloat($(this).find('td').eq(7).find('input').val()||0);
                    discountamount += parseFloat($(this).find('td').eq(11).find('input').val()||0);
                    switch (pricetype) {
                        case 'Type':
                            break;
                        default:
                            subtotalwithouttype  += parseFloat($(this).find('td').eq(8).find('input').val()||0);
                            break;
                    }
            });
        var cc=$('#ccategory').text();
        if((parseFloat(subtotal)>=parseFloat(witholdam)&&parseFloat(witholdpr)>0)|| (parseFloat(subtotal)>=parseFloat(vatamount)&&parseFloat(vatpercent)>0))
        {
            var st=parseFloat(subtotal);
            var wp=parseFloat(witholdpr);
            var vt=parseFloat(vatpercent);
            var tp=0;
            var tt=0;
            var np=0;
            if(parseFloat(subtotal)>=parseFloat(witholdam)&&parseFloat(witholdpr)>0)
            {
                tp=wp;
            }
            if(parseFloat(subtotal)>=parseFloat(vatamount)&&parseFloat(vatpercent)>0){
                tp=vt;
            }
            if((parseFloat(subtotal)>=parseFloat(witholdam)&&parseFloat(witholdpr)>0)&& (parseFloat(subtotal)>=parseFloat(vatamount)&&parseFloat(vatpercent)>0)){
                tp=vt+wp;
            }
            tt=((st*tp)/100).toFixed(2);
            var ttwithold=(st*wp)/100;
            var ttvat=(st*vt)/100;
            var taxinp=(parseFloat(subtotal)*15)/100;
            var grandTotalinp=(parseFloat(taxinp)+parseFloat(subtotal)).toString().match(/^\d+(?:\.\d{0,2})?/);
                        np=parseFloat(grandTotalinp)-parseFloat(tt);
                        $('#witholdingAmntLbl').html(numformat(ttwithold.toFixed(2)));
                        $('#witholdingAmntin').val(ttwithold);
                        $('#vatAmntLbl').html(numformat(ttvat.toFixed(2)));
                        $('#vatAmntin').val(ttvat.toFixed(2));
                        $('#netpayLbl').html(numformat(np.toFixed(2)));
                        $('#netpayin').val(np.toFixed(2));
                        if(cc==="Foreigner-Supplier"||cc==="Person"){
                            $("#witholdingTr").hide();
                            $("#netpayTr").hide();
                            $("#vatTr").hide();
                            $("#hidewitholdTr").hide();
                        }
        }
        // vat calculate
        if(parseFloat(vatpercent)==0 && parseFloat(witholdpr)==0){
            $('#vatAmntLbl').html("0");
            $('#vatAmntin').val("0");
            $("#vatTr").hide();
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
        } else{
            if(parseFloat(vatpercent)==0 && parseFloat(witholdpr)>0){ // if the customer have withold
                    if(parseFloat(subtotal)<parseFloat(witholdam)){
                            $('#witholdingAmntLbl').html("0");
                            $('#witholdingAmntin').val("0");
                            $("#witholdingTr").hide();
                            $("#netpayTr").hide();
                            $("#vatTr").hide();
                    } else{
                        $("#witholdingTr").show();
                        $("#netpayTr").show();
                        $("#vatTr").hide();
                    }
            }
            else if(parseFloat(vatpercent)>0 && parseFloat(witholdpr)==0){ // if the customer have vat
                    if(parseFloat(subtotal)<parseFloat(vatamount)){
                        $('#vatAmntLbl').html("0");
                        $('#vatAmntin').val("0");
                        $("#vatTr").hide();
                        $("#netpayTr").hide();
                        $("#witholdingTr").hide();
                    } else{
                        $("#vatTr").show();
                        $("#netpayTr").show();
                        $("#witholdingTr").hide();
                    }
            }
            else{  // if the customer have both vat and withold
                if(parseFloat(subtotal)>parseFloat(vatamount)){
                    $("#vatTr").show();
                    $("#netpayTr").show();
                    $("#witholdingTr").show();
                } else{
                    $('#vatAmntLbl').html("0");
                    $('#vatAmntin').val("0");
                    $('#witholdingAmntLbl').html("0");
                    $('#witholdingAmntin').val("0");
                    $("#vatTr").hide();
                    $("#netpayTr").hide();
                    $("#witholdingTr").hide();
                }
            }
        }
            //end of vat and withold calculation
            switch (salestype) {
                case '1':
                    var taxi=(parseFloat(subtotal)*15)/100;
                    break;
                default:
                    var taxi=(parseFloat(subtotal)*0)/100;
                    break;
            }
            var grandTotali=parseFloat(taxi)+parseFloat(subtotal);
            var percent=parseFloat(additionpercent/100)+1;
            discountprice=(subtotalwithouttype/percent).toFixed(2);
            originalprice=(parseFloat(subtotalwithouttype)-parseFloat(discountprice)).toFixed(2);
            if ($('#colorCheck6').is(":checked")){
                    $('#subtotalLbl').html('0.00');
                    $('#taxLbl').html('0.00');
                    $('#grandtotalLbl').html('0.00');
                    $('#discountamountLbl').html('0.00');
                    $('#discountamountextLbl').html('Discount ('+discountPercent+'%):');
                    $('#subtotali').val('0.00');
                    $('#taxi').val('0.00');
                    $('#grandtotali').val('0.00');
                    $('#discountamountli').val('0.00');
                    $('#discountpercenti').val('0.00');
                    $('#witholdingTr').hide();
                    $('#vatTr').hide();
                    $('#netpayTr').hide();
                }                                              
                else{
                    $('#subtotalLbl').html(numformat(subtotal.toFixed(2)));
                    $('#taxLbl').html(numformat(taxi.toFixed(2)));
                    $('#grandtotalLbl').html(numformat(grandTotali.toFixed(2)));
                    $('#discountamountLbl').html(numformat(discountamount.toFixed(2)));
                    $('#discountamountextLbl').html('Discount ('+discountPercent+'%):');
                    $('#additionpercentagelbl').html('('+additionpercent+'%)');
                    $('#additionpercentagelblamount').html(numformat(originalprice));
                    $('#subtotali').val(subtotal.toFixed(2));
                    $('#taxi').val(taxi.toString().match(/^\d+(?:\.\d{0,2})?/));
                    $('#grandtotali').val(grandTotali.toString().match(/^\d+(?:\.\d{0,2})?/));
                    $('#discountamountli').val(discountamount.toFixed(2));  
                    $('#discountpercenti').val(discountPercent); 
                }
    }
    function Calculatediscount(ele){
            var taxpercent="15";
            var cosetype=$('#costType').val();
            var discount=$(ele).closest('tr').find('.discount').val();
            var unitprice=$(ele).closest('tr').find('.unitprice').val();
            var quantity=$(ele).closest('tr').find('.quantity').val();
            var maxcostval=$(ele).closest('tr').find('.maxCost').val();
            var averagecost=$(ele).closest('tr').find('.averagecost').val();
            var maxcost=cosetype==0?maxcostval:averagecost;
            var msg=cosetype==0?'Discount amount is greater than  max cost':'Discount amount is greater than  average cost';
            if(parseFloat(discount)==0){
                $(ele).closest('tr').find('.discount').val('');
            }
            var total = parseFloat(unitprice) * parseFloat(quantity);
            total=total-(total*discount)/100;
            var taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
            var linetotal=parseFloat(total)+parseFloat(taxamount);
            var discountunitprice=parseFloat(total)/parseFloat(quantity);
            var discountAmount=parseFloat(unitprice)-parseFloat(discountunitprice);
            discountAmount=parseFloat((discountAmount*quantity).toFixed(2));
            //alert(discountunitprice+"max="+maxcost+" disamount="+discountAmount);
        if(discountunitprice<maxcost){
            $(ele).closest('tr').find('.discount').val('');
            var discounts=$(ele).closest('tr').find('.discount').val();
            var total = parseFloat(unitprice) * parseFloat(quantity);
            total=total-(total*discounts)/100;
            var taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
            var linetotal=parseFloat(total)+parseFloat(taxamount);
            $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
            $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
            $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));
            $(ele).closest('tr').find('.discountamount').val('0');
            CalculateGrandTotal();
            toastrMessage('error',msg,'Error');
           // $("#discountTr").hide();
            var discounthider=$("#discountamountli").val();
            if(parseFloat(discounthider)>0)
            {
                $("#discountTr").show();
            }
            else
            {
                $("#discountTr").hide();
            }
        }
    else if(discountunitprice>=maxcost){
            $(ele).closest('tr').find('.beforetax').val(total.toFixed(2));
            $(ele).closest('tr').find('.taxamount').val(taxamount.toFixed(2));
            $(ele).closest('tr').find('.total').val(linetotal.toFixed(2));
            $(ele).closest('tr').find('.discountamount').val(discountAmount);
            CalculateGrandTotal();
            var discounthider=$("#discountamountli").val();
            if(parseFloat(discounthider)>0){
                $("#discountTr").show();
            }
            else{
                $("#discountTr").hide();
            }
        }
}
function itemVal(ele){
    var id=$('#id').val()||0;
    var istrigger=$('#istrigger').val();
    var sid = $(ele).closest('tr').find('.eName').val();
    var idval = $(ele).closest('tr').find('.vals').val();
    if(istrigger==0){
        $(ele).closest('tr').find('.quantity').val('');
        $(ele).closest('tr').find('.unitprice').val('');
        $(ele).closest('tr').find('.beforetax').val('0.0');
        $(ele).closest('tr').find('.taxamount').val('0.0');
        $(ele).closest('tr').find('.total').val('0.0');
        $(ele).closest('tr').find('.discount').val('');
        $(ele).closest('tr').find('.discountamount').val('');
        $(ele).closest('tr').find('.Dprice').empty(); 
        $(ele).closest('tr').find('.Dprice').select2();
        $(ele).closest('tr').find('.uom').empty();
    }
    $("#hidewithold" ).prop( "checked", false ); 
    var defaultprice=$('#cdefaultPrice').text();
    var storeval = store.value;
    var cosetype=$('#costType').val();
    var arr = [];
    var found = 0; 
        $('.eName').each (function(){ 
                var name=$(this).val();
                if(arr.includes(name))
                found++;
                else
                arr.push(name);
            });
            if(found){
                toastrMessage('error',"Item already exist","Error");
                $(ele).closest('tr').find('.eName').val("0").trigger('change');
                $(ele).closest('tr').find('.quantity').val('');
                $(ele).closest('tr').find('.AvQuantity').val('');
                $(ele).closest('tr').find('.unitprice').val('');
                $(ele).closest('tr').find('.beforetax').val('0.0');
                $(ele).closest('tr').find('.taxamount').val('0.0');
                $(ele).closest('tr').find('.total').val('0.0');
                $(ele).closest('tr').find('.wholesaleminamount').val('0');
                $(ele).closest('tr').find('.wholesaleprice').val('0');
                $(ele).closest('tr').find('.retailprice').val('0');
                $(ele).closest('tr').find('.wholesellerPrice').val('0');;
                $(ele).closest('tr').find('.retailerPrice').val('0');;
                $(ele).closest('tr').find('.minimumstock').val('0');;
                $(ele).closest('tr').find('.avaliableAllquantity').val('0');;
                $(ele).closest('tr').find('.checkependingQauntity').val('0');;
                $(ele).closest('tr').find('.averagecost').val('0');
                $(ele).closest('tr').find('.discount').val('');
                $(ele).closest('tr').find('.discountamount').val('');
                $(ele).closest('tr').find('.Dprice').empty(); 
                $(ele).closest('tr').find('.Dprice').select2();
                $(ele).closest('tr').find('.uom').empty();
                $('#select2-itemNameSl'+idval+'-container').parent().css('background-color',errorcolor);
            }
        else{
            $('#select2-itemNameSl'+idval+'-container').parent().css('background-color',"white");
            if(sid!=null){
                $.get("/showItemInfo" +'/' + sid +'/'+ storeval, function (data){
                    if(data.Regitem){
                            var len=data['Regitem'].length;
                            $.each(data.Regitem, function( index, value )
                            {
                                var itemRpVar=value.RetailerPrice;
                                var itemWsVar=value.WholesellerPrice;
                                var getconfirmedquantity=data['getQuantity'][index].AvailableQuantity;
                                var getCheckedPending=data['getCheckedPending'][index].CheckedQuantity;
                                var pendinquantityinstore=data['pendinquantityinstore'][index].pendinquantityinstore;
                                var avalaiblequantity=parseFloat(getconfirmedquantity)-parseFloat(pendinquantityinstore);
                                var maxCostvalue=value.Maxcost/1.15;
                                var averagecost=value.averageCost/1.15;
                                var wholesaleminAmountVar=value.wholeSellerMinAmount;
                                var minimumstock=value.MinimumStock;
                                var maxCostval=cosetype==0?maxCostvalue:averagecost;
                                var reqsn = value.RequireSerialNumber;
                                var reqed = value.RequireExpireDate;
                                var avaliableAllquantity= data['getAllQuantity'][index].AllAvailableQuantity;
                                if(istrigger==0){
                                        $(ele).closest('tr').find('.wholesaleminamount').val(wholesaleminAmountVar);
                                        $(ele).closest('tr').find('.wholesaleprice').val((itemWsVar/1.15).toFixed(2));
                                        var salestype=$('#salestype').val()||0;
                                        switch (salestype) {
                                            case '1':
                                                $(ele).closest('tr').find('.retailprice').val((itemRpVar/1.15).toFixed(2));
                                                $(ele).closest('tr').find('.retailerPrice').val((itemRpVar/1.15).toFixed(2));
                                                break;
                                            
                                            default:
                                                $(ele).closest('tr').find('.retailprice').val(itemRpVar);
                                                $(ele).closest('tr').find('.retailerPrice').val(itemRpVar);
                                                break;
                                        }
                                        
                                        $(ele).closest('tr').find('.wholesellerPrice').val((itemWsVar/1.15).toFixed(2));
                                        $(ele).closest('tr').find('.minimumstock').val(minimumstock);
                                        $(ele).closest('tr').find('.avaliableAllquantity').val(avaliableAllquantity);
                                        $(ele).closest('tr').find('.checkependingQauntity').val(getCheckedPending);
                                        $(ele).closest('tr').find('.averagecost').val((value.averageCost/1.15).toFixed(2));
                                        $(ele).closest('tr').find('.RequireSerialNumber').val(reqsn);
                                        $(ele).closest('tr').find('.RequireExpireDate').val(reqed);
                                }
                                if(maxCostvalue>=0){
                                    $(ele).closest('tr').find('.maxCost').val((maxCostvalue).toFixed(2));
                                }
                                if(maxCostvalue==null){
                                    $(ele).closest('tr').find('.maxCost').val('0');
                                }
                                if(avalaiblequantity>0){
                                    $(ele).closest('tr').find('.AvQuantity').val(avalaiblequantity);
                                    $(ele).closest('tr').find('.AvQuantityh').val(avalaiblequantity);
                                }
                                if(avalaiblequantity==null||avalaiblequantity<=0){
                                        $(ele).closest('tr').find('.AvQuantity').val('0');
                                    }
                                    if(reqsn!="Not-Require"||reqed!="Not-Require"){
                                        $(ele).closest('tr').find('.addsernum').show();
                                }
                                if($('#colorCheck7').is(":checked")){
                                            $(ele).closest('tr').find('.unitprice').val('');
                                            $(ele).closest('tr').find('.unitprice').prop("readonly", false);
                                        }
                            });
                    }
                });
                $.ajax({
                url:'saleUOMS/'+sid,
                type:'DELETE',
                data:'',
                success:function(data)
                {
                    if(data.sid)
                    {
                            var defname=data['defuom'];
                            var defid=data['uomid'];
                            var option = "<option selected value='"+defid+"'>"+defname+"</option>";
                            $(ele).closest('tr').find('.uom').append(option);
                            $(ele).closest('tr').find('.DefaultUOMId').val(defid);
                            $(ele).closest('tr').find('.NewUOMId').val(defid);
                            $(ele).closest('tr').find('.ConversionAmount').val("1");
                            $(ele).closest('tr').find('.quantity').prop("readonly", false);
                            var len=data['sid'].length;
                            $.each(data.sid, function( index, value )
                                {
                                    var name=value.ToUnitName;
                                    var id=value.ToUomID;
                                    var option = "<option value='"+id+"'>"+name+"</option>";
                                    $(ele).closest('tr').find('.uom').append(option);
                                
                                });
                            $(ele).closest('tr').find('.uom').select2();
                    }
                    },
                });
            }
        }
            CalculateGrandTotal();
        var discounthider=$("#discountamountli").val();
            if(parseFloat(discounthider)>0)
            {
                $("#discountTr").show();
            }
            else
            {
                $("#discountTr").hide();
            }
}
function addserialnumber(ele)
    {
                var registerForm = $("#issueserialnumberform");
                var formData = registerForm.serialize();
                var itemid=$(ele).closest('tr').find('.eName').val();
                var serids=$(ele).closest('tr').find('.serialnumber').val()||0;
                var incremnt= $(ele).closest('tr').find('.incrementval').val();
                var storeid=$(ele).closest('tr').find('.storeappend ').val();
                var qnt = $(ele).closest('tr').find('.quantity').val();
                $('#serialupdatebtn').hide();
                $('#serialnumissuebtn').show();
                $('#recids').val(id);
                $('#rowval').val(incremnt);
                $('#listofsernum').val(serids);
                
                    $("#SerialNumber").empty();
                    $.ajax({
                        url: 'getIssueSerNum/' + itemid+'/'+storeid+'/'+serids,
                        type: 'DELETE',
                        data: formData,
                        success: function(data) {
                            var len = data['serialNumbers'].length;
                            
                            $.each(data.serialNumbers, function (index, value) { 
                                var name = value.AllValues;
                                var id = value.id;
                                var option = "<option value='" + id + "'>" + name + "</option>";
                                $("#SerialNumber").append(option);
                            });
                        },
                    });
                    $.ajax({
                        url: 'getIssueSerNumSl/' + itemid+'/'+storeid+'/'+serids,
                        type: 'DELETE',
                        data: formData,
                        success: function(data) {
                            var len = data['serialNumbersSl'].length;
                            
                            $.each(data.serialNumbersSl, function (index, value) { 
                                var name = value.AllValues;
                                var id = value.id;
                                var option = "<option selected value='" + id + "'>" + name + "</option>";
                                $("#SerialNumber").append(option);
                            });
                        },
                    });
                    $("#SerialNumber").select2({
                        maximumSelectionLength: qnt
                    });
                    $("#issueserialnumodal").modal('show');
    }
    $('body').on('click', '.addsernumbers', function () {
        var itemid=$(this).data('itemid'); 
        var storeid=$(this).data('storeid'); 
        var serids=$(this).data('serial'); 
        var qnt=$(this).data('qnt'); 
        var recid=$(this).data('id'); 
        $('#recids').val(recid);
        $('#serialupdatebtn').show();
        $('#serialnumissuebtn').hide();
        var registerForm = $("#issueserialnumberform");
        var formData = registerForm.serialize();
        $("#SerialNumber").empty();
                    $.ajax({
                        url: 'getIssueSerNum/' + itemid+'/'+storeid+'/'+serids,
                        type: 'DELETE',
                        data: formData,
                        success: function(data) {
                            var len = data['serialNumbers'].length;
                            
                            $.each(data.serialNumbers, function (index, value) { 
                                var name = value.AllValues;
                                var id = value.id;
                                var option = "<option value='" + id + "'>" + name + "</option>";
                                $("#SerialNumber").append(option);
                            });
                        },
                    });
                    $.ajax({
                        url: 'getIssueSerNumSl/' + itemid+'/'+storeid+'/'+serids,
                        type: 'DELETE',
                        data: formData,
                        success: function(data) {
                            var len = data['serialNumbersSl'].length;
                            
                            $.each(data.serialNumbersSl, function (index, value) { 
                                var name = value.AllValues;
                                var id = value.id;
                                var option = "<option selected value='" + id + "'>" + name + "</option>";
                                $("#SerialNumber").append(option);
                            });
                        },
                    });
                    $("#SerialNumber").select2({
                        maximumSelectionLength: qnt
                    });
                    $("#issueserialnumodal").modal('show');
    });
    $('#serialupdatebtn').click(function(){
        var registerForm = $("#issueserialnumberform");
        var formData = registerForm.serialize();
        $.ajax({
            type: "POST",
            url: "{{ url('serialnumbersave') }}",
            data: formData,
            dataType: "json",
            success: function (response) {
                if(response.success){
                    toastrMessage('success','Successfully Saved','Serial');
                    $("#issueserialnumodal").modal('hide');
                    var tTable = $('#datatable-crud-childsale').dataTable(); 
                    tTable.fnDraw(false);
                }
                else if(response.errors){
                    if(response.errors.SerialNumber){
                        $('#serialnumbers-error').html(response.errors.SerialNumber[0]);
                    }
                }
            }
        });
    });
    $('#serialnumissuebtn').click(function(){
        
        var serial=$('#SerialNumber').val();
        if(serial==""){
            $('#serialnumbers-error').html('Serial number is required');
        }
        else{
            var rowval=$('#rowval').val();
            var count = $("#SerialNumber :selected").length;
            $('#serialnumber'+rowval).val(serial);
            $('#serialNo'+rowval).val(count);
            $('#issueserialnumodal').modal('hide');
        }
        
    });
    $(document).ready( function ()
    {
        var fyear = $('#fiscalyear').val()||0;
        salesdatalist(fyear); 
        holdsaleslist();
        salescountdata(fyear);
    });
    $('#fiscalyear').on('change', function() {
        var fyear = $('#fiscalyear').val()||0;
        salesdatalist(fyear);
        salescountdata(fyear);
    });
    function salescountdata(fyear){
        $.ajax({
            type: "GET",
            url: "{{ url('salescount') }}/"+fyear,
            success: function (response) {
                switch (response.success) {
                    case 200:
                        $('#pendingcountlbl').text(response.pendingsales);
                        $('#voidcountlbl').text(response.voidsales);
                        $('#checkedcountlbl').text(response.checkedsales);
                        $('#waitcheckedcountlbl').text(parseFloat(response.checkedsaleswait)+parseFloat(response.pendingsaleswait));
                        $('#testcountlbl').text(parseFloat(response.testsales)+parseFloat(response.testconfirmedsales));
                        $('#cancelcountlbl').text(parseFloat(response.cancelsales)+parseFloat(response.cancelConfirmedsales));
                        $('#refundcountlbl').text(response.refundsales);
                        $('#confirmedcountlbl').text(response.confirmsales);
                        $('#totalcountlbl').text(response.totalsales);
                        break;
                    default:
                        break;
                }
            }
        });
    }
    function holdsaleslist(){
        var childtable = $('#holdsalesdatatables').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searchHighlight: true,
            scrollY:'55vh',
            scrollX: true,
            scrollCollapse: true,
            "order": [[ 1, "desc" ]],
            "pagingType": "simple",
            lengthMenu: [[50, 100], [50, 100]],
            language: { search: '', searchPlaceholder: "Search here"},
            dom:'<"row mt-75"' +
            '<"col-lg-12 col-xl-6" f>' +
            '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
            '>t' +
            '<"d-flex justify-content-between mx-2 row mb-1"' +
            '<"col-sm-12 col-md-3"i>' +'<"col-sm-12 col-md-6">' +
            '<"col-sm-12 col-md-3"p>' +
            '>',
            buttons: [
                {
                text:'<i data-feather="plus"></i>Add',
                className: 'btn btn-gradient-info btn-sm addbutton',
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
                }
            ],
            ajax: {
            url: '/saleholdlist',
            type: 'GET',
            },
            columns: [
            { data:'DT_RowIndex' },
            { data: 'id', name: 'id', 'visible': false },
            { data: 'holdnumber', name: 'holdnumber' },
            { data: 'type', name: 'type','visible': false },
            { data: 'CustomerCategory', name: 'CustomerCategory','visible': false },
            { data: 'Name', name: 'Name' },
            { data: 'TinNumber', name: 'TinNumber' },
            { data: 'StoreName', name: 'StoreName' },
            { data: 'PaymentType', name: 'PaymentType' },
            { data: 'VoucherType', name: 'VoucherType' },
            { data: 'CustomerMRC', name: 'CustomerMRC' },
            { data: 'VoucherNumber', name: 'VoucherNumber' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'VoidedDate', name: 'VoidedDate' },
            { data: 'Status', name: 'Status' },
            { data: 'id', name: 'id' },
            
            ],
            columnDefs: [ 
                        
                    {
                            targets: 15,
                                render: function(data, type, row, meta){
                                    var anchor='';
                                    anchor='<a class="infoProductItem" href="javascript:void(0)" data-id='+data+' title="View hold sales"><i class="fa fa-eye fa-lg" aria-hidden="true"></i> </a>';
                                    return anchor;
                                }
                    },
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
            {
                    $(nRow).find('td:eq(11)').css({"color": "#f6c23e", "font-weight": "bold","text-shadow":"1px 1px 10px #f6c23e"});
            },
        });
        $('#holdsalesdatatables tbody').on('click', 'tr', function () {
            if($(this).hasClass('selected') ) {
                $(this).removeClass('selected');
                }
                else {
                childtable.$('tr.selected').removeClass('selected');
                $(this).addClass('selected');
                }
                
        });
    }

    function salesdatalist(fy){
            salestable=$('#salesdatatables').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            searchHighlight: true,
            destroy:true,
            scrollY:'55vh',
            scrollX: true,
            deferRender:true,
            scrollCollapse: true,
            pagingType: "simple",
            order: [[ 1, "desc" ]],
            lengthMenu: [[50, 100], [50, 100]],
            language: { search: '', searchPlaceholder: "Search here"},
            dom:'<"row mt-75"' +
            '<"col-lg-12 col-xl-6" f>' +
            '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1 mt-2"<"mr-1">B>>' +
            '>t' +
            '<"d-flex justify-content-between mx-2 row mb-1"' +
            '<"col-sm-12 col-md-3"i>' +'<"col-sm-12 col-md-6">' +
            '<"col-sm-12 col-md-3"p>' +
            '>',
            buttons: [
                {
                text:'<i data-feather="plus"></i>Add',
                className: 'btn btn-gradient-info btn-sm addbutton',
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
                }
            ],
            ajax: {
                type: 'GET',
                url: "{{ url('salelist') }}/"+fy,
                beforeSend: function () {
                        pageSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                        pageSection.block({
                            message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            },
                            
                        });
                        setFocus();
                    },
                },
                columns: [
                { data:'DT_RowIndex' },
                { data: 'id', name: 'id', 'visible': false,},
                { data: 'type', name: 'type','visible': false },
                { data: 'CustomerCategory', name: 'CustomerCategory','visible': false },
                { data: 'Name', name: 'Name' },
                { data: 'TinNumber', name: 'TinNumber' },
                { data: 'StoreName', name: 'StoreName' },
                { data: 'PaymentType', name: 'PaymentType' },
                { data: 'VoucherType', name: 'VoucherType' },
                { data: 'CustomerMRC', name: 'CustomerMRC' },
                { data: 'VoucherNumber', name: 'VoucherNumber' },
                { data: 'invoiceNo', name: 'invoiceNo' },
                { data: 'CreatedDate', name: 'CreatedDate' },
                { data: 'Status', name: 'Status' },
                { data: 'id', name: 'id' },
                { data: 'SubTotal', name: 'SubTotal','visible': false },
                { data: 'WitholdAmount', name: 'WitholdAmount','visible': false },
                { data: 'StoreId', name: 'StoreId','visible': false },
                { data: 'ischecked', name: 'ischecked','visible': false },
                { data: 'ispermitted', name: 'ispermitted','visible': false }
                ],
                    
                    columnDefs: [ 
                        {
                            targets: 10,
                                render: function(data, type, row, meta){
                                    if(data!=null){
                                        if(row.Status=="Cancel-Confirmed" || row.Status=="Cancel" ||row.Status=="Test-Confirmed" || row.Status=="Test"){
                                            return "<span class='badge badge-light-danger'>"+data+"</span>";
                                        }
                                        else{
                                            return data;
                                        }
                                    }
                                    else{
                                        return "";
                                    }
                                    
                                }
                        },
                        {
                            targets: 11,
                                render: function(data, type, row, meta){
                                    if(data!=null){
                                        
                                        if(row.Status=="Cancel-Confirmed" || row.Status=="Cancel" || row.Status=="Test-Confirmed" || row.Status=="Test"){
                                            return "<span class='badge badge-light-danger'>"+data+"</span>";
                                        }
                                        else{
                                            return data;
                                        }
                                    }
                                    else{
                                        return "";
                                    }
                                    
                                }
                        },
                    {
                    targets: 13,
                        render: function ( data, type, row, meta ) {
                        switch (row.ischecked) {
                            case 1:
                                return '<span class="badge badge-pill badge-light-danger">Review</span>';
                                break;
                            default:
                                return data;
                                break;
                        }
                        }
                    },
                    {
                    targets: 14,
                        render: function ( data, type, row, meta ) {
                        var anchor='<a class="saleinfoProductItem" href="javascript:void(0)" data-id='+data+' data-voucher="'+row.VoucherNumber+'" data-envoice="'+row.invoiceNo+'" data-store="'+row.StoreId+'" data-mrc="'+row.CustomerMRC+'" data-vouchertype="'+row.VoucherType+'"  title="View sales"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
                        return anchor;
                        }
                    }
                    
            ],
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull){
                if (aData.Status == "pending.."){
                    $(nRow).find('td:eq(10)').css({"color": "#F1941D", "font-weight": "bold","text-shadow":"1px 1px 10px #F1941D"});
                }
                else if (aData.Status == "Checked"){
                    $(nRow).find('td:eq(10)').css({"color": "#4e73df", "font-weight": "bold","text-shadow":"1px 1px 10px #4e73df"});
                }
                else if (aData.Status == "Confirmed"){
                    $(nRow).find('td:eq(10)').css({"color": "#1cc88a", "font-weight": "bold","text-shadow":"1px 1px 10px #1cc88a"});
                }
                else if (aData.Status == "Void"){
                    $(nRow).find('td:eq(10)').css({"color": "#e74a3b", "font-weight": "bold","text-shadow":"1px 1px 10px #e74a3b"});
                }
                else if (aData.Status == "Refund"){
                    $(nRow).find('td:eq(10)').css({"color": "#858796", "font-weight": "bold","text-shadow":"1px 1px 10px #858796"});
                }
                else if(aData.Status == "Cancel" || aData.Status == "Cancel-Confirmed" || aData.Status == "Test" || aData.Status=="Test-Confirmed"){
                    $(nRow).find('td:eq(10)').css({"color": "#e74a3b", "font-weight": "bold","text-shadow":"1px 1px 10px #e74a3b"});
                }
            }
        });
    }
    //this will save row clicked index
    function setFocus(){ 
            $($('#salesdatatables tbody > tr')[gblIndex]).addClass('selected');  
        }
    $('#salesdatatables tbody').on('click', 'tr', function () {
            $('#salesdatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            gblIndex = $(this).index();
    });
    $('.filter-select').change(function(){
            var search = [];
            $.each($('.filter-select option:selected'), function(){
                search.push($(this).val());
                });
            search = search.join('|');
            salestable.column(6).search(search, true, false).draw(); 
    });
    $('body').on('click', '.addbutton', function () {
        $("#id").val('');
        $('#istrigger').val(0);
        $('#customerid').val(0);
        $('#voucherNumberhide').val('');
        $('#paymentTypehide').val('');
        $('#CustomerMRChidden').val('');
        $('#statusdisplay').html('');
        $("#status").val('pending..');
        $('#savesaveid').text('Save');
        $("#savebuttonvoid").text('Save');
        $('#dividertextadd').html('');
        $("#mysales").val('');
        $("#exampleModalScrollableTitleNew").html('Add sales');
        $("#colorCheck6value").val('0');
        $("#mysales").val('');
        $('#voidtypelabel').text('Cancel');
        $("#calcutionhide").val("0");
        $("#inlineForm").modal('show');
        $('#proformasavebutton').hide();
        $("#docInfoItem").hide();
        $("#savenewbutton").show();
        $("#savebutton").show();
        $("#savebuttonvoid").hide();
        $('#voidreasondiv').hide();
        $("#savebuttonhold").show();
        $("#savebuttoncopy").hide();
        $('#customerInfoCardDiv').hide();
        $("#store option[data-status!='0']").prop("disabled", false);
        $("#saveupbutton").hide();
        $("#dynamicTable").hide();
        $("#adds").hide();
        $('#subtotalLbl').html('0.0');
        $('#taxLbl').html('0.0');
        $('#grandtotalLbl').html('0.0');
        $('#numberofItemsLbl').html('0');
        $('#hidewitholdi').val('1');
        $('#hidevati').val('1');
        $("#datatable-crud-childdiv").hide();
        $("#datatable-crud-childsalediv").hide();
        $("#witholdingTr").hide();
        $("#netpayTr").hide();
        $("#vatTr").hide();
        $("#hidewitholdTr").hide();
        $('#mrcdiv').hide();
        $('#invoicediv').hide();
        $("#discountTr").hide();
        $('#pricetable').hide();
        $('#paymentType').select2('destroy');
        $('#paymentType').val(null).select2();
        $('#voucherType').select2('destroy');
        $('#voucherType').val(null).select2();
        $('#customer').select2('destroy');
        $('#customer').val(null).select2();
        $("#invoiceNo").prop("readonly", true); 
        $("#voucherNumber").prop("readonly", true);
        $('#cancelledsaleslaertdiv').hide();
        $('#canceldocdiv').hide();
        $('#testlabeldiv').hide();
        $('#docfslabel').html('Doc/Fs No <b style="color:red;">*</b>');
        $("#iteminfo").hide();
        $('#myModalLabel333').html("Add Sales");
        $('#adds').prop('disabled', false);
        $('#saleType').select2('destroy');
        $('#saleType').val('Direct').select2();
        $('#salestype').select2('destroy');
        $('#salestype').val('').select2();
        $('.vatproperty').show();
        $('.invprop').show();
        $('#beforeAfterTax').html("Before Tax");
        $('.subtotaltxt').html('Sub Total');

            $.get("/getcountable" , function (data) {
                var rnum=(Math.floor(Math.random() * 10000) + 10000).toString().substring(1);
                var commoncount=data.salecount;
                $('.common').val(data.salecount);
                $('#salecounti').val(rnum+commoncount);
                $('#witholdMinAmounti').val(data.SalesWithHold);
                $('#servicewitholdMinAmounti').val(data.ServiceWithHold);
                $('#vatAmount').val(data.vatDeduct);
        });

    });
    function vatActive()
    {
        $("#vatNumber").attr("readonly", false);
    }
    function withholdActive()
    {
        $("#witholdRecieptNumber").attr("readonly", false);
    }

    $('body').on('click', '.infoProductItem', function () {
        var sid = $(this).data('id');
        showholdinfo(sid);
        
    });

    function showholdinfo(sid){
        $("#docInfoholdItem").show();
        $("#docInfosaleItem").hide();
        $("#salesdeletholdbutton").show();
        $("#holdtable").show();
        $("#saletable").hide();
        $("#changetopending").hide();
        $("#checksales").hide();
        $("#confirmsales").hide();
        $("#confirmcancelsales").hide();
        $("#cancelledsaleslaertdiv").hide();
        $('#witholdingtablediv').hide();
        $('#infowithodingTitleLblsettled').hide();
        $('#infowithodingTitleLblnotsettled').hide();
        $('#infovatTitleLblsettled').hide();
        $('#infovatTitleLblnotsettled').hide();
        $('#salesrefundbutton').hide();
        $('#salesvoidbutton').hide();
        $('#saleseprintbutton').hide();
        $('#saleundobutton').hide();



        $.ajax({
            type: "GET",
            url: "{{url('showhold')}}/"+sid,
            beforeSend: function () {
                                        pageSection.block({
                                        message:
                                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                    pageSection.block({
                                        message:
                                            '',
                                            timeout: 1,
                                            css: {
                                            backgroundColor: '',
                                            color: '',
                                            border: ''
                                            },
                                        
                                });
                                $("#docInfoModal").modal('show');
                                $("#collapseOne").collapse('show');
                                },
            
            success: function (response) {
                $.each(response.salehold, function (index, value) { 
                    $('#infoDocCustomerCategory').text(value.customers.CustomerCategory);
                    $('#infoDocCustomerName').text(value.customers.Name);
                    $('#infoTinNumber').text(value.customers.TinNumber);
                    $('#infoDocInvoiceRefNo').text(value.invoiceNo);
                    $('#infoDocPaymentType').text(value.PaymentType);
                    $('#infoDocVoucherType').text(value.VoucherType);
                    $('#infoDocVoucherNumber').text(value.VoucherNumber);
                    $('#infoDocsaleShop').text(value.stores.Name);
                    $('#infoDocDate').text(value.VoidedDate);
                    $('#infoDocholdby').text(value.Username);
                    $('#infonumberofItemsLbl').text(value.totalitems);
                    $('#infosubtotalLbl').text(numformat(value.SubTotal));
                    $('#infotaxLbl').text(numformat(value.Tax));
                    $('#infowitholdingAmntLbl').text(numformat(value.WitholdAmount));
                    $('#infovatAmntLbl').text(numformat(value.Vat));
                    $('#infonetpayLbl').text(numformat(value.NetPay));
                    $('#infograndtotalLbl').text(numformat(value.GrandTotal));
                    $('#infosubtotali').val(value.BeforeTaxPrice);
                    $('#infotaxi').val(value.TaxAmount);
                    $('#infograndtotali').val(value.TotalPrice);
                    $('#infodiscountin').val(value.DiscountAmount);
                    $('#infodiscountLbl').text(value.DiscountAmount);
                    $('#statusid').val(value.id);
                    $('#infostatus').val(value.Status);
                    $('#infomysales').val('hold');
                    $('#infodiscountamountextLbl').html('Discount ('+value.DiscountPercent+'%):');
                    $('#dividertext').html('<span style="color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">'+value.Status+'</span>');
                    var withHoldval=value.WitholdAmount;
                    var vatval=value.Vat;
                    var netPayval=value.NetPay;
                    var discounthider=value.DiscountAmount;
                    var defaultPriceval=value.customers.DefaultPrice;
                    if(discounthider<=0||discounthider==null) {
                        $('#infodiscountTr').hide();
                    }
                    if(discounthider>0&&discounthider!=null){
                        $('#infodiscountTr').show();
                    }
                    if(withHoldval=='0'){
                        $("#infowitholdingTr").hide();
                        $("#infonetpayTr").hide();
                    }
                    if(vatval=='0'){
                        $("#infonetpayTr").hide();
                        $("#infovatTr").hide();
                    }
                    if(withHoldval!='0'){
                        $("#infowitholdingTr").show();
                        $("#infonetpayTr").show();
                    }
                    if(vatval!='0'){
                        $("#infonetpayTr").show();
                        $("#infovatTr").show();
                    }
                });

                        var childtable = $('#docInfoholdItem').DataTable({
                        responsive: true,
                        processing: true,
                        serverSide: true,
                        searching: true,
                        paging: false,
                        info: false,
                        destroy: true,
                        searchHighlight: true,

                        "order": [[ 1, "asc" ]],
                        "pagingType": "simple",
                        language: { search: '', searchPlaceholder: "Search hold"},
                        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                "<'row'<'col-sm-12'tr>>" +
                                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",

                        ajax: {
                            url: '/saleinfodholdlist/'+sid,
                            type: 'GET',
                            },
                        columns: [
                            { data:'DT_RowIndex'},
                            { data: 'Code', name: 'Code' },
                            { data: 'ItemName', name: 'ItemName' },
                            { data: 'SKUNumber', name: 'SKUNumber' },
                            { data: 'UOM', name: 'UOM' },
                            { data: 'Quantity', name: 'Quantity' },
                            { data: 'Dprice', name: 'Dprice' },
                            { data: 'UnitPrice', name: 'UnitPrice' },
                            { data: 'Discount', name: 'Discount' },
                            { data: 'BeforeTaxPrice', name: 'BeforeTaxPrice' },
                            { data: 'TaxAmount', name: 'TaxAmount' },
                            { data: 'TotalPrice', name: 'TotalPrice' }
                            
                        ],
                        columnDefs: [ 
                            {
                                targets: 7,
                                render: function(data, type, row, meta){
                                    
                                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                            return numberendering(data);
                                        
                                    }
                            },
                            {
                                targets: 8,
                                render: function(data, type, row, meta){
                                    switch (data) {
                                        case 0:
                                            return '';
                                            break;
                                        default:
                                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                            return numberendering(data);
                                        break;
                                    }
                                    
                                    
                                }
                            },

                            {
                                targets: 9,
                                render: function(data, type, row, meta){
                                    
                                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                            return numberendering(data);
                                        
                                    }
                            },
                            {
                                targets: 10,
                                render: function(data, type, row, meta){
                                    
                                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                            return numberendering(data);
                                        
                                    }
                            },
                            {
                                targets: 11,
                                render: function(data, type, row, meta){
                                    
                                            var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                            return numberendering(data);
                                        
                                    }
                            },
                            
                        ],
                        });
            }
        });
    }

    $('body').on('click', '.deleteProduct', function () {
        $("#examplemodal-delete").modal('show');
        $("#deleteBtnItemChild").hide();
        $("#deleteBtn").show();
        $("#deleteBtnsaleItemChild").hide();
        var sid = $(this).data('id');
        $('#did').val(sid);
    });
    $('body').on('click', '.saleunVoid', function () {
        var status=$(this).data('status');
        var voucher=$(this).data('voucher');
        var envoice=$(this).data('invoice');
        var headid= $(this).data('id');
        var vtype=$(this).data('vtype');
        var mrc=$(this).data('mrc');
        saleunvoid(status,voucher,envoice,vtype,mrc,headid);
    });
        function saleunvoid(status,voucher,envoice,vtype,mrc,headid){
            if(status=='Void') {
                    $("#receivingcheckmodal").modal('show');
                    $("#voidReasonDiv").hide();
                    $("#confirmLbl").html('Are you sure you want Undo Void Sales');
                    $("#voucherNumberDive").show();
                    $("#envoiceNumberDive").show();
                    $("#checkedbtnvoid").hide();
                    $("#checkedbtnunvoid").show();
                    $("#checkedbtnpending").hide();
                    $("#checkedbtnsale").hide();
                    $("#checkedbtnconfirm").hide();
                    if(envoice!=null){
                        voucher = voucher.replace("(void"+headid+")", "");
                        envoice = envoice.replace("(void"+headid+")","");
                        $("#envoiceNumberDive").show();
                    }else{
                        voucher = voucher.replace("(void"+headid+")", "");
                        $("#envoiceNumberDive").hide();
                    }
                    $("#undoVoucherNumber").val(voucher);
                    $("#undoInvoiceNumber").val(envoice);
                    $("#undoVoucherNumber").prop("readonly", true);
                    $("#undoInvoiceNumber").prop("readonly", true);
                    $("#undoCustomerMRC").val(mrc);
                    $("#undovoucherType").val(vtype);
                    $('#checkedid').val(headid);
                    $('#checkedst').val('unVoid');
                }
                else{
                    toastrMessage('error','Sales should be void first','Error');
                }
        }
    $('#checkedbtnunvoid').click(function(){
    var headid=$('#checkedid').val();
    var registerForm = $("#checkreceivingform");
    var formData = registerForm.serialize();
    $.ajax({
    url:'/checkedsale/'+headid,
    type:'DELETE',
    data:formData,
    beforeSend:function(){
    $('#checkedbtnunvoid').text(' Un Void...');
    $('#checkedbtnunvoid').prop('disabled',true);
    voidSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
        complete: function(){
                $('#checkedbtnunvoid').prop('disabled',false);
                $('#checkedbtnunvoid').text('Undo Void');
                voidSection.block({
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
success:function(data) {

        if(data.success)
        {
            var status=data.status;
            toastrMessage('success','Sale Undo Void Successfully','Undo Void');
            $("#receivingcheckmodal").modal('hide');
            //$("#docInfoModal").modal('hide');
            $("#checkreceivingform")[0].reset();
            var oTable = $('#salesdatatables').dataTable();
            oTable.fnDraw(false);
            $('#infostatus').val(status);
            if(status=='pending..'){
                $("#salesrefundbutton").show();
                $("#salesvoidbutton").show();
                $("#saleundobutton").hide();
                $("#saleseditbutton").show();
            }
            else if(status=='Checked'){
                $("#salesrefundbutton").show();
                $("#salesvoidbutton").show();
                $("#saleundobutton").hide();
                $("#saleseditbutton").show();
            }
            else if(status=='Confirmed'){
                $("#salesrefundbutton").show();
                $("#salesvoidbutton").show();
                $("#saleundobutton").hide();
                $("#saleseditbutton").hide();
            }
    }
    if(data.dberrors)
    {
        $( '#undoVoucherNumber-error' ).html("The Voucher number has been taken");
    }
    if(data.errors)
    {
        if(data.errors.voucherNumber)
        {
            var text=data.errors.voucherNumber[0];
            text = text.replace("voucher number", "Doc/Fs number");
            $('#undoVoucherNumber-error').html(text);
        }
        if(data.errors.invoiceNo){
            var text=data.errors.invoiceNo[0];
            text = text.replace("no", "number");
            $('#undoInvoiceNumber-error').html(text);
        }
    }
    if(data.countItems){
        var singleVal='';
        var loopedVal='';
        var len=data['valerror'].length;
        $.each(data.countItems, function (index, value) { 
            var count=data.countedval;
            var inc=index+1;
            singleVal=value.Name;
            loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
            $("#receivingcheckmodal").modal('hide');
            toastrMessage('error','There is no available quantity for '+count+' Items'+loopedVal);
        });
            
    }
},
});

});

$('body').on('click', '.saleRefund', function () {
    var status=$(this).data('status');
    var headid= $(this).data('id');
        salerefund(status,headid);
});

    function salerefund(status,headid){
            if(status=='Refund')
            {
                toastrMessage('error','Sales Already Refund','Error');
            }
            else
            {
                $("#refundreasonmodal").modal('show');
                $('#refundid').val(headid);
                $('#refundtatus').val('Refund');
                $('#refundcurrentstatus').val(status);
        }
    }
    $('body').on('click', '.saleVoid', function () {
        var headid= $(this).data('id');
        var status=$(this).data('status');
        salevoid(status,headid);
    });

    function salevoid(status,headid){
            $('#salesvoidreason').html('');
            $('#currentstatus').val(status);
            if(status=='Void'){
                    toastrMessage('success','Sales already voided','Void');
                }
                else{
                $("#receivingcheckmodal").modal('show');
                $("#voidReasonDiv").show();
                $("#confirmLbl").html('Void Reason');
                $("#voucherNumberDive").hide();
                $("#envoiceNumberDive").hide();
                $("#checkedbtnvoid").show();
                $("#checkedbtnunvoid").hide();
                $("#checkedbtnpending").hide();
                $("#checkedbtnsale").hide();
                $("#checkedbtnconfirm").hide();
                $('#checkedid').val(headid);
                $('#checkedst').val('Void');
            }

    }

    $('#refundbtn').click(function(){


var headid=$('#refundid').val();


var registerForm = $("#refundreasonform");
var formData = registerForm.serialize();
$('#refundbtn').prop( "disabled", true );
$.ajax({
url:'/refundsale/'+headid,
type:'DELETE',
data:formData,
beforeSend:function(){$('#refundbtn').text('Refund...');},
success:function(data) {

        if(data.success)
        {
            if(data.success)
        {

    $('#refundbtn').prop( "disabled", false );
    $('#refundbtn').text('Refund');
    
    toastrMessage('success','Sale refund succesfully','Refund');
    $('#dividertext').html('<span style="color:#858796;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">Refund</span>');
    $("#refundreasonmodal").modal('hide');
    $("#refundreasonform")[0].reset();
    $('#saleseditbutton').hide();
    $('#salesrefundbutton').hide();
    $('#salesvoidbutton').hide();
    $('#saleundobutton').hide();
    
    var oTable = $('#salesdatatables').dataTable();
    oTable.fnDraw(false);
        }
    }
    if(data.errors)
    {
        $('#refundbtn').prop( "disabled", false );
        $('#refundbtn').text('Refund');
        $('#reason-error' ).html( data.errors.Reason[0] );
    }

},
});

});

 $('#checkedbtnvoid').click(function(){

    var headid=$('#checkedid').val();
    var registerForm = $("#checkreceivingform");
    var formData = registerForm.serialize();
        $.ajax({
            url:'/checkedsale/'+headid,
            type:'DELETE',
            data:formData,
            beforeSend: function () {
                            $('#checkedbtnvoid').prop('disabled',true);
                            voidSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                            $('#checkedbtnvoid').prop('disabled',false);
                            voidSection.block({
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
    success:function(data) {

        if(data.success)
        {

            if(data.success)
            {
            toastrMessage('success','Sales void successfully','Void');
            $("#receivingcheckmodal").modal('hide');
            //$("#docInfoModal").modal('hide');
            $("#salesvoidbutton").hide();
            $("#saleseditbutton").hide();
            $("#salesrefundbutton").hide();
            $("#saleundobutton").show();
            $('#infostatus').val('Void');
            $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">Void</span>');
            $("#checkreceivingform")[0].reset();
            var oTable = $('#salesdatatables').dataTable();
            oTable.fnDraw(false);
        }
    }
    if(data.errors)
            {
            
            if(data.errors.salesvoidreason)
            {
                $('#salesvoidreason-error' ).html( data.errors.salesvoidreason[0])
            }
        }
},
});

});

    $('body').on('click', '.saleinfoProductItem', function () {
        var sid = $(this).data('id');
        var docno = $(this).data('voucher');
        var envoice = $(this).data('envoice');
        var store = $(this).data('store');
        var mrc = $(this).data('mrc');
        var vouchertype = $(this).data('vouchertype');
        showsalesinformation(sid,docno,envoice,store,mrc,vouchertype);
    });

    function showsalesinformation(sid,docno,envoice,store,mrc,vouchertype){
        $('#voucherid').val(docno);
        $('#envoiceid').val(envoice);
        $('#infostoreid').val(store);
        $('#infomrc').val(mrc);
        $('#infovouchertype').val(vouchertype);
        $('#infomysales').val('sales');
        $("#salesdeletholdbutton").hide();
        var vstatus='';
        var issalesissettled=0;
        var custvat='';
        var custwithold='';
        var discountprice=0;
        var originalprice=0;
        var additionalpercent=0;
        var salestype=0;
        $('#statusid').val(sid);
        $.ajax({
            type: "GET",
            url: "{{ url('showSaleinfo') }}/"+sid,
            data: "",
            dataType: "",
            beforeSend: function () {
                        tableblock.block({
                                        message:
                                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                    tableblock.block({
                                        message:
                                            '',
                                            timeout: 1,
                                            css: {
                                            backgroundColor: '',
                                            color: '',
                                            border: ''
                                            },
                                });
                                $("#docInfoModal").modal('show');
                                $("#collapseOne").collapse('show');
                                $("#saletable").show();
                                $("#holdtable").hide();
                                $("#docInfoholdItem").hide();
                                $("#docInfosaleItem").show();
                                $("#infopricingTable").show();
                                },
                        success: function (response) {  
                            var vatsitholdsettle=response.vatsitholdsettle;
                            var issalesissettled=response.issalesissettled;
                            var custvat=response.custvat;
                            var custwithold=response.custwithold;
                            var lasteditedate=response.lasteditedate;
                            var authorizedate=response.authorizedate;
                            $('#infocreateddate').text(response.created);
                            $('#lastediteday').html(response.lasteditedate);
                            $('#infoCheckedDate').text(response.checkedate);
                            $('#infoConfirmedDate').text(response.confirmdate);
                            
                            $.each(response.data, function (key, value) { 
                                    switch (value.wholesalexpireflag) {
                                            case 1:
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>Wholesale Expire</label>");
                                            break;
                                            case 2:
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Wholesale</label>");
                                            break;
                                            case 3:
                                            $('#infoDocCustomerType').html("<label class='badge badge-light-warning' strong style='font-size: 12px;'>New Wholesale</label>");
                                            break;
                                            case 4:
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Retail</label>");
                                            break;
                                            case 5:
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Wholesale</label>");
                                            break;
                                            case 6:
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Retail</label>");
                                            break;
                                            default:
                                                if(value.customers.DefaultPrice=="Retailer"){
                                                    $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Retail</label>");
                                                }
                                                else{
                                                $('#infoDocCustomerType').html("<label class='badge badge-light-secondary' strong style='font-size: 12px;'>Wholesale</label>");
                                                }
                                                break;
                                        }
                                    
                                    switch (value.ischecked) {
                                            case 0:
                                                switch (value.ispermitted) {
                                                    case 1:
                                                        $('#reviewinfolbltr').show();
                                                        $('#reviewinfolbl').html('by '+value.authorizedby+' on '+authorizedate);
                                                        break;
                                                    default:
                                                        $('#reviewinfolbltr').hide();
                                                        break;
                                                }
                                                break;
                                                case 1:
                                                    $('#reviewinfolbltr').show();
                                                    $('#reviewinfolbl').html('<div style="color:red;">Required</div>');
                                                    break;
                                            default:
                                                break;
                                        }
                                            $('#infoDocCustomerCategory').text(value.customers.CustomerCategory);
                                            $('#infoDocCustomerId').text(value.customers.Code);
                                            $('#infoDocCustomerName').text(value.customers.Name);
                                            $('#infoTinNumber').text(value.customers.TinNumber);
                                            $('#infoDocCustomerWithold').text(value.customers.Witholding+'%');
                                            $('#infoDocCustomerVat').text(value.customers.VatType+'%');
                                            $('#infoDocInvoiceRefNo').text(value.invoiceNo);
                                            $('#infoDocPaymentType').text(value.PaymentType);
                                            $('#infoDocVoucherType').text(value.VoucherType);
                                            $('#infoDocVoucherNumber').text(value.VoucherNumber);
                                            $('#infoDowitholdNumber').text(value.witholdNumber);
                                            $('#infoDocVatNumber').text(value.vatNumber);
                                            $('#infoDocsaleShop').text(value.stores.Name);
                                            $('#infoDocDate').text(value.CreatedDate);
                                            $('#infoDocholdby').text(value.Username);
                                            $('#infoCheckedby').text(value.CheckedBy);
                                            $('#infoConfirmedby').text(value.ConfirmedBy);
                                            $('#infoPendingby').text(value.ChangeToPendingBy);
                                            $('#infoPendingDate').text(value.ChangeToPendingDate);
                                            $('#infovoidby').text(value.VoidedBy);
                                            $('#infovoidreason').html(value.VoidReason);
                                            $('#inforefundby').text(value.RefundBy);
                                            $('#inforefundate').text(value.RefundDate);
                                            $('#inforefundreason').html(value.RefundReason);
                                            $('#lasteditedby').html(value.lasteditedby);
                                            $('#infovoidate').text(value.VoidedDate);
                                            $('#infounvoidby').text(value.UnvoidBy);
                                            $('#infunvoiddate').text(value.UnVoidDate);
                                            $('#memolbl').html(value.memo);
                                            $('#infowitholdingAmntLbl').text(numformat(value.WitholdAmount.toFixed(2)));
                                            $('#infovatAmntLbl').text(numformat(value.Vat));
                                            $('#infonetpayLbl').text(numformat(value.NetPay));
                                            $('#infonumberofItemsLbl').text(value.totalitems);
                                            $('#infosubtotalLbl').text(numformat(value.SubTotal));
                                            $('#infotaxLbl').text(numformat(value.Tax));
                                            $('#infograndtotalLbl').text(numformat(value.GrandTotal));
                                            $('#infodiscountamountextLbl').html('Discount ('+value.DiscountPercent+'%):');
                                            $('#infodiscountLbl').text(numformat(value.DiscountAmount));
                                            $('#infosubtotali').val(value.BeforeTaxPrice);
                                            $('#infotaxi').val(value.TaxAmount);
                                            $('#infograndtotali').val(value.TotalPrice);
                                            $('#infodiscountin').val(value.DiscountAmount);
                                            $('#infostatus').val(value.Status);
                                            $('#setlmentstatus').val(value.setlmentstatus);
                                            $('#IsPaymentFollowUpClosed').val(value.IsPaymentFollowUpClosed);
                                            $('#customeridinfo').val(value.CustomerId);
                                            vstatus=value.Status;
                                            var p=value.PaymentType;
                                            var withHoldval=value.WitholdAmount;
                                            var vatval=value.Vat;
                                            var netPayval=value.NetPay;
                                            var discounthider=value.DiscountAmount;
                                            var witholdsetle=value.WitholdSetle;
                                            var vatsetled=value.VatSetle;
                                            var custvat=value.customers.VatNumber;
                                            var custwithold=value.customers.Witholding;
                                            var SubTotal=value.SubTotal;
                                            var GrandTotal=value.GrandTotal;
                                            var SalesWithHold=10000;
                                            var vatDeduct=10000; 
                                            additionalpercent=value.creditpercentage;
                                            salestype=value.salestype;
                                            switch (value.PaymentType) {
                                                case 'Credit':
                                                    $('#additionpercentagetr').show();
                                                    break;
                                                default:
                                                    $('#additionpercentagetr').hide();
                                                    break;
                                            }
                                            switch (value.salestype) {
                                                case 1:
                                                    $('.infovatprop').show();
                                                    $('.infosubtotaltxt').text('Sub Total');
                                                    
                                                    break;
                                                default:
                                                    $('.infovatprop').hide();
                                                    $('.infosubtotaltxt').text('Grand Total');
                                                    break;
                                            }
                                            if(vatsetled=='0'){
                                                $('#infovatTitleLblsettled').hide();
                                                $('#infovatTitleLblnotsettled').show();
                                                $('#infovatTitleLbl').html("Vat("+custvat+'%):');
                                            }
                                            if(vatsetled=='1')
                                            {
                                                $('#infovatTitleLblsettled').show();
                                                $('#infovatTitleLblnotsettled').hide();
                                                $('#infovatTitleLbl').html("Vat("+custvat+'%):');
                                            }
                                            if(witholdsetle=='0')
                                            {
                                                $('#infowithodingTitleLblsettled').hide();
                                                $('#infowithodingTitleLblnotsettled').show();
                                                $("#infowithodingTitleLbl").html("WithHold("+custwithold+'%)');
                                            }
                                            if(witholdsetle=='1')
                                            {
                                                $('#infowithodingTitleLblsettled').show();
                                                $('#infowithodingTitleLblnotsettled').hide();
                                                $('#infowithodingTitleLbl').html("WithHold("+custwithold+'%)');
                                            }
                                            if(discounthider<=0||discounthider==null){
                                                    $('#infodiscountTr').hide();
                                                }
                                                if(discounthider>0&&discounthider!=null){
                                                    $('#infodiscountTr').show();
                                                }
                                                if(withHoldval=='0'){
                                                    $("#infowitholdingTr").hide();
                                                    $("#infonetpayTr").hide();
                                                }
                                                if(vatval=='0'){
                                                    $("#infonetpayTr").hide();
                                                    $("#infovatTr").hide();
                                                }
                                                if(withHoldval!='0'){
                                                    $("#infowitholdingTr").show();
                                                    $("#infonetpayTr").show();
                                                }
                                                if(vatval!='0'){
                                                    $("#infonetpayTr").show();
                                                    $("#infovatTr").show();
                                                }
                                            if(vstatus=='pending..'){
                                                    $("#changetopending").hide();
                                                    $("#checksales").show();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                    $("#cancelledsaleslaertinfodiv").hide(); 
                                                    $("#saleundobutton").hide();
                                                    switch (value.ischecked) {
                                                        case 0:
                                                            $('#dividertext').html('<span style="color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">'+vstatus+'</span>');
                                                            $("#saleseditbutton").show();
                                                            $("#salesrefundbutton").show();
                                                            $("#salesvoidbutton").show();
                                                            $("#saleseprintbutton").show();
                                                            break;
                                                        default:
                                                            $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">Review</span>');
                                                            $("#saleseditbutton").hide();
                                                            $("#saleseditbutton").hide();
                                                            $("#salesrefundbutton").hide();
                                                            $("#salesvoidbutton").hide();
                                                            $("#saleseprintbutton").hide();
                                                            break;
                                                    }
                                                }
                                                else if(vstatus=='Checked')
                                                {
                                                    $("#changetopending").show();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").show();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                    $("#cancelledsaleslaertinfodiv").hide(); 
                                                    $("#salesrefundbutton").show();
                                                    $("#salesvoidbutton").show();
                                                    $("#saleseprintbutton").show();
                                                    $("#saleundobutton").hide();
                                                    switch (value.ischecked) {
                                                        case 0:
                                                            $('#dividertext').html('<span style="color:#4e73df;font-weight:bold;text-shadow;1px 1px 10px #4e73df">'+vstatus+'</span>');
                                                            $("#saleseditbutton").show();
                                                            $("#salesrefundbutton").show();
                                                            $("#salesvoidbutton").show();
                                                            $("#saleseprintbutton").show();
                                                            break;
                                                        default:
                                                            $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">Review</span>');
                                                            $("#saleseditbutton").hide();
                                                            $("#saleseditbutton").hide();
                                                            $("#salesrefundbutton").hide();
                                                            $("#salesvoidbutton").hide();
                                                            $("#saleseprintbutton").hide();
                                                            break;
                                                    }
                                                    
                                                
                                                }
                                                else if(vstatus=='Confirmed')
                                                {
                                                $("#changetopending").hide();
                                                $("#checksales").hide();
                                                $("#confirmsales").hide();
                                                $("#confirmcancelsales").hide();
                                                $("#confirmtestsales").hide();
                                                $("#saletable").show();
                                                $("#cancelledsaleslaertinfodiv").hide();         
                                                $("#salesrefundbutton").show();
                                                $("#salesvoidbutton").show();
                                                $("#saleseprintbutton").show();
                                                $("#saleundobutton").hide();
                                                $("#saleseditbutton").hide();
                                                $('#dividertext').html('<span style="color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a">'+vstatus+'</span>');
                                                }
                                                
                                                else if(vstatus=='Refund')
                                                {
                                                    $("#changetopending").hide();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                    $("#cancelledsaleslaertinfodiv").hide();                      
                                                    $("#salesvoidbutton").show();
                                                    $("#saleseprintbutton").show();
                                                    $("#saleundobutton").hide();
                                                    $("#saleseditbutton").hide();
                                                    $("#salesrefundbutton").hide();
                                                    $('#dividertext').html('<span style="color:#858796;font-weight:bold;text-shadow;1px 1px 10px #858796">'+vstatus+'</span>');
                                                }
                                                else if(vstatus=='Void')
                                                {
                                                    $("#changetopending").hide();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                    $("#cancelledsaleslaertinfodiv").hide();                   
                                                    $("#saleseprintbutton").show();
                                                    $("#saleundobutton").show();
                                                    $("#saleseditbutton").hide();
                                                    $("#salesrefundbutton").hide();
                                                    $("#salesvoidbutton").hide();
                                                    $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+vstatus+'</span>');
                                                    
                                                }
                                                
                                                else if(vstatus=="Test"){
                                                        $("#changetopending").hide();
                                                        $("#checksales").hide();
                                                        $("#confirmsales").hide();
                                                        $("#confirmcancelsales").hide();
                                                        $("#confirmtestsales").show();
                                                        $("#saletable").show();
                                                        
                                                        $("#saletable").show();
                                                        $("#alertheadinginfo").html('Test!');
                                                        $("#alertbodyinfo").html('The above sales document number is test!');
                                                        $("#cancelledsaleslaertinfodiv").show(); 
                                                        $("#saleseprintbutton").show();
                                                        $("#saleundobutton").hide();
                                                        $("#saleseditbutton").show();
                                                        $("#salesrefundbutton").hide();
                                                        $("#salesvoidbutton").hide();
                                                        $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+vstatus+'</span>'); 
                                                }
                                                else if(vstatus=="Test-Confirmed"){
                                                        $("#changetopending").hide();
                                                        $("#checksales").hide();
                                                        $("#confirmsales").hide();
                                                        $("#confirmcancelsales").hide();
                                                        $("#confirmtestsales").hide();
                                                        $("#witholdingtablediv").hide();
                                                        $("#alertheadinginfo").html('Test!');
                                                        $("#alertbodyinfo").html('The above sales document number is test!');
                                                        $("#cancelledsaleslaertinfodiv").show();
                                                        $("#saleseprintbutton").show();
                                                        $("#saleundobutton").hide();
                                                        $("#saleseditbutton").hide();
                                                        $("#salesrefundbutton").hide();
                                                        $("#salesvoidbutton").hide(); 
                                                        $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+vstatus+'</span>');
                                                }
                                                else if(vstatus=='Cancel')
                                                {
                                                    $("#changetopending").hide();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").show();
                                                    $("#confirmtestsales").hide();
                                                    $("#alertheadinginfo").html('Cancelled!');
                                                    $("#alertbodyinfo").html('The above sales document number is cancelled!');
                                                    $("#cancelledsaleslaertinfodiv").show(); 
                                                    $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+vstatus+'</span>');
                                                    $('#infosubtotalLbl').text('0.00');
                                                    $('#infotaxLbl').text('0.00');
                                                    $('#infograndtotalLbl').text('0.00');
                                                    $("#saleseprintbutton").show();
                                                    $("#saleseditbutton").show();
                                                    $("#saleundobutton").hide();
                                                    $("#salesrefundbutton").hide();
                                                    $("#salesvoidbutton").hide();
                                                }
                                                else if(vstatus=='Cancel-Confirmed'){
                                                    $("#changetopending").hide();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                    $("#alertheadinginfo").html('Cancelled!');
                                                    $("#alertbodyinfo").html('The above sales document number is cancelled!');
                                                    $("#cancelledsaleslaertinfodiv").show(); 
                                                    $('#dividertext').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+vstatus+'</span>');
                                                    $('#infosubtotalLbl').text('0.00');
                                                    $('#infotaxLbl').text('0.00');
                                                    $('#infograndtotalLbl').text('0.00');
                                                    $("#saleseprintbutton").show();
                                                    $("#saleseditbutton").hide();
                                                    $("#saleundobutton").hide();
                                                    $("#salesrefundbutton").hide();
                                                    $("#salesvoidbutton").hide();
                                                }
                                                else{
                                                    $("#changetopending").hide();
                                                    $("#checksales").hide();
                                                    $("#confirmsales").hide();
                                                    $("#confirmcancelsales").hide();
                                                    $("#confirmtestsales").hide();
                                                }
                            });
                                switch (salestype) {
                                    case 1:
                                        var vi=true;
                                        break;
                                
                                    default:
                                        var vi=false;
                                        break;
                                }
                            var saleschildtable=$('#docInfosaleItem').DataTable({
                                responsive: true,
                                processing: true,
                                serverSide: true,
                                searching: true,
                                paging: false,
                                info: false,
                                searchHighlight: true,
                                destroy:true,
                                "order": [[ 1, "asc" ]],
                                "pagingType": "simple",
                                language: { search: '', searchPlaceholder: "Search here"},
                                "dom": "<'row'<'col-lg-2 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                "<'row'<'col-sm-12'tr>>" +
                                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                                ajax: {
                                url: '/saleinfoslateitemlist/'+sid,
                                type: 'GET',
                                },
                                columns: [
                                { data:'DT_RowIndex'},
                                { data:'id',name:'id',visible:false},
                                { data: 'Code', name: 'Code' },
                                { data: 'ItemName', name: 'ItemName' },
                                { data: 'SKUNumber', name: 'SKUNumber' },
                                { data: 'UOM', name: 'UOM' },
                                { data: 'Quantity', name: 'Quantity' },
                                { data: 'Dprice', name: 'Dprice' },
                                { data: 'UnitPrice', name: 'UnitPrice' },
                                { data: 'Discount', name: 'Discount' },
                                { data: 'BeforeTaxPrice', name: 'BeforeTaxPrice',visible:vi},
                                { data: 'TaxAmount', name: 'TaxAmount',visible:vi },
                                { data: 'TotalPrice', name: 'TotalPrice' }
                                ],
                                columnDefs: [ 
                                            
                                            {
                                                targets: 10,
                                                render: function(data, type, row, meta){
                                                    var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                                    return numberendering(data);
                                                }
                                            },
                                            {
                                                targets: 11,
                                                render: function(data, type, row, meta){
                                                    var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                                    return numberendering(data);
                                                }
                                            },
                                            {
                                                targets: 12,
                                                render: function(data, type, row, meta){
                                                    var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                                    return numberendering(data);
                                                }
                                            }
                                        ],
                                        
                                        "footerCallback": function ( row, data, start, end, display ) {
                                            var api = this.api();
                                            var intVal = function ( i ) {
                                                return typeof i === 'string' ?
                                                    i.replace(/[\$,]/g, '')*1 :
                                                    typeof i === 'number' ?
                                                        i : 0;
                                            };
                                            subtotalwithcredit = api.cells( function ( index, data, node ) {
                                                        return api.row( index ).data().Dprice != 'Type' ?
                                                            true : false;
                                                    }, 10 )
                                                    .data()
                                                    .reduce( function (a, b) {
                                                        return intVal(a) + intVal(b);
                                                    }, 0);
                                                    var percent=parseFloat(additionalpercent/100)+1;
                                                    discountprice=(subtotalwithcredit/percent).toFixed(2);
                                                    originalprice=(parseFloat(subtotalwithcredit)-parseFloat(discountprice)).toFixed(2);
                                                    numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;           
                                                    $('#additionpercentageinfolable').text('('+additionalpercent+'%)');
                                                    $('#additionpercentageifoamount').text(numberendering(originalprice));
                                                
                                        }
                                
                            });
                            switch(issalesissettled){
                                case 0:
                                    $('#witholdingtablediv').hide();
                                    break;
                                default:
                                    $("#witholdwitholdReciept-error").html('');
                                    $("#witholvatReciept-error").html('');
                                    $("#witholdwitholdReciept").val('');
                                    $("#witholvatReciept").val('');
                                    $("#collapseExample").collapse('hide');
                                    $('#witholdingtablediv').show();
                                    var childtable=$('#witholdingTables').DataTable({
                                        responsive: true,
                                        processing: true,
                                        serverSide: true,
                                        searching: true,
                                        paging: false,
                                        info: false,
                                        searchHighlight: true,
                                        destroy:true,
                                        "order": [[ 0, "desc" ]],
                                        "pagingType": "simple",
                                        language: { search: '', searchPlaceholder: "Search here"},
                                        "dom": "<'row'<'col-lg-2 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                        "<'row'<'col-sm-12'tr>>" +
                                        "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                                        ajax: {
                                        url: "{{ url('showsaleswithold') }}/"+sid,
                                        type: 'GET',
                                        },
                                        columns: [
                                            { data: 'id' },
                                            { data:'DT_RowIndex'},
                                            { data: 'VoucherNumber' },
                                            { data: 'invoiceNo' },
                                            { data: 'witholdNumber' },
                                            { data: 'vatNumber' },
                                            { data: 'SubTotal' },
                                            { data: 'WitholdSetle',visible:false },
                                            { data: 'VatSetle',visible:false },
                                            
                                        ],
                                        columnDefs: [ 
                                            {
                                                targets: 6,
                                                render: function(data, type, row, meta){
                                                    var numberendering = $.fn.dataTable.render.number( ',', '.', 2, ).display;
                                                    return numberendering(data);
                                                }
                                            },
                                            {
                                                targets: 0,
                                                orderable:false,
                                                render: function(data, type, row, meta){
                                                    
                                                    return '<input class="btn btn-icon btn-xl recieptcheckbox" name="saleid[]" type="checkbox" value="'+data+'" onclick="checkallitems('+row.SubTotal+');" />';
                                                }
                                            }
                                        ],
                                        "fnRowCallback": function(nRow, aData, iDisplayIndex,iDisplayIndexFull) {
                                                var api = this.api();
                                                var intVal = function (i) {
                                                        return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                                                    };
                                                var witholdsetle = api.column(7).data().reduce(function (a, b) {
                                                                            return intVal(a) + intVal(b);
                                                                        }, 0);
                                                var vatsetle = api.column(8).data().reduce(function (a, b) {
                                                                            return intVal(a) + intVal(b);
                                                                        }, 0);
                                                if(witholdsetle==0 && vatsetle==0){
                                                    $('#removewitholdingrecieptbutton').prop('disabled',true);
                                                } else{
                                                    $('#removewitholdingrecieptbutton').prop('disabled',false);
                                                }
                                                switch(custvat){
                                                    case '0':
                                                        api.column(5).visible(false);
                                                        break;
                                                    default:
                                                        api.column(5).visible(true);                         
                                                }
                                                switch(custwithold){
                                                    case '0':
                                                        api.column(4).visible(false);
                                                        break;
                                                    default:
                                                        api.column(4).visible(true);
                                                }
                                                if (aData.WitholdSetle == 1) {
                                                    for (var i=1;i<=6;i++){
                                                        $(nRow).find('td:eq('+i+')').css({"color": "#1cc88a"});
                                                    }
                                                }
                                                else if(aData.WitholdSetle == 0 && aData.VatSetle == 0){
                                                    for (var i=1;i<=6;i++){
                                                        $(nRow).find('td:eq('+i+')').css({"color": "#ff9f43"});
                                                    }
                                                    
                                                }
                                            }
                                    });
                                    $('#witholdingsubtotal').text(numformat(vatsitholdsettle));
                                    
                                    if(vstatus=="Cancel-Confirmed"||vstatus=="Cancel" ||vstatus=="Test"||vstatus=="Test-Confirmed" ){
                                        $('#witholdingtablediv').hide();
                                    }else{
                                        $('#witholdingtablediv').show();
                                    }
                                    var masterCheck = $("#selectall");
                                    masterCheck.prop("indeterminate", false);
                                    masterCheck.prop("checked", false);
                                    switch(custwithold){
                                        case '2':
                                            var witholdamount=(parseFloat(vatsitholdsettle)*0.02).toFixed(2);
                                            $('#witholdingtablefoot').text('Withold('+custwithold+'%)');
                                            $('#witholdingwithold').text(numformat(witholdamount));
                                            $('#witholdingtableraw').show();
                                            break;
                                            default:
                                                $('#witholdingtableraw').hide();
                                    }
                                    switch(custvat){
                                        case '0':
                                            $('#witholdingvatraw').hide();
                                            break;
                                        default:
                                            var vatamount=(parseFloat(vatsitholdsettle)*(parseFloat(custvat)/100)).toFixed(2);
                                            $('#witholdingvattfoot').text('Vat('+custvat+'%)');  
                                            $('#witholdingvat').text(numformat(vatamount));  
                                            $('#witholdingvatraw').show();  
                                    }
                                    
                            }
            }
        });
    }
        $(function() {
                var masterCheck = $("#selectall");
                masterCheck.on("click", function() {
                    var isMasterChecked = $(this).is(":checked");
                    $('.recieptcheckbox').prop('checked', isMasterChecked);
                    $("#collapseExample").collapse('hide');
                });
        });
        function waitedselectallcheck(){
            var reviewcheck = $('.waitedcheckbox').filter(':checked').length;
            var undoreviewcheck = $('.waitedcheckboxpermitted').filter(':checked').length;
            
            if( $('#waitedselectall').is(':checked') ){
                checkBoxSelection(reviewcheck,undoreviewcheck);
            } 
            else{
                checkBoxUnSelection(reviewcheck,undoreviewcheck);
            }
            
        }
        function checkBoxSelection(reviewcheck,undoreviewcheck){
            if(parseFloat(reviewcheck)==0 && parseFloat(undoreviewcheck)==0){
                toastrMessage('error','Please select at least one checkbok','Error');
                $('.waitedselectall').prop('checked', false); 
            } 
            else if(parseFloat(reviewcheck)>0){
                $('.waitedcheckbox').prop('checked', true);
                assigncheckboxstatus('success');
                reviewdivassignclass('success');
            }
            else if(parseFloat(undoreviewcheck)>0){
                $('.waitedcheckboxpermitted').prop('checked', true);
                assigncheckboxstatus('danger');
                reviewdivassignclass('danger');
            }
        }
        function checkBoxUnSelection(reviewcheck,undoreviewcheck){
            if(parseFloat(undoreviewcheck)>0){
                $('.waitedcheckboxpermitted').prop('checked', false);
            }
            if(parseFloat(reviewcheck)>0){
                $('.waitedcheckbox').prop('checked', false);
            }
            $('#undoreview').hide();
            $('#permit').hide();
            $('#reviewdiv').hide();
        }
        function reviewdivassignclass(type){
            var reviewcheck = $('.waitedcheckbox').filter(':checked').length;
            var undoreviewcheck = $('.waitedcheckboxpermitted').filter(':checked').length;
            switch (type) {
                case 'danger':
                    $('#reviewtitle').text('Undo-Review');
                    $('#reviewdiv').removeClass('alert alert-success');
                    $('#reviewdiv').addClass('alert alert-danger');
                    $('#reviewbody').text('You have selected '+undoreviewcheck+' sales');
                    break;
                default:
                    $('#reviewtitle').text('Review');
                    $('#reviewdiv').removeClass('alert alert-danger');
                    $('#reviewdiv').addClass('alert alert-success');
                    $('#reviewbody').text('You have selected '+reviewcheck+' sales');
                    break;
            }
            $('#reviewdiv').show();
        }
        function assigncheckboxstatus(status){

            $('#waitedselectalldiv').removeClass('custom-control custom-control-danger custom-checkbox');
            $('#waitedselectalldiv').removeClass('custom-control custom-control-success custom-checkbox');
            $('#waitedselectalldiv').removeClass('custom-control custom-control-primary custom-checkbox');
            $('#waitedselectalldiv').addClass('custom-control custom-control-'+status+' custom-checkbox');
        }
        function checkallitemswaitedundoreview(){
            $('.waitedcheckbox').prop('checked', false); //uncheck review
            $('#undoreview').show();
            $('#permit').hide();
            var masterCheck = $("#waitedselectall");
            var numberOfChecked = $('.waitedcheckboxpermitted').filter(':checked').length ;
            var totalCheckboxes=$("input[name='reviewaitedsalesid[]']").length;
            if((parseFloat(totalCheckboxes)==parseFloat(numberOfChecked))){
                masterCheck.prop("indeterminate", false);
                masterCheck.prop("checked", true);
            } else{
                masterCheck.prop("indeterminate", true);
            }
            assigncheckboxstatus('danger');
            reviewdivassignclass('danger');
        }
        
        function checkallitemswaited(){
            $('.waitedcheckboxpermitted').prop('checked', false); //uncheck undoreview
            $('#undoreview').hide();
            $('#permit').show();
            var unchecked=0;
            var masterCheck = $("#waitedselectall");
            var numberOfChecked = $('.waitedcheckbox').filter(':checked').length ;
            var totalCheckboxes=$("input[name='waitedsalesid[]']").length;
            if((parseFloat(totalCheckboxes)==parseFloat(numberOfChecked))){
                masterCheck.prop("indeterminate", false);
                masterCheck.prop("checked", true);
            } else{
                masterCheck.prop("indeterminate", true);
            }
            assigncheckboxstatus('success');
            reviewdivassignclass('success');
        }
        function checkallitems(subtotal){
            var unchecked=0;
            var masterCheck = $("#selectall");
            var numberOfChecked = $('.recieptcheckbox').filter(':checked').length ;
            var totalCheckboxes=$("input[name='saleid[]']").length;
            $("#collapseExample").collapse('hide');
            $("#witholdwitholdReciept-error").html('');
            $("#witholvatReciept-error").html('');
            $("#witholdwitholdReciept").val('');
            $("#witholvatReciept").val('');
            if((parseFloat(totalCheckboxes)==parseFloat(numberOfChecked))){
                masterCheck.prop("indeterminate", false);
                masterCheck.prop("checked", true);
                
            }
            else{
                masterCheck.prop("indeterminate", true);
            }
        }
        $("#removewitholdingrecieptbutton").click(function(){
            $("#collapseExample").collapse('hide');
            var saleid=$('#statusid').val();
            var setlmentstatus=$('#setlmentstatus').val();
            var IsPaymentFollowUpClosed=$('#IsPaymentFollowUpClosed').val();
            var numberOfChecked = $('.recieptcheckbox').filter(':checked').length ;
            switch(numberOfChecked){
                case 0:
                    toastrMessage('error','Please select the sales to remove','Remove');
                    break;
                default:
                    if(setlmentstatus==1|| setlmentstatus==2 || IsPaymentFollowUpClosed==1 ){
                        toastrMessage('error','Can not removed because this credit sales has been settled!','Error');
                    } else{
                        swal.fire({
                            title: "Notice",
                            icon: 'info',
                            html: "Are you sure do you want remove sale setlement",
                            type: "warning",
                            showCancelButton: !0,
                            allowOutsideClick: false,
                            cancelButtonText: "Cancel",
                            confirmButtonClass: "btn-info",
                            cancelButtonClass: "btn-danger",
                            confirmButtonText: "Remove",
                            }).then(function (e) {
                            if (e.value === true) {
                                    var checkid=$('.recieptcheckbox:checked').map(function(){
                                    return $(this).val()
                                    }).get().join(",");
                                    var notcheckid=$('.recieptcheckbox:not(:checked)').map(function(){
                                    return $(this).val()
                                    }).get().join(",");  
                                    if(notcheckid==""){
                                        var notchecked=0;
                                        } else{
                                        var notchecked=notcheckid;
                                        }
                                    $.ajax({
                                        type: "GET",
                                        url: "{{ url('settleremove') }}/"+checkid+"/"+notchecked+"/"+saleid,
                                        beforeSend: function () {
                                            pageSection.block({
                                                    message:
                                                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                                    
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
                                    
                                            pageSection.block({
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
                                        success: function (response) {
                                            switch(response.message){
                                                case 'remove':
                                                    var oTable = $('#witholdingTables').dataTable();
                                                    oTable.fnDraw(false);
                                                    var masterCheck = $("#selectall");
                                                    masterCheck.prop("checked", false);
                                                    toastrMessage('success','Successfully removed sales','Remove');
                                                    switch(response.isvatsettled){
                                                        case 1:
                                                            $('#infovatTitleLblsettled').show();
                                                            $('#infovatTitleLblnotsettled').hide();
                                                            break;
                                                        default:
                                                            $('#infovatTitleLblsettled').hide();
                                                            $('#infovatTitleLblnotsettled').show();  
                                                    }
                                                    switch(response.iswitholdsettled){
                                                        case 1:
                                                            $('#infowithodingTitleLblsettled').show();
                                                            $('#infowithodingTitleLblnotsettled').hide();
                                                            break;
                                                        default:
                                                            $('#infowithodingTitleLblsettled').hide();
                                                            $('#infowithodingTitleLblnotsettled').show();
                                                    }
                                                    break;
                                                case 'notremove':
                                                    toastrMessage('error','Impossible to remove the settlment of this sales','Remove');
                                                    break;    
                                                default:
                                            }
                                        }
                                    }); 
                            } else {
                                e.dismiss;
                                
                            }
                        }, function (dismiss) {
                            return false;
                        })
                    }
            }
        });
        function salespermit(checkid){
            $.ajax({
                type: "GET",
                url: "{{ url('salespermit') }}/"+checkid,
                beforeSend: function () {
                    pageSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    pageSection.block({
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
                success: function (response) {
                    switch (response.success) {
                        case 200:
                            toastrMessage('success','The sales data is successfully permitted','Permit');
                            $('#waitedpendingmodal').modal('hide');
                            $('.waitedselectall').prop('checked', false); 
                            assigncheckboxstatus('primary');
                            refreshsalestables();
                            break;
                        default:
                            toastrMessage('error','There is error please contact the support team','Permit');
                            break;
                    }
                }
            });
        }

        function reviewsalespermit(checkid){
            $.ajax({
                type: "GET",
                url: "{{ url('reviewsalespermit') }}/"+checkid,
                beforeSend: function () {
                    pageSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                    pageSection.block({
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
                success: function (response) {
                    switch (response.success) {
                        case 200:
                            toastrMessage('success','The sales data is successfully undo reviewed','Undo-review');
                            $('#waitedpendingmodal').modal('hide');
                            $('.waitedselectall').prop('checked', false); 
                            
                            assigncheckboxstatus('primary');
                            refreshsalestables();
                            break;
                        default:
                            toastrMessage('error','There is error please contact the support team','Undo-Review');
                            break;
                    }
                }
            });
        }
        
        $("#permit").click(function(){
                var numberOfChecked = $('.waitedcheckbox').filter(':checked').length;
                switch (numberOfChecked) {
                    case 0:
                        toastrMessage('error','Please select the sales record','Permit');
                        break;
                    default:
                        var checkid=$('.waitedcheckbox:checked').map(function(){
                            return $(this).val()
                            }).get().join(",");
                            permitconfirmessages(checkid);
                        break;
                }
        });
        $("#undoreview").click(function(){
            var numberOfChecked = $('.waitedcheckboxpermitted').filter(':checked').length;
            switch (numberOfChecked) {
                case 0:
                    toastrMessage('error','Please select the sales record','Undo-review');
                    break;
            
                default:
                    var checkid=$('.waitedcheckboxpermitted:checked').map(function(){
                            return $(this).val()
                            }).get().join(",");
                            reviewconfirmessages(checkid);
                    break;
            }
        });
        function reviewconfirmessages(checkid){
            var undoreviewcheck = $('.waitedcheckboxpermitted').filter(':checked').length;
            swal.fire({
                title: "Notice",
                icon: 'warning',
                html: "Are you sure do you to undo-review  "+undoreviewcheck+" selected sales",
                type: "warning",
                showCancelButton: !0,
                allowOutsideClick: false,
                cancelButtonText: "Cancel",
                confirmButtonClass: "btn-info",
                cancelButtonClass: "btn-danger",
                confirmButtonText: "Ok",
                }).then(function (e) {
                if (e.value === true) {
                    reviewsalespermit(checkid);
                } else {
                    e.dismiss;
                    
                }
            }, function (dismiss) {
                return false;
            })
        }
        function permitconfirmessages(checkid){
                var reviewcheck = $('.waitedcheckbox').filter(':checked').length;
                swal.fire({
                    title: "Notice",
                    icon: 'warning',
                    html: "Are you sure do you to review "+reviewcheck +" selected sales",
                    type: "warning",
                    showCancelButton: !0,
                    allowOutsideClick: false,
                    cancelButtonText: "Cancel",
                    confirmButtonClass: "btn-info",
                    cancelButtonClass: "btn-danger",
                    confirmButtonText: "Ok",
                    }).then(function (e) {
                    if (e.value === true) {
                        salespermit(checkid);
                    } else {
                        e.dismiss;
                        
                    }
                }, function (dismiss) {
                    return false;
                })
        }
        $("#addwitholdingrecieptbutton").click(function(){
            var saleid=$('#statusid').val();
            $('#witholdwitholdReciept').val('');
            $('#witholvatReciept').val('');
            $('#witholdwitholdReciept-error').html('');
            $('#witholvatReciept-error').html('');
            var numberOfChecked = $('.recieptcheckbox').filter(':checked').length ;
            switch(numberOfChecked){
                case 0:
                    toastrMessage('error','Please select the sales record','Reciept');
                    break;
                default:
                    var checkid=$('.recieptcheckbox:checked').map(function(){
                    return $(this).val()
                    }).get().join(",");
                    var notcheckid=$('.recieptcheckbox:not(:checked)').map(function(){
                    return $(this).val()
                    }).get().join(",");  
                    if(notcheckid==""){
                        var notchecked=0;
                        } else{
                        var notchecked=notcheckid;
                        }
                    
                    $.ajax({
                        type: "GET",
                        url: "{{ url('settlereceipt') }}/"+checkid+"/"+notchecked+"/"+saleid,
                        success: function (response) {
                            switch(response.message){
                                case "settle":
                                    $('#witholdSubtotal').html('<b>'+numformat(response.sumOfChecked)+'</b>');
                                    $("#collapseExample").collapse('show');
                                    switch(response.vatamount){
                                        case -1:
                                            $('#witholdvatAmountdiv').hide();
                                            $('#witholvatRecieptdiv').hide();
                                            break;
                                        default:
                                            $('#witholdvatAmountlabel').text('Vat('+response.vat+'%)');
                                            $('#witholdvatAmount').html('<b>'+numformat(response.vatamount)+'</b>');
                                            $('#witholdvatAmountdiv').show();
                                            $('#witholvatRecieptdiv').show(); 
                                    }
                                    switch(response.witholdAmount){
                                        case -1:
                                            $('#witholdwitholdAmountdiv').hide();
                                            $('#witholdRecieptdiv').hide();
                                            break;
                                        default:
                                            $('#witholdwitholdAmountlabel').text('Withold('+response.withold+'%)');
                                            $('#witholdwitholdAmount').html('<b>'+numformat(response.witholdAmount)+'</b>');
                                            $('#witholdwitholdAmountinput').val(response.witholdAmount);
                                            $('#witholdwitholdpercentinput').val(response.withold);
                                            $('#witholdwitholdAmountdiv').show();
                                            $('#witholdRecieptdiv').show();
                                    }
                                    break;
                                default:
                                    toastrMessage('error','You can not settle this sales deduction please check selected sub total','Error');
                                    $("#collapseExample").collapse('hide');
                            }
                        }
                    });
                    
            }
        });
        
        $("#settlewitholdbtn").click(function(){
            var form = $("#holdInfo");
            var formdata = form.serialize();
            var checkid=$('.recieptcheckbox:checked').map(function(){
                    return $(this).val()
                    }).get().join(",");
            $.ajax({
                type: "POST",
                url: "{{ url('salesetle') }}/"+checkid,
                data: formdata,
                dataType: "json",
                beforeSend: function () {
                    $('#settlewitholdbtnloadid').prop('disabled',true);
                    $('#settlewitholdbtnloadid').addClass('spinner-border spinner-border-sm');
                    $('#settlewitholdbtnsaveid').addClass('sml-25 align-middle').text('Please wait...');
                    pageSection.block({
                                message:
                                '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                                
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
                    $('#settlewitholdbtnloadid').prop('disabled',false);
                    $('#settlewitholdbtnloadid').removeClass('spinner-border spinner-border-sm');
                    $('#settlewitholdbtnsaveid').text('Settle');
                    pageSection.block({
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
                success: function (response) {
                    if(response.errors){
                        if(response.errors.witholdNumber){
                            var text=response.errors.witholdNumber[0];
                            text = text.replace("number", "reciept");
                            $('#witholdwitholdReciept-error').text(text);
                        }
                        if(response.errors.vatNumber){
                            var text=response.errors.vatNumber[0];
                            text = text.replace("number", "reciept");
                            $('#witholvatReciept-error').text(text);
                        }
                    }
                    if(response.success){
                        $("#collapseExample").collapse('hide');
                        var oTable = $('#witholdingTables').dataTable();
                        oTable.fnDraw(false);
                        var masterCheck = $("#selectall");
                        masterCheck.prop("checked", false);
                        toastrMessage('success','Successfully settled sales','Settle');
                        switch(response.isvatsettled){
                            case '1':
                                $('#infovatTitleLblsettled').show();
                                $('#infovatTitleLblnotsettled').hide();
                                break;
                            default:
                                $('#infovatTitleLblsettled').hide();
                                $('#infovatTitleLblnotsettled').show();  
                        }
                        switch(response.iswitholdsettled){
                            case '1':
                                $('#infowithodingTitleLblsettled').show();
                                $('#infowithodingTitleLblnotsettled').hide();
                                break;
                            default:
                                $('#infowithodingTitleLblsettled').hide();
                                $('#infowithodingTitleLblnotsettled').show();
                                    
                        }
                    }
                }
            });
        });
        $("#closedwitholdsettlebutton").click(function(){
            $("#collapseExample").collapse('hide');
        });
            $('body').on('click', '.enVoice', function () {
                var id = $(this).data('id');
                var link=$(this).data('link');
                window.open(link, 'Sale Report', 'width=1200,height=800,scrollbars=yes');
            });
            
            $('#confirmtestsales').click(function(){
                var id = $('#statusid').val();
                Swal.fire({
                        title: 'Notice!',
                        html: "Are You sure do you want to confirm this test sales",
                        icon: 'warning',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonText: 'Confirm',
                        customClass: {
                        confirmButton: 'btn btn-info',
                        cancelButton: 'btn btn-danger ml-1'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                        $.ajax({
                            type: "GET",
                            url: "{{ url('canceltestconfirm') }}/"+id,
                            data: "",
                            dataType: "",
                                beforeSend: function () {
                                    pageSection.block({
                                    message:
                                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                pageSection.block({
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
                            success: function (response) {
                                if(response.success){
                                    toastrMessage('success','The document has been successfully confirmed','Test-Confirmed');
                                    var oTable = $('#salesdatatables').dataTable();
                                    oTable.fnDraw(false);
                                    $('#docInfoModal').modal('hide');
                                }
                            }
                        });
                        
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            
                        }
                    });
            });
            $('#confirmcancelsales').click(function(){
                var id = $('#statusid').val();
                var docno = $('#voucherid').val();
                var envoice = $('#envoiceid').val();
                    var msg='';
                    if(docno!=0 && envoice==0){
                        msg="Are you sure do you want to confirm this sales FS number <b>"+docno+"</b>";
                    }
                    else if(docno==0 && envoice!=0){
                        msg="Are you sure do you want to confirm this sales invoice number <b>"+envoice+"</b>";
                    }
                    else if(docno!=0 && envoice!=0){
                        msg="Are you sure do you want to confirm this sales document number <b>"+docno+"</b>";
                    }
                                Swal.fire({
                                    title: 'Notice!',
                                    html: msg,
                                    icon: 'warning',
                                    showCancelButton: true,
                                    allowOutsideClick: false,
                                    confirmButtonText: 'Confirm',
                                    customClass: {
                                    confirmButton: 'btn btn-info',
                                    cancelButton: 'btn btn-danger ml-1'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                            $.get("{{ url('cancelsaleconfirm') }}/"+id, function (data, textStatus, jqXHR) {
                                    if(data.success){
                                    
                                        toastrMessage('success','The document has been successfully confirmed','Cancel-Confirmed');
                                            var oTable = $('#salesdatatables').dataTable();
                                            oTable.fnDraw(false);
                                            $('#docInfoModal').modal('hide');
                                    }
                                    else{
                                        toastrMessage('error','Whhops There is un expectd error please contact the support team ','System Error');
                                    }
                                });
                        
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                        }
                    });
                
            });
        $('body').on('click', '.saleeditProduct', function () {
            var id = $(this).data('id');
            var status = $(this).data('status');
            salesEdit(id,status);
            });
        $('#saleseditbutton').click(function(){
            var id=$('#statusid').val();
            var status=$('#infostatus').val();
            var mysales=$('#infomysales').val();
            switch (mysales) {
                case 'sales':
                    salesEdit(id,status);
                    break;
            
                default:
                    holdsalesEdit(id);
                    break;
            }
        });
        $('#salesdeletholdbutton').click(function(){
                $("#examplemodal-delete").modal('show');
                $("#deleteBtnItemChild").hide();
                $("#deleteBtn").show();
                $("#deleteBtnsaleItemChild").hide();
                var sid=$('#statusid').val();
                $('#did').val(sid);
        });
        
        $('#saleseprintbutton').click(function(){
                var id=$('#statusid').val();
                var link="/salereport/"+id;
                window.open(link, 'Sale Report', 'width=1200,height=800,scrollbars=yes');
        });
        $('#salesvoidbutton').click(function(){
            var status=$('#infostatus').val();
            var id=$('#statusid').val();
            salevoid(status,id);
        });
        $('#saleundobutton').click(function(){
            var voucher = $('#voucherid').val();
            var envoice = $('#envoiceid').val();
            var mrc= $('#infomrc').val();
            var vtype =  $('#infovouchertype').val();
            var status=$('#infostatus').val();
            var id=$('#statusid').val();
            saleunvoid(status,voucher,envoice,vtype,mrc,id);
        });
        $('#salesrefundbutton').click(function(){
            var status=$('#infostatus').val();
            var id=$('#statusid').val();
            salerefund(status,id);
        }); 
    function holdsalesEdit(id){
        var customer='';
        $("#saveupbutton").hide();
        $("#mysales").val('hold');
        $("#savenewbutton").hide();
        $('#canceldocdiv').hide();
        $('#testlabeldiv').hide();
        $("#cancelledsaleslaertdiv").hide();        
        $("#savebutton").hide();
        $("#savebuttonvoid").hide();
        $("#proformasavebutton").hide();
        $("#savebuttonhold").show();
        $("#savebuttoncopy").show();
        $("#adds").show();
        $("#voucherType option[value=Fiscal-Receipt]").show();
        $("#pricetable").show();
        $("#iteminfo").hide();
        $('#docInfoItem').hide();
        $("#exampleModalScrollableTitleNew").html('Edit hold sales');
        $("#witholdingTr").show();
        $("#netpayTr").show();
        $("#vatTr").show();
        $("#calcutionhide").val('1');
        $('#colorCheck6value').val('1');
        $('#istrigger').val(1);
        $('#statusdisplay').html('<span style="color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">Hold</span>');
            $.ajax({
                type: "GET",
                url: "{{ url('showhold') }}/"+id,
                data: "",
                dataType: "",
                beforeSend: function () {
                        pageSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                    pageSection.block({
                                        message:
                                            '',
                                            timeout: 1,
                                            css: {
                                            backgroundColor: '',
                                            color: '',
                                            border: ''
                                            },
                                        
                                });
                                $("#inlineForm").modal('show');
                                $("#docInfoModal").modal('hide');
                            },
                success: function (response) {
                    $.each(response.salehold, function (index, value) { 
                        $('#id').val(value.id);
                        $('#istrigger').val(0);
                        $('#voucherType').select2('destroy');
                        $('#voucherType').val(value.VoucherType).select2();
                        $("#oldevouchertype").val(value.VoucherType);
                        $('#paymentType').select2('destroy');
                        $('#paymentType').val(value.PaymentType).select2();
                        $('#voucherNumber').val(value.VoucherNumber);
                        $('#date').val(value.VoidedDate);
                        $('#store').val(value.StoreId);
                        $('#saleType').val(value.type);
                        $('#storeedit').val(value.stores.Name);
                        $('#discountamountli').val(value.DiscountAmount);
                        $('#witholdingAmntin').val(value.WitholdAmount);
                        $('#netpayin').val(value.NetPay);
                        $('#vatAmntin').val(value.Vat);
                        $('#subtotali').val(value.SubTotal);
                        $('#taxi').val(value.Tax);
                        $('#grandtotali').val(value.GrandTotal);
                        $('#witholdMinAmounti').val(10000);
                        $('#servicewitholdMinAmounti').val(0);
                        $('#vatAmount').val(10000);
                        $('#numberofItemsLbl').html(value.totalitems);
                        switch (value.customers.DefaultPrice) {
                                case 'Wholeseller':
                                    if(parseFloat(value.customers.salesamount)>parseFloat(value.customers.CreditLimit)){
                                        customer="Wholesale";
                                    } else{
                                        customer="Wholesale Expire"; 
                                    }
                                
                                    break;
                                
                                default:
                                    customer="Retail";  
                                    break;
                            }
                        $('#cdefaultPricehidden').text(customer);
                        $('#customer').val(value.customers.id).trigger('change');
                        var voucherTypeVal=value.VoucherType;
                        var discounthider=value.DiscountAmount;
                        var defaultPriceVal=value.customers.defualPrice;
                        var salesamount=value.customers.salesamount
                        var invoiceNo=value.invoiceNo;
                        if(discounthider<=0||discounthider==null){
                            $('#discountTr').hide();
                        }
                        if(discounthider>0&&discounthider!=null){
                            $('#discountTr').show();
                        }
                    });
                    
                    listofholdsalesitem(response.saleholchild,customer);
                }
            });
    }
    function salesEdit(id,status){
                var customer='';
                var store='';
                var paymentype='';
                var iscreditallow='';
                var additionalpercent=0;
                var totalcredit=0;
                var alltotalcredit=0;
                var alltotaldebit=0;
                var totalnetpay=0;
                var alltotalnetpay=0;
                var totalcreditwithouthisales=0;
                var setleamount=0;
                var outstandungbalance=0;
                var alloutstandungbalance=0;
                var creditmaxLimit=0;
                var maximumcredit=0;
                var creditflag=0;
                var mrc='';
                var mrcid='';
                var voucherTypeVal='';
                $('#salestatus').val(status);
                $('#istrigger').val(1);
                $('#istoincrementenvoice').val(0);
                $("#mysales").val('sales');
                $('#docInfoItem').hide();
                $('#proformasavebutton').hide();
                $("#cancelledsaleslaertdiv").hide();
                $('#canceldocdiv').show();
                $('#testlabeldiv').show();
                $('#customerInfoCardDiv').show();
                $('#savesaveid').text('Update');
                $("#savebuttonvoid").text('Update');
                $('#proformaNumber').empty();
                $('.Dprice').empty();
                $("#voucherType option[value=Fiscal-Receipt]").show();
                $("#invoiceNo").prop("readonly", true);
                $("#voucherNumber").prop("readonly", true);
                $("#store option[data-status!='0']").prop("disabled", false);
                if(status=='pending..'||status=='Checked' || status=="Test" || status=="Cancel"){
                    $("#dynamicTable").show();
                    $("#exampleModalScrollableTitleNew").html('Edit sales');
                    $("#pricetable").show();
                    $("#datatable-crud-childdiv").hide();
                    $("#datatable-crud-childsalediv").hide();
                    $("#adds").show();
                    $("#saveupbutton").hide();
                    $("#savebuttonhold").hide();
                    $("#savebuttoncopy").hide();
                    $('#myModalLabel333').html("Update Sale");
                    $('#id').val(id);
                        $.ajax({
                            type: "GET",
                            url: "{{ url('editsales') }}/"+id,
                                    beforeSend: function () {
                                        pageSection.block({
                                        message:
                                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mt-0">Loading Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
                                    pageSection.block({
                                                        message:
                                                            '',
                                                            timeout: 1,
                                                            css: {
                                                            backgroundColor: '',
                                                            color: '',
                                                            border: ''
                                                            },
                                                    });
                                    
                                    $("#docInfoModal").modal('hide');
                                    $("#inlineForm").modal('show');
                                },
                                success: function (response) { 
                                    $.each(response.data, function (key, value) {
                                            $('#saleType').select2('destroy');
                                            $('#saleType').val(value.type).select2();
                                            $('#proformaNumber').append('<option selected value="' +value.proforma_id+ '">' + value.proforma_id + '</option>');
                                            $('#proformaNumber').select2();
                                            $('#istrigger').val(0);
                                            $('#store').select2('destroy');
                                            $('#store').val(value.stores.id).select2();
                                            $("#store option[data-status!="+value.stores.id+"]").prop("disabled", true);
                                            $('#voucherType').select2('destroy');
                                            $('#voucherType').val(value.VoucherType).select2();
                                            $('#salestype').select2('destroy');
                                            $('#salestype').val(value.salestype).select2();
                                            $("#oldevouchertype").val(value.VoucherType);
                                            $('#voucherNumber').val(value.VoucherNumber);
                                            $('#invoiceNo').val(value.invoiceNo);
                                            $('#voucherNumberhide').val(value.VoucherNumber);
                                            $('#invoiceNohide').val(value.invoiceNo);
                                            $('#date').val(value.CreatedDate);
                                            mrc=value.CustomerMRC!=null?value.CustomerMRC:'';
                                            $('#CustomerMRChidden').val(mrc);
                                            $('#storeedit').val(value.stores.Name);
                                            $('#salecounti').val(value.Common);
                                            $('#memo').val(value.memo);
                                            $('#status').val(value.Status);
                                            $('#checkstatus').val(value.Status);
                                            $('#numberofItemsLbl').html(value.totalitems);
                                            $('#numbercounti').val(value.totalitems);
                                            var SubTotal=value.SubTotal;
                                            $('#subtotalLbl').html(numformat(SubTotal));
                                            $('#taxLbl').html(numformat(value.Tax));
                                            $('#grandtotalLbl').html(numformat(value.GrandTotal));
                                            $('#discountamountLbl').html(numformat(value.DiscountAmount));
                                            $('#discountamountextLbl').html('Discount ('+value.DiscountPercent+'%):');
                                            $('#witholdingAmntLbl').html(numformat(value.WitholdAmount));
                                            $('#netpayLbl').html(numformat(value.NetPay));
                                            $('#vatAmntLbl').html(numformat(value.Vat));
                                            $('#witholdingAmntin').val(value.WitholdAmount);
                                            $('#netpayin').val(value.NetPay);
                                            $('#vatAmntin').val(value.Vat);
                                            $('#subtotali').val(value.SubTotal);
                                            $('#taxi').val(value.Tax);
                                            $('#grandtotali').val(value.GrandTotal);
                                            $('#discountamountli').val(value.DiscountAmount);
                                            $('#discountpercenti').val(value.DiscountPercent);
                                            $('#voidReaon').val(value.VoidReason);
                                            $('#witholdMinAmounti').val(10000);
                                            $('#servicewitholdMinAmounti').val(0);
                                            $('#vatAmount').val(10000);
                                            $('#cdefaultPricehidden').text(customer);
                                            $('#customer').select2('destroy');
                                            $('#customer').val(value.customers.id).select2();
                                            $('#cname').text(value.customers.Name);
                                            $('#ccategory').text(value.customers.CustomerCategory);
                                            $('#ctinNumber').text(value.customers.TinNumber);
                                            $('#cvat').text(value.customers.VatType+"%");
                                            $('#witholdPercenti').val(value.customers.Witholding);
                                            $('#vatPercenti').val(value.customers.VatType);
                                            $('#creditsalesallow').val(value.customers.IsAllowedCreditSales);
                                            $('#cwithold').html(value.customers.Witholding+"%");
                                            $('#CreditLimit').val(value.customers.CreditLimit);
                                            $('#customSwitch10value').val(value.wholesalexpireflag);
                                            $('#MinimumPurchaseAmount').val(value.customers.MinimumPurchaseAmount);
                                            $('#creditsalesallow').val(value.customers.IsAllowedCreditSales);
                                            $('#creditsalesminamount').text(numformat(value.customers.CreditSalesLimitStart));
                                            $('#creditsalesminamounti').val(value.customers.CreditSalesLimitStart);
                                            $('#creditsalespaymenterm').text(value.customers.CreditSalesLimitDay);
                                            $('#creditsalespaymenterminput').val(value.customers.CreditSalesLimitDay);
                                            $('#creditsalesadditionalpercent').text(value.customers.CreditSalesAdditionPercentage);
                                            $('#creditpercentage').val(value.customers.CreditSalesAdditionPercentage);
                                            $('#firstpurchaseamount').text(numformat(value.customers.MinimumPurchaseAmount));
                                            $('#daysperiod').text(value.customers.CreditLimitPeriod);
                                            $('#daysperiodamount').text(numformat(value.customers.CreditLimit));
                                            $('#customerid').val(value.customers.id);
                                            switch (value.salestype) {
                                                case 1:
                                                        $('.vatproperty').show();
                                                        $('.invprop').show();
                                                        $('#beforeAfterTax').html("Before Tax");
                                                        $('.subtotaltxt').html('Sub Total');
                                                    break;
                                            
                                                default:
                                                        $('.vatproperty').hide();
                                                        $('.invprop').hide();
                                                        $('#beforeAfterTax').html('Total');
                                                        $('.subtotaltxt').html('Grand Total');
                                                    break;
                                            }
                                            switch (value.customers.SettleAllOutstanding){
                                                case 1:
                                                    $('#settleaoutstandingforcreditsales').text("Yes");
                                                    $('#remainingcreditbalancetr').show();
                                                    break;
                                                default:
                                                    $('#settleaoutstandingforcreditsales').text("No");
                                                    $('#remainingcreditbalancetr').hide();
                                                    break;
                                            }
                                            switch (value.customers.DefaultPrice) {
                                                case 'Wholeseller': 
                                                        $('#wholesalecustomerinfodiv').show();
                                                        switch (value.customers.IsWholesaleBefore) {
                                                            case 0: //this customer is new wholesales
                                                                switch (value.wholesalexpireflag) {
                                                                    case 1: //sales data is saved in wholesalexpire but now the customer is New Wholesale
                                                                        customer="Wholesale Expire";
                                                                        $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                        $('#iswholesalexpireswitch').prop('checked', false);
                                                                        $('#labelcustomSwitch10').hide();
                                                                        $('#labeliswholesalexpireswitch').show();
                                                                    
                                                                    break;
                                                                    case 2: //sales data is saved in wholesalexpire->to Wholesale but now the customer is New Wholesale
                                                                        customer="Wholesale";
                                                                        $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                        $('#iswholesalexpireswitch').prop('checked', true);
                                                                        $('#labelcustomSwitch10').hide();
                                                                        $('#labeliswholesalexpireswitch').show();
                                                                        
                                                                    break;
                                                                    case 3: //the sale is save is new wholesale now also new wholesale
                                                                        if(parseFloat(value.SubTotal)<parseFloat(value.customers.MinimumPurchaseAmount)){
                                                                            customer="Retail";
                                                                            $('#cdefaultPrice').html("<label class='badge badge-light-primary strong style='font-size: 12px;'>"+customer+"</label>");
                                                                            $('#iswholesalexpireswitch').prop('checked', false);
                                                                            $('#iscustomernewholesale').val('0');
                                                                            $('#labeliswholesalexpireswitch').show();
                                                                            $('#labelcustomSwitch10').hide();
                                                                            $('#customSwitch10value').val(4);
                                                                            
                                                                        } else{
                                                                            customer="New Wholesale";
                                                                            $('#cdefaultPrice').html("<label class='badge badge-light-warning' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                            $('#iswholesalexpireswitch').prop('checked', true);
                                                                            $('#iscustomernewholesale').val('0');
                                                                            $('#labeliswholesalexpireswitch').show();
                                                                            $('#labelcustomSwitch10').hide(); 
                                                                            $('#customSwitch10value').val(3);
                                                                        }
                                                                    break;
                                                                    case 4: //the sale is saved newholesale is switched to retail now the customer is newholesale
                                                                        customer="Retail";
                                                                        $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                        $('#iswholesalexpireswitch').prop('checked', false);
                                                                        $('#iscustomernewholesale').val('1');
                                                                        $('#labeliswholesalexpireswitch').show();
                                                                        $('#labelcustomSwitch10').hide();
                                                                        
                                                                    break; 
                                                                    case 6: //sales data is saved in retails but now the customer is new wholesales
                                                                        customer="Retail"; 
                                                                        $('#iswholesalexpireswitch').prop('checked', false);
                                                                        $('#labelcustomSwitch10').hide(); 
                                                                        $('#labeliswholesalexpireswitch').show();
                                                                        $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                    break;
                                                                    default: //we see this part later and also we check also case 5 later
                                                                        break;
                                                                }
                                                            break;
                                                            default: //the customer is wholesales
                                                            //we have to check the prevoius sales
                                                                    switch (value.wholesalexpireflag) {
                                                                        case 1:
                                                                            if(parseFloat(value.customers.salesamount)<parseFloat(value.customers.CreditLimit)){
                                                                                customer="Wholesale Expire";
                                                                                $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                $('#iswholesalexpireswitch').prop('checked', false);
                                                                                $('#labelcustomSwitch10').show();
                                                                                $('#labeliswholesalexpireswitch').hide();
                                                                                $('#customSwitch10value').val(1);
                                                                            } else{
                                                                                customer="Wholesale";
                                                                                $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                $('#iswholesalexpireswitch').prop('checked', false);
                                                                                $('#customSwitch10').prop('checked', false);
                                                                                $('#labelcustomSwitch10').hide();
                                                                                $('#labeliswholesalexpireswitch').hide();
                                                                                $('#customSwitch10value').val(5); 
                                                                            }
                                                                            break;
                                                                            case 2: 
                                                                            customer="Wholesale";
                                                                            $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                            if(parseFloat(value.customers.salesamount)<parseFloat(value.customers.CreditLimit)){ // if the sales wholesalexpire and switched to wholesale display the swith button
                                                                                $('#iswholesalexpireswitch').prop('checked', false);
                                                                                $('#customSwitch10').prop('checked', true);
                                                                                $('#labelcustomSwitch10').show();
                                                                                $('#labeliswholesalexpireswitch').hide();
                                                                                $('#customSwitch10value').val(2); 
                                                                            } else{ // its not wholesale expire hide switch
                                                                                $('#iswholesalexpireswitch').prop('checked', false);
                                                                                $('#customSwitch10').prop('checked', false);
                                                                                $('#labelcustomSwitch10').hide();
                                                                                $('#labeliswholesalexpireswitch').hide();
                                                                                $('#customSwitch10value').val(5); 
                                                                            }
                                                                            
                                                                        break;
                                                                            case 3: // saved in newholesale now the customer is wholesale
                                                                                customer="Wholesale";
                                                                                $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                $('#iswholesalexpireswitch').prop('checked', false);
                                                                                $('#customSwitch10').prop('checked', false);
                                                                                $('#labelcustomSwitch10').hide();
                                                                                $('#labeliswholesalexpireswitch').hide();
                                                                                $('#customSwitch10value').val(5);
                                                                                
                                                                            break;
                                                                            case 6://prevous data is saved in retail now the customer is wholesale expire or wholesales
                                                                                if(parseFloat(value.customers.salesamount)<parseFloat(value.customers.CreditLimit)){
                                                                                    customer="Wholesale Expire";
                                                                                    $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                    $('#iswholesalexpireswitch').prop('checked', false);
                                                                                    $('#customSwitch10').prop('checked', false);
                                                                                    $('#labelcustomSwitch10').show();
                                                                                    $('#customSwitch10value').val(1);
                                                                                    $('#labeliswholesalexpireswitch').hide();
                                                                                } else{
                                                                                    customer="Wholesale";
                                                                                    $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                    $('#iswholesalexpireswitch').prop('checked', false);
                                                                                    $('#customSwitch10').prop('checked', false);
                                                                                    $('#labelcustomSwitch10').hide();
                                                                                    $('#customSwitch10value').val(5); 
                                                                                    $('#labeliswholesalexpireswitch').hide();
                                                                                }
                                                                                
                                                                            break;
                                                                            case 5://the sale data is saved in wholesale now the customer is wholesale //noproblem
                                                                                    if(parseFloat(value.customers.salesamount)<parseFloat(value.customers.CreditLimit)){
                                                                                    customer="Wholesale Expire";
                                                                                    $('#cdefaultPrice').html("<label class='badge badge-light-danger' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                    $('#iswholesalexpireswitch').prop('checked', false);
                                                                                    $('#customSwitch10').prop('checked', false);
                                                                                    $('#labelcustomSwitch10').show();
                                                                                    $('#labeliswholesalexpireswitch').hide();
                                                                                    $('#customSwitch10value').val(1); 
                                                                                } else{
                                                                                    customer="Wholesale";
                                                                                    $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                                    $('#iswholesalexpireswitch').prop('checked', false);
                                                                                    $('#customSwitch10').prop('checked', true);
                                                                                    $('#labelcustomSwitch10').hide();
                                                                                    $('#labeliswholesalexpireswitch').hide();
                                                                                    $('#customSwitch10value').val(5); 
                                                                                }
                                                                                
                                                                            break;
                                                                        default:
                                                                            customer="Wholesale";
                                                                            $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                                            $('#iswholesalexpireswitch').prop('checked', false);
                                                                            $('#customSwitch10').prop('checked', false);
                                                                            $('#labelcustomSwitch10').hide();
                                                                            $('#labeliswholesalexpireswitch').hide();
                                                                            $('#customSwitch10value').val(5);    
                                                                            $('#labelcustomSwitch10').hide();
                                                                            $('#labeliswholesalexpireswitch').hide();
                                                                            break;
                                                                    }
                                                                break;
                                                        }
                                                    break;
                                                default: //current price type in retails
                                                        customer="Retail"; 
                                                        $('#wholesalecustomerinfodiv').hide();
                                                        $('#iswholesalexpireswitch').prop('checked', false);
                                                        $('#customSwitch10').prop('checked', false);
                                                        $('#labelcustomSwitch10').hide();
                                                        $('#customSwitch10value').val(6); 
                                                        $('#labeliswholesalexpireswitch').hide();
                                                        $('#cdefaultPrice').html("<label class='badge badge-light-primary' strong style='font-size: 12px;'>"+customer+"</label>");
                                                    break;
                                            }
                                                voucherTypeVal=value.VoucherType;
                                                var discounthider=value.DiscountAmount;
                                                var WitholdAmountVal=value.WitholdAmount;
                                                var NetPayVal=value.NetPay;
                                                var vatVal=value.vat;
                                                var defaultPriceVal=value.customers.DefaultPrice;
                                                var salesamount=value.customers.salesamount;
                                                var witholdsetle=value.WitholdSetle;
                                                var vatsetled=value.VatSetle;
                                                var saleType=value.type;
                                                var invoiceNo=value.invoiceNo;
                                                var status=value.Status;
                                                additionalpercent=value.customers.CreditSalesAdditionPercentage;
                                                store=value.StoreId;
                                                paymentype=value.PaymentType;
                                                iscreditallow=value.customers.IsAllowedCreditSales;
                                                creditmaxLimit=value.customers.CreditSalesLimitEnd;
                                                creditflag=value.customers.CreditSalesLimitFlag;
                                            switch (paymentype) { 
                                                case 'Credit':
                                                        switch (iscreditallow) {
                                                            case 'Allow':
                                                                $('#paymentTypehide').val(value.PaymentType);
                                                                $('#paymentType').select2('destroy');
                                                                $('#paymentType').val(value.PaymentType).select2();
                                                                break;
                                                            default:
                                                                $('#paymentTypehide').val('Cash');
                                                                $('#paymentType').select2('destroy');
                                                                $('#paymentType').val('Cash').select2();
                                                                break;
                                                        }
                                                        $('#additionpercentagelbltr').show();
                                                    break;
                                                default:
                                                    $('#paymentTypehide').val(value.PaymentType);
                                                    $('#paymentType').select2('destroy');
                                                    $('#paymentType').val(value.PaymentType).select2();
                                                    $('#additionpercentagelbltr').hide(); 
                                                    break;
                                            }
                                            switch (iscreditallow) {
                                                case 'Allow':
                                                    $("#paymentType option[data-status='1']").prop("disabled", false);
                                                    $('#creditcustomerinfodiv').show(); 
                                                    break;
                                                default:
                                                    $('#creditcustomerinfodiv').hide();
                                                    $("#paymentType option[data-status='1']").prop("disabled", true);
                                                break;
                                            }
                                            switch (witholdsetle) {
                                                case '1':
                                                    $('#withodingTitleLbl').html("<span class='text-success'><b>Settled </b></span>Withold ("+value.customers.Witholding+"%)");
                                                    break;
                                                default:
                                                    $('#withodingTitleLbl').html("<span class='text-warning'><b>Not-settled </b></span>Withold ("+value.customers.Witholding+"%)");
                                                    break;
                                            }
                                            switch (vatsetled) {
                                                case '1':
                                                        $('#vatTitleLbl').html("<span class='text-success'><b>Settled </b></span>Vat ("+value.customers.VatType+"%)");
                                                    break;
                                                default:
                                                        $('#vatTitleLbl').html("<span class='text-warning'><b>Not-Settled </b></span>Vat ("+value.customers.VatType+"%)");
                                                    break;
                                            }
                                            $('#hidewitholdi').val(witholdsetle);
                                            $('#hidevati').val(vatsetled);
                                            switch (status) {
                                                case 'pending..':
                                                        $("#savebuttonvoid").hide();
                                                        $("#savebutton").show();
                                                        $('#statusdisplay').html('<span style="color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e">'+status+'</span>');
                                                    break;
                                                case 'Checked':
                                                        $("#savebuttonvoid").hide();
                                                        $("#savebutton").show();
                                                        $('#statusdisplay').html('<span style="color:#4e73df;font-weight:bold;text-shadow;1px 1px 10px #4e73df">'+status+'</span>');
                                                break;
                                                case 'Test':
                                                    $("#savebuttonvoid").hide();
                                                    $("#savebutton").show();
                                                    $('#colorCheck7').prop('checked', true);
                                                    $('#statusdisplay').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+status+'</span>');
                                                break;
                                                case 'Cancel':
                                                    $('#voidreasondiv').show();
                                                    $("#savebuttonvoid").show();
                                                    $("#savebutton").hide();
                                                    $('#colorCheck6').prop('checked', true);
                                                    $('#statusdisplay').html('<span style="color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b">'+status+'</span>');
                                                break;
                                                default:
                                                    $('#statusdisplay').html('');
                                                    $('#voidreasondiv').hide();
                                                break;
                                        }
                                        if(saleType=="Proforma"){
                                            $('#proformaNumberdiv').show();
                                        }
                                        if(saleType=="Direct"){
                                            $('#proformaNumberdiv').hide();
                                        }
                                            if(voucherTypeVal=='Manual-Receipt'){
                                                $('#mrcdiv').hide();
                                                $('#invoicediv').hide();
                                                $('#voidtypelabel').text('Cancel Sales Doc No');
                                                $('#docfslabel').html('Doc No <b style="color:red;">*</b>');
                                                $('#alertboby').html('The sales document number is cancelled!');
                                            }
                                            if(voucherTypeVal=='Fiscal-Receipt')
                                            {
                                                $('#docfslabel').html('FS No <b style="color:red;">*</b>');
                                                $.get("getfsnumber/"+store+"/"+mrc+"/"+paymentype+"/"+id,function (data, textStatus, jqXHR) {
                                                    
                                                    if(data.void==1){
                                                            $('#voidtypelabel').text('Cancel Sales FS No');
                                                            $('#alertboby').html('The sales FS number is cancelled!');
                                                        }
                                                        else if(data.void==2){
                                                            $('#voidtypelabel').text('Cancel Sales Invoice/Ref#');
                                                            $('#alertboby').html('The sales invoice number is cancelled!');
                                                        }
                                                        else if(data.void==3){
                                                            $('#voidtypelabel').text('Cancel Fs & Invoice No');
                                                            $('#alertboby').html('The sales Fs and invoice number is cancelled!');
                                                        }
                                                        else{
                                                            $('#voidtypelabel').text('unknown');
                                                        }
                                                        if(status=="Test"){
                                                                $('#alertheading').html('Test Sales');
                                                                $('#alertboby').html('The sales Fs and invoice number is test!');
                                                                $('#cancelledsaleslaertdiv').show();
                                                        }
                                                        else{
                                                            $('#cancelledsaleslaertdiv').hide();
                                                        }
                                                });
                                                $('#mrcdiv').show();
                                                $('#invoicediv').show();
                                            }
                                                if(discounthider<=0||discounthider==null){
                                                        $('#discountTr').hide();
                                                    }
                                                    if(discounthider>0&&discounthider!=null){
                                                        $('#discountTr').show();
                                                    }
                                                    $('#storeedit').prop('readonly', true);
                                    });
                                    switch (voucherTypeVal) {
                                        case 'Manual-Receipt':
                                                $('#CustomerMRC').empty();
                                                $('#CustomerMRC').select2();
                                            break;
                                        default:
                                            $('#CustomerMRC').empty();
                                            $('#CustomerMRC').select2();
                                            $.each(response.storemrc, function (index, value) { 
                                                optionselected='';
                                                option='';
                                                switch (value.mrcNumber) {
                                                    case mrc:
                                                        optionselected='<option selected value="'+mrc+'">'+mrc+'</option>';
                                                        break;
                                                    default:
                                                        option='<option value="'+value.mrcNumber+'">'+value.mrcNumber+'</option>';
                                                        break;
                                                }
                                                $('#CustomerMRC').append(optionselected);
                                                $('#CustomerMRC').append(option);
                                                $('#CustomerMRC').select2();
                                        });
                                            break;
                                    }
                                        
                                        $.each(response.settlementdata, function (index, value) { 
                                                setleamount=value.setleamount
                                            });
                                        $.each(response.totalcredit, function (index, value) { 
                                            totalcredit=value.totalcredit;
                                            totalnetpay=value.totalnetpay;
                                        });
                                        $.each(response.alltotalcredit, function (index, value) { 
                                            alltotalcredit=value.totalcredit;
                                            alltotalnetpay=value.totalnetpay;
                                        });
                                        $.each(response.getTotalSumLimitDay, function (index, value) { 
                                            $('#subtotalin180day').text(numformat(value.TotalSales.toFixed(2)));
                                        });
                                        switch (alltotalnetpay) {
                                            case 0:
                                                alloutstandungbalance=parseFloat(alltotalcredit)-parseFloat(setleamount);
                                                alltotaldebit=alltotalcredit;
                                                break;
                                            default:
                                                alloutstandungbalance=parseFloat(alltotalnetpay)-parseFloat(setleamount);
                                                alltotaldebit=alltotalnetpay;
                                                break;
                                        }
                                        switch (totalnetpay) {
                                            case 0:
                                                outstandungbalance=parseFloat(totalcredit)-parseFloat(setleamount);
                                                break;
                                            default:
                                                outstandungbalance=parseFloat(totalnetpay)-parseFloat(setleamount);
                                                break;
                                        }
                                        $('#totalcredit').text(numformat(alltotaldebit.toFixed(2)));
                                        $('#totalpaid').text(numformat(setleamount.toFixed(2)));
                                        $('#outstandingbalance').text(numformat(alloutstandungbalance.toFixed(2)));
                                        $('#outstandingbalancei').val(alloutstandungbalance.toFixed(2));
                                        if(parseFloat(response.creditscore)>=0){
                                            $("#creditscores").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+response.creditscore+"</span>");
                                            
                                        } else{
                                            $("#creditscores").html("<span style='color:red;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+response.creditscore+"</span>");
                                        }
                                        
                                        switch (creditflag) {
                                        case 1:
                                            $('#creditsalesmaxamount').text('Unlimited');
                                            $('#creditsalesmaxamounti').val(creditmaxLimit);
                                            $('#remainingcreditbalance').text('Unlimited');
                                            break;
                                        default:
                                            maximumcredit=parseFloat(creditmaxLimit)-parseFloat(outstandungbalance);
                                            $('#creditsalesmaxamount').text(numformat(creditmaxLimit.toFixed(2)));
                                            $('#creditsalesmaxamounti').val(maximumcredit.toFixed(2));
                                            $('#remainingcreditbalance').text(numformat(maximumcredit.toFixed(2)));
                                            break;
                                        }
                                    listofsalesitem(response.salechild,customer,paymentype,iscreditallow,additionalpercent);
                            }
                            
                        });
                }
                else
                {
                toastrMessage('error','Pending data is only editable','Error');
                }
    }
    function listofholdsalesitem(items,customer){
        j=0;
        $.each(items, function (key, value) { 
            ++m;
            ++j;
            var discount=value.Discount==0?'':value.Discount;
            var avaliblequantity=(parseFloat(value.Balance)-parseFloat(value.PendingQuantity));
            var maxquantity=parseFloat(value.Balance)-parseFloat(value.PendingQuantity)-parseFloat(value.minstock); 
            $("#dynamicTable tbody").append('<tr id="row'+j+'" class="dynamic-added">'+
            '<td>'+j+'</td>'+
            '<td style="width: 20%;"><select id="itemNameSl'+m+'" class="select2 form-control form-control-lg eName" onchange="itemVal(this)" name="row['+m+'][ItemId]"></select></td>'+
            '<td style="width:10%"><select id="uom'+m+'" class="select2 form-control uom" onchange="uomVal(this)" name="row['+m+'][uom]"></select></td>'+
            '<td><input type="text" name="row['+m+'][AvQuantity]" id="AvQuantity'+m+'" value='+avaliblequantity+' class="AvQuantity form-control" ondblclick="AvQuantityActive(this)";  readonly/>'+
            '<input type="hidden" name="row['+m+'][AvQuantityh]" id="AvQuantityh" value='+value.Quantity+' class="AvQuantityh form-control"  readonly/></td>'+
            '<td><input type="text" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" value='+value.Quantity+' class="quantity form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>'+
            '<td id="editptypetdd" style="width: 10%;"><select id="DefualtPrice'+m+'" class="select2 form-control Dprice" onchange="DefualPriceChange(this)" name="row['+m+'][Dprice]"></select></td>'+
            '<td style="width:10%"><input type="text" name="row['+m+'][UnitPrice]" placeholder="Unit Cost" id="unitprice'+m+'" value='+value.UnitPrice+' class="unitprice form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" readonly  @can('UnitPrice-Active') ondblclick="unitpriceActive(this)"; @endcan </td>'+
            '<td><input type="text" name="row['+m+'][Discount]" placeholder="Enter your discount" value="'+discount+'" class="form-control discount" onkeyup="Calculatediscount(this)" onkeypress="return ValidateNum(event);" readonly @can('sales-discount') ondblclick="discountActive(this)"; @endcan/></td>'+
            '<td><input type="text" name="row['+m+'][BeforeTaxPrice]" id="BeforeTaxPrice'+m+'" value='+value.BeforeTaxPrice+' class="beforetax form-control"  style="font-weight:bold;" readonly/></td>'+
            '<td class="vatproperty"><input type="text" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" value='+value.TaxAmount+' class="taxamount form-control"  style="font-weight:bold;" readonly/></td>'+
            '<td class="vatproperty"><input type="text" name="row['+m+'][TotalPrice]" id="total'+m+'" value='+value.TotalPrice+' class="total form-control"  style="font-weight:bold;" readonly/>'+
            '<input type="hidden" name="row['+m+'][serialNumber]" id="serialnumber'+m+'" class="serialnumber form-control"  style="font-weight:bold;" readonly/>'+
            '<input type="hidden" name="incrementval" id="incrementval" class="incrementval form-control"  style="font-weight:bold;" value="'+m+'" readonly/>'+
            '<input type="hidden" name="row['+m+'][serialNo]" id="serialNo'+m+'" class="serialNo form-control"  style="font-weight:bold;" value='+value.Quantity+' readonly/>'+
            '<input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" value='+value.RequireSerialNumber+' class="RequireSerialNumber form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" value='+value.RequireExpireDate+' class="RequireExpireDate form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleflag]" id="wholesaleflag'+m+'" value='+value.wholesaleflag+' class="wholesaleflag form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][avaliableAllquantity]" id="avaliableAllquantity'+m+'" value='+value.Balance+' class="avaliableAllquantity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][minimumstock]" id="minimumstock'+m+'" value='+value.minstock+' class="minimumstock form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][checkependingQauntity]" id="checkependingQauntity'+m+'" value='+value.PendingQuantity+' class="checkependingQauntity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleminamount]" id="wholesaleminamount'+m+'" value='+value.minamount+' class="wholesaleminamount form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][StoreId]" id="storeappend'+m+'"  value='+value.StoreId+' class="storeappend form-control" readonly/>'+
            '<input type="hidden" name="row['+m+'][Common]" id="common'+m+'"  value='+value.Common+' class="common form-control" readonly/>'+
            '<input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'"  class="TransactionType form-control" value="Sales" readonly/>'+
            '<input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" value="Goods" readonly/>'+
            '<input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" value='+value.ConversionAmount+' class="DefaultUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" value='+value.ConversionAmount+' class="NewUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][ConversionAmount]"  value='+value.ConversionAmount+' id="ConversionAmount'+m+'" class="ConversionAmount form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" value='+value.ConvertedQuantity+' class="ConvertedQuantity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][isaledit]" id="isaledit'+m+'" value="1" class="isaledit form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][mainPrice]" id="mainPrice'+m+'" value='+value.UnitPrice+' class="mainPrice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][maxCost]" id="maxCost'+m+'" class="maxCost form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][retailprice]" id="retailprice'+m+'" value='+value.RetailerPrice+' class="retailprice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleprice]" id="wholesaleprice'+m+'" value='+value.Wholeseller+' class="wholesaleprice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][RetailerPrice]" id="retailerPrice'+m+'" value='+value.RetailerPrice+' class="retailerPrice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][Wholeseller]" id="wholesellerPrice'+m+'" value='+value.Wholeseller+' class="wholesellerPrice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][averagecost]" id="averagecost'+m+'" class="averagecost form-control" value="0" readonly="true" style="font-weight:bold;"/></td>'+
            '<td style="display:none;"><input type="hidden" name="row['+m+'][DiscountAmount]" id="discountamount'+m+'" value='+value.DiscountAmount+' class="discountamount form-control" readonly="true" value="0" style="font-weight:bold;"/></td>'+
            '<td style="display:none;"><button type="button" class="btn btn-info btn-sm addsernum" style="display:none;" onclick="addserialnumber(this)"><i class="fa fa-plus" aria-hidden="true"></i></button></td>'+
            '<td><button type="button" class="btn btn-danger btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa-regular fa-x"></i></button></td>'+
            '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
            '</tr>');
            var options = $("#hiddenitem > option").clone();
            var options2 = '<option selected value="'+value.ItemId+'">'+value.Code+', '+value.ItemName+','+value.SKUNumber+'</option>';
            var uomoptions='<option selected value="'+value.UOMID+'">'+value.UOM+'</option>';
            $('#itemNameSl'+m).append(options);
            $("#itemNameSl"+m+" option[title!='"+store+"']").remove();
            $('#itemNameSl'+m).append(options);
            $('#itemNameSl'+m).append(options2);   
            $('#itemNameSl'+m).select2();
            $('#uom'+m).append(uomoptions);   
            $('#uom'+m).select2();
            defaultpriceappend(m,value.Dprice,value.Quantity,value.Balance,value.minamount,maxquantity,customer);
        });
        CalculateGrandTotal();
    }
    function listofsalesitem(items,customer,paymentype,iscreditallow,additionalpercent){
        j=0;
        $.each(items, function (key, value) { 
            ++m;
            ++j;
            var discount=value.Discount==0?'':value.Discount;
            var avaliblequantity=(parseFloat(value.avalaiblequantity)-parseFloat(value.PendinginStore))+parseFloat(value.Quantity);
            var pendingqtyexclude=parseFloat(value.PendingandChecked)-parseFloat(value.Quantity);
            var maxquantity=parseFloat(value.Balance)-parseFloat(pendingqtyexclude)-parseFloat(value.minstock); 
            var unitprice=value.UnitPrice;
            $("#dynamicTable tbody").append('<tr id="row'+j+'" class="dynamic-added">'+
            '<td style="text-align:center;">'+j+'</td>'+
            '<td style="width: 20%;"><select id="itemNameSl'+m+'" class="select2 form-control form-control-lg eName" onchange="itemVal(this)" name="row['+m+'][ItemId]"></select></td>'+
            '<td style="width:8%"><select id="uom'+m+'" class="select2 form-control uom" onchange="uomVal(this)" name="row['+m+'][uom]"></select></td>'+
            '<td><input type="text" name="row['+m+'][AvQuantity]" id="AvQuantity'+m+'" value='+avaliblequantity+' class="AvQuantity form-control" ondblclick="AvQuantityActive(this)";  readonly/>'+
            '<input type="hidden" name="row['+m+'][AvQuantityh]" id="AvQuantityh" value='+value.Quantity+' class="AvQuantityh form-control"  readonly/></td>'+
            '<td><input type="text" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" value='+value.Quantity+' class="quantity form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>'+
            '<td id="editptypetdd" style="width: 5%;"><select id="DefualtPrice'+m+'" class="select2 form-control Dprice" onchange="DefualPriceChange(this)" name="row['+m+'][Dprice]"></select></td>'+
            '<td style="width:8%"><input type="text" name="row['+m+'][UnitPrice]" placeholder="Unit Cost" id="unitprice'+m+'" value='+unitprice+' class="unitprice form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" readonly  @can('UnitPrice-Active') ondblclick="unitpriceActive(this)"; @endcan </td>'+
            '<td><input type="text" name="row['+m+'][Discount]" placeholder="Enter your discount" value="'+discount+'" class="form-control discount" onkeyup="Calculatediscount(this)" onkeypress="return ValidateNum(event);" readonly @can('sales-discount') ondblclick="discountActive(this)"; @endcan/></td>'+
            '<td><input type="text" name="row['+m+'][BeforeTaxPrice]" id="BeforeTaxPrice'+m+'" value='+value.BeforeTaxPrice+' class="beforetax form-control"  style="font-weight:bold;" readonly/></td>'+
            '<td class="vatproperty"><input type="text" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" value='+value.TaxAmount+' class="taxamount form-control"  style="font-weight:bold;" readonly/></td>'+
            '<td class="vatproperty"><input type="text" name="row['+m+'][TotalPrice]" id="total'+m+'" value='+value.TotalPrice+' class="total form-control"  style="font-weight:bold;" readonly/>'+
            '<input type="hidden" name="row['+m+'][serialNumber]" id="serialnumber'+m+'" class="serialnumber form-control"  style="font-weight:bold;" readonly/>'+
            '<input type="hidden" name="incrementval" id="incrementval" class="incrementval form-control"  style="font-weight:bold;" value="'+m+'" readonly/>'+
            '<input type="hidden" name="row['+m+'][serialNo]" id="serialNo'+m+'" class="serialNo form-control"  style="font-weight:bold;" value='+value.Quantity+' readonly/>'+
            '<input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" value='+value.RequireSerialNumber+' class="RequireSerialNumber form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" value='+value.RequireExpireDate+' class="RequireExpireDate form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleflag]" id="wholesaleflag'+m+'" value='+value.wholesaleflag+' class="wholesaleflag form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][avaliableAllquantity]" id="avaliableAllquantity'+m+'" value='+value.Balance+' class="avaliableAllquantity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][minimumstock]" id="minimumstock'+m+'" value='+value.minstock+' class="minimumstock form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][checkependingQauntity]" id="checkependingQauntity'+m+'" value='+pendingqtyexclude+' class="checkependingQauntity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleminamount]" id="wholesaleminamount'+m+'" value='+value.minamount+' class="wholesaleminamount form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][StoreId]" id="storeappend'+m+'"  value='+value.StoreId+' class="storeappend form-control" readonly/>'+
            '<input type="hidden" name="row['+m+'][Common]" id="common'+m+'"  value='+value.Common+' class="common form-control" readonly/>'+
            '<input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'"  class="TransactionType form-control" value="Sales" readonly/>'+
            '<input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" value="Goods" readonly/>'+
            '<input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" value='+value.ConversionAmount+' class="DefaultUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" value='+value.ConversionAmount+' class="NewUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][ConversionAmount]"  value='+value.ConversionAmount+' id="ConversionAmount'+m+'" class="ConversionAmount form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" value='+value.ConvertedQuantity+' class="ConvertedQuantity form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][isaledit]" id="isaledit'+m+'" value="1" class="isaledit form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][mainPrice]" id="mainPrice'+m+'" value='+value.UnitPrice+' class="mainPrice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][maxCost]" id="maxCost'+m+'" value='+value.MaxCost+' class="maxCost form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][retailprice]" id="retailprice'+m+'" value='+value.RetailerPrice+' class="retailprice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][wholesaleprice]" id="wholesaleprice'+m+'" value='+value.Wholeseller+' class="wholesaleprice form-control" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][RetailerPrice]" id="retailerPrice'+m+'" value='+value.RetailerPrice+' class="retailerPrice form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][Wholeseller]" id="wholesellerPrice'+m+'" value='+value.Wholeseller+' class="wholesellerPrice form-control" value="0" readonly="true" style="font-weight:bold;"/>'+
            '<input type="hidden" name="row['+m+'][averagecost]" id="averagecost'+m+'"  value='+value.averageCost+' class="averagecost form-control" value="0" readonly="true" style="font-weight:bold;"/></td>'+
            '<td style="display:none;"><input type="hidden" name="row['+m+'][DiscountAmount]" id="discountamount'+m+'" value='+value.DiscountAmount+' class="discountamount form-control" readonly="true" value="0" style="font-weight:bold;"/></td>'+
            '<td style="display:none;"><button type="button" class="btn btn-info btn-sm addsernum" style="display:none;" onclick="addserialnumber(this)"><i class="fa fa-plus" aria-hidden="true"></i></button></td>'+
            '<td style="width:6%;text-align:center; background-color:#efefef;"><a type="button" class="" id="viemiteminfo'+m+'" data-popover-content="#myPopoverContent" onmouseover="viewiteminformation(this)"><i class="fa-solid fa-info fa-lg" style="color: #00cfe8;"></i></a><button type="button" class="btn btn-lignt btn-sm remove-tr"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></button></td>'+
            '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
            '</tr>');
            var options = $("#hiddenitem > option").clone();
            var options2 = '<option selected value="'+value.itemid+'">'+value.Code+', '+value.ItemName+','+value.SKUNumber+'</option>';
            var uomoptions='<option selected value="'+value.UOMID+'">'+value.UOM+'</option>';
            $('#itemNameSl'+m).append(options); 
            $("#itemNameSl"+m+" option[title!='"+value.StoreId+"']").remove();
            $("#itemNameSl"+m+" option[value='"+value.itemid+"']").remove();
            $('#itemNameSl'+m).append(options2);
            $('#itemNameSl'+m).select2();
            $('#uom'+m).append(uomoptions);   
            $('#uom'+m).select2();
            defaultpriceappend(m,value.Dprice,value.Quantity,value.Balance,value.minamount,maxquantity,customer,value.UnitPrice,value.RetailerPrice,value.Wholeseller,paymentype,iscreditallow,additionalpercent);
        });
        CalculateGrandTotal();
    }
    function defaultpriceappend(m,defaultprice,qauntity,balance,minamount,maxquantity,customer,unitprice,retailprice,wholesaleprice,paymentype,iscreditallow,additionalpercent){
        var dpoption='';
        switch (customer) {
            case "Wholesale":
                assignwsdefaultprice(m,qauntity,minamount,balance,minamount,maxquantity,defaultprice,unitprice,retailprice,wholesaleprice,paymentype,iscreditallow,additionalpercent);
                break;
                case "New Wholesale":
                    assignwsdefaultprice(m,qauntity,minamount,balance,minamount,maxquantity,defaultprice,unitprice,retailprice,wholesaleprice,paymentype,iscreditallow,additionalpercent);
                    break;
                case "Retail":
                    assignrtdefaultprice(m,defaultprice,qauntity,unitprice,retailprice,paymentype,iscreditallow,additionalpercent);
                    break;
            default: //for wholesale expire
                    assignrtdefaultprice(m,defaultprice,qauntity,unitprice,retailprice,paymentype,iscreditallow,additionalpercent);
                break;
        }
    } 
    function assignrtdefaultprice(m,defaultprice,qauntity,price,retailprice,paymentype,iscreditallow,additionalpercent) {
        var dpoption='';
        var unitprice=0;
            switch (paymentype) {
                case 'Credit':
                        switch (iscreditallow) {
                            case 'Allow':
                                switch (defaultprice) {
                                    case 'Type':
                                        unitprice=price;
                                        dpoption = "<option value='Type' selected>Type</option>";
                                        break;
                                    default:
                                        unitprice=(parseFloat(retailprice)+parseFloat(retailprice)*parseFloat(additionalpercent)/100).toFixed(2);
                                        dpoption = "<option value='Rp' selected>Rp</option>";
                                        break;
                                }
                                break;
                            default:
                                unitprice=retailprice;
                                dpoption = "<option value='Rp' selected>Rp</option>";
                                break;
                        }
                    break;
                default:
                    switch (defaultprice) {
                        case 'Type':
                            unitprice=price;
                            dpoption = "<option value='Type' selected>Type</option>";
                            break;
                        default:
                            unitprice=retailprice;
                            dpoption = "<option value='Rp' selected>Rp</option>";
                            break;
                    }
                    break;
            }
            var total=parseFloat(qauntity)*parseFloat(unitprice);
            var salestype=$('#salestype').val()||0
            switch (salestype) {
                case '1':
                    var taxamount=parseFloat(total)*parseFloat(15)/100;
                    $('.vatproperty').show();
                    break;
            
                default:
                    var taxamount=0.00;
                    $('.vatproperty').hide();
                    break;
            }
            
            var linetotal=parseFloat(total)+parseFloat(taxamount);
            $('#unitprice'+m).val(unitprice);
            $('#BeforeTaxPrice'+m).val(total.toFixed(2));
            $('#taxamounts'+m).val(taxamount.toFixed(2));
            $('#total'+m).val(linetotal.toFixed(2));
            $('#DefualtPrice'+m).append(dpoption);
            $('#DefualtPrice'+m).select2();
    }
    function assignwsdefaultprice(m,qauntity,minamount,balance,minamount,maxquantity,defaultprice,price,retailprice,wholesaleprice,paymentype,iscreditallow,additionalpercent) {
        var dpoption='';
        var unitprice=0;
        if(parseFloat(qauntity)>=parseFloat(minamount) && parseFloat(balance)>parseFloat(minamount) && parseFloat(maxquantity)>0){
            switch (defaultprice) {
                case 'Rp':
                        if(parseFloat(maxquantity)<parseFloat(minamount)){
                            dpoption = "<option value='Rp' selected>Rp</option>";
                        } else{
                            dpoption = "<option value='Rp' selected>Rp</option>@can('Price-Switch')<option value='Ws'>Ws</option>@endcan"; // only permitted person can change
                        }
                        unitprice=retailprice;
                    break;
                        case 'Ws':
                            dpoption = "<option value='Ws' selected>Ws</option><option value='Rp'>Rp</option>"; 
                            unitprice=wholesaleprice;
                        break;
                        case 'Type':
                            dpoption = "<option value='Type' selected>Type</option>";
                            unitprice=price;
                            break;
                default:
                    break;
            }
        } else{
            dpoption = "<option value="+defaultprice+" selected>"+defaultprice+"</option>";
            switch (defaultprice) {
                case 'Rp':
                    unitprice=retailprice;
                    break;
                case 'Ws':
                    unitprice=wholesaleprice;
                    break;
                default:
                    unitprice=price;
                    break;
            }
        }
        switch (paymentype) {
            case 'Credit':
                    switch (iscreditallow) {
                        case 'Allow':
                            switch (defaultprice) {
                                case 'Type':
                                        unitprice=price; 
                                    break;
                                default:
                                    unitprice=(parseFloat(unitprice)+parseFloat(unitprice)*parseFloat(additionalpercent)/100).toFixed(2);
                                    break;
                            }
                            break;
                        default:
                            switch (defaultprice) {
                                case 'Rp':
                                    unitprice=retailprice;
                                    break;
                                case 'Ws':
                                    unitprice=wholesaleprice;
                                    break;
                                default:
                                    unitprice=price;
                                    break;
                            }
                            break;
                    }
                break;
            default:
                switch (defaultprice) {
                    case 'Rp':
                        unitprice=retailprice;
                        break;
                    case 'Ws':
                        unitprice=wholesaleprice;
                        break;
                    default:
                        unitprice=price;
                        break;
                }
                break;
        }
        var total=parseFloat(qauntity)*parseFloat(unitprice);
        var taxamount=parseFloat(total)*parseFloat(15)/100;
        var linetotal=parseFloat(total)+parseFloat(taxamount);
        $('#unitprice'+m).val(unitprice);
        $('#BeforeTaxPrice'+m).val(total.toFixed(2));
        $('#taxamounts'+m).val(taxamount.toFixed(2));
        $('#total'+m).val(linetotal.toFixed(2));
        $('#DefualtPrice'+m).append(dpoption);
        $('#DefualtPrice'+m).select2();
    }
    $("#colorCheck7").click(function () {
            var status=$('#status').val()||0;
            var mysale=$('#mysales').val()||0;
            var id=$('#id').val()||0;
            var checkstatus=$('#checkstatus').val()||0;
            var numberofItemsLbl=$('#numberofItemsLbl').text()||0;
            var iswholesalexpired=$('#customSwitch10value').val(); 
        if ($(this).is(":checked")) {
            $('#colorCheck6').prop('checked', false); // Unchecks it
            $("#status").val('Test');
            $('#alertheading').html('Test Sales');
            $('#alertboby').html('The sales Fs and Invoice number is test!');
            $('#savebutton').show();
            $('#dynamicTable').show();
            $('#adds').show();
            $('#pricetable').show();
            $('#voidreasondiv').hide();
            $('#cancelledsaleslaertdiv').show();
            $('#savebuttoncopy').hide();
            $('#savebuttonvoid').hide();
            $('#savebuttonhold').hide();
            $('#datatable-crud-childsalediv').hide();
            $("#datatable-crud-childdiv").hide();
            $('.quantity ').val('');
            $('.Dprice').empty();
            $('.Dprice').select2();
            $('.unitprice').val('');
            $('.discount').val('');
            $('.beforetax').val('');
            $('.taxamount').val('');
            $('.total').val('');
            $('.unitprice').prop('readonly',true);
            j=0;
            CalculateGrandTotal();
        }
        else{
                $("#status").val('pending..');
                $('#savebuttonhold').show();
                $('#cancelledsaleslaertdiv').hide();
                $('.quantity ').val('');
                $('.Dprice').empty();
                $('.Dprice').select2();
                $('.unitprice').val('');
                $('.discount').val('');
                $('.beforetax').val('');
                $('.taxamount').val('');
                $('.total').val('');
                $('.unitprice').prop('readonly',true);
                j=0;
                CalculateGrandTotal();
        }
    });
    $("#colorCheck6").click(function () {
            var status=$('#status').val()||0;
            var mysale=$('#mysales').val()||0;
            var id=$('#id').val()||0;
            var checkstatus=$('#checkstatus').val()||0;
            var iswholesalexpired=$('#customSwitch10value').val();
            var numberofitems=$('#numberofItemsLbl').text();
            if ($(this).is(":checked")) {
                $('#alertheading').html('Cancelled');
                $('#alertboby').html('The sales document number is cancelled!');
                $("#status").val('Cancel');
                $('#voidreasondiv').show();
                $('#savebuttoncopy').hide();
                $("#datatable-crud-childdiv").hide();
                $('#pricetable').show();
                $('#cancelledsaleslaertdiv').show();
                    if($('#colorCheck7').is(":checked")){ 
                        $('#colorCheck7').prop('checked', false); 
                        $('.quantity ').val('');
                        $('.Dprice').empty();
                        $('.Dprice').select2();
                        $('.unitprice').val('');
                        $('.discount').val('');
                        $('.beforetax').val('');
                        $('.taxamount').val('');
                        $('.total').val('');
                        $('.unitprice').prop('readonly',true);
                        j=0;              
                    }
                    $('#datatable-crud-childsalediv').hide();
                    $('#dynamicTable').show();
                    $('#adds').show();
                    CalculateGrandTotal();
                    switch (mysale) {
                        case 'sales':
                            $('#savebutton').hide();
                            $('#savebuttonvoid').show();
                            switch (id) {
                                case '0':
                                    break;
                                default:
                                    $('#savebuttonhold').hide();
                                    $('#savebuttonvoid').show();
                                    $('#savebutton').hide();
                                    
                                    break;
                            }
                            break;
                        default:
                            $('#savebuttonhold').hide();
                            $('#savebutton').hide();
                            $('#savebuttonvoid').show();
                            break;
                    }
            }
            else{
                $("#status").val('pending..');
                $('#cancelledsaleslaertdiv').hide();
                $('#voidreasondiv').hide();
                switch (mysale) {
                    case 'sales':
                        $('#savebuttonvoid').hide();
                        $('#savebutton').show();
                            switch (id) {
                                case 0:
                                    
                                    break;
                                default:
                                    $('#savebuttonhold').hide();
                                    break;
                            }
                        break;
                    default:
                        $('#savebutton').show();
                        $('#savebuttonhold').show();
                        $('#savebuttonvoid').hide();
                        break;
                }
                CalculateGrandTotal();
            }
        }); 
        
    function removesalesvoidreason(){
    $('#salesvoidreason-error').html('');
}

function removeundoVoucherNumberErrorclose(){
$('#undoVoucherNumber-error').html('');
$('#undoInvoiceNumber-error').html('');
$('#undoVoucherNumber').val("");
$('#salesvoidreason-error').html('');
$('#salesvoidreason').val('');
}
function removeundoVoucherNumberError(){
$('#undoVoucherNumber-error').html('');
}
function openundoVoucherNumber(){
    $("#undoVoucherNumber").prop("readonly", false);
}
function openundoInvoiceNumber(){
    $("#undoInvoiceNumber").prop("readonly", false);
}
function removeundoEnvoiceNumberError(){
    $('#undoInvoiceNumber-error').html('');
}

function mrcValid(){
    var voucherTypeVal=voucherType.value;
    var CustomerMRCVal=CustomerMRC.value;
    var store=$('#store').val()||0;
    var mysale=$('#mysales').val()||0;
    var id=$('#id').val()||0;
    var status=$('#status').val()||0;
    var type=$('#saleType').val();
    $('#vouchertype-error').html('');
    $('#paymenttype-error' ).html('');
    $('#paymentType').select2('destroy');
    $('#paymentType').val(null).select2();
    $('#CustomerMRC').empty();
    $('#CustomerMRC').select2();
    $('#voucherNumber').val('');
    $('#invoiceNo').val('');
    if(id==0){
        $('#voucherNumber').val('');
        $('#invoiceNo').val('');
        $('#date').val('');
        j=0;
        if($('#colorCheck7').is(":checked")){
                $('.quantity ').val('');
                $('.Dprice').empty();
                $('.Dprice').select2();
                $('.unitprice').val('');
                $('.discount').val('');
                $('.beforetax').val('');
                $('.taxamount').val('');
                $('.total').val('');
                CalculateGrandTotal();
                $('.unitprice').prop('readonly',true);
            }
            switch (type) {
                case 'Direct':
                    $('#savebutton').show();
                    $('#savebuttonhold').show();
                    $('#savebuttonvoid').hide(); 
                    $('#proformasavebutton').hide();
                    break;
                default:
                        $('#savebutton').hide();
                        $('#savebuttonhold').hide();
                        $('#proformasavebutton').show();
                        $('#savebuttonvoid').hide(); 
                    break;
            }            
    } else {
            if(mysale=="sales"){
                switch (type) {
                    case 'Direct':
                        $('#savebutton').show();
                        $('#savebuttonhold').hide();
                        $('#savebuttonvoid').hide();
                        $('#savebuttoncopy').hide();
                        $('#proformasavebutton').hide();
                        break;
                    default:
                            $('#savebutton').hide();
                            $('#savebuttonhold').hide();
                            $('#savebuttonvoid').hide();
                            $('#savebuttoncopy').hide();
                            $('#proformasavebutton').show(); 
                        break;
                }
            }else{
                $('#datatable-crud-childsalediv').hide();
                $('#savebutton').hide();
                $('#savebuttonhold').show();
                $('#savebuttonvoid').hide();
                $('#savebuttoncopy').show();
            }
    }
    if(voucherTypeVal=="Manual-Receipt")
    {
        $('#docfslabel').html('Doc No <b style="color:red;">*</b>');
        $('#mrcdiv').hide();
        $('#invoicediv').hide();
        $('#CustomerMRC').empty();
        $('#CustomerMRC').select2();
        if(id==0||mysale=="hold"){
            $.get("checkaftercancelmanual/"+store, function (data, textStatus, jqXHR) {
            if(data.countsales>=1 || data.counttestsales>=1){
                Swal.fire({
                        title: 'Notice!',
                        html: 'Please Confirm the cancelled or test sales first<br>እባክዎ መጀመሪያ የተሰረዙትን ሽያጮች ያረጋግጡ::',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ok',
                        allowOutsideClick: false,
                        customClass: {
                        confirmButton: 'btn btn-info',
                        cancelButton: 'btn btn-danger ml-1'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                            $('#inlineForm').modal('hide'); 
                            clearance();
                        
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            $('#voucherType').val('');       
                        }
                    });
            }
            });
        }
    }
    else if(voucherTypeVal=="Fiscal-Receipt")
    {
        $('#docfslabel').html('FS No <b style="color:red;">*</b>');
        var sroreidvar = $('#store').val()||0;
        if(sroreidvar>0){
                $("#CustomerMRC").append('<option selected disabled value=""></option>');
                $.get("getusermrcwithstore/"+sroreidvar, function (data, textStatus, jqXHR) {
                    var mrcno=data.mrc.length;
                    if(mrcno==1){
                        $.each(data.mrc, function (index, value ) {
                        $("#CustomerMRC").append('<option selected value="' + value.mrcNumber + '">' + value.mrcNumber + '</option>').trigger('change');
                        $('#CustomerMRC').select2();
                    });
                    }
                    else{
                        $.each(data.mrc, function (index, value ) {
                        $("#CustomerMRC").append('<option value="' + value.mrcNumber + '">' + value.mrcNumber + '</option>');
                        $('#CustomerMRC').select2();
                    });
                    }
                });
        }
        $('#mrcdiv').show();
        $('#invoicediv').show();
    }
    $("#colorCheck7").prop( "checked", false);
    $("#colorCheck6").prop( "checked", false);
    $('#cancelledsaleslaertdiv').hide();
    $('#canceldocdiv').hide();
    $('#testlabeldiv').hide();
    $('#voidreasondiv').hide();
    $('#voidReaon').val('');
    $('#voidReaon-error').html('');
    $('#status').val('pending..');
}
function confirmtestmessages(){
    Swal.fire({
        title: 'Notice!',
        html: 'Please confirm the cancelled/test sales 1st',
        icon: 'warning',
        showCancelButton: true,
        showConfirmButton:false,
        cancelButtonText: 'Close',
        allowOutsideClick: false,
        customClass: {
        confirmButton: 'btn btn-info',
        cancelButton: 'btn btn-danger ml-1'
        },
        buttonsStyling: false
    }).then(function (result) {
        if (result.value) {
            $('#inlineForm').modal('hide'); 
            clearance();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            $('#CustomerMRC').select2('destroy');
            $('#CustomerMRC').val(null).select2();
        }
    });
}
function removeMrcValidation(){
    var store=$('#store').val()||0;
    var mrc=$('#CustomerMRC').val()||0;
    var id=$('#id').val()||0;
    var mysale=$('#mysales').val()||0;
    $('#paymentType').select2('destroy');
    $('#paymentType').val(null).select2();
    $('#voucherNumber').val('');
    $('#invoiceNo').val('');
    $('#CustomerMRC-error' ).html('');

    if(id==0||mysale=="hold"){
        $.get("checkaftercancel/"+store+"/"+mrc, function (data, textStatus, jqXHR) {
            if(data.countsales>=1 || data.countestsales>=1){
                confirmtestmessages();
            }
            });
    }
}
function paymenttyperemoveeroor(){
        var store=$('#store').val()||0;
        var vouchertype=$('#voucherType').val()||0;
        var mrc=$('#CustomerMRC').val()||0;
        var paymentype=$('#paymentType').val()||0;
        var mysale=$('#mysales').val()||0;
        var id=$('#id').val()||0;
        var status=$('#status').val()||0;
        var saleitem=$('#colorCheck6value').val();
        var saleitem=$('#colorCheck6value').val();
        var numberofItemsLbl=$('#numberofItemsLbl').text()||0;
        var oldevouchertype=$('#oldevouchertype').val();
        var isnewcredit=$('#settleaoutstandingforcreditsales').text();
        var outstandingbalance=$('#outstandingbalancei').val();
        $('#paymenttype-error').html('');
        $('#canceldocdiv').show();
        $('#testlabeldiv').show();
        switch(id){ //this is only work when add new sales
            case 0:
                switch (numberofItemsLbl) {
                    case '0':
                        i=0;
                        j=0;
                        $("#dynamicTable tbody").empty();
                        $("#dynamicTable").show();
                        $('#adds').show();
                        break;
                    default:
                        break;
                }
                $('#voucherNumber').val('');
                $('#invoiceNo').val('');
                break;
            default:
        }
        if(store!=0 && vouchertype!=0 && mrc!=0 && paymentype!=0 ){ // check for auto increments fs and invoice numbers
                $.ajax({
                    type: "GET",
                    url: "{{ url('getfsnumber') }}/"+store+"/"+mrc+"/"+paymentype+"/"+id,
                    success: function (response) {
                        switch (id) {
                            case 0:
                                $("#voucherNumber").val(response.fsnumber);
                                $('#invoiceNo').val(response.prefix+response.invoice);
                                $("#voucherNumber").prop("readonly", true); 
                                $("#invoiceNo").prop("readonly", true);
                                cancelinglabelforadd(response);
                                break;
                            default:
                                console.log('edit='+response.void);
                                cancelinglabel(response);
                                
                                    $('#vouchernumber-error').html('');
                                    $('#invoiceNo-error').html('');
                                break;
                        }
                        switch (paymentype) {
                            case 'Credit':
                                var customerid=$('#customerid').val();
                                var customer=$('#customer').val()||0;
                                if(customer!=customerid){
                                    if(isnewcredit==="No" && parseFloat(outstandingbalance)>0){
                                    resetpaymentype(1);
                                    }
                                }
                                break;
                            default:
                                break;
                        }
                    }
                });
            }
                else if(store!=0 && vouchertype!=0 && mrc==0 && paymentype!=0){
                            $('#voidtypelabel').html('Cancel Sales Doc No');
                            $('#alertboby').html('The sales document number is cancelled!');
                            $.ajax({
                                type: "GET",
                                url: "{{ url('getmanualnumber') }}/"+store+"/"+paymentype+"/"+id,
                                success: function (response) {
                                    switch (response.isincrement) {
                                        case 1:
                                            if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked") && oldevouchertype=="Manual-Receipt"){
                                                checkmanualvloucherfromanual(response.isalelast,response.invoice);
                                            }
                                            else if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked") && oldevouchertype=="Fiscal-Receipt"){
                                                checkmanualvloucherfromfiscal(response.isalelast,response.invoice);
                                            } 
                                            else{
                                                checkmanualvloucherfromanual(response.isalelast,response.invoice);
                                            }
                                            break;
                                        default:
                                                $('#voucherNumber').val(data.invoice);
                                                if(id!=0 && mysale=="sales" && oldevouchertype=="Manual-Receipt"){
                                                    var voucher=$('#voucherNumberhide').val();
                                                }
                                                else if(id!=0 && mysale=="sales" && oldevouchertype=="Fiscal-Receipt"){
                                                    var voucher=$('#voucherNumberhide').val();
                                                }
                                                $("#voucherNumber").prop("readonly", false); 
                                            break;
                                    }
                                    switch (paymentype) {
                                        case 'Credit':
                                            var customerid=$('#customerid').val();
                                            var customer=$('#customer').val()||0;
                                            if(customer!=customerid){
                                                if(isnewcredit==="No" && parseFloat(outstandingbalance)>0){
                                                resetpaymentype(1);
                                                }
                                            }
                                            break;
                                        default:
                                            break;
                                    }
                                }
                            });
                }
    switch (numberofItemsLbl) {
        case 0:
            break;
        default:
            switch (paymentype) {
                case 'Cash':
                    backtocashprice()
                    $('#additionpercentagelbltr').hide();
                    break;
                default:
                    var additionpercent=$('#creditsalesadditionalpercent').text();
                    increasethepriceoncredit(additionpercent);
                    $('#additionpercentagelbltr').show();
                    break;
            }
            break;
    }
}
    function cancelinglabelforadd(response) {
        var mysale=$('#mysales').val()||0;
        var id=$('#id').val()||0;
        var status=$('#status').val()||0;
        switch (response.void) {
            case 1:
                $('#voidtypelabel').html('Cancel Sales FS No');
                $('#alertboby').html('The sales document number is cancelled!');
                break;
            case 2:
                $('#voidtypelabel').text('Cancel Sales Invoice/Ref#');
                $('#alertboby').html('The invoice number is cancelled!');
            break;
            case 3:
                $('#voidtypelabel').text('Cancel Fs & Invoice No');
            break;
            default:
                break;
        }
    }
    function cancelinglabel(response) {
            var mysale=$('#mysales').val()||0;
            var id=$('#id').val()||0;
            var status=$('#status').val()||0;
        switch (response.void) {
            case 1:
                $('#voidtypelabel').html('Cancel Sales FS No');
                $('#alertboby').html('The sales document number is cancelled!');
                if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel") && oldevouchertype=="Manual-Receipt"){
                    console.log('editif2='+response.void);
                    checkfsnocomefrommanual(response.isalelast,response.prefix,response.fsnumber,response.invoice_value,response.status);
                }
                else if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel")  && oldevouchertype=="Fiscal-Receipt"){
                        checkfsumber(response.void,response.isalelast,response.fsnumber,response.prefix,response.invoice_value,response.status);
                } 
                else{
                    checkfsumber(response.void,response.isalelast,response.fsnumber,response.prefix,response.invoice_value,response.status);
                }
                break;
                case 2:
                        if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel") && oldevouchertype=="Fiscal-Receipt"){
                                checkfsumber(response.void,response.isalelast,response.fsnumber,response.prefix,response.invoice_value,response.status);
                        }
                        else if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel") && oldevouchertype=="Manual-Receipt"){
                            checkfsnocomefrommanual(response.isalelast,response.prefix,response.fsnumber,response.invoice_value,response.status);
                        } else{
                            checkfsumber(response.void,response.isalelast,response.fsnumber,response.prefix,response.invoice_value,response.status);
                        }
                        $('#voidtypelabel').text('Cancel Sales Invoice/Ref#');
                        $('#alertboby').html('The invoice number is cancelled!');
                    break;
                    case 3:
                            if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel") && oldevouchertype=="Fiscal-Receipt"){
                                console.log('editif1='+response.void); 
                                checkfsandenvoice(response.isalelast,response.prefix,response.invoice_value);
                            } 
                            else if(id!=0 && mysale=="sales" && (status=="pending.." || status=="Checked" || status=="Cancel") && oldevouchertype=="Manual-Receipt"){
                                checkfsnocomefrommanual(response.isalelast,response.prefix,response.fsnumber,response.invoice_value,response.status);
                            } else{
                                checkfsumber(response.void,response.isalelast,response.fsnumber,response.prefix,response.invoice_value,response.status);
                            }
                        $('#voidtypelabel').text('Cancel Fs & Invoice No');
                        break;
            default:
                break;
        }
    }
function checkfsnocomefrommanual(isalelast,prefix,fsnumber,invoice_value,status){
    switch (isalelast) {
        case 0:
            $('#voucherNumber').val(fsnumber);
            $('#invoiceNo').val(prefix+invoice_value);
            $('#istoincrementenvoice').val(1);
            break;
        default:
                $('#voucherNumber').val('');
                $('#invoiceNo').val('');
                $('#istoincrementenvoice').val(0);
            break;
    }
    $("#invoiceNo").prop("readonly", true);
    $("#voucherNumber").prop("readonly", true);
}
function checkmanualvloucherfromfiscal(islast,invoice) {
        switch (islast) {
            case 0:
                $('#voucherNumber').val(invoice);
                $('#istoincrementenvoice').val(1);
                break;
            default:
                $('#voucherNumber').val('');
                $('#istoincrementenvoice').val(0);
                break;
        }
        $("#voucherNumber").prop("readonly", true); 
}
function checkmanualvloucherfromanual(islast,invoice) {
    var voucher=$('#voucherNumberhide').val();
    var paymentTypehide=$('#paymentTypehide').val()||0;
    var paymentype=$('#paymentType').val()||0;
    switch (islast) {
        case 0:
            if(paymentTypehide==paymentype){
                $('#voucherNumber').val(voucher);
                $('#istoincrementenvoice').val(0);
            } else{
                $('#voucherNumber').val(invoice);
                $('#istoincrementenvoice').val(1);
            }
            break;
        default:
            if(paymentTypehide==paymentype){
                $('#voucherNumber').val(voucher);
                $('#istoincrementenvoice').val(0);
            } else{
                $('#voucherNumber').val('');
                $('#istoincrementenvoice').val(0);
            }
            break;
    }
}
function checkfsumber(fsvoid,isalelast,fsnumber,prefix,invoice_value,status){
    var envoice=$('#invoiceNohide').val();
    var voucher=$('#voucherNumberhide').val()||0;
    var paymentTypehide=$('#paymentTypehide').val()||0;
    var paymentype=$('#paymentType').val()||0;
    var mrchidden=$('#CustomerMRChidden').val();
    var mrc=$('#CustomerMRC').val();
    switch (isalelast) {
        case 0:
            if(mrc==mrchidden){
                    if(paymentTypehide==paymentype){
                        switch (status) {
                            case 'Cancel':
                                    switch (fsvoid) {
                                        case 1:
                                                $('#voucherNumber').val(voucher);
                                            break;
                                            case 2:
                                                $('#voucherNumber').val(fsnumber);
                                            break;
                                        default:
                                            break;
                                    }
                                    $('#invoiceNo').val(prefix+invoice_value);
                                    $('#istoincrementenvoice').val(1);
                                break;
                            default:
                                $('#voucherNumber').val(voucher);
                                $('#invoiceNo').val(envoice);
                                $('#istoincrementenvoice').val(0);
                                break;
                        }
                    } else{
                        switch (fsvoid) {
                                case 1:
                                        $('#voucherNumber').val(voucher);
                                    break;
                                    case 2:
                                        $('#voucherNumber').val(fsnumber);
                                    break;
                                default:
                                    break;
                            }
                        $('#invoiceNo').val(prefix+invoice_value);
                        $('#istoincrementenvoice').val(1);
                    }
            } else{
                $('#voucherNumber').val(fsnumber);
                $('#invoiceNo').val(prefix+invoice_value);
                $('#istoincrementenvoice').val(1);
            }
            break;
        default:
                if(mrc==mrchidden){
                        if(paymentTypehide==paymentype){
                            $('#voucherNumber').val(voucher);
                            $('#invoiceNo').val(envoice);
                            $('#istoincrementenvoice').val(0);
                    } else{
                            $('#voucherNumber').val('');
                            $('#invoiceNo').val('');
                            $('#istoincrementenvoice').val(0);
                    }
                }else{
                    $('#voucherNumber').val('');
                    $('#invoiceNo').val('');
                    $('#istoincrementenvoice').val(0);
                }
            break;
    }
}
function checkfsandenvoice(isalelast,prefix,invoicevalue) {
    var envoice=$('#invoiceNohide').val();
    var voucher=$('#voucherNumberhide').val();
    var paymentTypehide=$('#paymentTypehide').val()||0;
    var paymentype=$('#paymentType').val()||0;
    var mrchidden=$('#CustomerMRChidden').val();
    var mrc=$('#CustomerMRC').val();
    switch (isalelast) {
        case 0:
            if(paymentTypehide==paymentype){
                $('#voucherNumber').val(voucher);
                $('#invoiceNo').val(envoice);
                $('#istoincrementenvoice').val(0);
            } else{
                $('#voucherNumber').val(voucher);
                $('#invoiceNo').val(prefix+invoicevalue);
                $('#istoincrementenvoice').val(1);
            }
            break;
        default:
        if(mrc==mrchidden){
            if(paymentTypehide==paymentype){
                $('#voucherNumber').val(voucher);
                $('#invoiceNo').val(envoice);
                $('#istoincrementenvoice').val(0);
            } else{
                $('#voucherNumber').val(voucher);
                $('#invoiceNo').val(prefix+invoicevalue);
                $('#istoincrementenvoice').val(1);
            }
        }else{
            $('#voucherNumber').val('');
            $('#invoiceNo').val('');
            $('#istoincrementenvoice').val(0);
        }
            break;
    }
}
function increasethepriceoncredit(additionpercent){
    var customer=$('#cdefaultPrice').text();
    switch (customer) {
        case 'Retail':
            increasethepriceoncreditretailcustomer(additionpercent);
        break;
        case 'Wholesale Expire':
            increasethepriceoncreditretailcustomer(additionpercent);
        break;
        default:
            increasethepriceoncreditwholesalecustomer(additionpercent);
            break;
    }
}
function increasethepriceoncreditretailcustomer(additionpercent) {
    var percentoadd=0;
    var retailprice=0;
    var wholesaleprice=0;
    var quantity=0;
    var total=0;
    var taxamount=0;
    var linetotal=0;
    var taxpercent=15;
    var minamount=0;
    var maxamount=0;
    var balance=0;
    var pendingquantity=0;
    var minimumstock=0;
    var cost=0;
    var averagecost=0;
    var maxcost=0;
    var unitprice=0;
    var option=''
    var defaultprice='';
    var typedprice=0;
    var cosetype=$('#costType').val();
    for(var k=1;k<=m;k++){
        quantity=$('#quantity'+k).val()||0;
        if(parseFloat(quantity)>0){
                defaultprice=$('#DefualtPrice'+k).val();
                quantity=$('#quantity'+k).val();
                typedprice=$('#unitprice'+k).val();
                balance=$('#avaliableAllquantity'+k).val();
                pendingquantity=$('#checkependingQauntity'+k).val();
                minimumstock=$('#minimumstock'+k).val();
                minamount=$('#wholesaleminamount'+k).val();
                retailprice=$('#retailerPrice'+k).val();
                wholesaleprice=$('#wholesellerPrice'+k).val();
                averagecost=$('#averagecost'+k).val();
                maxcost=$('#maxCost'+k).val();
                cost=cosetype==0?maxcost:averagecost;
                cost=cost/1.15;
                maxamount=parseFloat(balance)-parseFloat(pendingquantity)-parseFloat(minimumstock);
                switch (defaultprice) {
                    case 'Type':
                        unitprice=typedprice;
                        option = "<option value='Type'>Type</option>";
                        break;
                    default:
                        
                                if(parseFloat(retailprice)>=parseFloat(cost)){
                                    percentoadd=parseFloat(additionpercent/100)+1;
                                    unitprice=(retailprice*percentoadd).toFixed(2);
                                    option = "<option value='Rp'>Rp</option>";
                                } else{
                                    unitprice=0;
                                    option='';
                                }
                        break;
                }
                total=parseFloat(quantity)*parseFloat(unitprice);
                taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                linetotal=parseFloat(total)+parseFloat(taxamount);
                $('#unitprice'+k).val(unitprice);
                $('#DefualtPrice'+k).empty();
                $('#DefualtPrice'+k).append(option);
                $('#DefualtPrice'+k).select2();
                $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                $('#taxamounts'+k).val(taxamount.toFixed(2));
                $('#total'+k).val(linetotal.toFixed(2));
            }
    }
    CalculateGrandTotal();
}
function increasethepriceoncreditwholesalecustomer(additionpercent) {
    var percentoadd=0;
    var retailprice=0;
    var wholesaleprice=0;
    var quantity=0;
    var total=0;
    var taxamount=0;
    var linetotal=0;
    var taxpercent=15;
    var minamount=0;
    var maxamount=0;
    var balance=0;
    var pendingquantity=0;
    var minimumstock=0;
    var cost=0;
    var averagecost=0;
    var maxcost=0;
    var unitprice=0;
    var option=''
    var defaultprice='';
    var typedprice=0;
    var cosetype=$('#costType').val();
    for(var k=1;k<=m;k++){
        quantity=$('#quantity'+k).val()||0;
        if(parseFloat(quantity)>0){
                defaultprice=$('#DefualtPrice'+k).val();
                quantity=$('#quantity'+k).val();
                typedprice=$('#unitprice'+k).val();
                balance=$('#avaliableAllquantity'+k).val();
                pendingquantity=$('#checkependingQauntity'+k).val();
                minimumstock=$('#minimumstock'+k).val();
                minamount=$('#wholesaleminamount'+k).val();
                retailprice=$('#retailerPrice'+k).val();
                wholesaleprice=$('#wholesellerPrice'+k).val();
                averagecost=$('#averagecost'+k).val();
                maxcost=$('#maxCost'+k).val();
                cost=cosetype==0?maxcost:averagecost;
                cost=cost/1.15;
                maxamount=parseFloat(balance)-parseFloat(pendingquantity)-parseFloat(minimumstock);
                switch (defaultprice) {
                    case 'Type':
                        unitprice=typedprice;
                        option = "<option value='Type'>Type</option>";
                        break;
                    default:
                        percentoadd=parseFloat(additionpercent/100)+1;
                        if(parseFloat(quantity)<parseFloat(minamount)){
                                if(parseFloat(retailprice)>=parseFloat(cost)){
                                    unitprice=(retailprice*percentoadd).toFixed(2);
                                    option = "<option value='Rp'>Rp</option>";
                                } else{
                                    unitprice=0;
                                    option='';
                                }
                            }else{
                                if(parseFloat(maxamount)<parseFloat(minamount)){
                                        if(parseFloat(retailprice)>=parseFloat(cost)){
                                            unitprice=(retailprice*percentoadd).toFixed(2);
                                            option = "<option value='Rp'>Rp</option>";
                                        } else{
                                            unitprice=0;
                                            option='';
                                        }
                                } else{
                                    if(parseFloat(quantity)>parseFloat(maxamount)){
                                            
                                            if(parseFloat(retailprice)>=parseFloat(cost)){
                                                unitprice=(retailprice*percentoadd).toFixed(2);
                                                option = "<option value='Rp'>Rp</option>";
                                            }else{
                                                unitprice=0;
                                                option='';
                                            }
                                            
                                    } else{
                                            if(parseFloat(wholesaleprice)>=parseFloat(cost)){
                                                
                                                unitprice=(wholesaleprice*percentoadd).toFixed(2);
                                                option = "<option value='Ws'>Ws</option><option value='Rp'>Rp</option>";
                                            }else{
                                                if(parseFloat(retailprice)>=parseFloat(cost)){
                                                    unitprice=(retailprice*percentoadd).toFixed(2);
                                                    option = "<option value='Rp'>Rp</option>";
                                                } else{
                                                        unitprice=0;
                                                        option='';
                                                }
                                            }
                                    }
                                }
                            }
                        break;
                }
                total=parseFloat(quantity)*parseFloat(unitprice);
                taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                linetotal=parseFloat(total)+parseFloat(taxamount);
                $('#unitprice'+k).val(unitprice);
                $('#DefualtPrice'+k).empty();
                $('#DefualtPrice'+k).append(option);
                $('#DefualtPrice'+k).select2();
                $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                $('#taxamounts'+k).val(taxamount.toFixed(2));
                $('#total'+k).val(linetotal.toFixed(2));
            }
    }
    CalculateGrandTotal();
}
function backtocashprice(){
    var customer=$('#cdefaultPrice').text();
    switch (customer) {
        case 'Retail':
            backtocashpriceretailcustomer();
            break;
        case 'Wholesale Expire':
            backtocashpriceretailcustomer();
            break;
        default:
            backtocashpricewholesalecustomer();
            break;
    }
}
function backtocashpriceretailcustomer(){
    var retailprice=0;
    var wholesaleprice=0;
    var quantity=0;
    var total=0;
    var taxamount=0;
    var linetotal=0;
    var taxpercent=15;
    var minamount=0;
    var maxamount=0;
    var balance=0;
    var pendingquantity=0;
    var minimumstock=0;
    var cost=0;
    var averagecost=0;
    var maxcost=0;
    var unitprice=0;
    var option=''
    var defaultprice='';
    var typedprice=0;
    var cosetype=$('#costType').val();
    for(var k=1;k<=m;k++){
        quantity=$('#quantity'+k).val()||0;
        if(parseFloat(quantity)>0){
                defaultprice=$('#DefualtPrice'+k).val();
                quantity=$('#quantity'+k).val();
                typedprice=$('#unitprice'+k).val();
                balance=$('#avaliableAllquantity'+k).val();
                pendingquantity=$('#checkependingQauntity'+k).val();
                minimumstock=$('#minimumstock'+k).val();
                minamount=$('#wholesaleminamount'+k).val();
                retailprice=$('#retailerPrice'+k).val();
                wholesaleprice=$('#wholesellerPrice'+k).val();
                averagecost=$('#averagecost'+k).val();
                maxcost=$('#maxCost'+k).val();
                cost=cosetype==0?maxcost:averagecost;
                cost=cost/1.15;
                maxamount=parseFloat(balance)-parseFloat(pendingquantity)-parseFloat(minimumstock);
                switch (defaultprice) {
                    case 'Type':
                        unitprice=typedprice;
                        option = "<option value='Type'>Type</option>";
                        break;
                    default:
                            if(parseFloat(retailprice)>=parseFloat(cost)){
                                unitprice=retailprice;
                                option = "<option value='Rp'>Rp</option>";
                            } else{
                                unitprice=0;
                                option='';
                            }
                        break;
                }
                total=parseFloat(quantity)*parseFloat(unitprice);
                taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                linetotal=parseFloat(total)+parseFloat(taxamount);
                $('#unitprice'+k).val(unitprice);
                $('#DefualtPrice'+k).empty();
                $('#DefualtPrice'+k).append(option);
                $('#DefualtPrice'+k).select2();
                $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                $('#taxamounts'+k).val(taxamount.toFixed(2));
                $('#total'+k).val(linetotal.toFixed(2));
            }
    }
    CalculateGrandTotal();
}
function backtocashpricewholesalecustomer(){
    var retailprice=0;
    var wholesaleprice=0;
    var quantity=0;
    var total=0;
    var taxamount=0;
    var linetotal=0;
    var taxpercent=15;
    var minamount=0;
    var maxamount=0;
    var balance=0;
    var pendingquantity=0;
    var minimumstock=0;
    var cost=0;
    var averagecost=0;
    var maxcost=0;
    var unitprice=0;
    var option=''
    var defaultprice='';
    var typedprice=0;
    var cosetype=$('#costType').val();
    for(var k=1;k<=m;k++){
        quantity=$('#quantity'+k).val()||0;
        if(parseFloat(quantity)>0){
                defaultprice=$('#DefualtPrice'+k).val();
                quantity=$('#quantity'+k).val();
                typedprice=$('#unitprice'+k).val();
                balance=$('#avaliableAllquantity'+k).val();
                pendingquantity=$('#checkependingQauntity'+k).val();
                minimumstock=$('#minimumstock'+k).val();
                minamount=$('#wholesaleminamount'+k).val();
                retailprice=$('#retailerPrice'+k).val();
                wholesaleprice=$('#wholesellerPrice'+k).val();
                averagecost=$('#averagecost'+k).val();
                maxcost=$('#maxCost'+k).val();
                cost=cosetype==0?maxcost:averagecost;
                cost=cost/1.15;
                maxamount=parseFloat(balance)-parseFloat(pendingquantity)-parseFloat(minimumstock);
                switch (defaultprice) {
                    case 'Type':
                        unitprice=typedprice;
                        option = "<option value='Type'>Type</option>";
                        break;
                    default:
                        if(parseFloat(quantity)<parseFloat(minamount)){
                            if(parseFloat(retailprice)>=parseFloat(cost)){
                                unitprice=retailprice;
                                option = "<option value='Rp'>Rp</option>";
                            } else{
                                unitprice=0;
                                option='';
                            }
                        }else{
                            if(parseFloat(maxamount)<parseFloat(minamount)){
                                    if(parseFloat(retailprice)>=parseFloat(cost)){
                                        unitprice=retailprice;
                                        option = "<option value='Rp'>Rp</option>";
                                    } else{
                                        unitprice=0;
                                        option='';
                                    }
                            } else{
                                if(parseFloat(quantity)>parseFloat(maxamount)){
                                        
                                        if(parseFloat(retailprice)>=parseFloat(cost)){
                                            unitprice=retailprice;
                                            option = "<option value='Rp'>Rp</option>";
                                        }else{
                                            unitprice=0;
                                            option='';
                                        }
                                        
                                } else{
                                        
                                        if(parseFloat(wholesaleprice)>=parseFloat(cost)){
                                            unitprice=wholesaleprice;
                                            option = "<option value='Ws'>Ws</option>";
                                        }else{
                                            if(parseFloat(retailprice)>=parseFloat(cost)){
                                                unitprice=retailprice;
                                                option = "<option value='Rp'>Rp</option>";
                                            } else{
                                                    unitprice=0;
                                                    option='';
                                            }
                                        }
                                }
                            }
                        }
                        break;
                }
                total=parseFloat(quantity)*parseFloat(unitprice);
                taxamount=parseFloat(total)*parseFloat(taxpercent)/100;
                linetotal=parseFloat(total)+parseFloat(taxamount);
                $('#unitprice'+k).val(unitprice);
                $('#DefualtPrice'+k).empty();
                $('#DefualtPrice'+k).append(option);
                $('#DefualtPrice'+k).select2();
                $('#BeforeTaxPrice'+k).val(total.toFixed(2));
                $('#taxamounts'+k).val(taxamount.toFixed(2));
                $('#total'+k).val(linetotal.toFixed(2));
            }
    }
    CalculateGrandTotal();
}
function openvoucherNumber(){
    $("#voucherNumber").prop("readonly", false);
}
function openinvoiceNo(){
    $("#invoiceNo").prop("readonly", false);
}
function removevoucherNumberValidation(){
$('#vouchernumber-error' ).html('');
}
function removeinvoicenumbervaliation(){
    $('#invoiceNo-error' ).html('');
}

function removeStoreValidation(){
    $('#store-error' ).html('');
    $("#dynamicTable tbody").empty();
}
function removeDateValidation(){

    $('#date-error' ).html('');
}
function clearvoidreason(){
    $('#voidReaon-error').html('');
}
    function closeinlineFormModalWithClearValidation(){
        var id=$('#id').val()||0;
        var voidreason=$('#voidReaon').val()||0;
        var numberosales=$('#numberofItemsLbl').text()||0;
        var mysale=$('#mysales').val()||0;
        var voucher=$('#voucherNumber').val()||0;
        var envoice=$('#invoiceNo').val()||0;
        var oTable = $('#salesdatatables').dataTable(); 
            oTable.fnDraw(false);
            clearance();
}
function clearance(){
        $('#savebutton').prop('disabled',false);
        $('#savebuttoncopy').prop('disabled',false);
        $('#savebuttoncopy').text('Move to sales');
        $("#inlineForm").modal('hide');
        $('#voidreasondiv').hide();
        $('#voidReaon').val('');
        $('#voidReaon-error').html('');
        $("#dynamicTable tbody").empty();
        $("#Register")[0].reset();
        $('#store').select2('destroy');
        $('#store').val(null).select2();
        $('#CustomerMRC').select2('destroy');
        $('#CustomerMRC').val(null).select2();
        $('#customer-error').html('');
		$('#vouchernumber-error' ).html('');
		$('#date-error' ).html('');
        $('#CustomerMRC-error' ).html('');
        $('#customerInfoCardDiv').hide();
        $('tr td:nth-child(6)').show();
        $('#paymenttype-error' ).html("");
        $('#voidReaon-error' ).html("");
        $('#invoiceNo-error' ).html("");
        $('#proformaNumberdiv' ).hide("");
}
function voidReason(){
        $('#reason-error').html("");
    }
    function numformat(val){
        while (/(\d+)(\d{3})/.test(val.toString())){
        val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
        }
        return val;
    }
    function serialnumberVal(){
        $( '#serialnumbers-error').html("");
    }

</script>
@endsection