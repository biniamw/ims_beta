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
                    <div class="card">
                        <div class="card-header border-bottom">
                            <div class="row">
                                <h3 class="col-xl-4 col-lg-12 card-title">Proforma Invoice
                                    <button type="button" class="btn btn-icon btn-icon rounded-circle btn-flat-info waves-effect btn-sm" onclick="proformatablesrefresh()"><i data-feather="refresh-cw"></i></button>
                                    <input type="hidden" class="form-control" name="proformapriceupdatepermission" id="proformapriceupdatepermission" value="{{ auth()->user()->can('Proforma-price-update') ? 1 : 0 }}" readonly/>
                                    <input type="hidden" class="form-control" name="localcost" id="localcost" value="{{ auth()->user()->can('Local-item-cost-view') ? 1 : 0 }}" readonly/>
                                    <input type="hidden" class="form-control" name="importcost" id="importcost" value="{{ auth()->user()->can('Import-item-cost-view') ? 1 : 0 }}" readonly/>
                                </h3>
                                <div class="col-xl-4 col-lg-12">
                                    <label strong style="font-size: 12px;font-weight:bold;">Fiscal Year</label>
                                    <select class="select2 form-control" name="fiscalyear" id="fiscalyear">
                                        @foreach ($fiscalyears as $fiscalyears)
                                            <option value="{{ $fiscalyears->FiscalYear }}">{{ $fiscalyears->Monthrange }}</option>
                                        @endforeach 
                                    </select>
                                </div>
                                <div class="col-xl-4 col-lg-12">
                                    <label strong style="font-size: 12px;font-weight:bold;">Point of sales</label>
                                    <select data-column="6" class="selectpicker form-control filter-select" data-live-search="true" data-selected-text-format="count" data-actions-box="true" data-count-selected-text="Pos ({0})" data-live-search-placeholder="search shop" title="Select shop" multiple>
                                        @foreach ($storeSrc1 as $store)
                                            <option value="{{$store->StoreName}}">{{$store->StoreName}}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="costType" id="costType" class="form-control" value="{{ $cosetype }}" readonly/>
                                </div>
                            </div>
                        </div>
                        @can('Proforma-View')
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <div class="table-responsive">
                                    <table id="proformatable" class="display table-bordered table-striped table-hover dt-responsive mb-0" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>PI#.</th>
                                                <th>PI Type.</th>
                                                <th>RFQ</th>
                                                <th>Customer</th>
                                                <th>TIN</th>
                                                <th>Contact Person</th>
                                                <th>Phone#.</th>
                                                <th>Shop</th>
                                                <th>Date</th>
                                                <th>Expire Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endcan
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
    <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitleNew" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalScrollableTitleNew">Add Proforma</h5>
                    <div class="row">
                        <div style="text-align: right;" id="statusdisplay"></div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeinlineFormModalWithClearValidation()>
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body scroll scrdiv" id="card-block" >
                    <form id="Register">
                        {{ csrf_field() }}
                        <div class="col-xl-12">
                            <div class="row">
                                <div class="col-xl-9 col-lg-12">
                                <div class="row">
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Type <b style="color:red;">*</b></label>
                                        <select class="select2 form-control form-control-lg" name="proformaType" id="proformaType" data-placeholder="select proforma type" onchange="removeTypeValidation()">
                                            <option selected disabled  value=""></option>  
                                            @foreach ($proformatype as $proformatype)
                                                <option value="{{ $proformatype->name }}">{{ $proformatype->name }}</option>
                                            @endforeach    
                                            
                                        </select>
                                        <span class="text-danger">
                                            <strong id="proformaType-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="customerdiv">
                                        <label strong style="font-size: 14px;color">Customer <b style="color:red;">*</b> </label>
                                        <input type="hidden" name="proformaid" id="proformaid">
                                        <input type="hidden" name="documentNumber" id="documentNumber">
                                        <div>
                                            <select class="select2 form-control" name="customer" id="customer" data-placeholder="Select customer">
                                                <option selected disabled  value=""></option>    
                                                @foreach ($customerSrc as $customerSrc)
                                                    <option title="{{$customerSrc->id}}" value="{{ $customerSrc->id }}">{{ $customerSrc->Code }} , {{ $customerSrc->Name }}  ,{{ $customerSrc->TinNumber }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <span class="text-danger">
                                            <strong id="customer-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Contact Person Name</label>
                                        <input type="text" placeholder="Contact Person Name" class="form-control" name="contactPersonName" id="contactPersonName" onkeyup="removeContactPersonNameValidation()"/>
                                        <span class="text-danger">
                                            <strong id="contactPersonName-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Phone</label>
                                        <div class="input-group input-group-merge">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">ET(+251)</span>
                                            </div>
                                            <input type="text" class="form-control phone-number-mask" placeholder="9 111 11 11" maxlength="11" id="ContactPersonPhone" name="ContactPersonPhone"  onkeyup="removeContactPersonPhoneValidation()" onkeypress="return ValidatePhone(event)" />
                                        </div>
                                        <span class="text-danger">
                                            <strong id="ContactPersonPhone-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Ordered By <b style="color:red;">*</b></label>
                                        <select class="select2 form-control form-control-lg" name="orderBy" id="orderBy" data-placeholder="Select user" onchange="removevorderByValidation()">
                                            <option selected disabled  value=""></option>  
                                            @foreach ($users as $users)
                                                <option value="{{ $users->FullName }}">{{ $users->FullName }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            <strong id="orderBy-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="mrcdiv">
                                        <label strong style="font-size: 14px;">RFQ Number</label>
                                        <input type="text" placeholder="RFQ Numebr" class="form-control" name="rfqNumber" id="rfqNumber" onkeyup="removerfqNumberValidation()"/>
                                        <span class="text-danger">
                                            <strong id="rfqNumber-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2" id="storediv">
                                        <label strong style="font-size: 14px;">Shop/Store<b style="color:red;">*</b></label>
                                        <div>
                                            <select class="select2 form-control form-control-lg" data-placeholder="select station" name="store" id="store" onchange="removeStoreValidation()">
                                                <option selected disabled  value=""></option>  
                                                @foreach ($storeSrc as $storeSrc)
                                                    <option value="{{ $storeSrc->StoreId }}">{{ $storeSrc->StoreName }}</option>
                                                @endforeach
                                            </select>
                                                <input type="hidden" name="salecounti" id="salecounti" readonly="true" />
                                                <input type="hidden" name="calcutionhide" id="calcutionhide" readonly="true" />
                                        </div>
                                        <span class="text-danger">
                                            <strong id="store-error"></strong>
                                        </span>
                                    </div>
                                    
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Delivery Time</label>
                                        <select class="select2 form-control form-control-lg" name="deliveryTime" id="deliveryTime" data-placeholder="Select delivery time" onchange="removedeliverytimeValidation()">
                                            <option selected disabled  value=""></option>
                                            <option option value="-">Not mention</option>
                                            @foreach ($deliverytime as $deliverytime)
                                                <option value="{{ $deliverytime->periodname }}">{{ $deliverytime->periodname }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            <strong id="deliveryTime-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Warranty</label>
                                        <select class="select2 form-control form-control-lg" name="warranty" id="warranty" data-placeholder="Select warranty">
                                            <option selected disabled  value=""></option>
                                            <option option value="-">Not mention</option>
                                            @foreach ($warranty as $war)
                                                <option value="{{ $war->name }}">{{ $war->name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            <strong id="deliveryTime-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Validity Days <b style="color:red;">*</b></label>
                                        <div class="input-group input-group-merge">
                                                <input type="number" class="touchspin-color" name="priceValidity" id="priceValidity" value="0" data-bts-button-down-class="btn btn-dark" data-bts-button-up-class="btn btn-dark" />
                                            </div>
                                        <span class="text-danger">
                                            <strong id="priceValidity-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Proforan Date </label>
                                                <input type="text" name="date" id="date" class="form-control flatpickr-basic" placeholder="YYYY-MM-DD" onchange="removeDateValidation()" />
                                        <span class="text-danger">
                                            <strong id="date-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-2 col-md-6 col-sm-12 mb-2">
                                        <label strong style="font-size: 14px;">Expire Date </label>
                                            <input type="text" name="expireDate" id="expireDate" class="form-control" placeholder="Expire Date" readonly/>
                                        <span class="text-danger">
                                            <strong id="expiredate-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-3 col-md-6 col-sm-12 mb-2" id="proformaFalldiv" >
                                        <label strong style="font-size: 14px;color"> Customer for Fall Type </label>
                                        <div>
                                            <select class="select2 form-control"  name="proformaFor" data-placeholder="Select customer"
                                                id="proformaFor" onchange="proformaForremovevalidation()">
                                                    <option selected disabled  value=""></option>  
                                                    @foreach ($customerafall as $customerafall)
                                                        <option value="{{ $customerafall->id }}">{{ $customerafall->Code }} , {{ $customerafall->Name }}, {{ $customerafall->TinNumber }} </option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <span class="text-danger">
                                            <strong id="proformaFor-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-xl-8 col-md-6 col-sm-12 mb-2 scroll scrdiv" id="proformaFordiv" style="overflow-y:scroll;height:10rem;">
                                        <label strong style="font-size: 14px;">This Proforma for</label>
                                        <table id="wrapuptable" class="table rtable mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Customer</th>
                                                    <th>Proforma#</th>
                                                    <th><a href="javascript:void(0)" type="button" class="addRow"><i class="fa-solid fa-plus fa-lg" style="color: #00cfe8;"></i></a></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                        <span class="text-danger">
                                            <strong id="proformafor-error"></strong>
                                        </span>
                                    </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Memo</label>
                                            <textarea class="form-control" id="proformamemo" placeholder="Write Reason here"
                                                name="proformamemo"></textarea>
                                            <span class="text-danger">
                                                <strong id="memo-error"></strong>
                                            </span>
                                        </div>
                                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                            <label strong style="font-size: 14px;">Other Info</label>
                                            <textarea class="form-control" id="otherinfo" name="otherinfo" placeholder="Write info here"></textarea>
                                        </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-12">
                                <div class="card">
                                    <div class="card-header" style="background-color: hsl(47,83%,91%);border: 1px solid hsl(47,65%,84%);height:0.5rem;">
                                        <h6 class="card-title" style="font-size: 12px;font-weight:bold;">Customer Information</h6>
                                    </div>
                                    <div class="card-body scroll scrdiv" id="customerInfoCardDiv" style="overflow-y:scroll;height:17rem;background-color: hsl(47,87%,94%);border: 1px solid hsl(47,65%,84%);">
                                        <table class="table-responsive">
                                            <tr>
                                                <td><label strong style="font-size: 12px;">Name: </label></td>
                                                <td><b><label id="cname" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                            <tr>
                                                <td><label strong style="font-size: 12px;">Category: </label></td>
                                                <td><b><label id="ccategory" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                            <tr>
                                                <td><label strong style="font-size: 12px;">Defualt Price: </label></td>
                                                <td><b><label id="cdefaultPrice" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                            <tr>
                                                <td><label strong style="font-size: 12px;">TIN Number: </label></td>
                                                <td><b><label id="ctinNumber" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                            <tr>
                                                <td><label strong style="font-size: 12px;">Vat: </label></td>
                                                <td><b><label id="cvat" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                            <tr>
                                                <td><label strong style="font-size: 12px;">Withold: </label></td>
                                                <td><b><label id="cwithold" strong style="font-size: 12px;"></label></b></td>
                                            </tr>
                                        </table>
                                        <div id="profomrahistorytableforaddandeditdiv">
                                                <div class="divider divider-info">
                                                    <div class="divider-text">Prevoius Proforma</div>
                                                </div>
                                                <div class="scroll scrdiv">
                                                    <table id="profomrahistorytableforaddandedit" class="display table-bordered table-striped table-hover dt-responsive mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Doc#</th>
                                                                <th class="py-1">Status</th>
                                                                <th class="py-1">Date</th>
                                                                <th class="py-1">By</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="row">
                                    <div class="col-xl-12 col-lg-12">
                                        <span id="dynamic-error"></span>
                                        <div style="width:98%; margin-left:1%;">
                                            <div class="table-responsive scroll scrdiv">
                                                <table id="dynamicTable" class="display mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Item Name</th>
                                                            <th>UOM</th>
                                                            <th>Qty.on Hand</th>
                                                            <th>Quantity</th>
                                                            <th>Before tax</th>
                                                            <th>After tax</th>
                                                            <th>TBefore Tax</th>
                                                            <th>Tax Amount</th>
                                                            <th>Total</th>
                                                            <th>Remark</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                                <table>
                                                    <tr>
                                                        <td><button type="button" name="adds" id="adds" class="btn btn-success btn-sm"><i data-feather='plus'></i>Add</button></td>
                                                    </tr>
                                                </table>
                                                <div class="row">
                                                    <div class="col-xl-9 col-lg-12">
                                                    </div>
                                                    <div class="col-xl-3 col-lg-12">
                                                        <table style="width:100%;" id="pricetable" class="rtable">
                                                    <tr>
                                                        <td style="text-align: right; width:50%;"><label strong style="font-size: 16px;">Sub Total:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="subtotalLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                        <td><input type="hidden" placeholder="" class="form-control" name="subtotali" id="subtotali" readonly="true" value="0" /></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right; width:50%;"><label strong style="font-size: 16px;">Tax:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="taxLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                        <td><input type="hidden" placeholder="" class="form-control" name="taxi" id="taxi" readonly="true" value="0" /></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right; width:50%;"><label strong style="font-size: 16px;">Grand Total:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="grandtotalLbl" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                                        <td><input type="hidden" placeholder="" class="form-control" name="grandtotali" id="grandtotali" readonly="true" value="0" /></td>
                                                    </tr>
                                                    <tr id="witholdingTr">
                                                        <td style="text-align: right; width:50%;"><label id="withodingTitleLbl" strong style="font-size: 16px;">withold(2%):</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="witholdingAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                            <input type="hidden" placeholder="" class="form-control" name="witholdingAmntin" id="witholdingAmntin" readonly="true" value="0"/>
                                                        </td>
                                                    </tr>
                                                    <tr id="vatTr">
                                                        <td style="text-align: right; width:50%;"><label id="vatTitleLbl" strong style="font-size: 16px;">Vat:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="vatAmntLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                            <input type="hidden" placeholder="" class="form-control" name="vatAmntin" id="vatAmntin" readonly="true" value="0"/>
                                                        </td>
                                                    </tr>
                                                    </tr>
                                                    <tr id="netpayTr" style="display: none;">
                                                        <td style="text-align: right;"><label strong style="font-size: 16px;">Net Pay:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="netpayLbl" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                                            <input type="hidden" placeholder="" class="form-control" name="netpayin" id="netpayin" readonly="true" value="0"/>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right;"><label strong style="font-size: 16px;">No. of Items:</label></td>
                                                        <td style="text-align: center; width:50%;"><label id="numberofItemsLbl" strong style="font-size: 16px; font-weight: bold;">0</label></td>
                                                        <td><input type="hidden" name="numbercounti" id="numbercounti" /> </td>
                                                    </tr>
                                                    <tr id="hidewitholdTr" style="display: none;">
                                                        <td colspan="3" style="text-align: right;">
                                                            <div class="form-check form-check-inline" id="hidewitholddiv" style="display: none;">
                                                                <label class="form-check-label">Hide Deduction: </label>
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
                                </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                        <div class="col-xl-4 col-md-6 col-sm-12 mb-2" id="" style="display: none;">
                            <select class="select2 form-control" name="hiddenitem" id="hiddenitem" data-placeholder="item">
                                    <option selected disabled  value=""></option>
                                    @foreach ($itemSrc as $item)
                                    <option title="{{$item->StoreId}}" value="{{$item->ItemId}}">{{$item->Code}}  ,  {{$item->ItemName}} ,   {{$item->SKUNumber}} </option>
                                    @endforeach
                            </select>
                        </div>
                        <input type="hidden" class="form-control" name="witholdPercenti" id="witholdPercenti" readonly="true" />
                        <input type="hidden" class="form-control" name="vatPercenti" id="vatPercenti" readonly="true" />
                        <input type="hidden" class="form-control" name="vatAmount" id="vatAmount" value="{{ $vatDeduct}}"  readonly="true" />
                        <input type="hidden" class="form-control" name="witholdMinAmounti" id="witholdMinAmounti" value="{{ $SalesWithHold}}" readonly="true" />
                        <input type="hidden" class="form-control" name="servicewitholdMinAmounti"id="servicewitholdMinAmounti" readonly="true" />
                        @can('Proforma-Add')
                            <button id="savebutton" type="button" class="btn btn-outline-dark"><i id="savedicon" class="fa-sharp fa-solid fa-floppy-disk"></i> <span>Save</span></button>
                        @endcan
                        <button id="closebutton" type="button"  class="btn btn-outline-danger" onclick="closeinlineFormModalWithClearValidation()" data-dismiss="modal"><i class="fa-regular fa-xmark"></i> Close</button>
                </div>
            </div>
    </div>
</div>
    {{-- start info modal --}}
    <div class="modal fade" id="docInfoModal" tabindex="-1" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true" data-backdrop="static" style="display: none;">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalScrollableTitle">proforma information</h5>
                <div class="row">
                    <div style="text-align: right;" id="infoStatus"></div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="proformatablesrefresh()">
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
                                        <span class="lead collapse-title">Proforma Detail</span>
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
                                                                    <td><b><label id="infoTINum" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Wihold:</label></td>
                                                                    <td><b><label id="infoDocCustomerWithold" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Vat:</label></td>
                                                                    <td><b><label id="infoDocCustomerVat" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Phone Number:</label></td>
                                                                    <td><b><label id="infoContactPersonPhone" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Contact Person:</label></td>
                                                                    <td><b><label id="infoContactPersonName" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-2 col-lg-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Proforma information</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Document Number: </label></td>
                                                                    <td><b><label id="infoDocDocNo" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Proforma Date: </label></td>
                                                                    <td><b><label id="infoDate" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Shop/Store: </label></td>
                                                                    <td><b><label id="infoShop" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Validity: </label></td>
                                                                    <td><b><label id="infopricevalidity" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Order By: </label></td>
                                                                    <td><b><label id="infoOrderBy" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">RFQ Number: </label></td>
                                                                    <td><b><label id="infoRfqNum" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Type: </label></td>
                                                                    <td><b><label id="infotype" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Deliery Time: </label></td>
                                                                    <td><b><label id="infodeliverytime" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Warranty: </label></td>
                                                                    <td><b><label id="infoWarranty" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-3 col-lg-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Action information</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <table class="table-responsive">
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Prepared By: </label></td>
                                                                    <td><b><label id="infoUsername" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Last Edited By: </label></td>
                                                                    <td><b><label id="infolasteditedby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Pass by: </label></td>
                                                                    <td><b><label id="infowinby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Fail By: </label></td>
                                                                    <td><b><label id="infofailby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Extend By: </label></td>
                                                                    <td><b><label id="infoextendby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Undo By: </label></td>
                                                                    <td><b><label id="infoundoby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Void By: </label></td>
                                                                    <td><b><label id="infovoidby" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Void Reason: </label></td>
                                                                    <td><b><label id="infoVoidReason" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><label strong style="font-size: 12px;">Memo: </label></td>
                                                                    <td><b><label id="infoMemo" strong style="font-size: 12px;"></label></b></td>
                                                                </tr>
                                                                
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-lg-12" id="profomrahistorytablediv">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="card-title">Previous Proforma</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="scroll scrdiv" style="overflow-y:scroll;height:17rem;">
                                                                <table id="profomrahistorytable" class="display table-bordered table-striped table-hover dt-responsive mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>#</th>
                                                                            <th>Doc#</th>
                                                                            <th class="py-1">Status</th>
                                                                            <th class="py-1">Date</th>
                                                                            <th class="py-1">By</th>
                                                                        </tr>
                                                                    </thead>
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
            <div class="divider divider-info">
                <div class="divider-text">Item Detials</div>
            </div>
                <div class="col-xl-12 col-lg-12">
                    <div class="table-responsive">
                        <div id="holdtable" class="scroll scrdiv">
                            <table id="docInfoItem" class="display table-bordered table-striped table-hover dt-responsive mb-0">
                            <thead>
                                <th>
                                    <div class="custom-control custom-control-primary custom-checkbox">
                                        <input type="checkbox" class="custom-control-input selectall" id="selectall" onclick="selectallcheck()"/>
                                        <label class="custom-control-label" for="selectall"></label>
                                    </div>
                                </th>
                                <th>#</th>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th>SKU#</th>
                                <th>UOM</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Before Tax</th>
                                <th>Tax Amount</th>
                                <th>Total Price</th>
                                <th>Item Status</th>
                            </thead>
                            <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row">
                        <div class="col-xl-9 col-lg-12"></div>
                        <div class="col-xl-3 col-lg-12">
                            <table style="width:100%;" id="infopricingTable" class="rtable mt-1">
                                <tr>
                                    <td style="text-align: right;width:50%;"><label strong style="font-size: 16px;">Sub Total</label></td>
                                    <td style="text-align: center; width:50%;">
                                        <label id="infosubtotal" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: right;"><label strong style="font-size: 16px;">Tax(15%)</label></td>
                                    <td style="text-align: center;">
                                        <label id="infotax" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: right;"><label strong style="font-size: 16px;">Grand Total</label></td>
                                    <td style="text-align: center;">
                                        <label id="infograndtotal" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr id="infowitholdingTr">
                                    <td style="text-align: right;">
                                        <label id="infowithodingTitleLbl" strong style="font-size: 16px;">Witholding</label>
                                    </td>
                                    <td style="text-align: center;">
                                        <label id="infowitholdingAmnt" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr id="infovatTr">
                                    <td style="text-align: right;">
                                    
                                        <label id="infovatTitleLbl" strong style="font-size: 16px;">Vat</label>
                                    </td>
                                    <td style="text-align: center;">
                                        <label id="infovatAmnt" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr id="infonetpayTr">
                                    <td style="text-align: right;"><label strong style="font-size: 16px;">Net Pay</label></td>
                                    <td style="text-align: center;">
                                        <label id="infonetpay" class="formattedNum" strong style="font-size: 16px; font-weight: bold;"></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: right;"><label strong style="font-size: 16px;">No. of Items</label></td>
                                    <td style="text-align: center;"><label id="infonumberofItems" strong style="font-size: 16px; font-weight: bold;"></label></td>
                                </tr>
                            </table>
                </div>
            </div>   
        </div>
    </form>   
    </div>
        <div class="modal-footer">
            <div class="col-xl-12 col-lg-12">
                    <div class="row">
                                <input type="hidden" placeholder="" class="form-control" name="recordIds" id="recordIds" readonly="true">
                                <input type="hidden" placeholder="" class="form-control" name="customeridinfo" id="customeridinfo" readonly="true">
                                <input type="hidden" placeholder="" class="form-control" name="proformaexpiredate" id="proformaexpiredate" readonly="true">
                            <div class="col-xl-6 col-lg-12">
                                    @can('Proforma-Edit') 
                                        <button type="button" id="proformaeditbutton" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-pen"></i> Edit</button>
                                    @endcan
                                    
                                    <button type="button" id="proformapreviewbutton" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-eye"></i> Preview</button>
                                    @can('Proforma-Edit') 
                                            <button type="button" id="proformavoidbuttoninfo" class="btn btn-outline-dark"><i class="fa-solid fa-trash-xmark"></i> Void</button>
                                            <button type="button" id="proformaundovoidbuttoninfo" class="btn btn-outline-dark"><i class="fa-solid fa-trash-undo"></i> Undo Void</button>
                                    @endcan
                                    @can('Proforma-Extend') 
                                        <button type="button" id="proformaextendbuttoninfo" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-forward"></i> Extend</button>
                                    @endcan
                            </div>        
                            <div class="col-xl-2 col-lg-12">
                                
                            </div> 
                            <div class="col-xl-4 col-lg-12" style="text-align:right;">
                                @can('Proforma-Win') 
                                    <button id="winnerbutton" type="button" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-award-simple"></i> <span>Pass</span></button>
                                @endcan
                                @can('Proforma-Fail') 
                                    <button id="failbutton" type="button" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-circle-xmark"></i> <span>Fail</span></button>
                                @endcan
                                @can('Proforma-undo') 
                                    <button id="undobutton" type="button" class="btn btn-outline-dark"><i class="fa-solid fa-trash-undo"></i> <span>Undo</span></button>
                                @endcan
                                <button id="closebutton" type="button" class="btn btn-outline-danger" onclick="proformatablesrefresh()" data-dismiss="modal"><i class="fa-regular fa-xmark"></i> Close</button>
                            </div> 
                        </div>
                    </div>
        </div>
    </div>
    </div>
</div> 
    {{-- end info modal --}}
    <!-- start of memo modal -->
    <div class="modal fade text-left" id="itememomodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel17">Item Description</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-label-group mb-0">
                                    <input type="hidden" placeholder="" class="form-control" name="elementid" id="elementid" readonly="true">
                                    <textarea class="form-control char-textarea" id="textareacounter" rows="5" placeholder="Write description here" required></textarea>
                                    <label for="textarea-counter">Write item description here</label>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="itememodaldbutton" >Save</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end of memo modal -->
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
    <!--Start Info Modal -->
    <div class="modal fade text-left" id="" data-keyboard="false" data-backdrop="static" tabindex="-1"
        role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Proforma Info</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="proformaInfoForm">
                    @csrf
                </form>
            </div>
        </div>
    </div>
    <!-- End Hold Info -->
    {{-- memo show starts --}}
    <div class="modal fade text-left" id="memomodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="memomodaltitle"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        onclick="closeModalWithClearValidation()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="memoform">
                    @csrf
                    <div class="modal-body">
                        <label id="infoMemoLbl" strong style="font-size: 14px;"></label>
                    </div>
                    <div class="modal-footer">
                        <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- memo show ends --}}
    <div class="modal fade text-left" id="proformaextendmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Extend Proforma</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="proformaextendform" >
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="proformaextendid" id="proformaextendid" readonly="true">
                            
                        </div>
                        
                            <div class="row">
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Extend Days</label>
                                    <div class="input-group input-group-merge">
                                            <input type="number" class="touchspin-color" name="extendDays" id="extendDays" value="0" data-bts-button-down-class="btn btn-dark" data-bts-button-up-class="btn btn-dark" />
                                        </div>
                                    <span class="text-danger">
                                        <strong id="extendDays-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Expired Day </label>
                                    <div class="input-group ">
                                            <input type="text" name="oldExpireDate" id="oldExpireDate" class="form-control" placeholder="Expire Date" readonly/>
                                    </div>
                                    <span class="text-danger">
                                        <strong id="oldExpireDate-error"></strong>
                                    </span>
                                </div>
                                <div class="col-xl-4 col-md-6 col-sm-12 mb-2">
                                    <label strong style="font-size: 14px;">Extended Day </label>
                                    <div class="input-group ">
                                            <input type="text" name="extendExpireDate" id="extendExpireDate" class="form-control" placeholder="Expire Date" readonly/>
                                    </div>
                                    <span class="text-danger">
                                        <strong id="extendExpireDate-error"></strong>
                                    </span>
                                </div>
                            </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button id="proformaextendbutton" type="button" class="btn btn-outline-dark"><i class="fa-sharp fa-solid fa-forward"></i> Extend</button>
                        <button id="closebutton" type="button" class="btn btn-danger" data-dismiss="modal" onclick="removeextendstatuserror();">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="proformavoidmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="proformavoidform" >
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="proformavoidid" id="proformavoidid" readonly="true">
                        </div>
                    </div>
                    <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                                    <textarea  class="form-control" id="voidreason" placeholder="Write Reason here" name="voidReason"></textarea>
                                    <span class="text-danger">
                                        <strong id="voidreason-error"></strong>
                                    </span>
                            </div>
                    <div class="modal-footer">
                        <button id="proformavoidbutton" type="button" class="btn btn-outline-dark"><i class="fa-solid fa-trash-undo"></i> <span>Undo</span></button>
                        <button id="closebutton" type="button" class="btn btn-outline-danger" data-dismiss="modal" onclick="removeundoVoucherNumberErrorclose();"><i class="fa-regular fa-xmark"></i> Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="defaultSize" tabindex="-1" role="dialog" aria-labelledby="myModalLabel18" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form  action="{{ action('ProformaController@customerproforma') }}" method="POST">
                    {{ csrf_field() }}
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel18">Select Customer</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                        <div class="col-xl-12 col-md-6 col-sm-12 mb-2">
                            <label strong style="font-size: 14px;">Customer</label>
                            <select class="select2 form-control form-control-lg" name="customerName" id="customerName" data-placeholder="Select Customer" onchange="removeTypeValidation()" >
                            </select>
                            <span class="invalid-feedback" role="alert">
                                <strong></strong>
                            </span>
                        </div>
                </div>
                <div class="modal-footer">
                    {{-- <input type="text" class="form-control" name="wrapupid" id="wrapupid" readonly="true"/> --}}
                    <button type="submit"  class="btn btn-primary" >Accept</button>
                    <button type="button"  class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <div id="myPopoverContent" style="display:none" >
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
        <div class="row">
                <h6 class="card-title">Product-Purchase Cost</h6>
            <div class="table-responsive">
                <table style="width: 100%;" class="table table-bordered">
                    <tr class="table-secondary">
                        <td style="width: 33%"><b>Cost</b></td>
                        <td style="width: 34%"><b>Before VAT</b></td>
                        <td style="width: 33%"><b>After VAT</b></td>
                    </tr>
                    <tr class="table-default">
                        <td>Min Cost</td>
                            <td><b><span id="mincostbvlbl"></span></b></td>
                            <td><b><span id="mincostlbl"></span></b></td>
                    </tr>
                    <tr id="averagecostabletr">
                        <td>Avg Cost</td>
                        <td><b><span id="averagecostbvlbl"></span></b></td>
                        <td><b><span id="averagecostlbl"></span></b></td>
                    </tr>
                    <tr id="maxcostabletr">
                        <td>Max Cost</td>
                        <td><b><span id="maxcostbvlbl"></span></b></td>
                        <td><b><span id="maxcostlbl"></span></b></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<!--End popover div-->
@endsection

@section('scripts')
    <script type="text/javascript">
        var i=0;
        var j=0;
        var m=0;
        var m1=0;
        var k=0;
        var gblIndex = 0;
        var errorcolor="#ffcccc";
        var proformatables='';

            $(document).ready(function () {
                var fyear = $('#fiscalyear').val()||0;
                proformalist(fyear);
            });
            $('#fiscalyear').on('change', function() {
                var fyear = $('#fiscalyear').val()||0;
                proformalist(fyear);
            });
            function proformatablesrefresh(){
                var tabletr = $('#proformatable').DataTable(); 
                tabletr.search('');
                var oTable = $('#proformatable').dataTable(); 
                oTable.fnDraw(false);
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
                $('#proformavoidbuttoninfo').click(function(){
                    var id=$('#recordIds').val();
                    $.get("{{url('getproformastatus')}}/" + id,  function (data, textStatus, jqXHR) {
                            var status=data.proformastatus;
                            if(status==='Void'){
                                toastrMessage('success','Proforma is allready voided','Void!');
                            }
                            else{
                                $('#proformavoidid').val(id);
                                $('#voidreason').html('');
                                $("#proformavoidmodal").modal('show');
                            }
                        });
                });
                $('#proformaundovoidbuttoninfo').click(function(){
                            var id=$('#recordIds').val();
                            swal.fire({
                                title: "Undo void",
                                icon: 'question',
                                text: "Are You sure do you want to undo Void this proforma",
                                showCancelButton: !0,
                                allowOutsideClick: false,
                                confirmButtonClass: "btn-info",
                                confirmButtonText: "Undo-Void",
                                cancelButtonText: "Cancel",
                                reverseButtons: !0
                        }).then(function (e) {
                            if (e.value === true) {
                                let token = $('meta[name="csrf-token"]').attr('content');
                                    $.ajax({
                                        type: 'GET',
                                        url:  "{{url('/proformaunvoid')}}/" + id,
                                        data: {_token: token},
                                        success: function (resp) {
                                            if (resp.success) {
                                                toastrMessage('success',resp.message,'Unvoid!');
                                                $("#proformaeditbutton").show();
                                                $("#winnerbutton").show();
                                                $("#failbutton").show();
                                                $("#proformavoidbuttoninfo").show();
                                                $("#proformaundovoidbuttoninfo").hide();
                                            } else {
                                                swal.fire("Whoops!", 'Something went wrong please contact support team.', "error");
                                                var oTable = $('#proformatable').dataTable();
                                                oTable.fnDraw(false);
                                            }
                                        },
                                        error: function (resp) {
                                            swal.fire("Error!", 'Something went wrong.', "error");
                                        }
                                    });
                            } else {
                                e.dismiss;
                            }
                        }, function (dismiss) {
                            return false;
                        })
                });
            $('#proformapreviewbutton').click(function(){
                var id=$('#recordIds').val();
                var type=$('#infotype').text();
                // if(type==='Three'){
                //     $('#customerName').empty();
                //     $.get("getwrapupcustomer/"+id, function (data, textStatus, jqXHR) {
                //             $.each(data.customer, function (indexInArray, valueOfElement) {
                //                 var customerid=valueOfElement.customerid;
                //                 var customername=valueOfElement.customername;
                //                 var prid=valueOfElement.prid;
                //                 var option="<option value='"+prid+"'>"+customername+"  </option>";
                //                 $("#customerName").append(option);
                //                 $('#customerName').select2();
                //             });
                //         });
                //     $("#defaultSize").modal('show');
                // }
                // else{
                //     window.location="proformadetails/"+id;
                // }
                window.location="proformadetails/"+id;
            });
            $('body').on('click', '.proformapreview', function () {
                var id = $(this).data('id');
                var type=$(this).data('type');
                if(type==='Wrap-up'){
                    $('#customerName').empty();
                    $.get("getwrapupcustomer/"+id, function (data, textStatus, jqXHR) {
                            $.each(data.customer, function (indexInArray, valueOfElement) {
                                var customerid=valueOfElement.customerid;
                                var customername=valueOfElement.customername;
                                var prid=valueOfElement.prid;
                                var option="<option value='"+prid+"'>"+customername+"  </option>";
                                $("#customerName").append(option);
                                $('#customerName').select2();
                            });
                        });
                    $("#defaultSize").modal('show');
                }
                else{
                    window.location="proformadetails/"+id;
                }
            });
            $('#proformaeditbutton').click(function(){
                var id=$('#recordIds').val();
                $("#wrapuptable > tbody").empty();
                $("#dynamicTable > tbody").empty();
                $("#store option[value!=0]").prop('disabled',false);
                $("#customer option[value!=0]").prop('disabled',false);
                $('#exampleModalScrollableTitleNew').html('Edit Proforma');
                var isproformalog='';
                $.ajax({
                    type: "GET",
                    url: "{{ url('proformaedit') }}/"+id,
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
                        $("#docInfoModal").modal('hide');
                        $("#inlineForm").modal('show');
                        $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
                        $("#savedicon").removeClass("fa-duotone fa-pen");
                        $("#savedicon").addClass("fa-duotone fa-pen");
                        $("#savebutton").find('span').text("Update");
                    },
                    success: function (response) {
                            isproformalog=response.isproformalog;
                            $('#proformaid').val(response.proforma.id);
                            $('#documentNumber').val(response.proforma.DocumentNumber);
                            $('#contactPersonName').val(response.proforma.ContactPerson);
                            $('#customer').select2('destroy');
                            $('#customer').val(response.proforma.CustomerId).select2();
                            $('#ContactPersonPhone').val(response.proforma.ContactPersonPhone);
                            $('#orderBy').select2('destroy');
                            $('#orderBy').val(response.proforma.OrderBy).select2();
                            $('#store').select2('destroy');
                            $('#store').val(response.proforma.store_id).select2();
                            $("#store option[value!="+response.proforma.store_id+"]").prop('disabled',true);
                            $('#storeedit').val(response.storeName);
                            $('#rfqNumber').val(response.proforma.RfQNumber);
                            $('#date').val(response.proforma.CreatedDate);
                            $('#expireDate').val(response.proforma.expireDate);
                            $('#priceValidity').val(response.proforma.priceValidity);
                            $('#deliveryTime').select2('destroy');
                            $('#deliveryTime').val(response.proforma.deliveryTime).select2();
                            $('#warranty').select2('destroy');
                            $('#warranty').val(response.proforma.warranty).select2();
                            $('#proformaType').select2('destroy');
                            $('#proformaType').val(response.proforma.type).select2();
                            $('#proformaFor').select2('destroy');
                            $('#proformaFor').val(response.proforma.profomraFor).select2();
                            $('#proformamemo').val(response.proforma.Memo);
                            $('#otherinfo').val(response.proforma.otherInfo);
                            $('#numberofItemsLbl').html(response.getCountItem);
                            $('#numbercounti').val(response.getCountItem);
                            $('#subtotalLbl').html(numformat(response.proforma.SubTotal));
                            $('#taxLbl').html(numformat(response.proforma.Tax));
                            $('#grandtotalLbl').html(numformat(response.proforma.GrandTotal));
                            $('#witholdingAmntLbl').html(numformat(response.proforma.WitholdAmount));
                            $('#netpayLbl').html(numformat(response.proforma.NetPay));
                            $('#vatAmntLbl').html(numformat(response.proforma.Vat));
                            $('#subtotali').val(response.proforma.SubTotal);
                            $('#taxi').val(response.proforma.Tax);
                            $('#grandtotali').val(response.proforma.GrandTotal);
                            $('#cname').html(response.cust.Name);
                            $('#ccategory').html(response.cust.CustomerCategory);
                            $('#cdefaultPrice').html(response.cust.DefaultPrice);
                            $('#cvat').html(response.cust.VatType+'%');
                            $('#vatTitleLbl').html('Vat('+response.cust.VatType+"%)");
                            $('#cwithold').html(response.cust.Witholding+'%');
                            $('#vatPercenti').val(response.cust.VatType);
                            $('#witholdPercenti').val(response.cust.Witholding);
                            $('#ctinNumber').html(response.cust.TinNumber);
                            switch (isproformalog) {
                                case true:
                                    $("#customer option[value!="+response.proforma.CustomerId+"]").prop('disabled',true);
                                    break;
                            
                                default:
                                    break;
                            }
                            switch (response.proforma.type) {
                                case 'Three':
                                    $('#proformaFordiv').show();
                                    $('#proformaFalldiv').hide();
                                    listofwrapupcustomer(response.customer);
                                    break;
                                    case 'Fall':
                                        $('#proformaFordiv').hide();
                                        $('#proformaFalldiv').show()
                                        break;
                                default:
                                    $('#proformaFordiv').hide();
                                    $('#proformaFalldiv').hide();
                                    break;
                            }
                            switch (response.countitem) {
                                case 0:
                                        $('#profomrahistorytableforaddandeditdiv').hide();
                                    break;
                            
                                default:
                                        $('#profomrahistorytableforaddandeditdiv').show();
                                        listofproformahistory('profomrahistorytableforaddandedit',id);
                                    break;
                            }
                            listofproformaitem(response.proformalist);
                    }
                });
            });
            function listofwrapupcustomer(customer) {
                k=0;
                $.each(customer, function (index, value) { 
                    ++k;
                    ++m1;
                    var tr='<tr class="dynamic-added">'+
                    '<td>'+k+'</td>'+
                    '<td style="width: 60%;"><select class="select2 form-control custName" id="custName'+m1+'" name="proformarow['+m1+'][proformaFor]"</select></td>'+
                    '<td><input type="text" name="proformarow['+m1+'][proformaNumber]" placeholder="Proforma Number" class="form-control" value='+value.proformaNumber+'></td>'+
                    '<td><a href="javascript:void(0)" class="btn btn-lignt btn-sm deleteRow"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></td>'+
                    '<td style="display:none;"><input type="hidden" name="proformarow['+m1+'][vals]" id="customervals'+m1+'" class="cutomervals form-control" readonly="true" style="font-weight:bold;" value="'+m1+'"/></td>'+
                    '</tr>';
                    $("#wrapuptable > tbody").append(tr);
                    var customer = $('#customer').val()||0;
                    var options = $("#customer > option").clone();
                    var options2 = '<option selected value="'+value.customerid+'">'+value.Code+', '+value.customername+','+value.TinNumber+'</option>';
                    $('#custName'+m1).append(options);
                    $("#custName"+m1+" option[title='"+customer+"']").remove();
                    $("#custName"+m1+" option[value='"+value.customerid+"']").remove();
                    $('#custName'+m1).append(options2);
                    $('#custName'+m1).select2();
                });
            }
            function listofproformaitem(items){
                j=0;
                $.each(items, function (index, value) { 
                    ++m;
                    ++j;
                    var beforevat=(value.UnitPrice/1.15).toFixed(2);
                    var balance=parseFloat(value.Balance)-parseFloat(value.PendingQuantity)-parseFloat(value.PendingandChecked);
                    var description=value.Memo==null?'':value.Memo;
                    var remark=value.remark==null?'':value.remark;
                    var tables= '<tr id="row'+j+'"class="dynamic-added">'+
                            '<td>'+j+'</td>'+
                            '<td style="width: 30%;"><select id="itemNameSl'+m+'" class="select2 form-control  eName" onchange="itemVal(this)" name="row['+m+'][ItemId]">'+
                            '<textarea placeholder="Write Description here..." class="form-control Memo" id="Memo'+m+'" name="row['+m+'][Memo]">'+description+'</textarea></td>'+
                            '<td style="width:10%"><select id="uom'+m+'" class="select2 form-control uom" onchange="uomVal(this)" name="row['+m+'][uom]"></td>'+
                            '<td><input type="text" name="row['+m+'][AvQuantity]" id="AvQuantity'+m+'" value='+balance+' class="AvQuantity form-control" readonly/><input type="hidden" name="row['+m+'][AvQuantityh]" id="AvQuantityh" class="AvQuantityh form-control"  readonly/></td>'+
                            '<td><input type="text" name="row['+m+'][Quantity]" placeholder="Quantity'+m+'" value='+value.Quantity+' id="quantity" class="quantity form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>'+
                            '<td style="width:10%"><input type="text" name="row['+m+'][BeforeVat]" placeholder="Before Vat" value='+beforevat+' id="beforevat'+m+'" class="beforevat form-control" onkeyup="CalculateTotal(this)" onblur="blurFunction(this)" onkeypress="return ValidateNum(event);" style="color:black;font-weight:bold; border-style:solid;"/></td>'+
                            '<td style="width:10%"><input type="text" name="row['+m+'][UnitPrice]" placeholder="After Vat" value='+value.UnitPrice+' id="unitprice'+m+'" class="unitprice form-control" onkeyup="CalculateTotal(this)" onblur="blurFunction(this)" onkeypress="return ValidateNum(event);" readonly  @can('UnitPrice-Active') ondblclick="unitpriceActive(this)"; @endcan</td>'+
                            '<td><input type="text" name="row['+m+'][BeforeTaxPrice]" id="" class="beforetax form-control" value='+value.BeforeTaxPrice+' style="font-weight:bold;" readonly/></td>'+
                            '<td><input type="text" name="row['+m+'][TaxAmount]" id="taxamounts" class="taxamount form-control" value='+value.TaxAmount+' style="font-weight:bold;" readonly/></td>'+
                            '<td><input type="text" name="row['+m+'][TotalPrice]" id="total" class="total form-control" value='+value.TotalPrice+'  style="font-weight:bold;" readonly/>'+
                            '<input type="hidden" name="row['+m+'][StoreId]" id="storeappend" class="storeappend form-control" value='+value.store_id+' readonly/>'+
                            '<input type="hidden" name="row['+m+'][Common]" id="common" class="common form-control" readonly/>'+
                            '<input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType" class="TransactionType form-control" value="Sales" readonly/>'+
                            '<input type="hidden" name="row['+m+'][ItemType]" id="ItemType" class="ItemType form-control" value="Goods" readonly/>'+
                            '<input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId" class="DefaultUOMId form-control" value="1" readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId" class="NewUOMId form-control" value="1" readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount" class="ConversionAmount form-control" value='+value.Quantity+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity" class="ConvertedQuantity form-control"  value='+value.Quantity+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][mainPrice]" id="mainPrice" class="mainPrice form-control"  value='+value.UnitPrice+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][maxCost]" id="maxCost" class="maxCost form-control" value='+value.MaxCost+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][minCost]" id="minCost" class="minCost form-control" value='+value.minCost+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][averageCost]" id="averageCost" class="averageCost form-control" value='+value.averageCost+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][DiscountAmount]" id="discountamount" class="discountamount form-control" readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][wholesaleminamount]" id="wholesaleminamount" class="wholesaleminamount form-control" value='+value.minamount+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][retailprice]" id="retailprice" class="retailprice form-control" value='+value.RetailerPrice+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][wholesaleprice]" id="wholesaleprice" class="wholesaleprice form-control" value='+value.Wholeseller+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][minimumstock]" id="minimumstock" class="minimumstock form-control" value='+value.minstock+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][avaliableAllquantity]" id="avaliableAllquantity" class="avaliableAllquantity form-control" value='+value.Balance+' readonly="true" style="font-weight:bold;"/>'+
                            '<input type="hidden" name="row['+m+'][checkependingQauntity]" id="checkependingQauntity" class="checkependingQauntity form-control" value='+value.PendingandChecked+' readonly="true" style="font-weight:bold;"/></td>'+
                            '<input type="hidden" name="row['+m+'][itemgroup]" id="itemgroup" class="itemgroup form-control" value='+value.itemGroup+' readonly="true" style="font-weight:bold;"/></td>'+
                            '<td><input type="text" name="row['+m+'][remark]" id="remarks" class="remarks form-control" placeholder="Remark" value="'+remark+'"/></td>'+
                            '<td style="width:6%;text-align:center;"><a type="button" class="" id="viemiteminfo'+m+'" onmouseover="viewiteminformation(this)"><i class="fa-solid fa-info fa-lg" style="color: #00cfe8;"></i></a><button type="button" class="btn btn-lignt btn-sm remove-tr"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></button></td>'+
                            '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                            '</tr>';
                            $("#dynamicTable > tbody").append(tables);
                            var options = $("#hiddenitem > option").clone();
                            var options2 = '<option selected value="'+value.id+'">'+value.Code+', '+value.itemname+','+value.SKUNumber+'</option>';
                            var uomoptions='<option selected value="'+value.UOMID+'">'+value.UOM+'</option>';
                            $('#itemNameSl'+m).append(options); 
                            $("#itemNameSl"+m+" option[title!='"+value.store_id+"']").remove();
                            $("#itemNameSl"+m+" option[value='"+value.itemid+"']").remove();
                            $('#itemNameSl'+m).append(options2);
                            $('#itemNameSl'+m).select2();
                            $('#uom'+m).append(uomoptions);   
                            $('#uom'+m).select2();
                });
                CalculateGrandTotal();
            }
            function viewiteminformation(ele) {
                var value= $(ele).closest('tr').find('.vals').val()||0;
                var retailprice=$(ele).closest('tr').find('.retailprice').val()||0;
                var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val()||0;
                var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val()||0;
                var minimumstock=$(ele).closest('tr').find('.minimumstock').val()||0;
                var AllAvailableQuantity=$(ele).closest('tr').find('.avaliableAllquantity').val()||0;
                var checkependingQauntity=$(ele).closest('tr').find('.checkependingQauntity').val()||0;
                var mincost=$(ele).closest('tr').find('.minCost').val()||0;
                var maxcost=$(ele).closest('tr').find('.maxCost').val()||0;
                var averagecost=$(ele).closest('tr').find('.averageCost').val()||0;
                var itemgroup=$(ele).closest('tr').find('.itemgroup').val()||0;
                var cosetype=$('#costType').val();
                var cost=cosetype==0?maxcost:averagecost;
                mincostbv=(parseFloat(mincost)/1.15).toFixed(2);
                maxcostbv=(parseFloat(maxcost)/1.15).toFixed(2);
                averagecostbv=(parseFloat(averagecost)/1.15).toFixed(2);
                var maxquantity=parseFloat(AllAvailableQuantity)-parseFloat(checkependingQauntity)-parseFloat(minimumstock);
                maxquantity=maxquantity>=0?maxquantity:'';
                var retailpriceav=0;
                var wholesalepriceav=0;
                    retailpriceav=(retailprice/1.15).toFixed(2);
                    retailprice=numformat(retailprice);
                    retailpriceav=numformat(retailpriceav);
                    wholesalepriceav=(wholesaleprice/1.15).toFixed(2);
                    wholesaleprice=numformat(wholesaleprice);
                    wholesalepriceav=numformat(wholesalepriceav);

                    $('#popoveretailprice').html(retailpriceav);
                    $('#popoveretailpriceav').html(retailprice);
                    $('#popoverwholesaleprice').html(wholesalepriceav);
                    $('#popoverwholesalepriceav').html(wholesaleprice);
                    $('#popovereminqty').html(minAmount);
                    $('#popoveremaxqty').html(maxquantity);

                    $('#mincostbvlbl').html(mincostbv);
                    $('#mincostlbl').html(mincost);
                    $('#averagecostbvlbl').html(averagecostbv);
                    $('#averagecostlbl').html(averagecost);
                    $('#maxcostbvlbl').html(maxcostbv);
                    $('#maxcostlbl').html(maxcost);
                    console.log('group='+itemgroup);
                    switch (itemgroup) {
                        case 'Local':
                            var localcostpermission=$('#localcost').val();
                                switch (localcostpermission) {
                                    case '1':
                                        removeclassfromcost();
                                        costTablesetColor(cosetype);
                                        break;
                                    default: //if it doesn't have permission
                                        addclasstocost();
                                        removeAverageCostColor();
                                        removeMaxCostColor();
                                        break;
                                }
                            break;
                        default:
                            
                            var importcostpermission=$('#importcost').val();
                                switch (importcostpermission) {
                                    case '1':
                                            removeclassfromcost();
                                            costTablesetColor(cosetype);
                                        break;
                                    default: //if it doesn't have permission
                                            addclasstocost();
                                            removeAverageCostColor();
                                            removeMaxCostColor();
                                        break;
                                }
                            break;
                    }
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
            function costTablesetColor(costtype){
            switch (costtype) {
                case '1':
                    setAverageCostColor();
                    break;
                case '0':
                    setMaxCostColor();
                break;
                default:
                    break;
            }
        }
            function addclasstocost(){
                $('#mincostbvlbl').html('Access Denied!');  
                $('#averagecostbvlbl').html('Access Denied!'); 
                $('#maxcostbvlbl').html('Access Denied!');
                $('#mincostlbl').html('Access Denied!');
                $('#averagecostlbl').html('Access Denied!');
                $('#maxcostlbl').html('Access Denied!');
                $("#mincostlbl").addClass("badge badge-pill badge-light-danger mr-1");
                $("#averagecostlbl").addClass("badge badge-pill badge-light-danger mr-1");
                $('#maxcostlbl').addClass('badge badge-pill badge-light-danger mr-1');
                $("#mincostbvlbl").addClass("badge badge-pill badge-light-danger mr-1");
                $("#averagecostbvlbl").addClass("badge badge-pill badge-light-danger mr-1");
                $('#maxcostbvlbl').addClass('badge badge-pill badge-light-danger mr-1');
            }
            function removeclassfromcost(){
                $("#mincostlbl").removeClass("badge badge-pill badge-light-danger mr-1");
                $("#averagecostlbl").removeClass("badge badge-pill badge-light-danger mr-1");
                $('#maxcostlbl').removeClass('badge badge-pill badge-light-danger mr-1');
                $("#mincostbvlbl").removeClass("badge badge-pill badge-light-danger mr-1");
                $("#averagecostbvlbl").removeClass("badge badge-pill badge-light-danger mr-1");
                $('#maxcostbvlbl').removeClass('badge badge-pill badge-light-danger mr-1');
            }
            function setAverageCostColor(){
                $("#averagecosttr").addClass("table-success");
                $("#averagecostabletr").addClass("table-success");
            }
            function setMaxCostColor(){
                $("#maxcosttr").addClass("table-success");
                $("#maxcostabletr").addClass("table-success");
            }
            function removeAverageCostColor(){
                $("#averagecosttr").removeClass("table-success");
                $("#averagecostabletr").removeClass("table-success");
            }
            function removeMaxCostColor(){
                $("#maxcostabletr").removeClass("table-success");
                $("#maxcosttr").removeClass("table-success");
            }
            
            function selectallcheck(){
                if( $('#selectall').is(':checked') ){
                    $('.proformacheckbox').prop('checked', true);
                } else{
                    $('.proformacheckbox').prop('checked', false);
                }
            }
            function proformalist(fyear) {
                    proformatables=$('#proformatable').DataTable({
                        responsive: true,
                        processing: true,
                        serverSide: true,
                        fixedHeader: true,
                        searchHighlight: true,
                        destroy:true,
                        lengthMenu: [[50, 100], [50, 100]],
                        "pagingType": "simple",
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
                        url: "{{ url('proformalist') }}/"+fyear,
                        type: 'GET',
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
                            setFocus();
                        },
                    },
                    columns: [
                    { data:'DT_RowIndex'},
                    { data: 'DocumentNumber', name: 'DocumentNumber',orderable: false },
                    { data: 'type', name: 'type',orderable: false },
                    { data: 'RfQNumber', name: 'RfQNumber',orderable: false },
                    { data: 'Name', name: 'Name',orderable: false },
                    { data: 'TinNumber', name: 'TinNumber',orderable: false },
                    { data: 'ContactPerson', name: 'ContactPerson',orderable: false },
                    { data: 'ContactPersonPhone', name: 'ContactPersonPhone',orderable: false },
                    { data: 'StoreName', name: 'StoreName',orderable: false },
                    { data: 'CreatedDate', name: 'CreatedDate',orderable: false },
                    { data: 'expireDate', name: 'expireDate',orderable: false },
                    { data: 'Status', name: 'Status',orderable: false },
                    { data: 'id', name: 'id',orderable: false }
                    ],
                    columnDefs: [ {
                        targets: 12,
                        data: "",
                        render: function ( data, type, row, meta ) {
                            var anchor='<a class="DocPrInfo" href="javascript:void(0)" data-id='+data+' title="View sales"><i class="fa-sharp fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
                            var proformaprint='<a class="dropdown-item proformapreview" data-id="'+data+'"  data-type="'+row.type+'"   title="Print"><i class="fa fa-eye"></i></a>';
                            return anchor;
                        }
                    },
                    ],
                    "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull){
                        switch (aData.Status) {
                            case 'Pass-Sold':
                                    $(nRow).find('td:eq(11)').css({"color": "#1cc88a", "font-weight": "bold","text-shadow":"1px 1px 10px #1cc88a"});
                                break;
                            case 'Pass':
                                    $(nRow).find('td:eq(11)').css({"color": "#1cc88a", "font-weight": "bold","text-shadow":"1px 1px 10px #1cc88a"});
                            break;
                            case 'Void':
                                $(nRow).find('td:eq(11)').css({"color": "#e74a3b", "font-weight": "bold","text-shadow":"1px 1px 10px #e74a3b"});
                            break;
                            case 'pending..':
                                $(nRow).find('td:eq(11)').css({"color": "#F1941D", "font-weight": "bold","text-shadow":"1px 1px 10px #F1941D"});
                            break;
                            case 'Expired':
                                    $(nRow).find('td:eq(11)').css({"color": "#e74a3b", "font-weight": "bold","text-shadow":"1px 1px 10px #e74a3b"});
                            break;
                            default:
                                $(nRow).find('td:eq(11)').css({"color": "#e74a3b", "font-weight": "bold","text-shadow":"1px 1px 10px #e74a3b"});
                                break;
                        }
                    }
                });
            }
            function setFocus(){ 
                $($('#proformatable tbody > tr')[gblIndex]).addClass('selected');  
            }
            $('#proformatable tbody').on('click', 'tr', function () {
                    $('#proformatable tbody > tr').removeClass('selected');
                    $(this).addClass('selected');
                    gblIndex = $(this).index();
            });
            
            $('.filter-select').change(function(){
                var search = [];
                $.each($('.filter-select option:selected'), function(){
                    search.push($(this).val());
                    });
                search = search.join('|');
                proformatables.column(8).search(search, true, false).draw(); 
            });
            function wrapcustomeredit(id)
            {
                $.get("showwarapupcustomer/"+id, function (data, textStatus, jqXHR) {
                    $('#NameOfCustomer').selectpicker('val',data.cwrp.customer_id).trigger('change');
                    $('#ProformaNumber').val(data.cwrp.proformaNumber);
                    $('#customerproformaid').val(data.cwrp.id);
                    $('#wrapupproformaid').val(data.cwrp.proforma_id);
                    $("#wrapupcustomermodal").modal('show');
                    });
            }
            function  proformaitemedit(id){
                    var option='';
                    var itemtosend='';
                    $.get("showproformaitem/"+id, function (data, textStatus, jqXHR) {
                    $('#HeaderId').val(data.proformaitem.proforma_id);
                    $('#ItemName').selectpicker('val',data.proformaitem.regitem_id);
                    $('#Quantity').val(data.proformaitem.Quantity);
                    $('#defPrice').val(data.proformaitem.Dprice);
                    $('#BeforeVat').val((data.proformaitem.UnitPrice*1.15).toFixed(2));
                    $('#UnitPrice').val(data.proformaitem.UnitPrice);
                    $('#mainPricei').val(data.proformaitem.UnitPrice*data.proformaitem.ConversionAmount);
                    $('#BeforeTaxPrice').val(data.proformaitem.BeforeTaxPrice);
                    $('#TaxAmount').val(data.proformaitem.TaxAmount);
                    $('#TotalPrice').val(data.proformaitem.TotalPrice);
                    $('#convertedqi').val(data.proformaitem.ConvertedQuantity);
                    $('#convertedamnti').val(data.proformaitem.ConversionAmount);
                    $('#newuomi').val(data.proformaitem.NewUOMId);
                    $('#defaultuomi').val(data.proformaitem.DefaultUOMId);
                    $('#itemdescription').val(data.proformaitem.Memo);
                    var memo=data.proformaitem.Memo;
                    $('#itemdescriptionCounter').html(memo.length+'/100');
                    option = "<option selected value='"+data.proformaitem.NewUOMId+"'>"+data.uomname+"</option>";
                    $("#uoms").empty();
                    $("#uoms").append(option);
                    $('#uoms').select2();
                    itemtosend=data.proformaitem.regitem_id;
                    if(itemtosend!=''){
                        $.ajax({
                            type: "DELETE",
                            url: "saleUOMS/"+itemtosend,
                            data: "",
                            dataType: "",
                            success: function (response) {
                                    if(response.sid){
                                    var defname=response['defuom'];
                                    var defid=response['uomid'];
                                    var optioneditdefault = "<option value='"+defid+"'>"+defname+"</option>";
                                    $("#uoms").append(optioneditdefault);
                                    $("#defaultuomi").val(defid);
                                    $("#newuomi").val(defid);
                                    $("#convertedamnti").val("1");
                                    $.each(response.sid, function (index, value) {
                                        var name=value.ToUnitName;
                                        var id=value.ToUomID;
                                        var optionedit = "<option value='"+id+"'>"+name+"</option>";
                                        $("#uoms").append(optionedit);
                                    });
                                    $('#uoms').select2();
                                }
                        }
                    });
                }
                });
                var storeid=$('#store').val();
                var uomname = $(this).data('uom');
                $('#storeId').val(storeid);
                $('#triggervalue').val('1');
                $('#itemid').val(id);
                $("#IteminlineForm").modal('show');
                $("#savebuttonsaleitem").show();
                $("#savebuttonsaleitem").text("Update");
                $("#savebuttonitem").hide();
            }
            function deleteConfirmation(id) {
                        swal.fire({
                        title: "Delete",
                        icon: 'question',
                        text: "Are You sure do you want to delete this data!",
                        type: "warning",
                        showCancelButton: !0,
                        allowOutsideClick: false,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Delete",
                        cancelButtonText: "Cancel",
                        reverseButtons: !0
                    }).then(function (e) {
                        if (e.value === true) {
                            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                            $.ajax({
                                type: 'DELETE',
                                url: "{{url('/proformadelete')}}/" + id,
                                data: {_token: CSRF_TOKEN},
                                dataType: 'JSON',
                                success: function (results) {
                                    if (results.success) {
                                            swal.fire({
                                                position: 'top-end',
                                                title:"Done",
                                                icon: 'success',
                                                text:results.success,
                                                showConfirmButton: false,
                                                timer:2000
                                                })
                                        var oTable = $('#datatable-crud-childsale').dataTable();
                                        oTable.fnDraw(false);
                                        $('#numberofItemsLbl').text(results.countitem);
                                        $.each(results.pricing, function (index, value) {
                                            var beforetax=value.BeforeTaxPrice;
                                            var tax=parseFloat(beforetax)*15/100;
                                            var grandTotal=parseFloat(beforetax)+parseFloat(tax);
                                            $('#subtotalLbl').html(numformat(beforetax));
                                            $('#taxLbl').html(numformat(tax.toString().match(/^\d+(?:\.\d{0,2})?/)));
                                            $('#grandtotalLbl').text(numformat(grandTotal.toString().match(/^\d+(?:\.\d{0,2})?/)));
                                        });
                                    } else {
                                            swal.fire({
                                                title:"Whoos",
                                                icon:'error',
                                                text:results.error,
                                            });
                                            $('#numberofItemsLbl').text(results.countitem);
                                            $.each(results.pricing, function (index, value) {
                                            var beforetax=value.BeforeTaxPrice;
                                            var tax=parseFloat(beforetax)*15/100;
                                            var grandTotal=parseFloat(beforetax)+parseFloat(tax);
                                            $('#subtotalLbl').html(numformat(beforetax));
                                            $('#taxLbl').html(numformat(tax.toString().match(/^\d+(?:\.\d{0,2})?/)));
                                            $('#grandtotalLbl').text(numformat(grandTotal.toString().match(/^\d+(?:\.\d{0,2})?/)));
                                        });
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
            $('#proformaextendbuttoninfo').click(function(){
                var id=$('#recordIds').val();
                var proformaexpiredate=$('#proformaexpiredate').val();
                $('#proformaextendid').val(id);
                //$('#extendExpireDate').val(proformaexpiredate);
                $('#oldExpireDate').val(proformaexpiredate);
                $("#proformaextendmodal").modal('show');
            });
            $('#proformaextendbutton').click(function(){
                var form = $("#proformaextendform");
                var formData = form.serialize();
                $.ajax({
                    type: "POST",
                    url: "{{ url('proformaextends') }}",
                    data: formData,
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
                            $("#proformaextendbuttoninfo").hide();
                        },
                    success: function (response) {
                        if(response.success){
                            toastrMessage('success',response.success,'Done!');
                            $("#proformaeditbutton").show();
                            $("#proformavoidbuttoninfo").show();
                            $("#winnerbutton").show();
                            $("#failbutton").show();
                            $('#infoStatus').html("<label strong style='font-size: 14px;color:#F1941D;font-weight:bold;text-shadow:1px 1px 10px #F1941D;'>pending..</label>");
                            var oTable = $('#docInfoItem').dataTable();
                            oTable.fnDraw(false);
                            $("#proformaextendmodal").modal('hide');
                            $("#proformaextendform")[0].reset();
                        }
                        else if(response.errors){
                            
                            if(response.errors.extendDays){
                                $('#extendDays-error').html( response.errors.extendDays[0])
                            }
                            if(response.errors.extendExpireDate){
                                $('#extendExpireDate-error').html( response.errors.extendExpireDate[0])
                            }
                        }
                    }
                });
            });
            $('#proformavoidbutton').click(function(){
                var form = $("#proformavoidform");
                var formData = form.serialize();
                $.ajax({
                    type: "POST",
                    url: "{{ url('proformavoid') }}",
                    data: formData,
                    dataType: "",
                        beforeSend: function () {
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
                    ,
                    success: function (response) {
                        if(response.success){
                            toastrMessage('success',response.message,'Saved!');
                            var oTable = $('#proformatable').dataTable();
                            oTable.fnDraw(false);
                            $("#proformavoidmodal").modal('hide');
                            $("#proformavoidform")[0].reset();
                            $('#proformavoidbuttoninfo').hide();
                            $('#proformaeditbutton').hide();
                            $('#winnerbutton').hide();
                            $('#failbutton').hide();
                            $('#proformaundovoidbuttoninfo').show();
                        }
                        else if(response.errors){
                        $('#proformavoidbutton').prop( "disabled", false );
                        $('#proformavoidbutton').text('Void');
                            if(response.errors.voidReason){
                                $('#voidreason-error' ).html( response.errors.voidReason[0])
                            }
                        }
                        else{
                            swal.fire("Whoops!", 'Something went wrong please contact support team.', "error");
                        }
                    }
                });
            });

                $('#customer').on ('change', function () {
                    $('#customer-error').html('');
                    $('#customerInfoCardDiv').show();
                    var customerid = $('#customer').val();
                    var witholdsetle=$('#hidewitholdi').val();
                    var vatsetled=$('#hidevati').val();
                    $('#numberofItemsLbl').html('0');
                    
                    if(customerid!=''){
                    $.ajax({
                        type: "GET",
                        url: "showcustomerproforma/"+customerid,
                        success: function (response) {
                            $.each(response.customer, function (index, value) { 
                                $('#cname').text(value.Name);
                                $('#ccategory').text(value.CustomerCategory);
                                $('#ctinNumber').text(value.TinNumber);
                                $('#cdefaultPrice').text(value.DefaultPrice);
                                $('#cvat').text(value.VatType+"%");
                                $('#vatTitleLbl').text('Vat('+value.VatType+"%)");
                                $('#witholdPercenti').val(value.Witholding);
                                $('#vatPercenti').val(value.VatType);
                                $('#cwithold').html(value.Witholding+"%");
                            });
                            switch (response.countitem) {
                                case 0:
                                    $('#profomrahistorytableforaddandeditdiv').hide();
                                    break;
                                default:
                                    $('#profomrahistorytableforaddandeditdiv').show();
                                    listcustomerhavehistory(customerid);
                                    break;
                            }
                        }
                    });
                }
            });
            function listcustomerhavehistory(customerid) {
                    $('#profomrahistorytableforaddandedit').DataTable({
                            responsive: true,
                            processing: true,
                            serverSide: true,
                            searching: true,
                            paging: false,
                            ordering:false,
                            info: false,
                            searchHighlight: true,
                            destroy:true,
                            "pagingType": "simple",
                            "pageLength": 5,
                            language: { search: '', searchPlaceholder: "Search here"},
                            "dom": "<'row'<'col-lg-8 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                            "<'row'<'col-sm-12'tr>>" +
                            "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                            ajax: {
                                url: "{{ url('proformahistorylistforadd') }}/"+customerid,                   
                                type: 'GET',
                            },
                            columns: [
                                {data:'DT_RowIndex'},
                                {data: 'DocumentNumber',name:'DocumentNumber'},
                                {data: 'Status',name:'Status'},
                                {data: 'CreatedDate',name:'CreatedDate'},
                                {data: 'username',name:'username'},
                            ],
                        });
            }
            $('#savebutton').click(function(){
                var tablelength=$('#wrapuptable tr').length;
                var cust = customer.value;
                var arr = [];
                var found = 0;
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                var numofitems=$('#numberofItemsLbl').text();
                var custarray=[];
                var custfound=0;
                var proformatype=$('#proformaType').val();
                var id=$('#proformaid').val()||0;
                $('.eName').each (function() {
                    var name=$(this).val();
                    if(arr.includes(name))
                    found++;
                    else
                    arr.push(name);
                });
                $('.custName').each (function() {
                    var cname=$(this).val();
                    if(custarray.includes(cname))
                    custfound++;
                    else
                    custarray.push(cname);
                });
                if(found){
                    toastrMessage("error","Item Name Can't Duplicates","Error");
                }
                if(proformatype==="Three" && tablelength == "1" )
                    {
                        toastrMessage("error","You should add atleast one customer for Three proforma type","Error");
                    }
                else{
                    if(custfound){
                    toastrMessage("error","Three type customer is duplicate","Error");
                    }
                    else if(numofitems==0){
                        toastrMessage("error","You should add atleast one item","Error");
                    }
                    else{
                            $.ajax({
                                type: "POST",
                                url: "proformasave",
                                data: formData,
                                dataType: "",
                                beforeSend: function () {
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
                                if(response.errors){
                                    
                                    if(response.errors.customer){
                                        $('#customer-error' ).html( response.errors.customer[0]);
                                    }
                                    if(response.errors.contactPersonName){
                                        $('#contactPersonName-error' ).html( response.errors.contactPersonName[0]);
                                    }
                                    if(response.errors.ContactPersonPhone){
                                        $('#ContactPersonPhone-error' ).html( response.errors.ContactPersonPhone[0]);
                                    }
                                    if(response.errors.orderBy){
                                        $('#orderBy-error' ).html( response.errors.orderBy[0]);
                                    }
                                    if(response.errors.store){
                                        $('#store-error' ).html( response.errors.store[0]);
                                    }
                                    if(response.errors.rfqNumber){
                                        $('#rfqNumber-error' ).html( response.errors.rfqNumber[0]);
                                    }
                                    if(response.errors.date){
                                        $('#date-error' ).html( response.errors.date[0]);
                                    }
                                    if(response.errors.priceValidity){
                                        $('#priceValidity-error' ).html( response.errors.priceValidity[0]);
                                    }
                                    if(response.errors.deliveryTime){
                                        $('#deliveryTime-error' ).html( response.errors.deliveryTime[0]);
                                    }
                                    if(response.errors.proformaType){
                                        $('#proformaType-error' ).html( response.errors.proformaType[0]);
                                    }
                                    if(response.errors.proformaFor){
                                        $('#proformaFor-error' ).html( response.errors.proformaFor[0]);
                                    }
                                }
                                if(response.errorv3){
                                    for(k=1;k<=m1;k++){
                                        var custname=($('#custName'+k)).val();
                                        var proformaNumber=($('#proformaNumber'+k)).val()||0;
                                        if(isNaN(parseFloat(custname))||parseFloat(custname)==0){
                                                $('#select2-custName'+k+'-container').parent().css('background-color',errorcolor);
                                        }
                                        if(isNaN(parseFloat(proformaNumber))||parseFloat(proformaNumber)==0){
                                                $('#proformaNumber'+k).css("background", errorcolor);
                                            }
                                    }
                                }
                                if(response.errorv2){
                                    var error_html = '';
                                        for(var k=1;k<=m;k++){
                                            var itmid=($('#itemNameSl'+k)).val();
                                            if(isNaN(parseFloat(itmid))||parseFloat(itmid)==0){
                                                $('#select2-itemNameSl'+k+'-container').parent().css('background-color',errorcolor);
                                            }
                                            var beforevat=($('#beforevat'+k)).val()||0;
                                            if(isNaN(parseFloat(beforevat))||parseFloat(beforevat)==0){
                                                $('#beforevat'+k).css("background", errorcolor);
                                            }
                                            var unitprice=($('#unitprice'+k)).val()||0;
                                            if(isNaN(parseFloat(unitprice))||parseFloat(unitprice)==0){
                                                $('#unitprice'+k).css("background", errorcolor);
                                            }
                                        }
                                        toastrMessage("error","Please insert a valid data on highlighted fields","Error");
                                }
                                if(response.success){
                                    $("#inlineForm").modal('hide');
                                    $("#dynamicTable tbody").empty();
                                    $("#wrapuptable tbody").empty();
                                    $("#Register")[0].reset();
                                    var oTable = $('#proformatable').dataTable();
                                    oTable.fnDraw(false);
                                    
                                    switch (id) {
                                        case 0:
                                            gblIndex=gblIndex+1;
                                            break;
                                        default:
                                            gblIndex= gblIndex;
                                            break;
                                    }
                                    toastrMessage("success","Your proforma data is successfully saved","Proforma Saved");
                                }
                            }
                        });
                    }
                }
            });
            
            $('body').on('click', '.addbutton', function() {
            $("#proformaid").val("");
            $("#documentNumber").val("");
            $("#calcutionhide").val("0");
            $("#inlineForm").modal('show');
            $("#savebutton").show();
            $('#exampleModalScrollableTitleNew').html('Add Proforma');
            $("#savebutton").find('span').text("Save");
            $("#savedicon").removeClass("fa-sharp fa-solid fa-floppy-disk");
            $("#savedicon").removeClass("fa-duotone fa-pen");
            $("#savedicon").addClass("fa-sharp fa-solid fa-floppy-disk");
            $('#customerInfoCardDiv').hide();
            $('#proformaFalldiv').hide();
            $('#customerdiv').show();
            $('#storediv').show();
            $('#itemInfoCardDiv').hide();
            $("#saveupbutton").hide();
            $("#dynamicTable").hide();
            $("#adds").hide();
            $('#subtotalLbl').html('0.0');
            $('#taxLbl').html('0.0');
            $('#grandtotalLbl').html('0.0');
            $('#numberofItemsLbl').html('0');
            $('#hidewitholdi').val('1');
            $('#hidevati').val('1');
            $("#datatable-crud-child").hide();
            $("#datatable-crud-childsale").hide();
            $("#witholdingTr").hide();
            $("#netpayTr").hide();
            $("#pricetable").hide();
            $("#vatTr").hide();
            $("#hidewitholdTr").hide();
            $('#mrcdiv').show();
            $("#discountTr").hide();
            $("#date").datepicker({dateFormat: "yy-mm-dd"}).datepicker("setDate", new Date());
            $("#iteminfo").hide();
            $('#proformaFordiv').hide();
            $('#customer').select2('destroy');
            $('#customer').val('').select2();
            $('#proformaType').select2('destroy');
            $('#proformaType').val('').select2();
            $('#orderBy').select2('destroy');
            $('#orderBy').val('').select2();
            $('#deliveryTime').select2('destroy');
            $('#deliveryTime').val('').select2();
            $('#proformaFor').select2('destroy');
            $('#proformaFor').val('').select2();
            $('#proformaFor').select2('destroy');
            $('#proformaFor').val('').select2();
            $('#store').select2('destroy');
            $('#store').val('').select2();
            $('#warranty').select2('destroy');
            $('#warranty').val('').select2();
            $("#store option[value!=0]").prop('disabled',false);
            $("#customer option[value!=0]").prop('disabled',false);
            $("#wrapuptable tbody").empty();
        });
            
            $('body').on('click', '.addRow', function() {
                    var customer=$('#customer').val()||0;
                    switch (customer) {
                        case 0:
                            toastrMessage('error','Please select customer','Error');
                            break;
                        default:
                                var lastrowcount=$('#wrapuptable tr:last').find('td').eq(4).find('input').val();
                                var custname=$('#custName'+lastrowcount).val();
                                if(custname!==undefined && custname===null){
                                        $('#select2-custName'+lastrowcount+'-container').parent().css('background-color',errorcolor);
                                        toastrMessage('error',"Please select item from highlighted field","Error");
                                }
                                else{
                                    ++k;
                                    ++m1;
                                    var tr='<tr class="dynamic-added">'+
                                    '<td>'+k+'</td>'+
                                    '<td style="width: 60%;"><select class="select2 form-control custName" id="custName'+m1+'" name="proformarow['+m1+'][proformaFor]" onchange="customerVal(this)"</select></td>'+
                                    '<td><input type="text" name="proformarow['+m1+'][proformaNumber]" id="proformaNumber'+m1+'" onkeyup="removercolor(this)" placeholder="Proforma Number" class="form-control"></td>'+
                                    '<td><a href="javascript:void(0)" class="btn btn-lignt btn-sm deleteRow"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></td>'+
                                    '<td style="display:none;"><input type="hidden" name="proformarow['+m1+'][vals]" id="customervals'+m1+'" class="cutomervals form-control" readonly="true" style="font-weight:bold;" value="'+m1+'"/></td>'+
                                    '</tr>';
                                    $("#wrapuptable > tbody").append(tr);
                                    var customer = $('#customer').val()||0;
                                    var options = $("#customer > option").clone();
                                    var options2 ='<option selected disabled value=""></option>';
                                    $('#custName'+m1).append(options);
                                    $("#custName"+m1+" option[title='"+customer+"']").remove();
                                    $('#custName'+m1).append(options2);
                                    $('#custName'+m1).select2();
                                    for(var inc=1;inc<=m1;inc++){
                                        if(($('#custName'+inc).val())!=undefined){
                                            var selectedval=$('#custName'+inc).val();
                                            $("#custName"+m1+" option[value='"+selectedval+"']").remove();   
                                        }
                                    }
                                    $('#custName'+m1).select2({
                                        placeholder: "select customer",
                                    });
                                } 
                            break;
                    }
            });
            function removercolor(ele) {
                var uniquevalue=$(ele).closest('tr').find('.cutomervals ').val();
                console.log('as='+uniquevalue);
                $('#proformaNumber'+uniquevalue).css("background", "white");
            }
                function customerVal(ele) {
                    var idval = $(ele).closest('tr').find('.cutomervals').val();
                    $('#select2-custName'+idval+'-container').parent().css('background-color',"white");
                }
            $("#adds").on('click', function() {
                var lastrowcount=$('#dynamicTable tr:last').find('td').eq(12).find('input').val();
                var itemids=$('#itemNameSl'+lastrowcount).val();
                if(itemids!==undefined && itemids===null){
                        $('#select2-itemNameSl'+lastrowcount+'-container').parent().css('background-color',errorcolor);
                        toastrMessage('error',"Please select item from highlighted field","Error");
                } else{
                        ++i;
                        ++j;
                        ++m;
                        appendtable(j,m);
                        var sc = $('#salecounti').val();
                        $('.common').val(sc);
                        renumberRows();
                        var sroreidvar = $('#store').val();
                        $('.storeappend').val(sroreidvar);
                        var options = $("#hiddenitem > option").clone();
                        var options2 ='<option selected disabled value=""></option>';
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
                            placeholder: "Select item here",
                        });
                }
        });
        function appendtable(j,m){
                var tables= '<tr id="row'+j+'" class="dynamic-added">'+
                '<td>'+j+'</td>'+
                '<td style="width: 30%;"><select id="itemNameSl'+m+'" class="select2 form-control eName" onchange="itemVal(this)" name="row['+m+'][ItemId]"></select>'+
                '<textarea placeholder="Write Description here..." class="form-control Memo" id="Memo'+m+'" name="row['+m+'][Memo]"></textarea></td>'+
                '<td style="width:10%"><select id="uom'+m+'" class="select2 form-control uom" onchange="uomVal(this)" name="row['+m+'][uom]"><span></td>'+
                '<td><input type="text" name="row['+m+'][AvQuantity]" id="AvQuantity" class="AvQuantity form-control" readonly/><input type="hidden" name="row['+m+'][AvQuantityh]" id="AvQuantityh" class="AvQuantityh form-control"  readonly/></td>'+
                '<td><input type="text" name="row['+m+'][Quantity]" placeholder="Quantity" id="quantity" class="quantity form-control" onkeyup="CalculateTotal(this)" onkeypress="return ValidateNum(event);"/></td>'+
                '<td style="width:10%"><input type="text" name="row['+m+'][BeforeVat]" placeholder="Before Vat" id="beforevat'+m+'" class="beforevat form-control" onkeyup="CalculateTotal(this)" onblur="blurFunction(this)" onkeypress="return ValidateNum(event);" style="color:black;font-weight:bold; border-style:solid;"/></td>'+
                '<td style="width:10%"><input type="text" name="row['+m+'][UnitPrice]" placeholder="After Vat" id="unitprice'+m+'" class="unitprice form-control" onkeyup="CalculateTotal(this)" onblur="blurFunction(this)" onkeypress="return ValidateNum(event);" readonly  @can('UnitPrice-Active') ondblclick="unitpriceActive(this)"; @endcan</td>'+
                '<td><input type="text" name="row['+m+'][BeforeTaxPrice]" id="" class="beforetax form-control"  style="font-weight:bold;" readonly/></td>'+
                '<td><input type="text" name="row['+m+'][TaxAmount]" id="taxamounts" class="taxamount form-control"  style="font-weight:bold;" readonly/></td>'+
                '<td><input type="text" name="row['+m+'][TotalPrice]" id="total" class="total form-control"  style="font-weight:bold;" readonly/>'+
                '<input type="hidden" name="row['+m+'][StoreId]" id="storeappend" class="storeappend form-control" readonly/>'+
                '<input type="hidden" name="row['+m+'][Common]" id="common" class="common form-control" readonly/>'+
                '<input type="hidden" name="row['+m+'][TransactionType]" id="TransactionType" class="TransactionType form-control" value="Sales" readonly/>'+
                '<input type="hidden" name="row['+m+'][ItemType]" id="ItemType" class="ItemType form-control" value="Goods" readonly/>'+
                '<input type="hidden" name="row['+m+'][DefaultUOMId]" id="DefaultUOMId" class="DefaultUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][NewUOMId]" id="NewUOMId" class="NewUOMId form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][ConversionAmount]" id="ConversionAmount" class="ConversionAmount form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][ConvertedQuantity]" id="ConvertedQuantity" class="ConvertedQuantity form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][mainPrice]" id="mainPrice" class="mainPrice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][maxCost]" id="maxCost" class="maxCost form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][minCost]" id="minCost" class="minCost form-control"  readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][averageCost]" id="averageCost" class="averageCost form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][DiscountAmount]" id="discountamount" class="discountamount form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][wholesaleminamount]" id="wholesaleminamount" class="wholesaleminamount form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][retailprice]" id="retailprice" class="retailprice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][wholesaleprice]" id="wholesaleprice" class="wholesaleprice form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][minimumstock]" id="minimumstock" class="minimumstock form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][avaliableAllquantity]" id="avaliableAllquantity" class="avaliableAllquantity form-control" readonly="true" style="font-weight:bold;"/>'+
                '<input type="hidden" name="row['+m+'][checkependingQauntity]" id="checkependingQauntity" class="checkependingQauntity form-control" readonly="true" style="font-weight:bold;"/></td>'+
                '<input type="hidden" name="row['+m+'][itemgroup]" id="itemgroup" class="itemgroup form-control" readonly="true" style="font-weight:bold;"/></td>'+
                '<td><input type="text" name="row['+m+'][remark]" id="remarks" class="remarks form-control" placeholder="Remark"  style="font-weight:bold;"/></td>'+
                '<td style="width:6%;text-align:center;"><a type="button" class="" id="viemiteminfo'+m+'" onmouseover="viewiteminformation(this)"><i class="fa-solid fa-info fa-lg" style="color: #00cfe8;"></i></a><button type="button" class="btn btn-lignt btn-sm remove-tr"><i class="fa-sharp fa-solid fa-x" style="color: #f03000;"></i></button></td>'+
                '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                '</tr>';
                $("#dynamicTable > tbody").append(tables);
        }
        $(document).on('click', '.deleteRow', function() {
            --k;
            $(this).parents('tr').remove();
            renumberowswrapup();
        });
        function blurFunction(ele) {
            var inputid = ele.getAttribute('id');
            var mainPrice = $(ele).closest('tr').find('.mainPrice').val();
            var proformapriceupdatepermission=$('#proformapriceupdatepermission').val();
            var value= $(ele).closest('tr').find('.vals').val()||0;
            var maxcost=$(ele).closest('tr').find('.maxCost').val()||0;
            var averagecost=$(ele).closest('tr').find('.averageCost').val()||0;
            var cosetype=$('#costType').val();
            var cost=cosetype==0?maxcost:averagecost;
            $('#beforevat'+value).css("background", 'white');
            $('#unitprice'+value).css("background", 'white');
            switch (inputid) {
                case 'beforevat'+value:
                    var beforevat = $(ele).closest('tr').find('.beforevat').val()||0;
                        cost=cost/1.15;
                        mainPrice=mainPrice/1.15;
                        switch (proformapriceupdatepermission) {
                            case '0':
                                    if(parseFloat(beforevat)<parseFloat(cost)){
                                    $(ele).closest('tr').find('.beforevat').val('');
                                    $(ele).closest('tr').find('.unitprice').val('');
                                    $('#beforevat'+value).css("background", errorcolor);
                                    $('#unitprice'+value).css("background", errorcolor);
                                    toastrMessage('error','Price must be greater than cost','Error');
                                }
                                break;
                                
                            default:
                            
                                break;
                        }
                        
                    break;
                default:
                    var unitprice = $(ele).closest('tr').find('.unitprice').val()||0;
                    switch (proformapriceupdatepermission) {
                        case '0':
                            if(parseFloat(unitprice)<parseFloat(cost)){
                                $(ele).closest('tr').find('.beforevat').val('');
                                $(ele).closest('tr').find('.unitprice').val('');
                                $('#beforevat'+value).css("background", errorcolor);
                                $('#unitprice'+value).css("background", errorcolor);
                                toastrMessage('error','Price must be greater than retail price','Error');
                            }
                            break;
                    
                        default:
                            break;
                    }
                    
                    break;
            }
        }
        function CalculateTotal(ele){
            var availableq = $(ele).closest('tr').find('.AvQuantity').val();
            var quantity = $(ele).closest('tr').find('.quantity').val();
            var mainPrice = $(ele).closest('tr').find('.mainPrice').val();
            var minAmount=$(ele).closest('tr').find('.wholesaleminamount').val();
            var retialprice=$(ele).closest('tr').find('.retailprice').val();
            var wholesaleprice=$(ele).closest('tr').find('.wholesaleprice').val();
            var minimumstock=$(ele).closest('tr').find('.minimumstock').val();
            var AllAvailableQuantity=$(ele).closest('tr').find('.avaliableAllquantity').val();
            var checkependingQauntity=$(ele).closest('tr').find('.checkependingQauntity').val();
            var inputid = ele.getAttribute('id');
            var value= $(ele).closest('tr').find('.vals').val()||0;
            mainPrice = mainPrice == '' ? 0 : mainPrice;
            if(inputid=='quantity'+value){
                
            }
            if(inputid=='unitprice'+value){
                var unitprice=$(ele).closest('tr').find('.unitprice').val();
                unitprice = unitprice == '' ? 0 : unitprice;
                var bfvatvalue=parseFloat(unitprice)/1.15;
                $(ele).closest('tr').find('.beforevat').val(bfvatvalue.toFixed(2));
            }
            if(inputid=='beforevat'+value){
                var beforevat=$(ele).closest('tr').find('.beforevat').val();
                beforevat = beforevat == '' ? 0 : beforevat;
                var aftervatvalue=parseFloat(beforevat)*1.15;
                $(ele).closest('tr').find('.unitprice').val(aftervatvalue.toFixed(2));
            }
            if(parseFloat(quantity)==0){
                $(ele).closest('tr').find('.quantity').val('');
            }
            var taxpercent="15";
            var unitprice = $(ele).closest('tr').find('.unitprice').val();
            var quantity = $(ele).closest('tr').find('.quantity').val();
            unitprice = unitprice == '' ? 0 : unitprice;
            quantity = quantity == '' ? 0 : quantity;
                if (!isNaN(unitprice) && !isNaN(quantity)){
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
        }
        function renumberowswrapup() {
            var ind;
            $('#wrapuptable tr').each(function(index, el) {
                $(this).children('td').first().text(index++);
                ind = index - 1;
                k=ind;
            });
        }
        function additemdescription(ele) {
            var id=$('#recordIds').val();
            $('#itememomodal').modal('show');
            var value= $(ele).closest('tr').find('.vals').val()||0;
            switch (id) {
                case 0:
                    $('#Memo'+value).val('');
                    break;
                default:
                    var memo= $('#Memo'+value).val();
                    $('#textareacounter').val(memo);
                    break;
            }
            $('#elementid').val(value);
        }
        $('#itememodaldbutton').click(function(){
            var itemdescription=$('#textareacounter').val();
            var elementid=$('#elementid').val();
            $('#Memo'+elementid).val(itemdescription);
            //console.log('desc='+itemdescription);
            $('#itememomodal').modal('hide');
            $('#textareacounter').val('');
        });
        $(document).on('click', '.remove-tr', function() {
            --i;
            $(this).parents('tr').remove();
            $("#hidewithold").prop("checked", false);
            CalculateGrandTotal();
            renumberRows();
        });
        function renumberRows() {
            var ind;
            $('#dynamicTable tr').each(function(index, el) {
                $(this).children('td').first().text(index++);
                $('#numberofItemsLbl').html(index - 1);
                $('#numbercounti').val(index - 1);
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
                $('#pricetable').hide();
            } else {
                $('#itemInfoCardDiv').show();
                $('#pricetable').show();
            }
        }
        function CalculateGrandTotal() {
            var subtotal = 0;
            var tax = 0;
            var grandTotal = 0;
            var discountamount=0;
            var discountPercent=0;
            var witholdam=$('#witholdMinAmounti').val();
            var vatamount=$('#vatAmount').val();
            var vatpercent=$('#vatPercenti').val();
            var Servicewitholdam=$('#servicewitholdMinAmounti').val();
            var witholdpr=$('#witholdPercenti').val();
            $.each($('#dynamicTable').find('.beforetax'), function () {
            if ($(this).val() != '' && !isNaN($(this).val())) {
                subtotal += parseFloat($(this).val());
            }
        });
        $.each($('#dynamicTable').find('.taxamount'), function () {
            if ($(this).val() != '' && !isNaN($(this).val())) {
                tax += parseFloat($(this).val());
            }
        });
        $.each($('#dynamicTable').find('.total'), function () {
            if ($(this).val() != '' && !isNaN($(this).val())) {
                grandTotal += parseFloat($(this).val());
            }
        });
        var cc=$('#ccategory').text();
                if((parseFloat(subtotal)>=parseFloat(witholdam)&&parseFloat(witholdpr)>0)|| (parseFloat(subtotal)>=parseFloat(vatamount)&&parseFloat(vatpercent)>0)){
                    var st=parseFloat(subtotal);
                    var wp=parseFloat(witholdpr);
                    var vt=parseFloat(vatpercent);
                    var tp=0;
                    var tt=0;
                    var np=0;
                    if(parseFloat(subtotal)>=parseFloat(witholdam)&&parseFloat(witholdpr)>0){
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
                if(parseFloat(vatpercent)==0 && parseFloat(witholdpr)==0){ // customer doesn't have withold and vat
                    console.log('1if');
                    $("#vatTr").hide();
                    $("#witholdingTr").hide();
                    $("#netpayTr").hide();
                } else{
                    if(parseFloat(vatpercent)==0 && parseFloat(witholdpr)>0){  //check if the customer have withold
                        console.log('2if');
                        if(parseFloat(subtotal)<parseFloat(witholdam)){ //check if the subtotal is lessthan 10000
                                console.log('3if');
                                $('#witholdingAmntLbl').html("0");
                                $('#witholdingAmntin').val("0");
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                                $("#vatTr").hide();
                        } else{
                            console.log('4if');
                            $("#witholdingTr").show();
                            $("#netpayTr").show();
                            $("#vatTr").hide();
                        }
                    } else{
                        if(parseFloat(vatpercent)>0 && parseFloat(witholdpr)==0){ // check if the customer vat
                            console.log('5if');
                            if(parseFloat(subtotal)<parseFloat(vatamount)){
                                console.log('6if');
                                $('#vatAmntLbl').html("0");
                                $('#vatAmntin').val("0");
                                $("#vatTr").hide();
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                            } else{ //check if the subtotal is greater zan 10000
                                console.log('7if');
                                $("#vatTr").show();
                                $("#netpayTr").show();
                                $("#witholdingTr").hide();
                            }
                        } else{ // check if the customer have both withold and vat
                            console.log('8if');
                            if(parseFloat(subtotal)<parseFloat(vatamount)){ //check the customer is lessan 10000
                                console.log('9if');
                                $('#vatAmntLbl').html("0");
                                $('#vatAmntin').val("0");
                                $("#vatTr").hide();
                                $("#witholdingTr").hide();
                                $("#netpayTr").hide();
                            } else{ // check if the customer greaterzan  10000
                                console.log('10if');
                                $("#vatTr").show();
                                $("#witholdingTr").show();
                                $("#netpayTr").show();
                            }
                        }
                    }
                }
            var taxi=(parseFloat(subtotal)*15)/100;
            var grandTotali=parseFloat(taxi)+parseFloat(subtotal);
            var grandTotalbeforediscount=parseFloat(grandTotali)+parseFloat();
            $('#subtotalLbl').html(numformat(subtotal.toFixed(2)));
            $('#taxLbl').html(numformat(taxi.toString().match(/^\d+(?:\.\d{0,2})?/)));
            $('#grandtotalLbl').html(numformat(grandTotali.toString().match(/^\d+(?:\.\d{0,2})?/)));
            $('#discountamountLbl').html(numformat(discountamount.toFixed(2)));
            $('#discountamountextLbl').html('Discount ('+discountPercent+'%):');
            $('#subtotali').val(subtotal.toFixed(2));
            $('#taxi').val(taxi.toString().match(/^\d+(?:\.\d{0,2})?/));
            $('#grandtotali').val(grandTotali.toString().match(/^\d+(?:\.\d{0,2})?/));
            $('#discountamountli').val(discountamount.toFixed(2));
        }
            function itemVal(ele) {
                var itemid = $(ele).closest('tr').find('.eName').val();
                $(ele).closest('tr').find('.quantity').val('');
                $(ele).closest('tr').find('.beforetax').val('0');
                $(ele).closest('tr').find('.taxamount').val('0.0');
                $(ele).closest('tr').find('.total').val('0.0');
                var idval = $(ele).closest('tr').find('.vals').val();
                var storeval = store.value;
                if (itemid != null) {
                $.get("/showItemInfo" + '/' + itemid + '/' + storeval, function(data) {
                    if (data.Regitem) {
                        $.each(data.Regitem, function(index, value) {
                            var itemWsVar = value.WholesellerPrice;
                            var itemRpVar = value.RetailerPrice;
                            var avalaiblequantity = data['getQuantity'][index].AvailableQuantity;
                            var getconfirmedquantity=data['getQuantity'][index].AvailableQuantity;
                            var getCheckedPending=data['getCheckedPending'][index].CheckedQuantity;
                            var pendinquantityinstore=data['pendinquantityinstore'][index].pendinquantityinstore;
                            var maxCostval = value.Maxcost;
                            var wholesaleminAmountVar = value.wholeSellerMinAmount;
                            var minimumstock = value.MinimumStock;
                            var maxCostvalue=value.Maxcost;
                            var averagecost=value.averageCost;
                            var mincost=value.minCost;
                            var avaliableAllquantity = data['getAllQuantity'][index].AllAvailableQuantity;
                            $(ele).closest('tr').find('.wholesaleprice').val((itemWsVar/1.15).toFixed(2));
                            $(ele).closest('tr').find('.retailprice').val((itemRpVar/1.15).toFixed(2));
                            if(avalaiblequantity==null){
                                $(ele).closest('tr').find('.AvQuantity').val('0');
                                $(ele).closest('tr').find('.AvQuantityh').val('0');
                            }
                            if(avalaiblequantity>0){
                                $(ele).closest('tr').find('.AvQuantity').val(avalaiblequantity);
                                $(ele).closest('tr').find('.AvQuantityh').val(avalaiblequantity);
                            }
                            $(ele).closest('tr').find('.beforevat').val(itemRpVar);
                            $(ele).closest('tr').find('.unitprice').val((itemRpVar / 1.15).toFixed(2));
                            $(ele).closest('tr').find('.mainPrice').val((itemRpVar/1.15).toFixed(2));
                            $(ele).closest('tr').find('.wholesaleminamount').val(wholesaleminAmountVar);
                            $(ele).closest('tr').find('.minimumstock').val(minimumstock);
                            $(ele).closest('tr').find('.avaliableAllquantity').val(avaliableAllquantity);
                            $(ele).closest('tr').find('.checkependingQauntity').val(getCheckedPending);
                            $(ele).closest('tr').find('.maxCost').val(maxCostvalue);
                            $(ele).closest('tr').find('.minCost ').val(mincost);
                            $(ele).closest('tr').find('.averageCost ').val(averagecost);
                            $(ele).closest('tr').find('.itemgroup ').val(value.itemGroup);
                            var description=value.Description;
                            var textData = description.replace(/<\/?[^>]+(>|$)/g, "");
                            $(ele).closest('tr').find('.Memo').html(textData);
                            $('#select2-itemNameSl'+idval+'-container').parent().css('background-color',"white");
                        });
                    }
                });
                $(ele).closest('tr').find('.uom').empty();
                $.ajax({
                    url: 'saleUOMS/' + itemid,
                    type: 'DELETE',
                    data: '',
                    success: function(data) {
                        if (data.sid) {
                            var defname = data['defuom'];
                            var defid = data['uomid'];
                            var option = "<option selected value='" + defid + "'>" + defname + "</option>";
                            $(ele).closest('tr').find('.uom').append(option);
                            $(ele).closest('tr').find('.DefaultUOMId').val(defid);
                            $(ele).closest('tr').find('.NewUOMId').val(defid);
                            $(ele).closest('tr').find('.ConversionAmount').val("1");
                            $.each(data.sid, function(index, value) {
                                var name = value.ToUnitName;
                                var id = value.ToUomID;
                                var option = "<option value='" + id + "'>" + name + "</option>";
                                $(ele).closest('tr').find('.uom').append(option);
                            });
                            $(ele).closest('tr').find('.uom').select2();
                        }
                    },
                });
            }
        }
        function uomVal(ele){
            var uomnewval = $(ele).closest('tr').find('.uom').val();
            var UnitpriceVal= $(ele).closest('tr').find('.unitprice').val();
            var mainpriceval= $(ele).closest('tr').find('.mainPrice').val();
            var quantityOnhand=$(ele).closest('tr').find('.AvQuantity').val();
            var quantityOnhandh=$(ele).closest('tr').find('.AvQuantityh').val();
            var uomdefval = $(ele).closest('tr').find('.DefaultUOMId').val();
            $(ele).closest('tr').find('.NewUOMId').val(uomnewval);
            if(parseFloat(uomnewval)==parseFloat(uomdefval)){
                $(ele).closest('tr').find('.ConversionAmount').val("1");
                $(ele).closest('tr').find('.unitprice').val(mainpriceval);
                $(ele).closest('tr').find('.AvQuantity').val(quantityOnhandh);
            }
            else if(parseFloat(uomnewval)!=parseFloat(uomdefval)){
                var registerForm = $("#Register");
                var formData = registerForm.serialize();
                if(uomnewval!=null){
                    $.ajax({
                        type: "DELETE",
                        url: "getsaleUOMAmount/"+uomdefval+"/"+uomnewval,
                        data: formData,
                        dataType: "",
                        success: function (response) {
                            if(response.sid){
                                var amount=response['sid'];
                                $(ele).closest('tr').find('.ConversionAmount').val(amount);
                                var Result= mainpriceval/amount;
                                var onhandResult=quantityOnhandh/amount;
                                $(ele).closest('tr').find('.unitprice').val(Result);
                                $(ele).closest('tr').find('.AvQuantity').val(onhandResult);
                            }
                        }
                    });
                }
            }
            $(ele).closest('tr').find('.quantity').val("");
            $(ele).closest('tr').find('.ConvertedQuantity').val("");
        }
        function removeItemNameValidation(){
            var sid=$('#ItemName').val();
            var storeval = store.value;
            var headerid=$("#proformaid").val();
            $('#ItemName-error').html('');
            $('#UnitPrice-error').html('');
            $('#Quantity').val('');
            $('#BeforeTaxPrice').val('0');
            $('#TaxAmount').val('0');
            $('#TotalPrice').val('0');
            if(sid!=''){
                $.get("getsalesitemdetails"+'/' + sid +'/'+storeval+'/'+headerid, function (data, textStatus, jqXHR) {
                    $.each(data.Regitem, function (index, value) {
                        var rprice=value.RetailerPrice;
                        var wprice=value.WholesellerPrice;
                        var wholesalminamount=value.wholeSellerMinAmount;
                        var avalaiblequantity=data['getQuantity'][index].AvailableQuantity;
                        var allQuantity=data['getAllQuantity'][index].AllAvailableQuantity;
                        var checkpendingQuantity=data['getCheckedPending'][index].CheckedQuantity;
                        var minimumstock=value.MinimumStock;
                        var maxcostVal=value.Maxcost;
                        $('#BeforeVat').val(rprice);
                        $('#UnitPrice').val((rprice/1.15).toFixed(2));
                        $('#mainPricei').val((rprice/1.15).toFixed(2));
                        $('#Rsaleprice').val((rprice/1.15).toFixed(2));
                        if(avalaiblequantity>0){
                            $('#avQuantitiy').val(avalaiblequantity);
                            $('#avQuantitiyh').val(avalaiblequantity);
                        }
                        if(avalaiblequantity==null||avalaiblequantity==0){
                            $('#avQuantitiy').val('0');
                            $('#avQuantitiyh').val('0');
                        }
                    });
                });
                $("#uoms").empty();
                $.ajax({
                    type: "DELETE",
                    url: "saleUOMS/"+sid,
                    success: function (response) {
                        if(response.sid){
                            var defname=response['defuom'];
                            var defid=response['uomid'];
                            var option = "<option selected value='"+defid+"'>"+defname+"</option>";
                            $("#uoms").append(option);
                            $("#defaultuomi").val(defid);
                            $("#newuomi").val(defid);
                            $("#convertedamnti").val("1");
                            $.each(response.sid, function (index, value) {
                                var name=value.ToUnitName;
                                var id=value.ToUomID;
                                var option = "<option value='"+id+"'>"+name+"</option>";
                                $("#uoms").append(option);
                            });
                            $('#uoms').select2();
                        }
                    }
                });
            }
        }
        function CalculateAddHoldTotal(ele){
            var availableq = $(ele).closest('tr').find('#avQuantitiy').val();
            var quantitys = $(ele).closest('tr').find('#Quantity').val();
            var retialprice=$(ele).closest('tr').find('#Rsaleprice').val();
            var inputid = ele.getAttribute('id');
            if(inputid=='BeforeVat'){
                var beforevat=$('#BeforeVat').val();
                beforevat = beforevat == '' ? 0 : beforevat;
                var aftervatvalue=parseFloat(beforevat)/1.15;
                $('#UnitPrice').val(aftervatvalue.toFixed(2));
            }
            if(inputid=='UnitPrice'){
                var unitprice=$('#UnitPrice').val();
                unitprice = unitprice == '' ? 0 : unitprice;
                var bfvatvalue=parseFloat(unitprice)*1.15;
                $('#BeforeVat').val(bfvatvalue.toFixed(2));
            }
            var taxpercent="15";
            var quantity = $('#Quantity').val();
            var unitcost =  $('#UnitPrice').val();
            unitcost = unitcost == '' ? 0 : unitcost;
            quantity = quantity == '' ? 0 : quantity;
            if (!isNaN(unitcost) && !isNaN(quantity)) {
                var total = parseFloat(unitcost) * parseFloat(quantity);
                var taxamount=(parseFloat(total)*parseFloat(taxpercent)/100);
                var linetotal=parseFloat(total)+parseFloat(taxamount);
                $('#BeforeTaxPrice').val(total.toFixed(2));
                $('#TaxAmount').val(taxamount.toFixed(2));
                $('#TotalPrice').val(linetotal.toFixed(2));
            }
            var defuom= $('#defaultuomi').val();
            var newuom=$('#newuomi').val();
            var convamount=$('#convertedamnti').val();
            var convertedq=parseFloat(quantity)/parseFloat(convamount);
            $('#convertedqi').val(convertedq);

        }

        function uomsavedVal(ele){
            var uomnewval =  $('#uoms').val();
            $('#newuomi').val(uomnewval);
            var uomdefval =  $('#defaultuomi').val();
            var mainpriceVal=$('#mainPricei').val();
            var quntityOnhand=$('#avQuantitiy').val();
            var quntityOnhandh=$('#avQuantitiyh').val();
            $('#Quantity').val('');
            $('#BeforeTaxPrice').val('0');
            $('#TaxAmount').val('0');
            $('#TotalPrice').val('0');
            if(parseFloat(uomnewval)==parseFloat(uomdefval)){
                $('#convertedamnti').val("1");
                $('#UnitPrice').val(mainpriceVal);
                $('#avQuantitiy').val(quntityOnhandh);
            }
            else if(parseFloat(uomnewval)!=parseFloat(uomdefval)){
                if(uomnewval!=null){
                        $.ajax({
                            type: "DELETE",
                            url: "getsaleUOMAmount/"+uomdefval+"/"+uomnewval,
                            data: "",
                            dataType: "",
                            success: function (response) {
                                if(response.sid){
                                    var amount=response['sid'];
                                    var Result=mainpriceVal/amount;
                                    var onHandQuantity=quntityOnhandh/amount;
                                    $('#UnitPrice').val(Result);
                                    $('#convertedamnti').val(amount);
                                    $('#avQuantitiy').val(onHandQuantity);
                                }
                            }
                        });
                }
            }
            $('#convertedqi').val("");
            $('#Quantity').val("");
        }
        function itemdescriptionTextCounter(){
            var memo=$('#itemdescription').val();
            var len=memo.length;
            $('#itemdescriptionCounter').html(len+'/100');
        }
        function descriptionTextCounter(ele){
            var memo=$(ele).closest('tr').find('.Memo').val();
            var len=memo.length;
            $(ele).closest('tr').find('#descriptionCounter').html(len + '/100');
        }
        
        function numformat(val){
        while (/(\d+)(\d{3})/.test(val.toString())){
        val = val.toString().replace(/(\d+)(\d{3})/, '$1'+','+'$2');
        }
        return val;
    }
    function removeContactPersonNameValidation(){
        $('#contactPersonName-error').html('');
    }
    function removeContactPersonPhoneValidation(){
        $('#ContactPersonPhone-error').html('');
        var phone=$('#ContactPersonPhone').val();
        if(parseFloat(phone)==0){
            $('#ContactPersonPhone').val('');
        }
    }
    function removevorderByValidation(){
        $('#orderBy-error').html('');
    }
    function removeStoreValidation(){
        $("#dynamicTable").show();
        $("#adds").show();
        $('#store-error').html('');
    }
    function removerfqNumberValidation(){
        $('#rfqNumber-error').html('');
    }
    function removedeliverytimeValidation() {
        $('#deliveryTime-error').html('');
    }
    function removeDateValidation(){
        $('#date-error').html('');
        var date=new Date($('#date').val());
        var priceValidity=parseInt($('#priceValidity').val());
        date.setDate(date. getDate() + priceValidity);
        $("#expireDate").datepicker({ dateFormat: "yy-mm-dd"}).datepicker('setDate',date);
    }
    function proformaForremovevalidation(){
        $('#proformaFor-error').html('');
    }
    function removeTypeValidation(){
            $('#proformaType-error').html('');
            var proformatype=$('#proformaType').val();
            var prfmd=$('#proformaid').val();
            $("#wrapuptable tbody").empty();
            if(proformatype==="Three" && prfmd!=""){
                console.log('this is update='+prfmd);
                console.log('this is pr='+proformatype);
                $('#proformaFordiv').show();
                $('#proformaFalldiv').hide();
            }
            else if(proformatype==="Three" && prfmd===""){
                console.log('thyis is null');
                $('#proformaFordiv').show();
                $('#proformaFalldiv').hide();
            } else if(proformatype==="Fall"){
                $('#proformaFalldiv').show();
                $('#proformaFordiv').hide();
            }
            else{
                $('#proformaFordiv').hide();
                $('#proformaFalldiv').hide();
            }
        }
        $('#priceValidity').on('change keyup', function() {
            $('#priceValidity-error').html('');
            var date=new Date($('#date').val());
            var priceValidity=parseInt($('#priceValidity').val());
            date.setDate(date. getDate() + priceValidity);
            $("#expireDate").datepicker({ dateFormat: "yy-mm-dd"}).datepicker('setDate',date);
        });
        $('#extendDays').on('change keyup', function() {
            $('#extendDays-error').html('');
            $('#extendExpireDate-error').html('');
            var date=new Date($('#oldExpireDate').val());
            var priceValidity=parseInt($('#extendDays').val());
            date.setDate(date. getDate() + priceValidity);
            $("#extendExpireDate").datepicker({ dateFormat: "yy-mm-dd"}).datepicker('setDate',date);
        });
        function closeinlineFormModalWithClearValidation() {
            $("#dynamicTable tbody").empty();
            $('#contactPersonName-error').html('');
            $('#ContactPersonPhone-error').html('');
            $('#orderBy-error').html('');
            $('#store-error').html('');
            $('#rfqNumber-error').html('');
            $('#proformaFor-error' ).html('');
            $('#priceValidity-error' ).html('');
            $('#date-error').html('');
            $("#Register")[0].reset();
            $('#customer').select2('destroy');
            $('#customer').val('').select2();
            $('#orderBy').select2('destroy');
            $('#orderBy').val('').select2();
            $('#deliveryTime').select2('destroy');
            $('#deliveryTime').val('').select2();
            $('#proformaFor').select2('destroy');
            $('#proformaFor').val('').select2();
            $('#proformaFor').select2('destroy');
            $('#proformaFor').val('').select2();
            $('#store').select2('destroy');
            $('#store').val('').select2();
            
        }

    function ValidatePhone(event){
            var regex = new RegExp("^[0-9/+/-]");
            var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
            event.preventDefault();
            return false;
        }
    }

    function unitpriceActive(ele){
    $(ele).closest('tr').find('.unitprice').prop("readonly", false);
    }
    function removeundoVoucherNumberErrorclose(){
        $('#voidreason-error').html('');
    }
    function removeextendstatuserror(){
        $("#proformaextendform")[0].reset();
    }
    $(function() {
            
            var masterCheck = $("#selectall");
            masterCheck.on("click", function() {
                var isMasterChecked = $(this).is(":checked");
                $('.checkbox').prop('checked', isMasterChecked);
            });
        });
        function checkallitems(){
            var unchecked=0;
            var masterCheck = $("#selectall");
            var checkedItems  = $('.proformacheckbox').filter(':checked').length ;
            var totalCheckboxes=$("input[name='pid[]']").length;
            if((parseFloat(totalCheckboxes)==parseFloat(checkedItems))){
                masterCheck.prop("indeterminate", false);
                masterCheck.prop("checked", true);
            }
            else{
                
                masterCheck.prop("indeterminate", true);
            }
            console.log('totalCheckbox='+totalCheckboxes+'checked='+checkedItems);
        }
            $('#winnerbutton').click(function(){
                    var checkedItems  = $('.proformacheckbox').filter(':checked').length;
                    switch (checkedItems) {
                        case 0:
                            toastrMessage('error','Please select the items','Error');
                            break;
                        default:
                                var proformaid=$('#recordIds').val();
                                var pid=$('.proformacheckbox:checked').map(function(){
                                        return $(this).val()
                                        }).get().join(",");
                                        $.ajax({
                                        type: "GET",
                                        url: "{{ url('winnnerstatus') }}",
                                        data: {pid:pid,proformaid:proformaid},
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
                                            $('#undobutton').show();
                                            $('#proformaeditbutton').hide();
                                            $('#proformavoidbuttoninfo').hide();
                                        },
                                        success: function (response) {
                                            if(response.pass){
                                            toastrMessage('success','Your selection is winned','Success');
                                            var oTable = $('#docInfoItem').dataTable();
                                            oTable.fnDraw(false);
                                            $('#infoStatus').html("<label strong style='font-size: 14px;color:#1cc88a;font-weight:bold;text-shadow:1px 1px 10px #1cc88a;'>" +response.winstat + "</label>");
                                            $("#selectall").prop("checked", false);
                                            var oTable = $('#proformatable').dataTable();
                                                oTable.fnDraw(false);
                                        }
                                        }
                                    });
                            break;
                    }
                    
            });
            $('#failbutton').click(function(){
                var checkedItems  = $('.proformacheckbox').filter(':checked').length;
                switch (checkedItems) {
                    case 0:
                        toastrMessage('error','Please select the items','Error');
                        break;
                    default:
                        var proformaid=$('#recordIds').val();
                        var pid=$('.proformacheckbox:checked').map(function(){
                        return $(this).val()
                        }).get().join(",");
                        $.ajax({
                        type: "GET",
                        url: "{{ url('failstatus') }}",
                        data: {pid:pid,proformaid:proformaid},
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
                            $('#undobutton').show();
                        },
                        success: function (response) {
                            if(response.fail){
                                toastrMessage('success','Your selection is failure','Failed');
                                var oTable = $('#docInfoItem').dataTable();
                                oTable.fnDraw(false);
                                switch (response.winstat) {
                                    case 'Fail':
                                            $('#infoStatus').html("<label strong style='font-size: 14px;color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;'>" +response.winstat+ "</label>");
                                            $('#proformaeditbutton').hide();
                                            $('#proformavoidbuttoninfo').hide();
                                        break;
                                    default:
                                            $('#infoStatus').html("<label strong style='font-size: 14px;color:#F1941D;font-weight:bold;text-shadow:1px 1px 10px #F1941D;'>" +response.winstat+ "</label>");
                                            $('#proformaeditbutton').show();
                                            $('#proformavoidbuttoninfo').show();
                                        break;
                                }
                                $("#selectall").prop("checked", false);
                                var oTable = $('#proformatable').dataTable();
                                    oTable.fnDraw(false);
                            }
                        }
                    });
                        break;
                }
                
            });
            $('#undobutton').click(function(){
                var checkedItems  = $('.proformacheckbox').filter(':checked').length;
                switch (checkedItems) {
                    case 0:
                        toastrMessage('error','Please select the items','Error');
                        break;
                    default:
                        Swal.fire({
                            title: 'Undo!',
                            html: 'Are you sure do want to undo the selected items',
                            icon: 'warning',
                            showCancelButton: true,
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
                                    proformabacktopending();
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
                                        $('.proformacheckbox').prop('checked', false);
                                        $("#selectall").prop("checked", false);
                                }
                        });
                        break;
                }
            });
            function proformabacktopending() {
                var proformaid=$('#recordIds').val();
                var pid=$('.proformacheckbox:checked').map(function(){
                return $(this).val()
                }).get().join(",");
                $.ajax({
                    type: "GET",
                    url: "{{ url('undoproforma') }}",
                    data: {pid:pid,proformaid:proformaid},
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
                    success: function (response) {
                        toastrMessage('success','Successfully back to pending','Undo!');
                        switch (response.winstat) {
                            case 'Expired':
                                    $('#infoStatus').html("<label strong style='font-size: 14px;color:#858796;font-weight:bold;text-shadow:1px 1px 10px #858796;'>" +response.winstat + "</label>");
                                    $('#undobutton').hide();
                                    $('#failbutton').hide();
                                    $('#winnerbutton').hide();
                                    $('#proformaeditbutton').hide();
                                    $('#proformapreviewbutton').hide();
                                    $('#proformavoidbuttoninfo').hide();
                                    break;
                            case 'pending..':
                                    $('#infoStatus').html("<label strong style='font-size: 14px;color:#F1941D;font-weight:bold;text-shadow:1px 1px 10px #F1941D;'>" +response.winstat + "</label>");
                                    $('#undobutton').hide();
                                    $('#failbutton').show();
                                    $('#winnerbutton').show();
                                    $('#proformaeditbutton').show();
                                    $('#proformapreviewbutton').show();
                                    $('#proformavoidbuttoninfo').show();
                            break;
                            default:
                                    $('#infoStatus').html("<label strong style='font-size: 14px;color:#1cc88a;font-weight:bold;text-shadow:1px 1px 10px #1cc88a;'>" +response.winstat + "</label>");
                                    $('#undobutton').show();
                            break;
                        }
                        var oTable = $('#docInfoItem').dataTable();
                        oTable.fnDraw(false);
                    }
                });
            }
             //Start show proforma doc info
        $('body').on('click', '.DocPrInfo', function () {
            var recordId = $(this).data('id');
            var statusval = $(this).data('status');
            var istopermit = false;
            $('#recordIds').val(recordId);
            $('#witholdProTr').hide();
            $('#vatProTr').hide();
            $('#netpayProTr').hide();
            $.ajax({
                type: "GET",
                url: "{{ url('getproformainfo') }}/"+recordId,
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
                        $("#collapseOne").collapse('show');
                        $('#docInfoModal').modal('show');
                    },
                success: function (response) {
                        istopermit=response.istorepermit;
                    $.each(response.proformainfo, function(indexInArray, valueOfElement) {
                        $('#customeridinfo').val(valueOfElement.CustomerId);
                        $('#proformaexpiredate').val(valueOfElement.expireDate);
                        $('#infoDocDocNo').html(valueOfElement.DocumentNumber);
                        $('#infoDocCustomerId').html(valueOfElement.Code);
                        $('#infoDate').html(valueOfElement.type);
                        $('#infoDocCustomerCategory').html(valueOfElement.CustomerCategory);
                        $('#infoDocCustomerName').html(valueOfElement.Name);
                        $('#infoTINum').html(valueOfElement.TinNumber);
                        $('#infoDocCustomerWithold').html(valueOfElement.Witholding+'%');
                        $('#infoDocCustomerVat').html(valueOfElement.VatType+'%');
                        $('#infowithodingTitleLbl').html('Withold('+valueOfElement.Witholding+'%)');
                        $('#infovatTitleLbl').html('Vat('+valueOfElement.VatType+'%)');
                        $('#infoShop').html(valueOfElement.StoreName);
                        $('#infoContactPersonName').html(valueOfElement.ContactPerson);
                        $('#infoContactPersonPhone').html(valueOfElement.ContactPersonPhone);
                        $('#infoOrderBy').html(valueOfElement.OrderBy);
                        $('#infoRfqNum').html(valueOfElement.RfQNumber);
                        $('#infoUsername').html(valueOfElement.Username);
                        $('#infoDate').html(valueOfElement.CreatedDate);
                        $('#infotype').html(valueOfElement.type);
                        $('#infoMemo').html(valueOfElement.Memo);
                        $('#infowinby').html(valueOfElement.winby);
                        $('#infofailby').html(valueOfElement.failby);
                        $('#infoundoby').html(valueOfElement.undoby);
                        $('#infolasteditedby').html(valueOfElement.lasteditedby);
                        $('#infoextendby').html(valueOfElement.extendby);
                        $('#infodeliverytime').html(valueOfElement.deliveryTime);
                        $('#infopricevalidity').html(valueOfElement.priceValidity+' days Expired on '+ valueOfElement.expireDate);
                        $('#infoWarranty').html(valueOfElement.warranty);
                        $('#infosubtotal').html(numformat(valueOfElement.SubTotal));
                        $('#infotax').html(numformat(valueOfElement.Tax));
                        $('#infograndtotal').html(numformat(valueOfElement.GrandTotal));
                        $('#infowitholdingAmnt').html(numformat(valueOfElement.WitholdAmount));
                        $('#infonetpay').html(numformat(valueOfElement.NetPay));
                        $('#infovatAmnt').html(numformat(valueOfElement.Vat));
                        $('#infovoidby').html(valueOfElement.VoidBy);
                        $('#infoVoidReason').html(valueOfElement.voidReason);
                        var status = valueOfElement.proformaStatus;
                        checkprofirmastatus(status,istopermit);
                        var withold = valueOfElement.WitholdAmount;
                        var vat = valueOfElement.Vat;
                        var netpay = valueOfElement.NetPay;
                        if(parseFloat(withold)>0 && parseFloat(vat)>0){
                            $('#infowitholdingTr').show();
                            $('#infovatTr').show();
                            $('#infonetpayTr').show();
                        }
                        else if(parseFloat(withold)>0 && parseFloat(vat)==0){
                                $('#infowitholdingTr').show();
                                $('#infovatTr').hide();
                                $('#infonetpayTr').show();
                        }
                        else if(parseFloat(withold)==0 && parseFloat(vat)>0){
                                $('#infowitholdingTr').hide();
                                $('#infovatTr').show();
                                $('#infonetpayTr').show();
                        } else{ 
                                $('#infowitholdingTr').hide();
                                $('#infovatTr').hide();
                                $('#infonetpayTr').hide();
                        }
                    });
                    switch (response.countitem) {
                        case 0:
                            $('#profomrahistorytablediv').hide();
                            break;
                        default:
                            $('#profomrahistorytablediv').show();
                            listofproformahistory('profomrahistorytable',recordId);
                            break;
                    }
                    $('#infonumberofItems').html(response.nofitems);
                }
            });
            itemlist(recordId);
    });
    function checkprofirmastatus(status,istopermit) {
        switch (status) {
            case 'pending..':
                    $('#infoStatus').html("<label style='color:#F1941D;font-weight:bold;text-shadow:1px 1px 10px #F1941D;'>" +status + "</label>");
                    switch (istopermit) {
                        case true:
                                $('#winnerbutton').show();
                                $('#failbutton').show();
                                $('#proformaeditbutton').show();
                                $('#proformavoidbuttoninfo').show();
                            break;
                    
                        default:
                                $('#winnerbutton').hide();
                                $('#failbutton').hide();
                                $('#proformaeditbutton').hide();
                                $('#proformavoidbuttoninfo').hide();
                            break;
                    }
                    $('#undobutton').hide();
                    $('#proformaextendbuttoninfo').hide();
                    $('#proformaundovoidbuttoninfo').hide();  
                break;
            case 'Void':
                $('#infoStatus').html("<label style='color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;'>" +status + "</label>");
                $('#winnerbutton').hide();
                $('#failbutton').hide();
                $('#proformaextendbuttoninfo').hide();
                $('#proformaeditbutton').hide();
                $('#proformavoidbuttoninfo').hide();
                $('#proformaundovoidbuttoninfo').show();
                break;
            case 'Expired':
                $('#infoStatus').html("<label style='color:#858796;font-weight:bold;text-shadow:1px 1px 10px #858796;'>" +status + "</label>");
                switch (istopermit) {
                    case true:
                        $('#proformaextendbuttoninfo').show();
                        break;
                    default:
                        $('#proformaextendbuttoninfo').hide();
                        break;
                }
                $('#winnerbutton').hide();
                $('#failbutton').hide();
                $('#undobutton').hide();
                $('#proformavoidbuttoninfo').hide();
                $('#proformaundovoidbuttoninfo').hide();
                $('#proformaeditbutton').hide();
            break;
            case 'Fail':
                $('#infoStatus').html("<label style='color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;'>" +status + "</label>");
                switch (istopermit) {
                    case true:
                        $('#undobutton').show();
                        break;
                    default:
                        $('#undobutton').hide();
                        break;
                }
                $('#winnerbutton').hide();
                $('#failbutton').hide();
                $('#proformavoidbuttoninfo').hide();
                $('#proformaundovoidbuttoninfo').hide();
                $('#proformaeditbutton').hide();
                $('#proformaextendbuttoninfo').hide();
                $('#proformaextendbuttoninfo').hide();
            break;
            default:
            $('#infoStatus').html("<label style='color:#1cc88a;font-weight:bold;text-shadow:1px 1px 10px #1cc88a;'>" +status + "</label>");
                if(status==="Pass-Sold"){
                    $('#winnerbutton').hide();
                    $('#failbutton').hide();
                    $('#failbutton').hide();
                } else{
                    switch (istopermit) {
                        case true:
                                $('#undobutton').show();
                                $('#winnerbutton').show();
                                $('#failbutton').show();
                            break;
                        default:
                                $('#undobutton').hide();
                                $('#winnerbutton').hide();
                                $('#failbutton').hide();
                            break;
                    }
                }
                $('#proformavoidbuttoninfo').hide();
                $('#proformaundovoidbuttoninfo').hide();
                $('#proformaeditbutton').hide();
                $('#proformaextendbuttoninfo').hide();
                break;
        }
    }
    function itemlist(recordId) {
            $('#docInfoItem').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                paging: false,
                ordering:false,
                info: false,
                searchHighlight: true,
                destroy:true,
                "pagingType": "simple",
                order: [[ 0, "desc" ]],
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-2 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: "{{ url('proformainfolist') }}/"+recordId,                   
                    type: 'GET',
                },
                columns: [
                    {data:'id' , name: 'id'},
                    {data:'DT_RowIndex'},
                    {data: 'Code',name: 'Code'},
                    {data: 'Name',name: 'Name'},
                    {data: 'SKUNumber',name: 'SKUNumber'},
                    {data: 'UOMName',name: 'UOMName'},
                    {data: 'Quantity',name: 'Quantity'},
                    {data: 'UnitPrice',name: 'UnitPrice'},
                    {data: 'BeforeTaxPrice',name: 'BeforeTaxPrice'},
                    {data: 'TaxAmount',name: 'TaxAmount'},
                    {data: 'TotalPrice',name: 'TotalPrice'},
                    {data: 'winStatus',name: 'winStatus'},
                ],
                columnDefs: [
                    {
                        targets: 0,
                        render: function (data,type,row,meta){
                            var xc='';
                            switch (row.winStatus) {
                                case '2':
                                    xc='<div class="custom-control custom-control-primary custom-checkbox">'+
                                        '<input type="checkbox" value="'+data+'" name="pid[]" class="custom-control-input proformacheckbox" id="colorCheck'+row.id+'" onclick="checkallitems();" disabled />'+
                                        '<label class="custom-control-label" for="colorCheck'+row.id+'"></label>'+
                                    '</div>';
                                    break;
                                default:
                                    xc='<div class="custom-control custom-control-primary custom-checkbox">'+
                                            '<input type="checkbox" value="'+data+'" name="pid[]" class="custom-control-input proformacheckbox" id="colorCheck'+row.id+'" onclick="checkallitems();"/>'+
                                            '<label class="custom-control-label" for="colorCheck'+row.id+'"></label>'+
                                        '</div>';
                                    break;
                            }
                        return xc; 
                        }
                },
                {
                    targets: 11,
                        render: function (data,type,row,meta){
                                switch (data) {
                                    case '0':
                                        return '<span style="color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;">Fail</span>';
                                        break;
                                    case '1':
                                        return '<span style="color:#1cc88a;font-weight:bold;text-shadow:1px 1px 10px #1cc88a;">Pass</span>';
                                    break;
                                    case '2':
                                        return '<span style="color:#858796;font-weight:bold;text-shadow:1px 1px 10px #858796;">Expired</span>';
                                        break;
                                    case '3':
                                        return '<span style="color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;">Void</span>';
                                        break;
                                    case '4':
                                        return '';
                                        break;
                                    default:
                                            return '<span style="color:#e74a3b;font-weight:bold;text-shadow:1px 1px 10px #e74a3b;">--</span>';
                                        break;
                                }
                        return xc; 
                        }
                }
            ],
            });
    }
    function listofproformahistory(tables,recordId) {
        $('#'+tables).DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: true,
                paging: false,
                ordering:false,
                info: false,
                searchHighlight: true,
                destroy:true,
                "pagingType": "simple",
                "pageLength": 5,
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-8 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    url: "{{ url('proformahistorylist') }}/"+recordId,                   
                    type: 'GET',
                },
                columns: [
                    {data:'DT_RowIndex'},
                    {data: 'DocumentNumber',name:'DocumentNumber'},
                    {data: 'Status',name:'Status'},
                    {data: 'CreatedDate',name:'CreatedDate'},
                    {data: 'username',name:'username'},
                ],
                columnDefs: [ 
                    {
                        targets: 1,
                        orderable:false,
                        render: function(data, type, row, meta){
                            var anchor='<a class="enVoice" href="javascript:void(0)" data-link="/proformadownload/'+row.id+'"  data-id="'+row.id+'" data-original-title="" title="Proforma Invoice" style="text-decoration:underline;"><span>'+data+'</span></a>';
                            return anchor;
                        }
                    }
                ],
            });
    } 
    $('body').on('click', '.enVoice', function () {
        var id = $(this).data('id');
        var link=$(this).data('link');
        window.open(link, 'Sale Report', 'width=1200,height=800,scrollbars=yes');
    }); 
        $(document).on('click', '.docDescInfo', function() {
            var itemcode = $(this).data('code');
            var itemname = $(this).data('iname');
            var recordId = $('#recordIds').val();
            $('#memomodaltitle').html("<b>" + itemname + "</b> Description");
            $.get("getmemoinfo/" + recordId + "/" + itemcode,
                function(data, textStatus, jqXHR) {
                    $.each(data.proformalist, function(indexInArray, valueOfElement) {
                        var memo = valueOfElement.Memo;
                        if (memo === "" || memo == null) {} else {
                            $('#infoMemoLbl').text(valueOfElement.Memo);
                            $("#memomodal").modal('show');
                        }
                    });
                });
        });
    </script>
@endsection
