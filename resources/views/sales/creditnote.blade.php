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
                                <h3 class="card-title">Credit Note
                                    <input type="hidden" name="currentdate" id="currentdate" class="form-control"
                                        value="{{ $todayDate }}" readonly />
                                        <input type="hidden" name="salesorderistoabove" id="salesorderistoabove" class="form-control"
                                        value="{{ $isabove }}" readonly />
                                        <input type="hidden" name="costType" id="costType" class="form-control" value="{{ $cosetype }}"  readonly/>
                                        <input type="hidden" name="taxallow" id="taxallow" class="form-control" value="{{ $taxallow }}"  readonly/>
                                        <input type="hidden" name="taxdefault" id="taxdefault" class="form-control" value="{{ $taxdefault }}"  readonly/>
                                        @php
                                            $hasPermissiontaxable = auth()->user()->can('Creditnote-isTaxable');
                                            $hasPriceChangePermission = auth()->user()->can('Creditnote-Price-Change');
                                            $isTaxable = ($taxallow ?? '') === 'Allow';
                                        @endphp
                                    <button type="button"
                                        class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm"
                                        onclick="refreshmaintables()"><i data-feather="refresh-cw"></i></button>
                                </h3>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12">
                                        <label strong style="font-size: 12px;font-weight:bold;">Fiscal Year</label>
                                        <select class="select2 form-control" name="fiscalyear" id="fiscalyear">
                                            @foreach ($fiscalyears as $fiscalyears)
                                                <option value="{{ $fiscalyears->FiscalYear }}">
                                                    {{ $fiscalyears->Monthrange }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-12">
                                        <label strong style="font-size: 12px;font-weight:bold;">Station</label>
                                        <select data-column="6" class="selectpicker form-control filter-select"
                                            data-live-search="true" data-selected-text-format="count"
                                            data-actions-box="true" data-count-selected-text="Pos ({0})"
                                            data-live-search-placeholder="search shop" title="Select shop" multiple>
                                            @foreach ($storeSrc1 as $store)
                                                <option value="{{ $store->StoreName }}">{{ $store->StoreName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-12">
                            </div>
                            <div class="col-xl-5 col-lg-12">
                            </div>
                            @can('Creditnote-View')
                                <div class="col-xl-12 col-lg-12">
                                <ul class="nav nav-tabs justify-content-center" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab-center" data-toggle="tab" href="#home-center" aria-controls="home-center" role="tab" aria-selected="true">Credit Note</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="service-tab-center" data-toggle="tab" href="#service-center" aria-controls="service-center" role="tab" aria-selected="false" onclick="creditorsval()">Creditors</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="home-center" aria-labelledby="home-tab-center" role="tabpanel">
                                            <div class="card-datatable">
                                                <div style="width:98%; margin-left:1%" class="" id="table-block">
                                                    <table id="creditnotedatatables"
                                                        class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                                        style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">#</th>
                                                                <th rowspan="2" style="text-align: center;">Credit Note#</th>
                                                                <th rowspan="2" style="text-align: center;">Reference</th>
                                                                <th colspan="2" style="text-align: center;">Customer</th>
                                                                <th rowspan="2" style="text-align: center;">Station</th>
                                                                <th rowspan="2" style="text-align: center;">Prepare Date</th>
                                                                <th rowspan="2" style="text-align: center;">Due Date</th>
                                                                <th rowspan="2">Net Pay</th>
                                                                <th rowspan="2">Status</th>
                                                                <th rowspan="2">Action</th>
                                                            </tr>
                                                            <tr style="text-align: center;">
                                                                <th>Name</th>
                                                                <th>TIN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="service-center" aria-labelledby="service-tab-center" role="tabpanel">
                                                <div style="width:98%; margin-left:1%;">
                                                    <div>
                                                        <table id="creditorsdatatables" class="display table-bordered table-striped table-hover dt-responsive" style="width: 100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Customer Code</th>
                                                                    <th>Customer Name</th>
                                                                    <th>TIN</th>
                                                                    <th>Prepare Date</th>
                                                                    <th>Due Date</th>
                                                                    <th>Amount</th>
                                                                    <th>Action</th>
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
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- here we have add modals -->
    <div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalScrollableTitleadd" data-backdrop="static" aria-hidden="true"
        style="overflow-y: scroll;">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <form id="salesorderegisterform">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalScrollableTitleadd">Sales Order</h5>
                        <div class="row">
                            <div style="text-align: right;" id="statusdisplay"></div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body" id="card-block">
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-6 col-lg-12">
                                    <fieldset class="fset">
                                        <legend>Basic Information</legend>
                                        <div class="row">
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Reference <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control form-control-lg" name="reference"
                                                    id="reference" data-placeholder="Select Reference">
                                                    <option selected disabled value=""></option>
                                                    <option value="Direct">Direct</option>
                                                    <option value="Sales Order">Sales Order</option>
                                                    <option value="Proforma">Proforma</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="reference-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear" id="supplierduv">
                                                <label strong style="font-size: 14px;">Customer <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control form-control-lg selectclass"
                                                    name="supplier" id="supplier" data-placeholder="Select Customer">
                                                    @foreach ($customer as $key)
                                                        <option value="{{ $key->id }}" withold="{{ $key->Witholding }}" vat="{{ $key->VatType }}" defaultprice="{{ $key->DefaultPrice }}">
                                                            {{ $key->Name }},{{ $key->TinNumber }},{{ $key->PhoneNumber }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="supplier-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Station <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control form-control-lg selectclass"
                                                    name="directwarehouse" id="directwarehouse"
                                                    data-placeholder="Select station">
                                                    <option selected disabled value=""></option>
                                                    @foreach ($stores as $key)
                                                        <option value="{{ $key->id }}">{{ $key->Name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="directwarehouse-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Prepare Date <b
                                                        style="color:red;">*</b></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="preparedate" id="preparedate"
                                                        class="form-control flatpickr-basic flatpickr-input active"
                                                        placeholder="YYYY-MM-DD" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-4 col-lg-12 errorclear">
                                                <label for="basicInputFile">Upload</label>
                                                <input type="file" class="form-control-file" name="pdf"
                                                    id="pdf" />
                                                <input type="hidden" class="form-control" name="filaname"
                                                    id="filename" readonly />
                                                <input type="hidden" class="form-control" name="filepath"
                                                    id="filepath" readonly />
                                                <span class="text-danger">
                                                    <strong id="pdf-error" class="rmerror"></strong>
                                                </span>
                                                <button type="button" id="slipdocumentlinkbtn" class="btn btn-flat-info waves-effect slipdocumentlinkbtn">
                                                    <span id="slipdocumentlinkbtntext"></span>
                                                    <i class="fa-sharp fa-solid fa-x removecontract" style="color: #f03000;"></i>
                                                </button>
                                            </div>
                                            <div class="col-xl-6 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Memo</label>
                                                <div class="input-group input-group-merge">
                                                    <textarea class="form-control" id="memo" placeholder="Write memo here" name="memo"></textarea>
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="memo-error"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <!-- start of item Row -->
                                </div>
                                <div class="col-xl-6 col-lg-12">
                                    <fieldset class="fset">
                                        <legend>Other Information</legend>
                                        <div class="divider divider-info">
                                                <div class="divider-text" id="dividertext"><b>Due Date </b></div>
                                            </div>
                                        <div class="row">
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Days <b
                                                        style="color:red;">*</b></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="number" class="touchspin-color" name="priceValidity"
                                                        id="priceValidity" value="0"
                                                        data-bts-button-down-class="btn btn-dark"
                                                        data-bts-button-up-class="btn btn-dark" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="priceValidity-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Date <b
                                                        style="color:red;">*</b></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="expiredate" id="expiredate"
                                                        class="form-control flatpickr-basic flatpickr-input active"
                                                        placeholder="YYYY-MM-DD" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="expiredate-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                            </div>
                                            <div class="col-xl-3 col-lg-12" style="display: none;">
                                                <label strong style="font-size: 14px;" id="docfslabel">Item <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control" name="hiddenitem" id="hiddenitem">
                                                    <option selected disabled value=""></option>
                                                    @foreach ($item as $key)
                                                        <option title="{{ $key->Type }}" value="{{ $key->id }}">
                                                            {{ $key->Code }} , {{ $key->Name }} ,
                                                            {{ $key->SKUNumber }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-xl-3 col-lg-12" style="display: none;">
                                                <label strong style="font-size: 14px;" id="docfslabel">UOM <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control" name="hiddenuom" id="hiddenuom">
                                                    <option selected disabled value=""></option>
                                                    @foreach ($uom as $key)
                                                        <option title="{{ $key->Name }}" value="{{ $key->id }}">
                                                            {{ $key->Name }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="divider divider-info">
                                            <div class="divider-text" id="dividertext"><b>Shipment Information </b></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Contact Person </label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="contactPerson" id="contactPerson"
                                                        class="form-control" placeholder="Contact Person" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Phone</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="number" name="phone" id="phone"
                                                        class="form-control" placeholder="Phone" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                                <label strong style="font-size: 14px;">Address</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="address" id="address"
                                                        class="form-control" placeholder="Enter Address" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row" id="itemrow">
                                <div class="col-xl-12 col-lg-12" id="productdiv">
                                    <div class="divider divider-info">
                                        <div class="divider-text" id="dividertext">Goods</div>
                                    </div>
                                    <div style="width:98%; margin-left:1%;">
                                        <div class="table-responsive scroll scrdiv">
                                            <table id="goodsdynamictables" class="rtable mb-1" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Item Name</th>
                                                        <th>UOM</th>
                                                        <th>Qty.On Hand</th>
                                                        <th>Qty</th>
                                                        <th>Price Type</th>
                                                        <th>Unit Price</th>
                                                        <th>Total Price</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4"
                                                            style="text-align:left;background-color: #FFFFFF;border:none;padding:0px;">
                                                            <button type="button" name="goodadds" id="goodadds"
                                                                class="btn btn-success btn-sm"><i
                                                                    data-feather='plus'></i>Add</button>
                                                        </th>
                                                        <th colspan="1" style="text-align: right;">Total</th>
                                                        <th id="qtytotal" class="lbl"></th>
                                                        <th id="unitpricetotal" class="lbl"></th>
                                                        <th id="goodpricetotal" class="lbl"></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end of Item Row -->
                            <div class="row">
                                <div class="col-xl-9 col-lg-12">
                                </div>
                                <div class="col-xl-3 col-lg-12">
                                    <table style="width:100%;" id="directpricetable" class="rtable">
                                        <tr>
                                            <td style="text-align: right; width:50%;"><label strong
                                                    style="font-size: 16px;">Sub Total</label></td>
                                            <td style="text-align: center; width:50%;"><label id="directsubtotalLbl"
                                                    class="lbl" strong
                                                    style="font-size: 16px; font-weight: bold;"></label></td>
                                        </tr>
                                        <tr id="directtaxtr" style="display: none;">
                                            <td style="text-align: right;"><label strong
                                                    style="font-size: 16px;">Tax(15%)</label></td>
                                            <td style="text-align: center;"><label id="directtaxLbl" strong
                                                    style="font-size: 16px; font-weight: bold;" class="lbl"></label>
                                            </td>
                                        </tr>
                                        <tr id="directgrandtotaltr" style="display: none;">
                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Grand
                                                    Total</label></td>
                                            <td style="text-align: center;"><label id="directgrandtotalLbl" strong
                                                    style="font-size: 16px; font-weight: bold;" class="lbl"></label>
                                            </td>
                                        </tr>
                                        <tr id="directwitholdingTr" style="display: none;">
                                            <td style="text-align: right;"><label id="directwithodingTitleLbl" strong
                                                    style="font-size: 16px;">Withold(2%)</label></td>
                                            <td style="text-align: center;">
                                                <label id="directwitholdingAmntLbl" class="formattedNum lbl" strong
                                                    style="font-size: 16px; font-weight: bold;"></label>
                                            </td>
                                        </tr>
                                        <tr id="directvatTr" style="display: none;">
                                            <td style="text-align: right;"><label id="vatTitleLbl" strong
                                                    style="font-size: 16px;">Vat</label></td>
                                            <td style="text-align: center;">
                                                <label id="vatAmntLbl" class="formattedNum lbl" strong
                                                    style="font-size: 16px; font-weight: bold;"></label>
                                            </td>
                                        </tr>
                                        <tr id="directnetpayTr" style="display: none;">
                                            <td style="text-align: right;"><label strong style="font-size: 16px;">Net
                                                    Pay</label></td>
                                            <td style="text-align: center;">
                                                <label id="directnetpayLbl" class="formattedNum lbl" strong
                                                    style="font-size: 16px; font-weight: bold;"></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: right;"><label strong style="font-size: 16px;">No. of
                                                    Items</label></td>
                                            <td style="text-align: center;"><label id="directnumberofItemsLbl" class="lbl" strong
                                                    style="font-size: 16px; font-weight: bold;">0</label></td>
                                        </tr>
                                        <tr id="hidewitholdTr">
                                            <td colspan="3" style="text-align: center;">
                                                <div class="demo-inline-spacing">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="directcustomCheck1"/>
                                                        <label class="custom-control-label" for="directcustomCheck1">Taxable</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" placeholder="salesorderid" class="form-control" name="salesorderid" id="salesorderid" readonly />
                        <input type="hidden" placeholder="documentnumber" class="form-control" name="documentnumber" id="documentnumber" readonly />
                        <input type="hidden" placeholder="sub total" class="form-control" name="directsubtotali" id="directsubtotali" readonly />
                        <input type="hidden" placeholder="tax" class="form-control" name="directtaxi" id="directtaxi" readonly />
                        <input type="hidden" placeholder="grand Total" class="form-control" name="directgrandtotali" id="directgrandtotali" readonly />
                        <input type="hidden" placeholder="withold" class="form-control" name="directwitholdingAmntin" id="directwitholdingAmntin" readonly />
                        <input type="hidden" placeholder="Vat" class="form-control" name="directvatAmntin" id="directvatAmntin" readonly />
                        <input type="hidden" placeholder="net pay" class="form-control" name="directnetpayin" id="directnetpayin" readonly />
                        <input type="hidden" placeholder="is taxable" class="form-control" name="directistaxable" id="directistaxable" readonly />
                    </div>
                    <div class="modal-footer">
                        @can('Creditnote-Add')
                            <button id="savebutton" type="submit" class="btn btn-outline-dark"><i id="savedicon"
                                    class="fa-sharp fa-solid fa-floppy-disk"></i> <span>Save</span></button>
                        @endcan
                        <button id="closebutton" type="button" class="btn btn-outline-danger" data-dismiss="modal"><i
                                class="fa-regular fa-xmark"></i> Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- end of add modals -->
    <div class="modal fade" id="docInfoModal" tabindex="-1" aria-labelledby="exampleModalScrollableTitle"
        aria-hidden="true" data-backdrop="static" style="display: none;">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalScrollableTitle">Credit Note Information</h5>
                    <div class="row">
                        <div style="text-align: right;" id="infoStatus"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="refreshmaintables();">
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
                                        <div class="card-header" id="headingOne" data-toggle="collapse" role="button"
                                            data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            <span class="lead collapse-title">Credite Note Details</span>
                                            <span id="" style="font-size:16px;"></span>
                                        </div>
                                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                                            data-parent="#accordionExample">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-12" id="directsalesorderinformationdiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Sales order information</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <table class="table-responsive">
                                                                    <tr>
                                                                        <td><label strong
                                                                                style="font-size: 12px;">Reference:
                                                                            </label></td>
                                                                        <td><b><label id="inforefernce" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Credit
                                                                                Order #
                                                                                : </label></td>
                                                                        <td><b><label id="infosalesorder" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Prepare
                                                                                Date: </label></td>
                                                                        <td><b><label id="infopreparedate" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none;">
                                                                        <td><label strong style="font-size: 12px;">Expire
                                                                                Date: </label></td>
                                                                        <td><b><label id="infoexpiredate" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="infodirect">
                                                                        <td><label strong style="font-size: 12px;">Station:
                                                                            </label></td>
                                                                        <td><b><label id="infowarehouse" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="infodirect">
                                                                        <td><label strong style="font-size: 12px;">Validity
                                                                                Days</label></td>
                                                                        <td><b><label id="infovaliditydays" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-12" id="directsupplyinformationdiv" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Customer Information</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <table class="table-responsive">
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">ID:
                                                                            </label></td>
                                                                        <td><b><label id="infosuppid" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Name:
                                                                            </label></td>
                                                                        <td><b><label id="infsupname" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">TIN:
                                                                            </label></td>
                                                                        <td><b><label id="infosupptin" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <div class="divider divider-secondary crnoteclass">
                                                                    <div class="divider-text"><b>Shipment Information</b>
                                                                    </div>
                                                                </div>
                                                                <table class="table-responsive crnoteclass">
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Contact
                                                                                Person:
                                                                            </label></td>
                                                                        <td><b><label id="infocontactperson" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Phone:
                                                                            </label></td>
                                                                        <td><b><label id="infocontactphone" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Address:
                                                                            </label></td>
                                                                        <td><b><label id="infocontactaddress" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <div class="divider divider-secondary crnoteclass">
                                                                    <div class="divider-text"><b>Memo</b></div>
                                                                </div>
                                                                <table class="table-responsive crnoteclass">
                                                                    <tr>
                                                                        <td><label id="purchaseorderinfomemo"
                                                                                class="purchaseorderinfomemo" strong
                                                                                style="font-size: 12px;"></label></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-12 creditorsclass" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Credit Note(Sales)</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <table style="width: 100%">
                                                                    <tr>
                                                                        <td style="text-align: center;"><label id="totalcrntlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                        <td style="text-align: center;"><label id="totalcrntlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                        <td style="text-align: center;"><label id="totaloutlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td id="crsaleslblnp" style="text-align: center;">Credit Note(Net Pay)</td>
                                                                        <td style="text-align: center;">Credit Note (Issued)</td>
                                                                        <td style="text-align: center;">Outstanding</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-12 creditorsclass" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Debit Note(Purchase)</h6>
                                                            </div>
                                                            <table style="width: 100%">
                                                                <tr>
                                                                    <td style="text-align: center;"><label id="totalcrpurlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                    <td style="text-align: center;"><label id="totalstpurlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                    <td style="text-align: center;"><label id="totaloutpurlbl" strong style="font-weight:bold;font-size:20px;">0.00</label></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="text-align: center;">Credit Purchase</td>
                                                                    <td style="text-align: center;">Settled Amount</td>
                                                                    <td style="text-align: center;">Outstanding Amount</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-12" id="directattacheddocumentdiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Attached Document</h6>
                                                            </div>
                                                            <div class="card-body scroll scrdiv" style="height:18rem;">
                                                                <iframe src="" id="pdfviewer" width="100%"
                                                                    height="400px"></iframe>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3" id="directactiondiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;height:20rem">
                                                        <h5>Actions</h5>
                                                        <div class="scroll scrdiv">
                                                            <ul class="timeline" id="ulist" style="height:19rem;">
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divider divider-info">
                                <div class="divider-text directdivider">Goods</div>
                            </div>
                            <div class="col-xl-12 col-lg-12">
                                <div class="table-responsive">
                                    <div id="directcommuditylistdatabledivinfo" class="scroll scrdiv">
                                        <div class="directgoodsinfodatatablesdiv">
                                            <table id="directgoodsinfodatatables"
                                                class="display table-bordered table-striped table-hover dt-responsive mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Item Code</th>
                                                        <th>Item Name</th>
                                                        <th>Barcode</th>
                                                        <th>UOM</th>
                                                        <th>QTY.</th>
                                                        <th>Price-Type</th>
                                                        <th>Unit Price</th>
                                                        <th>Total</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="5" style="text-align: right;">Total</th>
                                                        <th id="infoqtytotal"></th>
                                                        <th></th>
                                                        <th id="infounitpreicetotal"></th>
                                                        <th id="infototal"></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-9 col-lg-12"></div>
                                            <div class="col-xl-3 col-lg-12 mt-1">
                                                <table style="width:100%;" id="directinfopricetable" class="rtable">
                                                    <tr>
                                                        <td style="text-align: right; width:50%;"><label strong
                                                                style="font-size: 16px;">Sub Total</label></td>
                                                        <td style="text-align: center; width:50%;"><label
                                                                id="directinfosubtotalLbl" strong
                                                                style="font-size: 16px; font-weight: bold;"></label></td>
                                                    </tr>
                                                    <tr id="supplierinfotaxtr" style="display: visible;">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Tax(15%)</label></td>
                                                        <td style="text-align: center;"><label id="directinfotaxLbl"
                                                                strong style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="supplierinforandtotaltr" style="display: visible;">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Grand Total</label></td>
                                                        <td style="text-align: center;"><label
                                                                id="directinfograndtotalLbl" strong
                                                                style="font-size: 16px; font-weight: bold;"></label></td>
                                                    </tr>
                                                    <tr id="visibleinfowitholdingTr">
                                                        <td style="text-align: right;"><label id="withodingTitleLbl"
                                                                strong style="font-size: 16px;">Withold(2%)</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="directinfowitholdingAmntLbl" class="formattedNum"
                                                                strong style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="directinfovatTr" style="display: none;">
                                                        <td style="text-align: right;"><label id="supplierinfovatTitleLbl"
                                                                strong style="font-size: 16px;">Vat</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="directinfovatAmntLbl" class="formattedNum" strong
                                                                style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="directinfonetpayTr">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Net Pay</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="directinfonetpayLbl" class="formattedNum" strong
                                                                style="font-size: 16px; font-weight: bold;"
                                                                class="lbl"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">No. of Items</label></td>
                                                        <td style="text-align: center;"><label
                                                                id="directinfonumberofItemsLbl" strong
                                                                style="font-size: 16px; font-weight: bold;">0</label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="scroll scrdiv" id="creditorsdatatablesdiv">
                                        <div style="width:98%; margin-left:1%" class="" id="table-block">
                                            <table id="creditorsdatatablespercustomer"
                                                class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                                style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Credit Note#</th>
                                                        <th>Reference</th>
                                                        <th>Station</th>
                                                        <th>Prepared Date</th>
                                                        <th>Due Date</th>
                                                        <th>Sub Total</th>
                                                        <th>Tax(15%)</th>
                                                        <th>Grand Total</th>
                                                        <th>Withold Deduction(2%)</th>
                                                        <th>Vat Deduction</th>
                                                        <th>Net Pay</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                                <tfoot>
                                                <tr>
                                                    <tr>
                                                        <th colspan="6" style="text-align: right;">Total</th>
                                                        <th id="totalsubtotal"></th>
                                                        <th id="totaltax"></th>
                                                        <th id="totalgrandtotal"></th>
                                                        <th id="totalwithol"></th>
                                                        <th id="totalvat"></th>
                                                        <th id="totalnetpay"></th>
                                                    </tr>
                                            </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="col-xl-12 col-lg-12" id="directfooter">
                        <div class="row">
                            <input type="hidden" placeholder="" class="form-control" name="recordIds" id="recordIds"
                                readonly="true" />
                            <input type="hidden" placeholder="" class="form-control" name="storehidden"
                                id="storehidden" readonly="true" />
                            <div class="col-xl-6 col-lg-12">
                                @can('Creditnote-Edit')
                                    <button type="button" id="poeditbutton" class="btn btn-outline-dark"><i
                                            class="fa-sharp fa-solid fa-pen"></i> Edit</button>
                                    <button type="button" id="salesorderextendbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-sharp fa-solid fa-forward"></i> Extend</button>
                                @endcan
                                @can('Creditnote-Void')
                                    <button type="button" id="povoidbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-xmark"></i> Void</button>
                                    <button type="button" id="poundovoidbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-undo"></i> Undo Void</button>
                                @endcan
                                @can('Creditnote-Reject')
                                    <button type="button" id="poundorejectbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-undo"></i> Undo Reject</button>
                                    <button type="button" id="porejectbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-xmark"></i> Reject</button>
                                @endcan
                                <button type="button" id="poprintbutton" class="btn btn-outline-dark"><i
                                        data-feather="printer" class="mr-25"></i>Print</button>
                            </div>
                            <div class="col-xl-6 col-lg-12" style="text-align:right;">
                                @can('Creditnote-Pending')
                                    <button type="button" id="pobacktodraft" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Back To Draft</button>
                                    <button type="button" id="popending" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Chage To Pending</button>
                                @endcan
                                @can('Creditnote-Verify')
                                    <button type="button" id="pobacktopending" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Back To Pending</button>
                                    <button type="button" id="poverify" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Verify</button>
                                @endcan
                                @can('Creditnote-Approve')
                                    <button type="button" id="poapproved" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Approve</button>
                                @endcan
                                <button id="closebutton" type="button" class="btn btn-outline-danger"
                                    data-dismiss="modal" onclick="refreshmaintables();"><i
                                        class="fa-regular fa-xmark"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of doc info modals -->
    <!-- start of void modals  -->
    <div class="modal fade text-left" id="povoidmodal" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="povoidform">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="povoidid" id="povoidid"
                                readonly="true">
                            <input type="hidden" placeholder="" class="form-control" name="voidtype" id="povoidtype"
                                readonly="true">
                        </div>
                    </div>
                    <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                        <textarea class="form-control" id="voidreason" placeholder="Write Reason here" name="Reason"
                            onkeyup="clearvoiderror();"></textarea>
                        <span class="text-danger">
                            <strong id="voidreason-error"></strong>
                        </span>
                    </div>
                    <div class="modal-footer">
                        <button id="povoidbutton" type="button" class="btn btn-outline-dark"><i
                                class="fa-solid fa-trash"></i> <span>Void</span></button>
                        <button id="closebutton" type="button" class="btn btn-outline-danger" data-dismiss="modal"
                            onclick="clearvoiderror();"><i class="fa-regular fa-xmark"></i> Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end of void modals  -->

    <div class="modal fade text-left" id="proformaextendmodal" data-keyboard="false" data-backdrop="static"
        tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Extend Sales Order</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="proformaextendform">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="proformaextendid"
                                id="proformaextendid" readonly="true">
                        </div>
                        <div class="row">
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                <label strong style="font-size: 14px;">Extend Days</label>
                                <div class="input-group input-group-merge">
                                    <input type="number" class="touchspin-color" name="extendDays" id="extendDays"
                                        value="0" data-bts-button-down-class="btn btn-dark"
                                        data-bts-button-up-class="btn btn-dark" />
                                </div>
                                <span class="text-danger">
                                    <strong id="extendDays-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                <label strong style="font-size: 14px;">Due Date </label>
                                <div class="input-group ">
                                    <input type="text" name="oldExpireDate" id="oldExpireDate" class="form-control"
                                        placeholder="Due Date" readonly />
                                </div>
                                <span class="text-danger">
                                    <strong id="oldExpireDate-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                <label strong style="font-size: 14px;">Extended Day </label>
                                <div class="input-group ">
                                    <input type="text" name="extendExpireDate" id="extendExpireDate"
                                        class="form-control" placeholder="Due Date" readonly />
                                </div>
                                <span class="text-danger">
                                    <strong id="extendExpireDate-error"></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="proformaextendbutton" type="button" class="btn btn-outline-dark"><i
                                class="fa-sharp fa-solid fa-forward"></i> Extend</button>
                        <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal"
                            onclick="removeextendstatuserror();">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal modal-slide-in event-sidebar fade" id="pdfViewerModal" data-keyboard="false"
        data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 50%;">
            <div class="modal-content p-0 h-100 d-flex flex-column">
                <div class="modal-header">
                    <h5 class="modal-title">Attached File</h5>
                    <div class="row">
                        <div style="text-align: right;" id="poinfoStatus"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body flex-grow-1 pb-sm-0 pb-3 p-0 d-flex">
                    <div class="col-xl-12 p-0 d-flex flex-column" id="docinfo-block">
                        <div class="col-xl-12 col-lg-12 p-0 flex-grow-1">
                            <iframe id="pdfFrame" src="" width="100%" height="100%" style="border:none; min-height: 100%;"></iframe>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<div class="modal modal-slide-in event-sidebar fade" id="creditnotedocInfoModal" data-keyboard="false"
        data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true"
        style="overflow-y:scroll;">
        <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 90%;">
            <div class="modal-content p-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalScrollableTitle">Credit Note Information</h5>
                    <div class="row">
                        <div style="text-align: right;" id="poinfoStatus"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scroll scrdiv">
                    <form id="holdInfo">
                        @csrf
                        <div class="col-xl-12" id="docinfo-block">
                            <div class="card collapse-icon">
                                <div class="collapse-default" id="accordionExample">
                                    <div class="card">
                                        <div class="card-header" id="headingOne" data-toggle="collapse" role="button"
                                            data-target="#creditnotecollapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            <span class="lead collapse-title">Credite Note Details</span>
                                            <span id="" style="font-size:16px;"></span>
                                        </div>
                                        <div id="creditnotecollapseOne" class="collapse" aria-labelledby="headingOne"
                                            data-parent="#accordionExample">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-12" id="directsalesorderinformationdiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Sales order information</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <table class="table-responsive">
                                                                    <tr>
                                                                        <td><label strong
                                                                                style="font-size: 12px;">Reference:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinforefernce" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Credit
                                                                                Order #
                                                                                : </label></td>
                                                                        <td><b><label id="crdtorsinfosalesorder" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Prepare
                                                                                Date: </label></td>
                                                                        <td><b><label id="crdtorsinfopreparedate" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none;">
                                                                        <td><label strong style="font-size: 12px;">Expire
                                                                                Date: </label></td>
                                                                        <td><b><label id="crdtorsinfoexpiredate" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="crdtorsinfodirect">
                                                                        <td><label strong style="font-size: 12px;">Station:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfowarehouse" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="crdtorsinfodirect">
                                                                        <td><label strong style="font-size: 12px;">Validity
                                                                                Days</label></td>
                                                                        <td><b><label id="infovaliditydays" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Customer Information</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <table class="table-responsive">
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">ID:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfosuppid" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Name:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfsupname" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">TIN:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfosupptin" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <div class="divider divider-secondary crdtorscrnoteclass">
                                                                    <div class="divider-text"><b>Shipment Information</b>
                                                                    </div>
                                                                </div>
                                                                <table class="table-responsive crdtorscrnoteclass">
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Contact
                                                                                Person:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfocontactperson" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Phone:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfocontactphone" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Address:
                                                                            </label></td>
                                                                        <td><b><label id="crdtorsinfocontactaddress" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <div class="divider divider-secondary crdtorscrnoteclass">
                                                                    <div class="divider-text"><b>Memo</b></div>
                                                                </div>
                                                                <table class="table-responsive crdtorscrnoteclass">
                                                                    <tr>
                                                                        <td><label id="crdtorspurchaseorderinfomemo"
                                                                                class="purchaseorderinfomemo" strong
                                                                                style="font-size: 12px;"></label></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-12" id="crdtorsdirectattacheddocumentdiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Attached Document</h6>
                                                            </div>
                                                            <div class="card-body scroll scrdiv" style="height:18rem;">
                                                                <iframe src="" id="crdtorspdfviewer" width="100%"
                                                                    height="400px"></iframe>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3" id="crdtorsdirectactiondiv"
                                                        style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;height:20rem">
                                                        <h5>Actions</h5>
                                                        <div class="scroll scrdiv">
                                                            <ul class="timeline" id="crdtorsulist" style="height:19rem;">
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divider divider-info">
                                <div class="divider-text directdivider">Goods</div>
                            </div>
                            <div class="col-xl-12 col-lg-12">
                                <div class="table-responsive">
                                    <div id="crdtorsdirectcommuditylistdatabledivinfo" class="scroll scrdiv">
                                        <div class="crdtorsdirectgoodsinfodatatablesdiv">
                                            <table id="crdtorsdirectgoodsinfodatatables"
                                                class="display table-bordered table-striped table-hover dt-responsive mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Item Code</th>
                                                        <th>Item Name</th>
                                                        <th>Barcode</th>
                                                        <th>UOM</th>
                                                        <th>QTY.</th>
                                                        <th>Price-Type</th>
                                                        <th>Unit Price</th>
                                                        <th>Total</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="5" style="text-align: right;">Total</th>
                                                        <th id="crdtorscinfoqtytotal"></th>
                                                        <th></th>
                                                        <th id="crdtorsinfounitpreicetotal"></th>
                                                        <th id="crdtorsinfototal"></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="col-xl-9 col-lg-12"></div>
                                            <div class="col-xl-3 col-lg-12 mt-1">
                                                <table style="width:100%;" id="crdtorsdirectinfopricetable" class="rtable">
                                                    <tr>
                                                        <td style="text-align: right; width:50%;"><label strong
                                                                style="font-size: 16px;">Sub Total</label></td>
                                                        <td style="text-align: center; width:50%;"><label
                                                                id="crdtorsdirectinfosubtotalLbl" strong
                                                                style="font-size: 16px; font-weight: bold;"></label></td>
                                                    </tr>
                                                    <tr id="crdtorssupplierinfotaxtr" style="display: visible;">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Tax(15%)</label></td>
                                                        <td style="text-align: center;"><label id="crdtorsdirectinfotaxLbl"
                                                                strong style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="crdtorssupplierinforandtotaltr" style="display: visible;">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Grand Total</label></td>
                                                        <td style="text-align: center;"><label
                                                                id="crdtorsdirectinfograndtotalLbl" strong
                                                                style="font-size: 16px; font-weight: bold;"></label></td>
                                                    </tr>
                                                    <tr id="crdtorsvisibleinfowitholdingTr">
                                                        <td style="text-align: right;"><label id="crdtorswithodingTitleLbl"
                                                                strong style="font-size: 16px;">Withold(2%)</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="crdtorsdirectinfowitholdingAmntLbl" class="formattedNum"
                                                                strong style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="crdtorsdirectinfovatTr" style="display: none;">
                                                        <td style="text-align: right;"><label id="supplierinfovatTitleLbl"
                                                                strong style="font-size: 16px;">Vat</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="crdtorsdirectinfovatAmntLbl" class="formattedNum" strong
                                                                style="font-size: 16px; font-weight: bold;"></label>
                                                        </td>
                                                    </tr>
                                                    <tr id="crdtorsdirectinfonetpayTr">
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">Net Pay</label></td>
                                                        <td style="text-align: center;">
                                                            <label id="crdtorsdirectinfonetpayLbl" class="formattedNum" strong
                                                                style="font-size: 16px; font-weight: bold;"
                                                                class="lbl"></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right;"><label strong
                                                                style="font-size: 16px;">No. of Items</label></td>
                                                        <td style="text-align: center;"><label
                                                                id="crdtorsdirectinfonumberofItemsLbl" strong
                                                                style="font-size: 16px; font-weight: bold;">0</label></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal to add new user Ends-->
    <div class="modal modal-slide-in event-sidebar fade" id="modals-slide-in" data-keyboard="false"
        data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true"
        style="overflow-y:scroll;">
        <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 50%;">
            <div class="modal-content p-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalScrollableTitle">Stock Balance</h5>
                    <div class="row">
                        <div style="text-align: right;" id="poinfoStatus"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="refreshmaintables();">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body flex-grow-1 pb-sm-0 pb-3 scroll scrdiv">
                    <form id="stockbalanceholdInfo">
                        @csrf
                        <div class="col-xl-12" id="docinfo-block">
                            <div class="col-xl-12 col-lg-12">
                                <div class="table-responsive">
                                        <div class="table-responsive mb-2 mt-2">
                                            <table class="display table-bordered table-striped table-hover mb-0 w-100">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th colspan="3" style="text-align: center;">Item</th>
                                                        <th colspan="2" style="text-align: center;">Measurement</th>
                                                        <th colspan="2" style="text-align: center;">Price</th>
                                                        <th colspan="2" style="text-align: center;">Ws</th>
                                                        <th rowspan="2" class="d-none">Max Cost</th>
                                                    </tr>
                                                    <tr style="text-align: center;">
                                                        <th>Code</th>
                                                        <th>Name</th>
                                                        <th>SKU</th>
                                                        <th>Category</th>
                                                        <th>UOM</th>
                                                        <th>Retail</th>
                                                        <th>Wholesale</th>
                                                        <th>Min Qty</th>
                                                        <th>Max Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td id="itemcodeval"></td>
                                                        <td id="itemnameval"></td>
                                                        <td id="skunumberval"></td>
                                                        <td id="categoryval"></td>
                                                        <td id="uomval"></td>
                                                        <td id="retailerval"></td>
                                                        <td id="wholesaleval"></td>
                                                        <td id="wholesaleminval"></td>
                                                        <td id="wholesalemaxval"></td>
                                                        <td class="d-none" id="maxcostval"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    <div id="itemsdatabledivinfo" class="scroll scrdiv">
                                        <table id="stockinfodetail"
                                            class="display table-bordered table-striped table-hover dt-responsive">
                                            <thead>
                                                <th>#</th>
                                                <th>Store/Shop Name</th>
                                                <th>Stock Balance</th>
                                                <th></th>
                                            </thead>
                                            <tfoot>
                                                <td style="text-align: right;font-size: 16px;font-weight:bold;"
                                                    colspan="2"><label id="avlbl" strong
                                                        style="font-size: 16px;">Total </label></td>
                                                <td><label id="avbalanceval" strong
                                                        style="font-size: 16px;font-weight: bold;"></label></td>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')

    <script type="text/javascript">
        var m = 0;
        var mm = 0;
        var j = 0;
        var jj = 0;
        var i = 0;
        var maingblIndex = 0;
        var creditorsmaingblIndex = 0;
        var customermaingblIndex = 0;

        var errorcolor = "#ffcccc";
             // Adjust iframe height when modal is shown
        $('#pdfViewerModal').on('shown.bs.modal', function () {
            const modalBodyHeight = $(this).find('.modal-body').height();
            $('#pdfFrame').css('height', modalBodyHeight + 'px');
        });
        // Handle window resize
        $(window).resize(function() {
            if ($('#pdfViewerModal').hasClass('show')) {
                const modalBodyHeight = $('#pdfViewerModal').find('.modal-body').height();
                $('#pdfFrame').css('height', modalBodyHeight + 'px');
            }
        });
        $('#salesorderextendbuttoninfo').click(function() {
            let id = $('#recordIds').val();
            let proformaexpiredate = $('#infoexpiredate').html();
            let validitydays = $('#infovaliditydays').html();
            $('#extendDays').val(validitydays);
            $('#proformaextendid').val(id);
            $('#oldExpireDate').val(proformaexpiredate);
            $("#proformaextendmodal").modal('show');
        });
        $('#extendDays').on('change keyup', function() {
            var date = new Date($('#currentdate').val());
            var priceValidity = parseInt($('#extendDays').val());
            date.setDate(date.getDate() + priceValidity);
            $("#extendExpireDate").datepicker({
                dateFormat: "yy-mm-dd"
            }).datepicker('setDate', date);
            $('#extendExpireDate-error').html('');
        });
        $('#proformaextendbutton').click(function() {
            var form = $("#proformaextendform");
            var formData = form.serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('salesorderextends') }}",
                data: formData,
                dataType: "json",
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
                    $("#proformaextendbuttoninfo").hide();
                },
                success: function(response) {
                    if (response.success) {
                        toastrMessage('success', response.success, 'Done!');
                        $("#proformaeditbutton").show();
                        $("#proformavoidbuttoninfo").show();
                        $("#winnerbutton").show();
                        $("#failbutton").show();
                        $('#infoStatus').html(
                            "<label strong style='font-size: 14px;color:#F1941D;font-weight:bold;text-shadow:1px 1px 10px #F1941D;'>pending..</label>"
                            );
                        $("#proformaextendmodal").modal('hide');
                        $("#proformaextendform")[0].reset();
                        setminilog(response.actions);
                        showbuttondependonstat(response.pno, response.status);
                    } else if (response.errors) {
                        if (response.errors.extendDays) {
                            $('#extendDays-error').html(response.errors.extendDays[0])
                        }
                        if (response.errors.extendExpireDate) {
                            $('#extendExpireDate-error').html(response.errors.extendExpireDate[0])
                        }
                    }
                }
            });
        });
        $('#povoidbutton').click(function() {
            var form = $("#povoidform");
            var formData = form.serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('creditnotevoid') }}",
                data: formData,
                dataType: "json",
                success: function(response) {
                    switch (response.success) {
                        case 300:
                            toastrMessage('error',
                                'It is impossible to perform the operation because this purchase order already exists in the receiving process',
                                'Error');
                            break;
                        default:
                            if (response.errors) {
                                if (response.errors.Reason) {
                                    $('#voidreason-error').html(response.errors.Reason[0]);
                                }
                            } else if (response.dberrors) {
                                toastrMessage('error', response.dberrors, 'Error!');
                            } else if (response.success) {
                                toastrMessage('success', 'Succeesfully Saved', 'Success');
                                $('#povoidmodal').modal('hide');
                                setminilog(response.actions);
                                modalhider();
                            }
                            break;
                    }
                }
            });
        });

        function handleStatusChange(buttonId, actionType, buttonText) {
            $(buttonId).click(function() {
                var id = $('#recordIds').val();
                $('#povoidid').val(id);
                $('#povoidtype').val(actionType);
                $("#voidreason").val('');
                $("#povoidbutton").find('span').text(buttonText);
                $('#povoidmodal').modal('show');
            });
        }
        // Set up event handlers for each button
        handleStatusChange('#povoidbuttoninfo', 'Void', 'Void');
        handleStatusChange('#porejectbuttoninfo', 'Reject', 'Reject');
        handleStatusChange('#pobacktopending', 'Pending', 'Back To Pending');
        handleStatusChange('#pobacktodraft', 'Draft', 'Back To Draft');

        function clearvoiderror() {
            $('#voidreason-error').html('');
        }

        $('#poeditbutton').click(function() {
            $('.rmerror').html('');
            const id = $('#recordIds').val();
            $("#savebutton")
                .find('span')
                .text("Update")
                .end() // Go back to the #savebutton element
                .find("#savedicon")
                .removeClass("fa-sharp fa-solid fa-floppy-disk") // Remove unnecessary classes
                .addClass("fa-duotone fa-pen"); // Add the desired class
            $('#exampleModalScrollableTitleadd').html('Edit Sales Order');
            $('#itemrow').show();
            $.ajax({
                type: 'GET',
                url: `{{ url('creditnoteedit') }}/${id}`,
                dataType: 'json',
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => {
                    unblockUI(cardSection);
                    $('#exampleModalScrollable').modal('show');
                    $('#docInfoModal').modal('hide');
                },
                error: handleAjaxError,
                success: function(response) {
                    populateForm(response);
                },
            });
        });
        function SlipdocumentDownload() {
            let pdfUrl = $('#filepath').val() || 0;
            $('#pdfFrame').attr('src', pdfUrl);
            $('#pdfViewerModal').modal('show');
        }
        // Handle the main button click
        $('#slipdocumentlinkbtn').on('click', function(e) {
            // Only trigger download if the click wasn't on the remove icon
            if (!$(e.target).closest('.removecontract').length) {
                SlipdocumentDownload();
            }
        });
        // Handle remove icon click
        $(document).on('click', '.removecontract', function(e) {
            e.stopPropagation(); // Prevent bubbling
            e.preventDefault();  // Prevent default behavior (just in case)
            $('#filename').val(''); // Clear filename field
            $('#filepath').val(''); // Clear filepath field
            $('#slipdocumentlinkbtn').hide(); // Hide the button
        });
        function populateForm(response) {
            updateSelect2('#reference', response.salesorder[0].reference, true);
            updateSelect2('#supplier', response.salesorder[0].customer_id, false);
            updateSelect2('#directwarehouse', response.salesorder[0].store_id, true);
            updateSelect2('#directpaymenterm', response.salesorder[0].paymenterm, false);
            updateSelect2('#salesperson', response.salesorder[0].user_id, false);
            $('#orderdate').val(response.salesorder[0].orderdate);
            $('#deliverydate').val(response.salesorder[0].deliverydate);
            $('#contactPerson').val(response.salesorder[0].contactperson);
            $('#phone').val(response.salesorder[0].phone);
            $('#address').val(response.salesorder[0].address);
            $('#filename').val(response.salesorder[0].name);
            $('#filepath').val(response.salesorder[0].path);
            $('#directistaxable').val(response.salesorder[0].istaxable);
            if(response.salesorder[0].istaxable == 1) {
                    $('#directcustomCheck1').prop('checked', true);
                    const taxAllowance = $('#taxallow').val() || '0';
                    const isTaxable = taxAllowance === "Allow";
                    let canEdit = @json($hasPermissiontaxable);
                    $('#directcustomCheck1').prop({'checked': isTaxable,'disabled': !canEdit});
                    $('#hidewitholdTr').toggle(canEdit);
                } else {
                $('#directcustomCheck1').prop('checked', false);
            }
            $('#pdf').val('');
            const btn = $("#slipdocumentlinkbtn");
            btn.toggle(!!response.salesorder[0].name);
            $("#slipdocumentlinkbtntext").text(response.salesorder[0].name || "");
            flatpickr('#preparedate', { // Initialize flatpickr with the desired configuration
                dateFormat: 'Y-m-d',
                defaultDate: response.salesorder[0].preparedate,
                clickOpens: false,
                allowInput: false
            });
            flatpickr('#expiredate', { // Initialize flatpickr with the desired configuration
                dateFormat: 'Y-m-d',
                defaultDate: response.salesorder[0].expiredate,
                clickOpens: false,
                allowInput: false
            });
            $('#priceValidity').val(response.salesorder[0].pricevalidity);
            $('#memo').val(response.salesorder[0].memo);
            $('#salesorderid').val(response.salesorder[0].id);
            $('#documentnumber').val(response.salesorder[0].docno);
            directappendgoodlist(response.orderdetails);
        }
        // Helper function to update select2 dropdowns
        function updateSelect2(selector, value, disableOtherOptions = false) {
            $(selector).select2('destroy').val(value).select2();
            if (disableOtherOptions) {
                $(`${selector} option[value!="${value}"]`).prop('disabled', true);
            }
        }
        function directappendgoodlist(params) {
            let jj = 0;
            const $tbody = $("#goodsdynamictables > tbody");
            $tbody.empty(); // Clear the table body
            $.each(params, function(index, value) {
                ++jj;
                ++mm;
                // Generate and append the table row
                const tableRow = generateTableRow(jj, mm, value,{{ $hasPriceChangePermission ? 'true' : 'false' }});
                $tbody.append(tableRow);
                // Populate and configure the item dropdown
                configureItemDropdown(mm, value);
                // Populate and configure the UOM dropdown
                configureUomDropdown(mm, value);
                configuredefaultPriceDropdown(mm, value);
            });
            // Update UI and calculate totals
            updateUI();
        }
        function generateTableRow(jj, mm, value, hasPriceChangePermission = false) {
            return `<tr id="row${jj}">
                    <td style="text-align:center;">${jj}</td>
                    <td><select id="itemNameSl${mm}" class="select2 form-control form-control-lg eName" onchange="goodchanges(this)" name="row[${mm}][itemid]"></select></td>
                    <td><select id="uom${mm}" class="select2 form-control uom" onchange="goodchanges(this)" name="row[${mm}][uom]"></select></td>
                    <td><input type="text" name="row[${mm}][qauntityonhand]" placeholder="Qty On Hand" id="goodqtyonhand${mm}"  value="${value.miqty}" class="goodqtyonhand form-control" readonly/></td>
                    <td><input type="text" name="row[${mm}][qauntity]" placeholder="Quantity" id="goodqty${mm}" value="${value.quantity}" class="goodqty form-control" onkeypress="return ValidateNum(event);"/></td>
                    <td><select id="defprice${mm}" class="select2 form-control defprice" onchange="defpricechanges(this)" name="row[${mm}][defprice]"></select></td>
                    <td>
                        <input type="text" name="row[${mm}][unitprice]" placeholder="Price" id="goodprice${mm}"
                            value="${value.unit_price}" class="goodprice form-control" readonly
                            onclick="${hasPriceChangePermission ? 'enablePriceEditing(this)' : 'showPermissionAlert()'}"  ondblclick="${hasPriceChangePermission ? 'calculateaftervat(this)' : 'showPermissionAlert()'}"
                            onblur="disablePriceEditing(this)"
                            onkeypress="return ValidateNum(event);"/>
                    </td>
                    <td><input type="text" name="row[${mm}][total]" placeholder="Total" id="goodtotal${mm}" value="${value.Total}" class="goodtotal form-control" onkeypress="return ValidateNum(event);" readonly/></td>
                    <td style="text-align:center;background-color:#efefef;">
                        <a type="button"><i class="fa fa-info-circle text-primary viewiteminfo" title="Item Information"></i></a>
                        <button type="button" class="btn btn-lignt btn-sm goodsremove-tr">
                            <i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i>
                        </button>
                    </td>
                    <td style="display:none;">
                        <input type="text" name="row[${mm}][vals]" id="directvals${mm}" class="goodsdirectvals form-control" readonly="true" style="font-weight:bold;" value="${mm}"/>
                        <input type="text" name="row[${mm}][wholesaleprice]" id="wholesaleprice${mm}" class="wholesaleprice form-control"value="${value.wholesale_price}" readonly="true"/>
                        <input type="text" name="row[${mm}][RetailerPrice]" id="retailerPrice${mm}" class="retailerPrice form-control" value="${value.retail_price}" readonly="true"/>
                    </td>
                </tr>`;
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

function showPermissionAlert() {
    toastrMessage('error','You do not have permission to change prices. Please contact your administrator.','Error');
}
        function configuredefaultPriceDropdown(mm, value) {
            const $defPriceDropdown = $(`#defprice${mm}`);
            const selectedOption =
                `<option selected value="${value.dprice}">${value.dprice}</option>`; // Create selected option
            $defPriceDropdown.append(selectedOption).select2();
        }

        function configureItemDropdown(mm, value) {
            const $itemDropdown = $(`#itemNameSl${mm}`);
            const options = $("#hiddenitem > option").clone(); // Clone hidden options
            const selectedOption =
                `<option selected value="${value.goodid}">${value.item}</option>`; // Create selected option
            // Append options, remove the selected one (if it exists), and re-append it as selected
            $itemDropdown.append(options);
            $(`#itemNameSl${mm} option[value='${value.goodid}']`).remove();
            $itemDropdown.append(selectedOption).select2();
        }

        function configureUomDropdown(mm, value) {
            const $uomDropdown = $(`#uom${mm}`);
            const uomOptions = $("#hiddenuom > option").clone(); // Clone hidden UOM options
            const selectedUom =
                `<option selected value="${value.uomid}">${value.uomname}</option>`; // Create selected UOM option
            // Append UOM options, remove the selected one (if it exists), and re-append it as selected
            $uomDropdown.append(uomOptions);
            $(`#uom${mm} option[value='${value.uomid}']`).remove();
            $uomDropdown.append(selectedUom).select2();
            // Disable all options except the selected one
            $uomDropdown.find('option').not(':selected').prop('disabled', true);
            // Prevent dropdown from opening if no other options are enabled
            $uomDropdown.on('select2:opening', function(e) {
                if ($(this).find('option:enabled').length <= 1) {
                    e.preventDefault();
                }
            });
        }
        function updateUI() {
            const count = $("#goodsdynamictables > tbody tr").length;
            $('#directpricetable').show();
            $('#directnumberofItemsLbl').html(count);
            goodCalculateGrandTotal(); // Recalculate totals
        }
        function refreshmaintables() {
            const activeTab = $('.nav-tabs .nav-link.active').attr('id');
            if (activeTab === 'home-tab-center') {
                if ($.fn.DataTable.isDataTable('#creditnotedatatables')) {
                $('#creditnotedatatables').DataTable().ajax.reload(null, false);
                }
            }
            else if (activeTab === 'service-tab-center') {
                if ($.fn.DataTable.isDataTable('#creditorsdatatables')) {
                $('#creditorsdatatables').DataTable().ajax.reload(null, false);
                }
            }
            // var oTable = $('#creditnotedatatables').dataTable();
            // oTable.fnDraw(false);
        }
        $('#priceValidity').on('change keyup', function() {
            var date = new Date($('#currentdate').val());
            var priceValidity = parseInt($('#priceValidity').val());
            date.setDate(date.getDate() + priceValidity);
            $("#expiredate").datepicker({
                dateFormat: "yy-mm-dd"
            }).datepicker('setDate', date);
        });
        $('#expiredate').on('change', function() {
            var date = new Date($('#currentdate').val());
            var expiredate = $('#expiredate').val();
            var difference = Math.abs(new Date(expiredate) - date);
            difference = Math.ceil(difference / (1000 * 60 * 60 * 24));
            $('#priceValidity').val(difference)
        });
        $('body').on('click', '.DocPrInfo', function() {
            var recordId = $(this).data('id');
            var source = $(this).data('from');
            $('#recordIds').val(recordId);
            salesorderinformation(recordId,source,'');
        });
        function showslidesinformations(recordId,source){
            blockUI(cardSection, 'Loading Please Wait...');
            $.ajax({
                type: "GET",
                url: "{{ url('infocreditnotelist') }}/" + recordId+'/' + source,
                complete: () => {
                    unblockUI(cardSection);
                    $('#creditnotedocInfoModal').modal('show');
                },
                success: function(response) {
                }
            });
        }
        function salesorderinformation(recordId,source,mode) {
            blockUI(cardSection, 'Loading Please Wait...');
            const prefix = mode === 'crt' ? 'crdtors' : '';

            $.ajax({
                type: "GET",
                url: "{{ url('infocreditnotelist') }}/" + recordId+'/' + source,
                complete: () => {
                    unblockUI(cardSection);
                    $(`#${source === 'creditnotes' || source === 'creditors' ? 'collapseOne' : 'creditnotecollapseOne'}`).collapse('show');
                    $(`#${source === 'creditnotes' || source === 'creditors' ? 'docInfoModal' : 'creditnotedocInfoModal'}`).modal('show');
                },
                success: function(response) {
                    switch (source) {
                        case 'creditnotes':
                        case 'creditnotesfromcustomers':
                            $(`.${prefix}crnoteclass`).show();
                            $(`.${prefix}creditorsclass`).hide();
                            $(`.${prefix}directdivider`).text('Goods');
                            $(`#${prefix}creditorsdatatablesdiv`).hide();
                            $(`#${prefix}directsalesorderinformationdiv`).show();
                            $(`#${prefix}directattacheddocumentdiv`).show();
                            $(`#${prefix}directactiondiv`).show();
                            $(`#${prefix}directcommuditylistdatabledivinfo`).show();
                            $(`#${prefix}infosuppid`).html(response.salesorder[0].Code);
                            $(`#${prefix}infsupname`).html(response.salesorder[0].supllier);
                            $(`#${prefix}infosupptin`).html(response.salesorder[0].TIN);
                            $(`#${prefix}inforefernce`).html(response.salesorder[0].reference);
                            $(`#${prefix}infosalesperson`).html(response.salesorder[0].username);
                            $(`#${prefix}infopreparedate`).html(response.salesorder[0].preparedate);
                            $(`#${prefix}inforderdate`).html(response.salesorder[0].orderdate);
                            $(`#${prefix}infodeliverdate`).html(response.salesorder[0].deliverydate);
                            $(`#${prefix}infowarehouse`).html(response.salesorder[0].station);
                            $(`#${prefix}infosalesorder`).html(response.salesorder[0].docno);
                            $(`#${prefix}infopaymenterm`).html(response.salesorder[0].paymenterm);
                            $(`#${prefix}storehidden`).val(response.salesorder[0].store_id);
                            $(`#${prefix}recordIds`).val(response.salesorder[0].id);
                            $(`#${prefix}directinfosubtotalLbl`).html(numformat(response.salesorder[0].subtotal));
                            $(`#${prefix}directinfotaxLbl`).html(numformat(response.salesorder[0].tax));
                            $(`#${prefix}directinfograndtotalLbl`).html(numformat(response.salesorder[0].grandtotal));
                            $(`#${prefix}directinfowitholdingAmntLbl`).html(numformat(response.salesorder[0].withold));
                            $(`#${prefix}directinfonetpayLbl`).html(numformat(response.salesorder[0].netpay));
                            $(`#${prefix}withodingTitleLbl`).text(`Withold(${response.salesorder[0].witholdpercent}%)`);
                            $(`#${prefix}supplierinfovatTitleLbl`).text(`Vat(${response.salesorder[0].vatpercent}%)`);
                            $(`#${prefix}directinfovatAmntLbl`).html(numformat(response.salesorder[0].vat));
                            $(`#${prefix}directnetpayLbl`).html(response.salesorder[0].netpay);
                            $(`#${prefix}directnumberofItemsLbl`).html(response.salesorder[0].items);
                            $(`#${prefix}purchaseorderinfomemo`).html(response.salesorder[0].memo);
                            $(`#${prefix}infocontactaddress`).html(response.salesorder[0].address);
                            $(`#${prefix}infocontactphone`).html(response.salesorder[0].phone);
                            $(`#${prefix}infocontactperson`).html(response.salesorder[0].contactperson);
                            $(`#${prefix}infoexpiredate`).html(response.salesorder[0].expiredate);
                            $(`#${prefix}infopurchaseorderno`).html(response.salesorder[0].purchaseorderno);
                            $(`#${prefix}infovaliditydays`).html(response.salesorder[0].pricevalidity+' days Due Date On '+response.salesorder[0].expiredate);
                            toggleTaxableFields(response.salesorder[0].istaxable,mode);
                            togglevatFields(response.salesorder[0].vat,mode);
                            toggleWithholdingFields(response.salesorder[0].withold,mode);
                            showbuttondependonstat(response.salesorder[0].docno, response.salesorder[0].status,source);
                            setminilog(response.actions,mode);
                            directgoodlist(recordId,source,mode);
                            let path = response.salesorder[0].path;
                            path = (path === undefined || path === null || path === '') ? 'EMPTY' : path;
                            switch (path) {
                                case 'EMPTY':
                                    var iframe = $(`#${prefix}pdfviewer`)[0];
                                    var doc = iframe.contentDocument || iframe.contentWindow.document;
                                    doc.open();
                                    // Write a simple HTML structure with the text
                                    var text = " ";
                                    doc.write('<html><body><h1>' + text + '</h1></body></html>');
                                    // Close the document to apply changes
                                    doc.close();
                                    break;
                                default:
                                    viewsalesorderattachment(recordId,mode);
                                    break;
                            }
                            break;
                            default:
                                    $('.directdivider').text('Creditors Information List');
                                    $('#creditorsdatatablesdiv').show();
                                    $('#directsalesorderinformationdiv').hide();
                                    $('#directattacheddocumentdiv').hide();
                                    $('#directactiondiv').hide();
                                    $('#directcommuditylistdatabledivinfo').hide();
                                    $('.crnoteclass').hide();
                                    $('.creditorsclass').show();
                                    $('#infosuppid').html(response.salesorder[0].Code);
                                    $('#infsupname').html(response.salesorder[0].Name);
                                    $('#infosupptin').html(response.salesorder[0].TinNumber);
                                    $('#totalcrsaleslbl').text(response.totalcredsales);
                                    $('#totalcrntlbl').text(response.totalcreditnote);
                                    $('#totaloutlbl').text(response.outstanding);
                                    directgoodlist(recordId,source,mode);
                                    showbuttondependonstat('','',source);
                                break;
                    }
                }
            });
        }
        function viewsalesorderattachment(id,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            $.ajax({
                type: "GET",
                url: "{{ url('downloadcreditnoteattachment') }}/" + id,
                xhrFields: {
                    responseType: 'blob' // important for handling binary data
                },
                success: function(response) {
                    var blobUrl = URL.createObjectURL(response);
                    $(`#${prefix}pdfviewer`).attr('src', blobUrl);
                },
                error: function(xhr) {
                    toastrMessage('error', 'An error occurred while loading the PDF.', 'Error!');
                }
            });
        }
        function toggleTaxableFields(isTaxable,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            const isTaxableVisible = isTaxable === 1;
            $(`#${prefix}supplierinfotaxtr`).toggle(isTaxableVisible);
            $(`#${prefix}supplierinforandtotaltr`).toggle(isTaxableVisible);
        }
        function toggleWithholdingFields(withold,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            const isWithholdingVisible = parseFloat(withold) > 0;
            $(`#${prefix}visibleinfowitholdingTr, #${prefix}directinfonetpayTr`).toggle(isWithholdingVisible);
        }
        function togglevatFields(vat,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            const isVatVisible = parseFloat(vat) >0;
            $(`#${prefix}directinfovatTr`).toggle(isVatVisible);
        }
        function setminilog(actions,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            const statusConfig = {
                'Pending': {
                    icon: 'warning',
                    class: 'text-warning',
                    needsReason: (action) => action === 'Back To pending'
                },
                'Draft': {
                    icon: 'secondary',
                    class: 'text-secondary',
                    needsReason: (action) => action === 'Back To Draft'
                },
                'Approve': {
                    icon: 'success',
                    class: 'text-success',
                    needsReason: () => false
                },
                'Reviewed': {
                    icon: 'primary',
                    class: 'text-primary',
                    needsReason: () => false
                },
                'Created': {
                    icon: 'secondary',
                    class: 'text-secondary',
                    needsReason: (action) => action === 'Back To Draft'
                },
                'Edited': {
                    icon: 'warning',
                    class: 'text-warning',
                    needsReason: () => false
                },
                'Undo Review': {
                    icon: 'warning',
                    class: 'text-warning',
                    needsReason: () => false
                },
                'Verify': {
                    icon: 'primary',
                    class: 'text-primary',
                    needsReason: () => false
                },
                'Void': {
                    icon: 'danger',
                    class: 'text-danger',
                    needsReason: () => true
                },
                'Rejected': {
                    icon: 'danger',
                    class: 'text-danger',
                    needsReason: () => true
                },
                'default': {
                    icon: 'danger',
                    class: 'text-danger',
                    needsReason: () => false
                }
            };
            let list = '';
            $(`#${prefix}ulist`).empty();
            actions.forEach((value) => {
                const config = statusConfig[value.status] || statusConfig['default'];
                const reason = config.needsReason(value.action) ?
                    `<p class="text-muted"><b><u>Reason:</u></b>${value.reason}.</p>` : '';
                list += `
                    <li class="timeline-item">
                        <span class="timeline-point timeline-point-${config.icon} timeline-point-indicator"></span>
                        <div class="timeline-header mb-sm-0 mb-0">
                            <h6 class="mb-0 ${config.class}">${value.action}</h6>
                            <span class="text-muted"><i class="fa-regular fa-user"></i>${value.user}</span></br>
                            <span class="text-muted"><i class="fa-regular fa-clock"></i>${value.time}</span>
                            ${reason}
                        </div>
                    </li>
                `;
            });
            $(`#${prefix}ulist`).append(list);
        }
        $('#popending').click(() => confirmAction(1, 'Pending', 'Are you sure you want to set to pending?'));
        $('#poverify').click(() => confirmAction(2, 'Verify', 'Are you sure you want to verify?'));
        $('#poapproved').click(() => confirmAction(3, 'Approve', 'Are you sure you want to approve?'));
        // $('#povoidbuttoninfo').click(() => confirmAction(4, 'Void', 'Are you sure you want to void?'));
        $('#poundovoidbuttoninfo').click(() => confirmAction(5, 'Undo Void', 'Are you sure you want to undo void?'));
        // $('#porejectbuttoninfo').click(() => confirmAction(6, 'Reject', 'Are you sure you want to reject?'));
        $('#poundorejectbuttoninfo').click(() => confirmAction(7, 'Undo Reject', 'Are you sure you want to undo reject?'));
        $('#poreview').click(() => confirmAction(6, 'Review', 'Are you sure you want to review?'));
        $('#undoporeview').click(() => confirmAction(7, 'Undo Review', 'Are you sure you want to undo review?'));

        function confirmAction(status, buttonText, message) {
            const id = $('#recordIds').val();
            Swal.fire({
                title: 'Confirmation',
                icon: 'question',
                html: message,
                showCancelButton: true,
                allowOutsideClick: false,
                confirmButtonClass: 'btn-info',
                confirmButtonText: buttonText,
                cancelButtonText: 'Cancel',
                cancelButtonClass: 'btn-danger',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    performAjaxRequest(id, status);
                }
            });
        }
        function performAjaxRequest(id, status) {
            const token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                type: 'GET',
                url: `{{ url('creditnotederaction') }}/${id}/${status}`,
                data: {
                    _token: token
                },
                success: function(response) {
                    manageAjaxSuccess(response);
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
        function manageAjaxSuccess(response) {
            if (response.success === 200) {
                toastrMessage('success', response.message, 'Success');
                showbuttondependonstat(response.pno, response.status,'creditnotes');
                setminilog(response.actions);
                if (response.status === 3) {
                    modalhider();
                }
            } else if (response.success === 201) {
                toastrMessage('error', 'Please fill all the technical field evaluations.', 'Error');
            } else {
                Swal.fire('Whoops!', 'Something went wrong. Please contact the support team.', 'error');
            }
        }
        function modalhider() {
            $('#creditnotedatatables').DataTable().draw(false);
            $('#docInfoModal').modal('hide');
        }
        function showbuttondependonstat(pe, status, source) {
    // Define all button IDs in one place

    const buttons = [
        'popending', 'poeditbutton', 'povoidbuttoninfo', 'porejectbuttoninfo',
        'poprintbutton', 'poundovoidbuttoninfo', 'poundorejectbuttoninfo',
        'poverify', 'poapproved', 'pobacktodraft', 'pobacktopending',
        'salesorderextendbuttoninfo'
    ];
    // Hide all buttons by default
    buttons.forEach(btn => $(`#${btn}`).hide());
    // Set default status text
    let statusText = '';
    let statusClass = 'text-danger';
    if (source === 'creditnotes') {
        const statusConfig = {
            0: {
                show: ['popending', 'poeditbutton', 'povoidbuttoninfo', 'porejectbuttoninfo'],
                text: 'Draft',
                class: 'text-secondary'
            },
            1: {
                show: ['poverify', 'poeditbutton', 'povoidbuttoninfo', 'porejectbuttoninfo', 'pobacktodraft'],
                text: 'Pending',
                class: 'text-warning'
            },
            2: {
                show: ['poapproved', 'poeditbutton', 'povoidbuttoninfo', 'porejectbuttoninfo', 'pobacktopending'],
                text: 'Verified',
                class: 'text-primary'
            },
            3: {
                show: ['povoidbuttoninfo', 'porejectbuttoninfo', 'poprintbutton','pobacktodraft'],
                text: 'Approved',
                class: 'text-success'
            },
            4: {
                show: ['poundovoidbuttoninfo'],
                text: 'Void',
                class: 'text-danger'
            },
            5: {
                show: ['poundorejectbuttoninfo'],
                text: 'Rejected',
                class: 'text-danger'
            },
            8: {
                show: ['salesorderextendbuttoninfo'],
                text: 'Expired',
                class: 'text-danger'
            }
        };
        if (statusConfig.hasOwnProperty(status)) {
            const config = statusConfig[status];
            config.show.forEach(btn => $(`#${btn}`).show());
            statusText = `${pe} ${config.text}`;
            statusClass = config.class;
        }
    }
    // Update status display
    $('#infoStatus').html(`<span class="${statusClass} font-weight-medium"><b>${statusText}</b></span>`);
}
        function directgoodlist(id,source,mode) {
            switch (source) {
                case 'creditnotes':
                case 'creditnotesfromcustomers':
                    getgoodlist(id,source,mode);
                    break;
                default:
                        getcreditorslist(id,source);
                    break;
            }
        }
        function getcreditorslist(id,source) {
            const tableId = '#creditorsdatatablespercustomer';
            const cardSection = $(tableId).closest('.card'); // Assuming the table is inside a card
            const renderNumber = $.fn.dataTable.render.number(',', '.', 2, '').display;
            const suptables = $(tableId).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                paging: false,
                ordering: false,
                info: false,
                searchHighlight: true,
                destroy: true,
                autoWidth: true, // Enable autoWidth
                pagingType: "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-lg-5 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-5'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: `{{ url('creditnotedetails') }}/${id}/${source}`,
                    type: 'GET',
                    beforeSend: function() {
                        blockUI(true);
                    },
                    complete: function() {
                        blockUI(false);
                        setFocus('creditorsdatatablespercustomer',customermaingblIndex);
                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'documentumber',
                        name: 'documentumber'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'station',
                        name: 'station',
                        visible: false
                    },
                    {
                        data: 'preparedate',
                        name: 'preparedate'
                    },
                    {
                        data: 'expiredate',
                        name: 'expiredate'
                    },
                    {
                        data: 'subtotal',
                        name: 'subtotal',
                        render: renderNumber
                    },
                    {
                        data: 'tax',
                        name: 'tax',
                        render: renderNumber
                    },
                    {
                        data: 'grandtotal',
                        name: 'grandtotal',
                        render: renderNumber
                    },
                    {
                        data: 'withold',
                        name: 'withold',
                        render: renderNumber
                    },
                    {
                        data: 'vat',
                        name: 'vat',
                        render: renderNumber
                    },
                    {
                        data: 'netpay',
                        name: 'netpay',
                        render: renderNumber
                    },
                    {
                        data: 'id',
                        name: 'id',
                        visible: false
                    },
                ],
                columnDefs: [{
                    targets: 1,
                    render: function(data, type, row, meta) {
                        return `<a href="#" class="show-creditnote-modal" data-from='creditnotesfromcustomers' data-id="${row.id}"><u>${data}</u></a>`;
                    }
                }],
                rowGroup: {
                dataSrc: ['station'],
                startRender: renderGroupHeader,
                endRender: renderGroupFooter
            },
            footerCallback: function(row, data, start, end, display) {
                    const api = this.api();
                    const intVal = (i) => typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i ===
                        'number' ? i : 0;
                    const totasubtotal = api.column(6).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const totaltax = api.column(7).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const grandtotal = api.column(8).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const witholdtotal = api.column(9).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const vattotal = api.column(10).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const totalnetpay = api.column(11).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    $('#totalsubtotal').html(formatFooterValue(totasubtotal));
                    $('#totaltax').html(formatFooterValue(totaltax));
                    $('#totalgrandtotal').html(formatFooterValue(totalnetpay));
                    $('#totalwithol').html(formatFooterValue(witholdtotal));
                    $('#totalvat').html(formatFooterValue(vattotal));
                    $('#totalnetpay').html(formatFooterValue(totalnetpay));
                }
            });
        }
        const renderGroupHeader = (rows, group, level) => {
        const color = 'style="color:black;font-weight:bold;"';
        if (level === 0) {
            return $(`<tr ${color}/>`).append(`<th colspan="11" style="text-align:left;border:1px; font-size:12px;"> Station: ${group} </th>`);
        }
    };

    const renderGroupFooter = (rows, group, level) => {
        const color = 'style="color:black;font-weight:bold;"';
        const groupSum = rows.data().pluck('netpay').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const subtotal = rows.data().pluck('subtotal').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const tax = rows.data().pluck('tax').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const grandtotal = rows.data().pluck('grandtotal').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const withold = rows.data().pluck('withold').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const vat = rows.data().pluck('vat').reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        const numberendering = $.fn.dataTable.render.number(',', '.', 2).display;
        if (level === 0) {
            return $(`<tr style="font-weight:bold;"><td colspan="5" style="text-align:right;">Total of : ${group}</td>
                <td style="text-align:left;">${numberendering(subtotal)}</td>
                <td style="text-align:left;">${numberendering(tax)}</td>
                <td style="text-align:left;">${numberendering(grandtotal)}</td>
                <td style="text-align:left;">${numberendering(withold)}</td>
                <td style="text-align:left;">${numberendering(vat)}</td>
                <td style="text-align:left;">${numberendering(groupSum)}</td>
                </tr>`);
        }
    };
    $('#poprintbutton').click(function() {
            var id = $('#recordIds').val();
            var link = "/creditnoteattachment/" + id;
            window.open(link, 'Credit Note Attachment', 'width=1200,height=800,scrollbars=yes');
        });
    $(document).on('click', '.show-creditnote-modal', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            const source = $(this).data('from');
            $('#recordIds').val(id);
            //showslidesinformations(id,source);
            $('#collapseOne').collapse('show');
            salesorderinformation(id,source,'crt');
    });
        function getgoodlist(id,source,mode) {
            const prefix = mode === 'crt' ? 'crdtors' : '';
            const tableId = `#${prefix}directgoodsinfodatatables`;
            const cardSection = $(tableId).closest('.card'); // Assuming the table is inside a card
            const renderNumber = $.fn.dataTable.render.number(',', '.', 2, '').display;
            const suptables = $(tableId).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                paging: false,
                ordering: false,
                info: false,
                searchHighlight: true,
                destroy: true,
                autoWidth: true, // Enable autoWidth
                pagingType: "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-lg-5 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-5'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: `{{ url('creditnotedetails') }}/${id}/${source}`,
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => unblockUI(cardSection),
                },
                columns: [{
                        data: 'DT_RowIndex'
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
                        data: 'uomname',
                        name: 'uomname'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity',
                        render: renderNumber
                    },
                    {
                        data: 'dprice',
                        name: 'dprice',
                        render: renderNumber
                    },
                    {
                        data: 'unit_price',
                        name: 'unit_price',
                        render: renderNumber
                    },
                    {
                        data: 'Total',
                        name: 'Total',
                        render: renderNumber
                    },
                    {
                        data: 'goodid',
                        name: 'goodid'
                    },
                ],
                columnDefs: [{
                    targets: 9,
                    render: function(data, type, row, meta) {
                        return `
                            <i class="fa fa-info-circle text-primary goodsinfo"
                            data-itemid="${data}"
                            title="Item Information">
                            </i>
                        `;
                    }
                }, ],
                initComplete: function(settings, json) {
                    const totalRows = suptables.rows().count();
                    $(`#${prefix}directinfonumberofItemsLbl`).html(totalRows);
                },
                footerCallback: function(row, data, start, end, display) {
                    const api = this.api();
                    const intVal = (i) => typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i ===
                        'number' ? i : 0;
                    const qty = api.column(5).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const unitprice = api.column(7).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    const total = api.column(8).data().reduce((a, b) => intVal(a) + intVal(b), 0);
                    $('#infoqtytotal').html(formatFooterValue(qty));
                    $('#infounitpreicetotal').html(formatFooterValue(unitprice));
                    $('#infototal').html(formatFooterValue(total));
                },
            });
        }
        function formatFooterValue(value) {
            const renderNumber = $.fn.dataTable.render.number(',', '.', 2, '').display;
            return `<h6 style="font-size:13px;color:black;font-weight:bold;">${renderNumber(value)}</h6>`;
        }
        $("#goodadds").on('click', function() {
            var tdValue = -1;
            var inputValue = -1;
            const lastRowValues = [];
            const lastRow = $('#goodsdynamictables > tbody tr:last');
            lastRow.find('td').each(function() { // Get the value of the <td> element
                tdValue = $(this).text().trim(); // For text content
                inputValue = $(this).find('input, select')
                    .val(); // If the <td> contains an input, select, or other form element, get its value instead
                lastRowValues.push(inputValue || tdValue); // Push the value to the array
            });
            if (inputValue != -1) {
                var itemids = $('#itemNameSl' + inputValue).val() || 0;
                if (itemids == 0) {
                    $('#select2-itemNameSl' + inputValue + '-container').parent().css('background-color',
                        errorcolor);
                    toastrMessage('error', 'Please select item from highlighted field', 'Error');
                } else {
                    appendynamictables();
                }
            } else {
                appendynamictables();
            }
        });
        function appendynamictables() {
            ++jj;
            ++mm;
            goodsappendtable(jj, mm,{{ $hasPriceChangePermission? 'true' : 'false' }});
            renumberRows('Goods');
            for (let k = 1; k <= mm; k++) {
                const selectedVal = $('#itemNameSl' + k).val();
                if (selectedVal) {
                    $('#itemNameSl' + mm + " option[value='" + selectedVal + "']").remove();
                }
            }
        }
        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
            directCalculateGrandTotal();
            renumberRows('Commodity');
        });
        $(document).on('click', '.goodsremove-tr', function() {
            $(this).parents('tr').remove();
            goodCalculateGrandTotal();
            renumberRows('Goods');
        });

        function renumberRows(type) {
            const isGoods = type === 'Goods';
            const tableSelector = isGoods ? '#goodsdynamictables > tbody > tr'  : '#directdynamicTablecommdity > tbody > tr';
            const labelSelector = '#directnumberofItemsLbl';
            let lastIndex = 0;
            $(tableSelector).each(function(index) {
                const rowIndex = ++index;
                $(this).children('td').first().text(rowIndex);
                lastIndex = rowIndex;
            });
            $(labelSelector).text(lastIndex)[isGoods ? 'text' : 'html'](lastIndex);
            jj = lastIndex;
        }
        function goodsappendtable(jj, mm,hasPriceChangePermission = false) {
            const tables = `<tr id="row${jj}">
                        <td style="text-align:center;">${jj}</td>
                        <td><select id="itemNameSl${mm}" class="select2 form-control form-control-lg eName" onchange="goodchanges(this)" name="row[${mm}][itemid]"></select></td>
                        <td><select id="uom${mm}" class="select2 form-control uom" onchange="goodchanges(this)" name="row[${mm}][uom]"></select></td>
                        <td><input type="text" name="row[${mm}][qauntityonhand]" placeholder="Qty On Hand" id="goodqtyonhand${mm}" class="goodqtyonhand form-control" readonly/></td>
                        <td><input type="text" name="row[${mm}][qauntity]" placeholder="Quantity" id="goodqty${mm}" class="goodqty form-control" onkeypress="return ValidateNum(event);"/></td>
                        <td><select id="defprice${mm}" class="select2 form-control defprice" onchange="defpricechanges(this)" name="row[${mm}][defprice]"></select></td>
                        <td>
                            <input type="text" name="row[${mm}][unitprice]" placeholder="Unit Price" id="goodprice${mm}" class="goodprice form-control" onclick="${hasPriceChangePermission ? 'enablePriceEditing(this)' : 'showPermissionAlert()'}"  ondblclick="${hasPriceChangePermission ? 'calculateaftervat(this)' : 'showPermissionAlert()'}"
                            onblur="disablePriceEditing(this)" onkeypress="return ValidateNum(event);" readonly/>
                        </td>
                        <td><input type="text" name="row[${mm}][total]" placeholder="Total" id="goodtotal${mm}" class="goodtotal form-control" onkeypress="return ValidateNum(event);" readonly/></td>
                        <td style="text-align:center;background-color:#efefef;">
                            <a type="button"><i class="fa fa-info-circle text-primary viewiteminfo" title="Item Information"></i></a>
                            <button type="button" class="btn btn-lignt btn-sm goodsremove-tr"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></button>
                        </td>
                        <td style="display:none;">
                            <input type="text" name="row[${mm}][vals]" id="directvals${mm}" class="goodsdirectvals form-control" readonly="true" style="font-weight:bold;" value="${mm}"/>
                            <input type="text" name="row[${mm}][wholesaleprice]" id="wholesaleprice${mm}" class="wholesaleprice form-control" value="0" readonly="true"/>
                            <input type="text" name="row[${mm}][RetailerPrice]" id="retailerPrice${mm}" class="retailerPrice form-control" value="0" readonly="true"/>
                            <input type="text" name="row[${mm}][maxcost]" id="maxcost${mm}" class="maxcost form-control" value="0" readonly="true"/>
                            <input type="text" name="row[${mm}][averagecost]" id="averagecost${mm}" class="cost form-control" value="0" readonly="true"/>
                        </td>
                    </tr>`;
            $("#goodsdynamictables > tbody").append(tables);
            const itemoption = $("#hiddenitem > option").clone();
            $(`#itemNameSl${mm}`).append(itemoption);
            $(`#itemNameSl${mm}`).select2({
                placeholder: "Select Goods"
            });
            const uomoption = $("#hiddenuom > option").clone();
            $(`#uom${mm}`).append(uomoption);
            $(`#uom${mm}`).select2({
                placeholder: "Select UOM"
            });
        }
        function defpricechanges(ele) {
            const $row = $(ele).closest('tr');
            const defprice = $row.find('.defprice').val();
            const retailPrice = parseFloat($row.find('.retailerPrice').val());
            const wholesalePrice = parseFloat($row.find('.wholesaleprice').val());
            const maxCost = parseFloat($row.find('.maxcost').val()) || 0;
            const avgCost = parseFloat($row.find('.averagecost').val()) || 0;
            const cost = $('#costType').val() == 0 ? maxCost : avgCost;
            if ((defprice === 'Rp' && cost > retailPrice) || (defprice === 'Ws' && cost > wholesalePrice)) {
                showError(defprice, ele);
            } else {
                confirmPriceChange(defprice, ele);
            }
        }
        function showError(type, ele) {
            const message = `Unable to change the ${type === 'Rp' ? 'retail' : 'wholesale'} price type. The selling price is less than the cost. Please update the selling price.`;
            toastrMessage('error', message, 'Error');
            resetPriceSelection(type === 'Rp' ? 'Ws' : 'Rp', ele);
        }
        function resetPriceSelection(type, ele) {
            const options = {
                'Rp': "<option selected value='Rp'>Rp</option><option value='Ws'>Ws</option>",
                'Ws': "<option selected value='Ws'>Ws</option><option value='Rp'>Rp</option>",
            };
            $(ele).closest('tr').find('.defprice').empty().append(options[type]).select2();
        }
        function confirmPriceChange(type, ele) {
            const msg = `Are you sure you want to change to ${type === 'Rp' ? 'retail' : 'wholesale'} price?`;
            Swal.fire({
                title: "Notice",
                icon: 'info',
                html: `<b><p style='color:red;'>${msg}</b></p>`,
                showCancelButton: true,
                allowOutsideClick: false,
                cancelButtonText: "Cancel",
                confirmButtonText: "Change",
                confirmButtonClass: "btn-info",
                cancelButtonClass: "btn-danger",
            }).then((result) => {
                if (result.isConfirmed) {
                    updatePrice(type, ele);
                    toastrMessage('success', `The price is successfully changed to ${type === 'Rp' ? 'retail' : 'wholesale'} price`, 'Done');
                } else {
                    resetPriceSelection(type === 'Rp' ? 'Ws' : 'Rp', ele);
                }
            });
        }
        function updatePrice(type, ele) {
            const $row = $(ele).closest('tr');
            const price = parseFloat($row.find(type === 'Rp' ? '.retailerPrice' : '.wholesaleprice').val());
            const quantity = parseFloat($row.find('.goodqty').val());
            const total = price * quantity;
            $row.find('.goodtotal').val(total.toFixed(2));
            $row.find('.goodprice').val(price.toFixed(2));
            goodCalculateGrandTotal();
        }
        function calculateaftervat(ele) {
            var value = $(ele).closest('tr').find('.goodsdirectvals').val() || 0;
            $('#goodprice' + value).prop('readonly', true);
            // Initialize the popover
            $('#goodprice' + value).popover({
                trigger: "manual", // Manual trigger to control popover programmatically
                title: 'Unit Price With Vat',
                container: "body",
                sanitize: false, // Allow HTML in the popover content
                html: true,
                content: function() {
                    return '<div>' +
                        '<label for="vatInput' + value + '">Enter Price</label>' +
                        '<input type="number" id="vatInput' + value +
                        '" class="form-control" placeholder="Enter Price">' +
                        '<button class="btn btn-primary btn-sm mt-2 applyVatBtn" data-value="' + value +
                        '">Apply</button>' +
                        '<button class="btn btn-danger btn-sm mt-2 cancelVatBtn" data-value="' + value +
                        '">Cancel</button>' +
                        '</div>';
                }
            });
            // Toggle popover visibility on double-click
            $('#goodprice' + value).on('dblclick', function() {
                const $this = $(this);
                const popoverVisible = $this.next('.popover').is(':visible'); // Check visibility
                if (popoverVisible) {
                    $this.popover('hide'); // Hide the popover if visible
                } else {
                    $this.popover('show'); // Show the popover otherwise
                    // Focus the input field inside the popover after it's shown
                    setTimeout(function() {
                        $('#vatInput' + value).focus();
                    }, 100); // Timeout to ensure the popover is fully rendered
                }
            });
            // Handle the "Apply" button click inside the popover
            $(document).off('click', '.applyVatBtn').on('click', '.applyVatBtn', function() {
                const button = $(this);
                const value = button.data('value'); // Get the unique value associated with the button
                const vatValue = $('#vatInput' + value).val(); // Get the value of the input field
                handleApply(vatValue, value);
                // Assign the VAT value to other fields (replace field IDs as needed)
            });
            // Handle the "Cancel" button click
            $(document).off('click', '.cancelVatBtn').on('click', '.cancelVatBtn', function() {
                const button = $(this);
                const value = button.data('value'); // Get the unique value associated with the button
                // Hide the popover
                $('#goodprice' + value).popover('hide');
                $('#goodprice' + value).prop('readonly', false);
            });
            $(document).off('keydown', '#vatInput' + value).on('keydown', '#vatInput' + value, function(e) {
                const vatValue = $('#vatInput' + value).val(); // Get the value of the input field
                if (e.key === 'Enter') {
                    handleApply(vatValue, value);
                }
            });
            // Optional: Hide the popover when clicking outside the popover or input element
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#goodprice' + value).length && !$(e.target).closest('.popover')
                    .length) {
                    $('#goodprice' + value).popover('hide');
                    $('#goodprice' + value).prop('readonly', false);
                }
            });
        }
        function handleApply(vatValue, value) {
            // Validate input to ensure it's a valid number
            if (!vatValue || isNaN(vatValue)) {
                toastrMessage('error', 'Please enter a valid number', 'Error!');
                return;
            } else {
                var qty = $('#goodqty' + value).val() || 0;
                var aftervat = parseFloat(vatValue) / 1.15;
                aftervat = Number(aftervat.toFixed(2));
                var total = parseFloat(aftervat) * parseFloat(qty);
                total = Number(total.toFixed(2));
                $('#goodprice' + value).val(aftervat);
                $('#goodtotal' + value).val(total);
                // Hide the popover after applying the value
                $('#goodprice' + value).popover('hide');
                $('#goodprice' + value).prop('readonly', false);
                let options = "<option value='Type'>Type</option>";
                $('#defprice' + value).empty().append(options).select2();
                goodCalculateGrandTotal();
            }
        }
        function goodchanges(ele) {
            let itemid = $(ele).closest('tr').find('.eName').val();
            const idval = $(ele).closest('tr').find('.goodsdirectvals').val();
            let store=$('#directwarehouse').val();
            $('#select2-itemNameSl' + idval + '-container').parent().css('background-color', "white");
            $.ajax({
                type: "GET",
                url: "{{ url('creditnotesalesgoodsuom') }}/" + itemid+"/"+store,
                beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                complete: () => unblockUI(cardSection),
                success: function(response) {
                    $(`#uom${idval}`).select2('destroy');
                    $(`#uom${idval}`).val(response.uomid).select2();
                    $(`#uom${idval} option`).each(function() {
                        $(this).prop('disabled', !$(this).is(':selected')); // Disable option if it is not selected
                    });
                    $(`#uom${idval}`).on('select2:opening', function(e) {
                        if ($(this).find('option:enabled').length <= 1) {
                            e.preventDefault();
                        }
                    });
                    let getconfirmedquantity = response.getAllQuantity.AllAvailableQuantity;
                    let pendinquantityinstore = response.pendinquantityinstore.PendingQuantityInStore;
                    let quantityinstore = response.getQuantityinstore.AvailableQuantity;
                    let pendingquantityinstore = response.pendinquantityinstore.PendingQuantityInStore;
                    let avalaiblequantity=parseFloat(quantityinstore)-parseFloat(pendingquantityinstore);
                    let retailprice = parseFloat(response.Regitem.RetailerPrice/1.15);
                    let wsparice = parseFloat(response.Regitem.WholesellerPrice/1.15);
                    $(`#goodqtyonhand${idval}`).val(avalaiblequantity.toFixed(2));
                    $(`#retailerPrice${idval}`).val(retailprice.toFixed(2));
                    $(`#wholesaleprice${idval}`).val(wsparice.toFixed(2));
                    $(`#maxcost${idval}`).val(response.Regitem.Maxcost ?? 0);
                    $(`#averagecost${idval}`).val(response.Regitem.averageCost ?? 0);
                }
            });
        }
        $(document).on('input', '.goodqty, .goodprice', function (e) {
            const $input = $(e.target); // Get the input element that triggered the event
            if ($input.hasClass('goodqty')) {
                goodCalculateTotal(this);
            } else if ($input.hasClass('goodprice')) {
                CalculateunitPriceTotal(this);
            }
            goodCalculateGrandTotal();
        });
        function CalculateunitPriceTotal(ele) {
            const $row = $(ele).closest('tr');
            const qty = parseFloat($row.find('.goodqty').val()) || 0;
            const unitprice = parseFloat($row.find('.goodprice').val()) || 0;
            const total = (qty * unitprice).toFixed(2);
            $row.find('.goodtotal').val(total);
            let options = "<option value='Type'>Type</option>";
            $row.find('.defprice').empty().append(options).select2();
        }
        function goodCalculateTotal(ele) {
                const isabove = parseInt($('#salesorderistoabove').val(), 10) || 0;
                const $row = $(ele).closest('tr');
                const qty = parseFloat($row.find('.goodqty').val()) || 0;
                const qtyonhand = parseFloat($row.find('.goodqtyonhand').val()) || 0;
                const wholesaleprice = parseFloat($row.find('.wholesaleprice').val()) || 0;
                const retailerPrice = parseFloat($row.find('.retailerPrice').val()) || 0;
                const supplier = $('#supplier').val() || 0;
                const defaultprice = $(`#supplier option[value=${supplier}]`).attr('defaultprice') ?? 0;
                if (qty > qtyonhand) {
                    toastrMessage('error', 'Quantity should not be greater than quantity on hand', 'Error');
                    $row.find('.goodqty').val('');
                    return false;
                }
                const { options, unitprice } = getPriceOptionsAndUnitPrice(defaultprice, wholesaleprice, retailerPrice);
                const total = (qty * unitprice).toFixed(2);
                $row.find('.goodprice').val(unitprice);
                $row.find('.goodtotal').val(total);
                $row.find('.defprice').empty().append(options).select2();
            }
            function getPriceOptionsAndUnitPrice(defaultprice, wholesaleprice, retailerPrice) {
                let options = '';
                let unitprice = 0;
                switch (defaultprice) {
                    case 'Wholeseller':
                        if(parseFloat(wholesaleprice)<=0){
                                unitprice = '';
                                options = "";
                        } else{
                                options = "<option value='Ws'>Ws</option><option value='Rp'>Rp</option>";
                                unitprice = wholesaleprice;
                        }
                        break;
                    default:
                        if(parseFloat(retailerPrice)<=0){
                                unitprice = '';
                                options = "";
                        } else{
                                options = "<option value='Rp'>Rp</option>";
                                unitprice = retailerPrice;
                        }
                        break;
                }
                return { options, unitprice };
            }

        function goodCalculateGrandTotal() {
            // Initialize variables
            let subtotal = 0, tax = 0, grandTotal = 0, vat = 0, withhold = 0, netpay = 0, qty = 0, unitprice = 0;
            // Get selected supplier and their attributes
            const supplier = $('#supplier').val() || 0;
            const customerVat = parseFloat($(`#supplier option[value=${supplier}]`).attr('vat')) || 0;
            const customerWithhold = parseFloat($(`#supplier option[value=${supplier}]`).attr('withold')) || 0;
            // Cache table rows for better performance
            const $tableRows = $("#goodsdynamictables > tbody tr");
            // Calculate subtotal, unit price, and quantity
            $tableRows.each(function () {
                const $row = $(this);
                subtotal += parseFloat($row.find('td').eq(7).find('input').val()) || 0;
                unitprice += parseFloat($row.find('td').eq(6).find('input').val()) || 0;
                qty += parseFloat($row.find('td').eq(4).find('input').val()) || 0;
            });
            // Handle direct tax calculation
            const isDirectTaxChecked = $('#directcustomCheck1').is(':checked');
            tax = isDirectTaxChecked ? subtotal * 0.15 : 0;
            $('#directtaxtr, #directgrandtotaltr').toggle(isDirectTaxChecked);
            // Handle withholding tax
            const shouldApplyWithhold = customerWithhold > 0 && subtotal >= 10000;
            if (shouldApplyWithhold) {
                withhold = (subtotal * customerWithhold) / 100;
                $('#directwithodingTitleLbl').text(`Withold (${customerWithhold}%)`);
            }
            $('#directwitholdingTr, #directnetpayTr').toggle(shouldApplyWithhold);
            // Handle VAT
            const shouldApplyVat = customerVat > 0 && subtotal >= 10000;
            if (shouldApplyVat) {
                vat = (subtotal * customerVat) / 100;
                $('#vatTitleLbl').text(`VAT (${customerVat}%)`);
            }
            $('#directvatTr').toggle(shouldApplyVat);
            // Calculate grand total and net pay
            grandTotal = subtotal + tax;
            netpay = grandTotal - withhold - vat;
            // Update UI
            setUI({ subtotal, tax, grandTotal, withhold, vat, netpay, qty, unitprice });
        }

function setUI({ subtotal, tax, grandTotal, withhold, vat, netpay, qty, unitprice }) {
    const format = (value) => numformat(value.toFixed(2));
    // Update labels
    $('#directsubtotalLbl').text(format(subtotal));
    $('#directtaxLbl').text(format(tax));
    $('#directgrandtotalLbl').text(format(grandTotal));
    $('#directwitholdingAmntLbl').text(format(withhold));
    $('#vatAmntLbl').text(format(vat));
    $('#directnetpayLbl').text(format(netpay));
    $('#qtytotal').text(format(qty));
    $('#unitpricetotal').text(format(unitprice));
    $('#goodpricetotal').text(format(subtotal));
    // Update hidden inputs
    $('#directsubtotali').val(subtotal.toFixed(2));
    $('#directtaxi').val(tax.toFixed(2));
    $('#directgrandtotali').val(grandTotal.toFixed(2));
    $('#directwitholdingAmntin').val(withhold.toFixed(2));
    $('#directvatAmntin').val(vat.toFixed(2));
    $('#directnetpayin').val(netpay.toFixed(2));
}
        $(document).on('click', '.viewiteminfo, .goodsinfo', function() {
            const $icon = $(this);
            const itemId = $icon.hasClass('viewiteminfo') ?
                $icon.closest('tr').find('.eName').val() || 0 :
                $icon.data('itemid');
            const store = $icon.hasClass('viewiteminfo') ?
                $('#directwarehouse').val() || 0 :
                $('#storehidden').val() || 0;
            let ename = $icon.closest('tr').find('.eName').val() || 0;
            getitemdetails(itemId);
            getstockbalancelist(itemId, store);
        });
        function getitemdetails(items) {
            $.ajax({
                type: "GET",
                url: `{{ url('getitemdetails') }}/${items}`,
                success: function (response) {
                    if (response.success) {
                        $('#itemcodeval').text(response.itemdetails[0].Code);
                        $('#itemnameval').text(response.itemdetails[0].Name);
                        $('#skunumberval').text(response.itemdetails[0].SKUNumber);
                        $('#categoryval').text(response.itemdetails[0].categoryname);
                        $('#uomval').text(response.itemdetails[0].uomname);
                        $('#retailerval').text(numformat(response.itemdetails[0].RetailerPrice));
                        $('#wholesaleval').text(numformat(response.itemdetails[0].WholesellerPrice));
                        $('#wholesaleminval').text(numformat(response.itemdetails[0].wholeSellerMinAmount));
                        $('#wholesalemaxval').text(numformat(response.itemdetails[0].wholeSellerMaxAmount));
                        $('#maxcostval').text(numformat(response.itemdetails[0].Maxcost ? response.itemdetails[0].Maxcost : 0));
                    }
                }
            });
        }
        function getstockbalancelist(itemId, store) {
            $('#modals-slide-in').modal('show');
            const tableId = '#stockinfodetail';
            const renderNumber = $.fn.dataTable.render.number(',', '.', 2, '').display;
            const suptables = $(tableId).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                paging: false,
                ordering: false,
                info: false,
                searchHighlight: true,
                destroy: true,
                autoWidth: true, // Enable autoWidth
                pagingType: "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                dom: "<'row'<'col-lg-5 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-5'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: `{{ url('creditornotesalesgetgoodstorebalance') }}/${itemId}/${store}`,
                    type: 'GET',
                    beforeSend: () => blockUI(cardSection, 'Loading Please Wait...'),
                    complete: () => unblockUI(cardSection),
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'StoreName',
                        name: 'StoreName'
                    },
                    {
                        data: 'StoreBalance',
                        name: 'StoreBalance'
                    },
                    {
                        data: 'UserIds',
                        name: 'UserIds',
                        'visible': false
                    }
                ],
                columnDefs: [{
                    targets:2,
                    render: function (data,type,row,meta) {
                        return parseInt(row.UserIds, 10) === 0
                            ? 'A/V'
                            : (data); // Handle potential undefined/null data
                    }
                }],
                rowCallback: function(row, data, index) {
                    // Alternative approach that runs once per row
                    const userId = parseInt(data.UserIds, 10);
                    $(row).toggleClass('table-warning', userId === 0)
                        .toggleClass('table-success', userId !== 0);
                },
                footerCallback: function(row, data, start, end, display) {
                    const api = this.api();
                    const intVal = (i) => typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                    // Get the index of the UserId column (adjust if needed)
                    const userIdColumnIndex = 3; // Change this to your UserId column index
                    // Filter and sum only rows where UserId != 0
                    const qty = api.column(2).data().reduce((a, b, index) => {
                        // Get the UserId for this row
                        const userId = api.cell(index, userIdColumnIndex).data();
                        // Only add to sum if UserId is not 0
                        return (userId != 0) ? a + intVal(b) : a;
                    }, 0);
                    $('#avbalanceval').html(formatFooterValue(qty));
                },
            });
        }
        // Hide popover when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.viewiteminfo, .goodsinfo').length) {
                $('.viewiteminfo, .goodsinfo').popover('hide');
            }
        });
        $('#salesorderegisterform').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            savesalesorderdata(formData);
        });

            function savesalesorderdata(formdata) {
                const id = $('#salesorderid').val() || 0;
                $.ajax({
                    type: "POST",
                    url: "{{ url('creditnotesavedata') }}",
                    contentType: false,
                    processData: false,
                    data: formdata,
                    dataType: "json",
                    beforeSend: showLoadingSpinner,
                    complete: hideLoadingSpinner,
                    error: handleAjaxError,
                    success: handleAjaxSuccess
                });
            }

        function showLoadingSpinner() {
            cardSection.block({
                message: `
                <div class="d-flex justify-content-center align-items-center">
                    <p class="mr-50 mb-50">Loading Please Wait...</p>
                    <div class="spinner-grow spinner-grow-sm text-white" role="status"></div>
                </div>`,
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
        }
        function hideLoadingSpinner() {
            cardSection.block({
                message: '',
                timeout: 1,
                css: {
                    backgroundColor: '',
                    color: '',
                    border: ''
                }
            });
        }
        function handleAjaxError(jqXHR, textStatus, errorThrown) {
            const errorMessages = {
                timeout: 'The request timed out. Please try again later',
                error: `An error occurred: ${errorThrown}`,
                abort: 'The request was aborted.',
                parsererror: 'Parsing JSON request failed.',
                default: `AJAX Error: ${textStatus}, ${errorThrown}`
            };
            toastrMessage('error', errorMessages[textStatus] || errorMessages.default, 'Error!');
        }
        function handleAjaxSuccess(response) {
            if (response.success) {
                handleSuccessResponse(response);
            } else if (response.errors) {
                handleValidationErrors(response.errors);
            } else if (response.errorv2) {
                handleGoodsDynamicValidationErrors();
            }
        }

        function handleSuccessResponse(response) {
            var id = $('#salesorderid').val() || 0;
            toastrMessage('success', 'Successfully saved messages', 'Save');
            $('#exampleModalScrollable').modal('hide');
            maingblIndex = id === 0 ? 0 : maingblIndex;
            const oTable = $('#creditnotedatatables').dataTable();
            oTable.fnDraw(false);
        }

        function handleValidationErrors(errors) {
            const errorMapping = {
                reference: '#reference-error',
                salesperson: '#salesperson-error',
                supplier: '#supplier-error',
                preparedate: '#preparedate-error',
                orderdate: '#orderdate-error',
                deliverydate: '#deliverydate-error',
                priceValidity: '#priceValidity-error',
                expiredate: '#expiredate-error',
                directwarehouse: {
                    selector: '#directwarehouse-error',
                    replace: {
                        from: "directwarehouse",
                        to: "station"
                    }
                },
                directpaymenterm: {
                    selector: '#directpaymenterm-error',
                    replace: {
                        from: "directpaymenterm",
                        to: "payment term"
                    }
                },
            };
            for (const [key, config] of Object.entries(errorMapping)) {
                if (errors[key]) {
                    const errorMessage = config.replace ? errors[key][0].replace(config.replace.from, config.replace.to) :
                        errors[key][0];
                    $(config.selector || config).html(errorMessage);
                }
            }
        }

        function handleGoodsDynamicValidationErrors() {

            for (let k = 1; k <= mm; k++) {
                const quantity = parseFloat($('#goodqty' + k).val()) || 0;
                const itmid = parseFloat($('#itemNameSl' + k).val()) || 0;
                const uom = parseFloat($('#uom' + k).val()) || 0;
                const unitprice = parseFloat($('#goodprice' + k).val()) || 0;
                highlightErrorField('#select2-itemNameSl' + k + '-container', itmid === 0);
                highlightErrorField('#select2-uom' + k + '-container', uom === 0);
                highlightErrorField('#goodqty' + k, quantity === 0);
                highlightErrorField('#goodprice' + k, unitprice === 0);
            }
        }

        function highlightErrorField(selector, condition) {
            if (condition) {
                $(selector).parent().css('background-color', errorcolor);
            }
        }

        $(document).on('change', '.form-control', function() {
            const errorElement = $(this).closest('.errorclear').find('.text-danger strong');
            errorElement.text('');
        });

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
        function numformat(val) {
            while (/(\d+)(\d{3})/.test(val.toString())) {
                val = val.toString().replace(/(\d+)(\d{3})/, '$1' + ',' + '$2');
            }
            return val;
        }
        $(document).ready(function() {
            creditnotelist();
        });
        $('body').on('click', '.addbutton', function() {
            setvaluestoempty();
        });
        function setvaluestoempty() {
                const modal = $("#exampleModalScrollable");
                modal.modal('show');
                modal.find('.modal-title').text('Add Credit Note');
                $("#slipdocumentlinkbtn").hide();
                $("#savebutton").find('span').text("Save").end().find("#savedicon").removeClass("fa-duotone fa-pen").addClass("fa-sharp fa-solid fa-floppy-disk");
                    resetSelect2Dropdowns(); // Reset Select2 dropdowns
                    clearInputFields(); // Clear input fields
                    resetUI(); // Reset UI elements
                    enableDropdownOptions(); // Enable all options in dropdowns
                    $('#statusdisplay').html(''); // Clear status display
        }
        function resetUI() {
            $("#goodsdynamictables > tbody").empty();
        }
        function enableDropdownOptions() {
            const dropdownOptions = [
                '#reference option',
                '#supplier option',
                '#directwarehouse option',
            ];
            dropdownOptions.forEach(option => {
                $(option).prop('disabled', false);
            });
        }
        function clearInputFields() {
            const fields = [
                '#orderdate',
                '#documentnumber',
                '#deliverydate',
                '#directorderdate',
                '#preparedate',
                '#expiredate',
                '#contactPerson',
                '#phone',
                '#address',
                '#salesorderid',
                '#filaname',
                '#filepath',
            ];
            fields.forEach(field => {
                $(field).val('');
            });
            // Set date to current date
            var currentdate = $('#currentdate').val();
            flatpickr('#preparedate', { // Initialize flatpickr with the desired configuration
                dateFormat: 'Y-m-d',
                defaultDate: currentdate,
                clickOpens: false,
                allowInput: false
            });
            flatpickr('#expiredate', {
                dateFormat: 'Y-m-d',
                minDate: 'today',
                defaultDate: currentdate,
                allowInput: false,
                clickOpens: true,
                onOpen: function(selectedDates, dateStr, instance) {
                    // Ensure the calendar opens to the minimum allowed date
                    instance.set('minDate', currentdate);
                }
            });
            $("#priceValidity").val('0');
            $("#directistaxable").val('0');
            // Clear error messages
            $('.rmerror').html('');
            $('.lbl').html('');
            // Uncheck checkbox
            // Get values with fallbacks
            const taxAllowance = $('#taxallow').val() || '0';
            const taxDefault = $('#taxdefault').val() || '0';
            const canEdit = @json($hasPermissiontaxable);
        // Determine if checkbox should be checked (both conditions must be true)
            const isTaxAllowed = taxAllowance === "Allow";
            const isDefaultTax = taxDefault === "Yes";
            const shouldBeChecked = isTaxAllowed && isDefaultTax;
            // Update checkbox state
            $('#directcustomCheck1').prop({
                    checked: shouldBeChecked,  // Check if both conditions met
                    disabled: !canEdit         // Disable if no edit permission
                }).val(shouldBeChecked ? '1' : '0');  // Set corresponding value
            // Toggle tax withholding row visibility based on permission
            $('#hidewitholdTr').toggle(canEdit);
            $('#itemrow').hide();
            $('#directpricetable').hide();
        }
        function resetSelect2Dropdowns() {
            const dropdowns = [
                '#reference',
                '#supplier',
                '#salesperson',
                '#directwarehouse',
                '#directpaymenterm'
            ];
            dropdowns.forEach(dropdown => {
                $(dropdown).select2('destroy').val(null).select2();
            });
        }
        $('#directcustomCheck1').click(function() {
            if ($('#directcustomCheck1').is(':checked')) {
                $('#directistaxable').val('1');
            } else {
                $('#directistaxable').val('0');
            }
            goodCalculateGrandTotal();
        });
        $('#directwarehouse').on('change', function() {
            $('#itemrow').show();
            $('#directpricetable').show();
            const warehouseId = $(this).val();
            const itemsToCheck = [];
            $('#goodsdynamictables > tbody > tr').each(function() {
                const itemId = $(this).find('.eName').val();
                itemsToCheck.push(itemId);
            });
            let length = itemsToCheck.length;
            if (length === 0) {
                //toastrMessage('error', 'Please add items to check balance', 'Error');
                return false;
            } else {
                    $.ajax({
                    type: "POST",
                    url: "{{ url('getstorebalancedynamic') }}",
                    data: {
                        warehouse_id: warehouseId,
                        item_ids: itemsToCheck  // Array of pure item IDs
                    },
                    success: function (response) {
                        updateDynamicTableWithQuantities(response);
                    }
                });
            }

            console.log('itemsToCheck=', itemsToCheck);
        });

        // Assuming you've received the API response in a variable called 'response'
function updateDynamicTableWithQuantities(response) {
    // Cache table reference and create a map for faster lookup
    const $table = $('#goodsdynamictables');
    const itemMap = {};
    // Create a mapping of item IDs to their data first
    response.data.forEach(item => {
        itemMap[item.item_id] = item.qty_on_hand;
    });
    // Process all rows in a single pass
    $table.find('select.eName').each(function() {
        const $select = $(this);
        const itemId = $select.val();
        const qtyOnHand = itemMap[itemId];
        if (qtyOnHand !== undefined) {
            const $row = $select.closest('tr');
            const $qty=$row.find('.goodqty').val()||0;
            $row.find('.goodqtyonhand').val(qtyOnHand);
            if(qtyOnHand<=$qty){
                toastrMessage('error', 'Quantity should not be greater than quantity on hand', 'Error');
                $row.find('.goodqty').val('');
                $row.find('.goodprice').val('');
                $row.find('.goodtotal').val('');
                const $priceSelect = $row.find('.defprice')
                .empty()
                .append($('<option>', {
                    value: '',
                    text: 'Select Price Type',
                    selected: true,
                    disabled: true
                }));

                    $priceSelect.select2({
                    placeholder: 'Select Price Type',
                    minimumResultsForSearch: Infinity // Hides search for small lists
                });
            }
        }
    });
    goodCalculateGrandTotal();
}


        function creditorsval() {
            const salesordertables = $('#creditorsdatatables').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                fixedHeader: true,
                searchHighlight: true,
                destroy: true,
                autoWidth: false,
                lengthMenu: [
                    [50, 100],
                    [50, 100]
                ],
                pagingType: "simple",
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
                buttons: [{
                    text: `@can('PO-Addss')<i data-feather="plus"></i> Add @endcan`,
                    className: `@can('PO-Addss') btn btn-gradient-info btn-sm addbutton @endcan`,
                    action: function() {
                        /* Button action */
                    },
                    init: function(api, node) {
                        if (!@json(auth()->user()->can('PO-Addss'))) {
                            $(node).hide();
                        }
                    }
                }],
                ajax: {
                    url: "{{ url('creditorslist') }}",
                    type: 'GET',
                    beforeSend: function() {
                        blockUI(true);
                    },
                    complete: function() {
                        blockUI(false);
                        setFocus('creditorsdatatables',creditorsmaingblIndex);
                    },
                },
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'customerCode',
                        name: 'customerCode'
                    },
                    {
                        data: 'supplier',
                        name: 'supplier'
                    },
                    {
                        data: 'TIN',
                        name: 'TIN'
                    },
                    {
                        data: 'preparedate',
                        name: 'TIpreparedateN'
                    },
                    {
                        data: 'expiredate',
                        name: 'expiredate'
                    },
                    {
                        data: 'total_netpay',
                        name: 'total_netpay',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        width: '3%'
                    },
                ],
                columnDefs: [
                    {
                        targets: 7,
                        render: function(data) {
                            return `<a class="DocPrInfo" href="javascript:void(0)" data-id=${data} data-from='creditors' title="View sales Orders">
                                <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                            </a>`;
                        }
                    }
                ],
            });
        }
        function creditnotelist() {
            const salesordertables = $('#creditnotedatatables').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                fixedHeader: true,
                searchHighlight: true,
                destroy: true,
                autoWidth: false,
                lengthMenu: [
                    [50, 100],
                    [50, 100]
                ],
                pagingType: "simple",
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
                buttons: [{
                    text: `@can('Creditnote-Add')<i data-feather="plus"></i> Add @endcan`,
                    className: `@can('Creditnote-Add') btn btn-gradient-info btn-sm addbutton @endcan`,
                    action: function() {
                        /* Button action */
                    },
                    init: function(api, node) {
                        if (!@json(auth()->user()->can('Creditnote-Add'))) {
                            $(node).hide();
                        }
                    }
                }],
                ajax: {
                    url: "{{ url('creditnotelist') }}",
                    type: 'GET',
                    beforeSend: function() {
                        blockUI(true);
                    },
                    complete: function() {
                        blockUI(false);
                        setFocus('creditnotedatatables',maingblIndex);
                    },
                },
                columns: [
                    {
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'documentumber',
                        name: 'documentumber'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'supllier',
                        name: 'supllier'
                    },
                    {
                        data: 'TIN',
                        name: 'TIN'
                    },
                    {
                        data: 'station',
                        name: 'station'
                    },
                    {
                        data: 'preparedate',
                        name: 'preparedate'
                    },
                    {
                        data: 'expiredate',
                        name: 'expiredate'
                    },
                    {
                        data: 'netpay',
                        name: 'netpay',
                        render: $.fn.dataTable.render.number(',', '.', 2, '')
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        width: '3%'
                    },
                ],
                columnDefs: [{
                        targets: 9,
                        render: function(data) {
                            const statusInfo = getStatusInfo(data);
                            return `<span class="font-weight-medium text-${statusInfo.color}"><b>${statusInfo.text}</b></span>`;
                        }
                    },
                    {
                        targets: 10,
                        render: function(data) {
                            return `<a class="DocPrInfo" href="javascript:void(0)" data-id=${data} data-from='creditnotes' title="View sales Orders">
                                <i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i>
                            </a>`;
                        }
                    }
                ]
            });
        }
        function blockUI(state) {
            cardSection.block({
                message: state ?
                    '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>' :
                    '',
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                },
                timeout: state ? 0 : 1
            });
        }
        function getStatusInfo(status) {
            const statusMap = {
                0: {
                    text: 'Draft',
                    color: 'secondary'
                },
                1: {
                    text: 'Pending',
                    color: 'warning'
                },
                2: {
                    text: 'Verified',
                    color: 'primary'
                },
                3: {
                    text: 'Approved',
                    color: 'success'
                },
                4: {
                    text: 'Void',
                    color: 'danger'
                },
                5: {
                    text: 'Reject',
                    color: 'danger'
                },
                6: {
                    text: 'Reject',
                    color: 'danger'
                },
                7: {
                    text: 'Reviewed',
                    color: 'primary'
                },
                8: {
                    text: 'Expired',
                    color: 'danger'
                }
            };
            return statusMap[status] || {
                text: '--',
                color: 'muted'
            };
        }
        function setFocus(tables,index) {
            $($(`#${tables} tbody > tr`)[index]).addClass('selected');
        }
        $('#creditnotedatatables tbody').on('click', 'tr', function() {
            $('#creditnotedatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            maingblIndex = $(this).index();
        });
        $('#creditorsdatatables tbody').on('click', 'tr', function() {
            $('#creditorsdatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            creditorsmaingblIndex = $(this).index();
        });
        $('#creditorsdatatablespercustomer tbody').on('click', 'tr', function() {
            $('#creditorsdatatablespercustomer tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            customermaingblIndex = $(this).index();
        });
    </script>
@endsection