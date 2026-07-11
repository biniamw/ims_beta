@extends('layout.app1')
@section('title')
@endsection
@section('content')
    <div class="app-content content">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <div style="width:22%;">
                                <h3 class="card-title">Goods Receiving</h3>
                                <label strong style="font-size: 10px;"></label>
                                <div class="form-group">
                                    @if (auth()->user()->can('Receiving-Add') ||auth()->user()->can('Hold-Add'))
                                    <label strong style="font-size: 12px;font-weight:bold;">Fiscal Year</label>
                                    <div>
                                        <select class="select2 form-control" data-style="btn btn-outline-secondary waves-effect" name="fiscalyear[]" id="fiscalyear" data-actions-box="true" data-selected-text-format="count" data-count-selected-text="Fiscal Year ({0})">
                                        @foreach ($fiscalyears as $fiscalyears)
                                            <option value="{{ $fiscalyears->FiscalYear }}">{{ $fiscalyears->Monthrange }}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                    @endcan
                                </div>
                            </div>
                            
                            <ul class="nav nav-tabs justify-content-right" role="tablist" style="margin-top:-80px;">
                                @can('Receiving-View')
                                    <li class="nav-item">
                                        <a class="nav-link active" id="Accepted-tab" data-toggle="tab" href="#accepted"
                                            aria-controls="accepted" role="tab" aria-selected="true" onclick="refreshbothtbl()">Receiving List</a>
                                    </li>
                                @endcan
                                @can('Hold-View')
                                    <li class="nav-item">
                                        <a class="nav-link" id="hold-tab" data-toggle="tab" href="#hold"
                                            aria-controls="hold" role="tab" aria-selected="false" onclick="refreshbothtbl()">Receiving Hold List</a>
                                    </li>
                                @endcan
                            </ul> 
                            <div style="text-align: right;">  
                            @if (auth()->user()->can('Receiving-Add') ||auth()->user()->can('Hold-Add'))
                                <button type="button" class="btn btn-gradient-info btn-sm addrecbutton" data-toggle="modal">Add</button>
                            @endif
                            </div>
                        </div>
                        <div class="card-datatable">
                            <div class="tab-content">
                                @can('Receiving-View')
                                    <div class="tab-pane active" id="accepted" aria-labelledby="accepted" role="tabpanel">
                                        <div style="width:98%; margin-left:1%;">
                                            <div>
                                                <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 0%;">Id</th>
                                                            <th style="width: 0%;">#</th>
                                                            <th style="width: 5%;">GRV No.</th>
                                                            <th style="width: 5%;">Category</th>
                                                            <th style="width: 10%;">Supplier Name</th>
                                                            <th style="width: 10%;">TIN</th>
                                                            <th style="width: 5%;">Payment Type</th>
                                                            <th style="width: 10%;">Store / Shop</th>
                                                            <th style="width: 5%;">Voucher Type</th>
                                                            <th style="width: 10%;">MRC No.</th>
                                                            <th style="width: 10%;">Doc/Fs #</th>
                                                            <th style="width: 10%;">Invoice/Ref #</th>
                                                            <th style="width: 10%;">Invoice Date</th>
                                                            <th style="width: 10%;">Status</th>
                                                            <th style="width: 8%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                                @can('Hold-View')
                                    <div class="tab-pane" id="hold" aria-labelledby="hold" role="tabpanel">
                                        <div style="width:98%; margin-left:1%;">
                                            <div>
                                                <table id="laravel-datatable-crud-hold" class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 0%;">Id</th>
                                                            <th style="width: 0%;">#</th>
                                                            <th style="width: 5%;">Hold No.</th>
                                                            <th style="width: 5%;">Category</th>
                                                            <th style="width: 10%;">Supplier Name</th>
                                                            <th style="width: 10%;">TIN</th>
                                                            <th style="width: 5%;">Payment Type</th>
                                                            <th style="width: 10%;">Store / Shop</th>
                                                            <th style="width: 5%;">Voucher Type</th>
                                                            <th style="width: 10%;">MRC No.</th>
                                                            <th style="width: 10%;">Doc/Fs #</th>
                                                            <th style="width: 10%;">Invoice/Ref #</th>
                                                            <th style="width: 10%;">Invoice Date</th>
                                                            <th style="width: 8%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!--Toast Start-->
    <div class="toast align-items-center text-white bg-primary border-0" id="myToast" role="alert"
        style="position: absolute; top: 2%; right: 40%; z-index: 7000; border-radius:15px;">
        <div class="toast-body">
            <strong id="toast-massages"></strong>
            <button type="button" class="ficon" data-feather="x" data-dismiss="toast">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    <!--Toast End-->

    <!--Registration Modal -->
    <div class="modal fade" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y:scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="newreceivingmodaltitles">New Receiving</h4>
                    <div class="row">
                        <div style="text-align: right;" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeModalWithClearValidation()"><span aria-hidden="true">&times;</span></button>
                    </div>   
                </div>
                <form id="RegisterRec">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <section id="input-mask-wrapper">
                            <div class="col-xl-12">
                                <div class="row">
                                    <div class="col-xl-9 col-lg-12">
                                        <div class="row">
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Supplier</label>
                                                <div>
                                                    <select class="select2 form-control" name="supplier" id="supplier" onchange="supplierVal()">
                                                        <option selected disabled value=""></option>
                                                        @foreach ($customerSrc as $customerSrc)
                                                            <option value="{{ $customerSrc->id }}">{{ $customerSrc->Code }}     ,       {{ $customerSrc->Name }}  ,     {{ $customerSrc->TinNumber }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="supplier-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Payment Type</label>
                                                <select class="select2 form-control" name="PaymentType" id="PaymentType" onchange="paymentTypeVal()">
                                                    <option selected value=""></option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Credit">Credit</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="paymentType-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                                <label style="font-size: 14px;">Receiving Type</label>
                                                <select class="select2 form-control" name="VoucherStatus" id="VoucherStatus" onchange="voucherStatusFn()">
                                                    <option selected value=""></option>
                                                    <option value="1">With</option>
                                                    <option value="2">WithOut</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="voucherstatus-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 invprop">
                                                <label style="font-size: 14px;">Voucher Type</label>
                                                <select class="select2 form-control" name="voucherType" id="voucherType" onchange="voucherTypeVal()">
                                                    <option selected value=""></option>
                                                    <option class="regularoption" value="Fiscal-Receipt">Fiscal-Receipt</option>
                                                    <option class="regularoption" value="Manual-Receipt">Manual-Receipt</option>
                                                    <option class="irregularoption" value="Declarasion">Declarasion</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="voucherType-error" class="errlblclass"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 invprop">
                                                <label strong style="font-size: 14px;" id="docinfolbl">FS Number</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" placeholder="Doc/Fs Number" class="form-control invtypeval" name="VoucherNumber" id="VoucherNumber" onkeyup="voucherNumberval()" onkeypress="return ValidateOnlyNum(event);" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="voucherNumber-error" class="errlblclass"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 invprop" id="invoicenumberdiv" style="display: none;">
                                                <label strong style="font-size: 14px;">Invoice/Ref. #</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" placeholder="Invoice/Reference Number" class="form-control invtypeval" name="InvoiceNumber" id="InvoiceNumber" onkeyup="invoiceNumberval()"/>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="invoiceNumber-error" class="errlblclass"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 invprop" id="mrcDiv">
                                                <label strong style="font-size: 14px;">MRC Number</label>
                                                <div>
                                                    <select class="select2 form-control" name="MrcNumber" id="MrcNumber" onchange="mrcNumberVal()">
                                                        <option selected disabled value=""></option>
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="mrcNumber-error" class="errlblclass"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12">
                                                <label id="invdatelbl" style="font-size: 14px;">Invoice Date</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" id="date" name="date" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" onchange="dateVal()"/>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12">
                                                <label strong style="font-size: 14px;">Receiving Store/Shop</label>
                                                <div>
                                                    <select class="select2 form-control" name="store" id="store" onchange="storeVal()">
                                                        <option selected disabled value=""></option>
                                                        @foreach ($storeSrc as $storeSrc)
                                                            <option value="{{ $storeSrc->StoreId }}">{{ $storeSrc->StoreName }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="store-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12">
                                                <label strong style="font-size: 14px;">Purchased By</label>
                                                <div>
                                                    <select class="select2 form-control" name="Purchaser" id="Purchaser" onchange="purchaserVal()">
                                                        <option selected disabled value=""></option>
                                                        @foreach ($purchaser as $purchaser)
                                                            <option value="{{ $purchaser->username }}"> {{ $purchaser->username }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="purchaser-error"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12">
                                                <label strong style="font-size: 14px;">Memo</label>
                                                <div>
                                                    <textarea type="text" placeholder="Write Memo here..." class="form-control" name="Memo" id="Memo"></textarea>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="memo-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row"></div>
                                    </div>
                                    <div class="col-xl-3 col-lg-12">
                                        <div class="card">
                                            <div class="card-header" style="background-color: hsl(47,83%,91%);height:0.5rem;border: 0.5px solid hsl(47,65%,84%);position:relative;">
                                                <div class="card-title">
                                                    <p style="margin-top:-10px;margin-left:-15px;">
                                                        <label id="supplierinformationlbl" strong style="font-size: 13px;font-weight:bold;">Supplier Information</label>
                                                    </p>
                                                </div>
                                                <div class="heading-elements">
                                                    <p style="margin-top:-15px;margin-right:-15px;display:none;">
                                                        @can('Customer-Add')
                                                            <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-dark waves-effect" onclick="addsupplier()" title="Add new supplier">
                                                                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                                            </button>
                                                        @endcan
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card-body scroll scrdiv" id="infoCardDiv" style="background-color: hsl(47,87%,94%);border: 0.5px solid hsl(47,65%,84%);">
                                                <div style="text-align: left;">
                                                    <table style="width: 100%;margin-left:-15px;margin-top:5px;">
                                                        <tr>
                                                            <td style="width: 30%">
                                                                <label strong style="font-size: 12px;">Category</label>
                                                            </td>
                                                            <td>
                                                                <label id="categoryInfoLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label strong style="font-size: 12px;">Name</label>
                                                            </td>
                                                            <td>
                                                                <label id="nameInfoLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label strong style="font-size: 12px;">TIN</label>
                                                            </td>
                                                            <td>
                                                                <label id="tinInfoLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label strong style="font-size: 12px;">VAT #</label>
                                                            </td>
                                                            <td>
                                                                <label id="vatInfoLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: -1.2rem;">
                                    <div class="col-xl-12 col-lg-12">
                                        <div class="divider">
                                            <div class="divider-text">-</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-12 col-lg-12">
                                        <div class="table-responsive">
                                            <table id="dynamicTable" class="mb-0 rtable" style="width:100%;">
                                                <thead>
                                                    <tr>
                                                        <th style="width:3%;">#</th>
                                                        <th style="width:25%">Item Name</th>
                                                        <th style="width:10%">UOM</th>
                                                        <th style="width:11%">Quantity</th>
                                                        <th style="width:12%">Unit Cost</th>
                                                        <th style="width:12%" id="beforeAfterTax">Before Tax</th>
                                                        <th style="width:12%" class="vatproperty">Tax Amount</th>
                                                        <th style="width:12%" class="vatproperty">Total Cost</th>
                                                        <th style="width:3%"></th>
                                                    </tr>
                                                <thead>
                                                <tbody></tbody>
                                            </table>
                                            <div id="holdEditDiv">
                                                <table id="holdEditTable" class="display table-bordered table-striped table-hover dt-responsive" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>id</th>
                                                            <th>#</th>
                                                            <th>HeaderId</th>
                                                            <th>Item Code</th>
                                                            <th>Item Name</th>
                                                            <th>SKU No.</th>
                                                            <th>UOM</th>
                                                            <th>Quantity</th>
                                                            <th>Unit Cost</th>
                                                            <th>Before Tax</th>
                                                            <th>Tax Amount</th>
                                                            <th>Total Cost</th>
                                                            <th style="width: 15%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                            <div id="receivingEditDiv">
                                                <table id="receivingEditTable" class="display table-bordered table-striped table-hover dt-responsive" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>id</th>
                                                            <th>#</th>
                                                            <th>HeaderId</th>
                                                            <th>Item Code</th>
                                                            <th>Item Name</th>
                                                            <th>SKU No.</th>
                                                            <th>UOM</th>
                                                            <th>Quantity</th>
                                                            <th>Unit Cost</th>
                                                            <th>Before Tax</th>
                                                            <th>Tax Amount</th>
                                                            <th>Total Cost</th>
                                                            <th></th>
                                                            <th style="width: 15%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                            <table class="mb-0">
                                                <tr>
                                                    <td>
                                                        <button type="button" name="adds" id="adds" onclick="appData()" class="btn btn-success btn-sm"><i class="fa fa-plus" aria-hidden="true"></i>  Add New</button>
                                                        <button type="button" name="addhold" id="addhold" class="btn btn-success btn-sm" data-toggle="modal" data-target="#newholdmodal" onclick="getheaderId();"><i data-feather='plus'></i> Add New</button>
                                                        <button type="button" name="addreceiving" id="addreceiving" class="btn btn-success btn-sm" data-toggle="modal" data-target="#newholdmodal" onclick="getReceivingHeader();"><i data-feather='plus'></i> Add New</button>
                                                    <td>
                                                </tr>
                                            </table>
                                            <div class="col-xl-12">
                                                <div class="row">
                                                    <div class="col-xl-9 col-lg-12">
                                                        
                                                    </div>
                                                    <div class="col-xl-3 col-lg-12">
                                                        <table style="width:103%;text-align:right" id="pricingTable" class="rtable">
                                                            <tr>
                                                                <td style="text-align: right;width:45%"><label id="subGrandTotalLbl" style="font-size: 14px;">Sub Total</label></td>
                                                                <td style="text-align: center; width:55%">
                                                                    <label id="subtotalLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                    <input type="hidden" placeholder="" class="form-control" name="subtotali" id="subtotali" readonly="true" value="0" />
                                                                </td>
                                                            </tr>
                                                            <tr class="vatproperty">
                                                                <td style="text-align: right;"><label strong style="font-size: 14px;">Tax</label></td>
                                                                <td style="text-align: center;">
                                                                    <label id="taxLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                    <input type="hidden" placeholder="" class="form-control" name="taxi" id="taxi" readonly="true" value="0" />
                                                                </td>
                                                            </tr>
                                                            <tr class="vatproperty">
                                                                <td style="text-align: right;"><label strong style="font-size: 14px;">Grand Total</label></td>
                                                                <td style="text-align: center;">
                                                                    <label id="grandtotalLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                    <input type="hidden" placeholder="" class="form-control" name="grandtotali" id="grandtotali" readonly="true" value="0" />
                                                                </td>
                                                            </tr>
                                                            <tr id="witholdingTr">
                                                                <td style="text-align: right;"><label id="withodingTitleLbl" strong style="font-size: 14px;">Witholding</label></td>
                                                                <td style="text-align: center;">
                                                                    <label id="witholdingAmntLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                    <input type="hidden" placeholder="" class="form-control" name="witholdingAmntin" id="witholdingAmntin" readonly="true" value="0" />
                                                                </td>
                                                            </tr>
                                                            <tr id="netpayTr">
                                                                <td style="text-align: right;"><label strong style="font-size: 14px;">Net Pay</label></td>
                                                                <td style="text-align: center;">
                                                                    <label id="netpayLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                    <input type="hidden" placeholder="" class="form-control" name="netpayin" id="netpayin" readonly="true" value="0" />
                                                                </td>
                                                            </tr>  
                                                            <tr>
                                                                <td style="text-align: right;"><label strong style="font-size: 14px;">No. of Items</label></td>
                                                                <td style="text-align: center;"><label id="numberofItemsLbl" strong style="font-size: 14px; font-weight: bold;">0</label></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align: right;" colspan="2">
                                                                    @can('Receiving-Hide')
                                                                        <div class="form-check form-check-inline" id="hideGRV">
                                                                            <label class="form-check-label" for="hideGRVCBX">Hide GRV :</label>
                                                                            <input class="form-check-input" name="hideGRVCBX" type="checkbox" id="hideGRVCBX" />
                                                                            <input type="hidden" placeholder="" class="form-control" name="hidegrvcheckbox" id="hidegrvcheckbox" readonly="true" value="0" />
                                                                        </div>
                                                                    @endcan
                                                                    <div class="form-check form-check-inline" id="printgrvdiv">
                                                                        <label class="form-check-label" for="printGRVCBX">Print GRV :</label>
                                                                        <input class="form-check-input" name="printGRVCBX" type="checkbox" id="printGRVCBX" checked />
                                                                        <input type="hidden" placeholder="" class="form-control" name="checkboxVali" id="checkboxVali" readonly="true" value="" />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-12" style="display:none;" id="iteminfocard">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title">Item Info</h6>
                                                <a data-action="reload"><i data-feather="rotate-cw"></i></a>
                                            </div>
                                            <div class="card-body" id="itemInfoCardDiv">
                                                <table>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Item Code: </label>
                                                        </td>
                                                        <td>
                                                            <label id="itemcodeInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Item Name: </label>
                                                        </td>
                                                        <td>
                                                            <label id="itemInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">UOM: </label>
                                                        </td>
                                                        <td>
                                                            <label id="uomInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Category: </label>
                                                        </td>
                                                        <td>
                                                            <label id="itemCategoryInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Retailer Price: </label>
                                                        </td>
                                                        <td>
                                                            <label id="rpInfoLbl" strong style="font-size: 12px;" class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Wholeseller Price:
                                                            </label>
                                                        </td>
                                                        <td>
                                                            <label id="wsInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Tax %: </label>
                                                        </td>
                                                        <td>
                                                            <label id="taxInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">SKU #: </label>
                                                        </td>
                                                        <td>
                                                            <label id="skuInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label strong style="font-size: 12px;">Part #: </label>
                                                        </td>
                                                        <td>
                                                            <label id="partNumInfoLbl" strong style="font-size: 12px;"
                                                                class="badge badge-warning"></label>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <div style="display:none;">
                            <select class="select2 form-control eNames" data-style="btn btn-outline-secondary waves-effect" name="eNames" id="itemnamefooter">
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
                        <input type="hidden" placeholder="" class="form-control" name="holdnumberi" id="holdnumberi" readonly="true" value=""/>
                        <input type="hidden" placeholder="" class="form-control" name="receivingnumberi" id="receivingnumberi" readonly="true" value=""/>
                        @can('Receiving-Add')
                            <button id="saveHoldbutton" type="button" class="btn btn-info">Save</button>
                            <button id="savebutton" type="button" class="btn btn-info">Save</button>
                        @endcan
                        @can('Hold-Add')
                            <button id="holdbutton" type="button" class="btn btn-info">Hold</button>
                        @endcan
                        <button id="closebuttonk" type="button" class="btn btn-danger closebutton" onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End Registation Modal -->

    <!--Start Delete modal -->
    <div class="modal fade text-left" id="examplemodal-delete" data-keyboard="false" data-backdrop="static" tabindex="-1"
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
                <form id="deletform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size:16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="id" id="did">
                            <span class="text-danger">
                                <strong id="uname-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletebtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonl" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Delete Modal -->

    <!--Start add new hold modal -->
    <div class="modal fade text-left" id="newholdmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">New Item</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeHoldAddModal()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="newHoldform">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="table-responsive" style="min-height: 250px;">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width:30%;">
                                            <label strong style="font-size: 14px;">Item Name</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">UOM</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">Quantity</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">Unit_Cost</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">Before_Tax</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">Tax_Amount</label>
                                        </td>
                                        <td>
                                            <label strong style="font-size: 14px;">Total_Cost</label>
                                        </td>
                                    </tr>
                                    <tr style="height: 50%;">
                                        <td>
                                            <select class="selectpicker form-control" data-live-search="true"
                                                data-style="btn btn-outline-secondary waves-effect" name="addHoldItem"
                                                id="addHoldItem" onchange="itemNameHoldVal()" style="position: absolute;">
                                                <option selected disabled value=""></option>
                                                @foreach ($itemSrcAddHold as $itemSrcAddHold)
                                                    <option style="width: 20%" value="{{ $itemSrcAddHold->id }}">
                                                        {{ $itemSrcAddHold->Code }} ,
                                                        {{ $itemSrcAddHold->Name }} , {{ $itemSrcAddHold->SKUNumber }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" class="form-control" name="itid" id="itid"
                                                readonly="true" />
                                            <input type="hidden" class="form-control" name="receivingidinput"
                                                id="receivingidinput" readonly="true" />
                                            <input type="hidden" class="form-control" name="receIds" id="receIds"
                                                readonly="true" />
                                            <input type="hidden" class="form-control" name="recId" id="recId"
                                                readonly="true" />
                                            <input type="hidden" class="form-control" name="recevingedit"
                                                id="recevingedit" readonly="true" />
                                            <input type="hidden" class="form-control" name="stId" id="stId"
                                                readonly="true" />
                                            <input type="hidden" class="form-control" name="receivingstoreid"
                                                id="receivingstoreid" readonly="true" />
                                            <input type="hidden" class="form-control" name="editVal" id="editVal"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="defaultuomi" id="defaultuomi"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="newuomi" id="newuomi"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="convertedqi" id="convertedqi"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="convertedamnti"
                                                id="convertedamnti" value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="itemidi" id="itemidi"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="retailerpricei"
                                                id="retailerpricei" value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="wholeselleri"
                                                id="wholeselleri" value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="taxpercenti" id="taxpercenti"
                                                value="0" readonly="true" />
                                            <input type="hidden" class="form-control" name="itemtypei" id="itemtypei"
                                                value="0" readonly="true" />
                                        </td>
                                        <td>
                                            <select id="uoms" class="select2 form-control uoms"
                                                onchange="uomsavedVal(this)" name="uoms"></select>
                                        </td>
                                        <td style="width: 10%">
                                            <input type="number" name="quantityhold" placeholder="Quantity"
                                                id="quantityhold" class="quantityhold form-control"
                                                onkeyup="CalculateAddHoldTotal(this)"
                                                onkeypress="return ValidateNum(event);" onkeydown="validateQuantityVal();"
                                                ondrop="return false;" onpaste="return false;" />
                                        </td>
                                        <td style="width: 10%">
                                            <input type="number" name="unitcosthold" placeholder="Unit Cost"
                                                id="unitcosthold" class="unitcosthold form-control"
                                                onkeyup="CalculateAddHoldTotal(this)"
                                                onkeypress="return ValidateNum(event);" onkeydown="validateUnitcostVal();"
                                                ondrop="return false;" onpaste="return false;" />
                                        </td>
                                        <td style="width: 10%">
                                            <input type="number" name="beforetaxhold" placeholder="Before Tax"
                                                id="beforetaxhold" class="beforetaxhold form-control" readonly
                                                style="font-weight:bold;" />
                                        </td>
                                        <td style="width: 10%">
                                            <input type="number" name="taxamounthold" placeholder="Tax Amount"
                                                id="taxamounthold" class="taxamounthold form-control" readonly
                                                style="font-weight:bold;" />
                                        </td>
                                        <td style="width: 10%">
                                            <input type="number" name="totalcosthold" placeholder="Total Cost"
                                                id="totalcosthold" class="totalcosthold form-control" readonly
                                                style="font-weight:bold;" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addholdItem-error"></strong>
                                            </span>
                                        </td>
                                        <td></td>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addHoldQuantity-error"></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addHoldunitCost-error"></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addHoldbeforeTax-error"></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addHoldTaxAmount-error"></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-danger">
                                                <strong id="addHoldTotalAmount-error"></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="savenewreceiving" type="button" class="btn btn-info">Save</button>
                        <button id="savenewhold" type="button" class="btn btn-info">Save</button>
                        <button id="closebuttona" type="button" class="btn btn-danger" onclick="closeHoldAddModal()"
                            data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End add new hold Modal -->

    <!--Start Hold Data Delete modal -->
    <div class="modal fade text-left" id="holddataremoved" data-keyboard="false" data-backdrop="static" tabindex="-1"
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
                <form id="deleteholddataform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="holddataremove" id="holddataremove" readonly="true">
                            <span class="text-danger">
                                <strong id="holddata-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleteholddata" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonb" type="button" class="btn btn-danger"
                            onclick="closeModalWithClearValidation()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Hold Data Delete Modal -->

    <!--Start Hold Item Delete modal -->
    <div class="modal fade text-left" id="holdremovemodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteholditemform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="holdremoveid" id="holdremoveid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="holdremoveheaderid" id="holdremoveheaderid" readonly="true">
                            <span class="text-danger">
                                <strong id="uname-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deleteholdbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonc" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Hold Item Delete Modal -->

    <!--Start Receiving Item Delete modal -->
    <div class="modal fade text-left" id="receivingremovemodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deletereceivingitemform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="receivingremoveid" id="receivingremoveid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="receivingremoveheaderid" id="receivingremoveheaderid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="numofitemi" id="numofitemi" readonly="true">
                            <span class="text-danger">
                                <strong id="uname-error"></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletereceivingbtn" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttond" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Receiving Item Delete Modal -->

    <!--Start Info Modal -->
    <div class="modal fade text-left" id="docInfoModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="receivinginfomodaltitle">Receiving Information Detail</h4>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeInfoModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="holdInfo">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-6 col-12">
                                            <section id="collapsible">
                                                <div class="card collapse-icon">
                                                    <div class="collapse-default">
                                                        <div class="card">
                                                            <div id="headingCollapse1" class="card-header" data-toggle="collapse" role="button" data-target=".infoscl" aria-expanded="false" aria-controls="collapse1">
                                                                <span class="lead collapse-title">Supplier ,Invoice,Action & Others Information</span>
                                                                <div style="text-align: right;" id="statustitles"></div>
                                                            </div>
                                                            <div id="collapse1" role="tabpanel" aria-labelledby="headingCollapse1" class="collapse infoscl">
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        <div class="col-lg-3 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                                            <div class="card">
                                                                                <div class="card-header">
                                                                                    <h6 class="card-title">Supplier Information</h6>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <div class="row">
                                                                                        <table>
                                                                                            <tr>
                                                                                                <td style="width: 40%"><label style="font-size: 14px;">Supplier Category</label></td>
                                                                                                <td style="width: 60%"><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocCustomerCategory"></label></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><label style="font-size: 14px;">Supplier Name</label></td>
                                                                                                <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocCustomerName"></label></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><label style="font-size: 14px;">TIN</label></td>
                                                                                                <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infotinnumberlbl"></label></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><label style="font-size: 14px;">VAT #</label></td>
                                                                                                <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infovatnumberlbl"></label></td>
                                                                                            </tr>
                                                                                        </table>
                                                                                    </div>
                                                                                    <div class="divider">
                                                                                        <div class="divider-text">Receiving Store/Shop & Document No.</div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <table style="width: 100%;">
                                                                                            <tr>
                                                                                                <td style="width:50%;"><label style="font-size: 14px;">Receiving Store/Shop</label></td>
                                                                                                <td style="width:50%;text-align:left;"><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocReceivingStore"></label></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><label style="font-size: 14px;">Document #</label></td>
                                                                                                <td><label class="font-weight-bolder infolbls" id="infoDocDocNo" style="font-size: 14px;"></label></td>
                                                                                            </tr>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-3 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                                            <div class="card">
                                                                                <div class="card-header">
                                                                                    <h6 class="card-title">Invoice Information</h6>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <table>
                                                                                        <tr>
                                                                                            <td style="width:40%;"><label style="font-size: 14px;">Payment Type</label></td>
                                                                                            <td style="width:60%;"><label class="font-weight-bolder infolbls" id="infoDocPaymentType" strong style="font-size: 14px;"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;">Receiving Type</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" id="infoVoucherStatus" strong style="font-size: 14px;"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>Voucher Type</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocVoucherType"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>Doc/FS #</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocVoucherNumber"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>Invoice #</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoinvoicenumber"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;">Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocDate"></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>MRC #</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocMrcNumber"></label></td>
                                                                                        </tr>
                                                                                        <tr id="infowitholdrectr">
                                                                                            <td><label style="font-size: 14px;" strong>Withold Receipt</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoWitholdReceiptLbl"></label></td>
                                                                                        </tr>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-3 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                                            <div class="card">
                                                                                <div class="card-header">
                                                                                    <h6 class="card-title">Action Information</h6>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <table>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>Purchased By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocPurchaserName" strong></label></td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td><label style="font-size: 14px;" strong>Prepared By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoDocholdby" strong></label></td>
                                                                                        </tr>
                                                                                        <tr> 
                                                                                            <td><label style="font-size: 14px;" strong>Prepared Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infocreateddate" strong></label></td>
                                                                                        </tr>
                                                                                        <tr style="display: none;" id="checkbyth">
                                                                                            <td><label style="font-size: 14px;" strong>Checked By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoCheckedBy" strong></label></td>
                                                                                        </tr>
                                                                                        <tr style="display: none;" id="checkdateth">
                                                                                            <td><label style="font-size: 14px;" strong>Checked Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoCheckeddate" strong></label></td>
                                                                                        </tr>
                                                                                        <tr style="display: none;" id="confirmbyth">
                                                                                            <td><label style="font-size: 14px;" strong>Confirmed By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoConfirmedby" strong></label></td>
                                                                                        </tr>
                                                                                        <tr style="display: none;" id="confirmdateth">
                                                                                            <td><label style="font-size: 14px;" strong>Confirmed Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoConfirmeddate" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="changetopendingth">
                                                                                            <td><label style="font-size: 14px;" strong>Change to Pending By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infochangetopending" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="changetopendingdateth">
                                                                                            <td><label style="font-size: 14px;" strong>Change to Pending Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infochangetopendingdate" strong></label></td>
                                                                                        </tr>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-3 col-md-6 col-12">
                                                                            <div class="card">
                                                                                <div class="card-header">
                                                                                    <h6 class="card-title">Others Information</h6>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <table>
                                                                                        <tr id="infosettledbytr">
                                                                                            <td><label style="font-size: 14px;" strong>Withold Settled By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoWitholdSettleBy" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="infosettleddatetr">
                                                                                            <td><label style="font-size: 14px;" strong>Withold Settled Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoWitholdSettleDate" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="voidbyinfotr">
                                                                                            <td><label style="font-size: 14px;" strong>Void By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infovoidbylbl" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="voiddateinfotr">
                                                                                            <td><label style="font-size: 14px;" strong>Void Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infovoiddatelbl" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="voidreasoninfotr">
                                                                                            <td><label style="font-size: 14px;" strong>Void Reason</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infovoidreasonlbl" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="undovoidbyinfotr">
                                                                                            <td><label style="font-size: 14px;" strong>Undo Void By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoundovoidbylbl" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="voiddateinfotr">
                                                                                            <td><label style="font-size: 14px;" strong>Undo Void Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoundovoiddatelbl" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="editconfirmdocbytr">
                                                                                            <td><label style="font-size: 14px;" strong>Last Edited By</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoeditconfirmeddocby" strong></label></td>
                                                                                        </tr>
                                                                                        <tr id="editconfirmdocdatetr">
                                                                                            <td><label style="font-size: 14px;" strong>Last Edited Date</label></td>
                                                                                            <td><label class="font-weight-bolder infolbls" style="font-size: 14px;" id="infoeditconfirmeddocdate" strong></label></td>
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
                                            </section>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <input type="hidden" placeholder="" class="form-control" name="statusid" id="statusid" readonly="true">
                                        <label style="font-size: 14px;display:none;" id="infoDocType" strong style="font-size: 12px;"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="divider">
                                <div class="divider-text">Detail Information</div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="table-responsive scroll scrdiv">
                                        <div id="infoHoldDiv">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12">
                                                    <table id="docInfoItem" class="display table-bordered table-striped table-hover dt-responsive">
                                                        <thead>
                                                            <th>id</th>
                                                            <th>#</th>
                                                            <th>Item Code</th>
                                                            <th>Item Name</th>
                                                            <th>SKU Number</th>
                                                            <th>UOM</th>
                                                            <th>Quantity</th>
                                                            <th>Unit Cost</th>
                                                            <th>Before Tax</th>
                                                            <th>Tax Amount</th>
                                                            <th>Total Cost</th>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-9 col-lg-12 mt-1"></div>
                                                <div class="col-xl-3 col-lg-12 mt-1">
                                                    <table style="width: 100%" class="rtable">
                                                        <tr class="vatpropholdinfo">
                                                            <td style="text-align: right;width:45%;">
                                                                <label style="font-size: 14px;">Sub Total</label>
                                                            </td>
                                                            <td style="text-align: center;width:55%;">
                                                                <label id="infosubtotalLblh" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infosubtotalih" id="infosubtotalih" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr class="vatpropholdinfo">
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Tax</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infotaxLblh" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infotaxih" id="infotaxih" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Grand Total</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infograndtotalLblh" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infograndtotalih" id="infograndtotalih" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr id="infowitholdingTrh">
                                                            <td style="text-align: right;">
                                                                <label id="settledLabelPrh" class="badge badge-success" strong style="font-size: 10px;font-weight:bold;">Settled</label>
                                                                <label id="notsettledLabelPrh" class="badge badge-warning" strong style="font-size: 10px;font-weight:bold;">Not-Settled</label>
                                                                <label id="infowitholdingTitleh" style="font-size: 14px;">Witholding</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infowitholdinglblh" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infowitholdingih" id="infowitholdingih" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr id="infonetpayTrh">
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Net Pay</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infoNetPayLblh" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infoNetPayih" id="infoNetPayih" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">No. of Items</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infonumberofItemsLblh" strong style="font-size: 14px; font-weight: bold;"></label>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="infoRecDiv">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12">
                                                    <table id="docRecInfoItem" class="display table-bordered table-striped table-hover dt-responsive">
                                                        <thead>
                                                            <th>id</th>
                                                            <th>#</th>
                                                            <th>Item Code</th>
                                                            <th>Item Name</th>
                                                            <th>SKU Number</th>
                                                            <th>UOM</th>
                                                            <th>Quantity</th>
                                                            <th>Unit Cost</th>
                                                            <th>Before Tax</th>
                                                            <th>Tax Amount</th>
                                                            <th>Total Cost</th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-8 col-lg-12 mt-1" id="witholdingtablediv">
                                                    <div id="witholdingSettleTable" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="divider">
                                                            <div class="divider-text">Witholdig</div>
                                                        </div>
                                                        <table id="witholdingTables" class="display table-bordered table-striped table-hover dt-responsive">
                                                            <thead>
                                                                <th style="display:none;">id</th>
                                                                <th style="display:none;">Type</th>
                                                                <th>#</th>
                                                                <th>GRV / Doc. #</th>
                                                                <th>Doc/Fs No.</th>
                                                                <th>Sub Total</th>
                                                                <th>Withold Receipt</th>
                                                                <th style="display:none;">SettleFlag</th>
                                                                <th style="width:20%;"><input style="display:none;" type="checkbox" id="example-select-all"></th>
                                                            </thead>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan=6 style="text-align:right;">
                                                                        <b><label id="witholdAmountTotalTitle" strong style="font-size: 12px;font-weight:bold;">Total</label></b>
                                                                    </td>
                                                                    <td colspan=2>
                                                                        <label id="witholdSubtotalLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan=6 style="text-align:right;">
                                                                        <label id="witholdreceiptlbl" class="badge badge-success" strong style="font-size: 10px;font-weight:bold;"></label>
                                                                        <label id="settledLabel" class="badge badge-success" strong style="font-size: 10px;font-weight:bold;">Settled</label>
                                                                        <label id="notsettledLabel" class="badge badge-warning" strong style="font-size: 10px;font-weight:bold;">Not-Settled</label>
                                                                        <b><label id="witholdAmountLblTitle" strong style="font-size: 12px;font-weight:bold;"></label></b>
                                                                    </td>
                                                                    <td colspan=2>
                                                                        <div class="row">
                                                                            <div class="col-xl-6 col-lg-12">
                                                                                <label id="witholdAmountLbl" strong style="font-size: 12px;font-weight:bold;"></label>
                                                                            </div>
                                                                            <div class="col-xl-6 col-lg-12">
                                                                                @can('Withold-Settle')
                                                                                    <button id="settlemodalbtn" type="button" class="btn btn-icon btn-gradient-info btn-sm SettleWiholdBtn" title="Add / Edit Withold Receipt"><i class="fa fa-plus"></i></button>
                                                                                    <button id="unsettlemodalbtn" type="button" class="btn btn-icon btn-gradient-warning btn-sm UnSettleWiholdBtn" title="Remove Withold Receipt"><i class="fa fa-minus-circle"></i></button>
                                                                                @endcan
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-lg-12 mt-1">
                                                    <table style="width: 100%" class="rtable">
                                                        <tr class="vatpropinfo">
                                                            <td style="text-align: right;width:55%;">
                                                                <label style="font-size: 14px;">Sub Total</label>
                                                            </td>
                                                            <td style="text-align: center;width:45%;">
                                                                <label id="infosubtotalLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infosubtotali" id="infosubtotali" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr class="vatpropinfo">
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Tax</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infotaxLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infotaxi" id="infotaxi" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Grand Total</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infograndtotalLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infograndtotali" id="infograndtotali" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr id="infowitholdingTr">
                                                            <td style="text-align: right;">
                                                                <label id="settledLabelPr" class="badge badge-success" strong style="font-size: 10px;font-weight:bold;">Settled</label>
                                                                <label id="notsettledLabelPr" class="badge badge-warning" strong style="font-size: 10px;font-weight:bold;">Not-Settled</label>
                                                                <label id="infowitholdingTitle" strong style="font-size: 14px;">Witholding</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infowitholdinglbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infowitholdingi" id="infowitholdingi" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr id="infonetpayTr">
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">Net Pay</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infoNetPayLbl" class="formattedNum" strong style="font-size: 14px; font-weight: bold;"></label>
                                                                <input type="hidden" placeholder="" class="form-control" name="infoNetPayi" id="infoNetPayi" readonly="true" value="0" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: right;">
                                                                <label style="font-size: 14px;">No. of Items</label>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <label id="infonumberofItemsLbl" strong style="font-size: 14px; font-weight: bold;"></label>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>

                            <div class="row"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="usernamelbl" id="usernamelbl" readonly="true" value="{{$user}}">
                        <input type="hidden" class="form-control" name="selectedids" id="selectedids" readonly="true">
                        <input type="hidden" class="form-control" name="recordIds" id="recordIds" readonly="true">
                        <input type="hidden" class="form-control" name="statusIds" id="statusIds" readonly="true">
                        @can('Receiving-ChangeToPending')
                            <button id="changetopending" type="button" onclick="getPendingInfoConf()" class="btn btn-info">Change to Pending</button>
                        @endcan
                        @can('Receiving-Check')
                            <button id="checkreceiving" type="button" onclick="getCheckInfoConf()" class="btn btn-info">Check Receiving</button>
                        @endcan
                        @can('Receiving-Confirm')
                            <button id="confirmreceiving" type="button" onclick="getConfirmInfoConf()" class="btn btn-info">Confirm Receiving</button>
                        @endcan
                        <button id="closebuttone" type="button" class="btn btn-danger" onclick="closeInfoModal()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Hold Info -->

    <!--Start Check Receiving modal -->
    <div class="modal fade text-left" id="receivingcheckmodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="checkreceivingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to check receiving?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="checkedid" id="checkedid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="checkedbtn" type="button" class="btn btn-info">Check Receiving</button>
                        <button id="closebuttonf" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Check Receiving modal -->

    <!--Start Pending Receiving modal -->
    <div class="modal fade text-left" id="receivingpendingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="pendingreceivingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to change receiving to confirm?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="pendingid" id="pendingid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="pendingbtn" type="button" class="btn btn-info">Change to Pending</button>
                        <button id="closebuttong" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Pending Receiving modal -->

    <!--Start Confimed Receiving modal -->
    <div class="modal fade text-left" id="receivingconfirmedmodal" data-keyboard="false" data-backdrop="static"
        tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="confirmedreceivingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to confirm receiving?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="confirmid" id="confirmid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="confirmbtn" type="button" class="btn btn-info">Confirm Receiving</button>
                        <button id="closebuttonh" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Confimed Receiving modal -->

    <!--Start Void modal -->
    <div class="modal fade text-left" id="voidreasonmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="voidReason()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="voidreasonform">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label strong style="font-size: 16px;font-weight:bold;">Do you really want to void receiving?</label>
                        </div>
                        <div class="divider">
                            <div class="divider-text">Reason</div>
                        </div>
                        <label strong style="font-size: 16px;"></label>
                        <textarea type="text" placeholder="Write Reason here..." class="form-control Reason" rows="3" name="Reason" id="Reason" onkeyup="voidReason()"></textarea>
                        <span class="text-danger">
                            <strong id="void-error"></strong>
                        </span>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control voidid" name="voidid" id="voidid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control vstatus" name="vstatus" id="vstatus" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="voidbtn" type="button" class="btn btn-info">Void</button>
                        <button id="closebuttoni" type="button" class="btn btn-danger" data-dismiss="modal" onclick="voidReason()">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Void modal -->

    <!--Start undo void modal -->
    <div class="modal fade text-left" id="undovoidmodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="undovoidform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to undo void receiving?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="undovoidid" id="undovoidid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="ustatus" id="ustatus" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="oldstatus" id="oldstatus" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="undovoidbtn" type="button" class="btn btn-info">Undo Void</button>
                        <button id="closebuttonj" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End undo void modal -->

    <!--Start Hide Receiving modal -->
    <div class="modal fade text-left" id="hidereceivingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="hidereceivingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to hide receiving?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="hiderecid" id="hiderecid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="hiderecbtn" type="button" class="btn btn-info">Hide Receiving</button>
                        <button id="closebuttonl" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Hide Receiving modal -->

    <!--Start Show Receiving modal -->
    <div class="modal fade text-left" id="showreceivingmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="showreceivingform">
                    @csrf
                    <div class="modal-body" style="background-color:#f6c23e">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to show receiving?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="showrecid" id="showrecid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="showrecbtn" type="button" class="btn btn-info">Show Receiving</button>
                        <button id="closebuttono" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Show Receiving modal -->

    <!--Start Info Modal -->
    <div class="modal fade text-left" id="witholdSettleModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="witholdSettleInfoTitle">Info</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="witholdSettleForm">
                    @csrf
                    <div class="modal-body">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="table-responsive">
                                        <input type="hidden" placeholder="" class="form-control" name="statusid"
                                            id="statusid" readonly="true">
                                        <label style="font-size: 14px;display:none;" id="infoDocType" strong
                                            style="font-size: 12px;"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="witholdSettleTable" class="col-xl-12 col-lg-12">
                                    <table id="witholdTables"
                                        class="table table-bordered table-striped table-hover dt-responsive table mb-0">
                                        <thead>
                                            <th style="display:none;">id</th>
                                            <th style="display:none;">Type</th>
                                            <th>GRV / Document Number</th>
                                            <th>Doc/Fs No.</th>
                                            <th>Sub Total</th>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <td colspan=4 style="text-align:right;"><b><label
                                                            id="witholdAmountTotalTitleSett" strong
                                                            style="font-size: 16px;font-weight:bold;">Total</label></b></td>
                                                <td><label id="witholdSubtotalLblSett" strong
                                                        style="font-size: 16px;font-weight:bold;"></label></td>
                                            </tr>
                                            <tr>
                                                <td colspan=4 style="text-align:right;">
                                                    <label id="witholdreceiptlblsett" class="badge badge-success badge-sm"
                                                        strong style="font-size: 12px;font-weight:bold;"></label>
                                                    <label id="settledLabelSett" class="badge badge-success badge-sm"
                                                        strong style="font-size: 12px;font-weight:bold;">Settled</label>
                                                    <label id="notsettledLabelSett" class="badge badge-warning badge-sm"
                                                        strong style="font-size: 12px;font-weight:bold;">Not-Settled</label>
                                                    <b><label id="witholdAmountLblTitleSett" strong
                                                            style="font-size: 16px;font-weight:bold;"></label></b>
                                                </td>
                                                <td><label id="witholdAmountLblSett" strong
                                                        style="font-size: 16px;font-weight:bold;"></label></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="divider">
                                <div class="divider-text">-</div>
                            </div>
                            <div class="form-group row">
                                <div class="col-xl-3 col-lg-12"></div>
                                <label class="col-sm-2 col-form-label">Receipt No.</label>
                                <div class="col-sm-3">
                                    <input type="number" placeholder="Receipt Number" class="form-control"
                                        name="ReceiptNumber" id="ReceiptNumber" onkeyup="ReceiptNumberVal();"
                                        onkeypress="return ValidateOnlyNum(event);" />
                                    <span class="text-danger">
                                        <strong id="receipt-error"></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="recSettIds" id="recSettIds"
                            readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="selectedIdsWithold"
                            id="selectedIdsWithold" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="witholdPercentisett"
                            id="witholdPercentisett" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="infowitholdingTitlesett"
                            id="infowitholdingTitlesett" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="witholdMinAmountisett"
                            id="witholdMinAmountisett" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="WitholdCustomerId"
                            id="WitholdCustomerId" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="witholdTransactionDate"
                            id="witholdTransactionDate" readonly="true" />
                        @can('Withold-Settle')
                            <button id="settlewitholdbtn" type="button" class="btn btn-info">Settle</button>
                        @endcan
                        <button id="closebuttonp" type="button" class="btn btn-danger" onclick="ReceiptNumberVal();"
                            data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Hold Info -->

    <!--Start Show Separate Settlement modal -->
    <div class="modal fade text-left" id="separateSettleModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" style="font-size: 10px;" id="witholdSettlementHeader"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="ReceiptNumberVals();">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="sepwitholdSettleForm">
                    @csrf
                    <div class="modal-body">
                        <label id="witholdsettleLbl" strong style="font-size: 16px;"></label>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label" strong style="font-size: 16px;">Receipt No.</label>
                            <div class="col-sm-9">
                                <input type="number" placeholder="Receipt Number" class="form-control"
                                    name="ReceiptNumbers" id="ReceiptNumbers" onkeyup="ReceiptNumberVals();"
                                    onkeypress="return ValidateOnlyNum(event);" />
                                <span class="text-danger">
                                    <strong id="receipts-error"></strong>
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="separatesettid"
                                id="separatesettid" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="separateSettleBtn" type="button" class="btn btn-info">Settle</button>
                        <button id="closebuttono" type="button" class="btn btn-danger" data-dismiss="modal"
                            onclick="ReceiptNumberVals();">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Show Separate Settlement modal -->

    <!--Start Show Receiving modal -->
    <div class="modal fade text-left" id="showUnsettledModal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="showunsettledform">
                    @csrf
                    <div class="modal-body">
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to remove withold receipt?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="unsettledid" id="unsettledid"
                                readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="singleUnSettledId"
                            id="singleUnSettledId" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="UnWitholdCustomerId"
                            id="UnWitholdCustomerId" readonly="true" />
                        <input type="hidden" placeholder="" class="form-control" name="UnwitholdTransactionDate"
                            id="UnwitholdTransactionDate" readonly="true" />
                        <button id="removeReceiptBtn" type="button" class="btn btn-info">Remove</button>
                        <button id="closebuttonp" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Show Receiving modal -->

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
                                <label strong style="font-size: 14px;">Brand</label>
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
                                <label strong style="font-size: 14px;">Model</label>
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
                                <label strong style="font-size: 14px;">Manufacture Date</label>
                                <input type="text" id="ManufactureDate" name="ManufactureDate" class="form-control" placeholder="YYYY-MM-DD" onchange="mfgDateVal();" readonly="true"/>
                                <span class="text-danger">
                                    <strong id="manfdate-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="expiredatediv" style="display:none;">
                                <label strong style="font-size: 14px;">Expired Date</label>
                                <input type="text" id="ExpireDate" name="ExpireDate" class="form-control" placeholder="YYYY-MM-DD" onchange="expireDateVal();" readonly="true"/>
                                <span class="text-danger">
                                    <strong id="expiredate-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="batchnumberdiv" style="display:none;">
                                <label strong style="font-size: 14px;">Batch Number</label>
                                <div class="invoice-customer">
                                    <input type="text" placeholder="Enter batch number" class="form-control" name="BatchNumber" id="BatchNumber" onkeyup="batchNumberVal();"/>       
                                    <span class="text-danger">
                                        <strong id="batchnum-error"></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="serialnumdiv" style="display:none;">
                                <label strong style="font-size: 14px;">Serial Number</label>
                                <div class="invoice-customer">
                                    <input type="text" placeholder="Enter serial number" class="form-control" name="SerialNumber" id="SerialNumber" onkeyup="serialNumberVal();"/>       
                                    <span class="text-danger">
                                        <strong id="serialnum-error"></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-6 col-sm-12 mb-0" id="quantitydiv" style="display:none;">
                                <label strong style="font-size: 14px;">Quantity</label>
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
                                <label strong style="font-size: 16px;"></label>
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
                                            <td><label strong style="font-size: 12px;">Total Qty </label></td>
                                            <td><label id="totalQuantityLbl" strong style="font-size: 12px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 12px;">Inserted </label></td>
                                            <td><label id="insertedQuantityLbl" strong style="font-size: 12px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 12px;">Remaining </label></td>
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
                    <label strong style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                    <div class="form-group">
                        <input type="hidden" placeholder="id" class="form-control" name="sid" id="sid" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="totalBegQuantity" id="totalBegQuantity" readonly="true">
                        <input type="hidden" placeholder="" class="form-control" name="dynamicdelval" id="dynamicdelval" readonly="true">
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
                        <label strong style="font-size: 16px;font-weight:bold;">Do you really want to delete?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="id" class="form-control" name="stid" id="stid" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="totalBegQuantityst" id="totalBegQuantityst" readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="dynamicdelvalst" id="dynamicdelvalst" readonly="true">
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
                                            <label strong style="font-size: 14px;">Supplier ID</label>
                                            <input type="text" placeholder="Supplier Id" class="form-control" name="CustomerId" id="Code" onkeyup="cusCodeCV();"  autofocus/>
                                            <input type="hidden" class="form-control" readonly="true" name="codetypeinput"
                                                id="codetypeinput" />
                                            <span class="text-danger">
                                                <strong id="id-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Category</label>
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
                                            <label strong style="font-size: 14px;">Supplier Name</label>
                                            <input type="hidden" placeholder="customerid" class="form-control" name="id" id="id" onkeyup="cusNameCV();" />
                                            <input type="text" placeholder="Supplier Name" class="form-control" name="name" id="name" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusNameCV();" />
                                            <span class="text-danger">
                                                <strong id="name-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="tinDiv">
                                            <label strong style="font-size: 14px;">TIN</label>
                                            <input type="number" placeholder="TIN Number" class="form-control tinrestriction" name="TinNumber" id="TinNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="countTinChar(this)" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="tin-error"></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="mrcDiv">
                                            <label strong style="font-size: 14px;">MRC</label>
                                            <input type="text" placeholder="MRC Number" class="form-control" name="MrcNumber" id="MRCNumber" onkeypress="return ValidateMrc(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="countMrcChar(this)" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="mrc-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="vatRegDiv">
                                            <label strong style="font-size: 14px;">VAT Registration No.</label>
                                            <input type="number" placeholder="VAT Registration Number" class="form-control" name="VatNumber" id="VatNumber" onkeypress="return ValidateOnlyNum(event);" @can('Edit-Transactions') ondblclick="adjustprop(this);" @endcan onkeyup="cusVATCV();" ondrop="return false;" onpaste="return false;" />
                                            <span class="text-danger">
                                                <strong id="VatNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="vatDiv" style="display: none;">
                                            <label strong style="font-size: 14px;">VAT Deduct</label>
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
                                            <label strong style="font-size: 14px;">Witholding Deduct</label>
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
                                                <label strong style="font-size: 14px;">Default Price</label>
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
                                            <label strong style="font-size: 14px;">Minimum Period(day) & Purchase Limit</label>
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
                                            <label strong style="font-size: 14px;">Credit Sales</label>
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
                                            <label strong style="font-size: 14px;">Credit Sales Min Amount</label>
                                            <div>
                                                <input type="number" placeholder="" class="form-control crdprop" name="CreditSalesLimitStart" id="CreditSalesLimitStart" onkeyup="creditlimitstart()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credminval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditlimitstart-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;" ondblclick="unlimiteddblcl()">
                                            <label strong style="font-size: 14px;">Credit Sales Max Amount</label>
                                            <div>
                                                <input type="number" placeholder="" class="form-control crdprop" name="CreditSalesLimitEnd" id="CreditSalesLimitEnd" onkeyup="creditlimitend()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credmaxval()"/>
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
                                            <label strong style="font-size: 14px;">Credit Sales Payment Term</label>
                                            <div>
                                                <input type="number" placeholder="" class="form-control crdprop" name="CreditSalesLimitDay" id="CreditSalesLimitDay" onkeyup="creditslimitval()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credlimitdayval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditslimit-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;">
                                            <label strong style="font-size: 14px;">Credit Sales Additional %</label>
                                            <div>
                                                <input type="number" placeholder="" class="form-control crdprop" name="CreditSalesAdditionPercentage" id="CreditSalesAdditionPercentage" onkeyup="creditsalesaddval()" onkeypress="return ValidateOnlyNum(event);" ondblclick="credsalesperval()"/>
                                                <span class="text-danger">
                                                    <strong id="creditsalesadd-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2 creditprop" style="display: none;" ondblclick="settdblval()">
                                            <label strong style="font-size:14px;" for="settleallouts">Settle All Previous Outstanding for New Credit Sales</label>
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
                                            <label strong style="font-size: 14px;">Phone Number</label>
                                            <input type="text" placeholder="Phone or Mobile Number" class="form-control"
                                                name="PhoneNumber" id="PhoneNumber" onkeypress="return ValidatePhone(event);"
                                                onkeyup="cusPhoneCV()" />
                                            <span class="text-danger">
                                                <strong id="PhoneNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Office Phone Number</label>
                                            <input type="text" placeholder="Office Phone Number" class="form-control"
                                                name="OfficePhoneNumber" id="OfficePhone"
                                                onkeypress="return ValidatePhone(event);" onkeyup="cusOffPhoneCV()" />
                                            <span class="text-danger">
                                                <strong id="OfficePhoneNumber-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Email</label>
                                            <input type="text" placeholder="Email Address" class="form-control"
                                                name="EmailAddress" id="EmailAddress" onkeyup="ValidateEmail(this);" />
                                            <span class="text-danger">
                                                <strong id="email-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Address</label>
                                            <input type="text" placeholder="Address" class="form-control" name="Address"
                                                id="Address" onkeyup="cusAddressv()" />
                                            <span class="text-danger">
                                                <strong id="Address-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Website</label>
                                            <input type="text" placeholder="Website" class="form-control" name="Website"
                                                id="Website" onkeyup="ValidateWebsite(this);" />
                                            <span class="text-danger">
                                                <strong id="Website-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Country</label>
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
                                            <label strong style="font-size: 14px;">Memo</label>
                                            <textarea type="text" placeholder="Write Memo here..." class="form-control"
                                                rows="2" name="Memo" id="Memo" onkeyup="cusMemoV()"></textarea>
                                            <span class="text-danger">
                                                <strong id="Memo-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-1 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Status</label>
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
                                            <label strong style="font-size: 14px;">Reason</label>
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
                        <input type="hidden" placeholder="" class="form-control" name="creditminlimithidden" id="creditminlimithidden" readonly="true" value="{{ $setting->CreditSalesLimitStart }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="creditmaxlimithidden" id="creditmaxlimithidden" readonly="true" value="{{ $setting->CreditSalesLimitEnd }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="creditlimitdayhidden" id="creditlimitdayhidden" readonly="true" value="{{ $setting->CreditSalesLimitDay }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="creditsalesadditionhidden" id="creditsalesadditionhidden" readonly="true" value="{{ $setting->CreditSalesAdditionPercentage }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="unlimitflag" id="unlimitflag" readonly="true" value="{{ $setting->CreditSalesLimitFlag }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="settleoutstanding" id="settleoutstanding" readonly="true" value="{{ $setting->SettleAllOutstanding }}"/>
                        <input type="hidden" placeholder="" class="form-control" name="dprice" id="dprice" value="Retailer" />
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
@endsection

@section('scripts')
    <script type="text/javascript">
        var errorcolor="#ffcccc";
        var voideditor;

        $(function () {
            cardSection = $('#page-block');
        });

        function formatText (icon) {
            return $('<span><i class="fas ' + $(icon.element).data('icon') + '"></i> ' + icon.text + '</span>');
        };

        $('#supplier').select2({
            templateSelection: formatText,
            templateResult: formatText,
        });

        //Start page load
        $(document).ready(function() {
            $('#fiscalyear').select2();
            
            $("#ManufactureDate").datepicker({ dateFormat:"yy-mm-dd",changeYear:true,changeMonth:true,yearRange: "1990:2099"}).datepicker();
            $("#ExpireDate").datepicker({ dateFormat:"yy-mm-dd",changeYear:true,changeMonth:true,yearRange: "1990:2099"}).datepicker();
            $('#infoCardDiv').hide();
            $('#invoicenumberdiv').hide();
            $('#mrcDiv').hide();
            $('#itemInfoCardDiv').hide();
            $('#pricingTable').hide();
            $('#changetopending').hide();
            $('#checkreceiving').hide();
            $('#confirmreceiving').hide();
            $('#iteminfocard').hide();
            $("#beforetax").attr("disabled", true);
            $("#taxamount").attr("disabled", true);
            $("#total").attr("disabled", true);
            $("#beforetax").css("font-weight","Bold");
            $("#taxamount").css("font-weight","Bold");
            $("#total").css("font-weight", "Bold");
            $("#beforetaxhold").css("font-weight", "Bold");
            $("#taxamounthold").css("font-weight", "Bold");
            $("#totalcosthold").css("font-weight", "Bold");
            $('#recId').val("");
            $('#recevingedit').val("");
            var today = new Date();
            var dd = today.getDate();
            var mm = ((today.getMonth().length + 1) === 1) ? (today.getMonth() + 1) : +(today.getMonth() + 1);
            var yyyy = today.getFullYear();
            var formatedCurrentDate = yyyy + "-" + mm + "-" + dd;
            //$('#date').val(formatedCurrentDate);
            // $("#date").datepicker({
            //     dateFormat: "yy-mm-dd"
            // }).datepicker("setDate", new Date());
            $("#dynamicTable").show();
            $("#adds").show();
            $("#holdEditTable").hide();
            $("#receivingEditTable").hide();
            $("#holdEditDiv").hide();
            $("#receivingEditDiv").hide();
            $("#addhold").hide();
            $("#addreceiving").hide();
            $("#saveHoldbutton").hide();
            $("#savebutton").show();
            $("#holdbutton").show();
            $('#tid').val("");
            $('#receivingId').val("");
            $('#recevingedit').val("");
            $('#editVal').val("0");
            $("#voucherType option[value=Declarasion]").hide();
            $("#voucherType option[value=Fiscal-Receipt]").show();
            $("#voucherType option[value=Manual-Receipt]").show();
            $(".selectpicker").selectpicker({
                noneSelectedText: ''
            });
            $("#printgrvdiv").show();
            var table =$('#laravel-datatable-crud').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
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
                "<'row'<'col-sm-12 col-md-4'i><'col-sm-12 col-md-5'><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/receivingtable',
                    type: 'DELETE',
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
                        data: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'DocumentNumber'
                    },
                    {
                        data: 'CustomerCategory'
                    },
                    {
                        data: 'CustomerName'
                    },
                    {
                        data: 'TIN'
                    },
                    {
                        data: 'PaymentType'
                    },
                    {
                        data: 'StoreName'
                    },
                    {
                        data: 'VoucherType'
                    },
                    {
                        data: 'CustomerMRC'
                    },
                    {
                        data: 'VoucherNumber'
                    },
                    {
                        data: 'InvoiceNumber'
                    },
                    {
                        data: 'TransactionDate'
                    },
                    {
                        data: 'Status'
                    },
                    {
                        data: 'action'
                    }
                ],
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    if (aData.Status == "Pending") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#f6c23e",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #f6c23e"
                        });
                    } else if (aData.Status == "Checked") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#4e73df",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #4e73df"
                        });
                    } else if (aData.Status == "Confirmed") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#1cc88a",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #1cc88a"
                        });
                    } else if (aData.Status == "Void"||aData.Status == "Void(Pending)"||aData.Status == "Void(Checked)"||aData.Status == "Void(Confirmed)") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#e74a3b",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #e74a3b"
                        });
                    }
                }
            });
           
            var htable=$('#laravel-datatable-crud-hold').DataTable({
                processing: true,
                serverSide: true,
                searchHighlight: true,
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
                    url: '/holdtable',
                    type: 'DELETE',
                },

                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'DocumentNumber',
                        name: 'DocumentNumber'
                    },
                    {
                        data: 'CustomerCategory',
                        name: 'CustomerCategory'
                    },
                    {
                        data: 'CustomerName',
                        name: 'CustomerName'
                    },
                    {
                        data: 'TIN',
                        name: 'TIN'
                    },
                    {
                        data: 'PaymentType',
                        name: 'PaymentType'
                    },
                    {
                        data: 'StoreName',
                        name: 'StoreName'
                    },
                    {
                        data: 'VoucherType',
                        name: 'VoucherType'
                    },
                    {
                        data: 'CustomerMRC',
                        name: 'CustomerMRC'
                    },
                    {
                        data: 'VoucherNumber',
                        name: 'VoucherNumber'
                    },
                    {
                        data: 'InvoiceNumber',
                        name: 'InvoiceNumber'
                    },                   
                    {
                        data: 'TransactionDate',
                        name: 'TransactionDate'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
        });
        //End page load

        $('#laravel-datatable-crud tbody').on('click', 'tr', function () {
            if($(this).hasClass('selected') ) {
                $(this).removeClass('selected');
            }
            else {
                $('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });

        $('#laravel-datatable-crud-hold tbody').on('click', 'tr', function () {
            if($(this).hasClass('selected') ) {
                $(this).removeClass('selected');
            }
            else {
                $('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });

        //Reset forms or modals starts
        function closeModalWithClearValidation() {
            $("#RegisterRec")[0].reset();
            $('#infoCardDiv').hide();
            $('#itemInfoCardDiv').hide();
            $('#mrcDiv').hide();
            $('#supplier').val(null).trigger('change');
            $('#store').val(null).trigger('change');
            $('#supplier-error').html("");
            $('#paymentType-error').html("");
            $('#voucherType-error').html("");
            $('#voucherNumber-error').html("");
            $('#mrcNumber-error').html("");
            $('#date-error').html("");
            $('#store-error').html("");
            $('#purchaser-error').html("");
            var today = new Date();
            var dd = today.getDate();
            var mm = ((today.getMonth().length + 1) === 1) ? (today.getMonth() + 1) : +(today.getMonth() + 1);
            var yyyy = today.getFullYear();
            var formatedCurrentDate = yyyy + "-" + mm + "-" + dd;
            $('#subtotalLbl').html("0");
            $('#taxLbl').html("0");
            $('#grandtotalLbl').html("0");
            $('#witholdingAmntLbl').html("0");
            $('#netpayLbl').html("0");
            $('#numberofItemsLbl').html("0");
            $('#subtotali').val("0");
            $('#taxi').val("0");
            $('#grandtotali').val("0");
            $("#dynamicTable > tbody").empty();
            $('#pricingTable').hide();
            $("#dynamicTable").show();
            $("#adds").show();
            $("#holdEditTable").hide();
            $("#addhold").hide();
            $("#receivingEditTable").hide();
            $("#holdEditDiv").hide();
            $("#receivingEditDiv").hide();
            $("#addreceiving").hide();
            $('#tid').val("");
            $('#receivingId').val("");
            $("#saveHoldbutton").hide();
            $("#savebutton").show();
            $("#holdbutton").show();
            $("#printgrvdiv").show();
            $('#Purchaser').val(null).trigger('change');
            $('#MrcNumber').val(null).trigger('change');
            $("#checkboxVali").val("1");
            $("#operationtypes").val("1");
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $("#invoicenumberdiv").hide();
            $("#InvoiceNumber").val("");
            $("#invoiceNumber-error").html("");
            $("#voucherstatus-error").html("");
            $("#Memo").val("");
            $('#docinfolbl').html("FS Number");
            $("#voucherType option[value=Declarasion]").hide();
            $("#voucherType option[value=Fiscal-Receipt]").show();
            $("#voucherType option[value=Manual-Receipt]").show();
            //$("#dynamicTable").append('<tr><th style="width:3%;">#</th><th style="width:25%">Item Name</th><th style="width:10%">UOM</th><th style="width:11%">Quantity</th><th style="width:12%">Unit Cost</th><th style="width:12%">Before Tax</th><th style="width:12%">Tax Amount</th><th style="width:12%">Total Cost</th><th style="width:3%"></th>');
        }
        //Reset forms or modals ends

        //Start get customer info
        $(document).ready(function() {
            $('#supplier').on('change', function() {
                var sid = $('#supplier').val();
                var voucherTypeVar = $('#voucherType').val();
                if(sid=="supp01"){
                    addsupplier();
                }
                else{
                    $.get("/showSupplierInfo" + '/' + sid, function(data) {
                        var len = data.length;
                        for (var i = 0; i <= len; i++) {
                            var supNameVar = (data[i].Name);
                            var supCategoryVar = (data[i].CustomerCategory);
                            var supTinNumberVar = (data[i].TinNumber);
                            var supVatNumberVar = (data[i].VatNumber);
                            $('#nameInfoLbl').text(supNameVar);
                            $('#categoryInfoLbl').text(supCategoryVar);
                            $('#tinInfoLbl').text(supTinNumberVar);
                            $('#vatInfoLbl').text(supVatNumberVar);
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
                            } else if (supCategoryVar === "Foreigner-Supplier") {
                                $('#invoicenumberdiv').hide();
                                $('#MrcNumber').val(null).trigger('change');
                                $("#voucherType option[value=Fiscal-Receipt]").hide();
                                $("#voucherType option[value=Manual-Receipt]").hide();
                                $("#voucherType").val("Declarasion");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                                $("#netpayin").val("0");
                                $("#witholdingAmntin").val("0");
                            } else {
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
                        }
                    });

                    $('#MrcNumber').find('option').not(':first').remove();
                    var registerForm = $("#RegisterRec");
                    var formData = registerForm.serialize();
                    $.ajax({
                        url: 'showMRCInfo/' + sid,
                        type: 'DELETE',
                        data: formData,
                        success: function(data) {
                            if (data.mrc) {
                                var len = data['mrc'].length;
                                for (var i = 0; i <= len; i++) {
                                    var name = data['mrc'][i].MRCNumber;
                                    var option = "<option value='" + name + "'>" + name +"</option>";
                                    $("#MrcNumber").append(option);
                                }
                                $('#MrcNumber').select2
                                ({
                                    placeholder: "Select MRC here",
                                });
                            }
                        },
                    });
                    
                }
            });
        });
        //End get customer info

        //Start get item info
        $(document).ready(function() {
            $('#itemNameSl').on('change', function() {
                var sid = $('#itemNameSl').val();
                $.get("/showItemInfo" + '/' + sid, function(data) {
                    var len = data.length;
                    for (var i = 0; i <= len; i++) {
                        var itemCodeVar = (data[i].Code);
                        var itemTypeVar = (data[i].Type);
                        var itemNameVar = (data[i].Name);
                        var itemUOMVar = (data[i].UOM);
                        var itemCategoryVar = (data[i].Category);
                        var itemRpVar = (data[i].RetailerPrice);
                        var itemWsVar = (data[i].WholesellerPrice);
                        var itemPnVar = (data[i].PartNumber);
                        var itemSnVar = (data[i].SKUNumber);
                        var itemTaxVar = (data[i].TaxTypeId);
                        $('#itemcodeInfoLbl').text(itemCodeVar);
                        $('#itemInfoLbl').text(itemTypeVar);
                        $('#itemInfoLbl').text(itemNameVar);
                        $('#uomInfoLbl').text(itemUOMVar);
                        $('#itemCategoryInfoLbl').text(itemCategoryVar);
                        $('#rpInfoLbl').text(itemRpVar);
                        $('#wsInfoLbl').text(itemWsVar);
                        $('#partNumInfoLbl').text(itemPnVar);
                        $('#skuInfoLbl').text(itemSnVar);
                        $('#taxInfoLbl').text(itemTaxVar);
                        $('#itemInfoCardDiv').show();
                    }
                })
            });
        });
        //End get item info

        //Start Show Item Info
        function showItemInfos(sid){
            //var sid = $(this).data('id');
            $.get("/showItemInfo" + '/' + sid, function(data) {
                var len = data.length;
                for (var i = 0; i <= len; i++) {
                    var itemCodeVar = (data[i].Code);
                    var itemTypeVar = (data[i].Type);
                    var itemNameVar = (data[i].Name);
                    var itemUOMVar = (data[i].UOM);
                    var itemCategoryVar = (data[i].Category);
                    var itemRpVar = (data[i].RetailerPrice);
                    var itemWsVar = (data[i].WholesellerPrice);
                    var itemPnVar = (data[i].PartNumber);
                    var itemSnVar = (data[i].SKUNumber);
                    var itemTaxVar = (data[i].TaxTypeId);
                    $('#itemcodeInfoLbl').text(itemCodeVar);
                    $('#itemInfoLbl').text(itemTypeVar);
                    $('#itemInfoLbl').text(itemNameVar);
                    $('#uomInfoLbl').text(itemUOMVar);
                    $('#itemCategoryInfoLbl').text(itemCategoryVar);
                    $('#rpInfoLbl').text(itemRpVar);
                    $('#wsInfoLbl').text(itemWsVar);
                    $('#partNumInfoLbl').text(itemPnVar);
                    $('#skuInfoLbl').text(itemSnVar);
                    $('#taxInfoLbl').text(itemTaxVar);
                    $('#itemInfoCardDiv').show();
                }
            });
        }
        //End Show Item Info
        
        function itemNameHoldVal() {
            var sid = $("#addHoldItem").val();
            $("#uoms").empty();
            var registerForm = $("#RegisterRec");
            var formData = registerForm.serialize();
            $.ajax({
                url: 'getUOMS/' + sid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    if (data.sid) {
                        var retailer = data['retailer'];
                        var wholeseller = data['wholeseller'];
                        var taxper = data['taxpr'];
                        var itemtype = data['itemtype'];
                        var lastcost = data['lastCost'];
                        $("#taxpercenti").val(taxper);
                        $("#retailerpricei").val(retailer);
                        $("#wholeselleri").val(wholeseller);
                        var defname = data['defuom'];
                        var defid = data['defuomid'];
                        var option = "<option selected value='" + defid + "'>" + defname + "</option>";
                        $("#uoms").append(option);
                        $("#defaultuomi").val(defid);
                        $("#newuomi").val(defid);
                        $("#convertedamnti").val("1");
                        $("#itemtypei").val(itemtype);
                        $("#unitcosthold").val(lastcost);
                        CalculateAddHoldTotal(this);
                        var len = data['sid'].length;
                        for (var i = 0; i <= len; i++) {
                            var name = data['sid'][i].ToUnitName;
                            var id = data['sid'][i].ToUomID;
                            var option = "<option value='" + id + "'>" + name + "</option>";
                            $("#uoms").append(option);
                        }
                        $("#uoms").select2();

                    }
                },
            });

            $('#addholdItem-error').html("");
        }
        //Start Show Item Info
        function itemVal(ele) {
            var sid = $(ele).closest('tr').find('.itemName').val();
            var idval = $(ele).closest('tr').find('.vals').val();
            var arr = [];
            var found = 0;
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
                $.get("/showItemInfo" + '/' + sid, function(data) {
                var len = data.length;
                for (var i = 0; i <= len; i++) {
                    var itemCodeVar = (data[i].Code);
                    var itemTypeVar = (data[i].Type);
                    var itemNameVar = (data[i].Name);
                    var itemUOMVar = (data[i].UOM);
                    var itemCategoryVar = (data[i].Category);
                    var itemRpVar = (data[i].RetailerPrice);
                    var itemWsVar = (data[i].WholesellerPrice);
                    var itemPnVar = (data[i].PartNumber);
                    var itemSnVar = (data[i].SKUNumber);
                    var itemTaxVar = (data[i].TaxTypeId);
                    var reqsn = (data[i].RequireSerialNumber);
                    var reqed = (data[i].RequireExpireDate);                    
                    $('#itemcodeInfoLbl').text(itemCodeVar);
                    $('#itemInfoLbl').text(itemTypeVar);
                    $('#itemInfoLbl').text(itemNameVar);
                    $('#uomInfoLbl').text(itemUOMVar);
                    $('#itemCategoryInfoLbl').text(itemCategoryVar);
                    $('#rpInfoLbl').text(itemRpVar);
                    $('#wsInfoLbl').text(itemWsVar);
                    $('#partNumInfoLbl').text(itemPnVar);
                    $('#skuInfoLbl').text(itemSnVar);
                    $('#taxInfoLbl').text(itemTaxVar);
                    $('#itemInfoCardDiv').show();
                    $(ele).closest('tr').find('.addsernum').attr('title','Add serial number or expire date for '+itemCodeVar+' ,   '+itemNameVar+' ,   '+itemSnVar+' item!');
                    $(ele).closest('tr').find('.ItemType').val(itemTypeVar);
                    $(ele).closest('tr').find('.RetailerPrice').val(itemRpVar);
                    $(ele).closest('tr').find('.Wholeseller').val(itemWsVar);
                    $(ele).closest('tr').find('.tax').val(itemTaxVar);
                    $(ele).closest('tr').find('.RequireSerialNumber').val(reqsn);
                    $(ele).closest('tr').find('.RequireExpireDate').val(reqed);
                    $(ele).closest('tr').find('.uom').empty();
                    $(ele).closest('tr').find('.quantity').val("");
                    $(ele).closest('tr').find('.beforetax').val("");
                    $(ele).closest('tr').find('.taxamount').val("");
                    $(ele).closest('tr').find('.total').val("");
                    if(reqsn!="Not-Require"||reqed!="Not-Require"){
                        $(ele).closest('tr').find('.addsernum').show();
                    }
                    CalculateGrandTotal();
                }
            });
            var registerForm = $("#RegisterRec");
            var formData = registerForm.serialize();
            $.ajax({
                url: 'getUOMS/' + sid,
                type: 'DELETE',
                data: formData,
                success: function(data) {
                    if (data.sid) {
                        var defname = data['defuom'];
                        var defid = data['defuomid'];
                        var lastcost = data['lastCost'];
                        var taxper = data['taxpr'];
                        if(parseFloat(lastcost)>0){
                            $('#unitcost'+idval).css("background","white");
                            $(ele).closest('tr').find('.unitcost').css("background","white");
                        }
                        $("#taxpercenti").val(taxper);
                        $(ele).closest('tr').find('.unitcost').val(lastcost);
                        var option = "<option selected value='" + defid + "'>" + defname + "</option>";
                        $(ele).closest('tr').find('.uom').append(option);
                        $(ele).closest('tr').find('.DefaultUOMId').val(defid);
                        $(ele).closest('tr').find('.NewUOMId').val(defid);
                        $(ele).closest('tr').find('.ConversionAmount').val("1");
                        var len = data['sid'].length;
                        for (var i = 0; i <= len; i++) {
                            var name = data['sid'][i].ToUnitName;
                            var id = data['sid'][i].ToUomID;
                            var option = "<option value='" + id + "'>" + name + "</option>";
                            $(ele).closest('tr').find('.uom').append(option);
                        }
                        $(ele).closest('tr').find('.uom').select2();
                    }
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
        $(document).ready(function() {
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
        });
        //End Voucher type info

        //Start Store events
        $(document).ready(function() {
            $('#store').on('change', function() {
                var sroreidvar = $('#store').val();
                $('.storeid').val(sroreidvar);
            });
        });
        //End Store events

        var j = 0;
        var i = 0;
        var m = 0;
        $("#adds").click(function() {
            var voucherst=$('#VoucherStatus').val()||0;
            var lastrowcount=$('#dynamicTable tr:last').find('td').eq(23).find('input').val();
            var itemids=$('#itemNameSl'+lastrowcount).val();
            if(itemids!==undefined && itemids===null){
                $('#select2-itemNameSl'+lastrowcount+'-container').parent().css('background-color',errorcolor);
                toastrMessage('error',"Please select item from highlighted field","Error");
            }
            else{
                ++i;
                ++m;
                j += 1;
                $("#dynamicTable > tbody").append('<tr><td style="font-weight:bold;text-align:center;width:3%">' +j+'</td>'+
                    '<td style="width:25%"><select id="itemNameSl'+m+'" class="select2 form-control itemName" onchange="itemVal(this)" name="row['+m+'][ItemId]"></select></td>'+
                    '<td style="width:10%"><select id = "uom'+m+'" class ="select2 form-control uom" onchange = "uomVal(this)" name = "row['+m+'][uom]"></select></td>'+
                    '<td style="width:11%"><input type="number" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" class="quantity form-control numeral-mask" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;"/></td>'+
                    '<td style="width:12%"><input type="number" name="row['+m+'][UnitCost]" placeholder="Unit Cost" id="unitcost'+m+'" class="unitcost form-control numeral-mask" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>'+
                    '<td style="width:12%"><input type="number" name="row['+m+'][BeforeTaxCost]" id="beforetax'+m+'" class="beforetax form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" class="taxamount form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TotalCost]" id="total'+m+'" class="total form-control numeral-mask" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][Common]" id="common'+m+'" class="common form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'" class="TransactionType form-control" readonly="true" value="Receiving" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][StoreId]" id="storeid'+m+'" class="storeid form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" class="DefaultUOMId form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" class="NewUOMId form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount'+m+'" class="ConversionAmount form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" class="ConvertedQuantity form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][RetailerPrice]" id="RetailerPrice'+m+'" class="RetailerPrice form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][Wholeseller]" id="Wholeseller'+m+'" class="Wholeseller form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][tax]" id="tax'+m+'" class="tax form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="width:3%;text-align:center;"><button type="button" class="btn btn-light btn-sm addsernum" style="display:none;color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF" onclick="addser(this)"><i class="fa fa-plus fa-lg" aria-hidden="true"></i></button><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" class="RequireSerialNumber form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" class="RequireExpireDate form-control" readonly="true" style="font-weight:bold;"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][insertedqty]" id="insertedqty'+i+'" class="insertedqty form-control" readonly="true" style="font-weight:bold;" value="0"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td></tr>'
                );

                if(parseInt(voucherst)==1||parseInt(voucherst)==0){
                    $('.vatproperty').show();
                }
                else if(parseInt(voucherst)==2){
                    $('.vatproperty').hide();
                }
                CalculateGrandTotal();
                renumberRows();
                var rnum = $('#commonVal').val();
                $('.common').val(rnum);
                var sroreidvar = $('#store').val();
                $('.storeid').val(sroreidvar);
                var opt = '<option selected disabled value=""></option>';
                var options = $("#itemnamefooter > option").clone();
                $('#itemNameSl'+m).append(options);
                for(var k=1;k<=m;k++){
                    if(($('#itemNameSl'+k).val())!=undefined){
                        var selectedval=$('#itemNameSl'+k).val();
                        $("#itemNameSl"+m+" option[value='"+selectedval+"']").remove();   
                    }
                }
                $('#itemNameSl'+m).append(opt);
                $('#itemNameSl'+m).select2
                ({
                    placeholder: "Select Item here",
                });
                $('#uom'+m).select2
                ({
                    placeholder: "Select UOM here",
                });
                $('#select2-itemNameSl'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                $('#select2-uom'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                $(".select2-container").tooltip({
                    title: function() {
                        return $(this).prev().attr("title");
                    },
                    placement: "auto",
                    //container: 'body'
                });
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
            $('#dynamicTable tr').each(function(index, el) {
                $(this).children('td').first().text(index++);
                $('#numberofItemsLbl').html(index - 1);
                ind = index - 1;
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
                toastrMessage('error',"Invalid Store Selection","Error");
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
                            if (data.errors.receivingnumberi) {
                                if(parseFloat(optype)==1){
                                    $('#savebutton').text('Save');
                                    $('#savebutton').prop("disabled", false);
                                    $('#saveHoldbutton').prop("disabled", false);
                                }
                                else if(parseFloat(optype)==2){
                                    $('#savebutton').text('Update');
                                    $('#savebutton').prop("disabled", false);
                                }
                                toastrMessage('error',"Document Number already exist"+' <button id="getNewHoldbtn" type="button" class="btn btn-gradient-secondary">Get New Document No.</button>',"Error");
                            }
                            if (data.errors.supplier) {
                                $('#supplier-error').html(data.errors.supplier[0]);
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
                            if (data.errors.PaymentType) {
                                $('#paymentType-error').html(data.errors.PaymentType[0]);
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
                            if (data.errors.VoucherStatus) {
                                var text=data.errors.VoucherStatus[0];
                                text = text.replace("voucher status", "receiving type");
                                $('#voucherstatus-error').html(text);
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
                            if (data.errors.voucherType) {
                                var text=data.errors.voucherType[0];
                                text = text.replace("1", "available");
                                $('#voucherType-error').html(text);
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
                            if (data.errors.VoucherNumber) {
                                var text=data.errors.VoucherNumber[0];
                                text = text.replace("1", "available");
                                $('#voucherNumber-error').html(text);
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
                            if (data.errors.InvoiceNumber) {
                                $('#invoiceNumber-error').html(data.errors.InvoiceNumber[0]);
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
                            if (data.errors.MrcNumber) {
                                $('#mrcNumber-error').html(data.errors.MrcNumber[0]);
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
                            if (data.errors.date) {
                                $('#date-error').html(data.errors.date[0]);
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
                            if (data.errors.store) {
                                $('#store-error').html(data.errors.store[0]);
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
                            if (data.errors.Purchaser) {
                                $('#purchaser-error').html(data.errors.Purchaser[0]);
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
                        } 
                        else if (data.errorv2) {
                            var error_html = '';
                            var selecteditemsvar = '';
                            for(var k=1;k<=m;k++){
                                var itmid=($('#itemNameSl'+k)).val();
                                var insqnt=($('#insertedqty'+k)).val();
                                if(($('#quantity'+k).val())!=undefined){
                                    var qnt=$('#quantity'+k).val();
                                    if(isNaN(parseFloat(qnt))||parseFloat(qnt)==0){
                                        $('#quantity'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#unitcost'+k).val())!=undefined){
                                    var unitc=$('#unitcost'+k).val();
                                    if(isNaN(parseFloat(unitc))||parseFloat(unitc)==0){
                                        $('#unitcost'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#beforetax'+k).val())!=undefined){
                                    var beforetx=$('#beforetax'+k).val();
                                    if(isNaN(parseFloat(beforetx))||parseFloat(beforetx)==0){
                                        $('#beforetax'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#taxamounts'+k).val())!=undefined){
                                    var totaltax=$('#taxamounts'+k).val();
                                    if(isNaN(parseFloat(totaltax))||parseFloat(totaltax)==0){
                                        $('#taxamounts'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#total'+k).val())!=undefined){
                                    var gtotal=$('#total'+k).val();
                                    if(isNaN(parseFloat(gtotal))||parseFloat(gtotal)==0){
                                        $('#total'+k).css("background", errorcolor);
                                    }
                                }
                                if(isNaN(parseFloat(itmid))||parseFloat(itmid)==0){
                                    $('#select2-itemNameSl'+k+'-container').parent().css('background-color',errorcolor);
                                }
                                if(($('#insertedqty'+k).val())!=undefined && ($('#quantity'+k).val())!=undefined){
                                    var insertedquantitys=$('#insertedqty'+k).val();
                                    var actualquantity=$('#quantity'+k).val()||0;
                                    if((parseFloat(insertedquantitys) != parseFloat(actualquantity))&& parseFloat(actualquantity)!=0){
                                        $('#itemNameSl'+k+' :selected').each(function() {
                                            selecteditemsvar+=this.text+" </br> ";
                                        });
                                        error_html=" and insert serial number or expire date for</br>"+selecteditemsvar;
                                    } 
                                }
                            }
                            // for(var n=1;n<=m;n++){
                            //     var itmid=($('#itemNameSl'+k)).val();
                            // }
                            // for (var count = 0; count < data.errorv2.length; count++) {
                            //     error_html += '<p>' + data.errorv2[count] + '</p>';
                            // }
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"Please insert valid data on highlighted fields!</br>"+error_html,"Error");
                        } else if (found) {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"There is duplicate entry","Error");
                        } 
                        else if (data.dberrors) {
                            $('#voucherNumber-error').html("The doc/fs number has already been taken.");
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
                        else if(data.emptyerror)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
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
                                $('#saveHoldbutton').prop("disabled", false);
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
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"You cant change current store/shop to posted store/shop","Error");
                        }
                        else if(data.fydaterror)
                        {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"The Invoice date is outoff the current system fisical year. please check the invoce date </br>OR</br>Post the ending","Error");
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
                        else if (numofitems == 0) {
                            if(parseFloat(optype)==1){
                                $('#savebutton').text('Save');
                                $('#savebutton').prop("disabled", false);
                                $('#saveHoldbutton').prop("disabled", false);
                            }
                            else if(parseFloat(optype)==2){
                                $('#savebutton').text('Update');
                                $('#savebutton').prop("disabled", false);
                            }
                            toastrMessage('error',"You should add atleast one item","Error");
                        } else if (data.success) {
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
                            var oTable = $('#laravel-datatable-crud').dataTable();
                            oTable.fnDraw(false);
                            $('#laravel-datatable-crud-hold').DataTable().ajax.reload();
                            $("#inlineForm").modal('hide');
                            var cval = "";
                            cval = $('#checkboxVali').val();
                            if (cval == 1) {
                                var recid = data.receivingId;
                                var link = "/grv/" + recid;
                                window.open(link, 'GRV', 'width=1200,height=800,scrollbars=yes');
                            }
                            closeModalWithClearValidation();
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

        //Start save hold receiving
        $('#saveHoldbutton').click(function() {
            var sup = supplier.value;
            var str = store.value;
            var numofitems = $('#numberofItemsLbl').text();
            if (sup == "1" && str == "1") {
                $('#store-error').html("Invalid Selection");
                $('#supplier-error').html("Invalid Selection");
                $('#savebutton').text('Save');
                $('#savebutton').prop("disabled", false);
                $('#saveHoldbutton').prop("disabled", false);
                toastrMessage('error',"Invalid Supplier and Store Selection","Error");
            } else if (sup == "1") {
                $('#supplier-error').html("Invalid Selection");
                $('#savebutton').text('Save');
                $('#savebutton').prop("disabled", false);
                $('#saveHoldbutton').prop("disabled", false);
                toastrMessage('error',"Invalid Supplier Selection","Error");
            } else if (str == "1") {
                $('#store-error').html("Invalid Selection");
                $('#savebutton').text('Save');
                $('#savebutton').prop("disabled", false);
                $('#saveHoldbutton').prop("disabled", false);
                toastrMessage('error',"Invalid Store Selection","Error");
            } else if (numofitems == 0) {
                $('#saveHoldbutton').text('Save');
                $('#saveHoldbutton').prop("disabled", false);
                $('#savebutton').prop("disabled", false);
                toastrMessage('error',"You should add atleast one item","Error");
            } else {
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: '/saveHoldRec',
                    type: 'POST',
                    data: formData,
                    beforeSend: function() {
                        $('#saveHoldbutton').text('Saving...');
                        $('#saveHoldbutton').prop("disabled", true);
                        $('#savebutton').prop("disabled", true);
                    },
                    success: function(data) {
                        if (data.errors) {
                            if (data.errors.receivingnumberi) {
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Document Number already exist" +' <button id="getNewHoldbtn" type="button" class="btn btn-gradient-secondary">Get New Document No.</button>',"Error");
                            }
                            if (data.errors.supplier) {
                                $('#supplier-error').html(data.errors.supplier[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.PaymentType) {
                                $('#paymentType-error').html(data.errors.PaymentType[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.voucherType) {
                                $('#voucherType-error').html(data.errors.voucherType[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.VoucherNumber) {
                                $('#voucherNumber-error').html(data.errors.VoucherNumber[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.InvoiceNumber) {
                                $('#invoiceNumber-error').html(data.errors.InvoiceNumber[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.MrcNumber) {
                                $('#mrcNumber-error').html(data.errors.MrcNumber[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.date) {
                                $('#date-error').html(data.errors.date[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.store) {
                                $('#store-error').html(data.errors.store[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.Purchaser) {
                                $('#purchaser-error').html(data.errors.Purchaser[0]);
                                $('#saveHoldbutton').text('Save');
                                $('#saveHoldbutton').prop("disabled", false);
                                $('#savebutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                        } else if (data.dberrors) {
                            $('#voucherNumber-error').html("The doc/fs number has already been taken.");
                            $('#saveHoldbutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                            $('#saveHoldbutton').prop("disabled", false);
                            toastrMessage('error',"Check your inputs","Error");
                        } else if (data.success) {
                            $('#saveHoldbutton').text('Save');
                            $('#saveHoldbutton').prop("disabled", false);
                            $('#savebutton').prop("disabled", false);
                            toastrMessage('success',"Successful","Success");
                            var oTable = $('#laravel-datatable-crud').dataTable();
                            oTable.fnDraw(false);
                            var oTable = $('#laravel-datatable-crud-hold').dataTable();
                            oTable.fnDraw(false);
                            $("#inlineForm").modal('hide');
                            var cval = "1";
                            cval = $('#checkboxVali').val();
                            if (cval == 1) {
                                var recid = data.receivingId;
                                var link = "/grv/" + recid;
                                window.open(link, 'GRV', 'width=1200,height=800,scrollbars=yes');
                            }
                            closeModalWithClearValidation();
                        }
                    },
                });
            }
        });
        //End save hold receiving

        //Start get hold number value
        $('.addrecbutton').click(function(){
            $("#inlineForm").modal('show');
            $("#newreceivingmodaltitles").html("Add Receiving");
            $('#tid').val("");
            $('#receivingId').val("");
            $('#hiddenstoreval').val("");
            var cdatevar=$('#cdatevals').val();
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
            $('#supplier').select2
            ({
                templateSelection: formatText,
                templateResult: formatText,
                placeholder: "Select Supplier here",
                dropdownCssClass : 'appiddrp',
            });
            $('#store').select2
            ({
                placeholder: "Select Store/Shop here",
            });
            $('#Purchaser').select2
            ({
                placeholder: "Select Purchased by here",
            });
            $('#voucherType').select2
            ({
                placeholder: "Select Voucher Type here",
                minimumResultsForSearch: -1
            });
            $('#PaymentType').select2
            ({
                placeholder: "Select Payment Type here",
                minimumResultsForSearch: -1
            });
            $('#MrcNumber').select2
            ({
                placeholder: "Select MRC # here",
            });
            $('#VoucherStatus').select2
            ({
                placeholder: "Select receiving type here",
                minimumResultsForSearch: -1
            });
            flatpickr('#date', { dateFormat: 'Y-m-d',clickOpens:true,maxDate:cdatevar});
            $("#saveHoldbutton").hide();
            $("#savebutton").show();
            $("#holdbutton").show();
            $("#printgrvdiv").show();
            //$("#voucherType").val("Fiscal-Receipt");
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled", false);
            $('#saveHoldbutton').prop("disabled", false);
            $("#checkboxVali").val("1");
            $("#operationtypes").val("1");
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $("#invoicenumberdiv").show();
            $("#InvoiceNumber").val("");
            $("#invoiceNumber-error").html("");
            $("#Memo").val("");
            $("#statusdisplay").html("");
            $('#docinfolbl').html("FS Number");
            $("#voucherType option[value=Declarasion]").hide();
            $("#voucherType option[value=Manual-Receipt]").show();
            $("#voucherType option[value=Manual-Receipt]").show();
            //$('#store').val(null).trigger('change');
            $('#invoicenumberdiv').hide();
            $('.invprop').show(); 
            $('.vatproperty').show();
            $('#beforeAfterTax').html("Before Tax");
            $('#subGrandTotalLbl').html("Grand Total");
            $('#invdatelbl').html("Invoice Date");
            $('#mrcDiv').hide();
        });
        //End get hold number value

        //Start get hold number value
        $('#getNewHoldbtn').click(function(){
            $.get("/getNewHoldNumber", function(data) {
                $('#holdnumberi').val(data.holdnum);
                $('#receivingnumberi').val(data.recnum);
                $("#myToast").toast('hide');
            });
        });
        //End get hold number value

        //Start hold receiving
        $('#holdbutton').click(function() {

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
                $('#holdbutton').text('Hold');
                $('#holdbutton').prop("disabled", false);
                toastrMessage('error',"There is duplicate Item","Error");
            } else {
                var numofitems = $('#numberofItemsLbl').text();
                var supplierval = supplier.value;
                var storevar = store.value;
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: '/saveHolding',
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
                        $('#holdbutton').text('Holding...');
                        $('#holdbutton').prop("disabled", true);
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
                        if (numofitems == 0 && (supplierval == "" || storevar == "")) {
                            if (supplierval == "") {
                                $('#supplier-error').html("The supplier field is required");
                            }
                            if (storevar == "") {
                                $('#store-error').html("The store field is required");
                            }
                            $('#holdbutton').text('Hold');
                            $('#holdbutton').prop("disabled", false);
                            toastrMessage('error',"You should add atleast one item </br>OR</br>Select customer and store","Error");
                        } else if (data.errors) {
                            if (data.errors.holdnumberi) {
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Document Number already exist" +' <button id="getNewHoldbtn" type="button" class="btn btn-gradient-secondary">Get New Document No.</button>',"Error");
                            }
                            if (data.errors.supplier) {
                                $('#supplier-error').html(data.errors.supplier[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.PaymentType) {
                                $('#paymentType-error').html(data.errors.PaymentType[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.voucherType) {
                                $('#voucherType-error').html(data.errors.voucherType[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.VoucherNumber) {
                                $('#voucherNumber-error').html(data.errors.VoucherNumber[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.InvoiceNumber) {
                                $('#invoiceNumber-error').html(data.errors.InvoiceNumber[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.MrcNumber) {
                                $('#mrcNumber-error').html(data.errors.MrcNumber[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.date) {
                                $('#date-error').html(data.errors.date[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.store) {
                                $('#store-error').html(data.errors.store[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                            if (data.errors.Purchaser) {
                                $('#purchaser-error').html(data.errors.Purchaser[0]);
                                $('#holdbutton').text('Hold');
                                $('#holdbutton').prop("disabled", false);
                                toastrMessage('error',"Check your inputs","Error");
                            }
                        } else if (data.errorv2) {
                            var error_html = '';
                            var selecteditemsvar = '';
                            for(var k=1;k<=m;k++){
                                var itmid=($('#itemNameSl'+k)).val();
                                var insqnt=($('#insertedqty'+k)).val();
                                if(($('#quantity'+k).val())!=undefined){
                                    var qnt=$('#quantity'+k).val();
                                    if(isNaN(parseFloat(qnt))||parseFloat(qnt)==0){
                                        $('#quantity'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#unitcost'+k).val())!=undefined){
                                    var unitc=$('#unitcost'+k).val();
                                    if(isNaN(parseFloat(unitc))||parseFloat(unitc)==0){
                                        $('#unitcost'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#beforetax'+k).val())!=undefined){
                                    var beforetx=$('#beforetax'+k).val();
                                    if(isNaN(parseFloat(beforetx))||parseFloat(beforetx)==0){
                                        $('#beforetax'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#taxamounts'+k).val())!=undefined){
                                    var totaltax=$('#taxamounts'+k).val();
                                    if(isNaN(parseFloat(totaltax))||parseFloat(totaltax)==0){
                                        $('#taxamounts'+k).css("background", errorcolor);
                                    }
                                }
                                if(($('#total'+k).val())!=undefined){
                                    var gtotal=$('#total'+k).val();
                                    if(isNaN(parseFloat(gtotal))||parseFloat(gtotal)==0){
                                        $('#total'+k).css("background", errorcolor);
                                    }
                                }
                                if(isNaN(parseFloat(itmid))||parseFloat(itmid)==0){
                                    $('#select2-itemNameSl'+k+'-container').parent().css('background-color',errorcolor);
                                }
                            }
                            // for (var count = 0; count < data.errorv2.length; count++) {
                            //     error_html += '<p>' + data.errorv2[count] + '</p>';
                            // }
                            $('#holdbutton').text('Hold');
                            $('#holdbutton').prop("disabled", false);
                            toastrMessage('error',"Please insert valid data on highlighted fields");
                        } else if (found) {
                            $('#holdbutton').text('Hold');
                            $('#holdbutton').prop("disabled", false);
                            toastrMessage('error',"There is duplicate item");
                        }
                        else if (data.strdifferrors) {
                            $('#holdbutton').text('Hold');
                            $('#holdbutton').prop("disabled", false);
                            toastrMessage('error',"You cant change current store/shop to posted store/shop","Error");
                        } 
                        else if (data.success) {
                            $('#holdbutton').text('Hold');
                            $('#holdbutton').prop("disabled", false);
                            toastrMessage('success',"Hold Successful","Success");
                            closeModalWithClearValidation();
                            var oTable = $('#laravel-datatable-crud-hold').dataTable();
                            oTable.fnDraw(false);
                            $("#inlineForm").modal('hide');
                        }
                    },
                });
            }
        });
        //End hold receiving

        function calculateVat(vstatus){
            var quantity=0;
            var unitcost=0;
            var beforetax=0;
            var tax=0;
            var total=0;
            var linetotal=0;
            var taxpercent = 15;
            if(parseInt(vstatus)==1){
                for(var i=0;i<=m;i++){
                    quantity=$('#quantity'+i).val()||0;
                    unitcost=$('#unitcost'+i).val()||0;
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
            var taxpercent = $(ele).closest('tr').find('.tax').val();
            var unitcost = $(ele).closest('tr').find('.unitcost').val();
            var quantity = $(ele).closest('tr').find('.quantity').val();
            var retailerprice = $(ele).closest('tr').find('.RetailerPrice').val();
            var wholeseller = $(ele).closest('tr').find('.Wholeseller').val();
            var reqexp = $(ele).closest('tr').find('.RequireExpireDate').val();
            var reqser = $(ele).closest('tr').find('.RequireSerialNumber').val();
            var cid=$(ele).closest('tr').find('.vals').val();
            unitcost = unitcost == '' ? 0 : unitcost;
            quantity = quantity == '' ? 0 : quantity;
            retailerprice = retailerprice == '' ? 0 : retailerprice;
            wholeseller = wholeseller == '' ? 0 : wholeseller;
            var inputid = ele.getAttribute('id');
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
            if(reqexp==="Not-Require" && reqser==="Not-Require"){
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
            if (parseFloat(subtotal.toFixed(2)) >= parseFloat(witholdam) && parseFloat(witholdpr) > 0) {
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
                $('#witholdingAmntLbl').html("0");
                $('#witholdingAmntin').val("0");
                $('#netpayLbl').html("0");
                $('#netpayin').val("0");
                $("#witholdingTr").hide();
                $("#netpayTr").hide();
            }
            $('#subtotalLbl').html(numformat(subtotal.toFixed(2)));
            $('#subtotali').val(subtotal.toFixed(2));
            $('#taxLbl').html(numformat(tax.toFixed(2)));
            $('#taxi').val(tax.toFixed(2));
            $('#grandtotalLbl').html(numformat(grandTotal.toFixed(2)));
            $('#grandtotali').val(grandTotal.toFixed(2));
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

        //Start save new hold record
        $('#savenewhold').click(function(){
            var registerForm = $('#newHoldform');
            var formData = registerForm.serialize();
            $.ajax({
                url: '/savenewhold',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#savenewhold').text('Saving...');
                    $('#savenewhold').prop("disabled", true);
                },
                success: function(data) {
                    if (data.errors) {
                        if (data.errors.addHoldItem) {
                            $('#addholdItem-error').html(data.errors.addHoldItem[0]);
                        }
                        if (data.errors.quantityhold) {
                            $('#addHoldQuantity-error').html(data.errors.quantityhold[0]);
                        }
                        if (data.errors.unitcosthold) {
                            $('#addHoldunitCost-error').html(data.errors.unitcosthold[0]);
                        }
                        $('#savenewhold').text('Save');
                        $('#savenewhold').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.dberrors) {
                        $('#addholdItem-error').html("The add hold item has already been taken.");
                        $('#savenewhold').text('Save');
                        $('#savenewhold').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.success) {
                        $('#savenewhold').text('Save');
                        $('#savenewhold').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $("#newholdmodal").modal('hide');
                        closeHoldAddModal();
                        var oTable = $('#holdEditTable').dataTable();
                        oTable.fnDraw(false);
                        $('#recId').val("");
                        $('#recevingedit').val("");
                        $('#editVal').val("0");
                        $('#numberofItemsLbl').text(data.Totalcount);
                        var len = data.PricingVal.length;
                        for (var i = 0; i <= len; i++) {
                            $('#subtotalLbl').html(numformat(data.PricingVal[i].BeforeTaxCost));
                            $('#taxLbl').html(numformat(data.PricingVal[i].TaxAmount));
                            $('#grandtotalLbl').html(numformat(data.PricingVal[i].TotalCost));
                            $('#subtotali').val(data.PricingVal[i].BeforeTaxCost);
                            $('#taxi').val(data.PricingVal[i].TaxAmount);
                            $('#grandtotali').val(data.PricingVal[i].TotalCost);
                            var stotal = parseFloat($('#subtotali').val());
                            var gtotal = parseFloat($('#grandtotali').val());
                            var withamnt = parseFloat($('#witholdMinAmounti').val());
                            var withprc = parseFloat($('#witholdPercenti').val());
                            var cc = $('#categoryInfoLbl').text();
                            if (stotal >= withamnt && withprc > 0) {
                                var st = parseFloat(stotal);
                                var wp = parseFloat(withprc);
                                var tt = 0;
                                var np = 0;
                                tt = (st * wp) / 100;
                                np = parseFloat(gtotal) - tt;
                                $('#witholdingAmntLbl').html(tt.toFixed(2));
                                $('#witholdingAmntin').val(tt.toFixed(2));
                                $('#netpayLbl').html(np.toFixed(2));
                                $('#netpayin').val(np.toFixed(2));
                                if (cc === "Foreigner-Supplier" || cc === "Person") {
                                    $("#witholdingTr").hide();
                                    $("#netpayTr").hide();
                                } else if (stotal >= withamnt && withprc > 0 && cc !=
                                    "Foreigner-Supplier" && cc != "Person") {
                                    $("#witholdingTr").show();
                                    $("#netpayTr").show();
                                }
                            } else if (stotal < withamnt || withprc == 0 || cc ===
                                "Foreigner-Supplier" || cc === "Person") {
                                $('#witholdingAmntLbl').html("0");
                                $('#witholdingAmntin').val("0");
                                $('#netpayLbl').html("0");
                                $('#netpayin').val("0");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                            }
                        }

                    }
                },
            });
        });
        //Ends save new hold record

        //Start save new hold record
        $('#savenewreceiving').click(function(){
            var registerForm = $('#newHoldform');
            var formData = registerForm.serialize();
            $.ajax({
                url: '/savenewitemrec',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#savenewreceiving').text('Saving...');
                    $('#savenewreceiving').prop("disabled", true);
                },
                success: function(data) {
                    if (data.errors) {
                        if (data.errors.addHoldItem) {
                            $('#addholdItem-error').html(data.errors.addHoldItem[0]);
                        }
                        if (data.errors.quantityhold) {
                            $('#addHoldQuantity-error').html(data.errors.quantityhold[0]);
                        }
                        if (data.errors.unitcosthold) {
                            $('#addHoldunitCost-error').html(data.errors.unitcosthold[0]);
                        }
                        $('#savenewreceiving').text('Save');
                        $('#savenewreceiving').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.dberrors) {
                        $('#addholdItem-error').html("The add hold item has already been taken.");
                        $('#savenewreceiving').text('Save');
                        $('#savenewreceiving').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.success) {
                        $('#savenewreceiving').text('Save');
                        $('#savenewreceiving').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $("#newholdmodal").modal('hide');
                        closeHoldAddModal();
                        var oTable = $('#receivingEditTable').dataTable();
                        oTable.fnDraw(false);
                        $('#recId').val("");
                        $('#recevingedit').val("");
                        $('#editVal').val("0");
                        $('#numberofItemsLbl').text(data.Totalcount);
                        var len = data.PricingVal.length;
                        for (var i = 0; i <= len; i++) {
                            $('#subtotalLbl').html(numformat(data.PricingVal[i].BeforeTaxCost));
                            $('#taxLbl').html(numformat(data.PricingVal[i].TaxAmount));
                            $('#grandtotalLbl').html(numformat(data.PricingVal[i].TotalCost));
                            $('#subtotali').val(data.PricingVal[i].BeforeTaxCost);
                            $('#taxi').val(data.PricingVal[i].TaxAmount);
                            $('#grandtotali').val(data.PricingVal[i].TotalCost);
                            var stotal = parseFloat($('#subtotali').val());
                            var gtotal = parseFloat($('#grandtotali').val());
                            var withamnt = parseFloat($('#witholdMinAmounti').val());
                            var withprc = parseFloat($('#witholdPercenti').val());
                            var cc = $('#categoryInfoLbl').text();
                            if (stotal >= withamnt && withprc > 0) {
                                var st = parseFloat(stotal);
                                var wp = parseFloat(withprc);
                                var tt = 0;
                                var np = 0;
                                tt = (st * wp) / 100;
                                np = parseFloat(gtotal) - tt;
                                $('#witholdingAmntLbl').html((tt.toFixed(2)));
                                $('#witholdingAmntin').val(tt.toFixed(2));
                                $('#netpayLbl').html((np.toFixed(2)));
                                $('#netpayin').val(np.toFixed(2));
                                $("#witholdingTr").show();
                                $("#netpayTr").show();
                                if (cc === "Foreigner-Supplier" || cc === "Person") {
                                    $("#witholdingTr").hide();
                                    $("#netpayTr").hide();
                                } else if (stotal >= withamnt && withprc > 0 && cc !=
                                    "Foreigner-Supplier" && cc != "Person") {
                                    $("#witholdingTr").show();
                                    $("#netpayTr").show();
                                }
                            } else if (stotal < withamnt || withprc == 0 || cc ===
                                "Foreigner-Supplier" || cc === "Person") {
                                $('#witholdingAmntLbl').html("0");
                                $('#witholdingAmntin').val("0");
                                $('#netpayLbl').html("0");
                                $('#netpayin').val("0");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                            }
                        }

                    }
                },
            });
        });
        //Ends save new hold record

        //Start withold settle 
        $('#settlewitholdbtn').click(function(){
            var registerForm = $('#witholdSettleForm');
            var formData = registerForm.serialize();
            $.ajax({
                url: '/settleWitholdFn',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    
                    $('#settlewitholdbtn').text('Please Wait...');
                    $('#settlewitholdbtn').prop("disabled", true);
                },
                
                success: function(data) {
                    if (data.recerror) {
                        $('#receipt-error').html("receipt number already taken.");
                        $('#settlewitholdbtn').text('Settle');
                        $('#settlewitholdbtn').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.errors) {
                        if (data.errors.ReceiptNumber) {
                            $('#receipt-error').html(data.errors.ReceiptNumber[0]);
                        }
                        $('#settlewitholdbtn').text('Settle');
                        $('#settlewitholdbtn').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if (data.success) {
                        $('#settlewitholdbtn').text('Settle');
                        $('#settlewitholdbtn').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        $("#witholdSettleModal").modal('hide');
                        var oTable = $('#witholdingTables').dataTable();
                        oTable.fnDraw(false);
                        ids = [];
                        $('#selectedids').val(ids);
                        ReceiptNumberVal();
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

                            if (parseFloat(total) == parseFloat(settled) && parseFloat(notsettled) ==
                                0) {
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
        //End withold settle number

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

        //edit hold modal open
        function editholddata(holdIdVar){
            $('.select2').select2();
            //var holdIdVar = $(this).data('id');
            $('#tid').val(holdIdVar);
            $('#itid').val(holdIdVar);
            $("#newreceivingmodaltitles").html("Update Hold");
            $("#operationtypes").val("1");
            $("#statusdisplay").html("");
            var j=0;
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
            $('#inlineForm').modal('show');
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
            $.get("/holdedit" + '/' + holdIdVar, function(data) {
                $('#holdnumberi').val(data.recHold.DocumentNumber);
                
                $('#supplier').select2('destroy');
                $('#supplier').val(data.recHold.CustomerId).trigger('change').select2();
                $('#PaymentType').select2('destroy');
                $('#PaymentType').val(data.recHold.PaymentType).trigger('change').select2();
                $('#VoucherStatus').select2('destroy');
                $('#VoucherStatus').val(data.recHold.VoucherStatus).select2();
                $('#voucherType').select2('destroy');
                $('#voucherType').val(data.recHold.VoucherType).trigger('change').select2();
                $('#VoucherNumber').val(data.recHold.VoucherNumber);
                $('#InvoiceNumber').val(data.recHold.InvoiceNumber);
                $('#MrcNumber').select2('destroy');
                $('#MrcNumber').val(data.recHold.CustomerMRC).select2();
                $('#Purchaser').select2('destroy');
                $('#Purchaser').val(data.recHold.PurchaserName).select2();
                $('#date').val(data.recHold.TransactionDate);
                $('#store').select2('destroy');
                $('#store').val(data.recHold.StoreId).trigger('change').select2();
                $('#subtotalLbl').html(numformat(data.recHold.SubTotal));
                $('#taxLbl').html(numformat(data.recHold.Tax));
                $('#grandtotalLbl').html(numformat(data.recHold.GrandTotal));
                $('#witholdingAmntLbl').html((data.recHold.WitholdAmount));
                $('#witholdingAmntin').val(data.recHold.WitholdAmount);
                $('#subtotali').val(data.recHold.SubTotal);
                $('#taxi').val(data.recHold.Tax);
                $('#grandtotali').val(data.recHold.GrandTotal);
                $('#netpayin').val(data.recHold.NetPay);
                $('#netpayLbl').html((data.recHold.NetPay));
                $('#hiddenstoreval').val(data.recHold.StoreId);
                $('#numberofItemsLbl').text(data.count);
                
                var sid = data.recHold.CustomerId;

                $.each(data.receivingdt, function(key, value) {
                    ++i;
                    ++m;
                    ++j;
                    var vis="";
                    if(value.ReSerialNm=="Not-Require" && value.ReExpDate=="Not-Require"){
                        vis="none";
                    }
                    else if(value.ReSerialNm==="" && value.ReExpDate===""){
                        vis="none";
                    }
                    else if(value.ReSerialNm=="Require" || value.ReExpDate=="Require"){
                        vis="visible";
                    }
                    $("#dynamicTable > tbody").append('<tr><td style="font-weight:bold;text-align:center;width:3%;">'+j+'</td>'+
                        '<td style="width:25%;"><select id="itemNameSl'+m+'" class="select2 form-control itemName" onchange="itemVal(this)" name="row['+m+'][ItemId]"><option selected value="'+value.ItemId+'">'+value.ItemCode+'  ,   '+value.ItemName+'  ,   '+value.SKUNumber+'</option>@foreach ($itemSrcedho as $itemSrcedho)<option value="{{ $itemSrcedho->id }}">{{ $itemSrcedho->Code }} , {{ $itemSrcedho->Name }} , {{ $itemSrcedho->SKUNumber }}</option>@endforeach </select></td>'+
                        '<td style="width:10%"><select id="uom'+m+'" class = "select2 form-control uom" onchange = "uomVal(this)" name = "row['+m+'][uom]"><option selected disabled value="'+value.DefaultUOMId+'">'+value.UomName+'</option></select></td>'+
                        '<td style="width:11%"><input type="number" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" class="quantity form-control numeral-mask" onkeyup="CalculateTotal(this)" value="'+value.Quantity+'" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;"/></td>'+
                        '<td style="width:12%"><input type="number" name="row['+m+'][UnitCost]" placeholder="Unit Cost" id="unitcost'+m+'" class="unitcost form-control numeral-mask" onkeyup="CalculateTotal(this)" value="'+value.UnitCost+'" onkeypress="return ValidateNum(event);"/></td>'+
                        '<td style="width:12%"><input type="number" name="row['+m+'][BeforeTaxCost]" id="beforetax'+m+'" class="beforetax form-control numeral-mask" readonly="true" value="'+value.BeforeTaxCost+'" style="font-weight:bold;"/></td>'+
                        '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" class="taxamount form-control numeral-mask" readonly="true" value="'+value.TaxAmount+'" style="font-weight:bold;"/></td>'+
                        '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TotalCost]" id="total'+m+'" class="total form-control numeral-mask" readonly="true" value="'+value.TotalCost+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][Common]" id="common'+m+'" class="common form-control" readonly="true" value="'+value.recdetcommon+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'" class="TransactionType form-control" readonly="true" value="Receiving" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" readonly="true" value="'+value.ItemType+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][StoreId]" id="storeid'+m+'" class="storeid form-control" readonly="true" value="'+value.recdetstoreid+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" class="DefaultUOMId form-control" value="'+value.DefaultUOMId+'" readonly="true" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" class="NewUOMId form-control" readonly="true" value="'+value.NewUOMId+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount'+m+'" class="ConversionAmount form-control" value="'+value.ConversionAmount+'" readonly="true" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" class="ConvertedQuantity form-control" readonly="true" value="'+value.ConvertedQuantity+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][RetailerPrice]" id="RetailerPrice'+m+'" class="RetailerPrice form-control" readonly="true" value="'+value.RetailerPrice+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][Wholeseller]" id="Wholeseller'+m+'" class="Wholeseller form-control" readonly="true" value="'+value.Wholeseller+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][tax]" id="tax'+m+'" class="tax form-control" readonly="true" value="15" style="font-weight:bold;"/></td>'+
                        '<td style="width:3%;text-align:center"><button type="button" class="btn btn-light btn-sm addsernum" style="display:'+vis+';color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF" onclick="addser(this)" title="Add serial number or expire date for '+value.ItemCode+' ,   '+value.ItemName+'  ,   '+value.SKUNumber+' item!"><i class="fa fa-plus fa-lg" aria-hidden="true"></i></button><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" class="RequireSerialNumber form-control" readonly="true" value="'+value.ReSerialNm+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" class="RequireExpireDate form-control" readonly="true" value="'+value.ReExpDate+'" style="font-weight:bold;"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][insertedqty]" id="insertedqty'+i+'" class="insertedqty form-control" readonly="true" style="font-weight:bold;" value="'+value.Quantity+'"/></td>'+
                        '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td></tr>'
                    );
                    $("#itemNameSl"+m).select2();
                    $('#numberofItemsLbl').text(j);
                    $('#select2-itemNameSl'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                    $('#select2-uom'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                });
                voucherStatusFn();
                CalculateGrandTotal();
            });
            $('#holdEditTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                searchHighlight: true,
                "order": [
                    [0, "asc"]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/showholDetail/' + holdIdVar,
                    type: 'DELETE',
                    dataType: "json",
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
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'HeaderId',
                        name: 'HeaderId',
                        'visible': false
                    },
                    {
                        data: 'ItemCode',
                        name: 'ItemCode'
                    },
                    {
                        data: 'ItemName',
                        name: 'ItemName'
                    },
                    {
                        data: 'SKUNumber',
                        name: 'SKUNumber'
                    },
                    {
                        data: 'UOM',
                        name: 'UOM'
                    },
                    {
                        data: 'Quantity',
                        name: 'Quantity'
                    },
                    {
                        data: 'UnitCost',
                        name: 'UnitCost'
                    },
                    {
                        data: 'BeforeTaxCost',
                        name: 'BeforeTaxCost'
                    },
                    {
                        data: 'TaxAmount',
                        name: 'TaxAmount'
                    },
                    {
                        data: 'TotalCost',
                        name: 'TotalCost'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],

            });

            $("#dynamicTable").show();
            $("#adds").show();
            $("#holdEditTable").hide();
            $("#holdEditDiv").hide();
            $("#addhold").hide();
            $("#pricingTable").show();
            $("#receivingEditTable").hide();
            $("#receivingEditDiv").hide();
            $("#addreceiving").hide();
            $("#saveHoldbutton").hide();
            $("#savebutton").show();
            $("#printgrvdiv").show();
            $("#checkboxVali").val("1");
            // var oTable = $('#holdEditTable').dataTable();
            // oTable.fnDraw(false);
            // $('#holdEditTable').DataTable().ajax.reload();
        }
        //end edit hold modal open

        //Open Show modal
        $('.hideModal').click(function() {
            var recIdVar = $(this).data('id');
            $('#hiderecid').val(recIdVar);
            $('#hidereceivingmodal').modal('show');
            $('#hiderecbtn').prop("disabled", false);
        });
        //End Show modal

        //Open Show modal
        //$('body').on('click', '.showModal', function() {
        function showModal(recIdVar){
            $('#showrecid').val(recIdVar);
            $('#showreceivingmodal').modal('show');
            $('#showrecbtn').prop("disabled", false);
        }
        //End Show modal

        //edit hold modal open
        //$('body').on('click', '.editReceivingRecord', function() {
        //$("body").off("click").on('click','.editReceivingRecord',function() {
        function editrecdata(recIdVar) {
            var customercat="";
            $('.select2').select2();
            //var recIdVar = $(this).data('id');
            $("#operationtypes").val("2");
            var j=0;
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
            $.get("/recevingedit" + '/' + recIdVar, function(data) {
                customercat=data.cuscatdata;
                var statusvals = data.recData.Status;
                var fyearrec = data.recData.fiscalyear;
                var fyearcurr=data.fiscalyr;
                var fyearstore=data.fiscalyrval;
                var vt = $(this).data('voucher');
                if (statusvals == "Void") {
                    toastrMessage('error',"You cant update on this status","Error");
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
                } 
                else if(parseFloat(fyearrec)!=parseFloat(fyearstore)){
                    toastrMessage('error',"You cant update a closed fiscal year transaction","Error");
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
                }
                else {
                    $('#receivingId').val(recIdVar);
                    $('#inlineForm').modal('show');
                    $.get("/getWithNumber", function(data) {
                        $('#witholdPercenti').val(data.witholdPer);
                        $('#withodingTitleLbl').html("Witholding (" + data.witholdPer + "%)");
                        $('#witholdMinAmounti').val(data.witholdAmnt);
                    });
                    $.get("/recevingedit" + '/' + recIdVar, function(data) {
                        $('#receivingnumberi').val(data.recData.DocumentNumber);
                        $('#supplier').select2('destroy');
                        $('#supplier').val(data.recData.CustomerId).trigger('change').select2();
                        $('#PaymentType').select2('destroy');
                        $('#PaymentType').val(data.recData.PaymentType).select2();
                        $('#VoucherStatus').select2('destroy');
                        $('#VoucherStatus').val(data.recData.VoucherStatus).trigger('change').select2();
                        $('#voucherType').select2('destroy');
                        $('#voucherType').val(data.recData.VoucherType).select2();
                        $('#VoucherNumber').val(data.recData.VoucherNumber);
                        $('#InvoiceNumber').val(data.recData.InvoiceNumber);
                        $('#date').val(data.recData.TransactionDate);
                        $('#Memo').val(data.recData.Memo);
                        $('#store').select2('destroy');
                        $('#store').val(data.recData.StoreId).trigger('change').select2();
                        $('#hiddenstoreval').val(data.recData.StoreId);
                        $("#MrcNumber option[value='"+data.recData.CustomerMRC+"']").remove(); 
                        $('#MrcNumber').append('<option selected value="'+data.recData.CustomerMRC+'">'+data.recData.CustomerMRC+'</option>').select2();
                        $('#Purchaser').select2('destroy');
                        $('#Purchaser').val(data.recData.PurchaserName).select2();
                        var sid = data.recData.CustomerId;
                        var statusvals=data.recData.Status;
                        var voucherTypeVar = data.recData.VoucherType;
                        
                        if (voucherTypeVar === "Manual-Receipt") {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        }
                        else if (voucherTypeVar === "Fiscal-Receipt") {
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
                        } else if (customercat == "") {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        } else {
                            $('#mrcDiv').hide();
                            $('#MrcNumber').val(null).trigger('change');
                            $('#invoicenumberdiv').hide();
                            $('#invoiceNumber-error').html("");
                            $('#docinfolbl').html("Doc. Number");
                        }
                        if(statusvals==="Pending"){
                            $("#statusdisplay").html("<span style='color:#f6c23e;font-weight:bold;font-size:16px;'>"+statusvals+"</span>");
                        }
                        else if(statusvals==="Checked"){
                            $("#statusdisplay").html("<span style='color:#4e73df;font-weight:bold;font-size:16px;'>"+statusvals+"</span>");
                        }
                        else if(statusvals==="Confirmed"){
                            $("#statusdisplay").html("<span style='color:#1cc88a;font-weight:bold;font-size:16px;'>"+statusvals+"</span>");
                        }

                        $('#PaymentType').select2
                        ({
                            minimumResultsForSearch: -1
                        });
                        $('#voucherType').select2
                        ({
                            minimumResultsForSearch: -1
                        });

                        $.each(data.receivingdt, function(key, value) {
                            ++i;
                            ++m;
                            ++j;
                            var vis="";
                            if(value.ReSerialNm=="Not-Require" && value.ReExpDate=="Not-Require"){
                                vis="none";
                            }
                            else if(value.ReSerialNm==="" && value.ReExpDate===""){
                                vis="none";
                            }
                            else if(value.ReSerialNm=="Require" || value.ReExpDate=="Require"){
                                vis="visible";
                            }

                            $("#dynamicTable > tbody").append('<tr><td style="font-weight:bold;text-align:center;width:3%;">'+j+'</td>'+
                                '<td style="width:25%;"><select id="itemNameSl'+m+'" class="select2 form-control itemName" onchange="itemVal(this)" name="row['+m+'][ItemId]"><option selected value="'+value.ItemId+'">'+value.ItemCode+'  ,   '+value.ItemName+'  ,   '+value.SKUNumber+'</option>@foreach ($itemSrced as $itemSrced)<option value="{{ $itemSrced->id }}">{{ $itemSrced->Code }} , {{ $itemSrced->Name }} , {{ $itemSrced->SKUNumber }}</option>@endforeach </select></td>'+
                                '<td style="width:10%"><select id="uom'+m+'" class = "select2 form-control uom" onchange = "uomVal(this)" name = "row['+m+'][uom]"><option selected disabled value="'+value.DefaultUOMId+'">'+value.UomName+'</option></select></td>'+
                                '<td style="width:11%"><input type="number" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity'+m+'" class="quantity form-control numeral-mask" onkeyup="CalculateTotal(this)" value="'+value.Quantity+'" onkeypress="return ValidateNum(event);" ondrop="return false;" onpaste="return false;"/></td>'+
                                '<td style="width:12%"><input type="number" name="row['+m+'][UnitCost]" placeholder="Unit Cost" id="unitcost'+m+'" class="unitcost form-control numeral-mask" onkeyup="CalculateTotal(this)" value="'+value.UnitCost+'" onkeypress="return ValidateNum(event);"/></td>'+
                                '<td style="width:12%"><input type="number" name="row['+m+'][BeforeTaxCost]" id="beforetax'+m+'" class="beforetax form-control numeral-mask" readonly="true" value="'+value.BeforeTaxCost+'" style="font-weight:bold;"/></td>'+
                                '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TaxAmount]" id="taxamounts'+m+'" class="taxamount form-control numeral-mask" readonly="true" value="'+value.TaxAmount+'" style="font-weight:bold;"/></td>'+
                                '<td style="width:12%" class="vatproperty"><input type="number" name="row['+m+'][TotalCost]" id="total'+m+'" class="total form-control numeral-mask" readonly="true" value="'+value.TotalCost+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][Common]" id="common'+m+'" class="common form-control" readonly="true" value="'+value.recdetcommon+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType'+m+'" class="TransactionType form-control" readonly="true" value="Receiving" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][ItemType]" id="ItemType'+m+'" class="ItemType form-control" readonly="true" value="'+value.ItemType+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][StoreId]" id="storeid'+m+'" class="storeid form-control" readonly="true" value="'+value.recdetstoreid+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId'+m+'" class="DefaultUOMId form-control" value="'+value.DefaultUOMId+'" readonly="true" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId'+m+'" class="NewUOMId form-control" readonly="true" value="'+value.NewUOMId+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount'+m+'" class="ConversionAmount form-control" value="'+value.ConversionAmount+'" readonly="true" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity'+m+'" class="ConvertedQuantity form-control" readonly="true" value="'+value.ConvertedQuantity+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][RetailerPrice]" id="RetailerPrice'+m+'" class="RetailerPrice form-control" readonly="true" value="'+value.RetailerPrice+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][Wholeseller]" id="Wholeseller'+m+'" class="Wholeseller form-control" readonly="true" value="'+value.Wholeseller+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][tax]" id="tax'+m+'" class="tax form-control" readonly="true" value="15" style="font-weight:bold;"/></td>'+
                                '<td style="width:3%;text-align:center"><button type="button" class="btn btn-light btn-sm addsernum" style="display:'+vis+';color:#28c76f;background-color:#FFFFFF;border-color:#FFFFFF" onclick="addser(this)" title="Add serial number or expire date for '+value.ItemCode+' ,   '+value.ItemName+'  ,   '+value.SKUNumber+' item!"><i class="fa fa-plus fa-lg" aria-hidden="true"></i></button><button type="button" class="btn btn-light btn-sm remove-tr" style="color:#ea5455;background-color:#FFFFFF;border-color:#FFFFFF"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireSerialNumber]" id="RequireSerialNumber'+m+'" class="RequireSerialNumber form-control" readonly="true" value="'+value.ReSerialNm+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][RequireExpireDate]" id="RequireExpireDate'+m+'" class="RequireExpireDate form-control" readonly="true" value="'+value.ReExpDate+'" style="font-weight:bold;"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][insertedqty]" id="insertedqty'+i+'" class="insertedqty form-control" readonly="true" style="font-weight:bold;" value="'+value.Quantity+'"/></td>'+
                                '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td></tr>'
                            );
                            $("#itemNameSl"+m).select2();
                            $('#numberofItemsLbl').text(j);
                            $('#select2-itemNameSl'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                            $('#select2-uom'+m+'-container').parent().css({"position":"relative","z-index":"2","display":"grid","table-layout":"fixed","width":"100%"});
                        });
                        voucherStatusFn();
                        CalculateGrandTotal();
                    });

                    $('#receivingEditTable').DataTable({
                        destroy: true,
                        processing: true,
                        serverSide: true,
                        paging: false,
                        searching: true,
                        info: false,
                        searchHighlight: true,
                        "order": [
                            [0, "asc"]
                        ],
                        "pagingType": "simple",
                        language: {
                            search: '',
                            searchPlaceholder: "Search here"
                        },
                        "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                            "<'row'<'col-sm-12'tr>>" +
                            "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                        ajax: {
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: '/showrReceivingDetail/' + recIdVar,
                            type: 'DELETE',
                            dataType: "json",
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
                                data: 'id',
                                name: 'id',
                                'visible': false
                            },
                            {
                                data:'DT_RowIndex'
                            },
                            {
                                data: 'HeaderId',
                                name: 'HeaderId',
                                'visible': false
                            },
                            {
                                data: 'ItemCode',
                                name: 'ItemCode'
                            },
                            {
                                data: 'ItemName',
                                name: 'ItemName'
                            },
                            {
                                data: 'SKU',
                                name: 'SKU'
                            },
                            {
                                data: 'UOM',
                                name: 'UOM'
                            },
                            {
                                data: 'Quantity',
                                name: 'Quantity'
                            },
                            {
                                data: 'UnitCost',
                                name: 'UnitCost'
                            },
                            {
                                data: 'BeforeTaxCost',
                                name: 'BeforeTaxCost'
                            },
                            {
                                data: 'TaxAmount',
                                name: 'TaxAmount'
                            },
                            {
                                data: 'TotalCost',
                                name: 'TotalCost'
                            },
                            {
                                data: 'ItemCount',
                                name: 'ItemCount',
                                'visible': false
                            },
                            {
                                data: 'action',
                                name: 'action'
                            }
                        ],
                        "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                            if (aData.Quantity == aData.ItemCount) {
                                for(var i=0;i<=12;i++){
                                    $(nRow).find('td:eq('+i+')').css({"color": "#4CAF50"});
                                }
                            } 
                        }
                    });
                    $("#newreceivingmodaltitles").html("Update Receiving");
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled", false);
                    $("#holdbutton").hide();
                    $("#dynamicTable").show();
                    $("#adds").show();
                    $("#holdEditTable").hide();
                    $("#holdEditDiv").hide();
                    $("#addhold").hide();
                    $("#pricingTable").show();
                    $("#receivingEditTable").hide();
                    $("#receivingEditDiv").hide();
                    $("#addreceiving").hide();
                    $("#printgrvdiv").hide();
                    $('#checkboxVali').val('0');
                }
            });
        }
        //end edit hold modal open

        //start edit hold item modal
        $('body').on('click', '.editHoldItem', function() { 
            var holdItemIdVar = $(this).data('id');
            $('#recId').val(holdItemIdVar);
            var uomname = $(this).data('uom');
            var itemid = "";
            $('#newholdmodal').modal('show');
            $.get("/holditemedit" + '/' + holdItemIdVar, function(data) {
                $('#addHoldItem').selectpicker('val', data.recHoldId.ItemId).trigger('change');
                $('#quantityhold').val(data.recHoldId.Quantity);
                $('#unitcosthold').val(data.recHoldId.UnitCost);
                $('#beforetaxhold').val(data.recHoldId.BeforeTaxCost);
                $('#taxamounthold').val(data.recHoldId.TaxAmount);
                $('#totalcosthold').val(data.recHoldId.TotalCost);
                $('#stId').val(data.recHoldId.StoreId);
                $('#convertedqi').val(data.recHoldId.ConvertedQuantity);
                $('#convertedamnti').val(data.recHoldId.ConversionAmount);
                $('#newuomi').val(data.recHoldId.NewUOMId);
                $('#defaultuomi').val(data.recHoldId.DefaultUOMId);
                $('#editVal').val("1");
                $('#itemidi').val(data.recHoldId.ItemId);
                var newuom = $('#newuomi').val();
                var sid = $("#itemidi").val();
                $("#uoms").empty();
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: 'getUOMS/' + sid,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        if (data.sid) {
                            var options = "<option selected value='" + newuom + "'>" + uomname +
                                "</option>";
                            $("#uoms").append(options);
                            var defname = data['defuom'];
                            var defid = data['defuomid'];
                            var taxper = data['taxpr'];
                            $("#taxpercenti").val(taxper);
                            var option = "<option value='" + defid + "'>" + defname +
                                "</option>";
                            $("#uoms").append(option);
                            var len = data['sid'].length;
                            for (var i = 0; i <= len; i++) {
                                var name = data['sid'][i].ToUnitName;
                                var id = data['sid'][i].ToUomID;
                                var option = "<option value='" + id + "'>" + name + "</option>";
                                $("#uoms").append(option);
                            }

                            $("#uoms").select2();
                        }
                    },
                });
            });
            $('#savenewreceiving').hide();
            $('#savenewhold').show();
        });
        //end edit hold item modal

        //start edit hold item modal
        $('body').on('click', '.editRecDatas', function() {
            $('#savenewreceiving').text("Update");
            var recItemVar = $(this).data('id');
            var uomname = $(this).data('uom');
            var itemid = "";
            $('#recevingedit').val(recItemVar);
            $('#newholdmodal').modal('show');
            $.get("/recitemedit" + '/' + recItemVar, function(data) {
                $('#addHoldItem').selectpicker('val', data.recDataId.ItemId);
                $('#quantityhold').val(data.recDataId.Quantity);
                $('#unitcosthold').val(data.recDataId.UnitCost);
                $('#beforetaxhold').val(data.recDataId.BeforeTaxCost);
                $('#taxamounthold').val(data.recDataId.TaxAmount);
                $('#totalcosthold').val(data.recDataId.TotalCost);
                $('#stId').val(data.recDataId.StoreId);
                $('#convertedqi').val(data.recDataId.ConvertedQuantity);
                $('#convertedamnti').val(data.recDataId.ConversionAmount);
                $('#newuomi').val(data.recDataId.NewUOMId);
                $('#defaultuomi').val(data.recDataId.DefaultUOMId);
                $('#editVal').val("1");
                $('#itemidi').val(data.recDataId.ItemId);
                var newuom = $('#newuomi').val();
                var sid = $("#itemidi").val();
                $("#uoms").empty();
                var registerForm = $("#RegisterRec");
                var formData = registerForm.serialize();
                $.ajax({
                    url: 'getUOMS/' + sid,
                    type: 'DELETE',
                    data: formData,
                    success: function(data) {
                        if (data.sid) {
                            var options = "<option selected value='" + newuom + "'>" + uomname +
                                "</option>";
                            $("#uoms").append(options);
                            var defname = data['defuom'];
                            var defid = data['defuomid'];
                            var taxper = data['taxpr'];
                            $("#taxpercenti").val(taxper);
                            var option = "<option value='" + defid + "'>" + defname +
                                "</option>";
                            $("#uoms").append(option);
                            var len = data['sid'].length;
                            for (var i = 0; i <= len; i++) {
                                var name = data['sid'][i].ToUnitName;
                                var id = data['sid'][i].ToUomID;
                                var option = "<option value='" + id + "'>" + name + "</option>";
                                $("#uoms").append(option);
                            }
                            $("#uoms").select2();
                        }
                    },
                });
            });
            var sid = $('#store').val();
            $('#receivingstoreid').val(sid);
            var hid = $('#receivingId').val();
            $('#receIds').val(hid);
            $('#savenewreceiving').show();
            $('#savenewhold').hide();
        });
        //end edit hold item modal

        //Starts Hold Data Delete Modal With Value 
        $('#holddataremoved').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var modal = $(this)
            modal.find('.modal-body #holddataremove').val(id);
        });
        //End Hold Data Delete Modal With Value

        //Delete Records Starts
        $('#deleteholddata').click(function() {
            var delid = document.forms['deleteholddataform'].elements['holddataremove'].value;
            var deleteForm = $("#deleteholddataform");
            var formData = deleteForm.serialize();
            $.ajax({
                url: '/deleteholddataw/' + delid,
                type: 'DELETE',
                data: formData,
                beforeSend: function() {
                    $('#deleteholddata').text('Deleting...');
                    $('#deleteholddata').prop("disabled", true);
                },
                success: function(data) {
                    $('#deleteholddata').text('Delete');
                    $('#deleteholddata').prop("disabled", false);
                    toastrMessage('success',"Hold Deleted","Success");
                    var oTable = $('#laravel-datatable-crud-hold').dataTable();
                    oTable.fnDraw(false);
                    $('#laravel-datatable-crud-hold').DataTable().ajax.reload();
                    $("#holddataremoved").modal('hide');
                    $('#recId').val("");
                }
            })
        });
        //Delete Records Ends

        //Starts Hold Item Delete Modal With Value 
        $('#holdremovemodal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget)
            var id = button.data('id');
            var hid = button.data('hid');
            var modal = $(this);
            modal.find('.modal-body #holdremoveid').val(id);
            modal.find('.modal-body #holdremoveheaderid').val(hid);
        });
        //End Hold Item Delete Modal With Value

        //Delete Hold Item Records Starts
        $('#deleteholdbtn').click(function() {
            var delid = document.forms['deleteholditemform'].elements['holdremoveid'].value;
            var deleteForm = $("#deleteholditemform");
            var formData = deleteForm.serialize();
            $.ajax({
                url: '/deleteholditemdata/' + delid,
                type: 'DELETE',
                data: formData,
                beforeSend: function() {
                    $('#deleteholdbtn').text('Deleting...');
                    $('#deleteholdbtn').prop("disabled", true);
                },
                success: function(data) {
                    $('#deleteholdbtn').text('Delete');
                    $('#deleteholdbtn').prop("disabled", false);
                    toastrMessage('success',"Deleted","Success");
                    var oTable = $('#holdEditTable').dataTable();
                    oTable.fnDraw(false);
                    $('#holdEditTable').DataTable().ajax.reload();
                    $("#holdremovemodal").modal('hide');
                    $('#recId').val("");
                    $('#numberofItemsLbl').text(data.Totalcount);
                    var len = data.PricingVal.length;
                    for (var i = 0; i <= len; i++) {
                        $('#subtotalLbl').html(numformat(data.PricingVal[i].BeforeTaxCost));
                        $('#taxLbl').html(numformat(data.PricingVal[i].TaxAmount));
                        $('#grandtotalLbl').html(numformat(data.PricingVal[i].TotalCost));
                        $('#subtotali').val(data.PricingVal[i].BeforeTaxCost);
                        $('#taxi').val(data.PricingVal[i].TaxAmount);
                        $('#grandtotali').val(data.PricingVal[i].TotalCost);
                        var stotal = parseFloat($('#subtotali').val());
                        var gtotal = parseFloat($('#grandtotali').val());
                        var withamnt = parseFloat($('#witholdMinAmounti').val());
                        var withprc = parseFloat($('#witholdPercenti').val());
                        if (stotal >= withamnt && withprc > 0) {
                            var st = parseFloat(stotal);
                            var wp = parseFloat(withprc);
                            var tt = 0;
                            var np = 0;
                            tt = (st * wp) / 100;
                            np = parseFloat(gtotal) - tt;
                            $('#witholdingAmntLbl').html((tt.toFixed(2)));
                            $('#witholdingAmntin').val(tt.toFixed(2));
                            $('#netpayLbl').html((np.toFixed(2)));
                            $('#netpayin').val(np.toFixed(2));
                            $("#witholdingTr").show();
                            $("#netpayTr").show();
                        } else if (stotal < withamnt || withprc == 0) {
                            $('#witholdingAmntLbl').html("0");
                            $('#witholdingAmntin').val("0");
                            $('#netpayLbl').html("0");
                            $('#netpayin').val("0");
                            $("#witholdingTr").hide();
                            $("#netpayTr").hide();
                        }
                    }
                }
            })
        });
        //Delete Hold Item Records Ends

        //Starts Receiving Item Delete Modal With Value 
        $('#receivingremovemodal').on('show.bs.modal', function(event) {
            var numofitem = $("#numberofItemsLbl").html();
            $("#numofitemi").val(numofitem);
            var button = $(event.relatedTarget)
            var id = button.data('id');
            var hid = button.data('hid');
            var modal = $(this);
            modal.find('.modal-body #receivingremoveid').val(id);
            modal.find('.modal-body #receivingremoveheaderid').val(hid);

        });
        //End Receiving Item Delete Modal With Value

        //start edit hold item modal
        $('body').on('click', '.deleteRecDatas', function() {
            var numofitem = $("#numberofItemsLbl").html();

            if (parseFloat(numofitem) == 1) {
                toastrMessage('error',"You cant remove all items","Error");
            } else if (parseFloat(numofitem) >= 2) {

                $('#receivingremovemodal').modal('show');
                var button = $(event.relatedTarget)
                var id = button.data('id');
                var hid = button.data('hid');
                var modal = $(this);
                modal.find('.modal-body #receivingremoveid').val(id);
                modal.find('.modal-body #receivingremoveheaderid').val(hid);
            }
        });
        //end edit hold item modal

        //Delete Receiving Item Records Starts
        $('#deletereceivingbtn').click(function() {
            var num = $("#numofitemi").val();
            if (parseFloat(num) == 1) {
                toastrMessage('error',"You cant remove all items","Error");
            } else if (parseFloat(num) >= 2) {
                var delid = document.forms['deletereceivingitemform'].elements['receivingremoveid'].value;
                var deleteForm = $("#deletereceivingitemform");
                var formData = deleteForm.serialize();
                $.ajax({
                    url: '/deletereceivingitemdata/' + delid,
                    type: 'DELETE',
                    data: formData,
                    beforeSend: function() {
                        $('#deletereceivingbtn').text('Deleting...');
                        $('#deletereceivingbtn').prop("disabled", true);
                    },
                    success: function(data) {
                        $('#deletereceivingbtn').text('Delete');
                        $('#deletereceivingbtn').prop("disabled", false);
                        toastrMessage('success',"Deleted","Success");
                        var oTable = $('#receivingEditTable').dataTable();
                        oTable.fnDraw(false);
                        $("#receivingremovemodal").modal('hide');
                        $('#recId').val("");
                        $('#numberofItemsLbl').text(data.Totalcount);
                        var len = data.PricingVal.length;
                        for (var i = 0; i <= len; i++) {
                            $('#subtotalLbl').html(numformat(data.PricingVal[i].BeforeTaxCost));
                            $('#taxLbl').html(numformat(data.PricingVal[i].TaxAmount));
                            $('#grandtotalLbl').html(numformat(data.PricingVal[i].TotalCost));
                            $('#subtotali').val(data.PricingVal[i].BeforeTaxCost);
                            $('#taxi').val(data.PricingVal[i].TaxAmount);
                            $('#grandtotali').val(data.PricingVal[i].TotalCost);
                            var stotal = parseFloat($('#subtotali').val());
                            var gtotal = parseFloat($('#grandtotali').val());
                            var withamnt = parseFloat($('#witholdMinAmounti').val());
                            var withprc = parseFloat($('#witholdPercenti').val());
                            if (stotal >= withamnt && withprc > 0) {
                                var st = parseFloat(stotal);
                                var wp = parseFloat(withprc);
                                var tt = 0;
                                var np = 0;
                                tt = (st * wp) / 100;
                                np = parseFloat(gtotal) - tt;
                                $('#witholdingAmntLbl').html((tt.toFixed(2)));
                                $('#witholdingAmntin').val(tt.toFixed(2));
                                $('#netpayLbl').html((np.toFixed(2)));
                                $('#netpayin').val(np.toFixed(2));
                                $("#witholdingTr").show();
                                $("#netpayTr").show();
                            } else if (stotal < withamnt || withprc == 0) {
                                $('#witholdingAmntLbl').html("0");
                                $('#witholdingAmntin').val("0");
                                $('#netpayLbl').html("0");
                                $('#netpayin').val("0");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                            }
                        }
                    }
                })
            }
        });
        //Delete Receiving Item Records Ends

        //Start Resetting modal add hold
        function closeHoldAddModal() {
            $("#newHoldform")[0].reset();
            $('#addHoldItem').val(null).trigger('change');
            $('#addholdItem-error').html("");
            $('#addHoldQuantity-error').html("");
            $('#addHoldunitCost-error').html("");
            $('#addHoldbeforeTax-error').html("");
            $('#addHoldTaxAmount-error').html("");
            $('#addHoldTotalAmount-error').html("");
            $('#savenewreceiving').hide();
            $('#savenewhold').hide();
            $('#recId').val("");
            $('#recevingedit').val("");
            $('#editVal').val("0");
        }
        //End Resetting modal add hold

        //Start show hold info
        //$(document).on('click', '.DocInfo', function() {
        function DocInfo(recordId,vStatus){
            //var recordId = $(this).data('id');
            $('.infolbls').text("");
            $('#receivinginfomodaltitle').html("Hold Information Detail");
            var visibilitymode=false;
            if(parseInt(vStatus)==1){
                visibilitymode=true;
                $('.vatpropholdinfo').show();
            }
            else if(parseInt(vStatus)==2){
                visibilitymode=false;
                $('.vatpropholdinfo').hide();
                
            }
            alert(parseInt(vStatus));
            $.get("/getWithNumber", function(data) {
                $('#witholdPercenti').val(data.witholdPer);
                $('#infowitholdingTitle').html("Witholding (" + data.witholdPer + "%)");
                $('#witholdMinAmounti').val(data.witholdAmnt);
            });
            $.get("/showHoldData" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    $('#infoDocType').text(data.holdHeader[i].Type);
                    $('#infoDocDocNo').text(data.holdHeader[i].DocumentNumber);
                    $('#infoDocCustomerCategory').text(data.holdHeader[i].CustomerCategory);
                    $('#infoDocCustomerName').text(data.holdHeader[i].CustomerName);
                    $('#infoDocPaymentType').text(data.holdHeader[i].PaymentType);
                    $('#infoVoucherStatus').text(data.holdHeader[i].VoucherStatusName);
                    $('#infoDocVoucherType').text(data.holdHeader[i].VoucherType);
                    $('#infoDocVoucherNumber').text(data.holdHeader[i].VoucherNumber);
                    $('#infoinvoicenumber').text(data.holdHeader[i].InvoiceNumber);
                    $('#infoDocMrcNumber').text(data.holdHeader[i].CustomerMRC);
                    $('#infoDocReceivingStore').text(data.holdHeader[i].StoreName);
                    $('#infoDocPurchaserName').text(data.holdHeader[i].PurchaserName);
                    $('#infoDocDate').text(data.holdHeader[i].TransactionDate);
                    $('#infoDocholdby').text(data.holdHeader[i].Username);
                    $('#infosubtotalLblh').html(numformat(data.holdHeader[i].SubTotal));
                    $('#infotaxLblh').html(numformat(data.holdHeader[i].Tax));
                    $('#infograndtotalLblh').html(numformat(data.holdHeader[i].GrandTotal));
                    $('#infowitholdinglblh').html(numformat(data.holdHeader[i].WitholdAmount));
                    $('#infoNetPayLblh').html((data.holdHeader[i].NetPay));
                    $('#infowitholdingih').val(data.holdHeader[i].WitholdAmount);
                    $('#infoNetPayih').val(data.holdHeader[i].NetPay);
                    $('#infosubtotalih').val(data.holdHeader[i].SubTotal);
                    $('#infotaxih').val(data.holdHeader[i].Tax);
                    $('#infograndtotalih').val(data.holdHeader[i].GrandTotal);
                    $('#infonumberofItemsLblh').text(data.count);
                    $('#infocreateddate').text(data.holdHeader[i].created_at);
                    var stotal = parseFloat($('#infosubtotalih').val());
                    var withamnt = parseFloat($('#witholdMinAmounti').val());
                    var withprc = parseFloat($('#witholdPercenti').val());
                    var cc = $('#infoDocCustomerCategory').text();
                    if (stotal >= withamnt && withprc > 0 && cc != "Foreigner-Supplier" && cc != "Person") {
                        $("#infowitholdingTrh").show();
                        $("#infonetpayTrh").show();
                    } else if (stotal < withamnt || withprc == 0 || cc === "Foreigner-Supplier" || cc ==="Person") {
                        $("#infowitholdingTrh").hide();
                        $("#infonetpayTrh").hide();
                    }

                    var voucherstatus=data.holdHeader[i].VoucherStatus;

                    // if(parseInt(voucherstatus)==1){
                    //     $('.vatpropholdinfo').show();
                    // }
                    // else if(parseInt(voucherstatus)==2){
                    //     $('.vatpropholdinfo').hide();
                    // }
                }
            });
            $('#checkbyth').show();
            $('#checkdateth').show();
            $('#confirmbyth').show();
            $('#confirmdateth').show();
            $('#changetopendingth').show();
            $('#changetopendingdateth').show();
            $('#statusth').show();
            $('#infocheckbytd').show();
            $('#infocheckeddatetd').show();
            $('#infoconfirmbytd').show();
            $('#infoconfirmeddatetd').show();
            $('#infoconchangetopendingtd').show();
            $('#infochangetopendingdatetd').show();
            $('#infostatustd').show();
            $('#editconfirmdocbytr').show();
            $('#editconfirmdocdatetr').show();
            $('#docInfoItem').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                searchHighlight: true,
                "order": [
                    [0, "asc"]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/showholDetail/' + recordId,
                    type: 'DELETE',
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'ItemCode',
                        name: 'ItemCode',
                        width:'10%',
                    },
                    {
                        data: 'ItemName',
                        name: 'ItemName',
                        width:'20%',
                    },
                    {
                        data: 'SKUNumber',
                        name: 'SKUNumber',
                        width:'10%',
                    },
                    {
                        data: 'UOM',
                        name: 'UOM',
                        width:'10%',
                    },
                    {
                        data: 'Quantity',
                        name: 'Quantity',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.','', '')
                    },
                    {
                        data: 'UnitCost',
                        name: 'UnitCost',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    },
                    {
                        data: 'BeforeTaxCost',
                        name: 'BeforeTaxCost',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    },
                    {
                        data: 'TaxAmount',
                        name: 'TaxAmount',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    },
                    {
                        data: 'TotalCost',
                        name: 'TotalCost',
                        width:'10%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    }
                ],
                "columnDefs": [
                    {
                        "targets": [8,9],
                        "visible": visibilitymode,
                    },
                ]
            });
            $("#statustitles").html("");
            $("#docInfoModal").modal('show');
            $(".infoscl").collapse('show');
            $("#docRecInfoItem").hide();
            $("#infoRecDiv").hide();
            $("#docInfoItem").show();
            $("#infoHoldDiv").show();
            $('#changetopending').hide();
            $('#checkreceiving').hide();
            $('#confirmreceiving').hide();
            $('#witholdingSettleTable').hide();
            $('#settledLabelPr').hide();
            $('#notsettledLabelPr').hide();
            //var oTable = $('#docInfoItem').dataTable();
            //oTable.fnDraw(false);
            //$('#docInfoItem').DataTable().ajax.reload();
        }
        //End show hold info

        //Start show receiving doc info
        //$(document).on('click', '.DocRecInfo', function() {
        
        
        
        function DocRecInfo(recordId,vStatus){
            //var recordId = $(this).data('id');
            //var statusval = $(this).data('status');
            $('#receivinginfomodaltitle').html("Receiving Information Detail");
            $("#statusid").val(recordId);
            $("#recordIds").val(recordId);
            var visibilitymode=false;
            if(parseInt(vStatus)==1){
                visibilitymode=true;
                $('.vatpropinfo').show();
            }
            else if(parseInt(vStatus)==2){
                visibilitymode=false;
                $('.vatpropinfo').hide();
            }
            ids = [];
            $('#selectedids').val(ids);
            $('.infolbls').text("");
            $.get("/getWithNumber", function(data) {
                $('#witholdPercenti').val(data.witholdPer);
                $('#infowitholdingTitle').html("Witholding (" + data.witholdPer + "%)");
                $('#witholdMinAmounti').val(data.witholdAmnt);
            });
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    $('#infoDocType').text(data.holdHeader[i].Type);
                    $('#infoDocDocNo').text(data.holdHeader[i].DocumentNumber);
                    $('#infoDocCustomerCategory').text(data.holdHeader[i].CustomerCategory);
                    $('#infoDocCustomerName').text(data.holdHeader[i].CustomerName);
                    $('#infoDocPaymentType').text(data.holdHeader[i].PaymentType);
                    $('#infoVoucherStatus').text(data.holdHeader[i].VoucherStatusName);
                    $('#infoDocVoucherType').text(data.holdHeader[i].VoucherType);
                    $('#infoDocVoucherNumber').text(data.holdHeader[i].VoucherNumber);
                    $('#infoinvoicenumber').text(data.holdHeader[i].InvoiceNumber);
                    $('#infoDocMrcNumber').text(data.holdHeader[i].CustomerMRC);
                    $('#infoDocReceivingStore').text(data.holdHeader[i].StoreName);
                    $('#infoDocPurchaserName').text(data.holdHeader[i].PurchaserName);
                    $('#infoDocDate').text(data.holdHeader[i].TransactionDate);
                    $('#infoDocholdby').text(data.holdHeader[i].Username);
                    $('#infoCheckedBy').text(data.holdHeader[i].CheckedBy);
                    $('#infoCheckeddate').text(data.holdHeader[i].CheckedDate);
                    $('#infoConfirmedby').text(data.holdHeader[i].ConfirmedBy);
                    $('#infoConfirmeddate').text(data.holdHeader[i].ConfirmedDate);
                    $('#infochangetopending').text(data.holdHeader[i].ChangeToPendingBy);
                    $('#infochangetopendingdate').text(data.holdHeader[i].ChangeToPendingDate);
                    $('#infoWitholdReceiptLbl').text(data.holdHeader[i].WitholdReceipt);
                    $('#infovoidreasonlbl').text(data.holdHeader[i].VoidReason);
                    $('#infovoidbylbl').text(data.holdHeader[i].VoidedBy);
                    $('#infovoiddatelbl').text(data.holdHeader[i].VoidedDate);
                    $('#infotinnumberlbl').text(data.holdHeader[i].TinNumber);
                    $('#infovatnumberlbl').text(data.holdHeader[i].VatNumber);
                    $('#witholdreceiptlbl').text("Withold Receipt: " + data.holdHeader[i].WitholdReceipt);
                    $('#infoWitholdSettleBy').text(data.holdHeader[i].WitholdSettledBy);
                    $('#infoWitholdSettleDate').text(data.holdHeader[i].WitholdSettleDate);
                    $('#infoundovoidbylbl').text(data.holdHeader[i].UndoVoidBy);
                    $('#infoundovoiddatelbl').text(data.holdHeader[i].UndoVoidDate);
                    $('#infoeditconfirmeddocby').text(data.holdHeader[i].EditConfirmedBy);
                    $('#infoeditconfirmeddocdate').text(data.holdHeader[i].EditConfirmedDate);
                    $("#statusIds").val(data.holdHeader[i].Status);
                    var checkby=data.holdHeader[i].CheckedBy;
                    var confby=data.holdHeader[i].ConfirmedBy;
                    var changetopen=data.holdHeader[i].ChangeToPendingBy;
                    var witholdvar=data.holdHeader[i].WitholdReceipt;
                    var nstatus=data.holdHeader[i].Status;
                    var ostatus=data.holdHeader[i].StatusOld;
                    var statusvals=data.holdHeader[i].Status;
                    var statusvalsold=data.holdHeader[i].StatusOld;
                    var iswithsettled=data.holdHeader[i].IsWitholdSettle;
                    var editconfirmed=data.holdHeader[i].EditConfirmedBy;
                    var voucherst=data.holdHeader[i].VoucherStatus;
                    
                    // if(parseInt(voucherst)==1){
                    //     $(".vatpropinfo").show();
                    // }
                    // else if(parseInt(voucherst)==2){
                    //     $(".vatpropinfo").hide();
                    // }

                    if(iswithsettled=="Not-Settled"||iswithsettled==null||iswithsettled==""){
                        $('#infowitholdrectr').show();
                        $('#infosettledbytr').show();
                        $('#infosettleddatetr').show();
                    }
                    else if(iswithsettled=="Settled"){
                        $('#infowitholdrectr').show();
                        $('#infosettledbytr').show();
                        $('#infosettleddatetr').show();
                    }
                    if(statusvals==="Pending"){
                        $("#changetopending").hide();
                        $("#checkadjustment").show();
                        $("#confirmadjustment").hide();
                        $("#statustitles").html("<span style='color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e;font-size:16px;'>"+statusvals+"</span>");
                    }
                    else if(statusvals==="Checked"){
                        $("#changetopending").show();
                        $("#checkadjustment").hide();
                        $("#confirmadjustment").show();
                        $("#statustitles").html("<span style='color:#4e73df;font-weight:bold;text-shadow;1px 1px 10px #4e73df;font-size:16px;'>"+statusvals+"</span>");
                    }
                    else if(statusvals==="Confirmed"){
                        $("#changetopending").hide();
                        $("#checkadjustment").hide();
                        $("#confirmadjustment").hide();
                        $("#statustitles").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:16px;'>"+statusvals+"</span>");
                    }
                    else{
                        $("#changetopending").hide();
                        $("#checkadjustment").hide();
                        $("#confirmadjustment").hide();
                        $("#statustitles").html("<span style='color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b;font-size:16px;'>"+statusvals+"("+statusvalsold+")</span>");
                    }

                    $('#infosubtotalLbl').html(numformat(data.holdHeader[i].SubTotal));
                    $('#infotaxLbl').html(numformat(data.holdHeader[i].Tax));
                    $('#infograndtotalLbl').html(numformat(data.holdHeader[i].GrandTotal));
                    $('#infowitholdinglbl').html(numformat(data.holdHeader[i].WitholdAmount));
                    $('#infoNetPayLbl').html(numformat(data.holdHeader[i].NetPay));
                    $('#infotaxi').val(data.holdHeader[i].Tax);
                    $('#infograndtotali').val(data.holdHeader[i].GrandTotal);
                    $('#infowitholdingi').val(data.holdHeader[i].WitholdAmount);
                    $('#infoNetPayi').val(data.holdHeader[i].NetPay);
                    $('#infonumberofItemsLbl').text(data.count);
                    $('#infocreateddate').text(data.holdHeader[i].created_at);
                    $('#infowitholdingTitle').html("Witholding(" + data.holdHeader[i].WitholdPercent +"%)");
                    var trdate = data.holdHeader[i].TransactionDate;
                    var cusId = data.holdHeader[i].CustomerId;
                    var settlementType = data.holdHeader[i].IsWitholdSettle;

                    var stotal = parseFloat($('#infosubtotali').val());
                    var withamnt = data.holdHeader[i].WitholdAmount;
                    var withprc = data.holdHeader[i].WitholdPercent;
                    var cc = $('#infoDocCustomerCategory').text();
                    var st = data.holdHeader[i].Status;
                    var status = data.holdHeader[i].Status;
                    if (parseFloat(withamnt) > 0 && parseFloat(withprc) > 0 && cc != "Foreigner-Supplier" && cc != "Person") {
                        $("#infowitholdingTr").show();
                        $("#infonetpayTr").show();
                    } else if (parseFloat(withamnt) == 0 || parseFloat(withprc) == 0 || cc ==="Foreigner-Supplier" || cc === "Person") {
                        $("#infowitholdingTr").hide();
                        $("#infonetpayTr").hide();
                    }

                    if (st === "Pending") {
                        $('#changetopending').hide();
                        $('#checkreceiving').show();
                        $('#confirmreceiving').hide();
                    } else if (st === "Checked") {
                        $('#changetopending').show();
                        $('#checkreceiving').hide();
                        $('#confirmreceiving').show();
                    } else if (st === "Confirmed") {
                        $('#changetopending').hide();
                        $('#checkreceiving').hide();
                        $('#confirmreceiving').hide();
                    } else if (st === "Void") {
                        $('#changetopending').hide();
                        $('#checkreceiving').hide();
                        $('#confirmreceiving').hide();
                        $('#witholdSettleTable').hide();
                        $('#settledLabelPr').hide();
                        $('#notsettledLabelPr').hide();
                    }
                    var ln = data.pricing.length;
                    for (var i = 0; i <= ln; i++) {
                        var witholdcount = data.getcountRec;
                        var st = data.pricing[i].SubTotal;
                        var withamnt = parseFloat($('#witholdMinAmounti').val());
                        if (parseFloat(st) >= withamnt) {
                            if (status === "Void") {
                                $('#witholdingSettleTable').hide();
                                $('#settledLabelPr').hide();
                                $('#notsettledLabelPr').hide();
                            } else if (status != "Void" && parseFloat(witholdcount) >= 1) {
                                $('#witholdingSettleTable').show();
                            }
                            $('#witholdingTables').DataTable({
                                destroy: true,
                                processing: false,
                                serverSide: false,
                                paging: false,
                                searching: true,
                                info: false,
                                searchHighlight: true,
                                "order": [
                                    [2, "asc"]
                                ],
                                "pagingType": "simple",
                                language: {
                                    search: '',
                                    searchPlaceholder: "Search here"
                                },
                                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                    "<'row'<'col-sm-12'tr>>" +
                                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                                ajax: {
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    url: '/showwitholdDt/' + cusId + '/' + trdate,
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
                                        data:'DT_RowIndex'
                                    },
                                    {
                                        data: 'DocumentNumber',
                                        name: 'DocumentNumber'
                                    },
                                    {
                                        data: 'VoucherNumber',
                                        name: 'VoucherNumber'
                                    },
                                    {
                                        data: 'SubTotal',
                                        name: 'SubTotal',
                                        render: $.fn.dataTable.render.number(',','.',2,'')
                                    },
                                    {
                                        data: 'WitholdReceipt',
                                        name: 'WitholdReceipt',
                                    },
                                    {
                                        data: 'IsSeparatelySettled',
                                        name: 'IsSeparatelySettled',
                                        'visible': false
                                    },
                                    {
                                        data: 'action',
                                        name: 'action'
                                    },
                                ],
                                "columnDefs": [
                                    { "width": "25%", "targets": 6 }
                                ],
                                "fnRowCallback": function(nRow, aData, iDisplayIndex,iDisplayIndexFull) {
                                    if (aData.IsSeparatelySettled == 1) {
                                        for (var i=0;i<=4;i++){
                                            $(nRow).find('td:eq('+i+')').css({"color": "#1cc88a"});
                                        }
                                    }
                                }
                            });
                            var totalval = 0;
                            var totalwithold = 0;
                            totalval = parseFloat(st) * parseFloat(withprc);
                            totalwithold = parseFloat(totalval) / 100;
                            $('#witholdSubtotalLbl').html(numformat(st));
                            $('#witholdAmountLbl').html(numformat(totalwithold.toString().match(/^\d+(?:\.\d{0,2})?/)));
                            $('#witholdAmountLblTitle').html("Withold (" + withprc + "%)");
                            if (settlementType === "Settled") {
                                $('#settledLabel').show();
                                $('#witholdreceiptlbl').hide();
                                $('#notsettledLabel').hide();
                                $('#settledLabelPr').show();
                                $('#notsettledLabelPr').hide();
                            } else {
                                $('#settledLabel').hide();
                                $('#witholdreceiptlbl').hide();
                                $('#notsettledLabel').show();
                                $('#settledLabelPr').hide();
                                $('#notsettledLabelPr').show();
                            }
                            if (status === "Void") {
                                $('#witholdingSettleTable').hide();
                                $('#settledLabelPr').hide();
                                $('#notsettledLabelPr').hide();
                            }
                        } else {
                            $('#witholdingSettleTable').hide();
                        }
                        if (status === "Void") {
                            $('#witholdingSettleTable').hide();
                            $('#settledLabelPr').hide();
                            $('#notsettledLabelPr').hide();
                        }
                    }
                }
            });

            $('#checkbyth').show();
            $('#checkdateth').show();
            $('#confirmbyth').show();
            $('#confirmdateth').show();
            $('#changetopendingth').show();
            $('#changetopendingdateth').show();
            $('#statusth').show();
            $('#infocheckbytd').show();
            $('#infocheckeddatetd').show();
            $('#infoconfirmbytd').show();
            $('#infoconfirmeddatetd').show();
            $('#infoconchangetopendingtd').show();
            $('#infochangetopendingdatetd').show();
            $('#infostatustd').show();

            $('#docRecInfoItem').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                paging: false,
                searching: true,
                info: false,
                searchHighlight: true,
                "order": [
                    [0, "asc"]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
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
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'ItemCode',
                        name: 'ItemCode',
                        width:'10%',
                    },
                    {
                        data: 'ItemName',
                        name: 'ItemName',
                        width:'20%',
                        "render": function ( data, type, row, meta ) {
                            if(row.RequireSerialNumber=="Not-Require" && row.RequireExpireDate=="Not-Require"){
                                return '<div>'+data+'</div>'
                            }
                            else{
                                return '<div><u>'+data+'</u><br/><table><tr><td>Batch#</td><td>Serial#</td><td>ExpiredDate</td><td>ManfacDate</td></tr><tr><td>'+row.BatchNumber+'</td><td>'+row.SerialNumber+'</td><td>'+row.ExpireDate+'</td><td>'+row.ManufactureDate+'</td></tr></table></div>'
                            }
                        } 
                    },
                    {
                        data: 'SKUNumber',
                        name: 'SKUNumber',
                        width:'17%',
                    },
                    {
                        data: 'UOM',
                        name: 'UOM',
                        width:'5%',
                    },
                    {
                        data: 'Quantity',
                        name: 'Quantity',
                        width:'7%',
                        render: $.fn.dataTable.render.number(',', '.',0, '')
                    },
                    {
                        data: 'UnitCost',
                        name: 'UnitCost',
                        width:'10%',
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
                    { data: 'BatchNumber', name: 'BatchNumber','visible': false },
                    { data: 'SerialNumber', name: 'SerialNumber','visible': false },
                    { data: 'ExpireDate', name: 'ExpireDate','visible': false },
                    { data: 'ManufactureDate', name: 'ManufactureDate','visible': false },
                    { data: 'RequireSerialNumber', name: 'RequireSerialNumber','visible': false },  
                    { data: 'RequireExpireDate', name: 'RequireExpireDate','visible': false },           
                ],
                "columnDefs": [
                    {
                        "targets": [8,9],
                        "visible": visibilitymode,
                    },
                ]
            });

            $("#docInfoModal").modal('show');
            $(".infoscl").collapse('show');
            $("#docRecInfoItem").show();
            $("#infoRecDiv").show();
            $("#docInfoItem").hide();
            $("#infoHoldDiv").hide();
            //var oTable = $('#docRecInfoItem').dataTable();
            //oTable.fnDraw(false);
            //$('#laravel-datatable-crud').DataTable().ajax.reload();
        }
        //End show receiving doc info

        //Start show receiving doc info
        //$(document).on('click', '.SettleWihold', function() {
        function SettleWihold(recordId){
            //var recordId = $(this).data('id');
            //var statusval = $(this).data('status');
            $("#statusid").val(recordId);
            $.get("/getWithNumber", function(data) {
                $('#witholdPercentisett').val(data.witholdPer);
                $('#infowitholdingTitlesett').html("Witholding (" + data.witholdPer + "%)");
                $('#witholdMinAmountisett').val(data.witholdAmnt);
            });
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    $('#infoDocType').text(data.holdHeader[i].Type);
                    $('#infoDocDocNo').text(data.holdHeader[i].DocumentNumber);
                    $('#infoDocCustomerCategory').text(data.holdHeader[i].CustomerCategory);
                    $('#infoDocCustomerName').text(data.holdHeader[i].CustomerName);
                    $('#infoDocPaymentType').text(data.holdHeader[i].PaymentType);
                    $('#infoVoucherStatus').text(data.holdHeader[i].VoucherStatusName);
                    $('#infoDocVoucherType').text(data.holdHeader[i].VoucherType);
                    $('#infoDocVoucherNumber').text(data.holdHeader[i].VoucherNumber);
                    $('#infoinvoicenumber').text(data.holdHeader[i].InvoiceNumber);
                    $('#infoDocMrcNumber').text(data.holdHeader[i].CustomerMRC);
                    $('#infoDocReceivingStore').text(data.holdHeader[i].StoreName);
                    $('#infoDocPurchaserName').text(data.holdHeader[i].PurchaserName);
                    $('#infoDocDate').text(data.holdHeader[i].TransactionDate);
                    $('#infoDocholdby').text(data.holdHeader[i].Username);
                    $('#infoCheckedBy').text(data.holdHeader[i].CheckedBy);
                    $('#infoCheckeddate').text(data.holdHeader[i].CheckedDate);
                    $('#infoConfirmedby').text(data.holdHeader[i].ConfirmedBy);
                    $('#infoConfirmeddate').text(data.holdHeader[i].ConfirmedDate);
                    $('#infochangetopending').text(data.holdHeader[i].ChangeToPendingBy);
                    $('#infochangetopendingdate').text(data.holdHeader[i].ChangeToPendingDate);
                    $('#infoStatus').text(data.holdHeader[i].Status);
                    $('#infosubtotalLbl').html(numformat(data.holdHeader[i].SubTotal));
                    $('#infotaxLbl').html(numformat(data.holdHeader[i].Tax));
                    $('#infograndtotalLbl').html(numformat(data.holdHeader[i].GrandTotal));
                    $('#infowitholdinglbl').html(numformat(data.holdHeader[i].WitholdAmount));
                    $('#infoNetPayLbl').html(numformat(data.holdHeader[i].NetPay));
                    $('#infotaxi').val(data.holdHeader[i].Tax);
                    $('#infograndtotali').val(data.holdHeader[i].GrandTotal);
                    $('#infowitholdingi').val(data.holdHeader[i].WitholdAmount);
                    $('#infoNetPayi').val(data.holdHeader[i].NetPay);
                    $('#infonumberofItemsLbl').text(data.count);
                    $('#infocreateddate').text(data.holdHeader[i].created_at);
                    $('#ReceiptNumber').val("");
                    $('#WitholdCustomerId').val(data.holdHeader[i].CustomerId);
                    $('#witholdTransactionDate').val(data.holdHeader[i].TransactionDate);
                    $('#infowitholdingTitle').html("Witholding(" + data.holdHeader[i].WitholdPercent +"%)");
                    $('#witholdSettleInfoTitle').html("Settle Withold for <b>" + data.holdHeader[i]
                        .CustomerName + "</b> on <b>" + data.holdHeader[i].TransactionDate + "</b> date"
                    );
                    var trdate = data.holdHeader[i].TransactionDate;
                    var cusId = data.holdHeader[i].CustomerId;
                    var settlementType = data.holdHeader[i].IsWitholdSettle;
                    var stotal = parseFloat($('#infosubtotali').val());
                    var withamnt = data.holdHeader[i].WitholdAmount;
                    var withprc = data.holdHeader[i].WitholdPercent;
                    var cc = $('#infoDocCustomerCategory').text();
                    var st = data.holdHeader[i].Status;
                    var status = data.holdHeader[i].Status;
                    if (parseFloat(withamnt) > 0 && parseFloat(withprc) > 0 && cc != "Foreigner-Supplier" &&
                        cc != "Person") {
                        $("#infowitholdingTr").show();
                        $("#infonetpayTr").show();
                    } else if (parseFloat(withamnt) == 0 || parseFloat(withprc) == 0 || cc ===
                        "Foreigner-Supplier" || cc === "Person") {
                        $("#infowitholdingTr").hide();
                        $("#infonetpayTr").hide();
                    }
                    var ln = data.pricingsett.length;
                    for (var i = 0; i <= ln; i++) {
                        var st = data.pricingsett[i].SubTotal;
                        var withamnt = parseFloat($('#witholdMinAmountisett').val());
                        if (parseFloat(st) >= withamnt) {

                            $('#witholdTables').DataTable({
                                destroy: true,
                                processing: true,
                                serverSide: true,
                                paging: false,
                                searching: false,
                                info: false,
                                "order": [
                                    [0, "asc"]
                                ],
                                "pagingType": "simple",
                                language: {
                                    search: '',
                                    searchPlaceholder: "Search here"
                                },
                                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                    "<'row'<'col-sm-12'tr>>" +
                                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                                ajax: {
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    url: '/showwitholdDtsep/' + cusId + '/' + trdate,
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
                                        data: 'DocumentNumber',
                                        name: 'DocumentNumber'
                                    },
                                    {
                                        data: 'VoucherNumber',
                                        name: 'VoucherNumber'
                                    },
                                    {
                                        data: 'SubTotal',
                                        name: 'SubTotal'
                                    },
                                ],
                            });
                            var totalval = 0;
                            var totalwithold = 0;
                            totalval = parseFloat(st) * parseFloat(withprc);
                            totalwithold = parseFloat(totalval) / 100;
                            $('#witholdSubtotalLblSett').html(numformat(st));
                            $('#witholdAmountLblSett').html(numformat(totalwithold.toString().match(
                                /^\d+(?:\.\d{0,2})?/)));
                            $('#witholdAmountLblTitleSett').html("Withold (" + withprc + "%)");
                            $('#witholdSettleModal').modal('show');
                            if (settlementType === "Settled") {
                                $('#settledLabelSett').hide();
                                $('#notsettledLabelSett').hide();
                            } else {
                                $('#settledLabelSett').hide();
                                $('#notsettledLabelSett').hide();
                            }
                        } else {
                            toastrMessage('error',"You cant settle on this transaction","Error");
                        }
                    }
                }
            });
        }
        //End show receiving doc info

        //Start open withold settlement
        $('.SettleWiholdBtn').click(function() {
            var recordId = $("#recordIds").val();
            var statusval = $("#statusIds").val();
            var selectedidsVal = $("#selectedids").val();
            if (selectedidsVal === "") {
                toastrMessage('error',"Please select receiving records","Error");
            } else {
                $("#selectedIdsWithold").val(selectedidsVal);
                $("#statusid").val(recordId);
                $.get("/getWithNumber", function(data) {
                    $('#witholdPercentisett').val(data.witholdPer);
                    $('#infowitholdingTitlesett').html("Witholding (" + data.witholdPer + "%)");
                    $('#witholdMinAmountisett').val(data.witholdAmnt);
                });
                $.get("/showRecDataRecSettle" + '/' + recordId + '/' + selectedidsVal, function(data) {
                    var dc = data;
                    var len = data.holdHeader.length;
                    for (var i = 0; i <= len; i++) {
                        $('#infoDocType').text(data.holdHeader[i].Type);
                        $('#infoDocDocNo').text(data.holdHeader[i].DocumentNumber);
                        $('#infoDocCustomerCategory').text(data.holdHeader[i].CustomerCategory);
                        $('#infoDocCustomerName').text(data.holdHeader[i].CustomerName);
                        $('#infoDocPaymentType').text(data.holdHeader[i].PaymentType);
                        $('#infoVoucherStatus').text(data.holdHeader[i].VoucherStatusName);
                        $('#infoDocVoucherType').text(data.holdHeader[i].VoucherType);
                        $('#infoDocVoucherNumber').text(data.holdHeader[i].VoucherNumber);
                        $('#infoinvoicenumber').text(data.holdHeader[i].InvoiceNumber);
                        $('#infoDocMrcNumber').text(data.holdHeader[i].CustomerMRC);
                        $('#infoDocReceivingStore').text(data.holdHeader[i].StoreName);
                        $('#infoDocPurchaserName').text(data.holdHeader[i].PurchaserName);
                        $('#infoDocDate').text(data.holdHeader[i].TransactionDate);
                        $('#infoDocholdby').text(data.holdHeader[i].Username);
                        $('#infoCheckedBy').text(data.holdHeader[i].CheckedBy);
                        $('#infoCheckeddate').text(data.holdHeader[i].CheckedDate);
                        $('#infoConfirmedby').text(data.holdHeader[i].ConfirmedBy);
                        $('#infoConfirmeddate').text(data.holdHeader[i].ConfirmedDate);
                        $('#infochangetopending').text(data.holdHeader[i].ChangeToPendingBy);
                        $('#infochangetopendingdate').text(data.holdHeader[i].ChangeToPendingDate);
                        $('#infoStatus').text(data.holdHeader[i].Status);
                        $('#infosubtotalLbl').html(numformat(data.holdHeader[i].SubTotal));
                        $('#infotaxLbl').html(numformat(data.holdHeader[i].Tax));
                        $('#infograndtotalLbl').html(numformat(data.holdHeader[i].GrandTotal));
                        $('#infowitholdinglbl').html(numformat(data.holdHeader[i].WitholdAmount));
                        $('#infoNetPayLbl').html(numformat(data.holdHeader[i].NetPay));
                        $('#infotaxi').val(data.holdHeader[i].Tax);
                        $('#infograndtotali').val(data.holdHeader[i].GrandTotal);
                        $('#infowitholdingi').val(data.holdHeader[i].WitholdAmount);
                        $('#infoNetPayi').val(data.holdHeader[i].NetPay);
                        $('#infonumberofItemsLbl').text(data.count);
                        $('#infocreateddate').text(data.holdHeader[i].created_at);
                        $('#ReceiptNumber').val("");
                        $('#recSettIds').val(data.holdHeader[i].id);
                        $('#WitholdCustomerId').val(data.holdHeader[i].CustomerId);
                        $('#witholdTransactionDate').val(data.holdHeader[i].TransactionDate);
                        $('#infowitholdingTitle').html("Witholding(" + data.holdHeader[i].WitholdPercent +"%)");
                        $('#witholdSettleInfoTitle').html("Settle Withold for <b>" + data.holdHeader[i]
                            .CustomerName + "</b> on <b>" + data.holdHeader[i].TransactionDate +
                            "</b> date");
                        var trdate = data.holdHeader[i].TransactionDate;
                        var cusId = data.holdHeader[i].CustomerId;
                        var settlementType = data.holdHeader[i].IsWitholdSettle;
                        var stotal = parseFloat($('#infosubtotali').val());
                        var withamnt = data.holdHeader[i].WitholdAmount;
                        var withprc = data.holdHeader[i].WitholdPercent;
                        var cc = $('#infoDocCustomerCategory').text();
                        var st = data.holdHeader[i].Status;
                        var status = data.holdHeader[i].Status;
                        if (parseFloat(withamnt) > 0 && parseFloat(withprc) > 0 && cc !=
                            "Foreigner-Supplier" && cc != "Person") {
                            $("#infowitholdingTr").show();
                            $("#infonetpayTr").show();
                        } else if (parseFloat(withamnt) == 0 || parseFloat(withprc) == 0 || cc ===
                            "Foreigner-Supplier" || cc === "Person") {
                            $("#infowitholdingTr").hide();
                            $("#infonetpayTr").hide();
                        }
                        var ln = data.pricingsett.length;
                        for (var i = 0; i <= ln; i++) {
                            var st = data.allVal[i].SubTotal;
                            var all = data.allVal[i].SubTotal;
                            var diff = data.diffVal[i].SubTotal;

                            var withamnt = parseFloat($('#witholdMinAmountisett').val());
                            if (parseFloat(all) >= withamnt && (parseFloat(diff) >= withamnt || parseFloat(
                                    diff) == 0)) {
                                $('#witholdTables').DataTable({
                                    destroy: true,
                                    processing: true,
                                    serverSide: true,
                                    paging: false,
                                    searching: false,
                                    info: false,
                                    "order": [
                                        [0, "asc"]
                                    ],
                                    "pagingType": "simple",
                                    language: {
                                        search: '',
                                        searchPlaceholder: "Search here"
                                    },
                                    "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                                        "<'row'<'col-sm-12'tr>>" +
                                        "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                                    ajax: {
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                                'content')
                                        },
                                        url: '/showwitholdDtSelected/' + cusId + '/' + trdate +
                                            '/' + selectedidsVal,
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
                                            data: 'DocumentNumber',
                                            name: 'DocumentNumber'
                                        },
                                        {
                                            data: 'VoucherNumber',
                                            name: 'VoucherNumber'
                                        },
                                        {
                                            data: 'SubTotal',
                                            name: 'SubTotal'
                                        },
                                    ],
                                });
                                var totalval = 0;
                                var totalwithold = 0;
                                totalval = parseFloat(st) * parseFloat(withprc);
                                totalwithold = parseFloat(totalval) / 100;
                                $('#witholdSubtotalLblSett').html(numformat(st));
                                $('#witholdAmountLblSett').html(numformat(totalwithold.toString().match(
                                    /^\d+(?:\.\d{0,2})?/)));
                                $('#witholdAmountLblTitleSett').html("Withold (" + withprc + "%)");
                                $('#witholdSettleModal').modal('show');
                                //$('#docInfoModal').modal('hide');
                                if (settlementType === "Settled") {
                                    $('#settledLabelSett').hide();
                                    $('#notsettledLabelSett').hide();
                                } else {
                                    $('#settledLabelSett').hide();
                                    $('#notsettledLabelSett').hide();
                                }
                            } else {
                                toastrMessage('error',"You cant settle on this transaction","Error");
                            }
                        }
                    }
                });
            }
            $('#ReceiptNumber').val("");
        });
        //End open withold settlement

        //Start open withold settlement
        $('.UnSettleWiholdBtn').click(function() {
            var recordId = $("#recordIds").val();
            var statusval = $("#statusIds").val();
            var selectedidsVal = $("#selectedids").val();
            if (selectedidsVal === "") {
                toastrMessage('error',"Please select receiving records","Error");
            } else {
                $('#removeReceiptBtn').text('Remove');
                $('#removeReceiptBtn').prop("disabled", false);
                $("#unsettledid").val(selectedidsVal);
                $("#statusid").val(recordId);
                $.get("/getWithNumber", function(data) {
                    $('#witholdPercentisett').val(data.witholdPer);
                    $('#infowitholdingTitlesett').html("Witholding (" + data.witholdPer + "%)");
                    $('#witholdMinAmountisett').val(data.witholdAmnt);
                });
                $.get("/showRecDataRecUnSettle" + '/' + recordId + '/' + selectedidsVal, function(data) {
                    var dc = data;
                    var len = data.holdHeader.length;
                    for (var i = 0; i <= len; i++) {
                        $('#infoDocType').text(data.holdHeader[i].Type);
                        $('#infoDocDocNo').text(data.holdHeader[i].DocumentNumber);
                        $('#infoDocCustomerCategory').text(data.holdHeader[i].CustomerCategory);
                        $('#infoDocCustomerName').text(data.holdHeader[i].CustomerName);
                        $('#infoDocPaymentType').text(data.holdHeader[i].PaymentType);
                        $('#infoVoucherStatus').text(data.holdHeader[i].VoucherStatusName);
                        $('#infoDocVoucherType').text(data.holdHeader[i].VoucherType);
                        $('#infoDocVoucherNumber').text(data.holdHeader[i].VoucherNumber);
                        $('#infoinvoicenumber').text(data.holdHeader[i].InvoiceNumber);
                        $('#infoDocMrcNumber').text(data.holdHeader[i].CustomerMRC);
                        $('#infoDocReceivingStore').text(data.holdHeader[i].StoreName);
                        $('#infoDocPurchaserName').text(data.holdHeader[i].PurchaserName);
                        $('#infoDocDate').text(data.holdHeader[i].TransactionDate);
                        $('#infoDocholdby').text(data.holdHeader[i].Username);
                        $('#infoCheckedBy').text(data.holdHeader[i].CheckedBy);
                        $('#infoCheckeddate').text(data.holdHeader[i].CheckedDate);
                        $('#infoConfirmedby').text(data.holdHeader[i].ConfirmedBy);
                        $('#infoConfirmeddate').text(data.holdHeader[i].ConfirmedDate);
                        $('#infochangetopending').text(data.holdHeader[i].ChangeToPendingBy);
                        $('#infochangetopendingdate').text(data.holdHeader[i].ChangeToPendingDate);
                        $('#infoStatus').text(data.holdHeader[i].Status);
                        $('#infosubtotalLbl').html(numformat(data.holdHeader[i].SubTotal));
                        $('#infotaxLbl').html(numformat(data.holdHeader[i].Tax));
                        $('#infograndtotalLbl').html(numformat(data.holdHeader[i].GrandTotal));
                        $('#infowitholdinglbl').html(numformat(data.holdHeader[i].WitholdAmount));
                        $('#infoNetPayLbl').html(numformat(data.holdHeader[i].NetPay));
                        $('#infotaxi').val(data.holdHeader[i].Tax);
                        $('#infograndtotali').val(data.holdHeader[i].GrandTotal);
                        $('#infowitholdingi').val(data.holdHeader[i].WitholdAmount);
                        $('#infoNetPayi').val(data.holdHeader[i].NetPay);
                        $('#infonumberofItemsLbl').text(data.count);
                        $('#infocreateddate').text(data.holdHeader[i].created_at);
                        $('#ReceiptNumber').val("");
                        $('#singleUnSettledId').val(data.holdHeader[i].id);
                        $('#UnWitholdCustomerId').val(data.holdHeader[i].CustomerId);
                        $('#UnwitholdTransactionDate').val(data.holdHeader[i].TransactionDate);
                        $('#infowitholdingTitle').html("Witholding(" + data.holdHeader[i].WitholdPercent +"%)");
                        $('#witholdSettleInfoTitle').html("Settle Withold for <b>" + data.holdHeader[i]
                            .CustomerName + "</b> on <b>" + data.holdHeader[i].TransactionDate +
                            "</b> date");
                        var trdate = data.holdHeader[i].TransactionDate;
                        var cusId = data.holdHeader[i].CustomerId;
                        var settlementType = data.holdHeader[i].IsWitholdSettle;
                        var stotal = parseFloat($('#infosubtotali').val());
                        var withamnt = data.holdHeader[i].WitholdAmount;
                        var withprc = data.holdHeader[i].WitholdPercent;
                        var cc = $('#infoDocCustomerCategory').text();
                        var st = data.holdHeader[i].Status;
                        var status = data.holdHeader[i].Status;
                        if (parseFloat(withamnt) > 0 && parseFloat(withprc) > 0 && cc !=
                            "Foreigner-Supplier" && cc != "Person") {
                            $("#infowitholdingTr").show();
                            $("#infonetpayTr").show();
                        } else if (parseFloat(withamnt) == 0 || parseFloat(withprc) == 0 || cc ===
                            "Foreigner-Supplier" || cc === "Person") {
                            $("#infowitholdingTr").hide();
                            $("#infonetpayTr").hide();
                        }
                        var ln = data.pricingsett.length;
                        for (var i = 0; i <= ln; i++) {
                            var st = data.allVal[i].SubTotal;
                            var all = data.allVal[i].SubTotal;
                            var diff = data.diffVal[i].SubTotal;
                            var diffRec = data.diffValReceipt[i].SubTotal;

                            var withamnt = parseFloat($('#witholdMinAmountisett').val());
                            if (parseFloat(all) >= withamnt && (parseFloat(diff) >= withamnt || parseFloat(
                                    diff) == 0) && (parseFloat(diffRec) >= withamnt || parseFloat(
                                    diffRec) == 0)) {
                                var totalval = 0;
                                var totalwithold = 0;
                                totalval = parseFloat(st) * parseFloat(withprc);
                                totalwithold = parseFloat(totalval) / 100;
                                $('#witholdSubtotalLblSett').html(numformat(st));
                                $('#witholdAmountLblSett').html(numformat(totalwithold.toString().match(
                                    /^\d+(?:\.\d{0,2})?/)));
                                $('#witholdAmountLblTitleSett').html("Withold (" + withprc + "%)");
                                $('#showUnsettledModal').modal('show');
                                //$('#docInfoModal').modal('hide');
                                if (settlementType === "Settled") {
                                    $('#settledLabelSett').hide();
                                    $('#notsettledLabelSett').hide();
                                } else {
                                    $('#settledLabelSett').hide();
                                    $('#notsettledLabelSett').hide();
                                }
                            } else {
                                toastrMessage('error',"You cant remove this withold receipt","Error");
                            }
                        }
                    }
                });
            }
        });
        //End open withold settlement

        var ids = [];
        var DT1 = $('#witholdingTables').DataTable();
        $("#example-select-all").on("click", function(e) {
            if ($(this).is(":checked")) {
                var recId = $("#recordIds").val();
                $.get("/showRecDataRec" + '/' + recId, function(data) {
                    var dc = data;
                    var len = data.holdHeader.length;
                    for (var i = 0; i <= len; i++) {
                        var trdate = data.holdHeader[i].TransactionDate;
                        var cusId = data.holdHeader[i].CustomerId;
                        var ln = data.getids.length;
                        for (var i = 0; i <= ln; i++) {
                            var recordId = data.getids[i].id;
                            ids = [];
                            ids.push(recordId);
                            $('#selectedids').val(ids);
                        }
                    }
                });
                $(".settleSeparateCbx").prop("checked", true);
            } else {
                $(".settleSeparateCbx").prop("checked", false);
                ids = [];
                $('#selectedids').val("");
            }
        });

        $(document).on('change', '.settleSeparateCbx', function() {
            var recordId = $(this).data('id');
            var ischecked = $(this).is(":checked");
            if (ischecked) {
                ids.push(recordId);
            } else {
                12
            }
            $('#selectedids').val(ids);
        });
        
        //Start Separate Settlement 
        //$(document).on('click', '.settleSeparate', function() {
        function settleSeparate(recordId){
            //var recordId = $(this).data('id');
            $('#separatesettid').val(recordId);
            $.get("/getWithNumber", function(data) {
                $('#witholdPercentisett').val(data.witholdPer);
                $('#witholdMinAmountisett').val(data.witholdAmnt);
            });
            $.get("/showRecDataRecSep" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var doc = data.holdHeader[i].DocumentNumber;
                    var cus = data.holdHeader[i].CustomerName;
                    var trd = data.holdHeader[i].TransactionDate;
                    $('#witholdSettlementHeader').html("Settle Withold for <b>" + cus + "</b> on <b>" +
                        trd + "</b> and <b>" + doc + "</b>");
                    var ln = data.pricing.length;
                    for (var i = 0; i <= ln; i++) {
                        var wa = $('#witholdMinAmountisett').val();
                        var wp = $('#witholdPercentisett').val();
                        var st = data.pricing[i].SubTotal;
                        var stsingle = data.pricingsingle[i].SubTotal;
                        if ((parseFloat(st) >= parseFloat(wa)) && (parseFloat(stsingle) >= parseFloat(
                                wa))) {
                            var totalval = 0;
                            var totalwithold = 0;
                            totalval = parseFloat(st) * parseFloat(wp);
                            totalwithold = parseFloat(totalval) / 100;
                            $('#witholdsettleLbl').html("Withold Amount : <b>" + numformat(totalwithold.toString().match(/^\d+(?:\.\d{0,2})?/)) + "</b>");
                            $('#separateSettleModal').modal('show');
                        } else if ((parseFloat(st) < parseFloat(wa)) || (parseFloat(stsingle) < parseFloat(wa))) {
                            toastrMessage('error',"You cant settle on this transaction","Error");
                        }
                    }
                }
            });
        }
        //End Separate Settlement

        //Start change to checked
        $('#checkedbtn').click(function(){
            var recordId = $('#checkedid').val();
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var stold = data.holdHeader[i].StatusOld;
                    if (st === "Confirmed") {
                        toastrMessage('error',"Receiving already confirmed","Error");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Void") {
                        toastrMessage('error',"Receiving already voided","Error");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Checked") {
                        toastrMessage('error',"Receiving already checked","Error");
                        $("#receivingcheckmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Pending") {
                        var registerForm = $("#checkreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/checkStatus',
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#checkedbtn').text('Checking...');
                                $('#checkedbtn').prop("disabled", true);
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
                                if(data.valerror)
                                {
                                    var singleVal='';
                                    var loopedVal='';
                                    var len=data['valerror'].length;
                                    for(var i=0;i<=len;i++) 
                                    {  
                                        var count=data.countedval;
                                        var inc=i+1;
                                        singleVal=(data['countItems'][i].ItemName);
                                        loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                        $('#checkedbtn').text('Check Receiving');
                                        $('#checkedbtn').prop( "disabled", false );
                                        toastrMessage('error',"Please insert serial number, batch number or expire date for "+count+"  Items"+loopedVal,"Error");
                                        $("#receivingcheckmodal").modal('hide');
                                    }    
                                }
                                if (data.success) {
                                    $('#checkedbtn').text('Check Receiving');
                                    toastrMessage('success',"Receiving checked","Success");
                                    $("#changetopending").show();
                                    $("#confirmreceiving").show();
                                    $("#checkreceiving").hide();
                                    var today = new Date();
                                    var currentdate=moment(today,"YYYY-MM-DD").format('YYYY-MM-DD');
                                    var un=$("#usernamelbl").val();
                                    $("#infoCheckedBy").html(un);
                                    $("#infoCheckeddate").html(currentdate);
                                    $("#statustitles").html("<span style='color:#4e73df;font-weight:bold;text-shadow;1px 1px 10px #4e73df;font-size:16px;'>Checked</span>");
                                    $("#receivingcheckmodal").modal('hide');
                                    //$("#docInfoModal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                }
                            },
                        });
                    }
                }
            });
        });
        //End change to checked

        //Start change to pending
        $('#pendingbtn').click(function(){  
            var recordId = $('#pendingid').val();
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var stold = data.holdHeader[i].StatusOld;
                    if (st === "Confirmed") {
                        toastrMessage('error',"Receiving already confirmed","Error");
                        $("#receivingpendingmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Void") {
                        toastrMessage('error',"Receiving already voided","Error");
                        $("#receivingpendingmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Pending") {
                        toastrMessage('error',"Receiving already pending status","Error");
                        $("#receivingpendingmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Checked") {
                        var registerForm = $("#pendingreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/pendingStatus',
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
                                $('#pendingbtn').text('Changing...');
                                $('#pendingbtn').prop("disabled", true);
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
                                if (data.success) {
                                    $('#pendingbtn').text('Change to Pending');
                                    toastrMessage('success',"Receiving is changed to pending","Success");
                                    $("#changetopending").hide();
                                    $("#confirmreceiving").hide();
                                    $("#checkreceiving").show();
                                    var today = new Date();
                                    var currentdate=moment(today,"YYYY-MM-DD").format('YYYY-MM-DD');
                                    var un=$("#usernamelbl").val();
                                    $("#infochangetopending").html(un);
                                    $("#infochangetopendingdate").html(currentdate);
                                    $("#statustitles").html("<span style='color:#f6c23e;font-weight:bold;text-shadow;1px 1px 10px #f6c23e;font-size:16px;'>Pending</span>");
                                    $("#receivingpendingmodal").modal('hide');
                                    //$("#docInfoModal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                }
                            },
                        });
                    }
                }
            });
        });
        //End change to pending

        //hide receiving btn starts
        $('#hiderecbtn').click(function(){ 
            $('#hiderecbtn').prop("disabled", true);
            var recordId = $('#hiderecid').val();
            var registerForm = $("#hidereceivingform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/hideReceiving',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#hiderecbtn').text('Hiding...');
                    $('#hiderecbtn').prop("disabled", true);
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
                    if (data.success) {
                        $('#hiderecbtn').text('Hide Receiving');
                        toastrMessage('success',"Successful","Success");
                        $("#hidereceivingmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                },
            });
        });
        //Hide receiving btn ends

        //show receiving btn starts
        $('#showrecbtn').click(function(){
            $('#showrecbtn').prop("disabled", true);
            var recordId = $('#showrecid').val();
            var registerForm = $("#showreceivingform");
            var formData = registerForm.serialize();
            $.ajax({
                url: '/showReceiving',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#showrecbtn').text('Showing...');
                    $('#showrecbtn').prop("disabled", true);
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
                    if (data.success) {
                        $('#showrecbtn').text('Show Receiving');
                        toastrMessage('success',"Successful","Success");
                        $("#showreceivingmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                },
            });
        });
        //show receiving btn ends

        //Start change to confirm
        $('#confirmbtn').click(function(){ 
            $('#confirmbtn').prop("disabled", true);
            var recordId = $('#confirmid').val();
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var stold = data.holdHeader[i].StatusOld;
                    if (st === "Confirmed") {
                        toastrMessage('error',"Receiving already confirmed","Error");
                        $("#receivingconfirmedmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Void") {
                        toastrMessage('error',"Receiving already voided","Error");
                        $("#receivingconfirmedmodal").modal('hide');
                        $("#docInfoModal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    } else if (st === "Checked") {
                        $('#confirmbtn').prop("disabled", true);
                        var registerForm = $("#confirmedreceivingform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/confirmStatus',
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
                                $('#confirmbtn').text('Confirming...');
                                $('#confirmbtn').prop("disabled", true);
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
                                if(data.valerror)
                                {
                                    var singleVal='';
                                    var loopedVal='';
                                    var len=data['valerror'].length;
                                    for(var i=0;i<=len;i++) 
                                    {  
                                        var count=data.countedval;
                                        var inc=i+1;
                                        singleVal=(data['countItems'][i].ItemName);
                                        loopedVal=loopedVal+"</br>"+inc+" ) "+singleVal;
                                        $('#confirmbtn').text('Confirm Receiving');
                                        $('#confirmbtn').prop( "disabled", false );
                                        toastrMessage('error',"Please insert serial number, batch number or expire date for "+count+"  Items"+loopedVal,"Error");
                                        $("#receivingconfirmedmodal").modal('hide');
                                    }    
                                }
                                if (data.success) {
                                    $('#confirmbtn').text('Confirm Receiving');
                                    toastrMessage('success',"Receiving confirmed","Success");
                                    $("#receivingconfirmedmodal").modal('hide');
                                    $("#docInfoModal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                }
                            },
                        });
                    }
                }
            });
        });
        //End change to confirm

        //Start Void Modal With Value 
        function voidlnbtn(recordId){
            //var recordId = $(this).data('id');
            $('.Reason').val("");
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var fiscalyearcurr=data.fyear;
                var fyearstrs=data.fyearstr;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var fyearrec = data.holdHeader[i].fiscalyear;
                    if (st === "Void") {
                        toastrMessage('error',"Receiving already voided","Error");
                        $("#voidreasonmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }else if(parseFloat(fyearrec)!=parseFloat(fyearstrs)){
                        toastrMessage('error',"You cant void a closed fiscal year transaction","Error");
                        $("#voidreasonmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                    else{
                        $("#voidid").val(recordId);
                        $('#vstatus').val(st);
                        $('#voidbtn').prop("disabled", false);
                        $('#voidbtn').text("Void");
                        $("#voidreasonmodal").modal('show');
                    }
                }
            });
        }

        // $('#voidreasonmodal').on('show.bs.modal', function(event) {
        //     var button = $(event.relatedTarget);
        //     var id = button.data('id');
        //     var statusval = button.data('status');
        //     var modal = $(this);
        //     modal.find('.modal-body #voidid').val(id);
        //     modal.find('.modal-body #vstatus').val(statusval);
        //     $('#voidbtn').prop("disabled", false);
        // });
        //End Void Modal With Value 

        //Start void
        $('#voidbtn').click(function(){    
            var recordId = $('#voidid').val();
            var fiscalyearcurr="";
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                fiscalyearcurr=data.fyear;
                var fyearstrs=data.fyearstr;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var fyearrec = data.holdHeader[i].fiscalyear;
                    if (st === "Void") {
                        toastrMessage('error',"Receiving already voided","Error");
                        $("#voidreasonmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        $("#voidreasonform")[0].reset();
                    }else if(parseFloat(fyearrec)!=parseFloat(fyearstrs)){
                        toastrMessage('error',"You cant void a closed fiscal year transaction","Error");
                        $("#voidreasonmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        $("#voidreasonform")[0].reset();
                    }else if (st === "Confirmed") {
                        var registerForm = $("#voidreasonform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/voidReceiving',
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#voidbtn').text('Voiding...');
                                $('#voidbtn').prop("disabled", true);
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
                                if (data.valerror) {
                                    var singleVal = '';
                                    var singleValTemp = '';
                                    var loopedVal = '';
                                    var len = data['valerror'].length;
                                    for (var i = 0; i <= len; i++) {
                                        var count = data.countedval;
                                        var inc = i + 1;
                                        singleVal = (data['countItems'][i].Name);
                                        loopedVal = loopedVal + "</br>" + inc + " ) " + singleVal+"</br>";
                                        $('#voidbtn').text('Void');
                                        $('#voidbtn').prop("disabled", false);
                                        toastrMessage('error',"You cant void <b>" + count +"</b> item(s) because item(s) have transaction" + loopedVal,"Error");
                                        $("#voidreasonmodal").modal('hide');
                                        var oTable = $('#laravel-datatable-crud').dataTable();
                                        oTable.fnDraw(false);
                                        $("#voidreasonform")[0].reset();
                                    }
                                }
                                if (data.errors) {
                                    if (data.errors.Reason) {
                                        $('#void-error').html(data.errors.Reason[0]);
                                    }
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('error',"Check your inputs","Error");
                                }
                                if (data.success) {
                                    $('#voidbtn').text('Void');
                                    toastrMessage('success',"Receiving voided","Success");
                                    $("#voidreasonmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                    $("#voidreasonform")[0].reset();
                                }
                            },
                        });
                    } else {
                        var registerForm = $("#voidreasonform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/voidRec',
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#voidbtn').text('Voiding...');
                                $('#voidbtn').prop("disabled", true);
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
                                if (data.errors) {
                                    if (data.errors.Reason) {
                                        $('#void-error').html(data.errors.Reason[0]);
                                    }
                                    $('#voidbtn').text('Void');
                                    $('#voidbtn').prop("disabled", false);
                                    toastrMessage('error',"Check your inputs","Error");
                                }
                                if (data.success) {
                                    $('#voidbtn').text('Void');
                                    toastrMessage('success',"Receiving voided","Success");
                                    $("#voidreasonmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                    $("#voidreasonform")[0].reset();
                                }
                            },
                        });
                    }
                }
            });
        });
        //End void

        //Start undo void Modal With Value 
        // $('#undovoidmodal').on('show.bs.modal', function(event) {
        //     var button = $(event.relatedTarget);
        //     var id = button.data('id');
        //     var status = button.data('status');
        //     var ostatus = button.data('ostatus');
        //     var modal = $(this);
        //     modal.find('.modal-body #undovoidid').val(id);
        //     modal.find('.modal-body #ustatus').val(status);
        //     modal.find('.modal-body #oldstatus').val(ostatus);
        //     $('#undovoidbtn').prop("disabled", false);
        // });
        //End undo void Modal With Value 

        //Start Void Modal With Value 
        function undovoidlnbtn(recordId){
            //var recordId = $(this).data('id');
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var fiscalyearcurr=data.fyear;
                var fyearstrs=data.fyearstr;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var fyearrec = data.holdHeader[i].fiscalyear;
                    if (st != "Void") {
                        toastrMessage('error',"Receiving should be void","Error");
                        $("#undovoidmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }else if(parseFloat(fyearrec)!=parseFloat(fyearstrs)){
                        toastrMessage('error',"You cant undo void a closed fiscal year transaction","Error");
                        $("#undovoidmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                    }
                    else{
                        $('#undovoidid').val(recordId);
                        $('#ustatus').val(st);
                        $('#undovoidbtn').prop("disabled", false);
                        $('#undovoidbtn').text("Undo Void");
                        $("#undovoidmodal").modal('show');
                    }
                }
            });
        }

        //Start undo void
        $('#undovoidbtn').click(function(){
            $('#undovoidbtn').prop("disabled", true);
            var statusVal = $("#ustatus").val();
            var oldstatusVal = $("#oldstatus").val();
            var recordId = $('#undovoidid').val();
            $.get("/showRecDataRec" + '/' + recordId, function(data) {
                var dc = data;
                var len = data.holdHeader.length;
                for (var i = 0; i <= len; i++) {
                    var st = data.holdHeader[i].Status;
                    var stold = data.holdHeader[i].StatusOld;
                    if (st === "Void" && stold === "Confirmed") {
                        var registerForm = $("#undovoidform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/undoVoid',
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#undovoidbtn').text('Changing...');
                                $('#undovoidbtn').prop("disabled", true);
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
                                if(data.undoerror)
                                {
                                    $('#undovoidbtn').text('Undo Void');
                                    toastrMessage('error',"This doc/fs number is taken by another transaction","Error");
                                    $("#undovoidmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                    $("#undovoidform")[0].reset();
                                }
                                if (data.success) {
                                    $('#undovoidbtn').text('Undo Void');
                                    toastrMessage('success',"Undo void successful","Success");
                                    $("#undovoidmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                    $("#undovoidform")[0].reset();
                                }
                            },
                        });
                    } else if (st == "Void" && stold != "Confirmed") {
                        var registerForm = $("#undovoidform");
                        var formData = registerForm.serialize();
                        $.ajax({
                            url: '/undoVd',
                            type: 'POST',
                            data: formData,
                            beforeSend: function() {
                                $('#undovoidbtn').text('Changing...');
                                $('#undovoidbtn').prop("disabled", true);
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
                                if(data.undoerror)
                                {
                                    $('#undovoidbtn').text('Undo Void');
                                    toastrMessage('error',"This doc/fs number is taken by another transaction","Error");
                                    $("#undovoidmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                    $("#undovoidform")[0].reset();
                                }
                                if (data.success) 
                                {
                                    $('#undovoidbtn').text('Undo Void');
                                    toastrMessage('success',"Undo void successful","Success");
                                    $("#undovoidmodal").modal('hide');
                                    var oTable = $('#laravel-datatable-crud').dataTable();
                                    oTable.fnDraw(false);
                                }
                            },
                        });
                    } else if (st != "Void") {
                        toastrMessage('error',"Receiving should be void","Error");
                        $("#undovoidmodal").modal('hide');
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        $("#undovoidform")[0].reset();
                    }
                }
            });
        });
        //End undo void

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
        $('body').on('click', '.printRecAttachment', function() {
            var id = $(this).data('id');
            var link = $(this).data('link');
            window.open(link, 'GRV', 'width=1200,height=800,scrollbars=yes');
        });
        //End Print Attachment

        function getheaderId() {
            var hid = $('#tid').val();
            $('#itid').val(hid);
            var sid = $('#store').val();
            $('#stId').val(sid);
            $('#savenewreceiving').hide();
            $('#savenewhold').show();
        }

        function getCheckInfoConf() {
            var stid = $('#statusid').val();
            $('#checkedid').val(stid);
            $('#receivingcheckmodal').modal('show');
            $('#checkedbtn').prop("disabled", false);
        }

        function getPendingInfoConf() {
            var stid = $('#statusid').val();
            $('#pendingid').val(stid);
            $('#receivingpendingmodal').modal('show');
            $('#pendingbtn').prop("disabled", false);
        }

        function getConfirmInfoConf() {
            var stid = $('#statusid').val();
            $('#confirmid').val(stid);
            $('#receivingconfirmedmodal').modal('show');
            $('#confirmbtn').prop("disabled", false);
        }

        function getReceivingHeader() {
            var hid = $('#receivingId').val();
            $('#receivingidinput').val(hid);
            $('#receIds').val(hid);
            var sid = $('#store').val();
            $('#receivingstoreid').val(sid);
            $('#savenewreceiving').show();
            $('#savenewhold').hide();
            $('#savenewreceiving').text("Add");
        }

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
            var voucherst=$('#VoucherStatus').val();
            if(parseInt(voucherst)==1){
               $('.invprop').show(); 
               $('.vatproperty').show();
               $('#invdatelbl').html("Invoice Date");
               $('#beforeAfterTax').html("Before Tax");
               $('#subGrandTotalLbl').html("Sub Total");
            }
            else if(parseInt(voucherst)==2){
                $('.invprop').hide();
                $('.vatproperty').hide();
                $('#invdatelbl').html("Purchase Date");
                $('#beforeAfterTax').html("Total Cost");
                $('#subGrandTotalLbl').html("Grand Total");
            }
            $('.invtypeval').val("");
            $('.errlblclass').html("");
            $('#voucherType').val(null).select2
            ({
                placeholder: "Select Voucher Type here",
                minimumResultsForSearch: -1
            });
            $('#MrcNumber').val(null).trigger('change').select2
            ({
                placeholder: "Select MRC # here",
            });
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
        // $(document).ready(function() {
        //     $('input[type=text]').on('keyup', function() {
        //         updateTextView($(this));
        //     });
        // });

    $('#brand').on('change', function () 
    {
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

    $('#fiscalyear').on('change', function() {
            var fy="0";
            var fyear = $('#fiscalyear').val();
            if(fyear.length==0){
                fy="0";
            }
            else{
                fy=fyear;
            }
            var table=$('#laravel-datatable-crud').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                searchHighlight: true,
                "order": [
                    [0, "desc"]
                ],
                "pagingType": "simple",
                "lengthMenu": [50,100],
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                scrollY:'55vh',
                scrollX: true,
                scrollCollapse: true,
                "dom": "<'row'<'col-lg-3 col-md-10 col-xs-1'f><'col-lg-2 col-md-2 col-xs-12'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-4'i><'col-sm-12 col-md-5'><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/receivingtablefy/'+fy,
                    type: 'DELETE',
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
                        data: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'DocumentNumber'
                    },
                    {
                        data: 'CustomerCategory'
                    },
                    {
                        data: 'CustomerName'
                    },
                    {
                        data: 'TIN'
                    },
                    {
                        data: 'PaymentType'
                    },
                    {
                        data: 'StoreName'
                    },
                    {
                        data: 'VoucherType'
                    },
                    {
                        data: 'CustomerMRC'
                    },
                    {
                        data: 'VoucherNumber'
                    },
                    {
                        data: 'InvoiceNumber'
                    },
                    {
                        data: 'TransactionDate'
                    },
                    {
                        data: 'Status'
                    },
                    {
                        data: 'action'
                    }
                ],

                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    if (aData.Status == "Pending") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#f6c23e",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #f6c23e"
                        });
                    } else if (aData.Status == "Checked") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#4e73df",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #4e73df"
                        });
                    } else if (aData.Status == "Confirmed") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#1cc88a",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #1cc88a"
                        });
                    } else if (aData.Status == "Void"||aData.Status == "Void(Pending)"||aData.Status == "Void(Checked)"||aData.Status == "Void(Confirmed)") {
                        $(nRow).find('td:eq(12)').css({
                            "color": "#e74a3b",
                            "font-weight": "bold",
                            "text-shadow": "1px 1px 10px #e74a3b"
                        });
                    }
                },
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });
            
            var htable=$('#laravel-datatable-crud-hold').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                searchHighlight: true,
                "order": [
                    [0, "desc"]
                ],
                "pagingType": "simple",
                "lengthMenu": [50,100],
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
                    url: '/holdtablefy/'+fy,
                    type: 'DELETE',
                    dataType: "json",
                    },

                columns: [{
                        data: 'id',
                        name: 'id',
                        'visible': false
                    },
                    {
                        data:'DT_RowIndex'
                    },
                    {
                        data: 'DocumentNumber',
                        name: 'DocumentNumber'
                    },
                    {
                        data: 'CustomerCategory',
                        name: 'CustomerCategory'
                    },
                    {
                        data: 'CustomerName',
                        name: 'CustomerName'
                    },
                    {
                        data: 'TIN',
                        name: 'TIN'
                    },
                    {
                        data: 'PaymentType',
                        name: 'PaymentType'
                    },
                    {
                        data: 'StoreName',
                        name: 'StoreName'
                    },
                    {
                        data: 'VoucherType',
                        name: 'VoucherType'
                    },
                    {
                        data: 'CustomerMRC',
                        name: 'CustomerMRC'
                    },
                    {
                        data: 'VoucherNumber',
                        name: 'VoucherNumber'
                    },
                    {
                        data: 'InvoiceNumber',
                        name: 'InvoiceNumber'
                    },
                    {
                        data: 'TransactionDate',
                        name: 'TransactionDate'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],
                fixedHeader: {
                    header: true,
                    headerOffset: $('.header-navbar').outerHeight(),
                },
            });
            
            var oTable = $('#laravel-datatable-crud').dataTable(); 
            oTable.fnDraw(false);
            var iTable = $('#laravel-datatable-crud-hold').dataTable(); 
            iTable.fnDraw(false);
        });

        function refreshbothtbl(){
            var oTable = $('#laravel-datatable-crud').dataTable(); 
            oTable.fnDraw(false);
            var iTable = $('#laravel-datatable-crud-hold').dataTable(); 
            iTable.fnDraw(false);
        }

        function closeInfoModal() 
        {
            var oTable = $('#laravel-datatable-crud').dataTable(); 
            oTable.fnDraw(false);
        }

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
