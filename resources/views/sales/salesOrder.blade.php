@extends('layout.app1')
@section('title')
@endsection
@section('styles')
    <link rel="stylesheet" href="{{ asset('fontawesome6/pro/css/all.min.css') }}">
@endsection
@section('content')
  @can('Salesorder-View')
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
                                <h3 class="card-title">Sales Order
                                    <input type="hidden" name="currentdate" id="currentdate" class="form-control"
                                        value="{{ $todayDate }}" readonly />
                                        <input type="hidden" name="salesorderistoabove" id="salesorderistoabove" class="form-control"
                                        value="{{ $isabove }}" readonly />
                                        <input type="hidden" name="costType" id="costType" class="form-control" value="{{ $cosetype }}"  readonly/>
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
                            <div class="col-xl-12 col-lg-12">
                                <div class="card-datatable">
                                    <div style="width:98%; margin-left:1%" class="" id="table-block">
                                        <table id="salesorderdatatables"
                                            class="display table-bordered table-striped table-hover dt-responsive mb-0"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2">#</th>
                                                    <th rowspan="2" style="text-align: center;">Sales Order#</th>
                                                    <th rowspan="2" style="text-align: center;">Purchase Order#</th>
                                                    <th rowspan="2" style="text-align: center;">Reference</th>
                                                    <th colspan="2" style="text-align: center;">Customer</th>
                                                    <th rowspan="2" style="text-align: center;">Station</th>
                                                    <th rowspan="2" style="text-align: center;">Sales Person</th>
                                                    <th rowspan="2" style="text-align: center;">Order Date</th>
                                                    <th rowspan="2" style="text-align: center;">Require Date</th>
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
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
  @endcan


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
                                                    name="supplier" id="supplier" data-placeholder="Select customer">
                                                    <option></option>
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
                                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2 errorclear" id="supplierduv">
                                                <label strong style="font-size: 14px;">Sales Person <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control form-control-lg selectclass"
                                                    name="salesperson" id="salesperson"
                                                    data-placeholder="Select salesperson">
                                                    <option></option>
                                                    @foreach ($user as $key)
                                                        <option value="{{ $key->id }}">
                                                            {{ $key->FullName }},
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="salesperson-error" class="rmerror"></strong>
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
                                                <label strong style="font-size: 14px;">Purchase Order# </label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="OrderNo" id="OrderNo"
                                                        class="form-control" placeholder="Purchase Order#" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="date-error" class="rmerror"></strong>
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
                                            <div class="col-xl-6 col-lg-12 errorclear">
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
                                        <div class="row">
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Order Date <b
                                                        style="color:red;">*</b></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="orderdate" id="orderdate"
                                                        class="form-control flatpickr-basic flatpickr-input active"
                                                        placeholder="YYYY-MM-DD" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="orderdate-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Require Date <b
                                                        style="color:red;">*</b></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" name="deliverydate" id="deliverydate"
                                                        class="form-control flatpickr-basic flatpickr-input active"
                                                        placeholder="YYYY-MM-DD" />
                                                </div>
                                                <span class="text-danger">
                                                    <strong id="deliverydate-error" class="rmerror"></strong>
                                                </span>
                                            </div>
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Validity Days <b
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
                                            <div class="col-xl-2 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Expire Date <b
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
                                            <div class="col-xl-3 col-md-6 col-sm-12 mb-2 errorclear">
                                                <label strong style="font-size: 14px;">Payment Term <b
                                                        style="color:red;">*</b></label>
                                                <select class="select2 form-control form-control-lg selectclass"
                                                    name="directpaymenterm" id="directpaymenterm"
                                                    data-placeholder="Select Payment Term">
                                                    <option selected disabled value=""></option>
                                                    <option value="Imidiate Payment">Imidiate Payment</option>
                                                    <option value="Next 7 days"> Next 7 days</option>
                                                    <option value="Next 15 days"> Next 15 days</option>
                                                    <option value="Next 30 days"> Next 30 days</option>
                                                </select>
                                                <span class="text-danger">
                                                    <strong id="directpaymenterm-error" class="rmerror"></strong>
                                                </span>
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
                                                        <th colspan="3"
                                                            style="text-align:left;background-color: #FFFFFF;border:none;padding:0px;">
                                                            <button type="button" name="goodadds" id="goodadds"
                                                                class="btn btn-success btn-sm"><i
                                                                    data-feather='plus'></i>Add</button>
                                                        </th>
                                                        <th colspan="1" style="text-align: right;">Total</th>
                                                        <th id="qtytotal"></th>
                                                        <th></th>
                                                        <th id="unitpricetotal"></th>
                                                        <th id="goodpricetotal"></th>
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
                                            <td style="text-align: center;"><label id="directnumberofItemsLbl" strong
                                                    style="font-size: 16px; font-weight: bold;">0</label></td>
                                        </tr>
                                        <tr id="hidewitholdTr">
                                            <td colspan="3" style="text-align: center;">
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
                                    </table>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" placeholder="salesorderid" class="form-control" name="salesorderid"
                            id="salesorderid" readonly />
                        <input type="hidden" placeholder="documentnumber" class="form-control" name="documentnumber"
                            id="documentnumber" readonly />
                        <input type="hidden" placeholder="sub total" class="form-control" name="directsubtotali"
                            id="directsubtotali" readonly />
                        <input type="hidden" placeholder="tax" class="form-control" name="directtaxi" id="directtaxi"
                            readonly />
                        <input type="hidden" placeholder="grand Total" class="form-control" name="directgrandtotali"
                            id="directgrandtotali" readonly />
                        <input type="hidden" placeholder="withold" class="form-control" name="directwitholdingAmntin"
                            id="directwitholdingAmntin" readonly />
                        <input type="hidden" placeholder="Vat" class="form-control" name="directvatAmntin"
                            id="directvatAmntin" readonly />
                        <input type="hidden" placeholder="net pay" class="form-control" name="directnetpayin"
                            id="directnetpayin" readonly />
                        <input type="hidden" placeholder="is taxable" class="form-control" name="directistaxable"
                            id="directistaxable" readonly />
                    </div>
                    <div class="modal-footer">
                        @can('Salesorder-Add')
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
                    <h5 class="modal-title" id="exampleModalScrollableTitle">Sales Order infomation</h5>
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
                                            data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            <span class="lead collapse-title">Sales Order Details</span>
                                            <span id="" style="font-size:16px;"></span>
                                        </div>
                                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                                            data-parent="#accordionExample">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-12"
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
                                                                        <td><label strong style="font-size: 12px;">Sales
                                                                                Order #
                                                                                : </label></td>
                                                                        <td><b><label id="infosalesorder" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Purchase
                                                                                order#
                                                                                : </label></td>
                                                                        <td><b><label id="infopurchaseorderno" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><label strong style="font-size: 12px;">Sales
                                                                                Person
                                                                                : </label></td>
                                                                        <td><b><label id="infosalesperson" strong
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
                                                                    <tr class="infodirect">
                                                                        <td><label strong style="font-size: 12px;">Order
                                                                                Date: </label></td>
                                                                        <td><b><label id="inforderdate" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="infodirect">
                                                                        <td><label strong style="font-size: 12px;">Required
                                                                                Date: </label></td>
                                                                        <td><b><label id="infodeliverdate" strong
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
                                                                    <tr class="infodirect">
                                                                        <td><label strong style="font-size: 12px;">Payment
                                                                                Term: </label></td>
                                                                        <td><b><label id="infopaymenterm" strong
                                                                                    style="font-size: 12px;"></label></b>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-12" id="directsupplyinformationdiv">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="card-title">Supplier Information</h6>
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
                                                                <div class="divider divider-secondary">
                                                                    <div class="divider-text"><b>Shipment Information</b>
                                                                    </div>
                                                                </div>
                                                                <table class="table-responsive">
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
                                                                <div class="divider divider-secondary">
                                                                    <div class="divider-text"><b>Memo</b></div>
                                                                </div>
                                                                <table class="table-responsive">
                                                                    <tr>
                                                                        <td><label id="purchaseorderinfomemo"
                                                                                class="purchaseorderinfomemo" strong
                                                                                style="font-size: 12px;"></label></td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-12"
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
                                                    <div class="col-xl-2 col-lg-3"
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
                                @can('Salesorder-Edit')
                                    <button type="button" id="poeditbutton" class="btn btn-outline-dark"><i
                                            class="fa-sharp fa-solid fa-pen"></i> Edit</button>
                                    <button type="button" id="salesorderextendbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-sharp fa-solid fa-forward"></i> Extend</button>
                                @endcan
                                @can('Salesorder-Void')
                                    <button type="button" id="povoidbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-xmark"></i> Void</button>
                                    <button type="button" id="poundovoidbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-undo"></i> Undo Void</button>
                                @endcan
                                @can('Salesorder-Reject')
                                    <button type="button" id="poundorejectbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-undo"></i> Undo Reject</button>
                                    <button type="button" id="porejectbuttoninfo" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-trash-xmark"></i> Reject</button>
                                @endcan
                                <button type="button" id="poprintbutton" class="btn btn-outline-dark"><i
                                        data-feather="printer" class="mr-25"></i>Print</button>
                            </div>
                            <div class="col-xl-6 col-lg-12" style="text-align:right;">
                                @can('Salesorder-Pending')
                                    <button type="button" id="pobacktodraft" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Back To Draft</button>
                                    <button type="button" id="popending" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Chage To Pending</button>
                                @endcan
                                @can('Salesorder-Verify')
                                    <button type="button" id="pobacktopending" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Back To Pending</button>
                                    <button type="button" id="poverify" class="btn btn-outline-dark"><i
                                            class="fa-solid fa-badge-check"></i>Verify</button>
                                @endcan
                                @can('Salesorder-Approve')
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
                                <label strong style="font-size: 14px;">Expire Date </label>
                                <div class="input-group ">
                                    <input type="text" name="oldExpireDate" id="oldExpireDate" class="form-control"
                                        placeholder="Expire Date" readonly />
                                </div>
                                <span class="text-danger">
                                    <strong id="oldExpireDate-error"></strong>
                                </span>
                            </div>
                            <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                <label strong style="font-size: 14px;">Extended Day </label>
                                <div class="input-group ">
                                    <input type="text" name="extendExpireDate" id="extendExpireDate"
                                        class="form-control" placeholder="Expire Date" readonly />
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
    <!-- Modal to add new user Ends-->
    <div class="modal modal-slide-in event-sidebar fade" id="modals-slide-in" data-keyboard="false"
        data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true"
        style="overflow-y:scroll;">
        <div class="modal-dialog modal-dialog-scrollable sidebar-xl" style="width: 30%;">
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
                url: "{{ url('sovoid') }}",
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
            $.ajax({
                type: 'GET',
                url: `{{ url('salesorderedit') }}/${id}`,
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
            updateSelect2('#directwarehouse', response.salesorder[0].store_id, false);
            updateSelect2('#directpaymenterm', response.salesorder[0].paymenterm, false);
            updateSelect2('#salesperson', response.salesorder[0].user_id, false);
            $('#orderdate').val(response.salesorder[0].orderdate);
            $('#deliverydate').val(response.salesorder[0].deliverydate);
            $('#contactPerson').val(response.salesorder[0].contactperson);
            $('#directistaxable').val(response.salesorder[0].istaxable);
            $('#phone').val(response.salesorder[0].phone);
            $('#address').val(response.salesorder[0].address);
            $('#filename').val(response.salesorder[0].name);
            $('#filepath').val(response.salesorder[0].path);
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
            $('#directcustomCheck1').prop('checked', response.salesorder[0].istaxable == 1);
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
                const tableRow = generateTableRow(jj, mm, value);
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
        function generateTableRow(jj, mm, value) {
            return `
                <tr id="row${jj}">
                    <td style="text-align:center;">${jj}</td>
                    <td><select id="itemNameSl${mm}" class="select2 form-control form-control-lg eName" onchange="goodchanges(this)" name="row[${mm}][itemid]"></select></td>
                    <td><select id="uom${mm}" class="select2 form-control uom" onchange="goodchanges(this)" name="row[${mm}][uom]"></select></td>
                    <td><input type="text" name="row[${mm}][qauntityonhand]" placeholder="Qty On Hand" id="goodqtyonhand${mm}"  value="${value.miqty}" class="goodqtyonhand form-control" readonly/></td>
                    <td><input type="text" name="row[${mm}][qauntity]" placeholder="Quantity" id="goodqty${mm}" value="${value.quantity}" class="goodqty form-control"  onkeypress="return ValidateNum(event);"/></td>
                    <td><select id="defprice${mm}" class="select2 form-control defprice" onchange="defpricechanges(this)" name="row[${mm}][defprice]"></select></td>
                    <td><input type="text" name="row[${mm}][unitprice]" placeholder="Price" id="goodprice${mm}" value="${value.unit_price}" class="goodprice form-control" ondblclick="calculateaftervat(this)" onkeypress="return ValidateNum(event);" readonly/></td>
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
                </tr>
            `;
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
            var oTable = $('#salesorderdatatables').dataTable();
            oTable.fnDraw(false);
        }
        $('#priceValidity').on('change keyup', function() {
            var date = new Date($('#currentdate').val());
            var priceValidity = parseInt($('#priceValidity').val());
            date.setDate(date.getDate() + priceValidity);
            $("#expiredate").datepicker({
                dateFormat: "yy-mm-dd"
            }).datepicker('setDate', date);
        });
        $('body').on('click', '.DocPrInfo', function() {
            var recordId = $(this).data('id');
            $('#recordIds').val(recordId);
            salesorderinformation(recordId);
        });

        function salesorderinformation(recordId) {
            blockUI(cardSection, 'Loading Please Wait...');
            $.ajax({
                type: "GET",
                url: "{{ url('infosalesorderlist') }}/" + recordId,
                complete: () => {
                    unblockUI(cardSection);
                    $("#collapseOne").collapse('show');
                    $('#docInfoModal').modal('show');
                },
                success: function(response) {
                    $('#infosuppid').html(response.salesorder[0].Code);
                    $('#infsupname').html(response.salesorder[0].supllier);
                    $('#infosupptin').html(response.salesorder[0].TIN);
                    $('#inforefernce').html(response.salesorder[0].reference);
                    $('#infosalesperson').html(response.salesorder[0].username);
                    $('#infopreparedate').html(response.salesorder[0].preparedate);
                    $('#inforderdate').html(response.salesorder[0].orderdate);
                    $('#infodeliverdate').html(response.salesorder[0].deliverydate);
                    $('#infowarehouse').html(response.salesorder[0].station);
                    $('#infosalesorder').html(response.salesorder[0].docno);
                    $('#infopaymenterm').html(response.salesorder[0].paymenterm);
                    $('#storehidden').val(response.salesorder[0].store_id);
                    $('#recordIds').val(response.salesorder[0].id);
                    $('#directinfosubtotalLbl').html(numformat(response.salesorder[0].subtotal));
                    $('#directinfotaxLbl').html(numformat(response.salesorder[0].tax));
                    $('#directinfograndtotalLbl').html(numformat(response.salesorder[0].grandtotal));
                    $('#directinfowitholdingAmntLbl').html(numformat(response.salesorder[0].withold));
                    $('#directinfonetpayLbl').html(numformat(response.salesorder[0].netpay));
                    $('#directinfovatAmntLbl').html(numformat(response.salesorder[0].vat));
                    $('#directnetpayLbl').html(response.salesorder[0].netpay);
                    $('#supplierinfovatTitleLbl').html(`Vat(${response.salesorder[0].vatpercent}%)`);
                    $('#directnumberofItemsLbl').html(response.salesorder[0].items);
                    $('#purchaseorderinfomemo').html(response.salesorder[0].memo);
                    $('#infocontactaddress').html(response.salesorder[0].address);
                    $('#infocontactphone').html(response.salesorder[0].phone);
                    $('#infocontactperson').html(response.salesorder[0].contactperson);
                    $('#infoexpiredate').html(response.salesorder[0].expiredate);
                    $('#infopurchaseorderno').html(response.salesorder[0].purchaseorderno);
                    $('#infovaliditydays').html(response.salesorder[0].pricevalidity+' days Expired on '+response.salesorder[0].expiredate);
                    toggleTaxableFields(response.salesorder[0].istaxable);
                    togglevatFields(response.salesorder[0].vat);
                    toggleWithholdingFields(response.salesorder[0].withold);
                    showbuttondependonstat(response.salesorder[0].docno, response.salesorder[0].status);
                    setminilog(response.actions);
                    directgoodlist(recordId);
                    let path = response.salesorder[0].path;
                    path = (path === undefined || path === null || path === '') ? 'EMPTY' : path;
                    switch (path) {
                        case 'EMPTY':
                            var iframe = $('#pdfviewer')[0];
                            var doc = iframe.contentDocument || iframe.contentWindow.document;
                            doc.open();
                            // Write a simple HTML structure with the text
                            var text = "No Document Attached";
                            doc.write('<html><body><h1>' + text + '</h1></body></html>');
                            // Close the document to apply changes
                            doc.close();
                            break;
                        default:
                            viewsalesorderattachment(recordId);
                            break;
                    }
                }
            });
        }

        function viewsalesorderattachment(id) {
            $.ajax({
                type: "GET",
                url: "{{ url('downloadsalesorderattachment') }}/" + id,
                xhrFields: {
                    responseType: 'blob' // important for handling binary data
                },
                success: function(response) {
                    var blobUrl = URL.createObjectURL(response);
                    $('#pdfviewer').attr('src', blobUrl);
                },
                error: function(xhr) {
                    toastrMessage('error', 'An error occurred while loading the PDF.', 'Error!');
                }
            });
        }
        function toggleTaxableFields(isTaxable) {
            const isTaxableVisible = isTaxable === 1;
            $('#supplierinfotaxtr').toggle(isTaxableVisible);
            $('#supplierinforandtotaltr').toggle(isTaxableVisible);
        }
        function toggleWithholdingFields(withold) {
            const isWithholdingVisible = parseFloat(withold) > 0;
            $('#visibleinfowitholdingTr, #directinfonetpayTr').toggle(isWithholdingVisible);
        }
        function togglevatFields(vat) {
            const isVatVisible = parseFloat(vat) >0;
            $('#directinfovatTr').toggle(isVatVisible);
        }
        function setminilog(actions) {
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
            $('#ulist').empty();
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
            $('#ulist').append(list);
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
                url: `{{ url('salesorderaction') }}/${id}/${status}`,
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
                showbuttondependonstat(response.pno, response.status);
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
            $('#salesorderdatatables').DataTable().draw(false);
            $('#docInfoModal').modal('hide');
        }

        function showbuttondependonstat(pe, status) {
            switch (status) {
                case 0:
                    $('#popending').show();
                    $('#poeditbutton').show();
                    $('#povoidbuttoninfo').show();
                    $('#porejectbuttoninfo').show();
                    $('#poprintbutton').hide();
                    $('#poundovoidbuttoninfo').hide();
                    $('#poundorejectbuttoninfo').hide();
                    $('#poverify').hide();
                    $('#poapproved').hide();
                    $('#pobacktodraft').hide();
                    $('#pobacktopending').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-secondary font-weight-medium"><b> ' + pe + ' Draft</b>');
                    break;
                case 1:
                    $('#poverify').show();
                    $('#poeditbutton').show();
                    $('#povoidbuttoninfo').show();
                    $('#porejectbuttoninfo').show();
                    $('#pobacktodraft').show();
                    $('#poprintbutton').hide();
                    $('#poundorejectbuttoninfo').hide();
                    $('#poundovoidbuttoninfo').hide();
                    $('#popending').hide();
                    $('#poapproved').hide();
                    $('#pobacktopending').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-warning font-weight-medium"><b> ' + pe + ' Pending</b>');
                    break;
                case 2:
                    $('#poapproved').show();
                    $('#poeditbutton').show();
                    $('#povoidbuttoninfo').show();
                    $('#porejectbuttoninfo').show();
                    $('#pobacktopending').show();
                    $('#poprintbutton').hide();
                    $('#poverify').hide();
                    $('#poundorejectbuttoninfo').hide();
                    $('#poundovoidbuttoninfo').hide();
                    $('#popending').hide();
                    $('#pobacktodraft').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-primary font-weight-medium"><b> ' + pe + ' Verified</b>');
                    break;
                case 3:
                    $('#povoidbuttoninfo').show();
                    $('#porejectbuttoninfo').show();
                    $('#poprintbutton').show();
                    $('#poeditbutton').hide();
                    $('#poverify').hide();
                    $('#poundorejectbuttoninfo').hide();
                    $('#poundovoidbuttoninfo').hide();
                    $('#popending').hide();
                    $('#poapproved').hide();
                    $('#pobacktopending').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-success font-weight-medium"><b> ' + pe + ' Approved</b>');
                    break;
                case 4:
                    $('#poundovoidbuttoninfo').show();
                    $('#poeditbutton').hide();
                    $('#povoidbuttoninfo').hide();
                    $('#porejectbuttoninfo').hide();
                    $('#poprintbutton').hide();
                    $('#poverify').hide();
                    $('#poundorejectbuttoninfo').hide();
                    $('#popending').hide();
                    $('#poapproved').hide();
                    $('#pobacktopending').hide();
                    $('#pobacktodraft').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-danger font-weight-medium"><b> ' + pe + ' Void</b>');
                    break;
                case 5:
                    $('#poundorejectbuttoninfo').show();
                    $('#poundovoidbuttoninfo').hide();
                    $('#poeditbutton').hide();
                    $('#povoidbuttoninfo').hide();
                    $('#porejectbuttoninfo').hide();
                    $('#poprintbutton').hide();
                    $('#poverify').hide();
                    $('#popending').hide();
                    $('#poapproved').hide();
                    $('#pobacktopending').hide();
                    $('#pobacktodraft').hide();
                    $('#salesorderextendbuttoninfo').hide();
                    $('#infoStatus').html('<span class="text-danger font-weight-medium"><b> ' + pe + ' Rejected</b>');
                    break;
                case 8:
                    $('#poundorejectbuttoninfo').hide();
                    $('#poundovoidbuttoninfo').hide();
                    $('#poeditbutton').hide();
                    $('#povoidbuttoninfo').hide();
                    $('#porejectbuttoninfo').hide();
                    $('#poprintbutton').hide();
                    $('#poverify').hide();
                    $('#popending').hide();
                    $('#poapproved').hide();
                    $('#pobacktopending').hide();
                    $('#pobacktodraft').hide();
                    $('#salesorderextendbuttoninfo').show();
                    $('#infoStatus').html('<span class="text-danger font-weight-medium"><b> ' + pe + ' Expired</b>');
                    break;
                default:
                    break;
            }
        }

        function directgoodlist(id) {
            const tableId = '#directgoodsinfodatatables';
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
                    url: `{{ url('salesorderdetails') }}/${id}`,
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
                    $('#directinfonumberofItemsLbl').html(totalRows);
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
            goodsappendtable(jj, mm);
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
            var ind;
            switch (type) {
                case 'Goods':
                    $('#goodsdynamictables > tbody > tr').each(function(index, el) {
                        $(this).children('td').first().text(++index);
                        $('#directnumberofItemsLbl').html(index);
                        ind = index;
                        jj = ind;
                    });
                    break;
                default:
                    $('#directdynamicTablecommdity > tbody > tr').each(function(index, el) {
                        $(this).children('td').first().text(++index);
                        $('#directnumberofItemsLbl').html(index);
                        ind = index;
                        jj = ind;
                    });
                    break;
            }
        }
        function goodsappendtable(jj, mm) {
            const tables = `<tr id="row${jj}">
                        <td style="text-align:center;">${jj}</td>
                        <td><select id="itemNameSl${mm}" class="select2 form-control form-control-lg eName" onchange="goodchanges(this)" name="row[${mm}][itemid]"></select></td>
                        <td><select id="uom${mm}" class="select2 form-control uom" onchange="goodchanges(this)" name="row[${mm}][uom]"></select></td>
                        <td><input type="text" name="row[${mm}][qauntityonhand]" placeholder="Qty On Hand" id="goodqtyonhand${mm}" class="goodqtyonhand form-control" readonly/></td>
                        <td><input type="text" name="row[${mm}][qauntity]" placeholder="Quantity" id="goodqty${mm}" class="goodqty form-control" onkeypress="return ValidateNum(event);"/></td>
                        <td><select id="defprice${mm}" class="select2 form-control defprice" onchange="defpricechanges(this)" name="row[${mm}][defprice]"></select></td>
                        <td><input type="text" name="row[${mm}][unitprice]" placeholder="Unit Price" id="goodprice${mm}" class="goodprice form-control" ondblclick="calculateaftervat(this)" onkeypress="return ValidateNum(event);" readonly/></td>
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
                url: "{{ url('salesgoodsuom') }}/" + itemid+"/"+store,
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
                    let avalaiblequantity=parseFloat(getconfirmedquantity)-parseFloat(pendinquantityinstore);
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
                if (isabove === 0 && qty > qtyonhand) {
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
            console.log('shouldApplyWithhold=',shouldApplyWithhold);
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
            getstockbalancelist(itemId, store);
        });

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
                    url: `{{ url('salesgetgoodstorebalance') }}/${itemId}/${store}`,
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
                            ? 'N/A'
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
                    const intVal = (i) => typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i ===
                        'number' ? i : 0;
                    const qty = api.column(2).data().reduce((a, b) => intVal(a) + intVal(b), 0);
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
                    url: "{{ url('saveordersavedata') }}",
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
            toastrMessage('error', errorMessages[textStatus] || errorMessages.default, 'Error');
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
            const oTable = $('#salesorderdatatables').dataTable();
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
            console.log('Good Logic');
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
        $('body').on('click', '.addbutton', function() {
            setvaluestoempty();
        });

        function setvaluestoempty() {
            const modal = $("#exampleModalScrollable");
            modal.modal('show');
            modal.find('.modal-title').text('Add Sales Order');
            $("#slipdocumentlinkbtn").hide();
            $("#savebutton")
                .find('span')
                .text("Save")
                .end() // Go back to the #savebutton element
                .find("#savedicon")
                .removeClass("fa-duotone fa-pen") // Remove unnecessary classes
                .addClass("fa-sharp fa-solid fa-floppy-disk"); // Add the desired class
            // Reset Select2 dropdowns
            resetSelect2Dropdowns();
            // Clear input fields
            clearInputFields();
            // Reset UI elements
            resetUI();
            // Enable all options in dropdowns
            enableDropdownOptions();
            // Clear status display
            $('#statusdisplay').html('');
        }
        resetSelect2Dropdowns
        $(document).ready(function() {
            salesorderlist();
        });

        function resetUI() {
            // Clear tables
            $("#goodsdynamictables > tbody").empty();
            appendynamictables();
        }

        function enableDropdownOptions() {
            const dropdownOptions = [
                '#reference option',
                '#supplier option',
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
                '#memo'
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
            $("#priceValidity").val('0');
            $("#directistaxable").val('0');
            // Clear error messages
            $('.rmerror').html('');
            // Uncheck checkbox
            $('#directcustomCheck1').prop('checked', false);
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

        function salesorderlist() {
            const salesordertables = $('#salesorderdatatables').DataTable({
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
                    text: `@can('Salesorder-Add')<i data-feather="plus"></i> Add @endcan`,
                    className: `@can('Salesorder-Add') btn btn-gradient-info btn-sm addbutton @endcan`,
                    action: function() {
                        /* Button action */
                    },
                    init: function(api, node) {
                        if (!@json(auth()->user()->can('Salesorder-Add'))) {
                            $(node).hide();
                        }
                    }
                }],
                ajax: {
                    url: "{{ url('salesorderlist') }}",
                    type: 'GET',
                    beforeSend: function() {
                        blockUI(true);
                    },
                    complete: function() {
                        blockUI(false);
                        setFocus();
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
                        data: 'purchaseorderno',
                        name: 'purchaseorderno'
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
                        data: 'username',
                        name: 'username'
                    },
                    {
                        data: 'preparedate',
                        name: 'preparedate'
                    },
                    {
                        data: 'orderdate',
                        name: 'orderdate'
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
                        targets: 12,
                        render: function(data) {
                            const statusInfo = getStatusInfo(data);
                            return `<span class="font-weight-medium text-${statusInfo.color}"><b>${statusInfo.text}</b></span>`;
                        }
                    },
                    {
                        targets: 13,
                        render: function(data) {
                            return `<a class="DocPrInfo" href="javascript:void(0)" data-id=${data} title="View sales Orders">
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

        function setFocus() {
            $($('#salesorderdatatables tbody > tr')[maingblIndex]).addClass('selected');
        }
        $('#salesorderdatatables tbody').on('click', 'tr', function() {
            $('#salesorderdatatables tbody > tr').removeClass('selected');
            $(this).addClass('selected');
            maingblIndex = $(this).index();
        });
    </script>
@endsection
